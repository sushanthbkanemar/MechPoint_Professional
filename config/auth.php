<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function project_base_path(): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (preg_match('#^(.*?)/(?:admin|shop|user|customer)(?:/|$)#', $script, $m)) {
        return $m[1] ?: '';
    }
    return rtrim(str_replace('\\', '/', dirname($script)), '/');
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . project_base_path() . '/customer/login.php');
        exit;
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) {
        redirect_by_role($_SESSION['role'] ?? 'user');
    }
}

function redirect_by_role(string $role): void {
    $routes = [
        'admin' => '/admin/index.php',
        'shop'  => '/shop/index.php',
        'user'  => '/user/index.php',
    ];
    header('Location: ' . project_base_path() . ($routes[$role] ?? '/index.php'));
    exit;
}
?>
