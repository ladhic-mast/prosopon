<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Admin = &$Page;
?>
<?php
$Page->showMessage();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-folder-open"></i> Atalhos</div>
    <div class="card-body">
        <a class="btn btn-success btn-lg" href="<?= HtmlEncode(GetUrl("cadastros")) ?>"><i class="fas fa-folder-open"></i> Cadastros (atas, processos, regiões, comissões, usuários)</a>
<?php if (IsLoggedIn() && AllowAdd('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo')) { ?>
        <a class="btn btn-success btn-lg" href="<?= HtmlEncode(GetUrl("acervo")) ?>"><i class="fas fa-file-upload"></i> Anexos (incluir arquivo em um processo já cadastrado)</a>
<?php } ?>
    </div>
</div>
<?php
global $TokenNameKey, $TokenName, $TokenValueKey, $TokenValue;
$configMsg = "";
$configErro = "";
if (IsAdmin()) {
    if (IsPost() && Post("config_contato") !== null) {
        $novoDestino = trim(strval(Post("contato_destino")));
        $novaCopia = trim(strval(Post("contato_copia")));
        if (!filter_var($novoDestino, FILTER_VALIDATE_EMAIL)) {
            $configErro = "Informe um e-mail de destino válido.";
        } elseif ($novaCopia !== "" && !filter_var($novaCopia, FILTER_VALIDATE_EMAIL)) {
            $configErro = "O e-mail de cópia é inválido (deixe em branco para não enviar cópia).";
        } else {
            try {
                configSiteGravar("contato.destino", $novoDestino);
                configSiteGravar("contato.copia", $novaCopia === "" ? "-" : $novaCopia);
                $configMsg = "E-mails do formulário de contato atualizados.";
            } catch (\Throwable $e) {
                $configErro = "Não foi possível gravar a configuração (tabela p_ge_config).";
            }
        }
    }
    $valorDestino = emailContatoDestino();
    $valorCopia = emailContatoCopia();
?>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-envelope"></i> Página de contato do site</div>
    <div class="card-body">
        <p class="text-muted mb-2">E-mail que recebe as mensagens enviadas pelo formulário da página de contato do site.</p>
<?php if ($configMsg != "") { ?>
        <div class="alert alert-success py-2"><?= HtmlEncode($configMsg) ?></div>
<?php } ?>
<?php if ($configErro != "") { ?>
        <div class="alert alert-danger py-2"><?= HtmlEncode($configErro) ?></div>
<?php } ?>
        <form method="post" action="<?= HtmlEncode(GetUrl("admin")) ?>" class="form-inline">
<?php if ($TokenNameKey && $TokenName) { ?>
            <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
            <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
<?php } ?>
            <input type="hidden" name="config_contato" value="1">
            <div class="form-group mr-3 mb-2">
                <label for="contato_destino" class="mr-2">E-mail de destino</label>
                <input type="email" class="form-control" id="contato_destino" name="contato_destino" size="36" maxlength="120" required value="<?= HtmlEncode($valorDestino) ?>">
            </div>
            <div class="form-group mr-3 mb-2">
                <label for="contato_copia" class="mr-2">Com cópia para (opcional)</label>
                <input type="email" class="form-control" id="contato_copia" name="contato_copia" size="36" maxlength="120" value="<?= HtmlEncode($valorCopia) ?>">
            </div>
            <button type="submit" class="btn btn-primary mb-2">Salvar</button>
        </form>
    </div>
</div>
<?php } ?>
<div style="width:70%;">
<h2>Pagina introdutória para as funções de <br>administração do Banco de Dados do Prosopon.</h2>
<p>
O Banco de dados foi construído pela migração de 23 planilhas Excel, com os dados capturados de Atas de Deliberação de benefícios do Conselho Deliberativo do CNPq no período 1951 à 1973 (a tabela p_planilha, referida coloquialmente como "planilhão", contém as planilhas migradas).
Simplificadamente, o modelo consiste das entidades da figura a seguir</p>
<img src="images/esquema-simplificado-do-BD.jpg" width="400" border="0" alt="">
<p>A tabela p_be_beneficios é, praticamente, um "espelho" do planilhão, povoado com as chaves estrangeiras das tabelas das demais entidades.</p>
<h3>Notação das tabelas e views</h3>
O prefixo das tabelas é formado por:
<br>p_ diferencia as tabelas do prosopon;
<br>Identificador do assunto:
<ul>
<li>at: atributos;
<li>be: beneficio;
<li>es: estatística;
<li>ex: externas ao modelo;
<li>ge: geral;
<li>in: instituições;
<li>pe: pessoal.
</ul>
<p>O prefixo das view é p_xx_v, onde xx é o Identificador da tabela.</p>
<h3>Funcionalidade das páginas</h3>
<p>Além das funções usuais de manutenção: Adicionar, Editar, Eliminar (CRUD) são disponibilizados recursos para acertos do dados, que vão além de uma simples edição: Unificação do nome de pessoas, unificação e correção das Instituições e das localidades. Esta funções envolvem a alteração de várias tabelas, que são registradas em um log, usado para uma eventual reversão<p>
<h3>Tabelas organizadas em árvore</h3>
<b>Instituição</b>
<p>A tabela p_in_instituicao_tree, de instituições, foi organizada como árvore (auto relacionamento) ao invés de 3 tabelas, como usada na planilha.</p>
<img src="images/admin_fig2.jpg" WIDTH="164" HEIGHT="125" BORDER="0" ALT="">
<p>A view p_v_in_instituicao_concat concatena os termos. Exemplo: 1121 - Faculdade de Filosofia, Ciências e Letras de Rio Claro; Cadeira de Biologia Geral e Biologia Educacional. Este recurso permite exibir a tabela em uma única célula.
Por outro lado, só é necessário uma chave estrangeira em p_be_pbenefício: é o id da "folha"</p>
<IMG SRC="images/admin_fig3.jpg" WIDTH="500" BORDER="0" ALT="">
<h3>Localidades</h3>
<p>O mesmo recurso é utilizado na tabela p_be_localidade_tree, que substitui 4 tabelas da planilha.</p>
<IMG SRC="images/admin_fig4.jpg" WIDTH="350" BORDER="0" ALT="">
<br><br>
<p>Analogamente, a view p_v_be_local_concat concatena os termos: França; Paris.</p>
<h3>Tabelas e views somente para consulta</h3>
<li>P_pe_pessoa_ori: tabela do nome de pessoas antes das unificações de nomes com grafias diferentes;
<li>P_planilha - Panilhão: com a planilhas originais;
<li>p_v_in_instituicao_concat: instituições concatenadas;
<li>p_v_be_local_concat: localidades concatenadas;
<li>p_pe_superado: Nomes de pessoas unificadas;
<li>p be v beneficio semid: view da tabela p_be_beneficio  (41 colunas) com todas as chaves estrangeiras vinculadas às respectivas tabelas. Corresponde ao planilhão pós migração.
<h3>Manuais em pdf</h3>
<li><a target="_blank" title="com informações para esta página." href="files/Manual de usuário - Contrato ECJ Tecnologia - Projeto MASTMULTI.pdf">Manual do usuário de administração</a></li>
<li><a target="_blank" title="com informações técnicas do site e do banco de dados." href="files/Manual de sistema - Contrato ECJ Tecnologia - Projeto MASTMULTI.pdf">Manual de sistema</a> incluindo o Dicionário de dados</li>
<li><a target="_blank" title="com informações da instalação e configuração do site." href="files/Manual de instalação do site Prosopon - Contrato ECJ Tecnologia - Projeto MASTMULTI.pdf">Manual de instalação</a></li>
<?php if (IsAdmin()) { ?>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-file-archive"></i> Pacote de dados para o Zenodo</div>
    <div class="card-body">
        <p class="text-muted mb-2">Gera o pacote de dados sanitizado (estrutura, dump sem as tabelas de usuários, dicionário, README e metadados) para depósito no Zenodo. O dump completo, com senhas, não é oferecido pela web.</p>
        <a class="btn btn-primary" href="<?= HtmlEncode(GetUrl("exportazenodo")) ?>"><i class="fas fa-file-archive"></i> Abrir a página do pacote de dados</a>
    </div>
</div>
<?php } ?>
</body>
</html>


<?= GetDebugMessage() ?>
