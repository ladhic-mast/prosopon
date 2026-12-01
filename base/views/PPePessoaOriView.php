<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaOriView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa_ori: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoa_oriview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_pessoa_oriview = new ew.Form("fp_pe_pessoa_oriview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_pessoa_oriview;
    loadjs.done("fp_pe_pessoa_oriview");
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
<form name="fp_pe_pessoa_oriview" id="fp_pe_pessoa_oriview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa_ori">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <tr id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_ori_idPessoa"><?= $Page->idPessoa->caption() ?></span></td>
        <td data-name="idPessoa"<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_pessoa_ori_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <tr id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_ori_nmPessoa"><?= $Page->nmPessoa->caption() ?></span></td>
        <td data-name="nmPessoa"<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el_p_pe_pessoa_ori_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmReduzido->Visible) { // nmReduzido ?>
    <tr id="r_nmReduzido"<?= $Page->nmReduzido->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_ori_nmReduzido"><?= $Page->nmReduzido->caption() ?></span></td>
        <td data-name="nmReduzido"<?= $Page->nmReduzido->cellAttributes() ?>>
<span id="el_p_pe_pessoa_ori_nmReduzido">
<span<?= $Page->nmReduzido->viewAttributes() ?>>
<?= $Page->nmReduzido->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexo->Visible) { // sexo ?>
    <tr id="r_sexo"<?= $Page->sexo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_ori_sexo"><?= $Page->sexo->caption() ?></span></td>
        <td data-name="sexo"<?= $Page->sexo->cellAttributes() ?>>
<span id="el_p_pe_pessoa_ori_sexo">
<span<?= $Page->sexo->viewAttributes() ?>>
<?= $Page->sexo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idLattes10->Visible) { // idLattes10 ?>
    <tr id="r_idLattes10"<?= $Page->idLattes10->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_ori_idLattes10"><?= $Page->idLattes10->caption() ?></span></td>
        <td data-name="idLattes10"<?= $Page->idLattes10->cellAttributes() ?>>
<span id="el_p_pe_pessoa_ori_idLattes10">
<span<?= $Page->idLattes10->viewAttributes() ?>>
<?= $Page->idLattes10->getViewValue() ?></span>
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
