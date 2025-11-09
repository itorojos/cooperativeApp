<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['username'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
     <link rel="stylesheet" href="css/bootstrap.min.css" />
    <style>
        body {
            padding-top: 50px;
            background: #f5f5f5;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
            width: 400px;
            text-align: center;
        }
        .login-box img {
            width: 100px;
            margin-bottom: 10px;
        }
        .cooplogo{
            width: 100px;
            height: 110px;
        }
        .login-box input[type="text"],
        .login-box input[type="password"] {
            padding: 10px;
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .login-box input[type="submit"] {
            padding: 10px;
            width: 100%;
            background: #4CAF50;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="pictures/coop_logo.png" alt="Logo" class="cooplogo">
        <h2>LOGIN TO TURNING LIGHT COOPERATIVE</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <input type="submit" value="Login">
        </form>
    </div>
<br><br>
    <div style="margin-top: 10px; width: 100%">
        <footer class="bg-dark text-light p-2 ">
            <div class='container-fluid'>
                    <p class='text-center'>Copyright &#169; &nbsp;<?php echo date('Y') ?>&nbsp; |&nbsp; POWERED
                        BY &nbsp;<a href='#' style="color: lightgray">ITDEV TECHNOLOGY</a> &nbsp;| &nbsp;<span
                            class='glyphicon glyphicon-envelope'></span>
                        itoro421@gmail.com &nbsp;|&nbsp; +2348030429223</p>
                </div>
        </footer>
    </div>
</body>
</html>
