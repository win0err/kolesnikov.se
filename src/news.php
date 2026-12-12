<?php require '_template/default-theme.php'; ?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $DEFAULT_THEME_CLASS; ?>">
	<head>
		<?php require '_template/meta.php'; ?>
		<title>Sergei Kolesnikov’s website news and updates</title>
		<link rel="alternate" title="RSS (Atom Feed) — Website news and updates"
			  type="application/atom+xml" href="/news.atom" />
	</head>

	<body id="top">
		<div class="container">
			<?php require '_template/header.php'; ?>

			<main>
				<h1>
					<img style="vertical-align: text-top;" src="/assets/newspap.gif" alt="" />
					News & updates
					<a href="/news.atom"><img alt="RSS (Atom Feed)"
											  title="RSS (Atom Feed) — Website news and updates"
											  style="vertical-align: middle;"
											  src="/assets/rss.gif"></a>
				</h1>

				<h2>2026</h2>

				<ul>
					<li>
						Winter is here, bringing a <a href="/?_theme=winter-2027">snowy night</a> and twinkling holiday lights to my website!
					</li>
				</ul>

				<h2>2025</h2>

				<ul>
					<li>
						<a href="/?_theme=winter-2026">The Northern Lights</a> are now visible on my website — the New Year holidays are coming!
						<br />
						Update: Removed until December 2026 ;-)
					</li>

					<li>
						I’ve just updated my “<a href="/photography.html">Photography</a>” page
						with a fresh collection of photos, including stunning portraits!
					</li>
				</ul>

				<h2>2024</h2>

				<ul>
					<li>
						The website is covered in snow because the winter update is here!
						Enjoy the “<a href="/?_theme=winter-2025">Winter 2025</a>” theme :-)
						<br />
						Happy upcoming holidays! Update: Removed until December 2025 ;-)
					</li>
					<li>Now I have a “<a href="/now.html">now</a>” page!</li>
					<!--
						 Hi, I’m glad you decided to take a look at the source code of this page!
						 <li>I’ve decided to offer a deal for attentive visitors of my site. More details on the <a href="/about.html">About</a> page.</li>
						 You’re an attentive visitor, aren’t you? ;-)
					-->
					<li>I’ve posted 19 photos taken in <a href="/blog/summer-and-autumn-2023.html">the summer and autumn 2023</a>.</li>
				</ul>

				<h2>2023</h2>

				<ul>
					<li>I’ve published <a href="/blog/spring-in-moscow-2023.html">a new post with photos</a> of spring 2023 in Moscow.</li>
					<li>Winter is here! This means the website has been <a href="/#themes">decorated</a> for the New Year!<br />Update: Removed until December 2024 ;-)</li>
					<li>
						I’ve started a new category on my <a href="/blog.html">blog</a> with photo posts.
						Entries in this category are marked with a camera icon.<br />
						The first publication is “<a href="/blog/moscow-jan-feb-2023.html">Moscow in January and February</a>”.
					</li>
					<li>
						I’ve adjusted the layout of the website, making it responsive,
						but nevertheless, it’s still <i>best viewed on 800×600</i>.
						<br />
						Bonus content — <a href="/?_theme=panther">Panther</a> color scheme!
					</li>
					<li>I’ve added <a href="/photography.html">a bunch of new photos</a></li>
				</ul>

				<h2>2022</h2>

				<ul>
					<li>
						I’ve added a bit of New Year’s spirit to the site.
						Please leave a message in <a href="/guestbook.html">the guestbook</a> if you like the New Year’s
						decorations on the website.
						Update: Removed until December 2023 ;-)
					</li>
					<li><a href="/blog.atom">RSS (Atom) Feed</a> of my <a href="/blog.html">blog</a> is now available and waiting for subscribers ;-)</li>
					<li>Blog posts now have a comment form. Feel free to comment!</li>
					<li>There’s <a href="/blog/there-is-life-here.html">life on my blog</a> now</li>
					<li>
						Hello, world! I finished with a new version of the site. It took about 3 months for me
					</li>
				</ul>
			</main>

			<hr class="styled styled--melting" />

			<?php require '_template/footer.php'; ?>
		</div>
	</body>
</html>
