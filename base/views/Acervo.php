<?php

namespace PHPMaker2022\prosoponFNew;

// Page object
$Acervo = &$Page;
?>
<?php
$Page->showMessage();
?>
<?php
if (!IsLoggedIn()) {
?>
<div class="alert alert-info">
    <i class="fas fa-globe"></i> Consulta pública dos documentos de processos. Para enviar, excluir ou abrir documentos de atas é necessário entrar no sistema.
</div>
<?php
}
?>
<h4>Anexos — documentos dos processos e dos benefícios</h4>
<p class="text-muted">Use esta tela para incluir apenas o arquivo em um processo ou em um benefício já cadastrado (relatório, prestação de contas, planilha de acompanhamento ou outro documento), sem abrir o cadastro. Os arquivos ficam guardados fora da pasta pública do site e são renomeados para <b>[ata]_[data]_[processo]_[tipo].[extensão]</b>; sem ata, para <b>processo_[data de inclusão]_[processo]_[tipo].[extensão]</b>. Exemplo: ata 1015, de 24/03/1970, processo 15126/69, relatório em PDF resulta em <b>1015_1970-03-24_15126-69_relatorio.pdf</b>. No anexo de benefício entra o número do benefício antes do tipo: <b>1015_1970-03-24_15126-69_b12345_relatorio.pdf</b>. Os arquivos de processo e de benefício são públicos para consulta.</p>
<?php
if (!$Page->pastaOk("ata") || !$Page->pastaOk("processo")) {
?>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i> A pasta do acervo não existe ou não tem permissão de escrita:
    <b><?= HtmlEncode($Page->pastaTipo("ata")) ?></b> e <b><?= HtmlEncode($Page->pastaTipo("processo")) ?></b>.
    O envio e a exclusão de anexos ficam indisponíveis até que o administrador do servidor corrija a permissão.
</div>
<?php
}
if (!$Page->canListAny()) {
?>
<div class="alert alert-warning">Você não tem permissão para consultar anexos de atas, de processos nem de benefícios.</div>
<?php
} else {
?>
<?php
    if ($Page->FiltroAtaRotulo !== "" || $Page->FiltroProcessoRotulo !== "" || $Page->FiltroBeneficioRotulo !== "") {
?>
<div class="alert alert-info d-flex flex-wrap align-items-center">
    <span class="mr-3"><i class="fas fa-filter"></i> Filtro ativo: <b><?= HtmlEncode($Page->FiltroAtaRotulo !== "" ? $Page->FiltroAtaRotulo : ($Page->FiltroProcessoRotulo !== "" ? $Page->FiltroProcessoRotulo : $Page->FiltroBeneficioRotulo)) ?></b></span>
    <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->semFiltroUrl()) ?>"><i class="fas fa-times"></i> remover filtro</a>
</div>
<?php
    }
?>
<div class="d-flex flex-wrap align-items-center mb-2">
    <form class="form-inline mr-2 mb-1" method="get" action="<?= HtmlEncode(GetUrl("acervo")) ?>">
        <select class="form-control form-control-sm mr-1" name="tipo">
            <option value="">Todos os tipos</option>
<?php
    if ($Page->canList("ata")) {
?>
            <option value="ata"<?= $Page->FiltroTipo == "ata" ? " selected" : "" ?>>Ata</option>
<?php
    }
    if ($Page->canList("processo")) {
?>
            <option value="processo"<?= $Page->FiltroTipo == "processo" ? " selected" : "" ?>>Processo</option>
<?php
    }
    if ($Page->canList("beneficio")) {
?>
            <option value="beneficio"<?= $Page->FiltroTipo == "beneficio" ? " selected" : "" ?>>Benefício</option>
<?php
    }
?>
        </select>
        <input type="hidden" name="ata" value="<?= HtmlEncode($Page->FiltroAta) ?>">
        <input type="hidden" name="processo" value="<?= HtmlEncode($Page->FiltroProcesso) ?>">
        <input type="hidden" name="beneficio" value="<?= HtmlEncode($Page->FiltroBeneficio) ?>">
        <input class="form-control form-control-sm mr-1" type="text" name="q" value="<?= HtmlEncode($Page->SearchQuery) ?>" placeholder="Processo, ata, arquivo ou nome do beneficiário" title="Pesquise pelo número do processo, número da ata, nome do arquivo ou nome do beneficiário" style="min-width: 22rem">
        <button class="btn btn-sm btn-outline-secondary mr-1" type="submit"><i class="fas fa-search"></i> Pesquisar</button>
        <a class="btn btn-sm btn-link" href="<?= HtmlEncode($Page->acervoUrl()) ?>">Limpar</a>
    </form>
    <span class="text-muted mb-1"><?= HtmlEncode($Page->TotalRows) ?> anexo(s)</span>
</div>
<?php
    if ($Page->canAddAny()) {
?>
<div class="card mb-3">
    <div class="card-header"><i class="fas fa-file-upload"></i> Enviar arquivo</div>
    <div class="card-body">
        <form method="post" action="<?= HtmlEncode($Page->acervoUrl($Page->filtrosUrl())) ?>" enctype="multipart/form-data">
<?php if (Config("CHECK_TOKEN")) { ?>
            <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
            <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
<?php } ?>
            <input type="hidden" name="acao" value="enviar">
<?php
        $tiposEnvio = [];
        foreach (["processo", "beneficio"] as $tipoEnvio) {
            if ($Page->canAdd($tipoEnvio)) {
                $tiposEnvio[] = $tipoEnvio;
            }
        }
        $tipoPadrao = $Page->FiltroBeneficio > 0 && in_array("beneficio", $tiposEnvio) ? "beneficio" : (in_array("processo", $tiposEnvio) ? "processo" : strval($tiposEnvio[0] ?? ""));
?>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="acervoTipo">Tipo do anexo</label>
                    <select class="form-control" id="acervoTipo" name="tipo">
<?php
        foreach ($tiposEnvio as $tipoEnvio) {
?>
                        <option value="<?= HtmlEncode($tipoEnvio) ?>"<?= $tipoEnvio == $tipoPadrao ? " selected" : "" ?>><?= HtmlEncode($Page->Tipos[$tipoEnvio]["caption"]) ?></option>
<?php
        }
?>
                    </select>
                </div>
                <div class="form-group col-md-5" id="acervoBlocoProcesso">
                    <label for="acervoBuscaProcesso">Processo</label>
                    <input class="form-control" type="text" id="acervoBuscaProcesso" autocomplete="off" placeholder="Digite o número do processo" value="<?= HtmlEncode($Page->ProcessoSelecionado !== null ? $Page->ProcessoSelecionado["numeroProcesso"] : "") ?>">
                    <input type="hidden" id="acervoIdProcesso" name="IDnumeroProcesso" value="<?= HtmlEncode($Page->ProcessoSelecionado !== null ? $Page->ProcessoSelecionado["IDnumeroProcesso"] : "") ?>">
                    <div class="list-group small mt-1" id="acervoResultadoProcesso"></div>
                </div>
                <div class="form-group col-md-5" id="acervoBlocoBeneficio">
                    <label for="acervoBuscaBeneficio">Nome do beneficiário</label>
                    <input class="form-control" type="text" id="acervoBuscaBeneficio" autocomplete="off" placeholder="Digite o nome do beneficiário" value="<?= HtmlEncode($Page->BeneficioSelecionado !== null ? $Page->BeneficioSelecionado["rotulo"] : "") ?>">
                    <input type="hidden" id="acervoIdGeral" name="idGeral" value="<?= HtmlEncode($Page->BeneficioSelecionado !== null ? $Page->BeneficioSelecionado["idGeral"] : "") ?>">
                    <div class="list-group small mt-1" id="acervoResultadoBeneficio"></div>
                </div>
                <div class="form-group col-md-4">
                    <label for="acervoIdentificador">Identificador</label>
                    <input class="form-control" type="text" id="acervoIdentificador" name="identificador" maxlength="60" value="">
                    <small class="form-text text-muted" id="acervoAjudaIdentificador">Obrigatório para ata: texto livre que entra no nome do arquivo.</small>
                </div>
            </div>
            <div id="acervoLinhas" data-anexo-max="<?= HtmlEncode(anexoPdfLimites()["arquivo"]) ?>" data-anexo-total="<?= HtmlEncode(anexoPdfLimites()["total"]) ?>">
                <div class="form-row acervo-linha">
                    <div class="form-group col-md-3">
                        <label>Tipo do documento</label>
                        <select class="form-control" name="categoria[]" required>
                            <option value="">Selecione o tipo</option>
<?php
        foreach (anexoPdfCategorias() as $valorCategoria => $rotuloCategoria) {
?>
                            <option value="<?= HtmlEncode($valorCategoria) ?>"><?= HtmlEncode($rotuloCategoria) ?></option>
<?php
        }
?>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Proveniência</label>
                        <input class="form-control" type="text" name="proveniencia[]" maxlength="255" value="" placeholder="Origem do documento (não é o nome do arquivo)">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Arquivo</label>
                        <input class="form-control-file" type="file" name="arquivo[]" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.tif,.tiff,application/pdf,image/jpeg,image/png,image/gif,image/webp,image/tiff" required>
                    </div>
                    <div class="form-group col-md-1 d-flex align-items-end">
                        <button class="btn btn-sm btn-outline-danger acervo-remover d-none" type="button">Remover</button>
                    </div>
                </div>
            </div>
            <button class="btn btn-sm btn-outline-secondary mb-2" type="button" id="acervoAdicionar"><i class="fas fa-plus"></i> Adicionar outro anexo</button>
            <p class="text-muted small mb-2">PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF), até <?= HtmlEncode(anexoPdfFormatarMb(anexoPdfLimites()["arquivo"])) ?> por arquivo e <?= HtmlEncode(anexoPdfFormatarMb(anexoPdfLimites()["total"])) ?> no total por envio, no máximo 10 arquivos de uma vez. Não é preciso informar a ata: se o processo estiver em uma única ata, ela entra no nome do arquivo; senão o nome começa por "processo".</p>
            <button class="btn btn-success" type="submit"><i class="fas fa-upload"></i> Enviar</button>
        </form>
        <script>
(function () {
    var linhas = document.getElementById("acervoLinhas");
    var adicionar = document.getElementById("acervoAdicionar");
    if (!linhas || !adicionar) {
        return;
    }
    var maxArquivo = parseInt(linhas.getAttribute("data-anexo-max"), 10) || 0;
    var maxTotal = parseInt(linhas.getAttribute("data-anexo-total"), 10) || 0;
    var margem = 524288;
    var aceitas = ["pdf", "jpg", "jpeg", "png", "gif", "webp", "tif", "tiff"];
    function mb(bytes) {
        return (bytes / 1048576).toFixed(1).replace(".", ",") + " MB";
    }
    function atualizar() {
        var total = linhas.querySelectorAll(".acervo-linha").length;
        var remover = linhas.querySelectorAll(".acervo-remover");
        for (var i = 0; i < remover.length; i++) {
            remover[i].classList.toggle("d-none", total <= 1);
        }
        adicionar.disabled = total >= 10;
    }
    adicionar.addEventListener("click", function () {
        if (linhas.querySelectorAll(".acervo-linha").length >= 10) {
            return;
        }
        var nova = linhas.querySelector(".acervo-linha").cloneNode(true);
        var campos = nova.querySelectorAll("select, input");
        for (var i = 0; i < campos.length; i++) {
            campos[i].value = "";
        }
        linhas.appendChild(nova);
        atualizar();
    });
    linhas.addEventListener("click", function (evento) {
        var alvo = evento.target;
        if (!alvo.classList.contains("acervo-remover")) {
            return;
        }
        var linha = alvo.closest(".acervo-linha");
        if (linha && linhas.querySelectorAll(".acervo-linha").length > 1) {
            linha.parentNode.removeChild(linha);
            atualizar();
        }
    });
    function somaEscolhidos() {
        var campos = linhas.querySelectorAll("input[type=file]");
        var total = 0;
        for (var i = 0; i < campos.length; i++) {
            if (campos[i].files && campos[i].files.length > 0) {
                total += campos[i].files[0].size;
            }
        }
        return total;
    }
    linhas.addEventListener("change", function (evento) {
        var campo = evento.target;
        if (!campo || campo.type !== "file") {
            return;
        }
        var arquivo = campo.files && campo.files.length > 0 ? campo.files[0] : null;
        if (!arquivo) {
            return;
        }
        var partes = String(arquivo.name).toLowerCase().split(".");
        var extensao = partes.length > 1 ? partes.pop() : "";
        if (aceitas.indexOf(extensao) < 0) {
            alert("Formato não aceito: " + arquivo.name + ". Envie PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF).");
            campo.value = "";
            return;
        }
        if (maxArquivo > 0 && arquivo.size > maxArquivo) {
            alert("O arquivo " + arquivo.name + " tem " + mb(arquivo.size) + " e excede o limite de " + mb(maxArquivo) + " por arquivo.");
            campo.value = "";
            return;
        }
        if (maxTotal > 0 && somaEscolhidos() > maxTotal - margem) {
            alert("Com o arquivo " + arquivo.name + " o envio passa do limite de " + mb(maxTotal) + ". Envie os demais em outra vez.");
            campo.value = "";
        }
    });
})();
        </script>
    </div>
</div>
<?php
    }
?>
<table class="table table-sm table-hover table-striped">
    <thead>
        <tr>
            <th>Tipo</th>
            <th>Ata</th>
            <th>Data da ata</th>
            <th>Processo</th>
            <th>Documento</th>
            <th>Arquivo</th>
            <th>Proveniência</th>
            <th>Tamanho</th>
            <th>Enviado por</th>
            <th>Em</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
<?php
    if (count($Page->Rows) == 0) {
?>
        <tr><td colspan="11" class="text-muted">Nenhum anexo encontrado.</td></tr>
<?php
    }
    foreach ($Page->Rows as $row) {
        $id = intval($row["idAnexo"]);
        $tipo = strval($row["tipo"]);
?>
        <tr>
            <td><?= HtmlEncode($Page->Tipos[$tipo]["caption"] ?? $tipo) ?></td>
            <td><?= intval($row["IDnumeroAta"] ?? 0) > 0 && strval($row["numeroAta"] ?? "") !== "" ? HtmlEncode($row["numeroAta"]) : "—" ?></td>
            <td><?= intval($row["IDnumeroAta"] ?? 0) > 0 && strval($row["dtAta"] ?? "") !== "" ? HtmlEncode($Page->formatarData($row["dtAta"])) : "—" ?></td>
            <td><?= $tipo == "beneficio" ? HtmlEncode("Benefício: " . strval($row["nmPessoa"] ?? "") . " (processo " . (strval($row["numeroProcesso"] ?? "") !== "" ? strval($row["numeroProcesso"]) : "—") . ")") : HtmlEncode($row["numeroProcesso"]) ?></td>
            <td><?= HtmlEncode(anexoPdfCategoriaRotulo($row["categoria"] ?? "") !== "" ? anexoPdfCategoriaRotulo($row["categoria"]) : "—") ?></td>
            <td><i class="fas <?= HtmlEncode(Acervo::iconeArquivo(strval($row["nomeArquivo"]))) ?>"></i> <?= HtmlEncode($row["nomeArquivo"]) ?></td>
            <td><?= HtmlEncode($row["proveniencia"]) ?></td>
            <td class="text-nowrap"><?= HtmlEncode($Page->formatarTamanho($row["tamanho"])) ?></td>
            <td><?= HtmlEncode($row["usuario"]) ?></td>
            <td class="text-nowrap"><?= HtmlEncode($Page->formatarDataHora($row["dtInclusao"])) ?></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->downloadUrl($id, false)) ?>" target="_blank" rel="noopener" title="Abrir"><i class="fas fa-external-link-alt"></i><span class="d-none d-md-inline"> Abrir</span></a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= HtmlEncode($Page->downloadUrl($id, true)) ?>" title="Baixar"><i class="fas fa-download"></i><span class="d-none d-md-inline"> Baixar</span></a>
<?php
        if ($Page->canDelete($tipo)) {
?>
                <form class="d-inline" method="post" action="<?= HtmlEncode($Page->acervoUrl($Page->filtrosUrl())) ?>" onsubmit="return confirm('Excluir o anexo <?= HtmlEncode($row["nomeArquivo"]) ?>? O arquivo será movido para a lixeira do acervo.');">
<?php if (Config("CHECK_TOKEN")) { ?>
                    <input type="hidden" name="<?= $TokenNameKey ?>" value="<?= $TokenName ?>">
                    <input type="hidden" name="<?= $TokenValueKey ?>" value="<?= $TokenValue ?>">
<?php } ?>
                    <input type="hidden" name="acao" value="excluir">
                    <input type="hidden" name="idAnexo" value="<?= HtmlEncode($id) ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Excluir"><i class="fas fa-trash"></i><span class="d-none d-md-inline"> Excluir</span></button>
                </form>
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
    if ($Page->canAddAny()) {
?>
<script>
(function () {
    var urlBase = <?= json_encode(GetUrl("acervo")) ?>;
    var tipo = document.getElementById("acervoTipo");
    var blocoProcesso = document.getElementById("acervoBlocoProcesso");
    var blocoBeneficio = document.getElementById("acervoBlocoBeneficio");
    var busca = document.getElementById("acervoBuscaProcesso");
    var idProcesso = document.getElementById("acervoIdProcesso");
    var resultado = document.getElementById("acervoResultadoProcesso");
    var buscaBeneficio = document.getElementById("acervoBuscaBeneficio");
    var idGeral = document.getElementById("acervoIdGeral");
    var resultadoBeneficio = document.getElementById("acervoResultadoBeneficio");
    var identificador = document.getElementById("acervoIdentificador");
    var ajuda = document.getElementById("acervoAjudaIdentificador");
    var formulario = tipo ? tipo.form : null;

    function atualizarTipo() {
        var processo = tipo && tipo.value === "processo";
        var beneficio = tipo && tipo.value === "beneficio";
        if (blocoProcesso) {
            blocoProcesso.style.display = processo ? "" : "none";
        }
        if (blocoBeneficio) {
            blocoBeneficio.style.display = beneficio ? "" : "none";
        }
        if (ajuda) {
            ajuda.textContent = processo || beneficio ? "Opcional: o número do processo já entra no nome do arquivo." : "Obrigatório para ata: texto livre que entra no nome do arquivo.";
        }
        if (identificador) {
            identificador.required = !processo && !beneficio;
        }
    }

    function buscarProcessos() {
        if (!busca || !resultado) {
            return;
        }
        var texto = busca.value.trim();
        resultado.innerHTML = "";
        if (texto.length < 2) {
            return;
        }
        fetch(urlBase + "?buscaprocesso=" + encodeURIComponent(texto), {credentials: "same-origin"})
            .then(function (resposta) { return resposta.json(); })
            .then(function (lista) {
                lista.forEach(function (item) {
                    var link = document.createElement("button");
                    link.type = "button";
                    link.className = "list-group-item list-group-item-action py-1";
                    link.textContent = item.numero;
                    link.addEventListener("click", function () {
                        busca.value = item.numero;
                        idProcesso.value = item.id;
                        resultado.innerHTML = "";
                    });
                    resultado.appendChild(link);
                });
            });
    }

    function buscarBeneficios() {
        if (!buscaBeneficio || !resultadoBeneficio) {
            return;
        }
        var texto = buscaBeneficio.value.trim();
        resultadoBeneficio.innerHTML = "";
        if (texto.length < 3) {
            return;
        }
        fetch(urlBase + "?buscabeneficio=" + encodeURIComponent(texto), {credentials: "same-origin"})
            .then(function (resposta) { return resposta.json(); })
            .then(function (lista) {
                lista.forEach(function (item) {
                    var link = document.createElement("button");
                    link.type = "button";
                    link.className = "list-group-item list-group-item-action py-1";
                    link.textContent = item.rotulo;
                    link.addEventListener("click", function () {
                        buscaBeneficio.value = item.rotulo;
                        idGeral.value = item.idGeral;
                        resultadoBeneficio.innerHTML = "";
                    });
                    resultadoBeneficio.appendChild(link);
                });
            });
    }

    if (tipo) {
        tipo.addEventListener("change", atualizarTipo);
    }
    if (busca) {
        var espera = null;
        busca.addEventListener("input", function () {
            if (idProcesso) {
                idProcesso.value = "";
            }
            clearTimeout(espera);
            espera = setTimeout(buscarProcessos, 300);
        });
    }
    if (buscaBeneficio) {
        var esperaBeneficio = null;
        buscaBeneficio.addEventListener("input", function () {
            if (idGeral) {
                idGeral.value = "";
            }
            clearTimeout(esperaBeneficio);
            esperaBeneficio = setTimeout(buscarBeneficios, 300);
        });
    }
    atualizarTipo();
    if (formulario) {
        formulario.addEventListener("submit", function () {
            if (tipo && tipo.value === "processo" && idProcesso && !idProcesso.value) {
                alert("Escolha o processo na lista de resultados da busca.");
                return false;
            }
            if (tipo && tipo.value === "beneficio" && idGeral && !idGeral.value) {
                alert("Escolha o beneficiário na lista de resultados da busca.");
                return false;
            }
            return true;
        });
    }
})();
</script>
<?php
    }
}
?>

<?= GetDebugMessage() ?>
