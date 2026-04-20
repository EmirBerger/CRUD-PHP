<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
    <link rel="stylesheet" href="../estilos/style.css">
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Editar producto</h1>
            <form action="" method="POST">
                <input type="text" name="name" placeholder="ej: pelota" required>
                <input type="text" name="categoria" placeholder="ej: deporte" required>
                <input type="text" name="precio" placeholder="ej: 5000" required>

                <div class="btn-box">
                    <button type="submit" class="btn" name="update">Editar</button>
                    <a href="../index.php" class="btn">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
    
</body>
</html>