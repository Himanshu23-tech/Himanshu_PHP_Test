<?php
include 'db.php';

$msg = "";

if($_SERVER["REQUEST_METHOD"]==='POST'){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['pass'],PASSWORD_DEFAULT);
    $mobile = $_POST['mobile'];
    $dob = $_POST['dob'];
    $food = $_POST['food'];
    $city = $_POST['city'];
    $address = $_POST['add'];

    $sql = $conn->prepare("insert into users(name,email,password,mobile,dob,food,city,address) values(?,?,?,?,?,?,?,?)");

    $sql->bind_param('sssissss',$name,$email,$password,$mobile,$dob,$food,$city,$address);

    if($sql->execute()){
        header("Location:login.php");
    }
    else{
        $msg = "Registration Failed. User may already exist.";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Restaurant Menu Management System</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #7490eb, #24cabc);">

<main class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="col-12 col-md-7 col-lg-5">

        <h2 class="text-center text-white fw-bold mb-4 p-4">
            Registration Page
        </h2>

        <p class="text-center text-white mb-4">
            Create your account to get started
        </p>

        <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text"
                    class="form-control form-control-lg"
                    name="name"
                    placeholder="Enter your full name"
                    required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>

                    <input type="email"
                    class="form-control form-control-lg"
                    name="email"
                    placeholder="Enter your email"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>

                    <input type="password"
                    class="form-control form-control-lg"
                    name="pass"
                    placeholder="Enter password"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Mobile</label>

                    <input type="text"
                    class="form-control form-control-lg"
                    name="mobile"
                    placeholder="Enter mobile no"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Date of Birth</label>

                    <input type="date"
                    class="form-control form-control-lg"
                    name="dob"
                    placeholder="Enter DOB"
                    required>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Food Preference</label>
                    <select
                        class="form-select form-select-lg"
                        name="food"
                        id=""
                        required
                    >
                        <option selected>Select one</option>
                        <option value="vegetarian">Vegetarian</option>
                        <option value="non-vegetarian">Non-Vegetarian</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <select
                        class="form-select form-select-lg"
                        name="city"
                        id=""
                        required
                    >
                        <option selected>Select one</option>
                        <option value="mumbai">Mumbai</option>
                        <option value="pune">Pune</option>
                        <option value="nashik">Nashik</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                     <textarea class="form-control" name="add" placeholder="Enter address" required></textarea>
                </div>
                
                <button type="submit"
                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                    Register
                </button>

                <p class="text-danger text-center mt-3">
                    <?php echo $msg; ?>
                </p>

                <p class="text-center mt-3 mb-0">
                    Already have an account?

                    <a href="login.php"
                    class="text-primary fw-semibold text-decoration-none">
                        Login
                    </a>
                </p>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
