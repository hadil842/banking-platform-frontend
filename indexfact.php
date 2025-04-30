<?php
require_once 'config/config.php';
$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
} // Database connection

// Handle form submission
$facturelDetails = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit2'])) {
    $id2 = isset($_POST['id2']) ? (int)$_POST['id2'] : 0;

    if ($id2 > 0) {
        $stmt = $conn->prepare("SELECT id_fac,date,prix_pieces,prix_main_oeuv,MONTANT_TOTAL FROM facture WHERE id_c = ?");
        $stmt->bind_param("i", $id2);

        if ($stmt->execute()) {
            $stmt->bind_result($id_c2, $date2, $prixpiece, $primain2, $mont2);
            if ($stmt->fetch()) {
                $facturelDetails = "
                    <div class='material-details'>
                        <h3>Invoice details</h3>
                        <p>Your invoice number : " . htmlspecialchars($id_c2) . "</p>
                        <p><strong> Your invoice date:</strong> " . htmlspecialchars($date2) . "</p>
                        <p><strong>Total amount:</strong> " . htmlspecialchars($mont2) . "</p>
                    </div>
                ";
            } else {
                $message = "<span class='error'><p >No facture found with the provided ID.</p></span>";
            }
        } else {
            $message = "<span class='error'><p >Error executing the query: " . $stmt->error . "</p></span>";
        }
        $stmt->close();
    } else {
        $message = "<span class='error'><p><strong>Invalid material ID.</strong></p></span>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your invoice</title>
    <link rel="stylesheet" href="machine.css">
</head>
<body>
    <div class="wrapper">
        <h2>Follow Your Invoice</h2>
        <form action="" method="POST">
            <div class="input-box">
                <input name="id2" type="text" placeholder="Enter your identifier" required>
            </div>
            <div class="input-box button">
                <input type="submit" name="submit2" value="Continue">
            </div>
        </form>
        <?php
        echo $facturelDetails;
        echo $message;
        ?>
    </div>
</body>
</html>
