<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeComissaoPadraoAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_comissao_padrao: currentTable } });
var currentForm, currentPageID;
var fp_be_comissao_padraoadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_comissao_padraoadd = new ew.Form("fp_be_comissao_padraoadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_be_comissao_padraoadd;

    // Add fields
    var fields = currentTable.fields;
    fp_be_comissao_padraoadd.addFields([
        ["comissaoPadrao", [fields.comissaoPadrao.visible && fields.comissaoPadrao.required ? ew.Validators.required(fields.comissaoPadrao.caption) : null], fields.comissaoPadrao.isInvalid],
        ["idAreaCon", [fields.idAreaCon.visible && fields.idAreaCon.required ? ew.Validators.required(fields.idAreaCon.caption) : null, ew.Validators.integer], fields.idAreaCon.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_comissao_padraoadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_comissao_padraoadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_comissao_padraoadd");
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
<form name="fp_be_comissao_padraoadd" id="fp_be_comissao_padraoadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_comissao_padrao">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->comissaoPadrao->Visible) { // comissaoPadrao ?>
    <div id="r_comissaoPadrao"<?= $Page->comissaoPadrao->rowAttributes() ?>>
        <label id="elh_p_be_comissao_padrao_comissaoPadrao" for="x_comissaoPadrao" class="<?= $Page->LeftColumnClass ?>"><?= $Page->comissaoPadrao->caption() ?><?= $Page->comissaoPadrao->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->comissaoPadrao->cellAttributes() ?>>
<span id="el_p_be_comissao_padrao_comissaoPadrao">
<input type="<?= $Page->comissaoPadrao->getInputTextType() ?>" name="x_comissaoPadrao" id="x_comissaoPadrao" data-table="p_be_comissao_padrao" data-field="x_comissaoPadrao" value="<?= $Page->comissaoPadrao->EditValue ?>" size="30" maxlength="50"<?= $Page->comissaoPadrao->editAttributes() ?> aria-describedby="x_comissaoPadrao_help">
<?= $Page->comissaoPadrao->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->comissaoPadrao->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label id="elh_p_be_comissao_padrao_idAreaCon" for="x_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAreaCon->caption() ?><?= $Page->idAreaCon->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_be_comissao_padrao_idAreaCon">
<input type="<?= $Page->idAreaCon->getInputTextType() ?>" name="x_idAreaCon" id="x_idAreaCon" data-table="p_be_comissao_padrao" data-field="x_idAreaCon" value="<?= $Page->idAreaCon->EditValue ?>" size="30"<?= $Page->idAreaCon->editAttributes() ?> aria-describedby="x_idAreaCon_help">
<?= $Page->idAreaCon->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idAreaCon->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_be_comissao_padrao");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
