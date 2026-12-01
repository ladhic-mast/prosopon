<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeVBeneficioSemidSearch = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_v_beneficio_semid: currentTable } });
var currentForm, currentPageID;
var fp_be_v_beneficio_semidsearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_be_v_beneficio_semidsearch = new ew.Form("fp_be_v_beneficio_semidsearch", "search");
    <?php if ($Page->IsModal) { ?>
    currentAdvancedSearchForm = fp_be_v_beneficio_semidsearch;
    <?php } else { ?>
    currentForm = fp_be_v_beneficio_semidsearch;
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var fields = currentTable.fields;
    fp_be_v_beneficio_semidsearch.addFields([
        ["idGeral", [ew.Validators.integer], fields.idGeral.isInvalid],
        ["ano", [ew.Validators.integer], fields.ano.isInvalid],
        ["seqAno", [ew.Validators.integer], fields.seqAno.isInvalid],
        ["numeroAta", [ew.Validators.integer], fields.numeroAta.isInvalid],
        ["pagProcesso", [ew.Validators.integer], fields.pagProcesso.isInvalid],
        ["numeroProcesso", [], fields.numeroProcesso.isInvalid],
        ["IDnumeroProcessoPai", [ew.Validators.integer], fields.IDnumeroProcessoPai.isInvalid],
        ["comissaoPadrao", [], fields.comissaoPadrao.isInvalid],
        ["setor", [], fields.setor.isInvalid],
        ["nmBenefPF", [], fields.nmBenefPF.isInvalid],
        ["nmInstitBenefPF", [], fields.nmInstitBenefPF.isInvalid],
        ["nmLocalBenefPF", [], fields.nmLocalBenefPF.isInvalid],
        ["nmInstitBenefPJ", [], fields.nmInstitBenefPJ.isInvalid],
        ["nmLocalBenefPJ", [], fields.nmLocalBenefPJ.isInvalid],
        ["nmSolic", [], fields.nmSolic.isInvalid],
        ["nmInstitSolic", [], fields.nmInstitSolic.isInvalid],
        ["nmLocalSolic", [], fields.nmLocalSolic.isInvalid],
        ["benefDeliberacaoTipo", [], fields.benefDeliberacaoTipo.isInvalid],
        ["benefDeliberacaoDescricao", [], fields.benefDeliberacaoDescricao.isInvalid],
        ["beneTipo", [], fields.beneTipo.isInvalid],
        ["benefBolsaCategoria", [], fields.benefBolsaCategoria.isInvalid],
        ["benefBolsaNivel", [], fields.benefBolsaNivel.isInvalid],
        ["benefAuxilioCategoria", [], fields.benefAuxilioCategoria.isInvalid],
        ["benefAuxilioNomeEvento", [], fields.benefAuxilioNomeEvento.isInvalid],
        ["benefQuantidade", [ew.Validators.integer], fields.benefQuantidade.isInvalid],
        ["benefValorMensal", [ew.Validators.float], fields.benefValorMensal.isInvalid],
        ["benefComplMensal", [ew.Validators.float], fields.benefComplMensal.isInvalid],
        ["benefDuracao", [ew.Validators.integer], fields.benefDuracao.isInvalid],
        ["benefBolsaMoeda", [], fields.benefBolsaMoeda.isInvalid],
        ["benefBolsaMontante", [ew.Validators.float], fields.benefBolsaMontante.isInvalid],
        ["benefAuxilioMoeda", [], fields.benefAuxilioMoeda.isInvalid],
        ["benefAuxilioMontante", [ew.Validators.float], fields.benefAuxilioMontante.isInvalid],
        ["nmOrient", [], fields.nmOrient.isInvalid],
        ["nmInstitOrient", [], fields.nmInstitOrient.isInvalid],
        ["nmLocalOrient", [], fields.nmLocalOrient.isInvalid],
        ["benefViagemOrigem", [], fields.benefViagemOrigem.isInvalid],
        ["benefViagemDestino", [], fields.benefViagemDestino.isInvalid],
        ["benefViagemTipoTrecho", [], fields.benefViagemTipoTrecho.isInvalid],
        ["benefViagemPassagemMoeda", [], fields.benefViagemPassagemMoeda.isInvalid],
        ["benefViagemPassagemValor", [ew.Validators.float], fields.benefViagemPassagemValor.isInvalid],
        ["instit_Visitada", [], fields.instit_Visitada.isInvalid],
        ["institVisitada_local", [], fields.institVisitada_local.isInvalid],
        ["instit_Ministrante", [], fields.instit_Ministrante.isInvalid],
        ["institMinistrante_local", [], fields.institMinistrante_local.isInvalid]
    ]);

    // Validate form
    fp_be_v_beneficio_semidsearch.validate = function () {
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
    fp_be_v_beneficio_semidsearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_v_beneficio_semidsearch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_v_beneficio_semidsearch");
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
<form name="fp_be_v_beneficio_semidsearch" id="fp_be_v_beneficio_semidsearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_v_beneficio_semid">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->idGeral->Visible) { // idGeral ?>
    <div id="r_idGeral"<?= $Page->idGeral->rowAttributes() ?>>
        <label for="x_idGeral" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_idGeral"><?= $Page->idGeral->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idGeral" id="z_idGeral" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->idGeral->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_idGeral" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->idGeral->getInputTextType() ?>" name="x_idGeral" id="x_idGeral" data-table="p_be_v_beneficio_semid" data-field="x_idGeral" value="<?= $Page->idGeral->EditValue ?>"<?= $Page->idGeral->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idGeral->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->ano->Visible) { // ano ?>
    <div id="r_ano"<?= $Page->ano->rowAttributes() ?>>
        <label for="x_ano" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_ano"><?= $Page->ano->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_ano" id="z_ano" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->ano->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_ano" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->ano->getInputTextType() ?>" name="x_ano" id="x_ano" data-table="p_be_v_beneficio_semid" data-field="x_ano" value="<?= $Page->ano->EditValue ?>" size="30"<?= $Page->ano->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->ano->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->seqAno->Visible) { // seqAno ?>
    <div id="r_seqAno"<?= $Page->seqAno->rowAttributes() ?>>
        <label for="x_seqAno" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_seqAno"><?= $Page->seqAno->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_seqAno" id="z_seqAno" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->seqAno->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_seqAno" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->seqAno->getInputTextType() ?>" name="x_seqAno" id="x_seqAno" data-table="p_be_v_beneficio_semid" data-field="x_seqAno" value="<?= $Page->seqAno->EditValue ?>" size="30"<?= $Page->seqAno->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->seqAno->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
    <div id="r_numeroAta"<?= $Page->numeroAta->rowAttributes() ?>>
        <label for="x_numeroAta" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_numeroAta"><?= $Page->numeroAta->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_numeroAta" id="z_numeroAta" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->numeroAta->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_numeroAta" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->numeroAta->getInputTextType() ?>" name="x_numeroAta" id="x_numeroAta" data-table="p_be_v_beneficio_semid" data-field="x_numeroAta" value="<?= $Page->numeroAta->EditValue ?>"<?= $Page->numeroAta->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->numeroAta->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->pagProcesso->Visible) { // pagProcesso ?>
    <div id="r_pagProcesso"<?= $Page->pagProcesso->rowAttributes() ?>>
        <label for="x_pagProcesso" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_pagProcesso"><?= $Page->pagProcesso->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_pagProcesso" id="z_pagProcesso" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->pagProcesso->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_pagProcesso" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->pagProcesso->getInputTextType() ?>" name="x_pagProcesso" id="x_pagProcesso" data-table="p_be_v_beneficio_semid" data-field="x_pagProcesso" value="<?= $Page->pagProcesso->EditValue ?>" size="30"<?= $Page->pagProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->pagProcesso->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
    <div id="r_numeroProcesso"<?= $Page->numeroProcesso->rowAttributes() ?>>
        <label for="x_numeroProcesso" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_numeroProcesso"><?= $Page->numeroProcesso->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_numeroProcesso" id="z_numeroProcesso" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->numeroProcesso->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_numeroProcesso" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->numeroProcesso->getInputTextType() ?>" name="x_numeroProcesso" id="x_numeroProcesso" data-table="p_be_v_beneficio_semid" data-field="x_numeroProcesso" value="<?= $Page->numeroProcesso->EditValue ?>" size="30" maxlength="20"<?= $Page->numeroProcesso->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->numeroProcesso->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->IDnumeroProcessoPai->Visible) { // IDnumeroProcessoPai ?>
    <div id="r_IDnumeroProcessoPai"<?= $Page->IDnumeroProcessoPai->rowAttributes() ?>>
        <label for="x_IDnumeroProcessoPai" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_IDnumeroProcessoPai"><?= $Page->IDnumeroProcessoPai->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_IDnumeroProcessoPai" id="z_IDnumeroProcessoPai" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->IDnumeroProcessoPai->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_IDnumeroProcessoPai" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->IDnumeroProcessoPai->getInputTextType() ?>" name="x_IDnumeroProcessoPai" id="x_IDnumeroProcessoPai" data-table="p_be_v_beneficio_semid" data-field="x_IDnumeroProcessoPai" value="<?= $Page->IDnumeroProcessoPai->EditValue ?>" size="30"<?= $Page->IDnumeroProcessoPai->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->IDnumeroProcessoPai->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
    <div id="r_comissaoPadrao"<?= $Page->comissaoPadrao->rowAttributes() ?>>
        <label for="x_comissaoPadrao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_comissaoPadrao"><?= $Page->comissaoPadrao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_comissaoPadrao" id="z_comissaoPadrao" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->comissaoPadrao->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_comissaoPadrao" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->comissaoPadrao->getInputTextType() ?>" name="x_comissaoPadrao" id="x_comissaoPadrao" data-table="p_be_v_beneficio_semid" data-field="x_comissaoPadrao" value="<?= $Page->comissaoPadrao->EditValue ?>" size="30" maxlength="50"<?= $Page->comissaoPadrao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->comissaoPadrao->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->setor->Visible) { // setor ?>
    <div id="r_setor"<?= $Page->setor->rowAttributes() ?>>
        <label for="x_setor" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_setor"><?= $Page->setor->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_setor" id="z_setor" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->setor->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_setor" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->setor->getInputTextType() ?>" name="x_setor" id="x_setor" data-table="p_be_v_beneficio_semid" data-field="x_setor" value="<?= $Page->setor->EditValue ?>" size="30" maxlength="255"<?= $Page->setor->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->setor->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmBenefPF->Visible) { // nmBenefPF ?>
    <div id="r_nmBenefPF"<?= $Page->nmBenefPF->rowAttributes() ?>>
        <label for="x_nmBenefPF" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmBenefPF"><?= $Page->nmBenefPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmBenefPF" id="z_nmBenefPF" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmBenefPF->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmBenefPF" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmBenefPF->getInputTextType() ?>" name="x_nmBenefPF" id="x_nmBenefPF" data-table="p_be_v_beneficio_semid" data-field="x_nmBenefPF" value="<?= $Page->nmBenefPF->EditValue ?>" size="30" maxlength="150"<?= $Page->nmBenefPF->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmBenefPF->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmInstitBenefPF->Visible) { // nmInstitBenefPF ?>
    <div id="r_nmInstitBenefPF"<?= $Page->nmInstitBenefPF->rowAttributes() ?>>
        <label for="x_nmInstitBenefPF" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmInstitBenefPF"><?= $Page->nmInstitBenefPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmInstitBenefPF" id="z_nmInstitBenefPF" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmInstitBenefPF->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmInstitBenefPF" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmInstitBenefPF->getInputTextType() ?>" name="x_nmInstitBenefPF" id="x_nmInstitBenefPF" data-table="p_be_v_beneficio_semid" data-field="x_nmInstitBenefPF" value="<?= $Page->nmInstitBenefPF->EditValue ?>" size="35"<?= $Page->nmInstitBenefPF->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstitBenefPF->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmLocalBenefPF->Visible) { // nmLocalBenefPF ?>
    <div id="r_nmLocalBenefPF"<?= $Page->nmLocalBenefPF->rowAttributes() ?>>
        <label for="x_nmLocalBenefPF" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmLocalBenefPF"><?= $Page->nmLocalBenefPF->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLocalBenefPF" id="z_nmLocalBenefPF" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmLocalBenefPF->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmLocalBenefPF" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmLocalBenefPF->getInputTextType() ?>" name="x_nmLocalBenefPF" id="x_nmLocalBenefPF" data-table="p_be_v_beneficio_semid" data-field="x_nmLocalBenefPF" value="<?= $Page->nmLocalBenefPF->EditValue ?>" size="30" maxlength="101"<?= $Page->nmLocalBenefPF->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocalBenefPF->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmInstitBenefPJ->Visible) { // nmInstitBenefPJ ?>
    <div id="r_nmInstitBenefPJ"<?= $Page->nmInstitBenefPJ->rowAttributes() ?>>
        <label for="x_nmInstitBenefPJ" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmInstitBenefPJ"><?= $Page->nmInstitBenefPJ->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmInstitBenefPJ" id="z_nmInstitBenefPJ" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmInstitBenefPJ->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmInstitBenefPJ" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmInstitBenefPJ->getInputTextType() ?>" name="x_nmInstitBenefPJ" id="x_nmInstitBenefPJ" data-table="p_be_v_beneficio_semid" data-field="x_nmInstitBenefPJ" value="<?= $Page->nmInstitBenefPJ->EditValue ?>" size="35"<?= $Page->nmInstitBenefPJ->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstitBenefPJ->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmLocalBenefPJ->Visible) { // nmLocalBenefPJ ?>
    <div id="r_nmLocalBenefPJ"<?= $Page->nmLocalBenefPJ->rowAttributes() ?>>
        <label for="x_nmLocalBenefPJ" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmLocalBenefPJ"><?= $Page->nmLocalBenefPJ->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLocalBenefPJ" id="z_nmLocalBenefPJ" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmLocalBenefPJ->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmLocalBenefPJ" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmLocalBenefPJ->getInputTextType() ?>" name="x_nmLocalBenefPJ" id="x_nmLocalBenefPJ" data-table="p_be_v_beneficio_semid" data-field="x_nmLocalBenefPJ" value="<?= $Page->nmLocalBenefPJ->EditValue ?>" size="30" maxlength="101"<?= $Page->nmLocalBenefPJ->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocalBenefPJ->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmSolic->Visible) { // nmSolic ?>
    <div id="r_nmSolic"<?= $Page->nmSolic->rowAttributes() ?>>
        <label for="x_nmSolic" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmSolic"><?= $Page->nmSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmSolic" id="z_nmSolic" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmSolic->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmSolic" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmSolic->getInputTextType() ?>" name="x_nmSolic" id="x_nmSolic" data-table="p_be_v_beneficio_semid" data-field="x_nmSolic" value="<?= $Page->nmSolic->EditValue ?>" size="30" maxlength="150"<?= $Page->nmSolic->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmSolic->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmInstitSolic->Visible) { // nmInstitSolic ?>
    <div id="r_nmInstitSolic"<?= $Page->nmInstitSolic->rowAttributes() ?>>
        <label for="x_nmInstitSolic" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmInstitSolic"><?= $Page->nmInstitSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmInstitSolic" id="z_nmInstitSolic" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmInstitSolic->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmInstitSolic" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmInstitSolic->getInputTextType() ?>" name="x_nmInstitSolic" id="x_nmInstitSolic" data-table="p_be_v_beneficio_semid" data-field="x_nmInstitSolic" value="<?= $Page->nmInstitSolic->EditValue ?>" size="35"<?= $Page->nmInstitSolic->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstitSolic->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmLocalSolic->Visible) { // nmLocalSolic ?>
    <div id="r_nmLocalSolic"<?= $Page->nmLocalSolic->rowAttributes() ?>>
        <label for="x_nmLocalSolic" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmLocalSolic"><?= $Page->nmLocalSolic->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLocalSolic" id="z_nmLocalSolic" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmLocalSolic->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmLocalSolic" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmLocalSolic->getInputTextType() ?>" name="x_nmLocalSolic" id="x_nmLocalSolic" data-table="p_be_v_beneficio_semid" data-field="x_nmLocalSolic" value="<?= $Page->nmLocalSolic->EditValue ?>" size="30" maxlength="101"<?= $Page->nmLocalSolic->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocalSolic->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefDeliberacaoTipo->Visible) { // benefDeliberacaoTipo ?>
    <div id="r_benefDeliberacaoTipo"<?= $Page->benefDeliberacaoTipo->rowAttributes() ?>>
        <label for="x_benefDeliberacaoTipo" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefDeliberacaoTipo"><?= $Page->benefDeliberacaoTipo->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefDeliberacaoTipo" id="z_benefDeliberacaoTipo" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefDeliberacaoTipo->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefDeliberacaoTipo" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefDeliberacaoTipo->getInputTextType() ?>" name="x_benefDeliberacaoTipo" id="x_benefDeliberacaoTipo" data-table="p_be_v_beneficio_semid" data-field="x_benefDeliberacaoTipo" value="<?= $Page->benefDeliberacaoTipo->EditValue ?>" size="30" maxlength="50"<?= $Page->benefDeliberacaoTipo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefDeliberacaoTipo->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefDeliberacaoDescricao->Visible) { // benefDeliberacaoDescricao ?>
    <div id="r_benefDeliberacaoDescricao"<?= $Page->benefDeliberacaoDescricao->rowAttributes() ?>>
        <label for="x_benefDeliberacaoDescricao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefDeliberacaoDescricao"><?= $Page->benefDeliberacaoDescricao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefDeliberacaoDescricao" id="z_benefDeliberacaoDescricao" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefDeliberacaoDescricao->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefDeliberacaoDescricao" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefDeliberacaoDescricao->getInputTextType() ?>" name="x_benefDeliberacaoDescricao" id="x_benefDeliberacaoDescricao" data-table="p_be_v_beneficio_semid" data-field="x_benefDeliberacaoDescricao" value="<?= $Page->benefDeliberacaoDescricao->EditValue ?>" size="35"<?= $Page->benefDeliberacaoDescricao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefDeliberacaoDescricao->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->beneTipo->Visible) { // beneTipo ?>
    <div id="r_beneTipo"<?= $Page->beneTipo->rowAttributes() ?>>
        <label for="x_beneTipo" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_beneTipo"><?= $Page->beneTipo->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_beneTipo" id="z_beneTipo" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->beneTipo->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_beneTipo" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->beneTipo->getInputTextType() ?>" name="x_beneTipo" id="x_beneTipo" data-table="p_be_v_beneficio_semid" data-field="x_beneTipo" value="<?= $Page->beneTipo->EditValue ?>" size="30" maxlength="50"<?= $Page->beneTipo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->beneTipo->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaCategoria->Visible) { // benefBolsaCategoria ?>
    <div id="r_benefBolsaCategoria"<?= $Page->benefBolsaCategoria->rowAttributes() ?>>
        <label for="x_benefBolsaCategoria" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefBolsaCategoria"><?= $Page->benefBolsaCategoria->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefBolsaCategoria" id="z_benefBolsaCategoria" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefBolsaCategoria->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefBolsaCategoria" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefBolsaCategoria->getInputTextType() ?>" name="x_benefBolsaCategoria" id="x_benefBolsaCategoria" data-table="p_be_v_beneficio_semid" data-field="x_benefBolsaCategoria" value="<?= $Page->benefBolsaCategoria->EditValue ?>" size="30" maxlength="50"<?= $Page->benefBolsaCategoria->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefBolsaCategoria->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaNivel->Visible) { // benefBolsaNivel ?>
    <div id="r_benefBolsaNivel"<?= $Page->benefBolsaNivel->rowAttributes() ?>>
        <label for="x_benefBolsaNivel" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefBolsaNivel"><?= $Page->benefBolsaNivel->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefBolsaNivel" id="z_benefBolsaNivel" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefBolsaNivel->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefBolsaNivel" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefBolsaNivel->getInputTextType() ?>" name="x_benefBolsaNivel" id="x_benefBolsaNivel" data-table="p_be_v_beneficio_semid" data-field="x_benefBolsaNivel" value="<?= $Page->benefBolsaNivel->EditValue ?>" size="30" maxlength="50"<?= $Page->benefBolsaNivel->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefBolsaNivel->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioCategoria->Visible) { // benefAuxilioCategoria ?>
    <div id="r_benefAuxilioCategoria"<?= $Page->benefAuxilioCategoria->rowAttributes() ?>>
        <label for="x_benefAuxilioCategoria" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefAuxilioCategoria"><?= $Page->benefAuxilioCategoria->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefAuxilioCategoria" id="z_benefAuxilioCategoria" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioCategoria->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefAuxilioCategoria" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioCategoria->getInputTextType() ?>" name="x_benefAuxilioCategoria" id="x_benefAuxilioCategoria" data-table="p_be_v_beneficio_semid" data-field="x_benefAuxilioCategoria" value="<?= $Page->benefAuxilioCategoria->EditValue ?>" size="30" maxlength="50"<?= $Page->benefAuxilioCategoria->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioCategoria->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioNomeEvento->Visible) { // benefAuxilioNomeEvento ?>
    <div id="r_benefAuxilioNomeEvento"<?= $Page->benefAuxilioNomeEvento->rowAttributes() ?>>
        <label for="x_benefAuxilioNomeEvento" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefAuxilioNomeEvento"><?= $Page->benefAuxilioNomeEvento->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefAuxilioNomeEvento" id="z_benefAuxilioNomeEvento" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioNomeEvento->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefAuxilioNomeEvento" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioNomeEvento->getInputTextType() ?>" name="x_benefAuxilioNomeEvento" id="x_benefAuxilioNomeEvento" data-table="p_be_v_beneficio_semid" data-field="x_benefAuxilioNomeEvento" value="<?= $Page->benefAuxilioNomeEvento->EditValue ?>" size="30" maxlength="200"<?= $Page->benefAuxilioNomeEvento->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioNomeEvento->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefQuantidade->Visible) { // benefQuantidade ?>
    <div id="r_benefQuantidade"<?= $Page->benefQuantidade->rowAttributes() ?>>
        <label for="x_benefQuantidade" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefQuantidade"><?= $Page->benefQuantidade->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefQuantidade" id="z_benefQuantidade" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefQuantidade->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefQuantidade" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefQuantidade->getInputTextType() ?>" name="x_benefQuantidade" id="x_benefQuantidade" data-table="p_be_v_beneficio_semid" data-field="x_benefQuantidade" value="<?= $Page->benefQuantidade->EditValue ?>" size="30"<?= $Page->benefQuantidade->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefQuantidade->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefValorMensal->Visible) { // benefValorMensal ?>
    <div id="r_benefValorMensal"<?= $Page->benefValorMensal->rowAttributes() ?>>
        <label for="x_benefValorMensal" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefValorMensal"><?= $Page->benefValorMensal->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefValorMensal" id="z_benefValorMensal" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefValorMensal->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefValorMensal" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefValorMensal->getInputTextType() ?>" name="x_benefValorMensal" id="x_benefValorMensal" data-table="p_be_v_beneficio_semid" data-field="x_benefValorMensal" value="<?= $Page->benefValorMensal->EditValue ?>" size="30"<?= $Page->benefValorMensal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefValorMensal->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefComplMensal->Visible) { // benefComplMensal ?>
    <div id="r_benefComplMensal"<?= $Page->benefComplMensal->rowAttributes() ?>>
        <label for="x_benefComplMensal" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefComplMensal"><?= $Page->benefComplMensal->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefComplMensal" id="z_benefComplMensal" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefComplMensal->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefComplMensal" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefComplMensal->getInputTextType() ?>" name="x_benefComplMensal" id="x_benefComplMensal" data-table="p_be_v_beneficio_semid" data-field="x_benefComplMensal" value="<?= $Page->benefComplMensal->EditValue ?>" size="30"<?= $Page->benefComplMensal->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefComplMensal->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefDuracao->Visible) { // benefDuracao ?>
    <div id="r_benefDuracao"<?= $Page->benefDuracao->rowAttributes() ?>>
        <label for="x_benefDuracao" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefDuracao"><?= $Page->benefDuracao->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefDuracao" id="z_benefDuracao" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefDuracao->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefDuracao" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefDuracao->getInputTextType() ?>" name="x_benefDuracao" id="x_benefDuracao" data-table="p_be_v_beneficio_semid" data-field="x_benefDuracao" value="<?= $Page->benefDuracao->EditValue ?>" size="30"<?= $Page->benefDuracao->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefDuracao->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaMoeda->Visible) { // benefBolsaMoeda ?>
    <div id="r_benefBolsaMoeda"<?= $Page->benefBolsaMoeda->rowAttributes() ?>>
        <label for="x_benefBolsaMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefBolsaMoeda"><?= $Page->benefBolsaMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefBolsaMoeda" id="z_benefBolsaMoeda" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefBolsaMoeda->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefBolsaMoeda" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefBolsaMoeda->getInputTextType() ?>" name="x_benefBolsaMoeda" id="x_benefBolsaMoeda" data-table="p_be_v_beneficio_semid" data-field="x_benefBolsaMoeda" value="<?= $Page->benefBolsaMoeda->EditValue ?>" size="30" maxlength="50"<?= $Page->benefBolsaMoeda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefBolsaMoeda->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefBolsaMontante->Visible) { // benefBolsaMontante ?>
    <div id="r_benefBolsaMontante"<?= $Page->benefBolsaMontante->rowAttributes() ?>>
        <label for="x_benefBolsaMontante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefBolsaMontante"><?= $Page->benefBolsaMontante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefBolsaMontante" id="z_benefBolsaMontante" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefBolsaMontante->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefBolsaMontante" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefBolsaMontante->getInputTextType() ?>" name="x_benefBolsaMontante" id="x_benefBolsaMontante" data-table="p_be_v_beneficio_semid" data-field="x_benefBolsaMontante" value="<?= $Page->benefBolsaMontante->EditValue ?>" size="30"<?= $Page->benefBolsaMontante->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefBolsaMontante->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioMoeda->Visible) { // benefAuxilioMoeda ?>
    <div id="r_benefAuxilioMoeda"<?= $Page->benefAuxilioMoeda->rowAttributes() ?>>
        <label for="x_benefAuxilioMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefAuxilioMoeda"><?= $Page->benefAuxilioMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefAuxilioMoeda" id="z_benefAuxilioMoeda" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioMoeda->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefAuxilioMoeda" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioMoeda->getInputTextType() ?>" name="x_benefAuxilioMoeda" id="x_benefAuxilioMoeda" data-table="p_be_v_beneficio_semid" data-field="x_benefAuxilioMoeda" value="<?= $Page->benefAuxilioMoeda->EditValue ?>" size="30" maxlength="50"<?= $Page->benefAuxilioMoeda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioMoeda->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefAuxilioMontante->Visible) { // benefAuxilioMontante ?>
    <div id="r_benefAuxilioMontante"<?= $Page->benefAuxilioMontante->rowAttributes() ?>>
        <label for="x_benefAuxilioMontante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefAuxilioMontante"><?= $Page->benefAuxilioMontante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefAuxilioMontante" id="z_benefAuxilioMontante" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefAuxilioMontante->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefAuxilioMontante" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefAuxilioMontante->getInputTextType() ?>" name="x_benefAuxilioMontante" id="x_benefAuxilioMontante" data-table="p_be_v_beneficio_semid" data-field="x_benefAuxilioMontante" value="<?= $Page->benefAuxilioMontante->EditValue ?>" size="30"<?= $Page->benefAuxilioMontante->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefAuxilioMontante->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmOrient->Visible) { // nmOrient ?>
    <div id="r_nmOrient"<?= $Page->nmOrient->rowAttributes() ?>>
        <label for="x_nmOrient" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmOrient"><?= $Page->nmOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmOrient" id="z_nmOrient" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmOrient->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmOrient" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmOrient->getInputTextType() ?>" name="x_nmOrient" id="x_nmOrient" data-table="p_be_v_beneficio_semid" data-field="x_nmOrient" value="<?= $Page->nmOrient->EditValue ?>" size="30" maxlength="150"<?= $Page->nmOrient->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmOrient->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmInstitOrient->Visible) { // nmInstitOrient ?>
    <div id="r_nmInstitOrient"<?= $Page->nmInstitOrient->rowAttributes() ?>>
        <label for="x_nmInstitOrient" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmInstitOrient"><?= $Page->nmInstitOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmInstitOrient" id="z_nmInstitOrient" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmInstitOrient->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmInstitOrient" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmInstitOrient->getInputTextType() ?>" name="x_nmInstitOrient" id="x_nmInstitOrient" data-table="p_be_v_beneficio_semid" data-field="x_nmInstitOrient" value="<?= $Page->nmInstitOrient->EditValue ?>" size="35"<?= $Page->nmInstitOrient->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmInstitOrient->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmLocalOrient->Visible) { // nmLocalOrient ?>
    <div id="r_nmLocalOrient"<?= $Page->nmLocalOrient->rowAttributes() ?>>
        <label for="x_nmLocalOrient" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_nmLocalOrient"><?= $Page->nmLocalOrient->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmLocalOrient" id="z_nmLocalOrient" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmLocalOrient->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_nmLocalOrient" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmLocalOrient->getInputTextType() ?>" name="x_nmLocalOrient" id="x_nmLocalOrient" data-table="p_be_v_beneficio_semid" data-field="x_nmLocalOrient" value="<?= $Page->nmLocalOrient->EditValue ?>" size="30" maxlength="101"<?= $Page->nmLocalOrient->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmLocalOrient->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemOrigem->Visible) { // benefViagemOrigem ?>
    <div id="r_benefViagemOrigem"<?= $Page->benefViagemOrigem->rowAttributes() ?>>
        <label for="x_benefViagemOrigem" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefViagemOrigem"><?= $Page->benefViagemOrigem->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefViagemOrigem" id="z_benefViagemOrigem" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemOrigem->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefViagemOrigem" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemOrigem->getInputTextType() ?>" name="x_benefViagemOrigem" id="x_benefViagemOrigem" data-table="p_be_v_beneficio_semid" data-field="x_benefViagemOrigem" value="<?= $Page->benefViagemOrigem->EditValue ?>" size="30" maxlength="101"<?= $Page->benefViagemOrigem->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemOrigem->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemDestino->Visible) { // benefViagemDestino ?>
    <div id="r_benefViagemDestino"<?= $Page->benefViagemDestino->rowAttributes() ?>>
        <label for="x_benefViagemDestino" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefViagemDestino"><?= $Page->benefViagemDestino->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefViagemDestino" id="z_benefViagemDestino" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemDestino->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefViagemDestino" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemDestino->getInputTextType() ?>" name="x_benefViagemDestino" id="x_benefViagemDestino" data-table="p_be_v_beneficio_semid" data-field="x_benefViagemDestino" value="<?= $Page->benefViagemDestino->EditValue ?>" size="30" maxlength="101"<?= $Page->benefViagemDestino->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemDestino->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemTipoTrecho->Visible) { // benefViagemTipoTrecho ?>
    <div id="r_benefViagemTipoTrecho"<?= $Page->benefViagemTipoTrecho->rowAttributes() ?>>
        <label for="x_benefViagemTipoTrecho" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefViagemTipoTrecho"><?= $Page->benefViagemTipoTrecho->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefViagemTipoTrecho" id="z_benefViagemTipoTrecho" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemTipoTrecho->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefViagemTipoTrecho" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemTipoTrecho->getInputTextType() ?>" name="x_benefViagemTipoTrecho" id="x_benefViagemTipoTrecho" data-table="p_be_v_beneficio_semid" data-field="x_benefViagemTipoTrecho" value="<?= $Page->benefViagemTipoTrecho->EditValue ?>" size="30" maxlength="50"<?= $Page->benefViagemTipoTrecho->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemTipoTrecho->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemPassagemMoeda->Visible) { // benefViagemPassagemMoeda ?>
    <div id="r_benefViagemPassagemMoeda"<?= $Page->benefViagemPassagemMoeda->rowAttributes() ?>>
        <label for="x_benefViagemPassagemMoeda" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefViagemPassagemMoeda"><?= $Page->benefViagemPassagemMoeda->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_benefViagemPassagemMoeda" id="z_benefViagemPassagemMoeda" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemPassagemMoeda->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefViagemPassagemMoeda" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemPassagemMoeda->getInputTextType() ?>" name="x_benefViagemPassagemMoeda" id="x_benefViagemPassagemMoeda" data-table="p_be_v_beneficio_semid" data-field="x_benefViagemPassagemMoeda" value="<?= $Page->benefViagemPassagemMoeda->EditValue ?>" size="30" maxlength="50"<?= $Page->benefViagemPassagemMoeda->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemPassagemMoeda->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->benefViagemPassagemValor->Visible) { // benefViagemPassagemValor ?>
    <div id="r_benefViagemPassagemValor"<?= $Page->benefViagemPassagemValor->rowAttributes() ?>>
        <label for="x_benefViagemPassagemValor" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_benefViagemPassagemValor"><?= $Page->benefViagemPassagemValor->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_benefViagemPassagemValor" id="z_benefViagemPassagemValor" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->benefViagemPassagemValor->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_benefViagemPassagemValor" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->benefViagemPassagemValor->getInputTextType() ?>" name="x_benefViagemPassagemValor" id="x_benefViagemPassagemValor" data-table="p_be_v_beneficio_semid" data-field="x_benefViagemPassagemValor" value="<?= $Page->benefViagemPassagemValor->EditValue ?>" size="30"<?= $Page->benefViagemPassagemValor->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->benefViagemPassagemValor->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->instit_Visitada->Visible) { // instit_Visitada ?>
    <div id="r_instit_Visitada"<?= $Page->instit_Visitada->rowAttributes() ?>>
        <label for="x_instit_Visitada" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_instit_Visitada"><?= $Page->instit_Visitada->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_instit_Visitada" id="z_instit_Visitada" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->instit_Visitada->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_instit_Visitada" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->instit_Visitada->getInputTextType() ?>" name="x_instit_Visitada" id="x_instit_Visitada" data-table="p_be_v_beneficio_semid" data-field="x_instit_Visitada" value="<?= $Page->instit_Visitada->EditValue ?>" size="35"<?= $Page->instit_Visitada->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->instit_Visitada->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->institVisitada_local->Visible) { // institVisitada_local ?>
    <div id="r_institVisitada_local"<?= $Page->institVisitada_local->rowAttributes() ?>>
        <label for="x_institVisitada_local" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_institVisitada_local"><?= $Page->institVisitada_local->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_institVisitada_local" id="z_institVisitada_local" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->institVisitada_local->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_institVisitada_local" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->institVisitada_local->getInputTextType() ?>" name="x_institVisitada_local" id="x_institVisitada_local" data-table="p_be_v_beneficio_semid" data-field="x_institVisitada_local" value="<?= $Page->institVisitada_local->EditValue ?>" size="30" maxlength="101"<?= $Page->institVisitada_local->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->institVisitada_local->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->instit_Ministrante->Visible) { // instit_Ministrante ?>
    <div id="r_instit_Ministrante"<?= $Page->instit_Ministrante->rowAttributes() ?>>
        <label for="x_instit_Ministrante" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_instit_Ministrante"><?= $Page->instit_Ministrante->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_instit_Ministrante" id="z_instit_Ministrante" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->instit_Ministrante->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_instit_Ministrante" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->instit_Ministrante->getInputTextType() ?>" name="x_instit_Ministrante" id="x_instit_Ministrante" data-table="p_be_v_beneficio_semid" data-field="x_instit_Ministrante" value="<?= $Page->instit_Ministrante->EditValue ?>" size="35"<?= $Page->instit_Ministrante->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->instit_Ministrante->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->institMinistrante_local->Visible) { // institMinistrante_local ?>
    <div id="r_institMinistrante_local"<?= $Page->institMinistrante_local->rowAttributes() ?>>
        <label for="x_institMinistrante_local" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_be_v_beneficio_semid_institMinistrante_local"><?= $Page->institMinistrante_local->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_institMinistrante_local" id="z_institMinistrante_local" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->institMinistrante_local->cellAttributes() ?>>
            <span id="el_p_be_v_beneficio_semid_institMinistrante_local" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->institMinistrante_local->getInputTextType() ?>" name="x_institMinistrante_local" id="x_institMinistrante_local" data-table="p_be_v_beneficio_semid" data-field="x_institMinistrante_local" value="<?= $Page->institMinistrante_local->EditValue ?>" size="30" maxlength="101"<?= $Page->institMinistrante_local->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->institMinistrante_local->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
        <button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("Search") ?></button>
        <button class="btn btn-default ew-btn" name="btn-reset" id="btn-reset" type="button" data-ew-action="reload"><?= $Language->phrase("Reset") ?></button>
    </div><!-- /buttons offset -->
</div><!-- /buttons .row -->
<?php } ?>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
// Field event handlers
loadjs.ready("head", function() {
    ew.addEventHandlers("p_be_v_beneficio_semid");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
