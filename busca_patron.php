
<?php
// --------------------------------------------------------------------------------
//        SE FORMATEAN  (A MAYUSCULAS)  LAS VARIABLES
// ----------------------------------------------------------------------------------
$idpat = htmlspecialchars($_REQUEST['text_idpat']);
$idpat = strtoupper($idpat);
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
    $stmt = $pdo->prepare('SELECT idpat, nombre FROM public."patrones" WHERE idpat = :idpat');
    $stmt->execute(['idpat' => $idpat]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = 'Database connection or query failed: ' . $e->getMessage();
}

// -------------------------------------------------------------------------------------------
if ($row) {  // REGISTRO EXISTE
    $url = 'editar_patron.php?text_idpat=' . $row['idpat'] . '&mensaje=Registro encontrado.';
    $url .= '&color=green';
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {  // REGISTRO NO EXISTE
    $url = 'prepara_busqueda_patron.php?mensaje=El patrón ' . $idpat . '   ! no fue encontrado. !';;
    $url .= '&color=red';
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
}
?>




