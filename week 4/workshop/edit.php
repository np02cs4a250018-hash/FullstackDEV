<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT title, description, level, weeks, image FROM lamp_course WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$values = $record;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = readCourseForm($_POST);
    $image = saveImage($errors);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE lamp_course
                 SET title = :title, description = :description, level = :level,
                     weeks = :weeks, image = COALESCE(:image, image)
                 WHERE id = :id'
            );
            $stmt->execute($values + ['image' => $image, 'id' => $id]);
            if ($image !== null) {
                deleteImage($record['image']);
            }
            header('Location: index.php#resources');
            exit;
        } catch (PDOException $e) {
            deleteImage($image);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit course';
$buttonText = 'Save changes';
require __DIR__ . '/header.php';
require __DIR__ . '/form.php';
?>
</main>
</body>
</html>
