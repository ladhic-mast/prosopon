<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeVLogAcertoList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_v_log_acerto: currentTable } });
var currentForm, currentPageID;
var fp_ge_v_log_acertolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_v_log_acertolist = new ew.Form("fp_ge_v_log_acertolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_ge_v_log_acertolist;
    fp_ge_v_log_acertolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_ge_v_log_acertolist");
});
var fp_ge_v_log_acertosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_ge_v_log_acertosrch = new ew.Form("fp_ge_v_log_acertosrch", "list");
    currentSearchForm = fp_ge_v_log_acertosrch;

    // Add fields
    var fields = currentTable.fields;
    fp_ge_v_log_acertosrch.addFields([
        ["idSuperado", [ew.Validators.integer], fields.idSuperado.isInvalid],
        ["nmPessoaOri", [], fields.nmPessoaOri.isInvalid],
        ["por", [], fields.por.isInvalid],
        ["idLog", [], fields.idLog.isInvalid],
        ["nmTabela", [], fields.nmTabela.isInvalid],
        ["idChave", [], fields.idChave.isInvalid],
        ["nmCampo", [], fields.nmCampo.isInvalid],
        ["intOld", [], fields.intOld.isInvalid],
        ["intNew", [], fields.intNew.isInvalid],
        ["strOld", [], fields.strOld.isInvalid],
        ["strNew", [], fields.strNew.isInvalid],
        ["dtUpdate", [ew.Validators.datetime(fields.dtUpdate.clientFormatPattern)], fields.dtUpdate.isInvalid],
        ["nmChave", [], fields.nmChave.isInvalid]
    ]);

    // Validate form
    fp_ge_v_log_acertosrch.validate = function () {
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
    fp_ge_v_log_acertosrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_ge_v_log_acertosrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_ge_v_log_acertosrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_ge_v_log_acertosrch");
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
<form name="fp_ge_v_log_acertosrch" id="fp_ge_v_log_acertosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_ge_v_log_acertosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_ge_v_log_acerto">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
<?php
if (!$Page->idSuperado->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idSuperado" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idSuperado->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idSuperado" class="ew-search-caption ew-label"><?= $Page->idSuperado->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idSuperado" id="z_idSuperado" value="=">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_idSuperado" class="ew-search-field">
<input type="<?= $Page->idSuperado->getInputTextType() ?>" name="x_idSuperado" id="x_idSuperado" data-table="p_ge_v_log_acerto" data-field="x_idSuperado" value="<?= $Page->idSuperado->EditValue ?>"<?= $Page->idSuperado->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idSuperado->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
<?php
if (!$Page->nmPessoaOri->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmPessoaOri" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmPessoaOri->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmPessoaOri" class="ew-search-caption ew-label"><?= $Page->nmPessoaOri->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmPessoaOri" id="z_nmPessoaOri" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_nmPessoaOri" class="ew-search-field">
<input type="<?= $Page->nmPessoaOri->getInputTextType() ?>" name="x_nmPessoaOri" id="x_nmPessoaOri" data-table="p_ge_v_log_acerto" data-field="x_nmPessoaOri" value="<?= $Page->nmPessoaOri->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoaOri->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoaOri->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
<?php
if (!$Page->por->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_por" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->por->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_por" class="ew-search-caption ew-label"><?= $Page->por->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_por" id="z_por" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_por" class="ew-search-field">
<input type="<?= $Page->por->getInputTextType() ?>" name="x_por" id="x_por" data-table="p_ge_v_log_acerto" data-field="x_por" value="<?= $Page->por->EditValue ?>" size="30" maxlength="50"<?= $Page->por->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->por->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmTabela->Visible) { // nmTabela ?>
<?php
if (!$Page->nmTabela->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmTabela" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmTabela->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmTabela" class="ew-search-caption ew-label"><?= $Page->nmTabela->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmTabela" id="z_nmTabela" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_nmTabela" class="ew-search-field">
<input type="<?= $Page->nmTabela->getInputTextType() ?>" name="x_nmTabela" id="x_nmTabela" data-table="p_ge_v_log_acerto" data-field="x_nmTabela" value="<?= $Page->nmTabela->EditValue ?>" size="30" maxlength="30"<?= $Page->nmTabela->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmTabela->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmCampo->Visible) { // nmCampo ?>
<?php
if (!$Page->nmCampo->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmCampo" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmCampo->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmCampo" class="ew-search-caption ew-label"><?= $Page->nmCampo->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmCampo" id="z_nmCampo" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_nmCampo" class="ew-search-field">
<input type="<?= $Page->nmCampo->getInputTextType() ?>" name="x_nmCampo" id="x_nmCampo" data-table="p_ge_v_log_acerto" data-field="x_nmCampo" value="<?= $Page->nmCampo->EditValue ?>" size="30" maxlength="30"<?= $Page->nmCampo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmCampo->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->dtUpdate->Visible) { // dtUpdate ?>
<?php
if (!$Page->dtUpdate->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_dtUpdate" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->dtUpdate->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_dtUpdate" class="ew-search-caption ew-label"><?= $Page->dtUpdate->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_dtUpdate" id="z_dtUpdate" value="=">
</div>
        </div>
        <div id="el_p_ge_v_log_acerto_dtUpdate" class="ew-search-field">
<input type="<?= $Page->dtUpdate->getInputTextType() ?>" name="x_dtUpdate" id="x_dtUpdate" data-table="p_ge_v_log_acerto" data-field="x_dtUpdate" value="<?= $Page->dtUpdate->EditValue ?>"<?= $Page->dtUpdate->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->dtUpdate->getErrorMessage(false) ?></div>
<?php if (!$Page->dtUpdate->ReadOnly && !$Page->dtUpdate->Disabled && !isset($Page->dtUpdate->EditAttrs["readonly"]) && !isset($Page->dtUpdate->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_ge_v_log_acertosrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(0) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem()
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fas fa-chevron-right" : "fas fa-chevron-left",
                    next: ew.IS_RTL ? "fas fa-chevron-left" : "fas fa-chevron-right"
                },
                components: {
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i),
                    useTwentyfourHour: !!format.match(/H/)
                }
            },
            meta: {
                format
            }
        };
    ew.createDateTimePicker("fp_ge_v_log_acertosrch", "x_dtUpdate", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_ge_v_log_acertosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_ge_v_log_acertosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_ge_v_log_acertosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_ge_v_log_acertosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_ge_v_log_acerto">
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
<form name="fp_ge_v_log_acertolist" id="fp_ge_v_log_acertolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_v_log_acerto">
<div id="gmp_p_ge_v_log_acerto" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_ge_v_log_acertolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
        <th data-name="idSuperado" class="<?= $Page->idSuperado->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_idSuperado" class="p_ge_v_log_acerto_idSuperado"><?= $Page->renderFieldHeader($Page->idSuperado) ?></div></th>
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
        <th data-name="nmPessoaOri" class="<?= $Page->nmPessoaOri->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_nmPessoaOri" class="p_ge_v_log_acerto_nmPessoaOri"><?= $Page->renderFieldHeader($Page->nmPessoaOri) ?></div></th>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <th data-name="por" class="<?= $Page->por->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_por" class="p_ge_v_log_acerto_por"><?= $Page->renderFieldHeader($Page->por) ?></div></th>
<?php } ?>
<?php if ($Page->idLog->Visible) { // idLog ?>
        <th data-name="idLog" class="<?= $Page->idLog->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_idLog" class="p_ge_v_log_acerto_idLog"><?= $Page->renderFieldHeader($Page->idLog) ?></div></th>
<?php } ?>
<?php if ($Page->nmTabela->Visible) { // nmTabela ?>
        <th data-name="nmTabela" class="<?= $Page->nmTabela->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_nmTabela" class="p_ge_v_log_acerto_nmTabela"><?= $Page->renderFieldHeader($Page->nmTabela) ?></div></th>
<?php } ?>
<?php if ($Page->idChave->Visible) { // idChave ?>
        <th data-name="idChave" class="<?= $Page->idChave->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_idChave" class="p_ge_v_log_acerto_idChave"><?= $Page->renderFieldHeader($Page->idChave) ?></div></th>
<?php } ?>
<?php if ($Page->nmCampo->Visible) { // nmCampo ?>
        <th data-name="nmCampo" class="<?= $Page->nmCampo->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_nmCampo" class="p_ge_v_log_acerto_nmCampo"><?= $Page->renderFieldHeader($Page->nmCampo) ?></div></th>
<?php } ?>
<?php if ($Page->intOld->Visible) { // intOld ?>
        <th data-name="intOld" class="<?= $Page->intOld->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_intOld" class="p_ge_v_log_acerto_intOld"><?= $Page->renderFieldHeader($Page->intOld) ?></div></th>
<?php } ?>
<?php if ($Page->intNew->Visible) { // intNew ?>
        <th data-name="intNew" class="<?= $Page->intNew->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_intNew" class="p_ge_v_log_acerto_intNew"><?= $Page->renderFieldHeader($Page->intNew) ?></div></th>
<?php } ?>
<?php if ($Page->strOld->Visible) { // strOld ?>
        <th data-name="strOld" class="<?= $Page->strOld->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_strOld" class="p_ge_v_log_acerto_strOld"><?= $Page->renderFieldHeader($Page->strOld) ?></div></th>
<?php } ?>
<?php if ($Page->strNew->Visible) { // strNew ?>
        <th data-name="strNew" class="<?= $Page->strNew->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_strNew" class="p_ge_v_log_acerto_strNew"><?= $Page->renderFieldHeader($Page->strNew) ?></div></th>
<?php } ?>
<?php if ($Page->dtUpdate->Visible) { // dtUpdate ?>
        <th data-name="dtUpdate" class="<?= $Page->dtUpdate->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_dtUpdate" class="p_ge_v_log_acerto_dtUpdate"><?= $Page->renderFieldHeader($Page->dtUpdate) ?></div></th>
<?php } ?>
<?php if ($Page->nmChave->Visible) { // nmChave ?>
        <th data-name="nmChave" class="<?= $Page->nmChave->headerCellClass() ?>"><div id="elh_p_ge_v_log_acerto_nmChave" class="p_ge_v_log_acerto_nmChave"><?= $Page->renderFieldHeader($Page->nmChave) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_ge_v_log_acerto",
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
    <?php if ($Page->idSuperado->Visible) { // idSuperado ?>
        <td data-name="idSuperado"<?= $Page->idSuperado->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_idSuperado" class="el_p_ge_v_log_acerto_idSuperado">
<span<?= $Page->idSuperado->viewAttributes() ?>>
<?= $Page->idSuperado->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
        <td data-name="nmPessoaOri"<?= $Page->nmPessoaOri->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_nmPessoaOri" class="el_p_ge_v_log_acerto_nmPessoaOri">
<span<?= $Page->nmPessoaOri->viewAttributes() ?>>
<?= $Page->nmPessoaOri->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->por->Visible) { // por ?>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_por" class="el_p_ge_v_log_acerto_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idLog->Visible) { // idLog ?>
        <td data-name="idLog"<?= $Page->idLog->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_idLog" class="el_p_ge_v_log_acerto_idLog">
<span<?= $Page->idLog->viewAttributes() ?>>
<?= $Page->idLog->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmTabela->Visible) { // nmTabela ?>
        <td data-name="nmTabela"<?= $Page->nmTabela->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_nmTabela" class="el_p_ge_v_log_acerto_nmTabela">
<span<?= $Page->nmTabela->viewAttributes() ?>>
<?= $Page->nmTabela->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idChave->Visible) { // idChave ?>
        <td data-name="idChave"<?= $Page->idChave->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_idChave" class="el_p_ge_v_log_acerto_idChave">
<span<?= $Page->idChave->viewAttributes() ?>>
<?= $Page->idChave->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmCampo->Visible) { // nmCampo ?>
        <td data-name="nmCampo"<?= $Page->nmCampo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_nmCampo" class="el_p_ge_v_log_acerto_nmCampo">
<span<?= $Page->nmCampo->viewAttributes() ?>>
<?= $Page->nmCampo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->intOld->Visible) { // intOld ?>
        <td data-name="intOld"<?= $Page->intOld->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_intOld" class="el_p_ge_v_log_acerto_intOld">
<span<?= $Page->intOld->viewAttributes() ?>>
<?= $Page->intOld->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->intNew->Visible) { // intNew ?>
        <td data-name="intNew"<?= $Page->intNew->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_intNew" class="el_p_ge_v_log_acerto_intNew">
<span<?= $Page->intNew->viewAttributes() ?>>
<?= $Page->intNew->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->strOld->Visible) { // strOld ?>
        <td data-name="strOld"<?= $Page->strOld->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_strOld" class="el_p_ge_v_log_acerto_strOld">
<span<?= $Page->strOld->viewAttributes() ?>>
<?= $Page->strOld->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->strNew->Visible) { // strNew ?>
        <td data-name="strNew"<?= $Page->strNew->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_strNew" class="el_p_ge_v_log_acerto_strNew">
<span<?= $Page->strNew->viewAttributes() ?>>
<?= $Page->strNew->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->dtUpdate->Visible) { // dtUpdate ?>
        <td data-name="dtUpdate"<?= $Page->dtUpdate->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_dtUpdate" class="el_p_ge_v_log_acerto_dtUpdate">
<span<?= $Page->dtUpdate->viewAttributes() ?>>
<?= $Page->dtUpdate->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmChave->Visible) { // nmChave ?>
        <td data-name="nmChave"<?= $Page->nmChave->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_v_log_acerto_nmChave" class="el_p_ge_v_log_acerto_nmChave">
<span<?= $Page->nmChave->viewAttributes() ?>>
<?= $Page->nmChave->getViewValue() ?></span>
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
    ew.addEventHandlers("p_ge_v_log_acerto");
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
