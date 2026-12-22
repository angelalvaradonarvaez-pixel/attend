<?php

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
            $url = 'editar_usuario.php?txt_usuario='.trim($_REQUEST['txt_usuario']);
            $url .= '&txt_nombre=' . $_REQUEST['txt_nombre'] ;
            $url .= '&txt_contra=' . $_REQUEST['txt_contra'];
            $url .= '&lst_tipo=' . $_REQUEST['lst_tipo'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'usuarios') {
            $url = 'usuarios.php?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $usuario = htmlspecialchars($_REQUEST['txt_usuario']);
    $nombre = htmlspecialchars($_REQUEST['txt_nombre']);
    $contra = htmlspecialchars($_REQUEST['txt_contra']);
    $lst_tipo = htmlspecialchars($_REQUEST['lst_tipo'] ?? '');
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
<h1>Usuario editado</h1>
<div class="form-container">    
    <form name='fpatrones' method="POST" action=''>   
          <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
          <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">          

          <input type="hidden" name="txt_usuario" value="<?php echo htmlspecialchars($usuario); ?>">
          <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($nombre); ?>">
          <input type="hidden" name="txt_contra" value="<?php echo htmlspecialchars($contra); ?>">
          <input type="hidden" name="lst_tipo" value="<?php echo htmlspecialchars($lst_tipo); ?>">

        <div class="steampunk-body" style="width: 40vw;">           
           <span class="label-primary">Usuario:</span>
           <span class="label-accent"><?php echo $usuario; ?></span>
           </br>
           <span class="label-primary">Nombre:</span>
           <span class="label-accent"><?php echo $nombre; ?></span>
           </br>
           <span class="label-primary">Contraseña:</span>
           <span class="label-accent"><?php echo $contra; ?></span>
           </br>
           <span class="label-primary">Tipo:</span>
           <span class="label-accent"><?php echo $lst_tipo; ?></span>
           </br>
        </div> <!-- Close steampunk-body -->
        </br>
            <div class="steampunk-footer">  
                 <button type="submit" name="action" value="editar" class="steampunk-btn" >Editar</button>                    
                 <button type="submit" name="action" value="usuarios" class="steampunk-btn" >Usuarios</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
    </form>
</div> <!-- Close container -->
</body>
</html>