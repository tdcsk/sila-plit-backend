<?php

return [
    'global' => [
        'errors' => [
            'unauthorized' => 'Неавторизован',
            'route_not_found' => 'Маршрут не найден',
            'not_found' => 'Не найдено',
            'internal_server_error' => 'Внутренняя ошибка сервера',
        ],
    ],

    'main' => [
        'validation' => [
            'limit' => [
                'integer' => 'Параметр limit должен быть целым числом.',
                'min'     => 'Параметр limit должен быть больше или равен :min.',
                'max'     => 'Параметр limit не может быть больше :max.',
            ],
        ],
    ],
];
