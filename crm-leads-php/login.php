<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (!empty($_SESSION['user_id'])) {
    redirect('index.php');
}

// Acceso rápido Demo con 1 clic
if (isset($_GET['demo']) && $_GET['demo'] === '1') {
    $stmt = $pdo->prepare("SELECT id, name, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute(['demo@ops-portfolio.local']);
    $user = $stmt->fetch();
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        redirect('index.php', 'Sesión Demo iniciada correctamente.');
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, name, password_hash, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        redirect('index.php', 'Bienvenido, ' . $user['name']);
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
$pageTitle = 'Iniciar Sesión';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center mt-4">
  <div class="col-md-5">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h4 class="mb-1 fw-bold">Acceso al CRM</h4>
        <p class="text-muted small mb-4">Gestión de prospectos y seguimiento remoto</p>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input type="email" name="email" class="form-control" required placeholder="demo@ops-portfolio.local">
          </div>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 mb-3">Entrar</button>
        </form>

        <hr>
        <div class="text-center">
          <p class="small text-muted mb-2">¿Evaluando el portafolio?</p>
          <a href="login.php?demo=1" class="btn btn-outline-success w-100 fw-semibold">
            ⚡ Acceso Demo con 1 Clic
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>