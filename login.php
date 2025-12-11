<?php
session_start();
require 'db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("
            SELECT u.UserID, u.Username, u.PasswordHash, u.Role, u.CustomerID
            FROM USERS u
            WHERE u.Username = ?
        ");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($uid, $uname, $hash, $role, $customerId);

        if ($stmt->fetch() && password_verify($password, $hash)) {
            $_SESSION['user_id']     = $uid;
            $_SESSION['username']    = $uname;
            $_SESSION['role']        = $role;
            $_SESSION['customer_id'] = $customerId;

            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div style="max-width: 480px; margin: 80px auto; padding: 0 20px;">
    <div class="card">
        <h2 style="color: #171A20; font-size: 32px; margin-bottom: 8px; font-weight: 700; text-align: center;">Sign In</h2>
        <p style="color: #5C5E62; text-align: center; margin-bottom: 32px;">Welcome back to TermProject Car Rental</p>
        
        <?php if ($error): ?>
            <div class="msg-error" style="margin-bottom: 24px;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post" action="login.php">
            <div style="margin-bottom: 20px;">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>
            </div>
            
            <div style="margin-bottom: 24px;">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="btn">Sign In</button>
        </form>
        
        <div style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #E8E8E8;">
            <p style="color: #5C5E62; margin: 0;">
                New user? <a href="register.php" style="color: #3E6AE1; text-decoration: none; font-weight: 600;">Register here</a>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>