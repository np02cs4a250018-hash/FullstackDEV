<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT title, image FROM lamp_course WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM lamp_course WHERE id = :id');
        $del->execute(['id' => $id]);
        deleteImage($record['image']);
        header('Location: index.php#resources');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

$pageTitle = 'Delete course';
require __DIR__ . '/header.php';
?>
  <?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
  <p>Are you sure you want to delete <strong><?= e($record['title']) ?></strong>?</p>
  <form method="post" class="course-form">
    <button type="submit" class="pill pill-orange">Yes, delete</button>
    <a href="index.php#resources">Cancel</a>
  </form>
</main>
</body>
</html>
