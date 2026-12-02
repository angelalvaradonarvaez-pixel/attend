
<?php
// --------------------------------------------------------------------------------
//        SE FORMATEAN  (A MAYUSCULAS)  LAS VARIABLES
// ----------------------------------------------------------------------------------
$idpat = htmlspecialchars($_REQUEST['text_idpat']);
$razsoc = htmlspecialchars($_REQUEST['text_razsoc']);
$nombre = htmlspecialchars($_REQUEST['text_nombre']);
$rfc = htmlspecialchars($_REQUEST['text_rfc']);
$regpat = htmlspecialchars($_REQUEST['text_regpat']);
$dir = htmlspecialchars($_REQUEST['text_dir']);
$tel1 = htmlspecialchars($_REQUEST['text_tel1']);
$tel2 = htmlspecialchars($_REQUEST['text_tel2']);
$email = htmlspecialchars($_REQUEST['text_email']);
$email = strtolower($email);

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
    $url = 'agregar_patron.php?mensaje=el patron ' . $idpat . ' ! ya existe  !';;
    $url .= '&color=red';
    $url .= '&text_razsoc=' . $_REQUEST['text_razsoc'];
    $url .= '&text_nombre=' . $_REQUEST['text_nombre'];
    $url .= '&text_rfc=' . $_REQUEST['text_rfc'];
    $url .= '&text_regpat=' . $_REQUEST['text_regpat'];
    $url .= '&text_dir=' . $_REQUEST['text_dir'];
    $url .= '&text_tel1=' . $_REQUEST['text_tel1'];
    $url .= '&text_tel2=' . $_REQUEST['text_tel2'];
    $url .= '&text_email=' . $_REQUEST['text_email'];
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
        $url = 'confirma_nuevo_patron.php?text_idpat=' . $idpat;
        $url .= '&text_razsoc=' . $razsoc;
        $url .= '&text_nombre=' . $nombre;
        $url .= '&text_rfc=' . $rfc;
        $url .= '&text_regpat=' . $regpat;
        $url .= '&text_dir=' . $dir;
        $url .= '&text_tel1=' . $tel1;
        $url .= '&text_tel2=' . $tel2;
        $url .= '&text_email=' . $email;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";

        //    <a href='agregar_patron.php?'>Nuevo patrón</a>
        //   <a href='patrones.php?'>Ver patrones</a>
        //    <a href='index.php?'>Menu</a>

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




