<?php
function sanitizeFilename($text) {
    $text = str_replace(['/', ':', '*', '?', '"', '<', '>', '|', '#'], '', $text);
    $text = preg_replace('/\s+/', '_', $text);
    return $text;
}

function backgroundCheck($brand) {
    $brandsWithBlackBackground = ['Casey Currie Motorsports', 'Lucid', 'Mercedes-AMG', 'Polaris', 'RIVIAN', 'Arrinera', 'BXR', 'Beltoise', 'ED Design', 'McMurtry', 'Naran', 'Tramontana', 'VISION'];
    if (in_array($brand, $brandsWithBlackBackground)) {
        return True;
    }
    return False;
}

?>