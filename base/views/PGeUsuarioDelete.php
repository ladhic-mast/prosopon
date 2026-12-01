<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$PGeUsuarioDelete = &$Page;
?>
<script>
var currentTable = <?= JsonEncode($Page->toClientVar()) ?>;
ew.deepAssign(ew.vars, { tables: { p_ge_usuario: currentTable } });
var currentForm, currentPageID;
var fp_ge_usuariodelete;
loadjs.ready(["wrapper", "head"], function () {
    var $ = jQuery;
    // Form object
    fp_ge_usuariodelete = new ew.Form("fp_ge_usuariodelete", "delete");
    currentPageID = ew.PAGE_ID = "delete";
    currentForm = fp_ge_usuariodelete;
    loadjs.done("fp_ge_usuariodelete");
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
<form name="fp_ge_usuariodelete" id="fp_ge_usuariodelete" class="ew-form ew-delete-form" action="<?= CurrentPageUrl(false) ?>" method="post">
<?php if (Config("CHECK_TOKEN")) { ?>
<input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>"><!-- CSRF token name -->
<input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>"><!-- CSRF token value -->
<?php } ?>
<input type="hidden" name="t" value="p_ge_usuario">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($Page->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?= HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?= ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table table-bordered table-hover table-sm ew-table">
    <thead>
    <tr class="ew-table-header">
<?php if ($Page->idUsuario->Visible) { // idUsuario ?>
        <th class="<?= $Page->idUsuario->headerCellClass() ?>"><span id="elh_p_ge_usuario_idUsuario" class="p_ge_usuario_idUsuario"><?= $Page->idUsuario->caption() ?></span></th>
<?php } ?>
<?php if ($Page->nmUsuario->Visible) { // nmUsuario ?>
        <th class="<?= $Page->nmUsuario->headerCellClass() ?>"><span id="elh_p_ge_usuario_nmUsuario" class="p_ge_usuario_nmUsuario"><?= $Page->nmUsuario->caption() ?></span></th>
<?php } ?>
<?php if ($Page->senha->Visible) { // senha ?>
        <th class="<?= $Page->senha->headerCellClass() ?>"><span id="elh_p_ge_usuario_senha" class="p_ge_usuario_senha"><?= $Page->senha->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_userlevel->Visible) { // userlevel ?>
        <th class="<?= $Page->_userlevel->headerCellClass() ?>"><span id="elh_p_ge_usuario__userlevel" class="p_ge_usuario__userlevel"><?= $Page->_userlevel->caption() ?></span></th>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
        <th class="<?= $Page->_email->headerCellClass() ?>"><span id="elh_p_ge_usuario__email" class="p_ge_usuario__email"><?= $Page->_email->caption() ?></span></th>
<?php } ?>
    </tr>
    </thead>
    <tbody>
<?php
$Page->RecordCount = 0;
$i = 0;
while (!$Page->Recordset->EOF) {
    $Page->RecordCount++;
    $Page->RowCount++;

    // Set row properties
    $Page->resetAttributes();
    $Page->RowType = ROWTYPE_VIEW; // View

    // Get the field contents
    $Page->loadRowValues($Page->Recordset);

    // Render row
    $Page->renderRow();
?>
    <tr <?= $Page->rowAttributes() ?>>
<?php if ($Page->idUsuario->Visible) { // idUsuario ?>
        <td<?= $Page->idUsuario->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_usuario_idUsuario" class="el_p_ge_usuario_idUsuario">
<span<?= $Page->idUsuario->viewAttributes() ?>>
<?= $Page->idUsuario->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->nmUsuario->Visible) { // nmUsuario ?>
        <td<?= $Page->nmUsuario->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_usuario_nmUsuario" class="el_p_ge_usuario_nmUsuario">
<span<?= $Page->nmUsuario->viewAttributes() ?>>
<?= $Page->nmUsuario->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->senha->Visible) { // senha ?>
        <td<?= $Page->senha->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_usuario_senha" class="el_p_ge_usuario_senha">
<span<?= $Page->senha->viewAttributes() ?>>
<?= $Page->senha->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_userlevel->Visible) { // userlevel ?>
        <td<?= $Page->_userlevel->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_usuario__userlevel" class="el_p_ge_usuario__userlevel">
<span<?= $Page->_userlevel->viewAttributes() ?>>
<?= $Page->_userlevel->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($Page->_email->Visible) { // email ?>
        <td<?= $Page->_email->cellAttributes() ?>>
<span id="el<?= $Page->RowCount ?>_p_ge_usuario__email" class="el_p_ge_usuario__email">
<span<?= $Page->_email->viewAttributes() ?>>
<?= $Page->_email->getViewValue() ?></span>
</span>
</td>
<?php } ?>
    </tr>
<?php
    $Page->Recordset->moveNext();
}
$Page->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?= $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?= HtmlEncode(GetUrl($Page->getReturnUrl())) ?>"><?= $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$Page->showPageFooter();
echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function () {
    // Write your table-specific startup script here, no need to add script tags.
});
</script>
