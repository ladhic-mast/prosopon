<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeAuditList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_audit: currentTable } });
var currentForm, currentPageID;
var fp_ge_auditlist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_auditlist = new ew.Form("fp_ge_auditlist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_ge_auditlist;
    fp_ge_auditlist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_ge_auditlist");
});
var fp_ge_auditsrch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_ge_auditsrch = new ew.Form("fp_ge_auditsrch", "list");
    currentSearchForm = fp_ge_auditsrch;

    // Add fields
    var fields = currentTable.fields;
    fp_ge_auditsrch.addFields([
        ["idAudit", [], fields.idAudit.isInvalid],
        ["dtTransacao", [ew.Validators.datetime(fields.dtTransacao.clientFormatPattern)], fields.dtTransacao.isInvalid],
        ["y_dtTransacao", [ew.Validators.between], false],
        ["script", [], fields.script.isInvalid],
        ["usuario", [], fields.usuario.isInvalid],
        ["acao", [], fields.acao.isInvalid],
        ["tabela", [], fields.tabela.isInvalid],
        ["campo", [], fields.campo.isInvalid]
    ]);

    // Validate form
    fp_ge_auditsrch.validate = function () {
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
    fp_ge_auditsrch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_ge_auditsrch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists

    // Filters
    fp_ge_auditsrch.filterList = <?= $Page->getFilterList() ?>;
    loadjs.done("fp_ge_auditsrch");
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
<form name="fp_ge_auditsrch" id="fp_ge_auditsrch" class="ew-form ew-ext-search-form" action="<?= CurrentPageUrl(false) ?>">
<div id="fp_ge_auditsrch_search_panel" class="mb-2 mb-sm-0 <?= $Page->SearchPanelClass ?>"><!-- .ew-search-panel -->
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="p_ge_audit">
<div class="ew-extended-search container-fluid">
<div class="row mb-0<?= ($Page->SearchFieldsPerRow > 0) ? " row-cols-sm-" . $Page->SearchFieldsPerRow : "" ?>">
<?php
// Render search row
$Page->RowType = ROWTYPE_SEARCH;
$Page->resetAttributes();
$Page->renderRow();
?>
<?php if ($Page->dtTransacao->Visible) { // dtTransacao ?>
<?php
if (!$Page->dtTransacao->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_dtTransacao" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->dtTransacao->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_dtTransacao" class="ew-search-caption ew-label"><?= $Page->dtTransacao->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("BETWEEN") ?>
<input type="hidden" name="z_dtTransacao" id="z_dtTransacao" value="BETWEEN">
</div>
        </div>
        <div id="el_p_ge_audit_dtTransacao" class="ew-search-field">
<input type="<?= $Page->dtTransacao->getInputTextType() ?>" name="x_dtTransacao" id="x_dtTransacao" data-table="p_ge_audit" data-field="x_dtTransacao" value="<?= $Page->dtTransacao->EditValue ?>"<?= $Page->dtTransacao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->dtTransacao->getErrorMessage(false) ?></div>
<?php if (!$Page->dtTransacao->ReadOnly && !$Page->dtTransacao->Disabled && !isset($Page->dtTransacao->EditAttrs["readonly"]) && !isset($Page->dtTransacao->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_ge_auditsrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(1) ?>",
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
    ew.createDateTimePicker("fp_ge_auditsrch", "x_dtTransacao", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
</div>
        <div class="d-flex my-1 my-sm-0">
            <div class="ew-search-and"><label><?= $Language->phrase("AND") ?></label></div>
        </div><!-- /.ew-search-field -->
        <div id="el2_p_ge_audit_dtTransacao" class="ew-search-field2">
<input type="<?= $Page->dtTransacao->getInputTextType() ?>" name="y_dtTransacao" id="y_dtTransacao" data-table="p_ge_audit" data-field="x_dtTransacao" value="<?= $Page->dtTransacao->EditValue2 ?>"<?= $Page->dtTransacao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->dtTransacao->getErrorMessage(false) ?></div>
<?php if (!$Page->dtTransacao->ReadOnly && !$Page->dtTransacao->Disabled && !isset($Page->dtTransacao->EditAttrs["readonly"]) && !isset($Page->dtTransacao->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_ge_auditsrch", "datetimepicker"], function () {
    let format = "<?= DateFormat(1) ?>",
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
    ew.createDateTimePicker("fp_ge_auditsrch", "y_dtTransacao", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
</div>
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->script->Visible) { // script ?>
<?php
if (!$Page->script->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_script" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->script->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_script" class="ew-search-caption ew-label"><?= $Page->script->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_script" id="z_script" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_audit_script" class="ew-search-field">
<input type="<?= $Page->script->getInputTextType() ?>" name="x_script" id="x_script" data-table="p_ge_audit" data-field="x_script" value="<?= $Page->script->EditValue ?>" size="30" maxlength="255"<?= $Page->script->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->script->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->usuario->Visible) { // usuario ?>
<?php
if (!$Page->usuario->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_usuario" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->usuario->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_usuario" class="ew-search-caption ew-label"><?= $Page->usuario->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_usuario" id="z_usuario" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_audit_usuario" class="ew-search-field">
<input type="<?= $Page->usuario->getInputTextType() ?>" name="x_usuario" id="x_usuario" data-table="p_ge_audit" data-field="x_usuario" value="<?= $Page->usuario->EditValue ?>" size="30" maxlength="255"<?= $Page->usuario->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->usuario->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
<?php
if (!$Page->acao->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_acao" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->acao->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_acao" class="ew-search-caption ew-label"><?= $Page->acao->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_acao" id="z_acao" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_audit_acao" class="ew-search-field">
<input type="<?= $Page->acao->getInputTextType() ?>" name="x_acao" id="x_acao" data-table="p_ge_audit" data-field="x_acao" value="<?= $Page->acao->EditValue ?>" size="30" maxlength="255"<?= $Page->acao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->acao->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->tabela->Visible) { // tabela ?>
<?php
if (!$Page->tabela->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_tabela" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->tabela->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_tabela" class="ew-search-caption ew-label"><?= $Page->tabela->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_tabela" id="z_tabela" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_audit_tabela" class="ew-search-field">
<input type="<?= $Page->tabela->getInputTextType() ?>" name="x_tabela" id="x_tabela" data-table="p_ge_audit" data-field="x_tabela" value="<?= $Page->tabela->EditValue ?>" size="30" maxlength="255"<?= $Page->tabela->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->tabela->getErrorMessage(false) ?></div>
</div>
        <div class="d-flex my-1 my-sm-0">
        </div><!-- /.ew-search-field -->
    </div><!-- /.col-sm-auto -->
<?php } ?>
<?php if ($Page->campo->Visible) { // campo ?>
<?php
if (!$Page->campo->UseFilter) {
    $Page->SearchColumnCount++;
}
?>
    <div id="xs_campo" class="col-sm-auto d-sm-flex mb-3 px-0 pe-sm-2<?= $Page->campo->UseFilter ? " ew-filter-field" : "" ?>">
        <div class="d-flex my-1 my-sm-0">
            <label for="x_campo" class="ew-search-caption ew-label"><?= $Page->campo->caption() ?></label>
            <div class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_campo" id="z_campo" value="LIKE">
</div>
        </div>
        <div id="el_p_ge_audit_campo" class="ew-search-field">
<input type="<?= $Page->campo->getInputTextType() ?>" name="x_campo" id="x_campo" data-table="p_ge_audit" data-field="x_campo" value="<?= $Page->campo->EditValue ?>" size="30" maxlength="255"<?= $Page->campo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->campo->getErrorMessage(false) ?></div>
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
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "" ? " active" : "" ?>" form="fp_ge_auditsrch" data-ew-action="search-type"><?= $Language->phrase("QuickSearchAuto") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "=" ? " active" : "" ?>" form="fp_ge_auditsrch" data-ew-action="search-type" data-search-type="="><?= $Language->phrase("QuickSearchExact") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "AND" ? " active" : "" ?>" form="fp_ge_auditsrch" data-ew-action="search-type" data-search-type="AND"><?= $Language->phrase("QuickSearchAll") ?></button>
                <button type="button" class="dropdown-item<?= $Page->BasicSearch->getType() == "OR" ? " active" : "" ?>" form="fp_ge_auditsrch" data-ew-action="search-type" data-search-type="OR"><?= $Language->phrase("QuickSearchAny") ?></button>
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
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_ge_audit">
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
<form name="fp_ge_auditlist" id="fp_ge_auditlist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_audit">
<div id="gmp_p_ge_audit" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_ge_auditlist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
<?php if ($Page->idAudit->Visible) { // idAudit ?>
        <th data-name="idAudit" class="<?= $Page->idAudit->headerCellClass() ?>"><div id="elh_p_ge_audit_idAudit" class="p_ge_audit_idAudit"><?= $Page->renderFieldHeader($Page->idAudit) ?></div></th>
<?php } ?>
<?php if ($Page->dtTransacao->Visible) { // dtTransacao ?>
        <th data-name="dtTransacao" class="<?= $Page->dtTransacao->headerCellClass() ?>"><div id="elh_p_ge_audit_dtTransacao" class="p_ge_audit_dtTransacao"><?= $Page->renderFieldHeader($Page->dtTransacao) ?></div></th>
<?php } ?>
<?php if ($Page->script->Visible) { // script ?>
        <th data-name="script" class="<?= $Page->script->headerCellClass() ?>"><div id="elh_p_ge_audit_script" class="p_ge_audit_script"><?= $Page->renderFieldHeader($Page->script) ?></div></th>
<?php } ?>
<?php if ($Page->usuario->Visible) { // usuario ?>
        <th data-name="usuario" class="<?= $Page->usuario->headerCellClass() ?>"><div id="elh_p_ge_audit_usuario" class="p_ge_audit_usuario"><?= $Page->renderFieldHeader($Page->usuario) ?></div></th>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
        <th data-name="acao" class="<?= $Page->acao->headerCellClass() ?>"><div id="elh_p_ge_audit_acao" class="p_ge_audit_acao"><?= $Page->renderFieldHeader($Page->acao) ?></div></th>
<?php } ?>
<?php if ($Page->tabela->Visible) { // tabela ?>
        <th data-name="tabela" class="<?= $Page->tabela->headerCellClass() ?>"><div id="elh_p_ge_audit_tabela" class="p_ge_audit_tabela"><?= $Page->renderFieldHeader($Page->tabela) ?></div></th>
<?php } ?>
<?php if ($Page->campo->Visible) { // campo ?>
        <th data-name="campo" class="<?= $Page->campo->headerCellClass() ?>"><div id="elh_p_ge_audit_campo" class="p_ge_audit_campo"><?= $Page->renderFieldHeader($Page->campo) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_ge_audit",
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
    <?php if ($Page->idAudit->Visible) { // idAudit ?>
        <td data-name="idAudit"<?= $Page->idAudit->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_idAudit" class="el_p_ge_audit_idAudit">
<span<?= $Page->idAudit->viewAttributes() ?>>
<?= $Page->idAudit->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->dtTransacao->Visible) { // dtTransacao ?>
        <td data-name="dtTransacao"<?= $Page->dtTransacao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_dtTransacao" class="el_p_ge_audit_dtTransacao">
<span<?= $Page->dtTransacao->viewAttributes() ?>>
<?= $Page->dtTransacao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->script->Visible) { // script ?>
        <td data-name="script"<?= $Page->script->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_script" class="el_p_ge_audit_script">
<span<?= $Page->script->viewAttributes() ?>>
<?= $Page->script->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->usuario->Visible) { // usuario ?>
        <td data-name="usuario"<?= $Page->usuario->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_usuario" class="el_p_ge_audit_usuario">
<span<?= $Page->usuario->viewAttributes() ?>>
<?= $Page->usuario->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->acao->Visible) { // acao ?>
        <td data-name="acao"<?= $Page->acao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_acao" class="el_p_ge_audit_acao">
<span<?= $Page->acao->viewAttributes() ?>>
<?= $Page->acao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->tabela->Visible) { // tabela ?>
        <td data-name="tabela"<?= $Page->tabela->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_tabela" class="el_p_ge_audit_tabela">
<span<?= $Page->tabela->viewAttributes() ?>>
<?= $Page->tabela->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->campo->Visible) { // campo ?>
        <td data-name="campo"<?= $Page->campo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_audit_campo" class="el_p_ge_audit_campo">
<span<?= $Page->campo->viewAttributes() ?>>
<?= $Page->campo->getViewValue() ?></span>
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
    ew.addEventHandlers("p_ge_audit");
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
