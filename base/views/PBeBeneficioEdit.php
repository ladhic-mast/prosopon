<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeBeneficioEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_be_beneficioedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_beneficioedit = new ew.Form("fp_be_beneficioedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_be_beneficioedit;

    // Add fields
    var fields = currentTable.fields;
    fp_be_beneficioedit.addFields([
        ["idGeral", [fields.idGeral.visible && fields.idGeral.required ? ew.Validators.required(fields.idGeral.caption) : null], fields.idGeral.isInvalid],
        ["ano", [fields.ano.visible && fields.ano.required ? ew.Validators.required(fields.ano.caption) : null, ew.Validators.integer], fields.ano.isInvalid],
        ["seqAno", [fields.seqAno.visible && fields.seqAno.required ? ew.Validators.required(fields.seqAno.caption) : null, ew.Validators.integer], fields.seqAno.isInvalid],
        ["IDnumeroAta", [fields.IDnumeroAta.visible && fields.IDnumeroAta.required ? ew.Validators.required(fields.IDnumeroAta.caption) : null], fields.IDnumeroAta.isInvalid],
        ["pagProcesso", [fields.pagProcesso.visible && fields.pagProcesso.required ? ew.Validators.required(fields.pagProcesso.caption) : null, ew.Validators.integer], fields.pagProcesso.isInvalid],
        ["IDnumeroProcesso", [fields.IDnumeroProcesso.visible && fields.IDnumeroProcesso.required ? ew.Validators.required(fields.IDnumeroProcesso.caption) : null], fields.IDnumeroProcesso.isInvalid],
        ["IDnumeroProcessoPai", [fields.IDnumeroProcessoPai.visible && fields.IDnumeroProcessoPai.required ? ew.Validators.required(fields.IDnumeroProcessoPai.caption) : null], fields.IDnumeroProcessoPai.isInvalid],
        ["IDcomissao", [fields.IDcomissao.visible && fields.IDcomissao.required ? ew.Validators.required(fields.IDcomissao.caption) : null], fields.IDcomissao.isInvalid],
        ["IDsetor", [fields.IDsetor.visible && fields.IDsetor.required ? ew.Validators.required(fields.IDsetor.caption) : null, ew.Validators.integer], fields.IDsetor.isInvalid],
        ["IDnomeBenefPF", [fields.IDnomeBenefPF.visible && fields.IDnomeBenefPF.required ? ew.Validators.required(fields.IDnomeBenefPF.caption) : null, ew.Validators.integer], fields.IDnomeBenefPF.isInvalid],
        ["IDinstit_VinculPF", [fields.IDinstit_VinculPF.visible && fields.IDinstit_VinculPF.required ? ew.Validators.required(fields.IDinstit_VinculPF.caption) : null, ew.Validators.integer], fields.IDinstit_VinculPF.isInvalid],
        ["IDlocaliz_InstitVinculPF", [fields.IDlocaliz_InstitVinculPF.visible && fields.IDlocaliz_InstitVinculPF.required ? ew.Validators.required(fields.IDlocaliz_InstitVinculPF.caption) : null], fields.IDlocaliz_InstitVinculPF.isInvalid],
        ["IDinstit_BenefPJ", [fields.IDinstit_BenefPJ.visible && fields.IDinstit_BenefPJ.required ? ew.Validators.required(fields.IDinstit_BenefPJ.caption) : null], fields.IDinstit_BenefPJ.isInvalid],
        ["IDlocaliz_Instit_BenefPJ", [fields.IDlocaliz_Instit_BenefPJ.visible && fields.IDlocaliz_Instit_BenefPJ.required ? ew.Validators.required(fields.IDlocaliz_Instit_BenefPJ.caption) : null], fields.IDlocaliz_Instit_BenefPJ.isInvalid],
        ["IDnomeSolic", [fields.IDnomeSolic.visible && fields.IDnomeSolic.required ? ew.Validators.required(fields.IDnomeSolic.caption) : null, ew.Validators.integer], fields.IDnomeSolic.isInvalid],
        ["IDinstit_VinculSolic", [fields.IDinstit_VinculSolic.visible && fields.IDinstit_VinculSolic.required ? ew.Validators.required(fields.IDinstit_VinculSolic.caption) : null], fields.IDinstit_VinculSolic.isInvalid],
        ["IDlocaliz_InstitVinculSolic", [fields.IDlocaliz_InstitVinculSolic.visible && fields.IDlocaliz_InstitVinculSolic.required ? ew.Validators.required(fields.IDlocaliz_InstitVinculSolic.caption) : null], fields.IDlocaliz_InstitVinculSolic.isInvalid],
        ["IDbenefDeliberacaoTipo", [fields.IDbenefDeliberacaoTipo.visible && fields.IDbenefDeliberacaoTipo.required ? ew.Validators.required(fields.IDbenefDeliberacaoTipo.caption) : null], fields.IDbenefDeliberacaoTipo.isInvalid],
        ["benefDeliberacaoDescricao", [fields.benefDeliberacaoDescricao.visible && fields.benefDeliberacaoDescricao.required ? ew.Validators.required(fields.benefDeliberacaoDescricao.caption) : null], fields.benefDeliberacaoDescricao.isInvalid],
        ["infoComplementar", [fields.infoComplementar.visible && fields.infoComplementar.required ? ew.Validators.required(fields.infoComplementar.caption) : null], fields.infoComplementar.isInvalid],
        ["provenienciaAta", [fields.provenienciaAta.visible && fields.provenienciaAta.required ? ew.Validators.required(fields.provenienciaAta.caption) : null], fields.provenienciaAta.isInvalid],
        ["IDbenefTipo", [fields.IDbenefTipo.visible && fields.IDbenefTipo.required ? ew.Validators.required(fields.IDbenefTipo.caption) : null], fields.IDbenefTipo.isInvalid],
        ["IDbenefBolsaCategoria", [fields.IDbenefBolsaCategoria.visible && fields.IDbenefBolsaCategoria.required ? ew.Validators.required(fields.IDbenefBolsaCategoria.caption) : null], fields.IDbenefBolsaCategoria.isInvalid],
        ["IDbenefBolsaNivel", [fields.IDbenefBolsaNivel.visible && fields.IDbenefBolsaNivel.required ? ew.Validators.required(fields.IDbenefBolsaNivel.caption) : null], fields.IDbenefBolsaNivel.isInvalid],
        ["IDbenefAuxilioCategoria", [fields.IDbenefAuxilioCategoria.visible && fields.IDbenefAuxilioCategoria.required ? ew.Validators.required(fields.IDbenefAuxilioCategoria.caption) : null], fields.IDbenefAuxilioCategoria.isInvalid],
        ["benefAuxilioNomeEvento", [fields.benefAuxilioNomeEvento.visible && fields.benefAuxilioNomeEvento.required ? ew.Validators.required(fields.benefAuxilioNomeEvento.caption) : null], fields.benefAuxilioNomeEvento.isInvalid],
        ["benefQuantidade", [fields.benefQuantidade.visible && fields.benefQuantidade.required ? ew.Validators.required(fields.benefQuantidade.caption) : null, ew.Validators.integer], fields.benefQuantidade.isInvalid],
        ["benefValorMensal", [fields.benefValorMensal.visible && fields.benefValorMensal.required ? ew.Validators.required(fields.benefValorMensal.caption) : null, ew.Validators.float], fields.benefValorMensal.isInvalid],
        ["benefComplMensal", [fields.benefComplMensal.visible && fields.benefComplMensal.required ? ew.Validators.required(fields.benefComplMensal.caption) : null, ew.Validators.float], fields.benefComplMensal.isInvalid],
        ["benefDuracao", [fields.benefDuracao.visible && fields.benefDuracao.required ? ew.Validators.required(fields.benefDuracao.caption) : null, ew.Validators.integer], fields.benefDuracao.isInvalid],
        ["IDbenefBolsaMoeda", [fields.IDbenefBolsaMoeda.visible && fields.IDbenefBolsaMoeda.required ? ew.Validators.required(fields.IDbenefBolsaMoeda.caption) : null], fields.IDbenefBolsaMoeda.isInvalid],
        ["benefBolsaMontante", [fields.benefBolsaMontante.visible && fields.benefBolsaMontante.required ? ew.Validators.required(fields.benefBolsaMontante.caption) : null, ew.Validators.float], fields.benefBolsaMontante.isInvalid],
        ["IDbenefAuxilioMoeda", [fields.IDbenefAuxilioMoeda.visible && fields.IDbenefAuxilioMoeda.required ? ew.Validators.required(fields.IDbenefAuxilioMoeda.caption) : null], fields.IDbenefAuxilioMoeda.isInvalid],
        ["benefAuxilioMontante", [fields.benefAuxilioMontante.visible && fields.benefAuxilioMontante.required ? ew.Validators.required(fields.benefAuxilioMontante.caption) : null, ew.Validators.float], fields.benefAuxilioMontante.isInvalid],
        ["IDnomeOrient", [fields.IDnomeOrient.visible && fields.IDnomeOrient.required ? ew.Validators.required(fields.IDnomeOrient.caption) : null, ew.Validators.integer], fields.IDnomeOrient.isInvalid],
        ["IDinstit_VinculOrient", [fields.IDinstit_VinculOrient.visible && fields.IDinstit_VinculOrient.required ? ew.Validators.required(fields.IDinstit_VinculOrient.caption) : null], fields.IDinstit_VinculOrient.isInvalid],
        ["IDlocaliz_InstitVinculOrient", [fields.IDlocaliz_InstitVinculOrient.visible && fields.IDlocaliz_InstitVinculOrient.required ? ew.Validators.required(fields.IDlocaliz_InstitVinculOrient.caption) : null], fields.IDlocaliz_InstitVinculOrient.isInvalid],
        ["IDbenefViagemOrigem", [fields.IDbenefViagemOrigem.visible && fields.IDbenefViagemOrigem.required ? ew.Validators.required(fields.IDbenefViagemOrigem.caption) : null], fields.IDbenefViagemOrigem.isInvalid],
        ["IDbenefViagemDestino", [fields.IDbenefViagemDestino.visible && fields.IDbenefViagemDestino.required ? ew.Validators.required(fields.IDbenefViagemDestino.caption) : null], fields.IDbenefViagemDestino.isInvalid],
        ["IDbenefViagemTipoTrecho", [fields.IDbenefViagemTipoTrecho.visible && fields.IDbenefViagemTipoTrecho.required ? ew.Validators.required(fields.IDbenefViagemTipoTrecho.caption) : null], fields.IDbenefViagemTipoTrecho.isInvalid],
        ["IDbenefViagemPassagemMoeda", [fields.IDbenefViagemPassagemMoeda.visible && fields.IDbenefViagemPassagemMoeda.required ? ew.Validators.required(fields.IDbenefViagemPassagemMoeda.caption) : null], fields.IDbenefViagemPassagemMoeda.isInvalid],
        ["benefViagemPassagemValor", [fields.benefViagemPassagemValor.visible && fields.benefViagemPassagemValor.required ? ew.Validators.required(fields.benefViagemPassagemValor.caption) : null, ew.Validators.float], fields.benefViagemPassagemValor.isInvalid],
        ["IDinstit_Visitada", [fields.IDinstit_Visitada.visible && fields.IDinstit_Visitada.required ? ew.Validators.required(fields.IDinstit_Visitada.caption) : null], fields.IDinstit_Visitada.isInvalid],
        ["IDinstitVisitada_local", [fields.IDinstitVisitada_local.visible && fields.IDinstitVisitada_local.required ? ew.Validators.required(fields.IDinstitVisitada_local.caption) : null], fields.IDinstitVisitada_local.isInvalid],
        ["IDinstit_Ministrante", [fields.IDinstit_Ministrante.visible && fields.IDinstit_Ministrante.required ? ew.Validators.required(fields.IDinstit_Ministrante.caption) : null], fields.IDinstit_Ministrante.isInvalid],
        ["IDinstitMinistrante_local", [fields.IDinstitMinistrante_local.visible && fields.IDinstitMinistrante_local.required ? ew.Validators.required(fields.IDinstitMinistrante_local.caption) : null], fields.IDinstitMinistrante_local.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_beneficioedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_beneficioedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_beneficioedit.lists.IDnumeroAta = <?= $Page->IDnumeroAta->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDnumeroProcesso = <?= $Page->IDnumeroProcesso->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDnumeroProcessoPai = <?= $Page->IDnumeroProcessoPai->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDcomissao = <?= $Page->IDcomissao->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDnomeBenefPF = <?= $Page->IDnomeBenefPF->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_VinculPF = <?= $Page->IDinstit_VinculPF->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDlocaliz_InstitVinculPF = <?= $Page->IDlocaliz_InstitVinculPF->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_BenefPJ = <?= $Page->IDinstit_BenefPJ->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDlocaliz_Instit_BenefPJ = <?= $Page->IDlocaliz_Instit_BenefPJ->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDnomeSolic = <?= $Page->IDnomeSolic->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_VinculSolic = <?= $Page->IDinstit_VinculSolic->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDlocaliz_InstitVinculSolic = <?= $Page->IDlocaliz_InstitVinculSolic->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefDeliberacaoTipo = <?= $Page->IDbenefDeliberacaoTipo->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefTipo = <?= $Page->IDbenefTipo->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefBolsaCategoria = <?= $Page->IDbenefBolsaCategoria->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefBolsaNivel = <?= $Page->IDbenefBolsaNivel->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefAuxilioCategoria = <?= $Page->IDbenefAuxilioCategoria->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefBolsaMoeda = <?= $Page->IDbenefBolsaMoeda->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefAuxilioMoeda = <?= $Page->IDbenefAuxilioMoeda->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDnomeOrient = <?= $Page->IDnomeOrient->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_VinculOrient = <?= $Page->IDinstit_VinculOrient->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDlocaliz_InstitVinculOrient = <?= $Page->IDlocaliz_InstitVinculOrient->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefViagemOrigem = <?= $Page->IDbenefViagemOrigem->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefViagemDestino = <?= $Page->IDbenefViagemDestino->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefViagemTipoTrecho = <?= $Page->IDbenefViagemTipoTrecho->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDbenefViagemPassagemMoeda = <?= $Page->IDbenefViagemPassagemMoeda->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_Visitada = <?= $Page->IDinstit_Visitada->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstitVisitada_local = <?= $Page->IDinstitVisitada_local->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstit_Ministrante = <?= $Page->IDinstit_Ministrante->toClientList($Page) ?>;
    fp_be_beneficioedit.lists.IDinstitMinistrante_local = <?= $Page->IDinstitMinistrante_local->toClientList($Page) ?>;
    loadjs.done("fp_be_beneficioedit");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_be_beneficioedit" id="fp_be_beneficioedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" enctype="multipart/form-data">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_beneficio">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->ano->Visible) { // ano ?>
    <div id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_ano" for="x_ano" class="<?= $Page->LeftColumnClass ?>"><?= $Page->ano->caption() ?><?= $Page->ano->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->ano->cellAttributes() ?>>
<span id="el_p_be_beneficio_ano">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_be_beneficio" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30"<?= $Page->ano->editAttributes() ?> aria-describedby="x_ano_help">
<?= $Page->ano->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->ano->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
    <div id="r_IDnomeBenefPF"<?= $Page->IDnomeBenefPF->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnomeBenefPF" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnomeBenefPF->caption() ?><?= $Page->IDnomeBenefPF->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnomeBenefPF">
<?php
$onchange = $Page->IDnomeBenefPF->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDnomeBenefPF->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDnomeBenefPF->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDnomeBenefPF" class="ew-auto-suggest">
    <input type="<?= $Page->IDnomeBenefPF->getInputTextType() ?>" class="form-control" name="sv_x_IDnomeBenefPF" id="sv_x_IDnomeBenefPF" value="<?= RemoveHtml($Page->IDnomeBenefPF->EditValue) ?>" size="30"<?= $Page->IDnomeBenefPF->editAttributes() ?> aria-describedby="x_IDnomeBenefPF_help">
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDnomeBenefPF" data-input="sv_x_IDnomeBenefPF" data-value-separator="<?= $Page->IDnomeBenefPF->displayValueSeparatorAttribute() ?>" name="x_IDnomeBenefPF" id="x_IDnomeBenefPF" value="<?= HtmlEncode($Page->IDnomeBenefPF->CurrentValue) ?>"<?= $onchange ?>></selection-list>
<?= $Page->IDnomeBenefPF->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->IDnomeBenefPF->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    fp_be_beneficioedit.createAutoSuggest(Object.assign({"id":"x_IDnomeBenefPF","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDnomeBenefPF.autoSuggestOptions));
});
</script>
<?= $Page->IDnomeBenefPF->Lookup->getParamTag($Page, "p_x_IDnomeBenefPF") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
    <div id="r_IDinstit_VinculPF"<?= $Page->IDinstit_VinculPF->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_VinculPF" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_VinculPF->caption() ?><?= $Page->IDinstit_VinculPF->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_VinculPF->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_VinculPF">
<?php
$onchange = $Page->IDinstit_VinculPF->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDinstit_VinculPF->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDinstit_VinculPF->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDinstit_VinculPF" class="ew-auto-suggest">
    <input type="<?= $Page->IDinstit_VinculPF->getInputTextType() ?>" class="form-control" name="sv_x_IDinstit_VinculPF" id="sv_x_IDinstit_VinculPF" value="<?= RemoveHtml($Page->IDinstit_VinculPF->EditValue) ?>" size="30"<?= $Page->IDinstit_VinculPF->editAttributes() ?> aria-describedby="x_IDinstit_VinculPF_help">
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDinstit_VinculPF" data-input="sv_x_IDinstit_VinculPF" data-value-separator="<?= $Page->IDinstit_VinculPF->displayValueSeparatorAttribute() ?>" name="x_IDinstit_VinculPF" id="x_IDinstit_VinculPF" value="<?= HtmlEncode($Page->IDinstit_VinculPF->CurrentValue) ?>"<?= $onchange ?>></selection-list>
<?= $Page->IDinstit_VinculPF->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->IDinstit_VinculPF->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    fp_be_beneficioedit.createAutoSuggest(Object.assign({"id":"x_IDinstit_VinculPF","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculPF.autoSuggestOptions));
});
</script>
<?= $Page->IDinstit_VinculPF->Lookup->getParamTag($Page, "p_x_IDinstit_VinculPF") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
    <div id="r_IDcomissao"<?= $Page->IDcomissao->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDcomissao" for="x_IDcomissao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDcomissao->caption() ?><?= $Page->IDcomissao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDcomissao->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDcomissao">
    <select
        id="x_IDcomissao"
        name="x_IDcomissao"
        class="form-select ew-select<?= $Page->IDcomissao->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDcomissao"
        data-table="p_be_beneficio"
        data-field="x_IDcomissao"
        data-value-separator="<?= $Page->IDcomissao->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDcomissao->getPlaceHolder()) ?>"
        <?= $Page->IDcomissao->editAttributes() ?>>
        <?= $Page->IDcomissao->selectOptionListHtml("x_IDcomissao") ?>
    </select>
    <?= $Page->IDcomissao->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDcomissao->getErrorMessage() ?></div>
<?= $Page->IDcomissao->Lookup->getParamTag($Page, "p_x_IDcomissao") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDcomissao", selectId: "fp_be_beneficioedit_x_IDcomissao" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDcomissao.lookupOptions.length) {
        options.data = { id: "x_IDcomissao", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDcomissao", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDcomissao.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
    <div id="r_IDbenefTipo"<?= $Page->IDbenefTipo->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefTipo" for="x_IDbenefTipo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefTipo->caption() ?><?= $Page->IDbenefTipo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefTipo">
<?php $Page->IDbenefTipo->EditAttrs->prepend("onchange", "ew.updateOptions.call(this);"); ?>
    <select
        id="x_IDbenefTipo"
        name="x_IDbenefTipo"
        class="form-select ew-select<?= $Page->IDbenefTipo->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefTipo"
        data-table="p_be_beneficio"
        data-field="x_IDbenefTipo"
        data-value-separator="<?= $Page->IDbenefTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefTipo->getPlaceHolder()) ?>"
        <?= $Page->IDbenefTipo->editAttributes() ?>>
        <?= $Page->IDbenefTipo->selectOptionListHtml("x_IDbenefTipo") ?>
    </select>
    <?= $Page->IDbenefTipo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefTipo->getErrorMessage() ?></div>
<?= $Page->IDbenefTipo->Lookup->getParamTag($Page, "p_x_IDbenefTipo") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefTipo", selectId: "fp_be_beneficioedit_x_IDbenefTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefTipo.lookupOptions.length) {
        options.data = { id: "x_IDbenefTipo", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefTipo", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->infoComplementar->Visible) { // infoComplementar ?>
    <div id="r_infoComplementar"<?= $Page->infoComplementar->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_infoComplementar" for="x_infoComplementar" class="<?= $Page->LeftColumnClass ?>"><?= $Page->infoComplementar->caption() ?><?= $Page->infoComplementar->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->infoComplementar->cellAttributes() ?>>
<span id="el_p_be_beneficio_infoComplementar">
<textarea data-table="p_be_beneficio" data-field="x_infoComplementar" name="x_infoComplementar" id="x_infoComplementar" cols="35" rows="4"<?= $Page->infoComplementar->editAttributes() ?> aria-describedby="x_infoComplementar_help"><?= $Page->infoComplementar->EditValue ?></textarea>
<?= $Page->infoComplementar->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->infoComplementar->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<div id="r_anexoPdf">
    <label class="<?= $Page->LeftColumnClass ?>">Anexos (opcional)</label>
    <div class="<?= $Page->RightColumnClass ?>"><div>
<?= anexoPdfBlocoFormulario($Page->AnexosPdfPendentes, intval($Page->IDnumeroProcesso->CurrentValue), intval($Page->idGeral->CurrentValue), true) ?>
</div></div>
</div>
<div class="row"><div class="col-sm-12"><h5 class="mt-3 mb-2 text-muted">Demais informações (opcionais)</h5></div></div>
<?php if ($Page->idGeral->Visible) { // idGeral ?>
    <div id="r_idGeral"<?= $Page->idGeral->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_idGeral" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idGeral->caption() ?><?= $Page->idGeral->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idGeral->cellAttributes() ?>>
<span id="el_p_be_beneficio_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idGeral->getDisplayValue($Page->idGeral->EditValue))) ?>"></span>
<input type="hidden" data-table="p_be_beneficio" data-field="x_idGeral" data-hidden="1" name="x_idGeral" id="x_idGeral" value="<?= HtmlEncode($Page->idGeral->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
    <div id="r_seqAno"<?= $Page->seqAno->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_seqAno" for="x_seqAno" class="<?= $Page->LeftColumnClass ?>"><?= $Page->seqAno->caption() ?><?= $Page->seqAno->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->seqAno->cellAttributes() ?>>
<span id="el_p_be_beneficio_seqAno">
<input type="<?= $Page->seqAno->getInputTextType() ?>" name="x_seqAno" id="x_seqAno" data-table="p_be_beneficio" data-field="x_seqAno" value="<?= $Page->seqAno->EditValue ?>" size="30"<?= $Page->seqAno->editAttributes() ?> aria-describedby="x_seqAno_help">
<?= $Page->seqAno->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->seqAno->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
    <div id="r_IDnumeroAta"<?= $Page->IDnumeroAta->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnumeroAta" for="x_IDnumeroAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnumeroAta->caption() ?><?= $Page->IDnumeroAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnumeroAta">
    <select
        id="x_IDnumeroAta"
        name="x_IDnumeroAta"
        class="form-select ew-select<?= $Page->IDnumeroAta->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDnumeroAta"
        data-table="p_be_beneficio"
        data-field="x_IDnumeroAta"
        data-value-separator="<?= $Page->IDnumeroAta->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnumeroAta->getPlaceHolder()) ?>"
        <?= $Page->IDnumeroAta->editAttributes() ?>>
        <?= $Page->IDnumeroAta->selectOptionListHtml("x_IDnumeroAta") ?>
    </select>
    <?= $Page->IDnumeroAta->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDnumeroAta->getErrorMessage() ?></div>
<?= $Page->IDnumeroAta->Lookup->getParamTag($Page, "p_x_IDnumeroAta") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDnumeroAta", selectId: "fp_be_beneficioedit_x_IDnumeroAta" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDnumeroAta.lookupOptions.length) {
        options.data = { id: "x_IDnumeroAta", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDnumeroAta", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = 0;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroAta.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
    <div id="r_pagProcesso"<?= $Page->pagProcesso->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_pagProcesso" for="x_pagProcesso" class="<?= $Page->LeftColumnClass ?>"><?= $Page->pagProcesso->caption() ?><?= $Page->pagProcesso->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->pagProcesso->cellAttributes() ?>>
<span id="el_p_be_beneficio_pagProcesso">
<input type="<?= $Page->pagProcesso->getInputTextType() ?>" name="x_pagProcesso" id="x_pagProcesso" data-table="p_be_beneficio" data-field="x_pagProcesso" value="<?= $Page->pagProcesso->EditValue ?>" size="30"<?= $Page->pagProcesso->editAttributes() ?> aria-describedby="x_pagProcesso_help">
<?= $Page->pagProcesso->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->pagProcesso->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->provenienciaAta->Visible) { // provenienciaAta ?>
    <div id="r_provenienciaAta"<?= $Page->provenienciaAta->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_provenienciaAta" for="x_provenienciaAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->provenienciaAta->caption() ?><?= $Page->provenienciaAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->provenienciaAta->cellAttributes() ?>>
<span id="el_p_be_beneficio_provenienciaAta">
<input type="<?= $Page->provenienciaAta->getInputTextType() ?>" name="x_provenienciaAta" id="x_provenienciaAta" data-table="p_be_beneficio" data-field="x_provenienciaAta" value="<?= $Page->provenienciaAta->EditValue ?>" size="30" maxlength="255" placeholder="<?= HtmlEncode($Page->provenienciaAta->getPlaceHolder()) ?>"<?= $Page->provenienciaAta->editAttributes() ?> aria-describedby="x_provenienciaAta_help">
<?= $Page->provenienciaAta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->provenienciaAta->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
    <div id="r_IDnumeroProcesso"<?= $Page->IDnumeroProcesso->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnumeroProcesso" for="x_IDnumeroProcesso" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnumeroProcesso->caption() ?><?= $Page->IDnumeroProcesso->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnumeroProcesso">
    <select
        id="x_IDnumeroProcesso"
        name="x_IDnumeroProcesso"
        class="form-select ew-select<?= $Page->IDnumeroProcesso->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDnumeroProcesso"
        data-table="p_be_beneficio"
        data-field="x_IDnumeroProcesso"
        data-value-separator="<?= $Page->IDnumeroProcesso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnumeroProcesso->getPlaceHolder()) ?>"
        <?= $Page->IDnumeroProcesso->editAttributes() ?>>
        <?= $Page->IDnumeroProcesso->selectOptionListHtml("x_IDnumeroProcesso") ?>
    </select>
    <?= $Page->IDnumeroProcesso->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDnumeroProcesso->getErrorMessage() ?></div>
<?= $Page->IDnumeroProcesso->Lookup->getParamTag($Page, "p_x_IDnumeroProcesso") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDnumeroProcesso", selectId: "fp_be_beneficioedit_x_IDnumeroProcesso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDnumeroProcesso.lookupOptions.length) {
        options.data = { id: "x_IDnumeroProcesso", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDnumeroProcesso", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = 0;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroProcesso.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
    <div id="r_IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnumeroProcessoPai" for="x_IDnumeroProcessoPai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnumeroProcessoPai->caption() ?><?= $Page->IDnumeroProcessoPai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnumeroProcessoPai">
    <select
        id="x_IDnumeroProcessoPai"
        name="x_IDnumeroProcessoPai"
        class="form-select ew-select<?= $Page->IDnumeroProcessoPai->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDnumeroProcessoPai"
        data-table="p_be_beneficio"
        data-field="x_IDnumeroProcessoPai"
        data-value-separator="<?= $Page->IDnumeroProcessoPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnumeroProcessoPai->getPlaceHolder()) ?>"
        <?= $Page->IDnumeroProcessoPai->editAttributes() ?>>
        <?= $Page->IDnumeroProcessoPai->selectOptionListHtml("x_IDnumeroProcessoPai") ?>
    </select>
    <?= $Page->IDnumeroProcessoPai->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDnumeroProcessoPai->getErrorMessage() ?></div>
<?= $Page->IDnumeroProcessoPai->Lookup->getParamTag($Page, "p_x_IDnumeroProcessoPai") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDnumeroProcessoPai", selectId: "fp_be_beneficioedit_x_IDnumeroProcessoPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDnumeroProcessoPai.lookupOptions.length) {
        options.data = { id: "x_IDnumeroProcessoPai", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDnumeroProcessoPai", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = 0;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroProcessoPai.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDsetor->Visible) { // IDsetor ?>
    <div id="r_IDsetor"<?= $Page->IDsetor->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDsetor" for="x_IDsetor" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDsetor->caption() ?><?= $Page->IDsetor->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDsetor->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDsetor">
<input type="<?= $Page->IDsetor->getInputTextType() ?>" name="x_IDsetor" id="x_IDsetor" data-table="p_be_beneficio" data-field="x_IDsetor" value="<?= $Page->IDsetor->EditValue ?>" size="30"<?= $Page->IDsetor->editAttributes() ?> aria-describedby="x_IDsetor_help">
<?= $Page->IDsetor->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->IDsetor->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
    <div id="r_IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDlocaliz_InstitVinculPF" for="x_IDlocaliz_InstitVinculPF" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?><?= $Page->IDlocaliz_InstitVinculPF->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDlocaliz_InstitVinculPF">
    <select
        id="x_IDlocaliz_InstitVinculPF"
        name="x_IDlocaliz_InstitVinculPF"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculPF->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDlocaliz_InstitVinculPF"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculPF"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculPF->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculPF->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculPF->selectOptionListHtml("x_IDlocaliz_InstitVinculPF") ?>
    </select>
    <?= $Page->IDlocaliz_InstitVinculPF->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculPF->getErrorMessage() ?></div>
<?= $Page->IDlocaliz_InstitVinculPF->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculPF") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDlocaliz_InstitVinculPF", selectId: "fp_be_beneficioedit_x_IDlocaliz_InstitVinculPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDlocaliz_InstitVinculPF.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculPF", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculPF", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
    <div id="r_IDinstit_BenefPJ"<?= $Page->IDinstit_BenefPJ->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_BenefPJ" for="x_IDinstit_BenefPJ" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_BenefPJ->caption() ?><?= $Page->IDinstit_BenefPJ->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_BenefPJ->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_BenefPJ">
    <select
        id="x_IDinstit_BenefPJ"
        name="x_IDinstit_BenefPJ"
        class="form-select ew-select<?= $Page->IDinstit_BenefPJ->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstit_BenefPJ"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_BenefPJ"
        data-value-separator="<?= $Page->IDinstit_BenefPJ->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_BenefPJ->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_BenefPJ->editAttributes() ?>>
        <?= $Page->IDinstit_BenefPJ->selectOptionListHtml("x_IDinstit_BenefPJ") ?>
    </select>
    <?= $Page->IDinstit_BenefPJ->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstit_BenefPJ->getErrorMessage() ?></div>
<?= $Page->IDinstit_BenefPJ->Lookup->getParamTag($Page, "p_x_IDinstit_BenefPJ") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstit_BenefPJ", selectId: "fp_be_beneficioedit_x_IDinstit_BenefPJ" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstit_BenefPJ.lookupOptions.length) {
        options.data = { id: "x_IDinstit_BenefPJ", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstit_BenefPJ", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_BenefPJ.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
    <div id="r_IDlocaliz_Instit_BenefPJ"<?= $Page->IDlocaliz_Instit_BenefPJ->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDlocaliz_Instit_BenefPJ" for="x_IDlocaliz_Instit_BenefPJ" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDlocaliz_Instit_BenefPJ->caption() ?><?= $Page->IDlocaliz_Instit_BenefPJ->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDlocaliz_Instit_BenefPJ->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDlocaliz_Instit_BenefPJ">
    <select
        id="x_IDlocaliz_Instit_BenefPJ"
        name="x_IDlocaliz_Instit_BenefPJ"
        class="form-select ew-select<?= $Page->IDlocaliz_Instit_BenefPJ->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDlocaliz_Instit_BenefPJ"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_Instit_BenefPJ"
        data-value-separator="<?= $Page->IDlocaliz_Instit_BenefPJ->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_Instit_BenefPJ->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_Instit_BenefPJ->editAttributes() ?>>
        <?= $Page->IDlocaliz_Instit_BenefPJ->selectOptionListHtml("x_IDlocaliz_Instit_BenefPJ") ?>
    </select>
    <?= $Page->IDlocaliz_Instit_BenefPJ->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_Instit_BenefPJ->getErrorMessage() ?></div>
<?= $Page->IDlocaliz_Instit_BenefPJ->Lookup->getParamTag($Page, "p_x_IDlocaliz_Instit_BenefPJ") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDlocaliz_Instit_BenefPJ", selectId: "fp_be_beneficioedit_x_IDlocaliz_Instit_BenefPJ" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDlocaliz_Instit_BenefPJ.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_Instit_BenefPJ", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDlocaliz_Instit_BenefPJ", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_Instit_BenefPJ.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
    <div id="r_IDnomeSolic"<?= $Page->IDnomeSolic->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnomeSolic" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnomeSolic->caption() ?><?= $Page->IDnomeSolic->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnomeSolic->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnomeSolic">
<?php
$onchange = $Page->IDnomeSolic->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDnomeSolic->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDnomeSolic->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDnomeSolic" class="ew-auto-suggest">
    <input type="<?= $Page->IDnomeSolic->getInputTextType() ?>" class="form-control" name="sv_x_IDnomeSolic" id="sv_x_IDnomeSolic" value="<?= RemoveHtml($Page->IDnomeSolic->EditValue) ?>" size="30"<?= $Page->IDnomeSolic->editAttributes() ?> aria-describedby="x_IDnomeSolic_help">
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDnomeSolic" data-input="sv_x_IDnomeSolic" data-value-separator="<?= $Page->IDnomeSolic->displayValueSeparatorAttribute() ?>" name="x_IDnomeSolic" id="x_IDnomeSolic" value="<?= HtmlEncode($Page->IDnomeSolic->CurrentValue) ?>"<?= $onchange ?>></selection-list>
<?= $Page->IDnomeSolic->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->IDnomeSolic->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    fp_be_beneficioedit.createAutoSuggest(Object.assign({"id":"x_IDnomeSolic","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDnomeSolic.autoSuggestOptions));
});
</script>
<?= $Page->IDnomeSolic->Lookup->getParamTag($Page, "p_x_IDnomeSolic") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
    <div id="r_IDinstit_VinculSolic"<?= $Page->IDinstit_VinculSolic->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_VinculSolic" for="x_IDinstit_VinculSolic" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_VinculSolic->caption() ?><?= $Page->IDinstit_VinculSolic->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_VinculSolic->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_VinculSolic">
    <select
        id="x_IDinstit_VinculSolic"
        name="x_IDinstit_VinculSolic"
        class="form-select ew-select<?= $Page->IDinstit_VinculSolic->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstit_VinculSolic"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_VinculSolic"
        data-value-separator="<?= $Page->IDinstit_VinculSolic->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_VinculSolic->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_VinculSolic->editAttributes() ?>>
        <?= $Page->IDinstit_VinculSolic->selectOptionListHtml("x_IDinstit_VinculSolic") ?>
    </select>
    <?= $Page->IDinstit_VinculSolic->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstit_VinculSolic->getErrorMessage() ?></div>
<?= $Page->IDinstit_VinculSolic->Lookup->getParamTag($Page, "p_x_IDinstit_VinculSolic") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstit_VinculSolic", selectId: "fp_be_beneficioedit_x_IDinstit_VinculSolic" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstit_VinculSolic.lookupOptions.length) {
        options.data = { id: "x_IDinstit_VinculSolic", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstit_VinculSolic", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculSolic.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
    <div id="r_IDlocaliz_InstitVinculSolic"<?= $Page->IDlocaliz_InstitVinculSolic->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDlocaliz_InstitVinculSolic" for="x_IDlocaliz_InstitVinculSolic" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDlocaliz_InstitVinculSolic->caption() ?><?= $Page->IDlocaliz_InstitVinculSolic->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDlocaliz_InstitVinculSolic->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDlocaliz_InstitVinculSolic">
    <select
        id="x_IDlocaliz_InstitVinculSolic"
        name="x_IDlocaliz_InstitVinculSolic"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculSolic->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDlocaliz_InstitVinculSolic"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculSolic"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculSolic->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculSolic->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculSolic->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculSolic->selectOptionListHtml("x_IDlocaliz_InstitVinculSolic") ?>
    </select>
    <?= $Page->IDlocaliz_InstitVinculSolic->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculSolic->getErrorMessage() ?></div>
<?= $Page->IDlocaliz_InstitVinculSolic->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculSolic") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDlocaliz_InstitVinculSolic", selectId: "fp_be_beneficioedit_x_IDlocaliz_InstitVinculSolic" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDlocaliz_InstitVinculSolic.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculSolic", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculSolic", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculSolic.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
    <div id="r_IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefDeliberacaoTipo" for="x_IDbenefDeliberacaoTipo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefDeliberacaoTipo->caption() ?><?= $Page->IDbenefDeliberacaoTipo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefDeliberacaoTipo">
    <select
        id="x_IDbenefDeliberacaoTipo"
        name="x_IDbenefDeliberacaoTipo"
        class="form-select ew-select<?= $Page->IDbenefDeliberacaoTipo->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefDeliberacaoTipo"
        data-table="p_be_beneficio"
        data-field="x_IDbenefDeliberacaoTipo"
        data-value-separator="<?= $Page->IDbenefDeliberacaoTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefDeliberacaoTipo->getPlaceHolder()) ?>"
        <?= $Page->IDbenefDeliberacaoTipo->editAttributes() ?>>
        <?= $Page->IDbenefDeliberacaoTipo->selectOptionListHtml("x_IDbenefDeliberacaoTipo") ?>
    </select>
    <?= $Page->IDbenefDeliberacaoTipo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefDeliberacaoTipo->getErrorMessage() ?></div>
<?= $Page->IDbenefDeliberacaoTipo->Lookup->getParamTag($Page, "p_x_IDbenefDeliberacaoTipo") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefDeliberacaoTipo", selectId: "fp_be_beneficioedit_x_IDbenefDeliberacaoTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefDeliberacaoTipo.lookupOptions.length) {
        options.data = { id: "x_IDbenefDeliberacaoTipo", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefDeliberacaoTipo", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefDeliberacaoTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
    <div id="r_benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefDeliberacaoDescricao" for="x_benefDeliberacaoDescricao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefDeliberacaoDescricao->caption() ?><?= $Page->benefDeliberacaoDescricao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefDeliberacaoDescricao">
<textarea data-table="p_be_beneficio" data-field="x_benefDeliberacaoDescricao" name="x_benefDeliberacaoDescricao" id="x_benefDeliberacaoDescricao" cols="35" rows="4"<?= $Page->benefDeliberacaoDescricao->editAttributes() ?> aria-describedby="x_benefDeliberacaoDescricao_help"><?= $Page->benefDeliberacaoDescricao->EditValue ?></textarea>
<?= $Page->benefDeliberacaoDescricao->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefDeliberacaoDescricao->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
    <div id="r_IDbenefBolsaCategoria"<?= $Page->IDbenefBolsaCategoria->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefBolsaCategoria" for="x_IDbenefBolsaCategoria" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefBolsaCategoria->caption() ?><?= $Page->IDbenefBolsaCategoria->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefBolsaCategoria->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefBolsaCategoria">
<?php $Page->IDbenefBolsaCategoria->EditAttrs->prepend("onchange", "ew.updateOptions.call(this);"); ?>
    <select
        id="x_IDbenefBolsaCategoria"
        name="x_IDbenefBolsaCategoria"
        class="form-select ew-select<?= $Page->IDbenefBolsaCategoria->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefBolsaCategoria"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaCategoria"
        data-value-separator="<?= $Page->IDbenefBolsaCategoria->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaCategoria->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaCategoria->editAttributes() ?>>
        <?= $Page->IDbenefBolsaCategoria->selectOptionListHtml("x_IDbenefBolsaCategoria") ?>
    </select>
    <?= $Page->IDbenefBolsaCategoria->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaCategoria->getErrorMessage() ?></div>
<?= $Page->IDbenefBolsaCategoria->Lookup->getParamTag($Page, "p_x_IDbenefBolsaCategoria") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefBolsaCategoria", selectId: "fp_be_beneficioedit_x_IDbenefBolsaCategoria" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefBolsaCategoria.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaCategoria", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaCategoria", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaCategoria.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
    <div id="r_IDbenefBolsaNivel"<?= $Page->IDbenefBolsaNivel->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefBolsaNivel" for="x_IDbenefBolsaNivel" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefBolsaNivel->caption() ?><?= $Page->IDbenefBolsaNivel->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefBolsaNivel->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefBolsaNivel">
    <select
        id="x_IDbenefBolsaNivel"
        name="x_IDbenefBolsaNivel"
        class="form-select ew-select<?= $Page->IDbenefBolsaNivel->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefBolsaNivel"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaNivel"
        data-value-separator="<?= $Page->IDbenefBolsaNivel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaNivel->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaNivel->editAttributes() ?>>
        <?= $Page->IDbenefBolsaNivel->selectOptionListHtml("x_IDbenefBolsaNivel") ?>
    </select>
    <?= $Page->IDbenefBolsaNivel->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaNivel->getErrorMessage() ?></div>
<?= $Page->IDbenefBolsaNivel->Lookup->getParamTag($Page, "p_x_IDbenefBolsaNivel") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefBolsaNivel", selectId: "fp_be_beneficioedit_x_IDbenefBolsaNivel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefBolsaNivel.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaNivel", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaNivel", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaNivel.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
    <div id="r_IDbenefAuxilioCategoria"<?= $Page->IDbenefAuxilioCategoria->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefAuxilioCategoria" for="x_IDbenefAuxilioCategoria" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefAuxilioCategoria->caption() ?><?= $Page->IDbenefAuxilioCategoria->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefAuxilioCategoria->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefAuxilioCategoria">
    <select
        id="x_IDbenefAuxilioCategoria"
        name="x_IDbenefAuxilioCategoria"
        class="form-select ew-select<?= $Page->IDbenefAuxilioCategoria->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefAuxilioCategoria"
        data-table="p_be_beneficio"
        data-field="x_IDbenefAuxilioCategoria"
        data-value-separator="<?= $Page->IDbenefAuxilioCategoria->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefAuxilioCategoria->getPlaceHolder()) ?>"
        <?= $Page->IDbenefAuxilioCategoria->editAttributes() ?>>
        <?= $Page->IDbenefAuxilioCategoria->selectOptionListHtml("x_IDbenefAuxilioCategoria") ?>
    </select>
    <?= $Page->IDbenefAuxilioCategoria->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefAuxilioCategoria->getErrorMessage() ?></div>
<?= $Page->IDbenefAuxilioCategoria->Lookup->getParamTag($Page, "p_x_IDbenefAuxilioCategoria") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefAuxilioCategoria", selectId: "fp_be_beneficioedit_x_IDbenefAuxilioCategoria" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefAuxilioCategoria.lookupOptions.length) {
        options.data = { id: "x_IDbenefAuxilioCategoria", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefAuxilioCategoria", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefAuxilioCategoria.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
    <div id="r_benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefAuxilioNomeEvento" for="x_benefAuxilioNomeEvento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefAuxilioNomeEvento->caption() ?><?= $Page->benefAuxilioNomeEvento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefAuxilioNomeEvento">
<input type="<?= $Page->benefAuxilioNomeEvento->getInputTextType() ?>" name="x_benefAuxilioNomeEvento" id="x_benefAuxilioNomeEvento" data-table="p_be_beneficio" data-field="x_benefAuxilioNomeEvento" value="<?= $Page->benefAuxilioNomeEvento->EditValue ?>" size="30" maxlength="200"<?= $Page->benefAuxilioNomeEvento->editAttributes() ?> aria-describedby="x_benefAuxilioNomeEvento_help">
<?= $Page->benefAuxilioNomeEvento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefAuxilioNomeEvento->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
    <div id="r_benefQuantidade"<?= $Page->benefQuantidade->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefQuantidade" for="x_benefQuantidade" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefQuantidade->caption() ?><?= $Page->benefQuantidade->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefQuantidade">
<input type="<?= $Page->benefQuantidade->getInputTextType() ?>" name="x_benefQuantidade" id="x_benefQuantidade" data-table="p_be_beneficio" data-field="x_benefQuantidade" value="<?= $Page->benefQuantidade->EditValue ?>" size="30"<?= $Page->benefQuantidade->editAttributes() ?> aria-describedby="x_benefQuantidade_help">
<?= $Page->benefQuantidade->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefQuantidade->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
    <div id="r_benefValorMensal"<?= $Page->benefValorMensal->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefValorMensal" for="x_benefValorMensal" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefValorMensal->caption() ?><?= $Page->benefValorMensal->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefValorMensal">
<input type="<?= $Page->benefValorMensal->getInputTextType() ?>" name="x_benefValorMensal" id="x_benefValorMensal" data-table="p_be_beneficio" data-field="x_benefValorMensal" value="<?= $Page->benefValorMensal->EditValue ?>" size="30"<?= $Page->benefValorMensal->editAttributes() ?> aria-describedby="x_benefValorMensal_help">
<?= $Page->benefValorMensal->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefValorMensal->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
    <div id="r_benefComplMensal"<?= $Page->benefComplMensal->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefComplMensal" for="x_benefComplMensal" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefComplMensal->caption() ?><?= $Page->benefComplMensal->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefComplMensal->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefComplMensal">
<input type="<?= $Page->benefComplMensal->getInputTextType() ?>" name="x_benefComplMensal" id="x_benefComplMensal" data-table="p_be_beneficio" data-field="x_benefComplMensal" value="<?= $Page->benefComplMensal->EditValue ?>" size="30"<?= $Page->benefComplMensal->editAttributes() ?> aria-describedby="x_benefComplMensal_help">
<?= $Page->benefComplMensal->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefComplMensal->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
    <div id="r_benefDuracao"<?= $Page->benefDuracao->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefDuracao" for="x_benefDuracao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefDuracao->caption() ?><?= $Page->benefDuracao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefDuracao">
<input type="<?= $Page->benefDuracao->getInputTextType() ?>" name="x_benefDuracao" id="x_benefDuracao" data-table="p_be_beneficio" data-field="x_benefDuracao" value="<?= $Page->benefDuracao->EditValue ?>" size="30"<?= $Page->benefDuracao->editAttributes() ?> aria-describedby="x_benefDuracao_help">
<?= $Page->benefDuracao->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefDuracao->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
    <div id="r_IDbenefBolsaMoeda"<?= $Page->IDbenefBolsaMoeda->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefBolsaMoeda" for="x_IDbenefBolsaMoeda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefBolsaMoeda->caption() ?><?= $Page->IDbenefBolsaMoeda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefBolsaMoeda->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefBolsaMoeda">
    <select
        id="x_IDbenefBolsaMoeda"
        name="x_IDbenefBolsaMoeda"
        class="form-select ew-select<?= $Page->IDbenefBolsaMoeda->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefBolsaMoeda"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaMoeda"
        data-value-separator="<?= $Page->IDbenefBolsaMoeda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaMoeda->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaMoeda->editAttributes() ?>>
        <?= $Page->IDbenefBolsaMoeda->selectOptionListHtml("x_IDbenefBolsaMoeda") ?>
    </select>
    <?= $Page->IDbenefBolsaMoeda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaMoeda->getErrorMessage() ?></div>
<?= $Page->IDbenefBolsaMoeda->Lookup->getParamTag($Page, "p_x_IDbenefBolsaMoeda") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefBolsaMoeda", selectId: "fp_be_beneficioedit_x_IDbenefBolsaMoeda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefBolsaMoeda.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaMoeda", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaMoeda", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaMoeda.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
    <div id="r_benefBolsaMontante"<?= $Page->benefBolsaMontante->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefBolsaMontante" for="x_benefBolsaMontante" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefBolsaMontante->caption() ?><?= $Page->benefBolsaMontante->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefBolsaMontante">
<input type="<?= $Page->benefBolsaMontante->getInputTextType() ?>" name="x_benefBolsaMontante" id="x_benefBolsaMontante" data-table="p_be_beneficio" data-field="x_benefBolsaMontante" value="<?= $Page->benefBolsaMontante->EditValue ?>" size="30"<?= $Page->benefBolsaMontante->editAttributes() ?> aria-describedby="x_benefBolsaMontante_help">
<?= $Page->benefBolsaMontante->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefBolsaMontante->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
    <div id="r_IDbenefAuxilioMoeda"<?= $Page->IDbenefAuxilioMoeda->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefAuxilioMoeda" for="x_IDbenefAuxilioMoeda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefAuxilioMoeda->caption() ?><?= $Page->IDbenefAuxilioMoeda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefAuxilioMoeda->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefAuxilioMoeda">
    <select
        id="x_IDbenefAuxilioMoeda"
        name="x_IDbenefAuxilioMoeda"
        class="form-select ew-select<?= $Page->IDbenefAuxilioMoeda->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefAuxilioMoeda"
        data-table="p_be_beneficio"
        data-field="x_IDbenefAuxilioMoeda"
        data-value-separator="<?= $Page->IDbenefAuxilioMoeda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefAuxilioMoeda->getPlaceHolder()) ?>"
        <?= $Page->IDbenefAuxilioMoeda->editAttributes() ?>>
        <?= $Page->IDbenefAuxilioMoeda->selectOptionListHtml("x_IDbenefAuxilioMoeda") ?>
    </select>
    <?= $Page->IDbenefAuxilioMoeda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefAuxilioMoeda->getErrorMessage() ?></div>
<?= $Page->IDbenefAuxilioMoeda->Lookup->getParamTag($Page, "p_x_IDbenefAuxilioMoeda") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefAuxilioMoeda", selectId: "fp_be_beneficioedit_x_IDbenefAuxilioMoeda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefAuxilioMoeda.lookupOptions.length) {
        options.data = { id: "x_IDbenefAuxilioMoeda", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefAuxilioMoeda", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefAuxilioMoeda.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
    <div id="r_benefAuxilioMontante"<?= $Page->benefAuxilioMontante->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefAuxilioMontante" for="x_benefAuxilioMontante" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefAuxilioMontante->caption() ?><?= $Page->benefAuxilioMontante->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefAuxilioMontante">
<input type="<?= $Page->benefAuxilioMontante->getInputTextType() ?>" name="x_benefAuxilioMontante" id="x_benefAuxilioMontante" data-table="p_be_beneficio" data-field="x_benefAuxilioMontante" value="<?= $Page->benefAuxilioMontante->EditValue ?>" size="30"<?= $Page->benefAuxilioMontante->editAttributes() ?> aria-describedby="x_benefAuxilioMontante_help">
<?= $Page->benefAuxilioMontante->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefAuxilioMontante->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
    <div id="r_IDnomeOrient"<?= $Page->IDnomeOrient->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDnomeOrient" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnomeOrient->caption() ?><?= $Page->IDnomeOrient->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnomeOrient->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDnomeOrient">
    <select
        id="x_IDnomeOrient"
        name="x_IDnomeOrient"
        class="form-control ew-select<?= $Page->IDnomeOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDnomeOrient"
        data-table="p_be_beneficio"
        data-field="x_IDnomeOrient"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->IDnomeOrient->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->IDnomeOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnomeOrient->getPlaceHolder()) ?>"
        <?= $Page->IDnomeOrient->editAttributes() ?>>
        <?= $Page->IDnomeOrient->selectOptionListHtml("x_IDnomeOrient") ?>
    </select>
    <?= $Page->IDnomeOrient->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDnomeOrient->getErrorMessage() ?></div>
<?= $Page->IDnomeOrient->Lookup->getParamTag($Page, "p_x_IDnomeOrient") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDnomeOrient", selectId: "fp_be_beneficioedit_x_IDnomeOrient" };
    if (fp_be_beneficioedit.lists.IDnomeOrient.lookupOptions.length) {
        options.data = { id: "x_IDnomeOrient", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDnomeOrient", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnomeOrient.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
    <div id="r_IDinstit_VinculOrient"<?= $Page->IDinstit_VinculOrient->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_VinculOrient" for="x_IDinstit_VinculOrient" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_VinculOrient->caption() ?><?= $Page->IDinstit_VinculOrient->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_VinculOrient->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_VinculOrient">
    <select
        id="x_IDinstit_VinculOrient"
        name="x_IDinstit_VinculOrient"
        class="form-select ew-select<?= $Page->IDinstit_VinculOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstit_VinculOrient"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_VinculOrient"
        data-value-separator="<?= $Page->IDinstit_VinculOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_VinculOrient->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_VinculOrient->editAttributes() ?>>
        <?= $Page->IDinstit_VinculOrient->selectOptionListHtml("x_IDinstit_VinculOrient") ?>
    </select>
    <?= $Page->IDinstit_VinculOrient->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstit_VinculOrient->getErrorMessage() ?></div>
<?= $Page->IDinstit_VinculOrient->Lookup->getParamTag($Page, "p_x_IDinstit_VinculOrient") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstit_VinculOrient", selectId: "fp_be_beneficioedit_x_IDinstit_VinculOrient" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstit_VinculOrient.lookupOptions.length) {
        options.data = { id: "x_IDinstit_VinculOrient", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstit_VinculOrient", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculOrient.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
    <div id="r_IDlocaliz_InstitVinculOrient"<?= $Page->IDlocaliz_InstitVinculOrient->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDlocaliz_InstitVinculOrient" for="x_IDlocaliz_InstitVinculOrient" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDlocaliz_InstitVinculOrient->caption() ?><?= $Page->IDlocaliz_InstitVinculOrient->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDlocaliz_InstitVinculOrient->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDlocaliz_InstitVinculOrient">
    <select
        id="x_IDlocaliz_InstitVinculOrient"
        name="x_IDlocaliz_InstitVinculOrient"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDlocaliz_InstitVinculOrient"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculOrient"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculOrient->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculOrient->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculOrient->selectOptionListHtml("x_IDlocaliz_InstitVinculOrient") ?>
    </select>
    <?= $Page->IDlocaliz_InstitVinculOrient->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculOrient->getErrorMessage() ?></div>
<?= $Page->IDlocaliz_InstitVinculOrient->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculOrient") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDlocaliz_InstitVinculOrient", selectId: "fp_be_beneficioedit_x_IDlocaliz_InstitVinculOrient" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDlocaliz_InstitVinculOrient.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculOrient", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculOrient", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculOrient.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
    <div id="r_IDbenefViagemOrigem"<?= $Page->IDbenefViagemOrigem->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefViagemOrigem" for="x_IDbenefViagemOrigem" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefViagemOrigem->caption() ?><?= $Page->IDbenefViagemOrigem->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefViagemOrigem->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefViagemOrigem">
    <select
        id="x_IDbenefViagemOrigem"
        name="x_IDbenefViagemOrigem"
        class="form-select ew-select<?= $Page->IDbenefViagemOrigem->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefViagemOrigem"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemOrigem"
        data-value-separator="<?= $Page->IDbenefViagemOrigem->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemOrigem->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemOrigem->editAttributes() ?>>
        <?= $Page->IDbenefViagemOrigem->selectOptionListHtml("x_IDbenefViagemOrigem") ?>
    </select>
    <?= $Page->IDbenefViagemOrigem->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemOrigem->getErrorMessage() ?></div>
<?= $Page->IDbenefViagemOrigem->Lookup->getParamTag($Page, "p_x_IDbenefViagemOrigem") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefViagemOrigem", selectId: "fp_be_beneficioedit_x_IDbenefViagemOrigem" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefViagemOrigem.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemOrigem", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefViagemOrigem", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemOrigem.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
    <div id="r_IDbenefViagemDestino"<?= $Page->IDbenefViagemDestino->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefViagemDestino" for="x_IDbenefViagemDestino" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefViagemDestino->caption() ?><?= $Page->IDbenefViagemDestino->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefViagemDestino->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefViagemDestino">
    <select
        id="x_IDbenefViagemDestino"
        name="x_IDbenefViagemDestino"
        class="form-select ew-select<?= $Page->IDbenefViagemDestino->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefViagemDestino"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemDestino"
        data-value-separator="<?= $Page->IDbenefViagemDestino->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemDestino->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemDestino->editAttributes() ?>>
        <?= $Page->IDbenefViagemDestino->selectOptionListHtml("x_IDbenefViagemDestino") ?>
    </select>
    <?= $Page->IDbenefViagemDestino->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemDestino->getErrorMessage() ?></div>
<?= $Page->IDbenefViagemDestino->Lookup->getParamTag($Page, "p_x_IDbenefViagemDestino") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefViagemDestino", selectId: "fp_be_beneficioedit_x_IDbenefViagemDestino" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefViagemDestino.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemDestino", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefViagemDestino", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemDestino.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
    <div id="r_IDbenefViagemTipoTrecho"<?= $Page->IDbenefViagemTipoTrecho->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefViagemTipoTrecho" for="x_IDbenefViagemTipoTrecho" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefViagemTipoTrecho->caption() ?><?= $Page->IDbenefViagemTipoTrecho->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefViagemTipoTrecho->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefViagemTipoTrecho">
    <select
        id="x_IDbenefViagemTipoTrecho"
        name="x_IDbenefViagemTipoTrecho"
        class="form-select ew-select<?= $Page->IDbenefViagemTipoTrecho->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefViagemTipoTrecho"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemTipoTrecho"
        data-value-separator="<?= $Page->IDbenefViagemTipoTrecho->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemTipoTrecho->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemTipoTrecho->editAttributes() ?>>
        <?= $Page->IDbenefViagemTipoTrecho->selectOptionListHtml("x_IDbenefViagemTipoTrecho") ?>
    </select>
    <?= $Page->IDbenefViagemTipoTrecho->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemTipoTrecho->getErrorMessage() ?></div>
<?= $Page->IDbenefViagemTipoTrecho->Lookup->getParamTag($Page, "p_x_IDbenefViagemTipoTrecho") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefViagemTipoTrecho", selectId: "fp_be_beneficioedit_x_IDbenefViagemTipoTrecho" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefViagemTipoTrecho.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemTipoTrecho", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefViagemTipoTrecho", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemTipoTrecho.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
    <div id="r_IDbenefViagemPassagemMoeda"<?= $Page->IDbenefViagemPassagemMoeda->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDbenefViagemPassagemMoeda" for="x_IDbenefViagemPassagemMoeda" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDbenefViagemPassagemMoeda->caption() ?><?= $Page->IDbenefViagemPassagemMoeda->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDbenefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDbenefViagemPassagemMoeda">
    <select
        id="x_IDbenefViagemPassagemMoeda"
        name="x_IDbenefViagemPassagemMoeda"
        class="form-select ew-select<?= $Page->IDbenefViagemPassagemMoeda->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDbenefViagemPassagemMoeda"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemPassagemMoeda"
        data-value-separator="<?= $Page->IDbenefViagemPassagemMoeda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemPassagemMoeda->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemPassagemMoeda->editAttributes() ?>>
        <?= $Page->IDbenefViagemPassagemMoeda->selectOptionListHtml("x_IDbenefViagemPassagemMoeda") ?>
    </select>
    <?= $Page->IDbenefViagemPassagemMoeda->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemPassagemMoeda->getErrorMessage() ?></div>
<?= $Page->IDbenefViagemPassagemMoeda->Lookup->getParamTag($Page, "p_x_IDbenefViagemPassagemMoeda") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDbenefViagemPassagemMoeda", selectId: "fp_be_beneficioedit_x_IDbenefViagemPassagemMoeda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDbenefViagemPassagemMoeda.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemPassagemMoeda", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDbenefViagemPassagemMoeda", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemPassagemMoeda.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
    <div id="r_benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_benefViagemPassagemValor" for="x_benefViagemPassagemValor" class="<?= $Page->LeftColumnClass ?>"><?= $Page->benefViagemPassagemValor->caption() ?><?= $Page->benefViagemPassagemValor->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el_p_be_beneficio_benefViagemPassagemValor">
<input type="<?= $Page->benefViagemPassagemValor->getInputTextType() ?>" name="x_benefViagemPassagemValor" id="x_benefViagemPassagemValor" data-table="p_be_beneficio" data-field="x_benefViagemPassagemValor" value="<?= $Page->benefViagemPassagemValor->EditValue ?>" size="30"<?= $Page->benefViagemPassagemValor->editAttributes() ?> aria-describedby="x_benefViagemPassagemValor_help">
<?= $Page->benefViagemPassagemValor->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->benefViagemPassagemValor->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
    <div id="r_IDinstit_Visitada"<?= $Page->IDinstit_Visitada->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_Visitada" for="x_IDinstit_Visitada" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_Visitada->caption() ?><?= $Page->IDinstit_Visitada->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_Visitada->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_Visitada">
    <select
        id="x_IDinstit_Visitada"
        name="x_IDinstit_Visitada"
        class="form-select ew-select<?= $Page->IDinstit_Visitada->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstit_Visitada"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_Visitada"
        data-value-separator="<?= $Page->IDinstit_Visitada->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_Visitada->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_Visitada->editAttributes() ?>>
        <?= $Page->IDinstit_Visitada->selectOptionListHtml("x_IDinstit_Visitada") ?>
    </select>
    <?= $Page->IDinstit_Visitada->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstit_Visitada->getErrorMessage() ?></div>
<?= $Page->IDinstit_Visitada->Lookup->getParamTag($Page, "p_x_IDinstit_Visitada") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstit_Visitada", selectId: "fp_be_beneficioedit_x_IDinstit_Visitada" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstit_Visitada.lookupOptions.length) {
        options.data = { id: "x_IDinstit_Visitada", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstit_Visitada", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_Visitada.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
    <div id="r_IDinstitVisitada_local"<?= $Page->IDinstitVisitada_local->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstitVisitada_local" for="x_IDinstitVisitada_local" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstitVisitada_local->caption() ?><?= $Page->IDinstitVisitada_local->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstitVisitada_local->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstitVisitada_local">
    <select
        id="x_IDinstitVisitada_local"
        name="x_IDinstitVisitada_local"
        class="form-select ew-select<?= $Page->IDinstitVisitada_local->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstitVisitada_local"
        data-table="p_be_beneficio"
        data-field="x_IDinstitVisitada_local"
        data-value-separator="<?= $Page->IDinstitVisitada_local->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstitVisitada_local->getPlaceHolder()) ?>"
        <?= $Page->IDinstitVisitada_local->editAttributes() ?>>
        <?= $Page->IDinstitVisitada_local->selectOptionListHtml("x_IDinstitVisitada_local") ?>
    </select>
    <?= $Page->IDinstitVisitada_local->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstitVisitada_local->getErrorMessage() ?></div>
<?= $Page->IDinstitVisitada_local->Lookup->getParamTag($Page, "p_x_IDinstitVisitada_local") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstitVisitada_local", selectId: "fp_be_beneficioedit_x_IDinstitVisitada_local" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstitVisitada_local.lookupOptions.length) {
        options.data = { id: "x_IDinstitVisitada_local", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstitVisitada_local", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstitVisitada_local.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
    <div id="r_IDinstit_Ministrante"<?= $Page->IDinstit_Ministrante->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstit_Ministrante" for="x_IDinstit_Ministrante" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstit_Ministrante->caption() ?><?= $Page->IDinstit_Ministrante->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstit_Ministrante->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstit_Ministrante">
    <select
        id="x_IDinstit_Ministrante"
        name="x_IDinstit_Ministrante"
        class="form-select ew-select<?= $Page->IDinstit_Ministrante->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstit_Ministrante"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_Ministrante"
        data-value-separator="<?= $Page->IDinstit_Ministrante->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_Ministrante->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_Ministrante->editAttributes() ?>>
        <?= $Page->IDinstit_Ministrante->selectOptionListHtml("x_IDinstit_Ministrante") ?>
    </select>
    <?= $Page->IDinstit_Ministrante->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstit_Ministrante->getErrorMessage() ?></div>
<?= $Page->IDinstit_Ministrante->Lookup->getParamTag($Page, "p_x_IDinstit_Ministrante") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstit_Ministrante", selectId: "fp_be_beneficioedit_x_IDinstit_Ministrante" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstit_Ministrante.lookupOptions.length) {
        options.data = { id: "x_IDinstit_Ministrante", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstit_Ministrante", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_Ministrante.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
    <div id="r_IDinstitMinistrante_local"<?= $Page->IDinstitMinistrante_local->rowAttributes() ?>>
        <label id="elh_p_be_beneficio_IDinstitMinistrante_local" for="x_IDinstitMinistrante_local" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDinstitMinistrante_local->caption() ?><?= $Page->IDinstitMinistrante_local->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDinstitMinistrante_local->cellAttributes() ?>>
<span id="el_p_be_beneficio_IDinstitMinistrante_local">
    <select
        id="x_IDinstitMinistrante_local"
        name="x_IDinstitMinistrante_local"
        class="form-select ew-select<?= $Page->IDinstitMinistrante_local->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficioedit_x_IDinstitMinistrante_local"
        data-table="p_be_beneficio"
        data-field="x_IDinstitMinistrante_local"
        data-value-separator="<?= $Page->IDinstitMinistrante_local->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstitMinistrante_local->getPlaceHolder()) ?>"
        <?= $Page->IDinstitMinistrante_local->editAttributes() ?>>
        <?= $Page->IDinstitMinistrante_local->selectOptionListHtml("x_IDinstitMinistrante_local") ?>
    </select>
    <?= $Page->IDinstitMinistrante_local->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->IDinstitMinistrante_local->getErrorMessage() ?></div>
<?= $Page->IDinstitMinistrante_local->Lookup->getParamTag($Page, "p_x_IDinstitMinistrante_local") ?>
<script>
loadjs.ready("fp_be_beneficioedit", function() {
    var options = { name: "x_IDinstitMinistrante_local", selectId: "fp_be_beneficioedit_x_IDinstitMinistrante_local" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficioedit.lists.IDinstitMinistrante_local.lookupOptions.length) {
        options.data = { id: "x_IDinstitMinistrante_local", form: "fp_be_beneficioedit" };
    } else {
        options.ajax = { id: "x_IDinstitMinistrante_local", form: "fp_be_beneficioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstitMinistrante_local.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
    </div><!-- /buttons offset -->
</div><!-- /buttons .row -->
<?php } ?>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("p_be_beneficio");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    // Troca a cor
    $(document).ready(function() {
    $('#elh_p_be_beneficio_IDnomeBenefPF').css('color', '#F85007');
    $('#elh_p_be_beneficio_IDnomeSolic').css('color', '#F85007');
    $('#elh_p_be_beneficio_IDnomeOrient').css('color', '#F85007');
    });
});
</script>
