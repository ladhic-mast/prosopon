<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class Cadastros
{
    use MessagesTrait;

    // Page ID
    public $PageID = "custom";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'cadastros.php';

    // Page object name
    public $PageObjName = "Cadastros";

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

    // Current tab
    public $Tab = "";

    // Search keyword
    public $SearchQuery = "";

    // Order
    public $Order = "";
    public $OrderDir = "asc";

    // Page number
    public $PageNo = 1;

    // Total rows
    public $TotalRows = 0;

    // List rows
    public $Rows = [];

    // Detail record
    public $DetailId = 0;
    public $Detail = null;
    public $DetailProcessos = [];

    // Groups
    public $Groups = [
        "principal" => "Tabelas principais",
        "apoio" => "Tabelas de apoio e segurança",
    ];

    // Entities
    public $Entities = [
        "ata" => [
            "table" => "p_be_ata",
            "caption" => "Atas",
            "singular" => "ata",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_ata",
            "key" => "IDnumeroAta",
            "urlkey" => "numeroAta",
            "from" => "`p_be_ata`",
            "columns" => [
                "numeroAta" => ["label" => "Nº da ata", "sql" => "`p_be_ata`.`numeroAta`", "searchable" => true, "sortable" => true],
                "dtAta" => ["label" => "Data", "sql" => "`p_be_ata`.`dtAta`", "searchable" => false, "sortable" => true, "format" => "date"],
                "arquivoZenith" => ["label" => "Arquivo no Zenith", "sql" => "`p_be_ata`.`arquivoZenith`", "searchable" => true, "sortable" => true],
                "processos" => ["label" => "Processos", "sql" => "(SELECT COUNT(DISTINCT `b`.`IDnumeroProcesso`) FROM `p_be_beneficio` `b` WHERE `b`.`IDnumeroAta` = `p_be_ata`.`IDnumeroAta`)", "searchable" => false, "sortable" => true],
                "anexos" => ["label" => "Anexos PDF", "sql" => "(SELECT COUNT(*) FROM `p_ge_anexo` `ax` WHERE `ax`.`IDnumeroAta` = `p_be_ata`.`IDnumeroAta`)", "searchable" => false, "sortable" => true],
            ],
            "order" => ["numeroAta", "desc"],
        ],
        "processo" => [
            "table" => "p_be_processo",
            "caption" => "Processos",
            "singular" => "processo",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo",
            "key" => "IDnumeroProcesso",
            "from" => "`p_be_processo` LEFT JOIN `p_be_processo` `pai` ON `pai`.`IDnumeroProcesso` = `p_be_processo`.`idProcessoPai`",
            "columns" => [
                "numeroProcesso" => ["label" => "Nº do processo", "sql" => "`p_be_processo`.`numeroProcesso`", "searchable" => true, "sortable" => true],
                "processoPai" => ["label" => "Processo pai", "sql" => "IFNULL(`pai`.`numeroProcesso`, `p_be_processo`.`idProcessoPai`)", "searchable" => false, "sortable" => true],
                "anexos" => ["label" => "Anexos PDF", "sql" => "(SELECT COUNT(*) FROM `p_ge_anexo` `ax` WHERE `ax`.`IDnumeroProcesso` = `p_be_processo`.`IDnumeroProcesso`)", "searchable" => false, "sortable" => true],
            ],
            "order" => ["numeroProcesso", "asc"],
        ],
        "regiao" => [
            "table" => "p_be_regiao_continente",
            "caption" => "Regiões/continentes",
            "singular" => "região/continente",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_regiao_continente",
            "key" => "idRegiaoContinente",
            "from" => "`p_be_regiao_continente`",
            "columns" => [
                "regiaoContinente" => ["label" => "Região/continente", "sql" => "`p_be_regiao_continente`.`regiaoContinente`", "searchable" => true, "sortable" => true],
                "localidades" => ["label" => "Localidades", "sql" => "(SELECT COUNT(*) FROM `p_be_localidade_tree` `lt` WHERE `lt`.`idRegiaoContinente` = `p_be_regiao_continente`.`idRegiaoContinente`)", "searchable" => false, "sortable" => true],
            ],
            "order" => ["regiaoContinente", "asc"],
        ],
        "pessoa" => [
            "table" => "p_pe_pessoa",
            "caption" => "Pessoas",
            "singular" => "pessoa",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_pessoa",
            "key" => "idPessoa",
            "from" => "`p_pe_pessoa` LEFT JOIN `p_pe_area_conhecimento` `ac` ON `ac`.`idAreaCon` = `p_pe_pessoa`.`idAreaCon`",
            "columns" => [
                "nmPessoa" => ["label" => "Nome", "sql" => "`p_pe_pessoa`.`nmPessoa`", "searchable" => true, "sortable" => true],
                "nmReduzido" => ["label" => "Nome reduzido", "sql" => "`p_pe_pessoa`.`nmReduzido`", "searchable" => true, "sortable" => true],
                "sexo" => ["label" => "Sexo", "sql" => "`p_pe_pessoa`.`sexo`", "searchable" => false, "sortable" => true],
                "areaConhecimento" => ["label" => "Área de conhecimento", "sql" => "`ac`.`areaConhecimento`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["nmPessoa", "asc"],
        ],
        "instit" => [
            "table" => "p_in_instituicao_tree",
            "caption" => "Instituições",
            "singular" => "instituição",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_instituicao_tree",
            "key" => "idInstit",
            "from" => "`p_in_instituicao_tree` LEFT JOIN `p_in_instituicao_tree` `pai` ON `pai`.`idInstit` = `p_in_instituicao_tree`.`idPai`",
            "columns" => [
                "nmInstit" => ["label" => "Instituição", "sql" => "`p_in_instituicao_tree`.`nmInstit`", "searchable" => true, "sortable" => true],
                "nmRelacionado" => ["label" => "Nome relacionado", "sql" => "`p_in_instituicao_tree`.`nmRelacionado`", "searchable" => true, "sortable" => true],
                "nivel" => ["label" => "Nível", "sql" => "`p_in_instituicao_tree`.`nivel`", "searchable" => false, "sortable" => true],
                "instPai" => ["label" => "Instituição pai", "sql" => "`pai`.`nmInstit`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["nmInstit", "asc"],
        ],
        "localidade" => [
            "table" => "p_be_localidade_tree",
            "caption" => "Localidades",
            "singular" => "localidade",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_tree",
            "key" => "id",
            "from" => "`p_be_localidade_tree` LEFT JOIN `p_be_regiao_continente` `rc` ON `rc`.`idRegiaoContinente` = `p_be_localidade_tree`.`idRegiaoContinente`",
            "columns" => [
                "nmLocal" => ["label" => "Localidade", "sql" => "`p_be_localidade_tree`.`nmLocal`", "searchable" => true, "sortable" => true],
                "nivel" => ["label" => "Nível", "sql" => "`p_be_localidade_tree`.`nivel`", "searchable" => false, "sortable" => true],
                "regiaoContinente" => ["label" => "Região/continente", "sql" => "`rc`.`regiaoContinente`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["nmLocal", "asc"],
        ],
        "beneficio" => [
            "table" => "p_be_beneficio",
            "caption" => "Benefícios",
            "singular" => "benefício",
            "group" => "principal",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_beneficio",
            "key" => "idGeral",
            "from" => "`p_be_beneficio` LEFT JOIN `p_be_ata` `a` ON `a`.`IDnumeroAta` = `p_be_beneficio`.`IDnumeroAta` LEFT JOIN `p_be_processo` `pr` ON `pr`.`IDnumeroProcesso` = `p_be_beneficio`.`IDnumeroProcesso` LEFT JOIN `p_be_comissao_padrao` `cp` ON `cp`.`idComissaoPadrao` = `p_be_beneficio`.`IDcomissao`",
            "columns" => [
                "ano" => ["label" => "Ano", "sql" => "`p_be_beneficio`.`ano`", "searchable" => true, "sortable" => true],
                "seqAno" => ["label" => "Seq. ano", "sql" => "`p_be_beneficio`.`seqAno`", "searchable" => false, "sortable" => true],
                "numeroAta" => ["label" => "Ata", "sql" => "`a`.`numeroAta`", "searchable" => true, "sortable" => true],
                "numeroProcesso" => ["label" => "Processo", "sql" => "`pr`.`numeroProcesso`", "searchable" => true, "sortable" => true],
                "comissaoPadrao" => ["label" => "Comissão", "sql" => "`cp`.`comissaoPadrao`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["ano", "desc"],
        ],
        "comissao" => [
            "table" => "p_be_comissao_padrao",
            "caption" => "Comissões padrão",
            "singular" => "comissão padrão",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_comissao_padrao",
            "key" => "idComissaoPadrao",
            "from" => "`p_be_comissao_padrao`",
            "columns" => [
                "comissaoPadrao" => ["label" => "Comissão padrão", "sql" => "`p_be_comissao_padrao`.`comissaoPadrao`", "searchable" => true, "sortable" => true],
                "idAreaCon" => ["label" => "Área de conhecimento", "sql" => "`p_be_comissao_padrao`.`idAreaCon`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["comissaoPadrao", "asc"],
        ],
        "atributo" => [
            "table" => "p_at_atributo",
            "caption" => "Outros atributos",
            "singular" => "atributo",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_at_atributo",
            "key" => "idAtributo",
            "from" => "`p_at_atributo`",
            "columns" => [
                "nmAtributo" => ["label" => "Atributo", "sql" => "`p_at_atributo`.`nmAtributo`", "searchable" => true, "sortable" => true],
                "vlAtributo" => ["label" => "Valor", "sql" => "`p_at_atributo`.`vlAtributo`", "searchable" => true, "sortable" => true],
                "idSuperior" => ["label" => "Atributo superior", "sql" => "`p_at_atributo`.`idSuperior`", "searchable" => false, "sortable" => true],
            ],
            "order" => ["nmAtributo", "asc"],
        ],
        "area" => [
            "table" => "p_pe_area_conhecimento",
            "caption" => "Áreas de conhecimento",
            "singular" => "área de conhecimento",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_area_conhecimento",
            "key" => "idAreaCon",
            "from" => "`p_pe_area_conhecimento`",
            "columns" => [
                "areaConhecimento" => ["label" => "Área de conhecimento", "sql" => "`p_pe_area_conhecimento`.`areaConhecimento`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["areaConhecimento", "asc"],
        ],
        "superada" => [
            "table" => "p_in_superada",
            "caption" => "Instituições superadas",
            "singular" => "instituição superada",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_superada",
            "key" => "idSup",
            "from" => "`p_in_superada`",
            "columns" => [
                "idFica" => ["label" => "Instituição que fica", "sql" => "`p_in_superada`.`idFica`", "searchable" => false, "sortable" => true],
                "nmSai" => ["label" => "Instituição que sai", "sql" => "`p_in_superada`.`nmSai`", "searchable" => true, "sortable" => true],
                "idSai" => ["label" => "Código que sai", "sql" => "`p_in_superada`.`idSai`", "searchable" => false, "sortable" => true],
                "por" => ["label" => "Por", "sql" => "`p_in_superada`.`por`", "searchable" => true, "sortable" => true],
                "quando" => ["label" => "Quando", "sql" => "`p_in_superada`.`quando`", "searchable" => false, "sortable" => true],
            ],
            "order" => ["idSup", "desc"],
        ],
        "revertido" => [
            "table" => "p_pe_superado_revertido",
            "caption" => "Pessoas superadas revertidas",
            "singular" => "pessoa superada revertida",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_superado_revertido",
            "key" => "idRevertido",
            "from" => "`p_pe_superado_revertido`",
            "columns" => [
                "idSuperado" => ["label" => "Pessoa superada", "sql" => "`p_pe_superado_revertido`.`idSuperado`", "searchable" => false, "sortable" => true],
                "idPessoa" => ["label" => "Pessoa", "sql" => "`p_pe_superado_revertido`.`idPessoa`", "searchable" => false, "sortable" => true],
                "nmPessoaOri" => ["label" => "Nome original", "sql" => "`p_pe_superado_revertido`.`nmPessoaOri`", "searchable" => true, "sortable" => true],
                "por" => ["label" => "Por", "sql" => "`p_pe_superado_revertido`.`por`", "searchable" => true, "sortable" => true],
                "quando" => ["label" => "Quando", "sql" => "`p_pe_superado_revertido`.`quando`", "searchable" => false, "sortable" => true],
            ],
            "order" => ["idRevertido", "desc"],
        ],
        "lattesval" => [
            "table" => "p_pe_lattes_validado",
            "caption" => "Lattes validado",
            "singular" => "validação Lattes",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_lattes_validado",
            "key" => "idPessoa",
            "from" => "`p_pe_lattes_validado`",
            "columns" => [
                "lattesOK" => ["label" => "Validado", "sql" => "`p_pe_lattes_validado`.`lattesOK`", "searchable" => false, "sortable" => true],
                "idLattes16" => ["label" => "ID Lattes", "sql" => "`p_pe_lattes_validado`.`idLattes16`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["idLattes16", "asc"],
        ],
        "planilha" => [
            "table" => "p_ex_planilha",
            "caption" => "Planilhão",
            "singular" => "registro do planilhão",
            "group" => "apoio",
            "writable" => false,
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ex_planilha",
            "key" => "idGeral",
            "from" => "`p_ex_planilha`",
            "columns" => [
                "ano" => ["label" => "Ano", "sql" => "`p_ex_planilha`.`ano`", "searchable" => true, "sortable" => true],
                "seqAno" => ["label" => "Seq. ano", "sql" => "`p_ex_planilha`.`seqAno`", "searchable" => false, "sortable" => true],
                "numeroAta" => ["label" => "Ata", "sql" => "`p_ex_planilha`.`numeroAta`", "searchable" => true, "sortable" => true],
                "numeroProcesso" => ["label" => "Processo", "sql" => "`p_ex_planilha`.`numeroProcesso`", "searchable" => true, "sortable" => true],
                "nomeBenefPF" => ["label" => "Beneficiário", "sql" => "`p_ex_planilha`.`nomeBenefPF`", "searchable" => true, "sortable" => true],
                "benefTipo" => ["label" => "Tipo de benefício", "sql" => "`p_ex_planilha`.`benefTipo`", "searchable" => true, "sortable" => true],
            ],
            "order" => ["idGeral", "desc"],
        ],
        "usuario" => [
            "table" => "p_ge_usuario",
            "caption" => "Usuários",
            "singular" => "usuário",
            "group" => "apoio",
            "priv" => "{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_usuario",
            "key" => "idUsuario",
            "from" => "`p_ge_usuario`",
            "columns" => [
                "nmUsuario" => ["label" => "Nome", "sql" => "`p_ge_usuario`.`nmUsuario`", "searchable" => true, "sortable" => true],
                "email" => ["label" => "E-mail", "sql" => "`p_ge_usuario`.`email`", "searchable" => true, "sortable" => true],
                "userlevel" => ["label" => "Nível", "sql" => "`p_ge_usuario`.`userlevel`", "searchable" => false, "sortable" => true, "format" => "userlevel"],
            ],
            "order" => ["nmUsuario", "asc"],
        ],
    ];

    // Page heading
    public function pageHeading()
    {
        global $Language;
        if ($this->Heading != "") {
            return $this->Heading;
        }
        if (method_exists($this, "tableCaption")) {
            return $this->tableCaption();
        }
        return "";
    }

    // Page subheading
    public function pageSubheading()
    {
        global $Language;
        if ($this->Subheading != "") {
            return $this->Subheading;
        }
        return "";
    }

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
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'cadastros.php');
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

    // Is lookup
    public function isLookup()
    {
        return SameText(Route(0), Config("API_LOOKUP_ACTION"));
    }

    // Is AutoFill
    public function isAutoFill()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autofill");
    }

    // Is AutoSuggest
    public function isAutoSuggest()
    {
        return $this->isLookup() && SameText(Post("ajax"), "autosuggest");
    }

    // Is modal lookup
    public function isModalLookup()
    {
        return $this->isLookup() && SameText(Post("ajax"), "modal");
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

        // Export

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

        // Set up Cadastros
        $this->setupCadastros();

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
        $Breadcrumb->add("custom", "cadastros", CurrentUrl(), "", "cadastros", true);
        $this->Heading = $Language->TablePhrase("cadastros", "TblCaption");
    }

    // Allowed entities
    public function allowedEntities()
    {
        $list = [];
        foreach ($this->Entities as $key => $entity) {
            if (AllowListMenu($entity["priv"])) {
                $list[] = $key;
            }
        }
        return $list;
    }

    // Check writable
    public function isWritable($key)
    {
        return isset($this->Entities[$key]) && ($this->Entities[$key]["writable"] ?? true);
    }

    // Check add
    public function canAdd($key)
    {
        return $this->isWritable($key) && Security()->allowAdd($this->Entities[$key]["priv"]);
    }

    // Check edit
    public function canEdit($key)
    {
        return $this->isWritable($key) && Security()->allowEdit($this->Entities[$key]["priv"]);
    }

    // Check delete
    public function canDelete($key)
    {
        if (!$this->isWritable($key)) {
            return false;
        }
        $security = Security();
        $priv = 0;
        if ($security->isLoggedIn()) {
            foreach ($security->UserLevelID as $userLevelID) {
                $priv |= $security->getUserLevelPrivEx($this->Entities[$key]["priv"], $userLevelID);
            }
        } else {
            $priv = $security->getUserLevelPrivEx($this->Entities[$key]["priv"], -2);
        }
        return ($priv & ALLOW_DELETE);
    }

    // Build order SQL
    public function buildOrderSql($key, $order = "", $dir = "asc")
    {
        if (!isset($this->Entities[$key])) {
            return "";
        }
        $entity = $this->Entities[$key];
        $columns = $entity["columns"];
        if ($order == "" || ($order != $entity["key"] && (!isset($columns[$order]) || empty($columns[$order]["sortable"])))) {
            $order = $entity["order"][0];
            $dir = $entity["order"][1];
        }
        $dir = SameText($dir, "desc") ? "DESC" : "ASC";
        $orderSql = $order == $entity["key"] ? "`" . $entity["table"] . "`.`" . $entity["key"] . "`" : $columns[$order]["sql"];
        return " ORDER BY " . $orderSql . " " . $dir;
    }

    // Build where SQL
    protected function buildWhereSql($key, $q = "")
    {
        if (!isset($this->Entities[$key]) || $q === "") {
            return "";
        }
        $like = QuotedValue("%" . $q . "%", DATATYPE_STRING);
        $conds = [];
        foreach ($this->Entities[$key]["columns"] as $column) {
            if (!empty($column["searchable"])) {
                $conds[] = $column["sql"] . " LIKE " . $like;
            }
        }
        return $conds ? " WHERE (" . implode(" OR ", $conds) . ")" : "";
    }

    // Build count SQL
    public function buildCountSql($key, $q = "")
    {
        if (!isset($this->Entities[$key])) {
            return "";
        }
        return "SELECT COUNT(*) FROM " . $this->Entities[$key]["from"] . $this->buildWhereSql($key, $q);
    }

    // Build list SQL
    public function buildListSql($key, $q = "", $order = "", $dir = "asc", $offset = 0, $limit = 25)
    {
        if (!isset($this->Entities[$key])) {
            return "";
        }
        $entity = $this->Entities[$key];
        $select = ["`" . $entity["table"] . "`.`" . $entity["key"] . "` AS `" . $entity["key"] . "`"];
        foreach ($entity["columns"] as $name => $column) {
            $select[] = $column["sql"] . " AS `" . $name . "`";
        }
        return "SELECT " . implode(", ", $select) . " FROM " . $entity["from"] . $this->buildWhereSql($key, $q) . $this->buildOrderSql($key, $order, $dir) . " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    }

    // Build detail SQL
    public function buildDetailSql($key, $id)
    {
        if (!isset($this->Entities[$key])) {
            return "";
        }
        $entity = $this->Entities[$key];
        $select = ["`" . $entity["table"] . "`.`" . $entity["key"] . "` AS `" . $entity["key"] . "`"];
        foreach ($entity["columns"] as $name => $column) {
            $select[] = $column["sql"] . " AS `" . $name . "`";
        }
        return "SELECT " . implode(", ", $select) . " FROM " . $entity["from"] . " WHERE `" . $entity["table"] . "`.`" . $entity["key"] . "` = " . intval($id);
    }

    // Build ata processes SQL
    public function buildAtaProcessosSql($id)
    {
        return "SELECT DISTINCT `pr`.`numeroProcesso` FROM `p_be_beneficio` `b` INNER JOIN `p_be_processo` `pr` ON `pr`.`IDnumeroProcesso` = `b`.`IDnumeroProcesso` WHERE `b`.`IDnumeroAta` = " . intval($id) . " ORDER BY `pr`.`numeroProcesso` LIMIT 50";
    }

    // Set up Cadastros
    protected function setupCadastros()
    {
        $allowed = $this->allowedEntities();
        if (count($allowed) == 0) {
            return;
        }
        $tab = strval(Get("t"));
        $this->Tab = in_array($tab, $allowed) ? $tab : $allowed[0];
        $this->SearchQuery = strval(Get("q"));
        $this->Order = strval(Get("o"));
        $this->OrderDir = SameText(Get("d"), "desc") ? "desc" : "asc";
        $this->PageNo = max(1, intval(Get("p")));
        $this->DetailId = intval(Get("ver"));
        $this->TotalRows = intval(ExecuteScalar($this->buildCountSql($this->Tab, $this->SearchQuery)));
        $maxPage = max(1, intval(ceil($this->TotalRows / $this->PageSize)));
        if ($this->PageNo > $maxPage) {
            $this->PageNo = $maxPage;
        }
        $this->Rows = ExecuteRows($this->buildListSql($this->Tab, $this->SearchQuery, $this->Order, $this->OrderDir, ($this->PageNo - 1) * $this->PageSize, $this->PageSize));
        if ($this->DetailId > 0) {
            $rows = ExecuteRows($this->buildDetailSql($this->Tab, $this->DetailId));
            $this->Detail = count($rows) > 0 ? $rows[0] : null;
            if ($this->Detail !== null && $this->Tab == "ata") {
                $this->DetailProcessos = ExecuteRows($this->buildAtaProcessosSql($this->DetailId));
            }
        }
    }

    // Page URL with parameters
    public function cadastrosUrl($params = [])
    {
        $query = [];
        foreach ($params as $name => $value) {
            if ($value !== "" && $value !== null) {
                $query[] = urlencode($name) . "=" . urlencode(strval($value));
            }
        }
        return GetUrl("cadastros") . ($query ? "?" . implode("&", $query) : "");
    }

    // Tab URL
    public function tabUrl($key)
    {
        return $this->cadastrosUrl(["t" => $key]);
    }

    // Sort URL
    public function sortUrl($column)
    {
        $dir = ($this->Order == $column && $this->OrderDir == "asc") ? "desc" : "asc";
        return $this->cadastrosUrl(["t" => $this->Tab, "q" => $this->SearchQuery, "o" => $column, "d" => $dir]);
    }

    // Page URL
    public function pageLink($pageNo)
    {
        return $this->cadastrosUrl(["t" => $this->Tab, "q" => $this->SearchQuery, "o" => $this->Order, "d" => $this->OrderDir, "p" => $pageNo]);
    }

    // Detail URL
    public function detailUrl($id)
    {
        return $this->cadastrosUrl(["t" => $this->Tab, "q" => $this->SearchQuery, "o" => $this->Order, "d" => $this->OrderDir, "p" => $this->PageNo, "ver" => $id]);
    }

    // Add URL
    public function addUrl($key)
    {
        return GetUrl($this->routeName($key, "add"));
    }

    // Route name
    protected function routeName($key, $action)
    {
        $names = [
            "ata" => "pbeata",
            "processo" => "pbeprocesso",
            "regiao" => "pberegiaocontinente",
            "pessoa" => "ppepessoa",
            "instit" => "pininstituicaotree",
            "localidade" => "pbelocalidadetree",
            "beneficio" => "pbebeneficio",
            "comissao" => "pbecomissaopadrao",
            "atributo" => "patatributo",
            "area" => "ppeareaconhecimento",
            "superada" => "pinsuperada",
            "revertido" => "ppesuperadorevertido",
            "lattesval" => "ppelattesvalidado",
            "planilha" => "pexplanilha",
            "usuario" => "pgeusuario",
        ];
        return isset($names[$key]) ? $names[$key] . $action : "";
    }

    // Edit URL
    public function editUrl($key, $row)
    {
        return GetUrl($this->routeName($key, "edit") . "/" . $this->urlKeyValue($key, $row));
    }

    // Delete URL
    public function deleteUrl($key, $row)
    {
        return GetUrl($this->routeName($key, "delete") . "/" . $this->urlKeyValue($key, $row));
    }

    // Allowed entities by group
    public function groupedEntities()
    {
        $groups = [];
        foreach ($this->allowedEntities() as $key) {
            $group = $this->Entities[$key]["group"] ?? "principal";
            $groups[$group][] = $key;
        }
        return $groups;
    }

    // URL key value
    public function urlKeyValue($key, $row)
    {
        $field = $this->Entities[$key]["urlkey"] ?? $this->Entities[$key]["key"];
        return intval($row[$field] ?? 0);
    }

    // Format value
    public function formatValue($key, $column, $value)
    {
        $format = $this->Entities[$key]["columns"][$column]["format"] ?? "";
        if ($format == "date") {
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', strval($value), $matches)) {
                return $matches[3] . "/" . $matches[2] . "/" . $matches[1];
            }
            return strval($value);
        }
        if ($format == "userlevel") {
            $levels = [-1 => "Administrador", 0 => "Default", 1 => "Edita", 2 => "Consulta"];
            return $levels[intval($value)] ?? strval($value);
        }
        return strval($value);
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
