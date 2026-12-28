<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function e($value) {
    return htmlspecialchars((string) $value);
}

function formatDuration($weeks) {
    return (int) $weeks === 1 ? '1 week' : (int) $weeks . ' weeks';
}

function getCoursesByLevel($courses, $level) {
    return array_filter($courses, fn($c) => $c['level'] === $level);
}

function getCourseSummaries($courses) {
    return array_map(fn($c) => $c['title'] . ' (' . formatDuration($c['weeks']) . ')', $courses);
}

function getTotalWeeks($courses) {
    return array_reduce($courses, fn($t, $c) => $t + (int) $c['weeks'], 0);
}

// Reads and validates the add/edit fields. Returns [values, errors].
function readCourseForm($post) {
    $v = [];
    foreach (['title', 'description', 'level', 'weeks'] as $k) {
        $v[$k] = is_string($post[$k] ?? null) ? trim($post[$k]) : '';
    }
    $errors = [];
    if ($v['title'] === '' || mb_strlen($v['title']) > 150) {
        $errors[] = 'Title is required (150 characters maximum).';
    }
    if ($v['description'] === '' || mb_strlen($v['description']) > 500) {
        $errors[] = 'Description is required (500 characters maximum).';
    }
    if (!in_array($v['level'], LEVELS, true)) {
        $errors[] = 'Choose a level.';
    }
    if (filter_var($v['weeks'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 52]]) === false) {
        $errors[] = 'Weeks must be a whole number from 1 to 52.';
    }
    return [$v, $errors];
}

// Validates and saves the uploaded image. Returns the new filename or null.
function saveImage(array &$errors) {
    $file = $_FILES['file'] ?? null;
    if ($file === null || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }
    if ($errors) {
        return null; // do not keep a file when other fields are wrong
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $name)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }
    return $name;
}

function deleteImage($name) {
    if (!empty($name)) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
