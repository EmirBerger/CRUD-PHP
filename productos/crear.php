<?php
    require_once "../db.php";

    if(isset($_POST['add'])){
        // Recogemos los datos de los inputs
        $nombre = $_POST['nombre'];
        $categoria = $_POST['categoria'];
        $precio = $_POST['precio'];
        try {
            // Preparamos la consulta
            $sql = "INSERT INTO productos (nombre, categoria, precio) VALUES (:nombre, :cat, :precio)";
            $stmt = $connect->prepare($sql);
            
            // Ejecutamos pasando los valores
            $stmt->execute([
                ':nombre' => $nombre,
                ':cat'    => $categoria,
                ':precio' => $precio
            ]);

            // Si funciona, regresamos al index
            header("Location: ../index.php");
            exit();
            
        } catch (PDOException $e) {
            echo "Error al guardar: " . $e->getMessage();
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="../estilos/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Agregar producto</h1>
            <form action="" method="POST">
                <input type="text" name="nombre" placeholder="ej: pelota" required>
                <input type="text" name="categoria" placeholder="ej: deporte" required>
                <input type="text" name="precio" placeholder="ej: 5000" required>

                <div class="btn-box">
                    <button type="submit" class="btn" name="add">Agregar</button>
                    <a href="../index.php" class="btn">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
</body>
</html>