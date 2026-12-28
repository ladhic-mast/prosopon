<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$ExportaZenodo = &$Page;
?>
<?php
$Page->showMessage();
?>
<h4>Pacote de dados para o Zenodo</h4>
<p class="text-muted">Gera o pacote de dados do Prosopon para depósito no Zenodo: estrutura do banco, dump de dados
sanitizado, dicionário de campos, contagem de linhas, <code>README.md</code> e <code>metadados-zenodo.json</code>,
com a data do dia. O download é um arquivo <code>.zip</code>.</p>
<div class="alert alert-info">
    <b>O que fica de fora do arquivo de dados:</b> as tabelas <code>p_ge_usuario</code>, <code>usuario</code>,
    <code>p_ge_audit</code> e <code>p_ge_config</code>; as colunas de endereço profissional de
    <code>p_pe_lattes_usp</code>; o parâmetro <code>tokenCaptchar</code> dos links Lattes; e as colunas de login de quem
    editou, gravadas vazias. A estrutura dessas tabelas continua no arquivo de estrutura. O dump completo, com senhas,
    <b>não</b> é oferecido por aqui: ele fica no repositório privado da instituição.
</div>
<?php
global $TokenNameKey, $TokenName, $TokenValueKey, $TokenValue;
if (IsAdmin()) {
?>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-download"></i> Gerar e baixar</div>
    <div class="card-body">
        <form method="post" action="<?= HtmlEncode(GetUrl("exportazenodo")) ?>">
<?php if ($TokenNameKey && $TokenName) { ?>
            <input type="hidden" name="<?= HtmlEncode($TokenNameKey) ?>" value="<?= HtmlEncode($TokenName) ?>">
            <input type="hidden" name="<?= HtmlEncode($TokenValueKey) ?>" value="<?= HtmlEncode($TokenValue) ?>">
<?php } ?>
            <input type="hidden" name="acao" value="gerar">
            <button type="submit" class="btn btn-primary"><i class="fas fa-file-archive"></i> Gerar pacote e baixar .zip</button>
            <span class="text-muted ml-2">A geração leva alguns segundos e não altera o banco.</span>
        </form>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-book"></i> Como depositar no Zenodo</div>
    <div class="card-body">
        <ol class="mb-2">
            <li>Entre em <a href="https://zenodo.org" target="_blank" rel="noopener">zenodo.org</a> com a conta do LADHIC/MAST.</li>
            <li>O registro da base é o <b>Dataset</b> https://doi.org/10.5281/zenodo.25725746 (DOI de todas as versões).
                Para uma base nova, abra esse registro e clique em <b>New version</b> (o DOI de todas as versões permanece e a
                versão nova ganha DOI próprio); para um depósito separado, use <b>New upload</b> e o tipo <b>Dataset</b>.</li>
            <li>Envie os arquivos do <code>.zip</code>: o dump <code>prosoponf-dados-AAAAMMDD.sql.gz</code>,
                <code>estrutura-prosoponf.sql</code>, <code>dicionario-de-campos.csv</code>, <code>dicionario-de-campos.md</code>
                e <code>README.md</code>.</li>
            <li>Confira a licença <b>CC0 1.0 Universal</b> (<code>cc0-1.0</code>), a comunidade <b>prosopon-mast</b> e, em
                <b>Related works</b>, os DOIs do código-fonte: <code>10.5281/zenodo.25362711</code> (todas as versões) e
                <code>10.5281/zenodo.25390197</code> (v1.0.1).</li>
            <li>Copie título, autores, descrição e palavras-chave de <code>metadados-zenodo.json</code>.</li>
            <li>Confira tudo e clique em <b>Publish</b>. A publicação é irreversível: um registro publicado não pode ser
                apagado, só substituído por uma nova versão.</li>
            <li>Depois de publicar, registre o DOI do depósito no <code>README.md</code> do pacote, no <code>README.md</code>
                do repositório e na página "Como citar" do site.</li>
        </ol>
        <p class="text-muted mb-0">Antes de publicar, o MAST precisa decidir sobre os dados pessoais dos currículos Lattes no
        dump (nome, links, formação, atuação, cidade/estado/país de nascimento e nacionalidade). O passo a passo completo está
        em <code>docs/PUBLICACAO-GITHUB-ZENODO.md</code>, seção 6.</p>
    </div>
</div>
<?php } else { ?>
<div class="alert alert-warning">Apenas o administrador pode gerar o pacote de dados.</div>
<?php } ?>

<?= GetDebugMessage() ?>
