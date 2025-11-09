<?php

include('conn.php');


$id = $_GET['updaterecordid'];
$sql = "SELECT * FROM register WHERE `id`= '{$id}'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
$name = $row['name'];
$sex = $row['sex'];
$address = $row['address'];
$occupation = $row['occupation'];
$dob    = $row['dob'];
$reg_date    = $row['reg_date'];




//  data update
if (isset($_POST['update_member'])) {
  // receive all input values from the form
  //$id = mysqli_real_escape_string($conn, $_POST['id']);
  $name = mysqli_real_escape_string($conn, $_POST['name']);
  $sex = mysqli_real_escape_string($conn, $_POST['sex']);
  $address = mysqli_real_escape_string($conn, $_POST['address']);
  $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
  $dob = mysqli_real_escape_string($conn, $_POST['dob']);
  //$reg_date = mysqli_real_escape_string($conn, $_POST['reg_date']);

  //validating image input

  $fileName = $_FILES['file']['name'];
  $fileTmpName = $_FILES['file']['tmp_name'];
  $fileSize = $_FILES['file']['size'];
  $fileError = $_FILES['file']['error'];
  $fileType = $_FILES['file']['type'];

  $fileExt = explode('.', $fileName);
  $fileActualExt = strtolower(end($fileExt));

  $allowed = array('jpeg', 'jpg', 'png', 'avif');

  if (in_array($fileActualExt, $allowed)) {
    if ($fileError === 0) {
      if ($fileSize < 1000000) {
        $fileNameNew = uniqid('', true) . '.' . $fileActualExt;
        $path = 'pictures/' . $fileNameNew;
        move_uploaded_file($fileTmpName, $path);
      } else {
        echo 'The image size is too big!';
      }
    } else {
      echo 'There was an error uploading the image!';
    }
  } else {
    echo 'You cnnot upload image  of this type!';
  }

  // Inserting data into the database
  $sql = "UPDATE register SET id = $id, name ='$name', sex ='$sex', address ='$address', occupation ='$occupation', dob ='$dob', reg_date ='$reg_date', path ='$path' WHERE id = $id ";

  $result = mysqli_query($conn, $sql);
  if($result == true){
    header('Location: admin.php?recordupdatesuccess');
  }else{
    die(mysqli_error($conn));
  } 
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>UPDATE MEMBER'S RECORDS</title>
	  <link rel="stylesheet" href="css/bootstrap.min.css" />
       <link rel="stylesheet" href="style.css" />
    <style>

        body{
            background-color: lightgrey;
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
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup" >
      <div class="navbar-nav me-auto">
        <a class="nav-link" href="admin.php">Admin Page</a>
        <a class="nav-link" href="register.php">Register Member</a>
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
  
  <div class="header">
    <h2>UPDATE MEMBERS' RECORDS</h2>
  </div>
  <div class="content">
    <form class="form" method="post" enctype="multipart/form-data">
      <label for=""><b>upload photo</b></label><br>
      <input type="file" name="file" value="" placeholder="upload photo"><br><br>
      <b>NAME OF MEMBER:</b><input type="text" name="name" value="<?php echo $name;?>"> <br><br>
      <b>ID:</b><input type="text" name="id" value="<?php echo $id;?>"> <br><br>
      <b>SEX:</b>
      <select name="sex" id="lang" value="">
        <option value="<?php echo $sex;?>"></option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select><br><br>
      <b>ADDRESS:</b><input type="text" name="address" value="<?php echo $address;?>"><br><br>
      <b>OCCUPATION:</b><input type="text" name="occupation" value="<?php echo $occupation;?>"><br><br>
      <b>DATE OF BIRTH:</b><input type="text" name="dob" value="<?php echo $dob;?>"><br><br>
      <b>REG_DATE:</b><input type="text" name="reg_date" value="<?php echo $reg_date;?>"><br><br>
      <input type="submit" name="update_member" value="UPDATE">
    </form>
  </div>



</body>
</html>