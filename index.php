<?php
include("server.php");
$connect = mysqli_connect("localhost", "root", "", "technology_association");
$select = "SELECT * FROM products WHERE `test` = 'True' ORDER BY RAND() Limit 6";
$q = mysqli_query($connect, $select);


$se = "SELECT * FROM products WHERE `test` = 'True' Limit 4";
$a = mysqli_query($connect, $se);


$sele = "SELECT * FROM products WHERE company_name='Apple' ";
$v = mysqli_query($connect, $sele);
$row1 = mysqli_fetch_array($v);
$sel = "SELECT * FROM products WHERE company_name='samsung' ";
$h = mysqli_query($connect, $sel);
$row2 = mysqli_fetch_array($h);
$sef = "SELECT * FROM products WHERE company_name='huawei' ";
$li = mysqli_query($connect, $sef);
$row3 = mysqli_fetch_array($li);


$s1 = @$_SESSION['users'];
$s2 = @$_SESSION['admin'];
$select = "SELECT * FROM users WHERE Email='$s1' ";
$k = mysqli_query($connect, $select);
if ($row = mysqli_fetch_array($k)) {
  $u_name = $row["UserName"];
}

$select_admin = "SELECT * FROM admin WHERE Email='$s2' ";
$ad = mysqli_query($connect, $select_admin);
// if ($row_ad = mysqli_fetch_array($ad)) {
//   $u_name = @$row_ad["admin_name"];
// }

?>

<style>
  body {
    background-color: #a52a2a;
  }
</style>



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

<body>
  <header>
    <!-- ********************* nav bar start -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white navbarx ">
      <div class="container-fluid ">
        <a class="navbar-brand" href="index.php"><img src="img/ess_icon.png" width="30px" alt=""></a>
        <button class="navbar-toggler mainButton" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

          <ul class="navbar-nav me-auto mb-2 mb-lg-0 navItem">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="phones.php"><b>Phones</b></a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="Laptops.php"><b>Laptops</b></a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="watches.php"><b>Watches</b></a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="tablets.php"><b>Tablets</b></a>
            </li>
          </ul>
          <ul class="nav navbar-nav ">

            <?php
            if (isset($_SESSION['users']) or isset($_SESSION['admin'])) {
            ?>

              <li class="nav-item" style="padding-top: 3px;">

                <?php
                if (isset($_SESSION['admin'])) {

                ?>
                  <a href="Dashbord.php" style="text-decoration: none;">
                    <button type="submit" class="btn" name="Dash"><i class="fas fa-user-edit " style="font-size: 24px;"></i></button>
                  </a>
                  &nbsp;&nbsp;&nbsp;
                <?php
                }
                ?>
              </li>

              <li class="nav-item" style="padding-top: 3px;">

                <?php
                if (isset($_SESSION['users'])) {

                ?>
                  <a class="nav-link active mr-3" aria-current="page" href="Library.php"><b><?php echo $u_name; ?> &nbsp;<i class="fas fa-user"></i></b></a>
                <?php
                }
                ?>
              </li>
              <li class="nav-item" style="padding-top: 2px;">
                <form action="logout.php" method="POST">
                  <button type="submit" class="btn btn-danger " name="Logout"><b>Logout</b></button>
                </form>
              </li>



            <?php } else { ?>


              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="register.php"><b>Sign Up</b> <i class="fas fa-user-plus"></i></a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="login.php"><b>Login</b> <i class="fas fa-sign-in-alt"></i></a>
              </li>
          </ul>
        <?php } ?>
        </div>
      </div>
    </nav>
    <!-- ***************************** nav bar End -->
    <center>
      <div>
        <img src="img/backgroundMain2.png" alt="" width="100%" class=" mt-5">
        <h1 class="centered_text">Welcome to <span style="color: brown;">Technology</span> Association</h1>

        <!-- ***************************** Search Start -->

        <form class="d-flex mt-5 searchx responsive" action="search.php" method="POST">
          <input class="form-control me-2" type="search" name="search_txt" id="search_txt" placeholder="What are you looking for..." aria-label="Search" />
          <!-- <button class="btn mainButton" type="submit" name="search_button">  <a href="search.php" > Search </a></button> -->
          <input class="btn mainButton" type="submit" name="search_button" value="search" />
        </form>

        <!-- ***************************** Search End -->

      </div>
    </center>
  </header>

  <center>
    <section class="container">

      <form action="" method="POST">
        <div>
          <h2 class="mt-5">Popular Companies</h2>
          <hr style="height:5px ;color: brown; opacity: 1;" width="140px">
        </div>



        <div class="row container mt-5 mainItemsm">
          <div class="col-lg-4 col-md-6 col-sm-12 mb-4 m1 pt-3 ">
            <div>
              <a href="category.php ?id=<?php echo $row1["company_name"]; ?>" class="btn " name="Apple">
                <img src="img/AppleLogo1.png" width="50%" alt="Apple">
              </a>
            </div>
          </div>


          <div class="col-lg-4 col-md-6 col-sm-12 mb-3 m1 ">
            <div>
              <a href="category.php ?id=<?php echo $row3["company_name"]; ?>" class="btn " name="huawei">
                <input type="hidden" name='huawei' />
                <img src="img/huaweiLogo1.png" width="70%" alt="huawei">
              </a>
            </div>
          </div>


          <div class="col-lg-4 col-md-6 col-sm-12 mb-3 " style="padding-top: 70px;">
            <div>
              <a href="category.php ?id=<?php echo $row2["company_name"]; ?>" class="btn " name="smasung">
                <img src="img/samsungLogo1.png" width="80%" alt="smasung">
                <input type="hidden" name='smasung' />
              </a>
            </div>
          </div>
        </div>

      </form>



      <!-- <a href="category.php" ></a> -->



    </section>


    <section class="container">
      <div>
        <h2 class="mt-5">Latest Additions</h2>
        <hr style="height:5px ;color: brown; opacity: 1;" width="150px">
      </div>
      <!-- ***************************** slideList Started -->
      <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <?php
          $selectImg = "SELECT * FROM products";
          $sqlQ = mysqli_query($connect, $selectImg);
          $allImg = mysqli_fetch_all($sqlQ, MYSQLI_ASSOC);
          $arrayImg = array();
          foreach ($allImg as $oneImg) {
            $img = $oneImg['image'];
            $pr_n = $oneImg['product_name'];
            $le = $oneImg['id'];
            array_push($arrayImg, $img);
          }

          ?>

          <div class="carousel-item active">
            <?php
            $select8 = "SELECT id FROM products";
            $sql8 = mysqli_query($connect, $select8);
            if ($row99 = mysqli_fetch_array($sql8)) {


              $p_id = $row99["id"];
            ?>
              <a href="products.php ?id=<?php echo $p_id; ?>" name="btn">

                <img src="./img/<?php echo $arrayImg[0] ?>" class="d-block" alt="..." width="50% " height="75%">
              </a>
            <?php } ?>

          </div>

          <?php


          for ($i = 1; $i < count($arrayImg); $i++) { ?>

            <div class="carousel-item ">
              <?php
              if ($row99 = mysqli_fetch_array($sql8)) {
                $p_id = $row99["id"];
              ?>
                <a href="products.php ?id=<?php echo $p_id; ?>" name="btn">
                  <img src="./img/<?php echo $arrayImg[$i] ?>" alt="..." width="50%" height="75%">
                </a>
            </div>


        <?php }
            }

        ?>

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>

        <!-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button> -->
      </div>

      <!-- ***************************** slideList Ended -->
    </section>

    <!-- ********************** items Started -->

    <section class="container">
      <div>
        <form action="products.php" method="POST">
          <h2 class="mt-5">Random products</h2>
          <hr style="height:5px ;color: brown; opacity: 1;" width="150px">
      </div>

      <div class="row ">

        <?php
        $g = 1;
        $k = mysqli_query($connect, $select);
        while ($row = mysqli_fetch_array($q)) {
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
            <div class="card" style="width: 18rem; ">
              <?php

              echo '<img src="img/' . $img . '" name="img" alt="No image ..... " style="width:100%;height:350px;">';

              ?>
              <div class="card-body">
                <!-- <label  name="zz" > </label> -->
               <b> <label name="lab" id="<?php $g ?>"><?php echo $p_name; ?></label></p></b>
                <input type="hidden" id="<?php $g ?>" name="vel" value="<?php echo $p_name; ?>" />

                <!-- <h5 class="card-title" name="p_name">
                    <?php

                    // echo $p_name;

                    ?>
                </h5> -->
                <p class="card-text" name="ds" style="height: 200px;">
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


    <!-- ********************** items Ended -->
    <section style="background-color:#ecf0ff; ">
      <div class="container mt-5 p-5">
        <div class="row">
          <div class="col-md-3 col-sm-6">
            <div>
              <span style="font-size: 45px; color: #a52a2a;">
                <i class="fas fa-laptop"></i>
              </span>
              <h3>Quality products and great product information</h3>

            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div>
              <span style="font-size: 45px; color: brown;">
                <i class="far fa-clock"></i>
              </span>
              <h3>Saves you time and effort</h3>

            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div>
              <span style="font-size: 45px; color: brown;">
                <i class="far fa-thumbs-up"></i>
              </span>
              <?php
              $sel = "SELECT * FROM users";
              $z = mysqli_query($connect, $sel);
              $countu = 0;
              while ($row = mysqli_fetch_array($z)) {
                $countu++;
              }
              $countu--;
              ?>




              <h3>The number of users of the site <?php echo $countu; ?>+</h3>

              <p></p>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div>
              <span style="font-size: 45px; color: brown;">
                <i class="far fa-money-bill-alt"></i>
                <?php

                $sel2 = "SELECT * FROM products";
                $s = mysqli_query($connect, $sel2);
                $count1 = 0;
                while ($row = mysqli_fetch_array($s)) {
                  $count1++;
                }
                $count1--;
                ?>
              </span>
              <h3>The number of products on the site <?php echo $count1; ?>+</h3>
            </div>
          </div>
        </div>
      </div>
    </section>


  </center>

  <!-- ********************* footer start -->
  <?php include('footer.php'); ?>
  <!-- ***************************** footer End -->
</body>

</html