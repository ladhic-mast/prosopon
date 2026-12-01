<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeLattesValidadoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_lattes_validado: currentTable } });
var currentForm, currentPageID;
var fp_pe_lattes_validadoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_lattes_validadoview = new ew.Form("fp_pe_lattes_validadoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_lattes_validadoview;
    loadjs.done("fp_pe_lattes_validadoview");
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
<form name="fp_pe_lattes_validadoview" id="fp_pe_lattes_validadoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_lattes_validado">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <tr id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_validado_idPessoa"><?= $Page->idPessoa->caption() ?></span></td>
        <td data-name="idPessoa"<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->lattesOK->Visible) { // lattesOK ?>
    <tr id="r_lattesOK"<?= $Page->lattesOK->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_validado_lattesOK"><?= $Page->lattesOK->caption() ?></span></td>
        <td data-name="lattesOK"<?= $Page->lattesOK->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_lattesOK">
<span<?= $Page->lattesOK->viewAttributes() ?>>
<?= $Page->lattesOK->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
    <tr id="r_idLattes16"<?= $Page->idLattes16->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_validado_idLattes16"><?= $Page->idLattes16->caption() ?></span></td>
        <td data-name="idLattes16"<?= $Page->idLattes16->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_idLattes16">
<span<?= $Page->idLattes16->viewAttributes() ?>>
<?= $Page->idLattes16->getViewValue() ?></span>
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
