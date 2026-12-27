<?php

return [
    'couple' => env('WEDDING_COUPLE', 'Alana & Lucas'),
    'date' => env('WEDDING_DATE', '2027-03-26 12:30'),
    'city' => env('WEDDING_CITY', 'Mogi das Cruzes, SP'),
    'venue' => [
        'place' => env('WEDDING_VENUE_PLACE', 'Condomínio Canto dos Pássaros'),
        'address' => env('WEDDING_VENUE_ADDRESS', 'Estr. do Kiri, 2A - Taiaçupeba, Mogi das Cruzes - SP, 08765-000'),
    ],
    'schedule' => [
        ['time' => '12h30', 'label' => 'Chegada'],
        ['time' => '13h30', 'label' => 'Buffet'],
    ],
];
