<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeUsuarioEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_usuario: currentTable } });
var currentForm, currentPageID;
var fp_ge_usuarioedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_usuarioedit = new ew.Form("fp_ge_usuarioedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_ge_usuarioedit;

    // Add fields
    var fields = currentTable.fields;
    fp_ge_usuarioedit.addFields([
        ["idUsuario", [fields.idUsuario.visible && fields.idUsuario.required ? ew.Validators.required(fields.idUsuario.caption) : null], fields.idUsuario.isInvalid],
        ["nmUsuario", [fields.nmUsuario.visible && fields.nmUsuario.required ? ew.Validators.required(fields.nmUsuario.caption) : null], fields.nmUsuario.isInvalid],
        ["senha", [fields.senha.visible && fields.senha.required ? ew.Validators.required(fields.senha.caption) : null], fields.senha.isInvalid],
        ["_userlevel", [fields._userlevel.visible && fields._userlevel.required ? ew.Validators.required(fields._userlevel.caption) : null], fields._userlevel.isInvalid],
        ["_email", [fields._email.visible && fields._email.required ? ew.Validators.required(fields._email.caption) : null, ew.Validators.email], fields._email.isInvalid]
    ]);

    // Form_CustomValidate
    fp_ge_usuarioedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_ge_usuarioedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_ge_usuarioedit.lists._userlevel = <?= $Page->_userlevel->toClientList($Page) ?>;
    loadjs.done("fp_ge_usuarioedit");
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
<form name="fp_ge_usuarioedit" id="fp_ge_usuarioedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_usuario">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idUsuario->Visible) { // idUsuario ?>
    <div id="r_idUsuario"<?= $Page->idUsuario->rowAttributes() ?>>
        <label id="elh_p_ge_usuario_idUsuario" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idUsuario->caption() ?><?= $Page->idUsuario->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idUsuario->cellAttributes() ?>>
<span id="el_p_ge_usuario_idUsuario">
<span<?= $Page->idUsuario->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idUsuario->getDisplayValue($Page->idUsuario->EditValue))) ?>"></span>
<input type="hidden" data-table="p_ge_usuario" data-field="x_idUsuario" data-hidden="1" name="x_idUsuario" id="x_idUsuario" value="<?= HtmlEncode($Page->idUsuario->CurrentValue) ?>">
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmUsuario->Visible) { // nmUsuario ?>
    <div id="r_nmUsuario"<?= $Page->nmUsuario->rowAttributes() ?>>
        <label id="elh_p_ge_usuario_nmUsuario" for="x_nmUsuario" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmUsuario->caption() ?><?= $Page->nmUsuario->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmUsuario->cellAttributes() ?>>
<span id="el_p_ge_usuario_nmUsuario">
<input type="<?= $Page->nmUsuario->getInputTextType() ?>" name="x_nmUsuario" id="x_nmUsuario" data-table="p_ge_usuario" data-field="x_nmUsuario" value="<?= $Page->nmUsuario->EditValue ?>" size="30" maxlength="45"<?= $Page->nmUsuario->editAttributes() ?> aria-describedby="x_nmUsuario_help">
<?= $Page->nmUsuario->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmUsuario->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->senha->Visible) { // senha ?>
    <div id="r_senha"<?= $Page->senha->rowAttributes() ?>>
        <label id="elh_p_ge_usuario_senha" for="x_senha" class="<?= $Page->LeftColumnClass ?>"><?= $Page->senha->caption() ?><?= $Page->senha->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->senha->cellAttributes() ?>>
<span id="el_p_ge_usuario_senha">
<div class="input-group">
    <input type="password" name="x_senha" id="x_senha" autocomplete="new-password" data-field="x_senha" value="<?= $Page->senha->EditValue ?>" size="30" maxlength="45"<?= $Page->senha->editAttributes() ?> aria-describedby="x_senha_help">
    <button type="button" class="btn btn-default ew-toggle-password rounded-end" data-ew-action="password"><i class="fas fa-eye"></i></button>
</div>
<?= $Page->senha->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->senha->getErrorMessage() ?></div>
</span>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_userlevel->Visible) { // userlevel ?>
    <div id="r__userlevel"<?= $Page->_userlevel->rowAttributes() ?>>
        <label id="elh_p_ge_usuario__userlevel" for="x__userlevel" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_userlevel->caption() ?><?= $Page->_userlevel->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_userlevel->cellAttributes() ?>>
<?php if (!$Security->isAdmin() && $Security->isLoggedIn()) { // Non system admin ?>
<span id="el_p_ge_usuario__userlevel">
<span class="form-control-plaintext"><?= $Page->_userlevel->getDisplayValue($Page->_userlevel->EditValue) ?></span>
</span>
<?php } else { ?>
<span id="el_p_ge_usuario__userlevel">
    <select
        id="x__userlevel"
        name="x__userlevel"
        class="form-select ew-select<?= $Page->_userlevel->isInvalidClass() ?>"
        data-select2-id="fp_ge_usuarioedit_x__userlevel"
        data-table="p_ge_usuario"
        data-field="x__userlevel"
        data-value-separator="<?= $Page->_userlevel->displayValueSeparatorAttribute() ?>"
        data-placeholder="<?= HtmlEncode($Page->_userlevel->getPlaceHolder()) ?>"
        <?= $Page->_userlevel->editAttributes() ?>>
        <?= $Page->_userlevel->selectOptionListHtml("x__userlevel") ?>
    </select>
    <?= $Page->_userlevel->getCustomMessage() ?>
    <div class="invalid-feedback"><?= $Page->_userlevel->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_ge_usuarioedit", function() {
    var options = { name: "x__userlevel", selectId: "fp_ge_usuarioedit_x__userlevel" },
        el = document.querySelector("select[data-select2-id='" + options.selectId + "']");
    options.dropdownParent = el.closest("#ew-modal-dialog, #ew-add-opt-dialog");
    if (fp_ge_usuarioedit.lists._userlevel.lookupOptions.length) {
        options.data = { id: "x__userlevel", form: "fp_ge_usuarioedit" };
    } else {
        options.ajax = { id: "x__userlevel", form: "fp_ge_usuarioedit", limit: ew.LOOKUP_PAGE_SIZE };
    }
    options.minimumResultsForSearch = Infinity;
    options = Object.assign({}, ew.selectOptions, options, ew.vars.tables.p_ge_usuario.fields._userlevel.selectOptions);
    ew.createSelect(options);
});
</script>
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
    <div id="r__email"<?= $Page->_email->rowAttributes() ?>>
        <label id="elh_p_ge_usuario__email" for="x__email" class="<?= $Page->LeftColumnClass ?>"><?= $Page->_email->caption() ?><?= $Page->_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->_email->cellAttributes() ?>>
<span id="el_p_ge_usuario__email">
<input type="<?= $Page->_email->getInputTextType() ?>" name="x__email" id="x__email" data-table="p_ge_usuario" data-field="x__email" value="<?= $Page->_email->EditValue ?>" size="30" maxlength="30"<?= $Page->_email->editAttributes() ?> aria-describedby="x__email_help">
<?= $Page->_email->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->_email->getErrorMessage() ?></div>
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
    ew.addEventHandlers("p_ge_usuario");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
