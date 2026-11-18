<?php

    // __dir__ gibt den realen Pfad des Prjoktes auf der Festplatte zurück
    require_once(__DIR__.'/lib/config.php');
    require_once(__DIR__.'/lib/functions.php');
    require_once(__DIR__.'/content/main-content.php');


    echo '<!DOCTYPE html>
        <html>';

    htmlHead();    

    echo '<body>';

    // var_dump($mainContent[2]['headline']);

    pageHeader();
    pageMain($mainContent);
    pageFooter();

    echo '</body>';
    echo '</html>';
