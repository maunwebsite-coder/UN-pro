<?php
include('nav-bar.php');
$select = "SELECT * FROM users";
$q = mysqli_query($connect, $select);

//Admin Can Add Users :
if (isset($_POST["add-users"])) {
    $t1 = $_POST["id1"];
    $t2 = $_POST["id2"];
    $t3 = $_POST["id3"];
    $t4 = $_POST["id4"];
    $t5 = $_POST["id5"];
    $t6 = @$_POST["id6"];
    //   ---------errors--------

    $errors = array();
    $idU = "SELECT 'id' FROM users WHERE id = $t1";
    if (!empty($t5)) {

        // while($ku < mysqli_fetch_array ($k).length()){
        //     echo  $ku;
        // }

        // -------------------------------------------
        $eu = "SELECT 'Email' FROM users WHERE Email = $t5";
        $eus = strpos($eu, $t5);
        $ess = substr($eu, $eus);

        $sa = "SELECT * FROM users";
        $k = mysqli_query($connect, $sa);

        while ($ku = @mysqli_fetch_array($k)) {
            $hj[] = $ku['Email'];
        }
        // $sas = strpos($hj , $t5);
        // $daa = substr($hj , $sas);
    }

    // print_r($hj);
    // echo var_dump($daa);


    if (!empty($t1)) {
        $r = mysqli_query($connect, $idU);
        $ru = @mysqli_fetch_array($r);
    }



    // if(mysqli_num_rows($eu)) {
    //     array_push($errors , 'This email is already being used');
    // }

    if (empty($t1)) {
        array_push($errors, "ID is required");
    } elseif (!is_null($ru)) {
        array_push($errors, "The ID is exiest");
    } elseif (empty($t2)) {
        array_push($errors, "UserName is required");
    } elseif (empty($t3)) {
        array_push($errors, "Password is required");
    } elseif (empty($t4)) {
        array_push($errors, "Birthday is required");
    } elseif (empty($t5)) {
        array_push($errors, "Email is required");
    }
    // elseif (!is_null($ku)){
    //     array_push($errors , "The Email is exiest");
    // }
    elseif (!empty($t5)) {

        if (!in_array($ess, $hj)) {
            $insert = "INSERT INTO users (id , UserName, Password , Birthday , Email , Gender) VALUES (
            '$t1' , '$t2' , '$t3' , '$t4' , '$t5' , '$t6')";

            $res = mysqli_query($connect, $insert);
            header('Location: Dashbord.php');
        } else {
            array_push($errors, 'This email is already being used');
        }

        
    }
}

//Admin Can Delete Users :

$d1 = "";
$d2 = "";
$d3 = "";
$d4 = "";
$d5 = "";
$d6 = "";

if (isset($_POST["id1"])) {
    $d1 = $_POST["id1"];
}
if (isset($_POST["id2"])) {
    $d2 = $_POST["id2"];
}
if (isset($_POST["id3"])) {
    $d3 = $_POST["id3"];
}
if (isset($_POST["id4"])) {
    $d4 = $_POST["id4"];
}
if (isset($_POST["id5"])) {
    $d5 = $_POST["id5"];
}
if (isset($_POST["id6"])) {
    $d6 = $_POST["id6"];
}

$delete = "";
$del_library = "";
if (isset($_POST["delete-users"])) {
    $delete = "DELETE FROM users WHERE id = $d1";
    $res_dele = mysqli_query($connect, $delete);

    $sel_libr = "SELECT * FROM library ";
    $library_query = mysqli_query($connect, $sel_libr);
    while ($rowz = mysqli_fetch_array($library_query)) {
        $id_lib = $rowz['id'];
        $e_lib = $rowz['Email'];

        if ($d5 ==  $e_lib) {
            echo "a7aaa";
            $del_library = "DELETE  FROM library WHERE id = $id_lib";
            $library_dele = mysqli_query($connect, $del_library);
        }
    }
    header('Location: Dashbord.php');

}


//Admin Can Modify Users :

$m1 = "";
$m2 = "";
$m3 = "";
$m4 = "";
$m5 = "";
$m6 = "";

if (isset($_POST["id1"])) {
    $m1 = $_POST["id1"];
}

if (isset($_POST["id2"])) {
    $m2 = $_POST["id2"];
}

if (isset($_POST["id3"])) {
    $m3 = $_POST["id3"];
}
if (isset($_POST["id4"])) {
    $m4 = $_POST["id4"];
}
if (isset($_POST["id5"])) {
    $m5 = $_POST["id5"];
}

if (isset($_POST["id6"])) {
    $m6 = $_POST["id6"];
}

$modify = "";
if (isset($_POST["modify-users"])) {
    $modify = "UPDATE users SET UserName = '$m2' , Password = '$m3' , Birthday = '$m4' , email = '$m5'  , Gender ='$m6' WHERE id = '$m1'";
    mysqli_query($connect, $modify);
    header('Location: Dashbord.php');
}


// admin can search :

$sr1 = "";
$sr2 = "";
$sr3 = "";
$sr4 = "";
$sr5 = "";
$sr6 = "";
if (isset($_POST["id1"])) {
    $sr1 = $_POST["id1"];
}
if (isset($_POST["id2"])) {
    $sr2 = $_POST["id2"];
}
if (isset($_POST["id3"])) {
    $sr3 = $_POST["id3"];
}
if (isset($_POST["id4"])) {
    $sr4 = $_POST["id4"];
}
if (isset($_POST["id5"])) {
    $sr5 = $_POST["id5"];
}
if (isset($_POST["id6"])) {
    $sr6 = $_POST["id6"];
}
if (isset($_POST["search"])) {
    $search =  "SELECT * FROM users WHERE id LIKE '$sr1' OR UserName LIKE '$sr2' OR Email LIKE '$sr5'";
    mysqli_query($connect, $search);
    header('Location: Dashbord.php');
}



// -----------------Products-----------------

$products = "SELECT * FROM products";
$y = mysqli_query($connect, $products);
$u = mysqli_query($connect, $products);
while ($row_p = mysqli_fetch_array($u)) {
    $im = $row_p["image"];
}
//Admin Can Add Products :
if (isset($_POST["add-product"])) {
    $a1 = $_POST["p1"];
    $a2 = $_POST["p2"];
    $a3 = @$_POST["p3"];
    $a4 = $_POST["p4"];
    $a5 = $_POST["p5"];
    $a6 = $_POST["p6"];
    $a7 = $_POST["p7"];
    $a8 = $_POST["p8"];
    $a9 = $_POST["p9"];
    $a10 = $_POST["p10"];
    $a11 = $_POST["p11"];
    $a12 = $_POST["p12"];
    $a13 = $_POST["p13"];
    $a14 = $_POST["p14"];
    if (!empty($a1)) {
        $idP = "SELECT 'id' FROM products WHERE id = $a1";
        $z = mysqli_query($connect, $idP);
        $ss = @mysqli_fetch_array($z);
    }
    $errors = array();

    if (empty($a1)) {
        array_push($errors, "ID is required");
    } elseif (!is_null($ss)) {
        array_push($errors, "The ID is exiest");
    } elseif (empty($a2)) {
        array_push($errors, "Product Name is required");
    } elseif (empty($a3)) {
        array_push($errors, "Company Name is required");
    } elseif (empty($a4)) {
        array_push($errors, "Product Date is required");
    } elseif (empty($a5)) {
        array_push($errors, "Operating System is required");
    } elseif (empty($a6)) {
        array_push($errors, "Storage/RAM is required");
    } elseif (empty($a7)) {
        array_push($errors, "Screen Size is required");
    } elseif (empty($a8)) {
        array_push($errors, "Processor is required");
    } elseif (empty($a9)) {
        array_push($errors, "Battery is required");
    } elseif (empty($a10)) {
        array_push($errors, "Image is required");
    } elseif (empty($a11)) {
        array_push($errors, "Video is required");
    } elseif (empty($a12)) {
        array_push($errors, "Description is required");
    } elseif (empty($a13)) {
        array_push($errors, "Product type is required");
    } elseif (empty($a14)) {
        array_push($errors, "Test type is required");
    } else {
        $ins = "INSERT INTO products (id , product_name, company_name , product_date , operating_system , storage_RAM , screen_size , processor , battery , image , video , description , product_type , test) 
    VALUES ( '$a1' , '$a2' , '$a3' , '$a4' , '$a5' , '$a6' , '$a7' , '$a8' , '$a9' , '$a10' , '$a11' , '$a12' , '$a13' , '$a14' )";

        $res = mysqli_query($connect, $ins);
        header('Location: Dashbord.php');
    }
}

//   ---------errors--------



//Admin Can Delete Users :

$dp1 = "";
$dp2 = "";
$dp3 = "";
$dp4 = "";
$dp5 = "";
$dp6 = "";
$dp7 = "";
$dp8 = "";
$dp9 = "";
$dp10 = "";
$dp11 = "";
$dp12 = "";
$dp13 = "";
$dp14 = "";

if (isset($_POST["p1"])) {
    $dp1 = $_POST["p1"];
}
if (isset($_POST["p2"])) {
    $dp2 = $_POST["p2"];
}
if (isset($_POST["p3"])) {
    $dp3 = $_POST["p3"];
}
if (isset($_POST["p4"])) {
    $dp4 = $_POST["p4"];
}
if (isset($_POST["p5"])) {
    $dp5 = $_POST["p5"];
}
if (isset($_POST["p6"])) {
    $dp6 = $_POST["p6"];
}
if (isset($_POST["p7"])) {
    $dp7 = $_POST["p7"];
}
if (isset($_POST["p8"])) {
    $dp8 = $_POST["p8"];
}
if (isset($_POST["p9"])) {
    $dp9 = $_POST["p9"];
}
if (isset($_POST["p10"])) {
    $dp10 = $_POST["p10"];
}
if (isset($_POST["p11"])) {
    $dp11 = $_POST["p11"];
}
if (isset($_POST["p12"])) {
    $dp12 = $_POST["p12"];
}
if (isset($_POST["p13"])) {
    $dp13 = $_POST["p13"];
}
if (isset($_POST["p14"])) {
    $dp14 = $_POST["p14"];
}

$del = "";
if (isset($_POST["delete-product"])) {
    $del = "DELETE FROM products WHERE id = $dp1";
    $res_del = mysqli_query($connect, $del);

    header('Location: Dashbord.php');
}
//Admin Can Modify product :

$mp1 = "";
$mp2 = "";
$mp3 = "";
$mp4 = "";
$mp5 = "";
$mp6 = "";
$mp7 = "";
$mp8 = "";
$mp9 = "";
$mp10 = "";
$mp11 = "";
$mp12 = "";
$mp13 = "";
$mp14 = "";

if (isset($_POST["p1"])) {
    $mp1 = $_POST["p1"];
}

if (isset($_POST["p2"])) {
    $mp2 = $_POST["p2"];
}

if (isset($_POST["p3"])) {
    $mp3 = $_POST["p3"];
}
if (isset($_POST["p4"])) {
    $mp4 = $_POST["p4"];
}
if (isset($_POST["p5"])) {
    $mp5 = $_POST["p5"];
}

if (isset($_POST["p6"])) {
    $mp6 = $_POST["p6"];
}

if (isset($_POST["p7"])) {
    $mp7 = $_POST["p7"];
}

if (isset($_POST["p8"])) {
    $mp8 = $_POST["p8"];
}

if (isset($_POST["p9"])) {
    $mp9 = $_POST["p9"];
}

if (isset($_POST["p10"])) {
    $mp10 = $_POST["p10"];
    if (empty($mp10)) {
        if (isset($_POST["modify-product"])) {
            $same_img = "SELECT image FROM products WHERE id = $mp1";
            $hi = mysqli_query($connect, $same_img);
            $ss2 = @mysqli_fetch_array($hi);
            $mp10 = @$ss2["image"];
        }
    }
}

if (isset($_POST["p11"])) {
    $mp11 = $_POST["p11"];
}
if (isset($_POST["p12"])) {
    $mp12 = $_POST["p12"];
}
if (isset($_POST["p13"])) {
    $mp13 = $_POST["p13"];
}
if (isset($_POST["p14"])) {
    $mp14 = $_POST["p14"];
}

$modi = "";
if (isset($_POST["modify-product"])) {
    $modi = "UPDATE products SET product_name = '$mp2' , company_name = '$mp3' , product_date = '$mp4' , operating_system = '$mp5'  , storage_RAM ='$mp6' , screen_size ='$mp7'
       , processor ='$mp8' , battery ='$mp9' , image ='$mp10' ,  video ='$mp11' ,  description ='$mp12' , product_type ='$mp13' , test ='$mp14' WHERE id = '$mp1'";
    mysqli_query($connect, $modi);
    header('Location: Dashbord.php');
}
if (isset($_POST['Clear_Data'])) {
    header('Location: Dashbord.php');
}

// ---------Users error-----------




?>

<!-- <form action="" method="POST" enctype="multipart/form-data">
<p> Upload Your Cv :</p>
<input type="file" name="jordan" accept=".pdf , .docx" > -->


</form>




<!DOCTYPE html>
<html>

<head>

    <title>Multiple Image Upload</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link rel="stylesheet" href="allCss/myCss/myStyle.css">
    <link rel="stylesheet" href="allCss/css/bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#id7").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#tb tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
                $("#tb tr:first").show();
            });
        });
    </script>

    <!-- -------- search to products -------- -->
    <script>
        $(document).ready(function() {
            $("#s1").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#tbp tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
                $("#tbp tr:first").show();
            });
        });
    </script>

</head>

<style>
    body {
        background-color: #7FB3D5;
    }
</style>

<body>

    <center>

        <div class="container mt-5 ">
            <br>
            <h2>----------------------- Users Dashbord -----------------------</h2>
            <div>
                <form action="" method="POST">

                    <div class="row container mt-5 mainItemsm">
                        <div class="col-lg-6 col-md-6 col-sm-12 mb-4 m1 pt-3 ">
                            <div>

                                <div class="input-group mb-3">
                                    <input type="number" id="id1" name="id1" value="<?php echo @$_POST['id1']; ?>" placeholder="ID" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>

                                <div class="input-group mb-3">
                                    <input type="text" id="id2" name="id2" value="<?php echo @$_POST['id2']; ?>" placeholder="UserName" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>

                                <div class="input-group mb-3">
                                    <input type="password" id="id3" name="id3" value="<?php echo @$_POST['id3']; ?>" placeholder="Password" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>


                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-12 mb-4 m1 pt-3 ">
                            <div>

                                <div class="input-group mb-3">
                                    <span class="input-group-text" id="inputGroup-sizing-default">Birthday : </span>
                                    <input type="date" id="id4" name="id4" value="<?php echo @$_POST['id4']; ?>" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>


                                <div class="input-group mb-3">
                                    <input type="email" id="id5" name="id5" value="<?php echo @$_POST['id5']; ?>" placeholder="Email" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                                </div>

                                <div>
                                    <select class="form-select" aria-label="Default select example" name="id6" id="id6">
                                        <option selected disabled>select gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>

                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php
                    if (isset($_POST["add-users"])) {

                        include("errors.php");
                    }
                    ?>
            </div>




            <!-- <label for="">Gender :</label> <br>
                    <label class=""><input type="radio"  id="id6"  name="id6" value="Male" > <b>Male</b> &nbsp;&nbsp;</label>
                    <label class=""><input type="radio"  id="id6"  name="id6" value="Female"> <b>Female</b></label> -->

            <div class="mb-4">
                <input type="submit" value="add-users" name="add-users" class="btn bg-dark" style="color : #fff;">
                <input type="submit" value="delete-users" name="delete-users" class="btn bg-dark" style="color : #fff;">
                <input type="submit" value="modify-users" name="modify-users" class="btn bg-dark" style="color : #fff;">
                <input type="submit" value="Clear-Data" name="Clear-Data" class="btn bg-dark" style="color : #fff;">
            </div>

            <div class="input-group mb-3" style=" width: 50%;">
                <input type="text" id="id7" name="id7" placeholder="Search" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
            </div>





            <table border="2" class="table table-striped table-dark " id="tb">
                <tr>
                    <th>id</th>
                    <th>UserName</th>
                    <th>Password</th>
                    <th>Birthday</th>
                    <th>email</th>
                    <th>Gender</th>
                </tr>

                <?php

                while ($row = mysqli_fetch_array($q)) {
                    echo "<tr>";
                    echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row["UserName"] . "</td>";
                    echo "<td>" . $row["Password"] . "</td>";
                    echo "<td>" . $row["Birthday"] . "</td>";
                    echo "<td>" . $row["Email"] . "</td>";
                    echo "<td>" . $row["Gender"] . "</td>";

                    echo "</tr>";
                }



                ?>

            </table><br><br>
        </div>
        </form>

        <h2>----------------------- Product Dashbord -----------------------</h2>
        <center></center>
        <form action="" method="POST">

            <div class="row container mt-5 ">
                <div class="col-lg-6 col-md-6 col-sm-12 mb-4 m1 pt-3 ">
                    <div>

                        <div class="input-group mb-3">
                            <input type="number" id="p1" name="p1" value="<?php echo @$_POST['p1']; ?>" placeholder="ID" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="p2" name="p2" value="<?php echo @$_POST['p2']; ?>" placeholder="Product Name" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <select class="form-select" aria-label="Default select example" name="p3" id="p3">
                                <option selected disabled>Companie Name</option>
                                <option value="apple">apple</option>
                                <option value="samsung">samsung</option>
                                <option value="huawei">huawei</option>

                            </select>
                        </div>

                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">Prodect Date :</span>
                            <input type="month" id="p4" name="p4" value="<?php echo @$_POST['p4']; ?>" placeholder="Product Date" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="p5" name="p5" value="<?php echo @$_POST['p5']; ?>" placeholder="Operating System" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="p6" name="p6" value="<?php echo @$_POST['p6']; ?>" placeholder="Storge / RAM" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <select class="form-select" aria-label="Default select example" name="p13" id="p13">
                                <option selected disabled>Product type</option>
                                <option value="phones">phones</option>
                                <option value="Laptops">Laptops</option>
                                <option value="Watches">Watches</option>
                                <option value="Tablets">Tablets</option>

                            </select>
                        </div>



                    </div>
                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 mb-4 m1 pt-3 ">
                    <div>

                        <div class="input-group mb-3">
                            <input type="text" id="p7" name="p7" value="<?php echo @$_POST['p4']; ?>" placeholder="Screen Size" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="p8" name="p8" value="<?php echo @$_POST['p8']; ?>" placeholder="Processor" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <div class="input-group mb-3">
                            <input type="text" id="p9" name="p9" value="<?php echo @$_POST['p9']; ?>" placeholder="Battery" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>



                        <div class="input-group mb-3">
                            <input type="file" id="p10" name="p10" class="form-control" multiple />
                        </div>


                        <div class="input-group mb-3">
                            <input type="text" id="p11" name="p11" value="<?php echo @$_POST['p11']; ?>" placeholder="Video" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        </div>

                        <!-- <div class="input-group mb-3" enctype="multipart/form-data">
                                <input type="file" id="p11" name="p11" class="form-control" multiple/>
                            </div> -->


                        <div class="input-group mb-3">
                            <input type="text" id="p12" name="p12" value="<?php echo @$_POST['p12']; ?>" placeholder="Descrption" class="form-control" multiple />
                        </div>

                        <div class="input-group mb-3">
                            <select class="form-select" aria-label="Default select example" name="p14" id="p14">
                                <option selected disabled>test type</option>
                                <option value="false">false</option>
                                <option value="True">True</option>

                            </select>
                        </div>

                    </div>
                </div>
            </div>

            <?php
            if (isset($_POST["add-product"])) {

                include("errors.php");
            }
            ?>
            </div>




            <!-- <label for="">Gender :</label> <br>
                <label class=""><input type="radio"  id="id6"  name="id6" value="Male" > <b>Male</b> &nbsp;&nbsp;</label>
                <label class=""><input type="radio"  id="id6"  name="id6" value="Female"> <b>Female</b></label> -->
            <!-- 
                <div class= "mb-4">
                <input type="submit" value="add-users" name="add-users"  class="btn bg-dark" style = "color : #fff;" >
                <input type="submit" value="delete-users" name = "delete-users" class="btn bg-dark" style = "color : #fff;">
                <input type="submit" value="modify-users" name = "modify-users" class="btn bg-dark" style = "color : #fff;" >
                </div>

 -->


            <div class="container">
                <form action="" method="POST">


                    <div class="mb-4">
                        <input type="submit" value="add-product" name="add-product" class="btn bg-dark" style="color : #fff;">
                        <input type="submit" value="delete-product" name="delete-product" class="btn bg-dark" style="color : #fff;">
                        <input type="submit" value="modify-product" name="modify-product" class="btn bg-dark" style="color : #fff;">
                        <input type="submit" value="Clear-Data" name="Clear_Data" class="btn bg-dark" style="color : #fff;">
                    </div>


                    <div class="input-group mb-3" style=" width: 50%;">
                        <input type="text" id="s1" name="s1" placeholder="Search" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                    </div>
            </div>

            <div class="container-fluid">

                <table class="table table-striped container table-dark" border="2" id="tbp">
                    <tr>
                        <th>id</th>
                        <th>product_name</th>
                        <th>company_name</th>
                        <th>product_date</th>
                        <th>operating_system</th>
                        <th>storage_RAM</th>
                        <th>screen_size</th>
                        <th>processor</th>
                        <th>battery</th>
                        <th>image</th>
                        <th>vidio</th>
                        <th>description</th>
                        <th>product_type</th>
                        <th>test</th>
                    </tr>

                    <?php

                    while ($row = mysqli_fetch_array($y)) {
                        echo "<tr>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["product_name"] . "</td>";
                        echo "<td>" . $row["company_name"] . "</td>";
                        echo "<td>" . $row["product_date"] . "</td>";
                        echo "<td>" . $row["operating_system"] . "</td>";
                        echo "<td>" . $row["storage_RAM"] . "</td>";
                        echo "<td>" . $row["screen_size"] . "</td>";
                        echo "<td>" . $row["processor"] . "</td>";
                        echo "<td>" . $row["battery"] . "</td>";
                        echo "<td>" . $row["image"] . "</td>";
                        echo "<td>" . $row["video"] . "</td>";
                        echo "<td>" . $row["description"] . "</td>";
                        echo "<td>" . $row["product_type"] . "</td>";
                        echo "<td>" . $row["test"] . "</td>";
                        echo "</tr>";
                    }

                    ?>
        </form>
        </div>

    </center>


    <script>
        var show = document.getElementById("tb");
        for (var x = 1; x < show.rows.length; x++) {
            show.rows[x].onclick = function() {
                document.getElementById("id1").value = this.cells[0].innerHTML;
                document.getElementById("id2").value = this.cells[1].innerHTML;
                document.getElementById("id3").value = this.cells[2].innerHTML;
                document.getElementById("id4").value = this.cells[3].innerHTML;
                document.getElementById("id5").value = this.cells[4].innerHTML;
                document.getElementById("id6").value = this.cells[5].innerHTML;
            }
        }
    </script>

    <!-- ----- product script ---- -->

    <script>
        var show = document.getElementById("tbp");
        for (var x = 1; x < show.rows.length; x++) {
            show.rows[x].onclick = function() {
                document.getElementById("p1").value = this.cells[0].innerHTML;
                document.getElementById("p2").value = this.cells[1].innerHTML;
                document.getElementById("p3").value = this.cells[2].innerHTML;
                document.getElementById("p4").value = this.cells[3].innerHTML;
                document.getElementById("p5").value = this.cells[4].innerHTML;
                document.getElementById("p6").value = this.cells[5].innerHTML;
                document.getElementById("p7").value = this.cells[6].innerHTML;
                document.getElementById("p8").value = this.cells[7].innerHTML;
                document.getElementById("p9").value = this.cells[8].innerHTML;
                document.getElementById("p12").value = this.cells[11].innerHTML;
                document.getElementById("p13").value = this.cells[12].innerHTML;
                document.getElementById("p14").value = this.cells[13].innerHTML;
                document.getElementById("p11").value = this.cells[10].innerHTML;
                document.getElementById("p10").value = this.cells[9].innerHTML;



            }
        }
    </script>


    <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script> -->
</body>

</html>