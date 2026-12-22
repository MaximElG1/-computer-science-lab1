<?php
declare(strict_types=1);

// Нумерация по часовой стрелке, начиная с севера.
const STEPS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

function turnRobot(int $direction, int $quarterTurns): int
{
    $result = ($direction + $quarterTurns) % 4;
    return $result < 0 ? $result + 4 : $result;
}

function canStep(array $map, int $row, int $col): bool
{
    return $row >= 0 && $row < count($map)
        && $col >= 0 && $col < strlen($map[$row])
        && $map[$row][$col] !== '#';
}

function atGoal(array $position, array $goal): bool
{
    return $position === $goal;
}

function endpoints(array $map): array
{
    if (!$map || !is_string($map[0]) || $map[0] === '') {
        throw new InvalidArgumentException('Пустая карта');
    }
    $width = strlen($map[0]);
    $points = ['S' => [], 'G' => []];
    foreach ($map as $row => $line) {
        if (!is_string($line) || strlen($line) !== $width) {
            throw new InvalidArgumentException('Строки разной длины');
        }
        for ($col = 0; $col < $width; $col++) {
            $cell = $line[$col];
            if (isset($points[$cell])) {
                $points[$cell][] = [$row, $col];
            } elseif ($cell !== '.' && $cell !== '#') {
                throw new InvalidArgumentException("Неизвестный символ в ($row,$col)");
            }
        }
    }
    foreach ($points as $symbol => $positions) {
        if (count($positions) !== 1) {
            throw new InvalidArgumentException("Символ $symbol должен встречаться ровно один раз");
        }
    }
    return [$points['S'][0], $points['G'][0]];
}

function runRobot(array $map): array
{
    $map = array_values($map);
    [$position, $goal] = endpoints($map);
    $direction = 1;
    $path = [$position];
    $visited = [];
    $checks = 0;
    $status = 'found';

    while (!atGoal($position, $goal)) {
        [$row, $col] = $position;
        if (isset($visited[$row][$col][$direction])) {
            $status = 'cycle';
            break;
        }
        $visited[$row][$col][$direction] = true;

        // Направо, прямо, налево, назад. Считаем и закрытые ходы.
        foreach ([1, 0, -1, 2] as $turn) {
            $course = turnRobot($direction, $turn);
            [$dr, $dc] = STEPS[$course];
            $checks++;
            if (canStep($map, $row + $dr, $col + $dc)) {
                $direction = $course;
                $position = [$row + $dr, $col + $dc];
                $path[] = $position;
                continue 2;
            }
        }
        $status = 'trapped';
        break;
    }
    return ['status' => $status, 'moves' => count($path) - 1, 'checks' => $checks, 'path' => $path];
}

function maps(): array
{
    return [
        'A' => ['#######', '#S...G#', '#######'],
        'B' => ['#######', '#S#..G#', '#.#.#.#', '#...#.#', '#######'],
        'C' => ['#####', '#S#G#', '#####'],
        'D' => ['#######', '#S....#', '#.....#', '#..G..#', '#.....#', '#.....#', '#######'],
        'E' => ['S.G'],
        'V1' => file(__DIR__ . '/variant-1.txt', FILE_IGNORE_NEW_LINES),
        'V9' => file(__DIR__ . '/variant-9.txt', FILE_IGNORE_NEW_LINES),
        'Fork' => ['S..G', '.###', '.###'],
    ];
}

function invalidMaps(): array
{
    return ['F1' => [], 'F2' => ['S.', '..G'], 'F3' => ['S.'], 'F4' => ['SSG'], 'F5' => ['S?G']];
}

function showResult(string $name, array $result): void
{
    $points = array_map(fn($p) => "($p[0],$p[1])", $result['path']);
    printf("%s %s moves=%s checks=%d %s\n", $name, $result['status'],
        $result['moves'] ?? '-', $result['checks'], implode(' ', $points));
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    foreach (maps() + invalidMaps() as $name => $map) {
        try {
            showResult($name, runRobot($map));
        } catch (InvalidArgumentException $error) {
            echo "$name Ошибка входа: " . $error->getMessage() . PHP_EOL;
        }
    }
}
