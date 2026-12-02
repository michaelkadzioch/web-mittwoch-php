<?php

    // __dir__ gibt den realen Pfad des Prjoktes auf der Festplatte zurück
    require_once(__DIR__.'/lib/config.php');
    require_once(__DIR__.'/lib/functions.php');
    require_once(__DIR__.'/content/main-content.php');
    require_once(__DIR__.'/content/sub-content.php');
    require_once(__DIR__.'/content/main-nav.php');


    echo '<!DOCTYPE html>
        <html>';

    htmlHead();    

    echo '<body>';

    pageHeader();
    pageMainNav($mainNav);

    if(isset($_GET['page'])) {
        if(array_key_exists($_GET['page'], $subContent)) {
            pageContent($subContent[$_GET['page']]);
        }
        else {
            echo '<main>';
            echo '<h1>Seite nicht gefunden!</h1>';
            echo '</main>';
        }
    }
    else {
        pageMain($mainContent);
    }

    pageFooter();

    echo '</body>';
    echo '</html>';
