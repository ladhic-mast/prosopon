<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoaadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_pe_pessoaadd = new ew.Form("fp_pe_pessoaadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_pe_pessoaadd;

    // Add fields
    var fields = currentTable.fields;
    fp_pe_pessoaadd.addFields([
        ["nmPessoa", [fields.nmPessoa.visible && fields.nmPessoa.required ? ew.Validators.required(fields.nmPessoa.caption) : null], fields.nmPessoa.isInvalid],
        ["nmReduzido", [fields.nmReduzido.visible && fields.nmReduzido.required ? ew.Validators.required(fields.nmReduzido.caption) : null], fields.nmReduzido.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null, ew.Validators.integer], fields.flagNomeCorreto.isInvalid],
        ["idLattes10", [fields.idLattes10.visible && fields.idLattes10.required ? ew.Validators.required(fields.idLattes10.caption) : null], fields.idLattes10.isInvalid],
        ["idLattes16", [fields.idLattes16.visible && fields.idLattes16.required ? ew.Validators.required(fields.idLattes16.caption) : null], fields.idLattes16.isInvalid],
        ["idAreaCon", [fields.idAreaCon.visible && fields.idAreaCon.required ? ew.Validators.required(fields.idAreaCon.caption) : null], fields.idAreaCon.isInvalid]
    ]);

    // Form_CustomValidate
    fp_pe_pessoaadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_pessoaadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_pe_pessoaadd.lists.idAreaCon = <?= $Page->idAreaCon->toClientList($Page) ?>;
    loadjs.done("fp_pe_pessoaadd");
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
<form name="fp_pe_pessoaadd" id="fp_pe_pessoaadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <div id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_nmPessoa" for="x_nmPessoa" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmPessoa->caption() ?><?= $Page->nmPessoa->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmPessoa->cellAttributes() ?>>
<span id="el_p_pe_pessoa_nmPessoa">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x_nmPessoa" id="x_nmPessoa" data-table="p_pe_pessoa" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?> aria-describedby="x_nmPessoa_help">
<?= $Page->nmPessoa->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmReduzido->Visible) { // nmReduzido ?>
    <div id="r_nmReduzido"<?= $Page->nmReduzido->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_nmReduzido" for="x_nmReduzido" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmReduzido->caption() ?><?= $Page->nmReduzido->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmReduzido->cellAttributes() ?>>
<span id="el_p_pe_pessoa_nmReduzido">
<input type="<?= $Page->nmReduzido->getInputTextType() ?>" name="x_nmReduzido" id="x_nmReduzido" data-table="p_pe_pessoa" data-field="x_nmReduzido" value="<?= $Page->nmReduzido->EditValue ?>" size="30" maxlength="150"<?= $Page->nmReduzido->editAttributes() ?> aria-describedby="x_nmReduzido_help">
<?= $Page->nmReduzido->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmReduzido->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
    <div id="r_flagNomeCorreto"<?= $Page->flagNomeCorreto->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_flagNomeCorreto" for="x_flagNomeCorreto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->flagNomeCorreto->caption() ?><?= $Page->flagNomeCorreto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<span id="el_p_pe_pessoa_flagNomeCorreto">
<input type="<?= $Page->flagNomeCorreto->getInputTextType() ?>" name="x_flagNomeCorreto" id="x_flagNomeCorreto" data-table="p_pe_pessoa" data-field="x_flagNomeCorreto" value="<?= $Page->flagNomeCorreto->EditValue ?>" size="30"<?= $Page->flagNomeCorreto->editAttributes() ?> aria-describedby="x_flagNomeCorreto_help">
<?= $Page->flagNomeCorreto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idLattes10->Visible) { // idLattes10 ?>
    <div id="r_idLattes10"<?= $Page->idLattes10->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_idLattes10" for="x_idLattes10" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idLattes10->caption() ?><?= $Page->idLattes10->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idLattes10->cellAttributes() ?>>
<span id="el_p_pe_pessoa_idLattes10">
<input type="<?= $Page->idLattes10->getInputTextType() ?>" name="x_idLattes10" id="x_idLattes10" data-table="p_pe_pessoa" data-field="x_idLattes10" value="<?= $Page->idLattes10->EditValue ?>" size="30" maxlength="10"<?= $Page->idLattes10->editAttributes() ?> aria-describedby="x_idLattes10_help">
<?= $Page->idLattes10->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idLattes10->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idLattes16->Visible) { // idLattes16 ?>
    <div id="r_idLattes16"<?= $Page->idLattes16->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_idLattes16" for="x_idLattes16" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idLattes16->caption() ?><?= $Page->idLattes16->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idLattes16->cellAttributes() ?>>
<span id="el_p_pe_pessoa_idLattes16">
<input type="<?= $Page->idLattes16->getInputTextType() ?>" name="x_idLattes16" id="x_idLattes16" data-table="p_pe_pessoa" data-field="x_idLattes16" value="<?= $Page->idLattes16->EditValue ?>" size="30" maxlength="16"<?= $Page->idLattes16->editAttributes() ?> aria-describedby="x_idLattes16_help">
<?= $Page->idLattes16->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idLattes16->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label id="elh_p_pe_pessoa_idAreaCon" for="x_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idAreaCon->caption() ?><?= $Page->idAreaCon->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_pessoa_idAreaCon">
    <select
        id="x_idAreaCon"
        name="x_idAreaCon"
        class="form-select ew-select<?= $Page->idAreaCon->isInvalidClass() ?>"
        data-select2-id="fp_pe_pessoaadd_x_idAreaCon"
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
loadjs.ready("fp_pe_pessoaadd", function() {
    var options = { name: "x_idAreaCon", selectId: "fp_pe_pessoaadd_x_idAreaCon" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_pessoaadd.lists.idAreaCon.lookupOptions.length) {
        options.data = { id: "x_idAreaCon", form: "fp_pe_pessoaadd" };
    } else {
        options.ajax = { id: "x_idAreaCon", form: "fp_pe_pessoaadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_pessoa.fields.idAreaCon.selectOptions);
    ew.createSelect(options);
});
</script>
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
    ew.addEventHandlers("p_pe_pessoa");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
