<?php
// Student: Osama Mazhud Alghamdi | ID: 2336767 | CPIT405 Lab 8
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/database.php';
$databases = []; $error = null;
try { $databases = listDatabases(); }
catch (PDOException $e) { $error = 'Unable to connect to MariaDB. Check that the server is running and the PDO MySQL driver and connection settings are correct.'; }
pageStart('Task 3: Database names');
?>
<p>SQL query: <code>SHOW DATABASES;</code></p>
<?php if ($error !== null): ?><p class="error" role="alert"><?= escape($error) ?></p><?php else: ?><p><?= count($databases) ?> visible database(s)</p><table><thead><tr><th>#</th><th>Database name</th></tr></thead><tbody><?php foreach ($databases as $index => $database): ?><tr><td><?= $index + 1 ?></td><td><?= escape((string)$database) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
<?php pageEnd(); ?>
