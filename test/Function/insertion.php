<?php

function uploadFile($tmpname,$path,$filename){
    $creatDoc = 'image/'.$path;
    if (!is_dir($creatDoc)) {
        mkdir($creatDoc);
        $destination = $creatDoc.'/'.$filename;
    }else{
        $destination = $creatDoc.'/'.$filename;
    }
    move_uploaded_file($tmpname,$destination);
}
//---------------------["pseudo"],'sary'
function getPostWhiFile($names,$file,$path,$filename){
    $table = [];
    $errors = [];

    foreach($names as $value){
        if (isset($_POST[$value])) {
            $data = $_POST[$value];
            if ($data ==='' || $data === null) {
                $errors[]= 'champ '.$value.' obligatoire';
            }
            else{
                $table[] = htmlentities($data);
            }
        }
        else{
            $errors[] = 'le champs '.$value.' est manquant';
        }
    }

    if (isset($_FILES[$file]) && empty($errors) && $_FILES[$file]["name"] !='') {
        $uploadedFile = $_FILES[$file]["name"];
        $tmpname = $_FILES[$file]["tmp_name"];
        $x = $filename.basename($_FILES[$file]["name"]);
        $extension = pathinfo($x,PATHINFO_EXTANSION);
        uploadFile($tmpname,$path,$x);
        $table[] = $x;
    }
    elseif(!empty($errors)){
        return $errors;
    }
    else{
        return ['le fichier '.$file.' est manquant'];
    }
    return $table;
}

function getPostWithoutFile($names){
    $table = [];
    $errors = [];

    foreach($names as $value){
        if (isset($_POST[$value])) {
            $data = $_POST[$value];
            if ($data ==='' || $data === null) {
                $errors[] = 'champ'.$value.' obligatoire';
            }
            else{
                $table [] = htmlentities($data);
            }
        }
        else{
            $errors[] = 'le champs '.$value.' est manquant';
        }
    }

    if (!empty($errors)) {
        return $errors;
    } else {
        return $table;
    }
}
// ---------------- roles,['Titre'],['admin']
function Insertion($table,$column,$value)  {
    global $db;
    $tsoraka = implode(', ',array_fill(0,count($value), '?')); // ?
    $column = implode(', ',$column); // Titre

    //---------------------------------- role  (Titre)   ------ (?);
    $insert = $db->prepare("INSERT INTO $table ($column) VALUES ($tsoraka)");
    // --------------(['admin'])
    $insert->execute($value);
}

function rahaMisyOlana($olana) {
    foreach($olana as $hadisona => $x){
        if(gettype($x)=="string"){
            echo '<p class="text-danger">'.$x.'</p>';
        }
        else{
            echo '<p class="text-danger">'.$x[$hadisona].'</p>';
        }
        
    }
}