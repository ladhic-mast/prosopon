<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeVPessoaBeneficioGrid extends PPeVPessoaBeneficio
{
    use MessagesTrait;

    // Page ID
    public $PageID = "grid";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_v_pessoa_beneficio';

    // Page object name
    public $PageObjName = "PPeVPessoaBeneficioGrid";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

    // Grid form hidden field names
    public $FormName = "fp_pe_v_pessoa_beneficiogrid";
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
        $this->FormActionName .= "_" . $this->FormName;
        $this->OldKeyName .= "_" . $this->FormName;
        $this->FormBlankRowName .= "_" . $this->FormName;
        $this->FormKeyCountName .= "_" . $this->FormName;
        $GLOBALS["Grid"] = &$this;

        // Language object
        $Language = Container("language");

        // Parent constuctor
        parent::__construct();

        // Table object (p_pe_v_pessoa_beneficio)
        if (!isset($GLOBALS["p_pe_v_pessoa_beneficio"]) || get_class($GLOBALS["p_pe_v_pessoa_beneficio"]) == PROJECT_NAMESPACE . "p_pe_v_pessoa_beneficio") {
            $GLOBALS["p_pe_v_pessoa_beneficio"] = &$this;
        }
        $this->AddUrl = "ppevpessoabeneficioadd";

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_pe_v_pessoa_beneficio');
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

        // Export
        if ($this->CustomExport && $this->CustomExport == $this->Export && array_key_exists($this->CustomExport, Config("EXPORT_CLASSES"))) {
            $content = $this->getContents();
            if ($ExportFileName == "") {
                $ExportFileName = $this->TableVar;
            }
            $class = PROJECT_NAMESPACE . Config("EXPORT_CLASSES." . $this->CustomExport);
            if (class_exists($class)) {
                $tbl = Container("p_pe_v_pessoa_beneficio");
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
        unset($GLOBALS["Grid"]);
        if ($url === "") {
            return;
        }
        if (!IsApi() && method_exists($this, "pageRedirecting")) {
            $this->pageRedirecting($url);
        }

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
    public $ShowOtherOptions = false;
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

        // Get grid add count
        $gridaddcnt = Get(Config("TABLE_GRID_ADD_ROW_COUNT"), "");
        if (is_numeric($gridaddcnt) && $gridaddcnt > 0) {
            $this->GridAddRowCount = $gridaddcnt;
        }

        // Set up list options
        $this->setupListOptions();
        $this->idGeral->Visible = false;
        $this->idPessoa->Visible = false;
        $this->IDnumeroProcesso->setVisibility();
        $this->IDbenefTipo->setVisibility();
        $this->ano->setVisibility();
        $this->seqAno->Visible = false;
        $this->IDnumeroAta->Visible = false;
        $this->pagProcesso->Visible = false;
        $this->IDnumeroProcessoPai->Visible = false;
        $this->IDcomissao->setVisibility();
        $this->IDsetor->Visible = false;
        $this->IDnomeBenefPF->setVisibility();
        $this->IDinstit_VinculPF->Visible = false;
        $this->IDlocaliz_InstitVinculPF->setVisibility();
        $this->IDinstit_BenefPJ->Visible = false;
        $this->IDlocaliz_Instit_BenefPJ->Visible = false;
        $this->IDnomeSolic->Visible = false;
        $this->IDinstit_VinculSolic->Visible = false;
        $this->IDlocaliz_InstitVinculSolic->Visible = false;
        $this->IDbenefDeliberacaoTipo->setVisibility();
        $this->benefDeliberacaoDescricao->Visible = false;
        $this->IDbenefBolsaCategoria->Visible = false;
        $this->IDbenefBolsaNivel->Visible = false;
        $this->IDbenefAuxilioCategoria->Visible = false;
        $this->benefAuxilioNomeEvento->Visible = false;
        $this->benefQuantidade->Visible = false;
        $this->benefValorMensal->Visible = false;
        $this->benefComplMensal->Visible = false;
        $this->benefDuracao->Visible = false;
        $this->IDbenefBolsaMoeda->Visible = false;
        $this->benefBolsaMontante->Visible = false;
        $this->IDbenefAuxilioMoeda->Visible = false;
        $this->benefAuxilioMontante->Visible = false;
        $this->IDnomeOrient->Visible = false;
        $this->IDinstit_VinculOrient->Visible = false;
        $this->IDlocaliz_InstitVinculOrient->Visible = false;
        $this->IDbenefViagemOrigem->Visible = false;
        $this->IDbenefViagemDestino->Visible = false;
        $this->IDbenefViagemTipoTrecho->Visible = false;
        $this->IDbenefViagemPassagemMoeda->Visible = false;
        $this->benefViagemPassagemValor->Visible = false;
        $this->IDinstit_Visitada->Visible = false;
        $this->IDinstitVisitada_local->Visible = false;
        $this->IDinstit_Ministrante->Visible = false;
        $this->IDinstitMinistrante_local->Visible = false;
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

        // Set up master detail parameters
        $this->setupMasterParms();

        // Setup other options
        $this->setupOtherOptions();

        // Set up lookup cache
        $this->setupLookupOptions($this->idPessoa);
        $this->setupLookupOptions($this->IDnumeroProcesso);
        $this->setupLookupOptions($this->IDbenefTipo);
        $this->setupLookupOptions($this->IDnumeroAta);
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
        $this->setupLookupOptions($this->IDbenefViagemPassagemMoeda);
        $this->setupLookupOptions($this->IDinstit_Visitada);
        $this->setupLookupOptions($this->IDinstitVisitada_local);
        $this->setupLookupOptions($this->IDinstit_Ministrante);
        $this->setupLookupOptions($this->IDinstitMinistrante_local);

        // Load default values for add
        $this->loadDefaultValues();

        // Search filters
        $srchAdvanced = ""; // Advanced search filter
        $srchBasic = ""; // Basic search filter
        $filter = "";

        // Get command
        $this->Command = strtolower(Get("cmd", ""));
        if ($this->isPageRequest()) {
            // Set up records per page
            $this->setupDisplayRecords();

            // Handle reset command
            $this->resetCmd();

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

            // Show grid delete link for grid add / grid edit
            if ($this->AllowAddDeleteRow) {
                if ($this->isGridAdd() || $this->isGridEdit()) {
                    $item = $this->ListOptions["griddelete"];
                    if ($item) {
                        $item->Visible = true;
                    }
                }
            }

            // Set up sorting order
            $this->setupSortOrder();
        }

        // Restore display records
        if ($this->Command != "json" && $this->getRecordsPerPage() != "") {
            $this->DisplayRecords = $this->getRecordsPerPage(); // Restore from Session
        } else {
            $this->DisplayRecords = 20; // Load default
            $this->setRecordsPerPage($this->DisplayRecords); // Save default to Session
        }

        // Build filter
        $filter = "";
        if (!$Security->canList()) {
            $filter = "(0=1)"; // Filter all records
        }

        // Restore master/detail filter from session
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Restore master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Restore detail filter from session
        AddFilter($filter, $this->DbDetailFilter);
        AddFilter($filter, $this->SearchWhere);

        // Load master record
        if ($this->CurrentMode != "add" && $this->DbMasterFilter != "" && $this->getCurrentMasterTable() == "p_pe_v_pessoa_info") {
            $masterTbl = Container("p_pe_v_pessoa_info");
            $rsmaster = $masterTbl->loadRs($this->DbMasterFilter)->fetchAssociative();
            $this->MasterRecordExists = $rsmaster !== false;
            if (!$this->MasterRecordExists) {
                $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record found
                $this->terminate("ppevpessoainfolist"); // Return to master page
                return;
            } else {
                $masterTbl->loadListRowValues($rsmaster);
                $masterTbl->RowType = ROWTYPE_MASTER; // Master row
                $masterTbl->renderListRow();
            }
        }

        // Set up filter
        if ($this->Command == "json") {
            $this->UseSessionForListSql = false; // Do not use session for ListSQL
            $this->CurrentFilter = $filter;
        } else {
            $this->setSessionWhere($filter);
            $this->CurrentFilter = "";
        }
        if ($this->isGridAdd()) {
            if ($this->CurrentMode == "copy") {
                $this->TotalRecords = $this->listRecordCount();
                $this->StartRecord = 1;
                $this->DisplayRecords = $this->TotalRecords;
                $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);
            } else {
                $this->CurrentFilter = "0=1";
                $this->StartRecord = 1;
                $this->DisplayRecords = $this->GridAddRowCount;
            }
            $this->TotalRecords = $this->DisplayRecords;
            $this->StopRecord = $this->DisplayRecords;
        } else {
            $this->TotalRecords = $this->listRecordCount();
            $this->StartRecord = 1;
            $this->DisplayRecords = $this->TotalRecords; // Display all records
            $this->Recordset = $this->loadRecordset($this->StartRecord - 1, $this->DisplayRecords);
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

    // Exit inline mode
    protected function clearInlineMode()
    {
        $this->LastAction = $this->CurrentAction; // Save last action
        $this->CurrentAction = ""; // Clear action
        $_SESSION[SESSION_INLINE_MODE] = ""; // Clear inline mode
    }

    // Switch to Grid Add mode
    protected function gridAddMode()
    {
        global $Security, $Language;
        if (!$Security->canAdd()) { // No add permission
            $this->CurrentAction = "";
            $this->setFailureMessage($Language->phrase("NoAddPermission"));
            return false;
        }
        $this->CurrentAction = "gridadd";
        $_SESSION[SESSION_INLINE_MODE] = "gridadd";
        $this->hideFieldsForAddEdit();
    }

    // Switch to Grid Edit mode
    protected function gridEditMode()
    {
        global $Security, $Language;
        if (!$Security->canEdit()) { // No edit permission
            $this->CurrentAction = "";
            $this->setFailureMessage($Language->phrase("NoEditPermission"));
            return false;
        }
        $this->CurrentAction = "gridedit";
        $_SESSION[SESSION_INLINE_MODE] = "gridedit";
        $this->hideFieldsForAddEdit();
    }

    // Perform update to grid
    public function gridUpdate()
    {
        global $Language, $CurrentForm;
        $gridUpdate = true;

        // Get old recordset
        $this->CurrentFilter = $this->buildKeyFilter();
        if ($this->CurrentFilter == "") {
            $this->CurrentFilter = "0=1";
        }
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        if ($rs = $conn->executeQuery($sql)) {
            $rsold = $rs->fetchAllAssociative();
        }

        // Call Grid Updating event
        if (!$this->gridUpdating($rsold)) {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("GridEditCancelled")); // Set grid edit cancelled message
            }
            return false;
        }
        $key = "";

        // Update row index and get row key
        $CurrentForm->Index = -1;
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Update all rows based on key
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            $CurrentForm->Index = $rowindex;
            $this->setKey($CurrentForm->getValue($this->OldKeyName));
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));

            // Load all values and keys
            if ($rowaction != "insertdelete") { // Skip insert then deleted rows
                $this->loadFormValues(); // Get form values
                if ($rowaction == "" || $rowaction == "edit" || $rowaction == "delete") {
                    $gridUpdate = $this->OldKey != ""; // Key must not be empty
                } else {
                    $gridUpdate = true;
                }

                // Skip empty row
                if ($rowaction == "insert" && $this->emptyRow()) {
                // Validate form and insert/update/delete record
                } elseif ($gridUpdate) {
                    if ($rowaction == "delete") {
                        $this->CurrentFilter = $this->getRecordFilter();
                        $gridUpdate = $this->deleteRows(); // Delete this row
                    //} elseif (!$this->validateForm()) { // Already done in validateGridForm
                    //    $gridUpdate = false; // Form error, reset action
                    } else {
                        if ($rowaction == "insert") {
                            $gridUpdate = $this->addRow(); // Insert this row
                        } else {
                            if ($this->OldKey != "") {
                                $this->SendEmail = false; // Do not send email on update success
                                $gridUpdate = $this->editRow(); // Update this row
                            }
                        } // End update
                    }
                }
                if ($gridUpdate) {
                    if ($key != "") {
                        $key .= ", ";
                    }
                    $key .= $this->OldKey;
                } else {
                    break;
                }
            }
        }
        if ($gridUpdate) {
            // Get new records
            $rsnew = $conn->fetchAllAssociative($sql);

            // Call Grid_Updated event
            $this->gridUpdated($rsold, $rsnew);
            $this->clearInlineMode(); // Clear inline edit mode
        } else {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("UpdateFailed")); // Set update failed message
            }
        }
        return $gridUpdate;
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

    // Perform Grid Add
    public function gridInsert()
    {
        global $Language, $CurrentForm;
        $rowindex = 1;
        $gridInsert = false;
        $conn = $this->getConnection();

        // Call Grid Inserting event
        if (!$this->gridInserting()) {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("GridAddCancelled")); // Set grid add cancelled message
            }
            return false;
        }

        // Init key filter
        $wrkfilter = "";
        $addcnt = 0;
        $key = "";

        // Get row count
        $CurrentForm->Index = -1;
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Insert all rows
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "" && $rowaction != "insert") {
                continue; // Skip
            }
            if ($rowaction == "insert") {
                $this->OldKey = strval($CurrentForm->getValue($this->OldKeyName));
                $this->loadOldRecord(); // Load old record
            }
            $this->loadFormValues(); // Get form values
            if (!$this->emptyRow()) {
                $addcnt++;
                $this->SendEmail = false; // Do not send email on insert success

                // Validate form // Already done in validateGridForm
                //if (!$this->validateForm()) {
                //    $gridInsert = false; // Form error, reset action
                //} else {
                    $gridInsert = $this->addRow($this->OldRecordset); // Insert this row
                //}
                if ($gridInsert) {
                    if ($key != "") {
                        $key .= Config("COMPOSITE_KEY_SEPARATOR");
                    }
                    $key .= $this->idGeral->CurrentValue;

                    // Add filter for this record
                    $filter = $this->getRecordFilter();
                    if ($wrkfilter != "") {
                        $wrkfilter .= " OR ";
                    }
                    $wrkfilter .= $filter;
                } else {
                    break;
                }
            }
        }
        if ($addcnt == 0) { // No record inserted
            $this->clearInlineMode(); // Clear grid add mode and return
            return true;
        }
        if ($gridInsert) {
            // Get new records
            $this->CurrentFilter = $wrkfilter;
            $sql = $this->getCurrentSql();
            $rsnew = $conn->fetchAllAssociative($sql);

            // Call Grid_Inserted event
            $this->gridInserted($rsnew);
            $this->clearInlineMode(); // Clear grid add mode
        } else {
            if ($this->getFailureMessage() == "") {
                $this->setFailureMessage($Language->phrase("InsertFailed")); // Set insert failed message
            }
        }
        return $gridInsert;
    }

    // Check if empty row
    public function emptyRow()
    {
        global $CurrentForm;
        if (
            $CurrentForm->hasValue("x_IDnumeroProcesso") &&
            $CurrentForm->hasValue("o_IDnumeroProcesso") &&
            $this->IDnumeroProcesso->CurrentValue != $this->IDnumeroProcesso->DefaultValue &&
            !($this->IDnumeroProcesso->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDnumeroProcesso->CurrentValue == $this->IDnumeroProcesso->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_IDbenefTipo") &&
            $CurrentForm->hasValue("o_IDbenefTipo") &&
            $this->IDbenefTipo->CurrentValue != $this->IDbenefTipo->DefaultValue &&
            !($this->IDbenefTipo->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDbenefTipo->CurrentValue == $this->IDbenefTipo->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_ano") &&
            $CurrentForm->hasValue("o_ano") &&
            $this->ano->CurrentValue != $this->ano->DefaultValue &&
            !($this->ano->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->ano->CurrentValue == $this->ano->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_IDcomissao") &&
            $CurrentForm->hasValue("o_IDcomissao") &&
            $this->IDcomissao->CurrentValue != $this->IDcomissao->DefaultValue &&
            !($this->IDcomissao->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDcomissao->CurrentValue == $this->IDcomissao->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_IDnomeBenefPF") &&
            $CurrentForm->hasValue("o_IDnomeBenefPF") &&
            $this->IDnomeBenefPF->CurrentValue != $this->IDnomeBenefPF->DefaultValue &&
            !($this->IDnomeBenefPF->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDnomeBenefPF->CurrentValue == $this->IDnomeBenefPF->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_IDlocaliz_InstitVinculPF") &&
            $CurrentForm->hasValue("o_IDlocaliz_InstitVinculPF") &&
            $this->IDlocaliz_InstitVinculPF->CurrentValue != $this->IDlocaliz_InstitVinculPF->DefaultValue &&
            !($this->IDlocaliz_InstitVinculPF->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDlocaliz_InstitVinculPF->CurrentValue == $this->IDlocaliz_InstitVinculPF->getSessionValue())
        ) {
            return false;
        }
        if (
            $CurrentForm->hasValue("x_IDbenefDeliberacaoTipo") &&
            $CurrentForm->hasValue("o_IDbenefDeliberacaoTipo") &&
            $this->IDbenefDeliberacaoTipo->CurrentValue != $this->IDbenefDeliberacaoTipo->DefaultValue &&
            !($this->IDbenefDeliberacaoTipo->IsForeignKey && $this->getCurrentMasterTable() != "" &&
            $this->IDbenefDeliberacaoTipo->CurrentValue == $this->IDbenefDeliberacaoTipo->getSessionValue())
        ) {
            return false;
        }
        return true;
    }

    // Validate grid form
    public function validateGridForm()
    {
        global $CurrentForm;
        // Get row count
        $CurrentForm->Index = -1;
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }

        // Load default values for emptyRow checking
        $this->loadDefaultValues();

        // Validate all records
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "delete" && $rowaction != "insertdelete") {
                $this->loadFormValues(); // Get form values
                if ($rowaction == "insert" && $this->emptyRow()) {
                    // Ignore
                } elseif (!$this->validateForm()) {
                    $this->EventCancelled = true;
                    return false;
                }
            }
        }
        return true;
    }

    // Get all form values of the grid
    public function getGridFormValues()
    {
        global $CurrentForm;
        // Get row count
        $CurrentForm->Index = -1;
        $rowcnt = strval($CurrentForm->getValue($this->FormKeyCountName));
        if ($rowcnt == "" || !is_numeric($rowcnt)) {
            $rowcnt = 0;
        }
        $rows = [];

        // Loop through all records
        for ($rowindex = 1; $rowindex <= $rowcnt; $rowindex++) {
            // Load current row values
            $CurrentForm->Index = $rowindex;
            $rowaction = strval($CurrentForm->getValue($this->FormActionName));
            if ($rowaction != "delete" && $rowaction != "insertdelete") {
                $this->loadFormValues(); // Get form values
                if ($rowaction == "insert" && $this->emptyRow()) {
                    // Ignore
                } else {
                    $rows[] = $this->getFieldValues("FormValue"); // Return row as array
                }
            }
        }
        return $rows; // Return as array of array
    }

    // Restore form values for current row
    public function restoreCurrentRowFormValues($idx)
    {
        global $CurrentForm;

        // Get row based on current index
        $CurrentForm->Index = $idx;
        $rowaction = strval($CurrentForm->getValue($this->FormActionName));
        $this->loadFormValues(); // Load form values
        // Set up invalid status correctly
        $this->resetFormError();
        if ($rowaction == "insert" && $this->emptyRow()) {
            // Ignore
        } else {
            $this->validateForm();
        }
    }

    // Reset form status
    public function resetFormError()
    {
        $this->IDnumeroProcesso->clearErrorMessage();
        $this->IDbenefTipo->clearErrorMessage();
        $this->ano->clearErrorMessage();
        $this->IDcomissao->clearErrorMessage();
        $this->IDnomeBenefPF->clearErrorMessage();
        $this->IDlocaliz_InstitVinculPF->clearErrorMessage();
        $this->IDbenefDeliberacaoTipo->clearErrorMessage();
    }

    // Set up sort parameters
    protected function setupSortOrder()
    {
        // Load default Sorting Order
        if ($this->Command != "json") {
            $defaultSort = $this->idPessoa->Expression . " ASC" . ", " . $this->idGeral->Expression . " ASC"; // Set up default sort
            if ($this->getSessionOrderBy() == "" && $defaultSort != "") {
                $this->setSessionOrderBy($defaultSort);
            }
        }

        // Check for "order" parameter
        if (Get("order") !== null) {
            $this->CurrentOrder = Get("order");
            $this->CurrentOrderType = Get("ordertype", "");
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
            // Reset master/detail keys
            if ($this->Command == "resetall") {
                $this->setCurrentMasterTable(""); // Clear master table
                $this->DbMasterFilter = "";
                $this->DbDetailFilter = "";
                        $this->idPessoa->setSessionValue("");
            }

            // Reset (clear) sorting order
            if ($this->Command == "resetsort") {
                $orderBy = "";
                $this->setSessionOrderBy($orderBy);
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

        // "griddelete"
        if ($this->AllowAddDeleteRow) {
            $item = &$this->ListOptions->add("griddelete");
            $item->CssClass = "text-nowrap";
            $item->OnLeft = false;
            $item->Visible = false; // Default hidden
        }

        // Add group option item ("button")
        $item = &$this->ListOptions->addGroupOption();
        $item->Body = "";
        $item->OnLeft = false;
        $item->Visible = false;

        // "view"
        $item = &$this->ListOptions->add("view");
        $item->CssClass = "text-nowrap";
        $item->Visible = $Security->canView();
        $item->OnLeft = false;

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

        // Set up row action and key
        if ($CurrentForm && is_numeric($this->RowIndex) && $this->RowType != "view") {
            $CurrentForm->Index = $this->RowIndex;
            $actionName = str_replace("k_", "k" . $this->RowIndex . "_", $this->FormActionName);
            $oldKeyName = str_replace("k_", "k" . $this->RowIndex . "_", $this->OldKeyName);
            $blankRowName = str_replace("k_", "k" . $this->RowIndex . "_", $this->FormBlankRowName);
            if ($this->RowAction != "") {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $actionName . "\" id=\"" . $actionName . "\" value=\"" . $this->RowAction . "\">";
            }
            $oldKey = $this->getKey(false); // Get from OldValue
            if ($oldKeyName != "" && $oldKey != "") {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $oldKeyName . "\" id=\"" . $oldKeyName . "\" value=\"" . HtmlEncode($oldKey) . "\">";
            }
            if ($this->RowAction == "insert" && $this->isConfirm() && $this->emptyRow()) {
                $this->MultiSelectKey .= "<input type=\"hidden\" name=\"" . $blankRowName . "\" id=\"" . $blankRowName . "\" value=\"1\">";
            }
        }

        // "delete"
        if ($this->AllowAddDeleteRow) {
            if ($this->CurrentMode == "add" || $this->CurrentMode == "copy" || $this->CurrentMode == "edit") {
                $options = &$this->ListOptions;
                $options->UseButtonGroup = true; // Use button group for grid delete button
                $opt = $options["griddelete"];
                if (is_numeric($this->RowIndex) && ($this->RowAction == "" || $this->RowAction == "edit")) { // Do not allow delete existing record
                    $opt->Body = "&nbsp;";
                } else {
                    $opt->Body = "<a class=\"ew-grid-link ew-grid-delete\" title=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("DeleteLink")) . "\" data-ew-action=\"delete-grid-row\" data-rowindex=\"" . $this->RowIndex . "\">" . $Language->phrase("DeleteLink") . "</a>";
                }
            }
        }
        if ($this->CurrentMode == "view") {
            // "view"
            $opt = $this->ListOptions["view"];
            $viewcaption = HtmlTitle($Language->phrase("ViewLink"));
            if ($Security->canView()) {
                if (IsMobile()) {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-caption=\"" . $viewcaption . "\" href=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\">" . $Language->phrase("ViewLink") . "</a>";
                } else {
                    $opt->Body = "<a class=\"ew-row-link ew-view\" title=\"" . $viewcaption . "\" data-table=\"p_pe_v_pessoa_beneficio\" data-caption=\"" . $viewcaption . "\" data-ew-action=\"modal\" data-url=\"" . HtmlEncode(GetUrl($this->ViewUrl)) . "\" data-btn=\"null\">" . $Language->phrase("ViewLink") . "</a>";
                }
            } else {
                $opt->Body = "";
            }
        } // End View mode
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
        $option = $this->OtherOptions["addedit"];
        $item = &$option->addGroupOption();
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
            if (in_array($this->CurrentMode, ["add", "copy", "edit"]) && !$this->isConfirm()) { // Check add/copy/edit mode
                if ($this->AllowAddDeleteRow) {
                    $option = $options["addedit"];
                    $option->UseDropDownButton = false;
                    $item = &$option->add("addblankrow");
                    $item->Body = "<a class=\"ew-add-edit ew-add-blank-row\" title=\"" . HtmlTitle($Language->phrase("AddBlankRow")) . "\" data-caption=\"" . HtmlTitle($Language->phrase("AddBlankRow")) . "\" data-ew-action=\"add-grid-row\">" . $Language->phrase("AddBlankRow") . "</a>";
                    $item->Visible = false;
                    $this->ShowOtherOptions = $item->Visible;
                }
            }
            if ($this->CurrentMode == "view") { // Check view mode
                $option = $options["addedit"];
                $item = $option["add"];
                $this->ShowOtherOptions = $item && $item->Visible;
            }
    }

    // Get upload files
    protected function getUploadFiles()
    {
        global $CurrentForm, $Language;
    }

    // Load default values
    protected function loadDefaultValues()
    {
        $this->IDnumeroProcesso->DefaultValue = 0;
        $this->IDnumeroProcesso->OldValue = $this->IDnumeroProcesso->DefaultValue;
        $this->IDbenefTipo->DefaultValue = 0;
        $this->IDbenefTipo->OldValue = $this->IDbenefTipo->DefaultValue;
        $this->ano->DefaultValue = 0;
        $this->ano->OldValue = $this->ano->DefaultValue;
        $this->seqAno->DefaultValue = 0;
        $this->seqAno->OldValue = $this->seqAno->DefaultValue;
        $this->IDnumeroAta->DefaultValue = 0;
        $this->IDnumeroAta->OldValue = $this->IDnumeroAta->DefaultValue;
        $this->pagProcesso->DefaultValue = 0;
        $this->pagProcesso->OldValue = $this->pagProcesso->DefaultValue;
        $this->IDnumeroProcessoPai->DefaultValue = 0;
        $this->IDnumeroProcessoPai->OldValue = $this->IDnumeroProcessoPai->DefaultValue;
        $this->IDcomissao->DefaultValue = 0;
        $this->IDcomissao->OldValue = $this->IDcomissao->DefaultValue;
        $this->IDsetor->DefaultValue = 0;
        $this->IDsetor->OldValue = $this->IDsetor->DefaultValue;
        $this->IDnomeBenefPF->DefaultValue = 0;
        $this->IDnomeBenefPF->OldValue = $this->IDnomeBenefPF->DefaultValue;
        $this->IDinstit_VinculPF->DefaultValue = 0;
        $this->IDinstit_VinculPF->OldValue = $this->IDinstit_VinculPF->DefaultValue;
        $this->IDlocaliz_InstitVinculPF->DefaultValue = 0;
        $this->IDlocaliz_InstitVinculPF->OldValue = $this->IDlocaliz_InstitVinculPF->DefaultValue;
        $this->IDinstit_BenefPJ->DefaultValue = 0;
        $this->IDinstit_BenefPJ->OldValue = $this->IDinstit_BenefPJ->DefaultValue;
        $this->IDlocaliz_Instit_BenefPJ->DefaultValue = 0;
        $this->IDlocaliz_Instit_BenefPJ->OldValue = $this->IDlocaliz_Instit_BenefPJ->DefaultValue;
        $this->IDnomeSolic->DefaultValue = 0;
        $this->IDnomeSolic->OldValue = $this->IDnomeSolic->DefaultValue;
        $this->IDinstit_VinculSolic->DefaultValue = 0;
        $this->IDinstit_VinculSolic->OldValue = $this->IDinstit_VinculSolic->DefaultValue;
        $this->IDlocaliz_InstitVinculSolic->DefaultValue = 0;
        $this->IDlocaliz_InstitVinculSolic->OldValue = $this->IDlocaliz_InstitVinculSolic->DefaultValue;
        $this->IDbenefDeliberacaoTipo->DefaultValue = 0;
        $this->IDbenefDeliberacaoTipo->OldValue = $this->IDbenefDeliberacaoTipo->DefaultValue;
        $this->IDbenefBolsaCategoria->DefaultValue = 0;
        $this->IDbenefBolsaCategoria->OldValue = $this->IDbenefBolsaCategoria->DefaultValue;
        $this->IDbenefBolsaNivel->DefaultValue = 0;
        $this->IDbenefBolsaNivel->OldValue = $this->IDbenefBolsaNivel->DefaultValue;
        $this->IDbenefAuxilioCategoria->DefaultValue = 0;
        $this->IDbenefAuxilioCategoria->OldValue = $this->IDbenefAuxilioCategoria->DefaultValue;
        $this->benefQuantidade->DefaultValue = 0;
        $this->benefQuantidade->OldValue = $this->benefQuantidade->DefaultValue;
        $this->benefComplMensal->DefaultValue = 0.00;
        $this->benefComplMensal->OldValue = $this->benefComplMensal->DefaultValue;
        $this->benefDuracao->DefaultValue = 0;
        $this->benefDuracao->OldValue = $this->benefDuracao->DefaultValue;
        $this->IDbenefBolsaMoeda->DefaultValue = 0;
        $this->IDbenefBolsaMoeda->OldValue = $this->IDbenefBolsaMoeda->DefaultValue;
        $this->benefBolsaMontante->DefaultValue = 0.00;
        $this->benefBolsaMontante->OldValue = $this->benefBolsaMontante->DefaultValue;
        $this->IDbenefAuxilioMoeda->DefaultValue = 0;
        $this->IDbenefAuxilioMoeda->OldValue = $this->IDbenefAuxilioMoeda->DefaultValue;
        $this->benefAuxilioMontante->DefaultValue = 0.00;
        $this->benefAuxilioMontante->OldValue = $this->benefAuxilioMontante->DefaultValue;
        $this->IDnomeOrient->DefaultValue = 0;
        $this->IDnomeOrient->OldValue = $this->IDnomeOrient->DefaultValue;
        $this->IDinstit_VinculOrient->DefaultValue = 0;
        $this->IDinstit_VinculOrient->OldValue = $this->IDinstit_VinculOrient->DefaultValue;
        $this->IDlocaliz_InstitVinculOrient->DefaultValue = 0;
        $this->IDlocaliz_InstitVinculOrient->OldValue = $this->IDlocaliz_InstitVinculOrient->DefaultValue;
        $this->IDbenefViagemOrigem->DefaultValue = 0;
        $this->IDbenefViagemOrigem->OldValue = $this->IDbenefViagemOrigem->DefaultValue;
        $this->IDbenefViagemDestino->DefaultValue = 0;
        $this->IDbenefViagemDestino->OldValue = $this->IDbenefViagemDestino->DefaultValue;
        $this->IDbenefViagemTipoTrecho->DefaultValue = 0;
        $this->IDbenefViagemTipoTrecho->OldValue = $this->IDbenefViagemTipoTrecho->DefaultValue;
        $this->IDbenefViagemPassagemMoeda->DefaultValue = 0;
        $this->IDbenefViagemPassagemMoeda->OldValue = $this->IDbenefViagemPassagemMoeda->DefaultValue;
        $this->IDinstit_Visitada->DefaultValue = 0;
        $this->IDinstit_Visitada->OldValue = $this->IDinstit_Visitada->DefaultValue;
        $this->IDinstitVisitada_local->DefaultValue = 0;
        $this->IDinstitVisitada_local->OldValue = $this->IDinstitVisitada_local->DefaultValue;
        $this->IDinstit_Ministrante->DefaultValue = 0;
        $this->IDinstit_Ministrante->OldValue = $this->IDinstit_Ministrante->DefaultValue;
        $this->IDinstitMinistrante_local->DefaultValue = 0;
        $this->IDinstitMinistrante_local->OldValue = $this->IDinstitMinistrante_local->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $CurrentForm->FormName = $this->FormName;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'IDnumeroProcesso' first before field var 'x_IDnumeroProcesso'
        $val = $CurrentForm->hasValue("IDnumeroProcesso") ? $CurrentForm->getValue("IDnumeroProcesso") : $CurrentForm->getValue("x_IDnumeroProcesso");
        if (!$this->IDnumeroProcesso->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnumeroProcesso->Visible = false; // Disable update for API request
            } else {
                $this->IDnumeroProcesso->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDnumeroProcesso")) {
            $this->IDnumeroProcesso->setOldValue($CurrentForm->getValue("o_IDnumeroProcesso"));
        }

        // Check field name 'IDbenefTipo' first before field var 'x_IDbenefTipo'
        $val = $CurrentForm->hasValue("IDbenefTipo") ? $CurrentForm->getValue("IDbenefTipo") : $CurrentForm->getValue("x_IDbenefTipo");
        if (!$this->IDbenefTipo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefTipo->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefTipo->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDbenefTipo")) {
            $this->IDbenefTipo->setOldValue($CurrentForm->getValue("o_IDbenefTipo"));
        }

        // Check field name 'ano' first before field var 'x_ano'
        $val = $CurrentForm->hasValue("ano") ? $CurrentForm->getValue("ano") : $CurrentForm->getValue("x_ano");
        if (!$this->ano->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->ano->Visible = false; // Disable update for API request
            } else {
                $this->ano->setFormValue($val, true, $validate);
            }
        }
        if ($CurrentForm->hasValue("o_ano")) {
            $this->ano->setOldValue($CurrentForm->getValue("o_ano"));
        }

        // Check field name 'IDcomissao' first before field var 'x_IDcomissao'
        $val = $CurrentForm->hasValue("IDcomissao") ? $CurrentForm->getValue("IDcomissao") : $CurrentForm->getValue("x_IDcomissao");
        if (!$this->IDcomissao->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDcomissao->Visible = false; // Disable update for API request
            } else {
                $this->IDcomissao->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDcomissao")) {
            $this->IDcomissao->setOldValue($CurrentForm->getValue("o_IDcomissao"));
        }

        // Check field name 'IDnomeBenefPF' first before field var 'x_IDnomeBenefPF'
        $val = $CurrentForm->hasValue("IDnomeBenefPF") ? $CurrentForm->getValue("IDnomeBenefPF") : $CurrentForm->getValue("x_IDnomeBenefPF");
        if (!$this->IDnomeBenefPF->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnomeBenefPF->Visible = false; // Disable update for API request
            } else {
                $this->IDnomeBenefPF->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDnomeBenefPF")) {
            $this->IDnomeBenefPF->setOldValue($CurrentForm->getValue("o_IDnomeBenefPF"));
        }

        // Check field name 'IDlocaliz_InstitVinculPF' first before field var 'x_IDlocaliz_InstitVinculPF'
        $val = $CurrentForm->hasValue("IDlocaliz_InstitVinculPF") ? $CurrentForm->getValue("IDlocaliz_InstitVinculPF") : $CurrentForm->getValue("x_IDlocaliz_InstitVinculPF");
        if (!$this->IDlocaliz_InstitVinculPF->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDlocaliz_InstitVinculPF->Visible = false; // Disable update for API request
            } else {
                $this->IDlocaliz_InstitVinculPF->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDlocaliz_InstitVinculPF")) {
            $this->IDlocaliz_InstitVinculPF->setOldValue($CurrentForm->getValue("o_IDlocaliz_InstitVinculPF"));
        }

        // Check field name 'IDbenefDeliberacaoTipo' first before field var 'x_IDbenefDeliberacaoTipo'
        $val = $CurrentForm->hasValue("IDbenefDeliberacaoTipo") ? $CurrentForm->getValue("IDbenefDeliberacaoTipo") : $CurrentForm->getValue("x_IDbenefDeliberacaoTipo");
        if (!$this->IDbenefDeliberacaoTipo->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefDeliberacaoTipo->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefDeliberacaoTipo->setFormValue($val);
            }
        }
        if ($CurrentForm->hasValue("o_IDbenefDeliberacaoTipo")) {
            $this->IDbenefDeliberacaoTipo->setOldValue($CurrentForm->getValue("o_IDbenefDeliberacaoTipo"));
        }

        // Check field name 'idGeral' first before field var 'x_idGeral'
        $val = $CurrentForm->hasValue("idGeral") ? $CurrentForm->getValue("idGeral") : $CurrentForm->getValue("x_idGeral");
        if (!$this->idGeral->IsDetailKey) {
            $this->idGeral->setFormValue($val);
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
                        $this->idGeral->CurrentValue = $this->idGeral->FormValue;
        $this->IDnumeroProcesso->CurrentValue = $this->IDnumeroProcesso->FormValue;
        $this->IDbenefTipo->CurrentValue = $this->IDbenefTipo->FormValue;
        $this->ano->CurrentValue = $this->ano->FormValue;
        $this->IDcomissao->CurrentValue = $this->IDcomissao->FormValue;
        $this->IDnomeBenefPF->CurrentValue = $this->IDnomeBenefPF->FormValue;
        $this->IDlocaliz_InstitVinculPF->CurrentValue = $this->IDlocaliz_InstitVinculPF->FormValue;
        $this->IDbenefDeliberacaoTipo->CurrentValue = $this->IDbenefDeliberacaoTipo->FormValue;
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
        $this->idPessoa->setDbValue($row['idPessoa']);
        $this->IDnumeroProcesso->setDbValue($row['IDnumeroProcesso']);
        $this->IDbenefTipo->setDbValue($row['IDbenefTipo']);
        $this->ano->setDbValue($row['ano']);
        $this->seqAno->setDbValue($row['seqAno']);
        $this->IDnumeroAta->setDbValue($row['IDnumeroAta']);
        $this->pagProcesso->setDbValue($row['pagProcesso']);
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
        $row['idPessoa'] = $this->idPessoa->DefaultValue;
        $row['IDnumeroProcesso'] = $this->IDnumeroProcesso->DefaultValue;
        $row['IDbenefTipo'] = $this->IDbenefTipo->DefaultValue;
        $row['ano'] = $this->ano->DefaultValue;
        $row['seqAno'] = $this->seqAno->DefaultValue;
        $row['IDnumeroAta'] = $this->IDnumeroAta->DefaultValue;
        $row['pagProcesso'] = $this->pagProcesso->DefaultValue;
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
        $this->CopyUrl = $this->getCopyUrl();
        $this->DeleteUrl = $this->getDeleteUrl();

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // idGeral

        // idPessoa

        // IDnumeroProcesso

        // IDbenefTipo

        // ano

        // seqAno
        $this->seqAno->CellCssStyle = "white-space: nowrap;";

        // IDnumeroAta

        // pagProcesso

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

            // idPessoa
            $curVal = strval($this->idPessoa->CurrentValue);
            if ($curVal != "") {
                $this->idPessoa->ViewValue = $this->idPessoa->lookupCacheOption($curVal);
                if ($this->idPessoa->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->idPessoa->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->idPessoa->Lookup->renderViewRow($rswrk[0]);
                        $this->idPessoa->ViewValue = $this->idPessoa->displayValue($arwrk);
                    } else {
                        $this->idPessoa->ViewValue = FormatNumber($this->idPessoa->CurrentValue, $this->idPessoa->formatPattern());
                    }
                }
            } else {
                $this->idPessoa->ViewValue = null;
            }
            $this->idPessoa->ViewCustomAttributes = "";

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

            // IDbenefTipo
            $curVal = strval($this->IDbenefTipo->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->lookupCacheOption($curVal);
                if ($this->IDbenefTipo->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDbenefTipo->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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

            // ano
            $this->ano->ViewValue = $this->ano->CurrentValue;
            $this->ano->ViewCustomAttributes = "";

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
                    $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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

            // IDbenefBolsaCategoria
            $curVal = strval($this->IDbenefBolsaCategoria->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefBolsaCategoria->ViewValue = $this->IDbenefBolsaCategoria->lookupCacheOption($curVal);
                if ($this->IDbenefBolsaCategoria->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDbenefBolsaCategoria->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
                    $sqlWrk = $this->IDbenefBolsaNivel->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
                    $sqlWrk = $this->IDbenefAuxilioCategoria->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
                    $sqlWrk = $this->IDbenefBolsaMoeda->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
                    $sqlWrk = $this->IDbenefAuxilioMoeda->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
                    $sqlWrk = $this->IDbenefViagemTipoTrecho->Lookup->getSql(false, $filterWrk, '', $this, true, true);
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
            $curVal = strval($this->IDbenefViagemPassagemMoeda->CurrentValue);
            if ($curVal != "") {
                $this->IDbenefViagemPassagemMoeda->ViewValue = $this->IDbenefViagemPassagemMoeda->lookupCacheOption($curVal);
                if ($this->IDbenefViagemPassagemMoeda->ViewValue === null) { // Lookup from database
                    $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDbenefViagemPassagemMoeda->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDbenefViagemPassagemMoeda->Lookup->renderViewRow($rswrk[0]);
                        $this->IDbenefViagemPassagemMoeda->ViewValue = $this->IDbenefViagemPassagemMoeda->displayValue($arwrk);
                    } else {
                        $this->IDbenefViagemPassagemMoeda->ViewValue = FormatNumber($this->IDbenefViagemPassagemMoeda->CurrentValue, $this->IDbenefViagemPassagemMoeda->formatPattern());
                    }
                }
            } else {
                $this->IDbenefViagemPassagemMoeda->ViewValue = null;
            }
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
                    $filterWrk = "`idInstit`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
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

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";
            $this->IDnumeroProcesso->TooltipValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";
            $this->IDbenefTipo->TooltipValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";
            $this->ano->TooltipValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";
            $this->IDcomissao->TooltipValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";
            $this->IDnomeBenefPF->TooltipValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";
            $this->IDlocaliz_InstitVinculPF->TooltipValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";
            if (!$this->isExport()) {
                $this->IDbenefDeliberacaoTipo->TooltipValue = strval($this->benefDeliberacaoDescricao->CurrentValue);
                if ($this->IDbenefDeliberacaoTipo->HrefValue == "") {
                    $this->IDbenefDeliberacaoTipo->HrefValue = "javascript:void(0);";
                }
                $this->IDbenefDeliberacaoTipo->LinkAttrs->appendClass("ew-tooltip-link");
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-tooltip-id"] = "tt_p_pe_v_pessoa_beneficio_x" . $this->RowCount . "_IDbenefDeliberacaoTipo";
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-tooltip-width"] = $this->IDbenefDeliberacaoTipo->TooltipWidth;
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-bs-placement"] = IsRTL() ? "left" : "right";
            }
        } elseif ($this->RowType == ROWTYPE_ADD) {
            // IDnumeroProcesso
            $this->IDnumeroProcesso->setupEditAttributes();
            $this->IDnumeroProcesso->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroProcesso->CurrentValue));
            if ($curVal != "") {
                $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->Lookup !== null && is_array($this->IDnumeroProcesso->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroProcesso->ViewValue !== null) { // Load from cache
                $this->IDnumeroProcesso->EditValue = array_values($this->IDnumeroProcesso->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroProcesso`" . SearchString("=", $this->IDnumeroProcesso->CurrentValue, DATATYPE_NUMBER, "");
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

            // IDbenefTipo
            $this->IDbenefTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefTipo->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->Lookup !== null && is_array($this->IDbenefTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefTipo->ViewValue !== null) { // Load from cache
                $this->IDbenefTipo->EditValue = array_values($this->IDbenefTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefTipo->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefTipo->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefTipo->EditValue = $arwrk;
            }

            // ano
            $this->ano->setupEditAttributes();
            $this->ano->EditCustomAttributes = "";
            $this->ano->EditValue = HtmlEncode($this->ano->CurrentValue);
            if (strval($this->ano->EditValue) != "" && is_numeric($this->ano->EditValue)) {
                $this->ano->EditValue = $this->ano->EditValue;
                $this->ano->OldValue = $this->ano->EditValue;
            }

            // IDcomissao
            $this->IDcomissao->setupEditAttributes();
            $this->IDcomissao->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDcomissao->CurrentValue));
            if ($curVal != "") {
                $this->IDcomissao->ViewValue = $this->IDcomissao->lookupCacheOption($curVal);
            } else {
                $this->IDcomissao->ViewValue = $this->IDcomissao->Lookup !== null && is_array($this->IDcomissao->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDcomissao->ViewValue !== null) { // Load from cache
                $this->IDcomissao->EditValue = array_values($this->IDcomissao->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idComissaoPadrao`" . SearchString("=", $this->IDcomissao->CurrentValue, DATATYPE_NUMBER, "");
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
            $curVal = trim(strval($this->IDnomeBenefPF->CurrentValue));
            if ($curVal != "") {
                $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->lookupCacheOption($curVal);
            } else {
                $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->Lookup !== null && is_array($this->IDnomeBenefPF->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnomeBenefPF->ViewValue !== null) { // Load from cache
                $this->IDnomeBenefPF->EditValue = array_values($this->IDnomeBenefPF->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idPessoa`" . SearchString("=", $this->IDnomeBenefPF->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDnomeBenefPF->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDnomeBenefPF->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->setupEditAttributes();
            $this->IDlocaliz_InstitVinculPF->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculPF->CurrentValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->Lookup !== null && is_array($this->IDlocaliz_InstitVinculPF->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculPF->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculPF->EditValue = array_values($this->IDlocaliz_InstitVinculPF->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculPF->CurrentValue, DATATYPE_NUMBER, "");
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

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->setupEditAttributes();
            $this->IDbenefDeliberacaoTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefDeliberacaoTipo->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->Lookup !== null && is_array($this->IDbenefDeliberacaoTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefDeliberacaoTipo->ViewValue !== null) { // Load from cache
                $this->IDbenefDeliberacaoTipo->EditValue = array_values($this->IDbenefDeliberacaoTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefDeliberacaoTipo->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefDeliberacaoTipo->EditValue = $arwrk;
            }

            // Add refer script

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";
        } elseif ($this->RowType == ROWTYPE_EDIT) {
            // IDnumeroProcesso
            $this->IDnumeroProcesso->setupEditAttributes();
            $this->IDnumeroProcesso->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroProcesso->CurrentValue));
            if ($curVal != "") {
                $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroProcesso->ViewValue = $this->IDnumeroProcesso->Lookup !== null && is_array($this->IDnumeroProcesso->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroProcesso->ViewValue !== null) { // Load from cache
                $this->IDnumeroProcesso->EditValue = array_values($this->IDnumeroProcesso->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroProcesso`" . SearchString("=", $this->IDnumeroProcesso->CurrentValue, DATATYPE_NUMBER, "");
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

            // IDbenefTipo
            $this->IDbenefTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefTipo->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefTipo->ViewValue = $this->IDbenefTipo->Lookup !== null && is_array($this->IDbenefTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefTipo->ViewValue !== null) { // Load from cache
                $this->IDbenefTipo->EditValue = array_values($this->IDbenefTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefTipo->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefTipo->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefTipo->EditValue = $arwrk;
            }

            // ano
            $this->ano->setupEditAttributes();
            $this->ano->EditCustomAttributes = "";
            $this->ano->EditValue = HtmlEncode($this->ano->CurrentValue);
            if (strval($this->ano->EditValue) != "" && is_numeric($this->ano->EditValue)) {
                $this->ano->EditValue = $this->ano->EditValue;
                $this->ano->OldValue = $this->ano->EditValue;
            }

            // IDcomissao
            $this->IDcomissao->setupEditAttributes();
            $this->IDcomissao->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDcomissao->CurrentValue));
            if ($curVal != "") {
                $this->IDcomissao->ViewValue = $this->IDcomissao->lookupCacheOption($curVal);
            } else {
                $this->IDcomissao->ViewValue = $this->IDcomissao->Lookup !== null && is_array($this->IDcomissao->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDcomissao->ViewValue !== null) { // Load from cache
                $this->IDcomissao->EditValue = array_values($this->IDcomissao->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idComissaoPadrao`" . SearchString("=", $this->IDcomissao->CurrentValue, DATATYPE_NUMBER, "");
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
            $curVal = trim(strval($this->IDnomeBenefPF->CurrentValue));
            if ($curVal != "") {
                $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->lookupCacheOption($curVal);
            } else {
                $this->IDnomeBenefPF->ViewValue = $this->IDnomeBenefPF->Lookup !== null && is_array($this->IDnomeBenefPF->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnomeBenefPF->ViewValue !== null) { // Load from cache
                $this->IDnomeBenefPF->EditValue = array_values($this->IDnomeBenefPF->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idPessoa`" . SearchString("=", $this->IDnomeBenefPF->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDnomeBenefPF->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDnomeBenefPF->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->setupEditAttributes();
            $this->IDlocaliz_InstitVinculPF->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculPF->CurrentValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculPF->ViewValue = $this->IDlocaliz_InstitVinculPF->Lookup !== null && is_array($this->IDlocaliz_InstitVinculPF->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculPF->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculPF->EditValue = array_values($this->IDlocaliz_InstitVinculPF->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculPF->CurrentValue, DATATYPE_NUMBER, "");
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

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->setupEditAttributes();
            $this->IDbenefDeliberacaoTipo->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefDeliberacaoTipo->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->lookupCacheOption($curVal);
            } else {
                $this->IDbenefDeliberacaoTipo->ViewValue = $this->IDbenefDeliberacaoTipo->Lookup !== null && is_array($this->IDbenefDeliberacaoTipo->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefDeliberacaoTipo->ViewValue !== null) { // Load from cache
                $this->IDbenefDeliberacaoTipo->EditValue = array_values($this->IDbenefDeliberacaoTipo->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefDeliberacaoTipo->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefDeliberacaoTipo->EditValue = $arwrk;
            }

            // Edit refer script

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";
        }
        if ($this->RowType == ROWTYPE_ADD || $this->RowType == ROWTYPE_EDIT || $this->RowType == ROWTYPE_SEARCH) { // Add/Edit/Search row
            $this->setupFieldTitles();
        }

        // Call Row Rendered event
        if ($this->RowType != ROWTYPE_AGGREGATEINIT) {
            $this->rowRendered();
        }
    }

    // Validate form
    protected function validateForm()
    {
        global $Language;

        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }
        $validateForm = true;
        if ($this->IDnumeroProcesso->Required) {
            if (!$this->IDnumeroProcesso->IsDetailKey && EmptyValue($this->IDnumeroProcesso->FormValue)) {
                $this->IDnumeroProcesso->addErrorMessage(str_replace("%s", $this->IDnumeroProcesso->caption(), $this->IDnumeroProcesso->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefTipo->Required) {
            if ($this->IDbenefTipo->FormValue == "") {
                $this->IDbenefTipo->addErrorMessage(str_replace("%s", $this->IDbenefTipo->caption(), $this->IDbenefTipo->RequiredErrorMessage));
            }
        }
        if ($this->ano->Required) {
            if (!$this->ano->IsDetailKey && EmptyValue($this->ano->FormValue)) {
                $this->ano->addErrorMessage(str_replace("%s", $this->ano->caption(), $this->ano->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->ano->FormValue)) {
            $this->ano->addErrorMessage($this->ano->getErrorMessage(false));
        }
        if ($this->IDcomissao->Required) {
            if (!$this->IDcomissao->IsDetailKey && EmptyValue($this->IDcomissao->FormValue)) {
                $this->IDcomissao->addErrorMessage(str_replace("%s", $this->IDcomissao->caption(), $this->IDcomissao->RequiredErrorMessage));
            }
        }
        if ($this->IDnomeBenefPF->Required) {
            if (!$this->IDnomeBenefPF->IsDetailKey && EmptyValue($this->IDnomeBenefPF->FormValue)) {
                $this->IDnomeBenefPF->addErrorMessage(str_replace("%s", $this->IDnomeBenefPF->caption(), $this->IDnomeBenefPF->RequiredErrorMessage));
            }
        }
        if ($this->IDlocaliz_InstitVinculPF->Required) {
            if (!$this->IDlocaliz_InstitVinculPF->IsDetailKey && EmptyValue($this->IDlocaliz_InstitVinculPF->FormValue)) {
                $this->IDlocaliz_InstitVinculPF->addErrorMessage(str_replace("%s", $this->IDlocaliz_InstitVinculPF->caption(), $this->IDlocaliz_InstitVinculPF->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefDeliberacaoTipo->Required) {
            if (!$this->IDbenefDeliberacaoTipo->IsDetailKey && EmptyValue($this->IDbenefDeliberacaoTipo->FormValue)) {
                $this->IDbenefDeliberacaoTipo->addErrorMessage(str_replace("%s", $this->IDbenefDeliberacaoTipo->caption(), $this->IDbenefDeliberacaoTipo->RequiredErrorMessage));
            }
        }

        // Return validate result
        $validateForm = $validateForm && !$this->hasInvalidFields();

        // Call Form_CustomValidate event
        $formCustomError = "";
        $validateForm = $validateForm && $this->formCustomValidate($formCustomError);
        if ($formCustomError != "") {
            $this->setFailureMessage($formCustomError);
        }
        return $validateForm;
    }

    // Delete records based on current filter
    protected function deleteRows()
    {
        global $Language, $Security;
        if (!$Security->canDelete()) {
            $this->setFailureMessage($Language->phrase("NoDeletePermission")); // No delete permission
            return false;
        }
        $sql = $this->getCurrentSql();
        $conn = $this->getConnection();
        $rows = $conn->fetchAllAssociative($sql);
        if (count($rows) == 0) {
            $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
            return false;
        }

        // Clone old rows
        $rsold = $rows;
        $successKeys = [];
        $failKeys = [];
        foreach ($rsold as $row) {
            $thisKey = "";
            if ($thisKey != "") {
                $thisKey .= Config("COMPOSITE_KEY_SEPARATOR");
            }
            $thisKey .= $row['idGeral'];

            // Call row deleting event
            $deleteRow = $this->rowDeleting($row);
            if ($deleteRow) { // Delete
                $deleteRow = $this->delete($row);
            }
            if ($deleteRow === false) {
                if ($this->UseTransaction) {
                    $successKeys = []; // Reset success keys
                    break;
                }
                $failKeys[] = $thisKey;
            } else {
                if (Config("DELETE_UPLOADED_FILES")) { // Delete old files
                    $this->deleteUploadedFiles($row);
                }

                // Call Row Deleted event
                $this->rowDeleted($row);
                $successKeys[] = $thisKey;
            }
        }

        // Any records deleted
        $deleteRows = count($successKeys) > 0;
        if (!$deleteRows) {
            // Set up error message
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("DeleteCancelled"));
            }
        }

        // Write JSON for API request
        if (IsApi() && $deleteRows) {
            $row = $this->getRecordsFromRecordset($rsold);
            WriteJson(["success" => true, $this->TableVar => $row]);
        }
        return $deleteRows;
    }

    // Update record based on key values
    protected function editRow()
    {
        global $Security, $Language;
        $oldKeyFilter = $this->getRecordFilter();
        $filter = $this->applyUserIDFilters($oldKeyFilter);
        $conn = $this->getConnection();

        // Load old row
        $this->CurrentFilter = $filter;
        $sql = $this->getCurrentSql();
        $rsold = $conn->fetchAssociative($sql);
        if (!$rsold) {
            $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record message
            return false; // Update Failed
        } else {
            // Save old values
            $this->loadDbValues($rsold);
        }

        // Set new row
        $rsnew = [];

        // IDnumeroProcesso
        $this->IDnumeroProcesso->setDbValueDef($rsnew, $this->IDnumeroProcesso->CurrentValue, 0, $this->IDnumeroProcesso->ReadOnly);

        // IDbenefTipo
        $this->IDbenefTipo->setDbValueDef($rsnew, $this->IDbenefTipo->CurrentValue, 0, $this->IDbenefTipo->ReadOnly);

        // ano
        $this->ano->setDbValueDef($rsnew, $this->ano->CurrentValue, 0, $this->ano->ReadOnly);

        // IDcomissao
        $this->IDcomissao->setDbValueDef($rsnew, $this->IDcomissao->CurrentValue, 0, $this->IDcomissao->ReadOnly);

        // IDnomeBenefPF
        $this->IDnomeBenefPF->setDbValueDef($rsnew, $this->IDnomeBenefPF->CurrentValue, 0, $this->IDnomeBenefPF->ReadOnly);

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->setDbValueDef($rsnew, $this->IDlocaliz_InstitVinculPF->CurrentValue, 0, $this->IDlocaliz_InstitVinculPF->ReadOnly);

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->setDbValueDef($rsnew, $this->IDbenefDeliberacaoTipo->CurrentValue, 0, $this->IDbenefDeliberacaoTipo->ReadOnly);

        // Update current values
        $this->setCurrentValues($rsnew);

        // Call Row Updating event
        $updateRow = $this->rowUpdating($rsold, $rsnew);

        // Check for duplicate key when key changed
        if ($updateRow) {
            $newKeyFilter = $this->getRecordFilter($rsnew);
            if ($newKeyFilter != $oldKeyFilter) {
                $rsChk = $this->loadRs($newKeyFilter)->fetch();
                if ($rsChk !== false) {
                    $keyErrMsg = str_replace("%f", $newKeyFilter, $Language->phrase("DupKey"));
                    $this->setFailureMessage($keyErrMsg);
                    $updateRow = false;
                }
            }
        }
        if ($updateRow) {
            if (count($rsnew) > 0) {
                $this->CurrentFilter = $filter; // Set up current filter
                $editRow = $this->update($rsnew, "", $rsold);
            } else {
                $editRow = true; // No field to update
            }
            if ($editRow) {
            }
        } else {
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("UpdateCancelled"));
            }
            $editRow = false;
        }

        // Call Row_Updated event
        if ($editRow) {
            $this->rowUpdated($rsold, $rsnew);
        }

        // Clean upload path if any
        if ($editRow) {
        }

        // Write JSON for API request
        if (IsApi() && $editRow) {
            $row = $this->getRecordsFromRecordset([$rsnew], true);
            WriteJson(["success" => true, $this->TableVar => $row]);
        }
        return $editRow;
    }

    // Add record
    protected function addRow($rsold = null)
    {
        global $Language, $Security;

        // Set up foreign key field value from Session
        if ($this->getCurrentMasterTable() == "p_pe_v_pessoa_info") {
            $this->idPessoa->CurrentValue = $this->idPessoa->getSessionValue();
        }

        // Set new row
        $rsnew = [];

        // IDnumeroProcesso
        $this->IDnumeroProcesso->setDbValueDef($rsnew, $this->IDnumeroProcesso->CurrentValue, 0, strval($this->IDnumeroProcesso->CurrentValue ?? "") == "");

        // IDbenefTipo
        $this->IDbenefTipo->setDbValueDef($rsnew, $this->IDbenefTipo->CurrentValue, 0, strval($this->IDbenefTipo->CurrentValue ?? "") == "");

        // ano
        $this->ano->setDbValueDef($rsnew, $this->ano->CurrentValue, 0, strval($this->ano->CurrentValue ?? "") == "");

        // IDcomissao
        $this->IDcomissao->setDbValueDef($rsnew, $this->IDcomissao->CurrentValue, 0, strval($this->IDcomissao->CurrentValue ?? "") == "");

        // IDnomeBenefPF
        $this->IDnomeBenefPF->setDbValueDef($rsnew, $this->IDnomeBenefPF->CurrentValue, 0, strval($this->IDnomeBenefPF->CurrentValue ?? "") == "");

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->setDbValueDef($rsnew, $this->IDlocaliz_InstitVinculPF->CurrentValue, 0, strval($this->IDlocaliz_InstitVinculPF->CurrentValue ?? "") == "");

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->setDbValueDef($rsnew, $this->IDbenefDeliberacaoTipo->CurrentValue, 0, strval($this->IDbenefDeliberacaoTipo->CurrentValue ?? "") == "");

        // idPessoa
        if ($this->idPessoa->getSessionValue() != "") {
            $rsnew['idPessoa'] = $this->idPessoa->getSessionValue();
        }

        // Update current values
        $this->setCurrentValues($rsnew);
        $conn = $this->getConnection();

        // Load db values from old row
        $this->loadDbValues($rsold);

        // Call Row Inserting event
        $insertRow = $this->rowInserting($rsold, $rsnew);

        // Check if key value entered
        if ($insertRow && $this->ValidateKey && strval($rsnew['idGeral']) == "") {
            $this->setFailureMessage($Language->phrase("InvalidKeyValue"));
            $insertRow = false;
        }

        // Check for duplicate key
        if ($insertRow && $this->ValidateKey) {
            $filter = $this->getRecordFilter($rsnew);
            $rsChk = $this->loadRs($filter)->fetch();
            if ($rsChk !== false) {
                $keyErrMsg = str_replace("%f", $filter, $Language->phrase("DupKey"));
                $this->setFailureMessage($keyErrMsg);
                $insertRow = false;
            }
        }
        if ($insertRow) {
            $addRow = $this->insert($rsnew);
            if ($addRow) {
            }
        } else {
            if ($this->getSuccessMessage() != "" || $this->getFailureMessage() != "") {
                // Use the message, do nothing
            } elseif ($this->CancelMessage != "") {
                $this->setFailureMessage($this->CancelMessage);
                $this->CancelMessage = "";
            } else {
                $this->setFailureMessage($Language->phrase("InsertCancelled"));
            }
            $addRow = false;
        }
        if ($addRow) {
            // Call Row Inserted event
            $this->rowInserted($rsold, $rsnew);
        }

        // Clean upload path if any
        if ($addRow) {
        }

        // Write JSON for API request
        if (IsApi() && $addRow) {
            $row = $this->getRecordsFromRecordset([$rsnew], true);
            WriteJson(["success" => true, $this->TableVar => $row]);
        }
        return $addRow;
    }

    // Set up master/detail based on QueryString
    protected function setupMasterParms()
    {
        // Hide foreign keys
        $masterTblVar = $this->getCurrentMasterTable();
        if ($masterTblVar == "p_pe_v_pessoa_info") {
            $masterTbl = Container("p_pe_v_pessoa_info");
            $this->idPessoa->Visible = false;
            if ($masterTbl->EventCancelled) {
                $this->EventCancelled = true;
            }
        }
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Get master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Get detail filter from session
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
                case "x_idPessoa":
                    break;
                case "x_IDnumeroProcesso":
                    break;
                case "x_IDbenefTipo":
                    break;
                case "x_IDnumeroAta":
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
                    break;
                case "x_IDbenefBolsaCategoria":
                    break;
                case "x_IDbenefBolsaNivel":
                    break;
                case "x_IDbenefAuxilioCategoria":
                    break;
                case "x_IDbenefBolsaMoeda":
                    break;
                case "x_IDbenefAuxilioMoeda":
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
                    break;
                case "x_IDbenefViagemPassagemMoeda":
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
        //Log("Page Load" . $_SERVER["QUERY_STRING");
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
        $header="<h4>PROCESSOS</h4><span  style='float: right;'><button onclick='history.back()'>Voltar a CIENTISTAS</button></span>";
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
}
