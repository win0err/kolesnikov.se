<?php if (!isset($IS_WINTER)) require __DIR__ . '/is_winter.php'; ?>

<!-- apply saved theme before first paint to prevent flashing -->
<script>
	const CURRENT_WINTER_THEME = 'winter-<?php echo $WINTER_CURRENT_YEAR; ?>'
	const AVAILABLE_THEMES = ['black', 'sky', 'space', 'panther', 'tonsky']

	<?php
		if ($IS_WINTER) {
			echo "AVAILABLE_THEMES.push("
			   . implode(", ", array_map(fn ($year) => "'winter-{$year}'", $WINTER_YEARS))
			   . ")" . PHP_EOL;
		}
	?>

	const saveTheme = (newTheme) => {
		if (!AVAILABLE_THEMES.includes(newTheme)) return

		localStorage.setItem('theme', newTheme)
		localStorage.setItem('theme-winter', CURRENT_WINTER_THEME)
	}

	const applyCurrentTheme = () => {
		const theme = localStorage.getItem('theme')
		const lastSeenWinterTheme = localStorage.getItem('theme-winter')

		const hasSeenCurrentWinterTheme = lastSeenWinterTheme === CURRENT_WINTER_THEME

		if (theme && hasSeenCurrentWinterTheme && AVAILABLE_THEMES.includes(theme)) {
			document.documentElement.classList.remove(...AVAILABLE_THEMES.map(name => `_theme--${name}`))
			document.documentElement.classList.add(`_theme--${theme}`)
		}
	}

	const getThemeFromURL = href => new URL(href, 'https://kolesnikov.se').searchParams.get('_theme')

	const urlTheme = getThemeFromURL(window.location)
	if (urlTheme) saveTheme(urlTheme)

	applyCurrentTheme()
</script>
