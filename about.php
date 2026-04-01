<?php
include 'connect.php';

if(!isset($_SESSION['firstname'])) {
   header("Location:login.php");
   exit;
}

$name = $_SESSION['firstname'];

$image = $_SESSION['image'] ? $_SESSION['image'] :'gotu.jpeg';
$sql = "select * from blogs";
$result = mysqli_query($conn, $sql);    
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
        .tags{
            color: white;
            text-align: left;
            
        }

        .custom-bullets {
            list-style-type: none; /* Remove default bullets */
            padding-left: 20px; /* Space to make room for custom bullets */
        }

        .custom-bullets li {
            position: relative; /* To position custom bullet */
            padding-left: 25px; /* Space for custom bullet */
        }

        .custom-bullets li::before {
            content: "•"; /* You can replace this with any symbol or image */
            position: absolute;
            left: 0; /* Position it on the left */
           font-size:20px; /* Adjust bullet size */
            color:rgb(255, 255, 255); /* Change bullet color */
        }
        .img{
            width:200px;
            height:200px;
            border:5px solid white;
            margin-left:5px;
            margin-bottom:5px;
            margin-top:5px;;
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
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#profile"
                        aria-expanded="false" aria-controls="profile">
                            <i class="fa-solid fa-list pe-2"></i>
                            <img src="upload/<?php echo "$image"; ?>" alt='User' width='30' height='30' class='rounded-circle'>
                            <?php echo $_SESSION['firstname']; ?>
                        </a>
                        <ul id="profile" class="siderbar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Settings</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Profile</a>
                            </li>
                            <li class="sidebar-item">
                                <hr class="dropdown-divider">
                            </li>
                            <li><div class="sidebar-divider"></div></li>
                            <li class="sidebar-item">
                                <a href="signout.php" class="sidebar-link">Sign out</a>
                            </li>
                        </ul>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#pages"
                            aria-expanded="false" aria-controls="pages">
                            <i class="fa-regular fa-file-lines pe-2"></i>
                            Pages
                        </a>
                        <ul id="pages" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="cmsportal.php" class="sidebar-link">Blogs</a>
                            </li>
                             <li class="sidebar-item">
                                <a href="about.php" class="sidebar-link">About</a>
                            </li>
                            <!-- <li class="sidebar-item">
                                <a href="#" class="sidebar-link">Crypto</a>
                            </li> --> 
                        </ul>
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#dashboard"
                            aria-expanded="false" aria-controls="dashboard">
                            <i class="fa-solid fa-sliders pe-2"></i>
                            Dashboard
                        </a>
                        <ul id="dashboard" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="uploadblog.php" class="sidebar-link">Upload the blog</a>
                            </li>
                            <li class="sidebar-item">
                                <a href="viewblog.php" class="sidebar-link">View the blog</a>
                            </li>
                        </ul>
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
                    <li class="sidebar-header">
                        Multi Level Nav
                    </li>
                    <li class="sidebar-item">
                        <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse" data-bs-target="#multi"
                            aria-expanded="false" aria-controls="multi">
                            <i class="fa-solid fa-share-nodes pe-2"></i>
                            Multi Level
                        </a>
                        <ul id="multi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                            <li class="sidebar-item">
                                <a href="#" class="sidebar-link collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#multi-two" aria-expanded="false" aria-controls="multi-two">
                                    Two Links
                                </a>
                                <ul id="multi-two" class="sidebar-dropdown list-unstyled collapse">
                                    <li class="sidebar-item">
                                        <a href="#" class="sidebar-link">Link 1</a>
                                    </li>
                                    <li class="sidebar-item">
                                        <a href="#" class="sidebar-link">Link 2</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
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
                    <div class="user-blogs">
                    <h2 style="text-align:center; color:white; margin-top:40px;">About</h2>
                   <p style="text-align:left; color:white; margin-top:40px;">Welcome to Contentify, the platform designed
                         to simplify website creation and management. Whether you’re
                         a business owner, blogger, or developer, our CMS empowers
                         you to build and maintain stunning websites without
                         the need for coding. With intuitive drag-and-drop features,
                         customizable templates, and powerful integrations,
                         we make it easy for you to focus on what matters most:
                         your content. Founded on the belief that managing a 
                         website should be hassle-free, our mission is to provide a
                        flexible, user-friendly platform that helps you grow 
                        your online presence. Join our community today and
                        take your website to the next level with Contentify.</p><br>
                        <ul class="custom-bullets">
                      <li> <h5 class="tags">home page:  <a href="http://localhost/CMS_PROJECT/index.php" class="links">localhost/home_page</a></h5> </li>
                      <li> <h5 class="tags">public blog:  <a href="http://localhost/CMS_PROJECT/cmsportal.php" class="links">localhost/blogs</a></h5> </li> 
                        <!-- <h5 class="tags">upload blog:  <a href="http://localhost/CMS_PROJECT/uploadblog.php" class="links">localhost/upload_blog</a></h5> -->
                         </ul>
                            <h4 style="text-align:left; color:white; margin-top:40px;">Some Screenshot of website</h4>
                            <img src="upload/Screenshot (19).png" class="img">
                            <img src="upload/Screenshot (20).png" class="img">
                            <img src="upload/Screenshot (21).png" class="img">
                            <img src="upload/Screenshot (22).png" class="img">
                            <img src="upload/Screenshot (24).png" class="img">
                       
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