<?php
require 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;

$qr = Builder::create()
    ->data('http://localhost/meusite')
    ->size(300)
    ->margin(10)
    ->build();


$qr->saveToFile(__DIR__ . '/qrcode_site.png');
echo "<img src='qrcode_site.png' alt='QR Code do site'>";
?>