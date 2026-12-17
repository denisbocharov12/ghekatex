<?php

/*
| Съёмка на фабрике: какой кадр куда идёт.
|
| Ключ — запись на сайте, значение — имя файла без расширения. Префикс
| `bw:` берёт кадр из чёрно-белой серии, без префикса — из цветной.
|
| Принцип отбора: цвет там, где он несёт смысл — изделия, категории,
| материалы, лукбук и обложка главной. Чёрно-белое там, где работает
| атмосфера и процесс — участки производства, новости, площадки, кадры
| полноэкранного меню: монохром не спорит с тёмной сценой интерфейса.
*/

return [
    // Категории: в кадре узнаваемый предмет одежды
    'categories' => [
        'dresses' => '0P5A9178',
        'blouses' => '0P5A8713',
        'knitwear' => '0P5A8195',
        'outerwear' => '0P5A8224',
        'trousers' => '0P5A8852',
        'uniforms' => '0P5A8253',
    ],

    // Обложки изделий
    'products' => [
        'midi-wrap-dress' => '0P5A9200',
        'silk-blouse' => '0P5A9978',
        'cotton-shirt' => '0P5A8899',
        'jersey-tee' => '0P5A8204',
        'wool-blazer' => '0P5A9847',
        'linen-trousers' => '0P5A8950',
        'pleated-skirt' => '0P5A8145',
        'hotel-uniform-set' => '0P5A8856',
    ],

    // Галерея изделия: пара кадров того же сюжета
    'product_galleries' => [
        'midi-wrap-dress' => ['0P5A9198', '0P5A9206'],
        'silk-blouse' => ['0P5A9977', '0P5A9988'],
        'cotton-shirt' => ['0P5A8891', '0P5A8884'],
        'jersey-tee' => ['0P5A8200', '0P5A8204'],
        'wool-blazer' => ['0P5A9834', '0P5A9855'],
        'linen-trousers' => ['0P5A8949', '0P5A8943'],
        'pleated-skirt' => ['0P5A9102', '0P5A9104'],
        'hotel-uniform-set' => ['0P5A8253', '0P5A8713'],
    ],

    // Услуги: процесс в монохроме, подбор материалов — в цвете
    'services' => [
        'cmt-production' => 'bw:0P5A7946',
        'model-development' => 'bw:0P5A9834',
        'quality-control' => 'bw:0P5A8238',
        'fabric-sourcing' => '0P5A9114',
    ],

    // Участки производства
    'facilities' => [
        'cutting' => 'bw:0P5A8329',
        'sewing' => 'bw:0P5A7959',
        'finishing' => 'bw:0P5A8280',
        'quality-lab' => 'bw:0P5A9167',
    ],

    // Материалы: цвет и фактура крупно
    'fabrics' => [
        'cotton-poplin' => '0P5A9106',
        'crepe' => '0P5A9096',
        'jersey' => '0P5A8970',
        'linen' => '0P5A9130',
        'silk' => '0P5A9988',
        'viscose' => '0P5A9114',
        'wool-suiting' => '0P5A8834',
    ],

    // Новости
    'posts' => [
        'new-cutting-line-2026' => 'bw:0P5A8446',
        'quality-lab-report' => 'bw:0P5A9254',
        'sustainable-packaging' => 'bw:0P5A9246',
        'nearshoring-europe' => 'bw:0P5A7967',
        'milano-unica-2026' => 'bw:0P5A9135',
    ],

    // Медиа-альбомы: цех — монохром, лукбук — цвет
    'albums' => [
        'production-floor' => ['bw:0P5A7946', 'bw:0P5A7972', 'bw:0P5A8307', 'bw:0P5A8408'],
        'lookbook' => ['0P5A9178', '0P5A9834', '0P5A8713'],
    ],

    // Площадки
    'offices' => [
        'office' => 'bw:0P5A9218',
        'factory' => 'bw:0P5A7964',
    ],

    // Обложки слайдов главной, по порядку сортировки
    'slides' => ['0P5A7950', '0P5A8341', '0P5A8479'],

    // Сертификаты: нейтральные кадры шва и фактуры
    'certificates' => ['bw:0P5A8968', 'bw:0P5A8970', 'bw:0P5A9096', 'bw:0P5A9102'],

    // Статические страницы
    'pages' => [
        'about' => 'bw:0P5A8231',
    ],

    // Картинка для соцсетей по умолчанию
    'og_image' => '0P5A7950',

    // Кадры разделов в полноэкранном меню: оно тёмное, монохром уместнее
    'menu' => [
        'menu-1' => 'bw:0P5A7946',
        'menu-2' => 'bw:0P5A9801',
        'menu-3' => '0P5A8713',
        'menu-4' => 'bw:0P5A8238',
        'menu-5' => 'bw:0P5A9135',
        'menu-6' => 'bw:0P5A9218',
    ],
];
