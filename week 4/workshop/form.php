<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150" value="<?= e($values['title']) ?>" required>
  <label for="description">Description</label>
  <textarea id="description" name="description" maxlength="500" rows="4" required><?= e($values['description']) ?></textarea>
  <label for="level">Level</label>
  <select id="level" name="level">
    <?php foreach (LEVELS as $level): ?>
      <option value="<?= e($level) ?>"<?= $values['level'] === $level ? ' selected' : '' ?>><?= e($level) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="weeks">Weeks</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= e($values['weeks']) ?>" required>
  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
  <button type="submit" class="pill pill-orange"><?= e($buttonText) ?></button>
  <a href="index.php#resources">Cancel</a>
</form>
