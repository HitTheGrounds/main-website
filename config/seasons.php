<?php

// Past-season results, shared by the Past Seasons page and the mobile home page.
return [
    // [logo path, true if the logo only exists in white and needs a dark tile]
    'logos' => [
        'GTN' => ['/images/rankings/gtn.avif'],
        'Synopsys' => ['/images/rankings/synopsys.avif'],
        'Codegen' => ['/partner/codegen.avif'],
        'Virtusa' => ['/images/rankings/virtusa.avif'],
        'SimCentric Technologies' => ['/images/rankings/simcentric.avif'],
        'DirectFN' => ['/images/rankings/directfn.avif', true],
        '99X' => ['/images/rankings/99x.avif'],
        'WSO2' => ['/images/rankings/wso2.avif'],
        'Axonect' => ['/images/rankings/axonect.avif'],
        'BoardOne' => ['/images/teams/ironone.webp'],
    ],

    // year => [champion, runner-up], newest first.
    'results' => [
        2026 => ['GTN', 'Axonect'],
        2025 => ['GTN', 'Synopsys'],
        2024 => ['Synopsys', 'Codegen'],
        2019 => ['Virtusa', 'SimCentric Technologies'],
        2018 => ['DirectFN', '99X'],
        2015 => ['WSO2', 'Virtusa'],
    ],

    // Individual award winners for the newest season: [award, trophy image, player, company, tint].
    'awards' => [
        ['Orange Cap', 'orange_cap', 'Dilan Prasanjith', 'Synopsys', '#FF9248'],
        ['Purple Cap', 'purple_cap', 'Hashen Cooray', 'DirectFN', '#9D78F5'],
        ['Most Valuable Player', 'mvp_male', 'Hashen Cooray', 'DirectFN', '#F2C14E'],
        ['Best Female Player', 'mvp_female', 'Thanya Sihansiri', 'BoardOne', '#E879B9'],
        ['Super Striker (Most Sixes)', 'super_striker', 'Dilan Prasanjith', 'Synopsys', '#F2600C'],
        ['4s of the Tournament', 'most_fours', 'Dilan Prasanjith', 'Synopsys', '#4FB3A5'],
        ['Dot Ball Dominator', 'dot_ball', 'Malinda Rathnayaka', 'Axonect', '#5B8DEF'],
        ['Player of the Match (Final)', 'player_match', 'Nimesha Kumara', 'GTN', '#3FB68B'],
    ],
];
