<?php
require 'con_db.php';

$vaicajums = "SELECT * FROM Apdrosinasana_atlidziba WHERE radits = 1 ORDER BY atlidziba_id DESC";
$rezultats = mysqli_query($savienojums, $vaicajums);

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
    );
}

$jsonstring = json_encode($json);
echo $jsonstring;
?>