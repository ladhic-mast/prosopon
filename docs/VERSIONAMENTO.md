# Versionamento seguro e publicação (GitHub e Zenodo/LADHIC)

Atualizado em 28/12/2026. Publicação detalhada em `docs/PUBLICACAO-GITHUB-ZENODO.md`.

Este documento descreve como o projeto é versionado para que nenhuma entrega seja perdida ou
sobrescrita, e como publicar o código sanitizado, os manuais, a estrutura do banco e o dicionário de
campos no GitHub e no Zenodo.

## Regra de etiquetas (padrão adotado em 18/12/2026)

| Tipo | Formato | Quando usar |
|---|---|---|
| Versão publicada (**padrão daqui em diante**) | `vMAIOR.MENOR.CORREÇÃO`, ex.: `v1.1.0` | Toda publicação no GitHub (Release) e no Zenodo |
| Funcionalidade nova ou entrega nova | sobe o número do meio: `v1.0.0` para `v1.1.0` | Ex.: Entrega 04 |
| Correção sem funcionalidade nova | sobe o último número: `v1.1.0` para `v1.1.1` | Ex.: ajuste de texto, bug |
| Mudança que quebra compatibilidade (estrutura do banco, por exemplo) | sobe o primeiro número: `v2.0.0` | A critério do MAST |
| Históricas (**não renomear nem mover**) | `entrega-03`, `entrega-03-r1` a `entrega-03-r4` | Já criadas antes da Release `v1.0.0`; permanecem como estão |

- O número da entrega continua existindo, mas vai no **título** da Release, na mensagem da etiqueta e
  na documentação (ex.: etiqueta `v1.1.0`, título "Prosopon v1.1.0 (Entrega 04)").
- Não se criam mais etiquetas `entrega-NN`. A `v1.0.0` corresponde à Entrega 03 (a etiqueta `v1.0.0` foi criada
  pela Release no GitHub; antes de criar novas etiquetas, rode `git fetch --tags`).
- Uma etiqueta nunca é movida nem sobrescrita; se errar, crie a próxima (`v1.1.1`).

## 1. Situação atual

| Item | Situação |
|---|---|
| Repositório Git | Criado na raiz do site (`/var/www/html`), ramificação `main`, enviada ao GitHub (`ladhic-mast/prosopon`); guia de publicação em `docs/PUBLICACAO-GITHUB-ZENODO.md` |
| Etiquetas | Históricas: `entrega-03`, `entrega-03-r1` (troca da tag do Google e documentação), `entrega-03-r2` (segurança: hash de senhas, banco local, porta do banco fechada), `entrega-03-r3`, `entrega-03-r4`. Releases publicadas: `v1.0.0` e `v1.0.1` |
| Autor dos commits | Equipe Prosopon `<prosopon@mast.br>` |
| Repositório remoto (GitHub) | `https://github.com/ladhic-mast/prosopon`, remoto `origin`, ramificação `main` |
| Zenodo | Releases `v1.0.0` e `v1.0.1` arquivadas pela integração GitHub-Zenodo. DOI de todas as versões: 10.5281/zenodo.25362711; DOI da `v1.0.0`: 10.5281/zenodo.25362712; DOI da `v1.0.1`: 10.5281/zenodo.25390197; registro próprio da base de dados (tipo Dataset, publicado em 28/12/2026): DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1 10.5281/zenodo.25725747. Comunidade `prosopon-mast` (envio do registro à comunidade é manual) |
| Licenças | MIT (código), CC0 1.0 (dados) e CC BY 4.0 (textos, biografias e documentação) |
| Credenciais no código | Retiradas. Ficam em `base/src/segredos.php`, que **não** é versionado (listado no `.gitignore`) |
| Repositório privado interno | Configurado em 28/12/2026 (seção 7): ramo `codigo` com o código público e ramo `backup-completo` com o material cifrado de recuperação |
| Pacote de dados para o Zenodo | Gerado e conferido em 28/12/2026 e publicado no Zenodo no mesmo dia em registro próprio (tipo Dataset; DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1 10.5281/zenodo.25725747); botão no painel aplicado no servidor e testado em 28/12/2026 (commit `917dd18`) |

O histórico também existe neste servidor, no diretório Git separado `/home/dev/prosopon.git` (o
`/var/www/html/.git` é só um arquivo que aponta para ele): o backup deve incluir esse diretório. O
`.git` e a pasta `docs` não são servidos pela web (resposta 403 desde 01/12/2026).

## 2. Credenciais: nada de segredo no repositório

- As senhas e chaves (banco, administrador, API, JWT, SMTP) estão em `base/src/segredos.php`. Existe
  um modelo sem valores em `base/src/segredos.exemplo.php`, que pode ser versionado.
- `.gitignore` atual:

  ```
  base/src/segredos.php
  base/src/config.developmentx.php
  base/src/userfnold.php
  base/files/
  base/vendor/
  base/node_modules/
  base/upload/
  .abacusai/
  *.bak
  *.save
  *.log
  *.sql.gz
  docs/banco/*.sql
  docs/banco/*.sql.gz
  docs/banco/*.csv
  docs/banco/*.md
  ```

  As quatro últimas linhas impedem que um pacote gerado por engano dentro de `docs/banco/` entre no
  Git. Os scripts `docs/banco/gerar-dump-zenodo.php` e `docs/banco/PacoteZenodo.php` são versionados.

- Antes de cada publicação, confira que nenhum valor de `segredos.php` aparece nos arquivos
  versionados.
- Senhas de usuários do sistema ficam em hash na tabela `p_ge_usuario` (desde 01/12/2026). Mesmo assim,
  **essa tabela não deve ir em dumps públicos** (seção 5).

## 3. Rotina de cada entrega

```bash
cd /var/www/html
git status
git add <arquivos da entrega>
git commit -m "Entrega 04: descricao curta"
git tag -a v1.1.0 -m "Prosopon v1.1.0 (Entrega 04)"
git push origin main --tags
```

- Cada publicação recebe uma etiqueta de versão (`v1.1.0`, `v1.1.1`, ...), conforme a regra no início
  deste documento, e uma Release no GitHub. Nenhuma etiqueta é movida ou sobrescrita.
- Voltar a uma versão (somente leitura): `git checkout v1.0.0` (ou `entrega-03-r4` para as históricas);
  retornar com `git checkout main`.
- Antes do commit, conferir com `git diff --cached` que não há senha nem chave.

## 4. Publicar no GitHub

Concluído: o repositório `ladhic-mast/prosopon` existe, o histórico foi enviado e as Releases `v1.0.0`
e `v1.0.1` foram criadas. Nas publicações seguintes, siga a rotina da seção 3 e crie a Release no GitHub conforme
`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 9. A autenticação no servidor deve ser por chave SSH de
implantação ou token restrito a este repositório; **nunca compartilhar a senha da conta do GitHub**.

Conferir depois de cada envio, no próprio GitHub, que `base/src/segredos.php` não aparece.

## 5. Publicar no Zenodo: como funciona

O Zenodo é um repositório de dados e código do CERN que dá **DOI** (identificador permanente e
citável) a cada depósito. Dois conceitos:

- **Depósito (record):** conjunto de arquivos com descrição e DOI. Cada nova publicação é uma
  **nova versão** do mesmo depósito: o DOI "conceito" permanece o mesmo e cada versão ganha um DOI
  próprio.
- **Comunidade `prosopon-mast`:** coleção do Zenodo que reúne os registros do projeto. A v1.0.0
  foi enviada manualmente; a v1.0.1 herdou a comunidade automaticamente. Conferir a cada versão nova
  (`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 7).

Caminho adotado: a integração GitHub-Zenodo. A cada Release criada no GitHub, o Zenodo arquiva o código
e gera o DOI da versão (o DOI de todas as versões não muda). Ela arquiva apenas o código, não o dump do
banco, que é anexado manualmente. Nunca compartilhar senha da conta do Zenodo.

### Preparar os arquivos

O pacote de dados (estrutura, dump sanitizado, dicionário, contagem, `README.md` e
`metadados-zenodo.json`) é gerado pelo script `docs/banco/gerar-dump-zenodo.php`, que usa a lógica de
`docs/banco/PacoteZenodo.php` (fonte única, a mesma do botão do painel) e substitui o `mysqldump`
manual usado até 28/12/2026. O comando antigo deixava passar `p_ge_config` (e-mail do formulário de
contato), os endereços dos currículos Lattes, o `tokenCaptchar` dos links e os logins de quem editou; o
script exclui ou limpa tudo isso e confere o pacote no fim.

1. Gerar o pacote numa pasta **fora** do repositório (o script recusa pasta dentro de `/var/www/html`;
   os dumps não entram no Git):

   ```bash
   cd /var/www/html
   mkdir -p ~/zenodo-dados
   php docs/banco/gerar-dump-zenodo.php ~/zenodo-dados
   ```

   O script roda só em linha de comando, lê a senha de `base/src/segredos.php` (chave
   `db.prosopon.mast.br.pass`) e grava `estrutura-prosoponf.sql`, `prosoponf-dados-AAAAMMDD.sql.gz`
   (data do dia da geração), `dicionario-de-campos.csv`, `dicionario-de-campos.md`,
   `contagem-tabelas.txt`, `README.md` e `metadados-zenodo.json`. O mesmo pacote pode ser gerado pelo
   painel, em **Pacote Zenodo** (`/base/exportazenodo`), último item de páginas do menu (antes dos grupos de tabelas)
   (`docs/03-manual-de-administracao.md`, seção 4.5).

2. O que fica de fora do arquivo de dados: as tabelas `p_ge_usuario` e `usuario` (têm a coluna `senha`),
   `p_ge_audit` (nomes de login de quem editou) e `p_ge_config` (e-mail de destino do formulário de
   contato); as colunas de endereço profissional de `p_pe_lattes_usp` (`CEP`,
   `CidadeEnderecoProfissional`, `EstadoEnderecoProfissional`, `PaisEnderecoProfissional`); o
   parâmetro `tokenCaptchar` dos links Lattes; e as colunas de login de quem editou
   (`p_ge_anexo.usuario`, `p_pe_superado.por`, `p_pe_superado_revertido.por`, `p_in_superada.por`,
   `p_be_localidade_superada.por`), gravadas vazias. A estrutura dessas tabelas continua em
   `estrutura-prosoponf.sql`. O dump contém o campo `arquivoZenith` de `p_be_ata` e `proveniencia` de
   `p_ge_anexo`.

3. Conferir antes de publicar:

   ```bash
   cd ~/zenodo-dados
   gzip -t prosoponf-dados-*.sql.gz
   zcat prosoponf-dados-*.sql.gz | grep -c "INSERT INTO \`p_ge_usuario\`\|INSERT INTO \`usuario\`\|INSERT INTO \`p_ge_audit\`\|INSERT INTO \`p_ge_config\`"   # 0
   zcat prosoponf-dados-*.sql.gz | grep -c "tokenCaptchar"   # 0
   ```

   Em 28/12/2026 o pacote foi gerado e conferido (33 tabelas, 38 views, 245.339 linhas; 0 ocorrências
   das exclusões acima), com `README.md`, `metadados-zenodo.json` e `PASSOS-ZENODO.md`; a cópia local
   foi removida na limpeza de 28/12/2026 e o pacote pode ser regerado pelo script ou pelo botão do
   painel. **Publicado no Zenodo em 28/12/2026** em
   registro próprio (tipo Dataset): DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1
   10.5281/zenodo.25725747.

4. Código sanitizado: `git archive --format=zip -o prosopon-v1.0.0.zip v1.0.0`
   (inclui só arquivos versionados, portanto sem `segredos.php`).

5. Manuais: `README.md` e os arquivos de `docs/` (histórico das entregas, manual do usuário, manual de administração e este documento).

### Publicar

1. O pacote de dados foi publicado em 28/12/2026 em **registro próprio, separado do código** (tipo
   Dataset, DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1 10.5281/zenodo.25725747,
   arquivo `prosopon-dados-20261228.zip`). Para uma base nova, abrir o registro da base
   (https://doi.org/10.5281/zenodo.25725746) e usar **New version**; para um depósito separado,
   **New upload** com o tipo **Dataset**. Licença `cc0-1.0`, comunidade `prosopon-mast` e, em
   "Related works", o DOI conceito do código (`10.5281/zenodo.25362711`). Passo a passo em
   `docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6.3.
2. Preencher a descrição, a versão (ex.: "v1.0.1, dados de 28/12/2026") e conferir autores, licença e
   comunidade.
3. Publicar. O Zenodo mostra o DOI da versão; registrar esse DOI no `README.md` do repositório, no
   `CITATION.cff` e na página "Como citar" do site. O DOI de todas as versões do código não muda.
4. Depois de publicado, **a versão não pode ser apagada** (só substituída por outra versão): conferir
   os arquivos antes de clicar em publicar.

## 6. Checklist de publicação

- [x] repositório Git criado e etiquetas históricas `entrega-03` a `entrega-03-r4`
- [x] segredos fora do repositório (`segredos.php` no `.gitignore`)
- [x] `.git` e `docs` bloqueados na web
- [x] repositório no GitHub (`ladhic-mast/prosopon`) com o histórico enviado
- [x] Release `v1.0.0` publicada e arquivada no Zenodo (DOI 10.5281/zenodo.25362711; versão 10.5281/zenodo.25362712)
- [x] Release `v1.0.1` (textos de Direitos de uso e Como citar; licenças) arquivada no Zenodo (versão 10.5281/zenodo.25390197, 18/12/2026)
- [x] DOI registrado no `README.md` e no `CITATION.cff`
- [ ] credenciais do servidor e do banco conferidas e guardadas em cofre de senhas
- [x] estrutura do banco, dump sanitizado e dicionário de campos gerados e conferidos (28/12/2026; script `docs/banco/gerar-dump-zenodo.php`; a cópia local foi removida em 28/12/2026 e pode ser regerada pelo script ou pelo botão do painel)
- [x] dump de dados enviado ao Zenodo em 28/12/2026 (registro próprio da base, tipo Dataset; DOI de todas as versões 10.5281/zenodo.25725746, versão v1.0.1 10.5281/zenodo.25725747)
- [x] registro `v1.0.0` enviado à comunidade `prosopon-mast` (18/12/2026); `v1.0.1` entrou automaticamente
- [x] DOI na página "Como citar" do site (18/12/2026)
- [x] repositório privado interno configurado em 28/12/2026 (seção 7): ramos `codigo` e `backup-completo`
- [ ] chave de cifragem do repositório privado copiada para fora do servidor (fica no servidor, fora de qualquer repositório; o caminho está no guia interno do repositório privado)
- [x] botão "Pacote de dados para o Zenodo" aplicado no servidor e testado no painel em 28/12/2026 (commit `917dd18`; o pacote de instalação foi removido do servidor em 28/12/2026 e está preservado no arquivo cifrado do repositório privado)
- [ ] privilégios do usuário de banco da aplicação (`prosopon`) revistos e reduzidos ao necessário

Para o checklist completo da publicação, ver `docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 10.

## 7. Dois repositórios: público e privado interno

O projeto fica em dois repositórios: um **público**, sem senhas e segredos (`ladhic-mast/prosopon`),
e um **privado interno** à instituição, com o material necessário para recuperação e manutenção
(segredos, configuração do servidor, dump completo do banco e anexos, cifrados). O repositório
privado foi configurado em 28/12/2026; o passo a passo completo, com os caminhos do servidor, está no
guia interno do próprio repositório privado (`LEIAME.md` e `GUIA-SINCRONIZACAO.md`).

### 7.1 O que vai para cada repositório

| Repositório | Ramo | O que contém |
|---|---|---|
| Público `ladhic-mast/prosopon` | `main` | Código do site e do painel, páginas, `docs/`, licenças, `CITATION.cff`, `.zenodo.json`. **Sem** senhas, anexos e banco |
| Privado `SuporteMast/Prosopon` | `codigo` | Espelho do `main` público (mesmos commits, mesmo histórico) |
| Privado `SuporteMast/Prosopon` | `backup-completo` | Segredos, configuração do Apache e do PHP, dump completo do banco e anexos, todos cifrados com GPG (AES256), mais `MANIFEST.sha256`, `LEIAME.md`, `PENDENCIAS.md`, `GUIA-SINCRONIZACAO.md` e `sync.sh` |
| Privado `SuporteMast/Prosopon` | `main` | README antigo (21/12/2026), preservado como estava; não é usado |

- O repositório privado tem diretório Git próprio, fora da raiz web (o caminho está no guia interno),
  e só tem o remoto privado. Um segundo remoto do repositório local (`interno`) aponta para ele.
- O que não pode ser público fica no ramo `backup-completo`, nunca no repositório público.
- O ramo `backup-completo` nunca deve existir no repositório público. Conferir com
  `git ls-remote https://github.com/ladhic-mast/prosopon.git`.
- A chave de cifragem fica no servidor, fora de qualquer repositório (modo 600), e **precisa ser
  copiada para fora do servidor** (cofre de senhas ou mídia guardada pela instituição): sem ela o
  conteúdo do ramo `backup-completo` não é recuperável. O caminho está no guia interno.
- Nunca criar um ramo com segredos no mesmo repositório que faz push ao público: o segredo iria para
  o histórico público e apagar depois não resolve.

### 7.2 Guia rápido: o que cada comando faz

O fluxo do dia a dia tem duas partes: **enviar o código ao público** (comandos `git`, na raiz do
site) e **refazer o backup completo no privado** (`sync.sh`). O `sync.sh` **não envia nada ao
repositório público**: ele só envia ao privado.

| Passo | Comando | O que faz |
|---|---|---|
| 1 | `cd /var/www/html` | Entra na pasta do site, onde está o repositório |
| 2 | `git status` | Lista o que foi alterado, criado ou apagado desde o último commit. Nada é enviado neste passo |
| 3 | `git diff` | Mostra linha a linha o que mudou nos arquivos ainda não preparados |
| 4 | `git add <arquivos>` (ou `git add -A`) | Separa o que vai entrar no próximo commit. `git add -A` pega tudo o que não está no `.gitignore` |
| 5 | `git diff --cached` | Mostra exatamente o que será gravado no commit. **Conferir aqui que não há senha nem chave** |
| 6 | `git commit -m "descrição curta"` | Grava a alteração no histórico local. Ainda não sai do servidor |
| 7 | `git push origin main` | Envia o ramo `main` ao repositório **público**. Só vai o que está commitado; `base/src/segredos.php`, `base/files/`, `base/vendor/` e o banco ficam de fora pelo `.gitignore` |
| 8 | `bash /home/dev/prosopon-privado/sync.sh` | Refaz o backup no repositório **privado** (ver abaixo) |

O que o `sync.sh` faz, na ordem: lê a senha do banco de `base/src/segredos.php` sem imprimi-la; gera o
dump **completo** do banco `prosoponf`; cifra o dump, o `segredos.php`, os arquivos antigos
(`userfnold.php`, `config.developmentx.php`), a configuração do Apache e do PHP, a pasta `base/files`
e os originais das documentações; grava o `MANIFEST.sha256` (sha256 do conteúdo em claro, para
conferir a decifragem); faz commit no ramo `backup-completo` e o envia ao remoto privado; e envia o
`main` do repositório local ao ramo `codigo` do repositório privado. Ele mantém só o dump e o
tar dos anexos mais recentes. Pode ser rodado de novo quantas vezes for preciso.

### 7.3 Como conferir que deu certo

```bash
cd /var/www/html
git status                                   # deve dizer "nothing to commit, working tree clean"
git log --oneline -3                         # o último commit é o que você acabou de fazer
git ls-remote https://github.com/ladhic-mast/prosopon.git   # main = o mesmo commit; não deve aparecer backup-completo
git ls-remote https://github.com/SuporteMast/Prosopon.git   # codigo = o mesmo commit do main público; backup-completo = commit do backup
git -C /home/dev/prosopon-privado log --oneline -3          # último commit "backup completo AAAAMMDD"
ls -la /home/dev/prosopon-privado/banco/                    # dump cifrado com a data de hoje
```

No GitHub, abrir o repositório público e conferir que `base/src/segredos.php` não aparece. No
repositório privado, o ramo `backup-completo` deve ter o dump com a data do dia.

### 7.4 Como restaurar

- **Código:** `git clone https://github.com/ladhic-mast/prosopon.git` (ou o ramo `codigo` do
  repositório privado).
- **Versão anterior:** `git checkout v1.0.1` (somente leitura) e, para voltar, `git checkout main`.
- **Backup completo (segredos, banco, anexos):** decifrar com a chave de cifragem e conferir o
  `MANIFEST.sha256`; o passo a passo está no `LEIAME.md` do repositório privado.

### 7.5 O que nunca fazer

- Nunca commitar `base/src/segredos.php`, `base/files/`, `base/vendor/` nem dumps do banco.
- Nunca criar ramo com segredos no repositório público, nem fazer merge do `backup-completo` no
  `main`.
- Nunca usar `git push --force` no `main` público nem mover ou apagar etiquetas já publicadas.
- Nunca colocar a chave de cifragem em repositório, e-mail ou documento; ela só fica no servidor e na
  cópia guardada pela instituição.
- Nunca publicar o dump completo (o do `backup-completo` tem `p_ge_usuario`, `usuario`, `p_ge_audit`
  e `p_ge_config`); o pacote público é o gerado por `docs/banco/gerar-dump-zenodo.php`.
- Nunca compartilhar senha das contas do GitHub ou do Zenodo.
