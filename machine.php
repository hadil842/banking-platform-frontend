<?php
session_start();
require_once 'config/config.php';

// Connexion à la base de données
$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Variables pour gérer l'affichage
$submitted = false;
$submitted_data = [];
$error = null;
$type_names = [];

// Récupérer les types de machines
$type_result = $conn->query("SELECT ID_TYPE, NOM_TYPE FROM TYPE_MAT");
while ($row = $type_result->fetch_assoc()) {
    $type_names[$row['ID_TYPE']] = $row['NOM_TYPE'];
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = trim($_POST['user_id']);
    $type = $_POST['type'];
    $model = trim($_POST['model']);
    $brand = trim($_POST['brand']);
    $number = trim($_POST['number']);

    // Validation simple
    if ($user_id && $type && $model && $brand && $number) {
        $stmt = $conn->prepare("INSERT INTO materiel (ID_C, ID_TYPE, MODELE, MARQUE, NUM_SERIE, DATE_DEPOT) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("iissi", $user_id, $type, $model, $brand, $number);

        if ($stmt->execute()) {
            $submitted = true;
            $submitted_data = [
                'user_id' => $user_id,
                'type_id' => $type,
                'type_name' => $type_names[$type] ?? 'Unknown',
                'model' => $model,
                'brand' => $brand,
                'number' => $number
            ];
        } else {
            $error = "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register your machine</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="machine.css">
</head>
<body>
  <div class="wrapper">
    <h2>Register your machine</h2>

    <?php if ($submitted): ?>
      <div class="material-details">
      <p style="text-align: center;font-size:larger;"> Submission successful!</p>
        <ul>
          <li >User ID:<?= htmlspecialchars($submitted_data['user_id']) ?></li>
          <li>Machine Type:<?= htmlspecialchars($submitted_data['type_name']) ?></li>
          <li>Model:<?= htmlspecialchars($submitted_data['model']) ?></li>
          <li>Brand: <?= htmlspecialchars($submitted_data['brand']) ?></li>
          <li>Serial Number: <?= htmlspecialchars($submitted_data['number']) ?></li>
        </ul>
      </div>
    <?php elseif ($error): ?>
      <div style="color: red; font-weight: bold; margin-bottom: 10px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
      <div class="input-box">
        <input type="text" name="user_id" placeholder="Enter your identifier" required>
      </div>

      <div class="radio-group">
        <label class="group-label"><strong>Select machine type:</strong></label>
        <div class="radio-options">
          <?php foreach ($type_names as $id => $name): ?>
            <label class="radio-option">
              <input type="radio" name="type" value="<?= $id ?>" required>
              <?= htmlspecialchars($name) ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="input-box">
        <input type="text" name="model" placeholder="Enter material model" required>
      </div>
      <div class="input-box">
        <input type="text" name="brand" placeholder="Enter material brand" required>
      </div>
      <div class="input-box">
        <input type="text" name="number" placeholder="Enter equipment serial number" required>
      </div>

      <div class="input-box button">
        <input type="submit" name="submit" value="Register Now">
      </div>

      <div class="text">
        <h3>Already registered a machine? <a href="follow.php">Track your fastening machine here</a></h3>
      </div>
    </form>
  </div>
</body>
</html>
