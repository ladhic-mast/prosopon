<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Acertoinstn1n2Edit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { acertoinstn1n2: currentTable } });
var currentForm, currentPageID;
var facertoinstn1n2edit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    facertoinstn1n2edit = new ew.Form("facertoinstn1n2edit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = facertoinstn1n2edit;

    // Add fields
    var fields = currentTable.fields;
    facertoinstn1n2edit.addFields([
        ["id", [fields.id.visible && fields.id.required ? ew.Validators.required(fields.id.caption) : null], fields.id.isInvalid],
        ["acao", [fields.acao.visible && fields.acao.required ? ew.Validators.required(fields.acao.caption) : null], fields.acao.isInvalid],
        ["idNivel1", [fields.idNivel1.visible && fields.idNivel1.required ? ew.Validators.required(fields.idNivel1.caption) : null, ew.Validators.integer], fields.idNivel1.isInvalid],
        ["idPaiN2", [fields.idPaiN2.visible && fields.idPaiN2.required ? ew.Validators.required(fields.idPaiN2.caption) : null, ew.Validators.integer], fields.idPaiN2.isInvalid],
        ["idNivel2", [fields.idNivel2.visible && fields.idNivel2.required ? ew.Validators.required(fields.idNivel2.caption) : null, ew.Validators.integer], fields.idNivel2.isInvalid]
    ]);

    // Form_CustomValidate
    facertoinstn1n2edit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    facertoinstn1n2edit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("facertoinstn1n2edit");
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
<form name="facertoinstn1n2edit" id="facertoinstn1n2edit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="acertoinstn1n2">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->id->Visible) { // id ?>
    <div id="r_id"<?= $Page->id->rowAttributes() ?>>
        <label id="elh_acertoinstn1n2_id" class="<?= $Page->LeftColumnClass ?>"><?= $Page->id->caption() ?><?= $Page->id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->id->cellAttributes() ?>>
<span id="el_acertoinstn1n2_id">
<span<?= $Page->id->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->id->getDisplayValue($Page->id->EditValue))) ?>"></span>
<input type="hidden" data-table="acertoinstn1n2" data-field="x_id" data-hidden="1" name="x_id" id="x_id" value="<?= HtmlEncode($Page->id->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
    <div id="r_acao"<?= $Page->acao->rowAttributes() ?>>
        <label id="elh_acertoinstn1n2_acao" for="x_acao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->acao->caption() ?><?= $Page->acao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->acao->cellAttributes() ?>>
<span id="el_acertoinstn1n2_acao">
<input type="<?= $Page->acao->getInputTextType() ?>" name="x_acao" id="x_acao" data-table="acertoinstn1n2" data-field="x_acao" value="<?= $Page->acao->EditValue ?>" size="30" maxlength="255"<?= $Page->acao->editAttributes() ?> aria-describedby="x_acao_help">
<?= $Page->acao->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->acao->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idNivel1->Visible) { // idNivel1 ?>
    <div id="r_idNivel1"<?= $Page->idNivel1->rowAttributes() ?>>
        <label id="elh_acertoinstn1n2_idNivel1" for="x_idNivel1" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idNivel1->caption() ?><?= $Page->idNivel1->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idNivel1->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idNivel1">
<input type="<?= $Page->idNivel1->getInputTextType() ?>" name="x_idNivel1" id="x_idNivel1" data-table="acertoinstn1n2" data-field="x_idNivel1" value="<?= $Page->idNivel1->EditValue ?>" size="30"<?= $Page->idNivel1->editAttributes() ?> aria-describedby="x_idNivel1_help">
<?= $Page->idNivel1->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idNivel1->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idPaiN2->Visible) { // idPaiN2 ?>
    <div id="r_idPaiN2"<?= $Page->idPaiN2->rowAttributes() ?>>
        <label id="elh_acertoinstn1n2_idPaiN2" for="x_idPaiN2" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPaiN2->caption() ?><?= $Page->idPaiN2->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPaiN2->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idPaiN2">
<input type="<?= $Page->idPaiN2->getInputTextType() ?>" name="x_idPaiN2" id="x_idPaiN2" data-table="acertoinstn1n2" data-field="x_idPaiN2" value="<?= $Page->idPaiN2->EditValue ?>" size="30"<?= $Page->idPaiN2->editAttributes() ?> aria-describedby="x_idPaiN2_help">
<?= $Page->idPaiN2->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idPaiN2->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idNivel2->Visible) { // idNivel2 ?>
    <div id="r_idNivel2"<?= $Page->idNivel2->rowAttributes() ?>>
        <label id="elh_acertoinstn1n2_idNivel2" for="x_idNivel2" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idNivel2->caption() ?><?= $Page->idNivel2->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idNivel2->cellAttributes() ?>>
<span id="el_acertoinstn1n2_idNivel2">
<input type="<?= $Page->idNivel2->getInputTextType() ?>" name="x_idNivel2" id="x_idNivel2" data-table="acertoinstn1n2" data-field="x_idNivel2" value="<?= $Page->idNivel2->EditValue ?>" size="30"<?= $Page->idNivel2->editAttributes() ?> aria-describedby="x_idNivel2_help">
<?= $Page->idNivel2->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idNivel2->getErrorMessage() ?></div>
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
    ew.addEventHandlers("acertoinstn1n2");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
