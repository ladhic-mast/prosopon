<?php

namespace PHPMaker2022\prosopon;

// Page object
$PPeVPessoaBeneficioPreview = &$Page;
?>
<script>
ew.deepAssign(ew.vars, { tables: { p_pe_v_pessoa_beneficio: <?= JsonEncode($Page->toClientVar()) ?> } });
</script>
<?php $Page->showPageHeader(); ?>
<?php if ($Page->TotalRecords > 0) { ?>
<div class="card ew-grid p_pe_v_pessoa_beneficio"><!-- .card -->
<div class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel ew-preview-middle-panel"><!-- .table-responsive -->
<table class="table table-bordered table-hover table-sm ew-table ew-preview-table"><!-- .table -->
    <thead><!-- Table header -->
        <tr class="ew-table-header">
<?php
// Render list options
$Page->renderListOptions();

// Render list options (header, left)
$Page->ListOptions->render("header", "left");
?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
    <?php if ($Page->SortUrl($Page->IDbenefTipo) == "") { ?>
        <th class="<?= $Page->IDbenefTipo->headerCellClass() ?>"><?= $Page->IDbenefTipo->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->IDbenefTipo->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->IDbenefTipo->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->IDbenefTipo->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->IDbenefTipo->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->IDbenefTipo->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <?php if ($Page->SortUrl($Page->ano) == "") { ?>
        <th class="<?= $Page->ano->headerCellClass() ?>"><?= $Page->ano->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->ano->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->ano->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->ano->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->ano->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->ano->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
    <?php if ($Page->SortUrl($Page->IDcomissao) == "") { ?>
        <th class="<?= $Page->IDcomissao->headerCellClass() ?>"><?= $Page->IDcomissao->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->IDcomissao->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->IDcomissao->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->IDcomissao->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->IDcomissao->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->IDcomissao->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
    <?php if ($Page->SortUrl($Page->IDnomeBenefPF) == "") { ?>
        <th class="<?= $Page->IDnomeBenefPF->headerCellClass() ?>"><?= $Page->IDnomeBenefPF->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->IDnomeBenefPF->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->IDnomeBenefPF->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->IDnomeBenefPF->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->IDnomeBenefPF->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->IDnomeBenefPF->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
    <?php if ($Page->SortUrl($Page->IDlocaliz_InstitVinculPF) == "") { ?>
        <th class="<?= $Page->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->IDlocaliz_InstitVinculPF->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->IDlocaliz_InstitVinculPF->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->IDlocaliz_InstitVinculPF->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
    <?php if ($Page->SortUrl($Page->IDbenefDeliberacaoTipo) == "") { ?>
        <th class="<?= $Page->IDbenefDeliberacaoTipo->headerCellClass() ?>"><?= $Page->IDbenefDeliberacaoTipo->caption() ?></th>
    <?php } else { ?>
        <th class="<?= $Page->IDbenefDeliberacaoTipo->headerCellClass() ?>"><div role="button" data-sort="<?= HtmlEncode($Page->IDbenefDeliberacaoTipo->Name) ?>" data-sort-type="1" data-sort-order="<?= $Page->IDbenefDeliberacaoTipo->getNextSort() ?>">
            <div class="ew-table-header-btn">
                <span class="ew-table-header-caption"><?= $Page->IDbenefDeliberacaoTipo->caption() ?></span>
                <span class="ew-table-header-sort"><?= $Page->IDbenefDeliberacaoTipo->getSortIcon() ?></span>
            </div>
        </th>
    <?php } ?>
<?php } ?>
<?php
// Render list options (header, right)
$Page->ListOptions->render("header", "right");
?>
        </tr>
    </thead>
    <tbody><!-- Table body -->
<?php
$Page->RecCount = 0;
$Page->RowCount = 0;
while ($Page->Recordset && !$Page->Recordset->EOF) {
    // Init row class and style
    $Page->RecCount++;
    $Page->RowCount++;
    $Page->CssStyle = "";
    $Page->loadListRowValues($Page->Recordset);

    // Render row
    $Page->RowType = ROWTYPE_PREVIEW; // Preview record
    $Page->resetAttributes();
    $Page->renderListRow();

    // Render list options
    $Page->renderListOptions();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php
// Render list options (body, left)
$Page->ListOptions->render("body", "left", $Page->RowCount);
?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <!-- IDbenefTipo -->
        <td<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span<?= $Page->IDbenefTipo->viewAttributes() ?>>
<?= $Page->IDbenefTipo->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <!-- ano -->
        <td<?= $Page->ano->cellAttributes() ?>>
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <!-- IDcomissao -->
        <td<?= $Page->IDcomissao->cellAttributes() ?>>
<span<?= $Page->IDcomissao->viewAttributes() ?>>
<?= $Page->IDcomissao->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <!-- IDnomeBenefPF -->
        <td<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span<?= $Page->IDnomeBenefPF->viewAttributes() ?>>
<?= $Page->IDnomeBenefPF->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <!-- IDlocaliz_InstitVinculPF -->
        <td<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span<?= $Page->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</td>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <!-- IDbenefDeliberacaoTipo -->
        <td<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span<?= $Page->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?php if (!EmptyString($Page->IDbenefDeliberacaoTipo->TooltipValue) && $Page->IDbenefDeliberacaoTipo->linkAttributes() != "") { ?>
<a<?= $Page->IDbenefDeliberacaoTipo->linkAttributes() ?>><?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?></a>
<?php } else { ?>
<?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?>
<?php } ?>
<span id="tt_p_pe_v_pessoa_beneficio_x<?= $Page->RowCount ?>_IDbenefDeliberacaoTipo" class="d-none">
<?= $Page->IDbenefDeliberacaoTipo->TooltipValue ?>
</span></span>
</td>
<?php } ?>
<?php
// Render list options (body, right)
$Page->ListOptions->render("body", "right", $Page->RowCount);
?>
    </tr>
<?php
    $Page->Recordset->moveNext();
} // while
?>
    </tbody>
</table><!-- /.table -->
</div><!-- /.table-responsive -->
<div class="card-footer ew-grid-lower-panel ew-preview-lower-panel"><!-- .card-footer -->
<?= $Page->Pager->render() ?>
<?php } else { // No record ?>
<div class="card no-border">
<div class="ew-detail-count"><?= $Language->phrase("NoRecord") ?></div>
<?php } ?>
<div class="ew-preview-other-options">
<?php
    foreach ($Page->OtherOptions as $option)
        $option->render("body");
?>
</div>
<?php if ($Page->TotalRecords > 0) { ?>
</div><!-- /.card-footer -->
<?php } ?>
</div><!-- /.card -->
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php
if ($Page->Recordset) {
    $Page->Recordset->close();
}
?>
