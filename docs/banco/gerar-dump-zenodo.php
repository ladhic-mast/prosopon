<?php
// Gera o pacote de dados do banco prosoponf para publicacao no Zenodo:
//   estrutura-prosoponf.sql, prosoponf-dados-AAAAMMDD.sql.gz, dicionario-de-campos.csv,
//   dicionario-de-campos.md, contagem-tabelas.txt, README.md e metadados-zenodo.json
// Uso (somente linha de comando): php docs/banco/gerar-dump-zenodo.php <pasta-de-saida>
// A logica fica em docs/banco/PacoteZenodo.php, a mesma usada pelo botao do painel administrativo
// (pagina /exportazenodo); nao ha copia da logica neste arquivo.
// A senha do banco vem de base/src/segredos.php (chave db.prosopon.mast.br.pass); nenhum segredo fica neste arquivo.
// A pasta de saida deve ficar FORA do repositorio (os arquivos gerados nao devem ir para o Git).
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }

require_once __DIR__ . '/PacoteZenodo.php';

use PHPMaker2022\prosoponFNew\PacoteZenodo;

$repo = realpath(__DIR__ . '/../..');
$out = rtrim($argv[1] ?? '', '/');
if ($out === '' || !is_dir($out)) { fwrite(STDERR, "Informe uma pasta de saida existente.\n"); exit(1); }
$outReal = realpath($out);
if ($outReal === $repo || str_starts_with($outReal . '/', $repo . '/')) {
    fwrite(STDERR, "A pasta de saida nao pode ficar dentro do repositorio ($repo). Use uma pasta fora dele.\n");
    exit(1);
}
$segFile = $repo . '/base/src/segredos.php';
if (!is_file($segFile)) { fwrite(STDERR, "Arquivo de credenciais nao encontrado: $segFile\n"); exit(1); }
$seg = require $segFile;

try {
    $pacote = new PacoteZenodo('127.0.0.1', 'prosopon', $seg['db.prosopon.mast.br.pass']);
    $dados = $pacote->gerar($outReal);
} catch (\Throwable $e) {
    fwrite(STDERR, "ERRO: " . $e->getMessage() . "\n");
    exit(1);
}

echo "estrutura: {$dados['tabelas']} tabelas, {$dados['views']} views\n";
foreach ($dados['contagem'] as $t => $n) {
    echo "dados: $t = $n" . (is_int($n) ? " linhas" : "") . "\n";
}
echo "dump: $outReal/{$dados['arquivoDados']}\n";
echo "dicionario: csv e md\n";
echo "README e metadados: gerados com a data {$dados['dataBr']}\n";
echo "total de linhas exportadas: {$dados['linhas']}\n";

$problemas = $pacote->verificarPacote($outReal);
if (count($problemas) > 0) {
    foreach ($problemas as $p) { fwrite(STDERR, "VERIFICACAO: $p\n"); }
    exit(1);
}
echo "verificacao final: 0 ocorrencias das tabelas excluidas e dos padroes sensiveis\n";
