<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInSuperadaDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_superada: currentTable } });
var currentForm, currentPageID;
var fp_in_superadadelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_superadadelete = new ew.Form("fp_in_superadadelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_in_superadadelete;
    loadjs.done("fp_in_superadadelete");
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
<form name="fp_in_superadadelete" id="fp_in_superadadelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_superada">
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
<?php if ($Page->idSup->Visible) { // idSup ?>
        <th class="<?= $Page->idSup->headerCellClass() ?>"><span id="elh_p_in_superada_idSup" class="p_in_superada_idSup"><?= $Page->idSup->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idFica->Visible) { // idFica ?>
        <th class="<?= $Page->idFica->headerCellClass() ?>"><span id="elh_p_in_superada_idFica" class="p_in_superada_idFica"><?= $Page->idFica->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
        <th class="<?= $Page->nmSai->headerCellClass() ?>"><span id="elh_p_in_superada_nmSai" class="p_in_superada_nmSai"><?= $Page->nmSai->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idSai->Visible) { // idSai ?>
        <th class="<?= $Page->idSai->headerCellClass() ?>"><span id="elh_p_in_superada_idSai" class="p_in_superada_idSai"><?= $Page->idSai->caption() ?></span></th>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <th class="<?= $Page->por->headerCellClass() ?>"><span id="elh_p_in_superada_por" class="p_in_superada_por"><?= $Page->por->caption() ?></span></th>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <th class="<?= $Page->quando->headerCellClass() ?>"><span id="elh_p_in_superada_quando" class="p_in_superada_quando"><?= $Page->quando->caption() ?></span></th>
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
<?php if ($Page->idSup->Visible) { // idSup ?>
        <td<?= $Page->idSup->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idSup" class="el_p_in_superada_idSup">
<span<?= $Page->idSup->viewAttributes() ?>>
<?= $Page->idSup->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idFica->Visible) { // idFica ?>
        <td<?= $Page->idFica->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idFica" class="el_p_in_superada_idFica">
<span<?= $Page->idFica->viewAttributes() ?>>
<?= $Page->idFica->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
        <td<?= $Page->nmSai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_nmSai" class="el_p_in_superada_nmSai">
<span<?= $Page->nmSai->viewAttributes() ?>>
<?= $Page->nmSai->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idSai->Visible) { // idSai ?>
        <td<?= $Page->idSai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idSai" class="el_p_in_superada_idSai">
<span<?= $Page->idSai->viewAttributes() ?>>
<?= $Page->idSai->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <td<?= $Page->por->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_por" class="el_p_in_superada_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <td<?= $Page->quando->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_quando" class="el_p_in_superada_quando">
<span<?= $Page->quando->viewAttributes() ?>>
<?= $Page->quando->getViewValue() ?></span>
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
