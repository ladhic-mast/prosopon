# Prosopon

Sistema de Informação Prosopon: base prosopográfica de cientistas brasileiros, construída a partir
das solicitações de bolsas e auxílios apresentadas ao Conselho Nacional de Pesquisas (CNPq) entre
1951 e 1973, registradas nas atas e anais do Conselho Deliberativo do CNPq (acervo histórico sob a
guarda do MAST).

Realização: Museu de Astronomia e Ciências Afins (MAST). Laboratório de História da Ciência e
Humanidades Digitais (LADHIC).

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

Não fazem parte do repositório, por segurança: `base/src/segredos.php` (senhas e chaves),
`base/vendor/`, `base/node_modules/`, `base/files/`, `base/upload/` (anexos) e os dumps do banco.

## Documentação

- [`docs/DOCUMENTACAO-ENTREGA-03.md`](docs/DOCUMENTACAO-ENTREGA-03.md): o que foi feito na Entrega 03 e
  o que está pendente.
- [`docs/VERSIONAMENTO.md`](docs/VERSIONAMENTO.md): versionamento, credenciais e rotina de entregas.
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
4. Restaurar a estrutura e os dados do banco (os dumps são publicados à parte, no Zenodo).
5. Ajustar o acesso ao banco em `base/src/config.production.php` e habilitar HTTPS.
6. O e-mail de destino do formulário de contato é configurado no painel, em Admin.

## Como citar

Texto de citação e DOI: ver [`CITATION.cff`](CITATION.cff). O DOI será registrado aqui depois da
primeira publicação no Zenodo:

> DOI: a definir

## Licença

A licença do código e dos dados será definida pelo MAST/LADHIC. Até lá, nenhum arquivo `LICENSE`
foi adicionado e todos os direitos permanecem com os detentores. Ver
[`docs/PUBLICACAO-GITHUB-ZENODO.md`](docs/PUBLICACAO-GITHUB-ZENODO.md), seção "Escolher a licença".

## Contato

Formulário em https://prosopon.mast.br/contato.html ou e-mail prosopon@mast.br.
