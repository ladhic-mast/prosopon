<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeAtaAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_ata: currentTable } });
var currentForm, currentPageID;
var fp_be_ataadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_ataadd = new ew.Form("fp_be_ataadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_be_ataadd;

    // Add fields
    var fields = currentTable.fields;
    fp_be_ataadd.addFields([
        ["numeroAta", [fields.numeroAta.visible && fields.numeroAta.required ? ew.Validators.required(fields.numeroAta.caption) : null, ew.Validators.integer], fields.numeroAta.isInvalid],
        ["dtAta", [fields.dtAta.visible && fields.dtAta.required ? ew.Validators.required(fields.dtAta.caption) : null, ew.Validators.datetime(fields.dtAta.clientFormatPattern)], fields.dtAta.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_ataadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_ataadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_ataadd");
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
<form name="fp_be_ataadd" id="fp_be_ataadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" enctype="multipart/form-data">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_ata">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
    <div id="r_numeroAta"<?= $Page->numeroAta->rowAttributes() ?>>
        <label id="elh_p_be_ata_numeroAta" for="x_numeroAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->numeroAta->caption() ?><?= $Page->numeroAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->numeroAta->cellAttributes() ?>>
<span id="el_p_be_ata_numeroAta">
<input type="<?= $Page->numeroAta->getInputTextType() ?>" name="x_numeroAta" id="x_numeroAta" data-table="p_be_ata" data-field="x_numeroAta" value="<?= $Page->numeroAta->EditValue ?>" size="30"<?= $Page->numeroAta->editAttributes() ?> aria-describedby="x_numeroAta_help">
<?= $Page->numeroAta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->numeroAta->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
    <div id="r_dtAta"<?= $Page->dtAta->rowAttributes() ?>>
        <label id="elh_p_be_ata_dtAta" for="x_dtAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->dtAta->caption() ?><?= $Page->dtAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->dtAta->cellAttributes() ?>>
<span id="el_p_be_ata_dtAta">
<input type="<?= $Page->dtAta->getInputTextType() ?>" name="x_dtAta" id="x_dtAta" data-table="p_be_ata" data-field="x_dtAta" value="<?= $Page->dtAta->EditValue ?>"<?= $Page->dtAta->editAttributes() ?> aria-describedby="x_dtAta_help">
<?= $Page->dtAta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->dtAta->getErrorMessage() ?></div>
<?php if (!$Page->dtAta->ReadOnly && !$Page->dtAta->Disabled && !isset($Page->dtAta->EditAttrs["readonly"]) && !isset($Page->dtAta->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_be_ataadd", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fp_be_ataadd", "x_dtAta", ew.deepAssign({"useCurrent":false}, options));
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
    ew.addEventHandlers("p_be_ata");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
