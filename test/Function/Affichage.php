<?php
function AffichageGlobale($table,$colonn,$order){
    global $db;

    $obj = $db->query("SELECT * FROM $table ORDER BY $colonn $order");
    
    return $obj->fetchAll();
}

function AffichageParDetaile($table,$collun,$value){
    global $db;

    $obj = $db->prepare("SELECT * FROM $table WHERE $collun = :x ");
    $obj->execute([
        "x"=>$value,0
    ]);

    return $obj->fetch();
}