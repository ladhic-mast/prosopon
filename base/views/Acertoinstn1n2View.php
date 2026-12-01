<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Acertoinstn1n2View = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { acertoinstn1n2: currentTable } });
var currentForm, currentPageID;
var facertoinstn1n2view;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    facertoinstn1n2view = new ew.Form("facertoinstn1n2view", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = facertoinstn1n2view;
    loadjs.done("facertoinstn1n2view");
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
<form name="facertoinstn1n2view" id="facertoinstn1n2view" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="acertoinstn1n2">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_acertoinstn1n2_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_acertoinstn1n2_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
    <tr id="r_acao"<?= $Page->acao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_acertoinstn1n2_acao"><?= $Page->acao->caption() ?></span></td>
        <td data-name="acao"<?= $Page->acao->cellAttributes() ?>>
<span id="el_acertoinstn1n2_acao">
<span<?= $Page->acao->viewAttributes() ?>>
<?= $Page->acao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idNivel1->Visible) { // idNivel1 ?>
    <tr id="r_idNivel1"<?= $Page->idNivel1->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_acertoinstn1n2_idNivel1"><?= $Page->idNivel1->caption() ?></span></td>
        <td data-name="idNivel1"<?= $Page->idNivel1->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idNivel1">
<span<?= $Page->idNivel1->viewAttributes() ?>>
<?= $Page->idNivel1->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPaiN2->Visible) { // idPaiN2 ?>
    <tr id="r_idPaiN2"<?= $Page->idPaiN2->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_acertoinstn1n2_idPaiN2"><?= $Page->idPaiN2->caption() ?></span></td>
        <td data-name="idPaiN2"<?= $Page->idPaiN2->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idPaiN2">
<span<?= $Page->idPaiN2->viewAttributes() ?>>
<?= $Page->idPaiN2->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idNivel2->Visible) { // idNivel2 ?>
    <tr id="r_idNivel2"<?= $Page->idNivel2->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_acertoinstn1n2_idNivel2"><?= $Page->idNivel2->caption() ?></span></td>
        <td data-name="idNivel2"<?= $Page->idNivel2->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idNivel2">
<span<?= $Page->idNivel2->viewAttributes() ?>>
<?= $Page->idNivel2->getViewValue() ?></span>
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
