<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeTreeDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_tree: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_treedelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_treedelete = new ew.Form("fp_be_localidade_treedelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_be_localidade_treedelete;
    loadjs.done("fp_be_localidade_treedelete");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_be_localidade_treedelete" id="fp_be_localidade_treedelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_tree">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table table-bordered table-hover table-sm ew-table">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->id->Visible) { // id ?>
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_id" class="p_be_localidade_tree_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <th class="<?= $Page->nmLocal->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_nmLocal" class="p_be_localidade_tree_nmLocal"><?= $Page->nmLocal->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th class="<?= $Page->idPai->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_idPai" class="p_be_localidade_tree_idPai"><?= $Page->idPai->caption() ?></span></th>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
        <th class="<?= $Page->onde->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_onde" class="p_be_localidade_tree_onde"><?= $Page->onde->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th class="<?= $Page->nivel->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_nivel" class="p_be_localidade_tree_nivel"><?= $Page->nivel->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
        <th class="<?= $Page->idRegiaoContinente->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_idRegiaoContinente" class="p_be_localidade_tree_idRegiaoContinente"><?= $Page->idRegiaoContinente->caption() ?></span></th>
<?php } ?>
<?php if ($Page->latitude->Visible) { // latitude ?>
        <th class="<?= $Page->latitude->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_latitude" class="p_be_localidade_tree_latitude"><?= $Page->latitude->caption() ?></span></th>
<?php } ?>
<?php if ($Page->longitude->Visible) { // longitude ?>
        <th class="<?= $Page->longitude->headerCellClass() ?>"><span id="elh_p_be_localidade_tree_longitude" class="p_be_localidade_tree_longitude"><?= $Page->longitude->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while (!$Page->Recordset->EOF) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = ROWTYPE_VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->Recordset);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->id->Visible) { // id ?>
        <td<?= $Page->id->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_id" class="el_p_be_localidade_tree_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <td<?= $Page->nmLocal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_nmLocal" class="el_p_be_localidade_tree_nmLocal">
<span<?= $Page->nmLocal->viewAttributes() ?>>
<?= $Page->nmLocal->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <td<?= $Page->idPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_idPai" class="el_p_be_localidade_tree_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
        <td<?= $Page->onde->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_onde" class="el_p_be_localidade_tree_onde">
<span<?= $Page->onde->viewAttributes() ?>>
<?= $Page->onde->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <td<?= $Page->nivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_nivel" class="el_p_be_localidade_tree_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
        <td<?= $Page->idRegiaoContinente->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_idRegiaoContinente" class="el_p_be_localidade_tree_idRegiaoContinente">
<span<?= $Page->idRegiaoContinente->viewAttributes() ?>>
<?= $Page->idRegiaoContinente->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->latitude->Visible) { // latitude ?>
        <td<?= $Page->latitude->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_latitude" class="el_p_be_localidade_tree_latitude">
<span<?= $Page->latitude->viewAttributes() ?>>
<?= $Page->latitude->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->longitude->Visible) { // longitude ?>
        <td<?= $Page->longitude->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_longitude" class="el_p_be_localidade_tree_longitude">
<span<?= $Page->longitude->viewAttributes() ?>>
<?= $Page->longitude->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
    $Page->Recordset->moveNext();
}
$Page->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
