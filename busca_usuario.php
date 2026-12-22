
<?php
$txt_usuario = htmlspecialchars($_REQUEST['txt_usuario']);
    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');

// --------------------------------------------------------
// Database configuration
$host = 'localhost';
$dbname = 'Ejemplos';
$user = 'postgres';
$password = 'harryh';

$row = null;
$error = null;

try {
    // Connect to PostgreSQL using PDO
    $dsn = "pgsql:host=$host;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // Prepare and execute the query safely using a named parameter
    $stmt = $pdo->prepare('SELECT * FROM public."usuarios" WHERE usuario = :usuario');
    $stmt->execute(['usuario' => $txt_usuario]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database connection or query failed: ' . $e->getMessage();
}

// -------------------------------------------------------------------------------------------
if ($row) {  // REGISTRO EXISTE
        $url  = 'detalle_usuario.php?txt_usuario=' . $row['usuario'] ;
        $url .= '&txt_nombre=' . $row['nombre'];
        $url .= '&txt_contra=' . $row['contra'];
        $url .= '&lst_tipo=' . $row['tipo'];                             
        $url .= '&limit=' . $limit;
        $url .= '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {  // REGISTRO NO EXISTE
        $url = 'prepara_busqueda_usuario.php?mensaje=El usuario ' . $txt_usuario . '   ! no fue encontrado. !';   
        
        $url .= '&limit=' . $limit . '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
}
?>




