<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
// Iterative exponentiation by squaring; supports negative integer exponents.
function power(float $base, int $exponent): float {
    if ($base == 0.0 && $exponent < 0) {
        throw new InvalidArgumentException('Zero cannot have a negative exponent.');
    }
    $result = 1.0;
    if ($exponent < 0) {
        $base = 1.0 / $base;
    }
    // Work toward zero to avoid overflowing when negating PHP_INT_MIN.
    while ($exponent !== 0) {
        if ($exponent % 2 !== 0) { $result *= $base; }
        $exponent = intdiv($exponent, 2);
        if ($exponent !== 0) { $base *= $base; }
    }
    if (!is_finite($result)) { throw new OverflowException('Result exceeds the supported numeric range.'); }
    return $result;
}
