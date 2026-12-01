<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PExPlanilhaList extends PExPlanilha
{
    use MessagesTrait;

    // Page ID
    public $PageID = "list";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_ex_planilha';

    // Page object name
    public $PageObjName = "PExPlanilhaList";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_ex_planilhalist";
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

        // Table object (p_ex_planilha)
        if (!isset($GLOBALS["p_ex_planilha"]) || get_class($GLOBALS["p_ex_planilha"]) == PROJECT_NAMESPACE . "p_ex_planilha") {
            $GLOBALS["p_ex_planilha"] = &$this;
        }

        // Page URL
        $pageUrl = $this->pageUrl(false);

        // Initialize URLs
        $this->AddUrl = "pexplanilhaadd";
        $this->InlineAddUrl = $pageUrl . "action=add";
        $this->GridAddUrl = $pageUrl . "action=gridadd";
        $this->GridEditUrl = $pageUrl . "action=gridedit";
        $this->MultiDeleteUrl = "pexplanilhadelete";
        $this->MultiUpdateUrl = "pexplanilhaupdate";

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_ex_planilha');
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
                $tbl = Container("p_ex_planilha");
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
        $this->observbenef->Visible = false;
        $this->numeroAta->setVisibility();
        $this->dataAta->setVisibility();
        $this->paginaProcesso->setVisibility();
        $this->numeroProcesso->setVisibility();
        $this->processoPai->setVisibility();
        $this->comissao->setVisibility();
        $this->setor->setVisibility();
        $this->nomeBenefPF->setVisibility();
        $this->sexoBenefPF->setVisibility();
        $this->institN1VinculPF->setVisibility();
        $this->institN2VinculPF->setVisibility();
        $this->institN3VinculPF->setVisibility();
        $this->localizBrasilInstitVinculPF->setVisibility();
        $this->localizExtInstitVinculPF->setVisibility();
        $this->institN1BenefPJ->setVisibility();
        $this->institN2BenefPJ->setVisibility();
        $this->institN3BenefPJ->setVisibility();
        $this->localizBrasilInstitBenefPJ->setVisibility();
        $this->localizExtInstitBenefPJ->setVisibility();
        $this->nomeSolic->setVisibility();
        $this->sexoSolic->setVisibility();
        $this->institN1VinculSolic->setVisibility();
        $this->institN2VinculSolic->setVisibility();
        $this->institN3VinculSolic->setVisibility();
        $this->localizBrasilInstitVinculSolic->setVisibility();
        $this->localizExtInstitVinculSolic->setVisibility();
        $this->benefDeliberacaoTipo->setVisibility();
        $this->benefDeliberacaoDescricao->Visible = false;
        $this->benefTipo->setVisibility();
        $this->benefBolsaCategoria->setVisibility();
        $this->benefBolsaNivel->setVisibility();
        $this->benefAuxilioCategoria->setVisibility();
        $this->benefAuxilioNomeEvento->setVisibility();
        $this->benefQuantidade->setVisibility();
        $this->benefValorMensal->setVisibility();
        $this->benefComplementoMensal->setVisibility();
        $this->benefDuracao->setVisibility();
        $this->benefBolsaMoeda->setVisibility();
        $this->benefBolsaMontante->setVisibility();
        $this->benefAuxilioMoeda->setVisibility();
        $this->benefAuxilioMontante->setVisibility();
        $this->nomeOrient->setVisibility();
        $this->sexoOrient->setVisibility();
        $this->institN1VinculOrient->setVisibility();
        $this->institN2VinculOrient->setVisibility();
        $this->institN3VinculOrient->setVisibility();
        $this->benefViagemBrasilOuExt->setVisibility();
        $this->localizBrasilInstitVinculOrient->setVisibility();
        $this->localizExtInstitVinculOrient->setVisibility();
        $this->benefViagemOrigemBrasilUF->setVisibility();
        $this->benefViagemOrigemBrasilCidade->setVisibility();
        $this->benefViagemOrigemExtPais->setVisibility();
        $this->benefViagemOrigemExtCidade->setVisibility();
        $this->benefViagemDestinoBrasilOuExt->setVisibility();
        $this->benefViagemDestinoBrasilUF->setVisibility();
        $this->benefViagemDestinoBrasilCidade->setVisibility();
        $this->benefViagemDestinoExtPais->setVisibility();
        $this->benefViagemDestinoExtCidade->setVisibility();
        $this->benefViagemTipoTrecho->setVisibility();
        $this->benefViagemPassagemMoeda->setVisibility();
        $this->benefViagemPassagemValor->setVisibility();
        $this->institN1Visitada->setVisibility();
        $this->institN2Visitada->setVisibility();
        $this->institN3Visitada->setVisibility();
        $this->institVisitadaBrasilOuExt->setVisibility();
        $this->institVisitadaBrasilCidade->setVisibility();
        $this->institVisitadaBrasilUF->setVisibility();
        $this->institVisitadaExtPais->setVisibility();
        $this->institVisitadaExtCidade->setVisibility();
        $this->institN1Ministrante->setVisibility();
        $this->institN2Ministrante->setVisibility();
        $this->institN3Ministrante->setVisibility();
        $this->institMinistranteBrasilOuExt->setVisibility();
        $this->institMinistranteBrasilUF->setVisibility();
        $this->institMinistranteBrasilCidade->setVisibility();
        $this->institMinistranteExtPais->setVisibility();
        $this->institMinistranteExtCidade->setVisibility();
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

            // Get basic search values
            $this->loadBasicSearchValues();

            // Process filter list
            if ($this->processFilterList()) {
                $this->terminate();
                return;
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
        $filterList = Concat($filterList, $this->idGeral->AdvancedSearch->toJson(), ","); // Field idGeral
        $filterList = Concat($filterList, $this->ano->AdvancedSearch->toJson(), ","); // Field ano
        $filterList = Concat($filterList, $this->seqAno->AdvancedSearch->toJson(), ","); // Field seqAno
        $filterList = Concat($filterList, $this->observbenef->AdvancedSearch->toJson(), ","); // Field observbenef
        $filterList = Concat($filterList, $this->numeroAta->AdvancedSearch->toJson(), ","); // Field numeroAta
        $filterList = Concat($filterList, $this->dataAta->AdvancedSearch->toJson(), ","); // Field dataAta
        $filterList = Concat($filterList, $this->paginaProcesso->AdvancedSearch->toJson(), ","); // Field paginaProcesso
        $filterList = Concat($filterList, $this->numeroProcesso->AdvancedSearch->toJson(), ","); // Field numeroProcesso
        $filterList = Concat($filterList, $this->processoPai->AdvancedSearch->toJson(), ","); // Field processoPai
        $filterList = Concat($filterList, $this->comissao->AdvancedSearch->toJson(), ","); // Field comissao
        $filterList = Concat($filterList, $this->setor->AdvancedSearch->toJson(), ","); // Field setor
        $filterList = Concat($filterList, $this->nomeBenefPF->AdvancedSearch->toJson(), ","); // Field nomeBenefPF
        $filterList = Concat($filterList, $this->sexoBenefPF->AdvancedSearch->toJson(), ","); // Field sexoBenefPF
        $filterList = Concat($filterList, $this->institN1VinculPF->AdvancedSearch->toJson(), ","); // Field institN1VinculPF
        $filterList = Concat($filterList, $this->institN2VinculPF->AdvancedSearch->toJson(), ","); // Field institN2VinculPF
        $filterList = Concat($filterList, $this->institN3VinculPF->AdvancedSearch->toJson(), ","); // Field institN3VinculPF
        $filterList = Concat($filterList, $this->localizBrasilInstitVinculPF->AdvancedSearch->toJson(), ","); // Field localizBrasilInstitVinculPF
        $filterList = Concat($filterList, $this->localizExtInstitVinculPF->AdvancedSearch->toJson(), ","); // Field localizExtInstitVinculPF
        $filterList = Concat($filterList, $this->institN1BenefPJ->AdvancedSearch->toJson(), ","); // Field institN1BenefPJ
        $filterList = Concat($filterList, $this->institN2BenefPJ->AdvancedSearch->toJson(), ","); // Field institN2BenefPJ
        $filterList = Concat($filterList, $this->institN3BenefPJ->AdvancedSearch->toJson(), ","); // Field institN3BenefPJ
        $filterList = Concat($filterList, $this->localizBrasilInstitBenefPJ->AdvancedSearch->toJson(), ","); // Field localizBrasilInstitBenefPJ
        $filterList = Concat($filterList, $this->localizExtInstitBenefPJ->AdvancedSearch->toJson(), ","); // Field localizExtInstitBenefPJ
        $filterList = Concat($filterList, $this->nomeSolic->AdvancedSearch->toJson(), ","); // Field nomeSolic
        $filterList = Concat($filterList, $this->sexoSolic->AdvancedSearch->toJson(), ","); // Field sexoSolic
        $filterList = Concat($filterList, $this->institN1VinculSolic->AdvancedSearch->toJson(), ","); // Field institN1VinculSolic
        $filterList = Concat($filterList, $this->institN2VinculSolic->AdvancedSearch->toJson(), ","); // Field institN2VinculSolic
        $filterList = Concat($filterList, $this->institN3VinculSolic->AdvancedSearch->toJson(), ","); // Field institN3VinculSolic
        $filterList = Concat($filterList, $this->localizBrasilInstitVinculSolic->AdvancedSearch->toJson(), ","); // Field localizBrasilInstitVinculSolic
        $filterList = Concat($filterList, $this->localizExtInstitVinculSolic->AdvancedSearch->toJson(), ","); // Field localizExtInstitVinculSolic
        $filterList = Concat($filterList, $this->benefDeliberacaoTipo->AdvancedSearch->toJson(), ","); // Field benefDeliberacaoTipo
        $filterList = Concat($filterList, $this->benefDeliberacaoDescricao->AdvancedSearch->toJson(), ","); // Field benefDeliberacaoDescricao
        $filterList = Concat($filterList, $this->benefTipo->AdvancedSearch->toJson(), ","); // Field benefTipo
        $filterList = Concat($filterList, $this->benefBolsaCategoria->AdvancedSearch->toJson(), ","); // Field benefBolsaCategoria
        $filterList = Concat($filterList, $this->benefBolsaNivel->AdvancedSearch->toJson(), ","); // Field benefBolsaNivel
        $filterList = Concat($filterList, $this->benefAuxilioCategoria->AdvancedSearch->toJson(), ","); // Field benefAuxilioCategoria
        $filterList = Concat($filterList, $this->benefAuxilioNomeEvento->AdvancedSearch->toJson(), ","); // Field benefAuxilioNomeEvento
        $filterList = Concat($filterList, $this->benefQuantidade->AdvancedSearch->toJson(), ","); // Field benefQuantidade
        $filterList = Concat($filterList, $this->benefValorMensal->AdvancedSearch->toJson(), ","); // Field benefValorMensal
        $filterList = Concat($filterList, $this->benefComplementoMensal->AdvancedSearch->toJson(), ","); // Field benefComplementoMensal
        $filterList = Concat($filterList, $this->benefDuracao->AdvancedSearch->toJson(), ","); // Field benefDuracao
        $filterList = Concat($filterList, $this->benefBolsaMoeda->AdvancedSearch->toJson(), ","); // Field benefBolsaMoeda
        $filterList = Concat($filterList, $this->benefBolsaMontante->AdvancedSearch->toJson(), ","); // Field benefBolsaMontante
        $filterList = Concat($filterList, $this->benefAuxilioMoeda->AdvancedSearch->toJson(), ","); // Field benefAuxilioMoeda
        $filterList = Concat($filterList, $this->benefAuxilioMontante->AdvancedSearch->toJson(), ","); // Field benefAuxilioMontante
        $filterList = Concat($filterList, $this->nomeOrient->AdvancedSearch->toJson(), ","); // Field nomeOrient
        $filterList = Concat($filterList, $this->sexoOrient->AdvancedSearch->toJson(), ","); // Field sexoOrient
        $filterList = Concat($filterList, $this->institN1VinculOrient->AdvancedSearch->toJson(), ","); // Field institN1VinculOrient
        $filterList = Concat($filterList, $this->institN2VinculOrient->AdvancedSearch->toJson(), ","); // Field institN2VinculOrient
        $filterList = Concat($filterList, $this->institN3VinculOrient->AdvancedSearch->toJson(), ","); // Field institN3VinculOrient
        $filterList = Concat($filterList, $this->benefViagemBrasilOuExt->AdvancedSearch->toJson(), ","); // Field benefViagemBrasilOuExt
        $filterList = Concat($filterList, $this->localizBrasilInstitVinculOrient->AdvancedSearch->toJson(), ","); // Field localizBrasilInstitVinculOrient
        $filterList = Concat($filterList, $this->localizExtInstitVinculOrient->AdvancedSearch->toJson(), ","); // Field localizExtInstitVinculOrient
        $filterList = Concat($filterList, $this->benefViagemOrigemBrasilUF->AdvancedSearch->toJson(), ","); // Field benefViagemOrigemBrasilUF
        $filterList = Concat($filterList, $this->benefViagemOrigemBrasilCidade->AdvancedSearch->toJson(), ","); // Field benefViagemOrigemBrasilCidade
        $filterList = Concat($filterList, $this->benefViagemOrigemExtPais->AdvancedSearch->toJson(), ","); // Field benefViagemOrigemExtPais
        $filterList = Concat($filterList, $this->benefViagemOrigemExtCidade->AdvancedSearch->toJson(), ","); // Field benefViagemOrigemExtCidade
        $filterList = Concat($filterList, $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->toJson(), ","); // Field benefViagemDestinoBrasilOuExt
        $filterList = Concat($filterList, $this->benefViagemDestinoBrasilUF->AdvancedSearch->toJson(), ","); // Field benefViagemDestinoBrasilUF
        $filterList = Concat($filterList, $this->benefViagemDestinoBrasilCidade->AdvancedSearch->toJson(), ","); // Field benefViagemDestinoBrasilCidade
        $filterList = Concat($filterList, $this->benefViagemDestinoExtPais->AdvancedSearch->toJson(), ","); // Field benefViagemDestinoExtPais
        $filterList = Concat($filterList, $this->benefViagemDestinoExtCidade->AdvancedSearch->toJson(), ","); // Field benefViagemDestinoExtCidade
        $filterList = Concat($filterList, $this->benefViagemTipoTrecho->AdvancedSearch->toJson(), ","); // Field benefViagemTipoTrecho
        $filterList = Concat($filterList, $this->benefViagemPassagemMoeda->AdvancedSearch->toJson(), ","); // Field benefViagemPassagemMoeda
        $filterList = Concat($filterList, $this->benefViagemPassagemValor->AdvancedSearch->toJson(), ","); // Field benefViagemPassagemValor
        $filterList = Concat($filterList, $this->institN1Visitada->AdvancedSearch->toJson(), ","); // Field institN1Visitada
        $filterList = Concat($filterList, $this->institN2Visitada->AdvancedSearch->toJson(), ","); // Field institN2Visitada
        $filterList = Concat($filterList, $this->institN3Visitada->AdvancedSearch->toJson(), ","); // Field institN3Visitada
        $filterList = Concat($filterList, $this->institVisitadaBrasilOuExt->AdvancedSearch->toJson(), ","); // Field institVisitadaBrasilOuExt
        $filterList = Concat($filterList, $this->institVisitadaBrasilCidade->AdvancedSearch->toJson(), ","); // Field institVisitadaBrasilCidade
        $filterList = Concat($filterList, $this->institVisitadaBrasilUF->AdvancedSearch->toJson(), ","); // Field institVisitadaBrasilUF
        $filterList = Concat($filterList, $this->institVisitadaExtPais->AdvancedSearch->toJson(), ","); // Field institVisitadaExtPais
        $filterList = Concat($filterList, $this->institVisitadaExtCidade->AdvancedSearch->toJson(), ","); // Field institVisitadaExtCidade
        $filterList = Concat($filterList, $this->institN1Ministrante->AdvancedSearch->toJson(), ","); // Field institN1Ministrante
        $filterList = Concat($filterList, $this->institN2Ministrante->AdvancedSearch->toJson(), ","); // Field institN2Ministrante
        $filterList = Concat($filterList, $this->institN3Ministrante->AdvancedSearch->toJson(), ","); // Field institN3Ministrante
        $filterList = Concat($filterList, $this->institMinistranteBrasilOuExt->AdvancedSearch->toJson(), ","); // Field institMinistranteBrasilOuExt
        $filterList = Concat($filterList, $this->institMinistranteBrasilUF->AdvancedSearch->toJson(), ","); // Field institMinistranteBrasilUF
        $filterList = Concat($filterList, $this->institMinistranteBrasilCidade->AdvancedSearch->toJson(), ","); // Field institMinistranteBrasilCidade
        $filterList = Concat($filterList, $this->institMinistranteExtPais->AdvancedSearch->toJson(), ","); // Field institMinistranteExtPais
        $filterList = Concat($filterList, $this->institMinistranteExtCidade->AdvancedSearch->toJson(), ","); // Field institMinistranteExtCidade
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
            $UserProfile->setSearchFilters(CurrentUserName(), "fp_ex_planilhasrch", $filters);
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

        // Field observbenef
        $this->observbenef->AdvancedSearch->SearchValue = @$filter["x_observbenef"];
        $this->observbenef->AdvancedSearch->SearchOperator = @$filter["z_observbenef"];
        $this->observbenef->AdvancedSearch->SearchCondition = @$filter["v_observbenef"];
        $this->observbenef->AdvancedSearch->SearchValue2 = @$filter["y_observbenef"];
        $this->observbenef->AdvancedSearch->SearchOperator2 = @$filter["w_observbenef"];
        $this->observbenef->AdvancedSearch->save();

        // Field numeroAta
        $this->numeroAta->AdvancedSearch->SearchValue = @$filter["x_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchOperator = @$filter["z_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchCondition = @$filter["v_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchValue2 = @$filter["y_numeroAta"];
        $this->numeroAta->AdvancedSearch->SearchOperator2 = @$filter["w_numeroAta"];
        $this->numeroAta->AdvancedSearch->save();

        // Field dataAta
        $this->dataAta->AdvancedSearch->SearchValue = @$filter["x_dataAta"];
        $this->dataAta->AdvancedSearch->SearchOperator = @$filter["z_dataAta"];
        $this->dataAta->AdvancedSearch->SearchCondition = @$filter["v_dataAta"];
        $this->dataAta->AdvancedSearch->SearchValue2 = @$filter["y_dataAta"];
        $this->dataAta->AdvancedSearch->SearchOperator2 = @$filter["w_dataAta"];
        $this->dataAta->AdvancedSearch->save();

        // Field paginaProcesso
        $this->paginaProcesso->AdvancedSearch->SearchValue = @$filter["x_paginaProcesso"];
        $this->paginaProcesso->AdvancedSearch->SearchOperator = @$filter["z_paginaProcesso"];
        $this->paginaProcesso->AdvancedSearch->SearchCondition = @$filter["v_paginaProcesso"];
        $this->paginaProcesso->AdvancedSearch->SearchValue2 = @$filter["y_paginaProcesso"];
        $this->paginaProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_paginaProcesso"];
        $this->paginaProcesso->AdvancedSearch->save();

        // Field numeroProcesso
        $this->numeroProcesso->AdvancedSearch->SearchValue = @$filter["x_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchOperator = @$filter["z_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchCondition = @$filter["v_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchValue2 = @$filter["y_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->SearchOperator2 = @$filter["w_numeroProcesso"];
        $this->numeroProcesso->AdvancedSearch->save();

        // Field processoPai
        $this->processoPai->AdvancedSearch->SearchValue = @$filter["x_processoPai"];
        $this->processoPai->AdvancedSearch->SearchOperator = @$filter["z_processoPai"];
        $this->processoPai->AdvancedSearch->SearchCondition = @$filter["v_processoPai"];
        $this->processoPai->AdvancedSearch->SearchValue2 = @$filter["y_processoPai"];
        $this->processoPai->AdvancedSearch->SearchOperator2 = @$filter["w_processoPai"];
        $this->processoPai->AdvancedSearch->save();

        // Field comissao
        $this->comissao->AdvancedSearch->SearchValue = @$filter["x_comissao"];
        $this->comissao->AdvancedSearch->SearchOperator = @$filter["z_comissao"];
        $this->comissao->AdvancedSearch->SearchCondition = @$filter["v_comissao"];
        $this->comissao->AdvancedSearch->SearchValue2 = @$filter["y_comissao"];
        $this->comissao->AdvancedSearch->SearchOperator2 = @$filter["w_comissao"];
        $this->comissao->AdvancedSearch->save();

        // Field setor
        $this->setor->AdvancedSearch->SearchValue = @$filter["x_setor"];
        $this->setor->AdvancedSearch->SearchOperator = @$filter["z_setor"];
        $this->setor->AdvancedSearch->SearchCondition = @$filter["v_setor"];
        $this->setor->AdvancedSearch->SearchValue2 = @$filter["y_setor"];
        $this->setor->AdvancedSearch->SearchOperator2 = @$filter["w_setor"];
        $this->setor->AdvancedSearch->save();

        // Field nomeBenefPF
        $this->nomeBenefPF->AdvancedSearch->SearchValue = @$filter["x_nomeBenefPF"];
        $this->nomeBenefPF->AdvancedSearch->SearchOperator = @$filter["z_nomeBenefPF"];
        $this->nomeBenefPF->AdvancedSearch->SearchCondition = @$filter["v_nomeBenefPF"];
        $this->nomeBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_nomeBenefPF"];
        $this->nomeBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_nomeBenefPF"];
        $this->nomeBenefPF->AdvancedSearch->save();

        // Field sexoBenefPF
        $this->sexoBenefPF->AdvancedSearch->SearchValue = @$filter["x_sexoBenefPF"];
        $this->sexoBenefPF->AdvancedSearch->SearchOperator = @$filter["z_sexoBenefPF"];
        $this->sexoBenefPF->AdvancedSearch->SearchCondition = @$filter["v_sexoBenefPF"];
        $this->sexoBenefPF->AdvancedSearch->SearchValue2 = @$filter["y_sexoBenefPF"];
        $this->sexoBenefPF->AdvancedSearch->SearchOperator2 = @$filter["w_sexoBenefPF"];
        $this->sexoBenefPF->AdvancedSearch->save();

        // Field institN1VinculPF
        $this->institN1VinculPF->AdvancedSearch->SearchValue = @$filter["x_institN1VinculPF"];
        $this->institN1VinculPF->AdvancedSearch->SearchOperator = @$filter["z_institN1VinculPF"];
        $this->institN1VinculPF->AdvancedSearch->SearchCondition = @$filter["v_institN1VinculPF"];
        $this->institN1VinculPF->AdvancedSearch->SearchValue2 = @$filter["y_institN1VinculPF"];
        $this->institN1VinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_institN1VinculPF"];
        $this->institN1VinculPF->AdvancedSearch->save();

        // Field institN2VinculPF
        $this->institN2VinculPF->AdvancedSearch->SearchValue = @$filter["x_institN2VinculPF"];
        $this->institN2VinculPF->AdvancedSearch->SearchOperator = @$filter["z_institN2VinculPF"];
        $this->institN2VinculPF->AdvancedSearch->SearchCondition = @$filter["v_institN2VinculPF"];
        $this->institN2VinculPF->AdvancedSearch->SearchValue2 = @$filter["y_institN2VinculPF"];
        $this->institN2VinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_institN2VinculPF"];
        $this->institN2VinculPF->AdvancedSearch->save();

        // Field institN3VinculPF
        $this->institN3VinculPF->AdvancedSearch->SearchValue = @$filter["x_institN3VinculPF"];
        $this->institN3VinculPF->AdvancedSearch->SearchOperator = @$filter["z_institN3VinculPF"];
        $this->institN3VinculPF->AdvancedSearch->SearchCondition = @$filter["v_institN3VinculPF"];
        $this->institN3VinculPF->AdvancedSearch->SearchValue2 = @$filter["y_institN3VinculPF"];
        $this->institN3VinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_institN3VinculPF"];
        $this->institN3VinculPF->AdvancedSearch->save();

        // Field localizBrasilInstitVinculPF
        $this->localizBrasilInstitVinculPF->AdvancedSearch->SearchValue = @$filter["x_localizBrasilInstitVinculPF"];
        $this->localizBrasilInstitVinculPF->AdvancedSearch->SearchOperator = @$filter["z_localizBrasilInstitVinculPF"];
        $this->localizBrasilInstitVinculPF->AdvancedSearch->SearchCondition = @$filter["v_localizBrasilInstitVinculPF"];
        $this->localizBrasilInstitVinculPF->AdvancedSearch->SearchValue2 = @$filter["y_localizBrasilInstitVinculPF"];
        $this->localizBrasilInstitVinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_localizBrasilInstitVinculPF"];
        $this->localizBrasilInstitVinculPF->AdvancedSearch->save();

        // Field localizExtInstitVinculPF
        $this->localizExtInstitVinculPF->AdvancedSearch->SearchValue = @$filter["x_localizExtInstitVinculPF"];
        $this->localizExtInstitVinculPF->AdvancedSearch->SearchOperator = @$filter["z_localizExtInstitVinculPF"];
        $this->localizExtInstitVinculPF->AdvancedSearch->SearchCondition = @$filter["v_localizExtInstitVinculPF"];
        $this->localizExtInstitVinculPF->AdvancedSearch->SearchValue2 = @$filter["y_localizExtInstitVinculPF"];
        $this->localizExtInstitVinculPF->AdvancedSearch->SearchOperator2 = @$filter["w_localizExtInstitVinculPF"];
        $this->localizExtInstitVinculPF->AdvancedSearch->save();

        // Field institN1BenefPJ
        $this->institN1BenefPJ->AdvancedSearch->SearchValue = @$filter["x_institN1BenefPJ"];
        $this->institN1BenefPJ->AdvancedSearch->SearchOperator = @$filter["z_institN1BenefPJ"];
        $this->institN1BenefPJ->AdvancedSearch->SearchCondition = @$filter["v_institN1BenefPJ"];
        $this->institN1BenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_institN1BenefPJ"];
        $this->institN1BenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_institN1BenefPJ"];
        $this->institN1BenefPJ->AdvancedSearch->save();

        // Field institN2BenefPJ
        $this->institN2BenefPJ->AdvancedSearch->SearchValue = @$filter["x_institN2BenefPJ"];
        $this->institN2BenefPJ->AdvancedSearch->SearchOperator = @$filter["z_institN2BenefPJ"];
        $this->institN2BenefPJ->AdvancedSearch->SearchCondition = @$filter["v_institN2BenefPJ"];
        $this->institN2BenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_institN2BenefPJ"];
        $this->institN2BenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_institN2BenefPJ"];
        $this->institN2BenefPJ->AdvancedSearch->save();

        // Field institN3BenefPJ
        $this->institN3BenefPJ->AdvancedSearch->SearchValue = @$filter["x_institN3BenefPJ"];
        $this->institN3BenefPJ->AdvancedSearch->SearchOperator = @$filter["z_institN3BenefPJ"];
        $this->institN3BenefPJ->AdvancedSearch->SearchCondition = @$filter["v_institN3BenefPJ"];
        $this->institN3BenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_institN3BenefPJ"];
        $this->institN3BenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_institN3BenefPJ"];
        $this->institN3BenefPJ->AdvancedSearch->save();

        // Field localizBrasilInstitBenefPJ
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->SearchValue = @$filter["x_localizBrasilInstitBenefPJ"];
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->SearchOperator = @$filter["z_localizBrasilInstitBenefPJ"];
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->SearchCondition = @$filter["v_localizBrasilInstitBenefPJ"];
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_localizBrasilInstitBenefPJ"];
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_localizBrasilInstitBenefPJ"];
        $this->localizBrasilInstitBenefPJ->AdvancedSearch->save();

        // Field localizExtInstitBenefPJ
        $this->localizExtInstitBenefPJ->AdvancedSearch->SearchValue = @$filter["x_localizExtInstitBenefPJ"];
        $this->localizExtInstitBenefPJ->AdvancedSearch->SearchOperator = @$filter["z_localizExtInstitBenefPJ"];
        $this->localizExtInstitBenefPJ->AdvancedSearch->SearchCondition = @$filter["v_localizExtInstitBenefPJ"];
        $this->localizExtInstitBenefPJ->AdvancedSearch->SearchValue2 = @$filter["y_localizExtInstitBenefPJ"];
        $this->localizExtInstitBenefPJ->AdvancedSearch->SearchOperator2 = @$filter["w_localizExtInstitBenefPJ"];
        $this->localizExtInstitBenefPJ->AdvancedSearch->save();

        // Field nomeSolic
        $this->nomeSolic->AdvancedSearch->SearchValue = @$filter["x_nomeSolic"];
        $this->nomeSolic->AdvancedSearch->SearchOperator = @$filter["z_nomeSolic"];
        $this->nomeSolic->AdvancedSearch->SearchCondition = @$filter["v_nomeSolic"];
        $this->nomeSolic->AdvancedSearch->SearchValue2 = @$filter["y_nomeSolic"];
        $this->nomeSolic->AdvancedSearch->SearchOperator2 = @$filter["w_nomeSolic"];
        $this->nomeSolic->AdvancedSearch->save();

        // Field sexoSolic
        $this->sexoSolic->AdvancedSearch->SearchValue = @$filter["x_sexoSolic"];
        $this->sexoSolic->AdvancedSearch->SearchOperator = @$filter["z_sexoSolic"];
        $this->sexoSolic->AdvancedSearch->SearchCondition = @$filter["v_sexoSolic"];
        $this->sexoSolic->AdvancedSearch->SearchValue2 = @$filter["y_sexoSolic"];
        $this->sexoSolic->AdvancedSearch->SearchOperator2 = @$filter["w_sexoSolic"];
        $this->sexoSolic->AdvancedSearch->save();

        // Field institN1VinculSolic
        $this->institN1VinculSolic->AdvancedSearch->SearchValue = @$filter["x_institN1VinculSolic"];
        $this->institN1VinculSolic->AdvancedSearch->SearchOperator = @$filter["z_institN1VinculSolic"];
        $this->institN1VinculSolic->AdvancedSearch->SearchCondition = @$filter["v_institN1VinculSolic"];
        $this->institN1VinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_institN1VinculSolic"];
        $this->institN1VinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_institN1VinculSolic"];
        $this->institN1VinculSolic->AdvancedSearch->save();

        // Field institN2VinculSolic
        $this->institN2VinculSolic->AdvancedSearch->SearchValue = @$filter["x_institN2VinculSolic"];
        $this->institN2VinculSolic->AdvancedSearch->SearchOperator = @$filter["z_institN2VinculSolic"];
        $this->institN2VinculSolic->AdvancedSearch->SearchCondition = @$filter["v_institN2VinculSolic"];
        $this->institN2VinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_institN2VinculSolic"];
        $this->institN2VinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_institN2VinculSolic"];
        $this->institN2VinculSolic->AdvancedSearch->save();

        // Field institN3VinculSolic
        $this->institN3VinculSolic->AdvancedSearch->SearchValue = @$filter["x_institN3VinculSolic"];
        $this->institN3VinculSolic->AdvancedSearch->SearchOperator = @$filter["z_institN3VinculSolic"];
        $this->institN3VinculSolic->AdvancedSearch->SearchCondition = @$filter["v_institN3VinculSolic"];
        $this->institN3VinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_institN3VinculSolic"];
        $this->institN3VinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_institN3VinculSolic"];
        $this->institN3VinculSolic->AdvancedSearch->save();

        // Field localizBrasilInstitVinculSolic
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->SearchValue = @$filter["x_localizBrasilInstitVinculSolic"];
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->SearchOperator = @$filter["z_localizBrasilInstitVinculSolic"];
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->SearchCondition = @$filter["v_localizBrasilInstitVinculSolic"];
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_localizBrasilInstitVinculSolic"];
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_localizBrasilInstitVinculSolic"];
        $this->localizBrasilInstitVinculSolic->AdvancedSearch->save();

        // Field localizExtInstitVinculSolic
        $this->localizExtInstitVinculSolic->AdvancedSearch->SearchValue = @$filter["x_localizExtInstitVinculSolic"];
        $this->localizExtInstitVinculSolic->AdvancedSearch->SearchOperator = @$filter["z_localizExtInstitVinculSolic"];
        $this->localizExtInstitVinculSolic->AdvancedSearch->SearchCondition = @$filter["v_localizExtInstitVinculSolic"];
        $this->localizExtInstitVinculSolic->AdvancedSearch->SearchValue2 = @$filter["y_localizExtInstitVinculSolic"];
        $this->localizExtInstitVinculSolic->AdvancedSearch->SearchOperator2 = @$filter["w_localizExtInstitVinculSolic"];
        $this->localizExtInstitVinculSolic->AdvancedSearch->save();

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

        // Field benefTipo
        $this->benefTipo->AdvancedSearch->SearchValue = @$filter["x_benefTipo"];
        $this->benefTipo->AdvancedSearch->SearchOperator = @$filter["z_benefTipo"];
        $this->benefTipo->AdvancedSearch->SearchCondition = @$filter["v_benefTipo"];
        $this->benefTipo->AdvancedSearch->SearchValue2 = @$filter["y_benefTipo"];
        $this->benefTipo->AdvancedSearch->SearchOperator2 = @$filter["w_benefTipo"];
        $this->benefTipo->AdvancedSearch->save();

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

        // Field benefComplementoMensal
        $this->benefComplementoMensal->AdvancedSearch->SearchValue = @$filter["x_benefComplementoMensal"];
        $this->benefComplementoMensal->AdvancedSearch->SearchOperator = @$filter["z_benefComplementoMensal"];
        $this->benefComplementoMensal->AdvancedSearch->SearchCondition = @$filter["v_benefComplementoMensal"];
        $this->benefComplementoMensal->AdvancedSearch->SearchValue2 = @$filter["y_benefComplementoMensal"];
        $this->benefComplementoMensal->AdvancedSearch->SearchOperator2 = @$filter["w_benefComplementoMensal"];
        $this->benefComplementoMensal->AdvancedSearch->save();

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

        // Field nomeOrient
        $this->nomeOrient->AdvancedSearch->SearchValue = @$filter["x_nomeOrient"];
        $this->nomeOrient->AdvancedSearch->SearchOperator = @$filter["z_nomeOrient"];
        $this->nomeOrient->AdvancedSearch->SearchCondition = @$filter["v_nomeOrient"];
        $this->nomeOrient->AdvancedSearch->SearchValue2 = @$filter["y_nomeOrient"];
        $this->nomeOrient->AdvancedSearch->SearchOperator2 = @$filter["w_nomeOrient"];
        $this->nomeOrient->AdvancedSearch->save();

        // Field sexoOrient
        $this->sexoOrient->AdvancedSearch->SearchValue = @$filter["x_sexoOrient"];
        $this->sexoOrient->AdvancedSearch->SearchOperator = @$filter["z_sexoOrient"];
        $this->sexoOrient->AdvancedSearch->SearchCondition = @$filter["v_sexoOrient"];
        $this->sexoOrient->AdvancedSearch->SearchValue2 = @$filter["y_sexoOrient"];
        $this->sexoOrient->AdvancedSearch->SearchOperator2 = @$filter["w_sexoOrient"];
        $this->sexoOrient->AdvancedSearch->save();

        // Field institN1VinculOrient
        $this->institN1VinculOrient->AdvancedSearch->SearchValue = @$filter["x_institN1VinculOrient"];
        $this->institN1VinculOrient->AdvancedSearch->SearchOperator = @$filter["z_institN1VinculOrient"];
        $this->institN1VinculOrient->AdvancedSearch->SearchCondition = @$filter["v_institN1VinculOrient"];
        $this->institN1VinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_institN1VinculOrient"];
        $this->institN1VinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_institN1VinculOrient"];
        $this->institN1VinculOrient->AdvancedSearch->save();

        // Field institN2VinculOrient
        $this->institN2VinculOrient->AdvancedSearch->SearchValue = @$filter["x_institN2VinculOrient"];
        $this->institN2VinculOrient->AdvancedSearch->SearchOperator = @$filter["z_institN2VinculOrient"];
        $this->institN2VinculOrient->AdvancedSearch->SearchCondition = @$filter["v_institN2VinculOrient"];
        $this->institN2VinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_institN2VinculOrient"];
        $this->institN2VinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_institN2VinculOrient"];
        $this->institN2VinculOrient->AdvancedSearch->save();

        // Field institN3VinculOrient
        $this->institN3VinculOrient->AdvancedSearch->SearchValue = @$filter["x_institN3VinculOrient"];
        $this->institN3VinculOrient->AdvancedSearch->SearchOperator = @$filter["z_institN3VinculOrient"];
        $this->institN3VinculOrient->AdvancedSearch->SearchCondition = @$filter["v_institN3VinculOrient"];
        $this->institN3VinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_institN3VinculOrient"];
        $this->institN3VinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_institN3VinculOrient"];
        $this->institN3VinculOrient->AdvancedSearch->save();

        // Field benefViagemBrasilOuExt
        $this->benefViagemBrasilOuExt->AdvancedSearch->SearchValue = @$filter["x_benefViagemBrasilOuExt"];
        $this->benefViagemBrasilOuExt->AdvancedSearch->SearchOperator = @$filter["z_benefViagemBrasilOuExt"];
        $this->benefViagemBrasilOuExt->AdvancedSearch->SearchCondition = @$filter["v_benefViagemBrasilOuExt"];
        $this->benefViagemBrasilOuExt->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemBrasilOuExt"];
        $this->benefViagemBrasilOuExt->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemBrasilOuExt"];
        $this->benefViagemBrasilOuExt->AdvancedSearch->save();

        // Field localizBrasilInstitVinculOrient
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->SearchValue = @$filter["x_localizBrasilInstitVinculOrient"];
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->SearchOperator = @$filter["z_localizBrasilInstitVinculOrient"];
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->SearchCondition = @$filter["v_localizBrasilInstitVinculOrient"];
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_localizBrasilInstitVinculOrient"];
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_localizBrasilInstitVinculOrient"];
        $this->localizBrasilInstitVinculOrient->AdvancedSearch->save();

        // Field localizExtInstitVinculOrient
        $this->localizExtInstitVinculOrient->AdvancedSearch->SearchValue = @$filter["x_localizExtInstitVinculOrient"];
        $this->localizExtInstitVinculOrient->AdvancedSearch->SearchOperator = @$filter["z_localizExtInstitVinculOrient"];
        $this->localizExtInstitVinculOrient->AdvancedSearch->SearchCondition = @$filter["v_localizExtInstitVinculOrient"];
        $this->localizExtInstitVinculOrient->AdvancedSearch->SearchValue2 = @$filter["y_localizExtInstitVinculOrient"];
        $this->localizExtInstitVinculOrient->AdvancedSearch->SearchOperator2 = @$filter["w_localizExtInstitVinculOrient"];
        $this->localizExtInstitVinculOrient->AdvancedSearch->save();

        // Field benefViagemOrigemBrasilUF
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->SearchValue = @$filter["x_benefViagemOrigemBrasilUF"];
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->SearchOperator = @$filter["z_benefViagemOrigemBrasilUF"];
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->SearchCondition = @$filter["v_benefViagemOrigemBrasilUF"];
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemOrigemBrasilUF"];
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemOrigemBrasilUF"];
        $this->benefViagemOrigemBrasilUF->AdvancedSearch->save();

        // Field benefViagemOrigemBrasilCidade
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->SearchValue = @$filter["x_benefViagemOrigemBrasilCidade"];
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->SearchOperator = @$filter["z_benefViagemOrigemBrasilCidade"];
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->SearchCondition = @$filter["v_benefViagemOrigemBrasilCidade"];
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemOrigemBrasilCidade"];
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemOrigemBrasilCidade"];
        $this->benefViagemOrigemBrasilCidade->AdvancedSearch->save();

        // Field benefViagemOrigemExtPais
        $this->benefViagemOrigemExtPais->AdvancedSearch->SearchValue = @$filter["x_benefViagemOrigemExtPais"];
        $this->benefViagemOrigemExtPais->AdvancedSearch->SearchOperator = @$filter["z_benefViagemOrigemExtPais"];
        $this->benefViagemOrigemExtPais->AdvancedSearch->SearchCondition = @$filter["v_benefViagemOrigemExtPais"];
        $this->benefViagemOrigemExtPais->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemOrigemExtPais"];
        $this->benefViagemOrigemExtPais->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemOrigemExtPais"];
        $this->benefViagemOrigemExtPais->AdvancedSearch->save();

        // Field benefViagemOrigemExtCidade
        $this->benefViagemOrigemExtCidade->AdvancedSearch->SearchValue = @$filter["x_benefViagemOrigemExtCidade"];
        $this->benefViagemOrigemExtCidade->AdvancedSearch->SearchOperator = @$filter["z_benefViagemOrigemExtCidade"];
        $this->benefViagemOrigemExtCidade->AdvancedSearch->SearchCondition = @$filter["v_benefViagemOrigemExtCidade"];
        $this->benefViagemOrigemExtCidade->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemOrigemExtCidade"];
        $this->benefViagemOrigemExtCidade->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemOrigemExtCidade"];
        $this->benefViagemOrigemExtCidade->AdvancedSearch->save();

        // Field benefViagemDestinoBrasilOuExt
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestinoBrasilOuExt"];
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestinoBrasilOuExt"];
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestinoBrasilOuExt"];
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestinoBrasilOuExt"];
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestinoBrasilOuExt"];
        $this->benefViagemDestinoBrasilOuExt->AdvancedSearch->save();

        // Field benefViagemDestinoBrasilUF
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestinoBrasilUF"];
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestinoBrasilUF"];
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestinoBrasilUF"];
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestinoBrasilUF"];
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestinoBrasilUF"];
        $this->benefViagemDestinoBrasilUF->AdvancedSearch->save();

        // Field benefViagemDestinoBrasilCidade
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestinoBrasilCidade"];
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestinoBrasilCidade"];
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestinoBrasilCidade"];
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestinoBrasilCidade"];
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestinoBrasilCidade"];
        $this->benefViagemDestinoBrasilCidade->AdvancedSearch->save();

        // Field benefViagemDestinoExtPais
        $this->benefViagemDestinoExtPais->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestinoExtPais"];
        $this->benefViagemDestinoExtPais->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestinoExtPais"];
        $this->benefViagemDestinoExtPais->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestinoExtPais"];
        $this->benefViagemDestinoExtPais->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestinoExtPais"];
        $this->benefViagemDestinoExtPais->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestinoExtPais"];
        $this->benefViagemDestinoExtPais->AdvancedSearch->save();

        // Field benefViagemDestinoExtCidade
        $this->benefViagemDestinoExtCidade->AdvancedSearch->SearchValue = @$filter["x_benefViagemDestinoExtCidade"];
        $this->benefViagemDestinoExtCidade->AdvancedSearch->SearchOperator = @$filter["z_benefViagemDestinoExtCidade"];
        $this->benefViagemDestinoExtCidade->AdvancedSearch->SearchCondition = @$filter["v_benefViagemDestinoExtCidade"];
        $this->benefViagemDestinoExtCidade->AdvancedSearch->SearchValue2 = @$filter["y_benefViagemDestinoExtCidade"];
        $this->benefViagemDestinoExtCidade->AdvancedSearch->SearchOperator2 = @$filter["w_benefViagemDestinoExtCidade"];
        $this->benefViagemDestinoExtCidade->AdvancedSearch->save();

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

        // Field institN1Visitada
        $this->institN1Visitada->AdvancedSearch->SearchValue = @$filter["x_institN1Visitada"];
        $this->institN1Visitada->AdvancedSearch->SearchOperator = @$filter["z_institN1Visitada"];
        $this->institN1Visitada->AdvancedSearch->SearchCondition = @$filter["v_institN1Visitada"];
        $this->institN1Visitada->AdvancedSearch->SearchValue2 = @$filter["y_institN1Visitada"];
        $this->institN1Visitada->AdvancedSearch->SearchOperator2 = @$filter["w_institN1Visitada"];
        $this->institN1Visitada->AdvancedSearch->save();

        // Field institN2Visitada
        $this->institN2Visitada->AdvancedSearch->SearchValue = @$filter["x_institN2Visitada"];
        $this->institN2Visitada->AdvancedSearch->SearchOperator = @$filter["z_institN2Visitada"];
        $this->institN2Visitada->AdvancedSearch->SearchCondition = @$filter["v_institN2Visitada"];
        $this->institN2Visitada->AdvancedSearch->SearchValue2 = @$filter["y_institN2Visitada"];
        $this->institN2Visitada->AdvancedSearch->SearchOperator2 = @$filter["w_institN2Visitada"];
        $this->institN2Visitada->AdvancedSearch->save();

        // Field institN3Visitada
        $this->institN3Visitada->AdvancedSearch->SearchValue = @$filter["x_institN3Visitada"];
        $this->institN3Visitada->AdvancedSearch->SearchOperator = @$filter["z_institN3Visitada"];
        $this->institN3Visitada->AdvancedSearch->SearchCondition = @$filter["v_institN3Visitada"];
        $this->institN3Visitada->AdvancedSearch->SearchValue2 = @$filter["y_institN3Visitada"];
        $this->institN3Visitada->AdvancedSearch->SearchOperator2 = @$filter["w_institN3Visitada"];
        $this->institN3Visitada->AdvancedSearch->save();

        // Field institVisitadaBrasilOuExt
        $this->institVisitadaBrasilOuExt->AdvancedSearch->SearchValue = @$filter["x_institVisitadaBrasilOuExt"];
        $this->institVisitadaBrasilOuExt->AdvancedSearch->SearchOperator = @$filter["z_institVisitadaBrasilOuExt"];
        $this->institVisitadaBrasilOuExt->AdvancedSearch->SearchCondition = @$filter["v_institVisitadaBrasilOuExt"];
        $this->institVisitadaBrasilOuExt->AdvancedSearch->SearchValue2 = @$filter["y_institVisitadaBrasilOuExt"];
        $this->institVisitadaBrasilOuExt->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitadaBrasilOuExt"];
        $this->institVisitadaBrasilOuExt->AdvancedSearch->save();

        // Field institVisitadaBrasilCidade
        $this->institVisitadaBrasilCidade->AdvancedSearch->SearchValue = @$filter["x_institVisitadaBrasilCidade"];
        $this->institVisitadaBrasilCidade->AdvancedSearch->SearchOperator = @$filter["z_institVisitadaBrasilCidade"];
        $this->institVisitadaBrasilCidade->AdvancedSearch->SearchCondition = @$filter["v_institVisitadaBrasilCidade"];
        $this->institVisitadaBrasilCidade->AdvancedSearch->SearchValue2 = @$filter["y_institVisitadaBrasilCidade"];
        $this->institVisitadaBrasilCidade->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitadaBrasilCidade"];
        $this->institVisitadaBrasilCidade->AdvancedSearch->save();

        // Field institVisitadaBrasilUF
        $this->institVisitadaBrasilUF->AdvancedSearch->SearchValue = @$filter["x_institVisitadaBrasilUF"];
        $this->institVisitadaBrasilUF->AdvancedSearch->SearchOperator = @$filter["z_institVisitadaBrasilUF"];
        $this->institVisitadaBrasilUF->AdvancedSearch->SearchCondition = @$filter["v_institVisitadaBrasilUF"];
        $this->institVisitadaBrasilUF->AdvancedSearch->SearchValue2 = @$filter["y_institVisitadaBrasilUF"];
        $this->institVisitadaBrasilUF->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitadaBrasilUF"];
        $this->institVisitadaBrasilUF->AdvancedSearch->save();

        // Field institVisitadaExtPais
        $this->institVisitadaExtPais->AdvancedSearch->SearchValue = @$filter["x_institVisitadaExtPais"];
        $this->institVisitadaExtPais->AdvancedSearch->SearchOperator = @$filter["z_institVisitadaExtPais"];
        $this->institVisitadaExtPais->AdvancedSearch->SearchCondition = @$filter["v_institVisitadaExtPais"];
        $this->institVisitadaExtPais->AdvancedSearch->SearchValue2 = @$filter["y_institVisitadaExtPais"];
        $this->institVisitadaExtPais->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitadaExtPais"];
        $this->institVisitadaExtPais->AdvancedSearch->save();

        // Field institVisitadaExtCidade
        $this->institVisitadaExtCidade->AdvancedSearch->SearchValue = @$filter["x_institVisitadaExtCidade"];
        $this->institVisitadaExtCidade->AdvancedSearch->SearchOperator = @$filter["z_institVisitadaExtCidade"];
        $this->institVisitadaExtCidade->AdvancedSearch->SearchCondition = @$filter["v_institVisitadaExtCidade"];
        $this->institVisitadaExtCidade->AdvancedSearch->SearchValue2 = @$filter["y_institVisitadaExtCidade"];
        $this->institVisitadaExtCidade->AdvancedSearch->SearchOperator2 = @$filter["w_institVisitadaExtCidade"];
        $this->institVisitadaExtCidade->AdvancedSearch->save();

        // Field institN1Ministrante
        $this->institN1Ministrante->AdvancedSearch->SearchValue = @$filter["x_institN1Ministrante"];
        $this->institN1Ministrante->AdvancedSearch->SearchOperator = @$filter["z_institN1Ministrante"];
        $this->institN1Ministrante->AdvancedSearch->SearchCondition = @$filter["v_institN1Ministrante"];
        $this->institN1Ministrante->AdvancedSearch->SearchValue2 = @$filter["y_institN1Ministrante"];
        $this->institN1Ministrante->AdvancedSearch->SearchOperator2 = @$filter["w_institN1Ministrante"];
        $this->institN1Ministrante->AdvancedSearch->save();

        // Field institN2Ministrante
        $this->institN2Ministrante->AdvancedSearch->SearchValue = @$filter["x_institN2Ministrante"];
        $this->institN2Ministrante->AdvancedSearch->SearchOperator = @$filter["z_institN2Ministrante"];
        $this->institN2Ministrante->AdvancedSearch->SearchCondition = @$filter["v_institN2Ministrante"];
        $this->institN2Ministrante->AdvancedSearch->SearchValue2 = @$filter["y_institN2Ministrante"];
        $this->institN2Ministrante->AdvancedSearch->SearchOperator2 = @$filter["w_institN2Ministrante"];
        $this->institN2Ministrante->AdvancedSearch->save();

        // Field institN3Ministrante
        $this->institN3Ministrante->AdvancedSearch->SearchValue = @$filter["x_institN3Ministrante"];
        $this->institN3Ministrante->AdvancedSearch->SearchOperator = @$filter["z_institN3Ministrante"];
        $this->institN3Ministrante->AdvancedSearch->SearchCondition = @$filter["v_institN3Ministrante"];
        $this->institN3Ministrante->AdvancedSearch->SearchValue2 = @$filter["y_institN3Ministrante"];
        $this->institN3Ministrante->AdvancedSearch->SearchOperator2 = @$filter["w_institN3Ministrante"];
        $this->institN3Ministrante->AdvancedSearch->save();

        // Field institMinistranteBrasilOuExt
        $this->institMinistranteBrasilOuExt->AdvancedSearch->SearchValue = @$filter["x_institMinistranteBrasilOuExt"];
        $this->institMinistranteBrasilOuExt->AdvancedSearch->SearchOperator = @$filter["z_institMinistranteBrasilOuExt"];
        $this->institMinistranteBrasilOuExt->AdvancedSearch->SearchCondition = @$filter["v_institMinistranteBrasilOuExt"];
        $this->institMinistranteBrasilOuExt->AdvancedSearch->SearchValue2 = @$filter["y_institMinistranteBrasilOuExt"];
        $this->institMinistranteBrasilOuExt->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistranteBrasilOuExt"];
        $this->institMinistranteBrasilOuExt->AdvancedSearch->save();

        // Field institMinistranteBrasilUF
        $this->institMinistranteBrasilUF->AdvancedSearch->SearchValue = @$filter["x_institMinistranteBrasilUF"];
        $this->institMinistranteBrasilUF->AdvancedSearch->SearchOperator = @$filter["z_institMinistranteBrasilUF"];
        $this->institMinistranteBrasilUF->AdvancedSearch->SearchCondition = @$filter["v_institMinistranteBrasilUF"];
        $this->institMinistranteBrasilUF->AdvancedSearch->SearchValue2 = @$filter["y_institMinistranteBrasilUF"];
        $this->institMinistranteBrasilUF->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistranteBrasilUF"];
        $this->institMinistranteBrasilUF->AdvancedSearch->save();

        // Field institMinistranteBrasilCidade
        $this->institMinistranteBrasilCidade->AdvancedSearch->SearchValue = @$filter["x_institMinistranteBrasilCidade"];
        $this->institMinistranteBrasilCidade->AdvancedSearch->SearchOperator = @$filter["z_institMinistranteBrasilCidade"];
        $this->institMinistranteBrasilCidade->AdvancedSearch->SearchCondition = @$filter["v_institMinistranteBrasilCidade"];
        $this->institMinistranteBrasilCidade->AdvancedSearch->SearchValue2 = @$filter["y_institMinistranteBrasilCidade"];
        $this->institMinistranteBrasilCidade->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistranteBrasilCidade"];
        $this->institMinistranteBrasilCidade->AdvancedSearch->save();

        // Field institMinistranteExtPais
        $this->institMinistranteExtPais->AdvancedSearch->SearchValue = @$filter["x_institMinistranteExtPais"];
        $this->institMinistranteExtPais->AdvancedSearch->SearchOperator = @$filter["z_institMinistranteExtPais"];
        $this->institMinistranteExtPais->AdvancedSearch->SearchCondition = @$filter["v_institMinistranteExtPais"];
        $this->institMinistranteExtPais->AdvancedSearch->SearchValue2 = @$filter["y_institMinistranteExtPais"];
        $this->institMinistranteExtPais->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistranteExtPais"];
        $this->institMinistranteExtPais->AdvancedSearch->save();

        // Field institMinistranteExtCidade
        $this->institMinistranteExtCidade->AdvancedSearch->SearchValue = @$filter["x_institMinistranteExtCidade"];
        $this->institMinistranteExtCidade->AdvancedSearch->SearchOperator = @$filter["z_institMinistranteExtCidade"];
        $this->institMinistranteExtCidade->AdvancedSearch->SearchCondition = @$filter["v_institMinistranteExtCidade"];
        $this->institMinistranteExtCidade->AdvancedSearch->SearchValue2 = @$filter["y_institMinistranteExtCidade"];
        $this->institMinistranteExtCidade->AdvancedSearch->SearchOperator2 = @$filter["w_institMinistranteExtCidade"];
        $this->institMinistranteExtCidade->AdvancedSearch->save();
        $this->BasicSearch->setKeyword(@$filter[Config("TABLE_BASIC_SEARCH")]);
        $this->BasicSearch->setType(@$filter[Config("TABLE_BASIC_SEARCH_TYPE")]);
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
        $searchFlds[] = &$this->ano;
        $searchFlds[] = &$this->observbenef;
        $searchFlds[] = &$this->paginaProcesso;
        $searchFlds[] = &$this->numeroProcesso;
        $searchFlds[] = &$this->processoPai;
        $searchFlds[] = &$this->comissao;
        $searchFlds[] = &$this->setor;
        $searchFlds[] = &$this->nomeBenefPF;
        $searchFlds[] = &$this->sexoBenefPF;
        $searchFlds[] = &$this->institN1VinculPF;
        $searchFlds[] = &$this->institN2VinculPF;
        $searchFlds[] = &$this->institN3VinculPF;
        $searchFlds[] = &$this->localizBrasilInstitVinculPF;
        $searchFlds[] = &$this->localizExtInstitVinculPF;
        $searchFlds[] = &$this->institN1BenefPJ;
        $searchFlds[] = &$this->institN2BenefPJ;
        $searchFlds[] = &$this->institN3BenefPJ;
        $searchFlds[] = &$this->localizBrasilInstitBenefPJ;
        $searchFlds[] = &$this->localizExtInstitBenefPJ;
        $searchFlds[] = &$this->nomeSolic;
        $searchFlds[] = &$this->sexoSolic;
        $searchFlds[] = &$this->institN1VinculSolic;
        $searchFlds[] = &$this->institN2VinculSolic;
        $searchFlds[] = &$this->institN3VinculSolic;
        $searchFlds[] = &$this->localizBrasilInstitVinculSolic;
        $searchFlds[] = &$this->localizExtInstitVinculSolic;
        $searchFlds[] = &$this->benefDeliberacaoTipo;
        $searchFlds[] = &$this->benefDeliberacaoDescricao;
        $searchFlds[] = &$this->benefTipo;
        $searchFlds[] = &$this->benefBolsaCategoria;
        $searchFlds[] = &$this->benefBolsaNivel;
        $searchFlds[] = &$this->benefAuxilioCategoria;
        $searchFlds[] = &$this->benefAuxilioNomeEvento;
        $searchFlds[] = &$this->benefQuantidade;
        $searchFlds[] = &$this->benefValorMensal;
        $searchFlds[] = &$this->benefComplementoMensal;
        $searchFlds[] = &$this->benefDuracao;
        $searchFlds[] = &$this->benefBolsaMoeda;
        $searchFlds[] = &$this->benefBolsaMontante;
        $searchFlds[] = &$this->benefAuxilioMoeda;
        $searchFlds[] = &$this->benefAuxilioMontante;
        $searchFlds[] = &$this->nomeOrient;
        $searchFlds[] = &$this->sexoOrient;
        $searchFlds[] = &$this->institN1VinculOrient;
        $searchFlds[] = &$this->institN2VinculOrient;
        $searchFlds[] = &$this->institN3VinculOrient;
        $searchFlds[] = &$this->benefViagemBrasilOuExt;
        $searchFlds[] = &$this->localizBrasilInstitVinculOrient;
        $searchFlds[] = &$this->localizExtInstitVinculOrient;
        $searchFlds[] = &$this->benefViagemOrigemBrasilUF;
        $searchFlds[] = &$this->benefViagemOrigemBrasilCidade;
        $searchFlds[] = &$this->benefViagemOrigemExtPais;
        $searchFlds[] = &$this->benefViagemOrigemExtCidade;
        $searchFlds[] = &$this->benefViagemDestinoBrasilOuExt;
        $searchFlds[] = &$this->benefViagemDestinoBrasilUF;
        $searchFlds[] = &$this->benefViagemDestinoBrasilCidade;
        $searchFlds[] = &$this->benefViagemDestinoExtPais;
        $searchFlds[] = &$this->benefViagemDestinoExtCidade;
        $searchFlds[] = &$this->benefViagemTipoTrecho;
        $searchFlds[] = &$this->benefViagemPassagemMoeda;
        $searchFlds[] = &$this->benefViagemPassagemValor;
        $searchFlds[] = &$this->institN1Visitada;
        $searchFlds[] = &$this->institN2Visitada;
        $searchFlds[] = &$this->institN3Visitada;
        $searchFlds[] = &$this->institVisitadaBrasilOuExt;
        $searchFlds[] = &$this->institVisitadaBrasilCidade;
        $searchFlds[] = &$this->institVisitadaBrasilUF;
        $searchFlds[] = &$this->institVisitadaExtPais;
        $searchFlds[] = &$this->institVisitadaExtCidade;
        $searchFlds[] = &$this->institN1Ministrante;
        $searchFlds[] = &$this->institN2Ministrante;
        $searchFlds[] = &$this->institN3Ministrante;
        $searchFlds[] = &$this->institMinistranteBrasilOuExt;
        $searchFlds[] = &$this->institMinistranteBrasilUF;
        $searchFlds[] = &$this->institMinistranteBrasilCidade;
        $searchFlds[] = &$this->institMinistranteExtPais;
        $searchFlds[] = &$this->institMinistranteExtCidade;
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

    // Restore all search parameters
    protected function restoreSearchParms()
    {
        $this->RestoreSearch = true;

        // Restore basic search values
        $this->BasicSearch->load();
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
            $this->updateSort($this->dataAta); // dataAta
            $this->updateSort($this->paginaProcesso); // paginaProcesso
            $this->updateSort($this->numeroProcesso); // numeroProcesso
            $this->updateSort($this->processoPai); // processoPai
            $this->updateSort($this->comissao); // comissao
            $this->updateSort($this->setor); // setor
            $this->updateSort($this->nomeBenefPF); // nomeBenefPF
            $this->updateSort($this->sexoBenefPF); // sexoBenefPF
            $this->updateSort($this->institN1VinculPF); // institN1VinculPF
            $this->updateSort($this->institN2VinculPF); // institN2VinculPF
            $this->updateSort($this->institN3VinculPF); // institN3VinculPF
            $this->updateSort($this->localizBrasilInstitVinculPF); // localizBrasilInstitVinculPF
            $this->updateSort($this->localizExtInstitVinculPF); // localizExtInstitVinculPF
            $this->updateSort($this->institN1BenefPJ); // institN1BenefPJ
            $this->updateSort($this->institN2BenefPJ); // institN2BenefPJ
            $this->updateSort($this->institN3BenefPJ); // institN3BenefPJ
            $this->updateSort($this->localizBrasilInstitBenefPJ); // localizBrasilInstitBenefPJ
            $this->updateSort($this->localizExtInstitBenefPJ); // localizExtInstitBenefPJ
            $this->updateSort($this->nomeSolic); // nomeSolic
            $this->updateSort($this->sexoSolic); // sexoSolic
            $this->updateSort($this->institN1VinculSolic); // institN1VinculSolic
            $this->updateSort($this->institN2VinculSolic); // institN2VinculSolic
            $this->updateSort($this->institN3VinculSolic); // institN3VinculSolic
            $this->updateSort($this->localizBrasilInstitVinculSolic); // localizBrasilInstitVinculSolic
            $this->updateSort($this->localizExtInstitVinculSolic); // localizExtInstitVinculSolic
            $this->updateSort($this->benefDeliberacaoTipo); // benefDeliberacaoTipo
            $this->updateSort($this->benefTipo); // benefTipo
            $this->updateSort($this->benefBolsaCategoria); // benefBolsaCategoria
            $this->updateSort($this->benefBolsaNivel); // benefBolsaNivel
            $this->updateSort($this->benefAuxilioCategoria); // benefAuxilioCategoria
            $this->updateSort($this->benefAuxilioNomeEvento); // benefAuxilioNomeEvento
            $this->updateSort($this->benefQuantidade); // benefQuantidade
            $this->updateSort($this->benefValorMensal); // benefValorMensal
            $this->updateSort($this->benefComplementoMensal); // benefComplementoMensal
            $this->updateSort($this->benefDuracao); // benefDuracao
            $this->updateSort($this->benefBolsaMoeda); // benefBolsaMoeda
            $this->updateSort($this->benefBolsaMontante); // benefBolsaMontante
            $this->updateSort($this->benefAuxilioMoeda); // benefAuxilioMoeda
            $this->updateSort($this->benefAuxilioMontante); // benefAuxilioMontante
            $this->updateSort($this->nomeOrient); // nomeOrient
            $this->updateSort($this->sexoOrient); // sexoOrient
            $this->updateSort($this->institN1VinculOrient); // institN1VinculOrient
            $this->updateSort($this->institN2VinculOrient); // institN2VinculOrient
            $this->updateSort($this->institN3VinculOrient); // institN3VinculOrient
            $this->updateSort($this->benefViagemBrasilOuExt); // benefViagemBrasilOuExt
            $this->updateSort($this->localizBrasilInstitVinculOrient); // localizBrasilInstitVinculOrient
            $this->updateSort($this->localizExtInstitVinculOrient); // localizExtInstitVinculOrient
            $this->updateSort($this->benefViagemOrigemBrasilUF); // benefViagemOrigemBrasilUF
            $this->updateSort($this->benefViagemOrigemBrasilCidade); // benefViagemOrigemBrasilCidade
            $this->updateSort($this->benefViagemOrigemExtPais); // benefViagemOrigemExtPais
            $this->updateSort($this->benefViagemOrigemExtCidade); // benefViagemOrigemExtCidade
            $this->updateSort($this->benefViagemDestinoBrasilOuExt); // benefViagemDestinoBrasilOuExt
            $this->updateSort($this->benefViagemDestinoBrasilUF); // benefViagemDestinoBrasilUF
            $this->updateSort($this->benefViagemDestinoBrasilCidade); // benefViagemDestinoBrasilCidade
            $this->updateSort($this->benefViagemDestinoExtPais); // benefViagemDestinoExtPais
            $this->updateSort($this->benefViagemDestinoExtCidade); // benefViagemDestinoExtCidade
            $this->updateSort($this->benefViagemTipoTrecho); // benefViagemTipoTrecho
            $this->updateSort($this->benefViagemPassagemMoeda); // benefViagemPassagemMoeda
            $this->updateSort($this->benefViagemPassagemValor); // benefViagemPassagemValor
            $this->updateSort($this->institN1Visitada); // institN1Visitada
            $this->updateSort($this->institN2Visitada); // institN2Visitada
            $this->updateSort($this->institN3Visitada); // institN3Visitada
            $this->updateSort($this->institVisitadaBrasilOuExt); // institVisitadaBrasilOuExt
            $this->updateSort($this->institVisitadaBrasilCidade); // institVisitadaBrasilCidade
            $this->updateSort($this->institVisitadaBrasilUF); // institVisitadaBrasilUF
            $this->updateSort($this->institVisitadaExtPais); // institVisitadaExtPais
            $this->updateSort($this->institVisitadaExtCidade); // institVisitadaExtCidade
            $this->updateSort($this->institN1Ministrante); // institN1Ministrante
            $this->updateSort($this->institN2Ministrante); // institN2Ministrante
            $this->updateSort($this->institN3Ministrante); // institN3Ministrante
            $this->updateSort($this->institMinistranteBrasilOuExt); // institMinistranteBrasilOuExt
            $this->updateSort($this->institMinistranteBrasilUF); // institMinistranteBrasilUF
            $this->updateSort($this->institMinistranteBrasilCidade); // institMinistranteBrasilCidade
            $this->updateSort($this->institMinistranteExtPais); // institMinistranteExtPais
            $this->updateSort($this->institMinistranteExtCidade); // institMinistranteExtCidade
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
                $this->observbenef->setSort("");
                $this->numeroAta->setSort("");
                $this->dataAta->setSort("");
                $this->paginaProcesso->setSort("");
                $this->numeroProcesso->setSort("");
                $this->processoPai->setSort("");
                $this->comissao->setSort("");
                $this->setor->setSort("");
                $this->nomeBenefPF->setSort("");
                $this->sexoBenefPF->setSort("");
                $this->institN1VinculPF->setSort("");
                $this->institN2VinculPF->setSort("");
                $this->institN3VinculPF->setSort("");
                $this->localizBrasilInstitVinculPF->setSort("");
                $this->localizExtInstitVinculPF->setSort("");
                $this->institN1BenefPJ->setSort("");
                $this->institN2BenefPJ->setSort("");
                $this->institN3BenefPJ->setSort("");
                $this->localizBrasilInstitBenefPJ->setSort("");
                $this->localizExtInstitBenefPJ->setSort("");
                $this->nomeSolic->setSort("");
                $this->sexoSolic->setSort("");
                $this->institN1VinculSolic->setSort("");
                $this->institN2VinculSolic->setSort("");
                $this->institN3VinculSolic->setSort("");
                $this->localizBrasilInstitVinculSolic->setSort("");
                $this->localizExtInstitVinculSolic->setSort("");
                $this->benefDeliberacaoTipo->setSort("");
                $this->benefDeliberacaoDescricao->setSort("");
                $this->benefTipo->setSort("");
                $this->benefBolsaCategoria->setSort("");
                $this->benefBolsaNivel->setSort("");
                $this->benefAuxilioCategoria->setSort("");
                $this->benefAuxilioNomeEvento->setSort("");
                $this->benefQuantidade->setSort("");
                $this->benefValorMensal->setSort("");
                $this->benefComplementoMensal->setSort("");
                $this->benefDuracao->setSort("");
                $this->benefBolsaMoeda->setSort("");
                $this->benefBolsaMontante->setSort("");
                $this->benefAuxilioMoeda->setSort("");
                $this->benefAuxilioMontante->setSort("");
                $this->nomeOrient->setSort("");
                $this->sexoOrient->setSort("");
                $this->institN1VinculOrient->setSort("");
                $this->institN2VinculOrient->setSort("");
                $this->institN3VinculOrient->setSort("");
                $this->benefViagemBrasilOuExt->setSort("");
                $this->localizBrasilInstitVinculOrient->setSort("");
                $this->localizExtInstitVinculOrient->setSort("");
                $this->benefViagemOrigemBrasilUF->setSort("");
                $this->benefViagemOrigemBrasilCidade->setSort("");
                $this->benefViagemOrigemExtPais->setSort("");
                $this->benefViagemOrigemExtCidade->setSort("");
                $this->benefViagemDestinoBrasilOuExt->setSort("");
                $this->benefViagemDestinoBrasilUF->setSort("");
                $this->benefViagemDestinoBrasilCidade->setSort("");
                $this->benefViagemDestinoExtPais->setSort("");
                $this->benefViagemDestinoExtCidade->setSort("");
                $this->benefViagemTipoTrecho->setSort("");
                $this->benefViagemPassagemMoeda->setSort("");
                $this->benefViagemPassagemValor->setSort("");
                $this->institN1Visitada->setSort("");
                $this->institN2Visitada->setSort("");
                $this->institN3Visitada->setSort("");
                $this->institVisitadaBrasilOuExt->setSort("");
                $this->institVisitadaBrasilCidade->setSort("");
                $this->institVisitadaBrasilUF->setSort("");
                $this->institVisitadaExtPais->setSort("");
                $this->institVisitadaExtCidade->setSort("");
                $this->institN1Ministrante->setSort("");
                $this->institN2Ministrante->setSort("");
                $this->institN3Ministrante->setSort("");
                $this->institMinistranteBrasilOuExt->setSort("");
                $this->institMinistranteBrasilUF->setSort("");
                $this->institMinistranteBrasilCidade->setSort("");
                $this->institMinistranteExtPais->setSort("");
                $this->institMinistranteExtCidade->setSort("");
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
                $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\">" . $Language->phrase("ViewLink") . "</a>";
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
                    $link = "<li><button type=\"button\" class=\"dropdown-item ew-action ew-list-action\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_ex_planilhalist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button></li>";
                    if ($link != "") {
                        $links[] = $link;
                        if ($body == "") { // Setup first button
                            $body = "<button type=\"button\" class=\"btn btn-default ew-action ew-list-action\" title=\"" . HtmlTitle($caption) . "\" data-caption=\"" . HtmlTitle($caption) . "\" data-ew-action=\"submit\" form=\"fp_ex_planilhalist\" data-key=\"" . $this->keyToJson(true) . "\"" . $listaction->toDataAttrs() . ">" . $icon . $listaction->Caption . "</button>";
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
            $option->add("dataAta", $this->createColumnOption("dataAta"));
            $option->add("paginaProcesso", $this->createColumnOption("paginaProcesso"));
            $option->add("numeroProcesso", $this->createColumnOption("numeroProcesso"));
            $option->add("processoPai", $this->createColumnOption("processoPai"));
            $option->add("comissao", $this->createColumnOption("comissao"));
            $option->add("setor", $this->createColumnOption("setor"));
            $option->add("nomeBenefPF", $this->createColumnOption("nomeBenefPF"));
            $option->add("sexoBenefPF", $this->createColumnOption("sexoBenefPF"));
            $option->add("institN1VinculPF", $this->createColumnOption("institN1VinculPF"));
            $option->add("institN2VinculPF", $this->createColumnOption("institN2VinculPF"));
            $option->add("institN3VinculPF", $this->createColumnOption("institN3VinculPF"));
            $option->add("localizBrasilInstitVinculPF", $this->createColumnOption("localizBrasilInstitVinculPF"));
            $option->add("localizExtInstitVinculPF", $this->createColumnOption("localizExtInstitVinculPF"));
            $option->add("institN1BenefPJ", $this->createColumnOption("institN1BenefPJ"));
            $option->add("institN2BenefPJ", $this->createColumnOption("institN2BenefPJ"));
            $option->add("institN3BenefPJ", $this->createColumnOption("institN3BenefPJ"));
            $option->add("localizBrasilInstitBenefPJ", $this->createColumnOption("localizBrasilInstitBenefPJ"));
            $option->add("localizExtInstitBenefPJ", $this->createColumnOption("localizExtInstitBenefPJ"));
            $option->add("nomeSolic", $this->createColumnOption("nomeSolic"));
            $option->add("sexoSolic", $this->createColumnOption("sexoSolic"));
            $option->add("institN1VinculSolic", $this->createColumnOption("institN1VinculSolic"));
            $option->add("institN2VinculSolic", $this->createColumnOption("institN2VinculSolic"));
            $option->add("institN3VinculSolic", $this->createColumnOption("institN3VinculSolic"));
            $option->add("localizBrasilInstitVinculSolic", $this->createColumnOption("localizBrasilInstitVinculSolic"));
            $option->add("localizExtInstitVinculSolic", $this->createColumnOption("localizExtInstitVinculSolic"));
            $option->add("benefDeliberacaoTipo", $this->createColumnOption("benefDeliberacaoTipo"));
            $option->add("benefTipo", $this->createColumnOption("benefTipo"));
            $option->add("benefBolsaCategoria", $this->createColumnOption("benefBolsaCategoria"));
            $option->add("benefBolsaNivel", $this->createColumnOption("benefBolsaNivel"));
            $option->add("benefAuxilioCategoria", $this->createColumnOption("benefAuxilioCategoria"));
            $option->add("benefAuxilioNomeEvento", $this->createColumnOption("benefAuxilioNomeEvento"));
            $option->add("benefQuantidade", $this->createColumnOption("benefQuantidade"));
            $option->add("benefValorMensal", $this->createColumnOption("benefValorMensal"));
            $option->add("benefComplementoMensal", $this->createColumnOption("benefComplementoMensal"));
            $option->add("benefDuracao", $this->createColumnOption("benefDuracao"));
            $option->add("benefBolsaMoeda", $this->createColumnOption("benefBolsaMoeda"));
            $option->add("benefBolsaMontante", $this->createColumnOption("benefBolsaMontante"));
            $option->add("benefAuxilioMoeda", $this->createColumnOption("benefAuxilioMoeda"));
            $option->add("benefAuxilioMontante", $this->createColumnOption("benefAuxilioMontante"));
            $option->add("nomeOrient", $this->createColumnOption("nomeOrient"));
            $option->add("sexoOrient", $this->createColumnOption("sexoOrient"));
            $option->add("institN1VinculOrient", $this->createColumnOption("institN1VinculOrient"));
            $option->add("institN2VinculOrient", $this->createColumnOption("institN2VinculOrient"));
            $option->add("institN3VinculOrient", $this->createColumnOption("institN3VinculOrient"));
            $option->add("benefViagemBrasilOuExt", $this->createColumnOption("benefViagemBrasilOuExt"));
            $option->add("localizBrasilInstitVinculOrient", $this->createColumnOption("localizBrasilInstitVinculOrient"));
            $option->add("localizExtInstitVinculOrient", $this->createColumnOption("localizExtInstitVinculOrient"));
            $option->add("benefViagemOrigemBrasilUF", $this->createColumnOption("benefViagemOrigemBrasilUF"));
            $option->add("benefViagemOrigemBrasilCidade", $this->createColumnOption("benefViagemOrigemBrasilCidade"));
            $option->add("benefViagemOrigemExtPais", $this->createColumnOption("benefViagemOrigemExtPais"));
            $option->add("benefViagemOrigemExtCidade", $this->createColumnOption("benefViagemOrigemExtCidade"));
            $option->add("benefViagemDestinoBrasilOuExt", $this->createColumnOption("benefViagemDestinoBrasilOuExt"));
            $option->add("benefViagemDestinoBrasilUF", $this->createColumnOption("benefViagemDestinoBrasilUF"));
            $option->add("benefViagemDestinoBrasilCidade", $this->createColumnOption("benefViagemDestinoBrasilCidade"));
            $option->add("benefViagemDestinoExtPais", $this->createColumnOption("benefViagemDestinoExtPais"));
            $option->add("benefViagemDestinoExtCidade", $this->createColumnOption("benefViagemDestinoExtCidade"));
            $option->add("benefViagemTipoTrecho", $this->createColumnOption("benefViagemTipoTrecho"));
            $option->add("benefViagemPassagemMoeda", $this->createColumnOption("benefViagemPassagemMoeda"));
            $option->add("benefViagemPassagemValor", $this->createColumnOption("benefViagemPassagemValor"));
            $option->add("institN1Visitada", $this->createColumnOption("institN1Visitada"));
            $option->add("institN2Visitada", $this->createColumnOption("institN2Visitada"));
            $option->add("institN3Visitada", $this->createColumnOption("institN3Visitada"));
            $option->add("institVisitadaBrasilOuExt", $this->createColumnOption("institVisitadaBrasilOuExt"));
            $option->add("institVisitadaBrasilCidade", $this->createColumnOption("institVisitadaBrasilCidade"));
            $option->add("institVisitadaBrasilUF", $this->createColumnOption("institVisitadaBrasilUF"));
            $option->add("institVisitadaExtPais", $this->createColumnOption("institVisitadaExtPais"));
            $option->add("institVisitadaExtCidade", $this->createColumnOption("institVisitadaExtCidade"));
            $option->add("institN1Ministrante", $this->createColumnOption("institN1Ministrante"));
            $option->add("institN2Ministrante", $this->createColumnOption("institN2Ministrante"));
            $option->add("institN3Ministrante", $this->createColumnOption("institN3Ministrante"));
            $option->add("institMinistranteBrasilOuExt", $this->createColumnOption("institMinistranteBrasilOuExt"));
            $option->add("institMinistranteBrasilUF", $this->createColumnOption("institMinistranteBrasilUF"));
            $option->add("institMinistranteBrasilCidade", $this->createColumnOption("institMinistranteBrasilCidade"));
            $option->add("institMinistranteExtPais", $this->createColumnOption("institMinistranteExtPais"));
            $option->add("institMinistranteExtCidade", $this->createColumnOption("institMinistranteExtCidade"));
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
        $item->Body = "<a class=\"ew-save-filter\" data-form=\"fp_ex_planilhasrch\" data-ew-action=\"none\">" . $Language->phrase("SaveCurrentFilter") . "</a>";
        $item->Visible = true;
        $item = &$this->FilterOptions->add("deletefilter");
        $item->Body = "<a class=\"ew-delete-filter\" data-form=\"fp_ex_planilhasrch\" data-ew-action=\"none\">" . $Language->phrase("DeleteFilter") . "</a>";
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
                $item->Body = '<button type="button" class="btn btn-default ew-action ew-list-action" title="' . HtmlEncode($caption) . '" data-caption="' . HtmlEncode($caption) . '" data-ew-action="submit" form="fp_ex_planilhalist"' . $listaction->toDataAttrs() . '>' . $icon . '</button>';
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
        $this->observbenef->setDbValue($row['observbenef']);
        $this->numeroAta->setDbValue($row['numeroAta']);
        $this->dataAta->setDbValue($row['dataAta']);
        $this->paginaProcesso->setDbValue($row['paginaProcesso']);
        $this->numeroProcesso->setDbValue($row['numeroProcesso']);
        $this->processoPai->setDbValue($row['processoPai']);
        $this->comissao->setDbValue($row['comissao']);
        $this->setor->setDbValue($row['setor']);
        $this->nomeBenefPF->setDbValue($row['nomeBenefPF']);
        $this->sexoBenefPF->setDbValue($row['sexoBenefPF']);
        $this->institN1VinculPF->setDbValue($row['institN1VinculPF']);
        $this->institN2VinculPF->setDbValue($row['institN2VinculPF']);
        $this->institN3VinculPF->setDbValue($row['institN3VinculPF']);
        $this->localizBrasilInstitVinculPF->setDbValue($row['localizBrasilInstitVinculPF']);
        $this->localizExtInstitVinculPF->setDbValue($row['localizExtInstitVinculPF']);
        $this->institN1BenefPJ->setDbValue($row['institN1BenefPJ']);
        $this->institN2BenefPJ->setDbValue($row['institN2BenefPJ']);
        $this->institN3BenefPJ->setDbValue($row['institN3BenefPJ']);
        $this->localizBrasilInstitBenefPJ->setDbValue($row['localizBrasilInstitBenefPJ']);
        $this->localizExtInstitBenefPJ->setDbValue($row['localizExtInstitBenefPJ']);
        $this->nomeSolic->setDbValue($row['nomeSolic']);
        $this->sexoSolic->setDbValue($row['sexoSolic']);
        $this->institN1VinculSolic->setDbValue($row['institN1VinculSolic']);
        $this->institN2VinculSolic->setDbValue($row['institN2VinculSolic']);
        $this->institN3VinculSolic->setDbValue($row['institN3VinculSolic']);
        $this->localizBrasilInstitVinculSolic->setDbValue($row['localizBrasilInstitVinculSolic']);
        $this->localizExtInstitVinculSolic->setDbValue($row['localizExtInstitVinculSolic']);
        $this->benefDeliberacaoTipo->setDbValue($row['benefDeliberacaoTipo']);
        $this->benefDeliberacaoDescricao->setDbValue($row['benefDeliberacaoDescricao']);
        $this->benefTipo->setDbValue($row['benefTipo']);
        $this->benefBolsaCategoria->setDbValue($row['benefBolsaCategoria']);
        $this->benefBolsaNivel->setDbValue($row['benefBolsaNivel']);
        $this->benefAuxilioCategoria->setDbValue($row['benefAuxilioCategoria']);
        $this->benefAuxilioNomeEvento->setDbValue($row['benefAuxilioNomeEvento']);
        $this->benefQuantidade->setDbValue($row['benefQuantidade']);
        $this->benefValorMensal->setDbValue($row['benefValorMensal']);
        $this->benefComplementoMensal->setDbValue($row['benefComplementoMensal']);
        $this->benefDuracao->setDbValue($row['benefDuracao']);
        $this->benefBolsaMoeda->setDbValue($row['benefBolsaMoeda']);
        $this->benefBolsaMontante->setDbValue($row['benefBolsaMontante']);
        $this->benefAuxilioMoeda->setDbValue($row['benefAuxilioMoeda']);
        $this->benefAuxilioMontante->setDbValue($row['benefAuxilioMontante']);
        $this->nomeOrient->setDbValue($row['nomeOrient']);
        $this->sexoOrient->setDbValue($row['sexoOrient']);
        $this->institN1VinculOrient->setDbValue($row['institN1VinculOrient']);
        $this->institN2VinculOrient->setDbValue($row['institN2VinculOrient']);
        $this->institN3VinculOrient->setDbValue($row['institN3VinculOrient']);
        $this->benefViagemBrasilOuExt->setDbValue($row['benefViagemBrasilOuExt']);
        $this->localizBrasilInstitVinculOrient->setDbValue($row['localizBrasilInstitVinculOrient']);
        $this->localizExtInstitVinculOrient->setDbValue($row['localizExtInstitVinculOrient']);
        $this->benefViagemOrigemBrasilUF->setDbValue($row['benefViagemOrigemBrasilUF']);
        $this->benefViagemOrigemBrasilCidade->setDbValue($row['benefViagemOrigemBrasilCidade']);
        $this->benefViagemOrigemExtPais->setDbValue($row['benefViagemOrigemExtPais']);
        $this->benefViagemOrigemExtCidade->setDbValue($row['benefViagemOrigemExtCidade']);
        $this->benefViagemDestinoBrasilOuExt->setDbValue($row['benefViagemDestinoBrasilOuExt']);
        $this->benefViagemDestinoBrasilUF->setDbValue($row['benefViagemDestinoBrasilUF']);
        $this->benefViagemDestinoBrasilCidade->setDbValue($row['benefViagemDestinoBrasilCidade']);
        $this->benefViagemDestinoExtPais->setDbValue($row['benefViagemDestinoExtPais']);
        $this->benefViagemDestinoExtCidade->setDbValue($row['benefViagemDestinoExtCidade']);
        $this->benefViagemTipoTrecho->setDbValue($row['benefViagemTipoTrecho']);
        $this->benefViagemPassagemMoeda->setDbValue($row['benefViagemPassagemMoeda']);
        $this->benefViagemPassagemValor->setDbValue($row['benefViagemPassagemValor']);
        $this->institN1Visitada->setDbValue($row['institN1Visitada']);
        $this->institN2Visitada->setDbValue($row['institN2Visitada']);
        $this->institN3Visitada->setDbValue($row['institN3Visitada']);
        $this->institVisitadaBrasilOuExt->setDbValue($row['institVisitadaBrasilOuExt']);
        $this->institVisitadaBrasilCidade->setDbValue($row['institVisitadaBrasilCidade']);
        $this->institVisitadaBrasilUF->setDbValue($row['institVisitadaBrasilUF']);
        $this->institVisitadaExtPais->setDbValue($row['institVisitadaExtPais']);
        $this->institVisitadaExtCidade->setDbValue($row['institVisitadaExtCidade']);
        $this->institN1Ministrante->setDbValue($row['institN1Ministrante']);
        $this->institN2Ministrante->setDbValue($row['institN2Ministrante']);
        $this->institN3Ministrante->setDbValue($row['institN3Ministrante']);
        $this->institMinistranteBrasilOuExt->setDbValue($row['institMinistranteBrasilOuExt']);
        $this->institMinistranteBrasilUF->setDbValue($row['institMinistranteBrasilUF']);
        $this->institMinistranteBrasilCidade->setDbValue($row['institMinistranteBrasilCidade']);
        $this->institMinistranteExtPais->setDbValue($row['institMinistranteExtPais']);
        $this->institMinistranteExtCidade->setDbValue($row['institMinistranteExtCidade']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idGeral'] = $this->idGeral->DefaultValue;
        $row['ano'] = $this->ano->DefaultValue;
        $row['seqAno'] = $this->seqAno->DefaultValue;
        $row['observbenef'] = $this->observbenef->DefaultValue;
        $row['numeroAta'] = $this->numeroAta->DefaultValue;
        $row['dataAta'] = $this->dataAta->DefaultValue;
        $row['paginaProcesso'] = $this->paginaProcesso->DefaultValue;
        $row['numeroProcesso'] = $this->numeroProcesso->DefaultValue;
        $row['processoPai'] = $this->processoPai->DefaultValue;
        $row['comissao'] = $this->comissao->DefaultValue;
        $row['setor'] = $this->setor->DefaultValue;
        $row['nomeBenefPF'] = $this->nomeBenefPF->DefaultValue;
        $row['sexoBenefPF'] = $this->sexoBenefPF->DefaultValue;
        $row['institN1VinculPF'] = $this->institN1VinculPF->DefaultValue;
        $row['institN2VinculPF'] = $this->institN2VinculPF->DefaultValue;
        $row['institN3VinculPF'] = $this->institN3VinculPF->DefaultValue;
        $row['localizBrasilInstitVinculPF'] = $this->localizBrasilInstitVinculPF->DefaultValue;
        $row['localizExtInstitVinculPF'] = $this->localizExtInstitVinculPF->DefaultValue;
        $row['institN1BenefPJ'] = $this->institN1BenefPJ->DefaultValue;
        $row['institN2BenefPJ'] = $this->institN2BenefPJ->DefaultValue;
        $row['institN3BenefPJ'] = $this->institN3BenefPJ->DefaultValue;
        $row['localizBrasilInstitBenefPJ'] = $this->localizBrasilInstitBenefPJ->DefaultValue;
        $row['localizExtInstitBenefPJ'] = $this->localizExtInstitBenefPJ->DefaultValue;
        $row['nomeSolic'] = $this->nomeSolic->DefaultValue;
        $row['sexoSolic'] = $this->sexoSolic->DefaultValue;
        $row['institN1VinculSolic'] = $this->institN1VinculSolic->DefaultValue;
        $row['institN2VinculSolic'] = $this->institN2VinculSolic->DefaultValue;
        $row['institN3VinculSolic'] = $this->institN3VinculSolic->DefaultValue;
        $row['localizBrasilInstitVinculSolic'] = $this->localizBrasilInstitVinculSolic->DefaultValue;
        $row['localizExtInstitVinculSolic'] = $this->localizExtInstitVinculSolic->DefaultValue;
        $row['benefDeliberacaoTipo'] = $this->benefDeliberacaoTipo->DefaultValue;
        $row['benefDeliberacaoDescricao'] = $this->benefDeliberacaoDescricao->DefaultValue;
        $row['benefTipo'] = $this->benefTipo->DefaultValue;
        $row['benefBolsaCategoria'] = $this->benefBolsaCategoria->DefaultValue;
        $row['benefBolsaNivel'] = $this->benefBolsaNivel->DefaultValue;
        $row['benefAuxilioCategoria'] = $this->benefAuxilioCategoria->DefaultValue;
        $row['benefAuxilioNomeEvento'] = $this->benefAuxilioNomeEvento->DefaultValue;
        $row['benefQuantidade'] = $this->benefQuantidade->DefaultValue;
        $row['benefValorMensal'] = $this->benefValorMensal->DefaultValue;
        $row['benefComplementoMensal'] = $this->benefComplementoMensal->DefaultValue;
        $row['benefDuracao'] = $this->benefDuracao->DefaultValue;
        $row['benefBolsaMoeda'] = $this->benefBolsaMoeda->DefaultValue;
        $row['benefBolsaMontante'] = $this->benefBolsaMontante->DefaultValue;
        $row['benefAuxilioMoeda'] = $this->benefAuxilioMoeda->DefaultValue;
        $row['benefAuxilioMontante'] = $this->benefAuxilioMontante->DefaultValue;
        $row['nomeOrient'] = $this->nomeOrient->DefaultValue;
        $row['sexoOrient'] = $this->sexoOrient->DefaultValue;
        $row['institN1VinculOrient'] = $this->institN1VinculOrient->DefaultValue;
        $row['institN2VinculOrient'] = $this->institN2VinculOrient->DefaultValue;
        $row['institN3VinculOrient'] = $this->institN3VinculOrient->DefaultValue;
        $row['benefViagemBrasilOuExt'] = $this->benefViagemBrasilOuExt->DefaultValue;
        $row['localizBrasilInstitVinculOrient'] = $this->localizBrasilInstitVinculOrient->DefaultValue;
        $row['localizExtInstitVinculOrient'] = $this->localizExtInstitVinculOrient->DefaultValue;
        $row['benefViagemOrigemBrasilUF'] = $this->benefViagemOrigemBrasilUF->DefaultValue;
        $row['benefViagemOrigemBrasilCidade'] = $this->benefViagemOrigemBrasilCidade->DefaultValue;
        $row['benefViagemOrigemExtPais'] = $this->benefViagemOrigemExtPais->DefaultValue;
        $row['benefViagemOrigemExtCidade'] = $this->benefViagemOrigemExtCidade->DefaultValue;
        $row['benefViagemDestinoBrasilOuExt'] = $this->benefViagemDestinoBrasilOuExt->DefaultValue;
        $row['benefViagemDestinoBrasilUF'] = $this->benefViagemDestinoBrasilUF->DefaultValue;
        $row['benefViagemDestinoBrasilCidade'] = $this->benefViagemDestinoBrasilCidade->DefaultValue;
        $row['benefViagemDestinoExtPais'] = $this->benefViagemDestinoExtPais->DefaultValue;
        $row['benefViagemDestinoExtCidade'] = $this->benefViagemDestinoExtCidade->DefaultValue;
        $row['benefViagemTipoTrecho'] = $this->benefViagemTipoTrecho->DefaultValue;
        $row['benefViagemPassagemMoeda'] = $this->benefViagemPassagemMoeda->DefaultValue;
        $row['benefViagemPassagemValor'] = $this->benefViagemPassagemValor->DefaultValue;
        $row['institN1Visitada'] = $this->institN1Visitada->DefaultValue;
        $row['institN2Visitada'] = $this->institN2Visitada->DefaultValue;
        $row['institN3Visitada'] = $this->institN3Visitada->DefaultValue;
        $row['institVisitadaBrasilOuExt'] = $this->institVisitadaBrasilOuExt->DefaultValue;
        $row['institVisitadaBrasilCidade'] = $this->institVisitadaBrasilCidade->DefaultValue;
        $row['institVisitadaBrasilUF'] = $this->institVisitadaBrasilUF->DefaultValue;
        $row['institVisitadaExtPais'] = $this->institVisitadaExtPais->DefaultValue;
        $row['institVisitadaExtCidade'] = $this->institVisitadaExtCidade->DefaultValue;
        $row['institN1Ministrante'] = $this->institN1Ministrante->DefaultValue;
        $row['institN2Ministrante'] = $this->institN2Ministrante->DefaultValue;
        $row['institN3Ministrante'] = $this->institN3Ministrante->DefaultValue;
        $row['institMinistranteBrasilOuExt'] = $this->institMinistranteBrasilOuExt->DefaultValue;
        $row['institMinistranteBrasilUF'] = $this->institMinistranteBrasilUF->DefaultValue;
        $row['institMinistranteBrasilCidade'] = $this->institMinistranteBrasilCidade->DefaultValue;
        $row['institMinistranteExtPais'] = $this->institMinistranteExtPais->DefaultValue;
        $row['institMinistranteExtCidade'] = $this->institMinistranteExtCidade->DefaultValue;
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

        // observbenef

        // numeroAta

        // dataAta

        // paginaProcesso

        // numeroProcesso

        // processoPai

        // comissao

        // setor

        // nomeBenefPF

        // sexoBenefPF

        // institN1VinculPF

        // institN2VinculPF

        // institN3VinculPF

        // localizBrasilInstitVinculPF

        // localizExtInstitVinculPF

        // institN1BenefPJ

        // institN2BenefPJ

        // institN3BenefPJ

        // localizBrasilInstitBenefPJ

        // localizExtInstitBenefPJ

        // nomeSolic

        // sexoSolic

        // institN1VinculSolic

        // institN2VinculSolic

        // institN3VinculSolic

        // localizBrasilInstitVinculSolic

        // localizExtInstitVinculSolic

        // benefDeliberacaoTipo

        // benefDeliberacaoDescricao

        // benefTipo

        // benefBolsaCategoria

        // benefBolsaNivel

        // benefAuxilioCategoria

        // benefAuxilioNomeEvento

        // benefQuantidade

        // benefValorMensal

        // benefComplementoMensal

        // benefDuracao

        // benefBolsaMoeda

        // benefBolsaMontante

        // benefAuxilioMoeda

        // benefAuxilioMontante

        // nomeOrient

        // sexoOrient

        // institN1VinculOrient

        // institN2VinculOrient

        // institN3VinculOrient

        // benefViagemBrasilOuExt

        // localizBrasilInstitVinculOrient

        // localizExtInstitVinculOrient

        // benefViagemOrigemBrasilUF

        // benefViagemOrigemBrasilCidade

        // benefViagemOrigemExtPais

        // benefViagemOrigemExtCidade

        // benefViagemDestinoBrasilOuExt

        // benefViagemDestinoBrasilUF

        // benefViagemDestinoBrasilCidade

        // benefViagemDestinoExtPais

        // benefViagemDestinoExtCidade

        // benefViagemTipoTrecho

        // benefViagemPassagemMoeda

        // benefViagemPassagemValor

        // institN1Visitada

        // institN2Visitada

        // institN3Visitada

        // institVisitadaBrasilOuExt

        // institVisitadaBrasilCidade

        // institVisitadaBrasilUF

        // institVisitadaExtPais

        // institVisitadaExtCidade

        // institN1Ministrante

        // institN2Ministrante

        // institN3Ministrante

        // institMinistranteBrasilOuExt

        // institMinistranteBrasilUF

        // institMinistranteBrasilCidade

        // institMinistranteExtPais

        // institMinistranteExtCidade

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idGeral
            $this->idGeral->ViewValue = $this->idGeral->CurrentValue;
            $this->idGeral->ViewCustomAttributes = "";

            // ano
            $this->ano->ViewValue = $this->ano->CurrentValue;
            $this->ano->ViewCustomAttributes = "";

            // seqAno
            $this->seqAno->ViewValue = $this->seqAno->CurrentValue;
            $this->seqAno->ViewValue = FormatNumber($this->seqAno->ViewValue, $this->seqAno->formatPattern());
            $this->seqAno->ViewCustomAttributes = "";

            // numeroAta
            $this->numeroAta->ViewValue = $this->numeroAta->CurrentValue;
            $this->numeroAta->ViewValue = FormatNumber($this->numeroAta->ViewValue, $this->numeroAta->formatPattern());
            $this->numeroAta->ViewCustomAttributes = "";

            // dataAta
            $this->dataAta->ViewValue = $this->dataAta->CurrentValue;
            $this->dataAta->ViewValue = FormatDateTime($this->dataAta->ViewValue, $this->dataAta->formatPattern());
            $this->dataAta->ViewCustomAttributes = "";

            // paginaProcesso
            $this->paginaProcesso->ViewValue = $this->paginaProcesso->CurrentValue;
            $this->paginaProcesso->ViewCustomAttributes = "";

            // numeroProcesso
            $this->numeroProcesso->ViewValue = $this->numeroProcesso->CurrentValue;
            $this->numeroProcesso->ViewCustomAttributes = "";

            // processoPai
            $this->processoPai->ViewValue = $this->processoPai->CurrentValue;
            $this->processoPai->ViewCustomAttributes = "";

            // comissao
            $this->comissao->ViewValue = $this->comissao->CurrentValue;
            $this->comissao->ViewCustomAttributes = "";

            // setor
            $this->setor->ViewValue = $this->setor->CurrentValue;
            $this->setor->ViewCustomAttributes = "";

            // nomeBenefPF
            $this->nomeBenefPF->ViewValue = $this->nomeBenefPF->CurrentValue;
            $this->nomeBenefPF->ViewCustomAttributes = "";

            // sexoBenefPF
            $this->sexoBenefPF->ViewValue = $this->sexoBenefPF->CurrentValue;
            $this->sexoBenefPF->ViewCustomAttributes = "";

            // institN1VinculPF
            $this->institN1VinculPF->ViewValue = $this->institN1VinculPF->CurrentValue;
            $this->institN1VinculPF->ViewCustomAttributes = "";

            // institN2VinculPF
            $this->institN2VinculPF->ViewValue = $this->institN2VinculPF->CurrentValue;
            $this->institN2VinculPF->ViewCustomAttributes = "";

            // institN3VinculPF
            $this->institN3VinculPF->ViewValue = $this->institN3VinculPF->CurrentValue;
            $this->institN3VinculPF->ViewCustomAttributes = "";

            // localizBrasilInstitVinculPF
            $this->localizBrasilInstitVinculPF->ViewValue = $this->localizBrasilInstitVinculPF->CurrentValue;
            $this->localizBrasilInstitVinculPF->ViewCustomAttributes = "";

            // localizExtInstitVinculPF
            $this->localizExtInstitVinculPF->ViewValue = $this->localizExtInstitVinculPF->CurrentValue;
            $this->localizExtInstitVinculPF->ViewCustomAttributes = "";

            // institN1BenefPJ
            $this->institN1BenefPJ->ViewValue = $this->institN1BenefPJ->CurrentValue;
            $this->institN1BenefPJ->ViewCustomAttributes = "";

            // institN2BenefPJ
            $this->institN2BenefPJ->ViewValue = $this->institN2BenefPJ->CurrentValue;
            $this->institN2BenefPJ->ViewCustomAttributes = "";

            // institN3BenefPJ
            $this->institN3BenefPJ->ViewValue = $this->institN3BenefPJ->CurrentValue;
            $this->institN3BenefPJ->ViewCustomAttributes = "";

            // localizBrasilInstitBenefPJ
            $this->localizBrasilInstitBenefPJ->ViewValue = $this->localizBrasilInstitBenefPJ->CurrentValue;
            $this->localizBrasilInstitBenefPJ->ViewCustomAttributes = "";

            // localizExtInstitBenefPJ
            $this->localizExtInstitBenefPJ->ViewValue = $this->localizExtInstitBenefPJ->CurrentValue;
            $this->localizExtInstitBenefPJ->ViewCustomAttributes = "";

            // nomeSolic
            $this->nomeSolic->ViewValue = $this->nomeSolic->CurrentValue;
            $this->nomeSolic->ViewCustomAttributes = "";

            // sexoSolic
            $this->sexoSolic->ViewValue = $this->sexoSolic->CurrentValue;
            $this->sexoSolic->ViewCustomAttributes = "";

            // institN1VinculSolic
            $this->institN1VinculSolic->ViewValue = $this->institN1VinculSolic->CurrentValue;
            $this->institN1VinculSolic->ViewCustomAttributes = "";

            // institN2VinculSolic
            $this->institN2VinculSolic->ViewValue = $this->institN2VinculSolic->CurrentValue;
            $this->institN2VinculSolic->ViewCustomAttributes = "";

            // institN3VinculSolic
            $this->institN3VinculSolic->ViewValue = $this->institN3VinculSolic->CurrentValue;
            $this->institN3VinculSolic->ViewCustomAttributes = "";

            // localizBrasilInstitVinculSolic
            $this->localizBrasilInstitVinculSolic->ViewValue = $this->localizBrasilInstitVinculSolic->CurrentValue;
            $this->localizBrasilInstitVinculSolic->ViewCustomAttributes = "";

            // localizExtInstitVinculSolic
            $this->localizExtInstitVinculSolic->ViewValue = $this->localizExtInstitVinculSolic->CurrentValue;
            $this->localizExtInstitVinculSolic->ViewCustomAttributes = "";

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->ViewValue = $this->benefDeliberacaoTipo->CurrentValue;
            $this->benefDeliberacaoTipo->ViewCustomAttributes = "";

            // benefTipo
            $this->benefTipo->ViewValue = $this->benefTipo->CurrentValue;
            $this->benefTipo->ViewCustomAttributes = "";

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
            $this->benefQuantidade->ViewCustomAttributes = "";

            // benefValorMensal
            $this->benefValorMensal->ViewValue = $this->benefValorMensal->CurrentValue;
            $this->benefValorMensal->ViewCustomAttributes = "";

            // benefComplementoMensal
            $this->benefComplementoMensal->ViewValue = $this->benefComplementoMensal->CurrentValue;
            $this->benefComplementoMensal->ViewCustomAttributes = "";

            // benefDuracao
            $this->benefDuracao->ViewValue = $this->benefDuracao->CurrentValue;
            $this->benefDuracao->ViewCustomAttributes = "";

            // benefBolsaMoeda
            $this->benefBolsaMoeda->ViewValue = $this->benefBolsaMoeda->CurrentValue;
            $this->benefBolsaMoeda->ViewCustomAttributes = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->ViewValue = $this->benefBolsaMontante->CurrentValue;
            $this->benefBolsaMontante->ViewCustomAttributes = "";

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->ViewValue = $this->benefAuxilioMoeda->CurrentValue;
            $this->benefAuxilioMoeda->ViewCustomAttributes = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->ViewValue = $this->benefAuxilioMontante->CurrentValue;
            $this->benefAuxilioMontante->ViewCustomAttributes = "";

            // nomeOrient
            $this->nomeOrient->ViewValue = $this->nomeOrient->CurrentValue;
            $this->nomeOrient->ViewCustomAttributes = "";

            // sexoOrient
            $this->sexoOrient->ViewValue = $this->sexoOrient->CurrentValue;
            $this->sexoOrient->ViewCustomAttributes = "";

            // institN1VinculOrient
            $this->institN1VinculOrient->ViewValue = $this->institN1VinculOrient->CurrentValue;
            $this->institN1VinculOrient->ViewCustomAttributes = "";

            // institN2VinculOrient
            $this->institN2VinculOrient->ViewValue = $this->institN2VinculOrient->CurrentValue;
            $this->institN2VinculOrient->ViewCustomAttributes = "";

            // institN3VinculOrient
            $this->institN3VinculOrient->ViewValue = $this->institN3VinculOrient->CurrentValue;
            $this->institN3VinculOrient->ViewCustomAttributes = "";

            // benefViagemBrasilOuExt
            $this->benefViagemBrasilOuExt->ViewValue = $this->benefViagemBrasilOuExt->CurrentValue;
            $this->benefViagemBrasilOuExt->ViewCustomAttributes = "";

            // localizBrasilInstitVinculOrient
            $this->localizBrasilInstitVinculOrient->ViewValue = $this->localizBrasilInstitVinculOrient->CurrentValue;
            $this->localizBrasilInstitVinculOrient->ViewCustomAttributes = "";

            // localizExtInstitVinculOrient
            $this->localizExtInstitVinculOrient->ViewValue = $this->localizExtInstitVinculOrient->CurrentValue;
            $this->localizExtInstitVinculOrient->ViewCustomAttributes = "";

            // benefViagemOrigemBrasilUF
            $this->benefViagemOrigemBrasilUF->ViewValue = $this->benefViagemOrigemBrasilUF->CurrentValue;
            $this->benefViagemOrigemBrasilUF->ViewCustomAttributes = "";

            // benefViagemOrigemBrasilCidade
            $this->benefViagemOrigemBrasilCidade->ViewValue = $this->benefViagemOrigemBrasilCidade->CurrentValue;
            $this->benefViagemOrigemBrasilCidade->ViewCustomAttributes = "";

            // benefViagemOrigemExtPais
            $this->benefViagemOrigemExtPais->ViewValue = $this->benefViagemOrigemExtPais->CurrentValue;
            $this->benefViagemOrigemExtPais->ViewCustomAttributes = "";

            // benefViagemOrigemExtCidade
            $this->benefViagemOrigemExtCidade->ViewValue = $this->benefViagemOrigemExtCidade->CurrentValue;
            $this->benefViagemOrigemExtCidade->ViewCustomAttributes = "";

            // benefViagemDestinoBrasilOuExt
            $this->benefViagemDestinoBrasilOuExt->ViewValue = $this->benefViagemDestinoBrasilOuExt->CurrentValue;
            $this->benefViagemDestinoBrasilOuExt->ViewCustomAttributes = "";

            // benefViagemDestinoBrasilUF
            $this->benefViagemDestinoBrasilUF->ViewValue = $this->benefViagemDestinoBrasilUF->CurrentValue;
            $this->benefViagemDestinoBrasilUF->ViewCustomAttributes = "";

            // benefViagemDestinoBrasilCidade
            $this->benefViagemDestinoBrasilCidade->ViewValue = $this->benefViagemDestinoBrasilCidade->CurrentValue;
            $this->benefViagemDestinoBrasilCidade->ViewCustomAttributes = "";

            // benefViagemDestinoExtPais
            $this->benefViagemDestinoExtPais->ViewValue = $this->benefViagemDestinoExtPais->CurrentValue;
            $this->benefViagemDestinoExtPais->ViewCustomAttributes = "";

            // benefViagemDestinoExtCidade
            $this->benefViagemDestinoExtCidade->ViewValue = $this->benefViagemDestinoExtCidade->CurrentValue;
            $this->benefViagemDestinoExtCidade->ViewCustomAttributes = "";

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->ViewValue = $this->benefViagemTipoTrecho->CurrentValue;
            $this->benefViagemTipoTrecho->ViewCustomAttributes = "";

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->ViewValue = $this->benefViagemPassagemMoeda->CurrentValue;
            $this->benefViagemPassagemMoeda->ViewCustomAttributes = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->ViewValue = $this->benefViagemPassagemValor->CurrentValue;
            $this->benefViagemPassagemValor->ViewCustomAttributes = "";

            // institN1Visitada
            $this->institN1Visitada->ViewValue = $this->institN1Visitada->CurrentValue;
            $this->institN1Visitada->ViewCustomAttributes = "";

            // institN2Visitada
            $this->institN2Visitada->ViewValue = $this->institN2Visitada->CurrentValue;
            $this->institN2Visitada->ViewCustomAttributes = "";

            // institN3Visitada
            $this->institN3Visitada->ViewValue = $this->institN3Visitada->CurrentValue;
            $this->institN3Visitada->ViewCustomAttributes = "";

            // institVisitadaBrasilOuExt
            $this->institVisitadaBrasilOuExt->ViewValue = $this->institVisitadaBrasilOuExt->CurrentValue;
            $this->institVisitadaBrasilOuExt->ViewCustomAttributes = "";

            // institVisitadaBrasilCidade
            $this->institVisitadaBrasilCidade->ViewValue = $this->institVisitadaBrasilCidade->CurrentValue;
            $this->institVisitadaBrasilCidade->ViewCustomAttributes = "";

            // institVisitadaBrasilUF
            $this->institVisitadaBrasilUF->ViewValue = $this->institVisitadaBrasilUF->CurrentValue;
            $this->institVisitadaBrasilUF->ViewCustomAttributes = "";

            // institVisitadaExtPais
            $this->institVisitadaExtPais->ViewValue = $this->institVisitadaExtPais->CurrentValue;
            $this->institVisitadaExtPais->ViewCustomAttributes = "";

            // institVisitadaExtCidade
            $this->institVisitadaExtCidade->ViewValue = $this->institVisitadaExtCidade->CurrentValue;
            $this->institVisitadaExtCidade->ViewCustomAttributes = "";

            // institN1Ministrante
            $this->institN1Ministrante->ViewValue = $this->institN1Ministrante->CurrentValue;
            $this->institN1Ministrante->ViewCustomAttributes = "";

            // institN2Ministrante
            $this->institN2Ministrante->ViewValue = $this->institN2Ministrante->CurrentValue;
            $this->institN2Ministrante->ViewCustomAttributes = "";

            // institN3Ministrante
            $this->institN3Ministrante->ViewValue = $this->institN3Ministrante->CurrentValue;
            $this->institN3Ministrante->ViewCustomAttributes = "";

            // institMinistranteBrasilOuExt
            $this->institMinistranteBrasilOuExt->ViewValue = $this->institMinistranteBrasilOuExt->CurrentValue;
            $this->institMinistranteBrasilOuExt->ViewCustomAttributes = "";

            // institMinistranteBrasilUF
            $this->institMinistranteBrasilUF->ViewValue = $this->institMinistranteBrasilUF->CurrentValue;
            $this->institMinistranteBrasilUF->ViewCustomAttributes = "";

            // institMinistranteBrasilCidade
            $this->institMinistranteBrasilCidade->ViewValue = $this->institMinistranteBrasilCidade->CurrentValue;
            $this->institMinistranteBrasilCidade->ViewCustomAttributes = "";

            // institMinistranteExtPais
            $this->institMinistranteExtPais->ViewValue = $this->institMinistranteExtPais->CurrentValue;
            $this->institMinistranteExtPais->ViewCustomAttributes = "";

            // institMinistranteExtCidade
            $this->institMinistranteExtCidade->ViewValue = $this->institMinistranteExtCidade->CurrentValue;
            $this->institMinistranteExtCidade->ViewCustomAttributes = "";

            // idGeral
            $this->idGeral->LinkCustomAttributes = "";
            $this->idGeral->HrefValue = "";
            $this->idGeral->TooltipValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";
            $this->ano->TooltipValue = "";
            if (!$this->isExport()) {
                $this->ano->ViewValue = $this->highlightValue($this->ano);
            }

            // seqAno
            $this->seqAno->LinkCustomAttributes = "";
            $this->seqAno->HrefValue = "";
            $this->seqAno->TooltipValue = "";

            // numeroAta
            $this->numeroAta->LinkCustomAttributes = "";
            $this->numeroAta->HrefValue = "";
            $this->numeroAta->TooltipValue = "";

            // dataAta
            $this->dataAta->LinkCustomAttributes = "";
            $this->dataAta->HrefValue = "";
            $this->dataAta->TooltipValue = "";

            // paginaProcesso
            $this->paginaProcesso->LinkCustomAttributes = "";
            $this->paginaProcesso->HrefValue = "";
            $this->paginaProcesso->TooltipValue = "";
            if (!$this->isExport()) {
                $this->paginaProcesso->ViewValue = $this->highlightValue($this->paginaProcesso);
            }

            // numeroProcesso
            $this->numeroProcesso->LinkCustomAttributes = "";
            $this->numeroProcesso->HrefValue = "";
            $this->numeroProcesso->TooltipValue = "";
            if (!$this->isExport()) {
                $this->numeroProcesso->ViewValue = $this->highlightValue($this->numeroProcesso);
            }

            // processoPai
            $this->processoPai->LinkCustomAttributes = "";
            $this->processoPai->HrefValue = "";
            $this->processoPai->TooltipValue = "";
            if (!$this->isExport()) {
                $this->processoPai->ViewValue = $this->highlightValue($this->processoPai);
            }

            // comissao
            $this->comissao->LinkCustomAttributes = "";
            $this->comissao->HrefValue = "";
            $this->comissao->TooltipValue = "";
            if (!$this->isExport()) {
                $this->comissao->ViewValue = $this->highlightValue($this->comissao);
            }

            // setor
            $this->setor->LinkCustomAttributes = "";
            $this->setor->HrefValue = "";
            $this->setor->TooltipValue = "";
            if (!$this->isExport()) {
                $this->setor->ViewValue = $this->highlightValue($this->setor);
            }

            // nomeBenefPF
            $this->nomeBenefPF->LinkCustomAttributes = "";
            $this->nomeBenefPF->HrefValue = "";
            $this->nomeBenefPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nomeBenefPF->ViewValue = $this->highlightValue($this->nomeBenefPF);
            }

            // sexoBenefPF
            $this->sexoBenefPF->LinkCustomAttributes = "";
            $this->sexoBenefPF->HrefValue = "";
            $this->sexoBenefPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->sexoBenefPF->ViewValue = $this->highlightValue($this->sexoBenefPF);
            }

            // institN1VinculPF
            $this->institN1VinculPF->LinkCustomAttributes = "";
            $this->institN1VinculPF->HrefValue = "";
            $this->institN1VinculPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1VinculPF->ViewValue = $this->highlightValue($this->institN1VinculPF);
            }

            // institN2VinculPF
            $this->institN2VinculPF->LinkCustomAttributes = "";
            $this->institN2VinculPF->HrefValue = "";
            $this->institN2VinculPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2VinculPF->ViewValue = $this->highlightValue($this->institN2VinculPF);
            }

            // institN3VinculPF
            $this->institN3VinculPF->LinkCustomAttributes = "";
            $this->institN3VinculPF->HrefValue = "";
            $this->institN3VinculPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3VinculPF->ViewValue = $this->highlightValue($this->institN3VinculPF);
            }

            // localizBrasilInstitVinculPF
            $this->localizBrasilInstitVinculPF->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculPF->HrefValue = "";
            $this->localizBrasilInstitVinculPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizBrasilInstitVinculPF->ViewValue = $this->highlightValue($this->localizBrasilInstitVinculPF);
            }

            // localizExtInstitVinculPF
            $this->localizExtInstitVinculPF->LinkCustomAttributes = "";
            $this->localizExtInstitVinculPF->HrefValue = "";
            $this->localizExtInstitVinculPF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizExtInstitVinculPF->ViewValue = $this->highlightValue($this->localizExtInstitVinculPF);
            }

            // institN1BenefPJ
            $this->institN1BenefPJ->LinkCustomAttributes = "";
            $this->institN1BenefPJ->HrefValue = "";
            $this->institN1BenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1BenefPJ->ViewValue = $this->highlightValue($this->institN1BenefPJ);
            }

            // institN2BenefPJ
            $this->institN2BenefPJ->LinkCustomAttributes = "";
            $this->institN2BenefPJ->HrefValue = "";
            $this->institN2BenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2BenefPJ->ViewValue = $this->highlightValue($this->institN2BenefPJ);
            }

            // institN3BenefPJ
            $this->institN3BenefPJ->LinkCustomAttributes = "";
            $this->institN3BenefPJ->HrefValue = "";
            $this->institN3BenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3BenefPJ->ViewValue = $this->highlightValue($this->institN3BenefPJ);
            }

            // localizBrasilInstitBenefPJ
            $this->localizBrasilInstitBenefPJ->LinkCustomAttributes = "";
            $this->localizBrasilInstitBenefPJ->HrefValue = "";
            $this->localizBrasilInstitBenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizBrasilInstitBenefPJ->ViewValue = $this->highlightValue($this->localizBrasilInstitBenefPJ);
            }

            // localizExtInstitBenefPJ
            $this->localizExtInstitBenefPJ->LinkCustomAttributes = "";
            $this->localizExtInstitBenefPJ->HrefValue = "";
            $this->localizExtInstitBenefPJ->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizExtInstitBenefPJ->ViewValue = $this->highlightValue($this->localizExtInstitBenefPJ);
            }

            // nomeSolic
            $this->nomeSolic->LinkCustomAttributes = "";
            $this->nomeSolic->HrefValue = "";
            $this->nomeSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nomeSolic->ViewValue = $this->highlightValue($this->nomeSolic);
            }

            // sexoSolic
            $this->sexoSolic->LinkCustomAttributes = "";
            $this->sexoSolic->HrefValue = "";
            $this->sexoSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->sexoSolic->ViewValue = $this->highlightValue($this->sexoSolic);
            }

            // institN1VinculSolic
            $this->institN1VinculSolic->LinkCustomAttributes = "";
            $this->institN1VinculSolic->HrefValue = "";
            $this->institN1VinculSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1VinculSolic->ViewValue = $this->highlightValue($this->institN1VinculSolic);
            }

            // institN2VinculSolic
            $this->institN2VinculSolic->LinkCustomAttributes = "";
            $this->institN2VinculSolic->HrefValue = "";
            $this->institN2VinculSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2VinculSolic->ViewValue = $this->highlightValue($this->institN2VinculSolic);
            }

            // institN3VinculSolic
            $this->institN3VinculSolic->LinkCustomAttributes = "";
            $this->institN3VinculSolic->HrefValue = "";
            $this->institN3VinculSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3VinculSolic->ViewValue = $this->highlightValue($this->institN3VinculSolic);
            }

            // localizBrasilInstitVinculSolic
            $this->localizBrasilInstitVinculSolic->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculSolic->HrefValue = "";
            $this->localizBrasilInstitVinculSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizBrasilInstitVinculSolic->ViewValue = $this->highlightValue($this->localizBrasilInstitVinculSolic);
            }

            // localizExtInstitVinculSolic
            $this->localizExtInstitVinculSolic->LinkCustomAttributes = "";
            $this->localizExtInstitVinculSolic->HrefValue = "";
            $this->localizExtInstitVinculSolic->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizExtInstitVinculSolic->ViewValue = $this->highlightValue($this->localizExtInstitVinculSolic);
            }

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->benefDeliberacaoTipo->HrefValue = "";
            $this->benefDeliberacaoTipo->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefDeliberacaoTipo->ViewValue = $this->highlightValue($this->benefDeliberacaoTipo);
            }

            // benefTipo
            $this->benefTipo->LinkCustomAttributes = "";
            $this->benefTipo->HrefValue = "";
            $this->benefTipo->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefTipo->ViewValue = $this->highlightValue($this->benefTipo);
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
            if (!$this->isExport()) {
                $this->benefQuantidade->ViewValue = $this->highlightValue($this->benefQuantidade);
            }

            // benefValorMensal
            $this->benefValorMensal->LinkCustomAttributes = "";
            $this->benefValorMensal->HrefValue = "";
            $this->benefValorMensal->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefValorMensal->ViewValue = $this->highlightValue($this->benefValorMensal);
            }

            // benefComplementoMensal
            $this->benefComplementoMensal->LinkCustomAttributes = "";
            $this->benefComplementoMensal->HrefValue = "";
            $this->benefComplementoMensal->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefComplementoMensal->ViewValue = $this->highlightValue($this->benefComplementoMensal);
            }

            // benefDuracao
            $this->benefDuracao->LinkCustomAttributes = "";
            $this->benefDuracao->HrefValue = "";
            $this->benefDuracao->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefDuracao->ViewValue = $this->highlightValue($this->benefDuracao);
            }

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
            if (!$this->isExport()) {
                $this->benefBolsaMontante->ViewValue = $this->highlightValue($this->benefBolsaMontante);
            }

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
            if (!$this->isExport()) {
                $this->benefAuxilioMontante->ViewValue = $this->highlightValue($this->benefAuxilioMontante);
            }

            // nomeOrient
            $this->nomeOrient->LinkCustomAttributes = "";
            $this->nomeOrient->HrefValue = "";
            $this->nomeOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->nomeOrient->ViewValue = $this->highlightValue($this->nomeOrient);
            }

            // sexoOrient
            $this->sexoOrient->LinkCustomAttributes = "";
            $this->sexoOrient->HrefValue = "";
            $this->sexoOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->sexoOrient->ViewValue = $this->highlightValue($this->sexoOrient);
            }

            // institN1VinculOrient
            $this->institN1VinculOrient->LinkCustomAttributes = "";
            $this->institN1VinculOrient->HrefValue = "";
            $this->institN1VinculOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1VinculOrient->ViewValue = $this->highlightValue($this->institN1VinculOrient);
            }

            // institN2VinculOrient
            $this->institN2VinculOrient->LinkCustomAttributes = "";
            $this->institN2VinculOrient->HrefValue = "";
            $this->institN2VinculOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2VinculOrient->ViewValue = $this->highlightValue($this->institN2VinculOrient);
            }

            // institN3VinculOrient
            $this->institN3VinculOrient->LinkCustomAttributes = "";
            $this->institN3VinculOrient->HrefValue = "";
            $this->institN3VinculOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3VinculOrient->ViewValue = $this->highlightValue($this->institN3VinculOrient);
            }

            // benefViagemBrasilOuExt
            $this->benefViagemBrasilOuExt->LinkCustomAttributes = "";
            $this->benefViagemBrasilOuExt->HrefValue = "";
            $this->benefViagemBrasilOuExt->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemBrasilOuExt->ViewValue = $this->highlightValue($this->benefViagemBrasilOuExt);
            }

            // localizBrasilInstitVinculOrient
            $this->localizBrasilInstitVinculOrient->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculOrient->HrefValue = "";
            $this->localizBrasilInstitVinculOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizBrasilInstitVinculOrient->ViewValue = $this->highlightValue($this->localizBrasilInstitVinculOrient);
            }

            // localizExtInstitVinculOrient
            $this->localizExtInstitVinculOrient->LinkCustomAttributes = "";
            $this->localizExtInstitVinculOrient->HrefValue = "";
            $this->localizExtInstitVinculOrient->TooltipValue = "";
            if (!$this->isExport()) {
                $this->localizExtInstitVinculOrient->ViewValue = $this->highlightValue($this->localizExtInstitVinculOrient);
            }

            // benefViagemOrigemBrasilUF
            $this->benefViagemOrigemBrasilUF->LinkCustomAttributes = "";
            $this->benefViagemOrigemBrasilUF->HrefValue = "";
            $this->benefViagemOrigemBrasilUF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemOrigemBrasilUF->ViewValue = $this->highlightValue($this->benefViagemOrigemBrasilUF);
            }

            // benefViagemOrigemBrasilCidade
            $this->benefViagemOrigemBrasilCidade->LinkCustomAttributes = "";
            $this->benefViagemOrigemBrasilCidade->HrefValue = "";
            $this->benefViagemOrigemBrasilCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemOrigemBrasilCidade->ViewValue = $this->highlightValue($this->benefViagemOrigemBrasilCidade);
            }

            // benefViagemOrigemExtPais
            $this->benefViagemOrigemExtPais->LinkCustomAttributes = "";
            $this->benefViagemOrigemExtPais->HrefValue = "";
            $this->benefViagemOrigemExtPais->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemOrigemExtPais->ViewValue = $this->highlightValue($this->benefViagemOrigemExtPais);
            }

            // benefViagemOrigemExtCidade
            $this->benefViagemOrigemExtCidade->LinkCustomAttributes = "";
            $this->benefViagemOrigemExtCidade->HrefValue = "";
            $this->benefViagemOrigemExtCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemOrigemExtCidade->ViewValue = $this->highlightValue($this->benefViagemOrigemExtCidade);
            }

            // benefViagemDestinoBrasilOuExt
            $this->benefViagemDestinoBrasilOuExt->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilOuExt->HrefValue = "";
            $this->benefViagemDestinoBrasilOuExt->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestinoBrasilOuExt->ViewValue = $this->highlightValue($this->benefViagemDestinoBrasilOuExt);
            }

            // benefViagemDestinoBrasilUF
            $this->benefViagemDestinoBrasilUF->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilUF->HrefValue = "";
            $this->benefViagemDestinoBrasilUF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestinoBrasilUF->ViewValue = $this->highlightValue($this->benefViagemDestinoBrasilUF);
            }

            // benefViagemDestinoBrasilCidade
            $this->benefViagemDestinoBrasilCidade->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilCidade->HrefValue = "";
            $this->benefViagemDestinoBrasilCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestinoBrasilCidade->ViewValue = $this->highlightValue($this->benefViagemDestinoBrasilCidade);
            }

            // benefViagemDestinoExtPais
            $this->benefViagemDestinoExtPais->LinkCustomAttributes = "";
            $this->benefViagemDestinoExtPais->HrefValue = "";
            $this->benefViagemDestinoExtPais->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestinoExtPais->ViewValue = $this->highlightValue($this->benefViagemDestinoExtPais);
            }

            // benefViagemDestinoExtCidade
            $this->benefViagemDestinoExtCidade->LinkCustomAttributes = "";
            $this->benefViagemDestinoExtCidade->HrefValue = "";
            $this->benefViagemDestinoExtCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->benefViagemDestinoExtCidade->ViewValue = $this->highlightValue($this->benefViagemDestinoExtCidade);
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
            if (!$this->isExport()) {
                $this->benefViagemPassagemValor->ViewValue = $this->highlightValue($this->benefViagemPassagemValor);
            }

            // institN1Visitada
            $this->institN1Visitada->LinkCustomAttributes = "";
            $this->institN1Visitada->HrefValue = "";
            $this->institN1Visitada->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1Visitada->ViewValue = $this->highlightValue($this->institN1Visitada);
            }

            // institN2Visitada
            $this->institN2Visitada->LinkCustomAttributes = "";
            $this->institN2Visitada->HrefValue = "";
            $this->institN2Visitada->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2Visitada->ViewValue = $this->highlightValue($this->institN2Visitada);
            }

            // institN3Visitada
            $this->institN3Visitada->LinkCustomAttributes = "";
            $this->institN3Visitada->HrefValue = "";
            $this->institN3Visitada->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3Visitada->ViewValue = $this->highlightValue($this->institN3Visitada);
            }

            // institVisitadaBrasilOuExt
            $this->institVisitadaBrasilOuExt->LinkCustomAttributes = "";
            $this->institVisitadaBrasilOuExt->HrefValue = "";
            $this->institVisitadaBrasilOuExt->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitadaBrasilOuExt->ViewValue = $this->highlightValue($this->institVisitadaBrasilOuExt);
            }

            // institVisitadaBrasilCidade
            $this->institVisitadaBrasilCidade->LinkCustomAttributes = "";
            $this->institVisitadaBrasilCidade->HrefValue = "";
            $this->institVisitadaBrasilCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitadaBrasilCidade->ViewValue = $this->highlightValue($this->institVisitadaBrasilCidade);
            }

            // institVisitadaBrasilUF
            $this->institVisitadaBrasilUF->LinkCustomAttributes = "";
            $this->institVisitadaBrasilUF->HrefValue = "";
            $this->institVisitadaBrasilUF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitadaBrasilUF->ViewValue = $this->highlightValue($this->institVisitadaBrasilUF);
            }

            // institVisitadaExtPais
            $this->institVisitadaExtPais->LinkCustomAttributes = "";
            $this->institVisitadaExtPais->HrefValue = "";
            $this->institVisitadaExtPais->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitadaExtPais->ViewValue = $this->highlightValue($this->institVisitadaExtPais);
            }

            // institVisitadaExtCidade
            $this->institVisitadaExtCidade->LinkCustomAttributes = "";
            $this->institVisitadaExtCidade->HrefValue = "";
            $this->institVisitadaExtCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institVisitadaExtCidade->ViewValue = $this->highlightValue($this->institVisitadaExtCidade);
            }

            // institN1Ministrante
            $this->institN1Ministrante->LinkCustomAttributes = "";
            $this->institN1Ministrante->HrefValue = "";
            $this->institN1Ministrante->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN1Ministrante->ViewValue = $this->highlightValue($this->institN1Ministrante);
            }

            // institN2Ministrante
            $this->institN2Ministrante->LinkCustomAttributes = "";
            $this->institN2Ministrante->HrefValue = "";
            $this->institN2Ministrante->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN2Ministrante->ViewValue = $this->highlightValue($this->institN2Ministrante);
            }

            // institN3Ministrante
            $this->institN3Ministrante->LinkCustomAttributes = "";
            $this->institN3Ministrante->HrefValue = "";
            $this->institN3Ministrante->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institN3Ministrante->ViewValue = $this->highlightValue($this->institN3Ministrante);
            }

            // institMinistranteBrasilOuExt
            $this->institMinistranteBrasilOuExt->LinkCustomAttributes = "";
            $this->institMinistranteBrasilOuExt->HrefValue = "";
            $this->institMinistranteBrasilOuExt->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistranteBrasilOuExt->ViewValue = $this->highlightValue($this->institMinistranteBrasilOuExt);
            }

            // institMinistranteBrasilUF
            $this->institMinistranteBrasilUF->LinkCustomAttributes = "";
            $this->institMinistranteBrasilUF->HrefValue = "";
            $this->institMinistranteBrasilUF->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistranteBrasilUF->ViewValue = $this->highlightValue($this->institMinistranteBrasilUF);
            }

            // institMinistranteBrasilCidade
            $this->institMinistranteBrasilCidade->LinkCustomAttributes = "";
            $this->institMinistranteBrasilCidade->HrefValue = "";
            $this->institMinistranteBrasilCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistranteBrasilCidade->ViewValue = $this->highlightValue($this->institMinistranteBrasilCidade);
            }

            // institMinistranteExtPais
            $this->institMinistranteExtPais->LinkCustomAttributes = "";
            $this->institMinistranteExtPais->HrefValue = "";
            $this->institMinistranteExtPais->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistranteExtPais->ViewValue = $this->highlightValue($this->institMinistranteExtPais);
            }

            // institMinistranteExtCidade
            $this->institMinistranteExtCidade->LinkCustomAttributes = "";
            $this->institMinistranteExtCidade->HrefValue = "";
            $this->institMinistranteExtCidade->TooltipValue = "";
            if (!$this->isExport()) {
                $this->institMinistranteExtCidade->ViewValue = $this->highlightValue($this->institMinistranteExtCidade);
            }
        }

        // Call Row Rendered event
        if ($this->RowType != ROWTYPE_AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Get export HTML tag
    protected function getExportTag($type, $custom = false)
    {
        global $Language;
        $pageUrl = $this->pageUrl(false);
        $exportUrl = GetUrl($pageUrl . "export=" . $type . ($custom ? "&amp;custom=1" : ""));
        if (SameText($type, "excel")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_ex_planilhalist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_ex_planilhalist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_ex_planilhalist\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_ex_planilhalist" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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
        $item->Body = "<a class=\"btn btn-default ew-search-toggle" . $searchToggleClass . "\" role=\"button\" title=\"" . $Language->phrase("SearchPanel") . "\" data-caption=\"" . $Language->phrase("SearchPanel") . "\" data-ew-action=\"search-toggle\" data-form=\"fp_ex_planilhasrch\" aria-pressed=\"" . ($searchToggleClass == " active" ? "true" : "false") . "\">" . $Language->phrase("SearchLink") . "</a>";
        $item->Visible = true;

        // Show all button
        $item = &$this->SearchOptions->add("showall");
        $item->Body = "<a class=\"btn btn-default ew-show-all\" title=\"" . $Language->phrase("ShowAll") . "\" data-caption=\"" . $Language->phrase("ShowAll") . "\" href=\"" . $pageUrl . "cmd=reset\">" . $Language->phrase("ShowAllBtn") . "</a>";
        $item->Visible = ($this->SearchWhere != $this->DefaultSearchWhere && $this->SearchWhere != "0=101");

        // Search highlight button
        $item = &$this->SearchOptions->add("searchhighlight");
        $item->Body = "<a class=\"btn btn-default ew-highlight active\" role=\"button\" title=\"" . $Language->phrase("Highlight") . "\" data-caption=\"" . $Language->phrase("Highlight") . "\" data-ew-action=\"highlight\" data-form=\"fp_ex_planilhasrch\" data-name=\"" . $this->highlightName() . "\">" . $Language->phrase("HighlightBtn") . "</a>";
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
