<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPePessoaAdd extends PPePessoa
{
    use MessagesTrait;

    // Page ID
    public $PageID = "add";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_pessoa';

    // Page object name
    public $PageObjName = "PPePessoaAdd";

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

        // Table object (p_pe_pessoa)
        if (!isset($GLOBALS["p_pe_pessoa"]) || get_class($GLOBALS["p_pe_pessoa"]) == PROJECT_NAMESPACE . "p_pe_pessoa") {
            $GLOBALS["p_pe_pessoa"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_pe_pessoa');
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
                $tbl = Container("p_pe_pessoa");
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
                    if ($pageName == "ppepessoaview") {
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
        if ($this->isAdd() || $this->isCopy() || $this->isGridAdd()) {
            $this->idPessoa->Visible = false;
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
    public $FormClassName = "ew-form ew-add-form";
    public $IsModal = false;
    public $IsMobileOrModal = false;
    public $DbMasterFilter = "";
    public $DbDetailFilter = "";
    public $StartRecord;
    public $Priv = 0;
    public $OldRecordset;
    public $CopyRecord;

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
        $this->idPessoa->Visible = false;
        $this->nmPessoa->setVisibility();
        $this->nmReduzido->setVisibility();
        $this->sexo->Visible = false;
        $this->flagNomeCorreto->setVisibility();
        $this->idLattes10->setVisibility();
        $this->idLattes16->setVisibility();
        $this->idLattes16back->Visible = false;
        $this->idCaso2->Visible = false;
        $this->idAreaCon->setVisibility();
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
        $this->setupLookupOptions($this->idAreaCon);

        // Load default values for add
        $this->loadDefaultValues();

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        $this->FormClassName = "ew-form ew-add-form";
        $postBack = false;

        // Set up current action
        if (IsApi()) {
            $this->CurrentAction = "insert"; // Add record directly
            $postBack = true;
        } elseif (Post("action") !== null) {
            $this->CurrentAction = Post("action"); // Get form action
            $this->setKey(Post($this->OldKeyName));
            $postBack = true;
        } else {
            // Load key values from QueryString
            if (($keyValue = Get("idPessoa") ?? Route("idPessoa")) !== null) {
                $this->idPessoa->setQueryStringValue($keyValue);
            }
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
            $this->CopyRecord = !EmptyValue($this->OldKey);
            if ($this->CopyRecord) {
                $this->CurrentAction = "copy"; // Copy record
            } else {
                $this->CurrentAction = "show"; // Display blank record
            }
        }

        // Load old record / default values
        $loaded = $this->loadOldRecord();

        // Load form values
        if ($postBack) {
            $this->loadFormValues(); // Load form values
        }

        // Validate form if post back
        if ($postBack) {
            if (!$this->validateForm()) {
                $this->EventCancelled = true; // Event cancelled
                $this->restoreFormValues(); // Restore form values
                if (IsApi()) {
                    $this->terminate();
                    return;
                } else {
                    $this->CurrentAction = "show"; // Form error, reset action
                }
            }
        }

        // Perform current action
        switch ($this->CurrentAction) {
            case "copy": // Copy an existing record
                if (!$loaded) { // Record not loaded
                    if ($this->getFailureMessage() == "") {
                        $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
                    }
                    $this->terminate("ppepessoalist"); // No matching record, return to list
                    return;
                }
                break;
            case "insert": // Add new record
                $this->SendEmail = true; // Send email on add success
                if ($this->addRow($this->OldRecordset)) { // Add successful
                    if ($this->getSuccessMessage() == "" && Post("addopt") != "1") { // Skip success message for addopt (done in JavaScript)
                        $this->setSuccessMessage($Language->phrase("AddSuccess")); // Set up success message
                    }
                    $returnUrl = $this->getReturnUrl();
                    if (GetPageName($returnUrl) == "ppepessoalist") {
                        $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                    } elseif (GetPageName($returnUrl) == "ppepessoaview") {
                        $returnUrl = $this->getViewUrl(); // View page, return to View page with keyurl directly
                    }
                    if (IsApi()) { // Return to caller
                        $this->terminate(true);
                        return;
                    } else {
                        $this->terminate($returnUrl);
                        return;
                    }
                } elseif (IsApi()) { // API request, return
                    $this->terminate();
                    return;
                } else {
                    $this->EventCancelled = true; // Event cancelled
                    $this->restoreFormValues(); // Add failed, restore form values
                }
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Render row based on row type
        $this->RowType = ROWTYPE_ADD; // Render add type

        // Render row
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

    // Get upload files
    protected function getUploadFiles()
    {
        global $CurrentForm, $Language;
    }

    // Load default values
    protected function loadDefaultValues()
    {
        $this->nmReduzido->DefaultValue = "---";
        $this->nmReduzido->OldValue = $this->nmReduzido->DefaultValue;
        $this->flagNomeCorreto->DefaultValue = 0;
        $this->flagNomeCorreto->OldValue = $this->flagNomeCorreto->DefaultValue;
        $this->idLattes10->DefaultValue = "---";
        $this->idLattes10->OldValue = $this->idLattes10->DefaultValue;
        $this->idLattes16->DefaultValue = "---";
        $this->idLattes16->OldValue = $this->idLattes16->DefaultValue;
        $this->idLattes16back->DefaultValue = "---";
        $this->idLattes16back->OldValue = $this->idLattes16back->DefaultValue;
        $this->idCaso2->DefaultValue = 0;
        $this->idCaso2->OldValue = $this->idCaso2->DefaultValue;
        $this->idAreaCon->DefaultValue = 0;
        $this->idAreaCon->OldValue = $this->idAreaCon->DefaultValue;
    }

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'nmPessoa' first before field var 'x_nmPessoa'
        $val = $CurrentForm->hasValue("nmPessoa") ? $CurrentForm->getValue("nmPessoa") : $CurrentForm->getValue("x_nmPessoa");
        if (!$this->nmPessoa->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->nmPessoa->Visible = false; // Disable update for API request
            } else {
                $this->nmPessoa->setFormValue($val);
            }
        }

        // Check field name 'nmReduzido' first before field var 'x_nmReduzido'
        $val = $CurrentForm->hasValue("nmReduzido") ? $CurrentForm->getValue("nmReduzido") : $CurrentForm->getValue("x_nmReduzido");
        if (!$this->nmReduzido->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->nmReduzido->Visible = false; // Disable update for API request
            } else {
                $this->nmReduzido->setFormValue($val);
            }
        }

        // Check field name 'flagNomeCorreto' first before field var 'x_flagNomeCorreto'
        $val = $CurrentForm->hasValue("flagNomeCorreto") ? $CurrentForm->getValue("flagNomeCorreto") : $CurrentForm->getValue("x_flagNomeCorreto");
        if (!$this->flagNomeCorreto->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->flagNomeCorreto->Visible = false; // Disable update for API request
            } else {
                $this->flagNomeCorreto->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'idLattes10' first before field var 'x_idLattes10'
        $val = $CurrentForm->hasValue("idLattes10") ? $CurrentForm->getValue("idLattes10") : $CurrentForm->getValue("x_idLattes10");
        if (!$this->idLattes10->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idLattes10->Visible = false; // Disable update for API request
            } else {
                $this->idLattes10->setFormValue($val);
            }
        }

        // Check field name 'idLattes16' first before field var 'x_idLattes16'
        $val = $CurrentForm->hasValue("idLattes16") ? $CurrentForm->getValue("idLattes16") : $CurrentForm->getValue("x_idLattes16");
        if (!$this->idLattes16->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idLattes16->Visible = false; // Disable update for API request
            } else {
                $this->idLattes16->setFormValue($val);
            }
        }

        // Check field name 'idAreaCon' first before field var 'x_idAreaCon'
        $val = $CurrentForm->hasValue("idAreaCon") ? $CurrentForm->getValue("idAreaCon") : $CurrentForm->getValue("x_idAreaCon");
        if (!$this->idAreaCon->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idAreaCon->Visible = false; // Disable update for API request
            } else {
                $this->idAreaCon->setFormValue($val);
            }
        }

        // Check field name 'idPessoa' first before field var 'x_idPessoa'
        $val = $CurrentForm->hasValue("idPessoa") ? $CurrentForm->getValue("idPessoa") : $CurrentForm->getValue("x_idPessoa");
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->nmPessoa->CurrentValue = $this->nmPessoa->FormValue;
        $this->nmReduzido->CurrentValue = $this->nmReduzido->FormValue;
        $this->flagNomeCorreto->CurrentValue = $this->flagNomeCorreto->FormValue;
        $this->idLattes10->CurrentValue = $this->idLattes10->FormValue;
        $this->idLattes16->CurrentValue = $this->idLattes16->FormValue;
        $this->idAreaCon->CurrentValue = $this->idAreaCon->FormValue;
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
        $this->idPessoa->setDbValue($row['idPessoa']);
        $this->nmPessoa->setDbValue($row['nmPessoa']);
        $this->nmReduzido->setDbValue($row['nmReduzido']);
        $this->sexo->setDbValue($row['sexo']);
        $this->flagNomeCorreto->setDbValue($row['flagNomeCorreto']);
        $this->idLattes10->setDbValue($row['idLattes10']);
        $this->idLattes16->setDbValue($row['idLattes16']);
        $this->idLattes16back->setDbValue($row['idLattes16back']);
        $this->idCaso2->setDbValue($row['idCaso2']);
        $this->idAreaCon->setDbValue($row['idAreaCon']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idPessoa'] = $this->idPessoa->DefaultValue;
        $row['nmPessoa'] = $this->nmPessoa->DefaultValue;
        $row['nmReduzido'] = $this->nmReduzido->DefaultValue;
        $row['sexo'] = $this->sexo->DefaultValue;
        $row['flagNomeCorreto'] = $this->flagNomeCorreto->DefaultValue;
        $row['idLattes10'] = $this->idLattes10->DefaultValue;
        $row['idLattes16'] = $this->idLattes16->DefaultValue;
        $row['idLattes16back'] = $this->idLattes16back->DefaultValue;
        $row['idCaso2'] = $this->idCaso2->DefaultValue;
        $row['idAreaCon'] = $this->idAreaCon->DefaultValue;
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

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // idPessoa
        $this->idPessoa->RowCssClass = "row";

        // nmPessoa
        $this->nmPessoa->RowCssClass = "row";

        // nmReduzido
        $this->nmReduzido->RowCssClass = "row";

        // sexo
        $this->sexo->RowCssClass = "row";

        // flagNomeCorreto
        $this->flagNomeCorreto->RowCssClass = "row";

        // idLattes10
        $this->idLattes10->RowCssClass = "row";

        // idLattes16
        $this->idLattes16->RowCssClass = "row";

        // idLattes16back
        $this->idLattes16back->RowCssClass = "row";

        // idCaso2
        $this->idCaso2->RowCssClass = "row";

        // idAreaCon
        $this->idAreaCon->RowCssClass = "row";

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idPessoa
            $this->idPessoa->ViewValue = $this->idPessoa->CurrentValue;
            $this->idPessoa->ViewCustomAttributes = "";

            // nmPessoa
            $this->nmPessoa->ViewValue = $this->nmPessoa->CurrentValue;
            $this->nmPessoa->ViewCustomAttributes = "";

            // nmReduzido
            $this->nmReduzido->ViewValue = $this->nmReduzido->CurrentValue;
            $this->nmReduzido->ViewCustomAttributes = "";

            // sexo
            $this->sexo->ViewValue = $this->sexo->CurrentValue;
            $this->sexo->ViewCustomAttributes = "";

            // flagNomeCorreto
            $this->flagNomeCorreto->ViewValue = $this->flagNomeCorreto->CurrentValue;
            $this->flagNomeCorreto->ViewValue = FormatNumber($this->flagNomeCorreto->ViewValue, $this->flagNomeCorreto->formatPattern());
            $this->flagNomeCorreto->ViewCustomAttributes = "";

            // idLattes10
            $this->idLattes10->ViewValue = $this->idLattes10->CurrentValue;
            $this->idLattes10->ViewCustomAttributes = "";

            // idLattes16
            $this->idLattes16->ViewValue = $this->idLattes16->CurrentValue;
            $this->idLattes16->ViewCustomAttributes = "";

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

            // nmPessoa
            $this->nmPessoa->LinkCustomAttributes = "";
            $this->nmPessoa->HrefValue = "";

            // nmReduzido
            $this->nmReduzido->LinkCustomAttributes = "";
            $this->nmReduzido->HrefValue = "";

            // flagNomeCorreto
            $this->flagNomeCorreto->LinkCustomAttributes = "";
            $this->flagNomeCorreto->HrefValue = "";

            // idLattes10
            $this->idLattes10->LinkCustomAttributes = "";
            $this->idLattes10->HrefValue = "";

            // idLattes16
            $this->idLattes16->LinkCustomAttributes = "";
            $this->idLattes16->HrefValue = "";

            // idAreaCon
            $this->idAreaCon->LinkCustomAttributes = "";
            $this->idAreaCon->HrefValue = "";
        } elseif ($this->RowType == ROWTYPE_ADD) {
            // nmPessoa
            $this->nmPessoa->setupEditAttributes();
            $this->nmPessoa->EditCustomAttributes = "";
            if (!$this->nmPessoa->Raw) {
                $this->nmPessoa->CurrentValue = HtmlDecode($this->nmPessoa->CurrentValue);
            }
            $this->nmPessoa->EditValue = HtmlEncode($this->nmPessoa->CurrentValue);

            // nmReduzido
            $this->nmReduzido->setupEditAttributes();
            $this->nmReduzido->EditCustomAttributes = "";
            if (!$this->nmReduzido->Raw) {
                $this->nmReduzido->CurrentValue = HtmlDecode($this->nmReduzido->CurrentValue);
            }
            $this->nmReduzido->EditValue = HtmlEncode($this->nmReduzido->CurrentValue);

            // flagNomeCorreto
            $this->flagNomeCorreto->setupEditAttributes();
            $this->flagNomeCorreto->EditCustomAttributes = "";
            $this->flagNomeCorreto->EditValue = HtmlEncode($this->flagNomeCorreto->CurrentValue);
            if (strval($this->flagNomeCorreto->EditValue) != "" && is_numeric($this->flagNomeCorreto->EditValue)) {
                $this->flagNomeCorreto->EditValue = FormatNumber($this->flagNomeCorreto->EditValue, null);
            }

            // idLattes10
            $this->idLattes10->setupEditAttributes();
            $this->idLattes10->EditCustomAttributes = "";
            if (!$this->idLattes10->Raw) {
                $this->idLattes10->CurrentValue = HtmlDecode($this->idLattes10->CurrentValue);
            }
            $this->idLattes10->EditValue = HtmlEncode($this->idLattes10->CurrentValue);

            // idLattes16
            $this->idLattes16->setupEditAttributes();
            $this->idLattes16->EditCustomAttributes = "";
            if (!$this->idLattes16->Raw) {
                $this->idLattes16->CurrentValue = HtmlDecode($this->idLattes16->CurrentValue);
            }
            $this->idLattes16->EditValue = HtmlEncode($this->idLattes16->CurrentValue);

            // idAreaCon
            $this->idAreaCon->setupEditAttributes();
            $this->idAreaCon->EditCustomAttributes = "";
            $curVal = trim(strval($this->idAreaCon->CurrentValue));
            if ($curVal != "") {
                $this->idAreaCon->ViewValue = $this->idAreaCon->lookupCacheOption($curVal);
            } else {
                $this->idAreaCon->ViewValue = $this->idAreaCon->Lookup !== null && is_array($this->idAreaCon->lookupOptions()) ? $curVal : null;
            }
            if ($this->idAreaCon->ViewValue !== null) { // Load from cache
                $this->idAreaCon->EditValue = array_values($this->idAreaCon->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAreaCon`" . SearchString("=", $this->idAreaCon->CurrentValue, DATATYPE_NUMBER, "");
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

            // Add refer script

            // nmPessoa
            $this->nmPessoa->LinkCustomAttributes = "";
            $this->nmPessoa->HrefValue = "";

            // nmReduzido
            $this->nmReduzido->LinkCustomAttributes = "";
            $this->nmReduzido->HrefValue = "";

            // flagNomeCorreto
            $this->flagNomeCorreto->LinkCustomAttributes = "";
            $this->flagNomeCorreto->HrefValue = "";

            // idLattes10
            $this->idLattes10->LinkCustomAttributes = "";
            $this->idLattes10->HrefValue = "";

            // idLattes16
            $this->idLattes16->LinkCustomAttributes = "";
            $this->idLattes16->HrefValue = "";

            // idAreaCon
            $this->idAreaCon->LinkCustomAttributes = "";
            $this->idAreaCon->HrefValue = "";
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
        if ($this->nmPessoa->Required) {
            if (!$this->nmPessoa->IsDetailKey && EmptyValue($this->nmPessoa->FormValue)) {
                $this->nmPessoa->addErrorMessage(str_replace("%s", $this->nmPessoa->caption(), $this->nmPessoa->RequiredErrorMessage));
            }
        }
        if ($this->nmReduzido->Required) {
            if (!$this->nmReduzido->IsDetailKey && EmptyValue($this->nmReduzido->FormValue)) {
                $this->nmReduzido->addErrorMessage(str_replace("%s", $this->nmReduzido->caption(), $this->nmReduzido->RequiredErrorMessage));
            }
        }
        if ($this->flagNomeCorreto->Required) {
            if (!$this->flagNomeCorreto->IsDetailKey && EmptyValue($this->flagNomeCorreto->FormValue)) {
                $this->flagNomeCorreto->addErrorMessage(str_replace("%s", $this->flagNomeCorreto->caption(), $this->flagNomeCorreto->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->flagNomeCorreto->FormValue)) {
            $this->flagNomeCorreto->addErrorMessage($this->flagNomeCorreto->getErrorMessage(false));
        }
        if ($this->idLattes10->Required) {
            if (!$this->idLattes10->IsDetailKey && EmptyValue($this->idLattes10->FormValue)) {
                $this->idLattes10->addErrorMessage(str_replace("%s", $this->idLattes10->caption(), $this->idLattes10->RequiredErrorMessage));
            }
        }
        if ($this->idLattes16->Required) {
            if (!$this->idLattes16->IsDetailKey && EmptyValue($this->idLattes16->FormValue)) {
                $this->idLattes16->addErrorMessage(str_replace("%s", $this->idLattes16->caption(), $this->idLattes16->RequiredErrorMessage));
            }
        }
        if ($this->idAreaCon->Required) {
            if (!$this->idAreaCon->IsDetailKey && EmptyValue($this->idAreaCon->FormValue)) {
                $this->idAreaCon->addErrorMessage(str_replace("%s", $this->idAreaCon->caption(), $this->idAreaCon->RequiredErrorMessage));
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

    // Add record
    protected function addRow($rsold = null)
    {
        global $Language, $Security;

        // Set new row
        $rsnew = [];

        // nmPessoa
        $this->nmPessoa->setDbValueDef($rsnew, $this->nmPessoa->CurrentValue, "", false);

        // nmReduzido
        $this->nmReduzido->setDbValueDef($rsnew, $this->nmReduzido->CurrentValue, "", strval($this->nmReduzido->CurrentValue ?? "") == "");

        // flagNomeCorreto
        $this->flagNomeCorreto->setDbValueDef($rsnew, $this->flagNomeCorreto->CurrentValue, 0, strval($this->flagNomeCorreto->CurrentValue ?? "") == "");

        // idLattes10
        $this->idLattes10->setDbValueDef($rsnew, $this->idLattes10->CurrentValue, "", strval($this->idLattes10->CurrentValue ?? "") == "");

        // idLattes16
        $this->idLattes16->setDbValueDef($rsnew, $this->idLattes16->CurrentValue, "", strval($this->idLattes16->CurrentValue ?? "") == "");

        // idAreaCon
        $this->idAreaCon->setDbValueDef($rsnew, $this->idAreaCon->CurrentValue, 0, strval($this->idAreaCon->CurrentValue ?? "") == "");

        // Update current values
        $this->setCurrentValues($rsnew);
        $conn = $this->getConnection();

        // Load db values from old row
        $this->loadDbValues($rsold);

        // Call Row Inserting event
        $insertRow = $this->rowInserting($rsold, $rsnew);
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

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ppepessoalist"), "", $this->TableVar, true);
        $pageId = ($this->isCopy()) ? "Copy" : "Add";
        $Breadcrumb->add("add", $pageId, $url);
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
