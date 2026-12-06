<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$statusFilter = $_GET['status'] ?? '';
$search = trim($_GET['q'] ?? '');

$allowedStatuses = ['Nuevo', 'Contactado', 'En seguimiento', 'Cerrado', 'Perdido'];
$where = [];
$params = [];

if (in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = "status = ?";
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where[] = "(full_name LIKE ? OR company LIKE ? OR email LIKE ?)";
    $like = "%{$search}%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = "SELECT * FROM leads";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY (next_followup IS NULL), next_followup ASC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$leads = $stmt->fetchAll();

$totalLeads = (int)$pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
$activePipeline = (float)$pdo->query("SELECT COALESCE(SUM(estimated_value), 0) FROM leads WHERE status IN ('Nuevo','Contactado','En seguimiento')")->fetchColumn();
$closedValue = (float)$pdo->query("SELECT COALESCE(SUM(estimated_value), 0) FROM leads WHERE status = 'Cerrado'")->fetchColumn();

$pageTitle = 'Panel de Leads';
require_once __DIR__ . '/includes/header.php';
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Total de Leads</div>
        <div class="fs-3 fw-bold"><?= $totalLeads ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Pipeline Activo (USD)</div>
        <div class="fs-3 fw-bold text-primary">$<?= number_format($activePipeline, 2) ?></div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="text-muted small">Cerrado Ganado (USD)</div>
        <div class="fs-3 fw-bold text-success">$<?= number_format($closedValue, 2) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm mb-4">
  <div class="card-body">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-5">
        <input type="text" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Buscar por nombre, empresa o correo...">
      </div>
      <div class="col-md-4">
        <select name="status" class="form-select">
          <option value="">Todos los estados</option>
          <?php foreach ($allowedStatuses as $st): ?>
            <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark w-100">Filtrar</button>
        <a href="index.php" class="btn btn-outline-secondary">Limpiar</a>
      </div>
    </form>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Prospecto</th>
          <th>Origen</th>
          <th>Estado</th>
          <th>Valor Est.</th>
          <th>Próximo Seguimiento</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$leads): ?>
          <tr><td colspan="6" class="text-center py-4 text-muted">No hay leads que coincidan con el filtro.</td></tr>
        <?php endif; ?>
        <?php foreach ($leads as $lead): ?>
          <tr>
            <td>
              <div class="fw-semibold"><?= e($lead['full_name']) ?></div>
              <div class="small text-muted"><?= e($lead['company'] ?: 'Sin empresa') ?> · <?= e($lead['email'] ?: '') ?></div>
            </td>
            <td><span class="badge bg-light text-dark border"><?= e($lead['source']) ?></span></td>
            <td><span class="badge <?= badgeClass($lead['status']) ?>"><?= e($lead['status']) ?></span></td>
            <td class="fw-semibold">$<?= number_format((float)$lead['estimated_value'], 2) ?></td>
            <td><?= $lead['next_followup'] ? e($lead['next_followup']) : '<span class="text-muted">—</span>' ?></td>
            <td class="text-end">
              <?php if (!empty($lead['phone_whatsapp'])): ?>
                <a href="<?= e(whatsappLink($lead['phone_whatsapp'], $lead['full_name'])) ?>" target="_blank" class="btn btn-sm btn-outline-success" title="WhatsApp">WA</a>
              <?php endif; ?>
              <a href="modules/leads/edit.php?id=<?= (int)$lead['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
              <a href="modules/leads/delete.php?id=<?= (int)$lead['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este lead?');">Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>