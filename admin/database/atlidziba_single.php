<?php
require 'con_db.php';
if(isset($_POST['id'])){
    $id = htmlspecialchars($_POST['id']);
    $vaicajums = $savienojums->prepare("SELECT * FROM Apdrosinasana_atlidziba WHERE atlidziba_id = ?");

    $vaicajums->bind_param("i", $id);
    $vaicajums->execute();
    $rezultats = $vaicajums->get_result();
    if(!$rezultats){
        die('Kļūda! '.$savienojums->error);
    }

    while($ieraksts = $rezultats->fetch_assoc()){
        $json[] = array(
            'id' => htmlspecialchars($ieraksts['atlidziba_id']),
            'vards' => htmlspecialchars($ieraksts['vards']),
            'uzvards' => htmlspecialchars($ieraksts['uzvards']),
            'epasts' => htmlspecialchars($ieraksts['epasts']),
            'talrunis' => htmlspecialchars($ieraksts['talrunis']),
            'celonis' => htmlspecialchars($ieraksts['celonis']),
            'statuss' => htmlspecialchars($ieraksts['statuss']),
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