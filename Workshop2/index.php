<?php
require_once 'functions.php';

$courses = [
    ['title' => 'Web Development',    'level' => 'Beginner', 'weeks' => 6, 'icon' => '🌐',
     'description' => 'Learn HTML, CSS and website design.'],
    ['title' => 'Python Programming', 'level' => 'Beginner', 'weeks' => 8, 'icon' => '🐍',
     'description' => 'Understand programming concepts and logic.'],
    ['title' => 'Database Design',    'level' => 'Advanced', 'weeks' => 5, 'icon' => '🗄️',
     'description' => 'Learn how to store and manage information.'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mindspace | Where Curiosity Meets Possibility</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>MINDSPACE</h1>
        <p>Where Curiosity Meets Possibility</p>
    </header>

    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#contact">Contact</a>
    </nav>

    <main>

        <section id="home" class="welcome">
            <h2>Welcome to Mindspace!</h2>
            <p>
                Explore useful study materials, online courses
                and educational resources to improve your skills.
            </p>
        </section>

        <section id="courses">

            <h2>Featured Courses</h2>
            <div class="course-container">
                <?php foreach ($courses as $course) { ?>
                    <article class="course-card">
                        <div class="course-icon"><?= $course['icon'] ?></div>
                        <h3><?= $course['title'] ?></h3>
                        <p><?= $course['description'] ?></p>
                        <p><strong><?= $course['level'] ?></strong> – <?= formatDuration($course['weeks']) ?></p>
                    </article>
                <?php } ?>
            </div>

            <h2>Beginner Courses</h2>
            <ul>
                <?php foreach (getCoursesByLevel($courses, 'Beginner') as $course) { ?>
                    <li><?= $course['icon'] ?> <?= $course['title'] ?> – <?= formatDuration($course['weeks']) ?></li>
                <?php } ?>
            </ul>

            <h2>Course at a Glance</h2>
            <ul>
                <?php foreach (getCourseSummaries($courses) as $summary) { ?>
                    <li><?= $summary ?></li>
                <?php } ?>
            </ul>
            <p><strong>Total duration: <?= getTotalWeeks($courses) ?> weeks</strong></p>

        </section>

        <section id="resources">

            <h2>Study Materials</h2>

            <ul>
                <li><a href="https://www.w3schools.com/html/" target="_blank">📘 HTML Study Notes</a></li>
                <li><a href="https://www.w3schools.com/css/" target="_blank">🎨 CSS Learning Guide</a></li>
                <li><a href="https://www.programiz.com/" target="_blank">💻 Programming Exercises</a></li>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank">📚 JavaScript Learning Guide</a></li>
            </ul>

            <figure>
                <img src="Mindspace image 2.jpg" alt="Study image">
                <figcaption>
                    Reading and practice are important for learning.
                </figcaption>
            </figure>

        </section>

        <section id="media">

            <h2>Multimedia Learning</h2>

            <h3>Video Lesson</h3>
            <video controls width="400" preload="metadata">
                <source src="Video.mp4" type="video/mp4">
                Your browser does not support video.
            </video>

            <h3>Audio Lesson</h3>
            <audio controls preload="metadata">
                <source src="media/lesson.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>

        </section>

    </main>

    <aside>

        <h2>Latest Announcements</h2>
        <ul>
            <li>Assignment submission is approaching.</li>
            <li>New study materials are available.</li>
            <li>Prepare for upcoming examinations.</li>
        </ul>

        <h3>Study Tip</h3>
        <p>
            Study regularly, take short breaks and
            revise your notes every day.
        </p>

    </aside>

    <footer id="contact">
        <h3>MINDSPACE</h3>
        <p>Where Curiosity Meets Possibility.</p>
        <p>Email: Mindspace@example.com</p>
        <p>&copy; <?= date('Y') ?> Mindspace. All rights reserved.</p>
    </footer>

</body>
</html>