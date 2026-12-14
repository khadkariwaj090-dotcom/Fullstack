<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn HTML and CSS.",
      "image" => "htmlcss.png",
      "alt" => "HTML and CSS code on a laptop",
      "category" => [
        "Level" => "Beginner",
        "Length" => formatDuration(6)
      ]
    ],
    [
      "title" => "Databases",
      "description" => "Learn tables and SQL.",
      "image" => "database.png",
      "alt" => "Database server",
      "category" => [
        "Level" => "Intermediate",
        "Length" => formatDuration(5)
      ]
    ],
    [
      "title" => "Mathematics",
      "description" => "Logic, sets and graphs.",
      "image" => "maths.png",
      "alt" => "Math notebook",
      "category" => [
        "Level" => "Beginner",
        "Length" => formatDuration(8)
      ]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LearnNest</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <img src="Logo.png" alt="LearnNest logo" class="logo">
    <h1>LearnNest</h1>
    <p>Learn. Practice. Grow.</p>
  </header>


  <nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#video">Video</a>
    <a href="#audio">Audio</a>
    <a href="#resources">Resources</a>
  </nav>

  <div class="container">

    <main>

      <section id="home">
        <h2>Welcome</h2>
        <p>LearnNest helps students find notes, videos and study guides in one place.</p>
        <figure>
          <img src="courses.png" alt="booom">
        </figure>
      </section>

      <section id="courses">
        <h2>Courses</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
            </article>
          <?php endforeach; ?>
        </div>

        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>

        <p>Total study time: <?= $totalWeeks ?> weeks</p>
      </section>

      <section id="video">
        <h2>Video Lesson</h2>
        <video controls src=""></video>
      </section>

      <section id="audio">
        <h2>Study Podcast</h2>
        <audio controls src=""></audio>
      </section>

      <section id="resources">
        <h2>Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org">MDN Web Docs</a></li>
          <li><a href="https://flexboxfroggy.com">Flexbox Froggy</a></li>
          <li><a href="https://cssgridgarden.com">Grid Garden</a></li>
        </ul>
      </section>

    </main>

    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>Week 2 notes are out</li>
        <li>Live Q&amp;A on Friday</li>
        <li>Revision workshop next week</li>
      </ul>
    </aside>

  </div>

  <footer>
    <p>LearnNest - Week 1 Workshop</p>
    <p>Email: hello@learnnest.com</p>
    <p>Itahari, Nepal</p>
  </footer>

</body>
</html>