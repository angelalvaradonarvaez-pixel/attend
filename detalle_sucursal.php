<?php

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
          $url = 'editar_sucursal.php?txt_idsuc=' . $_POST['txt_idsuc'];
            $url .= '&txt_dessuc=' . $_POST['txt_dessuc'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'borrar') {
            $txt_idsuc = trim($_POST['txt_idsuc'] ?? '');
            $url = 'borra_sucursal.php?txt_idsuc=' . $txt_idsuc;
            $url .= '&txt_dessuc=' . trim($_POST['txt_dessuc'] ?? '');
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'buscar') {
            $url = 'prepara_busqueda_sucursal.php?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'sucursales') {
            $url = 'sucursales.php?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_idsuc = trim($_REQUEST['txt_idsuc'] ?? '');
    $txt_dessuc = trim($_REQUEST['txt_dessuc'] ?? '');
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
<h1>Detalle de sucursal</h1>
<div class="form-container">    
    <form name='fsucursal' method="POST" action=''>   
          <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
          <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">          

          <input type="hidden" name="txt_idsuc" value="<?php echo htmlspecialchars($txt_idsuc); ?>">
          <input type="hidden" name="txt_dessuc" value="<?php echo htmlspecialchars($txt_dessuc); ?>">

        <div class="steampunk-body" style="width: 40vw;">    
           <table>
              <tbody>       
                  <tr>
                      <td>
                      <span class="label-primary">ID:</span>
                      <span class="label-accent"><?php echo $txt_idsuc; ?></span>
                      </br>
                      <span class="label-primary">Descripción:</span>
                      <span class="label-accent"><?php echo $txt_dessuc; ?></span>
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
                 <button type="submit" name="action" value="sucursales" class="steampunk-btn" >Sucursales</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        
    </form>
</div> <!-- Close container -->
</body>
</html>