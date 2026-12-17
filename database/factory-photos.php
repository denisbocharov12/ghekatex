<?php

/*
| Съёмка на фабрике: какой кадр куда идёт.
|
| Ключ — запись на сайте, значение — имя файла из каталога со съёмкой
| (без расширения). Отобрано из цветной серии: чёрно-белая дублирует те же
| сюжеты, поэтому в дело идёт только цвет.
*/

return [
    // Категории изделий: узнаваемый предмет одежды в кадре
    'categories' => [
        'dresses' => '0P5A9178',
        'blouses' => '0P5A8713',
        'knitwear' => '0P5A8195',
        'outerwear' => '0P5A8224',
        'trousers' => '0P5A9025',
        'uniforms' => '0P5A8852',
    ],

    // Обложки изделий
    'products' => [
        'midi-wrap-dress' => '0P5A9206',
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
        'midi-wrap-dress' => ['0P5A9198', '0P5A9200'],
        'silk-blouse' => ['0P5A9977', '0P5A9988'],
        'cotton-shirt' => ['0P5A8891', '0P5A8884'],
        'jersey-tee' => ['0P5A8200', '0P5A8204'],
        'wool-blazer' => ['0P5A9834', '0P5A9855'],
        'linen-trousers' => ['0P5A8949', '0P5A8943'],
        'pleated-skirt' => ['0P5A9102', '0P5A9104'],
        'hotel-uniform-set' => ['0P5A8253', '0P5A8713'],
    ],

    // Услуги: процесс, а не предмет
    'services' => [
        'cmt-production' => '0P5A7950',
        'model-development' => '0P5A9849',
        'quality-control' => '0P5A8232',
        'fabric-sourcing' => '0P5A9114',
    ],

    // Участки производства
    'facilities' => [
        'cutting' => '0P5A8325',
        'sewing' => '0P5A7959',
        'finishing' => '0P5A8082',
        'quality-lab' => '0P5A9168',
    ],

    // Материалы: фактура крупно
    'fabrics' => [
        'cotton-poplin' => '0P5A8884',
        'crepe' => '0P5A9096',
        'jersey' => '0P5A8970',
        'linen' => '0P5A8950',
        'silk' => '0P5A9988',
        'viscose' => '0P5A9114',
        'wool-suiting' => '0P5A8834',
    ],

    // Новости
    'posts' => [
        'new-cutting-line-2026' => '0P5A8741',
        'quality-lab-report' => '0P5A8235',
        'sustainable-packaging' => '0P5A8253',
        'nearshoring-europe' => '0P5A7967',
        'milano-unica-2026' => '0P5A9130',
    ],

    // Медиа-альбомы: порядок кадров внутри альбома
    'albums' => [
        'production-floor' => ['0P5A7944', '0P5A7972', '0P5A8297', '0P5A8648'],
        'lookbook' => ['0P5A9178', '0P5A9834', '0P5A8713'],
    ],

    // Площадки
    'offices' => [
        'office' => '0P5A9905',
        'factory' => '0P5A7953',
    ],

    // Обложки слайдов главной, по порядку сортировки
    'slides' => ['0P5A7950', '0P5A8341', '0P5A8479'],

    // Сертификаты, по порядку: нейтральные кадры материала и шва
    'certificates' => ['0P5A8891', '0P5A8970', '0P5A9096', '0P5A9102'],

    // Статические страницы
    'pages' => [
        'about' => '0P5A7947',
    ],

    // Картинка для соцсетей по умолчанию
    'og_image' => '0P5A7950',

    // Кадры разделов в полноэкранном меню
    'menu' => [
        'menu-1' => '0P5A7950',
        'menu-2' => '0P5A7947',
        'menu-3' => '0P5A8713',
        'menu-4' => '0P5A8232',
        'menu-5' => '0P5A9114',
        'menu-6' => '0P5A9905',
    ],
];
