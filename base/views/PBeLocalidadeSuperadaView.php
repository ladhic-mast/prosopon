<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeSuperadaView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_superada: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_superadaview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_superadaview = new ew.Form("fp_be_localidade_superadaview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_be_localidade_superadaview;
    loadjs.done("fp_be_localidade_superadaview");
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
<form name="fp_be_localidade_superadaview" id="fp_be_localidade_superadaview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_superada">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idSuperada->Visible) { // idSuperada ?>
    <tr id="r_idSuperada"<?= $Page->idSuperada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_idSuperada"><?= $Page->idSuperada->caption() ?></span></td>
        <td data-name="idSuperada"<?= $Page->idSuperada->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_idSuperada">
<span<?= $Page->idSuperada->viewAttributes() ?>>
<?= $Page->idSuperada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idCorreto->Visible) { // idCorreto ?>
    <tr id="r_idCorreto"<?= $Page->idCorreto->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_idCorreto"><?= $Page->idCorreto->caption() ?></span></td>
        <td data-name="idCorreto"<?= $Page->idCorreto->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_idCorreto">
<span<?= $Page->idCorreto->viewAttributes() ?>>
<?= $Page->idCorreto->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idOri->Visible) { // idOri ?>
    <tr id="r_idOri"<?= $Page->idOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_idOri"><?= $Page->idOri->caption() ?></span></td>
        <td data-name="idOri"<?= $Page->idOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_idOri">
<span<?= $Page->idOri->viewAttributes() ?>>
<?= $Page->idOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmLocalOri->Visible) { // nmLocalOri ?>
    <tr id="r_nmLocalOri"<?= $Page->nmLocalOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_nmLocalOri"><?= $Page->nmLocalOri->caption() ?></span></td>
        <td data-name="nmLocalOri"<?= $Page->nmLocalOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_nmLocalOri">
<span<?= $Page->nmLocalOri->viewAttributes() ?>>
<?= $Page->nmLocalOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idPaiOri->Visible) { // idPaiOri ?>
    <tr id="r_idPaiOri"<?= $Page->idPaiOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_idPaiOri"><?= $Page->idPaiOri->caption() ?></span></td>
        <td data-name="idPaiOri"<?= $Page->idPaiOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_idPaiOri">
<span<?= $Page->idPaiOri->viewAttributes() ?>>
<?= $Page->idPaiOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->ondeOri->Visible) { // ondeOri ?>
    <tr id="r_ondeOri"<?= $Page->ondeOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_ondeOri"><?= $Page->ondeOri->caption() ?></span></td>
        <td data-name="ondeOri"<?= $Page->ondeOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_ondeOri">
<span<?= $Page->ondeOri->viewAttributes() ?>>
<?= $Page->ondeOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nivelOri->Visible) { // nivelOri ?>
    <tr id="r_nivelOri"<?= $Page->nivelOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_nivelOri"><?= $Page->nivelOri->caption() ?></span></td>
        <td data-name="nivelOri"<?= $Page->nivelOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_nivelOri">
<span<?= $Page->nivelOri->viewAttributes() ?>>
<?= $Page->nivelOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idRegiaoContinenteOri->Visible) { // idRegiaoContinenteOri ?>
    <tr id="r_idRegiaoContinenteOri"<?= $Page->idRegiaoContinenteOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_idRegiaoContinenteOri"><?= $Page->idRegiaoContinenteOri->caption() ?></span></td>
        <td data-name="idRegiaoContinenteOri"<?= $Page->idRegiaoContinenteOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_idRegiaoContinenteOri">
<span<?= $Page->idRegiaoContinenteOri->viewAttributes() ?>>
<?= $Page->idRegiaoContinenteOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->latitudeOri->Visible) { // latitudeOri ?>
    <tr id="r_latitudeOri"<?= $Page->latitudeOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_latitudeOri"><?= $Page->latitudeOri->caption() ?></span></td>
        <td data-name="latitudeOri"<?= $Page->latitudeOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_latitudeOri">
<span<?= $Page->latitudeOri->viewAttributes() ?>>
<?= $Page->latitudeOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->longitudeOri->Visible) { // longitudeOri ?>
    <tr id="r_longitudeOri"<?= $Page->longitudeOri->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_longitudeOri"><?= $Page->longitudeOri->caption() ?></span></td>
        <td data-name="longitudeOri"<?= $Page->longitudeOri->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_longitudeOri">
<span<?= $Page->longitudeOri->viewAttributes() ?>>
<?= $Page->longitudeOri->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
    <tr id="r_por"<?= $Page->por->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_por"><?= $Page->por->caption() ?></span></td>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
    <tr id="r_quando"<?= $Page->quando->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_be_localidade_superada_quando"><?= $Page->quando->caption() ?></span></td>
        <td data-name="quando"<?= $Page->quando->cellAttributes() ?>>
<span id="el_p_be_localidade_superada_quando">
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
