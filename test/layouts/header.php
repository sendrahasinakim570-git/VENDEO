<?php 
    require_once 'Function/Affichage.php';
    require_once 'Function/database.php';
    require_once 'Function/insertion.php';
    require_once 'Function/mail.php';

    $db = bdd("jifaeo","localhost","root","")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <a href="index.php">home</a>
        <a href="inscription.php">inscription</a>