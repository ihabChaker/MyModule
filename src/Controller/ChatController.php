<?php
namespace MyModule\Controller;

use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;
use Laminas\View\Model\JsonModel;
use MyModule\Service\AnythingLLMService;

class ChatController extends AbstractActionController
{
    public function browseAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');
        $identity = $services->get('Omeka\AuthenticationService')->getIdentity();

        // Get user's chats
        $chats = $api->search('mymodule_chats', [
            'owner_id' => $identity->getId(),
            'sort_by' => 'created',
            'sort_order' => 'DESC',
        ])->getContent();

        $view = new ViewModel(['chats' => $chats]);
        return $view;
    }

    public function addAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');
        $identity = $services->get('Omeka\AuthenticationService')->getIdentity();
        $formElementManager = $services->get('FormElementManager');

        $form = $formElementManager->get(\MyModule\Form\ChatForm::class);

        $view = new ViewModel(['form' => $form]);

        if (!$this->getRequest()->isPost()) {
            return $view;
        }

        $data = $this->params()->fromPost();
        $form->setData($data);

        if (!$form->isValid()) {
            $this->messenger()->addError('There was an error creating the chat.');
            return $view;
        }

        $formData = $form->getData();

        try {
            $response = $api->create('mymodule_chats', [
                'o:title' => $formData['o:title'],
                'o:owner' => ['o:id' => $identity->getId()],
            ]);

            $this->messenger()->addSuccess('Chat created successfully.');
            return $this->redirect()->toRoute('admin/mymodule-chat/show', ['id' => $response->getContent()->id()]);
        } catch (\Exception $e) {
            $this->messenger()->addError('Error creating chat: ' . $e->getMessage());
            return $view;
        }
    }

    public function editAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');
        $formElementManager = $services->get('FormElementManager');

        $id = $this->params('id');
        $chat = $api->read('mymodule_chats', $id)->getContent();

        $form = $formElementManager->get(\MyModule\Form\ChatForm::class);
        $form->setData(['o:title' => $chat->title()]);

        $view = new ViewModel(['form' => $form, 'chat' => $chat]);

        if (!$this->getRequest()->isPost()) {
            return $view;
        }

        $data = $this->params()->fromPost();
        $form->setData($data);

        if (!$form->isValid()) {
            $this->messenger()->addError('There was an error updating the chat.');
            return $view;
        }

        $formData = $form->getData();

        try {
            $response = $api->update('mymodule_chats', $id, [
                'o:title' => $formData['o:title'],
            ]);

            $this->messenger()->addSuccess('Chat updated successfully.');
            return $this->redirect()->toRoute('admin/mymodule-chat/show', ['id' => $id]);
        } catch (\Exception $e) {
            $this->messenger()->addError('Error updating chat: ' . $e->getMessage());
            return $view;
        }
    }

    public function deleteAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');

        $id = $this->params('id');

        try {
            $api->delete('mymodule_chats', $id);
            $this->messenger()->addSuccess('Chat deleted successfully.');
        } catch (\Exception $e) {
            $this->messenger()->addError('Error deleting chat: ' . $e->getMessage());
        }

        return $this->redirect()->toRoute('admin/mymodule-chat');
    }

    public function showAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');
        $identity = $services->get('Omeka\AuthenticationService')->getIdentity();

        $id = $this->params('id');
        $chat = $api->read('mymodule_chats', $id)->getContent();

        // Get user's chats for sidebar
        $chats = $api->search('mymodule_chats', [
            'owner_id' => $identity->getId(),
            'sort_by' => 'created',
            'sort_order' => 'DESC',
        ])->getContent();

        $view = new ViewModel([
            'chat' => $chat,
            'chats' => $chats,
        ]);
        return $view;
    }

    public function loadMessagesAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');

        $chatId = $this->params()->fromQuery('chat_id');

        if (!$chatId) {
            $result = new JsonModel(['error' => 'Chat ID is required']);
            $result->setTerminal(true);
            return $result;
        }

        $messages = $api->search('mymodule_messages', [
            'chat_id' => $chatId,
            'sort_by' => 'created',
            'sort_order' => 'ASC',
        ])->getContent();

        $messagesArray = [];
        foreach ($messages as $message) {
            $messagesArray[] = [
                'role' => $message->role(),
                'content' => $message->content(),
                'created' => $message->created()->format('Y-m-d H:i:s'),
            ];
        }

        $result = new JsonModel(['messages' => $messagesArray]);
        $result->setTerminal(true);
        return $result;
    }

    public function queryAction()
    {
        $request = $this->getRequest();
        if (!$request instanceof \Laminas\Http\Request || !$request->isPost()) {
            $result = new JsonModel(['error' => 'Method not allowed']);
            $result->setTerminal(true);
            return $result;
        }

        $content = $request->getContent();
        $data = json_decode($content, true);
        $message = $data['message'] ?? '';
        $chatId = $data['chat_id'] ?? null;

        if (empty($message)) {
            $result = new JsonModel(['error' => 'Message is empty']);
            $result->setTerminal(true);
            return $result;
        }

        if (!$chatId) {
            $result = new JsonModel(['error' => 'Chat ID is required']);
            $result->setTerminal(true);
            return $result;
        }

        $services = $this->getEvent()->getApplication()->getServiceManager();
        $settings = $services->get('Omeka\Settings');
        $api = $services->get('Omeka\ApiManager');

        $apiUrl = $settings->get('my_module_anythingllm_api_url', '');
        $apiKey = $settings->get('my_module_anythingllm_api_key', '');
        $workspaceSlug = $settings->get('my_module_anythingllm_workspace_slug', 'default');

        if (empty($apiUrl) || empty($apiKey) || empty($workspaceSlug)) {
            $result = new JsonModel(['error' => 'AnythingLLM not configured properly']);
            $result->setTerminal(true);
            return $result;
        }

        try {
            // Save user message
            $api->create('mymodule_messages', [
                'o:chat' => ['o:id' => $chatId],
                'o:role' => 'user',
                'o:content' => $message,
            ]);

            // Get conversation history
            $messages = $api->search('mymodule_messages', [
                'chat_id' => $chatId,
                'sort_by' => 'created',
                'sort_order' => 'ASC',
            ])->getContent();

            $conversationHistory = [];
            foreach ($messages as $msg) {
                $conversationHistory[] = [
                    'role' => $msg->role(),
                    'content' => $msg->content(),
                ];
            }

            // Call AnythingLLM
            $llmService = new AnythingLLMService($apiUrl, $apiKey, $workspaceSlug);
            $response = $llmService->sendMessage($message, $conversationHistory);

            // Extract reply and sources from AnythingLLM response
            $reply = $response['textResponse'] ?? $response['response'] ?? 'No response';
            $sources = $response['sources'] ?? [];

            // Append sources to reply if available
            if (!empty($sources)) {
                $reply .= "\n\n---\n**Sources used:**\n";
                foreach ($sources as $source) {
                    $sourceTitle = $source['title'] ?? 'Unknown';
                    $reply .= "- {$sourceTitle}\n";
                }
            }

            // Save assistant message
            $api->create('mymodule_messages', [
                'o:chat' => ['o:id' => $chatId],
                'o:role' => 'assistant',
                'o:content' => $reply,
            ]);

            $result = new JsonModel(['reply' => $reply]);
            $result->setTerminal(true);
            return $result;

        } catch (\Exception $e) {
            $result = new JsonModel(['error' => 'Error: ' . $e->getMessage()]);
            $result->setTerminal(true);
            return $result;
        }
    }

    public function syncAction()
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $api = $services->get('Omeka\ApiManager');
        $settings = $services->get('Omeka\Settings');
        $dispatcher = $services->get('Omeka\Job\Dispatcher');

        $view = new ViewModel();

        // Initialize variables with defaults
        $itemSets = [];
        $lastSync = null;

        if (!$this->getRequest()->isPost()) {
            // Get available resource classes
            $resourceClasses = $api->search('resource_classes', [
                'vocabulary_namespace_uri' => 'https://github.com/ihabChaker/KitchenExchange#',
            ])->getContent();

            // Get available item sets
            $itemSets = $api->search('item_sets', [])->getContent();

            // Get last sync time
            $lastSync = $settings->get('my_module_last_anythingllm_sync');

            $view->setVariable('resourceClasses', $resourceClasses);
            $view->setVariable('itemSets', $itemSets);
            $view->setVariable('lastSync', $lastSync);

            return $view;
        }

        // Process form submission
        $data = $this->params()->fromPost();

        $resourceTypes = $data['resource_types'] ?? ['Recipe'];
        $itemSets = $data['item_sets'] ?? [];
        $fullSync = isset($data['full_sync']) ? (bool) $data['full_sync'] : false;
        $batchSize = isset($data['batch_size']) ? (int) $data['batch_size'] : 50;

        try {
            // Dispatch the sync job
            $job = $dispatcher->dispatch('MyModule\Job\SyncToAnythingLLM', [
                'resource_types' => $resourceTypes,
                'item_sets' => $itemSets,
                'full_sync' => $fullSync,
                'batch_size' => $batchSize,
            ]);

            $this->messenger()->addSuccess(sprintf(
                'Sync job started (Job #%d). Check the Jobs page for progress.',
                $job->getId()
            ));

            return $this->redirect()->toRoute('admin/id', [
                'controller' => 'job',
                'action' => 'show',
                'id' => $job->getId()
            ]);

        } catch (\Exception $e) {
            $this->messenger()->addError('Error starting sync job: ' . $e->getMessage());
            $view->setVariable('itemSets', $itemSets);
            $view->setVariable('lastSync', $lastSync);
            return $view;
        }
    }
}
