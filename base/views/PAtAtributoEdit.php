<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PAtAtributoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_at_atributo: currentTable } });
var currentForm, currentPageID;
var fp_at_atributoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_at_atributoedit = new ew.Form("fp_at_atributoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_at_atributoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_at_atributoedit.addFields([
        ["idAtributo", [fields.idAtributo.visible && fields.idAtributo.required ? ew.Validators.required(fields.idAtributo.caption) : null], fields.idAtributo.isInvalid],
        ["nmAtributo", [fields.nmAtributo.visible && fields.nmAtributo.required ? ew.Validators.required(fields.nmAtributo.caption) : null], fields.nmAtributo.isInvalid],
        ["vlAtributo", [fields.vlAtributo.visible && fields.vlAtributo.required ? ew.Validators.required(fields.vlAtributo.caption) : null], fields.vlAtributo.isInvalid],
        ["idSuperior", [fields.idSuperior.visible && fields.idSuperior.required ? ew.Validators.required(fields.idSuperior.caption) : null, ew.Validators.integer], fields.idSuperior.isInvalid]
    ]);

    // Form_CustomValidate
    fp_at_atributoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_at_atributoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_at_atributoedit");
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
<form name="fp_at_atributoedit" id="fp_at_atributoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_at_atributo">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idAtributo->Visible) { // idAtributo ?>
    <div id="r_idAtributo"<?= $Page->idAtributo->rowAttributes() ?>>
        <label id="elh_p_at_atributo_idAtributo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAtributo->caption() ?><?= $Page->idAtributo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAtributo->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_at_atributo_idAtributo">
<span<?= $Page->idAtributo->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idAtributo->getDisplayValue($Page->idAtributo->EditValue))) ?>"></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_idAtributo" data-hidden="1" name="x_idAtributo" id="x_idAtributo" value="<?= HtmlEncode($Page->idAtributo->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_at_atributo_idAtributo">
<span<?= $Page->idAtributo->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idAtributo->getDisplayValue($Page->idAtributo->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_idAtributo" data-hidden="1" name="x_idAtributo" id="x_idAtributo" value="<?= HtmlEncode($Page->idAtributo->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
    <div id="r_nmAtributo"<?= $Page->nmAtributo->rowAttributes() ?>>
        <label id="elh_p_at_atributo_nmAtributo" for="x_nmAtributo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmAtributo->caption() ?><?= $Page->nmAtributo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmAtributo->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_at_atributo_nmAtributo">
<span<?= $Page->nmAtributo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->nmAtributo->getDisplayValue($Page->nmAtributo->EditValue) ?></span></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_nmAtributo" data-hidden="1" name="x_nmAtributo" id="x_nmAtributo" value="<?= HtmlEncode($Page->nmAtributo->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_at_atributo_nmAtributo">
<span<?= $Page->nmAtributo->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->nmAtributo->getDisplayValue($Page->nmAtributo->ViewValue) ?></span></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_nmAtributo" data-hidden="1" name="x_nmAtributo" id="x_nmAtributo" value="<?= HtmlEncode($Page->nmAtributo->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
    <div id="r_vlAtributo"<?= $Page->vlAtributo->rowAttributes() ?>>
        <label id="elh_p_at_atributo_vlAtributo" for="x_vlAtributo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->vlAtributo->caption() ?><?= $Page->vlAtributo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vlAtributo->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_at_atributo_vlAtributo">
<input type="<?= $Page->vlAtributo->getInputTextType() ?>" name="x_vlAtributo" id="x_vlAtributo" data-table="p_at_atributo" data-field="x_vlAtributo" value="<?= $Page->vlAtributo->EditValue ?>" size="30" maxlength="50"<?= $Page->vlAtributo->editAttributes() ?> aria-describedby="x_vlAtributo_help">
<?= $Page->vlAtributo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->vlAtributo->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_at_atributo_vlAtributo">
<span<?= $Page->vlAtributo->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->vlAtributo->getDisplayValue($Page->vlAtributo->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_vlAtributo" data-hidden="1" name="x_vlAtributo" id="x_vlAtributo" value="<?= HtmlEncode($Page->vlAtributo->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idSuperior->Visible) { // idSuperior ?>
    <div id="r_idSuperior"<?= $Page->idSuperior->rowAttributes() ?>>
        <label id="elh_p_at_atributo_idSuperior" for="x_idSuperior" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idSuperior->caption() ?><?= $Page->idSuperior->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idSuperior->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_at_atributo_idSuperior">
<input type="<?= $Page->idSuperior->getInputTextType() ?>" name="x_idSuperior" id="x_idSuperior" data-table="p_at_atributo" data-field="x_idSuperior" value="<?= $Page->idSuperior->EditValue ?>" size="30"<?= $Page->idSuperior->editAttributes() ?> aria-describedby="x_idSuperior_help">
<?= $Page->idSuperior->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idSuperior->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_at_atributo_idSuperior">
<span<?= $Page->idSuperior->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idSuperior->getDisplayValue($Page->idSuperior->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_at_atributo" data-field="x_idSuperior" data-hidden="1" name="x_idSuperior" id="x_idSuperior" value="<?= HtmlEncode($Page->idSuperior->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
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
    ew.addEventHandlers("p_at_atributo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
