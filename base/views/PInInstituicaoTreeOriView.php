<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInInstituicaoTreeOriView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_instituicao_tree_ori: currentTable } });
var currentForm, currentPageID;
var fp_in_instituicao_tree_oriview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_instituicao_tree_oriview = new ew.Form("fp_in_instituicao_tree_oriview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_in_instituicao_tree_oriview;
    loadjs.done("fp_in_instituicao_tree_oriview");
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
<form name="fp_in_instituicao_tree_oriview" id="fp_in_instituicao_tree_oriview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_instituicao_tree_ori">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idInstit->Visible) { // idInstit ?>
    <tr id="r_idInstit"<?= $Page->idInstit->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_instituicao_tree_ori_idInstit"><?= $Page->idInstit->caption() ?></span></td>
        <td data-name="idInstit"<?= $Page->idInstit->cellAttributes() ?>>
<span id="el_p_in_instituicao_tree_ori_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<?= $Page->idInstit->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
    <tr id="r_idPai"<?= $Page->idPai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_instituicao_tree_ori_idPai"><?= $Page->idPai->caption() ?></span></td>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<span id="el_p_in_instituicao_tree_ori_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
    <tr id="r_nivel"<?= $Page->nivel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_instituicao_tree_ori_nivel"><?= $Page->nivel->caption() ?></span></td>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<span id="el_p_in_instituicao_tree_ori_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
    <tr id="r_nmInstit"<?= $Page->nmInstit->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_instituicao_tree_ori_nmInstit"><?= $Page->nmInstit->caption() ?></span></td>
        <td data-name="nmInstit"<?= $Page->nmInstit->cellAttributes() ?>>
<span id="el_p_in_instituicao_tree_ori_nmInstit">
<span<?= $Page->nmInstit->viewAttributes() ?>>
<?= $Page->nmInstit->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
    <tr id="r_flagNomeCorreto"<?= $Page->flagNomeCorreto->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_instituicao_tree_ori_flagNomeCorreto"><?= $Page->flagNomeCorreto->caption() ?></span></td>
        <td data-name="flagNomeCorreto"<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<span id="el_p_in_instituicao_tree_ori_flagNomeCorreto">
<span<?= $Page->flagNomeCorreto->viewAttributes() ?>>
<?= $Page->flagNomeCorreto->getViewValue() ?></span>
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
