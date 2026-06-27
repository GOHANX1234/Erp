<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function currentUser(): array {
    return $_SESSION['user'] ?? ['name'=>'Guest','email'=>'','role'=>'Guest'];
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $dir    = dirname(str_replace('\\', '/', $script));
        $depth  = ($dir === '/' || $dir === '.') ? 0 : substr_count(ltrim($dir, '/'), '/') + 1;
        $prefix = $depth > 0 ? str_repeat('../', $depth) : '';
        header('Location: ' . $prefix . 'index.php');
        exit;
    }
}

function login(string $email, string $password): bool {
    require_once __DIR__ . '/database.php';
    $db = getDB();
    if ($db) {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'Active' LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user']    = [
                    'id'    => $user['id'],
                    'name'  => $user['name'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ];
                return true;
            }
            return false;
        } catch (Exception $e) {}
    }
    // Demo fallback
    if ($email === 'admin@educore.app' && $password === 'admin123') {
        demoLogin();
        return true;
    }
    return false;
}

function demoLogin(): void {
    $_SESSION['user_id'] = 1;
    $_SESSION['user']    = [
        'id'    => 1,
        'name'  => 'Alex Morgan',
        'email' => 'admin@educore.app',
        'role'  => 'Administrator',
    ];
}

function logout(): void {
    session_destroy();
}
