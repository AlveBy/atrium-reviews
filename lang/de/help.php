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
            'summary' => 'Bewertungen von Besuchern, mit einer Note von 1 bis 5, die auf einen Moderator warten, bevor sie erscheinen.',
            'about' => 'Eine Bewertung betrifft die Website als Ganzes oder einen einzelnen Eintrag, etwa ein Produkt oder eine Filiale. Sie kommt als „Neu“ an und erscheint auf der Website erst, wenn ihr Status „Veröffentlicht“ ist; „Abgelehnt“ hält sie verborgen. Die Ansicht „Kanban“ hat eine Spalte pro Status: Ziehen Sie eine Karte, um die Bewertung zu veröffentlichen oder abzulehnen.',
            'steps' => [
                'Öffnen Sie eine Bewertung mit dem Status „Neu“ und lesen Sie sie.',
                'Setzen Sie ihren Status auf „Veröffentlicht“, um sie auf der Website zu zeigen, oder auf „Abgelehnt“.',
                'Korrigieren Sie bei Bedarf den Text oder den Namen des Verfassers und speichern Sie.',
            ],
            'empty' => 'Bewertungen, die Besucher über die Website senden, erscheinen hier als „Neu“, bis ein Moderator sie veröffentlicht.',
        ],
    ],
];
