<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInInstituicaoTreeDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_instituicao_tree: currentTable } });
var currentForm, currentPageID;
var fp_in_instituicao_treedelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_instituicao_treedelete = new ew.Form("fp_in_instituicao_treedelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_in_instituicao_treedelete;
    loadjs.done("fp_in_instituicao_treedelete");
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
<form name="fp_in_instituicao_treedelete" id="fp_in_instituicao_treedelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_instituicao_tree">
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
<?php if ($Page->idInstit->Visible) { // idInstit ?>
        <th class="<?= $Page->idInstit->headerCellClass() ?>"><span id="elh_p_in_instituicao_tree_idInstit" class="p_in_instituicao_tree_idInstit"><?= $Page->idInstit->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th class="<?= $Page->nivel->headerCellClass() ?>"><span id="elh_p_in_instituicao_tree_nivel" class="p_in_instituicao_tree_nivel"><?= $Page->nivel->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <th class="<?= $Page->nmInstit->headerCellClass() ?>"><span id="elh_p_in_instituicao_tree_nmInstit" class="p_in_instituicao_tree_nmInstit"><?= $Page->nmInstit->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th class="<?= $Page->idPai->headerCellClass() ?>"><span id="elh_p_in_instituicao_tree_idPai" class="p_in_instituicao_tree_idPai"><?= $Page->idPai->caption() ?></span></th>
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
<?php if ($Page->idInstit->Visible) { // idInstit ?>
        <td<?= $Page->idInstit->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_idInstit" class="el_p_in_instituicao_tree_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<?= $Page->idInstit->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <td<?= $Page->nivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_nivel" class="el_p_in_instituicao_tree_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <td<?= $Page->nmInstit->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_nmInstit" class="el_p_in_instituicao_tree_nmInstit">
<span<?= $Page->nmInstit->viewAttributes() ?>>
<?= $Page->nmInstit->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <td<?= $Page->idPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_idPai" class="el_p_in_instituicao_tree_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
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
