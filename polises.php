<?php
require 'admin/database/con_db.php';

$vaicajums = "SELECT * FROM Apdrosinasana_polises where radits=1 ORDER BY piev_datums";
$rezultats = mysqli_query($savienojums, $vaicajums);

while($ieraksts = $rezultats->fetch_assoc()){
    $json[] = array(
        'id' => htmlspecialchars($ieraksts['polises_id']),
        'nosaukums' => htmlspecialchars($ieraksts['nosaukums']),
        'apraksts' => htmlspecialchars($ieraksts['apraksts']),
        'bonusi' => htmlspecialchars($ieraksts['bonusi']),
        'bonusi1' => htmlspecialchars($ieraksts['bonusi1']),
        'bonusi2' => htmlspecialchars($ieraksts['bonusi2']),
        'cena' => htmlspecialchars($ieraksts['cena']),
        'bilde' => 'data:image/jpeg;base64,' . base64_encode($ieraksts['bilde']),
        'datums' => date("d.m.Y. H:i", strtotime($ieraksts['piev_datums'])),
    );
}



$jsonstring = json_encode($json);
echo $jsonstring;

?>