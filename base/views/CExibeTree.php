<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$CExibeTree = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
//-------------------------
function getFilha($idPai, $tipoAnt){
//<p><a href="#" onclick="trocaQuery('IDbenefTipo=34');">Auxilio</a>
	$linkPadrao="\n<br><a href='#' onclick=\"trocaQuery('#query');\">";
	$linkUF="<li><a href='#' class='link-light d-inline-flex text-decoration-none rounded' #click>#uf</a></li>";
	$sql="SELECT idFiltro, rotulo, idPai, tipoRotulo, link, aux1, nmFull FROM p_ge_filtro_tree LEFT JOIN p_be_localidade_uf ON p_ge_filtro_tree.rotulo = p_be_localidade_uf.nmLocal where idPai=" . $idPai . " ORDER BY idPai;";
	$rows = ExecuteRows($sql);
	if (is_array($rows)){
		$nc=count($rows);
		if ($nc>0){
			for ($i=0;$i<$nc;$i++){
				$tipoAtual=$rows[$i]["tipoRotulo"];
		if (true){//($tipoAtual=="UF" || $tipoAtual=="regiao"){
				switch ($tipoAtual){
					case "topo":
						echo "\n<h3>" . $rows[$i]["rotulo"] . "</h3>";
					break;
					case "cabec_regiao":
						echo "\n<h4>" . $rows[$i]["rotulo"] . "</h4>";
					break;
					case "regiao":
						//echo "\n<br><a href='#'>" . $rows[$i]["rotulo"] ."</a>&nbsp;&nbsp;<a href='#' onclick='mostraEscondeRegiao(\"" . removerAcentos($rows[$i]["rotulo"]) . "\");'>mais ...</a>";
						//echo "\n<div id='in" . $rows[$i]["rotulo"] .  "'><b>.</b></div>";
						echo "\n\n";
					break;
					case "tipobenef":
						$query="IDbenefTipo=" .  $rows[$i]["aux1"];
					
						echo str_replace("#query",$query,$linkPadrao) . $rows[$i]["rotulo"] . "</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde(\"" . removerAcentos($rows[$i]["rotulo"]) . "\");'>mais ...</a>"; 
					break;

					case "sexo":
						$query="x_sexo=¨" . $rows[$i]["link"] . "¨";
						echo str_replace("#query",$query,$linkPadrao) . $rows[$i]["rotulo"] . "</a>";
					break;
					case "comissao":
						$query="x_IDcomissao=" . $rows[$i]["aux1"];
						echo str_replace("#query",$query,$linkPadrao) . $rows[$i]["rotulo"] . "</a>";
					break;
					case "auxilio":
						$query="y_IDbenefAuxilioCategoria=" . $rows[$i]["aux1"];
						echo str_replace("#query",$query,$linkPadrao) . $rows[$i]["rotulo"] . "</a>";
					break;
					case "bolsa":
						$query="y_IDbenefBolsaCategoria=" . $rows[$i]["aux1"];
						echo str_replace("#query",$query,$linkPadrao) . $rows[$i]["rotulo"] . "</a>";
					break;
					case "UF":
						$regiao=ExecuteScalar("select rotulo from p_ge_filtro_tree where idFiltro=" .
						$rows[$i]["idPai"]);
						$uf= $rows[$i]["rotulo"];
						if (!is_null($rows[$i]["nmFull"]))$uf= $rows[$i]["nmFull"];
						$div=removerAcentos($rows[$i]["rotulo"]);
//<br><a href='#' onclick='exibeInstituicao("xxxxx;AC;1","inNorte");'>AC</a>
						$aux=str_replace("#uf",$uf,$linkUF);
						$click=" onclick='exibeInstituicao(\"" . "xxxxx;" . $rows[$i]["rotulo"] . ";" . $rows[$i]["aux1"] . "\",\"in"  . $div . "\");'";
						$aux=str_replace("#click",$click,$aux);
						//echo "\n<br><a href='#' onclick='exibeInstituicao(\"" . "xxxxx;" .  $rows[$i]["rotulo"] . ";" . $rows[$i]["aux1"] . "\",\"in"  . $regiao . "\");'>" .  $rows[$i]["rotulo"] ."</a>";
						echo "\n" . $aux;
						echo "\n<div id='in" . $div .  "'> </div>";
					break;
					case "auxilio":
					case "bolsa":
					//case "UF":
					//	echo "\n<br><a href='#'>" . $rows[$i]["rotulo"] ."</a>"; 
					break;
					default:
					echo "\n<br>" . $rows[$i]["rotulo"] . " tipo atual " . $tipoAtual . "anterior " . $tipoAnt;
				}
		}
				
				if ($tipoAtual<>$tipoAnt){
					//if($tipoAtual=="regiao")echo "\n</div>\n<div id='" . removerAcentos($tipoAtual . "_" . $rows[$i]["rotulo"]) . "'>";
					//if($tipoAtual=="tipobenef")echo "\n<div id='" . $tipoAtual . "_" . $rows[$i]["rotulo"] . "'>";
					
				}
				getFilha($rows[$i]["idFiltro"],$tipoAtual);
			}
			//echo "\n</div>";
		}
		//echo "</div>";
	}
}
if (!isset($conn)) $conn = GetConnection();
?>
<script>
function mostraEscondeRegiao(rotulo) {
	var elemento = "regiao_" + rotulo;
	//alert(elemento);
	var x = document.getElementById(elemento);
	if (x.style.display === "none") {
		x.style.display = "block";
	} else {
		x.style.display = "none";
	}
}
function mostraEsconde(rotulo) {
	var elemento =  rotulo;
	//alert(elemento);
	var x = document.getElementById(elemento);
	if (x.style.display === "none") {
		x.style.display = "block";
	} else {
		x.style.display = "none";
	}
}
function exibeInstituicao(str,regiao) {
  if (str=="") {
    document.getElementById(regiao).innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById(regiao).innerHTML=this.responseText;
    }
  }
  //xmlhttp.open("GET","getuser.php?q="+str,true);
  xmlhttp.open("GET","cgetinstit?opcao=" + str,true);
  xmlhttp.send();
}
</script>
<style>
#regiao_Norte{display:none;}
#regiao_Nordeste{display:none;}
#regiao_Centro-Oeste{display:none;}
#regiao_Sudeste{display:none;}
#regiao_Sul{display:none;}
#regiao_America do Sul{display:none;}
#regiao_America do Norte{display:none;}
#regiao_America Central{display:none;}
#regiao_Europa{display:none;}
#regiao_Africa{display:none;}
#regiao_Asia{display:none;}
#regiao_Oceania{display:none;}
#regiao_Antardida{display:none;}
</style>
<?php getFilha(0,"---") ?>;


<?= GetDebugMessage() ?>
