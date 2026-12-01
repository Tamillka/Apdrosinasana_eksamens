<?php
require 'con_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vards = htmlspecialchars($_POST['vards']);
    $uzvards = htmlspecialchars($_POST['uzvards']);
    $epasts = htmlspecialchars($_POST['epasts']);
    $talrunis = htmlspecialchars($_POST['talrunis']);
    $celonis = htmlspecialchars($_POST['celonis']);
    $statuss = htmlspecialchars($_POST['statuss']);

    if (!empty($vards) && !empty($uzvards) && !empty($epasts) && !empty($talrunis) && !empty($celonis) && !empty($statuss)) {
        $stmt = $savienojums->prepare("INSERT INTO Apdrosinasana_atlidziba (vards, uzvards, epasts, talrunis, celonis, statuss) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $vards, $uzvards, $epasts, $talrunis, $celonis, $statuss);

        if ($stmt->execute()) {
            echo "Pieteikums uz atlīdzību veiksmīgi saglabāts!";
        } else {
            echo "Kļūda: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Visi lauki nav aizpildīti!";
    }
}
?>