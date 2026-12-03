<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

// Machine-translated from English; needs review by a native speaker.

/*
 * The built-in help of the reviews' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/reviews',

    'pages' => [
        'reviews' => [
            'summary' => 'Reseñas que dejan los visitantes, con una valoración de 1 a 5, que esperan a un moderador antes de mostrarse.',
            'about' => 'Una reseña trata del sitio en general o de un registro concreto, como un producto o una tienda. Llega como «Nueva» y solo se muestra en el sitio cuando su estado es «Publicada»; «Rechazada» la mantiene oculta. La vista «Kanban» tiene una columna por estado: arrastre una tarjeta para publicar o rechazar la reseña.',
            'steps' => [
                'Abra una reseña «Nueva» y léala.',
                'Cambie su estado a «Publicada» para mostrarla en el sitio, o a «Rechazada».',
                'Corrija el texto o el nombre del autor si hace falta, y guarde.',
            ],
            'empty' => 'Las reseñas que los visitantes envían desde el sitio aparecen aquí como «Nueva» hasta que un moderador las publica.',
        ],
    ],
];
