<?php
include("server.php");
$connect = mysqli_connect("localhost", "root", "", "technology_association");
$s1 = @$_SESSION['users'];
$selec = "SELECT * FROM users WHERE Email='$s1' ";
$k = mysqli_query($connect, $selec);

if ($row = mysqli_fetch_array($k)) {
    $u_name = $row["UserName"];
}
$s2 = @$_SESSION['admin'];
$select_admin = "SELECT * FROM admin WHERE Email='$s2' ";
$ad = mysqli_query($connect, $select_admin);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<style>

</style>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white navbarx navbarx ">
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
                    <li class="ml-3">
                        <form class="d-flex mr-2 responsive searchmain" action="search.php" method="POST">
                            <input class="form-control me-2" type="search" name="search_txt" id="search_txt" value="<?php echo @$str; ?>" placeholder="Search Items" aria-label="Search" />
                            <input class="btn mainButton" type="submit" name="search_button" value="search" />
                        </form>
                    </li>
                </ul>

                <?php
                if (isset($_POST["search_button"])) {
                    $str = $_POST["search_txt"];
                }
                ?>

                <ul class="nav navbar-nav ">
                    <li>




                        <!-- <form class="d-flex mr-2 responsive searchmain" >
                                <input class="form-control me-2" type="search" placeholder="Search Items" aria-label="Search">
                                <button class="btn mainButton" type="submit">Search</button>
                            </form>   -->
                    </li>
                    <?php
                    if (isset($_SESSION['users']) or isset($_SESSION['admin'])) {
                    ?>

                        <?php
                        if (isset($_SESSION['admin'])) {

                        ?>
                            <a href="Dashbord.php" style="text-decoration: none;">
                                <button type="submit" class="btn-Primary btn" name="Dash"><i class="fas fa-user-edit " style="font-size: 24px;"></i></button>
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
                        <form action="logout.php" method="POST">

                            <button type="submit" class="btn btn-danger" name="Logout"><b>Logout</b></button>

                        </form>

                    <?php } else { ?>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="register.php"><b>Sign Up</b> <i class="fas fa-user-plus"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="login.php"><b>Login</b> <i class="fas fa-sign-in-alt"></i></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

</body>

</html>