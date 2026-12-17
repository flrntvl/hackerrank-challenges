<?php

declare(strict_types=1);

// Challenge: https://www.hackerrank.com/challenges/a-very-big-sum/problem
/**
 * PHP ints are 64-bit (PHP_INT_MAX ≈ 9.2e18), and the max possible sum is
 * 10 * 10^10 = 1e11, so array_sum() can't overflow here.
 * bcadd() would only be needed for sums beyond PHP_INT_MAX.
 */
function aVeryBigSum(array $ar): int
{
    return array_sum($ar);
}

$fptr = fopen(getenv("OUTPUT_PATH"), "w");

$ar_count = intval(trim(fgets(STDIN)));

$ar_temp = rtrim(fgets(STDIN));

$ar = array_map('intval', preg_split('/ /', $ar_temp, -1, PREG_SPLIT_NO_EMPTY));

$result = aVeryBigSum($ar);

fwrite($fptr, $result . "\n");

fclose($fptr);
