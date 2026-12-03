<?php

/*
 * This file is part of Atrium (https://github.com/AlveBy/atrium).
 * Copyright (c) 2026 AlveBy. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

/*
 * The built-in help of the reviews' pages (see docs/module-help.md).
 */
return [
    'guide' => 'https://atrium.alve-soft.com/docs/modules/reviews',

    'pages' => [
        'reviews' => [
            'summary' => 'Reviews left by visitors, with a rating from 1 to 5, waiting for a moderator before they show.',
            'about' => 'A review is about the site as a whole or about one record, such as a product or a store. It comes in as New and is shown on the site only once its status is Published; Rejected keeps it hidden. The Kanban view has a column for each status: drag a card to publish or reject it.',
            'steps' => [
                'Open a New review and read it.',
                'Set its status to Published to show it on the site, or to Rejected.',
                'Correct the text or the author\'s name, if needed, and save.',
            ],
            'empty' => 'Reviews that visitors send from the site appear here, as New, until a moderator publishes them.',
        ],
    ],
];
