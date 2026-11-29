<?php
$zip = new ZipArchive();
$file = 'C:\Users\admin\Documents\Tutorial laravel dan inertia js.docx';
if ($zip->open($file) === true) {
    $xml = $zip->getFromName('word/document.xml');
    $zip->close();
    preg_match_all('/>([^<>]+)</', $xml, $m);
    $text = implode(' ', $m[1]);
    echo $text;
} else {
    echo 'ERR';
}
