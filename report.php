<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Sales Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>End-of-Day Sales Report</h2>
    <table class="table table-dark">
        <thead>
            <tr>
                <th>Food Item</th>
                <th>Quantity Sold</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $dailySales = [
                "Chicken Pulao" => 450,
                "Zinger Burger" => 200,
                "Fries" => 150
            ];

            foreach($dailySales as $food => $quantity){
                echo "<tr><td>$food</td><td>$quantity</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>