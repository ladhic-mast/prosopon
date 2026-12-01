<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeSuperadoRevertidoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_superado_revertido: currentTable } });
var currentForm, currentPageID;
var fp_pe_superado_revertidoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_superado_revertidoedit = new ew.Form("fp_pe_superado_revertidoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_pe_superado_revertidoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_superado_revertidoedit.addFields([
        ["idRevertido", [fields.idRevertido.visible && fields.idRevertido.required ? ew.Validators.required(fields.idRevertido.caption) : null], fields.idRevertido.isInvalid],
        ["idSuperado", [fields.idSuperado.visible && fields.idSuperado.required ? ew.Validators.required(fields.idSuperado.caption) : null, ew.Validators.integer], fields.idSuperado.isInvalid],
        ["idPessoa", [fields.idPessoa.visible && fields.idPessoa.required ? ew.Validators.required(fields.idPessoa.caption) : null, ew.Validators.integer], fields.idPessoa.isInvalid],
        ["idPessoaOri", [fields.idPessoaOri.visible && fields.idPessoaOri.required ? ew.Validators.required(fields.idPessoaOri.caption) : null, ew.Validators.integer], fields.idPessoaOri.isInvalid],
        ["nmPessoaOri", [fields.nmPessoaOri.visible && fields.nmPessoaOri.required ? ew.Validators.required(fields.nmPessoaOri.caption) : null], fields.nmPessoaOri.isInvalid],
        ["por", [fields.por.visible && fields.por.required ? ew.Validators.required(fields.por.caption) : null], fields.por.isInvalid],
        ["quando", [fields.quando.visible && fields.quando.required ? ew.Validators.required(fields.quando.caption) : null, ew.Validators.datetime(fields.quando.clientFormatPattern)], fields.quando.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_superado_revertidoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_superado_revertidoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_pe_superado_revertidoedit");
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
<form name="fp_pe_superado_revertidoedit" id="fp_pe_superado_revertidoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_superado_revertido">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idRevertido->Visible) { // idRevertido ?>
    <div id="r_idRevertido"<?= $Page->idRevertido->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_idRevertido" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idRevertido->caption() ?><?= $Page->idRevertido->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idRevertido->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idRevertido">
<span<?= $Page->idRevertido->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idRevertido->getDisplayValue($Page->idRevertido->EditValue))) ?>"></span>
<input type="hidden" data-table="p_pe_superado_revertido" data-field="x_idRevertido" data-hidden="1" name="x_idRevertido" id="x_idRevertido" value="<?= HtmlEncode($Page->idRevertido->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idSuperado->Visible) { // idSuperado ?>
    <div id="r_idSuperado"<?= $Page->idSuperado->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_idSuperado" for="x_idSuperado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idSuperado->caption() ?><?= $Page->idSuperado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idSuperado->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idSuperado">
<input type="<?= $Page->idSuperado->getInputTextType() ?>" name="x_idSuperado" id="x_idSuperado" data-table="p_pe_superado_revertido" data-field="x_idSuperado" value="<?= $Page->idSuperado->EditValue ?>" size="30"<?= $Page->idSuperado->editAttributes() ?> aria-describedby="x_idSuperado_help">
<?= $Page->idSuperado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idSuperado->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <div id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_idPessoa" for="x_idPessoa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPessoa->caption() ?><?= $Page->idPessoa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idPessoa">
<input type="<?= $Page->idPessoa->getInputTextType() ?>" name="x_idPessoa" id="x_idPessoa" data-table="p_pe_superado_revertido" data-field="x_idPessoa" value="<?= $Page->idPessoa->EditValue ?>" size="30"<?= $Page->idPessoa->editAttributes() ?> aria-describedby="x_idPessoa_help">
<?= $Page->idPessoa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idPessoa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idPessoaOri->Visible) { // idPessoaOri ?>
    <div id="r_idPessoaOri"<?= $Page->idPessoaOri->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_idPessoaOri" for="x_idPessoaOri" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPessoaOri->caption() ?><?= $Page->idPessoaOri->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPessoaOri->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_idPessoaOri">
<input type="<?= $Page->idPessoaOri->getInputTextType() ?>" name="x_idPessoaOri" id="x_idPessoaOri" data-table="p_pe_superado_revertido" data-field="x_idPessoaOri" value="<?= $Page->idPessoaOri->EditValue ?>" size="30"<?= $Page->idPessoaOri->editAttributes() ?> aria-describedby="x_idPessoaOri_help">
<?= $Page->idPessoaOri->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idPessoaOri->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmPessoaOri->Visible) { // nmPessoaOri ?>
    <div id="r_nmPessoaOri"<?= $Page->nmPessoaOri->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_nmPessoaOri" for="x_nmPessoaOri" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmPessoaOri->caption() ?><?= $Page->nmPessoaOri->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmPessoaOri->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_nmPessoaOri">
<input type="<?= $Page->nmPessoaOri->getInputTextType() ?>" name="x_nmPessoaOri" id="x_nmPessoaOri" data-table="p_pe_superado_revertido" data-field="x_nmPessoaOri" value="<?= $Page->nmPessoaOri->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoaOri->editAttributes() ?> aria-describedby="x_nmPessoaOri_help">
<?= $Page->nmPessoaOri->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmPessoaOri->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
    <div id="r_por"<?= $Page->por->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_por" for="x_por" class="<?= $Page->LeftColumnClass ?>"><?= $Page->por->caption() ?><?= $Page->por->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->por->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_por">
<input type="<?= $Page->por->getInputTextType() ?>" name="x_por" id="x_por" data-table="p_pe_superado_revertido" data-field="x_por" value="<?= $Page->por->EditValue ?>" size="30" maxlength="30"<?= $Page->por->editAttributes() ?> aria-describedby="x_por_help">
<?= $Page->por->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->por->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
    <div id="r_quando"<?= $Page->quando->rowAttributes() ?>>
        <label id="elh_p_pe_superado_revertido_quando" for="x_quando" class="<?= $Page->LeftColumnClass ?>"><?= $Page->quando->caption() ?><?= $Page->quando->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->quando->cellAttributes() ?>>
<span id="el_p_pe_superado_revertido_quando">
<input type="<?= $Page->quando->getInputTextType() ?>" name="x_quando" id="x_quando" data-table="p_pe_superado_revertido" data-field="x_quando" value="<?= $Page->quando->EditValue ?>"<?= $Page->quando->editAttributes() ?> aria-describedby="x_quando_help">
<?= $Page->quando->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->quando->getErrorMessage() ?></div>
<?php if (!$Page->quando->ReadOnly && !$Page->quando->Disabled && !isset($Page->quando->EditAttrs["readonly"]) && !isset($Page->quando->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_pe_superado_revertidoedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fp_pe_superado_revertidoedit", "x_quando", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
</span>
</div></div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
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
    ew.addEventHandlers("p_pe_superado_revertido");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
