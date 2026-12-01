<?php
require 'con_db.php';
if(isset($_POST['id'])){
    $id = htmlspecialchars($_POST['id']);
    $vaicajums = $savienojums->prepare("SELECT * FROM Apdrosinasana_polises WHERE polises_id = ?");

    $vaicajums->bind_param("i", $id);
    $vaicajums->execute();
    $rezultats = $vaicajums->get_result();
    if(!$rezultats){
        die('Kļūda! '.$savienojums->error);
    }

    while($ieraksts = $rezultats->fetch_assoc()){
        $json[] = array(
            'id' => htmlspecialchars($ieraksts['polises_id']),
            'nosaukums' => htmlspecialchars($ieraksts['nosaukums']),
            'apraksts' => htmlspecialchars($ieraksts['apraksts']),
            'bonus1' => htmlspecialchars($ieraksts['bonusi']),
            'bonus2' => htmlspecialchars($ieraksts['bonusi1']),
            'bonus3' => htmlspecialchars($ieraksts['bonusi2']),
            'cena' => htmlspecialchars($ieraksts['cena']),
            'datums' => date("d.m.Y. H:i", strtotime($ieraksts['piev_datums'])),
            'redigesanas_datums' => date("d.m.Y. H:i", strtotime($ieraksts['izm_datums'])),
        );
    }

    $vaicajums->close();
    $savienojums->close();

    $jsonstring = json_encode($json[0]);
    echo $jsonstring;
}
?>