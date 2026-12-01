<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeBeneficioList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_be_beneficiolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_beneficiolist = new ew.Form("fp_be_beneficiolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_beneficiolist;
    fp_be_beneficiolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_beneficiolist");
});
var fp_be_beneficiosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_beneficiosrch = new ew.Form("fp_be_beneficiosrch", "list");
    currentSearchForm = fp_be_beneficiosrch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_beneficiosrch.addFields([
        ["idGeral", [ew.Validators.integer], fields.idGeral.isInvalid],
        ["ano", [ew.Validators.integer], fields.ano.isInvalid],
        ["seqAno", [ew.Validators.integer], fields.seqAno.isInvalid],
        ["IDnumeroAta", [], fields.IDnumeroAta.isInvalid],
        ["pagProcesso", [ew.Validators.integer], fields.pagProcesso.isInvalid],
        ["IDnumeroProcesso", [], fields.IDnumeroProcesso.isInvalid],
        ["IDnumeroProcessoPai", [], fields.IDnumeroProcessoPai.isInvalid],
        ["IDcomissao", [], fields.IDcomissao.isInvalid],
        ["IDnomeBenefPF", [], fields.IDnomeBenefPF.isInvalid],
        ["IDinstit_VinculPF", [ew.Validators.integer], fields.IDinstit_VinculPF.isInvalid],
        ["IDlocaliz_InstitVinculPF", [], fields.IDlocaliz_InstitVinculPF.isInvalid],
        ["IDinstit_BenefPJ", [], fields.IDinstit_BenefPJ.isInvalid],
        ["IDlocaliz_Instit_BenefPJ", [], fields.IDlocaliz_Instit_BenefPJ.isInvalid],
        ["IDnomeSolic", [], fields.IDnomeSolic.isInvalid],
        ["IDinstit_VinculSolic", [], fields.IDinstit_VinculSolic.isInvalid],
        ["IDlocaliz_InstitVinculSolic", [], fields.IDlocaliz_InstitVinculSolic.isInvalid],
        ["IDbenefDeliberacaoTipo", [], fields.IDbenefDeliberacaoTipo.isInvalid],
        ["benefDeliberacaoDescricao", [], fields.benefDeliberacaoDescricao.isInvalid],
        ["IDbenefTipo", [], fields.IDbenefTipo.isInvalid],
        ["IDbenefBolsaCategoria", [], fields.IDbenefBolsaCategoria.isInvalid],
        ["IDbenefBolsaNivel", [], fields.IDbenefBolsaNivel.isInvalid],
        ["IDbenefAuxilioCategoria", [], fields.IDbenefAuxilioCategoria.isInvalid],
        ["benefAuxilioNomeEvento", [], fields.benefAuxilioNomeEvento.isInvalid],
        ["benefQuantidade", [], fields.benefQuantidade.isInvalid],
        ["benefValorMensal", [], fields.benefValorMensal.isInvalid],
        ["benefComplMensal", [], fields.benefComplMensal.isInvalid],
        ["benefDuracao", [], fields.benefDuracao.isInvalid],
        ["IDbenefBolsaMoeda", [], fields.IDbenefBolsaMoeda.isInvalid],
        ["benefBolsaMontante", [], fields.benefBolsaMontante.isInvalid],
        ["IDbenefAuxilioMoeda", [], fields.IDbenefAuxilioMoeda.isInvalid],
        ["benefAuxilioMontante", [], fields.benefAuxilioMontante.isInvalid],
        ["IDnomeOrient", [], fields.IDnomeOrient.isInvalid],
        ["IDinstit_VinculOrient", [], fields.IDinstit_VinculOrient.isInvalid],
        ["IDlocaliz_InstitVinculOrient", [], fields.IDlocaliz_InstitVinculOrient.isInvalid],
        ["IDbenefViagemOrigem", [], fields.IDbenefViagemOrigem.isInvalid],
        ["IDbenefViagemDestino", [], fields.IDbenefViagemDestino.isInvalid],
        ["IDbenefViagemTipoTrecho", [], fields.IDbenefViagemTipoTrecho.isInvalid],
        ["IDbenefViagemPassagemMoeda", [], fields.IDbenefViagemPassagemMoeda.isInvalid],
        ["benefViagemPassagemValor", [], fields.benefViagemPassagemValor.isInvalid],
        ["IDinstit_Visitada", [], fields.IDinstit_Visitada.isInvalid],
        ["IDinstitVisitada_local", [], fields.IDinstitVisitada_local.isInvalid],
        ["IDinstit_Ministrante", [], fields.IDinstit_Ministrante.isInvalid],
        ["IDinstitMinistrante_local", [], fields.IDinstitMinistrante_local.isInvalid]
    ]);

    // Validate form
    fp_be_beneficiosrch.validate = function () {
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
    fp_be_beneficiosrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_beneficiosrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_beneficiosrch.lists.IDnumeroAta = <?= $Page->IDnumeroAta->toClientList($Page) ?>;
    fp_be_beneficiosrch.lists.IDinstit_VinculPF = <?= $Page->IDinstit_VinculPF->toClientList($Page) ?>;

    // Filters
    fp_be_beneficiosrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_beneficiosrch");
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
<?php if ($Page->TotalRecords > 0 && $Page->ExportOptions->visible()) { ?>
<?php $Page->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->ImportOptions->visible()) { ?>
<?php $Page->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($Page->SearchOptions->visible()) { ?>
<?php $Page->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($Page->FilterOptions->visible()) { ?>
<?php $Page->FilterOptions->render("body") ?>
<?php } ?>
</div>
<?php } ?>
<?php
$Page->renderOtherOptions();
?>
<?php if ($Security->canSearch()) { ?>
<?php if (!$Page->isExport() && !$Page->CurrentAction && $Page->hasSearchFields()) { ?>
<form name="fp_be_beneficiosrch" id="fp_be_beneficiosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_beneficiosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_beneficio">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->idGeral->Visible) { // idGeral ?>
<?php
if (!$Page->idGeral->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idGeral" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idGeral->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idGeral" class="ew-search-caption ew-label"><?= $Page->idGeral->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idGeral" id="z_idGeral" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_idGeral" class="ew-search-field">
<input type="<?= $Page->idGeral->getInputTextType() ?>" name="x_idGeral" id="x_idGeral" data-table="p_be_beneficio" data-field="x_idGeral" value="<?= $Page->idGeral->EditValue ?>"<?= $Page->idGeral->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idGeral->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
<?php
if (!$Page->ano->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_ano" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->ano->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_ano" class="ew-search-caption ew-label"><?= $Page->ano->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_ano" id="z_ano" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_ano" class="ew-search-field">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_be_beneficio" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30"<?= $Page->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ano->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
<?php
if (!$Page->seqAno->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_seqAno" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->seqAno->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_seqAno" class="ew-search-caption ew-label"><?= $Page->seqAno->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_seqAno" id="z_seqAno" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_seqAno" class="ew-search-field">
<input type="<?= $Page->seqAno->getInputTextType() ?>" name="x_seqAno" id="x_seqAno" data-table="p_be_beneficio" data-field="x_seqAno" value="<?= $Page->seqAno->EditValue ?>" size="30"<?= $Page->seqAno->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->seqAno->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
<?php
if (!$Page->IDnumeroAta->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_IDnumeroAta" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->IDnumeroAta->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_IDnumeroAta" class="ew-search-caption ew-label"><?= $Page->IDnumeroAta->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnumeroAta" id="z_IDnumeroAta" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_IDnumeroAta" class="ew-search-field">
    <select
        id="x_IDnumeroAta"
        name="x_IDnumeroAta"
        class="form-select ew-select<?= $Page->IDnumeroAta->isInvalidClass() ?>"
        data-select2-id="fp_be_beneficiosrch_x_IDnumeroAta"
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
loadjs.ready("fp_be_beneficiosrch", function() {
    var options = { name: "x_IDnumeroAta", selectId: "fp_be_beneficiosrch_x_IDnumeroAta" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_beneficiosrch.lists.IDnumeroAta.lookupOptions.length) {
        options.data = { id: "x_IDnumeroAta", form: "fp_be_beneficiosrch" };
    } else {
        options.ajax = { id: "x_IDnumeroAta", form: "fp_be_beneficiosrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_beneficio.fields.IDnumeroAta.selectOptions);
    ew.createSelect(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
<?php
if (!$Page->pagProcesso->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_pagProcesso" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->pagProcesso->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_pagProcesso" class="ew-search-caption ew-label"><?= $Page->pagProcesso->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_pagProcesso" id="z_pagProcesso" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_pagProcesso" class="ew-search-field">
<input type="<?= $Page->pagProcesso->getInputTextType() ?>" name="x_pagProcesso" id="x_pagProcesso" data-table="p_be_beneficio" data-field="x_pagProcesso" value="<?= $Page->pagProcesso->EditValue ?>" size="30"<?= $Page->pagProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->pagProcesso->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
<?php
if (!$Page->IDinstit_VinculPF->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_IDinstit_VinculPF" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->IDinstit_VinculPF->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->IDinstit_VinculPF->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDinstit_VinculPF" id="z_IDinstit_VinculPF" value="=">
</div>
        </div>
        <div id="el_p_be_beneficio_IDinstit_VinculPF" class="ew-search-field">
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
loadjs.ready("fp_be_beneficiosrch", function() {
    fp_be_beneficiosrch.createAutoSuggest(Object.assign({"id":"x_IDinstit_VinculPF","forceSelect":false}, ew.vars.tables.p_be_beneficio.fields.IDinstit_VinculPF.autoSuggestOptions));
});
</script>
<?= $Page->IDinstit_VinculPF->Lookup->getParamTag($Page, "p_x_IDinstit_VinculPF") ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
</div><!-- /.row -->
<div class="row mb-0">
    <div class="col-sm-auto px-0 pe-sm-2">
        <div class="ew-basic-search input-group">
            <input type="search" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control ew-basic-search-keyword" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>">
            <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" class="ew-basic-search-type" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
            <button type="button" data-bs-toggle="dropdown" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false">
                <span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_be_beneficiosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_be_beneficiosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_be_beneficiosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_be_beneficiosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
            </div>
        </div>
    </div>
    <div class="col-sm-auto mb-3">
        <button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?= $Language->phrase("SearchBtn") ?></button>
    </div>
</div>
</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<?php if ($Page->TotalRecords > 0 || $Page->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_beneficio">
<?php if (!$Page->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$Page->isGridAdd()) { ?>
<form name="ew-pager-form" class="ew-form ew-pager-form" action="<?= CurrentPageUrl(false) ?>">
<?= $Page->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
</div>
<?php } ?>
<form name="fp_be_beneficiolist" id="fp_be_beneficiolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_beneficio">
<div id="gmp_p_be_beneficio" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_beneficiolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Page->RowType = ROWTYPE_HEADER;

// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->idGeral->Visible) { // idGeral ?>
        <th data-name="idGeral" class="<?= $Page->idGeral->headerCellClass() ?>"><div id="elh_p_be_beneficio_idGeral" class="p_be_beneficio_idGeral"><?= $Page->renderFieldHeader($Page->idGeral) ?></div></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Page->ano->headerCellClass() ?>"><div id="elh_p_be_beneficio_ano" class="p_be_beneficio_ano"><?= $Page->renderFieldHeader($Page->ano) ?></div></th>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
        <th data-name="seqAno" class="<?= $Page->seqAno->headerCellClass() ?>"><div id="elh_p_be_beneficio_seqAno" class="p_be_beneficio_seqAno"><?= $Page->renderFieldHeader($Page->seqAno) ?></div></th>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <th data-name="IDnumeroAta" class="<?= $Page->IDnumeroAta->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnumeroAta" class="p_be_beneficio_IDnumeroAta"><?= $Page->renderFieldHeader($Page->IDnumeroAta) ?></div></th>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <th data-name="pagProcesso" class="<?= $Page->pagProcesso->headerCellClass() ?>"><div id="elh_p_be_beneficio_pagProcesso" class="p_be_beneficio_pagProcesso"><?= $Page->renderFieldHeader($Page->pagProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <th data-name="IDnumeroProcesso" class="<?= $Page->IDnumeroProcesso->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnumeroProcesso" class="p_be_beneficio_IDnumeroProcesso"><?= $Page->renderFieldHeader($Page->IDnumeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <th data-name="IDnumeroProcessoPai" class="<?= $Page->IDnumeroProcessoPai->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnumeroProcessoPai" class="p_be_beneficio_IDnumeroProcessoPai"><?= $Page->renderFieldHeader($Page->IDnumeroProcessoPai) ?></div></th>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <th data-name="IDcomissao" class="<?= $Page->IDcomissao->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDcomissao" class="p_be_beneficio_IDcomissao"><?= $Page->renderFieldHeader($Page->IDcomissao) ?></div></th>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <th data-name="IDnomeBenefPF" class="<?= $Page->IDnomeBenefPF->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnomeBenefPF" class="p_be_beneficio_IDnomeBenefPF"><?= $Page->renderFieldHeader($Page->IDnomeBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
        <th data-name="IDinstit_VinculPF" class="<?= $Page->IDinstit_VinculPF->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_VinculPF" class="p_be_beneficio_IDinstit_VinculPF"><?= $Page->renderFieldHeader($Page->IDinstit_VinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <th data-name="IDlocaliz_InstitVinculPF" class="<?= $Page->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDlocaliz_InstitVinculPF" class="p_be_beneficio_IDlocaliz_InstitVinculPF"><?= $Page->renderFieldHeader($Page->IDlocaliz_InstitVinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
        <th data-name="IDinstit_BenefPJ" class="<?= $Page->IDinstit_BenefPJ->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_BenefPJ" class="p_be_beneficio_IDinstit_BenefPJ"><?= $Page->renderFieldHeader($Page->IDinstit_BenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
        <th data-name="IDlocaliz_Instit_BenefPJ" class="<?= $Page->IDlocaliz_Instit_BenefPJ->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDlocaliz_Instit_BenefPJ" class="p_be_beneficio_IDlocaliz_Instit_BenefPJ"><?= $Page->renderFieldHeader($Page->IDlocaliz_Instit_BenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
        <th data-name="IDnomeSolic" class="<?= $Page->IDnomeSolic->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnomeSolic" class="p_be_beneficio_IDnomeSolic"><?= $Page->renderFieldHeader($Page->IDnomeSolic) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
        <th data-name="IDinstit_VinculSolic" class="<?= $Page->IDinstit_VinculSolic->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_VinculSolic" class="p_be_beneficio_IDinstit_VinculSolic"><?= $Page->renderFieldHeader($Page->IDinstit_VinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
        <th data-name="IDlocaliz_InstitVinculSolic" class="<?= $Page->IDlocaliz_InstitVinculSolic->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDlocaliz_InstitVinculSolic" class="p_be_beneficio_IDlocaliz_InstitVinculSolic"><?= $Page->renderFieldHeader($Page->IDlocaliz_InstitVinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <th data-name="IDbenefDeliberacaoTipo" class="<?= $Page->IDbenefDeliberacaoTipo->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefDeliberacaoTipo" class="p_be_beneficio_IDbenefDeliberacaoTipo"><?= $Page->renderFieldHeader($Page->IDbenefDeliberacaoTipo) ?></div></th>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <th data-name="benefDeliberacaoDescricao" class="<?= $Page->benefDeliberacaoDescricao->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefDeliberacaoDescricao" class="p_be_beneficio_benefDeliberacaoDescricao"><?= $Page->renderFieldHeader($Page->benefDeliberacaoDescricao) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <th data-name="IDbenefTipo" class="<?= $Page->IDbenefTipo->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefTipo" class="p_be_beneficio_IDbenefTipo"><?= $Page->renderFieldHeader($Page->IDbenefTipo) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
        <th data-name="IDbenefBolsaCategoria" class="<?= $Page->IDbenefBolsaCategoria->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefBolsaCategoria" class="p_be_beneficio_IDbenefBolsaCategoria"><?= $Page->renderFieldHeader($Page->IDbenefBolsaCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
        <th data-name="IDbenefBolsaNivel" class="<?= $Page->IDbenefBolsaNivel->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefBolsaNivel" class="p_be_beneficio_IDbenefBolsaNivel"><?= $Page->renderFieldHeader($Page->IDbenefBolsaNivel) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
        <th data-name="IDbenefAuxilioCategoria" class="<?= $Page->IDbenefAuxilioCategoria->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefAuxilioCategoria" class="p_be_beneficio_IDbenefAuxilioCategoria"><?= $Page->renderFieldHeader($Page->IDbenefAuxilioCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <th data-name="benefAuxilioNomeEvento" class="<?= $Page->benefAuxilioNomeEvento->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefAuxilioNomeEvento" class="p_be_beneficio_benefAuxilioNomeEvento"><?= $Page->renderFieldHeader($Page->benefAuxilioNomeEvento) ?></div></th>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <th data-name="benefQuantidade" class="<?= $Page->benefQuantidade->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefQuantidade" class="p_be_beneficio_benefQuantidade"><?= $Page->renderFieldHeader($Page->benefQuantidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <th data-name="benefValorMensal" class="<?= $Page->benefValorMensal->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefValorMensal" class="p_be_beneficio_benefValorMensal"><?= $Page->renderFieldHeader($Page->benefValorMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <th data-name="benefComplMensal" class="<?= $Page->benefComplMensal->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefComplMensal" class="p_be_beneficio_benefComplMensal"><?= $Page->renderFieldHeader($Page->benefComplMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <th data-name="benefDuracao" class="<?= $Page->benefDuracao->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefDuracao" class="p_be_beneficio_benefDuracao"><?= $Page->renderFieldHeader($Page->benefDuracao) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
        <th data-name="IDbenefBolsaMoeda" class="<?= $Page->IDbenefBolsaMoeda->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefBolsaMoeda" class="p_be_beneficio_IDbenefBolsaMoeda"><?= $Page->renderFieldHeader($Page->IDbenefBolsaMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <th data-name="benefBolsaMontante" class="<?= $Page->benefBolsaMontante->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefBolsaMontante" class="p_be_beneficio_benefBolsaMontante"><?= $Page->renderFieldHeader($Page->benefBolsaMontante) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
        <th data-name="IDbenefAuxilioMoeda" class="<?= $Page->IDbenefAuxilioMoeda->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefAuxilioMoeda" class="p_be_beneficio_IDbenefAuxilioMoeda"><?= $Page->renderFieldHeader($Page->IDbenefAuxilioMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <th data-name="benefAuxilioMontante" class="<?= $Page->benefAuxilioMontante->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefAuxilioMontante" class="p_be_beneficio_benefAuxilioMontante"><?= $Page->renderFieldHeader($Page->benefAuxilioMontante) ?></div></th>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
        <th data-name="IDnomeOrient" class="<?= $Page->IDnomeOrient->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDnomeOrient" class="p_be_beneficio_IDnomeOrient"><?= $Page->renderFieldHeader($Page->IDnomeOrient) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
        <th data-name="IDinstit_VinculOrient" class="<?= $Page->IDinstit_VinculOrient->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_VinculOrient" class="p_be_beneficio_IDinstit_VinculOrient"><?= $Page->renderFieldHeader($Page->IDinstit_VinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
        <th data-name="IDlocaliz_InstitVinculOrient" class="<?= $Page->IDlocaliz_InstitVinculOrient->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDlocaliz_InstitVinculOrient" class="p_be_beneficio_IDlocaliz_InstitVinculOrient"><?= $Page->renderFieldHeader($Page->IDlocaliz_InstitVinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
        <th data-name="IDbenefViagemOrigem" class="<?= $Page->IDbenefViagemOrigem->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefViagemOrigem" class="p_be_beneficio_IDbenefViagemOrigem"><?= $Page->renderFieldHeader($Page->IDbenefViagemOrigem) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
        <th data-name="IDbenefViagemDestino" class="<?= $Page->IDbenefViagemDestino->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefViagemDestino" class="p_be_beneficio_IDbenefViagemDestino"><?= $Page->renderFieldHeader($Page->IDbenefViagemDestino) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
        <th data-name="IDbenefViagemTipoTrecho" class="<?= $Page->IDbenefViagemTipoTrecho->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefViagemTipoTrecho" class="p_be_beneficio_IDbenefViagemTipoTrecho"><?= $Page->renderFieldHeader($Page->IDbenefViagemTipoTrecho) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
        <th data-name="IDbenefViagemPassagemMoeda" class="<?= $Page->IDbenefViagemPassagemMoeda->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDbenefViagemPassagemMoeda" class="p_be_beneficio_IDbenefViagemPassagemMoeda"><?= $Page->renderFieldHeader($Page->IDbenefViagemPassagemMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <th data-name="benefViagemPassagemValor" class="<?= $Page->benefViagemPassagemValor->headerCellClass() ?>"><div id="elh_p_be_beneficio_benefViagemPassagemValor" class="p_be_beneficio_benefViagemPassagemValor"><?= $Page->renderFieldHeader($Page->benefViagemPassagemValor) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
        <th data-name="IDinstit_Visitada" class="<?= $Page->IDinstit_Visitada->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_Visitada" class="p_be_beneficio_IDinstit_Visitada"><?= $Page->renderFieldHeader($Page->IDinstit_Visitada) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
        <th data-name="IDinstitVisitada_local" class="<?= $Page->IDinstitVisitada_local->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstitVisitada_local" class="p_be_beneficio_IDinstitVisitada_local"><?= $Page->renderFieldHeader($Page->IDinstitVisitada_local) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
        <th data-name="IDinstit_Ministrante" class="<?= $Page->IDinstit_Ministrante->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstit_Ministrante" class="p_be_beneficio_IDinstit_Ministrante"><?= $Page->renderFieldHeader($Page->IDinstit_Ministrante) ?></div></th>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
        <th data-name="IDinstitMinistrante_local" class="<?= $Page->IDinstitMinistrante_local->headerCellClass() ?>"><div id="elh_p_be_beneficio_IDinstitMinistrante_local" class="p_be_beneficio_IDinstitMinistrante_local"><?= $Page->renderFieldHeader($Page->IDinstitMinistrante_local) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody>
<?php
if ($Page->ExportAll && $Page->isExport()) {
    $Page->StopRecord = $Page->TotalRecords;
} else {
    // Set the last record to display
    if ($Page->TotalRecords > $Page->StartRecord + $Page->DisplayRecords - 1) {
        $Page->StopRecord = $Page->StartRecord + $Page->DisplayRecords - 1;
    } else {
        $Page->StopRecord = $Page->TotalRecords;
    }
}
$Page->RecordCount = $Page->StartRecord - 1;
if ($Page->Recordset && !$Page->Recordset->EOF) {
    // Nothing to do
} elseif ($Page->isGridAdd() && !$Page->AllowAddDeleteRow && $Page->StopRecord == 0) {
    $Page->StopRecord = $Page->GridAddRowCount;
}

// Initialize aggregate
$Page->RowType = ROWTYPE_AGGREGATEINIT;
$Page->resetAttributes();
$Page->renderRow();
while ($Page->RecordCount < $Page->StopRecord) {
    $Page->RecordCount++;
    if ($Page->RecordCount >= $Page->StartRecord) {
        $Page->RowCount++;

        // Set up key count
        $Page->KeyCount = $Page->RowIndex;

        // Init row class and style
        $Page->resetAttributes();
        $Page->CssClass = "";
        if ($Page->isGridAdd()) {
            $Page->loadRowValues(); // Load default values
            $Page->OldKey = "";
            $Page->setKey($Page->OldKey);
        } else {
            $Page->loadRowValues($Page->Recordset); // Load row values
            if ($Page->isGridEdit()) {
                $Page->OldKey = $Page->getKey(true); // Get from CurrentValue
                $Page->setKey($Page->OldKey);
            }
        }
        $Page->RowType = ROWTYPE_VIEW; // Render view

        // Set up row attributes
        $Page->RowAttrs->merge([
            "data-rowindex" => $Page->RowCount,
            "id" => "r" . $Page->RowCount . "_p_be_beneficio",
            "data-rowtype" => $Page->RowType,
            "class" => ($Page->RowCount % 2 != 1) ? "ew-table-alt-row" : "",
        ]);
        if ($Page->isAdd() && $Page->RowType == ROWTYPE_ADD || $Page->isEdit() && $Page->RowType == ROWTYPE_EDIT) { // Inline-Add/Edit row
            $Page->RowAttrs->appendClass("table-active");
        }

        // Render row
        $Page->renderRow();

        // Render list options
        $Page->renderListOptions();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->idGeral->Visible) { // idGeral ?>
        <td data-name="idGeral"<?= $Page->idGeral->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_idGeral" class="el_p_be_beneficio_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<?= $Page->idGeral->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_ano" class="el_p_be_beneficio_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->seqAno->Visible) { // seqAno ?>
        <td data-name="seqAno"<?= $Page->seqAno->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_seqAno" class="el_p_be_beneficio_seqAno">
<span<?= $Page->seqAno->viewAttributes() ?>>
<?= $Page->seqAno->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <td data-name="IDnumeroAta"<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroAta" class="el_p_be_beneficio_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<?= $Page->IDnumeroAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <td data-name="pagProcesso"<?= $Page->pagProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_pagProcesso" class="el_p_be_beneficio_pagProcesso">
<span<?= $Page->pagProcesso->viewAttributes() ?>>
<?= $Page->pagProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td data-name="IDnumeroProcesso"<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroProcesso" class="el_p_be_beneficio_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <td data-name="IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroProcessoPai" class="el_p_be_beneficio_IDnumeroProcessoPai">
<span<?= $Page->IDnumeroProcessoPai->viewAttributes() ?>>
<?= $Page->IDnumeroProcessoPai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <td data-name="IDcomissao"<?= $Page->IDcomissao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDcomissao" class="el_p_be_beneficio_IDcomissao">
<span<?= $Page->IDcomissao->viewAttributes() ?>>
<?= $Page->IDcomissao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <td data-name="IDnomeBenefPF"<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeBenefPF" class="el_p_be_beneficio_IDnomeBenefPF">
<span<?= $Page->IDnomeBenefPF->viewAttributes() ?>>
<?= $Page->IDnomeBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
        <td data-name="IDinstit_VinculPF"<?= $Page->IDinstit_VinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculPF" class="el_p_be_beneficio_IDinstit_VinculPF">
<span<?= $Page->IDinstit_VinculPF->viewAttributes() ?>>
<?= $Page->IDinstit_VinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <td data-name="IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculPF" class="el_p_be_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Page->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
        <td data-name="IDinstit_BenefPJ"<?= $Page->IDinstit_BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_BenefPJ" class="el_p_be_beneficio_IDinstit_BenefPJ">
<span<?= $Page->IDinstit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDinstit_BenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
        <td data-name="IDlocaliz_Instit_BenefPJ"<?= $Page->IDlocaliz_Instit_BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_Instit_BenefPJ" class="el_p_be_beneficio_IDlocaliz_Instit_BenefPJ">
<span<?= $Page->IDlocaliz_Instit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDlocaliz_Instit_BenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
        <td data-name="IDnomeSolic"<?= $Page->IDnomeSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeSolic" class="el_p_be_beneficio_IDnomeSolic">
<span<?= $Page->IDnomeSolic->viewAttributes() ?>>
<?= $Page->IDnomeSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
        <td data-name="IDinstit_VinculSolic"<?= $Page->IDinstit_VinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculSolic" class="el_p_be_beneficio_IDinstit_VinculSolic">
<span<?= $Page->IDinstit_VinculSolic->viewAttributes() ?>>
<?= $Page->IDinstit_VinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
        <td data-name="IDlocaliz_InstitVinculSolic"<?= $Page->IDlocaliz_InstitVinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculSolic" class="el_p_be_beneficio_IDlocaliz_InstitVinculSolic">
<span<?= $Page->IDlocaliz_InstitVinculSolic->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <td data-name="IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefDeliberacaoTipo" class="el_p_be_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Page->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <td data-name="benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefDeliberacaoDescricao" class="el_p_be_beneficio_benefDeliberacaoDescricao">
<span<?= $Page->benefDeliberacaoDescricao->viewAttributes() ?>>
<?= $Page->benefDeliberacaoDescricao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <td data-name="IDbenefTipo"<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefTipo" class="el_p_be_beneficio_IDbenefTipo">
<span<?= $Page->IDbenefTipo->viewAttributes() ?>>
<?= $Page->IDbenefTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
        <td data-name="IDbenefBolsaCategoria"<?= $Page->IDbenefBolsaCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaCategoria" class="el_p_be_beneficio_IDbenefBolsaCategoria">
<span<?= $Page->IDbenefBolsaCategoria->viewAttributes() ?>>
<?= $Page->IDbenefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
        <td data-name="IDbenefBolsaNivel"<?= $Page->IDbenefBolsaNivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaNivel" class="el_p_be_beneficio_IDbenefBolsaNivel">
<span<?= $Page->IDbenefBolsaNivel->viewAttributes() ?>>
<?= $Page->IDbenefBolsaNivel->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
        <td data-name="IDbenefAuxilioCategoria"<?= $Page->IDbenefAuxilioCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefAuxilioCategoria" class="el_p_be_beneficio_IDbenefAuxilioCategoria">
<span<?= $Page->IDbenefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <td data-name="benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefAuxilioNomeEvento" class="el_p_be_beneficio_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <td data-name="benefQuantidade"<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefQuantidade" class="el_p_be_beneficio_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <td data-name="benefValorMensal"<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefValorMensal" class="el_p_be_beneficio_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <td data-name="benefComplMensal"<?= $Page->benefComplMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefComplMensal" class="el_p_be_beneficio_benefComplMensal">
<span<?= $Page->benefComplMensal->viewAttributes() ?>>
<?= $Page->benefComplMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <td data-name="benefDuracao"<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefDuracao" class="el_p_be_beneficio_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
        <td data-name="IDbenefBolsaMoeda"<?= $Page->IDbenefBolsaMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaMoeda" class="el_p_be_beneficio_IDbenefBolsaMoeda">
<span<?= $Page->IDbenefBolsaMoeda->viewAttributes() ?>>
<?= $Page->IDbenefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <td data-name="benefBolsaMontante"<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefBolsaMontante" class="el_p_be_beneficio_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
        <td data-name="IDbenefAuxilioMoeda"<?= $Page->IDbenefAuxilioMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefAuxilioMoeda" class="el_p_be_beneficio_IDbenefAuxilioMoeda">
<span<?= $Page->IDbenefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <td data-name="benefAuxilioMontante"<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefAuxilioMontante" class="el_p_be_beneficio_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
        <td data-name="IDnomeOrient"<?= $Page->IDnomeOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeOrient" class="el_p_be_beneficio_IDnomeOrient">
<span<?= $Page->IDnomeOrient->viewAttributes() ?>>
<?= $Page->IDnomeOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
        <td data-name="IDinstit_VinculOrient"<?= $Page->IDinstit_VinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculOrient" class="el_p_be_beneficio_IDinstit_VinculOrient">
<span<?= $Page->IDinstit_VinculOrient->viewAttributes() ?>>
<?= $Page->IDinstit_VinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
        <td data-name="IDlocaliz_InstitVinculOrient"<?= $Page->IDlocaliz_InstitVinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculOrient" class="el_p_be_beneficio_IDlocaliz_InstitVinculOrient">
<span<?= $Page->IDlocaliz_InstitVinculOrient->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
        <td data-name="IDbenefViagemOrigem"<?= $Page->IDbenefViagemOrigem->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemOrigem" class="el_p_be_beneficio_IDbenefViagemOrigem">
<span<?= $Page->IDbenefViagemOrigem->viewAttributes() ?>>
<?= $Page->IDbenefViagemOrigem->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
        <td data-name="IDbenefViagemDestino"<?= $Page->IDbenefViagemDestino->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemDestino" class="el_p_be_beneficio_IDbenefViagemDestino">
<span<?= $Page->IDbenefViagemDestino->viewAttributes() ?>>
<?= $Page->IDbenefViagemDestino->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
        <td data-name="IDbenefViagemTipoTrecho"<?= $Page->IDbenefViagemTipoTrecho->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemTipoTrecho" class="el_p_be_beneficio_IDbenefViagemTipoTrecho">
<span<?= $Page->IDbenefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->IDbenefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
        <td data-name="IDbenefViagemPassagemMoeda"<?= $Page->IDbenefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemPassagemMoeda" class="el_p_be_beneficio_IDbenefViagemPassagemMoeda">
<span<?= $Page->IDbenefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->IDbenefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <td data-name="benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefViagemPassagemValor" class="el_p_be_beneficio_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
        <td data-name="IDinstit_Visitada"<?= $Page->IDinstit_Visitada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_Visitada" class="el_p_be_beneficio_IDinstit_Visitada">
<span<?= $Page->IDinstit_Visitada->viewAttributes() ?>>
<?= $Page->IDinstit_Visitada->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
        <td data-name="IDinstitVisitada_local"<?= $Page->IDinstitVisitada_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstitVisitada_local" class="el_p_be_beneficio_IDinstitVisitada_local">
<span<?= $Page->IDinstitVisitada_local->viewAttributes() ?>>
<?= $Page->IDinstitVisitada_local->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
        <td data-name="IDinstit_Ministrante"<?= $Page->IDinstit_Ministrante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_Ministrante" class="el_p_be_beneficio_IDinstit_Ministrante">
<span<?= $Page->IDinstit_Ministrante->viewAttributes() ?>>
<?= $Page->IDinstit_Ministrante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
        <td data-name="IDinstitMinistrante_local"<?= $Page->IDinstitMinistrante_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstitMinistrante_local" class="el_p_be_beneficio_IDinstitMinistrante_local">
<span<?= $Page->IDinstitMinistrante_local->viewAttributes() ?>>
<?= $Page->IDinstitMinistrante_local->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    }
    if (!$Page->isGridAdd()) {
        $Page->Recordset->moveNext();
    }
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$Page->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php
// Close recordset
if ($Page->Recordset) {
    $Page->Recordset->close();
}
?>
<?php if (!$Page->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$Page->isGridAdd()) { ?>
<form name="ew-pager-form" class="ew-form ew-pager-form" action="<?= CurrentPageUrl(false) ?>">
<?= $Page->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body", "bottom") ?>
</div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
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
    //$("a").prop("href", "admin")
});
</script>
<?php } ?>
