<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPeAreaConhecimentoAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_area_conhecimento: currentTable } });
var currentForm, currentPageID;
var fp_pe_area_conhecimentoadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_area_conhecimentoadd = new ew.Form("fp_pe_area_conhecimentoadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_pe_area_conhecimentoadd;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_area_conhecimentoadd.addFields([
        ["areaConhecimento", [fields.areaConhecimento.visible && fields.areaConhecimento.required ? ew.Validators.required(fields.areaConhecimento.caption) : null], fields.areaConhecimento.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_area_conhecimentoadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_area_conhecimentoadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_pe_area_conhecimentoadd");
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
<form name="fp_pe_area_conhecimentoadd" id="fp_pe_area_conhecimentoadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_area_conhecimento">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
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
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("AddBtn") ?></button>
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
