<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeLattesUspList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_lattes_usp: currentTable } });
var currentForm, currentPageID;
var fp_pe_lattes_usplist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_lattes_usplist = new ew.Form("fp_pe_lattes_usplist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_pe_lattes_usplist;
    fp_pe_lattes_usplist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_pe_lattes_usplist");
});
var fp_pe_lattes_uspsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_pe_lattes_uspsrch = new ew.Form("fp_pe_lattes_uspsrch", "list");
    currentSearchForm = fp_pe_lattes_uspsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_lattes_uspsrch.addFields([
        ["CriterioDeResolucaoDeNomes", [ew.Validators.integer], fields.CriterioDeResolucaoDeNomes.isInvalid],
        ["NomeOriginal", [], fields.NomeOriginal.isInvalid],
        ["LinkLattes", [], fields.LinkLattes.isInvalid],
        ["NomeLattes", [], fields.NomeLattes.isInvalid],
        ["CidadeNatal", [], fields.CidadeNatal.isInvalid],
        ["DataAtualizacao", [], fields.DataAtualizacao.isInvalid],
        ["EstadoNatal", [], fields.EstadoNatal.isInvalid],
        ["Nacionalidade", [], fields.Nacionalidade.isInvalid],
        ["PaisNatal", [], fields.PaisNatal.isInvalid],
        ["EstadoEnderecoProfissional", [], fields.EstadoEnderecoProfissional.isInvalid],
        ["PaisEnderecoProfissional", [], fields.PaisEnderecoProfissional.isInvalid],
        ["CEP", [], fields.CEP.isInvalid],
        ["CidadeEnderecoProfissional", [], fields.CidadeEnderecoProfissional.isInvalid],
        ["CodigoInstituicaoProfissional", [], fields.CodigoInstituicaoProfissional.isInvalid],
        ["CodigoDepartamento", [], fields.CodigoDepartamento.isInvalid],
        ["NomeDaInstituicao", [], fields.NomeDaInstituicao.isInvalid],
        ["CodigoOrgao", [], fields.CodigoOrgao.isInvalid],
        ["NomeDepartamento", [], fields.NomeDepartamento.isInvalid],
        ["GrandeArea", [], fields.GrandeArea.isInvalid],
        ["NomeOrgao", [], fields.NomeOrgao.isInvalid],
        ["Area", [], fields.Area.isInvalid],
        ["MaiorFormacaoTitulacao", [], fields.MaiorFormacaoTitulacao.isInvalid],
        ["SubArea", [], fields.SubArea.isInvalid],
        ["InicioTitulacao", [], fields.InicioTitulacao.isInvalid],
        ["LocalMaiorFormacao", [], fields.LocalMaiorFormacao.isInvalid],
        ["FimTitulacao", [], fields.FimTitulacao.isInvalid],
        ["NomeDoCargoFuncao", [], fields.NomeDoCargoFuncao.isInvalid],
        ["PossuiLivreDocencia", [], fields.PossuiLivreDocencia.isInvalid],
        ["InicioAtuacao", [], fields.InicioAtuacao.isInvalid],
        ["LocalAtuacao", [], fields.LocalAtuacao.isInvalid],
        ["FimAtuacao", [], fields.FimAtuacao.isInvalid],
        ["HorasSemanais", [], fields.HorasSemanais.isInvalid],
        ["Identificacao", [], fields.Identificacao.isInvalid],
        ["NumVezesProfessorVisitante", [], fields.NumVezesProfessorVisitante.isInvalid],
        ["idLattes16", [], fields.idLattes16.isInvalid]
    ]);

    // Validate form
    fp_pe_lattes_uspsrch.validate = function () {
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
    fp_pe_lattes_uspsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_lattes_uspsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_pe_lattes_uspsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_pe_lattes_uspsrch");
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
<form name="fp_pe_lattes_uspsrch" id="fp_pe_lattes_uspsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_pe_lattes_uspsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_pe_lattes_usp">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->CriterioDeResolucaoDeNomes->Visible) { // CriterioDeResolucaoDeNomes ?>
<?php
if (!$Page->CriterioDeResolucaoDeNomes->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_CriterioDeResolucaoDeNomes" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->CriterioDeResolucaoDeNomes->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_CriterioDeResolucaoDeNomes" class="ew-search-caption ew-label"><?= $Page->CriterioDeResolucaoDeNomes->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_CriterioDeResolucaoDeNomes" id="z_CriterioDeResolucaoDeNomes" value="=">
</div>
        </div>
        <div id="el_p_pe_lattes_usp_CriterioDeResolucaoDeNomes" class="ew-search-field">
<input type="<?= $Page->CriterioDeResolucaoDeNomes->getInputTextType() ?>" name="x_CriterioDeResolucaoDeNomes" id="x_CriterioDeResolucaoDeNomes" data-table="p_pe_lattes_usp" data-field="x_CriterioDeResolucaoDeNomes" value="<?= $Page->CriterioDeResolucaoDeNomes->EditValue ?>" size="30"<?= $Page->CriterioDeResolucaoDeNomes->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->CriterioDeResolucaoDeNomes->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_pe_lattes_uspsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_pe_lattes_uspsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_pe_lattes_uspsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_pe_lattes_uspsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_pe_lattes_usp">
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
<form name="fp_pe_lattes_usplist" id="fp_pe_lattes_usplist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_lattes_usp">
<div id="gmp_p_pe_lattes_usp" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_pe_lattes_usplist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->CriterioDeResolucaoDeNomes->Visible) { // CriterioDeResolucaoDeNomes ?>
        <th data-name="CriterioDeResolucaoDeNomes" class="<?= $Page->CriterioDeResolucaoDeNomes->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CriterioDeResolucaoDeNomes" class="p_pe_lattes_usp_CriterioDeResolucaoDeNomes"><?= $Page->renderFieldHeader($Page->CriterioDeResolucaoDeNomes) ?></div></th>
<?php } ?>
<?php if ($Page->NomeOriginal->Visible) { // NomeOriginal ?>
        <th data-name="NomeOriginal" class="<?= $Page->NomeOriginal->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeOriginal" class="p_pe_lattes_usp_NomeOriginal"><?= $Page->renderFieldHeader($Page->NomeOriginal) ?></div></th>
<?php } ?>
<?php if ($Page->LinkLattes->Visible) { // LinkLattes ?>
        <th data-name="LinkLattes" class="<?= $Page->LinkLattes->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_LinkLattes" class="p_pe_lattes_usp_LinkLattes"><?= $Page->renderFieldHeader($Page->LinkLattes) ?></div></th>
<?php } ?>
<?php if ($Page->NomeLattes->Visible) { // NomeLattes ?>
        <th data-name="NomeLattes" class="<?= $Page->NomeLattes->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeLattes" class="p_pe_lattes_usp_NomeLattes"><?= $Page->renderFieldHeader($Page->NomeLattes) ?></div></th>
<?php } ?>
<?php if ($Page->CidadeNatal->Visible) { // CidadeNatal ?>
        <th data-name="CidadeNatal" class="<?= $Page->CidadeNatal->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CidadeNatal" class="p_pe_lattes_usp_CidadeNatal"><?= $Page->renderFieldHeader($Page->CidadeNatal) ?></div></th>
<?php } ?>
<?php if ($Page->DataAtualizacao->Visible) { // DataAtualizacao ?>
        <th data-name="DataAtualizacao" class="<?= $Page->DataAtualizacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_DataAtualizacao" class="p_pe_lattes_usp_DataAtualizacao"><?= $Page->renderFieldHeader($Page->DataAtualizacao) ?></div></th>
<?php } ?>
<?php if ($Page->EstadoNatal->Visible) { // EstadoNatal ?>
        <th data-name="EstadoNatal" class="<?= $Page->EstadoNatal->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_EstadoNatal" class="p_pe_lattes_usp_EstadoNatal"><?= $Page->renderFieldHeader($Page->EstadoNatal) ?></div></th>
<?php } ?>
<?php if ($Page->Nacionalidade->Visible) { // Nacionalidade ?>
        <th data-name="Nacionalidade" class="<?= $Page->Nacionalidade->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_Nacionalidade" class="p_pe_lattes_usp_Nacionalidade"><?= $Page->renderFieldHeader($Page->Nacionalidade) ?></div></th>
<?php } ?>
<?php if ($Page->PaisNatal->Visible) { // PaisNatal ?>
        <th data-name="PaisNatal" class="<?= $Page->PaisNatal->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_PaisNatal" class="p_pe_lattes_usp_PaisNatal"><?= $Page->renderFieldHeader($Page->PaisNatal) ?></div></th>
<?php } ?>
<?php if ($Page->EstadoEnderecoProfissional->Visible) { // EstadoEnderecoProfissional ?>
        <th data-name="EstadoEnderecoProfissional" class="<?= $Page->EstadoEnderecoProfissional->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_EstadoEnderecoProfissional" class="p_pe_lattes_usp_EstadoEnderecoProfissional"><?= $Page->renderFieldHeader($Page->EstadoEnderecoProfissional) ?></div></th>
<?php } ?>
<?php if ($Page->PaisEnderecoProfissional->Visible) { // PaisEnderecoProfissional ?>
        <th data-name="PaisEnderecoProfissional" class="<?= $Page->PaisEnderecoProfissional->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_PaisEnderecoProfissional" class="p_pe_lattes_usp_PaisEnderecoProfissional"><?= $Page->renderFieldHeader($Page->PaisEnderecoProfissional) ?></div></th>
<?php } ?>
<?php if ($Page->CEP->Visible) { // CEP ?>
        <th data-name="CEP" class="<?= $Page->CEP->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CEP" class="p_pe_lattes_usp_CEP"><?= $Page->renderFieldHeader($Page->CEP) ?></div></th>
<?php } ?>
<?php if ($Page->CidadeEnderecoProfissional->Visible) { // CidadeEnderecoProfissional ?>
        <th data-name="CidadeEnderecoProfissional" class="<?= $Page->CidadeEnderecoProfissional->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CidadeEnderecoProfissional" class="p_pe_lattes_usp_CidadeEnderecoProfissional"><?= $Page->renderFieldHeader($Page->CidadeEnderecoProfissional) ?></div></th>
<?php } ?>
<?php if ($Page->CodigoInstituicaoProfissional->Visible) { // CodigoInstituicaoProfissional ?>
        <th data-name="CodigoInstituicaoProfissional" class="<?= $Page->CodigoInstituicaoProfissional->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CodigoInstituicaoProfissional" class="p_pe_lattes_usp_CodigoInstituicaoProfissional"><?= $Page->renderFieldHeader($Page->CodigoInstituicaoProfissional) ?></div></th>
<?php } ?>
<?php if ($Page->CodigoDepartamento->Visible) { // CodigoDepartamento ?>
        <th data-name="CodigoDepartamento" class="<?= $Page->CodigoDepartamento->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CodigoDepartamento" class="p_pe_lattes_usp_CodigoDepartamento"><?= $Page->renderFieldHeader($Page->CodigoDepartamento) ?></div></th>
<?php } ?>
<?php if ($Page->NomeDaInstituicao->Visible) { // NomeDaInstituicao ?>
        <th data-name="NomeDaInstituicao" class="<?= $Page->NomeDaInstituicao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeDaInstituicao" class="p_pe_lattes_usp_NomeDaInstituicao"><?= $Page->renderFieldHeader($Page->NomeDaInstituicao) ?></div></th>
<?php } ?>
<?php if ($Page->CodigoOrgao->Visible) { // CodigoOrgao ?>
        <th data-name="CodigoOrgao" class="<?= $Page->CodigoOrgao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_CodigoOrgao" class="p_pe_lattes_usp_CodigoOrgao"><?= $Page->renderFieldHeader($Page->CodigoOrgao) ?></div></th>
<?php } ?>
<?php if ($Page->NomeDepartamento->Visible) { // NomeDepartamento ?>
        <th data-name="NomeDepartamento" class="<?= $Page->NomeDepartamento->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeDepartamento" class="p_pe_lattes_usp_NomeDepartamento"><?= $Page->renderFieldHeader($Page->NomeDepartamento) ?></div></th>
<?php } ?>
<?php if ($Page->GrandeArea->Visible) { // GrandeArea ?>
        <th data-name="GrandeArea" class="<?= $Page->GrandeArea->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_GrandeArea" class="p_pe_lattes_usp_GrandeArea"><?= $Page->renderFieldHeader($Page->GrandeArea) ?></div></th>
<?php } ?>
<?php if ($Page->NomeOrgao->Visible) { // NomeOrgao ?>
        <th data-name="NomeOrgao" class="<?= $Page->NomeOrgao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeOrgao" class="p_pe_lattes_usp_NomeOrgao"><?= $Page->renderFieldHeader($Page->NomeOrgao) ?></div></th>
<?php } ?>
<?php if ($Page->Area->Visible) { // Area ?>
        <th data-name="Area" class="<?= $Page->Area->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_Area" class="p_pe_lattes_usp_Area"><?= $Page->renderFieldHeader($Page->Area) ?></div></th>
<?php } ?>
<?php if ($Page->MaiorFormacaoTitulacao->Visible) { // MaiorFormacaoTitulacao ?>
        <th data-name="MaiorFormacaoTitulacao" class="<?= $Page->MaiorFormacaoTitulacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_MaiorFormacaoTitulacao" class="p_pe_lattes_usp_MaiorFormacaoTitulacao"><?= $Page->renderFieldHeader($Page->MaiorFormacaoTitulacao) ?></div></th>
<?php } ?>
<?php if ($Page->SubArea->Visible) { // SubArea ?>
        <th data-name="SubArea" class="<?= $Page->SubArea->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_SubArea" class="p_pe_lattes_usp_SubArea"><?= $Page->renderFieldHeader($Page->SubArea) ?></div></th>
<?php } ?>
<?php if ($Page->InicioTitulacao->Visible) { // InicioTitulacao ?>
        <th data-name="InicioTitulacao" class="<?= $Page->InicioTitulacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_InicioTitulacao" class="p_pe_lattes_usp_InicioTitulacao"><?= $Page->renderFieldHeader($Page->InicioTitulacao) ?></div></th>
<?php } ?>
<?php if ($Page->LocalMaiorFormacao->Visible) { // LocalMaiorFormacao ?>
        <th data-name="LocalMaiorFormacao" class="<?= $Page->LocalMaiorFormacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_LocalMaiorFormacao" class="p_pe_lattes_usp_LocalMaiorFormacao"><?= $Page->renderFieldHeader($Page->LocalMaiorFormacao) ?></div></th>
<?php } ?>
<?php if ($Page->FimTitulacao->Visible) { // FimTitulacao ?>
        <th data-name="FimTitulacao" class="<?= $Page->FimTitulacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_FimTitulacao" class="p_pe_lattes_usp_FimTitulacao"><?= $Page->renderFieldHeader($Page->FimTitulacao) ?></div></th>
<?php } ?>
<?php if ($Page->NomeDoCargoFuncao->Visible) { // NomeDoCargoFuncao ?>
        <th data-name="NomeDoCargoFuncao" class="<?= $Page->NomeDoCargoFuncao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NomeDoCargoFuncao" class="p_pe_lattes_usp_NomeDoCargoFuncao"><?= $Page->renderFieldHeader($Page->NomeDoCargoFuncao) ?></div></th>
<?php } ?>
<?php if ($Page->PossuiLivreDocencia->Visible) { // PossuiLivreDocencia ?>
        <th data-name="PossuiLivreDocencia" class="<?= $Page->PossuiLivreDocencia->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_PossuiLivreDocencia" class="p_pe_lattes_usp_PossuiLivreDocencia"><?= $Page->renderFieldHeader($Page->PossuiLivreDocencia) ?></div></th>
<?php } ?>
<?php if ($Page->InicioAtuacao->Visible) { // InicioAtuacao ?>
        <th data-name="InicioAtuacao" class="<?= $Page->InicioAtuacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_InicioAtuacao" class="p_pe_lattes_usp_InicioAtuacao"><?= $Page->renderFieldHeader($Page->InicioAtuacao) ?></div></th>
<?php } ?>
<?php if ($Page->LocalAtuacao->Visible) { // LocalAtuacao ?>
        <th data-name="LocalAtuacao" class="<?= $Page->LocalAtuacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_LocalAtuacao" class="p_pe_lattes_usp_LocalAtuacao"><?= $Page->renderFieldHeader($Page->LocalAtuacao) ?></div></th>
<?php } ?>
<?php if ($Page->FimAtuacao->Visible) { // FimAtuacao ?>
        <th data-name="FimAtuacao" class="<?= $Page->FimAtuacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_FimAtuacao" class="p_pe_lattes_usp_FimAtuacao"><?= $Page->renderFieldHeader($Page->FimAtuacao) ?></div></th>
<?php } ?>
<?php if ($Page->HorasSemanais->Visible) { // HorasSemanais ?>
        <th data-name="HorasSemanais" class="<?= $Page->HorasSemanais->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_HorasSemanais" class="p_pe_lattes_usp_HorasSemanais"><?= $Page->renderFieldHeader($Page->HorasSemanais) ?></div></th>
<?php } ?>
<?php if ($Page->Identificacao->Visible) { // Identificação ?>
        <th data-name="Identificacao" class="<?= $Page->Identificacao->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_Identificacao" class="p_pe_lattes_usp_Identificacao"><?= $Page->renderFieldHeader($Page->Identificacao) ?></div></th>
<?php } ?>
<?php if ($Page->NumVezesProfessorVisitante->Visible) { // NumVezesProfessorVisitante ?>
        <th data-name="NumVezesProfessorVisitante" class="<?= $Page->NumVezesProfessorVisitante->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_NumVezesProfessorVisitante" class="p_pe_lattes_usp_NumVezesProfessorVisitante"><?= $Page->renderFieldHeader($Page->NumVezesProfessorVisitante) ?></div></th>
<?php } ?>
<?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
        <th data-name="idLattes16" class="<?= $Page->idLattes16->headerCellClass() ?>"><div id="elh_p_pe_lattes_usp_idLattes16" class="p_pe_lattes_usp_idLattes16"><?= $Page->renderFieldHeader($Page->idLattes16) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_pe_lattes_usp",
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
    <?php if ($Page->CriterioDeResolucaoDeNomes->Visible) { // CriterioDeResolucaoDeNomes ?>
        <td data-name="CriterioDeResolucaoDeNomes"<?= $Page->CriterioDeResolucaoDeNomes->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CriterioDeResolucaoDeNomes" class="el_p_pe_lattes_usp_CriterioDeResolucaoDeNomes">
<span<?= $Page->CriterioDeResolucaoDeNomes->viewAttributes() ?>>
<?= $Page->CriterioDeResolucaoDeNomes->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeOriginal->Visible) { // NomeOriginal ?>
        <td data-name="NomeOriginal"<?= $Page->NomeOriginal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeOriginal" class="el_p_pe_lattes_usp_NomeOriginal">
<span<?= $Page->NomeOriginal->viewAttributes() ?>>
<?= $Page->NomeOriginal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->LinkLattes->Visible) { // LinkLattes ?>
        <td data-name="LinkLattes"<?= $Page->LinkLattes->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_LinkLattes" class="el_p_pe_lattes_usp_LinkLattes">
<span<?= $Page->LinkLattes->viewAttributes() ?>>
<?= $Page->LinkLattes->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeLattes->Visible) { // NomeLattes ?>
        <td data-name="NomeLattes"<?= $Page->NomeLattes->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeLattes" class="el_p_pe_lattes_usp_NomeLattes">
<span<?= $Page->NomeLattes->viewAttributes() ?>>
<?= $Page->NomeLattes->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CidadeNatal->Visible) { // CidadeNatal ?>
        <td data-name="CidadeNatal"<?= $Page->CidadeNatal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CidadeNatal" class="el_p_pe_lattes_usp_CidadeNatal">
<span<?= $Page->CidadeNatal->viewAttributes() ?>>
<?= $Page->CidadeNatal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->DataAtualizacao->Visible) { // DataAtualizacao ?>
        <td data-name="DataAtualizacao"<?= $Page->DataAtualizacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_DataAtualizacao" class="el_p_pe_lattes_usp_DataAtualizacao">
<span<?= $Page->DataAtualizacao->viewAttributes() ?>>
<?= $Page->DataAtualizacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->EstadoNatal->Visible) { // EstadoNatal ?>
        <td data-name="EstadoNatal"<?= $Page->EstadoNatal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_EstadoNatal" class="el_p_pe_lattes_usp_EstadoNatal">
<span<?= $Page->EstadoNatal->viewAttributes() ?>>
<?= $Page->EstadoNatal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Nacionalidade->Visible) { // Nacionalidade ?>
        <td data-name="Nacionalidade"<?= $Page->Nacionalidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_Nacionalidade" class="el_p_pe_lattes_usp_Nacionalidade">
<span<?= $Page->Nacionalidade->viewAttributes() ?>>
<?= $Page->Nacionalidade->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->PaisNatal->Visible) { // PaisNatal ?>
        <td data-name="PaisNatal"<?= $Page->PaisNatal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_PaisNatal" class="el_p_pe_lattes_usp_PaisNatal">
<span<?= $Page->PaisNatal->viewAttributes() ?>>
<?= $Page->PaisNatal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->EstadoEnderecoProfissional->Visible) { // EstadoEnderecoProfissional ?>
        <td data-name="EstadoEnderecoProfissional"<?= $Page->EstadoEnderecoProfissional->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_EstadoEnderecoProfissional" class="el_p_pe_lattes_usp_EstadoEnderecoProfissional">
<span<?= $Page->EstadoEnderecoProfissional->viewAttributes() ?>>
<?= $Page->EstadoEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->PaisEnderecoProfissional->Visible) { // PaisEnderecoProfissional ?>
        <td data-name="PaisEnderecoProfissional"<?= $Page->PaisEnderecoProfissional->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_PaisEnderecoProfissional" class="el_p_pe_lattes_usp_PaisEnderecoProfissional">
<span<?= $Page->PaisEnderecoProfissional->viewAttributes() ?>>
<?= $Page->PaisEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CEP->Visible) { // CEP ?>
        <td data-name="CEP"<?= $Page->CEP->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CEP" class="el_p_pe_lattes_usp_CEP">
<span<?= $Page->CEP->viewAttributes() ?>>
<?= $Page->CEP->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CidadeEnderecoProfissional->Visible) { // CidadeEnderecoProfissional ?>
        <td data-name="CidadeEnderecoProfissional"<?= $Page->CidadeEnderecoProfissional->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CidadeEnderecoProfissional" class="el_p_pe_lattes_usp_CidadeEnderecoProfissional">
<span<?= $Page->CidadeEnderecoProfissional->viewAttributes() ?>>
<?= $Page->CidadeEnderecoProfissional->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CodigoInstituicaoProfissional->Visible) { // CodigoInstituicaoProfissional ?>
        <td data-name="CodigoInstituicaoProfissional"<?= $Page->CodigoInstituicaoProfissional->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CodigoInstituicaoProfissional" class="el_p_pe_lattes_usp_CodigoInstituicaoProfissional">
<span<?= $Page->CodigoInstituicaoProfissional->viewAttributes() ?>>
<?= $Page->CodigoInstituicaoProfissional->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CodigoDepartamento->Visible) { // CodigoDepartamento ?>
        <td data-name="CodigoDepartamento"<?= $Page->CodigoDepartamento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CodigoDepartamento" class="el_p_pe_lattes_usp_CodigoDepartamento">
<span<?= $Page->CodigoDepartamento->viewAttributes() ?>>
<?= $Page->CodigoDepartamento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeDaInstituicao->Visible) { // NomeDaInstituicao ?>
        <td data-name="NomeDaInstituicao"<?= $Page->NomeDaInstituicao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeDaInstituicao" class="el_p_pe_lattes_usp_NomeDaInstituicao">
<span<?= $Page->NomeDaInstituicao->viewAttributes() ?>>
<?= $Page->NomeDaInstituicao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->CodigoOrgao->Visible) { // CodigoOrgao ?>
        <td data-name="CodigoOrgao"<?= $Page->CodigoOrgao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_CodigoOrgao" class="el_p_pe_lattes_usp_CodigoOrgao">
<span<?= $Page->CodigoOrgao->viewAttributes() ?>>
<?= $Page->CodigoOrgao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeDepartamento->Visible) { // NomeDepartamento ?>
        <td data-name="NomeDepartamento"<?= $Page->NomeDepartamento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeDepartamento" class="el_p_pe_lattes_usp_NomeDepartamento">
<span<?= $Page->NomeDepartamento->viewAttributes() ?>>
<?= $Page->NomeDepartamento->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->GrandeArea->Visible) { // GrandeArea ?>
        <td data-name="GrandeArea"<?= $Page->GrandeArea->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_GrandeArea" class="el_p_pe_lattes_usp_GrandeArea">
<span<?= $Page->GrandeArea->viewAttributes() ?>>
<?= $Page->GrandeArea->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeOrgao->Visible) { // NomeOrgao ?>
        <td data-name="NomeOrgao"<?= $Page->NomeOrgao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeOrgao" class="el_p_pe_lattes_usp_NomeOrgao">
<span<?= $Page->NomeOrgao->viewAttributes() ?>>
<?= $Page->NomeOrgao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Area->Visible) { // Area ?>
        <td data-name="Area"<?= $Page->Area->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_Area" class="el_p_pe_lattes_usp_Area">
<span<?= $Page->Area->viewAttributes() ?>>
<?= $Page->Area->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->MaiorFormacaoTitulacao->Visible) { // MaiorFormacaoTitulacao ?>
        <td data-name="MaiorFormacaoTitulacao"<?= $Page->MaiorFormacaoTitulacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_MaiorFormacaoTitulacao" class="el_p_pe_lattes_usp_MaiorFormacaoTitulacao">
<span<?= $Page->MaiorFormacaoTitulacao->viewAttributes() ?>>
<?= $Page->MaiorFormacaoTitulacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->SubArea->Visible) { // SubArea ?>
        <td data-name="SubArea"<?= $Page->SubArea->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_SubArea" class="el_p_pe_lattes_usp_SubArea">
<span<?= $Page->SubArea->viewAttributes() ?>>
<?= $Page->SubArea->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->InicioTitulacao->Visible) { // InicioTitulacao ?>
        <td data-name="InicioTitulacao"<?= $Page->InicioTitulacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_InicioTitulacao" class="el_p_pe_lattes_usp_InicioTitulacao">
<span<?= $Page->InicioTitulacao->viewAttributes() ?>>
<?= $Page->InicioTitulacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->LocalMaiorFormacao->Visible) { // LocalMaiorFormacao ?>
        <td data-name="LocalMaiorFormacao"<?= $Page->LocalMaiorFormacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_LocalMaiorFormacao" class="el_p_pe_lattes_usp_LocalMaiorFormacao">
<span<?= $Page->LocalMaiorFormacao->viewAttributes() ?>>
<?= $Page->LocalMaiorFormacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->FimTitulacao->Visible) { // FimTitulacao ?>
        <td data-name="FimTitulacao"<?= $Page->FimTitulacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_FimTitulacao" class="el_p_pe_lattes_usp_FimTitulacao">
<span<?= $Page->FimTitulacao->viewAttributes() ?>>
<?= $Page->FimTitulacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NomeDoCargoFuncao->Visible) { // NomeDoCargoFuncao ?>
        <td data-name="NomeDoCargoFuncao"<?= $Page->NomeDoCargoFuncao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NomeDoCargoFuncao" class="el_p_pe_lattes_usp_NomeDoCargoFuncao">
<span<?= $Page->NomeDoCargoFuncao->viewAttributes() ?>>
<?= $Page->NomeDoCargoFuncao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->PossuiLivreDocencia->Visible) { // PossuiLivreDocencia ?>
        <td data-name="PossuiLivreDocencia"<?= $Page->PossuiLivreDocencia->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_PossuiLivreDocencia" class="el_p_pe_lattes_usp_PossuiLivreDocencia">
<span<?= $Page->PossuiLivreDocencia->viewAttributes() ?>>
<?= $Page->PossuiLivreDocencia->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->InicioAtuacao->Visible) { // InicioAtuacao ?>
        <td data-name="InicioAtuacao"<?= $Page->InicioAtuacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_InicioAtuacao" class="el_p_pe_lattes_usp_InicioAtuacao">
<span<?= $Page->InicioAtuacao->viewAttributes() ?>>
<?= $Page->InicioAtuacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->LocalAtuacao->Visible) { // LocalAtuacao ?>
        <td data-name="LocalAtuacao"<?= $Page->LocalAtuacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_LocalAtuacao" class="el_p_pe_lattes_usp_LocalAtuacao">
<span<?= $Page->LocalAtuacao->viewAttributes() ?>>
<?= $Page->LocalAtuacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->FimAtuacao->Visible) { // FimAtuacao ?>
        <td data-name="FimAtuacao"<?= $Page->FimAtuacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_FimAtuacao" class="el_p_pe_lattes_usp_FimAtuacao">
<span<?= $Page->FimAtuacao->viewAttributes() ?>>
<?= $Page->FimAtuacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->HorasSemanais->Visible) { // HorasSemanais ?>
        <td data-name="HorasSemanais"<?= $Page->HorasSemanais->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_HorasSemanais" class="el_p_pe_lattes_usp_HorasSemanais">
<span<?= $Page->HorasSemanais->viewAttributes() ?>>
<?= $Page->HorasSemanais->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->Identificacao->Visible) { // Identificação ?>
        <td data-name="Identificacao"<?= $Page->Identificacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_Identificacao" class="el_p_pe_lattes_usp_Identificacao">
<span<?= $Page->Identificacao->viewAttributes() ?>>
<?= $Page->Identificacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->NumVezesProfessorVisitante->Visible) { // NumVezesProfessorVisitante ?>
        <td data-name="NumVezesProfessorVisitante"<?= $Page->NumVezesProfessorVisitante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_NumVezesProfessorVisitante" class="el_p_pe_lattes_usp_NumVezesProfessorVisitante">
<span<?= $Page->NumVezesProfessorVisitante->viewAttributes() ?>>
<?= $Page->NumVezesProfessorVisitante->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
        <td data-name="idLattes16"<?= $Page->idLattes16->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_lattes_usp_idLattes16" class="el_p_pe_lattes_usp_idLattes16">
<span<?= $Page->idLattes16->viewAttributes() ?>>
<?= $Page->idLattes16->getViewValue() ?></span>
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
    ew.addEventHandlers("p_pe_lattes_usp");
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
