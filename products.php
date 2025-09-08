<link rel="shortcut icon" href="img/ess_icon.png" type="image/x-icon" />
<?php
include("nav-bar.php");

$sel = "SELECT * FROM products";
$k = mysqli_query($connect, $sel);
$r = mysqli_num_rows($k);

// if(isset($_POST["btn"])){
//     $p_name= $_POST["vel"] ;
//     echo $p_name;
//     echo $r;
// }
$id = $_GET["id"];
$select = "SELECT * FROM products WHERE id='$id'";
$q = mysqli_query($connect, $select);
while ($row = mysqli_fetch_array($q)) {

    $p_name = $row["product_name"];
    $p_date = $row["product_date"];
    $op = $row["operating_system"];
    $sr = $row["storage_RAM"];
    $ss = $row["screen_size"];
    $pr = $row["processor"];
    $bt = $row["battery"];
    $cn = $row["company_name"];
    $img = $row["image"];
    $video = $row["video"];
    $ds = $row["description"];
}


// -------like------

$s1 = @$_SESSION['users'];
$seli1 = "SELECT * FROM library WHERE Email='$s1' ";
$test2 = mysqli_query($connect, $seli1);

if ($row22 = mysqli_fetch_array($test2)) {
    $id = $row22["id"];
    $ema = $row22["Email"];
    $product_n = $row22["products"];
}
if (empty($s1)) {
    if (isset($_POST["heart1"])) {

        $s2 = @$_SESSION['admin'];
        if (!empty($s2)) {


        ?>
            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            <div class="container mt-3">
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        You admin!
                    </div>
                </div>
            </div>
        <?php
        } else {
        ?>

            <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            <div class="container mt-3">
                <div class="alert alert-warning d-flex align-items-center" role="alert">
                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:">
                        <use xlink:href="#exclamation-triangle-fill" />
                    </svg>
                    <div>
                        Login first to like the products
                    </div>
                </div>
            </div>
            <?php
        }
    }
} else {
    $array = explode("/", @$product_n);
    if (isset($_POST["heart1"])) {

        $p_ = $product_n . "/" . $p_name;
        if (in_array($p_name, $array)) {
            $array2 = array();
            foreach ($array as $val) {


                array_push($array2, $val);
            }

            if (in_array($p_name, $array2)) {
                $p_2 = str_replace("/" . $p_name, "", $p_);
            ?>

            <?php
            }


            $upd = "UPDATE library SET products='$p_2' WHERE id='$id'";
            $result2 = mysqli_query($connect, $upd);
            ?>

        <?php
        } else {


            $upd = "UPDATE library SET products='$p_' WHERE id='$id'";
            $result2 = mysqli_query($connect, $upd);
        ?>

            <!-- <style>
                #heartC i {
                    color: #000;

                    /* cursor: pointer; */

                }
            </style> -->
<?php
        }
    }
}





// -----endlike------




?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>products</title>

    <link rel="stylesheet" href="allCss/myCss/myStyle.css">
    <link rel="stylesheet" href="allCss/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" integrity="sha384-PsH8R72JQ3SOdhVi3uxftmaW6Vc51MKb0q5P2rRUpPvrszuE4W1povHYgTpBfshb" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>

</head>
<style>
    .section1 {
        background: linear-gradient(to left, #a52a2a -11%, #ffffff 74%);
        color: #000;
        padding: 0;

    }

    .phoneName {

        font-family: Arial, Helvetica, sans-serif;
        background: linear-gradient(to top, #ffffff -100%, #990000 200%);
        color: #fff;
        height: 65px;
    }

    #heartC :hover {
        /* cursor: pointer; */
        color: #D70000;
    }
</style>

<body style=" background-color:#ecf0ff;">

    <!-- nav bar start-->
    <div>
        <?php

        ?>
    </div>

    <!-- nav bar end-->
    <form action="" method="POST">
        <?php
        //  $sel = "SELECT * FROM products WHERE product_name =$p_name ";
        //  $v = mysqli_query($connect , $sel);

        //  if(isset($_POST["btn"])){
        //  $p_name=$_POST[$p_name=$row["product_name"]];
        // echo $p_name;

        // if(isset($p_name)):
        //  }
        // if(isset($_POST["btn"])){
        //     $p_name= $_POST["zz"] ;
        //     }
        // 
        ?>

        <section class=" section1 container mt-3" style="padding:5px;">
            <div class="phoneName mb-3 pl-3 p-1">
                <p class="mt-1" style="text-shadow: 2px 2px 4px #000000; font-size: 230%;">
                    <?php
                    echo $p_name;
                    ?>

                </p>
            </div>

            <div class="row g-0">

                <div class="col-4 pl-4">

                    <?php

                    echo '<img src="img/' . $img . '" alt="No image ..... " style="width:90%;max-height: 600px">';

                    ?>


                    <!-- <img src="img/redmi9.jpg"  width="100%" alt=""> -->
                </div>

                <div class="col-8">
                    <div class="row align-items-start mt-3">
                        <div class="col">
                            <p>
                                <span style="font-size: 25px;">
                                    <i class="fas fa-calendar-day"></i>
                                    <?php

                                    echo $p_date;

                                    ?>
                                </span>
                            </p>

                            <p>
                                <span style="font-size: 25px;">
                                    <i class="fas fa-building"></i>
                                    <?php

                                    echo $cn;

                                    ?>
                                </span>
                            </p>

                            <p>
                                <span style="font-size: 25px;">
                                    <i class="fas fa-code"></i>
                                    <?php

                                    echo $op;

                                    ?>
                                </span>
                            </p>

                        </div>
                        <div class="col">
                            <?php
                            $seli3 = "SELECT products FROM library";
                            $test3 = mysqli_query($connect, $seli3);
                            $li = 0;
                            while ($row44 = mysqli_fetch_array($test3)) {

                                $product_nu = $row44["products"];

                                $arrayt = explode("/", @$product_nu);
                                if (in_array($p_name, $arrayt)) {
                                    $li++;
                            ?>
                                    <style>
                                        #heartz i {
                                            color: #D70000;

                                            /* cursor: pointer; */

                                        }
                                    </style>
                                <?php
                                } else {
                                ?>
                                    <style>
                                        #heartz i {
                                            color: #000;

                                            /* cursor: pointer; */

                                        }
                                    </style>
                            <?php
                                }
                            }

                            ?>
                        </div>
                        <div class="col">
                            <button type="submit" name="heart1" style="border: none; background: none;"><span id="heartz" style="font-size: 90px;"><i class="fas fa-heart"></i></span> </button>
                            <h2>
                                <?php echo "<b style='color:#D70000'>$li</b>"; ?>
                                <b>Likes</b>
                            </h2>
                        </div>
                    </div>
                    <br>










                    <div class="row align-items-start mt-5">
                        <div class="col">
                            <span style="font-size: 50px; ">
                                <i class="fas fa-mobile-alt"></i>
                            </span>
                            <p style="font-size: 25px;">
                                <?php

                                echo $ss;

                                ?>
                        </div>

                        <div class="col">
                            <span style="font-size: 50px;">
                                <i class="fas fa-memory"></i>
                            </span>
                            <p style="font-size: 25px;">
                                <?php

                                echo $sr;

                                ?>
                            </p>
                        </div>

                        <div class="col">
                            <span style="font-size: 50px;">
                                <i class="fas fa-microchip"></i>
                            </span>
                            <p style="font-size: 25px;">
                                <?php

                                echo $pr;

                                ?>
                            </p>
                        </div>

                        <div class="col">
                            <span style="font-size: 50px;">
                                <i class="fas fa-battery-full"></i>
                            </span>
                            <p style="font-size: 25px;">
                                <?php

                                echo $bt;

                                ?>
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </section><br><br>
        <div class="container" style="color:brown;">
            <h1 style="font-family: Candara;">
                <?php

                echo $ds;

                ?>

            </h1>
        </div><br><br>

        <form>
            <?php

            if ($video != null) :

            ?>
                <div class="row" style="margin-top: 20px;margin-bottom: 20px;">
                    <div class="col-md-12" align="center">
                        <iframe width="1200px" height="700px" src="<?php echo $video; ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>


                <!-- -----------  Start COMMENT-------------- -->

                <section class="container">
                    <div>
                        <form action="products.php" method="POST">
                            <h2 class="mt-5">Suggested products</h2>
                            <hr style="height:5px ;color: brown; opacity: 1;" width="150px">
                    </div>

                    <div class="row ">

                        <?php
                        $g = 1;
                        $select_kk = "SELECT * FROM products WHERE `test` = 'True' ORDER BY RAND() Limit 3";
                        $kk = mysqli_query($connect,  $select_kk);
                        while ($row = mysqli_fetch_array($kk)) {
                            $p_id = $row["id"];
                            $p_name = $row["product_name"];
                            $p_date = $row["product_date"];
                            $op = $row["operating_system"];
                            $sr = $row["storage_RAM"];
                            $ss = $row["screen_size"];
                            $pr = $row["processor"];
                            $bt = $row["battery"];
                            $img = $row["image"];
                            $ds = $row["description"];


                            $g++;



                        ?>


                            <div class="col-lg-4 col-md-6 col-sm-12 mb-3 ">
                                <div class="card" style="width: 18rem; padding:5px; ">
                                    <?php

                                    echo '<img src="img/' . $img . '" name="img" alt="No image ..... " style="width:100%;height:350px;">';

                                    ?>
                                    <div class="card-body">
                                        <!-- <label  name="zz" > </label> -->
                                        <b><label name="lab" id="<?php $g ?>"><?php echo $p_name; ?></label></p></b>
                                        <input type="hidden" id="<?php $g ?>" name="vel" value="<?php echo $p_name; ?>" />

                                        <!-- <h5 class="card-title" name="p_name">
                    <?php

                            // echo $p_name;

                    ?>
                </h5> -->
                                        <p class="card-text" name="ds">
                                            <?php

                                            echo substr($ds, 0, strpos($ds,  ".")) . '.';

                                            ?>
                                        </p>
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
                        ?>

        </form>

        </div>
        </section>


        <!-- -----------  END COMMENT-------------- -->


    <?php
            endif;
            include('footer.php');
    ?>

</body>

</html>