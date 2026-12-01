<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInSuperadaView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_superada: currentTable } });
var currentForm, currentPageID;
var fp_in_superadaview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_superadaview = new ew.Form("fp_in_superadaview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_in_superadaview;
    loadjs.done("fp_in_superadaview");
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
<form name="fp_in_superadaview" id="fp_in_superadaview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_superada">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idSup->Visible) { // idSup ?>
    <tr id="r_idSup"<?= $Page->idSup->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_idSup"><?= $Page->idSup->caption() ?></span></td>
        <td data-name="idSup"<?= $Page->idSup->cellAttributes() ?>>
<span id="el_p_in_superada_idSup">
<span<?= $Page->idSup->viewAttributes() ?>>
<?= $Page->idSup->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idFica->Visible) { // idFica ?>
    <tr id="r_idFica"<?= $Page->idFica->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_idFica"><?= $Page->idFica->caption() ?></span></td>
        <td data-name="idFica"<?= $Page->idFica->cellAttributes() ?>>
<span id="el_p_in_superada_idFica">
<span<?= $Page->idFica->viewAttributes() ?>>
<?= $Page->idFica->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
    <tr id="r_nmSai"<?= $Page->nmSai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_nmSai"><?= $Page->nmSai->caption() ?></span></td>
        <td data-name="nmSai"<?= $Page->nmSai->cellAttributes() ?>>
<span id="el_p_in_superada_nmSai">
<span<?= $Page->nmSai->viewAttributes() ?>>
<?= $Page->nmSai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idSai->Visible) { // idSai ?>
    <tr id="r_idSai"<?= $Page->idSai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_idSai"><?= $Page->idSai->caption() ?></span></td>
        <td data-name="idSai"<?= $Page->idSai->cellAttributes() ?>>
<span id="el_p_in_superada_idSai">
<span<?= $Page->idSai->viewAttributes() ?>>
<?= $Page->idSai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
    <tr id="r_por"<?= $Page->por->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_por"><?= $Page->por->caption() ?></span></td>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el_p_in_superada_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
    <tr id="r_quando"<?= $Page->quando->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_in_superada_quando"><?= $Page->quando->caption() ?></span></td>
        <td data-name="quando"<?= $Page->quando->cellAttributes() ?>>
<span id="el_p_in_superada_quando">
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
