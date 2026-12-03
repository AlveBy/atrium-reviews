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
            'summary' => 'Ziyaretçilerin 1’den 5’e kadar puanla bıraktığı yorumlar; gösterilmeden önce bir moderatörü bekler.',
            'about' => 'Bir yorum sitenin bütünü ya da ürün veya mağaza gibi tek bir kayıt hakkındadır. “Yeni” olarak gelir ve sitede ancak durumu “Yayınlandı” olduğunda gösterilir; “Reddedildi” onu gizli tutar. “Kanban” görünümünde her durum için bir sütun vardır: yayımlamak veya reddetmek için kartı sürükleyin.',
            'steps' => [
                '“Yeni” bir yorumu açın ve okuyun.',
                'Sitede göstermek için durumunu “Yayınlandı” ya da “Reddedildi” yapın.',
                'Gerekirse metni veya yazarın adını düzeltin ve kaydedin.',
            ],
            'empty' => 'Ziyaretçilerin siteden gönderdiği yorumlar, bir moderatör yayımlayana kadar “Yeni” olarak burada görünür.',
        ],
    ],
];
