<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeVPessoaInfoList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_info: currentTable } });
var currentForm, currentPageID;
var fp_pe_v_pessoa_infolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_pessoa_infolist = new ew.Form("fp_pe_v_pessoa_infolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_pe_v_pessoa_infolist;
    fp_pe_v_pessoa_infolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_pe_v_pessoa_infolist");
});
var fp_pe_v_pessoa_infosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_pe_v_pessoa_infosrch = new ew.Form("fp_pe_v_pessoa_infosrch", "list");
    currentSearchForm = fp_pe_v_pessoa_infosrch;

    // Dynamic selection lists

    // Filters
    fp_pe_v_pessoa_infosrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_pe_v_pessoa_infosrch");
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
<form name="fp_pe_v_pessoa_infosrch" id="fp_pe_v_pessoa_infosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_pe_v_pessoa_infosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_pe_v_pessoa_info">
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_pe_v_pessoa_infosrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_pe_v_pessoa_infosrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_pe_v_pessoa_infosrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_pe_v_pessoa_infosrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_pe_v_pessoa_info">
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
<form name="fp_pe_v_pessoa_infolist" id="fp_pe_v_pessoa_infolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_v_pessoa_info">
<div id="gmp_p_pe_v_pessoa_info" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_pe_v_pessoa_infolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="nmPessoa" class="<?= $Page->nmPessoa->headerCellClass() ?>" style="min-width: 200px;"><div id="elh_p_pe_v_pessoa_info_nmPessoa" class="p_pe_v_pessoa_info_nmPessoa"><?= $Page->renderFieldHeader($Page->nmPessoa) ?></div></th>
<?php } ?>
<?php if ($Page->isBenef->Visible) { // isBenef ?>
        <th data-name="isBenef" class="<?= $Page->isBenef->headerCellClass() ?>" style="min-width: 150px; white-space: nowrap;"><div id="elh_p_pe_v_pessoa_info_isBenef" class="p_pe_v_pessoa_info_isBenef"><?= $Page->renderFieldHeader($Page->isBenef) ?></div></th>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <th data-name="idAreaCon" class="<?= $Page->idAreaCon->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_info_idAreaCon" class="p_pe_v_pessoa_info_idAreaCon"><?= $Page->renderFieldHeader($Page->idAreaCon) ?></div></th>
<?php } ?>
<?php if ($Page->procNmInstitut->Visible) { // procNmInstitut ?>
        <th data-name="procNmInstitut" class="<?= $Page->procNmInstitut->headerCellClass() ?>" style="min-width: 200px;"><div id="elh_p_pe_v_pessoa_info_procNmInstitut" class="p_pe_v_pessoa_info_procNmInstitut"><?= $Page->renderFieldHeader($Page->procNmInstitut) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_pe_v_pessoa_info",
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
    <?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
        <td data-name="nmPessoa"<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_info_nmPessoa" class="el_p_pe_v_pessoa_info_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<?= $Page->nmPessoa->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->isBenef->Visible) { // isBenef ?>
        <td data-name="isBenef"<?= $Page->isBenef->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_info_isBenef" class="el_p_pe_v_pessoa_info_isBenef">
<span<?= $Page->isBenef->viewAttributes() ?>>
<?= $Page->isBenef->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
        <td data-name="idAreaCon"<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_info_idAreaCon" class="el_p_pe_v_pessoa_info_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<?= $Page->idAreaCon->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->procNmInstitut->Visible) { // procNmInstitut ?>
        <td data-name="procNmInstitut"<?= $Page->procNmInstitut->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_info_procNmInstitut" class="el_p_pe_v_pessoa_info_procNmInstitut">
<span<?= $Page->procNmInstitut->viewAttributes() ?>>
<?= $Page->procNmInstitut->getViewValue() ?></span>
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
    ew.addEventHandlers("p_pe_v_pessoa_info");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script tags.
    $(document).ready(function() {
    $('.ew-highlight').hide();
    $(".ewSearchOption").hide();
    $('#psearch').attr('placeholder', 'cientista ou instituição');
    $('#psearch').width('200px');
    $('[data-toggle="tooltip"]').tooltip();
    });
    //mosta
    <?php echo $_SESSION["RESET"];$_SESSION["RESET"]=""; ?>
});
</script>
<?php } ?>
