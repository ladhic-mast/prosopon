<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PInInstituicaoTreeEdit = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_in_instituicao_tree: currentTable } });
var currentForm, currentPageID;
var fp_in_instituicao_treeedit;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_in_instituicao_treeedit = new ew.Form("fp_in_instituicao_treeedit", "edit");
    currentPageID = ew.PAGE_ID = "edit";
    currentForm = fp_in_instituicao_treeedit;

    // Add fields
    var fields = currentTable.fields;
    fp_in_instituicao_treeedit.addFields([
        ["idInstit", [fields.idInstit.visible && fields.idInstit.required ? ew.Validators.required(fields.idInstit.caption) : null], fields.idInstit.isInvalid],
        ["nivel", [fields.nivel.visible && fields.nivel.required ? ew.Validators.required(fields.nivel.caption) : null], fields.nivel.isInvalid],
        ["nmInstit", [fields.nmInstit.visible && fields.nmInstit.required ? ew.Validators.required(fields.nmInstit.caption) : null], fields.nmInstit.isInvalid],
        ["idPai", [fields.idPai.visible && fields.idPai.required ? ew.Validators.required(fields.idPai.caption) : null, ew.Validators.integer], fields.idPai.isInvalid],
        ["flagNomeCorreto", [fields.flagNomeCorreto.visible && fields.flagNomeCorreto.required ? ew.Validators.required(fields.flagNomeCorreto.caption) : null], fields.flagNomeCorreto.isInvalid]
    ]);

    // Form_CustomValidate
    fp_in_instituicao_treeedit.customValidate = function(fobj) { // DO NOT CHANGE THIS LINE!
        // Your custom validation code here, return false if invalid.
        return true;
    }

    // Use JavaScript validation or not
    fp_in_instituicao_treeedit.validateRequired = ew.CLIENT_VALIDATE;

    // Dynamic selection lists
    fp_in_instituicao_treeedit.lists.nivel = <?= $Page->nivel->toClientList($Page) ?>;
    fp_in_instituicao_treeedit.lists.idPai = <?= $Page->idPai->toClientList($Page) ?>;
    loadjs.done("fp_in_instituicao_treeedit");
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
<form name="fp_in_instituicao_treeedit" id="fp_in_instituicao_treeedit" class="<?= $Page->FormClassName ?>" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_in_instituicao_tree">
<?php if ($Page->isConfirm()) { // Confirm page ?>
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="confirm" id="confirm" value="confirm">
<?php } else { ?>
<input type="hidden" name="action" id="action" value="confirm">
<?php } ?>
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<input type="hidden" name="<?= $Page->OldKeyName ?>" value="<?= $Page->OldKey ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($Page->idInstit->Visible) { // idInstit ?>
    <div id="r_idInstit"<?= $Page->idInstit->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_idInstit" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idInstit->caption() ?><?= $Page->idInstit->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idInstit->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idInstit->getDisplayValue($Page->idInstit->EditValue))) ?>"></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_idInstit" data-hidden="1" name="x_idInstit" id="x_idInstit" value="<?= HtmlEncode($Page->idInstit->CurrentValue) ?>">
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_idInstit">
<span<?= $Page->idInstit->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->idInstit->getDisplayValue($Page->idInstit->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_idInstit" data-hidden="1" name="x_idInstit" id="x_idInstit" value="<?= HtmlEncode($Page->idInstit->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nivel->Visible) { // nivel ?>
    <div id="r_nivel"<?= $Page->nivel->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_nivel" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nivel->caption() ?><?= $Page->nivel->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nivel->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_nivel">
<template id="tp_x_nivel">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_in_instituicao_tree" data-field="x_nivel" name="x_nivel" id="x_nivel"<?= $Page->nivel->editAttributes() ?>>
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
    data-table="p_in_instituicao_tree"
    data-field="x_nivel"
    data-value-separator="<?= $Page->nivel->displayValueSeparatorAttribute() ?>"
    <?= $Page->nivel->editAttributes() ?>></selection-list>
<?= $Page->nivel->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nivel->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_nivel">
<span<?= $Page->nivel->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->nivel->getDisplayValue($Page->nivel->ViewValue) ?></span></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_nivel" data-hidden="1" name="x_nivel" id="x_nivel" value="<?= HtmlEncode($Page->nivel->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmInstit->Visible) { // nmInstit ?>
    <div id="r_nmInstit"<?= $Page->nmInstit->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_nmInstit" for="x_nmInstit" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmInstit->caption() ?><?= $Page->nmInstit->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmInstit->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_nmInstit">
<input type="<?= $Page->nmInstit->getInputTextType() ?>" name="x_nmInstit" id="x_nmInstit" data-table="p_in_instituicao_tree" data-field="x_nmInstit" value="<?= $Page->nmInstit->EditValue ?>" size="30" maxlength="200"<?= $Page->nmInstit->editAttributes() ?> aria-describedby="x_nmInstit_help">
<?= $Page->nmInstit->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmInstit->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_nmInstit">
<span<?= $Page->nmInstit->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->nmInstit->getDisplayValue($Page->nmInstit->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_nmInstit" data-hidden="1" name="x_nmInstit" id="x_nmInstit" value="<?= HtmlEncode($Page->nmInstit->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->nmRelacionado->Visible) { // nmRelacionado ?>
    <div id="r_nmRelacionado"<?= $Page->nmRelacionado->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_nmRelacionado" for="x_nmRelacionado" class="<?= $Page->LeftColumnClass ?>"><?= $Page->nmRelacionado->caption() ?><?= $Page->nmRelacionado->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->nmRelacionado->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_nmRelacionado">
<input type="<?= $Page->nmRelacionado->getInputTextType() ?>" name="x_nmRelacionado" id="x_nmRelacionado" data-table="p_in_instituicao_tree" data-field="x_nmRelacionado" value="<?= $Page->nmRelacionado->EditValue ?>" size="30" maxlength="200" list="listaInstituicoesRelacionadas" autocomplete="off"<?= $Page->nmRelacionado->editAttributes() ?> aria-describedby="x_nmRelacionado_help">
<datalist id="listaInstituicoesRelacionadas"></datalist>
<div class="form-text">Outro nome da mesma instituição (ex.: nome antigo ou novo). Na pesquisa do site, quem buscar por um dos nomes encontra os dois.</div>
<?= $Page->nmRelacionado->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->nmRelacionado->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_in_instituicao_treeedit", function() {
    var campo = document.getElementById("x_nmRelacionado"),
        lista = document.getElementById("listaInstituicoesRelacionadas"),
        timer = null;
    if (!campo || !lista) {
        return;
    }
    campo.addEventListener("input", function() {
        var texto = campo.value.trim();
        clearTimeout(timer);
        if (texto.length < 3) {
            lista.innerHTML = "";
            return;
        }
        timer = setTimeout(function() {
            fetch("<?= GetUrl("ppevpessoainfosearch") ?>?sugestaoinstit=" + encodeURIComponent(texto), { headers: { "Accept": "application/json" } })
                .then(function(resposta) { return resposta.json(); })
                .then(function(itens) {
                    lista.innerHTML = "";
                    itens.forEach(function(item) {
                        var opcao = document.createElement("option");
                        opcao.value = item.valor;
                        lista.appendChild(opcao);
                    });
                })
                .catch(function() {});
        }, 250);
    });
});
</script>
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_nmRelacionado">
<span<?= $Page->nmRelacionado->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->nmRelacionado->getDisplayValue($Page->nmRelacionado->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_nmRelacionado" data-hidden="1" name="x_nmRelacionado" id="x_nmRelacionado" value="<?= HtmlEncode($Page->nmRelacionado->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->idPai->Visible) { // idPai ?>
    <div id="r_idPai"<?= $Page->idPai->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_idPai" class="<?= $Page->LeftColumnClass ?>"><?= $Page->idPai->caption() ?><?= $Page->idPai->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->idPai->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_idPai">
<?php
$onchange = $Page->idPai->EditAttrs->prepend("onchange", "");
$onchange = ($onchange) ? ' onchange="' . JsEncode($onchange) . '"' : '';
$Page->idPai->EditAttrs["onchange"] = "";
if (IsRTL()) {
    $Page->idPai->EditAttrs["dir"] = "rtl";
}
?>
<span id="as_x_idPai" class="ew-auto-suggest">
    <input type="<?= $Page->idPai->getInputTextType() ?>" class="form-control" name="sv_x_idPai" id="sv_x_idPai" value="<?= RemoveHtml($Page->idPai->EditValue) ?>" size="30"<?= $Page->idPai->editAttributes() ?> aria-describedby="x_idPai_help">
</span>
<selection-list hidden class="form-control" data-table="p_in_instituicao_tree" data-field="x_idPai" data-input="sv_x_idPai" data-value-separator="<?= $Page->idPai->displayValueSeparatorAttribute() ?>" name="x_idPai" id="x_idPai" value="<?= HtmlEncode($Page->idPai->CurrentValue) ?>"<?= $onchange ?>></selection-list>
<?= $Page->idPai->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->idPai->getErrorMessage() ?></div>
<script>
loadjs.ready("fp_in_instituicao_treeedit", function() {
    fp_in_instituicao_treeedit.createAutoSuggest(Object.assign({"id":"x_idPai","forceSelect":false}, ew.vars.tables.p_in_instituicao_tree.fields.idPai.autoSuggestOptions));
});
</script>
<?= $Page->idPai->Lookup->getParamTag($Page, "p_x_idPai") ?>
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_idPai">
<span<?= $Page->idPai->viewAttributes() ?>>
<span class="form-control-plaintext"><?= $Page->idPai->getDisplayValue($Page->idPai->ViewValue) ?></span></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_idPai" data-hidden="1" name="x_idPai" id="x_idPai" value="<?= HtmlEncode($Page->idPai->FormValue) ?>">
</span>
<?php } ?>
</div></div>
    </div>
<?php } ?>
<?php if ($Page->flagNomeCorreto->Visible) { // flagNomeCorreto ?>
    <div id="r_flagNomeCorreto"<?= $Page->flagNomeCorreto->rowAttributes() ?>>
        <label id="elh_p_in_instituicao_tree_flagNomeCorreto" class="<?= $Page->LeftColumnClass ?>"><?= $Page->flagNomeCorreto->caption() ?><?= $Page->flagNomeCorreto->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
        <div class="<?= $Page->RightColumnClass ?>"><div<?= $Page->flagNomeCorreto->cellAttributes() ?>>
<?php if (!$Page->isConfirm()) { ?>
<span id="el_p_in_instituicao_tree_flagNomeCorreto">
<template id="tp_x_flagNomeCorreto">
    <div class="form-check">
        <input type="radio" class="form-check-input" data-table="p_in_instituicao_tree" data-field="x_flagNomeCorreto" name="x_flagNomeCorreto" id="x_flagNomeCorreto"<?= $Page->flagNomeCorreto->editAttributes() ?>>
        <label class="form-check-label"></label>
    </div>
</template>
<div id="dsl_x_flagNomeCorreto" class="ew-item-list"></div>
<selection-list hidden
    id="x_flagNomeCorreto"
    name="x_flagNomeCorreto"
    value="<?= HtmlEncode($Page->flagNomeCorreto->CurrentValue) ?>"
    data-type="select-one"
    data-template="tp_x_flagNomeCorreto"
    data-bs-target="dsl_x_flagNomeCorreto"
    data-repeatcolumn="5"
    class="form-control<?= $Page->flagNomeCorreto->isInvalidClass() ?>"
    data-table="p_in_instituicao_tree"
    data-field="x_flagNomeCorreto"
    data-value-separator="<?= $Page->flagNomeCorreto->displayValueSeparatorAttribute() ?>"
    <?= $Page->flagNomeCorreto->editAttributes() ?>></selection-list>
<?= $Page->flagNomeCorreto->getCustomMessage() ?>
<div class="invalid-feedback"><?= $Page->flagNomeCorreto->getErrorMessage() ?></div>
</span>
<?php } else { ?>
<span id="el_p_in_instituicao_tree_flagNomeCorreto">
<span<?= $Page->flagNomeCorreto->viewAttributes() ?>>
<input type="text" readonly class="form-control-plaintext" value="<?= HtmlEncode(RemoveHtml($Page->flagNomeCorreto->getDisplayValue($Page->flagNomeCorreto->ViewValue))) ?>"></span>
<input type="hidden" data-table="p_in_instituicao_tree" data-field="x_flagNomeCorreto" data-hidden="1" name="x_flagNomeCorreto" id="x_flagNomeCorreto" value="<?= HtmlEncode($Page->flagNomeCorreto->FormValue) ?>">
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
    ew.addEventHandlers("p_in_instituicao_tree");
});
</script>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
