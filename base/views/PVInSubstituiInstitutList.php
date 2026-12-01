<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PVInSubstituiInstitutList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_v_in_substitui_institut: currentTable } });
var currentForm, currentPageID;
var fp_v_in_substitui_institutlist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_v_in_substitui_institutlist = new ew.Form("fp_v_in_substitui_institutlist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_v_in_substitui_institutlist;
    fp_v_in_substitui_institutlist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";

    // Add fields
    var fields = currentTable.fields;
    fp_v_in_substitui_institutlist.addFields([
        ["idInstit", [fields.idInstit.visible && fields.idInstit.required ? ew.Validators.required(fields.idInstit.caption) : null], fields.idInstit.isInvalid],
        ["nivel", [fields.nivel.visible && fields.nivel.required ? ew.Validators.required(fields.nivel.caption) : null], fields.nivel.isInvalid],
        ["idPai", [fields.idPai.visible && fields.idPai.required ? ew.Validators.required(fields.idPai.caption) : null], fields.idPai.isInvalid],
        ["nmInstit", [fields.nmInstit.visible && fields.nmInstit.required ? ew.Validators.required(fields.nmInstit.caption) : null], fields.nmInstit.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null], fields.flagNomeCorreto.isInvalid]
    ]);

    // Form_CustomValidate
    fp_v_in_substitui_institutlist.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_in_substitui_institutlist.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_in_substitui_institutlist.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_v_in_substitui_institutlist.lists.flagNomeCorreto = <?= $Page->flagNomeCorreto->toClientList($Page) ?>;
    loadjs.done("fp_v_in_substitui_institutlist");
});
var fp_v_in_substitui_institutsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_v_in_substitui_institutsrch = new ew.Form("fp_v_in_substitui_institutsrch", "list");
    currentSearchForm = fp_v_in_substitui_institutsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_v_in_substitui_institutsrch.addFields([
        ["idInstit", [], fields.idInstit.isInvalid],
        ["nivel", [], fields.nivel.isInvalid],
        ["idPai", [ew.Validators.integer], fields.idPai.isInvalid],
        ["nmInstit", [], fields.nmInstit.isInvalid],
        ["flagNomeCorreto", [], fields.flagNomeCorreto.isInvalid]
    ]);

    // Validate form
    fp_v_in_substitui_institutsrch.validate = function () {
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
    fp_v_in_substitui_institutsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_in_substitui_institutsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_in_substitui_institutsrch.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;

    // Filters
    fp_v_in_substitui_institutsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_v_in_substitui_institutsrch");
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
<form name="fp_v_in_substitui_institutsrch" id="fp_v_in_substitui_institutsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_v_in_substitui_institutsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_v_in_substitui_institut">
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
        <div id="el_p_v_in_substitui_institut_nivel" class="ew-search-field">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_v_in_substitui_institut"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage(false) ?></div>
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
        <div id="el_p_v_in_substitui_institut_idPai" class="ew-search-field">
<input type="<?= $Page->idPai->getInputTextType() ?>" name="x_idPai" id="x_idPai" data-table="p_v_in_substitui_institut" data-field="x_idPai" value="<?= $Page->idPai->EditValue ?>" size="10"<?= $Page->idPai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idPai->getErrorMessage(false) ?></div>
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
        <div id="el_p_v_in_substitui_institut_nmInstit" class="ew-search-field">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x_nmInstit" id="x_nmInstit" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?>>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_v_in_substitui_institutsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_v_in_substitui_institutsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_v_in_substitui_institutsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_v_in_substitui_institutsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_v_in_substitui_institut">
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
<form name="fp_v_in_substitui_institutlist" id="fp_v_in_substitui_institutlist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_v_in_substitui_institut">
<div id="gmp_p_v_in_substitui_institut" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_v_in_substitui_institutlist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="idInstit" class="<?= $Page->idInstit->headerCellClass() ?>"><div id="elh_p_v_in_substitui_institut_idInstit" class="p_v_in_substitui_institut_idInstit"><?= $Page->renderFieldHeader($Page->idInstit) ?></div></th>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
        <th data-name="nivel" class="<?= $Page->nivel->headerCellClass() ?>"><div id="elh_p_v_in_substitui_institut_nivel" class="p_v_in_substitui_institut_nivel"><?= $Page->renderFieldHeader($Page->nivel) ?></div></th>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
        <th data-name="idPai" class="<?= $Page->idPai->headerCellClass() ?>"><div id="elh_p_v_in_substitui_institut_idPai" class="p_v_in_substitui_institut_idPai"><?= $Page->renderFieldHeader($Page->idPai) ?></div></th>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <th data-name="nmInstit" class="<?= $Page->nmInstit->headerCellClass() ?>" style="min-width: 400px;"><div id="elh_p_v_in_substitui_institut_nmInstit" class="p_v_in_substitui_institut_nmInstit"><?= $Page->renderFieldHeader($Page->nmInstit) ?></div></th>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <th data-name="flagNomeCorreto" class="<?= $Page->flagNomeCorreto->headerCellClass() ?>"><div id="elh_p_v_in_substitui_institut_flagNomeCorreto" class="p_v_in_substitui_institut_flagNomeCorreto"><?= $Page->renderFieldHeader($Page->flagNomeCorreto) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_v_in_substitui_institut",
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
    <?php if ($Page->idInstit->Visible) { // idInstit ?>
        <td data-name="idInstit"<?= $Page->idInstit->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idInstit" class="el_p_v_in_substitui_institut_idInstit"></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idInstit" data-hidden="1" name="o<?= $Page->RowIndex ?>_idInstit" id="o<?= $Page->RowIndex ?>_idInstit" value="<?= HtmlEncode($Page->idInstit->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idInstit" class="el_p_v_in_substitui_institut_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idInstit->getDisplayValue($Page->idInstit->EditValue))) ?>"></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idInstit" data-hidden="1" name="x<?= $Page->RowIndex ?>_idInstit" id="x<?= $Page->RowIndex ?>_idInstit" value="<?= HtmlEncode($Page->idInstit->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idInstit" class="el_p_v_in_substitui_institut_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<?= $Page->idInstit->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } else { ?>
            <input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idInstit" data-hidden="1" name="x<?= $Page->RowIndex ?>_idInstit" id="x<?= $Page->RowIndex ?>_idInstit" value="<?= HtmlEncode($Page->idInstit->CurrentValue) ?>">
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel"<?= $Page->nivel->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nivel" class="el_p_v_in_substitui_institut_nivel">
<template id="tp_x<?= $Page->RowIndex ?>_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_nivel" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_v_in_substitui_institut"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_nivel" data-hidden="1" name="o<?= $Page->RowIndex ?>_nivel" id="o<?= $Page->RowIndex ?>_nivel" value="<?= HtmlEncode($Page->nivel->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nivel" class="el_p_v_in_substitui_institut_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->nivel->getDisplayValue($Page->nivel->EditValue) ?></span></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_nivel" data-hidden="1" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel" value="<?= HtmlEncode($Page->nivel->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nivel" class="el_p_v_in_substitui_institut_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<?= $Page->nivel->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai"<?= $Page->idPai->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idPai" class="el_p_v_in_substitui_institut_idPai">
<input type="<?= $Page->idPai->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_idPai" id="x<?= $Page->RowIndex ?>_idPai" data-table="p_v_in_substitui_institut" data-field="x_idPai" value="<?= $Page->idPai->EditValue ?>" size="10"<?= $Page->idPai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idPai" data-hidden="1" name="o<?= $Page->RowIndex ?>_idPai" id="o<?= $Page->RowIndex ?>_idPai" value="<?= HtmlEncode($Page->idPai->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idPai" class="el_p_v_in_substitui_institut_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idPai->getDisplayValue($Page->idPai->EditValue))) ?>"></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idPai" data-hidden="1" name="x<?= $Page->RowIndex ?>_idPai" id="x<?= $Page->RowIndex ?>_idPai" value="<?= HtmlEncode($Page->idPai->CurrentValue) ?>">
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_idPai" class="el_p_v_in_substitui_institut_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<?= $Page->idPai->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <td data-name="nmInstit"<?= $Page->nmInstit->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nmInstit" class="el_p_v_in_substitui_institut_nmInstit">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmInstit" id="x<?= $Page->RowIndex ?>_nmInstit" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmInstit" id="o<?= $Page->RowIndex ?>_nmInstit" value="<?= HtmlEncode($Page->nmInstit->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nmInstit" class="el_p_v_in_substitui_institut_nmInstit">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmInstit" id="x<?= $Page->RowIndex ?>_nmInstit" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_nmInstit" class="el_p_v_in_substitui_institut_nmInstit">
<span<?= $Page->nmInstit->viewAttributes() ?>>
<?= $Page->nmInstit->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto"<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_flagNomeCorreto" class="el_p_v_in_substitui_institut_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    value="<?= HtmlEncode($Page->flagNomeCorreto->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-repeatcolumn="5"
    class="form-control<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
    data-table="p_v_in_substitui_institut"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_flagNomeCorreto" class="el_p_v_in_substitui_institut_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    value="<?= HtmlEncode($Page->flagNomeCorreto->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-repeatcolumn="5"
    class="form-control<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
    data-table="p_v_in_substitui_institut"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_v_in_substitui_institut_flagNomeCorreto" class="el_p_v_in_substitui_institut_flagNomeCorreto">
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
loadjs.ready(["fp_v_in_substitui_institutlist","load"], () => fp_v_in_substitui_institutlist.updateLists(<?= $Page->RowIndex ?>));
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
    $Page->RowAttrs->merge(["data-rowindex" => $Page->RowIndex, "id" => "r0_p_v_in_substitui_institut", "data-rowtype" => ROWTYPE_ADD]);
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
    <?php if ($Page->idInstit->Visible) { // idInstit ?>
        <td data-name="idInstit">
<span id="el$rowindex$_p_v_in_substitui_institut_idInstit" class="el_p_v_in_substitui_institut_idInstit"></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idInstit" data-hidden="1" name="o<?= $Page->RowIndex ?>_idInstit" id="o<?= $Page->RowIndex ?>_idInstit" value="<?= HtmlEncode($Page->idInstit->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->nivel->Visible) { // nivel ?>
        <td data-name="nivel">
<span id="el$rowindex$_p_v_in_substitui_institut_nivel" class="el_p_v_in_substitui_institut_nivel">
<template id="tp_x<?= $Page->RowIndex ?>_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_nivel" name="x<?= $Page->RowIndex ?>_nivel" id="x<?= $Page->RowIndex ?>_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_v_in_substitui_institut"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_nivel" data-hidden="1" name="o<?= $Page->RowIndex ?>_nivel" id="o<?= $Page->RowIndex ?>_nivel" value="<?= HtmlEncode($Page->nivel->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->idPai->Visible) { // idPai ?>
        <td data-name="idPai">
<span id="el$rowindex$_p_v_in_substitui_institut_idPai" class="el_p_v_in_substitui_institut_idPai">
<input type="<?= $Page->idPai->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_idPai" id="x<?= $Page->RowIndex ?>_idPai" data-table="p_v_in_substitui_institut" data-field="x_idPai" value="<?= $Page->idPai->EditValue ?>" size="10"<?= $Page->idPai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idPai" data-hidden="1" name="o<?= $Page->RowIndex ?>_idPai" id="o<?= $Page->RowIndex ?>_idPai" value="<?= HtmlEncode($Page->idPai->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->nmInstit->Visible) { // nmInstit ?>
        <td data-name="nmInstit">
<span id="el$rowindex$_p_v_in_substitui_institut_nmInstit" class="el_p_v_in_substitui_institut_nmInstit">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmInstit" id="x<?= $Page->RowIndex ?>_nmInstit" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmInstit" id="o<?= $Page->RowIndex ?>_nmInstit" value="<?= HtmlEncode($Page->nmInstit->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto">
<span id="el$rowindex$_p_v_in_substitui_institut_flagNomeCorreto" class="el_p_v_in_substitui_institut_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    name="x<?= $Page->RowIndex ?>_flagNomeCorreto"
    value="<?= HtmlEncode($Page->flagNomeCorreto->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-bs-target="dsl_x<?= $Page->RowIndex ?>_flagNomeCorreto"
    data-repeatcolumn="5"
    class="form-control<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
    data-table="p_v_in_substitui_institut"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowIndex);
?>
<script>
loadjs.ready(["fp_v_in_substitui_institutlist","load"], () => fp_v_in_substitui_institutlist.updateLists(<?= $Page->RowIndex ?>, true));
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
    ew.addEventHandlers("p_v_in_substitui_institut");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
