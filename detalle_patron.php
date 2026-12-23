<?php

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
            $url = 'editar_patron.php?txt_idpat=' . $_POST['txt_idpat'];
            $url .= '&txt_razsoc=' . $_POST['txt_razsoc'];
            $url .= '&txt_nombre=' . $_POST['txt_nombre'];
            $url .= '&txt_rfc=' . $_POST['txt_rfc'];
            $url .= '&txt_regpat=' . $_POST['txt_regpat'];
            $url .= '&txt_dir=' . $_POST['txt_dir'];
            $url .= '&txt_tel1=' . $_POST['txt_tel1'];
            $url .= '&txt_tel2=' . $_POST['txt_tel2'];
            $url .= '&txt_email=' . $_POST['txt_email'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'borrar') {
            $url = 'borra_patron.php?txt_idpat=' . $_POST['txt_idpat'];
            $url .= '&txt_razsoc=' . $_POST['txt_razsoc'];
            $url .= '&txt_nombre=' . $_POST['txt_nombre'];
            $url .= '&txt_rfc=' . $_POST['txt_rfc'];
            $url .= '&txt_regpat=' . $_POST['txt_regpat'];
            $url .= '&txt_dir=' . $_POST['txt_dir'];
            $url .= '&txt_tel1=' . $_POST['txt_tel1'];
            $url .= '&txt_tel2=' . $_POST['txt_tel2'];
            $url .= '&txt_email=' . $_POST['txt_email'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'buscar') {
            $url = 'prepara_busqueda_patron.php?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'patrones') {
            $url = 'patrones.php?limit=' . $limit . '&page=' . $page;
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
<h1>Detalle patrón</h1>
<div class="form-container">    
    <form name='fusuario' method="POST" action=''>   
          <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
          <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">         

          <input type="hidden" name="txt_idpat" value="<?php echo htmlspecialchars($txt_idpat); ?>">
          <input type="hidden" name="txt_razsoc" value="<?php echo htmlspecialchars($txt_razsoc); ?>">
          <input type="hidden" name="txt_nombre" value="<?php echo htmlspecialchars($txt_nombre); ?>">
          <input type="hidden" name="txt_rfc" value="<?php echo htmlspecialchars($txt_rfc); ?>">
          <input type="hidden" name="txt_regpat" value="<?php echo htmlspecialchars($txt_regpat); ?>">
          <input type="hidden" name="txt_dir" value="<?php echo htmlspecialchars($txt_dir); ?>">
          <input type="hidden" name="txt_tel1" value="<?php echo htmlspecialchars($txt_tel1); ?>">
          <input type="hidden" name="txt_tel2" value="<?php echo htmlspecialchars($txt_tel2); ?>">
          <input type="hidden" name="txt_email" value="<?php echo htmlspecialchars($txt_email); ?>">

          

        <div class="steampunk-body" style="width: 40vw;">    
           <table>
              <tbody>       
                  <tr>
                     <td>
                      <span class="label-primary">ID:</span>
                      <span class="label-accent"><?php echo $txt_idpat; ?></span>
                      </br>                  
                      <span class="label-primary">Razón Social:</span>
                      <span class="label-accent"><?php echo $txt_razsoc; ?></span>
                      </br>
                      <span class="label-primary">Nombre:</span>
                      <span class="label-accent"><?php echo $txt_nombre; ?></span>
                      </br>                    
                      <span class="label-primary">RFC:</span>
                      <span class="label-accent"><?php echo $txt_rfc; ?></span>
                      </br>
                      <span class="label-primary">Reg. Pat.:</span>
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
                 <button type="submit" name="action" value="patrones" class="steampunk-btn" >Patrones</button>          
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        
    </form>
</div> <!-- Close container -->
</body>
</html>