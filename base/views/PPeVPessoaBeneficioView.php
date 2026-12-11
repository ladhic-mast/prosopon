<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeVPessoaBeneficioView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_pe_v_pessoa_beneficioview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_pessoa_beneficioview = new ew.Form("fp_pe_v_pessoa_beneficioview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_pe_v_pessoa_beneficioview;
    loadjs.done("fp_pe_v_pessoa_beneficioview");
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
<?php if (!$Page->isExport()) { ?>
<div class="mb-2">
    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(window.location.href);this.textContent='Link copiado';" title="Copiar o endereço permanente deste registro">Link permanente deste registro</button>
</div>
<?php } ?>
<form name="fp_pe_v_pessoa_beneficioview" id="fp_pe_v_pessoa_beneficioview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_v_pessoa_beneficio">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
    <tr id="r_IDnumeroProcesso"<?= $Page->IDnumeroProcesso->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnumeroProcesso"><?= $Page->IDnumeroProcesso->caption() ?></span></td>
        <td data-name="IDnumeroProcesso"<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if (!$Page->isExport() && AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}acervo.php')) { // Acervo digital
    $anexosProcesso = anexoPdfListaDoProcesso($Page->IDnumeroProcesso->CurrentValue);
    $anexosBeneficio = anexoPdfListaDoBeneficio($Page->idGeral->CurrentValue);
?>
<?php if (count($anexosProcesso) + count($anexosBeneficio) > 0) { ?>
    <tr id="r_acervo">
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_acervo">Anexos</span></td>
        <td data-name="acervo">
<?php foreach ($anexosProcesso as $anexo) {
    $rotuloAnexo = anexoPdfCategoriaRotulo($anexo["categoria"] ?? "");
    if ($rotuloAnexo == "") {
        $rotuloAnexo = "Documento do processo";
    }
    $provenienciaAnexo = trim(strval($anexo["proveniencia"] ?? ""));
?>
<a class="btn btn-sm btn-outline-secondary mr-1 mb-1" href="<?= HtmlEncode(GetUrl("acervo") . "?baixar=" . intval($anexo["idAnexo"])) ?>" target="_blank" rel="noopener"<?= $provenienciaAnexo != "" ? " title=\"" . HtmlEncode($provenienciaAnexo) . "\"" : "" ?>><i class="fas <?= HtmlEncode(Acervo::iconeArquivo(strval($anexo["nomeArquivo"]))) ?>"></i> <?= HtmlEncode($rotuloAnexo) ?></a>
<?php if ($provenienciaAnexo != "") { ?>
<span class="d-block small text-muted mb-1">Proveniência: <?= HtmlEncode($provenienciaAnexo) ?></span>
<?php } ?>
<?php } ?>
<?php foreach ($anexosBeneficio as $anexo) {
    $rotuloAnexo = anexoPdfCategoriaRotulo($anexo["categoria"] ?? "");
    if ($rotuloAnexo == "") {
        $rotuloAnexo = "Documento do benefício";
    }
    $provenienciaAnexo = trim(strval($anexo["proveniencia"] ?? ""));
?>
<a class="btn btn-sm btn-outline-secondary mr-1 mb-1" href="<?= HtmlEncode(GetUrl("acervo") . "?baixar=" . intval($anexo["idAnexo"])) ?>" target="_blank" rel="noopener"<?= $provenienciaAnexo != "" ? " title=\"" . HtmlEncode($provenienciaAnexo) . "\"" : "" ?>><i class="fas <?= HtmlEncode(Acervo::iconeArquivo(strval($anexo["nomeArquivo"]))) ?>"></i> <?= HtmlEncode($rotuloAnexo . " (este benefício)") ?></a>
<?php if ($provenienciaAnexo != "") { ?>
<span class="d-block small text-muted mb-1">Proveniência: <?= HtmlEncode($provenienciaAnexo) ?></span>
<?php } ?>
<?php } ?>
</td>
    </tr>
<?php } ?>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
    <tr id="r_IDbenefTipo"<?= $Page->IDbenefTipo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefTipo"><?= $Page->IDbenefTipo->caption() ?></span></td>
        <td data-name="IDbenefTipo"<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<span<?= $Page->IDbenefTipo->viewAttributes() ?>>
<?= $Page->IDbenefTipo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->infoComplementar->Visible && trim(strval($Page->infoComplementar->CurrentValue)) !== "") { // infoComplementar ?>
    <tr id="r_infoComplementar"<?= $Page->infoComplementar->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_infoComplementar"><?= $Page->infoComplementar->caption() ?></span></td>
        <td data-name="infoComplementar"<?= $Page->infoComplementar->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_infoComplementar">
<span<?= $Page->infoComplementar->viewAttributes() ?>>
<?= nl2br(HtmlEncode(strval($Page->infoComplementar->CurrentValue))) ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <tr id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_ano"><?= $Page->ano->caption() ?></span></td>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
    <tr id="r_IDnumeroAta"<?= $Page->IDnumeroAta->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnumeroAta"><?= $Page->IDnumeroAta->caption() ?></span></td>
        <td data-name="IDnumeroAta"<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<?= $Page->IDnumeroAta->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
    <tr id="r_pagProcesso"<?= $Page->pagProcesso->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_pagProcesso"><?= $Page->pagProcesso->caption() ?></span></td>
        <td data-name="pagProcesso"<?= $Page->pagProcesso->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_pagProcesso">
<span<?= $Page->pagProcesso->viewAttributes() ?>>
<?php if (!EmptyString($Page->pagProcesso->TooltipValue) && $Page->pagProcesso->linkAttributes() != "") { ?>
<a<?= $Page->pagProcesso->linkAttributes() ?>><?= $Page->pagProcesso->getViewValue() ?></a>
<?php } else { ?>
<?= $Page->pagProcesso->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x_pagProcesso" class="d-none">
<?= $Page->pagProcesso->TooltipValue ?>
</span></span>
</span>
</td>
    </tr>
<?php } ?>
<?php $provenienciaAta = provenienciaAtaDoBeneficio($Page->idGeral->CurrentValue); if ($Page->pagProcesso->Visible && $provenienciaAta != "") { ?>
    <tr id="r_provenienciaAta">
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_provenienciaAta">Proveniência</span></td>
        <td data-name="provenienciaAta">
<span id="el_p_pe_v_pessoa_beneficio_provenienciaAta"><?= nl2br(HtmlEncode($provenienciaAta)) ?></span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
    <tr id="r_IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnumeroProcessoPai"><?= $Page->IDnumeroProcessoPai->caption() ?></span></td>
        <td data-name="IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnumeroProcessoPai">
<span<?= $Page->IDnumeroProcessoPai->viewAttributes() ?>>
<?= $Page->IDnumeroProcessoPai->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
    <tr id="r_IDcomissao"<?= $Page->IDcomissao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDcomissao"><?= $Page->IDcomissao->caption() ?></span></td>
        <td data-name="IDcomissao"<?= $Page->IDcomissao->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDcomissao">
<span<?= $Page->IDcomissao->viewAttributes() ?>>
<?= $Page->IDcomissao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
    <tr id="r_IDnomeBenefPF"<?= $Page->IDnomeBenefPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnomeBenefPF"><?= $Page->IDnomeBenefPF->caption() ?></span></td>
        <td data-name="IDnomeBenefPF"<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
<span<?= $Page->IDnomeBenefPF->viewAttributes() ?>>
<?= $Page->IDnomeBenefPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
    <tr id="r_IDinstit_VinculPF"<?= $Page->IDinstit_VinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_VinculPF"><?= $Page->IDinstit_VinculPF->caption() ?></span></td>
        <td data-name="IDinstit_VinculPF"<?= $Page->IDinstit_VinculPF->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_VinculPF">
<span<?= $Page->IDinstit_VinculPF->viewAttributes() ?>>
<?php if (!EmptyString($Page->IDinstit_VinculPF->TooltipValue) && $Page->IDinstit_VinculPF->linkAttributes() != "") { ?>
<a<?= $Page->IDinstit_VinculPF->linkAttributes() ?>><?= $Page->IDinstit_VinculPF->getViewValue() ?></a>
<?php } else { ?>
<?= $Page->IDinstit_VinculPF->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x_IDinstit_VinculPF" class="d-none">
<?= $Page->IDinstit_VinculPF->TooltipValue ?>
</span></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
    <tr id="r_IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?></span></td>
        <td data-name="IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Page->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
    <tr id="r_IDinstit_BenefPJ"<?= $Page->IDinstit_BenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_BenefPJ"><?= $Page->IDinstit_BenefPJ->caption() ?></span></td>
        <td data-name="IDinstit_BenefPJ"<?= $Page->IDinstit_BenefPJ->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_BenefPJ">
<span<?= $Page->IDinstit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDinstit_BenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
    <tr id="r_IDlocaliz_Instit_BenefPJ"<?= $Page->IDlocaliz_Instit_BenefPJ->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_Instit_BenefPJ"><?= $Page->IDlocaliz_Instit_BenefPJ->caption() ?></span></td>
        <td data-name="IDlocaliz_Instit_BenefPJ"<?= $Page->IDlocaliz_Instit_BenefPJ->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDlocaliz_Instit_BenefPJ">
<span<?= $Page->IDlocaliz_Instit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDlocaliz_Instit_BenefPJ->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
    <tr id="r_IDnomeSolic"<?= $Page->IDnomeSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnomeSolic"><?= $Page->IDnomeSolic->caption() ?></span></td>
        <td data-name="IDnomeSolic"<?= $Page->IDnomeSolic->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnomeSolic">
<span<?= $Page->IDnomeSolic->viewAttributes() ?>>
<?= $Page->IDnomeSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
    <tr id="r_IDinstit_VinculSolic"<?= $Page->IDinstit_VinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_VinculSolic"><?= $Page->IDinstit_VinculSolic->caption() ?></span></td>
        <td data-name="IDinstit_VinculSolic"<?= $Page->IDinstit_VinculSolic->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_VinculSolic">
<span<?= $Page->IDinstit_VinculSolic->viewAttributes() ?>>
<?= $Page->IDinstit_VinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
    <tr id="r_IDlocaliz_InstitVinculSolic"<?= $Page->IDlocaliz_InstitVinculSolic->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculSolic"><?= $Page->IDlocaliz_InstitVinculSolic->caption() ?></span></td>
        <td data-name="IDlocaliz_InstitVinculSolic"<?= $Page->IDlocaliz_InstitVinculSolic->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculSolic">
<span<?= $Page->IDlocaliz_InstitVinculSolic->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
    <tr id="r_IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo"><?= $Page->IDbenefDeliberacaoTipo->caption() ?></span></td>
        <td data-name="IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Page->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?php if (!EmptyString($Page->IDbenefDeliberacaoTipo->TooltipValue) && $Page->IDbenefDeliberacaoTipo->linkAttributes() != "") { ?>
<a<?= $Page->IDbenefDeliberacaoTipo->linkAttributes() ?>><?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?></a>
<?php } else { ?>
<?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x_IDbenefDeliberacaoTipo" class="d-none">
<?= $Page->IDbenefDeliberacaoTipo->TooltipValue ?>
</span></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
    <tr id="r_benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefDeliberacaoDescricao"><?= $Page->benefDeliberacaoDescricao->caption() ?></span></td>
        <td data-name="benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefDeliberacaoDescricao">
<span<?= $Page->benefDeliberacaoDescricao->viewAttributes() ?>>
<?= $Page->benefDeliberacaoDescricao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
    <tr id="r_IDbenefBolsaCategoria"<?= $Page->IDbenefBolsaCategoria->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefBolsaCategoria"><?= $Page->IDbenefBolsaCategoria->caption() ?></span></td>
        <td data-name="IDbenefBolsaCategoria"<?= $Page->IDbenefBolsaCategoria->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefBolsaCategoria">
<span<?= $Page->IDbenefBolsaCategoria->viewAttributes() ?>>
<?= $Page->IDbenefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
    <tr id="r_IDbenefBolsaNivel"<?= $Page->IDbenefBolsaNivel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefBolsaNivel"><?= $Page->IDbenefBolsaNivel->caption() ?></span></td>
        <td data-name="IDbenefBolsaNivel"<?= $Page->IDbenefBolsaNivel->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefBolsaNivel">
<span<?= $Page->IDbenefBolsaNivel->viewAttributes() ?>>
<?= $Page->IDbenefBolsaNivel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
    <tr id="r_IDbenefAuxilioCategoria"<?= $Page->IDbenefAuxilioCategoria->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefAuxilioCategoria"><?= $Page->IDbenefAuxilioCategoria->caption() ?></span></td>
        <td data-name="IDbenefAuxilioCategoria"<?= $Page->IDbenefAuxilioCategoria->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefAuxilioCategoria">
<span<?= $Page->IDbenefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
    <tr id="r_benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefAuxilioNomeEvento"><?= $Page->benefAuxilioNomeEvento->caption() ?></span></td>
        <td data-name="benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
    <tr id="r_benefQuantidade"<?= $Page->benefQuantidade->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefQuantidade"><?= $Page->benefQuantidade->caption() ?></span></td>
        <td data-name="benefQuantidade"<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
    <tr id="r_benefValorMensal"<?= $Page->benefValorMensal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefValorMensal"><?= $Page->benefValorMensal->caption() ?></span></td>
        <td data-name="benefValorMensal"<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
    <tr id="r_benefComplMensal"<?= $Page->benefComplMensal->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefComplMensal"><?= $Page->benefComplMensal->caption() ?></span></td>
        <td data-name="benefComplMensal"<?= $Page->benefComplMensal->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefComplMensal">
<span<?= $Page->benefComplMensal->viewAttributes() ?>>
<?= $Page->benefComplMensal->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
    <tr id="r_benefDuracao"<?= $Page->benefDuracao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefDuracao"><?= $Page->benefDuracao->caption() ?></span></td>
        <td data-name="benefDuracao"<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
    <tr id="r_IDbenefBolsaMoeda"<?= $Page->IDbenefBolsaMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefBolsaMoeda"><?= $Page->IDbenefBolsaMoeda->caption() ?></span></td>
        <td data-name="IDbenefBolsaMoeda"<?= $Page->IDbenefBolsaMoeda->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefBolsaMoeda">
<span<?= $Page->IDbenefBolsaMoeda->viewAttributes() ?>>
<?= $Page->IDbenefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
    <tr id="r_benefBolsaMontante"<?= $Page->benefBolsaMontante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefBolsaMontante"><?= $Page->benefBolsaMontante->caption() ?></span></td>
        <td data-name="benefBolsaMontante"<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
    <tr id="r_IDbenefAuxilioMoeda"<?= $Page->IDbenefAuxilioMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefAuxilioMoeda"><?= $Page->IDbenefAuxilioMoeda->caption() ?></span></td>
        <td data-name="IDbenefAuxilioMoeda"<?= $Page->IDbenefAuxilioMoeda->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefAuxilioMoeda">
<span<?= $Page->IDbenefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
    <tr id="r_benefAuxilioMontante"<?= $Page->benefAuxilioMontante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefAuxilioMontante"><?= $Page->benefAuxilioMontante->caption() ?></span></td>
        <td data-name="benefAuxilioMontante"<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
    <tr id="r_IDnomeOrient"<?= $Page->IDnomeOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDnomeOrient"><?= $Page->IDnomeOrient->caption() ?></span></td>
        <td data-name="IDnomeOrient"<?= $Page->IDnomeOrient->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDnomeOrient">
<span<?= $Page->IDnomeOrient->viewAttributes() ?>>
<?= $Page->IDnomeOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
    <tr id="r_IDinstit_VinculOrient"<?= $Page->IDinstit_VinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_VinculOrient"><?= $Page->IDinstit_VinculOrient->caption() ?></span></td>
        <td data-name="IDinstit_VinculOrient"<?= $Page->IDinstit_VinculOrient->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_VinculOrient">
<span<?= $Page->IDinstit_VinculOrient->viewAttributes() ?>>
<?= $Page->IDinstit_VinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
    <tr id="r_IDlocaliz_InstitVinculOrient"<?= $Page->IDlocaliz_InstitVinculOrient->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculOrient"><?= $Page->IDlocaliz_InstitVinculOrient->caption() ?></span></td>
        <td data-name="IDlocaliz_InstitVinculOrient"<?= $Page->IDlocaliz_InstitVinculOrient->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculOrient">
<span<?= $Page->IDlocaliz_InstitVinculOrient->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
    <tr id="r_IDbenefViagemOrigem"<?= $Page->IDbenefViagemOrigem->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefViagemOrigem"><?= $Page->IDbenefViagemOrigem->caption() ?></span></td>
        <td data-name="IDbenefViagemOrigem"<?= $Page->IDbenefViagemOrigem->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefViagemOrigem">
<span<?= $Page->IDbenefViagemOrigem->viewAttributes() ?>>
<?= $Page->IDbenefViagemOrigem->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
    <tr id="r_IDbenefViagemDestino"<?= $Page->IDbenefViagemDestino->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefViagemDestino"><?= $Page->IDbenefViagemDestino->caption() ?></span></td>
        <td data-name="IDbenefViagemDestino"<?= $Page->IDbenefViagemDestino->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefViagemDestino">
<span<?= $Page->IDbenefViagemDestino->viewAttributes() ?>>
<?= $Page->IDbenefViagemDestino->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
    <tr id="r_IDbenefViagemTipoTrecho"<?= $Page->IDbenefViagemTipoTrecho->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefViagemTipoTrecho"><?= $Page->IDbenefViagemTipoTrecho->caption() ?></span></td>
        <td data-name="IDbenefViagemTipoTrecho"<?= $Page->IDbenefViagemTipoTrecho->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefViagemTipoTrecho">
<span<?= $Page->IDbenefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->IDbenefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
    <tr id="r_IDbenefViagemPassagemMoeda"<?= $Page->IDbenefViagemPassagemMoeda->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDbenefViagemPassagemMoeda"><?= $Page->IDbenefViagemPassagemMoeda->caption() ?></span></td>
        <td data-name="IDbenefViagemPassagemMoeda"<?= $Page->IDbenefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDbenefViagemPassagemMoeda">
<span<?= $Page->IDbenefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->IDbenefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
    <tr id="r_benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_benefViagemPassagemValor"><?= $Page->benefViagemPassagemValor->caption() ?></span></td>
        <td data-name="benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
    <tr id="r_IDinstit_Visitada"<?= $Page->IDinstit_Visitada->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_Visitada"><?= $Page->IDinstit_Visitada->caption() ?></span></td>
        <td data-name="IDinstit_Visitada"<?= $Page->IDinstit_Visitada->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_Visitada">
<span<?= $Page->IDinstit_Visitada->viewAttributes() ?>>
<?= $Page->IDinstit_Visitada->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
    <tr id="r_IDinstitVisitada_local"<?= $Page->IDinstitVisitada_local->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstitVisitada_local"><?= $Page->IDinstitVisitada_local->caption() ?></span></td>
        <td data-name="IDinstitVisitada_local"<?= $Page->IDinstitVisitada_local->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstitVisitada_local">
<span<?= $Page->IDinstitVisitada_local->viewAttributes() ?>>
<?= $Page->IDinstitVisitada_local->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
    <tr id="r_IDinstit_Ministrante"<?= $Page->IDinstit_Ministrante->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstit_Ministrante"><?= $Page->IDinstit_Ministrante->caption() ?></span></td>
        <td data-name="IDinstit_Ministrante"<?= $Page->IDinstit_Ministrante->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstit_Ministrante">
<span<?= $Page->IDinstit_Ministrante->viewAttributes() ?>>
<?= $Page->IDinstit_Ministrante->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
    <tr id="r_IDinstitMinistrante_local"<?= $Page->IDinstitMinistrante_local->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_pe_v_pessoa_beneficio_IDinstitMinistrante_local"><?= $Page->IDinstitMinistrante_local->caption() ?></span></td>
        <td data-name="IDinstitMinistrante_local"<?= $Page->IDinstitMinistrante_local->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_beneficio_IDinstitMinistrante_local">
<span<?= $Page->IDinstitMinistrante_local->viewAttributes() ?>>
<?= $Page->IDinstitMinistrante_local->getViewValue() ?></span>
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
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    //$(".main-header").remove();
});
</script>
<?php } ?>
