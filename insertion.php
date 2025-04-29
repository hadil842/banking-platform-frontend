<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "", "users");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $id_c = $_POST['user_id'];
    $id_type = $_POST['type'];
    $modele = $_POST['model'];
    $marque = $_POST['brand'];
    $num_serie = $_POST['number'];
    $date_depot = date('Y-m-d'); // current date

    $stmt = $conn->prepare("INSERT INTO MATERIEL (ID_C, ID_TYPE, MODELE, MARQUE, NUM_SERIE, DATE_DEPOT) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $id_c, $id_type, $modele, $marque, $num_serie, $date_depot);

    if ($stmt->execute()) {
        header("Location: machine_list.php");
        exit();
    } else {
        echo "Erreur: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
