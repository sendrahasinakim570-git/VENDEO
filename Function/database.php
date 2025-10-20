<?php
function bdd($dbname,$host,$user,$pwd){

    try {
        $db = new PDO('mysql:dbname='.$dbname.';host='.$host,$user,$pwd);
        $db->exec("SET NAMES UTF8");
    } catch (PDOException $th) {
        echo 'Errors :'.$th->getMessage();
    }

    return $db;
}