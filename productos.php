<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

require_once 'conexion.php';

$sql = "SELECT * FROM productos";
$stmt = $conn->query($sql);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo '<h1 style="color: black">Productos</h1>';
echo '<a href="logout.php">Cerrar sesión</a>';
?>
<link rel="stylesheet" href="style.css">

<h1>Lista de productos</h1>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
    </tr>
    <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['precio']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
