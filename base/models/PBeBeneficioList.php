<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PBeBeneficioList extends PBeBeneficio
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_be_beneficio';

    // Page object name
    public $PageObjName = "PBeBeneficioList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_be_beneficiolist";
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

        // Table object (p_be_beneficio)
        if (!isset($GLOBALS["p_be_beneficio"]) || get_class($GLOBALS["p_be_beneficio"]) == PROJECT_NAMESPACE . "p_be_beneficio") {
            $GLOBALS["p_be_beneficio"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "pbebeneficioadd";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiDeleteUrl = "pbebeneficiodelete";
        $this->MultiUpdateUrl = "pbebeneficioupdate";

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
    public $PageSizes = "10,20,50,-1"; // Page sizes (comma separated)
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
        $this->CurrentAction = Param("action"); // Set up current action

        // Get grid add count
        $gridaddcnt = Get(Config("TABLE_GRID_ADD_ROW_COUNT"), "");
        if (is_numeric($gridaddcnt) && $gridaddcnt > 0) {
            $this->GridAddRowCount = $gridaddcnt;
        }

        // Set up list options
        $this->setupListOptions();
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

        // Setup other options
        $this->setupOtherOptions();

        // Set up custom action (compatible with old version)
        foreach ($this->CustomActions as $name => $action) {
            $this->ListActions->add($name, $action);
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
        $filterList = Concat($filterList, $this->idGeral->AdvancedSearch->toJson(), ","); // Field idGeral
        $filterList = Concat($filterList, $this->ano->AdvancedSearch->toJson(), ","); // Field ano
        $filterList = Concat($filterList, $this->seqAno->AdvancedSearch->toJson(), ","); // Field seqAno
        $filterList = Concat($filterList, $this->IDnumeroAta->AdvancedSearch->toJson(), ","); // Field IDnumeroAta
        $filterList = Concat($filterList, $this->pagProcesso->AdvancedSearch->toJson(), ","); // Field pagProcesso
        $filterList = Concat($filterList, $this->IDnumeroProcesso->AdvancedSearch->toJson(), ","); // Field IDnumeroProcesso
        $filterList = Concat($filterList, $this->IDnumeroProcessoPai->AdvancedSearch->toJson(), ","); // Field IDnumeroProcessoPai
        $filterList = Concat($filterList, $this->IDcomissao->AdvancedSearch->toJson(), ","); // Field IDcomissao
        $filterList = Concat($filterList, $this->IDnomeBenefPF->AdvancedSearch->toJson(), ","); // Field IDnomeBenefPF
        $filterList = Concat($filterList, $this->IDinstit_VinculPF->AdvancedSearch->toJson(), ","); // Field IDinstit_VinculPF
        $filterList = Concat($filterList, $this->IDlocaliz_InstitVinculPF->AdvancedSearch->toJson(), ","); // Field IDlocaliz_InstitVinculPF
        $filterList = Concat($filterList, $this->IDinstit_BenefPJ->AdvancedSearch->toJson(), ","); // Field IDinstit_BenefPJ
        $filterList = Concat($filterList, $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->toJson(), ","); // Field IDlocaliz_Instit_BenefPJ
        $filterList = Concat($filterList, $this->IDnomeSolic->AdvancedSearch->toJson(), ","); // Field IDnomeSolic
        $filterList = Concat($filterList, $this->IDinstit_VinculSolic->AdvancedSearch->toJson(), ","); // Field IDinstit_VinculSolic
        $filterList = Concat($filterList, $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->toJson(), ","); // Field IDlocaliz_InstitVinculSolic
        $filterList = Concat($filterList, $this->IDbenefDeliberacaoTipo->AdvancedSearch->toJson(), ","); // Field IDbenefDeliberacaoTipo
        $filterList = Concat($filterList, $this->benefDeliberacaoDescricao->AdvancedSearch->toJson(), ","); // Field benefDeliberacaoDescricao
        $filterList = Concat($filterList, $this->IDbenefTipo->AdvancedSearch->toJson(), ","); // Field IDbenefTipo
        $filterList = Concat($filterList, $this->IDbenefBolsaCategoria->AdvancedSearch->toJson(), ","); // Field IDbenefBolsaCategoria
        $filterList = Concat($filterList, $this->IDbenefBolsaNivel->AdvancedSearch->toJson(), ","); // Field IDbenefBolsaNivel
        $filterList = Concat($filterList, $this->IDbenefAuxilioCategoria->AdvancedSearch->toJson(), ","); // Field IDbenefAuxilioCategoria
        $filterList = Concat($filterList, $this->benefAuxilioNomeEvento->AdvancedSearch->toJson(), ","); // Field benefAuxilioNomeEvento
        $filterList = Concat($filterList, $this->benefQuantidade->AdvancedSearch->toJson(), ","); // Field benefQuantidade
        $filterList = Concat($filterList, $this->benefValorMensal->AdvancedSearch->toJson(), ","); // Field benefValorMensal
        $filterList = Concat($filterList, $this->benefComplMensal->AdvancedSearch->toJson(), ","); // Field benefComplMensal
        $filterList = Concat($filterList, $this->benefDuracao->AdvancedSearch->toJson(), ","); // Field benefDuracao
        $filterList = Concat($filterList, $this->IDbenefBolsaMoeda->AdvancedSearch->toJson(), ","); // Field IDbenefBolsaMoeda
        $filterList = Concat($filterList, $this->benefBolsaMontante->AdvancedSearch->toJson(), ","); // Field benefBolsaMontante
        $filterList = Concat($filterList, $this->IDbenefAuxilioMoeda->AdvancedSearch->toJson(), ","); // Field IDbenefAuxilioMoeda
        $filterList = Concat($filterList, $this->benefAuxilioMontante->AdvancedSearch->toJson(), ","); // Field benefAuxilioMontante
        $filterList = Concat($filterList, $this->IDnomeOrient->AdvancedSearch->toJson(), ","); // Field IDnomeOrient
        $filterList = Concat($filterList, $this->IDinstit_VinculOrient->AdvancedSearch->toJson(), ","); // Field IDinstit_VinculOrient
        $filterList = Concat($filterList, $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->toJson(), ","); // Field IDlocaliz_InstitVinculOrient
        $filterList = Concat($filterList, $this->IDbenefViagemOrigem->AdvancedSearch->toJson(), ","); // Field IDbenefViagemOrigem
        $filterList = Concat($filterList, $this->IDbenefViagemDestino->AdvancedSearch->toJson(), ","); // Field IDbenefViagemDestino
        $filterList = Concat($filterList, $this->IDbenefViagemTipoTrecho->AdvancedSearch->toJson(), ","); // Field IDbenefViagemTipoTrecho
        $filterList = Concat($filterList, $this->IDbenefViagemPassagemMoeda->AdvancedSearch->toJson(), ","); // Field IDbenefViagemPassagemMoeda
        $filterList = Concat($filterList, $this->benefViagemPassagemValor->AdvancedSearch->toJson(), ","); // Field benefViagemPassagemValor
        $filterList = Concat($filterList, $this->IDinstit_Visitada->AdvancedSearch->toJson(), ","); // Field IDinstit_Visitada
        $filterList = Concat($filterList, $this->IDinstitVisitada_local->AdvancedSearch->toJson(), ","); // Field IDinstitVisitada_local
        $filterList = Concat($filterList, $this->IDinstit_Ministrante->AdvancedSearch->toJson(), ","); // Field IDinstit_Ministrante
        $filterList = Concat($filterList, $this->IDinstitMinistrante_local->AdvancedSearch->toJson(), ","); // Field IDinstitMinistrante_local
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
            $UserProfile->setSearchFilters(CurrentUserName(), "fp_be_beneficiosrch", $filters);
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

        // Field IDnumeroAta
        $this->IDnumeroAta->AdvancedSearch->SearchValue = @$filter["x_IDnumeroAta"];
        $this->IDnumeroAta->AdvancedSearch->SearchOperator = @$filter["z_IDnumeroAta"];
        $this->IDnumeroAta->AdvancedSearch->SearchCondition = @$filter["v_IDnumeroAta"];
        $this->IDnumeroAta->AdvancedSearch->SearchValue2 = @$filter["y_IDnumeroAta"];
        $this->IDnumeroAta->AdvancedSearch->SearchOperator2 = @$filter["w_IDnumeroAta"];
        $this->IDnumeroAta->AdvancedSearch->save();

        // Field pagProcesso
        $this->pagProcesso->AdvancedSearch->SearchValue = @$filter["x_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchOperator = @$filter["z_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchCondition = @$filter["v_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchValue2 = @$filter["y_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_pagProcesso"];
        $this->pagProcesso->AdvancedSearch->save();

        // Field IDnumeroProcesso
        $this->IDnumeroProcesso->AdvancedSearch->SearchValue = @$filter["x_IDnumeroProcesso"];
        $this->IDnumeroProcesso->AdvancedSearch->SearchOperator = @$filter["z_IDnumeroProcesso"];
        $this->IDnumeroProcesso->AdvancedSearch->SearchCondition = @$filter["v_IDnumeroProcesso"];
        $this->IDnumeroProcesso->AdvancedSearch->SearchValue2 = @$filter["y_IDnumeroProcesso"];
        $this->IDnumeroProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_IDnumeroProcesso"];
        $this->IDnumeroProcesso->AdvancedSearch->save();

        // Field IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchValue = @$filter["x_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchOperator = @$filter["z_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchCondition = @$filter["v_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchValue2 = @$filter["y_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->SearchOperator2 = @$filter["w_IDnumeroProcessoPai"];
        $this->IDnumeroProcessoPai->AdvancedSearch->save();

        // Field IDcomissao
        $this->IDcomissao->AdvancedSearch->SearchValue = @$filter["x_IDcomissao"];
        $this->IDcomissao->AdvancedSearch->SearchOperator = @$filter["z_IDcomissao"];
        $this->IDcomissao->AdvancedSearch->SearchCondition = @$filter["v_IDcomissao"];
        $this->IDcomissao->AdvancedSearch->SearchValue2 = @$filter["y_IDcomissao"];
        $this->IDcomissao->AdvancedSearch->SearchOperator2 = @$filter["w_IDcomissao"];
        $this->IDcomissao->AdvancedSearch->save();

        // Field IDnomeBenefPF
        $this->IDnomeBenefPF->AdvancedSearch->SearchValue = @$filter["x_IDnomeBenefPF"];
        $this->IDnomeBenefPF->AdvancedSearch->SearchOperator = @$filter["z_IDnomeBenefPF"];
        $this->IDnomeBenefPF->AdvancedSearch->SearchCondition = @$filter["v_IDnomeBenefPF"];
        $this->IDnomeBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_IDnomeBenefPF"];
        $this->IDnomeBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_IDnomeBenefPF"];
        $this->IDnomeBenefPF->AdvancedSearch->save();

        // Field IDinstit_VinculPF
        $this->IDinstit_VinculPF->AdvancedSearch->SearchValue = @$filter["x_IDinstit_VinculPF"];
        $this->IDinstit_VinculPF->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_VinculPF"];
        $this->IDinstit_VinculPF->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_VinculPF"];
        $this->IDinstit_VinculPF->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_VinculPF"];
        $this->IDinstit_VinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_VinculPF"];
        $this->IDinstit_VinculPF->AdvancedSearch->save();

        // Field IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue = @$filter["x_IDlocaliz_InstitVinculPF"];
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchOperator = @$filter["z_IDlocaliz_InstitVinculPF"];
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchCondition = @$filter["v_IDlocaliz_InstitVinculPF"];
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue2 = @$filter["y_IDlocaliz_InstitVinculPF"];
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_IDlocaliz_InstitVinculPF"];
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->save();

        // Field IDinstit_BenefPJ
        $this->IDinstit_BenefPJ->AdvancedSearch->SearchValue = @$filter["x_IDinstit_BenefPJ"];
        $this->IDinstit_BenefPJ->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_BenefPJ"];
        $this->IDinstit_BenefPJ->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_BenefPJ"];
        $this->IDinstit_BenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_BenefPJ"];
        $this->IDinstit_BenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_BenefPJ"];
        $this->IDinstit_BenefPJ->AdvancedSearch->save();

        // Field IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue = @$filter["x_IDlocaliz_Instit_BenefPJ"];
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchOperator = @$filter["z_IDlocaliz_Instit_BenefPJ"];
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchCondition = @$filter["v_IDlocaliz_Instit_BenefPJ"];
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_IDlocaliz_Instit_BenefPJ"];
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_IDlocaliz_Instit_BenefPJ"];
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->save();

        // Field IDnomeSolic
        $this->IDnomeSolic->AdvancedSearch->SearchValue = @$filter["x_IDnomeSolic"];
        $this->IDnomeSolic->AdvancedSearch->SearchOperator = @$filter["z_IDnomeSolic"];
        $this->IDnomeSolic->AdvancedSearch->SearchCondition = @$filter["v_IDnomeSolic"];
        $this->IDnomeSolic->AdvancedSearch->SearchValue2 = @$filter["y_IDnomeSolic"];
        $this->IDnomeSolic->AdvancedSearch->SearchOperator2 = @$filter["w_IDnomeSolic"];
        $this->IDnomeSolic->AdvancedSearch->save();

        // Field IDinstit_VinculSolic
        $this->IDinstit_VinculSolic->AdvancedSearch->SearchValue = @$filter["x_IDinstit_VinculSolic"];
        $this->IDinstit_VinculSolic->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_VinculSolic"];
        $this->IDinstit_VinculSolic->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_VinculSolic"];
        $this->IDinstit_VinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_VinculSolic"];
        $this->IDinstit_VinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_VinculSolic"];
        $this->IDinstit_VinculSolic->AdvancedSearch->save();

        // Field IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue = @$filter["x_IDlocaliz_InstitVinculSolic"];
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchOperator = @$filter["z_IDlocaliz_InstitVinculSolic"];
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchCondition = @$filter["v_IDlocaliz_InstitVinculSolic"];
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_IDlocaliz_InstitVinculSolic"];
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_IDlocaliz_InstitVinculSolic"];
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->save();

        // Field IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue = @$filter["x_IDbenefDeliberacaoTipo"];
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchOperator = @$filter["z_IDbenefDeliberacaoTipo"];
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchCondition = @$filter["v_IDbenefDeliberacaoTipo"];
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefDeliberacaoTipo"];
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefDeliberacaoTipo"];
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->save();

        // Field benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue = @$filter["x_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchOperator = @$filter["z_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchCondition = @$filter["v_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue2 = @$filter["y_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->SearchOperator2 = @$filter["w_benefDeliberacaoDescricao"];
        $this->benefDeliberacaoDescricao->AdvancedSearch->save();

        // Field IDbenefTipo
        $this->IDbenefTipo->AdvancedSearch->SearchValue = @$filter["x_IDbenefTipo"];
        $this->IDbenefTipo->AdvancedSearch->SearchOperator = @$filter["z_IDbenefTipo"];
        $this->IDbenefTipo->AdvancedSearch->SearchCondition = @$filter["v_IDbenefTipo"];
        $this->IDbenefTipo->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefTipo"];
        $this->IDbenefTipo->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefTipo"];
        $this->IDbenefTipo->AdvancedSearch->save();

        // Field IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue = @$filter["x_IDbenefBolsaCategoria"];
        $this->IDbenefBolsaCategoria->AdvancedSearch->SearchOperator = @$filter["z_IDbenefBolsaCategoria"];
        $this->IDbenefBolsaCategoria->AdvancedSearch->SearchCondition = @$filter["v_IDbenefBolsaCategoria"];
        $this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefBolsaCategoria"];
        $this->IDbenefBolsaCategoria->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefBolsaCategoria"];
        $this->IDbenefBolsaCategoria->AdvancedSearch->save();

        // Field IDbenefBolsaNivel
        $this->IDbenefBolsaNivel->AdvancedSearch->SearchValue = @$filter["x_IDbenefBolsaNivel"];
        $this->IDbenefBolsaNivel->AdvancedSearch->SearchOperator = @$filter["z_IDbenefBolsaNivel"];
        $this->IDbenefBolsaNivel->AdvancedSearch->SearchCondition = @$filter["v_IDbenefBolsaNivel"];
        $this->IDbenefBolsaNivel->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefBolsaNivel"];
        $this->IDbenefBolsaNivel->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefBolsaNivel"];
        $this->IDbenefBolsaNivel->AdvancedSearch->save();

        // Field IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue = @$filter["x_IDbenefAuxilioCategoria"];
        $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchOperator = @$filter["z_IDbenefAuxilioCategoria"];
        $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchCondition = @$filter["v_IDbenefAuxilioCategoria"];
        $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefAuxilioCategoria"];
        $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefAuxilioCategoria"];
        $this->IDbenefAuxilioCategoria->AdvancedSearch->save();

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

        // Field IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue = @$filter["x_IDbenefBolsaMoeda"];
        $this->IDbenefBolsaMoeda->AdvancedSearch->SearchOperator = @$filter["z_IDbenefBolsaMoeda"];
        $this->IDbenefBolsaMoeda->AdvancedSearch->SearchCondition = @$filter["v_IDbenefBolsaMoeda"];
        $this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefBolsaMoeda"];
        $this->IDbenefBolsaMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefBolsaMoeda"];
        $this->IDbenefBolsaMoeda->AdvancedSearch->save();

        // Field benefBolsaMontante
        $this->benefBolsaMontante->AdvancedSearch->SearchValue = @$filter["x_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchOperator = @$filter["z_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchCondition = @$filter["v_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchValue2 = @$filter["y_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->SearchOperator2 = @$filter["w_benefBolsaMontante"];
        $this->benefBolsaMontante->AdvancedSearch->save();

        // Field IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue = @$filter["x_IDbenefAuxilioMoeda"];
        $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchOperator = @$filter["z_IDbenefAuxilioMoeda"];
        $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchCondition = @$filter["v_IDbenefAuxilioMoeda"];
        $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefAuxilioMoeda"];
        $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefAuxilioMoeda"];
        $this->IDbenefAuxilioMoeda->AdvancedSearch->save();

        // Field benefAuxilioMontante
        $this->benefAuxilioMontante->AdvancedSearch->SearchValue = @$filter["x_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchOperator = @$filter["z_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchCondition = @$filter["v_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchValue2 = @$filter["y_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->SearchOperator2 = @$filter["w_benefAuxilioMontante"];
        $this->benefAuxilioMontante->AdvancedSearch->save();

        // Field IDnomeOrient
        $this->IDnomeOrient->AdvancedSearch->SearchValue = @$filter["x_IDnomeOrient"];
        $this->IDnomeOrient->AdvancedSearch->SearchOperator = @$filter["z_IDnomeOrient"];
        $this->IDnomeOrient->AdvancedSearch->SearchCondition = @$filter["v_IDnomeOrient"];
        $this->IDnomeOrient->AdvancedSearch->SearchValue2 = @$filter["y_IDnomeOrient"];
        $this->IDnomeOrient->AdvancedSearch->SearchOperator2 = @$filter["w_IDnomeOrient"];
        $this->IDnomeOrient->AdvancedSearch->save();

        // Field IDinstit_VinculOrient
        $this->IDinstit_VinculOrient->AdvancedSearch->SearchValue = @$filter["x_IDinstit_VinculOrient"];
        $this->IDinstit_VinculOrient->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_VinculOrient"];
        $this->IDinstit_VinculOrient->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_VinculOrient"];
        $this->IDinstit_VinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_VinculOrient"];
        $this->IDinstit_VinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_VinculOrient"];
        $this->IDinstit_VinculOrient->AdvancedSearch->save();

        // Field IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue = @$filter["x_IDlocaliz_InstitVinculOrient"];
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchOperator = @$filter["z_IDlocaliz_InstitVinculOrient"];
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchCondition = @$filter["v_IDlocaliz_InstitVinculOrient"];
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_IDlocaliz_InstitVinculOrient"];
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_IDlocaliz_InstitVinculOrient"];
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->save();

        // Field IDbenefViagemOrigem
        $this->IDbenefViagemOrigem->AdvancedSearch->SearchValue = @$filter["x_IDbenefViagemOrigem"];
        $this->IDbenefViagemOrigem->AdvancedSearch->SearchOperator = @$filter["z_IDbenefViagemOrigem"];
        $this->IDbenefViagemOrigem->AdvancedSearch->SearchCondition = @$filter["v_IDbenefViagemOrigem"];
        $this->IDbenefViagemOrigem->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefViagemOrigem"];
        $this->IDbenefViagemOrigem->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefViagemOrigem"];
        $this->IDbenefViagemOrigem->AdvancedSearch->save();

        // Field IDbenefViagemDestino
        $this->IDbenefViagemDestino->AdvancedSearch->SearchValue = @$filter["x_IDbenefViagemDestino"];
        $this->IDbenefViagemDestino->AdvancedSearch->SearchOperator = @$filter["z_IDbenefViagemDestino"];
        $this->IDbenefViagemDestino->AdvancedSearch->SearchCondition = @$filter["v_IDbenefViagemDestino"];
        $this->IDbenefViagemDestino->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefViagemDestino"];
        $this->IDbenefViagemDestino->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefViagemDestino"];
        $this->IDbenefViagemDestino->AdvancedSearch->save();

        // Field IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue = @$filter["x_IDbenefViagemTipoTrecho"];
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchOperator = @$filter["z_IDbenefViagemTipoTrecho"];
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchCondition = @$filter["v_IDbenefViagemTipoTrecho"];
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefViagemTipoTrecho"];
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefViagemTipoTrecho"];
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->save();

        // Field IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue = @$filter["x_IDbenefViagemPassagemMoeda"];
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchOperator = @$filter["z_IDbenefViagemPassagemMoeda"];
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchCondition = @$filter["v_IDbenefViagemPassagemMoeda"];
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue2 = @$filter["y_IDbenefViagemPassagemMoeda"];
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchOperator2 = @$filter["w_IDbenefViagemPassagemMoeda"];
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->save();

        // Field benefViagemPassagemValor
        $this->benefViagemPassagemValor->AdvancedSearch->SearchValue = @$filter["x_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchOperator = @$filter["z_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchCondition = @$filter["v_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemPassagemValor"];
        $this->benefViagemPassagemValor->AdvancedSearch->save();

        // Field IDinstit_Visitada
        $this->IDinstit_Visitada->AdvancedSearch->SearchValue = @$filter["x_IDinstit_Visitada"];
        $this->IDinstit_Visitada->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_Visitada"];
        $this->IDinstit_Visitada->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_Visitada"];
        $this->IDinstit_Visitada->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_Visitada"];
        $this->IDinstit_Visitada->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_Visitada"];
        $this->IDinstit_Visitada->AdvancedSearch->save();

        // Field IDinstitVisitada_local
        $this->IDinstitVisitada_local->AdvancedSearch->SearchValue = @$filter["x_IDinstitVisitada_local"];
        $this->IDinstitVisitada_local->AdvancedSearch->SearchOperator = @$filter["z_IDinstitVisitada_local"];
        $this->IDinstitVisitada_local->AdvancedSearch->SearchCondition = @$filter["v_IDinstitVisitada_local"];
        $this->IDinstitVisitada_local->AdvancedSearch->SearchValue2 = @$filter["y_IDinstitVisitada_local"];
        $this->IDinstitVisitada_local->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstitVisitada_local"];
        $this->IDinstitVisitada_local->AdvancedSearch->save();

        // Field IDinstit_Ministrante
        $this->IDinstit_Ministrante->AdvancedSearch->SearchValue = @$filter["x_IDinstit_Ministrante"];
        $this->IDinstit_Ministrante->AdvancedSearch->SearchOperator = @$filter["z_IDinstit_Ministrante"];
        $this->IDinstit_Ministrante->AdvancedSearch->SearchCondition = @$filter["v_IDinstit_Ministrante"];
        $this->IDinstit_Ministrante->AdvancedSearch->SearchValue2 = @$filter["y_IDinstit_Ministrante"];
        $this->IDinstit_Ministrante->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstit_Ministrante"];
        $this->IDinstit_Ministrante->AdvancedSearch->save();

        // Field IDinstitMinistrante_local
        $this->IDinstitMinistrante_local->AdvancedSearch->SearchValue = @$filter["x_IDinstitMinistrante_local"];
        $this->IDinstitMinistrante_local->AdvancedSearch->SearchOperator = @$filter["z_IDinstitMinistrante_local"];
        $this->IDinstitMinistrante_local->AdvancedSearch->SearchCondition = @$filter["v_IDinstitMinistrante_local"];
        $this->IDinstitMinistrante_local->AdvancedSearch->SearchValue2 = @$filter["y_IDinstitMinistrante_local"];
        $this->IDinstitMinistrante_local->AdvancedSearch->SearchOperator2 = @$filter["w_IDinstitMinistrante_local"];
        $this->IDinstitMinistrante_local->AdvancedSearch->save();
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
        $this->buildSearchSql($where, $this->IDnumeroAta, $default, false); // IDnumeroAta
        $this->buildSearchSql($where, $this->pagProcesso, $default, false); // pagProcesso
        $this->buildSearchSql($where, $this->IDnumeroProcesso, $default, false); // IDnumeroProcesso
        $this->buildSearchSql($where, $this->IDnumeroProcessoPai, $default, false); // IDnumeroProcessoPai
        $this->buildSearchSql($where, $this->IDcomissao, $default, false); // IDcomissao
        $this->buildSearchSql($where, $this->IDnomeBenefPF, $default, false); // IDnomeBenefPF
        $this->buildSearchSql($where, $this->IDinstit_VinculPF, $default, false); // IDinstit_VinculPF
        $this->buildSearchSql($where, $this->IDlocaliz_InstitVinculPF, $default, false); // IDlocaliz_InstitVinculPF
        $this->buildSearchSql($where, $this->IDinstit_BenefPJ, $default, false); // IDinstit_BenefPJ
        $this->buildSearchSql($where, $this->IDlocaliz_Instit_BenefPJ, $default, false); // IDlocaliz_Instit_BenefPJ
        $this->buildSearchSql($where, $this->IDnomeSolic, $default, false); // IDnomeSolic
        $this->buildSearchSql($where, $this->IDinstit_VinculSolic, $default, false); // IDinstit_VinculSolic
        $this->buildSearchSql($where, $this->IDlocaliz_InstitVinculSolic, $default, false); // IDlocaliz_InstitVinculSolic
        $this->buildSearchSql($where, $this->IDbenefDeliberacaoTipo, $default, false); // IDbenefDeliberacaoTipo
        $this->buildSearchSql($where, $this->benefDeliberacaoDescricao, $default, false); // benefDeliberacaoDescricao
        $this->buildSearchSql($where, $this->IDbenefTipo, $default, false); // IDbenefTipo
        $this->buildSearchSql($where, $this->IDbenefBolsaCategoria, $default, false); // IDbenefBolsaCategoria
        $this->buildSearchSql($where, $this->IDbenefBolsaNivel, $default, false); // IDbenefBolsaNivel
        $this->buildSearchSql($where, $this->IDbenefAuxilioCategoria, $default, false); // IDbenefAuxilioCategoria
        $this->buildSearchSql($where, $this->benefAuxilioNomeEvento, $default, false); // benefAuxilioNomeEvento
        $this->buildSearchSql($where, $this->benefQuantidade, $default, false); // benefQuantidade
        $this->buildSearchSql($where, $this->benefValorMensal, $default, false); // benefValorMensal
        $this->buildSearchSql($where, $this->benefComplMensal, $default, false); // benefComplMensal
        $this->buildSearchSql($where, $this->benefDuracao, $default, false); // benefDuracao
        $this->buildSearchSql($where, $this->IDbenefBolsaMoeda, $default, false); // IDbenefBolsaMoeda
        $this->buildSearchSql($where, $this->benefBolsaMontante, $default, false); // benefBolsaMontante
        $this->buildSearchSql($where, $this->IDbenefAuxilioMoeda, $default, false); // IDbenefAuxilioMoeda
        $this->buildSearchSql($where, $this->benefAuxilioMontante, $default, false); // benefAuxilioMontante
        $this->buildSearchSql($where, $this->IDnomeOrient, $default, false); // IDnomeOrient
        $this->buildSearchSql($where, $this->IDinstit_VinculOrient, $default, false); // IDinstit_VinculOrient
        $this->buildSearchSql($where, $this->IDlocaliz_InstitVinculOrient, $default, false); // IDlocaliz_InstitVinculOrient
        $this->buildSearchSql($where, $this->IDbenefViagemOrigem, $default, false); // IDbenefViagemOrigem
        $this->buildSearchSql($where, $this->IDbenefViagemDestino, $default, false); // IDbenefViagemDestino
        $this->buildSearchSql($where, $this->IDbenefViagemTipoTrecho, $default, false); // IDbenefViagemTipoTrecho
        $this->buildSearchSql($where, $this->IDbenefViagemPassagemMoeda, $default, false); // IDbenefViagemPassagemMoeda
        $this->buildSearchSql($where, $this->benefViagemPassagemValor, $default, false); // benefViagemPassagemValor
        $this->buildSearchSql($where, $this->IDinstit_Visitada, $default, false); // IDinstit_Visitada
        $this->buildSearchSql($where, $this->IDinstitVisitada_local, $default, false); // IDinstitVisitada_local
        $this->buildSearchSql($where, $this->IDinstit_Ministrante, $default, false); // IDinstit_Ministrante
        $this->buildSearchSql($where, $this->IDinstitMinistrante_local, $default, false); // IDinstitMinistrante_local

        // Set up search parm
        if (!$default && $where != "" && in_array($this->Command, ["", "reset", "resetall"])) {
            $this->Command = "search";
        }
        if (!$default && $this->Command == "search") {
            $this->idGeral->AdvancedSearch->save(); // idGeral
            $this->ano->AdvancedSearch->save(); // ano
            $this->seqAno->AdvancedSearch->save(); // seqAno
            $this->IDnumeroAta->AdvancedSearch->save(); // IDnumeroAta
            $this->pagProcesso->AdvancedSearch->save(); // pagProcesso
            $this->IDnumeroProcesso->AdvancedSearch->save(); // IDnumeroProcesso
            $this->IDnumeroProcessoPai->AdvancedSearch->save(); // IDnumeroProcessoPai
            $this->IDcomissao->AdvancedSearch->save(); // IDcomissao
            $this->IDnomeBenefPF->AdvancedSearch->save(); // IDnomeBenefPF
            $this->IDinstit_VinculPF->AdvancedSearch->save(); // IDinstit_VinculPF
            $this->IDlocaliz_InstitVinculPF->AdvancedSearch->save(); // IDlocaliz_InstitVinculPF
            $this->IDinstit_BenefPJ->AdvancedSearch->save(); // IDinstit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->save(); // IDlocaliz_Instit_BenefPJ
            $this->IDnomeSolic->AdvancedSearch->save(); // IDnomeSolic
            $this->IDinstit_VinculSolic->AdvancedSearch->save(); // IDinstit_VinculSolic
            $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->save(); // IDlocaliz_InstitVinculSolic
            $this->IDbenefDeliberacaoTipo->AdvancedSearch->save(); // IDbenefDeliberacaoTipo
            $this->benefDeliberacaoDescricao->AdvancedSearch->save(); // benefDeliberacaoDescricao
            $this->IDbenefTipo->AdvancedSearch->save(); // IDbenefTipo
            $this->IDbenefBolsaCategoria->AdvancedSearch->save(); // IDbenefBolsaCategoria
            $this->IDbenefBolsaNivel->AdvancedSearch->save(); // IDbenefBolsaNivel
            $this->IDbenefAuxilioCategoria->AdvancedSearch->save(); // IDbenefAuxilioCategoria
            $this->benefAuxilioNomeEvento->AdvancedSearch->save(); // benefAuxilioNomeEvento
            $this->benefQuantidade->AdvancedSearch->save(); // benefQuantidade
            $this->benefValorMensal->AdvancedSearch->save(); // benefValorMensal
            $this->benefComplMensal->AdvancedSearch->save(); // benefComplMensal
            $this->benefDuracao->AdvancedSearch->save(); // benefDuracao
            $this->IDbenefBolsaMoeda->AdvancedSearch->save(); // IDbenefBolsaMoeda
            $this->benefBolsaMontante->AdvancedSearch->save(); // benefBolsaMontante
            $this->IDbenefAuxilioMoeda->AdvancedSearch->save(); // IDbenefAuxilioMoeda
            $this->benefAuxilioMontante->AdvancedSearch->save(); // benefAuxilioMontante
            $this->IDnomeOrient->AdvancedSearch->save(); // IDnomeOrient
            $this->IDinstit_VinculOrient->AdvancedSearch->save(); // IDinstit_VinculOrient
            $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->save(); // IDlocaliz_InstitVinculOrient
            $this->IDbenefViagemOrigem->AdvancedSearch->save(); // IDbenefViagemOrigem
            $this->IDbenefViagemDestino->AdvancedSearch->save(); // IDbenefViagemDestino
            $this->IDbenefViagemTipoTrecho->AdvancedSearch->save(); // IDbenefViagemTipoTrecho
            $this->IDbenefViagemPassagemMoeda->AdvancedSearch->save(); // IDbenefViagemPassagemMoeda
            $this->benefViagemPassagemValor->AdvancedSearch->save(); // benefViagemPassagemValor
            $this->IDinstit_Visitada->AdvancedSearch->save(); // IDinstit_Visitada
            $this->IDinstitVisitada_local->AdvancedSearch->save(); // IDinstitVisitada_local
            $this->IDinstit_Ministrante->AdvancedSearch->save(); // IDinstit_Ministrante
            $this->IDinstitMinistrante_local->AdvancedSearch->save(); // IDinstitMinistrante_local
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
        $searchFlds[] = &$this->benefDeliberacaoDescricao;
        $searchFlds[] = &$this->benefAuxilioNomeEvento;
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
        if ($this->IDnumeroAta->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->pagProcesso->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnumeroProcesso->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnumeroProcessoPai->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDcomissao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnomeBenefPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_VinculPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDlocaliz_InstitVinculPF->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_BenefPJ->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnomeSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_VinculSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefDeliberacaoTipo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefDeliberacaoDescricao->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefTipo->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefBolsaCategoria->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefBolsaNivel->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefAuxilioCategoria->AdvancedSearch->issetSession()) {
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
        if ($this->IDbenefBolsaMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefBolsaMontante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefAuxilioMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefAuxilioMontante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDnomeOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_VinculOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefViagemOrigem->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefViagemDestino->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefViagemTipoTrecho->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDbenefViagemPassagemMoeda->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->benefViagemPassagemValor->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_Visitada->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstitVisitada_local->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstit_Ministrante->AdvancedSearch->issetSession()) {
            return true;
        }
        if ($this->IDinstitMinistrante_local->AdvancedSearch->issetSession()) {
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
        $this->IDnumeroAta->AdvancedSearch->unsetSession();
        $this->pagProcesso->AdvancedSearch->unsetSession();
        $this->IDnumeroProcesso->AdvancedSearch->unsetSession();
        $this->IDnumeroProcessoPai->AdvancedSearch->unsetSession();
        $this->IDcomissao->AdvancedSearch->unsetSession();
        $this->IDnomeBenefPF->AdvancedSearch->unsetSession();
        $this->IDinstit_VinculPF->AdvancedSearch->unsetSession();
        $this->IDlocaliz_InstitVinculPF->AdvancedSearch->unsetSession();
        $this->IDinstit_BenefPJ->AdvancedSearch->unsetSession();
        $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->unsetSession();
        $this->IDnomeSolic->AdvancedSearch->unsetSession();
        $this->IDinstit_VinculSolic->AdvancedSearch->unsetSession();
        $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->unsetSession();
        $this->IDbenefDeliberacaoTipo->AdvancedSearch->unsetSession();
        $this->benefDeliberacaoDescricao->AdvancedSearch->unsetSession();
        $this->IDbenefTipo->AdvancedSearch->unsetSession();
        $this->IDbenefBolsaCategoria->AdvancedSearch->unsetSession();
        $this->IDbenefBolsaNivel->AdvancedSearch->unsetSession();
        $this->IDbenefAuxilioCategoria->AdvancedSearch->unsetSession();
        $this->benefAuxilioNomeEvento->AdvancedSearch->unsetSession();
        $this->benefQuantidade->AdvancedSearch->unsetSession();
        $this->benefValorMensal->AdvancedSearch->unsetSession();
        $this->benefComplMensal->AdvancedSearch->unsetSession();
        $this->benefDuracao->AdvancedSearch->unsetSession();
        $this->IDbenefBolsaMoeda->AdvancedSearch->unsetSession();
        $this->benefBolsaMontante->AdvancedSearch->unsetSession();
        $this->IDbenefAuxilioMoeda->AdvancedSearch->unsetSession();
        $this->benefAuxilioMontante->AdvancedSearch->unsetSession();
        $this->IDnomeOrient->AdvancedSearch->unsetSession();
        $this->IDinstit_VinculOrient->AdvancedSearch->unsetSession();
        $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->unsetSession();
        $this->IDbenefViagemOrigem->AdvancedSearch->unsetSession();
        $this->IDbenefViagemDestino->AdvancedSearch->unsetSession();
        $this->IDbenefViagemTipoTrecho->AdvancedSearch->unsetSession();
        $this->IDbenefViagemPassagemMoeda->AdvancedSearch->unsetSession();
        $this->benefViagemPassagemValor->AdvancedSearch->unsetSession();
        $this->IDinstit_Visitada->AdvancedSearch->unsetSession();
        $this->IDinstitVisitada_local->AdvancedSearch->unsetSession();
        $this->IDinstit_Ministrante->AdvancedSearch->unsetSession();
        $this->IDinstitMinistrante_local->AdvancedSearch->unsetSession();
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
            $this->updateSort($this->IDnumeroAta); // IDnumeroAta
            $this->updateSort($this->pagProcesso); // pagProcesso
            $this->updateSort($this->IDnumeroProcesso); // IDnumeroProcesso
            $this->updateSort($this->IDnumeroProcessoPai); // IDnumeroProcessoPai
            $this->updateSort($this->IDcomissao); // IDcomissao
            $this->updateSort($this->IDnomeBenefPF); // IDnomeBenefPF
            $this->updateSort($this->IDinstit_VinculPF); // IDinstit_VinculPF
            $this->updateSort($this->IDlocaliz_InstitVinculPF); // IDlocaliz_InstitVinculPF
            $this->updateSort($this->IDinstit_BenefPJ); // IDinstit_BenefPJ
            $this->updateSort($this->IDlocaliz_Instit_BenefPJ); // IDlocaliz_Instit_BenefPJ
            $this->updateSort($this->IDnomeSolic); // IDnomeSolic
            $this->updateSort($this->IDinstit_VinculSolic); // IDinstit_VinculSolic
            $this->updateSort($this->IDlocaliz_InstitVinculSolic); // IDlocaliz_InstitVinculSolic
            $this->updateSort($this->IDbenefDeliberacaoTipo); // IDbenefDeliberacaoTipo
            $this->updateSort($this->benefDeliberacaoDescricao); // benefDeliberacaoDescricao
            $this->updateSort($this->IDbenefTipo); // IDbenefTipo
            $this->updateSort($this->IDbenefBolsaCategoria); // IDbenefBolsaCategoria
            $this->updateSort($this->IDbenefBolsaNivel); // IDbenefBolsaNivel
            $this->updateSort($this->IDbenefAuxilioCategoria); // IDbenefAuxilioCategoria
            $this->updateSort($this->benefAuxilioNomeEvento); // benefAuxilioNomeEvento
            $this->updateSort($this->benefQuantidade); // benefQuantidade
            $this->updateSort($this->benefValorMensal); // benefValorMensal
            $this->updateSort($this->benefComplMensal); // benefComplMensal
            $this->updateSort($this->benefDuracao); // benefDuracao
            $this->updateSort($this->IDbenefBolsaMoeda); // IDbenefBolsaMoeda
            $this->updateSort($this->benefBolsaMontante); // benefBolsaMontante
            $this->updateSort($this->IDbenefAuxilioMoeda); // IDbenefAuxilioMoeda
            $this->updateSort($this->benefAuxilioMontante); // benefAuxilioMontante
            $this->updateSort($this->IDnomeOrient); // IDnomeOrient
            $this->updateSort($this->IDinstit_VinculOrient); // IDinstit_VinculOrient
            $this->updateSort($this->IDlocaliz_InstitVinculOrient); // IDlocaliz_InstitVinculOrient
            $this->updateSort($this->IDbenefViagemOrigem); // IDbenefViagemOrigem
            $this->updateSort($this->IDbenefViagemDestino); // IDbenefViagemDestino
            $this->updateSort($this->IDbenefViagemTipoTrecho); // IDbenefViagemTipoTrecho
            $this->updateSort($this->IDbenefViagemPassagemMoeda); // IDbenefViagemPassagemMoeda
            $this->updateSort($this->benefViagemPassagemValor); // benefViagemPassagemValor
            $this->updateSort($this->IDinstit_Visitada); // IDinstit_Visitada
            $this->updateSort($this->IDinstitVisitada_local); // IDinstitVisitada_local
            $this->updateSort($this->IDinstit_Ministrante); // IDinstit_Ministrante
            $this->updateSort($this->IDinstitMinistrante_local); // IDinstitMinistrante_local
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
                $this->IDnumeroAta->setSort("");
                $this->pagProcesso->setSort("");
                $this->IDnumeroProcesso->setSort("");
                $this->IDnumeroProcessoPai->setSort("");
                $this->IDcomissao->setSort("");
                $this->IDsetor->setSort("");
                $this->IDnomeBenefPF->setSort("");
                $this->IDinstit_VinculPF->setSort("");
                $this->IDlocaliz_InstitVinculPF->setSort("");
                $this->IDinstit_BenefPJ->setSort("");
                $this->IDlocaliz_Instit_BenefPJ->setSort("");
                $this->IDnomeSolic->setSort("");
                $this->IDinstit_VinculSolic->setSort("");
                $this->IDlocaliz_InstitVinculSolic->setSort("");
                $this->IDbenefDeliberacaoTipo->setSort("");
                $this->benefDeliberacaoDescricao->setSort("");
                $this->IDbenefTipo->setSort("");
                $this->IDbenefBolsaCategoria->setSort("");
                $this->IDbenefBolsaNivel->setSort("");
                $this->IDbenefAuxilioCategoria->setSort("");
                $this->benefAuxilioNomeEvento->setSort("");
                $this->benefQuantidade->setSort("");
                $this->benefValorMensal->setSort("");
                $this->benefComplMensal->setSort("");
                $this->benefDuracao->setSort("");
                $this->IDbenefBolsaMoeda->setSort("");
                $this->benefBolsaMontante->setSort("");
                $this->IDbenefAuxilioMoeda->setSort("");
                $this->benefAuxilioMontante->setSort("");
                $this->IDnomeOrient->setSort("");
                $this->IDinstit_VinculOrient->setSort("");
                $this->IDlocaliz_InstitVinculOrient->setSort("");
                $this->IDbenefViagemOrigem->setSort("");
                $this->IDbenefViagemDestino->setSort("");
                $this->IDbenefViagemTipoTrecho->setSort("");
                $this->IDbenefViagemPassagemMoeda->setSort("");
                $this->benefViagemPassagemValor->setSort("");
                $this->IDinstit_Visitada->setSort("");
                $this->IDinstitVisitada_local->setSort("");
                $this->IDinstit_Ministrante->setSort("");
                $this->IDinstitMinistrante_local->setSort("");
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

        // "edit"
        $item = &$this->ListOptions->add("edit");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canEdit();
        $item->OnLeft = true;

        // "copy"
        $item = &$this->ListOptions->add("copy");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canAdd();
        $item->OnLeft = true;

        // "delete"
        $item = &$this->ListOptions->add("delete");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canDelete();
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
        $this->ListOptions->UseDropDownButton = true;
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
                $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\">" . $Language->phrase("ViewLink") . "</a>";
            } else {
                $opt->Body = "";
            }

            // "edit"
            $opt = $this->ListOptions["edit"];
            $editcaption = HtmlTitle($Language->phrase("EditLink"));
            if ($Security->canEdit()) {
                $opt->Body = "<a class=\"ew-row-link ew-edit\" title=\"" . HtmlTitle($Language->phrase("EditLink")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("EditLink")) . "\" href=\"" . HtmlEncode(GetUrl($this->EditUrl)) . "\">" . $Language->phrase("EditLink") . "</a>";
            } else {
                $opt->Body = "";
            }

            // "copy"
            $opt = $this->ListOptions["copy"];
            $copycaption = HtmlTitle($Language->phrase("CopyLink"));
            if ($Security->canAdd()) {
                $opt->Body = "<a class=\"ew-row-link ew-copy\" title=\"" . $copycaption . "\" data-caption=\"" . $copycaption . "\" href=\"" . HtmlEncode(GetUrl($this->CopyUrl)) . "\">" . $Language->phrase("CopyLink") . "</a>";
            } else {
                $opt->Body = "";
            }

            // "delete"
            $opt = $this->ListOptions["delete"];
            if ($Security->canDelete()) {
                $opt->Body = "<a class=\"ew-row-link ew-delete\" data-ew-action=\"\" title=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" href=\"" . HtmlEncode(GetUrl($this->DeleteUrl)) . "\">" . $Language->phrase("DeleteLink") . "</a>";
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
                    $link = "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_be_beneficiolist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button></li>";
                    if ($link != "") {
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_be_beneficiolist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button>";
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
        $option = $options["addedit"];

        // Add
        $item = &$option->add("add");
        $addcaption = HtmlTitle($Language->phrase("AddLink"));
        $item->Body = "<a class=\"ew-add-edit ew-add\" title=\"" . $addcaption . "\" data-caption=\"" . $addcaption . "\" href=\"" . HtmlEncode(GetUrl($this->AddUrl)) . "\">" . $Language->phrase("AddLink") . "</a>";
        $item->Visible = $this->AddUrl != "" && $Security->canAdd();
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
            $option->add("IDnumeroAta", $this->createColumnOption("IDnumeroAta"));
            $option->add("pagProcesso", $this->createColumnOption("pagProcesso"));
            $option->add("IDnumeroProcesso", $this->createColumnOption("IDnumeroProcesso"));
            $option->add("IDnumeroProcessoPai", $this->createColumnOption("IDnumeroProcessoPai"));
            $option->add("IDcomissao", $this->createColumnOption("IDcomissao"));
            $option->add("IDnomeBenefPF", $this->createColumnOption("IDnomeBenefPF"));
            $option->add("IDinstit_VinculPF", $this->createColumnOption("IDinstit_VinculPF"));
            $option->add("IDlocaliz_InstitVinculPF", $this->createColumnOption("IDlocaliz_InstitVinculPF"));
            $option->add("IDinstit_BenefPJ", $this->createColumnOption("IDinstit_BenefPJ"));
            $option->add("IDlocaliz_Instit_BenefPJ", $this->createColumnOption("IDlocaliz_Instit_BenefPJ"));
            $option->add("IDnomeSolic", $this->createColumnOption("IDnomeSolic"));
            $option->add("IDinstit_VinculSolic", $this->createColumnOption("IDinstit_VinculSolic"));
            $option->add("IDlocaliz_InstitVinculSolic", $this->createColumnOption("IDlocaliz_InstitVinculSolic"));
            $option->add("IDbenefDeliberacaoTipo", $this->createColumnOption("IDbenefDeliberacaoTipo"));
            $option->add("benefDeliberacaoDescricao", $this->createColumnOption("benefDeliberacaoDescricao"));
            $option->add("IDbenefTipo", $this->createColumnOption("IDbenefTipo"));
            $option->add("IDbenefBolsaCategoria", $this->createColumnOption("IDbenefBolsaCategoria"));
            $option->add("IDbenefBolsaNivel", $this->createColumnOption("IDbenefBolsaNivel"));
            $option->add("IDbenefAuxilioCategoria", $this->createColumnOption("IDbenefAuxilioCategoria"));
            $option->add("benefAuxilioNomeEvento", $this->createColumnOption("benefAuxilioNomeEvento"));
            $option->add("benefQuantidade", $this->createColumnOption("benefQuantidade"));
            $option->add("benefValorMensal", $this->createColumnOption("benefValorMensal"));
            $option->add("benefComplMensal", $this->createColumnOption("benefComplMensal"));
            $option->add("benefDuracao", $this->createColumnOption("benefDuracao"));
            $option->add("IDbenefBolsaMoeda", $this->createColumnOption("IDbenefBolsaMoeda"));
            $option->add("benefBolsaMontante", $this->createColumnOption("benefBolsaMontante"));
            $option->add("IDbenefAuxilioMoeda", $this->createColumnOption("IDbenefAuxilioMoeda"));
            $option->add("benefAuxilioMontante", $this->createColumnOption("benefAuxilioMontante"));
            $option->add("IDnomeOrient", $this->createColumnOption("IDnomeOrient"));
            $option->add("IDinstit_VinculOrient", $this->createColumnOption("IDinstit_VinculOrient"));
            $option->add("IDlocaliz_InstitVinculOrient", $this->createColumnOption("IDlocaliz_InstitVinculOrient"));
            $option->add("IDbenefViagemOrigem", $this->createColumnOption("IDbenefViagemOrigem"));
            $option->add("IDbenefViagemDestino", $this->createColumnOption("IDbenefViagemDestino"));
            $option->add("IDbenefViagemTipoTrecho", $this->createColumnOption("IDbenefViagemTipoTrecho"));
            $option->add("IDbenefViagemPassagemMoeda", $this->createColumnOption("IDbenefViagemPassagemMoeda"));
            $option->add("benefViagemPassagemValor", $this->createColumnOption("benefViagemPassagemValor"));
            $option->add("IDinstit_Visitada", $this->createColumnOption("IDinstit_Visitada"));
            $option->add("IDinstitVisitada_local", $this->createColumnOption("IDinstitVisitada_local"));
            $option->add("IDinstit_Ministrante", $this->createColumnOption("IDinstit_Ministrante"));
            $option->add("IDinstitMinistrante_local", $this->createColumnOption("IDinstitMinistrante_local"));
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
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fp_be_beneficiosrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fp_be_beneficiosrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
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
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fp_be_beneficiolist"' . $listaction->toDataAttrs() . '>' . $icon . '</button>';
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

        // IDnumeroAta
        if ($this->IDnumeroAta->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnumeroAta->AdvancedSearch->SearchValue != "" || $this->IDnumeroAta->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDnumeroProcesso
        if ($this->IDnumeroProcesso->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnumeroProcesso->AdvancedSearch->SearchValue != "" || $this->IDnumeroProcesso->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDcomissao
        if ($this->IDcomissao->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDcomissao->AdvancedSearch->SearchValue != "" || $this->IDcomissao->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDnomeBenefPF
        if ($this->IDnomeBenefPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnomeBenefPF->AdvancedSearch->SearchValue != "" || $this->IDnomeBenefPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstit_VinculPF
        if ($this->IDinstit_VinculPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_VinculPF->AdvancedSearch->SearchValue != "" || $this->IDinstit_VinculPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDlocaliz_InstitVinculPF
        if ($this->IDlocaliz_InstitVinculPF->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue != "" || $this->IDlocaliz_InstitVinculPF->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstit_BenefPJ
        if ($this->IDinstit_BenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_BenefPJ->AdvancedSearch->SearchValue != "" || $this->IDinstit_BenefPJ->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDlocaliz_Instit_BenefPJ
        if ($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue != "" || $this->IDlocaliz_Instit_BenefPJ->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDnomeSolic
        if ($this->IDnomeSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnomeSolic->AdvancedSearch->SearchValue != "" || $this->IDnomeSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstit_VinculSolic
        if ($this->IDinstit_VinculSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_VinculSolic->AdvancedSearch->SearchValue != "" || $this->IDinstit_VinculSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDlocaliz_InstitVinculSolic
        if ($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue != "" || $this->IDlocaliz_InstitVinculSolic->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefDeliberacaoTipo
        if ($this->IDbenefDeliberacaoTipo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue != "" || $this->IDbenefDeliberacaoTipo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDbenefTipo
        if ($this->IDbenefTipo->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefTipo->AdvancedSearch->SearchValue != "" || $this->IDbenefTipo->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefBolsaCategoria
        if ($this->IDbenefBolsaCategoria->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue != "" || $this->IDbenefBolsaCategoria->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefBolsaNivel
        if ($this->IDbenefBolsaNivel->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefBolsaNivel->AdvancedSearch->SearchValue != "" || $this->IDbenefBolsaNivel->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefAuxilioCategoria
        if ($this->IDbenefAuxilioCategoria->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue != "" || $this->IDbenefAuxilioCategoria->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDbenefBolsaMoeda
        if ($this->IDbenefBolsaMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue != "" || $this->IDbenefBolsaMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDbenefAuxilioMoeda
        if ($this->IDbenefAuxilioMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue != "" || $this->IDbenefAuxilioMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDnomeOrient
        if ($this->IDnomeOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDnomeOrient->AdvancedSearch->SearchValue != "" || $this->IDnomeOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstit_VinculOrient
        if ($this->IDinstit_VinculOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_VinculOrient->AdvancedSearch->SearchValue != "" || $this->IDinstit_VinculOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDlocaliz_InstitVinculOrient
        if ($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue != "" || $this->IDlocaliz_InstitVinculOrient->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefViagemOrigem
        if ($this->IDbenefViagemOrigem->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefViagemOrigem->AdvancedSearch->SearchValue != "" || $this->IDbenefViagemOrigem->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefViagemDestino
        if ($this->IDbenefViagemDestino->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefViagemDestino->AdvancedSearch->SearchValue != "" || $this->IDbenefViagemDestino->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefViagemTipoTrecho
        if ($this->IDbenefViagemTipoTrecho->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue != "" || $this->IDbenefViagemTipoTrecho->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDbenefViagemPassagemMoeda
        if ($this->IDbenefViagemPassagemMoeda->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue != "" || $this->IDbenefViagemPassagemMoeda->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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

        // IDinstit_Visitada
        if ($this->IDinstit_Visitada->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_Visitada->AdvancedSearch->SearchValue != "" || $this->IDinstit_Visitada->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstitVisitada_local
        if ($this->IDinstitVisitada_local->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstitVisitada_local->AdvancedSearch->SearchValue != "" || $this->IDinstitVisitada_local->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstit_Ministrante
        if ($this->IDinstit_Ministrante->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstit_Ministrante->AdvancedSearch->SearchValue != "" || $this->IDinstit_Ministrante->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
                $this->Command = "search";
            }
        }

        // IDinstitMinistrante_local
        if ($this->IDinstitMinistrante_local->AdvancedSearch->get()) {
            $hasValue = true;
            if (($this->IDinstitMinistrante_local->AdvancedSearch->SearchValue != "" || $this->IDinstitMinistrante_local->AdvancedSearch->SearchValue2 != "") && $this->Command == "") {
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
        $this->IDnumeroAta->setDbValue($row['IDnumeroAta']);
        $this->pagProcesso->setDbValue($row['pagProcesso']);
        $this->IDnumeroProcesso->setDbValue($row['IDnumeroProcesso']);
        $this->IDnumeroProcessoPai->setDbValue($row['IDnumeroProcessoPai']);
        $this->IDcomissao->setDbValue($row['IDcomissao']);
        $this->IDsetor->setDbValue($row['IDsetor']);
        $this->IDnomeBenefPF->setDbValue($row['IDnomeBenefPF']);
        $this->IDinstit_VinculPF->setDbValue($row['IDinstit_VinculPF']);
        $this->IDlocaliz_InstitVinculPF->setDbValue($row['IDlocaliz_InstitVinculPF']);
        $this->IDinstit_BenefPJ->setDbValue($row['IDinstit_BenefPJ']);
        $this->IDlocaliz_Instit_BenefPJ->setDbValue($row['IDlocaliz_Instit_BenefPJ']);
        $this->IDnomeSolic->setDbValue($row['IDnomeSolic']);
        $this->IDinstit_VinculSolic->setDbValue($row['IDinstit_VinculSolic']);
        $this->IDlocaliz_InstitVinculSolic->setDbValue($row['IDlocaliz_InstitVinculSolic']);
        $this->IDbenefDeliberacaoTipo->setDbValue($row['IDbenefDeliberacaoTipo']);
        $this->benefDeliberacaoDescricao->setDbValue($row['benefDeliberacaoDescricao']);
        $this->IDbenefTipo->setDbValue($row['IDbenefTipo']);
        $this->IDbenefBolsaCategoria->setDbValue($row['IDbenefBolsaCategoria']);
        $this->IDbenefBolsaNivel->setDbValue($row['IDbenefBolsaNivel']);
        $this->IDbenefAuxilioCategoria->setDbValue($row['IDbenefAuxilioCategoria']);
        $this->benefAuxilioNomeEvento->setDbValue($row['benefAuxilioNomeEvento']);
        $this->benefQuantidade->setDbValue($row['benefQuantidade']);
        $this->benefValorMensal->setDbValue($row['benefValorMensal']);
        $this->benefComplMensal->setDbValue($row['benefComplMensal']);
        $this->benefDuracao->setDbValue($row['benefDuracao']);
        $this->IDbenefBolsaMoeda->setDbValue($row['IDbenefBolsaMoeda']);
        $this->benefBolsaMontante->setDbValue($row['benefBolsaMontante']);
        $this->IDbenefAuxilioMoeda->setDbValue($row['IDbenefAuxilioMoeda']);
        $this->benefAuxilioMontante->setDbValue($row['benefAuxilioMontante']);
        $this->IDnomeOrient->setDbValue($row['IDnomeOrient']);
        $this->IDinstit_VinculOrient->setDbValue($row['IDinstit_VinculOrient']);
        $this->IDlocaliz_InstitVinculOrient->setDbValue($row['IDlocaliz_InstitVinculOrient']);
        $this->IDbenefViagemOrigem->setDbValue($row['IDbenefViagemOrigem']);
        $this->IDbenefViagemDestino->setDbValue($row['IDbenefViagemDestino']);
        $this->IDbenefViagemTipoTrecho->setDbValue($row['IDbenefViagemTipoTrecho']);
        $this->IDbenefViagemPassagemMoeda->setDbValue($row['IDbenefViagemPassagemMoeda']);
        $this->benefViagemPassagemValor->setDbValue($row['benefViagemPassagemValor']);
        $this->IDinstit_Visitada->setDbValue($row['IDinstit_Visitada']);
        $this->IDinstitVisitada_local->setDbValue($row['IDinstitVisitada_local']);
        $this->IDinstit_Ministrante->setDbValue($row['IDinstit_Ministrante']);
        $this->IDinstitMinistrante_local->setDbValue($row['IDinstitMinistrante_local']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idGeral'] = $this->idGeral->DefaultValue;
        $row['ano'] = $this->ano->DefaultValue;
        $row['seqAno'] = $this->seqAno->DefaultValue;
        $row['IDnumeroAta'] = $this->IDnumeroAta->DefaultValue;
        $row['pagProcesso'] = $this->pagProcesso->DefaultValue;
        $row['IDnumeroProcesso'] = $this->IDnumeroProcesso->DefaultValue;
        $row['IDnumeroProcessoPai'] = $this->IDnumeroProcessoPai->DefaultValue;
        $row['IDcomissao'] = $this->IDcomissao->DefaultValue;
        $row['IDsetor'] = $this->IDsetor->DefaultValue;
        $row['IDnomeBenefPF'] = $this->IDnomeBenefPF->DefaultValue;
        $row['IDinstit_VinculPF'] = $this->IDinstit_VinculPF->DefaultValue;
        $row['IDlocaliz_InstitVinculPF'] = $this->IDlocaliz_InstitVinculPF->DefaultValue;
        $row['IDinstit_BenefPJ'] = $this->IDinstit_BenefPJ->DefaultValue;
        $row['IDlocaliz_Instit_BenefPJ'] = $this->IDlocaliz_Instit_BenefPJ->DefaultValue;
        $row['IDnomeSolic'] = $this->IDnomeSolic->DefaultValue;
        $row['IDinstit_VinculSolic'] = $this->IDinstit_VinculSolic->DefaultValue;
        $row['IDlocaliz_InstitVinculSolic'] = $this->IDlocaliz_InstitVinculSolic->DefaultValue;
        $row['IDbenefDeliberacaoTipo'] = $this->IDbenefDeliberacaoTipo->DefaultValue;
        $row['benefDeliberacaoDescricao'] = $this->benefDeliberacaoDescricao->DefaultValue;
        $row['IDbenefTipo'] = $this->IDbenefTipo->DefaultValue;
        $row['IDbenefBolsaCategoria'] = $this->IDbenefBolsaCategoria->DefaultValue;
        $row['IDbenefBolsaNivel'] = $this->IDbenefBolsaNivel->DefaultValue;
        $row['IDbenefAuxilioCategoria'] = $this->IDbenefAuxilioCategoria->DefaultValue;
        $row['benefAuxilioNomeEvento'] = $this->benefAuxilioNomeEvento->DefaultValue;
        $row['benefQuantidade'] = $this->benefQuantidade->DefaultValue;
        $row['benefValorMensal'] = $this->benefValorMensal->DefaultValue;
        $row['benefComplMensal'] = $this->benefComplMensal->DefaultValue;
        $row['benefDuracao'] = $this->benefDuracao->DefaultValue;
        $row['IDbenefBolsaMoeda'] = $this->IDbenefBolsaMoeda->DefaultValue;
        $row['benefBolsaMontante'] = $this->benefBolsaMontante->DefaultValue;
        $row['IDbenefAuxilioMoeda'] = $this->IDbenefAuxilioMoeda->DefaultValue;
        $row['benefAuxilioMontante'] = $this->benefAuxilioMontante->DefaultValue;
        $row['IDnomeOrient'] = $this->IDnomeOrient->DefaultValue;
        $row['IDinstit_VinculOrient'] = $this->IDinstit_VinculOrient->DefaultValue;
        $row['IDlocaliz_InstitVinculOrient'] = $this->IDlocaliz_InstitVinculOrient->DefaultValue;
        $row['IDbenefViagemOrigem'] = $this->IDbenefViagemOrigem->DefaultValue;
        $row['IDbenefViagemDestino'] = $this->IDbenefViagemDestino->DefaultValue;
        $row['IDbenefViagemTipoTrecho'] = $this->IDbenefViagemTipoTrecho->DefaultValue;
        $row['IDbenefViagemPassagemMoeda'] = $this->IDbenefViagemPassagemMoeda->DefaultValue;
        $row['benefViagemPassagemValor'] = $this->benefViagemPassagemValor->DefaultValue;
        $row['IDinstit_Visitada'] = $this->IDinstit_Visitada->DefaultValue;
        $row['IDinstitVisitada_local'] = $this->IDinstitVisitada_local->DefaultValue;
        $row['IDinstit_Ministrante'] = $this->IDinstit_Ministrante->DefaultValue;
        $row['IDinstitMinistrante_local'] = $this->IDinstitMinistrante_local->DefaultValue;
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

        // IDnumeroAta

        // pagProcesso

        // IDnumeroProcesso

        // IDnumeroProcessoPai

        // IDcomissao

        // IDsetor
        $this->IDsetor->CellCssStyle = "white-space: nowrap;";

        // IDnomeBenefPF

        // IDinstit_VinculPF

        // IDlocaliz_InstitVinculPF

        // IDinstit_BenefPJ

        // IDlocaliz_Instit_BenefPJ

        // IDnomeSolic

        // IDinstit_VinculSolic

        // IDlocaliz_InstitVinculSolic

        // IDbenefDeliberacaoTipo

        // benefDeliberacaoDescricao

        // IDbenefTipo

        // IDbenefBolsaCategoria

        // IDbenefBolsaNivel

        // IDbenefAuxilioCategoria

        // benefAuxilioNomeEvento

        // benefQuantidade

        // benefValorMensal

        // benefComplMensal

        // benefDuracao

        // IDbenefBolsaMoeda

        // benefBolsaMontante

        // IDbenefAuxilioMoeda

        // benefAuxilioMontante

        // IDnomeOrient

        // IDinstit_VinculOrient

        // IDlocaliz_InstitVinculOrient

        // IDbenefViagemOrigem

        // IDbenefViagemDestino

        // IDbenefViagemTipoTrecho

        // IDbenefViagemPassagemMoeda

        // benefViagemPassagemValor

        // IDinstit_Visitada

        // IDinstitVisitada_local

        // IDinstit_Ministrante

        // IDinstitMinistrante_local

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
            if (!$this->isExport()) {
                $this->benefDeliberacaoDescricao->ViewValue = $this->highlightValue($this->benefDeliberacaoDescricao);
            }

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

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->setupEditAttributes();
            $this->IDnumeroProcessoPai->EditCustomAttributes = "";
            $this->IDnumeroProcessoPai->EditValue = HtmlEncode($this->IDnumeroProcessoPai->AdvancedSearch->SearchValue);

            // IDcomissao
            $this->IDcomissao->setupEditAttributes();
            $this->IDcomissao->EditCustomAttributes = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->setupEditAttributes();
            $this->IDnomeBenefPF->EditCustomAttributes = "";
            $this->IDnomeBenefPF->EditValue = HtmlEncode($this->IDnomeBenefPF->AdvancedSearch->SearchValue);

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

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->setupEditAttributes();
            $this->IDinstit_BenefPJ->EditCustomAttributes = "";

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->setupEditAttributes();
            $this->IDlocaliz_Instit_BenefPJ->EditCustomAttributes = "";

            // IDnomeSolic
            $this->IDnomeSolic->setupEditAttributes();
            $this->IDnomeSolic->EditCustomAttributes = "";
            $this->IDnomeSolic->EditValue = HtmlEncode($this->IDnomeSolic->AdvancedSearch->SearchValue);

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->setupEditAttributes();
            $this->IDinstit_VinculSolic->EditCustomAttributes = "";

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->setupEditAttributes();
            $this->IDlocaliz_InstitVinculSolic->EditCustomAttributes = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->setupEditAttributes();
            $this->IDbenefDeliberacaoTipo->EditCustomAttributes = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->setupEditAttributes();
            $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
            $this->benefDeliberacaoDescricao->EditValue = HtmlEncode($this->benefDeliberacaoDescricao->AdvancedSearch->SearchValue);

            // IDbenefTipo
            $this->IDbenefTipo->setupEditAttributes();
            $this->IDbenefTipo->EditCustomAttributes = "";

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->setupEditAttributes();
            $this->IDbenefBolsaCategoria->EditCustomAttributes = "";

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->setupEditAttributes();
            $this->IDbenefBolsaNivel->EditCustomAttributes = "";

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->setupEditAttributes();
            $this->IDbenefAuxilioCategoria->EditCustomAttributes = "";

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

            // benefBolsaMontante
            $this->benefBolsaMontante->setupEditAttributes();
            $this->benefBolsaMontante->EditCustomAttributes = "";
            $this->benefBolsaMontante->EditValue = HtmlEncode($this->benefBolsaMontante->AdvancedSearch->SearchValue);

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->setupEditAttributes();
            $this->IDbenefAuxilioMoeda->EditCustomAttributes = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->setupEditAttributes();
            $this->benefAuxilioMontante->EditCustomAttributes = "";
            $this->benefAuxilioMontante->EditValue = HtmlEncode($this->benefAuxilioMontante->AdvancedSearch->SearchValue);

            // IDnomeOrient
            $this->IDnomeOrient->setupEditAttributes();
            $this->IDnomeOrient->EditCustomAttributes = "";
            $this->IDnomeOrient->EditValue = HtmlEncode($this->IDnomeOrient->AdvancedSearch->SearchValue);

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->setupEditAttributes();
            $this->IDinstit_VinculOrient->EditCustomAttributes = "";

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->setupEditAttributes();
            $this->IDlocaliz_InstitVinculOrient->EditCustomAttributes = "";

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->setupEditAttributes();
            $this->IDbenefViagemOrigem->EditCustomAttributes = "";

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->setupEditAttributes();
            $this->IDbenefViagemDestino->EditCustomAttributes = "";

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->setupEditAttributes();
            $this->IDbenefViagemTipoTrecho->EditCustomAttributes = "";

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

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->setupEditAttributes();
            $this->IDinstitVisitada_local->EditCustomAttributes = "";

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->setupEditAttributes();
            $this->IDinstit_Ministrante->EditCustomAttributes = "";

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->setupEditAttributes();
            $this->IDinstitMinistrante_local->EditCustomAttributes = "";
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
        if (!CheckInteger($this->IDinstit_VinculPF->AdvancedSearch->SearchValue)) {
            $this->IDinstit_VinculPF->addErrorMessage($this->IDinstit_VinculPF->getErrorMessage(false));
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

    // Set up search options
    protected function setupSearchOptions()
    {
        global $Language, $Security;
        $pageUrl = $this->pageUrl(false);
        $this->SearchOptions = new ListOptions(["TagClassName" => "ew-search-option"]);

        // Search button
        $item = &$this->SearchOptions->add("searchtoggle");
        $searchToggleClass = ($this->SearchWhere != "") ? " active" : " active";
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fp_be_beneficiosrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
        $item->Visible = true;

        // Show all button
        $item = &$this->SearchOptions->add("showall");
        $item->Body = "<a class=\"btn btn-default ew-show-all\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" href=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        $item->Visible = ($this->SearchWhere != $this->DefaultSearchWhere && $this->SearchWhere != "0=101");

        // Advanced search button
        $item = &$this->SearchOptions->add("advancedsearch");
        $item->Body = "<a class=\"btn btn-default ew-advanced-search\" title=\"" . $Language->phrase("AdvancedSearch") . "\" data-caption=\"" . $Language->phrase("AdvancedSearch") . "\" href=\"pbebeneficiosearch\">" . $Language->phrase("AdvancedSearchBtn") . "</a>";
        $item->Visible = true;

        // Search highlight button
        $item = &$this->SearchOptions->add("searchhighlight");
        $item->Body = "<a class=\"btn btn-default ew-highlight active\" role=\"button\" title=\"" . $Language->phrase("Highlight") . "\" data-caption=\"" . $Language->phrase("Highlight") . "\" data-ew-action=\"highlight\" data-form=\"fp_be_beneficiosrch\" data-name=\"" . $this->highlightName() . "\">" . $Language->phrase("HighlightBtn") . "</a>";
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
