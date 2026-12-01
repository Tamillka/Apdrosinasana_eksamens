<?php
require 'con_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nosaukums = htmlspecialchars($_POST['nosaukums']);
    $apraksts = htmlspecialchars($_POST['apraksts']);
    $bonus1 = htmlspecialchars($_POST['bonus1']);
    $bonus2 = htmlspecialchars($_POST['bonus2']);
    $bonus3 = htmlspecialchars($_POST['bonus3']);
    $cena = htmlspecialchars($_POST['cena']);
    $bilde = null;

    // Apstrādā faila augšupielādi
    if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
        $bilde = file_get_contents($_FILES['bilde']['tmp_name']); // Saglabā kā bināros datus
    }

    if (!empty($nosaukums) && !empty($apraksts) && !empty($bonus1) && !empty($bonus2) && !empty($bonus3) && !empty($cena) && !empty($bilde)) {
        $stmt = $savienojums->prepare("INSERT INTO Apdrosinasana_polises (nosaukums, apraksts, bonusi, bonusi1, bonusi2, cena, bilde) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nosaukums, $apraksts, $bonus1, $bonus2, $bonus3, $cena, $bilde);

        if ($stmt->execute()) {
            $_SESSION['pazinojums1'] = "Polise veiksmīgi pievienota!";
        } else {
            $_SESSION['pazinojums1'] = "Kļūda: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['pazinojums1'] = "Visi ievades lauki nav aizpildīti!";
    }
  
}

?>