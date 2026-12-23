
<?php
$idpat = htmlspecialchars($_REQUEST['txt_idpat']);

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
    $stmt = $pdo->prepare('SELECT * FROM public."patrones" WHERE idpat = :idpat');
    $stmt->execute(['idpat' => $idpat]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database connection or query failed: ' . $e->getMessage();
}

// -------------------------------------------------------------------------------------------
if ($row) {  // REGISTRO EXISTE
    $url = 'detalle_patron.php?txt_idpat=' . $row['idpat'];
    $url .= '&txt_razsoc=' . $row['razsoc'];
    $url .= '&txt_nombre=' . $row['nombre'];
    $url .= '&txt_rfc=' . $row['rfc'];
    $url .= '&txt_regpat=' . $row['regpat'];
    $url .= '&txt_dir=' . $row['dir'];
    $url .= '&txt_tel1=' . $row['tel1'];
    $url .= '&txt_tel2=' . $row['tel2'];
    $url .= '&txt_email=' . $row['email'];
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {  // REGISTRO NO EXISTE
    $url = 'prepara_busqueda_patron.php?mensaje=El patron ' . $idpat . '   ! no fue encontrado. !';
    $url .= '&limit=' . $limit . '&page=' . $page;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
}
?>




