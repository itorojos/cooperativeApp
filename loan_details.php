<?php
include('conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan details</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
     <link rel="stylesheet" href="style.css" />

    <style>
        body{
            background-color: lightgrey;
        }
        center{
            margin-bottom: 50px;
        }
        .panel-body{
            width: 80%;
            border: 2px solid black;
            margin-top: 70px;
            padding: 20px;
            border-radius: 10px;
            background-color: lightpink;
        }
        .nav-link:hover{
            background-color: black;
            color: white;
        }
        span{
            margin-right: 10px;
        }
        .details{
            display: flex;
            justify-content: space-between;
            border: 2px solid black;
            margin-top: 20px;
            border-radius: 10px;
            width: 80%;
            background-color: whitesmoke;
        }
        img{
            border-radius: 50%;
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
        <a class="nav-link" href="contributions.php">Pay Contributions</a>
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
                    <a class="nav-link" href="loan.php">Loan</a>
                </li>
            </ul>
        </li>
        <a class="nav-link " href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

    <center>
        <div class="container">
            <div class="panel-body">
                <h3>LOAN DETAILS OF RECIPIENTS</h3><br>
                <form method="post">
                    <div class="row">
                        <div class='col-sm-12'>
                            <div class="input-group">
                                <span class="input-group-addons">NAME:</span><br>
                                <input type="text" class="form-control" name="name"><br>
                            </div><br><br>
                            <div class="input-group">
                                <span class="input-group-addons">REG. NO:</span><br>
                                <input type="text" class="form-control" name="reg_num">
                            </div><br><br>
                            <div class="input-group">
                                <span class="input-group-addons">LOAN REF. ID:</span><br>
                                <input type="text" class="form-control" name="loan_ref">
                            </div><br><br>
                        </div>
                    </div>
                    <br>
                    <div><button name = "show_loan_details" type="submit" class="btn btn-primary btn-md">View Loan Details</button></div>
                </form>
            </div>
            <div class="wrapper">
                <?php
        if(isset($_POST['show_loan_details'])){
                   
            $name = $_POST['name'];
            $reg_num = $_POST['reg_num'];
            $loan_ref_id = $_POST['loan_ref'];
            
            
            $sql = "SELECT amount FROM loan WHERE reg_num = '$reg_num' AND name = '$name' AND loan_ref = '$loan_ref_id'";
            
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0){
                $row = mysqli_fetch_assoc($result);
                $amount = $row['amount'];
                $formatedamount = number_format($amount, 2, '.', ',');

                $sql5 = "SELECT path FROM register WHERE reg_num = '$reg_num' AND name = '$name'";
            
                    $result5 = mysqli_query($conn, $sql5);
                    if(mysqli_num_rows($result5) > 0){
                       $row = mysqli_fetch_assoc($result5);
                       $path = $row['path'];
                       
                    }else {
                        echo "No Image Found!! <br>";
                    }
              echo "<div class='details container'>
                       <div style = 'padding-top:13px'><p>Loan Details Of: $name</p></div> 
                       <div><img src='{$path}' alt='pic' height='50px' , width='50px'></div> 
                   </div>";

                    echo 
                    "<div class='container'>
                        <table class = 'table table-bordered mt-5'>
                            <thead>
                                <tr>
                                    <th>S/N.</th>                  
                                    <th>REG. NUM.</th>                  
                                    <th>CATEGORY</th>                  
                                    <th>AMOUNT(&#8358)</th>                  
                                    <th>LOAN REF. ID</th>                  
                                    <th>MONTH</th>                  
                                    <th>YEAR</th>                  
                                    <th>LOAN DATE</th>                  
                                    <th>ACTION</th>                  
                                </tr>
                            </thead>
                            <tbody>";
                               
                                      
                     $sql2 = "SELECT * FROM payloan WHERE reg_num = '$reg_num' AND name = '$name' AND loan_ref = '$loan_ref_id'";
                    $result2 = mysqli_query($conn, $sql2);
                    if(mysqli_num_rows($result2) > 0){
                        $sn = 0;
                        while ($row = mysqli_fetch_assoc($result2)) {
                            $sn++;
                            $id = strtoupper($row['id']);
                            $reg_num = strtoupper($row['reg_num']);
                            $category = $row['payCategory'];
                            $pay_amount = $row['amount'];
                            $loan_ref_id = $row['loan_ref'];
                            $formatedpay_amount = number_format($pay_amount, 2, '.', ',');

                            $month = strtoupper($row['month']);
                            $year = strtoupper($row['year']);
                            $loan_date = strtoupper($row['pay_date']);

                            
                               $resultArr = [];
                            $sql3 = "SELECT amount FROM payloan WHERE reg_num = '$reg_num' AND name = '$name' AND loan_ref = '$loan_ref_id'";

                    $run_query3 = mysqli_query($conn, $sql3);
                    if(mysqli_num_rows($run_query3) > 0){
                        while ($result3 = mysqli_fetch_assoc($run_query3)) {
                            $resultArr[] = $result3;
                            $sum = 0;
                            //$max = null;
                            foreach($resultArr as $subresultArr){
                                $sum += array_sum($subresultArr);
                                $formatedsum = number_format($sum, 2, '.', ',');
                                //$highestscore = max($subresultArr);
                                //$minscore = min($subresultArr);
                            }
                        }
                    }else{
            echo "No Loan Servicing Record Is Found !!<br>";
            }
                    
            $loan_balance = $amount - $sum;
            $formatedloan_bal = number_format($loan_balance, 2, '.', ',');

            

            echo 
                    "<tr>
                        <td>$sn</td>
                        <td>$reg_num</td>
                        <td>$category</td>
                        <td>$formatedpay_amount</td>
                        <td>$loan_ref_id</td>
                        <td>$month</td>
                        <td>$year</td>
                        <td>$loan_date</td>
                        <td>
                        <button type='submit' name='delete_payloan_record' class='btn btn-danger'><a class='text-light' href='delete_payloan.php?deletepayloanrecordid=$id'>DELETE</a></button>
                        </td>
                    </tr>"; 
                    }
                }else{
                    echo "No Loan Servicing Record Is Found !!<br>";
            }
                echo               
                    "</tbody>
                </table>          
            </div>";                 
            }else {
                echo "No Records Found!!<br>";
             }
             if (isset($formatedamount) AND isset($formatedsum) AND $formatedloan_bal) {
                 echo 
                "<div style = 'display: flex; justify-content: space-between; background-color: lightpink; padding: 10px'>
              
                                    <div><p style='text-decoration: underline; font-weight:bold'>The Loan Amount Is: &#8358 $formatedamount</p></div>
                                    <div><p style='text-decoration: underline; font-weight:bold'>The Total Loan Serviced Is: &#8358 $formatedsum</p></div>
                                    <div><p style='text-decoration: underline; font-weight:bold'>The Loan Balance Is: &#8358 $formatedloan_bal</p></div>
                                    </div>";
             } else {
               echo 'No Loan Details Is Found!!<br>';
             }
             
           
    }
             ?>   
               
                
            </div>
        
    </div>
    </center>


<script src="js/bootstrap.bundle.min.js"></script>    
</body>
</html>