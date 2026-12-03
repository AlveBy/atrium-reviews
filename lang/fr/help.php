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
            'summary' => 'Les avis laissés par les visiteurs, notés de 1 à 5, qui attendent un modérateur avant de s’afficher.',
            'about' => 'Un avis porte sur le site dans son ensemble ou sur un enregistrement, comme un produit ou un magasin. Il arrive en « Nouveau » et ne s’affiche sur le site qu’une fois son statut passé à « Publié » ; « Refusé » le garde masqué. La vue « Kanban » a une colonne par statut : faites glisser une carte pour publier ou refuser l’avis.',
            'steps' => [
                'Ouvrez un avis « Nouveau » et lisez-le.',
                'Passez son statut à « Publié » pour l’afficher sur le site, ou à « Refusé ».',
                'Corrigez le texte ou le nom de l’auteur si besoin, puis enregistrez.',
            ],
            'empty' => 'Les avis que les visiteurs envoient depuis le site apparaissent ici en « Nouveau », jusqu’à ce qu’un modérateur les publie.',
        ],
    ],
];
