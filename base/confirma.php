<?php
$opcao="";
$link="";
if(isset($_GET["link"])){
	$link=$_GET["link"];
	if ($link== "atualizabd"){
		$_SESSION["CONF_URL"]="atualizabd";
		$_SESSION["CONF_MENS"]="As tabelas p_ge_pein e p_pe_institut serão trucadas e atualizadas.Confirma?";
	}
	elseif ($link== "XXXX"){
		$_SESSION["CONF_URL"]="c_importa.php?acao=importar";
		$_SESSION["CONF_MENS"]="Confirma a atualizar a lista de arquivos e pastas do Dropbox?";
	}
	if(isset($_GET["opcao"])){
		$opcao=$_GET["opcao"];
		if ($opcao=="go"){
			header("Location: " .  $_GET["link"]);
			exit();
		}
	}
}
?>
<HTML>
<HEAD>
<TITLE>Confirma</TITLE>
<script type="text/javascript">

function confirma(){
	var txt;
	var r = confirm("<?PHP echo $_SESSION["CONF_MENS"]; ?>");
	if (r == true) {
		window.location.assign("confirma.php?link=<?php echo $_SESSION["CONF_URL"]; ?>&opcao=go");

	} else {
		 window.history.back();
	}
}
</script>
</head>
<BODY onload='confirma();'>
</BODY>
</HTML>
