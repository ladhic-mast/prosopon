<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInSuperadaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_superada: currentTable } });
var currentForm, currentPageID;
var fp_in_superadalist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_superadalist = new ew.Form("fp_in_superadalist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_in_superadalist;
    fp_in_superadalist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_in_superadalist");
});
var fp_in_superadasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_in_superadasrch = new ew.Form("fp_in_superadasrch", "list");
    currentSearchForm = fp_in_superadasrch;

    // Add fields
    var fields = currentTable.fields;
    fp_in_superadasrch.addFields([
        ["idSup", [], fields.idSup.isInvalid],
        ["idFica", [ew.Validators.integer], fields.idFica.isInvalid],
        ["nmSai", [], fields.nmSai.isInvalid],
        ["idSai", [], fields.idSai.isInvalid],
        ["por", [], fields.por.isInvalid],
        ["quando", [], fields.quando.isInvalid]
    ]);

    // Validate form
    fp_in_superadasrch.validate = function () {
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
    fp_in_superadasrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_in_superadasrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_in_superadasrch.lists.idFica = <?= $Page->idFica->toClientList($Page) ?>;

    // Filters
    fp_in_superadasrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_in_superadasrch");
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
<form name="fp_in_superadasrch" id="fp_in_superadasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_in_superadasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_in_superada">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->idFica->Visible) { // idFica ?>
<?php
if (!$Page->idFica->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_idFica" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->idFica->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label class="ew-search-caption ew-label"><?= $Page->idFica->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idFica" id="z_idFica" value="=">
</div>
        </div>
        <div id="el_p_in_superada_idFica" class="ew-search-field">
<?php
$onchange = $Page->idFica->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->idFica->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->idFica->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_idFica" class="ew-auto-suggest">
    <input type="<?= $Page->idFica->getInputTextType() ?>" class="form-control" name="sv_x_idFica" id="sv_x_idFica" value="<?= RemoveHtml($Page->idFica->EditValue) ?>" size="30"<?= $Page->idFica->editAttributes() ?>>
</span>
<selection-list hidden class="form-control" data-table="p_in_superada" data-field="x_idFica" data-input="sv_x_idFica" data-value-separator="<?= $Page->idFica->displayValueSeparatorAttribute() ?>" name="x_idFica" id="x_idFica" value="<?= HtmlEncode($Page->idFica->AdvancedSearch->SearchValue) ?>"<?= $onchange ?>></selection-list>
<div class="invalid-feedback"><?= $Page->idFica->getErrorMessage(false) ?></div>
<script>
loadjs.ready("fp_in_superadasrch", function() {
    fp_in_superadasrch.createAutoSuggest(Object.assign({"id":"x_idFica","forceSelect":false}, ew.vars.tables.p_in_superada.fields.idFica.autoSuggestOptions));
});
</script>
<?= $Page->idFica->Lookup->getParamTag($Page, "p_x_idFica") ?>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
<?php
if (!$Page->nmSai->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmSai" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmSai->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmSai" class="ew-search-caption ew-label"><?= $Page->nmSai->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmSai" id="z_nmSai" value="LIKE">
</div>
        </div>
        <div id="el_p_in_superada_nmSai" class="ew-search-field">
<input type="<?= $Page->nmSai->getInputTextType() ?>" name="x_nmSai" id="x_nmSai" data-table="p_in_superada" data-field="x_nmSai" value="<?= $Page->nmSai->EditValue ?>" size="30" maxlength="150"<?= $Page->nmSai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmSai->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_in_superadasrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_in_superadasrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_in_superadasrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_in_superadasrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_in_superada">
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
<form name="fp_in_superadalist" id="fp_in_superadalist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_superada">
<div id="gmp_p_in_superada" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_in_superadalist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idSup->Visible) { // idSup ?>
        <th data-name="idSup" class="<?= $Page->idSup->headerCellClass() ?>"><div id="elh_p_in_superada_idSup" class="p_in_superada_idSup"><?= $Page->renderFieldHeader($Page->idSup) ?></div></th>
<?php } ?>
<?php if ($Page->idFica->Visible) { // idFica ?>
        <th data-name="idFica" class="<?= $Page->idFica->headerCellClass() ?>"><div id="elh_p_in_superada_idFica" class="p_in_superada_idFica"><?= $Page->renderFieldHeader($Page->idFica) ?></div></th>
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
        <th data-name="nmSai" class="<?= $Page->nmSai->headerCellClass() ?>"><div id="elh_p_in_superada_nmSai" class="p_in_superada_nmSai"><?= $Page->renderFieldHeader($Page->nmSai) ?></div></th>
<?php } ?>
<?php if ($Page->idSai->Visible) { // idSai ?>
        <th data-name="idSai" class="<?= $Page->idSai->headerCellClass() ?>"><div id="elh_p_in_superada_idSai" class="p_in_superada_idSai"><?= $Page->renderFieldHeader($Page->idSai) ?></div></th>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <th data-name="por" class="<?= $Page->por->headerCellClass() ?>"><div id="elh_p_in_superada_por" class="p_in_superada_por"><?= $Page->renderFieldHeader($Page->por) ?></div></th>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <th data-name="quando" class="<?= $Page->quando->headerCellClass() ?>"><div id="elh_p_in_superada_quando" class="p_in_superada_quando"><?= $Page->renderFieldHeader($Page->quando) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_in_superada",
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
    <?php if ($Page->idSup->Visible) { // idSup ?>
        <td data-name="idSup"<?= $Page->idSup->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idSup" class="el_p_in_superada_idSup">
<span<?= $Page->idSup->viewAttributes() ?>>
<?= $Page->idSup->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idFica->Visible) { // idFica ?>
        <td data-name="idFica"<?= $Page->idFica->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idFica" class="el_p_in_superada_idFica">
<span<?= $Page->idFica->viewAttributes() ?>>
<?= $Page->idFica->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmSai->Visible) { // nmSai ?>
        <td data-name="nmSai"<?= $Page->nmSai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_nmSai" class="el_p_in_superada_nmSai">
<span<?= $Page->nmSai->viewAttributes() ?>>
<?= $Page->nmSai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idSai->Visible) { // idSai ?>
        <td data-name="idSai"<?= $Page->idSai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_idSai" class="el_p_in_superada_idSai">
<span<?= $Page->idSai->viewAttributes() ?>>
<?= $Page->idSai->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->por->Visible) { // por ?>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_por" class="el_p_in_superada_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->quando->Visible) { // quando ?>
        <td data-name="quando"<?= $Page->quando->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_in_superada_quando" class="el_p_in_superada_quando">
<span<?= $Page->quando->viewAttributes() ?>>
<?= $Page->quando->getViewValue() ?></span>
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
    ew.addEventHandlers("p_in_superada");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $(document).ready(function() {
    $('#xs_idFica').css('color', '#F85007');
    });
    $("a").prop("href", "admin")
});
</script>
<?php } ?>
