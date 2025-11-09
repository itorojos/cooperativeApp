<?php
include('conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Turning Light Cooperative Admin</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <style>
    body {
      overflow-x: hidden;
    }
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
    #sidebar {
      min-height: 100vh;
      background: #343a40;
      color: white;
      transition: all 0.3s;
    }
    #sidebar.collapsed {
      width: 60px;
    }
    #sidebar .nav-link {
      color: white;
    }
    #sidebar.collapsed .sidebar-text {
      display: none;
    }
    #content {
      transition: all 0.3s;
    }
    #content.expanded {
      margin-left: 60px;
    }
  </style>
</head>
<body>
  <div class="d-flex">

    <!-- Sidebar -->
    <div id="sidebar" class="bg-dark p-3">
      <button id="toggleSidebar" class="btn btn-light btn-sm mb-4">☰</button>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a href="register.php" class="nav-link"><span class="sidebar-text">Register Member</span></a>
        </li>
        <li class="nav-item">
          <a href="contributions.php" class="nav-link"><span class="sidebar-text">Pay Contributions</span></a>
        </li>
        <li class="nav-item">
          <a href="view_contributions.php" class="nav-link"><span class="sidebar-text">View Contributions</span></a>
        </li>
        <li class="nav-item">
          <a href="loan.php" class="nav-link"><span class="sidebar-text">Loan</span></a>
        </li>
        <li class="nav-item">
          <a href="view_loan.php" class="nav-link"><span class="sidebar-text">View Loan</span></a>
        </li>
        <li class="nav-item">
          <a href="payLoan.php" class="nav-link"><span class="sidebar-text">Loan Payment</span></a>
        </li>
        <li class="nav-item">
          <a href="loan_details.php" class="nav-link"><span class="sidebar-text">Loan Details</span></a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link"><span class="sidebar-text">Logout</span></a>
        </li>
      </ul>
    </div>

    <!-- Page Content -->
     <center>
    <div id="content" class="flex-grow-1 p-3">
      <h1>Turning Light Cooperative</h1>
      <div class="table-responsive">
        <h3>List Of Members</h3>
        <table class="table table-bordered" style="border: 2px solid black;">
            <thead>
                <th>S/N</th>
                <th>PIC.</th>
                <th>NAME</th>
                <th>REG. NUM.</th>
                <th>ADDRESS</th>
                <th>OCCUPATION</th>
                <th>DOB</th>
                <th>REG_DATE</th>
                <th>ACTION</th>
            </thead>
            <tbody>

            <?php

  $sql = "SELECT * FROM register ";
  $result = mysqli_query($conn, $sql);
  if($result){
    $sn = 0;
	while($row = mysqli_fetch_assoc($result)){
        $sn++;
        $id = $row['id'];
        $pic = $row['path'];
        $sex = strtoupper($row['sex']);
        $name = strtoupper($row['name']);
        $reg_num = strtoupper($row['reg_num']);
        $address = strtoupper($row['address']);
        $occupation = strtoupper($row['occupation']);
        $dob = strtoupper($row['dob']);
        $reg_date = strtoupper($row['reg_date']);

        echo
                "<tr>
                    <td>{$sn}</td>
                    <td><img src='{$pic}' alt='pic' height='50px' , width='50px'></td>
                    <td>{$name}</td>
                    <td>{$reg_num}</td>
                    <td>{$address}</td>
                    <td>{$occupation}</td>
                    <td>{$dob}</td>
                    <td>{$reg_date}</td>
                      <td>
                       <button type='submit' name='updaterecord' class='btn btn-primary'><a class='text-light' href='updateinfo.php?updaterecordid= {$id}'>UPDATE</a></button>
                       <button type='submit' name='deleterecord' class='btn btn-danger'><a class='text-light' href='delete.php?deleterecordid={$id}'>DELETE</a></button>
                       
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
