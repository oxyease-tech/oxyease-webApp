<?php
// Simple authentication
if ($_POST['username'] == 'tech_user' && $_POST['password'] == 'secure_password') {
    session_start();
    $_SESSION['role'] = 'technician';
    header("Location: installation_entry.php");
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>