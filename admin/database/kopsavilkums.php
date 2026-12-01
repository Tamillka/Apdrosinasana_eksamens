<?php
# 1.statistika
$jauni_pieteikumi_SQL = "SELECT COUNT(pieteikums_id) from Apdrosinasana_pieteikumi where statuss = 'Nosūtīts' and radits=1";
$atlasa_jauni_pieteikumi = mysqli_query($savienojums, $jauni_pieteikumi_SQL);

while($ieraksts = mysqli_fetch_array($atlasa_jauni_pieteikumi)){
    $jauni_pieteikumi = "{$ieraksts['COUNT(pieteikums_id)']}";
}

# 2.statistika
$pieteikumi_SQL = "SELECT COUNT(pieteikums_id) from Apdrosinasana_pieteikumi where radits=1";
$atlasa_pieteikumi = mysqli_query($savienojums, $pieteikumi_SQL);

while($ieraksts = mysqli_fetch_array($atlasa_pieteikumi)){
    $visi_pieteikumi = "{$ieraksts['COUNT(pieteikums_id)']}";
}

# 3.statistika
$polises_SQL = "SELECT COUNT(polises_id) from Apdrosinasana_polises where radits=1";
$atlasa_polises = mysqli_query($savienojums, $polises_SQL);

while($ieraksts = mysqli_fetch_array($atlasa_polises)){
    $polises = "{$ieraksts['COUNT(polises_id)']}";
}

# 4.statistika
$pieteikumiAtl_SQL = "SELECT COUNT(atlidziba_id) from Apdrosinasana_atlidziba where radits=1";
$atlasa_pieteikumiAtl = mysqli_query($savienojums, $pieteikumiAtl_SQL);

while($ieraksts = mysqli_fetch_array($atlasa_pieteikumiAtl)){
    $visi_pieteikumiAtl = "{$ieraksts['COUNT(atlidziba_id)']}";
}
?>