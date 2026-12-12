<?php require '_template/default-theme.php'; ?>
<!doctype html>
<html lang="en" class="<?php echo $DEFAULT_THEME_CLASS; ?>">
	<head>
		<?php require '_template/meta.php'; ?>
		<meta name="robots" content="noindex, follow" />
		<title>Kolesnikov.Sergei</title>
	</head>

	<body>
		<h1>Hi!</h1>

		<p>
			You found an Easter egg. Thank you for visiting <a href="/">my website</a>.
		</p>

		<p>Here's the menu for today:</p>
		<?php require '_template/header.php'; ?>

		<?php require_once '_template/script-theme-apply.php'; ?>
	</body>
</html>
