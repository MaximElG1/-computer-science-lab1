<?php
declare(strict_types=1);
require __DIR__ . '/robot.php';
require __DIR__ . '/maze.php';

set_error_handler(function ($level, $message) {
    throw new ErrorException($message);
});

function verify(bool $ok, string $test): void
{
    if (!$ok) {
        throw new RuntimeException($test);
    }
}

function verifyRoute(array $maze, array $result, string $name): void
{
    $path = $result['path'];
    verify($path[0] === $maze['start'], "$name start");
    verify($result['moves'] === count($path) - 1, "$name moves");
    verify((end($path) === $maze['goal']) === ($result['status'] === 'found'), "$name goal");
    foreach ($path as $i => [$r, $c]) {
        verify(canMove($maze['grid'], [$r, $c]), "$name cell $i");
        if ($i > 0) {
            [$prevR, $prevC] = $path[$i - 1];
            verify(abs($prevR - $r) + abs($prevC - $c) === 1, "$name step $i");
        }
    }
}

verify(turnRobot(0, -1) === 3 && turnRobot(3, 1) === 0, 'turn');
verify(!canStep(['S.G'], 0, -1) && !canStep(['S.G'], 0, 3), 'bounds');
foreach (maps() as $name => $map) {
    $maze = parseMaze($map);
    $actual = runRobot($map);
    $reference = rightHand($maze);
    foreach (['status', 'moves', 'checks', 'path'] as $field) {
        verify($actual[$field] === $reference[$field], "$name $field");
    }
    verifyRoute($maze, $actual, $name);
    $shortest = bfs($maze);
    if ($shortest['status'] === 'found') {
        verifyRoute($maze, $shortest, "$name BFS");
    }
    echo "$name OK\n";
}
foreach (invalidMaps() as $name => $map) {
    try {
        runRobot($map);
        throw new RuntimeException("$name accepted");
    } catch (InvalidArgumentException $error) {
        echo "$name OK\n";
    }
}
