<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeProcessoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_processo: currentTable } });
var currentForm, currentPageID;
var fp_be_processodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_processodelete = new ew.Form("fp_be_processodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_be_processodelete;
    loadjs.done("fp_be_processodelete");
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
<form name="fp_be_processodelete" id="fp_be_processodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_processo">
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
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <th class="<?= $Page->IDnumeroProcesso->headerCellClass() ?>"><span id="elh_p_be_processo_IDnumeroProcesso" class="p_be_processo_IDnumeroProcesso"><?= $Page->IDnumeroProcesso->caption() ?></span></th>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <th class="<?= $Page->numeroProcesso->headerCellClass() ?>"><span id="elh_p_be_processo_numeroProcesso" class="p_be_processo_numeroProcesso"><?= $Page->numeroProcesso->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idProcessoPai->Visible) { // idProcessoPai ?>
        <th class="<?= $Page->idProcessoPai->headerCellClass() ?>"><span id="elh_p_be_processo_idProcessoPai" class="p_be_processo_idProcessoPai"><?= $Page->idProcessoPai->caption() ?></span></th>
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
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_IDnumeroProcesso" class="el_p_be_processo_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <td<?= $Page->numeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_numeroProcesso" class="el_p_be_processo_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<?= $Page->numeroProcesso->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idProcessoPai->Visible) { // idProcessoPai ?>
        <td<?= $Page->idProcessoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_idProcessoPai" class="el_p_be_processo_idProcessoPai">
<span<?= $Page->idProcessoPai->viewAttributes() ?>>
<?= $Page->idProcessoPai->getViewValue() ?></span>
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
