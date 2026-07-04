<?php
include("config/dbcon.php");
$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conn, $sql);
echo "<h2 style='color:green'>✅ Conectado correctamente a la base de datos</h2>";

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Ecommerce</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1>Mi Ecommerce</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Usuario</th>
            <th>Rol</th>
        </tr>
    </thead>

    <tbody>

    <?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

        <tr>
            <td><?= $fila['id']; ?></td>
            <td><?= $fila['nombre']; ?></td>
            <td><?= $fila['username']; ?></td>
            <td><?= $fila['rol']; ?></td>
        </tr>

    <?php } ?>

    </tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

Swal.fire({
title:"Hola",
text:"Proyecto funcionando",
icon:"success"
});

</script>

</body>

</html>