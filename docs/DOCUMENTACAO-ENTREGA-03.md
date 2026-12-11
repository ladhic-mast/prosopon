# 4.5. Entrega 03 — Evolução Funcional, UX, Analytics e Versionamento

Projeto Prosopon (MAST) — aplicação em `/var/www/html` (PHPMaker 2022, PHP/MySQL, Apache).
Data de fechamento desta documentação: 01/12/2026. Atualizada em 11/12/2026 com as correções pedidas na reunião do dia (seção 7).

Este documento descreve, requisito por requisito, o que foi feito, onde está no código, o que
foi conferido e o que ainda depende de ação do MAST. A seção "Estado de verificação" (item 4)
separa o que foi observado do que não pôde ser testado.

---

## 1. Resumo por requisito

| # | Requisito | Situação |
|---|---|---|
| 1 | Ficha do processo e navegação pública | Atendido (rótulos, Acervo MAST, Direitos de uso, nova busca sem "Limpar") |
| 2 | Anexos: campo Proveniência | Atendido (banco, cadastro e ficha pública) |
| 3 | "Área do conhecimento" → "Comissão" e lista completa de processos | Atendido |
| 4 | Nomes das comissões no lugar de "Várias comissões" | Atendido (corrigido na última rodada) |
| 5 | Filtro por Tipo de deliberação | Atendido |
| 6 | URLs permanentes (registro e busca) | Atendido |
| 7 | Gestão de biografias | Atendido (página administrativa nova) |
| 8 | Analytics / Google Tag Manager | Implementado em todas as páginas com a tag **provisória de teste** GTM-PF8CHRXG; falta o script/tag oficial do MAST (a troca é mecânica, nos 12 arquivos) |
| 9 | Versionamento e sanitização de credenciais | Parcial: Git, senhas fora do código, senhas de usuário em hash e troca da maior parte das credenciais feitos (01/12/2026, etiqueta `entrega-03-r2`); troca da senha de SMTP e das contas `root`/`zenit156_admin` do MySQL, auditoria em `/root` e publicação no GitHub/Zenodo dependem do MAST |
| 10 | Vínculo com o Zenith e dump com DOI | Campo editável criado; preenchimento das atas e depósito no Zenodo pendentes |

---

## 2. O que foi feito em cada requisito

### 2.1 Ficha do processo e navegação pública

- **Rótulos** em `base/lang/portuguese-prosopon.xml`, tabela `p_pe_v_pessoa_beneficio`:
  - "Nº da Ata, data" passou a **"ATA DA DECISÃO DO CD"** (campo `idnumeroata`);
  - "Página do processo" passou a **"VISUALIZAR ATA"** (campo `pagprocesso`).
- **Acervo MAST** ao lado de "Texto da ata": `base/models/PPeVPessoaBeneficio.php` monta
  `Texto da ata | Acervo MAST na pág. N`. Os dois links abrem o PDF da ata no Zenith
  (o primeiro na página do processo).
- **"Documentos do processo" → "Anexos"**: `base/views/PPeVPessoaBeneficioView.php`.
- **Direitos de uso** e **Como citar**: duas páginas separadas, `sobre-direitos-de-uso.html`
  e `sobre-como-citar.html`, com o mesmo layout das demais páginas "Sobre". Os itens
  "DIREITOS DE USO" e "COMO CITAR" estão no menu SOBRE de `index.html`, `sobre-*.html`,
  `contato.html`, `estatistica.php`, `pesquisa.php` e `biografias.php`. **As páginas existem,
  mas sem os textos definitivos**: os textos devem ser fornecidos pela equipe do MAST para
  serem inseridos.
- **Nova busca sem clicar em "Limpar"**: ao escolher um filtro novo, a pesquisa anterior é
  descartada automaticamente (`limparPesquisaAnterior()` em
  `base/models/PPeVPessoaInfoList.php`, acionado pelo parâmetro `novo=1`).
  O campo "Nova busca" proposto na primeira versão foi removido a pedido; o mecanismo atual
  atende ao requisito sem botão extra.
- **Filtros Feminino/Masculino** (`pesquisa.php` + `js/funcoes.js`, função `trataGenero`):
  trocam entre si e desmarcam ao clicar de novo, voltando à pesquisa completa. O script
  carrega com versão na URL (`funcoes.js?v=...`) para evitar uso de cópia antiga em cache.

### 2.2 Cadastro de anexos e campo Proveniência

- Banco: `sql/001_p_ge_anexo_proveniencia.sql` — a coluna `descricao` de `p_ge_anexo`
  passou a `proveniencia`. O campo "Descrição" não existe mais.
- Cadastro: `base/views/Acervo.php` e `base/models/Acervo.php` mostram o campo e a coluna
  **Proveniência** (texto livre, independente do nome do arquivo).
- `base/src/userfn.php`: as listagens de anexos trazem `proveniencia`.
- Visualização pública: a ficha do processo exibe "Proveniência: ..." abaixo de cada anexo.

### 2.3 "Área do conhecimento" → "Comissão" e lista completa de processos

- Rótulos `idareacon` e `areaconhecimento` passaram a **"COMISSÃO"** nos resultados
  (`portuguese-prosopon.xml`).
- Filtro: em `pesquisa.php` o seletor de área virou **"Comissão"**, alimentado pela tabela
  `p_be_comissao_padrao` (13 itens). A leitura usa as mesmas credenciais da aplicação
  (`Database_Connecting`).
- Processos do pesquisador: ao abrir os processos de um beneficiário a partir de uma busca
  por comissão, o filtro anterior não é herdado e **todos** os processos dele são listados
  (`base/models/PPeVPessoaBeneficioList.php`).

### 2.4 Nomes das comissões em vez de "Várias comissões"

- `comissoesDaPessoa()` / `comissoesDaPessoaTexto()` em `base/src/userfn.php` devolvem os
  nomes distintos de todas as comissões da pessoa (tabela `p_be_beneficio` ligada a
  `p_be_comissao_padrao`), sem limite de quantidade.
- Aplicado em três pontos: `base/models/PPeVPessoaInfo.php` (lista de resultados),
  `base/models/PPeVPessoaBeneficio.php` (ficha) e `base/views/PPeVPessoaInfoMaster.php`
  (cabeçalho da lista de processos).
- **Correção na última rodada**: a primeira versão não funcionava porque a expressão regular
  não tratava UTF-8 (`/i` em vez de `/iu`). Corrigido nos três pontos.
- Exemplo conferido: Annie Prouvost Danon passou a exibir "Biologia; Ciências Bio-Médicas".

### 2.5 Filtro por Tipo de deliberação

- `pesquisa.php`: seletor "Tipo de deliberação" com Aprovado (31), Indeferido (33),
  Cancelado (32) e Adiado (30) — os mesmos códigos de `views/Mast.php`. O valor vazio do
  seletor equivale a "Todas".
- `PPeVPessoaInfoList.php`: filtro `deliberacao` sobre `p_be_beneficio.IDbenefDeliberacaoTipo`.

### 2.6 URLs permanentes

- **Registro**: a ficha já usa a chave na rota (`/ppevpessoabeneficioview/<idGeral>`); foi
  acrescentado o botão "Link permanente deste registro".
- **Busca**: `pesquisa.php` aceita `comissao`, `deliberacao` e os demais filtros na URL, e
  ganhou o botão "Link permanente desta busca" que copia o endereço com os filtros.

### 2.7 Gestão de biografias

- Viabilidade: possível na estrutura atual, pois as biografias são PDFs em `base/files`
  ligados à pessoa pela tabela `p_pe_biografia` (98 registros).
- Implementação: página administrativa **Biografias**, rota `/biografiasadmin`
  (`base/models/BiografiasAdmin.php`, `base/controllers/BiografiasAdminController.php`,
  `base/views/BiografiasAdmin.php`), com permissão própria e item no menu.
- Permite listar cientistas, **inserir** biografia (envio de PDF) para quem não tem,
  **substituir** a de quem já tem e remover o vínculo.
- Correção na última rodada: o formulário apontava para a rota `biografias_admin`
  (inexistente) em vez de `biografiasadmin`, causando o erro 404.

### 2.8 Monitoramento de acessos (Google Tag Manager)

- Container **GTM-PF8CHRXG** (script `async` + `gtag('js', new Date())` no `<head>` e `noscript` no início do `<body>`) em
  todas as páginas públicas: `index.html`, `contato.html`, `mensagem-enviada.html`,
  `sobre-*.html` (5), `estatistica.php`, `pesquisa.php`, `biografias.php`, e no layout do
  painel (`base/views/layout.php`).
- A tag inicial (GTM-P6P3T6KV) foi substituída em 01/12/2026 pela tag de teste
  (**GTM-PF8CHRXG**), usada até o MAST fornecer o script oficial,, nos mesmos 12 arquivos. Pacote: `correcao-tag-gtm/`
  (`aplicar.sh`, `restaurar.sh`). O `noscript` usa o novo ID.
- Observação técnica: o trecho fornecido carrega `gtm.js` e define `gtag()`, padrão do Google
  Analytics, e não o snippet oficial do Tag Manager (`dataLayer.push({'gtm.start': ...})`).
  Se o painel não registrar acessos, pedir ao MAST o código exato do container.
- A validação final (recebimento de dados no painel do Google) é do MAST.

### 2.9 Versionamento e sanitização de credenciais

- **Senhas fora do código**: as credenciais que estavam em `base/src/userfn.php`,
  `config.php`, `config.production.php`, `config.development.php`,
  `base/views/Contato.php` e `ContatoOld.php` (banco, SMTP, administrador, API e chaves)
  foram movidas para **`base/src/segredos.php`** (modo 640, 14 valores). Os arquivos de código
  passaram a ler desse arquivo. Ferramenta: `correcao-final/segredos/externalizar.php`
  (idempotente; não imprime valores).
- `base/src/segredos.exemplo.php` lista só os nomes das chaves, para quem clonar o projeto.
- **Git**: repositório criado em `/var/www/html`, commit `493181f` e etiqueta `entrega-03`.
  `.gitignore` exclui `segredos.php`, `config.developmentx.php`, `userfnold.php`,
  `base/files/`, `base/vendor/`, logs e dumps. Antes do commit, o script confere se algum
  valor de `segredos.php` aparece nos arquivos versionados (resultado: 0 ocorrências).
  Cada entrega futura recebe sua etiqueta (`entrega-04`, ...), sem sobrescrever as anteriores.
- **Auditoria**: `docs/auditar-credenciais.sh` (grava o relatório
  `senhas_encontradas_expostas.txt` em `/root`, modo 600, fora do Git).
- **Documentação para publicação**: `docs/VERSIONAMENTO.md` (GitHub e Zenodo/LADHIC) e
  `docs/gerar-documentacao-banco.sh` (estrutura do banco e dicionário de campos).

### 2.10 Vínculo com o Zenith e dump com DOI

- Como o link era construído: a página do processo montava o endereço do PDF da ata a partir
  do ano, no padrão fixo `CNPq.T.1.2.002_<ano>.pdf`, sem campo no banco.
- Novo campo estruturado **`p_be_ata.arquivoZenith`** (`sql/002_p_be_ata_arquivo_zenith.sql`),
  editável em **Cadastros → Atas**. `arquivoZenithDaAta()` (`base/src/userfn.php`) usa o
  valor cadastrado e, se vazio, mantém o padrão histórico, de modo que nada quebra.
- Por ser coluna da tabela `p_be_ata`, o campo entra no dump exportado como dado estruturado.
- Preparação do depósito no Zenodo: passos em `docs/VERSIONAMENTO.md`.

---

## 3. Correções feitas após a primeira instalação

| Problema relatado | Causa | Correção |
|---|---|---|
| Filtros Feminino/Masculino não trocavam nem desmarcavam | JS antigo em cache do navegador com HTML novo | `funcoes.js?v=<versão>` em `pesquisa.php` e `index.html` |
| Lista de Comissão vazia no filtro | `pesquisa.php` lia credenciais de `config.development.php` (sem acesso) | Passou a usar `Database_Connecting` |
| 404 "Rota 'biografias_admin'" | Rota registrada é `biografiasadmin` | Corrigido no model e na view |
| "Várias comissões" ainda aparecia | Regex sem modificador UTF-8 | `/iu` em 3 arquivos |
| GTM ausente em 9 páginas | Só havia em 3 | Tag adicionada em todas |
| Troca da tag do Google | Tag de teste, até o MAST fornecer a oficial | GTM-P6P3T6KV substituída por GTM-PF8CHRXG em 12 arquivos |
| Senhas no código | Credenciais literais em 6 arquivos | Movidas para `segredos.php` |

---

## 4. Estado de verificação

**Conferido por observação direta** (consultas ao servidor e ao banco em 01/12/2026):

- Lista de pesquisa carrega com 17.014 registros após a mudança das senhas.
- Filtros no servidor: sexo F 3.868 / M 13.103; comissão 1: 3.402; comissão 2: 2.470;
  deliberação Aprovado: 13.404; sem filtro, volta a 17.014.
- Seletor de comissões com 13 itens e seletor de deliberação presentes no HTML de
  `pesquisa.php`.
- Ficha da Annie Prouvost Danon exibe "Biologia; Ciências Bio-Médicas".
- Link "Direitos de uso" presente no HTML servido das 6 páginas testadas (index, pesquisa,
  biografias, estatística, sobre-o-projeto, contato). A tag GTM-PF8CHRXG está nos 12 arquivos
  e a antiga (GTM-P6P3T6KV) em nenhum (conferido por busca no código em 01/12/2026).
- Banco: `p_ge_anexo.proveniencia` e `p_be_ata.arquivoZenith` existem; 98 biografias
  cadastradas.
- Git: 787 arquivos versionados; `segredos.php` não versionado; etiqueta `entrega-03`.
  A troca da tag foi registrada no commit seguinte (ver `git log`).

**Não verificado (limitações):**

- Nada foi testado em navegador: cliques nos filtros, menu SOBRE, página Biografias após
  login e botões de link permanente foram conferidos apenas pelo código e pelo HTML/HTTP.
- Envio de e-mail pela página de Contato: testado pelo responsável em 01/12/2026 depois da rotação das credenciais (funcionou); a senha SMTP em si ainda não foi trocada.
- Recebimento de dados no painel do Google Tag Manager.
- Relatório da auditoria de credenciais: está em `/root` (sem acesso do usuário `dev`); o
  conteúdo não foi lido por este agente.
- Funcionamento de "Acervo MAST"/Texto da ata para cada ata: os PDFs dependem de
  `arquivoZenith` ou do padrão histórico.

**Atualização de 01/12/2026 (segurança):** o responsável aplicou as correções de segurança
(senhas de usuário em hash, porta do banco fechada, bloqueio de `/.git` e `/docs`, remoção do arquivo
`config.developmentx.php`, rotação de credenciais), com login, troca de senha, Contato e pesquisa
pública testados. Detalhes restritos em `RECOMENDACOES-SEGURANCA-ENTREGA-03.md` (fora do Git).

---

## 5. Pendências do MAST

1. **Texto** da página "Direitos de uso e como citar" (página criada e publicada, aguardando o texto do MAST).
2. **Fornecer o script/tag oficial do Google Tag Manager do MAST**, para substituir a tag de teste GTM-PF8CHRXG nos 12 arquivos (procedimento em `correcao-tag-gtm/`), e validar o recebimento no painel do Google.
3. **Trocar as credenciais restantes**. Já trocadas em 01/12/2026: senha da conta `prosopon` do
   MySQL, administração do painel, `API_LOGIN_PASSWORD` e chaves JWT. Faltam: senha do SMTP e
   contas `root` e `zenit156_admin` do MySQL. Registrar as novas em um cofre de senhas.
4. ~~Apagar `base/src/config.developmentx.php`~~ **Feito em 01/12/2026.**
5. **Preencher `arquivoZenith`** das atas que não seguem o padrão `CNPq.T.1.2.002_<ano>.pdf`
   (hoje 0 de 689 atas têm o campo preenchido; todas usam o padrão histórico).
6. **Criar o repositório no GitHub (conta do MAST) e compartilhar o acesso de escrita** com a pessoa
   responsável pelo envio. O versionamento existe hoje apenas no servidor (etiquetas `entrega-03`,
   `entrega-03-r1`, `entrega-03-r2`). Envio: `git remote add origin <url> && git push -u origin master --tags`
   (a ramificação atual se chama `master`). Ver `docs/VERSIONAMENTO.md`.
7. **Zenodo (LADHIC)**: compartilhar o acesso ao depósito existente (ou autorizar o envio) para a
   primeira nova versão; gerar o dump atualizado (estrutura + dados + dicionário, sem as tabelas
   `p_ge_usuario`, `usuario` e `p_ge_audit`) e depositar a versão para obter o DOI, conforme
   `docs/VERSIONAMENTO.md`.
8. **Revisar a base de proveniência**: só 2 de 3 anexos existentes têm proveniência
   preenchida.

---

## 6. Arquivos e pacotes de entrega

Em `/home/dev/prosopon_entregas/entrega3/`:

| Item | Conteúdo |
|---|---|
| `LEIA-ME.md`, `aplicar.sh`, `restaurar.sh`, `entrega3.patch` | pacote principal (itens 1 a 10) |
| `sql/` | passos de banco idempotentes |
| `docs/` | auditoria de credenciais, versionamento, documentação do banco |
| `correcao-filtros*`, `correcao-cache-js`, `correcao-processos-pesquisador`, `correcao-pesquisa-comissoes-sobre`, `correcao-comissao-biografias` | correções incrementais após a primeira instalação |
| `correcao-tag-gtm/` | troca da tag para GTM-PF8CHRXG (12 arquivos) |
| `correcao-final/` | "Várias comissões", Analytics nas 9 páginas, senhas fora do código, `iniciar-git.sh` |

Backups das aplicações: `/var/backups/prosopon/` (um por etapa, com `restaurar.sh` para
voltar).

**Documentação para futuras implementações:** em andamento; `docs/VERSIONAMENTO.md` (rotina de entregas, GitHub e Zenodo) já está atualizado.

---

## 7. Correções após a reunião de 11/12/2026 (ainda Entrega 03)

Itens pedidos na reunião de 11/12/2026 e solicitações do mesmo dia. Fazem parte da Entrega 03.

| # | Pedido | O que foi feito | Onde |
|---|---|---|---|
| 7.1 | Filtros da pesquisa cumulativos, aplicados só ao clicar em "Pesquisar" | Filtros da barra lateral (sexo, letra, auxílio, bolsa, estado, país, comissão, deliberação) deixam de aplicar ao selecionar; botão "Pesquisar" aplica todos de uma vez (E entre eles), somados à pesquisa simples/avançada. Valores validados no servidor | `pesquisa.php`; `base/models/PPeVPessoaInfo.php` (`recordsetSearching`) |
| 7.2 | "Link permanente da busca" vira "Copiar link da busca", acima dos resultados, à direita | Botão inserido na barra da lista (dentro do iframe, por script) e removido da barra lateral. O link inclui filtros da barra e pesquisa simples. Pesquisa avançada (POST) não é incluída no link | `pesquisa.php` |
| 7.3 | Comissões listadas uma abaixo da outra | Separador "; " trocado por quebra de linha, com os nomes escapados, no quadro do cientista e na ficha do processo | `PPeVPessoaInfo.php`, `PPeVPessoaBeneficio.php` |
| 7.4 | Comissão "---" passa a "Informação não identificada" | Alteração de dados, feita no banco pelo responsável: `UPDATE p_be_comissao_padrao SET comissaoPadrao='Informação não identificada' WHERE idComissaoPadrao=0` | banco |
| 7.5 | E-mail da página de Contato configurável no painel | Cartão "Página de contato do site" em `/base/admin` (só administrador), com e-mail de destino e cópia. Valores na tabela `p_ge_config` (criada por SQL); o formulário lê de lá, com os endereços antigos como padrão | `views/Admin.php`, `src/userfn.php` (`configSiteLer/Gravar`, `emailContatoDestino/Copia`), `views/Contato.php` |
| 7.6 | Ficha: tirar "\| Acervo MAST" de "Visualizar ata" e mostrar "Proveniência" logo abaixo | Texto removido. Novo campo "Proveniência da Ata" no cadastro do benefício (coluna `p_be_beneficio.provenienciaAta`); a ficha mostra a linha "Proveniência" quando preenchida | `PBeBeneficio*.php` (models e views), `PPeVPessoaBeneficioView.php`, `lang/portuguese-prosopon.xml` |
| 7.7 | Filtro lento (consulta de 40 min observada) | Provável causa: o filtro anterior era colado ao novo a cada chamada, repetindo subconsultas. Agora só é somado se ainda não estiver presente | `PPeVPessoaInfo.php` |
| 7.8 | "Tipo de benefício" em caixa de seleção, como "Tipo de deliberação" | Título solto, caixa "Auxílio" e seletor "Bolsa" viraram um único seletor "Tipo de benefício" (Auxílio, Estágio/iniciação científica, Pesquisa, Pós-Graduação). Um tipo por vez. Espaçamento igualado ao das demais caixas (classe `lista-de-selecao-area-conhecimento`; a classe usada antes não tinha regra de CSS) | `pesquisa.php` |
| 7.9 | Os dois botões "Pesquisar" fazerem a mesma busca | Botão ao lado do campo de texto passa a executar a busca completa (texto + filtros da barra lateral), e o botão dos filtros inclui o texto digitado. Interceptação do envio do formulário da lista (iframe) feita por script em `pesquisa.php`. Testados pelo responsável em 11/12/2026: botão dos filtros (filtros, texto+filtros, só texto) e botão superior, após reajuste | `pesquisa.php` |

**Banco (aplicado pelo responsável em 11/12/2026):** `ALTER TABLE p_be_beneficio ADD COLUMN provenienciaAta VARCHAR(255)` (coluna confirmada com `SHOW COLUMNS`); tabela `p_ge_config` criada (`chave`, `valor`, `atualizadoEm`) com `contato.destino` e `contato.copia`. O `ALTER` ficou preso por bloqueio de metadados causado por uma consulta de filtro de 40 min (sessão encerrada com `KILL`).

**Problema em aberto: envio de e-mail do Contato.** Em 11/12/2026 o formulário falha com "SMTP connect() failed ... Connection timed out". Teste feito a partir do servidor (IP interno omitido nesta versão pública): portas 465, 587 e 25 para `email-ssl.com.br` (191.252.112.194) sem resposta; portas 80 e 443 funcionam; `iptables` local sem regras (política ACCEPT). Hipótese: bloqueio de saída SMTP na rede/firewall do MAST ou do provedor (em 01/12/2026 o envio funcionava). Ação: solicitar à equipe de rede a liberação da saída TCP 465 para `email-ssl.com.br`. O formulário agora tem tempo limite de 15 s e mostra o erro em vez de ficar carregando.

**Testes (11/12/2026, pelo responsável, em navegador):** todos os itens 7.1 a 7.9 foram testados e passaram, exceto o envio de e-mail do Contato (problema em aberto acima, encaminhado à chefia/TI do MAST em 11/12/2026). O tempo da consulta do item 7.7 não foi medido no banco.

**Verificação de segurança antes da publicação (GitHub/Zenodo), 11/12/2026:** `base/src/segredos.php` está no `.gitignore` e nunca apareceu no histórico do Git; `Contato.php` e `config.*.php` leem as senhas de `segredos.php`; `userfnold.php`, `base/files/`, `base/upload/`, `*.bak` e `*.log` estão ignorados; nenhum remoto configurado e 5 commits com um único autor (`prosopon@mast.br`). Varreduras de senhas literais executadas pelo responsável em 11/12/2026 (padrões `password/pwd/secret/token/api_key` nos arquivos versionados, excluindo bibliotecas de terceiros): só retornaram o modelo `segredos.exemplo.php` (valores de exemplo) e bibliotecas (`bootstrap`, `swagger`); além disso, a chave `USER_PROFILE_SECRET` em `base/src/config.php` (6 caracteres, aparentemente o padrão do PHPMaker; origem a confirmar). No histórico dos 5 commits, duas varreduras (`Password`, `SERVER_PASSWORD`, `ADMIN_PASSWORD`, `['pass']`, `SECRET_KEY`, `API_LOGIN_PASSWORD`, `JWT_SECRET`, `DB_PASS`, `SERVER_USERNAME`) não encontraram segredos. Limite: são buscas por padrões comuns; para cobertura maior, usar `gitleaks detect --source . --redact`. A senha do SMTP não está no código versionado, mas ainda não foi trocada. Antes de publicar: fazer o commit das alterações de 11/12, não incluir no dump do Zenodo as tabelas `p_ge_usuario`, `usuario` e `p_ge_audit` (e, por precaução, `p_ge_config`), e não versionar `Contato.php.bak`.

Pacote com `aplicar.sql` e `Contato.php` em `/home/dev/prosopon_entregas/entrega3/correcao-reuniao-20261211/`.
