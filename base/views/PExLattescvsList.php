<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PExLattescvsList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ex_lattescvs: currentTable } });
var currentForm, currentPageID;
var fp_ex_lattescvslist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ex_lattescvslist = new ew.Form("fp_ex_lattescvslist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_ex_lattescvslist;
    fp_ex_lattescvslist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_ex_lattescvslist");
});
var fp_ex_lattescvssrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_ex_lattescvssrch = new ew.Form("fp_ex_lattescvssrch", "list");
    currentSearchForm = fp_ex_lattescvssrch;

    // Add fields
    var fields = currentTable.fields;
    fp_ex_lattescvssrch.addFields([
        ["id", [], fields.id.isInvalid],
        ["nmLattes", [], fields.nmLattes.isInvalid],
        ["titulacao", [], fields.titulacao.isInvalid],
        ["area", [], fields.area.isInvalid],
        ["instituicao", [], fields.instituicao.isInvalid],
        ["ano", [], fields.ano.isInvalid],
        ["resumo", [], fields.resumo.isInvalid],
        ["id10", [], fields.id10.isInvalid]
    ]);

    // Validate form
    fp_ex_lattescvssrch.validate = function () {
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
    fp_ex_lattescvssrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_ex_lattescvssrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_ex_lattescvssrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_ex_lattescvssrch");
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
<form name="fp_ex_lattescvssrch" id="fp_ex_lattescvssrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_ex_lattescvssrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_ex_lattescvs">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->nmLattes->Visible) { // nmLattes ?>
<?php
if (!$Page->nmLattes->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_nmLattes" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->nmLattes->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_nmLattes" class="ew-search-caption ew-label"><?= $Page->nmLattes->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLattes" id="z_nmLattes" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_nmLattes" class="ew-search-field">
<input type="<?= $Page->nmLattes->getInputTextType() ?>" name="x_nmLattes" id="x_nmLattes" data-table="p_ex_lattescvs" data-field="x_nmLattes" value="<?= $Page->nmLattes->EditValue ?>" size="30" maxlength="150"<?= $Page->nmLattes->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLattes->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->titulacao->Visible) { // titulacao ?>
<?php
if (!$Page->titulacao->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_titulacao" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->titulacao->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_titulacao" class="ew-search-caption ew-label"><?= $Page->titulacao->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_titulacao" id="z_titulacao" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_titulacao" class="ew-search-field">
<input type="<?= $Page->titulacao->getInputTextType() ?>" name="x_titulacao" id="x_titulacao" data-table="p_ex_lattescvs" data-field="x_titulacao" value="<?= $Page->titulacao->EditValue ?>" size="30" maxlength="150"<?= $Page->titulacao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->titulacao->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->area->Visible) { // area ?>
<?php
if (!$Page->area->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_area" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->area->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_area" class="ew-search-caption ew-label"><?= $Page->area->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_area" id="z_area" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_area" class="ew-search-field">
<input type="<?= $Page->area->getInputTextType() ?>" name="x_area" id="x_area" data-table="p_ex_lattescvs" data-field="x_area" value="<?= $Page->area->EditValue ?>" size="30" maxlength="100"<?= $Page->area->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->area->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->instituicao->Visible) { // instituicao ?>
<?php
if (!$Page->instituicao->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_instituicao" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->instituicao->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_instituicao" class="ew-search-caption ew-label"><?= $Page->instituicao->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_instituicao" id="z_instituicao" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_instituicao" class="ew-search-field">
<input type="<?= $Page->instituicao->getInputTextType() ?>" name="x_instituicao" id="x_instituicao" data-table="p_ex_lattescvs" data-field="x_instituicao" value="<?= $Page->instituicao->EditValue ?>" size="30" maxlength="150"<?= $Page->instituicao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->instituicao->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
<?php
if (!$Page->ano->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_ano" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->ano->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_ano" class="ew-search-caption ew-label"><?= $Page->ano->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_ano" id="z_ano" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_ano" class="ew-search-field">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_ex_lattescvs" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30" maxlength="50"<?= $Page->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ano->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->resumo->Visible) { // resumo ?>
<?php
if (!$Page->resumo->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_resumo" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->resumo->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_resumo" class="ew-search-caption ew-label"><?= $Page->resumo->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_resumo" id="z_resumo" value="LIKE">
</div>
        </div>
        <div id="el_p_ex_lattescvs_resumo" class="ew-search-field">
<input type="<?= $Page->resumo->getInputTextType() ?>" name="x_resumo" id="x_resumo" data-table="p_ex_lattescvs" data-field="x_resumo" value="<?= $Page->resumo->EditValue ?>" size="35"<?= $Page->resumo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->resumo->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_ex_lattescvssrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_ex_lattescvssrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_ex_lattescvssrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_ex_lattescvssrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_ex_lattescvs">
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
<form name="fp_ex_lattescvslist" id="fp_ex_lattescvslist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ex_lattescvs">
<div id="gmp_p_ex_lattescvs" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_ex_lattescvslist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->id->Visible) { // id ?>
        <th data-name="id" class="<?= $Page->id->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_id" class="p_ex_lattescvs_id"><?= $Page->renderFieldHeader($Page->id) ?></div></th>
<?php } ?>
<?php if ($Page->nmLattes->Visible) { // nmLattes ?>
        <th data-name="nmLattes" class="<?= $Page->nmLattes->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_nmLattes" class="p_ex_lattescvs_nmLattes"><?= $Page->renderFieldHeader($Page->nmLattes) ?></div></th>
<?php } ?>
<?php if ($Page->titulacao->Visible) { // titulacao ?>
        <th data-name="titulacao" class="<?= $Page->titulacao->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_titulacao" class="p_ex_lattescvs_titulacao"><?= $Page->renderFieldHeader($Page->titulacao) ?></div></th>
<?php } ?>
<?php if ($Page->area->Visible) { // area ?>
        <th data-name="area" class="<?= $Page->area->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_area" class="p_ex_lattescvs_area"><?= $Page->renderFieldHeader($Page->area) ?></div></th>
<?php } ?>
<?php if ($Page->instituicao->Visible) { // instituicao ?>
        <th data-name="instituicao" class="<?= $Page->instituicao->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_instituicao" class="p_ex_lattescvs_instituicao"><?= $Page->renderFieldHeader($Page->instituicao) ?></div></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Page->ano->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_ano" class="p_ex_lattescvs_ano"><?= $Page->renderFieldHeader($Page->ano) ?></div></th>
<?php } ?>
<?php if ($Page->resumo->Visible) { // resumo ?>
        <th data-name="resumo" class="<?= $Page->resumo->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_resumo" class="p_ex_lattescvs_resumo"><?= $Page->renderFieldHeader($Page->resumo) ?></div></th>
<?php } ?>
<?php if ($Page->id10->Visible) { // id10 ?>
        <th data-name="id10" class="<?= $Page->id10->headerCellClass() ?>"><div id="elh_p_ex_lattescvs_id10" class="p_ex_lattescvs_id10"><?= $Page->renderFieldHeader($Page->id10) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_ex_lattescvs",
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
    <?php if ($Page->id->Visible) { // id ?>
        <td data-name="id"<?= $Page->id->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_id" class="el_p_ex_lattescvs_id">
<span<?= $Page->id->viewAttributes() ?>>
<?= $Page->id->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->nmLattes->Visible) { // nmLattes ?>
        <td data-name="nmLattes"<?= $Page->nmLattes->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_nmLattes" class="el_p_ex_lattescvs_nmLattes">
<span<?= $Page->nmLattes->viewAttributes() ?>>
<?= $Page->nmLattes->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->titulacao->Visible) { // titulacao ?>
        <td data-name="titulacao"<?= $Page->titulacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_titulacao" class="el_p_ex_lattescvs_titulacao">
<span<?= $Page->titulacao->viewAttributes() ?>>
<?= $Page->titulacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->area->Visible) { // area ?>
        <td data-name="area"<?= $Page->area->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_area" class="el_p_ex_lattescvs_area">
<span<?= $Page->area->viewAttributes() ?>>
<?= $Page->area->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->instituicao->Visible) { // instituicao ?>
        <td data-name="instituicao"<?= $Page->instituicao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_instituicao" class="el_p_ex_lattescvs_instituicao">
<span<?= $Page->instituicao->viewAttributes() ?>>
<?= $Page->instituicao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_ano" class="el_p_ex_lattescvs_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->resumo->Visible) { // resumo ?>
        <td data-name="resumo"<?= $Page->resumo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_resumo" class="el_p_ex_lattescvs_resumo">
<span<?= $Page->resumo->viewAttributes() ?>>
<?= $Page->resumo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->id10->Visible) { // id10 ?>
        <td data-name="id10"<?= $Page->id10->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ex_lattescvs_id10" class="el_p_ex_lattescvs_id10">
<span<?= $Page->id10->viewAttributes() ?>>
<?= $Page->id10->getViewValue() ?></span>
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
    ew.addEventHandlers("p_ex_lattescvs");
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
