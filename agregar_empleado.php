<?php
require_once './funciones_generales.php';
// Initialize variables for feedback message

// Personal
$txt_idemp = '';
$txt_nombre = '';
$txt_ape1 = '';
$txt_ape2 = '';
$txt_tel1 = '';
$txt_tel2 = '';
$txt_fecnac = '';
$txt_fecing = '';
$txt_fecbaj = '';
$txt_dir = '';
$txt_email = '';

// Contacto
$txt_nomcon = '';
$txt_tel1con = '';
$txt_tel2con = '';
$txt_parent = '';

// Empleo
$rad_activo = 'no';
$txt_rfc = '';
$txt_imss = '';
$lst_sucursal = '';
$lst_depto = '';
$txt_puesto = '';

$step = 1;

// Just design on advanced stages of the form

$pre_sucursal = '';
$pre_depto = '';
$pre_puesto = '';
$pre_turno = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $txt_idemp = htmlspecialchars(trim($_POST['txt_idemp'] ?? ''));
    $txt_nombre = htmlspecialchars(trim($_POST['txt_nombre'] ?? ''));
    $txt_ape1 = htmlspecialchars(trim($_POST['txt_ape1'] ?? ''));
    $txt_ape2 = htmlspecialchars(trim($_POST['txt_ape2'] ?? ''));
    $txt_fecnac = htmlspecialchars(trim($_POST['txt_fecnac'] ?? ''));
    $txt_fecing = htmlspecialchars(trim($_POST['txt_fecing'] ?? ''));
    $txt_fecbaj = htmlspecialchars(trim($_POST['txt_fecbaj'] ?? ''));
    $txt_tel1 = htmlspecialchars(trim($_POST['txt_tel1'] ?? ''));
    $txt_tel2 = htmlspecialchars(trim($_POST['txt_tel2'] ?? ''));
    $txt_dir = htmlspecialchars(trim($_POST['txt_dir'] ?? ''));
    $txt_email = htmlspecialchars(trim($_POST['txt_email'] ?? ''));

    $txt_nomcon = htmlspecialchars(trim($_POST['txt_nomcon'] ?? ''));
    $txt_tel1con = htmlspecialchars(trim($_POST['txt_tel1con'] ?? ''));
    $txt_tel2con = htmlspecialchars(trim($_POST['txt_tel2con'] ?? ''));
    $txt_parent = htmlspecialchars(trim($_POST['txt_parent'] ?? ''));

    $rad_activo = htmlspecialchars(trim($_POST['rad_activo'] ?? 'no'));
    $txt_rfc = htmlspecialchars(trim($_POST['txt_rfc'] ?? ''));
    $txt_imss = htmlspecialchars(trim($_POST['txt_imss'] ?? ''));
    $lst_sucursal = htmlspecialchars(trim($_POST['lst_sucursal'] ?? ''));
    $lst_depto = htmlspecialchars(trim($_POST['lst_depto'] ?? ''));
    $txt_puesto = htmlspecialchars(trim($_POST['txt_puesto'] ?? ''));

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'personal') {
            $step = 1;
        } elseif ($clicked_button === 'contacto') {
            $step = 2;
        } elseif ($clicked_button === 'empleo') {
            $step = 3;
        } elseif ($clicked_button === 'cancelar') {
            $url = 'empleados.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            // Validate fields           
            $error_seccion1 = '';

            $error_idemp = '';
            $error_nombre = '';
            $error_ape1 = '';

            $error_tel1 = '';
            $error_dir = '';
            $error_email = '';

            $error_idemp = valida_campo($txt_idemp, 'alfanumerico', 'ID', 'El');
            $error_seccion1 .= $error_idemp;

            $error_nombre = valida_campo($txt_nombre, 'texto', 'Nombre del empleado', 'El');
            $error_seccion1 .= $error_nombre;

            $error_ape1 = valida_campo($txt_ape1, 'texto', 'Primer apellido', 'El');
            $error_seccion1 .= $error_ape1;

            $error_fecnac = valida_campo($txt_fecnac, 'fecha', 'Fecha de nacimiento', 'La');
            $error_seccion1 .= $error_fecnac;

            $error_tel1 = valida_campo($txt_tel1, 'texto', 'Teléfono 1', 'El');
            $error_seccion1 .= $error_tel1;

            $error_dir = valida_campo($txt_dir, 'texto', 'Dirección', 'La');
            $error_seccion1 .= $error_dir;

            $error_email = valida_campo($txt_email, 'email', 'Correo electrónico', 'El');
            $error_seccion1 .= $error_email;

            if (empty($error_seccion1)) {
                $error_seccion2 = '';
                $error_nomcon = valida_campo($txt_nomcon, 'texto', 'Nombre del contacto', 'El');
                $error_seccion2 .= $error_nomcon;

                $error_tel1con = valida_campo($txt_tel1con, 'texto', 'Teléfono 1 del contacto', 'El');
                $error_seccion2 .= $error_tel1con;

                $error_parent = valida_campo($txt_parent, 'texto', 'Parentesco', 'El');
                $error_seccion2 .= $error_parent;
                if (empty($error_seccion2)) {
                    $error_seccion3 = '';

                    $error_fecing = valida_campo($txt_fecing, 'fecha', 'Fecha de ingreso', 'La');
                    $error_seccion3 .= $error_fecing;

                    $error_fecbaj = valida_campo($txt_fecbaj, 'fecha', 'Fecha de baja', 'La');
                    $error_seccion3 .= $error_fecbaj;

                    $error_rfc = valida_campo($txt_rfc, 'alfanumerico', 'RFC', 'El');
                    $error_seccion3 .= $error_rfc;
                    $error_imss = valida_campo($txt_imss, 'alfanumerico', 'IMSS', 'El');
                    $error_seccion3 .= $error_imss;

                    if (empty($error_seccion3)) {
                        $step = 4;  // Ir a grabar registro
                    } else {                       
                        $step = 3;
                    }
                } else {
                    $step = 2;
                }
            } else {
                $step = 1;
            }
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_idemp = strtoupper(trim($_REQUEST['txt_idemp'] ?? ''));
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_ape1 = trim($_REQUEST['txt_ape1'] ?? '');
    $txt_ape2 = trim($_REQUEST['txt_ape2'] ?? '');
    $txt_fecnac = trim($_REQUEST['txt_fecnac'] ?? '');
    $txt_tel1 = trim($_REQUEST['txt_tel1'] ?? '');
    $txt_tel2 = trim($_REQUEST['txt_tel2'] ?? '');
    $txt_dir = trim($_REQUEST['txt_dir'] ?? '');
    $txt_email = trim($_REQUEST['txt_email'] ?? '');

    $txt_nomcon = trim($_REQUEST['txt_nomcon'] ?? '');
    $txt_tel1con = trim($_REQUEST['txt_tel1con'] ?? '');
    $txt_tel2con = trim($_REQUEST['txt_tel2con'] ?? '');
    $txt_parent = trim($_REQUEST['txt_parent'] ?? '');

    $rad_activo = trim($_REQUEST['rad_activo'] ?? 'no');
    $txt_fecing = trim($_REQUEST['txt_fecing'] ?? '');
    $txt_fecbaj = trim($_REQUEST['txt_fecbaj'] ?? '');
    $txt_rfc = trim($_REQUEST['txt_rfc'] ?? '');
    $txt_imss = trim($_REQUEST['txt_imss'] ?? '');
    $lst_sucursal = trim($_REQUEST['lst_sucursal'] ?? '');
    $lst_depto = trim($_REQUEST['lst_depto'] ?? '');
    $txt_puesto = trim($_REQUEST['txt_puesto'] ?? '');

    $step = (int) ($_REQUEST['step'] ?? 1);

    $error_idemp = '';
    $error_nombre = '';
    $error_ape1 = '';
    $error_tel1 = '';
    $error_fecnac = '';
    $error_fecing = '';
    $error_fecbaj = '';

    $error_dir = '';
    $error_email = '';

    $error_rfc = '';
    $error_imss = '';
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
<h1>Agregar empleado</h1>
<div class="form-container">    
 <form name='fempleados' method="POST" action=''>     
       <?php
switch ($step) {
    case 1:
        ?> 
            <input type="hidden" name="step" value="1">

            <input type="hidden" name="txt_nomcon" value="<?php echo htmlspecialchars($txt_nomcon); ?>">
            <input type="hidden" name="txt_tel1con" value="<?php echo htmlspecialchars($txt_tel1con); ?>">
            <input type="hidden" name="txt_tel2con" value="<?php echo htmlspecialchars($txt_tel2con); ?>">
            <input type="hidden" name="txt_parent" value="<?php echo htmlspecialchars($txt_parent); ?>">

            <input type="hidden" name="rad_activo" value="<?php echo htmlspecialchars($rad_activo); ?>">            
            <input type="hidden" name="txt_fecing" value="<?php echo htmlspecialchars($txt_fecing); ?>">
            <input type="hidden" name="txt_rfc" value="<?php echo htmlspecialchars($txt_rfc); ?>">
            <input type="hidden" name="txt_imss" value="<?php echo htmlspecialchars($txt_imss); ?>">
            <input type="hidden" name="lst_sucursal" value="<?php echo htmlspecialchars($lst_sucursal); ?>">
            <input type="hidden" name="lst_depto" value="<?php echo htmlspecialchars($lst_depto); ?>">
            <input type="hidden" name="txt_puesto" value="<?php echo htmlspecialchars($txt_puesto); ?>">


    <div class="steampunk-header">             
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="personal" class="section-btn" >Personal</button> 
                  <button type="submit" name="action" value="contacto" class="steampunk-btn" >Contacto</button> 
                  <button type="submit" name="action" value="empleo" class="steampunk-btn" >Empleo</button> 
            </div>
    </div>        
            </br>           
<div class="steampunk-body">   
<table>
<tbody>
    <tr>
          <td>
            <div class="form-group">                
                 <?php if (empty($error_idemp)) { ?>
                        <label for="txt_idemp">*ID</label>
                  <?php } else { ?>
                        <label for="txt_idemp" class="red-text"><?php echo $error_idemp; ?></label>
                  <?php } ?>
                <input type="text" id="txt_idemp" name="txt_idemp" maxlength="10" autocomplete="off" style="width: 35%;" value="<?php echo $txt_idemp; ?>" >
            </div>
           
            <div class="form-group">
                 <?php if (empty($error_nombre)) { ?>
                        <label for="txt_nombre">*Nombre</label>
                  <?php } else { ?>
                        <label for="txt_nombre" class="red-text"><?php echo $error_nombre; ?></label>
                  <?php } ?>
                <input type="text" id="txt_nombre" name="txt_nombre" maxlength="80" autocomplete="off" style="width: 90%; " value="<?php echo $txt_nombre; ?>" >
            </div>

            <div class="form-group">
                 <?php if (empty($error_ape1)) { ?>
                        <label for="txt_ape1">*1er Apellido</label>
                  <?php } else { ?>
                        <label for="txt_ape1" class="red-text"><?php echo $error_ape1; ?></label>
                  <?php } ?>
                <input type="text" id="txt_ape1" name="txt_ape1" maxlength="15" autocomplete="off" style="width: 35%;"value="<?php echo $txt_ape1; ?>" >
            </div>

            <div class="form-group">
                <label for="txt_ape2">2do Apellido</label>
                <input type="text" id="txt_ape2" name="txt_ape2" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $txt_ape2; ?>" >
            </div>

            <div class="form-group">
                  <?php if (empty($error_fecnac)) { ?>
                        <label for="txt_fecnac">*Fecha de nacimiento</label>
                  <?php } else { ?>
                        <label for="txt_fecnac" class="red-text"><?php echo $error_fecnac; ?></label>
                  <?php } ?>
                <input type="date" id="txt_fecnac" name="txt_fecnac" autocomplete="off" style="width: 30%;" value="<?php echo $txt_fecnac; ?>" >
            </div>

        </td>
        <td>
            <div class="form-group">
                 <?php if (empty($error_tel1)) { ?>
                        <label for="txt_tel1">*Teléfono 1</label>
                  <?php } else { ?>
                        <label for="txt_tel1" class="red-text"><?php echo $error_tel1; ?></label>
                  <?php } ?>
                 <input type="text" id="txt_tel1" name="txt_tel1" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $txt_tel1; ?>" >
            </div>
            <div class="form-group">
                <label for="txt_tel2">Teléfono 2</label>
                <input type="text" id="txt_tel2" name="txt_tel2" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $txt_tel2; ?>" >
            </div> 
            <div class="form-group">
                 <?php if (empty($error_dir)) { ?>
                        <label for="txt_dir">*Dirección</label>
                  <?php } else { ?>
                        <label for="txt_dir" class="red-text"><?php echo $error_dir; ?></label>
                  <?php } ?>
                 <input type="text" id="txt_dir" name="txt_dir" maxlength="100" autocomplete="off" style="width: 90%;" value="<?php echo $txt_dir; ?>" >
            </div> 
            <div class="form-group">
                  <?php if (empty($error_email)) { ?>
                        <label for="txt_email">*Correo electrónico</label>
                  <?php } else { ?>
                        <label for="txt_email" class="red-text"><?php echo $error_email; ?></label>
                  <?php } ?>
                  <input type="text" id="txt_email" name="txt_email" maxlength="80" autocomplete="off" style="text-transform: lowercase; width: 90%;" value="<?php echo $txt_email; ?>" >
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

            <input type="hidden" name="txt_idemp" value="<?php echo htmlspecialchars($txt_idemp); ?>">
            <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
            <input type="hidden" name="txt_ape1" value="<?php echo htmlspecialchars($txt_ape1); ?>">
            <input type="hidden" name="txt_ape2" value="<?php echo htmlspecialchars($txt_ape2); ?>">
            <input type="hidden" name="txt_tel1" value="<?php echo htmlspecialchars($txt_tel1); ?>">
            <input type="hidden" name="txt_tel2" value="<?php echo htmlspecialchars($txt_tel2); ?>">
            <input type="hidden" name="txt_fecnac" value="<?php echo htmlspecialchars($txt_fecnac); ?>">
            <input type="hidden" name="txt_dir" value="<?php echo htmlspecialchars($txt_dir); ?>">
            <input type="hidden" name="txt_email" value="<?php echo htmlspecialchars($txt_email); ?>">

            <input type="hidden" name="rad_activo" value="<?php echo htmlspecialchars($rad_activo); ?>">
            <input type="hidden" name="txt_fecing" value="<?php echo htmlspecialchars($txt_fecing); ?>">
            <input type="hidden" name="txt_fecbaj" value="<?php echo htmlspecialchars($txt_fecbaj); ?>">
            <input type="hidden" name="txt_rfc" value="<?php echo htmlspecialchars($txt_rfc); ?>">
            <input type="hidden" name="txt_imss" value="<?php echo htmlspecialchars($txt_imss); ?>">
            <input type="hidden" name="lst_sucursal" value="<?php echo htmlspecialchars($lst_sucursal); ?>">
            <input type="hidden" name="lst_depto" value="<?php echo htmlspecialchars($lst_depto); ?>">
            <input type="hidden" name="txt_puesto" value="<?php echo htmlspecialchars($txt_puesto); ?>">            


    <div class="steampunk-header">             
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="personal" class="steampunk-btn" >Personal</button> 
                  <button type="submit" name="action" value="contacto" class="section-btn" >Contacto</button> 
                  <button type="submit" name="action" value="empleo" class="steampunk-btn" >Empleo</button> 
            </div>
    </div>        

        </br>
        <div class="steampunk-body" style="width: 40vw;">

            <div class="form-group">                
                  <?php if (empty($error_nomcon)) { ?>
                        <label for="txt_nomcon">*Nombre del contacto</label>
                  <?php } else { ?>
                        <label for="txt_nomcon" class="red-text"><?php echo $error_nomcon; ?></label>
                  <?php } ?>
                <input type="text" id="txt_nomcon" name="txt_nomcon" maxlength="80" autocomplete="off" style="width: 90%;" value="<?php echo $txt_nomcon; ?>" >
            </div>
            <div class="form-group">
                <?php if (empty($error_tel1con)) { ?>
                        <label for="txt_tel1con">*Teléfono 1</label>
                  <?php } else { ?>
                        <label for="txt_tel1con" class="red-text"><?php echo $error_tel1con; ?></label>
                  <?php } ?>
                
                <input type="text" id="txt_tel1con" name="txt_tel1con" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $txt_tel1con; ?>" >
            </div>
            <div class="form-group">
                <label for="txt_tel2con">Teléfono 2</label>
                <input type="text" id="txt_tel2con" name="txt_tel2con" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $txt_tel2con; ?>" >
            </div> 
            <div class="form-group">
                <?php if (empty($error_parent)) { ?>
                        <label for="txt_parent">*Parentesco</label>
                  <?php } else { ?>
                        <label for="txt_parent" class="red-text"><?php echo $error_parent; ?></label>
                  <?php } ?>
                <input type="text" id="txt_parent" name="txt_parent" maxlength="20" autocomplete="off" style="width: 35%;" value="<?php echo $txt_parent; ?>" >
            </div> 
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
            <input type="hidden" name="step" value="3">

            <input type="hidden" name="txt_idemp" value="<?php echo htmlspecialchars($txt_idemp); ?>">
            <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
            <input type="hidden" name="txt_ape1" value="<?php echo htmlspecialchars($txt_ape1); ?>">
            <input type="hidden" name="txt_ape2" value="<?php echo htmlspecialchars($txt_ape2); ?>">
            <input type="hidden" name="txt_tel1" value="<?php echo htmlspecialchars($txt_tel1); ?>">
            <input type="hidden" name="txt_tel2" value="<?php echo htmlspecialchars($txt_tel2); ?>">
            <input type="hidden" name="txt_fecnac" value="<?php echo htmlspecialchars($txt_fecnac); ?>">
            <input type="hidden" name="txt_dir" value="<?php echo htmlspecialchars($txt_dir); ?>">
            <input type="hidden" name="txt_email" value="<?php echo htmlspecialchars($txt_email); ?>">

            <input type="hidden" name="txt_nomcon" value="<?php echo htmlspecialchars($txt_nomcon); ?>">
            <input type="hidden" name="txt_tel1con" value="<?php echo htmlspecialchars($txt_tel1con); ?>">
            <input type="hidden" name="txt_tel2con" value="<?php echo htmlspecialchars($txt_tel2con); ?>">
            <input type="hidden" name="txt_parent" value="<?php echo htmlspecialchars($txt_parent); ?>">

        <div class="steampunk-header">             
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="personal" class="steampunk-btn" >Personal</button> 
                  <button type="submit" name="action" value="contacto" class="steampunk-btn" >Contacto</button> 
                  <button type="submit" name="action" value="empleo" class="section-btn" >Empleo</button> 
            </div>
        </div>        
            </br>

        <div class="steampunk-body">
<table>
<tbody>
    <tr>
          <td>              
              <div class="choice-row">   
                <span class="choice-label">Activo</span>
                <div class="options">
                    <label>
                          <input type="radio" id="rad_activo" name="rad_activo" value="si" <?php if ($rad_activo == 'si') echo 'checked'; ?>> 
                            Si
                    </label>           
                    <label>
                           <input type="radio" id="rad_activo" name="rad_activo" value="no" <?php if ($rad_activo == 'no') echo 'checked'; ?>> 
                            No
                    </label>
                </div>
            </div> <!-- choice-row -->
            
            <div class="form-group">
                  <?php if (empty($error_fecing)) { ?>
                        <label for="txt_fecing">*Fecha de ingreso</label>
                  <?php } else { ?>
                        <label for="txt_fecing" class="red-text"><?php echo $error_fecing; ?></label>
                  <?php } ?>
                <input type="date" id="txt_fecing" name="txt_fecing" autocomplete="off" style="width: 30%;" value="<?php echo $txt_fecing; ?>" >
            </div>
            
            <div class="form-group">
                  <?php if (empty($error_fecbaj)) { ?>
                        <label for="txt_fecbaj">*Fecha de baja</label>
                  <?php } else { ?>
                        <label for="txt_fecbaj" class="red-text"><?php echo $error_fecbaj; ?></label>
                  <?php } ?>
                <input type="date" id="txt_fecbaj" name="txt_fecbaj" autocomplete="off" style="width: 30%;" value="<?php echo $txt_fecbaj; ?>" >
            </div>

            <div class="form-group">                
                <?php if (empty($error_rfc)) { ?>
                        <label for="txt_rfc">*RFC</label>
                  <?php } else { ?>
                        <label for="txt_rfc" class="red-text"><?php echo $error_rfc; ?></label>
                  <?php } ?>
                <input type="text" id="txt_rfc" name="txt_rfc" maxlength="15" autocomplete="off" style="text-transform: uppercase; width: 35%;" value="<?php echo $txt_rfc; ?>" >
            </div>
            <div class="form-group">                
                <?php if (empty($error_imss)) { ?>
                        <label for="txt_imss">*IMSS</label>
                  <?php } else { ?>
                        <label for="txt_imss" class="red-text"><?php echo $error_imss; ?></label>
                  <?php } ?>
                <input type="text" id="txt_imss" name="txt_imss" maxlength="20" autocomplete="off" style="text-transform: uppercase; width: 35%;" value="<?php echo $txt_imss; ?>" >
            </div>  
        </td>       
         <td>
            <div class="form-group">
                <label for="pre_sucursal">Sucursal </label>
                <input type="text" id="pre_sucursal" name="pre_sucursal" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $pre_sucursal; ?>" >
            </div>
            <div class="form-group">
                <label for="pre_depto">Departamento </label>
                <input type="text" id="pre_depto" name="pre_depto" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $pre_depto; ?>" >
            </div>
            <div class="form-group">
                <label for="pre_puesto">Puesto </label>
                <input type="text" id="pre_puesto" name="pre_puesto" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $pre_puesto; ?>" >
            </div>
            <div class="form-group">
                <label for="pre_turno">Turno </label>
                <input type="text" id="pre_turno" name="pre_turno" maxlength="15" autocomplete="off" style="width: 35%;" value="<?php echo $pre_turno; ?>" >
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
 <?php case 4: ?>               
       <?php
        $url = 'graba_empleado.php?txt_idemp=' . $_POST['txt_idemp'];
        $url .= '&txt_nombre=' . $_POST['txt_nombre'];
        $url .= '&txt_ape1=' . $_POST['txt_ape1'];
        $url .= '&txt_ape2=' . $_POST['txt_ape2'];
        $url .= '&txt_tel1=' . $_POST['txt_tel1'];
        $url .= '&txt_tel2=' . $_POST['txt_tel2'];
        $url .= '&txt_dir=' . $_POST['txt_dir'];
        $url .= '&txt_email=' . $_POST['txt_email'];

        $url .= '&txt_nomcon=' . $_POST['txt_nomcon'];
        $url .= '&txt_tel1con=' . $_POST['txt_tel1con'];
        $url .= '&txt_tel2con=' . $_POST['txt_tel2con'];
        $url .= '&txt_parent=' . $_POST['txt_parent'];

        $url .= '&txt_rfc=' . $_POST['txt_rfc'];
        $url .= '&txt_imss=' . $_POST['txt_imss'];
        $url .= '&lst_sucursal=' . $_POST['lst_sucursal'];
        $url .= '&lst_depto=' . $_POST['lst_depto'];
        $url .= '&txt_puesto=' . $_POST['txt_puesto'];

        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>

</form> <!-- Close form -->
</div> <!-- Close container -->        

</body>
</html>