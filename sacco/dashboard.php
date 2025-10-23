<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SACCO Fintech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="dashboard.php" class="navbar-brand">SACCO Fintech</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a href="savings.php" class="nav-link">Savings</a></li>
                <li class="nav-item"><a href="loans.php" class="nav-link">Loans</a></li>
                <li class="nav-item"><a href="subscription.php" class="nav-link">Subscription</a></li>
                <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
                <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['first_name']); ?>!</h1>
        
        <!-- Dashboard Statistics -->
        <div class="dashboard-stats" id="dashboard-stats">
            <div class="stat-card">
                <h3>Total Savings</h3>
                <p id="total_savings">Loading...</p>
            </div>
            <div class="stat-card">
                <h3>Total Loans</h3>
                <p id="total_loans">Loading...</p>
            </div>
            <div class="stat-card">
                <h3>Active Loans</h3>
                <p id="active_loans">Loading...</p>
            </div>
            <div class="stat-card">
                <h3>Subscription Status</h3>
                <p id="subscription_status">Loading...</p>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Transactions</h2>
            </div>
            <div class="card-body">
                <table class="table data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM transactions WHERE member_id = ? ORDER BY transaction_date DESC LIMIT 10";
                        $stmt = $db->prepare($query);
                        $stmt->execute([$_SESSION['user_id']]);
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['transaction_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['transaction_type']) . "</td>";
                            echo "<td>$" . number_format($row['amount'], 2) . "</td>";
                            echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>