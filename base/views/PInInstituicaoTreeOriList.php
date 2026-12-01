<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInInstituicaoTreeOriList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_instituicao_tree_ori: currentTable } });
var currentForm, currentPageID;
var fp_in_instituicao_tree_orilist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_instituicao_tree_orilist = new ew.Form("fp_in_instituicao_tree_orilist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_in_instituicao_tree_orilist;
    fp_in_instituicao_tree_orilist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_in_instituicao_tree_orilist");
});
var fp_in_instituicao_tree_orisrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_in_instituicao_tree_orisrch = new ew.Form("fp_in_instituicao_tree_orisrch", "list");
    currentSearchForm = fp_in_instituicao_tree_orisrch;

    // Add fields
    var fields = currentTable.fields;
    fp_in_instituicao_tree_orisrch.addFields([
        ["idInstit", [], fields.idInstit.isInvalid],
        ["idPai", [], fields.idPai.isInvalid],
        ["nivel", [], fields.nivel.isInvalid],
        ["nmInstit", [], fields.nmInstit.isInvalid]
    ]);

    // Validate form
    fp_in_instituicao_tree_orisrch.validate = function () {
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
    fp_in_instituicao_tree_orisrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_in_instituicao_tree_orisrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_in_instituicao_tree_orisrch.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;

    // Filters
    fp_in_instituicao_tree_orisrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_in_instituicao_tree_orisrch");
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
<form name="fp_in_instituicao_tree_orisrch" id="fp_in_instituicao_tree_orisrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_in_instituicao_tree_orisrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_in_instituicao_tree_ori">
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
        <div id="el_p_in_instituicao_tree_ori_nivel" class="ew-search-field">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_in_instituicao_tree_ori" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_in_instituicao_tree_ori"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
<?php
if (!$Page->nmInstit->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmInstit" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmInstit->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmInstit" class="ew-search-caption ew-label"><?= $Page->nmInstit->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmInstit" id="z_nmInstit" value="LIKE">
</div>
        </div>
        <div id="el_p_in_instituicao_tree_ori_nmInstit" class="ew-search-field">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x_nmInstit" id="x_nmInstit" data-table="p_in_instituicao_tree_ori" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_in_instituicao_tree_orisrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_in_instituicao_tree_orisrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_in_instituicao_tree_orisrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_in_instituicao_tree_orisrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_in_instituicao_tree_ori">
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
<form name="fp_in_instituicao_tree_orilist" id="fp_in_instituicao_tree_orilist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_instituicao_tree_ori">
<div id="gmp_p_in_instituicao_tree_ori" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_in_instituicao_tree_orilist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idInstit->Visible) { // idInstit ?>
        <th data-name="idInstit" class="<?= $Page->idInstit->headerCellClass() ?>"><div id="elh_p_in_instituicao_tree_ori_idInstit" class="p_in_instituicao_tree_ori_idInstit"><?= $Page->renderFieldHeader($Page->idInstit) ?></div></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th data-name="idPai" class="<?= $Page->idPai->headerCellClass() ?>"><div id="elh_p_in_instituicao_tree_ori_idPai" class="p_in_instituicao_tree_ori_idPai"><?= $Page->renderFieldHeader($Page->idPai) ?></div></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th data-name="nivel" class="<?= $Page->nivel->headerCellClass() ?>"><div id="elh_p_in_instituicao_tree_ori_nivel" class="p_in_instituicao_tree_ori_nivel"><?= $Page->renderFieldHeader($Page->nivel) ?></div></th>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <th data-name="nmInstit" class="<?= $Page->nmInstit->headerCellClass() ?>"><div id="elh_p_in_instituicao_tree_ori_nmInstit" class="p_in_instituicao_tree_ori_nmInstit"><?= $Page->renderFieldHeader($Page->nmInstit) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_in_instituicao_tree_ori",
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
    <?php if ($Page->idInstit->Visible) { // idInstit ?>
        <td data-name="idInstit"<?= $Page->idInstit->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_ori_idInstit" class="el_p_in_instituicao_tree_ori_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<?= $Page->idInstit->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_ori_idPai" class="el_p_in_instituicao_tree_ori_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_ori_nivel" class="el_p_in_instituicao_tree_ori_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <td data-name="nmInstit"<?= $Page->nmInstit->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_instituicao_tree_ori_nmInstit" class="el_p_in_instituicao_tree_ori_nmInstit">
<span<?= $Page->nmInstit->viewAttributes() ?>>
<?= $Page->nmInstit->getViewValue() ?></span>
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
    ew.addEventHandlers("p_in_instituicao_tree_ori");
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
