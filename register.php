<?php
include('conn.php');


if(isset($_POST['submit_member_info'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $reg_num = mysqli_real_escape_string($conn, $_POST['reg_num']);
    $sex = mysqli_real_escape_string($conn, $_POST['sex']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $occupation = mysqli_real_escape_string($conn, $_POST['occupation']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);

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
  try{
  $sql = "INSERT INTO register(name, reg_num, sex, address, occupation, dob, path) VALUES('$name', '$reg_num', '$sex', '$address', '$occupation', '$dob', '$path')";
  
  $result = mysqli_query($conn, $sql);
  if(!$result){
    throw new Exception('Error In Your Entry');
  }
  header('Location: register.php?datasubmissionsuccess');
    }catch(Exception $e){
      echo "Error: " . $e -> getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Members</title>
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
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup" >
      <div class="navbar-nav me-auto">
        <a class="nav-link" href="admin.php">Admin Page</a>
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

<!-- Registration form -->
 <div class="header">
    <h2>REGISTER MEMBER </h2>
  </div>
  <div class="content">
    <form class="" method="post" enctype="multipart/form-data">
      <label for=""><b>upload photo</b></label><br>
      <input type="file" name="file" value="" placeholder="upload photo" ><br><br>
      <b>NAME OF MEMBER:</b><input type="text" name="name" required><br><br>
      <b>REG. NUM.:</b><input type="text" name="reg_num" required><br><br>
      <b>SEX:</b>
      <select name="sex" id="lang" required>
        <option value=""></option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select><br><br>
      <b>ADDRESS:</b><input type="text" name="address" required><br><br>
      <b>OCCUPATION:</b><input type="text" name="occupation" required><br><br>
      <b>DATE OF BIRTH:</b><input type="text" name="dob" required><br><br>
      <button type="submit" name="submit_member_info" class="btn1"><b>SUBMIT</b></button>
    </form>
  </div>

  

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>