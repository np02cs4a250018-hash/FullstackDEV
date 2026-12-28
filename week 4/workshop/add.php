<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$values = ['title' => '', 'description' => '', 'level' => 'Beginner', 'weeks' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = readCourseForm($_POST);
    $image = saveImage($errors);
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO lamp_course (title, description, level, weeks, image)
                 VALUES (:title, :description, :level, :weeks, :image)'
            );
            $stmt->execute($values + ['image' => $image]);
            header('Location: index.php#resources');
            exit;
        } catch (PDOException $e) {
            deleteImage($image);
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Add course';
$buttonText = 'Add';
require __DIR__ . '/header.php';
require __DIR__ . '/form.php';
?>
</main>
</body>
</html>
