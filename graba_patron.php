
<?php
// --------------------------------------------------------------------------------
//        SE FORMATEAN  (A MAYUSCULAS)  LAS VARIABLES
// ----------------------------------------------------------------------------------
$idpat = htmlspecialchars(strtoupper($_REQUEST['txt_idpat']));
$razsoc = htmlspecialchars($_REQUEST['txt_razsoc']);
$nombre = htmlspecialchars($_REQUEST['txt_nombre']);
$rfc = htmlspecialchars($_REQUEST['txt_rfc']);
     $rfc = strtoupper($rfc);
$regpat = htmlspecialchars($_REQUEST['txt_regpat']);
     $regpat = strtoupper($regpat);
$dir = htmlspecialchars($_REQUEST['txt_dir']);
$tel1 = htmlspecialchars($_REQUEST['txt_tel1']);
$tel2 = htmlspecialchars($_REQUEST['txt_tel2']);
$email = htmlspecialchars($_REQUEST['txt_email']);
$email = strtolower($email);

$limit = trim($_REQUEST['limit'] ?? '');
      $page = trim($_REQUEST['page'] ?? '');  

// --------------------------------------------------------------------------------------------------------------------
//            SE VALIDA QUE EL ID NO ESTE REPETIDO
// ---------------------------------------------------------------------------------------------------------------------
// Database configuration
$host = 'localhost';
$db = 'Ejemplos';
$user = 'postgres';
$pass = 'harryh';
$port = '5432';

$dsn = "pgsql:host=$host;port=$port;dbname=$db";

try {
    // Create a PDO instance with error mode set to exception
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    // The value you want to look up in the 'idsuc' column
    $targetId = $idpat;
    // Prepare the SQL query using LIMIT 1 for performance
    $sql = 'SELECT 1 FROM public."patrones" WHERE "idpat" = :idpat LIMIT 1';
    $stmt = $pdo->prepare($sql);
    // Execute the query securely with the parameter binding
    $stmt->execute(['idpat' => $targetId]);
    // fetchColumn() returns the first column of the next row, or false if no rows exist
    $exists = $stmt->fetchColumn() !== false;
} catch (\PDOException $e) {
    echo 'Connection or query failed: ' . $e->getMessage();
}
// -------------------------------------------------------------------------------------------
if ($exists)  // REGISTRO YA EXISTE
{
    $url = 'agregar_patron.php?error_idpat=El ID ' . $idpat . ' ! ya existe  !';
    $url .= '&txt_razsoc=' . $_REQUEST['txt_razsoc'];
    $url .= '&txt_nombre=' . $_REQUEST['txt_nombre'];
    $url .= '&txt_rfc=' . $_REQUEST['txt_rfc'];
    $url .= '&txt_regpat=' . $_REQUEST['txt_regpat'];
    $url .= '&txt_dir=' . $_REQUEST['txt_dir'];
    $url .= '&txt_tel1=' . $_REQUEST['txt_tel1'];
    $url .= '&txt_tel2=' . $_REQUEST['txt_tel2'];
    $url .= '&txt_email=' . $_REQUEST['txt_email'];
    $url .= '&limit=' . $limit;
    $url .= '&page=' . $page;

    echo "<SCRIPT>window.location='$url';</SCRIPT>";
} else {
    // ---------------------------------------------------
    //                      SE GRABA EL REGISTRO
    // ----------------------------------------------------
    try {
        //   LA CONEXIÓN YA ESTÁ ESTABLECIDA ARRIBA,
        $sql = 'INSERT INTO public."patrones" ("idpat", "razsoc", "nombre", "rfc", "regpat", "dir", "tel1", "tel2", "email") VALUES (:idpat, :razsoc, :nombre, :rfc, :regpat, :dir, :tel1, :tel2, :email)';
        // Prepare and execute statement
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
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
        $url = 'confirma_nuevo_patron.php?txt_idpat=' . $idpat;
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
    } catch (PDOException $e) {
        // Check for duplicate primary key error (SQLSTATE 23505)
        if ($e->getCode() === '23505') {
            $message = 'Error: A record with this ID already exists.';
        } else {
            $message = 'Database error: ' . $e->getMessage();
        }
        $messageType = 'error';
    }
}
?>




