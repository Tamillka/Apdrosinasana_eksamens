<?php
require 'con_db.php';

// Izveido SQL vaicājumu
$vaicajums = "SELECT * FROM Apdrosinasana_polises WHERE radits=1 ORDER BY polises_id DESC";
$rezultats = mysqli_query($savienojums, $vaicajums);

// Sagatavo masīvu JSON datiem
$json = [];

// Iterē cauri katrai rindai
while ($ieraksts = $rezultats->fetch_assoc()) {
    // MIME tipa noteikšana tikai attēla laukam
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->buffer($ieraksts['bilde']);

    // Sagatavo JSON ierakstu
    $json[] = array(
        'id' => htmlspecialchars($ieraksts['polises_id']),
        'nosaukums' => htmlspecialchars($ieraksts['nosaukums']),
        'apraksts' => htmlspecialchars($ieraksts['apraksts']),
        'bonusi' => htmlspecialchars($ieraksts['bonusi']),
        'bonusi1' => htmlspecialchars($ieraksts['bonusi1']),
        'bonusi2' => htmlspecialchars($ieraksts['bonusi2']),
        'cena' => htmlspecialchars($ieraksts['cena']),
        // Kodē attēlu kā Base64 un norāda MIME tipu
        'bilde' => 'data:' . $mime_type . ';base64,' . base64_encode($ieraksts['bilde']),
        'datums' => date("d.m.Y. H:i", strtotime($ieraksts['piev_datums'])),
        'redigesanas_datums' => date("d.m.Y. H:i", strtotime($ieraksts['izm_datums'])),
    );
}

// Pārvērš masīvu JSON formātā un atgriež rezultātu
$jsonstring = json_encode($json);
echo $jsonstring;
?>