<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeComissaoPadraoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_comissao_padrao: currentTable } });
var currentForm, currentPageID;
var fp_be_comissao_padraoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_comissao_padraoedit = new ew.Form("fp_be_comissao_padraoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_be_comissao_padraoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_be_comissao_padraoedit.addFields([
        ["idComissaoPadrao", [fields.idComissaoPadrao.visible && fields.idComissaoPadrao.required ? ew.Validators.required(fields.idComissaoPadrao.caption) : null], fields.idComissaoPadrao.isInvalid],
        ["comissaoPadrao", [fields.comissaoPadrao.visible && fields.comissaoPadrao.required ? ew.Validators.required(fields.comissaoPadrao.caption) : null], fields.comissaoPadrao.isInvalid],
        ["idAreaCon", [fields.idAreaCon.visible && fields.idAreaCon.required ? ew.Validators.required(fields.idAreaCon.caption) : null, ew.Validators.integer], fields.idAreaCon.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_comissao_padraoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_comissao_padraoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_comissao_padraoedit");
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
<form name="fp_be_comissao_padraoedit" id="fp_be_comissao_padraoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_comissao_padrao">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idComissaoPadrao->Visible) { // idComissaoPadrao ?>
    <div id="r_idComissaoPadrao"<?= $Page->idComissaoPadrao->rowAttributes() ?>>
        <label id="elh_p_be_comissao_padrao_idComissaoPadrao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idComissaoPadrao->caption() ?><?= $Page->idComissaoPadrao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idComissaoPadrao->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_comissao_padrao_idComissaoPadrao">
<span<?= $Page->idComissaoPadrao->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idComissaoPadrao->getDisplayValue($Page->idComissaoPadrao->EditValue))) ?>"></span>
<input type="hidden" data-table="p_be_comissao_padrao" data-field="x_idComissaoPadrao" data-hidden="1" name="x_idComissaoPadrao" id="x_idComissaoPadrao" value="<?= HtmlEncode($Page->idComissaoPadrao->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_be_comissao_padrao_idComissaoPadrao">
<span<?= $Page->idComissaoPadrao->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idComissaoPadrao->getDisplayValue($Page->idComissaoPadrao->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_comissao_padrao" data-field="x_idComissaoPadrao" data-hidden="1" name="x_idComissaoPadrao" id="x_idComissaoPadrao" value="<?= HtmlEncode($Page->idComissaoPadrao->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
    <div id="r_comissaoPadrao"<?= $Page->comissaoPadrao->rowAttributes() ?>>
        <label id="elh_p_be_comissao_padrao_comissaoPadrao" for="x_comissaoPadrao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->comissaoPadrao->caption() ?><?= $Page->comissaoPadrao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->comissaoPadrao->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_comissao_padrao_comissaoPadrao">
<input type="<?= $Page->comissaoPadrao->getInputTextType() ?>" name="x_comissaoPadrao" id="x_comissaoPadrao" data-table="p_be_comissao_padrao" data-field="x_comissaoPadrao" value="<?= $Page->comissaoPadrao->EditValue ?>" size="30" maxlength="50"<?= $Page->comissaoPadrao->editAttributes() ?> aria-describedby="x_comissaoPadrao_help">
<?= $Page->comissaoPadrao->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->comissaoPadrao->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_be_comissao_padrao_comissaoPadrao">
<span<?= $Page->comissaoPadrao->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->comissaoPadrao->getDisplayValue($Page->comissaoPadrao->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_comissao_padrao" data-field="x_comissaoPadrao" data-hidden="1" name="x_comissaoPadrao" id="x_comissaoPadrao" value="<?= HtmlEncode($Page->comissaoPadrao->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label id="elh_p_be_comissao_padrao_idAreaCon" for="x_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAreaCon->caption() ?><?= $Page->idAreaCon->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAreaCon->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_comissao_padrao_idAreaCon">
<input type="<?= $Page->idAreaCon->getInputTextType() ?>" name="x_idAreaCon" id="x_idAreaCon" data-table="p_be_comissao_padrao" data-field="x_idAreaCon" value="<?= $Page->idAreaCon->EditValue ?>" size="30"<?= $Page->idAreaCon->editAttributes() ?> aria-describedby="x_idAreaCon_help">
<?= $Page->idAreaCon->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idAreaCon->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_be_comissao_padrao_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idAreaCon->getDisplayValue($Page->idAreaCon->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_comissao_padrao" data-field="x_idAreaCon" data-hidden="1" name="x_idAreaCon" id="x_idAreaCon" value="<?= HtmlEncode($Page->idAreaCon->FormValue) ?>">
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
    ew.addEventHandlers("p_be_comissao_padrao");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
