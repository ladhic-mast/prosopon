<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeLattesValidadoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_lattes_validado: currentTable } });
var currentForm, currentPageID;
var fp_pe_lattes_validadoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_lattes_validadoedit = new ew.Form("fp_pe_lattes_validadoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_pe_lattes_validadoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_lattes_validadoedit.addFields([
        ["idPessoa", [fields.idPessoa.visible && fields.idPessoa.required ? ew.Validators.required(fields.idPessoa.caption) : null, ew.Validators.integer], fields.idPessoa.isInvalid],
        ["lattesOK", [fields.lattesOK.visible && fields.lattesOK.required ? ew.Validators.required(fields.lattesOK.caption) : null, ew.Validators.integer], fields.lattesOK.isInvalid],
        ["idLattes16", [fields.idLattes16.visible && fields.idLattes16.required ? ew.Validators.required(fields.idLattes16.caption) : null], fields.idLattes16.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_lattes_validadoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_lattes_validadoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_pe_lattes_validadoedit");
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
<form name="fp_pe_lattes_validadoedit" id="fp_pe_lattes_validadoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_lattes_validado">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <div id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <label id="elh_p_pe_lattes_validado_idPessoa" for="x_idPessoa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPessoa->caption() ?><?= $Page->idPessoa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPessoa->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_idPessoa">
<input type="<?= $Page->idPessoa->getInputTextType() ?>" name="x_idPessoa" id="x_idPessoa" data-table="p_pe_lattes_validado" data-field="x_idPessoa" value="<?= $Page->idPessoa->EditValue ?>" size="30"<?= $Page->idPessoa->editAttributes() ?> aria-describedby="x_idPessoa_help">
<?= $Page->idPessoa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idPessoa->getErrorMessage() ?></div>
<input type="hidden" data-table="p_pe_lattes_validado" data-field="x_idPessoa" data-hidden="1" name="o_idPessoa" id="o_idPessoa" value="<?= HtmlEncode($Page->idPessoa->OldValue ?? $Page->idPessoa->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->lattesOK->Visible) { // lattesOK ?>
    <div id="r_lattesOK"<?= $Page->lattesOK->rowAttributes() ?>>
        <label id="elh_p_pe_lattes_validado_lattesOK" for="x_lattesOK" class="<?= $Page->LeftColumnClass ?>"><?= $Page->lattesOK->caption() ?><?= $Page->lattesOK->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->lattesOK->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_lattesOK">
<input type="<?= $Page->lattesOK->getInputTextType() ?>" name="x_lattesOK" id="x_lattesOK" data-table="p_pe_lattes_validado" data-field="x_lattesOK" value="<?= $Page->lattesOK->EditValue ?>" size="30"<?= $Page->lattesOK->editAttributes() ?> aria-describedby="x_lattesOK_help">
<?= $Page->lattesOK->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->lattesOK->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
    <div id="r_idLattes16"<?= $Page->idLattes16->rowAttributes() ?>>
        <label id="elh_p_pe_lattes_validado_idLattes16" for="x_idLattes16" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idLattes16->caption() ?><?= $Page->idLattes16->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idLattes16->cellAttributes() ?>>
<span id="el_p_pe_lattes_validado_idLattes16">
<input type="<?= $Page->idLattes16->getInputTextType() ?>" name="x_idLattes16" id="x_idLattes16" data-table="p_pe_lattes_validado" data-field="x_idLattes16" value="<?= $Page->idLattes16->EditValue ?>" size="30" maxlength="16"<?= $Page->idLattes16->editAttributes() ?> aria-describedby="x_idLattes16_help">
<?= $Page->idLattes16->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idLattes16->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_pe_lattes_validado");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
