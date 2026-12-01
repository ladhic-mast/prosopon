
<?php
$bioId=0;
    session_start();
// checa se vem das biografias
if (isset($_SESSION["FROMBIO"])){
	if($_SESSION["FROMBIO"]=="1"){
		if (isset($_GET["id"])){
			$bioId=$_GET["id"];
			$_SESSION["FROMBIO"]="0";
			$_SESSION["LAST_QUERY"]="";
		
		}
		
	}
}

?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prosopon</title>

<!-- Fontes utilizadas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Source+Sans+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap" rel="stylesheet">


<!-- Links CSS -->
    <link href="css/estilo.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">


</head>
<body>
  
<!-- Início da navegação do menu superior responsivo-->
<nav class="navbar navbar-expand-lg" id="menu-topo" aria-label="Tenth navbar example">
  <div class="container-fluid" id="navegacao-site">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-superior" aria-controls="menu-superior" aria-expanded="false" aria-label="Toggle navigation" style="margin-left: 10px;">
      <span class="navbar-toggler-icon"></span>
    </button>


      <div class="collapse navbar-collapse justify-content-md-center" id="menu-superior">
          <ul class="navbar-nav" id="links-menu">
            <li style="margin-left: 30px; margin-right: 30px; padding-top: 5px; padding-bottom: 10px;"><a href="index.html"><img src="img/prosopon.svg" width="190.3px" ></a>
            </li>
              <li class="nav-item" >
                  <a class="nav-link" href="index.html" style="margin-left: 10px;">INÍCIO</a>
              </li>
              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="margin-left: 10px; cursor:pointer;" >SOBRE</a>
                  <ul class="dropdown-menu" id="links-dropdown" >
                      <li><a class="dropdown-item" href="sobre-o-projeto.html">O PROJETO</a></li>
                      <li ><a class="dropdown-item"  href="sobre-o-cnpq.html">O CNPq</a></li>
                      <li ><a class="dropdown-item" href="sobre-a-base.html">A BASE</a></li>
                  </ul>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="margin-left: 10px; cursor:pointer;">PRODUTOS</a>
                <ul class="dropdown-menu" id="links-dropdown" >
                  <li><a class="dropdown-item" style="text-align: center;" href="biografias.php">BIOGRAFIAS</a></li>
                  <li><a class="dropdown-item" style="text-align: center;" href="estatistica.php">ESTATÍSTICAS</a></li>
                </ul>
              </li>
              <li class="nav-item" >
                <a class="nav-link" href="contato.html" style="margin-left: 10px; ">CONTATO</a>
                </li>
              </li>
          </ul>
      </div>
  </div>
</nav>
<!-- Fim da navegação do menu superior responsivo-->

<!-- Início banner -->
<div class="container-fluid banner" >
    <h2 id="texto-banner">Base Prosopográfica de Cientistas e Instituições no Brasil CNPq 1951 - 1973</h2>
</div>
<!-- Fim banner -->

<!-- Início tela de pesquisa -->
<section id="pesquisa">
    <div class="row" id="box-filtro-tabela">
      <div class="col-md-2" id="filtro-lateral">
          <p class="titulo-filtro">FILTRAR POR:</p>
          <div class="form-check" id="check-box">
            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" onclick="trocaQuery('x_sexo=¨F¨');">
            <label class="form-check-label" for="flexCheckDefault">
              Feminino
            </label>
          </div>
          <div class="form-check" id="check-box" onclick="trocaQuery('x_sexo=¨M¨');">
            <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
            <label class="form-check-label" for="flexCheckDefault">
              Masculino
            </label>
          </div>
        <div class="lista-de-selecao">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;">
              <option selected>Letra inicial</option>
              <option value="A" onclick="trocaQuery('w_pessoaInicia¨A¨')"¨>A</option>
              <option value="B" onclick="trocaQuery('w_pessoaInicia¨B¨')"¨>B</option>
              <option value="C" onclick="trocaQuery('w_pessoaInicia¨C¨')"¨>C</option>
              <option value="D" onclick="trocaQuery('w_pessoaInicia¨D¨')"¨>D</option>
              <option value="E" onclick="trocaQuery('w_pessoaInicia¨E¨')"¨>E</option>
              <option value="F" onclick="trocaQuery('w_pessoaInicia¨F¨')"¨>F</option>
              <option value="G" onclick="trocaQuery('w_pessoaInicia¨G¨')"¨>G</option>
              <option value="H" onclick="trocaQuery('w_pessoaInicia¨H¨')"¨>H</option>
              <option value="I" onclick="trocaQuery('w_pessoaInicia¨I¨')"¨>I</option>
              <option value="J" onclick="trocaQuery('w_pessoaInicia¨J¨')"¨>J</option>
              <option value="K" onclick="trocaQuery('w_pessoaInicia¨K¨')"¨>K</option>
              <option value="L" onclick="trocaQuery('w_pessoaInicia¨L¨')"¨>L</option>
              <option value="M" onclick="trocaQuery('w_pessoaInicia¨M¨')"¨>M</option>
              <option value="N" onclick="trocaQuery('w_pessoaInicia¨N¨')"¨>N</option>
              <option value="O" onclick="trocaQuery('w_pessoaInicia¨O¨')"¨>O</option>
              <option value="P" onclick="trocaQuery('w_pessoaInicia¨P¨')"¨>P</option>
              <option value="Q" onclick="trocaQuery('w_pessoaInicia¨Q¨')"¨>Q</option>
              <option value="R" onclick="trocaQuery('w_pessoaInicia¨R¨')"¨>R</option>
              <option value="S" onclick="trocaQuery('w_pessoaInicia¨S¨')"¨>S</option>
              <option value="T" onclick="trocaQuery('w_pessoaInicia¨T¨')"¨>T</option>
              <option value="U" onclick="trocaQuery('w_pessoaInicia¨U¨')"¨>U</option>
              <option value="V" onclick="trocaQuery('w_pessoaInicia¨V¨')"¨>V</option>
              <option value="W" onclick="trocaQuery('w_pessoaInicia¨W¨')"¨>W</option>
              <option value="X" onclick="trocaQuery('w_pessoaInicia¨X¨')"¨>X</option>
              <option value="Y" onclick="trocaQuery('w_pessoaInicia¨Y¨')"¨>Y</option>
              <option value="Z" onclick="trocaQuery('w_pessoaInicia¨Z¨')"¨>Z</option>
            </select>
          </div>
        </div>
        <div class="lista-de-selecao-area-conhecimento">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;">
              <option selected>Área de conhecimento</option>
              <option value="1" onclick="trocaQuery('x_idAreaCon=1');">Agronomia e Veterinária</option>
              <option value="2" onclick="trocaQuery('x_idAreaCon=2');">Astronomia, Física e Matemática</option>
              <option value="3" onclick="trocaQuery('x_idAreaCon=3');">Biologia e ciencias biomédicas</option>
              <option value="4" onclick="trocaQuery('x_idAreaCon=4');">Ciências Sociais</option>
              <option value="5" onclick="trocaQuery('x_idAreaCon=5');">Finanças, Intercâmbio e Administração</option>
              <option value="6" onclick="trocaQuery('x_idAreaCon=6');">Oceanografia</option>
              <option value="7" onclick="trocaQuery('x_idAreaCon=7');">Química e Geologia</option>
              <option value="8" onclick="trocaQuery('x_idAreaCon=8');">Tecnologia</option>
            </select>
          </div>
        </div>
        <p class="titulos-filtro">TIPOS DE BENEFICIO:</p>
        <div class="form-check" id="check-box">
          <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" onclick="trocaQuery('y_IDbenefTipo=34');">
          <label class="form-check-label" for="flexCheckDefault">
            Auxílio
          </label>
        </div>
        <div class="lista-de-selecao-tipo-beneficio">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;">
              <option selected>Bolsa</option>
              <option value="1" onclick="trocaQuery('y_IDbenefBolsaCategoria=37 OR IDbenefBolsaNivel=45 ');">Estágio/iniciação científica</option>
              <option value="2" onclick="trocaQuery('y_IDbenefBolsaCategoria=38 OR NOT IDbenefAuxilioCategoria=0 ');">Pesquisa</option>
              <option value="3" onclick="trocaQuery('y_IDbenefBolsaCategoria=39 OR IDbenefTipo=36 ');">Pós-Graduação</option>
            </select>
          </div>
        </div>
        <p class="titulos-filtro">INSTITUIÇÃO/LOCAL:</p>
        <div class="lista-de-selecao-estados">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;">
              <option selected>Estados do Brasil</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨AL¨');">Alagoas</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨AP¨');">Amapá</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨AM¨');">Amazonas</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨BA¨');">Bahia</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨CE¨');">Ceará</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨DF¨');">Distrito Federal (DF)</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨ES¨');">Espirito Santo</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨GO¨');">Goiás</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨MA¨');">Maranhão</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨MT¨');">Mato Grosso</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨MS¨');">Mato Grosso do Sul</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨MG¨');">Minas Gerais</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨PA¨');">Pará</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨PB¨');">Paraíba</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨PR¨');">Paraná</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨PE¨');">Pernanbuco</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨PI¨');">Piauí</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨RJ¨');">Rio de Janeiro</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨RN¨');">Rio Grande do Norte</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨RS¨');">Rio Grande do Sul</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨RO¨');">Rondônia</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨RR¨');">Roraima</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨SC¨');">Santa Catarina</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨SP¨');">São Paulo</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨SE¨');">Sergipe</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨TO¨');">Tocantins</option>
            </select>
          </div>
        </div>
        <div class="seletores">
          <div class="lista-de-selecao-paises">
            <select class="form-select" aria-label="Default select example" style="width: 90%;">
              <option selected>Outros países</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Argentina¨');">Argentina</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨Uruguai¨');">Uruguai</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨Canadá¨');">Canadá</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Estados Unidos¨');">Estados Unidos</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨México¨');">México</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨Jamaica¨');">Jamaica</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Alemanha¨');">Alemanha</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨Bélgica¨');">Bélgica</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨Escócia¨');">Escócia</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Espanha¨');">Espanha</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨França¨');">França</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨Inglaterra¨');">Inglaterra</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Itália¨');">Itália</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨Portugal¨');">Portugal</option>
              <option value="3" onclick="trocaQuery('z_nmLocal=¨África do Sul¨');">África do Sul</option>
              <option value="1" onclick="trocaQuery('z_nmLocal=¨Índia¨');">Índia</option>
              <option value="2" onclick="trocaQuery('z_nmLocal=¨Austrália¨');">Austrália</option>
            </select>
          </div>
        </div>
        <div class="botao-filtro" style="width: 90%; padding-left: 30px;">
          <button class="btn btn-primary limpa-filtro" id="botao-limpa-filtro">
            <a onclick="troca('base/ppevpessoainfolist?cmd=reset');" href="pesquisa.php">Limpa filtro</a>
          </button>
        </div>
      </div>
      <div class="col-md-10">
        <?php
$src="";
if ($bioId==0){
?>

                        <iframe id='ifprosopon' src='base/ppevpessoainfolist' height="900px" width="100%" align="left" 
                        title="Prosopon" style="border:10px solid #E6E6FA;" ></iframe>
<?php
}
else{ //via biografias
	$src="base/ppevpessoainfolist?x_campoExtra=x_idPessoa=" . $bioId . "&z_campoExtra=LIKE&cmd=search";
?>
                        <iframe id='ifprosopon' src='<?php echo $src; ?>' height="900px" width="100%" align="left" 
                        title="Prosopon" style="border:10px solid #E6E6FA;" ></iframe>
<?php
}
?>
      </div>
    </div>
</section>
<!-- Fim tela de pesquisa -->

<!-- Início do Rodapé -->
<footer>
  <div class="container-fluid">
    <div class="row" id="rodape">
      <div class="col-md-4" id="primeira-coluna-footer">
        <p class="titulos-footer">Realizacão:</p>
          <a href="http://www.mast.br/museu/" target="_blank" class="logo-patrocinadores" title="Museu de Astronomia e Ciências Afins">
            <img src="img/logo_mast.png" width="70px">
          </a>
      </div>
      <div class="col-md-4" id="segunda-coluna-footer">
        <p class="titulos-footer">Financiamento:</p>
          <a href="http://www.finep.gov.br/" target="_blank" class="logo-patrocinadores" title="FINEP">
            <img src="img/logo_finep.png" width="100px" style="margin-top: 10px; margin-bottom: 20px;">
          </a>
      </div>
      <div class="col-md-4" id="terceira-coluna-footer">
        <p class="titulos-footer">Apoio:</p>
          <a href="https://www.gov.br/cnpq/pt-br" target="_blank" class="logo-patrocinadores" title="CNPq" style="text-decoration: none;">
            <img src="img/logo_cnpq.png" width="100px">
          </a>
          <a href="https://www.gov.br/mcti/pt-br" target="_blank" class="logo-patrocinadores" title="Ministério da Ciência, Tecnologia e Inovações">
            <img src="img/mcti.png" width="190px" style="padding-left: 50px;">
          </a>
      </div>
      <div id="assinatura">
        <h6 class="texto-assinatura">Copyright (c) 2022 | Museu de Astronomia e Ciências Afins - MAST </h6> 
      </div>
    </div>
  </div>
</footer>
  <!-- Fim do Rodapé -->

  <!-- JavaScript bootstrap-->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="js/funcoes.js" type="text/javascript"></script>
</body>
</html>