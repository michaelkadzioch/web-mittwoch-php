<?php

    // __dir__ gibt den realen Pfad des Prjoktes auf der Festplatte zurück
    require_once(__DIR__.'/lib/config.php');
    require_once(__DIR__.'/lib/functions.php');


    echo '<!DOCTYPE html>
        <html>';

    htmlHead();    

    echo '<body>';

    echo WEBSITE_TITLE;

    pageHeader();
    pageMain();
    pageFooter();

    echo '</body>';
    echo '</html>';
