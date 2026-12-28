<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$filter = is_string($_GET['filter'] ?? null) ? trim($_GET['filter']) : '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if (in_array($filter, LEVELS, true)) {
    $where[] = 'level = :filter';
    $params['filter'] = $filter;
} else {
    $filter = '';
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM lamp_course' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));
$page = min($page, $totalPages);

$stmt = $pdo->prepare(
    'SELECT id, title, description, level, weeks, image FROM lamp_course'
    . $whereSql . ' ORDER BY id DESC LIMIT :limit OFFSET :offset'
);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// The sections below the list use every course, not just this page.
$all = $pdo->prepare('SELECT title, description, level, weeks, image FROM lamp_course ORDER BY id');
$all->execute();
$allCourses = $all->fetchAll();
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lamplight | Study resources for students who start late</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@400;500;700&family=DM+Mono&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
  <a class="brand" href="#top">
    <img src="images/lamp-desk.jpg" alt="Lamplight logo: a desk lit by a small orange lamp">
    <span>Lamplight</span>
  </a>
  <nav aria-label="Main">
    <ul class="nav-list">
      <li><a href="#top">Home</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#watch-listen">Watch &amp; Listen</a></li>
      <li><a href="#notice-board">Notice board</a></li>
      <li><a href="add.php">Add course</a></li>
    </ul>
  </nav>
  <a class="pill pill-light" href="#resources">Start studying</a>
</header>

<main id="top">

  <section class="hero">
    <span class="chip c1"><i style="background:#FF5A2C"></i>Past papers</span>
    <span class="chip c2"><i style="background:#9CC9FF"></i>Short notes</span>
    <span class="chip c3"><i style="background:#FF9ACB"></i>Video lessons</span>
    <span class="chip c4"><i style="background:#FFD25A"></i>Lab guides</span>
    <div class="hero-text">
      <h1>Exam in nine days?<br>Start here.</h1>
      <p>Lamplight is a small collection of notes, past papers and short videos for first and second year computing students. No sign-up. No fluff.</p>
      <div class="hero-btns">
        <a class="pill pill-ghost" href="#watch-listen">Watch a lesson</a>
        <a class="pill pill-orange" href="#resources">Find my subject</a>
      </div>
    </div>
  </section>

  <section class="strip" aria-label="Subjects covered">
    <ul class="strip-track">
      <li>Web Development</li><li>Databases</li><li>Networking</li><li>Algorithms</li><li>Java Basics</li><li>Discrete Maths</li><li>Operating Systems</li>
      <li aria-hidden="true">Web Development</li><li aria-hidden="true">Databases</li><li aria-hidden="true">Networking</li><li aria-hidden="true">Algorithms</li><li aria-hidden="true">Java Basics</li><li aria-hidden="true">Discrete Maths</li><li aria-hidden="true">Operating Systems</li>
    </ul>
  </section>

  <section class="intro" id="about">
    <p class="label">About the project</p>
    <div class="intro-body">
      <h2>Made by students who stayed up too late, for students who still have to.</h2>
      <p>It started as a shared folder of notes in a group chat. Now it is organised, searchable by eye, and free. Everything here was checked against the lecture slides before it went up.</p>
      <ul class="stats">
        <li><strong>212</strong><span>past paper questions, with answers</span></li>
        <li><strong>38</strong><span>one-page note sheets</span></li>
        <li><strong>14</strong><span>short video walkthroughs</span></li>
      </ul>
    </div>
  </section>

  <section class="light" id="how">
    <div class="how-grid">
      <article class="how-text">
        <p class="label dark">How it works</p>
        <h2>Pick a subject. Read one page. Try one question.</h2>
        <p>That is the whole method. Small steps are easier to start, and starting is the hard part.</p>
        <a class="pill pill-dark" href="#resources">See the subjects</a>
      </article>
      <aside class="week-card" aria-label="Example weekly progress card">
        <h3>This week</h3>
        <p class="muted">Example plan for a Databases student</p>
        <p class="big">72%</p>
        <p class="muted">of the SQL notes finished</p>
        <ul class="tag-row">
          <li>Joins</li><li>Normalisation</li><li>Keys</li><li>Past paper</li>
        </ul>
      </aside>
    </div>
  </section>

  <div class="layout" id="resources">
    <div class="layout-main">

      <section>
        <h2>Pick a subject</h2>
        <form method="get" action="index.php#resources" class="search-form">
          <input type="search" name="q" placeholder="Search" aria-label="Search" value="<?= e($search) ?>">
          <select name="filter" aria-label="Level">
            <option value="">All levels</option>
            <?php foreach (LEVELS as $level): ?>
              <option value="<?= e($level) ?>"<?= $filter === $level ? ' selected' : '' ?>><?= e($level) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="pill pill-orange">Search</button>
          <a href="index.php#resources">Reset</a>
        </form>
        <div class="cards">
          <?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
          <?php foreach ($rows as $row): ?>
          <article class="card">
            <?php if (!empty($row['image'])): ?>
              <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="">
            <?php endif; ?>
            <div class="card-body">
              <h3><?= e($row['title']) ?></h3>
              <p><?= e($row['description']) ?></p>
              <p><?= e($row['level']) ?>, <?= formatDuration($row['weeks']) ?></p>
              <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <nav class="pages" aria-label="Pages">
          <?php for ($i = 1; $i <= $totalPages; $i++):
              $link = array_filter(['q' => $search, 'filter' => $filter], 'strlen') + ['page' => $i]; ?>
            <a href="<?= e('index.php?' . http_build_query($link) . '#resources') ?>"<?= $i === $page ? ' aria-current="page"' : '' ?>><?= $i ?></a>
          <?php endfor; ?>
        </nav>
      </section>

      <section id="beginner-courses">
        <h2>Beginner courses</h2>
        <div class="cards">
          <?php if (!$beginnerCourses): ?><p>No records found.</p><?php endif; ?>
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <?php if (!empty($course['image'])): ?>
              <img src="uploads/<?= rawurlencode($course['image']) ?>" alt="">
            <?php endif; ?>
            <div class="card-body">
              <h3><?= e($course['title']) ?></h3>
              <p><?= e($course['description']) ?></p>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="at-a-glance">
        <h2>Course at a glance</h2>
        <ul class="glance">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section>
        <h2>One idea, explained properly</h2>
        <article class="idea">
          <h3>Why we write the header first</h3>
          <p>A page without structure is a pile of text. Start with the outline, then fill it in:</p>
          <ol>
            <li>Write <code>header</code>, <code>nav</code>, <code>main</code> and <code>footer</code> with nothing inside.</li>
            <li>Add one heading to each part.</li>
            <li>Only then add paragraphs and images.</li>
          </ol>
          <figure>
            <img src="images/lamp-desk.jpg" alt="A cream notebook on a dark desk under an orange desk lamp">
            <figcaption>Figure 1. Late-night study desk, the mood this site is named after.</figcaption>
          </figure>
        </article>
      </section>

      <section id="watch-listen">
        <h2>Watch &amp; listen</h2>
        <div class="media-row">
          <article class="media-box">
            <h3>How to read a past paper</h3>
            <video controls preload="metadata" width="640" height="360">
              <source src="media/past-paper-method.mp4" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <p>Three habits that save marks. About 10 seconds.</p>
          </article>
          <article class="media-box">
            <h3>Late night loop</h3>
            <audio controls preload="metadata">
              <source src="media/late-night-loop.mp3" type="audio/mpeg">
              Your browser does not support the audio tag.
            </audio>
            <p>A short instrumental to put on while you work. Turn on repeat and forget about it.</p>
          </article>
        </div>
      </section>

    </div>

    <aside class="layout-side" id="notice-board" aria-label="Notice board">
      <section class="side-box">
        <h2>Notice board</h2>
        <ul class="plain">
          <li><b>Mon:</b> SQL joins sheet added.</li>
          <li><b>Wed:</b> Study room 2 open until 9 pm.</li>
          <li><b>Fri:</b> Mock quiz for Networking goes live.</li>
        </ul>
      </section>
      <section class="side-box">
        <h2>Useful links</h2>
        <ul class="plain">
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Khan Academy</a></li>
        </ul>
      </section>
      <section class="side-box">
        <h2>Most opened</h2>
        <ol>
          <li>SQL joins sheet</li>
          <li>Flexbox in one page</li>
          <li>Sorting trace tables</li>
        </ol>
      </section>
    </aside>
  </div>

</main>

<footer class="site-footer">
  <div>
    <h2>Lamplight</h2>
    <p>A student project built with HTML, CSS and PHP for the Full Stack Web Development workshop.</p>
  </div>
  <div>
    <h2>Pages</h2>
    <ul class="plain">
      <li><a href="#about">About</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#watch-listen">Watch &amp; Listen</a></li>
    </ul>
  </div>
  <div>
    <h2>Say hi</h2>
    <p>hello@lamplight.example</p>
    <p>Replies within a day or two.</p>
  </div>
  <p class="copy">&copy; 2026 Lamplight. Made in Nepal.</p>
</footer>

</body>
</html>
