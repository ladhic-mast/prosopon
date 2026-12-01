<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PVBeLocalSubstituirList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_v_be_local_substituir: currentTable } });
var currentForm, currentPageID;
var fp_v_be_local_substituirlist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_v_be_local_substituirlist = new ew.Form("fp_v_be_local_substituirlist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_v_be_local_substituirlist;
    fp_v_be_local_substituirlist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";

    // Add fields
    var fields = currentTable.fields;
    fp_v_be_local_substituirlist.addFields([
        ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
        ["nivel", [fields.nivel.visible && fields.nivel.required ? ew.Validators.required(fields.nivel.caption) : null], fields.nivel.isInvalid],
        ["onde", [fields.onde.visible && fields.onde.required ? ew.Validators.required(fields.onde.caption) : null], fields.onde.isInvalid],
        ["idPai", [fields.idPai.visible && fields.idPai.required ? ew.Validators.required(fields.idPai.caption) : null], fields.idPai.isInvalid],
        ["nmLocal", [fields.nmLocal.visible && fields.nmLocal.required ? ew.Validators.required(fields.nmLocal.caption) : null], fields.nmLocal.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null], fields.flagNomeCorreto.isInvalid]
    ]);

    // Form_CustomValidate
    fp_v_be_local_substituirlist.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_be_local_substituirlist.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_be_local_substituirlist.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_v_be_local_substituirlist.lists.onde = <?= $Page->onde->toClientList($Page) ?>;
    fp_v_be_local_substituirlist.lists.idPai = <?= $Page->idPai->toClientList($Page) ?>;
    fp_v_be_local_substituirlist.lists.flagNomeCorreto = <?= $Page->flagNomeCorreto->toClientList($Page) ?>;
    loadjs.done("fp_v_be_local_substituirlist");
});
var fp_v_be_local_substituirsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_v_be_local_substituirsrch = new ew.Form("fp_v_be_local_substituirsrch", "list");
    currentSearchForm = fp_v_be_local_substituirsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_v_be_local_substituirsrch.addFields([
        ["id", [], fields.id.isInvalid],
        ["nivel", [], fields.nivel.isInvalid],
        ["onde", [], fields.onde.isInvalid],
        ["idPai", [], fields.idPai.isInvalid],
        ["nmLocal", [], fields.nmLocal.isInvalid],
        ["flagNomeCorreto", [], fields.flagNomeCorreto.isInvalid]
    ]);

    // Validate form
    fp_v_be_local_substituirsrch.validate = function () {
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
    fp_v_be_local_substituirsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_be_local_substituirsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_be_local_substituirsrch.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_v_be_local_substituirsrch.lists.onde = <?= $Page->onde->toClientList($Page) ?>;
    fp_v_be_local_substituirsrch.lists.idPai = <?= $Page->idPai->toClientList($Page) ?>;

    // Filters
    fp_v_be_local_substituirsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_v_be_local_substituirsrch");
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
<form name="fp_v_be_local_substituirsrch" id="fp_v_be_local_substituirsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_v_be_local_substituirsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_v_be_local_substituir">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->nivel->Visible) { // nivel ?>
<?php
if (!$Page->nivel->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nivel" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nivel->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->nivel->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_nivel" id="z_nivel" value="=">
</div>
        </div>
        <div id="el_p_v_be_local_substituir_nivel" class="ew-search-field">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_nivel" class="ew-item-list"></div>
<selection-list hidden
    id="x_nivel"
    name="x_nivel"
    value="<?= HtmlEncode($Page->nivel->AdvancedSearch->SearchValue) ?>"
    data-type="select-one"
    data-template="tp_x_nivel"
    data-bs-target="dsl_x_nivel"
    data-repeatcolumn="5"
    class="form-control<?= $Page->nivel->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
<?php
if (!$Page->onde->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_onde" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->onde->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->onde->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_onde" id="z_onde" value="LIKE">
</div>
        </div>
        <div id="el_p_v_be_local_substituir_onde" class="ew-search-field">
<template id="tp_x_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_onde" name="x_onde" id="x_onde"<?= $Page->onde->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_onde" class="ew-item-list"></div>
<selection-list hidden
    id="x_onde"
    name="x_onde"
    value="<?= HtmlEncode($Page->onde->AdvancedSearch->SearchValue) ?>"
    data-type="select-one"
    data-template="tp_x_onde"
    data-bs-target="dsl_x_onde"
    data-repeatcolumn="5"
    class="form-control<?= $Page->onde->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
<?php
if (!$Page->idPai->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idPai" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idPai->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idPai" class="ew-search-caption ew-label"><?= $Page->idPai->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idPai" id="z_idPai" value="=">
</div>
        </div>
        <div id="el_p_v_be_local_substituir_idPai" class="ew-search-field">
    <select
        id="x_idPai"
        name="x_idPai"
        class="form-select ew-select<?= $Page->idPai->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirsrch_x_idPai"
        data-table="p_v_be_local_substituir"
        data-field="x_idPai"
        data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idPai->getPlaceHolder()) ?>"
        <?= $Page->idPai->editAttributes() ?>>
        <?= $Page->idPai->selectOptionListHtml("x_idPai") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idPai->getErrorMessage(false) ?></div>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x_idPai") ?>
<script>
loadjs.ready("fp_v_be_local_substituirsrch", function() {
    var options = { name: "x_idPai", selectId: "fp_v_be_local_substituirsrch_x_idPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirsrch.lists.idPai.lookupOptions.length) {
        options.data = { id: "x_idPai", form: "fp_v_be_local_substituirsrch" };
    } else {
        options.ajax = { id: "x_idPai", form: "fp_v_be_local_substituirsrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.idPai.selectOptions);
    ew.createSelect(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
<?php
if (!$Page->nmLocal->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmLocal" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmLocal->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmLocal" class="ew-search-caption ew-label"><?= $Page->nmLocal->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLocal" id="z_nmLocal" value="LIKE">
</div>
        </div>
        <div id="el_p_v_be_local_substituir_nmLocal" class="ew-search-field">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x_nmLocal" id="x_nmLocal" data-table="p_v_be_local_substituir" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
            <div class="ew-search-cond">
<div class="form-check"><input class="form-check-input" type="radio" id="v_nmLocal_1" name="v_nmLocal" value="AND"<?= ($Page->nmLocal->AdvancedSearch->SearchCondition != "OR") ? " checked" : "" ?>><label class="form-check-label" for="v_nmLocal_1"><?= $Language->phrase("AND") ?></label></div>
<div class="form-check"><input class="form-check-input" type="radio" id="v_nmLocal_2" name="v_nmLocal" value="OR"<?= ($Page->nmLocal->AdvancedSearch->SearchCondition == "OR") ? " checked" : "" ?>><label class="form-check-label" for="v_nmLocal_2"><?= $Language->phrase("OR") ?></label></div></div>
            <div class="ew-search-operator2">
<select name="w_nmLocal" id="w_nmLocal" class="form-select" onchange="ew.searchOperatorChanged(this);">
<option value="="<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "=" ? " selected" : "" ?>><?= $Language->phrase("EQUAL") ?></option>
<option value="&lt;&gt;"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "<>" ? " selected" : "" ?>><?= $Language->phrase("<>") ?></option>
<option value="&lt;"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "<" ? " selected" : "" ?>><?= $Language->phrase("<") ?></option>
<option value="&lt;="<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "<=" ? " selected" : "" ?>><?= $Language->phrase("<=") ?></option>
<option value="&gt;"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == ">" ? " selected" : "" ?>><?= $Language->phrase(">") ?></option>
<option value="&gt;="<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == ">=" ? " selected" : "" ?>><?= $Language->phrase(">=") ?></option>
<option value="LIKE"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "LIKE" ? " selected" : "" ?>><?= $Language->phrase("LIKE") ?></option>
<option value="NOT LIKE"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "NOT LIKE" ? " selected" : "" ?>><?= $Language->phrase("NOT LIKE") ?></option>
<option value="STARTS WITH"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "STARTS WITH" ? " selected" : "" ?>><?= $Language->phrase("STARTS WITH") ?></option>
<option value="ENDS WITH"<?= $Page->nmLocal->AdvancedSearch->SearchOperator2 == "ENDS WITH" ? " selected" : "" ?>><?= $Language->phrase("ENDS WITH") ?></option>
</select>
</div>
        </div><!-- /.ew-search-field -->
        <div id="el2_p_v_be_local_substituir_nmLocal" class="ew-search-field2">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="y_nmLocal" id="y_nmLocal" data-table="p_v_be_local_substituir" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue2 ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage(false) ?></div>
</div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_v_be_local_substituirsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_v_be_local_substituirsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_v_be_local_substituirsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_v_be_local_substituirsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_v_be_local_substituir">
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
<form name="fp_v_be_local_substituirlist" id="fp_v_be_local_substituirlist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_v_be_local_substituir">
<div id="gmp_p_v_be_local_substituir" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_v_be_local_substituirlist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->id->Visible) { // id ?>
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_id" class="p_v_be_local_substituir_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th data-name="nivel" class="<?= $Page->nivel->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_nivel" class="p_v_be_local_substituir_nivel"><?= $Page->renderFieldHeader($Page->nivel) ?></div></th>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
        <th data-name="onde" class="<?= $Page->onde->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_onde" class="p_v_be_local_substituir_onde"><?= $Page->renderFieldHeader($Page->onde) ?></div></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th data-name="idPai" class="<?= $Page->idPai->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_idPai" class="p_v_be_local_substituir_idPai"><?= $Page->renderFieldHeader($Page->idPai) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <th data-name="nmLocal" class="<?= $Page->nmLocal->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_nmLocal" class="p_v_be_local_substituir_nmLocal"><?= $Page->renderFieldHeader($Page->nmLocal) ?></div></th>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <th data-name="flagNomeCorreto" class="<?= $Page->flagNomeCorreto->headerCellClass() ?>"><div id="elh_p_v_be_local_substituir_flagNomeCorreto" class="p_v_be_local_substituir_flagNomeCorreto"><?= $Page->renderFieldHeader($Page->flagNomeCorreto) ?></div></th>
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

// Restore number of post back records
if ($CurrentForm && ($Page->isConfirm() || $Page->EventCancelled)) {
    $CurrentForm->Index = -1;
    if ($CurrentForm->hasValue($Page->FormKeyCountName) && ($Page->isGridAdd() || $Page->isGridEdit() || $Page->isConfirm())) {
        $Page->KeyCount = $CurrentForm->getValue($Page->FormKeyCountName);
        $Page->StopRecord = $Page->StartRecord + $Page->KeyCount - 1;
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
        if ($Page->isAdd() || $Page->isGridAdd() || $Page->isGridEdit() || $Page->isConfirm()) {
            $Page->RowIndex++;
            $CurrentForm->Index = $Page->RowIndex;
            if ($CurrentForm->hasValue($Page->FormActionName) && ($Page->isConfirm() || $Page->EventCancelled)) {
                $Page->RowAction = strval($CurrentForm->getValue($Page->FormActionName));
            } elseif ($Page->isGridAdd()) {
                $Page->RowAction = "insert";
            } else {
                $Page->RowAction = "";
            }
        }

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
        if ($Page->isGridEdit()) { // Grid edit
            if ($Page->EventCancelled) {
                $Page->restoreCurrentRowFormValues($Page->RowIndex); // Restore form values
            }
            if ($Page->RowAction == "insert") {
                $Page->RowType = ROWTYPE_ADD; // Render add
            } else {
                $Page->RowType = ROWTYPE_EDIT; // Render edit
            }
        }
        if ($Page->isGridEdit() && ($Page->RowType == ROWTYPE_EDIT || $Page->RowType == ROWTYPE_ADD) && $Page->EventCancelled) { // Update failed
            $Page->restoreCurrentRowFormValues($Page->RowIndex); // Restore form values
        }
        if ($Page->RowType == ROWTYPE_EDIT) { // Edit row
            $Page->EditRowCount++;
        }

        // Set up row attributes
        $Page->RowAttrs->merge([
            "data-rowindex" => $Page->RowCount,
            "id" => "r" . $Page->RowCount . "_p_v_be_local_substituir",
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

        // Skip delete row / empty row for confirm page
        if (
            $Page->RowAction != "delete" &&
            $Page->RowAction != "insertdelete" &&
            !($Page->RowAction == "insert" && $Page->isConfirm() && $Page->emptyRow())
        ) {
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
    <?php if ($Page->id->Visible) { // id ?>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_id" class="el_p_v_be_local_substituir_id"></span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_id" data-hidden="1" name="o<?= $Page->RowIndex ?>_id" id="o<?= $Page->RowIndex ?>_id" value="<?= HtmlEncode($Page->id->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_id" class="el_p_v_be_local_substituir_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_id" data-hidden="1" name="x<?= $Page->RowIndex ?>_id" id="x<?= $Page->RowIndex ?>_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_id" class="el_p_v_be_local_substituir_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } else { ?>
            <input type="hidden" data-table="p_v_be_local_substituir" data-field="x_id" data-hidden="1" name="x<?= $Page->RowIndex ?>_id" id="x<?= $Page->RowIndex ?>_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nivel" class="el_p_v_be_local_substituir_nivel">
<template id="tp_x<?= $Page->RowIndex ?>_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_nivel" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel"<?= $Page->nivel->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_nivel" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_nivel"
    name="x<?= $Page->RowIndex ?>_nivel"
    value="<?= HtmlEncode($Page->nivel->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_nivel"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_nivel"
    data-repeatcolumn="5"
    class="form-control<?= $Page->nivel->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_nivel" data-hidden="1" name="o<?= $Page->RowIndex ?>_nivel" id="o<?= $Page->RowIndex ?>_nivel" value="<?= HtmlEncode($Page->nivel->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nivel" class="el_p_v_be_local_substituir_nivel">
<template id="tp_x<?= $Page->RowIndex ?>_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_nivel" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel"<?= $Page->nivel->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_nivel" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_nivel"
    name="x<?= $Page->RowIndex ?>_nivel"
    value="<?= HtmlEncode($Page->nivel->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_nivel"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_nivel"
    data-repeatcolumn="5"
    class="form-control<?= $Page->nivel->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nivel" class="el_p_v_be_local_substituir_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->onde->Visible) { // onde ?>
        <td data-name="onde"<?= $Page->onde->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_onde" class="el_p_v_be_local_substituir_onde">
<template id="tp_x<?= $Page->RowIndex ?>_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_onde" name="x<?= $Page->RowIndex ?>_onde" id="x<?= $Page->RowIndex ?>_onde"<?= $Page->onde->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_onde" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_onde"
    name="x<?= $Page->RowIndex ?>_onde"
    value="<?= HtmlEncode($Page->onde->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_onde"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_onde"
    data-repeatcolumn="5"
    class="form-control<?= $Page->onde->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_onde" data-hidden="1" name="o<?= $Page->RowIndex ?>_onde" id="o<?= $Page->RowIndex ?>_onde" value="<?= HtmlEncode($Page->onde->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_onde" class="el_p_v_be_local_substituir_onde">
<template id="tp_x<?= $Page->RowIndex ?>_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_onde" name="x<?= $Page->RowIndex ?>_onde" id="x<?= $Page->RowIndex ?>_onde"<?= $Page->onde->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_onde" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_onde"
    name="x<?= $Page->RowIndex ?>_onde"
    value="<?= HtmlEncode($Page->onde->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_onde"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_onde"
    data-repeatcolumn="5"
    class="form-control<?= $Page->onde->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_onde" class="el_p_v_be_local_substituir_onde">
<span<?= $Page->onde->viewAttributes() ?>>
<?= $Page->onde->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_idPai" class="el_p_v_be_local_substituir_idPai">
    <select
        id="x<?= $Page->RowIndex ?>_idPai"
        name="x<?= $Page->RowIndex ?>_idPai"
        class="form-select ew-select<?= $Page->idPai->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai"
        data-table="p_v_be_local_substituir"
        data-field="x_idPai"
        data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idPai->getPlaceHolder()) ?>"
        <?= $Page->idPai->editAttributes() ?>>
        <?= $Page->idPai->selectOptionListHtml("x{$Page->RowIndex}_idPai") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_idPai") ?>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_idPai", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.idPai.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.idPai.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_idPai" data-hidden="1" name="o<?= $Page->RowIndex ?>_idPai" id="o<?= $Page->RowIndex ?>_idPai" value="<?= HtmlEncode($Page->idPai->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_idPai" class="el_p_v_be_local_substituir_idPai">
    <select
        id="x<?= $Page->RowIndex ?>_idPai"
        name="x<?= $Page->RowIndex ?>_idPai"
        class="form-select ew-select<?= $Page->idPai->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai"
        data-table="p_v_be_local_substituir"
        data-field="x_idPai"
        data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idPai->getPlaceHolder()) ?>"
        <?= $Page->idPai->editAttributes() ?>>
        <?= $Page->idPai->selectOptionListHtml("x{$Page->RowIndex}_idPai") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_idPai") ?>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_idPai", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.idPai.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.idPai.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_idPai" class="el_p_v_be_local_substituir_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <td data-name="nmLocal"<?= $Page->nmLocal->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nmLocal" class="el_p_v_be_local_substituir_nmLocal">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmLocal" id="x<?= $Page->RowIndex ?>_nmLocal" data-table="p_v_be_local_substituir" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_nmLocal" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmLocal" id="o<?= $Page->RowIndex ?>_nmLocal" value="<?= HtmlEncode($Page->nmLocal->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nmLocal" class="el_p_v_be_local_substituir_nmLocal">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmLocal" id="x<?= $Page->RowIndex ?>_nmLocal" data-table="p_v_be_local_substituir" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_nmLocal" class="el_p_v_be_local_substituir_nmLocal">
<span<?= $Page->nmLocal->viewAttributes() ?>>
<?= $Page->nmLocal->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto"<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_flagNomeCorreto" class="el_p_v_be_local_substituir_flagNomeCorreto">
    <select
        id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        class="form-select ew-select<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto"
        data-table="p_v_be_local_substituir"
        data-field="x_flagNomeCorreto"
        data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->flagNomeCorreto->getPlaceHolder()) ?>"
        <?= $Page->flagNomeCorreto->editAttributes() ?>>
        <?= $Page->flagNomeCorreto->selectOptionListHtml("x{$Page->RowIndex}_flagNomeCorreto") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_flagNomeCorreto", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.flagNomeCorreto.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.flagNomeCorreto.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_flagNomeCorreto" class="el_p_v_be_local_substituir_flagNomeCorreto">
    <select
        id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        class="form-select ew-select<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto"
        data-table="p_v_be_local_substituir"
        data-field="x_flagNomeCorreto"
        data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->flagNomeCorreto->getPlaceHolder()) ?>"
        <?= $Page->flagNomeCorreto->editAttributes() ?>>
        <?= $Page->flagNomeCorreto->selectOptionListHtml("x{$Page->RowIndex}_flagNomeCorreto") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_flagNomeCorreto", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.flagNomeCorreto.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.flagNomeCorreto.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_substituir_flagNomeCorreto" class="el_p_v_be_local_substituir_flagNomeCorreto">
<span<?= $Page->flagNomeCorreto->viewAttributes() ?>>
<?= $Page->flagNomeCorreto->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php if ($Page->RowType == ROWTYPE_ADD || $Page->RowType == ROWTYPE_EDIT) { ?>
<script>
loadjs.ready(["fp_v_be_local_substituirlist","load"], () => fp_v_be_local_substituirlist.updateLists(<?= $Page->RowIndex ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking
    if (!$Page->isGridAdd())
        if (!$Page->Recordset->EOF) {
            $Page->Recordset->moveNext();
        }
}
?>
<?php
if ($Page->isGridAdd() || $Page->isGridEdit()) {
    $Page->RowIndex = '$rowindex$';
    $Page->loadRowValues();

    // Set row properties
    $Page->resetAttributes();
    $Page->RowAttrs->merge(["data-rowindex" => $Page->RowIndex, "id" => "r0_p_v_be_local_substituir", "data-rowtype" => ROWTYPE_ADD]);
    $Page->RowAttrs->appendClass("ew-template");

    // Reset previous form error if any
    $Page->resetFormError();

    // Render row
    $Page->RowType = ROWTYPE_ADD;
    $Page->renderRow();

    // Render list options
    $Page->renderListOptions();
    $Page->StartRowCount = 0;
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowIndex);
?>
    <?php if ($Page->id->Visible) { // id ?>
        <td data-name="id">
<span id="el$rowindex$_p_v_be_local_substituir_id" class="el_p_v_be_local_substituir_id"></span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_id" data-hidden="1" name="o<?= $Page->RowIndex ?>_id" id="o<?= $Page->RowIndex ?>_id" value="<?= HtmlEncode($Page->id->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel">
<span id="el$rowindex$_p_v_be_local_substituir_nivel" class="el_p_v_be_local_substituir_nivel">
<template id="tp_x<?= $Page->RowIndex ?>_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_nivel" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel"<?= $Page->nivel->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_nivel" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_nivel"
    name="x<?= $Page->RowIndex ?>_nivel"
    value="<?= HtmlEncode($Page->nivel->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_nivel"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_nivel"
    data-repeatcolumn="5"
    class="form-control<?= $Page->nivel->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_nivel" data-hidden="1" name="o<?= $Page->RowIndex ?>_nivel" id="o<?= $Page->RowIndex ?>_nivel" value="<?= HtmlEncode($Page->nivel->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->onde->Visible) { // onde ?>
        <td data-name="onde">
<span id="el$rowindex$_p_v_be_local_substituir_onde" class="el_p_v_be_local_substituir_onde">
<template id="tp_x<?= $Page->RowIndex ?>_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_substituir" data-field="x_onde" name="x<?= $Page->RowIndex ?>_onde" id="x<?= $Page->RowIndex ?>_onde"<?= $Page->onde->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_onde" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_onde"
    name="x<?= $Page->RowIndex ?>_onde"
    value="<?= HtmlEncode($Page->onde->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_onde"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_onde"
    data-repeatcolumn="5"
    class="form-control<?= $Page->onde->isInvalidClass() ?>"
    data-table="p_v_be_local_substituir"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_onde" data-hidden="1" name="o<?= $Page->RowIndex ?>_onde" id="o<?= $Page->RowIndex ?>_onde" value="<?= HtmlEncode($Page->onde->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai">
<span id="el$rowindex$_p_v_be_local_substituir_idPai" class="el_p_v_be_local_substituir_idPai">
    <select
        id="x<?= $Page->RowIndex ?>_idPai"
        name="x<?= $Page->RowIndex ?>_idPai"
        class="form-select ew-select<?= $Page->idPai->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai"
        data-table="p_v_be_local_substituir"
        data-field="x_idPai"
        data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idPai->getPlaceHolder()) ?>"
        <?= $Page->idPai->editAttributes() ?>>
        <?= $Page->idPai->selectOptionListHtml("x{$Page->RowIndex}_idPai") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x" . $Page->RowIndex . "_idPai") ?>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_idPai", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_idPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.idPai.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_idPai", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.idPai.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_idPai" data-hidden="1" name="o<?= $Page->RowIndex ?>_idPai" id="o<?= $Page->RowIndex ?>_idPai" value="<?= HtmlEncode($Page->idPai->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <td data-name="nmLocal">
<span id="el$rowindex$_p_v_be_local_substituir_nmLocal" class="el_p_v_be_local_substituir_nmLocal">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmLocal" id="x<?= $Page->RowIndex ?>_nmLocal" data-table="p_v_be_local_substituir" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_nmLocal" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmLocal" id="o<?= $Page->RowIndex ?>_nmLocal" value="<?= HtmlEncode($Page->nmLocal->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto">
<span id="el$rowindex$_p_v_be_local_substituir_flagNomeCorreto" class="el_p_v_be_local_substituir_flagNomeCorreto">
    <select
        id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
        class="form-select ew-select<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
        data-select2-id="fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto"
        data-table="p_v_be_local_substituir"
        data-field="x_flagNomeCorreto"
        data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->flagNomeCorreto->getPlaceHolder()) ?>"
        <?= $Page->flagNomeCorreto->editAttributes() ?>>
        <?= $Page->flagNomeCorreto->selectOptionListHtml("x{$Page->RowIndex}_flagNomeCorreto") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_v_be_local_substituirlist", function() {
    var options = { name: "x<?= $Page->RowIndex ?>_flagNomeCorreto", selectId: "fp_v_be_local_substituirlist_x<?= $Page->RowIndex ?>_flagNomeCorreto" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_v_be_local_substituirlist.lists.flagNomeCorreto.lookupOptions.length) {
        options.data = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist" };
    } else {
        options.ajax = { id: "x<?= $Page->RowIndex ?>_flagNomeCorreto", form: "fp_v_be_local_substituirlist", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_v_be_local_substituir.fields.flagNomeCorreto.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_v_be_local_substituir" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowIndex);
?>
<script>
loadjs.ready(["fp_v_be_local_substituirlist","load"], () => fp_v_be_local_substituirlist.updateLists(<?= $Page->RowIndex ?>, true));
</script>
    </tr>
<?php
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if ($Page->isGridEdit()) { ?>
<input type="hidden" name="action" id="action" value="gridupdate">
<input type="hidden" name="<?= $Page->FormKeyCountName ?>" id="<?= $Page->FormKeyCountName ?>" value="<?= $Page->KeyCount ?>">
<?= $Page->MultiSelectKey ?>
<?php } ?>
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
    ew.addEventHandlers("p_v_be_local_substituir");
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
