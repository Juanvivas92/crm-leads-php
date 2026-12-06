<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin('../../');
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$lead = $stmt->fetch();

if (!$lead) {
    redirect('../../index.php', 'Lead no encontrado.', 'warning');
}

$allowedStatuses = ['Nuevo', 'Contactado', 'En seguimiento', 'Cerrado', 'Perdido'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $company  = trim($_POST['company'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone_whatsapp'] ?? '');
    $source   = trim($_POST['source'] ?? 'WhatsApp');
    $status   = in_array($_POST['status'] ?? '', $allowedStatuses, true) ? $_POST['status'] : 'Nuevo';
    $value    = is_numeric($_POST['estimated_value'] ?? 0) ? (float)$_POST['estimated_value'] : 0.0;
    $followup = !empty($_POST['next_followup']) ? $_POST['next_followup'] : null;
    $notes    = trim($_POST['notes'] ?? '');

    if ($fullName === '') {
        redirect("edit.php?id={$id}", 'El nombre del prospecto es obligatorio.', 'danger');
    }

    $upd = $pdo->prepare("UPDATE leads SET full_name=?, company=?, email=?, phone_whatsapp=?, source=?, status=?, estimated_value=?, next_followup=?, notes=? WHERE id=?");
    $upd->execute([$fullName, $company ?: null, $email ?: null, $phone ?: null, $source, $status, $value, $followup, $notes ?: null, $id]);

    redirect('../../index.php', 'Lead actualizado correctamente.');
}

$pageTitle = 'Editar Lead';
$base = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3 fw-bold">Editar Lead #<?= (int)$lead['id'] ?></h4>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre completo *</label>
              <input type="text" name="full_name" value="<?= e($lead['full_name']) ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Empresa</label>
              <input type="text" name="company" value="<?= e($lead['company']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Correo electrónico</label>
              <input type="email" name="email" value="<?= e($lead['email']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono / WhatsApp</label>
              <input type="text" name="phone_whatsapp" value="<?= e($lead['phone_whatsapp']) ?>" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Origen</label>
              <select name="source" class="form-select">
                <?php foreach (['WhatsApp','LinkedIn','Web Form','Referido','Otro'] as $src): ?>
                  <option value="<?= $src ?>" <?= $lead['source'] === $src ? 'selected' : '' ?>><?= $src ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <select name="status" class="form-select">
                <?php foreach ($allowedStatuses as $st): ?>
                  <option value="<?= $st ?>" <?= $lead['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Valor estimado (USD)</label>
              <input type="number" step="0.01" min="0" name="estimated_value" value="<?= e((string)$lead['estimated_value']) ?>" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Próximo seguimiento</label>
              <input type="date" name="next_followup" value="<?= e($lead['next_followup']) ?>" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label">Notas operativas</label>
              <textarea name="notes" rows="3" class="form-control"><?= e($lead['notes']) ?></textarea>
            </div>
          </div>
          <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="../../index.php" class="btn btn-outline-secondary">Volver</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>