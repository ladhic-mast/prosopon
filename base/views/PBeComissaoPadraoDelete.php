<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeComissaoPadraoDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_comissao_padrao: currentTable } });
var currentForm, currentPageID;
var fp_be_comissao_padraodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_comissao_padraodelete = new ew.Form("fp_be_comissao_padraodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_be_comissao_padraodelete;
    loadjs.done("fp_be_comissao_padraodelete");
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
<form name="fp_be_comissao_padraodelete" id="fp_be_comissao_padraodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_comissao_padrao">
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
<?php if ($Page->idComissaoPadrao->Visible) { // idComissaoPadrao ?>
        <th class="<?= $Page->idComissaoPadrao->headerCellClass() ?>"><span id="elh_p_be_comissao_padrao_idComissaoPadrao" class="p_be_comissao_padrao_idComissaoPadrao"><?= $Page->idComissaoPadrao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
        <th class="<?= $Page->comissaoPadrao->headerCellClass() ?>"><span id="elh_p_be_comissao_padrao_comissaoPadrao" class="p_be_comissao_padrao_comissaoPadrao"><?= $Page->comissaoPadrao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <th class="<?= $Page->idAreaCon->headerCellClass() ?>"><span id="elh_p_be_comissao_padrao_idAreaCon" class="p_be_comissao_padrao_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></th>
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
<?php if ($Page->idComissaoPadrao->Visible) { // idComissaoPadrao ?>
        <td<?= $Page->idComissaoPadrao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_comissao_padrao_idComissaoPadrao" class="el_p_be_comissao_padrao_idComissaoPadrao">
<span<?= $Page->idComissaoPadrao->viewAttributes() ?>>
<?= $Page->idComissaoPadrao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
        <td<?= $Page->comissaoPadrao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_comissao_padrao_comissaoPadrao" class="el_p_be_comissao_padrao_comissaoPadrao">
<span<?= $Page->comissaoPadrao->viewAttributes() ?>>
<?= $Page->comissaoPadrao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <td<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_comissao_padrao_idAreaCon" class="el_p_be_comissao_padrao_idAreaCon">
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
