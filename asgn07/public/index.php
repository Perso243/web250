<?php
require_once __DIR__ . '/../private/initialize.php';
try {
$database = Database::connect();
$statement = $database->query('SELECT DATABASE()');
$database_name = (string) $statement->fetchColumn();
echo '<p>PDO connection successful.</p>';
echo '<p>Database: ' . h($database_name) . '</p>';
} catch (PDOException $exception) {
http_response_code(500);
error_log('asgn07 database error: ' . $exception->getMessage());
echo '<p>Connection failed. Check the local PHP error log.</p>';
}
