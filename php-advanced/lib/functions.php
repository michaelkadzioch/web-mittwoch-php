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
    echo '<div>Kopf</div>';

    return;
}

// Seiten Fußzeile
function pageFooter() {
    echo '<div>Fuß</div>';

    return;
}

// Seiten Hauptteile
function pageMain() {
    echo '<div>Hauptteil</div>';

    return;
}