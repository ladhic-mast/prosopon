<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Acertoinst = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
//acerto de instituições em niveis diferentes
$opcao="";
if (isset($_GET["opcao"]))$opcao=$_GET["opcao"];
if ($opcao=="fican1"){
//para testes
execute("truncate table p_ge_log_acerto;");
	$sql="SELECT id, acao, idNivel1, idPaiN2, idNivel2 FROM acertoinstn1n2 where acao='Manter nível 1'  and  idNivel1>0;";
	\\echo "<br>sql 1 " . $sql;ob_flush();
	$rowsToChange=ExecuteRows($sql);
	$nrowsToChange=0;

	if (is_array($rowsToChange))$nrowsToChange=count($rowsToChange);
	$contador=0;
	for ($i=0;$i<$nrowsToChange;$i++){
		Execute("BEGIN");
		//Fica nive1 Idpai os eventuais registros cujo pai ~sao idnivel2 passam a ser idnivel
		//alteracao nas tabelas beneficio etc substituir idnivel2 por idnivel1
		$sql="insert into p_in_superada(idFica,idSai,nmSai,por)Values(" . $rowsToChange[$i]["idNivel1"]. "," 
		. $rowsToChange[$i]["idNivel2"] . ",'" . "Não disponível" . "','" . CurrentUserName() . "');";
		Execute($sql);
		$sql="select idInstit, idPai, nivel, nmInstit FROM p_in_instituicao_tree where idPai=" . $rowsToChange[$i]["idNivel2"];
		\\echo "<br>sql 2 " . $sql;ob_flush();
		$rows=ExecuteRows($sql);
		$npai=0;
		if (is_array($rows))$npai=count($rows);
		for ($j=0;$j<$npai;$j++){
			
			//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew
			$ret=insereLog("p_in_instituicao_tree","idPai","idInstit","I",$rows[$j]["idPai"],$rowsToChange[$i]["idNivel1"]);
			//muda nome do filho para evitar conflito
			if(repeteNomeFilho($rowsToChange[$i]["idNivel1"],$rows[$j]["nmInstit"])){
				$contador++;
				$nmNew=$rows[$j]["nmInstit"] . " (" . $contador . ")";
			}
			else {
				$nmNew=$rows[$j]["nmInstit"];
			}
			$sql="update p_in_instituicao_tree set nivel=nivel-1, idPai=" . $rowsToChange[$i]["idNivel1"]
				. ", nmInstit='" . $nmNew . "'  where idInstit=" . $rows[$j]["idInstit"];
			 \\echo "<br>sql 2 " . $sql;ob_flush();
			$stmt=Execute($sql); 
		}

		$stmt=Execute("delete from p_in_instituicao_tree where idInstit=" . $rowsToChange[$i]["idNivel2"] );
		// Outras tabelas
		$ret=atualizaBeneficioLog($rowsToChange[$i]["idNivel2"],$rowsToChange[$i]["idNivel1"],"I");
		Execute("COMMIT");
	}
}
elseif ($opcao=="fican2"){
//para testes
execute("truncate table p_ge_log_acerto;");
execute("truncate table p_in_superada;");
	$sql="SELECT id, acao, idNivel1, idPaiN2, idNivel2 FROM acertoinstn1n2 where acao='Manter nível 2'  and  idNivel1>0;";
	\\echo "<br>sql 1 " . $sql;ob_flush();
	$rowsToChange=ExecuteRows($sql);
	$nrowsToChange=0;

	if (is_array($rowsToChange))$nrowsToChange=count($rowsToChange);
	$contador=0;
	for ($i=0;$i<$nrowsToChange;$i++){
		Execute("BEGIN");
		//Fica o nível 2. O idpai do filhos do idnivel 1 passam a ser o id do pai do nivel 2
		//Elimina o nivel 1
		//Para o id1 troca o nivel de 1 para 2
		$sql="insert into p_in_superada(idFica,idSai,nmSai,por)Values(" . $rowsToChange[$i]["idNivel2"]. "," 
		. $rowsToChange[$i]["idNivel1"] . ",'" . "Não disponível" . "','" . CurrentUserName() . "');";
		Execute($sql);
		$sql="select idInstit, idPai, nivel, nmInstit FROM p_in_instituicao_tree where idPai=" . $rowsToChange[$i]["idNivel1"];
		\\echo "<br>sql 2 " . $sql;ob_flush();
		$rows=ExecuteRows($sql);
		$npai=0;
		if (is_array($rows))$npai=count($rows);
		\\echo "<br>npai " . $npai;ob_flush();
		$rows=ExecuteRows($sql);
		for ($j=0;$j<$npai;$j++){
			\\echo "<br>" . $rows[$j]["nmInstit"];ob_flush();
			//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew
			$ret=insereLog("p_in_instituicao_tree","idPai","idInstit","I",$rows[$j]["idPai"],$rowsToChange[$i]["idNivel2"]);
			//muda nome do filho para evitar conflito
			if(repeteNomeFilho($rowsToChange[$i]["idNivel2"],$rows[$j]["nmInstit"])){
				$contador++;
				$nmNew=$rows[$j]["nmInstit"] . " (" . $contador . ")";
			}
			else {
				$nmNew=$rows[$j]["nmInstit"] ;
			}
			$sql="update p_in_instituicao_tree set nivel=nivel+1, idPai=" . $rowsToChange[$i]["idNivel2"]
				. ", nmInstit='" . $nmNew . "'  where idInstit=" . $rows[$j]["idInstit"];
			 \\echo "<br>sql 2 " . $sql;ob_flush();
			$stmt=Execute($sql); 
		}
		$stmt=Execute("delete from p_in_instituicao_tree where idInstit=" . $rowsToChange[$i]["idNivel1"] );
		// Outras tabelas
		$ret=atualizaBeneficioLog($rowsToChange[$i]["idNivel1"],$rowsToChange[$i]["idNivel2"],"I");
		Execute("COMMIT");

	}
}
function repeteNomeFilho($idPai,$nmFilho){
	$sql="select count(*) as q from p_in_instituicao_tree where idPai=" . $idPai . " and nmInstit='" . $nmFilho . "'";
	$q=ExecuteScalar($sql);
	if ($q==0){
		return false;
	}
	else {
		return true;
	}
}
?>


<?= GetDebugMessage() ?>
