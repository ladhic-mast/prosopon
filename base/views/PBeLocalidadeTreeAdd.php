<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PBeLocalidadeTreeAdd = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_be_localidade_tree: currentTable } });
var currentForm, currentPageID;
var fp_be_localidade_treeadd;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_be_localidade_treeadd = new ew.Form("fp_be_localidade_treeadd", "add");
    currentPageID = ew.PAGE_ID = "add";
    currentForm = fp_be_localidade_treeadd;

    // Add fields
    var fields = currentTable.fields;
    fp_be_localidade_treeadd.addFields([
        ["nmLocal", [fields.nmLocal.visible && fields.nmLocal.required ? ew.Validators.required(fields.nmLocal.caption) : null], fields.nmLocal.isInvalid],
        ["idPai", [fields.idPai.visible && fields.idPai.required ? ew.Validators.required(fields.idPai.caption) : null], fields.idPai.isInvalid],
        ["onde", [fields.onde.visible && fields.onde.required ? ew.Validators.required(fields.onde.caption) : null], fields.onde.isInvalid],
        ["nivel", [fields.nivel.visible && fields.nivel.required ? ew.Validators.required(fields.nivel.caption) : null], fields.nivel.isInvalid],
        ["idRegiaoContinente", [fields.idRegiaoContinente.visible && fields.idRegiaoContinente.required ? ew.Validators.required(fields.idRegiaoContinente.caption) : null], fields.idRegiaoContinente.isInvalid],
        ["latitude", [fields.latitude.visible && fields.latitude.required ? ew.Validators.required(fields.latitude.caption) : null, ew.Validators.float], fields.latitude.isInvalid],
        ["longitude", [fields.longitude.visible && fields.longitude.required ? ew.Validators.required(fields.longitude.caption) : null, ew.Validators.float], fields.longitude.isInvalid]
    ]);

    // Form_CustomValidate
    fp_be_localidade_treeadd.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_be_localidade_treeadd.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_be_localidade_treeadd.lists.idPai = <?= $Page->idPai->toClientList($Page) ?>;
    fp_be_localidade_treeadd.lists.onde = <?= $Page->onde->toClientList($Page) ?>;
    fp_be_localidade_treeadd.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_be_localidade_treeadd.lists.idRegiaoContinente = <?= $Page->idRegiaoContinente->toClientList($Page) ?>;
    loadjs.done("fp_be_localidade_treeadd");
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
<form name="fp_be_localidade_treeadd" id="fp_be_localidade_treeadd" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_be_localidade_tree">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($Page->nmLocal->Visible) { // nmLocal ?>
    <div id="r_nmLocal"<?= $Page->nmLocal->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_nmLocal" for="x_nmLocal" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmLocal->caption() ?><?= $Page->nmLocal->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmLocal->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_nmLocal">
<input type="<?= $Page->nmLocal->getInputTextType() ?>" name="x_nmLocal" id="x_nmLocal" data-table="p_be_localidade_tree" data-field="x_nmLocal" value="<?= $Page->nmLocal->EditValue ?>" size="30" maxlength="50"<?= $Page->nmLocal->editAttributes() ?> aria-describedby="x_nmLocal_help">
<?= $Page->nmLocal->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmLocal->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
    <div id="r_idPai"<?= $Page->idPai->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_idPai" for="x_idPai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPai->caption() ?><?= $Page->idPai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPai->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_idPai">
    <select
        id="x_idPai"
        name="x_idPai"
        class="form-select ew-select<?= $Page->idPai->isInvalidClass() ?>"
        data-select2-id="fp_be_localidade_treeadd_x_idPai"
        data-table="p_be_localidade_tree"
        data-field="x_idPai"
        data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idPai->getPlaceHolder()) ?>"
        <?= $Page->idPai->editAttributes() ?>>
        <?= $Page->idPai->selectOptionListHtml("x_idPai") ?>
    </select>
    <?= $Page->idPai->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x_idPai") ?>
<script>
loadjs.ready("fp_be_localidade_treeadd", function() {
    var options = { name: "x_idPai", selectId: "fp_be_localidade_treeadd_x_idPai" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_localidade_treeadd.lists.idPai.lookupOptions.length) {
        options.data = { id: "x_idPai", form: "fp_be_localidade_treeadd" };
    } else {
        options.ajax = { id: "x_idPai", form: "fp_be_localidade_treeadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_localidade_tree.fields.idPai.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->onde->Visible) { // onde ?>
    <div id="r_onde"<?= $Page->onde->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_onde" class="<?= $Page->LeftColumnClass ?>"><?= $Page->onde->caption() ?><?= $Page->onde->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->onde->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_onde">
<template id="tp_x_onde">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_be_localidade_tree" data-field="x_onde" name="x_onde" id="x_onde"<?= $Page->onde->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_onde" class="ew-item-list"></div>
<selection-list hidden
    id="x_onde"
    name="x_onde"
    value="<?= HtmlEncode($Page->onde->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_onde"
    data-bs-target="dsl_x_onde"
    data-repeatcolumn="5"
    class="form-control<?= $Page->onde->isInvalidClass() ?>"
    data-table="p_be_localidade_tree"
    data-field="x_onde"
    data-value-separator="<?= $Page->onde->displayValueSeparatorAttribute() ?>"
    <?= $Page->onde->editAttributes() ?>></selection-list>
<?= $Page->onde->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->onde->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
    <div id="r_nivel"<?= $Page->nivel->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_nivel" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nivel->caption() ?><?= $Page->nivel->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nivel->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_nivel">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_be_localidade_tree" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_nivel" class="ew-item-list"></div>
<selection-list hidden
    id="x_nivel"
    name="x_nivel"
    value="<?= HtmlEncode($Page->nivel->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_nivel"
    data-bs-target="dsl_x_nivel"
    data-repeatcolumn="5"
    class="form-control<?= $Page->nivel->isInvalidClass() ?>"
    data-table="p_be_localidade_tree"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<?= $Page->nivel->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idRegiaoContinente->Visible) { // idRegiaoContinente ?>
    <div id="r_idRegiaoContinente"<?= $Page->idRegiaoContinente->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_idRegiaoContinente" for="x_idRegiaoContinente" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idRegiaoContinente->caption() ?><?= $Page->idRegiaoContinente->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idRegiaoContinente->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_idRegiaoContinente">
    <select
        id="x_idRegiaoContinente"
        name="x_idRegiaoContinente"
        class="form-select ew-select<?= $Page->idRegiaoContinente->isInvalidClass() ?>"
        data-select2-id="fp_be_localidade_treeadd_x_idRegiaoContinente"
        data-table="p_be_localidade_tree"
        data-field="x_idRegiaoContinente"
        data-value-separator="<?= $Page->idRegiaoContinente->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->idRegiaoContinente->getPlaceHolder()) ?>"
        <?= $Page->idRegiaoContinente->editAttributes() ?>>
        <?= $Page->idRegiaoContinente->selectOptionListHtml("x_idRegiaoContinente") ?>
    </select>
    <?= $Page->idRegiaoContinente->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->idRegiaoContinente->getErrorMessage() ?></div>
<?= $Page->idRegiaoContinente->Lookup->getParamTag($Page, "p_x_idRegiaoContinente") ?>
<script>
loadjs.ready("fp_be_localidade_treeadd", function() {
    var options = { name: "x_idRegiaoContinente", selectId: "fp_be_localidade_treeadd_x_idRegiaoContinente" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_be_localidade_treeadd.lists.idRegiaoContinente.lookupOptions.length) {
        options.data = { id: "x_idRegiaoContinente", form: "fp_be_localidade_treeadd" };
    } else {
        options.ajax = { id: "x_idRegiaoContinente", form: "fp_be_localidade_treeadd", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_be_localidade_tree.fields.idRegiaoContinente.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->latitude->Visible) { // latitude ?>
    <div id="r_latitude"<?= $Page->latitude->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_latitude" for="x_latitude" class="<?= $Page->LeftColumnClass ?>"><?= $Page->latitude->caption() ?><?= $Page->latitude->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->latitude->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_latitude">
<input type="<?= $Page->latitude->getInputTextType() ?>" name="x_latitude" id="x_latitude" data-table="p_be_localidade_tree" data-field="x_latitude" value="<?= $Page->latitude->EditValue ?>" size="30"<?= $Page->latitude->editAttributes() ?> aria-describedby="x_latitude_help">
<?= $Page->latitude->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->latitude->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->longitude->Visible) { // longitude ?>
    <div id="r_longitude"<?= $Page->longitude->rowAttributes() ?>>
        <label id="elh_p_be_localidade_tree_longitude" for="x_longitude" class="<?= $Page->LeftColumnClass ?>"><?= $Page->longitude->caption() ?><?= $Page->longitude->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->longitude->cellAttributes() ?>>
<span id="el_p_be_localidade_tree_longitude">
<input type="<?= $Page->longitude->getInputTextType() ?>" name="x_longitude" id="x_longitude" data-table="p_be_localidade_tree" data-field="x_longitude" value="<?= $Page->longitude->EditValue ?>" size="30"<?= $Page->longitude->editAttributes() ?> aria-describedby="x_longitude_help">
<?= $Page->longitude->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->longitude->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_be_localidade_tree");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
