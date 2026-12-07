<?php
function sanitizeFilename($text) {
    $text = str_replace(['/', ':', '*', '?', '"', '<', '>', '|', '#'], '', $text);
    $text = preg_replace('/\s+/', '_', $text);
    return $text;
}
?>