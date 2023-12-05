<?php
$templateFile = '/var/www/sopr/templating.html';
$template = $_POST['template'];
$snils = $_POST['snils'];
echo $template;
file_put_contents($templateFile, $_POST['template'], LOCK_EX);
// Запуск experimentalgenerator.php с передачей переменной snils через командную строку
$command = "php /var/www/sopr/experimentalgenerator.php " . $snils;
exec($command);
?>