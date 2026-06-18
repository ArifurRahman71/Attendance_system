<?php
session_start();
include("../config/db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=? AND role='admin'");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;

            /* FULL SCREEN BACKGROUND IMAGE */
            background: url("https://images.unsplash.com/photo-1588072432836-e10032774350") no-repeat center center fixed;
            background-size: cover;

            height: 100vh;
        }

        /* DARK OVERLAY */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.65);
        }

        /* CENTER LOGIN BOX */
        .box {
            position: relative;
            z-index: 1;

            width: 380px;
            padding: 30px;

            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);

            margin: auto;
            top: 50%;
            transform: translateY(-50%);

            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);

            text-align: center;
            color: white;
        }

        h2 {
            color: #00d4ff;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;

            border: none;
            border-radius: 8px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;

            border: none;
            border-radius: 8px;

            background: linear-gradient(90deg, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;

            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #43e97b, #38f9d7);
        }

        p {
            font-size: 14px;
        }
    </style>
</head>


<body>

<div class="box" id="loginBox">

    <h2>🔐 Admin Login</h2>

    <form method="POST" onsubmit="return validateForm()">

        <input type="text" id="username" name="username" placeholder="Username">
        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit">Login</button>

    </form>

    <p class="error"><?php echo $error; ?></p>

</div>

<script>

// JavaScript validation (real project feel)

function validateForm() {

    let user = document.getElementById("username").value;
    let pass = document.getElementById("password").value;
    let box = document.getElementById("loginBox");

    if (user === "" || pass === "") {

        box.classList.add("shake");

        setTimeout(() => {
            box.classList.remove("shake");
        }, 500);

        alert("Please fill all fields!");
        return false;
    }

    return true;
}

// Enter key effect
document.addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        document.querySelector("form").submit();
    }
});

</script>

</body>
</html>
