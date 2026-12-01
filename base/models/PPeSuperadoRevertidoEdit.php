<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeSuperadoRevertidoEdit extends PPeSuperadoRevertido
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_superado_revertido';

    // Page object name
    public $PageObjName = "PPeSuperadoRevertidoEdit";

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

        // Table object (p_pe_superado_revertido)
        if (!isset($GLOBALS["p_pe_superado_revertido"]) || get_class($GLOBALS["p_pe_superado_revertido"]) == PROJECT_NAMESPACE . "p_pe_superado_revertido") {
            $GLOBALS["p_pe_superado_revertido"] = &$this;
        }

        // Table name (for backward compatibility only)
        if (!defined(PROJECT_NAMESPACE . "TABLE_NAME")) {
            define(PROJECT_NAMESPACE . "TABLE_NAME", 'p_pe_superado_revertido');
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
                $tbl = Container("p_pe_superado_revertido");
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
                    if ($pageName == "ppesuperadorevertidoview") {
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
            $key .= @$ar['idRevertido'];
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
            $this->idRevertido->Visible = false;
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

    // Properties
    public $FormClassName = "ew-form ew-edit-form";
    public $IsModal = false;
    public $IsMobileOrModal = false;
    public $DbMasterFilter;
    public $DbDetailFilter;
    public $HashValue; // Hash Value
    public $DisplayRecords = 1;
    public $StartRecord;
    public $StopRecord;
    public $TotalRecords = 0;
    public $RecordRange = 10;
    public $RecordCount;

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
        $this->idRevertido->setVisibility();
        $this->idSuperado->setVisibility();
        $this->idPessoa->setVisibility();
        $this->idPessoaOri->setVisibility();
        $this->nmPessoaOri->setVisibility();
        $this->por->setVisibility();
        $this->quando->setVisibility();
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
        $this->IsMobileOrModal = IsMobile() || $this->IsModal;
        $this->FormClassName = "ew-form ew-edit-form";
        $loaded = false;
        $postBack = false;

        // Set up current action and primary key
        if (IsApi()) {
            // Load key values
            $loaded = true;
            if (($keyValue = Get("idRevertido") ?? Key(0) ?? Route(2)) !== null) {
                $this->idRevertido->setQueryStringValue($keyValue);
                $this->idRevertido->setOldValue($this->idRevertido->QueryStringValue);
            } elseif (Post("idRevertido") !== null) {
                $this->idRevertido->setFormValue(Post("idRevertido"));
                $this->idRevertido->setOldValue($this->idRevertido->FormValue);
            } else {
                $loaded = false; // Unable to load key
            }

            // Load record
            if ($loaded) {
                $loaded = $this->loadRow();
            }
            if (!$loaded) {
                $this->setFailureMessage($Language->phrase("NoRecord")); // Set no record message
                $this->terminate();
                return;
            }
            $this->CurrentAction = "update"; // Update record directly
            $this->OldKey = $this->getKey(true); // Get from CurrentValue
            $postBack = true;
        } else {
            if (Post("action") !== null) {
                $this->CurrentAction = Post("action"); // Get action code
                if (!$this->isShow()) { // Not reload record, handle as postback
                    $postBack = true;
                }

                // Get key from Form
                $this->setKey(Post($this->OldKeyName), $this->isShow());
            } else {
                $this->CurrentAction = "show"; // Default action is display

                // Load key from QueryString
                $loadByQuery = false;
                if (($keyValue = Get("idRevertido") ?? Route("idRevertido")) !== null) {
                    $this->idRevertido->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->idRevertido->CurrentValue = null;
                }
            }

            // Load recordset
            if ($this->isShow()) {
                    // Load current record
                    $loaded = $this->loadRow();
                $this->OldKey = $loaded ? $this->getKey(true) : ""; // Get from CurrentValue
            }
        }

        // Process form if post back
        if ($postBack) {
            $this->loadFormValues(); // Get form values
        }

        // Validate form if post back
        if ($postBack) {
            if (!$this->validateForm()) {
                $this->EventCancelled = true; // Event cancelled
                $this->restoreFormValues();
                if (IsApi()) {
                    $this->terminate();
                    return;
                } else {
                    $this->CurrentAction = ""; // Form error, reset action
                }
            }
        }

        // Perform current action
        switch ($this->CurrentAction) {
            case "show": // Get a record to display
                    if (!$loaded) { // Load record based on key
                        if ($this->getFailureMessage() == "") {
                            $this->setFailureMessage($Language->phrase("NoRecord")); // No record found
                        }
                        $this->terminate("ppesuperadorevertidolist"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "ppesuperadorevertidolist") {
                    $returnUrl = $this->addMasterUrl($returnUrl); // List page, return to List page with correct master key if necessary
                }
                $this->SendEmail = true; // Send email on update success
                if ($this->editRow()) { // Update record based on key
                    if ($this->getSuccessMessage() == "") {
                        $this->setSuccessMessage($Language->phrase("UpdateSuccess")); // Update success
                    }
                    if (IsApi()) {
                        $this->terminate(true);
                        return;
                    } else {
                        $this->terminate($returnUrl); // Return to caller
                        return;
                    }
                } elseif (IsApi()) { // API request, return
                    $this->terminate();
                    return;
                } elseif ($this->getFailureMessage() == $Language->phrase("NoRecord")) {
                    $this->terminate($returnUrl); // Return to caller
                    return;
                } else {
                    $this->EventCancelled = true; // Event cancelled
                    $this->restoreFormValues(); // Restore form values if update failed
                }
        }

        // Set up Breadcrumb
        $this->setupBreadcrumb();

        // Render the record
        $this->RowType = ROWTYPE_EDIT; // Render as Edit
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

    // Load form values
    protected function loadFormValues()
    {
        // Load from form
        global $CurrentForm;
        $validate = !Config("SERVER_VALIDATE");

        // Check field name 'idRevertido' first before field var 'x_idRevertido'
        $val = $CurrentForm->hasValue("idRevertido") ? $CurrentForm->getValue("idRevertido") : $CurrentForm->getValue("x_idRevertido");
        if (!$this->idRevertido->IsDetailKey) {
            $this->idRevertido->setFormValue($val);
        }

        // Check field name 'idSuperado' first before field var 'x_idSuperado'
        $val = $CurrentForm->hasValue("idSuperado") ? $CurrentForm->getValue("idSuperado") : $CurrentForm->getValue("x_idSuperado");
        if (!$this->idSuperado->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idSuperado->Visible = false; // Disable update for API request
            } else {
                $this->idSuperado->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'idPessoa' first before field var 'x_idPessoa'
        $val = $CurrentForm->hasValue("idPessoa") ? $CurrentForm->getValue("idPessoa") : $CurrentForm->getValue("x_idPessoa");
        if (!$this->idPessoa->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idPessoa->Visible = false; // Disable update for API request
            } else {
                $this->idPessoa->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'idPessoaOri' first before field var 'x_idPessoaOri'
        $val = $CurrentForm->hasValue("idPessoaOri") ? $CurrentForm->getValue("idPessoaOri") : $CurrentForm->getValue("x_idPessoaOri");
        if (!$this->idPessoaOri->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->idPessoaOri->Visible = false; // Disable update for API request
            } else {
                $this->idPessoaOri->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'nmPessoaOri' first before field var 'x_nmPessoaOri'
        $val = $CurrentForm->hasValue("nmPessoaOri") ? $CurrentForm->getValue("nmPessoaOri") : $CurrentForm->getValue("x_nmPessoaOri");
        if (!$this->nmPessoaOri->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->nmPessoaOri->Visible = false; // Disable update for API request
            } else {
                $this->nmPessoaOri->setFormValue($val);
            }
        }

        // Check field name 'por' first before field var 'x_por'
        $val = $CurrentForm->hasValue("por") ? $CurrentForm->getValue("por") : $CurrentForm->getValue("x_por");
        if (!$this->por->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->por->Visible = false; // Disable update for API request
            } else {
                $this->por->setFormValue($val);
            }
        }

        // Check field name 'quando' first before field var 'x_quando'
        $val = $CurrentForm->hasValue("quando") ? $CurrentForm->getValue("quando") : $CurrentForm->getValue("x_quando");
        if (!$this->quando->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->quando->Visible = false; // Disable update for API request
            } else {
                $this->quando->setFormValue($val, true, $validate);
            }
            $this->quando->CurrentValue = UnFormatDateTime($this->quando->CurrentValue, $this->quando->formatPattern());
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->idRevertido->CurrentValue = $this->idRevertido->FormValue;
        $this->idSuperado->CurrentValue = $this->idSuperado->FormValue;
        $this->idPessoa->CurrentValue = $this->idPessoa->FormValue;
        $this->idPessoaOri->CurrentValue = $this->idPessoaOri->FormValue;
        $this->nmPessoaOri->CurrentValue = $this->nmPessoaOri->FormValue;
        $this->por->CurrentValue = $this->por->FormValue;
        $this->quando->CurrentValue = $this->quando->FormValue;
        $this->quando->CurrentValue = UnFormatDateTime($this->quando->CurrentValue, $this->quando->formatPattern());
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
        $this->idRevertido->setDbValue($row['idRevertido']);
        $this->idSuperado->setDbValue($row['idSuperado']);
        $this->idPessoa->setDbValue($row['idPessoa']);
        $this->idPessoaOri->setDbValue($row['idPessoaOri']);
        $this->nmPessoaOri->setDbValue($row['nmPessoaOri']);
        $this->por->setDbValue($row['por']);
        $this->quando->setDbValue($row['quando']);
    }

    // Return a row with default values
    protected function newRow()
    {
        $row = [];
        $row['idRevertido'] = $this->idRevertido->DefaultValue;
        $row['idSuperado'] = $this->idSuperado->DefaultValue;
        $row['idPessoa'] = $this->idPessoa->DefaultValue;
        $row['idPessoaOri'] = $this->idPessoaOri->DefaultValue;
        $row['nmPessoaOri'] = $this->nmPessoaOri->DefaultValue;
        $row['por'] = $this->por->DefaultValue;
        $row['quando'] = $this->quando->DefaultValue;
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

        // idRevertido
        $this->idRevertido->RowCssClass = "row";

        // idSuperado
        $this->idSuperado->RowCssClass = "row";

        // idPessoa
        $this->idPessoa->RowCssClass = "row";

        // idPessoaOri
        $this->idPessoaOri->RowCssClass = "row";

        // nmPessoaOri
        $this->nmPessoaOri->RowCssClass = "row";

        // por
        $this->por->RowCssClass = "row";

        // quando
        $this->quando->RowCssClass = "row";

        // View row
        if ($this->RowType == ROWTYPE_VIEW) {
            // idRevertido
            $this->idRevertido->ViewValue = $this->idRevertido->CurrentValue;
            $this->idRevertido->ViewCustomAttributes = "";

            // idSuperado
            $this->idSuperado->ViewValue = $this->idSuperado->CurrentValue;
            $this->idSuperado->ViewValue = FormatNumber($this->idSuperado->ViewValue, $this->idSuperado->formatPattern());
            $this->idSuperado->ViewCustomAttributes = "";

            // idPessoa
            $this->idPessoa->ViewValue = $this->idPessoa->CurrentValue;
            $this->idPessoa->ViewValue = FormatNumber($this->idPessoa->ViewValue, $this->idPessoa->formatPattern());
            $this->idPessoa->ViewCustomAttributes = "";

            // idPessoaOri
            $this->idPessoaOri->ViewValue = $this->idPessoaOri->CurrentValue;
            $this->idPessoaOri->ViewValue = FormatNumber($this->idPessoaOri->ViewValue, $this->idPessoaOri->formatPattern());
            $this->idPessoaOri->ViewCustomAttributes = "";

            // nmPessoaOri
            $this->nmPessoaOri->ViewValue = $this->nmPessoaOri->CurrentValue;
            $this->nmPessoaOri->ViewCustomAttributes = "";

            // por
            $this->por->ViewValue = $this->por->CurrentValue;
            $this->por->ViewCustomAttributes = "";

            // quando
            $this->quando->ViewValue = $this->quando->CurrentValue;
            $this->quando->ViewValue = FormatDateTime($this->quando->ViewValue, $this->quando->formatPattern());
            $this->quando->ViewCustomAttributes = "";

            // idRevertido
            $this->idRevertido->LinkCustomAttributes = "";
            $this->idRevertido->HrefValue = "";

            // idSuperado
            $this->idSuperado->LinkCustomAttributes = "";
            $this->idSuperado->HrefValue = "";

            // idPessoa
            $this->idPessoa->LinkCustomAttributes = "";
            $this->idPessoa->HrefValue = "";

            // idPessoaOri
            $this->idPessoaOri->LinkCustomAttributes = "";
            $this->idPessoaOri->HrefValue = "";

            // nmPessoaOri
            $this->nmPessoaOri->LinkCustomAttributes = "";
            $this->nmPessoaOri->HrefValue = "";

            // por
            $this->por->LinkCustomAttributes = "";
            $this->por->HrefValue = "";

            // quando
            $this->quando->LinkCustomAttributes = "";
            $this->quando->HrefValue = "";
        } elseif ($this->RowType == ROWTYPE_EDIT) {
            // idRevertido
            $this->idRevertido->setupEditAttributes();
            $this->idRevertido->EditCustomAttributes = "";
            $this->idRevertido->EditValue = $this->idRevertido->CurrentValue;
            $this->idRevertido->ViewCustomAttributes = "";

            // idSuperado
            $this->idSuperado->setupEditAttributes();
            $this->idSuperado->EditCustomAttributes = "";
            $this->idSuperado->EditValue = HtmlEncode($this->idSuperado->CurrentValue);
            if (strval($this->idSuperado->EditValue) != "" && is_numeric($this->idSuperado->EditValue)) {
                $this->idSuperado->EditValue = FormatNumber($this->idSuperado->EditValue, null);
            }

            // idPessoa
            $this->idPessoa->setupEditAttributes();
            $this->idPessoa->EditCustomAttributes = "";
            $this->idPessoa->EditValue = HtmlEncode($this->idPessoa->CurrentValue);
            if (strval($this->idPessoa->EditValue) != "" && is_numeric($this->idPessoa->EditValue)) {
                $this->idPessoa->EditValue = FormatNumber($this->idPessoa->EditValue, null);
            }

            // idPessoaOri
            $this->idPessoaOri->setupEditAttributes();
            $this->idPessoaOri->EditCustomAttributes = "";
            $this->idPessoaOri->EditValue = HtmlEncode($this->idPessoaOri->CurrentValue);
            if (strval($this->idPessoaOri->EditValue) != "" && is_numeric($this->idPessoaOri->EditValue)) {
                $this->idPessoaOri->EditValue = FormatNumber($this->idPessoaOri->EditValue, null);
            }

            // nmPessoaOri
            $this->nmPessoaOri->setupEditAttributes();
            $this->nmPessoaOri->EditCustomAttributes = "";
            if (!$this->nmPessoaOri->Raw) {
                $this->nmPessoaOri->CurrentValue = HtmlDecode($this->nmPessoaOri->CurrentValue);
            }
            $this->nmPessoaOri->EditValue = HtmlEncode($this->nmPessoaOri->CurrentValue);

            // por
            $this->por->setupEditAttributes();
            $this->por->EditCustomAttributes = "";
            if (!$this->por->Raw) {
                $this->por->CurrentValue = HtmlDecode($this->por->CurrentValue);
            }
            $this->por->EditValue = HtmlEncode($this->por->CurrentValue);

            // quando
            $this->quando->setupEditAttributes();
            $this->quando->EditCustomAttributes = "";
            $this->quando->EditValue = HtmlEncode(FormatDateTime($this->quando->CurrentValue, $this->quando->formatPattern()));

            // Edit refer script

            // idRevertido
            $this->idRevertido->LinkCustomAttributes = "";
            $this->idRevertido->HrefValue = "";

            // idSuperado
            $this->idSuperado->LinkCustomAttributes = "";
            $this->idSuperado->HrefValue = "";

            // idPessoa
            $this->idPessoa->LinkCustomAttributes = "";
            $this->idPessoa->HrefValue = "";

            // idPessoaOri
            $this->idPessoaOri->LinkCustomAttributes = "";
            $this->idPessoaOri->HrefValue = "";

            // nmPessoaOri
            $this->nmPessoaOri->LinkCustomAttributes = "";
            $this->nmPessoaOri->HrefValue = "";

            // por
            $this->por->LinkCustomAttributes = "";
            $this->por->HrefValue = "";

            // quando
            $this->quando->LinkCustomAttributes = "";
            $this->quando->HrefValue = "";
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
        if ($this->idRevertido->Required) {
            if (!$this->idRevertido->IsDetailKey && EmptyValue($this->idRevertido->FormValue)) {
                $this->idRevertido->addErrorMessage(str_replace("%s", $this->idRevertido->caption(), $this->idRevertido->RequiredErrorMessage));
            }
        }
        if ($this->idSuperado->Required) {
            if (!$this->idSuperado->IsDetailKey && EmptyValue($this->idSuperado->FormValue)) {
                $this->idSuperado->addErrorMessage(str_replace("%s", $this->idSuperado->caption(), $this->idSuperado->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->idSuperado->FormValue)) {
            $this->idSuperado->addErrorMessage($this->idSuperado->getErrorMessage(false));
        }
        if ($this->idPessoa->Required) {
            if (!$this->idPessoa->IsDetailKey && EmptyValue($this->idPessoa->FormValue)) {
                $this->idPessoa->addErrorMessage(str_replace("%s", $this->idPessoa->caption(), $this->idPessoa->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->idPessoa->FormValue)) {
            $this->idPessoa->addErrorMessage($this->idPessoa->getErrorMessage(false));
        }
        if ($this->idPessoaOri->Required) {
            if (!$this->idPessoaOri->IsDetailKey && EmptyValue($this->idPessoaOri->FormValue)) {
                $this->idPessoaOri->addErrorMessage(str_replace("%s", $this->idPessoaOri->caption(), $this->idPessoaOri->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->idPessoaOri->FormValue)) {
            $this->idPessoaOri->addErrorMessage($this->idPessoaOri->getErrorMessage(false));
        }
        if ($this->nmPessoaOri->Required) {
            if (!$this->nmPessoaOri->IsDetailKey && EmptyValue($this->nmPessoaOri->FormValue)) {
                $this->nmPessoaOri->addErrorMessage(str_replace("%s", $this->nmPessoaOri->caption(), $this->nmPessoaOri->RequiredErrorMessage));
            }
        }
        if ($this->por->Required) {
            if (!$this->por->IsDetailKey && EmptyValue($this->por->FormValue)) {
                $this->por->addErrorMessage(str_replace("%s", $this->por->caption(), $this->por->RequiredErrorMessage));
            }
        }
        if ($this->quando->Required) {
            if (!$this->quando->IsDetailKey && EmptyValue($this->quando->FormValue)) {
                $this->quando->addErrorMessage(str_replace("%s", $this->quando->caption(), $this->quando->RequiredErrorMessage));
            }
        }
        if (!CheckDate($this->quando->FormValue, $this->quando->formatPattern())) {
            $this->quando->addErrorMessage($this->quando->getErrorMessage(false));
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

        // idSuperado
        $this->idSuperado->setDbValueDef($rsnew, $this->idSuperado->CurrentValue, 0, $this->idSuperado->ReadOnly);

        // idPessoa
        $this->idPessoa->setDbValueDef($rsnew, $this->idPessoa->CurrentValue, 0, $this->idPessoa->ReadOnly);

        // idPessoaOri
        $this->idPessoaOri->setDbValueDef($rsnew, $this->idPessoaOri->CurrentValue, null, $this->idPessoaOri->ReadOnly);

        // nmPessoaOri
        $this->nmPessoaOri->setDbValueDef($rsnew, $this->nmPessoaOri->CurrentValue, "", $this->nmPessoaOri->ReadOnly);

        // por
        $this->por->setDbValueDef($rsnew, $this->por->CurrentValue, "", $this->por->ReadOnly);

        // quando
        $this->quando->setDbValueDef($rsnew, UnFormatDateTime($this->quando->CurrentValue, $this->quando->formatPattern()), null, $this->quando->ReadOnly);

        // Update current values
        $this->setCurrentValues($rsnew);

        // Call Row Updating event
        $updateRow = $this->rowUpdating($rsold, $rsnew);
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

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ppesuperadorevertidolist"), "", $this->TableVar, true);
        $pageId = "edit";
        $Breadcrumb->add("edit", $pageId, $url);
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

    // Form Custom Validate event
    public function formCustomValidate(&$customError)
    {
        // Return error message in $customError
        return true;
    }
}
