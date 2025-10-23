<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../core/dbConfig.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

function respond($data) {
    echo json_encode($data);
    exit;
}

switch ($action) {

    // Register
    case 'register':
        $username = trim($input['username'] ?? '');
        $firstname = trim($input['firstname'] ?? '');
        $lastname = trim($input['lastname'] ?? '');
        $password = $input['password'] ?? '';
        $confirm = $input['confirm'] ?? '';

        if (!$username || !$firstname || !$lastname || !$password || !$confirm) {
            respond(['success' => false, 'message' => 'All fields are required']);
        }
        if (strlen($password) < 8) {
            respond(['success' => false, 'message' => 'Password must be at least 8 characters']);
        }
        if ($password !== $confirm) {
            respond(['success' => false, 'message' => 'Passwords do not match']);
        }

        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            respond(['success' => false, 'message' => 'Username already exists']);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, 0, ?)");
        $success = $stmt->execute([$username, $firstname, $lastname, $hash]);
        respond(['success' => $success, 'message' => $success ? 'Registered successfully' : 'Registration failed']);
        break;

    // Login
    case 'login':
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';

        if (!$username || !$password) respond(['success' => false, 'message' => 'All fields required']);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'is_admin' => $user['is_admin']
            ];
            respond(['success' => true]);
        } else {
            respond(['success' => false, 'message' => 'Invalid credentials']);
        }
        break;

    // Logout
    case 'logout':
        session_destroy();
        respond(['success' => true]);
        break;

    // Retrieve all users
    case 'get_users':
        if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
            respond(['success' => false, 'message' => 'Unauthorized']);
        }
        $search = '%' . ($input['search'] ?? '') . '%';
        $stmt = $pdo->prepare("SELECT id, username, firstname, lastname, is_admin, date_added FROM users WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ? ORDER BY id DESC");
        $stmt->execute([$search, $search, $search]);
        respond(['success' => true, 'data' => $stmt->fetchAll()]);
        break;

    // Add User
    case 'add_user':
        if (!isset($_SESSION['user']) || !$_SESSION['user']['is_admin']) {
            respond(['success' => false, 'message' => 'Unauthorized']);
        }

        $username = trim($input['username'] ?? '');
        $firstname = trim($input['firstname'] ?? '');
        $lastname = trim($input['lastname'] ?? '');
        $password = $input['password'] ?? '';
        $is_admin = $input['is_admin'] ?? 0;

        if (!$username || !$firstname || !$lastname || !$password) {
            respond(['success' => false, 'message' => 'All fields are required']);
        }
        if (strlen($password) < 8) {
            respond(['success' => false, 'message' => 'Password must be at least 8 characters']);
        }

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            respond(['success' => false, 'message' => 'Username already exists']);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, firstname, lastname, is_admin, password) VALUES (?, ?, ?, ?, ?)");
        $success = $stmt->execute([$username, $firstname, $lastname, $is_admin, $hash]);
        respond(['success' => $success]);
        break;

    // Exception handling if no action
    default:
        respond(['success' => false, 'message' => 'Invalid action']);
}
