
<?php
$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

// --------------------------------------------------------------------------------
//        SE OBTIENEN Y FORMATEAN LAS VARIABLES
// ----------------------------------------------------------------------------------

$idpat = trim($_REQUEST['txt_idpat'] ?? '');

$razsoc = trim($_REQUEST['txt_razsoc'] ?? '');
$nombre = trim($_REQUEST['txt_nombre'] ?? '');
$rfc = trim($_REQUEST['txt_rfc'] ?? '');
      $rfc = strtoupper($rfc);
$regpat = trim($_REQUEST['txt_regpat'] ?? '');
      $regpat = strtoupper($regpat);
$dir = trim($_REQUEST['txt_dir'] ?? '');
$tel1 = trim($_REQUEST['txt_tel1'] ?? '');
$tel2 = trim($_REQUEST['txt_tel2'] ?? '');
$email = trim($_REQUEST['txt_email'] ?? '');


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
    $sql = 'UPDATE public."patrones" SET razsoc = :razsoc, nombre = :nombre, rfc = :rfc, regpat = :regpat, dir = :dir, tel1 = :tel1, tel2 = :tel2, email = :email WHERE idpat = :idpat';
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        ':idpat' => $idpat,
        ':razsoc' => $razsoc,
        ':nombre' => $nombre,
        ':rfc' => $rfc,
        ':regpat' => $regpat,
        ':dir' => $dir,
        ':tel1' => $tel1,
        ':tel2' => $tel2,
        ':email' => $email
    ]);
    // -----------------------------------------------------------------
    $url = 'confirma_edicion_patron.php?txt_idpat=' . $idpat;
    $url .= '&txt_razsoc=' . $razsoc;
    $url .= '&txt_nombre=' . $nombre;
    $url .= '&txt_rfc=' . $rfc;
    $url .= '&txt_regpat=' . $regpat;
    $url .= '&txt_dir=' . $dir;
    $url .= '&txt_tel1=' . $tel1;
    $url .= '&txt_tel2=' . $tel2;
    $url .= '&txt_email=' . $email;
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;       
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
    // ------------------------------------------------------------------
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}

?>




