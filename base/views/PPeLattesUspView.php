<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeLattesUspView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_lattes_usp: currentTable } });
var currentForm, currentPageID;
var fp_pe_lattes_uspview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_lattes_uspview = new ew.Form("fp_pe_lattes_uspview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_lattes_uspview;
    loadjs.done("fp_pe_lattes_uspview");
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
<form name="fp_pe_lattes_uspview" id="fp_pe_lattes_uspview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_lattes_usp">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->CriterioDeResolucaoDeNomes->Visible) { // CriterioDeResolucaoDeNomes ?>
    <tr id="r_CriterioDeResolucaoDeNomes"<?= $Page->CriterioDeResolucaoDeNomes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CriterioDeResolucaoDeNomes"><?= $Page->CriterioDeResolucaoDeNomes->caption() ?></span></td>
        <td data-name="CriterioDeResolucaoDeNomes"<?= $Page->CriterioDeResolucaoDeNomes->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CriterioDeResolucaoDeNomes">
<span<?= $Page->CriterioDeResolucaoDeNomes->viewAttributes() ?>>
<?= $Page->CriterioDeResolucaoDeNomes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeOriginal->Visible) { // NomeOriginal ?>
    <tr id="r_NomeOriginal"<?= $Page->NomeOriginal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeOriginal"><?= $Page->NomeOriginal->caption() ?></span></td>
        <td data-name="NomeOriginal"<?= $Page->NomeOriginal->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeOriginal">
<span<?= $Page->NomeOriginal->viewAttributes() ?>>
<?= $Page->NomeOriginal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->LinkLattes->Visible) { // LinkLattes ?>
    <tr id="r_LinkLattes"<?= $Page->LinkLattes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_LinkLattes"><?= $Page->LinkLattes->caption() ?></span></td>
        <td data-name="LinkLattes"<?= $Page->LinkLattes->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_LinkLattes">
<span<?= $Page->LinkLattes->viewAttributes() ?>>
<?= $Page->LinkLattes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeLattes->Visible) { // NomeLattes ?>
    <tr id="r_NomeLattes"<?= $Page->NomeLattes->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeLattes"><?= $Page->NomeLattes->caption() ?></span></td>
        <td data-name="NomeLattes"<?= $Page->NomeLattes->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeLattes">
<span<?= $Page->NomeLattes->viewAttributes() ?>>
<?= $Page->NomeLattes->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CidadeNatal->Visible) { // CidadeNatal ?>
    <tr id="r_CidadeNatal"<?= $Page->CidadeNatal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CidadeNatal"><?= $Page->CidadeNatal->caption() ?></span></td>
        <td data-name="CidadeNatal"<?= $Page->CidadeNatal->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CidadeNatal">
<span<?= $Page->CidadeNatal->viewAttributes() ?>>
<?= $Page->CidadeNatal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->DataAtualizacao->Visible) { // DataAtualizacao ?>
    <tr id="r_DataAtualizacao"<?= $Page->DataAtualizacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_DataAtualizacao"><?= $Page->DataAtualizacao->caption() ?></span></td>
        <td data-name="DataAtualizacao"<?= $Page->DataAtualizacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_DataAtualizacao">
<span<?= $Page->DataAtualizacao->viewAttributes() ?>>
<?= $Page->DataAtualizacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->HoraAtualizacao->Visible) { // HoraAtualizacao ?>
    <tr id="r_HoraAtualizacao"<?= $Page->HoraAtualizacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_HoraAtualizacao"><?= $Page->HoraAtualizacao->caption() ?></span></td>
        <td data-name="HoraAtualizacao"<?= $Page->HoraAtualizacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_HoraAtualizacao">
<span<?= $Page->HoraAtualizacao->viewAttributes() ?>>
<?= $Page->HoraAtualizacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->EstadoNatal->Visible) { // EstadoNatal ?>
    <tr id="r_EstadoNatal"<?= $Page->EstadoNatal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_EstadoNatal"><?= $Page->EstadoNatal->caption() ?></span></td>
        <td data-name="EstadoNatal"<?= $Page->EstadoNatal->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_EstadoNatal">
<span<?= $Page->EstadoNatal->viewAttributes() ?>>
<?= $Page->EstadoNatal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Nacionalidade->Visible) { // Nacionalidade ?>
    <tr id="r_Nacionalidade"<?= $Page->Nacionalidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_Nacionalidade"><?= $Page->Nacionalidade->caption() ?></span></td>
        <td data-name="Nacionalidade"<?= $Page->Nacionalidade->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_Nacionalidade">
<span<?= $Page->Nacionalidade->viewAttributes() ?>>
<?= $Page->Nacionalidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->PaisNatal->Visible) { // PaisNatal ?>
    <tr id="r_PaisNatal"<?= $Page->PaisNatal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_PaisNatal"><?= $Page->PaisNatal->caption() ?></span></td>
        <td data-name="PaisNatal"<?= $Page->PaisNatal->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_PaisNatal">
<span<?= $Page->PaisNatal->viewAttributes() ?>>
<?= $Page->PaisNatal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->EstadoEnderecoProfissional->Visible) { // EstadoEnderecoProfissional ?>
    <tr id="r_EstadoEnderecoProfissional"<?= $Page->EstadoEnderecoProfissional->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_EstadoEnderecoProfissional"><?= $Page->EstadoEnderecoProfissional->caption() ?></span></td>
        <td data-name="EstadoEnderecoProfissional"<?= $Page->EstadoEnderecoProfissional->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_EstadoEnderecoProfissional">
<span<?= $Page->EstadoEnderecoProfissional->viewAttributes() ?>>
<?= $Page->EstadoEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->PaisEnderecoProfissional->Visible) { // PaisEnderecoProfissional ?>
    <tr id="r_PaisEnderecoProfissional"<?= $Page->PaisEnderecoProfissional->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_PaisEnderecoProfissional"><?= $Page->PaisEnderecoProfissional->caption() ?></span></td>
        <td data-name="PaisEnderecoProfissional"<?= $Page->PaisEnderecoProfissional->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_PaisEnderecoProfissional">
<span<?= $Page->PaisEnderecoProfissional->viewAttributes() ?>>
<?= $Page->PaisEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CEP->Visible) { // CEP ?>
    <tr id="r_CEP"<?= $Page->CEP->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CEP"><?= $Page->CEP->caption() ?></span></td>
        <td data-name="CEP"<?= $Page->CEP->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CEP">
<span<?= $Page->CEP->viewAttributes() ?>>
<?= $Page->CEP->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CidadeEnderecoProfissional->Visible) { // CidadeEnderecoProfissional ?>
    <tr id="r_CidadeEnderecoProfissional"<?= $Page->CidadeEnderecoProfissional->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CidadeEnderecoProfissional"><?= $Page->CidadeEnderecoProfissional->caption() ?></span></td>
        <td data-name="CidadeEnderecoProfissional"<?= $Page->CidadeEnderecoProfissional->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CidadeEnderecoProfissional">
<span<?= $Page->CidadeEnderecoProfissional->viewAttributes() ?>>
<?= $Page->CidadeEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CodigoInstituicaoProfissional->Visible) { // CodigoInstituicaoProfissional ?>
    <tr id="r_CodigoInstituicaoProfissional"<?= $Page->CodigoInstituicaoProfissional->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CodigoInstituicaoProfissional"><?= $Page->CodigoInstituicaoProfissional->caption() ?></span></td>
        <td data-name="CodigoInstituicaoProfissional"<?= $Page->CodigoInstituicaoProfissional->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CodigoInstituicaoProfissional">
<span<?= $Page->CodigoInstituicaoProfissional->viewAttributes() ?>>
<?= $Page->CodigoInstituicaoProfissional->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CodigoDepartamento->Visible) { // CodigoDepartamento ?>
    <tr id="r_CodigoDepartamento"<?= $Page->CodigoDepartamento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CodigoDepartamento"><?= $Page->CodigoDepartamento->caption() ?></span></td>
        <td data-name="CodigoDepartamento"<?= $Page->CodigoDepartamento->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CodigoDepartamento">
<span<?= $Page->CodigoDepartamento->viewAttributes() ?>>
<?= $Page->CodigoDepartamento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeDaInstituicao->Visible) { // NomeDaInstituicao ?>
    <tr id="r_NomeDaInstituicao"<?= $Page->NomeDaInstituicao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeDaInstituicao"><?= $Page->NomeDaInstituicao->caption() ?></span></td>
        <td data-name="NomeDaInstituicao"<?= $Page->NomeDaInstituicao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeDaInstituicao">
<span<?= $Page->NomeDaInstituicao->viewAttributes() ?>>
<?= $Page->NomeDaInstituicao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->CodigoOrgao->Visible) { // CodigoOrgao ?>
    <tr id="r_CodigoOrgao"<?= $Page->CodigoOrgao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_CodigoOrgao"><?= $Page->CodigoOrgao->caption() ?></span></td>
        <td data-name="CodigoOrgao"<?= $Page->CodigoOrgao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_CodigoOrgao">
<span<?= $Page->CodigoOrgao->viewAttributes() ?>>
<?= $Page->CodigoOrgao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeDepartamento->Visible) { // NomeDepartamento ?>
    <tr id="r_NomeDepartamento"<?= $Page->NomeDepartamento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeDepartamento"><?= $Page->NomeDepartamento->caption() ?></span></td>
        <td data-name="NomeDepartamento"<?= $Page->NomeDepartamento->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeDepartamento">
<span<?= $Page->NomeDepartamento->viewAttributes() ?>>
<?= $Page->NomeDepartamento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->GrandeArea->Visible) { // GrandeArea ?>
    <tr id="r_GrandeArea"<?= $Page->GrandeArea->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_GrandeArea"><?= $Page->GrandeArea->caption() ?></span></td>
        <td data-name="GrandeArea"<?= $Page->GrandeArea->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_GrandeArea">
<span<?= $Page->GrandeArea->viewAttributes() ?>>
<?= $Page->GrandeArea->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeOrgao->Visible) { // NomeOrgao ?>
    <tr id="r_NomeOrgao"<?= $Page->NomeOrgao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeOrgao"><?= $Page->NomeOrgao->caption() ?></span></td>
        <td data-name="NomeOrgao"<?= $Page->NomeOrgao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeOrgao">
<span<?= $Page->NomeOrgao->viewAttributes() ?>>
<?= $Page->NomeOrgao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Area->Visible) { // Area ?>
    <tr id="r_Area"<?= $Page->Area->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_Area"><?= $Page->Area->caption() ?></span></td>
        <td data-name="Area"<?= $Page->Area->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_Area">
<span<?= $Page->Area->viewAttributes() ?>>
<?= $Page->Area->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->MaiorFormacaoTitulacao->Visible) { // MaiorFormacaoTitulacao ?>
    <tr id="r_MaiorFormacaoTitulacao"<?= $Page->MaiorFormacaoTitulacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_MaiorFormacaoTitulacao"><?= $Page->MaiorFormacaoTitulacao->caption() ?></span></td>
        <td data-name="MaiorFormacaoTitulacao"<?= $Page->MaiorFormacaoTitulacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_MaiorFormacaoTitulacao">
<span<?= $Page->MaiorFormacaoTitulacao->viewAttributes() ?>>
<?= $Page->MaiorFormacaoTitulacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->SubArea->Visible) { // SubArea ?>
    <tr id="r_SubArea"<?= $Page->SubArea->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_SubArea"><?= $Page->SubArea->caption() ?></span></td>
        <td data-name="SubArea"<?= $Page->SubArea->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_SubArea">
<span<?= $Page->SubArea->viewAttributes() ?>>
<?= $Page->SubArea->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->InicioTitulacao->Visible) { // InicioTitulacao ?>
    <tr id="r_InicioTitulacao"<?= $Page->InicioTitulacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_InicioTitulacao"><?= $Page->InicioTitulacao->caption() ?></span></td>
        <td data-name="InicioTitulacao"<?= $Page->InicioTitulacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_InicioTitulacao">
<span<?= $Page->InicioTitulacao->viewAttributes() ?>>
<?= $Page->InicioTitulacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->LocalMaiorFormacao->Visible) { // LocalMaiorFormacao ?>
    <tr id="r_LocalMaiorFormacao"<?= $Page->LocalMaiorFormacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_LocalMaiorFormacao"><?= $Page->LocalMaiorFormacao->caption() ?></span></td>
        <td data-name="LocalMaiorFormacao"<?= $Page->LocalMaiorFormacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_LocalMaiorFormacao">
<span<?= $Page->LocalMaiorFormacao->viewAttributes() ?>>
<?= $Page->LocalMaiorFormacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->FimTitulacao->Visible) { // FimTitulacao ?>
    <tr id="r_FimTitulacao"<?= $Page->FimTitulacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_FimTitulacao"><?= $Page->FimTitulacao->caption() ?></span></td>
        <td data-name="FimTitulacao"<?= $Page->FimTitulacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_FimTitulacao">
<span<?= $Page->FimTitulacao->viewAttributes() ?>>
<?= $Page->FimTitulacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NomeDoCargoFuncao->Visible) { // NomeDoCargoFuncao ?>
    <tr id="r_NomeDoCargoFuncao"<?= $Page->NomeDoCargoFuncao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NomeDoCargoFuncao"><?= $Page->NomeDoCargoFuncao->caption() ?></span></td>
        <td data-name="NomeDoCargoFuncao"<?= $Page->NomeDoCargoFuncao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NomeDoCargoFuncao">
<span<?= $Page->NomeDoCargoFuncao->viewAttributes() ?>>
<?= $Page->NomeDoCargoFuncao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->PossuiLivreDocencia->Visible) { // PossuiLivreDocencia ?>
    <tr id="r_PossuiLivreDocencia"<?= $Page->PossuiLivreDocencia->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_PossuiLivreDocencia"><?= $Page->PossuiLivreDocencia->caption() ?></span></td>
        <td data-name="PossuiLivreDocencia"<?= $Page->PossuiLivreDocencia->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_PossuiLivreDocencia">
<span<?= $Page->PossuiLivreDocencia->viewAttributes() ?>>
<?= $Page->PossuiLivreDocencia->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->InicioAtuacao->Visible) { // InicioAtuacao ?>
    <tr id="r_InicioAtuacao"<?= $Page->InicioAtuacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_InicioAtuacao"><?= $Page->InicioAtuacao->caption() ?></span></td>
        <td data-name="InicioAtuacao"<?= $Page->InicioAtuacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_InicioAtuacao">
<span<?= $Page->InicioAtuacao->viewAttributes() ?>>
<?= $Page->InicioAtuacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->LocalAtuacao->Visible) { // LocalAtuacao ?>
    <tr id="r_LocalAtuacao"<?= $Page->LocalAtuacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_LocalAtuacao"><?= $Page->LocalAtuacao->caption() ?></span></td>
        <td data-name="LocalAtuacao"<?= $Page->LocalAtuacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_LocalAtuacao">
<span<?= $Page->LocalAtuacao->viewAttributes() ?>>
<?= $Page->LocalAtuacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->FimAtuacao->Visible) { // FimAtuacao ?>
    <tr id="r_FimAtuacao"<?= $Page->FimAtuacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_FimAtuacao"><?= $Page->FimAtuacao->caption() ?></span></td>
        <td data-name="FimAtuacao"<?= $Page->FimAtuacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_FimAtuacao">
<span<?= $Page->FimAtuacao->viewAttributes() ?>>
<?= $Page->FimAtuacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->HorasSemanais->Visible) { // HorasSemanais ?>
    <tr id="r_HorasSemanais"<?= $Page->HorasSemanais->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_HorasSemanais"><?= $Page->HorasSemanais->caption() ?></span></td>
        <td data-name="HorasSemanais"<?= $Page->HorasSemanais->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_HorasSemanais">
<span<?= $Page->HorasSemanais->viewAttributes() ?>>
<?= $Page->HorasSemanais->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->Identificacao->Visible) { // Identificação ?>
    <tr id="r_Identificacao"<?= $Page->Identificacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_Identificacao"><?= $Page->Identificacao->caption() ?></span></td>
        <td data-name="Identificacao"<?= $Page->Identificacao->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_Identificacao">
<span<?= $Page->Identificacao->viewAttributes() ?>>
<?= $Page->Identificacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->NumVezesProfessorVisitante->Visible) { // NumVezesProfessorVisitante ?>
    <tr id="r_NumVezesProfessorVisitante"<?= $Page->NumVezesProfessorVisitante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_NumVezesProfessorVisitante"><?= $Page->NumVezesProfessorVisitante->caption() ?></span></td>
        <td data-name="NumVezesProfessorVisitante"<?= $Page->NumVezesProfessorVisitante->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_NumVezesProfessorVisitante">
<span<?= $Page->NumVezesProfessorVisitante->viewAttributes() ?>>
<?= $Page->NumVezesProfessorVisitante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
    <tr id="r_idLattes16"<?= $Page->idLattes16->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_lattes_usp_idLattes16"><?= $Page->idLattes16->caption() ?></span></td>
        <td data-name="idLattes16"<?= $Page->idLattes16->cellAttributes() ?>>
<span id="el_p_pe_lattes_usp_idLattes16">
<span<?= $Page->idLattes16->viewAttributes() ?>>
<?= $Page->idLattes16->getViewValue() ?></span>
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
