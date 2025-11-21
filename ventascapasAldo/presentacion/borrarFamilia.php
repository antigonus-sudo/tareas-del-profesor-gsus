<?php
    require_once '../datos/DB.php';
    $db = new DB();
    $cn = $db->conectar();
    //
    $idfam=$_GET['idfam'];
    $sql='delete from familia where idfamilia=:idfam';
    $ps = $cn->prepare($sql);
    $ps->bindParam(':idfam', $idfam);
    $ps->execute();
    header('Location: cargarfamilias.php');
?>
