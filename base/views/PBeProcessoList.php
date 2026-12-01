<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeProcessoList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_processo: currentTable } });
var currentForm, currentPageID;
var fp_be_processolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_processolist = new ew.Form("fp_be_processolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_processolist;
    fp_be_processolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_processolist");
});
var fp_be_processosrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_processosrch = new ew.Form("fp_be_processosrch", "list");
    currentSearchForm = fp_be_processosrch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_processosrch.addFields([
        ["IDnumeroProcesso", [], fields.IDnumeroProcesso.isInvalid],
        ["numeroProcesso", [], fields.numeroProcesso.isInvalid],
        ["idProcessoPai", [], fields.idProcessoPai.isInvalid]
    ]);

    // Validate form
    fp_be_processosrch.validate = function () {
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
    fp_be_processosrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_processosrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_be_processosrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_processosrch");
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
<form name="fp_be_processosrch" id="fp_be_processosrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_processosrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_processo">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
<?php
if (!$Page->numeroProcesso->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_numeroProcesso" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->numeroProcesso->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_numeroProcesso" class="ew-search-caption ew-label"><?= $Page->numeroProcesso->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_numeroProcesso" id="z_numeroProcesso" value="LIKE">
</div>
        </div>
        <div id="el_p_be_processo_numeroProcesso" class="ew-search-field">
<input type="<?= $Page->numeroProcesso->getInputTextType() ?>" name="x_numeroProcesso" id="x_numeroProcesso" data-table="p_be_processo" data-field="x_numeroProcesso" value="<?= $Page->numeroProcesso->EditValue ?>" size="30" maxlength="20"<?= $Page->numeroProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->numeroProcesso->getErrorMessage(false) ?></div>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_processo">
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
<form name="fp_be_processolist" id="fp_be_processolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_processo">
<div id="gmp_p_be_processo" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_processolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <th data-name="IDnumeroProcesso" class="<?= $Page->IDnumeroProcesso->headerCellClass() ?>"><div id="elh_p_be_processo_IDnumeroProcesso" class="p_be_processo_IDnumeroProcesso"><?= $Page->renderFieldHeader($Page->IDnumeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <th data-name="numeroProcesso" class="<?= $Page->numeroProcesso->headerCellClass() ?>"><div id="elh_p_be_processo_numeroProcesso" class="p_be_processo_numeroProcesso"><?= $Page->renderFieldHeader($Page->numeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->idProcessoPai->Visible) { // idProcessoPai ?>
        <th data-name="idProcessoPai" class="<?= $Page->idProcessoPai->headerCellClass() ?>"><div id="elh_p_be_processo_idProcessoPai" class="p_be_processo_idProcessoPai"><?= $Page->renderFieldHeader($Page->idProcessoPai) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_processo",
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
    <?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td data-name="IDnumeroProcesso"<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_IDnumeroProcesso" class="el_p_be_processo_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
        <td data-name="numeroProcesso"<?= $Page->numeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_numeroProcesso" class="el_p_be_processo_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<?= $Page->numeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->idProcessoPai->Visible) { // idProcessoPai ?>
        <td data-name="idProcessoPai"<?= $Page->idProcessoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_processo_idProcessoPai" class="el_p_be_processo_idProcessoPai">
<span<?= $Page->idProcessoPai->viewAttributes() ?>>
<?= $Page->idProcessoPai->getViewValue() ?></span>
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
    ew.addEventHandlers("p_be_processo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Startup script
    // Write your table-specific startup script here, no need to add script
    //$("a").prop("href", "admin").
});
</script>
<?php } ?>
