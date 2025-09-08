<link rel="shortcut icon" href="img/ess_icon.png" type="image/x-icon" />
<?php
     include('nav-bar.php');
    $connect = mysqli_connect ("localhost" , "root" , "" , "technology_association");
    $id=$_GET["id"];
    
        $select = "SELECT * FROM products WHERE company_name = '$id'"    ;  
        $selecto = "SELECT * FROM products WHERE company_name = '$id'"    ;   
        $select1 = "SELECT * FROM products WHERE company_name = '$id'AND product_type='phones'"    ;    
        $select2 = "SELECT * FROM products WHERE company_name = '$id'AND product_type='Laptops'"  ;    
        $select3 = "SELECT * FROM products WHERE company_name = '$id'AND product_type='Watches'" ;    
        $select4 = "SELECT * FROM products WHERE company_name = '$id'AND product_type='Tablets'"  ;    
        
        $k = mysqli_query($connect , $select);
        $o = mysqli_query($connect , $selecto);
        $sel1=mysqli_query($connect , $select1);
        $sel2=mysqli_query($connect , $select2);
        $sel3=mysqli_query($connect , $select3);
        $sel4=mysqli_query($connect , $select4);
    
        if($row = mysqli_fetch_array ($k)){
        
            $cm= $row["company_name"];
        }
        
    ?>
    
    <!DOCTYPE html>
    <html lang="en">
    <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Shop and buy online</title>
            
    
            <link rel="stylesheet" href="allCss/css/bootstrap.css">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
            <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/css/bootstrap.min.css" integrity="sha384-PsH8R72JQ3SOdhVi3uxftmaW6Vc51MKb0q5P2rRUpPvrszuE4W1povHYgTpBfshb" crossorigin="anonymous">
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
            <link rel="stylesheet" href="allCss/myCss/myStyle.css">
            
            
        </head>
        <body>
            <header>
                
                <?php
                 
                  if($cm=="huawei"){
                ?>
                <style>
                    body{
                      background-color: #05659E;
                    }
                </style>

                  <div>
                    <img src="img/huawei-blue.jpg" alt="" width="100%" class = " mt-5 mb-3" >
                    <h1 class = "mainLeft_text" style="color: #fff"><?php echo $cm; ?></h1>                      
                  </div>

                  <?php
                  }
                  if($cm=="samsung"){
                ?>
                <style>
                    body{
                      background-color: #f0f0f0;
                    }
                </style>
                
                  <div>
                  
                    <img src="img/samsung_blue.jpg" alt="" width="100%" class = " mt-5 mb-3" >

                  </div> 
                  <?php
                  }
                  if($cm=="apple"){
                ?>
                  <div>
                    <img src="img/applewall.png" alt="" width="100%" class = " mt-5 mb-3" >
                    <h1  style="color: #fff;" class = "mainLeft_text"><?php echo $cm; ?></h1>                      
                  </div> 
                 <?php
                  }
                 ?>
                
                
            </header>
    
            <section  style="background-color:#ecf0ff; ">
                <center>
                <div class="container mt-3 p-5" >
                    <div class="row ">
                        <div class="col ">
                        <form action="" method="POST">
                                <button href="" style=" background-color: #ecf0ff; border: none; " name="phones">

                                    <div>
                                        <span style="font-size: 80px; color: #05659E; ">
                                        <i class="fas fa-mobile"></i>
                                        </span>
                                         <!-- From data base -->
                                        <h3> <?php 
    
                                  
                                          echo $cm; 
                                        ?>
                                        <br> Phones</h3>
                                    </div>
                                    
                                </button>
                               
                        </div>
                        <div class="col">
                            <button href="" style="background-color: #ecf0ff; border: none;" name="Laptops">
                                    <div>
                                        <span class="iLogo" style="font-size: 80px; color: #05659E;">
                                        <i class="fas fa-laptop"></i>
                                        </span>
                                        
                                        <h3 > <?php echo $cm; ?> <br> Labtops</h3>
                                    </div>
                                </button>
                        </div>
    
                        <div class="col">
                        <button href="" style="background-color: #ecf0ff; border: none;" name="Watches">
                                    <div>
                                        <span style="font-size: 80px; color: #05659E;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="85" fill="currentColor" class="bi bi-watch" viewBox="0 0 16 16">
                                            <path d="M8.5 5a.5.5 0 0 0-1 0v2.5H6a.5.5 0 0 0 0 1h2a.5.5 0 0 0 .5-.5V5z"/>
                                            <path d="M5.667 16C4.747 16 4 15.254 4 14.333v-1.86A5.985 5.985 0 0 1 2 8c0-1.777.772-3.374 2-4.472V1.667C4 .747 4.746 0 5.667 0h4.666C11.253 0 12 .746 12 1.667v1.86a5.99 5.99 0 0 1 1.918 3.48.502.502 0 0 1 .582.493v1a.5.5 0 0 1-.582.493A5.99 5.99 0 0 1 12 12.473v1.86c0 .92-.746 1.667-1.667 1.667H5.667zM13 8A5 5 0 1 0 3 8a5 5 0 0 0 10 0z"/>
                                        </svg>
                                        </span>
                                        
                                        <h3> <?php echo $cm; ?> <br> Watches</h3>
                                    </div>
                            </button>
                    </div>
    
                    <div class="col">
                    <button href="" style="background-color: #ecf0ff; border: none;" name="Tablets">
                            <div>
                                <span style="font-size: 80px; color: #05659E;">
                                <i class="fas fa-tablet"></i>
                                </span>
                                
                                <h3> <?php echo $cm; ?> <br> Tablets</h3>
                            </div>
                        </button>
                    </div>
                    
                    <div class="col">
                    <button style="background-color: #ecf0ff; border: none;" name="All_P">
                    <a href="#section1" style="text-decoration: none; color: #000;">
                            <div>
                                <span style="font-size: 80px; color: #05659E;">
                                  <i class="fas fa-align-justify"></i>
                                </span>
                                
                                <h3> <?php echo $cm; ?> <br>All Products</h3>
                            </div>
                      </a>
                        </button>
                    </div>
                    </form>
                    </div>
                </div>  
                </center>
            </section>
            
    
            <center>
            <section class="container">
     
     <div class="row ">
                 
           
          <?php
            if(isset($_POST["All_P"])){
                //@header('Location: category.php');
          ?>
               

               
               
          <?php 
             
            } 


              $va="true"; 
              if(isset($_POST["phones"])){
                $va="flase";
                while($row = mysqli_fetch_array ($sel1)){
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
                  $py= $row["product_type"];

                       
                 ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5" id="section1">
                  <div class="card" style="width: 18rem; background-color: #ecf0ff;">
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
                      <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn "style="background-color:#05659E; color: #fff; "  name="btn"     > <h5> Go somewhere </h5> </a>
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
              }
              
                      
                ?>




<?php
               
              if(isset($_POST["Laptops"])){
                $va="flase";
                while($row = mysqli_fetch_array ($sel2)){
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
                  $py= $row["product_type"];

                       
                 ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5 ">
                  <div class="card" style="width: 18rem; background-color: #ecf0ff;">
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
                      <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn " style="background-color:#05659E; color: #fff; "  name="btn"     > <h5> Go somewhere </h5> </a>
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
              }
              
                      
                ?>
                 <?php
               
              if(isset($_POST["Watches"])){
                $va="flase";
                while($row = mysqli_fetch_array ($sel3)){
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
                  $py= $row["product_type"];

                       
                 ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5 ">
                  <div class="card" style="width: 18rem; background-color: #ecf0ff;">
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
                      <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn " style="background-color:#05659E; color: #fff; "  name="btn"     > <h5> Go somewhere </h5> </a>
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
              }
              
                      
                ?>
                 <?php
               
              if(isset($_POST["Tablets"])){
                $va="flase";
                while($row = mysqli_fetch_array ($sel4)){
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
                  $py= $row["product_type"];

                       
                 ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5 ">
                  <div class="card" style="width: 18rem; background-color: #ecf0ff;">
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
                      <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn " style="background-color:#05659E; color: #fff;"  name="btn"     > <h5> Go somewhere </h5> </a>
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
              }
              
                      
                ?>


          <?php
              
              if($va=="true"){
                       while($row = mysqli_fetch_array ($o)){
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
                             $py= $row["product_type"];
                           
                           

                            
                                
            ?>
                 
                 
                 <div class="col-lg-4 col-md-6 col-sm-12 mb-3 mt-5 ">
                   <div class="card" style="width: 18rem; background-color: #ecf0ff;">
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
                       <a href="products.php ?id=<?php echo $row["id"] ;?>" class="btn " style="background-color:#05659E; color: #fff; "  name="btn"     > <h5> Go somewhere </h5> </a>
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
                } 
                 ?>


               </session>
            </center>
            
                  <!-- ********************* footer start -->
                  <?php include('footer.php'); ?>          
                <!-- ***************************** footer End -->
    
        </body>
    </html>