<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoadelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_pessoadelete = new ew.Form("fp_pe_pessoadelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_pe_pessoadelete;
    loadjs.done("fp_pe_pessoadelete");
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
<form name="fp_pe_pessoadelete" id="fp_pe_pessoadelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa">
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
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
        <th class="<?= $Page->idPessoa->headerCellClass() ?>"><span id="elh_p_pe_pessoa_idPessoa" class="p_pe_pessoa_idPessoa"><?= $Page->idPessoa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <th class="<?= $Page->nmPessoa->headerCellClass() ?>"><span id="elh_p_pe_pessoa_nmPessoa" class="p_pe_pessoa_nmPessoa"><?= $Page->nmPessoa->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <th class="<?= $Page->idAreaCon->headerCellClass() ?>"><span id="elh_p_pe_pessoa_idAreaCon" class="p_pe_pessoa_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></th>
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
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
        <td<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_pessoa_idPessoa" class="el_p_pe_pessoa_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <td<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_pessoa_nmPessoa" class="el_p_pe_pessoa_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <td<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_pessoa_idAreaCon" class="el_p_pe_pessoa_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<?= $Page->idAreaCon->getViewValue() ?></span>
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
