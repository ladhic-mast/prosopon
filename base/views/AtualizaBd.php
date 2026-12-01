<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$AtualizaBd = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
// atualizações np BD
echo "<h4>Tabela p_ge_pein</h4>";ob_flush();

$sql_1="TRUNCATE p_ge_pein;";
$sql_2="INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento, 
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 1 AS isBenef, 0 AS isSolic, 0 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeBenefPF = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeBenefPF)>0));";

$sql_3="INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento, 
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 0 AS isBenef, 1 AS isSolic, 0 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeSolic = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeSolic)>0));";

$sql_4="INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento, 
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 0 AS isBenef, 0 AS isSolic, 1 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeOrient = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeOrient)>0));";
echo "<br>" . $sql_1;//ob_flush();
$stmt=Execute($sql_1);

echo "<br>" . $sql_2;//ob_flush();
$stmt=Execute($sql_2);

echo "<br>" . $sql_3;//ob_flush();
$stmt=Execute($sql_3);

echo "<br>" . $sql_4;//ob_flush();
$stmt=Execute($sql_4);
echo "<hr>";
$sql_5="TRUNCATE TABLE p_pe_institut;";
$sql_6="
INSERT INTO p_pe_institut ( idPessoa, nmInstitut, idInstitut, nmLocal, idLocal )
SELECT p_be_beneficio.IDnomeBenefPF, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculPF, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal
FROM (p_be_beneficio INNER JOIN p_v_be_local_n1 ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_n1.idLocal) INNER JOIN p_v_in_instituicao_concat ON p_be_beneficio.IDinstit_VinculPF = p_v_in_instituicao_concat.idInstit
WHERE (((p_be_beneficio.IDnomeBenefPF)>0) AND ((p_be_beneficio.IDinstit_VinculPF)>0))
GROUP BY p_be_beneficio.IDnomeBenefPF, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculPF, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal;
";
$sql_7="INSERT INTO p_pe_institut ( idPessoa, nmInstitut, idInstitut, nmLocal, idLocal )
SELECT p_be_beneficio.IDnomeSolic, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculSolic, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal
FROM (p_be_beneficio INNER JOIN p_v_be_local_n1 ON p_be_beneficio.IDlocaliz_InstitVinculSolic = p_v_be_local_n1.idLocal) INNER JOIN p_v_in_instituicao_concat ON p_be_beneficio.IDinstit_VinculSolic = p_v_in_instituicao_concat.idInstit
WHERE (((p_be_beneficio.IDnomeSolic)>0) AND ((p_be_beneficio.IDinstit_VinculSolic)>0))
GROUP BY p_be_beneficio.IDnomeSolic, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculSolic, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal;
";
$sql_8="INSERT INTO p_pe_institut ( idPessoa, nmInstitut, idInstitut, nmLocal, idLocal )
SELECT p_be_beneficio.IDnomeOrient, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculOrient, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal
FROM (p_be_beneficio INNER JOIN p_v_be_local_n1 ON p_be_beneficio.IDlocaliz_InstitVinculOrient = p_v_be_local_n1.idLocal) INNER JOIN p_v_in_instituicao_concat ON p_be_beneficio.IDinstit_VinculOrient = p_v_in_instituicao_concat.idInstit
WHERE (((p_be_beneficio.IDnomeOrient)>0) AND ((p_be_beneficio.IDinstit_VinculOrient)>0))
GROUP BY p_be_beneficio.IDnomeOrient, p_v_in_instituicao_concat.nmInstit_concat, p_be_beneficio.IDinstit_VinculOrient, p_v_be_local_n1.nmLocal, p_v_be_local_n1.idLocal;
";

echo "<br>" . $sql_5;//ob_flush();
$stmt=Execute($sql_5);

echo "<br>" . $sql_6;//ob_flush();
$stmt=Execute($sql_6);

echo "<br>" . $sql_7;//ob_flush();
$stmt=Execute($sql_7);

echo "<br>" . $sql_8;//ob_flush();
$stmt=Execute($sql_8);
echo "<hr>";






?>


<?= GetDebugMessage() ?>
