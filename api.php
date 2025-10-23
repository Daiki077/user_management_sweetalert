<?php
session_start();


//PDO CONNECTION
$dsn = "mysql:host=localhost;dbname=user_management;charset=utf8";
$username = "root";
$password = "";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}


$action = $_POST['action'] ?? '';

if ($action == 'register') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $admin_code = trim($_POST['admin_code'] ?? '');
    
    // Determine if user should be admin based on admin code
    $is_admin = 0;
    if (!empty($admin_code)) {
        // Define your admin code here - change this to your desired admin code
        $valid_admin_code = 'admin123'; 
        
        if ($admin_code === $valid_admin_code) {
            $is_admin = 1;
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid admin code']);
            exit;
        }
    }

    if (empty($username) || empty($password) || empty($firstname) || empty($lastname)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    //CHECK THE PASSWORD IF IT IS AT LEAST 8 CHARACTERS LONG
    if (strlen($password) < 8) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters long']);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match']);
        exit;
    }

    $check_username = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $check_username->execute([$username]);
    if ($check_username->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (username, password, firstname, lastname, is_admin) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $hashed_password, $firstname, $lastname, $is_admin]);
    echo json_encode(['success' => true, 'message' => 'User registered successfully']);
    exit;
}

//LOGINUSER
if ($action == 'login') {           
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        $_SESSION['is_admin'] = $user['is_admin'];
        echo json_encode(['success' => true, 'message' => 'Login successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
    }
    exit;
}
//GET ALL THE USERS
if ($action == 'get_users') {
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
        exit;
    }
    
    $sql = "SELECT * FROM users";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'users' => $users]);
    exit;
}
?>