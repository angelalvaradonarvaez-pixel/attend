<?php
require_once './funciones_generales.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_iddep = htmlspecialchars(trim($_POST['txt_iddep'] ?? ''));
    $txt_desdep = htmlspecialchars(trim($_POST['txt_desdep'] ?? ''));

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');  

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'departamentos.php';
            $url .= '?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            $error_seccion1 = '';
            $error_iddep = '';
            $error_desdep = '';

            $error_desdep = valida_campo($txt_desdep, 'texto', 'Descripción', 'La');
            $error_seccion1 .= $error_desdep;

            if (empty($error_seccion1)) {
                $step = 2;  // Ir a grabar registro
            } else {
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_iddep = trim($_REQUEST['txt_iddep'] ?? '');
//    $txt_desdep = trim($_REQUEST['txt_desdep'] ?? '');

    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');  

    $step = (int) ($_REQUEST['step'] ?? 1);

    $error_iddep =  htmlspecialchars($_REQUEST['error_iddep'] ?? '');
    $error_desdep = '';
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
        $stmt = $pdo->prepare('SELECT iddep, desdep FROM public."departamentos" WHERE iddep = :iddep');
        $stmt->execute(['iddep' => $txt_iddep]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Database connection or query failed: ' . $e->getMessage();
    }

    // -------------------------------------------------------------------------------------------
    if ($row) {
        $txt_iddep = strtoupper(trim($row['iddep']));
        $txt_desdep = trim($row['desdep']);
    } else {  // REGISTRO NO EXISTE
        $url = 'departamentos.php?mensaje=En la departamento ' . $iddep . ' ! hay inconsitencia de datos, llamar al encargado de sistemas. !';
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
    <h1>Editar departamento</h1>
  <?php
switch ($step) {
    case 1:
?>   
<form name='fdepartamento' method="POST" action=''>
    <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
    <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">
    
<div class="steampunk-body" style="width: 40vw;">  
     <table>
         <tbody>
             <tr>
                <td>        
                    <div class="form-group">                
                         <?php if (empty($error_iddep)) { ?>
                                   <label for="txt_iddep">*ID</label>
                          <?php } else { ?>
                                   <label for="txt_iddep" class="red-text"><?php echo $error_iddep; ?></label>
                          <?php } ?>
                         <input type="text" id="txt_iddep" name="txt_iddep" maxlength="3" style="width: 10%;" readonly value="<?php echo $txt_iddep; ?>" >
                    </div>

                    <div class="form-group">
                         <?php if (empty($error_desdep)) { ?>
                                   <label for="txt_desdep">*Descripción</label>
                          <?php } else { ?>
                                   <label for="txt_desdep" class="red-text"><?php echo $error_desdep; ?></label>
                          <?php } ?>
                          <!-- Standard text field -->
                          <input type="text" id="txt_desdep" name="txt_desdep" maxlength="40" autocomplete="off" style="width: 50%;" value="<?php echo $txt_desdep; ?>" >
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
        $url = 'graba_edicion_departamento.php?txt_iddep=' . $_POST['txt_iddep'];
        $url .= '&txt_desdep=' . $_POST['txt_desdep'];
        $url .= '&limit=' . $limit;
        $url .= '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>
</body>
</html>