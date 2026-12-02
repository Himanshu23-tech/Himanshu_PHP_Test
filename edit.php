
<?php
include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
    
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header("Location:dashboard.php");
    
}

$id = (int)$_GET['id'];
$msg = "";

$sql = $conn->prepare("select * FROM menus where id=?");
$sql->bind_param('i', $id);
$sql->execute();

$result = $sql->get_result();

if($result->num_rows == 0){
    header("Location:dashboard.php");
    
}

$row = $result->fetch_assoc();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $dish = $_POST['dish'];
    $category = $_POST['cat'];
    $food = $_POST['food'];
    $price = $_POST['price'];
    $date = $_POST['date'];
    $description = $_POST['des'];

    $update = $conn->prepare("update menus SET name=?, dish=?, cat=?, food=?, price=?, available_date=?, description=? where id=?");

    $update->bind_param('ssssdssi', $name, $dish, $category, $food, $price, $date, $description, $id);

    if($update->execute()){
        header("Location:dashboard.php");
    }
    else{
        $msg = "Error updating menu!";
    }

    $row['name'] = $name;
    $row['dish'] = $dish;
    $row['cat'] = $category;
    $row['food'] = $food;
    $row['price'] = $price;
    $row['available_date'] = $date;
    $row['description'] = $description;
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Edit Menu</title>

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

<div class="container mt-4 mb-5">

    <div class="bg-white p-4 rounded shadow-sm col-5">

        <h3 class="mb-4">Edit Menu</h3>

        <?php if($msg != ""){ ?>
            <div class="alert alert-danger">
                <?php echo $msg; ?>
            </div>
        <?php } ?>

        <form method="POST" >

            <div class="mb-3">
                <label class="form-label fw-semibold">Name</label>

                <input type="text" name="name" class="form-control"
                value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Dish Name</label>

                <input type="text" name="dish" class="form-control"
                value="<?php echo $row['dish']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>

                <input type="text" name="cat" class="form-control"
                value="<?php echo $row['cat']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Food Preference</label>

                <select name="food" class="form-select" required>

                    <option value="Vegetarian"
                    <?php if($row['food'] == 'Vegetarian') echo 'selected'; ?>>
                        Vegetarian
                    </option>

                    <option value="Non-Vegetarian"
                    <?php if($row['food'] == 'Non-Vegetarian') echo 'selected'; ?>>
                        Non-Vegetarian
                    </option>

                    <option value="others"
                    <?php if($row['food'] == 'others') echo 'selected'; ?>>
                        Others
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Price</label>

                <input type="number" name="price" class="form-control"
                min="0" step="0.01"
                value="<?php echo $row['price']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Available Date</label>

                <input type="date" name="date" class="form-control"
                value="<?php echo $row['available_date']; ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>

                <textarea name="des" class="form-control"
                maxlength="50" required><?php echo $row['description']; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Menu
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
