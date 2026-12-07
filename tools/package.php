<?php
/**
 * Build a theme-only ZIP without development files.
 * Usage: php tools/package.php /absolute/path/js-wp-block-template-1.1.0.zip
 */

if (PHP_SAPI !== 'cli' || $argc !== 2 || !class_exists('ZipArchive')) {
	fwrite(STDERR, "Usage: php tools/package.php /absolute/path/theme.zip (requires PHP zip)\n");
	exit(1);
}

$destination = $argv[1];
$directory = realpath(dirname($destination));
if (!$directory || !is_writable($directory) || strtolower(pathinfo($destination, PATHINFO_EXTENSION)) !== 'zip') {
	fwrite(STDERR, "Choose an existing, writable directory and a .zip filename.\n");
	exit(1);
}

$root = dirname(__DIR__);
$files = array('COPYING', 'functions.php', 'readme.txt', 'screenshot.png', 'style.css', 'theme.json');
foreach (array('assets', 'languages', 'parts', 'patterns', 'templates') as $folder) {
	$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root . '/' . $folder, FilesystemIterator::SKIP_DOTS));
	foreach ($iterator as $file) {
		if ($file->isFile() && !$file->isLink()) {
			$files[] = substr($file->getPathname(), strlen($root) + 1);
		}
	}
}

sort($files);
$zip = new ZipArchive();
if ($zip->open($destination, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
	fwrite(STDERR, "Cannot create archive; existing archives are never overwritten.\n");
	exit(1);
}

foreach ($files as $file) {
	if (!$zip->addFile($root . '/' . $file, 'js-wp-block-template/' . $file)) {
		$zip->close();
		unlink($destination);
		fwrite(STDERR, 'Cannot package ' . $file . "\n");
		exit(1);
	}
}

if (!$zip->close()) {
	unlink($destination);
	fwrite(STDERR, "Could not finish the archive.\n");
	exit(1);
}

printf("Packaged %d files into %s\n", count($files), $destination);
