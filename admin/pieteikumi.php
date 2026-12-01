<?php
$page = "pieteikumi";
require 'header.php';
?>

<div class="admin-top">
        <h2><i class="fa fa-arrow-down right"></i>Apskati pieteikumus uz polisēm</h2>
        <a class="btn-sm" id="new-btn"><i class="fa fa-plus"></i> Pievienot jaunu</a>
</div>

<div class="admin-main">
        <table>
            <tr>
                <th>ID</th>
                <th>Vards</th>
                <th>Uzvards</th>
                <th>E-pasts</th>
                <th>Talrunis</th>
                <th>Polise</th>
                <th>Datums</th>
                <th>Statuss</th>
                <th></th>
            </tr>
            <tbody id="pieteikumi"></tbody>
    </table>
    </div>

    <div class="modal" id="modal-admin">
        <div class="modal-box">
            <div class="close-modal" >
                <i class="fas fa-times"></i>
            </div>
                <h2 >Pieteikums</h2>
                <form id="pieteikumaForma">
                    <div class="formElements">
                    <label>Vārds *</label>
                    <input type="text" id="vards" required>               
                    <label>Uzvārds *</label>
                    <input type="text" id="uzvards" required>
                    <label >E-pasts *</label>
                    <input type="email" id="epasts" required>
                    <label>Tālrunis *</label>
                    <input type="tel" pattern="[0-9]{8}" id="talrunis" required>
                    <label for="polises-select">Polise *</label>
                    <select id="polises-select" name="id_polise" required>
            <option value="" disabled selected>Izvēlieties polisi</option>
        </select>
                    <label>Statuss:</label>
                    <select id="statuss" required>
                        <option value="Nosūtīts">Jauns</option>
                        <option value="Atvērts">Atvērts</option>
                        <option value="Apstiprināts">Apstiprināts</option>
                    </select>
                     <input type="text" id="piet_ID" hidden>
                    </div>

                    <button type="submit" name="nosutit" id="nosutit" class="btn active">Saglabāt</button>
                   
                </form>
                <div id="pieteikuma-informacija"></div>
               
        </div>
    </div>

<?php
require 'footer.php';
?>