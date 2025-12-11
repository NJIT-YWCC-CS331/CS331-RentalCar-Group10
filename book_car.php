<?php
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$carId = intval($_GET['car_id'] ?? 0);
if ($carId <= 0) {
    header("Location: search_cars.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT CarID, Brand, Model, Category, RentalStatus
    FROM CAR
    WHERE CarID = ?
");
$stmt->bind_param("i", $carId);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$car) {
    header("Location: search_cars.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $startDate = trim($_POST['start_date'] ?? '');
    $endDate   = trim($_POST['end_date'] ?? '');
    $dailyRate = floatval($_POST['daily_rate'] ?? 0);

    if ($startDate === '' || $endDate === '' || $dailyRate <= 0) {
        $error = "Please fill in all fields with valid values.";
    } else {
        try {
            $start = new DateTime($startDate);
            $end   = new DateTime($endDate);

            if ($end < $start) {
                $error = "End date must be after start date.";
            } else {
                $days = $start->diff($end)->days + 1;
                $totalCost = (int)($days * $dailyRate);

                $customerId = $_SESSION['customer_id'];

                $res = $conn->query("SELECT IFNULL(MAX(RentalID), 4000) AS maxid FROM RENTALAGREEMENT");
                $row = $res->fetch_assoc();
                $newRentalId = $row['maxid'] + 1;

                $conn->begin_transaction();

                $stmt2 = $conn->prepare("
                    INSERT INTO RENTALAGREEMENT
                    (RentalID, CustomerID, CarID, StartDate, EndDate, DailyRate, TotalCost)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt2->bind_param(
                    "iiissii",
                    $newRentalId, $customerId, $carId,
                    $startDate, $endDate, $dailyRate, $totalCost
                );
                $stmt2->execute();
                $stmt2->close();

                $stmt3 = $conn->prepare("
                    UPDATE CAR SET RentalStatus = 'Rented'
                    WHERE CarID = ?
                ");
                $stmt3->bind_param("i", $carId);
                $stmt3->execute();
                $stmt3->close();

                $conn->commit();

                $success = "Reservation complete! Your Rental ID is " . $newRentalId .
                           " (Total cost: $" . number_format($totalCost, 2) . ")";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Could not complete reservation.";
        }
    }
}

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 30px; font-weight: 700;">Book Your Rental</h2>

<?php if ($error): ?>
    <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
<?php elseif ($success): ?>
    <div class="msg-success">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <div style="margin-bottom: 24px;">
        <a class="btn-small" href="rentals.php" style="text-decoration: none; display: inline-block;">Go to My Rentals</a>
    </div>
<?php endif; ?>

<div class="card">
    <h3>Vehicle Details</h3>
    <div class="info-grid">
        <div><strong>Vehicle:</strong> <?php echo htmlspecialchars($car['Brand'] . " " . $car['Model']); ?></div>
        <div><strong>Category:</strong> <?php echo htmlspecialchars($car['Category']); ?></div>
        <div><strong>Status:</strong> <?php echo htmlspecialchars($car['RentalStatus']); ?></div>
    </div>
</div>

<div class="card">
    <h3>Reservation Details</h3>
    <form method="post" action="book_car.php?car_id=<?php echo $carId; ?>">
        <div class="form-grid">
            <div>
                <label>Start Date</label>
                <input type="date" name="start_date" required>
            </div>

            <div>
                <label>End Date</label>
                <input type="date" name="end_date" required>
            </div>

            <div>
                <label>Daily Rate ($)</label>
                <input type="number" step="1" name="daily_rate" placeholder="Enter daily rate" required>
            </div>
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" class="btn">Confirm Reservation</button>
        </div>
    </form>
</div>

<div style="margin-top: 24px;">
    <a class="btn-small" href="search_cars.php" style="text-decoration: none; display: inline-block; background: #FFFFFF; color: #393C41; border: 2px solid #D8D8D8;">Back to Search</a>
</div>

<?php include 'footer.php'; ?>