<?php

$txt_idpat = '';
$txt_razsoc = '';
$txt_nombre = '';
$txt_rfc = '';
$txt_regpat = '';
$txt_dir = '';
$txt_tel1 = '';
$txt_tel2 = '';
$txt_email = '';

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');  


if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'agregar') {
            $url = 'agregar_patron.php';
            $url .= '?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'patrones') {
            $url = 'patrones.php';
            $url .= '?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_idpat = trim($_REQUEST['txt_idpat'] ?? '');
    $txt_razsoc = trim($_REQUEST['txt_razsoc'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_rfc = trim($_REQUEST['txt_rfc'] ?? '');
    $txt_regpat = trim($_REQUEST['txt_regpat'] ?? '');
    $txt_dir = trim($_REQUEST['txt_dir'] ?? '');
    $txt_tel1 = trim($_REQUEST['txt_tel1'] ?? '');
    $txt_tel2 = trim($_REQUEST['txt_tel2'] ?? '');
    $txt_email = trim($_REQUEST['txt_email'] ?? '');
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
<h1>Patrón agregado</h1>
<div class="form-container">    
    <form name='fpatrones' method="POST" action=''>     
        <div class="steampunk-ledger"> 
           <span class="label-primary">ID:</span>
           <span class="label-accent"><?php echo $txt_idpat; ?></span>
           </br>
           <span class="label-primary">Razón social:</span>
           <span class="label-accent"><?php echo $txt_razsoc; ?></span>
           </br>
           <span class="label-primary">Nombre:</span>
           <span class="label-accent"><?php echo $txt_nombre; ?></span>
           </br>
           <span class="label-primary">RFC:</span>
           <span class="label-accent"><?php echo $txt_rfc; ?></span>
           </br>
           <span class="label-primary">Registro patronal:</span>
           <span class="label-accent"><?php echo $txt_regpat; ?></span>
           </br>
           <span class="label-primary">Dirección:</span>
           <span class="label-accent"><?php echo $txt_dir; ?></span>
           </br>
           <span class="label-primary">Teléfono 1:</span>
           <span class="label-accent"><?php echo $txt_tel1; ?></span>
           </br>
           <span class="label-primary">Teléfono 2:</span>
           <span class="label-accent"><?php echo $txt_tel2; ?></span>
           </br>
           <span class="label-primary">Email:</span>
           <span class="label-accent"><?php echo $txt_email; ?></span>
           </br>
            <div style="display: flex; gap: 10px;">
                 <button type="submit" name="action" value="agregar" class="steampunk-btn" >Agregar</button>                   
                 <button type="submit" name="action" value="patrones" class="steampunk-btn" >Patrones</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        </div> <!-- Close steampunk-ledger -->
    </form>
</div> <!-- Close container -->
</body>
</html>