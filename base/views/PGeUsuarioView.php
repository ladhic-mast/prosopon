<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeUsuarioView = &$Page;
?>
<?php if (!$Page->isExport()) { ?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_usuario: currentTable } });
var currentForm, currentPageID;
var fp_ge_usuarioview;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_usuarioview = new ew.Form("fp_ge_usuarioview", "view");
    currentPageID = ew.PAGE_ID = "view";
    currentForm = fp_ge_usuarioview;
    loadjs.done("fp_ge_usuarioview");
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
<form name="fp_ge_usuarioview" id="fp_ge_usuarioview" class="ew-form ew-view-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_usuario">
<input type="hidden" name="modal" value="<?= (int)$Page->IsModal ?>">
<table class="table table-striped table-bordered table-hover table-sm ew-view-table">
<?php if ($Page->idUsuario->Visible) { // idUsuario ?>
    <tr id="r_idUsuario"<?= $Page->idUsuario->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_usuario_idUsuario"><?= $Page->idUsuario->caption() ?></span></td>
        <td data-name="idUsuario"<?= $Page->idUsuario->cellAttributes() ?>>
<span id="el_p_ge_usuario_idUsuario">
<span<?= $Page->idUsuario->viewAttributes() ?>>
<?= $Page->idUsuario->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->nmUsuario->Visible) { // nmUsuario ?>
    <tr id="r_nmUsuario"<?= $Page->nmUsuario->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_usuario_nmUsuario"><?= $Page->nmUsuario->caption() ?></span></td>
        <td data-name="nmUsuario"<?= $Page->nmUsuario->cellAttributes() ?>>
<span id="el_p_ge_usuario_nmUsuario">
<span<?= $Page->nmUsuario->viewAttributes() ?>>
<?= $Page->nmUsuario->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->senha->Visible) { // senha ?>
    <tr id="r_senha"<?= $Page->senha->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_usuario_senha"><?= $Page->senha->caption() ?></span></td>
        <td data-name="senha"<?= $Page->senha->cellAttributes() ?>>
<span id="el_p_ge_usuario_senha">
<span<?= $Page->senha->viewAttributes() ?>>
<?= $Page->senha->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_userlevel->Visible) { // userlevel ?>
    <tr id="r__userlevel"<?= $Page->_userlevel->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_usuario__userlevel"><?= $Page->_userlevel->caption() ?></span></td>
        <td data-name="_userlevel"<?= $Page->_userlevel->cellAttributes() ?>>
<span id="el_p_ge_usuario__userlevel">
<span<?= $Page->_userlevel->viewAttributes() ?>>
<?= $Page->_userlevel->getViewValue() ?></span>
</span>
</td>
    </tr>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
    <tr id="r__email"<?= $Page->_email->rowAttributes() ?>>
        <td class="<?= $Page->TableLeftColumnClass ?>"><span id="elh_p_ge_usuario__email"><?= $Page->_email->caption() ?></span></td>
        <td data-name="_email"<?= $Page->_email->cellAttributes() ?>>
<span id="el_p_ge_usuario__email">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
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
