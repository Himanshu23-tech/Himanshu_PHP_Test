
<?php

include 'db.php';

header("Content-type:text/csv");
header("Content-disposition:attachment;filename=menu.csv");

$output = fopen("php://output", "w");

fputcsv($output, array(
                    "Name",
                    "Dish Name",
                    "Category",
                    "Food",
                    "Price",
                    "Available Date",
                    "Description"
    
));

$result = $conn->query("select * from menus ");

while ($row = $result->fetch_assoc()) {

    fputcsv($output, $row);

}

fclose($output);

?>
