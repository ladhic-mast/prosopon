<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeBeneficioDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_beneficio: currentTable } });
var currentForm, currentPageID;
var fp_be_beneficiodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_beneficiodelete = new ew.Form("fp_be_beneficiodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_be_beneficiodelete;
    loadjs.done("fp_be_beneficiodelete");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_be_beneficiodelete" id="fp_be_beneficiodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_beneficio">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table table-bordered table-hover table-sm ew-table">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->idGeral->Visible) { // idGeral ?>
        <th class="<?= $Page->idGeral->headerCellClass() ?>"><span id="elh_p_be_beneficio_idGeral" class="p_be_beneficio_idGeral"><?= $Page->idGeral->caption() ?></span></th>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <th class="<?= $Page->ano->headerCellClass() ?>"><span id="elh_p_be_beneficio_ano" class="p_be_beneficio_ano"><?= $Page->ano->caption() ?></span></th>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
        <th class="<?= $Page->seqAno->headerCellClass() ?>"><span id="elh_p_be_beneficio_seqAno" class="p_be_beneficio_seqAno"><?= $Page->seqAno->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <th class="<?= $Page->IDnumeroAta->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnumeroAta" class="p_be_beneficio_IDnumeroAta"><?= $Page->IDnumeroAta->caption() ?></span></th>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <th class="<?= $Page->pagProcesso->headerCellClass() ?>"><span id="elh_p_be_beneficio_pagProcesso" class="p_be_beneficio_pagProcesso"><?= $Page->pagProcesso->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <th class="<?= $Page->IDnumeroProcesso->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnumeroProcesso" class="p_be_beneficio_IDnumeroProcesso"><?= $Page->IDnumeroProcesso->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <th class="<?= $Page->IDnumeroProcessoPai->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnumeroProcessoPai" class="p_be_beneficio_IDnumeroProcessoPai"><?= $Page->IDnumeroProcessoPai->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <th class="<?= $Page->IDcomissao->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDcomissao" class="p_be_beneficio_IDcomissao"><?= $Page->IDcomissao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <th class="<?= $Page->IDnomeBenefPF->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnomeBenefPF" class="p_be_beneficio_IDnomeBenefPF"><?= $Page->IDnomeBenefPF->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
        <th class="<?= $Page->IDinstit_VinculPF->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_VinculPF" class="p_be_beneficio_IDinstit_VinculPF"><?= $Page->IDinstit_VinculPF->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <th class="<?= $Page->IDlocaliz_InstitVinculPF->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculPF" class="p_be_beneficio_IDlocaliz_InstitVinculPF"><?= $Page->IDlocaliz_InstitVinculPF->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
        <th class="<?= $Page->IDinstit_BenefPJ->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_BenefPJ" class="p_be_beneficio_IDinstit_BenefPJ"><?= $Page->IDinstit_BenefPJ->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
        <th class="<?= $Page->IDlocaliz_Instit_BenefPJ->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDlocaliz_Instit_BenefPJ" class="p_be_beneficio_IDlocaliz_Instit_BenefPJ"><?= $Page->IDlocaliz_Instit_BenefPJ->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
        <th class="<?= $Page->IDnomeSolic->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnomeSolic" class="p_be_beneficio_IDnomeSolic"><?= $Page->IDnomeSolic->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
        <th class="<?= $Page->IDinstit_VinculSolic->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_VinculSolic" class="p_be_beneficio_IDinstit_VinculSolic"><?= $Page->IDinstit_VinculSolic->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
        <th class="<?= $Page->IDlocaliz_InstitVinculSolic->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculSolic" class="p_be_beneficio_IDlocaliz_InstitVinculSolic"><?= $Page->IDlocaliz_InstitVinculSolic->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <th class="<?= $Page->IDbenefDeliberacaoTipo->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefDeliberacaoTipo" class="p_be_beneficio_IDbenefDeliberacaoTipo"><?= $Page->IDbenefDeliberacaoTipo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <th class="<?= $Page->benefDeliberacaoDescricao->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefDeliberacaoDescricao" class="p_be_beneficio_benefDeliberacaoDescricao"><?= $Page->benefDeliberacaoDescricao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <th class="<?= $Page->IDbenefTipo->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefTipo" class="p_be_beneficio_IDbenefTipo"><?= $Page->IDbenefTipo->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
        <th class="<?= $Page->IDbenefBolsaCategoria->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefBolsaCategoria" class="p_be_beneficio_IDbenefBolsaCategoria"><?= $Page->IDbenefBolsaCategoria->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
        <th class="<?= $Page->IDbenefBolsaNivel->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefBolsaNivel" class="p_be_beneficio_IDbenefBolsaNivel"><?= $Page->IDbenefBolsaNivel->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
        <th class="<?= $Page->IDbenefAuxilioCategoria->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefAuxilioCategoria" class="p_be_beneficio_IDbenefAuxilioCategoria"><?= $Page->IDbenefAuxilioCategoria->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <th class="<?= $Page->benefAuxilioNomeEvento->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefAuxilioNomeEvento" class="p_be_beneficio_benefAuxilioNomeEvento"><?= $Page->benefAuxilioNomeEvento->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <th class="<?= $Page->benefQuantidade->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefQuantidade" class="p_be_beneficio_benefQuantidade"><?= $Page->benefQuantidade->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <th class="<?= $Page->benefValorMensal->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefValorMensal" class="p_be_beneficio_benefValorMensal"><?= $Page->benefValorMensal->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <th class="<?= $Page->benefComplMensal->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefComplMensal" class="p_be_beneficio_benefComplMensal"><?= $Page->benefComplMensal->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <th class="<?= $Page->benefDuracao->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefDuracao" class="p_be_beneficio_benefDuracao"><?= $Page->benefDuracao->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
        <th class="<?= $Page->IDbenefBolsaMoeda->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefBolsaMoeda" class="p_be_beneficio_IDbenefBolsaMoeda"><?= $Page->IDbenefBolsaMoeda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <th class="<?= $Page->benefBolsaMontante->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefBolsaMontante" class="p_be_beneficio_benefBolsaMontante"><?= $Page->benefBolsaMontante->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
        <th class="<?= $Page->IDbenefAuxilioMoeda->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefAuxilioMoeda" class="p_be_beneficio_IDbenefAuxilioMoeda"><?= $Page->IDbenefAuxilioMoeda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <th class="<?= $Page->benefAuxilioMontante->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefAuxilioMontante" class="p_be_beneficio_benefAuxilioMontante"><?= $Page->benefAuxilioMontante->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
        <th class="<?= $Page->IDnomeOrient->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDnomeOrient" class="p_be_beneficio_IDnomeOrient"><?= $Page->IDnomeOrient->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
        <th class="<?= $Page->IDinstit_VinculOrient->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_VinculOrient" class="p_be_beneficio_IDinstit_VinculOrient"><?= $Page->IDinstit_VinculOrient->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
        <th class="<?= $Page->IDlocaliz_InstitVinculOrient->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDlocaliz_InstitVinculOrient" class="p_be_beneficio_IDlocaliz_InstitVinculOrient"><?= $Page->IDlocaliz_InstitVinculOrient->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
        <th class="<?= $Page->IDbenefViagemOrigem->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefViagemOrigem" class="p_be_beneficio_IDbenefViagemOrigem"><?= $Page->IDbenefViagemOrigem->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
        <th class="<?= $Page->IDbenefViagemDestino->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefViagemDestino" class="p_be_beneficio_IDbenefViagemDestino"><?= $Page->IDbenefViagemDestino->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
        <th class="<?= $Page->IDbenefViagemTipoTrecho->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefViagemTipoTrecho" class="p_be_beneficio_IDbenefViagemTipoTrecho"><?= $Page->IDbenefViagemTipoTrecho->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
        <th class="<?= $Page->IDbenefViagemPassagemMoeda->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDbenefViagemPassagemMoeda" class="p_be_beneficio_IDbenefViagemPassagemMoeda"><?= $Page->IDbenefViagemPassagemMoeda->caption() ?></span></th>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <th class="<?= $Page->benefViagemPassagemValor->headerCellClass() ?>"><span id="elh_p_be_beneficio_benefViagemPassagemValor" class="p_be_beneficio_benefViagemPassagemValor"><?= $Page->benefViagemPassagemValor->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
        <th class="<?= $Page->IDinstit_Visitada->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_Visitada" class="p_be_beneficio_IDinstit_Visitada"><?= $Page->IDinstit_Visitada->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
        <th class="<?= $Page->IDinstitVisitada_local->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstitVisitada_local" class="p_be_beneficio_IDinstitVisitada_local"><?= $Page->IDinstitVisitada_local->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
        <th class="<?= $Page->IDinstit_Ministrante->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstit_Ministrante" class="p_be_beneficio_IDinstit_Ministrante"><?= $Page->IDinstit_Ministrante->caption() ?></span></th>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
        <th class="<?= $Page->IDinstitMinistrante_local->headerCellClass() ?>"><span id="elh_p_be_beneficio_IDinstitMinistrante_local" class="p_be_beneficio_IDinstitMinistrante_local"><?= $Page->IDinstitMinistrante_local->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while (!$Page->Recordset->EOF) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = ROWTYPE_VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->Recordset);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->idGeral->Visible) { // idGeral ?>
        <td<?= $Page->idGeral->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_idGeral" class="el_p_be_beneficio_idGeral">
<span<?= $Page->idGeral->viewAttributes() ?>>
<?= $Page->idGeral->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
        <td<?= $Page->ano->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_ano" class="el_p_be_beneficio_ano">
<span<?= $Page->ano->viewAttributes() ?>>
<?= $Page->ano->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
        <td<?= $Page->seqAno->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_seqAno" class="el_p_be_beneficio_seqAno">
<span<?= $Page->seqAno->viewAttributes() ?>>
<?= $Page->seqAno->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
        <td<?= $Page->IDnumeroAta->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroAta" class="el_p_be_beneficio_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<?= $Page->IDnumeroAta->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
        <td<?= $Page->pagProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_pagProcesso" class="el_p_be_beneficio_pagProcesso">
<span<?= $Page->pagProcesso->viewAttributes() ?>>
<?= $Page->pagProcesso->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
        <td<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroProcesso" class="el_p_be_beneficio_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<?= $Page->IDnumeroProcesso->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
        <td<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnumeroProcessoPai" class="el_p_be_beneficio_IDnumeroProcessoPai">
<span<?= $Page->IDnumeroProcessoPai->viewAttributes() ?>>
<?= $Page->IDnumeroProcessoPai->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDcomissao->Visible) { // IDcomissao ?>
        <td<?= $Page->IDcomissao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDcomissao" class="el_p_be_beneficio_IDcomissao">
<span<?= $Page->IDcomissao->viewAttributes() ?>>
<?= $Page->IDcomissao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnomeBenefPF->Visible) { // IDnomeBenefPF ?>
        <td<?= $Page->IDnomeBenefPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeBenefPF" class="el_p_be_beneficio_IDnomeBenefPF">
<span<?= $Page->IDnomeBenefPF->viewAttributes() ?>>
<?= $Page->IDnomeBenefPF->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_VinculPF->Visible) { // IDinstit_VinculPF ?>
        <td<?= $Page->IDinstit_VinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculPF" class="el_p_be_beneficio_IDinstit_VinculPF">
<span<?= $Page->IDinstit_VinculPF->viewAttributes() ?>>
<?= $Page->IDinstit_VinculPF->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculPF->Visible) { // IDlocaliz_InstitVinculPF ?>
        <td<?= $Page->IDlocaliz_InstitVinculPF->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculPF" class="el_p_be_beneficio_IDlocaliz_InstitVinculPF">
<span<?= $Page->IDlocaliz_InstitVinculPF->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculPF->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_BenefPJ->Visible) { // IDinstit_BenefPJ ?>
        <td<?= $Page->IDinstit_BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_BenefPJ" class="el_p_be_beneficio_IDinstit_BenefPJ">
<span<?= $Page->IDinstit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDinstit_BenefPJ->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDlocaliz_Instit_BenefPJ->Visible) { // IDlocaliz_Instit_BenefPJ ?>
        <td<?= $Page->IDlocaliz_Instit_BenefPJ->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_Instit_BenefPJ" class="el_p_be_beneficio_IDlocaliz_Instit_BenefPJ">
<span<?= $Page->IDlocaliz_Instit_BenefPJ->viewAttributes() ?>>
<?= $Page->IDlocaliz_Instit_BenefPJ->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnomeSolic->Visible) { // IDnomeSolic ?>
        <td<?= $Page->IDnomeSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeSolic" class="el_p_be_beneficio_IDnomeSolic">
<span<?= $Page->IDnomeSolic->viewAttributes() ?>>
<?= $Page->IDnomeSolic->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_VinculSolic->Visible) { // IDinstit_VinculSolic ?>
        <td<?= $Page->IDinstit_VinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculSolic" class="el_p_be_beneficio_IDinstit_VinculSolic">
<span<?= $Page->IDinstit_VinculSolic->viewAttributes() ?>>
<?= $Page->IDinstit_VinculSolic->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculSolic->Visible) { // IDlocaliz_InstitVinculSolic ?>
        <td<?= $Page->IDlocaliz_InstitVinculSolic->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculSolic" class="el_p_be_beneficio_IDlocaliz_InstitVinculSolic">
<span<?= $Page->IDlocaliz_InstitVinculSolic->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculSolic->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefDeliberacaoTipo->Visible) { // IDbenefDeliberacaoTipo ?>
        <td<?= $Page->IDbenefDeliberacaoTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefDeliberacaoTipo" class="el_p_be_beneficio_IDbenefDeliberacaoTipo">
<span<?= $Page->IDbenefDeliberacaoTipo->viewAttributes() ?>>
<?= $Page->IDbenefDeliberacaoTipo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
        <td<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefDeliberacaoDescricao" class="el_p_be_beneficio_benefDeliberacaoDescricao">
<span<?= $Page->benefDeliberacaoDescricao->viewAttributes() ?>>
<?= $Page->benefDeliberacaoDescricao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefTipo->Visible) { // IDbenefTipo ?>
        <td<?= $Page->IDbenefTipo->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefTipo" class="el_p_be_beneficio_IDbenefTipo">
<span<?= $Page->IDbenefTipo->viewAttributes() ?>>
<?= $Page->IDbenefTipo->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefBolsaCategoria->Visible) { // IDbenefBolsaCategoria ?>
        <td<?= $Page->IDbenefBolsaCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaCategoria" class="el_p_be_beneficio_IDbenefBolsaCategoria">
<span<?= $Page->IDbenefBolsaCategoria->viewAttributes() ?>>
<?= $Page->IDbenefBolsaCategoria->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefBolsaNivel->Visible) { // IDbenefBolsaNivel ?>
        <td<?= $Page->IDbenefBolsaNivel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaNivel" class="el_p_be_beneficio_IDbenefBolsaNivel">
<span<?= $Page->IDbenefBolsaNivel->viewAttributes() ?>>
<?= $Page->IDbenefBolsaNivel->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefAuxilioCategoria->Visible) { // IDbenefAuxilioCategoria ?>
        <td<?= $Page->IDbenefAuxilioCategoria->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefAuxilioCategoria" class="el_p_be_beneficio_IDbenefAuxilioCategoria">
<span<?= $Page->IDbenefAuxilioCategoria->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioCategoria->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
        <td<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefAuxilioNomeEvento" class="el_p_be_beneficio_benefAuxilioNomeEvento">
<span<?= $Page->benefAuxilioNomeEvento->viewAttributes() ?>>
<?= $Page->benefAuxilioNomeEvento->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
        <td<?= $Page->benefQuantidade->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefQuantidade" class="el_p_be_beneficio_benefQuantidade">
<span<?= $Page->benefQuantidade->viewAttributes() ?>>
<?= $Page->benefQuantidade->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
        <td<?= $Page->benefValorMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefValorMensal" class="el_p_be_beneficio_benefValorMensal">
<span<?= $Page->benefValorMensal->viewAttributes() ?>>
<?= $Page->benefValorMensal->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
        <td<?= $Page->benefComplMensal->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefComplMensal" class="el_p_be_beneficio_benefComplMensal">
<span<?= $Page->benefComplMensal->viewAttributes() ?>>
<?= $Page->benefComplMensal->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
        <td<?= $Page->benefDuracao->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefDuracao" class="el_p_be_beneficio_benefDuracao">
<span<?= $Page->benefDuracao->viewAttributes() ?>>
<?= $Page->benefDuracao->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefBolsaMoeda->Visible) { // IDbenefBolsaMoeda ?>
        <td<?= $Page->IDbenefBolsaMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefBolsaMoeda" class="el_p_be_beneficio_IDbenefBolsaMoeda">
<span<?= $Page->IDbenefBolsaMoeda->viewAttributes() ?>>
<?= $Page->IDbenefBolsaMoeda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
        <td<?= $Page->benefBolsaMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefBolsaMontante" class="el_p_be_beneficio_benefBolsaMontante">
<span<?= $Page->benefBolsaMontante->viewAttributes() ?>>
<?= $Page->benefBolsaMontante->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefAuxilioMoeda->Visible) { // IDbenefAuxilioMoeda ?>
        <td<?= $Page->IDbenefAuxilioMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefAuxilioMoeda" class="el_p_be_beneficio_IDbenefAuxilioMoeda">
<span<?= $Page->IDbenefAuxilioMoeda->viewAttributes() ?>>
<?= $Page->IDbenefAuxilioMoeda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
        <td<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefAuxilioMontante" class="el_p_be_beneficio_benefAuxilioMontante">
<span<?= $Page->benefAuxilioMontante->viewAttributes() ?>>
<?= $Page->benefAuxilioMontante->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDnomeOrient->Visible) { // IDnomeOrient ?>
        <td<?= $Page->IDnomeOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDnomeOrient" class="el_p_be_beneficio_IDnomeOrient">
<span<?= $Page->IDnomeOrient->viewAttributes() ?>>
<?= $Page->IDnomeOrient->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_VinculOrient->Visible) { // IDinstit_VinculOrient ?>
        <td<?= $Page->IDinstit_VinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_VinculOrient" class="el_p_be_beneficio_IDinstit_VinculOrient">
<span<?= $Page->IDinstit_VinculOrient->viewAttributes() ?>>
<?= $Page->IDinstit_VinculOrient->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDlocaliz_InstitVinculOrient->Visible) { // IDlocaliz_InstitVinculOrient ?>
        <td<?= $Page->IDlocaliz_InstitVinculOrient->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDlocaliz_InstitVinculOrient" class="el_p_be_beneficio_IDlocaliz_InstitVinculOrient">
<span<?= $Page->IDlocaliz_InstitVinculOrient->viewAttributes() ?>>
<?= $Page->IDlocaliz_InstitVinculOrient->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefViagemOrigem->Visible) { // IDbenefViagemOrigem ?>
        <td<?= $Page->IDbenefViagemOrigem->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemOrigem" class="el_p_be_beneficio_IDbenefViagemOrigem">
<span<?= $Page->IDbenefViagemOrigem->viewAttributes() ?>>
<?= $Page->IDbenefViagemOrigem->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefViagemDestino->Visible) { // IDbenefViagemDestino ?>
        <td<?= $Page->IDbenefViagemDestino->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemDestino" class="el_p_be_beneficio_IDbenefViagemDestino">
<span<?= $Page->IDbenefViagemDestino->viewAttributes() ?>>
<?= $Page->IDbenefViagemDestino->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefViagemTipoTrecho->Visible) { // IDbenefViagemTipoTrecho ?>
        <td<?= $Page->IDbenefViagemTipoTrecho->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemTipoTrecho" class="el_p_be_beneficio_IDbenefViagemTipoTrecho">
<span<?= $Page->IDbenefViagemTipoTrecho->viewAttributes() ?>>
<?= $Page->IDbenefViagemTipoTrecho->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDbenefViagemPassagemMoeda->Visible) { // IDbenefViagemPassagemMoeda ?>
        <td<?= $Page->IDbenefViagemPassagemMoeda->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDbenefViagemPassagemMoeda" class="el_p_be_beneficio_IDbenefViagemPassagemMoeda">
<span<?= $Page->IDbenefViagemPassagemMoeda->viewAttributes() ?>>
<?= $Page->IDbenefViagemPassagemMoeda->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
        <td<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_benefViagemPassagemValor" class="el_p_be_beneficio_benefViagemPassagemValor">
<span<?= $Page->benefViagemPassagemValor->viewAttributes() ?>>
<?= $Page->benefViagemPassagemValor->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_Visitada->Visible) { // IDinstit_Visitada ?>
        <td<?= $Page->IDinstit_Visitada->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_Visitada" class="el_p_be_beneficio_IDinstit_Visitada">
<span<?= $Page->IDinstit_Visitada->viewAttributes() ?>>
<?= $Page->IDinstit_Visitada->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstitVisitada_local->Visible) { // IDinstitVisitada_local ?>
        <td<?= $Page->IDinstitVisitada_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstitVisitada_local" class="el_p_be_beneficio_IDinstitVisitada_local">
<span<?= $Page->IDinstitVisitada_local->viewAttributes() ?>>
<?= $Page->IDinstitVisitada_local->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstit_Ministrante->Visible) { // IDinstit_Ministrante ?>
        <td<?= $Page->IDinstit_Ministrante->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstit_Ministrante" class="el_p_be_beneficio_IDinstit_Ministrante">
<span<?= $Page->IDinstit_Ministrante->viewAttributes() ?>>
<?= $Page->IDinstit_Ministrante->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->IDinstitMinistrante_local->Visible) { // IDinstitMinistrante_local ?>
        <td<?= $Page->IDinstitMinistrante_local->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_be_beneficio_IDinstitMinistrante_local" class="el_p_be_beneficio_IDinstitMinistrante_local">
<span<?= $Page->IDinstitMinistrante_local->viewAttributes() ?>>
<?= $Page->IDinstitMinistrante_local->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
    $Page->Recordset->moveNext();
}
$Page->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
