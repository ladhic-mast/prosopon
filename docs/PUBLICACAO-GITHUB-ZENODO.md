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
| `LICENSE` | Diz o que os outros podem fazer com o código. **Ainda não existe** (seção 3) |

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
4. Revogar a senha de app do Gmail que foi compartilhada por chat e gerar uma nova, se esse chat
   puder ser visto por terceiros. Depois atualizar `smtp.Contato.php.password` em `base/src/segredos.php`.
5. Preencher no site os textos "Como citar" e "Direitos de uso" (hoje têm marcadores de texto a ser
   fornecido pelo MAST) e o texto da licença escolhida.

## 3. Escolher a licença (decisão do MAST/LADHIC)

Sem `LICENSE`, ninguém tem permissão para reutilizar o material, e o Zenodo pede uma licença no
depósito. Sugestões comuns, a decidir pela instituição:

| Material | Opções frequentes |
|---|---|
| Código | MIT ou Apache-2.0 |
| Base de dados, manuais e textos | CC BY 4.0 (ou CC BY-NC 4.0, se o uso comercial deve ser vedado) |

Quando houver decisão:

1. Criar o arquivo `LICENSE` na raiz com o texto da licença escolhida (modelos em https://choosealicense.com).
2. Acrescentar em `CITATION.cff` a linha `license: MIT` (use o identificador SPDX da licença).
3. Acrescentar em `.zenodo.json` o campo `"license": "mit"` (identificador do Zenodo, em minúsculas;
   a lista está no formulário do Zenodo).
4. Atualizar a seção "Licença" do `README.md`.
5. Fazer commit e `git push` **antes** de criar a release.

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
3. Em **Choose a tag**, escolher uma tag existente (por exemplo `entrega-03-r4`) ou criar uma nova
   (por exemplo `v1.0.0`, apontando para `main`). Título: ex. "Prosopon v1.0.0 (Entrega 03)".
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

## 7. Publicar na comunidade LADHIC

1. No registro do Zenodo, em **Communities**, procurar "LADHIC" e **enviar** o registro à comunidade.
2. Os curadores da comunidade precisam **aceitar** a submissão.
3. Para que as próximas versões sejam enviadas à comunidade automaticamente, acrescentar ao
   `.zenodo.json`, depois de conferir o identificador exato da comunidade na URL dela
   (`https://zenodo.org/communities/<identificador>`):

   ```json
   "communities": [{"identifier": "<identificador-da-comunidade>"}]
   ```

   Um identificador errado faz o Zenodo ignorar ou rejeitar o campo.

## 8. Depois de publicar

1. Colocar o DOI no `README.md` (substituir "DOI: a definir") e, se quiser, o selo:
   `[![DOI](https://zenodo.org/badge/DOI/<DOI>.svg)](https://doi.org/<DOI>)`.
2. Acrescentar `doi: <DOI>` em `CITATION.cff`.
3. Atualizar a página "Como citar" do site com o DOI e o texto de citação.
4. Atualizar o checklist de `docs/VERSIONAMENTO.md` e fazer commit e push.

## 9. Checklist

- [x] Repositório no GitHub (`ladhic-mast/prosopon`) com o histórico enviado
- [x] `README.md`, `CITATION.cff` e `.zenodo.json` criados
- [ ] Conferido no GitHub que `segredos.php` não aparece
- [ ] Varredura de segredos no histórico (`gitleaks`)
- [ ] Senhas pendentes trocadas (SMTP geral, contas `root` e `zenit156_admin` do MySQL, senha de app do Gmail se exposta)
- [ ] Licença escolhida e `LICENSE` criado; `CITATION.cff` e `.zenodo.json` atualizados
- [ ] Autores definidos (hoje consta a instituição MAST como autora) e, se desejado, ORCID de cada pessoa
- [ ] Integração GitHub-Zenodo ativada para o repositório
- [ ] Release criada no GitHub e DOI obtido
- [ ] Dump, estrutura e dicionário enviados ao Zenodo
- [ ] Registro enviado à comunidade LADHIC e aceito
- [ ] DOI registrado no README, no `CITATION.cff` e na página "Como citar"
