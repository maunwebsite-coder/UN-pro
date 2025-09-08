<?php
include("nav-bar.php");
$s1 = @$_SESSION['users'];
$select = "SELECT * FROM users WHERE Email='$s1' ";
$k = mysqli_query($connect, $select);

if ($row = mysqli_fetch_array($k)) {
    $u_name = $row["UserName"];
    $u_birthday = $row["Birthday"];
    $gender = $row["Gender"];
}
$sel1 = "SELECT * FROM library WHERE Email='$s1' ";
$test = mysqli_query($connect, $sel1);

$rowt = mysqli_fetch_array($test);
$up = 'img/' . @$rowt["image"];
$x5 = @$rowt["image"];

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
        margin-top: 20px;
        color: #1a202c;
        text-align: left;
        background-color: #e2e8f0;
    }

    .main-body {
        padding: 15px;
    }

    .card {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, .1), 0 1px 2px 0 rgba(0, 0, 0, .06);
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: .25rem;
    }

    .card-body {
        flex: 1 1 auto;
        min-height: 1px;
        padding: 1rem;
    }

    .gutters-sm {
        margin-right: -8px;
        margin-left: -8px;
    }

    .gutters-sm>.col,
    .gutters-sm>[class*=col-] {
        padding-right: 8px;
        padding-left: 8px;
    }

    .mb-3,
    .my-3 {
        margin-bottom: 1rem !important;
    }

    .bg-gray-300 {
        background-color: #e2e8f0;
    }

    .h-100 {
        height: 100% !important;
    }

    .shadow-none {
        box-shadow: none !important;
    }
</style>

<body>
    <div>
        <?php

        ?>
    </div>

    </h1>

    <div class="container ">
        <div class="main-body">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="main-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript:void(0)">User</a></li>
                    <li class="breadcrumb-item active" aria-current="page">User Profile</li>
                </ol>
            </nav>
            <!-- /Breadcrumb -->

            <div class="row gutters-sm">
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center text-center">

                                <?php
                                echo '<img src="img/' . $x5 . '" alt="No image ..... " style="width:350px;height: 350px;">';
                                // echo $x5;
                                ?>
                                <!-- $x5 -->
                                <div class="mt-3">
                                    <h4><?php echo $u_name; ?></h4>
                                    <p class="text-secondary mb-1"><?php echo $_SESSION['users']; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mt-3">

                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Full Name</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <?php echo $u_name; ?>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Email</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <?php echo $_SESSION['users']; ?>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Birthday</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <?php echo $u_birthday; ?>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-3">
                                    <h6 class="mb-0">Gender</h6>
                                </div>
                                <div class="col-sm-9 text-secondary">
                                    <?php echo $gender; ?>
                                </div>
                            </div>
                            <hr>


                            <div class="row">
                                <div class="col-sm-12">
                                    <a class="btn btn-info " href="Library2.php">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form action="" method="POST">
                        <section class="container " style="background-color:#ecf0ff; ">
                            <center>
                                <div class=" mt-2 p-2">
                                    <div class="row ">
                                        <div class="col-md-6 col-sm-6 ">
                                            <a href="" style="color: #2A2A2A; text-decoration: none;">
                                                <div>
                                                    <button type="submit" name="Fav" style="border: none; background-color :#ecf0ff; ">
                                                        <a class="nav-link active" aria-current="page" href="Library.php">
                                                            <i class="fas fa-heart" style="font-size: 100px; color: brown;"></i>
                                                        </a>
                                                        <!-- From data base -->
                                                        <br>
                                                        <h3> My Favourite</h3>
                                                </div>
                                            </a>
                                            </button>
                                        </div>
                                        <div class="col-md-6 col-sm-6 ">
                                            <a href="" style="color: #2A2A2A; text-decoration: none;">
                                                <div>
                                                    <a class="nav-link active" aria-current="page" href="index.php" name="home">
                                                        <i class="fas fa-home" style="font-size: 100px; color: brown;"></i>
                                                    </a>
                                                    <!-- From data base -->
                                                    <br>
                                                    <h3> Home</h3>

                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </center>
                        </section>
                    </form>
                </div>
                <div>
                    <form action="products.php" method="POST">

                </div>

                <div class="row ">

                    <?php


                    $seli1 = "SELECT * FROM library WHERE Email='$s1' ";
                    $test2 = mysqli_query($connect, $seli1);
                    if ($row22 = mysqli_fetch_array($test2)) {
                        $id = $row22["id"];
                        $ema = $row22["Email"];
                        $product_n = $row22["products"];
                    }
                    $f = false;
                    if (isset($_POST['Fav'])) {
                        $array = explode("/", @$product_n);
                    ?>
                        <div>
                            <h2 class="mt-5">My Favourite items</h2>
                            <hr style="height:5px ;color: brown; opacity: 1;" width="150px">
                        </div>
                        <?php
                        foreach ($array as $val) {

                            if ($f = true) {

                                $select = "SELECT * FROM products where product_name = '$val'";
                                $z = mysqli_query($connect, $select);

                                if ($row = mysqli_fetch_array($z)) {

                                    $p_id = $row["id"];
                                    $p_name = $row["product_name"];
                                    $img = $row["image"];
                                    $ds = $row["description"];






                        ?>


                                    <div class="col-lg-4 col-md-6 col-sm-12 mb-3 ">
                                        <div class="card" style="width: 18rem;">
                                            <?php

                                            echo '<img src="img/' . $img . '" name="img" alt="No image ..... " style="width:100%;height:350px;">';

                                            ?>
                                            <div class="card-body">
                                                <!-- <label  name="zz" > </label> -->
                                                <label name="lab" id="<?php $g ?>"><?php echo $p_name; ?></label></p>
                                                <input type="hidden" id="<?php $g ?>" name="vel" value="<?php echo $p_name; ?>" />

                                                <!-- <h5 class="card-title" name="p_name">
                    <?php

                                    // echo $p_name;

                    ?>
                </h5> -->
                                                <p class="card-text" name="ds">
                                                    <?php

                                                    echo $ds;

                                                    ?>
                                                </p>
                                                <a href="products.php ?id=<?php echo $row["id"]; ?>" class="btn mainButton" name="btn">
                                                    <h5> Go somewhere </h5>
                                                </a>
                                                <?php

                                                ?>
                                            </div>
                                        </div>
                                    </div>
                    <?php
                                    // var_dump($i%5);
                                }
                                $f = true;
                            }
                        }
                    }

                    ?>

                    </form>

                </div>
               



</body>

</html>