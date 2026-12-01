<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeAtaEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_ata: currentTable } });
var currentForm, currentPageID;
var fp_be_ataedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_ataedit = new ew.Form("fp_be_ataedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_be_ataedit;

    // Add fields
    var fields = currentTable.fields;
    fp_be_ataedit.addFields([
        ["IDnumeroAta", [fields.IDnumeroAta.visible && fields.IDnumeroAta.required ? ew.Validators.required(fields.IDnumeroAta.caption) : null], fields.IDnumeroAta.isInvalid],
        ["numeroAta", [fields.numeroAta.visible && fields.numeroAta.required ? ew.Validators.required(fields.numeroAta.caption) : null, ew.Validators.integer], fields.numeroAta.isInvalid],
        ["dtAta", [fields.dtAta.visible && fields.dtAta.required ? ew.Validators.required(fields.dtAta.caption) : null, ew.Validators.datetime(fields.dtAta.clientFormatPattern)], fields.dtAta.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_ataedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_ataedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    loadjs.done("fp_be_ataedit");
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
<form name="fp_be_ataedit" id="fp_be_ataedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post" enctype="multipart/form-data">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_ata">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->IDnumeroAta->Visible) { // IDnumeroAta ?>
    <div id="r_IDnumeroAta"<?= $Page->IDnumeroAta->rowAttributes() ?>>
        <label id="elh_p_be_ata_IDnumeroAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->IDnumeroAta->caption() ?><?= $Page->IDnumeroAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->IDnumeroAta->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_ata_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->IDnumeroAta->getDisplayValue($Page->IDnumeroAta->EditValue))) ?>"></span>
<input type="hidden" data-table="p_be_ata" data-field="x_IDnumeroAta" data-hidden="1" name="x_IDnumeroAta" id="x_IDnumeroAta" value="<?= HtmlEncode($Page->IDnumeroAta->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_be_ata_IDnumeroAta">
<span<?= $Page->IDnumeroAta->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->IDnumeroAta->getDisplayValue($Page->IDnumeroAta->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_ata" data-field="x_IDnumeroAta" data-hidden="1" name="x_IDnumeroAta" id="x_IDnumeroAta" value="<?= HtmlEncode($Page->IDnumeroAta->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->numeroAta->Visible) { // numeroAta ?>
    <div id="r_numeroAta"<?= $Page->numeroAta->rowAttributes() ?>>
        <label id="elh_p_be_ata_numeroAta" for="x_numeroAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->numeroAta->caption() ?><?= $Page->numeroAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->numeroAta->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_ata_numeroAta">
<input type="<?= $Page->numeroAta->getInputTextType() ?>" name="x_numeroAta" id="x_numeroAta" data-table="p_be_ata" data-field="x_numeroAta" value="<?= $Page->numeroAta->EditValue ?>" size="30"<?= $Page->numeroAta->editAttributes() ?> aria-describedby="x_numeroAta_help">
<?= $Page->numeroAta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->numeroAta->getErrorMessage() ?></div>
<input type="hidden" data-table="p_be_ata" data-field="x_numeroAta" data-hidden="1" name="o_numeroAta" id="o_numeroAta" value="<?= HtmlEncode($Page->numeroAta->OldValue ?? $Page->numeroAta->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_be_ata_numeroAta">
<span<?= $Page->numeroAta->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->numeroAta->getDisplayValue($Page->numeroAta->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_ata" data-field="x_numeroAta" data-hidden="1" name="x_numeroAta" id="x_numeroAta" value="<?= HtmlEncode($Page->numeroAta->FormValue) ?>">
<input type="hidden" data-table="p_be_ata" data-field="x_numeroAta" data-hidden="1" name="o_numeroAta" id="o_numeroAta" value="<?= HtmlEncode($Page->numeroAta->OldValue ?? $Page->numeroAta->CurrentValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->dtAta->Visible) { // dtAta ?>
    <div id="r_dtAta"<?= $Page->dtAta->rowAttributes() ?>>
        <label id="elh_p_be_ata_dtAta" for="x_dtAta" class="<?= $Page->LeftColumnClass ?>"><?= $Page->dtAta->caption() ?><?= $Page->dtAta->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->dtAta->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_be_ata_dtAta">
<input type="<?= $Page->dtAta->getInputTextType() ?>" name="x_dtAta" id="x_dtAta" data-table="p_be_ata" data-field="x_dtAta" value="<?= $Page->dtAta->EditValue ?>"<?= $Page->dtAta->editAttributes() ?> aria-describedby="x_dtAta_help">
<?= $Page->dtAta->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->dtAta->getErrorMessage() ?></div>
<?php if (!$Page->dtAta->ReadOnly && !$Page->dtAta->Disabled && !isset($Page->dtAta->EditAttrs["readonly"]) && !isset($Page->dtAta->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_be_ataedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fp_be_ataedit", "x_dtAta", ew.deepAssign({"useCurrent":false}, options));
});
</script>
<?php } ?>
</span>
<?php } else { ?>
<span id="el_p_be_ata_dtAta">
<span<?= $Page->dtAta->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->dtAta->getDisplayValue($Page->dtAta->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_be_ata" data-field="x_dtAta" data-hidden="1" name="x_dtAta" id="x_dtAta" value="<?= HtmlEncode($Page->dtAta->FormValue) ?>">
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
    ew.addEventHandlers("p_be_ata");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
