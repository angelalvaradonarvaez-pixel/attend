
<?php
// --------------------------------------------------------------------------------
//        SE OBTIENEN Y FORMATEAN LAS VARIABLES
// ----------------------------------------------------------------------------------

$usuario = htmlspecialchars($_REQUEST['txt_usuario']);
$nombre = htmlspecialchars($_REQUEST['txt_nombre']);
$contra = htmlspecialchars($_REQUEST['txt_contra']);
$lst_tipo = htmlspecialchars($_REQUEST['lst_tipo'] ?? '');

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
    $sql = 'UPDATE public."usuarios" SET nombre = :nombre, contra = :contra, tipo = :tipo WHERE usuario = :usuario';
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([
        ':usuario' => $usuario,
        ':nombre' => $nombre,
        ':contra' => $contra,
        ':tipo' => $lst_tipo
    ]);
    // -----------------------------------------------------------------
    $url = 'confirma_edicion_usuario.php?txt_usuario=' . $usuario;
    $url .= '&txt_nombre=' . $nombre;
    $url .= '&txt_contra=' . $contra;
    $url .= '&lst_tipo=' . $lst_tipo;
    
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;
    echo "<SCRIPT>window.location='$url';</SCRIPT>";
    // ------------------------------------------------------------------
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}

?>




