<?php
namespace MyModule\Api\Adapter;

use Doctrine\ORM\QueryBuilder;
use Omeka\Api\Adapter\AbstractEntityAdapter;
use Omeka\Api\Request;
use Omeka\Entity\EntityInterface;
use Omeka\Stdlib\ErrorStore;

class MessageAdapter extends AbstractEntityAdapter
{
    protected $sortFields = [
        'id' => 'id',
        'created' => 'created',
    ];

    public function getResourceName()
    {
        return 'mymodule_messages';
    }

    public function getRepresentationClass()
    {
        return \MyModule\Api\Representation\MessageRepresentation::class;
    }

    public function getEntityClass()
    {
        return \MyModule\Entity\Message::class;
    }

    public function buildQuery(QueryBuilder $qb, array $query)
    {
        parent::buildQuery($qb, $query);

        // Filter by chat
        if (isset($query['chat_id'])) {
            $qb->andWhere($qb->expr()->eq(
                'omeka_root.chat',
                $this->createNamedParameter($qb, $query['chat_id'])
            ));
        }

        // Filter by role
        if (isset($query['role'])) {
            $qb->andWhere($qb->expr()->eq(
                'omeka_root.role',
                $this->createNamedParameter($qb, $query['role'])
            ));
        }
    }

    public function hydrate(Request $request, EntityInterface $entity, ErrorStore $errorStore)
    {
        $data = $request->getContent();

        if ($this->shouldHydrate($request, 'o:chat')) {
            $chat = $request->getValue('o:chat');
            if (is_array($chat) && isset($chat['o:id'])) {
                $chat = $this->getAdapter('mymodule_chats')->findEntity($chat['o:id']);
            } elseif (is_numeric($chat)) {
                $chat = $this->getAdapter('mymodule_chats')->findEntity($chat);
            }
            $entity->setChat($chat);
        }

        if ($this->shouldHydrate($request, 'o:role')) {
            $entity->setRole($request->getValue('o:role'));
        }

        if ($this->shouldHydrate($request, 'o:content')) {
            $entity->setContent($request->getValue('o:content'));
        }
    }

    public function validateEntity(EntityInterface $entity, ErrorStore $errorStore)
    {
        if (!$entity->getChat()) {
            $errorStore->addError('o:chat', 'Message chat is required.');
        }

        if (!$entity->getRole()) {
            $errorStore->addError('o:role', 'Message role is required.');
        }

        if (!in_array($entity->getRole(), ['user', 'assistant'])) {
            $errorStore->addError('o:role', 'Message role must be either "user" or "assistant".');
        }

        if (!$entity->getContent()) {
            $errorStore->addError('o:content', 'Message content is required.');
        }
    }
}
