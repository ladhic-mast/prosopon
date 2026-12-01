<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$BiografiasAdmin = &$Page;
?>
<?php
$Page->showMessage();
?>
<h4>Biografias</h4>
<p class="text-muted">Use esta tela para inserir a biografia de um cientista que ainda não tem arquivo ou para substituir a biografia existente. O arquivo é um PDF guardado na pasta <b>files</b> do site e passa a ser exibido em <b>Biografias</b> e no resultado da pesquisa, ao lado do nome do cientista.</p>
<?php
if (!$Page->canManage()) {
?>
<div class="alert alert-warning">Você não tem permissão para gerenciar biografias. Entre com um usuário que tenha permissão de edição em biografias.</div>
<?php
} else {
?>
<form class="form-inline mb-3" method="get" action="<?= HtmlEncode(GetUrl("biografiasadmin")) ?>">
    <input class="form-control form-control-sm mr-2" type="search" name="q" value="<?= HtmlEncode($Page->SearchQuery) ?>" placeholder="Nome do cientista">
    <button class="btn btn-sm btn-primary" type="submit"><i class="fas fa-search"></i> Pesquisar</button>
    <?php if ($Page->SearchQuery != "") { ?>
    <a class="btn btn-sm btn-outline-secondary ml-2" href="<?= HtmlEncode(GetUrl("biografiasadmin")) ?>">Limpar</a>
    <?php } ?>
</form>

<form class="border rounded p-3 mb-4" method="post" action="<?= HtmlEncode($Page->pageUrl(false)) ?>" enctype="multipart/form-data">
    <input type="hidden" name="acao" value="salvar">
    <div class="form-row align-items-end">
        <div class="col-md-5 mb-2">
            <label for="bioPessoa">Cientista</label>
            <select class="form-control" id="bioPessoa" name="idPessoa" required>
                <option value="">Escolha o cientista</option>
<?php foreach ($Page->Rows as $linha) { ?>
                <option value="<?= intval($linha["idPessoa"]) ?>"<?= intval($linha["idPessoa"]) == $Page->PessoaSelecionada ? " selected" : "" ?>><?= HtmlEncode(strval($linha["nmPessoa"])) ?><?= trim(strval($linha["arquivoBio"] ?? "")) != "" ? " (já tem biografia)" : "" ?></option>
<?php } ?>
            </select>
        </div>
        <div class="col-md-5 mb-2">
            <label for="bioArquivo">Arquivo PDF da biografia</label>
            <input class="form-control" type="file" id="bioArquivo" name="arquivoBio" accept="application/pdf" required>
        </div>
        <div class="col-md-2 mb-2">
            <button class="btn btn-primary btn-block" type="submit"><i class="fas fa-upload"></i> Gravar</button>
        </div>
    </div>
    <small class="form-text text-muted">O arquivo é renomeado a partir do nome enviado e substitui a biografia anterior do cientista.</small>
</form>

<div class="table-responsive">
    <table class="table table-sm table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Cientista</th>
                <th>Biografia</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
<?php if (count($Page->Rows) == 0) { ?>
            <tr><td colspan="4" class="text-muted">Nenhum cientista encontrado.</td></tr>
<?php } ?>
<?php foreach ($Page->Rows as $linha) {
    $arquivoBio = trim(strval($linha["arquivoBio"] ?? ""));
?>
            <tr>
                <td><?= intval($linha["idPessoa"]) ?></td>
                <td><?= HtmlEncode(strval($linha["nmPessoa"])) ?></td>
                <td>
<?php if ($arquivoBio != "") { ?>
                    <a href="<?= HtmlEncode(GetUrl("files/" . $arquivoBio)) ?>" target="_blank" rel="noopener"><?= HtmlEncode($arquivoBio) ?></a>
<?php } else { ?>
                    <span class="text-muted">sem biografia</span>
<?php } ?>
                </td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->pageUrl(false) . "?pessoa=" . intval($linha["idPessoa"]) . ($Page->SearchQuery != "" ? "&q=" . urlencode($Page->SearchQuery) : "")) ?>">Escolher</a>
<?php if ($arquivoBio != "") { ?>
                    <form class="d-inline" method="post" action="<?= HtmlEncode($Page->pageUrl(false)) ?>" onsubmit="return confirm('Remover o vínculo da biografia deste cientista? O arquivo permanece na pasta files.');">
                        <input type="hidden" name="acao" value="remover">
                        <input type="hidden" name="idPessoaRemover" value="<?= intval($linha["idPessoa"]) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Remover vínculo</button>
                    </form>
<?php } ?>
                </td>
            </tr>
<?php } ?>
        </tbody>
    </table>
</div>
<p class="text-muted small">Exibindo <?= intval($Page->TotalRows) ?> registro(s).</p>
<?php
}
?>
