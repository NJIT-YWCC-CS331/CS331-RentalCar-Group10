<?php
session_start();
require 'db.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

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

    if ($username === '' || $password === '' || $confirm === '' ||
        $firstName === '' || $lastName === '' || $email === '') {
        $error = "Please complete all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Your passwords don't match.";
    } else {
        $conn->begin_transaction();
        try {
            $stmt1 = $conn->prepare("
                INSERT INTO CUSTOMER
                (Zipcode, Street, City, State, Country,
                 FirstName, LastName, Email, Phone, DateOfBirth)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt1->bind_param(
                "ssssssssss",
                $zipcode, $street, $city, $state, $country,
                $firstName, $lastName, $email, $phone, $dob
            );
            $stmt1->execute();
            $customerId = $conn->insert_id;
            $stmt1->close();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "customer";
            $stmt2 = $conn->prepare("
                INSERT INTO USERS (CustomerID, Username, PasswordHash, Role)
                VALUES (?, ?, ?, ?)
            ");
            $stmt2->bind_param("isss", $customerId, $username, $hash, $role);
            $stmt2->execute();
            $stmt2->close();

            $conn->commit();
            $success = "Account created successfully! You can now sign in.";
        } catch (Exception $e) {
            $conn->rollback();
            $error = "We couldn't create your account. That username or email may already be in use.";
        }
    }
}

include 'header.php';
?>

<div style="max-width: 600px; margin: 60px auto; padding: 0 20px;">
    <div class="card">
        <h2 style="color: #171A20; font-size: 32px; margin-bottom: 8px; font-weight: 700; text-align: center;">Create Account</h2>
        <p style="color: #5C5E62; text-align: center; margin-bottom: 32px;">Join TermProject Car Rental today</p>
        
        <?php if ($error): ?>
            <div class="msg-error" style="margin-bottom: 24px;"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($success): ?>
            <div class="msg-success" style="margin-bottom: 24px;"><?php echo htmlspecialchars($success); ?></div>
            <div style="text-align: center; margin-bottom: 24px;">
                <a class="btn-small" href="login.php" style="text-decoration: none; display: inline-block;">Go to Sign In</a>
            </div>
        <?php endif; ?>
        
        <?php if (!$success): ?>
        <form method="post" action="register.php">
            <div style="margin-bottom: 28px;">
                <h3 style="font-size: 18px; margin-bottom: 16px; color: #171A20;">Account Credentials</h3>
                
                <div style="margin-bottom: 16px;">
                    <label>Username *</label>
                    <input type="text" name="username" placeholder="Choose a username" required>
                </div>

                <div class="form-grid">
                    <div>
                        <label>Password *</label>
                        <input type="password" name="password" placeholder="Create password" required>
                    </div>
                    <div>
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" placeholder="Confirm password" required>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 28px;">
                <h3 style="font-size: 18px; margin-bottom: 16px; color: #171A20;">Personal Information</h3>
                
                <div class="form-grid">
                    <div>
                        <label>First Name *</label>
                        <input type="text" name="first_name" placeholder="First name" required>
                    </div>
                    <div>
                        <label>Last Name *</label>
                        <input type="text" name="last_name" placeholder="Last name" required>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <label>Email *</label>
                    <input type="email" name="email" placeholder="your.email@example.com" required>
                </div>

                <div class="form-grid" style="margin-top: 16px;">
                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" placeholder="(555) 123-4567">
                    </div>
                    <div>
                        <label>Date of Birth</label>
                        <input type="date" name="dob">
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 28px;">
                <h3 style="font-size: 18px; margin-bottom: 16px; color: #171A20;">Address (Optional)</h3>
                
                <div style="margin-bottom: 16px;">
                    <label>Street</label>
                    <input type="text" name="street" placeholder="123 Main Street">
                </div>

                <div class="form-grid">
                    <div>
                        <label>City</label>
                        <input type="text" name="city" placeholder="New York">
                    </div>
                    <div>
                        <label>State</label>
                        <input type="text" name="state" placeholder="NY">
                    </div>
                </div>

                <div class="form-grid" style="margin-top: 16px;">
                    <div>
                        <label>Zip Code</label>
                        <input type="text" name="zipcode" placeholder="10001">
                    </div>
                    <div>
                        <label>Country</label>
                        <input type="text" name="country" placeholder="USA">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn">Create Account</button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 24px; border-top: 1px solid #E8E8E8;">
            <p style="color: #5C5E62; margin: 0;">
                Already have an account? <a href="login.php" style="color: #3E6AE1; text-decoration: none; font-weight: 600;">Sign in</a>
            </p>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>