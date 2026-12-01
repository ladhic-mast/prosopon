<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeLattesUspList extends PPeLattesUsp
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_lattes_usp';

    // Page object name
    public $PageObjName = "PPeLattesUspList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_pe_lattes_usplist";
    public $FormActionName = "k_action";
    public $FormBlankRowName = "k_blankrow";
    public $FormKeyCountName = "key_count";

    // Page URLs
    public $AddUrl;
    public $EditUrl;
    public $CopyUrl;
    public $DeleteUrl;
    public $ViewUrl;
    public $ListUrl;

    // Update URLs
    public $InlineAddUrl;
    public $InlineCopyUrl;
    public $InlineEditUrl;
    public $GridAddUrl;
    public $GridEditUrl;
    public $MultiDeleteUrl;
    public $MultiUpdateUrl;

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

        // Table object (p_pe_lattes_usp)
        if (!isset($GLOBALS["p_pe_lattes_usp"]) || get_class($GLOBALS["p_pe_lattes_usp"]) == PROJECT_NAMESPACE . "p_pe_lattes_usp") {
            $GLOBALS["p_pe_lattes_usp"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "ppelattesuspadd";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiDeleteUrl = "ppelattesuspdelete";
        $this->MultiUpdateUrl = "ppelattesuspupdate";

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_pe_lattes_usp');
        }

        // Start timer
        $DebugTimer = Container("timer");

        // Debug message
        LoadDebugMessage();

        // Open connection
        $GLOBALS["Conn"] = $GLOBALS["Conn"] ?? $this->getConnection();

        // User table object
        $UserTable = Container("usertable");

        // List options
        $this->ListOptions = new ListOptions(["Tag" => "td", "TableVar" => $this->TableVar]);

        // Export options
        $this->ExportOptions = new ListOptions(["TagClassName" => "ew-export-option"]);

        // Import options
        $this->ImportOptions = new ListOptions(["TagClassName" => "ew-import-option"]);

        // Other options
        if (!$this->OtherOptions) {
            $this->OtherOptions = new ListOptionsArray();
        }

        // Grid-Add/Edit
        $this->OtherOptions["addedit"] = new ListOptions([
            "TagClassName" => "ew-add-edit-option",
            "UseDropDownButton" => false,
            "DropDownButtonPhrase" => $Language->phrase("ButtonAddEdit"),
            "UseButtonGroup" => true
        ]);

        // Detail tables
        $this->OtherOptions["detail"] = new ListOptions(["TagClassName" => "ew-detail-option"]);
        // Actions
        $this->OtherOptions["action"] = new ListOptions(["TagClassName" => "ew-action-option"]);

        // Column visibility
        $this->OtherOptions["column"] = new ListOptions([
            "TableVar" => $this->TableVar,
            "TagClassName" => "ew-column-option",
            "ButtonGroupClass" => "ew-column-dropdown",
            "UseDropDownButton" => true,
            "DropDownButtonPhrase" => $Language->phrase("Columns"),
            "DropDownAutoClose" => "outside",
            "UseButtonGroup" => false
        ]);

        // Filter options
        $this->FilterOptions = new ListOptions(["TagClassName" => "ew-filter-option"]);

        // List actions
        $this->ListActions = new ListActions();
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
                $tbl = Container("p_pe_lattes_usp");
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
            SaveDebugMessage();
            Redirect(GetUrl($url));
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
                        if ($fld->DataType == DATATYPE_MEMO && $fld->MemoMaxLength > 0) {
                            $val = TruncateMemo($val, $fld->MemoMaxLength, $fld->TruncateMemoRemoveHtml);
                        }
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
            $key .= @$ar['idLattes16'];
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
        if ($this->isAddOrEdit()) {
            $this->Identificacao->Visible = false;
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

    // Class variables
    public $ListOptions; // List options
    public $ExportOptions; // Export options
    public $SearchOptions; // Search options
    public $OtherOptions; // Other options
    public $FilterOptions; // Filter options
    public $ImportOptions; // Import options
    public $ListActions; // List actions
    public $SelectedCount = 0;
    public $SelectedIndex = 0;
    public $DisplayRecords = 20;
    public $StartRecord;
    public $StopRecord;
    public $TotalRecords = 0;
    public $RecordRange = 10;
    public $PageSizes = "20,50,100,200,500,1000"; // Page sizes (comma separated)
    public $DefaultSearchWhere = ""; // Default search WHERE clause
    public $SearchWhere = ""; // Search WHERE clause
    public $SearchPanelClass = "ew-search-panel collapse show"; // Search Panel class
    public $SearchColumnCount = 0; // For extended search
    public $SearchFieldsPerRow = 1; // For extended search
    public $RecordCount = 0; // Record count
    public $EditRowCount;
    public $StartRowCount = 1;
    public $RowCount = 0;
    public $Attrs = []; // Row attributes and cell attributes
    public $RowIndex = 0; // Row index
    public $KeyCount = 0; // Key count
    public $MultiColumnGridClass = "row-cols-md";
    public $MultiColumnEditClass = "col-12 w-100";
    public $MultiColumnCardClass = "card h-100 ew-card";
    public $MultiColumnListOptionsPosition = "bottom-start";
    public $DbMasterFilter = ""; // Master filter
    public $DbDetailFilter = ""; // Detail filter
    public $MasterRecordExists;
    public $MultiSelectKey;
    public $Command;
    public $UserAction; // User action
    public $RestoreSearch = false;
    public $HashValue; // Hash value
    public $DetailPages;
    public $OldRecordset;

    /**
     * Page run
     *
     * @return void
     */
    public function run()
    {
        global $ExportType, $CustomExportType, $ExportFileName, $UserProfile, $Language, $Security, $CurrentForm;

        // Multi column button position
        $this->MultiColumnListOptionsPosition = Config("MULTI_COLUMN_LIST_OPTIONS_POSITION");

        // Use layout
        $this->UseLayout = $this->UseLayout && ConvertToBool(Param("layout", true));

        // Get export parameters
        $custom = "";
        if (Param("export") !== null) {
            $this->Export = Param("export");
            $custom = Param("custom", "");
        } elseif (IsPost()) {
            if (Post("exporttype") !== null) {
                $this->Export = Post("exporttype");
            }
            $custom = Post("custom", "");
        } elseif (Get("cmd") == "json") {
            $this->Export = Get("cmd");
        } else {
            $this->setExportReturnUrl(CurrentUrl());
        }
        $ExportFileName = $this->TableVar; // Get export file, used in header

        // Get custom export parameters
        if ($this->isExport() && $custom != "") {
            $this->CustomExport = $this->Export;
            $this->Export = "print";
        }
        $CustomExportType = $this->CustomExport;
        $ExportType = $this->Export; // Get export parameter, used in header
        $this->CurrentAction = Param("action"); // Set up current action

        // Get grid add count
        $gridaddcnt = Get(Config("TABLE_GRID_ADD_ROW_COUNT"), "");
        if (is_numeric($gridaddcnt) && $gridaddcnt > 0) {
            $this->GridAddRowCount = $gridaddcnt;
        }

        // Set up list options
        $this->setupListOptions();

        // Setup export options
        $this->setupExportOptions();
        $this->CriterioDeResolucaoDeNomes->setVisibility();
        $this->NomeOriginal->setVisibility();
        $this->LinkLattes->setVisibility();
        $this->NomeLattes->setVisibility();
        $this->CidadeNatal->setVisibility();
        $this->DataAtualizacao->setVisibility();
        $this->HoraAtualizacao->Visible = false;
        $this->EstadoNatal->setVisibility();
        $this->Nacionalidade->setVisibility();
        $this->PaisNatal->setVisibility();
        $this->EstadoEnderecoProfissional->setVisibility();
        $this->PaisEnderecoProfissional->setVisibility();
        $this->CEP->setVisibility();
        $this->CidadeEnderecoProfissional->setVisibility();
        $this->CodigoInstituicaoProfissional->setVisibility();
        $this->CodigoDepartamento->setVisibility();
        $this->NomeDaInstituicao->setVisibility();
        $this->CodigoOrgao->setVisibility();
        $this->NomeDepartamento->setVisibility();
        $this->GrandeArea->setVisibility();
        $this->NomeOrgao->setVisibility();
        $this->Area->setVisibility();
        $this->MaiorFormacaoTitulacao->setVisibility();
        $this->SubArea->setVisibility();
        $this->InicioTitulacao->setVisibility();
        $this->LocalMaiorFormacao->setVisibility();
        $this->FimTitulacao->setVisibility();
        $this->NomeDoCargoFuncao->setVisibility();
        $this->PossuiLivreDocencia->setVisibility();
        $this->InicioAtuacao->setVisibility();
        $this->LocalAtuacao->setVisibility();
        $this->FimAtuacao->setVisibility();
        $this->HorasSemanais->setVisibility();
        $this->Identificacao->setVisibility();
        $this->NumVezesProfessorVisitante->setVisibility();
        $this->idLattes16->setVisibility();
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

        // Setup other options
        $this->setupOtherOptions();

        // Set up custom action (compatible with old version)
        foreach ($this->CustomActions as $name => $action) {
            $this->ListActions->add($name, $action);
        }

        // Set up lookup cache

        // Search filters
        $srchAdvanced = ""; // Advanced search filter
        $srchBasic = ""; // Basic search filter
        $filter = "";

        // Get command
        $this->Command = strtolower(Get("cmd", ""));
        if ($this->isPageRequest()) {
            // Process list action first
            if ($this->processListAction()) { // Ajax request
                $this->terminate();
                return;
            }

            // Set up records per page
            $this->setupDisplayRecords();

            // Handle reset command
            $this->resetCmd();

            // Set up Breadcrumb
            if (!$this->isExport()) {
                $this->setupBreadcrumb();
            }

            // Hide list options
            if ($this->isExport()) {
                $this->ListOptions->hideAllOptions(["sequence"]);
                $this->ListOptions->UseDropDownButton = false; // Disable drop down button
                $this->ListOptions->UseButtonGroup = false; // Disable button group
            } elseif ($this->isGridAdd() || $this->isGridEdit()) {
                $this->ListOptions->hideAllOptions();
                $this->ListOptions->UseDropDownButton = false; // Disable drop down button
                $this->ListOptions->UseButtonGroup = false; // Disable button group
            }

            // Hide options
            if ($this->isExport() || $this->CurrentAction) {
                $this->ExportOptions->hideAllOptions();
                $this->FilterOptions->hideAllOptions();
                $this->ImportOptions->hideAllOptions();
            }

            // Hide other options
            if ($this->isExport()) {
                $this->OtherOptions->hideAllOptions();
            }

            // Get default search criteria
            AddFilter($this->DefaultSearchWhere, $this->basicSearchWhere(true));
            AddFilter($this->DefaultSearchWhere, $this->advancedSearchWhere(true));

            // Get basic search values
            $this->loadBasicSearchValues();

            // Get and validate search values for advanced search
            if (EmptyValue($this->UserAction)) { // Skip if user action
                $this->loadSearchValues();
            }

            // Process filter list
            if ($this->processFilterList()) {
                $this->terminate();
                return;
            }
            if (!$this->validateSearch()) {
                // Nothing to do
            }

            // Restore search parms from Session if not searching / reset / export
            if (($this->isExport() || $this->Command != "search" && $this->Command != "reset" && $this->Command != "resetall") && $this->Command != "json" && $this->checkSearchParms()) {
                $this->restoreSearchParms();
            }

            // Call Recordset SearchValidated event
            $this->recordsetSearchValidated();

            // Set up sorting order
            $this->setupSortOrder();

            // Get basic search criteria
            if (!$this->hasInvalidFields()) {
                $srchBasic = $this->basicSearchWhere();
            }

            // Get search criteria for advanced search
            if (!$this->hasInvalidFields()) {
                $srchAdvanced = $this->advancedSearchWhere();
            }
        }

        // Restore display records
        if ($this->Command != "json" && $this->getRecordsPerPage() != "") {
            $this->DisplayRecords = $this->getRecordsPerPage(); // Restore from Session
        } else {
            $this->DisplayRecords = 20; // Load default
            $this->setRecordsPerPage($this->DisplayRecords); // Save default to Session
        }

        // Load search default if no existing search criteria
        if (!$this->checkSearchParms()) {
            // Load basic search from default
            $this->BasicSearch->loadDefault();
            if ($this->BasicSearch->Keyword != "") {
                $srchBasic = $this->basicSearchWhere();
            }

            // Load advanced search from default
            if ($this->loadAdvancedSearchDefault()) {
                $srchAdvanced = $this->advancedSearchWhere();
            }
        }

        // Restore search settings from Session
        if (!$this->hasInvalidFields()) {
            $this->loadAdvancedSearch();
        }

        // Build search criteria
        AddFilter($this->SearchWhere, $srchAdvanced);
        AddFilter($this->SearchWhere, $srchBasic);

        // Call Recordset_Searching event
        $this->recordsetSearching($this->SearchWhere);

        // Save search criteria
        if ($this->Command == "search" && !$this->RestoreSearch) {
            $this->setSearchWhere($this->SearchWhere); // Save to Session
            $this->StartRecord = 1; // Reset start record counter
            $this->setStartRecordNumber($this->StartRecord);
        } elseif ($this->Command != "json") {
            $this->SearchWhere = $this->getSearchWhere();
        }

        // Build filter
        $filter = "";
        if (!$Security->canList()) {
            $filter = "(0=1)"; // Filter all records
        }
        AddFilter($filter, $this->DbDetailFilter);
        AddFilter($filter, $this->SearchWhere);

        // Set up filter
        if ($this->Command == "json") {
            $this->UseSessionForListSql = false; // Do not use session for ListSQL
            $this->CurrentFilter = $filter;
        } else {
            $this->setSessionWhere($filter);
            $this->CurrentFilter = "";
        }

        // Export data only
        if (!$this->CustomExport && in_array($this->Export, array_keys(Config("EXPORT_CLASSES")))) {
            $this->exportData();
            $this->terminate();
            return;
        }
        if ($this->isGridAdd()) {
            $this->CurrentFilter = "0=1";
            $this->StartRecord = 1;
            $this->DisplayRecords = $this->GridAddRowCount;
            $this->TotalRecords = $this->DisplayRecords;
            $this->StopRecord = $this->DisplayRecords;
        } else {
            $this->TotalRecords = $this->listRecordCount();
            $this->StartRecord = 1;
            if ($this->DisplayRecords <= 0 || ($this->isExport() && $this->ExportAll)) { // Display all records
                $this->DisplayRecords = $this->TotalRecords;
            }
            if (!($this->isExport() && $this->ExportAll)) { // Set up start record position
                $this->setupStartRecord();
            }
            $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);

            // Set no record found message
            if (!$this->CurrentAction && $this->TotalRecords == 0) {
                if (!$Security->canList()) {
                    $this->setWarningMessage(DeniedMessage());
                }
                if ($this->SearchWhere == "0=101") {
                    $this->setWarningMessage($Language->phrase("EnterSearchCriteria"));
                } else {
                    $this->setWarningMessage($Language->phrase("NoRecord"));
                }
            }

            // Audit trail on search
            if ($this->AuditTrailOnSearch && $this->Command == "search" && !$this->RestoreSearch) {
                $searchParm = ServerVar("QUERY_STRING");
                $searchSql = $this->getSessionWhere();
                $this->writeAuditTrailOnSearch($searchParm, $searchSql);
            }
        }

        // Set up list action columns
        foreach ($this->ListActions->Items as $listaction) {
            if ($listaction->Allow) {
                if ($listaction->Select == ACTION_MULTIPLE) { // Show checkbox column if multiple action
                    $this->ListOptions["checkbox"]->Visible = true;
                } elseif ($listaction->Select == ACTION_SINGLE) { // Show list action column
                        $this->ListOptions["listactions"]->Visible = true; // Set visible if any list action is allowed
                }
            }
        }

        // Search options
        $this->setupSearchOptions();

        // Set up search panel class
        if ($this->SearchWhere != "") {
            AppendClass($this->SearchPanelClass, "show");
        }

        // Normal return
        if (IsApi()) {
            $rows = $this->getRecordsFromRecordset($this->Recordset);
            $this->Recordset->close();
            WriteJson(["success" => true, $this->TableVar => $rows, "totalRecordCount" => $this->TotalRecords]);
            $this->terminate(true);
            return;
        }

        // Set up pager
        $this->Pager = new PrevNextPager($this->TableVar, $this->StartRecord, $this->getRecordsPerPage(), $this->TotalRecords, $this->PageSizes, $this->RecordRange, $this->AutoHidePager, $this->AutoHidePageSizeSelector);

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

    // Set up number of records displayed per page
    protected function setupDisplayRecords()
    {
        $wrk = Get(Config("TABLE_REC_PER_PAGE"), "");
        if ($wrk != "") {
            if (is_numeric($wrk)) {
                $this->DisplayRecords = (int)$wrk;
            } else {
                if (SameText($wrk, "all")) { // Display all records
                    $this->DisplayRecords = -1;
                } else {
                    $this->DisplayRecords = 20; // Non-numeric, load default
                }
            }
            $this->setRecordsPerPage($this->DisplayRecords); // Save to Session
            // Reset start position
            $this->StartRecord = 1;
            $this->setStartRecordNumber($this->StartRecord);
        }
    }

    // Build filter for all keys
    protected function buildKeyFilter()
    {
        global $CurrentForm;
        $wrkFilter = "";

        // Update row index and get row key
        $rowindex = 1;
        $CurrentForm->Index = $rowindex;
        $thisKey = strval($CurrentForm->getValue($this->OldKeyName));
        while ($thisKey != "") {
            $this->setKey($thisKey);
            if ($this->OldKey != "") {
                $filter = $this->getRecordFilter();
                if ($wrkFilter != "") {
                    $wrkFilter .= " OR ";
                }
                $wrkFilter .= $filter;
            } else {
                $wrkFilter = "0=1";
                break;
            }

            // Update row index and get row key
            $rowindex++; // Next row
            $CurrentForm->Index = $rowindex;
            $thisKey = strval($CurrentForm->getValue($this->OldKeyName));
        }
        return $wrkFilter;
    }

    // Get list of filters
    public function getFilterList()
    {
        global $UserProfile;

        // Initialize
        $filterList = "";
        $savedFilterList = "";
        $filterList = Concat($filterList, $this->CriterioDeResolucaoDeNomes->AdvancedSearch->toJson(), ","); // Field CriterioDeResolucaoDeNomes
        $filterList = Concat($filterList, $this->NomeOriginal->AdvancedSearch->toJson(), ","); // Field NomeOriginal
        $filterList = Concat($filterList, $this->LinkLattes->AdvancedSearch->toJson(), ","); // Field LinkLattes
        $filterList = Concat($filterList, $this->NomeLattes->AdvancedSearch->toJson(), ","); // Field NomeLattes
        $filterList = Concat($filterList, $this->CidadeNatal->AdvancedSearch->toJson(), ","); // Field CidadeNatal
        $filterList = Concat($filterList, $this->DataAtualizacao->AdvancedSearch->toJson(), ","); // Field DataAtualizacao
        $filterList = Concat($filterList, $this->HoraAtualizacao->AdvancedSearch->toJson(), ","); // Field HoraAtualizacao
        $filterList = Concat($filterList, $this->EstadoNatal->AdvancedSearch->toJson(), ","); // Field EstadoNatal
        $filterList = Concat($filterList, $this->Nacionalidade->AdvancedSearch->toJson(), ","); // Field Nacionalidade
        $filterList = Concat($filterList, $this->PaisNatal->AdvancedSearch->toJson(), ","); // Field PaisNatal
        $filterList = Concat($filterList, $this->EstadoEnderecoProfissional->AdvancedSearch->toJson(), ","); // Field EstadoEnderecoProfissional
        $filterList = Concat($filterList, $this->PaisEnderecoProfissional->AdvancedSearch->toJson(), ","); // Field PaisEnderecoProfissional
        $filterList = Concat($filterList, $this->CEP->AdvancedSearch->toJson(), ","); // Field CEP
        $filterList = Concat($filterList, $this->CidadeEnderecoProfissional->AdvancedSearch->toJson(), ","); // Field CidadeEnderecoProfissional
        $filterList = Concat($filterList, $this->CodigoInstituicaoProfissional->AdvancedSearch->toJson(), ","); // Field CodigoInstituicaoProfissional
        $filterList = Concat($filterList, $this->CodigoDepartamento->AdvancedSearch->toJson(), ","); // Field CodigoDepartamento
        $filterList = Concat($filterList, $this->NomeDaInstituicao->AdvancedSearch->toJson(), ","); // Field NomeDaInstituicao
        $filterList = Concat($filterList, $this->CodigoOrgao->AdvancedSearch->toJson(), ","); // Field CodigoOrgao
        $filterList = Concat($filterList, $this->NomeDepartamento->AdvancedSearch->toJson(), ","); // Field NomeDepartamento
        $filterList = Concat($filterList, $this->GrandeArea->AdvancedSearch->toJson(), ","); // Field GrandeArea
        $filterList = Concat($filterList, $this->NomeOrgao->AdvancedSearch->toJson(), ","); // Field NomeOrgao
        $filterList = Concat($filterList, $this->Area->AdvancedSearch->toJson(), ","); // Field Area
        $filterList = Concat($filterList, $this->MaiorFormacaoTitulacao->AdvancedSearch->toJson(), ","); // Field MaiorFormacaoTitulacao
        $filterList = Concat($filterList, $this->SubArea->AdvancedSearch->toJson(), ","); // Field SubArea
        $filterList = Concat($filterList, $this->InicioTitulacao->AdvancedSearch->toJson(), ","); // Field InicioTitulacao
        $filterList = Concat($filterList, $this->LocalMaiorFormacao->AdvancedSearch->toJson(), ","); // Field LocalMaiorFormacao
        $filterList = Concat($filterList, $this->FimTitulacao->AdvancedSearch->toJson(), ","); // Field FimTitulacao
        $filterList = Concat($filterList, $this->NomeDoCargoFuncao->AdvancedSearch->toJson(), ","); // Field NomeDoCargoFuncao
        $filterList = Concat($filterList, $this->PossuiLivreDocencia->AdvancedSearch->toJson(), ","); // Field PossuiLivreDocencia
        $filterList = Concat($filterList, $this->InicioAtuacao->AdvancedSearch->toJson(), ","); // Field InicioAtuacao
        $filterList = Concat($filterList, $this->LocalAtuacao->AdvancedSearch->toJson(), ","); // Field LocalAtuacao
        $filterList = Concat($filterList, $this->FimAtuacao->AdvancedSearch->toJson(), ","); // Field FimAtuacao
        $filterList = Concat($filterList, $this->HorasSemanais->AdvancedSearch->toJson(), ","); // Field HorasSemanais
        $filterList = Concat($filterList, $this->Identificacao->AdvancedSearch->toJson(), ","); // Field Identificação
        $filterList = Concat($filterList, $this->NumVezesProfessorVisitante->AdvancedSearch->toJson(), ","); // Field NumVezesProfessorVisitante
        $filterList = Concat($filterList, $this->idLattes16->AdvancedSearch->toJson(), ","); // Field idLattes16
        if ($this->BasicSearch->Keyword != "") {
            $wrk = "\"" . Config("TABLE_BASIC_SEARCH") . "\":\"" . JsEncode($this->BasicSearch->Keyword) . "\",\"" . Config("TABLE_BASIC_SEARCH_TYPE") . "\":\"" . JsEncode($this->BasicSearch->Type) . "\"";
            $filterList = Concat($filterList, $wrk, ",");
        }

        // Return filter list in JSON
        if ($filterList != "") {
            $filterList = "\"data\":{" . $filterList . "}";
        }
        if ($savedFilterList != "") {
            $filterList = Concat($filterList, "\"filters\":" . $savedFilterList, ",");
        }
        return ($filterList != "") ? "{" . $filterList . "}" : "null";
    }

    // Process filter list
    protected function processFilterList()
    {
        global $UserProfile;
        if (Post("ajax") == "savefilters") { // Save filter request (Ajax)
            $filters = Post("filters");
            $UserProfile->setSearchFilters(CurrentUserName(), "fp_pe_lattes_uspsrch", $filters);
            WriteJson([["success" => true]]); // Success
            return true;
        } elseif (Post("cmd") == "resetfilter") {
            $this->restoreFilterList();
        }
        return false;
    }

    // Restore list of filters
    protected function restoreFilterList()
    {
        // Return if not reset filter
        if (Post("cmd") !== "resetfilter") {
            return false;
        }
        $filter = json_decode(Post("filter"), true);
        $this->Command = "search";

        // Field CriterioDeResolucaoDeNomes
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue = @$filter["x_CriterioDeResolucaoDeNomes"];
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchOperator = @$filter["z_CriterioDeResolucaoDeNomes"];
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchCondition = @$filter["v_CriterioDeResolucaoDeNomes"];
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue2 = @$filter["y_CriterioDeResolucaoDeNomes"];
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchOperator2 = @$filter["w_CriterioDeResolucaoDeNomes"];
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->save();

        // Field NomeOriginal
        $this->NomeOriginal->AdvancedSearch->SearchValue = @$filter["x_NomeOriginal"];
        $this->NomeOriginal->AdvancedSearch->SearchOperator = @$filter["z_NomeOriginal"];
        $this->NomeOriginal->AdvancedSearch->SearchCondition = @$filter["v_NomeOriginal"];
        $this->NomeOriginal->AdvancedSearch->SearchValue2 = @$filter["y_NomeOriginal"];
        $this->NomeOriginal->AdvancedSearch->SearchOperator2 = @$filter["w_NomeOriginal"];
        $this->NomeOriginal->AdvancedSearch->save();

        // Field LinkLattes
        $this->LinkLattes->AdvancedSearch->SearchValue = @$filter["x_LinkLattes"];
        $this->LinkLattes->AdvancedSearch->SearchOperator = @$filter["z_LinkLattes"];
        $this->LinkLattes->AdvancedSearch->SearchCondition = @$filter["v_LinkLattes"];
        $this->LinkLattes->AdvancedSearch->SearchValue2 = @$filter["y_LinkLattes"];
        $this->LinkLattes->AdvancedSearch->SearchOperator2 = @$filter["w_LinkLattes"];
        $this->LinkLattes->AdvancedSearch->save();

        // Field NomeLattes
        $this->NomeLattes->AdvancedSearch->SearchValue = @$filter["x_NomeLattes"];
        $this->NomeLattes->AdvancedSearch->SearchOperator = @$filter["z_NomeLattes"];
        $this->NomeLattes->AdvancedSearch->SearchCondition = @$filter["v_NomeLattes"];
        $this->NomeLattes->AdvancedSearch->SearchValue2 = @$filter["y_NomeLattes"];
        $this->NomeLattes->AdvancedSearch->SearchOperator2 = @$filter["w_NomeLattes"];
        $this->NomeLattes->AdvancedSearch->save();

        // Field CidadeNatal
        $this->CidadeNatal->AdvancedSearch->SearchValue = @$filter["x_CidadeNatal"];
        $this->CidadeNatal->AdvancedSearch->SearchOperator = @$filter["z_CidadeNatal"];
        $this->CidadeNatal->AdvancedSearch->SearchCondition = @$filter["v_CidadeNatal"];
        $this->CidadeNatal->AdvancedSearch->SearchValue2 = @$filter["y_CidadeNatal"];
        $this->CidadeNatal->AdvancedSearch->SearchOperator2 = @$filter["w_CidadeNatal"];
        $this->CidadeNatal->AdvancedSearch->save();

        // Field DataAtualizacao
        $this->DataAtualizacao->AdvancedSearch->SearchValue = @$filter["x_DataAtualizacao"];
        $this->DataAtualizacao->AdvancedSearch->SearchOperator = @$filter["z_DataAtualizacao"];
        $this->DataAtualizacao->AdvancedSearch->SearchCondition = @$filter["v_DataAtualizacao"];
        $this->DataAtualizacao->AdvancedSearch->SearchValue2 = @$filter["y_DataAtualizacao"];
        $this->DataAtualizacao->AdvancedSearch->SearchOperator2 = @$filter["w_DataAtualizacao"];
        $this->DataAtualizacao->AdvancedSearch->save();

        // Field HoraAtualizacao
        $this->HoraAtualizacao->AdvancedSearch->SearchValue = @$filter["x_HoraAtualizacao"];
        $this->HoraAtualizacao->AdvancedSearch->SearchOperator = @$filter["z_HoraAtualizacao"];
        $this->HoraAtualizacao->AdvancedSearch->SearchCondition = @$filter["v_HoraAtualizacao"];
        $this->HoraAtualizacao->AdvancedSearch->SearchValue2 = @$filter["y_HoraAtualizacao"];
        $this->HoraAtualizacao->AdvancedSearch->SearchOperator2 = @$filter["w_HoraAtualizacao"];
        $this->HoraAtualizacao->AdvancedSearch->save();

        // Field EstadoNatal
        $this->EstadoNatal->AdvancedSearch->SearchValue = @$filter["x_EstadoNatal"];
        $this->EstadoNatal->AdvancedSearch->SearchOperator = @$filter["z_EstadoNatal"];
        $this->EstadoNatal->AdvancedSearch->SearchCondition = @$filter["v_EstadoNatal"];
        $this->EstadoNatal->AdvancedSearch->SearchValue2 = @$filter["y_EstadoNatal"];
        $this->EstadoNatal->AdvancedSearch->SearchOperator2 = @$filter["w_EstadoNatal"];
        $this->EstadoNatal->AdvancedSearch->save();

        // Field Nacionalidade
        $this->Nacionalidade->AdvancedSearch->SearchValue = @$filter["x_Nacionalidade"];
        $this->Nacionalidade->AdvancedSearch->SearchOperator = @$filter["z_Nacionalidade"];
        $this->Nacionalidade->AdvancedSearch->SearchCondition = @$filter["v_Nacionalidade"];
        $this->Nacionalidade->AdvancedSearch->SearchValue2 = @$filter["y_Nacionalidade"];
        $this->Nacionalidade->AdvancedSearch->SearchOperator2 = @$filter["w_Nacionalidade"];
        $this->Nacionalidade->AdvancedSearch->save();

        // Field PaisNatal
        $this->PaisNatal->AdvancedSearch->SearchValue = @$filter["x_PaisNatal"];
        $this->PaisNatal->AdvancedSearch->SearchOperator = @$filter["z_PaisNatal"];
        $this->PaisNatal->AdvancedSearch->SearchCondition = @$filter["v_PaisNatal"];
        $this->PaisNatal->AdvancedSearch->SearchValue2 = @$filter["y_PaisNatal"];
        $this->PaisNatal->AdvancedSearch->SearchOperator2 = @$filter["w_PaisNatal"];
        $this->PaisNatal->AdvancedSearch->save();

        // Field EstadoEnderecoProfissional
        $this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue = @$filter["x_EstadoEnderecoProfissional"];
        $this->EstadoEnderecoProfissional->AdvancedSearch->SearchOperator = @$filter["z_EstadoEnderecoProfissional"];
        $this->EstadoEnderecoProfissional->AdvancedSearch->SearchCondition = @$filter["v_EstadoEnderecoProfissional"];
        $this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue2 = @$filter["y_EstadoEnderecoProfissional"];
        $this->EstadoEnderecoProfissional->AdvancedSearch->SearchOperator2 = @$filter["w_EstadoEnderecoProfissional"];
        $this->EstadoEnderecoProfissional->AdvancedSearch->save();

        // Field PaisEnderecoProfissional
        $this->PaisEnderecoProfissional->AdvancedSearch->SearchValue = @$filter["x_PaisEnderecoProfissional"];
        $this->PaisEnderecoProfissional->AdvancedSearch->SearchOperator = @$filter["z_PaisEnderecoProfissional"];
        $this->PaisEnderecoProfissional->AdvancedSearch->SearchCondition = @$filter["v_PaisEnderecoProfissional"];
        $this->PaisEnderecoProfissional->AdvancedSearch->SearchValue2 = @$filter["y_PaisEnderecoProfissional"];
        $this->PaisEnderecoProfissional->AdvancedSearch->SearchOperator2 = @$filter["w_PaisEnderecoProfissional"];
        $this->PaisEnderecoProfissional->AdvancedSearch->save();

        // Field CEP
        $this->CEP->AdvancedSearch->SearchValue = @$filter["x_CEP"];
        $this->CEP->AdvancedSearch->SearchOperator = @$filter["z_CEP"];
        $this->CEP->AdvancedSearch->SearchCondition = @$filter["v_CEP"];
        $this->CEP->AdvancedSearch->SearchValue2 = @$filter["y_CEP"];
        $this->CEP->AdvancedSearch->SearchOperator2 = @$filter["w_CEP"];
        $this->CEP->AdvancedSearch->save();

        // Field CidadeEnderecoProfissional
        $this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue = @$filter["x_CidadeEnderecoProfissional"];
        $this->CidadeEnderecoProfissional->AdvancedSearch->SearchOperator = @$filter["z_CidadeEnderecoProfissional"];
        $this->CidadeEnderecoProfissional->AdvancedSearch->SearchCondition = @$filter["v_CidadeEnderecoProfissional"];
        $this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue2 = @$filter["y_CidadeEnderecoProfissional"];
        $this->CidadeEnderecoProfissional->AdvancedSearch->SearchOperator2 = @$filter["w_CidadeEnderecoProfissional"];
        $this->CidadeEnderecoProfissional->AdvancedSearch->save();

        // Field CodigoInstituicaoProfissional
        $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue = @$filter["x_CodigoInstituicaoProfissional"];
        $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchOperator = @$filter["z_CodigoInstituicaoProfissional"];
        $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchCondition = @$filter["v_CodigoInstituicaoProfissional"];
        $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue2 = @$filter["y_CodigoInstituicaoProfissional"];
        $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchOperator2 = @$filter["w_CodigoInstituicaoProfissional"];
        $this->CodigoInstituicaoProfissional->AdvancedSearch->save();

        // Field CodigoDepartamento
        $this->CodigoDepartamento->AdvancedSearch->SearchValue = @$filter["x_CodigoDepartamento"];
        $this->CodigoDepartamento->AdvancedSearch->SearchOperator = @$filter["z_CodigoDepartamento"];
        $this->CodigoDepartamento->AdvancedSearch->SearchCondition = @$filter["v_CodigoDepartamento"];
        $this->CodigoDepartamento->AdvancedSearch->SearchValue2 = @$filter["y_CodigoDepartamento"];
        $this->CodigoDepartamento->AdvancedSearch->SearchOperator2 = @$filter["w_CodigoDepartamento"];
        $this->CodigoDepartamento->AdvancedSearch->save();

        // Field NomeDaInstituicao
        $this->NomeDaInstituicao->AdvancedSearch->SearchValue = @$filter["x_NomeDaInstituicao"];
        $this->NomeDaInstituicao->AdvancedSearch->SearchOperator = @$filter["z_NomeDaInstituicao"];
        $this->NomeDaInstituicao->AdvancedSearch->SearchCondition = @$filter["v_NomeDaInstituicao"];
        $this->NomeDaInstituicao->AdvancedSearch->SearchValue2 = @$filter["y_NomeDaInstituicao"];
        $this->NomeDaInstituicao->AdvancedSearch->SearchOperator2 = @$filter["w_NomeDaInstituicao"];
        $this->NomeDaInstituicao->AdvancedSearch->save();

        // Field CodigoOrgao
        $this->CodigoOrgao->AdvancedSearch->SearchValue = @$filter["x_CodigoOrgao"];
        $this->CodigoOrgao->AdvancedSearch->SearchOperator = @$filter["z_CodigoOrgao"];
        $this->CodigoOrgao->AdvancedSearch->SearchCondition = @$filter["v_CodigoOrgao"];
        $this->CodigoOrgao->AdvancedSearch->SearchValue2 = @$filter["y_CodigoOrgao"];
        $this->CodigoOrgao->AdvancedSearch->SearchOperator2 = @$filter["w_CodigoOrgao"];
        $this->CodigoOrgao->AdvancedSearch->save();

        // Field NomeDepartamento
        $this->NomeDepartamento->AdvancedSearch->SearchValue = @$filter["x_NomeDepartamento"];
        $this->NomeDepartamento->AdvancedSearch->SearchOperator = @$filter["z_NomeDepartamento"];
        $this->NomeDepartamento->AdvancedSearch->SearchCondition = @$filter["v_NomeDepartamento"];
        $this->NomeDepartamento->AdvancedSearch->SearchValue2 = @$filter["y_NomeDepartamento"];
        $this->NomeDepartamento->AdvancedSearch->SearchOperator2 = @$filter["w_NomeDepartamento"];
        $this->NomeDepartamento->AdvancedSearch->save();

        // Field GrandeArea
        $this->GrandeArea->AdvancedSearch->SearchValue = @$filter["x_GrandeArea"];
        $this->GrandeArea->AdvancedSearch->SearchOperator = @$filter["z_GrandeArea"];
        $this->GrandeArea->AdvancedSearch->SearchCondition = @$filter["v_GrandeArea"];
        $this->GrandeArea->AdvancedSearch->SearchValue2 = @$filter["y_GrandeArea"];
        $this->GrandeArea->AdvancedSearch->SearchOperator2 = @$filter["w_GrandeArea"];
        $this->GrandeArea->AdvancedSearch->save();

        // Field NomeOrgao
        $this->NomeOrgao->AdvancedSearch->SearchValue = @$filter["x_NomeOrgao"];
        $this->NomeOrgao->AdvancedSearch->SearchOperator = @$filter["z_NomeOrgao"];
        $this->NomeOrgao->AdvancedSearch->SearchCondition = @$filter["v_NomeOrgao"];
        $this->NomeOrgao->AdvancedSearch->SearchValue2 = @$filter["y_NomeOrgao"];
        $this->NomeOrgao->AdvancedSearch->SearchOperator2 = @$filter["w_NomeOrgao"];
        $this->NomeOrgao->AdvancedSearch->save();

        // Field Area
        $this->Area->AdvancedSearch->SearchValue = @$filter["x_Area"];
        $this->Area->AdvancedSearch->SearchOperator = @$filter["z_Area"];
        $this->Area->AdvancedSearch->SearchCondition = @$filter["v_Area"];
        $this->Area->AdvancedSearch->SearchValue2 = @$filter["y_Area"];
        $this->Area->AdvancedSearch->SearchOperator2 = @$filter["w_Area"];
        $this->Area->AdvancedSearch->save();

        // Field MaiorFormacaoTitulacao
        $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue = @$filter["x_MaiorFormacaoTitulacao"];
        $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchOperator = @$filter["z_MaiorFormacaoTitulacao"];
        $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchCondition = @$filter["v_MaiorFormacaoTitulacao"];
        $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue2 = @$filter["y_MaiorFormacaoTitulacao"];
        $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchOperator2 = @$filter["w_MaiorFormacaoTitulacao"];
        $this->MaiorFormacaoTitulacao->AdvancedSearch->save();

        // Field SubArea
        $this->SubArea->AdvancedSearch->SearchValue = @$filter["x_SubArea"];
        $this->SubArea->AdvancedSearch->SearchOperator = @$filter["z_SubArea"];
        $this->SubArea->AdvancedSearch->SearchCondition = @$filter["v_SubArea"];
        $this->SubArea->AdvancedSearch->SearchValue2 = @$filter["y_SubArea"];
        $this->SubArea->AdvancedSearch->SearchOperator2 = @$filter["w_SubArea"];
        $this->SubArea->AdvancedSearch->save();

        // Field InicioTitulacao
        $this->InicioTitulacao->AdvancedSearch->SearchValue = @$filter["x_InicioTitulacao"];
        $this->InicioTitulacao->AdvancedSearch->SearchOperator = @$filter["z_InicioTitulacao"];
        $this->InicioTitulacao->AdvancedSearch->SearchCondition = @$filter["v_InicioTitulacao"];
        $this->InicioTitulacao->AdvancedSearch->SearchValue2 = @$filter["y_InicioTitulacao"];
        $this->InicioTitulacao->AdvancedSearch->SearchOperator2 = @$filter["w_InicioTitulacao"];
        $this->InicioTitulacao->AdvancedSearch->save();

        // Field LocalMaiorFormacao
        $this->LocalMaiorFormacao->AdvancedSearch->SearchValue = @$filter["x_LocalMaiorFormacao"];
        $this->LocalMaiorFormacao->AdvancedSearch->SearchOperator = @$filter["z_LocalMaiorFormacao"];
        $this->LocalMaiorFormacao->AdvancedSearch->SearchCondition = @$filter["v_LocalMaiorFormacao"];
        $this->LocalMaiorFormacao->AdvancedSearch->SearchValue2 = @$filter["y_LocalMaiorFormacao"];
        $this->LocalMaiorFormacao->AdvancedSearch->SearchOperator2 = @$filter["w_LocalMaiorFormacao"];
        $this->LocalMaiorFormacao->AdvancedSearch->save();

        // Field FimTitulacao
        $this->FimTitulacao->AdvancedSearch->SearchValue = @$filter["x_FimTitulacao"];
        $this->FimTitulacao->AdvancedSearch->SearchOperator = @$filter["z_FimTitulacao"];
        $this->FimTitulacao->AdvancedSearch->SearchCondition = @$filter["v_FimTitulacao"];
        $this->FimTitulacao->AdvancedSearch->SearchValue2 = @$filter["y_FimTitulacao"];
        $this->FimTitulacao->AdvancedSearch->SearchOperator2 = @$filter["w_FimTitulacao"];
        $this->FimTitulacao->AdvancedSearch->save();

        // Field NomeDoCargoFuncao
        $this->NomeDoCargoFuncao->AdvancedSearch->SearchValue = @$filter["x_NomeDoCargoFuncao"];
        $this->NomeDoCargoFuncao->AdvancedSearch->SearchOperator = @$filter["z_NomeDoCargoFuncao"];
        $this->NomeDoCargoFuncao->AdvancedSearch->SearchCondition = @$filter["v_NomeDoCargoFuncao"];
        $this->NomeDoCargoFuncao->AdvancedSearch->SearchValue2 = @$filter["y_NomeDoCargoFuncao"];
        $this->NomeDoCargoFuncao->AdvancedSearch->SearchOperator2 = @$filter["w_NomeDoCargoFuncao"];
        $this->NomeDoCargoFuncao->AdvancedSearch->save();

        // Field PossuiLivreDocencia
        $this->PossuiLivreDocencia->AdvancedSearch->SearchValue = @$filter["x_PossuiLivreDocencia"];
        $this->PossuiLivreDocencia->AdvancedSearch->SearchOperator = @$filter["z_PossuiLivreDocencia"];
        $this->PossuiLivreDocencia->AdvancedSearch->SearchCondition = @$filter["v_PossuiLivreDocencia"];
        $this->PossuiLivreDocencia->AdvancedSearch->SearchValue2 = @$filter["y_PossuiLivreDocencia"];
        $this->PossuiLivreDocencia->AdvancedSearch->SearchOperator2 = @$filter["w_PossuiLivreDocencia"];
        $this->PossuiLivreDocencia->AdvancedSearch->save();

        // Field InicioAtuacao
        $this->InicioAtuacao->AdvancedSearch->SearchValue = @$filter["x_InicioAtuacao"];
        $this->InicioAtuacao->AdvancedSearch->SearchOperator = @$filter["z_InicioAtuacao"];
        $this->InicioAtuacao->AdvancedSearch->SearchCondition = @$filter["v_InicioAtuacao"];
        $this->InicioAtuacao->AdvancedSearch->SearchValue2 = @$filter["y_InicioAtuacao"];
        $this->InicioAtuacao->AdvancedSearch->SearchOperator2 = @$filter["w_InicioAtuacao"];
        $this->InicioAtuacao->AdvancedSearch->save();

        // Field LocalAtuacao
        $this->LocalAtuacao->AdvancedSearch->SearchValue = @$filter["x_LocalAtuacao"];
        $this->LocalAtuacao->AdvancedSearch->SearchOperator = @$filter["z_LocalAtuacao"];
        $this->LocalAtuacao->AdvancedSearch->SearchCondition = @$filter["v_LocalAtuacao"];
        $this->LocalAtuacao->AdvancedSearch->SearchValue2 = @$filter["y_LocalAtuacao"];
        $this->LocalAtuacao->AdvancedSearch->SearchOperator2 = @$filter["w_LocalAtuacao"];
        $this->LocalAtuacao->AdvancedSearch->save();

        // Field FimAtuacao
        $this->FimAtuacao->AdvancedSearch->SearchValue = @$filter["x_FimAtuacao"];
        $this->FimAtuacao->AdvancedSearch->SearchOperator = @$filter["z_FimAtuacao"];
        $this->FimAtuacao->AdvancedSearch->SearchCondition = @$filter["v_FimAtuacao"];
        $this->FimAtuacao->AdvancedSearch->SearchValue2 = @$filter["y_FimAtuacao"];
        $this->FimAtuacao->AdvancedSearch->SearchOperator2 = @$filter["w_FimAtuacao"];
        $this->FimAtuacao->AdvancedSearch->save();

        // Field HorasSemanais
        $this->HorasSemanais->AdvancedSearch->SearchValue = @$filter["x_HorasSemanais"];
        $this->HorasSemanais->AdvancedSearch->SearchOperator = @$filter["z_HorasSemanais"];
        $this->HorasSemanais->AdvancedSearch->SearchCondition = @$filter["v_HorasSemanais"];
        $this->HorasSemanais->AdvancedSearch->SearchValue2 = @$filter["y_HorasSemanais"];
        $this->HorasSemanais->AdvancedSearch->SearchOperator2 = @$filter["w_HorasSemanais"];
        $this->HorasSemanais->AdvancedSearch->save();

        // Field Identificação
        $this->Identificacao->AdvancedSearch->SearchValue = @$filter["x_Identificacao"];
        $this->Identificacao->AdvancedSearch->SearchOperator = @$filter["z_Identificacao"];
        $this->Identificacao->AdvancedSearch->SearchCondition = @$filter["v_Identificacao"];
        $this->Identificacao->AdvancedSearch->SearchValue2 = @$filter["y_Identificacao"];
        $this->Identificacao->AdvancedSearch->SearchOperator2 = @$filter["w_Identificacao"];
        $this->Identificacao->AdvancedSearch->save();

        // Field NumVezesProfessorVisitante
        $this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue = @$filter["x_NumVezesProfessorVisitante"];
        $this->NumVezesProfessorVisitante->AdvancedSearch->SearchOperator = @$filter["z_NumVezesProfessorVisitante"];
        $this->NumVezesProfessorVisitante->AdvancedSearch->SearchCondition = @$filter["v_NumVezesProfessorVisitante"];
        $this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue2 = @$filter["y_NumVezesProfessorVisitante"];
        $this->NumVezesProfessorVisitante->AdvancedSearch->SearchOperator2 = @$filter["w_NumVezesProfessorVisitante"];
        $this->NumVezesProfessorVisitante->AdvancedSearch->save();

        // Field idLattes16
        $this->idLattes16->AdvancedSearch->SearchValue = @$filter["x_idLattes16"];
        $this->idLattes16->AdvancedSearch->SearchOperator = @$filter["z_idLattes16"];
        $this->idLattes16->AdvancedSearch->SearchCondition = @$filter["v_idLattes16"];
        $this->idLattes16->AdvancedSearch->SearchValue2 = @$filter["y_idLattes16"];
        $this->idLattes16->AdvancedSearch->SearchOperator2 = @$filter["w_idLattes16"];
        $this->idLattes16->AdvancedSearch->save();
        $this->BasicSearch->setKeyword(@$filter[Config("TABLE_BASIC_SEARCH")]);
        $this->BasicSearch->setType(@$filter[Config("TABLE_BASIC_SEARCH_TYPE")]);
    }

    // Advanced search WHERE clause based on QueryString
    protected function advancedSearchWhere($default = false)
    {
        global $Security;
        $where = "";
        if (!$Security->canSearch()) {
            return "";
        }
        $this->buildSearchSql($where, $this->CriterioDeResolucaoDeNomes, $default, false); // CriterioDeResolucaoDeNomes
        $this->buildSearchSql($where, $this->NomeOriginal, $default, false); // NomeOriginal
        $this->buildSearchSql($where, $this->LinkLattes, $default, false); // LinkLattes
        $this->buildSearchSql($where, $this->NomeLattes, $default, false); // NomeLattes
        $this->buildSearchSql($where, $this->CidadeNatal, $default, false); // CidadeNatal
        $this->buildSearchSql($where, $this->DataAtualizacao, $default, false); // DataAtualizacao
        $this->buildSearchSql($where, $this->HoraAtualizacao, $default, false); // HoraAtualizacao
        $this->buildSearchSql($where, $this->EstadoNatal, $default, false); // EstadoNatal
        $this->buildSearchSql($where, $this->Nacionalidade, $default, false); // Nacionalidade
        $this->buildSearchSql($where, $this->PaisNatal, $default, false); // PaisNatal
        $this->buildSearchSql($where, $this->EstadoEnderecoProfissional, $default, false); // EstadoEnderecoProfissional
        $this->buildSearchSql($where, $this->PaisEnderecoProfissional, $default, false); // PaisEnderecoProfissional
        $this->buildSearchSql($where, $this->CEP, $default, false); // CEP
        $this->buildSearchSql($where, $this->CidadeEnderecoProfissional, $default, false); // CidadeEnderecoProfissional
        $this->buildSearchSql($where, $this->CodigoInstituicaoProfissional, $default, false); // CodigoInstituicaoProfissional
        $this->buildSearchSql($where, $this->CodigoDepartamento, $default, false); // CodigoDepartamento
        $this->buildSearchSql($where, $this->NomeDaInstituicao, $default, false); // NomeDaInstituicao
        $this->buildSearchSql($where, $this->CodigoOrgao, $default, false); // CodigoOrgao
        $this->buildSearchSql($where, $this->NomeDepartamento, $default, false); // NomeDepartamento
        $this->buildSearchSql($where, $this->GrandeArea, $default, false); // GrandeArea
        $this->buildSearchSql($where, $this->NomeOrgao, $default, false); // NomeOrgao
        $this->buildSearchSql($where, $this->Area, $default, false); // Area
        $this->buildSearchSql($where, $this->MaiorFormacaoTitulacao, $default, false); // MaiorFormacaoTitulacao
        $this->buildSearchSql($where, $this->SubArea, $default, false); // SubArea
        $this->buildSearchSql($where, $this->InicioTitulacao, $default, false); // InicioTitulacao
        $this->buildSearchSql($where, $this->LocalMaiorFormacao, $default, false); // LocalMaiorFormacao
        $this->buildSearchSql($where, $this->FimTitulacao, $default, false); // FimTitulacao
        $this->buildSearchSql($where, $this->NomeDoCargoFuncao, $default, false); // NomeDoCargoFuncao
        $this->buildSearchSql($where, $this->PossuiLivreDocencia, $default, false); // PossuiLivreDocencia
        $this->buildSearchSql($where, $this->InicioAtuacao, $default, false); // InicioAtuacao
        $this->buildSearchSql($where, $this->LocalAtuacao, $default, false); // LocalAtuacao
        $this->buildSearchSql($where, $this->FimAtuacao, $default, false); // FimAtuacao
        $this->buildSearchSql($where, $this->HorasSemanais, $default, false); // HorasSemanais
        $this->buildSearchSql($where, $this->Identificacao, $default, false); // Identificação
        $this->buildSearchSql($where, $this->NumVezesProfessorVisitante, $default, false); // NumVezesProfessorVisitante
        $this->buildSearchSql($where, $this->idLattes16, $default, false); // idLattes16

        // Set up search parm
        if (!$default && $where != "" && in_array($this->Command, ["", "reset", "resetall"])) {
            $this->Command = "search";
        }
        if (!$default && $this->Command == "search") {
            $this->CriterioDeResolucaoDeNomes->AdvancedSearch->save(); // CriterioDeResolucaoDeNomes
            $this->NomeOriginal->AdvancedSearch->save(); // NomeOriginal
            $this->LinkLattes->AdvancedSearch->save(); // LinkLattes
            $this->NomeLattes->AdvancedSearch->save(); // NomeLattes
            $this->CidadeNatal->AdvancedSearch->save(); // CidadeNatal
            $this->DataAtualizacao->AdvancedSearch->save(); // DataAtualizacao
            $this->HoraAtualizacao->AdvancedSearch->save(); // HoraAtualizacao
            $this->EstadoNatal->AdvancedSearch->save(); // EstadoNatal
            $this->Nacionalidade->AdvancedSearch->save(); // Nacionalidade
            $this->PaisNatal->AdvancedSearch->save(); // PaisNatal
            $this->EstadoEnderecoProfissional->AdvancedSearch->save(); // EstadoEnderecoProfissional
            $this->PaisEnderecoProfissional->AdvancedSearch->save(); // PaisEnderecoProfissional
            $this->CEP->AdvancedSearch->save(); // CEP
            $this->CidadeEnderecoProfissional->AdvancedSearch->save(); // CidadeEnderecoProfissional
            $this->CodigoInstituicaoProfissional->AdvancedSearch->save(); // CodigoInstituicaoProfissional
            $this->CodigoDepartamento->AdvancedSearch->save(); // CodigoDepartamento
            $this->NomeDaInstituicao->AdvancedSearch->save(); // NomeDaInstituicao
            $this->CodigoOrgao->AdvancedSearch->save(); // CodigoOrgao
            $this->NomeDepartamento->AdvancedSearch->save(); // NomeDepartamento
            $this->GrandeArea->AdvancedSearch->save(); // GrandeArea
            $this->NomeOrgao->AdvancedSearch->save(); // NomeOrgao
            $this->Area->AdvancedSearch->save(); // Area
            $this->MaiorFormacaoTitulacao->AdvancedSearch->save(); // MaiorFormacaoTitulacao
            $this->SubArea->AdvancedSearch->save(); // SubArea
            $this->InicioTitulacao->AdvancedSearch->save(); // InicioTitulacao
            $this->LocalMaiorFormacao->AdvancedSearch->save(); // LocalMaiorFormacao
            $this->FimTitulacao->AdvancedSearch->save(); // FimTitulacao
            $this->NomeDoCargoFuncao->AdvancedSearch->save(); // NomeDoCargoFuncao
            $this->PossuiLivreDocencia->AdvancedSearch->save(); // PossuiLivreDocencia
            $this->InicioAtuacao->AdvancedSearch->save(); // InicioAtuacao
            $this->LocalAtuacao->AdvancedSearch->save(); // LocalAtuacao
            $this->FimAtuacao->AdvancedSearch->save(); // FimAtuacao
            $this->HorasSemanais->AdvancedSearch->save(); // HorasSemanais
            $this->Identificacao->AdvancedSearch->save(); // Identificação
            $this->NumVezesProfessorVisitante->AdvancedSearch->save(); // NumVezesProfessorVisitante
            $this->idLattes16->AdvancedSearch->save(); // idLattes16
        }
        return $where;
    }

    // Build search SQL
    protected function buildSearchSql(&$where, &$fld, $default, $multiValue)
    {
        $fldParm = $fld->Param;
        $fldVal = $default ? $fld->AdvancedSearch->SearchValueDefault : $fld->AdvancedSearch->SearchValue;
        $fldOpr = $default ? $fld->AdvancedSearch->SearchOperatorDefault : $fld->AdvancedSearch->SearchOperator;
        $fldCond = $default ? $fld->AdvancedSearch->SearchConditionDefault : $fld->AdvancedSearch->SearchCondition;
        $fldVal2 = $default ? $fld->AdvancedSearch->SearchValue2Default : $fld->AdvancedSearch->SearchValue2;
        $fldOpr2 = $default ? $fld->AdvancedSearch->SearchOperator2Default : $fld->AdvancedSearch->SearchOperator2;
        $wrk = "";
        if (is_array($fldVal)) {
            $fldVal = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal);
        }
        if (is_array($fldVal2)) {
            $fldVal2 = implode(Config("MULTIPLE_OPTION_SEPARATOR"), $fldVal2);
        }
        $fldOpr = strtoupper(trim($fldOpr ?? ""));
        if ($fldOpr == "") {
            $fldOpr = "=";
        }
        $fldOpr2 = strtoupper(trim($fldOpr2 ?? ""));
        if ($fldOpr2 == "") {
            $fldOpr2 = "=";
        }
        if (Config("SEARCH_MULTI_VALUE_OPTION") == 1 && !$fld->UseFilter || !IsMultiSearchOperator($fldOpr)) {
            $multiValue = false;
        }
        if ($multiValue) {
            $wrk = $fldVal != "" ? GetMultiSearchSql($fld, $fldOpr, $fldVal, $this->Dbid) : ""; // Field value 1
            $wrk2 = $fldVal2 != "" ? GetMultiSearchSql($fld, $fldOpr2, $fldVal2, $this->Dbid) : ""; // Field value 2
            AddFilter($wrk, $wrk2, $fldCond);
        } else {
            $fldVal = $this->convertSearchValue($fld, $fldVal);
            $fldVal2 = $this->convertSearchValue($fld, $fldVal2);
            $wrk = GetSearchSql($fld, $fldVal, $fldOpr, $fldCond, $fldVal2, $fldOpr2, $this->Dbid);
        }
        if ($this->SearchOption == "AUTO" && in_array($this->BasicSearch->getType(), ["AND", "OR"])) {
            $cond = $this->BasicSearch->getType();
        } else {
            $cond = SameText($this->SearchOption, "OR") ? "OR" : "AND";
        }
        AddFilter($where, $wrk, $cond);
    }

    // Convert search value
    protected function convertSearchValue(&$fld, $fldVal)
    {
        if ($fldVal == Config("NULL_VALUE") || $fldVal == Config("NOT_NULL_VALUE")) {
            return $fldVal;
        }
        $value = $fldVal;
        if ($fld->isBoolean()) {
            if ($fldVal != "") {
                $value = (SameText($fldVal, "1") || SameText($fldVal, "y") || SameText($fldVal, "t")) ? $fld->TrueValue : $fld->FalseValue;
            }
        } elseif ($fld->DataType == DATATYPE_DATE || $fld->DataType == DATATYPE_TIME) {
            if ($fldVal != "") {
                $value = UnFormatDateTime($fldVal, $fld->formatPattern());
            }
        }
        return $value;
    }

    // Return basic search WHERE clause based on search keyword and type
    protected function basicSearchWhere($default = false)
    {
        global $Security;
        $searchStr = "";
        if (!$Security->canSearch()) {
            return "";
        }

        // Fields to search
        $searchFlds = [];
        $searchFlds[] = &$this->NomeOriginal;
        $searchFlds[] = &$this->LinkLattes;
        $searchFlds[] = &$this->NomeLattes;
        $searchFlds[] = &$this->CidadeNatal;
        $searchFlds[] = &$this->DataAtualizacao;
        $searchFlds[] = &$this->HoraAtualizacao;
        $searchFlds[] = &$this->EstadoNatal;
        $searchFlds[] = &$this->Nacionalidade;
        $searchFlds[] = &$this->PaisNatal;
        $searchFlds[] = &$this->EstadoEnderecoProfissional;
        $searchFlds[] = &$this->PaisEnderecoProfissional;
        $searchFlds[] = &$this->CEP;
        $searchFlds[] = &$this->CidadeEnderecoProfissional;
        $searchFlds[] = &$this->CodigoInstituicaoProfissional;
        $searchFlds[] = &$this->CodigoDepartamento;
        $searchFlds[] = &$this->NomeDaInstituicao;
        $searchFlds[] = &$this->CodigoOrgao;
        $searchFlds[] = &$this->NomeDepartamento;
        $searchFlds[] = &$this->GrandeArea;
        $searchFlds[] = &$this->NomeOrgao;
        $searchFlds[] = &$this->Area;
        $searchFlds[] = &$this->MaiorFormacaoTitulacao;
        $searchFlds[] = &$this->SubArea;
        $searchFlds[] = &$this->InicioTitulacao;
        $searchFlds[] = &$this->LocalMaiorFormacao;
        $searchFlds[] = &$this->FimTitulacao;
        $searchFlds[] = &$this->NomeDoCargoFuncao;
        $searchFlds[] = &$this->PossuiLivreDocencia;
        $searchFlds[] = &$this->InicioAtuacao;
        $searchFlds[] = &$this->LocalAtuacao;
        $searchFlds[] = &$this->FimAtuacao;
        $searchFlds[] = &$this->HorasSemanais;
        $searchFlds[] = &$this->NumVezesProfessorVisitante;
        $searchFlds[] = &$this->idLattes16;
        $searchKeyword = $default ? $this->BasicSearch->KeywordDefault : $this->BasicSearch->Keyword;
        $searchType = $default ? $this->BasicSearch->TypeDefault : $this->BasicSearch->Type;

        // Get search SQL
        if ($searchKeyword != "") {
            $ar = $this->BasicSearch->keywordList($default);
            $searchStr = GetQuickSearchFilter($searchFlds, $ar, $searchType, Config("BASIC_SEARCH_ANY_FIELDS"), $this->Dbid);
            if (!$default && in_array($this->Command, ["", "reset", "resetall"])) {
                $this->Command = "search";
            }
        }
        if (!$default && $this->Command == "search") {
            $this->BasicSearch->setKeyword($searchKeyword);
            $this->BasicSearch->setType($searchType);
        }
        return $searchStr;
    }

    // Check if search parm exists
    protected function checkSearchParms()
    {
        // Check basic search
        if ($this->BasicSearch->issetSession()) {
            return true;
        }
        if ($this->CriterioDeResolucaoDeNomes->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeOriginal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->LinkLattes->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeLattes->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CidadeNatal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->DataAtualizacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->HoraAtualizacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->EstadoNatal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Nacionalidade->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->PaisNatal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->EstadoEnderecoProfissional->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->PaisEnderecoProfissional->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CEP->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CidadeEnderecoProfissional->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CodigoInstituicaoProfissional->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CodigoDepartamento->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeDaInstituicao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->CodigoOrgao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeDepartamento->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->GrandeArea->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeOrgao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Area->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->MaiorFormacaoTitulacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->SubArea->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->InicioTitulacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->LocalMaiorFormacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->FimTitulacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NomeDoCargoFuncao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->PossuiLivreDocencia->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->InicioAtuacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->LocalAtuacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->FimAtuacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->HorasSemanais->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->Identificacao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->NumVezesProfessorVisitante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->idLattes16->AdvancedSearch->issetSession()) {
            return true;
        }
        return false;
    }

    // Clear all search parameters
    protected function resetSearchParms()
    {
        // Clear search WHERE clause
        $this->SearchWhere = "";
        $this->setSearchWhere($this->SearchWhere);

        // Clear basic search parameters
        $this->resetBasicSearchParms();

        // Clear advanced search parameters
        $this->resetAdvancedSearchParms();
    }

    // Load advanced search default values
    protected function loadAdvancedSearchDefault()
    {
        return false;
    }

    // Clear all basic search parameters
    protected function resetBasicSearchParms()
    {
        $this->BasicSearch->unsetSession();
    }

    // Clear all advanced search parameters
    protected function resetAdvancedSearchParms()
    {
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->unsetSession();
        $this->NomeOriginal->AdvancedSearch->unsetSession();
        $this->LinkLattes->AdvancedSearch->unsetSession();
        $this->NomeLattes->AdvancedSearch->unsetSession();
        $this->CidadeNatal->AdvancedSearch->unsetSession();
        $this->DataAtualizacao->AdvancedSearch->unsetSession();
        $this->HoraAtualizacao->AdvancedSearch->unsetSession();
        $this->EstadoNatal->AdvancedSearch->unsetSession();
        $this->Nacionalidade->AdvancedSearch->unsetSession();
        $this->PaisNatal->AdvancedSearch->unsetSession();
        $this->EstadoEnderecoProfissional->AdvancedSearch->unsetSession();
        $this->PaisEnderecoProfissional->AdvancedSearch->unsetSession();
        $this->CEP->AdvancedSearch->unsetSession();
        $this->CidadeEnderecoProfissional->AdvancedSearch->unsetSession();
        $this->CodigoInstituicaoProfissional->AdvancedSearch->unsetSession();
        $this->CodigoDepartamento->AdvancedSearch->unsetSession();
        $this->NomeDaInstituicao->AdvancedSearch->unsetSession();
        $this->CodigoOrgao->AdvancedSearch->unsetSession();
        $this->NomeDepartamento->AdvancedSearch->unsetSession();
        $this->GrandeArea->AdvancedSearch->unsetSession();
        $this->NomeOrgao->AdvancedSearch->unsetSession();
        $this->Area->AdvancedSearch->unsetSession();
        $this->MaiorFormacaoTitulacao->AdvancedSearch->unsetSession();
        $this->SubArea->AdvancedSearch->unsetSession();
        $this->InicioTitulacao->AdvancedSearch->unsetSession();
        $this->LocalMaiorFormacao->AdvancedSearch->unsetSession();
        $this->FimTitulacao->AdvancedSearch->unsetSession();
        $this->NomeDoCargoFuncao->AdvancedSearch->unsetSession();
        $this->PossuiLivreDocencia->AdvancedSearch->unsetSession();
        $this->InicioAtuacao->AdvancedSearch->unsetSession();
        $this->LocalAtuacao->AdvancedSearch->unsetSession();
        $this->FimAtuacao->AdvancedSearch->unsetSession();
        $this->HorasSemanais->AdvancedSearch->unsetSession();
        $this->Identificacao->AdvancedSearch->unsetSession();
        $this->NumVezesProfessorVisitante->AdvancedSearch->unsetSession();
        $this->idLattes16->AdvancedSearch->unsetSession();
    }

    // Restore all search parameters
    protected function restoreSearchParms()
    {
        $this->RestoreSearch = true;

        // Restore basic search values
        $this->BasicSearch->load();

        // Restore advanced search values
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->load();
        $this->NomeOriginal->AdvancedSearch->load();
        $this->LinkLattes->AdvancedSearch->load();
        $this->NomeLattes->AdvancedSearch->load();
        $this->CidadeNatal->AdvancedSearch->load();
        $this->DataAtualizacao->AdvancedSearch->load();
        $this->HoraAtualizacao->AdvancedSearch->load();
        $this->EstadoNatal->AdvancedSearch->load();
        $this->Nacionalidade->AdvancedSearch->load();
        $this->PaisNatal->AdvancedSearch->load();
        $this->EstadoEnderecoProfissional->AdvancedSearch->load();
        $this->PaisEnderecoProfissional->AdvancedSearch->load();
        $this->CEP->AdvancedSearch->load();
        $this->CidadeEnderecoProfissional->AdvancedSearch->load();
        $this->CodigoInstituicaoProfissional->AdvancedSearch->load();
        $this->CodigoDepartamento->AdvancedSearch->load();
        $this->NomeDaInstituicao->AdvancedSearch->load();
        $this->CodigoOrgao->AdvancedSearch->load();
        $this->NomeDepartamento->AdvancedSearch->load();
        $this->GrandeArea->AdvancedSearch->load();
        $this->NomeOrgao->AdvancedSearch->load();
        $this->Area->AdvancedSearch->load();
        $this->MaiorFormacaoTitulacao->AdvancedSearch->load();
        $this->SubArea->AdvancedSearch->load();
        $this->InicioTitulacao->AdvancedSearch->load();
        $this->LocalMaiorFormacao->AdvancedSearch->load();
        $this->FimTitulacao->AdvancedSearch->load();
        $this->NomeDoCargoFuncao->AdvancedSearch->load();
        $this->PossuiLivreDocencia->AdvancedSearch->load();
        $this->InicioAtuacao->AdvancedSearch->load();
        $this->LocalAtuacao->AdvancedSearch->load();
        $this->FimAtuacao->AdvancedSearch->load();
        $this->HorasSemanais->AdvancedSearch->load();
        $this->Identificacao->AdvancedSearch->load();
        $this->NumVezesProfessorVisitante->AdvancedSearch->load();
        $this->idLattes16->AdvancedSearch->load();
    }

    // Set up sort parameters
    protected function setupSortOrder()
    {
        // Load default Sorting Order
        if ($this->Command != "json") {
            $defaultSort = $this->CriterioDeResolucaoDeNomes->Expression . " ASC" . ", " . $this->NomeOriginal->Expression . " ASC"; // Set up default sort
            if ($this->getSessionOrderBy() == "" && $defaultSort != "") {
                $this->setSessionOrderBy($defaultSort);
            }
        }

        // Check for "order" parameter
        if (Get("order") !== null) {
            $this->CurrentOrder = Get("order");
            $this->CurrentOrderType = Get("ordertype", "");
            $this->updateSort($this->CriterioDeResolucaoDeNomes); // CriterioDeResolucaoDeNomes
            $this->updateSort($this->NomeOriginal); // NomeOriginal
            $this->updateSort($this->LinkLattes); // LinkLattes
            $this->updateSort($this->NomeLattes); // NomeLattes
            $this->updateSort($this->CidadeNatal); // CidadeNatal
            $this->updateSort($this->DataAtualizacao); // DataAtualizacao
            $this->updateSort($this->EstadoNatal); // EstadoNatal
            $this->updateSort($this->Nacionalidade); // Nacionalidade
            $this->updateSort($this->PaisNatal); // PaisNatal
            $this->updateSort($this->EstadoEnderecoProfissional); // EstadoEnderecoProfissional
            $this->updateSort($this->PaisEnderecoProfissional); // PaisEnderecoProfissional
            $this->updateSort($this->CEP); // CEP
            $this->updateSort($this->CidadeEnderecoProfissional); // CidadeEnderecoProfissional
            $this->updateSort($this->CodigoInstituicaoProfissional); // CodigoInstituicaoProfissional
            $this->updateSort($this->CodigoDepartamento); // CodigoDepartamento
            $this->updateSort($this->NomeDaInstituicao); // NomeDaInstituicao
            $this->updateSort($this->CodigoOrgao); // CodigoOrgao
            $this->updateSort($this->NomeDepartamento); // NomeDepartamento
            $this->updateSort($this->GrandeArea); // GrandeArea
            $this->updateSort($this->NomeOrgao); // NomeOrgao
            $this->updateSort($this->Area); // Area
            $this->updateSort($this->MaiorFormacaoTitulacao); // MaiorFormacaoTitulacao
            $this->updateSort($this->SubArea); // SubArea
            $this->updateSort($this->InicioTitulacao); // InicioTitulacao
            $this->updateSort($this->LocalMaiorFormacao); // LocalMaiorFormacao
            $this->updateSort($this->FimTitulacao); // FimTitulacao
            $this->updateSort($this->NomeDoCargoFuncao); // NomeDoCargoFuncao
            $this->updateSort($this->PossuiLivreDocencia); // PossuiLivreDocencia
            $this->updateSort($this->InicioAtuacao); // InicioAtuacao
            $this->updateSort($this->LocalAtuacao); // LocalAtuacao
            $this->updateSort($this->FimAtuacao); // FimAtuacao
            $this->updateSort($this->HorasSemanais); // HorasSemanais
            $this->updateSort($this->Identificacao); // Identificação
            $this->updateSort($this->NumVezesProfessorVisitante); // NumVezesProfessorVisitante
            $this->updateSort($this->idLattes16); // idLattes16
            $this->setStartRecordNumber(1); // Reset start position
        }

        // Update field sort
        $this->updateFieldSort();
    }

    // Reset command
    // - cmd=reset (Reset search parameters)
    // - cmd=resetall (Reset search and master/detail parameters)
    // - cmd=resetsort (Reset sort parameters)
    protected function resetCmd()
    {
        // Check if reset command
        if (StartsString("reset", $this->Command)) {
            // Reset search criteria
            if ($this->Command == "reset" || $this->Command == "resetall") {
                $this->resetSearchParms();
            }

            // Reset (clear) sorting order
            if ($this->Command == "resetsort") {
                $orderBy = "";
                $this->setSessionOrderBy($orderBy);
                $this->CriterioDeResolucaoDeNomes->setSort("");
                $this->NomeOriginal->setSort("");
                $this->LinkLattes->setSort("");
                $this->NomeLattes->setSort("");
                $this->CidadeNatal->setSort("");
                $this->DataAtualizacao->setSort("");
                $this->HoraAtualizacao->setSort("");
                $this->EstadoNatal->setSort("");
                $this->Nacionalidade->setSort("");
                $this->PaisNatal->setSort("");
                $this->EstadoEnderecoProfissional->setSort("");
                $this->PaisEnderecoProfissional->setSort("");
                $this->CEP->setSort("");
                $this->CidadeEnderecoProfissional->setSort("");
                $this->CodigoInstituicaoProfissional->setSort("");
                $this->CodigoDepartamento->setSort("");
                $this->NomeDaInstituicao->setSort("");
                $this->CodigoOrgao->setSort("");
                $this->NomeDepartamento->setSort("");
                $this->GrandeArea->setSort("");
                $this->NomeOrgao->setSort("");
                $this->Area->setSort("");
                $this->MaiorFormacaoTitulacao->setSort("");
                $this->SubArea->setSort("");
                $this->InicioTitulacao->setSort("");
                $this->LocalMaiorFormacao->setSort("");
                $this->FimTitulacao->setSort("");
                $this->NomeDoCargoFuncao->setSort("");
                $this->PossuiLivreDocencia->setSort("");
                $this->InicioAtuacao->setSort("");
                $this->LocalAtuacao->setSort("");
                $this->FimAtuacao->setSort("");
                $this->HorasSemanais->setSort("");
                $this->Identificacao->setSort("");
                $this->NumVezesProfessorVisitante->setSort("");
                $this->idLattes16->setSort("");
            }

            // Reset start position
            $this->StartRecord = 1;
            $this->setStartRecordNumber($this->StartRecord);
        }
    }

    // Set up list options
    protected function setupListOptions()
    {
        global $Security, $Language;

        // Add group option item ("button")
        $item = &$this->ListOptions->addGroupOption();
        $item->Body = "";
        $item->OnLeft = true;
        $item->Visible = false;

        // "view"
        $item = &$this->ListOptions->add("view");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canView();
        $item->OnLeft = true;

        // List actions
        $item = &$this->ListOptions->add("listactions");
        $item->CssClass = "text-nowrap";
        $item->OnLeft = true;
        $item->Visible = false;
        $item->ShowInButtonGroup = false;
        $item->ShowInDropDown = false;

        // "checkbox"
        $item = &$this->ListOptions->add("checkbox");
        $item->Visible = false;
        $item->OnLeft = true;
        $item->Header = "<div class=\"form-check\"><input type=\"checkbox\" name=\"key\" id=\"key\" class=\"form-check-input\" data-ew-action=\"select-all-keys\"></div>";
        if ($item->OnLeft) {
            $item->moveTo(0);
        }
        $item->ShowInDropDown = false;
        $item->ShowInButtonGroup = false;

        // Drop down button for ListOptions
        $this->ListOptions->UseDropDownButton = false;
        $this->ListOptions->DropDownButtonPhrase = $Language->phrase("ButtonListOptions");
        $this->ListOptions->UseButtonGroup = false;
        if ($this->ListOptions->UseButtonGroup && IsMobile()) {
            $this->ListOptions->UseDropDownButton = true;
        }

        //$this->ListOptions->ButtonClass = ""; // Class for button group

        // Call ListOptions_Load event
        $this->listOptionsLoad();
        $this->setupListOptionsExt();
        $item = $this->ListOptions[$this->ListOptions->GroupOptionName];
        $item->Visible = $this->ListOptions->groupOptionVisible();
    }

    // Set up list options (extensions)
    protected function setupListOptionsExt()
    {
            // Set up list options (to be implemented by extensions)
    }

    // Render list options
    public function renderListOptions()
    {
        global $Security, $Language, $CurrentForm, $UserProfile;
        $this->ListOptions->loadDefault();

        // Call ListOptions_Rendering event
        $this->listOptionsRendering();
        $pageUrl = $this->pageUrl(false);
        if ($this->CurrentMode == "view") {
            // "view"
            $opt = $this->ListOptions["view"];
            $viewcaption = HtmlTitle($Language->phrase("ViewLink"));
            if ($Security->canView()) {
                if (IsMobile()) {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\">" . $Language->phrase("ViewLink") . "</a>";
                } else {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-table=\"p_pe_lattes_usp\" data-caption=\"" . $viewcaption . "\" data-ew-action=\"modal\" data-url=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\" data-btn=\"null\">" . $Language->phrase("ViewLink") . "</a>";
                }
            } else {
                $opt->Body = "";
            }
        } // End View mode

        // Set up list action buttons
        $opt = $this->ListOptions["listactions"];
        if ($opt && !$this->isExport() && !$this->CurrentAction) {
            $body = "";
            $links = [];
            foreach ($this->ListActions->Items as $listaction) {
                $action = $listaction->Action;
                $allowed = $listaction->Allow;
                if ($listaction->Select == ACTION_SINGLE && $allowed) {
                    $caption = $listaction->Caption;
                    $icon = ($listaction->Icon != "") ? "<i class=\"" . HtmlEncode(str_replace(" ew-icon", "", $listaction->Icon)) . "\" data-caption=\"" . HtmlTitle($caption) . "\"></i> " : "";
                    $link = "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_pe_lattes_usplist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button></li>";
                    if ($link != "") {
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_pe_lattes_usplist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button>";
                        }
                    }
                }
            }
            if (count($links) > 1) { // More than one buttons, use dropdown
                $body = "<button class=\"dropdown-toggle btn btn-default ew-actions\" title=\"" . HtmlTitle($Language->phrase("ListActionButton")) . "\" data-bs-toggle=\"dropdown\">" . $Language->phrase("ListActionButton") . "</button>";
                $content = "";
                foreach ($links as $link) {
                    $content .= "<li>" . $link . "</li>";
                }
                $body .= "<ul class=\"dropdown-menu" . ($opt->OnLeft ? "" : " dropdown-menu-right") . "\">" . $content . "</ul>";
                $body = "<div class=\"btn-group btn-group-sm\">" . $body . "</div>";
            }
            if (count($links) > 0) {
                $opt->Body = $body;
            }
        }

        // "checkbox"
        $opt = $this->ListOptions["checkbox"];
        $opt->Body = "<div class=\"form-check\"><input type=\"checkbox\" id=\"key_m_" . $this->RowCount . "\" name=\"key_m[]\" class=\"form-check-input ew-multi-select\" value=\"" . HtmlEncode($this->idLattes16->CurrentValue) . "\" data-ew-action=\"select-key\"></div>";
        $this->renderListOptionsExt();

        // Call ListOptions_Rendered event
        $this->listOptionsRendered();
    }

    // Render list options (extensions)
    protected function renderListOptionsExt()
    {
        // Render list options (to be implemented by extensions)
        global $Security, $Language;
    }

    // Set up other options
    protected function setupOtherOptions()
    {
        global $Language, $Security;
        $options = &$this->OtherOptions;
        $option = $options["action"];

        // Show column list for column visibility
        if ($this->UseColumnVisibility) {
            $option = $this->OtherOptions["column"];
            $item = &$option->addGroupOption();
            $item->Body = "";
            $item->Visible = $this->UseColumnVisibility;
            $option->add("CriterioDeResolucaoDeNomes", $this->createColumnOption("CriterioDeResolucaoDeNomes"));
            $option->add("NomeOriginal", $this->createColumnOption("NomeOriginal"));
            $option->add("LinkLattes", $this->createColumnOption("LinkLattes"));
            $option->add("NomeLattes", $this->createColumnOption("NomeLattes"));
            $option->add("CidadeNatal", $this->createColumnOption("CidadeNatal"));
            $option->add("DataAtualizacao", $this->createColumnOption("DataAtualizacao"));
            $option->add("EstadoNatal", $this->createColumnOption("EstadoNatal"));
            $option->add("Nacionalidade", $this->createColumnOption("Nacionalidade"));
            $option->add("PaisNatal", $this->createColumnOption("PaisNatal"));
            $option->add("EstadoEnderecoProfissional", $this->createColumnOption("EstadoEnderecoProfissional"));
            $option->add("PaisEnderecoProfissional", $this->createColumnOption("PaisEnderecoProfissional"));
            $option->add("CEP", $this->createColumnOption("CEP"));
            $option->add("CidadeEnderecoProfissional", $this->createColumnOption("CidadeEnderecoProfissional"));
            $option->add("CodigoInstituicaoProfissional", $this->createColumnOption("CodigoInstituicaoProfissional"));
            $option->add("CodigoDepartamento", $this->createColumnOption("CodigoDepartamento"));
            $option->add("NomeDaInstituicao", $this->createColumnOption("NomeDaInstituicao"));
            $option->add("CodigoOrgao", $this->createColumnOption("CodigoOrgao"));
            $option->add("NomeDepartamento", $this->createColumnOption("NomeDepartamento"));
            $option->add("GrandeArea", $this->createColumnOption("GrandeArea"));
            $option->add("NomeOrgao", $this->createColumnOption("NomeOrgao"));
            $option->add("Area", $this->createColumnOption("Area"));
            $option->add("MaiorFormacaoTitulacao", $this->createColumnOption("MaiorFormacaoTitulacao"));
            $option->add("SubArea", $this->createColumnOption("SubArea"));
            $option->add("InicioTitulacao", $this->createColumnOption("InicioTitulacao"));
            $option->add("LocalMaiorFormacao", $this->createColumnOption("LocalMaiorFormacao"));
            $option->add("FimTitulacao", $this->createColumnOption("FimTitulacao"));
            $option->add("NomeDoCargoFuncao", $this->createColumnOption("NomeDoCargoFuncao"));
            $option->add("PossuiLivreDocencia", $this->createColumnOption("PossuiLivreDocencia"));
            $option->add("InicioAtuacao", $this->createColumnOption("InicioAtuacao"));
            $option->add("LocalAtuacao", $this->createColumnOption("LocalAtuacao"));
            $option->add("FimAtuacao", $this->createColumnOption("FimAtuacao"));
            $option->add("HorasSemanais", $this->createColumnOption("HorasSemanais"));
            $option->add("Identificação", $this->createColumnOption("Identificação"));
            $option->add("NumVezesProfessorVisitante", $this->createColumnOption("NumVezesProfessorVisitante"));
            $option->add("idLattes16", $this->createColumnOption("idLattes16"));
        }

        // Set up options default
        foreach ($options as $name => $option) {
            if ($name != "column") { // Always use dropdown for column
                $option->UseDropDownButton = false;
                $option->UseButtonGroup = true;
            }
            //$option->ButtonClass = ""; // Class for button group
            $item = &$option->addGroupOption();
            $item->Body = "";
            $item->Visible = false;
        }
        $options["addedit"]->DropDownButtonPhrase = $Language->phrase("ButtonAddEdit");
        $options["detail"]->DropDownButtonPhrase = $Language->phrase("ButtonDetails");
        $options["action"]->DropDownButtonPhrase = $Language->phrase("ButtonActions");

        // Filter button
        $item = &$this->FilterOptions->add("savecurrentfilter");
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fp_pe_lattes_uspsrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fp_pe_lattes_uspsrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
        $item->Visible = true;
        $this->FilterOptions->UseDropDownButton = true;
        $this->FilterOptions->UseButtonGroup = !$this->FilterOptions->UseDropDownButton;
        $this->FilterOptions->DropDownButtonPhrase = $Language->phrase("Filters");

        // Add group option item
        $item = &$this->FilterOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;
    }

    // Create new column option
    public function createColumnOption($name)
    {
        $field = $this->Fields[$name] ?? false;
        if ($field && $field->Visible) {
            $item = new ListOption($field->Name);
            $item->Body = '<button class="dropdown-item">' .
                '<div class="form-check ew-dropdown-checkbox">' .
                '<div class="form-check-input ew-dropdown-check-input" data-field="' . $field->Param . '"></div>' .
                '<label class="form-check-label ew-dropdown-check-label">' . $field->caption() . '</label></div></button>';
            return $item;
        }
        return null;
    }

    // Render other options
    public function renderOtherOptions()
    {
        global $Language, $Security;
        $options = &$this->OtherOptions;
        $option = $options["action"];
        // Set up list action buttons
        foreach ($this->ListActions->Items as $listaction) {
            if ($listaction->Select == ACTION_MULTIPLE) {
                $item = &$option->add("custom_" . $listaction->Action);
                $caption = $listaction->Caption;
                $icon = ($listaction->Icon != "") ? '<i class="' . HtmlEncode($listaction->Icon) . '" data-caption="' . HtmlEncode($caption) . '"></i>' . $caption : $caption;
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fp_pe_lattes_usplist"' . $listaction->toDataAttrs() . '>' . $icon . '</button>';
                $item->Visible = $listaction->Allow;
            }
        }

        // Hide grid edit and other options
        if ($this->TotalRecords <= 0) {
            $option = $options["addedit"];
            $item = $option["gridedit"];
            if ($item) {
                $item->Visible = false;
            }
            $option = $options["action"];
            $option->hideAllOptions();
        }
    }

    // Process list action
    protected function processListAction()
    {
        global $Language, $Security, $Response;
        $userlist = "";
        $user = "";
        $filter = $this->getFilterFromRecordKeys();
        $userAction = Post("useraction", "");
        if ($filter != "" && $userAction != "") {
            // Check permission first
            $actionCaption = $userAction;
            if (array_key_exists($userAction, $this->ListActions->Items)) {
                $actionCaption = $this->ListActions[$userAction]->Caption;
                if (!$this->ListActions[$userAction]->Allow) {
                    $errmsg = str_replace('%s', $actionCaption, $Language->phrase("CustomActionNotAllowed"));
                    if (Post("ajax") == $userAction) { // Ajax
                        echo "<p class=\"text-danger\">" . $errmsg . "</p>";
                        return true;
                    } else {
                        $this->setFailureMessage($errmsg);
                        return false;
                    }
                }
            }
            $this->CurrentFilter = $filter;
            $sql = $this->getCurrentSql();
            $conn = $this->getConnection();
            $rs = LoadRecordset($sql, $conn);
            $this->UserAction = $userAction;
            $this->ActionValue = Post("actionvalue");

            // Call row action event
            if ($rs) {
                if ($this->UseTransaction) {
                    $conn->beginTransaction();
                }
                $this->SelectedCount = $rs->recordCount();
                $this->SelectedIndex = 0;
                while (!$rs->EOF) {
                    $this->SelectedIndex++;
                    $row = $rs->fields;
                    $processed = $this->rowCustomAction($userAction, $row);
                    if (!$processed) {
                        break;
                    }
                    $rs->moveNext();
                }
                if ($processed) {
                    if ($this->UseTransaction) { // Commit transaction
                        $conn->commit();
                    }
                    if ($this->getSuccessMessage() == "" && !ob_get_length() && !$Response->getBody()->getSize()) { // No output
                        $this->setSuccessMessage(str_replace('%s', $actionCaption, $Language->phrase("CustomActionCompleted"))); // Set up success message
                    }
                } else {
                    if ($this->UseTransaction) { // Rollback transaction
                        $conn->rollback();
                    }

                    // Set up error message
                    if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                        // Use the message, do nothing
                    } elseif ($this->CancelMessage != "") {
                        $this->setFailureMessage($this->CancelMessage);
                        $this->CancelMessage = "";
                    } else {
                        $this->setFailureMessage(str_replace('%s', $actionCaption, $Language->phrase("CustomActionFailed")));
                    }
                }
            }
            if ($rs) {
                $rs->close();
            }
            if (Post("ajax") == $userAction) { // Ajax
                if ($this->getSuccessMessage() != "") {
                    echo "<p class=\"text-success\">" . $this->getSuccessMessage() . "</p>";
                    $this->clearSuccessMessage(); // Clear message
                }
                if ($this->getFailureMessage() != "") {
                    echo "<p class=\"text-danger\">" . $this->getFailureMessage() . "</p>";
                    $this->clearFailureMessage(); // Clear message
                }
                return true;
            }
        }
        return false; // Not ajax request
    }

    // Load basic search values
    protected function loadBasicSearchValues()
    {
        $this->BasicSearch->setKeyword(Get(Config("TABLE_BASIC_SEARCH"), ""), false);
        if ($this->BasicSearch->Keyword != "" && $this->Command == "") {
            $this->Command = "search";
        }
        $this->BasicSearch->setType(Get(Config("TABLE_BASIC_SEARCH_TYPE"), ""), false);
    }

    // Load search values for validation
    protected function loadSearchValues()
    {
        // Load search values
        $hasValue = false;

        // CriterioDeResolucaoDeNomes
        if ($this->CriterioDeResolucaoDeNomes->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue != "" || $this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeOriginal
        if ($this->NomeOriginal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeOriginal->AdvancedSearch->SearchValue != "" || $this->NomeOriginal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // LinkLattes
        if ($this->LinkLattes->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->LinkLattes->AdvancedSearch->SearchValue != "" || $this->LinkLattes->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeLattes
        if ($this->NomeLattes->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeLattes->AdvancedSearch->SearchValue != "" || $this->NomeLattes->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CidadeNatal
        if ($this->CidadeNatal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CidadeNatal->AdvancedSearch->SearchValue != "" || $this->CidadeNatal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // DataAtualizacao
        if ($this->DataAtualizacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->DataAtualizacao->AdvancedSearch->SearchValue != "" || $this->DataAtualizacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // HoraAtualizacao
        if ($this->HoraAtualizacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->HoraAtualizacao->AdvancedSearch->SearchValue != "" || $this->HoraAtualizacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // EstadoNatal
        if ($this->EstadoNatal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->EstadoNatal->AdvancedSearch->SearchValue != "" || $this->EstadoNatal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Nacionalidade
        if ($this->Nacionalidade->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Nacionalidade->AdvancedSearch->SearchValue != "" || $this->Nacionalidade->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // PaisNatal
        if ($this->PaisNatal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->PaisNatal->AdvancedSearch->SearchValue != "" || $this->PaisNatal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // EstadoEnderecoProfissional
        if ($this->EstadoEnderecoProfissional->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue != "" || $this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // PaisEnderecoProfissional
        if ($this->PaisEnderecoProfissional->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->PaisEnderecoProfissional->AdvancedSearch->SearchValue != "" || $this->PaisEnderecoProfissional->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CEP
        if ($this->CEP->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CEP->AdvancedSearch->SearchValue != "" || $this->CEP->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CidadeEnderecoProfissional
        if ($this->CidadeEnderecoProfissional->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue != "" || $this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CodigoInstituicaoProfissional
        if ($this->CodigoInstituicaoProfissional->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue != "" || $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CodigoDepartamento
        if ($this->CodigoDepartamento->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CodigoDepartamento->AdvancedSearch->SearchValue != "" || $this->CodigoDepartamento->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeDaInstituicao
        if ($this->NomeDaInstituicao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeDaInstituicao->AdvancedSearch->SearchValue != "" || $this->NomeDaInstituicao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // CodigoOrgao
        if ($this->CodigoOrgao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->CodigoOrgao->AdvancedSearch->SearchValue != "" || $this->CodigoOrgao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeDepartamento
        if ($this->NomeDepartamento->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeDepartamento->AdvancedSearch->SearchValue != "" || $this->NomeDepartamento->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // GrandeArea
        if ($this->GrandeArea->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->GrandeArea->AdvancedSearch->SearchValue != "" || $this->GrandeArea->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeOrgao
        if ($this->NomeOrgao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeOrgao->AdvancedSearch->SearchValue != "" || $this->NomeOrgao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Area
        if ($this->Area->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Area->AdvancedSearch->SearchValue != "" || $this->Area->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // MaiorFormacaoTitulacao
        if ($this->MaiorFormacaoTitulacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue != "" || $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // SubArea
        if ($this->SubArea->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->SubArea->AdvancedSearch->SearchValue != "" || $this->SubArea->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // InicioTitulacao
        if ($this->InicioTitulacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->InicioTitulacao->AdvancedSearch->SearchValue != "" || $this->InicioTitulacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // LocalMaiorFormacao
        if ($this->LocalMaiorFormacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->LocalMaiorFormacao->AdvancedSearch->SearchValue != "" || $this->LocalMaiorFormacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // FimTitulacao
        if ($this->FimTitulacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->FimTitulacao->AdvancedSearch->SearchValue != "" || $this->FimTitulacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NomeDoCargoFuncao
        if ($this->NomeDoCargoFuncao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NomeDoCargoFuncao->AdvancedSearch->SearchValue != "" || $this->NomeDoCargoFuncao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // PossuiLivreDocencia
        if ($this->PossuiLivreDocencia->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->PossuiLivreDocencia->AdvancedSearch->SearchValue != "" || $this->PossuiLivreDocencia->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // InicioAtuacao
        if ($this->InicioAtuacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->InicioAtuacao->AdvancedSearch->SearchValue != "" || $this->InicioAtuacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // LocalAtuacao
        if ($this->LocalAtuacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->LocalAtuacao->AdvancedSearch->SearchValue != "" || $this->LocalAtuacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // FimAtuacao
        if ($this->FimAtuacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->FimAtuacao->AdvancedSearch->SearchValue != "" || $this->FimAtuacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // HorasSemanais
        if ($this->HorasSemanais->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->HorasSemanais->AdvancedSearch->SearchValue != "" || $this->HorasSemanais->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // Identificação
        if ($this->Identificacao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->Identificacao->AdvancedSearch->SearchValue != "" || $this->Identificacao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // NumVezesProfessorVisitante
        if ($this->NumVezesProfessorVisitante->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue != "" || $this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // idLattes16
        if ($this->idLattes16->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->idLattes16->AdvancedSearch->SearchValue != "" || $this->idLattes16->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }
        return $hasValue;
    }

    // Load recordset
    public function loadRecordset($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load recordset
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->execute();
        $rs = new Recordset($result, $sql);

        // Call Recordset Selected event
        $this->recordsetSelected($rs);
        return $rs;
    }

    // Load records as associative array
    public function loadRows($offset = -1, $rowcnt = -1)
    {
        // Load List page SQL (QueryBuilder)
        $sql = $this->getListSql();

        // Load recordset
        if ($offset > -1) {
            $sql->setFirstResult($offset);
        }
        if ($rowcnt > 0) {
            $sql->setMaxResults($rowcnt);
        }
        $result = $sql->execute();
        return $result->fetchAll(FetchMode::ASSOCIATIVE);
    }

    /**
     * Load row based on key values
     *
     * @return void
     */
    public function loadRow()
    {
        global $Security, $Language;
        $filter = $this->getRecordFilter();

        // Call Row Selecting event
        $this->rowSelecting($filter);

        // Load SQL based on filter
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $res = false;
        $row = $conn->fetchAssociative($sql);
        if ($row) {
            $res = true;
            $this->loadRowValues($row); // Load row values
        }
        return $res;
    }

    /**
     * Load row values from recordset or record
     *
     * @param Recordset|array $rs Record
     * @return void
     */
    public function loadRowValues($rs = null)
    {
        if (is_array($rs)) {
            $row = $rs;
        } elseif ($rs && property_exists($rs, "fields")) { // Recordset
            $row = $rs->fields;
        } else {
            $row = $this->newRow();
        }
        if (!$row) {
            return;
        }

        // Call Row Selected event
        $this->rowSelected($row);
        $this->CriterioDeResolucaoDeNomes->setDbValue($row['CriterioDeResolucaoDeNomes']);
        $this->NomeOriginal->setDbValue($row['NomeOriginal']);
        $this->LinkLattes->setDbValue($row['LinkLattes']);
        $this->NomeLattes->setDbValue($row['NomeLattes']);
        $this->CidadeNatal->setDbValue($row['CidadeNatal']);
        $this->DataAtualizacao->setDbValue($row['DataAtualizacao']);
        $this->HoraAtualizacao->setDbValue($row['HoraAtualizacao']);
        $this->EstadoNatal->setDbValue($row['EstadoNatal']);
        $this->Nacionalidade->setDbValue($row['Nacionalidade']);
        $this->PaisNatal->setDbValue($row['PaisNatal']);
        $this->EstadoEnderecoProfissional->setDbValue($row['EstadoEnderecoProfissional']);
        $this->PaisEnderecoProfissional->setDbValue($row['PaisEnderecoProfissional']);
        $this->CEP->setDbValue($row['CEP']);
        $this->CidadeEnderecoProfissional->setDbValue($row['CidadeEnderecoProfissional']);
        $this->CodigoInstituicaoProfissional->setDbValue($row['CodigoInstituicaoProfissional']);
        $this->CodigoDepartamento->setDbValue($row['CodigoDepartamento']);
        $this->NomeDaInstituicao->setDbValue($row['NomeDaInstituicao']);
        $this->CodigoOrgao->setDbValue($row['CodigoOrgao']);
        $this->NomeDepartamento->setDbValue($row['NomeDepartamento']);
        $this->GrandeArea->setDbValue($row['GrandeArea']);
        $this->NomeOrgao->setDbValue($row['NomeOrgao']);
        $this->Area->setDbValue($row['Area']);
        $this->MaiorFormacaoTitulacao->setDbValue($row['MaiorFormacaoTitulacao']);
        $this->SubArea->setDbValue($row['SubArea']);
        $this->InicioTitulacao->setDbValue($row['InicioTitulacao']);
        $this->LocalMaiorFormacao->setDbValue($row['LocalMaiorFormacao']);
        $this->FimTitulacao->setDbValue($row['FimTitulacao']);
        $this->NomeDoCargoFuncao->setDbValue($row['NomeDoCargoFuncao']);
        $this->PossuiLivreDocencia->setDbValue($row['PossuiLivreDocencia']);
        $this->InicioAtuacao->setDbValue($row['InicioAtuacao']);
        $this->LocalAtuacao->setDbValue($row['LocalAtuacao']);
        $this->FimAtuacao->setDbValue($row['FimAtuacao']);
        $this->HorasSemanais->setDbValue($row['HorasSemanais']);
        $this->Identificacao->setDbValue($row['Identificação']);
        $this->NumVezesProfessorVisitante->setDbValue($row['NumVezesProfessorVisitante']);
        $this->idLattes16->setDbValue($row['idLattes16']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['CriterioDeResolucaoDeNomes'] = $this->CriterioDeResolucaoDeNomes->DefaultValue;
        $row['NomeOriginal'] = $this->NomeOriginal->DefaultValue;
        $row['LinkLattes'] = $this->LinkLattes->DefaultValue;
        $row['NomeLattes'] = $this->NomeLattes->DefaultValue;
        $row['CidadeNatal'] = $this->CidadeNatal->DefaultValue;
        $row['DataAtualizacao'] = $this->DataAtualizacao->DefaultValue;
        $row['HoraAtualizacao'] = $this->HoraAtualizacao->DefaultValue;
        $row['EstadoNatal'] = $this->EstadoNatal->DefaultValue;
        $row['Nacionalidade'] = $this->Nacionalidade->DefaultValue;
        $row['PaisNatal'] = $this->PaisNatal->DefaultValue;
        $row['EstadoEnderecoProfissional'] = $this->EstadoEnderecoProfissional->DefaultValue;
        $row['PaisEnderecoProfissional'] = $this->PaisEnderecoProfissional->DefaultValue;
        $row['CEP'] = $this->CEP->DefaultValue;
        $row['CidadeEnderecoProfissional'] = $this->CidadeEnderecoProfissional->DefaultValue;
        $row['CodigoInstituicaoProfissional'] = $this->CodigoInstituicaoProfissional->DefaultValue;
        $row['CodigoDepartamento'] = $this->CodigoDepartamento->DefaultValue;
        $row['NomeDaInstituicao'] = $this->NomeDaInstituicao->DefaultValue;
        $row['CodigoOrgao'] = $this->CodigoOrgao->DefaultValue;
        $row['NomeDepartamento'] = $this->NomeDepartamento->DefaultValue;
        $row['GrandeArea'] = $this->GrandeArea->DefaultValue;
        $row['NomeOrgao'] = $this->NomeOrgao->DefaultValue;
        $row['Area'] = $this->Area->DefaultValue;
        $row['MaiorFormacaoTitulacao'] = $this->MaiorFormacaoTitulacao->DefaultValue;
        $row['SubArea'] = $this->SubArea->DefaultValue;
        $row['InicioTitulacao'] = $this->InicioTitulacao->DefaultValue;
        $row['LocalMaiorFormacao'] = $this->LocalMaiorFormacao->DefaultValue;
        $row['FimTitulacao'] = $this->FimTitulacao->DefaultValue;
        $row['NomeDoCargoFuncao'] = $this->NomeDoCargoFuncao->DefaultValue;
        $row['PossuiLivreDocencia'] = $this->PossuiLivreDocencia->DefaultValue;
        $row['InicioAtuacao'] = $this->InicioAtuacao->DefaultValue;
        $row['LocalAtuacao'] = $this->LocalAtuacao->DefaultValue;
        $row['FimAtuacao'] = $this->FimAtuacao->DefaultValue;
        $row['HorasSemanais'] = $this->HorasSemanais->DefaultValue;
        $row['Identificação'] = $this->Identificacao->DefaultValue;
        $row['NumVezesProfessorVisitante'] = $this->NumVezesProfessorVisitante->DefaultValue;
        $row['idLattes16'] = $this->idLattes16->DefaultValue;
        return $row;
    }

    // Load old record
    protected function loadOldRecord()
    {
        // Load old record
        $this->OldRecordset = null;
        $validKey = $this->OldKey != "";
        if ($validKey) {
            $this->CurrentFilter = $this->getRecordFilter();
            $sql = $this->getCurrentSql();
            $conn = $this->getConnection();
            $this->OldRecordset = LoadRecordset($sql, $conn);
        }
        $this->loadRowValues($this->OldRecordset); // Load row values
        return $validKey;
    }

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs
        $this->ViewUrl = $this->getViewUrl();
        $this->EditUrl = $this->getEditUrl();
        $this->InlineEditUrl = $this->getInlineEditUrl();
        $this->CopyUrl = $this->getCopyUrl();
        $this->InlineCopyUrl = $this->getInlineCopyUrl();
        $this->DeleteUrl = $this->getDeleteUrl();

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // CriterioDeResolucaoDeNomes

        // NomeOriginal

        // LinkLattes

        // NomeLattes

        // CidadeNatal

        // DataAtualizacao

        // HoraAtualizacao

        // EstadoNatal

        // Nacionalidade

        // PaisNatal

        // EstadoEnderecoProfissional

        // PaisEnderecoProfissional

        // CEP

        // CidadeEnderecoProfissional

        // CodigoInstituicaoProfissional

        // CodigoDepartamento

        // NomeDaInstituicao

        // CodigoOrgao

        // NomeDepartamento

        // GrandeArea

        // NomeOrgao

        // Area

        // MaiorFormacaoTitulacao

        // SubArea

        // InicioTitulacao

        // LocalMaiorFormacao

        // FimTitulacao

        // NomeDoCargoFuncao

        // PossuiLivreDocencia

        // InicioAtuacao

        // LocalAtuacao

        // FimAtuacao

        // HorasSemanais

        // Identificação

        // NumVezesProfessorVisitante

        // idLattes16

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // CriterioDeResolucaoDeNomes
            $this->CriterioDeResolucaoDeNomes->ViewValue = $this->CriterioDeResolucaoDeNomes->CurrentValue;
            $this->CriterioDeResolucaoDeNomes->ViewValue = FormatNumber($this->CriterioDeResolucaoDeNomes->ViewValue, $this->CriterioDeResolucaoDeNomes->formatPattern());
            $this->CriterioDeResolucaoDeNomes->ViewCustomAttributes = "";

            // NomeOriginal
            $this->NomeOriginal->ViewValue = $this->NomeOriginal->CurrentValue;
            $this->NomeOriginal->ViewCustomAttributes = "";

            // LinkLattes
            $this->LinkLattes->ViewValue = $this->LinkLattes->CurrentValue;
            $this->LinkLattes->ViewCustomAttributes = "";

            // NomeLattes
            $this->NomeLattes->ViewValue = $this->NomeLattes->CurrentValue;
            $this->NomeLattes->ViewCustomAttributes = "";

            // CidadeNatal
            $this->CidadeNatal->ViewValue = $this->CidadeNatal->CurrentValue;
            $this->CidadeNatal->ViewCustomAttributes = "";

            // DataAtualizacao
            $this->DataAtualizacao->ViewValue = $this->DataAtualizacao->CurrentValue;
            $this->DataAtualizacao->ViewCustomAttributes = "";

            // HoraAtualizacao
            $this->HoraAtualizacao->ViewValue = $this->HoraAtualizacao->CurrentValue;
            $this->HoraAtualizacao->ViewCustomAttributes = "";

            // EstadoNatal
            $this->EstadoNatal->ViewValue = $this->EstadoNatal->CurrentValue;
            $this->EstadoNatal->ViewCustomAttributes = "";

            // Nacionalidade
            $this->Nacionalidade->ViewValue = $this->Nacionalidade->CurrentValue;
            $this->Nacionalidade->ViewCustomAttributes = "";

            // PaisNatal
            $this->PaisNatal->ViewValue = $this->PaisNatal->CurrentValue;
            $this->PaisNatal->ViewCustomAttributes = "";

            // EstadoEnderecoProfissional
            $this->EstadoEnderecoProfissional->ViewValue = $this->EstadoEnderecoProfissional->CurrentValue;
            $this->EstadoEnderecoProfissional->ViewCustomAttributes = "";

            // PaisEnderecoProfissional
            $this->PaisEnderecoProfissional->ViewValue = $this->PaisEnderecoProfissional->CurrentValue;
            $this->PaisEnderecoProfissional->ViewCustomAttributes = "";

            // CEP
            $this->CEP->ViewValue = $this->CEP->CurrentValue;
            $this->CEP->ViewCustomAttributes = "";

            // CidadeEnderecoProfissional
            $this->CidadeEnderecoProfissional->ViewValue = $this->CidadeEnderecoProfissional->CurrentValue;
            $this->CidadeEnderecoProfissional->ViewCustomAttributes = "";

            // CodigoInstituicaoProfissional
            $this->CodigoInstituicaoProfissional->ViewValue = $this->CodigoInstituicaoProfissional->CurrentValue;
            $this->CodigoInstituicaoProfissional->ViewCustomAttributes = "";

            // CodigoDepartamento
            $this->CodigoDepartamento->ViewValue = $this->CodigoDepartamento->CurrentValue;
            $this->CodigoDepartamento->ViewCustomAttributes = "";

            // NomeDaInstituicao
            $this->NomeDaInstituicao->ViewValue = $this->NomeDaInstituicao->CurrentValue;
            $this->NomeDaInstituicao->ViewCustomAttributes = "";

            // CodigoOrgao
            $this->CodigoOrgao->ViewValue = $this->CodigoOrgao->CurrentValue;
            $this->CodigoOrgao->ViewCustomAttributes = "";

            // NomeDepartamento
            $this->NomeDepartamento->ViewValue = $this->NomeDepartamento->CurrentValue;
            $this->NomeDepartamento->ViewCustomAttributes = "";

            // GrandeArea
            $this->GrandeArea->ViewValue = $this->GrandeArea->CurrentValue;
            $this->GrandeArea->ViewCustomAttributes = "";

            // NomeOrgao
            $this->NomeOrgao->ViewValue = $this->NomeOrgao->CurrentValue;
            $this->NomeOrgao->ViewCustomAttributes = "";

            // Area
            $this->Area->ViewValue = $this->Area->CurrentValue;
            $this->Area->ViewCustomAttributes = "";

            // MaiorFormacaoTitulacao
            $this->MaiorFormacaoTitulacao->ViewValue = $this->MaiorFormacaoTitulacao->CurrentValue;
            $this->MaiorFormacaoTitulacao->ViewCustomAttributes = "";

            // SubArea
            $this->SubArea->ViewValue = $this->SubArea->CurrentValue;
            $this->SubArea->ViewCustomAttributes = "";

            // InicioTitulacao
            $this->InicioTitulacao->ViewValue = $this->InicioTitulacao->CurrentValue;
            $this->InicioTitulacao->ViewCustomAttributes = "";

            // LocalMaiorFormacao
            $this->LocalMaiorFormacao->ViewValue = $this->LocalMaiorFormacao->CurrentValue;
            $this->LocalMaiorFormacao->ViewCustomAttributes = "";

            // FimTitulacao
            $this->FimTitulacao->ViewValue = $this->FimTitulacao->CurrentValue;
            $this->FimTitulacao->ViewCustomAttributes = "";

            // NomeDoCargoFuncao
            $this->NomeDoCargoFuncao->ViewValue = $this->NomeDoCargoFuncao->CurrentValue;
            $this->NomeDoCargoFuncao->ViewCustomAttributes = "";

            // PossuiLivreDocencia
            $this->PossuiLivreDocencia->ViewValue = $this->PossuiLivreDocencia->CurrentValue;
            $this->PossuiLivreDocencia->ViewCustomAttributes = "";

            // InicioAtuacao
            $this->InicioAtuacao->ViewValue = $this->InicioAtuacao->CurrentValue;
            $this->InicioAtuacao->ViewCustomAttributes = "";

            // LocalAtuacao
            $this->LocalAtuacao->ViewValue = $this->LocalAtuacao->CurrentValue;
            $this->LocalAtuacao->ViewCustomAttributes = "";

            // FimAtuacao
            $this->FimAtuacao->ViewValue = $this->FimAtuacao->CurrentValue;
            $this->FimAtuacao->ViewCustomAttributes = "";

            // HorasSemanais
            $this->HorasSemanais->ViewValue = $this->HorasSemanais->CurrentValue;
            $this->HorasSemanais->ViewCustomAttributes = "";

            // Identificação
            $this->Identificacao->ViewValue = $this->Identificacao->CurrentValue;
            $this->Identificacao->ViewCustomAttributes = "";

            // NumVezesProfessorVisitante
            $this->NumVezesProfessorVisitante->ViewValue = $this->NumVezesProfessorVisitante->CurrentValue;
            $this->NumVezesProfessorVisitante->ViewCustomAttributes = "";

            // idLattes16
            $this->idLattes16->ViewValue = $this->idLattes16->CurrentValue;
            $this->idLattes16->ViewCustomAttributes = "";

            // CriterioDeResolucaoDeNomes
            $this->CriterioDeResolucaoDeNomes->LinkCustomAttributes = "";
            $this->CriterioDeResolucaoDeNomes->HrefValue = "";
            $this->CriterioDeResolucaoDeNomes->TooltipValue = "";

            // NomeOriginal
            $this->NomeOriginal->LinkCustomAttributes = "";
            $this->NomeOriginal->HrefValue = "";
            $this->NomeOriginal->TooltipValue = "";

            // LinkLattes
            $this->LinkLattes->LinkCustomAttributes = "";
            $this->LinkLattes->HrefValue = "";
            $this->LinkLattes->TooltipValue = "";

            // NomeLattes
            $this->NomeLattes->LinkCustomAttributes = "";
            $this->NomeLattes->HrefValue = "";
            $this->NomeLattes->TooltipValue = "";

            // CidadeNatal
            $this->CidadeNatal->LinkCustomAttributes = "";
            $this->CidadeNatal->HrefValue = "";
            $this->CidadeNatal->TooltipValue = "";

            // DataAtualizacao
            $this->DataAtualizacao->LinkCustomAttributes = "";
            $this->DataAtualizacao->HrefValue = "";
            $this->DataAtualizacao->TooltipValue = "";

            // EstadoNatal
            $this->EstadoNatal->LinkCustomAttributes = "";
            $this->EstadoNatal->HrefValue = "";
            $this->EstadoNatal->TooltipValue = "";

            // Nacionalidade
            $this->Nacionalidade->LinkCustomAttributes = "";
            $this->Nacionalidade->HrefValue = "";
            $this->Nacionalidade->TooltipValue = "";

            // PaisNatal
            $this->PaisNatal->LinkCustomAttributes = "";
            $this->PaisNatal->HrefValue = "";
            $this->PaisNatal->TooltipValue = "";

            // EstadoEnderecoProfissional
            $this->EstadoEnderecoProfissional->LinkCustomAttributes = "";
            $this->EstadoEnderecoProfissional->HrefValue = "";
            $this->EstadoEnderecoProfissional->TooltipValue = "";

            // PaisEnderecoProfissional
            $this->PaisEnderecoProfissional->LinkCustomAttributes = "";
            $this->PaisEnderecoProfissional->HrefValue = "";
            $this->PaisEnderecoProfissional->TooltipValue = "";

            // CEP
            $this->CEP->LinkCustomAttributes = "";
            $this->CEP->HrefValue = "";
            $this->CEP->TooltipValue = "";

            // CidadeEnderecoProfissional
            $this->CidadeEnderecoProfissional->LinkCustomAttributes = "";
            $this->CidadeEnderecoProfissional->HrefValue = "";
            $this->CidadeEnderecoProfissional->TooltipValue = "";

            // CodigoInstituicaoProfissional
            $this->CodigoInstituicaoProfissional->LinkCustomAttributes = "";
            $this->CodigoInstituicaoProfissional->HrefValue = "";
            $this->CodigoInstituicaoProfissional->TooltipValue = "";

            // CodigoDepartamento
            $this->CodigoDepartamento->LinkCustomAttributes = "";
            $this->CodigoDepartamento->HrefValue = "";
            $this->CodigoDepartamento->TooltipValue = "";

            // NomeDaInstituicao
            $this->NomeDaInstituicao->LinkCustomAttributes = "";
            $this->NomeDaInstituicao->HrefValue = "";
            $this->NomeDaInstituicao->TooltipValue = "";

            // CodigoOrgao
            $this->CodigoOrgao->LinkCustomAttributes = "";
            $this->CodigoOrgao->HrefValue = "";
            $this->CodigoOrgao->TooltipValue = "";

            // NomeDepartamento
            $this->NomeDepartamento->LinkCustomAttributes = "";
            $this->NomeDepartamento->HrefValue = "";
            $this->NomeDepartamento->TooltipValue = "";

            // GrandeArea
            $this->GrandeArea->LinkCustomAttributes = "";
            $this->GrandeArea->HrefValue = "";
            $this->GrandeArea->TooltipValue = "";

            // NomeOrgao
            $this->NomeOrgao->LinkCustomAttributes = "";
            $this->NomeOrgao->HrefValue = "";
            $this->NomeOrgao->TooltipValue = "";

            // Area
            $this->Area->LinkCustomAttributes = "";
            $this->Area->HrefValue = "";
            $this->Area->TooltipValue = "";

            // MaiorFormacaoTitulacao
            $this->MaiorFormacaoTitulacao->LinkCustomAttributes = "";
            $this->MaiorFormacaoTitulacao->HrefValue = "";
            $this->MaiorFormacaoTitulacao->TooltipValue = "";

            // SubArea
            $this->SubArea->LinkCustomAttributes = "";
            $this->SubArea->HrefValue = "";
            $this->SubArea->TooltipValue = "";

            // InicioTitulacao
            $this->InicioTitulacao->LinkCustomAttributes = "";
            $this->InicioTitulacao->HrefValue = "";
            $this->InicioTitulacao->TooltipValue = "";

            // LocalMaiorFormacao
            $this->LocalMaiorFormacao->LinkCustomAttributes = "";
            $this->LocalMaiorFormacao->HrefValue = "";
            $this->LocalMaiorFormacao->TooltipValue = "";

            // FimTitulacao
            $this->FimTitulacao->LinkCustomAttributes = "";
            $this->FimTitulacao->HrefValue = "";
            $this->FimTitulacao->TooltipValue = "";

            // NomeDoCargoFuncao
            $this->NomeDoCargoFuncao->LinkCustomAttributes = "";
            $this->NomeDoCargoFuncao->HrefValue = "";
            $this->NomeDoCargoFuncao->TooltipValue = "";

            // PossuiLivreDocencia
            $this->PossuiLivreDocencia->LinkCustomAttributes = "";
            $this->PossuiLivreDocencia->HrefValue = "";
            $this->PossuiLivreDocencia->TooltipValue = "";

            // InicioAtuacao
            $this->InicioAtuacao->LinkCustomAttributes = "";
            $this->InicioAtuacao->HrefValue = "";
            $this->InicioAtuacao->TooltipValue = "";

            // LocalAtuacao
            $this->LocalAtuacao->LinkCustomAttributes = "";
            $this->LocalAtuacao->HrefValue = "";
            $this->LocalAtuacao->TooltipValue = "";

            // FimAtuacao
            $this->FimAtuacao->LinkCustomAttributes = "";
            $this->FimAtuacao->HrefValue = "";
            $this->FimAtuacao->TooltipValue = "";

            // HorasSemanais
            $this->HorasSemanais->LinkCustomAttributes = "";
            $this->HorasSemanais->HrefValue = "";
            $this->HorasSemanais->TooltipValue = "";

            // Identificação
            $this->Identificacao->LinkCustomAttributes = "";
            $this->Identificacao->HrefValue = "";
            $this->Identificacao->TooltipValue = "";

            // NumVezesProfessorVisitante
            $this->NumVezesProfessorVisitante->LinkCustomAttributes = "";
            $this->NumVezesProfessorVisitante->HrefValue = "";
            $this->NumVezesProfessorVisitante->TooltipValue = "";

            // idLattes16
            $this->idLattes16->LinkCustomAttributes = "";
            $this->idLattes16->HrefValue = "";
            $this->idLattes16->TooltipValue = "";
        } elseif ($this->RowType == ROWTYPE_SEARCH) {
            // CriterioDeResolucaoDeNomes
            $this->CriterioDeResolucaoDeNomes->setupEditAttributes();
            $this->CriterioDeResolucaoDeNomes->EditCustomAttributes = "";
            $this->CriterioDeResolucaoDeNomes->EditValue = HtmlEncode($this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue);

            // NomeOriginal
            $this->NomeOriginal->setupEditAttributes();
            $this->NomeOriginal->EditCustomAttributes = "";
            if (!$this->NomeOriginal->Raw) {
                $this->NomeOriginal->AdvancedSearch->SearchValue = HtmlDecode($this->NomeOriginal->AdvancedSearch->SearchValue);
            }
            $this->NomeOriginal->EditValue = HtmlEncode($this->NomeOriginal->AdvancedSearch->SearchValue);

            // LinkLattes
            $this->LinkLattes->setupEditAttributes();
            $this->LinkLattes->EditCustomAttributes = "";
            if (!$this->LinkLattes->Raw) {
                $this->LinkLattes->AdvancedSearch->SearchValue = HtmlDecode($this->LinkLattes->AdvancedSearch->SearchValue);
            }
            $this->LinkLattes->EditValue = HtmlEncode($this->LinkLattes->AdvancedSearch->SearchValue);

            // NomeLattes
            $this->NomeLattes->setupEditAttributes();
            $this->NomeLattes->EditCustomAttributes = "";
            if (!$this->NomeLattes->Raw) {
                $this->NomeLattes->AdvancedSearch->SearchValue = HtmlDecode($this->NomeLattes->AdvancedSearch->SearchValue);
            }
            $this->NomeLattes->EditValue = HtmlEncode($this->NomeLattes->AdvancedSearch->SearchValue);

            // CidadeNatal
            $this->CidadeNatal->setupEditAttributes();
            $this->CidadeNatal->EditCustomAttributes = "";
            if (!$this->CidadeNatal->Raw) {
                $this->CidadeNatal->AdvancedSearch->SearchValue = HtmlDecode($this->CidadeNatal->AdvancedSearch->SearchValue);
            }
            $this->CidadeNatal->EditValue = HtmlEncode($this->CidadeNatal->AdvancedSearch->SearchValue);

            // DataAtualizacao
            $this->DataAtualizacao->setupEditAttributes();
            $this->DataAtualizacao->EditCustomAttributes = "";
            if (!$this->DataAtualizacao->Raw) {
                $this->DataAtualizacao->AdvancedSearch->SearchValue = HtmlDecode($this->DataAtualizacao->AdvancedSearch->SearchValue);
            }
            $this->DataAtualizacao->EditValue = HtmlEncode($this->DataAtualizacao->AdvancedSearch->SearchValue);

            // EstadoNatal
            $this->EstadoNatal->setupEditAttributes();
            $this->EstadoNatal->EditCustomAttributes = "";
            if (!$this->EstadoNatal->Raw) {
                $this->EstadoNatal->AdvancedSearch->SearchValue = HtmlDecode($this->EstadoNatal->AdvancedSearch->SearchValue);
            }
            $this->EstadoNatal->EditValue = HtmlEncode($this->EstadoNatal->AdvancedSearch->SearchValue);

            // Nacionalidade
            $this->Nacionalidade->setupEditAttributes();
            $this->Nacionalidade->EditCustomAttributes = "";
            if (!$this->Nacionalidade->Raw) {
                $this->Nacionalidade->AdvancedSearch->SearchValue = HtmlDecode($this->Nacionalidade->AdvancedSearch->SearchValue);
            }
            $this->Nacionalidade->EditValue = HtmlEncode($this->Nacionalidade->AdvancedSearch->SearchValue);

            // PaisNatal
            $this->PaisNatal->setupEditAttributes();
            $this->PaisNatal->EditCustomAttributes = "";
            if (!$this->PaisNatal->Raw) {
                $this->PaisNatal->AdvancedSearch->SearchValue = HtmlDecode($this->PaisNatal->AdvancedSearch->SearchValue);
            }
            $this->PaisNatal->EditValue = HtmlEncode($this->PaisNatal->AdvancedSearch->SearchValue);

            // EstadoEnderecoProfissional
            $this->EstadoEnderecoProfissional->setupEditAttributes();
            $this->EstadoEnderecoProfissional->EditCustomAttributes = "";
            if (!$this->EstadoEnderecoProfissional->Raw) {
                $this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue = HtmlDecode($this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue);
            }
            $this->EstadoEnderecoProfissional->EditValue = HtmlEncode($this->EstadoEnderecoProfissional->AdvancedSearch->SearchValue);

            // PaisEnderecoProfissional
            $this->PaisEnderecoProfissional->setupEditAttributes();
            $this->PaisEnderecoProfissional->EditCustomAttributes = "";
            if (!$this->PaisEnderecoProfissional->Raw) {
                $this->PaisEnderecoProfissional->AdvancedSearch->SearchValue = HtmlDecode($this->PaisEnderecoProfissional->AdvancedSearch->SearchValue);
            }
            $this->PaisEnderecoProfissional->EditValue = HtmlEncode($this->PaisEnderecoProfissional->AdvancedSearch->SearchValue);

            // CEP
            $this->CEP->setupEditAttributes();
            $this->CEP->EditCustomAttributes = "";
            if (!$this->CEP->Raw) {
                $this->CEP->AdvancedSearch->SearchValue = HtmlDecode($this->CEP->AdvancedSearch->SearchValue);
            }
            $this->CEP->EditValue = HtmlEncode($this->CEP->AdvancedSearch->SearchValue);

            // CidadeEnderecoProfissional
            $this->CidadeEnderecoProfissional->setupEditAttributes();
            $this->CidadeEnderecoProfissional->EditCustomAttributes = "";
            if (!$this->CidadeEnderecoProfissional->Raw) {
                $this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue = HtmlDecode($this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue);
            }
            $this->CidadeEnderecoProfissional->EditValue = HtmlEncode($this->CidadeEnderecoProfissional->AdvancedSearch->SearchValue);

            // CodigoInstituicaoProfissional
            $this->CodigoInstituicaoProfissional->setupEditAttributes();
            $this->CodigoInstituicaoProfissional->EditCustomAttributes = "";
            if (!$this->CodigoInstituicaoProfissional->Raw) {
                $this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue = HtmlDecode($this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue);
            }
            $this->CodigoInstituicaoProfissional->EditValue = HtmlEncode($this->CodigoInstituicaoProfissional->AdvancedSearch->SearchValue);

            // CodigoDepartamento
            $this->CodigoDepartamento->setupEditAttributes();
            $this->CodigoDepartamento->EditCustomAttributes = "";
            if (!$this->CodigoDepartamento->Raw) {
                $this->CodigoDepartamento->AdvancedSearch->SearchValue = HtmlDecode($this->CodigoDepartamento->AdvancedSearch->SearchValue);
            }
            $this->CodigoDepartamento->EditValue = HtmlEncode($this->CodigoDepartamento->AdvancedSearch->SearchValue);

            // NomeDaInstituicao
            $this->NomeDaInstituicao->setupEditAttributes();
            $this->NomeDaInstituicao->EditCustomAttributes = "";
            if (!$this->NomeDaInstituicao->Raw) {
                $this->NomeDaInstituicao->AdvancedSearch->SearchValue = HtmlDecode($this->NomeDaInstituicao->AdvancedSearch->SearchValue);
            }
            $this->NomeDaInstituicao->EditValue = HtmlEncode($this->NomeDaInstituicao->AdvancedSearch->SearchValue);

            // CodigoOrgao
            $this->CodigoOrgao->setupEditAttributes();
            $this->CodigoOrgao->EditCustomAttributes = "";
            if (!$this->CodigoOrgao->Raw) {
                $this->CodigoOrgao->AdvancedSearch->SearchValue = HtmlDecode($this->CodigoOrgao->AdvancedSearch->SearchValue);
            }
            $this->CodigoOrgao->EditValue = HtmlEncode($this->CodigoOrgao->AdvancedSearch->SearchValue);

            // NomeDepartamento
            $this->NomeDepartamento->setupEditAttributes();
            $this->NomeDepartamento->EditCustomAttributes = "";
            if (!$this->NomeDepartamento->Raw) {
                $this->NomeDepartamento->AdvancedSearch->SearchValue = HtmlDecode($this->NomeDepartamento->AdvancedSearch->SearchValue);
            }
            $this->NomeDepartamento->EditValue = HtmlEncode($this->NomeDepartamento->AdvancedSearch->SearchValue);

            // GrandeArea
            $this->GrandeArea->setupEditAttributes();
            $this->GrandeArea->EditCustomAttributes = "";
            if (!$this->GrandeArea->Raw) {
                $this->GrandeArea->AdvancedSearch->SearchValue = HtmlDecode($this->GrandeArea->AdvancedSearch->SearchValue);
            }
            $this->GrandeArea->EditValue = HtmlEncode($this->GrandeArea->AdvancedSearch->SearchValue);

            // NomeOrgao
            $this->NomeOrgao->setupEditAttributes();
            $this->NomeOrgao->EditCustomAttributes = "";
            if (!$this->NomeOrgao->Raw) {
                $this->NomeOrgao->AdvancedSearch->SearchValue = HtmlDecode($this->NomeOrgao->AdvancedSearch->SearchValue);
            }
            $this->NomeOrgao->EditValue = HtmlEncode($this->NomeOrgao->AdvancedSearch->SearchValue);

            // Area
            $this->Area->setupEditAttributes();
            $this->Area->EditCustomAttributes = "";
            if (!$this->Area->Raw) {
                $this->Area->AdvancedSearch->SearchValue = HtmlDecode($this->Area->AdvancedSearch->SearchValue);
            }
            $this->Area->EditValue = HtmlEncode($this->Area->AdvancedSearch->SearchValue);

            // MaiorFormacaoTitulacao
            $this->MaiorFormacaoTitulacao->setupEditAttributes();
            $this->MaiorFormacaoTitulacao->EditCustomAttributes = "";
            if (!$this->MaiorFormacaoTitulacao->Raw) {
                $this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue = HtmlDecode($this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue);
            }
            $this->MaiorFormacaoTitulacao->EditValue = HtmlEncode($this->MaiorFormacaoTitulacao->AdvancedSearch->SearchValue);

            // SubArea
            $this->SubArea->setupEditAttributes();
            $this->SubArea->EditCustomAttributes = "";
            if (!$this->SubArea->Raw) {
                $this->SubArea->AdvancedSearch->SearchValue = HtmlDecode($this->SubArea->AdvancedSearch->SearchValue);
            }
            $this->SubArea->EditValue = HtmlEncode($this->SubArea->AdvancedSearch->SearchValue);

            // InicioTitulacao
            $this->InicioTitulacao->setupEditAttributes();
            $this->InicioTitulacao->EditCustomAttributes = "";
            if (!$this->InicioTitulacao->Raw) {
                $this->InicioTitulacao->AdvancedSearch->SearchValue = HtmlDecode($this->InicioTitulacao->AdvancedSearch->SearchValue);
            }
            $this->InicioTitulacao->EditValue = HtmlEncode($this->InicioTitulacao->AdvancedSearch->SearchValue);

            // LocalMaiorFormacao
            $this->LocalMaiorFormacao->setupEditAttributes();
            $this->LocalMaiorFormacao->EditCustomAttributes = "";
            if (!$this->LocalMaiorFormacao->Raw) {
                $this->LocalMaiorFormacao->AdvancedSearch->SearchValue = HtmlDecode($this->LocalMaiorFormacao->AdvancedSearch->SearchValue);
            }
            $this->LocalMaiorFormacao->EditValue = HtmlEncode($this->LocalMaiorFormacao->AdvancedSearch->SearchValue);

            // FimTitulacao
            $this->FimTitulacao->setupEditAttributes();
            $this->FimTitulacao->EditCustomAttributes = "";
            if (!$this->FimTitulacao->Raw) {
                $this->FimTitulacao->AdvancedSearch->SearchValue = HtmlDecode($this->FimTitulacao->AdvancedSearch->SearchValue);
            }
            $this->FimTitulacao->EditValue = HtmlEncode($this->FimTitulacao->AdvancedSearch->SearchValue);

            // NomeDoCargoFuncao
            $this->NomeDoCargoFuncao->setupEditAttributes();
            $this->NomeDoCargoFuncao->EditCustomAttributes = "";
            if (!$this->NomeDoCargoFuncao->Raw) {
                $this->NomeDoCargoFuncao->AdvancedSearch->SearchValue = HtmlDecode($this->NomeDoCargoFuncao->AdvancedSearch->SearchValue);
            }
            $this->NomeDoCargoFuncao->EditValue = HtmlEncode($this->NomeDoCargoFuncao->AdvancedSearch->SearchValue);

            // PossuiLivreDocencia
            $this->PossuiLivreDocencia->setupEditAttributes();
            $this->PossuiLivreDocencia->EditCustomAttributes = "";
            if (!$this->PossuiLivreDocencia->Raw) {
                $this->PossuiLivreDocencia->AdvancedSearch->SearchValue = HtmlDecode($this->PossuiLivreDocencia->AdvancedSearch->SearchValue);
            }
            $this->PossuiLivreDocencia->EditValue = HtmlEncode($this->PossuiLivreDocencia->AdvancedSearch->SearchValue);

            // InicioAtuacao
            $this->InicioAtuacao->setupEditAttributes();
            $this->InicioAtuacao->EditCustomAttributes = "";
            if (!$this->InicioAtuacao->Raw) {
                $this->InicioAtuacao->AdvancedSearch->SearchValue = HtmlDecode($this->InicioAtuacao->AdvancedSearch->SearchValue);
            }
            $this->InicioAtuacao->EditValue = HtmlEncode($this->InicioAtuacao->AdvancedSearch->SearchValue);

            // LocalAtuacao
            $this->LocalAtuacao->setupEditAttributes();
            $this->LocalAtuacao->EditCustomAttributes = "";
            if (!$this->LocalAtuacao->Raw) {
                $this->LocalAtuacao->AdvancedSearch->SearchValue = HtmlDecode($this->LocalAtuacao->AdvancedSearch->SearchValue);
            }
            $this->LocalAtuacao->EditValue = HtmlEncode($this->LocalAtuacao->AdvancedSearch->SearchValue);

            // FimAtuacao
            $this->FimAtuacao->setupEditAttributes();
            $this->FimAtuacao->EditCustomAttributes = "";
            if (!$this->FimAtuacao->Raw) {
                $this->FimAtuacao->AdvancedSearch->SearchValue = HtmlDecode($this->FimAtuacao->AdvancedSearch->SearchValue);
            }
            $this->FimAtuacao->EditValue = HtmlEncode($this->FimAtuacao->AdvancedSearch->SearchValue);

            // HorasSemanais
            $this->HorasSemanais->setupEditAttributes();
            $this->HorasSemanais->EditCustomAttributes = "";
            if (!$this->HorasSemanais->Raw) {
                $this->HorasSemanais->AdvancedSearch->SearchValue = HtmlDecode($this->HorasSemanais->AdvancedSearch->SearchValue);
            }
            $this->HorasSemanais->EditValue = HtmlEncode($this->HorasSemanais->AdvancedSearch->SearchValue);

            // Identificação
            $this->Identificacao->setupEditAttributes();
            $this->Identificacao->EditCustomAttributes = "";
            $this->Identificacao->EditValue = HtmlEncode($this->Identificacao->AdvancedSearch->SearchValue);

            // NumVezesProfessorVisitante
            $this->NumVezesProfessorVisitante->setupEditAttributes();
            $this->NumVezesProfessorVisitante->EditCustomAttributes = "";
            if (!$this->NumVezesProfessorVisitante->Raw) {
                $this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue = HtmlDecode($this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue);
            }
            $this->NumVezesProfessorVisitante->EditValue = HtmlEncode($this->NumVezesProfessorVisitante->AdvancedSearch->SearchValue);

            // idLattes16
            $this->idLattes16->setupEditAttributes();
            $this->idLattes16->EditCustomAttributes = "";
            if (!$this->idLattes16->Raw) {
                $this->idLattes16->AdvancedSearch->SearchValue = HtmlDecode($this->idLattes16->AdvancedSearch->SearchValue);
            }
            $this->idLattes16->EditValue = HtmlEncode($this->idLattes16->AdvancedSearch->SearchValue);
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
        if (!CheckInteger($this->CriterioDeResolucaoDeNomes->AdvancedSearch->SearchValue)) {
            $this->CriterioDeResolucaoDeNomes->addErrorMessage($this->CriterioDeResolucaoDeNomes->getErrorMessage(false));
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
        $this->CriterioDeResolucaoDeNomes->AdvancedSearch->load();
        $this->NomeOriginal->AdvancedSearch->load();
        $this->LinkLattes->AdvancedSearch->load();
        $this->NomeLattes->AdvancedSearch->load();
        $this->CidadeNatal->AdvancedSearch->load();
        $this->DataAtualizacao->AdvancedSearch->load();
        $this->HoraAtualizacao->AdvancedSearch->load();
        $this->EstadoNatal->AdvancedSearch->load();
        $this->Nacionalidade->AdvancedSearch->load();
        $this->PaisNatal->AdvancedSearch->load();
        $this->EstadoEnderecoProfissional->AdvancedSearch->load();
        $this->PaisEnderecoProfissional->AdvancedSearch->load();
        $this->CEP->AdvancedSearch->load();
        $this->CidadeEnderecoProfissional->AdvancedSearch->load();
        $this->CodigoInstituicaoProfissional->AdvancedSearch->load();
        $this->CodigoDepartamento->AdvancedSearch->load();
        $this->NomeDaInstituicao->AdvancedSearch->load();
        $this->CodigoOrgao->AdvancedSearch->load();
        $this->NomeDepartamento->AdvancedSearch->load();
        $this->GrandeArea->AdvancedSearch->load();
        $this->NomeOrgao->AdvancedSearch->load();
        $this->Area->AdvancedSearch->load();
        $this->MaiorFormacaoTitulacao->AdvancedSearch->load();
        $this->SubArea->AdvancedSearch->load();
        $this->InicioTitulacao->AdvancedSearch->load();
        $this->LocalMaiorFormacao->AdvancedSearch->load();
        $this->FimTitulacao->AdvancedSearch->load();
        $this->NomeDoCargoFuncao->AdvancedSearch->load();
        $this->PossuiLivreDocencia->AdvancedSearch->load();
        $this->InicioAtuacao->AdvancedSearch->load();
        $this->LocalAtuacao->AdvancedSearch->load();
        $this->FimAtuacao->AdvancedSearch->load();
        $this->HorasSemanais->AdvancedSearch->load();
        $this->Identificacao->AdvancedSearch->load();
        $this->NumVezesProfessorVisitante->AdvancedSearch->load();
        $this->idLattes16->AdvancedSearch->load();
    }

    // Get export HTML tag
    protected function getExportTag($type, $custom = false)
    {
        global $Language;
        $pageUrl = $this->pageUrl(false);
        $exportUrl = GetUrl($pageUrl . "export=" . $type . ($custom ? "&amp;custom=1" : ""));
        if (SameText($type, "excel")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_pe_lattes_usplist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_pe_lattes_usplist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_pe_lattes_usplist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\">" . $Language->phrase("ExportToPdf") . "</a>";
            }
        } elseif (SameText($type, "html")) {
            return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-html\" title=\"" . HtmlEncode($Language->phrase("ExportToHtmlText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToHtmlText")) . "\">" . $Language->phrase("ExportToHtml") . "</a>";
        } elseif (SameText($type, "xml")) {
            return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-xml\" title=\"" . HtmlEncode($Language->phrase("ExportToXmlText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToXmlText")) . "\">" . $Language->phrase("ExportToXml") . "</a>";
        } elseif (SameText($type, "csv")) {
            return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-csv\" title=\"" . HtmlEncode($Language->phrase("ExportToCsvText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToCsvText")) . "\">" . $Language->phrase("ExportToCsv") . "</a>";
        } elseif (SameText($type, "email")) {
            $url = $custom ? ' data-url="' . $exportUrl . '"' : '';
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_pe_lattes_usplist" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
        } elseif (SameText($type, "print")) {
            return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-print\" title=\"" . HtmlEncode($Language->phrase("ExportToPrintText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPrintText")) . "\">" . $Language->phrase("PrinterFriendly") . "</a>";
        }
    }

    // Set up export options
    protected function setupExportOptions()
    {
        global $Language;

        // Printer friendly
        $item = &$this->ExportOptions->add("print");
        $item->Body = $this->getExportTag("print");
        $item->Visible = true;

        // Export to Excel
        $item = &$this->ExportOptions->add("excel");
        $item->Body = $this->getExportTag("excel");
        $item->Visible = true;

        // Export to Word
        $item = &$this->ExportOptions->add("word");
        $item->Body = $this->getExportTag("word");
        $item->Visible = false;

        // Export to HTML
        $item = &$this->ExportOptions->add("html");
        $item->Body = $this->getExportTag("html");
        $item->Visible = false;

        // Export to XML
        $item = &$this->ExportOptions->add("xml");
        $item->Body = $this->getExportTag("xml");
        $item->Visible = false;

        // Export to CSV
        $item = &$this->ExportOptions->add("csv");
        $item->Body = $this->getExportTag("csv");
        $item->Visible = false;

        // Export to PDF
        $item = &$this->ExportOptions->add("pdf");
        $item->Body = $this->getExportTag("pdf");
        $item->Visible = false;

        // Export to Email
        $item = &$this->ExportOptions->add("email");
        $item->Body = $this->getExportTag("email");
        $item->Visible = false;

        // Drop down button for export
        $this->ExportOptions->UseButtonGroup = true;
        $this->ExportOptions->UseDropDownButton = false;
        if ($this->ExportOptions->UseButtonGroup && IsMobile()) {
            $this->ExportOptions->UseDropDownButton = true;
        }
        $this->ExportOptions->DropDownButtonPhrase = $Language->phrase("ButtonExport");

        // Add group option item
        $item = &$this->ExportOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;
    }

    // Set up search options
    protected function setupSearchOptions()
    {
        global $Language, $Security;
        $pageUrl = $this->pageUrl(false);
        $this->SearchOptions = new ListOptions(["TagClassName" => "ew-search-option"]);

        // Search button
        $item = &$this->SearchOptions->add("searchtoggle");
        $searchToggleClass = ($this->SearchWhere != "") ? " active" : " active";
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fp_pe_lattes_uspsrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
        $item->Visible = true;

        // Show all button
        $item = &$this->SearchOptions->add("showall");
        $item->Body = "<a class=\"btn btn-default ew-show-all\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" href=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        $item->Visible = ($this->SearchWhere != $this->DefaultSearchWhere && $this->SearchWhere != "0=101");

        // Button group for search
        $this->SearchOptions->UseDropDownButton = false;
        $this->SearchOptions->UseButtonGroup = true;
        $this->SearchOptions->DropDownButtonPhrase = $Language->phrase("ButtonSearch");

        // Add group option item
        $item = &$this->SearchOptions->addGroupOption();
        $item->Body = "";
        $item->Visible = false;

        // Hide search options
        if ($this->isExport() || $this->CurrentAction) {
            $this->SearchOptions->hideAllOptions();
        }
        if (!$Security->canSearch()) {
            $this->SearchOptions->hideAllOptions();
            $this->FilterOptions->hideAllOptions();
        }
    }

    // Check if any search fields
    public function hasSearchFields()
    {
        return true;
    }

    // Render search options
    protected function renderSearchOptions()
    {
        if (!$this->hasSearchFields() && $this->SearchOptions["searchtoggle"]) {
            $this->SearchOptions["searchtoggle"]->Visible = false;
        }
    }

    /**
    * Export data in HTML/CSV/Word/Excel/XML/Email/PDF format
    *
    * @param bool $return Return the data rather than output it
    * @return mixed
    */
    public function exportData($return = false)
    {
        global $Language;
        $utf8 = SameText(Config("PROJECT_CHARSET"), "utf-8");

        // Load recordset
        $this->TotalRecords = $this->listRecordCount();
        $this->StartRecord = 1;

        // Export all
        if ($this->ExportAll) {
            if (Config("EXPORT_ALL_TIME_LIMIT") >= 0) {
                @set_time_limit(Config("EXPORT_ALL_TIME_LIMIT"));
            }
            $this->DisplayRecords = $this->TotalRecords;
            $this->StopRecord = $this->TotalRecords;
        } else { // Export one page only
            $this->setupStartRecord(); // Set up start record position
            // Set the last record to display
            if ($this->DisplayRecords <= 0) {
                $this->StopRecord = $this->TotalRecords;
            } else {
                $this->StopRecord = $this->StartRecord + $this->DisplayRecords - 1;
            }
        }
        $rs = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords <= 0 ? $this->TotalRecords : $this->DisplayRecords);
        $this->ExportDoc = GetExportDocument($this, "h");
        $doc = &$this->ExportDoc;
        if (!$doc) {
            $this->setFailureMessage($Language->phrase("ExportClassNotFound")); // Export class not found
        }
        if (!$rs || !$doc) {
            RemoveHeader("Content-Type"); // Remove header
            RemoveHeader("Content-Disposition");
            $this->showMessage();
            return;
        }
        $this->StartRecord = 1;
        $this->StopRecord = $this->DisplayRecords <= 0 ? $this->TotalRecords : $this->DisplayRecords;

        // Call Page Exporting server event
        $this->ExportDoc->ExportCustom = !$this->pageExporting();
        $header = $this->PageHeader;
        $this->pageDataRendering($header);
        $doc->Text .= $header;
        $this->exportDocument($doc, $rs, $this->StartRecord, $this->StopRecord, "");
        $footer = $this->PageFooter;
        $this->pageDataRendered($footer);
        $doc->Text .= $footer;

        // Close recordset
        $rs->close();

        // Call Page Exported server event
        $this->pageExported();

        // Export header and footer
        $doc->exportHeaderAndFooter();

        // Clean output buffer (without destroying output buffer)
        $buffer = ob_get_contents(); // Save the output buffer
        if (!Config("DEBUG") && $buffer) {
            ob_clean();
        }

        // Write debug message if enabled
        if (Config("DEBUG") && !$this->isExport("pdf")) {
            echo GetDebugMessage();
        }

        // Output data
        if ($this->isExport("email")) {
            // Export-to-email disabled
        } else {
            $doc->export();
            if ($return) {
                RemoveHeader("Content-Type"); // Remove header
                RemoveHeader("Content-Disposition");
                $content = ob_get_contents();
                if ($content) {
                    ob_clean();
                }
                if ($buffer) {
                    echo $buffer; // Resume the output buffer
                }
                return $content;
            }
        }
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $url = preg_replace('/\?cmd=reset(all){0,1}$/i', '', $url); // Remove cmd=reset / cmd=resetall
        $Breadcrumb->add("list", $this->TableVar, $url, "", $this->TableVar, true);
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

    // Set up starting record parameters
    public function setupStartRecord()
    {
        if ($this->DisplayRecords == 0) {
            return;
        }
        if ($this->isPageRequest()) { // Validate request
            $startRec = Get(Config("TABLE_START_REC"));
            $pageNo = Get(Config("TABLE_PAGE_NO"));
            if ($pageNo !== null) { // Check for "pageno" parameter first
                $pageNo = ParseInteger($pageNo);
                if (is_numeric($pageNo)) {
                    $this->StartRecord = ($pageNo - 1) * $this->DisplayRecords + 1;
                    if ($this->StartRecord <= 0) {
                        $this->StartRecord = 1;
                    } elseif ($this->StartRecord >= (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1) {
                        $this->StartRecord = (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1;
                    }
                    $this->setStartRecordNumber($this->StartRecord);
                }
            } elseif ($startRec !== null && is_numeric($startRec)) { // Check for "start" parameter
                $this->StartRecord = $startRec;
                $this->setStartRecordNumber($this->StartRecord);
            }
        }
        $this->StartRecord = $this->getStartRecordNumber();

        // Check if correct start record counter
        if (!is_numeric($this->StartRecord) || $this->StartRecord == "") { // Avoid invalid start record counter
            $this->StartRecord = 1; // Reset start record counter
            $this->setStartRecordNumber($this->StartRecord);
        } elseif ($this->StartRecord > $this->TotalRecords) { // Avoid starting record > total records
            $this->StartRecord = (int)(($this->TotalRecords - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1; // Point to last page first record
            $this->setStartRecordNumber($this->StartRecord);
        } elseif (($this->StartRecord - 1) % $this->DisplayRecords != 0) {
            $this->StartRecord = (int)(($this->StartRecord - 1) / $this->DisplayRecords) * $this->DisplayRecords + 1; // Point to page boundary
            $this->setStartRecordNumber($this->StartRecord);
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
          $this->FilterOptions->HideAllOptions();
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

    // ListOptions Load event
    public function listOptionsLoad()
    {
        // Example:
        //$opt = &$this->ListOptions->Add("new");
        //$opt->Header = "xxx";
        //$opt->OnLeft = true; // Link on left
        //$opt->MoveTo(0); // Move to first column
    }

    // ListOptions Rendering event
    public function listOptionsRendering()
    {
        //Container("DetailTableGrid")->DetailAdd = (...condition...); // Set to true or false conditionally
        //Container("DetailTableGrid")->DetailEdit = (...condition...); // Set to true or false conditionally
        //Container("DetailTableGrid")->DetailView = (...condition...); // Set to true or false conditionally
    }

    // ListOptions Rendered event
    public function listOptionsRendered()
    {
        // Example:
        //$this->ListOptions["new"]->Body = "xxx";
    }

    // Row Custom Action event
    public function rowCustomAction($action, $row)
    {
        // Return false to abort
        return true;
    }

    // Page Exporting event
    // $this->ExportDoc = export document object
    public function pageExporting()
    {
        //$this->ExportDoc->Text = "my header"; // Export header
        //return false; // Return false to skip default export and use Row_Export event
        return true; // Return true to use default export and skip Row_Export event
    }

    // Row Export event
    // $this->ExportDoc = export document object
    public function rowExport($rs)
    {
        //$this->ExportDoc->Text .= "my content"; // Build HTML with field value: $rs["MyField"] or $this->MyField->ViewValue
    }

    // Page Exported event
    // $this->ExportDoc = export document object
    public function pageExported()
    {
        //$this->ExportDoc->Text .= "my footer"; // Export footer
        //Log($this->ExportDoc->Text);
    }

    // Page Importing event
    public function pageImporting($reader, &$options)
    {
        //var_dump($reader); // Import data reader
        //var_dump($options); // Show all options for importing
        //return false; // Return false to skip import
        return true;
    }

    // Row Import event
    public function rowImport(&$row, $cnt)
    {
        //Log($cnt); // Import record count
        //var_dump($row); // Import row
        //return false; // Return false to skip import
        return true;
    }

    // Page Imported event
    public function pageImported($reader, $results)
    {
        //var_dump($reader); // Import data reader
        //var_dump($results); // Import results
    }
}
