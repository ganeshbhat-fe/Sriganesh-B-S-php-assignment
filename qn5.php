<?php

function downloadImagesFromUrl($url, $folderName) {
 
    if (!is_dir($folderName)) {
        mkdir($folderName, 0777, true);
    }

    $options = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36"
        ]
    ];
    $context = stream_context_create($options);

    $html = @file_get_contents($url, false, $context);

    $dom = new DOMDocument();
    @$dom->loadHTML($html);
    $imageTags = $dom->getElementsByTagName('img');


    $downloadCount = 0;
    foreach ($imageTags as $tag) {

        $src = $tag->getAttribute('src');

        if (!$src) continue;

        
        if (strpos($src, '//') === 0) {
            $src = 'https:' . $src;
        } 
      
        $imageData = @file_get_contents($src, false, $context);
        
        if ($imageData) {
            $pathInfo = pathinfo(parse_url($src, PHP_URL_PATH));
            $extension = isset($pathInfo['extension']) ? $pathInfo['extension'] : 'jpg';
            $filename = $folderName . "/image_" . ($downloadCount + 1) . "." . $extension;
            file_put_contents($filename, $imageData);
            $downloadCount++;
        }
        
        if ($downloadCount >= 10) break;
    }
}

$target = "https://en.wikipedia.org/wiki/Nature"; 
downloadImagesFromUrl($target, "nature_galleryy");

?>
