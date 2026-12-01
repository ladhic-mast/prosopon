<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PVBeLocalConcatList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_v_be_local_concat: currentTable } });
var currentForm, currentPageID;
var fp_v_be_local_concatlist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_v_be_local_concatlist = new ew.Form("fp_v_be_local_concatlist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_v_be_local_concatlist;
    fp_v_be_local_concatlist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_v_be_local_concatlist");
});
var fp_v_be_local_concatsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_v_be_local_concatsrch = new ew.Form("fp_v_be_local_concatsrch", "list");
    currentSearchForm = fp_v_be_local_concatsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_v_be_local_concatsrch.addFields([
        ["idLocal", [], fields.idLocal.isInvalid],
        ["onde", [], fields.onde.isInvalid],
        ["nmLocal", [], fields.nmLocal.isInvalid]
    ]);

    // Validate form
    fp_v_be_local_concatsrch.validate = function () {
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
    fp_v_be_local_concatsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_be_local_concatsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_be_local_concatsrch.lists.onde = <?= $Page->onde->toClientList($Page) ?>;

    // Filters
    fp_v_be_local_concatsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_v_be_local_concatsrch");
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
<form name="fp_v_be_local_concatsrch" id="fp_v_be_local_concatsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_v_be_local_concatsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_v_be_local_concat">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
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
        <div id="el_p_v_be_local_concat_onde" class="ew-search-field">
<template id="tp_x_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_be_local_concat" data-field="x_onde" name="x_onde" id="x_onde"<?= $Page->onde->editAttributes() ?>>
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
    data-table="p_v_be_local_concat"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage(false) ?></div>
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
        <div id="el_p_v_be_local_concat_nmLocal" class="ew-search-field">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x_nmLocal" id="x_nmLocal" data-table="p_v_be_local_concat" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="101"<?= $Page->nmLocal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_v_be_local_concatsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_v_be_local_concatsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_v_be_local_concatsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_v_be_local_concatsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_v_be_local_concat">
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
<form name="fp_v_be_local_concatlist" id="fp_v_be_local_concatlist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_v_be_local_concat">
<div id="gmp_p_v_be_local_concat" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_v_be_local_concatlist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idLocal->Visible) { // idLocal ?>
        <th data-name="idLocal" class="<?= $Page->idLocal->headerCellClass() ?>"><div id="elh_p_v_be_local_concat_idLocal" class="p_v_be_local_concat_idLocal"><?= $Page->renderFieldHeader($Page->idLocal) ?></div></th>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
        <th data-name="onde" class="<?= $Page->onde->headerCellClass() ?>"><div id="elh_p_v_be_local_concat_onde" class="p_v_be_local_concat_onde"><?= $Page->renderFieldHeader($Page->onde) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <th data-name="nmLocal" class="<?= $Page->nmLocal->headerCellClass() ?>"><div id="elh_p_v_be_local_concat_nmLocal" class="p_v_be_local_concat_nmLocal"><?= $Page->renderFieldHeader($Page->nmLocal) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_v_be_local_concat",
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
    <?php if ($Page->idLocal->Visible) { // idLocal ?>
        <td data-name="idLocal"<?= $Page->idLocal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_concat_idLocal" class="el_p_v_be_local_concat_idLocal">
<span<?= $Page->idLocal->viewAttributes() ?>>
<?= $Page->idLocal->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->onde->Visible) { // onde ?>
        <td data-name="onde"<?= $Page->onde->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_concat_onde" class="el_p_v_be_local_concat_onde">
<span<?= $Page->onde->viewAttributes() ?>>
<?= $Page->onde->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocal->Visible) { // nmLocal ?>
        <td data-name="nmLocal"<?= $Page->nmLocal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_v_be_local_concat_nmLocal" class="el_p_v_be_local_concat_nmLocal">
<span<?= $Page->nmLocal->viewAttributes() ?>>
<?= $Page->nmLocal->getViewValue() ?></span>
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
    ew.addEventHandlers("p_v_be_local_concat");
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
