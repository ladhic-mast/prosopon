<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeVIn1Loc1List = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_v_in1_loc1: currentTable } });
var currentForm, currentPageID;
var fp_be_v_in1_loc1list;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_v_in1_loc1list = new ew.Form("fp_be_v_in1_loc1list", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_v_in1_loc1list;
    fp_be_v_in1_loc1list.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_v_in1_loc1list");
});
var fp_be_v_in1_loc1srch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_v_in1_loc1srch = new ew.Form("fp_be_v_in1_loc1srch", "list");
    currentSearchForm = fp_be_v_in1_loc1srch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_v_in1_loc1srch.addFields([
        ["idInstitN1", [], fields.idInstitN1.isInvalid],
        ["idLocalN1", [], fields.idLocalN1.isInvalid]
    ]);

    // Validate form
    fp_be_v_in1_loc1srch.validate = function () {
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
    fp_be_v_in1_loc1srch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_v_in1_loc1srch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_v_in1_loc1srch.lists.idInstitN1 = <?= $Page->idInstitN1->toClientList($Page) ?>;
    fp_be_v_in1_loc1srch.lists.idLocalN1 = <?= $Page->idLocalN1->toClientList($Page) ?>;

    // Filters
    fp_be_v_in1_loc1srch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_v_in1_loc1srch");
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
<form name="fp_be_v_in1_loc1srch" id="fp_be_v_in1_loc1srch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_v_in1_loc1srch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_v_in1_loc1">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->idInstitN1->Visible) { // idInstitN1 ?>
<?php
if (!$Page->idInstitN1->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idInstitN1" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idInstitN1->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idInstitN1" class="ew-search-caption ew-label"><?= $Page->idInstitN1->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idInstitN1" id="z_idInstitN1" value="=">
</div>
        </div>
        <div id="el_p_be_v_in1_loc1_idInstitN1" class="ew-search-field">
    <select
        id="x_idInstitN1"
        name="x_idInstitN1"
        class="form-select ew-select<?= $Page->idInstitN1->isInvalidClass() ?>"
        data-select2-id="fp_be_v_in1_loc1srch_x_idInstitN1"
        data-table="p_be_v_in1_loc1"
        data-field="x_idInstitN1"
        data-value-separator="<?= $Page->idInstitN1->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idInstitN1->getPlaceHolder()) ?>"
        <?= $Page->idInstitN1->editAttributes() ?>>
        <?= $Page->idInstitN1->selectOptionListHtml("x_idInstitN1") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idInstitN1->getErrorMessage(false) ?></div>
<?= $Page->idInstitN1->Lookup->getParamTag($Page, "p_x_idInstitN1") ?>
<script>
loadjs.ready("fp_be_v_in1_loc1srch", function() {
    var options = { name: "x_idInstitN1", selectId: "fp_be_v_in1_loc1srch_x_idInstitN1" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_v_in1_loc1srch.lists.idInstitN1.lookupOptions.length) {
        options.data = { id: "x_idInstitN1", form: "fp_be_v_in1_loc1srch" };
    } else {
        options.ajax = { id: "x_idInstitN1", form: "fp_be_v_in1_loc1srch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_v_in1_loc1.fields.idInstitN1.selectOptions);
    ew.createSelect(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->idLocalN1->Visible) { // idLocalN1 ?>
<?php
if (!$Page->idLocalN1->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idLocalN1" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idLocalN1->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_idLocalN1" class="ew-search-caption ew-label"><?= $Page->idLocalN1->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idLocalN1" id="z_idLocalN1" value="=">
</div>
        </div>
        <div id="el_p_be_v_in1_loc1_idLocalN1" class="ew-search-field">
    <select
        id="x_idLocalN1"
        name="x_idLocalN1"
        class="form-select ew-select<?= $Page->idLocalN1->isInvalidClass() ?>"
        data-select2-id="fp_be_v_in1_loc1srch_x_idLocalN1"
        data-table="p_be_v_in1_loc1"
        data-field="x_idLocalN1"
        data-value-separator="<?= $Page->idLocalN1->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idLocalN1->getPlaceHolder()) ?>"
        <?= $Page->idLocalN1->editAttributes() ?>>
        <?= $Page->idLocalN1->selectOptionListHtml("x_idLocalN1") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idLocalN1->getErrorMessage(false) ?></div>
<?= $Page->idLocalN1->Lookup->getParamTag($Page, "p_x_idLocalN1") ?>
<script>
loadjs.ready("fp_be_v_in1_loc1srch", function() {
    var options = { name: "x_idLocalN1", selectId: "fp_be_v_in1_loc1srch_x_idLocalN1" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_v_in1_loc1srch.lists.idLocalN1.lookupOptions.length) {
        options.data = { id: "x_idLocalN1", form: "fp_be_v_in1_loc1srch" };
    } else {
        options.ajax = { id: "x_idLocalN1", form: "fp_be_v_in1_loc1srch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_v_in1_loc1.fields.idLocalN1.selectOptions);
    ew.createSelect(options);
});
</script>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->SearchColumnCount > 0) { ?>
   <div class="col-sm-auto mb-3">
       <button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?= $Language->phrase("SearchBtn") ?></button>
   </div>
<?php } ?>
</div><!-- /.row -->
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_v_in1_loc1">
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
<form name="fp_be_v_in1_loc1list" id="fp_be_v_in1_loc1list" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_v_in1_loc1">
<div id="gmp_p_be_v_in1_loc1" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_v_in1_loc1list" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idInstitN1->Visible) { // idInstitN1 ?>
        <th data-name="idInstitN1" class="<?= $Page->idInstitN1->headerCellClass() ?>"><div id="elh_p_be_v_in1_loc1_idInstitN1" class="p_be_v_in1_loc1_idInstitN1"><?= $Page->renderFieldHeader($Page->idInstitN1) ?></div></th>
<?php } ?>
<?php if ($Page->idLocalN1->Visible) { // idLocalN1 ?>
        <th data-name="idLocalN1" class="<?= $Page->idLocalN1->headerCellClass() ?>"><div id="elh_p_be_v_in1_loc1_idLocalN1" class="p_be_v_in1_loc1_idLocalN1"><?= $Page->renderFieldHeader($Page->idLocalN1) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_v_in1_loc1",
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
    <?php if ($Page->idInstitN1->Visible) { // idInstitN1 ?>
        <td data-name="idInstitN1"<?= $Page->idInstitN1->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_in1_loc1_idInstitN1" class="el_p_be_v_in1_loc1_idInstitN1">
<span<?= $Page->idInstitN1->viewAttributes() ?>>
<?= $Page->idInstitN1->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idLocalN1->Visible) { // idLocalN1 ?>
        <td data-name="idLocalN1"<?= $Page->idLocalN1->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_v_in1_loc1_idLocalN1" class="el_p_be_v_in1_loc1_idLocalN1">
<span<?= $Page->idLocalN1->viewAttributes() ?>>
<?= $Page->idLocalN1->getViewValue() ?></span>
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
    ew.addEventHandlers("p_be_v_in1_loc1");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
