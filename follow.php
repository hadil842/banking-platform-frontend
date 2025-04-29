<?php
require_once 'config/config.php';
$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} // Database connection

// Handle form submission
$materialDetails = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit2'])) {
    $id2 = isset($_POST['id2']) ? (int)$_POST['id2'] : 0;

    if ($id2 > 0) {
        $stmt = $conn->prepare("SELECT id_type, marque, modele, NUM_SERIE, DATE_DEPOT FROM MATERIEL WHERE id_MAT = ?");
        $stmt->bind_param("i", $id2);

        if ($stmt->execute()) {
            $stmt->bind_result($id_type2, $marque2, $model2, $num2, $date2);
            if ($stmt->fetch()) {
                $materialDetails = "
                    <div class='material-details'>
                        <h3>Material Details</h3>
                        <p>Material Type Identifier: " . htmlspecialchars($id_type2) . "</p>
                        <p><strong>Brand:</strong> " . htmlspecialchars($marque2) . "</p>
                        <p><strong>Model:</strong> " . htmlspecialchars($model2) . "</p>
                        <p><strong>Serial Number:</strong> " . htmlspecialchars($num2) . "</p>
                        <p><strong>Date of Deposit:</strong> " . htmlspecialchars($date2) . "</p>
                    </div>
                ";
            } else {
                $message = "<p>No material found with the provided ID.</p>";
            }
        } else {
            $message = "<p>Error executing the query: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p><strong>Invalid material ID.</strong></p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Machine</title>
    <link rel="stylesheet" href="machine.css">
</head>
<body>
    <div class="wrapper">
        <h2>Follow Your Machine</h2>
        <form action="" method="POST">
            <div class="input-box">
                <input name="id2" type="text" placeholder="Enter material identifier" required>
            </div>
            <div class="input-box button">
                <input type="submit" name="submit2" value="Continue">
            </div>
        </form>
        <?php
        echo $materialDetails;
        echo $message;
        ?>
    </div>
</body>
</html>
