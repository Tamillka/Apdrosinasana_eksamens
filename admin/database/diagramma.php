<?php
require "con_db.php";

$datumi = [];
for ($i = 5; $i >= 0; $i--) {
    $datumi[] = date("Y-m-d", strtotime("-$i days"));
}

$sql = "SELECT DATE(piev_datums) as datuma_diena, COUNT(*) as pieteikumu_skaits
        FROM Apdrosinasana_pieteikumi
        WHERE radits = 1 
        AND piev_datums >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY datuma_diena
        ORDER BY datuma_diena";
$result = $savienojums->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[$row['datuma_diena']] = $row['pieteikumu_skaits'];
}


$finalData = [];
foreach ($datumi as $datums) {
    $finalData[] = [
        'datuma_diena' => $datums,
        'pieteikumu_skaits' => $data[$datums] ?? 0
    ];
}


echo "<script>
    const chartData = " . json_encode($finalData) . ";
</script>";
?>