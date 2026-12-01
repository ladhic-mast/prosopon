<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeSuperadoRevertidoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_superado_revertido: currentTable } });
var currentForm, currentPageID;
var fp_pe_superado_revertidodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_superado_revertidodelete = new ew.Form("fp_pe_superado_revertidodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_pe_superado_revertidodelete;
    loadjs.done("fp_pe_superado_revertidodelete");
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
<form name="fp_pe_superado_revertidodelete" id="fp_pe_superado_revertidodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_superado_revertido">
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
<?php if ($Page->idRevertido->Visible) { // idRevertido ?>
        <th class="<?= $Page->idRevertido->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_idRevertido" class="p_pe_superado_revertido_idRevertido"><?= $Page->idRevertido->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
        <th class="<?= $Page->idSuperado->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_idSuperado" class="p_pe_superado_revertido_idSuperado"><?= $Page->idSuperado->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
        <th class="<?= $Page->idPessoa->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_idPessoa" class="p_pe_superado_revertido_idPessoa"><?= $Page->idPessoa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idPessoaOri->Visible) { // idPessoaOri ?>
        <th class="<?= $Page->idPessoaOri->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_idPessoaOri" class="p_pe_superado_revertido_idPessoaOri"><?= $Page->idPessoaOri->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
        <th class="<?= $Page->nmPessoaOri->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_nmPessoaOri" class="p_pe_superado_revertido_nmPessoaOri"><?= $Page->nmPessoaOri->caption() ?></span></th>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <th class="<?= $Page->por->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_por" class="p_pe_superado_revertido_por"><?= $Page->por->caption() ?></span></th>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <th class="<?= $Page->quando->headerCellClass() ?>"><span id="elh_p_pe_superado_revertido_quando" class="p_pe_superado_revertido_quando"><?= $Page->quando->caption() ?></span></th>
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
<?php if ($Page->idRevertido->Visible) { // idRevertido ?>
        <td<?= $Page->idRevertido->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_idRevertido" class="el_p_pe_superado_revertido_idRevertido">
<span<?= $Page->idRevertido->viewAttributes() ?>>
<?= $Page->idRevertido->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
        <td<?= $Page->idSuperado->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_idSuperado" class="el_p_pe_superado_revertido_idSuperado">
<span<?= $Page->idSuperado->viewAttributes() ?>>
<?= $Page->idSuperado->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
        <td<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_idPessoa" class="el_p_pe_superado_revertido_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idPessoaOri->Visible) { // idPessoaOri ?>
        <td<?= $Page->idPessoaOri->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_idPessoaOri" class="el_p_pe_superado_revertido_idPessoaOri">
<span<?= $Page->idPessoaOri->viewAttributes() ?>>
<?= $Page->idPessoaOri->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
        <td<?= $Page->nmPessoaOri->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_nmPessoaOri" class="el_p_pe_superado_revertido_nmPessoaOri">
<span<?= $Page->nmPessoaOri->viewAttributes() ?>>
<?= $Page->nmPessoaOri->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <td<?= $Page->por->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_por" class="el_p_pe_superado_revertido_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <td<?= $Page->quando->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_superado_revertido_quando" class="el_p_pe_superado_revertido_quando">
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
