<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn HTML and CSS to build websites.",
      "image" => "images/web-development.png",
      "alt" => "Web Development course",
      "category" => [
        "Level" => "Beginner",
        "Length" => "6 weeks"
      ]
    ],
    [
      "title" => "Data Science",
      "description" => "Learn how to work with data.",
      "image" => "images/data-science.png",
      "alt" => "Data Science course",
      "category" => [
        "Level" => "Intermediate",
        "Length" => "8 weeks"
      ]
    ],
    [
      "title" => "Programming Basics",
      "description" => "Learn the basics of programming.",
      "image" => "images/programming.png",
      "alt" => "Programming Basics course",
      "category" => [
        "Level" => "Beginner",
        "Length" => "5 weeks"
      ]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>LearnHub</h1>
    <p>Student Learning Resource Platform</p>
  </header>

  <nav>
    <a href="#courses">Courses</a>
    <a href="#tutorials">Tutorials</a>
    <a href="#media">Video and Audio</a>
    <a href="#footer">Contact</a>
  </nav>

  <div class="container">

    <main>
      <section id="courses">
        <h2>Courses</h2>
        <p>Here are some courses available for students.</p>

        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> - <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article>
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> - <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="tutorials">
        <h2>Tutorials</h2>
        <article>
          <h3>Study Steps</h3>
          <ol>
            <li>Read your notes.</li>
            <li>Practice with exercises.</li>
            <li>Revise before the exam.</li>
          </ol>
        </article>
        <article>
          <h3>Useful Links</h3>
          <ul>
            <li><a href="https://developer.mozilla.org/">MDN Web Docs</a></li>
            <li><a href="https://www.w3schools.com/">W3Schools</a></li>
          </ul>
        </article>
      </section>

      <section id="media">
        <h2>Video and Audio</h2>
        <figure>
          <video controls width="400">
            <source src="media/intro.mp4" type="video/mp4">
          </video>
          <figcaption>Introduction video</figcaption>
        </figure>
        <audio controls>
          <source src="media/audio.mpeg" type="audio/mpeg">
        </audio>
      </section>
    </main>

    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>New notes added.</li>
        <li>Workshop starts Monday.</li>
      </ul>
      <h2>Quick Links</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
      </ul>
    </aside>

  </div>

  <footer id="footer">
    <section>
      <h3>LearnHub</h3>
      <p>Learning resources for students.</p>
    </section>
    <section>
      <h3>Contact</h3>
      <p>support@learnhub.com</p>
    </section>
    <p class="copy">&copy; 2026 LearnHub</p>
  </footer>

</body>
</html>
