<?php

return [
    'couple' => env('WEDDING_COUPLE', 'Ana & Lucas'),
    'date' => env('WEDDING_DATE', '2028-10-26 12:30'),
    'city' => env('WEDDING_CITY', 'Mogi das Cruzes, SP'),
    'venue' => [
        'place' => env('WEDDING_VENUE_PLACE', 'Condomínio'),
        'address' => env('WEDDING_VENUE_ADDRESS', 'Mogi das Cruzes - SP'),
    ],
    'schedule' => [
        ['time' => '12h30', 'label' => 'Chegada'],
        ['time' => '13h30', 'label' => 'Buffet'],
    ],
];
