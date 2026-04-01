<?php
include 'connect.php';
 if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // $sql = "delete from blogs where Id = '$id'";
    // $result = mysqli_query($conn, $sql);
    // if(!$result) {
    //     die("Error :". mysqli_error($conn));
    // }
    // else {
    //     header("location : viewblog.php");
    //     exit;
    // }

    $sql = "delete from blogs where Id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if( $stmt->execute() ) {
        header("Location:viewblog.php");
        exit;
    }
    else {
        die("Error :" . $stmt->error);
    }

 }
?>
