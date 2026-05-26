<?php

$sourceDir = __DIR__ . '/asset/images/';

$files = [

'jacket-black.jpg',
'jacket-brown.jpg',

'dress-pink.jpg',
'dress-white.jpg',

'denim-blue.jpg',
'denim-black.jpg',

'bag-red.jpg',
'bag-brown.jpg',

'shoe-pink.jpg',
'shoe-black.jpg',

'shirt-white.jpg',
'shirt-blue.jpg',

'leather-black.jpg',
'leather-brown.jpg',

'watch-black.jpg',
'watch-silver.jpg',

'sneaker-white.jpg',
'sneaker-blue.jpg',

'headphone-black.jpg',
'headphone-blue.jpg',

'smartwatch-black.jpg',
'smartwatch-red.jpg',

'laptopstand-silver.jpg',
'laptopstand-black.jpg',

'speaker-black.jpg',
'speaker-red.jpg',

'lamp-black.jpg',
'lamp-white.jpg',

'cushion-blue.jpg',
'cushion-pink.jpg',

'pot-green.jpg',
'pot-white.jpg',

'classicshoe-black.jpg',
'classicshoe-blue.jpg',

'formal-black.jpg',
'formal-brown.jpg'

];

$img = imagecreatetruecolor(600, 600);

$bg = imagecolorallocate($img, 240, 240, 240);

$text = imagecolorallocate($img, 50, 50, 50);

imagefill($img, 0, 0, $bg);

imagestring($img, 5, 180, 290, 'PRODUCT IMAGE', $text);

foreach($files as $file){

    imagejpeg($img, $sourceDir . $file);

}

imagedestroy($img);

echo "All images generated successfully!";

?>