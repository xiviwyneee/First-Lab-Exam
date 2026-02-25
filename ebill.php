<?php

$name = "";
$prev = "";
$cur = "";
$type = "";
$error = "";
$result = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" || $_SERVER["REQUEST_METHOD"] == "GET") {


    $data = $_SERVER["REQUEST_METHOD"] == "POST" ? $_POST : $_GET;

    $name = htmlspecialchars($data["name"]);
    $prev = floatval($data["prev"]);
    $cur = floatval($data["cur"]);
    $type = $data["type"];

 
    if ($cur < $prev) {
        $error = "Invalid Reading: Current reading cannot be lower than previous.";
    } else {

        $usage = $cur - $prev;


        if ($usage <= 200) {
            $rate = 10.00;
        } else {
            $rate = 15.00;
        }

        $total = $usage * $rate;

      
        if ($type == "Commercial") {
            $total += 500;
        }


        $result = "
            <h3>Bill Summary</h3>
            <p><strong>Consumer Name:</strong> $name</p>
            <p><strong>Customer Type:</strong> $type</p>
            <p><strong>Usage:</strong> $usage kWh</p>
            <p><strong>Rate per kWh:</strong> ₱" . number_format($rate, 2) . "</p>
            <p><strong>Total Bill:</strong> ₱" . number_format($total, 2) . "</p>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eco-Friendly Electric Bill App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
            body {
                background: #b9bbb6;
            }
            .main-container {
                max-width: 800px;
                margin-top: 50px;
            }
            .card{
                box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
                    border: none;
                    border-radius: 10px;
                    margin-bottom: 20px;
                }
            .card-header {
                background-color: #00441b; 
                color: white;
                font-weight: bold;
                border-radius: 10px 10px 0 0 !important;
            }
            .table-container {
                background: white;
                border-radius: 10px;
                overflow: hidden; 
            }
            .result {
    margin-top: 15px;
    background: #e8f5e9;
    padding: 10px;
    border-radius: 5px;
}
.btn-get {
    background-color: #3b7ddd;
}
.error {
    color: red;
    font-weight: bold;
}
    </style>
</head>
<body>

<div class="container main-container">
    <div class="card">
        <div class="card-header text-center mb-4 text-white">
        <h1>Eco-Friendly Electric Bill App</h1>
    </div>

    <div class="card-body">
        <form method="POST">

            <div>
                <label>Consumer Name:</label><br>
                <input type="text" name="name" class="form-control mb-3" placeholder="Enter Consumer's Name" required>  
            </div>

            <div class="mb-3">
                <label>Previous Reading(kWh):</label><br>
                <input type="number" name="prev" class="form-control mb-3" placeholder="Enter Previous Reading" required>
            </div>

            <div class="mb-3">
                <label>Current Reading(kWh):</label><br>
                <input type="number" name="cur" class="form-control mb-3" placeholder="Enter Current Reading" required>
</div>
            <div class="mb-3">
                <label>Customer Type:</label><br>
                <select name= 'type' class="form-control mb-3"> 
                    <option></option>
                    <option>Residential</option>
                    <option>Commercial</option>
                </select>
            </div>
            <div class="d-grid">
                <button type="submit" class= "btn btn-success w-100 mb-3">Calculate Bill</button>
            </div>
        </form>
            
        <?php if ($error != "") { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <?php if ($result != "") { ?>
        <div class="result">
            <?php echo $result; ?>
        </div>
    <?php } ?>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>