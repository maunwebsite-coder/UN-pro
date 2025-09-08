  <?php

  $connect = mysqli_connect("localhost", "root", "", "technology_association");
  ?>

  <!DOCTYPE html>
  <html>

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
    <center>
  </head>

  <body>

    <div>
      <?php
      include("nav-bar.php");
      ?>
    </div>
    <section class="container">
      <div class="row mt-5 ">
        <?php
        if (isset($_POST["search_button"])) {
          $str = $_POST["search_txt"];

          $select = "SELECT * FROM `products` WHERE  product_name Like '%$str%' or operating_system Like '%$str%' or company_name Like '%$str%' or product_type Like '%$str%' or processor Like '%$str%' ";
          $k = mysqli_query($connect, $select);
          while ($row = mysqli_fetch_array($k)) {
            $p_name = $row["product_name"];
            $p_id = $row["id"];
            $p_date = $row["product_date"];
            $op = $row["operating_system"];
            $sr = $row["storage_RAM"];
            $ss = $row["screen_size"];
            $pr = $row["processor"];
            $bt = $row["battery"];
            $img = $row["image"];
            $ds = $row["description"];


        ?>

            <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5">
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

                  if (isset($_POST["btn"])) {

                    header('Location: products.php');
                  }



                  ?>
                  <!-- <a href="products.php" class="btn mainButton"  name="btn" >Go somewhere</a> -->
                </div>
              </div>
            </div>



        <?php
          }
        }

        ?>
        </form>
      </div>
    </section>
    <?php include('scroll.php'); ?>
    <?php include('footer.php'); ?>
  </body>
  </center>

  </html>