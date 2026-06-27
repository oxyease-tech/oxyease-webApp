<?php
session_start();
require_once('db.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username !== '' && $password !== '') {
        $conn = getDB();
        
        // 1. Check Admin Credentials (Hardcoded)
        if ($username === APP_USERNAME && $password === APP_PASSWORD) {
            $_SESSION['logged_in'] = true;
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = $username;
            header('Location: dashboard.php');
            exit;
        } 

        // 2. Check Doctor Database Table
        $stmt = $conn->prepare("SELECT id, name FROM doctors WHERE username = ? AND password = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $doctor = $result->fetch_assoc();
            $_SESSION['logged_in'] = true;
            $_SESSION['role'] = 'doctor';
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['name'];
            $stmt->close();
            $conn->close();
            header('Location: doctor_dashboard.php');
            exit;
        }
        $stmt->close();

        // 3. Check General Users Table (for Admin & Technician)
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username = ? AND password = ? LIMIT 1");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['logged_in'] = true;
            $_SESSION['role'] = $user['role']; // Will be 'admin' or 'technician'
            $_SESSION['username'] = $user['username'];
            
            $conn->close();
            header('Location: dashboard.php');
            exit;
        }
        
        $error = "Invalid username or password.";
        $conn->close();
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>OxyEase Portal - Login</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: #f4f9f6; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
        .login-container { background: #ffffff; width: 100%; max-width: 400px; border-radius: 24px; padding: 32px 24px; box-shadow: 0 8px 24px rgba(20, 85, 48, 0.08); border: 1px solid rgba(0, 0, 0, 0.02); }
        .brand-header { text-align: center; margin-bottom: 28px; }
        .brand-logo { font-size: 28px; font-weight: 800; color: #145530; letter-spacing: -0.5px; }
        .brand-logo span { color: #2d9e5f; }
        .brand-subtitle { font-size: 13px; color: #6b8c7a; margin-top: 4px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; font-weight: 700; color: #1a2e24; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-control { width: 100%; padding: 12px 16px; border: 1.5px solid #d8e5de; border-radius: 12px; font-size: 15px; color: #1a2e24; }
        .error-message { background: #fdf2f2; color: #de3b3b; border-left: 4px solid #de3b3b; padding: 10px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
        .btn-login { width: 100%; background: linear-gradient(135deg, #145530, #1a6b3c); color: #ffffff; padding: 14px; border: none; border-radius: 12px; font-size: 15px; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="brand-header">
        <div class="brand-logo">OxyEase<span>.</span></div>
        <div class="brand-subtitle">Healthcare Services Portal Login</div>
    </div>
    <?php if (!empty($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="index.php" method="POST" autocomplete="off">
        <div class="form-group">
            <label class="form-label" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn-login">Sign In</button>
    </form>
</div>
</body>
</html>