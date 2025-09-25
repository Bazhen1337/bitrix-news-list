<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = [
    'PARAMETERS' => [
        'IBLOCK_ID' => [
            'NAME' => 'ID инфоблока',
            'TYPE' => 'STRING',
            'DEFAULT' => '',
        ],
        'PAGE_SIZE' => [
            'NAME' => 'Элементов на странице',
            'TYPE' => 'STRING',
            'DEFAULT' => '10',
        ],
    ],
];
?>