<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PAtAtributoAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_at_atributo: currentTable } });
var currentForm, currentPageID;
var fp_at_atributoadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_at_atributoadd = new ew.Form("fp_at_atributoadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_at_atributoadd;

    // Add fields
    var fields = currentTable.fields;
    fp_at_atributoadd.addFields([
        ["nmAtributo", [fields.nmAtributo.visible && fields.nmAtributo.required ? ew.Validators.required(fields.nmAtributo.caption) : null], fields.nmAtributo.isInvalid],
        ["vlAtributo", [fields.vlAtributo.visible && fields.vlAtributo.required ? ew.Validators.required(fields.vlAtributo.caption) : null], fields.vlAtributo.isInvalid],
        ["idSuperior", [fields.idSuperior.visible && fields.idSuperior.required ? ew.Validators.required(fields.idSuperior.caption) : null, ew.Validators.integer], fields.idSuperior.isInvalid]
    ]);

    // Form_CustomValidate
    fp_at_atributoadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_at_atributoadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_at_atributoadd.lists.nmAtributo = <?= $Page->nmAtributo->toClientList($Page) ?>;
    loadjs.done("fp_at_atributoadd");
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
<form name="fp_at_atributoadd" id="fp_at_atributoadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_at_atributo">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->nmAtributo->Visible) { // nmAtributo ?>
    <div id="r_nmAtributo"<?= $Page->nmAtributo->rowAttributes() ?>>
        <label id="elh_p_at_atributo_nmAtributo" for="x_nmAtributo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmAtributo->caption() ?><?= $Page->nmAtributo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmAtributo->cellAttributes() ?>>
<span id="el_p_at_atributo_nmAtributo">
    <select
        id="x_nmAtributo"
        name="x_nmAtributo"
        class="form-select ew-select<?= $Page->nmAtributo->isInvalidClass() ?>"
        data-select2-id="fp_at_atributoadd_x_nmAtributo"
        data-table="p_at_atributo"
        data-field="x_nmAtributo"
        data-value-separator="<?= $Page->nmAtributo->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->nmAtributo->getPlaceHolder()) ?>"
        <?= $Page->nmAtributo->editAttributes() ?>>
        <?= $Page->nmAtributo->selectOptionListHtml("x_nmAtributo") ?>
    </select>
    <?= $Page->nmAtributo->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->nmAtributo->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_at_atributoadd", function() {
    var options = { name: "x_nmAtributo", selectId: "fp_at_atributoadd_x_nmAtributo" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_at_atributoadd.lists.nmAtributo.lookupOptions.length) {
        options.data = { id: "x_nmAtributo", form: "fp_at_atributoadd" };
    } else {
        options.ajax = { id: "x_nmAtributo", form: "fp_at_atributoadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_at_atributo.fields.nmAtributo.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->vlAtributo->Visible) { // vlAtributo ?>
    <div id="r_vlAtributo"<?= $Page->vlAtributo->rowAttributes() ?>>
        <label id="elh_p_at_atributo_vlAtributo" for="x_vlAtributo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->vlAtributo->caption() ?><?= $Page->vlAtributo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->vlAtributo->cellAttributes() ?>>
<span id="el_p_at_atributo_vlAtributo">
<input type="<?= $Page->vlAtributo->getInputTextType() ?>" name="x_vlAtributo" id="x_vlAtributo" data-table="p_at_atributo" data-field="x_vlAtributo" value="<?= $Page->vlAtributo->EditValue ?>" size="30" maxlength="50"<?= $Page->vlAtributo->editAttributes() ?> aria-describedby="x_vlAtributo_help">
<?= $Page->vlAtributo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->vlAtributo->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idSuperior->Visible) { // idSuperior ?>
    <div id="r_idSuperior"<?= $Page->idSuperior->rowAttributes() ?>>
        <label id="elh_p_at_atributo_idSuperior" for="x_idSuperior" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idSuperior->caption() ?><?= $Page->idSuperior->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idSuperior->cellAttributes() ?>>
<span id="el_p_at_atributo_idSuperior">
<input type="<?= $Page->idSuperior->getInputTextType() ?>" name="x_idSuperior" id="x_idSuperior" data-table="p_at_atributo" data-field="x_idSuperior" value="<?= $Page->idSuperior->EditValue ?>" size="30"<?= $Page->idSuperior->editAttributes() ?> aria-describedby="x_idSuperior_help">
<?= $Page->idSuperior->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idSuperior->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_at_atributo");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
