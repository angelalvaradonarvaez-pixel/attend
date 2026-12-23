<?php
function render_steampunk_menu($menu_data)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu_data as $topic_key => $topic): ?>
                <li class="menu-item">
                    <!-- Pass the topic identifier in the URL -->
                    <a href="index.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
                        <?php echo htmlspecialchars($topic['title']); ?>
                    </a>
                    <ul class="submenu">
                        <?php foreach ($topic['subtopics'] as $sub_key => $subtopic): ?>
                            <li class="submenu-item">
                                <!-- Pass both topic and subtopic in the URL -->
                              <!--  <a href="index.php?topic=<?php echo urlencode($topic_key); ?>&subtopic=<?php echo urlencode($sub_key); ?>" class="submenu-link">
                                   -->
                               <a href="index.php?topic=<?php echo htmlspecialchars($topic['title']); ?>&subtopic=<?php echo htmlspecialchars($subtopic); ?>" class="submenu-link">  
                              <?php echo htmlspecialchars($subtopic); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

function sucursales_steampunk_menu($menu, $limit, $page)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu as $topic_key => $topic): ?>
                <li class="menu-item">
   <?php switch ($topic['title']) {
            case 'Menu': ?>
                  <a href="index.php" class="menu-link">
    <?php break; ?>
        <?php case 'Agregar': ?>
                   <?php
                       $url = 'agregar_sucursal.php?limit=' . $limit;
                       $url .= '&page=' . $page;
                   ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Buscar': ?>
                    <?php
                      $url = 'prepara_busqueda_sucursal.php?limit=' . $limit;
                      $url .= '&page=' . $page;
                    ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>   
    <?php } ?>
            <!-- Pass the topic identifier in the URL -->
            <?php echo htmlspecialchars($topic['title']); ?>
                </a>      
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

function departamentos_steampunk_menu($menu, $limit, $page)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu as $topic_key => $topic): ?>
                <li class="menu-item">
   <?php switch ($topic['title']) {
            case 'Menu': ?>
         <a href="index.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Agregar': ?>
                   <?php
                       $url = 'agregar_departamento.php?limit=' . $limit;
                       $url .= '&page=' . $page;
                   ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Buscar': ?>
                    <?php
                      $url = 'prepara_busqueda_departamento.php?limit=' . $limit;
                      $url .= '&page=' . $page;
                    ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
   
    <?php } ?>
                    <!-- Pass the topic identifier in the URL -->
                    <?php echo htmlspecialchars($topic['title']); ?>
                    </a>      
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

function usuarios_steampunk_menu($menu,$limit, $page)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu as $topic_key => $topic): ?>
                <li class="menu-item">
   <?php switch ($topic['title']) {
            case 'Menu': ?>
         <a href="index.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Agregar': ?>
                   <?php
                       $url = 'agregar_usuario.php?limit=' . $limit;
                       $url .= '&page=' . $page;
                   ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Buscar': ?>
                    <?php
                      $url = 'prepara_busqueda_usuario.php?limit=' . $limit;
                      $url .= '&page=' . $page;
                    ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
   
    <?php } ?>
                    <!-- Pass the topic identifier in the URL -->
                    <?php echo htmlspecialchars($topic['title']); ?>
                    </a>      
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

function patrones_steampunk_menu($menu,$limit, $page)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu as $topic_key => $topic): ?>
                <li class="menu-item">
   <?php switch ($topic['title']) {
            case 'Menu': ?>
                  <a href="index.php" class="menu-link">
    <?php break; ?>
        <?php case 'Agregar': ?>
                   <?php
                       $url = 'agregar_patron.php?limit=' . $limit;
                       $url .= '&page=' . $page;
                   ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Buscar': ?>
                    <?php
                      $url = 'prepara_busqueda_patron.php?limit=' . $limit;
                      $url .= '&page=' . $page;
                    ?>
                      <a href="<?php echo $url; ?>" class="menu-link">
    <?php break; ?>   
    <?php } ?>
            <!-- Pass the topic identifier in the URL -->
            <?php echo htmlspecialchars($topic['title']); ?>
                </a>      
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

function empleados_steampunk_menu($menu)
{
    ob_start();
    ?>
    <nav>
        <ul class="steampunk-menu">
            <?php foreach ($menu as $topic_key => $topic): ?>
                <li class="menu-item">
   <?php switch ($topic['title']) {
            case 'Menu': ?>
         <a href="index.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Agregar': ?>
         <a href="agregar_empleado.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
    <?php break; ?>
        <?php case 'Buscar': ?>
         <a href="prepara_busqueda_empleado.php?topic=<?php echo htmlspecialchars($topic['title']); ?>" class="menu-link">
    <?php break; ?>   
    <?php } ?>
                    <!-- Pass the topic identifier in the URL -->
                        <?php echo htmlspecialchars($topic['title']); ?>
                    </a>
      
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <?php
    return ob_get_clean();
}

?>
 