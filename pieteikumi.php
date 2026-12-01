<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nosutit"])) {
    require "admin/database/con_db.php";

    $vards = htmlspecialchars($_POST['vards']);
    $uzvards = htmlspecialchars($_POST['uzvards']);
    $epasts = htmlspecialchars($_POST['epasts']);
    $talrunis = htmlspecialchars($_POST['talrunis']);
    $id_polise = htmlspecialchars($_POST['id_polise']); // Jaunais lauks

    if (!empty($vards) && !empty($uzvards) && !empty($epasts) && !empty($talrunis) && !empty($id_polise)) {
        // SQL pievieno pieteikumu ar id_polise
        $vaicajums = $savienojums->prepare(
            "INSERT INTO Apdrosinasana_pieteikumi(vards, uzvards, epasts, talrunis, id_polise) VALUES (?, ?, ?, ?, ?)"
        );
        $vaicajums->bind_param("ssssi", $vards, $uzvards, $epasts, $talrunis, $id_polise);

        if ($vaicajums->execute()) {
            // Atsevišķs vaicājums, lai iegūtu polises nosaukumu
            $nosaukumsVaicajums = $savienojums->prepare("SELECT nosaukums FROM Apdrosinasana_polises WHERE polises_id = ?");
            $nosaukumsVaicajums->bind_param("i", $id_polise);
            $nosaukumsVaicajums->execute();
            $rezultats = $nosaukumsVaicajums->get_result();
            $polise = $rezultats->fetch_assoc();

            $poliseNosaukums = $polise['nosaukums'] ?? "Nav polises"; // Gadījumā, ja nosaukums nav atrasts

            // Iekļaujam polises nosaukumu paziņojumā
            $_SESSION['pazinojums'] = "Pieteikums ir veiksmīgi nosūtīts, sazināsimies ar Jums drīz! <br> Jūsu izvēlētā polise: <h3 class='noPadding'><em>{$poliseNosaukums}</em></h3>";

            $nosaukumsVaicajums->close();
        } else {
            $_SESSION['pazinojums'] = "Kļūda sistēmā! Sazinies ar administrāciju pa tālruni!";
        }

        $vaicajums->close();
        $savienojums->close();
    } else {
        $_SESSION['pazinojums'] = "Visi ievades lauki nav aizpildīti!";
    }
    header("location: ./");
}
?>