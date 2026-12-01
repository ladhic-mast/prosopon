<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeVBeneficioSemidList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_v_beneficio_semid: currentTable } });
var currentForm, currentPageID;
var fp_be_v_beneficio_semidlist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_v_beneficio_semidlist = new ew.Form("fp_be_v_beneficio_semidlist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_v_beneficio_semidlist;
    fp_be_v_beneficio_semidlist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_v_beneficio_semidlist");
});
var fp_be_v_beneficio_semidsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_v_beneficio_semidsrch = new ew.Form("fp_be_v_beneficio_semidsrch", "list");
    currentSearchForm = fp_be_v_beneficio_semidsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_v_beneficio_semidsrch.addFields([
        ["idGeral", [ew.Validators.integer], fields.idGeral.isInvalid],
        ["ano", [ew.Validators.integer], fields.ano.isInvalid],
        ["seqAno", [ew.Validators.integer], fields.seqAno.isInvalid],
        ["numeroAta", [], fields.numeroAta.isInvalid],
        ["pagProcesso", [ew.Validators.integer], fields.pagProcesso.isInvalid],
        ["numeroProcesso", [], fields.numeroProcesso.isInvalid],
        ["IDnumeroProcessoPai", [], fields.IDnumeroProcessoPai.isInvalid],
        ["comissaoPadrao", [], fields.comissaoPadrao.isInvalid],
        ["setor", [], fields.setor.isInvalid],
        ["nmBenefPF", [], fields.nmBenefPF.isInvalid],
        ["nmLocalBenefPF", [], fields.nmLocalBenefPF.isInvalid],
        ["nmLocalBenefPJ", [], fields.nmLocalBenefPJ.isInvalid],
        ["nmSolic", [], fields.nmSolic.isInvalid],
        ["nmLocalSolic", [], fields.nmLocalSolic.isInvalid],
        ["benefDeliberacaoTipo", [], fields.benefDeliberacaoTipo.isInvalid],
        ["benefDeliberacaoDescricao", [], fields.benefDeliberacaoDescricao.isInvalid],
        ["beneTipo", [], fields.beneTipo.isInvalid],
        ["benefBolsaCategoria", [], fields.benefBolsaCategoria.isInvalid],
        ["benefBolsaNivel", [], fields.benefBolsaNivel.isInvalid],
        ["benefAuxilioCategoria", [], fields.benefAuxilioCategoria.isInvalid],
        ["benefAuxilioNomeEvento", [], fields.benefAuxilioNomeEvento.isInvalid],
        ["benefQuantidade", [], fields.benefQuantidade.isInvalid],
        ["benefValorMensal", [], fields.benefValorMensal.isInvalid],
        ["benefComplMensal", [], fields.benefComplMensal.isInvalid],
        ["benefDuracao", [], fields.benefDuracao.isInvalid],
        ["benefBolsaMoeda", [], fields.benefBolsaMoeda.isInvalid],
        ["benefBolsaMontante", [], fields.benefBolsaMontante.isInvalid],
        ["benefAuxilioMoeda", [], fields.benefAuxilioMoeda.isInvalid],
        ["benefAuxilioMontante", [], fields.benefAuxilioMontante.isInvalid],
        ["nmOrient", [], fields.nmOrient.isInvalid],
        ["nmLocalOrient", [], fields.nmLocalOrient.isInvalid],
        ["benefViagemOrigem", [], fields.benefViagemOrigem.isInvalid],
        ["benefViagemDestino", [], fields.benefViagemDestino.isInvalid],
        ["benefViagemTipoTrecho", [], fields.benefViagemTipoTrecho.isInvalid],
        ["benefViagemPassagemMoeda", [], fields.benefViagemPassagemMoeda.isInvalid],
        ["benefViagemPassagemValor", [], fields.benefViagemPassagemValor.isInvalid],
        ["institVisitada_local", [], fields.institVisitada_local.isInvalid],
        ["institMinistrante_local", [], fields.institMinistrante_local.isInvalid]
    ]);

    // Validate form
    fp_be_v_beneficio_semidsrch.validate = function () {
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
    fp_be_v_beneficio_semidsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_v_beneficio_semidsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_be_v_beneficio_semidsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_v_beneficio_semidsrch");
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
<form name="fp_be_v_beneficio_semidsrch" id="fp_be_v_beneficio_semidsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_v_beneficio_semidsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_v_beneficio_semid">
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
        <div id="el_p_be_v_beneficio_semid_idGeral" class="ew-search-field">
<input type="<?= $Page->idGeral->getInputTextType() ?>" name="x_idGeral" id="x_idGeral" data-table="p_be_v_beneficio_semid" data-field="x_idGeral" value="<?= $Page->idGeral->EditValue ?>"<?= $Page->idGeral->editAttributes() ?>>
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
        <div id="el_p_be_v_beneficio_semid_ano" class="ew-search-field">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_be_v_beneficio_semid" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30"<?= $Page->ano->editAttributes() ?>>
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
        <div id="el_p_be_v_beneficio_semid_seqAno" class="ew-search-field">
<input type="<?= $Page->seqAno->getInputTextType() ?>" name="x_seqAno" id="x_seqAno" data-table="p_be_v_beneficio_semid" data-field="x_seqAno" value="<?= $Page->seqAno->EditValue ?>" size="30"<?= $Page->seqAno->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->seqAno->getErrorMessage(false) ?></div>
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
        <div id="el_p_be_v_beneficio_semid_pagProcesso" class="ew-search-field">
<input type="<?= $Page->pagProcesso->getInputTextType() ?>" name="x_pagProcesso" id="x_pagProcesso" data-table="p_be_v_beneficio_semid" data-field="x_pagProcesso" value="<?= $Page->pagProcesso->EditValue ?>" size="30"<?= $Page->pagProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->pagProcesso->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_be_v_beneficio_semidsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_be_v_beneficio_semidsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_be_v_beneficio_semidsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_be_v_beneficio_semidsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_v_beneficio_semid">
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
<form name="fp_be_v_beneficio_semidlist" id="fp_be_v_beneficio_semidlist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_v_beneficio_semid">
<div id="gmp_p_be_v_beneficio_semid" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_v_beneficio_semidlist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="idGeral" class="<?= $Page->idGeral->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_idGeral" class="p_be_v_beneficio_semid_idGeral"><?= $Page->renderFieldHeader($Page->idGeral) ?></div></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Page->ano->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_ano" class="p_be_v_beneficio_semid_ano"><?= $Page->renderFieldHeader($Page->ano) ?></div></th>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
        <th data-name="seqAno" class="<?= $Page->seqAno->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_seqAno" class="p_be_v_beneficio_semid_seqAno"><?= $Page->renderFieldHeader($Page->seqAno) ?></div></th>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <th data-name="numeroAta" class="<?= $Page->numeroAta->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_numeroAta" class="p_be_v_beneficio_semid_numeroAta"><?= $Page->renderFieldHeader($Page->numeroAta) ?></div></th>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <th data-name="pagProcesso" class="<?= $Page->pagProcesso->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_pagProcesso" class="p_be_v_beneficio_semid_pagProcesso"><?= $Page->renderFieldHeader($Page->pagProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <th data-name="numeroProcesso" class="<?= $Page->numeroProcesso->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_numeroProcesso" class="p_be_v_beneficio_semid_numeroProcesso"><?= $Page->renderFieldHeader($Page->numeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <th data-name="IDnumeroProcessoPai" class="<?= $Page->IDnumeroProcessoPai->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_IDnumeroProcessoPai" class="p_be_v_beneficio_semid_IDnumeroProcessoPai"><?= $Page->renderFieldHeader($Page->IDnumeroProcessoPai) ?></div></th>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
        <th data-name="comissaoPadrao" class="<?= $Page->comissaoPadrao->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_comissaoPadrao" class="p_be_v_beneficio_semid_comissaoPadrao"><?= $Page->renderFieldHeader($Page->comissaoPadrao) ?></div></th>
<?php } ?>
<?php if ($Page->setor->Visible) { // setor ?>
        <th data-name="setor" class="<?= $Page->setor->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_setor" class="p_be_v_beneficio_semid_setor"><?= $Page->renderFieldHeader($Page->setor) ?></div></th>
<?php } ?>
<?php if ($Page->nmBenefPF->Visible) { // nmBenefPF ?>
        <th data-name="nmBenefPF" class="<?= $Page->nmBenefPF->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmBenefPF" class="p_be_v_beneficio_semid_nmBenefPF"><?= $Page->renderFieldHeader($Page->nmBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocalBenefPF->Visible) { // nmLocalBenefPF ?>
        <th data-name="nmLocalBenefPF" class="<?= $Page->nmLocalBenefPF->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmLocalBenefPF" class="p_be_v_beneficio_semid_nmLocalBenefPF"><?= $Page->renderFieldHeader($Page->nmLocalBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocalBenefPJ->Visible) { // nmLocalBenefPJ ?>
        <th data-name="nmLocalBenefPJ" class="<?= $Page->nmLocalBenefPJ->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmLocalBenefPJ" class="p_be_v_beneficio_semid_nmLocalBenefPJ"><?= $Page->renderFieldHeader($Page->nmLocalBenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->nmSolic->Visible) { // nmSolic ?>
        <th data-name="nmSolic" class="<?= $Page->nmSolic->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmSolic" class="p_be_v_beneficio_semid_nmSolic"><?= $Page->renderFieldHeader($Page->nmSolic) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocalSolic->Visible) { // nmLocalSolic ?>
        <th data-name="nmLocalSolic" class="<?= $Page->nmLocalSolic->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmLocalSolic" class="p_be_v_beneficio_semid_nmLocalSolic"><?= $Page->renderFieldHeader($Page->nmLocalSolic) ?></div></th>
<?php } ?>
<?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
        <th data-name="benefDeliberacaoTipo" class="<?= $Page->benefDeliberacaoTipo->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefDeliberacaoTipo" class="p_be_v_beneficio_semid_benefDeliberacaoTipo"><?= $Page->renderFieldHeader($Page->benefDeliberacaoTipo) ?></div></th>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <th data-name="benefDeliberacaoDescricao" class="<?= $Page->benefDeliberacaoDescricao->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefDeliberacaoDescricao" class="p_be_v_beneficio_semid_benefDeliberacaoDescricao"><?= $Page->renderFieldHeader($Page->benefDeliberacaoDescricao) ?></div></th>
<?php } ?>
<?php if ($Page->beneTipo->Visible) { // beneTipo ?>
        <th data-name="beneTipo" class="<?= $Page->beneTipo->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_beneTipo" class="p_be_v_beneficio_semid_beneTipo"><?= $Page->renderFieldHeader($Page->beneTipo) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
        <th data-name="benefBolsaCategoria" class="<?= $Page->benefBolsaCategoria->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefBolsaCategoria" class="p_be_v_beneficio_semid_benefBolsaCategoria"><?= $Page->renderFieldHeader($Page->benefBolsaCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
        <th data-name="benefBolsaNivel" class="<?= $Page->benefBolsaNivel->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefBolsaNivel" class="p_be_v_beneficio_semid_benefBolsaNivel"><?= $Page->renderFieldHeader($Page->benefBolsaNivel) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
        <th data-name="benefAuxilioCategoria" class="<?= $Page->benefAuxilioCategoria->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefAuxilioCategoria" class="p_be_v_beneficio_semid_benefAuxilioCategoria"><?= $Page->renderFieldHeader($Page->benefAuxilioCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <th data-name="benefAuxilioNomeEvento" class="<?= $Page->benefAuxilioNomeEvento->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefAuxilioNomeEvento" class="p_be_v_beneficio_semid_benefAuxilioNomeEvento"><?= $Page->renderFieldHeader($Page->benefAuxilioNomeEvento) ?></div></th>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <th data-name="benefQuantidade" class="<?= $Page->benefQuantidade->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefQuantidade" class="p_be_v_beneficio_semid_benefQuantidade"><?= $Page->renderFieldHeader($Page->benefQuantidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <th data-name="benefValorMensal" class="<?= $Page->benefValorMensal->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefValorMensal" class="p_be_v_beneficio_semid_benefValorMensal"><?= $Page->renderFieldHeader($Page->benefValorMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <th data-name="benefComplMensal" class="<?= $Page->benefComplMensal->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefComplMensal" class="p_be_v_beneficio_semid_benefComplMensal"><?= $Page->renderFieldHeader($Page->benefComplMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <th data-name="benefDuracao" class="<?= $Page->benefDuracao->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefDuracao" class="p_be_v_beneficio_semid_benefDuracao"><?= $Page->renderFieldHeader($Page->benefDuracao) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
        <th data-name="benefBolsaMoeda" class="<?= $Page->benefBolsaMoeda->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefBolsaMoeda" class="p_be_v_beneficio_semid_benefBolsaMoeda"><?= $Page->renderFieldHeader($Page->benefBolsaMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <th data-name="benefBolsaMontante" class="<?= $Page->benefBolsaMontante->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefBolsaMontante" class="p_be_v_beneficio_semid_benefBolsaMontante"><?= $Page->renderFieldHeader($Page->benefBolsaMontante) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
        <th data-name="benefAuxilioMoeda" class="<?= $Page->benefAuxilioMoeda->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefAuxilioMoeda" class="p_be_v_beneficio_semid_benefAuxilioMoeda"><?= $Page->renderFieldHeader($Page->benefAuxilioMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <th data-name="benefAuxilioMontante" class="<?= $Page->benefAuxilioMontante->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefAuxilioMontante" class="p_be_v_beneficio_semid_benefAuxilioMontante"><?= $Page->renderFieldHeader($Page->benefAuxilioMontante) ?></div></th>
<?php } ?>
<?php if ($Page->nmOrient->Visible) { // nmOrient ?>
        <th data-name="nmOrient" class="<?= $Page->nmOrient->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmOrient" class="p_be_v_beneficio_semid_nmOrient"><?= $Page->renderFieldHeader($Page->nmOrient) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocalOrient->Visible) { // nmLocalOrient ?>
        <th data-name="nmLocalOrient" class="<?= $Page->nmLocalOrient->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_nmLocalOrient" class="p_be_v_beneficio_semid_nmLocalOrient"><?= $Page->renderFieldHeader($Page->nmLocalOrient) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemOrigem->Visible) { // benefViagemOrigem ?>
        <th data-name="benefViagemOrigem" class="<?= $Page->benefViagemOrigem->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefViagemOrigem" class="p_be_v_beneficio_semid_benefViagemOrigem"><?= $Page->renderFieldHeader($Page->benefViagemOrigem) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestino->Visible) { // benefViagemDestino ?>
        <th data-name="benefViagemDestino" class="<?= $Page->benefViagemDestino->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefViagemDestino" class="p_be_v_beneficio_semid_benefViagemDestino"><?= $Page->renderFieldHeader($Page->benefViagemDestino) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
        <th data-name="benefViagemTipoTrecho" class="<?= $Page->benefViagemTipoTrecho->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefViagemTipoTrecho" class="p_be_v_beneficio_semid_benefViagemTipoTrecho"><?= $Page->renderFieldHeader($Page->benefViagemTipoTrecho) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
        <th data-name="benefViagemPassagemMoeda" class="<?= $Page->benefViagemPassagemMoeda->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefViagemPassagemMoeda" class="p_be_v_beneficio_semid_benefViagemPassagemMoeda"><?= $Page->renderFieldHeader($Page->benefViagemPassagemMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <th data-name="benefViagemPassagemValor" class="<?= $Page->benefViagemPassagemValor->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_benefViagemPassagemValor" class="p_be_v_beneficio_semid_benefViagemPassagemValor"><?= $Page->renderFieldHeader($Page->benefViagemPassagemValor) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitada_local->Visible) { // institVisitada_local ?>
        <th data-name="institVisitada_local" class="<?= $Page->institVisitada_local->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_institVisitada_local" class="p_be_v_beneficio_semid_institVisitada_local"><?= $Page->renderFieldHeader($Page->institVisitada_local) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistrante_local->Visible) { // institMinistrante_local ?>
        <th data-name="institMinistrante_local" class="<?= $Page->institMinistrante_local->headerCellClass() ?>"><div id="elh_p_be_v_beneficio_semid_institMinistrante_local" class="p_be_v_beneficio_semid_institMinistrante_local"><?= $Page->renderFieldHeader($Page->institMinistrante_local) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_v_beneficio_semid",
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
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_idGeral" class="el_p_be_v_beneficio_semid_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<?= $Page->idGeral->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_ano" class="el_p_be_v_beneficio_semid_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->seqAno->Visible) { // seqAno ?>
        <td data-name="seqAno"<?= $Page->seqAno->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_seqAno" class="el_p_be_v_beneficio_semid_seqAno">
<span<?= $Page->seqAno->viewAttributes() ?>>
<?= $Page->seqAno->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <td data-name="numeroAta"<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_numeroAta" class="el_p_be_v_beneficio_semid_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<?= $Page->numeroAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <td data-name="pagProcesso"<?= $Page->pagProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_pagProcesso" class="el_p_be_v_beneficio_semid_pagProcesso">
<span<?= $Page->pagProcesso->viewAttributes() ?>>
<?= $Page->pagProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <td data-name="numeroProcesso"<?= $Page->numeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_numeroProcesso" class="el_p_be_v_beneficio_semid_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<?= $Page->numeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <td data-name="IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_IDnumeroProcessoPai" class="el_p_be_v_beneficio_semid_IDnumeroProcessoPai">
<span<?= $Page->IDnumeroProcessoPai->viewAttributes() ?>>
<?= $Page->IDnumeroProcessoPai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
        <td data-name="comissaoPadrao"<?= $Page->comissaoPadrao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_comissaoPadrao" class="el_p_be_v_beneficio_semid_comissaoPadrao">
<span<?= $Page->comissaoPadrao->viewAttributes() ?>>
<?= $Page->comissaoPadrao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->setor->Visible) { // setor ?>
        <td data-name="setor"<?= $Page->setor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_setor" class="el_p_be_v_beneficio_semid_setor">
<span<?= $Page->setor->viewAttributes() ?>>
<?= $Page->setor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmBenefPF->Visible) { // nmBenefPF ?>
        <td data-name="nmBenefPF"<?= $Page->nmBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmBenefPF" class="el_p_be_v_beneficio_semid_nmBenefPF">
<span<?= $Page->nmBenefPF->viewAttributes() ?>>
<?= $Page->nmBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocalBenefPF->Visible) { // nmLocalBenefPF ?>
        <td data-name="nmLocalBenefPF"<?= $Page->nmLocalBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmLocalBenefPF" class="el_p_be_v_beneficio_semid_nmLocalBenefPF">
<span<?= $Page->nmLocalBenefPF->viewAttributes() ?>>
<?= $Page->nmLocalBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocalBenefPJ->Visible) { // nmLocalBenefPJ ?>
        <td data-name="nmLocalBenefPJ"<?= $Page->nmLocalBenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmLocalBenefPJ" class="el_p_be_v_beneficio_semid_nmLocalBenefPJ">
<span<?= $Page->nmLocalBenefPJ->viewAttributes() ?>>
<?= $Page->nmLocalBenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmSolic->Visible) { // nmSolic ?>
        <td data-name="nmSolic"<?= $Page->nmSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmSolic" class="el_p_be_v_beneficio_semid_nmSolic">
<span<?= $Page->nmSolic->viewAttributes() ?>>
<?= $Page->nmSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocalSolic->Visible) { // nmLocalSolic ?>
        <td data-name="nmLocalSolic"<?= $Page->nmLocalSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmLocalSolic" class="el_p_be_v_beneficio_semid_nmLocalSolic">
<span<?= $Page->nmLocalSolic->viewAttributes() ?>>
<?= $Page->nmLocalSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
        <td data-name="benefDeliberacaoTipo"<?= $Page->benefDeliberacaoTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefDeliberacaoTipo" class="el_p_be_v_beneficio_semid_benefDeliberacaoTipo">
<span<?= $Page->benefDeliberacaoTipo->viewAttributes() ?>>
<?= $Page->benefDeliberacaoTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <td data-name="benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefDeliberacaoDescricao" class="el_p_be_v_beneficio_semid_benefDeliberacaoDescricao">
<span<?= $Page->benefDeliberacaoDescricao->viewAttributes() ?>>
<?= $Page->benefDeliberacaoDescricao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->beneTipo->Visible) { // beneTipo ?>
        <td data-name="beneTipo"<?= $Page->beneTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_beneTipo" class="el_p_be_v_beneficio_semid_beneTipo">
<span<?= $Page->beneTipo->viewAttributes() ?>>
<?= $Page->beneTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
        <td data-name="benefBolsaCategoria"<?= $Page->benefBolsaCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefBolsaCategoria" class="el_p_be_v_beneficio_semid_benefBolsaCategoria">
<span<?= $Page->benefBolsaCategoria->viewAttributes() ?>>
<?= $Page->benefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
        <td data-name="benefBolsaNivel"<?= $Page->benefBolsaNivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefBolsaNivel" class="el_p_be_v_beneficio_semid_benefBolsaNivel">
<span<?= $Page->benefBolsaNivel->viewAttributes() ?>>
<?= $Page->benefBolsaNivel->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
        <td data-name="benefAuxilioCategoria"<?= $Page->benefAuxilioCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefAuxilioCategoria" class="el_p_be_v_beneficio_semid_benefAuxilioCategoria">
<span<?= $Page->benefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->benefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <td data-name="benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefAuxilioNomeEvento" class="el_p_be_v_beneficio_semid_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <td data-name="benefQuantidade"<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefQuantidade" class="el_p_be_v_beneficio_semid_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <td data-name="benefValorMensal"<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefValorMensal" class="el_p_be_v_beneficio_semid_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <td data-name="benefComplMensal"<?= $Page->benefComplMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefComplMensal" class="el_p_be_v_beneficio_semid_benefComplMensal">
<span<?= $Page->benefComplMensal->viewAttributes() ?>>
<?= $Page->benefComplMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <td data-name="benefDuracao"<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefDuracao" class="el_p_be_v_beneficio_semid_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
        <td data-name="benefBolsaMoeda"<?= $Page->benefBolsaMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefBolsaMoeda" class="el_p_be_v_beneficio_semid_benefBolsaMoeda">
<span<?= $Page->benefBolsaMoeda->viewAttributes() ?>>
<?= $Page->benefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <td data-name="benefBolsaMontante"<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefBolsaMontante" class="el_p_be_v_beneficio_semid_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
        <td data-name="benefAuxilioMoeda"<?= $Page->benefAuxilioMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefAuxilioMoeda" class="el_p_be_v_beneficio_semid_benefAuxilioMoeda">
<span<?= $Page->benefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->benefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <td data-name="benefAuxilioMontante"<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefAuxilioMontante" class="el_p_be_v_beneficio_semid_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmOrient->Visible) { // nmOrient ?>
        <td data-name="nmOrient"<?= $Page->nmOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmOrient" class="el_p_be_v_beneficio_semid_nmOrient">
<span<?= $Page->nmOrient->viewAttributes() ?>>
<?= $Page->nmOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocalOrient->Visible) { // nmLocalOrient ?>
        <td data-name="nmLocalOrient"<?= $Page->nmLocalOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_nmLocalOrient" class="el_p_be_v_beneficio_semid_nmLocalOrient">
<span<?= $Page->nmLocalOrient->viewAttributes() ?>>
<?= $Page->nmLocalOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemOrigem->Visible) { // benefViagemOrigem ?>
        <td data-name="benefViagemOrigem"<?= $Page->benefViagemOrigem->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefViagemOrigem" class="el_p_be_v_beneficio_semid_benefViagemOrigem">
<span<?= $Page->benefViagemOrigem->viewAttributes() ?>>
<?= $Page->benefViagemOrigem->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestino->Visible) { // benefViagemDestino ?>
        <td data-name="benefViagemDestino"<?= $Page->benefViagemDestino->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefViagemDestino" class="el_p_be_v_beneficio_semid_benefViagemDestino">
<span<?= $Page->benefViagemDestino->viewAttributes() ?>>
<?= $Page->benefViagemDestino->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
        <td data-name="benefViagemTipoTrecho"<?= $Page->benefViagemTipoTrecho->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefViagemTipoTrecho" class="el_p_be_v_beneficio_semid_benefViagemTipoTrecho">
<span<?= $Page->benefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->benefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
        <td data-name="benefViagemPassagemMoeda"<?= $Page->benefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefViagemPassagemMoeda" class="el_p_be_v_beneficio_semid_benefViagemPassagemMoeda">
<span<?= $Page->benefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->benefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <td data-name="benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_benefViagemPassagemValor" class="el_p_be_v_beneficio_semid_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitada_local->Visible) { // institVisitada_local ?>
        <td data-name="institVisitada_local"<?= $Page->institVisitada_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_institVisitada_local" class="el_p_be_v_beneficio_semid_institVisitada_local">
<span<?= $Page->institVisitada_local->viewAttributes() ?>>
<?= $Page->institVisitada_local->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistrante_local->Visible) { // institMinistrante_local ?>
        <td data-name="institMinistrante_local"<?= $Page->institMinistrante_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_beneficio_semid_institMinistrante_local" class="el_p_be_v_beneficio_semid_institMinistrante_local">
<span<?= $Page->institMinistrante_local->viewAttributes() ?>>
<?= $Page->institMinistrante_local->getViewValue() ?></span>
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
    ew.addEventHandlers("p_be_v_beneficio_semid");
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
