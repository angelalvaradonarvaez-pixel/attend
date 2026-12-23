<?php
require_once './definitions.php';
require_once './menu_functions.php';

if (isset($_REQUEST['mensaje'])) {
    $message = $_REQUEST['mensaje'];
} else {
    $message = '';
}
// Database Configuration (Update with your PostgreSQL credentials)
$host = 'localhost';
$port = '5432';
$dbname = 'Ejemplos';
$user = 'postgres';
$password = 'harryh';

$conn_string = "host=$host port=$port dbname=$dbname user=$user password=$password";
$dbconn = @pg_connect($conn_string);

// Pagination & Limit configuration
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
if ($limit <= 0) {
    $limit = 5;
}  // Default fallback

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page <= 0) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$total_rows = 0;
$total_pages = 1;
$records = [];
$db_error = '';

if ($dbconn) {
    // 1. Get total record count for pagination math
    $count_result = @pg_query($dbconn, 'SELECT COUNT(*) FROM public."patrones"');
    if ($count_result) {
        $total_rows = (int) pg_fetch_result($count_result, 0, 0);
        $total_pages = max(1, ceil($total_rows / $limit));
    }

    // Ensure page doesn't exceed total pages
    if ($page > $total_pages) {
        $page = $total_pages;
        $offset = ($page - 1) * $limit;
    }

    // 2. Fetch paginated records (assuming table 'Usuarios' with text fields: idusu & desusu)
    $query = 'SELECT * FROM public."patrones" ORDER BY idpat DESC LIMIT $1 OFFSET $2';
    $result = @pg_query_params($dbconn, $query, array($limit, $offset));

    if ($result) {
        while ($row = pg_fetch_assoc($result)) {
            $records[] = $row;
        }
    } else {
        $db_error = "Failed to query the registry table. Ensure table 'patrones' exists.";
    }
} else {
    $db_error = 'Failed to connect to PostgreSQL database. Please check your connection parameters.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Patrones</title>
    <script type="text/javascript" src="./js/funciones.js"></script>
     <link rel="stylesheet" href="./css/style.css">
     <link rel="stylesheet" href="./css/style2.css">
     <link rel="stylesheet" href="./css/style_captura.css">
    <!-- Import Victorian-style serif font -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=IM+Fell+English&display=swap" rel="stylesheet">
  
</head>
<body>
    <h1>Patrones</h1>
     <?php echo patrones_steampunk_menu($menu_abc,$limit, $page); ?>
     <br>
    <div class="steampunk-body" style="width: 40%;">
        <?php if (!empty($db_error)): ?>
            <div class="error-box">
                <?php echo htmlspecialchars($db_error); ?>
            </div>
        <?php endif; ?>
        <!-- Rows per page selector form -->
        <form method="GET" action="" class="controls-bar">
            <div>
                <label for="limit">Registros por página:</label>
                <select name="limit" id="limit" onchange="this.form.submit()">
                    <option value="3" <?php if ($limit == 3) echo 'selected'; ?>>3</option>
                    <option value="5" <?php if ($limit == 5) echo 'selected'; ?>>5</option>
                    <option value="10" <?php if ($limit == 10) echo 'selected'; ?>>10</option>
                    <option value="20" <?php if ($limit == 20) echo 'selected'; ?>>20</option>
                </select>
            </div>
            <!-- Preserve page context or reset to 1 on limit modification -->
            <input type="hidden" name="page" value="1">
        </form>
        <!-- Data Grid Table -->
        <table class="ledger-table">
            <thead>
                <tr>
                    <th></th> 
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>RFC</th>
                    <th>Reg. Pat.</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($records)): ?>
                    <?php foreach ($records as $row): ?>
                        <tr>  
                             <?php
                             $url = 'borra_patron.php?txt_idpat=' . $row['idpat'] ;
                             $url .= '&txt_razsoc=' .  $row['razsoc'];
                             $url .= '&txt_nombre=' .  $row['nombre'];
                             $url .= '&txt_rfc=' . $row['rfc'];
                             $url .= '&txt_regpat=' . $row['regpat'];
                             $url .= '&txt_dir=' . $row['dir'];
                             $url .= '&txt_tel1=' . $row['tel1'];
                             $url .= '&txt_tel2=' . $row['tel2'];
                             $url .= '&txt_email=' . $row['email'];

                             $url .= '&limit=' . $limit;
                             $url .= '&page=' . $page;
                             ?>
                             <td style="width: 10%;"><input value='-' alt='Borrar' onclick="window.location.href='<?php echo $url; ?>'"  type='button' ></td>                             
                             <?php
                             $url = 'editar_patron.php?txt_idpat=' . $row['idpat'] ;
                             $url .= '&txt_razsoc=' .  $row['razsoc'];
                             $url .= '&txt_nombre=' .  $row['nombre'];
                             $url .= '&txt_rfc=' . $row['rfc'];
                             $url .= '&txt_regpat=' . $row['regpat'];
                             $url .= '&txt_dir=' . $row['dir'];
                             $url .= '&txt_tel1=' . $row['tel1'];
                             $url .= '&txt_tel2=' . $row['tel2'];
                             $url .= '&txt_email=' . $row['email'];
                             $url .= '&limit=' . $limit;
                             $url .= '&page=' . $page;
                             ?>
                            <td style="width: 10%;"><a href="<?php echo $url; ?>"><?php echo htmlspecialchars($row['idpat']); ?></a></td>                    
                        
                            <td style="width: 40%;"><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td style="width: 15%;"><?php echo htmlspecialchars($row['rfc']); ?></td>
                            <td style="width: 15%;"><?php echo htmlspecialchars($row['regpat']); ?></td>
                             <?php
                             $url  = 'detalle_patron.php?txt_idpat=' . $row['idpat'] ;
                             $url .= '&txt_razsoc=' .  $row['razsoc'];
                             $url .= '&txt_nombre=' .  $row['nombre'];
                             $url .= '&txt_rfc=' . $row['rfc'];
                             $url .= '&txt_regpat=' . $row['regpat'];
                             $url .= '&txt_dir=' . $row['dir'];
                             $url .= '&txt_tel1=' . $row['tel1'];
                             $url .= '&txt_tel2=' . $row['tel2'];
                             $url .= '&txt_email=' . $row['email'];
                             $url .= '&limit=' . $limit;
                             $url .= '&page=' . $page;
                             ?>
                             <td style="width: 10%;"><input value='...' alt='Detalle' onclick="window.location.href='<?php echo $url; ?>'"  type='button' ></td>   
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-records">No se encontraron registros.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <!-- Pagination Controls -->
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo ($page - 1); ?>&limit=<?php echo $limit; ?>" class="page-btn">&laquo; Previo</a>
                <?php endif; ?>

                <span class="page-info">Página <?php echo $page; ?> de <?php echo $total_pages; ?></span>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo ($page + 1); ?>&limit=<?php echo $limit; ?>" class="page-btn">Siguiente &raquo;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
      <?php if (!empty($message)): ?>
            <div class="ledger-response">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
</body>
</html>