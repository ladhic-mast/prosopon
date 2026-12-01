<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Cadastros = &$Page;
?>
<?php
$Page->showMessage();
?>
<h4>Cadastros</h4>
<p class="text-muted">Consulta, inclusão, alteração e exclusão dos cadastros básicos do Prosopon. As alterações são gravadas pelas páginas originais do sistema, que aplicam as validações e registram a auditoria.</p>
<?php
$allowed = $Page->allowedEntities();
if (count($allowed) == 0) {
?>
<div class="alert alert-warning">Você não tem permissão para consultar nenhum cadastro.</div>
<?php
} else {
    $entity = $Page->Entities[$Page->Tab];
?>
<?php
    foreach ($Page->groupedEntities() as $group => $keys) {
?>
<div class="text-muted small mt-1 mb-1"><?= HtmlEncode($Page->Groups[$group] ?? $group) ?></div>
<ul class="nav nav-tabs mb-3">
<?php
        foreach ($keys as $key) {
?>
    <li class="nav-item">
        <a class="nav-link<?= $key == $Page->Tab ? " active" : "" ?>" href="<?= HtmlEncode($Page->tabUrl($key)) ?>"><?= HtmlEncode($Page->Entities[$key]["caption"]) ?></a>
    </li>
<?php
        }
?>
</ul>
<?php
    }
?>
<?php
    if ($Page->Detail !== null) {
?>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-eye"></i> <?= HtmlEncode($entity["caption"]) ?> - registro <?= HtmlEncode($Page->Detail[$entity["key"]]) ?></div>
    <div class="card-body">
        <dl class="row mb-0">
<?php
        foreach ($entity["columns"] as $column => $config) {
?>
            <dt class="col-sm-3"><?= HtmlEncode($config["label"]) ?></dt>
            <dd class="col-sm-9"><?= HtmlEncode($Page->formatValue($Page->Tab, $column, $Page->Detail[$column])) ?></dd>
<?php
        }
?>
        </dl>
<?php
        if ($Page->Tab == "ata") {
?>
        <hr>
        <p class="mb-1"><b>Processos vinculados</b> (até 50):</p>
<?php
            if (count($Page->DetailProcessos) == 0) {
?>
        <p class="text-muted mb-0">Nenhum processo vinculado.</p>
<?php
            } else {
?>
        <p class="mb-0"><?= HtmlEncode(implode(", ", array_column($Page->DetailProcessos, "numeroProcesso"))) ?></p>
<?php
            }
        }
?>
    </div>
    <div class="card-footer">
<?php
        if ($Page->canEdit($Page->Tab)) {
?>
        <a class="btn btn-sm btn-outline-primary" href="<?= HtmlEncode($Page->editUrl($Page->Tab, $Page->Detail)) ?>"><i class="fas fa-pen"></i> Editar</a>
<?php
        }
        if ($Page->canDelete($Page->Tab)) {
?>
        <a class="btn btn-sm btn-outline-danger" href="<?= HtmlEncode($Page->deleteUrl($Page->Tab, $Page->Detail)) ?>"><i class="fas fa-trash"></i> Excluir</a>
<?php
        }
?>
<?php
        if (($Page->Tab == "ata" || $Page->Tab == "processo") && AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}acervo.php')) {
?>
        <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode(GetUrl("acervo") . "?" . ($Page->Tab == "ata" ? "ata" : "processo") . "=" . intval($Page->Detail[$entity["key"]])) ?>"><i class="fas fa-file-pdf"></i> Anexos PDF</a>
<?php
        }
?>
        <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->cadastrosUrl(["t" => $Page->Tab, "q" => $Page->SearchQuery, "o" => $Page->Order, "d" => $Page->OrderDir, "p" => $Page->PageNo])) ?>"><i class="fas fa-times"></i> Fechar</a>
    </div>
</div>
<?php
    }
?>
<div class="d-flex flex-wrap align-items-center mb-2">
<?php
    if ($Page->canAdd($Page->Tab)) {
?>
    <a class="btn btn-success mr-2 mb-1" href="<?= HtmlEncode($Page->addUrl($Page->Tab)) ?>"><i class="fas fa-plus"></i> Novo <?= HtmlEncode($entity["singular"]) ?></a>
<?php
    }
?>
    <form class="form-inline mr-2 mb-1" method="get" action="<?= HtmlEncode(GetUrl("cadastros")) ?>">
        <input type="hidden" name="t" value="<?= HtmlEncode($Page->Tab) ?>">
        <input class="form-control form-control-sm mr-1" type="text" name="q" value="<?= HtmlEncode($Page->SearchQuery) ?>" placeholder="Pesquisar">
        <button class="btn btn-sm btn-outline-secondary mr-1" type="submit"><i class="fas fa-search"></i> Pesquisar</button>
        <a class="btn btn-sm btn-link" href="<?= HtmlEncode($Page->tabUrl($Page->Tab)) ?>">Limpar</a>
    </form>
    <span class="text-muted mb-1"><?= HtmlEncode($Page->TotalRows) ?> registro(s)</span>
</div>
<table class="table table-sm table-hover table-striped">
    <thead>
        <tr>
<?php
    foreach ($entity["columns"] as $column => $config) {
        $sorted = $Page->Order == $column;
?>
            <th><a href="<?= HtmlEncode($Page->sortUrl($column)) ?>"><?= HtmlEncode($config["label"]) ?><?php if ($sorted) { ?> <i class="fas fa-sort-<?= $Page->OrderDir == "asc" ? "up" : "down" ?>"></i><?php } ?></a></th>
<?php
    }
?>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
<?php
    if (count($Page->Rows) == 0) {
?>
        <tr><td colspan="<?= count($entity["columns"]) + 1 ?>" class="text-muted">Nenhum registro encontrado.</td></tr>
<?php
    }
    foreach ($Page->Rows as $row) {
        $id = intval($row[$entity["key"]]);
?>
        <tr>
<?php
        foreach ($entity["columns"] as $column => $config) {
?>
            <td><?= HtmlEncode($Page->formatValue($Page->Tab, $column, $row[$column])) ?></td>
<?php
        }
?>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->detailUrl($id)) ?>" title="Ver"><i class="fas fa-eye"></i><span class="d-none d-md-inline"> Ver</span></a>
<?php
        if ($Page->canEdit($Page->Tab)) {
?>
                <a class="btn btn-sm btn-outline-primary" href="<?= HtmlEncode($Page->editUrl($Page->Tab, $row)) ?>" title="Editar"><i class="fas fa-pen"></i><span class="d-none d-md-inline"> Editar</span></a>
<?php
        }
        if ($Page->canDelete($Page->Tab)) {
?>
                <a class="btn btn-sm btn-outline-danger" href="<?= HtmlEncode($Page->deleteUrl($Page->Tab, $row)) ?>" title="Excluir"><i class="fas fa-trash"></i><span class="d-none d-md-inline"> Excluir</span></a>
<?php
        }
?>
            </td>
        </tr>
<?php
    }
?>
    </tbody>
</table>
<?php
    $maxPage = max(1, intval(ceil($Page->TotalRows / $Page->PageSize)));
    if ($maxPage > 1) {
?>
<nav>
    <ul class="pagination pagination-sm">
        <li class="page-item<?= $Page->PageNo <= 1 ? " disabled" : "" ?>"><a class="page-link" href="<?= HtmlEncode($Page->pageLink(max(1, $Page->PageNo - 1))) ?>">Anterior</a></li>
<?php
        for ($i = 1; $i <= $maxPage; $i++) {
?>
        <li class="page-item<?= $i == $Page->PageNo ? " active" : "" ?>"><a class="page-link" href="<?= HtmlEncode($Page->pageLink($i)) ?>"><?= HtmlEncode($i) ?></a></li>
<?php
        }
?>
        <li class="page-item<?= $Page->PageNo >= $maxPage ? " disabled" : "" ?>"><a class="page-link" href="<?= HtmlEncode($Page->pageLink(min($maxPage, $Page->PageNo + 1))) ?>">Próxima</a></li>
    </ul>
</nav>
<?php
    }
}
?>

<?= GetDebugMessage() ?>
