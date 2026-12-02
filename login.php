<?php
include 'db.php';

$msg = "";

if($_SERVER["REQUEST_METHOD"] == 'POST'){

    $email = $_POST['email'];
    $password = $_POST['pass'];

    $sql = $conn->prepare("select id,name,password from users where email=?");

    $sql->bind_param('s',$email);

    $sql->execute();

    $result = $sql->get_result();

    if($result->num_rows > 0){

        $row = $result->fetch_assoc();

        if(password_verify($password,$row['password'])){

            $_SESSION['name'] = $row['name'];
            $_SESSION['id'] = $row['id'];

            header("Location:dashboard.php");
            exit();

        }
        else{
            $msg = "Invalid Password";
        }

    }
    else{
        $msg = "Email Not Found";
    }
}
?>


<!doctype html>
<html lang="en">

<head>
    <title>Login</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body style="background: linear-gradient(135deg, #0f172a, #7490eb, #24cabc);">

<main class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="col-12 col-md-6 col-lg-4">

        <h2 class="text-center text-white fw-bold mb-4">
            Login Page
        </h2>

        <div class="p-4 p-md-5 bg-white rounded-4 shadow-lg">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email
                    </label>

                    <input type="text"
                    name="email"
                    class="form-control form-control-lg"
                    placeholder="Enter email"
                    required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password"
                    name="pass"
                    class="form-control form-control-lg"
                    placeholder="Enter password"
                    required>
                </div>

                <button type="submit"
                class="btn btn-primary btn-lg w-100 rounded-3 fw-semibold">
                    Login
                </button>

                <p class="text-danger text-center mt-3">
                    <?php echo $msg; ?>
                </p>

                <p class="text-center mt-3 mb-0">
                    Don't have an account?

                    <a href="register.php"
                    class="text-primary fw-semibold text-decoration-none">
                        Register
                    </a>
                </p>

            </form>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
