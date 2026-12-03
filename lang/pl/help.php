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
            'summary' => 'Opinie odwiedzających, z oceną od 1 do 5, czekające na moderatora, zanim się pojawią.',
            'about' => 'Opinia dotyczy całej witryny albo jednego rekordu, na przykład produktu lub sklepu. Przychodzi jako „Nowa” i jest widoczna w witrynie dopiero wtedy, gdy ma status „Opublikowana”; „Odrzucona” pozostaje ukryta. Widok „Kanban” ma kolumnę dla każdego statusu: przeciągnij kartę, aby opublikować lub odrzucić opinię.',
            'steps' => [
                'Otwórz opinię o statusie „Nowa” i przeczytaj ją.',
                'Ustaw jej status na „Opublikowana”, aby pokazać ją w witrynie, albo na „Odrzucona”.',
                'W razie potrzeby popraw tekst lub imię autora i zapisz.',
            ],
            'empty' => 'Opinie wysyłane przez odwiedzających z witryny pojawiają się tutaj jako „Nowa”, dopóki moderator ich nie opublikuje.',
        ],
    ],
];
