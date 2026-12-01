<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["confirm"])) {
    require "admin/database/con_db.php";

    $vards = htmlspecialchars($_POST['vards']);
    $uzvards = htmlspecialchars($_POST['uzvards']);
    $epasts = htmlspecialchars($_POST['epasts']);
    $talrunis = htmlspecialchars($_POST['talrunis']);
    $celonis = htmlspecialchars($_POST['celonis']);

    if (!empty($vards) && !empty($uzvards) && !empty($epasts) && !empty($talrunis) && !empty($celonis)) {
        // Pārbauda, vai epasts eksistē Apdrosinasana_pieteikumi tabulā
        $vaicajumsEpasts = $savienojums->prepare("SELECT COUNT(*) FROM Apdrosinasana_pieteikumi WHERE epasts = ?");
        $vaicajumsEpasts->bind_param("s", $epasts);
        $vaicajumsEpasts->execute();
        $vaicajumsEpasts->bind_result($epastsCount);
        $vaicajumsEpasts->fetch();
        $vaicajumsEpasts->close();

        if ($epastsCount > 0) {
            // Ja epasts eksistē, tad pievieno ierakstu Apdrosinasana_atlidziba
            $vaicajums = $savienojums->prepare("INSERT INTO Apdrosinasana_atlidziba(vards, uzvards, epasts, talrunis, celonis) VALUES (?, ?, ?, ?, ?)");
            $vaicajums->bind_param("sssis", $vards, $uzvards, $epasts, $talrunis, $celonis);

            if ($vaicajums->execute()) {
                $_SESSION['pazinojums'] = "Pieteikums ir nosūtīts, sazināsimies ar Jums drīz!";
            } else {
                $_SESSION['pazinojums'] = "Kļūda sistēmā! Sazinies ar administrāciju pa tālruni!";
            }
            $vaicajums->close();
        } else {
            $_SESSION['pazinojums'] = "Epasts nav atrasts mūsu sistēmā! Lūdzu, veiciet sākotnējo pieteikumu.";
        }
        $savienojums->close();
    } else {
        $_SESSION['pazinojums'] = "Visi ievades lauki nav aizpildīti!";
    }
}

header("location: ./");
?>