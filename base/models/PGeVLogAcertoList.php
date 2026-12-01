<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PGeVLogAcertoList extends PGeVLogAcerto
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_ge_v_log_acerto';

    // Page object name
    public $PageObjName = "PGeVLogAcertoList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_ge_v_log_acertolist";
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

        // Table object (p_ge_v_log_acerto)
        if (!isset($GLOBALS["p_ge_v_log_acerto"]) || get_class($GLOBALS["p_ge_v_log_acerto"]) == PROJECT_NAMESPACE . "p_ge_v_log_acerto") {
            $GLOBALS["p_ge_v_log_acerto"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "pgevlogacertoadd";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiDeleteUrl = "pgevlogacertodelete";
        $this->MultiUpdateUrl = "pgevlogacertoupdate";

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_ge_v_log_acerto');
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
                $tbl = Container("p_ge_v_log_acerto");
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
            $key .= @$ar['idSuperado'] . Config("COMPOSITE_KEY_SEPARATOR");
            $key .= @$ar['idLog'];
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
            $this->idSuperado->Visible = false;
        }
        if ($this->isAdd() || $this->isCopy() || $this->isGridAdd()) {
            $this->idLog->Visible = false;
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
        $this->idSuperado->setVisibility();
        $this->nmPessoaOri->setVisibility();
        $this->por->setVisibility();
        $this->idLog->setVisibility();
        $this->nmTabela->setVisibility();
        $this->idChave->setVisibility();
        $this->nmCampo->setVisibility();
        $this->intOld->setVisibility();
        $this->intNew->setVisibility();
        $this->strOld->setVisibility();
        $this->strNew->setVisibility();
        $this->dtUpdate->setVisibility();
        $this->nmChave->setVisibility();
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
        $filterList = Concat($filterList, $this->idSuperado->AdvancedSearch->toJson(), ","); // Field idSuperado
        $filterList = Concat($filterList, $this->nmPessoaOri->AdvancedSearch->toJson(), ","); // Field nmPessoaOri
        $filterList = Concat($filterList, $this->por->AdvancedSearch->toJson(), ","); // Field por
        $filterList = Concat($filterList, $this->idLog->AdvancedSearch->toJson(), ","); // Field idLog
        $filterList = Concat($filterList, $this->nmTabela->AdvancedSearch->toJson(), ","); // Field nmTabela
        $filterList = Concat($filterList, $this->idChave->AdvancedSearch->toJson(), ","); // Field idChave
        $filterList = Concat($filterList, $this->nmCampo->AdvancedSearch->toJson(), ","); // Field nmCampo
        $filterList = Concat($filterList, $this->intOld->AdvancedSearch->toJson(), ","); // Field intOld
        $filterList = Concat($filterList, $this->intNew->AdvancedSearch->toJson(), ","); // Field intNew
        $filterList = Concat($filterList, $this->strOld->AdvancedSearch->toJson(), ","); // Field strOld
        $filterList = Concat($filterList, $this->strNew->AdvancedSearch->toJson(), ","); // Field strNew
        $filterList = Concat($filterList, $this->dtUpdate->AdvancedSearch->toJson(), ","); // Field dtUpdate
        $filterList = Concat($filterList, $this->nmChave->AdvancedSearch->toJson(), ","); // Field nmChave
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
            $UserProfile->setSearchFilters(CurrentUserName(), "fp_ge_v_log_acertosrch", $filters);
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

        // Field idSuperado
        $this->idSuperado->AdvancedSearch->SearchValue = @$filter["x_idSuperado"];
        $this->idSuperado->AdvancedSearch->SearchOperator = @$filter["z_idSuperado"];
        $this->idSuperado->AdvancedSearch->SearchCondition = @$filter["v_idSuperado"];
        $this->idSuperado->AdvancedSearch->SearchValue2 = @$filter["y_idSuperado"];
        $this->idSuperado->AdvancedSearch->SearchOperator2 = @$filter["w_idSuperado"];
        $this->idSuperado->AdvancedSearch->save();

        // Field nmPessoaOri
        $this->nmPessoaOri->AdvancedSearch->SearchValue = @$filter["x_nmPessoaOri"];
        $this->nmPessoaOri->AdvancedSearch->SearchOperator = @$filter["z_nmPessoaOri"];
        $this->nmPessoaOri->AdvancedSearch->SearchCondition = @$filter["v_nmPessoaOri"];
        $this->nmPessoaOri->AdvancedSearch->SearchValue2 = @$filter["y_nmPessoaOri"];
        $this->nmPessoaOri->AdvancedSearch->SearchOperator2 = @$filter["w_nmPessoaOri"];
        $this->nmPessoaOri->AdvancedSearch->save();

        // Field por
        $this->por->AdvancedSearch->SearchValue = @$filter["x_por"];
        $this->por->AdvancedSearch->SearchOperator = @$filter["z_por"];
        $this->por->AdvancedSearch->SearchCondition = @$filter["v_por"];
        $this->por->AdvancedSearch->SearchValue2 = @$filter["y_por"];
        $this->por->AdvancedSearch->SearchOperator2 = @$filter["w_por"];
        $this->por->AdvancedSearch->save();

        // Field idLog
        $this->idLog->AdvancedSearch->SearchValue = @$filter["x_idLog"];
        $this->idLog->AdvancedSearch->SearchOperator = @$filter["z_idLog"];
        $this->idLog->AdvancedSearch->SearchCondition = @$filter["v_idLog"];
        $this->idLog->AdvancedSearch->SearchValue2 = @$filter["y_idLog"];
        $this->idLog->AdvancedSearch->SearchOperator2 = @$filter["w_idLog"];
        $this->idLog->AdvancedSearch->save();

        // Field nmTabela
        $this->nmTabela->AdvancedSearch->SearchValue = @$filter["x_nmTabela"];
        $this->nmTabela->AdvancedSearch->SearchOperator = @$filter["z_nmTabela"];
        $this->nmTabela->AdvancedSearch->SearchCondition = @$filter["v_nmTabela"];
        $this->nmTabela->AdvancedSearch->SearchValue2 = @$filter["y_nmTabela"];
        $this->nmTabela->AdvancedSearch->SearchOperator2 = @$filter["w_nmTabela"];
        $this->nmTabela->AdvancedSearch->save();

        // Field idChave
        $this->idChave->AdvancedSearch->SearchValue = @$filter["x_idChave"];
        $this->idChave->AdvancedSearch->SearchOperator = @$filter["z_idChave"];
        $this->idChave->AdvancedSearch->SearchCondition = @$filter["v_idChave"];
        $this->idChave->AdvancedSearch->SearchValue2 = @$filter["y_idChave"];
        $this->idChave->AdvancedSearch->SearchOperator2 = @$filter["w_idChave"];
        $this->idChave->AdvancedSearch->save();

        // Field nmCampo
        $this->nmCampo->AdvancedSearch->SearchValue = @$filter["x_nmCampo"];
        $this->nmCampo->AdvancedSearch->SearchOperator = @$filter["z_nmCampo"];
        $this->nmCampo->AdvancedSearch->SearchCondition = @$filter["v_nmCampo"];
        $this->nmCampo->AdvancedSearch->SearchValue2 = @$filter["y_nmCampo"];
        $this->nmCampo->AdvancedSearch->SearchOperator2 = @$filter["w_nmCampo"];
        $this->nmCampo->AdvancedSearch->save();

        // Field intOld
        $this->intOld->AdvancedSearch->SearchValue = @$filter["x_intOld"];
        $this->intOld->AdvancedSearch->SearchOperator = @$filter["z_intOld"];
        $this->intOld->AdvancedSearch->SearchCondition = @$filter["v_intOld"];
        $this->intOld->AdvancedSearch->SearchValue2 = @$filter["y_intOld"];
        $this->intOld->AdvancedSearch->SearchOperator2 = @$filter["w_intOld"];
        $this->intOld->AdvancedSearch->save();

        // Field intNew
        $this->intNew->AdvancedSearch->SearchValue = @$filter["x_intNew"];
        $this->intNew->AdvancedSearch->SearchOperator = @$filter["z_intNew"];
        $this->intNew->AdvancedSearch->SearchCondition = @$filter["v_intNew"];
        $this->intNew->AdvancedSearch->SearchValue2 = @$filter["y_intNew"];
        $this->intNew->AdvancedSearch->SearchOperator2 = @$filter["w_intNew"];
        $this->intNew->AdvancedSearch->save();

        // Field strOld
        $this->strOld->AdvancedSearch->SearchValue = @$filter["x_strOld"];
        $this->strOld->AdvancedSearch->SearchOperator = @$filter["z_strOld"];
        $this->strOld->AdvancedSearch->SearchCondition = @$filter["v_strOld"];
        $this->strOld->AdvancedSearch->SearchValue2 = @$filter["y_strOld"];
        $this->strOld->AdvancedSearch->SearchOperator2 = @$filter["w_strOld"];
        $this->strOld->AdvancedSearch->save();

        // Field strNew
        $this->strNew->AdvancedSearch->SearchValue = @$filter["x_strNew"];
        $this->strNew->AdvancedSearch->SearchOperator = @$filter["z_strNew"];
        $this->strNew->AdvancedSearch->SearchCondition = @$filter["v_strNew"];
        $this->strNew->AdvancedSearch->SearchValue2 = @$filter["y_strNew"];
        $this->strNew->AdvancedSearch->SearchOperator2 = @$filter["w_strNew"];
        $this->strNew->AdvancedSearch->save();

        // Field dtUpdate
        $this->dtUpdate->AdvancedSearch->SearchValue = @$filter["x_dtUpdate"];
        $this->dtUpdate->AdvancedSearch->SearchOperator = @$filter["z_dtUpdate"];
        $this->dtUpdate->AdvancedSearch->SearchCondition = @$filter["v_dtUpdate"];
        $this->dtUpdate->AdvancedSearch->SearchValue2 = @$filter["y_dtUpdate"];
        $this->dtUpdate->AdvancedSearch->SearchOperator2 = @$filter["w_dtUpdate"];
        $this->dtUpdate->AdvancedSearch->save();

        // Field nmChave
        $this->nmChave->AdvancedSearch->SearchValue = @$filter["x_nmChave"];
        $this->nmChave->AdvancedSearch->SearchOperator = @$filter["z_nmChave"];
        $this->nmChave->AdvancedSearch->SearchCondition = @$filter["v_nmChave"];
        $this->nmChave->AdvancedSearch->SearchValue2 = @$filter["y_nmChave"];
        $this->nmChave->AdvancedSearch->SearchOperator2 = @$filter["w_nmChave"];
        $this->nmChave->AdvancedSearch->save();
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
        $this->buildSearchSql($where, $this->idSuperado, $default, false); // idSuperado
        $this->buildSearchSql($where, $this->nmPessoaOri, $default, false); // nmPessoaOri
        $this->buildSearchSql($where, $this->por, $default, false); // por
        $this->buildSearchSql($where, $this->idLog, $default, false); // idLog
        $this->buildSearchSql($where, $this->nmTabela, $default, false); // nmTabela
        $this->buildSearchSql($where, $this->idChave, $default, false); // idChave
        $this->buildSearchSql($where, $this->nmCampo, $default, false); // nmCampo
        $this->buildSearchSql($where, $this->intOld, $default, false); // intOld
        $this->buildSearchSql($where, $this->intNew, $default, false); // intNew
        $this->buildSearchSql($where, $this->strOld, $default, false); // strOld
        $this->buildSearchSql($where, $this->strNew, $default, false); // strNew
        $this->buildSearchSql($where, $this->dtUpdate, $default, false); // dtUpdate
        $this->buildSearchSql($where, $this->nmChave, $default, false); // nmChave

        // Set up search parm
        if (!$default && $where != "" && in_array($this->Command, ["", "reset", "resetall"])) {
            $this->Command = "search";
        }
        if (!$default && $this->Command == "search") {
            $this->idSuperado->AdvancedSearch->save(); // idSuperado
            $this->nmPessoaOri->AdvancedSearch->save(); // nmPessoaOri
            $this->por->AdvancedSearch->save(); // por
            $this->idLog->AdvancedSearch->save(); // idLog
            $this->nmTabela->AdvancedSearch->save(); // nmTabela
            $this->idChave->AdvancedSearch->save(); // idChave
            $this->nmCampo->AdvancedSearch->save(); // nmCampo
            $this->intOld->AdvancedSearch->save(); // intOld
            $this->intNew->AdvancedSearch->save(); // intNew
            $this->strOld->AdvancedSearch->save(); // strOld
            $this->strNew->AdvancedSearch->save(); // strNew
            $this->dtUpdate->AdvancedSearch->save(); // dtUpdate
            $this->nmChave->AdvancedSearch->save(); // nmChave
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
        $searchFlds[] = &$this->nmPessoaOri;
        $searchFlds[] = &$this->por;
        $searchFlds[] = &$this->nmTabela;
        $searchFlds[] = &$this->nmCampo;
        $searchFlds[] = &$this->strOld;
        $searchFlds[] = &$this->strNew;
        $searchFlds[] = &$this->nmChave;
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
        if ($this->idSuperado->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmPessoaOri->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->por->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->idLog->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmTabela->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->idChave->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmCampo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->intOld->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->intNew->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->strOld->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->strNew->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->dtUpdate->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmChave->AdvancedSearch->issetSession()) {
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
        $this->idSuperado->AdvancedSearch->unsetSession();
        $this->nmPessoaOri->AdvancedSearch->unsetSession();
        $this->por->AdvancedSearch->unsetSession();
        $this->idLog->AdvancedSearch->unsetSession();
        $this->nmTabela->AdvancedSearch->unsetSession();
        $this->idChave->AdvancedSearch->unsetSession();
        $this->nmCampo->AdvancedSearch->unsetSession();
        $this->intOld->AdvancedSearch->unsetSession();
        $this->intNew->AdvancedSearch->unsetSession();
        $this->strOld->AdvancedSearch->unsetSession();
        $this->strNew->AdvancedSearch->unsetSession();
        $this->dtUpdate->AdvancedSearch->unsetSession();
        $this->nmChave->AdvancedSearch->unsetSession();
    }

    // Restore all search parameters
    protected function restoreSearchParms()
    {
        $this->RestoreSearch = true;

        // Restore basic search values
        $this->BasicSearch->load();

        // Restore advanced search values
        $this->idSuperado->AdvancedSearch->load();
        $this->nmPessoaOri->AdvancedSearch->load();
        $this->por->AdvancedSearch->load();
        $this->idLog->AdvancedSearch->load();
        $this->nmTabela->AdvancedSearch->load();
        $this->idChave->AdvancedSearch->load();
        $this->nmCampo->AdvancedSearch->load();
        $this->intOld->AdvancedSearch->load();
        $this->intNew->AdvancedSearch->load();
        $this->strOld->AdvancedSearch->load();
        $this->strNew->AdvancedSearch->load();
        $this->dtUpdate->AdvancedSearch->load();
        $this->nmChave->AdvancedSearch->load();
    }

    // Set up sort parameters
    protected function setupSortOrder()
    {
        // Load default Sorting Order
        if ($this->Command != "json") {
            $defaultSort = ""; // Set up default sort
            if ($this->getSessionOrderBy() == "" && $defaultSort != "") {
                $this->setSessionOrderBy($defaultSort);
            }
        }

        // Check for "order" parameter
        if (Get("order") !== null) {
            $this->CurrentOrder = Get("order");
            $this->CurrentOrderType = Get("ordertype", "");
            $this->updateSort($this->idSuperado); // idSuperado
            $this->updateSort($this->nmPessoaOri); // nmPessoaOri
            $this->updateSort($this->por); // por
            $this->updateSort($this->idLog); // idLog
            $this->updateSort($this->nmTabela); // nmTabela
            $this->updateSort($this->idChave); // idChave
            $this->updateSort($this->nmCampo); // nmCampo
            $this->updateSort($this->intOld); // intOld
            $this->updateSort($this->intNew); // intNew
            $this->updateSort($this->strOld); // strOld
            $this->updateSort($this->strNew); // strNew
            $this->updateSort($this->dtUpdate); // dtUpdate
            $this->updateSort($this->nmChave); // nmChave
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
                $this->idSuperado->setSort("");
                $this->nmPessoaOri->setSort("");
                $this->por->setSort("");
                $this->idLog->setSort("");
                $this->nmTabela->setSort("");
                $this->idChave->setSort("");
                $this->nmCampo->setSort("");
                $this->intOld->setSort("");
                $this->intNew->setSort("");
                $this->strOld->setSort("");
                $this->strNew->setSort("");
                $this->dtUpdate->setSort("");
                $this->nmChave->setSort("");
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
        if ($this->CurrentMode == "view") { // Check view mode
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
                    $link = "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_ge_v_log_acertolist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button></li>";
                    if ($link != "") {
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_ge_v_log_acertolist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button>";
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
        $opt->Body = "<div class=\"form-check\"><input type=\"checkbox\" id=\"key_m_" . $this->RowCount . "\" name=\"key_m[]\" class=\"form-check-input ew-multi-select\" value=\"" . HtmlEncode($this->idSuperado->CurrentValue . Config("COMPOSITE_KEY_SEPARATOR") . $this->idLog->CurrentValue) . "\" data-ew-action=\"select-key\"></div>";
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
            $option->add("idSuperado", $this->createColumnOption("idSuperado"));
            $option->add("nmPessoaOri", $this->createColumnOption("nmPessoaOri"));
            $option->add("por", $this->createColumnOption("por"));
            $option->add("idLog", $this->createColumnOption("idLog"));
            $option->add("nmTabela", $this->createColumnOption("nmTabela"));
            $option->add("idChave", $this->createColumnOption("idChave"));
            $option->add("nmCampo", $this->createColumnOption("nmCampo"));
            $option->add("intOld", $this->createColumnOption("intOld"));
            $option->add("intNew", $this->createColumnOption("intNew"));
            $option->add("strOld", $this->createColumnOption("strOld"));
            $option->add("strNew", $this->createColumnOption("strNew"));
            $option->add("dtUpdate", $this->createColumnOption("dtUpdate"));
            $option->add("nmChave", $this->createColumnOption("nmChave"));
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
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fp_ge_v_log_acertosrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fp_ge_v_log_acertosrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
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
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fp_ge_v_log_acertolist"' . $listaction->toDataAttrs() . '>' . $icon . '</button>';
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

        // idSuperado
        if ($this->idSuperado->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->idSuperado->AdvancedSearch->SearchValue != "" || $this->idSuperado->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmPessoaOri
        if ($this->nmPessoaOri->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmPessoaOri->AdvancedSearch->SearchValue != "" || $this->nmPessoaOri->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // por
        if ($this->por->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->por->AdvancedSearch->SearchValue != "" || $this->por->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // idLog
        if ($this->idLog->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->idLog->AdvancedSearch->SearchValue != "" || $this->idLog->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmTabela
        if ($this->nmTabela->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmTabela->AdvancedSearch->SearchValue != "" || $this->nmTabela->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // idChave
        if ($this->idChave->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->idChave->AdvancedSearch->SearchValue != "" || $this->idChave->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmCampo
        if ($this->nmCampo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmCampo->AdvancedSearch->SearchValue != "" || $this->nmCampo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // intOld
        if ($this->intOld->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->intOld->AdvancedSearch->SearchValue != "" || $this->intOld->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // intNew
        if ($this->intNew->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->intNew->AdvancedSearch->SearchValue != "" || $this->intNew->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // strOld
        if ($this->strOld->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->strOld->AdvancedSearch->SearchValue != "" || $this->strOld->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // strNew
        if ($this->strNew->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->strNew->AdvancedSearch->SearchValue != "" || $this->strNew->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // dtUpdate
        if ($this->dtUpdate->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->dtUpdate->AdvancedSearch->SearchValue != "" || $this->dtUpdate->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmChave
        if ($this->nmChave->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmChave->AdvancedSearch->SearchValue != "" || $this->nmChave->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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
        $this->idSuperado->setDbValue($row['idSuperado']);
        $this->nmPessoaOri->setDbValue($row['nmPessoaOri']);
        $this->por->setDbValue($row['por']);
        $this->idLog->setDbValue($row['idLog']);
        $this->nmTabela->setDbValue($row['nmTabela']);
        $this->idChave->setDbValue($row['idChave']);
        $this->nmCampo->setDbValue($row['nmCampo']);
        $this->intOld->setDbValue($row['intOld']);
        $this->intNew->setDbValue($row['intNew']);
        $this->strOld->setDbValue($row['strOld']);
        $this->strNew->setDbValue($row['strNew']);
        $this->dtUpdate->setDbValue($row['dtUpdate']);
        $this->nmChave->setDbValue($row['nmChave']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idSuperado'] = $this->idSuperado->DefaultValue;
        $row['nmPessoaOri'] = $this->nmPessoaOri->DefaultValue;
        $row['por'] = $this->por->DefaultValue;
        $row['idLog'] = $this->idLog->DefaultValue;
        $row['nmTabela'] = $this->nmTabela->DefaultValue;
        $row['idChave'] = $this->idChave->DefaultValue;
        $row['nmCampo'] = $this->nmCampo->DefaultValue;
        $row['intOld'] = $this->intOld->DefaultValue;
        $row['intNew'] = $this->intNew->DefaultValue;
        $row['strOld'] = $this->strOld->DefaultValue;
        $row['strNew'] = $this->strNew->DefaultValue;
        $row['dtUpdate'] = $this->dtUpdate->DefaultValue;
        $row['nmChave'] = $this->nmChave->DefaultValue;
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

        // idSuperado

        // nmPessoaOri

        // por

        // idLog

        // nmTabela

        // idChave

        // nmCampo

        // intOld

        // intNew

        // strOld

        // strNew

        // dtUpdate

        // nmChave

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idSuperado
            $this->idSuperado->ViewValue = $this->idSuperado->CurrentValue;
            $this->idSuperado->ViewCustomAttributes = "";

            // nmPessoaOri
            $this->nmPessoaOri->ViewValue = $this->nmPessoaOri->CurrentValue;
            $this->nmPessoaOri->ViewCustomAttributes = "";

            // por
            $this->por->ViewValue = $this->por->CurrentValue;
            $this->por->ViewCustomAttributes = "";

            // idLog
            $this->idLog->ViewValue = $this->idLog->CurrentValue;
            $this->idLog->ViewCustomAttributes = "";

            // nmTabela
            $this->nmTabela->ViewValue = $this->nmTabela->CurrentValue;
            $this->nmTabela->ViewCustomAttributes = "";

            // idChave
            $this->idChave->ViewValue = $this->idChave->CurrentValue;
            $this->idChave->ViewValue = FormatNumber($this->idChave->ViewValue, $this->idChave->formatPattern());
            $this->idChave->ViewCustomAttributes = "";

            // nmCampo
            $this->nmCampo->ViewValue = $this->nmCampo->CurrentValue;
            $this->nmCampo->ViewCustomAttributes = "";

            // intOld
            $this->intOld->ViewValue = $this->intOld->CurrentValue;
            $this->intOld->ViewValue = FormatNumber($this->intOld->ViewValue, $this->intOld->formatPattern());
            $this->intOld->ViewCustomAttributes = "";

            // intNew
            $this->intNew->ViewValue = $this->intNew->CurrentValue;
            $this->intNew->ViewValue = FormatNumber($this->intNew->ViewValue, $this->intNew->formatPattern());
            $this->intNew->ViewCustomAttributes = "";

            // strOld
            $this->strOld->ViewValue = $this->strOld->CurrentValue;
            $this->strOld->ViewCustomAttributes = "";

            // strNew
            $this->strNew->ViewValue = $this->strNew->CurrentValue;
            $this->strNew->ViewCustomAttributes = "";

            // dtUpdate
            $this->dtUpdate->ViewValue = $this->dtUpdate->CurrentValue;
            $this->dtUpdate->ViewValue = FormatDateTime($this->dtUpdate->ViewValue, $this->dtUpdate->formatPattern());
            $this->dtUpdate->ViewCustomAttributes = "";

            // nmChave
            $this->nmChave->ViewValue = $this->nmChave->CurrentValue;
            $this->nmChave->ViewCustomAttributes = "";

            // idSuperado
            $this->idSuperado->LinkCustomAttributes = "";
            $this->idSuperado->HrefValue = "";
            $this->idSuperado->TooltipValue = "";

            // nmPessoaOri
            $this->nmPessoaOri->LinkCustomAttributes = "";
            $this->nmPessoaOri->HrefValue = "";
            $this->nmPessoaOri->TooltipValue = "";

            // por
            $this->por->LinkCustomAttributes = "";
            $this->por->HrefValue = "";
            $this->por->TooltipValue = "";

            // idLog
            $this->idLog->LinkCustomAttributes = "";
            $this->idLog->HrefValue = "";
            $this->idLog->TooltipValue = "";

            // nmTabela
            $this->nmTabela->LinkCustomAttributes = "";
            $this->nmTabela->HrefValue = "";
            $this->nmTabela->TooltipValue = "";

            // idChave
            $this->idChave->LinkCustomAttributes = "";
            $this->idChave->HrefValue = "";
            $this->idChave->TooltipValue = "";

            // nmCampo
            $this->nmCampo->LinkCustomAttributes = "";
            $this->nmCampo->HrefValue = "";
            $this->nmCampo->TooltipValue = "";

            // intOld
            $this->intOld->LinkCustomAttributes = "";
            $this->intOld->HrefValue = "";
            $this->intOld->TooltipValue = "";

            // intNew
            $this->intNew->LinkCustomAttributes = "";
            $this->intNew->HrefValue = "";
            $this->intNew->TooltipValue = "";

            // strOld
            $this->strOld->LinkCustomAttributes = "";
            $this->strOld->HrefValue = "";
            $this->strOld->TooltipValue = "";

            // strNew
            $this->strNew->LinkCustomAttributes = "";
            $this->strNew->HrefValue = "";
            $this->strNew->TooltipValue = "";

            // dtUpdate
            $this->dtUpdate->LinkCustomAttributes = "";
            $this->dtUpdate->HrefValue = "";
            $this->dtUpdate->TooltipValue = "";

            // nmChave
            $this->nmChave->LinkCustomAttributes = "";
            $this->nmChave->HrefValue = "";
            $this->nmChave->TooltipValue = "";
        } elseif ($this->RowType == ROWTYPE_SEARCH) {
            // idSuperado
            $this->idSuperado->setupEditAttributes();
            $this->idSuperado->EditCustomAttributes = "";
            $this->idSuperado->EditValue = HtmlEncode($this->idSuperado->AdvancedSearch->SearchValue);

            // nmPessoaOri
            $this->nmPessoaOri->setupEditAttributes();
            $this->nmPessoaOri->EditCustomAttributes = "";
            if (!$this->nmPessoaOri->Raw) {
                $this->nmPessoaOri->AdvancedSearch->SearchValue = HtmlDecode($this->nmPessoaOri->AdvancedSearch->SearchValue);
            }
            $this->nmPessoaOri->EditValue = HtmlEncode($this->nmPessoaOri->AdvancedSearch->SearchValue);

            // por
            $this->por->setupEditAttributes();
            $this->por->EditCustomAttributes = "";
            if (!$this->por->Raw) {
                $this->por->AdvancedSearch->SearchValue = HtmlDecode($this->por->AdvancedSearch->SearchValue);
            }
            $this->por->EditValue = HtmlEncode($this->por->AdvancedSearch->SearchValue);

            // idLog
            $this->idLog->setupEditAttributes();
            $this->idLog->EditCustomAttributes = "";
            $this->idLog->EditValue = HtmlEncode($this->idLog->AdvancedSearch->SearchValue);

            // nmTabela
            $this->nmTabela->setupEditAttributes();
            $this->nmTabela->EditCustomAttributes = "";
            if (!$this->nmTabela->Raw) {
                $this->nmTabela->AdvancedSearch->SearchValue = HtmlDecode($this->nmTabela->AdvancedSearch->SearchValue);
            }
            $this->nmTabela->EditValue = HtmlEncode($this->nmTabela->AdvancedSearch->SearchValue);

            // idChave
            $this->idChave->setupEditAttributes();
            $this->idChave->EditCustomAttributes = "";
            $this->idChave->EditValue = HtmlEncode($this->idChave->AdvancedSearch->SearchValue);

            // nmCampo
            $this->nmCampo->setupEditAttributes();
            $this->nmCampo->EditCustomAttributes = "";
            if (!$this->nmCampo->Raw) {
                $this->nmCampo->AdvancedSearch->SearchValue = HtmlDecode($this->nmCampo->AdvancedSearch->SearchValue);
            }
            $this->nmCampo->EditValue = HtmlEncode($this->nmCampo->AdvancedSearch->SearchValue);

            // intOld
            $this->intOld->setupEditAttributes();
            $this->intOld->EditCustomAttributes = "";
            $this->intOld->EditValue = HtmlEncode($this->intOld->AdvancedSearch->SearchValue);

            // intNew
            $this->intNew->setupEditAttributes();
            $this->intNew->EditCustomAttributes = "";
            $this->intNew->EditValue = HtmlEncode($this->intNew->AdvancedSearch->SearchValue);

            // strOld
            $this->strOld->setupEditAttributes();
            $this->strOld->EditCustomAttributes = "";
            if (!$this->strOld->Raw) {
                $this->strOld->AdvancedSearch->SearchValue = HtmlDecode($this->strOld->AdvancedSearch->SearchValue);
            }
            $this->strOld->EditValue = HtmlEncode($this->strOld->AdvancedSearch->SearchValue);

            // strNew
            $this->strNew->setupEditAttributes();
            $this->strNew->EditCustomAttributes = "";
            if (!$this->strNew->Raw) {
                $this->strNew->AdvancedSearch->SearchValue = HtmlDecode($this->strNew->AdvancedSearch->SearchValue);
            }
            $this->strNew->EditValue = HtmlEncode($this->strNew->AdvancedSearch->SearchValue);

            // dtUpdate
            $this->dtUpdate->setupEditAttributes();
            $this->dtUpdate->EditCustomAttributes = "";
            $this->dtUpdate->EditValue = HtmlEncode(FormatDateTime(UnFormatDateTime($this->dtUpdate->AdvancedSearch->SearchValue, $this->dtUpdate->formatPattern()), $this->dtUpdate->formatPattern()));

            // nmChave
            $this->nmChave->setupEditAttributes();
            $this->nmChave->EditCustomAttributes = "";
            if (!$this->nmChave->Raw) {
                $this->nmChave->AdvancedSearch->SearchValue = HtmlDecode($this->nmChave->AdvancedSearch->SearchValue);
            }
            $this->nmChave->EditValue = HtmlEncode($this->nmChave->AdvancedSearch->SearchValue);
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
        if (!CheckInteger($this->idSuperado->AdvancedSearch->SearchValue)) {
            $this->idSuperado->addErrorMessage($this->idSuperado->getErrorMessage(false));
        }
        if (!CheckDate($this->dtUpdate->AdvancedSearch->SearchValue, $this->dtUpdate->formatPattern())) {
            $this->dtUpdate->addErrorMessage($this->dtUpdate->getErrorMessage(false));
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
        $this->idSuperado->AdvancedSearch->load();
        $this->nmPessoaOri->AdvancedSearch->load();
        $this->por->AdvancedSearch->load();
        $this->idLog->AdvancedSearch->load();
        $this->nmTabela->AdvancedSearch->load();
        $this->idChave->AdvancedSearch->load();
        $this->nmCampo->AdvancedSearch->load();
        $this->intOld->AdvancedSearch->load();
        $this->intNew->AdvancedSearch->load();
        $this->strOld->AdvancedSearch->load();
        $this->strNew->AdvancedSearch->load();
        $this->dtUpdate->AdvancedSearch->load();
        $this->nmChave->AdvancedSearch->load();
    }

    // Get export HTML tag
    protected function getExportTag($type, $custom = false)
    {
        global $Language;
        $pageUrl = $this->pageUrl(false);
        $exportUrl = GetUrl($pageUrl . "export=" . $type . ($custom ? "&amp;custom=1" : ""));
        if (SameText($type, "excel")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_ge_v_log_acertolist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_ge_v_log_acertolist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_ge_v_log_acertolist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_ge_v_log_acertolist" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fp_ge_v_log_acertosrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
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
    public function pageLoad() {
    	//echo "Page Load";
    	$this->CustomActions["reverte"] = " <b>Reverte os nomes selecionados</b>";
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

    public function rowCustomAction($action, $row) {
    //echo "<br>" . $action;
    //var_dump($row);
    	// Return FALSE to abort
    	if ($action=="reverte"){
    		$myDebug=false;
    		if (!isset($conn)) $conn = GetConnection();

    		// checa se o new existe
    		/*
    		$sql="Select count(*) as q from " . $row["nmTabela"] . " where " . $row["nmCampo"] . "=" . $row["intNew"] . " AND " . $row["nmChave"] . "=" . $row["idChave"];
    		*/
    		$sql="Select count(*) as q from " . $row["nmTabela"] . " where " . $row["nmChave"] . "=" . $row["idChave"];
    		if($myDebug) echo "<br>" . $sql;ob_flush();
    		$q=ExecuteScalar($sql);
    		if($myDebug) echo "<br> q " . $q;
    		if ($q==0){
    				$this->CancelMessage = "O idOld não foi encontrado na tabela " . $row["nmTabela"] . "  Atualização não efetuada";
    				$this->setFailureMessage($this->CancelMessage);
    				return False;
    		}

    		// recupera o nome original
    		$nmPessoaOri="";
    		$sql="Select nmPessoaOri from p_pe_superado where idPessoaOri=" .  $row["intOld"];
    		$nmPessoaOri=ExecuteScalar($sql);
    		if($myDebug) echo "<br>Nome Ori " . $nmPessoaOri;
    		if($myDebug) echo "<br>IdOLD " . $row["intOld"];
    		if ($q>0) {
    			//Execute("BEGIN");
    			//$conn->beginTrans();

    			/* $sql="update " . $row["nmTabela"] . " SET " . $row["nmCampo"]
    			. "=" . $row["intOld"] . " where " . $row["nmCampo"]
    			. "=" . $row["intNew"] . " and " . $row["nmChave"] . "=" . $row["idChave"]; */
    			$sql="update " . $row["nmTabela"] . " SET " . $row["nmCampo"]
    			. "=" . $row["intOld"] . " where " .  $row["nmChave"] . "=" . $row["idChave"];
    							if($myDebug) echo "<br>chave " . $sql;ob_flush();//exit();
    			$stmt=Execute ($sql);
    			//Insere em  p_pe_pessoa
    			$nmReduzido=reduzirNome($nmPessoaOri);
    			$jaexiste=FALSE;
    			$sql="select count(*) as quant from p_pe_pessoa where idPessoa=" . $row["intOld"];
    			$qExiste=ExecuteScalar($sql);
    			if ($qExiste==0){
    				if($myDebug) echo "<br>Não existe";
    				$sql="insert into p_pe_pessoa(idPessoa,nmPessoa,nmReduzido)Values(" . $row["intOld"] . ",'" . $nmPessoaOri . "','" . $nmReduzido . "');";
    			if($myDebug) echo "<br>Insere " . $sql;ob_flush();
    			$stmt=Execute ($sql);
    			//checa
    			$sql="select count(*) as quant from p_pe_pessoa where idPessoa=" . $row["intOld"];
    			$inseriu=ExecuteScalar($sql);
    			if ($inseriu==0){
    				$this->CancelMessage = "Não inseriu " . $nmPessoaOri . " Operação cancelada.";
    				$this->setFailureMessage($this->CancelMessage);
    				//$conn->rollbackTrans();
    				return False;
    			}
    			$sql="UPDATE p_pe_pessoa INNER JOIN p_pe_pessoa_ori ON p_pe_pessoa.idPessoa = p_pe_pessoa_ori.idPessoa SET p_pe_pessoa.idLattes10 =  p_pe_pessoa_ori.idLattes10, p_pe_pessoa.sexo =  p_pe_pessoa_ori.sexo  where p_pe_pessoa.idPessoa=" . $row["intOld"];
    			if($myDebug) echo "<br>Update pessoa " . $sql;ob_flush();
    			$stmt=Execute ($sql);
    			}
    			else {
    				if($myDebug) echo "<br>Existe";
    			}
    			//loga e limpa p_pe_superado
    			$sql="INSERT INTO p_pe_superado_revertido(idSuperado, idPessoa, idPessoaOri, nmPessoaOri, por, quando)SELECT idSuperado, idPessoa, idPessoaOri, nmPessoaOri, por, quando FROM p_pe_superado where idSuperado=" . $row["idSuperado"];
    			$stmt=Execute ($sql);
    			if($myDebug) echo "<br>sql log superado " . $sql;ob_flush();
    			$sql="delete from p_pe_superado where idSuperado=" . $row["idSuperado"];
    			if($myDebug) echo "<br>sql deleta superado" . $sql;ob_flush();
    			$stmt=Execute ($sql);
    			//limpa aqui
    			$sql="delete from p_ge_acerto_log where idLog=" . $row["idLog"];
    			if($myDebug) echo "<br>sql deleta " . $sql;ob_flush();
    			//$stmt=Execute ($sql);
    			//Execute('ROLLBACK');
    			//Execute("COMMIT");
    		}
    	}
    	if($myDebug) echo "<br> index " . $this->SelectedIndex;
    	if ($this->SelectedIndex == $this->SelectedCount) { // Last row
    		// your code goes here
    		if($myDebug) echo "<br>final " . $this->SelectedCount;
    	// ...
    	}
    	return TRUE;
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
