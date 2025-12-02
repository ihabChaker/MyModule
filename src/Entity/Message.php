<?php
namespace MyModule\Entity;

use DateTime;
use Omeka\Entity\AbstractEntity;

/**
 * @Entity
 * @Table(name="mymodule_message")
 */
class Message extends AbstractEntity
{
    /**
     * @Id
     * @Column(type="integer")
     * @GeneratedValue
     */
    protected $id;

    /**
     * @ManyToOne(targetEntity="MyModule\Entity\Chat")
     * @JoinColumn(nullable=false, onDelete="CASCADE")
     */
    protected $chat;

    /**
     * @Column(type="string", length=50)
     */
    protected $role;

    /**
     * @Column(type="text")
     */
    protected $content;

    /**
     * @Column(type="datetime")
     */
    protected $created;

    public function __construct()
    {
        $this->created = new DateTime('now');
    }

    public function getId()
    {
        return $this->id;
    }

    public function setChat(Chat $chat)
    {
        $this->chat = $chat;
    }

    public function getChat()
    {
        return $this->chat;
    }

    public function setRole($role)
    {
        $this->role = $role;
    }

    public function getRole()
    {
        return $this->role;
    }

    public function setContent($content)
    {
        $this->content = $content;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function getCreated()
    {
        return $this->created;
    }
}
