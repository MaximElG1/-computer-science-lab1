<?php
declare(strict_types=1);
require __DIR__ . '/robot.php';
require __DIR__ . '/maze.php';

foreach (maps() as $name => $map) {
    showResult("$name BFS", bfs(parseMaze($map)));
}
