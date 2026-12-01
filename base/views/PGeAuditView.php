<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeAuditView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_audit: currentTable } });
var currentForm, currentPageID;
var fp_ge_auditview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_auditview = new ew.Form("fp_ge_auditview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_ge_auditview;
    loadjs.done("fp_ge_auditview");
});
</script>
<script>
loadjs.ready("head", function () {
    // Write your table-specific client script here, no need to add script tags.
});
</script>
<?php } ?>
<?php if (!$Page->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $Page->ExportOptions->render("body") ?>
<?php $Page->OtherOptions->render("body") ?>
</div>
<?php } ?>
<?php $Page->showPageHeader(); ?>
<?php
$Page->showMessage();
?>
<form name="fp_ge_auditview" id="fp_ge_auditview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_audit">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idAudit->Visible) { // idAudit ?>
    <tr id="r_idAudit"<?= $Page->idAudit->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_idAudit"><?= $Page->idAudit->caption() ?></span></td>
        <td data-name="idAudit"<?= $Page->idAudit->cellAttributes() ?>>
<span id="el_p_ge_audit_idAudit">
<span<?= $Page->idAudit->viewAttributes() ?>>
<?= $Page->idAudit->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->dtTransacao->Visible) { // dtTransacao ?>
    <tr id="r_dtTransacao"<?= $Page->dtTransacao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_dtTransacao"><?= $Page->dtTransacao->caption() ?></span></td>
        <td data-name="dtTransacao"<?= $Page->dtTransacao->cellAttributes() ?>>
<span id="el_p_ge_audit_dtTransacao">
<span<?= $Page->dtTransacao->viewAttributes() ?>>
<?= $Page->dtTransacao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->script->Visible) { // script ?>
    <tr id="r_script"<?= $Page->script->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_script"><?= $Page->script->caption() ?></span></td>
        <td data-name="script"<?= $Page->script->cellAttributes() ?>>
<span id="el_p_ge_audit_script">
<span<?= $Page->script->viewAttributes() ?>>
<?= $Page->script->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->usuario->Visible) { // usuario ?>
    <tr id="r_usuario"<?= $Page->usuario->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_usuario"><?= $Page->usuario->caption() ?></span></td>
        <td data-name="usuario"<?= $Page->usuario->cellAttributes() ?>>
<span id="el_p_ge_audit_usuario">
<span<?= $Page->usuario->viewAttributes() ?>>
<?= $Page->usuario->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->acao->Visible) { // acao ?>
    <tr id="r_acao"<?= $Page->acao->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_acao"><?= $Page->acao->caption() ?></span></td>
        <td data-name="acao"<?= $Page->acao->cellAttributes() ?>>
<span id="el_p_ge_audit_acao">
<span<?= $Page->acao->viewAttributes() ?>>
<?= $Page->acao->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->tabela->Visible) { // tabela ?>
    <tr id="r_tabela"<?= $Page->tabela->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_tabela"><?= $Page->tabela->caption() ?></span></td>
        <td data-name="tabela"<?= $Page->tabela->cellAttributes() ?>>
<span id="el_p_ge_audit_tabela">
<span<?= $Page->tabela->viewAttributes() ?>>
<?= $Page->tabela->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->campo->Visible) { // campo ?>
    <tr id="r_campo"<?= $Page->campo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_campo"><?= $Page->campo->caption() ?></span></td>
        <td data-name="campo"<?= $Page->campo->cellAttributes() ?>>
<span id="el_p_ge_audit_campo">
<span<?= $Page->campo->viewAttributes() ?>>
<?= $Page->campo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->chave->Visible) { // chave ?>
    <tr id="r_chave"<?= $Page->chave->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_chave"><?= $Page->chave->caption() ?></span></td>
        <td data-name="chave"<?= $Page->chave->cellAttributes() ?>>
<span id="el_p_ge_audit_chave">
<span<?= $Page->chave->viewAttributes() ?>>
<?= $Page->chave->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->valorAnterior->Visible) { // valorAnterior ?>
    <tr id="r_valorAnterior"<?= $Page->valorAnterior->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_valorAnterior"><?= $Page->valorAnterior->caption() ?></span></td>
        <td data-name="valorAnterior"<?= $Page->valorAnterior->cellAttributes() ?>>
<span id="el_p_ge_audit_valorAnterior">
<span<?= $Page->valorAnterior->viewAttributes() ?>>
<?= $Page->valorAnterior->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->valorNovo->Visible) { // valorNovo ?>
    <tr id="r_valorNovo"<?= $Page->valorNovo->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_audit_valorNovo"><?= $Page->valorNovo->caption() ?></span></td>
        <td data-name="valorNovo"<?= $Page->valorNovo->cellAttributes() ?>>
<span id="el_p_ge_audit_valorNovo">
<span<?= $Page->valorNovo->viewAttributes() ?>>
<?= $Page->valorNovo->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
</table>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<?php if (!$Page->isExport()) { ?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
<?php } ?>
