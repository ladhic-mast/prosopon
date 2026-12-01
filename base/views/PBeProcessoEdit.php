<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeProcessoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_processo: currentTable } });
var currentForm, currentPageID;
var fp_be_processoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_processoedit = new ew.Form("fp_be_processoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_be_processoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_be_processoedit.addFields([
        ["IDnumeroProcesso", [fields.IDnumeroProcesso.visible && fields.IDnumeroProcesso.required ? ew.Validators.required(fields.IDnumeroProcesso.caption) : null], fields.IDnumeroProcesso.isInvalid],
        ["numeroProcesso", [fields.numeroProcesso.visible && fields.numeroProcesso.required ? ew.Validators.required(fields.numeroProcesso.caption) : null], fields.numeroProcesso.isInvalid],
        ["idProcessoPai", [fields.idProcessoPai.visible && fields.idProcessoPai.required ? ew.Validators.required(fields.idProcessoPai.caption) : null, ew.Validators.integer], fields.idProcessoPai.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_processoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_processoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_processoedit");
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
<form name="fp_be_processoedit" id="fp_be_processoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" enctype="multipart/form-data">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_processo">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->IDnumeroProcesso->Visible) { // IDnumeroProcesso ?>
    <div id="r_IDnumeroProcesso"<?= $Page->IDnumeroProcesso->rowAttributes() ?>>
        <label id="elh_p_be_processo_IDnumeroProcesso" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnumeroProcesso->caption() ?><?= $Page->IDnumeroProcesso->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnumeroProcesso->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_processo_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->IDnumeroProcesso->getDisplayValue($Page->IDnumeroProcesso->EditValue))) ?>"></span>
<input type="hidden" data-table="p_be_processo" data-field="x_IDnumeroProcesso" data-hidden="1" name="x_IDnumeroProcesso" id="x_IDnumeroProcesso" value="<?= HtmlEncode($Page->IDnumeroProcesso->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_be_processo_IDnumeroProcesso">
<span<?= $Page->IDnumeroProcesso->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->IDnumeroProcesso->getDisplayValue($Page->IDnumeroProcesso->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_processo" data-field="x_IDnumeroProcesso" data-hidden="1" name="x_IDnumeroProcesso" id="x_IDnumeroProcesso" value="<?= HtmlEncode($Page->IDnumeroProcesso->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->numeroProcesso->Visible) { // numeroProcesso ?>
    <div id="r_numeroProcesso"<?= $Page->numeroProcesso->rowAttributes() ?>>
        <label id="elh_p_be_processo_numeroProcesso" for="x_numeroProcesso" class="<?= $Page->LeftColumnClass ?>"><?= $Page->numeroProcesso->caption() ?><?= $Page->numeroProcesso->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->numeroProcesso->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_processo_numeroProcesso">
<input type="<?= $Page->numeroProcesso->getInputTextType() ?>" name="x_numeroProcesso" id="x_numeroProcesso" data-table="p_be_processo" data-field="x_numeroProcesso" value="<?= $Page->numeroProcesso->EditValue ?>" size="30" maxlength="20"<?= $Page->numeroProcesso->editAttributes() ?> aria-describedby="x_numeroProcesso_help">
<?= $Page->numeroProcesso->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->numeroProcesso->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_be_processo_numeroProcesso">
<span<?= $Page->numeroProcesso->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->numeroProcesso->getDisplayValue($Page->numeroProcesso->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_processo" data-field="x_numeroProcesso" data-hidden="1" name="x_numeroProcesso" id="x_numeroProcesso" value="<?= HtmlEncode($Page->numeroProcesso->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idProcessoPai->Visible) { // idProcessoPai ?>
    <div id="r_idProcessoPai"<?= $Page->idProcessoPai->rowAttributes() ?>>
        <label id="elh_p_be_processo_idProcessoPai" for="x_idProcessoPai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idProcessoPai->caption() ?><?= $Page->idProcessoPai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idProcessoPai->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_processo_idProcessoPai">
<input type="<?= $Page->idProcessoPai->getInputTextType() ?>" name="x_idProcessoPai" id="x_idProcessoPai" data-table="p_be_processo" data-field="x_idProcessoPai" value="<?= $Page->idProcessoPai->EditValue ?>" size="30"<?= $Page->idProcessoPai->editAttributes() ?> aria-describedby="x_idProcessoPai_help">
<?= $Page->idProcessoPai->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idProcessoPai->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_be_processo_idProcessoPai">
<span<?= $Page->idProcessoPai->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idProcessoPai->getDisplayValue($Page->idProcessoPai->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_processo" data-field="x_idProcessoPai" data-hidden="1" name="x_idProcessoPai" id="x_idProcessoPai" value="<?= HtmlEncode($Page->idProcessoPai->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<div id="r_anexoPdfAta">
    <label for="x_anexoPdfAta" class="<?= $Page->LeftColumnClass ?>">Ata do anexo</label>
    <div class="<?= $Page->RightColumnClass ?>"><div>
<select class="form-select ew-select" id="x_anexoPdfAta" name="anexoPdfAta" data-select2-id="fp_be_processoedit_x_anexoPdfAta">
<?= anexoPdfOpcoesAta($Page->AnexoPdfAta) ?>
</select>
<script>
loadjs.ready("fp_be_processoedit", function() {
    ew.createSelect({ name: "anexoPdfAta", selectId: "fp_be_processoedit_x_anexoPdfAta", minimumResultsForSearch: 0 });
});
</script>
<small class="form-text text-muted">Ata usada no nome do arquivo. Em branco, usa a ata vinculada ao processo; sem vínculo, o PDF é anexado ao processo.</small>
</div></div>
</div>
<div id="r_anexoPdf">
    <label class="<?= $Page->LeftColumnClass ?>">Anexos do processo (opcional)</label>
    <div class="<?= $Page->RightColumnClass ?>"><div>
<?= anexoPdfBlocoFormulario($Page->AnexosPdfPendentes, intval($Page->IDnumeroProcesso->CurrentValue)) ?>
</div></div>
</div>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<?php if (!$Page->isConfirm()) { // Confirm page ?>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit" data-ew-action="set-action" data-value="confirm"><?= $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
<?php } else { ?>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("ConfirmBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="submit" data-ew-action="set-action" data-value="cancel"><?= $Language->phrase("CancelBtn") ?></button>
<?php } ?>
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
    ew.addEventHandlers("p_be_processo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
