<?php

return [
    'entity_manager' => [
        'mapping_classes_paths' => [
            dirname(__DIR__) . '/src/Entity',
        ],
        'proxy_paths' => [
            dirname(__DIR__) . '/data/doctrine-proxies',
        ],
    ],
    'service_manager' => [
        'factories' => [
            'MyModule\AnythingLLMService' => 'MyModule\Service\AnythingLLMServiceFactory',
            'MyModule\OmekaDataExporter' => 'MyModule\Service\OmekaDataExporterFactory',
        ],
    ],
    'api_adapters' => [
        'invokables' => [
            'mymodule_chats' => 'MyModule\Api\Adapter\ChatAdapter',
            'mymodule_messages' => 'MyModule\Api\Adapter\MessageAdapter',
        ],
    ],
    'form_elements' => [
        'invokables' => [
            'MyModule\Form\ChatForm' => 'MyModule\Form\ChatForm',
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            'mymodule' => OMEKA_PATH . '/modules/MyModule/view',
        ],
        'strategies' => [
            'ViewJsonStrategy',
        ],
    ],
    'controllers' => [
        'invokables' => [
            'MyModule\Controller\Chat' => 'MyModule\Controller\ChatController',
        ],
    ],
    'router' => [
        'routes' => [
            'admin' => [
                'child_routes' => [
                    'mymodule-chat' => [
                        'type' => \Laminas\Router\Http\Literal::class,
                        'options' => [
                            'route' => '/chat',
                            'defaults' => [
                                '__NAMESPACE__' => 'MyModule\Controller',
                                'controller' => 'Chat',
                                'action' => 'browse',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'add' => [
                                'type' => \Laminas\Router\Http\Literal::class,
                                'options' => [
                                    'route' => '/add',
                                    'defaults' => [
                                        'action' => 'add',
                                    ],
                                ],
                            ],
                            'edit' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:id/edit',
                                    'defaults' => [
                                        'action' => 'edit',
                                    ],
                                ],
                            ],
                            'delete' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:id/delete',
                                    'defaults' => [
                                        'action' => 'delete',
                                    ],
                                ],
                            ],
                            'show' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:id',
                                    'defaults' => [
                                        'action' => 'show',
                                    ],
                                    'constraints' => [
                                        'id' => '\d+',
                                    ],
                                ],
                            ],
                            'load-messages' => [
                                'type' => \Laminas\Router\Http\Literal::class,
                                'options' => [
                                    'route' => '/load-messages',
                                    'defaults' => [
                                        'action' => 'load-messages',
                                    ],
                                ],
                            ],
                            'query' => [
                                'type' => \Laminas\Router\Http\Literal::class,
                                'options' => [
                                    'route' => '/query',
                                    'defaults' => [
                                        'action' => 'query',
                                    ],
                                ],
                            ],
                            'sync' => [
                                'type' => \Laminas\Router\Http\Literal::class,
                                'options' => [
                                    'route' => '/sync',
                                    'defaults' => [
                                        'action' => 'sync',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'navigation' => [
        'AdminModule' => [
            [
                'label' => 'LLM Chat',
                'route' => 'admin/mymodule-chat',
                'resource' => 'MyModule\Controller\Chat',
                'privilege' => 'browse',
                'pages' => [
                    [
                        'label' => 'Sync to AnythingLLM',
                        'route' => 'admin/mymodule-chat/sync',
                        'resource' => 'MyModule\Controller\Chat',
                        'privilege' => 'sync',
                    ],
                ],
            ],
        ],
    ],
];