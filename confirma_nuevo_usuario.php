<?php
$txt_usuario = '';
$txt_nombre = '';

$lst_tipo = '';

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');  

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'agregar') {
            $url = 'agregar_usuario.php?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'usuarios') {
            $url = 'usuarios.php?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
   
    $lst_tipo = trim($_REQUEST['lst_tipo'] ?? '');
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
<h1>Usuario agregado</h1>
<div class="form-container">    
    <form name='fusuario' method="POST" action=''>     
        <div class="steampunk-body" style="width: 40vw;"> 
                  <table>
              <tbody>
                 <tr>
                   <td>   
                      <span class="label-primary">Usuario:</span>
                      <span class="label-accent"><?php echo $txt_usuario; ?></span>
                       </br>
                      <span class="label-primary">Nombre:</span>
                      <span class="label-accent"><?php echo $txt_nombre ?></span>   
                       </br>
                      <span class="label-primary">Tipo:</span>
                      <span class="label-accent"><?php echo $lst_tipo ?></span>
                 </td>
               </tr>
              </tbody>
           </table>
        </div> <!-- Close steampunk-body -->
           </br>
        <div class="steampunk-footer">    
            <div style="display: flex; gap: 10px;">
                 <button type="submit" name="action" value="agregar" class="steampunk-btn" >Agregar</button>                   
                 <button type="submit" name="action" value="usuarios" class="steampunk-btn" >Usuarios</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        </div> <!-- Close steampunk-footer -->  
    </form>
</div> <!-- Close container -->
</body>
</html>