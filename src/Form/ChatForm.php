<?php
namespace MyModule\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;

class ChatForm extends Form
{
    public function init()
    {
        $this->add([
            'name' => 'o:title',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Chat Title',
            ],
            'attributes' => [
                'required' => true,
                'id' => 'chat-title',
            ],
        ]);

        $this->add([
            'name' => 'submit',
            'type' => Element\Submit::class,
            'attributes' => [
                'value' => 'Save',
                'id' => 'chat-submit',
            ],
        ]);
    }
}
