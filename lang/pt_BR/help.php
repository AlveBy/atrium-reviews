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
            'summary' => 'Avaliações deixadas pelos visitantes, com nota de 1 a 5, aguardando um moderador antes de aparecer.',
            'about' => 'Uma avaliação é sobre o site como um todo ou sobre um registro, como um produto ou uma loja. Ela chega como “Nova” e só aparece no site quando o status é “Publicada”; “Rejeitada” a mantém escondida. A visualização “Kanban” tem uma coluna para cada status: arraste um cartão para publicar ou rejeitar a avaliação.',
            'steps' => [
                'Abra uma avaliação “Nova” e leia.',
                'Mude o status para “Publicada” para mostrá-la no site, ou para “Rejeitada”.',
                'Corrija o texto ou o nome do autor, se preciso, e salve.',
            ],
            'empty' => 'As avaliações que os visitantes enviam pelo site aparecem aqui como “Nova”, até que um moderador as publique.',
        ],
    ],
];
