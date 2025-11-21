<?php
    require_once '../datos/DB.php';
    $db = new DB();
    $cn = $db->conectar();

    $idcat = $_GET['idcat'];
    $sql = 'delete from categoria where idcategoria = :idcat';
    $ps = $cn->prepare($sql);
    $ps->bindParam(':idcat', $idcat);
    $ps->execute();
    header('Location: cargarCategorias.php');
?>
