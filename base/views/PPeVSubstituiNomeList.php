<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeVSubstituiNomeList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_v_substitui_nome: currentTable } });
var currentForm, currentPageID;
var fp_pe_v_substitui_nomelist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_substitui_nomelist = new ew.Form("fp_pe_v_substitui_nomelist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_pe_v_substitui_nomelist;
    fp_pe_v_substitui_nomelist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";

    // Add fields
    var fields = currentTable.fields;
    fp_pe_v_substitui_nomelist.addFields([
        ["nmPessoa", [fields.nmPessoa.visible && fields.nmPessoa.required ? ew.Validators.required(fields.nmPessoa.caption) : null], fields.nmPessoa.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null], fields.flagNomeCorreto.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_v_substitui_nomelist.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_v_substitui_nomelist.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_pe_v_substitui_nomelist.lists.flagNomeCorreto = <?= $Page->flagNomeCorreto->toClientList($Page) ?>;
    loadjs.done("fp_pe_v_substitui_nomelist");
});
var fp_pe_v_substitui_nomesrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_pe_v_substitui_nomesrch = new ew.Form("fp_pe_v_substitui_nomesrch", "list");
    currentSearchForm = fp_pe_v_substitui_nomesrch;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_v_substitui_nomesrch.addFields([
        ["nmPessoa", [], fields.nmPessoa.isInvalid],
        ["flagNomeCorreto", [], fields.flagNomeCorreto.isInvalid]
    ]);

    // Validate form
    fp_pe_v_substitui_nomesrch.validate = function () {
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
    fp_pe_v_substitui_nomesrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_v_substitui_nomesrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_pe_v_substitui_nomesrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_pe_v_substitui_nomesrch");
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
<form name="fp_pe_v_substitui_nomesrch" id="fp_pe_v_substitui_nomesrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_pe_v_substitui_nomesrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_pe_v_substitui_nome">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
<?php
if (!$Page->nmPessoa->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmPessoa" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmPessoa->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmPessoa" class="ew-search-caption ew-label"><?= $Page->nmPessoa->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmPessoa" id="z_nmPessoa" value="LIKE">
</div>
        </div>
        <div id="el_p_pe_v_substitui_nome_nmPessoa" class="ew-search-field">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x_nmPessoa" id="x_nmPessoa" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
            <div class="ew-search-cond">
<div class="form-check"><input class="form-check-input" type="radio" id="v_nmPessoa_1" name="v_nmPessoa" value="AND"<?= ($Page->nmPessoa->AdvancedSearch->SearchCondition != "OR") ? " checked" : "" ?>><label class="form-check-label" for="v_nmPessoa_1"><?= $Language->phrase("AND") ?></label></div>
<div class="form-check"><input class="form-check-input" type="radio" id="v_nmPessoa_2" name="v_nmPessoa" value="OR"<?= ($Page->nmPessoa->AdvancedSearch->SearchCondition == "OR") ? " checked" : "" ?>><label class="form-check-label" for="v_nmPessoa_2"><?= $Language->phrase("OR") ?></label></div></div>
            <div class="ew-search-operator2">
<select name="w_nmPessoa" id="w_nmPessoa" class="form-select" onchange="ew.searchOperatorChanged(this);">
<option value="="<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "=" ? " selected" : "" ?>><?= $Language->phrase("EQUAL") ?></option>
<option value="&lt;&gt;"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "<>" ? " selected" : "" ?>><?= $Language->phrase("<>") ?></option>
<option value="&lt;"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "<" ? " selected" : "" ?>><?= $Language->phrase("<") ?></option>
<option value="&lt;="<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "<=" ? " selected" : "" ?>><?= $Language->phrase("<=") ?></option>
<option value="&gt;"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == ">" ? " selected" : "" ?>><?= $Language->phrase(">") ?></option>
<option value="&gt;="<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == ">=" ? " selected" : "" ?>><?= $Language->phrase(">=") ?></option>
<option value="LIKE"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "LIKE" ? " selected" : "" ?>><?= $Language->phrase("LIKE") ?></option>
<option value="NOT LIKE"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "NOT LIKE" ? " selected" : "" ?>><?= $Language->phrase("NOT LIKE") ?></option>
<option value="STARTS WITH"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "STARTS WITH" ? " selected" : "" ?>><?= $Language->phrase("STARTS WITH") ?></option>
<option value="ENDS WITH"<?= $Page->nmPessoa->AdvancedSearch->SearchOperator2 == "ENDS WITH" ? " selected" : "" ?>><?= $Language->phrase("ENDS WITH") ?></option>
</select>
</div>
        </div><!-- /.ew-search-field -->
        <div id="el2_p_pe_v_substitui_nome_nmPessoa" class="ew-search-field2">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="y_nmPessoa" id="y_nmPessoa" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue2 ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage(false) ?></div>
</div>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_pe_v_substitui_nome">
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
<form name="fp_pe_v_substitui_nomelist" id="fp_pe_v_substitui_nomelist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_v_substitui_nome">
<div id="gmp_p_pe_v_substitui_nome" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_pe_v_substitui_nomelist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <th data-name="nmPessoa" class="<?= $Page->nmPessoa->headerCellClass() ?>"><div id="elh_p_pe_v_substitui_nome_nmPessoa" class="p_pe_v_substitui_nome_nmPessoa"><?= $Page->renderFieldHeader($Page->nmPessoa) ?></div></th>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <th data-name="flagNomeCorreto" class="<?= $Page->flagNomeCorreto->headerCellClass() ?>"><div id="elh_p_pe_v_substitui_nome_flagNomeCorreto" class="p_pe_v_substitui_nome_flagNomeCorreto"><?= $Page->renderFieldHeader($Page->flagNomeCorreto) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_pe_v_substitui_nome",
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
    <?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <td data-name="nmPessoa"<?= $Page->nmPessoa->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_nmPessoa" class="el_p_pe_v_substitui_nome_nmPessoa">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmPessoa" id="x<?= $Page->RowIndex ?>_nmPessoa" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmPessoa" id="o<?= $Page->RowIndex ?>_nmPessoa" value="<?= HtmlEncode($Page->nmPessoa->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_nmPessoa" class="el_p_pe_v_substitui_nome_nmPessoa">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmPessoa" id="x<?= $Page->RowIndex ?>_nmPessoa" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_nmPessoa" class="el_p_pe_v_substitui_nome_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto"<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<?php if ($Page->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_flagNomeCorreto" class="el_p_pe_v_substitui_nome_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_substitui_nome" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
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
    data-table="p_pe_v_substitui_nome"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_pe_v_substitui_nome" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_flagNomeCorreto" class="el_p_pe_v_substitui_nome_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_substitui_nome" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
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
    data-table="p_pe_v_substitui_nome"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Page->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Page->RowCount ?>_p_pe_v_substitui_nome_flagNomeCorreto" class="el_p_pe_v_substitui_nome_flagNomeCorreto">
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
loadjs.ready(["fp_pe_v_substitui_nomelist","load"], () => fp_pe_v_substitui_nomelist.updateLists(<?= $Page->RowIndex ?>));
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
    $Page->RowAttrs->merge(["data-rowindex" => $Page->RowIndex, "id" => "r0_p_pe_v_substitui_nome", "data-rowtype" => ROWTYPE_ADD]);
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
    <?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <td data-name="nmPessoa">
<span id="el$rowindex$_p_pe_v_substitui_nome_nmPessoa" class="el_p_pe_v_substitui_nome_nmPessoa">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x<?= $Page->RowIndex ?>_nmPessoa" id="x<?= $Page->RowIndex ?>_nmPessoa" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_pe_v_substitui_nome" data-field="x_nmPessoa" data-hidden="1" name="o<?= $Page->RowIndex ?>_nmPessoa" id="o<?= $Page->RowIndex ?>_nmPessoa" value="<?= HtmlEncode($Page->nmPessoa->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
        <td data-name="flagNomeCorreto">
<span id="el$rowindex$_p_pe_v_substitui_nome_flagNomeCorreto" class="el_p_pe_v_substitui_nome_flagNomeCorreto">
<template id="tp_x<?= $Page->RowIndex ?>_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_substitui_nome" data-field="x_flagNomeCorreto" name="x<?= $Page->RowIndex ?>_flagNomeCorreto" id="x<?= $Page->RowIndex ?>_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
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
    data-table="p_pe_v_substitui_nome"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_pe_v_substitui_nome" data-field="x_flagNomeCorreto" data-hidden="1" name="o<?= $Page->RowIndex ?>_flagNomeCorreto" id="o<?= $Page->RowIndex ?>_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->OldValue) ?>">
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowIndex);
?>
<script>
loadjs.ready(["fp_pe_v_substitui_nomelist","load"], () => fp_pe_v_substitui_nomelist.updateLists(<?= $Page->RowIndex ?>, true));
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
    ew.addEventHandlers("p_pe_v_substitui_nome");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
