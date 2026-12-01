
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
<?php
// Comissões disponíveis para o filtro (lidas do banco da aplicação)
$comissoesFiltro = [];
try {
    require_once __DIR__ . "/base/src/userfn.php";
    $info = ["host" => "localhost", "user" => "", "pass" => "", "db" => "", "port" => 3306];
    $sessaoAntes = $_SESSION ?? null;
    @\PHPMaker2022\prosoponFNew\Database_Connecting($info);
    if ($sessaoAntes === null) {
        unset($_SESSION["CONEXAO"]);
    } else {
        $_SESSION = $sessaoAntes;
    }
    $pdo = new PDO(
        "mysql:host=" . $info["host"] . ";port=" . ($info["port"] ?? 3306) . ";dbname=" . $info["db"] . ";charset=utf8mb4",
        strval($info["user"]),
        strval($info["pass"]),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $comissoesFiltro = $pdo->query("select idComissaoPadrao, comissaoPadrao from p_be_comissao_padrao order by comissaoPadrao")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $comissoesFiltro = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prosopon</title>

<!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-P6P3T6KV');</script>
<!-- End Google Tag Manager -->

<!-- Fontes utilizadas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Source+Sans+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap" rel="stylesheet">


<!-- Links CSS -->
    <link href="css/estilo.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">

<!-- Link Java Script de pesquisa -->
    <script src="js/funcoes.js?v=<?php echo filemtime(__DIR__ . "/js/funcoes.js"); ?>"></script>

</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P6P3T6KV" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
  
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
                      <li ><a class="dropdown-item" href="sobre-equipe.html">A EQUIPE</a></li>
                      <li ><a class="dropdown-item" href="sobre-direitos-de-uso.html">DIREITOS DE USO E COMO CITAR</a></li>
                  </ul>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="margin-left: 10px; cursor:pointer;">PRODUTOS</a>
                <ul class="dropdown-menu" id="links-dropdown" >
                  <li><a class="dropdown-item" href="biografias.php">BIOGRAFIAS</a></li>
                  <li class="nav-item active"><a class="dropdown-item" href="pesquisa.php">CIENTISTAS</a></li>
                  <li><a class="dropdown-item" href="estatistica.php">ESTATÍSTICAS</a></li>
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

<!-- Início Banner titulo da página -->
<div class="container-fluid banner" >
    <h2 id="texto-banner">Base Prosopográfica de Cientistas no Brasil CNPq 1951 - 1973</h2>
</div>
<!-- Fim Banner titulo da página -->

<!-- Início tela de pesquisa -->
<section id="pesquisa">
    <div class="row" id="box-filtro-tabela">
      <div class="col-md-2" id="filtro-lateral">
          <p class="titulo-filtro">FILTRAR POR:</p>
          <div class="form-check" id="check-box">
            <input class="form-check-input" type="radio" name="radioGenero" value="F" id="checkBoxGeneroF" onclick="trataGenero(this,'F','x_sexo=¨F¨');">
            <label class="form-check-label" for="checkBoxGeneroF">
              Feminino
            </label>
          </div>
          <div class="form-check" id="check-box" >
            <input class="form-check-input" type="radio" name="radioGenero" value="M" id="checkBoxGeneroM" onclick="trataGenero(this,'M','x_sexo=¨M¨');">
            <label class="form-check-label" for="checkBoxGeneroM">
              Masculino
            </label>
          </div>
        <div class="lista-de-selecao">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;" id="letra" onchange="capturaLetra(this);">
              <option selected>Letra inicial</option>
              <option value="w_pessoaInicia¨A¨">A</option>
              <option value="w_pessoaInicia¨B¨">B</option>
              <option value="w_pessoaInicia¨C¨">C</option>
              <option value="w_pessoaInicia¨D¨">D</option>
              <option value="w_pessoaInicia¨E¨">E</option>
              <option value="w_pessoaInicia¨F¨">F</option>
              <option value="w_pessoaInicia¨G¨">G</option>
              <option value="w_pessoaInicia¨H¨">H</option>
              <option value="w_pessoaInicia¨I¨">I</option>
              <option value="w_pessoaInicia¨J¨">J</option>
              <option value="w_pessoaInicia¨K¨">K</option>
              <option value="w_pessoaInicia¨L¨">L</option>
              <option value="w_pessoaInicia¨M¨">M</option>
              <option value="w_pessoaInicia¨N¨">N</option>
              <option value="w_pessoaInicia¨O¨">O</option>
              <option value="w_pessoaInicia¨P¨">P</option>
              <option value="w_pessoaInicia¨Q¨">Q</option>
              <option value="w_pessoaInicia¨R¨">R</option>
              <option value="w_pessoaInicia¨S¨">S</option>
              <option value="w_pessoaInicia¨T¨">T</option>
              <option value="w_pessoaInicia¨U¨">U</option>
              <option value="w_pessoaInicia¨V¨">V</option>
              <option value="w_pessoaInicia¨W¨">W</option>
              <option value="w_pessoaInicia¨X¨">X</option>
              <option value="w_pessoaInicia¨Y¨">Y</option>
              <option value="w_pessoaInicia¨Z¨">Z</option>
            </select>
          </div>
        </div>
        <div class="lista-de-selecao-area-conhecimento">
          <div class="seletores">
            <select class="form-select" aria-label="Comissão" style="width: 90%;" id="comissao" onchange="capturaComissao(this);">
              <option selected value="">Comissão</option>
<?php foreach ($comissoesFiltro as $comissaoFiltro) { ?>
              <option value="comissao=<?= intval($comissaoFiltro["idComissaoPadrao"]) ?>"><?= htmlspecialchars(strval($comissaoFiltro["comissaoPadrao"]), ENT_QUOTES, "UTF-8") ?></option>
<?php } ?>
            </select>
          </div>
        </div>
        <div class="lista-de-selecao-tipo-deliberacao">
          <div class="seletores">
            <select class="form-select" aria-label="Tipo de deliberação" style="width: 90%;" id="deliberacao" onchange="capturaDeliberacao(this);">
              <option selected value="">Tipo de deliberação</option>
              <option value="deliberacao=31">Aprovado</option>
              <option value="deliberacao=33">Indeferido</option>
              <option value="deliberacao=32">Cancelado</option>
              <option value="deliberacao=30">Adiado</option>
            </select>
          </div>
        </div>
        <p class="titulos-filtro">TIPOS DE BENEFICIO:</p>
        <div class="form-check" id="check-box">
          <input class="form-check-input" type="checkbox" value="" id="checkboxAuxilio" onclick="trataAuxilio(this,'y_IDbenefTipo=34');">
          <label class="form-check-label" for="flexCheckDefault">
            Auxílio
          </label>
        </div>
        <div class="lista-de-selecao-tipo-beneficio">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;" id="tipo" onchange="capturaTipoBeneficio(this);">
              <option selected>Bolsa</option>
              <option value="y_IDbenefBolsaCategoria=37 OR IDbenefBolsaNivel=45">Estágio/iniciação científica</option>
              <option value="y_IDbenefBolsaCategoria=38 OR NOT IDbenefAuxilioCategoria=0">Pesquisa</option>
              <option value="y_IDbenefBolsaCategoria=39 OR IDbenefTipo=36">Pós-Graduação</option>
            </select>
          </div>
        </div>
        <p class="titulos-filtro">INSTITUIÇÃO/LOCAL:</p>
        <div class="lista-de-selecao-estados">
          <div class="seletores">
            <select class="form-select" aria-label="Default select example" style="width: 90%;" id="estado" onchange="capturaEstado(this);">
              <option selected>Estados do Brasil</option>
              <option value="z_nmLocal=¨AL¨">Alagoas</option>
              <option value="z_nmLocal=¨AP¨">Amapá</option>
              <option value="z_nmLocal=¨AM¨">Amazonas</option>
              <option value="z_nmLocal=¨BA¨">Bahia</option>
              <option value="z_nmLocal=¨CE¨">Ceará</option>
              <option value="z_nmLocal=¨DF¨">Distrito Federal (DF)</option>
              <option value="z_nmLocal=¨ES¨">Espirito Santo</option>
              <option value="z_nmLocal=¨GO¨">Goiás</option>
              <option value="z_nmLocal=¨MA¨">Maranhão</option>
              <option value="z_nmLocal=¨MT¨">Mato Grosso</option>
              <option value="z_nmLocal=¨MS¨">Mato Grosso do Sul</option>
              <option value="z_nmLocal=¨MG¨">Minas Gerais</option>
              <option value="z_nmLocal=¨PA¨">Pará</option>
              <option value="z_nmLocal=¨PB¨">Paraíba</option>
              <option value="z_nmLocal=¨PR¨">Paraná</option>
              <option value="z_nmLocal=¨PE¨">Pernanbuco</option>
              <option value="z_nmLocal=¨PI¨">Piauí</option>
              <option value="z_nmLocal=¨RJ¨">Rio de Janeiro</option>
              <option value="z_nmLocal=¨RN¨">Rio Grande do Norte</option>
              <option value="z_nmLocal=¨RS¨">Rio Grande do Sul</option>
              <option value="z_nmLocal=¨RO¨">Rondônia</option>
              <option value="z_nmLocal=¨RR¨">Roraima</option>
              <option value="z_nmLocal=¨SC¨">Santa Catarina</option>
              <option value="z_nmLocal=¨SP¨">São Paulo</option>
              <option value="z_nmLocal=¨SE¨">Sergipe</option>
              <option value="z_nmLocal=¨TO¨">Tocantins</option>
            </select>
          </div>
        </div>
        <div class="seletores">
          <div class="lista-de-selecao-paises">
            <select class="form-select" aria-label="Default select example" style="width: 90%;" id="pais" onchange="capturaPais(this);">
              <option selected>Outros países</option>
              <option value="z_nmLocal=¨Argentina¨">Argentina</option>
              <option value="z_nmLocal=¨Uruguai¨">Uruguai</option>
              <option value="z_nmLocal=¨Canadá¨">Canadá</option>
              <option value="z_nmLocal=¨Estados Unidos¨">Estados Unidos</option>
              <option value="z_nmLocal=¨México¨">México</option>
              <option value="z_nmLocal=¨Jamaica¨">Jamaica</option>
              <option value="z_nmLocal=¨Alemanha¨">Alemanha</option>
              <option value="z_nmLocal=¨Bélgica¨">Bélgica</option>
              <option value="z_nmLocal=¨Escócia¨">Escócia</option>
              <option value="z_nmLocal=¨Espanha¨">Espanha</option>
              <option value="z_nmLocal=¨França¨">França</option>
              <option value="z_nmLocal=¨Inglaterra¨">Inglaterra</option>
              <option value="z_nmLocal=¨Itália¨">Itália</option>
              <option value="z_nmLocal=¨Portugal¨">Portugal</option>
              <option value="z_nmLocal=¨África do Sul¨" >África do Sul</option>
              <option value="z_nmLocal=¨Índia¨">Índia</option>
              <option value="z_nmLocal=¨Austrália¨" >Austrália</option>
            </select>
          </div>
        <div class="botao-filtro">
          <a class="btn btn-primary" id="botao-limpa-filtro" onclick="troca('base/ppevpessoainfolist?cmd=reset');" href="pesquisa.php" role="button">Limpar</a>
          <button class="btn btn-outline-secondary" type="button" onclick="copiarLinkBusca(this);" title="Copiar o endereço desta busca para compartilhar">Link permanente desta busca</button>
        </div>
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
</body>
</html>