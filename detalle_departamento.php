<?php

$limit = trim($_REQUEST['limit'] ?? '');
$page = trim($_REQUEST['page'] ?? '');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {  // POST request, process form submission
    if (isset($_POST['action'])) {
        $clicked_button = $_POST['action'];
        if ($clicked_button === 'editar') {
            $url = 'editar_departamento.php?txt_iddep=' . $_POST['txt_iddep'];
            $url .= '&txt_desdep=' . $_POST['txt_desdep'];
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'borrar') {
            $txt_iddep = trim($_POST['txt_iddep'] ?? '');
            $url = 'borra_departamento.php?txt_iddep=' . $txt_iddep;
            $url .= '&txt_desdep=' . trim($_POST['txt_desdep'] ?? '');
            $url .= '&limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'buscar') {
            $url = 'prepara_busqueda_departamento.php?limit=' . $limit;
            $url .= '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'departamentos') {
            $url = 'departamentos.php?limit=' . $limit . '&page=' . $page;
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        } elseif ($clicked_button === 'menu') {
            $url = 'index.php';
            echo "<SCRIPT>window.location='$url';</SCRIPT>";
        }
    }
} else {  // GET request, initialize form fields with request parameters if available
    $txt_iddep = trim($_REQUEST['txt_iddep'] ?? '');
    $txt_desdep = trim($_REQUEST['txt_desdep'] ?? '');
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
<h1>Detalle de departamento</h1>
<div class="form-container">    
    <form name='fdepartamento' method="POST" action=''>   
          <input type="hidden" name="limit" value="<?php echo htmlspecialchars($limit); ?>">
          <input type="hidden" name="page" value="<?php echo htmlspecialchars($page); ?>">          

          <input type="hidden" name="txt_iddep" value="<?php echo htmlspecialchars($txt_iddep); ?>">
          <input type="hidden" name="txt_desdep" value="<?php echo htmlspecialchars($txt_desdep); ?>">
          
        <div class="steampunk-body" style="width: 40vw;">    
           <table>
              <tbody>       
                  <tr>
                      <td>
                      <span class="label-primary">ID:</span>
                      <span class="label-accent"><?php echo $txt_iddep; ?></span>
                      </br>
                      <span class="label-primary">Descripción:</span>
                      <span class="label-accent"><?php echo $txt_desdep; ?></span>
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
                 <button type="submit" name="action" value="departamentos" class="steampunk-btn" >departamentos</button>                   
                 <button type="submit" name="action" value="menu" class="steampunk-btn" >Menu</button>                   
            </div>
        
    </form>
</div> <!-- Close container -->
</body>
</html>