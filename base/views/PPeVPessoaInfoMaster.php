<?php

namespace PHPMaker2022\prosoponFNew;

// Table
$p_pe_v_pessoa_info = Container("p_pe_v_pessoa_info");
?>
<?php if ($p_pe_v_pessoa_info->Visible) { ?>
<div class="ew-master-div">
<table id="tbl_p_pe_v_pessoa_infomaster" class="table ew-view-table ew-master-table ew-vertical">
    <tbody>
<?php if ($p_pe_v_pessoa_info->nmPessoa->Visible) { // nmPessoa ?>
        <tr id="r_nmPessoa"<?= $p_pe_v_pessoa_info->nmPessoa->rowAttributes() ?>>
            <td class="<?= $p_pe_v_pessoa_info->TableLeftColumnClass ?>"><?= $p_pe_v_pessoa_info->nmPessoa->caption() ?></td>
            <td<?= $p_pe_v_pessoa_info->nmPessoa->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_nmPessoa">
<span<?= $p_pe_v_pessoa_info->nmPessoa->viewAttributes() ?>>
<?= $p_pe_v_pessoa_info->nmPessoa->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($p_pe_v_pessoa_info->isBenef->Visible) { // isBenef ?>
        <tr id="r_isBenef"<?= $p_pe_v_pessoa_info->isBenef->rowAttributes() ?>>
            <td class="<?= $p_pe_v_pessoa_info->TableLeftColumnClass ?>"><?= $p_pe_v_pessoa_info->isBenef->caption() ?></td>
            <td<?= $p_pe_v_pessoa_info->isBenef->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_isBenef">
<span<?= $p_pe_v_pessoa_info->isBenef->viewAttributes() ?>>
<?= $p_pe_v_pessoa_info->isBenef->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($p_pe_v_pessoa_info->idAreaCon->Visible) { // idAreaCon ?>
<?php
$areaConTexto = strval($p_pe_v_pessoa_info->idAreaCon->getViewValue());
if (preg_match('/v[aá]rias\s+comiss/iu', $areaConTexto)) {
    $idPessoaComissoes = intval($p_pe_v_pessoa_info->idPessoa->CurrentValue);
    if ($idPessoaComissoes <= 0) {
        $idPessoaComissoes = intval(Get("fk_idPessoa"));
    }
    $nomesComissoes = comissoesDaPessoaTexto($idPessoaComissoes);
    if ($nomesComissoes != "") {
        $areaConTexto = $nomesComissoes;
    }
}
?>
        <tr id="r_idAreaCon"<?= $p_pe_v_pessoa_info->idAreaCon->rowAttributes() ?>>
            <td class="<?= $p_pe_v_pessoa_info->TableLeftColumnClass ?>"><?= $p_pe_v_pessoa_info->idAreaCon->caption() ?></td>
            <td<?= $p_pe_v_pessoa_info->idAreaCon->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_idAreaCon">
<span<?= $p_pe_v_pessoa_info->idAreaCon->viewAttributes() ?>>
<?= $areaConTexto ?></span>
</span>
</td>
        </tr>
<?php } ?>
<?php if ($p_pe_v_pessoa_info->procNmInstitut->Visible) { // procNmInstitut ?>
        <tr id="r_procNmInstitut"<?= $p_pe_v_pessoa_info->procNmInstitut->rowAttributes() ?>>
            <td class="<?= $p_pe_v_pessoa_info->TableLeftColumnClass ?>"><?= $p_pe_v_pessoa_info->procNmInstitut->caption() ?></td>
            <td<?= $p_pe_v_pessoa_info->procNmInstitut->cellAttributes() ?>>
<span id="el_p_pe_v_pessoa_info_procNmInstitut">
<span<?= $p_pe_v_pessoa_info->procNmInstitut->viewAttributes() ?>>
<?= $p_pe_v_pessoa_info->procNmInstitut->getViewValue() ?></span>
</span>
</td>
        </tr>
<?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
