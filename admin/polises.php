<?php
$page = "polises";
require 'header.php';
?>

<div class="admin-top">
    <h2><i class="fa fa-arrow-down right"></i>Apskati visas polises</h2>
    <a class="btn-sm" id="new-btn"><i class="fa fa-plus"></i> Pievienot jaunu</a>
</div>

<div class="admin-main">
    <table id="polisesTab">
        <tr>
            <th>ID</th>
            <th>Nosaukums</th>
            <th>Cena</th>
            <th>Bilde</th>
            <th>Datums</th>
            <th></th>

        </tr>
        <tbody id="polisess"></tbody>
    </table>
</div>



<div class="modal" id="modal-admin">
    <div class="modal-box">
        <div class="close-modal">
            <i class="fas fa-times"></i>
        </div>
        <h2>Polise</h2>
        <form id="polisesForma" enctype="multipart/form-data">
            <div class="formElements">
                <label>Nosaukums *</label>
                <input type="text" id="nosaukums" name="nosaukums" required>
                <label>Apraksts *</label>
                <textarea id="apraksts" name="apraksts" required></textarea>
                <label>1. bonuss *</label>
                <input type="text" id="bonus1" name="bonus1" required>
                <label>2. bonuss *</label>
                <input type="text" id="bonus2" name="bonus2" required>
                <label>3. bonuss *</label>
                <input type="text" id="bonus3" name="bonus3" required>
                <label>Cena *</label>
                <input type="text" id="cena" name="cena" required>
                <label>Bilde *</label>
                <input type="file" id="bilde" name="bilde" accept="image/*">
                <img id="preview-image" style="max-width: 200px; display: none;">
                <input type="hidden" id="pol_ID" name="id">
            </div>
            <button type="submit" name="nosutit" id="nosutit" class="btn active">Saglabāt</button>
        </form>
        <div id="polises-informacija"></div>

    </div>
</div>


<?php
require 'footer.php';
?>