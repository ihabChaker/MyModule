<?php
namespace MyModule\Api\Adapter;

use Doctrine\ORM\QueryBuilder;
use Omeka\Api\Adapter\AbstractEntityAdapter;
use Omeka\Api\Request;
use Omeka\Entity\EntityInterface;
use Omeka\Stdlib\ErrorStore;

class ChatAdapter extends AbstractEntityAdapter
{
    protected $sortFields = [
        'id' => 'id',
        'title' => 'title',
        'created' => 'created',
        'modified' => 'modified',
    ];

    public function getResourceName()
    {
        return 'mymodule_chats';
    }

    public function getRepresentationClass()
    {
        return \MyModule\Api\Representation\ChatRepresentation::class;
    }

    public function getEntityClass()
    {
        return \MyModule\Entity\Chat::class;
    }

    public function buildQuery(QueryBuilder $qb, array $query)
    {
        parent::buildQuery($qb, $query);

        // Filter by owner
        if (isset($query['owner_id'])) {
            $qb->andWhere($qb->expr()->eq(
                'omeka_root.owner',
                $this->createNamedParameter($qb, $query['owner_id'])
            ));
        }
    }

    public function hydrate(Request $request, EntityInterface $entity, ErrorStore $errorStore)
    {
        $data = $request->getContent();

        if ($this->shouldHydrate($request, 'o:title')) {
            $entity->setTitle($request->getValue('o:title'));
        }

        if ($this->shouldHydrate($request, 'o:owner')) {
            $owner = $request->getValue('o:owner');
            if (is_array($owner) && isset($owner['o:id'])) {
                $owner = $this->getAdapter('users')->findEntity($owner['o:id']);
            } elseif (is_numeric($owner)) {
                $owner = $this->getAdapter('users')->findEntity($owner);
            }
            $entity->setOwner($owner);
        }

        if ($request->getOperation() === Request::UPDATE) {
            $entity->setModified(new \DateTime('now'));
        }
    }

    public function validateEntity(EntityInterface $entity, ErrorStore $errorStore)
    {
        if (!$entity->getTitle()) {
            $errorStore->addError('o:title', 'Chat title is required.');
        }

        if (!$entity->getOwner()) {
            $errorStore->addError('o:owner', 'Chat owner is required.');
        }
    }
}
