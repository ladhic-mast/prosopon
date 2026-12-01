<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Gestao de biografias (editar as existentes e inserir novas)
 */
class BiografiasAdmin
{
    use MessagesTrait;

    // Page ID
    public $PageID = "custom";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'biografias_admin.php';

    // Page object name
    public $PageObjName = "BiografiasAdmin";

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

    // Pasta dos arquivos de biografia
    public $DirBiografias = "";

    // Limite de tamanho do PDF (bytes)
    public $MaxBytes = 52428800;

    // Filtro de nome
    public $SearchQuery = "";

    // Pessoa escolhida para envio
    public $PessoaSelecionada = 0;

    // Linhas da listagem
    public $Rows = [];

    // Total de linhas
    public $TotalRows = 0;

    // Page name
    public function pageName()
    {
        return CurrentPageName();
    }

    // Page URL
    public function pageUrl($withArgs = true)
    {
        $url = GetUrl("biografiasadmin");
        if ($withArgs) {
            $url = $this->addUrlArgs($url);
        }
        return $url;
    }

    // Add URL args
    protected function addUrlArgs($url)
    {
        $params = [];
        if ($this->SearchQuery != "") {
            $params[] = "q=" . urlencode($this->SearchQuery);
        }
        if (count($params) > 0) {
            $url .= (strpos($url, "?") === false ? "?" : "&") . implode("&", $params);
        }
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
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'biografias_admin.php');
        }

        // Start timer
        $DebugTimer = Container("timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] = $GLOBALS["Conn"] ?? GetConnection();

        // User table object
        $UserTable = Container("usertable");

        // Pasta das biografias
        $this->DirBiografias = ServerMapPath("files");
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

        // Set up biografias
        $this->setupBiografias();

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
        }
        return;
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("custom", "biografias_admin", $url, "", "biografias_admin", true);
        $this->Heading = "Biografias";
    }

    // Pode gerenciar biografias
    public function canManage()
    {
        return IsLoggedIn() && (IsAdmin() || Security()->allowEdit(CurrentProjectID() . 'p_pe_v_biografia'));
    }

    // Nome do arquivo seguro para a biografia
    protected function nomeArquivo($idPessoa, $nomeOriginal)
    {
        $base = preg_replace('/[^A-Za-z0-9 _.-]/', '', pathinfo($nomeOriginal, PATHINFO_FILENAME));
        $base = trim(preg_replace('/\s+/', ' ', $base));
        if ($base == "") {
            $base = "biografia_" . intval($idPessoa);
        }
        return $base . ".pdf";
    }

    // Grava ou substitui a biografia de uma pessoa
    protected function salvarBiografia()
    {
        $idPessoa = intval(Post("idPessoa"));
        if ($idPessoa <= 0) {
            $this->setFailureMessage("Escolha a pessoa da biografia.");
            return;
        }
        $arquivo = $_FILES["arquivoBio"] ?? null;
        if (!is_array($arquivo) || intval($arquivo["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $this->setFailureMessage("Escolha o arquivo PDF da biografia.");
            return;
        }
        if (intval($arquivo["size"]) > $this->MaxBytes) {
            $this->setFailureMessage("O arquivo excede o limite de " . number_format($this->MaxBytes / 1048576, 0, ",", ".") . " MB.");
            return;
        }
        $extensao = strtolower(pathinfo(strval($arquivo["name"]), PATHINFO_EXTENSION));
        if ($extensao != "pdf") {
            $this->setFailureMessage("A biografia deve ser um arquivo PDF.");
            return;
        }
        if (!is_dir($this->DirBiografias) || !is_writable($this->DirBiografias)) {
            $this->setFailureMessage("A pasta de arquivos não está disponível para gravação.");
            return;
        }
        $nomeArquivo = $this->nomeArquivo($idPessoa, strval($arquivo["name"]));
        $destino = $this->DirBiografias . DIRECTORY_SEPARATOR . $nomeArquivo;
        $temporario = $this->DirBiografias . DIRECTORY_SEPARATOR . ".bio-" . bin2hex(random_bytes(8)) . ".tmp";
        if (!move_uploaded_file(strval($arquivo["tmp_name"]), $temporario)) {
            $this->setFailureMessage("Não foi possível gravar o arquivo em " . $this->DirBiografias . ".");
            return;
        }
        @chmod($temporario, 0640);
        if (!@rename($temporario, $destino)) {
            @unlink($temporario);
            $this->setFailureMessage("Não foi possível renomear o arquivo para " . $nomeArquivo . ".");
            return;
        }
        $conn = Conn();
        try {
            $existe = intval(ExecuteScalar("select count(*) from p_pe_biografia where idPessoa = " . $idPessoa)) > 0;
            if ($existe) {
                $conn->executeStatement(
                    "UPDATE `p_pe_biografia` SET `arquivoBio` = ? WHERE `idPessoa` = ?",
                    [$nomeArquivo, $idPessoa],
                    [ParameterType::STRING, ParameterType::INTEGER]
                );
            } else {
                $conn->executeStatement(
                    "INSERT INTO `p_pe_biografia` (`idPessoa`, `arquivoBio`) VALUES (?, ?)",
                    [$idPessoa, $nomeArquivo],
                    [ParameterType::INTEGER, ParameterType::STRING]
                );
            }
        } catch (\Throwable $e) {
            @unlink($destino);
            $this->setFailureMessage("Não foi possível registrar a biografia no banco de dados. O arquivo foi descartado.");
            return;
        }
        $this->setSuccessMessage("Biografia de " . HtmlEncode($this->nomePessoa($idPessoa)) . " gravada em " . HtmlEncode($nomeArquivo) . ".");
    }

    // Remove o vinculo da biografia (mantem o arquivo)
    protected function removerBiografia()
    {
        $idPessoa = intval(Post("idPessoaRemover"));
        if ($idPessoa <= 0) {
            $this->setFailureMessage("Escolha a pessoa da biografia.");
            return;
        }
        try {
            Conn()->executeStatement("DELETE FROM `p_pe_biografia` WHERE `idPessoa` = ?", [$idPessoa], [ParameterType::INTEGER]);
        } catch (\Throwable $e) {
            $this->setFailureMessage("Não foi possível remover o vínculo da biografia.");
            return;
        }
        $this->setSuccessMessage("Vínculo da biografia de " . HtmlEncode($this->nomePessoa($idPessoa)) . " removido. O arquivo permanece na pasta files.");
    }

    // Nome da pessoa
    public function nomePessoa($idPessoa)
    {
        return strval(ExecuteScalar("select nmPessoa from p_pe_pessoa where idPessoa = " . intval($idPessoa)));
    }

    // Set up biografias
    protected function setupBiografias()
    {
        if (!$this->canManage()) {
            $this->setFailureMessage("Você não tem permissão para gerenciar biografias.");
            $this->terminate($this->pageUrl(false));
            return;
        }
        if (IsPost()) {
            $acao = strval(Post("acao"));
            if ($acao == "salvar") {
                $this->salvarBiografia();
            } elseif ($acao == "remover") {
                $this->removerBiografia();
            }
            $this->terminate($this->pageUrl(false));
            return;
        }
        $this->SearchQuery = trim(strval(Get("q")));
        $this->PessoaSelecionada = intval(Get("pessoa"));
        $this->carregarLinhas();
    }

    // Carrega as pessoas com e sem biografia
    protected function carregarLinhas()
    {
        $where = "";
        if ($this->SearchQuery != "") {
            $like = QuotedValue("%" . $this->SearchQuery . "%", DATATYPE_STRING);
            $where = " where p.nmPessoa like " . $like;
        }
        $sql = "select p.idPessoa, p.nmPessoa, b.arquivoBio from p_pe_pessoa p left join p_pe_biografia b on b.idPessoa = p.idPessoa" . $where . " order by p.nmPessoa limit 200";
        try {
            $this->Rows = ExecuteRows($sql);
        } catch (\Throwable $e) {
            $this->Rows = [];
        }
        $this->TotalRows = count($this->Rows);
    }

    // Page Load event
    public function pageLoad()
    {
        // Enter your code here
    }

    // Page Unload event
    public function pageUnload()
    {
        // Enter your code here
    }
}
