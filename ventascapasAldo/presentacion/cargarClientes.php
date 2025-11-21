<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../estilos.css">
    
</head>
<body>
    <div>
        <h1>Módulo de Clientes</h1>
        <hr>
        <a href="guardarcliente.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';
            $log=new LCliente();
            $clientes= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>DNI</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($clientes as $client){
                ?> 
                <tr>
                    <td><?=$client->getIdCliente()?></td>
                    <td><?=$client->getNombre()?></td>
                    <td><?=$client->getApellidos()?></td>
                    <td><?=$client->getDni()?></td>

                    <td><a href="modificarcliente.php?idcli=<?=$client->getIdCliente()?>">Modificar</a></td>
                    <td><a href="borrarcliente.php?idcli=<?=$client->getIdCliente()?>">Borrar</a></td>

                   </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
    </div>
    <script src="../scripts.js"></script>
</body>
</html>