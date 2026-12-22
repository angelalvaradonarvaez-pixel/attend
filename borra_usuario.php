<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_usuario  = htmlspecialchars(trim($_POST['txt_usuario'] ?? ''));
    $txt_nombre = htmlspecialchars(trim($_POST['txt_nombre'] ?? ''));
    $txt_tipo = htmlspecialchars(trim($_POST['txt_tipo'] ?? ''));

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'usuarios.php?';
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

            $sql = 'DELETE FROM public."usuarios" WHERE usuario = :usuario';
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute(['usuario' => $txt_usuario])) {
                // echo "Record deleted successfully.";
                $url = 'usuarios.php?mensaje=El usuario ' . $txt_usuario . ' ha sido borrado.';
                echo "<SCRIPT>window.location='$url';</SCRIPT>";
            } else {
                echo 'Error deleting record.';
            }

            // -----------------------------/////////////////////////////////////////////
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_tipo = trim($_REQUEST['txt_tipo'] ?? '');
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
    <form name='fusuario' method="POST" action=''>     
            <input type="hidden" name="txt_usuario" value="<?php echo htmlspecialchars($txt_usuario); ?>">
            <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
            <input type="hidden" name="txt_tipo" value="<?php echo htmlspecialchars($txt_tipo); ?>">

            <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
            <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">

        <div class="steampunk-body" style="width: 40vw;"> 
           <table>
              <tbody>
                 <tr>
                   <td>   
                     <span class="label-primary">Usuario:</span>
                     <span class="label-accent"><?php echo $txt_usuario; ?></span>
                     </br>
                     <span class="label-primary">Nombre:</span>
                     <span class="label-accent"><?php echo $txt_nombre ?></span>
                     </br>
                     <span class="label-primary">Tipo:</span>
                     <span class="label-accent"><?php echo $txt_tipo ?></span>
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