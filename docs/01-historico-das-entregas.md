# 1. Histórico das entregas do Prosopon

Projeto Prosopon (MAST) — sistema em `/var/www/html` (PHPMaker 2022, Slim, PHP 8.1, MySQL 8, Apache 2.4).
Site público em HTML/PHP na raiz e painel administrativo em `/var/www/html/base`, banco `prosoponf`.

Este documento registra, em ordem cronológica, tudo o que foi feito no sistema: o objetivo de cada
frente, o que passou a existir ou a valer, onde está no código e no banco, como foi conferido e o que
ficou limitado. Ele descreve o **estado atual** do sistema, não um roteiro de instalação. Os
procedimentos operacionais estão nos demais documentos de `/docs` (ver seção 9 e o quadro do fim).

Data de referência desta consolidação: 28/12/2026.

---

## Aviso importante: regeneração pelo PHPMaker

O projeto `.pmp` do PHPMaker **não está disponível** no servidor. Todo o código descrito aqui foi
escrito à mão sobre os arquivos gerados, e não existe forma de reproduzi-lo pelo gerador.

Consequência prática: **regenerar o projeto no PHPMaker sobrescreve todas as alterações manuais**
descritas neste documento — as validações e a auditoria da Entrega 1, a página Cadastros, o Acervo
digital, os anexos nos formulários, o cadastro de benefício reduzido, os itens da Entrega 03 e as
correções seguintes. O gerador não conhece nenhuma delas.

Por isso o código precisa estar no Git (repositório `ladhic-mast/prosopon`, ramificação `main`) e o
backup do servidor precisa incluir `/var/www/html/.git`. Se em algum momento for necessário regenerar
o projeto, o caminho é comparar o resultado com o histórico do Git e reaplicar as alterações
manualmente, arquivo por arquivo.

---

## Quadro-resumo

| # | Frente | Data | Situação |
|---|---|---|---|
| 1 | Entrega 1 — HTTPS e CRUD seguro (validações, exclusão segura, auditoria) | 14/11/2026 | Instalada e em produção |
| 2 | Página Cadastros (15 abas) | 14/11/2026 | Instalada e em produção |
| 3 | Entrega 2 — Acervo digital de anexos | 14/11/2026 | Instalada e em produção |
| 4 | Correções pós-instalação (botão PDF do processo, HTML no campo Instituição) | 14/11/2026 | Instaladas e em produção |
| 5 | Ajustes de 20/11/2026 e seguintes (anexos, benefício, instituição) | 16/11 a 20/11/2026 | Instalados e em produção |
| 6 | Entrega 03 — requisitos 1 a 10, hash de senhas, versionamento, Zenith | 30/11 a 01/12/2026 | Instalada; itens 9 e 10 parcialmente concluídos |
| 7 | Correções da reunião de 11/12/2026 (itens 7.1 a 7.9) | 11/12/2026 | Instaladas e testadas pelo responsável |
| 8 | Ajustes de 17/12/2026 (contato via Gmail, GTM do MAST) | 17/12/2026 | Instalados |
| 9 | Publicação GitHub e Zenodo | 17 e 18/12/2026 | Concluída (DOI 10.5281/zenodo.25362711) |
| 10 | Pacote de dados para o Zenodo, repositório privado e botão no painel | 28/12/2026 | Pacote gerado, conferido e publicado no Zenodo em registro próprio (DOI de todas as versões 10.5281/zenodo.25725746; versão v1.0.1 10.5281/zenodo.25725747); repositório privado configurado; botão aplicado e testado no painel |

---

## 1. Entrega 1 — HTTPS e CRUD seguro

**Data:** 14/11/2026.
**Objetivo:** impedir gravações inconsistentes nos cadastros, bloquear exclusões que deixariam o banco
inconsistente e passar a registrar quem alterou o quê.

### O que passou a valer

| Regra | Efeito |
|---|---|
| Número de ata duplicado | Recusado, com mensagem que cita o número informado |
| Data da ata ausente, inválida ou futura | Recusada |
| Número da ata não inteiro ou menor que 1 | Recusado |
| Exclusão de ata com processos vinculados | Bloqueada, com a contagem de processos |
| Exclusão de região/continente com localidades | Bloqueada |
| Exclusão do próprio usuário logado | Bloqueada |
| Exclusão do último administrador (`userlevel = -1`) | Bloqueada |
| Inclusão e edição de usuário | Exigem senha; nome com pelo menos 3 caracteres; nível informado; nome de usuário único |
| Auditoria | Ativa em Ata, Processo, Benefício, Pessoa, Instituição, Localidade, Atributo, Comissão, Região e Usuário |

Campos com `HtmlTag = PASSWORD` são mascarados na trilha de auditoria.

### Onde está

| Item | Arquivo / objeto |
|---|---|
| Funções de validação `valorNovo`, `valorData`, `validaAtaDados`, `validaUsuarioDados`, `validaExclusaoUsuario` e a checagem `podeEliminar` (casos `ata` e `regiao`) | `base/src/userfn.php` |
| Validação de ata e bloqueio de exclusão | `base/models/PBeAta.php` |
| Bloqueio de exclusão de região | `base/models/PBeRegiaoContinente.php` |
| Validação e bloqueio de exclusão de usuário, auditoria | `base/models/PGeUsuario.php` |
| Trilha de auditoria | tabela `p_ge_audit` |

### Como foi conferido

- `php -l` sem erros nos quatro arquivos PHP alterados.
- 18 testes das funções de validação (número e data da ata, duplicidade, edição do mesmo registro,
  usuário novo, edição de usuário, exclusão de usuário) aprovados.
- Teste funcional no painel em execução: pendente na ocasião, por depender da instalação.

### Limitações

- `p_be_ata` e `p_be_processo` não têm página de visualização (`View.php`). Sem o PHPMaker, essa página
  teria de ser escrita à mão.
- Permissões por nível conferidas em `base/src/userlevelsettings.php`: nível 1 "Edita" = 367 e nível 2
  "Consulta" = 360.
- Os itens de segurança levantados na mesma frente (exposição da porta do banco, acesso ao phpMyAdmin
  sem restrição de origem, senhas em texto puro, credenciais literais no código, ambiente de
  desenvolvimento ligado em produção) foram documentados e não corrigidos naquele momento; a maior
  parte foi tratada em 01/12/2026 (seção 6).

---

## 2. Página Cadastros (15 abas)

**Data:** 14/11/2026.
**Objetivo:** reunir em uma única tela, com abas, a consulta e a manutenção dos cadastros, sem duplicar
as regras de negócio nem a auditoria.

### O que passou a existir

Página `/cadastros`, com item de menu 900 (menu superior e lateral) e atalho no topo da página Admin.
As abas aparecem em dois grupos e só são exibidas as permitidas ao nível do usuário.

**Tabelas principais**

| Aba | Tabela | Colunas principais |
|---|---|---|
| Atas | `p_be_ata` | Nº da ata, Data, Arquivo no Zenith, quantidade de processos, anexos |
| Processos | `p_be_processo` | Nº do processo, processo pai, anexos |
| Regiões/continentes | `p_be_regiao_continente` | Nome, quantidade de localidades |
| Pessoas | `p_pe_pessoa` | Nome, nome reduzido, sexo, área de conhecimento |
| Instituições | `p_in_instituicao_tree` | Nome, nível, instituição pai |
| Localidades | `p_be_localidade_tree` | Nome, nível, região/continente |
| Benefícios | `p_be_beneficio` | Ano, sequência, ata, processo, comissão |

**Tabelas de apoio e segurança**

| Aba | Tabela |
|---|---|
| Comissões padrão | `p_be_comissao_padrao` |
| Outros atributos | `p_at_atributo` |
| Áreas de conhecimento | `p_pe_area_conhecimento` |
| Instituições superadas | `p_in_superada` |
| Pessoas superadas revertidas | `p_pe_superado_revertido` |
| Lattes validado | `p_pe_lattes_validado` |
| Planilhão | `p_ex_planilha` (somente leitura, sem inclusão, edição ou exclusão) |
| Usuários | `p_ge_usuario` (a senha nunca é exibida) |

Recursos: busca por texto, ordenação por coluna, 25 registros por página, visualização do registro em
cartão ("Ver", com até 50 processos vinculados no caso de uma ata) e botões Novo, Editar e Excluir.

A página é **somente leitura no banco**: nunca executa `INSERT`, `UPDATE` ou `DELETE`. Novo, Editar e
Excluir abrem as páginas originais do PHPMaker (`pbeataadd`, `pbeataedit`, `pbeatadelete` e
equivalentes), de modo que as validações de negócio e a trilha de auditoria continuam sendo aplicadas.
O retorno usa o referer, então após salvar o usuário volta para `/cadastros`.

### Onde está

| Item | Arquivo |
|---|---|
| Controller da página | `base/controllers/CadastrosController.php` |
| Model, definição das 15 entidades e das colunas | `base/models/Cadastros.php` |
| Tela | `base/views/Cadastros.php` |
| Rota `/cadastros` | `base/src/routes.php` |
| Registro no container de dependências | `base/src/definitions.php` |
| Permissões por nível | `base/src/userlevelsettings.php` |
| Item de menu 900 | `base/views/menu.php` |
| Atalho na página Admin | `base/views/Admin.php` |
| Rótulos | `base/lang/portuguese-prosopon.xml` |

### Como foi conferido

- `php -l` em todos os PHP da página e `xmllint --noout` no XML de idioma, sem erro.
- Roteiro de 11 itens no painel (acesso pelo menu e pelo atalho, abas por nível, busca, ordenação,
  paginação, "Ver", Novo, Editar, Excluir, aba Planilhão sem ações, nível 2 sem ações de escrita).
- A contagem de 15 entidades foi reconferida no código em 18/12/2026 (`models/Cadastros.php`).

### Limitações

- A conferência das abas foi estrutural e por roteiro; não há registro de teste visual em navegador
  para todos os itens.
- A página depende das páginas originais do PHPMaker para escrever; se uma delas for regenerada, o
  retorno para `/cadastros` continua funcionando pelo referer, mas as validações precisam ser mantidas.

---

## 3. Entrega 2 — Acervo digital de anexos

**Data:** 14/11/2026.
**Objetivo:** guardar os documentos digitalizados de atas e processos fora da pasta pública do site,
com controle de acesso, nomenclatura padronizada e rastreabilidade.

### O que passou a existir

Página `/acervo` (item 901 no menu) para enviar, consultar, abrir, baixar e excluir anexos de **atas** e
de **processos**. Os arquivos ficam fora de `/var/www/html`:

| Pasta | Conteúdo |
|---|---|
| `/var/lib/prosopon/acervo/atas` | Anexos de atas |
| `/var/lib/prosopon/acervo/processos` | Anexos de processos |
| `/var/lib/prosopon/acervo/lixeira` | Arquivos excluídos, renomeados como `AAAAMMDD-HHMMSS_<nomeArquivo>` |

Pastas com dono `www-data:www-data` e modo `750`; arquivos com modo `0640`. Como nada fica sob
`/var/www/html`, não existe URL direta para um documento: o acesso é sempre por `/acervo`, que confere
a permissão do usuário e resolve o caminho com `realpath`, recusando qualquer arquivo fora da pasta do
tipo.

**Regra de nomes:** `[ata]_[data]_[identificador].<extensão>`, com a data em `AAAA-MM-DD` (ou
`sem-data`), o identificador em slug de até 60 caracteres e sufixo `-2`, `-3` em caso de colisão. O slug
passa acentos para ASCII, fica em minúsculas, troca sequências fora de `[a-z0-9]` por `-`, remove `-`
das pontas e é truncado em 60 caracteres.

| Ata | Data | Tipo | Texto | Arquivo |
|---|---|---|---|---|
| 123 | 1952-04-15 | processo 1234/52 | Parecer | `123_1952-04-15_1234-52-parecer.pdf` |
| 123 | 1952-04-15 | processo 1234/52 | (vazio) | `123_1952-04-15_1234-52.pdf` |
| 45 | sem data | ata | Ata da 3ª sessão | `45_sem-data_ata-da-3-sessao.pdf` |
| 45 | 1960-01-02 | ata | Ata da 3ª sessão (repetida) | `45_1960-01-02_ata-da-3-sessao-2.pdf` |

**Validações e comportamento:** conteúdo real do arquivo conferido pela assinatura, limite por arquivo
lido de `upload_max_filesize`, duplicidade por vínculo, contagem de anexos na exclusão de ata e de
processo. Consulta com filtros por tipo, ata, processo e texto livre, 25 registros por página, "Abrir"
(`inline`, em nova aba) e "Baixar" (`attachment`). A exclusão tira o registro da lista e move o arquivo
para a lixeira.

**Permissões:** nível 1 envia e exclui; nível 2 consulta e baixa; níveis 0 e -2 sem acesso. Anexos de
processo são públicos para consulta; anexos de ata exigem login.

**Auditoria:** `A` (inclusão) e `D` (exclusão) em `p_ge_anexo`, campo `nomeArquivo`.

### Onde está

| Item | Arquivo / objeto |
|---|---|
| Controller | `base/controllers/AcervoController.php` |
| Model (validação, nomes, acesso ao banco, entrega do arquivo) | `base/models/Acervo.php` |
| Tela (filtros, envio, lista, ações) | `base/views/Acervo.php` |
| Rota `/acervo` | `base/src/routes.php` |
| Container de dependências, permissões, menus, Admin, idioma | `base/src/definitions.php`, `base/src/userlevelsettings.php`, `base/views/menu.php`, `base/views/Admin.php`, `base/lang/portuguese-prosopon.xml` |
| Bloqueio de exclusão de ata/processo com anexo | `podeEliminar` em `base/src/userfn.php` |
| Coluna de anexos nas abas de Cadastros | `base/models/Cadastros.php`, `base/views/Cadastros.php` |
| Tabela de metadados | `p_ge_anexo` |
| Limites de envio do PHP | `/etc/php/8.1/apache2/conf.d/99-prosopon-acervo.ini` |

### Como foi conferido

| Verificação | Resultado |
|---|---|
| Testes de slug, nomes, colisão e validação de arquivo | 44 de 44 |
| Testes de renderização das telas com stubs | 26 de 26 |
| `php -l` em todos os PHP tocados | sem erros |
| `xmllint --noout` no XML de idioma | sem erro |
| `apachectl configtest` | Syntax OK |
| Roteiro de 13 cenários no painel | Todos OK; 4 conferidos em produção e 9 homologados por decisão do responsável em 14/11/2026, sem reteste individual |

Conferências em produção: `/acervo` responde 200 e lista o anexo `1015_1970-03-24_15126-69.pdf`
(126 KB, ata 1015 de 24/03/1970, processo 15126/69); o PDF é entregue com `Content-Type:
application/pdf`, `Content-Disposition: inline` e 129.179 bytes, e com `download=1` como `attachment`;
o acesso anônimo ao PDF de processo responde 200; URL direta para o arquivo responde 404 em `/lib/...`,
`/../lib/...` e `/base/../lib/...`.

### Limitações

- Nove dos treze cenários foram homologados sem reteste individual; o roteiro continua servindo de
  script de reteste.
- Um envio maior que `post_max_size` chega ao servidor com `$_POST` e `$_FILES` vazios; nesse caso o
  middleware de CSRF pode recusar a requisição antes da página.
- A lixeira não é recuperável pela tela: a recuperação é manual, a partir da pasta.
- O backup precisa incluir a tabela `p_ge_anexo` **e** a pasta `/var/lib/prosopon/acervo`; sem os dois
  juntos o acervo não é recuperável.

---

## 4. Correções pós-instalação

**Data:** 14/11/2026.

### 4.1 Botão "PDF do processo" em outra aba

**Problema:** a ficha pública de Processos (`p_pe_v_pessoa_beneficio`), aberta também por visitantes,
tinha o botão "PDF do processo" apontando para `/acervo?processo=<id>`, que abria a lista do acervo em
vez do documento.

**Comportamento atual**, dado por `anexosPdfDoProcesso()` em `base/src/userfn.php` e pelo bloco "Acervo
digital" em `base/views/PPeVPessoaBeneficioView.php`:

| Anexos do processo | Link | Rótulo |
|---|---|---|
| 1 | `/acervo?baixar=<idAnexo>`, `target="_blank" rel="noopener"` | "PDF do processo" |
| 2 ou mais | `/acervo?processo=<idProcesso>`, `target="_blank" rel="noopener"` | "PDFs do processo (N)" |
| 0 | nenhum link | "Sem PDF anexado" |

O documento continua sendo servido por `/acervo?baixar=`, que confere a permissão do tipo e resolve o
caminho com `realpath`; não há URL direta para o arquivo.

**Conferido:** 16 de 16 testes da função (0, 1 e vários anexos; processo inválido sem consultar o
banco) e verificação no servidor com `curl` na ficha, que devolveu `href="/base/acervo?baixar=3"` com
`target="_blank"` e o rótulo "PDF do processo".

**Limitação:** o botão "Anexos PDF" do detalhe em `/cadastros` continua abrindo a lista filtrada na
mesma aba, porque ali o rótulo é plural e a tela é administrativa.

### 4.2 HTML no campo "Instituição do beneficiário"

**Problema:** o formulário de Benefício exibia como texto o HTML da coloração da hierarquia de
instituições.

**Correção:** em `base/models/PVInInstituicaoConcat.php` a coloração passou a valer apenas nas páginas
de lista, visualização e exclusão:

```php
if (IsApi() || !in_array(CurrentPageID(), ["list", "view", "delete"])) {
    return;
}
```

**Conferido:** aplicada pelo responsável em 14/11/2026 e testada no painel.

---

## 5. Ajustes de 20/11/2026 e ajustes seguintes

Esta frente reúne quatro conjuntos de alterações feitos entre 16/11 e 20/11/2026, todos em produção.

### 5.1 Anexo no próprio cadastro de ata e processo (16/11/2026)

**Objetivo:** permitir enviar o documento no mesmo momento em que a ata ou o processo é cadastrado.

**O que passou a valer:**

- `PBeAtaAdd`, `PBeAtaEdit`, `PBeProcessoAdd` e `PBeProcessoEdit` ganharam `enctype="multipart/form-data"`
  e um campo de arquivo `anexoPdf`. O envio é opcional: sem arquivo, o cadastro grava normalmente.
- Nas telas de edição aparece a linha "Já no Acervo digital: N arquivo(s) — nome", para não duplicar
  anexo sem perceber.
- O arquivo é validado com as mesmas regras do Acervo e fica em
  `/var/lib/prosopon/acervo/pendente/<token>.<ext>` com os metadados em `<token>.json`, porque o
  identificador do registro só existe depois do `INSERT`. Depois do `INSERT`/`UPDATE`, os eventos
  `rowInserted`/`rowUpdated` de `PBeAta` e `PBeProcesso` chamam `anexoPdfRegistrarPendente()`, que
  renomeia o arquivo para o padrão do Acervo, move para `atas/` ou `processos/` e grava a linha em
  `p_ge_anexo`.
- Nas telas com confirmação o token viaja no campo oculto `anexoPdfToken`, então o arquivo não se perde
  entre "Salvar" e "Confirmar".
- Arquivo inválido bloqueia o cadastro com a mensagem do Acervo, em vez de gravar o registro sem o
  anexo. Pendentes com mais de 24 h são apagados a cada novo envio.
- O atalho "Acervo digital" saiu do menu (itens 901 do menu superior e lateral) e do quadro de atalhos
  da página Admin. A página `/acervo` continuou existindo e acessível pelo botão "Anexos PDF" de cada
  linha em Cadastros.

**Onde está:** `base/src/userfn.php` (funções `anexoPdf*`), `base/models/PBeAta.php`,
`base/models/PBeProcesso.php`, os quatro models `*Add`/`*Edit` correspondentes, as quatro views
correspondentes, `base/views/menu.php` e `base/views/Admin.php`. Sem alteração de banco: a tabela
`p_ge_anexo` foi reaproveitada.

**Conferido:** `php -l` nos 13 arquivos sem erro; 40 de 40 testes das funções do anexo no cadastro; 47
de 47 verificações de estrutura; 44 de 44 testes do Acervo (regressão).

**Limitação registrada na ocasião:** o envio real de arquivo pela tela não foi exercitado de ponta a
ponta (sem login e sem permissão de escrita na pasta na sessão de teste); a conferência das telas foi
estrutural, por marcadores no HTML, não visual.

### 5.2 Anexos múltiplos por processo e por benefício (20/11/2026)

**Objetivo:** permitir vários documentos por processo, cada um identificado pelo tipo.

**O que passou a valer:**

- Tipos de documento: **Relatório**, **Prestação de contas**, **Planilha de acompanhamento** e **Outro
  documento** (`relatorio`, `prestacao_contas`, `planilha_acompanhamento`, `outro` em
  `base/src/userfn.php`).
- Nas telas de Adicionar e Editar Processo o campo único virou o bloco **"Anexos do processo
  (opcional)"**: um seletor de tipo, um campo de arquivo e o botão **Adicionar outro arquivo**, até 10
  arquivos por envio. O nome segue o padrão do Acervo com o tipo no final, por exemplo
  `1015_1970-03-24_15126-69_relatorio.pdf`; processo sem ata vinculada também funciona, com o nome
  começando por `processo_`.
- O mesmo bloco entrou nas telas de Adicionar e Editar Benefício, logo depois do campo Processo.
- O anexo na Ata foi removido: saíram o campo de arquivo, o token e a linha "Já no Acervo digital" das
  telas de Ata e a preparação/gravação nos models da ata. A página do Acervo não oferece mais envio do
  tipo Ata; a listagem, a abertura e a exclusão dos anexos de ata existentes continuam funcionando.
- A tela **Anexos** (`/acervo`, título "Anexos — documentos dos processos") passou a aceitar **Tipo do
  anexo** = Processo ou Benefício. Em Benefício, digita-se parte do nome do beneficiário (mínimo 3
  letras) e escolhe-se na lista, que mostra nome, processo, ano, tipo do benefício e ata; o documento
  fica vinculado só àquele benefício, com o número do benefício antes do tipo no nome
  (`..._b12345_relatorio.pdf`). Nos formulários de Benefício, o bloco pergunta **Vincular os anexos a:**
  "Processo (vale para todos os benefícios do processo)" ou "Somente este benefício".
- A ficha pública mostra os documentos do processo e os do benefício (com "(este benefício)"), e a
  linha desaparece quando não há arquivo. Um benefício com anexo próprio não pode ser excluído antes de
  excluir os anexos.
- A lista do Acervo ganhou a coluna **Documento**, com o rótulo do tipo (ou `—` quando o anexo antigo
  não tem tipo).
- Correção de erro interno: em `anexoPdfPrepararCadastroMultiplo` o callable era passado como string
  (`"anexoPdfGuardarPendente"`), e strings callable são resolvidas no namespace global, o que fazia
  qualquer envio pelos formulários de Processo e de Benefício terminar em `Call to undefined function`.
  O nome passou a ir com `__NAMESPACE__ . "\\anexoPdfGuardarPendente"`.
- Os limites passaram a ser lidos do próprio PHP (`upload_max_filesize` por arquivo e `post_max_size`
  por envio), com aviso no navegador antes do envio e ícone por extensão nas listas.

**Banco:** coluna `categoria` em `p_ge_anexo`; `p_ge_anexo.tipo` passou a aceitar `beneficio`; nova
coluna `idGeral` com índice. As linhas antigas ficam com `categoria` nula, que o sistema trata como
"sem tipo".

**Onde está:** `base/src/userfn.php`, `base/models/PBeProcesso.php`, `base/models/PBeProcessoAdd.php`,
`base/models/PBeProcessoEdit.php`, `base/views/PBeProcessoAdd.php`, `base/views/PBeProcessoEdit.php`,
`base/models/PBeAta.php`, `base/models/PBeAtaAdd.php`, `base/models/PBeAtaEdit.php`,
`base/views/PBeAtaAdd.php`, `base/views/PBeAtaEdit.php`, `base/models/PBeBeneficio.php`,
`base/models/PBeBeneficioAdd.php`, `base/models/PBeBeneficioEdit.php`,
`base/views/PBeBeneficioAdd.php`, `base/views/PBeBeneficioEdit.php`, `base/models/Acervo.php`,
`base/views/Acervo.php`, `base/views/PPeVPessoaBeneficioView.php`, `base/views/menu.php`,
`base/views/Admin.php`, `base/lang/portuguese-prosopon.xml`.

**Conferido:** `php -l` em todos os PHP; 162 testes dos anexos múltiplos, 0 falhas; 241 verificações de
estrutura, 0 falhas; busca de beneficiário no banco real (somente leitura, "Silva") com 1725 benefícios
encontrados e rótulos que distinguem homônimos pela ata; teste ponta a ponta em sandbox web
(`php -S 127.0.0.1:8099`, banco em transação com rollback) com login, edição do processo 26515 com três
anexos (PDF, XLSX, CSV), gravação com mensagem citando os três nomes e recusa amigável de `.docx`.

**Limitações registradas na ocasião:** a gravação logo depois de criar um benefício com "Somente este
benefício" foi conferida só por leitura de código; o envio real foi exercitado na sandbox, não no site
em produção; a conferência das telas foi estrutural e por testes de unidade, não visual.

### 5.3 Benefício com campos opcionais (16/11/2026)

**Objetivo:** reduzir os campos obrigatórios do cadastro de Benefício, que estavam marcados como
obrigatórios apenas porque são `NOT NULL` no banco.

**O que passou a valer:** de 43 para 7 campos obrigatórios, sem qualquer alteração de banco. Os 7 que
permanecem identificam o benefício: `ano`, `seqAno`, `IDnumeroAta`, `IDnumeroProcesso`, `IDbenefTipo`,
`IDnomeBenefPF`, `IDcomissao`. Os outros 36 continuam visíveis e continuam gravando `0` quando
deixados em branco, porque `DbField::setDbValueDef()` normaliza vazio para o valor padrão nos campos
numéricos.

**Onde está:** `base/models/PBeBeneficio.php` (um único arquivo). O asterisco desaparece dos 36 campos
porque a view lê `$Page->campo->Required`, e as validações de servidor (`validateForm`) e de cliente
(`ew.Validators.required`) leem o mesmo valor.

**Conferido:** `php -l` sem erros; teste em runtime instanciando `PBeBeneficio` e contando `Required`
(7 obrigatórios, 36 opcionais, contra 43 e 0 no original); `setDbValueDef` com valor vazio nos campos
numéricos normalizando para `0`; instalação completa em cópia isolada do site com md5 final conferido.

### 5.4 Ajustes de 20/11/2026 (anexos, benefício, instituição)

**Objetivo:** simplificar o envio de anexos, reorganizar o formulário de benefício e registrar nomes
alternativos de instituição.

**O que passou a valer:**

1. **Anexos**
   - O envio de anexo de processo não pede mais ata. Se o processo estiver em uma única ata, ela é usada
     no nome do arquivo; senão o nome começa por `processo_`.
   - O envio aceita PDF e imagens (JPG, PNG, GIF, WEBP, TIFF), conferidos pelo conteúdo do arquivo.
     Planilhas e outros formatos antigos continuam baixando normalmente.
   - Até 50 MB por arquivo e até 10 arquivos por envio. O `.ini` do PHP passou a
     `upload_max_filesize = 50M`, `post_max_size = 512M`, `max_input_time = 600` e
     `max_execution_time = 300`.
2. **Cadastro de benefício**
   - No topo, obrigatórios: Ano, Nome do beneficiado, Instituição do beneficiado, Comissão e Tipo de
     benefício.
   - Em seguida, Informações complementares (texto livre, opcional) e os Anexos.
   - Depois, "Demais informações (opcionais)": todos os outros campos (ata, processo, sequência etc.)
     deixaram de ser obrigatórios.
   - Informações complementares aparece na ficha pública do benefício, só quando preenchida.
3. **Instituição**
   - Novo campo "Nome relacionado" no cadastro e na edição (por exemplo, Universidade de Recife →
     Universidade de Pernambuco).
   - Na pesquisa de pessoas do site, o campo Instituição tem autocompletar e mostra
     "Nome (nome relacionado)"; buscar por qualquer um dos nomes encontra os dois.

**Banco:** colunas `p_be_beneficio.infoComplementar` e `p_in_instituicao_tree.nmRelacionado`, e a coluna
`infoComplementar` acrescentada à view `p_pe_v_pessoa_beneficio`.

**Onde está:** 25 arquivos em `base/` (models, views e `src/userfn.php` das três frentes) e o `.ini` de
limites do PHP em `/etc/php/8.1/apache2/conf.d/99-prosopon-acervo.ini`.

**Conferido:** testes de unidade dos ajustes e dos anexos executados com os limites do PHP ampliados na
linha de comando; roteiro de conferência no painel e no site (ordem e obrigatórios do formulário de
benefício, envio de anexo de processo sem ata, recusa de `.xlsx` naquela versão, envio de imagem,
preenchimento de "Nome relacionado", autocompletar da pesquisa de pessoas e exibição condicional de
Informações complementares na ficha pública).

**Limitações:** o roteiro acima foi executado pelo responsável; não há registro de teste visual em
navegador para todos os itens desta frente.

### 5.5 Estado atual dos anexos (reconferido no código em 18/12/2026)

| Item | Estado atual |
|---|---|
| Formatos aceitos no envio | PDF e imagens: `pdf`, `jpg`, `jpeg`, `png`, `gif`, `webp`, `tif`, `tiff` (`Acervo::formatosEnvio()`) |
| Formatos apenas para download | `xlsx`, `xls`, `ods`, `csv` (`Acervo::formatosAceitos()`) |
| Limite por arquivo | 50 MB, lido de `upload_max_filesize` e limitado a 52.428.800 bytes |
| Limite por envio | Lido de `post_max_size` (512 MB no `.ini` atual) |
| Arquivos por envio | 10 |
| Ata obrigatória no anexo de processo | Não; usa a ata única do processo ou o prefixo `processo_` |
| Anexo na ata | Não é mais oferecido no envio; os anexos de ata existentes continuam listáveis e baixáveis |

---

## 6. Entrega 03 — requisitos 1 a 10, hash de senhas, versionamento e Zenith

**Data:** 30/11 a 01/12/2026.
**Objetivo:** evoluir a ficha pública e a pesquisa, dar proveniência aos anexos, criar a gestão de
biografias, instrumentar o acesso com o Google Tag Manager, tirar as credenciais do código, versionar o
projeto e estruturar o vínculo das atas com o Zenith.

O detalhamento requisito por requisito está em `docs/DOCUMENTACAO-ENTREGA-03.md`. Resumo:

| # | Requisito | O que passou a valer |
|---|---|---|
| 1 | Ficha do processo e navegação pública | Rótulos "ATA DA DECISÃO DO CD" e "VISUALIZAR ATA"; link "Acervo MAST" ao lado de "Texto da ata"; "Documentos do processo" virou "Anexos"; páginas "Direitos de uso" e "Como citar"; filtros Feminino/Masculino que trocam entre si e desmarcam |
| 2 | Proveniência nos anexos | Coluna `p_ge_anexo.proveniencia` (substituiu `descricao`), campo e coluna na tela do Acervo e exibição na ficha pública |
| 3 | "Área do conhecimento" → "Comissão" | Rótulos trocados; filtro de comissão alimentado por `p_be_comissao_padrao` (13 itens); ao abrir os processos de um pesquisador o filtro anterior não é herdado |
| 4 | Nomes das comissões no lugar de "Várias comissões" | `comissoesDaPessoa()` devolve os nomes distintos, sem limite de quantidade, em três pontos de exibição |
| 5 | Tipo de deliberação | Seletor com Aprovado (31), Indeferido (33), Cancelado (32) e Adiado (30), aplicado sobre `p_be_beneficio.IDbenefDeliberacaoTipo` |
| 6 | URLs permanentes | Botão "Link permanente deste registro" na ficha e "Link permanente desta busca" na pesquisa, com os filtros na URL |
| 7 | Gestão de biografias | Página `/biografiasadmin`, com permissão própria e item de menu, para inserir, substituir e remover o vínculo do PDF de biografia em `base/files` |
| 8 | Analytics | Container do Google Tag Manager no `<head>` e `noscript` no início do `<body>` |
| 9 | Versionamento e credenciais | Credenciais movidas para `base/src/segredos.php` (não versionado), modelo em `base/src/segredos.exemplo.php`, repositório Git com etiqueta por entrega, `.gitignore` ampliado, senhas de usuário em hash (`PASSWORD_HASH = true` em `base/src/config.php`) |
| 10 | Zenith | Coluna `p_be_ata.arquivoZenith`, editável em Cadastros → Atas, usada por `arquivoZenithDaAta()` com o padrão histórico `CNPq.T.1.2.002_<ano>.pdf` como reserva |

### Onde está

| Item | Arquivo / objeto |
|---|---|
| Rótulos | `base/lang/portuguese-prosopon.xml` |
| Ficha e listas públicas | `base/models/PPeVPessoaBeneficio.php`, `base/models/PPeVPessoaBeneficioList.php`, `base/models/PPeVPessoaInfo.php`, `base/models/PPeVPessoaInfoList.php`, `base/views/PPeVPessoaBeneficioView.php`, `base/views/PPeVPessoaInfoMaster.php` |
| Pesquisa e páginas públicas | `pesquisa.php`, `index.html`, `sobre-*.html`, `estatistica.php`, `biografias.php`, `js/funcoes.js` |
| Funções de apoio | `base/src/userfn.php` (`comissoesDaPessoa`, `comissoesDaPessoaTexto`, `arquivoZenithDaAta`) |
| Biografias | `base/models/BiografiasAdmin.php`, `base/controllers/BiografiasAdminController.php`, `base/views/BiografiasAdmin.php`, rota `/biografiasadmin` em `base/src/routes.php` |
| Layout do painel | `base/views/layout.php` |
| Credenciais | `base/src/segredos.php` (não versionado) e `base/src/segredos.exemplo.php` |
| Banco | `p_ge_anexo.proveniencia`, `p_be_ata.arquivoZenith` |

### Como foi conferido

- `php -l` em todos os PHP e `xmllint --noout` no XML de idioma, sem erro.
- Instalação exercitada em três sandboxes (instalação limpa, retomada com o código já alterado e
  reaplicação após reversão), todas terminando com código 0 e validação de PHP e XML.
- Reversão exercitada nos mesmos sandboxes: os 19 arquivos voltaram idênticos ao estado anterior e os
  arquivos novos foram removidos.
- Em 01/12/2026, por observação direta: lista de pesquisa com 17.014 registros; filtros no servidor com
  sexo F 3.868 e M 13.103, comissão 1 com 3.402, comissão 2 com 2.470, deliberação Aprovado com 13.404 e
  volta a 17.014 sem filtro; seletor de comissões com 13 itens; ficha da Annie Prouvost Danon exibindo
  "Biologia; Ciências Bio-Médicas"; banco com `p_ge_anexo.proveniencia` e `p_be_ata.arquivoZenith`
  existentes e 98 biografias cadastradas; 787 arquivos versionados, `segredos.php` fora do Git e
  etiqueta `entrega-03`.

### Limitações

- Nada foi testado em navegador nesta frente: cliques nos filtros, menu SOBRE, página Biografias após
  login e botões de link permanente foram conferidos pelo código e pelo HTML/HTTP.
- O recebimento de dados no painel do Google Tag Manager não foi verificado.
- O preenchimento de `arquivoZenith` depende do MAST: nenhuma das 689 atas tinha o campo preenchido, e
  todas usavam o padrão histórico.
- O relatório da auditoria de credenciais ficou fora do site e fora do Git (documento interno da
  instituição); o conteúdo não foi lido.
- O item 9 ficou parcial na ocasião: a troca das credenciais de banco restantes dependia do MAST
  (lista no documento interno da instituição).

---

## 7. Correções da reunião de 11/12/2026

**Data:** 11/12/2026. Fazem parte da Entrega 03.

| # | Pedido | O que foi feito | Onde |
|---|---|---|---|
| 7.1 | Filtros da pesquisa cumulativos, aplicados só ao clicar em "Pesquisar" | Filtros da barra lateral (sexo, letra, auxílio, bolsa, estado, país, comissão, deliberação) deixaram de aplicar ao selecionar; o botão "Pesquisar" aplica todos de uma vez, somados à pesquisa simples/avançada, com valores validados no servidor | `pesquisa.php`, `base/models/PPeVPessoaInfo.php` |
| 7.2 | "Link permanente da busca" virou "Copiar link da busca", acima dos resultados, à direita | Botão inserido na barra da lista e removido da barra lateral; o link inclui os filtros da barra e a pesquisa simples (a pesquisa avançada, por POST, não entra) | `pesquisa.php` |
| 7.3 | Comissões listadas uma abaixo da outra | Separador "; " trocado por quebra de linha, com os nomes escapados, no quadro do cientista e na ficha do processo | `base/models/PPeVPessoaInfo.php`, `base/models/PPeVPessoaBeneficio.php` |
| 7.4 | Comissão "---" passou a "Informação não identificada" | Alteração de dados no banco | `p_be_comissao_padrao` |
| 7.5 | E-mail da página de Contato configurável no painel | Cartão "Página de contato do site" em `/base/admin`, com e-mail de destino e cópia, gravados em `p_ge_config` e lidos pelo formulário, com os endereços antigos como padrão | `base/views/Admin.php`, `base/src/userfn.php`, `base/views/Contato.php` |
| 7.6 | Tirar "\| Acervo MAST" de "Visualizar ata" e mostrar "Proveniência" logo abaixo | Texto removido; novo campo "Proveniência da Ata" no cadastro do benefício, exibido na ficha quando preenchido | `base/models/PBeBeneficio*.php`, `base/views/PBeBeneficio*.php`, `base/views/PPeVPessoaBeneficioView.php`, `base/lang/portuguese-prosopon.xml` |
| 7.7 | Filtro lento (consulta de 40 minutos observada) | O filtro anterior era colado ao novo a cada chamada, repetindo subconsultas; passou a ser somado apenas se ainda não estiver presente | `base/models/PPeVPessoaInfo.php` |
| 7.8 | "Tipo de benefício" em caixa de seleção, como "Tipo de deliberação" | Título solto, caixa "Auxílio" e seletor "Bolsa" viraram um único seletor "Tipo de benefício" (Auxílio, Estágio/iniciação científica, Pesquisa, Pós-Graduação), um tipo por vez, com o espaçamento das demais caixas | `pesquisa.php` |
| 7.9 | Os dois botões "Pesquisar" fazerem a mesma busca | O botão ao lado do campo de texto passou a executar a busca completa (texto + filtros) e o botão dos filtros passou a incluir o texto digitado, com interceptação do envio do formulário da lista | `pesquisa.php` |

### Banco

```sql
ALTER TABLE p_be_beneficio ADD COLUMN provenienciaAta VARCHAR(255) NULL DEFAULT NULL;

CREATE TABLE IF NOT EXISTS p_ge_config (
  chave VARCHAR(60) NOT NULL,
  valor TEXT NULL,
  atualizadoEm TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO p_ge_config (chave, valor) VALUES
  ('contato.destino', 'mast@ecj.com.br'),
  ('contato.copia', 'suporte-prosopon@mast.br');

UPDATE p_be_comissao_padrao
   SET comissaoPadrao = 'Informação não identificada'
 WHERE idComissaoPadrao = 0;
```

A coluna `provenienciaAta` foi confirmada com `SHOW COLUMNS`. A tabela `p_ge_config` também é criada
pelo próprio sistema quando necessário (`configSiteLer`/`configSiteGravar` em `base/src/userfn.php`
executam `CREATE TABLE IF NOT EXISTS` antes de ler ou gravar).

### Como foi conferido

Todos os itens 7.1 a 7.9 foram testados pelo responsável em navegador em 11/12/2026 e passaram, com a
exceção do envio de e-mail do Contato, tratado na seção 8. O tempo da consulta do item 7.7 não foi
medido no banco.

### Limitação

O `ALTER TABLE` do item 7.6 ficou preso por bloqueio de metadados causado pela consulta de filtro de 40
minutos; a sessão foi encerrada com `KILL` e a coluna foi criada em seguida.

---

## 8. Ajustes de 17/12/2026

### 8.1 Contato enviado pelo Gmail

**Problema:** em 11/12/2026 o formulário de contato passou a falhar com "SMTP connect() failed ...
Connection timed out". Teste a partir do servidor mostrou as portas 465, 587 e 25 sem resposta para o
provedor anterior, com as portas 80 e 443 funcionando e sem regras locais de `iptables`. A hipótese
registrada foi bloqueio de saída SMTP na rede ou no firewall do MAST ou do provedor.

**Solução:** o formulário passou a enviar pela conta `prosopon@mast.br`, com SMTP do Gmail
(`smtp.gmail.com`, porta 465, SSL).

**O que passou a valer** em `base/views/Contato.php`:

| Item | Comportamento |
|---|---|
| Credenciais | Lidas de `base/src/segredos.php`, chaves `smtp.Contato.php.username`, `smtp.Contato.php.host` e `smtp.Contato.php.password` |
| Destino e cópia | Configuráveis no painel Admin, gravados em `p_ge_config` (`contato.destino`, `contato.copia`) |
| Reply-To | E-mail de quem preencheu o formulário, quando válido |
| Campos | Nome, e-mail e mensagem escapados com `htmlspecialchars` antes de entrar no corpo |
| Tempo limite | 15 segundos, com a mensagem de erro exibida em vez de a página ficar carregando |
| Remetente | A própria conta SMTP, com o nome "Suporte Prosopon" |

**Conferido:** o envio foi testado pelo responsável em 17/12/2026 e passou a funcionar. A senha de app
da conta não aparece em nenhum documento nem no código versionado.

### 8.2 Tag do Google Tag Manager do MAST

**O que passou a valer:** a tag oficial do MAST, **GTM-KP3523BH**, substituiu as tags provisórias de
teste. O trecho tem o script `async` com `gtag('js', new Date())` no `<head>` e o `noscript` no início do
`<body>`.

**Onde está:** 13 arquivos — `base/views/layout.php` e as 12 páginas públicas `index.html`,
`contato.html`, `mensagem-enviada.html`, `sobre-a-base.html`, `sobre-como-citar.html`,
`sobre-direitos-de-uso.html`, `sobre-equipe.html`, `sobre-o-cnpq.html`, `sobre-o-projeto.html`,
`estatistica.php`, `pesquisa.php` e `biografias.php`.

**Conferido:** busca no código em 18/12/2026 encontrou `GTM-KP3523BH` nos 13 arquivos, duas ocorrências
em cada (script e `noscript`), e nenhuma ocorrência da tag anterior.

**Limitação:** o recebimento dos dados no painel do Google é validado pelo MAST. Observação técnica: o
trecho carrega `gtm.js` e define `gtag()`, padrão do Google Analytics, e não o snippet oficial do Tag
Manager (`dataLayer.push({'gtm.start': ...})`); se o painel não registrar acessos, convém pedir ao MAST
o código exato do container.

---

## 9. Publicação no GitHub e no Zenodo

**Data:** 17 e 18/12/2026.
**Objetivo:** preservar o código fora do servidor e dar um identificador citável ao projeto.

| Item | Situação |
|---|---|
| Repositório | https://github.com/ladhic-mast/prosopon, remoto `origin`, ramificação `main` |
| Etiquetas | históricas `entrega-03` a `entrega-03-r4`; a partir da Entrega 04, `vX.Y.Z` (regra em `docs/VERSIONAMENTO.md`) |
| Release | v1.0.1 (anterior: v1.0.0) |
| DOI de todas as versões | 10.5281/zenodo.25362711 |
| DOI da versão v1.0.1 | 10.5281/zenodo.25390197 |
| DOI da versão v1.0.0 | 10.5281/zenodo.25362712 |
| DOI do conjunto de dados | Registro próprio (tipo Dataset): DOI de todas as versões 10.5281/zenodo.25725746; versão v1.0.1, base de 28/12/2026: 10.5281/zenodo.25725747 |
| Comunidade no Zenodo | `prosopon-mast` (https://zenodo.org/communities/prosopon-mast) |
| Licenças | MIT para o código; CC0 1.0 para os dados; CC BY 4.0 para textos, biografias e documentação |
| Autores | Juliana Marques da Silva (ORCID 0000-0002-1637-8505) e Alfredo Tolmasquim (ORCID 0000-0001-5970-502X) |
| Arquivos de metadados | `README.md`, `CITATION.cff`, `.zenodo.json`, `LICENSE`, `LICENSE-CC-BY-4.0.txt` |

O passo a passo completo, incluindo como publicar uma nova versão, como trocar licença e como alterar
autores, está em `docs/PUBLICACAO-GITHUB-ZENODO.md`. A regra de etiquetas está em
`docs/VERSIONAMENTO.md`.

**Conferido:** `git remote -v` mostra `origin` apontando para o repositório; `git tag -l` lista as sete
etiquetas (as cinco históricas `entrega-03` a `entrega-03-r4` e as releases `v1.0.0` e `v1.0.1`);
`git branch -a` mostra `main` e `remotes/origin/main`; os DOIs aparecem no `README.md` e no
`CITATION.cff`.

**Limitação:** o dump do banco, a estrutura e o dicionário de campos não são enviados pela integração
GitHub-Zenodo, que arquiva apenas o código; esses arquivos precisam ser enviados manualmente ao Zenodo.
As tabelas `p_ge_usuario`, `usuario` e `p_ge_audit` (e, por precaução, `p_ge_config`) não devem entrar
em dump público.

### 9.1 Pacote de dados para o Zenodo, repositório privado e botão no painel (28/12/2026)

| Item | Situação |
|---|---|
| Geração do pacote | `docs/banco/gerar-dump-zenodo.php` (linha de comando) e `docs/banco/PacoteZenodo.php` (lógica única, sem cópia). Gera estrutura, dump sanitizado, dicionário de campos, contagem de linhas, `README.md` e `metadados-zenodo.json`, e confere o resultado no fim |
| Pacote de 28/12/2026 | Gerado e conferido em 28/12/2026 em pasta temporária fora do repositório (a cópia local foi removida na limpeza de 28/12/2026; o pacote publicado está no Zenodo e pode ser regerado pelo script `docs/banco/gerar-dump-zenodo.php` ou pelo botão do painel): 33 tabelas, 38 views, 245.339 linhas, 0 ocorrências das tabelas excluídas e de `tokenCaptchar`. **Publicado no Zenodo em 28/12/2026** em registro próprio (tipo Dataset; DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1 10.5281/zenodo.25725747, arquivo `prosopon-dados-20261228.zip`); o arquivo baixado do Zenodo foi conferido: 0 `INSERT` das tabelas excluídas |
| Repositório privado interno | Configurado em 28/12/2026: ramo `codigo` com o código público e ramo `backup-completo` com segredos, configuração do servidor, dump completo do banco e anexos, cifrados com GPG (AES256). Sincronização por `/home/dev/prosopon-privado/sync.sh`; a chave de cifragem fica fora do repositório e precisa ser guardada fora do servidor (`docs/VERSIONAMENTO.md`, seção 7) |
| Botão no painel | "Pacote Zenodo" (`/base/exportazenodo`), último item de páginas do menu (antes dos grupos de tabelas) e cartão no fim da página Admin, só para administrador, envio por POST com token CSRF; gera o mesmo pacote em `.zip`. Testado em sandbox (geração idêntica ao pacote de 28/12/2026; sem login, redireciona para `/login`). **Aplicado no servidor em 28/12/2026** e testado pelo responsável no painel; o código está no repositório (commit `917dd18`, ramificação `main`). O pacote de instalação foi removido do servidor em 28/12/2026 e está preservado no arquivo cifrado do repositório privado (`docs/03-manual-de-administracao.md`, seção 4.5) |
| Limpeza das pastas de entrega (28/12/2026) | Removidas de `/home/dev/prosopon_entregas` e `/home/dev/documentação` as pastas de entrega e a documentação antiga, preservadas em `/home/dev/prosopon-arquivo-removido-20261228.tar.xz` (modo 600) e no arquivo cifrado `docs-originais/arquivo-removido-20261228.tar.xz.gpg` do repositório privado. Ficaram em `/home/dev/prosopon_entregas` os dois zips de 28/12/2026 (`documentacao-pdf-2026-12-28.zip` e `documentacao-interna-2026-12-28.zip`); o histórico continua no Git (`/home/dev/prosopon.git`, legível por outros usuários) e na documentação |
| Citação das biografias (28/12/2026) | Página "Como citar" (`sobre-como-citar.html`), seção "Para citar as biografias": passou a indicar `LAMARÃO, Sérgio T.N. Nome do biografado: [biografia]. Prosopon: base prosopográfica de cientistas no Brasil – CNPq 1951-1973. Rio de Janeiro: MAST, [s.d.]. Disponível em: https://prosopon.mast.br/. Acesso em: .` |
| Menções a contas de banco | Removidas dos arquivos atuais da documentação. As versões já arquivadas (histórico público e releases v1.0.0 e v1.0.1 no Zenodo) permanecem como foram publicadas; as credenciais ainda pendentes de troca estão listadas no documento interno da instituição |

---

## 10. Estado de verificação

### Conferido por observação

| Item | Evidência |
|---|---|
| Entrega 1 | `php -l` sem erros e 18 testes das funções de validação aprovados |
| Página Cadastros | `php -l` e `xmllint` sem erro; 15 entidades reconferidas em `base/models/Cadastros.php` em 18/12/2026 |
| Entrega 2 | 44 de 44 e 26 de 26 testes; `/acervo` com HTTP 200; PDF com `inline` e 129.179 bytes; URL direta com HTTP 404 |
| Botão "PDF do processo" | 16 de 16 testes; `href="/base/acervo?baixar=3"` com `target="_blank"` na ficha em produção |
| Anexo no cadastro | 40 de 40 testes e 47 de 47 verificações de estrutura |
| Anexos múltiplos | 162 testes e 241 verificações de estrutura, 0 falhas; teste ponta a ponta em sandbox web |
| Benefício com campos opcionais | Runtime com 7 obrigatórios e 36 opcionais; normalização de vazio para `0` |
| Estado atual dos anexos | Limite de 52.428.800 bytes, 10 arquivos por envio e lista de formatos reconferidos no código em 18/12/2026 |
| Entrega 03 | `php -l` e `xmllint` sem erro; três sandboxes de instalação e reversão; contagens de filtros e de registros em 01/12/2026 |
| Hash de senhas | `PASSWORD_HASH => true` em `base/src/config.php`, conferido em 18/12/2026 |
| Correções de 11/12/2026 | Itens 7.1 a 7.9 testados em navegador pelo responsável |
| Contato pelo Gmail | Envio testado pelo responsável em 17/12/2026 |
| Tag GTM | `GTM-KP3523BH` em 13 arquivos, duas ocorrências cada, e nenhuma ocorrência da tag anterior, em 18/12/2026 |
| Publicação | `origin` configurado, ramificação `main`, sete etiquetas e os DOIs no `README.md` e no `CITATION.cff` |
| Botão "Pacote Zenodo" | aplicado no servidor em 28/12/2026 (commit `917dd18`, enviado ao `origin`); testado pelo responsável no painel, que gerou o pacote pelo botão |

### Não testado ou não confirmado

| Item | Situação |
|---|---|
| Teste visual em navegador de todas as telas | Não houve, para a maior parte das frentes; a conferência foi estrutural, por HTML gerado e testes de unidade |
| Nove dos treze cenários do Acervo | Homologados por decisão do responsável em 14/11/2026, sem reteste individual |
| Recebimento de dados no painel do Google Tag Manager | Depende do MAST |
| Preenchimento de `arquivoZenith` | Nenhuma ata com o campo preenchido; todas usam o padrão histórico |
| Textos de "Direitos de uso" e "Como citar" | Textos fornecidos pelo MAST em 18/12/2026 e inseridos nas páginas (sobre-direitos-de-uso.html e sobre-como-citar.html) |
| Proveniência dos anexos | Só 2 de 3 anexos existentes tinham o campo preenchido |
| Tempo da consulta do filtro (item 7.7) | Não medido no banco |
| Relatório da auditoria de credenciais | Guardado fora do site e fora do Git (documento interno da instituição); conteúdo não lido |
| Senhas ainda a trocar | Depende do MAST (lista no documento interno da instituição) |
| Dump do banco no Zenodo | Envio manual, não realizado pela integração |
| Conteúdo do `.zip` gerado pelo botão em produção | O botão foi testado pelo responsável no painel; o `.zip` gerado em produção não foi comparado arquivo a arquivo com o pacote de 28/12/2026 gerado pela linha de comando |

---

## 11. Documentos relacionados

| Documento | Conteúdo |
|---|---|
| `docs/DOCUMENTACAO-ENTREGA-03.md` | Entrega 03 requisito por requisito, com pendências e estado de verificação |
| `docs/02-manual-do-usuario.md` | Uso do sistema pelo público e pelo pesquisador |
| `docs/03-manual-de-administracao.md` | Administração do painel, usuários, permissões, configurações, backup, restauração e publicação |
| `docs/VERSIONAMENTO.md` | Rotina de etiquetas, credenciais e os dois repositórios (público e privado) |
| `docs/PUBLICACAO-GITHUB-ZENODO.md` | Publicação no GitHub e no Zenodo, passo a passo |
| `docs/banco/gerar-dump-zenodo.php` e `docs/banco/PacoteZenodo.php` | Geração do pacote de dados para o Zenodo |
