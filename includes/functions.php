<?php
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url, string $msg = '', string $type = 'success'): void {
    if ($msg !== '') {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    }
    header("Location: $url");
    exit;
}

function renderFlash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
           . e($f['msg'])
           . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['flash']);
    }
}

function badgeClass(string $status): string {
    return match ($status) {
        'Nuevo' => 'bg-primary',
        'Contactado' => 'bg-info text-dark',
        'En seguimiento' => 'bg-warning text-dark',
        'Cerrado' => 'bg-success',
        'Perdido' => 'bg-secondary',
        default => 'bg-dark',
    };
}

function whatsappLink(?string $phone, string $name = ''): string {
    $digits = preg_replace('/\D+/', '', $phone ?? '');
    if ($digits === '') return '#';
    $text = urlencode("Hola " . ($name ?: '') . ", te escribo para dar seguimiento a tu consulta.");
    return "https://wa.me/{$digits}?text={$text}";
}