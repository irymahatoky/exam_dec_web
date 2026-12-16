<?php
// Usage : php database/init.php   (recrée la base avec le schéma + les données de test)
$file = __DIR__ . '/database.sqlite';
if (file_exists($file)) unlink($file);
$pdo = new PDO('sqlite:' . $file);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
$pdo->exec(file_get_contents(__DIR__ . '/seed.sql'));
echo "Base créée : $file\n";