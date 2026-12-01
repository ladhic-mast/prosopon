<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PAtAtributoList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_at_atributo: currentTable } });
var currentForm, currentPageID;
var fp_at_atributolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_at_atributolist = new ew.Form("fp_at_atributolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_at_atributolist;
    fp_at_atributolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_at_atributolist");
});
var fp_at_atributosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_at_atributosrch = new ew.Form("fp_at_atributosrch", "list");
    currentSearchForm = fp_at_atributosrch;

    // Add fields
    var fields = currentTable.fields;
    fp_at_atributosrch.addFields([
        ["idAtributo", [], fields.idAtributo.isInvalid],
        ["nmAtributo", [], fields.nmAtributo.isInvalid],
        ["vlAtributo", [], fields.vlAtributo.isInvalid]
    ]);

    // Validate form
    fp_at_atributosrch.validate = function () {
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
    fp_at_atributosrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_at_atributosrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_at_atributosrch.lists.nmAtributo = <?= $Page->nmAtributo->toClientList($Page) ?>;

    // Filters
    fp_at_atributosrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_at_atributosrch");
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
<form name="fp_at_atributosrch" id="fp_at_atributosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_at_atributosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_at_atributo">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
<?php
if (!$Page->nmAtributo->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmAtributo" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmAtributo->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmAtributo" class="ew-search-caption ew-label"><?= $Page->nmAtributo->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmAtributo" id="z_nmAtributo" value="LIKE">
</div>
        </div>
        <div id="el_p_at_atributo_nmAtributo" class="ew-search-field">
    <select
        id="x_nmAtributo"
        name="x_nmAtributo"
        class="form-select ew-select<?= $Page->nmAtributo->isInvalidClass() ?>"
        data-select2-id="fp_at_atributosrch_x_nmAtributo"
        data-table="p_at_atributo"
        data-field="x_nmAtributo"
        data-value-separator="<?= $Page->nmAtributo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->nmAtributo->getPlaceHolder()) ?>"
        <?= $Page->nmAtributo->editAttributes() ?>>
        <?= $Page->nmAtributo->selectOptionListHtml("x_nmAtributo") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->nmAtributo->getErrorMessage(false) ?></div>
<script>
loadjs.ready("fp_at_atributosrch", function() {
    var options = { name: "x_nmAtributo", selectId: "fp_at_atributosrch_x_nmAtributo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_at_atributosrch.lists.nmAtributo.lookupOptions.length) {
        options.data = { id: "x_nmAtributo", form: "fp_at_atributosrch" };
    } else {
        options.ajax = { id: "x_nmAtributo", form: "fp_at_atributosrch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_at_atributo.fields.nmAtributo.selectOptions);
    ew.createSelect(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
<?php
if (!$Page->vlAtributo->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_vlAtributo" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->vlAtributo->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_vlAtributo" class="ew-search-caption ew-label"><?= $Page->vlAtributo->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_vlAtributo" id="z_vlAtributo" value="LIKE">
</div>
        </div>
        <div id="el_p_at_atributo_vlAtributo" class="ew-search-field">
<input type="<?= $Page->vlAtributo->getInputTextType() ?>" name="x_vlAtributo" id="x_vlAtributo" data-table="p_at_atributo" data-field="x_vlAtributo" value="<?= $Page->vlAtributo->EditValue ?>" size="30" maxlength="50"<?= $Page->vlAtributo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->vlAtributo->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_at_atributosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_at_atributosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_at_atributosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_at_atributosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_at_atributo">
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
<form name="fp_at_atributolist" id="fp_at_atributolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_at_atributo">
<div id="gmp_p_at_atributo" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_at_atributolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idAtributo->Visible) { // idAtributo ?>
        <th data-name="idAtributo" class="<?= $Page->idAtributo->headerCellClass() ?>"><div id="elh_p_at_atributo_idAtributo" class="p_at_atributo_idAtributo"><?= $Page->renderFieldHeader($Page->idAtributo) ?></div></th>
<?php } ?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
        <th data-name="nmAtributo" class="<?= $Page->nmAtributo->headerCellClass() ?>"><div id="elh_p_at_atributo_nmAtributo" class="p_at_atributo_nmAtributo"><?= $Page->renderFieldHeader($Page->nmAtributo) ?></div></th>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
        <th data-name="vlAtributo" class="<?= $Page->vlAtributo->headerCellClass() ?>"><div id="elh_p_at_atributo_vlAtributo" class="p_at_atributo_vlAtributo"><?= $Page->renderFieldHeader($Page->vlAtributo) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_at_atributo",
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
    <?php if ($Page->idAtributo->Visible) { // idAtributo ?>
        <td data-name="idAtributo"<?= $Page->idAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_idAtributo" class="el_p_at_atributo_idAtributo">
<span<?= $Page->idAtributo->viewAttributes() ?>>
<?= $Page->idAtributo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
        <td data-name="nmAtributo"<?= $Page->nmAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_nmAtributo" class="el_p_at_atributo_nmAtributo">
<span<?= $Page->nmAtributo->viewAttributes() ?>>
<?= $Page->nmAtributo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
        <td data-name="vlAtributo"<?= $Page->vlAtributo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_at_atributo_vlAtributo" class="el_p_at_atributo_vlAtributo">
<span<?= $Page->vlAtributo->viewAttributes() ?>>
<?= $Page->vlAtributo->getViewValue() ?></span>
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
    ew.addEventHandlers("p_at_atributo");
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
