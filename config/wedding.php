<?php

return [
    'couple' => env('WEDDING_COUPLE', 'Ana & Lucas'),
    'date' => env('WEDDING_DATE', '2028-10-26 12:30'),
    'ends_at' => env('WEDDING_ENDS_AT', '2028-10-26 17:30'),
    'timezone' => 'America/Sao_Paulo',
    'city' => env('WEDDING_CITY', 'Mogi das Cruzes, SP'),
    'venue' => [
        'place' => env('WEDDING_VENUE_PLACE', 'Condomínio'),
        'address' => env('WEDDING_VENUE_ADDRESS', 'Mogi das Cruzes - SP'),
    ],
    'schedule' => [
        ['time' => '12h30', 'label' => 'Chegada'],
        ['time' => '13h30', 'label' => 'Buffet'],
        ['time' => '17h30', 'label' => 'Fim do buffet'],
    ],
    'menu' => [
        ['time' => 'A partir das 13h30', 'title' => 'Entradas', 'items' => ['Barquinha de salpicão de frango', 'Batata recheada com bacon e cheddar', 'Canapés de tomate seco']],
        ['time' => 'Em seguida', 'title' => 'Prato principal', 'items' => ['Rondelli quatro queijos', 'Penne', 'Filé de frango ao molho de maracujá']],
        ['time' => 'Em seguida', 'title' => 'Acompanhamentos', 'items' => ['Arroz branco', 'Molho italiano', 'Molho branco', 'Queijo parmesão']],
        ['time' => 'Em seguida', 'title' => 'Saladas', 'items' => ['Salada colorida', 'Salada de folhas', 'Salada de vinagrete', 'Salada verão']],
        ['time' => 'Das 13h30 às 17h30', 'title' => 'Bebidas', 'items' => ['Suco natural de frutas da época (dois sabores)', 'Refrigerante normal e zero', 'Água mineral']],
        ['time' => 'No final', 'title' => 'Sobremesa', 'items' => ['Bolo com sorvete']],
    ],
];
