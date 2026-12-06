<?php
require_once __DIR__ . '/../../includes/auth.php';
requireLogin('../../');
require_once __DIR__ . '/../../config/db.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="leads_export_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'Nombre', 'Empresa', 'Email', 'WhatsApp', 'Origen', 'Estado', 'Valor USD', 'Proximo Seguimiento', 'Notas']);

$stmt = $pdo->query("SELECT id, full_name, company, email, phone_whatsapp, source, status, estimated_value, next_followup, notes FROM leads ORDER BY id DESC");
while ($row = $stmt->fetch()) {
    fputcsv($out, $row);
}
fclose($out);
exit;