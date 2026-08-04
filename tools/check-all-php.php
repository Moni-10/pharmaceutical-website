<?php

$root = dirname(__DIR__);
$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
);
$checked = 0;
$errors = [];

foreach ($iterator as $file) {
    if ($file->getExtension() !== 'php') {
        continue;
    }

    $checked++;
    try {
        token_get_all(file_get_contents($file->getPathname()), TOKEN_PARSE);
    } catch (ParseError $error) {
        $errors[] = $file->getPathname() . ': ' . $error->getMessage();
    }
}

echo 'PHP checked=' . $checked . ' errors=' . count($errors) . PHP_EOL;
if ($errors) {
    echo implode(PHP_EOL, $errors) . PHP_EOL;
    exit(1);
}
