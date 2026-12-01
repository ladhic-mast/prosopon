<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeVPessoaInfoSearch extends PPeVPessoaInfo
{
    use MessagesTrait;

    // Page ID
    public $PageID = "search";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_v_pessoa_info';

    // Page object name
    public $PageObjName = "PPeVPessoaInfoSearch";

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

        // Table object (p_pe_v_pessoa_info)
        if (!isset($GLOBALS["p_pe_v_pessoa_info"]) || get_class($GLOBALS["p_pe_v_pessoa_info"]) == PROJECT_NAMESPACE . "p_pe_v_pessoa_info") {
            $GLOBALS["p_pe_v_pessoa_info"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_pe_v_pessoa_info');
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
        global $OldSkipHeaderFooter, $SkipHeaderFooter;
        $SkipHeaderFooter = $OldSkipHeaderFooter;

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
                $tbl = Container("p_pe_v_pessoa_info");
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
                    if ($pageName == "ppevpessoainfoview") {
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
            $key .= @$ar['idPessoa'];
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
        global $OldSkipHeaderFooter, $SkipHeaderFooter;
        $OldSkipHeaderFooter = $SkipHeaderFooter;
        $SkipHeaderFooter = true;
        $this->idPessoa->setVisibility();
        $this->nmPessoa->setVisibility();
        $this->sexo->setVisibility();
        $this->isBenef->Visible = false;
        $this->idAreaCon->setVisibility();
        $this->areaConhecimento->Visible = false;
        $this->procNmInstitut->setVisibility();
        $this->Quant->Visible = false;
        $this->campoExtra->setVisibility();
        $this->isSolic->Visible = false;
        $this->isOrient->Visible = false;
        $this->procAno->setVisibility();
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
        $this->setupLookupOptions($this->sexo);
        $this->setupLookupOptions($this->idAreaCon);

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
                    $srchStr = "ppevpessoainfolist" . "?" . $srchStr;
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
        $this->buildSearchUrl($srchUrl, $this->idPessoa); // idPessoa
        $this->buildSearchUrl($srchUrl, $this->nmPessoa); // nmPessoa
        $this->buildSearchUrl($srchUrl, $this->sexo); // sexo
        $this->buildSearchUrl($srchUrl, $this->idAreaCon); // idAreaCon
        $this->buildSearchUrl($srchUrl, $this->procNmInstitut); // procNmInstitut
        $this->buildSearchUrl($srchUrl, $this->campoExtra); // campoExtra
        $this->buildSearchUrl($srchUrl, $this->procAno); // procAno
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

        // idPessoa
        if ($this->idPessoa->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // nmPessoa
        if ($this->nmPessoa->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // sexo
        if ($this->sexo->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // idAreaCon
        if ($this->idAreaCon->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // procNmInstitut
        if ($this->procNmInstitut->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // campoExtra
        if ($this->campoExtra->AdvancedSearch->get()) {
            $hasValue = true;
        }

        // procAno
        if ($this->procAno->AdvancedSearch->get()) {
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

        // idPessoa
        $this->idPessoa->RowCssClass = "row";

        // nmPessoa
        $this->nmPessoa->RowCssClass = "row";

        // sexo
        $this->sexo->RowCssClass = "row";

        // isBenef
        $this->isBenef->RowCssClass = "row";

        // idAreaCon
        $this->idAreaCon->RowCssClass = "row";

        // areaConhecimento
        $this->areaConhecimento->RowCssClass = "row";

        // procNmInstitut
        $this->procNmInstitut->RowCssClass = "row";

        // Quant
        $this->Quant->RowCssClass = "row";

        // campoExtra
        $this->campoExtra->RowCssClass = "row";

        // isSolic
        $this->isSolic->RowCssClass = "row";

        // isOrient
        $this->isOrient->RowCssClass = "row";

        // procAno
        $this->procAno->RowCssClass = "row";

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idPessoa
            $this->idPessoa->ViewValue = $this->idPessoa->CurrentValue;
            $this->idPessoa->ViewValue = FormatNumber($this->idPessoa->ViewValue, $this->idPessoa->formatPattern());
            $this->idPessoa->ViewCustomAttributes = "";

            // nmPessoa
            $this->nmPessoa->ViewValue = $this->nmPessoa->CurrentValue;
            $this->nmPessoa->ViewCustomAttributes = "";

            // sexo
            if (strval($this->sexo->CurrentValue) != "") {
                $this->sexo->ViewValue = $this->sexo->optionCaption($this->sexo->CurrentValue);
            } else {
                $this->sexo->ViewValue = null;
            }
            $this->sexo->ViewCustomAttributes = "";

            // isBenef
            $this->isBenef->ViewValue = $this->isBenef->CurrentValue;
            $this->isBenef->ViewValue = FormatNumber($this->isBenef->ViewValue, $this->isBenef->formatPattern());
            $this->isBenef->ViewCustomAttributes = "";

            // idAreaCon
            $curVal = strval($this->idAreaCon->CurrentValue);
            if ($curVal != "") {
                $this->idAreaCon->ViewValue = $this->idAreaCon->lookupCacheOption($curVal);
                if ($this->idAreaCon->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAreaCon`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->idAreaCon->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->idAreaCon->Lookup->renderViewRow($rswrk[0]);
                        $this->idAreaCon->ViewValue = $this->idAreaCon->displayValue($arwrk);
                    } else {
                        $this->idAreaCon->ViewValue = FormatNumber($this->idAreaCon->CurrentValue, $this->idAreaCon->formatPattern());
                    }
                }
            } else {
                $this->idAreaCon->ViewValue = null;
            }
            $this->idAreaCon->ViewCustomAttributes = "";

            // areaConhecimento
            $this->areaConhecimento->ViewValue = $this->areaConhecimento->CurrentValue;
            $this->areaConhecimento->ViewCustomAttributes = "";

            // procNmInstitut
            $this->procNmInstitut->ViewValue = $this->procNmInstitut->CurrentValue;
            $this->procNmInstitut->ViewCustomAttributes = "";

            // campoExtra
            $this->campoExtra->ViewValue = $this->campoExtra->CurrentValue;
            $this->campoExtra->ViewCustomAttributes = "";

            // procAno
            $this->procAno->ViewValue = $this->procAno->CurrentValue;
            $this->procAno->ViewValue = FormatNumber($this->procAno->ViewValue, $this->procAno->formatPattern());
            $this->procAno->ViewCustomAttributes = "";

            // idPessoa
            $this->idPessoa->LinkCustomAttributes = "";
            $this->idPessoa->HrefValue = "";
            $this->idPessoa->TooltipValue = "";

            // nmPessoa
            $this->nmPessoa->LinkCustomAttributes = "";
            $this->nmPessoa->HrefValue = "";
            $this->nmPessoa->TooltipValue = "";

            // sexo
            $this->sexo->LinkCustomAttributes = "";
            $this->sexo->HrefValue = "";
            $this->sexo->TooltipValue = "";

            // idAreaCon
            $this->idAreaCon->LinkCustomAttributes = "";
            $this->idAreaCon->HrefValue = "";
            $this->idAreaCon->TooltipValue = "";

            // procNmInstitut
            $this->procNmInstitut->LinkCustomAttributes = "";
            $this->procNmInstitut->HrefValue = "";
            $this->procNmInstitut->TooltipValue = "";

            // campoExtra
            $this->campoExtra->LinkCustomAttributes = "";
            $this->campoExtra->HrefValue = "";
            $this->campoExtra->TooltipValue = "";

            // procAno
            $this->procAno->LinkCustomAttributes = "";
            $this->procAno->HrefValue = "";
            $this->procAno->TooltipValue = "";
        } elseif ($this->RowType == ROWTYPE_SEARCH) {
            // idPessoa
            $this->idPessoa->setupEditAttributes();
            $this->idPessoa->EditCustomAttributes = "";
            $this->idPessoa->EditValue = HtmlEncode($this->idPessoa->AdvancedSearch->SearchValue);

            // nmPessoa
            $this->nmPessoa->setupEditAttributes();
            $this->nmPessoa->EditCustomAttributes = "";
            if (!$this->nmPessoa->Raw) {
                $this->nmPessoa->AdvancedSearch->SearchValue = HtmlDecode($this->nmPessoa->AdvancedSearch->SearchValue);
            }
            $this->nmPessoa->EditValue = HtmlEncode($this->nmPessoa->AdvancedSearch->SearchValue);

            // sexo
            $this->sexo->setupEditAttributes();
            $this->sexo->EditCustomAttributes = "";
            $this->sexo->EditValue = $this->sexo->options(true);

            // idAreaCon
            $this->idAreaCon->setupEditAttributes();
            $this->idAreaCon->EditCustomAttributes = "";
            $curVal = trim(strval($this->idAreaCon->AdvancedSearch->SearchValue));
            if ($curVal != "") {
                $this->idAreaCon->AdvancedSearch->ViewValue = $this->idAreaCon->lookupCacheOption($curVal);
            } else {
                $this->idAreaCon->AdvancedSearch->ViewValue = $this->idAreaCon->Lookup !== null && is_array($this->idAreaCon->lookupOptions()) ? $curVal : null;
            }
            if ($this->idAreaCon->AdvancedSearch->ViewValue !== null) { // Load from cache
                $this->idAreaCon->EditValue = array_values($this->idAreaCon->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAreaCon`" . SearchString("=", $this->idAreaCon->AdvancedSearch->SearchValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->idAreaCon->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->idAreaCon->EditValue = $arwrk;
            }

            // procNmInstitut
            $this->procNmInstitut->setupEditAttributes();
            $this->procNmInstitut->EditCustomAttributes = "";
            if (!$this->procNmInstitut->Raw) {
                $this->procNmInstitut->AdvancedSearch->SearchValue = HtmlDecode($this->procNmInstitut->AdvancedSearch->SearchValue);
            }
            $this->procNmInstitut->EditValue = HtmlEncode($this->procNmInstitut->AdvancedSearch->SearchValue);

            // campoExtra
            $this->campoExtra->setupEditAttributes();
            $this->campoExtra->EditCustomAttributes = "";
            if (!$this->campoExtra->Raw) {
                $this->campoExtra->AdvancedSearch->SearchValue = HtmlDecode($this->campoExtra->AdvancedSearch->SearchValue);
            }
            $this->campoExtra->EditValue = HtmlEncode($this->campoExtra->AdvancedSearch->SearchValue);

            // procAno
            $this->procAno->setupEditAttributes();
            $this->procAno->EditCustomAttributes = "";
            $this->procAno->EditValue = HtmlEncode($this->procAno->AdvancedSearch->SearchValue);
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
        if (!CheckInteger($this->idPessoa->AdvancedSearch->SearchValue)) {
            $this->idPessoa->addErrorMessage($this->idPessoa->getErrorMessage(false));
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
        $this->idPessoa->AdvancedSearch->load();
        $this->nmPessoa->AdvancedSearch->load();
        $this->sexo->AdvancedSearch->load();
        $this->idAreaCon->AdvancedSearch->load();
        $this->procNmInstitut->AdvancedSearch->load();
        $this->campoExtra->AdvancedSearch->load();
        $this->procAno->AdvancedSearch->load();
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ppevpessoainfolist"), "", $this->TableVar, true);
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
                case "x_sexo":
                    break;
                case "x_idAreaCon":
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

    // JSON: sugestoes de instituicoes para o autocompletar da pesquisa
    protected function jsonSugestaoInstituicao($texto)
    {
        $lista = [];
        $texto = trim(strval($texto));
        if (mb_strlen($texto) >= 3) {
            $like = QuotedValue("%" . $texto . "%", DATATYPE_STRING);
            $rows = ExecuteRows("SELECT `t`.`idInstit`, `v`.`nmInstit_concat`, `t`.`nmRelacionado` FROM `p_in_instituicao_tree` `t` INNER JOIN `p_v_in_instituicao_concat` `v` ON `v`.`idInstit` = `t`.`idInstit` WHERE `v`.`nmInstit_concat` LIKE " . $like . " OR `t`.`nmRelacionado` LIKE " . $like . " ORDER BY `v`.`nmInstit_concat` LIMIT 20");
            foreach ($rows as $row) {
                $nome = strval($row["nmInstit_concat"]);
                $relacionado = trim(strval($row["nmRelacionado"] ?? ""));
                $lista[] = ["valor" => $nome, "rotulo" => $relacionado === "" ? $nome : $nome . " (" . $relacionado . ")"];
            }
        }
        AddHeader("Content-Type", "application/json");
        Write(json_encode($lista, JSON_UNESCAPED_UNICODE));
        $this->terminate();
    }

    // Page Load event
    public function pageLoad()
    {
        //Log("Page Load");
        if (Get("sugestaoinstit") !== null) {
            $this->jsonSugestaoInstituicao(strval(Get("sugestaoinstit")));
            return;
        }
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
        $header="<br><button onclick='history.back()'>Voltar</button>";
        $this->campoExtra->Visible=false;
        $this->idPessoa->Visible=false;

        //$this->idPessoa->Visible=false;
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
