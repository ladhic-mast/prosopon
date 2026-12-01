<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoaedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_pessoaedit = new ew.Form("fp_pe_pessoaedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_pe_pessoaedit;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_pessoaedit.addFields([
        ["idPessoa", [fields.idPessoa.visible && fields.idPessoa.required ? ew.Validators.required(fields.idPessoa.caption) : null], fields.idPessoa.isInvalid],
        ["nmPessoa", [fields.nmPessoa.visible && fields.nmPessoa.required ? ew.Validators.required(fields.nmPessoa.caption) : null], fields.nmPessoa.isInvalid],
        ["sexo", [fields.sexo.visible && fields.sexo.required ? ew.Validators.required(fields.sexo.caption) : null], fields.sexo.isInvalid],
        ["idAreaCon", [fields.idAreaCon.visible && fields.idAreaCon.required ? ew.Validators.required(fields.idAreaCon.caption) : null], fields.idAreaCon.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_pessoaedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_pessoaedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_pe_pessoaedit.lists.idAreaCon = <?= $Page->idAreaCon->toClientList($Page) ?>;
    loadjs.done("fp_pe_pessoaedit");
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
<form name="fp_pe_pessoaedit" id="fp_pe_pessoaedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <div id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_idPessoa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPessoa->caption() ?><?= $Page->idPessoa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPessoa->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_pe_pessoa_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idPessoa->getDisplayValue($Page->idPessoa->EditValue))) ?>"></span>
<input type="hidden" data-table="p_pe_pessoa" data-field="x_idPessoa" data-hidden="1" name="x_idPessoa" id="x_idPessoa" value="<?= HtmlEncode($Page->idPessoa->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_pe_pessoa_idPessoa">
<span<?= $Page->idPessoa->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idPessoa->getDisplayValue($Page->idPessoa->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_pe_pessoa" data-field="x_idPessoa" data-hidden="1" name="x_idPessoa" id="x_idPessoa" value="<?= HtmlEncode($Page->idPessoa->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <div id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_nmPessoa" for="x_nmPessoa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmPessoa->caption() ?><?= $Page->nmPessoa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmPessoa->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_pe_pessoa_nmPessoa">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x_nmPessoa" id="x_nmPessoa" data-table="p_pe_pessoa" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?> aria-describedby="x_nmPessoa_help">
<?= $Page->nmPessoa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_pe_pessoa_nmPessoa">
<span<?= $Page->nmPessoa->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->nmPessoa->getDisplayValue($Page->nmPessoa->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_pe_pessoa" data-field="x_nmPessoa" data-hidden="1" name="x_nmPessoa" id="x_nmPessoa" value="<?= HtmlEncode($Page->nmPessoa->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->sexo->Visible) { // sexo ?>
    <div id="r_sexo"<?= $Page->sexo->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_sexo" for="x_sexo" class="<?= $Page->LeftColumnClass ?>"><?= $Page->sexo->caption() ?><?= $Page->sexo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->sexo->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_pe_pessoa_sexo">
<input type="<?= $Page->sexo->getInputTextType() ?>" name="x_sexo" id="x_sexo" data-table="p_pe_pessoa" data-field="x_sexo" value="<?= $Page->sexo->EditValue ?>" size="30" maxlength="3"<?= $Page->sexo->editAttributes() ?> aria-describedby="x_sexo_help">
<?= $Page->sexo->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->sexo->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_pe_pessoa_sexo">
<span<?= $Page->sexo->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->sexo->getDisplayValue($Page->sexo->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_pe_pessoa" data-field="x_sexo" data-hidden="1" name="x_sexo" id="x_sexo" value="<?= HtmlEncode($Page->sexo->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_idAreaCon" for="x_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAreaCon->caption() ?><?= $Page->idAreaCon->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAreaCon->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_pe_pessoa_idAreaCon">
    <select
        id="x_idAreaCon"
        name="x_idAreaCon"
        class="form-select ew-select<?= $Page->idAreaCon->isInvalidClass() ?>"
        data-select2-id="fp_pe_pessoaedit_x_idAreaCon"
        data-table="p_pe_pessoa"
        data-field="x_idAreaCon"
        data-value-separator="<?= $Page->idAreaCon->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idAreaCon->getPlaceHolder()) ?>"
        <?= $Page->idAreaCon->editAttributes() ?>>
        <?= $Page->idAreaCon->selectOptionListHtml("x_idAreaCon") ?>
    </select>
    <?= $Page->idAreaCon->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->idAreaCon->getErrorMessage() ?></div>
<?= $Page->idAreaCon->Lookup->getParamTag($Page, "p_x_idAreaCon") ?>
<script>
loadjs.ready("fp_pe_pessoaedit", function() {
    var options = { name: "x_idAreaCon", selectId: "fp_pe_pessoaedit_x_idAreaCon" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_pessoaedit.lists.idAreaCon.lookupOptions.length) {
        options.data = { id: "x_idAreaCon", form: "fp_pe_pessoaedit" };
    } else {
        options.ajax = { id: "x_idAreaCon", form: "fp_pe_pessoaedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_pessoa.fields.idAreaCon.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } else { ?>
<span id="el_p_pe_pessoa_idAreaCon">
<span<?= $Page->idAreaCon->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->idAreaCon->getDisplayValue($Page->idAreaCon->ViewValue) ?></span></span>
<input type="hidden" data-table="p_pe_pessoa" data-field="x_idAreaCon" data-hidden="1" name="x_idAreaCon" id="x_idAreaCon" value="<?= HtmlEncode($Page->idAreaCon->FormValue) ?>">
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
    ew.addEventHandlers("p_pe_pessoa");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
