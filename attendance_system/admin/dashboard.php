<?php
include("../config/db.php");
include("../includes/header.php");

session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// get stats
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$today = date("Y-m-d");
$todayAttendance = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE date='$today'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #0f172a;
            color: white;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            height: 100vh;
            background: #111827;
            position: fixed;
            padding: 20px;
        }

        .sidebar h2 {
            color: #38bdf8;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            margin: 15px 0;
            padding: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #38bdf8;
        }

        /* Main */
        .main {
            margin-left: 240px;
            padding: 20px;
        }

        /* Cards */
        .cards {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            flex: 1;
            background: #1e293b;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .card h3 {
            color: #38bdf8;
        }

        .big {
            font-size: 28px;
            font-weight: bold;
        }

        /* Button */
        .btn {
            margin-top: 20px;
            padding: 10px 15px;
            background: #38bdf8;
            border: none;
            color: black;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0ea5e9;
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>📊 Admin Panel</h2>
    <a href="#">Dashboard</a>
    <a href="../student/mark_attendance.php">Mark Attendance</a>
    <a href="#">Students</a>
    <a href="#">Reports</a>
    <a href="login.php">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <h1>Welcome Admin 👋</h1>
    <p>Real-time Attendance Dashboard</p>

    <!-- Cards -->
    <div class="cards">

        <div class="card">
            <h3>Total Users</h3>
            <p class="big" id="users"><?php echo $totalUsers; ?></p>
        </div>

        <div class="card">
            <h3>Today's Attendance</h3>
            <p class="big" id="attendance"><?php echo $todayAttendance; ?></p>
        </div>

        <div class="card">
            <h3>Status</h3>
            <p class="big" id="status">Active</p>
        </div>

    </div>

    <button class="btn" onclick="refreshData()">🔄 Refresh Data</button>

</div>

<script>

// JavaScript (real project feel)

function refreshData() {
    document.getElementById("status").innerText = "Refreshing...";

    setTimeout(() => {
        location.reload();
    }, 1000);
}

// live clock (real dashboard feature)
function liveClock() {
    let now = new Date();
    document.title = "Dashboard - " + now.toLocaleTimeString();
}

setInterval(liveClock, 1000);

</script>

</body>
</html>