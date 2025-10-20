<?php

function Suppression($table,$whereColumn,$whereValue){
    global $db;
    $execution = $db->prepare(" DELETE FROM $table WHERE $whereColumn = ? ");
    $execution->execute([$whereValue]);
}