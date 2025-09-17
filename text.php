<?php
$file = __DIR__ . '/test.csv';
$fp = fopen($file, 'a');
fputcsv($fp, ['Name', 'Email']);
fclose($fp);
echo "File created successfully!";
?>
