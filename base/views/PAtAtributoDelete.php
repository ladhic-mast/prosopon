<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PAtAtributoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_at_atributo: currentTable } });
var currentForm, currentPageID;
var fp_at_atributodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_at_atributodelete = new ew.Form("fp_at_atributodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_at_atributodelete;
    loadjs.done("fp_at_atributodelete");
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
<form name="fp_at_atributodelete" id="fp_at_atributodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_at_atributo">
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
<?php if ($Page->idAtributo->Visible) { // idAtributo ?>
        <th class="<?= $Page->idAtributo->headerCellClass() ?>"><span id="elh_p_at_atributo_idAtributo" class="p_at_atributo_idAtributo"><?= $Page->idAtributo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
        <th class="<?= $Page->nmAtributo->headerCellClass() ?>"><span id="elh_p_at_atributo_nmAtributo" class="p_at_atributo_nmAtributo"><?= $Page->nmAtributo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
        <th class="<?= $Page->vlAtributo->headerCellClass() ?>"><span id="elh_p_at_atributo_vlAtributo" class="p_at_atributo_vlAtributo"><?= $Page->vlAtributo->caption() ?></span></th>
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
<?php if ($Page->idAtributo->Visible) { // idAtributo ?>
        <td<?= $Page->idAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_idAtributo" class="el_p_at_atributo_idAtributo">
<span<?= $Page->idAtributo->viewAttributes() ?>>
<?= $Page->idAtributo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
        <td<?= $Page->nmAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_nmAtributo" class="el_p_at_atributo_nmAtributo">
<span<?= $Page->nmAtributo->viewAttributes() ?>>
<?= $Page->nmAtributo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
        <td<?= $Page->vlAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_vlAtributo" class="el_p_at_atributo_vlAtributo">
<span<?= $Page->vlAtributo->viewAttributes() ?>>
<?= $Page->vlAtributo->getViewValue() ?></span>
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
