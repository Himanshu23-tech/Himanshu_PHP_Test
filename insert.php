
<?php
include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
}

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $dish = $_POST['dish'];
    $category = $_POST['cat'];
    $food = $_POST['food'];
    $price = $_POST['price'];
    $date = $_POST['date'];
    $description = $_POST['des'];

    $sql = $conn->prepare("insert into menus(name,dish,cat,food,price,available_date,description) values(?,?,?,?,?,?,?)");

    $sql->bind_param('ssssdss', $name, $dish, $category, $food, $price, $date, $description);

    if($sql->execute()){
        header("Location:dashboard.php");
        
    }
    else{
        $msg = "Error adding menu!";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Add Menu</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #7490eb, #24cabc);">



<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="dashboard.php">
            Restaurant Menu Management System
        </a>

        <div>
            <span class="text-white me-3">
                Hello, <?php echo $_SESSION['name']; ?>
            </span>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>

    </div>
</nav>

<div class="container mt-4 mb-5 col-5 ">

    <div class="bg-white p-4 rounded shadow-sm">

        <h3 class="mb-4">Add New Menu</h3>

        <?php if($msg != ""){ ?>
            <div class="alert alert-danger">
                <?php echo $msg; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" class="form-control"
                placeholder="Enter name" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Dish Name</label>
                <input type="text" name="dish" class="form-control"
                placeholder="Enter dish name" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>
                <input type="text" name="cat" class="form-control"
                placeholder="Enter category" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Food Preference</label>

                <select name="food" class="form-select" required>
                    <option value="" selected disabled>Select Food Preference</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Non-Vegetarian">Non-Vegetarian</option>
                    <option value="others">Others</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Price</label>
                <input type="number" name="price" class="form-control"
                placeholder="Enter price" min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Available Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="des" class="form-control"
                placeholder="Enter description" maxlength="50" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Add Menu
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Back to Dashboard
            </a>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
