<?php
require __DIR__ . "/vendor/autoload.php";

$templateFile = 'templating.html';
$template = $_REQUEST['template'];
echo $template;
file_put_contents($templateFile, $_POST['template'], LOCK_EX);

?>