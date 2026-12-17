# Versionamento seguro e publicação (GitHub e Zenodo/LADHIC)

Atualizado em 01/12/2026 (etiqueta `entrega-03-r2`).

Este documento descreve como o projeto é versionado para que nenhuma entrega seja perdida ou
sobrescrita, e como publicar o código sanitizado, os manuais, a estrutura do banco e o dicionário de
campos no GitHub e na comunidade do LADHIC no Zenodo.

## 1. Situação atual

| Item | Situação |
|---|---|
| Repositório Git | Criado na raiz do site (`/var/www/html`), ramificação `main`, enviada ao GitHub (`ladhic-mast/prosopon`); guia de publicação em `docs/PUBLICACAO-GITHUB-ZENODO.md` |
| Etiquetas | `entrega-03` (entrega), `entrega-03-r1` (troca da tag do Google e documentação), `entrega-03-r2` (segurança: hash de senhas, banco local, porta do banco fechada) |
| Autor dos commits | Equipe Prosopon `<prosopon@mast.br>` |
| Repositório remoto (GitHub) | **Ainda não existe.** Depende do MAST criar o repositório e compartilhar o acesso (seção 4) |
| Zenodo | **Primeira publicação pendente.** Depende de acesso ao depósito/comunidade do LADHIC (seção 5) |
| Credenciais no código | Retiradas. Ficam em `base/src/segredos.php`, que **não** é versionado (listado no `.gitignore`) |

Enquanto não houver remoto, o histórico existe apenas neste servidor: o backup do servidor deve
incluir `/var/www/html/.git`. O diretório `.git` e a pasta `docs` não são servidos pela web (resposta
403 desde 01/12/2026).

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
  senhas_encontradas_expostas.txt
  ```

- Antes de cada publicação, confira que nenhum valor de `segredos.php` aparece nos arquivos
  versionados e rode a auditoria (script `auditar-credenciais.sh`, no pacote da entrega); o relatório
  vai para `/root` com modo `600` e **nunca entra no Git**.
- Senhas de usuários do sistema ficam em hash na tabela `p_ge_usuario` (desde 01/12/2026). Mesmo assim,
  **essa tabela não deve ir em dumps públicos** (seção 5).

## 3. Rotina de cada entrega

```bash
cd /var/www/html
git status
git add <arquivos da entrega>
git commit -m "Entrega 04: descricao curta"
git tag -a entrega-04 -m "Entrega 04 concluida"
```

- Cada entrega recebe uma etiqueta própria (`entrega-04`, ...). Correções dentro da mesma entrega
  recebem sufixo (`entrega-04-r1`). Nenhuma etiqueta é movida ou sobrescrita.
- Voltar a uma entrega (somente leitura): `git checkout entrega-03`; retornar com `git checkout main`.
- Antes do commit, conferir com `git diff --cached` que não há senha nem chave.

## 4. Publicar no GitHub (pendente)

O repositório deve ser criado pelo MAST (conta ou organização do MAST), para que a instituição seja
dona do código. Para enviar o histórico, a Equipe Prosopon precisa de acesso de escrita:

1. O MAST cria o repositório (vazio, sem README) e **convida a pessoa responsável pelo envio** como
   colaboradora (Settings, Collaborators). O convite chega por e-mail e precisa ser aceito.
2. A autenticação no servidor deve ser por chave SSH de implantação (Deploy key com escrita) ou por
   token pessoal restrito a esse repositório. **Nunca compartilhar a senha da conta do GitHub.**
3. Envio do histórico completo, com todas as etiquetas:

   ```bash
   cd /var/www/html
   git remote add origin git@github.com:<organizacao>/prosopon.git
   git push -u origin main --tags
   ```

4. Nas entregas seguintes: `git push origin main --tags`.

Conferir depois do envio, no próprio GitHub, que `base/src/segredos.php` não aparece.

## 5. Publicar no Zenodo (comunidade LADHIC) — como funciona

O Zenodo é um repositório de dados e código do CERN que dá **DOI** (identificador permanente e
citável) a cada depósito. Dois conceitos:

- **Depósito (record):** conjunto de arquivos com descrição e DOI. Cada nova publicação é uma
  **nova versão** do mesmo depósito: o DOI "conceito" permanece o mesmo e cada versão ganha um DOI
  próprio.
- **Comunidade LADHIC:** coleção do Zenodo que reúne os depósitos do laboratório. Publicar na
  comunidade exige que o depósito seja enviado a ela e aprovado pelos curadores.

O que é preciso do MAST/LADHIC: ou (a) o **depósito já existente** do Prosopon compartilhado com a
conta que fará o envio (o dono do depósito adiciona a pessoa em "Manage access"/colaboradores, ou
cria o rascunho da nova versão e compartilha o link), ou (b) o dono do depósito fazer ele mesmo o
envio com os arquivos que prepararmos. Nunca compartilhar senha da conta do Zenodo.

Alternativa automática: ligar o repositório do GitHub ao Zenodo (Settings do Zenodo, aba GitHub,
ativar o repositório). A cada *release* criada no GitHub, o Zenodo arquiva o código e gera o DOI.
Isso só funciona depois da seção 4, e arquiva apenas o código, não o dump do banco.

### Preparar os arquivos

1. Estrutura do banco e dicionário de campos (script `gerar-documentacao-banco.sh`, no pacote da
   entrega, como root). Saída em `docs/banco/`: `estrutura-prosoponf.sql`, `dicionario-de-campos.csv`,
   `dicionario-de-campos.md`.

2. Dump de dados, **sem as tabelas com usuários e senhas**. Conferido em 01/12/2026: `p_ge_usuario` e
   `usuario` têm coluna `senha` e ficam de fora. A trilha de auditoria `p_ge_audit` não guarda senha
   (o único registro de alteração de senha, id 46988, tem o valor mascarado com 8 asteriscos), mas
   registra os nomes de login de quem editou; por isso também fica de fora, a critério do MAST:

   ```bash
   sudo mysqldump --defaults-file=/etc/mysql/debian.cnf --single-transaction \
     --no-tablespaces \
     --ignore-table=prosoponf.p_ge_usuario \
     --ignore-table=prosoponf.usuario \
     --ignore-table=prosoponf.p_ge_audit \
     prosoponf | gzip > prosoponf-dados-$(date +%Y%m%d).sql.gz
   ```

   Conferir antes de publicar: `zcat prosoponf-dados-*.sql.gz | grep -c "INSERT INTO \`p_ge_usuario\`"`
   deve dar 0 (idem para `usuario` e `p_ge_audit`). O dump contém o campo `arquivoZenith` de `p_be_ata`
   e `proveniencia` de `p_ge_anexo`. A estrutura dessas tabelas continua no arquivo de estrutura.

3. Código sanitizado: `git archive --format=zip -o prosopon-entrega-03.zip entrega-03-r2`
   (inclui só arquivos versionados, portanto sem `segredos.php`).

4. Manuais: `LEIA-ME.md`, `docs/DOCUMENTACAO-ENTREGA-03.md`, `docs/VERSIONAMENTO.md`.

### Publicar

1. No depósito do LADHIC, criar **Nova versão** (não um depósito novo) e anexar os arquivos acima.
2. Preencher a descrição, a versão (ex.: "Entrega 03") e conferir autores, licença e comunidade.
3. Publicar. O Zenodo mostra o DOI da versão nova; registrar esse DOI no README do GitHub e na página
   "Direitos de uso e como citar" do sistema.
4. Depois de publicado, **a versão não pode ser apagada** (só substituída por outra versão): conferir
   os arquivos antes de clicar em publicar.

## 6. Checklist de publicação

- [x] repositório Git criado e etiquetas `entrega-03`, `entrega-03-r1`, `entrega-03-r2`
- [x] segredos fora do repositório (`segredos.php` no `.gitignore`)
- [x] `.git` e `docs` bloqueados na web
- [ ] auditoria de credenciais executada e relatório mantido fora do repositório (MAST/root)
- [ ] troca das senhas restantes (SMTP e contas `root`/`zenit156_admin` do MySQL)
- [ ] repositório criado pelo MAST no GitHub e acesso compartilhado
- [ ] `git push -u origin main --tags`
- [ ] estrutura do banco e dicionário de campos gerados
- [ ] dump de dados gerado sem a tabela de usuários
- [ ] acesso ao depósito/comunidade LADHIC no Zenodo compartilhado
- [ ] nova versão publicada no Zenodo
- [ ] DOI novo registrado no GitHub e na página de citação
