# Publicação no GitHub e no Zenodo: passo a passo

Atualizado em 17/12/2026. Complementa `docs/VERSIONAMENTO.md` (rotina de entregas e credenciais).

Repositório: https://github.com/ladhic-mast/prosopon (remoto `origin`, ramificação `main`).

## 1. Como as peças se encaixam

| Peça | Para que serve |
|---|---|
| GitHub | Guarda o código e o histórico. Mostra o `README.md` como página inicial |
| Zenodo | Arquiva uma cópia permanente e dá um **DOI** citável |
| Integração GitHub-Zenodo | A cada **Release** criada no GitHub, o Zenodo arquiva o código e gera um DOI |
| `README.md` | Descreve o projeto, a estrutura e a instalação |
| `CITATION.cff` | Faz o GitHub mostrar o botão "Cite this repository" |
| `.zenodo.json` | Metadados do depósito (título, autores, descrição, palavras-chave). Se existir, o Zenodo o usa no lugar do `CITATION.cff` |
| `LICENSE`, `LICENSE-CC0-1.0.txt` e `LICENSE-CC-BY-4.0.txt` | Dizem o que os outros podem fazer com o código (MIT), com os dados (CC0 1.0) e com os textos e a documentação (CC BY 4.0). Troca na seção 3 |

Importante:

- Um `git push` comum **não** gera DOI. Só uma **Release** gera.
- A integração arquiva **apenas o código**. O dump do banco, a estrutura e o dicionário de campos
  precisam ser enviados manualmente ao Zenodo (seção 6).
- A integração cria um **depósito novo, com DOI novo**. Ela não é uma "nova versão" de um depósito
  que já exista na comunidade (ver seção 5).
- O Zenodo **não apaga** uma versão publicada. Confira tudo antes de publicar.

## 2. Antes de publicar: conferências

1. Conferir no GitHub que `base/src/segredos.php`, `base/vendor/` e `base/upload/` **não** aparecem.
2. Conferir que não há senha no histórico. Se possível, rodar uma varredura mais ampla:

   ```bash
   gitleaks detect --source /var/www/html --redact
   ```

3. Trocar as senhas que ainda estão pendentes (ver `docs/DOCUMENTACAO-ENTREGA-03.md`, item 9). Se qualquer
   segredo já tiver estado em commit publicado, trocá-lo mesmo assim: apagar o arquivo depois não
   remove o histórico.
4. Textos "Como citar" e "Direitos de uso" do site (fornecidos pelo MAST em 18/12/2026), que informam as licenças MIT (código), CC0 1.0 (dados) e CC BY 4.0 (textos e documentação).

## 3. Licenças e como trocá-las

Licenças conforme o texto de "Direitos de uso" fornecido pelo MAST em 18/12/2026:

| Material | Licença | Onde está registrada |
|---|---|---|
| Código-fonte | MIT | `LICENSE`, `CITATION.cff` (`license`), `.zenodo.json` (`"license": "mit"`), `README.md` |
| Dados (dumps) | CC0 1.0 | `LICENSE-CC0-1.0.txt`, `README.md`; no Zenodo, campo "License" do depósito de dados |
| Textos autorais, biografias, manuais e documentação | CC BY 4.0 | `LICENSE-CC-BY-4.0.txt`, `README.md` |

Observações: o Zenodo aceita **uma** licença por registro. O registro gerado pela integração com o
GitHub (código) fica com `mit`. Se os dados forem enviados em registro separado (tipo "Dataset"),
escolha `Creative Commons Zero v1.0 Universal` (`cc0-1.0`) nele. Se os dados forem anexados ao mesmo registro
do código, a licença do registro continua `mit` e a licença dos dados vale pelo texto no README e no
`LICENSE-CC0-1.0.txt`; por isso é preferível o registro separado.

### Passo a passo para trocar a licença

1. Escolher a nova licença e o identificador SPDX (lista em https://spdx.org/licenses/; modelos de texto
   em https://choosealicense.com). Exemplos: `Apache-2.0`, `GPL-3.0-only`, `CC-BY-NC-4.0`.
2. Substituir o texto do arquivo `LICENSE` (código) ou `LICENSE-CC0-1.0.txt` ou `LICENSE-CC-BY-4.0.txt` (dados ou textos; se mudar, renomeie o
   arquivo e ajuste as referências no `README.md`).
3. `CITATION.cff`: alterar a linha `license: MIT` para o identificador SPDX novo (ex.: `license: Apache-2.0`).
4. `.zenodo.json`: alterar `"license": "mit"` para o identificador do Zenodo, em minúsculas
   (ex.: `"apache-2.0"`). Os identificadores aceitos aparecem no campo "License" do formulário do Zenodo
   (https://zenodo.org/api/vocabularies/licenses?q=apache).
5. `README.md`: atualizar a seção "Licença".
6. Atualizar o texto da página `sobre-direitos-de-uso.html` do site.
7. Fazer commit e push (`git add -A`, `git commit -m "Troca de licenca"`, `git push origin main`).
8. A mudança vale para as **próximas** versões. Versões já publicadas no Zenodo continuam com a licença com
   que foram publicadas. Em um registro publicado é possível editar a licença em "Editar", mas a versão
   antiga permanece acessível com o histórico do que foi concedido; trate isso como exceção.

## 3.1 Autores e metadados: como alterar

Autores atuais (17/12/2026): Juliana Marques da Silva (ORCID 0000-0002-1637-8505; Lattes
https://busca-cv-lattes.cnpq.br/curriculo/6893642697260226) e Alfredo Tolmasquim (ORCID
0000-0001-5970-502X), ambos com afiliação ao MAST. Vínculo institucional confirmado pelo responsável em 18/12/2026.

Para incluir, remover ou corrigir um autor, editar **os dois arquivos**, que precisam ficar iguais:

- `CITATION.cff`, bloco `authors` (campos `family-names`, `given-names`, `orcid`, `affiliation`)
- `.zenodo.json`, lista `creators` (campos `name` no formato "Sobrenome, Nome", `affiliation`, `orcid` sem a URL)

Também ajustar a seção de autoria do `README.md`. O Lattes não tem campo próprio nesses formatos e fica só
no README e neste guia. Título, descrição e palavras-chave também estão nos dois arquivos. Valide antes do
commit:

```bash
python3 -c "import json;json.load(open('.zenodo.json'));print('json ok')"
```

A comunidade do Zenodo é `prosopon-mast` (https://zenodo.org/communities/prosopon-mast), já registrada no
`.zenodo.json` em `"communities"`. Para trocar de comunidade, altere o `identifier` nesse campo.

## 4. Preparar a integração GitHub-Zenodo

1. Entrar em https://zenodo.org com a conta do LADHIC/MAST (login pode ser feito pelo GitHub).
2. Menu da conta, **GitHub** (https://zenodo.org/account/settings/github/).
3. Clicar em **Sync now** e, na lista, ativar a chave do repositório `ladhic-mast/prosopon`.
   Se o repositório for de uma organização, o dono da organização precisa autorizar o aplicativo
   Zenodo em GitHub, Settings da organização, "Third-party access".
4. **Faça essa ativação antes de criar a release**: releases criadas antes dela não são arquivadas.

## 5. Publicar uma release (gera o DOI)

1. Atualizar o repositório com tudo que deve ser publicado:

   ```bash
   cd /var/www/html
   git status
   git add -A
   git commit -m "Documentacao de publicacao, README e metadados de citacao"
   git push origin main --tags
   ```

2. No GitHub: **Releases**, **Draft a new release**.
3. Em **Choose a tag**, escolher a tag de versão já criada (por exemplo `v1.1.0`) ou criar uma nova
   apontando para `main`, sempre no formato `vMAIOR.MENOR.CORREÇÃO` (regra em `docs/VERSIONAMENTO.md`).
   Título: ex. "Prosopon v1.1.0 (Entrega 04)".
   Descrição: resumo do que mudou. Clicar em **Publish release**.
4. Em alguns minutos o Zenodo mostra o novo depósito em https://zenodo.org/account/settings/github/.
   Abrir o registro, conferir título, autores e descrição, e copiar o **DOI**.
5. Cada release futura vira uma nova versão do **mesmo** depósito: o DOI "conceito" permanece e cada
   versão ganha um DOI próprio.

Se o Prosopon já tiver um depósito no Zenodo (por exemplo, dentro da comunidade LADHIC) e a ideia
for manter aquele DOI, não use a integração: crie uma **Nova versão** daquele depósito e envie
os arquivos manualmente (seção 6).

## 6. Dump do banco, estrutura e dicionário (envio manual)

O Zenodo permite anexar arquivos a um depósito ou criar uma nova versão e enviá-los pelo navegador.
Prepare como indicado em `docs/VERSIONAMENTO.md`, seção 5 ("Preparar os arquivos"), **sem** as tabelas
`p_ge_usuario`, `usuario`, `p_ge_audit` (e, por precaução, `p_ge_config`). Confirme com `grep` que não há
`INSERT INTO` dessas tabelas no dump antes de enviar.

Arquivos a anexar:

- `prosoponf-dados-AAAAMMDD.sql.gz` (dados, sem tabelas de usuários)
- `estrutura-prosoponf.sql`, `dicionario-de-campos.csv`, `dicionario-de-campos.md`

No registro já publicado pela integração: **Editar**, **Nova versão**, arrastar os arquivos,
conferir e **Publicar**. Isso gera outro DOI de versão. Uma alternativa é publicar os dados em um
depósito separado, do tipo "Dataset", e ligá-lo ao do código pelo campo "Related works".

## 7. Comunidade `prosopon-mast`

Comunidade criada em 17/12/2026: https://zenodo.org/communities/prosopon-mast (nome "Prosopon - MAST").

1. O registro v1.0.0 foi criado sem comunidade e enviado manualmente (18/12/2026). A partir daí, o Zenodo
   herda a comunidade nas novas versões: a v1.0.1 entrou **automaticamente** na `prosopon-mast`
   (conferido pelo usuário em 18/12/2026). Em cada versão nova, conferir se o registro aparece na comunidade;
   se não aparecer, fazer o envio manual descrito abaixo.
2. Como dona da comunidade, a conta que a criou tem o envio aceito direto, sem fila de **Requests**; em outras
   contas o pedido aparece em Requests, na comunidade, e o dono clica em **Accept**.
3. Passo a passo do envio: abrir o registro (https://zenodo.org/records/25362712), botão **Manage record** /
   **Edit**, seção **Communities** (ou botão "Submit to community"), escolher "Prosopon - MAST" e confirmar.
   Só é necessário se a versão nova não herdar a comunidade. Se o botão não aparecer, conferir que está logado na conta dona do registro.
4. Configurações da comunidade (descrição, tipo, logotipo, políticas de curadoria): menu da comunidade,
   **Settings**. Colaboradores com permissão de aceitar registros: **Members**.

## 8. Depois de publicar a primeira vez

1. Colocar o DOI no `README.md` (substituir "DOI: a definir") e, se quiser, o selo:
   `[![DOI](https://zenodo.org/badge/DOI/<DOI>.svg)](https://doi.org/<DOI>)`.
2. Acrescentar `doi: <DOI>` em `CITATION.cff`. Use o DOI **conceito** (o que representa todas as versões,
   mostrado no Zenodo em "Cite all versions") para não precisar trocá-lo a cada versão.
3. Atualizar a página "Como citar" do site com o DOI e o texto de citação.
4. Atualizar o checklist de `docs/VERSIONAMENTO.md` e fazer commit e push.

## 9. Rotina para publicar uma nova versão (para a equipe do MAST)

Use este roteiro a cada nova entrega ou correção. Número de versão: `v1.0.0`, depois `v1.1.0` para
funcionalidades novas ou entrega nova e `v1.0.1` para correções. Não se criam mais etiquetas
`entrega-NN`; as `entrega-03*` existentes são históricas e ficam como estão (`docs/VERSIONAMENTO.md`).

1. No servidor, conferir o que mudou e que não há segredo:

   ```bash
   cd /var/www/html
   git status
   git diff
   ```

   Nunca adicionar `base/src/segredos.php`, dumps `.sql`/`.sql.gz` ou arquivos de `base/upload/`.
2. Se mudaram autores, licença ou descrição, atualizar `CITATION.cff` e `.zenodo.json` (seção 3.1).
3. Atualizar a documentação da entrega em `docs/` e, se houver, o número da versão citado no `README.md`.
4. Commit e envio:

   ```bash
   git add -A
   git commit -m "Entrega NN: descricao curta"
   git tag -a v1.1.0 -m "Prosopon v1.1.0 (Entrega 04)"
   git push origin main --tags
   ```

5. No GitHub: **Releases**, **Draft a new release**, escolher a tag `v1.1.0`, título "Prosopon v1.1.0 (Entrega 04)",
   descrição com o que mudou, **Publish release**.
6. Aguardar alguns minutos. Abrir https://zenodo.org/account/settings/github/ e conferir que a nova versão
   apareceu, com um novo DOI de versão. O DOI conceito não muda.
7. Se houver dados novos: gerar o dump sem tabelas de usuários (`docs/VERSIONAMENTO.md`, seção 5) e, no
   registro de dados do Zenodo, **Nova versão**, trocar os arquivos, conferir e **Publicar**.
8. Conferir no registro: título, autores, licença, arquivos. Depois de publicado não é possível apagar.
9. Atualizar o selo/DOI no README, se usar o DOI de versão, e a página "Como citar".

### Problemas comuns

| Sintoma | Causa provável | O que fazer |
|---|---|---|
| Release criada e nada aparece no Zenodo | Repositório não estava ativado na aba GitHub do Zenodo, ou ativado depois da release | Ativar o repositório, apagar a release e recriá-la (com outra tag, se necessário) |
| Zenodo ignora os autores ou a licença | `.zenodo.json` com JSON inválido | Validar com `python3 -c "import json;json.load(open('.zenodo.json'))"` |
| Push recusado | O GitHub tem commits que o servidor não tem | `git pull --rebase origin main` e repetir o push; nunca forçar sem avisar o responsável |
| Aparece `segredos.php` no GitHub | Arquivo foi versionado | Parar, avisar o responsável e **trocar todas as senhas**; apagar o arquivo do repositório não remove o histórico |
| Erro de autenticação no push | Credencial expirada | Gerar um novo token do GitHub restrito a este repositório; não compartilhar a senha da conta |

## 10. Checklist

- [x] Repositório no GitHub (`ladhic-mast/prosopon`) com o histórico enviado
- [x] `README.md`, `CITATION.cff` e `.zenodo.json` criados
- [x] Licenças (MIT, CC0 1.0 e CC BY 4.0, conforme "Direitos de uso" de 18/12/2026) e autores registrados
- [x] Autores confirmaram a afiliação ao MAST (confirmado pelo responsável em 18/12/2026)
- [x] Conferido no GitHub que `segredos.php` não aparece (18/12/2026)
- [ ] Varredura de segredos no histórico (`gitleaks`)
- [ ] Senhas pendentes trocadas (SMTP geral, contas `root` e `zenit156_admin` do MySQL)
- [ ] Integração GitHub-Zenodo ativada para o repositório
- [x] Release v1.0.1 criada (DOI da versão 10.5281/zenodo.25390197, 18/12/2026);
- [x] Release v1.0.0 criada; DOI conceito 10.5281/zenodo.25362711, DOI da versão 10.5281/zenodo.25362712
- [ ] Dump, estrutura e dicionário enviados ao Zenodo
- [x] Comunidade `prosopon-mast` criada no Zenodo (17/12/2026)
- [x] Registro v1.0.0 enviado à comunidade `prosopon-mast` (18/12/2026); v1.0.1 entrou automaticamente
- [x] DOI registrado no README e no `CITATION.cff` (18/12/2026)
- [ ] DOI na página "Como citar" do site
