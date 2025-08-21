<div class="container mt-1">
  <div class="text-end lh-sm">
  <?php echo "Usuario: <b>".$_SESSION['usuario_nombre']."</b>"; ?><br>
  <a href="logout.php">Cerrar Sesión</a>
  </div>
</div>
<div class="container" style="margin-top:15px;">
    <ul class="nav nav-tabs">
      <li class="nav-item">
        <a class="nav-link <?php echo ($activeTab == 'registro') ? 'active' : ''; ?>" 
                           <?php echo ($activeTab == 'registro') ? 'aria-current="page"' : ''; ?> href="index.php">Registrar Asociados</a>
      </li>  
      <li class="nav-item">
        <a class="nav-link <?php echo ($activeTab == 'asociados') ? 'active' : ''; ?>" 
                           <?php echo ($activeTab == 'asociados') ? 'aria-current="page"' : ''; ?> href="asociados.php">Asociados</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php echo ($activeTab == 'certificaciones') ? 'active' : ''; ?>" 
                           <?php echo ($activeTab == 'certificaciones') ? 'aria-current="page"' : ''; ?> href="certificaciones.php">Certificaciones</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php echo ($activeTab == 'aspirantes286') ? 'active' : ''; ?>" 
                           <?php echo ($activeTab == 'aspirantes286') ? 'aria-current="page"' : ''; ?> href="aspirantes286.php">Aspirantes 286</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?php echo ($activeTab == 'admin') ? 'active' : ''; ?>"
                           <?php echo ($activeTab == 'admin') ? 'aria-current="page"' : ''; ?> href="admin.php">Administradores</a>
      </li>
    </ul>
</div>
<br><?php // echo $_SESSION['usuario_nombre']; ?>

