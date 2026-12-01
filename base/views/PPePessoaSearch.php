<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PPePessoaSearch = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_pe_pessoa: currentTable } });
var currentForm, currentPageID;
var fp_pe_pessoasearch, currentSearchForm, currentAdvancedSearchForm;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object for search
    fp_pe_pessoasearch = new ew.Form("fp_pe_pessoasearch", "search");
    <?php if ($Page->IsModal) { ?>
    currentAdvancedSearchForm = fp_pe_pessoasearch;
    <?php } else { ?>
    currentForm = fp_pe_pessoasearch;
    <?php } ?>
    currentPageID = ew.PAGE_ID = "search";

    // Add fields
    var fields = currentTable.fields;
    fp_pe_pessoasearch.addFields([
        ["idPessoa", [ew.Validators.integer], fields.idPessoa.isInvalid],
        ["nmPessoa", [], fields.nmPessoa.isInvalid],
        ["sexo", [], fields.sexo.isInvalid],
        ["idAreaCon", [], fields.idAreaCon.isInvalid]
    ]);

    // Validate form
    fp_pe_pessoasearch.validate = function () {
        if (!this.validateRequired)
            return true; // Ignore validation
        var fobj = this.getForm();

        // Validate fields
        if (!this.validateFields())
            return false;

        // Call Form_CustomValidate event
        if (!this.customValidate(fobj)) {
            this.focus();
            return false;
        }
        return true;
    }

    // Form_CustomValidate
    fp_pe_pessoasearch.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_pe_pessoasearch.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_pe_pessoasearch.lists.idAreaCon = <?= $Page->idAreaCon->toClientList($Page) ?>;
    loadjs.done("fp_pe_pessoasearch");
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
<form name="fp_pe_pessoasearch" id="fp_pe_pessoasearch" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_pe_pessoa">
<input type="hidden" name="action" id="action" value="search">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<div class="ew-search-div"><!-- page* -->
<?php if ($Page->idPessoa->Visible) { // idPessoa ?>
    <div id="r_idPessoa"<?= $Page->idPessoa->rowAttributes() ?>>
        <label for="x_idPessoa" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_pe_pessoa_idPessoa"><?= $Page->idPessoa->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idPessoa" id="z_idPessoa" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->idPessoa->cellAttributes() ?>>
            <span id="el_p_pe_pessoa_idPessoa" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->idPessoa->getInputTextType() ?>" name="x_idPessoa" id="x_idPessoa" data-table="p_pe_pessoa" data-field="x_idPessoa" value="<?= $Page->idPessoa->EditValue ?>"<?= $Page->idPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->idPessoa->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->nmPessoa->Visible) { // nmPessoa ?>
    <div id="r_nmPessoa"<?= $Page->nmPessoa->rowAttributes() ?>>
        <label for="x_nmPessoa" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_pe_pessoa_nmPessoa"><?= $Page->nmPessoa->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_nmPessoa" id="z_nmPessoa" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->nmPessoa->cellAttributes() ?>>
            <span id="el_p_pe_pessoa_nmPessoa" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->nmPessoa->getInputTextType() ?>" name="x_nmPessoa" id="x_nmPessoa" data-table="p_pe_pessoa" data-field="x_nmPessoa" value="<?= $Page->nmPessoa->EditValue ?>" size="30" maxlength="150"<?= $Page->nmPessoa->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->nmPessoa->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->sexo->Visible) { // sexo ?>
    <div id="r_sexo"<?= $Page->sexo->rowAttributes() ?>>
        <label for="x_sexo" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_pe_pessoa_sexo"><?= $Page->sexo->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("LIKE") ?>
<input type="hidden" name="z_sexo" id="z_sexo" value="LIKE">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->sexo->cellAttributes() ?>>
            <span id="el_p_pe_pessoa_sexo" class="ew-search-field ew-search-field-single">
<input type="<?= $Page->sexo->getInputTextType() ?>" name="x_sexo" id="x_sexo" data-table="p_pe_pessoa" data-field="x_sexo" value="<?= $Page->sexo->EditValue ?>" size="30" maxlength="3"<?= $Page->sexo->editAttributes() ?>>
<div class="invalid-feedback"><?= $Page->sexo->getErrorMessage(false) ?></div>
</span>
            </div>
        </div>
    </div>
<?php } ?>
<?php if ($Page->idAreaCon->Visible) { // idAreaCon ?>
    <div id="r_idAreaCon"<?= $Page->idAreaCon->rowAttributes() ?>>
        <label for="x_idAreaCon" class="<?= $Page->LeftColumnClass ?>"><span id="elh_p_pe_pessoa_idAreaCon"><?= $Page->idAreaCon->caption() ?></span>
        <span class="ew-search-operator">
<?= $Language->phrase("=") ?>
<input type="hidden" name="z_idAreaCon" id="z_idAreaCon" value="=">
</span>
        </label>
        <div class="<?= $Page->RightColumnClass ?>">
            <div<?= $Page->idAreaCon->cellAttributes() ?>>
            <span id="el_p_pe_pessoa_idAreaCon" class="ew-search-field ew-search-field-single">
    <select
        id="x_idAreaCon"
        name="x_idAreaCon"
        class="form-select ew-select<?= $Page->idAreaCon->isInvalidClass() ?>"
        data-select2-id="fp_pe_pessoasearch_x_idAreaCon"
        data-table="p_pe_pessoa"
        data-field="x_idAreaCon"
        data-value-separator="<?= $Page->idAreaCon->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idAreaCon->getPlaceHolder()) ?>"
        <?= $Page->idAreaCon->editAttributes() ?>>
        <?= $Page->idAreaCon->selectOptionListHtml("x_idAreaCon") ?>
    </select>
    <div class="invalid-feedback"><?= $Page->idAreaCon->getErrorMessage(false) ?></div>
<?= $Page->idAreaCon->Lookup->getParamTag($Page, "p_x_idAreaCon") ?>
<script>
loadjs.ready("fp_pe_pessoasearch", function() {
    var options = { name: "x_idAreaCon", selectId: "fp_pe_pessoasearch_x_idAreaCon" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_pe_pessoasearch.lists.idAreaCon.lookupOptions.length) {
        options.data = { id: "x_idAreaCon", form: "fp_pe_pessoasearch" };
    } else {
        options.ajax = { id: "x_idAreaCon", form: "fp_pe_pessoasearch", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_pe_pessoa.fields.idAreaCon.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
            </div>
        </div>
    </div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$Page->IsModal) { ?>
<div class="row"><!-- buttons .row -->
    <div class="<?= $Page->OffsetColumnClass ?>"><!-- buttons offset -->
        <button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("Search") ?></button>
        <button class="btn btn-default ew-btn" name="btn-reset" id="btn-reset" type="button" data-ew-action="reload"><?= $Language->phrase("Reset") ?></button>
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
