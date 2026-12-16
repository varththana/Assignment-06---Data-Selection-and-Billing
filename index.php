<?php
$name = "";
$account = "";
$type = "";
$package = "";
$extraGB = "";
$result = false;

if (isset($_POST['calculate'])) {

    $name = $_POST['name'];
    $account = $_POST['account'];
    $type = $_POST['type'];
    $package = $_POST['package'];
    $extraGB = (int)$_POST['extraGB'];

    // Monthly rental
    $packages = array(
        "Basic" => 760,
        "Web Lite" => 1520,
        "Any Blast" => 2340,
        "Family Plan" => 3790
    );

    $monthlyRental = $packages[$package];

    // Connection rental
    $rental = 0;

    if ($type == "Fiber") {
        $rental = 760;
    }

    // Calculate extra GB charges
    $extraCharge = 0;

    if ($extraGB > 0) {
        $gb = min($extraGB, 4);
        $extraCharge += $gb * 100;
    }

    if ($extraGB > 4) {
        $gb = min($extraGB - 4, 15);
        $extraCharge += $gb * 85;
    }

    if ($extraGB > 19) {
        $gb = min($extraGB - 19, 30);
        $extraCharge += $gb * 75;
    }

    if ($extraGB > 49) {
        $gb = $extraGB - 49;
        $extraCharge += $gb * 60;
    }

    // Final total
    $total = $rental + $monthlyRental + $extraCharge;

    $result = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Internet Usage Calculator</title>

    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        .container {
            width: 450px;
            border: 1px solid black;
            padding: 15px;
        }

        input, select {
            margin: 8px;
            padding: 5px;
        }

        .bill {
            width: 550px;
            border: 1px solid black;
            padding: 10px;
            margin-top: 30px;
        }

        button {
            padding: 7px 15px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h2>Internet Usage Calculator</h2>

<div class="container">

<form method="POST">

    Client's Name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($name); ?>" required>
    <br>

    Account Number:
    <input type="text" name="account"
    value="<?php echo htmlspecialchars($account); ?>" required>
    <br>

    Type:
    <input type="radio" name="type" value="4G"
    <?php if($type == "4G") echo "checked"; ?> required> 4G

    <input type="radio" name="type" value="Fiber"
    <?php if($type == "Fiber" || $type == "") echo "checked"; ?>> Fiber
    <br>

    Internet Package:

    <select name="package">
        <option value="Basic">Basic</option>
        <option value="Web Lite">Web Lite</option>
        <option value="Any Blast" selected>Any Blast</option>
        <option value="Family Plan">Family Plan</option>
    </select>
    <br>

    Extra GB used:
    <input type="number" name="extraGB"
    min="0" value="<?php echo htmlspecialchars((string)$extraGB); ?>"
    required>
    <br>

    <button type="submit" name="calculate">
        Calculate
    </button>

</form>

</div>

<?php if ($result) { ?>

<div class="bill">

    <h2>
    Internet Usage Bill of Account Number
    <?php echo htmlspecialchars($account); ?>
    </h2>

    <hr>

    <b>Customer Name :</b>
    <?php echo htmlspecialchars($name); ?>

    <br>

    <b>Internet Package :</b>
    <?php echo htmlspecialchars($package); ?>

    <hr>

    <table width="100%">

        <tr>
            <th></th>
            <th>Units</th>
            <th>Amount</th>
        </tr>

        <tr>
            <td>Rental : <?php echo htmlspecialchars($type); ?></td>
            <td></td>
            <td>Rs. <?php echo $rental; ?></td>
        </tr>

        <tr>
            <td>Monthly Rental</td>
            <td></td>
            <td>Rs. <?php echo $monthlyRental; ?></td>
        </tr>

        <tr>
            <td>Extra GB used</td>
            <td><?php echo $extraGB; ?></td>
            <td>Rs. <?php echo $extraCharge; ?></td>
        </tr>

        <tr>
            <td><b>Total</b></td>
            <td></td>
            <td><b>Rs. <?php echo $total; ?></b></td>
        </tr>

    </table>

</div>

<?php } ?>

</body>
</html>