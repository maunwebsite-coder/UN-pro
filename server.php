<?php
//   Connect to all Pages In my Projects:
session_start();
//  Connect to my Database :
$connect = mysqli_connect("localhost", "root", "", "technology_association");
// Variable Decerlaration :
$x1 = "";
$x2 = "";
$x3 = "";
$x4 = "";
$x5 = "";
$x6 = "";
$x7 = "";
// $gender = "";


$errors = array();
$_SESSION["success"] = "";
//  Collect Data Frome Form :
if (isset($_POST["Register"])) {
    $x1 = $_POST["UserName"];
    $x2 = $_POST["Email"];
    $x3 = $_POST["Passwordtxt"];
    $x4 = $_POST["RePassword"];
    $x5 = $_POST["Date"];
    $x6 = @$_POST["GenderN"];
    // $x7 = $_POST["Female"];
    $select_e = "SELECT Email FROM users";
    $se = mysqli_query($connect, $select_e);

    //  Validation :
    if (empty($x1)) {
        array_push($errors, "UserName is required");
    } elseif (empty($x2)) {
        array_push($errors, "email is required");
    } elseif (empty($x3)) {
        array_push($errors, "password is required");
    }
    // if (is_string($x3)){
    //     array_push ($errors , "Password Must have at least one number");
    // }
    elseif ($x3 != $x4) {
        array_push($errors, "Passwords Dont Match");
    } elseif (empty($x5)) {
        array_push($errors, "Date is required");
    }
    // if (empty($x6 and $x7)){
    //     array_push($errors , "Choose one");
    // }
    //  if(empty($x6))
    // {
    //  array_push($errors , "Gender is required");
    //  }
    elseif (empty($x6)) {
        array_push($errors, "Gender is required");
    } elseif (!empty($x2)) {
        while ($row_Se = mysqli_fetch_array($se)) {
            $em = $row_Se['Email'];
            if ($x2 == $em) {
                array_push($errors, "The Email is exiest");
            }
        }
    }
    //  Insert Data To Tables :
    elseif (count($errors) == 0) {


        $insert = "INSERT INTO users (UserName , Password , Birthday , Email , Gender) VALUES ('$x1' , '$x3' , '$x5' , '$x2' , '$x6' )";
        $insert_library = "INSERT INTO library (UserName , Email) VALUES ('$x1' , '$x2' )";

        $result = mysqli_query($connect, $insert);
        $result_library = mysqli_query($connect, $insert_library);

        $_SESSION["UserName"] = $x1;
        $_SESSION["success"] = "Register succefully";
        header("location: login.php");
    }
}



//    Login Page :

if (isset($_POST["LogIn"])) {
    $y1 = $_POST["Email"];
    $y2 = $_POST["Password"];

    if (empty($y1)) {
        array_push($errors, "Email is required");
    }


    $compare = "SELECT * FROM users WHERE Email = '$y1' and Password = '$y2' ";
    $compare2 = "SELECT * FROM admin WHERE email = '$y1' and password = '$y2' ";
    $result2 = mysqli_query($connect, $compare);
    $result3 = mysqli_query($connect, $compare2);

    if (@mysqli_num_rows($result2) == 1) {
        $_SESSION['users'] = $y1;
        header("location:index.php");
    } elseif (@mysqli_num_rows($result3) == 1) {
        $_SESSION['admin'] = $y2;
        header("location:index.php");
    } else {
        array_push($errors, "Email or password not correct");
    }
}//End if 1




//   $msg = "";
  
  // If upload button is clicked ...
//   if (isset($_POST['upload'])) {
  
//     $filename = $_FILES["uploadfile"]["name"];
//     $tempname = $_FILES["uploadfile"]["tmp_name"];    
//         $folder = "image/".$filename;
          
//     $db = mysqli_connect("localhost", "root", "", "photos");
  
//         // Get all the submitted data from the form
//         $sql = "INSERT INTO image (filename) VALUES ('$filename')";
  
//         // Execute query
//         mysqli_query($db, $sql);
          
//         // Now let's move the uploaded image into the folder: image
//         if (move_uploaded_file($tempname, $folder))  {
//             $msg = "Image uploaded successfully";
//         }else{
//             $msg = "Failed to upload image";
//       }
//       $result = mysqli_query($db, "SELECT * FROM image");
//   }
