<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
function escape(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function pageStart(string $title): void { ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= escape($title) ?> | CPIT405 Lab 8</title><link rel="stylesheet" href="style.css"></head><body><header><div class="wrap"><strong>CPIT405 / Lab 8</strong><nav><a href="index.php">Home</a><a href="power.php">Power</a><a href="demo.php">PHP demo</a><a href="databases.php">Databases</a></nav></div></header><main class="wrap"><h1><?= escape($title) ?></h1>
<?php }
function pageEnd(): void { ?><footer>Osama Mazhud Alghamdi · 2336767</footer></main></body></html><?php }
