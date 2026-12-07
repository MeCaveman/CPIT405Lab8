<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
// PROVISIONAL: the original assessment diagram was unavailable.
require __DIR__ . '/includes/layout.php';
$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
$submitted = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
pageStart('Task 2: Provisional PHP demo');
?>
<p class="notice">The source diagram could not be inspected. This example demonstrates HTML-to-PHP form processing, not a verified translation of the diagram.</p>
<form method="post" class="panel"><label for="name">Name</label><input id="name" name="name" required maxlength="100" value="<?= escape($name) ?>"><button type="submit">Submit</button></form>
<?php if ($submitted): ?>
<?php if ($name === '' || strlen($name) > 100): ?><p class="error" role="alert">Enter a name between 1 and 100 bytes.</p><?php else: ?><p class="result">Hello, <?= escape($name) ?>!</p><?php endif; ?>
<?php endif; pageEnd(); ?>
