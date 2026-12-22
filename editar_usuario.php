<?php
require_once './funciones_generales.php';
// Initialize variables for feedback message
$txt_usuario = '';
$txt_nombre = '';
$txt_contra = '';
$lst_tipo = '';

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_usuario = htmlspecialchars(trim($_POST['txt_usuario'] ?? ''));
    $txt_nombre = htmlspecialchars(trim($_POST['txt_nombre'] ?? '')); 
    $txt_contra = htmlspecialchars(trim($_POST['txt_contra'] ?? ''));
    $lst_tipo = htmlspecialchars(trim($_POST['lst_tipo'] ?? ''));

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'cancelar') {
            $url = 'usuarios.php';
            $url .= '?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            $error_seccion1 = '';
            $error_usuario= '';
            $error_nombre = '';
            $error_contra = '';
            $error_lst_tipo = '';

        //    $error_usuario=  valida_campo($txt_usuario, 'alfanumerico', 'Usuario', 'El');
        //   $error_seccion1 .= $error_usuario;

            $error_nombre = valida_campo($txt_nombre, 'texto', 'Nombre', 'El');
            $error_seccion1 .= $error_nombre;

            $error_contra = valida_campo($txt_contra, 'alfanumerico', 'Contraseña', 'La');
            $error_seccion1 .= $error_contra;

            $error_lst_tipo = valida_campo($lst_tipo, 'alfanumerico', 'Tipo', 'El');
            $error_seccion1 .= $error_lst_tipo;

            if (empty($error_seccion1)) {
                $step = 2;  // Ir a grabar registro
            } else {
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_contra = trim($_REQUEST['txt_contra'] ?? '');
    $lst_tipo = $_REQUEST['lst_tipo'] ?? '';
  
    $step = (int) ($_REQUEST['step'] ?? 1);

    $error_usuario=  htmlspecialchars($_REQUEST['error_usuario'] ?? '');
    $error_nombre = htmlspecialchars($_REQUEST['error_nombre'] ?? '');
    $error_contra = htmlspecialchars($_REQUEST['error_contra'] ?? '');
    $error_lst_tipo = htmlspecialchars($_REQUEST['error_lst_tipo'] ?? '');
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">  
</head>

  <body>
    <h1>Editar usuario</h1>
  <?php
switch ($step) {
    case 1:
?>   
<form name='fusuario' method="POST" action=''>
    <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
    <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">
    
<div class="steampunk-body" style="width: 40vw;">  
     <table>
         <tbody>
             <tr>
                <td>        
                    <div class="form-group">                
                         <?php if (empty($error_usuario)) { ?>
                                   <label for="txt_usuario">*Usuario</label>
                          <?php } else { ?>
                                   <label for="txt_usuario" class="red-text"><?php echo $error_usuario; ?></label>
                          <?php } ?>
                         <input type="text" id="txt_usuario" name="txt_usuario" maxlength="15" autocomplete="off" style="width: 20%;" readonly value="<?php echo $txt_usuario; ?>" >
                    </div>

                    <div class="form-group">
                         <?php if (empty($error_nombre)) { ?>
                                   <label for="txt_nombre" >*Nombre</label>
                          <?php } else { ?>
                                   <label for="txt_nombre" class="red-text"><?php echo $error_nombre; ?></label>
                          <?php } ?>
                          <!-- Standard text field -->
                          <input type="text" id="txt_nombre" name="txt_nombre" maxlength="80" autocomplete="off" style="width: 80%;" value="<?php echo $txt_nombre; ?>" >
                    </div>

                     <div class="form-group">
                          <?php if (empty($error_contra)) { ?>
                                   <label for="txt_contra">*Contraseña</label>
                         <?php } else { ?>
                                   <label for="txt_contra" class="red-text"><?php echo $error_contra; ?></label>
                          <?php } ?>
                          <div class="password-wrapper">
                               <input  type="password" id="txt_contra" name="txt_contra"   maxlength="20" autocomplete="off" value="<?php echo $txt_contra; ?>" >
                               <button  type="button" class="toggle-btn" id="togglePassword" aria-label="Show password" aria-pressed="false">
                               <!-- Replace src with your own eye-closed / eye-open image paths -->
                               <img id="toggleIcon" src="./images/eye-on.png" alt="Show password">
                               </button>
                          </div>
                     </div> <!-- Close form-group -->


                    <div class="form-group">
                         <?php if (empty($error_lst_tipo)) { ?>
                                   <label for="lst_tipo">*Tipo de usuario:</label>
                          <?php } else { ?>
                                   <label for="lst_tipo" class="red-text"><?php echo $error_lst_tipo; ?></label>
                          <?php } ?>
                         <select id="lst_tipo" name="lst_tipo" style="width: 25%;">
                             <option value="" disabled <?php echo ($lst_tipo == '') ? 'selected' : ''; ?>>-- Seleccione una opción --</option>
                             <option value="administrador" <?php echo ($lst_tipo == 'administrador') ? 'selected' : ''; ?>>Administrador</option>
                            <option value="capturista" <?php echo ($lst_tipo == 'capturista') ? 'selected' : ''; ?>>Capturista</option>                    
                         </select>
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
        $url = 'graba_edicion_usuario.php?';
        $url .= 'txt_usuario=' . $_POST['txt_usuario'];
        $url .= '&txt_nombre=' . $_POST['txt_nombre'];    
        $url .= '&txt_contra=' . $_POST['txt_contra'];
        $url .= '&lst_tipo=' . $_POST['lst_tipo'];
        $url .= '&limit=' . $limit . '&page=' . $page;
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>

 <script>
    const passwordInput = document.getElementById('txt_contra');
    const toggleBtn = document.getElementById('togglePassword');
    const toggleIcon = document.getElementById('toggleIcon');

    const EYE_CLOSED_SRC = './images/eye-on.png';
    const EYE_OPEN_SRC = './images/eye-off.png';

    toggleBtn.addEventListener('click', () => {
      const isHidden = passwordInput.type === 'password';

      passwordInput.type = isHidden ? 'text' : 'password';
      toggleIcon.src = isHidden ? EYE_OPEN_SRC : EYE_CLOSED_SRC;
      toggleIcon.alt = isHidden ? 'Hide password' : 'Show password';
      toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
      toggleBtn.setAttribute('aria-pressed', String(isHidden));
    });
  </script>
</body>
</html>