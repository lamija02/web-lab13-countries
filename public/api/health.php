<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
$commit = getenv('RAILWAY_GIT_COMMIT_SHA') ?: getenv('RENDER_GIT_COMMIT') ?: getenv('GIT_COMMIT') ?: 'local';
echo json_encode(['status' => 'ok', 'commit' => substr($commit, 0, 12)]);
