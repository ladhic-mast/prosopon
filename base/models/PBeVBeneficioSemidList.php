<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PBeVBeneficioSemidList extends PBeVBeneficioSemid
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_be_v_beneficio_semid';

    // Page object name
    public $PageObjName = "PBeVBeneficioSemidList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_be_v_beneficio_semidlist";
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

        // Table object (p_be_v_beneficio_semid)
        if (!isset($GLOBALS["p_be_v_beneficio_semid"]) || get_class($GLOBALS["p_be_v_beneficio_semid"]) == PROJECT_NAMESPACE . "p_be_v_beneficio_semid") {
            $GLOBALS["p_be_v_beneficio_semid"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "pbevbeneficiosemidadd";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiDeleteUrl = "pbevbeneficiosemiddelete";
        $this->MultiUpdateUrl = "pbevbeneficiosemidupdate";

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
        $this->nmInstitBenefPF->Visible = false;
        $this->nmLocalBenefPF->setVisibility();
        $this->nmInstitBenefPJ->Visible = false;
        $this->nmLocalBenefPJ->setVisibility();
        $this->nmSolic->setVisibility();
        $this->nmInstitSolic->Visible = false;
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
        $this->nmInstitOrient->Visible = false;
        $this->nmLocalOrient->setVisibility();
        $this->benefViagemOrigem->setVisibility();
        $this->benefViagemDestino->setVisibility();
        $this->benefViagemTipoTrecho->setVisibility();
        $this->benefViagemPassagemMoeda->setVisibility();
        $this->benefViagemPassagemValor->setVisibility();
        $this->instit_Visitada->Visible = false;
        $this->institVisitada_local->setVisibility();
        $this->instit_Ministrante->Visible = false;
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
        $filterList = Concat($filterList, $this->idGeral->AdvancedSearch->toJson(), ","); // Field idGeral
        $filterList = Concat($filterList, $this->ano->AdvancedSearch->toJson(), ","); // Field ano
        $filterList = Concat($filterList, $this->seqAno->AdvancedSearch->toJson(), ","); // Field seqAno
        $filterList = Concat($filterList, $this->numeroAta->AdvancedSearch->toJson(), ","); // Field numeroAta
        $filterList = Concat($filterList, $this->pagProcesso->AdvancedSearch->toJson(), ","); // Field pagProcesso
        $filterList = Concat($filterList, $this->numeroProcesso->AdvancedSearch->toJson(), ","); // Field numeroProcesso
        $filterList = Concat($filterList, $this->IDnumeroProcessoPai->AdvancedSearch->toJson(), ","); // Field IDnumeroProcessoPai
        $filterList = Concat($filterList, $this->comissaoPadrao->AdvancedSearch->toJson(), ","); // Field comissaoPadrao
        $filterList = Concat($filterList, $this->setor->AdvancedSearch->toJson(), ","); // Field setor
        $filterList = Concat($filterList, $this->nmBenefPF->AdvancedSearch->toJson(), ","); // Field nmBenefPF
        $filterList = Concat($filterList, $this->nmInstitBenefPF->AdvancedSearch->toJson(), ","); // Field nmInstitBenefPF
        $filterList = Concat($filterList, $this->nmLocalBenefPF->AdvancedSearch->toJson(), ","); // Field nmLocalBenefPF
        $filterList = Concat($filterList, $this->nmInstitBenefPJ->AdvancedSearch->toJson(), ","); // Field nmInstitBenefPJ
        $filterList = Concat($filterList, $this->nmLocalBenefPJ->AdvancedSearch->toJson(), ","); // Field nmLocalBenefPJ
        $filterList = Concat($filterList, $this->nmSolic->AdvancedSearch->toJson(), ","); // Field nmSolic
        $filterList = Concat($filterList, $this->nmInstitSolic->AdvancedSearch->toJson(), ","); // Field nmInstitSolic
        $filterList = Concat($filterList, $this->nmLocalSolic->AdvancedSearch->toJson(), ","); // Field nmLocalSolic
        $filterList = Concat($filterList, $this->benefDeliberacaoTipo->AdvancedSearch->toJson(), ","); // Field benefDeliberacaoTipo
        $filterList = Concat($filterList, $this->benefDeliberacaoDescricao->AdvancedSearch->toJson(), ","); // Field benefDeliberacaoDescricao
        $filterList = Concat($filterList, $this->beneTipo->AdvancedSearch->toJson(), ","); // Field beneTipo
        $filterList = Concat($filterList, $this->benefBolsaCategoria->AdvancedSearch->toJson(), ","); // Field benefBolsaCategoria
        $filterList = Concat($filterList, $this->benefBolsaNivel->AdvancedSearch->toJson(), ","); // Field benefBolsaNivel
        $filterList = Concat($filterList, $this->benefAuxilioCategoria->AdvancedSearch->toJson(), ","); // Field benefAuxilioCategoria
        $filterList = Concat($filterList, $this->benefAuxilioNomeEvento->AdvancedSearch->toJson(), ","); // Field benefAuxilioNomeEvento
        $filterList = Concat($filterList, $this->benefQuantidade->AdvancedSearch->toJson(), ","); // Field benefQuantidade
        $filterList = Concat($filterList, $this->benefValorMensal->AdvancedSearch->toJson(), ","); // Field benefValorMensal
        $filterList = Concat($filterList, $this->benefComplMensal->AdvancedSearch->toJson(), ","); // Field benefComplMensal
        $filterList = Concat($filterList, $this->benefDuracao->AdvancedSearch->toJson(), ","); // Field benefDuracao
        $filterList = Concat($filterList, $this->benefBolsaMoeda->AdvancedSearch->toJson(), ","); // Field benefBolsaMoeda
        $filterList = Concat($filterList, $this->benefBolsaMontante->AdvancedSearch->toJson(), ","); // Field benefBolsaMontante
        $filterList = Concat($filterList, $this->benefAuxilioMoeda->AdvancedSearch->toJson(), ","); // Field benefAuxilioMoeda
        $filterList = Concat($filterList, $this->benefAuxilioMontante->AdvancedSearch->toJson(), ","); // Field benefAuxilioMontante
        $filterList = Concat($filterList, $this->nmOrient->AdvancedSearch->toJson(), ","); // Field nmOrient
        $filterList = Concat($filterList, $this->nmInstitOrient->AdvancedSearch->toJson(), ","); // Field nmInstitOrient
        $filterList = Concat($filterList, $this->nmLocalOrient->AdvancedSearch->toJson(), ","); // Field nmLocalOrient
        $filterList = Concat($filterList, $this->benefViagemOrigem->AdvancedSearch->toJson(), ","); // Field benefViagemOrigem
        $filterList = Concat($filterList, $this->benefViagemDestino->AdvancedSearch->toJson(), ","); // Field benefViagemDestino
        $filterList = Concat($filterList, $this->benefViagemTipoTrecho->AdvancedSearch->toJson(), ","); // Field benefViagemTipoTrecho
        $filterList = Concat($filterList, $this->benefViagemPassagemMoeda->AdvancedSearch->toJson(), ","); // Field benefViagemPassagemMoeda
        $filterList = Concat($filterList, $this->benefViagemPassagemValor->AdvancedSearch->toJson(), ","); // Field benefViagemPassagemValor
        $filterList = Concat($filterList, $this->instit_Visitada->AdvancedSearch->toJson(), ","); // Field instit_Visitada
        $filterList = Concat($filterList, $this->institVisitada_local->AdvancedSearch->toJson(), ","); // Field institVisitada_local
        $filterList = Concat($filterList, $this->instit_Ministrante->AdvancedSearch->toJson(), ","); // Field instit_Ministrante
        $filterList = Concat($filterList, $this->institMinistrante_local->AdvancedSearch->toJson(), ","); // Field institMinistrante_local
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
            $UserProfile->setSearchFilters(CurrentUserName(), "fp_be_v_beneficio_semidsrch", $filters);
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

        // Field idGeral
        $this->idGeral->AdvancedSearch->SearchValue = @$filter["x_idGeral"];
        $this->idGeral->AdvancedSearch->SearchOperator = @$filter["z_idGeral"];
        $this->idGeral->AdvancedSearch->SearchCondition = @$filter["v_idGeral"];
        $this->idGeral->AdvancedSearch->SearchValue2 = @$filter["y_idGeral"];
        $this->idGeral->AdvancedSearch->SearchOperator2 = @$filter["w_idGeral"];
        $this->idGeral->AdvancedSearch->save();

        // Field ano
        $this->ano->AdvancedSearch->SearchValue = @$filter["x_ano"];
        $this->ano->AdvancedSearch->SearchOperator = @$filter["z_ano"];
        $this->ano->AdvancedSearch->SearchCondition = @$filter["v_ano"];
        $this->ano->AdvancedSearch->SearchValue2 = @$filter["y_ano"];
        $this->ano->AdvancedSearch->SearchOperator2 = @$filter["w_ano"];
        $this->ano->AdvancedSearch->save();

        // Field seqAno
        $this->seqAno->AdvancedSearch->SearchValue = @$filter["x_seqAno"];
        $this->seqAno->AdvancedSearch->SearchOperator = @$filter["z_seqAno"];
        $this->seqAno->AdvancedSearch->SearchCondition = @$filter["v_seqAno"];
        $this->seqAno->AdvancedSearch->SearchValue2 = @$filter["y_seqAno"];
        $this->seqAno->AdvancedSearch->SearchOperator2 = @$filter["w_seqAno"];
        $this->seqAno->AdvancedSearch->save();

        // Field numeroAta
        $this->numeroAta->AdvancedSearch->SearchValue = @$filter["x_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchOperator = @$filter["z_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchCondition = @$filter["v_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchValue2 = @$filter["y_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchOperator2 = @$filter["w_numeroAta"];
        $this->numeroAta->AdvancedSearch->save();

        // Field pagProcesso
        $this->pagProcesso->AdvancedSearch->SearchValue = @$filter["x_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchOperator = @$filter["z_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchCondition = @$filter["v_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchValue2 = @$filter["y_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->save();

        // Field numeroProcesso
        $this->numeroProcesso->AdvancedSearch->SearchValue = @$filter["x_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchOperator = @$filter["z_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchCondition = @$filter["v_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchValue2 = @$filter["y_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->save();

        // Field IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchValue = @$filter["x_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchOperator = @$filter["z_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchCondition = @$filter["v_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchValue2 = @$filter["y_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchOperator2 = @$filter["w_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->save();

        // Field comissaoPadrao
        $this->comissaoPadrao->AdvancedSearch->SearchValue = @$filter["x_comissaoPadrao"];
        $this->comissaoPadrao->AdvancedSearch->SearchOperator = @$filter["z_comissaoPadrao"];
        $this->comissaoPadrao->AdvancedSearch->SearchCondition = @$filter["v_comissaoPadrao"];
        $this->comissaoPadrao->AdvancedSearch->SearchValue2 = @$filter["y_comissaoPadrao"];
        $this->comissaoPadrao->AdvancedSearch->SearchOperator2 = @$filter["w_comissaoPadrao"];
        $this->comissaoPadrao->AdvancedSearch->save();

        // Field setor
        $this->setor->AdvancedSearch->SearchValue = @$filter["x_setor"];
        $this->setor->AdvancedSearch->SearchOperator = @$filter["z_setor"];
        $this->setor->AdvancedSearch->SearchCondition = @$filter["v_setor"];
        $this->setor->AdvancedSearch->SearchValue2 = @$filter["y_setor"];
        $this->setor->AdvancedSearch->SearchOperator2 = @$filter["w_setor"];
        $this->setor->AdvancedSearch->save();

        // Field nmBenefPF
        $this->nmBenefPF->AdvancedSearch->SearchValue = @$filter["x_nmBenefPF"];
        $this->nmBenefPF->AdvancedSearch->SearchOperator = @$filter["z_nmBenefPF"];
        $this->nmBenefPF->AdvancedSearch->SearchCondition = @$filter["v_nmBenefPF"];
        $this->nmBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_nmBenefPF"];
        $this->nmBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_nmBenefPF"];
        $this->nmBenefPF->AdvancedSearch->save();

        // Field nmInstitBenefPF
        $this->nmInstitBenefPF->AdvancedSearch->SearchValue = @$filter["x_nmInstitBenefPF"];
        $this->nmInstitBenefPF->AdvancedSearch->SearchOperator = @$filter["z_nmInstitBenefPF"];
        $this->nmInstitBenefPF->AdvancedSearch->SearchCondition = @$filter["v_nmInstitBenefPF"];
        $this->nmInstitBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_nmInstitBenefPF"];
        $this->nmInstitBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_nmInstitBenefPF"];
        $this->nmInstitBenefPF->AdvancedSearch->save();

        // Field nmLocalBenefPF
        $this->nmLocalBenefPF->AdvancedSearch->SearchValue = @$filter["x_nmLocalBenefPF"];
        $this->nmLocalBenefPF->AdvancedSearch->SearchOperator = @$filter["z_nmLocalBenefPF"];
        $this->nmLocalBenefPF->AdvancedSearch->SearchCondition = @$filter["v_nmLocalBenefPF"];
        $this->nmLocalBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_nmLocalBenefPF"];
        $this->nmLocalBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_nmLocalBenefPF"];
        $this->nmLocalBenefPF->AdvancedSearch->save();

        // Field nmInstitBenefPJ
        $this->nmInstitBenefPJ->AdvancedSearch->SearchValue = @$filter["x_nmInstitBenefPJ"];
        $this->nmInstitBenefPJ->AdvancedSearch->SearchOperator = @$filter["z_nmInstitBenefPJ"];
        $this->nmInstitBenefPJ->AdvancedSearch->SearchCondition = @$filter["v_nmInstitBenefPJ"];
        $this->nmInstitBenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_nmInstitBenefPJ"];
        $this->nmInstitBenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_nmInstitBenefPJ"];
        $this->nmInstitBenefPJ->AdvancedSearch->save();

        // Field nmLocalBenefPJ
        $this->nmLocalBenefPJ->AdvancedSearch->SearchValue = @$filter["x_nmLocalBenefPJ"];
        $this->nmLocalBenefPJ->AdvancedSearch->SearchOperator = @$filter["z_nmLocalBenefPJ"];
        $this->nmLocalBenefPJ->AdvancedSearch->SearchCondition = @$filter["v_nmLocalBenefPJ"];
        $this->nmLocalBenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_nmLocalBenefPJ"];
        $this->nmLocalBenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_nmLocalBenefPJ"];
        $this->nmLocalBenefPJ->AdvancedSearch->save();

        // Field nmSolic
        $this->nmSolic->AdvancedSearch->SearchValue = @$filter["x_nmSolic"];
        $this->nmSolic->AdvancedSearch->SearchOperator = @$filter["z_nmSolic"];
        $this->nmSolic->AdvancedSearch->SearchCondition = @$filter["v_nmSolic"];
        $this->nmSolic->AdvancedSearch->SearchValue2 = @$filter["y_nmSolic"];
        $this->nmSolic->AdvancedSearch->SearchOperator2 = @$filter["w_nmSolic"];
        $this->nmSolic->AdvancedSearch->save();

        // Field nmInstitSolic
        $this->nmInstitSolic->AdvancedSearch->SearchValue = @$filter["x_nmInstitSolic"];
        $this->nmInstitSolic->AdvancedSearch->SearchOperator = @$filter["z_nmInstitSolic"];
        $this->nmInstitSolic->AdvancedSearch->SearchCondition = @$filter["v_nmInstitSolic"];
        $this->nmInstitSolic->AdvancedSearch->SearchValue2 = @$filter["y_nmInstitSolic"];
        $this->nmInstitSolic->AdvancedSearch->SearchOperator2 = @$filter["w_nmInstitSolic"];
        $this->nmInstitSolic->AdvancedSearch->save();

        // Field nmLocalSolic
        $this->nmLocalSolic->AdvancedSearch->SearchValue = @$filter["x_nmLocalSolic"];
        $this->nmLocalSolic->AdvancedSearch->SearchOperator = @$filter["z_nmLocalSolic"];
        $this->nmLocalSolic->AdvancedSearch->SearchCondition = @$filter["v_nmLocalSolic"];
        $this->nmLocalSolic->AdvancedSearch->SearchValue2 = @$filter["y_nmLocalSolic"];
        $this->nmLocalSolic->AdvancedSearch->SearchOperator2 = @$filter["w_nmLocalSolic"];
        $this->nmLocalSolic->AdvancedSearch->save();

        // Field benefDeliberacaoTipo
        $this->benefDeliberacaoTipo->AdvancedSearch->SearchValue = @$filter["x_benefDeliberacaoTipo"];
        $this->benefDeliberacaoTipo->AdvancedSearch->SearchOperator = @$filter["z_benefDeliberacaoTipo"];
        $this->benefDeliberacaoTipo->AdvancedSearch->SearchCondition = @$filter["v_benefDeliberacaoTipo"];
        $this->benefDeliberacaoTipo->AdvancedSearch->SearchValue2 = @$filter["y_benefDeliberacaoTipo"];
        $this->benefDeliberacaoTipo->AdvancedSearch->SearchOperator2 = @$filter["w_benefDeliberacaoTipo"];
        $this->benefDeliberacaoTipo->AdvancedSearch->save();

        // Field benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue = @$filter["x_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchOperator = @$filter["z_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchCondition = @$filter["v_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue2 = @$filter["y_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchOperator2 = @$filter["w_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->save();

        // Field beneTipo
        $this->beneTipo->AdvancedSearch->SearchValue = @$filter["x_beneTipo"];
        $this->beneTipo->AdvancedSearch->SearchOperator = @$filter["z_beneTipo"];
        $this->beneTipo->AdvancedSearch->SearchCondition = @$filter["v_beneTipo"];
        $this->beneTipo->AdvancedSearch->SearchValue2 = @$filter["y_beneTipo"];
        $this->beneTipo->AdvancedSearch->SearchOperator2 = @$filter["w_beneTipo"];
        $this->beneTipo->AdvancedSearch->save();

        // Field benefBolsaCategoria
        $this->benefBolsaCategoria->AdvancedSearch->SearchValue = @$filter["x_benefBolsaCategoria"];
        $this->benefBolsaCategoria->AdvancedSearch->SearchOperator = @$filter["z_benefBolsaCategoria"];
        $this->benefBolsaCategoria->AdvancedSearch->SearchCondition = @$filter["v_benefBolsaCategoria"];
        $this->benefBolsaCategoria->AdvancedSearch->SearchValue2 = @$filter["y_benefBolsaCategoria"];
        $this->benefBolsaCategoria->AdvancedSearch->SearchOperator2 = @$filter["w_benefBolsaCategoria"];
        $this->benefBolsaCategoria->AdvancedSearch->save();

        // Field benefBolsaNivel
        $this->benefBolsaNivel->AdvancedSearch->SearchValue = @$filter["x_benefBolsaNivel"];
        $this->benefBolsaNivel->AdvancedSearch->SearchOperator = @$filter["z_benefBolsaNivel"];
        $this->benefBolsaNivel->AdvancedSearch->SearchCondition = @$filter["v_benefBolsaNivel"];
        $this->benefBolsaNivel->AdvancedSearch->SearchValue2 = @$filter["y_benefBolsaNivel"];
        $this->benefBolsaNivel->AdvancedSearch->SearchOperator2 = @$filter["w_benefBolsaNivel"];
        $this->benefBolsaNivel->AdvancedSearch->save();

        // Field benefAuxilioCategoria
        $this->benefAuxilioCategoria->AdvancedSearch->SearchValue = @$filter["x_benefAuxilioCategoria"];
        $this->benefAuxilioCategoria->AdvancedSearch->SearchOperator = @$filter["z_benefAuxilioCategoria"];
        $this->benefAuxilioCategoria->AdvancedSearch->SearchCondition = @$filter["v_benefAuxilioCategoria"];
        $this->benefAuxilioCategoria->AdvancedSearch->SearchValue2 = @$filter["y_benefAuxilioCategoria"];
        $this->benefAuxilioCategoria->AdvancedSearch->SearchOperator2 = @$filter["w_benefAuxilioCategoria"];
        $this->benefAuxilioCategoria->AdvancedSearch->save();

        // Field benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue = @$filter["x_benefAuxilioNomeEvento"];
        $this->benefAuxilioNomeEvento->AdvancedSearch->SearchOperator = @$filter["z_benefAuxilioNomeEvento"];
        $this->benefAuxilioNomeEvento->AdvancedSearch->SearchCondition = @$filter["v_benefAuxilioNomeEvento"];
        $this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue2 = @$filter["y_benefAuxilioNomeEvento"];
        $this->benefAuxilioNomeEvento->AdvancedSearch->SearchOperator2 = @$filter["w_benefAuxilioNomeEvento"];
        $this->benefAuxilioNomeEvento->AdvancedSearch->save();

        // Field benefQuantidade
        $this->benefQuantidade->AdvancedSearch->SearchValue = @$filter["x_benefQuantidade"];
        $this->benefQuantidade->AdvancedSearch->SearchOperator = @$filter["z_benefQuantidade"];
        $this->benefQuantidade->AdvancedSearch->SearchCondition = @$filter["v_benefQuantidade"];
        $this->benefQuantidade->AdvancedSearch->SearchValue2 = @$filter["y_benefQuantidade"];
        $this->benefQuantidade->AdvancedSearch->SearchOperator2 = @$filter["w_benefQuantidade"];
        $this->benefQuantidade->AdvancedSearch->save();

        // Field benefValorMensal
        $this->benefValorMensal->AdvancedSearch->SearchValue = @$filter["x_benefValorMensal"];
        $this->benefValorMensal->AdvancedSearch->SearchOperator = @$filter["z_benefValorMensal"];
        $this->benefValorMensal->AdvancedSearch->SearchCondition = @$filter["v_benefValorMensal"];
        $this->benefValorMensal->AdvancedSearch->SearchValue2 = @$filter["y_benefValorMensal"];
        $this->benefValorMensal->AdvancedSearch->SearchOperator2 = @$filter["w_benefValorMensal"];
        $this->benefValorMensal->AdvancedSearch->save();

        // Field benefComplMensal
        $this->benefComplMensal->AdvancedSearch->SearchValue = @$filter["x_benefComplMensal"];
        $this->benefComplMensal->AdvancedSearch->SearchOperator = @$filter["z_benefComplMensal"];
        $this->benefComplMensal->AdvancedSearch->SearchCondition = @$filter["v_benefComplMensal"];
        $this->benefComplMensal->AdvancedSearch->SearchValue2 = @$filter["y_benefComplMensal"];
        $this->benefComplMensal->AdvancedSearch->SearchOperator2 = @$filter["w_benefComplMensal"];
        $this->benefComplMensal->AdvancedSearch->save();

        // Field benefDuracao
        $this->benefDuracao->AdvancedSearch->SearchValue = @$filter["x_benefDuracao"];
        $this->benefDuracao->AdvancedSearch->SearchOperator = @$filter["z_benefDuracao"];
        $this->benefDuracao->AdvancedSearch->SearchCondition = @$filter["v_benefDuracao"];
        $this->benefDuracao->AdvancedSearch->SearchValue2 = @$filter["y_benefDuracao"];
        $this->benefDuracao->AdvancedSearch->SearchOperator2 = @$filter["w_benefDuracao"];
        $this->benefDuracao->AdvancedSearch->save();

        // Field benefBolsaMoeda
        $this->benefBolsaMoeda->AdvancedSearch->SearchValue = @$filter["x_benefBolsaMoeda"];
        $this->benefBolsaMoeda->AdvancedSearch->SearchOperator = @$filter["z_benefBolsaMoeda"];
        $this->benefBolsaMoeda->AdvancedSearch->SearchCondition = @$filter["v_benefBolsaMoeda"];
        $this->benefBolsaMoeda->AdvancedSearch->SearchValue2 = @$filter["y_benefBolsaMoeda"];
        $this->benefBolsaMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_benefBolsaMoeda"];
        $this->benefBolsaMoeda->AdvancedSearch->save();

        // Field benefBolsaMontante
        $this->benefBolsaMontante->AdvancedSearch->SearchValue = @$filter["x_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchOperator = @$filter["z_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchCondition = @$filter["v_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchValue2 = @$filter["y_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchOperator2 = @$filter["w_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->save();

        // Field benefAuxilioMoeda
        $this->benefAuxilioMoeda->AdvancedSearch->SearchValue = @$filter["x_benefAuxilioMoeda"];
        $this->benefAuxilioMoeda->AdvancedSearch->SearchOperator = @$filter["z_benefAuxilioMoeda"];
        $this->benefAuxilioMoeda->AdvancedSearch->SearchCondition = @$filter["v_benefAuxilioMoeda"];
        $this->benefAuxilioMoeda->AdvancedSearch->SearchValue2 = @$filter["y_benefAuxilioMoeda"];
        $this->benefAuxilioMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_benefAuxilioMoeda"];
        $this->benefAuxilioMoeda->AdvancedSearch->save();

        // Field benefAuxilioMontante
        $this->benefAuxilioMontante->AdvancedSearch->SearchValue = @$filter["x_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchOperator = @$filter["z_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchCondition = @$filter["v_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchValue2 = @$filter["y_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchOperator2 = @$filter["w_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->save();

        // Field nmOrient
        $this->nmOrient->AdvancedSearch->SearchValue = @$filter["x_nmOrient"];
        $this->nmOrient->AdvancedSearch->SearchOperator = @$filter["z_nmOrient"];
        $this->nmOrient->AdvancedSearch->SearchCondition = @$filter["v_nmOrient"];
        $this->nmOrient->AdvancedSearch->SearchValue2 = @$filter["y_nmOrient"];
        $this->nmOrient->AdvancedSearch->SearchOperator2 = @$filter["w_nmOrient"];
        $this->nmOrient->AdvancedSearch->save();

        // Field nmInstitOrient
        $this->nmInstitOrient->AdvancedSearch->SearchValue = @$filter["x_nmInstitOrient"];
        $this->nmInstitOrient->AdvancedSearch->SearchOperator = @$filter["z_nmInstitOrient"];
        $this->nmInstitOrient->AdvancedSearch->SearchCondition = @$filter["v_nmInstitOrient"];
        $this->nmInstitOrient->AdvancedSearch->SearchValue2 = @$filter["y_nmInstitOrient"];
        $this->nmInstitOrient->AdvancedSearch->SearchOperator2 = @$filter["w_nmInstitOrient"];
        $this->nmInstitOrient->AdvancedSearch->save();

        // Field nmLocalOrient
        $this->nmLocalOrient->AdvancedSearch->SearchValue = @$filter["x_nmLocalOrient"];
        $this->nmLocalOrient->AdvancedSearch->SearchOperator = @$filter["z_nmLocalOrient"];
        $this->nmLocalOrient->AdvancedSearch->SearchCondition = @$filter["v_nmLocalOrient"];
        $this->nmLocalOrient->AdvancedSearch->SearchValue2 = @$filter["y_nmLocalOrient"];
        $this->nmLocalOrient->AdvancedSearch->SearchOperator2 = @$filter["w_nmLocalOrient"];
        $this->nmLocalOrient->AdvancedSearch->save();

        // Field benefViagemOrigem
        $this->benefViagemOrigem->AdvancedSearch->SearchValue = @$filter["x_benefViagemOrigem"];
        $this->benefViagemOrigem->AdvancedSearch->SearchOperator = @$filter["z_benefViagemOrigem"];
        $this->benefViagemOrigem->AdvancedSearch->SearchCondition = @$filter["v_benefViagemOrigem"];
        $this->benefViagemOrigem->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemOrigem"];
        $this->benefViagemOrigem->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemOrigem"];
        $this->benefViagemOrigem->AdvancedSearch->save();

        // Field benefViagemDestino
        $this->benefViagemDestino->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestino"];
        $this->benefViagemDestino->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestino"];
        $this->benefViagemDestino->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestino"];
        $this->benefViagemDestino->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestino"];
        $this->benefViagemDestino->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestino"];
        $this->benefViagemDestino->AdvancedSearch->save();

        // Field benefViagemTipoTrecho
        $this->benefViagemTipoTrecho->AdvancedSearch->SearchValue = @$filter["x_benefViagemTipoTrecho"];
        $this->benefViagemTipoTrecho->AdvancedSearch->SearchOperator = @$filter["z_benefViagemTipoTrecho"];
        $this->benefViagemTipoTrecho->AdvancedSearch->SearchCondition = @$filter["v_benefViagemTipoTrecho"];
        $this->benefViagemTipoTrecho->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemTipoTrecho"];
        $this->benefViagemTipoTrecho->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemTipoTrecho"];
        $this->benefViagemTipoTrecho->AdvancedSearch->save();

        // Field benefViagemPassagemMoeda
        $this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue = @$filter["x_benefViagemPassagemMoeda"];
        $this->benefViagemPassagemMoeda->AdvancedSearch->SearchOperator = @$filter["z_benefViagemPassagemMoeda"];
        $this->benefViagemPassagemMoeda->AdvancedSearch->SearchCondition = @$filter["v_benefViagemPassagemMoeda"];
        $this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemPassagemMoeda"];
        $this->benefViagemPassagemMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemPassagemMoeda"];
        $this->benefViagemPassagemMoeda->AdvancedSearch->save();

        // Field benefViagemPassagemValor
        $this->benefViagemPassagemValor->AdvancedSearch->SearchValue = @$filter["x_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchOperator = @$filter["z_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchCondition = @$filter["v_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->save();

        // Field instit_Visitada
        $this->instit_Visitada->AdvancedSearch->SearchValue = @$filter["x_instit_Visitada"];
        $this->instit_Visitada->AdvancedSearch->SearchOperator = @$filter["z_instit_Visitada"];
        $this->instit_Visitada->AdvancedSearch->SearchCondition = @$filter["v_instit_Visitada"];
        $this->instit_Visitada->AdvancedSearch->SearchValue2 = @$filter["y_instit_Visitada"];
        $this->instit_Visitada->AdvancedSearch->SearchOperator2 = @$filter["w_instit_Visitada"];
        $this->instit_Visitada->AdvancedSearch->save();

        // Field institVisitada_local
        $this->institVisitada_local->AdvancedSearch->SearchValue = @$filter["x_institVisitada_local"];
        $this->institVisitada_local->AdvancedSearch->SearchOperator = @$filter["z_institVisitada_local"];
        $this->institVisitada_local->AdvancedSearch->SearchCondition = @$filter["v_institVisitada_local"];
        $this->institVisitada_local->AdvancedSearch->SearchValue2 = @$filter["y_institVisitada_local"];
        $this->institVisitada_local->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitada_local"];
        $this->institVisitada_local->AdvancedSearch->save();

        // Field instit_Ministrante
        $this->instit_Ministrante->AdvancedSearch->SearchValue = @$filter["x_instit_Ministrante"];
        $this->instit_Ministrante->AdvancedSearch->SearchOperator = @$filter["z_instit_Ministrante"];
        $this->instit_Ministrante->AdvancedSearch->SearchCondition = @$filter["v_instit_Ministrante"];
        $this->instit_Ministrante->AdvancedSearch->SearchValue2 = @$filter["y_instit_Ministrante"];
        $this->instit_Ministrante->AdvancedSearch->SearchOperator2 = @$filter["w_instit_Ministrante"];
        $this->instit_Ministrante->AdvancedSearch->save();

        // Field institMinistrante_local
        $this->institMinistrante_local->AdvancedSearch->SearchValue = @$filter["x_institMinistrante_local"];
        $this->institMinistrante_local->AdvancedSearch->SearchOperator = @$filter["z_institMinistrante_local"];
        $this->institMinistrante_local->AdvancedSearch->SearchCondition = @$filter["v_institMinistrante_local"];
        $this->institMinistrante_local->AdvancedSearch->SearchValue2 = @$filter["y_institMinistrante_local"];
        $this->institMinistrante_local->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistrante_local"];
        $this->institMinistrante_local->AdvancedSearch->save();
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
        $this->buildSearchSql($where, $this->idGeral, $default, false); // idGeral
        $this->buildSearchSql($where, $this->ano, $default, false); // ano
        $this->buildSearchSql($where, $this->seqAno, $default, false); // seqAno
        $this->buildSearchSql($where, $this->numeroAta, $default, false); // numeroAta
        $this->buildSearchSql($where, $this->pagProcesso, $default, false); // pagProcesso
        $this->buildSearchSql($where, $this->numeroProcesso, $default, false); // numeroProcesso
        $this->buildSearchSql($where, $this->IDnumeroProcessoPai, $default, false); // IDnumeroProcessoPai
        $this->buildSearchSql($where, $this->comissaoPadrao, $default, false); // comissaoPadrao
        $this->buildSearchSql($where, $this->setor, $default, false); // setor
        $this->buildSearchSql($where, $this->nmBenefPF, $default, false); // nmBenefPF
        $this->buildSearchSql($where, $this->nmInstitBenefPF, $default, false); // nmInstitBenefPF
        $this->buildSearchSql($where, $this->nmLocalBenefPF, $default, false); // nmLocalBenefPF
        $this->buildSearchSql($where, $this->nmInstitBenefPJ, $default, false); // nmInstitBenefPJ
        $this->buildSearchSql($where, $this->nmLocalBenefPJ, $default, false); // nmLocalBenefPJ
        $this->buildSearchSql($where, $this->nmSolic, $default, false); // nmSolic
        $this->buildSearchSql($where, $this->nmInstitSolic, $default, false); // nmInstitSolic
        $this->buildSearchSql($where, $this->nmLocalSolic, $default, false); // nmLocalSolic
        $this->buildSearchSql($where, $this->benefDeliberacaoTipo, $default, false); // benefDeliberacaoTipo
        $this->buildSearchSql($where, $this->benefDeliberacaoDescricao, $default, false); // benefDeliberacaoDescricao
        $this->buildSearchSql($where, $this->beneTipo, $default, false); // beneTipo
        $this->buildSearchSql($where, $this->benefBolsaCategoria, $default, false); // benefBolsaCategoria
        $this->buildSearchSql($where, $this->benefBolsaNivel, $default, false); // benefBolsaNivel
        $this->buildSearchSql($where, $this->benefAuxilioCategoria, $default, false); // benefAuxilioCategoria
        $this->buildSearchSql($where, $this->benefAuxilioNomeEvento, $default, false); // benefAuxilioNomeEvento
        $this->buildSearchSql($where, $this->benefQuantidade, $default, false); // benefQuantidade
        $this->buildSearchSql($where, $this->benefValorMensal, $default, false); // benefValorMensal
        $this->buildSearchSql($where, $this->benefComplMensal, $default, false); // benefComplMensal
        $this->buildSearchSql($where, $this->benefDuracao, $default, false); // benefDuracao
        $this->buildSearchSql($where, $this->benefBolsaMoeda, $default, false); // benefBolsaMoeda
        $this->buildSearchSql($where, $this->benefBolsaMontante, $default, false); // benefBolsaMontante
        $this->buildSearchSql($where, $this->benefAuxilioMoeda, $default, false); // benefAuxilioMoeda
        $this->buildSearchSql($where, $this->benefAuxilioMontante, $default, false); // benefAuxilioMontante
        $this->buildSearchSql($where, $this->nmOrient, $default, false); // nmOrient
        $this->buildSearchSql($where, $this->nmInstitOrient, $default, false); // nmInstitOrient
        $this->buildSearchSql($where, $this->nmLocalOrient, $default, false); // nmLocalOrient
        $this->buildSearchSql($where, $this->benefViagemOrigem, $default, false); // benefViagemOrigem
        $this->buildSearchSql($where, $this->benefViagemDestino, $default, false); // benefViagemDestino
        $this->buildSearchSql($where, $this->benefViagemTipoTrecho, $default, false); // benefViagemTipoTrecho
        $this->buildSearchSql($where, $this->benefViagemPassagemMoeda, $default, false); // benefViagemPassagemMoeda
        $this->buildSearchSql($where, $this->benefViagemPassagemValor, $default, false); // benefViagemPassagemValor
        $this->buildSearchSql($where, $this->instit_Visitada, $default, false); // instit_Visitada
        $this->buildSearchSql($where, $this->institVisitada_local, $default, false); // institVisitada_local
        $this->buildSearchSql($where, $this->instit_Ministrante, $default, false); // instit_Ministrante
        $this->buildSearchSql($where, $this->institMinistrante_local, $default, false); // institMinistrante_local

        // Set up search parm
        if (!$default && $where != "" && in_array($this->Command, ["", "reset", "resetall"])) {
            $this->Command = "search";
        }
        if (!$default && $this->Command == "search") {
            $this->idGeral->AdvancedSearch->save(); // idGeral
            $this->ano->AdvancedSearch->save(); // ano
            $this->seqAno->AdvancedSearch->save(); // seqAno
            $this->numeroAta->AdvancedSearch->save(); // numeroAta
            $this->pagProcesso->AdvancedSearch->save(); // pagProcesso
            $this->numeroProcesso->AdvancedSearch->save(); // numeroProcesso
            $this->IDnumeroProcessoPai->AdvancedSearch->save(); // IDnumeroProcessoPai
            $this->comissaoPadrao->AdvancedSearch->save(); // comissaoPadrao
            $this->setor->AdvancedSearch->save(); // setor
            $this->nmBenefPF->AdvancedSearch->save(); // nmBenefPF
            $this->nmInstitBenefPF->AdvancedSearch->save(); // nmInstitBenefPF
            $this->nmLocalBenefPF->AdvancedSearch->save(); // nmLocalBenefPF
            $this->nmInstitBenefPJ->AdvancedSearch->save(); // nmInstitBenefPJ
            $this->nmLocalBenefPJ->AdvancedSearch->save(); // nmLocalBenefPJ
            $this->nmSolic->AdvancedSearch->save(); // nmSolic
            $this->nmInstitSolic->AdvancedSearch->save(); // nmInstitSolic
            $this->nmLocalSolic->AdvancedSearch->save(); // nmLocalSolic
            $this->benefDeliberacaoTipo->AdvancedSearch->save(); // benefDeliberacaoTipo
            $this->benefDeliberacaoDescricao->AdvancedSearch->save(); // benefDeliberacaoDescricao
            $this->beneTipo->AdvancedSearch->save(); // beneTipo
            $this->benefBolsaCategoria->AdvancedSearch->save(); // benefBolsaCategoria
            $this->benefBolsaNivel->AdvancedSearch->save(); // benefBolsaNivel
            $this->benefAuxilioCategoria->AdvancedSearch->save(); // benefAuxilioCategoria
            $this->benefAuxilioNomeEvento->AdvancedSearch->save(); // benefAuxilioNomeEvento
            $this->benefQuantidade->AdvancedSearch->save(); // benefQuantidade
            $this->benefValorMensal->AdvancedSearch->save(); // benefValorMensal
            $this->benefComplMensal->AdvancedSearch->save(); // benefComplMensal
            $this->benefDuracao->AdvancedSearch->save(); // benefDuracao
            $this->benefBolsaMoeda->AdvancedSearch->save(); // benefBolsaMoeda
            $this->benefBolsaMontante->AdvancedSearch->save(); // benefBolsaMontante
            $this->benefAuxilioMoeda->AdvancedSearch->save(); // benefAuxilioMoeda
            $this->benefAuxilioMontante->AdvancedSearch->save(); // benefAuxilioMontante
            $this->nmOrient->AdvancedSearch->save(); // nmOrient
            $this->nmInstitOrient->AdvancedSearch->save(); // nmInstitOrient
            $this->nmLocalOrient->AdvancedSearch->save(); // nmLocalOrient
            $this->benefViagemOrigem->AdvancedSearch->save(); // benefViagemOrigem
            $this->benefViagemDestino->AdvancedSearch->save(); // benefViagemDestino
            $this->benefViagemTipoTrecho->AdvancedSearch->save(); // benefViagemTipoTrecho
            $this->benefViagemPassagemMoeda->AdvancedSearch->save(); // benefViagemPassagemMoeda
            $this->benefViagemPassagemValor->AdvancedSearch->save(); // benefViagemPassagemValor
            $this->instit_Visitada->AdvancedSearch->save(); // instit_Visitada
            $this->institVisitada_local->AdvancedSearch->save(); // institVisitada_local
            $this->instit_Ministrante->AdvancedSearch->save(); // instit_Ministrante
            $this->institMinistrante_local->AdvancedSearch->save(); // institMinistrante_local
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
        $searchFlds[] = &$this->numeroProcesso;
        $searchFlds[] = &$this->comissaoPadrao;
        $searchFlds[] = &$this->setor;
        $searchFlds[] = &$this->nmBenefPF;
        $searchFlds[] = &$this->nmInstitBenefPF;
        $searchFlds[] = &$this->nmLocalBenefPF;
        $searchFlds[] = &$this->nmInstitBenefPJ;
        $searchFlds[] = &$this->nmLocalBenefPJ;
        $searchFlds[] = &$this->nmSolic;
        $searchFlds[] = &$this->nmInstitSolic;
        $searchFlds[] = &$this->nmLocalSolic;
        $searchFlds[] = &$this->benefDeliberacaoTipo;
        $searchFlds[] = &$this->benefDeliberacaoDescricao;
        $searchFlds[] = &$this->beneTipo;
        $searchFlds[] = &$this->benefBolsaCategoria;
        $searchFlds[] = &$this->benefBolsaNivel;
        $searchFlds[] = &$this->benefAuxilioCategoria;
        $searchFlds[] = &$this->benefAuxilioNomeEvento;
        $searchFlds[] = &$this->benefBolsaMoeda;
        $searchFlds[] = &$this->benefAuxilioMoeda;
        $searchFlds[] = &$this->nmOrient;
        $searchFlds[] = &$this->nmInstitOrient;
        $searchFlds[] = &$this->nmLocalOrient;
        $searchFlds[] = &$this->benefViagemOrigem;
        $searchFlds[] = &$this->benefViagemDestino;
        $searchFlds[] = &$this->benefViagemTipoTrecho;
        $searchFlds[] = &$this->benefViagemPassagemMoeda;
        $searchFlds[] = &$this->instit_Visitada;
        $searchFlds[] = &$this->institVisitada_local;
        $searchFlds[] = &$this->instit_Ministrante;
        $searchFlds[] = &$this->institMinistrante_local;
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
        if ($this->idGeral->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->ano->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->seqAno->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->numeroAta->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->pagProcesso->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->numeroProcesso->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnumeroProcessoPai->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->comissaoPadrao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->setor->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmBenefPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmInstitBenefPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmLocalBenefPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmInstitBenefPJ->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmLocalBenefPJ->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmInstitSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmLocalSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefDeliberacaoTipo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefDeliberacaoDescricao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->beneTipo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefBolsaCategoria->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefBolsaNivel->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefAuxilioCategoria->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefAuxilioNomeEvento->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefQuantidade->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefValorMensal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefComplMensal->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefDuracao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefBolsaMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefBolsaMontante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefAuxilioMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefAuxilioMontante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmInstitOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->nmLocalOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemOrigem->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemDestino->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemTipoTrecho->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemPassagemMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemPassagemValor->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->instit_Visitada->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->institVisitada_local->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->instit_Ministrante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->institMinistrante_local->AdvancedSearch->issetSession()) {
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
        $this->idGeral->AdvancedSearch->unsetSession();
        $this->ano->AdvancedSearch->unsetSession();
        $this->seqAno->AdvancedSearch->unsetSession();
        $this->numeroAta->AdvancedSearch->unsetSession();
        $this->pagProcesso->AdvancedSearch->unsetSession();
        $this->numeroProcesso->AdvancedSearch->unsetSession();
        $this->IDnumeroProcessoPai->AdvancedSearch->unsetSession();
        $this->comissaoPadrao->AdvancedSearch->unsetSession();
        $this->setor->AdvancedSearch->unsetSession();
        $this->nmBenefPF->AdvancedSearch->unsetSession();
        $this->nmInstitBenefPF->AdvancedSearch->unsetSession();
        $this->nmLocalBenefPF->AdvancedSearch->unsetSession();
        $this->nmInstitBenefPJ->AdvancedSearch->unsetSession();
        $this->nmLocalBenefPJ->AdvancedSearch->unsetSession();
        $this->nmSolic->AdvancedSearch->unsetSession();
        $this->nmInstitSolic->AdvancedSearch->unsetSession();
        $this->nmLocalSolic->AdvancedSearch->unsetSession();
        $this->benefDeliberacaoTipo->AdvancedSearch->unsetSession();
        $this->benefDeliberacaoDescricao->AdvancedSearch->unsetSession();
        $this->beneTipo->AdvancedSearch->unsetSession();
        $this->benefBolsaCategoria->AdvancedSearch->unsetSession();
        $this->benefBolsaNivel->AdvancedSearch->unsetSession();
        $this->benefAuxilioCategoria->AdvancedSearch->unsetSession();
        $this->benefAuxilioNomeEvento->AdvancedSearch->unsetSession();
        $this->benefQuantidade->AdvancedSearch->unsetSession();
        $this->benefValorMensal->AdvancedSearch->unsetSession();
        $this->benefComplMensal->AdvancedSearch->unsetSession();
        $this->benefDuracao->AdvancedSearch->unsetSession();
        $this->benefBolsaMoeda->AdvancedSearch->unsetSession();
        $this->benefBolsaMontante->AdvancedSearch->unsetSession();
        $this->benefAuxilioMoeda->AdvancedSearch->unsetSession();
        $this->benefAuxilioMontante->AdvancedSearch->unsetSession();
        $this->nmOrient->AdvancedSearch->unsetSession();
        $this->nmInstitOrient->AdvancedSearch->unsetSession();
        $this->nmLocalOrient->AdvancedSearch->unsetSession();
        $this->benefViagemOrigem->AdvancedSearch->unsetSession();
        $this->benefViagemDestino->AdvancedSearch->unsetSession();
        $this->benefViagemTipoTrecho->AdvancedSearch->unsetSession();
        $this->benefViagemPassagemMoeda->AdvancedSearch->unsetSession();
        $this->benefViagemPassagemValor->AdvancedSearch->unsetSession();
        $this->instit_Visitada->AdvancedSearch->unsetSession();
        $this->institVisitada_local->AdvancedSearch->unsetSession();
        $this->instit_Ministrante->AdvancedSearch->unsetSession();
        $this->institMinistrante_local->AdvancedSearch->unsetSession();
    }

    // Restore all search parameters
    protected function restoreSearchParms()
    {
        $this->RestoreSearch = true;

        // Restore basic search values
        $this->BasicSearch->load();

        // Restore advanced search values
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
            $this->updateSort($this->idGeral); // idGeral
            $this->updateSort($this->ano); // ano
            $this->updateSort($this->seqAno); // seqAno
            $this->updateSort($this->numeroAta); // numeroAta
            $this->updateSort($this->pagProcesso); // pagProcesso
            $this->updateSort($this->numeroProcesso); // numeroProcesso
            $this->updateSort($this->IDnumeroProcessoPai); // IDnumeroProcessoPai
            $this->updateSort($this->comissaoPadrao); // comissaoPadrao
            $this->updateSort($this->setor); // setor
            $this->updateSort($this->nmBenefPF); // nmBenefPF
            $this->updateSort($this->nmLocalBenefPF); // nmLocalBenefPF
            $this->updateSort($this->nmLocalBenefPJ); // nmLocalBenefPJ
            $this->updateSort($this->nmSolic); // nmSolic
            $this->updateSort($this->nmLocalSolic); // nmLocalSolic
            $this->updateSort($this->benefDeliberacaoTipo); // benefDeliberacaoTipo
            $this->updateSort($this->benefDeliberacaoDescricao); // benefDeliberacaoDescricao
            $this->updateSort($this->beneTipo); // beneTipo
            $this->updateSort($this->benefBolsaCategoria); // benefBolsaCategoria
            $this->updateSort($this->benefBolsaNivel); // benefBolsaNivel
            $this->updateSort($this->benefAuxilioCategoria); // benefAuxilioCategoria
            $this->updateSort($this->benefAuxilioNomeEvento); // benefAuxilioNomeEvento
            $this->updateSort($this->benefQuantidade); // benefQuantidade
            $this->updateSort($this->benefValorMensal); // benefValorMensal
            $this->updateSort($this->benefComplMensal); // benefComplMensal
            $this->updateSort($this->benefDuracao); // benefDuracao
            $this->updateSort($this->benefBolsaMoeda); // benefBolsaMoeda
            $this->updateSort($this->benefBolsaMontante); // benefBolsaMontante
            $this->updateSort($this->benefAuxilioMoeda); // benefAuxilioMoeda
            $this->updateSort($this->benefAuxilioMontante); // benefAuxilioMontante
            $this->updateSort($this->nmOrient); // nmOrient
            $this->updateSort($this->nmLocalOrient); // nmLocalOrient
            $this->updateSort($this->benefViagemOrigem); // benefViagemOrigem
            $this->updateSort($this->benefViagemDestino); // benefViagemDestino
            $this->updateSort($this->benefViagemTipoTrecho); // benefViagemTipoTrecho
            $this->updateSort($this->benefViagemPassagemMoeda); // benefViagemPassagemMoeda
            $this->updateSort($this->benefViagemPassagemValor); // benefViagemPassagemValor
            $this->updateSort($this->institVisitada_local); // institVisitada_local
            $this->updateSort($this->institMinistrante_local); // institMinistrante_local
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
                $this->idGeral->setSort("");
                $this->ano->setSort("");
                $this->seqAno->setSort("");
                $this->numeroAta->setSort("");
                $this->pagProcesso->setSort("");
                $this->numeroProcesso->setSort("");
                $this->IDnumeroProcessoPai->setSort("");
                $this->comissaoPadrao->setSort("");
                $this->setor->setSort("");
                $this->nmBenefPF->setSort("");
                $this->nmInstitBenefPF->setSort("");
                $this->nmLocalBenefPF->setSort("");
                $this->nmInstitBenefPJ->setSort("");
                $this->nmLocalBenefPJ->setSort("");
                $this->nmSolic->setSort("");
                $this->nmInstitSolic->setSort("");
                $this->nmLocalSolic->setSort("");
                $this->benefDeliberacaoTipo->setSort("");
                $this->benefDeliberacaoDescricao->setSort("");
                $this->beneTipo->setSort("");
                $this->benefBolsaCategoria->setSort("");
                $this->benefBolsaNivel->setSort("");
                $this->benefAuxilioCategoria->setSort("");
                $this->benefAuxilioNomeEvento->setSort("");
                $this->benefQuantidade->setSort("");
                $this->benefValorMensal->setSort("");
                $this->benefComplMensal->setSort("");
                $this->benefDuracao->setSort("");
                $this->benefBolsaMoeda->setSort("");
                $this->benefBolsaMontante->setSort("");
                $this->benefAuxilioMoeda->setSort("");
                $this->benefAuxilioMontante->setSort("");
                $this->nmOrient->setSort("");
                $this->nmInstitOrient->setSort("");
                $this->nmLocalOrient->setSort("");
                $this->benefViagemOrigem->setSort("");
                $this->benefViagemDestino->setSort("");
                $this->benefViagemTipoTrecho->setSort("");
                $this->benefViagemPassagemMoeda->setSort("");
                $this->benefViagemPassagemValor->setSort("");
                $this->instit_Visitada->setSort("");
                $this->institVisitada_local->setSort("");
                $this->instit_Ministrante->setSort("");
                $this->institMinistrante_local->setSort("");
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
                    $link = "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_be_v_beneficio_semidlist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button></li>";
                    if ($link != "") {
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_be_v_beneficio_semidlist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button>";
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
        $opt->Body = "<div class=\"form-check\"><input type=\"checkbox\" id=\"key_m_" . $this->RowCount . "\" name=\"key_m[]\" class=\"form-check-input ew-multi-select\" value=\"" . HtmlEncode($this->idGeral->CurrentValue) . "\" data-ew-action=\"select-key\"></div>";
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
            $option->add("idGeral", $this->createColumnOption("idGeral"));
            $option->add("ano", $this->createColumnOption("ano"));
            $option->add("seqAno", $this->createColumnOption("seqAno"));
            $option->add("numeroAta", $this->createColumnOption("numeroAta"));
            $option->add("pagProcesso", $this->createColumnOption("pagProcesso"));
            $option->add("numeroProcesso", $this->createColumnOption("numeroProcesso"));
            $option->add("IDnumeroProcessoPai", $this->createColumnOption("IDnumeroProcessoPai"));
            $option->add("comissaoPadrao", $this->createColumnOption("comissaoPadrao"));
            $option->add("setor", $this->createColumnOption("setor"));
            $option->add("nmBenefPF", $this->createColumnOption("nmBenefPF"));
            $option->add("nmLocalBenefPF", $this->createColumnOption("nmLocalBenefPF"));
            $option->add("nmLocalBenefPJ", $this->createColumnOption("nmLocalBenefPJ"));
            $option->add("nmSolic", $this->createColumnOption("nmSolic"));
            $option->add("nmLocalSolic", $this->createColumnOption("nmLocalSolic"));
            $option->add("benefDeliberacaoTipo", $this->createColumnOption("benefDeliberacaoTipo"));
            $option->add("benefDeliberacaoDescricao", $this->createColumnOption("benefDeliberacaoDescricao"));
            $option->add("beneTipo", $this->createColumnOption("beneTipo"));
            $option->add("benefBolsaCategoria", $this->createColumnOption("benefBolsaCategoria"));
            $option->add("benefBolsaNivel", $this->createColumnOption("benefBolsaNivel"));
            $option->add("benefAuxilioCategoria", $this->createColumnOption("benefAuxilioCategoria"));
            $option->add("benefAuxilioNomeEvento", $this->createColumnOption("benefAuxilioNomeEvento"));
            $option->add("benefQuantidade", $this->createColumnOption("benefQuantidade"));
            $option->add("benefValorMensal", $this->createColumnOption("benefValorMensal"));
            $option->add("benefComplMensal", $this->createColumnOption("benefComplMensal"));
            $option->add("benefDuracao", $this->createColumnOption("benefDuracao"));
            $option->add("benefBolsaMoeda", $this->createColumnOption("benefBolsaMoeda"));
            $option->add("benefBolsaMontante", $this->createColumnOption("benefBolsaMontante"));
            $option->add("benefAuxilioMoeda", $this->createColumnOption("benefAuxilioMoeda"));
            $option->add("benefAuxilioMontante", $this->createColumnOption("benefAuxilioMontante"));
            $option->add("nmOrient", $this->createColumnOption("nmOrient"));
            $option->add("nmLocalOrient", $this->createColumnOption("nmLocalOrient"));
            $option->add("benefViagemOrigem", $this->createColumnOption("benefViagemOrigem"));
            $option->add("benefViagemDestino", $this->createColumnOption("benefViagemDestino"));
            $option->add("benefViagemTipoTrecho", $this->createColumnOption("benefViagemTipoTrecho"));
            $option->add("benefViagemPassagemMoeda", $this->createColumnOption("benefViagemPassagemMoeda"));
            $option->add("benefViagemPassagemValor", $this->createColumnOption("benefViagemPassagemValor"));
            $option->add("institVisitada_local", $this->createColumnOption("institVisitada_local"));
            $option->add("institMinistrante_local", $this->createColumnOption("institMinistrante_local"));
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
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fp_be_v_beneficio_semidsrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fp_be_v_beneficio_semidsrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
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
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fp_be_v_beneficio_semidlist"' . $listaction->toDataAttrs() . '>' . $icon . '</button>';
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

        // idGeral
        if ($this->idGeral->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->idGeral->AdvancedSearch->SearchValue != "" || $this->idGeral->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // ano
        if ($this->ano->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->ano->AdvancedSearch->SearchValue != "" || $this->ano->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // seqAno
        if ($this->seqAno->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->seqAno->AdvancedSearch->SearchValue != "" || $this->seqAno->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // numeroAta
        if ($this->numeroAta->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->numeroAta->AdvancedSearch->SearchValue != "" || $this->numeroAta->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // pagProcesso
        if ($this->pagProcesso->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->pagProcesso->AdvancedSearch->SearchValue != "" || $this->pagProcesso->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // numeroProcesso
        if ($this->numeroProcesso->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->numeroProcesso->AdvancedSearch->SearchValue != "" || $this->numeroProcesso->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDnumeroProcessoPai
        if ($this->IDnumeroProcessoPai->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue != "" || $this->IDnumeroProcessoPai->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // comissaoPadrao
        if ($this->comissaoPadrao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->comissaoPadrao->AdvancedSearch->SearchValue != "" || $this->comissaoPadrao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // setor
        if ($this->setor->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->setor->AdvancedSearch->SearchValue != "" || $this->setor->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmBenefPF
        if ($this->nmBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmBenefPF->AdvancedSearch->SearchValue != "" || $this->nmBenefPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmInstitBenefPF
        if ($this->nmInstitBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmInstitBenefPF->AdvancedSearch->SearchValue != "" || $this->nmInstitBenefPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmLocalBenefPF
        if ($this->nmLocalBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmLocalBenefPF->AdvancedSearch->SearchValue != "" || $this->nmLocalBenefPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmInstitBenefPJ
        if ($this->nmInstitBenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmInstitBenefPJ->AdvancedSearch->SearchValue != "" || $this->nmInstitBenefPJ->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmLocalBenefPJ
        if ($this->nmLocalBenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmLocalBenefPJ->AdvancedSearch->SearchValue != "" || $this->nmLocalBenefPJ->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmSolic
        if ($this->nmSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmSolic->AdvancedSearch->SearchValue != "" || $this->nmSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmInstitSolic
        if ($this->nmInstitSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmInstitSolic->AdvancedSearch->SearchValue != "" || $this->nmInstitSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmLocalSolic
        if ($this->nmLocalSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmLocalSolic->AdvancedSearch->SearchValue != "" || $this->nmLocalSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefDeliberacaoTipo
        if ($this->benefDeliberacaoTipo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefDeliberacaoTipo->AdvancedSearch->SearchValue != "" || $this->benefDeliberacaoTipo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefDeliberacaoDescricao
        if ($this->benefDeliberacaoDescricao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue != "" || $this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // beneTipo
        if ($this->beneTipo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->beneTipo->AdvancedSearch->SearchValue != "" || $this->beneTipo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefBolsaCategoria
        if ($this->benefBolsaCategoria->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefBolsaCategoria->AdvancedSearch->SearchValue != "" || $this->benefBolsaCategoria->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefBolsaNivel
        if ($this->benefBolsaNivel->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefBolsaNivel->AdvancedSearch->SearchValue != "" || $this->benefBolsaNivel->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefAuxilioCategoria
        if ($this->benefAuxilioCategoria->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefAuxilioCategoria->AdvancedSearch->SearchValue != "" || $this->benefAuxilioCategoria->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefAuxilioNomeEvento
        if ($this->benefAuxilioNomeEvento->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue != "" || $this->benefAuxilioNomeEvento->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefQuantidade
        if ($this->benefQuantidade->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefQuantidade->AdvancedSearch->SearchValue != "" || $this->benefQuantidade->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefValorMensal
        if ($this->benefValorMensal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefValorMensal->AdvancedSearch->SearchValue != "" || $this->benefValorMensal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefComplMensal
        if ($this->benefComplMensal->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefComplMensal->AdvancedSearch->SearchValue != "" || $this->benefComplMensal->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefDuracao
        if ($this->benefDuracao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefDuracao->AdvancedSearch->SearchValue != "" || $this->benefDuracao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefBolsaMoeda
        if ($this->benefBolsaMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefBolsaMoeda->AdvancedSearch->SearchValue != "" || $this->benefBolsaMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefBolsaMontante
        if ($this->benefBolsaMontante->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefBolsaMontante->AdvancedSearch->SearchValue != "" || $this->benefBolsaMontante->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefAuxilioMoeda
        if ($this->benefAuxilioMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefAuxilioMoeda->AdvancedSearch->SearchValue != "" || $this->benefAuxilioMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefAuxilioMontante
        if ($this->benefAuxilioMontante->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefAuxilioMontante->AdvancedSearch->SearchValue != "" || $this->benefAuxilioMontante->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmOrient
        if ($this->nmOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmOrient->AdvancedSearch->SearchValue != "" || $this->nmOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmInstitOrient
        if ($this->nmInstitOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmInstitOrient->AdvancedSearch->SearchValue != "" || $this->nmInstitOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // nmLocalOrient
        if ($this->nmLocalOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->nmLocalOrient->AdvancedSearch->SearchValue != "" || $this->nmLocalOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefViagemOrigem
        if ($this->benefViagemOrigem->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefViagemOrigem->AdvancedSearch->SearchValue != "" || $this->benefViagemOrigem->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefViagemDestino
        if ($this->benefViagemDestino->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefViagemDestino->AdvancedSearch->SearchValue != "" || $this->benefViagemDestino->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefViagemTipoTrecho
        if ($this->benefViagemTipoTrecho->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefViagemTipoTrecho->AdvancedSearch->SearchValue != "" || $this->benefViagemTipoTrecho->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefViagemPassagemMoeda
        if ($this->benefViagemPassagemMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue != "" || $this->benefViagemPassagemMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // benefViagemPassagemValor
        if ($this->benefViagemPassagemValor->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->benefViagemPassagemValor->AdvancedSearch->SearchValue != "" || $this->benefViagemPassagemValor->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // instit_Visitada
        if ($this->instit_Visitada->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->instit_Visitada->AdvancedSearch->SearchValue != "" || $this->instit_Visitada->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // institVisitada_local
        if ($this->institVisitada_local->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->institVisitada_local->AdvancedSearch->SearchValue != "" || $this->institVisitada_local->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // instit_Ministrante
        if ($this->instit_Ministrante->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->instit_Ministrante->AdvancedSearch->SearchValue != "" || $this->instit_Ministrante->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // institMinistrante_local
        if ($this->institMinistrante_local->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->institMinistrante_local->AdvancedSearch->SearchValue != "" || $this->institMinistrante_local->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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
        $this->idGeral->setDbValue($row['idGeral']);
        $this->ano->setDbValue($row['ano']);
        $this->seqAno->setDbValue($row['seqAno']);
        $this->numeroAta->setDbValue($row['numeroAta']);
        $this->pagProcesso->setDbValue($row['pagProcesso']);
        $this->numeroProcesso->setDbValue($row['numeroProcesso']);
        $this->IDnumeroProcessoPai->setDbValue($row['IDnumeroProcessoPai']);
        $this->comissaoPadrao->setDbValue($row['comissaoPadrao']);
        $this->setor->setDbValue($row['setor']);
        $this->nmBenefPF->setDbValue($row['nmBenefPF']);
        $this->nmInstitBenefPF->setDbValue($row['nmInstitBenefPF']);
        $this->nmLocalBenefPF->setDbValue($row['nmLocalBenefPF']);
        $this->nmInstitBenefPJ->setDbValue($row['nmInstitBenefPJ']);
        $this->nmLocalBenefPJ->setDbValue($row['nmLocalBenefPJ']);
        $this->nmSolic->setDbValue($row['nmSolic']);
        $this->nmInstitSolic->setDbValue($row['nmInstitSolic']);
        $this->nmLocalSolic->setDbValue($row['nmLocalSolic']);
        $this->benefDeliberacaoTipo->setDbValue($row['benefDeliberacaoTipo']);
        $this->benefDeliberacaoDescricao->setDbValue($row['benefDeliberacaoDescricao']);
        $this->beneTipo->setDbValue($row['beneTipo']);
        $this->benefBolsaCategoria->setDbValue($row['benefBolsaCategoria']);
        $this->benefBolsaNivel->setDbValue($row['benefBolsaNivel']);
        $this->benefAuxilioCategoria->setDbValue($row['benefAuxilioCategoria']);
        $this->benefAuxilioNomeEvento->setDbValue($row['benefAuxilioNomeEvento']);
        $this->benefQuantidade->setDbValue($row['benefQuantidade']);
        $this->benefValorMensal->setDbValue($row['benefValorMensal']);
        $this->benefComplMensal->setDbValue($row['benefComplMensal']);
        $this->benefDuracao->setDbValue($row['benefDuracao']);
        $this->benefBolsaMoeda->setDbValue($row['benefBolsaMoeda']);
        $this->benefBolsaMontante->setDbValue($row['benefBolsaMontante']);
        $this->benefAuxilioMoeda->setDbValue($row['benefAuxilioMoeda']);
        $this->benefAuxilioMontante->setDbValue($row['benefAuxilioMontante']);
        $this->nmOrient->setDbValue($row['nmOrient']);
        $this->nmInstitOrient->setDbValue($row['nmInstitOrient']);
        $this->nmLocalOrient->setDbValue($row['nmLocalOrient']);
        $this->benefViagemOrigem->setDbValue($row['benefViagemOrigem']);
        $this->benefViagemDestino->setDbValue($row['benefViagemDestino']);
        $this->benefViagemTipoTrecho->setDbValue($row['benefViagemTipoTrecho']);
        $this->benefViagemPassagemMoeda->setDbValue($row['benefViagemPassagemMoeda']);
        $this->benefViagemPassagemValor->setDbValue($row['benefViagemPassagemValor']);
        $this->instit_Visitada->setDbValue($row['instit_Visitada']);
        $this->institVisitada_local->setDbValue($row['institVisitada_local']);
        $this->instit_Ministrante->setDbValue($row['instit_Ministrante']);
        $this->institMinistrante_local->setDbValue($row['institMinistrante_local']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idGeral'] = $this->idGeral->DefaultValue;
        $row['ano'] = $this->ano->DefaultValue;
        $row['seqAno'] = $this->seqAno->DefaultValue;
        $row['numeroAta'] = $this->numeroAta->DefaultValue;
        $row['pagProcesso'] = $this->pagProcesso->DefaultValue;
        $row['numeroProcesso'] = $this->numeroProcesso->DefaultValue;
        $row['IDnumeroProcessoPai'] = $this->IDnumeroProcessoPai->DefaultValue;
        $row['comissaoPadrao'] = $this->comissaoPadrao->DefaultValue;
        $row['setor'] = $this->setor->DefaultValue;
        $row['nmBenefPF'] = $this->nmBenefPF->DefaultValue;
        $row['nmInstitBenefPF'] = $this->nmInstitBenefPF->DefaultValue;
        $row['nmLocalBenefPF'] = $this->nmLocalBenefPF->DefaultValue;
        $row['nmInstitBenefPJ'] = $this->nmInstitBenefPJ->DefaultValue;
        $row['nmLocalBenefPJ'] = $this->nmLocalBenefPJ->DefaultValue;
        $row['nmSolic'] = $this->nmSolic->DefaultValue;
        $row['nmInstitSolic'] = $this->nmInstitSolic->DefaultValue;
        $row['nmLocalSolic'] = $this->nmLocalSolic->DefaultValue;
        $row['benefDeliberacaoTipo'] = $this->benefDeliberacaoTipo->DefaultValue;
        $row['benefDeliberacaoDescricao'] = $this->benefDeliberacaoDescricao->DefaultValue;
        $row['beneTipo'] = $this->beneTipo->DefaultValue;
        $row['benefBolsaCategoria'] = $this->benefBolsaCategoria->DefaultValue;
        $row['benefBolsaNivel'] = $this->benefBolsaNivel->DefaultValue;
        $row['benefAuxilioCategoria'] = $this->benefAuxilioCategoria->DefaultValue;
        $row['benefAuxilioNomeEvento'] = $this->benefAuxilioNomeEvento->DefaultValue;
        $row['benefQuantidade'] = $this->benefQuantidade->DefaultValue;
        $row['benefValorMensal'] = $this->benefValorMensal->DefaultValue;
        $row['benefComplMensal'] = $this->benefComplMensal->DefaultValue;
        $row['benefDuracao'] = $this->benefDuracao->DefaultValue;
        $row['benefBolsaMoeda'] = $this->benefBolsaMoeda->DefaultValue;
        $row['benefBolsaMontante'] = $this->benefBolsaMontante->DefaultValue;
        $row['benefAuxilioMoeda'] = $this->benefAuxilioMoeda->DefaultValue;
        $row['benefAuxilioMontante'] = $this->benefAuxilioMontante->DefaultValue;
        $row['nmOrient'] = $this->nmOrient->DefaultValue;
        $row['nmInstitOrient'] = $this->nmInstitOrient->DefaultValue;
        $row['nmLocalOrient'] = $this->nmLocalOrient->DefaultValue;
        $row['benefViagemOrigem'] = $this->benefViagemOrigem->DefaultValue;
        $row['benefViagemDestino'] = $this->benefViagemDestino->DefaultValue;
        $row['benefViagemTipoTrecho'] = $this->benefViagemTipoTrecho->DefaultValue;
        $row['benefViagemPassagemMoeda'] = $this->benefViagemPassagemMoeda->DefaultValue;
        $row['benefViagemPassagemValor'] = $this->benefViagemPassagemValor->DefaultValue;
        $row['instit_Visitada'] = $this->instit_Visitada->DefaultValue;
        $row['institVisitada_local'] = $this->institVisitada_local->DefaultValue;
        $row['instit_Ministrante'] = $this->instit_Ministrante->DefaultValue;
        $row['institMinistrante_local'] = $this->institMinistrante_local->DefaultValue;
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

        // idGeral

        // ano

        // seqAno

        // numeroAta

        // pagProcesso

        // numeroProcesso

        // IDnumeroProcessoPai

        // comissaoPadrao

        // setor

        // nmBenefPF

        // nmInstitBenefPF

        // nmLocalBenefPF

        // nmInstitBenefPJ

        // nmLocalBenefPJ

        // nmSolic

        // nmInstitSolic

        // nmLocalSolic

        // benefDeliberacaoTipo

        // benefDeliberacaoDescricao

        // beneTipo

        // benefBolsaCategoria

        // benefBolsaNivel

        // benefAuxilioCategoria

        // benefAuxilioNomeEvento

        // benefQuantidade

        // benefValorMensal

        // benefComplMensal

        // benefDuracao

        // benefBolsaMoeda

        // benefBolsaMontante

        // benefAuxilioMoeda

        // benefAuxilioMontante

        // nmOrient

        // nmInstitOrient

        // nmLocalOrient

        // benefViagemOrigem

        // benefViagemDestino

        // benefViagemTipoTrecho

        // benefViagemPassagemMoeda

        // benefViagemPassagemValor

        // instit_Visitada

        // institVisitada_local

        // instit_Ministrante

        // institMinistrante_local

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

            // nmLocalBenefPF
            $this->nmLocalBenefPF->ViewValue = $this->nmLocalBenefPF->CurrentValue;
            $this->nmLocalBenefPF->ViewCustomAttributes = "";

            // nmLocalBenefPJ
            $this->nmLocalBenefPJ->ViewValue = $this->nmLocalBenefPJ->CurrentValue;
            $this->nmLocalBenefPJ->ViewCustomAttributes = "";

            // nmSolic
            $this->nmSolic->ViewValue = $this->nmSolic->CurrentValue;
            $this->nmSolic->ViewCustomAttributes = "";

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

            // institVisitada_local
            $this->institVisitada_local->ViewValue = $this->institVisitada_local->CurrentValue;
            $this->institVisitada_local->ViewCustomAttributes = "";

            // institMinistrante_local
            $this->institMinistrante_local->ViewValue = $this->institMinistrante_local->CurrentValue;
            $this->institMinistrante_local->ViewCustomAttributes = "";

            // idGeral
            $this->idGeral->LinkCustomAttributes = "";
            $this->idGeral->HrefValue = "";
            $this->idGeral->TooltipValue = "";
            if (!$this->isExport()) {
                $this->idGeral->ViewValue = $this->highlightValue($this->idGeral);
            }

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
            if (!$this->isExport()) {
                $this->numeroAta->ViewValue = $this->highlightValue($this->numeroAta);
            }

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";
            $this->pagProcesso->TooltipValue = "";

            // numeroProcesso
            $this->numeroProcesso->LinkCustomAttributes = "";
            $this->numeroProcesso->HrefValue = "";
            $this->numeroProcesso->TooltipValue = "";
            if (!$this->isExport()) {
                $this->numeroProcesso->ViewValue = $this->highlightValue($this->numeroProcesso);
            }

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
            $this->IDnumeroProcessoPai->HrefValue = "";
            $this->IDnumeroProcessoPai->TooltipValue = "";

            // comissaoPadrao
            $this->comissaoPadrao->LinkCustomAttributes = "";
            $this->comissaoPadrao->HrefValue = "";
            $this->comissaoPadrao->TooltipValue = "";
            if (!$this->isExport()) {
                $this->comissaoPadrao->ViewValue = $this->highlightValue($this->comissaoPadrao);
            }

            // setor
            $this->setor->LinkCustomAttributes = "";
            $this->setor->HrefValue = "";
            $this->setor->TooltipValue = "";
            if (!$this->isExport()) {
                $this->setor->ViewValue = $this->highlightValue($this->setor);
            }

            // nmBenefPF
            $this->nmBenefPF->LinkCustomAttributes = "";
            $this->nmBenefPF->HrefValue = "";
            $this->nmBenefPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmBenefPF->ViewValue = $this->highlightValue($this->nmBenefPF);
            }

            // nmLocalBenefPF
            $this->nmLocalBenefPF->LinkCustomAttributes = "";
            $this->nmLocalBenefPF->HrefValue = "";
            $this->nmLocalBenefPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmLocalBenefPF->ViewValue = $this->highlightValue($this->nmLocalBenefPF);
            }

            // nmLocalBenefPJ
            $this->nmLocalBenefPJ->LinkCustomAttributes = "";
            $this->nmLocalBenefPJ->HrefValue = "";
            $this->nmLocalBenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmLocalBenefPJ->ViewValue = $this->highlightValue($this->nmLocalBenefPJ);
            }

            // nmSolic
            $this->nmSolic->LinkCustomAttributes = "";
            $this->nmSolic->HrefValue = "";
            $this->nmSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmSolic->ViewValue = $this->highlightValue($this->nmSolic);
            }

            // nmLocalSolic
            $this->nmLocalSolic->LinkCustomAttributes = "";
            $this->nmLocalSolic->HrefValue = "";
            $this->nmLocalSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmLocalSolic->ViewValue = $this->highlightValue($this->nmLocalSolic);
            }

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->benefDeliberacaoTipo->HrefValue = "";
            $this->benefDeliberacaoTipo->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefDeliberacaoTipo->ViewValue = $this->highlightValue($this->benefDeliberacaoTipo);
            }

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";
            $this->benefDeliberacaoDescricao->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefDeliberacaoDescricao->ViewValue = $this->highlightValue($this->benefDeliberacaoDescricao);
            }

            // beneTipo
            $this->beneTipo->LinkCustomAttributes = "";
            $this->beneTipo->HrefValue = "";
            $this->beneTipo->TooltipValue = "";
            if (!$this->isExport()) {
                $this->beneTipo->ViewValue = $this->highlightValue($this->beneTipo);
            }

            // benefBolsaCategoria
            $this->benefBolsaCategoria->LinkCustomAttributes = "";
            $this->benefBolsaCategoria->HrefValue = "";
            $this->benefBolsaCategoria->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefBolsaCategoria->ViewValue = $this->highlightValue($this->benefBolsaCategoria);
            }

            // benefBolsaNivel
            $this->benefBolsaNivel->LinkCustomAttributes = "";
            $this->benefBolsaNivel->HrefValue = "";
            $this->benefBolsaNivel->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefBolsaNivel->ViewValue = $this->highlightValue($this->benefBolsaNivel);
            }

            // benefAuxilioCategoria
            $this->benefAuxilioCategoria->LinkCustomAttributes = "";
            $this->benefAuxilioCategoria->HrefValue = "";
            $this->benefAuxilioCategoria->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefAuxilioCategoria->ViewValue = $this->highlightValue($this->benefAuxilioCategoria);
            }

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->LinkCustomAttributes = "";
            $this->benefAuxilioNomeEvento->HrefValue = "";
            $this->benefAuxilioNomeEvento->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefAuxilioNomeEvento->ViewValue = $this->highlightValue($this->benefAuxilioNomeEvento);
            }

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
            if (!$this->isExport()) {
                $this->benefBolsaMoeda->ViewValue = $this->highlightValue($this->benefBolsaMoeda);
            }

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";
            $this->benefBolsaMontante->TooltipValue = "";

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->LinkCustomAttributes = "";
            $this->benefAuxilioMoeda->HrefValue = "";
            $this->benefAuxilioMoeda->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefAuxilioMoeda->ViewValue = $this->highlightValue($this->benefAuxilioMoeda);
            }

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";
            $this->benefAuxilioMontante->TooltipValue = "";

            // nmOrient
            $this->nmOrient->LinkCustomAttributes = "";
            $this->nmOrient->HrefValue = "";
            $this->nmOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmOrient->ViewValue = $this->highlightValue($this->nmOrient);
            }

            // nmLocalOrient
            $this->nmLocalOrient->LinkCustomAttributes = "";
            $this->nmLocalOrient->HrefValue = "";
            $this->nmLocalOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nmLocalOrient->ViewValue = $this->highlightValue($this->nmLocalOrient);
            }

            // benefViagemOrigem
            $this->benefViagemOrigem->LinkCustomAttributes = "";
            $this->benefViagemOrigem->HrefValue = "";
            $this->benefViagemOrigem->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemOrigem->ViewValue = $this->highlightValue($this->benefViagemOrigem);
            }

            // benefViagemDestino
            $this->benefViagemDestino->LinkCustomAttributes = "";
            $this->benefViagemDestino->HrefValue = "";
            $this->benefViagemDestino->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestino->ViewValue = $this->highlightValue($this->benefViagemDestino);
            }

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->benefViagemTipoTrecho->HrefValue = "";
            $this->benefViagemTipoTrecho->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemTipoTrecho->ViewValue = $this->highlightValue($this->benefViagemTipoTrecho);
            }

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->benefViagemPassagemMoeda->HrefValue = "";
            $this->benefViagemPassagemMoeda->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemPassagemMoeda->ViewValue = $this->highlightValue($this->benefViagemPassagemMoeda);
            }

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";
            $this->benefViagemPassagemValor->TooltipValue = "";

            // institVisitada_local
            $this->institVisitada_local->LinkCustomAttributes = "";
            $this->institVisitada_local->HrefValue = "";
            $this->institVisitada_local->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitada_local->ViewValue = $this->highlightValue($this->institVisitada_local);
            }

            // institMinistrante_local
            $this->institMinistrante_local->LinkCustomAttributes = "";
            $this->institMinistrante_local->HrefValue = "";
            $this->institMinistrante_local->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistrante_local->ViewValue = $this->highlightValue($this->institMinistrante_local);
            }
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

            // nmLocalBenefPF
            $this->nmLocalBenefPF->setupEditAttributes();
            $this->nmLocalBenefPF->EditCustomAttributes = "";
            if (!$this->nmLocalBenefPF->Raw) {
                $this->nmLocalBenefPF->AdvancedSearch->SearchValue = HtmlDecode($this->nmLocalBenefPF->AdvancedSearch->SearchValue);
            }
            $this->nmLocalBenefPF->EditValue = HtmlEncode($this->nmLocalBenefPF->AdvancedSearch->SearchValue);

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

            // institVisitada_local
            $this->institVisitada_local->setupEditAttributes();
            $this->institVisitada_local->EditCustomAttributes = "";
            if (!$this->institVisitada_local->Raw) {
                $this->institVisitada_local->AdvancedSearch->SearchValue = HtmlDecode($this->institVisitada_local->AdvancedSearch->SearchValue);
            }
            $this->institVisitada_local->EditValue = HtmlEncode($this->institVisitada_local->AdvancedSearch->SearchValue);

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
        if (!CheckInteger($this->pagProcesso->AdvancedSearch->SearchValue)) {
            $this->pagProcesso->addErrorMessage($this->pagProcesso->getErrorMessage(false));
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

    // Get export HTML tag
    protected function getExportTag($type, $custom = false)
    {
        global $Language;
        $pageUrl = $this->pageUrl(false);
        $exportUrl = GetUrl($pageUrl . "export=" . $type . ($custom ? "&amp;custom=1" : ""));
        if (SameText($type, "excel")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_be_v_beneficio_semidlist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_be_v_beneficio_semidlist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_be_v_beneficio_semidlist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_be_v_beneficio_semidlist" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fp_be_v_beneficio_semidsrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
        $item->Visible = true;

        // Show all button
        $item = &$this->SearchOptions->add("showall");
        $item->Body = "<a class=\"btn btn-default ew-show-all\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" href=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        $item->Visible = ($this->SearchWhere != $this->DefaultSearchWhere && $this->SearchWhere != "0=101");

        // Advanced search button
        $item = &$this->SearchOptions->add("advancedsearch");
        $item->Body = "<a class=\"btn btn-default ew-advanced-search\" title=\"" . $Language->phrase("AdvancedSearch") . "\" data-caption=\"" . $Language->phrase("AdvancedSearch") . "\" href=\"pbevbeneficiosemidsearch\">" . $Language->phrase("AdvancedSearchBtn") . "</a>";
        $item->Visible = true;

        // Search highlight button
        $item = &$this->SearchOptions->add("searchhighlight");
        $item->Body = "<a class=\"btn btn-default ew-highlight active\" role=\"button\" title=\"" . $Language->phrase("Highlight") . "\" data-caption=\"" . $Language->phrase("Highlight") . "\" data-ew-action=\"highlight\" data-form=\"fp_be_v_beneficio_semidsrch\" data-name=\"" . $this->highlightName() . "\">" . $Language->phrase("HighlightBtn") . "</a>";
        $item->Visible = ($this->SearchWhere != "" && $this->TotalRecords > 0);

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
