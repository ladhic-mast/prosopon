<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoaview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_pessoaview = new ew.Form("fp_pe_pessoaview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_pessoaview;
    loadjs.done("fp_pe_pessoaview");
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
<form name="fp_pe_pessoaview" id="fp_pe_pessoaview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <tr id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_idPessoa"><?= $Page->idPessoa->caption() ?></span></td>
        <td data-name="idPessoa"<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_pessoa_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <tr id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_nmPessoa"><?= $Page->nmPessoa->caption() ?></span></td>
        <td data-name="nmPessoa"<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el_p_pe_pessoa_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexo->Visible) { // sexo ?>
    <tr id="r_sexo"<?= $Page->sexo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_sexo"><?= $Page->sexo->caption() ?></span></td>
        <td data-name="sexo"<?= $Page->sexo->cellAttributes() ?>>
<span id="el_p_pe_pessoa_sexo">
<span<?= $Page->sexo->viewAttributes() ?>>
<?= $Page->sexo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <tr id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_pessoa_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></td>
        <td data-name="idAreaCon"<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_pessoa_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<?= $Page->idAreaCon->getViewValue() ?></span>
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
