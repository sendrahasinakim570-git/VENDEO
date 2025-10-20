<?php 
    require_once 'layouts/footer.php';
    require_once 'layouts/header.php';

    if (isset($_POST["save"])){
        $nom = htmlentities($_POST["nom"]);
        $pseudo = htmlentities($_POST["pseudo"]);
        $email = htmlentities($_POST["email"]);
        $pwd = htmlentities($_POST["pwd"]);
        $pwdConf = htmlentities($_POST["pwdConf"]);
        $sary = $_FILES["sary"];

        Insertion("user",["pseudo","nom","email","pwd","photo"],[$pseudo,$nom,$email,$pwd,$pwdConf]);

        var_dump($nom,$pseudo,$email,$pwd,$pwdConf);
    }
?>
<h1>Ajout utilisateur</h1>

<form action="" method="post" enctype="multipart/form-data">
    <input type="text" name="pseudo" id="" placeholder="pseudo">
    <input type="text" name="nom" id="" placeholder="nom">
    <input type="email" name="email" id="" placeholder="email">
    <input type="password" name="pwd" id="" placeholder="************">
    <input type="password" name="pwdConf" id="" placeholder="************">
    <input type="file" name="sary" id="">
    <button type="submit" name="save">save</button>

</form>