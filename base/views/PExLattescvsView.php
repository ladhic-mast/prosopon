<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PExLattescvsView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ex_lattescvs: currentTable } });
var currentForm, currentPageID;
var fp_ex_lattescvsview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ex_lattescvsview = new ew.Form("fp_ex_lattescvsview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_ex_lattescvsview;
    loadjs.done("fp_ex_lattescvsview");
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
<form name="fp_ex_lattescvsview" id="fp_ex_lattescvsview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ex_lattescvs">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->id->Visible) { // id ?>
    <tr id="r_id"<?= $Page->id->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_id"><?= $Page->id->caption() ?></span></td>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmLattes->Visible) { // nmLattes ?>
    <tr id="r_nmLattes"<?= $Page->nmLattes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_nmLattes"><?= $Page->nmLattes->caption() ?></span></td>
        <td data-name="nmLattes"<?= $Page->nmLattes->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_nmLattes">
<span<?= $Page->nmLattes->viewAttributes() ?>>
<?= $Page->nmLattes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmReduzido->Visible) { // nmReduzido ?>
    <tr id="r_nmReduzido"<?= $Page->nmReduzido->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_nmReduzido"><?= $Page->nmReduzido->caption() ?></span></td>
        <td data-name="nmReduzido"<?= $Page->nmReduzido->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_nmReduzido">
<span<?= $Page->nmReduzido->viewAttributes() ?>>
<?= $Page->nmReduzido->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->titulacao->Visible) { // titulacao ?>
    <tr id="r_titulacao"<?= $Page->titulacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_titulacao"><?= $Page->titulacao->caption() ?></span></td>
        <td data-name="titulacao"<?= $Page->titulacao->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_titulacao">
<span<?= $Page->titulacao->viewAttributes() ?>>
<?= $Page->titulacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->area->Visible) { // area ?>
    <tr id="r_area"<?= $Page->area->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_area"><?= $Page->area->caption() ?></span></td>
        <td data-name="area"<?= $Page->area->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_area">
<span<?= $Page->area->viewAttributes() ?>>
<?= $Page->area->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->instituicao->Visible) { // instituicao ?>
    <tr id="r_instituicao"<?= $Page->instituicao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_instituicao"><?= $Page->instituicao->caption() ?></span></td>
        <td data-name="instituicao"<?= $Page->instituicao->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_instituicao">
<span<?= $Page->instituicao->viewAttributes() ?>>
<?= $Page->instituicao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <tr id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_ano"><?= $Page->ano->caption() ?></span></td>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->resumo->Visible) { // resumo ?>
    <tr id="r_resumo"<?= $Page->resumo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_resumo"><?= $Page->resumo->caption() ?></span></td>
        <td data-name="resumo"<?= $Page->resumo->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_resumo">
<span<?= $Page->resumo->viewAttributes() ?>>
<?= $Page->resumo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->codigo->Visible) { // codigo ?>
    <tr id="r_codigo"<?= $Page->codigo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_lattescvs_codigo"><?= $Page->codigo->caption() ?></span></td>
        <td data-name="codigo"<?= $Page->codigo->cellAttributes() ?>>
<span id="el_p_ex_lattescvs_codigo">
<span<?= $Page->codigo->viewAttributes() ?>>
<?= $Page->codigo->getViewValue() ?></span>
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
