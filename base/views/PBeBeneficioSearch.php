<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeBeneficioSearch = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_be_beneficiosearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_beneficiosearch = new ew.Form("fp_be_beneficiosearch", "search");
    <?php if ($Page->IsModal) { ?>
    currentAdvancedSearchForm = fp_be_beneficiosearch;
    <?php } else { ?>
    currentForm = fp_be_beneficiosearch;
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var fields = currentTable.fields;
    fp_be_beneficiosearch.addFields([
        ["idGeral", [ew.Validators.integer], fields.idGeral.isInvalid],
        ["ano", [ew.Validators.integer], fields.ano.isInvalid],
        ["seqAno", [ew.Validators.integer], fields.seqAno.isInvalid],
        ["IDnumeroAta", [], fields.IDnumeroAta.isInvalid],
        ["pagProcesso", [ew.Validators.integer], fields.pagProcesso.isInvalid],
        ["IDnumeroProcesso", [], fields.IDnumeroProcesso.isInvalid],
        ["IDnumeroProcessoPai", [ew.Validators.integer], fields.IDnumeroProcessoPai.isInvalid],
        ["IDcomissao", [], fields.IDcomissao.isInvalid],
        ["IDnomeBenefPF", [ew.Validators.integer], fields.IDnomeBenefPF.isInvalid],
        ["IDinstit_VinculPF", [ew.Validators.integer], fields.IDinstit_VinculPF.isInvalid],
        ["IDlocaliz_InstitVinculPF", [], fields.IDlocaliz_InstitVinculPF.isInvalid],
        ["IDinstit_BenefPJ", [], fields.IDinstit_BenefPJ.isInvalid],
        ["IDlocaliz_Instit_BenefPJ", [], fields.IDlocaliz_Instit_BenefPJ.isInvalid],
        ["IDnomeSolic", [ew.Validators.integer], fields.IDnomeSolic.isInvalid],
        ["IDinstit_VinculSolic", [], fields.IDinstit_VinculSolic.isInvalid],
        ["IDlocaliz_InstitVinculSolic", [], fields.IDlocaliz_InstitVinculSolic.isInvalid],
        ["IDbenefDeliberacaoTipo", [], fields.IDbenefDeliberacaoTipo.isInvalid],
        ["benefDeliberacaoDescricao", [], fields.benefDeliberacaoDescricao.isInvalid],
        ["IDbenefTipo", [], fields.IDbenefTipo.isInvalid],
        ["IDbenefBolsaCategoria", [], fields.IDbenefBolsaCategoria.isInvalid],
        ["IDbenefBolsaNivel", [], fields.IDbenefBolsaNivel.isInvalid],
        ["IDbenefAuxilioCategoria", [], fields.IDbenefAuxilioCategoria.isInvalid],
        ["benefAuxilioNomeEvento", [], fields.benefAuxilioNomeEvento.isInvalid],
        ["benefQuantidade", [ew.Validators.integer], fields.benefQuantidade.isInvalid],
        ["benefValorMensal", [ew.Validators.float], fields.benefValorMensal.isInvalid],
        ["benefComplMensal", [ew.Validators.float], fields.benefComplMensal.isInvalid],
        ["benefDuracao", [ew.Validators.integer], fields.benefDuracao.isInvalid],
        ["IDbenefBolsaMoeda", [], fields.IDbenefBolsaMoeda.isInvalid],
        ["benefBolsaMontante", [ew.Validators.float], fields.benefBolsaMontante.isInvalid],
        ["IDbenefAuxilioMoeda", [], fields.IDbenefAuxilioMoeda.isInvalid],
        ["benefAuxilioMontante", [ew.Validators.float], fields.benefAuxilioMontante.isInvalid],
        ["IDnomeOrient", [ew.Validators.integer], fields.IDnomeOrient.isInvalid],
        ["IDinstit_VinculOrient", [], fields.IDinstit_VinculOrient.isInvalid],
        ["IDlocaliz_InstitVinculOrient", [], fields.IDlocaliz_InstitVinculOrient.isInvalid],
        ["IDbenefViagemOrigem", [], fields.IDbenefViagemOrigem.isInvalid],
        ["IDbenefViagemDestino", [], fields.IDbenefViagemDestino.isInvalid],
        ["IDbenefViagemTipoTrecho", [], fields.IDbenefViagemTipoTrecho.isInvalid],
        ["IDbenefViagemPassagemMoeda", [ew.Validators.integer], fields.IDbenefViagemPassagemMoeda.isInvalid],
        ["benefViagemPassagemValor", [ew.Validators.float], fields.benefViagemPassagemValor.isInvalid],
        ["IDinstit_Visitada", [], fields.IDinstit_Visitada.isInvalid],
        ["IDinstitVisitada_local", [], fields.IDinstitVisitada_local.isInvalid],
        ["IDinstit_Ministrante", [], fields.IDinstit_Ministrante.isInvalid],
        ["IDinstitMinistrante_local", [], fields.IDinstitMinistrante_local.isInvalid]
    ]);

    // Validate form
    fp_be_beneficiosearch.validate = function () {
        if (!this.validateRequired)
            return true; // Ignore validation
        var fobj = this.getForm();

        // Validate fields
        if (!this.validateFields())
            return false;

        // Call Form_CustomValidate event
        if (!this.customValidate(fobj)) {
            this.focus();
            return false;
        }
        return true;
    }

    // Form_CustomValidate
    fp_be_beneficiosearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_beneficiosearch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_beneficiosearch.lists.IDnumeroAta = <?= $Page->IDnumeroAta->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDnumeroProcesso = <?= $Page->IDnumeroProcesso->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDcomissao = <?= $Page->IDcomissao->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDnomeBenefPF = <?= $Page->IDnomeBenefPF->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_VinculPF = <?= $Page->IDinstit_VinculPF->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculPF = <?= $Page->IDlocaliz_InstitVinculPF->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_BenefPJ = <?= $Page->IDinstit_BenefPJ->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDlocaliz_Instit_BenefPJ = <?= $Page->IDlocaliz_Instit_BenefPJ->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDnomeSolic = <?= $Page->IDnomeSolic->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_VinculSolic = <?= $Page->IDinstit_VinculSolic->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculSolic = <?= $Page->IDlocaliz_InstitVinculSolic->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefDeliberacaoTipo = <?= $Page->IDbenefDeliberacaoTipo->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefTipo = <?= $Page->IDbenefTipo->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefBolsaCategoria = <?= $Page->IDbenefBolsaCategoria->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefBolsaNivel = <?= $Page->IDbenefBolsaNivel->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefAuxilioCategoria = <?= $Page->IDbenefAuxilioCategoria->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefBolsaMoeda = <?= $Page->IDbenefBolsaMoeda->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefAuxilioMoeda = <?= $Page->IDbenefAuxilioMoeda->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDnomeOrient = <?= $Page->IDnomeOrient->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_VinculOrient = <?= $Page->IDinstit_VinculOrient->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculOrient = <?= $Page->IDlocaliz_InstitVinculOrient->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefViagemOrigem = <?= $Page->IDbenefViagemOrigem->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefViagemDestino = <?= $Page->IDbenefViagemDestino->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDbenefViagemTipoTrecho = <?= $Page->IDbenefViagemTipoTrecho->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_Visitada = <?= $Page->IDinstit_Visitada->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstitVisitada_local = <?= $Page->IDinstitVisitada_local->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstit_Ministrante = <?= $Page->IDinstit_Ministrante->toClientList($Page) ?>;
    fp_be_beneficiosearch.lists.IDinstitMinistrante_local = <?= $Page->IDinstitMinistrante_local->toClientList($Page) ?>;
    loadjs.done("fp_be_beneficiosearch");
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
<form name="fp_be_beneficiosearch" id="fp_be_beneficiosearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_beneficio">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->idGeral->Visible) { // idGeral ?>
    <div id="r_idGeral"<?= $Page->idGeral->rowAttributes() ?>>
        <label for="x_idGeral" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_idGeral"><?= $Page->idGeral->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idGeral" id="z_idGeral" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->idGeral->cellAttributes() ?>>
            <span id="el_p_be_beneficio_idGeral" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->idGeral->getInputTextType() ?>" name="x_idGeral" id="x_idGeral" data-table="p_be_beneficio" data-field="x_idGeral" value="<?= $Page->idGeral->EditValue ?>"<?= $Page->idGeral->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idGeral->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <div id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <label for="x_ano" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_ano"><?= $Page->ano->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_ano" id="z_ano" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->ano->cellAttributes() ?>>
            <span id="el_p_be_beneficio_ano" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_be_beneficio" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30"<?= $Page->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ano->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
    <div id="r_seqAno"<?= $Page->seqAno->rowAttributes() ?>>
        <label for="x_seqAno" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_seqAno"><?= $Page->seqAno->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_seqAno" id="z_seqAno" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->seqAno->cellAttributes() ?>>
            <span id="el_p_be_beneficio_seqAno" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->seqAno->getInputTextType() ?>" name="x_seqAno" id="x_seqAno" data-table="p_be_beneficio" data-field="x_seqAno" value="<?= $Page->seqAno->EditValue ?>" size="30"<?= $Page->seqAno->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->seqAno->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
    <div id="r_IDnumeroAta"<?= $Page->IDnumeroAta->rowAttributes() ?>>
        <label for="x_IDnumeroAta" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnumeroAta"><?= $Page->IDnumeroAta->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnumeroAta" id="z_IDnumeroAta" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnumeroAta->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnumeroAta" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDnumeroAta"
        name="x_IDnumeroAta"
        class="form-select ew-select<?= $Page->IDnumeroAta->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDnumeroAta"
        data-table="p_be_beneficio"
        data-field="x_IDnumeroAta"
        data-value-separator="<?= $Page->IDnumeroAta->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnumeroAta->getPlaceHolder()) ?>"
        <?= $Page->IDnumeroAta->editAttributes() ?>>
        <?= $Page->IDnumeroAta->selectOptionListHtml("x_IDnumeroAta") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDnumeroAta->getErrorMessage(false) ?></div>
<?= $Page->IDnumeroAta->Lookup->getParamTag($Page, "p_x_IDnumeroAta") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDnumeroAta", selectId: "fp_be_beneficiosearch_x_IDnumeroAta" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDnumeroAta.lookupOptions.length) {
        options.data = { id: "x_IDnumeroAta", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDnumeroAta", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroAta.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
    <div id="r_pagProcesso"<?= $Page->pagProcesso->rowAttributes() ?>>
        <label for="x_pagProcesso" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_pagProcesso"><?= $Page->pagProcesso->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_pagProcesso" id="z_pagProcesso" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->pagProcesso->cellAttributes() ?>>
            <span id="el_p_be_beneficio_pagProcesso" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->pagProcesso->getInputTextType() ?>" name="x_pagProcesso" id="x_pagProcesso" data-table="p_be_beneficio" data-field="x_pagProcesso" value="<?= $Page->pagProcesso->EditValue ?>" size="30"<?= $Page->pagProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->pagProcesso->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
    <div id="r_IDnumeroProcesso"<?= $Page->IDnumeroProcesso->rowAttributes() ?>>
        <label for="x_IDnumeroProcesso" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnumeroProcesso"><?= $Page->IDnumeroProcesso->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnumeroProcesso" id="z_IDnumeroProcesso" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnumeroProcesso" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDnumeroProcesso"
        name="x_IDnumeroProcesso"
        class="form-select ew-select<?= $Page->IDnumeroProcesso->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDnumeroProcesso"
        data-table="p_be_beneficio"
        data-field="x_IDnumeroProcesso"
        data-value-separator="<?= $Page->IDnumeroProcesso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnumeroProcesso->getPlaceHolder()) ?>"
        <?= $Page->IDnumeroProcesso->editAttributes() ?>>
        <?= $Page->IDnumeroProcesso->selectOptionListHtml("x_IDnumeroProcesso") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDnumeroProcesso->getErrorMessage(false) ?></div>
<?= $Page->IDnumeroProcesso->Lookup->getParamTag($Page, "p_x_IDnumeroProcesso") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDnumeroProcesso", selectId: "fp_be_beneficiosearch_x_IDnumeroProcesso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDnumeroProcesso.lookupOptions.length) {
        options.data = { id: "x_IDnumeroProcesso", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDnumeroProcesso", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroProcesso.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
    <div id="r_IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->rowAttributes() ?>>
        <label for="x_IDnumeroProcessoPai" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnumeroProcessoPai"><?= $Page->IDnumeroProcessoPai->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnumeroProcessoPai" id="z_IDnumeroProcessoPai" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnumeroProcessoPai" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->IDnumeroProcessoPai->getInputTextType() ?>" name="x_IDnumeroProcessoPai" id="x_IDnumeroProcessoPai" data-table="p_be_beneficio" data-field="x_IDnumeroProcessoPai" value="<?= $Page->IDnumeroProcessoPai->EditValue ?>" size="30"<?= $Page->IDnumeroProcessoPai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->IDnumeroProcessoPai->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
    <div id="r_IDcomissao"<?= $Page->IDcomissao->rowAttributes() ?>>
        <label for="x_IDcomissao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDcomissao"><?= $Page->IDcomissao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDcomissao" id="z_IDcomissao" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDcomissao->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDcomissao" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDcomissao"
        name="x_IDcomissao"
        class="form-select ew-select<?= $Page->IDcomissao->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDcomissao"
        data-table="p_be_beneficio"
        data-field="x_IDcomissao"
        data-value-separator="<?= $Page->IDcomissao->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDcomissao->getPlaceHolder()) ?>"
        <?= $Page->IDcomissao->editAttributes() ?>>
        <?= $Page->IDcomissao->selectOptionListHtml("x_IDcomissao") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDcomissao->getErrorMessage(false) ?></div>
<?= $Page->IDcomissao->Lookup->getParamTag($Page, "p_x_IDcomissao") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDcomissao", selectId: "fp_be_beneficiosearch_x_IDcomissao" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDcomissao.lookupOptions.length) {
        options.data = { id: "x_IDcomissao", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDcomissao", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDcomissao.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
    <div id="r_IDnomeBenefPF"<?= $Page->IDnomeBenefPF->rowAttributes() ?>>
        <label class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnomeBenefPF"><?= $Page->IDnomeBenefPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnomeBenefPF" id="z_IDnomeBenefPF" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnomeBenefPF" class="ew-search-field ew-search-field-single">
<?php
$onchange = $Page->IDnomeBenefPF->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDnomeBenefPF->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDnomeBenefPF->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDnomeBenefPF" class="ew-auto-suggest">
    <input type="<?= $Page->IDnomeBenefPF->getInputTextType() ?>" class="form-control" name="sv_x_IDnomeBenefPF" id="sv_x_IDnomeBenefPF" value="<?= RemoveHtml($Page->IDnomeBenefPF->EditValue) ?>" size="30"<?= $Page->IDnomeBenefPF->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDnomeBenefPF" data-input="sv_x_IDnomeBenefPF" data-value-separator="<?= $Page->IDnomeBenefPF->displayValueSeparatorAttribute() ?>" name="x_IDnomeBenefPF" id="x_IDnomeBenefPF" value="<?= HtmlEncode($Page->IDnomeBenefPF->AdvancedSearch->SearchValue) ?>"<?= $onchange ?>></selection-list>
<div class="invalid-feedback"><?= $Page->IDnomeBenefPF->getErrorMessage(false) ?></div>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    fp_be_beneficiosearch.createAutoSuggest(Object.assign({"id":"x_IDnomeBenefPF","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDnomeBenefPF.autoSuggestOptions));
});
</script>
<?= $Page->IDnomeBenefPF->Lookup->getParamTag($Page, "p_x_IDnomeBenefPF") ?>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
    <div id="r_IDinstit_VinculPF"<?= $Page->IDinstit_VinculPF->rowAttributes() ?>>
        <label class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_VinculPF"><?= $Page->IDinstit_VinculPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_VinculPF" id="z_IDinstit_VinculPF" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_VinculPF->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_VinculPF" class="ew-search-field ew-search-field-single">
<?php
$onchange = $Page->IDinstit_VinculPF->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDinstit_VinculPF->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDinstit_VinculPF->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDinstit_VinculPF" class="ew-auto-suggest">
    <input type="<?= $Page->IDinstit_VinculPF->getInputTextType() ?>" class="form-control" name="sv_x_IDinstit_VinculPF" id="sv_x_IDinstit_VinculPF" value="<?= RemoveHtml($Page->IDinstit_VinculPF->EditValue) ?>" size="30"<?= $Page->IDinstit_VinculPF->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDinstit_VinculPF" data-input="sv_x_IDinstit_VinculPF" data-value-separator="<?= $Page->IDinstit_VinculPF->displayValueSeparatorAttribute() ?>" name="x_IDinstit_VinculPF" id="x_IDinstit_VinculPF" value="<?= HtmlEncode($Page->IDinstit_VinculPF->AdvancedSearch->SearchValue) ?>"<?= $onchange ?>></selection-list>
<div class="invalid-feedback"><?= $Page->IDinstit_VinculPF->getErrorMessage(false) ?></div>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    fp_be_beneficiosearch.createAutoSuggest(Object.assign({"id":"x_IDinstit_VinculPF","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculPF.autoSuggestOptions));
});
</script>
<?= $Page->IDinstit_VinculPF->Lookup->getParamTag($Page, "p_x_IDinstit_VinculPF") ?>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
    <div id="r_IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->rowAttributes() ?>>
        <label for="x_IDlocaliz_InstitVinculPF" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculPF"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDlocaliz_InstitVinculPF" id="z_IDlocaliz_InstitVinculPF" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDlocaliz_InstitVinculPF" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDlocaliz_InstitVinculPF"
        name="x_IDlocaliz_InstitVinculPF"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculPF->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDlocaliz_InstitVinculPF"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculPF"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculPF->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculPF->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculPF->selectOptionListHtml("x_IDlocaliz_InstitVinculPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculPF->getErrorMessage(false) ?></div>
<?= $Page->IDlocaliz_InstitVinculPF->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculPF") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDlocaliz_InstitVinculPF", selectId: "fp_be_beneficiosearch_x_IDlocaliz_InstitVinculPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculPF.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculPF", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculPF", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
    <div id="r_IDinstit_BenefPJ"<?= $Page->IDinstit_BenefPJ->rowAttributes() ?>>
        <label for="x_IDinstit_BenefPJ" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_BenefPJ"><?= $Page->IDinstit_BenefPJ->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_BenefPJ" id="z_IDinstit_BenefPJ" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_BenefPJ->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_BenefPJ" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstit_BenefPJ"
        name="x_IDinstit_BenefPJ"
        class="form-select ew-select<?= $Page->IDinstit_BenefPJ->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstit_BenefPJ"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_BenefPJ"
        data-value-separator="<?= $Page->IDinstit_BenefPJ->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_BenefPJ->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_BenefPJ->editAttributes() ?>>
        <?= $Page->IDinstit_BenefPJ->selectOptionListHtml("x_IDinstit_BenefPJ") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstit_BenefPJ->getErrorMessage(false) ?></div>
<?= $Page->IDinstit_BenefPJ->Lookup->getParamTag($Page, "p_x_IDinstit_BenefPJ") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstit_BenefPJ", selectId: "fp_be_beneficiosearch_x_IDinstit_BenefPJ" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstit_BenefPJ.lookupOptions.length) {
        options.data = { id: "x_IDinstit_BenefPJ", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstit_BenefPJ", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_BenefPJ.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
    <div id="r_IDlocaliz_Instit_BenefPJ"<?= $Page->IDlocaliz_Instit_BenefPJ->rowAttributes() ?>>
        <label for="x_IDlocaliz_Instit_BenefPJ" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDlocaliz_Instit_BenefPJ"><?= $Page->IDlocaliz_Instit_BenefPJ->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDlocaliz_Instit_BenefPJ" id="z_IDlocaliz_Instit_BenefPJ" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDlocaliz_Instit_BenefPJ->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDlocaliz_Instit_BenefPJ" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDlocaliz_Instit_BenefPJ"
        name="x_IDlocaliz_Instit_BenefPJ"
        class="form-select ew-select<?= $Page->IDlocaliz_Instit_BenefPJ->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDlocaliz_Instit_BenefPJ"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_Instit_BenefPJ"
        data-value-separator="<?= $Page->IDlocaliz_Instit_BenefPJ->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_Instit_BenefPJ->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_Instit_BenefPJ->editAttributes() ?>>
        <?= $Page->IDlocaliz_Instit_BenefPJ->selectOptionListHtml("x_IDlocaliz_Instit_BenefPJ") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_Instit_BenefPJ->getErrorMessage(false) ?></div>
<?= $Page->IDlocaliz_Instit_BenefPJ->Lookup->getParamTag($Page, "p_x_IDlocaliz_Instit_BenefPJ") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDlocaliz_Instit_BenefPJ", selectId: "fp_be_beneficiosearch_x_IDlocaliz_Instit_BenefPJ" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDlocaliz_Instit_BenefPJ.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_Instit_BenefPJ", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDlocaliz_Instit_BenefPJ", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_Instit_BenefPJ.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
    <div id="r_IDnomeSolic"<?= $Page->IDnomeSolic->rowAttributes() ?>>
        <label class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnomeSolic"><?= $Page->IDnomeSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnomeSolic" id="z_IDnomeSolic" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnomeSolic->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnomeSolic" class="ew-search-field ew-search-field-single">
<?php
$onchange = $Page->IDnomeSolic->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->IDnomeSolic->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->IDnomeSolic->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_IDnomeSolic" class="ew-auto-suggest">
    <input type="<?= $Page->IDnomeSolic->getInputTextType() ?>" class="form-control" name="sv_x_IDnomeSolic" id="sv_x_IDnomeSolic" value="<?= RemoveHtml($Page->IDnomeSolic->EditValue) ?>" size="30"<?= $Page->IDnomeSolic->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="p_be_beneficio" data-field="x_IDnomeSolic" data-input="sv_x_IDnomeSolic" data-value-separator="<?= $Page->IDnomeSolic->displayValueSeparatorAttribute() ?>" name="x_IDnomeSolic" id="x_IDnomeSolic" value="<?= HtmlEncode($Page->IDnomeSolic->AdvancedSearch->SearchValue) ?>"<?= $onchange ?>></selection-list>
<div class="invalid-feedback"><?= $Page->IDnomeSolic->getErrorMessage(false) ?></div>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    fp_be_beneficiosearch.createAutoSuggest(Object.assign({"id":"x_IDnomeSolic","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDnomeSolic.autoSuggestOptions));
});
</script>
<?= $Page->IDnomeSolic->Lookup->getParamTag($Page, "p_x_IDnomeSolic") ?>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
    <div id="r_IDinstit_VinculSolic"<?= $Page->IDinstit_VinculSolic->rowAttributes() ?>>
        <label for="x_IDinstit_VinculSolic" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_VinculSolic"><?= $Page->IDinstit_VinculSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_VinculSolic" id="z_IDinstit_VinculSolic" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_VinculSolic->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_VinculSolic" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstit_VinculSolic"
        name="x_IDinstit_VinculSolic"
        class="form-select ew-select<?= $Page->IDinstit_VinculSolic->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstit_VinculSolic"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_VinculSolic"
        data-value-separator="<?= $Page->IDinstit_VinculSolic->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_VinculSolic->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_VinculSolic->editAttributes() ?>>
        <?= $Page->IDinstit_VinculSolic->selectOptionListHtml("x_IDinstit_VinculSolic") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstit_VinculSolic->getErrorMessage(false) ?></div>
<?= $Page->IDinstit_VinculSolic->Lookup->getParamTag($Page, "p_x_IDinstit_VinculSolic") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstit_VinculSolic", selectId: "fp_be_beneficiosearch_x_IDinstit_VinculSolic" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstit_VinculSolic.lookupOptions.length) {
        options.data = { id: "x_IDinstit_VinculSolic", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstit_VinculSolic", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculSolic.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
    <div id="r_IDlocaliz_InstitVinculSolic"<?= $Page->IDlocaliz_InstitVinculSolic->rowAttributes() ?>>
        <label for="x_IDlocaliz_InstitVinculSolic" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculSolic"><?= $Page->IDlocaliz_InstitVinculSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDlocaliz_InstitVinculSolic" id="z_IDlocaliz_InstitVinculSolic" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDlocaliz_InstitVinculSolic->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDlocaliz_InstitVinculSolic" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDlocaliz_InstitVinculSolic"
        name="x_IDlocaliz_InstitVinculSolic"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculSolic->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDlocaliz_InstitVinculSolic"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculSolic"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculSolic->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculSolic->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculSolic->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculSolic->selectOptionListHtml("x_IDlocaliz_InstitVinculSolic") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculSolic->getErrorMessage(false) ?></div>
<?= $Page->IDlocaliz_InstitVinculSolic->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculSolic") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDlocaliz_InstitVinculSolic", selectId: "fp_be_beneficiosearch_x_IDlocaliz_InstitVinculSolic" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculSolic.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculSolic", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculSolic", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculSolic.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
    <div id="r_IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->rowAttributes() ?>>
        <label for="x_IDbenefDeliberacaoTipo" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefDeliberacaoTipo"><?= $Page->IDbenefDeliberacaoTipo->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefDeliberacaoTipo" id="z_IDbenefDeliberacaoTipo" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefDeliberacaoTipo" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefDeliberacaoTipo"
        name="x_IDbenefDeliberacaoTipo"
        class="form-select ew-select<?= $Page->IDbenefDeliberacaoTipo->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefDeliberacaoTipo"
        data-table="p_be_beneficio"
        data-field="x_IDbenefDeliberacaoTipo"
        data-value-separator="<?= $Page->IDbenefDeliberacaoTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefDeliberacaoTipo->getPlaceHolder()) ?>"
        <?= $Page->IDbenefDeliberacaoTipo->editAttributes() ?>>
        <?= $Page->IDbenefDeliberacaoTipo->selectOptionListHtml("x_IDbenefDeliberacaoTipo") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefDeliberacaoTipo->getErrorMessage(false) ?></div>
<?= $Page->IDbenefDeliberacaoTipo->Lookup->getParamTag($Page, "p_x_IDbenefDeliberacaoTipo") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefDeliberacaoTipo", selectId: "fp_be_beneficiosearch_x_IDbenefDeliberacaoTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefDeliberacaoTipo.lookupOptions.length) {
        options.data = { id: "x_IDbenefDeliberacaoTipo", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefDeliberacaoTipo", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefDeliberacaoTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
    <div id="r_benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->rowAttributes() ?>>
        <label for="x_benefDeliberacaoDescricao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefDeliberacaoDescricao"><?= $Page->benefDeliberacaoDescricao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefDeliberacaoDescricao" id="z_benefDeliberacaoDescricao" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefDeliberacaoDescricao" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefDeliberacaoDescricao->getInputTextType() ?>" name="x_benefDeliberacaoDescricao" id="x_benefDeliberacaoDescricao" data-table="p_be_beneficio" data-field="x_benefDeliberacaoDescricao" value="<?= $Page->benefDeliberacaoDescricao->EditValue ?>" size="35"<?= $Page->benefDeliberacaoDescricao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefDeliberacaoDescricao->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
    <div id="r_IDbenefTipo"<?= $Page->IDbenefTipo->rowAttributes() ?>>
        <label for="x_IDbenefTipo" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefTipo"><?= $Page->IDbenefTipo->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefTipo" id="z_IDbenefTipo" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefTipo->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefTipo" class="ew-search-field ew-search-field-single">
<?php $Page->IDbenefTipo->EditAttrs->prepend("onchange", "ew.updateOptions.call(this);"); ?>
    <select
        id="x_IDbenefTipo"
        name="x_IDbenefTipo"
        class="form-select ew-select<?= $Page->IDbenefTipo->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefTipo"
        data-table="p_be_beneficio"
        data-field="x_IDbenefTipo"
        data-value-separator="<?= $Page->IDbenefTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefTipo->getPlaceHolder()) ?>"
        <?= $Page->IDbenefTipo->editAttributes() ?>>
        <?= $Page->IDbenefTipo->selectOptionListHtml("x_IDbenefTipo") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefTipo->getErrorMessage(false) ?></div>
<?= $Page->IDbenefTipo->Lookup->getParamTag($Page, "p_x_IDbenefTipo") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefTipo", selectId: "fp_be_beneficiosearch_x_IDbenefTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefTipo.lookupOptions.length) {
        options.data = { id: "x_IDbenefTipo", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefTipo", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
    <div id="r_IDbenefBolsaCategoria"<?= $Page->IDbenefBolsaCategoria->rowAttributes() ?>>
        <label for="x_IDbenefBolsaCategoria" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefBolsaCategoria"><?= $Page->IDbenefBolsaCategoria->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefBolsaCategoria" id="z_IDbenefBolsaCategoria" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefBolsaCategoria->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefBolsaCategoria" class="ew-search-field ew-search-field-single">
<?php $Page->IDbenefBolsaCategoria->EditAttrs->prepend("onchange", "ew.updateOptions.call(this);"); ?>
    <select
        id="x_IDbenefBolsaCategoria"
        name="x_IDbenefBolsaCategoria"
        class="form-select ew-select<?= $Page->IDbenefBolsaCategoria->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefBolsaCategoria"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaCategoria"
        data-value-separator="<?= $Page->IDbenefBolsaCategoria->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaCategoria->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaCategoria->editAttributes() ?>>
        <?= $Page->IDbenefBolsaCategoria->selectOptionListHtml("x_IDbenefBolsaCategoria") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaCategoria->getErrorMessage(false) ?></div>
<?= $Page->IDbenefBolsaCategoria->Lookup->getParamTag($Page, "p_x_IDbenefBolsaCategoria") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefBolsaCategoria", selectId: "fp_be_beneficiosearch_x_IDbenefBolsaCategoria" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefBolsaCategoria.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaCategoria", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaCategoria", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaCategoria.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
    <div id="r_IDbenefBolsaNivel"<?= $Page->IDbenefBolsaNivel->rowAttributes() ?>>
        <label for="x_IDbenefBolsaNivel" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefBolsaNivel"><?= $Page->IDbenefBolsaNivel->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefBolsaNivel" id="z_IDbenefBolsaNivel" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefBolsaNivel->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefBolsaNivel" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefBolsaNivel"
        name="x_IDbenefBolsaNivel"
        class="form-select ew-select<?= $Page->IDbenefBolsaNivel->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefBolsaNivel"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaNivel"
        data-value-separator="<?= $Page->IDbenefBolsaNivel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaNivel->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaNivel->editAttributes() ?>>
        <?= $Page->IDbenefBolsaNivel->selectOptionListHtml("x_IDbenefBolsaNivel") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaNivel->getErrorMessage(false) ?></div>
<?= $Page->IDbenefBolsaNivel->Lookup->getParamTag($Page, "p_x_IDbenefBolsaNivel") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefBolsaNivel", selectId: "fp_be_beneficiosearch_x_IDbenefBolsaNivel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefBolsaNivel.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaNivel", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaNivel", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaNivel.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
    <div id="r_IDbenefAuxilioCategoria"<?= $Page->IDbenefAuxilioCategoria->rowAttributes() ?>>
        <label for="x_IDbenefAuxilioCategoria" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefAuxilioCategoria"><?= $Page->IDbenefAuxilioCategoria->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefAuxilioCategoria" id="z_IDbenefAuxilioCategoria" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefAuxilioCategoria->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefAuxilioCategoria" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefAuxilioCategoria"
        name="x_IDbenefAuxilioCategoria"
        class="form-select ew-select<?= $Page->IDbenefAuxilioCategoria->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefAuxilioCategoria"
        data-table="p_be_beneficio"
        data-field="x_IDbenefAuxilioCategoria"
        data-value-separator="<?= $Page->IDbenefAuxilioCategoria->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefAuxilioCategoria->getPlaceHolder()) ?>"
        <?= $Page->IDbenefAuxilioCategoria->editAttributes() ?>>
        <?= $Page->IDbenefAuxilioCategoria->selectOptionListHtml("x_IDbenefAuxilioCategoria") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefAuxilioCategoria->getErrorMessage(false) ?></div>
<?= $Page->IDbenefAuxilioCategoria->Lookup->getParamTag($Page, "p_x_IDbenefAuxilioCategoria") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefAuxilioCategoria", selectId: "fp_be_beneficiosearch_x_IDbenefAuxilioCategoria" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefAuxilioCategoria.lookupOptions.length) {
        options.data = { id: "x_IDbenefAuxilioCategoria", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefAuxilioCategoria", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefAuxilioCategoria.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
    <div id="r_benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->rowAttributes() ?>>
        <label for="x_benefAuxilioNomeEvento" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefAuxilioNomeEvento"><?= $Page->benefAuxilioNomeEvento->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefAuxilioNomeEvento" id="z_benefAuxilioNomeEvento" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefAuxilioNomeEvento" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioNomeEvento->getInputTextType() ?>" name="x_benefAuxilioNomeEvento" id="x_benefAuxilioNomeEvento" data-table="p_be_beneficio" data-field="x_benefAuxilioNomeEvento" value="<?= $Page->benefAuxilioNomeEvento->EditValue ?>" size="30" maxlength="200"<?= $Page->benefAuxilioNomeEvento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioNomeEvento->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
    <div id="r_benefQuantidade"<?= $Page->benefQuantidade->rowAttributes() ?>>
        <label for="x_benefQuantidade" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefQuantidade"><?= $Page->benefQuantidade->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefQuantidade" id="z_benefQuantidade" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefQuantidade->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefQuantidade" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefQuantidade->getInputTextType() ?>" name="x_benefQuantidade" id="x_benefQuantidade" data-table="p_be_beneficio" data-field="x_benefQuantidade" value="<?= $Page->benefQuantidade->EditValue ?>" size="30"<?= $Page->benefQuantidade->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefQuantidade->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
    <div id="r_benefValorMensal"<?= $Page->benefValorMensal->rowAttributes() ?>>
        <label for="x_benefValorMensal" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefValorMensal"><?= $Page->benefValorMensal->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefValorMensal" id="z_benefValorMensal" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefValorMensal->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefValorMensal" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefValorMensal->getInputTextType() ?>" name="x_benefValorMensal" id="x_benefValorMensal" data-table="p_be_beneficio" data-field="x_benefValorMensal" value="<?= $Page->benefValorMensal->EditValue ?>" size="30"<?= $Page->benefValorMensal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefValorMensal->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
    <div id="r_benefComplMensal"<?= $Page->benefComplMensal->rowAttributes() ?>>
        <label for="x_benefComplMensal" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefComplMensal"><?= $Page->benefComplMensal->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefComplMensal" id="z_benefComplMensal" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefComplMensal->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefComplMensal" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefComplMensal->getInputTextType() ?>" name="x_benefComplMensal" id="x_benefComplMensal" data-table="p_be_beneficio" data-field="x_benefComplMensal" value="<?= $Page->benefComplMensal->EditValue ?>" size="30"<?= $Page->benefComplMensal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefComplMensal->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
    <div id="r_benefDuracao"<?= $Page->benefDuracao->rowAttributes() ?>>
        <label for="x_benefDuracao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefDuracao"><?= $Page->benefDuracao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefDuracao" id="z_benefDuracao" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefDuracao->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefDuracao" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefDuracao->getInputTextType() ?>" name="x_benefDuracao" id="x_benefDuracao" data-table="p_be_beneficio" data-field="x_benefDuracao" value="<?= $Page->benefDuracao->EditValue ?>" size="30"<?= $Page->benefDuracao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefDuracao->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
    <div id="r_IDbenefBolsaMoeda"<?= $Page->IDbenefBolsaMoeda->rowAttributes() ?>>
        <label for="x_IDbenefBolsaMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefBolsaMoeda"><?= $Page->IDbenefBolsaMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefBolsaMoeda" id="z_IDbenefBolsaMoeda" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefBolsaMoeda->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefBolsaMoeda" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefBolsaMoeda"
        name="x_IDbenefBolsaMoeda"
        class="form-select ew-select<?= $Page->IDbenefBolsaMoeda->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefBolsaMoeda"
        data-table="p_be_beneficio"
        data-field="x_IDbenefBolsaMoeda"
        data-value-separator="<?= $Page->IDbenefBolsaMoeda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefBolsaMoeda->getPlaceHolder()) ?>"
        <?= $Page->IDbenefBolsaMoeda->editAttributes() ?>>
        <?= $Page->IDbenefBolsaMoeda->selectOptionListHtml("x_IDbenefBolsaMoeda") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefBolsaMoeda->getErrorMessage(false) ?></div>
<?= $Page->IDbenefBolsaMoeda->Lookup->getParamTag($Page, "p_x_IDbenefBolsaMoeda") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefBolsaMoeda", selectId: "fp_be_beneficiosearch_x_IDbenefBolsaMoeda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefBolsaMoeda.lookupOptions.length) {
        options.data = { id: "x_IDbenefBolsaMoeda", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefBolsaMoeda", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefBolsaMoeda.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
    <div id="r_benefBolsaMontante"<?= $Page->benefBolsaMontante->rowAttributes() ?>>
        <label for="x_benefBolsaMontante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefBolsaMontante"><?= $Page->benefBolsaMontante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefBolsaMontante" id="z_benefBolsaMontante" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefBolsaMontante->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefBolsaMontante" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefBolsaMontante->getInputTextType() ?>" name="x_benefBolsaMontante" id="x_benefBolsaMontante" data-table="p_be_beneficio" data-field="x_benefBolsaMontante" value="<?= $Page->benefBolsaMontante->EditValue ?>" size="30"<?= $Page->benefBolsaMontante->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefBolsaMontante->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
    <div id="r_IDbenefAuxilioMoeda"<?= $Page->IDbenefAuxilioMoeda->rowAttributes() ?>>
        <label for="x_IDbenefAuxilioMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefAuxilioMoeda"><?= $Page->IDbenefAuxilioMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefAuxilioMoeda" id="z_IDbenefAuxilioMoeda" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefAuxilioMoeda->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefAuxilioMoeda" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefAuxilioMoeda"
        name="x_IDbenefAuxilioMoeda"
        class="form-select ew-select<?= $Page->IDbenefAuxilioMoeda->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefAuxilioMoeda"
        data-table="p_be_beneficio"
        data-field="x_IDbenefAuxilioMoeda"
        data-value-separator="<?= $Page->IDbenefAuxilioMoeda->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefAuxilioMoeda->getPlaceHolder()) ?>"
        <?= $Page->IDbenefAuxilioMoeda->editAttributes() ?>>
        <?= $Page->IDbenefAuxilioMoeda->selectOptionListHtml("x_IDbenefAuxilioMoeda") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefAuxilioMoeda->getErrorMessage(false) ?></div>
<?= $Page->IDbenefAuxilioMoeda->Lookup->getParamTag($Page, "p_x_IDbenefAuxilioMoeda") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefAuxilioMoeda", selectId: "fp_be_beneficiosearch_x_IDbenefAuxilioMoeda" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefAuxilioMoeda.lookupOptions.length) {
        options.data = { id: "x_IDbenefAuxilioMoeda", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefAuxilioMoeda", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefAuxilioMoeda.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
    <div id="r_benefAuxilioMontante"<?= $Page->benefAuxilioMontante->rowAttributes() ?>>
        <label for="x_benefAuxilioMontante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefAuxilioMontante"><?= $Page->benefAuxilioMontante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefAuxilioMontante" id="z_benefAuxilioMontante" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefAuxilioMontante" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioMontante->getInputTextType() ?>" name="x_benefAuxilioMontante" id="x_benefAuxilioMontante" data-table="p_be_beneficio" data-field="x_benefAuxilioMontante" value="<?= $Page->benefAuxilioMontante->EditValue ?>" size="30"<?= $Page->benefAuxilioMontante->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioMontante->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
    <div id="r_IDnomeOrient"<?= $Page->IDnomeOrient->rowAttributes() ?>>
        <label class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDnomeOrient"><?= $Page->IDnomeOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnomeOrient" id="z_IDnomeOrient" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnomeOrient->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDnomeOrient" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDnomeOrient"
        name="x_IDnomeOrient"
        class="form-control ew-select<?= $Page->IDnomeOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDnomeOrient"
        data-table="p_be_beneficio"
        data-field="x_IDnomeOrient"
        data-caption="<?= HtmlEncode(RemoveHtml($Page->IDnomeOrient->caption())) ?>"
        data-modal-lookup="true"
        data-value-separator="<?= $Page->IDnomeOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDnomeOrient->getPlaceHolder()) ?>"
        <?= $Page->IDnomeOrient->editAttributes() ?>>
        <?= $Page->IDnomeOrient->selectOptionListHtml("x_IDnomeOrient") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDnomeOrient->getErrorMessage(false) ?></div>
<?= $Page->IDnomeOrient->Lookup->getParamTag($Page, "p_x_IDnomeOrient") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDnomeOrient", selectId: "fp_be_beneficiosearch_x_IDnomeOrient" };
    if (fp_be_beneficiosearch.lists.IDnomeOrient.lookupOptions.length) {
        options.data = { id: "x_IDnomeOrient", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDnomeOrient", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options = Object.assign({}, ew.modalLookupOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnomeOrient.modalLookupOptions);
    ew.createModalLookup(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
    <div id="r_IDinstit_VinculOrient"<?= $Page->IDinstit_VinculOrient->rowAttributes() ?>>
        <label for="x_IDinstit_VinculOrient" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_VinculOrient"><?= $Page->IDinstit_VinculOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_VinculOrient" id="z_IDinstit_VinculOrient" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_VinculOrient->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_VinculOrient" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstit_VinculOrient"
        name="x_IDinstit_VinculOrient"
        class="form-select ew-select<?= $Page->IDinstit_VinculOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstit_VinculOrient"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_VinculOrient"
        data-value-separator="<?= $Page->IDinstit_VinculOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_VinculOrient->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_VinculOrient->editAttributes() ?>>
        <?= $Page->IDinstit_VinculOrient->selectOptionListHtml("x_IDinstit_VinculOrient") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstit_VinculOrient->getErrorMessage(false) ?></div>
<?= $Page->IDinstit_VinculOrient->Lookup->getParamTag($Page, "p_x_IDinstit_VinculOrient") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstit_VinculOrient", selectId: "fp_be_beneficiosearch_x_IDinstit_VinculOrient" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstit_VinculOrient.lookupOptions.length) {
        options.data = { id: "x_IDinstit_VinculOrient", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstit_VinculOrient", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculOrient.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
    <div id="r_IDlocaliz_InstitVinculOrient"<?= $Page->IDlocaliz_InstitVinculOrient->rowAttributes() ?>>
        <label for="x_IDlocaliz_InstitVinculOrient" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculOrient"><?= $Page->IDlocaliz_InstitVinculOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDlocaliz_InstitVinculOrient" id="z_IDlocaliz_InstitVinculOrient" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDlocaliz_InstitVinculOrient->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDlocaliz_InstitVinculOrient" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDlocaliz_InstitVinculOrient"
        name="x_IDlocaliz_InstitVinculOrient"
        class="form-select ew-select<?= $Page->IDlocaliz_InstitVinculOrient->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDlocaliz_InstitVinculOrient"
        data-table="p_be_beneficio"
        data-field="x_IDlocaliz_InstitVinculOrient"
        data-value-separator="<?= $Page->IDlocaliz_InstitVinculOrient->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDlocaliz_InstitVinculOrient->getPlaceHolder()) ?>"
        <?= $Page->IDlocaliz_InstitVinculOrient->editAttributes() ?>>
        <?= $Page->IDlocaliz_InstitVinculOrient->selectOptionListHtml("x_IDlocaliz_InstitVinculOrient") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDlocaliz_InstitVinculOrient->getErrorMessage(false) ?></div>
<?= $Page->IDlocaliz_InstitVinculOrient->Lookup->getParamTag($Page, "p_x_IDlocaliz_InstitVinculOrient") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDlocaliz_InstitVinculOrient", selectId: "fp_be_beneficiosearch_x_IDlocaliz_InstitVinculOrient" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDlocaliz_InstitVinculOrient.lookupOptions.length) {
        options.data = { id: "x_IDlocaliz_InstitVinculOrient", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDlocaliz_InstitVinculOrient", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDlocaliz_InstitVinculOrient.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
    <div id="r_IDbenefViagemOrigem"<?= $Page->IDbenefViagemOrigem->rowAttributes() ?>>
        <label for="x_IDbenefViagemOrigem" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefViagemOrigem"><?= $Page->IDbenefViagemOrigem->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefViagemOrigem" id="z_IDbenefViagemOrigem" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefViagemOrigem->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefViagemOrigem" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefViagemOrigem"
        name="x_IDbenefViagemOrigem"
        class="form-select ew-select<?= $Page->IDbenefViagemOrigem->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefViagemOrigem"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemOrigem"
        data-value-separator="<?= $Page->IDbenefViagemOrigem->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemOrigem->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemOrigem->editAttributes() ?>>
        <?= $Page->IDbenefViagemOrigem->selectOptionListHtml("x_IDbenefViagemOrigem") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemOrigem->getErrorMessage(false) ?></div>
<?= $Page->IDbenefViagemOrigem->Lookup->getParamTag($Page, "p_x_IDbenefViagemOrigem") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefViagemOrigem", selectId: "fp_be_beneficiosearch_x_IDbenefViagemOrigem" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefViagemOrigem.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemOrigem", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefViagemOrigem", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemOrigem.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
    <div id="r_IDbenefViagemDestino"<?= $Page->IDbenefViagemDestino->rowAttributes() ?>>
        <label for="x_IDbenefViagemDestino" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefViagemDestino"><?= $Page->IDbenefViagemDestino->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefViagemDestino" id="z_IDbenefViagemDestino" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefViagemDestino->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefViagemDestino" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefViagemDestino"
        name="x_IDbenefViagemDestino"
        class="form-select ew-select<?= $Page->IDbenefViagemDestino->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefViagemDestino"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemDestino"
        data-value-separator="<?= $Page->IDbenefViagemDestino->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemDestino->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemDestino->editAttributes() ?>>
        <?= $Page->IDbenefViagemDestino->selectOptionListHtml("x_IDbenefViagemDestino") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemDestino->getErrorMessage(false) ?></div>
<?= $Page->IDbenefViagemDestino->Lookup->getParamTag($Page, "p_x_IDbenefViagemDestino") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefViagemDestino", selectId: "fp_be_beneficiosearch_x_IDbenefViagemDestino" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefViagemDestino.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemDestino", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefViagemDestino", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemDestino.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
    <div id="r_IDbenefViagemTipoTrecho"<?= $Page->IDbenefViagemTipoTrecho->rowAttributes() ?>>
        <label for="x_IDbenefViagemTipoTrecho" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefViagemTipoTrecho"><?= $Page->IDbenefViagemTipoTrecho->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefViagemTipoTrecho" id="z_IDbenefViagemTipoTrecho" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefViagemTipoTrecho->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefViagemTipoTrecho" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDbenefViagemTipoTrecho"
        name="x_IDbenefViagemTipoTrecho"
        class="form-select ew-select<?= $Page->IDbenefViagemTipoTrecho->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDbenefViagemTipoTrecho"
        data-table="p_be_beneficio"
        data-field="x_IDbenefViagemTipoTrecho"
        data-value-separator="<?= $Page->IDbenefViagemTipoTrecho->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDbenefViagemTipoTrecho->getPlaceHolder()) ?>"
        <?= $Page->IDbenefViagemTipoTrecho->editAttributes() ?>>
        <?= $Page->IDbenefViagemTipoTrecho->selectOptionListHtml("x_IDbenefViagemTipoTrecho") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDbenefViagemTipoTrecho->getErrorMessage(false) ?></div>
<?= $Page->IDbenefViagemTipoTrecho->Lookup->getParamTag($Page, "p_x_IDbenefViagemTipoTrecho") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDbenefViagemTipoTrecho", selectId: "fp_be_beneficiosearch_x_IDbenefViagemTipoTrecho" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDbenefViagemTipoTrecho.lookupOptions.length) {
        options.data = { id: "x_IDbenefViagemTipoTrecho", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDbenefViagemTipoTrecho", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDbenefViagemTipoTrecho.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
    <div id="r_IDbenefViagemPassagemMoeda"<?= $Page->IDbenefViagemPassagemMoeda->rowAttributes() ?>>
        <label for="x_IDbenefViagemPassagemMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDbenefViagemPassagemMoeda"><?= $Page->IDbenefViagemPassagemMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDbenefViagemPassagemMoeda" id="z_IDbenefViagemPassagemMoeda" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDbenefViagemPassagemMoeda->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDbenefViagemPassagemMoeda" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->IDbenefViagemPassagemMoeda->getInputTextType() ?>" name="x_IDbenefViagemPassagemMoeda" id="x_IDbenefViagemPassagemMoeda" data-table="p_be_beneficio" data-field="x_IDbenefViagemPassagemMoeda" value="<?= $Page->IDbenefViagemPassagemMoeda->EditValue ?>" size="30"<?= $Page->IDbenefViagemPassagemMoeda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->IDbenefViagemPassagemMoeda->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
    <div id="r_benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->rowAttributes() ?>>
        <label for="x_benefViagemPassagemValor" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_benefViagemPassagemValor"><?= $Page->benefViagemPassagemValor->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefViagemPassagemValor" id="z_benefViagemPassagemValor" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
            <span id="el_p_be_beneficio_benefViagemPassagemValor" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemPassagemValor->getInputTextType() ?>" name="x_benefViagemPassagemValor" id="x_benefViagemPassagemValor" data-table="p_be_beneficio" data-field="x_benefViagemPassagemValor" value="<?= $Page->benefViagemPassagemValor->EditValue ?>" size="30"<?= $Page->benefViagemPassagemValor->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemPassagemValor->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
    <div id="r_IDinstit_Visitada"<?= $Page->IDinstit_Visitada->rowAttributes() ?>>
        <label for="x_IDinstit_Visitada" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_Visitada"><?= $Page->IDinstit_Visitada->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_Visitada" id="z_IDinstit_Visitada" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_Visitada->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_Visitada" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstit_Visitada"
        name="x_IDinstit_Visitada"
        class="form-select ew-select<?= $Page->IDinstit_Visitada->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstit_Visitada"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_Visitada"
        data-value-separator="<?= $Page->IDinstit_Visitada->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_Visitada->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_Visitada->editAttributes() ?>>
        <?= $Page->IDinstit_Visitada->selectOptionListHtml("x_IDinstit_Visitada") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstit_Visitada->getErrorMessage(false) ?></div>
<?= $Page->IDinstit_Visitada->Lookup->getParamTag($Page, "p_x_IDinstit_Visitada") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstit_Visitada", selectId: "fp_be_beneficiosearch_x_IDinstit_Visitada" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstit_Visitada.lookupOptions.length) {
        options.data = { id: "x_IDinstit_Visitada", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstit_Visitada", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_Visitada.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
    <div id="r_IDinstitVisitada_local"<?= $Page->IDinstitVisitada_local->rowAttributes() ?>>
        <label for="x_IDinstitVisitada_local" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstitVisitada_local"><?= $Page->IDinstitVisitada_local->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstitVisitada_local" id="z_IDinstitVisitada_local" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstitVisitada_local->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstitVisitada_local" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstitVisitada_local"
        name="x_IDinstitVisitada_local"
        class="form-select ew-select<?= $Page->IDinstitVisitada_local->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstitVisitada_local"
        data-table="p_be_beneficio"
        data-field="x_IDinstitVisitada_local"
        data-value-separator="<?= $Page->IDinstitVisitada_local->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstitVisitada_local->getPlaceHolder()) ?>"
        <?= $Page->IDinstitVisitada_local->editAttributes() ?>>
        <?= $Page->IDinstitVisitada_local->selectOptionListHtml("x_IDinstitVisitada_local") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstitVisitada_local->getErrorMessage(false) ?></div>
<?= $Page->IDinstitVisitada_local->Lookup->getParamTag($Page, "p_x_IDinstitVisitada_local") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstitVisitada_local", selectId: "fp_be_beneficiosearch_x_IDinstitVisitada_local" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstitVisitada_local.lookupOptions.length) {
        options.data = { id: "x_IDinstitVisitada_local", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstitVisitada_local", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstitVisitada_local.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
    <div id="r_IDinstit_Ministrante"<?= $Page->IDinstit_Ministrante->rowAttributes() ?>>
        <label for="x_IDinstit_Ministrante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstit_Ministrante"><?= $Page->IDinstit_Ministrante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_Ministrante" id="z_IDinstit_Ministrante" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstit_Ministrante->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstit_Ministrante" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstit_Ministrante"
        name="x_IDinstit_Ministrante"
        class="form-select ew-select<?= $Page->IDinstit_Ministrante->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstit_Ministrante"
        data-table="p_be_beneficio"
        data-field="x_IDinstit_Ministrante"
        data-value-separator="<?= $Page->IDinstit_Ministrante->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstit_Ministrante->getPlaceHolder()) ?>"
        <?= $Page->IDinstit_Ministrante->editAttributes() ?>>
        <?= $Page->IDinstit_Ministrante->selectOptionListHtml("x_IDinstit_Ministrante") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstit_Ministrante->getErrorMessage(false) ?></div>
<?= $Page->IDinstit_Ministrante->Lookup->getParamTag($Page, "p_x_IDinstit_Ministrante") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstit_Ministrante", selectId: "fp_be_beneficiosearch_x_IDinstit_Ministrante" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstit_Ministrante.lookupOptions.length) {
        options.data = { id: "x_IDinstit_Ministrante", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstit_Ministrante", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstit_Ministrante.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
    <div id="r_IDinstitMinistrante_local"<?= $Page->IDinstitMinistrante_local->rowAttributes() ?>>
        <label for="x_IDinstitMinistrante_local" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_beneficio_IDinstitMinistrante_local"><?= $Page->IDinstitMinistrante_local->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstitMinistrante_local" id="z_IDinstitMinistrante_local" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDinstitMinistrante_local->cellAttributes() ?>>
            <span id="el_p_be_beneficio_IDinstitMinistrante_local" class="ew-search-field ew-search-field-single">
    <select
        id="x_IDinstitMinistrante_local"
        name="x_IDinstitMinistrante_local"
        class="form-select ew-select<?= $Page->IDinstitMinistrante_local->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosearch_x_IDinstitMinistrante_local"
        data-table="p_be_beneficio"
        data-field="x_IDinstitMinistrante_local"
        data-value-separator="<?= $Page->IDinstitMinistrante_local->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->IDinstitMinistrante_local->getPlaceHolder()) ?>"
        <?= $Page->IDinstitMinistrante_local->editAttributes() ?>>
        <?= $Page->IDinstitMinistrante_local->selectOptionListHtml("x_IDinstitMinistrante_local") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->IDinstitMinistrante_local->getErrorMessage(false) ?></div>
<?= $Page->IDinstitMinistrante_local->Lookup->getParamTag($Page, "p_x_IDinstitMinistrante_local") ?>
<script>
loadjs.ready("fp_be_beneficiosearch", function() {
    var options = { name: "x_IDinstitMinistrante_local", selectId: "fp_be_beneficiosearch_x_IDinstitMinistrante_local" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosearch.lists.IDinstitMinistrante_local.lookupOptions.length) {
        options.data = { id: "x_IDinstitMinistrante_local", form: "fp_be_beneficiosearch" };
    } else {
        options.ajax = { id: "x_IDinstitMinistrante_local", form: "fp_be_beneficiosearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDinstitMinistrante_local.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
        <button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("Search") ?></button>
        <button class="btn btn-default ew-btn" name="btn-reset" id="btn-reset" type="button" data-ew-action="reload"><?= $Language->phrase("Reset") ?></button>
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
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
