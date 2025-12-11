<?php
session_start();
require 'db.php';

$openAccess = false;
$res = $conn->query("SELECT COUNT(*) AS cnt FROM USERS WHERE Role='admin'");
if ($res) {
    $row = $res->fetch_assoc();
    if ((int)$row['cnt'] === 0) $openAccess = true;
}
if (!$openAccess && (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin')) {
    header("Location: index.php");
    exit;
}

$msg = "";
$err = "";

function normalizeBranch($v){
    if ($v === "" || $v === null) return null;
    return is_numeric($v) ? intval($v) : null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["action"])) {
    $action = $_POST["action"];

    if ($action === "delete_rental") {
        $rentalId = intval($_POST["rental_id"]);
        if ($rentalId > 0) {
            $stmt = $conn->prepare("SELECT CarID FROM RENTALAGREEMENT WHERE RentalID=?");
            $stmt->bind_param("i", $rentalId);
            $stmt->execute();
            $car = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            $conn->begin_transaction();
            $stmt = $conn->prepare("DELETE FROM RENTALAGREEMENT WHERE RentalID=?");
            $stmt->bind_param("i", $rentalId);
            $stmt->execute();
            $stmt->close();

            if (!empty($car['CarID'])) {
                $cid = intval($car['CarID']);
                $stmt = $conn->prepare("UPDATE CAR SET RentalStatus='Available' WHERE CarID=?");
                $stmt->bind_param("i", $cid);
                $stmt->execute();
                $stmt->close();
            }
            $conn->commit();
            $msg = "Rental deleted.";
        }
    }

    if ($action === "add_car") {
        $brand = trim($_POST["brand"]);
        $model = trim($_POST["model"]);
        $category = trim($_POST["category"]);
        $year = intval($_POST["year"]);
        $plate = trim($_POST["plate"]);
        $status = trim($_POST["status"]);
        $branchId = normalizeBranch($_POST["branch_id"] ?? null);

        if ($brand !== "" && $model !== "" && $plate !== "") {
            $stmt = $conn->prepare("INSERT INTO CAR (Brand,Model,Category,BranchID,YearOfManufacture,LicensePlate,RentalStatus) VALUES (?,?,?,?,?,?,?)");
            $stmt->bind_param("sssisss", $brand,$model,$category,$branchId,$year,$plate,$status);
            $stmt->execute();
            $stmt->close();
            $msg = "Car added.";
        } else $err = "Missing required fields.";
    }

    if ($action === "edit_car") {
        $carId = intval($_POST["car_id"]);
        $brand = trim($_POST["brand"]);
        $model = trim($_POST["model"]);
        $category = trim($_POST["category"]);
        $year = intval($_POST["year"]);
        $plate = trim($_POST["plate"]);
        $status = trim($_POST["status"]);
        $branchId = normalizeBranch($_POST["branch_id"] ?? null);

        if ($carId > 0) {
            $stmt = $conn->prepare("UPDATE CAR SET Brand=?,Model=?,Category=?,BranchID=?,YearOfManufacture=?,LicensePlate=?,RentalStatus=? WHERE CarID=?");
            $stmt->bind_param("sssisssi",$brand,$model,$category,$branchId,$year,$plate,$status,$carId);
            $stmt->execute();
            $stmt->close();
            $msg = "Car updated.";
            header("Location: admin.php");
            exit;
        }
    }

    if ($action === "delete_car") {
        $carId = intval($_POST["car_id"]);
        if ($carId > 0) {
            $conn->begin_transaction();
            $stmt = $conn->prepare("DELETE FROM RENTALAGREEMENT WHERE CarID=?");
            $stmt->bind_param("i",$carId);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("DELETE FROM CAR WHERE CarID=?");
            $stmt->bind_param("i",$carId);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $msg = "Car deleted.";
        }
    }
}

$userResult = $conn->query("
SELECT u.UserID, u.Username, c.CustomerID, c.FirstName, c.LastName, c.Email
FROM USERS u
JOIN CUSTOMER c ON u.CustomerID=c.CustomerID
ORDER BY u.UserID
");

$resResult = $conn->query("
SELECT RentalID, CustomerID, CarID, FirstName, LastName, Brand, Model, StartDate, EndDate, TotalCost
FROM RentalSummary
ORDER BY RentalID
");

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 30px; font-weight: 700;">Admin Dashboard</h2>

<?php if ($msg): ?><div class="msg-success"><?php echo $msg; ?></div><?php endif; ?>
<?php if ($err): ?><div class="msg-error"><?php echo $err; ?></div><?php endif; ?>

<div class="card">
<h3>Users</h3>
<table class="table">
<thead>
<tr>
<th>UserID</th>
<th>Username</th>
<th>Customer</th>
<th>Email</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($u=$userResult->fetch_assoc()): ?>
<tr>
<td><?php echo $u['UserID']; ?></td>
<td><?php echo htmlspecialchars($u['Username']); ?></td>
<td><?php echo htmlspecialchars($u['FirstName']." ".$u['LastName']); ?></td>
<td><?php echo htmlspecialchars($u['Email']); ?></td>
<td><a class="btn-small" href="admin.php?view_customer=<?php echo $u['CustomerID']; ?>">View Details</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

<?php
$view = intval($_GET["view_customer"] ?? 0);
if ($view > 0):
$stmt = $conn->prepare("SELECT * FROM CUSTOMER WHERE CustomerID=?");
$stmt->bind_param("i",$view);
$stmt->execute();
$cust = $stmt->get_result()->fetch_assoc();
$stmt->close();

$rent = $conn->prepare("SELECT * FROM RENTALAGREEMENT WHERE CustomerID=?");
$rent->bind_param("i",$view);
$rent->execute();
$rrows = $rent->get_result();
?>
<div class="card">
<h3>Customer Details</h3>
<div class="info-grid">
<div><strong>Name:</strong> <?php echo $cust['FirstName']." ".$cust['LastName']; ?></div>
<div><strong>Email:</strong> <?php echo $cust['Email']; ?></div>
<div><strong>Phone:</strong> <?php echo $cust['Phone']; ?></div>
</div>

<h3 style="margin-top: 30px;">Rentals</h3>
<table class="table">
<thead>
<tr>
<th>RentalID</th>
<th>CarID</th>
<th>Start</th>
<th>End</th>
<th>Total</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($r=$rrows->fetch_assoc()): ?>
<tr>
<td><?php echo $r['RentalID']; ?></td>
<td><?php echo $r['CarID']; ?></td>
<td><?php echo $r['StartDate']; ?></td>
<td><?php echo $r['EndDate']; ?></td>
<td>$<?php echo number_format($r['TotalCost'], 2); ?></td>
<td>
<form method="post" style="display:inline;" onsubmit="return confirm('Delete rental?');">
<input type="hidden" name="action" value="delete_rental">
<input type="hidden" name="rental_id" value="<?php echo $r['RentalID']; ?>">
<button type="submit" class="btn-danger-small">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<div style="margin-top: 20px;">
<a href="admin.php" class="btn">Close</a>
</div>
</div>
<?php endif; ?>

<div class="card">
<h3>Add Car</h3>
<form method="post">
<input type="hidden" name="action" value="add_car">

<div class="form-grid">
<div>
<label>Brand</label>
<input type="text" name="brand" required>
</div>

<div>
<label>Model</label>
<input type="text" name="model" required>
</div>

<div>
<label>Category</label>
<select name="category">
<option>SUV</option>
<option>Sedan</option>
<option>Hatchback</option>
</select>
</div>

<div>
<label>Year</label>
<input type="number" name="year">
</div>

<div>
<label>License Plate</label>
<input type="text" name="plate" required>
</div>

<div>
<label>Status</label>
<select name="status">
<option>Available</option>
<option>Rented</option>
<option>Under Maintenance</option>
</select>
</div>

<div>
<label>Branch ID</label>
<input type="number" name="branch_id" placeholder="Optional">
</div>
</div>

<div style="margin-top: 20px;">
<button type="submit" class="btn">Add Car</button>
</div>
</form>
</div>

<div class="card">
<h3>Car Inventory</h3>
<div style="overflow-x: auto;">
<table class="table">
<thead>
<tr>
<th>CarID</th>
<th>Brand</th>
<th>Model</th>
<th>Category</th>
<th>Year</th>
<th>Plate</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php
$cars = $conn->query("SELECT * FROM CAR ORDER BY Brand,Model");
while($c=$cars->fetch_assoc()):
?>
<tr>
<td><?php echo $c['CarID']; ?></td>
<td><?php echo $c['Brand']; ?></td>
<td><?php echo $c['Model']; ?></td>
<td><?php echo $c['Category']; ?></td>
<td><?php echo $c['YearOfManufacture']; ?></td>
<td><?php echo $c['LicensePlate']; ?></td>
<td><?php echo $c['RentalStatus']; ?></td>
<td>
<div style="display: flex; gap: 8px; flex-wrap: wrap;">
<a class="btn-small" href="admin.php?edit_car=<?php echo $c['CarID']; ?>">Edit</a>
<form method="post" style="display:inline; margin: 0;" onsubmit="return confirm('Delete this car?');">
<input type="hidden" name="action" value="delete_car">
<input type="hidden" name="car_id" value="<?php echo $c['CarID']; ?>">
<button type="submit" class="btn-danger-small">Delete</button>
</form>
</div>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<?php
$edit = intval($_GET["edit_car"] ?? 0);
if ($edit > 0):
$stmt = $conn->prepare("SELECT * FROM CAR WHERE CarID=?");
$stmt->bind_param("i",$edit);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<div class="card">
<h3>Edit Car #<?php echo $edit; ?></h3>
<form method="post">
<input type="hidden" name="action" value="edit_car">
<input type="hidden" name="car_id" value="<?php echo $edit; ?>">

<div class="form-grid">
<div>
<label>Brand</label>
<input type="text" name="brand" value="<?php echo htmlspecialchars($car['Brand']); ?>">
</div>

<div>
<label>Model</label>
<input type="text" name="model" value="<?php echo htmlspecialchars($car['Model']); ?>">
</div>

<div>
<label>Category</label>
<select name="category">
<option <?php if($car['Category']=="SUV") echo "selected"; ?>>SUV</option>
<option <?php if($car['Category']=="Sedan") echo "selected"; ?>>Sedan</option>
<option <?php if($car['Category']=="Hatchback") echo "selected"; ?>>Hatchback</option>
</select>
</div>

<div>
<label>Year</label>
<input type="number" name="year" value="<?php echo $car['YearOfManufacture']; ?>">
</div>

<div>
<label>License Plate</label>
<input type="text" name="plate" value="<?php echo htmlspecialchars($car['LicensePlate']); ?>">
</div>

<div>
<label>Status</label>
<select name="status">
<option <?php if($car['RentalStatus']=="Available") echo "selected"; ?>>Available</option>
<option <?php if($car['RentalStatus']=="Rented") echo "selected"; ?>>Rented</option>
<option <?php if($car['RentalStatus']=="Under Maintenance") echo "selected"; ?>>Under Maintenance</option>
</select>
</div>

<div>
<label>Branch ID</label>
<input type="number" name="branch_id" value="<?php echo $car['BranchID']; ?>">
</div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px;">
<button type="submit" class="btn">Save Changes</button>
<a href="admin.php" class="btn" style="display: flex; align-items: center; justify-content: center; text-decoration: none; background: rgba(255, 255, 255, 0.1);">Cancel</a>
</div>
</form>
</div>
<?php endif; ?>

<div class="card">
<h3>All Rentals</h3>
<div style="overflow-x: auto;">
<table class="table">
<thead>
<tr>
<th>RentalID</th>
<th>CustomerID</th>
<th>CarID</th>
<th>Name</th>
<th>Car</th>
<th>Start</th>
<th>End</th>
<th>Total</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($r=$resResult->fetch_assoc()): ?>
<tr>
<td><?php echo $r['RentalID']; ?></td>
<td><?php echo $r['CustomerID']; ?></td>
<td><?php echo $r['CarID']; ?></td>
<td><?php echo htmlspecialchars($r['FirstName']." ".$r['LastName']); ?></td>
<td><?php echo htmlspecialchars($r['Brand']." ".$r['Model']); ?></td>
<td><?php echo $r['StartDate']; ?></td>
<td><?php echo $r['EndDate']; ?></td>
<td>$<?php echo number_format($r['TotalCost'], 2); ?></td>
<td>
<form method="post" style="display:inline; margin: 0;" onsubmit="return confirm('Delete rental?');">
<input type="hidden" name="action" value="delete_rental">
<input type="hidden" name="rental_id" value="<?php echo $r['RentalID']; ?>">
<button type="submit" class="btn-danger-small">Delete</button>
</form>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

<?php include 'footer.php'; ?>