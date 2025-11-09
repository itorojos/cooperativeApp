<?php
include('conn.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>View Loan Record</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <style>
    center{
      background-color: lightpink;
    }
    h3{
      text-decoration: underline;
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
    <a class="navbar-brand" href="admin.php">View Loan Record</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="admin.php">Admin Page</a>
        <a class="nav-link" href="register.php">Register Members</a>
        <a class="nav-link" href="contributions.php">Pay Contributions</a>
        <a class="nav-link" href="view_contributions.php">View Contributions</a>
        <!-- Dropdown Menu -->
        <li class="nav-item dropdown">
            <a href="#" id = "navbarDropdownMenuLink" role = "button" data-bs-toggle="dropdown" aria-expanded="false" class="nav-link active dropdown-toggle service" aria-current="page">Loan Services</a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                <li>
                    <a class="nav-link" href="loan.php">Loan</a>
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

    <!-- Page Content -->
     <center>
    <div id="content" class="flex-grow-1 p-3">
      <h1>Loan Records</h1>
      <div class="table-responsive">
        <h3>List Of Loan Recipients</h3>
        <table class="table table-bordered" style="border: 2px solid black;">
            <thead>
                <th>S/N</th>
                <th>NAME</th>
                <th>REG. NUM.</th>
                <th>AMOUNT(&#8358)</th>
                <th>LOAN REF. ID</th>
                <th>GUARANTOR</th>
                <th>LOAN DATE</th>
                <th>ACTION</th>
            </thead>
            <tbody>

            <?php

  $sql = "SELECT * FROM loan ";
  $result = mysqli_query($conn, $sql);
  if($result){
    $sn = 0;
	while($row = mysqli_fetch_assoc($result)){
        $sn++;
        $id = $row['id'];
        $name = strtoupper($row['name']) ;
        $reg_num = strtoupper($row['reg_num']);
        $loan_ref_id = strtoupper($row['loan_ref']);
        $amount = $row['amount'];
        $formatedamount = number_format($amount, 2, '.', ',');
        $loan_date = strtoupper($row['loan_date']);
        $guarantor = strtoupper($row['guarantor']);

        echo
                "<tr>
                    <td>{$sn}</td>
                    <td>{$name}</td>
                    <td>{$reg_num}</td>
                    <td>{$formatedamount}</td>
                    <td>{$loan_ref_id}</td>
                    <td>{$guarantor}</td>
                    <td>{$loan_date}</td>
                      <td>
                       <button type='submit' name='delete_loan_record' class='btn btn-danger'><a class='text-light' href='delete_loan.php?deletereloancordid={$id}'>DELETE</a></button>
                       <button type='submit' name='view_loan_details' class='btn btn-info'><a class='text-light' href='loan_details.php'>DETAILS</a></button>
                       
                      </td>                    
                </tr>";

    }
    }
?>

            </tbody>
        </table>
      </div>

    </div>
     </center>
    

  </div>

  <script src="js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');

    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('collapsed');
      content.classList.toggle('expanded');
    });
  </script>
</body>
</html>
