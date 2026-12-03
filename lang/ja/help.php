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
            'summary' => '訪問者が書いた 1 から 5 の評価付きのレビューです。表示されるのはモデレーターの確認後です。',
            'about' => 'レビューはサイト全体か、商品や店舗のような一つのレコードについてのものです。届いたレビューは「新規」で、ステータスが「公開」になって初めてサイトに表示されます。「却下」にすると非表示のままです。「カンバン」ビューにはステータスごとに列があり、カードをドラッグして公開や却下ができます。',
            'steps' => [
                '「新規」のレビューを開いて読みます。',
                'サイトに表示するにはステータスを「公開」に、表示しないなら「却下」にします。',
                '必要ならテキストや投稿者の名前を直して保存します。',
            ],
            'empty' => '訪問者がサイトから送ったレビューは、モデレーターが公開するまで「新規」としてここに表示されます。',
        ],
    ],
];
