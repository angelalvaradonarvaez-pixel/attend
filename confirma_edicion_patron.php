<?php
$text_idpat = '';
$text_razsoc = '';
$text_nombre = '';
$text_rfc = '';
$text_regpat = '';
$text_dir = '';
$text_tel1 = '';
$text_tel2 = '';
$text_email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
            $text_idpat = trim($_REQUEST['text_idpat'] ?? '');
            $url = 'editar_patron.php?text_idpat=' . $text_idpat;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'patrones') {
            $url = 'patrones.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $text_idpat = trim($_REQUEST['text_idpat'] ?? '');
    $text_razsoc = trim($_REQUEST['text_razsoc'] ?? '');
    $text_nombre = trim($_REQUEST['text_nombre'] ?? '');
    $text_rfc = trim($_REQUEST['text_rfc'] ?? '');
    $text_regpat = trim($_REQUEST['text_regpat'] ?? '');
    $text_dir = trim($_REQUEST['text_dir'] ?? '');
    $text_tel1 = trim($_REQUEST['text_tel1'] ?? '');
    $text_tel2 = trim($_REQUEST['text_tel2'] ?? '');
    $text_email = trim($_REQUEST['text_email'] ?? '');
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
<h1>Patrón editado</h1>
<div class="form-container">    
    <form name='fpatrones' method="POST" action=''>     
        <div class="steampunk-ledger"> 
           <input type="hidden" name="text_idpat" value="<?php echo htmlspecialchars($text_idpat); ?>">

           <span class="label-primary">ID:</span>
           <span class="label-accent"><?php echo $text_idpat; ?></span>
           </br>
           <span class="label-primary">Razón social:</span>
           <span class="label-accent"><?php echo $text_razsoc; ?></span>
           </br>
           <span class="label-primary">Nombre:</span>
           <span class="label-accent"><?php echo $text_nombre; ?></span>
           </br>
           <span class="label-primary">RFC:</span>
           <span class="label-accent"><?php echo $text_rfc; ?></span>
           </br>
           <span class="label-primary">Registro patronal:</span>
           <span class="label-accent"><?php echo $text_regpat; ?></span>
           </br>
           <span class="label-primary">Dirección:</span>
           <span class="label-accent"><?php echo $text_dir; ?></span>
           </br>
           <span class="label-primary">Teléfono 1:</span>
           <span class="label-accent"><?php echo $text_tel1; ?></span>
           </br>
           <span class="label-primary">Teléfono 2:</span>
           <span class="label-accent"><?php echo $text_tel2; ?></span>
           </br>
           <span class="label-primary">Email:</span>
           <span class="label-accent"><?php echo $text_email; ?></span>
           </br>
            <div style="display: flex; gap: 10px;">
                 <button type="submit" name="action" value="editar" class="steampunk-btn" >Editar</button>                    
                 <button type="submit" name="action" value="patrones" class="steampunk-btn" >Patrones</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        </div> <!-- Close steampunk-ledger -->
    </form>
</div> <!-- Close container -->
</body>
</html>