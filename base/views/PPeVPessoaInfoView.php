<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeVPessoaInfoView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_info: currentTable } });
var currentForm, currentPageID;
var fp_pe_v_pessoa_infoview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_pessoa_infoview = new ew.Form("fp_pe_v_pessoa_infoview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_v_pessoa_infoview;
    loadjs.done("fp_pe_v_pessoa_infoview");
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
<form name="fp_pe_v_pessoa_infoview" id="fp_pe_v_pessoa_infoview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_v_pessoa_info">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <tr id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_idPessoa"><?= $Page->idPessoa->caption() ?></span></td>
        <td data-name="idPessoa"<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<?= $Page->idPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <tr id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_nmPessoa"><?= $Page->nmPessoa->caption() ?></span></td>
        <td data-name="nmPessoa"<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexo->Visible) { // sexo ?>
    <tr id="r_sexo"<?= $Page->sexo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_sexo"><?= $Page->sexo->caption() ?></span></td>
        <td data-name="sexo"<?= $Page->sexo->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_sexo">
<span<?= $Page->sexo->viewAttributes() ?>>
<?= $Page->sexo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->isBenef->Visible) { // isBenef ?>
    <tr id="r_isBenef"<?= $Page->isBenef->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_isBenef"><?= $Page->isBenef->caption() ?></span></td>
        <td data-name="isBenef"<?= $Page->isBenef->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_isBenef">
<span<?= $Page->isBenef->viewAttributes() ?>>
<?= $Page->isBenef->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <tr id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_idAreaCon"><?= $Page->idAreaCon->caption() ?></span></td>
        <td data-name="idAreaCon"<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<?= $Page->idAreaCon->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->procNmInstitut->Visible) { // procNmInstitut ?>
    <tr id="r_procNmInstitut"<?= $Page->procNmInstitut->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_info_procNmInstitut"><?= $Page->procNmInstitut->caption() ?></span></td>
        <td data-name="procNmInstitut"<?= $Page->procNmInstitut->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_procNmInstitut">
<span<?= $Page->procNmInstitut->viewAttributes() ?>>
<?= $Page->procNmInstitut->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
<?php
    if (in_array("p_pe_v_pessoa_beneficio", explode(",", $Page->getCurrentDetailTable())) && $p_pe_v_pessoa_beneficio->DetailView) {
?>
<?php if ($Page->getCurrentDetailTable() != "") { ?>
<h4 class="ew-detail-caption"><?= $Language->tablePhrase("p_pe_v_pessoa_beneficio", "TblCaption") ?></h4>
<?php } ?>
<?php include_once "PPeVPessoaBeneficioGrid.php" ?>
<?php } ?>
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
