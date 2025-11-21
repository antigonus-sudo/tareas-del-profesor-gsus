<?php
    require_once '../datos/DB.php';
    $db = new DB();
    $cn = $db->conectar();
    //
    $idcli=$_GET['idcli'];
    $sql='delete from cliente where idcliente=:idcli';
    $ps = $cn->prepare($sql);
    $ps->bindParam(':idcli', $idcli);
    $ps->execute();
    header('Location: cargarClientes.php');
?>
