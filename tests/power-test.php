<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
require __DIR__ . '/../includes/power-function.php';
$cases = [[2,3,8],[5,0,1],[2,-3,0.125],[-2,3,-8],[-2,4,16],[0,5,0],[0,0,1],[1.5,2,2.25],[1,PHP_INT_MIN,1]];
foreach ($cases as [$base,$exp,$expected]) {
    if (abs(power($base,$exp)-$expected) > 1e-12) { throw new RuntimeException('Power test failed.'); }
}
try { power(0,-1); throw new RuntimeException('Expected invalid argument.'); } catch (InvalidArgumentException $e) {}
try { power(1e308,2); throw new RuntimeException('Expected overflow.'); } catch (OverflowException $e) {}
echo "11 power tests passed.\n";
