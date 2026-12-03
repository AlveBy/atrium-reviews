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
            'summary' => '访客留下的评价，评分从 1 到 5，经审核员处理后才会显示。',
            'about' => '评价针对整个网站，或针对某条记录，例如商品或门店。评价进来时状态为“新”，只有状态变为“已发布”后才会在网站上显示；“已拒绝”则保持隐藏。“看板”视图为每种状态设一列：拖动卡片即可发布或拒绝。',
            'steps' => [
                '打开一条“新”评价并阅读。',
                '把状态设为“已发布”使其在网站上显示，或设为“已拒绝”。',
                '如有需要，修改文字或作者姓名，然后保存。',
            ],
            'empty' => '访客从网站发送的评价会以“新”状态显示在这里，直到审核员发布它们。',
        ],
    ],
];
