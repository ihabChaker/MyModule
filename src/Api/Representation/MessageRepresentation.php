<?php
namespace MyModule\Api\Representation;

use Omeka\Api\Representation\AbstractEntityRepresentation;

class MessageRepresentation extends AbstractEntityRepresentation
{
    public function getControllerName()
    {
        return 'message';
    }

    public function getJsonLdType()
    {
        return 'o:MyModuleMessage';
    }

    public function getJsonLd()
    {
        $chat = $this->resource->getChat();

        return [
            'o:id' => $this->resource->getId(),
            'o:chat' => $chat ? ['o:id' => $chat->getId()] : null,
            'o:role' => $this->resource->getRole(),
            'o:content' => $this->resource->getContent(),
            'o:created' => $this->getDateTime($this->resource->getCreated()),
        ];
    }

    public function id()
    {
        return $this->resource->getId();
    }

    public function chat()
    {
        return $this->getAdapter('mymodule_chats')
            ->getRepresentation($this->resource->getChat());
    }

    public function role()
    {
        return $this->resource->getRole();
    }

    public function content()
    {
        return $this->resource->getContent();
    }

    public function created()
    {
        return $this->resource->getCreated();
    }
}
