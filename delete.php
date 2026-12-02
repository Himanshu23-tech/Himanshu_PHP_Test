
<?php
include 'db.php';

if(!isset($_SESSION['name'])){
    header("Location:login.php");
    
}

if(isset($_GET['id']) && is_numeric($_GET['id'])){

    $id = $_GET['id'];

    $sql = $conn->prepare("delete from menus where id=?");

    $sql->bind_param('i', $id);

    if($sql->execute()){
        header("Location:dashboard.php");
    }
    else{
        echo "Error deleting menu!";
    }

}
else{
    header("Location:dashboard.php");
}
?>
