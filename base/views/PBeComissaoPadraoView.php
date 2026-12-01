<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeComissaoPadraoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_comissao_padrao: currentTable } });
var currentForm, currentPageID;
var fp_be_comissao_padraoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_comissao_padraoview = new ew.Form("fp_be_comissao_padraoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_be_comissao_padraoview;
    loadjs.done("fp_be_comissao_padraoview");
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
<form name="fp_be_comissao_padraoview" id="fp_be_comissao_padraoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_comissao_padrao">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idComissaoPadrao->Visible) { // idComissaoPadrao ?>
    <tr id="r_idComissaoPadrao"<?= $Page->idComissaoPadrao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_comissao_padrao_idComissaoPadrao"><?= $Page->idComissaoPadrao->caption() ?></span></td>
        <td data-name="idComissaoPadrao"<?= $Page->idComissaoPadrao->cellAttributes() ?>>
<span id="el_p_be_comissao_padrao_idComissaoPadrao">
<span<?= $Page->idComissaoPadrao->viewAttributes() ?>>
<?= $Page->idComissaoPadrao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
    <tr id="r_comissaoPadrao"<?= $Page->comissaoPadrao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_comissao_padrao_comissaoPadrao"><?= $Page->comissaoPadrao->caption() ?></span></td>
        <td data-name="comissaoPadrao"<?= $Page->comissaoPadrao->cellAttributes() ?>>
<span id="el_p_be_comissao_padrao_comissaoPadrao">
<span<?= $Page->comissaoPadrao->viewAttributes() ?>>
<?= $Page->comissaoPadrao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <tr id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_comissao_padrao_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></td>
        <td data-name="idAreaCon"<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_be_comissao_padrao_idAreaCon">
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
