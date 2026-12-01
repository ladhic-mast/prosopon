<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeAtaDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_ata: currentTable } });
var currentForm, currentPageID;
var fp_be_atadelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_atadelete = new ew.Form("fp_be_atadelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_be_atadelete;
    loadjs.done("fp_be_atadelete");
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
<form name="fp_be_atadelete" id="fp_be_atadelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_ata">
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
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <th class="<?= $Page->IDnumeroAta->headerCellClass() ?>"><span id="elh_p_be_ata_IDnumeroAta" class="p_be_ata_IDnumeroAta"><?= $Page->IDnumeroAta->caption() ?></span></th>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <th class="<?= $Page->numeroAta->headerCellClass() ?>"><span id="elh_p_be_ata_numeroAta" class="p_be_ata_numeroAta"><?= $Page->numeroAta->caption() ?></span></th>
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
        <th class="<?= $Page->dtAta->headerCellClass() ?>"><span id="elh_p_be_ata_dtAta" class="p_be_ata_dtAta"><?= $Page->dtAta->caption() ?></span></th>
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
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <td<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_IDnumeroAta" class="el_p_be_ata_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<?= $Page->IDnumeroAta->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <td<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_numeroAta" class="el_p_be_ata_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<?= $Page->numeroAta->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
        <td<?= $Page->dtAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_dtAta" class="el_p_be_ata_dtAta">
<span<?= $Page->dtAta->viewAttributes() ?>>
<?= $Page->dtAta->getViewValue() ?></span>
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
