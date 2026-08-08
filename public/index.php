<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'esports-tournament-elo-system-symfony-blade-v2026-b52',
    'category' => 'Esports Live Streaming Tournament & ELO Rating System',
    'tech' => 'PHP / Symfony 7 & Twig/Blade Template Engine',
    'status' => 'OPERATIONAL',
    'timestamp' => time()
]);
