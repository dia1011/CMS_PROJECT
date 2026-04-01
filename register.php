<?php
include 'connect.php';
if(isset($_POST["submit"])) {
    $firstname = $_POST["firstname"];
    $lastname = $_POST["lastname"];
    $email = $_POST["email"];
    $number = $_POST["number"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $zip = $_POST["zip"];
    $dob = $_POST["dob"];
    $password = $_POST["password"];
    $imagename = $_FILES['image']['name'];
    $tmpimage= $_FILES['image']['tmp_name'];
    $imagesize = $_FILES['image']['size'];

    $folder = 'upload/'.$imagename;

    $_SESSION['image'] = $imagename;
   

    $hash = password_hash($password , PASSWORD_DEFAULT);

    $sql = "INSERT INTO user(firstname, lastname, email, phone, city, state, zip, dob, password, image) VALUES('$firstname', '$lastname', '$email', '$number', '$city', ' $state', '$zip', ' $dob', '$hash', '$imagename')";
    $result = mysqli_query($conn, $sql);

    if(move_uploaded_file($tmpimage , $folder)) {

    } 

    if(!$result) {
        die("Error Occurs :". mysqli_error($conn));
    }

    else {
        header("Location:login.php");
        exit;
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
    <script>
        function myFunction(event) {
           // event.preventDefault();  //prevent the form submission
            if(confirm("Are you sure ?")) {
                alert("user registered successfully");
                //window.location.href = "login.php";
                return true;
                
            }
            else {
                alert("Action aborted");
            }
            return false;
        }
        function validationForm() {
            var firstname =document.getElementById("inputname").value;
            var lastname =document.getElementById("inputlast").value;
            var email =document.getElementById("inputEmail4").value; 
            var mobile_number =document.getElementById("inputphone").value;
            var city = document.getElementById("inputCity").value;
            var zip = document.getElementById("inputZip").value; 
            var password = document.getElementById("inputpassword").value;
            var image2 = document.getElementById("imageinput");

            var imagesize =image2.files[0];
            var sizeimg =imagesize.size;

            var maximagesize = 2*1024*1024; //2MB

            var nameparttern = /^[A-Za-z]+$/;
    if(firstname.length < 4 || lastname.length < 4) {
      alert("firstname and lastname should be atleast 3 charcherts");
      return false;
    }
    else if(!firstname.match(nameparttern) || !lastname.match(nameparttern)) {
      alert("Firstname and lastname only contains letters");
      return false;
    }

    var emailparttn = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    if(!email.match(emailparttn)) {
      alert("Enter valid email address");
      return false;
    }

    if(mobile_number.length != 10) {
      alert("Enter valid phone number");
      return false;
    }
 

    var passwordparttn =/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&\-_*~])[A-Za-z\d@$!%*?&\-_*~]{8,}$/;
    if(!password.match(passwordparttn)){
        alert("Enter a valid password");
        return false;
    }

    var cityparttrn = /^[A-Za-z\s.'-]+$/;
    if(!city.match(cityparttrn)) {
        alert("Enter a valid city name");
        return false;
    }

    var zipcodeparttern = /^\d{6}$/;
    if(!zip.match(zipcodeparttern)) {
        alert("Enter a valid 6 digit zip code");
        return false;
    }

    if(sizeimg > maximagesize) {
      alert("Image size is too big");
      return false;
    }


    myFunction(event);

        }
    </script>
    <style>
.main-content{
   color:white;
   width:70%;
   margin-left:auto;
   margin-right:auto;
   display:grid;
   place-items:center;
   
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
                                <a href="#" class="sidebar-link">Register</a>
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
                        <h3 style="text-align:center; margin-top:100px;">Register</h3>
                    </div>
                    <div class="main-content">
                    <form class="row g-3" method="post" onsubmit="return validationForm(event)" enctype="multipart/form-data">
                    <div class="col-md-6">
                     <label for="inputname" class="form-label">First Name</label>
                     <input type="text" class="form-control" id="inputname" name="firstname" required>
                     </div>
                     <div class="col-md-6">
                     <label for="inputlast" class="form-label">Last Name</label>
                     <input type="text" class="form-control" id="inputlast"  name="lastname" required>
                     </div>
                     <div class="col-md-6">
                     <label for="inputEmail4" class="form-label">Email</label>
                     <input type="email" class="form-control" id="inputEmail4" name="email" required>
                     </div>
                     <div class="col-md-6">
                     <label for="inputphone" class="form-label">Mobile Number</label>
                     <input type="number" class="form-control" id="inputphone" name="number" required>
                     </div>
                  <div class="col-md-6">
                  <label for="inputCity" class="form-label">City</label>
                  <input type="text" class="form-control" id="inputCity" name="city" required>
                 </div>
                 <div class="col-md-4">
                 <label for="inputState" class="form-label">State</label>
                 <select id="inputState" class="form-select" name="state">
                 <option selected>Select One</option>
                   <option value="gujarat">Gujarat</option>
                   <option value="utterpradesh">Utter Pradesh</option>
                   <option value="arunachalpradesh">Arunachal Pradesh</option>
                   <option value="rajshthan">Rajshthan</option>
                   <option value="dehli">Dehli</option>
                   <option value="assam">Assam</option>
                     </select>
                      </div>
                   <div class="col-md-2">
                    <label for="inputZip" class="form-label">Zip</label>
                   <input type="text" class="form-control" id="inputZip" name="zip" required>
                </div>
                <div class="col-md-6">
                     <label for="inputdate" class="form-label">Date Of Birth</label>
                     <input type="date" class="form-control" id="inputdate" name="dob" required>
                     </div>
                     <div class="col-md-6">
                     <label for="inputimage" class="form-label">Upload profile picture</label>
                     <input type="file" class="form-control" id="imageinput"  name="image" accept=".jpg, .png, .jpeg" required>
                     </div>
                <div class="col-6">
                  <label for="inputPassword" class="form-label">Password</label>
                 <input type="password" class="form-control" id="inputpassword" name="password" required>
                 </div>
                 <div class="col-12">
              <div class="form-check">
              <input class="form-check-input" type="checkbox" id="gridCheck" required>
            <label class="form-check-label" for="gridCheck">
            I agree to the <a href="/terms">Terms and Conditions</a>
              </label>
             </div>
            </div>
         <div class="col-12">
          <button type="submit" class="btn btn-primary" name="submit">Register</button>
            </div>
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