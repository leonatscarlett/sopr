<?php
require __DIR__ . "/vendor/autoload.php";

$templateFile = '/var/www/sopr/templating.html';
$template = $_POST['template'];
echo $template;
file_put_contents($templateFile, $_POST['template'], LOCK_EX);

?>