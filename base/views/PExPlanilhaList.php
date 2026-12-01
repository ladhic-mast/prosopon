<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PExPlanilhaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ex_planilha: currentTable } });
var currentForm, currentPageID;
var fp_ex_planilhalist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ex_planilhalist = new ew.Form("fp_ex_planilhalist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_ex_planilhalist;
    fp_ex_planilhalist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_ex_planilhalist");
});
var fp_ex_planilhasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_ex_planilhasrch = new ew.Form("fp_ex_planilhasrch", "list");
    currentSearchForm = fp_ex_planilhasrch;

    // Dynamic selection lists

    // Filters
    fp_ex_planilhasrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_ex_planilhasrch");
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
<form name="fp_ex_planilhasrch" id="fp_ex_planilhasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_ex_planilhasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_ex_planilha">
<div class="ew-extended-search container-fluid">
<div class="row mb-0">
    <div class="col-sm-auto px-0 pe-sm-2">
        <div class="ew-basic-search input-group">
            <input type="search" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control ew-basic-search-keyword" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>">
            <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" class="ew-basic-search-type" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
            <button type="button" data-bs-toggle="dropdown" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false">
                <span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_ex_planilhasrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_ex_planilhasrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_ex_planilhasrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_ex_planilhasrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_ex_planilha">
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
<form name="fp_ex_planilhalist" id="fp_ex_planilhalist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ex_planilha">
<div id="gmp_p_ex_planilha" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_ex_planilhalist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="idGeral" class="<?= $Page->idGeral->headerCellClass() ?>"><div id="elh_p_ex_planilha_idGeral" class="p_ex_planilha_idGeral"><?= $Page->renderFieldHeader($Page->idGeral) ?></div></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Page->ano->headerCellClass() ?>"><div id="elh_p_ex_planilha_ano" class="p_ex_planilha_ano"><?= $Page->renderFieldHeader($Page->ano) ?></div></th>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
        <th data-name="seqAno" class="<?= $Page->seqAno->headerCellClass() ?>"><div id="elh_p_ex_planilha_seqAno" class="p_ex_planilha_seqAno"><?= $Page->renderFieldHeader($Page->seqAno) ?></div></th>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <th data-name="numeroAta" class="<?= $Page->numeroAta->headerCellClass() ?>"><div id="elh_p_ex_planilha_numeroAta" class="p_ex_planilha_numeroAta"><?= $Page->renderFieldHeader($Page->numeroAta) ?></div></th>
<?php } ?>
<?php if ($Page->dataAta->Visible) { // dataAta ?>
        <th data-name="dataAta" class="<?= $Page->dataAta->headerCellClass() ?>"><div id="elh_p_ex_planilha_dataAta" class="p_ex_planilha_dataAta"><?= $Page->renderFieldHeader($Page->dataAta) ?></div></th>
<?php } ?>
<?php if ($Page->paginaProcesso->Visible) { // paginaProcesso ?>
        <th data-name="paginaProcesso" class="<?= $Page->paginaProcesso->headerCellClass() ?>"><div id="elh_p_ex_planilha_paginaProcesso" class="p_ex_planilha_paginaProcesso"><?= $Page->renderFieldHeader($Page->paginaProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <th data-name="numeroProcesso" class="<?= $Page->numeroProcesso->headerCellClass() ?>"><div id="elh_p_ex_planilha_numeroProcesso" class="p_ex_planilha_numeroProcesso"><?= $Page->renderFieldHeader($Page->numeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->processoPai->Visible) { // processoPai ?>
        <th data-name="processoPai" class="<?= $Page->processoPai->headerCellClass() ?>"><div id="elh_p_ex_planilha_processoPai" class="p_ex_planilha_processoPai"><?= $Page->renderFieldHeader($Page->processoPai) ?></div></th>
<?php } ?>
<?php if ($Page->comissao->Visible) { // comissao ?>
        <th data-name="comissao" class="<?= $Page->comissao->headerCellClass() ?>"><div id="elh_p_ex_planilha_comissao" class="p_ex_planilha_comissao"><?= $Page->renderFieldHeader($Page->comissao) ?></div></th>
<?php } ?>
<?php if ($Page->setor->Visible) { // setor ?>
        <th data-name="setor" class="<?= $Page->setor->headerCellClass() ?>"><div id="elh_p_ex_planilha_setor" class="p_ex_planilha_setor"><?= $Page->renderFieldHeader($Page->setor) ?></div></th>
<?php } ?>
<?php if ($Page->nomeBenefPF->Visible) { // nomeBenefPF ?>
        <th data-name="nomeBenefPF" class="<?= $Page->nomeBenefPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_nomeBenefPF" class="p_ex_planilha_nomeBenefPF"><?= $Page->renderFieldHeader($Page->nomeBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->sexoBenefPF->Visible) { // sexoBenefPF ?>
        <th data-name="sexoBenefPF" class="<?= $Page->sexoBenefPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_sexoBenefPF" class="p_ex_planilha_sexoBenefPF"><?= $Page->renderFieldHeader($Page->sexoBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->institN1VinculPF->Visible) { // institN1VinculPF ?>
        <th data-name="institN1VinculPF" class="<?= $Page->institN1VinculPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1VinculPF" class="p_ex_planilha_institN1VinculPF"><?= $Page->renderFieldHeader($Page->institN1VinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->institN2VinculPF->Visible) { // institN2VinculPF ?>
        <th data-name="institN2VinculPF" class="<?= $Page->institN2VinculPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2VinculPF" class="p_ex_planilha_institN2VinculPF"><?= $Page->renderFieldHeader($Page->institN2VinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->institN3VinculPF->Visible) { // institN3VinculPF ?>
        <th data-name="institN3VinculPF" class="<?= $Page->institN3VinculPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3VinculPF" class="p_ex_planilha_institN3VinculPF"><?= $Page->renderFieldHeader($Page->institN3VinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculPF->Visible) { // localizBrasilInstitVinculPF ?>
        <th data-name="localizBrasilInstitVinculPF" class="<?= $Page->localizBrasilInstitVinculPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizBrasilInstitVinculPF" class="p_ex_planilha_localizBrasilInstitVinculPF"><?= $Page->renderFieldHeader($Page->localizBrasilInstitVinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->localizExtInstitVinculPF->Visible) { // localizExtInstitVinculPF ?>
        <th data-name="localizExtInstitVinculPF" class="<?= $Page->localizExtInstitVinculPF->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizExtInstitVinculPF" class="p_ex_planilha_localizExtInstitVinculPF"><?= $Page->renderFieldHeader($Page->localizExtInstitVinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->institN1BenefPJ->Visible) { // institN1BenefPJ ?>
        <th data-name="institN1BenefPJ" class="<?= $Page->institN1BenefPJ->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1BenefPJ" class="p_ex_planilha_institN1BenefPJ"><?= $Page->renderFieldHeader($Page->institN1BenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->institN2BenefPJ->Visible) { // institN2BenefPJ ?>
        <th data-name="institN2BenefPJ" class="<?= $Page->institN2BenefPJ->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2BenefPJ" class="p_ex_planilha_institN2BenefPJ"><?= $Page->renderFieldHeader($Page->institN2BenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->institN3BenefPJ->Visible) { // institN3BenefPJ ?>
        <th data-name="institN3BenefPJ" class="<?= $Page->institN3BenefPJ->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3BenefPJ" class="p_ex_planilha_institN3BenefPJ"><?= $Page->renderFieldHeader($Page->institN3BenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->localizBrasilInstitBenefPJ->Visible) { // localizBrasilInstitBenefPJ ?>
        <th data-name="localizBrasilInstitBenefPJ" class="<?= $Page->localizBrasilInstitBenefPJ->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizBrasilInstitBenefPJ" class="p_ex_planilha_localizBrasilInstitBenefPJ"><?= $Page->renderFieldHeader($Page->localizBrasilInstitBenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->localizExtInstitBenefPJ->Visible) { // localizExtInstitBenefPJ ?>
        <th data-name="localizExtInstitBenefPJ" class="<?= $Page->localizExtInstitBenefPJ->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizExtInstitBenefPJ" class="p_ex_planilha_localizExtInstitBenefPJ"><?= $Page->renderFieldHeader($Page->localizExtInstitBenefPJ) ?></div></th>
<?php } ?>
<?php if ($Page->nomeSolic->Visible) { // nomeSolic ?>
        <th data-name="nomeSolic" class="<?= $Page->nomeSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_nomeSolic" class="p_ex_planilha_nomeSolic"><?= $Page->renderFieldHeader($Page->nomeSolic) ?></div></th>
<?php } ?>
<?php if ($Page->sexoSolic->Visible) { // sexoSolic ?>
        <th data-name="sexoSolic" class="<?= $Page->sexoSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_sexoSolic" class="p_ex_planilha_sexoSolic"><?= $Page->renderFieldHeader($Page->sexoSolic) ?></div></th>
<?php } ?>
<?php if ($Page->institN1VinculSolic->Visible) { // institN1VinculSolic ?>
        <th data-name="institN1VinculSolic" class="<?= $Page->institN1VinculSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1VinculSolic" class="p_ex_planilha_institN1VinculSolic"><?= $Page->renderFieldHeader($Page->institN1VinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->institN2VinculSolic->Visible) { // institN2VinculSolic ?>
        <th data-name="institN2VinculSolic" class="<?= $Page->institN2VinculSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2VinculSolic" class="p_ex_planilha_institN2VinculSolic"><?= $Page->renderFieldHeader($Page->institN2VinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->institN3VinculSolic->Visible) { // institN3VinculSolic ?>
        <th data-name="institN3VinculSolic" class="<?= $Page->institN3VinculSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3VinculSolic" class="p_ex_planilha_institN3VinculSolic"><?= $Page->renderFieldHeader($Page->institN3VinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculSolic->Visible) { // localizBrasilInstitVinculSolic ?>
        <th data-name="localizBrasilInstitVinculSolic" class="<?= $Page->localizBrasilInstitVinculSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizBrasilInstitVinculSolic" class="p_ex_planilha_localizBrasilInstitVinculSolic"><?= $Page->renderFieldHeader($Page->localizBrasilInstitVinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->localizExtInstitVinculSolic->Visible) { // localizExtInstitVinculSolic ?>
        <th data-name="localizExtInstitVinculSolic" class="<?= $Page->localizExtInstitVinculSolic->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizExtInstitVinculSolic" class="p_ex_planilha_localizExtInstitVinculSolic"><?= $Page->renderFieldHeader($Page->localizExtInstitVinculSolic) ?></div></th>
<?php } ?>
<?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
        <th data-name="benefDeliberacaoTipo" class="<?= $Page->benefDeliberacaoTipo->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefDeliberacaoTipo" class="p_ex_planilha_benefDeliberacaoTipo"><?= $Page->renderFieldHeader($Page->benefDeliberacaoTipo) ?></div></th>
<?php } ?>
<?php if ($Page->benefTipo->Visible) { // benefTipo ?>
        <th data-name="benefTipo" class="<?= $Page->benefTipo->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefTipo" class="p_ex_planilha_benefTipo"><?= $Page->renderFieldHeader($Page->benefTipo) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
        <th data-name="benefBolsaCategoria" class="<?= $Page->benefBolsaCategoria->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefBolsaCategoria" class="p_ex_planilha_benefBolsaCategoria"><?= $Page->renderFieldHeader($Page->benefBolsaCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
        <th data-name="benefBolsaNivel" class="<?= $Page->benefBolsaNivel->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefBolsaNivel" class="p_ex_planilha_benefBolsaNivel"><?= $Page->renderFieldHeader($Page->benefBolsaNivel) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
        <th data-name="benefAuxilioCategoria" class="<?= $Page->benefAuxilioCategoria->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefAuxilioCategoria" class="p_ex_planilha_benefAuxilioCategoria"><?= $Page->renderFieldHeader($Page->benefAuxilioCategoria) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <th data-name="benefAuxilioNomeEvento" class="<?= $Page->benefAuxilioNomeEvento->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefAuxilioNomeEvento" class="p_ex_planilha_benefAuxilioNomeEvento"><?= $Page->renderFieldHeader($Page->benefAuxilioNomeEvento) ?></div></th>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <th data-name="benefQuantidade" class="<?= $Page->benefQuantidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefQuantidade" class="p_ex_planilha_benefQuantidade"><?= $Page->renderFieldHeader($Page->benefQuantidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <th data-name="benefValorMensal" class="<?= $Page->benefValorMensal->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefValorMensal" class="p_ex_planilha_benefValorMensal"><?= $Page->renderFieldHeader($Page->benefValorMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefComplementoMensal->Visible) { // benefComplementoMensal ?>
        <th data-name="benefComplementoMensal" class="<?= $Page->benefComplementoMensal->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefComplementoMensal" class="p_ex_planilha_benefComplementoMensal"><?= $Page->renderFieldHeader($Page->benefComplementoMensal) ?></div></th>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <th data-name="benefDuracao" class="<?= $Page->benefDuracao->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefDuracao" class="p_ex_planilha_benefDuracao"><?= $Page->renderFieldHeader($Page->benefDuracao) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
        <th data-name="benefBolsaMoeda" class="<?= $Page->benefBolsaMoeda->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefBolsaMoeda" class="p_ex_planilha_benefBolsaMoeda"><?= $Page->renderFieldHeader($Page->benefBolsaMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <th data-name="benefBolsaMontante" class="<?= $Page->benefBolsaMontante->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefBolsaMontante" class="p_ex_planilha_benefBolsaMontante"><?= $Page->renderFieldHeader($Page->benefBolsaMontante) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
        <th data-name="benefAuxilioMoeda" class="<?= $Page->benefAuxilioMoeda->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefAuxilioMoeda" class="p_ex_planilha_benefAuxilioMoeda"><?= $Page->renderFieldHeader($Page->benefAuxilioMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <th data-name="benefAuxilioMontante" class="<?= $Page->benefAuxilioMontante->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefAuxilioMontante" class="p_ex_planilha_benefAuxilioMontante"><?= $Page->renderFieldHeader($Page->benefAuxilioMontante) ?></div></th>
<?php } ?>
<?php if ($Page->nomeOrient->Visible) { // nomeOrient ?>
        <th data-name="nomeOrient" class="<?= $Page->nomeOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_nomeOrient" class="p_ex_planilha_nomeOrient"><?= $Page->renderFieldHeader($Page->nomeOrient) ?></div></th>
<?php } ?>
<?php if ($Page->sexoOrient->Visible) { // sexoOrient ?>
        <th data-name="sexoOrient" class="<?= $Page->sexoOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_sexoOrient" class="p_ex_planilha_sexoOrient"><?= $Page->renderFieldHeader($Page->sexoOrient) ?></div></th>
<?php } ?>
<?php if ($Page->institN1VinculOrient->Visible) { // institN1VinculOrient ?>
        <th data-name="institN1VinculOrient" class="<?= $Page->institN1VinculOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1VinculOrient" class="p_ex_planilha_institN1VinculOrient"><?= $Page->renderFieldHeader($Page->institN1VinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->institN2VinculOrient->Visible) { // institN2VinculOrient ?>
        <th data-name="institN2VinculOrient" class="<?= $Page->institN2VinculOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2VinculOrient" class="p_ex_planilha_institN2VinculOrient"><?= $Page->renderFieldHeader($Page->institN2VinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->institN3VinculOrient->Visible) { // institN3VinculOrient ?>
        <th data-name="institN3VinculOrient" class="<?= $Page->institN3VinculOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3VinculOrient" class="p_ex_planilha_institN3VinculOrient"><?= $Page->renderFieldHeader($Page->institN3VinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemBrasilOuExt->Visible) { // benefViagemBrasilOuExt ?>
        <th data-name="benefViagemBrasilOuExt" class="<?= $Page->benefViagemBrasilOuExt->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemBrasilOuExt" class="p_ex_planilha_benefViagemBrasilOuExt"><?= $Page->renderFieldHeader($Page->benefViagemBrasilOuExt) ?></div></th>
<?php } ?>
<?php if ($Page->localizBrasilInstitVinculOrient->Visible) { // localizBrasilInstitVinculOrient ?>
        <th data-name="localizBrasilInstitVinculOrient" class="<?= $Page->localizBrasilInstitVinculOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizBrasilInstitVinculOrient" class="p_ex_planilha_localizBrasilInstitVinculOrient"><?= $Page->renderFieldHeader($Page->localizBrasilInstitVinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->localizExtInstitVinculOrient->Visible) { // localizExtInstitVinculOrient ?>
        <th data-name="localizExtInstitVinculOrient" class="<?= $Page->localizExtInstitVinculOrient->headerCellClass() ?>"><div id="elh_p_ex_planilha_localizExtInstitVinculOrient" class="p_ex_planilha_localizExtInstitVinculOrient"><?= $Page->renderFieldHeader($Page->localizExtInstitVinculOrient) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemOrigemBrasilUF->Visible) { // benefViagemOrigemBrasilUF ?>
        <th data-name="benefViagemOrigemBrasilUF" class="<?= $Page->benefViagemOrigemBrasilUF->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemOrigemBrasilUF" class="p_ex_planilha_benefViagemOrigemBrasilUF"><?= $Page->renderFieldHeader($Page->benefViagemOrigemBrasilUF) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemOrigemBrasilCidade->Visible) { // benefViagemOrigemBrasilCidade ?>
        <th data-name="benefViagemOrigemBrasilCidade" class="<?= $Page->benefViagemOrigemBrasilCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemOrigemBrasilCidade" class="p_ex_planilha_benefViagemOrigemBrasilCidade"><?= $Page->renderFieldHeader($Page->benefViagemOrigemBrasilCidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemOrigemExtPais->Visible) { // benefViagemOrigemExtPais ?>
        <th data-name="benefViagemOrigemExtPais" class="<?= $Page->benefViagemOrigemExtPais->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemOrigemExtPais" class="p_ex_planilha_benefViagemOrigemExtPais"><?= $Page->renderFieldHeader($Page->benefViagemOrigemExtPais) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemOrigemExtCidade->Visible) { // benefViagemOrigemExtCidade ?>
        <th data-name="benefViagemOrigemExtCidade" class="<?= $Page->benefViagemOrigemExtCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemOrigemExtCidade" class="p_ex_planilha_benefViagemOrigemExtCidade"><?= $Page->renderFieldHeader($Page->benefViagemOrigemExtCidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilOuExt->Visible) { // benefViagemDestinoBrasilOuExt ?>
        <th data-name="benefViagemDestinoBrasilOuExt" class="<?= $Page->benefViagemDestinoBrasilOuExt->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemDestinoBrasilOuExt" class="p_ex_planilha_benefViagemDestinoBrasilOuExt"><?= $Page->renderFieldHeader($Page->benefViagemDestinoBrasilOuExt) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilUF->Visible) { // benefViagemDestinoBrasilUF ?>
        <th data-name="benefViagemDestinoBrasilUF" class="<?= $Page->benefViagemDestinoBrasilUF->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemDestinoBrasilUF" class="p_ex_planilha_benefViagemDestinoBrasilUF"><?= $Page->renderFieldHeader($Page->benefViagemDestinoBrasilUF) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestinoBrasilCidade->Visible) { // benefViagemDestinoBrasilCidade ?>
        <th data-name="benefViagemDestinoBrasilCidade" class="<?= $Page->benefViagemDestinoBrasilCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemDestinoBrasilCidade" class="p_ex_planilha_benefViagemDestinoBrasilCidade"><?= $Page->renderFieldHeader($Page->benefViagemDestinoBrasilCidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestinoExtPais->Visible) { // benefViagemDestinoExtPais ?>
        <th data-name="benefViagemDestinoExtPais" class="<?= $Page->benefViagemDestinoExtPais->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemDestinoExtPais" class="p_ex_planilha_benefViagemDestinoExtPais"><?= $Page->renderFieldHeader($Page->benefViagemDestinoExtPais) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemDestinoExtCidade->Visible) { // benefViagemDestinoExtCidade ?>
        <th data-name="benefViagemDestinoExtCidade" class="<?= $Page->benefViagemDestinoExtCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemDestinoExtCidade" class="p_ex_planilha_benefViagemDestinoExtCidade"><?= $Page->renderFieldHeader($Page->benefViagemDestinoExtCidade) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
        <th data-name="benefViagemTipoTrecho" class="<?= $Page->benefViagemTipoTrecho->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemTipoTrecho" class="p_ex_planilha_benefViagemTipoTrecho"><?= $Page->renderFieldHeader($Page->benefViagemTipoTrecho) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
        <th data-name="benefViagemPassagemMoeda" class="<?= $Page->benefViagemPassagemMoeda->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemPassagemMoeda" class="p_ex_planilha_benefViagemPassagemMoeda"><?= $Page->renderFieldHeader($Page->benefViagemPassagemMoeda) ?></div></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <th data-name="benefViagemPassagemValor" class="<?= $Page->benefViagemPassagemValor->headerCellClass() ?>"><div id="elh_p_ex_planilha_benefViagemPassagemValor" class="p_ex_planilha_benefViagemPassagemValor"><?= $Page->renderFieldHeader($Page->benefViagemPassagemValor) ?></div></th>
<?php } ?>
<?php if ($Page->institN1Visitada->Visible) { // institN1Visitada ?>
        <th data-name="institN1Visitada" class="<?= $Page->institN1Visitada->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1Visitada" class="p_ex_planilha_institN1Visitada"><?= $Page->renderFieldHeader($Page->institN1Visitada) ?></div></th>
<?php } ?>
<?php if ($Page->institN2Visitada->Visible) { // institN2Visitada ?>
        <th data-name="institN2Visitada" class="<?= $Page->institN2Visitada->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2Visitada" class="p_ex_planilha_institN2Visitada"><?= $Page->renderFieldHeader($Page->institN2Visitada) ?></div></th>
<?php } ?>
<?php if ($Page->institN3Visitada->Visible) { // institN3Visitada ?>
        <th data-name="institN3Visitada" class="<?= $Page->institN3Visitada->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3Visitada" class="p_ex_planilha_institN3Visitada"><?= $Page->renderFieldHeader($Page->institN3Visitada) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitadaBrasilOuExt->Visible) { // institVisitadaBrasilOuExt ?>
        <th data-name="institVisitadaBrasilOuExt" class="<?= $Page->institVisitadaBrasilOuExt->headerCellClass() ?>"><div id="elh_p_ex_planilha_institVisitadaBrasilOuExt" class="p_ex_planilha_institVisitadaBrasilOuExt"><?= $Page->renderFieldHeader($Page->institVisitadaBrasilOuExt) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitadaBrasilCidade->Visible) { // institVisitadaBrasilCidade ?>
        <th data-name="institVisitadaBrasilCidade" class="<?= $Page->institVisitadaBrasilCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_institVisitadaBrasilCidade" class="p_ex_planilha_institVisitadaBrasilCidade"><?= $Page->renderFieldHeader($Page->institVisitadaBrasilCidade) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitadaBrasilUF->Visible) { // institVisitadaBrasilUF ?>
        <th data-name="institVisitadaBrasilUF" class="<?= $Page->institVisitadaBrasilUF->headerCellClass() ?>"><div id="elh_p_ex_planilha_institVisitadaBrasilUF" class="p_ex_planilha_institVisitadaBrasilUF"><?= $Page->renderFieldHeader($Page->institVisitadaBrasilUF) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitadaExtPais->Visible) { // institVisitadaExtPais ?>
        <th data-name="institVisitadaExtPais" class="<?= $Page->institVisitadaExtPais->headerCellClass() ?>"><div id="elh_p_ex_planilha_institVisitadaExtPais" class="p_ex_planilha_institVisitadaExtPais"><?= $Page->renderFieldHeader($Page->institVisitadaExtPais) ?></div></th>
<?php } ?>
<?php if ($Page->institVisitadaExtCidade->Visible) { // institVisitadaExtCidade ?>
        <th data-name="institVisitadaExtCidade" class="<?= $Page->institVisitadaExtCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_institVisitadaExtCidade" class="p_ex_planilha_institVisitadaExtCidade"><?= $Page->renderFieldHeader($Page->institVisitadaExtCidade) ?></div></th>
<?php } ?>
<?php if ($Page->institN1Ministrante->Visible) { // institN1Ministrante ?>
        <th data-name="institN1Ministrante" class="<?= $Page->institN1Ministrante->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN1Ministrante" class="p_ex_planilha_institN1Ministrante"><?= $Page->renderFieldHeader($Page->institN1Ministrante) ?></div></th>
<?php } ?>
<?php if ($Page->institN2Ministrante->Visible) { // institN2Ministrante ?>
        <th data-name="institN2Ministrante" class="<?= $Page->institN2Ministrante->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN2Ministrante" class="p_ex_planilha_institN2Ministrante"><?= $Page->renderFieldHeader($Page->institN2Ministrante) ?></div></th>
<?php } ?>
<?php if ($Page->institN3Ministrante->Visible) { // institN3Ministrante ?>
        <th data-name="institN3Ministrante" class="<?= $Page->institN3Ministrante->headerCellClass() ?>"><div id="elh_p_ex_planilha_institN3Ministrante" class="p_ex_planilha_institN3Ministrante"><?= $Page->renderFieldHeader($Page->institN3Ministrante) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistranteBrasilOuExt->Visible) { // institMinistranteBrasilOuExt ?>
        <th data-name="institMinistranteBrasilOuExt" class="<?= $Page->institMinistranteBrasilOuExt->headerCellClass() ?>"><div id="elh_p_ex_planilha_institMinistranteBrasilOuExt" class="p_ex_planilha_institMinistranteBrasilOuExt"><?= $Page->renderFieldHeader($Page->institMinistranteBrasilOuExt) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistranteBrasilUF->Visible) { // institMinistranteBrasilUF ?>
        <th data-name="institMinistranteBrasilUF" class="<?= $Page->institMinistranteBrasilUF->headerCellClass() ?>"><div id="elh_p_ex_planilha_institMinistranteBrasilUF" class="p_ex_planilha_institMinistranteBrasilUF"><?= $Page->renderFieldHeader($Page->institMinistranteBrasilUF) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistranteBrasilCidade->Visible) { // institMinistranteBrasilCidade ?>
        <th data-name="institMinistranteBrasilCidade" class="<?= $Page->institMinistranteBrasilCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_institMinistranteBrasilCidade" class="p_ex_planilha_institMinistranteBrasilCidade"><?= $Page->renderFieldHeader($Page->institMinistranteBrasilCidade) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistranteExtPais->Visible) { // institMinistranteExtPais ?>
        <th data-name="institMinistranteExtPais" class="<?= $Page->institMinistranteExtPais->headerCellClass() ?>"><div id="elh_p_ex_planilha_institMinistranteExtPais" class="p_ex_planilha_institMinistranteExtPais"><?= $Page->renderFieldHeader($Page->institMinistranteExtPais) ?></div></th>
<?php } ?>
<?php if ($Page->institMinistranteExtCidade->Visible) { // institMinistranteExtCidade ?>
        <th data-name="institMinistranteExtCidade" class="<?= $Page->institMinistranteExtCidade->headerCellClass() ?>"><div id="elh_p_ex_planilha_institMinistranteExtCidade" class="p_ex_planilha_institMinistranteExtCidade"><?= $Page->renderFieldHeader($Page->institMinistranteExtCidade) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_ex_planilha",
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
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_idGeral" class="el_p_ex_planilha_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<?= $Page->idGeral->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_ano" class="el_p_ex_planilha_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->seqAno->Visible) { // seqAno ?>
        <td data-name="seqAno"<?= $Page->seqAno->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_seqAno" class="el_p_ex_planilha_seqAno">
<span<?= $Page->seqAno->viewAttributes() ?>>
<?= $Page->seqAno->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <td data-name="numeroAta"<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_numeroAta" class="el_p_ex_planilha_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<?= $Page->numeroAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->dataAta->Visible) { // dataAta ?>
        <td data-name="dataAta"<?= $Page->dataAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_dataAta" class="el_p_ex_planilha_dataAta">
<span<?= $Page->dataAta->viewAttributes() ?>>
<?= $Page->dataAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->paginaProcesso->Visible) { // paginaProcesso ?>
        <td data-name="paginaProcesso"<?= $Page->paginaProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_paginaProcesso" class="el_p_ex_planilha_paginaProcesso">
<span<?= $Page->paginaProcesso->viewAttributes() ?>>
<?= $Page->paginaProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <td data-name="numeroProcesso"<?= $Page->numeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_numeroProcesso" class="el_p_ex_planilha_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<?= $Page->numeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->processoPai->Visible) { // processoPai ?>
        <td data-name="processoPai"<?= $Page->processoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_processoPai" class="el_p_ex_planilha_processoPai">
<span<?= $Page->processoPai->viewAttributes() ?>>
<?= $Page->processoPai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->comissao->Visible) { // comissao ?>
        <td data-name="comissao"<?= $Page->comissao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_comissao" class="el_p_ex_planilha_comissao">
<span<?= $Page->comissao->viewAttributes() ?>>
<?= $Page->comissao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->setor->Visible) { // setor ?>
        <td data-name="setor"<?= $Page->setor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_setor" class="el_p_ex_planilha_setor">
<span<?= $Page->setor->viewAttributes() ?>>
<?= $Page->setor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nomeBenefPF->Visible) { // nomeBenefPF ?>
        <td data-name="nomeBenefPF"<?= $Page->nomeBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_nomeBenefPF" class="el_p_ex_planilha_nomeBenefPF">
<span<?= $Page->nomeBenefPF->viewAttributes() ?>>
<?= $Page->nomeBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->sexoBenefPF->Visible) { // sexoBenefPF ?>
        <td data-name="sexoBenefPF"<?= $Page->sexoBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_sexoBenefPF" class="el_p_ex_planilha_sexoBenefPF">
<span<?= $Page->sexoBenefPF->viewAttributes() ?>>
<?= $Page->sexoBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1VinculPF->Visible) { // institN1VinculPF ?>
        <td data-name="institN1VinculPF"<?= $Page->institN1VinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1VinculPF" class="el_p_ex_planilha_institN1VinculPF">
<span<?= $Page->institN1VinculPF->viewAttributes() ?>>
<?= $Page->institN1VinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2VinculPF->Visible) { // institN2VinculPF ?>
        <td data-name="institN2VinculPF"<?= $Page->institN2VinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2VinculPF" class="el_p_ex_planilha_institN2VinculPF">
<span<?= $Page->institN2VinculPF->viewAttributes() ?>>
<?= $Page->institN2VinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3VinculPF->Visible) { // institN3VinculPF ?>
        <td data-name="institN3VinculPF"<?= $Page->institN3VinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3VinculPF" class="el_p_ex_planilha_institN3VinculPF">
<span<?= $Page->institN3VinculPF->viewAttributes() ?>>
<?= $Page->institN3VinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizBrasilInstitVinculPF->Visible) { // localizBrasilInstitVinculPF ?>
        <td data-name="localizBrasilInstitVinculPF"<?= $Page->localizBrasilInstitVinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizBrasilInstitVinculPF" class="el_p_ex_planilha_localizBrasilInstitVinculPF">
<span<?= $Page->localizBrasilInstitVinculPF->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizExtInstitVinculPF->Visible) { // localizExtInstitVinculPF ?>
        <td data-name="localizExtInstitVinculPF"<?= $Page->localizExtInstitVinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizExtInstitVinculPF" class="el_p_ex_planilha_localizExtInstitVinculPF">
<span<?= $Page->localizExtInstitVinculPF->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1BenefPJ->Visible) { // institN1BenefPJ ?>
        <td data-name="institN1BenefPJ"<?= $Page->institN1BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1BenefPJ" class="el_p_ex_planilha_institN1BenefPJ">
<span<?= $Page->institN1BenefPJ->viewAttributes() ?>>
<?= $Page->institN1BenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2BenefPJ->Visible) { // institN2BenefPJ ?>
        <td data-name="institN2BenefPJ"<?= $Page->institN2BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2BenefPJ" class="el_p_ex_planilha_institN2BenefPJ">
<span<?= $Page->institN2BenefPJ->viewAttributes() ?>>
<?= $Page->institN2BenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3BenefPJ->Visible) { // institN3BenefPJ ?>
        <td data-name="institN3BenefPJ"<?= $Page->institN3BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3BenefPJ" class="el_p_ex_planilha_institN3BenefPJ">
<span<?= $Page->institN3BenefPJ->viewAttributes() ?>>
<?= $Page->institN3BenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizBrasilInstitBenefPJ->Visible) { // localizBrasilInstitBenefPJ ?>
        <td data-name="localizBrasilInstitBenefPJ"<?= $Page->localizBrasilInstitBenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizBrasilInstitBenefPJ" class="el_p_ex_planilha_localizBrasilInstitBenefPJ">
<span<?= $Page->localizBrasilInstitBenefPJ->viewAttributes() ?>>
<?= $Page->localizBrasilInstitBenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizExtInstitBenefPJ->Visible) { // localizExtInstitBenefPJ ?>
        <td data-name="localizExtInstitBenefPJ"<?= $Page->localizExtInstitBenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizExtInstitBenefPJ" class="el_p_ex_planilha_localizExtInstitBenefPJ">
<span<?= $Page->localizExtInstitBenefPJ->viewAttributes() ?>>
<?= $Page->localizExtInstitBenefPJ->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nomeSolic->Visible) { // nomeSolic ?>
        <td data-name="nomeSolic"<?= $Page->nomeSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_nomeSolic" class="el_p_ex_planilha_nomeSolic">
<span<?= $Page->nomeSolic->viewAttributes() ?>>
<?= $Page->nomeSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->sexoSolic->Visible) { // sexoSolic ?>
        <td data-name="sexoSolic"<?= $Page->sexoSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_sexoSolic" class="el_p_ex_planilha_sexoSolic">
<span<?= $Page->sexoSolic->viewAttributes() ?>>
<?= $Page->sexoSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1VinculSolic->Visible) { // institN1VinculSolic ?>
        <td data-name="institN1VinculSolic"<?= $Page->institN1VinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1VinculSolic" class="el_p_ex_planilha_institN1VinculSolic">
<span<?= $Page->institN1VinculSolic->viewAttributes() ?>>
<?= $Page->institN1VinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2VinculSolic->Visible) { // institN2VinculSolic ?>
        <td data-name="institN2VinculSolic"<?= $Page->institN2VinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2VinculSolic" class="el_p_ex_planilha_institN2VinculSolic">
<span<?= $Page->institN2VinculSolic->viewAttributes() ?>>
<?= $Page->institN2VinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3VinculSolic->Visible) { // institN3VinculSolic ?>
        <td data-name="institN3VinculSolic"<?= $Page->institN3VinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3VinculSolic" class="el_p_ex_planilha_institN3VinculSolic">
<span<?= $Page->institN3VinculSolic->viewAttributes() ?>>
<?= $Page->institN3VinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizBrasilInstitVinculSolic->Visible) { // localizBrasilInstitVinculSolic ?>
        <td data-name="localizBrasilInstitVinculSolic"<?= $Page->localizBrasilInstitVinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizBrasilInstitVinculSolic" class="el_p_ex_planilha_localizBrasilInstitVinculSolic">
<span<?= $Page->localizBrasilInstitVinculSolic->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizExtInstitVinculSolic->Visible) { // localizExtInstitVinculSolic ?>
        <td data-name="localizExtInstitVinculSolic"<?= $Page->localizExtInstitVinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizExtInstitVinculSolic" class="el_p_ex_planilha_localizExtInstitVinculSolic">
<span<?= $Page->localizExtInstitVinculSolic->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculSolic->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
        <td data-name="benefDeliberacaoTipo"<?= $Page->benefDeliberacaoTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefDeliberacaoTipo" class="el_p_ex_planilha_benefDeliberacaoTipo">
<span<?= $Page->benefDeliberacaoTipo->viewAttributes() ?>>
<?= $Page->benefDeliberacaoTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefTipo->Visible) { // benefTipo ?>
        <td data-name="benefTipo"<?= $Page->benefTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefTipo" class="el_p_ex_planilha_benefTipo">
<span<?= $Page->benefTipo->viewAttributes() ?>>
<?= $Page->benefTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
        <td data-name="benefBolsaCategoria"<?= $Page->benefBolsaCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefBolsaCategoria" class="el_p_ex_planilha_benefBolsaCategoria">
<span<?= $Page->benefBolsaCategoria->viewAttributes() ?>>
<?= $Page->benefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
        <td data-name="benefBolsaNivel"<?= $Page->benefBolsaNivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefBolsaNivel" class="el_p_ex_planilha_benefBolsaNivel">
<span<?= $Page->benefBolsaNivel->viewAttributes() ?>>
<?= $Page->benefBolsaNivel->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
        <td data-name="benefAuxilioCategoria"<?= $Page->benefAuxilioCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefAuxilioCategoria" class="el_p_ex_planilha_benefAuxilioCategoria">
<span<?= $Page->benefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->benefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <td data-name="benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefAuxilioNomeEvento" class="el_p_ex_planilha_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <td data-name="benefQuantidade"<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefQuantidade" class="el_p_ex_planilha_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <td data-name="benefValorMensal"<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefValorMensal" class="el_p_ex_planilha_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefComplementoMensal->Visible) { // benefComplementoMensal ?>
        <td data-name="benefComplementoMensal"<?= $Page->benefComplementoMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefComplementoMensal" class="el_p_ex_planilha_benefComplementoMensal">
<span<?= $Page->benefComplementoMensal->viewAttributes() ?>>
<?= $Page->benefComplementoMensal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <td data-name="benefDuracao"<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefDuracao" class="el_p_ex_planilha_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
        <td data-name="benefBolsaMoeda"<?= $Page->benefBolsaMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefBolsaMoeda" class="el_p_ex_planilha_benefBolsaMoeda">
<span<?= $Page->benefBolsaMoeda->viewAttributes() ?>>
<?= $Page->benefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <td data-name="benefBolsaMontante"<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefBolsaMontante" class="el_p_ex_planilha_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
        <td data-name="benefAuxilioMoeda"<?= $Page->benefAuxilioMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefAuxilioMoeda" class="el_p_ex_planilha_benefAuxilioMoeda">
<span<?= $Page->benefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->benefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <td data-name="benefAuxilioMontante"<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefAuxilioMontante" class="el_p_ex_planilha_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nomeOrient->Visible) { // nomeOrient ?>
        <td data-name="nomeOrient"<?= $Page->nomeOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_nomeOrient" class="el_p_ex_planilha_nomeOrient">
<span<?= $Page->nomeOrient->viewAttributes() ?>>
<?= $Page->nomeOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->sexoOrient->Visible) { // sexoOrient ?>
        <td data-name="sexoOrient"<?= $Page->sexoOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_sexoOrient" class="el_p_ex_planilha_sexoOrient">
<span<?= $Page->sexoOrient->viewAttributes() ?>>
<?= $Page->sexoOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1VinculOrient->Visible) { // institN1VinculOrient ?>
        <td data-name="institN1VinculOrient"<?= $Page->institN1VinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1VinculOrient" class="el_p_ex_planilha_institN1VinculOrient">
<span<?= $Page->institN1VinculOrient->viewAttributes() ?>>
<?= $Page->institN1VinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2VinculOrient->Visible) { // institN2VinculOrient ?>
        <td data-name="institN2VinculOrient"<?= $Page->institN2VinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2VinculOrient" class="el_p_ex_planilha_institN2VinculOrient">
<span<?= $Page->institN2VinculOrient->viewAttributes() ?>>
<?= $Page->institN2VinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3VinculOrient->Visible) { // institN3VinculOrient ?>
        <td data-name="institN3VinculOrient"<?= $Page->institN3VinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3VinculOrient" class="el_p_ex_planilha_institN3VinculOrient">
<span<?= $Page->institN3VinculOrient->viewAttributes() ?>>
<?= $Page->institN3VinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemBrasilOuExt->Visible) { // benefViagemBrasilOuExt ?>
        <td data-name="benefViagemBrasilOuExt"<?= $Page->benefViagemBrasilOuExt->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemBrasilOuExt" class="el_p_ex_planilha_benefViagemBrasilOuExt">
<span<?= $Page->benefViagemBrasilOuExt->viewAttributes() ?>>
<?= $Page->benefViagemBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizBrasilInstitVinculOrient->Visible) { // localizBrasilInstitVinculOrient ?>
        <td data-name="localizBrasilInstitVinculOrient"<?= $Page->localizBrasilInstitVinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizBrasilInstitVinculOrient" class="el_p_ex_planilha_localizBrasilInstitVinculOrient">
<span<?= $Page->localizBrasilInstitVinculOrient->viewAttributes() ?>>
<?= $Page->localizBrasilInstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->localizExtInstitVinculOrient->Visible) { // localizExtInstitVinculOrient ?>
        <td data-name="localizExtInstitVinculOrient"<?= $Page->localizExtInstitVinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_localizExtInstitVinculOrient" class="el_p_ex_planilha_localizExtInstitVinculOrient">
<span<?= $Page->localizExtInstitVinculOrient->viewAttributes() ?>>
<?= $Page->localizExtInstitVinculOrient->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemOrigemBrasilUF->Visible) { // benefViagemOrigemBrasilUF ?>
        <td data-name="benefViagemOrigemBrasilUF"<?= $Page->benefViagemOrigemBrasilUF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemOrigemBrasilUF" class="el_p_ex_planilha_benefViagemOrigemBrasilUF">
<span<?= $Page->benefViagemOrigemBrasilUF->viewAttributes() ?>>
<?= $Page->benefViagemOrigemBrasilUF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemOrigemBrasilCidade->Visible) { // benefViagemOrigemBrasilCidade ?>
        <td data-name="benefViagemOrigemBrasilCidade"<?= $Page->benefViagemOrigemBrasilCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemOrigemBrasilCidade" class="el_p_ex_planilha_benefViagemOrigemBrasilCidade">
<span<?= $Page->benefViagemOrigemBrasilCidade->viewAttributes() ?>>
<?= $Page->benefViagemOrigemBrasilCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemOrigemExtPais->Visible) { // benefViagemOrigemExtPais ?>
        <td data-name="benefViagemOrigemExtPais"<?= $Page->benefViagemOrigemExtPais->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemOrigemExtPais" class="el_p_ex_planilha_benefViagemOrigemExtPais">
<span<?= $Page->benefViagemOrigemExtPais->viewAttributes() ?>>
<?= $Page->benefViagemOrigemExtPais->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemOrigemExtCidade->Visible) { // benefViagemOrigemExtCidade ?>
        <td data-name="benefViagemOrigemExtCidade"<?= $Page->benefViagemOrigemExtCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemOrigemExtCidade" class="el_p_ex_planilha_benefViagemOrigemExtCidade">
<span<?= $Page->benefViagemOrigemExtCidade->viewAttributes() ?>>
<?= $Page->benefViagemOrigemExtCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestinoBrasilOuExt->Visible) { // benefViagemDestinoBrasilOuExt ?>
        <td data-name="benefViagemDestinoBrasilOuExt"<?= $Page->benefViagemDestinoBrasilOuExt->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemDestinoBrasilOuExt" class="el_p_ex_planilha_benefViagemDestinoBrasilOuExt">
<span<?= $Page->benefViagemDestinoBrasilOuExt->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestinoBrasilUF->Visible) { // benefViagemDestinoBrasilUF ?>
        <td data-name="benefViagemDestinoBrasilUF"<?= $Page->benefViagemDestinoBrasilUF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemDestinoBrasilUF" class="el_p_ex_planilha_benefViagemDestinoBrasilUF">
<span<?= $Page->benefViagemDestinoBrasilUF->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilUF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestinoBrasilCidade->Visible) { // benefViagemDestinoBrasilCidade ?>
        <td data-name="benefViagemDestinoBrasilCidade"<?= $Page->benefViagemDestinoBrasilCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemDestinoBrasilCidade" class="el_p_ex_planilha_benefViagemDestinoBrasilCidade">
<span<?= $Page->benefViagemDestinoBrasilCidade->viewAttributes() ?>>
<?= $Page->benefViagemDestinoBrasilCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestinoExtPais->Visible) { // benefViagemDestinoExtPais ?>
        <td data-name="benefViagemDestinoExtPais"<?= $Page->benefViagemDestinoExtPais->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemDestinoExtPais" class="el_p_ex_planilha_benefViagemDestinoExtPais">
<span<?= $Page->benefViagemDestinoExtPais->viewAttributes() ?>>
<?= $Page->benefViagemDestinoExtPais->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemDestinoExtCidade->Visible) { // benefViagemDestinoExtCidade ?>
        <td data-name="benefViagemDestinoExtCidade"<?= $Page->benefViagemDestinoExtCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemDestinoExtCidade" class="el_p_ex_planilha_benefViagemDestinoExtCidade">
<span<?= $Page->benefViagemDestinoExtCidade->viewAttributes() ?>>
<?= $Page->benefViagemDestinoExtCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
        <td data-name="benefViagemTipoTrecho"<?= $Page->benefViagemTipoTrecho->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemTipoTrecho" class="el_p_ex_planilha_benefViagemTipoTrecho">
<span<?= $Page->benefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->benefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
        <td data-name="benefViagemPassagemMoeda"<?= $Page->benefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemPassagemMoeda" class="el_p_ex_planilha_benefViagemPassagemMoeda">
<span<?= $Page->benefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->benefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <td data-name="benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_benefViagemPassagemValor" class="el_p_ex_planilha_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1Visitada->Visible) { // institN1Visitada ?>
        <td data-name="institN1Visitada"<?= $Page->institN1Visitada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1Visitada" class="el_p_ex_planilha_institN1Visitada">
<span<?= $Page->institN1Visitada->viewAttributes() ?>>
<?= $Page->institN1Visitada->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2Visitada->Visible) { // institN2Visitada ?>
        <td data-name="institN2Visitada"<?= $Page->institN2Visitada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2Visitada" class="el_p_ex_planilha_institN2Visitada">
<span<?= $Page->institN2Visitada->viewAttributes() ?>>
<?= $Page->institN2Visitada->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3Visitada->Visible) { // institN3Visitada ?>
        <td data-name="institN3Visitada"<?= $Page->institN3Visitada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3Visitada" class="el_p_ex_planilha_institN3Visitada">
<span<?= $Page->institN3Visitada->viewAttributes() ?>>
<?= $Page->institN3Visitada->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitadaBrasilOuExt->Visible) { // institVisitadaBrasilOuExt ?>
        <td data-name="institVisitadaBrasilOuExt"<?= $Page->institVisitadaBrasilOuExt->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institVisitadaBrasilOuExt" class="el_p_ex_planilha_institVisitadaBrasilOuExt">
<span<?= $Page->institVisitadaBrasilOuExt->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitadaBrasilCidade->Visible) { // institVisitadaBrasilCidade ?>
        <td data-name="institVisitadaBrasilCidade"<?= $Page->institVisitadaBrasilCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institVisitadaBrasilCidade" class="el_p_ex_planilha_institVisitadaBrasilCidade">
<span<?= $Page->institVisitadaBrasilCidade->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitadaBrasilUF->Visible) { // institVisitadaBrasilUF ?>
        <td data-name="institVisitadaBrasilUF"<?= $Page->institVisitadaBrasilUF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institVisitadaBrasilUF" class="el_p_ex_planilha_institVisitadaBrasilUF">
<span<?= $Page->institVisitadaBrasilUF->viewAttributes() ?>>
<?= $Page->institVisitadaBrasilUF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitadaExtPais->Visible) { // institVisitadaExtPais ?>
        <td data-name="institVisitadaExtPais"<?= $Page->institVisitadaExtPais->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institVisitadaExtPais" class="el_p_ex_planilha_institVisitadaExtPais">
<span<?= $Page->institVisitadaExtPais->viewAttributes() ?>>
<?= $Page->institVisitadaExtPais->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institVisitadaExtCidade->Visible) { // institVisitadaExtCidade ?>
        <td data-name="institVisitadaExtCidade"<?= $Page->institVisitadaExtCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institVisitadaExtCidade" class="el_p_ex_planilha_institVisitadaExtCidade">
<span<?= $Page->institVisitadaExtCidade->viewAttributes() ?>>
<?= $Page->institVisitadaExtCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN1Ministrante->Visible) { // institN1Ministrante ?>
        <td data-name="institN1Ministrante"<?= $Page->institN1Ministrante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN1Ministrante" class="el_p_ex_planilha_institN1Ministrante">
<span<?= $Page->institN1Ministrante->viewAttributes() ?>>
<?= $Page->institN1Ministrante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN2Ministrante->Visible) { // institN2Ministrante ?>
        <td data-name="institN2Ministrante"<?= $Page->institN2Ministrante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN2Ministrante" class="el_p_ex_planilha_institN2Ministrante">
<span<?= $Page->institN2Ministrante->viewAttributes() ?>>
<?= $Page->institN2Ministrante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institN3Ministrante->Visible) { // institN3Ministrante ?>
        <td data-name="institN3Ministrante"<?= $Page->institN3Ministrante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institN3Ministrante" class="el_p_ex_planilha_institN3Ministrante">
<span<?= $Page->institN3Ministrante->viewAttributes() ?>>
<?= $Page->institN3Ministrante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistranteBrasilOuExt->Visible) { // institMinistranteBrasilOuExt ?>
        <td data-name="institMinistranteBrasilOuExt"<?= $Page->institMinistranteBrasilOuExt->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institMinistranteBrasilOuExt" class="el_p_ex_planilha_institMinistranteBrasilOuExt">
<span<?= $Page->institMinistranteBrasilOuExt->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilOuExt->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistranteBrasilUF->Visible) { // institMinistranteBrasilUF ?>
        <td data-name="institMinistranteBrasilUF"<?= $Page->institMinistranteBrasilUF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institMinistranteBrasilUF" class="el_p_ex_planilha_institMinistranteBrasilUF">
<span<?= $Page->institMinistranteBrasilUF->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilUF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistranteBrasilCidade->Visible) { // institMinistranteBrasilCidade ?>
        <td data-name="institMinistranteBrasilCidade"<?= $Page->institMinistranteBrasilCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institMinistranteBrasilCidade" class="el_p_ex_planilha_institMinistranteBrasilCidade">
<span<?= $Page->institMinistranteBrasilCidade->viewAttributes() ?>>
<?= $Page->institMinistranteBrasilCidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistranteExtPais->Visible) { // institMinistranteExtPais ?>
        <td data-name="institMinistranteExtPais"<?= $Page->institMinistranteExtPais->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institMinistranteExtPais" class="el_p_ex_planilha_institMinistranteExtPais">
<span<?= $Page->institMinistranteExtPais->viewAttributes() ?>>
<?= $Page->institMinistranteExtPais->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->institMinistranteExtCidade->Visible) { // institMinistranteExtCidade ?>
        <td data-name="institMinistranteExtCidade"<?= $Page->institMinistranteExtCidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_planilha_institMinistranteExtCidade" class="el_p_ex_planilha_institMinistranteExtCidade">
<span<?= $Page->institMinistranteExtCidade->viewAttributes() ?>>
<?= $Page->institMinistranteExtCidade->getViewValue() ?></span>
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
    ew.addEventHandlers("p_ex_planilha");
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
