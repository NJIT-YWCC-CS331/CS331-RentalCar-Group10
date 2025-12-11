<style>
body {
    margin: 0;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    background: #F4F4F4;
    min-height: 100vh;
    color: #393C41;
}

.content-wrapper {
    padding: 40px 20px;
    max-width: 1400px;
    margin: auto;
}

.top-bar {
    background: #FFFFFF;
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 16px;
    font-weight: 600;
    color: #171A20;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.top-bar .left {
    font-size: 24px;
    font-weight: 700;
    color: #171A20;
}

.top-bar .right {
    display: flex;
    align-items: center;
    gap: 4px;
}

.top-bar a {
    color: #393C41;
    font-weight: 500;
    padding: 10px 20px;
    text-decoration: none;
    transition: all 0.2s ease;
    border-radius: 4px;
    font-size: 15px;
}

.top-bar a:hover {
    background: #F4F4F4;
    color: #171A20;
}

.card {
    background: #FFFFFF;
    padding: 32px;
    border-radius: 8px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.2s ease;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 40px;
}

.dashboard-grid .card {
    aspect-ratio: 1 / 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
}

.card h3 {
    margin-top: 0;
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 24px;
    color: #171A20;
}

.table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    overflow: hidden;
}

.table thead {
    background: #F4F4F4;
    border-bottom: 2px solid #E8E8E8;
}

.table th {
    padding: 16px 20px;
    color: #5C5E62;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    text-align: left;
}

.table tbody tr {
    background: #FFFFFF;
    transition: all 0.2s ease;
    border-bottom: 1px solid #F4F4F4;
}

.table tbody tr:hover {
    background: #FAFAFA;
}

.table td {
    padding: 18px 20px;
    font-size: 15px;
    color: #393C41;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #171A20;
    margin-bottom: 8px;
}

input,
select,
textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 4px;
    border: 2px solid #D8D8D8;
    background: #FAFAFA;
    transition: all 0.2s ease;
    font-size: 15px;
    color: #393C41;
    box-sizing: border-box;
    font-family: inherit;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #3E6AE1;
    outline: none;
    background: #FFFFFF;
}

input::placeholder {
    color: #9CA3AF;
}

.form-grid label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #171A20;
    margin-bottom: 8px;
}

.form-grid input,
.form-grid select,
.form-grid textarea {
    width: 100%;
    padding: 14px 16px;
    border-radius: 4px;
    border: 2px solid #D8D8D8;
    background: #FAFAFA;
    transition: all 0.2s ease;
    font-size: 15px;
    color: #393C41;
    box-sizing: border-box;
}

.form-grid input:focus,
.form-grid select:focus,
.form-grid textarea:focus {
    border-color: #3E6AE1;
    outline: none;
    background: #FFFFFF;
}

.btn,
button,
input[type="submit"] {
    width: 100%;
    background: #3E6AE1;
    color: #FFFFFF;
    border: none;
    border-radius: 4px;
    padding: 16px 24px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-transform: none;
    letter-spacing: 0;
}

.btn:hover,
button:hover,
input[type="submit"]:hover {
    background: #3457B8;
}

.btn:active,
button:active,
input[type="submit"]:active {
    background: #2D4A99;
}

.btn-small {
    width: auto;
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
    background: #3E6AE1;
    color: #FFFFFF;
}

.btn-small:hover {
    background: #3457B8;
}

.btn-danger-small {
    background: #FFFFFF;
    color: #E53935;
    border: 2px solid #E53935;
    width: auto;
    padding: 8px 18px;
    border-radius: 4px;
}

.btn-danger-small:hover {
    background: #E53935;
    color: #FFFFFF;
}

.msg-success {
    color: #2E7D32;
    background: #E8F5E9;
    padding: 16px 20px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #2E7D32;
    font-weight: 500;
}

.msg-error {
    color: #C62828;
    background: #FFEBEE;
    padding: 16px 20px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #C62828;
    font-weight: 500;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 16px;
    font-size: 15px;
}

.info-grid > div {
    background: #F8F8F8;
    padding: 16px 20px;
    border-radius: 4px;
    border-left: 4px solid #3E6AE1;
    transition: all 0.2s ease;
    color: #393C41;
}

.info-grid > div:hover {
    background: #F0F0F0;
}

.info-grid strong {
    color: #171A20;
    font-weight: 600;
}

@media (max-width: 768px) {
    .top-bar {
        flex-direction: column;
        gap: 16px;
        padding: 20px;
    }
    
    .top-bar .right {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .content-wrapper {
        padding: 20px 12px;
    }
    
    .card {
        padding: 24px;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>

<body>
<div class="top-bar">
    <div class="left">TermProject Car Rental</div>
    <div class="right">
        <?php if (!empty($_SESSION['username'])): ?>
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
            <a href="index.php">Home</a>
            <a href="profile.php">Account</a>
            <a href="search_cars.php">Search Cars</a>
            <a href="rentals.php">My Rentals</a>
            <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin.php">Admin</a>
            <?php endif; ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<div class="content-wrapper">
