<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PVInSubstituiInstitutEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_v_in_substitui_institut: currentTable } });
var currentForm, currentPageID;
var fp_v_in_substitui_institutedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_v_in_substitui_institutedit = new ew.Form("fp_v_in_substitui_institutedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_v_in_substitui_institutedit;

    // Add fields
    var fields = currentTable.fields;
    fp_v_in_substitui_institutedit.addFields([
        ["idInstit", [fields.idInstit.visible && fields.idInstit.required ? ew.Validators.required(fields.idInstit.caption) : null], fields.idInstit.isInvalid],
        ["nmInstit", [fields.nmInstit.visible && fields.nmInstit.required ? ew.Validators.required(fields.nmInstit.caption) : null], fields.nmInstit.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null], fields.flagNomeCorreto.isInvalid]
    ]);

    // Form_CustomValidate
    fp_v_in_substitui_institutedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_v_in_substitui_institutedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_v_in_substitui_institutedit.lists.flagNomeCorreto = <?= $Page->flagNomeCorreto->toClientList($Page) ?>;
    loadjs.done("fp_v_in_substitui_institutedit");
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
<form name="fp_v_in_substitui_institutedit" id="fp_v_in_substitui_institutedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_v_in_substitui_institut">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idInstit->Visible) { // idInstit ?>
    <div id="r_idInstit"<?= $Page->idInstit->rowAttributes() ?>>
        <label id="elh_p_v_in_substitui_institut_idInstit" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idInstit->caption() ?><?= $Page->idInstit->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idInstit->cellAttributes() ?>>
<span id="el_p_v_in_substitui_institut_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idInstit->getDisplayValue($Page->idInstit->EditValue))) ?>"></span>
<input type="hidden" data-table="p_v_in_substitui_institut" data-field="x_idInstit" data-hidden="1" name="x_idInstit" id="x_idInstit" value="<?= HtmlEncode($Page->idInstit->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
    <div id="r_nmInstit"<?= $Page->nmInstit->rowAttributes() ?>>
        <label id="elh_p_v_in_substitui_institut_nmInstit" for="x_nmInstit" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmInstit->caption() ?><?= $Page->nmInstit->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmInstit->cellAttributes() ?>>
<span id="el_p_v_in_substitui_institut_nmInstit">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x_nmInstit" id="x_nmInstit" data-table="p_v_in_substitui_institut" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?> aria-describedby="x_nmInstit_help">
<?= $Page->nmInstit->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
    <div id="r_flagNomeCorreto"<?= $Page->flagNomeCorreto->rowAttributes() ?>>
        <label id="elh_p_v_in_substitui_institut_flagNomeCorreto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->flagNomeCorreto->caption() ?><?= $Page->flagNomeCorreto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<span id="el_p_v_in_substitui_institut_flagNomeCorreto">
<template id="tp_x_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_v_in_substitui_institut" data-field="x_flagNomeCorreto" name="x_flagNomeCorreto" id="x_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_flagNomeCorreto" class="ew-item-list"></div>
<selection-list hidden
    id="x_flagNomeCorreto"
    name="x_flagNomeCorreto"
    value="<?= HtmlEncode($Page->flagNomeCorreto->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_flagNomeCorreto"
    data-bs-target="dsl_x_flagNomeCorreto"
    data-repeatcolumn="5"
    class="form-control<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
    data-table="p_v_in_substitui_institut"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<?= $Page->flagNomeCorreto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_v_in_substitui_institut");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
