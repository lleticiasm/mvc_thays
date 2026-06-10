<?php
define("BASE_URL", "http://localhost/trabalho_thays_v1"); ?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <title>Simple Framework</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css"/>
  </head>
  <body>
    <div class="app-container">
      <!-- Sidebar -->
      <aside class="sidebar">
        <div class="sidebar-header">
          <h2>Painel</h2>
        </div>
        <nav class="sidebar-nav">
          <a href="<?= BASE_URL ?>/">Início</a>
          <a href="<?= BASE_URL ?>/product">Produtos</a>
          <a href="<?= BASE_URL ?>/category">Categorias</a>
          <a href="<?= BASE_URL ?>/client">Clientes</a>
        </nav>
      </aside>

      <!-- Main Content -->
      <div class="main-content">
        <?php
        require "api/autoload.php";

        use api\core\App;
        use api\core\Controller;

        $app = new App();
        ?>
      </div>
    </div>
  <script src="/assets/js/jquery.slim.min.js"></script>
  <script src="/assets/js/bootstrap.min.js"></script>
  </body>
</html>
