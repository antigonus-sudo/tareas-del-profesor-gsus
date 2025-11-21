<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Categorías</title>
    <link rel="stylesheet" href="../estilos.css">
</head>
<body>
    <div>
        <h1>Módulo de Categorías</h1>
        <hr>
        <a href="guardarcategoria.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';

            $log = new LCategoria();
            $categorias = $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Familia</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categorias as $cat){ ?> 
                <tr>
                    <td><?=$cat->getIdCategoria()?></td>
                    <td><?=$cat->getNombre()?></td>
                    <td><?=$cat->getIdFamilia()?></td>

                    <td><a href="modificarCategoria.php?idcat=<?=$cat->getIdCategoria()?>">Modificar</a></td>
                    <td><a href="borrarCategoria.php?idcat=<?=$cat->getIdCategoria()?>">Borrar</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="../scripts.js"></script>
</body>
</html>
