<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_iddep = htmlspecialchars(trim($_POST['txt_iddep'] ?? ''));
    $txt_desdep = htmlspecialchars(trim($_POST['txt_desdep'] ?? ''));

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'departamentos.php?';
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

            $sql = 'DELETE FROM public."departamentos" WHERE iddep = :iddep';
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute(['iddep' => $txt_iddep])) {
                // echo "Record deleted successfully.";
                $url = 'departamentos.php?mensaje=El departamento ' . $txt_iddep . ' ha sido borrado.';
                echo "<SCRIPT>window.location='$url';</SCRIPT>";
            } else {
                echo 'Error deleting record.';
            }

            // -----------------------------/////////////////////////////////////////////
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_iddep = trim($_REQUEST['txt_iddep'] ?? '');
    $txt_desdep = trim($_REQUEST['txt_desdep'] ?? '');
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
    <form name='fsucursal' method="POST" action=''>     
            <input type="hidden" name="txt_iddep" value="<?php echo htmlspecialchars($txt_iddep); ?>">
            <input type="hidden" name="txt_desdep" value="<?php echo htmlspecialchars($txt_desdep); ?>">

            <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
            <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">

        <div class="steampunk-body" style="width: 40vw;"> 
           <table>
              <tbody>
                 <tr>
                   <td>   
                     <span class="label-primary">ID:</span>
                     <span class="label-accent"><?php echo $txt_iddep; ?></span>
                     </br>
                     <span class="label-primary">Descripción:</span>
                     <span class="label-accent"><?php echo $txt_desdep ?></span>
                   </td>
                 <tr>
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
 <!--   </div> 
</body>
</html>