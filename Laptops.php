<?php

$connect = mysqli_connect ("localhost" , "root" , "" , "technology_association");
$select = "SELECT * FROM products WHERE product_type='Laptops' " ;
$q = mysqli_query($connect , $select);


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

  <body>
  <style>
    body{
      background-color: #A5A7A7;
    }
  </style>
  
  <div>
      <?php 
          include("nav-bar.php");
      ?>
  </div>
  
  <!--A5A7A7-->
  <img src="img/laptops.jpg" alt="" width="100%" class = "mt-5" >
                <h1 class = "centered_text mt-5" style="font-size: 100px; color: #EEE8AA;">Phones</h1>
  
  <section class="container">
 
  <div class="row ">
              
              <?php
              
                            
                 
                 
                    while($row = mysqli_fetch_array ($q)){
                          $p_id = $row["id"] ;
                          $p_name= $row["product_name"] ;
                          $p_date= $row["product_date"] ;
                          $op= $row["operating_system"] ;
                          $sr= $row["storage_RAM"] ;
                          $ss= $row["screen_size"] ;
                          $pr= $row["processor"] ;
                          $bt= $row["battery"] ;
                          $img= $row["image"] ;
                          $ds= $row["description"];
                             
              ?>
              
              
              <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5 ">
                <div class="card" style="width: 18rem;">
                      <?php

                      echo '<img src="img/'.$img.'" name="img" alt="No image ..... " style="width:100%;height:350px;">';

                      ?>
                  <div class="card-body">
                    <!-- <label  name="zz" > </label> -->
                    <label name="lab" id="<?php $g ?>"  ><?php echo $p_name ; ?></label></p>
                    <input type="hidden" id="<?php $g ?>"  name="vel" value="<?php echo $p_name ; ?>"  />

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
                    <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn mainButton"  name="btn"     > <h5> Go somewhere </h5> </a>
                    <?php 
                    
                   if(isset($_POST["btn"])){

                    header('Location: products.php');
                   }

                    

                    ?>
                    <!-- <a href="products.php" class="btn mainButton"  name="btn" >Go somewhere</a> -->
                  </div>
                </div>
            </div>
            <?php
            // var_dump($i%5);
              }
              ?>
            </session>
            </form>