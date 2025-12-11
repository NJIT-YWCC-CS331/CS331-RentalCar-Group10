<?php
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$brand    = trim($_GET['brand'] ?? '');
$model    = trim($_GET['model'] ?? '');
$category = trim($_GET['category'] ?? '');
$city     = trim($_GET['city'] ?? '');

$sql = "SELECT car.CarID, car.Brand, car.Model, car.Category,
               car.RentalStatus, b.City, b.State
        FROM CAR car
        LEFT JOIN BRANCH b ON car.BranchID = b.BranchID
        WHERE 1=1";

if ($brand !== '') {
    $sql .= " AND car.Brand LIKE '%" . $conn->real_escape_string($brand) . "%'";
}
if ($model !== '') {
    $sql .= " AND car.Model LIKE '%" . $conn->real_escape_string($model) . "%'";
}
if ($category !== '') {
    $sql .= " AND car.Category LIKE '%" . $conn->real_escape_string($category) . "%'";
}
if ($city !== '') {
    $sql .= " AND b.City LIKE '%" . $conn->real_escape_string($city) . "%'";
}

$sql .= " ORDER BY car.Brand, car.Model";

$result = $conn->query($sql);

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 8px; font-weight: 700;">Search Cars</h2>
<p style="color: #5C5E62; font-size: 16px; margin-bottom: 30px;">Find the perfect vehicle for your next rental</p>

<div class="card">
    <h3>Search Filters</h3>
    <form method="get" action="search_cars.php">
        <div class="form-grid">
            <div>
                <label>Brand</label>
                <input type="text" name="brand" value="<?php echo htmlspecialchars($brand); ?>" placeholder="e.g., Toyota, Honda">
            </div>
            
            <div>
                <label>Model</label>
                <input type="text" name="model" value="<?php echo htmlspecialchars($model); ?>" placeholder="e.g., Camry, Accord">
            </div>
            
            <div>
                <label>Category</label>
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="SUV" <?php if($category === 'SUV') echo 'selected'; ?>>SUV</option>
                    <option value="Sedan" <?php if($category === 'Sedan') echo 'selected'; ?>>Sedan</option>
                    <option value="Hatchback" <?php if($category === 'Hatchback') echo 'selected'; ?>>Hatchback</option>
                </select>
            </div>
            
            <div>
                <label>City</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($city); ?>" placeholder="e.g., New York">
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px;">
            <button type="submit" class="btn">Search</button>
            <a href="search_cars.php" class="btn" style="background: #FFFFFF; color: #393C41; border: 2px solid #D8D8D8; text-decoration: none; display: flex; align-items: center; justify-content: center;">Clear Filters</a>
        </div>
    </form>
</div>

<?php if ($result->num_rows === 0): ?>
    <div class="card" style="text-align: center; padding: 60px 32px;">
        <h3 style="color: #393C41; margin-bottom: 12px;">No Cars Found</h3>
        <p style="color: #5C5E62; margin-bottom: 24px;">Try adjusting your search filters to see more results.</p>
        <a class="btn-small" href="search_cars.php" style="text-decoration: none; display: inline-block;">Clear Filters</a>
    </div>
<?php else: ?>
    <div class="card">
        <h3>Available Vehicles (<?php echo $result->num_rows; ?> results)</h3>
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Car ID</th>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?php echo htmlspecialchars($row['CarID']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['Brand']); ?></td>
                            <td><?php echo htmlspecialchars($row['Model']); ?></td>
                            <td><?php echo htmlspecialchars($row['Category']); ?></td>
                            <td><?php echo htmlspecialchars(($row['City'] ?? 'N/A') . ', ' . ($row['State'] ?? '')); ?></td>
                            <td>
                                <?php if ($row['RentalStatus'] === 'Available'): ?>
                                    <span style="color: #2E7D32; font-weight: 600;">Available</span>
                                <?php else: ?>
                                    <span style="color: #5C5E62;"><?php echo htmlspecialchars($row['RentalStatus']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['RentalStatus'] === 'Available'): ?>
                                    <a class="btn-small" href="book_car.php?car_id=<?php echo $row['CarID']; ?>" style="text-decoration: none; display: inline-block;">Book Now</a>
                                <?php else: ?>
                                    <span style="color: #9CA3AF; font-size: 14px;">Not Available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>