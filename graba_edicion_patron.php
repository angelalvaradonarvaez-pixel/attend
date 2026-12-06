
<?php
// --------------------------------------------------------------------------------
//        SE OBTIENEN Y FORMATEAN LAS VARIABLES
// ----------------------------------------------------------------------------------

$idpat = strtoupper(trim($_REQUEST['text_idpat'] ?? ''));

$razsoc = trim($_REQUEST['text_razsoc'] ?? '');
$nombre = trim($_REQUEST['text_nombre'] ?? '');
$rfc = trim($_REQUEST['text_rfc'] ?? '');
$regpat = trim($_REQUEST['text_regpat'] ?? '');
$dir = trim($_REQUEST['text_dir'] ?? '');
$tel1 = trim($_REQUEST['text_tel1'] ?? '');
$tel2 = trim($_REQUEST['text_tel2'] ?? '');
$email = trim($_REQUEST['text_email'] ?? '');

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
    $url = 'confirma_edicion_patron.php?text_idpat=' . $idpat;
    $url .= '&text_razsoc=' . $razsoc;
    $url .= '&text_nombre=' . $nombre;
    $url .= '&text_rfc=' . $rfc;
    $url .= '&text_regpat=' . $regpat;
    $url .= '&text_dir=' . $dir;
    $url .= '&text_tel1=' . $tel1;
    $url .= '&text_tel2=' . $tel2;
    $url .= '&text_email=' . $email;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
    // ------------------------------------------------------------------
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}

?>




