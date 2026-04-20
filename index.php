<?php
    require_once "db.php";
    $productos = $connect->query("SELECT * FROM productos")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos/style.css">
</head>
<body>
    <div class="container">
        <h1>Lista</h1>
        <a href="productos/crear.php" class="btn-add">Agregar producto</a>
        <table>
            <tr>
                <th>No.</th>
                <th>Nombre</th>
                <th>Categoria</th>
                <th>precio</th>
            </tr>
            
            <?php foreach($productos as $producto): ?>

            <tr>
               <td><?= $producto['id'] ?></td> 
               <td><?= $producto['nombre'] ?></td> 
               <td><?= $producto['categoria'] ?></td> 
               <td><?= $producto['precio'] ?></td> 
               <td>
                    <a href="productos/editar.php?id=<?= $producto['id'] ?>">Editar</a>
                    <a href="productos/eliminar.php?id=<?= $producto['id'] ?>" class="btn-delete">Eliminar</a>
               </td> 
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>