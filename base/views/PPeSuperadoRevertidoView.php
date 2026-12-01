<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeSuperadoRevertidoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_superado_revertido: currentTable } });
var currentForm, currentPageID;
var fp_pe_superado_revertidoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_superado_revertidoview = new ew.Form("fp_pe_superado_revertidoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_superado_revertidoview;
    loadjs.done("fp_pe_superado_revertidoview");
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
<form name="fp_pe_superado_revertidoview" id="fp_pe_superado_revertidoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_superado_revertido">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idRevertido->Visible) { // idRevertido ?>
    <tr id="r_idRevertido"<?= $Page->idRevertido->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_idRevertido"><?= $Page->idRevertido->caption() ?></span></td>
        <td data-name="idRevertido"<?= $Page->idRevertido->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idRevertido">
<span<?= $Page->idRevertido->viewAttributes() ?>>
<?= $Page->idRevertido->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
    <tr id="r_idSuperado"<?= $Page->idSuperado->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_idSuperado"><?= $Page->idSuperado->caption() ?></span></td>
        <td data-name="idSuperado"<?= $Page->idSuperado->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idSuperado">
<span<?= $Page->idSuperado->viewAttributes() ?>>
<?= $Page->idSuperado->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <tr id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_idPessoa"><?= $Page->idPessoa->caption() ?></span></td>
        <td data-name="idPessoa"<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPessoaOri->Visible) { // idPessoaOri ?>
    <tr id="r_idPessoaOri"<?= $Page->idPessoaOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_idPessoaOri"><?= $Page->idPessoaOri->caption() ?></span></td>
        <td data-name="idPessoaOri"<?= $Page->idPessoaOri->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idPessoaOri">
<span<?= $Page->idPessoaOri->viewAttributes() ?>>
<?= $Page->idPessoaOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
    <tr id="r_nmPessoaOri"<?= $Page->nmPessoaOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_nmPessoaOri"><?= $Page->nmPessoaOri->caption() ?></span></td>
        <td data-name="nmPessoaOri"<?= $Page->nmPessoaOri->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_nmPessoaOri">
<span<?= $Page->nmPessoaOri->viewAttributes() ?>>
<?= $Page->nmPessoaOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
    <tr id="r_por"<?= $Page->por->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_por"><?= $Page->por->caption() ?></span></td>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
    <tr id="r_quando"<?= $Page->quando->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_superado_revertido_quando"><?= $Page->quando->caption() ?></span></td>
        <td data-name="quando"<?= $Page->quando->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_quando">
<span<?= $Page->quando->viewAttributes() ?>>
<?= $Page->quando->getViewValue() ?></span>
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
