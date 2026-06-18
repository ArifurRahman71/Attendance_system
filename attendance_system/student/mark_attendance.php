<?php
include("../config/db.php");
include("../includes/header.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_POST['user_id'];
    $status = $_POST['status'];
    $date = date("Y-m-d");

    $stmt = $conn->prepare("INSERT INTO attendance (user_id, date, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $date, $status);

    if ($stmt->execute()) {
        $message = "Attendance Saved Successfully!";
    } else {
        $message = "Error Occurred!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <a href="../admin/dashboard.php" class="btn-dashboard">🏠 Go to Dashboard</a>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Attendance System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: linear-gradient(135deg, #1d976c, #93f9b9);
        }

        .container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            width: 400px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            color: #1d976c;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 15px;
            width: 100%;
            padding: 12px;
            background: #1d976c;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #0f5132;
        }

        .msg {
            margin-top: 10px;
            color: green;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h2>📊 Attendance System</h2>

        <form method="POST" onsubmit="return validateForm()">

            <label>Student ID</label>
            <input type="number" id="user_id" name="user_id" placeholder="Enter Student ID">

            <label>Status</label>
            <select id="status" name="status">
                <option value="">Select Status</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
            </select>

            <button type="submit">Submit Attendance</button>

        </form>

        <p class="msg"><?php echo $message; ?></p>

    </div>

</div>

<script>
function validateForm() {
    let id = document.getElementById("user_id").value;
    let status = document.getElementById("status").value;

    if (id == "") {
        alert("Student ID required!");
        return false;
    }

    if (status == "") {
        alert("Please select status!");
        return false;
    }

    return true;
}
</script>

</body>
</html>