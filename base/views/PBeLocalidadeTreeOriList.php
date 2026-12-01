<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeTreeOriList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_tree_ori: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_tree_orilist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_tree_orilist = new ew.Form("fp_be_localidade_tree_orilist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_localidade_tree_orilist;
    fp_be_localidade_tree_orilist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_localidade_tree_orilist");
});
var fp_be_localidade_tree_orisrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_localidade_tree_orisrch = new ew.Form("fp_be_localidade_tree_orisrch", "list");
    currentSearchForm = fp_be_localidade_tree_orisrch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_localidade_tree_orisrch.addFields([
        ["id", [], fields.id.isInvalid],
        ["nmLocal", [], fields.nmLocal.isInvalid],
        ["idPai", [], fields.idPai.isInvalid],
        ["onde", [], fields.onde.isInvalid],
        ["nivel", [], fields.nivel.isInvalid],
        ["idRegiaoContinente", [], fields.idRegiaoContinente.isInvalid],
        ["latitude", [], fields.latitude.isInvalid],
        ["longitude", [], fields.longitude.isInvalid]
    ]);

    // Validate form
    fp_be_localidade_tree_orisrch.validate = function () {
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
    fp_be_localidade_tree_orisrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_localidade_tree_orisrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_localidade_tree_orisrch.lists.onde = <?= $Page->onde->toClientList($Page) ?>;
    fp_be_localidade_tree_orisrch.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_be_localidade_tree_orisrch.lists.idRegiaoContinente = <?= $Page->idRegiaoContinente->toClientList($Page) ?>;

    // Filters
    fp_be_localidade_tree_orisrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_localidade_tree_orisrch");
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
<form name="fp_be_localidade_tree_orisrch" id="fp_be_localidade_tree_orisrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_localidade_tree_orisrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_localidade_tree_ori">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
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
        <div id="el_p_be_localidade_tree_ori_nmLocal" class="ew-search-field">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x_nmLocal" id="x_nmLocal" data-table="p_be_localidade_tree_ori" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage(false) ?></div>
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
        <div id="el_p_be_localidade_tree_ori_onde" class="ew-search-field">
<template id="tp_x_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_be_localidade_tree_ori" data-field="x_onde" name="x_onde" id="x_onde"<?= $Page->onde->editAttributes() ?>>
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
    data-table="p_be_localidade_tree_ori"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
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
        <div id="el_p_be_localidade_tree_ori_nivel" class="ew-search-field">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_be_localidade_tree_ori" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_be_localidade_tree_ori"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
<?php
if (!$Page->idRegiaoContinente->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idRegiaoContinente" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idRegiaoContinente->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idRegiaoContinente" class="ew-search-caption ew-label"><?= $Page->idRegiaoContinente->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idRegiaoContinente" id="z_idRegiaoContinente" value="=">
</div>
        </div>
        <div id="el_p_be_localidade_tree_ori_idRegiaoContinente" class="ew-search-field">
    <select
        id="x_idRegiaoContinente"
        name="x_idRegiaoContinente"
        class="form-select ew-select<?= $Page->idRegiaoContinente->isInvalidClass() ?>"
        data-select2-id="fp_be_localidade_tree_orisrch_x_idRegiaoContinente"
        data-table="p_be_localidade_tree_ori"
        data-field="x_idRegiaoContinente"
        data-value-separator="<?= $Page->idRegiaoContinente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idRegiaoContinente->getPlaceHolder()) ?>"
        <?= $Page->idRegiaoContinente->editAttributes() ?>>
        <?= $Page->idRegiaoContinente->selectOptionListHtml("x_idRegiaoContinente") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idRegiaoContinente->getErrorMessage(false) ?></div>
<?= $Page->idRegiaoContinente->Lookup->getParamTag($Page, "p_x_idRegiaoContinente") ?>
<script>
loadjs.ready("fp_be_localidade_tree_orisrch", function() {
    var options = { name: "x_idRegiaoContinente", selectId: "fp_be_localidade_tree_orisrch_x_idRegiaoContinente" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_localidade_tree_orisrch.lists.idRegiaoContinente.lookupOptions.length) {
        options.data = { id: "x_idRegiaoContinente", form: "fp_be_localidade_tree_orisrch" };
    } else {
        options.ajax = { id: "x_idRegiaoContinente", form: "fp_be_localidade_tree_orisrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_localidade_tree_ori.fields.idRegiaoContinente.selectOptions);
    ew.createSelect(options);
});
</script>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_be_localidade_tree_orisrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_be_localidade_tree_orisrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_be_localidade_tree_orisrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_be_localidade_tree_orisrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_localidade_tree_ori">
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
<form name="fp_be_localidade_tree_orilist" id="fp_be_localidade_tree_orilist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_tree_ori">
<div id="gmp_p_be_localidade_tree_ori" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_localidade_tree_orilist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_id" class="p_be_localidade_tree_ori_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <th data-name="nmLocal" class="<?= $Page->nmLocal->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_nmLocal" class="p_be_localidade_tree_ori_nmLocal"><?= $Page->renderFieldHeader($Page->nmLocal) ?></div></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th data-name="idPai" class="<?= $Page->idPai->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_idPai" class="p_be_localidade_tree_ori_idPai"><?= $Page->renderFieldHeader($Page->idPai) ?></div></th>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
        <th data-name="onde" class="<?= $Page->onde->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_onde" class="p_be_localidade_tree_ori_onde"><?= $Page->renderFieldHeader($Page->onde) ?></div></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th data-name="nivel" class="<?= $Page->nivel->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_nivel" class="p_be_localidade_tree_ori_nivel"><?= $Page->renderFieldHeader($Page->nivel) ?></div></th>
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
        <th data-name="idRegiaoContinente" class="<?= $Page->idRegiaoContinente->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_idRegiaoContinente" class="p_be_localidade_tree_ori_idRegiaoContinente"><?= $Page->renderFieldHeader($Page->idRegiaoContinente) ?></div></th>
<?php } ?>
<?php if ($Page->latitude->Visible) { // latitude ?>
        <th data-name="latitude" class="<?= $Page->latitude->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_latitude" class="p_be_localidade_tree_ori_latitude"><?= $Page->renderFieldHeader($Page->latitude) ?></div></th>
<?php } ?>
<?php if ($Page->longitude->Visible) { // longitude ?>
        <th data-name="longitude" class="<?= $Page->longitude->headerCellClass() ?>"><div id="elh_p_be_localidade_tree_ori_longitude" class="p_be_localidade_tree_ori_longitude"><?= $Page->renderFieldHeader($Page->longitude) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_localidade_tree_ori",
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
    <?php if ($Page->id->Visible) { // id ?>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_id" class="el_p_be_localidade_tree_ori_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <td data-name="nmLocal"<?= $Page->nmLocal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_nmLocal" class="el_p_be_localidade_tree_ori_nmLocal">
<span<?= $Page->nmLocal->viewAttributes() ?>>
<?= $Page->nmLocal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_idPai" class="el_p_be_localidade_tree_ori_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->onde->Visible) { // onde ?>
        <td data-name="onde"<?= $Page->onde->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_onde" class="el_p_be_localidade_tree_ori_onde">
<span<?= $Page->onde->viewAttributes() ?>>
<?= $Page->onde->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_nivel" class="el_p_be_localidade_tree_ori_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
        <td data-name="idRegiaoContinente"<?= $Page->idRegiaoContinente->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_idRegiaoContinente" class="el_p_be_localidade_tree_ori_idRegiaoContinente">
<span<?= $Page->idRegiaoContinente->viewAttributes() ?>>
<?= $Page->idRegiaoContinente->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->latitude->Visible) { // latitude ?>
        <td data-name="latitude"<?= $Page->latitude->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_latitude" class="el_p_be_localidade_tree_ori_latitude">
<span<?= $Page->latitude->viewAttributes() ?>>
<?= $Page->latitude->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->longitude->Visible) { // longitude ?>
        <td data-name="longitude"<?= $Page->longitude->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_tree_ori_longitude" class="el_p_be_localidade_tree_ori_longitude">
<span<?= $Page->longitude->viewAttributes() ?>>
<?= $Page->longitude->getViewValue() ?></span>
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
    ew.addEventHandlers("p_be_localidade_tree_ori");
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
