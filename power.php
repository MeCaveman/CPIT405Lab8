<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/power-function.php';
$base = isset($_POST['base']) && is_string($_POST['base']) ? $_POST['base'] : '2';
$exponent = isset($_POST['exponent']) && is_string($_POST['exponent']) ? $_POST['exponent'] : '3';
$result = null; $error = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $number = filter_var($base, FILTER_VALIDATE_FLOAT);
    $integer = filter_var($exponent, FILTER_VALIDATE_INT);
    if (!isset($_POST['base'], $_POST['exponent']) || !is_string($_POST['base']) || !is_string($_POST['exponent']) || $number === false || !is_finite($number) || $integer === false) {
        $error = 'Enter a finite numeric base and an integer exponent.';
    } else {
        try { $result = power($number, $integer); }
        catch (InvalidArgumentException | OverflowException $e) { $error = $e->getMessage(); }
    }
}
pageStart('Task 1: Power function');
?>
<form method="post" class="panel"><label for="base">Base</label><input id="base" name="base" type="number" step="any" required value="<?= escape($base) ?>"><label for="exponent">Exponent (integer)</label><input id="exponent" name="exponent" type="number" step="1" required value="<?= escape($exponent) ?>"><button type="submit">Calculate</button></form>
<?php if ($error !== null): ?><p class="error" role="alert"><?= escape($error) ?></p><?php elseif ($result !== null): ?><p class="result" role="status"><?= escape($base) ?> ^ <?= escape($exponent) ?> = <strong><?= escape((string)$result) ?></strong></p><?php endif; ?>
<?php pageEnd(); ?>
