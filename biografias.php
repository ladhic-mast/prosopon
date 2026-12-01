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
                  <li class="nav-item active"><a class="dropdown-item" href="biografias.php">BIOGRAFIAS</a></li>
                  <li><a class="dropdown-item" href="pesquisa.php">CIENTISTAS</a></li>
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


<!-- Início Banner titulo da página-->
<div class="container-fluid banner">
        <h2 id="texto-banner">Biografias</h2>
</div>
<!-- Fim Banner titulo da página-->


<div class="col-md-12" style="background: #F4F8FF;">
  <!--Início Iframe-->
  <div class="iframe">
    <iframe id='ifbio' src='base/ppevbiografialist' height="850px" width="30%" align="left" 
    title="Biografias" style="background: #F4F8FF; padding-top: 10px; border-bottom: 10px solid #E6E6FA;" ></iframe>
  </div>
  <div class="iframe">  
<!--  
  <iframe id='ifpdf' src='base/files/ROTHSCHILD, Adolfo Max.pdf' height="840px" width="70%" 
    title="Biografias" style="border-top:10px solid #E6E6FA; border-left: 10px solid #E6E6FA; border-right: 10px solid #E6E6FA; border-bottom: 0px;" ></iframe>
-->
<?php
if (isset($_GET["f"])){
	$filepdf=$_GET["f"];
}
else {
	$filepdf="ROTHSCHILD, Adolfo Max.pdf";
}
?>
  <iframe id='ifpdf' src='base/files/<?php echo $filepdf; ?>' height="840px" width="70%" 
    title="Biografias" style="border-top:10px solid #E6E6FA; border-left: 10px solid #E6E6FA; border-right: 10px solid #E6E6FA; border-bottom: 0px;" ></iframe>
  </div>

  <!--Fim Iframe-->
</div>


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