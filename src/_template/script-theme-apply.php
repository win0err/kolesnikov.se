<script>
	window.addEventListener('DOMContentLoaded', () => {
		const themeSwitcherElements = document.querySelectorAll('.theme-switchers')
		for (const themeSwitcherElement of themeSwitcherElements) {
			themeSwitcherElement.classList.remove('theme-switchers--hidden')

			themeSwitcherElement.querySelectorAll('a[href*="?_theme="]').forEach((el) => {
				el.addEventListener('click', (e) => {
					saveTheme(getThemeFromURL(e.target.href))
					applyCurrentTheme()

					e.preventDefault()
					return false
				})
			})
		}
	})
</script>
