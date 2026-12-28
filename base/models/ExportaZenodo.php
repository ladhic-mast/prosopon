<?php

namespace PHPMaker2022\prosoponFNew;

// Fonte unica da geracao do pacote (a mesma usada pelo script de linha de comando)
require_once __DIR__ . '/../../docs/banco/PacoteZenodo.php';

/**
 * Page class: geracao do pacote de dados para deposito no Zenodo (somente administrador).
 */
class ExportaZenodo
{
    use MessagesTrait;

    // Page ID
    public $PageID = "custom";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'exportazenodo.php';

    // Page object name
    public $PageObjName = "ExportaZenodo";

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

    // Resumo do ultimo pacote gerado
    public $Resumo = null;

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
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'exportazenodo.php');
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

        // Global Page Loading event (in userfn*.php)
        Page_Loading();

        // Page Load event
        if (method_exists($this, "pageLoad")) {
            $this->pageLoad();
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Set up ExportaZenodo
        $this->setupExportaZenodo();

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
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $Breadcrumb->add("custom", "exportazenodo", CurrentUrl(), "", "exportazenodo", true);
        $this->Heading = $Language->TablePhrase("exportazenodo", "TblCaption");
    }

    // Set up ExportaZenodo
    protected function setupExportaZenodo()
    {
        // Somente administrador, conferido no servidor
        if (!IsAdmin()) {
            $this->setFailureMessage("Apenas o administrador pode gerar o pacote de dados.");
            $this->terminate("admin");
            return;
        }
        if (IsPost()) {
            $acao = strval(Post("acao"));
            if ($acao == "gerar") {
                $this->gerarPacote();
            } else {
                $this->setFailureMessage("Ação não reconhecida.");
                $this->terminate("exportazenodo");
            }
        }
    }

    // Gera o pacote, cria o zip e envia para download
    protected function gerarPacote()
    {
        $segFile = __DIR__ . '/../src/segredos.php';
        if (!is_file($segFile)) {
            $this->setFailureMessage("Arquivo de credenciais não encontrado.");
            $this->terminate("exportazenodo");
            return;
        }
        $tmp = rtrim(sys_get_temp_dir(), '/') . '/prosopon_zenodo_' . bin2hex(random_bytes(8));
        if (!@mkdir($tmp, 0700, true)) {
            $this->setFailureMessage("Não foi possível criar a pasta temporária.");
            $this->terminate("exportazenodo");
            return;
        }
        try {
            $seg = require $segFile;
            $pacote = new PacoteZenodo("127.0.0.1", "prosopon", strval($seg["db.prosopon.mast.br.pass"]));
            $dados = $pacote->gerar($tmp);
            $problemas = $pacote->verificarPacote($tmp);
            if (count($problemas) > 0) {
                throw new \RuntimeException("Verificação final do pacote falhou: " . implode(" ", $problemas));
            }
            $zip = $tmp . ".zip";
            if (!PacoteZenodo::zipar($tmp, $zip)) {
                throw new \RuntimeException("Não foi possível criar o arquivo .zip.");
            }
            $conteudo = file_get_contents($zip);
            @unlink($zip);
            if ($conteudo === false) {
                throw new \RuntimeException("Não foi possível ler o arquivo .zip.");
            }
        } catch (\Throwable $e) {
            $this->apagarPasta($tmp);
            $this->setFailureMessage("Não foi possível gerar o pacote: " . $e->getMessage());
            $this->terminate("exportazenodo");
            return;
        }
        $this->apagarPasta($tmp);
        $nome = "prosopon-dados-" . $dados["data"] . ".zip";
        AddHeader("Content-Type", "application/zip");
        AddHeader("Content-Disposition", 'attachment; filename="' . $nome . '"');
        AddHeader("Content-Length", strval(strlen($conteudo)));
        AddHeader("X-Content-Type-Options", "nosniff");
        AddHeader("Cache-Control", "no-store");
        Write($conteudo);
        $this->terminate();
    }

    // Apaga a pasta temporaria e o que houver dentro
    protected function apagarPasta($pasta)
    {
        if (!is_dir($pasta)) {
            return;
        }
        foreach (glob(rtrim($pasta, '/') . '/*') as $arquivo) {
            if (is_file($arquivo)) {
                @unlink($arquivo);
            }
        }
        @rmdir($pasta);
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
