<?php
$template = $_POST['template'];
$file = fopen("xhrdebug.log", "a");
fwrite($file, $template . PHP_EOL);
fclose($file);
echo "Debug template saved successfully!";
?>