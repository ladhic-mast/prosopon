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
| Etiquetas | Históricas: `entrega-03`, `entrega-03-r1` (troca da tag do Google e documentação), `entrega-03-r2` (segurança: hash de senhas, banco local, porta do banco fechada), `entrega-03-r3`, `entrega-03-r4`. Release publicada: `v1.0.0` |
| Autor dos commits | Equipe Prosopon `<prosopon@mast.br>` |
| Repositório remoto (GitHub) | `https://github.com/ladhic-mast/prosopon`, remoto `origin`, ramificação `main` |
| Zenodo | Releases `v1.0.0` e `v1.0.1` arquivadas pela integração GitHub-Zenodo. DOI de todas as versões: 10.5281/zenodo.25362711; DOI da `v1.0.0`: 10.5281/zenodo.25362712; DOI da `v1.0.1`: 10.5281/zenodo.25390197. Comunidade `prosopon-mast` (envio do registro à comunidade é manual) |
| Licenças | MIT (código), CC0 1.0 (dados) e CC BY 4.0 (textos, biografias e documentação) |
| Credenciais no código | Retiradas. Ficam em `base/src/segredos.php`, que **não** é versionado (listado no `.gitignore`) |
| Repositório privado interno | Configurado em 28/12/2026 (seção 7): ramo `codigo` com o código público e ramo `backup-completo` com o material cifrado de recuperação |
| Pacote de dados para o Zenodo | Gerado e conferido em 28/12/2026 (não enviado); botão no painel pronto em `/home/dev/prosopon_entregas/zenodo-botao/`, ainda não aplicado |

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

Concluído: o repositório `ladhic-mast/prosopon` existe, o histórico foi enviado e a Release `v1.0.0`
foi criada. Nas publicações seguintes, siga a rotina da seção 3 e crie a Release no GitHub conforme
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
   mkdir -p /home/dev/prosopon_entregas/zenodo-dados
   php docs/banco/gerar-dump-zenodo.php /home/dev/prosopon_entregas/zenodo-dados
   ```

   O script roda só em linha de comando, lê a senha de `base/src/segredos.php` (chave
   `db.prosopon.mast.br.pass`) e grava `estrutura-prosoponf.sql`, `prosoponf-dados-AAAAMMDD.sql.gz`
   (data do dia da geração), `dicionario-de-campos.csv`, `dicionario-de-campos.md`,
   `contagem-tabelas.txt`, `README.md` e `metadados-zenodo.json`. O mesmo pacote pode ser gerado pelo
   painel, em **Pacote Zenodo** (`/base/exportazenodo`), depois de aplicar o pacote do botão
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
   cd /home/dev/prosopon_entregas/zenodo-dados
   gzip -t prosoponf-dados-*.sql.gz
   zcat prosoponf-dados-*.sql.gz | grep -c "INSERT INTO \`p_ge_usuario\`\|INSERT INTO \`usuario\`\|INSERT INTO \`p_ge_audit\`\|INSERT INTO \`p_ge_config\`"   # 0
   zcat prosoponf-dados-*.sql.gz | grep -c "tokenCaptchar"   # 0
   ```

   Em 28/12/2026 o pacote foi gerado e conferido (33 tabelas, 38 views, 245.339 linhas; 0 ocorrências
   das exclusões acima) e está em `/home/dev/prosopon_entregas/zenodo-dados/`, com `README.md`,
   `metadados-zenodo.json` e `PASSOS-ZENODO.md`. **Ainda não foi enviado ao Zenodo**: o DOI da base
   ainda não existe.

4. Código sanitizado: `git archive --format=zip -o prosopon-v1.0.0.zip v1.0.0`
   (inclui só arquivos versionados, portanto sem `segredos.php`).

5. Manuais: `README.md` e os arquivos de `docs/` (histórico das entregas, manual do usuário, manual de administração e este documento).

### Publicar

1. O depósito de dados é **separado** do depósito do código (a integração GitHub-Zenodo só arquiva o
   código). No Zenodo: **New upload**, tipo **Dataset**, enviar os arquivos do pacote, licença
   `cc0-1.0`, comunidade `prosopon-mast`, e em "Related works" os DOIs do código
   (`10.5281/zenodo.25362711` e `10.5281/zenodo.25390197`). Passo a passo em
   `docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6.3.
2. Preencher a descrição, a versão (ex.: "v1.0.1, dados de 28/12/2026") e conferir autores, licença e
   comunidade.
3. Publicar. O Zenodo mostra o DOI do depósito; registrar esse DOI no `README.md` do pacote, no
   `README.md` do repositório e na página "Como citar" do site. O DOI de todas as versões do código
   não muda.
4. Depois de publicado, **a versão não pode ser apagada** (só substituída por outra versão): conferir
   os arquivos antes de clicar em publicar. Antes de publicar, o MAST deve decidir sobre os dados
   pessoais dos currículos Lattes no dump (`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6.4).

## 6. Checklist de publicação

- [x] repositório Git criado e etiquetas históricas `entrega-03` a `entrega-03-r4`
- [x] segredos fora do repositório (`segredos.php` no `.gitignore`)
- [x] `.git` e `docs` bloqueados na web
- [x] repositório no GitHub (`ladhic-mast/prosopon`) com o histórico enviado
- [x] Release `v1.0.0` publicada e arquivada no Zenodo (DOI 10.5281/zenodo.25362711; versão 10.5281/zenodo.25362712)
- [x] Release `v1.0.1` (textos de Direitos de uso e Como citar; licenças) arquivada no Zenodo (versão 10.5281/zenodo.25390197, 18/12/2026)
- [x] DOI registrado no `README.md` e no `CITATION.cff`
- [ ] credenciais do servidor e do banco conferidas e guardadas em cofre de senhas
- [x] estrutura do banco, dump sanitizado e dicionário de campos gerados e conferidos (28/12/2026; script `docs/banco/gerar-dump-zenodo.php`; pacote em `/home/dev/prosopon_entregas/zenodo-dados/`)
- [ ] dump de dados enviado ao Zenodo (gerado em 28/12/2026; depósito de dados ainda não criado, DOI da base ainda não existe)
- [ ] decisão do MAST sobre dados pessoais dos currículos Lattes no dump (`docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 6.4)
- [x] registro `v1.0.0` enviado à comunidade `prosopon-mast` (18/12/2026); `v1.0.1` entrou automaticamente
- [x] DOI na página "Como citar" do site (18/12/2026)
- [x] repositório privado interno configurado em 28/12/2026 (seção 7): ramos `codigo` e `backup-completo`
- [ ] chave de cifragem do repositório privado (`/home/dev/.prosopon-backup.key`) copiada para fora do servidor
- [ ] botão "Pacote de dados para o Zenodo" aplicado no servidor (pacote em `/home/dev/prosopon_entregas/zenodo-botao/aplicar.sh`; ainda não aplicado em 28/12/2026)
- [ ] privilégios do usuário de banco da aplicação (`prosopon`) reduzidos (hoje tem SUPER e GRANT OPTION)

Para o checklist completo da publicação, ver `docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 10.

## 7. Dois repositórios: público e privado interno

O projeto fica em dois repositórios: um **público**, sem senhas e segredos (`ladhic-mast/prosopon`),
e um **privado interno** à instituição, com o material necessário para recuperação e manutenção
(segredos, configuração do servidor, dump completo do banco e anexos, cifrados). O repositório
privado foi configurado em 28/12/2026; o passo a passo de sincronização e de restauração está no
próprio repositório privado (`LEIAME.md`).

- Um segundo remoto do repositório local (`interno`) recebe o mesmo código e o mesmo histórico do
  público, no ramo `codigo` do repositório privado. Ele não leva o que não está commitado:
  `base/src/segredos.php`, `base/files/`, `base/vendor/` e o banco de dados.
- O que não pode ser público vai para um repositório privado **separado**, com diretório Git próprio
  fora da raiz web (`/home/dev/prosopon-privado`), que só tem o remoto privado. Nesse diretório, o
  ramo `backup-completo` guarda segredos, configuração do servidor, dump completo do banco e anexos,
  cifrados com GPG (AES256). O ramo `main` antigo do repositório privado foi preservado como estava.
- Sincronização (reexecutável): `bash /home/dev/prosopon-privado/sync.sh`. O script gera o dump
  completo, cifra os arquivos, atualiza o `MANIFEST.sha256`, envia o ramo `backup-completo` e envia o
  `main` local ao ramo `codigo` do repositório privado.
- A chave de cifragem fica em `/home/dev/.prosopon-backup.key` (modo 600), fora de qualquer
  repositório, e **precisa ser copiada para fora do servidor** (cofre de senhas ou mídia guardada pela
  instituição): sem ela o conteúdo do ramo `backup-completo` não é recuperável.
- O ramo `backup-completo` nunca deve existir no repositório público. Conferir com
  `git ls-remote https://github.com/ladhic-mast/prosopon.git`.
- Nunca criar um ramo com segredos no mesmo repositório que faz push ao público: o segredo iria para
  o histórico público e apagar depois não resolve.
