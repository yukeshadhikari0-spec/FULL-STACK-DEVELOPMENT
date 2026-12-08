<?php
require_once "functions.php";

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Learn semantic HTML, CSS layout and responsive page structure.",
        "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=700&q=80",
        "alt" => "Code displayed on a desktop monitor",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "JavaScript for Beginners",
        "description" => "Use variables, functions and events to build interactive pages.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=700&q=80",
        "alt" => "JavaScript code in a programming editor",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "PHP Fundamentals",
        "description" => "Build dynamic pages with variables, arrays and reusable functions.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=700&q=80",
        "alt" => "PHP code on a laptop screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "Designing Better Presentations",
        "description" => "Structure ideas, use clear visuals and communicate with confidence.",
        "image" => "https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=700&q=80",
        "alt" => "Students collaborating during a presentation",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "3 weeks"
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

require_once "functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Sajha Shelf - Student Learning Resources</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header class="site-header">
		<div class="top-bar">
			<div class="brand">
				<img src="Sajha.jpeg" alt="Sajha Shelf logo">
				<div>
					<h1>Sajha <span><sub>Shelf</sub></span></h1>
					<p>Learn, share and grow</p>
				</div>
			</div>

			<nav aria-label="Main navigation">
				<a href="#home">Home</a>
				<a href="#resources">Resources</a>
				<a href="#courses">Courses</a>
				<a href="#multimedia">Multimedia</a>
				<a href="#contact">Contact</a>
			</nav>
		</div>
	</header>

	<main id="home">
		<section class="hero">
			<div class="hero-copy">
				<p class="eyebrow">Your study companion</p>
				<h2>Everything you need to keep learning.</h2>
				<p>Find notes, video lessons, project guides and useful study tools for your next class.</p>
				<a class="button" href="#resources">Explore resources</a>
			</div>
			<figure class="hero-image">
				<img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80"
				     alt="Students studying together around a table">
				<figcaption>Build knowledge together.</figcaption>
			</figure>
		</section>

		<div class="content-layout">
			<div class="main-content">
				<section id="resources" class="resource-section">
					<div class="section-heading">
						<div>
							<p class="eyebrow">Start here</p>
							<h2>Popular resources</h2>
						</div>
						<a href="#courses">View all</a>
					</div>

					<div class="resource-grid">
						<article class="resource-card">
							<img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80"
							     alt="Laptop displaying an online coding lesson">
							<div class="card-content">
								<p class="category">Web Development</p>
								<h3>HTML &amp; CSS Study Guide</h3>
								<p>Refresh semantic HTML, layout methods and responsive design fundamentals.</p>
								<a href="#courses">Open guide &rarr;</a>
							</div>
						</article>

						<article class="resource-card">
							<img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=700&q=80"
							     alt="Open notebook and pen used for taking study notes">
							<div class="card-content">
								<p class="category">Study Skills</p>
								<h3>Revision Notes Pack</h3>
								<p>Simple templates for active recall, summaries and weekly revision plans.</p>
								<a href="#courses">Download notes &rarr;</a>
							</div>
						</article>

						<article class="resource-card">
							<img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=700&q=80"
							     alt="Students collaborating on a computer project">
							<div class="card-content">
								<p class="category">Group Work</p>
								<h3>Project Starter Kit</h3>
								<p>Plan tasks, present ideas and prepare a clear final project submission.</p>
								<a href="#courses">See the kit &rarr;</a>
							</div>
						</article>
					</div>
				</section>

				<section id="courses" class="courses-section">
					<p class="eyebrow">This week</p>
					<h2>Featured learning tracks</h2>
					<ul class="course-list">
						<?php foreach ($featuredCourses as $index => $course): ?>
							<li>
								<strong><?= str_pad($index + 1, 2, "0", STR_PAD_LEFT) ?></strong>
								<div>
									<h3><?= $course["title"] ?></h3>
									<p><?= $course["description"] ?></p>
								</div>
								<span>
									<?= $course["category"]["Level"] ?> &middot;
									<?= formatDuration((int) $course["category"]["Length"]) ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>

					<div class="course-details">
						<section class="beginner-courses">
							<h3>Beginner Courses</h3>
							<div class="resource-grid">
								<?php foreach ($beginnerCourses as $course): ?>
									<article class="resource-card">
										<img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
										<div class="card-content">
											<p class="category"><?= $course["category"]["Level"] ?></p>
											<h3><?= $course["title"] ?></h3>
											<p><?= $course["description"] ?></p>
											<span><?= formatDuration((int) $course["category"]["Length"]) ?></span>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</section>

						<section class="course-glance">
							<h3>Course at a glance</h3>
							<ul>
								<?php foreach ($courseSummaries as $summary): ?>
									<li><?= $summary ?></li>
								<?php endforeach; ?>
							</ul>
							<p class="total-weeks">
								<?= "Total study time: " . formatDuration($totalWeeks) ?>
							</p>
						</section>
					</div>
				</section>

				<section id="multimedia" class="media-section">
					<p class="eyebrow">Learn visually</p>
					<h2>Video and audio lessons</h2>
					<div class="media-grid">
						<article>
							<h3>Watch: Building a Web Layout</h3>
							<video controls poster="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=900&q=80">
								<source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
								Your browser does not support HTML5 video.
							</video>
						</article>
						<article>
							<h3>Listen: Focus Session</h3>
							<audio controls>
								<source src="https://interactive-examples.mdn.mozilla.net/media/cc0-audio/t-rex-roar.mp3" type="audio/mpeg">
								Your browser does not support HTML5 audio.
							</audio>
							<p>A short audio sample for a relaxing study break.</p>
						</article>
					</div>
				</section>
			</div>
		</div>
	</main>

	<footer class="site-footer" id="contact">
		<div class="footer-content">
			<p>&copy; 2026 Sajha Shelf. All rights reserved.</p>
			<nav aria-label="Footer navigation">
				<a href="#home">Home</a>
				<a href="#resources">Resources</a>
				<a href="#courses">Courses</a>
				<a href="#multimedia">Multimedia</a>
				<a href="#contact">Contact</a>
			</nav>
			<div class="contact-form">
				<h3>Contact Us</h3>
				<form action="#" method="post">
					<label for="name">Name:</label>
					<input type="text" id="name" name="name" required>

					<label for="email">Email:</label>
					<input type="email" id="email" name="email" required>

					<label for="message">Message:</label>
					<textarea id="message" name="message" rows="4" required></textarea>

					<button type="submit">Send Message</button>
				</form>
			</div>
		</div>
	</footer>
</body>
</html>