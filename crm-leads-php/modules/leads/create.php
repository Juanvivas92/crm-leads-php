<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin('../../');
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/functions.php';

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
        redirect('create.php', 'El nombre del prospecto es obligatorio.', 'danger');
    }

    $stmt = $pdo->prepare("INSERT INTO leads (full_name, company, email, phone_whatsapp, source, status, estimated_value, next_followup, notes) VALUES (?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$fullName, $company ?: null, $email ?: null, $phone ?: null, $source, $status, $value, $followup, $notes ?: null]);

    redirect('../../index.php', 'Lead creado correctamente.');
}

$pageTitle = 'Nuevo Lead';
$base = '../../';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3 fw-bold">Registrar Nuevo Lead</h4>
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre completo *</label>
              <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Empresa</label>
              <input type="text" name="company" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Correo electrónico</label>
              <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Teléfono / WhatsApp (con código país)</label>
              <input type="text" name="phone_whatsapp" class="form-control" placeholder="584140000000">
            </div>
            <div class="col-md-4">
              <label class="form-label">Origen</label>
              <select name="source" class="form-select">
                <option value="WhatsApp">WhatsApp</option>
                <option value="LinkedIn">LinkedIn</option>
                <option value="Web Form">Web Form</option>
                <option value="Referido">Referido</option>
                <option value="Otro">Otro</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Estado</label>
              <select name="status" class="form-select">
                <?php foreach ($allowedStatuses as $st): ?>
                  <option value="<?= $st ?>"><?= $st ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Valor estimado (USD)</label>
              <input type="number" step="0.01" min="0" name="estimated_value" value="0.00" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Próximo seguimiento</label>
              <input type="date" name="next_followup" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-label">Notas operativas</label>
              <textarea name="notes" rows="3" class="form-control"></textarea>
            </div>
          </div>
          <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">Guardar Lead</button>
            <a href="../../index.php" class="btn btn-outline-secondary">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>