<?php

declare(strict_types=1);

// Challenge: https://www.hackerrank.com/challenges/diagonal-difference/problem
function diagonalDifference(array $arr): int {
    $n = count($arr);
    $sumDiagonal1 = 0;
    $sumDiagonal2 = 0;

    for ($i = 0; $i < $n; $i++) {
        $sumDiagonal1 += $arr[$i][$i];
        $sumDiagonal2 += $arr[$i][$n - $i - 1];
    }

    return abs($sumDiagonal1 - $sumDiagonal2);
}

$fptr = fopen(getenv("OUTPUT_PATH"), "w");

$n = intval(trim(fgets(STDIN)));

$arr = array();

for ($i = 0; $i < $n; $i++) {
    $arr_temp = rtrim(fgets(STDIN));

    $arr[] = array_map('intval', preg_split('/ /', $arr_temp, -1, PREG_SPLIT_NO_EMPTY));
}

$result = diagonalDifference($arr);

fwrite($fptr, $result . "\n");

fclose($fptr);
