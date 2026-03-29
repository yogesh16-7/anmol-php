<?php

function image_resize($source, $destination, $final_width, $final_height) {

    list($orig_width, $orig_height) = getimagesize($source);

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $source);

    // Calculate scale to COVER the canvas
    $scale = max($final_width / $orig_width, $final_height / $orig_height);

    $new_width = ceil($orig_width * $scale);
    $new_height = ceil($orig_height * $scale);

    // Load source image
    if ($mime == 'image/jpeg') {
        $src = imagecreatefromjpeg($source);
    } elseif ($mime == 'image/png') {
        $src = imagecreatefrompng($source);
    } elseif ($mime == 'image/gif') {
        $src = imagecreatefromgif($source);
    } else {
        throw new Exception("Unsupported image type");
    }

    // Resize image
    $resized = imagecreatetruecolor($new_width, $new_height);

    imagecopyresampled(
        $resized,
        $src,
        0,0,0,0,
        $new_width,$new_height,
        $orig_width,$orig_height
    );

    // Create final canvas
    $final_image = imagecreatetruecolor($final_width, $final_height);

    // Crop center
    $crop_x = ($new_width - $final_width) / 2;
    $crop_y = ($new_height - $final_height) / 2;

    imagecopy(
        $final_image,
        $resized,
        0,0,
        $crop_x,$crop_y,
        $final_width,$final_height
    );

    // Save image
    if ($mime == 'image/jpeg') {
        imagejpeg($final_image, $destination, 90);
    } elseif ($mime == 'image/png') {
        imagepng($final_image, $destination);
    } elseif ($mime == 'image/gif') {
        imagegif($final_image, $destination);
    }

    imagedestroy($src);
    imagedestroy($resized);
    imagedestroy($final_image);
}
?>