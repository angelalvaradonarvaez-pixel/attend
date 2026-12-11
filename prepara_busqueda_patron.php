<?php
require_once './funciones_generales.php';
// Initialize variables for feedback message
//$text_idpat = '';
// $text_nombre    = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'patrones.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'buscar') {
            $text_idpat = htmlspecialchars(trim($_POST['text_idpat'] ?? ''));
            // Validate fields
            $message = '';
            $message .= valida_campo($text_idpat, 'alfanumerico', 'ID', 'El');
            //  $message .= valida_campo($text_dessuc, 'texto', 'Descripción');
            if (empty($message)) {  // TODOS LOS CAMPOS SON VALIDOS
                $url = 'busca_patron.php?text_idpat=' . $_POST['text_idpat'];
                echo "<SCRIPT>window.location='$url';</SCRIPT>";
            } 
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $text_idpat = strtoupper(trim($_REQUEST['text_idpat'] ?? ''));
    if (isset($_REQUEST['mensaje'])) {
        $message = $_REQUEST['mensaje'];
    } else {
        $message = '';
    }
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
    <h1>Buscar patrón</h1>
    <div class="steampunk-ledger">
        <form name='fpatrones' method="POST" action=''>    
            <div class="form-group">
                <label for="text_idpat">*ID</label>
                <input type="text" id="text_idpat" name="text_idpat" maxlength="10" autocomplete="off" value="<?php echo $text_idpat; ?>" >
            </div>
           <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="cancelar" class="steampunk-btn" >Cancelar</button>                   
                  <button type="submit" name="action" value="buscar" class="steampunk-btn" >Buscar</button>                   
            </div>
        </form>
<!--     Mensaje de validación al pie de la página si existe -->
        <?php if (!empty($message)): ?>
            <div class="ledger-response">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>