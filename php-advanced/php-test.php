<?php

// $ausgabe = baueText('Hi', 'Welt');
// helloMsg($ausgabe);

helloMsg(baueText('Hi', 'Welt'));


function helloMsg($text) {
    echo $text;
}

function baueText($text1, $text2) {
    $output = $text1.' '.$text2;
    
    return $output;
}