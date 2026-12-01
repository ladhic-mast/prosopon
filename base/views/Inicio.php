<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Inicio = &$Page;
?>
<?php
$Page->showMessage();
?>
<?
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts - Cabin -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Css Bootstrap 5-->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilo.css" rel="stylesheet">

    <!-- Titulo e imagem do menu superior e aba de navegador-->
    <title>Prosopon</title>
    <link rel="icon" href="img/logo-navegador.png">
</head>
<body>
    
    <!-- Início da navegação do menu superior responsivo-->
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark" style="background-color: #1D78AD;" aria-label="Tenth navbar example">
        <div class="container-fluid">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-superior" aria-controls="menu-superior" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
    
            <div class="collapse navbar-collapse justify-content-md-center" id="menu-superior">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.html">
                            <img src="img/logo_nome.png" width="90px"  alt="logo_nome">
                        </a>
                    </li>
                    <li class="nav-item" >
                        <a class="nav-link" href="index.html">Início</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">Sobre</a>
                        <ul class="dropdown-menu " style="background-color: #1D78AD;">
                            <li><a class="dropdown-item" href="sobre-o-projeto.html">Sobre o projeto</a></li>
                            <li><a class="dropdown-item" href="sobre-o-cnpq.html">Sobre o CNPq</a></li>
                            <li><a class="dropdown-item" href="sobre-a-base.html">Sobre a base</a></li>
                            <li><a class="dropdown-item" href="sobre-prosopografia.html">Sobre prosopografia</a></li>
                            <li><a class="dropdown-item" href="sobre-finep.html">Sobre a Finep</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="estatistica.html">Estatística</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ajuda.html">Ajuda</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Fim da navegação do menu superior responsivo-->

    <!-- Início da Imagem de capa responsiva -->
    <div class="espaco-imagem" id="imagem_capa">
        <img class="mw-100 mh-100" src="img/capa-reduzida.png" alt="Imagem_capa_Prosopon">
    </div>
    <!-- Início da Imagem de capa responsiva -->

    <!-- Início conteúdos principais-->
    <div class="container-fluid" id="conteudo-principal-home">
        <!--Início linha base para colunas-->
        <div class="row">

            <!--Início coluna lateral esquerda -->
            <div id="lateral-esquerda" class="col-sm-2 homepage-left-col">
                <!--Titulo da coluna lateral na pagina inicio -->
                <div class="pesquisa-lateral-inicio">
                    <h5 class="sub-titulo-menu-lateral">Navegue</h5>
                    <p class="barra-entre-links-menu-lateral">
                        <p class="barra-entre-links-menu-lateral">
                            <a class="menu-lateral-home" href="pesquisa.html">Pessoas</a> | 
                            <a class="menu-lateral-home" href="estatistica.html">Estatística</a> 
                        </p>
                    </p>
                </div>

                <!-- Início linha divisória entre navegação e filtro-->
                <li class="border-top my-3" id="divisor-menu-lateral"></li>
                <!-- Fim linha divisória entre navegação e filtro-->

                <!-- Início de sidebar filto-->
                <div class="flex-shrink-0 " style="width: 280px;">
                    <h5 class="sub-titulo-menu-filtro">Filtros</h5>
                  </a>
                  <ul class="list-unstyled ps-0">
                    <li class="mb-1">
                      <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#genero-collapse" aria-expanded="false">
                        Gênero
                      </button>
                      <div class="collapse" id="genero-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Feminino</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Masculino</a></li>
                        </ul>
                      </div>
                    </li>
                    <li class="mb-1">
                      <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#area-collapse" aria-expanded="false">
                        Área de conhecimento
                      </button>
                      <div class="collapse" id="area-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Agronomia e Veterinária</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Astronomia, Física e Matemática</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Biologia</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Ciências Biológicas</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Ciências Bio-Médicas</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Ciências Sociais</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Finanças, Intercâmbio e Administração</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Oceanografia</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Química e Geologia</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Tecnologia</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Exército</a></li>
                          <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Energia Atômica</a></li>
                        </ul>
                      </div>
                    </li>
                    <li class="mb-1">
                        <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#beneficios-collapse" aria-expanded="false">
                            Tipo de benefícios
                        </button>
                        <div class="collapse" id="beneficios-collapse">
                            <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                <li class="mb-1">
                                    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#auxilio-collapse" aria-expanded="false">
                                        Auxílio
                                    </button>
                                    <div class="collapse" id="auxilio-collapse">
                                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Aquisição</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Despesa</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Estágio</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Financiamento Evento</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Participação Evento</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Pesquisa</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Publicação</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Viagem</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="mb-1">
                                    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#bolsa-collapse" aria-expanded="false">
                                        Bolsa
                                    </button>
                                    <div class="collapse" id="bolsa-collapse">
                                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Estágio</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Pesquisa</a></li>
                                            <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Pós-Graduação</a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="mb-1">
                                    <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#bolsa-exterior-collapse" aria-expanded="false">
                                        Bolsa Exterior
                                    </button>
                                    <div class="collapse" id="bolsa-exterior-collapse">
                                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="mb-1">
                      <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#instituicao-collapse" aria-expanded="false">
                        Instituição
                      </button>
                      <div class="collapse" id="instituicao-collapse">
                        <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                            <li class="mb-1">
                                <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#regiao-collapse" aria-expanded="false">
                                    Regiões do Brasil
                                </button>
                                <div class="collapse" id="regiao-collapse">
                                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#norte-collapse" aria-expanded="false">
                                                Norte
                                            </button>
                                            <div class="collapse" id="norte-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Acre</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Amazonas</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Amapá</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Pará</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#nordeste-collapse" aria-expanded="false">
                                                Nordeste
                                            </button>
                                            <div class="collapse" id="nordeste-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Alagoas</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Bahia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Ceará</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Maranhão</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Paraíba</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Pernanbuco</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Piauí</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Rio Grande do Norte</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Sergipe</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#centro-oeste-collapse" aria-expanded="false">
                                                Centro-Oeste
                                            </button>
                                            <div class="collapse" id="centro-oeste-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">DF</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">DFBR</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Goiás</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Mato Grosso</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Mato Grosso do Sul</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#sudeste-collapse" aria-expanded="false">
                                                Sudeste
                                            </button>
                                            <div class="collapse" id="sudeste-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">DFRJ</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">São Paulo</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Espírito Santo</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Guanabara</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Minas Gerais</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Rio de Janeiro</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#sul-collapse" aria-expanded="false">
                                                Sul
                                            </button>
                                            <div class="collapse" id="sul-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Raraná</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Rio Grande do Sul</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Santa Catarina</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="mb-1">
                                <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#paises-collapse" aria-expanded="false">
                                    Países internacionais
                                </button>
                                <div class="collapse" id="paises-collapse">
                                    <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#america-do-sul-collapse" aria-expanded="false">
                                                América do Sul
                                            </button>
                                            <div class="collapse" id="america-do-sul-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Argentina</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Bolívia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Chile</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Colômbia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Equador</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Guiana</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Paraguai</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Peru</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Uruguai</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Venezuela</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#america-do-norte-collapse" aria-expanded="false">
                                                América do Norte
                                            </button>
                                            <div class="collapse" id="america-do-norte-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Canadá</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Estados Unidos</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">México</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Porto Rico</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#america-central-collapse" aria-expanded="false">
                                                América Central
                                            </button>
                                            <div class="collapse" id="america-central-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Barbados</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Costa Rica</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Cuba</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Guatemala</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Jamaica</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Panamá</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Trinidad e Tobago</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#europa-collapse" aria-expanded="false">
                                                Europa
                                            </button>
                                            <div class="collapse" id="europa-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Alemanha</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Áustria</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Bélgica</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Dinamarca</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Escócia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Espanha</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">França</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">GB</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Holanda</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Hungria</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Inglaterra</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Irlanda</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Itália</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Iugoslávia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Lituânia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Noruega</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Nova Zelândia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Polônia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Portugal</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Reino Unido</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">República Tcheca</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Rússia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Suécia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Suiça</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Ucrânia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">União das Repúblicas Socialistas Soviéticas</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#africa-collapse" aria-expanded="false">
                                                África
                                            </button>
                                            <div class="collapse" id="africa-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">África do Sul</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Angola</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Argélia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Congo</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Egito</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Madagascar</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Maurício</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Nigéria</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#asia-collapse" aria-expanded="false">
                                                Ásia
                                            </button>
                                            <div class="collapse" id="asia-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Índia</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Israel</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Japão</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Líbano</a></li>
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Singapura</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="mb-1">
                                            <button class="btn btn-toggle d-inline-flex align-items-center rounded border-0 collapsed" data-bs-toggle="collapse" data-bs-target="#oceania-collapse" aria-expanded="false">
                                                Oceania
                                            </button>
                                            <div class="collapse" id="oceania-collapse">
                                                <ul class="btn-toggle-nav list-unstyled fw-normal pb-1">
                                                    <li><a href="#" class="link-light d-inline-flex text-decoration-none rounded">Austrália</a></li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                      </div>
                      
                    </li>
                  </ul>
                </div>
                <!-- Fim de sidebar filto-->
            </div>
            <!--Fim coluna lateral-->
            <!--Início colunas centro-direito-->
            <div class="col-sm-10 homepage-right-col" id="centro-direito">
                <!--Inicio conteúdos -->
                <div>
                    <!--Início Iframe-->
                    <section>
                    <div>
                        <iframe id='ifprosopon' src='http://prosopon.tmp.br/prejainabrean/ppevpessoajaina1list' height="900px" 
                        width="100%" title="Prosopon"></iframe>
                    </div>
                    </section>
                    <!--Fim Iframe-->
                </div>
                <!--Fim conteúdos -->
            </div>
            <!--Fim colunas centro direito-->
        </div>
         <!--Fim da linha base para colunas-->
    </div>
    <!--Fim conteúdos principais-->

      <!-- Início do Rodapé -->
      <footer id="rodape" style="background: black;">
        <div class="div" id="container-fluid">
                <div class="col-12 col-md-6 footer-column" id="espaco-rodape-conteudos">
                    <h3 class="h3-patrocinadores">Patrocinadores</h3>
                    <p>Para saber mais sobre nossos patrocinadores, clique nas imagens a baixo</p>
                            <a href="https://www.gov.br/cnpq/pt-br" style="text-decoration: none;">
                                <img src="img/logo_cnpq.png" width="90px">
                            </a>
                            <a href="http://www.mast.br/museu/" class="logo-patrocinadores">
                                <img src="img/logo_mast.png" width="90px">
                            </a>
                            <a href="http://www.finep.gov.br/" class="logo-patrocinadores">
                                <img src="img/logo_finep.png" width="90px">
                            </a>
                </div>
                <div class="col-12 col-md-6 footer-column" id="espaco-rodape-conteudos">
                   
                </div>
            <div id="rodape">
                <h6 class="texto_rodape">Copyright (c) 2022</h6>
                <h6 class="texto_rodape">Todos os direitos reservados</h6>
            </div> 
        </div>
      </footer>
      <!-- Fim do Rodapé -->

    <!-- JavaScript Bootstrap 5-->
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="sidebars.js"></script>
</body>
</html>

<?= GetDebugMessage() ?>
