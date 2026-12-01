<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$CExibeFiltro = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
echo "<br>Exibe filtro";
$regiao="";
$uf="";
$id=0;
if (isset($_GET["opcao"])){
	$atomo=explode(";",$_GET["opcao"] . ";");
	$regiao=$atomo[0];
	$uf=$atomo[1];
	$id=$atomo[2];
}

?>
<script>
function mostraEsconde(rotulo) {
	var elemento = "regiao_" + rotulo;
	//alert(elemento);
	var x = document.getElementById(elemento);
	if (x.style.display === "none") {
		x.style.display = "block";
	} else {
		x.style.display = "none";
	}
}
function exibeInstituicao(str) {
  if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  }
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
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
#regiao_América do Sul{display:none;}
#regiao_América do Norte{display:none;}
#regiao_América Central{display:none;}
#regiao_Europa{display:none;}
#regiao_África{display:none;}
#regiao_Ásia{display:none;}
#regiao_Oceania{display:none;}
#regiao_Antardida{display:none;}
</style>

<h3>Instituição</h3>
<h4>Regiões do Brasil</h4>
<br><a href='#'>Norte</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Norte");'>mais ...</a>
<div id='regiao_Norte'>
<br><a href='#'>AC</a>
<br><a href='#'>AM</a>
<br><a href='#'>AP</a>
<br><a href='#'>PA</a>
</div>
<br><a href='#'>Nordeste</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Nordeste");'>mais ...</a>
<div id='regiao_Nordeste'>
<br><a href='#'>AL</a>
<br><a href='#'>BA</a>
<br><a href='#'>CE</a>
<br><a href='#'>MA</a>
<br><a href='#'>PB</a>
<br><a href='#'>PE</a>
<br><a href='#'>PI</a>
<br><a href='#'>RN</a>
<br><a href='#'>SE</a>
</div>
<br><a href='#'>Centro-Oeste</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Centro-Oeste");'>mais ...</a>
<div id='regiao_Centro-Oeste'>
<br><a href='#'>DF</a>
<br><a href='#'>DFBR</a>
<br><a href='#'>GO</a>
<br><a href='#'>MS</a>
<br><a href='#'>MT</a>
</div>

<br><a href='#'>Sudeste</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Sudeste");'>mais ...</a>
<div id="txtHint"><b>Person info will be listed here.</b></div>
		
<div id='regiao_Sudeste'>
<br><a href='#'>DFRJ</a>
<br><a href='#'>ES</a>
<br><a href='#'>GB</a>
<br><a href='#'>MG</a>
<br><a href='#'>RJ</a>
<br><a href='#' onclick='exibeInstituicao("Sudeste;SP;84");'>SP</a>
</div>
<br><a href='#'>Sul</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Sul");'>mais ...</a>
<div id='regiao_Sul'>
<br><a href='#'>PR</a>
<br><a href='#'>RS</a>
<br><a href='#'>SC</a>
</div>
</div>
<h4>Países estrangeiros</h4>
<br><a href='#'>América do Sul</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("América do Sul");'>mais ...</a>
<div id='regiao_América do Sul'>
<br><a href='#'>Argentina</a>
<br><a href='#'>Bolívia</a>
<br><a href='#'>Chile</a>
<br><a href='#'>Colômbia</a>
<br><a href='#'>Equador</a>
<br><a href='#'>Guiana</a>
<br><a href='#'>Paraguai</a>
<br><a href='#'>Perú</a>
<br><a href='#'>Uruguai</a>
<br><a href='#'>Venezuela</a>
</div>
<br><a href='#'>América do Norte</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("América do Norte");'>mais ...</a>
<div id='regiao_América do Norte'>
<br><a href='#'>Canadá</a>
<br><a href='#'>Estados Unidos</a>
<br><a href='#'>México</a>
<br><a href='#'>Porto Rico</a>
</div>
<br><a href='#'>América Central</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("América Central");'>mais ...</a>
<div id='regiao_América Central'>
<br><a href='#'>Barbados</a>
<br><a href='#'>Costa Rica</a>
<br><a href='#'>Cuba</a>
<br><a href='#'>Guatemala</a>
<br><a href='#'>Jamaica</a>
<br><a href='#'>Panamá</a>
<br><a href='#'>Trinidad e Tobago</a>
</div>
<br><a href='#'>Europa</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Europa");'>mais ...</a>
<div id='regiao_Europa'>
<br><a href='#'>Alemanha</a>
<br><a href='#'>Áustria</a>
<br><a href='#'>Bélgica</a>
<br><a href='#'>Dinamarca</a>
<br><a href='#'>Escócia</a>
<br><a href='#'>Espanha</a>
<br><a href='#'>França</a>
<br><a href='#'>GB</a>
<br><a href='#'>Holanda</a>
<br><a href='#'>Hungria</a>
<br><a href='#'>Inglaterra</a>
<br><a href='#'>Irlanda</a>
<br><a href='#'>Itália</a>
<br><a href='#'>Iugoslávia</a>
<br><a href='#'>Lituânia</a>
<br><a href='#'>Noruega</a>
<br><a href='#'>Nova Zelândia</a>
<br><a href='#'>Polônia</a>
<br><a href='#'>Portugal</a>
<br><a href='#'>Reino Unido</a>
<br><a href='#'>República Tcheca</a>
<br><a href='#'>Rússia</a>
<br><a href='#'>Suécia</a>
<br><a href='#'>Suiça</a>
<br><a href='#'>Ucrânia</a>
<br><a href='#'>União das Repúblicas Socialistas Soviéticas</a>
</div>
<br><a href='#'>África</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("África");'>mais ...</a>
<div id='regiao_África'>
<br><a href='#'>África do Sul</a>
<br><a href='#'>Angola</a>
<br><a href='#'>Argélia</a>
<br><a href='#'>Congo</a>
<br><a href='#'>Egito</a>
<br><a href='#'>Madagascar</a>
<br><a href='#'>Maurício</a>
<br><a href='#'>Nigéria</a>
</div>
<br><a href='#'>Ásia</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Ásia");'>mais ...</a>
<div id='regiao_Ásia'>
<br><a href='#'>Índia</a>
<br><a href='#'>Israel</a>
<br><a href='#'>Japão</a>
<br><a href='#'>Líbano</a>
<br><a href='#'>Singapura</a>
</div>
<br><a href='#'>Oceania</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Oceania");'>mais ...</a>
<div id='regiao_Oceania'>
<br><a href='#'>Austrália</a>
</div>
<br><a href='#'>Antardida</a>&nbsp;&nbsp;<a href='#' onclick='mostraEsconde("Antardida");'>mais ...</a>
<div id='regiao_Antardida'>
</div>
</div>
</div>;


<?= GetDebugMessage() ?>
