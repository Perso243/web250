<?php
// GRADED ASSIGNMENT: Build the single-bird detail page here.
// TODO: Validate ?id=..., call Bird::find_by_id(), display all seven fields,
// and handle both an invalid ID (400) and a missing bird (404).
// Use htmlspecialchars() or your existing h() helper for database text.

require_once __DIR__ . '/../private/initialize.php';
$error_message = null;
try {
  $pdo = (isset($pdo) && $pdo instanceof PDO) ? $pdo : Database::connect();
  Bird::set_database($pdo);
} catch (PDOException $e) {
  error_log($e->getMessage());
  http_response_code(500);
  exit('Could not load birds. Check the database connection.');
}

try {
  $id = (int) $_GET['id'];
  $bird = Bird::find_by_id($id);
  if ($id < 1) {
    throw new LogicException('invalid');
  } elseif ($bird === null) {
    throw new LogicException('not found');
  }
} catch (LogicException $e) {
  if ($e->getMessage() === 'invalid') {
    error_log('ID is invalid.');
    http_response_code(400);
    $error_message = 'Sorry, the ID you are looking up is invalid!';
  } elseif ($e->getMessage() === 'not found') {
    error_log('Bird not found');
    http_response_code(404);
    $error_message = 'Sorry, no bird with that ID was found!';
  }
}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Bird Details</title>
</head>

<body>
  <h1>Bird Details</h1>
  <?php if ($error_message !== null): ?>
    <p><?= h($error_message) ?></p>
  <?php else: ?>
    <ul>
      <li>Common name: <?= h($bird->common_name) ?></li>
      <li>Scientific name: <?= h($bird->scientific_name) ?></li>
      <li>Family name: <?= h($bird->family_name) ?></li>
      <li>Primary habitat: <?= h($bird->primary_habitat) ?></li>
      <li>Seasonal status: <?= h($bird->seasonal_status) ?></li>
      <li>Description: <?= h($bird->description) ?></li>
    </ul>
  <?php endif; ?>
  <a href="birds.php">Return to birds</a>
</body>

</html>
