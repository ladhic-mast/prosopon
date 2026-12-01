<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PAtAtributoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_at_atributo: currentTable } });
var currentForm, currentPageID;
var fp_at_atributoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_at_atributoview = new ew.Form("fp_at_atributoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_at_atributoview;
    loadjs.done("fp_at_atributoview");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_at_atributoview" id="fp_at_atributoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_at_atributo">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idAtributo->Visible) { // idAtributo ?>
    <tr id="r_idAtributo"<?= $Page->idAtributo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_at_atributo_idAtributo"><?= $Page->idAtributo->caption() ?></span></td>
        <td data-name="idAtributo"<?= $Page->idAtributo->cellAttributes() ?>>
<span id="el_p_at_atributo_idAtributo">
<span<?= $Page->idAtributo->viewAttributes() ?>>
<?= $Page->idAtributo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
    <tr id="r_nmAtributo"<?= $Page->nmAtributo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_at_atributo_nmAtributo"><?= $Page->nmAtributo->caption() ?></span></td>
        <td data-name="nmAtributo"<?= $Page->nmAtributo->cellAttributes() ?>>
<span id="el_p_at_atributo_nmAtributo">
<span<?= $Page->nmAtributo->viewAttributes() ?>>
<?= $Page->nmAtributo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
    <tr id="r_vlAtributo"<?= $Page->vlAtributo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_at_atributo_vlAtributo"><?= $Page->vlAtributo->caption() ?></span></td>
        <td data-name="vlAtributo"<?= $Page->vlAtributo->cellAttributes() ?>>
<span id="el_p_at_atributo_vlAtributo">
<span<?= $Page->vlAtributo->viewAttributes() ?>>
<?= $Page->vlAtributo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idSuperior->Visible) { // idSuperior ?>
    <tr id="r_idSuperior"<?= $Page->idSuperior->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_at_atributo_idSuperior"><?= $Page->idSuperior->caption() ?></span></td>
        <td data-name="idSuperior"<?= $Page->idSuperior->cellAttributes() ?>>
<span id="el_p_at_atributo_idSuperior">
<span<?= $Page->idSuperior->viewAttributes() ?>>
<?= $Page->idSuperior->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
