<?php
$page = "atlidziba";
require 'header.php';
?>

<div class="admin-top">
        <h2><i class="fa fa-arrow-down right"></i>Apskati pieteikumus uz atlīdzību</h2>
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
                <th>Cēlonis</th>
                <th>Datums</th>
                <th>Statuss</th>
                <th></th>
            </tr>
            <tbody id="atlidzibas"></tbody>
        </table>
    </div>

<div class="modal" id="modal-admin">
        <div class="modal-box">
            <div class="close-modal" >
                <i class="fas fa-times"></i>
            </div>
                <h2 >Pieteikums uz atlīdzību</h2>
                <form id="atlidzibasForma">
                    <div class="formElements">
                    <label>Vārds *</label>
                    <input type="text" id="vards" required>               
                    <label>Uzvārds *</label>
                    <input type="text" id="uzvards" required>
                    <label >E-pasts *</label>
                    <input type="email" id="epasts" required>
                    <label>Tālrunis *</label>
                    <input type="tel" pattern="[0-9]{8}" id="talrunis" required>
                    <label>Cēlonis *</label>
                    <textarea id="celonis"></textarea>
                    <label>Statuss *</label>
                    <select id="statuss" required>
                        <option value="Nosūtīts">Jauns</option>
                        <option value="Gaida">Gaida</option>
                        <option value="Apstiprināts">Apstiprināts</option>
                        <option value="Noraidīts">Noraidīts</option>
                    </select>
                     <input type="text" id="atl_ID" hidden>
                    </div>

                    <button type="submit" name="nosutit" id="nosutit" class="btn active">Saglabāt</button>
                   
                </form>
                <div id="atlidzibas-informacija"></div>
               
        </div>
    </div>
<?php
require 'footer.php';
?>