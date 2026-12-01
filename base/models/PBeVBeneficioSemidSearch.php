<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PBeVBeneficioSemidSearch extends PBeVBeneficioSemid
{
    use MessagesTrait;

    // Page ID
    public $PageID = "search";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_be_v_beneficio_semid';

    // Page object name
    public $PageObjName = "PBeVBeneficioSemidSearch";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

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

        // Table object (p_be_v_beneficio_semid)
        if (!isset($GLOBALS["p_be_v_beneficio_semid"]) || get_class($GLOBALS["p_be_v_beneficio_semid"]) == PROJECT_NAMESPACE . "p_be_v_beneficio_semid") {
            $GLOBALS["p_be_v_beneficio_semid"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_be_v_beneficio_semid');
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
                $tbl = Container("p_be_v_beneficio_semid");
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
                    if ($pageName == "pbevbeneficiosemidview") {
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
        if ($this->isAddOrEdit()) {
            $this->numeroAta->Visible = false;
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
        $this->numeroAta->setVisibility();
        $this->pagProcesso->setVisibility();
        $this->numeroProcesso->setVisibility();
        $this->IDnumeroProcessoPai->setVisibility();
        $this->comissaoPadrao->setVisibility();
        $this->setor->setVisibility();
        $this->nmBenefPF->setVisibility();
        $this->nmInstitBenefPF->setVisibility();
        $this->nmLocalBenefPF->setVisibility();
        $this->nmInstitBenefPJ->setVisibility();
        $this->nmLocalBenefPJ->setVisibility();
        $this->nmSolic->setVisibility();
        $this->nmInstitSolic->setVisibility();
        $this->nmLocalSolic->setVisibility();
        $this->benefDeliberacaoTipo->setVisibility();
        $this->benefDeliberacaoDescricao->setVisibility();
        $this->beneTipo->setVisibility();
        $this->benefBolsaCategoria->setVisibility();
        $this->benefBolsaNivel->setVisibility();
        $this->benefAuxilioCategoria->setVisibility();
        $this->benefAuxilioNomeEvento->setVisibility();
        $this->benefQuantidade->setVisibility();
        $this->benefValorMensal->setVisibility();
        $this->benefComplMensal->setVisibility();
        $this->benefDuracao->setVisibility();
        $this->benefBolsaMoeda->setVisibility();
        $this->benefBolsaMontante->setVisibility();
        $this->benefAuxilioMoeda->setVisibility();
        $this->benefAuxilioMontante->setVisibility();
        $this->nmOrient->setVisibility();
        $this->nmInstitOrient->setVisibility();
        $this->nmLocalOrient->setVisibility();
        $this->benefViagemOrigem->setVisibility();
        $this->benefViagemDestino->setVisibility();
        $this->benefViagemTipoTrecho->setVisibility();
        $this->benefViagemPassagemMoeda->setVisibility();
        $this->benefViagemPassagemValor->setVisibility();
        $this->instit_Visitada->setVisibility();
        $this->institVisitada_local->setVisibility();
        $this->instit_Ministrante->setVisibility();
        $this->institMinistrante_local->setVisibility();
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
                    $srchStr = "pbevbeneficiosemidlist" . "?" . $srchStr;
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
        $this->buildSearchUrl($srchUrl, $this->numeroAta); // numeroAta
        $this->buildSearchUrl($srchUrl, $this->pagProcesso); // pagProcesso
        $this->buildSearchUrl($srchUrl, $this->numeroProcesso); // numeroProcesso
        $this->buildSearchUrl($srchUrl, $this->IDnumeroProcessoPai); // IDnumeroProcessoPai
        $this->buildSearchUrl($srchUrl, $this->comissaoPadrao); // comissaoPadrao
        $this->buildSearchUrl($srchUrl, $this->setor); // setor
        $this->buildSearchUrl($srchUrl, $this->nmBenefPF); // nmBenefPF
        $this->buildSearchUrl($srchUrl, $this->nmInstitBenefPF); // nmInstitBenefPF
        $this->buildSearchUrl($srchUrl, $this->nmLocalBenefPF); // nmLocalBenefPF
        $this->buildSearchUrl($srchUrl, $this->nmInstitBenefPJ); // nmInstitBenefPJ
        $this->buildSearchUrl($srchUrl, $this->nmLocalBenefPJ); // nmLocalBenefPJ
        $this->buildSearchUrl($srchUrl, $this->nmSolic); // nmSolic
        $this->buildSearchUrl($srchUrl, $this->nmInstitSolic); // nmInstitSolic
        $this->buildSearchUrl($srchUrl, $this->nmLocalSolic); // nmLocalSolic
        $this->buildSearchUrl($srchUrl, $this->benefDeliberacaoTipo); // benefDeliberacaoTipo
        $this->buildSearchUrl($srchUrl, $this->benefDeliberacaoDescricao); // benefDeliberacaoDescricao
        $this->buildSearchUrl($srchUrl, $this->beneTipo); // beneTipo
        $this->buildSearchUrl($srchUrl, $this->benefBolsaCategoria); // benefBolsaCategoria
        $this->buildSearchUrl($srchUrl, $this->benefBolsaNivel); // benefBolsaNivel
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioCategoria); // benefAuxilioCategoria
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioNomeEvento); // benefAuxilioNomeEvento
        $this->buildSearchUrl($srchUrl, $this->benefQuantidade); // benefQuantidade
        $this->buildSearchUrl($srchUrl, $this->benefValorMensal); // benefValorMensal
        $this->buildSearchUrl($srchUrl, $this->benefComplMensal); // benefComplMensal
        $this->buildSearchUrl($srchUrl, $this->benefDuracao); // benefDuracao
        $this->buildSearchUrl($srchUrl, $this->benefBolsaMoeda); // benefBolsaMoeda
        $this->buildSearchUrl($srchUrl, $this->benefBolsaMontante); // benefBolsaMontante
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioMoeda); // benefAuxilioMoeda
        $this->buildSearchUrl($srchUrl, $this->benefAuxilioMontante); // benefAuxilioMontante
        $this->buildSearchUrl($srchUrl, $this->nmOrient); // nmOrient
        $this->buildSearchUrl($srchUrl, $this->nmInstitOrient); // nmInstitOrient
        $this->buildSearchUrl($srchUrl, $this->nmLocalOrient); // nmLocalOrient
        $this->buildSearchUrl($srchUrl, $this->benefViagemOrigem); // benefViagemOrigem
        $this->buildSearchUrl($srchUrl, $this->benefViagemDestino); // benefViagemDestino
        $this->buildSearchUrl($srchUrl, $this->benefViagemTipoTrecho); // benefViagemTipoTrecho
        $this->buildSearchUrl($srchUrl, $this->benefViagemPassagemMoeda); // benefViagemPassagemMoeda
        $this->buildSearchUrl($srchUrl, $this->benefViagemPassagemValor); // benefViagemPassagemValor
        $this->buildSearchUrl($srchUrl, $this->instit_Visitada); // instit_Visitada
        $this->buildSearchUrl($srchUrl, $this->institVisitada_local); // institVisitada_local
        $this->buildSearchUrl($srchUrl, $this->instit_Ministrante); // instit_Ministrante
        $this->buildSearchUrl($srchUrl, $this->institMinistrante_local); // institMinistrante_local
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

        // numeroAta
        if ($this->numeroAta->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // pagProcesso
        if ($this->pagProcesso->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // numeroProcesso
        if ($this->numeroProcesso->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // IDnumeroProcessoPai
        if ($this->IDnumeroProcessoPai->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // comissaoPadrao
        if ($this->comissaoPadrao->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // setor
        if ($this->setor->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmBenefPF
        if ($this->nmBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmInstitBenefPF
        if ($this->nmInstitBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmLocalBenefPF
        if ($this->nmLocalBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmInstitBenefPJ
        if ($this->nmInstitBenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmLocalBenefPJ
        if ($this->nmLocalBenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmSolic
        if ($this->nmSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmInstitSolic
        if ($this->nmInstitSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmLocalSolic
        if ($this->nmLocalSolic->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefDeliberacaoTipo
        if ($this->benefDeliberacaoTipo->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefDeliberacaoDescricao
        if ($this->benefDeliberacaoDescricao->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // beneTipo
        if ($this->beneTipo->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefBolsaCategoria
        if ($this->benefBolsaCategoria->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefBolsaNivel
        if ($this->benefBolsaNivel->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefAuxilioCategoria
        if ($this->benefAuxilioCategoria->AdvancedSearch->get()) {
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

        // benefBolsaMoeda
        if ($this->benefBolsaMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefBolsaMontante
        if ($this->benefBolsaMontante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefAuxilioMoeda
        if ($this->benefAuxilioMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefAuxilioMontante
        if ($this->benefAuxilioMontante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmOrient
        if ($this->nmOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmInstitOrient
        if ($this->nmInstitOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmLocalOrient
        if ($this->nmLocalOrient->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemOrigem
        if ($this->benefViagemOrigem->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemDestino
        if ($this->benefViagemDestino->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemTipoTrecho
        if ($this->benefViagemTipoTrecho->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemPassagemMoeda
        if ($this->benefViagemPassagemMoeda->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // benefViagemPassagemValor
        if ($this->benefViagemPassagemValor->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // instit_Visitada
        if ($this->instit_Visitada->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // institVisitada_local
        if ($this->institVisitada_local->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // instit_Ministrante
        if ($this->instit_Ministrante->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // institMinistrante_local
        if ($this->institMinistrante_local->AdvancedSearch->get()) {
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

        // numeroAta
        $this->numeroAta->RowCssClass = "row";

        // pagProcesso
        $this->pagProcesso->RowCssClass = "row";

        // numeroProcesso
        $this->numeroProcesso->RowCssClass = "row";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->RowCssClass = "row";

        // comissaoPadrao
        $this->comissaoPadrao->RowCssClass = "row";

        // setor
        $this->setor->RowCssClass = "row";

        // nmBenefPF
        $this->nmBenefPF->RowCssClass = "row";

        // nmInstitBenefPF
        $this->nmInstitBenefPF->RowCssClass = "row";

        // nmLocalBenefPF
        $this->nmLocalBenefPF->RowCssClass = "row";

        // nmInstitBenefPJ
        $this->nmInstitBenefPJ->RowCssClass = "row";

        // nmLocalBenefPJ
        $this->nmLocalBenefPJ->RowCssClass = "row";

        // nmSolic
        $this->nmSolic->RowCssClass = "row";

        // nmInstitSolic
        $this->nmInstitSolic->RowCssClass = "row";

        // nmLocalSolic
        $this->nmLocalSolic->RowCssClass = "row";

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo->RowCssClass = "row";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->RowCssClass = "row";

        // beneTipo
        $this->beneTipo->RowCssClass = "row";

        // benefBolsaCategoria
        $this->benefBolsaCategoria->RowCssClass = "row";

        // benefBolsaNivel
        $this->benefBolsaNivel->RowCssClass = "row";

        // benefAuxilioCategoria
        $this->benefAuxilioCategoria->RowCssClass = "row";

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

        // benefBolsaMoeda
        $this->benefBolsaMoeda->RowCssClass = "row";

        // benefBolsaMontante
        $this->benefBolsaMontante->RowCssClass = "row";

        // benefAuxilioMoeda
        $this->benefAuxilioMoeda->RowCssClass = "row";

        // benefAuxilioMontante
        $this->benefAuxilioMontante->RowCssClass = "row";

        // nmOrient
        $this->nmOrient->RowCssClass = "row";

        // nmInstitOrient
        $this->nmInstitOrient->RowCssClass = "row";

        // nmLocalOrient
        $this->nmLocalOrient->RowCssClass = "row";

        // benefViagemOrigem
        $this->benefViagemOrigem->RowCssClass = "row";

        // benefViagemDestino
        $this->benefViagemDestino->RowCssClass = "row";

        // benefViagemTipoTrecho
        $this->benefViagemTipoTrecho->RowCssClass = "row";

        // benefViagemPassagemMoeda
        $this->benefViagemPassagemMoeda->RowCssClass = "row";

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->RowCssClass = "row";

        // instit_Visitada
        $this->instit_Visitada->RowCssClass = "row";

        // institVisitada_local
        $this->institVisitada_local->RowCssClass = "row";

        // instit_Ministrante
        $this->instit_Ministrante->RowCssClass = "row";

        // institMinistrante_local
        $this->institMinistrante_local->RowCssClass = "row";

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

            // numeroAta
            $this->numeroAta->ViewValue = $this->numeroAta->CurrentValue;
            $this->numeroAta->ViewCustomAttributes = "";

            // pagProcesso
            $this->pagProcesso->ViewValue = $this->pagProcesso->CurrentValue;
            $this->pagProcesso->ViewValue = FormatNumber($this->pagProcesso->ViewValue, $this->pagProcesso->formatPattern());
            $this->pagProcesso->ViewCustomAttributes = "";

            // numeroProcesso
            $this->numeroProcesso->ViewValue = $this->numeroProcesso->CurrentValue;
            $this->numeroProcesso->ViewCustomAttributes = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->ViewValue = $this->IDnumeroProcessoPai->CurrentValue;
            $this->IDnumeroProcessoPai->ViewValue = FormatNumber($this->IDnumeroProcessoPai->ViewValue, $this->IDnumeroProcessoPai->formatPattern());
            $this->IDnumeroProcessoPai->ViewCustomAttributes = "";

            // comissaoPadrao
            $this->comissaoPadrao->ViewValue = $this->comissaoPadrao->CurrentValue;
            $this->comissaoPadrao->ViewCustomAttributes = "";

            // setor
            $this->setor->ViewValue = $this->setor->CurrentValue;
            $this->setor->ViewCustomAttributes = "";

            // nmBenefPF
            $this->nmBenefPF->ViewValue = $this->nmBenefPF->CurrentValue;
            $this->nmBenefPF->ViewCustomAttributes = "";

            // nmInstitBenefPF
            $this->nmInstitBenefPF->ViewValue = $this->nmInstitBenefPF->CurrentValue;
            $this->nmInstitBenefPF->ViewCustomAttributes = "";

            // nmLocalBenefPF
            $this->nmLocalBenefPF->ViewValue = $this->nmLocalBenefPF->CurrentValue;
            $this->nmLocalBenefPF->ViewCustomAttributes = "";

            // nmInstitBenefPJ
            $this->nmInstitBenefPJ->ViewValue = $this->nmInstitBenefPJ->CurrentValue;
            $this->nmInstitBenefPJ->ViewCustomAttributes = "";

            // nmLocalBenefPJ
            $this->nmLocalBenefPJ->ViewValue = $this->nmLocalBenefPJ->CurrentValue;
            $this->nmLocalBenefPJ->ViewCustomAttributes = "";

            // nmSolic
            $this->nmSolic->ViewValue = $this->nmSolic->CurrentValue;
            $this->nmSolic->ViewCustomAttributes = "";

            // nmInstitSolic
            $this->nmInstitSolic->ViewValue = $this->nmInstitSolic->CurrentValue;
            $this->nmInstitSolic->ViewCustomAttributes = "";

            // nmLocalSolic
            $this->nmLocalSolic->ViewValue = $this->nmLocalSolic->CurrentValue;
            $this->nmLocalSolic->ViewCustomAttributes = "";

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->ViewValue = $this->benefDeliberacaoTipo->CurrentValue;
            $this->benefDeliberacaoTipo->ViewCustomAttributes = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->ViewValue = $this->benefDeliberacaoDescricao->CurrentValue;
            $this->benefDeliberacaoDescricao->ViewCustomAttributes = "";

            // beneTipo
            $this->beneTipo->ViewValue = $this->beneTipo->CurrentValue;
            $this->beneTipo->ViewCustomAttributes = "";

            // benefBolsaCategoria
            $this->benefBolsaCategoria->ViewValue = $this->benefBolsaCategoria->CurrentValue;
            $this->benefBolsaCategoria->ViewCustomAttributes = "";

            // benefBolsaNivel
            $this->benefBolsaNivel->ViewValue = $this->benefBolsaNivel->CurrentValue;
            $this->benefBolsaNivel->ViewCustomAttributes = "";

            // benefAuxilioCategoria
            $this->benefAuxilioCategoria->ViewValue = $this->benefAuxilioCategoria->CurrentValue;
            $this->benefAuxilioCategoria->ViewCustomAttributes = "";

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

            // benefBolsaMoeda
            $this->benefBolsaMoeda->ViewValue = $this->benefBolsaMoeda->CurrentValue;
            $this->benefBolsaMoeda->ViewCustomAttributes = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->ViewValue = $this->benefBolsaMontante->CurrentValue;
            $this->benefBolsaMontante->ViewValue = FormatNumber($this->benefBolsaMontante->ViewValue, $this->benefBolsaMontante->formatPattern());
            $this->benefBolsaMontante->ViewCustomAttributes = "";

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->ViewValue = $this->benefAuxilioMoeda->CurrentValue;
            $this->benefAuxilioMoeda->ViewCustomAttributes = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->ViewValue = $this->benefAuxilioMontante->CurrentValue;
            $this->benefAuxilioMontante->ViewValue = FormatNumber($this->benefAuxilioMontante->ViewValue, $this->benefAuxilioMontante->formatPattern());
            $this->benefAuxilioMontante->ViewCustomAttributes = "";

            // nmOrient
            $this->nmOrient->ViewValue = $this->nmOrient->CurrentValue;
            $this->nmOrient->ViewCustomAttributes = "";

            // nmInstitOrient
            $this->nmInstitOrient->ViewValue = $this->nmInstitOrient->CurrentValue;
            $this->nmInstitOrient->ViewCustomAttributes = "";

            // nmLocalOrient
            $this->nmLocalOrient->ViewValue = $this->nmLocalOrient->CurrentValue;
            $this->nmLocalOrient->ViewCustomAttributes = "";

            // benefViagemOrigem
            $this->benefViagemOrigem->ViewValue = $this->benefViagemOrigem->CurrentValue;
            $this->benefViagemOrigem->ViewCustomAttributes = "";

            // benefViagemDestino
            $this->benefViagemDestino->ViewValue = $this->benefViagemDestino->CurrentValue;
            $this->benefViagemDestino->ViewCustomAttributes = "";

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->ViewValue = $this->benefViagemTipoTrecho->CurrentValue;
            $this->benefViagemTipoTrecho->ViewCustomAttributes = "";

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->ViewValue = $this->benefViagemPassagemMoeda->CurrentValue;
            $this->benefViagemPassagemMoeda->ViewCustomAttributes = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->ViewValue = $this->benefViagemPassagemValor->CurrentValue;
            $this->benefViagemPassagemValor->ViewValue = FormatNumber($this->benefViagemPassagemValor->ViewValue, $this->benefViagemPassagemValor->formatPattern());
            $this->benefViagemPassagemValor->ViewCustomAttributes = "";

            // instit_Visitada
            $this->instit_Visitada->ViewValue = $this->instit_Visitada->CurrentValue;
            $this->instit_Visitada->ViewCustomAttributes = "";

            // institVisitada_local
            $this->institVisitada_local->ViewValue = $this->institVisitada_local->CurrentValue;
            $this->institVisitada_local->ViewCustomAttributes = "";

            // instit_Ministrante
            $this->instit_Ministrante->ViewValue = $this->instit_Ministrante->CurrentValue;
            $this->instit_Ministrante->ViewCustomAttributes = "";

            // institMinistrante_local
            $this->institMinistrante_local->ViewValue = $this->institMinistrante_local->CurrentValue;
            $this->institMinistrante_local->ViewCustomAttributes = "";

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

            // numeroAta
            $this->numeroAta->LinkCustomAttributes = "";
            $this->numeroAta->HrefValue = "";
            $this->numeroAta->TooltipValue = "";

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";
            $this->pagProcesso->TooltipValue = "";

            // numeroProcesso
            $this->numeroProcesso->LinkCustomAttributes = "";
            $this->numeroProcesso->HrefValue = "";
            $this->numeroProcesso->TooltipValue = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
            $this->IDnumeroProcessoPai->HrefValue = "";
            $this->IDnumeroProcessoPai->TooltipValue = "";

            // comissaoPadrao
            $this->comissaoPadrao->LinkCustomAttributes = "";
            $this->comissaoPadrao->HrefValue = "";
            $this->comissaoPadrao->TooltipValue = "";

            // setor
            $this->setor->LinkCustomAttributes = "";
            $this->setor->HrefValue = "";
            $this->setor->TooltipValue = "";

            // nmBenefPF
            $this->nmBenefPF->LinkCustomAttributes = "";
            $this->nmBenefPF->HrefValue = "";
            $this->nmBenefPF->TooltipValue = "";

            // nmInstitBenefPF
            $this->nmInstitBenefPF->LinkCustomAttributes = "";
            $this->nmInstitBenefPF->HrefValue = "";
            $this->nmInstitBenefPF->TooltipValue = "";

            // nmLocalBenefPF
            $this->nmLocalBenefPF->LinkCustomAttributes = "";
            $this->nmLocalBenefPF->HrefValue = "";
            $this->nmLocalBenefPF->TooltipValue = "";

            // nmInstitBenefPJ
            $this->nmInstitBenefPJ->LinkCustomAttributes = "";
            $this->nmInstitBenefPJ->HrefValue = "";
            $this->nmInstitBenefPJ->TooltipValue = "";

            // nmLocalBenefPJ
            $this->nmLocalBenefPJ->LinkCustomAttributes = "";
            $this->nmLocalBenefPJ->HrefValue = "";
            $this->nmLocalBenefPJ->TooltipValue = "";

            // nmSolic
            $this->nmSolic->LinkCustomAttributes = "";
            $this->nmSolic->HrefValue = "";
            $this->nmSolic->TooltipValue = "";

            // nmInstitSolic
            $this->nmInstitSolic->LinkCustomAttributes = "";
            $this->nmInstitSolic->HrefValue = "";
            $this->nmInstitSolic->TooltipValue = "";

            // nmLocalSolic
            $this->nmLocalSolic->LinkCustomAttributes = "";
            $this->nmLocalSolic->HrefValue = "";
            $this->nmLocalSolic->TooltipValue = "";

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->benefDeliberacaoTipo->HrefValue = "";
            $this->benefDeliberacaoTipo->TooltipValue = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";
            $this->benefDeliberacaoDescricao->TooltipValue = "";

            // beneTipo
            $this->beneTipo->LinkCustomAttributes = "";
            $this->beneTipo->HrefValue = "";
            $this->beneTipo->TooltipValue = "";

            // benefBolsaCategoria
            $this->benefBolsaCategoria->LinkCustomAttributes = "";
            $this->benefBolsaCategoria->HrefValue = "";
            $this->benefBolsaCategoria->TooltipValue = "";

            // benefBolsaNivel
            $this->benefBolsaNivel->LinkCustomAttributes = "";
            $this->benefBolsaNivel->HrefValue = "";
            $this->benefBolsaNivel->TooltipValue = "";

            // benefAuxilioCategoria
            $this->benefAuxilioCategoria->LinkCustomAttributes = "";
            $this->benefAuxilioCategoria->HrefValue = "";
            $this->benefAuxilioCategoria->TooltipValue = "";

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

            // benefBolsaMoeda
            $this->benefBolsaMoeda->LinkCustomAttributes = "";
            $this->benefBolsaMoeda->HrefValue = "";
            $this->benefBolsaMoeda->TooltipValue = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";
            $this->benefBolsaMontante->TooltipValue = "";

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->LinkCustomAttributes = "";
            $this->benefAuxilioMoeda->HrefValue = "";
            $this->benefAuxilioMoeda->TooltipValue = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";
            $this->benefAuxilioMontante->TooltipValue = "";

            // nmOrient
            $this->nmOrient->LinkCustomAttributes = "";
            $this->nmOrient->HrefValue = "";
            $this->nmOrient->TooltipValue = "";

            // nmInstitOrient
            $this->nmInstitOrient->LinkCustomAttributes = "";
            $this->nmInstitOrient->HrefValue = "";
            $this->nmInstitOrient->TooltipValue = "";

            // nmLocalOrient
            $this->nmLocalOrient->LinkCustomAttributes = "";
            $this->nmLocalOrient->HrefValue = "";
            $this->nmLocalOrient->TooltipValue = "";

            // benefViagemOrigem
            $this->benefViagemOrigem->LinkCustomAttributes = "";
            $this->benefViagemOrigem->HrefValue = "";
            $this->benefViagemOrigem->TooltipValue = "";

            // benefViagemDestino
            $this->benefViagemDestino->LinkCustomAttributes = "";
            $this->benefViagemDestino->HrefValue = "";
            $this->benefViagemDestino->TooltipValue = "";

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->benefViagemTipoTrecho->HrefValue = "";
            $this->benefViagemTipoTrecho->TooltipValue = "";

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->benefViagemPassagemMoeda->HrefValue = "";
            $this->benefViagemPassagemMoeda->TooltipValue = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";
            $this->benefViagemPassagemValor->TooltipValue = "";

            // instit_Visitada
            $this->instit_Visitada->LinkCustomAttributes = "";
            $this->instit_Visitada->HrefValue = "";
            $this->instit_Visitada->TooltipValue = "";

            // institVisitada_local
            $this->institVisitada_local->LinkCustomAttributes = "";
            $this->institVisitada_local->HrefValue = "";
            $this->institVisitada_local->TooltipValue = "";

            // instit_Ministrante
            $this->instit_Ministrante->LinkCustomAttributes = "";
            $this->instit_Ministrante->HrefValue = "";
            $this->instit_Ministrante->TooltipValue = "";

            // institMinistrante_local
            $this->institMinistrante_local->LinkCustomAttributes = "";
            $this->institMinistrante_local->HrefValue = "";
            $this->institMinistrante_local->TooltipValue = "";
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

            // numeroAta
            $this->numeroAta->setupEditAttributes();
            $this->numeroAta->EditCustomAttributes = "";
            $this->numeroAta->EditValue = HtmlEncode($this->numeroAta->AdvancedSearch->SearchValue);

            // pagProcesso
            $this->pagProcesso->setupEditAttributes();
            $this->pagProcesso->EditCustomAttributes = "";
            $this->pagProcesso->EditValue = HtmlEncode($this->pagProcesso->AdvancedSearch->SearchValue);

            // numeroProcesso
            $this->numeroProcesso->setupEditAttributes();
            $this->numeroProcesso->EditCustomAttributes = "";
            if (!$this->numeroProcesso->Raw) {
                $this->numeroProcesso->AdvancedSearch->SearchValue = HtmlDecode($this->numeroProcesso->AdvancedSearch->SearchValue);
            }
            $this->numeroProcesso->EditValue = HtmlEncode($this->numeroProcesso->AdvancedSearch->SearchValue);

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->setupEditAttributes();
            $this->IDnumeroProcessoPai->EditCustomAttributes = "";
            $this->IDnumeroProcessoPai->EditValue = HtmlEncode($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue);

            // comissaoPadrao
            $this->comissaoPadrao->setupEditAttributes();
            $this->comissaoPadrao->EditCustomAttributes = "";
            if (!$this->comissaoPadrao->Raw) {
                $this->comissaoPadrao->AdvancedSearch->SearchValue = HtmlDecode($this->comissaoPadrao->AdvancedSearch->SearchValue);
            }
            $this->comissaoPadrao->EditValue = HtmlEncode($this->comissaoPadrao->AdvancedSearch->SearchValue);

            // setor
            $this->setor->setupEditAttributes();
            $this->setor->EditCustomAttributes = "";
            if (!$this->setor->Raw) {
                $this->setor->AdvancedSearch->SearchValue = HtmlDecode($this->setor->AdvancedSearch->SearchValue);
            }
            $this->setor->EditValue = HtmlEncode($this->setor->AdvancedSearch->SearchValue);

            // nmBenefPF
            $this->nmBenefPF->setupEditAttributes();
            $this->nmBenefPF->EditCustomAttributes = "";
            if (!$this->nmBenefPF->Raw) {
                $this->nmBenefPF->AdvancedSearch->SearchValue = HtmlDecode($this->nmBenefPF->AdvancedSearch->SearchValue);
            }
            $this->nmBenefPF->EditValue = HtmlEncode($this->nmBenefPF->AdvancedSearch->SearchValue);

            // nmInstitBenefPF
            $this->nmInstitBenefPF->setupEditAttributes();
            $this->nmInstitBenefPF->EditCustomAttributes = "";
            $this->nmInstitBenefPF->EditValue = HtmlEncode($this->nmInstitBenefPF->AdvancedSearch->SearchValue);

            // nmLocalBenefPF
            $this->nmLocalBenefPF->setupEditAttributes();
            $this->nmLocalBenefPF->EditCustomAttributes = "";
            if (!$this->nmLocalBenefPF->Raw) {
                $this->nmLocalBenefPF->AdvancedSearch->SearchValue = HtmlDecode($this->nmLocalBenefPF->AdvancedSearch->SearchValue);
            }
            $this->nmLocalBenefPF->EditValue = HtmlEncode($this->nmLocalBenefPF->AdvancedSearch->SearchValue);

            // nmInstitBenefPJ
            $this->nmInstitBenefPJ->setupEditAttributes();
            $this->nmInstitBenefPJ->EditCustomAttributes = "";
            $this->nmInstitBenefPJ->EditValue = HtmlEncode($this->nmInstitBenefPJ->AdvancedSearch->SearchValue);

            // nmLocalBenefPJ
            $this->nmLocalBenefPJ->setupEditAttributes();
            $this->nmLocalBenefPJ->EditCustomAttributes = "";
            if (!$this->nmLocalBenefPJ->Raw) {
                $this->nmLocalBenefPJ->AdvancedSearch->SearchValue = HtmlDecode($this->nmLocalBenefPJ->AdvancedSearch->SearchValue);
            }
            $this->nmLocalBenefPJ->EditValue = HtmlEncode($this->nmLocalBenefPJ->AdvancedSearch->SearchValue);

            // nmSolic
            $this->nmSolic->setupEditAttributes();
            $this->nmSolic->EditCustomAttributes = "";
            if (!$this->nmSolic->Raw) {
                $this->nmSolic->AdvancedSearch->SearchValue = HtmlDecode($this->nmSolic->AdvancedSearch->SearchValue);
            }
            $this->nmSolic->EditValue = HtmlEncode($this->nmSolic->AdvancedSearch->SearchValue);

            // nmInstitSolic
            $this->nmInstitSolic->setupEditAttributes();
            $this->nmInstitSolic->EditCustomAttributes = "";
            $this->nmInstitSolic->EditValue = HtmlEncode($this->nmInstitSolic->AdvancedSearch->SearchValue);

            // nmLocalSolic
            $this->nmLocalSolic->setupEditAttributes();
            $this->nmLocalSolic->EditCustomAttributes = "";
            if (!$this->nmLocalSolic->Raw) {
                $this->nmLocalSolic->AdvancedSearch->SearchValue = HtmlDecode($this->nmLocalSolic->AdvancedSearch->SearchValue);
            }
            $this->nmLocalSolic->EditValue = HtmlEncode($this->nmLocalSolic->AdvancedSearch->SearchValue);

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->setupEditAttributes();
            $this->benefDeliberacaoTipo->EditCustomAttributes = "";
            if (!$this->benefDeliberacaoTipo->Raw) {
                $this->benefDeliberacaoTipo->AdvancedSearch->SearchValue = HtmlDecode($this->benefDeliberacaoTipo->AdvancedSearch->SearchValue);
            }
            $this->benefDeliberacaoTipo->EditValue = HtmlEncode($this->benefDeliberacaoTipo->AdvancedSearch->SearchValue);

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->setupEditAttributes();
            $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
            $this->benefDeliberacaoDescricao->EditValue = HtmlEncode($this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue);

            // beneTipo
            $this->beneTipo->setupEditAttributes();
            $this->beneTipo->EditCustomAttributes = "";
            if (!$this->beneTipo->Raw) {
                $this->beneTipo->AdvancedSearch->SearchValue = HtmlDecode($this->beneTipo->AdvancedSearch->SearchValue);
            }
            $this->beneTipo->EditValue = HtmlEncode($this->beneTipo->AdvancedSearch->SearchValue);

            // benefBolsaCategoria
            $this->benefBolsaCategoria->setupEditAttributes();
            $this->benefBolsaCategoria->EditCustomAttributes = "";
            if (!$this->benefBolsaCategoria->Raw) {
                $this->benefBolsaCategoria->AdvancedSearch->SearchValue = HtmlDecode($this->benefBolsaCategoria->AdvancedSearch->SearchValue);
            }
            $this->benefBolsaCategoria->EditValue = HtmlEncode($this->benefBolsaCategoria->AdvancedSearch->SearchValue);

            // benefBolsaNivel
            $this->benefBolsaNivel->setupEditAttributes();
            $this->benefBolsaNivel->EditCustomAttributes = "";
            if (!$this->benefBolsaNivel->Raw) {
                $this->benefBolsaNivel->AdvancedSearch->SearchValue = HtmlDecode($this->benefBolsaNivel->AdvancedSearch->SearchValue);
            }
            $this->benefBolsaNivel->EditValue = HtmlEncode($this->benefBolsaNivel->AdvancedSearch->SearchValue);

            // benefAuxilioCategoria
            $this->benefAuxilioCategoria->setupEditAttributes();
            $this->benefAuxilioCategoria->EditCustomAttributes = "";
            if (!$this->benefAuxilioCategoria->Raw) {
                $this->benefAuxilioCategoria->AdvancedSearch->SearchValue = HtmlDecode($this->benefAuxilioCategoria->AdvancedSearch->SearchValue);
            }
            $this->benefAuxilioCategoria->EditValue = HtmlEncode($this->benefAuxilioCategoria->AdvancedSearch->SearchValue);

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

            // benefBolsaMoeda
            $this->benefBolsaMoeda->setupEditAttributes();
            $this->benefBolsaMoeda->EditCustomAttributes = "";
            if (!$this->benefBolsaMoeda->Raw) {
                $this->benefBolsaMoeda->AdvancedSearch->SearchValue = HtmlDecode($this->benefBolsaMoeda->AdvancedSearch->SearchValue);
            }
            $this->benefBolsaMoeda->EditValue = HtmlEncode($this->benefBolsaMoeda->AdvancedSearch->SearchValue);

            // benefBolsaMontante
            $this->benefBolsaMontante->setupEditAttributes();
            $this->benefBolsaMontante->EditCustomAttributes = "";
            $this->benefBolsaMontante->EditValue = HtmlEncode($this->benefBolsaMontante->AdvancedSearch->SearchValue);

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->setupEditAttributes();
            $this->benefAuxilioMoeda->EditCustomAttributes = "";
            if (!$this->benefAuxilioMoeda->Raw) {
                $this->benefAuxilioMoeda->AdvancedSearch->SearchValue = HtmlDecode($this->benefAuxilioMoeda->AdvancedSearch->SearchValue);
            }
            $this->benefAuxilioMoeda->EditValue = HtmlEncode($this->benefAuxilioMoeda->AdvancedSearch->SearchValue);

            // benefAuxilioMontante
            $this->benefAuxilioMontante->setupEditAttributes();
            $this->benefAuxilioMontante->EditCustomAttributes = "";
            $this->benefAuxilioMontante->EditValue = HtmlEncode($this->benefAuxilioMontante->AdvancedSearch->SearchValue);

            // nmOrient
            $this->nmOrient->setupEditAttributes();
            $this->nmOrient->EditCustomAttributes = "";
            if (!$this->nmOrient->Raw) {
                $this->nmOrient->AdvancedSearch->SearchValue = HtmlDecode($this->nmOrient->AdvancedSearch->SearchValue);
            }
            $this->nmOrient->EditValue = HtmlEncode($this->nmOrient->AdvancedSearch->SearchValue);

            // nmInstitOrient
            $this->nmInstitOrient->setupEditAttributes();
            $this->nmInstitOrient->EditCustomAttributes = "";
            $this->nmInstitOrient->EditValue = HtmlEncode($this->nmInstitOrient->AdvancedSearch->SearchValue);

            // nmLocalOrient
            $this->nmLocalOrient->setupEditAttributes();
            $this->nmLocalOrient->EditCustomAttributes = "";
            if (!$this->nmLocalOrient->Raw) {
                $this->nmLocalOrient->AdvancedSearch->SearchValue = HtmlDecode($this->nmLocalOrient->AdvancedSearch->SearchValue);
            }
            $this->nmLocalOrient->EditValue = HtmlEncode($this->nmLocalOrient->AdvancedSearch->SearchValue);

            // benefViagemOrigem
            $this->benefViagemOrigem->setupEditAttributes();
            $this->benefViagemOrigem->EditCustomAttributes = "";
            if (!$this->benefViagemOrigem->Raw) {
                $this->benefViagemOrigem->AdvancedSearch->SearchValue = HtmlDecode($this->benefViagemOrigem->AdvancedSearch->SearchValue);
            }
            $this->benefViagemOrigem->EditValue = HtmlEncode($this->benefViagemOrigem->AdvancedSearch->SearchValue);

            // benefViagemDestino
            $this->benefViagemDestino->setupEditAttributes();
            $this->benefViagemDestino->EditCustomAttributes = "";
            if (!$this->benefViagemDestino->Raw) {
                $this->benefViagemDestino->AdvancedSearch->SearchValue = HtmlDecode($this->benefViagemDestino->AdvancedSearch->SearchValue);
            }
            $this->benefViagemDestino->EditValue = HtmlEncode($this->benefViagemDestino->AdvancedSearch->SearchValue);

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->setupEditAttributes();
            $this->benefViagemTipoTrecho->EditCustomAttributes = "";
            if (!$this->benefViagemTipoTrecho->Raw) {
                $this->benefViagemTipoTrecho->AdvancedSearch->SearchValue = HtmlDecode($this->benefViagemTipoTrecho->AdvancedSearch->SearchValue);
            }
            $this->benefViagemTipoTrecho->EditValue = HtmlEncode($this->benefViagemTipoTrecho->AdvancedSearch->SearchValue);

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->setupEditAttributes();
            $this->benefViagemPassagemMoeda->EditCustomAttributes = "";
            if (!$this->benefViagemPassagemMoeda->Raw) {
                $this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue = HtmlDecode($this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue);
            }
            $this->benefViagemPassagemMoeda->EditValue = HtmlEncode($this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue);

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->setupEditAttributes();
            $this->benefViagemPassagemValor->EditCustomAttributes = "";
            $this->benefViagemPassagemValor->EditValue = HtmlEncode($this->benefViagemPassagemValor->AdvancedSearch->SearchValue);

            // instit_Visitada
            $this->instit_Visitada->setupEditAttributes();
            $this->instit_Visitada->EditCustomAttributes = "";
            $this->instit_Visitada->EditValue = HtmlEncode($this->instit_Visitada->AdvancedSearch->SearchValue);

            // institVisitada_local
            $this->institVisitada_local->setupEditAttributes();
            $this->institVisitada_local->EditCustomAttributes = "";
            if (!$this->institVisitada_local->Raw) {
                $this->institVisitada_local->AdvancedSearch->SearchValue = HtmlDecode($this->institVisitada_local->AdvancedSearch->SearchValue);
            }
            $this->institVisitada_local->EditValue = HtmlEncode($this->institVisitada_local->AdvancedSearch->SearchValue);

            // instit_Ministrante
            $this->instit_Ministrante->setupEditAttributes();
            $this->instit_Ministrante->EditCustomAttributes = "";
            $this->instit_Ministrante->EditValue = HtmlEncode($this->instit_Ministrante->AdvancedSearch->SearchValue);

            // institMinistrante_local
            $this->institMinistrante_local->setupEditAttributes();
            $this->institMinistrante_local->EditCustomAttributes = "";
            if (!$this->institMinistrante_local->Raw) {
                $this->institMinistrante_local->AdvancedSearch->SearchValue = HtmlDecode($this->institMinistrante_local->AdvancedSearch->SearchValue);
            }
            $this->institMinistrante_local->EditValue = HtmlEncode($this->institMinistrante_local->AdvancedSearch->SearchValue);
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
        if (!CheckInteger($this->numeroAta->AdvancedSearch->SearchValue)) {
            $this->numeroAta->addErrorMessage($this->numeroAta->getErrorMessage(false));
        }
        if (!CheckInteger($this->pagProcesso->AdvancedSearch->SearchValue)) {
            $this->pagProcesso->addErrorMessage($this->pagProcesso->getErrorMessage(false));
        }
        if (!CheckInteger($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue)) {
            $this->IDnumeroProcessoPai->addErrorMessage($this->IDnumeroProcessoPai->getErrorMessage(false));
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
        $this->numeroAta->AdvancedSearch->load();
        $this->pagProcesso->AdvancedSearch->load();
        $this->numeroProcesso->AdvancedSearch->load();
        $this->IDnumeroProcessoPai->AdvancedSearch->load();
        $this->comissaoPadrao->AdvancedSearch->load();
        $this->setor->AdvancedSearch->load();
        $this->nmBenefPF->AdvancedSearch->load();
        $this->nmInstitBenefPF->AdvancedSearch->load();
        $this->nmLocalBenefPF->AdvancedSearch->load();
        $this->nmInstitBenefPJ->AdvancedSearch->load();
        $this->nmLocalBenefPJ->AdvancedSearch->load();
        $this->nmSolic->AdvancedSearch->load();
        $this->nmInstitSolic->AdvancedSearch->load();
        $this->nmLocalSolic->AdvancedSearch->load();
        $this->benefDeliberacaoTipo->AdvancedSearch->load();
        $this->benefDeliberacaoDescricao->AdvancedSearch->load();
        $this->beneTipo->AdvancedSearch->load();
        $this->benefBolsaCategoria->AdvancedSearch->load();
        $this->benefBolsaNivel->AdvancedSearch->load();
        $this->benefAuxilioCategoria->AdvancedSearch->load();
        $this->benefAuxilioNomeEvento->AdvancedSearch->load();
        $this->benefQuantidade->AdvancedSearch->load();
        $this->benefValorMensal->AdvancedSearch->load();
        $this->benefComplMensal->AdvancedSearch->load();
        $this->benefDuracao->AdvancedSearch->load();
        $this->benefBolsaMoeda->AdvancedSearch->load();
        $this->benefBolsaMontante->AdvancedSearch->load();
        $this->benefAuxilioMoeda->AdvancedSearch->load();
        $this->benefAuxilioMontante->AdvancedSearch->load();
        $this->nmOrient->AdvancedSearch->load();
        $this->nmInstitOrient->AdvancedSearch->load();
        $this->nmLocalOrient->AdvancedSearch->load();
        $this->benefViagemOrigem->AdvancedSearch->load();
        $this->benefViagemDestino->AdvancedSearch->load();
        $this->benefViagemTipoTrecho->AdvancedSearch->load();
        $this->benefViagemPassagemMoeda->AdvancedSearch->load();
        $this->benefViagemPassagemValor->AdvancedSearch->load();
        $this->instit_Visitada->AdvancedSearch->load();
        $this->institVisitada_local->AdvancedSearch->load();
        $this->instit_Ministrante->AdvancedSearch->load();
        $this->institMinistrante_local->AdvancedSearch->load();
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("pbevbeneficiosemidlist"), "", $this->TableVar, true);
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
