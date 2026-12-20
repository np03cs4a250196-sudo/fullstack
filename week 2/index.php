<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Build your first responsive web page using HTML and CSS.",
        "image" => "images/course-web.svg",
        "alt" => "A code editor window showing HTML and CSS code",
        "modules" => [
            "Module 1: HTML structure",
            "Module 2: CSS styling",
            "Module 3: Flexbox and Grid"
        ],
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn_web_development"
    ],
    [
        "title" => "Mathematics Essentials",
        "description" => "Strengthen algebra, functions and problem-solving skills.",
        "image" => "images/course-math.svg",
        "alt" => "A curve on a graph beside the symbols pi r squared and sum x squared",
        "modules" => [
            "Module 1: Algebra review",
            "Module 2: Functions and graphs",
            "Module 3: Practice problems"
        ],
        "category" => [
            "Level" => "All levels",
            "Length" => 8
        ],
        "link" => "https://www.khanacademy.org/math"
    ],
    [
        "title" => "Science Explorers",
        "description" => "Discover the basics of physics, chemistry and biology through experiments.",
        "image" => "images/course-science.svg",
        "alt" => "A glass laboratory flask with green liquid next to an atom symbol",
        "modules" => [
            "Module 1: Matter and energy",
            "Module 2: Chemical reactions",
            "Module 3: Living systems"
        ],
        "category" => [
            "Level" => "Intermediate",
            "Length" => 10
        ],
        "link" => "https://www.khanacademy.org/science"
    ],
    [
        "title" => "English Communication",
        "description" => "Improve speaking, writing and presentation skills for study and work.",
        "image" => "images/course-language.svg",
        "alt" => "Two speech bubbles saying Hello and Namaste",
        "modules" => [
            "Module 1: Everyday conversation",
            "Module 2: Academic writing",
            "Module 3: Presentations"
        ],
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ],
        "link" => "https://www.ted.com/talks"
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
  <meta name="description" content="EduNest is a free student learning resource platform with courses, study materials, video lessons and audio study aids.">
  <title>EduNest | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body id="top">

  <a class="skip-link" href="#main-content">Skip to main content</a>

  <!-- ===================== HEADER ===================== -->
  <header class="site-header">
    <div class="brand">
      <img src="images/logo.svg" alt="EduNest logo: a graduation cap on an indigo square" width="56" height="56">
      <div>
        <h1>EduNest</h1>
        <p class="tagline">Learn. Practice. Grow.</p>
      </div>
    </div>
    <p class="header-note">Free learning resources for every student</p>
  </header>

  <!-- ===================== NAVIGATION ===================== -->
  <nav class="main-nav" aria-label="Main navigation">
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#beginner-courses">Beginner</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Video &amp; Audio</a></li>
      <li><a href="#tips">Study Tips</a></li>
      <li><a href="#announcements">Announcements</a></li>
      <li><a href="#faq">FAQ</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </nav>

  <div class="page-layout">

    <!-- ===================== MAIN CONTENT ===================== -->
    <main id="main-content">

      <!-- Home / hero -->
      <section id="home" class="hero">
        <div class="hero-text">
          <p class="eyebrow">Welcome, students</p>
          <h2>Everything you need to study in one place</h2>
          <p>EduNest brings together short courses, downloadable study guides, video lessons and calming audio for focused revision. Pick a subject, follow the modules at your own pace and track your progress week by week.</p>
          <ul class="stats">
            <li><strong><?= count($featuredCourses) ?></strong> subject areas</li>
            <li><strong>40+</strong> study resources</li>
            <li><strong>100%</strong> free access</li>
          </ul>
          <div class="button-row">
            <a class="btn btn-primary" href="#courses">Browse courses</a>
            <a class="btn btn-outline" href="#media">Watch the intro</a>
          </div>
        </div>
        <figure class="hero-figure">
          <img src="images/hero.svg" alt="Illustration of a study desk with a stack of books, a laptop showing a lesson and a small plant" width="800" height="520">
          <figcaption>A tidy desk makes it easier to start studying.</figcaption>
        </figure>
      </section>

      <!-- Courses -->
      <section id="courses">
        <h2>Featured Courses</h2>
        <p class="section-intro">Each course is split into short modules with notes, examples and a practice quiz.</p>

        <div class="course-grid">
          <?php foreach ($featuredCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" width="600" height="400">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <ul>
                <?php foreach ($course["modules"] as $module): ?>
                <li><?= htmlspecialchars($module) ?></li>
                <?php endforeach; ?>
              </ul>
              <ul class="tag-list">
                <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                <li><?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?></li>
              </ul>
              <a class="card-link" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Start learning</a>
            </div>
          </article>
          <?php endforeach; ?>

          <article class="card card-featured">
            <div class="card-body">
              <p class="eyebrow">Most popular</p>
              <h3>Study Skills Bootcamp</h3>
              <p>A two-week programme that teaches time management, note-taking, active recall and exam preparation. Join the next group and build habits that last through every semester.</p>
              <ul class="tag-list"><li>Time management</li><li>Note-taking</li><li>Exam prep</li></ul>
              <a class="btn btn-light" href="#tips">See the study cycle</a>
            </div>
          </article>

        </div>
      </section>

      <!-- Beginner Courses (array_filter via getCoursesByLevel) -->
      <section id="beginner-courses">
        <h2>Beginner Courses</h2>
        <p class="section-intro">New to these subjects? Start with our beginner-friendly courses.</p>

        <div class="course-grid">
          <?php foreach ($beginnerCourses as $course): ?>
          <article class="card">
            <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" width="600" height="400">
            <div class="card-body">
              <h3><?= htmlspecialchars($course["title"]) ?></h3>
              <p><?= htmlspecialchars($course["description"]) ?></p>
              <ul>
                <?php foreach ($course["modules"] as $module): ?>
                <li><?= htmlspecialchars($module) ?></li>
                <?php endforeach; ?>
              </ul>
              <ul class="tag-list">
                <li><?= htmlspecialchars($course["category"]["Level"]) ?></li>
                <li><?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?></li>
              </ul>
              <a class="card-link" href="<?= htmlspecialchars($course["link"]) ?>" target="_blank" rel="noopener">Start learning</a>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a Glance (array_map & array_reduce via functions) -->
      <section id="course-glance">
        <h2>Course at a Glance</h2>
        <p class="section-intro">Quick overview of all featured courses and their duration.</p>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
          <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></strong></p>
      </section>

      <!-- Resources -->
      <section id="resources">
        <h2>Study Materials Library</h2>
        <p class="section-intro">Trusted websites and documents selected by our team. Links open in a new tab.</p>

        <ul class="resource-list">
          <li>
            <span class="badge badge-docs">Docs</span>
            <div class="resource-info">
              <h3>MDN Web Docs</h3>
              <p>Clear references and tutorials for HTML, CSS and JavaScript.</p>
            </div>
            <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">Open resource</a>
          </li>
          <li>
            <span class="badge badge-video">Lessons</span>
            <div class="resource-info">
              <h3>Khan Academy</h3>
              <p>Free video lessons and exercises in maths, science and more.</p>
            </div>
            <a href="https://www.khanacademy.org/" target="_blank" rel="noopener">Open resource</a>
          </li>
          <li>
            <span class="badge badge-practice">Practice</span>
            <div class="resource-info">
              <h3>freeCodeCamp</h3>
              <p>Hands-on coding challenges with certificates for completed paths.</p>
            </div>
            <a href="https://www.freecodecamp.org/" target="_blank" rel="noopener">Open resource</a>
          </li>
          <li>
            <span class="badge badge-docs">Tutorial</span>
            <div class="resource-info">
              <h3>W3Schools</h3>
              <p>Short, example-driven tutorials with try-it-yourself editors.</p>
            </div>
            <a href="https://www.w3schools.com/" target="_blank" rel="noopener">Open resource</a>
          </li>
          <li>
            <span class="badge badge-book">E-books</span>
            <div class="resource-info">
              <h3>Project Gutenberg</h3>
              <p>Over 70,000 free e-books, ideal for literature and reading practice.</p>
            </div>
            <a href="https://www.gutenberg.org/" target="_blank" rel="noopener">Open resource</a>
          </li>
        </ul>
      </section>

      <!-- Video and audio -->
      <section id="media">
        <h2>Video &amp; Audio Learning</h2>
        <p class="section-intro">Watch a short introduction to the platform, then play some calm background tones while you study.</p>

        <div class="media-grid">
          <article class="media-card">
            <figure>
              <video controls preload="metadata" poster="images/video-poster.jpg" width="1280" height="720">
                <source src="media/intro-video.mp4" type="video/mp4">
                <p>Your browser does not support HTML5 video. <a href="media/intro-video.mp4">Download the video</a> instead.</p>
              </video>
              <figcaption>Video: a 12-second introduction to EduNest and how to study smarter.</figcaption>
            </figure>
            <h3>Platform Introduction</h3>
            <p>See how courses, resources and study tools fit together before you begin.</p>
          </article>

          <article class="media-card">
            <h3>Focus Tones</h3>
            <p>Soft ambient tones with no lyrics, made to help you concentrate during reading and revision sessions.</p>
            <audio controls preload="none">
              <source src="media/focus-tones.mp3" type="audio/mpeg">
              Your browser does not support the HTML5 audio element.
            </audio>
            <ul>
              <li>Length: 30 seconds (loop it in your player)</li>
              <li>Best for: reading, writing and revision</li>
              <li>Volume: keep it low so it stays in the background</li>
            </ul>
          </article>
        </div>
      </section>

      <!-- Study tips -->
      <section id="tips">
        <h2>Study Tips</h2>
        <div class="tips-layout">
          <figure>
            <img src="images/study-cycle.svg" alt="Diagram of a four-step study cycle: plan, study, practice and review, with arrows connecting each step in a loop" width="600" height="400">
            <figcaption>Figure 1: The weekly study cycle. Repeat the four steps every week.</figcaption>
          </figure>
          <article>
            <h3>How to use the cycle</h3>
            <ol>
              <li><strong>Plan:</strong> choose two or three topics and set a start time.</li>
              <li><strong>Study:</strong> work in 25-minute blocks, then take a 5-minute break.</li>
              <li><strong>Practice:</strong> answer quiz questions without looking at your notes.</li>
              <li><strong>Review:</strong> revisit mistakes within 24 hours to make them stick.</li>
            </ol>
            <p>Small sessions done regularly beat one long session the night before an exam.</p>
          </article>
        </div>
      </section>

      <!-- Announcements -->
      <section id="announcements">
        <h2>Announcements</h2>
        <article class="news-item">
          <h3>New Science Lab Guides Available</h3>
          <p class="meta"><time datetime="2027-01-05">5 January 2027</time> &middot; Science Explorers</p>
          <p>Step-by-step guides for six home experiments have been added to the Science Explorers course.</p>
        </article>
        <article class="news-item">
          <h3>Study Skills Bootcamp: Registration Open</h3>
          <p class="meta"><time datetime="2027-01-12">12 January 2027</time> &middot; Bootcamp</p>
          <p>The next two-week group starts on 26 January. Places are free but limited, so join early.</p>
        </article>
        <article class="news-item">
          <h3>Exam Season Revision Weekend</h3>
          <p class="meta"><time datetime="2027-02-06">6 February 2027</time> &middot; Community</p>
          <p>Live question-and-answer sessions will run all weekend for mathematics and English.</p>
        </article>
      </section>

      <!-- FAQ -->
      <section id="faq">
        <h2>Frequently Asked Questions</h2>
        <details>
          <summary>Do I need an account to use EduNest?</summary>
          <p>No. All courses and resources are open, so you can start learning straight away.</p>
        </details>
        <details>
          <summary>How much time should I spend each week?</summary>
          <p>Most students follow one module in about three to four hours per week, split across short sessions.</p>
        </details>
        <details>
          <summary>Can I use the materials on my phone?</summary>
          <p>Yes. The site is fully responsive and works on phones, tablets and computers.</p>
        </details>
      </section>

    </main>

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="sidebar" aria-label="Secondary information">

      <section class="widget">
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#beginner-courses">Beginner courses</a></li>
          <li><a href="#course-glance">Course at a glance</a></li>
          <li><a href="#resources">Study materials</a></li>
          <li><a href="#media">Video &amp; audio</a></li>
          <li><a href="#faq">Help &amp; FAQ</a></li>
        </ul>
      </section>

      <section class="widget">
        <h2>Upcoming Deadlines</h2>
        <ul class="deadline-list">
          <li><span>Maths quiz 1</span> <time datetime="2027-01-15">15 Jan</time></li>
          <li><span>Science lab report</span> <time datetime="2027-01-22">22 Jan</time></li>
          <li><span>Essay draft</span> <time datetime="2027-02-01">1 Feb</time></li>
          <li><span>Web project demo</span> <time datetime="2027-02-10">10 Feb</time></li>
        </ul>
      </section>

      <section class="widget">
        <h2>Popular Topics</h2>
        <ul class="tag-list">
          <li>HTML</li><li>CSS</li><li>Algebra</li><li>Chemistry</li><li>Essay writing</li><li>Time management</li><li>Revision</li>
        </ul>
      </section>

      <section class="widget widget-tip">
        <h2>Tip of the Day</h2>
        <blockquote>
          <p>Explain a topic out loud as if teaching a friend. If you get stuck, you have found what to review.</p>
        </blockquote>
      </section>

    </aside>
  </div>

  <!-- ===================== FOOTER ===================== -->
  <footer id="contact" class="site-footer">
    <div class="footer-grid">
      <section class="footer-about">
        <h2>EduNest</h2>
        <p>A free learning resource platform that helps students find quality study materials, practice regularly and stay organised.</p>
      </section>
      <section>
        <h3>Courses</h3>
        <ul>
          <li><a href="#courses">Web Development</a></li>
          <li><a href="#courses">Mathematics</a></li>
          <li><a href="#courses">Science</a></li>
          <li><a href="#courses">English</a></li>
        </ul>
      </section>
      <section>
        <h3>Explore</h3>
        <ul>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Video &amp; Audio</a></li>
          <li><a href="#tips">Study Tips</a></li>
          <li><a href="#announcements">News</a></li>
        </ul>
      </section>
      <section>
        <h3>Contact</h3>
        <address>
          <p>Email: <a href="mailto:help@edunest.example">help@edunest.example</a></p>
          <p>Phone: +977 1 555 0123</p>
          <p>Open: Sunday to Friday, 9:00 to 17:00</p>
        </address>
      </section>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 EduNest. HTML and CSS project by Pratik Sitaula.</p>
      <p><a href="#top">Back to top</a></p>
    </div>
  </footer>

</body>
</html>
