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
            'summary' => 'Le recensioni dei visitatori, con un voto da 1 a 5, in attesa di un moderatore prima di essere mostrate.',
            'about' => 'Una recensione riguarda il sito nel suo insieme o un singolo record, come un prodotto o un negozio. Arriva come «Nuova» e viene mostrata sul sito solo quando il suo stato è «Pubblicata»; «Rifiutata» la tiene nascosta. La vista «Kanban» ha una colonna per ogni stato: trascina una scheda per pubblicarla o rifiutarla.',
            'steps' => [
                'Apri una recensione «Nuova» e leggila.',
                'Imposta il suo stato su «Pubblicata» per mostrarla sul sito, oppure su «Rifiutata».',
                'Correggi il testo o il nome dell’autore, se serve, e salva.',
            ],
            'empty' => 'Le recensioni che i visitatori inviano dal sito compaiono qui come «Nuova», finché un moderatore non le pubblica.',
        ],
    ],
];
