# Prosopon

Sistema de Informação Prosopon: base prosopográfica de cientistas brasileiros, construída a partir
das solicitações de bolsas e auxílios apresentadas ao Conselho Nacional de Pesquisas (CNPq) entre
1951 e 1973, registradas nas atas e anais do Conselho Deliberativo do CNPq (acervo histórico sob a
guarda do MAST).

Realização: Museu de Astronomia e Ciências Afins (MAST), com o LADHIC.

Autoria: Juliana Marques da Silva (ORCID 0000-0002-1637-8505) e Alfredo Tolmasquim
(ORCID 0000-0001-5970-502X).

Site em produção: https://prosopon.mast.br

## O que há neste repositório

| Pasta ou arquivo | Conteúdo |
|---|---|
| `index.html`, `sobre-*.html`, `contato.html`, `mensagem-enviada.html` | Páginas públicas do site |
| `pesquisa.php`, `biografias.php`, `estatistica.php` | Páginas públicas de consulta (usam o banco) |
| `css/`, `js/`, `img/` | Recursos do site público |
| `base/` | Painel administrativo (PHP, gerado com PHPMaker 2022, com ajustes manuais) |
| `base/src/segredos.exemplo.php` | Modelo do arquivo de credenciais (sem valores) |
| `admin/` | Redireciona para `base/admin` |
| `docs/` | Documentação (ver abaixo) |
| `docs/banco/` | Scripts de geração do pacote de dados para o Zenodo (`gerar-dump-zenodo.php` e `PacoteZenodo.php`) |

Não fazem parte do repositório, por segurança: `base/src/segredos.php` (senhas e chaves),
`base/vendor/`, `base/node_modules/`, `base/files/`, `base/upload/` (anexos) e os dumps do banco.

## Documentação

- [`docs/01-historico-das-entregas.md`](docs/01-historico-das-entregas.md): histórico das entregas, com
  o que foi conferido e o que ficou pendente.
- [`docs/02-manual-do-usuario.md`](docs/02-manual-do-usuario.md): manual do usuário (site público e
  painel administrativo).
- [`docs/03-manual-de-administracao.md`](docs/03-manual-de-administracao.md): manual de administração
  (usuários, permissões, configurações, backup, restauração e publicação).
- [`docs/DOCUMENTACAO-ENTREGA-03.md`](docs/DOCUMENTACAO-ENTREGA-03.md): o que foi feito na Entrega 03 e
  o que está pendente.
- [`docs/VERSIONAMENTO.md`](docs/VERSIONAMENTO.md): versionamento, credenciais, rotina de entregas e os
  repositórios público e privado.
- [`docs/PUBLICACAO-GITHUB-ZENODO.md`](docs/PUBLICACAO-GITHUB-ZENODO.md): passo a passo para publicar no
  GitHub e no Zenodo e obter o DOI.

## Requisitos

- Apache com `mod_rewrite` e PHP 8.1 (versão usada em produção, com a extensão MySQL)
- MySQL 8 (banco `prosoponf`)
- Composer, para instalar as dependências PHP em `base/vendor/` (PHPMailer e demais bibliotecas
  do PHPMaker)

## Instalação resumida

1. Copiar o código para o servidor web (por exemplo `/var/www/html`).
2. Instalar as dependências em `base/` com `composer install` (há `base/composer.json`).
3. Copiar `base/src/segredos.exemplo.php` para `base/src/segredos.php` e preencher os valores
   (banco, administrador, API, SMTP). Esse arquivo nunca deve ser versionado.
4. Restaurar a estrutura e os dados do banco (o pacote de dados é publicado à parte, no Zenodo; ver
   `docs/PUBLICACAO-GITHUB-ZENODO.md`).
5. Ajustar o acesso ao banco em `base/src/config.production.php` e habilitar HTTPS.
6. O e-mail de destino do formulário de contato é configurado no painel, em Admin.

## Como citar

Texto de citação e DOI: ver [`CITATION.cff`](CITATION.cff). DOI no Zenodo:

[![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25362711.svg)](https://doi.org/10.5281/zenodo.25362711)

- DOI de todas as versões (use para citar o projeto em geral): https://doi.org/10.5281/zenodo.25362711
- DOI da versão v1.0.1 (atual): https://doi.org/10.5281/zenodo.25390197
- DOI da versão v1.0.0: https://doi.org/10.5281/zenodo.25362712
- DOI do conjunto de dados (registro próprio, tipo Dataset): DOI de todas as versões
  https://doi.org/10.5281/zenodo.25725746; versão v1.0.1 (base de 28/12/2026)
  https://doi.org/10.5281/zenodo.25725747

Citação (v1.0.1):

> Silva, J. M. da, & Tolmasquim, A. (2026). *Prosopon: Sistema de Informação sobre a História Social dos
> Cientistas no Brasil (CNPq 1951-1973)* (Version v1.0.1) [Computer software]. Zenodo.
> https://doi.org/10.5281/zenodo.25390197

Citação do conjunto de dados (v1.0.1):

> Marques da Silva, J., & Tolmasquim, A. (2026). *Prosopon: base de dados prosopográfica de cientistas
> no Brasil – CNPq 1951-1973* (Version v1.0.1) [Data set]. Zenodo.
> https://doi.org/10.5281/zenodo.25725747

## Licença

Conforme a página "Direitos de uso" do portal (texto de 18/12/2026):

- **Dados** (registros de processos, benefícios, pessoas, instituições e localidades, inclusive os dumps
  do banco publicados no Zenodo): Creative Commons CC0 1.0 Universal, arquivo
  [`LICENSE-CC0-1.0.txt`](LICENSE-CC0-1.0.txt), que dispensa condições para o reuso.
- **Textos autorais, biografias, textos de apresentação e documentação da base** (inclusive a pasta
  `docs/`): Creative Commons Atribuição 4.0 Internacional (CC BY 4.0), arquivo
  [`LICENSE-CC-BY-4.0.txt`](LICENSE-CC-BY-4.0.txt), mediante atribuição ao autor e à instituição.
- **Documentos digitalizados** vinculados aos registros: documentos públicos; observar a indicação de
  sua procedência arquivística.
- **Código-fonte:** licença MIT, arquivo [`LICENSE`](LICENSE). Bibliotecas de terceiros em `base/`
  mantêm as próprias licenças.

A base contém dados pessoais de pesquisadores identificados, restritos a documentos públicos e à atuação
profissional, tratados para pesquisa histórica (Lei nº 13.709/2018). Ela não deve ser utilizada para
comprovar vínculo, titulação ou recebimento de recursos.

Como trocar de licença: [`docs/PUBLICACAO-GITHUB-ZENODO.md`](docs/PUBLICACAO-GITHUB-ZENODO.md), seção 3.

## Contato

Formulário em https://prosopon.mast.br/contato.html ou e-mail prosopon@mast.br.
