
<?php
// --------------------------------------------------------------------------------
//        SE OBTIENEN Y FORMATEAN LAS VARIABLES
// ----------------------------------------------------------------------------------

$idsuc = strtoupper(trim($_REQUEST['txt_idsuc'] ?? ''));
$dessuc = trim($_REQUEST['txt_dessuc'] ?? '');

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');  
    

// Database configuration
$host = 'localhost';
$dbname = 'Ejemplos';
$user = 'postgres';
$password = 'harryh';

try {
    // Create a new PDO instance for PostgreSQL
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Variables for the update
    $success = false;
    $sql = 'UPDATE public."sucursales" SET dessuc = :dessuc WHERE idsuc = :idsuc';
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        ':idsuc' => $idsuc,
        ':dessuc' => $dessuc
    ]);
    // -----------------------------------------------------------------
    $url = 'confirma_edicion_sucursal.php?txt_idsuc=' . $idsuc;
    $url .= '&txt_dessuc=' . $dessuc;
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
    // ------------------------------------------------------------------
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}

?>




