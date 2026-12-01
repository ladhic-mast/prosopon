<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Estatistica = &$Page;
?>
<?php
$Page->showMessage();
?>
<div style="margin: auto;  width: 60%; padding: 10px;">
<!-- <h2 align="center">Estatísticas0</h2> -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Deliberações sobre os processos</h3>
    </div>
    <div class="card-body p-0">
<?php
    $sql = "SELECT p_at_atributo_1.vlAtributo AS Deliberação, COUNT(p_be_beneficio.idGeral) AS Quantidade, (COUNT(p_be_beneficio.idGeral) /(SELECT COUNT(*) FROM p_be_beneficio WHERE IDbenefDeliberacaoTipo>0)  * 100) AS '%' 
FROM p_be_beneficio INNER JOIN p_at_atributo AS p_at_atributo_1 ON p_be_beneficio.IDbenefDeliberacaoTipo = p_at_atributo_1.idAtributo 
WHERE IDbenefDeliberacaoTipo>0
GROUP BY p_at_atributo_1.vlAtributo;";
    Write(ExecuteHtml($sql, ["fieldcaption" => true, "tablename" => ["products", "categories"]]));
?>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tipos de benefícios aprovados</h3>
    </div>
    <div class="card-body p-0"> 
<?php
    $sql = "SELECT p_at_atributo.vlAtributo AS 'Tipo de Benefício', COUNT(p_be_beneficio.idGeral) AS 'Quantidade aprovada',
COUNT(p_be_beneficio.idGeral) /(SELECT COUNT(*) FROM p_be_beneficio WHERE IDbenefDeliberacaoTipo=31)  * 100 AS '%'
FROM p_be_beneficio INNER JOIN p_at_atributo ON p_be_beneficio.IDbenefTipo = p_at_atributo.idAtributo
WHERE (((p_be_beneficio.IDbenefDeliberacaoTipo)=31))
GROUP BY p_at_atributo.vlAtributo;";
    Write(ExecuteHtml($sql, ["fieldcaption" => true, "tablename" => ["products", "categories"]]));
?>
    </div>
</div>


<div class="card">
    <div class="card-header">
        <h3 class="card-title">Categorias de bolsas</h3>
    </div>
    <div class="card-body p-0"> 
<?php
    $sql = "SELECT p_at_atributo.vlAtributo AS 'Categoria de Bolsa', COUNT(p_be_beneficio.idGeral) AS 'Quantidade aprovada', COUNT(p_be_beneficio.idGeral)/(SELECT COUNT(*) FROM p_be_beneficio WHERE IDbenefDeliberacaoTipo=31 AND IDbenefTipo=35 )*100 AS '%'
FROM p_be_beneficio INNER JOIN p_at_atributo ON p_be_beneficio.IDbenefBolsaCategoria = p_at_atributo.idAtributo
WHERE (((p_be_beneficio.IDbenefDeliberacaoTipo)=31)) AND IDbenefTipo=35
GROUP BY p_at_atributo.vlAtributo;";
    Write(ExecuteHtml($sql, ["fieldcaption" => true, "tablename" => ["products", "categories"]]));
?>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Categorias de auxílios</h3>
    </div>
    <div class="card-body p-0"> 
<?php
    $sql = "SELECT p_at_atributo.vlAtributo AS 'Categoria de Auxílio', COUNT(p_be_beneficio.idGeral) AS 'Quantidade aprovada', COUNT(p_be_beneficio.idGeral)/(SELECT COUNT(*) FROM p_be_beneficio WHERE IDbenefDeliberacaoTipo=31 AND IDbenefTipo=34 )*100 AS '%'
FROM p_be_beneficio INNER JOIN p_at_atributo ON p_be_beneficio.IDbenefAuxilioCategoria = p_at_atributo.idAtributo
WHERE (((p_be_beneficio.IDbenefDeliberacaoTipo)=31)) AND IDbenefTipo=34
GROUP BY p_at_atributo.vlAtributo;";
    Write(ExecuteHtml($sql, ["fieldcaption" => true, "tablename" => ["products", "categories"]]));
?>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Comissões associadas aos benefícios</h3>
    </div>
    <div class="card-body p-0"> 
<?php
    $sql = "SELECT p_be_comissao_padrao.comissaoPadrao AS 'Comissão' , COUNT(p_be_beneficio.idGeral) AS 'Quantidade aprovada',
COUNT(p_be_beneficio.idGeral) /(SELECT COUNT(*) FROM p_be_beneficio WHERE IDbenefDeliberacaoTipo=31)  * 100 AS '%'
FROM p_be_beneficio INNER JOIN p_be_comissao_padrao ON p_be_beneficio.IDcomissao = p_be_comissao_padrao.idComissaoPadrao
WHERE (((p_be_beneficio.IDbenefDeliberacaoTipo)=31))
GROUP BY p_be_comissao_padrao.comissaoPadrao;";
    Write(ExecuteHtml($sql, ["fieldcaption" => true, "tablename" => ["products", "categories"]]));
?>
    </div>
</div>

<?= GetDebugMessage() ?>
