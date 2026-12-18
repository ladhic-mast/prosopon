# Versionamento seguro e publicação (GitHub e Zenodo/LADHIC)

Atualizado em 18/12/2026. Publicação detalhada em `docs/PUBLICACAO-GITHUB-ZENODO.md`.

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

O histórico também existe neste servidor: o backup deve incluir `/var/www/html/.git`. O diretório `.git` e a pasta `docs` não são servidos pela web (resposta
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

3. Código sanitizado: `git archive --format=zip -o prosopon-v1.0.0.zip v1.0.0`
   (inclui só arquivos versionados, portanto sem `segredos.php`).

4. Manuais: `README.md` e os arquivos de `docs/` (histórico das entregas, manual do usuário, manual de administração e este documento).

### Publicar

1. No registro do Zenodo gerado pela Release, criar **Nova versão** (não um depósito novo) e anexar os
   arquivos acima.
2. Preencher a descrição, a versão (ex.: "v1.1.0, Entrega 04") e conferir autores, licença e comunidade.
3. Publicar. O Zenodo mostra o DOI da versão nova; registrar o DOI de todas as versões no README e na
   página "Direitos de uso e como citar" do sistema (o DOI de todas as versões não muda).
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
- [ ] auditoria de credenciais executada e relatório mantido fora do repositório (MAST/root)
- [ ] troca das senhas restantes (SMTP e contas `root`/`zenit156_admin` do MySQL)
- [ ] estrutura do banco e dicionário de campos gerados
- [ ] dump de dados gerado sem a tabela de usuários e enviado ao Zenodo
- [x] registro `v1.0.0` enviado à comunidade `prosopon-mast` (18/12/2026); `v1.0.1` entrou automaticamente
- [x] DOI na página "Como citar" do site (18/12/2026)

Para o checklist completo da publicação, ver `docs/PUBLICACAO-GITHUB-ZENODO.md`, seção 10.
