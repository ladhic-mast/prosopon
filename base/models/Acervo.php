<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class Acervo
{
    use MessagesTrait;

    // Page ID
    public $PageID = "custom";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'acervo.php';

    // Page object name
    public $PageObjName = "Acervo";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // CSS
    public $ReportTableClass = "";
    public $ReportTableStyle = "";

    // Page headings
    public $Heading = "";
    public $Subheading = "";

    // Page layout
    public $UseLayout = true;

    // Page terminated
    private $terminated = false;

    // Page size
    public $PageSize = 25;

    // Storage
    public $DirAcervo = "/var/lib/prosopon/acervo";
    public $MaxBytes = 52428800;

    // Anonymous user level
    public const PERMISSAO_ANONIMO = 360;

    // Types visible to anonymous visitors
    public const TIPOS_PUBLICOS = ["processo", "beneficio"];

    // Filters
    public $FiltroAta = 0;
    public $FiltroProcesso = 0;
    public $FiltroBeneficio = 0;
    public $FiltroTipo = "";
    public $SearchQuery = "";

    // Page number
    public $PageNo = 1;

    // Total rows
    public $TotalRows = 0;

    // List rows
    public $Rows = [];

    // Filter labels
    public $FiltroAtaRotulo = "";
    public $FiltroProcessoRotulo = "";
    public $FiltroBeneficioRotulo = "";

    // Form choices
    public $ProcessoSelecionado = null;
    public $BeneficioSelecionado = null;

    // Types
    public $Tipos = [
        "ata" => [
            "caption" => "Ata",
            "plural" => "Atas",
            "pasta" => "atas",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_ata",
        ],
        "processo" => [
            "caption" => "Processo",
            "plural" => "Processos",
            "pasta" => "processos",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo",
        ],
        "beneficio" => [
            "caption" => "Benefício",
            "plural" => "Benefícios",
            "pasta" => "processos",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_beneficio",
        ],
    ];

    // Page name
    public function pageName()
    {
        return CurrentPageName();
    }

    // Page URL
    public function pageUrl($withArgs = true)
    {
        $route = GetRoute();
        $args = RemoveXss($route->getArguments());
        if (!$withArgs) {
            foreach ($args as $key => &$val) {
                $val = "";
            }
            unset($val);
        }
        $url = rtrim(UrlFor($route->getName(), $args), "/") . "?";
        return $url;
    }

    // Constructor
    public function __construct()
    {
        global $Language, $DashboardReport, $DebugTimer;
        global $UserTable;

        // Initialize
        $GLOBALS["Page"] = &$this;

        // Language object
        $Language = Container("language");

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'acervo.php');
        }

        // Start timer
        $DebugTimer = Container("timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] = $GLOBALS["Conn"] ?? GetConnection();

        // User table object
        $UserTable = Container("usertable");
    }

    // Get content from stream
    public function getContents($stream = null): string
    {
        global $Response;
        return is_object($Response) ? $Response->getBody() : ob_get_clean();
    }

    // Is terminated
    public function isTerminated()
    {
        return $this->terminated;
    }

    /**
     * Terminate page
     *
     * @param string $url URL for direction
     * @return void
     */
    public function terminate($url = "")
    {
        if ($this->terminated) {
            return;
        }
        global $ExportFileName, $TempImages, $DashboardReport, $Response;

        // Page is terminated
        $this->terminated = true;

         // Page Unload event
        if (method_exists($this, "pageUnload")) {
            $this->pageUnload();
        }

        // Global Page Unloaded event (in userfn*.php)
        Page_Unloaded();

        // Close connection
        CloseConnections();

        // Return for API
        if (IsApi()) {
            $res = $url === true;
            if (!$res) { // Show error
                WriteJson(array_merge(["success" => false], $this->getMessages()));
            }
            return;
        } else { // Check if response is JSON
            if (StartsString("application/json", $Response->getHeaderLine("Content-type")) && $Response->getBody()->getSize()) { // With JSON response
                $this->clearMessages();
                return;
            }
        }

        // Go to URL if specified
        if ($url != "") {
            if (!Config("DEBUG") && ob_get_length()) {
                ob_end_clean();
            }
            SaveDebugMessage();
            Redirect(GetUrl($url));
        }
        return; // Return to controller
    }

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $CustomExportType, $ExportFileName, $UserProfile, $Language, $Security, $CurrentForm;

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param("layout", true));
        if (Get("export") !== null) {
            $ExportType = Get("export"); // Get export parameter, used in header
        }

        // Global Page Loading event (in userfn*.php)
        Page_Loading();

        // Page Load event
        if (method_exists($this, "pageLoad")) {
            $this->pageLoad();
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Set up Acervo
        $this->setupAcervo();

        // Set LoginStatus / Page_Rendering / Page_Render
        if (!IsApi() && !$this->isTerminated()) {
            // Setup login status
            SetupLoginStatus();

            // Pass login status to client side
            SetClientVar("login", LoginStatus());

            // Global Page Rendering event (in userfn*.php)
            Page_Rendering();

            // Page Render event
            if (method_exists($this, "pageRender")) {
                $this->pageRender();
            }

            // Render search option
            if (method_exists($this, "renderSearchOptions")) {
                $this->renderSearchOptions();
            }
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $Breadcrumb->add("custom", "acervo", CurrentUrl(), "", "acervo", true);
        $this->Heading = $Language->TablePhrase("acervo", "TblCaption");
    }

    // Set up Acervo
    protected function setupAcervo()
    {
        if (Get("baixar") !== null) {
            $this->baixarPdf(intval(Get("baixar")));
            return;
        }
        if (Get("buscaprocesso") !== null) {
            $this->jsonBuscaProcesso(strval(Get("buscaprocesso")));
            return;
        }
        if (Get("buscabeneficio") !== null) {
            $this->jsonBuscaBeneficio(strval(Get("buscabeneficio")));
            return;
        }
        $this->FiltroAta = intval(Get("ata"));
        $this->FiltroProcesso = intval(Get("processo"));
        $this->FiltroBeneficio = intval(Get("beneficio"));
        $tipo = strval(Get("tipo"));
        $this->FiltroTipo = isset($this->Tipos[$tipo]) ? $tipo : "";
        $this->SearchQuery = strval(Get("q"));
        if (IsPost()) {
            if (!$this->canAddAny()) {
                $this->setFailureMessage("Você não tem permissão para enviar nem excluir anexos do Acervo digital.");
                $this->terminate($this->acervoUrl($this->filtrosUrl()));
                return;
            }
            $this->handlePost();
            if ($this->isTerminated()) {
                return;
            }
        }
        $this->PageNo = max(1, intval(Get("p")));
        $this->TotalRows = intval(ExecuteScalar($this->buildCountSql()));
        $maxPage = max(1, intval(ceil($this->TotalRows / $this->PageSize)));
        if ($this->PageNo > $maxPage) {
            $this->PageNo = $maxPage;
        }
        $this->Rows = ExecuteRows($this->buildListSql(($this->PageNo - 1) * $this->PageSize, $this->PageSize));
        if ($this->FiltroAta > 0) {
            $row = ExecuteRows("SELECT `numeroAta`, `dtAta` FROM `p_be_ata` WHERE `IDnumeroAta` = " . intval($this->FiltroAta));
            if (count($row) > 0) {
                $this->FiltroAtaRotulo = "Ata " . strval($row[0]["numeroAta"]) . " — " . $this->formatarData($row[0]["dtAta"]);
            }
        }
        if ($this->FiltroProcesso > 0) {
            $row = ExecuteRows("SELECT `numeroProcesso` FROM `p_be_processo` WHERE `IDnumeroProcesso` = " . intval($this->FiltroProcesso));
            if (count($row) > 0) {
                $this->FiltroProcessoRotulo = "Processo " . strval($row[0]["numeroProcesso"]);
            }
        }
        if ($this->FiltroBeneficio > 0) {
            $beneficio = $this->buscarBeneficio($this->FiltroBeneficio);
            if ($beneficio !== null) {
                $this->FiltroBeneficioRotulo = "Benefício: " . $beneficio["rotulo"];
            }
        }
        $this->setupFormulario();
    }

    // Set up upload form choices
    protected function setupFormulario()
    {
        if ($this->FiltroProcesso > 0) {
            $row = ExecuteRows("SELECT `IDnumeroProcesso`, `numeroProcesso` FROM `p_be_processo` WHERE `IDnumeroProcesso` = " . intval($this->FiltroProcesso));
            if (count($row) > 0) {
                $this->ProcessoSelecionado = $row[0];
            }
        }
        if ($this->FiltroBeneficio > 0) {
            $this->BeneficioSelecionado = $this->buscarBeneficio($this->FiltroBeneficio);
        }
    }

    // Handle POST
    protected function handlePost()
    {
        $acao = strval(Post("acao"));
        if ($acao == "enviar") {
            $this->enviarPdf();
        } elseif ($acao == "excluir") {
            $this->excluirPdf(intval(Post("idAnexo")));
        } else {
            $this->setFailureMessage("Ação não reconhecida.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
        }
    }

    // Upload attachment
    protected function enviarPdf()
    {
        $tipo = strval(Post("tipo"));
        $idAta = 0;
        $idProcesso = intval(Post("IDnumeroProcesso"));
        $idGeral = intval(Post("idGeral"));
        $categorias = array_values((array) Post("categoria", []));
        $descricoes = array_values((array) Post("proveniencia", []));
        if (!isset($this->Tipos[$tipo]) || $tipo == "ata") {
            $this->setFailureMessage("Escolha o tipo do anexo: processo ou benefício.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        if (!$this->canAdd($tipo)) {
            $this->setFailureMessage("Você não tem permissão para incluir anexos do tipo " . $this->Tipos[$tipo]["caption"] . ".");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $processo = null;
        $beneficio = null;
        if ($tipo == "processo") {
            $processo = $this->buscarProcesso($idProcesso);
            if ($processo === null) {
                $this->setFailureMessage("Escolha o processo do anexo.");
                $this->terminate($this->acervoUrl($this->filtrosUrl()));
                return;
            }
            $atas = $this->atasDoProcesso($idProcesso);
            $idAta = count($atas) == 1 ? intval($atas[0]["id"]) : 0;
        } else {
            $beneficio = $this->buscarBeneficio($idGeral);
            if ($beneficio === null) {
                $this->setFailureMessage("Escolha o beneficiário do anexo.");
                $this->terminate($this->acervoUrl($this->filtrosUrl()));
                return;
            }
            $idProcesso = intval($beneficio["IDnumeroProcesso"] ?? 0);
            $idAta = intval($beneficio["IDnumeroAta"] ?? 0);
        }
        $ata = $idAta > 0 ? $this->buscarAta($idAta) : null;
        $itens = [];
        $erros = [];
        $hashes = [];
        foreach (anexoPdfNormalizarArquivos($_FILES["arquivo"] ?? null) as $indice => $arquivo) {
            if (intval($arquivo["error"]) == UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (count($itens) + count($erros) >= 10) {
                $erros[] = "Envie no máximo 10 arquivos por vez.";
                break;
            }
            $nome = strval($arquivo["name"]) !== "" ? strval($arquivo["name"]) : "nº " . ($indice + 1);
            $categoria = strval($categorias[$indice] ?? "");
            if (!anexoPdfCategoriaValida($categoria)) {
                $erros[] = "Escolha o tipo do documento para o arquivo " . $nome . ".";
                continue;
            }
            $identificador = $tipo == "processo" ? anexoPdfIdentificadorProcesso($processo["numeroProcesso"], $categoria) : anexoPdfIdentificadorBeneficio($beneficio["numeroProcesso"] ?? "", $idGeral, $categoria);
            if ($identificador === "") {
                $erros[] = "Não foi possível montar o identificador do arquivo " . $nome . " a partir do número do processo.";
                continue;
            }
            $erro = self::validarPdf(strval($arquivo["tmp_name"]), strval($arquivo["name"]), intval($arquivo["size"]), intval($arquivo["error"]));
            if ($erro !== "") {
                $erros[] = $nome . ": " . $erro;
                continue;
            }
            if (!is_uploaded_file(strval($arquivo["tmp_name"]))) {
                $erros[] = "O arquivo " . $nome . " não é um upload válido.";
                continue;
            }
            $sha256 = hash_file("sha256", strval($arquivo["tmp_name"]));
            if (isset($hashes[$sha256])) {
                $erros[] = "O arquivo " . $nome . " foi escolhido mais de uma vez.";
                continue;
            }
            $duplicado = ExecuteRows("SELECT `nomeArquivo` FROM `p_ge_anexo` WHERE `sha256` = " . QuotedValue($sha256, DATATYPE_STRING) . " AND `tipo` = " . QuotedValue($tipo, DATATYPE_STRING) . " AND " . ($tipo == "processo" ? "`IDnumeroProcesso` = " . intval($idProcesso) : "`idGeral` = " . intval($idGeral)));
            if (count($duplicado) > 0) {
                $erros[] = "O arquivo " . $nome . " já está anexado: " . strval($duplicado[0]["nomeArquivo"]) . ".";
                continue;
            }
            $hashes[$sha256] = true;
            $descricao = trim(strval($descricoes[$indice] ?? ""));
            $itens[] = ["arquivo" => $arquivo, "categoria" => $categoria, "identificador" => $identificador, "proveniencia" => $descricao, "sha256" => $sha256];
        }
        if (count($erros) > 0) {
            $this->setFailureMessage(implode("<br>", array_map("PHPMaker2022\\prosoponFNew\\HtmlEncode", $erros)) . "<br>Nenhum arquivo foi gravado. Corrija e envie novamente.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        if (count($itens) == 0) {
            $this->setFailureMessage("Nenhum arquivo foi enviado.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $gravados = [];
        foreach ($itens as $item) {
            $resultado = $this->gravarAnexo($tipo, $item, $ata, $idAta, $idProcesso, $idGeral);
            if ($resultado["erro"] !== "") {
                $erros[] = $resultado["erro"];
            } else {
                $gravados[] = $resultado["nome"];
            }
        }
        if (count($gravados) > 0) {
            $this->setSuccessMessage((count($gravados) == 1 ? "Anexo " : "Anexos ") . implode(", ", $gravados) . (count($gravados) == 1 ? " incluído" : " incluídos") . " no Acervo digital.");
        }
        if (count($erros) > 0) {
            $this->setFailureMessage(implode("<br>", array_map("PHPMaker2022\\prosoponFNew\\HtmlEncode", $erros)));
        }
        $this->terminate($this->acervoUrl($this->filtrosUrl()));
    }

    // Grava um arquivo do envio no acervo e registra em p_ge_anexo
    protected function gravarAnexo($tipo, $item, $ata, $idAta, $idProcesso, $idGeral)
    {
        $arquivo = $item["arquivo"];
        $categoria = $item["categoria"];
        $identificador = $item["identificador"];
        $descricao = $item["proveniencia"];
        $sha256 = $item["sha256"];
        $tmp = strval($arquivo["tmp_name"]);
        $pasta = $this->pastaTipo($tipo);
        // Sem ata, o nome usa o prefixo "processo" e a data de inclusao
        $prefixo = $ata !== null ? intval($ata["numeroAta"]) : 0;
        $data = $ata !== null ? $ata["dtAta"] : date("Y-m-d");
        $extensao = self::extensaoArquivo(strval($arquivo["name"] ?? ""));
        $montarNome = function ($valor) use ($prefixo, $data, $extensao) {
            return $prefixo > 0 ? self::nomeArquivo($prefixo, $data, $valor, $extensao) : "processo_" . self::dataArquivo($data) . "_" . $valor . "." . $extensao;
        };
        $identificador = self::identificadorUnico($identificador, function ($valor) use ($pasta, $montarNome, $idAta, $idProcesso, $tipo) {
            return $this->nomeEmUso($montarNome($valor), $pasta, $idAta, $idProcesso, $tipo);
        });
        $nomeArquivo = $montarNome($identificador);
        $destino = $pasta . DIRECTORY_SEPARATOR . $nomeArquivo;
        $temporario = $pasta . DIRECTORY_SEPARATOR . ".envio-" . bin2hex(random_bytes(8)) . ".tmp";
        if (!move_uploaded_file($tmp, $temporario)) {
            return ["nome" => "", "erro" => "Não foi possível gravar o arquivo " . strval($arquivo["name"]) . " em " . $pasta . ". Verifique a permissão da pasta."];
        }
        @chmod($temporario, 0640);
        if (!@rename($temporario, $destino)) {
            @unlink($temporario);
            return ["nome" => "", "erro" => "Não foi possível renomear o arquivo para " . $nomeArquivo . "."];
        }
        $conn = Conn();
        try {
            $conn->executeStatement(
                "INSERT INTO `p_ge_anexo` (`tipo`, `IDnumeroAta`, `IDnumeroProcesso`, `idGeral`, `categoria`, `identificador`, `proveniencia`, `nomeArquivo`, `nomeOriginal`, `tamanho`, `sha256`, `usuario`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $tipo,
                    $idAta,
                    $tipo == "ata" ? null : ($idProcesso > 0 ? $idProcesso : null),
                    $tipo == "beneficio" ? $idGeral : null,
                    $tipo == "ata" ? null : $categoria,
                    $identificador,
                    $descricao === "" ? null : $descricao,
                    $nomeArquivo,
                    strval($arquivo["name"]),
                    intval($arquivo["size"]),
                    $sha256,
                    CurrentUserName(),
                ],
                [ParameterType::STRING, ParameterType::INTEGER, ParameterType::INTEGER, ParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::STRING, ParameterType::INTEGER, ParameterType::STRING, ParameterType::STRING]
            );
            $idAnexo = intval($conn->lastInsertId());
        } catch (\Throwable $e) {
            @unlink($destino);
            return ["nome" => "", "erro" => "Não foi possível registrar o anexo " . strval($arquivo["name"]) . " no banco de dados. O arquivo foi descartado."];
        }
        WriteAuditLog(CurrentUserName(), "A", "p_ge_anexo", "nomeArquivo", $idAnexo, "", $nomeArquivo);
        return ["nome" => $nomeArquivo, "erro" => ""];
    }

    // Delete PDF
    protected function excluirPdf($idAnexo)
    {
        $rows = ExecuteRows("SELECT * FROM `p_ge_anexo` WHERE `idAnexo` = " . intval($idAnexo));
        if (count($rows) == 0) {
            $this->setFailureMessage("Anexo não encontrado.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $row = $rows[0];
        $tipo = strval($row["tipo"]);
        if (!$this->canDelete($tipo)) {
            $this->setFailureMessage("Você não tem permissão para excluir anexos do tipo " . ($this->Tipos[$tipo]["caption"] ?? $tipo) . ".");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $origem = $this->caminhoArquivo($row);
        $lixeira = $this->DirAcervo . DIRECTORY_SEPARATOR . "lixeira";
        if ($origem !== "" && is_file($origem)) {
            if (!is_dir($lixeira)) {
                @mkdir($lixeira, 0750, true);
            }
            $alvo = $lixeira . DIRECTORY_SEPARATOR . date("Ymd-His") . "_" . strval($row["nomeArquivo"]);
            if (!@rename($origem, $alvo)) {
                $this->setFailureMessage("Não foi possível mover o arquivo para a lixeira. Exclusão não realizada.");
                $this->terminate($this->acervoUrl($this->filtrosUrl()));
                return;
            }
        }
        try {
            Conn()->executeStatement("DELETE FROM `p_ge_anexo` WHERE `idAnexo` = ?", [intval($idAnexo)], [ParameterType::INTEGER]);
        } catch (\Throwable $e) {
            if (isset($alvo) && is_file($alvo)) {
                @rename($alvo, $origem);
            }
            $this->setFailureMessage("Não foi possível excluir o registro do anexo no banco de dados.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        WriteAuditLog(CurrentUserName(), "D", "p_ge_anexo", "nomeArquivo", intval($idAnexo), strval($row["nomeArquivo"]), "");
        $this->setSuccessMessage("Anexo " . strval($row["nomeArquivo"]) . " excluído. O arquivo foi movido para a lixeira do acervo.");
        $this->terminate($this->acervoUrl($this->filtrosUrl()));
    }

    // Stream attachment
    protected function baixarPdf($idAnexo)
    {
        $rows = ExecuteRows("SELECT * FROM `p_ge_anexo` WHERE `idAnexo` = " . intval($idAnexo));
        if (count($rows) == 0) {
            $this->setFailureMessage("Anexo não encontrado.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $row = $rows[0];
        $tipo = strval($row["tipo"]);
        if (!$this->podeAbrir($tipo)) {
            $this->setFailureMessage("Você não tem permissão para abrir este anexo.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $caminho = $this->caminhoArquivo($row);
        if ($caminho === "" || !is_file($caminho)) {
            $this->setFailureMessage("O arquivo " . strval($row["nomeArquivo"]) . " não foi encontrado no acervo.");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $conteudo = file_get_contents($caminho);
        if ($conteudo === false) {
            $this->setFailureMessage("Não foi possível ler o arquivo " . strval($row["nomeArquivo"]) . ".");
            $this->terminate($this->acervoUrl($this->filtrosUrl()));
            return;
        }
        $extensao = self::extensaoArquivo(strval($row["nomeArquivo"]));
        $tipos = self::formatosAceitos();
        $disposicao = intval(Get("download")) == 1 || !array_key_exists($extensao, self::formatosEnvio()) ? "attachment" : "inline";
        AddHeader("Content-Type", $tipos[$extensao] ?? "application/octet-stream");
        AddHeader("Content-Disposition", $disposicao . '; filename="' . strval($row["nomeArquivo"]) . '"');
        AddHeader("Content-Length", strval(strlen($conteudo)));
        AddHeader("X-Content-Type-Options", "nosniff");
        Write($conteudo);
        $this->terminate();
    }

    // JSON: search processes
    protected function jsonBuscaProcesso($texto)
    {
        $lista = [];
        if ($this->canAdd("processo") && $texto !== "") {
            $rows = ExecuteRows("SELECT `IDnumeroProcesso`, `numeroProcesso` FROM `p_be_processo` WHERE `numeroProcesso` LIKE " . QuotedValue("%" . $texto . "%", DATATYPE_STRING) . " ORDER BY `numeroProcesso` LIMIT 20");
            foreach ($rows as $row) {
                $lista[] = ["id" => intval($row["IDnumeroProcesso"]), "numero" => strval($row["numeroProcesso"])];
            }
        }
        AddHeader("Content-Type", "application/json");
        Write(json_encode($lista, JSON_UNESCAPED_UNICODE));
        $this->terminate();
    }

    // JSON: search benefits by beneficiary name
    protected function jsonBuscaBeneficio($texto)
    {
        $lista = [];
        if ($this->canAdd("beneficio") && strlen(trim($texto)) >= 3) {
            foreach ($this->buscarBeneficios(trim($texto)) as $row) {
                $lista[] = ["idGeral" => intval($row["idGeral"]), "rotulo" => $this->rotuloBeneficio($row)];
            }
        }
        AddHeader("Content-Type", "application/json");
        Write(json_encode($lista, JSON_UNESCAPED_UNICODE));
        $this->terminate();
    }

    // Benefits whose beneficiary name contains every word of the text
    protected function buscarBeneficios($texto)
    {
        $conds = [];
        foreach (preg_split('/\s+/', $texto) as $palavra) {
            $palavra = str_replace(["%", "_"], "", $palavra);
            if ($palavra === "") {
                continue;
            }
            $conds[] = "`p`.`nmPessoa` LIKE " . QuotedValue("%" . $palavra . "%", DATATYPE_STRING);
        }
        if (count($conds) == 0) {
            return [];
        }
        return ExecuteRows($this->sqlBeneficio(" WHERE " . implode(" AND ", $conds)) . " ORDER BY `p`.`nmPessoa`, `b`.`ano` LIMIT 30");
    }

    // Select of benefits with the beneficiary name, the process number and the type
    protected function sqlBeneficio($where = "")
    {
        return "SELECT `b`.`idGeral`, `b`.`IDnumeroProcesso`, `b`.`IDnumeroAta`, `b`.`ano`, `p`.`nmPessoa`, `pr`.`numeroProcesso`, `at`.`numeroAta`, `a`.`vlAtributo` FROM `p_be_beneficio` `b` INNER JOIN `p_pe_pessoa` `p` ON `p`.`idPessoa` = `b`.`IDnomeBenefPF` LEFT JOIN `p_be_processo` `pr` ON `pr`.`IDnumeroProcesso` = `b`.`IDnumeroProcesso` LEFT JOIN `p_be_ata` `at` ON `at`.`IDnumeroAta` = `b`.`IDnumeroAta` LEFT JOIN `p_at_atributo` `a` ON `a`.`idAtributo` = `b`.`IDbenefTipo`" . $where;
    }

    // Label of a benefit: beneficiary, process, year, type and ata
    protected function rotuloBeneficio($row)
    {
        $partes = [strval($row["nmPessoa"] ?? "")];
        $partes[] = "processo " . (strval($row["numeroProcesso"] ?? "") !== "" ? strval($row["numeroProcesso"]) : "—");
        $partes[] = strval($row["ano"] ?? "") !== "" ? strval($row["ano"]) : "—";
        $partes[] = strval($row["vlAtributo"] ?? "") !== "" ? strval($row["vlAtributo"]) : "—";
        if (intval($row["numeroAta"] ?? 0) > 0) {
            $partes[] = "ata " . intval($row["numeroAta"]);
        }
        return implode(" — ", $partes);
    }

    // Benefit record with the label
    protected function buscarBeneficio($idGeral)
    {
        $idGeral = intval($idGeral);
        if ($idGeral <= 0) {
            return null;
        }
        $rows = ExecuteRows($this->sqlBeneficio(" WHERE `b`.`idGeral` = " . $idGeral));
        if (count($rows) == 0) {
            return null;
        }
        $rows[0]["rotulo"] = $this->rotuloBeneficio($rows[0]);
        return $rows[0];
    }

    // Atas of a process
    public function atasDoProcesso($idProcesso)
    {
        $rows = ExecuteRows("SELECT DISTINCT `a`.`IDnumeroAta`, `a`.`numeroAta`, `a`.`dtAta` FROM `p_be_beneficio` `b` INNER JOIN `p_be_ata` `a` ON `a`.`IDnumeroAta` = `b`.`IDnumeroAta` WHERE `b`.`IDnumeroProcesso` = " . intval($idProcesso) . " ORDER BY `a`.`numeroAta` DESC");
        $lista = [];
        foreach ($rows as $row) {
            $lista[] = ["id" => intval($row["IDnumeroAta"]), "rotulo" => "Ata " . strval($row["numeroAta"]) . " — " . $this->formatarData($row["dtAta"])];
        }
        return $lista;
    }

    // Ata record
    protected function buscarAta($idAta)
    {
        $rows = ExecuteRows("SELECT `IDnumeroAta`, `numeroAta`, `dtAta` FROM `p_be_ata` WHERE `IDnumeroAta` = " . intval($idAta));
        return count($rows) > 0 ? $rows[0] : null;
    }

    // Process record
    protected function buscarProcesso($idProcesso)
    {
        $rows = ExecuteRows("SELECT `IDnumeroProcesso`, `numeroProcesso` FROM `p_be_processo` WHERE `IDnumeroProcesso` = " . intval($idProcesso));
        return count($rows) > 0 ? $rows[0] : null;
    }

    // Name in use
    protected function nomeEmUso($nomeArquivo, $pasta, $idAta, $idProcesso, $tipo)
    {
        if (is_file($pasta . DIRECTORY_SEPARATOR . $nomeArquivo)) {
            return true;
        }
        $sql = "SELECT COUNT(*) FROM `p_ge_anexo` WHERE `nomeArquivo` = " . QuotedValue($nomeArquivo, DATATYPE_STRING);
        return intval(ExecuteScalar($sql)) > 0;
    }

    // File path of a row
    public function caminhoArquivo($row)
    {
        $tipo = strval($row["tipo"] ?? "");
        if (!isset($this->Tipos[$tipo])) {
            return "";
        }
        $pasta = realpath($this->pastaTipo($tipo));
        if ($pasta === false) {
            return "";
        }
        $caminho = realpath($pasta . DIRECTORY_SEPARATOR . strval($row["nomeArquivo"] ?? ""));
        if ($caminho === false) {
            return "";
        }
        if (strpos($caminho, $pasta . DIRECTORY_SEPARATOR) !== 0) {
            return "";
        }
        return $caminho;
    }

    // Storage folder of a type
    public function pastaTipo($tipo)
    {
        $pasta = $this->Tipos[$tipo]["pasta"] ?? "";
        return $this->DirAcervo . DIRECTORY_SEPARATOR . $pasta;
    }

    // Check storage folder
    public function pastaOk($tipo)
    {
        $pasta = $this->pastaTipo($tipo);
        return is_dir($pasta) && is_writable($pasta);
    }

    // Check list
    public function canList($tipo)
    {
        return $this->podeAbrir($tipo);
    }

    // Public type
    public static function tipoPublico($tipo): bool
    {
        return in_array(strval($tipo), self::TIPOS_PUBLICOS, true);
    }

    // Check open
    public function podeAbrir($tipo)
    {
        if (!isset($this->Tipos[$tipo])) {
            return false;
        }
        if (AllowListMenu($this->Tipos[$tipo]["priv"])) {
            return true;
        }
        if (!self::tipoPublico($tipo)) {
            return false;
        }
        $security = Security();
        if ($security->isLoggedIn()) {
            return false;
        }
        $nivel = intval($security->getUserLevelPrivEx("{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}acervo.php", -2));
        return ($nivel & self::PERMISSAO_ANONIMO) == self::PERMISSAO_ANONIMO;
    }

    // Check add
    public function canAdd($tipo)
    {
        if ($tipo == "ata") { // Anexos de ata nao sao mais incluidos pelo Acervo
            return false;
        }
        return isset($this->Tipos[$tipo]) && Security()->allowAdd($this->Tipos[$tipo]["priv"]);
    }

    // Check delete
    public function canDelete($tipo)
    {
        if (!isset($this->Tipos[$tipo])) {
            return false;
        }
        $security = Security();
        $priv = 0;
        if ($security->isLoggedIn()) {
            foreach ($security->UserLevelID as $userLevelID) {
                $priv |= $security->getUserLevelPrivEx($this->Tipos[$tipo]["priv"], $userLevelID);
            }
        } else {
            $priv = $security->getUserLevelPrivEx($this->Tipos[$tipo]["priv"], -2);
        }
        return ($priv & ALLOW_DELETE);
    }

    // Check any add
    public function canAddAny()
    {
        return $this->canAdd("ata") || $this->canAdd("processo") || $this->canAdd("beneficio");
    }

    // Check any list
    public function canListAny()
    {
        return $this->canList("ata") || $this->canList("processo") || $this->canList("beneficio");
    }

    // Build where SQL
    protected function buildWhereSql()
    {
        $conds = [];
        $tipos = [];
        if ($this->canList("ata")) {
            $tipos[] = "'ata'";
        }
        if ($this->canList("processo")) {
            $tipos[] = "'processo'";
        }
        if ($this->canList("beneficio")) {
            $tipos[] = "'beneficio'";
        }
        if (count($tipos) == 0) {
            return " WHERE 1 = 0";
        }
        $conds[] = "`ax`.`tipo` IN (" . implode(", ", $tipos) . ")";
        if ($this->FiltroTipo !== "") {
            $conds[] = "`ax`.`tipo` = " . QuotedValue($this->FiltroTipo, DATATYPE_STRING);
        }
        if ($this->FiltroAta > 0) {
            $conds[] = "`ax`.`IDnumeroAta` = " . intval($this->FiltroAta);
        }
        if ($this->FiltroProcesso > 0) {
            $conds[] = "`ax`.`IDnumeroProcesso` = " . intval($this->FiltroProcesso);
        }
        if ($this->FiltroBeneficio > 0) {
            $conds[] = "`ax`.`idGeral` = " . intval($this->FiltroBeneficio);
        }
        $palavras = [];
        foreach (preg_split('/\s+/', trim($this->SearchQuery)) as $palavra) {
            if ($palavra !== "") {
                $palavras[] = QuotedValue("%" . $palavra . "%", DATATYPE_STRING);
            }
        }
        if (count($palavras) > 0) {
            $campos = [];
            $nome = [];
            $nomeProcesso = [];
            foreach (array_slice($palavras, 0, 10) as $like) {
                $campos[] = "(`ax`.`identificador` LIKE " . $like . " OR `ax`.`proveniencia` LIKE " . $like . " OR `ax`.`nomeArquivo` LIKE " . $like . " OR `ax`.`nomeOriginal` LIKE " . $like . " OR CAST(`a`.`numeroAta` AS CHAR) LIKE " . $like . " OR `pr`.`numeroProcesso` LIKE " . $like . ")";
                $nome[] = "`p`.`nmPessoa` LIKE " . $like;
                $nomeProcesso[] = "`p2`.`nmPessoa` LIKE " . $like;
            }
            $conds[] = "((" . implode(" AND ", $campos) . ") OR (" . implode(" AND ", $nome) . ") OR (`ax`.`tipo` = 'processo' AND EXISTS (SELECT 1 FROM `p_be_beneficio` `b2` INNER JOIN `p_pe_pessoa` `p2` ON `p2`.`idPessoa` = `b2`.`IDnomeBenefPF` WHERE `b2`.`IDnumeroProcesso` = `ax`.`IDnumeroProcesso` AND " . implode(" AND ", $nomeProcesso) . ")))";
        }
        return " WHERE " . implode(" AND ", $conds);
    }

    // Build count SQL
    public function buildCountSql()
    {
        return "SELECT COUNT(*) FROM `p_ge_anexo` `ax` LEFT JOIN `p_be_ata` `a` ON `a`.`IDnumeroAta` = `ax`.`IDnumeroAta` LEFT JOIN `p_be_processo` `pr` ON `pr`.`IDnumeroProcesso` = `ax`.`IDnumeroProcesso` LEFT JOIN `p_be_beneficio` `b` ON `b`.`idGeral` = `ax`.`idGeral` LEFT JOIN `p_pe_pessoa` `p` ON `p`.`idPessoa` = `b`.`IDnomeBenefPF`" . $this->buildWhereSql();
    }

    // Build list SQL
    public function buildListSql($offset = 0, $limit = 25)
    {
        return "SELECT `ax`.*, `a`.`numeroAta`, `a`.`dtAta`, `pr`.`numeroProcesso`, `p`.`nmPessoa` FROM `p_ge_anexo` `ax` LEFT JOIN `p_be_ata` `a` ON `a`.`IDnumeroAta` = `ax`.`IDnumeroAta` LEFT JOIN `p_be_processo` `pr` ON `pr`.`IDnumeroProcesso` = `ax`.`IDnumeroProcesso` LEFT JOIN `p_be_beneficio` `b` ON `b`.`idGeral` = `ax`.`idGeral` LEFT JOIN `p_pe_pessoa` `p` ON `p`.`idPessoa` = `b`.`IDnomeBenefPF`" . $this->buildWhereSql() . " ORDER BY `ax`.`dtInclusao` DESC, `ax`.`idAnexo` DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    }

    // Filter parameters
    public function filtrosUrl()
    {
        return ["ata" => $this->FiltroAta, "processo" => $this->FiltroProcesso, "beneficio" => $this->FiltroBeneficio, "tipo" => $this->FiltroTipo, "q" => $this->SearchQuery];
    }

    // Page URL with parameters
    public function acervoUrl($params = [])
    {
        $query = [];
        foreach ($params as $name => $value) {
            if ($value !== "" && $value !== null && $value !== 0) {
                $query[] = urlencode($name) . "=" . urlencode(strval($value));
            }
        }
        return GetUrl("acervo") . ($query ? "?" . implode("&", $query) : "");
    }

    // Page URL
    public function pageLink($pageNo)
    {
        return $this->acervoUrl(array_merge($this->filtrosUrl(), ["p" => $pageNo]));
    }

    // Download URL
    public function downloadUrl($idAnexo, $download = false)
    {
        return $this->acervoUrl(["baixar" => intval($idAnexo), "download" => $download ? 1 : 0]);
    }

    // Remove filter URL
    public function semFiltroUrl()
    {
        return $this->acervoUrl(["tipo" => $this->FiltroTipo, "q" => $this->SearchQuery]);
    }

    // Format date
    public function formatarData($valor)
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', strval($valor), $matches)) {
            return $matches[3] . "/" . $matches[2] . "/" . $matches[1];
        }
        return "sem data";
    }

    // Format date and time
    public function formatarDataHora($valor)
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/', strval($valor), $matches)) {
            return $matches[3] . "/" . $matches[2] . "/" . $matches[1] . " " . $matches[4] . ":" . $matches[5];
        }
        return $this->formatarData($valor);
    }

    // Format size
    public function formatarTamanho($bytes)
    {
        $bytes = intval($bytes);
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ",", ".") . " MB";
        }
        return number_format(max(1, intval(round($bytes / 1024))), 0, ",", ".") . " KB";
    }

    // Slug
    public static function slug(string $texto): string
    {
        $texto = trim($texto);
        if ($texto === "") {
            return "";
        }
        $ascii = "";
        if (class_exists("Transliterator")) {
            $transliterador = \Transliterator::create("Any-Latin; Latin-ASCII; Lower()");
            if ($transliterador !== null) {
                $ascii = $transliterador->transliterate($texto);
            }
        }
        if ($ascii === "") {
            $convertido = @iconv("UTF-8", "ASCII//TRANSLIT", $texto);
            $ascii = $convertido === false ? "" : $convertido;
        }
        if ($ascii === "") {
            $ascii = $texto;
        }
        $ascii = strtolower($ascii);
        $ascii = preg_replace('/[^a-z0-9]+/', '-', $ascii);
        $ascii = trim($ascii, '-');
        return self::limitar($ascii, 60);
    }

    // Truncate slug
    public static function limitar(string $valor, int $limite): string
    {
        if (strlen($valor) > $limite) {
            $valor = substr($valor, 0, $limite);
            $valor = rtrim($valor, '-');
        }
        return $valor;
    }

    // Date used in the file name
    public static function dataArquivo($dtAta): string
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', strval($dtAta), $matches)) {
            return $matches[1] . "-" . $matches[2] . "-" . $matches[3];
        }
        return "sem-data";
    }

    // File name
    public static function nomeArquivo(int $numeroAta, $dtAta, string $identificador, string $extensao = "pdf"): string
    {
        return $numeroAta . "_" . self::dataArquivo($dtAta) . "_" . $identificador . "." . $extensao;
    }

    // Identifier of an ata attachment
    public static function identificadorAta(string $texto): string
    {
        return self::slug($texto);
    }

    // Identifier of a process attachment
    public static function identificadorProcesso(string $numeroProcesso, string $texto = ""): string
    {
        $base = self::slug($numeroProcesso);
        if ($base === "") {
            return "";
        }
        $extra = self::slug($texto);
        if ($extra !== "") {
            $base = self::limitar($base . "-" . $extra, 60);
        }
        return $base;
    }

    // Unique identifier
    public static function identificadorUnico(string $base, $existentes): string
    {
        $base = self::limitar($base, 60);
        if ($base === "") {
            return "";
        }
        if (is_callable($existentes)) {
            $existe = $existentes;
        } else {
            $lista = is_array($existentes) ? $existentes : [];
            $existe = function ($valor) use ($lista) {
                return in_array($valor, $lista, true);
            };
        }
        if (!$existe($base)) {
            return $base;
        }
        for ($i = 2; $i <= 999; $i++) {
            $sufixo = "-" . $i;
            $candidato = self::limitar($base, 60 - strlen($sufixo)) . $sufixo;
            if (!$existe($candidato)) {
                return $candidato;
            }
        }
        return $base;
    }

    // Accepted formats (extension => content type)
    public static function formatosAceitos(): array
    {
        return [
            "pdf" => "application/pdf",
            "xlsx" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "xls" => "application/vnd.ms-excel",
            "ods" => "application/vnd.oasis.opendocument.spreadsheet",
            "csv" => "text/csv",
            "jpg" => "image/jpeg",
            "jpeg" => "image/jpeg",
            "png" => "image/png",
            "gif" => "image/gif",
            "webp" => "image/webp",
            "tif" => "image/tiff",
            "tiff" => "image/tiff",
        ];
    }

    // Formats accepted for new uploads (extension => content type)
    public static function formatosEnvio(): array
    {
        return [
            "pdf" => "application/pdf",
            "jpg" => "image/jpeg",
            "jpeg" => "image/jpeg",
            "png" => "image/png",
            "gif" => "image/gif",
            "webp" => "image/webp",
            "tif" => "image/tiff",
            "tiff" => "image/tiff",
        ];
    }

    // Accepted extension of a file name (empty when not accepted)
    public static function extensaoArquivo(string $nome): string
    {
        $extensao = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
        return array_key_exists($extensao, self::formatosAceitos()) ? $extensao : "";
    }

    // FontAwesome icon of a file name
    public static function iconeArquivo(string $nome): string
    {
        $extensao = self::extensaoArquivo($nome);
        if ($extensao == "pdf") {
            return "fa-file-pdf";
        }
        if (strpos(strval(self::formatosAceitos()[$extensao] ?? ""), "image/") === 0) {
            return "fa-file-image";
        }
        return $extensao == "csv" ? "fa-file-csv" : "fa-file-excel";
    }

    // Validate attachment upload
    public static function validarPdf(string $tmpPath, string $nomeOriginal, int $tamanho, int $erroUpload): string
    {
        $maxBytes = 52428800;
        if (function_exists(__NAMESPACE__ . "\\anexoPdfLimites")) {
            $limites = anexoPdfLimites();
            $maxBytes = intval($limites["arquivo"] ?? 52428800);
        }
        switch ($erroUpload) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
                return "O arquivo excede o limite de upload do servidor (upload_max_filesize).";
            case UPLOAD_ERR_FORM_SIZE:
                return "O arquivo excede o limite de envio do formulário (post_max_size).";
            case UPLOAD_ERR_PARTIAL:
                return "O envio do arquivo foi interrompido. Tente novamente.";
            case UPLOAD_ERR_NO_FILE:
                return "Nenhum arquivo foi enviado.";
            case UPLOAD_ERR_NO_TMP_DIR:
                return "O servidor não tem pasta temporária disponível para o envio.";
            case UPLOAD_ERR_CANT_WRITE:
                return "O servidor não conseguiu gravar o arquivo temporário.";
            case UPLOAD_ERR_EXTENSION:
                return "O servidor bloqueou o envio do arquivo por extensão.";
            default:
                return "Falha no envio do arquivo (código " . intval($erroUpload) . ").";
        }
        if ($tamanho <= 0) {
            return "O arquivo está vazio.";
        }
        if ($tamanho > $maxBytes) {
            $rotuloMax = function_exists(__NAMESPACE__ . "\\anexoPdfFormatarMb") ? anexoPdfFormatarMb($maxBytes) : number_format($maxBytes / 1048576, 0, ",", ".") . " MB";
            return "O arquivo tem " . number_format($tamanho / 1048576, 1, ",", ".") . " MB e excede o limite de " . $rotuloMax . ".";
        }
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
        $formatos = self::formatosEnvio();
        if (!array_key_exists($extensao, $formatos)) {
            return "Formato não aceito: envie PDF ou imagem (JPG, PNG, GIF, WEBP, TIFF).";
        }
        if ($tmpPath === "" || !is_file($tmpPath)) {
            return "O arquivo temporário do envio não foi encontrado.";
        }
        $inicio = strval(file_get_contents($tmpPath, false, null, 0, 16));
        $detectado = "";
        if (strncmp($inicio, "%PDF-", 5) === 0) {
            $detectado = "application/pdf";
        } elseif (strncmp($inicio, "\xFF\xD8\xFF", 3) === 0) {
            $detectado = "image/jpeg";
        } elseif (strncmp($inicio, "\x89PNG\r\n\x1A\n", 8) === 0) {
            $detectado = "image/png";
        } elseif (strncmp($inicio, "GIF87a", 6) === 0 || strncmp($inicio, "GIF89a", 6) === 0) {
            $detectado = "image/gif";
        } elseif (strncmp($inicio, "RIFF", 4) === 0 && substr($inicio, 8, 4) === "WEBP") {
            $detectado = "image/webp";
        } elseif (strncmp($inicio, "II*\0", 4) === 0 || strncmp($inicio, "MM\0*", 4) === 0) {
            $detectado = "image/tiff";
        }
        if ($detectado === "") {
            return "Formato não aceito: o conteúdo do arquivo não é PDF nem imagem (JPG, PNG, GIF, WEBP, TIFF).";
        }
        if ($detectado !== $formatos[$extensao]) {
            return "O conteúdo do arquivo (" . $detectado . ") não corresponde à extensão ." . $extensao . ".";
        }
        return "";
    }

    // Page Load event
    public function pageLoad()
    {
        //Log("Page Load");
    }

    // Page Unload event
    public function pageUnload()
    {
        //Log("Page Unload");
    }

    // Page Render event
    public function pageRender()
    {
        //Log("Page Render");
    }
}
