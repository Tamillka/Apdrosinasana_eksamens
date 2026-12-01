<?php
require 'con_db.php';

// SQL vaicājums ar JOIN, lai pievienotu polises nosaukumu
$vaicajums = "
    SELECT p.pieteikums_id, p.vards, p.uzvards, p.epasts, p.talrunis, p.statuss, p.piev_datums, pol.nosaukums AS polise_nosaukums 
    FROM Apdrosinasana_pieteikumi AS p
    LEFT JOIN Apdrosinasana_polises AS pol
    ON p.id_polise = pol.polises_id
    WHERE p.radits = 1
    ORDER BY p.pieteikums_id DESC
";

$rezultats = mysqli_query($savienojums, $vaicajums);

$json = [];
while ($ieraksts = $rezultats->fetch_assoc()) {
    $json[] = array(
        'id' => htmlspecialchars($ieraksts['pieteikums_id']),
        'vards' => htmlspecialchars($ieraksts['vards']),
        'uzvards' => htmlspecialchars($ieraksts['uzvards']),
        'epasts' => htmlspecialchars($ieraksts['epasts']),
        'talrunis' => htmlspecialchars($ieraksts['talrunis']),
        'statuss' => htmlspecialchars($ieraksts['statuss']),
        'datums' => date("d.m.Y. H:i", strtotime($ieraksts['piev_datums'])),
        'polise' => htmlspecialchars($ieraksts['polise_nosaukums'] ?? 'N/A') // 'N/A', ja nosaukums nav pieejams
    );
}

echo json_encode($json);
?>