
<?php
// --------------------------------------------------------------------------------
//        SE FORMATEAN  (A MAYUSCULAS)  LAS VARIABLES
// ----------------------------------------------------------------------------------
$idsuc = htmlspecialchars($_REQUEST['txt_idsuc']);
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
    $stmt = $pdo->prepare('SELECT idsuc, dessuc FROM public."sucursales" WHERE idsuc = :idsuc');
    $stmt->execute(['idsuc' => $idsuc]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database connection or query failed: ' . $e->getMessage();
}

// -------------------------------------------------------------------------------------------
if ($row) {  // REGISTRO EXISTE
        $url  = 'detalle_sucursal.php?txt_idsuc=' . $row['idsuc'] ;
        $url .= '&txt_dessuc=' . $row['dessuc'];
        $url .= '&limit=' . $limit;
        $url .= '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {  // REGISTRO NO EXISTE
        $url = 'prepara_busqueda_sucursal.php?mensaje=La sucursal ' . $idsuc . '   ! no fue encontrada. !';   
        
        $url .= '&limit=' . $limit . '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
}
?>




