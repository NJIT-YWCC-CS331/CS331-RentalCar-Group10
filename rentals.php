<?php
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$isAdmin    = (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin');
$customerId = $_SESSION['customer_id'];

if ($isAdmin) {
    $sql = "SELECT RentalID, CustomerID, FirstName, LastName,
                   Brand, Model, StartDate, EndDate, TotalCost
            FROM RentalSummary
            ORDER BY RentalID DESC";
    $result = $conn->query($sql);
    $title = "All Reservations";
    $subtitle = "Admin View - All customer rentals";
} else {
    $stmt = $conn->prepare("
        SELECT RentalID, CustomerID, FirstName, LastName,
               Brand, Model, StartDate, EndDate, TotalCost
        FROM RentalSummary
        WHERE CustomerID = ?
        ORDER BY RentalID DESC
    ");
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $title = "My Reservations";
    $subtitle = "View your rental history and upcoming reservations";
}

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 8px; font-weight: 700;"><?php echo htmlspecialchars($title); ?></h2>
<p style="color: #5C5E62; font-size: 16px; margin-bottom: 30px;"><?php echo htmlspecialchars($subtitle); ?></p>

<?php if ($result->num_rows === 0): ?>
    <div class="card" style="text-align: center; padding: 60px 32px;">
        <h3 style="color: #393C41; margin-bottom: 12px;">No Reservations Found</h3>
        <p style="color: #5C5E62; margin-bottom: 24px;">You don't have any reservations yet.</p>
        <a class="btn-small" href="search_cars.php" style="text-decoration: none; display: inline-block;">Search Available Cars</a>
    </div>
<?php else: ?>
    <div class="card">
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Rental ID</th>
                        <?php if ($isAdmin): ?>
                            <th>Customer ID</th>
                        <?php endif; ?>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($row['RentalID']); ?></strong></td>
                            <?php if ($isAdmin): ?>
                                <td><?php echo htmlspecialchars($row['CustomerID']); ?></td>
                            <?php endif; ?>
                            <td><?php echo htmlspecialchars($row['FirstName'] . " " . $row['LastName']); ?></td>
                            <td><?php echo htmlspecialchars($row['Brand'] . " " . $row['Model']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['StartDate'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['EndDate'])); ?></td>
                            <td><strong>$<?php echo number_format($row['TotalCost'], 2); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php if (!$isAdmin): ?>
    <div style="margin-top: 24px;">
        <a class="btn-small" href="search_cars.php" style="text-decoration: none; display: inline-block;">Book Another Car</a>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>