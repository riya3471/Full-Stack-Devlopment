<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Object Oriented Programming",
        "description" => "Learn Classes, Objects, Encapsulation, Inheritance, Polymorphism and Abstraction.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Code on a laptop screen",
        "category" => ["Level" => "Beginner", "Length" => "12 weeks"]
    ],
    [
        "title" => "Full Stack Web Development",
        "description" => "Develop dynamic websites using HTML, CSS, JavaScript and backend technologies.",
        "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=600",
        "alt" => "Developer working with code on a monitor",
        "category" => ["Level" => "Intermediate", "Length" => "12 weeks"]
    ],
    [
        "title" => "Database Systems",
        "description" => "Learn SQL, ER Models, Normalization and Database Design.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database code displayed on a screen",
        "category" => ["Level" => "Beginner", "Length" => "12 weeks"]
    ],
    [
        "title" => "Computer Networks",
        "description" => "Understand network architecture, protocols and internet communication.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
        "alt" => "Network cables plugged into a switch",
        "category" => ["Level" => "Advanced", "Length" => "12 weeks"]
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIC Learning Space</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Biratnagar International College</h1>
        <h2>Learning Resources</h2>
        <p>Explore resources to enhance your learning experience.</p>
        <p>Affiliated with the University of Wolverhampton.</p>
    </header>

    <nav>
        <ul class="nav-menu">
            <li><a href="#home">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#multimedia">Multimedia</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <div class="container">
        <main>

            <section id="home">
                <h2>Welcome to BIC Learning Space</h2>
                <p>
                    This platform provides students with access to course materials,
                    tutorials, workshops, multimedia content, and academic resources
                    to support learning and development.
                </p>
            </section>

            <section id="courses">
                <h2>BIC Course Modules</h2>
                <div class="course-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span class="level <?= strtolower($course["category"]["Level"]) ?>">
                                <?= $course["category"]["Level"] ?>
                            </span>
                            <span class="duration"><?= formatDuration((int) $course["category"]["Length"]) ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="beginner">
                <h2>Beginner Courses</h2>
                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="card">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span class="level <?= strtolower($course["category"]["Level"]) ?>">
                                <?= $course["category"]["Level"] ?>
                            </span>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section id="glance">
                <h2>Course at a Glance</h2>
                <ul class="summary">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <section id="resources">
                <h2>Learning Resources</h2>
                <ul>
                    <li>Lecture Notes</li>
                    <li>Workshop Sheets</li>
                    <li>Past Question Papers</li>
                    <li>Assignment Briefs</li>
                    <li>Programming Exercises</li>
                    <li>GTA</li>
                </ul>
                <figure>
                    <img src="https://media.istockphoto.com/id/2227836893/photo/multiethnic-students-studying-together-at-secondary-school.jpg?s=612x612&w=0&k=20&c=k_7GfE6BLBfAZ1c3BkJZC5GP2qTHLTRWz3XF_XPFcM4="
                         alt="Students studying together">
                    <figcaption>BIC students collaborating and learning together.</figcaption>
                </figure>
            </section>

            <section>
                <h2>Latest Tutorials</h2>
                <div class="tutorials">
                    <article class="card">
                        <h3>HTML Fundamentals</h3>
                        <p>Learn the structure and semantic elements of a webpage.</p>
                    </article>
                    <article class="card">
                        <h3>CSS Flexbox</h3>
                        <p>Create flexible and responsive layouts.</p>
                    </article>
                    <article class="card">
                        <h3>CSS Grid</h3>
                        <p>Build two-dimensional layouts using rows and columns.</p>
                    </article>
                </div>
            </section>

            <section id="multimedia">
                <h2>Educational Multimedia</h2>

                <h3>Learning Video (YouTube)</h3>
                <iframe src="https://www.youtube.com/embed/gLlUHK7T6qI?si=MiQoJ091fwoIWTR2" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

                <h3>Learning Video (Local File)</h3>
                <video controls>
                    <source src="video.mp4" type="video/mp4">
                    Your browser does not support video.

                <h3>Learning Audio</h3>
                <audio controls>
                    <source src="audio.mp3" type="audio/mpeg">
                    Your browser does not support audio.
                </audio>
            </section>

        </main>

        <aside>
            <h2>Announcements</h2>
            <div class="notice">
                <h4>Workshop Submission</h4>
                <p>Submit Week 2 Workshop before Sunday.</p>
            </div>
            <div class="notice">
                <h4>Library Update</h4>
                <p>New programming books are available in the library.</p>
            </div>
            <div class="notice">
                <h4>Exam Preparation</h4>
                <p>Revision materials have been uploaded.</p>
            </div>
        </aside>
    </div>

    <footer id="contact">
        <h3>Biratnagar International College</h3>
        <p>Affiliated with the University of Wolverhampton</p>
        <p>Biratnagar, Nepal</p>
        <p>&copy; 2026 BIC Learning Space</p>
    </footer>
</body>
</html>