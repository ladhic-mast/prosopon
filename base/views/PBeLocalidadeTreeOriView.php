<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeTreeOriView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_tree_ori: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_tree_oriview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_tree_oriview = new ew.Form("fp_be_localidade_tree_oriview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_be_localidade_tree_oriview;
    loadjs.done("fp_be_localidade_tree_oriview");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_be_localidade_tree_oriview" id="fp_be_localidade_tree_oriview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_tree_ori">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
    <tr id="r_nmLocal"<?= $Page->nmLocal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_nmLocal"><?= $Page->nmLocal->caption() ?></span></td>
        <td data-name="nmLocal"<?= $Page->nmLocal->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_nmLocal">
<span<?= $Page->nmLocal->viewAttributes() ?>>
<?= $Page->nmLocal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
    <tr id="r_idPai"<?= $Page->idPai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_idPai"><?= $Page->idPai->caption() ?></span></td>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
    <tr id="r_onde"<?= $Page->onde->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_onde"><?= $Page->onde->caption() ?></span></td>
        <td data-name="onde"<?= $Page->onde->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_onde">
<span<?= $Page->onde->viewAttributes() ?>>
<?= $Page->onde->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
    <tr id="r_nivel"<?= $Page->nivel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_nivel"><?= $Page->nivel->caption() ?></span></td>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
    <tr id="r_idRegiaoContinente"<?= $Page->idRegiaoContinente->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_idRegiaoContinente"><?= $Page->idRegiaoContinente->caption() ?></span></td>
        <td data-name="idRegiaoContinente"<?= $Page->idRegiaoContinente->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_idRegiaoContinente">
<span<?= $Page->idRegiaoContinente->viewAttributes() ?>>
<?= $Page->idRegiaoContinente->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->latitude->Visible) { // latitude ?>
    <tr id="r_latitude"<?= $Page->latitude->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_latitude"><?= $Page->latitude->caption() ?></span></td>
        <td data-name="latitude"<?= $Page->latitude->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_latitude">
<span<?= $Page->latitude->viewAttributes() ?>>
<?= $Page->latitude->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->longitude->Visible) { // longitude ?>
    <tr id="r_longitude"<?= $Page->longitude->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_tree_ori_longitude"><?= $Page->longitude->caption() ?></span></td>
        <td data-name="longitude"<?= $Page->longitude->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_ori_longitude">
<span<?= $Page->longitude->viewAttributes() ?>>
<?= $Page->longitude->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
