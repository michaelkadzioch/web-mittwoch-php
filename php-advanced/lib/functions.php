<?php

// Project functions

function htmlHead() {
    echo '<head>
        <meta charset="'.CHARSET.'">
        <title>'.WEBSITE_TITLE.'</title>
        <link rel="stylesheet" href="'.CSS_THEME.'" type="text/css">
        </head>';

    return;
}


// Seiten Kopfzeile
function pageHeader() {
    $headline = WEBSITE_TITLE;

    $htmlFormatHeadline = generateHeadline($headline);

    echo '<header>';

    // echo '<div class="headline"> <div class="headline-item">H</div> <div class="headline-item">a</div> <div class="headline-item">a</div> </div>';

    echo $htmlFormatHeadline;

    echo '</header>';

    return;
}

// Seiten Fußzeile
function pageFooter() {
    echo '<footer>Fuß</footer>';

    return;
}

// Seiten Hauptteile
function pageMain() {
    echo '<main>Hauptteil</main>';

    return;
}


function generateHeadline($text) {
    $letterArray = str_split($text);

    $htmlString = '<div class="headline">';

    foreach ($letterArray as $letter) {
        $htmlString .= '<div class="headline-item">';
        $htmlString .= $letter;
        $htmlString .= '</div>';
    }

    $htmlString .= '</div>';

    return $htmlString;
}