
<?php
// --------------------------------------------------------------------------------
//        SE OBTIENEN Y FORMATEAN LAS VARIABLES
// ----------------------------------------------------------------------------------

$iddep = strtoupper(trim($_REQUEST['txt_iddep'] ?? ''));
$desdep = trim($_REQUEST['txt_desdep'] ?? '');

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
    $sql = 'UPDATE public."departamentos" SET desdep = :desdep WHERE iddep = :iddep';
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        ':iddep' => $iddep,
        ':desdep' => $desdep
    ]);
    // -----------------------------------------------------------------
    $url = 'confirma_edicion_departamento.php?txt_iddep=' . $iddep;
    $url .= '&txt_desdep=' . $desdep;
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
    // ------------------------------------------------------------------
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}

?>




