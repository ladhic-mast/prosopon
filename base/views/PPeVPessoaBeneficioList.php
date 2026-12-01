<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeVPessoaBeneficioList = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_pe_v_pessoa_beneficiolist;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_v_pessoa_beneficiolist = new ew.Form("fp_pe_v_pessoa_beneficiolist", "list");
    currentPageID = ew.PAGE_ID = "list";
    currentForm = fp_pe_v_pessoa_beneficiolist;
    fp_pe_v_pessoa_beneficiolist.formKeyCountName = "<?= $Page->FormKeyCountName ?>";
    loadjs.done("fp_pe_v_pessoa_beneficiolist");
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
</div>
<?php } ?>
<?php if (!$Page->isExport() || Config("EXPORT_MASTER_RECORD") && $Page->isExport("print")) { ?>
<?php
if ($Page->DbMasterFilter != "" && $Page->getCurrentMasterTable() == "p_pe_v_pessoa_info") {
    if ($Page->MasterRecordExists) {
        include_once "views/PPeVPessoaInfoMaster.php";
    }
}
?>
<?php } ?>
<?php
$Page->renderOtherOptions();
?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<?php if ($Page->TotalRecords > 0 || $Page->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($Page->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> p_pe_v_pessoa_beneficio">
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
<form name="fp_pe_v_pessoa_beneficiolist" id="fp_pe_v_pessoa_beneficiolist" class="ew-form ew-list-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_v_pessoa_beneficio">
<?php if ($Page->getCurrentMasterTable() == "p_pe_v_pessoa_info" && $Page->CurrentAction) { ?>
<input type="hidden" name="<?= Config("TABLE_SHOW_MASTER") ?>" value="p_pe_v_pessoa_info">
<input type="hidden" name="fk_idPessoa" value="<?= HtmlEncode($Page->idPessoa->getSessionValue()) ?>">
<?php } ?>
<div id="gmp_p_pe_v_pessoa_beneficio" class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($Page->TotalRecords > 0 || $Page->isGridEdit()) { ?>
<table id="tbl_p_pe_v_pessoa_beneficiolist" class="table table-bordered table-hover table-sm ew-table"><!-- .ew-table -->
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
        <th data-name="IDnumeroProcesso" class="<?= $Page->IDnumeroProcesso->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="p_pe_v_pessoa_beneficio_IDnumeroProcesso"><?= $Page->renderFieldHeader($Page->IDnumeroProcesso) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <th data-name="IDbenefTipo" class="<?= $Page->IDbenefTipo->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDbenefTipo" class="p_pe_v_pessoa_beneficio_IDbenefTipo"><?= $Page->renderFieldHeader($Page->IDbenefTipo) ?></div></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th data-name="ano" class="<?= $Page->ano->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_ano" class="p_pe_v_pessoa_beneficio_ano"><?= $Page->renderFieldHeader($Page->ano) ?></div></th>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <th data-name="IDcomissao" class="<?= $Page->IDcomissao->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDcomissao" class="p_pe_v_pessoa_beneficio_IDcomissao"><?= $Page->renderFieldHeader($Page->IDcomissao) ?></div></th>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <th data-name="IDnomeBenefPF" class="<?= $Page->IDnomeBenefPF->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="p_pe_v_pessoa_beneficio_IDnomeBenefPF"><?= $Page->renderFieldHeader($Page->IDnomeBenefPF) ?></div></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <th data-name="IDlocaliz_InstitVinculPF" class="<?= $Page->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF"><?= $Page->renderFieldHeader($Page->IDlocaliz_InstitVinculPF) ?></div></th>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <th data-name="IDbenefDeliberacaoTipo" class="<?= $Page->IDbenefDeliberacaoTipo->headerCellClass() ?>"><div id="elh_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo"><?= $Page->renderFieldHeader($Page->IDbenefDeliberacaoTipo) ?></div></th>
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
            "id" => "r" . $Page->RowCount . "_p_pe_v_pessoa_beneficio",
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
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDnumeroProcesso" class="el_p_pe_v_pessoa_beneficio_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <td data-name="IDbenefTipo"<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefTipo">
<span<?= $Page->IDbenefTipo->viewAttributes() ?>>
<?= $Page->IDbenefTipo->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->ano->Visible) { // ano ?>
        <td data-name="ano"<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_ano" class="el_p_pe_v_pessoa_beneficio_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <td data-name="IDcomissao"<?= $Page->IDcomissao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDcomissao" class="el_p_pe_v_pessoa_beneficio_IDcomissao">
<span<?= $Page->IDcomissao->viewAttributes() ?>>
<?= $Page->IDcomissao->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <td data-name="IDnomeBenefPF"<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDnomeBenefPF" class="el_p_pe_v_pessoa_beneficio_IDnomeBenefPF">
<span<?= $Page->IDnomeBenefPF->viewAttributes() ?>>
<?= $Page->IDnomeBenefPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <td data-name="IDlocaliz_InstitVinculPF"<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF" class="el_p_pe_v_pessoa_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Page->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</span>
</td>
    <?php } ?>
    <?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <td data-name="IDbenefDeliberacaoTipo"<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo" class="el_p_pe_v_pessoa_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Page->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?php if (!EmptyString($Page->IDbenefDeliberacaoTipo->TooltipValue) && $Page->IDbenefDeliberacaoTipo->linkAttributes() != "") { ?>
<a<?= $Page->IDbenefDeliberacaoTipo->linkAttributes() ?>><?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?></a>
<?php } else { ?>
<?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x<?= $Page->RowCount ?>_IDbenefDeliberacaoTipo" class="d-none">
<?= $Page->IDbenefDeliberacaoTipo->TooltipValue ?>
</span></span>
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
    ew.addEventHandlers("p_pe_v_pessoa_beneficio");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
