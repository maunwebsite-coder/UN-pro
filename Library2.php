<?php
include("nav-bar.php");

$s1 = @$_SESSION['users'];
$select = "SELECT * FROM users WHERE Email='$s1' ";
$sel = "SELECT * FROM users";
$k = mysqli_query($connect, $select);

if ($row = mysqli_fetch_array($k)) {
    $id = $row["id"];
    $user_name = $row["UserName"];
    $u_birthday = $row["Birthday"];
    $gender = $row["Gender"];
    $email_u = $row["Email"];
}
if (isset($_POST['save'])) {
    $x1 = $_POST["user_name"];
    $x3 = $_POST["birth"];
    $x4 = @$_POST["gen"];




    $x5 =  @$_POST["u_img"];



    if (empty($x4)) {
        $x4 = $gender;
    }

    $update = "UPDATE  users set UserName = '$x1' , Birthday ='$x3'  , Gender ='$x4' WHERE id = '$id'";
    $result = mysqli_query($connect, $update);



    $sel1 = "SELECT * FROM library WHERE Email='$s1' ";
    $test = mysqli_query($connect, $sel1);

    $rowt = mysqli_fetch_array($test);
    $o1 = $rowt["image"];

    $target = "img/" . basename($_FILES['u_img']['name']);
    $file_name = @$_FILES['u_img']['name'];

    if (@$rowt["Email"] != $s1) {
        $insert = "INSERT INTO library (UserName , Email , image  ) VALUES ('$x1' , '$email_u' ,'$file_name')";
        $result1 = mysqli_query($connect, $insert);
    } else {
        if (empty($file_name)) {
            $file_name = $o1;
        }
        $upd = "UPDATE library SET UserName = '$x1', Email='$email_u' , image= '$file_name' WHERE Email='$email_u'";
        $result2 = mysqli_query($connect, $upd);
    }


    $names_str = serialize($names_arr);

    if (move_uploaded_file(@$_FILES['u_img']['tmp_name'], $target)) {

        echo "successed";
    } else {
        echo "failed";
    }



    header("location: Library.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Technology Association</title>
    <link rel="shortcut icon" href="img/ess_icon.png" type="image/x-icon" />

    <link rel="stylesheet" href="allCss/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
    <!-- swiper -->
    <link rel="stylesheet" href="allCss/myCss/myStyle.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.css" />
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <script src="https://unpkg.com/swiper/swiper-bundle.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

</head>
<style>
    body {
        background: #f7f7ff;
        margin-top: 20px;
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid transparent;
        border-radius: .25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), 0 2px 6px 0 rgb(206 206 238 / 54%);
    }

    .me-2 {
        margin-right: .5rem !important;
    }
</style>

<body>
    <div>
        <?php

        ?>
    </div>


    <br><br><br>
    <form action="Library2.php" method="POST" enctype="multipart/form-data">
        <div class="container">
            <div class="main-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex flex-column align-items-center text-center">
                                    <!-- <i class="fas fa-user-alt" style="font-size: 100px; border: solid 1px black; padding: 20px;"></i> -->

                                    <?php
                                    $sel2 = "SELECT * FROM library WHERE Email='$s1' ";
                                    $test2 = mysqli_query($connect, $sel2);

                                    $rowt2 = mysqli_fetch_array($test2);
                                    $r1 = @$rowt2["image"];
                                    echo '<img src="img/'.$r1.'" alt="No image ..... " style="width:350px;height: 350px;">';
                                    // echo '<img src="img/' . $r1 . '" alt="No image ..... " style="width:100%;height:100%">';
                                    ?>

                                    <input type="file" name="u_img" multiple value=<?php echo "<i class='far fa-edit mt-2'  style='width:18px;'  "; ?> /></li>
                                   
                                    <div class="mt-3">
                                        <h4><?php echo $user_name; ?></h4>
                                        <p class="text-secondary mb-1"><?php echo $_SESSION['users']; ?></p>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">

                                <div class="row mb-3">

                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Full Name</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" class="form-control" value="<?php echo $user_name; ?>" name="user_name">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Email</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" disabled class="form-control" value="<?php echo $_SESSION['users']; ?>">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Birthday</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="Date" class="form-control" value="<?php echo $u_birthday; ?>" name="birth">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Gender</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">

                                        <select class="form-select" aria-label="Default select example" name="gen">

                                            <option selected disabled value="<?php echo $gender; ?>"><?php echo $gender; ?></option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>

                                        </select>

                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <button type="submit" name="save" class="btn btn-primary px-4"><b>Save Changes</b></button>
                                    </div>
                                </div>
                            </div>
                        </div>
    </form>

</body>

</html>