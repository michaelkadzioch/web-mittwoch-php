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
    echo $htmlFormatHeadline;
    echo '</header>';

    return;
}

// Seiten Fußzeile
function pageFooter() {
    echo '<footer>';
    echo '<div>'.WEBSITE_TITLE.'</div>';
    echo '<div>copyright by '.AUTHOR.'</div>';
    echo '</footer>';

    return;
}

// Seiten Hauptmenü
function pageMainNav($content) {
    echo '<div class="main-nav">';

    for($i = 1; $i <= count($content); $i++){
        echo '<div class="main-nav-item">'.$content[$i]['text'].'</div>';
    }

    echo '</div>';

    return;
}


// Seiten Hauptteile
function pageMain($content) {
    echo '<main>';

    echo '<div class="main-content-grid">';

    for($i = 1; $i <= count($content); $i++) {
        echo '<div class="main-content-item">';
        echo '<h1>'.$content[$i]['headline'].'</h1>';
        echo '<div>'.$content[$i]['text'].'</div>';

        if(isset($content[$i]['link'])) {
            echo '<div>'.$content[$i]['link'].'</div>';
        }

        echo '</div>';
    }
    
    echo '</div>';

    echo '</main>'; 

    return;
}


function pageContent() {
    echo '<main>';
    echo '<h1>Hallo welt aus der funktion</h1>';
    echo loremIpsum();
    echo '</main>';

    return;
}


function generateHeadline($text) {
    $letterArray = str_split($text);

    $htmlString = '<div class="headline">';

    foreach ($letterArray as $letter) {
        if ($letter == ' '){
            $letter = '-';
        }

        $htmlString .= '<div class="headline-item">';
        $htmlString .= $letter;
        $htmlString .= '</div>';
    }

    $htmlString .= '</div>';

    return $htmlString;
}


function loremIpsum() {
    $text = '<div>
        Lorem ipsum dolor sit amet, consetetur sadipscing elitr, 
        sed diam nonumy eirmod tempor invidunt ut labore et dolore magna aliquyam erat, 
        sed diam voluptua. At vero eos et accusam et justo duo dolores et ea rebum. Stet 
        clita kasd gubergren, no sea takimata sanctus est Lorem ipsum dolor sit amet. 
        Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod 
        tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At 
        vero eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, 
        no sea takimata sanctus est Lorem ipsum dolor sit amet. Lorem ipsum dolor sit amet, 
        consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore et 
        dolore magna aliquyam erat, sed diam voluptua. At vero eos et accusam et justo duo 
        dolores et ea rebum. Stet clita kasd gubergren, no sea takimata sanctus est Lorem 
        ipsum dolor sit amet.  
        Duis autem vel eum iriure dolor in hendrerit in vulputate velit esse molestie 
        consequat, vel illum dolore eu feugiat nulla facilisis at vero eros et accumsan 
        et iusto odio dignissim qui blandit praesent luptatum zzril delenit augue duis 
        dolore te feugait nulla facilisi. Lorem ipsum dolor sit amet, consectetuer
        </div>';

    return $text;
}
