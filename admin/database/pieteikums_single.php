<?php
require 'con_db.php';

if (isset($_POST['id'])) {
    $id = htmlspecialchars($_POST['id']);

    // Sagatavojam SQL pieprasījumu ar JOIN, lai iegūtu polises nosaukumu
    $vaicajums = $savienojums->prepare("
        SELECT 
            pieteikumi.pieteikums_id AS id,
            pieteikumi.vards,
            pieteikumi.uzvards,
            pieteikumi.epasts,
            pieteikumi.talrunis,
            pieteikumi.piev_datums,
            pieteikumi.izm_datums,
            pieteikumi.statuss,
            polises.nosaukums AS polise_nosaukums,
            pieteikumi.id_polise 
        FROM Apdrosinasana_pieteikumi pieteikumi
        LEFT JOIN Apdrosinasana_polises polises
        ON pieteikumi.id_polise = polises.polises_id
        WHERE pieteikumi.pieteikums_id = ?
    ");
    $vaicajums->bind_param("i", $id);

    if ($vaicajums->execute()) {
        $rezultats = $vaicajums->get_result();

        if ($rezultats->num_rows > 0) {
            $ieraksts = $rezultats->fetch_assoc();

            // Datu formatēšana un izvade JSON formātā
            $json = [
                'id' => htmlspecialchars($ieraksts['id']),
                'vards' => htmlspecialchars($ieraksts['vards']),
                'uzvards' => htmlspecialchars($ieraksts['uzvards']),
                'epasts' => htmlspecialchars($ieraksts['epasts']),
                'talrunis' => htmlspecialchars($ieraksts['talrunis']),
                'datums' => date("d.m.Y. H:i", strtotime($ieraksts['piev_datums'])),
                'redigesanas_datums' => date("d.m.Y. H:i", strtotime($ieraksts['izm_datums'])),
                'statuss' => htmlspecialchars($ieraksts['statuss']),
                'polise_nosaukums' => htmlspecialchars($ieraksts['polise_nosaukums']), // Polises nosaukums
                'id_polise' => htmlspecialchars($ieraksts['id_polise']) // Polises ID
            ];

            echo json_encode($json); // Atgriežam visus datus JSON formātā
        } else {
            echo json_encode(['error' => 'Nav atrasts ieraksts ar šo ID!']);
        }
    } else {
        echo json_encode(['error' => 'Nevarēja izpildīt vaicājumu: ' . $savienojums->error]);
    }

    $vaicajums->close();
    $savienojums->close();
} else {
    echo json_encode(['error' => 'ID netika nosūtīts!']);
}