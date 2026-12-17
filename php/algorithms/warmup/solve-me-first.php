<?php

declare(strict_types=1);

// Challenge: https://www.hackerrank.com/challenges/solve-me-first/problem
function solveMeFirst($a, $b): int
{
    return $a + $b;
}

$handle = fopen ("php://stdin","r");
$_a = fgets($handle);
$_b = fgets($handle);
$sum = solveMeFirst((int)$_a,(int)$_b);
print ($sum);
fclose($handle);
?>
