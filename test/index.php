<?php 
    require_once 'layouts/header.php';
    require_once 'layouts/footer.php';
    $user =AffichageGlobale("user","id","ASC");

    if (isset ($_POST ['delete'])) {
        $id = intval($_POST["valeur_hofafana"]);
        Suppression("user","id",$id);
        header("location:index.php");
        exit();
    }
?>
<h1>LISTE UTILISATEUR</h1>

<table style="width: 100%; height:auto;" border=2>
    <tr>
        <th>id</th>
        <th>pseudo</th>
        <th>email</th>
        <th>Action</th>
    </tr>
    <?php foreach($user as $olona) {?>
        <tr>
            <td><?= $olona["id"]?></td>
            <td><?= $olona["pseudo"]?></td>
            <td><?= $olona["email"]?></td>
            <td>
                <form action="" method="post">
                    <input type="hidden" name="valeur_hofafana" valeur="<?= $olona["id"]?>">
                    <button><a href="">delete</a></button>
                    <button><a href="">update</a></button>
                </form>
            </td>
        </tr>
    <?php }?>

</table>
