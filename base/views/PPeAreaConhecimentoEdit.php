<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeAreaConhecimentoEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_area_conhecimento: currentTable } });
var currentForm, currentPageID;
var fp_pe_area_conhecimentoedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_area_conhecimentoedit = new ew.Form("fp_pe_area_conhecimentoedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_pe_area_conhecimentoedit;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_area_conhecimentoedit.addFields([
        ["idAreaCon", [fields.idAreaCon.visible && fields.idAreaCon.required ? ew.Validators.required(fields.idAreaCon.caption) : null], fields.idAreaCon.isInvalid],
        ["areaConhecimento", [fields.areaConhecimento.visible && fields.areaConhecimento.required ? ew.Validators.required(fields.areaConhecimento.caption) : null], fields.areaConhecimento.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_area_conhecimentoedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_area_conhecimentoedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_pe_area_conhecimentoedit");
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
<form name="fp_pe_area_conhecimentoedit" id="fp_pe_area_conhecimentoedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_area_conhecimento">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label id="elh_p_pe_area_conhecimento_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAreaCon->caption() ?><?= $Page->idAreaCon->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_area_conhecimento_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idAreaCon->getDisplayValue($Page->idAreaCon->EditValue))) ?>"></span>
<input type="hidden" data-table="p_pe_area_conhecimento" data-field="x_idAreaCon" data-hidden="1" name="x_idAreaCon" id="x_idAreaCon" value="<?= HtmlEncode($Page->idAreaCon->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->areaConhecimento->Visible) { // areaConhecimento ?>
    <div id="r_areaConhecimento"<?= $Page->areaConhecimento->rowAttributes() ?>>
        <label id="elh_p_pe_area_conhecimento_areaConhecimento" for="x_areaConhecimento" class="<?= $Page->LeftColumnClass ?>"><?= $Page->areaConhecimento->caption() ?><?= $Page->areaConhecimento->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->areaConhecimento->cellAttributes() ?>>
<span id="el_p_pe_area_conhecimento_areaConhecimento">
<input type="<?= $Page->areaConhecimento->getInputTextType() ?>" name="x_areaConhecimento" id="x_areaConhecimento" data-table="p_pe_area_conhecimento" data-field="x_areaConhecimento" value="<?= $Page->areaConhecimento->EditValue ?>" size="30" maxlength="50"<?= $Page->areaConhecimento->editAttributes() ?> aria-describedby="x_areaConhecimento_help">
<?= $Page->areaConhecimento->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->areaConhecimento->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_pe_area_conhecimento");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
