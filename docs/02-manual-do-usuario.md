# 2. Manual do usuário do Prosopon

Projeto Prosopon (MAST) — manual de uso passo a passo do sistema em produção.
Data de referência desta consolidação: 28/12/2026.

Este documento descreve o **estado atual** do sistema, em duas partes:

- **Parte A — Site público**, para o visitante que não faz login.
- **Parte B — Painel administrativo**, para o usuário com login.

Tudo o que está aqui foi conferido no código em produção (`/var/www/html` e `/var/www/html/base`).
Quando um comportamento depende de configuração do servidor ou de decisão do MAST, o texto diz
explicitamente. O histórico do que foi feito está em `docs/01-historico-das-entregas.md`; a
administração do banco, dos usuários e do backup está em `docs/03-manual-de-administracao.md`.

Endereços usados neste manual:

| Ambiente | Endereço |
|---|---|
| Site público | `https://prosopon.mast.br/` |
| Painel administrativo | `https://prosopon.mast.br/base/` |
| Entrada do painel (login) | `https://prosopon.mast.br/base/login` |

O servidor redireciona `http://` para `https://`. Se o navegador avisar sobre o certificado, não
prossiga e avise o suporte.

---

# Parte A — Site público (visitante, sem login)

## A.1 Navegação

O menu superior é o mesmo em todas as páginas públicas e tem quatro entradas:

| Menu | Item | Página |
|---|---|---|
| INÍCIO | — | `index.html` |
| SOBRE | O PROJETO | `sobre-o-projeto.html` |
| SOBRE | O CNPq | `sobre-o-cnpq.html` |
| SOBRE | A BASE | `sobre-a-base.html` |
| SOBRE | A EQUIPE | `sobre-equipe.html` |
| SOBRE | DIREITOS DE USO | `sobre-direitos-de-uso.html` |
| SOBRE | COMO CITAR | `sobre-como-citar.html` |
| PRODUTOS | BIOGRAFIAS | `biografias.php` |
| PRODUTOS | CIENTISTAS | `pesquisa.php` |
| PRODUTOS | ESTATÍSTICAS | `estatistica.php` |
| CONTATO | — | `contato.html` |

O logotipo à esquerda também leva ao INÍCIO. Em telas estreitas o menu recolhe para o botão de três
traços (menu "hambúrguer"). O rodapé repete, em todas as páginas, os créditos de realização (MAST),
financiamento (FINEP) e apoio (CNPq e MCTI), com os respectivos logotipos e links externos.

O site registra acessos pelo Google Tag Manager do MAST (identificador `GTM-KP3523BH`), presente no
`<head>` e no `<noscript>` de todas as páginas públicas. O visitante não precisa fazer nada e não há
aviso de cookies na interface.

## A.2 Páginas da seção SOBRE

As seis páginas são páginas de leitura, sem formulário e sem consulta ao banco. Cada uma abre pelo
submenu SOBRE e tem um título no banner superior.

| Página | Conteúdo |
|---|---|
| O projeto | Apresentação do Prosopon e do recorte da base |
| O CNPq | Contexto do Conselho Deliberativo do CNPq no período 1951–1973 |
| A base | O que a base reúne e como foi montada a partir das atas |
| A equipe | Quem participa do projeto |
| Direitos de uso | Condições de uso dos dados e dos textos |
| Como citar | Forma de citação da base |

Os textos de **Direitos de uso** e **Como citar** foram fornecidos pelo MAST em 18/12/2026. O repositório do
projeto declara licença MIT para o código, CC0 1.0 para os dados e CC BY 4.0 para textos, biografias e documentação.

## A.3 Pesquisa de cientistas (`pesquisa.php`)

### A.3.1 Como abrir

1. No menu superior, abra **PRODUTOS** e clique em **CIENTISTAS**.
2. A página abre com a barra de filtros à esquerda e, à direita, um quadro com a lista de cientistas.
   A lista é carregada de `base/ppevpessoainfolist` dentro de um quadro (iframe) da própria página.
3. Enquanto nenhum filtro for aplicado, a lista mostra todos os registros.

A página também pode ser aberta já filtrada por uma pessoa, quando o visitante vem da página
Biografias pelo link "Informações dos processos". Nesse caso a lista abre com o filtro daquela pessoa
já aplicado.

### A.3.2 Pesquisa simples

A pesquisa simples é o campo de texto na barra acima da lista, dentro do quadro.

1. Clique no campo de texto (o texto de ajuda do campo é "cientista ou instituição").
2. Digite parte de um nome de cientista ou de uma instituição.
3. Clique em **Pesquisar** (o botão ao lado do campo) ou pressione Enter.

O botão ao lado do campo executa a busca completa: texto digitado **mais** os filtros marcados na
barra lateral. O botão **Pesquisar** da barra lateral faz a mesma coisa, incluindo o texto digitado.

À direita do campo há um seletor com quatro modos de comparação do texto:

| Modo | Efeito |
|---|---|
| Automático (padrão) | Compara por partes do texto |
| Exato | Compara o valor inteiro |
| Todas as palavras | Exige todas as palavras digitadas |
| Qualquer palavra | Aceita qualquer uma das palavras digitadas |

### A.3.3 Pesquisa avançada

A pesquisa avançada é uma tela separada, aberta pelo botão **Pesquisa avançada** na barra de opções
da lista.

1. Na lista de cientistas, clique em **Pesquisa avançada**.
2. Preencha um ou mais campos da tela:

| Campo | Para que serve |
|---|---|
| # | Número interno da pessoa (`idPessoa`) |
| CIENTISTA | Nome do cientista |
| GÊNERO | Feminino ou Masculino |
| COMISSÃO | Comissão do cientista |
| INSTITUIÇÃO | Instituição, com lista de sugestões ao digitar |
| campo Extra | Campo livre de apoio |
| ANO DO PROCESSO | Ano do processo |

3. Clique em **Pesquisar**. A lista volta filtrada.

Cada campo aceita um operador de comparação (igual, diferente, maior, menor, começa com, contém,
entre outros) e, quando o operador é "entre", um segundo valor. Os campos podem ser combinados com
E / OU.

**Importante:** a pesquisa avançada é enviada por POST e **não** entra no link copiado (ver A.3.7).

### A.3.4 Filtros da barra lateral

A barra lateral tem o título "FILTRAR POR:" e reúne os filtros abaixo. Nenhum deles é aplicado no
momento em que é escolhido: todos ficam pendentes até o clique em **Pesquisar**.

| Filtro | Controle | Valores |
|---|---|---|
| Sexo | duas opções exclusivas, Feminino e Masculino | `F` e `M` |
| Letra inicial | lista suspensa | A a Z |
| Comissão | lista suspensa, alimentada pela tabela `p_be_comissao_padrao` em ordem alfabética | as comissões cadastradas |
| Tipo de deliberação | lista suspensa | Aprovado (31), Indeferido (33), Cancelado (32), Adiado (30) |
| Tipo de benefício | lista suspensa, um tipo por vez | Auxílio; Estágio/iniciação científica; Pesquisa; Pós-Graduação |
| Estados do Brasil | lista suspensa | Alagoas, Amapá, Amazonas, Bahia, Ceará, Distrito Federal, Espírito Santo, Goiás, Maranhão, Mato Grosso, Mato Grosso do Sul, Minas Gerais, Pará, Paraíba, Paraná, Pernambuco, Piauí, Rio de Janeiro, Rio Grande do Norte, Rio Grande do Sul, Rondônia, Roraima, Santa Catarina, São Paulo, Sergipe, Tocantins |
| Outros países | lista suspensa | Argentina, Uruguai, Canadá, Estados Unidos, México, Jamaica, Alemanha, Bélgica, Escócia, Espanha, França, Inglaterra, Itália, Portugal, África do Sul, Índia, Austrália |

Detalhes de operação:

- **Sexo**: clicar na opção já marcada desmarca a opção e remove o filtro. As duas opções não podem
  ficar marcadas ao mesmo tempo.
- **Listas suspensas**: voltar à primeira linha (o rótulo, por exemplo "Letra inicial") remove aquele
  filtro.
- Os filtros de sexo, letra, tipo de benefício, estado, país, comissão e deliberação são cumulativos
  entre si e somados à pesquisa simples ou avançada.

### A.3.5 Botão Pesquisar (filtros cumulativos)

1. Marque ou escolha os filtros desejados na barra lateral. Nada muda na lista ainda.
2. Se quiser, digite algo na pesquisa simples.
3. Clique em **Pesquisar** (o botão da barra lateral, ao lado de **Limpar**).

Resultado esperado: a lista é recarregada uma única vez, com todos os filtros marcados somados à
pesquisa por texto. Os valores são validados no servidor antes de entrar na consulta.

Se você marcar dois filtros incompatíveis (por exemplo, sexo Feminino e um estado sem registros), a
lista aparece vazia com a mensagem "Nenhum registro encontrado".

### A.3.6 Botão Limpar

O botão **Limpar** fica ao lado de **Pesquisar**, na barra lateral.

1. Clique em **Limpar**.
2. A página é recarregada sem nenhum filtro marcado e a lista volta a mostrar todos os registros.

### A.3.7 Botão "Copiar link da busca"

O botão **Copiar link da busca** aparece na barra de pesquisa, acima dos resultados, alinhado à
direita. Ele é inserido na própria barra da lista.

1. Faça a busca que deseja compartilhar (pesquisa simples e/ou filtros da barra lateral).
2. Clique em **Copiar link da busca**.
3. O texto do botão muda para "Link copiado" por cerca de dois segundos. O endereço fica na área de
   transferência do sistema e pode ser colado em e-mail, documento ou navegador.

O link copiado é o endereço absoluto de `base/ppevpessoainfolist` com os parâmetros da busca.

**O que o link inclui:**

| Parâmetro | Origem |
|---|---|
| `cmd=search` | marca que é uma busca |
| `psearch` | texto da pesquisa simples |
| `psearchtype` | modo de comparação do texto (exato, todas as palavras, qualquer palavra) |
| `bf=1` | marca que os filtros da barra foram aplicados |
| `g` | sexo |
| `l` | letra inicial |
| `aux` | tipo de benefício Auxílio |
| `bolsa` | categoria de bolsa do tipo de benefício escolhido |
| `est` | estado |
| `pais` | país |
| `comissao` | comissão |
| `deliberacao` | tipo de deliberação |

**O que o link não inclui:**

- a **pesquisa avançada**, que é enviada por POST e não aparece na URL;
- a página da lista em que você estava (`start`);
- a ordenação das colunas (`order` e `ordertype`);
- o parâmetro técnico de cache (`_`).

Se o navegador bloquear o acesso à área de transferência, o texto do botão muda do mesmo modo, mas
nada é copiado: o código não tem um caminho alternativo de cópia. Nesse caso, copie o endereço pela
barra de endereço do navegador.

### A.3.8 Lista de resultados

A lista mostra uma linha por cientista, com as colunas:

| Coluna | Conteúdo |
|---|---|
| # | número interno da pessoa |
| CIENTISTA | nome do cientista; quando existe biografia, aparece também o link "Biografia" |
| GÊNERO | Feminino ou Masculino |
| FUNÇÃO | Beneficiário, Solicitante e/ou Orientador, conforme os processos da pessoa |
| COMISSÃO | comissão; quando o registro traz "Várias comissões", a lista mostra os nomes das comissões, um abaixo do outro |
| INSTITUIÇÃO | instituições da pessoa, uma por linha |

Cada linha tem duas ações:

- **Visualizar**: abre a ficha do cientista em uma janela sobre a lista.
- **Detalhes Processos**: abre a lista de processos daquela pessoa.

Acima da lista aparece a quantidade de registros e a navegação entre páginas. A ordenação é feita
clicando no título da coluna.

### A.3.9 Ficha do cientista

Aberta por **Visualizar** na lista.

| Campo | Conteúdo |
|---|---|
| # | número interno da pessoa |
| CIENTISTA | nome; com o link "Biografia" quando existe arquivo de biografia |
| GÊNERO | Feminino ou Masculino |
| FUNÇÃO | Beneficiário, Solicitante e/ou Orientador, uma por linha |
| COMISSÃO | nomes das comissões, **uma abaixo da outra**, quando o registro traz "Várias comissões" |
| INSTITUIÇÃO | instituições, uma por linha, com a hierarquia completa no texto de ajuda |

O link "Biografia" abre o PDF guardado na pasta `files` do site.

### A.3.10 Ficha do processo

Aberta a partir dos processos de um cientista ou da lista de processos. No topo há o botão
**Link permanente deste registro**, que copia o endereço da ficha.

Os campos aparecem nesta ordem, e os marcados como condicionais só são exibidos quando têm conteúdo:

| Campo | Observação |
|---|---|
| Nº DO PROCESSO | sempre |
| Anexos | só quando o processo ou o benefício tem arquivo no Acervo digital |
| TIPO DE BENEFÍCIO | sempre |
| Informações complementares | só quando preenchidas |
| ANO | sempre |
| ATA DA DECISÃO DO CD | número da ata |
| VISUALIZAR ATA | mostra o link "Texto da ata" e a página: "Texto da ata na pág. N" |
| Proveniência | só quando a ata do benefício tem o campo Proveniência da Ata preenchido |
| IDnumero Processo Pai | sempre |
| COMISSÃO | nomes das comissões, uma abaixo da outra, quando o registro traz "Várias comissões" |
| BENEFICIÁRIO | sempre |
| INSTITUIÇÃO DO BENEFICIÁRIO e LOCALIDADE DA INSTITUIÇÃO DO BENEFICIÁRIO | sempre |
| INSTITUIÇÃO BENEFICIÁRIA e LOCALIDADE | sempre |
| SOLICITANTE, INSTITUIÇÃO DO SOLICITANTE e LOCALIDADE | sempre |
| DELIBERAÇÃO e DESCRIÇÃO DA DELIBERAÇÃO | a descrição só aparece quando preenchida |
| CATEGORIA DE BOLSA, NÍVEL DE BOLSA | sempre |
| CATEGORIA DE AUXÍLIO, NOME DO EVENTO, QUANTIDADE, VALOR MENSAL, COMPLEMENTO MENSAL, DURAÇÃO | o nome do evento só aparece quando preenchido |
| MOEDA (BOLSA), MONTANTE DA BOLSA, MOEDA DO AUXÍLIO, MONTANTE DO AUXÍLIO | sempre |
| ORIENTADOR, INSTITUIÇÃO DO ORIENTADOR e LOCALIDADE | sempre |
| ORIGEM DA VIAGEM, DESTINO DA VIAGEM, TIPO DE TRECHO DA VIAGEM, MOEDA DA PASSAGEM, VALOR DA PASSAGEM | sempre |
| INSTITUIÇÃO VISITADA e LOCALIDADE | sempre |
| INSTITUIÇÃO MINISTRANTE e LOCALIDADE | sempre |

Campos numéricos iguais a zero não são exibidos na ficha.

**"Texto da ata"**: abre, em outra aba, o PDF da ata no endereço do Zenith, já na página do processo
(`#page=N`). O arquivo vem do campo `arquivoZenith` da ata; quando esse campo está vazio, o sistema
usa o padrão histórico `CNPq.T.1.2.002_<ano>.pdf`.

**Anexos**: cada documento aparece como um botão com ícone (PDF, imagem ou planilha) e o rótulo do
tipo do documento — Relatório, Prestação de contas, Planilha de acompanhamento, Outro documento, ou
"Documento do processo" quando o anexo antigo não tem tipo. Documentos vinculados ao benefício
aparecem com o sufixo "(este benefício)". Quando o anexo tem proveniência preenchida, ela aparece
abaixo do botão, como "Proveniência: ...". O clique abre o arquivo em outra aba, servido por
`/base/acervo?baixar=<id>`. Não existe endereço direto para o arquivo.

## A.4 Biografias (`biografias.php`)

1. No menu superior, abra **PRODUTOS** e clique em **BIOGRAFIAS**.
2. A página abre em duas colunas: à esquerda, a lista de cientistas com biografia; à direita, o PDF da
   biografia.
3. Clique no nome do cientista na lista da esquerda. O PDF correspondente é carregado na coluna da
   direita.
4. Abaixo de cada nome há o link **Informações dos processos**, que abre a pesquisa de cientistas já
   filtrada por aquela pessoa.

Enquanto nenhum nome for escolhido, a coluna da direita mostra a biografia de Adolfo Max Rothschild.

## A.5 Estatísticas (`estatistica.php`)

1. No menu superior, abra **PRODUTOS** e clique em **ESTATÍSTICAS**.
2. A página abre em duas colunas: à esquerda, o resumo estatístico; à direita, os diagramas.

As duas colunas são quadros carregados do painel (`base/pesvresumolist` e `base/diagrama`) e são
públicas: o nível anônimo tem permissão de visualização nesses dois conteúdos.

## A.6 Contato (`contato.html`)

### A.6.1 O que preencher

| Campo | Obrigatório | Limite | Observação |
|---|---|---|---|
| Nome | sim | 3 a 50 caracteres | |
| E-mail | sim | até 50 caracteres | precisa ter formato de e-mail válido |
| Mensagem | sim | até 255 caracteres | caixa de texto com 10 rem de altura |

### A.6.2 O que acontece ao enviar

1. Preencha os três campos e clique em **Enviar**.
2. O navegador valida os campos antes de enviar. Se algo estiver faltando ou o e-mail for inválido, a
   mensagem de erro aparece abaixo do campo e o envio não acontece.
3. Com os campos válidos, o formulário é enviado para `base/contato` e a mensagem é enviada por
   e-mail pela conta `prosopon@mast.br`, usando o SMTP do Gmail (`smtp.gmail.com`, porta 465, SSL). As
   credenciais ficam em `base/src/segredos.php`, fora do repositório.
4. O e-mail vai para o endereço de destino configurado no painel administrativo, com cópia opcional
   para um segundo endereço. O e-mail de quem preencheu entra como Reply-To, de modo que responder à
   mensagem responde ao visitante.
5. O tempo limite do envio é de 15 segundos.
6. Em caso de sucesso, a página mostra **"E-mail enviado com sucesso."** e o botão **Voltar**, que
   retorna ao formulário.
7. Em caso de falha, a página mostra **"OOPS! Ocorreu um erro inesperado."** seguida do detalhe
   técnico devolvido pelo servidor de e-mail.

O destino e a cópia são definidos em `/base/admin`, no cartão "Página de contato do site" (ver
`docs/03-manual-de-administracao.md`, seção 4). O visitante não vê esses endereços na página.

### A.6.3 Mensagens de erro

| Situação | O que aparece |
|---|---|
| Nome vazio | "Nome é obrigatório." |
| Nome com menos de 3 caracteres | o navegador bloqueia o envio pelo limite mínimo do campo |
| E-mail vazio | "E-mail é obrigatório." |
| E-mail com formato inválido | "Endereço de e-mail não é válido." |
| Mensagem vazia | "Mensagem é obrigatória." |
| Falha no envio pelo servidor | "OOPS! Ocorreu um erro inesperado." com o detalhe técnico |

---

# Parte B — Painel administrativo (usuário com login)

## B.1 Acesso e login

1. Abra `https://prosopon.mast.br/base/` no navegador.
2. Se você ainda não estiver autenticado, o sistema leva à tela de login (`/base/login`).
3. Informe **usuário** e **senha** e confirme.
4. Depois do login, o sistema abre a primeira listagem permitida ao seu nível — hoje, a lista de
   Instituições (`/base/pininstituicaotreelist`).
5. O menu superior e o menu lateral mostram apenas os itens permitidos ao seu nível.

Navegadores suportados: Chrome, Edge, Firefox, Safari e Opera atualizados. O Internet Explorer não é
suportado.

Para sair, use **Sair** no menu do usuário. O endereço de saída é `/base/logout`.

## B.2 Troca de senha

1. Com o login feito, abra `/base/changepassword` (item **Alterar senha** no menu do usuário).
2. Informe a senha atual.
3. Informe a nova senha e repita no campo de confirmação.
4. Clique em **Alterar**.

A senha é gravada em hash (configuração `PASSWORD_HASH` ligada em `base/src/config.php`); ninguém,
nem o administrador, consegue ler a senha gravada. Se você esqueceu a senha, o administrador redefine
por você no cadastro de usuários (ver `docs/03-manual-de-administracao.md`, seção 2).

## B.3 Menu

O painel tem menu superior e menu lateral com os mesmos itens. A ordem é:

| Item | Endereço | Para que serve |
|---|---|---|
| Administração do Banco de Dados | `/base/admin` | página inicial do painel, com atalhos e a configuração do contato |
| Cadastros | `/base/cadastros` | consulta e manutenção dos cadastros em 15 abas |
| Anexos | `/base/acervo` | enviar, abrir, baixar e excluir documentos de processos e de benefícios |
| Biografias | `/base/biografiasadmin` | inserir, substituir e remover o vínculo do PDF de biografia |
| Pacote Zenodo | `/base/exportazenodo` | só para o administrador: gera o pacote de dados para o Zenodo (`docs/03-manual-de-administracao.md`, seção 4.5) |
| Tabelas principais | — | agrupa Pessoas, Processos, Benefícios, Instituições e Localidades |
| Tabelas de apoio | — | Comissões padrão e Outros atributos |
| Tabelas auxiliares | — | Planilhão, Lattes e tabelas originais |
| Operações especiais | — | log de acerto de nomes, atualizações no banco, informações do sistema, lista de repositório |
| Segurança | — | Usuários e Auditoria |

O item **Anexos** só aparece para quem tem permissão de inclusão em processos; o item **Biografias**
só aparece para quem tem permissão na página de biografias; o item **Pacote Zenodo** só aparece para o
administrador (nível -1). No menu lateral, **Biografias** vem antes de **Anexos**; os demais itens
seguem a mesma ordem.

## B.4 Níveis de usuário e o que cada um vê

Os níveis são definidos em `base/src/userlevelsettings.php`:

| Nível | Nome | O que vê e faz |
|---|---|---|
| -1 | Administrador | acesso integral: todas as abas de Cadastros, Anexos, Biografias, Admin, Segurança e Operações especiais; é o único que vê o cartão de configuração do contato |
| 1 | Edita | vê as abas permitidas de Cadastros com Novo, Editar e Excluir; nos Anexos envia e exclui documentos de processo e de benefício; gerencia biografias; vê Admin |
| 2 | Consulta | vê as abas permitidas de Cadastros e a lista de Anexos; abre e baixa documentos; **não** vê o formulário de envio nem o botão Excluir; não gerencia biografias |
| 0 | Default | sem permissão nas páginas Cadastros, Anexos e Biografias |
| -2 | Anônimo | sem login; vê apenas o que é público (lista de cientistas, ficha do processo, estatísticas e documentos de processo e de benefício) |

Permissões das páginas próprias do painel, como estão hoje no arquivo:

| Página | -2 | 0 | 1 | 2 |
|---|---|---|---|---|
| `cadastros.php` | 0 | 0 | 8 (listar) | 8 (listar) |
| `acervo.php` | 360 (listar, ver, pesquisar, consulta) | 0 | 8 (listar) | 8 (listar) |
| `biografias_admin.php` | 0 | 0 | 8 (listar) | 0 |
| `admin.php` | 0 | 0 | 367 | 360 |
| `exportazenodo.php` | 0 | 0 | 0 | 0 |

Nas tabelas de dados, o nível 1 tem 367 e o nível 2 tem 360. A soma 367 inclui incluir, excluir,
editar, listar, ver, pesquisar e consulta; 360 inclui listar, ver, pesquisar e consulta, sem escrita.
Um envio ou uma exclusão forçada por usuário de nível 2 é recusado com mensagem, sem alteração no
banco.

## B.5 Página Admin (`/base/admin`)

1. Abra **Administração do Banco de Dados** no menu.
2. O cartão **Atalhos** tem dois botões:

| Botão | Destino |
|---|---|
| Cadastros (atas, processos, regiões, comissões, usuários) | `/base/cadastros` |
| Anexos (incluir arquivo em um processo já cadastrado) | `/base/acervo` |

O segundo botão só aparece para quem tem permissão de inclusão em processos.

3. Abaixo dos atalhos, o administrador (nível -1) vê o cartão **Página de contato do site**, com o
   e-mail de destino e o e-mail de cópia do formulário de contato. O preenchimento e as mensagens
   estão em `docs/03-manual-de-administracao.md`, seção 4.
4. O restante da página é o texto introdutório do banco de dados: a origem nas planilhas, a notação
   dos prefixos das tabelas (`p_at`, `p_be`, `p_es`, `p_ex`, `p_ge`, `p_in`, `p_pe`), as tabelas em
   árvore de instituições e de localidades, as tabelas e views somente para consulta e os links para
   os manuais em PDF guardados em `base/files`.
5. No fim da página, o administrador (nível -1) vê o cartão **Pacote de dados para o Zenodo**, com o
   botão **Abrir a página do pacote de dados** (`/base/exportazenodo`). A página e o item de menu
   **Pacote Zenodo** estão descritos em `docs/03-manual-de-administracao.md`, seção 4.5.

## B.6 Página Cadastros (`/base/cadastros`)

### B.6.1 Abrir e escolher a aba

1. Abra **Cadastros** no menu (ou o atalho na página Admin).
2. As abas aparecem em dois grupos, e só são exibidas as permitidas ao seu nível:

**Tabelas principais**

| Aba | Tabela | Colunas |
|---|---|---|
| Atas | `p_be_ata` | Nº da ata, Data, Arquivo no Zenith, Processos, Anexos PDF |
| Processos | `p_be_processo` | Nº do processo, Processo pai, Anexos PDF |
| Regiões/continentes | `p_be_regiao_continente` | Região/continente, Localidades |
| Pessoas | `p_pe_pessoa` | Nome, Nome reduzido, Sexo, Área de conhecimento |
| Instituições | `p_in_instituicao_tree` | Instituição, Nome relacionado, Nível, Instituição pai |
| Localidades | `p_be_localidade_tree` | Localidade, Nível, Região/continente |
| Benefícios | `p_be_beneficio` | Ano, Seq. ano, Ata, Processo, Comissão |

**Tabelas de apoio e segurança**

| Aba | Tabela | Colunas |
|---|---|---|
| Comissões padrão | `p_be_comissao_padrao` | Comissão padrão, Área de conhecimento |
| Outros atributos | `p_at_atributo` | Atributo, Valor, Atributo superior |
| Áreas de conhecimento | `p_pe_area_conhecimento` | Área de conhecimento |
| Instituições superadas | `p_in_superada` | Instituição que fica, Instituição que sai, Código que sai, Por, Quando |
| Pessoas superadas revertidas | `p_pe_superado_revertido` | Pessoa superada, Pessoa, Nome original, Por, Quando |
| Lattes validado | `p_pe_lattes_validado` | Validado, ID Lattes |
| Planilhão | `p_ex_planilha` | Ano, Seq. ano, Ata, Processo, Beneficiário, Tipo de benefício |
| Usuários | `p_ge_usuario` | Nome, E-mail, Nível |

3. Clique no nome da aba. A aba escolhida fica destacada e a lista é recarregada.

Se o seu nível não permitir nenhuma aba, a página mostra "Você não tem permissão para consultar
nenhum cadastro."

### B.6.2 Pesquisar, ordenar e paginar

1. **Pesquisar**: digite parte de um nome ou número no campo "Pesquisar" e clique em **Pesquisar**.
   A busca vale para as colunas marcadas como pesquisáveis naquela aba.
2. **Limpar**: o link ao lado do botão volta à lista completa da aba.
3. **Ordenar**: clique no título de uma coluna. O ícone ao lado do título indica a ordem; um novo
   clique inverte entre crescente e decrescente.
4. **Paginação**: 25 registros por página, com os botões Anterior, os números das páginas e Próxima.
   A navegação mantém a aba, a busca e a ordenação.
5. Ao lado dos botões aparece a quantidade total de registros da aba com a busca aplicada.

### B.6.3 Ver, Novo, Editar e Excluir

1. **Ver**: clique em **Ver** na linha. O cartão do registro abre acima da lista, com todos os campos
   da aba. Na aba Atas o cartão mostra também até 50 processos vinculados. O rodapé do cartão tem
   **Editar**, **Excluir**, **Anexos PDF** (nas abas Atas e Processos) e **Fechar**.
2. **Novo**: o botão verde acima da lista abre a tela de inclusão daquela tabela.
3. **Editar**: abre a tela de alteração do registro.
4. **Excluir**: abre a tela de exclusão do registro.
5. Depois de salvar ou confirmar, você volta para a página Cadastros, na mesma aba, busca, ordem e
   página.

As telas de Novo, Editar e Excluir são as telas originais do sistema, com as mesmas validações e a
mesma auditoria. A página Cadastros é somente leitura no banco: ela nunca grava, altera ou exclui.

A aba **Planilhão** é somente consulta: não tem Novo, Editar nem Excluir. A senha dos usuários nunca é
exibida na aba Usuários.

## B.7 Cadastros: procedimentos por tabela

### B.7.1 Atas

1. Abra a aba **Atas** e clique em **Novo ata**.
2. Preencha:

| Campo | Obrigatório | Regra |
|---|---|---|
| Nº da ata | sim | número inteiro maior que zero; não pode repetir |
| Data | sim | data válida, não posterior à data de hoje |

3. Clique em **Adicionar**.

O campo **Arquivo no Zenith** aparece como coluna na aba Atas (pesquisável e ordenável) e é usado pelo
link "Texto da ata" da ficha pública. Ele **não** está no formulário de inclusão nem de edição da ata:
o formulário tem apenas Nº da ata e Data. O preenchimento desse campo é feito por SQL, descrito em
`docs/03-manual-de-administracao.md`, seção 7.

Para excluir uma ata é preciso que ela não tenha processos vinculados nem anexos no Acervo digital.

### B.7.2 Processos

1. Abra a aba **Processos** e clique em **Novo processo**.
2. Preencha o número do processo e, se houver, o processo pai.
3. No bloco **Anexos do processo (opcional)**, escolha o tipo do documento, o arquivo e, se precisar,
   clique em **Adicionar outro arquivo** (até 10 arquivos por envio).
4. Clique em **Adicionar**.

Nas telas de edição aparece a lista "Já no Acervo digital:" com os documentos que o processo já tem.
Para excluir um processo é preciso que ele não tenha anexos no Acervo digital.

### B.7.3 Pessoas

1. Abra a aba **Pessoas** e clique em **Novo pessoa**.
2. Preencha nome, nome reduzido, sexo e área de conhecimento.
3. Clique em **Adicionar**.

A exclusão é bloqueada quando a pessoa aparece como beneficiário, solicitante ou orientador em algum
benefício.

### B.7.4 Instituições (inclui "Nome relacionado")

1. Abra a aba **Instituições** e clique em **Novo instituição**.
2. Preencha:

| Campo | Observação |
|---|---|
| Instituição | nome da instituição |
| Nome relacionado | nome alternativo ou atual da mesma instituição (por exemplo, Universidade de Recife → Universidade de Pernambuco) |
| Nível | nível na árvore de instituições |
| Instituição pai | instituição superior na árvore |

3. Clique em **Adicionar**.

O campo **Nome relacionado** aparece também na coluna da aba e na pesquisa de pessoas do site: o campo
Instituição da pesquisa avançada tem autocompletar e mostra "Nome (nome relacionado)", e a busca
encontra a instituição por qualquer um dos dois nomes.

A exclusão é bloqueada quando a instituição aparece em algum benefício ou quando tem instituições
filhas na árvore.

### B.7.5 Localidades

1. Abra a aba **Localidades** e clique em **Novo localidade**.
2. Preencha o nome, o nível e a região/continente.
3. Clique em **Salvar**.

A exclusão é bloqueada quando a localidade aparece em algum benefício ou quando tem nível 2 associado.

### B.7.6 Benefícios

1. Abra a aba **Benefícios** e clique em **Novo benefício**.
2. No topo do formulário, preencha os campos obrigatórios:

| Campo | Observação |
|---|---|
| Ano | ano do benefício |
| Nome do beneficiado | pessoa beneficiária |
| Instituição do beneficiado | instituição de vínculo do beneficiário |
| Comissão | comissão que analisou o benefício |
| Tipo de benefício | tipo do benefício |

3. Em seguida, no mesmo formulário:

| Bloco | Conteúdo |
|---|---|
| Informações complementares | texto livre, opcional; aparece na ficha pública só quando preenchido |
| Anexos (opcional) | tipo do documento, arquivo e o botão **Adicionar outro arquivo**; os arquivos ficam vinculados **somente a este benefício** |
| Demais informações (opcionais) | todos os outros campos, incluindo Ata, Processo, Sequência, Proveniência da Ata e os valores de bolsa e de auxílio |

4. Clique em **Salvar**.

Observações de operação:

- São 7 campos obrigatórios e 36 opcionais. Os campos numéricos deixados em branco são gravados como
  zero.
- O bloco de anexos do benefício não pede a ata: o número do benefício entra no nome do arquivo, antes
  do tipo (`..._b<idGeral>_relatorio.pdf`). Documentos do processo devem ser anexados no cadastro do
  processo ou na tela Anexos.
- **Proveniência da Ata** é um texto livre de até 255 caracteres, exibido na ficha pública logo abaixo
  de "VISUALIZAR ATA" quando preenchido.
- Um benefício com anexo próprio não pode ser excluído antes de excluir os anexos.

## B.8 Acervo digital (`/base/acervo`)

A tela tem o título "Anexos — documentos dos processos e dos benefícios". Os arquivos ficam fora da
pasta pública do site, em `/var/lib/prosopon/acervo`, e não existe endereço direto para um documento:
a abertura passa sempre por esta página, que confere a permissão.

### B.8.1 Enviar um documento de processo

1. Abra **Anexos** no menu.
2. No cartão **Enviar arquivo**, escolha **Tipo do anexo** = Processo.
3. Digite o número do processo no campo **Processo** e escolha o processo na lista de resultados que
   aparece abaixo (a lista começa a partir de 2 caracteres).
4. No bloco de linhas, escolha o **Tipo do documento**: Relatório, Prestação de contas, Planilha de
   acompanhamento ou Outro documento.
5. Preencha a **Proveniência** (opcional, até 255 caracteres): é a origem do documento, não o nome do
   arquivo.
6. Escolha o **Arquivo**.
7. Para mais documentos no mesmo envio, clique em **Adicionar outro arquivo** e repita os passos 4 a 6
   (até 10 arquivos).
8. Clique em **Enviar**.

O campo **Identificador** é opcional no envio de processo: o número do processo já entra no nome do
arquivo.

### B.8.2 Enviar um documento de benefício

1. Escolha **Tipo do anexo** = Benefício.
2. Digite parte do nome do beneficiário (mínimo 3 letras) e escolha o registro na lista, que mostra
   nome, processo, ano, tipo do benefício e ata.
3. Escolha o tipo do documento, a proveniência e o arquivo, como no envio de processo.
4. Clique em **Enviar**.

### B.8.3 Regra do nome do arquivo

Formato: `[ata]_[data]_[processo]_[tipo].[extensão]`.

| Situação | Exemplo |
|---|---|
| Processo em uma única ata | `1015_1970-03-24_15126-69_relatorio.pdf` |
| Processo sem ata única | `processo_2026-12-18_15126-69_relatorio.pdf` |
| Documento de benefício | `1015_1970-03-24_15126-69_b12345_relatorio.pdf` |

Regras aplicadas ao nome:

- o número da ata vai sem zeros à esquerda;
- a data vai em `AAAA-MM-DD`; quando a ata não tem data, usa-se `sem-data`; no envio sem ata, usa-se a
  data de inclusão;
- o identificador vira um "slug": acentos passam para ASCII, tudo fica em minúsculas, o que não for
  letra ou número vira `-`, as pontas são limpas e o resultado é limitado a 60 caracteres;
- se o nome já existir no mesmo vínculo, o sistema acrescenta `-2`, `-3` e assim por diante.

### B.8.4 Limites atuais

| Item | Valor atual |
|---|---|
| Formatos aceitos no envio | PDF e imagens: `pdf`, `jpg`, `jpeg`, `png`, `gif`, `webp`, `tif`, `tiff` |
| Formatos apenas para download | `xlsx`, `xls`, `ods`, `csv` |
| Limite por arquivo | 50 MB (52.428.800 bytes), lido de `upload_max_filesize` e limitado a esse teto |
| Limite por envio | lido de `post_max_size`, hoje 512 MB |
| Arquivos por envio | 10 |
| Ata obrigatória no anexo de processo | não |
| Anexo de ata pelo envio | não é mais oferecido; os anexos de ata existentes continuam listáveis e baixáveis |

Os limites vêm do arquivo de configuração do PHP
`/etc/php/8.1/apache2/conf.d/99-prosopon-acervo.ini`, com `upload_max_filesize = 50M`,
`post_max_size = 512M`, `max_input_time = 600` e `max_execution_time = 300`. O navegador avisa antes
do envio quando o arquivo passa do limite ou quando o conjunto passa do total.

### B.8.5 Consultar, abrir, baixar e excluir

1. **Filtrar**: use o seletor de tipo (Todos os tipos, Ata, Processo, Benefício) e o campo de pesquisa,
   que procura por número do processo, número da ata, nome do arquivo, proveniência, nome original e
   nome do beneficiário. **Limpar** remove os filtros.
2. **Filtro ativo**: quando a tela é aberta por um atalho (por exemplo, "Anexos PDF" em Cadastros), uma
   faixa azul mostra o filtro aplicado e o botão **remover filtro**.
3. **Abrir**: mostra o documento em uma nova aba do navegador.
4. **Baixar**: salva o arquivo com o nome do acervo.
5. **Excluir**: clique em Excluir na linha e confirme na caixa de confirmação. O registro sai da lista
   e o arquivo é movido para `/var/lib/prosopon/acervo/lixeira` com o prefixo `AAAAMMDD-HHMMSS_`.

A lista mostra Tipo, Ata, Data da ata, Processo, Documento, Arquivo, Proveniência, Tamanho, Enviado
por, Em e Ações, com 25 registros por página. A recuperação de um arquivo excluído não é feita pela
tela: o procedimento está em `docs/03-manual-de-administracao.md`, seção 6.

### B.8.6 Mensagens do Acervo digital

| Mensagem | Significado |
|---|---|
| "Escolha o tipo do anexo: processo ou benefício." | o tipo não foi informado ou é ata |
| "Você não tem permissão para incluir anexos do tipo X." | seu nível não permite incluir naquele tipo |
| "Escolha o processo do anexo." | o processo não foi escolhido ou não existe |
| "Escolha o beneficiário do anexo." | o benefício não foi escolhido ou não existe |
| "Escolha o tipo do documento para o arquivo N." | falta o tipo do documento naquela linha |
| "Não foi possível montar o identificador do arquivo N a partir do número do processo." | o processo não tem número utilizável |
| "Envie no máximo 10 arquivos por vez." | passou de 10 arquivos no mesmo envio |
| "O arquivo N não é um upload válido." | o envio não chegou como upload do PHP |
| "O arquivo N foi escolhido mais de uma vez." | o mesmo conteúdo foi selecionado duas vezes |
| "O arquivo N já está anexado: <nome>." | o mesmo conteúdo já está no mesmo vínculo |
| "O arquivo está vazio." | arquivo de 0 byte |
| "O arquivo tem X MB e excede o limite de 50 MB." | passou do limite por arquivo |
| "Formato não aceito: envie PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF)." | extensão fora da lista de envio |
| "Formato não aceito: o conteúdo do arquivo não é PDF nem imagem (JPG, PNG, GIF, WEBP, TIFF)." | o conteúdo não corresponde a nenhum formato aceito |
| "O conteúdo do arquivo (tipo) não corresponde à extensão .ext." | a assinatura do arquivo não bate com a extensão |
| "O arquivo excede o limite de upload do servidor (upload_max_filesize)." | o PHP recusou pelo limite do servidor |
| "O arquivo excede o limite de envio do formulário (post_max_size)." | o conjunto passou do limite por envio |
| "O envio do arquivo foi interrompido. Tente novamente." | envio parcial |
| "O servidor não tem pasta temporária disponível para o envio." | falta a pasta temporária do PHP |
| "O servidor não conseguiu gravar o arquivo temporário." | falha de escrita no temporário |
| "O servidor bloqueou o envio do arquivo por extensão." | bloqueio por extensão no PHP |
| "Falha no envio do arquivo (código N)." | erro de upload não previsto |
| "Nenhum arquivo foi enviado." | o formulário foi enviado sem arquivo |
| "... Nenhum arquivo foi gravado. Corrija e envie novamente." | houve erro em pelo menos uma linha e nada foi gravado |
| "Anexo X incluído no Acervo digital." | envio concluído com um arquivo |
| "Anexos X, Y incluídos no Acervo digital." | envio concluído com mais de um arquivo |
| "Não foi possível gravar o arquivo N em <pasta>. Verifique a permissão da pasta." | falha de escrita no acervo |
| "Não foi possível renomear o arquivo para N." | falha ao renomear para o padrão |
| "Não foi possível registrar o anexo N no banco de dados. O arquivo foi descartado." | falha no `INSERT` de `p_ge_anexo` |
| "Anexo não encontrado." | o identificador do anexo não existe mais |
| "Você não tem permissão para excluir anexos do tipo X." | seu nível não permite excluir naquele tipo |
| "Não foi possível mover o arquivo para a lixeira. Exclusão não realizada." | falha ao mover para a lixeira |
| "Não foi possível excluir o registro do anexo no banco de dados." | falha no `DELETE` de `p_ge_anexo` |
| "Anexo X excluído. O arquivo foi movido para a lixeira do acervo." | exclusão concluída |
| "Você não tem permissão para abrir este anexo." | seu nível não permite listar aquele tipo |
| "O arquivo X não foi encontrado no acervo." | o registro existe, mas o arquivo não está na pasta |
| "Não foi possível ler o arquivo X." | falha de leitura do arquivo no disco |

Quando a pasta do acervo não existe ou não tem permissão de escrita, a tela mostra um aviso amarelo
com os dois caminhos e o envio e a exclusão ficam indisponíveis até a correção pelo administrador do
servidor.

## B.9 Biografias (`/base/biografiasadmin`)

1. Abra **Biografias** no menu.
2. A tela mostra o campo de pesquisa por nome do cientista, o formulário de envio e a lista de
   cientistas com a coluna Biografia.
3. **Pesquisar**: digite parte do nome e clique em **Pesquisar**. **Limpar** volta à lista completa.
4. **Inserir ou substituir**:
   1. No formulário, escolha o cientista na lista **Cientista** (quem já tem biografia aparece com o
      sufixo "(já tem biografia)").
   2. Escolha o **Arquivo PDF da biografia**.
   3. Clique em **Gravar**.
   4. O arquivo é renomeado a partir do nome enviado, gravado na pasta `files` do site e passa a
      substituir a biografia anterior daquele cientista.
5. **Escolher**: o botão na linha da lista seleciona aquele cientista no formulário.
6. **Remover vínculo**: o botão na linha da lista pede confirmação e remove o registro da tabela
   `p_pe_biografia`. O arquivo **permanece** na pasta `files`.

A lista mostra até 200 cientistas por consulta, com as colunas #, Cientista, Biografia e Ações. O link
do nome do arquivo abre o PDF em outra aba.

Mensagens da tela:

| Mensagem | Significado |
|---|---|
| "Você não tem permissão para gerenciar biografias. Entre com um usuário que tenha permissão de edição em biografias." | seu nível não permite gerenciar |
| "Escolha a pessoa da biografia." | o cientista não foi escolhido |
| "Escolha o arquivo PDF da biografia." | o arquivo não foi enviado |
| "O arquivo excede o limite de 50 MB." | passou do limite por arquivo |
| "A biografia deve ser um arquivo PDF." | extensão ou conteúdo diferente de PDF |
| "A pasta de arquivos não está disponível para gravação." | a pasta `files` não existe ou não tem permissão |
| "Não foi possível gravar o arquivo em <pasta>." | falha de escrita |
| "Não foi possível renomear o arquivo para N." | falha ao renomear |
| "Não foi possível registrar a biografia no banco de dados. O arquivo foi descartado." | falha no `INSERT`/`UPDATE` de `p_pe_biografia` |
| "Biografia de X gravada em N." | envio concluído |
| "Não foi possível remover o vínculo da biografia." | falha no `DELETE` de `p_pe_biografia` |
| "Vínculo da biografia de X removido. O arquivo permanece na pasta files." | remoção concluída |

## B.10 Mensagens de validação dos cadastros

Regras aplicadas nas telas de Novo, Editar e Excluir, conferidas em `base/src/userfn.php` e nos models
das tabelas.

| Situação | Mensagem |
|---|---|
| Ata com número zero ou negativo | "O número da ata deve ser um número inteiro maior que zero." |
| Ata sem data | "A data da ata é obrigatória." |
| Ata com data inválida | "Data da ata inválida: <valor>." |
| Ata com data futura | "A data da ata não pode ser posterior à data atual." |
| Ata com número já cadastrado | "Já existe outra ata cadastrada com o número N." |
| Exclusão de ata com anexos | "Existe(m) N anexo(s) vinculado(s) a esta ata no Acervo digital. Exclua os anexos antes." |
| Exclusão de ata com processos | "Existe(m) N processo(s) vinculado(s) a esta ata na tabela p_be_beneficio." |
| Exclusão de ata com benefícios | "Existe o campo IDnumeroAta associado à ata na tabela p_be_beneficio campo(s) idGeral: ..." |
| Exclusão de processo com anexos | "Existe(m) N anexo(s) vinculado(s) a este processo no Acervo digital. Exclua os anexos antes." |
| Exclusão de processo com benefícios | "Existe o campo IDnumeroProcesso associado à ata na tabela p_be_beneficio campo(s) idGeral: ..." |
| Exclusão de comissão em uso | "Existe o campo IDcomissao associado à ata na tabela p_be_beneficio campo(s) idGeral: ..." |
| Exclusão de região com localidades | "Existe(m) N localidade(s) vinculada(s) a esta região na tabela p_be_localidade_tree." |
| Exclusão de instituição em uso | "Existe o campo <campo> associado à instituição na tabela p_be_beneficio - idGeral=..." |
| Exclusão de instituição com filhas | "Não pode eliminar porque tem 'filhas' associadas" |
| Exclusão de localidade em uso | "Existe o campo <campo> associado à localidade na tabela p_be_beneficio - idGeral=..." |
| Exclusão de localidade com nível 2 | "Não pode eliminar porque tem nivel 2 associado" |
| Exclusão de pessoa em uso | "Existe o campo <campo> associado à pessoa na tabela p_be_beneficio - idGeral=..." |
| Exclusão de atributo em uso | "Existe o campo <campo> associado na tabela p_be_beneficio campo(s) idGeral: ..." |
| Usuário com nome curto | "O nome do usuário deve ter pelo menos 3 caracteres." |
| Usuário sem nível | "O nível de usuário deve ser informado." |
| Usuário novo sem senha | "A senha é obrigatória no cadastro de um novo usuário." |
| Usuário com nome repetido | "Já existe um usuário cadastrado com o nome X." |
| Exclusão do próprio usuário | "Não é permitido excluir o próprio usuário logado." |
| Exclusão de usuário inexistente | "Usuário não encontrado." |
| Exclusão do último administrador | "Não é permitido excluir o último usuário administrador." |
| Identificador inválido na exclusão de usuário | "Registro inválido." |

As mensagens de bloqueio de exclusão terminam com "Eliminação não realizada". Para excluir uma ata ou
um processo que tem anexo, exclua antes os anexos na tela Anexos.

Na edição de usuário, deixar a senha em branco mantém a senha atual.

## B.11 Auditoria vista pelo usuário

Toda inclusão, alteração e exclusão nas tabelas auditadas fica registrada na tabela `p_ge_audit`, com
usuário, data e hora, tabela, campo, chave e valores anterior e novo. No Acervo digital ficam
registradas a inclusão (`A`) e a exclusão (`D`) do anexo, com o nome do arquivo. A consulta é feita
pela página **Segurança → Auditoria** (`/base/pgeauditlist`) ou por SQL, como descrito em
`docs/03-manual-de-administracao.md`, seção 5.

Campos marcados como senha são mascarados na trilha: a senha nunca aparece na auditoria.
