<?php

// Function definitions for the calculator
function add($num1, $num2) {
    return $num1 + $num2;
}

function subtract($num1, $num2) {
    return $num1 - $num2;
}

function multiply($num1, $num2) {
    return $num1 * $num2;
}

function divide($num1, $num2) {
    if ($num2 == 0) {
        return "Error: Division by zero is not allowed.";
    }
    return $num1 / $num2;
}

$result = null; // Initialize result to null
$operatorSymbol = "";

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = filter_var($_POST['num1'], FILTER_VALIDATE_FLOAT);
    $num2 = filter_var($_POST['num2'], FILTER_VALIDATE_FLOAT);
    $operation = $_POST['operation'];

    if ($num1 === false || $num2 === false) {
        $result = "Error: Please enter valid numbers.";
    } else {
        switch ($operation) {
            case 'add':
                $result = add($num1, $num2);
                $operatorSymbol = "+";
                break;
            case 'subtract':
                $result = subtract($num1, $num2);
                $operatorSymbol = "-";
                break;
            case 'multiply':
                $result = multiply($num1, $num2);
                $operatorSymbol = "*";
                break;
            case 'divide':
                $result = divide($num1, $num2);
                $operatorSymbol = "/";
                break;
            default:
                $result = "Error: Invalid operation.";
                $operatorSymbol = "?";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>PHP Calculator</h2>
    
    <?php if ($result !== null): ?>
        <div class="result-box">
            <?php
                if (is_numeric($result)) {
                    echo htmlspecialchars($_POST['num1']) . " " . htmlspecialchars($operatorSymbol) . " " . htmlspecialchars($_POST['num2']) . " = " . htmlspecialchars($result);
                } else {
                    echo htmlspecialchars($result);
                }
            ?>
        </div>
        <br>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <label for="num1">First Number:</label>
        <input type="text" id="num1" name="num1" required value="<?php echo isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : ''; ?>">

        <label for="num2">Second Number:</label>
        <input type="text" id="num2" name="num2" required value="<?php echo isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : ''; ?>">

        <label for="operation">Operation:</label>
        <select id="operation" name="operation">
            <option value="add" <?php echo (isset($_POST['operation']) && $_POST['operation'] == 'add') ? 'selected' : ''; ?>>Addition (+)</option>
            <option value="subtract" <?php echo (isset($_POST['operation']) && $_POST['operation'] == 'subtract') ? 'selected' : ''; ?>>Subtraction (-)</option>
            <option value="multiply" <?php echo (isset($_POST['operation']) && $_POST['operation'] == 'multiply') ? 'selected' : ''; ?>>Multiplication (*)</option>
            <option value="divide" <?php echo (isset($_POST['operation']) && $_POST['operation'] == 'divide') ? 'selected' : ''; ?>>Division (/)</option>
        </select>

        <button type="submit">Calculate</button>
    </form>
</div>

</body>
</html>