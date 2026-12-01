<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeAreaConhecimentoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_area_conhecimento: currentTable } });
var currentForm, currentPageID;
var fp_pe_area_conhecimentoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_area_conhecimentoview = new ew.Form("fp_pe_area_conhecimentoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_area_conhecimentoview;
    loadjs.done("fp_pe_area_conhecimentoview");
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
<form name="fp_pe_area_conhecimentoview" id="fp_pe_area_conhecimentoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_area_conhecimento">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <tr id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_area_conhecimento_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></td>
        <td data-name="idAreaCon"<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_area_conhecimento_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<?= $Page->idAreaCon->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->areaConhecimento->Visible) { // areaConhecimento ?>
    <tr id="r_areaConhecimento"<?= $Page->areaConhecimento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_area_conhecimento_areaConhecimento"><?= $Page->areaConhecimento->caption() ?></span></td>
        <td data-name="areaConhecimento"<?= $Page->areaConhecimento->cellAttributes() ?>>
<span id="el_p_pe_area_conhecimento_areaConhecimento">
<span<?= $Page->areaConhecimento->viewAttributes() ?>>
<?= $Page->areaConhecimento->getViewValue() ?></span>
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
