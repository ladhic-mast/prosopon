<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInSuperadaEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_superada: currentTable } });
var currentForm, currentPageID;
var fp_in_superadaedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_superadaedit = new ew.Form("fp_in_superadaedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_in_superadaedit;

    // Add fields
    var fields = currentTable.fields;
    fp_in_superadaedit.addFields([
        ["idSup", [fields.idSup.visible && fields.idSup.required ? ew.Validators.required(fields.idSup.caption) : null], fields.idSup.isInvalid],
        ["idFica", [fields.idFica.visible && fields.idFica.required ? ew.Validators.required(fields.idFica.caption) : null, ew.Validators.integer], fields.idFica.isInvalid],
        ["nmSai", [fields.nmSai.visible && fields.nmSai.required ? ew.Validators.required(fields.nmSai.caption) : null], fields.nmSai.isInvalid],
        ["idSai", [fields.idSai.visible && fields.idSai.required ? ew.Validators.required(fields.idSai.caption) : null, ew.Validators.integer], fields.idSai.isInvalid],
        ["por", [fields.por.visible && fields.por.required ? ew.Validators.required(fields.por.caption) : null], fields.por.isInvalid],
        ["quando", [fields.quando.visible && fields.quando.required ? ew.Validators.required(fields.quando.caption) : null, ew.Validators.datetime(fields.quando.clientFormatPattern)], fields.quando.isInvalid]
    ]);

    // Form_CustomValidate
    fp_in_superadaedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_in_superadaedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_in_superadaedit.lists.idFica = <?= $Page->idFica->toClientList($Page) ?>;
    loadjs.done("fp_in_superadaedit");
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
<form name="fp_in_superadaedit" id="fp_in_superadaedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_superada">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idSup->Visible) { // idSup ?>
    <div id="r_idSup"<?= $Page->idSup->rowAttributes() ?>>
        <label id="elh_p_in_superada_idSup" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idSup->caption() ?><?= $Page->idSup->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idSup->cellAttributes() ?>>
<span id="el_p_in_superada_idSup">
<span<?= $Page->idSup->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idSup->getDisplayValue($Page->idSup->EditValue))) ?>"></span>
<input type="hidden" data-table="p_in_superada" data-field="x_idSup" data-hidden="1" name="x_idSup" id="x_idSup" value="<?= HtmlEncode($Page->idSup->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idFica->Visible) { // idFica ?>
    <div id="r_idFica"<?= $Page->idFica->rowAttributes() ?>>
        <label id="elh_p_in_superada_idFica" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idFica->caption() ?><?= $Page->idFica->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idFica->cellAttributes() ?>>
<span id="el_p_in_superada_idFica">
<?php
$onchange = $Page->idFica->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->idFica->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->idFica->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_idFica" class="ew-auto-suggest">
    <input type="<?= $Page->idFica->getInputTextType() ?>" class="form-control" name="sv_x_idFica" id="sv_x_idFica" value="<?= RemoveHtml($Page->idFica->EditValue) ?>" size="30"<?= $Page->idFica->editAttributes() ?> aria-describedby="x_idFica_help">
</span>
<selection-list hidden class="form-control" data-table="p_in_superada" data-field="x_idFica" data-input="sv_x_idFica" data-value-separator="<?= $Page->idFica->displayValueSeparatorAttribute() ?>" name="x_idFica" id="x_idFica" value="<?= HtmlEncode($Page->idFica->CurrentValue) ?>"<?= $onchange ?>></selection-list>
<?= $Page->idFica->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idFica->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_in_superadaedit", function() {
    fp_in_superadaedit.createAutoSuggest(Object.assign({"id":"x_idFica","forceSelect":false}, ew.vars.tables.p_in_superada.fields.idFica.autoSuggestOptions));
});
</script>
<?= $Page->idFica->Lookup->getParamTag($Page, "p_x_idFica") ?>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmSai->Visible) { // nmSai ?>
    <div id="r_nmSai"<?= $Page->nmSai->rowAttributes() ?>>
        <label id="elh_p_in_superada_nmSai" for="x_nmSai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmSai->caption() ?><?= $Page->nmSai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmSai->cellAttributes() ?>>
<span id="el_p_in_superada_nmSai">
<input type="<?= $Page->nmSai->getInputTextType() ?>" name="x_nmSai" id="x_nmSai" data-table="p_in_superada" data-field="x_nmSai" value="<?= $Page->nmSai->EditValue ?>" size="30" maxlength="150"<?= $Page->nmSai->editAttributes() ?> aria-describedby="x_nmSai_help">
<?= $Page->nmSai->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmSai->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idSai->Visible) { // idSai ?>
    <div id="r_idSai"<?= $Page->idSai->rowAttributes() ?>>
        <label id="elh_p_in_superada_idSai" for="x_idSai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idSai->caption() ?><?= $Page->idSai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idSai->cellAttributes() ?>>
<span id="el_p_in_superada_idSai">
<input type="<?= $Page->idSai->getInputTextType() ?>" name="x_idSai" id="x_idSai" data-table="p_in_superada" data-field="x_idSai" value="<?= $Page->idSai->EditValue ?>" size="30"<?= $Page->idSai->editAttributes() ?> aria-describedby="x_idSai_help">
<?= $Page->idSai->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idSai->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->por->Visible) { // por ?>
    <div id="r_por"<?= $Page->por->rowAttributes() ?>>
        <label id="elh_p_in_superada_por" for="x_por" class="<?= $Page->LeftColumnClass ?>"><?= $Page->por->caption() ?><?= $Page->por->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->por->cellAttributes() ?>>
<span id="el_p_in_superada_por">
<input type="<?= $Page->por->getInputTextType() ?>" name="x_por" id="x_por" data-table="p_in_superada" data-field="x_por" value="<?= $Page->por->EditValue ?>" size="30" maxlength="50"<?= $Page->por->editAttributes() ?> aria-describedby="x_por_help">
<?= $Page->por->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->por->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->quando->Visible) { // quando ?>
    <div id="r_quando"<?= $Page->quando->rowAttributes() ?>>
        <label id="elh_p_in_superada_quando" for="x_quando" class="<?= $Page->LeftColumnClass ?>"><?= $Page->quando->caption() ?><?= $Page->quando->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->quando->cellAttributes() ?>>
<span id="el_p_in_superada_quando">
<input type="<?= $Page->quando->getInputTextType() ?>" name="x_quando" id="x_quando" data-table="p_in_superada" data-field="x_quando" value="<?= $Page->quando->EditValue ?>"<?= $Page->quando->editAttributes() ?> aria-describedby="x_quando_help">
<?= $Page->quando->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->quando->getErrorMessage() ?></div>
<?php if (!$Page->quando->ReadOnly && !$Page->quando->Disabled && !isset($Page->quando->EditAttrs["readonly"]) && !isset($Page->quando->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["fp_in_superadaedit", "datetimepicker"], function () {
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
    ew.createDateTimePicker("fp_in_superadaedit", "x_quando", ew.deepAssign({"useCurrent":false}, options));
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
    ew.addEventHandlers("p_in_superada");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
