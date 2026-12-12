<?php require '_template/default-theme.php'; ?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $DEFAULT_THEME_CLASS; ?>">
	<head>
		<?php require '_template/meta.php'; ?>
		<title>What I’m doing now</title>
	</head>

	<body id="top">
		<div class="container">
			<?php require '_template/header.php'; ?>
			<?php require_once '_template/tz.php'; ?>

			<main class="now-page">
				<h1>What I’m doing now</h1>

				<div class="now-page__disclaimer">
					This is a “<a href="https://nownownow.com/about" target="_blank" rel="noopener noreferrer nofollow">now</a>” page.
					Last update: <time datetime="<?php echo date(DATE_RFC3339, filemtime(__FILE__)); ?>">
					<?php echo date("j F Y", filemtime(__FILE__)); ?></time>.
				</div>

				<h2>Reading Books</h2>

				<p>
					I am reading a bunch of books in parallel.
					In fact, I haven’t updated this page since 2025 &mdash; that’s why there are so many finished books.
				</p>

				<h3>Fiction</h3>

				<ul>
					<li>“The Picture of Dorian Gray” by Oscar Wilde <img src="/assets/attention/finished.gif" alt="finished" />,</li>
					<li>“Good Omens” by Terry Pratchett & Neil Gaiman <img src="/assets/attention/finished_black.gif" alt="finished" />,</li>
					<li>“Brave New World” by Aldous Huxley <img src="/assets/attention/finished.gif" alt="finished" />,</li>
					<li>“The Temple of the Golden Pavilion” by Yukio Mishima <img src="/assets/attention/finished_black.gif" alt="finished" />,</li>
					<li>“A Tale of Two Cities” by Charles Dickens &mdash; just started.</li>
				</ul>

				<h3>Non-fiction</h3>

				<ul>
					<li>“Above the Clouds” by Anatoli Boukreev <img src="/assets/attention/cool.gif" alt="cool" /> <img src="/assets/attention/finished.gif" alt="finished" />,</li>
					<li>“Alpha Centauri. A documentary poem about astronauts who have never been to space” by Alexander Plotnikov <img src="/assets/attention/finished_black.gif" alt="finished" />
						&mdash; I liked these short stories about Soviet astronauts,</li>
					<li>“Design as Art” by Bruno Munari,</li>
					<li>“Yes Man” by Danny Wallace.</li>
				</ul>

				<h2>Playing Games</h2>

				<p>
					Sometimes in the evenings, I play <i>TES: Skyrim</i> on my <i>PlayStation 5</i>
					and <i>Half-Life 2</i> on my laptop connected to a <a href="/about.html#uses" title="Uses">19-inch LaCie Electron Blue IV</a> CRT monitor.
				</p>


				<h2>Watching Movies & TV Series</h2>

				<p>From time to time, I watch random movies and TV series in the evenings (like Clarkson’s Farm).</p>

				<h2>Taking Photos</h2>

				<p>
					I mainly shoot everyday life with my <i>Nikon 28Ti</i>. I brought back seven rolls of film from my trip to Japan.
				</p>

				<p>
					I hope I’ll finish two articles for my blog in 2026. The first one is about my trip to Spitsbergen (Svalbard), and the second one &mdash; about my trip to Japan mentioned above.
				</p>

				<h2>Playing Guitar</h2>

				<p>
					I’ve improved my guitar skills pretty well in 2026!
					As a reward, I bought an absolutely beautiful <i>Yamaha SBV-J1</i> bass guitar (it’s a limited Japanese edition &mdash; only 100 were produced).
				</p>

				<h2>Programming & Homelabbing</h2>

				<p>I’m solving Advent of Code 2026.</p>

				<p>
					My homelab is getting better.
					I’ve bought a Lenovo ThinkStation P330 Tiny (Intel i9-9900, 32 GB RAM, NVIDIA T1000 8GB). Now it serves as a server for my self-hosted services (like Matrix server, LLM gateway, Hermes agent).
					Thanks to LLMs, I started building a smart home: I’ve fixed the integration with my intercom provider, vibecoded the integration with my vacuum cleaner.
					Next, I want to control the grow lights for my plants.
					I also want to set up a virtual sunrise and sunset, so it’s easier to wake up on short winter days.
				</p>

				<h2>Working</h2>

				<p>Finally, I’m currently working as a software engineer at VK.com. I thought LLMs would help me with my work-life balance, but somehow there’s even more work now…</p>
			</main>

			<hr class="styled styled--dynamite" />

			<?php require '_template/footer.php'; ?>
		</div>
	</body>
</html>
