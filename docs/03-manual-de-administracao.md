# 3. Manual de administração do Prosopon

Projeto Prosopon (MAST) — administração do sistema e do banco de dados.
Data de referência desta consolidação: 28/12/2026.

Este documento é para quem administra o servidor e o banco: gestão de usuários e níveis, permissões,
configurações do site, auditoria, manutenção do acervo digital, correções que exigem SQL, backup,
restauração e publicação de novas versões. Todos os comandos e todo o SQL estão escritos por inteiro,
para serem executados sem nenhum arquivo externo.

O uso do sistema no dia a dia está em `docs/02-manual-do-usuario.md`; o histórico do que foi feito
está em `docs/01-historico-das-entregas.md`.

## 1. Ambiente e convenções

| Item | Valor |
|---|---|
| Sistema | `/var/www/html` (site público na raiz, painel em `/var/www/html/base`) |
| Banco | MySQL 8, base `prosoponf` |
| Acervo digital | `/var/lib/prosopon/acervo` (fora da pasta pública do site) |
| Biografias | `/var/www/html/base/files` |
| Certificados | `/etc/letsencrypt` |
| Repositório | `/var/www/html/.git`, remoto `origin` = `https://github.com/ladhic-mast/prosopon.git`, ramificação `main` |
| Credenciais | `base/src/segredos.php` (não versionado); modelo em `base/src/segredos.exemplo.php` |

Convenções usadas nos comandos:

- `sudo mysql prosoponf` usa a autenticação local do MySQL. As credenciais da aplicação ficam em
  `base/src/segredos.php` e **não** devem ser escritas em documento, script ou repositório.
- Todos os caminhos são absolutos.
- Antes de qualquer alteração de dados, faça o backup da seção 8.

## 2. Gestão de usuários e níveis

### 2.1 A tabela `p_ge_usuario`

| Coluna | Conteúdo |
|---|---|
| `idUsuario` | chave primária, automática |
| `nmUsuario` | nome de login, único, com pelo menos 3 caracteres |
| `senha` | senha em hash |
| `userlevel` | nível do usuário: -1, 0, 1 ou 2 |
| `email` | e-mail do usuário |

Conferência da estrutura e do conteúdo, sem expor as senhas:

```sql
SELECT idUsuario, nmUsuario, userlevel, email FROM p_ge_usuario ORDER BY userlevel, nmUsuario;
```

```sql
SHOW COLUMNS FROM p_ge_usuario;
```

### 2.2 Senhas em hash

Em `base/src/config.php` estão ligadas as três opções que definem o tratamento da senha:

| Opção | Valor atual | Efeito |
|---|---|---|
| `PASSWORD_HASH` | `true` | a senha é gravada com `password_hash(..., PASSWORD_DEFAULT)` |
| `ENCRYPTED_PASSWORD` | `true` | a comparação usa `password_verify` |
| `CASE_SENSITIVE_PASSWORD` | `false` | a senha digitada é convertida para minúsculas antes da comparação |

Consequências práticas:

- a coluna `senha` guarda um hash começando por `$2y$` (ou outro algoritmo padrão do PHP); não é
  possível recuperar a senha original;
- como a comparação não diferencia maiúsculas de minúsculas, a senha é efetivamente insensível a
  caixa;
- a senha nunca aparece na trilha de auditoria, porque o campo é mascarado.

Conferir que nenhuma senha ficou em texto puro (a consulta deve devolver zero linhas):

```sql
SELECT idUsuario, nmUsuario FROM p_ge_usuario WHERE senha NOT LIKE '$2%' AND senha NOT LIKE '$P%';
```

### 2.3 Criar um usuário pelo painel

1. Entre em `https://prosopon.mast.br/base/` com um usuário de nível -1.
2. Abra **Segurança → Usuários** (`/base/pgeusuariolist`).
3. Clique em **Adicionar**.
4. Preencha:

| Campo | Regra |
|---|---|
| Login | pelo menos 3 caracteres; não pode repetir um login existente |
| Senha | obrigatória no cadastro de um usuário novo |
| UserLlevel | obrigatório: -1 Administrator, 0 Default, 1 Edita, 2 Consulta |
| E-mail | opcional |

5. Clique em **Salvar**.

Resultado esperado: o usuário aparece na lista e já consegue entrar em `/base/login`.

### 2.4 Editar um usuário ou redefinir a senha

1. Abra **Segurança → Usuários**.
2. Clique em **Editar** na linha do usuário.
3. Altere o que precisar. Para **redefinir a senha**, digite a nova senha no campo Senha.
4. Deixe o campo Senha **em branco** para manter a senha atual.
5. Clique em **Salvar**.

Não existe envio automático de senha por e-mail: a redefinição é feita pelo administrador e a nova
senha é comunicada ao usuário por um canal combinado com o MAST.

### 2.5 Regras de exclusão

| Regra | Mensagem |
|---|---|
| Não é permitido excluir o próprio usuário logado | "Não é permitido excluir o próprio usuário logado." |
| Não é permitido excluir o último administrador (`userlevel = -1`) | "Não é permitido excluir o último usuário administrador." |
| Usuário inexistente | "Usuário não encontrado." |
| Identificador inválido | "Registro inválido." |

As regras estão em `validaExclusaoUsuario()` e `validaUsuarioDados()` em `base/src/userfn.php`, e são
aplicadas nas telas de inclusão, edição e exclusão de `p_ge_usuario`.

### 2.6 Criar ou redefinir senha por SQL

Use este caminho apenas quando o painel não estiver acessível. O hash precisa ser gerado pelo PHP do
servidor, com o mesmo algoritmo da aplicação.

1. Gere o hash da nova senha (troque `NovaSenha` pela senha desejada):

```bash
php -r 'echo password_hash(strtolower("NovaSenha"), PASSWORD_DEFAULT), PHP_EOL;'
```

2. Copie a saída (uma linha começando por `$2y$`) e grave no banco:

```sql
UPDATE p_ge_usuario
   SET senha = '$2y$10$SUBSTITUA_PELO_HASH_GERADO'
 WHERE nmUsuario = 'login_do_usuario';
```

3. Confira que a linha foi alterada:

```sql
SELECT idUsuario, nmUsuario, userlevel, LEFT(senha, 7) AS inicio_hash FROM p_ge_usuario WHERE nmUsuario = 'login_do_usuario';
```

4. Peça ao usuário para entrar com a nova senha e trocá-la em `/base/changepassword`.

Observações: o `strtolower` no comando reproduz a comparação sem diferenciar maiúsculas de minúsculas
da aplicação; a alteração por SQL **não** gera trilha de auditoria.

## 3. Permissões por nível

### 3.1 Onde ficam

As permissões estão em `base/src/userlevelsettings.php`, em três estruturas:

| Estrutura | Conteúdo |
|---|---|
| `$USER_LEVELS` | lista dos níveis: -2 Anonymous, 0 Default, 1 Edita, 2 Consulta |
| `$USER_LEVEL_PRIVS` | uma linha por página e por nível, com o valor numérico da permissão |
| `$USER_LEVEL_TABLES` | catálogo das páginas e tabelas, com o nome de exibição e o endereço |

Cada linha de `$USER_LEVEL_PRIVS` tem o formato:

```php
["{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_ata","1","367"],
```

ou seja: identificador da página ou tabela, nível de usuário e soma das permissões.

### 3.2 Valor das permissões

O valor é a soma das permissões desejadas (`base/src/constants.php`):

| Permissão | Valor |
|---|---|
| Incluir | 1 |
| Excluir | 2 |
| Editar | 4 |
| Listar | 8 |
| Administrar | 16 |
| Visualizar | 32 |
| Pesquisar | 64 |
| Importar | 128 |
| Consulta (lookup) | 256 |
| Push | 512 |

Combinações em uso hoje:

| Valor | Composição | Significado |
|---|---|---|
| 367 | 256+64+32+8+4+2+1 | incluir, excluir, editar, listar, ver, pesquisar e consulta |
| 360 | 256+64+32+8 | listar, ver, pesquisar e consulta, sem escrita |
| 8 | 8 | somente listar |
| 488 | 256+128+64+32+8 | consulta, importar, pesquisar, ver e listar |
| 288 | 256+32 | consulta e visualizar |
| 0 | — | sem permissão |

### 3.3 Permissões das páginas próprias do painel

| Página | -2 | 0 | 1 | 2 |
|---|---|---|---|---|
| `cadastros.php` | 0 | 0 | 8 | 8 |
| `acervo.php` | 360 | 0 | 8 | 8 |
| `biografias_admin.php` | 0 | 0 | 8 | 0 |
| `admin.php` | 0 | 0 | 367 | 360 |
| `contato.php` | 360 | 0 | 8 | 8 |

O valor 360 em `acervo.php` para o nível -2 é o que permite ao visitante abrir documentos de processo
e de benefício sem login (`Acervo::PERMISSAO_ANONIMO`). Documentos de ata não são públicos.

### 3.4 Como alterar uma permissão

1. Faça o backup do arquivo:

```bash
sudo cp -a /var/www/html/base/src/userlevelsettings.php /var/backups/userlevelsettings.php.$(date +%F-%H%M)
```

2. Abra o arquivo e localize a linha da página e do nível. Exemplo: dar ao nível 2 permissão de
   inclusão em `p_be_processo` (hoje 360) exige somar 1, ficando 361:

```php
["{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo","2","361"],
```

3. Confira a sintaxe do arquivo:

```bash
php -l /var/www/html/base/src/userlevelsettings.php
```

4. Recarregue o Apache:

```bash
sudo systemctl reload apache2
```

5. Saia e entre novamente no painel com um usuário daquele nível e confira o menu e os botões.

6. Registre a mudança no Git (seção 9).

Cuidados:

- o arquivo é código: qualquer alteração precisa entrar no repositório, senão a próxima publicação
  perde a mudança;
- não altere o valor do nível -1 para menos de 367 nas páginas administrativas, sob risco de o
  administrador perder o acesso;
- o menu respeita essas permissões: um item só aparece se o nível tiver permissão de listagem na
  página correspondente.

## 4. Página Admin e o cartão "Página de contato do site"

### 4.1 A página

Endereço: `https://prosopon.mast.br/base/admin` (menu **Administração do Banco de Dados**).

| Bloco | Conteúdo |
|---|---|
| Atalhos | botão **Cadastros** (`/base/cadastros`) e, para quem tem inclusão em processos, botão **Anexos** (`/base/acervo`) |
| Página de contato do site | só para o nível -1: e-mail de destino e e-mail de cópia do formulário de contato |
| Pacote de dados para o Zenodo | só para o nível -1 (seção 4.5): atalho para `/base/exportazenodo`, no fim da página |
| Texto introdutório | origem do banco, notação dos prefixos, tabelas em árvore, tabelas e views de consulta, links para os manuais em PDF |

### 4.2 A tabela `p_ge_config`

| Coluna | Conteúdo |
|---|---|
| `chave` | nome da configuração (chave primária) |
| `valor` | valor em texto |
| `atualizadoEm` | data e hora da última gravação, automática |

Chaves usadas hoje:

| Chave | Efeito |
|---|---|
| `contato.destino` | e-mail que recebe as mensagens do formulário de contato |
| `contato.copia` | e-mail que recebe cópia; o valor `-` significa **sem cópia** |

A tabela é criada pelo próprio sistema quando necessário: `configSiteLer()` e `configSiteGravar()` em
`base/src/userfn.php` executam `CREATE TABLE IF NOT EXISTS` antes de ler ou gravar. O SQL de criação,
para uso manual, é:

```sql
CREATE TABLE IF NOT EXISTS p_ge_config (
  chave VARCHAR(60) NOT NULL,
  valor TEXT NULL,
  atualizadoEm TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (chave)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4.3 Alterar o destino e a cópia pelo painel

1. Entre com um usuário de nível -1.
2. Abra **Administração do Banco de Dados** (`/base/admin`).
3. No cartão **Página de contato do site**, preencha:

| Campo | Regra |
|---|---|
| E-mail de destino | obrigatório e válido |
| Com cópia para (opcional) | em branco para não enviar cópia; se preenchido, precisa ser válido |

4. Clique em **Salvar**.

Resultado esperado: a mensagem "E-mails do formulário de contato atualizados." aparece no cartão.

Mensagens de erro:

| Mensagem | Causa |
|---|---|
| "Informe um e-mail de destino válido." | destino vazio ou com formato inválido |
| "O e-mail de cópia é inválido (deixe em branco para não enviar cópia)." | cópia preenchida com formato inválido |
| "Não foi possível gravar a configuração (tabela p_ge_config)." | falha de gravação no banco |

Quando o campo de cópia é salvo em branco, o sistema grava o valor `-`, que é lido como "sem cópia".

### 4.4 Conferir e alterar por SQL

```sql
SELECT chave, valor, atualizadoEm FROM p_ge_config ORDER BY chave;
```

```sql
INSERT INTO p_ge_config (chave, valor) VALUES ('contato.destino', 'destino@exemplo.br')
ON DUPLICATE KEY UPDATE valor = VALUES(valor);
```

```sql
INSERT INTO p_ge_config (chave, valor) VALUES ('contato.copia', '-')
ON DUPLICATE KEY UPDATE valor = VALUES(valor);
```

O valor `-` em `contato.copia` desliga a cópia. Qualquer outro valor precisa ser um e-mail válido.

### 4.5 Botão "Pacote de dados para o Zenodo"

**Situação em 28/12/2026: aplicado no servidor e testado pelo responsável no painel.** O botão está
no item **Pacote Zenodo**, último item de páginas do menu (antes dos grupos de tabelas), e no cartão
**Pacote de dados para o Zenodo**, no fim da página Admin, visível só para o nível -1. O código está
no repositório (commit `917dd18`, ramificação `main`, enviado ao `origin`). Antes de aplicar, o pacote
foi testado em sandbox (a geração produziu um pacote idêntico ao de 28/12/2026 e, sem login, a página
redireciona para `/login`).

O pacote de instalação (`aplicar.sh`, `zenodo-botao.patch` e `novos/`) foi removido do servidor em
28/12/2026, na limpeza das pastas de entrega; ele está preservado no arquivo cifrado do repositório
privado (`docs-originais/arquivo-removido-20261228.tar.xz.gpg`, ramo `backup-completo`). O código
aplicado está no repositório público (commit `917dd18`, ramificação `main`), que é a referência para
conferir o estado ou reaplicar em outro servidor.

#### Conferir o estado

No servidor aplicado, os arquivos estão no site: `base/controllers/ExportaZenodoController.php`,
`base/models/ExportaZenodo.php`, `base/views/ExportaZenodo.php`, `docs/banco/PacoteZenodo.php` e
`docs/banco/gerar-dump-zenodo.php`; o código aplicado é o do commit `917dd18` (ou posterior) do
repositório público.

#### Reaplicar em outro servidor

Partir do código do repositório (commit `917dd18` ou posterior). Arquivos novos:
`controllers/ExportaZenodoController.php`, `models/ExportaZenodo.php`, `views/ExportaZenodo.php`,
`docs/banco/PacoteZenodo.php` e `docs/banco/gerar-dump-zenodo.php`. Alterações:
`src/routes.php`, `src/definitions.php`, `src/userlevelsettings.php`, `views/menu.php`,
`views/Admin.php` e `lang/portuguese-prosopon.xml`. Os arquivos novos devem ficar com o dono e a
permissão de `controllers/CadastrosController.php` (legíveis pelo Apache). O `aplicar.sh` do pacote
antigo (no arquivo cifrado do repositório privado) fazia isso automaticamente: backup em
`/var/backups/prosopon/zenodo-botao_<data>_<hora>/` (espelhando `base/` e `docs/`), patch, cópia dos
arquivos novos e conferência da sintaxe PHP, do XML e da leitura pelo Apache.

Para reverter, restaurar os arquivos do backup feito na aplicação (em
`/var/backups/prosopon/zenodo-botao_<data>_<hora>/`, se existir) ou voltar ao commit anterior à
aplicação (`git checkout 917dd18^ -- base docs`).

#### Gerar o pacote pelo painel

1. Entre com um usuário de nível -1 (administrador).
2. Abra **Pacote Zenodo**, último item de páginas do menu (antes dos grupos de tabelas), ou o cartão
   **Pacote de dados para o Zenodo**, no fim da página `/base/admin`. Endereço:
   `/base/exportazenodo`.
3. Clique em **Gerar pacote e baixar .zip**. A geração leva alguns segundos, não altera o banco e não
   mostra nenhum segredo na tela. O envio é por POST com token CSRF.
4. O `.zip` baixado contém: `estrutura-prosoponf.sql`, `prosoponf-dados-AAAAMMDD.sql.gz` (data do
   dia), `dicionario-de-campos.csv`, `dicionario-de-campos.md`, `contagem-tabelas.txt`, `README.md` e
   `metadados-zenodo.json`.

O que fica de fora do arquivo de dados: as tabelas `p_ge_usuario`, `usuario`, `p_ge_audit` e
`p_ge_config`; as colunas de endereço profissional de `p_pe_lattes_usp`; o parâmetro `tokenCaptchar`
dos links Lattes; e as colunas de login de quem editou, gravadas vazias. A estrutura dessas tabelas
continua em `estrutura-prosoponf.sql`. O dump completo, com senhas, **não** é oferecido pela web: ele
fica no repositório privado da instituição (seção 8 e `docs/VERSIONAMENTO.md`, seção 7).

Usuários de nível 1, 2, 0 e o anônimo não veem o item de menu; quem abrir o endereço sem ser
administrador vê "Apenas o administrador pode gerar o pacote de dados.".

#### Depositar no Zenodo

1. Entrar em https://zenodo.org com a conta do LADHIC/MAST (a mesma da comunidade `prosopon-mast`).
2. Se o depósito de dados já existir, abrir o registro e clicar em **New version**; se ainda não
   existir, usar **New upload** e escolher o tipo **Dataset**.
3. Enviar os arquivos do `.zip`: o dump `prosoponf-dados-AAAAMMDD.sql.gz`, `estrutura-prosoponf.sql`,
   `dicionario-de-campos.csv`, `dicionario-de-campos.md` e `README.md`. (`contagem-tabelas.txt` e
   `metadados-zenodo.json` não vão para o depósito.)
4. Copiar **título, autores (com ORCID), descrição, palavras-chave, idioma e versão** de
   `metadados-zenodo.json`.
5. **Licença**: Creative Commons Zero v1.0 Universal (`cc0-1.0`).
6. **Comunidades**: Prosopon - MAST (`prosopon-mast`).
7. **Related works**: *is supplement to* — DOI `10.5281/zenodo.25362711` (código, todas as versões),
   DOI `10.5281/zenodo.25390197` (código v1.0.1) e a URL do repositório do código
   (`https://github.com/ladhic-mast/prosopon`).
8. Conferir tudo e clicar em **Publish**. **A publicação é irreversível**: um registro publicado não
   pode ser apagado, só substituído por uma nova versão.
9. Copiar o DOI do depósito e registrá-lo no `README.md` do repositório, na página
   `sobre-como-citar.html`, no `CITATION.cff` e nos checklists de `docs/VERSIONAMENTO.md` e
   `docs/PUBLICACAO-GITHUB-ZENODO.md`. Em 28/12/2026 a base já foi publicada em registro próprio (tipo
   Dataset): DOI de todas as versões `10.5281/zenodo.25725746`, versão v1.0.1 `10.5281/zenodo.25725747`.

O passo a passo completo, com a conferência dos arquivos, está em
`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6.

## 5. Trilha de auditoria (`p_ge_audit`)

### 5.1 Como funciona

A auditoria é gravada no banco (`AUDIT_TRAIL_TO_DATABASE = true` em `base/src/config.php`). Toda
inclusão, alteração e exclusão nas tabelas auditadas gera uma linha por campo alterado. A gravação
passa por `WriteAuditLog()` e `WriteAuditTrail()` em `base/src/phpfn.php`.

| Coluna | Conteúdo |
|---|---|
| `dtTransacao` | data e hora da transação |
| `script` | página que executou a operação |
| `usuario` | usuário logado; sem login, o rótulo de anônimo |
| `acao` | `A` inclusão, `U` alteração, `D` exclusão |
| `tabela` | tabela alterada |
| `campo` | campo alterado |
| `chave` | chave do registro |
| `valorAnterior` | valor antes da operação |
| `valorNovo` | valor depois da operação |

Tabelas com auditoria ativa: `p_be_ata`, `p_be_processo`, `p_be_beneficio`, `p_pe_pessoa`,
`p_in_instituicao_tree`, `p_be_localidade_tree`, `p_at_atributo`, `p_be_comissao_padrao`,
`p_be_regiao_continente`, `p_ge_usuario` e, por chamada direta da tela Anexos, `p_ge_anexo`.

Campos com `HtmlTag = PASSWORD` são mascarados: a senha nunca aparece em `valorAnterior` nem em
`valorNovo`.

### 5.2 Consultas de exemplo

Últimos 50 registros:

```sql
SELECT dtTransacao, script, usuario, acao, tabela, campo, chave, valorAnterior, valorNovo
FROM p_ge_audit
ORDER BY dtTransacao DESC, idAudit DESC
LIMIT 50;
```

Somente o acervo digital:

```sql
SELECT dtTransacao, usuario, acao, chave, valorAnterior, valorNovo
FROM p_ge_audit
WHERE tabela = 'p_ge_anexo'
ORDER BY dtTransacao DESC
LIMIT 50;
```

Exclusões de anexos em um período:

```sql
SELECT dtTransacao, usuario, chave, valorAnterior
FROM p_ge_audit
WHERE tabela = 'p_ge_anexo' AND acao = 'D'
  AND dtTransacao >= '2026-11-01'
ORDER BY dtTransacao DESC;
```

Tudo o que um usuário fez em um dia:

```sql
SELECT dtTransacao, script, acao, tabela, campo, chave, valorAnterior, valorNovo
FROM p_ge_audit
WHERE usuario = 'login_do_usuario'
  AND dtTransacao >= '2026-12-01' AND dtTransacao < '2026-12-02'
ORDER BY dtTransacao;
```

Alterações de uma ata específica:

```sql
SELECT dtTransacao, usuario, acao, campo, valorAnterior, valorNovo
FROM p_ge_audit
WHERE tabela = 'p_be_ata' AND chave = '1015'
ORDER BY dtTransacao;
```

Resumo por tabela e por ação no mês corrente:

```sql
SELECT tabela, acao, COUNT(*) AS registros
FROM p_ge_audit
WHERE dtTransacao >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
GROUP BY tabela, acao
ORDER BY tabela, acao;
```

Volume por mês, para dimensionar a manutenção:

```sql
SELECT DATE_FORMAT(dtTransacao, '%Y-%m') AS mes, COUNT(*) AS registros
FROM p_ge_audit
GROUP BY mes
ORDER BY mes DESC;
```

A mesma consulta está disponível no painel em **Segurança → Auditoria** (`/base/pgeauditlist`).

## 6. Manutenção do acervo digital

### 6.1 Estrutura

| Caminho | Conteúdo |
|---|---|
| `/var/lib/prosopon/acervo/atas` | documentos de atas |
| `/var/lib/prosopon/acervo/processos` | documentos de processos **e de benefícios** |
| `/var/lib/prosopon/acervo/lixeira` | arquivos excluídos, renomeados como `AAAAMMDD-HHMMSS_<nomeArquivo>` |
| `/var/lib/prosopon/acervo/pendente` | arquivos temporários do envio pelo formulário de cadastro |

Pastas com dono `www-data:www-data` e modo `750`; arquivos com modo `0640`. Como nada fica sob
`/var/www/html`, não existe endereço direto para um documento.

Recriar a estrutura, se necessário:

```bash
sudo mkdir -p /var/lib/prosopon/acervo/atas /var/lib/prosopon/acervo/processos \
              /var/lib/prosopon/acervo/lixeira /var/lib/prosopon/acervo/pendente
sudo chown -R www-data:www-data /var/lib/prosopon/acervo
sudo chmod 750 /var/lib/prosopon/acervo /var/lib/prosopon/acervo/atas \
               /var/lib/prosopon/acervo/processos /var/lib/prosopon/acervo/lixeira \
               /var/lib/prosopon/acervo/pendente
sudo find /var/lib/prosopon/acervo -type f -exec chmod 640 {} \;
```

### 6.2 A tabela `p_ge_anexo`

| Coluna | Conteúdo |
|---|---|
| `idAnexo` | chave primária, automática |
| `tipo` | `ata`, `processo` ou `beneficio` |
| `IDnumeroAta` | ata do documento (0 ou nulo quando não há) |
| `IDnumeroProcesso` | processo do documento |
| `idGeral` | benefício, quando o tipo é `beneficio` |
| `categoria` | `relatorio`, `prestacao_contas`, `planilha_acompanhamento`, `outro` ou nulo nos anexos antigos |
| `identificador` | parte do nome do arquivo |
| `proveniencia` | origem do documento |
| `nomeArquivo` | nome no disco, único |
| `nomeOriginal` | nome enviado pelo usuário |
| `tamanho` | tamanho em bytes |
| `sha256` | hash do conteúdo, usado para recusar duplicidade |
| `usuario` | quem enviou |
| `dtInclusao` | data e hora da inclusão |

### 6.3 Consultas de conferência

```sql
SHOW COLUMNS FROM p_ge_anexo;
```

Documentos de uma ata:

```sql
SELECT idAnexo, tipo, IDnumeroProcesso, identificador, nomeArquivo, tamanho, usuario, dtInclusao
FROM p_ge_anexo
WHERE IDnumeroAta = 1015
ORDER BY dtInclusao;
```

Documentos de um processo:

```sql
SELECT idAnexo, tipo, IDnumeroAta, categoria, identificador, nomeArquivo, tamanho, usuario, dtInclusao
FROM p_ge_anexo
WHERE IDnumeroProcesso = 15126
ORDER BY dtInclusao;
```

Documentos de um benefício:

```sql
SELECT idAnexo, IDnumeroProcesso, categoria, nomeArquivo, tamanho, usuario, dtInclusao
FROM p_ge_anexo
WHERE tipo = 'beneficio' AND idGeral = 12345
ORDER BY dtInclusao;
```

Totais por tipo:

```sql
SELECT tipo, COUNT(*) AS anexos, SUM(tamanho) AS bytes
FROM p_ge_anexo
GROUP BY tipo;
```

Documentos cuja ata não existe mais (não deve ocorrer, pois a exclusão é bloqueada):

```sql
SELECT ax.idAnexo, ax.tipo, ax.IDnumeroAta, ax.nomeArquivo
FROM p_ge_anexo ax
LEFT JOIN p_be_ata a ON a.IDnumeroAta = ax.IDnumeroAta
WHERE ax.IDnumeroAta > 0 AND a.IDnumeroAta IS NULL;
```

Documentos de processo sem processo correspondente:

```sql
SELECT ax.idAnexo, ax.IDnumeroProcesso, ax.nomeArquivo
FROM p_ge_anexo ax
LEFT JOIN p_be_processo p ON p.IDnumeroProcesso = ax.IDnumeroProcesso
WHERE ax.tipo = 'processo' AND ax.IDnumeroProcesso > 0 AND p.IDnumeroProcesso IS NULL;
```

Documentos de benefício sem benefício correspondente:

```sql
SELECT ax.idAnexo, ax.idGeral, ax.nomeArquivo
FROM p_ge_anexo ax
LEFT JOIN p_be_beneficio b ON b.idGeral = ax.idGeral
WHERE ax.tipo = 'beneficio' AND b.idGeral IS NULL;
```

Duplicidade de conteúdo no mesmo vínculo (o envio já recusa; a consulta serve de conferência):

```sql
SELECT sha256, tipo, IDnumeroAta, IDnumeroProcesso, idGeral, COUNT(*) AS ocorrencias
FROM p_ge_anexo
GROUP BY sha256, tipo, IDnumeroAta, IDnumeroProcesso, idGeral
HAVING COUNT(*) > 1;
```

Anexos antigos sem tipo de documento:

```sql
SELECT COUNT(*) AS sem_categoria FROM p_ge_anexo WHERE categoria IS NULL OR categoria = '';
```

### 6.4 Registros cujo arquivo não está no disco

Não há verificação automática. O procedimento é manual e compara banco e disco.

1. Liste os nomes gravados no banco:

```bash
sudo mysql -N -B prosoponf -e "SELECT CONCAT(tipo, ' ', nomeArquivo) FROM p_ge_anexo ORDER BY tipo, nomeArquivo" > /tmp/anexos_banco.txt
```

2. Liste os arquivos em disco:

```bash
sudo ls -1 /var/lib/prosopon/acervo/atas > /tmp/anexos_atas.txt
sudo ls -1 /var/lib/prosopon/acervo/processos > /tmp/anexos_processos.txt
```

3. Compare nome a nome:

```bash
sudo mysql -N -B prosoponf -e "SELECT nomeArquivo FROM p_ge_anexo ORDER BY nomeArquivo" > /tmp/anexos_nomes.txt
sudo cat /tmp/anexos_atas.txt /tmp/anexos_processos.txt | sort -u > /tmp/anexos_disco.txt
comm -23 <(sort -u /tmp/anexos_nomes.txt) /tmp/anexos_disco.txt
```

As linhas devolvidas pelo último comando são registros sem arquivo. Na tela `/acervo`, esses
registros aparecem com a mensagem "O arquivo <nome> não foi encontrado no acervo."

4. Corrija de uma das duas formas:

   - **restaurar o arquivo** a partir do backup (seção 8) e conferir o dono e o modo:

```bash
sudo chown www-data:www-data /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
sudo chmod 640 /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
```

   - **excluir o registro órfão**, depois de confirmar que o arquivo não existe em nenhum backup:

```sql
DELETE FROM p_ge_anexo WHERE idAnexo = 999;
```

A exclusão por SQL **não** grava a trilha de auditoria nem move arquivo para a lixeira. Prefira a
exclusão pela tela `/acervo` sempre que possível.

### 6.5 Recuperar um arquivo da lixeira

A exclusão pela tela apaga o registro do banco e deixa o arquivo em
`/var/lib/prosopon/acervo/lixeira` com o prefixo `AAAAMMDD-HHMMSS_`. A recuperação é manual.

1. Localize o arquivo:

```bash
sudo ls -l /var/lib/prosopon/acervo/lixeira | grep 1015_1970-03-24_15126-69_relatorio.pdf
```

2. Devolva o arquivo à pasta do tipo, sem o prefixo de data e hora:

```bash
sudo mv /var/lib/prosopon/acervo/lixeira/20261218-153012_1015_1970-03-24_15126-69_relatorio.pdf \
        /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
sudo chown www-data:www-data /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
sudo chmod 640 /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
```

3. Recalcule o hash e o tamanho:

```bash
sha256sum /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
stat -c %s /var/lib/prosopon/acervo/processos/1015_1970-03-24_15126-69_relatorio.pdf
```

4. Reinsira o registro, com os valores devolvidos pelos dois comandos:

```sql
INSERT INTO p_ge_anexo
  (tipo, IDnumeroAta, IDnumeroProcesso, idGeral, categoria, identificador, proveniencia,
   nomeArquivo, nomeOriginal, tamanho, sha256, usuario)
VALUES
  ('processo', 1015, 15126, NULL, 'relatorio', '15126-69_relatorio', NULL,
   '1015_1970-03-24_15126-69_relatorio.pdf', 'relatorio.pdf', 129179,
   'COLE_AQUI_O_SHA256', 'login_do_administrador');
```

5. Confira na tela `/acervo` que o documento aparece e abre.

O `idAnexo` é automático e o `dtInclusao` recebe a data da reinserção. Esse `INSERT` **não** gera
trilha de auditoria.

## 7. Dados que exigem SQL

Alguns ajustes não têm tela no painel e são feitos por SQL. Sempre faça o backup da seção 8 antes.

### 7.1 Renomear uma comissão

A comissão "---" foi renomeada para "Informação não identificada" em 11/12/2026. O mesmo
procedimento serve para qualquer renomeação.

1. Confira o registro:

```sql
SELECT idComissaoPadrao, comissaoPadrao, idAreaCon FROM p_be_comissao_padrao ORDER BY idComissaoPadrao;
```

2. Renomeie:

```sql
UPDATE p_be_comissao_padrao
   SET comissaoPadrao = 'Informação não identificada'
 WHERE idComissaoPadrao = 0;
```

3. Confira o resultado e a quantidade de benefícios que usam a comissão:

```sql
SELECT cp.idComissaoPadrao, cp.comissaoPadrao, COUNT(b.idGeral) AS beneficios
FROM p_be_comissao_padrao cp
LEFT JOIN p_be_beneficio b ON b.IDcomissao = cp.idComissaoPadrao
GROUP BY cp.idComissaoPadrao, cp.comissaoPadrao
ORDER BY cp.idComissaoPadrao;
```

O filtro de comissão da pesquisa pública e a coluna Comissão dos cadastros passam a mostrar o novo
nome imediatamente, porque leem a mesma tabela.

### 7.2 Preencher `arquivoZenith` em massa

O campo `p_be_ata.arquivoZenith` guarda o nome do PDF da ata no acervo do Zenith. Ele é usado pelo
link "Texto da ata" da ficha pública; quando está vazio, o sistema usa o padrão histórico
`CNPq.T.1.2.002_<ano>.pdf`. O campo **não** está no formulário de inclusão nem de edição da ata: é
exibido como coluna na aba Atas de Cadastros e só é gravado por SQL.

1. Veja a situação atual:

```sql
SELECT COUNT(*) AS atas, SUM(arquivoZenith IS NULL OR arquivoZenith = '') AS sem_arquivo
FROM p_be_ata;
```

2. Preencha todas as atas vazias com o padrão histórico do ano da ata:

```sql
UPDATE p_be_ata
   SET arquivoZenith = CONCAT('CNPq.T.1.2.002_', YEAR(dtAta), '.pdf')
 WHERE arquivoZenith IS NULL OR arquivoZenith = '';
```

3. Preencha uma ata específica com um arquivo diferente:

```sql
UPDATE p_be_ata SET arquivoZenith = 'CNPq.T.1.2.002_1968.pdf' WHERE IDnumeroAta = 1015;
```

4. Confira:

```sql
SELECT IDnumeroAta, numeroAta, dtAta, arquivoZenith FROM p_be_ata ORDER BY numeroAta DESC LIMIT 20;
```

O valor pode ser apenas o nome do arquivo ou um endereço completo começando por `http://` ou
`https://`; nos dois casos o link da ficha é montado corretamente.

### 7.3 Outros ajustes de dados já aplicados

| Ajuste | SQL |
|---|---|
| Comissão "---" para "Informação não identificada" | `UPDATE p_be_comissao_padrao SET comissaoPadrao = 'Informação não identificada' WHERE idComissaoPadrao = 0;` |
| Criação de `p_ge_config` com os valores iniciais | ver seção 4.2 e 4.4 |
| Coluna `provenienciaAta` em `p_be_beneficio` | `ALTER TABLE p_be_beneficio ADD COLUMN provenienciaAta VARCHAR(255) NULL DEFAULT NULL;` |
| Coluna `categoria` e `idGeral` em `p_ge_anexo` | `ALTER TABLE p_ge_anexo ADD COLUMN categoria VARCHAR(40) NULL DEFAULT NULL, ADD COLUMN idGeral INT NULL DEFAULT NULL, ADD INDEX idx_anexo_idgeral (idGeral);` |
| Coluna `proveniencia` em `p_ge_anexo` | `ALTER TABLE p_ge_anexo ADD COLUMN proveniencia VARCHAR(255) NULL DEFAULT NULL;` |
| Coluna `arquivoZenith` em `p_be_ata` | `ALTER TABLE p_be_ata ADD COLUMN arquivoZenith VARCHAR(255) NULL DEFAULT NULL;` |
| Coluna `nmRelacionado` em `p_in_instituicao_tree` | `ALTER TABLE p_in_instituicao_tree ADD COLUMN nmRelacionado VARCHAR(255) NULL DEFAULT NULL;` |
| Coluna `infoComplementar` em `p_be_beneficio` | `ALTER TABLE p_be_beneficio ADD COLUMN infoComplementar TEXT NULL;` |

Antes de executar qualquer `ALTER TABLE`, confira se a coluna já existe:

```sql
SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'prosoponf' AND TABLE_NAME = 'p_ge_anexo'
ORDER BY ORDINAL_POSITION;
```

## 8. Backup e restauração

O acervo só é recuperável com o banco e a pasta juntos. O backup completo tem cinco partes: banco,
acervo, biografias, certificados e código.

### 8.1 Backup

1. Crie a pasta do dia:

```bash
sudo mkdir -p /var/backups/prosopon/$(date +%F)
```

2. Banco completo:

```bash
sudo mysqldump --single-transaction --routines --triggers --default-character-set=utf8mb4 \
  prosoponf | gzip > /var/backups/prosopon/$(date +%F)/prosoponf_$(date +%F).sql.gz
```

3. Somente a tabela de metadados do acervo (cópia pequena, útil para conferência):

```bash
sudo mysqldump --single-transaction prosoponf p_ge_anexo \
  | gzip > /var/backups/prosopon/$(date +%F)/p_ge_anexo_$(date +%F).sql.gz
```

4. Acervo digital:

```bash
sudo tar czf /var/backups/prosopon/$(date +%F)/acervo_$(date +%F).tar.gz -C /var/lib/prosopon acervo
```

5. Biografias:

```bash
sudo tar czf /var/backups/prosopon/$(date +%F)/biografias_$(date +%F).tar.gz -C /var/www/html/base files
```

6. Certificados:

```bash
sudo tar czf /var/backups/prosopon/$(date +%F)/letsencrypt_$(date +%F).tar.gz -C /etc letsencrypt
```

7. Código, com o histórico do Git:

```bash
cd /var/www/html && sudo tar czf /var/backups/prosopon/$(date +%F)/codigo_$(date +%F).tar.gz \
  --exclude=base/vendor --exclude=base/node_modules --exclude=base/upload .
```

8. Confira o resultado:

```bash
sudo ls -lh /var/backups/prosopon/$(date +%F)/
```

Resultado esperado: seis arquivos `.tar.gz` ou `.sql.gz` com tamanho maior que zero. Se algum estiver
com zero byte, o comando falhou: verifique espaço em disco com `df -h` e a permissão de leitura da
pasta de origem.

O backup precisa incluir `/var/www/html/.git`: o projeto do PHPMaker não está disponível no servidor e
o histórico do Git é a única forma de comparar e reaplicar as alterações manuais.

### 8.2 Restauração

1. Pare o Apache para evitar gravação durante a restauração:

```bash
sudo systemctl stop apache2
```

2. Restaure o banco:

```bash
gunzip -c /var/backups/prosopon/AAAA-MM-DD/prosoponf_AAAA-MM-DD.sql.gz | sudo mysql prosoponf
```

3. Restaure o acervo:

```bash
sudo tar xzf /var/backups/prosopon/AAAA-MM-DD/acervo_AAAA-MM-DD.tar.gz -C /var/lib/prosopon
sudo chown -R www-data:www-data /var/lib/prosopon/acervo
sudo chmod 750 /var/lib/prosopon/acervo /var/lib/prosopon/acervo/atas \
               /var/lib/prosopon/acervo/processos /var/lib/prosopon/acervo/lixeira \
               /var/lib/prosopon/acervo/pendente
sudo find /var/lib/prosopon/acervo -type f -exec chmod 640 {} \;
```

4. Restaure as biografias:

```bash
sudo tar xzf /var/backups/prosopon/AAAA-MM-DD/biografias_AAAA-MM-DD.tar.gz -C /var/www/html/base
sudo chown -R www-data:www-data /var/www/html/base/files
```

5. Restaure os certificados, se necessário:

```bash
sudo tar xzf /var/backups/prosopon/AAAA-MM-DD/letsencrypt_AAAA-MM-DD.tar.gz -C /etc
sudo systemctl reload nginx 2>/dev/null || true
```

6. Restaure o código, se necessário:

```bash
sudo tar xzf /var/backups/prosopon/AAAA-MM-DD/codigo_AAAA-MM-DD.tar.gz -C /var/www/html
```

7. Suba o Apache e confira:

```bash
sudo systemctl start apache2
sudo apachectl configtest
curl -s -o /dev/null -w "%{http_code}\n" https://prosopon.mast.br/
```

Resultado esperado: `Syntax OK` no teste de configuração e `200` na última linha.

8. Confira no painel que a lista de anexos abre e que um documento de teste é entregue:

```bash
curl -s -o /dev/null -w "%{http_code} %{content_type}\n" "https://prosopon.mast.br/base/acervo?baixar=3"
```

Se o código de resposta for `302`, o anexo exige login: entre no painel e repita pela tela.

### 8.3 Frequência e retenção

| Item | Recomendação |
|---|---|
| Banco | diário |
| Acervo e biografias | diário, junto com o banco |
| Certificados | após cada renovação |
| Código | a cada entrega publicada e após cada alteração manual |
| Retenção | no mínimo 30 cópias diárias e uma cópia mensal por 12 meses |
| Cópia externa | guardar uma cópia fora do servidor do MAST |

## 9. Publicar uma nova versão e registrar mudanças

### 9.1 Registrar a mudança no Git

1. Veja o que mudou:

```bash
cd /var/www/html && git status
```

2. Confira que nenhum segredo entrou na lista. Os caminhos abaixo precisam continuar fora do Git:
   `base/src/segredos.php`, `base/files/`, `base/vendor/`, `base/upload/`, `base/node_modules/`.

3. Adicione apenas os arquivos da mudança:

```bash
cd /var/www/html && git add docs/02-manual-do-usuario.md docs/03-manual-de-administracao.md
```

4. Grave a mudança com uma descrição curta:

```bash
cd /var/www/html && git commit -m "Documentacao: manual do usuario e manual de administracao"
```

5. Crie a etiqueta da versão (formato `vMAIOR.MENOR.CORREÇÃO`; `v1.1.0` para entrega nova, `v1.0.1` para correção):

```bash
cd /var/www/html && git tag -a v1.1.0 -m "Prosopon v1.1.0 (Entrega 04)"
```

6. Envie para o GitHub:

```bash
cd /var/www/html && git push origin main && git push origin v1.1.0
```

7. Confira:

```bash
cd /var/www/html && git log --oneline -5 && git tag -l && git remote -v
```

Resultado esperado: o commit novo no topo do log, a etiqueta nova na lista e o remoto `origin`
apontando para `https://github.com/ladhic-mast/prosopon.git`.

### 9.2 Publicar a versão no GitHub e no Zenodo

O passo a passo completo, com as conferências de segurança, as licenças, os metadados e a criação da
Release que gera o DOI, está em `docs/PUBLICACAO-GITHUB-ZENODO.md`. A rotina de etiquetas por entrega
está em `docs/VERSIONAMENTO.md`.

Resumo da ordem:

1. conferir que `base/src/segredos.php`, `base/vendor/` e `base/upload/` não aparecem no repositório;
2. rodar `git status` e confirmar que não há segredo no que será publicado;
3. criar a Release no GitHub com a etiqueta da versão (`vX.Y.Z`);
4. confirmar no Zenodo o depósito gerado pela integração e o DOI novo;
5. enviar manualmente ao Zenodo o dump do banco, a estrutura e o dicionário de campos, porque a
   integração arquiva apenas o código — pelo botão do painel (seção 4.5), ou pelo
   script `docs/banco/gerar-dump-zenodo.php` (`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6);
6. atualizar `README.md` e `CITATION.cff` com o DOI, quando ele mudar.

Situação atual da publicação, conferida em 28/12/2026:

| Item | Valor |
|---|---|
| Repositório | `https://github.com/ladhic-mast/prosopon`, remoto `origin`, ramificação `main` |
| Etiquetas | históricas `entrega-03` a `entrega-03-r4` (não renomear); nova regra: `vX.Y.Z` |
| Release | v1.0.1 (anterior: v1.0.0) |
| DOI de todas as versões | 10.5281/zenodo.25362711 |
| DOI da versão v1.0.1 | 10.5281/zenodo.25390197 |
| DOI da versão v1.0.0 | 10.5281/zenodo.25362712 |
| DOI do conjunto de dados | Registro próprio (tipo Dataset): DOI de todas as versões 10.5281/zenodo.25725746; versão v1.0.1, base de 28/12/2026: 10.5281/zenodo.25725747 |
| Comunidade no Zenodo | `prosopon-mast` |
| Licenças | MIT para o código; CC0 1.0 para os dados; CC BY 4.0 para textos, biografias e documentação |
| Repositório privado interno | configurado em 28/12/2026 (`docs/VERSIONAMENTO.md`, seção 7) |
| Botão do pacote de dados | aplicado no servidor e testado no painel em 28/12/2026 (commit `917dd18`; seção 4.5) |

Tabelas que **não** devem entrar em dump público: `p_ge_usuario`, `usuario`, `p_ge_audit` e, por
precaução, `p_ge_config`.

### 9.3 Aviso sobre regeneração pelo PHPMaker

O projeto `.pmp` do PHPMaker não está disponível no servidor. Todo o código foi escrito à mão sobre os
arquivos gerados. Regerar o projeto no PHPMaker sobrescreve as validações, a auditoria, a página
Cadastros, o Acervo digital, os anexos nos formulários, o cadastro de benefício reduzido e as
correções seguintes. Antes de qualquer regeneração, faça o backup da seção 8 e compare o resultado com
o histórico do Git.

## 10. O que não foi confirmado

| Item | Situação |
|---|---|
| Credenciais do MySQL | não há acesso ao banco nesta consolidação; as consultas foram escritas a partir do código e das estruturas descritas nas fontes |
| Conteúdo real de `p_ge_config` | a leitura depende do banco; os valores padrão do código são `mast@ecj.com.br` (destino) e `suporte-prosopon@mast.br` (cópia) |
| Preenchimento de `arquivoZenith` | nenhuma ata tinha o campo preenchido na última verificação; todas usavam o padrão histórico |
| Renovação dos certificados | o procedimento de renovação depende da configuração do servidor do MAST |
| Recebimento de dados no painel do Google Tag Manager | depende do MAST |
| Botão "Pacote de dados para o Zenodo" | aplicado no servidor em 28/12/2026 e testado pelo responsável no painel; o `.zip` gerado em produção não foi comparado arquivo a arquivo com o pacote de 28/12/2026 gerado pela linha de comando (seção 4.5) |
| DOI do conjunto de dados | Registro próprio (tipo Dataset), publicado em 28/12/2026: DOI de todas as versões 10.5281/zenodo.25725746; versão v1.0.1 10.5281/zenodo.25725747 |
| Envio de e-mail do formulário de contato | testado pelo responsável em 17/12/2026; a senha de app da conta não aparece em nenhum documento nem no código versionado |
