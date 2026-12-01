<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$CGetInstit = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
//get_instit.php
$regiao="";
$uf="";
$id=0;
if (isset($_GET["opcao"])){
	$atomo=explode(";",$_GET["opcao"] . ";");
	$regiao=$atomo[0];
	$uf=$atomo[1];
	$id=$atomo[2];
}
else {
	return;
}
$style="style='text-decoration:none;color: white;font-size:14px;'";
$row=ExecuteRows("SELECT p_in_instituicao_tree.nmInstit,p_in_instituicao_tree.idInstit
	FROM p_be_v_in1_loc1 INNER JOIN p_in_instituicao_tree ON p_be_v_in1_loc1.idInstitN1 = p_in_instituicao_tree.idInstit
	WHERE idLocalN1=" . $id);
		echo "\n<ul>";
		for ($i=0;$i<count($row);$i++){
			//echo "\n<br>" . $row[$i]["nmInstit"] . " id " . $row[$i]["idInstit"];
			//<p><a href="#" onclick="trocaQuery('IDbenefTipo=34');">Auxilio</a>
			$nomeCurto=$row[$i]["nmInstit"];
			$titulo=str_replace("'","",$row[$i]["nmInstit"]);
			if (strlen($nomeCurto)> 35)$nomeCurto=substr($nomeCurto,0,35) . " ...";
			
			$link=" onclick=\"trocaQuery('z_idInstitut=" .	$row[$i]["idInstit"] . "');";
			
			//echo "\n<p><a " . $style . " href='#'" . $link . "\">" .  $row[$i]["nmInstit"] . "</a></p>";
			echo "\n<li><a title='" . $titulo . " ' id='li_intituicao' href='#'" . $link . "\">" .  $nomeCurto . "</a></li>";
		}
		echo "\n</ul>";

?>

<?= GetDebugMessage() ?>
