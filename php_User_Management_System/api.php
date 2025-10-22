<?php
header('Content-Type: application/json');
require_once 'db_config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$action = $data['action'] ?? $_GET['action'] ?? '';

if ($action === 'register') {
    $username = trim($data['username'] ?? '');
    $firstname = trim($data['firstname'] ?? '');
    $lastname = trim($data['lastname'] ?? '');
    $password = $data['password'] ?? '';

    if ($username === '' || $firstname === '' || $lastname === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username already taken']);
        exit;
    }

    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();
    $is_admin = $userCount == 0 ? 1 : 0;

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);

    echo json_encode(['success' => true, 'message' => 'Registration successful']);
    exit;
}

if ($action === 'login') {
    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';

    if ($username === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
        exit;
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'firstname' => $user['firstname'],
        'lastname' => $user['lastname'],
        'is_admin' => $user['is_admin']
    ];

    echo json_encode(['success' => true, 'message' => 'Login successful']);
    exit;
}

if ($action === 'fetch_users' || $action === 'list_users') {
    if (empty($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $search = trim($data['search'] ?? '');
    if ($search !== '') {
        $stmt = $pdo->prepare("
            SELECT id, username, firstname, lastname, is_admin, date_added
            FROM users
            WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ?
            ORDER BY date_added DESC
        ");
        $stmt->execute(["%$search%", "%$search%", "%$search%"]);
    } else {
        $stmt = $pdo->query("
            SELECT id, username, firstname, lastname, is_admin, date_added
            FROM users
            ORDER BY date_added DESC
        ");
    }

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'users' => $users]);
    exit;
}

if ($action === 'add_user') {
    if (empty($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $username = trim($data['username'] ?? '');
    $firstname = trim($data['firstname'] ?? '');
    $lastname = trim($data['lastname'] ?? '');
    $password = $data['password'] ?? '';
    $is_admin = (int)($data['is_admin'] ?? 0);

    if ($username === '' || $firstname === '' || $lastname === '' || $password === '') {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username already taken']);
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);

    echo json_encode(['success' => true, 'message' => 'User added successfully']);
    exit;
}

if ($action === 'logout') {
    session_unset();
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>
