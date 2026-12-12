<?php require '_template/default-theme.php'; ?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $DEFAULT_THEME_CLASS; ?>">
	<head>
		<?php require '_template/meta.php'; ?>
		<title>About Sergei Kolesnikov</title>
	</head>

	<body id="top">
		<div class="container">
			<?php require '_template/header.php'; ?>

			<main>
				<h1>Who is <!-- John Galt -->Sergei Kolesnikov?</h1>
				<p>
					<img src="/assets/about.jpg" srcset="/assets/about@2x.jpg 2x"
					alt="A picture of me" title="That’s me :-)" />
				</p>
				<p>
					If you’re reading this page, that means you want to know a little more about me.
					Thank you for your interest!
				</p>

				<p>
					I’m Sergei Kolesnikov (a.k.a. win0err): software engineer, photographer, and professional procrastinator.
					I write computer programs and create websites. Sometimes I contribute to open source projects.
				</p>

				<h2>Professional Experience</h2>

				<p>
					I usually write code in JavaScript and Go, but I also use Python&nbsp;3, C (not C++), PHP, and more.
					Most of my projects can be found on GitHub (like <a href="https://github.com/win0err/gnome-runcat">RunCat for GNOME Shell</a>, <a href="https://github.com/win0err/twtwt">twtwt</a>, <a href="https://github.com/win0err/aphrodite-terminal-theme">Aphrodite Terminal Theme</a>, etc.).
				</p>

				<h3>Software Development</h3>

				<p>I’m a software engineer at <a href="https://vk.company/en/" target="_blank" rel="noopener noreferrer nofollow">VK.com</a>; details on my <a href="/resume.html">résumé page</a>.</p>

				<h3>Academy</h3>

				<p>
					I did my bachelor’s and master’s degrees in System & Software Engineering at the MIREA — Russian Technological University. Furthermore, I am a doctoral candidate in computer science and have a lecturer/researcher qualification.
				</p>

				<p>My research interests are:</p>
				<ul>
					<li>software engineering (concepts, languages, methods, architectures, tools),</li>
					<li>user interfaces (human-computer interaction, user interfaces for software development),</li>
					<li>computer networks (web, distributed systems).</li>
				</ul>

				<p>
					I worked as a teaching assistant at MIREA — Russian Technological University, Department of Software and Standardization of Information Technologies (Courses: Object-Oriented Programming in Java, Software Development Technologies).
				</p>

				<h2 id="uses">Software & Hardware I use</h2>

				<p>
					I use two laptops for my work.
					The first one is a Lenovo Thinkpad X1 Carbon Gen 10 (Intel Core i7-1280P, 32 GB RAM, 2 TB SSD) with Fedora Linux installed, which replaced my 10-year-old HP Envy 15-j002er (Intel Core i7-4700MQ, 12 GB RAM, 1 TB SSD).
					The second one is a MacBook Pro 15" 2018 (Intel Core i7-8850H, 16 GB RAM, 500 GB SSD).
				</p>

				<p>
					My monitor is 29" LG UltraWide 29WP60G-B, which is connected to both laptops. I really recommend you to try ultra-wide monitors! Sometimes I connect my laptop to a 19-inch LaCie Electron Blue IV CRT monitor.
				</p>

				<p>
					I also have a couple of Raspberry Pis around the house and a custom NAS server with Ubuntu Server installed.
				</p>

				<h2>Hobbies & Interests</h2>

				<p>
					I like to travel around the world. Someday I’ll add a map with the places I’ve visited.
					Furthermore, I shoot portraits and landscapes.
					<!-- Nikon is the best cameras in the world, I have at least six cameras from this manufacturer. -->
				</p>

				<h3 id="postcard-exchange">Postcard exchange</h3>

				<p>
					I’m happy to see people are accessing my page from all over the world!
					I decided to experiment with exchanging postcards with attentive visitors of my web corner.
				</p>

				<p>
					Here’s a special deal! If you <a href="mailto:sergei@kolesnikov.se">send me an email</a> with a good comment about me, my photos, projects, or whatever, I’ll send you a postcard.
					I’d be interested in reading a short story about you or the place where you live, but it’s optional.
					Don’t forget to include your real name and&nbsp;mailing address!
					For&nbsp;examples of address formats for each country, please check <a href="https://www.address.post/PAS" target="_blank" rel="noopener noreferrer nofollow">the Universal Postal Union website</a>.
				</p>

				<p>If you want to send me a postcard, ask me for my address. I’ll be happy to receive one in return.</p>
			</main>

			<hr class="styled styled--offroad" />

			<?php require '_template/footer.php'; ?>
		</div>
	</body>
</html>
