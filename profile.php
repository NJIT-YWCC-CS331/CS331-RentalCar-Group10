<?php
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId     = $_SESSION['user_id'];
$customerId = $_SESSION['customer_id'];

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $street    = trim($_POST['street'] ?? '');
    $city      = trim($_POST['city'] ?? '');
    $state     = trim($_POST['state'] ?? '');
    $zipcode   = trim($_POST['zipcode'] ?? '');
    $country   = trim($_POST['country'] ?? '');
    $dob       = trim($_POST['dob'] ?? '');

    $newPassword = $_POST['password'] ?? '';
    $confirmPass = $_POST['confirm_password'] ?? '';

    if ($username === '' || $firstName === '' || $lastName === '' || $email === '') {
        $error = "Username, first name, last name, and email are required.";
    } elseif ($newPassword !== '' && $newPassword !== $confirmPass) {
        $error = "New passwords do not match.";
    } else {
        $stmt1 = $conn->prepare("
            UPDATE CUSTOMER
            SET Zipcode = ?, Street = ?, City = ?, State = ?, Country = ?,
                FirstName = ?, LastName = ?, Email = ?, Phone = ?, DateOfBirth = ?
            WHERE CustomerID = ?
        ");
        $stmt1->bind_param(
            "ssssssssssi",
            $zipcode, $street, $city, $state, $country,
            $firstName, $lastName, $email, $phone, $dob, $customerId
        );
        $stmt1->execute();
        $stmt1->close();

        $stmt2 = $conn->prepare("
            UPDATE USERS
            SET Username = ?
            WHERE UserID = ?
        ");
        $stmt2->bind_param("si", $username, $userId);
        $stmt2->execute();
        $stmt2->close();

        if ($newPassword !== '') {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt3 = $conn->prepare("
                UPDATE USERS
                SET PasswordHash = ?
                WHERE UserID = ?
            ");
            $stmt3->bind_param("si", $hash, $userId);
            $stmt3->execute();
            $stmt3->close();
        }

        $_SESSION['username'] = $username;
        $success = "Account information updated successfully.";
    }
}

$stmt = $conn->prepare("
    SELECT u.Username, u.Role, u.CreatedAt,
           c.FirstName, c.LastName, c.Email, c.Phone,
           c.Street, c.City, c.State, c.Zipcode, c.Country, c.DateOfBirth
    FROM USERS u
    JOIN CUSTOMER c ON u.CustomerID = c.CustomerID
    WHERE u.UserID = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result(
    $username, $role, $created,
    $firstName, $lastName, $email, $phone,
    $street, $city, $state, $zipcode, $country, $dob
);
$stmt->fetch();
$stmt->close();

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 30px; font-weight: 700;">My Account</h2>

<?php if ($error): ?>
    <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
<?php elseif ($success): ?>
    <div class="msg-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<form method="post" action="profile.php">
    <div class="card">
        <h3>Login Information</h3>
        <div class="form-grid">
            <div>
                <label>Username *</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            </div>
            
            <div>
                <label>Role</label>
                <input type="text" value="<?php echo htmlspecialchars($role); ?>" disabled style="background: #E8E8E8; color: #5C5E62;">
            </div>
            
            <div>
                <label>Member Since</label>
                <input type="text" value="<?php echo htmlspecialchars($created); ?>" disabled style="background: #E8E8E8; color: #5C5E62;">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Change Password</h3>
        <p style="color: #5C5E62; margin-bottom: 20px; font-size: 14px;">Leave blank to keep current password</p>
        <div class="form-grid">
            <div>
                <label>New Password</label>
                <input type="password" name="password" placeholder="Enter new password">
            </div>
            
            <div>
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm new password">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Personal Information</h3>
        <div class="form-grid">
            <div>
                <label>First Name *</label>
                <input type="text" name="first_name" value="<?php echo htmlspecialchars($firstName); ?>" required>
            </div>
            
            <div>
                <label>Last Name *</label>
                <input type="text" name="last_name" value="<?php echo htmlspecialchars($lastName); ?>" required>
            </div>
            
            <div>
                <label>Email *</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            
            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="(555) 123-4567">
            </div>
            
            <div>
                <label>Date of Birth</label>
                <input type="date" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Address Information</h3>
        <div class="form-grid">
            <div style="grid-column: 1 / -1;">
                <label>Street Address</label>
                <input type="text" name="street" value="<?php echo htmlspecialchars($street); ?>" placeholder="123 Main Street">
            </div>
            
            <div>
                <label>City</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="New York">
            </div>
            
            <div>
                <label>State</label>
                <input type="text" name="state" value="<?php echo htmlspecialchars($state); ?>" placeholder="NY">
            </div>
            
            <div>
                <label>Zipcode</label>
                <input type="text" name="zipcode" value="<?php echo htmlspecialchars($zipcode); ?>" placeholder="10001">
            </div>
            
            <div>
                <label>Country</label>
                <input type="text" name="country" value="<?php echo htmlspecialchars($country); ?>" placeholder="USA">
            </div>
        </div>
    </div>

    <div style="margin-top: 24px;">
        <button type="submit" class="btn">Save Changes</button>
    </div>
</form>

<?php include 'footer.php'; ?>