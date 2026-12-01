<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeLattesUspView extends PPeLattesUsp
{
    use MessagesTrait;

    // Page ID
    public $PageID = "view";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_lattes_usp';

    // Page object name
    public $PageObjName = "PPeLattesUspView";

    // View file path
    public $View = null;

    // Title
    public $Title = null; // Title for <title> tag

    // Rendering View
    public $RenderingView = false;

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

        // Set up record key
        if (($keyValue = Get("idLattes16") ?? Route("idLattes16")) !== null) {
            $this->RecKey["idLattes16"] = $keyValue;
        }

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

        // Export options
        $this->ExportOptions = new ListOptions(["TagClassName" => "ew-export-option"]);

        // Other options
        if (!$this->OtherOptions) {
            $this->OtherOptions = new ListOptionsArray();
        }

        // Detail tables
        $this->OtherOptions["detail"] = new ListOptions(["TagClassName" => "ew-detail-option"]);
        // Actions
        $this->OtherOptions["action"] = new ListOptions(["TagClassName" => "ew-action-option"]);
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

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $row = ["url" => GetUrl($url), "modal" => "1"];
                $pageName = GetPageName($url);
                if ($pageName != $this->getListUrl()) { // Not List page
                    $row["caption"] = $this->getModalCaption($pageName);
                    if ($pageName == "ppelattesuspview") {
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
    public $ExportOptions; // Export options
    public $OtherOptions; // Other options
    public $DisplayRecords = 1;
    public $DbMasterFilter;
    public $DbDetailFilter;
    public $StartRecord;
    public $StopRecord;
    public $TotalRecords = 0;
    public $RecordRange = 10;
    public $RecKey = [];
    public $IsModal = false;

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
        if (Get("idLattes16") !== null) {
            if ($ExportFileName != "") {
                $ExportFileName .= "_";
            }
            $ExportFileName .= Get("idLattes16");
        }

        // Get custom export parameters
        if ($this->isExport() && $custom != "") {
            $this->CustomExport = $this->Export;
            $this->Export = "print";
        }
        $CustomExportType = $this->CustomExport;
        $ExportType = $this->Export; // Get export parameter, used in header
        $this->CurrentAction = Param("action"); // Set up current action

        // Setup export options
        $this->setupExportOptions();
        $this->CriterioDeResolucaoDeNomes->setVisibility();
        $this->NomeOriginal->setVisibility();
        $this->LinkLattes->setVisibility();
        $this->NomeLattes->setVisibility();
        $this->CidadeNatal->setVisibility();
        $this->DataAtualizacao->setVisibility();
        $this->HoraAtualizacao->setVisibility();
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

        // Set up lookup cache

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }

        // Load current record
        $loadCurrentRecord = false;
        $returnUrl = "";
        $matchRecord = false;
        if ($this->isPageRequest()) { // Validate request
            if (($keyValue = Get("idLattes16") ?? Route("idLattes16")) !== null) {
                $this->idLattes16->setQueryStringValue($keyValue);
                $this->RecKey["idLattes16"] = $this->idLattes16->QueryStringValue;
            } elseif (Post("idLattes16") !== null) {
                $this->idLattes16->setFormValue(Post("idLattes16"));
                $this->RecKey["idLattes16"] = $this->idLattes16->FormValue;
            } elseif (IsApi() && ($keyValue = Key(0) ?? Route(2)) !== null) {
                $this->idLattes16->setQueryStringValue($keyValue);
                $this->RecKey["idLattes16"] = $this->idLattes16->QueryStringValue;
            } elseif (!$loadCurrentRecord) {
                $returnUrl = "ppelattesusplist"; // Return to list
            }

            // Get action
            $this->CurrentAction = "show"; // Display
            switch ($this->CurrentAction) {
                case "show": // Get a record to display

                        // Load record based on key
                        if (IsApi()) {
                            $filter = $this->getRecordFilter();
                            $this->CurrentFilter = $filter;
                            $sql = $this->getCurrentSql();
                            $conn = $this->getConnection();
                            $this->Recordset = LoadRecordset($sql, $conn);
                            $res = $this->Recordset && !$this->Recordset->EOF;
                        } else {
                            $res = $this->loadRow();
                        }
                        if (!$res) { // Load record based on key
                            if ($this->getSuccessMessage() == "" && $this->getFailureMessage() == "") {
                                $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record message
                            }
                            $returnUrl = "ppelattesusplist"; // No matching record, return to list
                        }
                    break;
            }

            // Export data only
            if (!$this->CustomExport && in_array($this->Export, array_keys(Config("EXPORT_CLASSES")))) {
                $this->exportData();
                $this->terminate();
                return;
            }
        } else {
            $returnUrl = "ppelattesusplist"; // Not page request, return to list
        }
        if ($returnUrl != "") {
            $this->terminate($returnUrl);
            return;
        }

        // Set up Breadcrumb
        if (!$this->isExport()) {
            $this->setupBreadcrumb();
        }

        // Render row
        $this->RowType = ROWTYPE_VIEW;
        $this->resetAttributes();
        $this->renderRow();

        // Normal return
        if (IsApi()) {
            $rows = $this->getRecordsFromRecordset($this->Recordset, true); // Get current record only
            $this->Recordset->close();
            WriteJson(["success" => true, $this->TableVar => $rows]);
            $this->terminate(true);
            return;
        }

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

    // Set up other options
    protected function setupOtherOptions()
    {
        global $Language, $Security;
        $options = &$this->OtherOptions;
        $option = $options["action"];

        // Set up action default
        $option = $options["action"];
        $option->DropDownButtonPhrase = $Language->phrase("ButtonActions");
        $option->UseDropDownButton = false;
        $option->UseButtonGroup = true;
        $item = &$option->addGroupOption();
        $item->Body = "";
        $item->Visible = false;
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
        if ($this->AuditTrailOnView) {
            $this->writeAuditTrailOnView($row);
        }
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

    // Render row values based on field settings
    public function renderRow()
    {
        global $Security, $Language, $CurrentLanguage;

        // Initialize URLs
        $this->AddUrl = $this->getAddUrl();
        $this->EditUrl = $this->getEditUrl();
        $this->CopyUrl = $this->getCopyUrl();
        $this->DeleteUrl = $this->getDeleteUrl();
        $this->ListUrl = $this->getListUrl();
        $this->setupOtherOptions();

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

            // HoraAtualizacao
            $this->HoraAtualizacao->LinkCustomAttributes = "";
            $this->HoraAtualizacao->HrefValue = "";
            $this->HoraAtualizacao->TooltipValue = "";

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
        $pageUrl = $this->pageUrl(true);
        $exportUrl = GetUrl($pageUrl . "export=" . $type . ($custom ? "&amp;custom=1" : ""));
        if (SameText($type, "excel")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_pe_lattes_uspview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_pe_lattes_uspview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_pe_lattes_uspview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_pe_lattes_uspview" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-key="' . HtmlEncode(ArrayToJsonAttribute($this->RecKey)) . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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

        // Hide options for export
        if ($this->isExport()) {
            $this->ExportOptions->hideAllOptions();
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
        if (!$this->Recordset) {
            $this->Recordset = $this->loadRecordset();
        }
        $rs = &$this->Recordset;
        if ($rs) {
            $this->TotalRecords = $rs->recordCount();
        }
        $this->StartRecord = 1;
        $this->setupStartRecord(); // Set up start record position

        // Set the last record to display
        if ($this->DisplayRecords <= 0) {
            $this->StopRecord = $this->TotalRecords;
        } else {
            $this->StopRecord = $this->StartRecord + $this->DisplayRecords - 1;
        }
        $this->ExportDoc = GetExportDocument($this, "v");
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
        $this->exportDocument($doc, $rs, $this->StartRecord, $this->StopRecord, "view");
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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ppelattesusplist"), "", $this->TableVar, true);
        $pageId = "view";
        $Breadcrumb->add("view", $pageId, $url);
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
            if ($startRec !== null && is_numeric($startRec)) { // Check for "start" parameter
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
}
