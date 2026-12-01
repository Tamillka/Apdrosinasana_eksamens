<?php
require 'con_db.php';

if(isset($_POST['id'])){
    $p_nosaukums = htmlspecialchars($_POST['nosaukums']);
    $p_apraksts = htmlspecialchars($_POST['apraksts']);
    $p_bonus1 = htmlspecialchars($_POST['bonus1']);
    $p_bonus2 = htmlspecialchars($_POST['bonus2']);
    $p_bonus3 = htmlspecialchars($_POST['bonus3']);
    $p_cena = htmlspecialchars($_POST['cena']);
    $id = intval($_POST['id']);

    // Pirmais vaicājums, lai iegūtu esošo bilde
    $sql = "SELECT bilde FROM Apdrosinasana_polises WHERE polises_id = ?";
    $vaicajums = $savienojums->prepare($sql);
    $vaicajums->bind_param("i", $id);
    $vaicajums->execute();
    $rezultats = $vaicajums->get_result();

    $ieraksts = $rezultats->fetch_assoc();
    $esošā_bilde = $ieraksts['bilde'];  // Saglabā esošo attēlu
    $p_bilde = $esošā_bilde;  // Pēc noklusējuma piešķir esošo attēlu

    // Ja tiek augšupielādēta jauna bilde
    if (isset($_FILES['bilde']) && $_FILES['bilde']['error'] === UPLOAD_ERR_OK) {
        $p_bilde = file_get_contents($_FILES['bilde']['tmp_name']);  // Saglabā kā bināros datus
    }

    // Sagatavojam UPDATE vaicājumu
    $sql_update = "UPDATE Apdrosinasana_polises 
                   SET nosaukums = ?, apraksts = ?, bonusi = ?, bonusi1 = ?, bonusi2 = ?, cena = ?, bilde = ?, izm_datums = NOW() 
                   WHERE polises_id = ?";
    $vaicajums_update = $savienojums->prepare($sql_update);
    $vaicajums_update->bind_param("sssssssi", $p_nosaukums, $p_apraksts, $p_bonus1, $p_bonus2, $p_bonus3, $p_cena, $p_bilde, $id);

    // Izpildām vaicājumu
    if ($vaicajums_update->execute()) {
        // echo "Veiksmīgi atjaunināts!";
    } else {
        // echo "Kļūda! ".$savienojums->error;
    }

    $vaicajums_update->close();
    $vaicajums->close();
    $savienojums->close();
}
?>