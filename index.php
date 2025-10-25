<?php
// Configuración de conexión a la base de datos
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db = "tienda";

// Crear objeto mysqli para conectar
$mysqli = new mysqli($host, $user, $pass, $db);

// Si hay error al conectar, detener y mostrar mensaje simple
if ($mysqli->connect_errno) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Si el formulario se envía por POST, procesar nuevo producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tomar los valores enviados y limpiarlos mínimamente
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);

    // Validar: nombre no vacío y precio mayor que 0
    if ($nombre !== '' && $precio > 0) {
        // Preparar sentencia segura para evitar inyección SQL
        $stmt = $mysqli->prepare("INSERT INTO productos (nombre, precio) VALUES (?, ?)");
        $stmt->bind_param("sd", $nombre, $precio);
        $stmt->execute();
        $stmt->close();
    }

    // Redirigir de vuelta para evitar reenvío del formulario al refrescar
    header("Location: index.php");
    exit;
}

// Si viene parámetro 'toggle' por GET, cambiar estado 'adquirido' del producto
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']); // forzar entero para seguridad básica
    // Alternar 0/1 en la columna 'adquirido'
    $mysqli->query("UPDATE productos SET adquirido = 1 - adquirido WHERE id = $id");
    header("Location: index.php");
    exit;
}

// Obtener todos los productos, ordenados por id descendente
$res = $mysqli->query("SELECT * FROM productos ORDER BY id DESC");
$items = $res->fetch_all(MYSQLI_ASSOC);

// Nota: se eliminó un carácter suelto que había en el archivo original (posible fuente de error)

?>

<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Tienda (mini)</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* Estilos simples para que se vea presentable */
body{font-family:Arial; max-width:720px; margin:24px auto;}
table{width:100%; border-collapse:collapse;}
td,th{border:1px solid #ddd; padding:8px;}
form{margin:16px 0;}
.ok{color:green; font-weight:bold;}
.btn{padding:6px 10px; text-decoration:none; border:1px solid #555; border-radius:6px;}
</style>
</head>
<body>
 <h1>Inventario simple</h1>

 <!-- Formulario para agregar producto -->
 <form method="post">
   <label>Nombre: <input name="nombre" required></label>
   <label>Precio: <input name="precio" type="number" step="0.01" required></label>
   <button>Agregar</button>
 </form>

 <!-- Tabla que muestra los productos -->
 <table>
   <thead>
     <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Adquirido</th><th>Acción</th></tr>
   </thead>
   <tbody>
     <?php foreach($items as $p): ?>
     <tr>
       <!-- htmlspecialchars para evitar XSS -->
       <td><?= htmlspecialchars($p['id']) ?></td>
       <td><?= htmlspecialchars($p['nombre']) ?></td>
       <!-- number_format para mostrar precio con 2 decimales -->
       <td><?= number_format($p['precio'], 2) ?></td>
       <!-- Mostrar 'Sí' en verde si adquirido es true/1 -->
       <td><?= $p['adquirido'] ? '<span class="ok">Sí</span>' : 'No' ?></td>
       <!-- Enlace que hace toggle del estado (envía GET ?toggle=ID) -->
       <td><a class="btn" href="?toggle=<?= intval($p['id']) ?>">Toggle</a></td>
     </tr>
     <?php endforeach; ?>
   </tbody>
 </table>
</body>
</html>