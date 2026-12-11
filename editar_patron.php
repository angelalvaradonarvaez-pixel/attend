<?php
require_once './funciones_generales.php';

// Initialize variables for feedback message
$text_idpat = '';
$text_razsoc = '';
$text_nombre = '';
$text_rfc = '';
$text_regpat = '';
$text_dir = '';
$text_tel1 = '';
$text_tel2 = '';
$text_email = '';
$step = 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    // Capture and sanitize inputs
    $text_idpat = htmlspecialchars(trim($_POST['text_idpat'] ?? ''));
    $text_razsoc = htmlspecialchars(trim($_POST['text_razsoc'] ?? ''));
    $text_nombre = htmlspecialchars(trim($_POST['text_nombre'] ?? ''));
    $text_rfc = htmlspecialchars(trim($_POST['text_rfc'] ?? ''));
    $text_regpat = htmlspecialchars(trim($_POST['text_regpat'] ?? ''));
    $text_dir = htmlspecialchars(trim($_POST['text_dir'] ?? ''));
    $text_tel1 = htmlspecialchars(trim($_POST['text_tel1'] ?? ''));
    $text_tel2 = htmlspecialchars(trim($_POST['text_tel2'] ?? ''));
    $text_email = htmlspecialchars(trim($_POST['text_email'] ?? ''));

    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'datos_fiscales') {
            $step = 1;
        } elseif ($clicked_button === 'contacto') {
            $step = 2;
        } elseif ($clicked_button === 'cancelar') {
            $url = 'patrones.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'grabar') {
            // Validate fields
            $message = '';
            $error_seccion1 = '';

            // $error_seccion1 .= valida_campo($text_idpat, 'alfanumerico', 'ID', 'El');
            $error_seccion1 .= valida_campo($text_razsoc, 'texto', 'Razón Social', 'La');
            $error_seccion1 .= valida_campo($text_nombre, 'texto', 'Nombre', 'El');
            $error_seccion1 .= valida_campo($text_rfc, 'alfanumerico', 'RFC', 'El');
            $error_seccion1 .= valida_campo($text_regpat, 'registro_patronal', 'Registro Patronal', 'El');

            if (empty($error_seccion1)) {
                $error_seccion2 = '';
                $error_seccion2 .= valida_campo($text_dir, 'texto', 'Dirección', 'La');
                //   $message .= valida_campo($text_tel1, 'alfanumerico', 'Teléfono 1', 'El');
                //   $message .= valida_campo($text_tel2, 'alfanumerico', 'Teléfono 2', 'El');
                $error_seccion2 .= valida_campo($text_email, 'email', 'Correo electrónico', 'El');
                if (empty($error_seccion2)) {
                    $step = 3;  // Ir a grabar registro
                } else {
                    $message = $error_seccion2;
                    $step = 2;
                }
            } else {
                $message = $error_seccion1;
                $step = 1;
            }
        }
    }
} else {  // SI LA PAGINA SE LLAMA DESDE OTRA PAGINA
    $text_idpat = strtoupper(trim($_GET['text_idpat'] ?? ''));
    // --------------------------------------------------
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
        $stmt = $pdo->prepare('SELECT idpat, razsoc, nombre, rfc, regpat, dir, tel1, tel2, email FROM public."patrones" WHERE idpat= :text_idpat');
        $stmt->execute(['text_idpat' => $text_idpat]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = 'Database connection or query failed: ' . $e->getMessage();
    }

    // -------------------------------------------------------------------------------------------
    if ($row) {
        $text_idpat = strtoupper(trim($row['idpat']));
        $text_razsoc = trim($row['razsoc']);
        $text_nombre = trim($row['nombre']);
        $text_rfc = trim($row['rfc']);
        $text_regpat = trim($row['regpat']);
        $text_dir = trim($row['dir']);
        $text_tel1 = trim($row['tel1']);
        $text_tel2 = trim($row['tel2']);
        $text_email = trim($row['email']);
        $step = 1;
    } else {  // REGISTRO NO EXISTE
        $url = 'patrones.php?mensaje=En el patrón ' .$text_idpat . ' ! hay inconsitencia de datos, llamar al encargado de sistemas. !';;
        $url .= '&color=green';
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
    }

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
       <?php
switch ($step) {
    case 1:
?>  <div class="steampunk-ledger"> 
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="datos_fiscales" class="section-btn" >Datos fiscales</button> 
                  <button type="submit" name="action" value="contacto" class="steampunk-btn" >Contacto</button> 
            </div>
            </div>
               </br>
            <div class="steampunk-ledger">
            <input type="hidden" name="step" value="1">

            <input type="hidden" name="text_dir" value="<?php echo htmlspecialchars($text_dir); ?>">
            <input type="hidden" name="text_tel1" value="<?php echo htmlspecialchars($text_tel1); ?>">
            <input type="hidden" name="text_tel2" value="<?php echo htmlspecialchars($text_tel2); ?>">
            <input type="hidden" name="text_email" value="<?php echo htmlspecialchars($text_email); ?>">

            <div class="form-group">
                <label for="text_idpat">ID</label>
                <input type="text" id="text_idpat" name="text_idpat" maxlength="10" autocomplete="off" readonly value="<?php echo $text_idpat; ?>" >
            </div>
           
            <div class="form-group">
                <label for="text_razsoc">*Razón Social</label>
                <input type="text" id="text_razsoc" name="text_razsoc" maxlength="80" autocomplete="off" value="<?php echo $text_razsoc; ?>" >
            </div>

            <div class="form-group">
                <label for="text_nombre">*Nombre</label>
                <input type="text" id="text_nombre" name="text_nombre" maxlength="80" autocomplete="off" value="<?php echo $text_nombre; ?>" >
            </div>

            <div class="form-group">
                <label for="text_rfc">*RFC</label>
                <input type="text" id="text_rfc" name="text_rfc" maxlength="15" autocomplete="off"  style="text-transform: uppercase;" value="<?php echo $text_rfc; ?>" >
            </div>
            <div class="form-group">
                <label for="text_regpat">*Registro Patronal</label>
                <input type="text" id="text_regpat" name="text_regpat" maxlength="15" autocomplete="off" style="text-transform: uppercase;" value="<?php echo $text_regpat; ?>" >
            </div>

           <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="cancelar" class="steampunk-btn" >Cancelar</button>                   
                  <button type="submit" name="action" value="grabar" class="steampunk-btn" >Grabar</button>                   
            </div>
        </div> <!-- Close steampunk-ledger -->
<!--     Mensaje de validación al pie de la página si existe -->
        <?php if (!empty($message)): ?>
            <div class="ledger-response">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>   
     <?php break; ?>
    <?php case 2: ?>
            <div class="steampunk-ledger">
            <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="datos_fiscales" class="steampunk-btn" >Datos fiscales</button> 
                  <button type="submit" name="action" value="contacto" class="section-btn" >Contacto</button> 
            </div>
            </div>
            </br>
        <div class="steampunk-ledger">
            <input type="hidden" name="step" value="2">
            
            <!-- Pass step 1 fields forward as hidden inputs -->
            <input type="hidden" name="text_idpat" value="<?php echo htmlspecialchars($text_idpat); ?>">
            <input type="hidden" name="text_razsoc" value="<?php echo htmlspecialchars($text_razsoc); ?>">
            <input type="hidden" name="text_nombre" value="<?php echo htmlspecialchars($text_nombre); ?>">
            <input type="hidden" name="text_rfc" value="<?php echo htmlspecialchars($text_rfc); ?>">
            <input type="hidden" name="text_regpat" value="<?php echo htmlspecialchars($text_regpat); ?>">
            

            <div class="form-group">
                <label for="text_dir">*Dirección</label>
                <input type="text" id="text_dir" name="text_dir" maxlength="80" autocomplete="off" value="<?php echo $text_dir; ?>" >
            </div>
            <div class="form-group">
                <label for="text_tel1">Teléfono 1</label>
                <input type="text" id="text_tel1" name="text_tel1" maxlength="15" autocomplete="off" value="<?php echo $text_tel1; ?>" >
            </div>
            <div class="form-group">
                <label for="text_tel2">Teléfono 2</label>
                <input type="text" id="text_tel2" name="text_tel2" maxlength="15" autocomplete="off" value="<?php echo $text_tel2; ?>" >
            </div> 
            <div class="form-group">
                <label for="text_email">*Correo electrónico</label>
                <input type="text" id="text_email" name="text_email" maxlength="80" autocomplete="off" style="text-transform: lowercase;" value="<?php echo $text_email; ?>" >
            </div> 

           <div style="display: flex; gap: 10px;">
                  <button type="submit" name="action" value="cancelar" class="steampunk-btn" >Cancelar</button>                   
                  <button type="submit" name="action" value="grabar" class="steampunk-btn" >Grabar</button>                   
            </div>
        </div> <!-- Close steampunk-ledger -->

<!--     Mensaje de validación al pie de la página si existe -->
        <?php if (!empty($message)): ?>
            <div class="ledger-response">
                <?php echo $message; ?>
            </div>
                <?php endif; ?>  
        <?php break; ?>
 <?php case 3: ?>               
       <?php
        $url = 'graba_edicion_patron.php?text_idpat=' . $_POST['text_idpat'];
        $url .= '&text_razsoc=' . $_POST['text_razsoc'];
        $url .= '&text_nombre=' . $_POST['text_nombre'];
        $url .= '&text_rfc=' . $_POST['text_rfc'];
        $url .= '&text_regpat=' . $_POST['text_regpat'];
        $url .= '&text_dir=' . $_POST['text_dir'];
        $url .= '&text_tel1=' . $_POST['text_tel1'];
        $url .= '&text_tel2=' . $_POST['text_tel2'];
        $url .= '&text_email=' . $_POST['text_email'];
        echo "<SCRIPT>window.location='$url';</SCRIPT>";
?>    
<?php break; ?>
<?php } // End switch ?>


</form>
</div>

</body>
</html>