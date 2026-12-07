<?php

return [
    'media' => [
        'type' => [
            'preview' => 'Превью',
            'image'   => 'Изображение',
            'video'   => 'Видео',
        ],
        'description' => [
            'preview' => 'Основное превью товара',
            'image'   => 'Дополнительное изображение товара',
            'video'   => 'Видео-демонстрация товара',
        ],
    ],

    'contacts' => [
        'schedule' => [
            'daily' => 'Ежедневно',
            'weekdays' => 'По будням',
            'weekends' => 'По выходным',
        ],
    ],

    'price_lists' => [
        'types' => [
            'draft' => 'Черновик',
            'processing' => 'Загрузка данных',
            'active' => 'Активный',
            'failed' => 'Ошибка данных',
        ],
    ],

    'products' => [
        'tags' => [
            'popular' => 'Популярные',
            'sale' => 'Со скидкой',
        ],
    ],

    'requests' => [
        'types' => [
            'base' => 'Базовая заявка',
            'delivery' => 'Доставка',
            'order_one_click' => 'Заказ в один клик',
        ],

        'meta' => [
            'message' => 'Сообщение',
            'address' => 'Адрес доставки',
            'time' => 'Дата доставки',
            'product_id' => 'Товар',
        ],
    ],

    'order' => [
        'preview_reason' => [
            'not_found' => 'Товар не найден',
            'inactive'  => 'Товар недоступен',
            'out_of_stock' => 'Нет в наличии',
            'no_price'  => 'Нет цены в вашем регионе',
        ],
    ],

    'catalog' => [
        'related' => [
            'all_of' => 'Все «:name»',
            'all_catalog' => 'Все товары',
        ],
    ],
];
