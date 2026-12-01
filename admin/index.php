<?php
$page = "galvena";
require 'header.php';
require "database/diagramma.php";
?>

<div class="kopejainfo">
        <div class="info-panel">
            <?php require "database/kopsavilkums.php" ?>
                <div class="box flex"> 
                    <div class="informacija">
                        <h2><?php echo $jauni_pieteikumi; ?></h2>
                        <div class="divider"></div>
                        <p>Jauni pieteikumi polisēm</p>
                    </div>
                    <i class="fa-regular fa-lightbulb"></i>
                </div>
                <div class="box flex"> 
                    <div class="informacija">
                        <h2><?php echo $visi_pieteikumi; ?></h2>
                        <div class="divider"></div>
                        <p>Pieteikumi polisēm kopā</p>
                    </div>
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div class="box flex"> 
                    <div class="informacija">
                        <h2><?php echo $polises; ?></h2>
                        <div class="divider"></div>
                        <p>Polises kopā</p>
                    </div>
                    <i class="fa fa-lock"></i>
                </div>
                <div class="box flex"> 
                    <div class="informacija">
                        <h2><?php echo $visi_pieteikumiAtl; ?></h2>
                        <div class="divider"></div>
                        <p>Pieteikumi uz atlīdzību</p>
                    </div>
                    <i class="fa-solid fa-handshake-angle"></i>
                </div>
            </div>
            </div>
       

        <div class="twoboxes">
            <div class="jaunakie">
                <h2>Jaunākie pieteikumi polisēm</h2>
                <table class="admin-table bottom">
                <tr>
                    <th>Vārds, uzvārds</th>
                    <th>Polise</th>
                    <th>Datums</th>
                    <th>Statuss</th>
                </tr>
                <?php
                $piet_SQL = "
    SELECT  p.vards, p.uzvards, p.statuss, p.piev_datums, pol.nosaukums AS polise_nosaukums 
    FROM Apdrosinasana_pieteikumi AS p LEFT JOIN Apdrosinasana_polises AS pol ON p.id_polise = pol.polises_id
    WHERE p.radits = 1
    ORDER BY p.pieteikums_id DESC limit 5
";
                $atlasa_piet_SQL = mysqli_query($savienojums, $piet_SQL);
                
                while($pieteikums = mysqli_fetch_array($atlasa_piet_SQL)){
                    echo "
                    <tr>
                    <td>{$pieteikums['vards']} {$pieteikums['uzvards']}</td>
                     <td>{$pieteikums['polise_nosaukums']}</td>
                  
                    <td>".date("d.m.Y. H:i", strtotime($pieteikums['piev_datums']))."</td>
                      <td>{$pieteikums['statuss']}</td>
                    </tr>
                    ";
                }

                ?>
            </table>
            <h2>Pēdējās nedēļas pieteikumi polisēm</h2>
            <canvas id="pieteikumuDiagramma" max-height="210"></canvas>

            </div>
            <div class="jaunakie">
            <h2>Pēdējas pievienotas polises</h2>
            <table class="admin-table polises">
                <tr>
                    <th>Nosaukums</th>
                    <th>bilde</th>
                    <th>Datums</th>
                </tr>
                <?php
$pol_SQL = "SELECT * FROM Apdrosinasana_polises WHERE radits = 1 ORDER BY piev_datums DESC LIMIT 5";
$atlasa_pol_SQL = mysqli_query($savienojums, $pol_SQL);

while ($polise = mysqli_fetch_array($atlasa_pol_SQL)) {
    // Base64 kodējam BLOB datus
    $bilde_base64 = base64_encode($polise['bilde']);
    
    // MIME tips, jānodrošina, ka attēli tiek glabāti ar atbilstošu tipu
    $mime_type = 'image/jpeg'; // Vai mainiet uz 'image/png' vai citu, ja nepieciešams

    echo "
    <tr>
        <td>{$polise['nosaukums']}</td>
        <td><img src='data:$mime_type;base64,$bilde_base64' style='width:100px; height:auto;'></td>
        <td>" . date("d.m.Y. H:i", strtotime($polise['piev_datums'])) . "</td>
    </tr>
    ";
}
?>
            </table>
            <h2>Pēdējie pieteikumi uz atlīdzību</h2>

            <table>
                <tr>
                    <th>Vārds, uzvārds</th>
                    <th>Datums</th>
                    <th>Statuss</th>
                </tr>
                <?php
                $atl_SQL = "SELECT * FROM Apdrosinasana_atlidziba where radits = 1 ORDER BY piev_datums DESC LIMIT 5";
                $atlasa_atl_SQL = mysqli_query($savienojums, $atl_SQL);
                
                while($atlidziba = mysqli_fetch_array($atlasa_atl_SQL)){
                    echo "
                    <tr>
                    <td>{$atlidziba['vards']} {$atlidziba['uzvards']}</td>
                  
                    <td>".date("d.m.Y. H:i", strtotime($atlidziba['piev_datums']))."</td>
                      <td>{$atlidziba['statuss']}</td>
                    </tr>
                    ";
                }

                ?>
            </table>
            
            </div>
        </div>
    

<?php
require 'footer.php';
?>
