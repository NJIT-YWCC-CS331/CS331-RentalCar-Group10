<?php
session_start();
require 'db.php';

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';
?>

<h2 style="color: #171A20; font-size: 36px; margin-bottom: 16px; font-weight: 700;">Welcome to TermProject Car Rental</h2>
<p style="color: #5C5E62; font-size: 16px; margin-bottom: 40px;">
    View your rental history, manage your profile, and explore available cars from our branches.
</p>

<div class="dashboard-grid">
    <div class="card">
        <h3>Account Summary</h3>
        <p>View your basic account and customer information.</p>
        <a class="btn-small" href="profile.php" style="text-decoration: none; display: inline-block;">View Profile</a>
    </div>

    <div class="card">
        <h3>My Reservations</h3>
        <p>See all your rentals using our RentalSummary view.</p>
        <a class="btn-small" href="rentals.php" style="text-decoration: none; display: inline-block;">View Reservations</a>
    </div>

    <div class="card">
        <h3>Search Cars</h3>
        <p>Search available cars by brand, model, or branch.</p>
        <a class="btn-small" href="search_cars.php" style="text-decoration: none; display: inline-block;">Search Cars</a>
    </div>
</div>

<?php include 'footer.php'; ?>