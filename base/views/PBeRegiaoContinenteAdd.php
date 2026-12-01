<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeRegiaoContinenteAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_regiao_continente: currentTable } });
var currentForm, currentPageID;
var fp_be_regiao_continenteadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_regiao_continenteadd = new ew.Form("fp_be_regiao_continenteadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_be_regiao_continenteadd;

    // Add fields
    var fields = currentTable.fields;
    fp_be_regiao_continenteadd.addFields([
        ["regiaoContinente", [fields.regiaoContinente.visible && fields.regiaoContinente.required ? ew.Validators.required(fields.regiaoContinente.caption) : null], fields.regiaoContinente.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_regiao_continenteadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_regiao_continenteadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_regiao_continenteadd");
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
<form name="fp_be_regiao_continenteadd" id="fp_be_regiao_continenteadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_regiao_continente">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->regiaoContinente->Visible) { // regiaoContinente ?>
    <div id="r_regiaoContinente"<?= $Page->regiaoContinente->rowAttributes() ?>>
        <label id="elh_p_be_regiao_continente_regiaoContinente" for="x_regiaoContinente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->regiaoContinente->caption() ?><?= $Page->regiaoContinente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->regiaoContinente->cellAttributes() ?>>
<span id="el_p_be_regiao_continente_regiaoContinente">
<input type="<?= $Page->regiaoContinente->getInputTextType() ?>" name="x_regiaoContinente" id="x_regiaoContinente" data-table="p_be_regiao_continente" data-field="x_regiaoContinente" value="<?= $Page->regiaoContinente->EditValue ?>" size="30" maxlength="30"<?= $Page->regiaoContinente->editAttributes() ?> aria-describedby="x_regiaoContinente_help">
<?= $Page->regiaoContinente->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->regiaoContinente->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_be_regiao_continente");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
