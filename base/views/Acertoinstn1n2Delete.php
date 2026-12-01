<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Acertoinstn1n2Delete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { acertoinstn1n2: currentTable } });
var currentForm, currentPageID;
var facertoinstn1n2delete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    facertoinstn1n2delete = new ew.Form("facertoinstn1n2delete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = facertoinstn1n2delete;
    loadjs.done("facertoinstn1n2delete");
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
<form name="facertoinstn1n2delete" id="facertoinstn1n2delete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="acertoinstn1n2">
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
        <th class="<?= $Page->id->headerCellClass() ?>"><span id="elh_acertoinstn1n2_id" class="acertoinstn1n2_id"><?= $Page->id->caption() ?></span></th>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
        <th class="<?= $Page->acao->headerCellClass() ?>"><span id="elh_acertoinstn1n2_acao" class="acertoinstn1n2_acao"><?= $Page->acao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idNivel1->Visible) { // idNivel1 ?>
        <th class="<?= $Page->idNivel1->headerCellClass() ?>"><span id="elh_acertoinstn1n2_idNivel1" class="acertoinstn1n2_idNivel1"><?= $Page->idNivel1->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idPaiN2->Visible) { // idPaiN2 ?>
        <th class="<?= $Page->idPaiN2->headerCellClass() ?>"><span id="elh_acertoinstn1n2_idPaiN2" class="acertoinstn1n2_idPaiN2"><?= $Page->idPaiN2->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idNivel2->Visible) { // idNivel2 ?>
        <th class="<?= $Page->idNivel2->headerCellClass() ?>"><span id="elh_acertoinstn1n2_idNivel2" class="acertoinstn1n2_idNivel2"><?= $Page->idNivel2->caption() ?></span></th>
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
<span id="el<?= $Page->RowCount ?>_acertoinstn1n2_id" class="el_acertoinstn1n2_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
        <td<?= $Page->acao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_acertoinstn1n2_acao" class="el_acertoinstn1n2_acao">
<span<?= $Page->acao->viewAttributes() ?>>
<?= $Page->acao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idNivel1->Visible) { // idNivel1 ?>
        <td<?= $Page->idNivel1->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_acertoinstn1n2_idNivel1" class="el_acertoinstn1n2_idNivel1">
<span<?= $Page->idNivel1->viewAttributes() ?>>
<?= $Page->idNivel1->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idPaiN2->Visible) { // idPaiN2 ?>
        <td<?= $Page->idPaiN2->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_acertoinstn1n2_idPaiN2" class="el_acertoinstn1n2_idPaiN2">
<span<?= $Page->idPaiN2->viewAttributes() ?>>
<?= $Page->idPaiN2->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idNivel2->Visible) { // idNivel2 ?>
        <td<?= $Page->idNivel2->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_acertoinstn1n2_idNivel2" class="el_acertoinstn1n2_idNivel2">
<span<?= $Page->idNivel2->viewAttributes() ?>>
<?= $Page->idNivel2->getViewValue() ?></span>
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
