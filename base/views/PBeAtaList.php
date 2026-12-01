<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeAtaList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_ata: currentTable } });
var currentForm, currentPageID;
var fp_be_atalist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_atalist = new ew.Form("fp_be_atalist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_be_atalist;
    fp_be_atalist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_be_atalist");
});
var fp_be_atasrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_atasrch = new ew.Form("fp_be_atasrch", "list");
    currentSearchForm = fp_be_atasrch;

    // Add fields
    var fields = currentTable.fields;
    fp_be_atasrch.addFields([
        ["IDnumeroAta", [], fields.IDnumeroAta.isInvalid],
        ["numeroAta", [ew.Validators.integer], fields.numeroAta.isInvalid],
        ["dtAta", [ew.Validators.datetime(fields.dtAta.clientFormatPattern)], fields.dtAta.isInvalid]
    ]);

    // Validate form
    fp_be_atasrch.validate = function () {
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
    fp_be_atasrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_atasrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_be_atasrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_be_atasrch");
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
<form name="fp_be_atasrch" id="fp_be_atasrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_be_atasrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_be_ata">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
<?php
if (!$Page->numeroAta->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_numeroAta" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->numeroAta->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_numeroAta" class="ew-search-caption ew-label"><?= $Page->numeroAta->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_numeroAta" id="z_numeroAta" value="=">
</div>
        </div>
        <div id="el_p_be_ata_numeroAta" class="ew-search-field">
<input type="<?= $Page->numeroAta->getInputTextType() ?>" name="x_numeroAta" id="x_numeroAta" data-table="p_be_ata" data-field="x_numeroAta" value="<?= $Page->numeroAta->EditValue ?>" size="30"<?= $Page->numeroAta->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->numeroAta->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
<?php
if (!$Page->dtAta->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_dtAta" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->dtAta->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_dtAta" class="ew-search-caption ew-label"><?= $Page->dtAta->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_dtAta" id="z_dtAta" value="=">
</div>
        </div>
        <div id="el_p_be_ata_dtAta" class="ew-search-field">
<input type="<?= $Page->dtAta->getInputTextType() ?>" name="x_dtAta" id="x_dtAta" data-table="p_be_ata" data-field="x_dtAta" value="<?= $Page->dtAta->EditValue ?>"<?= $Page->dtAta->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->dtAta->getErrorMessage(false) ?></div>
<?php if (!$Page->dtAta->ReadOnly && !$Page->dtAta->Disabled && !isset($Page->dtAta->EditAttrs["readonly"]) && !isset($Page->dtAta->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_be_atasrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(0) ?>",
        options = {
            localization: {
                locale: ew.LANGUAGE_ID + "-u-nu-" + ew.getNumberingSystem()
            },
            display: {
                icons: {
                    previous: ew.IS_RTL ? "fas fa-chevron-right" : "fas fa-chevron-left",
                    next: ew.IS_RTL ? "fas fa-chevron-left" : "fas fa-chevron-right"
                },
                components: {
                    hours: !!format.match(/h/i),
                    minutes: !!format.match(/m/),
                    seconds: !!format.match(/s/i),
                    useTwentyfourHour: !!format.match(/H/)
                }
            },
            meta: {
                format
            }
        };
    ew.createDateTimePicker("fp_be_atasrch", "x_dtAta", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_be_ata">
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
<form name="fp_be_atalist" id="fp_be_atalist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_ata">
<div id="gmp_p_be_ata" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_be_atalist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <th data-name="IDnumeroAta" class="<?= $Page->IDnumeroAta->headerCellClass() ?>"><div id="elh_p_be_ata_IDnumeroAta" class="p_be_ata_IDnumeroAta"><?= $Page->renderFieldHeader($Page->IDnumeroAta) ?></div></th>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <th data-name="numeroAta" class="<?= $Page->numeroAta->headerCellClass() ?>"><div id="elh_p_be_ata_numeroAta" class="p_be_ata_numeroAta"><?= $Page->renderFieldHeader($Page->numeroAta) ?></div></th>
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
        <th data-name="dtAta" class="<?= $Page->dtAta->headerCellClass() ?>"><div id="elh_p_be_ata_dtAta" class="p_be_ata_dtAta"><?= $Page->renderFieldHeader($Page->dtAta) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_be_ata",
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
    <?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <td data-name="IDnumeroAta"<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_IDnumeroAta" class="el_p_be_ata_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<?= $Page->IDnumeroAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->numeroAta->Visible) { // numeroAta ?>
        <td data-name="numeroAta"<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_numeroAta" class="el_p_be_ata_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<?= $Page->numeroAta->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->dtAta->Visible) { // dtAta ?>
        <td data-name="dtAta"<?= $Page->dtAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_ata_dtAta" class="el_p_be_ata_dtAta">
<span<?= $Page->dtAta->viewAttributes() ?>>
<?= $Page->dtAta->getViewValue() ?></span>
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
    ew.addEventHandlers("p_be_ata");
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
