<?php

namespace PHPMaker2022\prosoponFNew;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Container\ContainerInterface;
use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

// Filter for 'Last Month' (example)
function GetLastMonthFilter($FldExpression, $dbid = 0)
{
    $today = getdate();
    $lastmonth = mktime(0, 0, 0, $today['mon'] - 1, 1, $today['year']);
    $val = date("Y|m", $lastmonth);
    $wrk = $FldExpression . " BETWEEN " .
        QuotedValue(DateValue("month", $val, 1, $dbid), DATATYPE_DATE, $dbid) .
        " AND " .
        QuotedValue(DateValue("month", $val, 2, $dbid), DATATYPE_DATE, $dbid);
    return $wrk;
}

// Filter for 'Starts With A' (example)
function GetStartsWithAFilter($FldExpression, $dbid = 0)
{
    return $FldExpression . Like("'A%'", $dbid);
}

// Global user functions
// Database Connecting event
function Database_Connecting(&$info)
{
    $seg = require __DIR__ . "/segredos.php";
    // Example:
    //var_dump($info);
    //if ($info["id"] == "DB" && IsLocal()) { // Testing on local PC
    //    $info["host"] = "locahost";
    //    $info["user"] = "root";
    //    $info["pass"] = "";
    //}
    if ($_SERVER["SERVER_NAME"]=="prosopon.tmp.br") { //
    	$info["host"] = "prosopon.tmp.br"; 
    	$info["user"] = "root"; 
    	$info["pass"] = $seg["db.prosopon.tmp.br.pass"]; 
    	$info["db"] = "prosoponfnew"; 
    	}
    elseif ($_SERVER["SERVER_NAME"]=="localhost") { //
    	$info["host"] = "localhost"; 
    	$info["user"] = "root"; 
    	$info["pass"] = $seg["db.localhost.pass"]; 
    	$info["db"] = "prosoponf"; 
    	} 
    elseif ($_SERVER["SERVER_NAME"]=="prosopon.mast.br") { // MAST
    	$info["host"] = "127.0.0.1"; 
    	$info["user"] = "prosopon"; 
    	$info["pass"] = $seg["db.prosopon.mast.br.pass"]; 
    	$info["db"] = "prosoponf";
    	}
      elseif ($_SERVER["SERVER_NAME"]=="docfind.com.br") { // MAST
    	$info["host"] = "docfind.com.br"; 
    	$info["user"] = "zenit156_admin"; 
    	$info["pass"] = $seg["db.docfind.com.br.pass"]; 
    	$info["db"] = "zenit156_prosoponf";
    	}
    else {
    }
    $_SESSION["CONEXAO"]= $info["host"] . "; " . $info["dbname"];
}

// Database Connected event
function Database_Connected(&$conn)
{
    // Example:
    //if ($conn->info["id"] == "DB") {
    //    $conn->executeQuery("Your SQL");
    //}
}

function MenuItem_Adding($item)
{
    //var_dump($item);exit();
    // Return false if menu item not allowed
    //if($item["Text"]=="Informações do sistema")$item["Target"]="
    if ($item->Url == "c_info.php")$item->Target = "_blank";
    if ($item->Url == "cinfo")$item->Target = "_blank";
    return true;
}

function Menu_Rendering($menu)
{
    // Change menu items here
}

function Menu_Rendered($menu)
{
    // Clean up here
}

// Page Loading event
function Page_Loading()
{
    //Log("Page Loading");
}

function todasPalavras($filter){ 
$filterNew = $filter; 
$campos=array("`pessoa`"); 
for ($i=0;$i<count($campos);$i++){ 
 $padrao="/" . $campos[$i] . " LIKE '%([^%]+)%'/"; 
 if (preg_match_all($padrao, $filter, $matches, PREG_OFFSET_CAPTURE)){ 
  $arg= $matches[1][0][0]; 
  $atomo=explode(" ",$arg); 
  if (count($atomo)>1){ 
   $new=""; 
   for ($j=0;$j<count($atomo);$j++){ 
    $new = $new . "(" . $campos[$i] . " LIKE '%" . $atomo[$j] . "%')"; 
    if ($j<count($atomo)-1) $new = $new . " AND "; 
   } 
   //$old="(" . $campos[$i] . " LIKE '%" . $arg . "%')";
   $old="" . $campos[$i] . " LIKE '%" . $arg . "%'"; 
   $filterNew=str_replace($old,$new,$filterNew); 
  } 
 } 
} 
$filter = $filterNew; 
return $filter; 
} 

function atualizaOutrasTabelas($idPessoaSel,$idPessoaSubstituir){
	//log
	//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew){
	$ret=insereLog("p_be_beneficio","IDnomeBenefPF","idGeral","I",$idPessoaSubstituir, $idPessoaSel);
	$ret=insereLog("p_be_beneficio","IDnomeSolic","idGeral","I",$idPessoaSubstituir, $idPessoaSel);
	$ret=insereLog("p_be_beneficio","IDnomeOrient","idGeral","I",$idPessoaSubstituir, $idPessoaSel);

	// atualiza beneficio
	$sql="update p_be_beneficio set IDnomeBenefPF=" . $idPessoaSel .  " where IDnomeBenefPF=" . $idPessoaSubstituir;
	Execute($sql);
	$sql="update p_be_beneficio set IDnomeSolic=" . $idPessoaSel . " where IDnomeSolic=" . $idPessoaSubstituir;
	Execute($sql);
	$sql="update p_be_beneficio set IDnomeOrient=" . $idPessoaSel . " where IDnomeOrient=" . $idPessoaSubstituir;
	Execute($sql);
}

function insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew){
	//obtem o valor da chave
	$ctipo="";
	if ($tipoCampo=="C")$ctipo="'";
	$sql="select " . $nmChave . " from " . $nmTabela . " where " . $nmCampo . "=" . $ctipo . $vlOld . $ctipo;
	//echo "<br>" . $sql;
	$idChave = ExecuteRows($sql);
	if (!$idChave==False){
		//print_r($idChave);
		for ($x=0;$x<count($idChave);$x++){
			if ($tipoCampo=="I"){
				$sql="INSERT INTO p_ge_log_acerto ( nmTabela, idChave, nmCampo, intOld, intNew, nmChave )SELECT '" . $nmTabela . "'," .  $idChave[$x][$nmChave] . ",'" . $nmCampo . "'," . $vlOld . "," . $vlNew . ",'" . $nmChave . "'";
				//echo $sql . "<br>";
			}
			else {
				$auxOld=str_replace("'"."\'",$vlOld);
				$auxNew=str_replace("'"."\'",$vlNew);
				$sql="INSERT INTO p_ge_log_acerto ( nmTabela, idChave, nmCampo, strOld, strNew, nmChave )SELECT '" . $nmTabela . "'," .  $idChave[$x][$nmChave] . ",'" . $nmCampo . "'," . $auxOld . "," . $vlNew . ",'" . $nmChave . "'";
			}
			Execute($sql);
		}
	}
}

function apostrofo($texto){
	return str_replace("'","\'",$texto);
}

function removerAcentos($texto){ 
	$aux=$texto;
	return preg_replace(array("/(á|à|ã|â|ä)/","/(Á|À|Ã|Â|Ä)/","/(é|è|ê|ë)/","/(É|È|Ê|Ë)/","/(í|ì|î|ï)/","/(Í|Ì|Î|Ï)/","/(ó|ò|õ|ô|ö)/","/(Ó|Ò|Õ|Ô|Ö)/","/(ú|ù|û|ü)/","/(Ú|Ù|Û|Ü)/","/(ñ)/","/(Ñ)/"),explode(" ","a A e E i I o O u U n N"),$aux);
}

function semDup($texto){
	$letra=str_split($texto);
	$final=$letra[0];
	for ($i=1;$i<count($letra);$i++){
		if ($letra[$i]<>$letra[$i-1]){
			$final=$final . $letra[$i];
		}
	}
	return $final;
}

function reduzirNome($texto){
		$aux=strtolower($texto);
		$aux=str_replace("'"," ",$aux);
		$aux=removerAcentos(semDup($aux));
		$aux=strtolower($aux);
		$pobre=str_replace(" de "," ",$aux);
		$pobre=str_replace(" da "," ",$pobre);
		$pobre=str_replace(" do "," ",$pobre);
		$pobre=str_replace(" e "," ",$pobre);
		$pobre=str_replace(".","",$pobre);
		return $pobre;
}

function atualizaBeneficioLog($idFica,$idSai,$tabela){
	//echo "<br>atualizaBeneficioLog " . $idFica . " " . $idSai;// exit();
	switch ($tabela){
		case "P": //p_pe_pessoa

			//log
			//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew){
			$ret=insereLog("p_be_beneficio","IDnomeBenefPF","idGeral","I",$idSai, $idFica);
			$ret=insereLog("p_be_beneficio","IDnomeSolic","idGeral","I",$idSai, $idFica);
			$ret=insereLog("p_be_beneficio","IDnomeOrient","idGeral","I",$idSai, $idFica);

			// atualiza beneficio
			$sql="update p_be_beneficio set IDnomeBenefPF=" . $idFica .  " where IDnomeBenefPF=" . $idSai;
			Execute($sql);
			$sql="update p_be_beneficio set IDnomeSolic=" . $idFica . " where IDnomeSolic=" . $idSai;
			Execute($sql);
			$sql="update p_be_beneficio set IDnomeOrient=" . $idFica . " where IDnomeOrient=" . $idSai;
			Execute($sql);
			break;
		case "I": //p_in_instituicao_tree nivel '
			$ids=array("IDinstit_VinculPF","IDinstit_BenefPJ","IDinstit_VinculSolic",
				"IDinstit_VinculOrient","IDinstit_Visitada","IDinstit_Ministrante");
			for ($i=0;$i<count($ids);$i++){
				//log
				//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew)
				$ret=insereLog("p_be_beneficio",$ids[$i],"idGeral","I",$idSai, $idFica);
			// atualiza beneficio
				$sql="update p_be_beneficio set " . $ids[$i] . "=" . $idFica .  " where " . $ids[$i] . "=" . $idSai;
				Execute($sql);
			}
			break;
		case "L": //localidades
			$ids=array("IDlocaliz_InstitVinculPF","IDlocaliz_Instit_BenefPJ","IDlocaliz_InstitVinculSolic","IDlocaliz_InstitVinculOrient","IDbenefViagemOrigem","IDbenefViagemDestino","IDinstitVisitada_local",
			"IDinstitMinistrante_local");
			for ($i=0;$i<count($ids);$i++){
				//log
				//insereLog($nmTabela,$nmCampo,$nmChave,$tipoCampo,$vlOld, $vlNew)
				$ret=insereLog("p_be_beneficio",$ids[$i],"idGeral","I",$idSai, $idFica);
			// atualiza beneficio
				$sql="update p_be_beneficio set " . $ids[$i] . "=" . $idFica .  " where " . $ids[$i] . "=" . $idSai;
				Execute($sql);
			}
			break;
	}
}

function tooltipLocal($nomeCampo,$thisObj){
	if ($thisObj->{$nomeCampo}->CurrentValue==0)return "";
	//carrega os termos em SESSION
	if (!isset($_SESSION["NOTA_LOCAL"])){
		$sql="select valor,nota from p_ge_nota where item='local'";
		$notaLocal=array();
		$rows=ExecuteRows($sql);
		$aux1 = array_column($rows, 'valor');
		$aux2 = array_column($rows, 'nota');
		$notaLocal=array_combine($aux1,$aux2);
		$_SESSION["NOTA_LOCAL"]=$notaLocal;
   }
   else {
		$notaLocal=$_SESSION["NOTA_LOCAL"];
   }
   //
	$auxVV=$thisObj->{$nomeCampo}->ViewValue;
	$atomo=explode(";",$auxVV . ";");
	$uf=trim($atomo[0]);
	//echo "<br>uf " . $uf . " " . $nomeCampo;
	if (is_array($notaLocal)){
		if (array_key_exists($uf,$notaLocal)){
			$textoTip=$notaLocal[$uf];
			//echo "<br>uf tt " . $uf . " " . $textoTip;
			$tt="<div class='ptooltip' style='color:#0000FF'>" . $auxVV . "<span><span class='tooltiptext'>" . $textoTip . "</span></span></div>";
			//echo "<br>uf tt " . $tt;
	return $tt;
		}
		else {
			return "";
		}
	}
}

function tooltipInstituicao($nomeCampo,$thisObj){
	if ($thisObj->{$nomeCampo}->CurrentValue==0){
		return "";
	}
	//carrega os termos em SESSION
	if (!isset($_SESSION["NOTA_INSTITUICAO"])){
		$sql="select valor,nota from p_ge_nota where item='instituição'";
		$notaInstituicao=array();
		$rows=ExecuteRows($sql);
		$aux1 = array_column($rows, 'valor');
		$aux2 = array_column($rows, 'nota');
		$notaInstituicao=array_combine($aux1,$aux2);
		$_SESSION["NOTA_INSTITUICAO"]=$notaInstituicao;
   }
   else {
		$notaInstituicao=$_SESSION["NOTA_INSTITUICAO"];
   }
	$auxVV=strip_tags($thisObj->{$nomeCampo}->ViewValue);
	$atomox=array();
	$atomox=explode(";",$auxVV . ";");
	$instit=($atomox[0]);
	//if (true){//(is_array($notaInstituicao)){
		if (array_key_exists($instit,$notaInstituicao)){
			$textoTip=$notaInstituicao[$instit];
			$tt="<div class='ptooltip' style='color:#0000FF'>" . $thisObj->{$nomeCampo}->ViewValue . "<span><span class='tooltiptext'>" . $textoTip . "</span></span></div>";
			return $tt;
		}
		else {
			return "";
		}
	//}
}

function tooltipInstituicaoView($viewValue){
	//carrega os termos em SESSION
	if (!isset($_SESSION["NOTA_INSTITUICAO"])){
		$sql="select valor,nota from p_ge_nota where item='instituição'";
		$notaInstituicao=array();
		$rows=ExecuteRows($sql);
		$aux1 = array_column($rows, 'valor');
		$aux2 = array_column($rows, 'nota');
		$notaInstituicao=array_combine($aux1,$aux2);
		$_SESSION["NOTA_INSTITUICAO"]=$notaInstituicao;
   }
   else {
		$notaInstituicao=$_SESSION["NOTA_INSTITUICAO"];
   }
	$instit=strip_tags($viewValue);
	//if (true){//(is_array($notaInstituicao)){
		if (array_key_exists($instit,$notaInstituicao)){
			$textoTip=$notaInstituicao[$instit];
			$tt="<div class='ptooltip' style='color:#0000FF'>" . $viewValue . "<span><span class='tooltiptext'>" . $textoTip . "</span></span></div>";
			return $tt;
		}
		else {
			return "";
		}
	//}
}

function podeEliminar($idChave,$opcao,&$mens){
	$mens="";
	switch ($opcao){
		case "pessoa":
			$pode=TRUE;
			$idPe=array("IDnomeBenefPF","IDnomeSolic","IDnomeOrient");
			for ($i=0;$i<count($idPe);$i++){
				$sql="select idGeral from p_be_beneficio where " . $idPe[$i] . "=" . $idChave . ";";
				$idGeral = ExecuteScalar($sql);
				if($idGeral>0){
					$pode=false;
					$mens=$mens . " Existe o campo " . $idPe[$i] . " associado à pessoa na tabela p_be_beneficio - idGeral=" . $idGeral . "<br>Eliminação não realizada<br>";
				}
			}
			if (!$pode){
				return false;
			}
			else {
				return true;
			}
			break;
		case "intituicao":
			$pode=TRUE;
			$idInstituicao=array("IDinstit_VinculPF","IDlocaliz_Instit_BenefPJ","IDinstit_VinculSolic","IDinstit_VinculOrient","IDinstit_Visitada","IDinstit_Ministrante");
			for ($i=0;$i<count($idInstituicao);$i++){
				$sql="select idGeral from p_be_beneficio where " . $idInstituicao[$i] . "=" . $idChave . ";";
				$idGeral = ExecuteScalar($sql);
				if($idGeral>0){
					$pode=false;
					$mens=$mens . " Existe o campo " . $idInstituicao[$i] . " associado à instituição na tabela p_be_beneficio - idGeral=" . $idGeral . "<br>Eliminação não realizada<br>";
				}
			}
			if (!$pode){
				return false;
			}
			else {
				if (!temfilhos("p_in_instituicao_tree","idInstit",$idChave)){
					return true;
				}
				else {
					$mens="Não pode eliminar porque tem 'filhas' associadas<br>Eliminação não realizada";
					return false;
				}
			}
		break;
		case "localidade":
			$pode=TRUE;
			$idLocalidade=array("IDlocaliz_InstitVinculPF","IDlocaliz_Instit_BenefPJ","IDlocaliz_InstitVinculSolic","IDlocaliz_InstitVinculOrient","IDbenefViagemOrigem","IDbenefViagemDestino","IDinstitVisitada_local","IDinstitMinistrante_local");
			for ($i=0;$i<count($idLocalidade);$i++){
				$sql="select idGeral from p_be_beneficio where " . $idLocalidade[$i] . "=" . $idChave . ";";
				$idGeral = ExecuteScalar($sql);
				if($idGeral>0){
					$pode=false;
					$mens=$mens . " Existe o campo " . $idLocalidade[$i] . " associado à localidade na tabela p_be_beneficio - idGeral=" . $idGeral . "<br>Eliminação não realizada<br>";
				}
			}
			if (!$pode){
				return false;
			}
			else {
				if (temfilhos("p_be_localidade_tree","id",$idChave)===false){
					return true;
				}
				else {
					$mens="Não pode eliminar porque tem nivel 2 associado<br>Eliminação não realizada";
					return false;
				}
			}
		break;
		case "ata":
			$sql="select count(*) as q from p_ge_anexo where IDnumeroAta=" . intval($idChave);
			$q=intval(ExecuteScalar($sql));
			if ($q>0){
				$mens="Existe(m) " . $q . " anexo(s) vinculado(s) a esta ata no Acervo digital. Exclua os anexos antes.<br>Eliminação não realizada<br>";
				return false;
			}
			$sql="select count(distinct IDnumeroProcesso) as q from p_be_beneficio where IDnumeroAta=" . intval($idChave) . " and IDnumeroProcesso is not null";
			$q=intval(ExecuteScalar($sql));
			if ($q>0){
				$mens="Existe(m) " . $q . " processo(s) vinculado(s) a esta ata na tabela p_be_beneficio.<br>Eliminação não realizada<br>";
				return false;
			}
			$sql="select idGeral from p_be_beneficio where IDnumeroAta=" . intval($idChave) . ";";
			$row = ExecuteRows($sql);
			$nr=0;
			if(is_array($row))$nr=count($row);
			if ($nr==0){
				return true;//pode eliminar
			}
			else{
				$mens="";
				for ($i=0;$i<$nr;$i++){
					$mens=$mens . $row[$i]["idGeral"] . ",";
				}
				$mens="Existe o campo IDnumeroAta associado à ata na tabela p_be_beneficio campo(s) idGeral: " . $mens . "<br>Eliminação não realizada<br>";
				return false;
			}
		break;
		case "processo":
			$sql="select count(*) as q from p_ge_anexo where IDnumeroProcesso=" . intval($idChave);
			$q=intval(ExecuteScalar($sql));
			if ($q>0){
				$mens="Existe(m) " . $q . " anexo(s) vinculado(s) a este processo no Acervo digital. Exclua os anexos antes.<br>Eliminação não realizada<br>";
				return false;
			}
			$sql="select idGeral from p_be_beneficio where IDnumeroProcesso=" . $idChave . ";";
			$row = ExecuteRows($sql);
			$nr=0;
			if(is_array($row))$nr=count($row);
			if ($nr==0){
				return true;//pode eliminar
			}
			else{
				$mens="";
				for ($i=0;$i<$nr;$i++){
					$mens=$mens . $row[$i]["idGeral"] . ",";
				}
				$mens="Existe o campo IDnumeroProcesso associado à ata na tabela p_be_beneficio campo(s) idGeral: " . $mens . "<br>Eliminação não realizada<br>";
				return false;
			}
		break;
		case "comissao":
			$sql="select idGeral from p_be_beneficio where IDcomissao=" . $idChave . ";";
			$row = ExecuteRows($sql);
			$nr=0;
			if(is_array($row))$nr=count($row);
			if ($nr==0){
				return true;//pode eliminar
			}
			else{
				$mens="";
				for ($i=0;$i<$nr;$i++){
					$mens=$mens . $row[$i]["idGeral"] . ",";
				}
				$mens="Existe o campo IDcomissao associado à ata na tabela p_be_beneficio campo(s) idGeral: " . $mens . "<br>Eliminação não realizada<br>";
				return false;
			}
		break;
		case "regiao":
			$sql="select count(*) as q from p_be_localidade_tree where idRegiaoContinente=" . intval($idChave);
			$q=ExecuteScalar($sql);
			if ($q>0){
				$mens="Existe(m) " . $q . " localidade(s) vinculada(s) a esta região na tabela p_be_localidade_tree.<br>Eliminação não realizada<br>";
				return false;
			}
			return true;
		break;
		case "setor":
			$sql="select idGeral from p_be_beneficio where IDsetor=" . $idChave . ";";
			$row = ExecuteRows($sql);
			$nr=0;
			if(is_array($row))$nr=count($row);
			if ($nr==0){
				return true;//pode eliminar
			}
			else{
				$mens="";
				for ($i=0;$i<$nr;$i++){
					$mens=$mens . $row[$i]["idGeral"] . ",";
				}
				$mens="Existe o campo IDsetor associado à ata na tabela p_be_beneficio campo(s) idGeral: " . $mens . "<br>Eliminação não realizada<br>";
				return false;
			}
		break;
		case "atributo":
			$pode=TRUE;
			$idAtributo=array("IDbenefDeliberacaoTipo","IDbenefTipo","IDbenefBolsaCategoria","IDbenefBolsaNivel","IDbenefAuxilioCategoria","IDbenefBolsaMoeda","IDbenefAuxilioMoeda","IDbenefViagemTipoTrecho","IDbenefViagemPassagemMoeda");
			$pode=true;
			for ($i=0;$i<count($idAtributo);$i++){
				$sql="select idGeral from p_be_beneficio where " . $idAtributo[$i] . "=" . $idChave . ";";
				$row = ExecuteRows($sql);
				$nr=0;
				if(is_array($row))$nr=count($row);
				if ($nr==0){
					//return true;//pode eliminar
				}
				else{
					$mens="";
					for ($j=0;$j<$nr;$j++){
						$mens=$mens . $row[$j]["idGeral"] . ",";
					}
					$pode=false;
					$mens="Existe o campo " . $idAtributo[$i] . " associado na tabela p_be_beneficio campo(s) idGeral: " . $mens . "<br>Eliminação não realizada<br>";
					//return false;
				}
			}
			return $pode;
		break;
	}
}

// Valor do campo no registro em alteracao (usa o registro antigo quando o campo nao mudou)
function valorNovo($rsold, $rsnew, $campo){
	if (is_array($rsnew) && array_key_exists($campo, $rsnew) && $rsnew[$campo] !== null){
		return $rsnew[$campo];
	}
	if (is_array($rsold) && array_key_exists($campo, $rsold)){
		return $rsold[$campo];
	}
	return null;
}

// Converte valor de data (string ou DateTime) para o formato Y-m-d
function valorData($valor){
	if ($valor instanceof \DateTimeInterface){
		return $valor->format("Y-m-d");
	}
	$valor=trim((string)$valor);
	if (strlen($valor)>=10 && substr($valor,4,1)=="-" && substr($valor,7,1)=="-"){
		return substr($valor,0,10);
	}
	return $valor;
}

// Validacao dos dados da Ata (usada em rowInserting e rowUpdating de PBeAta)
function validaAtaDados($rsold, $rsnew, &$mens){
	$mens="";
	$nr=intval(valorNovo($rsold, $rsnew, "numeroAta"));
	if ($nr<=0){
		$mens="O número da ata deve ser um número inteiro maior que zero.";
		return false;
	}
	$dt=valorData(valorNovo($rsold, $rsnew, "dtAta"));
	if ($dt=="" || $dt=="0000-00-00"){
		$mens="A data da ata é obrigatória.";
		return false;
	}
	$d=\DateTime::createFromFormat("!Y-m-d", $dt);
	if (!$d || $d->format("Y-m-d")!==$dt){
		$mens="Data da ata inválida: " . htmlspecialchars($dt) . ".";
		return false;
	}
	if ($dt>date("Y-m-d")){
		$mens="A data da ata não pode ser posterior à data atual.";
		return false;
	}
	$idAtual=0;
	if (is_array($rsold) && isset($rsold["IDnumeroAta"])) $idAtual=intval($rsold["IDnumeroAta"]);
	$dup=ExecuteScalar("select count(*) from p_be_ata where numeroAta=" . $nr . ($idAtual>0 ? " and IDnumeroAta<>" . $idAtual : ""));
	if (intval($dup)>0){
		$mens="Já existe outra ata cadastrada com o número " . $nr . ".";
		return false;
	}
	return true;
}

// Validacao dos dados do usuario (usada em rowInserting e rowUpdating de PGeUsuario)
function validaUsuarioDados($rsold, $rsnew, &$mens){
	$mens="";
	$nm=trim((string)valorNovo($rsold, $rsnew, "nmUsuario"));
	if (strlen($nm)<3){
		$mens="O nome do usuário deve ter pelo menos 3 caracteres.";
		return false;
	}
	$nivel=valorNovo($rsold, $rsnew, "userlevel");
	if ($nivel===null || intval($nivel)===0){
		$mens="O nível de usuário deve ser informado.";
		return false;
	}
	$senha=(string)valorNovo($rsold, $rsnew, "senha");
	if (is_array($rsold) && isset($rsold["idUsuario"])){
		$idAtual=intval($rsold["idUsuario"]);
	} else {
		$idAtual=0;
		if (trim($senha)==""){
			$mens="A senha é obrigatória no cadastro de um novo usuário.";
			return false;
		}
	}
	$dup=ExecuteScalar("select count(*) from p_ge_usuario where nmUsuario=" . QuotedValue($nm, DATATYPE_STRING) . ($idAtual>0 ? " and idUsuario<>" . $idAtual : ""));
	if (intval($dup)>0){
		$mens="Já existe um usuário cadastrado com o nome " . htmlspecialchars($nm) . ".";
		return false;
	}
	return true;
}

// Validacao da exclusao de usuario (usada em rowDeleting de PGeUsuario)
function validaExclusaoUsuario($idUsuario, &$mens){
	$mens="";
	$id=intval($idUsuario);
	if ($id<=0){
		$mens="Registro inválido.";
		return false;
	}
	if ($id==intval(CurrentUserID())){
		$mens="Não é permitido excluir o próprio usuário logado.";
		return false;
	}
	$nivel=ExecuteScalar("select userlevel from p_ge_usuario where idUsuario=" . $id);
	if ($nivel===null || $nivel===false){
		$mens="Usuário não encontrado.";
		return false;
	}
	if (intval($nivel)==-1){
		$admins=ExecuteScalar("select count(*) from p_ge_usuario where userlevel=-1");
		if (intval($admins)<=1){
			$mens="Não é permitido excluir o último usuário administrador.";
			return false;
		}
	}
	return true;
}

function temFilhos($tabela,$campoPai,$idChave){
	//true se tem filhos
	$sql="select count(*) as q from " . $tabela . " where idPai=" . $idChave;
	$q=ExecuteScalar($sql);
	if ($q>0){
		return true;
	}
	else {
		return false;
	}
}

// Page Rendering event
function Page_Rendering()
{
    //Log("Page Rendering");
    if (IsLoggedIn()){
		if (isset(Breadcrumb()->Links[0][2])){
			Breadcrumb()->Links[0][2] = "admin";
		}
	}
}

// Page Unloaded event
function Page_Unloaded()
{
    //Log("Page Unloaded");
}

// AuditTrail Inserting event
function AuditTrail_Inserting(&$rsnew)
{
    //var_dump($rsnew);
    return true;
}

// Personal Data Downloading event
function PersonalData_Downloading(&$row)
{
    //Log("PersonalData Downloading");
}

// Personal Data Deleted event
function PersonalData_Deleted($row)
{
    //Log("PersonalData Deleted");
}

// Route Action event
function Route_Action($app)
{
    // Example:
    // $app->get('/myaction', function ($request, $response, $args) {
    //    return $response->withJson(["name" => "myaction"]); // Note: Always return Psr\Http\Message\ResponseInterface object
    // });
    // $app->get('/myaction2', function ($request, $response, $args) {
    //    return $response->withJson(["name" => "myaction2"]); // Note: Always return Psr\Http\Message\ResponseInterface object
    // });
}

// API Action event
function Api_Action($app)
{
    // Example:
    // $app->get('/myaction', function ($request, $response, $args) {
    //    return $response->withJson(["name" => "myaction"]); // Note: Always return Psr\Http\Message\ResponseInterface object
    // });
    // $app->get('/myaction2', function ($request, $response, $args) {
    //    return $response->withJson(["name" => "myaction2"]); // Note: Always return Psr\Http\Message\ResponseInterface object
    // });
}

// Container Build event
function Container_Build($builder)
{
    // Example:
    // $builder->addDefinitions([
    //    "myservice" => function (ContainerInterface $c) {
    //        // your code to provide the service, e.g.
    //        return new MyService();
    //    },
    //    "myservice2" => function (ContainerInterface $c) {
    //        // your code to provide the service, e.g.
    //        return new MyService2();
    //    }
    // ]);
}

// Converte um valor do php.ini (20M, 2G, 512K, 8388608) em bytes
function anexoPdfBytesIni($valor)
{
    $valor = trim(strval($valor));
    if ($valor === "") {
        return 0;
    }
    $numero = intval($valor);
    switch (strtolower(substr($valor, -1))) {
        case "g":
            return $numero * 1073741824;
        case "m":
            return $numero * 1048576;
        case "k":
            return $numero * 1024;
    }
    return $numero;
}

// Limites reais de envio: por arquivo e por envio
function anexoPdfLimites()
{
    $arquivo = anexoPdfBytesIni(ini_get("upload_max_filesize"));
    if ($arquivo <= 0) {
        $arquivo = 52428800;
    }
    $arquivo = min(52428800, $arquivo);
    $total = anexoPdfBytesIni(ini_get("post_max_size"));
    if ($total <= 0) {
        $total = $arquivo;
    }
    return ["arquivo" => $arquivo, "total" => $total];
}

// Tamanho em MB com virgula decimal
function anexoPdfFormatarMb($bytes)
{
    $bytes = intval($bytes);
    return number_format($bytes / 1048576, $bytes % 1048576 == 0 ? 0 : 1, ",", ".") . " MB";
}

// Tipos de documento do anexo de processo
function anexoPdfCategorias()
{
    return [
        "relatorio" => "Relatório",
        "prestacao_contas" => "Prestação de contas",
        "planilha_acompanhamento" => "Planilha de acompanhamento",
        "outro" => "Outro documento",
    ];
}

// Rotulo do tipo de documento (vazio quando nao informado)
function anexoPdfCategoriaRotulo($categoria)
{
    $categorias = anexoPdfCategorias();
    $categoria = strval($categoria);
    return $categorias[$categoria] ?? "";
}

// Tipo de documento valido
function anexoPdfCategoriaValida($categoria)
{
    return array_key_exists(strval($categoria), anexoPdfCategorias());
}

// Trecho do tipo de documento usado no nome do arquivo
function anexoPdfCategoriaSlug($categoria)
{
    $slugs = [
        "relatorio" => "relatorio",
        "prestacao_contas" => "prestacao-contas",
        "planilha_acompanhamento" => "planilha-acompanhamento",
        "outro" => "outro",
    ];
    return $slugs[strval($categoria)] ?? "";
}

// Identificador do anexo de processo: numero do processo e tipo do documento
function anexoPdfIdentificadorProcesso($numeroProcesso, $categoria)
{
    $base = Acervo::identificadorProcesso(strval($numeroProcesso));
    $slug = anexoPdfCategoriaSlug($categoria);
    if ($slug === "") {
        return Acervo::limitar($base, 60);
    }
    return Acervo::limitar($base . "_" . $slug, 60);
}

// Identificador do anexo de beneficio: processo, beneficio e tipo do documento
function anexoPdfIdentificadorBeneficio($numeroProcesso, $idGeral, $categoria)
{
    $base = Acervo::identificadorProcesso(strval($numeroProcesso));
    $base = $base === "" ? "beneficio-" . intval($idGeral) : $base . "_b" . intval($idGeral);
    $slug = anexoPdfCategoriaSlug($categoria);
    if ($slug === "") {
        return Acervo::limitar($base, 60);
    }
    return Acervo::limitar($base . "_" . $slug, 60);
}

// Anexos PDF de um processo, na ordem dos tipos de documento
function anexoPdfListaDoProcesso($idProcesso)
{
    $idProcesso = intval($idProcesso);
    if ($idProcesso <= 0) {
        return [];
    }
    return ExecuteRows("select idAnexo, categoria, proveniencia, nomeArquivo, nomeOriginal, tamanho from p_ge_anexo where tipo = 'processo' and IDnumeroProcesso = " . $idProcesso . " order by case categoria when 'relatorio' then 1 when 'prestacao_contas' then 2 when 'planilha_acompanhamento' then 3 when 'outro' then 4 else 5 end, idAnexo");
}

// Anexos PDF de um beneficio, na ordem dos tipos de documento
function anexoPdfListaDoBeneficio($idGeral)
{
    $idGeral = intval($idGeral);
    if ($idGeral <= 0) {
        return [];
    }
    return ExecuteRows("select idAnexo, categoria, proveniencia, nomeArquivo, nomeOriginal, tamanho from p_ge_anexo where tipo = 'beneficio' and idGeral = " . $idGeral . " order by case categoria when 'relatorio' then 1 when 'prestacao_contas' then 2 when 'planilha_acompanhamento' then 3 when 'outro' then 4 else 5 end, idAnexo");
}

// Pasta dos arquivos enviados pelo cadastro de ata/processo e ainda nao gravados no acervo
function anexoPdfPastaPendente()
{
    return "/var/lib/prosopon/acervo/pendente";
}

// Token do anexo pendente: 32 caracteres hexadecimais
function anexoPdfTokenValido($token)
{
    return preg_match('/^[a-f0-9]{32}$/', strval($token)) === 1;
}

// Extensao do pendente gravada no json (pdf nos pendentes antigos)
function anexoPdfPendenteExtensao($token)
{
    if (!anexoPdfTokenValido($token)) {
        return "pdf";
    }
    $meta = anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . ".json";
    if (!is_file($meta)) {
        return "pdf";
    }
    $info = json_decode(strval(file_get_contents($meta)), true);
    $extensao = is_array($info) ? strval($info["extensao"] ?? "") : "";
    return in_array($extensao, array_keys(Acervo::formatosAceitos()), true) ? $extensao : "pdf";
}

// Caminho do arquivo pendente
function anexoPdfPendenteArquivo($token, $extensao = null)
{
    if ($extensao === null) {
        $extensao = anexoPdfPendenteExtensao($token);
    }
    return anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . "." . strval($extensao);
}

// Metadados do arquivo pendente (null quando nao existe ou expirou)
function anexoPdfPendenteInfo($token)
{
    if (!anexoPdfTokenValido($token)) {
        return null;
    }
    $meta = anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . ".json";
    if (!is_file($meta) || !is_file(anexoPdfPendenteArquivo($token))) {
        return null;
    }
    $info = json_decode(strval(file_get_contents($meta)), true);
    return is_array($info) ? $info : null;
}

// Descarta o arquivo pendente
function anexoPdfDescartarPendente($token)
{
    if (!anexoPdfTokenValido($token)) {
        return;
    }
    foreach (array_keys(Acervo::formatosAceitos()) as $extensao) {
        @unlink(anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . "." . $extensao);
    }
    @unlink(anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . ".json");
}

// Remove pendentes com mais de um dia
function anexoPdfLimparPendentes()
{
    $pasta = anexoPdfPastaPendente();
    if (!is_dir($pasta)) {
        return;
    }
    $limite = time() - 86400;
    $padroes = ["*.json"];
    foreach (array_keys(Acervo::formatosAceitos()) as $extensao) {
        $padroes[] = "*." . $extensao;
    }
    foreach ($padroes as $padrao) {
        foreach ((array) glob($pasta . DIRECTORY_SEPARATOR . $padrao) as $arquivo) {
            if (!is_file($arquivo) || filemtime($arquivo) >= $limite) {
                continue;
            }
            anexoPdfDescartarPendente(pathinfo($arquivo, PATHINFO_FILENAME));
        }
    }
}

// Guarda o upload do formulario de cadastro e devolve o token do arquivo pendente
function anexoPdfGuardarPendente($arquivo)
{
    $resultado = ["token" => "", "nome" => "", "erro" => ""];
    if (!is_array($arquivo)) {
        return $resultado;
    }
    $erroUpload = intval($arquivo["error"] ?? UPLOAD_ERR_NO_FILE);
    if ($erroUpload == UPLOAD_ERR_NO_FILE) {
        return $resultado;
    }
    $nome = strval($arquivo["name"] ?? "");
    $tamanho = intval($arquivo["size"] ?? 0);
    $tmp = strval($arquivo["tmp_name"] ?? "");
    $erro = Acervo::validarPdf($tmp, $nome, $tamanho, $erroUpload);
    if ($erro != "") {
        $resultado["erro"] = $erro;
        return $resultado;
    }
    if (!is_uploaded_file($tmp)) {
        $resultado["erro"] = "O arquivo enviado nao e um upload valido.";
        return $resultado;
    }
    $pasta = anexoPdfPastaPendente();
    if (!is_dir($pasta) && !@mkdir($pasta, 0750, true)) {
        $resultado["erro"] = "Nao foi possivel criar a pasta de anexos pendentes em " . $pasta . ".";
        return $resultado;
    }
    anexoPdfLimparPendentes();
    $token = bin2hex(random_bytes(16));
    $extensao = Acervo::extensaoArquivo($nome);
    $destino = anexoPdfPendenteArquivo($token, $extensao);
    if (!move_uploaded_file($tmp, $destino)) {
        $resultado["erro"] = "Nao foi possivel gravar o arquivo em " . $pasta . ". Verifique a permissao da pasta.";
        return $resultado;
    }
    @chmod($destino, 0640);
    $info = [
        "nomeOriginal" => $nome,
        "tamanho" => $tamanho,
        "sha256" => strval(hash_file("sha256", $destino)),
        "extensao" => $extensao,
        "usuario" => CurrentUserName(),
    ];
    file_put_contents(anexoPdfPastaPendente() . DIRECTORY_SEPARATOR . strval($token) . ".json", json_encode($info));
    $resultado["token"] = $token;
    $resultado["nome"] = $nome;
    return $resultado;
}

// Normaliza o upload multiplo (name="anexoPdf[]") em uma lista de arquivos
function anexoPdfNormalizarArquivos($arquivos)
{
    $lista = [];
    if (!is_array($arquivos) || !isset($arquivos["name"])) {
        return $lista;
    }
    if (!is_array($arquivos["name"])) {
        return [[
            "name" => strval($arquivos["name"]),
            "tmp_name" => strval($arquivos["tmp_name"] ?? ""),
            "size" => intval($arquivos["size"] ?? 0),
            "error" => intval($arquivos["error"] ?? UPLOAD_ERR_NO_FILE),
        ]];
    }
    foreach ($arquivos["name"] as $indice => $nome) {
        $lista[] = [
            "name" => strval($nome),
            "tmp_name" => strval($arquivos["tmp_name"][$indice] ?? ""),
            "size" => intval($arquivos["size"][$indice] ?? 0),
            "error" => intval($arquivos["error"][$indice] ?? UPLOAD_ERR_NO_FILE),
        ];
    }
    return $lista;
}

// Prepara os anexos do cadastro: guarda os uploads e reaproveita os pendentes da confirmacao
function anexoPdfPrepararItens($arquivos, $categorias, $tokens, $tokensCategorias, $guardar, $pendenteInfo = null)
{
    $itens = [];
    $erros = [];
    $categorias = is_array($categorias) ? array_values($categorias) : [];
    $enviados = 0;
    foreach (anexoPdfNormalizarArquivos($arquivos) as $indice => $arquivo) {
        if (intval($arquivo["error"]) == UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $enviados++;
        if ($enviados > 10) {
            $erros[] = "Envie no máximo 10 arquivos por vez.";
            break;
        }
        $categoria = strval($categorias[$indice] ?? "");
        if (!anexoPdfCategoriaValida($categoria)) {
            $nome = strval($arquivo["name"]);
            $erros[] = "Escolha o tipo do documento para o arquivo " . ($nome != "" ? $nome : strval($indice + 1)) . ".";
            continue;
        }
        $guardado = $guardar($arquivo);
        if (strval($guardado["erro"] ?? "") != "") {
            $erros[] = strval($guardado["erro"]);
            continue;
        }
        if (strval($guardado["token"] ?? "") == "") {
            continue;
        }
        $itens[] = ["token" => strval($guardado["token"]), "nome" => strval($guardado["nome"] ?? ""), "categoria" => $categoria];
    }
    $tokens = is_array($tokens) ? array_values($tokens) : [];
    $tokensCategorias = is_array($tokensCategorias) ? array_values($tokensCategorias) : [];
    foreach ($tokens as $indice => $token) {
        $token = strval($token);
        $categoria = strval($tokensCategorias[$indice] ?? "");
        if ($token == "" || !anexoPdfCategoriaValida($categoria)) {
            continue;
        }
        $info = $pendenteInfo !== null ? $pendenteInfo($token) : anexoPdfPendenteInfo($token);
        if ($info === null) {
            continue;
        }
        $itens[] = ["token" => $token, "nome" => strval($info["nomeOriginal"] ?? ""), "categoria" => $categoria];
    }
    return ["itens" => $itens, "erro" => implode("<br>", $erros)];
}

// Prepara os anexos enviados junto com o cadastro (opcional)
function anexoPdfPrepararCadastroMultiplo()
{
    if (!IsPost()) {
        return ["itens" => [], "erro" => "", "vinculo" => "processo"];
    }
    $resultado = anexoPdfPrepararItens(
        $_FILES["anexoPdf"] ?? null,
        Post("anexoPdfCategoria"),
        Post("anexoPdfToken"),
        Post("anexoPdfTokenCategoria"),
        __NAMESPACE__ . "\\anexoPdfGuardarPendente"
    );
    $resultado["vinculo"] = strval(Post("anexoPdfVinculo")) == "beneficio" ? "beneficio" : "processo";
    return $resultado;
}

// Nome de arquivo ja usado no acervo (banco ou pasta)
function anexoPdfNomeEmUso($nomeArquivo, $pasta)
{
    if (is_file($pasta . DIRECTORY_SEPARATOR . $nomeArquivo)) {
        return true;
    }
    return intval(ExecuteScalar("select count(*) from p_ge_anexo where nomeArquivo = " . QuotedValue($nomeArquivo, DATATYPE_STRING))) > 0;
}

// Opcoes do select de ata usado no anexo do processo
function anexoPdfOpcoesAta($selecionado = 0)
{
    $selecionado = intval($selecionado);
    $html = '<option value="0"' . ($selecionado == 0 ? ' selected' : '') . '>---</option>';
    $rotulo = "CONCAT(COALESCE(`numeroAta`, ''),' ',COALESCE(" . CastDateFieldForLike("`dtAta`", 0, "DB") . ",''))";
    $rows = ExecuteRows("select IDnumeroAta, " . $rotulo . " as rotulo from p_be_ata order by numeroAta desc, dtAta desc");
    foreach ($rows as $row) {
        $valor = intval($row["IDnumeroAta"]);
        $html .= '<option value="' . $valor . '"' . ($valor == $selecionado ? ' selected' : '') . '>' . HtmlEncode(strval($row["rotulo"])) . '</option>';
    }
    return $html;
}

// Grava no acervo o arquivo pendente de uma ata, de um processo ou de um beneficio
function anexoPdfRegistrarPendente($token, $tipo, $idAta, $idProcesso = 0, $categoria = null, $idGeral = 0)
{
    if (strval($token) == "") {
        return ["ok" => true, "mensagem" => ""];
    }
    $info = anexoPdfPendenteInfo($token);
    if ($info === null) {
        return ["ok" => false, "mensagem" => "O arquivo enviado expirou antes de ser gravado. Edite o registro e envie o arquivo novamente."];
    }
    $idAta = intval($idAta);
    $idProcesso = intval($idProcesso);
    $idGeral = intval($idGeral);
    $categoria = $tipo != "ata" && anexoPdfCategoriaValida($categoria) ? strval($categoria) : null;
    if ($tipo == "beneficio") {
        $beneficios = ExecuteRows("select idGeral, IDnumeroProcesso, IDnumeroAta from p_be_beneficio where idGeral = " . $idGeral);
        if (count($beneficios) == 0) {
            anexoPdfDescartarPendente($token);
            return ["ok" => false, "mensagem" => "Beneficio nao encontrado para gravar o arquivo."];
        }
        if ($idProcesso <= 0) { // Sem processo informado, usa o processo do beneficio
            $idProcesso = intval($beneficios[0]["IDnumeroProcesso"] ?? 0);
        }
        if ($idAta <= 0) { // Sem ata informada, usa a ata do beneficio
            $idAta = intval($beneficios[0]["IDnumeroAta"] ?? 0);
        }
        $numeroProcesso = "";
        if ($idProcesso > 0) {
            $processos = ExecuteRows("select numeroProcesso from p_be_processo where IDnumeroProcesso = " . $idProcesso);
            $numeroProcesso = count($processos) > 0 ? strval($processos[0]["numeroProcesso"]) : "";
        }
        $identificador = anexoPdfIdentificadorBeneficio($numeroProcesso, $idGeral, $categoria);
    } elseif ($tipo == "processo") {
        $processos = ExecuteRows("select numeroProcesso from p_be_processo where IDnumeroProcesso = " . $idProcesso);
        if (count($processos) == 0) {
            anexoPdfDescartarPendente($token);
            return ["ok" => false, "mensagem" => "Processo nao encontrado para gravar o arquivo."];
        }
        $identificador = anexoPdfIdentificadorProcesso($processos[0]["numeroProcesso"], $categoria);
        if ($idAta <= 0) { // Sem ata escolhida, usa a ata vinculada ao processo quando ela for unica
            $vinculadas = ExecuteRows("select distinct a.IDnumeroAta, a.numeroAta from p_be_beneficio b inner join p_be_ata a on a.IDnumeroAta = b.IDnumeroAta where b.IDnumeroProcesso = " . $idProcesso . " order by a.numeroAta desc");
            $idAta = count($vinculadas) == 1 ? intval($vinculadas[0]["IDnumeroAta"]) : 0;
        }
    } else {
        $identificador = "ata";
    }
    $atas = [];
    if ($idAta > 0) {
        $atas = ExecuteRows("select numeroAta, dtAta from p_be_ata where IDnumeroAta = " . $idAta);
        if (count($atas) == 0) {
            anexoPdfDescartarPendente($token);
            return ["ok" => false, "mensagem" => "Ata nao encontrada para gravar o arquivo."];
        }
    }
    $duplicado = ExecuteRows("select nomeArquivo from p_ge_anexo where sha256 = " . QuotedValue(strval($info["sha256"] ?? ""), DATATYPE_STRING) . " and tipo = " . QuotedValue($tipo, DATATYPE_STRING) . " and " . ($tipo == "processo" ? "IDnumeroProcesso = " . $idProcesso : ($tipo == "beneficio" ? "idGeral = " . $idGeral : "IDnumeroAta = " . $idAta . " and IDnumeroProcesso is null")));
    if (count($duplicado) > 0) {
        anexoPdfDescartarPendente($token);
        return ["ok" => false, "mensagem" => "Este arquivo ja esta anexado: " . strval($duplicado[0]["nomeArquivo"]) . "."];
    }
    $pasta = "/var/lib/prosopon/acervo/" . ($tipo == "ata" ? "atas" : "processos");
    // Sem ata, o nome usa o prefixo "processo" e a data de inclusao
    $prefixo = count($atas) > 0 ? strval(intval($atas[0]["numeroAta"])) : "processo";
    $data = count($atas) > 0 ? $atas[0]["dtAta"] : date("Y-m-d");
    $extensao = strval($info["extensao"] ?? "pdf");
    if (!in_array($extensao, array_keys(Acervo::formatosAceitos()), true)) {
        $extensao = "pdf";
    }
    $montarNome = function ($valor) use ($prefixo, $data, $extensao) {
        return $prefixo . "_" . Acervo::dataArquivo($data) . "_" . $valor . "." . $extensao;
    };
    $identificador = Acervo::identificadorUnico($identificador, function ($valor) use ($pasta, $montarNome) {
        return anexoPdfNomeEmUso($montarNome($valor), $pasta);
    });
    $nomeArquivo = $montarNome($identificador);
    $destino = $pasta . DIRECTORY_SEPARATOR . $nomeArquivo;
    if (!@rename(anexoPdfPendenteArquivo($token, $extensao), $destino)) {
        return ["ok" => false, "mensagem" => "Nao foi possivel gravar o arquivo " . $nomeArquivo . " em " . $pasta . "."];
    }
    @chmod($destino, 0640);
    $conn = Conn();
    try {
        $conn->executeStatement(
            "INSERT INTO `p_ge_anexo` (`tipo`, `IDnumeroAta`, `IDnumeroProcesso`, `idGeral`, `categoria`, `identificador`, `proveniencia`, `nomeArquivo`, `nomeOriginal`, `tamanho`, `sha256`, `usuario`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $tipo,
                $idAta,
                $tipo == "ata" ? null : ($idProcesso > 0 ? $idProcesso : null),
                $tipo == "beneficio" ? $idGeral : null,
                $categoria,
                $identificador,
                null,
                $nomeArquivo,
                strval($info["nomeOriginal"] ?? ""),
                intval($info["tamanho"] ?? 0),
                strval($info["sha256"] ?? ""),
                CurrentUserName(),
            ],
            [ParameterType::STRING, ParameterType::INTEGER, ParameterType::INTEGER, ParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING]
        );
        $idAnexo = intval($conn->lastInsertId());
    } catch (\Throwable $e) {
        @unlink($destino);
        anexoPdfDescartarPendente($token);
        return ["ok" => false, "mensagem" => "Nao foi possivel registrar o anexo no banco de dados. O arquivo foi descartado."];
    }
    anexoPdfDescartarPendente($token);
    try {
        WriteAuditLog(CurrentUserName(), "A", "p_ge_anexo", "nomeArquivo", $idAnexo, "", $nomeArquivo);
    } catch (\Throwable $e) {
        // Falha de auditoria nao pode desfazer um anexo ja gravado
    }
    return ["ok" => true, "mensagem" => "Anexo " . $nomeArquivo . " incluido no Acervo digital."];
}

// Bloco de anexos usado nos formularios de processo e de beneficio
function anexoPdfBlocoFormulario($itensPendentes, $idProcesso = 0, $idGeral = 0, $permitirBeneficio = false)
{
    $idProcesso = intval($idProcesso);
    $idGeral = intval($idGeral);
    $html = "";
    if ($permitirBeneficio) {
        $html .= '<input type="hidden" name="anexoPdfVinculo" value="beneficio">';
    }
    if ($idProcesso > 0) {
        $anexos = anexoPdfListaDoProcesso($idProcesso);
        if (count($anexos) > 0) {
            $html .= '<div class="mb-2"><small class="form-text text-muted">' . ($permitirBeneficio ? 'Do processo (para alterar, use o cadastro do processo ou o Acervo digital):' : 'Já no Acervo digital:') . '</small><ul class="list-unstyled mb-1">';
            foreach ($anexos as $anexo) {
                $rotulo = anexoPdfCategoriaRotulo($anexo["categoria"] ?? "");
                if ($rotulo == "") {
                    $rotulo = "Documento do processo";
                }
                $html .= '<li><a href="' . HtmlEncode(GetUrl("acervo") . "?baixar=" . intval($anexo["idAnexo"])) . '" target="_blank" rel="noopener">' . HtmlEncode($rotulo . " — " . strval($anexo["nomeArquivo"])) . '</a></li>';
            }
            $html .= '</ul><a class="btn btn-sm btn-outline-secondary mb-2" href="' . HtmlEncode(GetUrl("acervo") . "?processo=" . $idProcesso) . '">Gerenciar anexos no Acervo digital</a></div>';
        }
    }
    if ($idGeral > 0) {
        $anexosBeneficio = anexoPdfListaDoBeneficio($idGeral);
        if (count($anexosBeneficio) > 0) {
            $html .= '<div class="mb-2"><small class="form-text text-muted">Deste benefício:</small><ul class="list-unstyled mb-1">';
            foreach ($anexosBeneficio as $anexo) {
                $rotulo = anexoPdfCategoriaRotulo($anexo["categoria"] ?? "");
                if ($rotulo == "") {
                    $rotulo = "Documento do benefício";
                }
                $html .= '<li><a href="' . HtmlEncode(GetUrl("acervo") . "?baixar=" . intval($anexo["idAnexo"])) . '" target="_blank" rel="noopener">' . HtmlEncode($rotulo . " — " . strval($anexo["nomeArquivo"])) . '</a></li>';
            }
            $html .= '</ul><a class="btn btn-sm btn-outline-secondary mb-2" href="' . HtmlEncode(GetUrl("acervo") . "?beneficio=" . $idGeral) . '">Gerenciar anexos no Acervo digital</a></div>';
        }
    }
    foreach ((array) $itensPendentes as $item) {
        $categoria = strval($item["categoria"] ?? "");
        $html .= '<input type="hidden" name="anexoPdfToken[]" value="' . HtmlEncode(strval($item["token"] ?? "")) . '">';
        $html .= '<input type="hidden" name="anexoPdfTokenCategoria[]" value="' . HtmlEncode($categoria) . '">';
        $html .= '<small class="form-text text-success">Pronto para gravar: ' . HtmlEncode(strval($item["nome"] ?? "")) . ' (' . HtmlEncode(anexoPdfCategoriaRotulo($categoria)) . ')</small>';
    }
    $html .= '<div id="anexoPdfLinhas" data-anexo-max="' . HtmlEncode(anexoPdfLimites()["arquivo"]) . '" data-anexo-total="' . HtmlEncode(anexoPdfLimites()["total"]) . '"><div class="row anexo-pdf-linha mb-2">';
    $html .= '<div class="col-md-5"><select class="form-select" name="anexoPdfCategoria[]"><option value="">Tipo do documento...</option>';
    foreach (anexoPdfCategorias() as $valor => $rotulo) {
        $html .= '<option value="' . HtmlEncode($valor) . '">' . HtmlEncode($rotulo) . '</option>';
    }
    $html .= '</select></div>';
    $html .= '<div class="col-md-5"><input type="file" name="anexoPdf[]" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.tif,.tiff,application/pdf,image/jpeg,image/png,image/gif,image/webp,image/tiff" class="form-control"></div>';
    $html .= '<div class="col-md-2"><button class="btn btn-sm btn-outline-danger anexo-pdf-remover d-none" type="button">Remover</button></div>';
    $html .= '</div></div>';
    $html .= '<button class="btn btn-sm btn-outline-secondary" type="button" id="anexoPdfAdicionar">Adicionar outro arquivo</button>';
    $html .= '<small class="form-text text-muted">Opcional. PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF), até ' . HtmlEncode(anexoPdfFormatarMb(anexoPdfLimites()["arquivo"])) . ' por arquivo e ' . HtmlEncode(anexoPdfFormatarMb(anexoPdfLimites()["total"])) . ' no total por envio. Você pode anexar relatório, prestação de contas, planilha de acompanhamento ou outro documento; os arquivos ficam vinculados ' . ($permitirBeneficio ? 'somente a este benefício. Documentos do processo devem ser anexados no cadastro do processo ou no Acervo digital.' : 'ao processo.') . '</small>';
    $html .= '<script>
(function () {
    var linhas = document.getElementById("anexoPdfLinhas");
    var adicionar = document.getElementById("anexoPdfAdicionar");
    if (!linhas || !adicionar) {
        return;
    }
    function atualizar() {
        var total = linhas.querySelectorAll(".anexo-pdf-linha").length;
        var remover = linhas.querySelectorAll(".anexo-pdf-remover");
        for (var i = 0; i < remover.length; i++) {
            remover[i].classList.toggle("d-none", total <= 1);
        }
        adicionar.disabled = total >= 10;
    }
    adicionar.addEventListener("click", function () {
        if (linhas.querySelectorAll(".anexo-pdf-linha").length >= 10) {
            return;
        }
        var nova = linhas.querySelector(".anexo-pdf-linha").cloneNode(true);
        var campos = nova.querySelectorAll("select, input");
        for (var i = 0; i < campos.length; i++) {
            campos[i].value = "";
        }
        linhas.appendChild(nova);
        atualizar();
    });
    linhas.addEventListener("click", function (evento) {
        var alvo = evento.target;
        if (!alvo.classList.contains("anexo-pdf-remover")) {
            return;
        }
        var linha = alvo.closest(".anexo-pdf-linha");
        if (linha && linhas.querySelectorAll(".anexo-pdf-linha").length > 1) {
            linha.parentNode.removeChild(linha);
            atualizar();
        }
    });
    var maxArquivo = parseInt(linhas.getAttribute("data-anexo-max"), 10) || 0;
    var maxTotal = parseInt(linhas.getAttribute("data-anexo-total"), 10) || 0;
    var margem = 524288;
    var aceitas = ["pdf", "jpg", "jpeg", "png", "gif", "webp", "tif", "tiff"];
    function mb(bytes) {
        return (bytes / 1048576).toFixed(1).replace(".", ",") + " MB";
    }
    function extensao(nome) {
        var partes = String(nome).toLowerCase().split(".");
        return partes.length > 1 ? partes.pop() : "";
    }
    function somaEscolhidos() {
        var campos = linhas.querySelectorAll("input[type=file]");
        var total = 0;
        for (var i = 0; i < campos.length; i++) {
            if (campos[i].files && campos[i].files.length > 0) {
                total += campos[i].files[0].size;
            }
        }
        return total;
    }
    linhas.addEventListener("change", function (evento) {
        var campo = evento.target;
        if (!campo || campo.type !== "file") {
            return;
        }
        var arquivo = campo.files && campo.files.length > 0 ? campo.files[0] : null;
        if (!arquivo) {
            return;
        }
        if (aceitas.indexOf(extensao(arquivo.name)) < 0) {
            alert("Formato não aceito: " + arquivo.name + ". Envie PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF).");
            campo.value = "";
            return;
        }
        if (maxArquivo > 0 && arquivo.size > maxArquivo) {
            alert("O arquivo " + arquivo.name + " tem " + mb(arquivo.size) + " e excede o limite de " + mb(maxArquivo) + " por arquivo.");
            campo.value = "";
            return;
        }
        if (maxTotal > 0 && somaEscolhidos() > maxTotal - margem) {
            alert("O total escolhido passa do limite de " + mb(maxTotal) + " por envio. Remova algum arquivo ou envie em duas vezes.");
            campo.value = "";
        }
    });
    atualizar();
})();
</script>';
    return $html;
}

// Condicao SQL que localiza pessoas pela instituicao, incluindo nomes relacionados
function instituicaoFiltroPessoas($termo)
{
    $termo = trim(strval($termo));
    $partes = [$termo];
    if (preg_match('/^(.+?)\s*\((.+)\)$/', $termo, $achado)) { // "Nome atual (nome antigo)"
        $partes = [trim($achado[1]), trim($achado[2])];
    }
    $condicoes = [];
    foreach ($partes as $parte) {
        if ($parte === "") {
            continue;
        }
        $like = QuotedValue("%" . $parte . "%", DATATYPE_STRING);
        $condicoes[] = "nmInstitut LIKE " . $like;
        $condicoes[] = "idInstitut in (select idInstit from p_in_instituicao_tree where nmInstit LIKE " . $like . " or nmRelacionado LIKE " . $like
            . " union select f.idInstit from p_in_instituicao_tree f inner join p_in_instituicao_tree p on p.idInstit = f.idPai where p.nmInstit LIKE " . $like . " or p.nmRelacionado LIKE " . $like
            . " union select n.idInstit from p_in_instituicao_tree n inner join p_in_instituicao_tree f on f.idInstit = n.idPai inner join p_in_instituicao_tree p on p.idInstit = f.idPai where p.nmInstit LIKE " . $like . " or p.nmRelacionado LIKE " . $like . ")";
    }
    if (count($condicoes) == 0) {
        return "1=0";
    }
    return "idPessoa in (select idPessoa from p_pe_institut where " . implode(" or ", $condicoes) . ")";
}

// Nomes das comissoes vinculadas a uma pessoa (beneficiario/pesquisador), sem repeticao
function comissoesDaPessoa($idPessoa)
{
    $idPessoa = intval($idPessoa);
    if ($idPessoa <= 0) {
        return [];
    }
    $rows = ExecuteRows("select distinct cp.comissaoPadrao from p_be_beneficio b inner join p_be_comissao_padrao cp on cp.idComissaoPadrao = b.IDcomissao where b.IDnomeBenefPF = " . $idPessoa . " and cp.comissaoPadrao is not null and cp.comissaoPadrao <> '' order by cp.comissaoPadrao");
    $nomes = [];
    foreach ((array) $rows as $row) {
        $nome = trim(strval($row["comissaoPadrao"] ?? ""));
        if ($nome != "") {
            $nomes[] = $nome;
        }
    }
    return $nomes;
}

// Texto com os nomes das comissoes de uma pessoa, separados por ponto e virgula
function comissoesDaPessoaTexto($idPessoa, $separador = "; ")
{
    return implode($separador, comissoesDaPessoa($idPessoa));
}

// Proveniencia da ata registrada no cadastro do beneficio (vazio se a coluna ainda nao existir)
function provenienciaAtaDoBeneficio($idGeral)
{
    $idGeral = intval($idGeral);
    if ($idGeral <= 0) {
        return "";
    }
    try {
        return trim(strval(ExecuteScalar("select provenienciaAta from p_be_beneficio where idGeral = " . $idGeral)));
    } catch (\Throwable $e) {
        return "";
    }
}

// Configuracoes do site guardadas na tabela p_ge_config (chave/valor)
function configSiteTabela()
{
    ExecuteStatement("CREATE TABLE IF NOT EXISTS `p_ge_config` (`chave` VARCHAR(60) NOT NULL, `valor` TEXT NULL, `atualizadoEm` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, PRIMARY KEY (`chave`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

function configSiteLer($chave, $padrao = "")
{
    try {
        $valor = ExecuteScalar("select valor from p_ge_config where chave = " . QuotedValue($chave, DATATYPE_STRING));
        $valor = trim(strval($valor));
        return $valor !== "" ? $valor : $padrao;
    } catch (\Throwable $e) {
        return $padrao;
    }
}

function configSiteGravar($chave, $valor)
{
    configSiteTabela();
    ExecuteStatement("INSERT INTO `p_ge_config` (`chave`, `valor`) VALUES (" . QuotedValue($chave, DATATYPE_STRING) . ", " . QuotedValue($valor, DATATYPE_STRING) . ") ON DUPLICATE KEY UPDATE `valor` = VALUES(`valor`)");
}

function emailContatoDestino()
{
    return configSiteLer("contato.destino", "mast@ecj.com.br");
}

function emailContatoCopia()
{
    $copia = configSiteLer("contato.copia", "suporte-prosopon@mast.br");
    return $copia == "-" ? "" : $copia;
}

// Endereco do PDF da ata no Zenith: usa o arquivo cadastrado na ata e, na falta dele,
// mantem o padrao historico CNPq.T.1.2.002_<ano>.pdf
function arquivoZenithDaAta($idAta, $ano)
{
    $idAta = intval($idAta);
    $arquivo = "";
    if ($idAta > 0) {
        try {
            $arquivo = trim(strval(ExecuteScalar("select arquivoZenith from p_be_ata where IDnumeroAta = " . $idAta)));
        } catch (\Throwable $e) {
            $arquivo = "";
        }
    }
    if ($arquivo == "") {
        $arquivo = "CNPq.T.1.2.002_" . intval($ano) . ".pdf";
    }
    if (preg_match('#^https?://#i', $arquivo)) {
        return $arquivo;
    }
    return "http://zenith.mast.br/MAST_DOC/TEXTUAL/CNPq.T.1.2.002/" . $arquivo;
}
