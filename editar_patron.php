<?php
require_once './funciones_generales.php';

// Initialize variables for feedback message
$txt_idpat = '';
$txt_razsoc = '';
$txt_nombre = '';
$txt_rfc = '';
$txt_regpat = '';
$txt_dir = '';
$txt_tel1 = '';
$txt_tel2 = '';
$txt_email = '';
$step = 1;

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_idpat = htmlspecialchars(trim($_POST['txt_idpat'] ?? ''));
    $txt_razsoc = htmlspecialchars(trim($_POST['txt_razsoc'] ?? ''));
    $txt_nombre = htmlspecialchars(trim($_POST['txt_nombre'] ?? ''));
    $txt_rfc = htmlspecialchars(trim($_POST['txt_rfc'] ?? ''));
    $txt_regpat = htmlspecialchars(trim($_POST['txt_regpat'] ?? ''));

    $txt_dir = htmlspecialchars(trim($_POST['txt_dir'] ?? ''));
    $txt_tel1 = htmlspecialchars(trim($_POST['txt_tel1'] ?? ''));
    $txt_tel2 = htmlspecialchars(trim($_POST['txt_tel2'] ?? ''));
    $txt_email = htmlspecialchars(trim($_POST['txt_email'] ?? ''));

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'datos_fiscales') {
            $step = 1;
        } elseif ($clicked_button === 'contacto') {
            $step = 2;
        } elseif ($clicked_button === 'cancelar') {
            $url = 'patrones.php';
            $url .= '?limit=' . $limit ;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            // Validate fields
            $error_seccion1 = '';
            $error_idpat = '';
            $error_razsoc = '';
            $error_nombre = '';
            $error_rfc = '';
            $error_regpat = '';

          //  $error_idpat .= valida_campo($txt_idpat, 'alfanumerico', 'ID', 'El');
          //  $error_seccion1 .= $error_idpat;
            $error_razsoc .= valida_campo($txt_razsoc, 'texto', 'Razón Social', 'La');
            $error_seccion1 .= $error_razsoc;       
            $error_nombre .= valida_campo($txt_nombre, 'texto', 'Nombre', 'El');
            $error_seccion1 .= $error_nombre;
            $error_rfc .= valida_campo($txt_rfc, 'alfanumerico', 'RFC', 'El');
            $error_seccion1 .= $error_rfc;
            $error_regpat .= valida_campo($txt_regpat, 'registro_patronal', 'Registro Patronal', 'El');
            $error_seccion1 .= $error_regpat;

            if (empty($error_seccion1)) {
                $error_seccion2 = '';
                $error_dir = valida_campo($txt_dir, 'texto', 'Dirección', 'La');
                $error_seccion2 .= $error_dir;
         //       $error_tel1 .= valida_campo($txt_tel1, 'alfanumerico', 'Teléfono 1', 'El');
         //       $error_seccion2 .= $error_tel1;
         //       $error_tel2 .= valida_campo($txt_tel2, 'alfanumerico', 'Teléfono 2', 'El');
         //       $error_seccion2 .= $error_tel2;
                $error_email = valida_campo($txt_email, 'email', 'Correo electrónico', 'El');
                $error_seccion2 .= $error_email;
                if (empty($error_seccion2)) {
                    $step = 3;  // Ir a grabar registro
                } else {                    
                    $step = 2;
                }
            } else {                
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_idpat = strtoupper(trim($_REQUEST['txt_idpat'] ?? ''));
    $txt_razsoc = trim($_REQUEST['txt_razsoc'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_rfc = trim($_REQUEST['txt_rfc'] ?? '');
    $txt_regpat = trim($_REQUEST['txt_regpat'] ?? '');
    $txt_dir = trim($_REQUEST['txt_dir'] ?? '');
    $txt_tel1 = trim($_REQUEST['txt_tel1'] ?? '');
    $txt_tel2 = trim($_REQUEST['txt_tel2'] ?? '');
    $txt_email = trim($_REQUEST['txt_email'] ?? '');

    $step = (int) ($_REQUEST['step'] ?? 1);

    $error_idpat =  htmlspecialchars($_REQUEST['error_idpat'] ?? '');
    $error_razsoc = '';
    $error_nombre = '';
    $error_rfc = '';
    $error_regpat = '';

    $error_dir = '';
    $error_tel1 = '';
    $error_tel2 = '';
    $error_email = '';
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
    <!-- Include FontAwesome for the eye icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  </head>

<body>
<h1>Editar patrón</h1>
<div class="form-container">    
 <form name='fpatrones' method="POST" action=''>     
    <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
    <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">
       <?php
switch ($step) {
    case 1:
        ?>
            <input type="hidden" name="step" value="1">

            <input type="hidden" name="txt_dir" value="<?php echo htmlspecialchars($txt_dir); ?>">
            <input type="hidden" name="txt_tel1" value="<?php echo htmlspecialchars($txt_tel1); ?>">
            <input type="hidden" name="txt_tel2" value="<?php echo htmlspecialchars($txt_tel2); ?>">
            <input type="hidden" name="txt_email" value="<?php echo htmlspecialchars($txt_email); ?>">

    <div class="steampunk-header"> 
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="datos_fiscales" class="section-btn" >Datos fiscales</button> 
                  <button type="submit" name="action" value="contacto" class="steampunk-btn" >Contacto</button> 
            </div>
    </div>
               </br>

    <div class="steampunk-body" style="width: 40vw;">      
<table>
<tbody>
    <tr>
          <td>
            <div class="form-group">
               <?php if (empty($error_idpat)) { ?>
                    <label for="txt_idpat">*ID</label>
               <?php } else { ?>
                    <label for="txt_idpat" class="red-text"><?php echo $error_idpat; ?></label>
               <?php } ?>                
                <input type="text" id="txt_idpat" name="txt_idpat" maxlength="10" style="width: 10%;" autocomplete="off" readonly  value="<?php echo $txt_idpat; ?>" >
            </div>
           
            <div class="form-group">
               <?php if (empty($error_razsoc)) { ?>
                    <label for="txt_razsoc">*Razón Social</label>
               <?php } else { ?>
                    <label for="txt_razsoc" class="red-text"><?php echo $error_razsoc; ?></label>
               <?php } ?>                
                <input type="text" id="txt_razsoc" name="txt_razsoc" maxlength="80" style="width: 80%;" autocomplete="off" value="<?php echo $txt_razsoc; ?>" >
            </div>

            <div class="form-group">
               <?php if (empty($error_nombre)) { ?>
                    <label for="txt_nombre">*Nombre</label>
               <?php } else { ?>
                    <label for="txt_nombre" class="red-text"><?php echo $error_nombre; ?></label>
               <?php } ?>                
                <input type="text" id="txt_nombre" name="txt_nombre" maxlength="80" style="width: 80%;" autocomplete="off" value="<?php echo $txt_nombre; ?>" >
            </div>

            <div class="form-group">
               <?php if (empty($error_rfc)) { ?>
                    <label for="txt_rfc">*RFC</label>
               <?php } else { ?>
                    <label for="txt_rfc" class="red-text"><?php echo $error_rfc; ?></label>
               <?php } ?>                
                <input type="text" id="txt_rfc" name="txt_rfc" maxlength="15" autocomplete="off"  style="text-transform: uppercase; width: 15%;" value="<?php echo $txt_rfc; ?>" >
            </div>
            <div class="form-group">
               <?php if (empty($error_regpat)) { ?>
                    <label for="txt_regpat">*Registro Patronal</label>
               <?php } else { ?>
                    <label for="txt_regpat" class="red-text"><?php echo $error_regpat; ?></label>
               <?php } ?>                
                <input type="text" id="txt_regpat" name="txt_regpat" maxlength="15" autocomplete="off" style="text-transform: uppercase; width: 15%;" value="<?php echo $txt_regpat; ?>" >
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

    <?php break; ?>
    <?php case 2: ?>
            <input type="hidden" name="step" value="2">
            
            <!-- Pass step 1 fields forward as hidden inputs -->
            <input type="hidden" name="txt_idpat" value="<?php echo htmlspecialchars($txt_idpat); ?>">
            <input type="hidden" name="txt_razsoc" value="<?php echo htmlspecialchars($txt_razsoc); ?>">
            <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
            <input type="hidden" name="txt_rfc" value="<?php echo htmlspecialchars($txt_rfc); ?>">
            <input type="hidden" name="txt_regpat" value="<?php echo htmlspecialchars($txt_regpat); ?>">
           <div class="steampunk-header">
               <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="datos_fiscales" class="steampunk-btn" >Datos fiscales</button> 
                  <button type="submit" name="action" value="contacto" class="section-btn" >Contacto</button> 
               </div>
            </div>
            </br>

 <div class="steampunk-body" style="width: 40vw;">
 <table>
<tbody>
    <tr>
          <td>
        <div class="form-group">
               <?php if (empty($error_dir)) { ?>
                    <label for="txt_dir">*Dirección</label>
               <?php } else { ?>
                    <label for="txt_dir" class="red-text"><?php echo $error_dir; ?></label>
               <?php } ?>                
                <input type="text" id="txt_dir" name="txt_dir" maxlength="80" autocomplete="off" style="width: 80%;" value="<?php echo $txt_dir; ?>" >
            </div>
            <div class="form-group">
               <?php if (empty($error_tel1)) { ?>
                    <label for="txt_tel1">Teléfono 1</label>
               <?php } else { ?>
                    <label for="txt_tel1" class="red-text"><?php echo $error_tel1; ?></label>
               <?php } ?>                
                <input type="text" id="txt_tel1" name="txt_tel1" maxlength="15" autocomplete="off" style="width: 15%;" value="<?php echo $txt_tel1; ?>" >
            </div>
            <div class="form-group">
               <?php if (empty($error_tel2)) { ?>
                    <label for="txt_tel2">Teléfono 2</label>
               <?php } else { ?>
                    <label for="txt_tel2" class="red-text"><?php echo $error_tel2; ?></label>
               <?php } ?>                
                <input type="text" id="txt_tel2" name="txt_tel2" maxlength="15" autocomplete="off" style="width: 15%;" value="<?php echo $txt_tel2; ?>" >
            </div> 
            <div class="form-group">
               <?php if (empty($error_email)) { ?>
                    <label for="txt_email">*Correo electrónico</label>
               <?php } else { ?>
                    <label for="txt_email" class="red-text"><?php echo $error_email; ?></label>
               <?php } ?>                
                <input type="text" id="txt_email" name="txt_email" maxlength="80" autocomplete="off" style="text-transform: lowercase; width: 80%;" value="<?php echo $txt_email; ?>" >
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
        <?php break; ?>
 <?php case 3: ?>               
       <?php
        $url = 'graba_edicion_patron.php?txt_idpat=' . $_POST['txt_idpat'];
        $url .= '&txt_razsoc=' . $_POST['txt_razsoc'];
        $url .= '&txt_nombre=' . $_POST['txt_nombre'];
        $url .= '&txt_rfc=' . $_POST['txt_rfc']  ;
        $url .= '&txt_regpat=' . $_POST['txt_regpat'];
        $url .= '&txt_dir=' . $_POST['txt_dir'];
        $url .= '&txt_tel1=' . $_POST['txt_tel1'];
        $url .= '&txt_tel2=' . $_POST['txt_tel2'];
        $url .= '&txt_email=' . $_POST['txt_email'];
        $url .= '&limit=' . $limit ;
        $url .= '&page=' . $page;

        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>
</form>
</div> 
</body>
</html>