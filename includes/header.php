<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$pageTitle = $pageTitle ?? 'CRM Leads Ops';
$base = $base ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Ops CRM</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">CRM Leads Ops</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= $base ?>modules/leads/create.php" class="btn btn-sm btn-success">+ Nuevo Lead</a>
        <a href="<?= $base ?>modules/leads/export_csv.php" class="btn btn-sm btn-outline-light">Exportar CSV</a>
        <span class="text-light small d-none d-md-inline ms-2"><?= e($_SESSION['user_name'] ?? '') ?></span>
        <a href="<?= $base ?>logout.php" class="btn btn-sm btn-outline-warning">Salir</a>
      </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container pb-5">
<?php renderFlash(); ?>