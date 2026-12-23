<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_idpat = trim($_REQUEST['txt_idpat'] ?? '');
    $txt_razsoc = trim($_REQUEST['txt_razsoc'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_rfc = trim($_REQUEST['txt_rfc'] ?? '');
    $txt_regpat = trim($_REQUEST['txt_regpat'] ?? '');
    $txt_dir = trim($_REQUEST['txt_dir'] ?? '');
    $txt_tel1 = trim($_REQUEST['txt_tel1'] ?? '');
    $txt_tel2 = trim($_REQUEST['txt_tel2'] ?? '');
    $txt_email = trim($_REQUEST['txt_email'] ?? '');

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'patrones.php?';
            $url .= 'limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'borrar') {
            // -----------------------------/////////////////////////////////////////////
            $host = 'localhost';
            $db = 'Ejemplos';
            $user = 'postgres';
            $pass = 'harryh';

            try {
                // Establish a secure PDO connection to PostgreSQL
                $dsn = "pgsql:host=$host;dbname=$db";
                $pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                die('Connection failed: ' . $e->getMessage());
            }

            // Assuming $pdo is your active PDO connection

            $sql = 'DELETE FROM public."patrones" WHERE idpat = :idpat';
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute(['idpat' => $txt_idpat])) {
                // echo "Record deleted successfully.";
                $url = 'patrones.php?mensaje=El patrón ' . $txt_idpat . ' ha sido borrado.';
                echo "<SCRIPT>window.location='$url';</SCRIPT>";
            } else {
                echo 'Error deleting record.';
            }

            
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
   $txt_idpat = trim($_REQUEST['txt_idpat'] ?? '');
    $txt_razsoc = trim($_REQUEST['txt_razsoc'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_rfc = trim($_REQUEST['txt_rfc'] ?? '');
    $txt_regpat = trim($_REQUEST['txt_regpat'] ?? '');
    $txt_dir = trim($_REQUEST['txt_dir'] ?? '');
    $txt_tel1 = trim($_REQUEST['txt_tel1'] ?? '');
    $txt_tel2 = trim($_REQUEST['txt_tel2'] ?? '');
    $txt_email = trim($_REQUEST['txt_email'] ?? '');

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');
}
?>


<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de asistencia</title>
    <link rel="stylesheet" href="./css/style_captura.css">
    <!-- Import Victorian-style serif font -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=IM+Fell+English&display=swap" rel="stylesheet"> 
  </head>

<body>
<h1>¿ Seguro de borrar ?</h1>
<!-- <div class="form-container">   -->
    <form name='fpatron' method="POST" action=''>     
            <input type="hidden" name="txt_idpat" value="<?php echo htmlspecialchars($txt_idpat); ?>">
            <input type="hidden" name="txt_razsoc" value="<?php echo htmlspecialchars($txt_razsoc); ?>">
            <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
            <input type="hidden" name="txt_rfc" value="<?php echo htmlspecialchars($txt_rfc); ?>">
            <input type="hidden" name="txt_regpat" value="<?php echo htmlspecialchars($txt_regpat); ?>">
            <input type="hidden" name="txt_dir" value="<?php echo htmlspecialchars($txt_dir); ?>">
            <input type="hidden" name="txt_tel1" value="<?php echo htmlspecialchars($txt_tel1); ?>">
            <input type="hidden" name="txt_tel2" value="<?php echo htmlspecialchars($txt_tel2); ?>">
            <input type="hidden" name="txt_email" value="<?php echo htmlspecialchars($txt_email); ?>">

            <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
            <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">

        <div class="steampunk-body" style="width: 40vw;"> 
           <table>
              <tbody>
                 <tr>
                   <td>   
                     <span class="label-primary">ID:</span>
                     <span class="label-accent"><?php echo $txt_idpat; ?></span>
                     </br>
                     <span class="label-primary">Nombre:</span>
                     <span class="label-accent"><?php echo $txt_nombre ?></span>
                     </br>
                     <span class="label-primary">Razón Social:</span>
                     <span class="label-accent"><?php echo $txt_razsoc ?></span>
                     </br>
                     <span class="label-primary">RFC:</span>
                     <span class="label-accent"><?php echo $txt_rfc ?></span>
                     </br>
                     <span class="label-primary">Registro Patronal:</span>
                     <span class="label-accent"><?php echo $txt_regpat ?></span>
                     </br>
                     <span class="label-primary">Dirección:</span>
                     <span class="label-accent"><?php echo $txt_dir ?></span>
                     </br>
                     <span class="label-primary">Teléfono 1:</span>
                     <span class="label-accent"><?php echo $txt_tel1 ?></span>
                     </br>
                     <span class="label-primary">Teléfono 2:</span>
                     <span class="label-accent"><?php echo $txt_tel2 ?></span>
                     </br>
                     <span class="label-primary">Email:</span>
                     <span class="label-accent"><?php echo $txt_email ?></span>
                   </td>
                 </tr>
                </tbody>
          </table>
        </div> <!-- Close steampunk-body -->

           </br>
        <div class="steampunk-footer">    
            <div style="display: flex; gap: 10px;">
                 <button type="submit" name="action" value="cancelar" class="steampunk-btn" >Cancelar</button>                   
                 <button type="submit" name="action" value="borrar" class="steampunk-btn" >Borrar</button>                   
            </div>
        </div> <!-- Close steampunk-footer -->  
    </form>

<!--   </div> -->
</body>
</html>
