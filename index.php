<?php
session_start();


if(isset($_POST['agregar'])){

    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    if(isset($_SESSION['carrito'][$id])){

        $_SESSION['carrito'][$id]['cantidad']++;

    }else{

        $_SESSION['carrito'][$id] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'cantidad' => 1
        ];
    }

    header("Location: index.php");
    exit;
}

$xml = new DOMDocument();
$xml->load("productos.xml");

if (!$xml->validate()) {
    die("Error: XML no válido según el DTD");
}

$productos = $xml->getElementsByTagName("producto");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda XML + DTD</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>Mi Tienda Virtual XML + DTD</h1>

    <div>
        <a href="index.php">Inicio</a>
        <a href="carrito.php">Carrito</a>
        <a href="admin.php">Panel Admin CRUD</a>
    </div>
</header>

<div class="contenedor">

<?php foreach ($productos as $producto): ?>

<?php
$id = $producto->getAttribute("id");

$nombre = $producto->getElementsByTagName("nombre")->item(0)->nodeValue;

$descripcion = $producto->getElementsByTagName("descripcion")->item(0)->nodeValue;

$precio = $producto->getElementsByTagName("precio")->item(0)->nodeValue;

$stock = $producto->getElementsByTagName("stock")->item(0)->nodeValue;

$imagenNode = $producto->getElementsByTagName("imagen")->item(0);

$imagen = $imagenNode
    ? $imagenNode->nodeValue
    : "https://via.placeholder.com/300";
?>

<div class="card">

    <img src="<?php echo $imagen; ?>"
         alt="<?php echo $nombre; ?>">

    <h3><?php echo $nombre; ?></h3>

    <p><?php echo $descripcion; ?></p>

    <p>
        <strong>
            $<?php echo number_format($precio, 2); ?>
        </strong>
    </p>

    <p style="font-size:0.9em;color:<?php echo $stock > 0 ? '#28a745' : '#dc3545'; ?>">
        Stock disponible: <?php echo $stock; ?>
    </p>

    <p>
        Código XML: <?php echo $id; ?>
    </p>

    <?php if ($stock > 0): ?>

<form method="POST">

    <input type="hidden"
           name="id"
           value="<?php echo str_replace('P','',$id); ?>">

    <input type="hidden"
           name="nombre"
           value="<?php echo $nombre; ?>">

    <input type="hidden"
           name="precio"
           value="<?php echo $precio; ?>">

    <button type="submit"
            name="agregar"
            class="btn">

        Agregar al carrito

    </button>

</form>

<?php else: ?>

<button class="btn btn-danger" disabled>
    Agotado
</button>

<?php endif; ?>
</div>

<?php endforeach; ?>

</div>

</body>
</html>