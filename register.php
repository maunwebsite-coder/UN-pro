<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="shortcut icon" href="img/ess_icon.png" type="image/x-icon" />

    <link rel="stylesheet" href="allCss/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
    <!-- swiper -->
    <link rel="stylesheet" href="allCss/myCss/myStyle.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
</head>
<style>

    *{
        margin: 0;
       
    }

    body{
        background-color:#ecf0ff;
    }

    .imgd{
        margin-top: 125px;
    }
    .loginText{
        font-size: 50px;
        color: brown;
    }

    .signupText{
        margin-top: 20px;
    }

    .signupText a{
        text-decoration: none;
    }

    .loginemText{
        margin-top: 50px;
    }
    .textboxE{
        width: 70%;
       
    }
    button{
        width: 150px;
    }

    .radioMaFe{
        color: brown;
        
    }
</style>
<body class="container">

<?php
include("server.php");
?>
    <center>
        <div class="imgd ">
            <a href="index.php"><img src="img/ess_icon.png" width="150px" alt=""></a>
            <b><p class="loginText">Create an account</p></b>
            <h5 class="signupText">Do you already have an account?<a href="login.php"> LogIn!</a></h5>
            <h5 class="loginemText">Or Create a new account</h5>
        </div>
        <div>
        <form action="register.php" method="POST">
       <b style="color: red; font-size: 20px;"><?php include ("errors.php")?></b>
           
            <div class="mt-4 textboxE">
                <input class="form-control form-control-lg" type="text" value="<?php echo @$_POST['UserName']?>" placeholder="UserName" aria-label=".form-control-lg example" name="UserName">           
            </div>
                
            <div class="mt-4 textboxE">
                <input class="form-control form-control-lg" type="email"  value="<?php echo @$_POST['Email']?>" placeholder="Email address" aria-label=".form-control-lg example"  name="Email">           
            </div>

            <div class="mt-4 textboxE">
                <input class="form-control form-control-lg" type="password" value="<?php echo @$_POST['Passwordtxt']?>" placeholder="Password" aria-label=".form-control-lg example"  name="Passwordtxt">           
            </div>

            <div class="mt-4 textboxE">
                <input class="form-control form-control-lg" type="password"  placeholder="Confirm Password" aria-label=".form-control-lg example"  name="RePassword">           
            </div>

            <div class="mt-4 textboxE">
                <input class="form-control form-control-lg" value="<?php echo @$_POST['Date']?>" type="date"  aria-label=".form-control-lg example"  name="Date">           
            </div>

            
            <div class="mt-4 radioMaFe" >
                <label class=""><input type="radio" name="GenderN" value="Male" > <b>Male</b> &nbsp;&nbsp;</label>
                <label class=""><input type="radio" name="GenderN" value="Female"> <b>Female</b></label>
            </div>



            


            <div class="mt-5">
                 <button type="submit" class="btn mainButton mb-3" name="Register"><b>Register</b></button>
            </div>

           
            </form>
        </div>

        
        
        
       
        
    </center>
</body>
</html>