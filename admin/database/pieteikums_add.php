<?php

if(isset($_POST["vards"], $_POST["uzvards"], $_POST["epasts"], $_POST["talrunis"], $_POST["statuss"], $_POST["id_polise"])){
    require "con_db.php";

    $vards = htmlspecialchars($_POST['vards']);
    $uzvards = htmlspecialchars($_POST['uzvards']);
    $epasts = htmlspecialchars($_POST['epasts']);
    $talrunis = htmlspecialchars($_POST['talrunis']);
    $statuss = htmlspecialchars($_POST['statuss']);
    $id_polise = htmlspecialchars($_POST['id_polise']);

    if(!empty($vards) && !empty($uzvards) && !empty($epasts) && !empty($talrunis) && !empty($statuss) && !empty($id_polise)){
        $vaicajums = $savienojums->prepare(
            "INSERT INTO Apdrosinasana_pieteikumi (vards, uzvards, epasts, talrunis, statuss, id_polise) 
            VALUES (?, ?, ?, ?, ?, ?)"
        );
        $vaicajums->bind_param("sssssi", $vards, $uzvards, $epasts, $talrunis, $statuss, $id_polise);
        if($vaicajums->execute()){
            echo "Pieteikums veiksmīgi nosūtīts!";
        } else {
            echo "Kļūda sistēmā!".$vaicajums->error;
        }
        $vaicajums->close();
        $savienojums->close();
    } else {
        echo "Visi ievades lauki nav aizpildīti!";
    }
} else {
    echo "Nepilnīgi dati!";
}
?>