<?php
include('conn.php');

if(isset($_POST['submit_contribution'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $reg_num = mysqli_real_escape_string($conn, $_POST['reg_num']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $contribute_date = mysqli_real_escape_string($conn, $_POST['contribute_date']);
    $month = mysqli_real_escape_string($conn, $_POST['month']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);

    // Inserting data into the database

  $sql = "INSERT INTO contributions(name, reg_num, amount, contribute_date, month, year) VALUES('$name', '$reg_num', '$amount', '$contribute_date', '$month', $year)";
  
  mysqli_query($conn, $sql);

  header('Location: contributions.php?contributionsubmissionsuccess');

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Of Contributions</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
     <link rel="stylesheet" href="style.css" />
    <style>
      body{
      background-color: lightgray;
    }
        .nav-link:hover{
            background-color: black;
            color: white;
        }
        #navbarDropdownMenuLink:hover{
            background-color: black;
            color: white;
        } 

    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin.php">Turning Light Cooperative</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="admin.php">Admin Page</a>
        <a class="nav-link" href="register.php">Register Members</a>
        <a class="nav-link" href="view_contributions.php">View Contributions</a>
        <!-- Dropdown Menu -->
        <li class="nav-item dropdown">
            <a href="#" id = "navbarDropdownMenuLink" role = "button" data-bs-toggle="dropdown" aria-expanded="false" class="nav-link active dropdown-toggle service" aria-current="page">Loan Services</a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <li>
                    <a class="nav-link" href="view_loan.php">View Loan</a>
                </li>
                <li>
                   <a class="nav-link" href="payLoan.php">Loan Payment</a> 
                </li>
                <li>
                   <a class="nav-link" href="loan_details.php">Loan Details</a>
                </li>
            </ul>
        </li>
        <a class="nav-link " href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- Registration form -->
 <div class="header">
    <h2>PAYMENT OF CONTRIBUTIONS </h2>
  </div>
  <div class="content">
    <form class="" method="post">
      <b>NAME OF MEMBER:</b><input type="text" name="name" required><br><br>
      <b>REG. NUM. OF MEMBER:</b><input type="text" name="reg_num" required><br><br>
      <b>AMOUNT IN NAIRA:</b><input type="number" name="amount" required><br><br>
      <b>CONTRIBUTION DATE:</b><input type="text" name="contribute_date" required><br><br>
      <b>MONTH:</b><input type="text" name="month" required><br><br>
      <b>YEAR:</b><input type="text" name="year" required><br><br>
      <button type="submit" name="submit_contribution" class="btn1"><b>SUBMIT</b></button>
    </form>
  </div>

  
  

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>