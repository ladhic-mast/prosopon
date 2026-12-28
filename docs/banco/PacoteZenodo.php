<?php

namespace PHPMaker2022\prosoponFNew;

/**
 * Gera o pacote de dados do Prosopon para deposito no Zenodo.
 *
 * Fonte unica da logica, usada pelo script de linha de comando
 * (docs/banco/gerar-dump-zenodo.php) e pelo botao do painel administrativo
 * (pagina /exportazenodo). Nao depende de funcoes do PHPMaker: usa apenas
 * mysqli, zlib e ZipArchive.
 *
 * Arquivos gerados na pasta de saida:
 *   estrutura-prosoponf.sql, prosoponf-dados-AAAAMMDD.sql.gz,
 *   dicionario-de-campos.csv, dicionario-de-campos.md,
 *   contagem-tabelas.txt, README.md, metadados-zenodo.json
 */
class PacoteZenodo
{
    public const DB = 'prosoponf';

    // Tabelas que nao entram no arquivo de dados (a estrutura continua em estrutura-prosoponf.sql)
    public const EXCL = ['p_ge_usuario', 'usuario', 'p_ge_audit', 'p_ge_config'];

    // Colunas omitidas do arquivo de dados
    public const DROPCOLS = [
        'p_pe_lattes_usp' => ['CEP', 'CidadeEnderecoProfissional', 'EstadoEnderecoProfissional', 'PaisEnderecoProfissional'],
    ];

    // Colunas de login gravadas vazias
    public const BLANK = [
        'p_ge_anexo' => ['usuario'],
        'p_pe_superado' => ['por'],
        'p_pe_superado_revertido' => ['por'],
        'p_in_superada' => ['por'],
        'p_be_localidade_superada' => ['por'],
    ];

    // Colunas que passam por limpeza de valor
    public const SANITIZE = ['p_pe_lattes_usp' => ['LinkLattes']];

    // Nomes de tabela ou coluna que indicam dado sensivel. Se surgir um nome novo que case com
    // este padrao e nao esteja em SENSIVEIS_CONHECIDAS, a geracao e bloqueada.
    public const PADRAO_SENSIVEL = '/senha|password|passwd|secret|segredo|token|cpf|cnpj|e-?mail|nascimento|nacionalidade|telefone|celular|endere[cç]o|cep|login|usuario|user|hash/i';

    // Nomes sensiveis ja tratados (omitidos, esvaziados ou aceitos pelo MAST)
    public const SENSIVEIS_CONHECIDAS = [
        'p_ge_anexo.usuario',
        'p_pe_lattes_usp.CEP',
        'p_pe_lattes_usp.CidadeEnderecoProfissional',
        'p_pe_lattes_usp.EstadoEnderecoProfissional',
        'p_pe_lattes_usp.PaisEnderecoProfissional',
        'p_pe_lattes_usp.Nacionalidade',
    ];

    // Descricao das tabelas para o README do pacote (ordem de apresentacao)
    private const DESCRICOES = [
        'p_be_ata' => 'Atas do Conselho Deliberativo do CNPq (número, data, arquivo digitalizado)',
        'p_be_processo' => 'Processos de bolsas e auxílios',
        'p_be_beneficio' => 'Benefícios concedidos (bolsas, auxílios, viagens, eventos), com valores, vigência, comissão e parecer',
        'p_pe_pessoa' => 'Cientistas (grafia unificada, gênero, área de conhecimento)',
        'p_pe_institut' => 'Instituições de vínculo dos cientistas',
        'p_in_instituicao_tree' => 'Árvore de instituições (até o terceiro nível)',
        'p_be_localidade_tree' => 'Localidades (estado ou país) das instituições',
        'p_pe_area_conhecimento' => 'Áreas do conhecimento',
        'p_pe_biografia' => 'Biografias (referência ao arquivo PDF)',
        'p_ge_anexo' => 'Metadados dos documentos digitalizados anexados aos processos',
        'p_pe_lattes_usp' => 'Dados de currículos Lattes (instituição, formação, atuação)',
        'p_pe_lattes_validado' => 'Correspondência validada entre cientistas e currículos Lattes',
        'p_ex_planilha' => 'Planilha de trabalho da equipe (uma linha por registro de ata)',
        'p_ge_pein' => 'Índice de vínculos entre pessoas e instituições',
        'p_ge_log_acerto' => 'Histórico de correções de campos',
        'p_ge_log_acerto_institut' => 'Histórico de correções de instituições',
        'p_pe_superado' => 'Registros de pessoas substituídos por versões corrigidas',
        'p_pe_superado_revertido' => 'Reversões de unificação de nomes',
        'p_in_superada' => 'Instituições substituídas por versões corrigidas',
        'p_be_localidade_superada' => 'Localidades substituídas por versões corrigidas',
        'p_pe_pessoa_ori' => 'Grafias originais das atas, antes da unificação',
        'p_in_instituicao_tree_ori' => 'Grafias originais das instituições',
        'p_be_localidade_tree_ori' => 'Grafias originais das localidades',
        'p_be_comissao_padrao' => 'Comissões do Conselho Deliberativo',
        'p_be_setor' => 'Setores',
        'p_be_regiao_continente' => 'Regiões e continentes',
        'p_be_localidade_uf' => 'Unidades da federação',
        'p_at_atributo' => 'Outros atributos',
        'p_ge_nota' => 'Notas',
        'p_ge_filtro_tree' => 'Filtros de árvore salvos',
        'p_pe_commissao_areacon' => 'Relação entre comissões e áreas do conhecimento',
        'p_ex_lattescvs' => 'Resumos do Lattes em CSV',
        'acertoinstn1n2' => 'Apoio ao acerto de instituições',
    ];

    private $host;
    private $user;
    private $pass;
    private $db;
    private $conn = null;

    public function __construct(string $host, string $user, string $pass, string $db = self::DB)
    {
        $this->host = $host;
        $this->user = $user;
        $this->pass = $pass;
        $this->db = $db;
    }

    private function conn(): \mysqli
    {
        if ($this->conn === null) {
            $m = @new \mysqli($this->host, $this->user, $this->pass, $this->db);
            if ($m->connect_errno) {
                throw new \RuntimeException('Nao foi possivel conectar ao banco (' . $m->connect_errno . ').');
            }
            $m->set_charset('utf8mb4');
            $this->conn = $m;
        }
        return $this->conn;
    }

    /**
     * Confere a estrutura do banco: nomes sensiveis novos bloqueiam a geracao.
     * Devolve ['erros' => [...], 'avisos' => [...]].
     */
    public function verificarEstrutura(): array
    {
        $m = $this->conn();
        $erros = [];
        $avisos = [];
        $r = $m->query("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA='" . $m->real_escape_string($this->db) . "' ORDER BY TABLE_NAME");
        while ($x = $r->fetch_row()) {
            $tabela = $x[0];
            $tipo = $x[1];
            if (in_array($tabela, self::EXCL, true)) {
                continue;
            }
            if (preg_match(self::PADRAO_SENSIVEL, $tabela)) {
                $erros[] = "Tabela com nome sensivel fora da lista de exclusao: $tabela";
            }
            if ($tipo !== 'BASE TABLE') {
                continue;
            }
            $q = $m->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='" . $m->real_escape_string($this->db) . "' AND TABLE_NAME='" . $m->real_escape_string($tabela) . "'");
            while ($c = $q->fetch_row()) {
                $coluna = $c[0];
                if (!preg_match(self::PADRAO_SENSIVEL, $coluna)) {
                    continue;
                }
                $chave = $tabela . '.' . $coluna;
                if (in_array($chave, self::SENSIVEIS_CONHECIDAS, true)) {
                    continue;
                }
                $erros[] = "Coluna com nome sensivel nao tratada: $chave";
            }
        }
        return ['erros' => $erros, 'avisos' => $avisos];
    }

    /**
     * Gera o pacote completo na pasta indicada.
     * Devolve o resumo: data, arquivos, tabelas, views, linhas.
     */
    public function gerar(string $outDir): array
    {
        $out = rtrim($outDir, '/');
        if ($out === '' || !is_dir($out) || !is_writable($out)) {
            throw new \RuntimeException('Pasta de saida inexistente ou sem permissao de escrita.');
        }
        $verif = $this->verificarEstrutura();
        if (count($verif['erros']) > 0) {
            throw new \RuntimeException('Estrutura do banco tem nome sensivel nao tratado: ' . implode('; ', $verif['erros']));
        }

        $m = $this->conn();
        $DB = $this->db;
        $DATA = date('Ymd');
        $AGORA = gmdate('Y-m-d H:i:s') . ' UTC';

        $tables = [];
        $views = [];
        $r = $m->query("SELECT TABLE_NAME, TABLE_TYPE FROM information_schema.TABLES WHERE TABLE_SCHEMA='" . $m->real_escape_string($DB) . "' ORDER BY TABLE_NAME");
        while ($x = $r->fetch_row()) {
            if ($x[1] === 'VIEW') {
                $views[] = $x[0];
            } else {
                $tables[] = $x[0];
            }
        }
        $views = $this->ordenaViews($m, $views);

        // ---------- estrutura (todas as tabelas e views, sem dados) ----------
        $f = fopen("$out/estrutura-$DB.sql", 'wb');
        fwrite($f, "-- Prosopon - estrutura do banco $DB (sem dados)\n-- Gerado em $AGORA\n-- Licenca dos dados: CC0 1.0 Universal\n\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");
        foreach ($tables as $t) {
            fwrite($f, "-- Tabela: $t\nDROP TABLE IF EXISTS `$t`;\n" . $this->createTable($m, $t) . ";\n\n");
        }
        foreach ($views as $v) {
            fwrite($f, "-- View: $v\nDROP VIEW IF EXISTS `$v`;\n" . $this->createView($m, $v) . ";\n\n");
        }
        fwrite($f, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($f);

        // ---------- dump de dados sanitizado ----------
        $arquivoDados = "$DB-dados-$DATA.sql.gz";
        $gz = gzopen("$out/$arquivoDados", 'wb6');
        $w = function ($s) use ($gz) {
            gzwrite($gz, $s);
        };
        $w("-- Prosopon - dados do banco $DB\n-- Gerado em $AGORA\n-- Licenca dos dados: CC0 1.0 Universal\n");
        $w("-- Tabelas excluidas deste arquivo: " . implode(', ', self::EXCL) . "\n");
        $w("-- Colunas omitidas por conterem dado pessoal: p_pe_lattes_usp (CEP, CidadeEnderecoProfissional, EstadoEnderecoProfissional, PaisEnderecoProfissional)\n-- Colunas de login gravadas vazias: p_ge_anexo.usuario, p_pe_superado.por, p_pe_superado_revertido.por, p_in_superada.por, p_be_localidade_superada.por\n\n");
        $w("SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nSET UNIQUE_CHECKS=0;\n\n");

        $contagem = [];
        foreach ($tables as $t) {
            if (in_array($t, self::EXCL, true)) {
                $contagem[$t] = 'excluida';
                continue;
            }
            $w("-- Tabela: $t\nDROP TABLE IF EXISTS `$t`;\n" . $this->createTable($m, $t) . ";\n\n");
            $cols = [];
            $r = $m->query("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='" . $m->real_escape_string($DB) . "' AND TABLE_NAME='" . $m->real_escape_string($t) . "' ORDER BY ORDINAL_POSITION");
            while ($x = $r->fetch_row()) {
                if (isset(self::DROPCOLS[$t]) && in_array($x[0], self::DROPCOLS[$t], true)) {
                    continue;
                }
                $cols[] = $x[0];
            }
            $colList = '`' . implode('`,`', $cols) . '`';
            $q = $m->query("SELECT $colList FROM `$t`", MYSQLI_USE_RESULT);
            $batch = [];
            $bytes = 0;
            $n = 0;
            $flush = function () use (&$batch, &$bytes, &$n, $w, $t, $colList) {
                if (!$batch) {
                    return;
                }
                $w("INSERT INTO `$t` ($colList) VALUES\n" . implode(",\n", $batch) . ";\n");
                $batch = [];
                $bytes = 0;
            };
            while ($row = $q->fetch_row()) {
                $vals = [];
                foreach ($row as $i => $val) {
                    if ($val === null) {
                        $vals[] = 'NULL';
                        continue;
                    }
                    if (isset(self::BLANK[$t]) && in_array($cols[$i], self::BLANK[$t], true)) {
                        $vals[] = "''";
                        continue;
                    }
                    if (isset(self::SANITIZE[$t][$cols[$i]])) {
                        $val = preg_replace('/[?&]tokenCaptchar=[^&]*/', '', $val);
                    }
                    $val = preg_replace('/[?&]tokenCaptchar=[^&\' ]*/', '', $val);
                    $vals[] = "'" . $m->real_escape_string($val) . "'";
                }
                $tuple = '(' . implode(',', $vals) . ')';
                $batch[] = $tuple;
                $bytes += strlen($tuple);
                $n++;
                if (count($batch) >= 500 || $bytes > 512 * 1024) {
                    $flush();
                }
            }
            $flush();
            $q->free();
            $contagem[$t] = $n;
            $w("\n");
        }
        foreach ($views as $v) {
            $w("-- View: $v\nDROP VIEW IF EXISTS `$v`;\n" . $this->createView($m, $v) . ";\n\n");
        }
        $w("SET FOREIGN_KEY_CHECKS=1;\n");
        gzclose($gz);

        // ---------- dicionario de campos ----------
        $csv = fopen("$out/dicionario-de-campos.csv", 'wb');
        $md = fopen("$out/dicionario-de-campos.md", 'wb');
        fwrite($md, "# Dicionario de campos - base $DB\n\nGerado em $AGORA a partir de information_schema.\n\n| Tabela | # | Campo | Tipo | Nulo | Padrao | Chave | Extra | Comentario |\n|---|---|---|---|---|---|---|---|---|\n");
        $r = $m->query("SELECT TABLE_NAME, ORDINAL_POSITION, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, IFNULL(COLUMN_DEFAULT,''), COLUMN_KEY, EXTRA, IFNULL(COLUMN_COMMENT,'') FROM information_schema.COLUMNS WHERE TABLE_SCHEMA='" . $m->real_escape_string($DB) . "' ORDER BY TABLE_NAME, ORDINAL_POSITION");
        while ($x = $r->fetch_row()) {
            fputcsv($csv, $x, ';');
            fwrite($md, '| ' . implode(' | ', array_map(function ($v) {
                return $v === '' ? '-' : $v;
            }, $x)) . " |\n");
        }
        fclose($csv);
        fclose($md);

        // ---------- contagem ----------
        $tot = 0;
        foreach ($contagem as $t => $n) {
            if (is_int($n)) {
                $tot += $n;
            }
        }
        file_put_contents("$out/contagem-tabelas.txt", implode("\n", array_map(function ($t, $n) {
            return "$t\t$n";
        }, array_keys($contagem), $contagem)) . "\n");

        // ---------- README e metadados ----------
        $dados = [
            'data' => $DATA,
            'dataBr' => date('d/m/Y'),
            'agora' => $AGORA,
            'arquivoDados' => $arquivoDados,
            'tabelas' => count($tables),
            'views' => count($views),
            'exportadas' => count($tables) - count(self::EXCL),
            'linhas' => $tot,
            'contagem' => $contagem,
        ];
        file_put_contents("$out/README.md", $this->gerarReadme($dados));
        file_put_contents("$out/metadados-zenodo.json", $this->gerarMetadados($dados));

        return $dados;
    }

    /**
     * Verificacao final dos padroes no arquivo de dados gerado.
     * Devolve a lista de problemas encontrados (vazia = pacote limpo).
     */
    public function verificarPacote(string $outDir): array
    {
        $out = rtrim($outDir, '/');
        $arquivos = glob("$out/" . self::DB . "-dados-*.sql.gz");
        if (!$arquivos || count($arquivos) !== 1) {
            return ['Arquivo de dados nao encontrado na pasta de saida.'];
        }
        $gz = gzopen($arquivos[0], 'rb');
        if (!$gz) {
            return ['Nao foi possivel abrir o arquivo de dados.'];
        }
        $padroes = [
            'INSERT INTO `p_ge_usuario`' => 'INSERT INTO `p_ge_usuario`',
            'INSERT INTO `usuario`' => 'INSERT INTO `usuario`',
            'INSERT INTO `p_ge_audit`' => 'INSERT INTO `p_ge_audit`',
            'INSERT INTO `p_ge_config`' => 'INSERT INTO `p_ge_config`',
            'tokenCaptchar' => 'tokenCaptchar',
            'hash de senha ($2y$)' => '/\$2[aby]\$/',
            'coluna senha' => '/INSERT INTO `[^`]+` \([^)]*`senha`/',
        ];
        $achados = [];
        $resto = '';
        $temInsert = false;
        while (!gzeof($gz)) {
            $bloco = gzread($gz, 1024 * 1024);
            if ($bloco === false) {
                break;
            }
            $texto = $resto . $bloco;
            if (strpos($texto, 'INSERT INTO ') !== false) {
                $temInsert = true;
            }
            foreach ($padroes as $rotulo => $padrao) {
                $ehRegex = (substr($padrao, 0, 1) === '/');
                $achou = $ehRegex ? preg_match($padrao, $texto) : (strpos($texto, $padrao) !== false);
                if ($achou) {
                    $achados[$rotulo] = true;
                }
            }
            $resto = substr($texto, -200);
        }
        gzclose($gz);
        $problemas = [];
        foreach ($achados as $rotulo => $_) {
            $problemas[] = "Padrao encontrado no arquivo de dados: $rotulo";
        }
        if (!$temInsert) {
            $problemas[] = 'Nenhum INSERT encontrado no arquivo de dados.';
        }
        return $problemas;
    }

    /** Cria o zip da pasta indicada (o proprio zip nao entra no pacote). */
    public static function zipar(string $dir, string $zipPath): bool
    {
        if (!class_exists('ZipArchive')) {
            return false;
        }
        $arquivos = glob(rtrim($dir, '/') . '/*');
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return false;
        }
        $zipReal = realpath($zipPath);
        foreach ($arquivos as $arquivo) {
            if (is_file($arquivo) && realpath($arquivo) !== $zipReal) {
                $zip->addFile($arquivo, basename($arquivo));
            }
        }
        return $zip->close();
    }

    private function limpaView($sql)
    {
        return preg_replace('/DEFINER=`[^`]*`@`[^`]*`\s*/', '', $sql);
    }

    // ordena as views por dependencia (uma view pode citar outra)
    private function ordenaViews($m, $views)
    {
        $defs = [];
        foreach ($views as $v) {
            $defs[$v] = $this->createView($m, $v);
        }
        $pend = $views;
        $feitas = [];
        $ordem = [];
        while ($pend) {
            $progrediu = false;
            foreach ($pend as $k => $v) {
                $ok = true;
                foreach ($views as $dep) {
                    if ($dep === $v) {
                        continue;
                    }
                    if (preg_match('/`' . preg_quote($dep, '/') . '`/', $defs[$v])) {
                        if (!isset($feitas[$dep])) {
                            $ok = false;
                            break;
                        }
                    }
                }
                if ($ok) {
                    $ordem[] = $v;
                    $feitas[$v] = true;
                    unset($pend[$k]);
                    $progrediu = true;
                }
            }
            if (!$progrediu) {
                foreach ($pend as $v) {
                    $ordem[] = $v;
                }
                break;
            }
        }
        return $ordem;
    }

    private function createTable($m, $t)
    {
        $q = $m->query("SHOW CREATE TABLE `$t`");
        $row = $q->fetch_row();
        return $row[1];
    }

    private function createView($m, $v)
    {
        $q = $m->query("SHOW CREATE VIEW `$v`");
        $row = $q->fetch_row();
        return $this->limpaView($row[1]);
    }

    private function gerarReadme(array $d): string
    {
        $linhas = [];
        $linhas[] = '# Prosopon: base de dados prosopográfica de cientistas no Brasil – CNPq 1951-1973';
        $linhas[] = '';
        $linhas[] = 'Conjunto de dados do Sistema de Informação Prosopon, base prosopográfica construída a partir das';
        $linhas[] = 'solicitações de bolsas e auxílios apresentadas ao Conselho Nacional de Pesquisas (CNPq) entre 1951 e';
        $linhas[] = '1973, registradas nas atas e anais do Conselho Deliberativo do CNPq (acervo histórico sob a guarda do';
        $linhas[] = 'Museu de Astronomia e Ciências Afins – MAST).';
        $linhas[] = '';
        $linhas[] = 'Realização: Museu de Astronomia e Ciências Afins (MAST), com o Laboratório Digital de História da';
        $linhas[] = 'Ciência (LADHIC).';
        $linhas[] = 'Autoria: Juliana Marques da Silva (ORCID 0000-0002-1637-8505) e Alfredo Tolmasquim';
        $linhas[] = '(ORCID 0000-0001-5970-502X), MAST.';
        $linhas[] = 'Site em produção: https://prosopon.mast.br';
        $linhas[] = '';
        $linhas[] = 'Extração do banco `prosoponf` (MySQL 8) em ' . $d['dataBr'] . '.';
        $linhas[] = '';
        $linhas[] = '## Arquivos';
        $linhas[] = '';
        $linhas[] = '| Arquivo | Conteúdo |';
        $linhas[] = '|---|---|';
        $linhas[] = '| `' . $d['arquivoDados'] . '` | Dados e estrutura das tabelas exportadas (MySQL 8, UTF-8) |';
        $linhas[] = '| `estrutura-prosoponf.sql` | Estrutura completa do banco: ' . $d['tabelas'] . ' tabelas e ' . $d['views'] . ' views, sem dados |';
        $linhas[] = '| `dicionario-de-campos.csv` | Dicionário de campos (separado por `;`): tabela, posição, campo, tipo, nulo, padrão, chave, extra, comentário |';
        $linhas[] = '| `dicionario-de-campos.md` | O mesmo dicionário em tabela Markdown |';
        $linhas[] = '| `metadados-zenodo.json` | Metadados do depósito no Zenodo |';
        $linhas[] = '| `README.md` | Este arquivo |';
        $linhas[] = '';
        $linhas[] = '## Conteúdo dos dados';
        $linhas[] = '';
        $linhas[] = $d['exportadas'] . ' tabelas e ' . $d['views'] . ' views, ' . number_format($d['linhas'], 0, ',', '.') . ' linhas no total. Principais tabelas:';
        $linhas[] = '';
        $linhas[] = '| Tabela | Linhas | Conteúdo |';
        $linhas[] = '|---|---|---|';
        foreach (self::DESCRICOES as $tabela => $descricao) {
            if (!array_key_exists($tabela, $d['contagem']) || !is_int($d['contagem'][$tabela])) {
                continue;
            }
            $linhas[] = '| `' . $tabela . '` | ' . number_format($d['contagem'][$tabela], 0, ',', '.') . ' | ' . $descricao . ' |';
        }
        $linhas[] = '';
        $linhas[] = '### Tabelas e colunas deixadas de fora';
        $linhas[] = '';
        $linhas[] = 'Por conterem credenciais de acesso ou dados de administração, **não** estão no arquivo de dados';
        $linhas[] = '(a estrutura delas continua em `estrutura-prosoponf.sql`):';
        $linhas[] = '';
        $linhas[] = '- `p_ge_usuario` e `usuario`: contas de acesso ao painel administrativo (inclui a coluna `senha`);';
        $linhas[] = '- `p_ge_audit`: trilha de auditoria das edições, com nomes de login de quem editou;';
        $linhas[] = '- `p_ge_config`: configuração do formulário de contato (endereço de e-mail de destino).';
        $linhas[] = '';
        $linhas[] = 'Por precaução, também foram omitidas do arquivo de dados:';
        $linhas[] = '';
        $linhas[] = '- `p_pe_lattes_usp`: colunas de endereço profissional (`CEP`, `CidadeEnderecoProfissional`,';
        $linhas[] = '  `EstadoEnderecoProfissional`, `PaisEnderecoProfissional`);';
        $linhas[] = '- colunas com o nome de login de quem fez a correção ou o envio, gravadas vazias: `p_ge_anexo.usuario`,';
        $linhas[] = '  `p_pe_superado.por`, `p_pe_superado_revertido.por`, `p_in_superada.por`, `p_be_localidade_superada.por`;';
        $linhas[] = '- parâmetro `tokenCaptchar` em links de currículos Lattes (token temporário de captcha).';
        $linhas[] = '';
        $linhas[] = 'Não há CPF, RG, e-mail ou telefone de pessoas físicas nos dados exportados.';
        $linhas[] = '';
        $linhas[] = '## Como restaurar';
        $linhas[] = '';
        $linhas[] = '```bash';
        $linhas[] = 'mysql -u USUARIO -p -e "CREATE DATABASE prosoponf CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci"';
        $linhas[] = 'mysql -u USUARIO -p prosoponf < estrutura-prosoponf.sql';
        $linhas[] = 'zcat ' . $d['arquivoDados'] . ' | mysql -u USUARIO -p prosoponf';
        $linhas[] = '```';
        $linhas[] = '';
        $linhas[] = 'O arquivo de dados já traz a estrutura das tabelas exportadas; a restauração completa (com as quatro';
        $linhas[] = 'tabelas administrativas vazias e as views) usa os dois arquivos na ordem acima. O sistema que usa';
        $linhas[] = 'esses dados é o código-fonte do Prosopon, depositado no Zenodo (DOI abaixo).';
        $linhas[] = '';
        $linhas[] = '## Licença';
        $linhas[] = '';
        $linhas[] = '- **Dados** (este conjunto): Creative Commons CC0 1.0 Universal (domínio público), que dispensa';
        $linhas[] = '  condições para o reuso.';
        $linhas[] = '- **Textos autorais, biografias, textos de apresentação e documentação**: Creative Commons';
        $linhas[] = '  Atribuição 4.0 Internacional (CC BY 4.0), mediante atribuição ao autor e à instituição.';
        $linhas[] = '- **Código-fonte do sistema**: licença MIT, em https://github.com/ladhic-mast/prosopon.';
        $linhas[] = '';
        $linhas[] = '## Dados pessoais';
        $linhas[] = '';
        $linhas[] = 'A base contém dados pessoais de pesquisadores identificados, restritos a documentos públicos e à';
        $linhas[] = 'atuação profissional, tratados para pesquisa histórica (Lei nº 13.709/2018). Não deve ser utilizada';
        $linhas[] = 'para comprovar vínculo, titulação ou recebimento de recursos. Pedidos de retificação: prosopon@mast.br.';
        $linhas[] = '';
        $linhas[] = '## Como citar';
        $linhas[] = '';
        $linhas[] = 'MUSEU DE ASTRONOMIA E CIÊNCIAS AFINS (MAST). Prosopon: base prosopográfica de cientistas no Brasil –';
        $linhas[] = 'CNPq 1951-1973. Rio de Janeiro: MAST, ' . date('Y') . '. Conjunto de dados. DOI: **A PREENCHER** (DOI do depósito';
        $linhas[] = 'no Zenodo). Disponível em: https://prosopon.mast.br/.';
        $linhas[] = '';
        $linhas[] = 'Código-fonte do sistema (Zenodo):';
        $linhas[] = '';
        $linhas[] = '- DOI de todas as versões: https://doi.org/10.5281/zenodo.25362711';
        $linhas[] = '- DOI da versão v1.0.1: https://doi.org/10.5281/zenodo.25390197';
        $linhas[] = '';
        return implode("\n", $linhas);
    }

    private function gerarMetadados(array $d): string
    {
        $descricao = '<p>Conjunto de dados do Sistema de Informação Prosopon, base prosopográfica construída a partir das solicitações de bolsas e auxílios apresentadas ao Conselho Nacional de Pesquisas (CNPq) entre 1951 e 1973, registradas nas atas e anais do Conselho Deliberativo do CNPq (acervo histórico sob a guarda do Museu de Astronomia e Ciências Afins – MAST).</p>'
            . '<p>Contém ' . $d['exportadas'] . ' tabelas e ' . $d['views'] . ' views do banco MySQL 8 (' . number_format($d['linhas'], 0, ',', '.') . ' linhas): atas do Conselho Deliberativo, processos, benefícios concedidos, cientistas (com grafia unificada, gênero e área de conhecimento), instituições de vínculo, localidades, biografias, dados de currículos Lattes e histórico de correções. Acompanham a estrutura completa do banco (' . $d['tabelas'] . ' tabelas e ' . $d['views'] . ' views) e o dicionário de campos.</p>'
            . '<p>Não inclui as tabelas de contas de acesso, auditoria e configuração do painel administrativo, nem colunas de endereço profissional dos currículos Lattes.</p>'
            . '<p>Dados extraídos em ' . $d['dataBr'] . '. Site: https://prosopon.mast.br. Código-fonte do sistema: https://doi.org/10.5281/zenodo.25362711 (todas as versões) e https://doi.org/10.5281/zenodo.25390197 (v1.0.1).</p>'
            . '<p>Licença dos dados: CC0 1.0 Universal. Textos e documentação: CC BY 4.0. Código-fonte: MIT.</p>';
        $meta = [
            'metadata' => [
                'title' => 'Prosopon: base de dados prosopográfica de cientistas no Brasil – CNPq 1951-1973',
                'upload_type' => 'dataset',
                'description' => $descricao,
                'creators' => [
                    ['name' => 'Silva, Juliana Marques da', 'affiliation' => 'Museu de Astronomia e Ciências Afins (MAST)', 'orcid' => '0000-0002-1637-8505'],
                    ['name' => 'Tolmasquim, Alfredo', 'affiliation' => 'Museu de Astronomia e Ciências Afins (MAST)', 'orcid' => '0000-0001-5970-502X'],
                ],
                'license' => 'cc0-1.0',
                'communities' => [['identifier' => 'prosopon-mast']],
                'keywords' => ['prosopografia', 'história da ciência', 'CNPq', 'cientistas brasileiros', 'humanidades digitais', 'dados abertos'],
                'language' => 'por',
                'version' => 'v1.0.1',
                'access_right' => 'open',
                'related_identifiers' => [
                    ['relation' => 'isSupplementTo', 'identifier' => '10.5281/zenodo.25362711', 'scheme' => 'doi', 'resource_type' => 'software'],
                    ['relation' => 'isSupplementTo', 'identifier' => '10.5281/zenodo.25390197', 'scheme' => 'doi', 'resource_type' => 'software'],
                    ['relation' => 'isSupplementTo', 'identifier' => 'https://github.com/ladhic-mast/prosopon', 'scheme' => 'url', 'resource_type' => 'software'],
                ],
            ],
        ];
        return json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
    }
}
