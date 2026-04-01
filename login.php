<?php
include 'connect.php';
session_start();
if(isset($_POST["submit"])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(empty($email) && empty($password))  {
        echo "<p style='color:red'>Please enter email, password, and select role.</p>";
    }
    else {
        $sql = "SELECT * from user where email = '$email'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);

        if($row) {
            if(password_verify($password, $row["password"])) {
                $_SESSION["firstname"] = $row["firstname"];
                $_SESSION["id"] = $row["id"];
                $_SESSION["image"] = $row["image"];

                if($row['usertype'] == 'Admin') {
                    header("Location:admin.php");   //first i got the error while i give space in the colum and location but after remove the space it works completly
                    exit;
                }
                else {
                header("Location:cmsportal.php");
                exit;
                }
        }
        else {
            echo "<p style='color:red'>Incorrect Password. Please try again.</p>";
        }
    }
    else {
        echo "<p style='color:red'>Oops!! No user found with this email address.</p>";
}
}
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="upload/cmslogo.png">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <title>CMS Portal</title>
    <style>
       
.main-content {
    color:white;
    width:70%;
    margin-left:auto;
    margin-right:auto;
    display:grid;
    place-items:center;
   
}

#input{
    width: 300px;

}

#button{
    display: block;
    margin-left: auto;
    margin-right: auto;
    width:100px;
    
}

    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside id="sidebar">
            <div class="h-100">
                <div class="sidebar-logo">
                    <a href="index.php"> <img src="upload/cmslogo.png" alt='User' width='30' height='30' class='rounded-circle'>  CMS Portal</a>
                </div>
                <!-- Sidebar Navigation -->
                <ul class="sidebar-nav">
                    <li class="sidebar-header">
                        Tools & Components
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#auth"
                            aria-expanded="false" aria-controls="auth">
                            <i class="fa-regular fa-user pe-2"></i>
                            Auth
                        </a>
                        <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="login.php" class="sidebar-link">Login</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="register.php" class="sidebar-link">Register</a>
                            </li>
                        </ul>
                    </li>
                    </li>
                </ul>
            </div>
        </aside>
        <!-- Main Component -->
        <div class="main">
            <nav class="navbar navbar-expand px-3 border-bottom">
                <!-- Button for sidebar toggle -->
                <button class="btn" type="button" data-bs-theme="dark">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </nav>
            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <div class="mb-3">
                        <h3 style="text-align:center; margin-top:100px;">Log in </h3>
                    </div>
                    <form method="post">
                        <div class="main-content">
                     <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                  <input type="email" class="form-control" id="input" aria-describedby="emailHelp" name="email" required>
                 </div>
                 <div class="mb-3">
                 <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="input" name="password" required>
                 </div>
                 <div class="mb-3 form-check">
                <a class="dropdown-item" href="register.php">New around here? Register</a>
                <a class="dropdown-item" href="forgotpass.php">Forgot password?</a>
                 </div><br>
                 <button type="submit" class="btn btn-primary" id="button" name="submit">Log in</button>
                </form>
                </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>

</html>