<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeSuperadaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_superada: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_superadalist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_superadalist = new ew.Form("fp_be_localidade_superadalist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_localidade_superadalist;
    fp_be_localidade_superadalist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_localidade_superadalist");
});
var fp_be_localidade_superadasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_localidade_superadasrch = new ew.Form("fp_be_localidade_superadasrch", "list");
    currentSearchForm = fp_be_localidade_superadasrch;

    // Dynamic selection lists

    // Filters
    fp_be_localidade_superadasrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_localidade_superadasrch");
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
<form name="fp_be_localidade_superadasrch" id="fp_be_localidade_superadasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_localidade_superadasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_localidade_superada">
<div class="ew-extended-search container-fluid">
<div class="row mb-0">
    <div class="col-sm-auto px-0 pe-sm-2">
        <div class="ew-basic-search input-group">
            <input type="search" name="<?= Config("TABLE_BASIC_SEARCH") ?>" id="<?= Config("TABLE_BASIC_SEARCH") ?>" class="form-control ew-basic-search-keyword" value="<?= HtmlEncode($Page->BasicSearch->getKeyword()) ?>">
            <input type="hidden" name="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?= Config("TABLE_BASIC_SEARCH_TYPE") ?>" class="ew-basic-search-type" value="<?= HtmlEncode($Page->BasicSearch->getType()) ?>">
            <button type="button" data-bs-toggle="dropdown" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false">
                <span id="searchtype"><?= $Page->BasicSearch->getTypeNameShort() ?></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_be_localidade_superadasrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_be_localidade_superadasrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_be_localidade_superadasrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_be_localidade_superadasrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_localidade_superada">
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
<form name="fp_be_localidade_superadalist" id="fp_be_localidade_superadalist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_superada">
<div id="gmp_p_be_localidade_superada" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_localidade_superadalist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idSuperada->Visible) { // idSuperada ?>
        <th data-name="idSuperada" class="<?= $Page->idSuperada->headerCellClass() ?>"><div id="elh_p_be_localidade_superada_idSuperada" class="p_be_localidade_superada_idSuperada"><?= $Page->renderFieldHeader($Page->idSuperada) ?></div></th>
<?php } ?>
<?php if ($Page->idCorreto->Visible) { // idCorreto ?>
        <th data-name="idCorreto" class="<?= $Page->idCorreto->headerCellClass() ?>"><div id="elh_p_be_localidade_superada_idCorreto" class="p_be_localidade_superada_idCorreto"><?= $Page->renderFieldHeader($Page->idCorreto) ?></div></th>
<?php } ?>
<?php if ($Page->nmLocalOri->Visible) { // nmLocalOri ?>
        <th data-name="nmLocalOri" class="<?= $Page->nmLocalOri->headerCellClass() ?>"><div id="elh_p_be_localidade_superada_nmLocalOri" class="p_be_localidade_superada_nmLocalOri"><?= $Page->renderFieldHeader($Page->nmLocalOri) ?></div></th>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
        <th data-name="por" class="<?= $Page->por->headerCellClass() ?>"><div id="elh_p_be_localidade_superada_por" class="p_be_localidade_superada_por"><?= $Page->renderFieldHeader($Page->por) ?></div></th>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
        <th data-name="quando" class="<?= $Page->quando->headerCellClass() ?>"><div id="elh_p_be_localidade_superada_quando" class="p_be_localidade_superada_quando"><?= $Page->renderFieldHeader($Page->quando) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_localidade_superada",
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
    <?php if ($Page->idSuperada->Visible) { // idSuperada ?>
        <td data-name="idSuperada"<?= $Page->idSuperada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_superada_idSuperada" class="el_p_be_localidade_superada_idSuperada">
<span<?= $Page->idSuperada->viewAttributes() ?>>
<?= $Page->idSuperada->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idCorreto->Visible) { // idCorreto ?>
        <td data-name="idCorreto"<?= $Page->idCorreto->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_superada_idCorreto" class="el_p_be_localidade_superada_idCorreto">
<span<?= $Page->idCorreto->viewAttributes() ?>>
<?= $Page->idCorreto->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLocalOri->Visible) { // nmLocalOri ?>
        <td data-name="nmLocalOri"<?= $Page->nmLocalOri->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_superada_nmLocalOri" class="el_p_be_localidade_superada_nmLocalOri">
<span<?= $Page->nmLocalOri->viewAttributes() ?>>
<?= $Page->nmLocalOri->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->por->Visible) { // por ?>
        <td data-name="por"<?= $Page->por->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_superada_por" class="el_p_be_localidade_superada_por">
<span<?= $Page->por->viewAttributes() ?>>
<?= $Page->por->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->quando->Visible) { // quando ?>
        <td data-name="quando"<?= $Page->quando->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_localidade_superada_quando" class="el_p_be_localidade_superada_quando">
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
    ew.addEventHandlers("p_be_localidade_superada");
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
