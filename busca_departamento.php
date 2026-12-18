
<?php
// --------------------------------------------------------------------------------
//        SE FORMATEAN  (A MAYUSCULAS)  LAS VARIABLES
// ----------------------------------------------------------------------------------
$iddep = htmlspecialchars($_REQUEST['txt_iddep']);
$desdep = htmlspecialchars($_REQUEST['txt_desdep'] ?? '');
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
    $stmt = $pdo->prepare('SELECT iddep, desdep FROM public."departamentos" WHERE iddep = :iddep');
    $stmt->execute(['iddep' => $iddep]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database connection or query failed: ' . $e->getMessage();
}

// -------------------------------------------------------------------------------------------
if ($row) {  // REGISTRO EXISTE
        $url  = 'detalle_departamento.php?txt_iddep=' . $row['iddep'] ;
        $url .= '&txt_desdep=' . $row['desdep'];
        $url .= '&limit=' . $limit;
        $url .= '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {  // REGISTRO NO EXISTE
        $url = 'prepara_busqueda_departamento.php?mensaje=La departamento ' . $iddep . '   ! no fue encontrado. !';           
        $url .= '&limit=' . $limit . '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
}
?>




