# Versionamento seguro e publicação (GitHub e Zenodo/LADHIC)

Este documento descreve como versionar o projeto para que nenhuma entrega seja perdida ou
sobrescrita, e como publicar o código sanitizado, os manuais, a estrutura do banco e o
dicionário de campos no GitHub e na comunidade do LADHIC no Zenodo.

Nada aqui é executado automaticamente pelo pacote da Entrega 03.

## 1. Antes de versionar: sanear as credenciais

1. Rode a auditoria e guarde o relatório fora do repositório:

   ```bash
   sudo bash docs/auditar-credenciais.sh
   ```

   O relatório vai para `/root/senhas_encontradas_expostas.txt` com modo `600`.
   **Esse arquivo nunca entra no Git.**

2. Troque as credenciais comprometidas (ação do MAST): senha root do MySQL, conta de
   administração do painel e contas de banco da aplicação. Registre as novas senhas no
   mesmo arquivo restrito ou em cofre de senhas.

3. Confirme que o código não carrega segredo: as credenciais devem vir de
   `base/src/config.production.php` (fora do repositório) ou de variáveis de ambiente.

## 2. Criar o repositório versionado

```bash
cd /var/www/html
git init
git config user.name  "Equipe Prosopon"
git config user.email "prosopon@mast.br"
```

`.gitignore` mínimo (crie na raiz):

```
base/src/config.production.php
base/src/config.development.php
base/files/
base/vendor/
base/node_modules/
base/upload/
*.log
*.sql.gz
senhas_encontradas_expostas.txt
```

Primeiro commit e etiqueta da entrega:

```bash
git add -A
git commit -m "Entrega 03: evolucao funcional, UX, analytics e versionamento"
git tag -a entrega-03 -m "Entrega 03 concluida"
```

Cada entrega seguinte recebe sua própria etiqueta (`entrega-04`, ...). Assim nenhuma
entrega é sobrescrita: o histórico guarda todas e é possível voltar a qualquer uma com
`git checkout entrega-02`.

## 3. Publicar no GitHub

```bash
git remote add origin git@github.com:<organizacao>/prosopon.git
git push -u origin main --tags
```

Se o repositório já existir, use uma branch por entrega e abra um pull request:

```bash
git checkout -b entrega-03
git push -u origin entrega-03
```

## 4. Publicar no Zenodo (comunidade LADHIC)

1. Gere a estrutura do banco e o dicionário de campos:

   ```bash
   sudo bash docs/gerar-documentacao-banco.sh
   ```

   Saída em `docs/banco/`: `estrutura-prosoponf.sql`, `dicionario-de-campos.csv`,
   `dicionario-de-campos.md`.

2. Gere o dump de dados atualizado (inclui o campo `arquivoZenith` de `p_be_ata` e
   `proveniencia` de `p_ge_anexo`):

   ```bash
   mysqldump --defaults-file=/etc/mysql/debian.cnf --single-transaction \
     --no-tablespaces prosoponf | gzip > prosoponf-dados-$(date +%Y%m%d).sql.gz
   ```

3. No Zenodo, abra o depósito existente do LADHIC e crie uma **nova versão** (não um
   depósito novo), anexando:

   - `prosoponf-dados-<data>.sql.gz`
   - `estrutura-prosoponf.sql`
   - `dicionario-de-campos.csv` e `.md`
   - os manuais (`LEIA-ME.md`, `docs/COMO-APLICAR.md`, `docs/VERSIONAMENTO.md`)
   - o código sanitizado (arquivo `.zip` gerado por `git archive entrega-03`)

4. O DOI do depósito é mantido entre versões; o DOI da versão nova é exibido pelo Zenodo.
   Registre o DOI novo no `README` do GitHub e no campo de citação da base.

## 5. Checklist de publicação

- [ ] auditoria de credenciais executada e relatório fora do repositório
- [ ] senhas trocadas e registradas
- [ ] `.gitignore` cobrindo configuração, arquivos enviados e relatório de senhas
- [ ] commit e etiqueta `entrega-03` criados
- [ ] `git push` com etiquetas
- [ ] estrutura do banco e dicionário de campos gerados
- [ ] dump de dados gerado
- [ ] nova versão publicada no depósito do LADHIC no Zenodo
- [ ] DOI novo registrado no GitHub e na página de citação
