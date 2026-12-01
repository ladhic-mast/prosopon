<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PExPlanilhaView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ex_planilha: currentTable } });
var currentForm, currentPageID;
var fp_ex_planilhaview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ex_planilhaview = new ew.Form("fp_ex_planilhaview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_ex_planilhaview;
    loadjs.done("fp_ex_planilhaview");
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
<form name="fp_ex_planilhaview" id="fp_ex_planilhaview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ex_planilha">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idGeral->Visible) { // idGeral ?>
    <tr id="r_idGeral"<?= $Page->idGeral->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_idGeral"><?= $Page->idGeral->caption() ?></span></td>
        <td data-name="idGeral"<?= $Page->idGeral->cellAttributes() ?>>
<span id="el_p_ex_planilha_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<?= $Page->idGeral->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <tr id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_ano"><?= $Page->ano->caption() ?></span></td>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el_p_ex_planilha_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
    <tr id="r_seqAno"<?= $Page->seqAno->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_seqAno"><?= $Page->seqAno->caption() ?></span></td>
        <td data-name="seqAno"<?= $Page->seqAno->cellAttributes() ?>>
<span id="el_p_ex_planilha_seqAno">
<span<?= $Page->seqAno->viewAttributes() ?>>
<?= $Page->seqAno->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->observbenef->Visible) { // observbenef ?>
    <tr id="r_observbenef"<?= $Page->observbenef->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_observbenef"><?= $Page->observbenef->caption() ?></span></td>
        <td data-name="observbenef"<?= $Page->observbenef->cellAttributes() ?>>
<span id="el_p_ex_planilha_observbenef">
<span<?= $Page->observbenef->viewAttributes() ?>>
<?= $Page->observbenef->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
    <tr id="r_numeroAta"<?= $Page->numeroAta->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_numeroAta"><?= $Page->numeroAta->caption() ?></span></td>
        <td data-name="numeroAta"<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el_p_ex_planilha_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<?= $Page->numeroAta->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->dataAta->Visible) { // dataAta ?>
    <tr id="r_dataAta"<?= $Page->dataAta->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_dataAta"><?= $Page->dataAta->caption() ?></span></td>
        <td data-name="dataAta"<?= $Page->dataAta->cellAttributes() ?>>
<span id="el_p_ex_planilha_dataAta">
<span<?= $Page->dataAta->viewAttributes() ?>>
<?= $Page->dataAta->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->paginaProcesso->Visible) { // paginaProcesso ?>
    <tr id="r_paginaProcesso"<?= $Page->paginaProcesso->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_paginaProcesso"><?= $Page->paginaProcesso->caption() ?></span></td>
        <td data-name="paginaProcesso"<?= $Page->paginaProcesso->cellAttributes() ?>>
<span id="el_p_ex_planilha_paginaProcesso">
<span<?= $Page->paginaProcesso->viewAttributes() ?>>
<?= $Page->paginaProcesso->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
    <tr id="r_numeroProcesso"<?= $Page->numeroProcesso->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_numeroProcesso"><?= $Page->numeroProcesso->caption() ?></span></td>
        <td data-name="numeroProcesso"<?= $Page->numeroProcesso->cellAttributes() ?>>
<span id="el_p_ex_planilha_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<?= $Page->numeroProcesso->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->processoPai->Visible) { // processoPai ?>
    <tr id="r_processoPai"<?= $Page->processoPai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_processoPai"><?= $Page->processoPai->caption() ?></span></td>
        <td data-name="processoPai"<?= $Page->processoPai->cellAttributes() ?>>
<span id="el_p_ex_planilha_processoPai">
<span<?= $Page->processoPai->viewAttributes() ?>>
<?= $Page->processoPai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->comissao->Visible) { // comissao ?>
    <tr id="r_comissao"<?= $Page->comissao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_comissao"><?= $Page->comissao->caption() ?></span></td>
        <td data-name="comissao"<?= $Page->comissao->cellAttributes() ?>>
<span id="el_p_ex_planilha_comissao">
<span<?= $Page->comissao->viewAttributes() ?>>
<?= $Page->comissao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->setor->Visible) { // setor ?>
    <tr id="r_setor"<?= $Page->setor->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_setor"><?= $Page->setor->caption() ?></span></td>
        <td data-name="setor"<?= $Page->setor->cellAttributes() ?>>
<span id="el_p_ex_planilha_setor">
<span<?= $Page->setor->viewAttributes() ?>>
<?= $Page->setor->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nomeBenefPF->Visible) { // nomeBenefPF ?>
    <tr id="r_nomeBenefPF"<?= $Page->nomeBenefPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_nomeBenefPF"><?= $Page->nomeBenefPF->caption() ?></span></td>
        <td data-name="nomeBenefPF"<?= $Page->nomeBenefPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_nomeBenefPF">
<span<?= $Page->nomeBenefPF->viewAttributes() ?>>
<?= $Page->nomeBenefPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexoBenefPF->Visible) { // sexoBenefPF ?>
    <tr id="r_sexoBenefPF"<?= $Page->sexoBenefPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_sexoBenefPF"><?= $Page->sexoBenefPF->caption() ?></span></td>
        <td data-name="sexoBenefPF"<?= $Page->sexoBenefPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_sexoBenefPF">
<span<?= $Page->sexoBenefPF->viewAttributes() ?>>
<?= $Page->sexoBenefPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1VinculPF->Visible) { // institN1VinculPF ?>
    <tr id="r_institN1VinculPF"<?= $Page->institN1VinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1VinculPF"><?= $Page->institN1VinculPF->caption() ?></span></td>
        <td data-name="institN1VinculPF"<?= $Page->institN1VinculPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1VinculPF">
<span<?= $Page->institN1VinculPF->viewAttributes() ?>>
<?= $Page->institN1VinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2VinculPF->Visible) { // institN2VinculPF ?>
    <tr id="r_institN2VinculPF"<?= $Page->institN2VinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2VinculPF"><?= $Page->institN2VinculPF->caption() ?></span></td>
        <td data-name="institN2VinculPF"<?= $Page->institN2VinculPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2VinculPF">
<span<?= $Page->institN2VinculPF->viewAttributes() ?>>
<?= $Page->institN2VinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3VinculPF->Visible) { // institN3VinculPF ?>
    <tr id="r_institN3VinculPF"<?= $Page->institN3VinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3VinculPF"><?= $Page->institN3VinculPF->caption() ?></span></td>
        <td data-name="institN3VinculPF"<?= $Page->institN3VinculPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3VinculPF">
<span<?= $Page->institN3VinculPF->viewAttributes() ?>>
<?= $Page->institN3VinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculPF->Visible) { // localizBrasilInstitVinculPF ?>
    <tr id="r_localizBrasilInstitVinculPF"<?= $Page->localizBrasilInstitVinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizBrasilInstitVinculPF"><?= $Page->localizBrasilInstitVinculPF->caption() ?></span></td>
        <td data-name="localizBrasilInstitVinculPF"<?= $Page->localizBrasilInstitVinculPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizBrasilInstitVinculPF">
<span<?= $Page->localizBrasilInstitVinculPF->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizExtInstitVinculPF->Visible) { // localizExtInstitVinculPF ?>
    <tr id="r_localizExtInstitVinculPF"<?= $Page->localizExtInstitVinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizExtInstitVinculPF"><?= $Page->localizExtInstitVinculPF->caption() ?></span></td>
        <td data-name="localizExtInstitVinculPF"<?= $Page->localizExtInstitVinculPF->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizExtInstitVinculPF">
<span<?= $Page->localizExtInstitVinculPF->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1BenefPJ->Visible) { // institN1BenefPJ ?>
    <tr id="r_institN1BenefPJ"<?= $Page->institN1BenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1BenefPJ"><?= $Page->institN1BenefPJ->caption() ?></span></td>
        <td data-name="institN1BenefPJ"<?= $Page->institN1BenefPJ->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1BenefPJ">
<span<?= $Page->institN1BenefPJ->viewAttributes() ?>>
<?= $Page->institN1BenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2BenefPJ->Visible) { // institN2BenefPJ ?>
    <tr id="r_institN2BenefPJ"<?= $Page->institN2BenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2BenefPJ"><?= $Page->institN2BenefPJ->caption() ?></span></td>
        <td data-name="institN2BenefPJ"<?= $Page->institN2BenefPJ->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2BenefPJ">
<span<?= $Page->institN2BenefPJ->viewAttributes() ?>>
<?= $Page->institN2BenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3BenefPJ->Visible) { // institN3BenefPJ ?>
    <tr id="r_institN3BenefPJ"<?= $Page->institN3BenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3BenefPJ"><?= $Page->institN3BenefPJ->caption() ?></span></td>
        <td data-name="institN3BenefPJ"<?= $Page->institN3BenefPJ->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3BenefPJ">
<span<?= $Page->institN3BenefPJ->viewAttributes() ?>>
<?= $Page->institN3BenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizBrasilInstitBenefPJ->Visible) { // localizBrasilInstitBenefPJ ?>
    <tr id="r_localizBrasilInstitBenefPJ"<?= $Page->localizBrasilInstitBenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizBrasilInstitBenefPJ"><?= $Page->localizBrasilInstitBenefPJ->caption() ?></span></td>
        <td data-name="localizBrasilInstitBenefPJ"<?= $Page->localizBrasilInstitBenefPJ->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizBrasilInstitBenefPJ">
<span<?= $Page->localizBrasilInstitBenefPJ->viewAttributes() ?>>
<?= $Page->localizBrasilInstitBenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizExtInstitBenefPJ->Visible) { // localizExtInstitBenefPJ ?>
    <tr id="r_localizExtInstitBenefPJ"<?= $Page->localizExtInstitBenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizExtInstitBenefPJ"><?= $Page->localizExtInstitBenefPJ->caption() ?></span></td>
        <td data-name="localizExtInstitBenefPJ"<?= $Page->localizExtInstitBenefPJ->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizExtInstitBenefPJ">
<span<?= $Page->localizExtInstitBenefPJ->viewAttributes() ?>>
<?= $Page->localizExtInstitBenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nomeSolic->Visible) { // nomeSolic ?>
    <tr id="r_nomeSolic"<?= $Page->nomeSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_nomeSolic"><?= $Page->nomeSolic->caption() ?></span></td>
        <td data-name="nomeSolic"<?= $Page->nomeSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_nomeSolic">
<span<?= $Page->nomeSolic->viewAttributes() ?>>
<?= $Page->nomeSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexoSolic->Visible) { // sexoSolic ?>
    <tr id="r_sexoSolic"<?= $Page->sexoSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_sexoSolic"><?= $Page->sexoSolic->caption() ?></span></td>
        <td data-name="sexoSolic"<?= $Page->sexoSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_sexoSolic">
<span<?= $Page->sexoSolic->viewAttributes() ?>>
<?= $Page->sexoSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1VinculSolic->Visible) { // institN1VinculSolic ?>
    <tr id="r_institN1VinculSolic"<?= $Page->institN1VinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1VinculSolic"><?= $Page->institN1VinculSolic->caption() ?></span></td>
        <td data-name="institN1VinculSolic"<?= $Page->institN1VinculSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1VinculSolic">
<span<?= $Page->institN1VinculSolic->viewAttributes() ?>>
<?= $Page->institN1VinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2VinculSolic->Visible) { // institN2VinculSolic ?>
    <tr id="r_institN2VinculSolic"<?= $Page->institN2VinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2VinculSolic"><?= $Page->institN2VinculSolic->caption() ?></span></td>
        <td data-name="institN2VinculSolic"<?= $Page->institN2VinculSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2VinculSolic">
<span<?= $Page->institN2VinculSolic->viewAttributes() ?>>
<?= $Page->institN2VinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3VinculSolic->Visible) { // institN3VinculSolic ?>
    <tr id="r_institN3VinculSolic"<?= $Page->institN3VinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3VinculSolic"><?= $Page->institN3VinculSolic->caption() ?></span></td>
        <td data-name="institN3VinculSolic"<?= $Page->institN3VinculSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3VinculSolic">
<span<?= $Page->institN3VinculSolic->viewAttributes() ?>>
<?= $Page->institN3VinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculSolic->Visible) { // localizBrasilInstitVinculSolic ?>
    <tr id="r_localizBrasilInstitVinculSolic"<?= $Page->localizBrasilInstitVinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizBrasilInstitVinculSolic"><?= $Page->localizBrasilInstitVinculSolic->caption() ?></span></td>
        <td data-name="localizBrasilInstitVinculSolic"<?= $Page->localizBrasilInstitVinculSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizBrasilInstitVinculSolic">
<span<?= $Page->localizBrasilInstitVinculSolic->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizExtInstitVinculSolic->Visible) { // localizExtInstitVinculSolic ?>
    <tr id="r_localizExtInstitVinculSolic"<?= $Page->localizExtInstitVinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizExtInstitVinculSolic"><?= $Page->localizExtInstitVinculSolic->caption() ?></span></td>
        <td data-name="localizExtInstitVinculSolic"<?= $Page->localizExtInstitVinculSolic->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizExtInstitVinculSolic">
<span<?= $Page->localizExtInstitVinculSolic->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
    <tr id="r_benefDeliberacaoTipo"<?= $Page->benefDeliberacaoTipo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefDeliberacaoTipo"><?= $Page->benefDeliberacaoTipo->caption() ?></span></td>
        <td data-name="benefDeliberacaoTipo"<?= $Page->benefDeliberacaoTipo->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefDeliberacaoTipo">
<span<?= $Page->benefDeliberacaoTipo->viewAttributes() ?>>
<?= $Page->benefDeliberacaoTipo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
    <tr id="r_benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefDeliberacaoDescricao"><?= $Page->benefDeliberacaoDescricao->caption() ?></span></td>
        <td data-name="benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefDeliberacaoDescricao">
<span<?= $Page->benefDeliberacaoDescricao->viewAttributes() ?>>
<?= $Page->benefDeliberacaoDescricao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefTipo->Visible) { // benefTipo ?>
    <tr id="r_benefTipo"<?= $Page->benefTipo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefTipo"><?= $Page->benefTipo->caption() ?></span></td>
        <td data-name="benefTipo"<?= $Page->benefTipo->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefTipo">
<span<?= $Page->benefTipo->viewAttributes() ?>>
<?= $Page->benefTipo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
    <tr id="r_benefBolsaCategoria"<?= $Page->benefBolsaCategoria->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefBolsaCategoria"><?= $Page->benefBolsaCategoria->caption() ?></span></td>
        <td data-name="benefBolsaCategoria"<?= $Page->benefBolsaCategoria->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefBolsaCategoria">
<span<?= $Page->benefBolsaCategoria->viewAttributes() ?>>
<?= $Page->benefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
    <tr id="r_benefBolsaNivel"<?= $Page->benefBolsaNivel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefBolsaNivel"><?= $Page->benefBolsaNivel->caption() ?></span></td>
        <td data-name="benefBolsaNivel"<?= $Page->benefBolsaNivel->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefBolsaNivel">
<span<?= $Page->benefBolsaNivel->viewAttributes() ?>>
<?= $Page->benefBolsaNivel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
    <tr id="r_benefAuxilioCategoria"<?= $Page->benefAuxilioCategoria->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefAuxilioCategoria"><?= $Page->benefAuxilioCategoria->caption() ?></span></td>
        <td data-name="benefAuxilioCategoria"<?= $Page->benefAuxilioCategoria->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefAuxilioCategoria">
<span<?= $Page->benefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->benefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
    <tr id="r_benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefAuxilioNomeEvento"><?= $Page->benefAuxilioNomeEvento->caption() ?></span></td>
        <td data-name="benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
    <tr id="r_benefQuantidade"<?= $Page->benefQuantidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefQuantidade"><?= $Page->benefQuantidade->caption() ?></span></td>
        <td data-name="benefQuantidade"<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
    <tr id="r_benefValorMensal"<?= $Page->benefValorMensal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefValorMensal"><?= $Page->benefValorMensal->caption() ?></span></td>
        <td data-name="benefValorMensal"<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefComplementoMensal->Visible) { // benefComplementoMensal ?>
    <tr id="r_benefComplementoMensal"<?= $Page->benefComplementoMensal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefComplementoMensal"><?= $Page->benefComplementoMensal->caption() ?></span></td>
        <td data-name="benefComplementoMensal"<?= $Page->benefComplementoMensal->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefComplementoMensal">
<span<?= $Page->benefComplementoMensal->viewAttributes() ?>>
<?= $Page->benefComplementoMensal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
    <tr id="r_benefDuracao"<?= $Page->benefDuracao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefDuracao"><?= $Page->benefDuracao->caption() ?></span></td>
        <td data-name="benefDuracao"<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
    <tr id="r_benefBolsaMoeda"<?= $Page->benefBolsaMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefBolsaMoeda"><?= $Page->benefBolsaMoeda->caption() ?></span></td>
        <td data-name="benefBolsaMoeda"<?= $Page->benefBolsaMoeda->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefBolsaMoeda">
<span<?= $Page->benefBolsaMoeda->viewAttributes() ?>>
<?= $Page->benefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
    <tr id="r_benefBolsaMontante"<?= $Page->benefBolsaMontante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefBolsaMontante"><?= $Page->benefBolsaMontante->caption() ?></span></td>
        <td data-name="benefBolsaMontante"<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
    <tr id="r_benefAuxilioMoeda"<?= $Page->benefAuxilioMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefAuxilioMoeda"><?= $Page->benefAuxilioMoeda->caption() ?></span></td>
        <td data-name="benefAuxilioMoeda"<?= $Page->benefAuxilioMoeda->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefAuxilioMoeda">
<span<?= $Page->benefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->benefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
    <tr id="r_benefAuxilioMontante"<?= $Page->benefAuxilioMontante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefAuxilioMontante"><?= $Page->benefAuxilioMontante->caption() ?></span></td>
        <td data-name="benefAuxilioMontante"<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nomeOrient->Visible) { // nomeOrient ?>
    <tr id="r_nomeOrient"<?= $Page->nomeOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_nomeOrient"><?= $Page->nomeOrient->caption() ?></span></td>
        <td data-name="nomeOrient"<?= $Page->nomeOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_nomeOrient">
<span<?= $Page->nomeOrient->viewAttributes() ?>>
<?= $Page->nomeOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->sexoOrient->Visible) { // sexoOrient ?>
    <tr id="r_sexoOrient"<?= $Page->sexoOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_sexoOrient"><?= $Page->sexoOrient->caption() ?></span></td>
        <td data-name="sexoOrient"<?= $Page->sexoOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_sexoOrient">
<span<?= $Page->sexoOrient->viewAttributes() ?>>
<?= $Page->sexoOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1VinculOrient->Visible) { // institN1VinculOrient ?>
    <tr id="r_institN1VinculOrient"<?= $Page->institN1VinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1VinculOrient"><?= $Page->institN1VinculOrient->caption() ?></span></td>
        <td data-name="institN1VinculOrient"<?= $Page->institN1VinculOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1VinculOrient">
<span<?= $Page->institN1VinculOrient->viewAttributes() ?>>
<?= $Page->institN1VinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2VinculOrient->Visible) { // institN2VinculOrient ?>
    <tr id="r_institN2VinculOrient"<?= $Page->institN2VinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2VinculOrient"><?= $Page->institN2VinculOrient->caption() ?></span></td>
        <td data-name="institN2VinculOrient"<?= $Page->institN2VinculOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2VinculOrient">
<span<?= $Page->institN2VinculOrient->viewAttributes() ?>>
<?= $Page->institN2VinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3VinculOrient->Visible) { // institN3VinculOrient ?>
    <tr id="r_institN3VinculOrient"<?= $Page->institN3VinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3VinculOrient"><?= $Page->institN3VinculOrient->caption() ?></span></td>
        <td data-name="institN3VinculOrient"<?= $Page->institN3VinculOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3VinculOrient">
<span<?= $Page->institN3VinculOrient->viewAttributes() ?>>
<?= $Page->institN3VinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemBrasilOuExt->Visible) { // benefViagemBrasilOuExt ?>
    <tr id="r_benefViagemBrasilOuExt"<?= $Page->benefViagemBrasilOuExt->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemBrasilOuExt"><?= $Page->benefViagemBrasilOuExt->caption() ?></span></td>
        <td data-name="benefViagemBrasilOuExt"<?= $Page->benefViagemBrasilOuExt->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemBrasilOuExt">
<span<?= $Page->benefViagemBrasilOuExt->viewAttributes() ?>>
<?= $Page->benefViagemBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculOrient->Visible) { // localizBrasilInstitVinculOrient ?>
    <tr id="r_localizBrasilInstitVinculOrient"<?= $Page->localizBrasilInstitVinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizBrasilInstitVinculOrient"><?= $Page->localizBrasilInstitVinculOrient->caption() ?></span></td>
        <td data-name="localizBrasilInstitVinculOrient"<?= $Page->localizBrasilInstitVinculOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizBrasilInstitVinculOrient">
<span<?= $Page->localizBrasilInstitVinculOrient->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->localizExtInstitVinculOrient->Visible) { // localizExtInstitVinculOrient ?>
    <tr id="r_localizExtInstitVinculOrient"<?= $Page->localizExtInstitVinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_localizExtInstitVinculOrient"><?= $Page->localizExtInstitVinculOrient->caption() ?></span></td>
        <td data-name="localizExtInstitVinculOrient"<?= $Page->localizExtInstitVinculOrient->cellAttributes() ?>>
<span id="el_p_ex_planilha_localizExtInstitVinculOrient">
<span<?= $Page->localizExtInstitVinculOrient->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemOrigemBrasilUF->Visible) { // benefViagemOrigemBrasilUF ?>
    <tr id="r_benefViagemOrigemBrasilUF"<?= $Page->benefViagemOrigemBrasilUF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemOrigemBrasilUF"><?= $Page->benefViagemOrigemBrasilUF->caption() ?></span></td>
        <td data-name="benefViagemOrigemBrasilUF"<?= $Page->benefViagemOrigemBrasilUF->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemOrigemBrasilUF">
<span<?= $Page->benefViagemOrigemBrasilUF->viewAttributes() ?>>
<?= $Page->benefViagemOrigemBrasilUF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemOrigemBrasilCidade->Visible) { // benefViagemOrigemBrasilCidade ?>
    <tr id="r_benefViagemOrigemBrasilCidade"<?= $Page->benefViagemOrigemBrasilCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemOrigemBrasilCidade"><?= $Page->benefViagemOrigemBrasilCidade->caption() ?></span></td>
        <td data-name="benefViagemOrigemBrasilCidade"<?= $Page->benefViagemOrigemBrasilCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemOrigemBrasilCidade">
<span<?= $Page->benefViagemOrigemBrasilCidade->viewAttributes() ?>>
<?= $Page->benefViagemOrigemBrasilCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemOrigemExtPais->Visible) { // benefViagemOrigemExtPais ?>
    <tr id="r_benefViagemOrigemExtPais"<?= $Page->benefViagemOrigemExtPais->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemOrigemExtPais"><?= $Page->benefViagemOrigemExtPais->caption() ?></span></td>
        <td data-name="benefViagemOrigemExtPais"<?= $Page->benefViagemOrigemExtPais->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemOrigemExtPais">
<span<?= $Page->benefViagemOrigemExtPais->viewAttributes() ?>>
<?= $Page->benefViagemOrigemExtPais->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemOrigemExtCidade->Visible) { // benefViagemOrigemExtCidade ?>
    <tr id="r_benefViagemOrigemExtCidade"<?= $Page->benefViagemOrigemExtCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemOrigemExtCidade"><?= $Page->benefViagemOrigemExtCidade->caption() ?></span></td>
        <td data-name="benefViagemOrigemExtCidade"<?= $Page->benefViagemOrigemExtCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemOrigemExtCidade">
<span<?= $Page->benefViagemOrigemExtCidade->viewAttributes() ?>>
<?= $Page->benefViagemOrigemExtCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilOuExt->Visible) { // benefViagemDestinoBrasilOuExt ?>
    <tr id="r_benefViagemDestinoBrasilOuExt"<?= $Page->benefViagemDestinoBrasilOuExt->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemDestinoBrasilOuExt"><?= $Page->benefViagemDestinoBrasilOuExt->caption() ?></span></td>
        <td data-name="benefViagemDestinoBrasilOuExt"<?= $Page->benefViagemDestinoBrasilOuExt->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemDestinoBrasilOuExt">
<span<?= $Page->benefViagemDestinoBrasilOuExt->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilUF->Visible) { // benefViagemDestinoBrasilUF ?>
    <tr id="r_benefViagemDestinoBrasilUF"<?= $Page->benefViagemDestinoBrasilUF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemDestinoBrasilUF"><?= $Page->benefViagemDestinoBrasilUF->caption() ?></span></td>
        <td data-name="benefViagemDestinoBrasilUF"<?= $Page->benefViagemDestinoBrasilUF->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemDestinoBrasilUF">
<span<?= $Page->benefViagemDestinoBrasilUF->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilUF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilCidade->Visible) { // benefViagemDestinoBrasilCidade ?>
    <tr id="r_benefViagemDestinoBrasilCidade"<?= $Page->benefViagemDestinoBrasilCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemDestinoBrasilCidade"><?= $Page->benefViagemDestinoBrasilCidade->caption() ?></span></td>
        <td data-name="benefViagemDestinoBrasilCidade"<?= $Page->benefViagemDestinoBrasilCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemDestinoBrasilCidade">
<span<?= $Page->benefViagemDestinoBrasilCidade->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemDestinoExtPais->Visible) { // benefViagemDestinoExtPais ?>
    <tr id="r_benefViagemDestinoExtPais"<?= $Page->benefViagemDestinoExtPais->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemDestinoExtPais"><?= $Page->benefViagemDestinoExtPais->caption() ?></span></td>
        <td data-name="benefViagemDestinoExtPais"<?= $Page->benefViagemDestinoExtPais->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemDestinoExtPais">
<span<?= $Page->benefViagemDestinoExtPais->viewAttributes() ?>>
<?= $Page->benefViagemDestinoExtPais->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemDestinoExtCidade->Visible) { // benefViagemDestinoExtCidade ?>
    <tr id="r_benefViagemDestinoExtCidade"<?= $Page->benefViagemDestinoExtCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemDestinoExtCidade"><?= $Page->benefViagemDestinoExtCidade->caption() ?></span></td>
        <td data-name="benefViagemDestinoExtCidade"<?= $Page->benefViagemDestinoExtCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemDestinoExtCidade">
<span<?= $Page->benefViagemDestinoExtCidade->viewAttributes() ?>>
<?= $Page->benefViagemDestinoExtCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
    <tr id="r_benefViagemTipoTrecho"<?= $Page->benefViagemTipoTrecho->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemTipoTrecho"><?= $Page->benefViagemTipoTrecho->caption() ?></span></td>
        <td data-name="benefViagemTipoTrecho"<?= $Page->benefViagemTipoTrecho->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemTipoTrecho">
<span<?= $Page->benefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->benefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
    <tr id="r_benefViagemPassagemMoeda"<?= $Page->benefViagemPassagemMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemPassagemMoeda"><?= $Page->benefViagemPassagemMoeda->caption() ?></span></td>
        <td data-name="benefViagemPassagemMoeda"<?= $Page->benefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemPassagemMoeda">
<span<?= $Page->benefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->benefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
    <tr id="r_benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_benefViagemPassagemValor"><?= $Page->benefViagemPassagemValor->caption() ?></span></td>
        <td data-name="benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el_p_ex_planilha_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1Visitada->Visible) { // institN1Visitada ?>
    <tr id="r_institN1Visitada"<?= $Page->institN1Visitada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1Visitada"><?= $Page->institN1Visitada->caption() ?></span></td>
        <td data-name="institN1Visitada"<?= $Page->institN1Visitada->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1Visitada">
<span<?= $Page->institN1Visitada->viewAttributes() ?>>
<?= $Page->institN1Visitada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2Visitada->Visible) { // institN2Visitada ?>
    <tr id="r_institN2Visitada"<?= $Page->institN2Visitada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2Visitada"><?= $Page->institN2Visitada->caption() ?></span></td>
        <td data-name="institN2Visitada"<?= $Page->institN2Visitada->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2Visitada">
<span<?= $Page->institN2Visitada->viewAttributes() ?>>
<?= $Page->institN2Visitada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3Visitada->Visible) { // institN3Visitada ?>
    <tr id="r_institN3Visitada"<?= $Page->institN3Visitada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3Visitada"><?= $Page->institN3Visitada->caption() ?></span></td>
        <td data-name="institN3Visitada"<?= $Page->institN3Visitada->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3Visitada">
<span<?= $Page->institN3Visitada->viewAttributes() ?>>
<?= $Page->institN3Visitada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institVisitadaBrasilOuExt->Visible) { // institVisitadaBrasilOuExt ?>
    <tr id="r_institVisitadaBrasilOuExt"<?= $Page->institVisitadaBrasilOuExt->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institVisitadaBrasilOuExt"><?= $Page->institVisitadaBrasilOuExt->caption() ?></span></td>
        <td data-name="institVisitadaBrasilOuExt"<?= $Page->institVisitadaBrasilOuExt->cellAttributes() ?>>
<span id="el_p_ex_planilha_institVisitadaBrasilOuExt">
<span<?= $Page->institVisitadaBrasilOuExt->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institVisitadaBrasilCidade->Visible) { // institVisitadaBrasilCidade ?>
    <tr id="r_institVisitadaBrasilCidade"<?= $Page->institVisitadaBrasilCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institVisitadaBrasilCidade"><?= $Page->institVisitadaBrasilCidade->caption() ?></span></td>
        <td data-name="institVisitadaBrasilCidade"<?= $Page->institVisitadaBrasilCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_institVisitadaBrasilCidade">
<span<?= $Page->institVisitadaBrasilCidade->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institVisitadaBrasilUF->Visible) { // institVisitadaBrasilUF ?>
    <tr id="r_institVisitadaBrasilUF"<?= $Page->institVisitadaBrasilUF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institVisitadaBrasilUF"><?= $Page->institVisitadaBrasilUF->caption() ?></span></td>
        <td data-name="institVisitadaBrasilUF"<?= $Page->institVisitadaBrasilUF->cellAttributes() ?>>
<span id="el_p_ex_planilha_institVisitadaBrasilUF">
<span<?= $Page->institVisitadaBrasilUF->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilUF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institVisitadaExtPais->Visible) { // institVisitadaExtPais ?>
    <tr id="r_institVisitadaExtPais"<?= $Page->institVisitadaExtPais->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institVisitadaExtPais"><?= $Page->institVisitadaExtPais->caption() ?></span></td>
        <td data-name="institVisitadaExtPais"<?= $Page->institVisitadaExtPais->cellAttributes() ?>>
<span id="el_p_ex_planilha_institVisitadaExtPais">
<span<?= $Page->institVisitadaExtPais->viewAttributes() ?>>
<?= $Page->institVisitadaExtPais->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institVisitadaExtCidade->Visible) { // institVisitadaExtCidade ?>
    <tr id="r_institVisitadaExtCidade"<?= $Page->institVisitadaExtCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institVisitadaExtCidade"><?= $Page->institVisitadaExtCidade->caption() ?></span></td>
        <td data-name="institVisitadaExtCidade"<?= $Page->institVisitadaExtCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_institVisitadaExtCidade">
<span<?= $Page->institVisitadaExtCidade->viewAttributes() ?>>
<?= $Page->institVisitadaExtCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN1Ministrante->Visible) { // institN1Ministrante ?>
    <tr id="r_institN1Ministrante"<?= $Page->institN1Ministrante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN1Ministrante"><?= $Page->institN1Ministrante->caption() ?></span></td>
        <td data-name="institN1Ministrante"<?= $Page->institN1Ministrante->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN1Ministrante">
<span<?= $Page->institN1Ministrante->viewAttributes() ?>>
<?= $Page->institN1Ministrante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN2Ministrante->Visible) { // institN2Ministrante ?>
    <tr id="r_institN2Ministrante"<?= $Page->institN2Ministrante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN2Ministrante"><?= $Page->institN2Ministrante->caption() ?></span></td>
        <td data-name="institN2Ministrante"<?= $Page->institN2Ministrante->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN2Ministrante">
<span<?= $Page->institN2Ministrante->viewAttributes() ?>>
<?= $Page->institN2Ministrante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institN3Ministrante->Visible) { // institN3Ministrante ?>
    <tr id="r_institN3Ministrante"<?= $Page->institN3Ministrante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institN3Ministrante"><?= $Page->institN3Ministrante->caption() ?></span></td>
        <td data-name="institN3Ministrante"<?= $Page->institN3Ministrante->cellAttributes() ?>>
<span id="el_p_ex_planilha_institN3Ministrante">
<span<?= $Page->institN3Ministrante->viewAttributes() ?>>
<?= $Page->institN3Ministrante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institMinistranteBrasilOuExt->Visible) { // institMinistranteBrasilOuExt ?>
    <tr id="r_institMinistranteBrasilOuExt"<?= $Page->institMinistranteBrasilOuExt->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institMinistranteBrasilOuExt"><?= $Page->institMinistranteBrasilOuExt->caption() ?></span></td>
        <td data-name="institMinistranteBrasilOuExt"<?= $Page->institMinistranteBrasilOuExt->cellAttributes() ?>>
<span id="el_p_ex_planilha_institMinistranteBrasilOuExt">
<span<?= $Page->institMinistranteBrasilOuExt->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institMinistranteBrasilUF->Visible) { // institMinistranteBrasilUF ?>
    <tr id="r_institMinistranteBrasilUF"<?= $Page->institMinistranteBrasilUF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institMinistranteBrasilUF"><?= $Page->institMinistranteBrasilUF->caption() ?></span></td>
        <td data-name="institMinistranteBrasilUF"<?= $Page->institMinistranteBrasilUF->cellAttributes() ?>>
<span id="el_p_ex_planilha_institMinistranteBrasilUF">
<span<?= $Page->institMinistranteBrasilUF->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilUF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institMinistranteBrasilCidade->Visible) { // institMinistranteBrasilCidade ?>
    <tr id="r_institMinistranteBrasilCidade"<?= $Page->institMinistranteBrasilCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institMinistranteBrasilCidade"><?= $Page->institMinistranteBrasilCidade->caption() ?></span></td>
        <td data-name="institMinistranteBrasilCidade"<?= $Page->institMinistranteBrasilCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_institMinistranteBrasilCidade">
<span<?= $Page->institMinistranteBrasilCidade->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilCidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institMinistranteExtPais->Visible) { // institMinistranteExtPais ?>
    <tr id="r_institMinistranteExtPais"<?= $Page->institMinistranteExtPais->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institMinistranteExtPais"><?= $Page->institMinistranteExtPais->caption() ?></span></td>
        <td data-name="institMinistranteExtPais"<?= $Page->institMinistranteExtPais->cellAttributes() ?>>
<span id="el_p_ex_planilha_institMinistranteExtPais">
<span<?= $Page->institMinistranteExtPais->viewAttributes() ?>>
<?= $Page->institMinistranteExtPais->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->institMinistranteExtCidade->Visible) { // institMinistranteExtCidade ?>
    <tr id="r_institMinistranteExtCidade"<?= $Page->institMinistranteExtCidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ex_planilha_institMinistranteExtCidade"><?= $Page->institMinistranteExtCidade->caption() ?></span></td>
        <td data-name="institMinistranteExtCidade"<?= $Page->institMinistranteExtCidade->cellAttributes() ?>>
<span id="el_p_ex_planilha_institMinistranteExtCidade">
<span<?= $Page->institMinistranteExtCidade->viewAttributes() ?>>
<?= $Page->institMinistranteExtCidade->getViewValue() ?></span>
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
