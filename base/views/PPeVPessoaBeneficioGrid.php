<?php

namespace PHPMaker2022\prosoponFNew;

// Set up and run Grid object
$Grid = Container("PPeVPessoaBeneficioGrid");
$Grid->run();
?>
<?php if (!$Grid->isExport()) { ?>
<script>
var fp_pe_v_pessoa_beneficiogrid;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_pessoa_beneficiogrid = new ew.Form("fp_pe_v_pessoa_beneficiogrid", "grid");
    fp_pe_v_pessoa_beneficiogrid.formKeyCountName = "<?= $Grid->FormKeyCountName ?>";

    // Add fields
    var currentTable = <?= JsonEncode($Grid->toClientVar()) ?>;
    ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_beneficio: currentTable } });
    var fields = currentTable.fields;
    fp_pe_v_pessoa_beneficiogrid.addFields([
        ["IDnumeroProcesso", [fields.IDnumeroProcesso.visible && fields.IDnumeroProcesso.required ? ew.Validators.required(fields.IDnumeroProcesso.caption) : null], fields.IDnumeroProcesso.isInvalid],
        ["IDbenefTipo", [fields.IDbenefTipo.visible && fields.IDbenefTipo.required ? ew.Validators.required(fields.IDbenefTipo.caption) : null], fields.IDbenefTipo.isInvalid],
        ["ano", [fields.ano.visible && fields.ano.required ? ew.Validators.required(fields.ano.caption) : null, ew.Validators.integer], fields.ano.isInvalid],
        ["IDcomissao", [fields.IDcomissao.visible && fields.IDcomissao.required ? ew.Validators.required(fields.IDcomissao.caption) : null], fields.IDcomissao.isInvalid],
        ["IDnomeBenefPF", [fields.IDnomeBenefPF.visible && fields.IDnomeBenefPF.required ? ew.Validators.required(fields.IDnomeBenefPF.caption) : null], fields.IDnomeBenefPF.isInvalid],
        ["IDlocaliz_InstitVinculPF", [fields.IDlocaliz_InstitVinculPF.visible && fields.IDlocaliz_InstitVinculPF.required ? ew.Validators.required(fields.IDlocaliz_InstitVinculPF.caption) : null], fields.IDlocaliz_InstitVinculPF.isInvalid],
        ["IDbenefDeliberacaoTipo", [fields.IDbenefDeliberacaoTipo.visible && fields.IDbenefDeliberacaoTipo.required ? ew.Validators.required(fields.IDbenefDeliberacaoTipo.caption) : null], fields.IDbenefDeliberacaoTipo.isInvalid]
    ]);

    // Check empty row
    fp_pe_v_pessoa_beneficiogrid.emptyRow = function (rowIndex) {
        var fobj = this.getForm(),
            fields = [["IDnumeroProcesso",false],["IDbenefTipo",false],["ano",false],["IDcomissao",false],["IDnomeBenefPF",false],["IDlocaliz_InstitVinculPF",false],["IDbenefDeliberacaoTipo",false]];
        if (fields.some(field => ew.valueChanged(fobj, rowIndex, ...field)))
            return false;
        return true;
    }

    // Form_CustomValidate
    fp_pe_v_pessoa_beneficiogrid.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_v_pessoa_beneficiogrid.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_pe_v_pessoa_beneficiogrid.lists.IDnumeroProcesso = <?= $Grid->IDnumeroProcesso->toClientList($Grid) ?>;
    fp_pe_v_pessoa_beneficiogrid.lists.IDbenefTipo = <?= $Grid->IDbenefTipo->toClientList($Grid) ?>;
    fp_pe_v_pessoa_beneficiogrid.lists.IDcomissao = <?= $Grid->IDcomissao->toClientList($Grid) ?>;
    fp_pe_v_pessoa_beneficiogrid.lists.IDnomeBenefPF = <?= $Grid->IDnomeBenefPF->toClientList($Grid) ?>;
    fp_pe_v_pessoa_beneficiogrid.lists.IDlocaliz_InstitVinculPF = <?= $Grid->IDlocaliz_InstitVinculPF->toClientList($Grid) ?>;
    fp_pe_v_pessoa_beneficiogrid.lists.IDbenefDeliberacaoTipo = <?= $Grid->IDbenefDeliberacaoTipo->toClientList($Grid) ?>;
    loadjs.done("fp_pe_v_pessoa_beneficiogrid");
});
</script>
<?php } ?>
<?php
$Grid->renderOtherOptions();
?>
<?php if ($Grid->TotalRecords > 0 || $Grid->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($Grid->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_pe_v_pessoa_beneficio">
<?php if ($Grid->ShowOtherOptions) { ?>
<div class="card-header ew-grid-upper-panel">
<?php $Grid->OtherOptions->render("body") ?>
</div>
<?php } ?>
<div id="fp_pe_v_pessoa_beneficiogrid" class="ew-form ew-list-form">
<div id="gmp_p_pe_v_pessoa_beneficio" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table id="tbl_p_pe_v_pessoa_beneficiogrid" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
<thead>
    <tr class="ew-table-header">
<?php
// Header row
$Grid->RowType = ROWTYPE_HEADER;

// Render list options
$Grid->renderListOptions();

// Render list options (header, left)
$Grid->ListOptions->render("header", "left");
?>
<?php if ($Grid->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <th data-name="IDnumeroProcesso" class="<?= $Grid->IDnumeroProcesso->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="p_pe_v_pessoa_beneficio_IDnumeroProcesso"><?= $Grid->renderFieldHeader($Grid->IDnumeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Grid->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <th data-name="IDbenefTipo" class="<?= $Grid->IDbenefTipo->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDbenefTipo" class="p_pe_v_pessoa_beneficio_IDbenefTipo"><?= $Grid->renderFieldHeader($Grid->IDbenefTipo) ?></div></th>
<?php } ?>
<?php if ($Grid->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Grid->ano->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_ano" class="p_pe_v_pessoa_beneficio_ano"><?= $Grid->renderFieldHeader($Grid->ano) ?></div></th>
<?php } ?>
<?php if ($Grid->IDcomissao->Visible) { // IDcomissao ?>
        <th data-name="IDcomissao" class="<?= $Grid->IDcomissao->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDcomissao" class="p_pe_v_pessoa_beneficio_IDcomissao"><?= $Grid->renderFieldHeader($Grid->IDcomissao) ?></div></th>
<?php } ?>
<?php if ($Grid->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <th data-name="IDnomeBenefPF" class="<?= $Grid->IDnomeBenefPF->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="p_pe_v_pessoa_beneficio_IDnomeBenefPF"><?= $Grid->renderFieldHeader($Grid->IDnomeBenefPF) ?></div></th>
<?php } ?>
<?php if ($Grid->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <th data-name="IDlocaliz_InstitVinculPF" class="<?= $Grid->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF"><?= $Grid->renderFieldHeader($Grid->IDlocaliz_InstitVinculPF) ?></div></th>
<?php } ?>
<?php if ($Grid->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <th data-name="IDbenefDeliberacaoTipo" class="<?= $Grid->IDbenefDeliberacaoTipo->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo"><?= $Grid->renderFieldHeader($Grid->IDbenefDeliberacaoTipo) ?></div></th>
<?php } ?>
<?php
// Render list options (header, right)
$Grid->ListOptions->render("header", "right");
?>
    </tr>
</thead>
<tbody>
<?php
$Grid->StartRecord = 1;
$Grid->StopRecord = $Grid->TotalRecords; // Show all records

// Restore number of post back records
if ($CurrentForm && ($Grid->isConfirm() || $Grid->EventCancelled)) {
    $CurrentForm->Index = -1;
    if ($CurrentForm->hasValue($Grid->FormKeyCountName) && ($Grid->isGridAdd() || $Grid->isGridEdit() || $Grid->isConfirm())) {
        $Grid->KeyCount = $CurrentForm->getValue($Grid->FormKeyCountName);
        $Grid->StopRecord = $Grid->StartRecord + $Grid->KeyCount - 1;
    }
}
$Grid->RecordCount = $Grid->StartRecord - 1;
if ($Grid->Recordset && !$Grid->Recordset->EOF) {
    // Nothing to do
} elseif ($Grid->isGridAdd() && !$Grid->AllowAddDeleteRow && $Grid->StopRecord == 0) {
    $Grid->StopRecord = $Grid->GridAddRowCount;
}

// Initialize aggregate
$Grid->RowType = ROWTYPE_AGGREGATEINIT;
$Grid->resetAttributes();
$Grid->renderRow();
while ($Grid->RecordCount < $Grid->StopRecord) {
    $Grid->RecordCount++;
    if ($Grid->RecordCount >= $Grid->StartRecord) {
        $Grid->RowCount++;
        if ($Grid->isAdd() || $Grid->isGridAdd() || $Grid->isGridEdit() || $Grid->isConfirm()) {
            $Grid->RowIndex++;
            $CurrentForm->Index = $Grid->RowIndex;
            if ($CurrentForm->hasValue($Grid->FormActionName) && ($Grid->isConfirm() || $Grid->EventCancelled)) {
                $Grid->RowAction = strval($CurrentForm->getValue($Grid->FormActionName));
            } elseif ($Grid->isGridAdd()) {
                $Grid->RowAction = "insert";
            } else {
                $Grid->RowAction = "";
            }
        }

        // Set up key count
        $Grid->KeyCount = $Grid->RowIndex;

        // Init row class and style
        $Grid->resetAttributes();
        $Grid->CssClass = "";
        if ($Grid->isGridAdd()) {
            if ($Grid->CurrentMode == "copy") {
                $Grid->loadRowValues($Grid->Recordset); // Load row values
                $Grid->OldKey = $Grid->getKey(true); // Get from CurrentValue
            } else {
                $Grid->loadRowValues(); // Load default values
                $Grid->OldKey = "";
            }
        } else {
            $Grid->loadRowValues($Grid->Recordset); // Load row values
            $Grid->OldKey = $Grid->getKey(true); // Get from CurrentValue
        }
        $Grid->setKey($Grid->OldKey);
        $Grid->RowType = ROWTYPE_VIEW; // Render view
        if ($Grid->isGridAdd()) { // Grid add
            $Grid->RowType = ROWTYPE_ADD; // Render add
        }
        if ($Grid->isGridAdd() && $Grid->EventCancelled && !$CurrentForm->hasValue("k_blankrow")) { // Insert failed
            $Grid->restoreCurrentRowFormValues($Grid->RowIndex); // Restore form values
        }
        if ($Grid->isGridEdit()) { // Grid edit
            if ($Grid->EventCancelled) {
                $Grid->restoreCurrentRowFormValues($Grid->RowIndex); // Restore form values
            }
            if ($Grid->RowAction == "insert") {
                $Grid->RowType = ROWTYPE_ADD; // Render add
            } else {
                $Grid->RowType = ROWTYPE_EDIT; // Render edit
            }
        }
        if ($Grid->isGridEdit() && ($Grid->RowType == ROWTYPE_EDIT || $Grid->RowType == ROWTYPE_ADD) && $Grid->EventCancelled) { // Update failed
            $Grid->restoreCurrentRowFormValues($Grid->RowIndex); // Restore form values
        }
        if ($Grid->RowType == ROWTYPE_EDIT) { // Edit row
            $Grid->EditRowCount++;
        }
        if ($Grid->isConfirm()) { // Confirm row
            $Grid->restoreCurrentRowFormValues($Grid->RowIndex); // Restore form values
        }

        // Set up row attributes
        $Grid->RowAttrs->merge([
            "data-rowindex" => $Grid->RowCount,
            "id" => "r" . $Grid->RowCount . "_p_pe_v_pessoa_beneficio",
            "data-rowtype" => $Grid->RowType,
            "class" => ($Grid->RowCount % 2 != 1) ? "ew-table-alt-row" : "",
        ]);
        if ($Grid->isAdd() && $Grid->RowType == ROWTYPE_ADD || $Grid->isEdit() && $Grid->RowType == ROWTYPE_EDIT) { // Inline-Add/Edit row
            $Grid->RowAttrs->appendClass("table-active");
        }

        // Render row
        $Grid->renderRow();

        // Render list options
        $Grid->renderListOptions();

        // Skip delete row / empty row for confirm page
        if (
            $Page->RowAction != "delete" &&
            $Page->RowAction != "insertdelete" &&
            !($Page->RowAction == "insert" && $Page->isConfirm() && $Page->emptyRow())
        ) {
?>
    <tr <?= $Grid->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Grid->ListOptions->render("body", "left", $Grid->RowCount);
?>
    <?php if ($Grid->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td data-name="IDnumeroProcesso"<?= $Grid->IDnumeroProcesso->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        name="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        class="form-select ew-select<?= $Grid->IDnumeroProcesso->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnumeroProcesso"
        data-value-separator="<?= $Grid->IDnumeroProcesso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnumeroProcesso->getPlaceHolder()) ?>"
        <?= $Grid->IDnumeroProcesso->editAttributes() ?>>
        <?= $Grid->IDnumeroProcesso->selectOptionListHtml("x{$Grid->RowIndex}_IDnumeroProcesso") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnumeroProcesso->getErrorMessage() ?></div>
<?= $Grid->IDnumeroProcesso->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnumeroProcesso") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnumeroProcesso.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnumeroProcesso.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnumeroProcesso" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDnumeroProcesso" id="o<?= $Grid->RowIndex ?>_IDnumeroProcesso" value="<?= HtmlEncode($Grid->IDnumeroProcesso->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        name="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        class="form-select ew-select<?= $Grid->IDnumeroProcesso->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnumeroProcesso"
        data-value-separator="<?= $Grid->IDnumeroProcesso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnumeroProcesso->getPlaceHolder()) ?>"
        <?= $Grid->IDnumeroProcesso->editAttributes() ?>>
        <?= $Grid->IDnumeroProcesso->selectOptionListHtml("x{$Grid->RowIndex}_IDnumeroProcesso") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnumeroProcesso->getErrorMessage() ?></div>
<?= $Grid->IDnumeroProcesso->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnumeroProcesso") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnumeroProcesso.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnumeroProcesso.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
<span<?= $Grid->IDnumeroProcesso->viewAttributes() ?>>
<?= $Grid->IDnumeroProcesso->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnumeroProcesso" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDnumeroProcesso" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDnumeroProcesso" value="<?= HtmlEncode($Grid->IDnumeroProcesso->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnumeroProcesso" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDnumeroProcesso" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDnumeroProcesso" value="<?= HtmlEncode($Grid->IDnumeroProcesso->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <td data-name="IDbenefTipo"<?= $Grid->IDbenefTipo->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<template id="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" name="x<?= $Grid->RowIndex ?>_IDbenefTipo" id="x<?= $Grid->RowIndex ?>_IDbenefTipo"<?= $Grid->IDbenefTipo->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    name="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    value="<?= HtmlEncode($Grid->IDbenefTipo->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-bs-target="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-repeatcolumn="5"
    class="form-control<?= $Grid->IDbenefTipo->isInvalidClass() ?>"
    data-table="p_pe_v_pessoa_beneficio"
    data-field="x_IDbenefTipo"
    data-value-separator="<?= $Grid->IDbenefTipo->displayValueSeparatorAttribute() ?>"
    <?= $Grid->IDbenefTipo->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Grid->IDbenefTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefTipo") ?>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDbenefTipo" id="o<?= $Grid->RowIndex ?>_IDbenefTipo" value="<?= HtmlEncode($Grid->IDbenefTipo->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<template id="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" name="x<?= $Grid->RowIndex ?>_IDbenefTipo" id="x<?= $Grid->RowIndex ?>_IDbenefTipo"<?= $Grid->IDbenefTipo->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    name="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    value="<?= HtmlEncode($Grid->IDbenefTipo->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-bs-target="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-repeatcolumn="5"
    class="form-control<?= $Grid->IDbenefTipo->isInvalidClass() ?>"
    data-table="p_pe_v_pessoa_beneficio"
    data-field="x_IDbenefTipo"
    data-value-separator="<?= $Grid->IDbenefTipo->displayValueSeparatorAttribute() ?>"
    <?= $Grid->IDbenefTipo->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Grid->IDbenefTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefTipo") ?>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<span<?= $Grid->IDbenefTipo->viewAttributes() ?>>
<?= $Grid->IDbenefTipo->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDbenefTipo" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDbenefTipo" value="<?= HtmlEncode($Grid->IDbenefTipo->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDbenefTipo" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDbenefTipo" value="<?= HtmlEncode($Grid->IDbenefTipo->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Grid->ano->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<input type="<?= $Grid->ano->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_ano" id="x<?= $Grid->RowIndex ?>_ano" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" value="<?= $Grid->ano->EditValue ?>" size="30"<?= $Grid->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->ano->getErrorMessage() ?></div>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" data-hidden="1" name="o<?= $Grid->RowIndex ?>_ano" id="o<?= $Grid->RowIndex ?>_ano" value="<?= HtmlEncode($Grid->ano->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<input type="<?= $Grid->ano->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_ano" id="x<?= $Grid->RowIndex ?>_ano" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" value="<?= $Grid->ano->EditValue ?>" size="30"<?= $Grid->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->ano->getErrorMessage() ?></div>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<span<?= $Grid->ano->viewAttributes() ?>>
<?= $Grid->ano->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_ano" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_ano" value="<?= HtmlEncode($Grid->ano->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_ano" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_ano" value="<?= HtmlEncode($Grid->ano->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->IDcomissao->Visible) { // IDcomissao ?>
        <td data-name="IDcomissao"<?= $Grid->IDcomissao->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
    <select
        id="x<?= $Grid->RowIndex ?>_IDcomissao"
        name="x<?= $Grid->RowIndex ?>_IDcomissao"
        class="form-select ew-select<?= $Grid->IDcomissao->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDcomissao"
        data-value-separator="<?= $Grid->IDcomissao->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDcomissao->getPlaceHolder()) ?>"
        <?= $Grid->IDcomissao->editAttributes() ?>>
        <?= $Grid->IDcomissao->selectOptionListHtml("x{$Grid->RowIndex}_IDcomissao") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDcomissao->getErrorMessage() ?></div>
<?= $Grid->IDcomissao->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDcomissao") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDcomissao", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDcomissao.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDcomissao.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDcomissao" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDcomissao" id="o<?= $Grid->RowIndex ?>_IDcomissao" value="<?= HtmlEncode($Grid->IDcomissao->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
    <select
        id="x<?= $Grid->RowIndex ?>_IDcomissao"
        name="x<?= $Grid->RowIndex ?>_IDcomissao"
        class="form-select ew-select<?= $Grid->IDcomissao->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDcomissao"
        data-value-separator="<?= $Grid->IDcomissao->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDcomissao->getPlaceHolder()) ?>"
        <?= $Grid->IDcomissao->editAttributes() ?>>
        <?= $Grid->IDcomissao->selectOptionListHtml("x{$Grid->RowIndex}_IDcomissao") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDcomissao->getErrorMessage() ?></div>
<?= $Grid->IDcomissao->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDcomissao") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDcomissao", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDcomissao.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDcomissao.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
<span<?= $Grid->IDcomissao->viewAttributes() ?>>
<?= $Grid->IDcomissao->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDcomissao" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDcomissao" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDcomissao" value="<?= HtmlEncode($Grid->IDcomissao->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDcomissao" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDcomissao" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDcomissao" value="<?= HtmlEncode($Grid->IDcomissao->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <td data-name="IDnomeBenefPF"<?= $Grid->IDnomeBenefPF->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        name="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        class="form-select ew-select<?= $Grid->IDnomeBenefPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnomeBenefPF"
        data-value-separator="<?= $Grid->IDnomeBenefPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnomeBenefPF->getPlaceHolder()) ?>"
        <?= $Grid->IDnomeBenefPF->editAttributes() ?>>
        <?= $Grid->IDnomeBenefPF->selectOptionListHtml("x{$Grid->RowIndex}_IDnomeBenefPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnomeBenefPF->getErrorMessage() ?></div>
<?= $Grid->IDnomeBenefPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnomeBenefPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnomeBenefPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnomeBenefPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnomeBenefPF" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDnomeBenefPF" id="o<?= $Grid->RowIndex ?>_IDnomeBenefPF" value="<?= HtmlEncode($Grid->IDnomeBenefPF->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        name="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        class="form-select ew-select<?= $Grid->IDnomeBenefPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnomeBenefPF"
        data-value-separator="<?= $Grid->IDnomeBenefPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnomeBenefPF->getPlaceHolder()) ?>"
        <?= $Grid->IDnomeBenefPF->editAttributes() ?>>
        <?= $Grid->IDnomeBenefPF->selectOptionListHtml("x{$Grid->RowIndex}_IDnomeBenefPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnomeBenefPF->getErrorMessage() ?></div>
<?= $Grid->IDnomeBenefPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnomeBenefPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnomeBenefPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnomeBenefPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
<span<?= $Grid->IDnomeBenefPF->viewAttributes() ?>>
<?= $Grid->IDnomeBenefPF->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnomeBenefPF" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDnomeBenefPF" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDnomeBenefPF" value="<?= HtmlEncode($Grid->IDnomeBenefPF->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnomeBenefPF" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDnomeBenefPF" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDnomeBenefPF" value="<?= HtmlEncode($Grid->IDnomeBenefPF->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <td data-name="IDlocaliz_InstitVinculPF"<?= $Grid->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        name="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        class="form-select ew-select<?= $Grid->IDlocaliz_InstitVinculPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDlocaliz_InstitVinculPF"
        data-value-separator="<?= $Grid->IDlocaliz_InstitVinculPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->getPlaceHolder()) ?>"
        <?= $Grid->IDlocaliz_InstitVinculPF->editAttributes() ?>>
        <?= $Grid->IDlocaliz_InstitVinculPF->selectOptionListHtml("x{$Grid->RowIndex}_IDlocaliz_InstitVinculPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDlocaliz_InstitVinculPF->getErrorMessage() ?></div>
<?= $Grid->IDlocaliz_InstitVinculPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDlocaliz_InstitVinculPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDlocaliz_InstitVinculPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDlocaliz_InstitVinculPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDlocaliz_InstitVinculPF" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" id="o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" value="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        name="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        class="form-select ew-select<?= $Grid->IDlocaliz_InstitVinculPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDlocaliz_InstitVinculPF"
        data-value-separator="<?= $Grid->IDlocaliz_InstitVinculPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->getPlaceHolder()) ?>"
        <?= $Grid->IDlocaliz_InstitVinculPF->editAttributes() ?>>
        <?= $Grid->IDlocaliz_InstitVinculPF->selectOptionListHtml("x{$Grid->RowIndex}_IDlocaliz_InstitVinculPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDlocaliz_InstitVinculPF->getErrorMessage() ?></div>
<?= $Grid->IDlocaliz_InstitVinculPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDlocaliz_InstitVinculPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDlocaliz_InstitVinculPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDlocaliz_InstitVinculPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Grid->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Grid->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDlocaliz_InstitVinculPF" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" value="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDlocaliz_InstitVinculPF" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" value="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
    <?php if ($Grid->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <td data-name="IDbenefDeliberacaoTipo"<?= $Grid->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<?php if ($Grid->RowType == ROWTYPE_ADD) { // Add record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
    <select
        id="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        name="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        class="form-select ew-select<?= $Grid->IDbenefDeliberacaoTipo->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDbenefDeliberacaoTipo"
        data-value-separator="<?= $Grid->IDbenefDeliberacaoTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->getPlaceHolder()) ?>"
        <?= $Grid->IDbenefDeliberacaoTipo->editAttributes() ?>>
        <?= $Grid->IDbenefDeliberacaoTipo->selectOptionListHtml("x{$Grid->RowIndex}_IDbenefDeliberacaoTipo") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDbenefDeliberacaoTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefDeliberacaoTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefDeliberacaoTipo") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDbenefDeliberacaoTipo.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDbenefDeliberacaoTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefDeliberacaoTipo" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" id="o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" value="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->OldValue) ?>">
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_EDIT) { // Edit record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
    <select
        id="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        name="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        class="form-select ew-select<?= $Grid->IDbenefDeliberacaoTipo->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDbenefDeliberacaoTipo"
        data-value-separator="<?= $Grid->IDbenefDeliberacaoTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->getPlaceHolder()) ?>"
        <?= $Grid->IDbenefDeliberacaoTipo->editAttributes() ?>>
        <?= $Grid->IDbenefDeliberacaoTipo->selectOptionListHtml("x{$Grid->RowIndex}_IDbenefDeliberacaoTipo") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDbenefDeliberacaoTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefDeliberacaoTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefDeliberacaoTipo") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDbenefDeliberacaoTipo.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDbenefDeliberacaoTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
<?php if ($Grid->RowType == ROWTYPE_VIEW) { // View record ?>
<span id="el<?= $Grid->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Grid->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?php if (!EmptyString($Grid->IDbenefDeliberacaoTipo->TooltipValue) && $Grid->IDbenefDeliberacaoTipo->linkAttributes() != "") { ?>
<a<?= $Grid->IDbenefDeliberacaoTipo->linkAttributes() ?>><?= $Grid->IDbenefDeliberacaoTipo->getViewValue() ?></a>
<?php } else { ?>
<?= $Grid->IDbenefDeliberacaoTipo->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x<?= $Grid->RowCount ?>_IDbenefDeliberacaoTipo" class="d-none">
<?= $Grid->IDbenefDeliberacaoTipo->TooltipValue ?>
</span></span>
</span>
<?php if ($Grid->isConfirm()) { ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefDeliberacaoTipo" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" id="fp_pe_v_pessoa_beneficiogrid$x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" value="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->FormValue) ?>">
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefDeliberacaoTipo" data-hidden="1" name="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" id="fp_pe_v_pessoa_beneficiogrid$o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" value="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->OldValue) ?>">
<?php } ?>
<?php } ?>
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Grid->ListOptions->render("body", "right", $Grid->RowCount);
?>
    </tr>
<?php if ($Grid->RowType == ROWTYPE_ADD || $Grid->RowType == ROWTYPE_EDIT) { ?>
<script>
loadjs.ready(["fp_pe_v_pessoa_beneficiogrid","load"], () => fp_pe_v_pessoa_beneficiogrid.updateLists(<?= $Grid->RowIndex ?>));
</script>
<?php } ?>
<?php
    }
    } // End delete row checking
    if (!$Grid->isGridAdd() || $Grid->CurrentMode == "copy")
        if (!$Grid->Recordset->EOF) {
            $Grid->Recordset->moveNext();
        }
}
?>
<?php
if ($Grid->CurrentMode == "add" || $Grid->CurrentMode == "copy" || $Grid->CurrentMode == "edit") {
    $Grid->RowIndex = '$rowindex$';
    $Grid->loadRowValues();

    // Set row properties
    $Grid->resetAttributes();
    $Grid->RowAttrs->merge(["data-rowindex" => $Grid->RowIndex, "id" => "r0_p_pe_v_pessoa_beneficio", "data-rowtype" => ROWTYPE_ADD]);
    $Grid->RowAttrs->appendClass("ew-template");

    // Reset previous form error if any
    $Grid->resetFormError();

    // Render row
    $Grid->RowType = ROWTYPE_ADD;
    $Grid->renderRow();

    // Render list options
    $Grid->renderListOptions();
    $Grid->StartRowCount = 0;
?>
    <tr <?= $Grid->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Grid->ListOptions->render("body", "left", $Grid->RowIndex);
?>
    <?php if ($Grid->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td data-name="IDnumeroProcesso">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        name="x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        class="form-select ew-select<?= $Grid->IDnumeroProcesso->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnumeroProcesso"
        data-value-separator="<?= $Grid->IDnumeroProcesso->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnumeroProcesso->getPlaceHolder()) ?>"
        <?= $Grid->IDnumeroProcesso->editAttributes() ?>>
        <?= $Grid->IDnumeroProcesso->selectOptionListHtml("x{$Grid->RowIndex}_IDnumeroProcesso") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnumeroProcesso->getErrorMessage() ?></div>
<?= $Grid->IDnumeroProcesso->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnumeroProcesso") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnumeroProcesso" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnumeroProcesso.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnumeroProcesso", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnumeroProcesso.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
<span<?= $Grid->IDnumeroProcesso->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->IDnumeroProcesso->getDisplayValue($Grid->IDnumeroProcesso->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnumeroProcesso" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDnumeroProcesso" id="x<?= $Grid->RowIndex ?>_IDnumeroProcesso" value="<?= HtmlEncode($Grid->IDnumeroProcesso->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnumeroProcesso" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDnumeroProcesso" id="o<?= $Grid->RowIndex ?>_IDnumeroProcesso" value="<?= HtmlEncode($Grid->IDnumeroProcesso->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <td data-name="IDbenefTipo">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<template id="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" name="x<?= $Grid->RowIndex ?>_IDbenefTipo" id="x<?= $Grid->RowIndex ?>_IDbenefTipo"<?= $Grid->IDbenefTipo->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo" class="ew-item-list"></div>
<selection-list hidden
    id="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    name="x<?= $Grid->RowIndex ?>_IDbenefTipo"
    value="<?= HtmlEncode($Grid->IDbenefTipo->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-bs-target="dsl_x<?= $Grid->RowIndex ?>_IDbenefTipo"
    data-repeatcolumn="5"
    class="form-control<?= $Grid->IDbenefTipo->isInvalidClass() ?>"
    data-table="p_pe_v_pessoa_beneficio"
    data-field="x_IDbenefTipo"
    data-value-separator="<?= $Grid->IDbenefTipo->displayValueSeparatorAttribute() ?>"
    <?= $Grid->IDbenefTipo->editAttributes() ?>></selection-list>
<div class="invalid-feedback"><?= $Grid->IDbenefTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefTipo") ?>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<span<?= $Grid->IDbenefTipo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->IDbenefTipo->getDisplayValue($Grid->IDbenefTipo->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDbenefTipo" id="x<?= $Grid->RowIndex ?>_IDbenefTipo" value="<?= HtmlEncode($Grid->IDbenefTipo->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefTipo" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDbenefTipo" id="o<?= $Grid->RowIndex ?>_IDbenefTipo" value="<?= HtmlEncode($Grid->IDbenefTipo->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->ano->Visible) { // ano ?>
        <td data-name="ano">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<input type="<?= $Grid->ano->getInputTextType() ?>" name="x<?= $Grid->RowIndex ?>_ano" id="x<?= $Grid->RowIndex ?>_ano" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" value="<?= $Grid->ano->EditValue ?>" size="30"<?= $Grid->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Grid->ano->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<span<?= $Grid->ano->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Grid->ano->getDisplayValue($Grid->ano->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" data-hidden="1" name="x<?= $Grid->RowIndex ?>_ano" id="x<?= $Grid->RowIndex ?>_ano" value="<?= HtmlEncode($Grid->ano->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_ano" data-hidden="1" name="o<?= $Grid->RowIndex ?>_ano" id="o<?= $Grid->RowIndex ?>_ano" value="<?= HtmlEncode($Grid->ano->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->IDcomissao->Visible) { // IDcomissao ?>
        <td data-name="IDcomissao">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
    <select
        id="x<?= $Grid->RowIndex ?>_IDcomissao"
        name="x<?= $Grid->RowIndex ?>_IDcomissao"
        class="form-select ew-select<?= $Grid->IDcomissao->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDcomissao"
        data-value-separator="<?= $Grid->IDcomissao->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDcomissao->getPlaceHolder()) ?>"
        <?= $Grid->IDcomissao->editAttributes() ?>>
        <?= $Grid->IDcomissao->selectOptionListHtml("x{$Grid->RowIndex}_IDcomissao") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDcomissao->getErrorMessage() ?></div>
<?= $Grid->IDcomissao->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDcomissao") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDcomissao", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDcomissao" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDcomissao.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDcomissao", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDcomissao.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
<span<?= $Grid->IDcomissao->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->IDcomissao->getDisplayValue($Grid->IDcomissao->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDcomissao" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDcomissao" id="x<?= $Grid->RowIndex ?>_IDcomissao" value="<?= HtmlEncode($Grid->IDcomissao->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDcomissao" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDcomissao" id="o<?= $Grid->RowIndex ?>_IDcomissao" value="<?= HtmlEncode($Grid->IDcomissao->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <td data-name="IDnomeBenefPF">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        name="x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        class="form-select ew-select<?= $Grid->IDnomeBenefPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDnomeBenefPF"
        data-value-separator="<?= $Grid->IDnomeBenefPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDnomeBenefPF->getPlaceHolder()) ?>"
        <?= $Grid->IDnomeBenefPF->editAttributes() ?>>
        <?= $Grid->IDnomeBenefPF->selectOptionListHtml("x{$Grid->RowIndex}_IDnomeBenefPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDnomeBenefPF->getErrorMessage() ?></div>
<?= $Grid->IDnomeBenefPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDnomeBenefPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDnomeBenefPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDnomeBenefPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDnomeBenefPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDnomeBenefPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
<span<?= $Grid->IDnomeBenefPF->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->IDnomeBenefPF->getDisplayValue($Grid->IDnomeBenefPF->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnomeBenefPF" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDnomeBenefPF" id="x<?= $Grid->RowIndex ?>_IDnomeBenefPF" value="<?= HtmlEncode($Grid->IDnomeBenefPF->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDnomeBenefPF" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDnomeBenefPF" id="o<?= $Grid->RowIndex ?>_IDnomeBenefPF" value="<?= HtmlEncode($Grid->IDnomeBenefPF->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <td data-name="IDlocaliz_InstitVinculPF">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
    <select
        id="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        name="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        class="form-select ew-select<?= $Grid->IDlocaliz_InstitVinculPF->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDlocaliz_InstitVinculPF"
        data-value-separator="<?= $Grid->IDlocaliz_InstitVinculPF->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->getPlaceHolder()) ?>"
        <?= $Grid->IDlocaliz_InstitVinculPF->editAttributes() ?>>
        <?= $Grid->IDlocaliz_InstitVinculPF->selectOptionListHtml("x{$Grid->RowIndex}_IDlocaliz_InstitVinculPF") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDlocaliz_InstitVinculPF->getErrorMessage() ?></div>
<?= $Grid->IDlocaliz_InstitVinculPF->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDlocaliz_InstitVinculPF") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDlocaliz_InstitVinculPF.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDlocaliz_InstitVinculPF.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Grid->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Grid->IDlocaliz_InstitVinculPF->getDisplayValue($Grid->IDlocaliz_InstitVinculPF->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDlocaliz_InstitVinculPF" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" id="x<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" value="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDlocaliz_InstitVinculPF" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" id="o<?= $Grid->RowIndex ?>_IDlocaliz_InstitVinculPF" value="<?= HtmlEncode($Grid->IDlocaliz_InstitVinculPF->OldValue) ?>">
</td>
    <?php } ?>
    <?php if ($Grid->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <td data-name="IDbenefDeliberacaoTipo">
<?php if (!$Grid->isConfirm()) { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
    <select
        id="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        name="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        class="form-select ew-select<?= $Grid->IDbenefDeliberacaoTipo->isInvalidClass() ?>"
        data-select2-id="fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo"
        data-table="p_pe_v_pessoa_beneficio"
        data-field="x_IDbenefDeliberacaoTipo"
        data-value-separator="<?= $Grid->IDbenefDeliberacaoTipo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->getPlaceHolder()) ?>"
        <?= $Grid->IDbenefDeliberacaoTipo->editAttributes() ?>>
        <?= $Grid->IDbenefDeliberacaoTipo->selectOptionListHtml("x{$Grid->RowIndex}_IDbenefDeliberacaoTipo") ?>
    </select>
    <div class="invalid-feedback"><?= $Grid->IDbenefDeliberacaoTipo->getErrorMessage() ?></div>
<?= $Grid->IDbenefDeliberacaoTipo->Lookup->getParamTag($Grid, "p_x" . $Grid->RowIndex . "_IDbenefDeliberacaoTipo") ?>
<script>
loadjs.ready("fp_pe_v_pessoa_beneficiogrid", function() {
    var options = { name: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", selectId: "fp_pe_v_pessoa_beneficiogrid_x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_v_pessoa_beneficiogrid.lists.IDbenefDeliberacaoTipo.lookupOptions.length) {
        options.data = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid" };
    } else {
        options.ajax = { id: "x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo", form: "fp_pe_v_pessoa_beneficiogrid", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_v_pessoa_beneficio.fields.IDbenefDeliberacaoTipo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el$rowindex$_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Grid->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?php if (!EmptyString($Grid->IDbenefDeliberacaoTipo->TooltipValue) && $Grid->IDbenefDeliberacaoTipo->linkAttributes() != "") { ?>
<a<?= $Grid->IDbenefDeliberacaoTipo->linkAttributes() ?>><span class="form-control-plaintext"><?= $Grid->IDbenefDeliberacaoTipo->getDisplayValue($Grid->IDbenefDeliberacaoTipo->ViewValue) ?></span></a>
<?php } else { ?>
<span class="form-control-plaintext"><?= $Grid->IDbenefDeliberacaoTipo->getDisplayValue($Grid->IDbenefDeliberacaoTipo->ViewValue) ?></span>
<?php } ?>
</span>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefDeliberacaoTipo" data-hidden="1" name="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" id="x<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" value="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->FormValue) ?>">
</span>
<?php } ?>
<input type="hidden" data-table="p_pe_v_pessoa_beneficio" data-field="x_IDbenefDeliberacaoTipo" data-hidden="1" name="o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" id="o<?= $Grid->RowIndex ?>_IDbenefDeliberacaoTipo" value="<?= HtmlEncode($Grid->IDbenefDeliberacaoTipo->OldValue) ?>">
</td>
    <?php } ?>
<?php
// Render list options (body, right)
$Grid->ListOptions->render("body", "right", $Grid->RowIndex);
?>
<script>
loadjs.ready(["fp_pe_v_pessoa_beneficiogrid","load"], () => fp_pe_v_pessoa_beneficiogrid.updateLists(<?= $Grid->RowIndex ?>, true));
</script>
    </tr>
<?php
}
?>
</tbody>
</table><!-- /.ew-table -->
</div><!-- /.ew-grid-middle-panel -->
<?php if ($Grid->CurrentMode == "add" || $Grid->CurrentMode == "copy") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
<?php if ($Grid->CurrentMode == "edit") { ?>
<input type="hidden" name="<?= $Grid->FormKeyCountName ?>" id="<?= $Grid->FormKeyCountName ?>" value="<?= $Grid->KeyCount ?>">
<?= $Grid->MultiSelectKey ?>
<?php } ?>
<?php if ($Grid->CurrentMode == "") { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
<input type="hidden" name="detailpage" value="fp_pe_v_pessoa_beneficiogrid">
</div><!-- /.ew-list-form -->
<?php
// Close recordset
if ($Grid->Recordset) {
    $Grid->Recordset->close();
}
?>
<?php if ($Grid->ShowOtherOptions) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php $Grid->OtherOptions->render("body", "bottom") ?>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } else { ?>
<div class="ew-list-other-options">
<?php $Grid->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php if (!$Grid->isExport()) { ?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("p_pe_v_pessoa_beneficio");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
