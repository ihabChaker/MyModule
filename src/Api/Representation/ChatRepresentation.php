<?php
namespace MyModule\Api\Representation;

use Omeka\Api\Representation\AbstractEntityRepresentation;

class ChatRepresentation extends AbstractEntityRepresentation
{
    public function getControllerName()
    {
        return 'chat';
    }

    public function getJsonLdType()
    {
        return 'o:MyModuleChat';
    }

    public function getJsonLd()
    {
        $owner = $this->resource->getOwner();
        $modified = $this->resource->getModified();

        return [
            'o:id' => $this->resource->getId(),
            'o:title' => $this->resource->getTitle(),
            'o:owner' => $owner ? $owner->getReference() : null,
            'o:created' => $this->getDateTime($this->resource->getCreated()),
            'o:modified' => $modified ? $this->getDateTime($modified) : null,
        ];
    }

    public function id()
    {
        return $this->resource->getId();
    }

    public function title()
    {
        return $this->resource->getTitle();
    }

    public function owner()
    {
        return $this->getAdapter('users')
            ->getRepresentation($this->resource->getOwner());
    }

    public function created()
    {
        return $this->resource->getCreated();
    }

    public function modified()
    {
        return $this->resource->getModified();
    }
}
