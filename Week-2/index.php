
<?php


require_once 'functions.php';

$courses = [
    [
        "title" => "HTML and CSS",
        "description" => "Learn the building blocks of accessible, well-designed websites.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80",
        "alt" => "Students learning computer skills together",
        "link" => "https://www.w3schools.com/html/",
        "category" => [
            "Level" => "Beginner",
            "Length" => 6
        ]
    ],

    [
        "title" => "Java programming",
        "description" => "Practice programming logic, syntax and the fundamentals of Java.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80",
        "alt" => "Java source code displayed on a computer screen",
        "link" => "https://www.w3schools.com/java/",
        "category" => [
            "Level" => "Intermediate",
            "Length" => 8
        ]
    ],

    [
        "title" => "Python programming",
        "description" => "Explore Python fundamentals through clear examples and practice.",
        "image" => "https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=800&q=80",
        "alt" => "Close-up of software code on a monitor",
        "link" => "https://www.w3schools.com/python/",
        "category" => [
            "Level" => "Beginner",
            "Length" => 5
        ]
    ]
];


// TASK 3: Built-in array functions

// 3.1 array_filter()
$beginnerCourses = getCoursesByLevel($courses, "Beginner");

// 3.2 array_map()
$courseSummaries = getCourseSummaries($courses);

// 3.3 array_reduce()
$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Courses, tutorials, study resources and multimedia for students.">

    <title>Study Commons</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->

    <header class="site-header">
        <div class="site-header-inner">

            <h1>Study Commons</h1>

            <p class="site-tagline">
                Learn at your pace. Build skills for what comes next.
            </p>

        </div>
    </header>


    <!-- NAVIGATION -->

    <nav class="site-nav" aria-label="Main navigation">

        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>

    </nav>


    <main id="home">

        <!-- WELCOME SECTION -->

        <section class="welcome" aria-labelledby="welcome-title">

            <h2 id="welcome-title">Find a good place to start.</h2>

            <p>
                Explore practical courses, trusted references and study materials
                selected to help you keep making progress.
            </p>

            <a class="welcome-link" href="#courses">
                Browse courses <span aria-hidden="true">&rarr;</span>
            </a>

        </section>


        <div class="layout">

            <div class="content">


                <!-- TASK 2: AVAILABLE COURSES -->

                <section id="courses" class="content-section"
                         aria-labelledby="courses-title">

                    <div class="section-heading">
                        <h2 id="courses-title">Available courses</h2>
                    </div>

                    <div class="courses">

                        <?php foreach ($courses as $course): ?>

                            <article class="course-card">

                                <figure>

                                    <img
                                        src="<?= htmlspecialchars($course["image"]) ?>"
                                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                                        width="800"
                                        height="500"
                                        loading="lazy"
                                    >

                                    <figcaption>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </figcaption>

                                </figure>

                                <div class="course-details">

                                    <h3>
                                        <?= htmlspecialchars($course["title"]) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course["description"]) ?>
                                    </p>

                                    <a href="<?= htmlspecialchars($course["link"]) ?>">
                                        Explore course
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                    <p>
                                        Duration:
                                        <?= formatDuration($course["category"]["Length"]) ?>
                                    </p>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- TASK 3.1: BEGINNER COURSES -->

                <section class="content-section">

                    <div class="section-heading">
                        <h2>Beginner Courses</h2>
                    </div>

                    <div class="courses">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course-card">

                                <figure>

                                    <img
                                        src="<?= htmlspecialchars($course["image"]) ?>"
                                        alt="<?= htmlspecialchars($course["alt"]) ?>"
                                        width="800"
                                        height="500"
                                        loading="lazy"
                                    >

                                    <figcaption>
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </figcaption>

                                </figure>

                                <div class="course-details">

                                    <h3>
                                        <?= htmlspecialchars($course["title"]) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course["description"]) ?>
                                    </p>

                                    <a href="<?= htmlspecialchars($course["link"]) ?>">
                                        Explore course
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                    <p>
                                        Duration:
                                        <?= formatDuration($course["category"]["Length"]) ?>
                                    </p>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>


                <!-- TASK 3.2: COURSE AT A GLANCE -->

                <section class="content-section">

                    <div class="section-heading">
                        <h2>Course at a glance</h2>
                    </div>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= htmlspecialchars($summary) ?></li>

                        <?php endforeach; ?>

                    </ul>

                </section>


                <!-- TASK 3.3: TOTAL STUDY DURATION -->

                <section class="content-section">

                    <div class="section-heading">
                        <h2>Total Study Duration</h2>
                    </div>

                    <p>
                        Total study time:
                        <strong><?= formatDuration($totalWeeks) ?></strong>
                    </p>

                </section>


                <!-- LEARNING RESOURCES -->

                <section id="resources" class="content-section">

                    <div class="section-heading">
                        <h2>Learning resources</h2>
                    </div>

                    <div class="resource-list">

                        <article class="resource-item">

                            <h3>HTML documentation</h3>

                            <p>
                                Reference for elements, page structure and accessible markup.
                            </p>

                            <a href="https://developer.mozilla.org/en-US/docs/Web/HTML">
                                Read the HTML guide
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        </article>


                        <article class="resource-item">

                            <h3>CSS documentation</h3>

                            <p>
                                Explore styling, responsive layouts and modern CSS features.
                            </p>

                            <a href="https://developer.mozilla.org/en-US/docs/Web/CSS">
                                Read the CSS guide
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        </article>


                        <article class="resource-item">

                            <h3>Programming tutorials</h3>

                            <p>
                                Build skills with step-by-step lessons and examples.
                            </p>

                            <a href="https://www.w3schools.com/">
                                Browse tutorials
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        </article>

                    </div>

                </section>


                <!-- MULTIMEDIA -->

                <section id="media" class="content-section">

                    <div class="section-heading">
                        <h2>Multimedia learning</h2>
                    </div>

                    <div class="media-grid">

                        <article class="media-item">

                            <h3>Educational video</h3>

                            <video controls playsinline preload="metadata"
                                poster="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80">

                                <source src="video.mp4" type="video/mp4">

                                Your browser does not support HTML video.

                            </video>

                        </article>


                        <article class="media-item">

                            <h3>Educational audio</h3>

                            <audio controls preload="metadata">

                                <source src="audio.mp3" type="audio/mpeg">

                                Your browser does not support HTML audio.

                            </audio>

                        </article>

                    </div>

                </section>

            </div>


            <!-- SIDEBAR -->

            <aside class="sidebar" aria-label="Study information">

                <section class="sidebar-section">

                    <h2>Study schedule</h2>

                    <ul class="schedule-list">

                        <li><span>Monday</span><span>HTML</span></li>
                        <li><span>Tuesday</span><span>CSS</span></li>
                        <li><span>Wednesday</span><span>Java</span></li>
                        <li><span>Thursday</span><span>Python</span></li>
                        <li><span>Friday</span><span>Practice</span></li>

                    </ul>

                </section>


                <section class="announcement">

                    <h2>Consistency counts</h2>

                    <p>
                        Short, regular practice makes new ideas easier to remember.
                    </p>

                </section>

            </aside>

        </div>

    </main>


    <!-- FOOTER -->

    <footer class="site-footer">

        <p>
            Study Commons
            <span aria-hidden="true">&middot;</span>
            Keep learning, one step at a time.
        </p>

    </footer>

</body>
</html>
