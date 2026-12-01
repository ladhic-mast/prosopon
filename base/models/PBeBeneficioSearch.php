<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PBeBeneficioSearch extends PBeBeneficio
{
    use MessagesTrait;

    // Page ID
    public $PageID = "search";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_be_beneficio';

    // Page object name
    public $PageObjName = "PBeBeneficioSearch";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Audit Trail
    public $AuditTrailOnAdd = true;
    public $AuditTrailOnEdit = true;
    public $AuditTrailOnDelete = true;
    public $AuditTrailOnView = false;
    public $AuditTrailOnViewData = false;
    public $AuditTrailOnSearch = false;

    // Page headings
    public $Heading = "";
    public $Subheading = "";
    public $PageHeader;
    public $PageFooter;

    // Page layout
    public $UseLayout = true;

    // Page terminated
    private $terminated = false;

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
        if ($this->TableName) {
            return $Language->phrase($this->PageID);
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
        if ($this->UseTokenInUrl) {
            $url .= "t=" . $this->TableVar . "&"; // Add page token
        }
        return $url;
    }

    // Show Page Header
    public function showPageHeader()
    {
        $header = $this->PageHeader;
        $this->pageDataRendering($header);
        if ($header != "") { // Header exists, display
            echo '<p id="ew-page-header">' . $header . '</p>';
        }
    }

    // Show Page Footer
    public function showPageFooter()
    {
        $footer = $this->PageFooter;
        $this->pageDataRendered($footer);
        if ($footer != "") { // Footer exists, display
            echo '<p id="ew-page-footer">' . $footer . '</p>';
        }
    }

    // Validate page request
    protected function isPageRequest()
    {
        global $CurrentForm;
        if ($this->UseTokenInUrl) {
            if ($CurrentForm) {
                return $this->TableVar == $CurrentForm->getValue("t");
            }
            if (Get("t") !== null) {
                return $this->TableVar == Get("t");
            }
        }
        return true;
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

        // Parent constuctor
        parent::__construct();

        // Table object (p_be_beneficio)
        if (!isset($GLOBALS["p_be_beneficio"]) || get_class($GLOBALS["p_be_beneficio"]) == PROJECT_NAMESPACE . "p_be_beneficio") {
            $GLOBALS["p_be_beneficio"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_be_beneficio');
        }

        // Start timer
        $DebugTimer = Container("timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] = $GLOBALS["Conn"] ?? $this->getConnection();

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
        if ($this->CustomExport && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, Config("EXPORT_CLASSES"))) {
            $content = $this->getContents();
            if ($ExportFileName == "") {
                $ExportFileName = $this->TableVar;
            }
            $class = PROJECT_NAMESPACE . Config("EXPORT_CLASSES." . $this->CustomExport);
            if (class_exists($class)) {
                $tbl = Container("p_be_beneficio");
                $doc = new $class($tbl);
                $doc->Text = @$content;
                if ($this->isExport("email")) {
                    echo $this->exportEmail($doc->Text);
                } else {
                    $doc->export();
                }
                DeleteTempImages(); // Delete temp images
                return;
            }
        }
        if (!IsApi() && method_exists($this, "pageRedirecting")) {
            $this->pageRedirecting($url);
        }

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

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $row = ["url" => GetUrl($url), "modal" => "1"];
                $pageName = GetPageName($url);
                if ($pageName != $this->getListUrl()) { // Not List page
                    $row["caption"] = $this->getModalCaption($pageName);
                    if ($pageName == "pbebeneficioview") {
                        $row["view"] = "1";
                    }
                } else { // List page should not be shown as modal => error
                    $row["error"] = $this->getFailureMessage();
                    $this->clearFailureMessage();
                }
                WriteJson($row);
            } else {
                SaveDebugMessage();
                Redirect(GetUrl($url));
            }
        }
        return; // Return to controller
    }

    // Get records from recordset
    protected function getRecordsFromRecordset($rs, $current = false)
    {
        $rows = [];
        if (is_object($rs)) { // Recordset
            while ($rs && !$rs->EOF) {
                $this->loadRowValues($rs); // Set up DbValue/CurrentValue
                $row = $this->getRecordFromArray($rs->fields);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
                $rs->moveNext();
            }
        } elseif (is_array($rs)) {
            foreach ($rs as $ar) {
                $row = $this->getRecordFromArray($ar);
                if ($current) {
                    return $row;
                } else {
                    $rows[] = $row;
                }
            }
        }
        return $rows;
    }

    // Get record from array
    protected function getRecordFromArray($ar)
    {
        $row = [];
        if (is_array($ar)) {
            foreach ($ar as $fldname => $val) {
                if (array_key_exists($fldname, $this->Fields) && ($this->Fields[$fldname]->Visible || $this->Fields[$fldname]->IsPrimaryKey)) { // Primary key or Visible
                    $fld = &$this->Fields[$fldname];
                    if ($fld->HtmlTag == "FILE") { // Upload field
                        if (EmptyValue($val)) {
                            $row[$fldname] = null;
                        } else {
                            if ($fld->DataType == DATATYPE_BLOB) {
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . $fld->Param . "/" . rawurlencode($this->getRecordKeyValue($ar))));
                                $row[$fldname] = ["type" => ContentType($val), "url" => $url, "name" => $fld->Param . ContentExtension($val)];
                            } elseif (!$fld->UploadMultiple || !ContainsString($val, Config("MULTIPLE_UPLOAD_SEPARATOR"))) { // Single file
                                $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                    "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $val)));
                                $row[$fldname] = ["type" => MimeContentType($val), "url" => $url, "name" => $val];
                            } else { // Multiple files
                                $files = explode(Config("MULTIPLE_UPLOAD_SEPARATOR"), $val);
                                $ar = [];
                                foreach ($files as $file) {
                                    $url = FullUrl(GetApiUrl(Config("API_FILE_ACTION") .
                                        "/" . $fld->TableVar . "/" . Encrypt($fld->physicalUploadPath() . $file)));
                                    if (!EmptyValue($file)) {
                                        $ar[] = ["type" => MimeContentType($file), "url" => $url, "name" => $file];
                                    }
                                }
                                $row[$fldname] = $ar;
                            }
                        }
                    } else {
                        $row[$fldname] = $val;
                    }
                }
            }
        }
        return $row;
    }

    // Get record key value from array
    protected function getRecordKeyValue($ar)
    {
        $key = "";
        if (is_array($ar)) {
            $key .= @$ar['idGeral'];
        }
        return $key;
    }

    /**
     * Hide fields for add/edit
     *
     * @return void
     */
    protected function hideFieldsForAddEdit()
    {
        if ($this->isAdd() || $this->isCopy() || $this->isGridAdd()) {
            $this->idGeral->Visible = false;
        }
    }

    // Lookup data
    public function lookup($ar = null)
    {
        global $Language, $Security;

        // Get lookup object
        $fieldName = $ar["field"] ?? Post("field");
        $lookup = $this->Fields[$fieldName]->Lookup;

        // Get lookup parameters
        $lookupType = $ar["ajax"] ?? Post("ajax", "unknown");
        $pageSize = -1;
        $offset = -1;
        $searchValue = "";
        if (SameText($lookupType, "modal") || SameText($lookupType, "filter")) {
            $searchValue = $ar["q"] ?? Param("q") ?? $ar["sv"] ?? Post("sv", "");
            $pageSize = $ar["n"] ?? Param("n") ?? $ar["recperpage"] ?? Post("recperpage", 10);
        } elseif (SameText($lookupType, "autosuggest")) {
            $searchValue = $ar["q"] ?? Param("q", "");
            $pageSize = $ar["n"] ?? Param("n", -1);
            $pageSize = is_numeric($pageSize) ? (int)$pageSize : -1;
            if ($pageSize <= 0) {
                $pageSize = Config("AUTO_SUGGEST_MAX_ENTRIES");
            }
        }
        $start = $ar["start"] ?? Param("start", -1);
        $start = is_numeric($start) ? (int)$start : -1;
        $page = $ar["page"] ?? Param("page", -1);
        $page = is_numeric($page) ? (int)$page : -1;
        $offset = $start >= 0 ? $start : ($page > 0 && $pageSize > 0 ? ($page - 1) * $pageSize : 0);
        $userSelect = Decrypt($ar["s"] ?? Post("s", ""));
        $userFilter = Decrypt($ar["f"] ?? Post("f", ""));
        $userOrderBy = Decrypt($ar["o"] ?? Post("o", ""));
        $keys = $ar["keys"] ?? Post("keys");
        $lookup->LookupType = $lookupType; // Lookup type
        $lookup->FilterValues = []; // Clear filter values first
        if ($keys !== null) { // Selected records from modal
            if (is_array($keys)) {
                $keys = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $keys);
            }
            $lookup->FilterFields = []; // Skip parent fields if any
            $lookup->FilterValues[] = $keys; // Lookup values
            $pageSize = -1; // Show all records
        } else { // Lookup values
            $lookup->FilterValues[] = $ar["v0"] ?? $ar["lookupValue"] ?? Post("v0", Post("lookupValue", ""));
        }
        $cnt = is_array($lookup->FilterFields) ? count($lookup->FilterFields) : 0;
        for ($i = 1; $i <= $cnt; $i++) {
            $lookup->FilterValues[] = $ar["v" . $i] ?? Post("v" . $i, "");
        }
        $lookup->SearchValue = $searchValue;
        $lookup->PageSize = $pageSize;
        $lookup->Offset = $offset;
        if ($userSelect != "") {
            $lookup->UserSelect = $userSelect;
        }
        if ($userFilter != "") {
            $lookup->UserFilter = $userFilter;
        }
        if ($userOrderBy != "") {
            $lookup->UserOrderBy = $userOrderBy;
        }
        return $lookup->toJson($this, !is_array($ar)); // Use settings from current page
    }
    public $FormClassName = "ew-form ew-search-form";
    public $IsModal = false;
    public $IsMobileOrModal = false;

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $CustomExportType, $ExportFileName, $UserProfile, $Language, $Security, $CurrentForm,
            $SkipHeaderFooter;

        // Is modal
        $this->IsModal = Param("modal") == "1";
        $this->UseLayout = $this->UseLayout && !$this->IsModal;

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param("layout", true));

        // Create form object
        $CurrentForm = new HttpForm();
        $this->CurrentAction = Param("action"); // Set up current action
        $this->idGeral->setVisibility();
        $this->ano->setVisibility();
        $this->seqAno->setVisibility();
        $this->IDnumeroAta->setVisibility();
        $this->pagProcesso->setVisibility();
        $this->IDnumeroProcesso->setVisibility();
        $this->IDnumeroProcessoPai->setVisibility();
        $this->IDcomissao->setVisibility();
        $this->IDsetor->Visible = false;
        $this->IDnomeBenefPF->setVisibility();
        $this->IDinstit_VinculPF->setVisibility();
        $this->IDlocaliz_InstitVinculPF->setVisibility();
        $this->IDinstit_BenefPJ->setVisibility();
        $this->IDlocaliz_Instit_BenefPJ->setVisibility();
        $this->IDnomeSolic->setVisibility();
        $this->IDinstit_VinculSolic->setVisibility();
        $this->IDlocaliz_InstitVinculSolic->setVisibility();
        $this->IDbenefDeliberacaoTipo->setVisibility();
        $this->benefDeliberacaoDescricao->setVisibility();
        $this->IDbenefTipo->setVisibility();
        $this->IDbenefBolsaCategoria->setVisibility();
        $this->IDbenefBolsaNivel->setVisibility();
        $this->IDbenefAuxilioCategoria->setVisibility();
        $this->benefAuxilioNomeEvento->setVisibility();
        $this->benefQuantidade->setVisibility();
        $this->benefValorMensal->setVisibility();
        $this->benefComplMensal->setVisibility();
        $this->benefDuracao->setVisibility();
        $this->IDbenefBolsaMoeda->setVisibility();
        $this->benefBolsaMontante->setVisibility();
        $this->IDbenefAuxilioMoeda->setVisibility();
        $this->benefAuxilioMontante->setVisibility();
        $this->IDnomeOrient->setVisibility();
        $this->IDinstit_VinculOrient->setVisibility();
        $this->IDlocaliz_InstitVinculOrient->setVisibility();
        $this->IDbenefViagemOrigem->setVisibility();
        $this->IDbenefViagemDestino->setVisibility();
        $this->IDbenefViagemTipoTrecho->setVisibility();
        $this->IDbenefViagemPassagemMoeda->setVisibility();
        $this->benefViagemPassagemValor->setVisibility();
        $this->IDinstit_Visitada->setVisibility();
        $this->IDinstitVisitada_local->setVisibility();
        $this->IDinstit_Ministrante->setVisibility();
        $this->IDinstitMinistrante_local->setVisibility();
        $this->hideFieldsForAddEdit();

        // Set lookup cache
        if (!in_array($this->PageID, Config("LOOKUP_CACHE_PAGE_IDS"))) {
            $this->setUseLookupCache(false);
        }

        // Global Page Loading event (in userfn*.php)
        Page_Loading();

        // Page Load event
        if (method_exists($this, "pageLoad")) {
            $this->pageLoad();
        }

        // Set up lookup cache
        $this->setupLookupOptions($this->IDnumeroAta);
        $this->setupLookupOptions($this->IDnumeroProcesso);
        $this->setupLookupOptions($this->IDcomissao);
        $this->setupLookupOptions($this->IDnomeBenefPF);
        $this->setupLookupOptions($this->IDinstit_VinculPF);
        $this->setupLookupOptions($this->IDlocaliz_InstitVinculPF);
        $this->setupLookupOptions($this->IDinstit_BenefPJ);
        $this->setupLookupOptions($this->IDlocaliz_Instit_BenefPJ);
        $this->setupLookupOptions($this->IDnomeSolic);
        $this->setupLookupOptions($this->IDinstit_VinculSolic);
        $this->setupLookupOptions($this->IDlocaliz_InstitVinculSolic);
        $this->setupLookupOptions($this->IDbenefDeliberacaoTipo);
        $this->setupLookupOptions($this->IDbenefTipo);
        $this->setupLookupOptions($this->IDbenefBolsaCategoria);
        $this->setupLookupOptions($this->IDbenefBolsaNivel);
        $this->setupLookupOptions($this->IDbenefAuxilioCategoria);
        $this->setupLookupOptions($this->IDbenefBolsaMoeda);
        $this->setupLookupOptions($this->IDbenefAuxilioMoeda);
        $this->setupLookupOptions($this->IDnomeOrient);
        $this->setupLookupOptions($this->IDinstit_VinculOrient);
        $this->setupLookupOptions($this->IDlocaliz_InstitVinculOrient);
        $this->setupLookupOptions($this->IDbenefViagemOrigem);
        $this->setupLookupOptions($this->IDbenefViagemDestino);
        $this->setupLookupOptions($this->IDbenefViagemTipoTrecho);
        $this->setupLookupOptions($this->IDinstit_Visitada);
        $this->setupLookupOptions($this->IDinstitVisitada_local);
        $this->setupLookupOptions($this->IDinstit_Ministrante);
        $this->setupLookupOptions($this->IDinstitMinistrante_local);

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        if ($this->isPageRequest()) {
            // Get action
            $this->CurrentAction = Post("action");
            if ($this->isSearch()) {
                // Build search string for advanced search, remove blank field
                $this->loadSearchValues(); // Get search values
                if ($this->validateSearch()) {
                    $srchStr = $this->buildAdvancedSearch();
                } else {
                    $srchStr = "";
                }
                if ($srchStr != "") {
                    $srchStr = $this->getUrlParm($srchStr);
                    $srchStr = "pbebeneficiolist" . "?" . $srchStr;
                    $this->terminate($srchStr); // Go to list page
                    return;
                }
            }
        }

        // Restore search settings from Session
        if (!$this->hasInvalidFields()) {
            $this->loadAdvancedSearch();
        }

        // Render row for search
        $this->RowType = ROWTYPE_SEARCH;
        $this->resetAttributes();
        $this->renderRow();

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

    // Build advanced search
    protected function buildAdvancedSearch()
    {
        $srchUrl = "";
        $this->buildSearchUrl($srchUrl, $this->idGeral); // idGeral
        $this->buildSearchUrl($srchUrl, $this->ano); // ano
        $this->buildSearchUrl($srchUrl, $this->seqAno); // seqAno
        $this->buildSearchUrl($srchUrl, $this->IDnumeroAta); // IDnumeroAta
        $this->buildSearchUrl($srchUrl, $this->pagProcesso); // pagProcesso
        $this->buildSearchUrl($srchUrl, $this->IDnumeroProcesso); // IDnumeroProcesso
        $this->buildSearchUrl($srchUrl, $this->IDnumeroProcessoPai); // IDnumeroProcessoPai
        $this->buildSearchUrl($srchUrl, $this->IDcomissao); // IDcomissao
        $this->buildSearchUrl($srchUrl, $this->IDnomeBenefPF); // IDnomeBenefPF
        $this->buildSearchUrl($srchUrl, $this->IDinstit_VinculPF); // IDinstit_VinculPF
        $this->buildSearchUrl($srchUrl, $this->IDlocaliz_InstitVinculPF); // IDlocaliz_InstitVinculPF
        $this->buildSearchUrl($srchUrl, $this->IDinstit_BenefPJ); // IDinstit_BenefPJ
        $this->buildSearchUrl($srchUrl, $this->IDlocaliz_Instit_BenefPJ); // IDlocaliz_Instit_BenefPJ
        $this->buildSearchUrl($srchUrl, $this->IDnomeSolic); // IDnomeSolic
        $this->buildSearchUrl($srchUrl, $this->IDinstit_VinculSolic); // IDinstit_VinculSolic
        $this->buildSearchUrl($srchUrl, $this->IDlocaliz_InstitVinculSolic); // IDlocaliz_InstitVinculSolic
        $this->buildSearchUrl($srchUrl, $this->IDbenefDeliberacaoTipo); // IDbenefDeliberacaoTipo
        $this->buildSearchUrl($srchUrl, $this->benefDeliberacaoDescricao); // benefDeliberacaoDescricao
        $this->buildSearchUrl($srchUrl, $this->IDbenefTipo); // IDbenefTipo
        $this->buildSearchUrl($srchUrl, $this->IDbenefBolsaCategoria); // IDbenefBolsaCategoria
        $this->buildSearchUrl($srchUrl, $this->IDbenefBolsaNivel); // IDbenefBolsaNivel
        $this->buildSearchUrl($srchUrl, $this->IDbenefAuxilioCategoria); // IDbenefAuxilioCategoria
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioNomeEvento); // benefAuxilioNomeEvento
        $this->buildSearchUrl($srchUrl, $this->benefQuantidade); // benefQuantidade
        $this->buildSearchUrl($srchUrl, $this->benefValorMensal); // benefValorMensal
        $this->buildSearchUrl($srchUrl, $this->benefComplMensal); // benefComplMensal
        $this->buildSearchUrl($srchUrl, $this->benefDuracao); // benefDuracao
        $this->buildSearchUrl($srchUrl, $this->IDbenefBolsaMoeda); // IDbenefBolsaMoeda
        $this->buildSearchUrl($srchUrl, $this->benefBolsaMontante); // benefBolsaMontante
        $this->buildSearchUrl($srchUrl, $this->IDbenefAuxilioMoeda); // IDbenefAuxilioMoeda
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioMontante); // benefAuxilioMontante
        $this->buildSearchUrl($srchUrl, $this->IDnomeOrient); // IDnomeOrient
        $this->buildSearchUrl($srchUrl, $this->IDinstit_VinculOrient); // IDinstit_VinculOrient
        $this->buildSearchUrl($srchUrl, $this->IDlocaliz_InstitVinculOrient); // IDlocaliz_InstitVinculOrient
        $this->buildSearchUrl($srchUrl, $this->IDbenefViagemOrigem); // IDbenefViagemOrigem
        $this->buildSearchUrl($srchUrl, $this->IDbenefViagemDestino); // IDbenefViagemDestino
        $this->buildSearchUrl($srchUrl, $this->IDbenefViagemTipoTrecho); // IDbenefViagemTipoTrecho
        $this->buildSearchUrl($srchUrl, $this->IDbenefViagemPassagemMoeda); // IDbenefViagemPassagemMoeda
        $this->buildSearchUrl($srchUrl, $this->benefViagemPassagemValor); // benefViagemPassagemValor
        $this->buildSearchUrl($srchUrl, $this->IDinstit_Visitada); // IDinstit_Visitada
        $this->buildSearchUrl($srchUrl, $this->IDinstitVisitada_local); // IDinstitVisitada_local
        $this->buildSearchUrl($srchUrl, $this->IDinstit_Ministrante); // IDinstit_Ministrante
        $this->buildSearchUrl($srchUrl, $this->IDinstitMinistrante_local); // IDinstitMinistrante_local
        if ($srchUrl != "") {
            $srchUrl .= "&";
        }
        $srchUrl .= "cmd=search";
        return $srchUrl;
    }

    // Build search URL
    protected function buildSearchUrl(&$url, &$fld, $oprOnly = false)
    {
        global $CurrentForm;
        $wrk = "";
        $fldParm = $fld->Param;
        $fldVal = $CurrentForm->getValue("x_$fldParm");
        $fldOpr = $CurrentForm->getValue("z_$fldParm");
        $fldCond = $CurrentForm->getValue("v_$fldParm");
        $fldVal2 = $CurrentForm->getValue("y_$fldParm");
        $fldOpr2 = $CurrentForm->getValue("w_$fldParm");
        if (is_array($fldVal)) {
            $fldVal = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal);
        }
        if (is_array($fldVal2)) {
            $fldVal2 = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal2);
        }
        $fldOpr = strtoupper(trim($fldOpr ?? ""));
        $fldDataType = ($fld->IsVirtual) ? DATATYPE_STRING : $fld->DataType;
        if ($fldOpr == "BETWEEN") {
            $isValidValue = ($fldDataType != DATATYPE_NUMBER) ||
                ($fldDataType == DATATYPE_NUMBER && $this->searchValueIsNumeric($fld, $fldVal) && $this->searchValueIsNumeric($fld, $fldVal2));
            if ($fldVal != "" && $fldVal2 != "" && $isValidValue) {
                $wrk = "x_" . $fldParm . "=" . urlencode($fldVal) .
                    "&y_" . $fldParm . "=" . urlencode($fldVal2) .
                    "&z_" . $fldParm . "=" . urlencode($fldOpr);
            }
        } else {
            $isValidValue = ($fldDataType != DATATYPE_NUMBER) ||
                ($fldDataType == DATATYPE_NUMBER && $this->searchValueIsNumeric($fld, $fldVal));
            if ($fldVal != "" && $isValidValue && IsValidOperator($fldOpr, $fldDataType)) {
                $wrk = "x_" . $fldParm . "=" . urlencode($fldVal) .
                    "&z_" . $fldParm . "=" . urlencode($fldOpr);
            } elseif ($fldOpr == "IS NULL" || $fldOpr == "IS NOT NULL" || ($fldOpr != "" && $oprOnly && IsValidOperator($fldOpr, $fldDataType))) {
                $wrk = "z_" . $fldParm . "=" . urlencode($fldOpr);
            }
            $isValidValue = ($fldDataType != DATATYPE_NUMBER) ||
                ($fldDataType == DATATYPE_NUMBER && $this->searchValueIsNumeric($fld, $fldVal2));
            if ($fldVal2 != "" && $isValidValue && IsValidOperator($fldOpr2, $fldDataType)) {
                if ($wrk != "") {
                    $wrk .= "&v_" . $fldParm . "=" . urlencode($fldCond) . "&";
                }
                $wrk .= "y_" . $fldParm . "=" . urlencode($fldVal2) .
                    "&w_" . $fldParm . "=" . urlencode($fldOpr2);
            } elseif ($fldOpr2 == "IS NULL" || $fldOpr2 == "IS NOT NULL" || ($fldOpr2 != "" && $oprOnly && IsValidOperator($fldOpr2, $fldDataType))) {
                if ($wrk != "") {
                    $wrk .= "&v_" . $fldParm . "=" . urlencode($fldCond) . "&";
                }
                $wrk .= "w_" . $fldParm . "=" . urlencode($fldOpr2);
            }
        }
        if ($wrk != "") {
            if ($url != "") {
                $url .= "&";
            }
            $url .= $wrk;
        }
    }

    // Check if search value is numeric
    protected function searchValueIsNumeric($fld, $value)
    {
        if (IsFloatFormat($fld->Type)) {
            $value = ConvertToFloatString($value);
        }
        return is_numeric($value);
    }

    // Load search values for validation
    protected function loadSearchValues()
    {
        // Load search values
        $hasValue = false;

        // idGeral
        if ($this->idGeral->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // ano
        if ($this->ano->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // seqAno
        if ($this->seqAno->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnumeroAta
        if ($this->IDnumeroAta->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // pagProcesso
        if ($this->pagProcesso->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnumeroProcesso
        if ($this->IDnumeroProcesso->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnumeroProcessoPai
        if ($this->IDnumeroProcessoPai->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDcomissao
        if ($this->IDcomissao->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnomeBenefPF
        if ($this->IDnomeBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_VinculPF
        if ($this->IDinstit_VinculPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDlocaliz_InstitVinculPF
        if ($this->IDlocaliz_InstitVinculPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_BenefPJ
        if ($this->IDinstit_BenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDlocaliz_Instit_BenefPJ
        if ($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnomeSolic
        if ($this->IDnomeSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_VinculSolic
        if ($this->IDinstit_VinculSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDlocaliz_InstitVinculSolic
        if ($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefDeliberacaoTipo
        if ($this->IDbenefDeliberacaoTipo->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefDeliberacaoDescricao
        if ($this->benefDeliberacaoDescricao->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefTipo
        if ($this->IDbenefTipo->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefBolsaCategoria
        if ($this->IDbenefBolsaCategoria->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefBolsaNivel
        if ($this->IDbenefBolsaNivel->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefAuxilioCategoria
        if ($this->IDbenefAuxilioCategoria->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefAuxilioNomeEvento
        if ($this->benefAuxilioNomeEvento->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefQuantidade
        if ($this->benefQuantidade->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefValorMensal
        if ($this->benefValorMensal->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefComplMensal
        if ($this->benefComplMensal->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefDuracao
        if ($this->benefDuracao->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefBolsaMoeda
        if ($this->IDbenefBolsaMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefBolsaMontante
        if ($this->benefBolsaMontante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefAuxilioMoeda
        if ($this->IDbenefAuxilioMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefAuxilioMontante
        if ($this->benefAuxilioMontante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnomeOrient
        if ($this->IDnomeOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_VinculOrient
        if ($this->IDinstit_VinculOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDlocaliz_InstitVinculOrient
        if ($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefViagemOrigem
        if ($this->IDbenefViagemOrigem->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefViagemDestino
        if ($this->IDbenefViagemDestino->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefViagemTipoTrecho
        if ($this->IDbenefViagemTipoTrecho->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDbenefViagemPassagemMoeda
        if ($this->IDbenefViagemPassagemMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemPassagemValor
        if ($this->benefViagemPassagemValor->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_Visitada
        if ($this->IDinstit_Visitada->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstitVisitada_local
        if ($this->IDinstitVisitada_local->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstit_Ministrante
        if ($this->IDinstit_Ministrante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDinstitMinistrante_local
        if ($this->IDinstitMinistrante_local->AdvancedSearch->get()) {
            $hasValue = true;
        }
        return $hasValue;
    }

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // idGeral
        $this->idGeral->RowCssClass = "row";

        // ano
        $this->ano->RowCssClass = "row";

        // seqAno
        $this->seqAno->RowCssClass = "row";

        // IDnumeroAta
        $this->IDnumeroAta->RowCssClass = "row";

        // pagProcesso
        $this->pagProcesso->RowCssClass = "row";

        // IDnumeroProcesso
        $this->IDnumeroProcesso->RowCssClass = "row";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->RowCssClass = "row";

        // IDcomissao
        $this->IDcomissao->RowCssClass = "row";

        // IDsetor
        $this->IDsetor->RowCssClass = "row";

        // IDnomeBenefPF
        $this->IDnomeBenefPF->RowCssClass = "row";

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF->RowCssClass = "row";

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->RowCssClass = "row";

        // IDinstit_BenefPJ
        $this->IDinstit_BenefPJ->RowCssClass = "row";

        // IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ->RowCssClass = "row";

        // IDnomeSolic
        $this->IDnomeSolic->RowCssClass = "row";

        // IDinstit_VinculSolic
        $this->IDinstit_VinculSolic->RowCssClass = "row";

        // IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic->RowCssClass = "row";

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->RowCssClass = "row";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->RowCssClass = "row";

        // IDbenefTipo
        $this->IDbenefTipo->RowCssClass = "row";

        // IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria->RowCssClass = "row";

        // IDbenefBolsaNivel
        $this->IDbenefBolsaNivel->RowCssClass = "row";

        // IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria->RowCssClass = "row";

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento->RowCssClass = "row";

        // benefQuantidade
        $this->benefQuantidade->RowCssClass = "row";

        // benefValorMensal
        $this->benefValorMensal->RowCssClass = "row";

        // benefComplMensal
        $this->benefComplMensal->RowCssClass = "row";

        // benefDuracao
        $this->benefDuracao->RowCssClass = "row";

        // IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda->RowCssClass = "row";

        // benefBolsaMontante
        $this->benefBolsaMontante->RowCssClass = "row";

        // IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda->RowCssClass = "row";

        // benefAuxilioMontante
        $this->benefAuxilioMontante->RowCssClass = "row";

        // IDnomeOrient
        $this->IDnomeOrient->RowCssClass = "row";

        // IDinstit_VinculOrient
        $this->IDinstit_VinculOrient->RowCssClass = "row";

        // IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient->RowCssClass = "row";

        // IDbenefViagemOrigem
        $this->IDbenefViagemOrigem->RowCssClass = "row";

        // IDbenefViagemDestino
        $this->IDbenefViagemDestino->RowCssClass = "row";

        // IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho->RowCssClass = "row";

        // IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda->RowCssClass = "row";

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->RowCssClass = "row";

        // IDinstit_Visitada
        $this->IDinstit_Visitada->RowCssClass = "row";

        // IDinstitVisitada_local
        $this->IDinstitVisitada_local->RowCssClass = "row";

        // IDinstit_Ministrante
        $this->IDinstit_Ministrante->RowCssClass = "row";

        // IDinstitMinistrante_local
        $this->IDinstitMinistrante_local->RowCssClass = "row";

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idGeral
            $this->idGeral->ViewValue = $this->idGeral->CurrentValue;
            $this->idGeral->ViewCustomAttributes = "";

            // ano
            $this->ano->ViewValue = $this->ano->CurrentValue;
            $this->ano->ViewValue = FormatNumber($this->ano->ViewValue, $this->ano->formatPattern());
            $this->ano->ViewCustomAttributes = "";

            // seqAno
            $this->seqAno->ViewValue = $this->seqAno->CurrentValue;
            $this->seqAno->ViewValue = FormatNumber($this->seqAno->ViewValue, $this->seqAno->formatPattern());
            $this->seqAno->ViewCustomAttributes = "";

            // IDnumeroAta
            $curVal = strval($this->IDnumeroAta->CurrentValue);
            if ($curVal != "") {
                $this->IDnumeroAta->ViewValue = $this->IDnumeroAta->lookupCacheOption($curVal);
                if ($this->IDnumeroAta->ViewValue === null) { // Lookup from database
                    $filterWrk = "`IDnumeroAta`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnumeroAta->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnumeroAta->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnumeroAta->ViewValue = $this->IDnumeroAta->displayValue($arwrk);
                    } else {
                        $this->IDnumeroAta->ViewValue = FormatNumber($this->IDnumeroAta->CurrentValue, $this->IDnumeroAta->formatPattern());
                    }
                }
            } else {
                $this->IDnumeroAta->ViewValue = null;
            }
            $this->IDnumeroAta->ViewCustomAttributes = "";

            // pagProcesso
            $this->pagProcesso->ViewValue = $this->pagProcesso->CurrentValue;
            $this->pagProcesso->ViewValue = FormatNumber($this->pagProcesso->ViewValue, $this->pagProcesso->formatPattern());
            $this->pagProcesso->ViewCustomAttributes = "";

            // IDnumeroProcesso
            $curVal = strval($this->IDnumeroProcesso->CurrentValue);
            if ($curVal != "") {
                $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->lookupCacheOption($curVal);
                if ($this->IDnumeroProcesso->ViewValue === null) { // Lookup from database
                    $filterWrk = "`IDnumeroProcesso`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnumeroProcesso->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnumeroProcesso->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->displayValue($arwrk);
                    } else {
                        $this->IDnumeroProcesso->ViewValue = FormatNumber($this->IDnumeroProcesso->CurrentValue, $this->IDnumeroProcesso->formatPattern());
                    }
                }
            } else {
                $this->IDnumeroProcesso->ViewValue = null;
            }
            $this->IDnumeroProcesso->ViewCustomAttributes = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->ViewValue = $this->IDnumeroProcessoPai->CurrentValue;
            $this->IDnumeroProcessoPai->ViewValue = FormatNumber($this->IDnumeroProcessoPai->ViewValue, $this->IDnumeroProcessoPai->formatPattern());
            $this->IDnumeroProcessoPai->ViewCustomAttributes = "";

            // IDcomissao
            $curVal = strval($this->IDcomissao->CurrentValue);
            if ($curVal != "") {
                $this->IDcomissao->ViewValue = $this->IDcomissao->lookupCacheOption($curVal);
                if ($this->IDcomissao->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idComissaoPadrao`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDcomissao->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDcomissao->Lookup->renderViewRow($rswrk[0]);
                        $this->IDcomissao->ViewValue = $this->IDcomissao->displayValue($arwrk);
                    } else {
                        $this->IDcomissao->ViewValue = FormatNumber($this->IDcomissao->CurrentValue, $this->IDcomissao->formatPattern());
                    }
                }
            } else {
                $this->IDcomissao->ViewValue = null;
            }
            $this->IDcomissao->ViewCustomAttributes = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->CurrentValue;
            $curVal = strval($this->IDnomeBenefPF->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->lookupCacheOption($curVal);
                if ($this->IDnomeBenefPF->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeBenefPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeBenefPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->displayValue($arwrk);
                    } else {
                        $this->IDnomeBenefPF->ViewValue = FormatNumber($this->IDnomeBenefPF->CurrentValue, $this->IDnomeBenefPF->formatPattern());
                    }
                }
            } else {
                $this->IDnomeBenefPF->ViewValue = null;
            }
            $this->IDnomeBenefPF->ViewCustomAttributes = "";

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->ViewValue = $this->IDinstit_VinculPF->CurrentValue;
            $curVal = strval($this->IDinstit_VinculPF->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_VinculPF->ViewValue = $this->IDinstit_VinculPF->lookupCacheOption($curVal);
                if ($this->IDinstit_VinculPF->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_VinculPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_VinculPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_VinculPF->ViewValue = $this->IDinstit_VinculPF->displayValue($arwrk);
                    } else {
                        $this->IDinstit_VinculPF->ViewValue = FormatNumber($this->IDinstit_VinculPF->CurrentValue, $this->IDinstit_VinculPF->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_VinculPF->ViewValue = null;
            }
            $this->IDinstit_VinculPF->ViewCustomAttributes = "";

            // IDlocaliz_InstitVinculPF
            $curVal = strval($this->IDlocaliz_InstitVinculPF->CurrentValue);
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->lookupCacheOption($curVal);
                if ($this->IDlocaliz_InstitVinculPF->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDlocaliz_InstitVinculPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDlocaliz_InstitVinculPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->displayValue($arwrk);
                    } else {
                        $this->IDlocaliz_InstitVinculPF->ViewValue = FormatNumber($this->IDlocaliz_InstitVinculPF->CurrentValue, $this->IDlocaliz_InstitVinculPF->formatPattern());
                    }
                }
            } else {
                $this->IDlocaliz_InstitVinculPF->ViewValue = null;
            }
            $this->IDlocaliz_InstitVinculPF->ViewCustomAttributes = "";

            // IDinstit_BenefPJ
            $curVal = strval($this->IDinstit_BenefPJ->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_BenefPJ->ViewValue = $this->IDinstit_BenefPJ->lookupCacheOption($curVal);
                if ($this->IDinstit_BenefPJ->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_BenefPJ->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_BenefPJ->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_BenefPJ->ViewValue = $this->IDinstit_BenefPJ->displayValue($arwrk);
                    } else {
                        $this->IDinstit_BenefPJ->ViewValue = FormatNumber($this->IDinstit_BenefPJ->CurrentValue, $this->IDinstit_BenefPJ->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_BenefPJ->ViewValue = null;
            }
            $this->IDinstit_BenefPJ->ViewCustomAttributes = "";

            // IDlocaliz_Instit_BenefPJ
            $curVal = strval($this->IDlocaliz_Instit_BenefPJ->CurrentValue);
            if ($curVal != "") {
                $this->IDlocaliz_Instit_BenefPJ->ViewValue = $this->IDlocaliz_Instit_BenefPJ->lookupCacheOption($curVal);
                if ($this->IDlocaliz_Instit_BenefPJ->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDlocaliz_Instit_BenefPJ->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDlocaliz_Instit_BenefPJ->Lookup->renderViewRow($rswrk[0]);
                        $this->IDlocaliz_Instit_BenefPJ->ViewValue = $this->IDlocaliz_Instit_BenefPJ->displayValue($arwrk);
                    } else {
                        $this->IDlocaliz_Instit_BenefPJ->ViewValue = FormatNumber($this->IDlocaliz_Instit_BenefPJ->CurrentValue, $this->IDlocaliz_Instit_BenefPJ->formatPattern());
                    }
                }
            } else {
                $this->IDlocaliz_Instit_BenefPJ->ViewValue = null;
            }
            $this->IDlocaliz_Instit_BenefPJ->ViewCustomAttributes = "";

            // IDnomeSolic
            $this->IDnomeSolic->ViewValue = $this->IDnomeSolic->CurrentValue;
            $curVal = strval($this->IDnomeSolic->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeSolic->ViewValue = $this->IDnomeSolic->lookupCacheOption($curVal);
                if ($this->IDnomeSolic->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeSolic->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeSolic->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeSolic->ViewValue = $this->IDnomeSolic->displayValue($arwrk);
                    } else {
                        $this->IDnomeSolic->ViewValue = FormatNumber($this->IDnomeSolic->CurrentValue, $this->IDnomeSolic->formatPattern());
                    }
                }
            } else {
                $this->IDnomeSolic->ViewValue = null;
            }
            $this->IDnomeSolic->ViewCustomAttributes = "";

            // IDinstit_VinculSolic
            $curVal = strval($this->IDinstit_VinculSolic->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_VinculSolic->ViewValue = $this->IDinstit_VinculSolic->lookupCacheOption($curVal);
                if ($this->IDinstit_VinculSolic->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_VinculSolic->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_VinculSolic->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_VinculSolic->ViewValue = $this->IDinstit_VinculSolic->displayValue($arwrk);
                    } else {
                        $this->IDinstit_VinculSolic->ViewValue = FormatNumber($this->IDinstit_VinculSolic->CurrentValue, $this->IDinstit_VinculSolic->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_VinculSolic->ViewValue = null;
            }
            $this->IDinstit_VinculSolic->ViewCustomAttributes = "";

            // IDlocaliz_InstitVinculSolic
            $curVal = strval($this->IDlocaliz_InstitVinculSolic->CurrentValue);
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculSolic->ViewValue = $this->IDlocaliz_InstitVinculSolic->lookupCacheOption($curVal);
                if ($this->IDlocaliz_InstitVinculSolic->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDlocaliz_InstitVinculSolic->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDlocaliz_InstitVinculSolic->Lookup->renderViewRow($rswrk[0]);
                        $this->IDlocaliz_InstitVinculSolic->ViewValue = $this->IDlocaliz_InstitVinculSolic->displayValue($arwrk);
                    } else {
                        $this->IDlocaliz_InstitVinculSolic->ViewValue = FormatNumber($this->IDlocaliz_InstitVinculSolic->CurrentValue, $this->IDlocaliz_InstitVinculSolic->formatPattern());
                    }
                }
            } else {
                $this->IDlocaliz_InstitVinculSolic->ViewValue = null;
            }
            $this->IDlocaliz_InstitVinculSolic->ViewCustomAttributes = "";

            // IDbenefDeliberacaoTipo
            $curVal = strval($this->IDbenefDeliberacaoTipo->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->lookupCacheOption($curVal);
                if ($this->IDbenefDeliberacaoTipo->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='tipoDeliberação'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefDeliberacaoTipo->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->displayValue($arwrk);
                    } else {
                        $this->IDbenefDeliberacaoTipo->ViewValue = FormatNumber($this->IDbenefDeliberacaoTipo->CurrentValue, $this->IDbenefDeliberacaoTipo->formatPattern());
                    }
                }
            } else {
                $this->IDbenefDeliberacaoTipo->ViewValue = null;
            }
            $this->IDbenefDeliberacaoTipo->ViewCustomAttributes = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->ViewValue = $this->benefDeliberacaoDescricao->CurrentValue;
            $this->benefDeliberacaoDescricao->ViewCustomAttributes = "";

            // IDbenefTipo
            $curVal = strval($this->IDbenefTipo->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->lookupCacheOption($curVal);
                if ($this->IDbenefTipo->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='tipoBenefício'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefTipo->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefTipo->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->displayValue($arwrk);
                    } else {
                        $this->IDbenefTipo->ViewValue = FormatNumber($this->IDbenefTipo->CurrentValue, $this->IDbenefTipo->formatPattern());
                    }
                }
            } else {
                $this->IDbenefTipo->ViewValue = null;
            }
            $this->IDbenefTipo->ViewCustomAttributes = "";

            // IDbenefBolsaCategoria
            $curVal = strval($this->IDbenefBolsaCategoria->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefBolsaCategoria->ViewValue = $this->IDbenefBolsaCategoria->lookupCacheOption($curVal);
                if ($this->IDbenefBolsaCategoria->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='categoriaBolsa'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefBolsaCategoria->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefBolsaCategoria->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefBolsaCategoria->ViewValue = $this->IDbenefBolsaCategoria->displayValue($arwrk);
                    } else {
                        $this->IDbenefBolsaCategoria->ViewValue = FormatNumber($this->IDbenefBolsaCategoria->CurrentValue, $this->IDbenefBolsaCategoria->formatPattern());
                    }
                }
            } else {
                $this->IDbenefBolsaCategoria->ViewValue = null;
            }
            $this->IDbenefBolsaCategoria->ViewCustomAttributes = "";

            // IDbenefBolsaNivel
            $curVal = strval($this->IDbenefBolsaNivel->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefBolsaNivel->ViewValue = $this->IDbenefBolsaNivel->lookupCacheOption($curVal);
                if ($this->IDbenefBolsaNivel->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='nivel'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefBolsaNivel->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefBolsaNivel->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefBolsaNivel->ViewValue = $this->IDbenefBolsaNivel->displayValue($arwrk);
                    } else {
                        $this->IDbenefBolsaNivel->ViewValue = FormatNumber($this->IDbenefBolsaNivel->CurrentValue, $this->IDbenefBolsaNivel->formatPattern());
                    }
                }
            } else {
                $this->IDbenefBolsaNivel->ViewValue = null;
            }
            $this->IDbenefBolsaNivel->ViewCustomAttributes = "";

            // IDbenefAuxilioCategoria
            $curVal = strval($this->IDbenefAuxilioCategoria->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefAuxilioCategoria->ViewValue = $this->IDbenefAuxilioCategoria->lookupCacheOption($curVal);
                if ($this->IDbenefAuxilioCategoria->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='categoriaAuxilio'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefAuxilioCategoria->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefAuxilioCategoria->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefAuxilioCategoria->ViewValue = $this->IDbenefAuxilioCategoria->displayValue($arwrk);
                    } else {
                        $this->IDbenefAuxilioCategoria->ViewValue = FormatNumber($this->IDbenefAuxilioCategoria->CurrentValue, $this->IDbenefAuxilioCategoria->formatPattern());
                    }
                }
            } else {
                $this->IDbenefAuxilioCategoria->ViewValue = null;
            }
            $this->IDbenefAuxilioCategoria->ViewCustomAttributes = "";

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->ViewValue = $this->benefAuxilioNomeEvento->CurrentValue;
            $this->benefAuxilioNomeEvento->ViewCustomAttributes = "";

            // benefQuantidade
            $this->benefQuantidade->ViewValue = $this->benefQuantidade->CurrentValue;
            $this->benefQuantidade->ViewValue = FormatNumber($this->benefQuantidade->ViewValue, $this->benefQuantidade->formatPattern());
            $this->benefQuantidade->ViewCustomAttributes = "";

            // benefValorMensal
            $this->benefValorMensal->ViewValue = $this->benefValorMensal->CurrentValue;
            $this->benefValorMensal->ViewValue = FormatNumber($this->benefValorMensal->ViewValue, $this->benefValorMensal->formatPattern());
            $this->benefValorMensal->ViewCustomAttributes = "";

            // benefComplMensal
            $this->benefComplMensal->ViewValue = $this->benefComplMensal->CurrentValue;
            $this->benefComplMensal->ViewValue = FormatNumber($this->benefComplMensal->ViewValue, $this->benefComplMensal->formatPattern());
            $this->benefComplMensal->ViewCustomAttributes = "";

            // benefDuracao
            $this->benefDuracao->ViewValue = $this->benefDuracao->CurrentValue;
            $this->benefDuracao->ViewValue = FormatNumber($this->benefDuracao->ViewValue, $this->benefDuracao->formatPattern());
            $this->benefDuracao->ViewCustomAttributes = "";

            // IDbenefBolsaMoeda
            $curVal = strval($this->IDbenefBolsaMoeda->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefBolsaMoeda->ViewValue = $this->IDbenefBolsaMoeda->lookupCacheOption($curVal);
                if ($this->IDbenefBolsaMoeda->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='moeda'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefBolsaMoeda->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefBolsaMoeda->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefBolsaMoeda->ViewValue = $this->IDbenefBolsaMoeda->displayValue($arwrk);
                    } else {
                        $this->IDbenefBolsaMoeda->ViewValue = FormatNumber($this->IDbenefBolsaMoeda->CurrentValue, $this->IDbenefBolsaMoeda->formatPattern());
                    }
                }
            } else {
                $this->IDbenefBolsaMoeda->ViewValue = null;
            }
            $this->IDbenefBolsaMoeda->ViewCustomAttributes = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->ViewValue = $this->benefBolsaMontante->CurrentValue;
            $this->benefBolsaMontante->ViewValue = FormatNumber($this->benefBolsaMontante->ViewValue, $this->benefBolsaMontante->formatPattern());
            $this->benefBolsaMontante->ViewCustomAttributes = "";

            // IDbenefAuxilioMoeda
            $curVal = strval($this->IDbenefAuxilioMoeda->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefAuxilioMoeda->ViewValue = $this->IDbenefAuxilioMoeda->lookupCacheOption($curVal);
                if ($this->IDbenefAuxilioMoeda->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='moeda'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefAuxilioMoeda->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefAuxilioMoeda->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefAuxilioMoeda->ViewValue = $this->IDbenefAuxilioMoeda->displayValue($arwrk);
                    } else {
                        $this->IDbenefAuxilioMoeda->ViewValue = FormatNumber($this->IDbenefAuxilioMoeda->CurrentValue, $this->IDbenefAuxilioMoeda->formatPattern());
                    }
                }
            } else {
                $this->IDbenefAuxilioMoeda->ViewValue = null;
            }
            $this->IDbenefAuxilioMoeda->ViewCustomAttributes = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->ViewValue = $this->benefAuxilioMontante->CurrentValue;
            $this->benefAuxilioMontante->ViewValue = FormatNumber($this->benefAuxilioMontante->ViewValue, $this->benefAuxilioMontante->formatPattern());
            $this->benefAuxilioMontante->ViewCustomAttributes = "";

            // IDnomeOrient
            $this->IDnomeOrient->ViewValue = $this->IDnomeOrient->CurrentValue;
            $curVal = strval($this->IDnomeOrient->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeOrient->ViewValue = $this->IDnomeOrient->lookupCacheOption($curVal);
                if ($this->IDnomeOrient->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeOrient->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeOrient->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeOrient->ViewValue = $this->IDnomeOrient->displayValue($arwrk);
                    } else {
                        $this->IDnomeOrient->ViewValue = FormatNumber($this->IDnomeOrient->CurrentValue, $this->IDnomeOrient->formatPattern());
                    }
                }
            } else {
                $this->IDnomeOrient->ViewValue = null;
            }
            $this->IDnomeOrient->ViewCustomAttributes = "";

            // IDinstit_VinculOrient
            $curVal = strval($this->IDinstit_VinculOrient->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_VinculOrient->ViewValue = $this->IDinstit_VinculOrient->lookupCacheOption($curVal);
                if ($this->IDinstit_VinculOrient->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_VinculOrient->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_VinculOrient->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_VinculOrient->ViewValue = $this->IDinstit_VinculOrient->displayValue($arwrk);
                    } else {
                        $this->IDinstit_VinculOrient->ViewValue = FormatNumber($this->IDinstit_VinculOrient->CurrentValue, $this->IDinstit_VinculOrient->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_VinculOrient->ViewValue = null;
            }
            $this->IDinstit_VinculOrient->ViewCustomAttributes = "";

            // IDlocaliz_InstitVinculOrient
            $curVal = strval($this->IDlocaliz_InstitVinculOrient->CurrentValue);
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculOrient->ViewValue = $this->IDlocaliz_InstitVinculOrient->lookupCacheOption($curVal);
                if ($this->IDlocaliz_InstitVinculOrient->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDlocaliz_InstitVinculOrient->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDlocaliz_InstitVinculOrient->Lookup->renderViewRow($rswrk[0]);
                        $this->IDlocaliz_InstitVinculOrient->ViewValue = $this->IDlocaliz_InstitVinculOrient->displayValue($arwrk);
                    } else {
                        $this->IDlocaliz_InstitVinculOrient->ViewValue = FormatNumber($this->IDlocaliz_InstitVinculOrient->CurrentValue, $this->IDlocaliz_InstitVinculOrient->formatPattern());
                    }
                }
            } else {
                $this->IDlocaliz_InstitVinculOrient->ViewValue = null;
            }
            $this->IDlocaliz_InstitVinculOrient->ViewCustomAttributes = "";

            // IDbenefViagemOrigem
            $curVal = strval($this->IDbenefViagemOrigem->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefViagemOrigem->ViewValue = $this->IDbenefViagemOrigem->lookupCacheOption($curVal);
                if ($this->IDbenefViagemOrigem->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDbenefViagemOrigem->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefViagemOrigem->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefViagemOrigem->ViewValue = $this->IDbenefViagemOrigem->displayValue($arwrk);
                    } else {
                        $this->IDbenefViagemOrigem->ViewValue = FormatNumber($this->IDbenefViagemOrigem->CurrentValue, $this->IDbenefViagemOrigem->formatPattern());
                    }
                }
            } else {
                $this->IDbenefViagemOrigem->ViewValue = null;
            }
            $this->IDbenefViagemOrigem->ViewCustomAttributes = "";

            // IDbenefViagemDestino
            $curVal = strval($this->IDbenefViagemDestino->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefViagemDestino->ViewValue = $this->IDbenefViagemDestino->lookupCacheOption($curVal);
                if ($this->IDbenefViagemDestino->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDbenefViagemDestino->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefViagemDestino->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefViagemDestino->ViewValue = $this->IDbenefViagemDestino->displayValue($arwrk);
                    } else {
                        $this->IDbenefViagemDestino->ViewValue = FormatNumber($this->IDbenefViagemDestino->CurrentValue, $this->IDbenefViagemDestino->formatPattern());
                    }
                }
            } else {
                $this->IDbenefViagemDestino->ViewValue = null;
            }
            $this->IDbenefViagemDestino->ViewCustomAttributes = "";

            // IDbenefViagemTipoTrecho
            $curVal = strval($this->IDbenefViagemTipoTrecho->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefViagemTipoTrecho->ViewValue = $this->IDbenefViagemTipoTrecho->lookupCacheOption($curVal);
                if ($this->IDbenefViagemTipoTrecho->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $lookupFilter = function() {
                        return "`nmAtributo`='tipoTrecho'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    $sqlWrk = $this->IDbenefViagemTipoTrecho->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefViagemTipoTrecho->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefViagemTipoTrecho->ViewValue = $this->IDbenefViagemTipoTrecho->displayValue($arwrk);
                    } else {
                        $this->IDbenefViagemTipoTrecho->ViewValue = FormatNumber($this->IDbenefViagemTipoTrecho->CurrentValue, $this->IDbenefViagemTipoTrecho->formatPattern());
                    }
                }
            } else {
                $this->IDbenefViagemTipoTrecho->ViewValue = null;
            }
            $this->IDbenefViagemTipoTrecho->ViewCustomAttributes = "";

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->ViewValue = $this->IDbenefViagemPassagemMoeda->CurrentValue;
            $this->IDbenefViagemPassagemMoeda->ViewValue = FormatNumber($this->IDbenefViagemPassagemMoeda->ViewValue, $this->IDbenefViagemPassagemMoeda->formatPattern());
            $this->IDbenefViagemPassagemMoeda->ViewCustomAttributes = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->ViewValue = $this->benefViagemPassagemValor->CurrentValue;
            $this->benefViagemPassagemValor->ViewValue = FormatNumber($this->benefViagemPassagemValor->ViewValue, $this->benefViagemPassagemValor->formatPattern());
            $this->benefViagemPassagemValor->ViewCustomAttributes = "";

            // IDinstit_Visitada
            $curVal = strval($this->IDinstit_Visitada->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_Visitada->ViewValue = $this->IDinstit_Visitada->lookupCacheOption($curVal);
                if ($this->IDinstit_Visitada->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_Visitada->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_Visitada->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_Visitada->ViewValue = $this->IDinstit_Visitada->displayValue($arwrk);
                    } else {
                        $this->IDinstit_Visitada->ViewValue = FormatNumber($this->IDinstit_Visitada->CurrentValue, $this->IDinstit_Visitada->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_Visitada->ViewValue = null;
            }
            $this->IDinstit_Visitada->ViewCustomAttributes = "";

            // IDinstitVisitada_local
            $curVal = strval($this->IDinstitVisitada_local->CurrentValue);
            if ($curVal != "") {
                $this->IDinstitVisitada_local->ViewValue = $this->IDinstitVisitada_local->lookupCacheOption($curVal);
                if ($this->IDinstitVisitada_local->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstitVisitada_local->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstitVisitada_local->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstitVisitada_local->ViewValue = $this->IDinstitVisitada_local->displayValue($arwrk);
                    } else {
                        $this->IDinstitVisitada_local->ViewValue = FormatNumber($this->IDinstitVisitada_local->CurrentValue, $this->IDinstitVisitada_local->formatPattern());
                    }
                }
            } else {
                $this->IDinstitVisitada_local->ViewValue = null;
            }
            $this->IDinstitVisitada_local->ViewCustomAttributes = "";

            // IDinstit_Ministrante
            $curVal = strval($this->IDinstit_Ministrante->CurrentValue);
            if ($curVal != "") {
                $this->IDinstit_Ministrante->ViewValue = $this->IDinstit_Ministrante->lookupCacheOption($curVal);
                if ($this->IDinstit_Ministrante->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_Ministrante->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_Ministrante->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_Ministrante->ViewValue = $this->IDinstit_Ministrante->displayValue($arwrk);
                    } else {
                        $this->IDinstit_Ministrante->ViewValue = FormatNumber($this->IDinstit_Ministrante->CurrentValue, $this->IDinstit_Ministrante->formatPattern());
                    }
                }
            } else {
                $this->IDinstit_Ministrante->ViewValue = null;
            }
            $this->IDinstit_Ministrante->ViewCustomAttributes = "";

            // IDinstitMinistrante_local
            $curVal = strval($this->IDinstitMinistrante_local->CurrentValue);
            if ($curVal != "") {
                $this->IDinstitMinistrante_local->ViewValue = $this->IDinstitMinistrante_local->lookupCacheOption($curVal);
                if ($this->IDinstitMinistrante_local->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idLocal`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstitMinistrante_local->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstitMinistrante_local->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstitMinistrante_local->ViewValue = $this->IDinstitMinistrante_local->displayValue($arwrk);
                    } else {
                        $this->IDinstitMinistrante_local->ViewValue = FormatNumber($this->IDinstitMinistrante_local->CurrentValue, $this->IDinstitMinistrante_local->formatPattern());
                    }
                }
            } else {
                $this->IDinstitMinistrante_local->ViewValue = null;
            }
            $this->IDinstitMinistrante_local->ViewCustomAttributes = "";

            // idGeral
            $this->idGeral->LinkCustomAttributes = "";
            $this->idGeral->HrefValue = "";
            $this->idGeral->TooltipValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";
            $this->ano->TooltipValue = "";

            // seqAno
            $this->seqAno->LinkCustomAttributes = "";
            $this->seqAno->HrefValue = "";
            $this->seqAno->TooltipValue = "";

            // IDnumeroAta
            $this->IDnumeroAta->LinkCustomAttributes = "";
            $this->IDnumeroAta->HrefValue = "";
            $this->IDnumeroAta->TooltipValue = "";

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";
            $this->pagProcesso->TooltipValue = "";

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";
            $this->IDnumeroProcesso->TooltipValue = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
            $this->IDnumeroProcessoPai->HrefValue = "";
            $this->IDnumeroProcessoPai->TooltipValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";
            $this->IDcomissao->TooltipValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";
            $this->IDnomeBenefPF->TooltipValue = "";

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->LinkCustomAttributes = "";
            $this->IDinstit_VinculPF->HrefValue = "";
            $this->IDinstit_VinculPF->TooltipValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";
            $this->IDlocaliz_InstitVinculPF->TooltipValue = "";

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->LinkCustomAttributes = "";
            $this->IDinstit_BenefPJ->HrefValue = "";
            $this->IDinstit_BenefPJ->TooltipValue = "";

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->LinkCustomAttributes = "";
            $this->IDlocaliz_Instit_BenefPJ->HrefValue = "";
            $this->IDlocaliz_Instit_BenefPJ->TooltipValue = "";

            // IDnomeSolic
            $this->IDnomeSolic->LinkCustomAttributes = "";
            $this->IDnomeSolic->HrefValue = "";
            $this->IDnomeSolic->TooltipValue = "";

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->LinkCustomAttributes = "";
            $this->IDinstit_VinculSolic->HrefValue = "";
            $this->IDinstit_VinculSolic->TooltipValue = "";

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculSolic->HrefValue = "";
            $this->IDlocaliz_InstitVinculSolic->TooltipValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";
            $this->IDbenefDeliberacaoTipo->TooltipValue = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";
            $this->benefDeliberacaoDescricao->TooltipValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";
            $this->IDbenefTipo->TooltipValue = "";

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->LinkCustomAttributes = "";
            $this->IDbenefBolsaCategoria->HrefValue = "";
            $this->IDbenefBolsaCategoria->TooltipValue = "";

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->LinkCustomAttributes = "";
            $this->IDbenefBolsaNivel->HrefValue = "";
            $this->IDbenefBolsaNivel->TooltipValue = "";

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->LinkCustomAttributes = "";
            $this->IDbenefAuxilioCategoria->HrefValue = "";
            $this->IDbenefAuxilioCategoria->TooltipValue = "";

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->LinkCustomAttributes = "";
            $this->benefAuxilioNomeEvento->HrefValue = "";
            $this->benefAuxilioNomeEvento->TooltipValue = "";

            // benefQuantidade
            $this->benefQuantidade->LinkCustomAttributes = "";
            $this->benefQuantidade->HrefValue = "";
            $this->benefQuantidade->TooltipValue = "";

            // benefValorMensal
            $this->benefValorMensal->LinkCustomAttributes = "";
            $this->benefValorMensal->HrefValue = "";
            $this->benefValorMensal->TooltipValue = "";

            // benefComplMensal
            $this->benefComplMensal->LinkCustomAttributes = "";
            $this->benefComplMensal->HrefValue = "";
            $this->benefComplMensal->TooltipValue = "";

            // benefDuracao
            $this->benefDuracao->LinkCustomAttributes = "";
            $this->benefDuracao->HrefValue = "";
            $this->benefDuracao->TooltipValue = "";

            // IDbenefBolsaMoeda
            $this->IDbenefBolsaMoeda->LinkCustomAttributes = "";
            $this->IDbenefBolsaMoeda->HrefValue = "";
            $this->IDbenefBolsaMoeda->TooltipValue = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";
            $this->benefBolsaMontante->TooltipValue = "";

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->LinkCustomAttributes = "";
            $this->IDbenefAuxilioMoeda->HrefValue = "";
            $this->IDbenefAuxilioMoeda->TooltipValue = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";
            $this->benefAuxilioMontante->TooltipValue = "";

            // IDnomeOrient
            $this->IDnomeOrient->LinkCustomAttributes = "";
            $this->IDnomeOrient->HrefValue = "";
            $this->IDnomeOrient->TooltipValue = "";

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->LinkCustomAttributes = "";
            $this->IDinstit_VinculOrient->HrefValue = "";
            $this->IDinstit_VinculOrient->TooltipValue = "";

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculOrient->HrefValue = "";
            $this->IDlocaliz_InstitVinculOrient->TooltipValue = "";

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->LinkCustomAttributes = "";
            $this->IDbenefViagemOrigem->HrefValue = "";
            $this->IDbenefViagemOrigem->TooltipValue = "";

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->LinkCustomAttributes = "";
            $this->IDbenefViagemDestino->HrefValue = "";
            $this->IDbenefViagemDestino->TooltipValue = "";

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->IDbenefViagemTipoTrecho->HrefValue = "";
            $this->IDbenefViagemTipoTrecho->TooltipValue = "";

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->IDbenefViagemPassagemMoeda->HrefValue = "";
            $this->IDbenefViagemPassagemMoeda->TooltipValue = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";
            $this->benefViagemPassagemValor->TooltipValue = "";

            // IDinstit_Visitada
            $this->IDinstit_Visitada->LinkCustomAttributes = "";
            $this->IDinstit_Visitada->HrefValue = "";
            $this->IDinstit_Visitada->TooltipValue = "";

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->LinkCustomAttributes = "";
            $this->IDinstitVisitada_local->HrefValue = "";
            $this->IDinstitVisitada_local->TooltipValue = "";

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->LinkCustomAttributes = "";
            $this->IDinstit_Ministrante->HrefValue = "";
            $this->IDinstit_Ministrante->TooltipValue = "";

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->LinkCustomAttributes = "";
            $this->IDinstitMinistrante_local->HrefValue = "";
            $this->IDinstitMinistrante_local->TooltipValue = "";
        } elseif ($this->RowType == ROWTYPE_SEARCH) {
            // idGeral
            $this->idGeral->setupEditAttributes();
            $this->idGeral->EditCustomAttributes = "";
            $this->idGeral->EditValue = HtmlEncode($this->idGeral->AdvancedSearch->SearchValue);

            // ano
            $this->ano->setupEditAttributes();
            $this->ano->EditCustomAttributes = "";
            $this->ano->EditValue = HtmlEncode($this->ano->AdvancedSearch->SearchValue);

            // seqAno
            $this->seqAno->setupEditAttributes();
            $this->seqAno->EditCustomAttributes = "";
            $this->seqAno->EditValue = HtmlEncode($this->seqAno->AdvancedSearch->SearchValue);

            // IDnumeroAta
            $this->IDnumeroAta->setupEditAttributes();
            $this->IDnumeroAta->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroAta->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDnumeroAta->AdvancedSearch->ViewValue = $this->IDnumeroAta->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroAta->AdvancedSearch->ViewValue = $this->IDnumeroAta->Lookup !== null && is_array($this->IDnumeroAta->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroAta->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDnumeroAta->EditValue = array_values($this->IDnumeroAta->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroAta`" . SearchString("=", $this->IDnumeroAta->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDnumeroAta->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                foreach ($arwrk as &$row) {
                    $row = $this->IDnumeroAta->Lookup->renderViewRow($row);
                }
                $this->IDnumeroAta->EditValue = $arwrk;
            }

            // pagProcesso
            $this->pagProcesso->setupEditAttributes();
            $this->pagProcesso->EditCustomAttributes = "";
            $this->pagProcesso->EditValue = HtmlEncode($this->pagProcesso->AdvancedSearch->SearchValue);

            // IDnumeroProcesso
            $this->IDnumeroProcesso->setupEditAttributes();
            $this->IDnumeroProcesso->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroProcesso->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDnumeroProcesso->AdvancedSearch->ViewValue = $this->IDnumeroProcesso->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroProcesso->AdvancedSearch->ViewValue = $this->IDnumeroProcesso->Lookup !== null && is_array($this->IDnumeroProcesso->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroProcesso->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDnumeroProcesso->EditValue = array_values($this->IDnumeroProcesso->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroProcesso`" . SearchString("=", $this->IDnumeroProcesso->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDnumeroProcesso->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDnumeroProcesso->EditValue = $arwrk;
            }

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->setupEditAttributes();
            $this->IDnumeroProcessoPai->EditCustomAttributes = "";
            $this->IDnumeroProcessoPai->EditValue = HtmlEncode($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue);

            // IDcomissao
            $this->IDcomissao->setupEditAttributes();
            $this->IDcomissao->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDcomissao->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDcomissao->AdvancedSearch->ViewValue = $this->IDcomissao->lookupCacheOption($curVal);
            } else {
                $this->IDcomissao->AdvancedSearch->ViewValue = $this->IDcomissao->Lookup !== null && is_array($this->IDcomissao->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDcomissao->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDcomissao->EditValue = array_values($this->IDcomissao->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idComissaoPadrao`" . SearchString("=", $this->IDcomissao->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDcomissao->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDcomissao->EditValue = $arwrk;
            }

            // IDnomeBenefPF
            $this->IDnomeBenefPF->setupEditAttributes();
            $this->IDnomeBenefPF->EditCustomAttributes = "";
            $this->IDnomeBenefPF->EditValue = HtmlEncode($this->IDnomeBenefPF->AdvancedSearch->SearchValue);
            $curVal = strval($this->IDnomeBenefPF->AdvancedSearch->SearchValue);
            if ($curVal != "") {
                $this->IDnomeBenefPF->EditValue = $this->IDnomeBenefPF->lookupCacheOption($curVal);
                if ($this->IDnomeBenefPF->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeBenefPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeBenefPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeBenefPF->EditValue = $this->IDnomeBenefPF->displayValue($arwrk);
                    } else {
                        $this->IDnomeBenefPF->EditValue = HtmlEncode(FormatNumber($this->IDnomeBenefPF->AdvancedSearch->SearchValue, $this->IDnomeBenefPF->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeBenefPF->EditValue = null;
            }

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->setupEditAttributes();
            $this->IDinstit_VinculPF->EditCustomAttributes = "";
            $this->IDinstit_VinculPF->EditValue = HtmlEncode($this->IDinstit_VinculPF->AdvancedSearch->SearchValue);
            $curVal = strval($this->IDinstit_VinculPF->AdvancedSearch->SearchValue);
            if ($curVal != "") {
                $this->IDinstit_VinculPF->EditValue = $this->IDinstit_VinculPF->lookupCacheOption($curVal);
                if ($this->IDinstit_VinculPF->EditValue === null) { // Lookup from database
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDinstit_VinculPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDinstit_VinculPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDinstit_VinculPF->EditValue = $this->IDinstit_VinculPF->displayValue($arwrk);
                    } else {
                        $this->IDinstit_VinculPF->EditValue = HtmlEncode(FormatNumber($this->IDinstit_VinculPF->AdvancedSearch->SearchValue, $this->IDinstit_VinculPF->formatPattern()));
                    }
                }
            } else {
                $this->IDinstit_VinculPF->EditValue = null;
            }

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->setupEditAttributes();
            $this->IDlocaliz_InstitVinculPF->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculPF->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculPF->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculPF->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculPF->Lookup !== null && is_array($this->IDlocaliz_InstitVinculPF->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculPF->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculPF->EditValue = array_values($this->IDlocaliz_InstitVinculPF->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_InstitVinculPF->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_InstitVinculPF->EditValue = $arwrk;
            }

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->setupEditAttributes();
            $this->IDinstit_BenefPJ->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_BenefPJ->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstit_BenefPJ->AdvancedSearch->ViewValue = $this->IDinstit_BenefPJ->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_BenefPJ->AdvancedSearch->ViewValue = $this->IDinstit_BenefPJ->Lookup !== null && is_array($this->IDinstit_BenefPJ->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_BenefPJ->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstit_BenefPJ->EditValue = array_values($this->IDinstit_BenefPJ->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_BenefPJ->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_BenefPJ->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_BenefPJ->EditValue = $arwrk;
            }

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->setupEditAttributes();
            $this->IDlocaliz_Instit_BenefPJ->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->ViewValue = $this->IDlocaliz_Instit_BenefPJ->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->ViewValue = $this->IDlocaliz_Instit_BenefPJ->Lookup !== null && is_array($this->IDlocaliz_Instit_BenefPJ->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_Instit_BenefPJ->EditValue = array_values($this->IDlocaliz_Instit_BenefPJ->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_Instit_BenefPJ->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_Instit_BenefPJ->EditValue = $arwrk;
            }

            // IDnomeSolic
            $this->IDnomeSolic->setupEditAttributes();
            $this->IDnomeSolic->EditCustomAttributes = "";
            $this->IDnomeSolic->EditValue = HtmlEncode($this->IDnomeSolic->AdvancedSearch->SearchValue);
            $curVal = strval($this->IDnomeSolic->AdvancedSearch->SearchValue);
            if ($curVal != "") {
                $this->IDnomeSolic->EditValue = $this->IDnomeSolic->lookupCacheOption($curVal);
                if ($this->IDnomeSolic->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeSolic->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeSolic->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeSolic->EditValue = $this->IDnomeSolic->displayValue($arwrk);
                    } else {
                        $this->IDnomeSolic->EditValue = HtmlEncode(FormatNumber($this->IDnomeSolic->AdvancedSearch->SearchValue, $this->IDnomeSolic->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeSolic->EditValue = null;
            }

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->setupEditAttributes();
            $this->IDinstit_VinculSolic->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_VinculSolic->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstit_VinculSolic->AdvancedSearch->ViewValue = $this->IDinstit_VinculSolic->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_VinculSolic->AdvancedSearch->ViewValue = $this->IDinstit_VinculSolic->Lookup !== null && is_array($this->IDinstit_VinculSolic->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_VinculSolic->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstit_VinculSolic->EditValue = array_values($this->IDinstit_VinculSolic->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_VinculSolic->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_VinculSolic->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_VinculSolic->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->setupEditAttributes();
            $this->IDlocaliz_InstitVinculSolic->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculSolic->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculSolic->Lookup !== null && is_array($this->IDlocaliz_InstitVinculSolic->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculSolic->EditValue = array_values($this->IDlocaliz_InstitVinculSolic->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_InstitVinculSolic->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_InstitVinculSolic->EditValue = $arwrk;
            }

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->setupEditAttributes();
            $this->IDbenefDeliberacaoTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefDeliberacaoTipo->AdvancedSearch->ViewValue = $this->IDbenefDeliberacaoTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefDeliberacaoTipo->AdvancedSearch->ViewValue = $this->IDbenefDeliberacaoTipo->Lookup !== null && is_array($this->IDbenefDeliberacaoTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefDeliberacaoTipo->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefDeliberacaoTipo->EditValue = array_values($this->IDbenefDeliberacaoTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoDeliberação'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefDeliberacaoTipo->EditValue = $arwrk;
            }

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->setupEditAttributes();
            $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
            $this->benefDeliberacaoDescricao->EditValue = HtmlEncode($this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue);

            // IDbenefTipo
            $this->IDbenefTipo->setupEditAttributes();
            $this->IDbenefTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefTipo->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefTipo->AdvancedSearch->ViewValue = $this->IDbenefTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefTipo->AdvancedSearch->ViewValue = $this->IDbenefTipo->Lookup !== null && is_array($this->IDbenefTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefTipo->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefTipo->EditValue = array_values($this->IDbenefTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefTipo->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoBenefício'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefTipo->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefTipo->EditValue = $arwrk;
            }

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->setupEditAttributes();
            $this->IDbenefBolsaCategoria->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefBolsaCategoria->AdvancedSearch->ViewValue = $this->IDbenefBolsaCategoria->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaCategoria->AdvancedSearch->ViewValue = $this->IDbenefBolsaCategoria->Lookup !== null && is_array($this->IDbenefBolsaCategoria->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaCategoria->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaCategoria->EditValue = array_values($this->IDbenefBolsaCategoria->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='categoriaBolsa'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaCategoria->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaCategoria->EditValue = $arwrk;
            }

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->setupEditAttributes();
            $this->IDbenefBolsaNivel->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaNivel->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefBolsaNivel->AdvancedSearch->ViewValue = $this->IDbenefBolsaNivel->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaNivel->AdvancedSearch->ViewValue = $this->IDbenefBolsaNivel->Lookup !== null && is_array($this->IDbenefBolsaNivel->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaNivel->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaNivel->EditValue = array_values($this->IDbenefBolsaNivel->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaNivel->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='nivel'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaNivel->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaNivel->EditValue = $arwrk;
            }

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->setupEditAttributes();
            $this->IDbenefAuxilioCategoria->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefAuxilioCategoria->AdvancedSearch->ViewValue = $this->IDbenefAuxilioCategoria->lookupCacheOption($curVal);
            } else {
                $this->IDbenefAuxilioCategoria->AdvancedSearch->ViewValue = $this->IDbenefAuxilioCategoria->Lookup !== null && is_array($this->IDbenefAuxilioCategoria->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefAuxilioCategoria->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefAuxilioCategoria->EditValue = array_values($this->IDbenefAuxilioCategoria->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='categoriaAuxilio'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefAuxilioCategoria->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefAuxilioCategoria->EditValue = $arwrk;
            }

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->setupEditAttributes();
            $this->benefAuxilioNomeEvento->EditCustomAttributes = "";
            if (!$this->benefAuxilioNomeEvento->Raw) {
                $this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue = HtmlDecode($this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue);
            }
            $this->benefAuxilioNomeEvento->EditValue = HtmlEncode($this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue);

            // benefQuantidade
            $this->benefQuantidade->setupEditAttributes();
            $this->benefQuantidade->EditCustomAttributes = "";
            $this->benefQuantidade->EditValue = HtmlEncode($this->benefQuantidade->AdvancedSearch->SearchValue);

            // benefValorMensal
            $this->benefValorMensal->setupEditAttributes();
            $this->benefValorMensal->EditCustomAttributes = "";
            $this->benefValorMensal->EditValue = HtmlEncode($this->benefValorMensal->AdvancedSearch->SearchValue);

            // benefComplMensal
            $this->benefComplMensal->setupEditAttributes();
            $this->benefComplMensal->EditCustomAttributes = "";
            $this->benefComplMensal->EditValue = HtmlEncode($this->benefComplMensal->AdvancedSearch->SearchValue);

            // benefDuracao
            $this->benefDuracao->setupEditAttributes();
            $this->benefDuracao->EditCustomAttributes = "";
            $this->benefDuracao->EditValue = HtmlEncode($this->benefDuracao->AdvancedSearch->SearchValue);

            // IDbenefBolsaMoeda
            $this->IDbenefBolsaMoeda->setupEditAttributes();
            $this->IDbenefBolsaMoeda->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefBolsaMoeda->AdvancedSearch->ViewValue = $this->IDbenefBolsaMoeda->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaMoeda->AdvancedSearch->ViewValue = $this->IDbenefBolsaMoeda->Lookup !== null && is_array($this->IDbenefBolsaMoeda->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaMoeda->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaMoeda->EditValue = array_values($this->IDbenefBolsaMoeda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaMoeda->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaMoeda->EditValue = $arwrk;
            }

            // benefBolsaMontante
            $this->benefBolsaMontante->setupEditAttributes();
            $this->benefBolsaMontante->EditCustomAttributes = "";
            $this->benefBolsaMontante->EditValue = HtmlEncode($this->benefBolsaMontante->AdvancedSearch->SearchValue);

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->setupEditAttributes();
            $this->IDbenefAuxilioMoeda->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefAuxilioMoeda->AdvancedSearch->ViewValue = $this->IDbenefAuxilioMoeda->lookupCacheOption($curVal);
            } else {
                $this->IDbenefAuxilioMoeda->AdvancedSearch->ViewValue = $this->IDbenefAuxilioMoeda->Lookup !== null && is_array($this->IDbenefAuxilioMoeda->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefAuxilioMoeda->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefAuxilioMoeda->EditValue = array_values($this->IDbenefAuxilioMoeda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefAuxilioMoeda->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefAuxilioMoeda->EditValue = $arwrk;
            }

            // benefAuxilioMontante
            $this->benefAuxilioMontante->setupEditAttributes();
            $this->benefAuxilioMontante->EditCustomAttributes = "";
            $this->benefAuxilioMontante->EditValue = HtmlEncode($this->benefAuxilioMontante->AdvancedSearch->SearchValue);

            // IDnomeOrient
            $this->IDnomeOrient->setupEditAttributes();
            $this->IDnomeOrient->EditCustomAttributes = "";
            $this->IDnomeOrient->EditValue = HtmlEncode($this->IDnomeOrient->AdvancedSearch->SearchValue);
            $curVal = strval($this->IDnomeOrient->AdvancedSearch->SearchValue);
            if ($curVal != "") {
                $this->IDnomeOrient->EditValue = $this->IDnomeOrient->lookupCacheOption($curVal);
                if ($this->IDnomeOrient->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeOrient->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeOrient->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeOrient->EditValue = $this->IDnomeOrient->displayValue($arwrk);
                    } else {
                        $this->IDnomeOrient->EditValue = HtmlEncode(FormatNumber($this->IDnomeOrient->AdvancedSearch->SearchValue, $this->IDnomeOrient->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeOrient->EditValue = null;
            }

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->setupEditAttributes();
            $this->IDinstit_VinculOrient->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_VinculOrient->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstit_VinculOrient->AdvancedSearch->ViewValue = $this->IDinstit_VinculOrient->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_VinculOrient->AdvancedSearch->ViewValue = $this->IDinstit_VinculOrient->Lookup !== null && is_array($this->IDinstit_VinculOrient->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_VinculOrient->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstit_VinculOrient->EditValue = array_values($this->IDinstit_VinculOrient->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_VinculOrient->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_VinculOrient->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_VinculOrient->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->setupEditAttributes();
            $this->IDlocaliz_InstitVinculOrient->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculOrient->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->ViewValue = $this->IDlocaliz_InstitVinculOrient->Lookup !== null && is_array($this->IDlocaliz_InstitVinculOrient->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculOrient->EditValue = array_values($this->IDlocaliz_InstitVinculOrient->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_InstitVinculOrient->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_InstitVinculOrient->EditValue = $arwrk;
            }

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->setupEditAttributes();
            $this->IDbenefViagemOrigem->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemOrigem->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefViagemOrigem->AdvancedSearch->ViewValue = $this->IDbenefViagemOrigem->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemOrigem->AdvancedSearch->ViewValue = $this->IDbenefViagemOrigem->Lookup !== null && is_array($this->IDbenefViagemOrigem->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemOrigem->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemOrigem->EditValue = array_values($this->IDbenefViagemOrigem->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDbenefViagemOrigem->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefViagemOrigem->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemOrigem->EditValue = $arwrk;
            }

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->setupEditAttributes();
            $this->IDbenefViagemDestino->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemDestino->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefViagemDestino->AdvancedSearch->ViewValue = $this->IDbenefViagemDestino->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemDestino->AdvancedSearch->ViewValue = $this->IDbenefViagemDestino->Lookup !== null && is_array($this->IDbenefViagemDestino->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemDestino->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemDestino->EditValue = array_values($this->IDbenefViagemDestino->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDbenefViagemDestino->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefViagemDestino->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemDestino->EditValue = $arwrk;
            }

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->setupEditAttributes();
            $this->IDbenefViagemTipoTrecho->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDbenefViagemTipoTrecho->AdvancedSearch->ViewValue = $this->IDbenefViagemTipoTrecho->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemTipoTrecho->AdvancedSearch->ViewValue = $this->IDbenefViagemTipoTrecho->Lookup !== null && is_array($this->IDbenefViagemTipoTrecho->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemTipoTrecho->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemTipoTrecho->EditValue = array_values($this->IDbenefViagemTipoTrecho->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoTrecho'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefViagemTipoTrecho->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemTipoTrecho->EditValue = $arwrk;
            }

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->setupEditAttributes();
            $this->IDbenefViagemPassagemMoeda->EditCustomAttributes = "";
            $this->IDbenefViagemPassagemMoeda->EditValue = HtmlEncode($this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue);

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->setupEditAttributes();
            $this->benefViagemPassagemValor->EditCustomAttributes = "";
            $this->benefViagemPassagemValor->EditValue = HtmlEncode($this->benefViagemPassagemValor->AdvancedSearch->SearchValue);

            // IDinstit_Visitada
            $this->IDinstit_Visitada->setupEditAttributes();
            $this->IDinstit_Visitada->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_Visitada->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstit_Visitada->AdvancedSearch->ViewValue = $this->IDinstit_Visitada->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_Visitada->AdvancedSearch->ViewValue = $this->IDinstit_Visitada->Lookup !== null && is_array($this->IDinstit_Visitada->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_Visitada->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstit_Visitada->EditValue = array_values($this->IDinstit_Visitada->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstit_Visitada->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_Visitada->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_Visitada->EditValue = $arwrk;
            }

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->setupEditAttributes();
            $this->IDinstitVisitada_local->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstitVisitada_local->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstitVisitada_local->AdvancedSearch->ViewValue = $this->IDinstitVisitada_local->lookupCacheOption($curVal);
            } else {
                $this->IDinstitVisitada_local->AdvancedSearch->ViewValue = $this->IDinstitVisitada_local->Lookup !== null && is_array($this->IDinstitVisitada_local->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstitVisitada_local->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstitVisitada_local->EditValue = array_values($this->IDinstitVisitada_local->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstitVisitada_local->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstitVisitada_local->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstitVisitada_local->EditValue = $arwrk;
            }

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->setupEditAttributes();
            $this->IDinstit_Ministrante->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_Ministrante->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstit_Ministrante->AdvancedSearch->ViewValue = $this->IDinstit_Ministrante->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_Ministrante->AdvancedSearch->ViewValue = $this->IDinstit_Ministrante->Lookup !== null && is_array($this->IDinstit_Ministrante->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_Ministrante->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstit_Ministrante->EditValue = array_values($this->IDinstit_Ministrante->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_Ministrante->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_Ministrante->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_Ministrante->EditValue = $arwrk;
            }

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->setupEditAttributes();
            $this->IDinstitMinistrante_local->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstitMinistrante_local->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->IDinstitMinistrante_local->AdvancedSearch->ViewValue = $this->IDinstitMinistrante_local->lookupCacheOption($curVal);
            } else {
                $this->IDinstitMinistrante_local->AdvancedSearch->ViewValue = $this->IDinstitMinistrante_local->Lookup !== null && is_array($this->IDinstitMinistrante_local->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstitMinistrante_local->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->IDinstitMinistrante_local->EditValue = array_values($this->IDinstitMinistrante_local->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstitMinistrante_local->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstitMinistrante_local->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstitMinistrante_local->EditValue = $arwrk;
            }
        }
        if ($this->RowType == ROWTYPE_ADD || $this->RowType == ROWTYPE_EDIT || $this->RowType == ROWTYPE_SEARCH) { // Add/Edit/Search row
            $this->setupFieldTitles();
        }

        // Call Row Rendered event
        if ($this->RowType != ROWTYPE_AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Validate search
    protected function validateSearch()
    {
        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }
        if (!CheckInteger($this->idGeral->AdvancedSearch->SearchValue)) {
            $this->idGeral->addErrorMessage($this->idGeral->getErrorMessage(false));
        }
        if (!CheckInteger($this->ano->AdvancedSearch->SearchValue)) {
            $this->ano->addErrorMessage($this->ano->getErrorMessage(false));
        }
        if (!CheckInteger($this->seqAno->AdvancedSearch->SearchValue)) {
            $this->seqAno->addErrorMessage($this->seqAno->getErrorMessage(false));
        }
        if (!CheckInteger($this->pagProcesso->AdvancedSearch->SearchValue)) {
            $this->pagProcesso->addErrorMessage($this->pagProcesso->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue)) {
            $this->IDnumeroProcessoPai->addErrorMessage($this->IDnumeroProcessoPai->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDnomeBenefPF->AdvancedSearch->SearchValue)) {
            $this->IDnomeBenefPF->addErrorMessage($this->IDnomeBenefPF->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDinstit_VinculPF->AdvancedSearch->SearchValue)) {
            $this->IDinstit_VinculPF->addErrorMessage($this->IDinstit_VinculPF->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDnomeSolic->AdvancedSearch->SearchValue)) {
            $this->IDnomeSolic->addErrorMessage($this->IDnomeSolic->getErrorMessage(false));
        }
        if (!CheckInteger($this->benefQuantidade->AdvancedSearch->SearchValue)) {
            $this->benefQuantidade->addErrorMessage($this->benefQuantidade->getErrorMessage(false));
        }
        if (!CheckNumber($this->benefValorMensal->AdvancedSearch->SearchValue)) {
            $this->benefValorMensal->addErrorMessage($this->benefValorMensal->getErrorMessage(false));
        }
        if (!CheckNumber($this->benefComplMensal->AdvancedSearch->SearchValue)) {
            $this->benefComplMensal->addErrorMessage($this->benefComplMensal->getErrorMessage(false));
        }
        if (!CheckInteger($this->benefDuracao->AdvancedSearch->SearchValue)) {
            $this->benefDuracao->addErrorMessage($this->benefDuracao->getErrorMessage(false));
        }
        if (!CheckNumber($this->benefBolsaMontante->AdvancedSearch->SearchValue)) {
            $this->benefBolsaMontante->addErrorMessage($this->benefBolsaMontante->getErrorMessage(false));
        }
        if (!CheckNumber($this->benefAuxilioMontante->AdvancedSearch->SearchValue)) {
            $this->benefAuxilioMontante->addErrorMessage($this->benefAuxilioMontante->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDnomeOrient->AdvancedSearch->SearchValue)) {
            $this->IDnomeOrient->addErrorMessage($this->IDnomeOrient->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue)) {
            $this->IDbenefViagemPassagemMoeda->addErrorMessage($this->IDbenefViagemPassagemMoeda->getErrorMessage(false));
        }
        if (!CheckNumber($this->benefViagemPassagemValor->AdvancedSearch->SearchValue)) {
            $this->benefViagemPassagemValor->addErrorMessage($this->benefViagemPassagemValor->getErrorMessage(false));
        }

        // Return validate result
        $validateSearch = !$this->hasInvalidFields();

        // Call Form_CustomValidate event
        $formCustomError = "";
        $validateSearch = $validateSearch && $this->formCustomValidate($formCustomError);
        if ($formCustomError != "") {
            $this->setFailureMessage($formCustomError);
        }
        return $validateSearch;
    }

    // Load advanced search
    public function loadAdvancedSearch()
    {
        $this->idGeral->AdvancedSearch->load();
        $this->ano->AdvancedSearch->load();
        $this->seqAno->AdvancedSearch->load();
        $this->IDnumeroAta->AdvancedSearch->load();
        $this->pagProcesso->AdvancedSearch->load();
        $this->IDnumeroProcesso->AdvancedSearch->load();
        $this->IDnumeroProcessoPai->AdvancedSearch->load();
        $this->IDcomissao->AdvancedSearch->load();
        $this->IDnomeBenefPF->AdvancedSearch->load();
        $this->IDinstit_VinculPF->AdvancedSearch->load();
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->load();
        $this->IDinstit_BenefPJ->AdvancedSearch->load();
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->load();
        $this->IDnomeSolic->AdvancedSearch->load();
        $this->IDinstit_VinculSolic->AdvancedSearch->load();
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->load();
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->load();
        $this->benefDeliberacaoDescricao->AdvancedSearch->load();
        $this->IDbenefTipo->AdvancedSearch->load();
        $this->IDbenefBolsaCategoria->AdvancedSearch->load();
        $this->IDbenefBolsaNivel->AdvancedSearch->load();
        $this->IDbenefAuxilioCategoria->AdvancedSearch->load();
        $this->benefAuxilioNomeEvento->AdvancedSearch->load();
        $this->benefQuantidade->AdvancedSearch->load();
        $this->benefValorMensal->AdvancedSearch->load();
        $this->benefComplMensal->AdvancedSearch->load();
        $this->benefDuracao->AdvancedSearch->load();
        $this->IDbenefBolsaMoeda->AdvancedSearch->load();
        $this->benefBolsaMontante->AdvancedSearch->load();
        $this->IDbenefAuxilioMoeda->AdvancedSearch->load();
        $this->benefAuxilioMontante->AdvancedSearch->load();
        $this->IDnomeOrient->AdvancedSearch->load();
        $this->IDinstit_VinculOrient->AdvancedSearch->load();
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->load();
        $this->IDbenefViagemOrigem->AdvancedSearch->load();
        $this->IDbenefViagemDestino->AdvancedSearch->load();
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->load();
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->load();
        $this->benefViagemPassagemValor->AdvancedSearch->load();
        $this->IDinstit_Visitada->AdvancedSearch->load();
        $this->IDinstitVisitada_local->AdvancedSearch->load();
        $this->IDinstit_Ministrante->AdvancedSearch->load();
        $this->IDinstitMinistrante_local->AdvancedSearch->load();
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("pbebeneficiolist"), "", $this->TableVar, true);
        $pageId = "search";
        $Breadcrumb->add("search", $pageId, $url);
    }

    // Setup lookup options
    public function setupLookupOptions($fld)
    {
        if ($fld->Lookup !== null && $fld->Lookup->Options === null) {
            // Get default connection and filter
            $conn = $this->getConnection();
            $lookupFilter = "";

            // No need to check any more
            $fld->Lookup->Options = [];

            // Set up lookup SQL and connection
            switch ($fld->FieldVar) {
                case "x_IDnumeroAta":
                    break;
                case "x_IDnumeroProcesso":
                    break;
                case "x_IDcomissao":
                    break;
                case "x_IDnomeBenefPF":
                    break;
                case "x_IDinstit_VinculPF":
                    break;
                case "x_IDlocaliz_InstitVinculPF":
                    break;
                case "x_IDinstit_BenefPJ":
                    break;
                case "x_IDlocaliz_Instit_BenefPJ":
                    break;
                case "x_IDnomeSolic":
                    break;
                case "x_IDinstit_VinculSolic":
                    break;
                case "x_IDlocaliz_InstitVinculSolic":
                    break;
                case "x_IDbenefDeliberacaoTipo":
                    $lookupFilter = function () {
                        return "`nmAtributo`='tipoDeliberação'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefTipo":
                    $lookupFilter = function () {
                        return "`nmAtributo`='tipoBenefício'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefBolsaCategoria":
                    $lookupFilter = function () {
                        return "`nmAtributo`='categoriaBolsa'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefBolsaNivel":
                    $lookupFilter = function () {
                        return "`nmAtributo`='nivel'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefAuxilioCategoria":
                    $lookupFilter = function () {
                        return "`nmAtributo`='categoriaAuxilio'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefBolsaMoeda":
                    $lookupFilter = function () {
                        return "`nmAtributo`='moeda'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDbenefAuxilioMoeda":
                    $lookupFilter = function () {
                        return "`nmAtributo`='moeda'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDnomeOrient":
                    break;
                case "x_IDinstit_VinculOrient":
                    break;
                case "x_IDlocaliz_InstitVinculOrient":
                    break;
                case "x_IDbenefViagemOrigem":
                    break;
                case "x_IDbenefViagemDestino":
                    break;
                case "x_IDbenefViagemTipoTrecho":
                    $lookupFilter = function () {
                        return "`nmAtributo`='tipoTrecho'";
                    };
                    $lookupFilter = $lookupFilter->bindTo($this);
                    break;
                case "x_IDinstit_Visitada":
                    break;
                case "x_IDinstitVisitada_local":
                    break;
                case "x_IDinstit_Ministrante":
                    break;
                case "x_IDinstitMinistrante_local":
                    break;
                default:
                    $lookupFilter = "";
                    break;
            }

            // Always call to Lookup->getSql so that user can setup Lookup->Options in Lookup_Selecting server event
            $sql = $fld->Lookup->getSql(false, "", $lookupFilter, $this);

            // Set up lookup cache
            if (!$fld->hasLookupOptions() && $fld->UseLookupCache && $sql != "" && count($fld->Lookup->Options) == 0) {
                $totalCnt = $this->getRecordCount($sql, $conn);
                if ($totalCnt > $fld->LookupCacheCount) { // Total count > cache count, do not cache
                    return;
                }
                $rows = $conn->executeQuery($sql)->fetchAll();
                $ar = [];
                foreach ($rows as $row) {
                    $row = $fld->Lookup->renderViewRow($row, Container($fld->Lookup->LinkTable));
                    $ar[strval($row["lf"])] = $row;
                }
                $fld->Lookup->Options = $ar;
            }
        }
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

    // Page Redirecting event
    public function pageRedirecting(&$url)
    {
        // Example:
        //$url = "your URL";
    }

    // Message Showing event
    // $type = ''|'success'|'failure'|'warning'
    public function messageShowing(&$msg, $type)
    {
        if ($type == 'success') {
            //$msg = "your success message";
        } elseif ($type == 'failure') {
            //$msg = "your failure message";
        } elseif ($type == 'warning') {
            //$msg = "your warning message";
        } else {
            //$msg = "your message";
        }
    }

    // Page Render event
    public function pageRender()
    {
        //Log("Page Render");
    }

    // Page Data Rendering event
    public function pageDataRendering(&$header)
    {
        // Example:
        //$header = "your header";
    }

    // Page Data Rendered event
    public function pageDataRendered(&$footer)
    {
        // Example:
        //$footer = "your footer";
    }

    // Form Custom Validate event
    public function formCustomValidate(&$customError)
    {
        // Return error message in $customError
        return true;
    }
}
