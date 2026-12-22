<?php

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
            $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
            $url = 'editar_usuario.php?txt_usuario=' . $txt_usuario;
            $url .= '&txt_nombre=' . $_REQUEST['txt_nombre'] ;
            $url .= '&txt_contra=' . $_REQUEST['txt_contra'];
            $url .= '&lst_tipo=' . $_REQUEST['lst_tipo'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;

            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'borrar') {
            $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
            $url = 'borra_usuario.php?txt_usuario=' . $txt_usuario;
            $url .= '&txt_nombre=' . trim($_REQUEST['txt_nombre'] ?? '');
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'buscar') {
            $url = 'prepara_busqueda_usuario.php?limit=' . $limit;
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
    $txt_usuario = trim($_REQUEST['txt_usuario'] ?? '');
    $txt_nombre = trim($_REQUEST['txt_nombre'] ?? '');
    $txt_contra = trim($_REQUEST['txt_contra'] ?? '');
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
<h1>Detalle usuario</h1>
<div class="form-container">    
    <form name='fusuario' method="POST" action=''>   
          <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
          <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">         

          <input type="hidden" name="txt_usuario" value="<?php echo htmlspecialchars($txt_usuario); ?>">
          <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
          <input type="hidden" name="txt_contra" value="<?php echo htmlspecialchars($txt_contra); ?>">
          <input type="hidden" name="lst_tipo" value="<?php echo htmlspecialchars($lst_tipo); ?>">  

          

        <div class="steampunk-body" style="width: 40vw;">    
           <table>
              <tbody>       
                  <tr>
                      <td>
                      <span class="label-primary">Usuario:</span>
                      <span class="label-accent"><?php echo $txt_usuario; ?></span>
                      </br>
                      <span class="label-primary">Nombre:</span>
                      <span class="label-accent"><?php echo $txt_nombre; ?></span>
                      </br>
                    
                      <span class="label-primary">Tipo:</span>
                      <span class="label-accent"><?php echo $lst_tipo; ?></span>
                      </td>
                  </tr>
              </tbody>
          </table>
        </div> <!-- Close steampunk-body -->
            </br>
            <div class="steampunk-footer">
                 <button type="submit" name="action" value="editar" class="steampunk-btn" >Editar</button>    
                 <button type="submit" name="action" value="borrar" class="steampunk-btn" >Borrar</button>   
                 <button type="submit" name="action" value="buscar" class="steampunk-btn" >Buscar</button>                    
                 <button type="submit" name="action" value="usuarios" class="steampunk-btn" >Usuarios</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        
    </form>
</div> <!-- Close container -->
</body>
</html>