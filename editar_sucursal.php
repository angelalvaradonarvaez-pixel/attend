<?php
require_once './funciones_generales.php';
// Initialize variables for feedback message
//$txt_idsuc = '';
//$txt_dessuc = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_idsuc = htmlspecialchars(trim($_POST['txt_idsuc'] ?? ''));
    $txt_dessuc = htmlspecialchars(trim($_POST['txt_dessuc'] ?? ''));

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');  

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'sucursales.php';
            $url .= '?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            $error_seccion1 = '';
            $error_idsuc = '';
            $error_dessuc = '';

            $error_dessuc = valida_campo($txt_dessuc, 'texto', 'Descripción', 'La');
            $error_seccion1 .= $error_dessuc;

            if (empty($error_seccion1)) {
                $step = 2;  // Ir a grabar registro
            } else {
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_idsuc = trim($_REQUEST['txt_idsuc'] ?? '');
//    $txt_dessuc = trim($_REQUEST['txt_dessuc'] ?? '');

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');  

    $step = (int) ($_REQUEST['step'] ?? 1);

    $error_idsuc =  htmlspecialchars($_REQUEST['error_idsuc'] ?? '');
    $error_dessuc = '';
// >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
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
        $stmt = $pdo->prepare('SELECT idsuc, dessuc FROM public."sucursales" WHERE idsuc = :idsuc');
        $stmt->execute(['idsuc' => $txt_idsuc]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Database connection or query failed: ' . $e->getMessage();
    }

    // -------------------------------------------------------------------------------------------
    if ($row) {
        $txt_idsuc = strtoupper(trim($row['idsuc']));
        $txt_dessuc = trim($row['dessuc']);
    } else {  // REGISTRO NO EXISTE
        $url = 'sucursales.php?mensaje=En la sucursal ' . $idsuc . ' ! hay inconsitencia de datos, llamar al encargado de sistemas. !';
                $url .= '&limit=' . $limit . '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
    }

    if (isset($_REQUEST['mensaje'])) {
        $message = $_REQUEST['mensaje'];
    } else {
        $message = '';
    }

// >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
}

?>
<!DOCTYPE html>
<html lang="en">
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de asistencia</title>
    <script type="text/javascript" src="./js/funciones.js"></script>
    <link rel="stylesheet" href="./css/style_captura.css">
    <!-- Import Victorian-style serif font -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=IM+Fell+English&display=swap" rel="stylesheet"> 
  </head>

  <body>
    <h1>Editar sucursal</h1>
  <?php
switch ($step) {
    case 1:
?>   
<form name='fsucursal' method="POST" action=''>
    <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
    <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">
    
<div class="steampunk-body" style="width: 40vw;">  
     <table>
         <tbody>
             <tr>
                <td>        
                    <div class="form-group">                
                         <?php if (empty($error_idsuc)) { ?>
                                   <label for="txt_idsuc">*ID</label>
                          <?php } else { ?>
                                   <label for="txt_idsuc" class="red-text"><?php echo $error_idsuc; ?></label>
                          <?php } ?>
                         <input type="text" id="txt_idsuc" name="txt_idsuc" maxlength="3" style="width: 10%;" readonly value="<?php echo $txt_idsuc; ?>" >
                    </div>

                    <div class="form-group">
                         <?php if (empty($error_dessuc)) { ?>
                                   <label for="txt_dessuc">*Descripción</label>
                          <?php } else { ?>
                                   <label for="txt_dessuc" class="red-text"><?php echo $error_dessuc; ?></label>
                          <?php } ?>
                          <!-- Standard text field -->
                          <input type="text" id="txt_dessuc" name="txt_dessuc" maxlength="40" autocomplete="off" style="width: 50%;" value="<?php echo $txt_dessuc; ?>" >
                    </div>
                </td>
              </tr>
          </tbody>
      </table>
</div> <!-- Close steampunk-body -->
 </br>
        <div class="steampunk-footer">   
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="cancelar" class="steampunk-btn" >Cancelar</button>                   
                  <button type="submit" name="action" value="grabar" class="steampunk-btn" >Grabar</button>                   
            </div>            
        </div> <!-- Close steampunk-footer -->
</form>
<?php break; ?>
<?php case 2: ?>               
<?php
        $url = 'graba_edicion_sucursal.php?txt_idsuc=' . $_POST['txt_idsuc'];
        $url .= '&txt_dessuc=' . $_POST['txt_dessuc'];
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>
</body>
</html>