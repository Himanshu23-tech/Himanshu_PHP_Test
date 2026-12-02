<?php
include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
}

$sql = $conn->prepare("select * from menus");
$sql->execute();

$result = $sql->get_result();
?>

<!doctype html>
<html lang="en">

<head>
    <title>Dashboard - Restaurant Menu</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        .navbar {
            padding: 15px 0;
        }

        .welcome-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 5px solid #0d6efd;
        }

        .carousel {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0,0,0,0.15);
        }

        .carousel-item {
            height: 350px;
            position: relative;
        }

        .carousel-item img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            filter: brightness(65%);
        }

        .carousel-caption {
            bottom: 75px;
        }

        .carousel-caption h2 {
            font-size: 35px;
            font-weight: bold;
            text-shadow: 2px 2px 5px black;
        }

        .carousel-caption p {
            font-size: 17px;
        }

        .section-heading {
            font-weight: bold;
            color: #212529;
        }

        .menu-table {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .table th {
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f1f6ff;
        }

        .btn {
            border-radius: 6px;
        }

        .carousel-indicators button {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        @media(max-width: 768px) {
            .carousel-item,
            .carousel-item img {
                height: 250px;
            }

            .carousel-caption {
                bottom: 35px;
            }

            .carousel-caption h2 {
                font-size: 23px;
            }

            .carousel-caption p {
                font-size: 13px;
            }
        }
    </style>

</head>

<body style="background: linear-gradient(135deg, #0f172a, #7490eb, #24cabc);">


<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
             Restaurant Menu Management System
        </a>

        <div>
            <span class="text-white me-3">
                Hello, <?php echo $_SESSION['name']; ?>!
            </span>

            <a href="logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>

        <div id="" class="d-flex justify-content-between align-items-center mb-3">

        <a href="csv.php" class="btn btn-primary">
            +  Generate CSV File
        </a>

    </div>

    </div>
</nav>


<div class="container mt-4">

    <div class="welcome-box mb-4">

        <h3 class="fw-bold">
            Welcome, <?php echo $_SESSION['name']; ?>! 
        </h3>

        <p class="text-muted mb-0">
            Manage your restaurant menu items here.
        </p>

    </div>

    <div id="carouselId" class="carousel slide mb-5" data-bs-ride="carousel">

        <div class="carousel-indicators">

            <button type="button" data-bs-target="#carouselId"
            data-bs-slide-to="0" class="active"></button>

            <button type="button" data-bs-target="#carouselId"
            data-bs-slide-to="1"></button>

            <button type="button" data-bs-target="#carouselId"
            data-bs-slide-to="2"></button>

        </div>


        <div class="carousel-inner">

            <div class="carousel-item active">

                <img
                    src="https://marketplace.canva.com/EAFeEnhhbFY/1/0/800w/canva-black-gold-elegant-food-menu-trifold-brochure-cZAgJ9hLprI.jpg"
                    class="d-block w-100"
                    alt="">

                <div class="carousel-caption">

                    <h2>Fresh & Healthy Food</h2>

                </div>

            </div>


            <div class="carousel-item">

                <img
                    src="https://tse2.mm.bing.net/th/id/OIP.Idih5hGH4tY97Hxcxv4tfQHaHa?r=0&pid=Api&h=220&P=0"
                    class="d-block w-100"
                    alt="">

                <div class="carousel-caption">

                    <h2>Delicious & Tasty Meals</h2>

                </div>

            </div>


            <div class="carousel-item">

                <img
                    src="https://tse2.mm.bing.net/th/id/OIP.2wpw43XGhPKEKmrYuq3z7gHaFj?r=0&pid=Api&h=220&P=0"
                    class="d-block w-100"
                    alt="">

                <div class="carousel-caption">

                    <h2>Good Food, Great Moments</h2>

                </div>

            </div>

        </div>

        <button class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselId"
        data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

            <span class="visually-hidden">Previous</span>

        </button>


        <!-- Next Button -->

        <button class="carousel-control-next"
        type="button"
        data-bs-target="#carouselId"
        data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

            <span class="visually-hidden">Next</span>

        </button>

    </div>


    <!-- Menu Heading -->

    <div id="menu" class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="section-heading text-white">
             Current Menu
        </h4>

        <a href="insert.php" class="btn btn-primary">
            + Add Menu
        </a>

    </div>


    <!-- Menu Table -->

    <div class="menu-table table-responsive">

        <table class="table table-bordered table-hover text-center align-middle">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Dish Name</th>
                    <th>Category</th>
                    <th>Food</th>
                    <th>Price</th>
                    <th>Available Date</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

            <?php
            if($result->num_rows > 0){

                while($row = $result->fetch_assoc()){
            ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo $row['name']; ?></td>

                    <td><?php echo $row['dish']; ?></td>

                    <td><?php echo $row['cat']; ?></td>

                    <td><?php echo $row['food']; ?></td>

                    <td class="fw-bold text-success">
                        ₹<?php echo $row['price']; ?>
                    </td>

                    <td><?php echo $row['available_date']; ?></td>

                    <td><?php echo $row['description']; ?></td>

                    <td>

                        <a href="edit.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-warning btn-sm mb-1">
                            Edit
                        </a>

                        <a href="delete.php?id=<?php echo $row['id']; ?>"
                        class="btn btn-danger btn-sm mb-1"
                        onclick="return confirm('Are you sure you want to delete this menu?')">
                            Delete
                        </a>

                    </td>

                </tr>

            <?php
                }

            }
            else{
            ?>

                <tr>
                    <td colspan="9" class="text-center text-danger">
                        No Menu Found
                    </td>
                </tr>

            <?php
            }
            ?>

            </tbody>

        </table>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
