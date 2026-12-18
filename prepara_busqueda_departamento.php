<?php
require_once './funciones_generales.php';
if (isset($_REQUEST['mensaje'])) {
    $message = $_REQUEST['mensaje'];
} else {
    $message = '';
}
// Initialize variables for feedback message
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
        } elseif ($clicked_button === 'buscar') {
            $error_seccion1 = '';
            $error_iddep = '';

            $error_iddep = valida_campo($txt_iddep, 'alfanumerico', 'ID', 'El');
            $error_seccion1 .= $error_iddep;

            if (empty($error_seccion1)) {
                $step = 2;  // Ir a buscar  registro
            } else {
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_iddep = '';
    $error_iddep = '';

    $step = 1;
    $limit = trim($_REQUEST['limit'] ?? '');
    $page = trim($_REQUEST['page'] ?? '');
}
// >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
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
    <h1>Buscar departamento</h1>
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
                         <input type="text" id="txt_iddep" name="txt_iddep" maxlength="3" autocomplete="off" style="width: 10%;" value="<?php echo $txt_iddep; ?>" >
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
                  <button type="submit" name="action" value="buscar" class="steampunk-btn" >Buscar</button>                   
            </div>            
        </div> <!-- Close steampunk-footer -->
</form>
<?php break; ?>
<?php case 2: ?>               
          <?php
            $url = 'busca_departamento.php?txt_iddep=' . $txt_iddep;
            $url .= '&limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
          ?>    
<?php break; ?>
<?php } // End switch ?>

<!--     Mensaje de validación al pie de la página si existe -->
        <?php if (!empty($message)): ?>
            <div class="ledger-response">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
</body>
</html>