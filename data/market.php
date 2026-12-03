<?php
// EDIT THIS FILE to change the sample IPOs and news.
// All amounts and dates below are fictional demonstration data.
declare(strict_types=1);

$jsonFile = __DIR__ . '/market.json';
$ipos = [];
$news = [];

if (file_exists($jsonFile)) {
    $raw = file_get_contents($jsonFile);
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $ipos = $decoded['ipos'] ?? [];
        $news = $decoded['news'] ?? [];
    }
}

$news = [
 ['category'=>'IPO BASICS','date'=>'10 Nov 2026','read'=>4,'title'=>'IPO subscription numbers: what do the categories mean?','summary'=>'A simple introduction to retail, non-institutional and qualified institutional buyer subscription figures.','art'=>'01 / UNDERSTAND'],
 ['category'=>'HOW IT WORKS','date'=>'08 Nov 2026','read'=>5,'title'=>'From IPO application to allotment: the key steps','summary'=>'Understand the broad timeline from issue closing to basis of allotment, refunds and listing.','art'=>'02 / THE PROCESS'],
 ['category'=>'MARKET GUIDE','date'=>'05 Nov 2026','read'=>6,'title'=>'What is grey market premium and what does it tell you?','summary'=>'Learn why GMP is unofficial, why it changes, and why it should not be treated as a guaranteed listing price.','art'=>'03 / GMP EXPLAINED'],
];
