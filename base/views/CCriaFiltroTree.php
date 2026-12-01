<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$CCriaFiltroTree = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
echo "<br> filtro tree";
//preenche o filtro em tree
Execute("truncate table p_ge_filtro_tree;");
// tópicos - topo
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Todas as pessoas' AS rotulo, 0 AS idPai, 'topo' AS tipoRotulo, '---' AS link;");

Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Sexo' AS rotulo, 0 AS idPai, 'topo' AS tipoRotulo, '---' AS link;");

Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Área de conhecimento' AS rotulo, 0 AS idPai, 'topo' AS tipoRotulo, '---' AS link;");

Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Tipo de benefícios' AS rotulo, 0 AS idPai, 'topo' AS tipoRotulo, '---' AS link;");

Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Instituição' AS rotulo, 0 AS idPai, 'topo' AS tipoRotulo, '---' AS link;");

// fim do topo
$lastID=ExecuteScalar("SELECT LAST_INSERT_ID();");

//sexo
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Feminino' AS rotulo, 2 AS idPai, 'sexo' AS tipoRotulo, 'F' AS link;");
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Masculino' AS rotulo, 2 AS idPai, 'sexo' AS tipoRotulo, 'M' AS link;");

// Areas de conhecimento/comissão
$sql="INSERT INTO p_ge_filtro_tree ( rotulo, aux1, idPai, tipoRotulo, link )
SELECT p_be_comissao_padrao.comissaoPadrao AS rotulo, p_be_comissao_padrao.idComissaoPadrao AS aux1, 3 AS idPai, 'comissao' AS tipoRotulo, '---' AS link
FROM p_be_comissao_padrao
WHERE (((p_be_comissao_padrao.comissaoPadrao)<>'---'));
";
Execute($sql);
//tipos de beneficio
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, aux1, idPai, tipoRotulo, link )
SELECT p_at_atributo.vlAtributo AS rotulo, p_at_atributo.idAtributo AS aux1, 4 AS idPai, 'tipobenef' AS tipoRotulo, '---' AS link
FROM p_at_atributo
WHERE (((p_at_atributo.nmAtributo)='tipoBeneficio'));");
//categorias de auxilio
$lastID=ExecuteScalar("SELECT LAST_INSERT_ID();");

Execute("INSERT INTO p_ge_filtro_tree ( rotulo, aux1, idPai, tipoRotulo, link )
SELECT p_at_atributo.vlAtributo AS rotulo, p_at_atributo.idAtributo AS aux1," .  $lastID . " AS idPai,
 'auxilio' AS tipoRotulo, '---' AS link
FROM p_at_atributo
WHERE (((p_at_atributo.nmAtributo)='categoriaAuxílio'));");
//bolsa
Execute("INSERT INTO p_ge_filtro_tree ( rotulo, aux1, idPai, tipoRotulo, link )
SELECT p_at_atributo.vlAtributo AS rotulo, p_at_atributo.idAtributo AS aux1," .  $lastID+1  . " AS idPai,
 'bolsa' AS tipoRotulo, '---' AS link
FROM p_at_atributo
WHERE (((p_at_atributo.nmAtributo)='categoriaBolsa'));");

$lastID=ExecuteScalar("SELECT LAST_INSERT_ID();");

//Instituições
//cabecalho regioes
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Regiões do Brasil' AS rotulo, 5 AS idPai, 'cabec_regiao' AS tipoRotulo, '---' AS link;");
//Regioes
$sql="INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, aux1 )
SELECT p_be_regiao_continente.regiaoContinente," . $lastID+3 . " AS idPai, 'regiao' AS tipoRotulo, p_be_regiao_continente.idRegiaoContinente
FROM p_be_regiao_continente
WHERE (((p_be_regiao_continente.idRegiaoContinente)<=5));";
Execute($sql);
//cabecalho continentes
Execute ("INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, link )
SELECT 'Países estrangeiros' AS rotulo, 5 AS idPai, 'cabec_regiao' AS tipoRotulo, '---' AS link;");

$lastID=ExecuteScalar("SELECT LAST_INSERT_ID();");
//continentes

$sql="INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, aux1 )
SELECT p_be_regiao_continente.regiaoContinente," . $lastID . " AS idPai, 'regiao' AS tipoRotulo, p_be_regiao_continente.idRegiaoContinente
FROM p_be_regiao_continente
WHERE (((p_be_regiao_continente.idRegiaoContinente)>5));";
Execute($sql);

//uf
$sql="INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, aux1 )
SELECT p_be_localidade_tree.nmLocal, p_be_localidade_tree.idRegiaoContinente+44 AS idPai,
'UF' AS tipoRotulo, p_be_localidade_tree.id AS aux1
FROM p_be_localidade_tree
WHERE (((p_be_localidade_tree.onde)='Brasil') AND ((p_be_localidade_tree.nivel)=1));
";
Execute($sql);
$idnew=ExecuteScalar("select max(idFiltro) from p_ge_filtro_tree");
echo "<br>idnew" . $idnew;

//Paises

$sql="INSERT INTO p_ge_filtro_tree ( rotulo, idPai, tipoRotulo, aux1 )
SELECT p_be_localidade_tree.nmLocal, p_be_localidade_tree.idRegiaoContinente+ 47 AS idPai,
'UF' AS tipoRotulo, p_be_localidade_tree.id AS aux1
FROM p_be_localidade_tree
WHERE (((p_be_localidade_tree.onde)='Exterior') AND ((p_be_localidade_tree.nivel)=1));
";
//
Execute($sql);
?>

<?= GetDebugMessage() ?>
