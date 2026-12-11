<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PBeBeneficioEdit extends PBeBeneficio
{
    use MessagesTrait;

    // Page ID
    public $PageID = "edit";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_be_beneficio';

    // Page object name
    public $PageObjName = "PBeBeneficioEdit";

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

        // Table object (p_be_beneficio)
        if (!isset($GLOBALS["p_be_beneficio"]) || get_class($GLOBALS["p_be_beneficio"]) == PROJECT_NAMESPACE . "p_be_beneficio") {
            $GLOBALS["p_be_beneficio"] = &$this;
        }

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

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $row = ["url" => GetUrl($url), "modal" => "1"];
                $pageName = GetPageName($url);
                if ($pageName != $this->getListUrl()) { // Not List page
                    $row["caption"] = $this->getModalCaption($pageName);
                    if ($pageName == "pbebeneficioview") {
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
        $this->idGeral->setVisibility();
        $this->ano->setVisibility();
        $this->seqAno->setVisibility();
        $this->IDnumeroAta->setVisibility();
        $this->pagProcesso->setVisibility();
        $this->IDnumeroProcesso->setVisibility();
        $this->IDnumeroProcessoPai->setVisibility();
        $this->IDcomissao->setVisibility();
        $this->IDsetor->setVisibility();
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
        $this->infoComplementar->setVisibility();
        $this->provenienciaAta->setVisibility();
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
            if (($keyValue = Get("idGeral") ?? Key(0) ?? Route(2)) !== null) {
                $this->idGeral->setQueryStringValue($keyValue);
                $this->idGeral->setOldValue($this->idGeral->QueryStringValue);
            } elseif (Post("idGeral") !== null) {
                $this->idGeral->setFormValue(Post("idGeral"));
                $this->idGeral->setOldValue($this->idGeral->FormValue);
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
                if (($keyValue = Get("idGeral") ?? Route("idGeral")) !== null) {
                    $this->idGeral->setQueryStringValue($keyValue);
                    $loadByQuery = true;
                } else {
                    $this->idGeral->CurrentValue = null;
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
                        $this->terminate("pbebeneficiolist"); // No matching record, return to list
                        return;
                    }
                break;
            case "update": // Update
                $returnUrl = $this->getReturnUrl();
                if (GetPageName($returnUrl) == "pbebeneficiolist") {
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

        // Check field name 'idGeral' first before field var 'x_idGeral'
        $val = $CurrentForm->hasValue("idGeral") ? $CurrentForm->getValue("idGeral") : $CurrentForm->getValue("x_idGeral");
        if (!$this->idGeral->IsDetailKey) {
            $this->idGeral->setFormValue($val);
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

        // Check field name 'seqAno' first before field var 'x_seqAno'
        $val = $CurrentForm->hasValue("seqAno") ? $CurrentForm->getValue("seqAno") : $CurrentForm->getValue("x_seqAno");
        if (!$this->seqAno->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->seqAno->Visible = false; // Disable update for API request
            } else {
                $this->seqAno->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDnumeroAta' first before field var 'x_IDnumeroAta'
        $val = $CurrentForm->hasValue("IDnumeroAta") ? $CurrentForm->getValue("IDnumeroAta") : $CurrentForm->getValue("x_IDnumeroAta");
        if (!$this->IDnumeroAta->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnumeroAta->Visible = false; // Disable update for API request
            } else {
                $this->IDnumeroAta->setFormValue($val);
            }
        }

        // Check field name 'pagProcesso' first before field var 'x_pagProcesso'
        $val = $CurrentForm->hasValue("pagProcesso") ? $CurrentForm->getValue("pagProcesso") : $CurrentForm->getValue("x_pagProcesso");
        if (!$this->pagProcesso->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->pagProcesso->Visible = false; // Disable update for API request
            } else {
                $this->pagProcesso->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDnumeroProcesso' first before field var 'x_IDnumeroProcesso'
        $val = $CurrentForm->hasValue("IDnumeroProcesso") ? $CurrentForm->getValue("IDnumeroProcesso") : $CurrentForm->getValue("x_IDnumeroProcesso");
        if (!$this->IDnumeroProcesso->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnumeroProcesso->Visible = false; // Disable update for API request
            } else {
                $this->IDnumeroProcesso->setFormValue($val);
            }
        }

        // Check field name 'IDnumeroProcessoPai' first before field var 'x_IDnumeroProcessoPai'
        $val = $CurrentForm->hasValue("IDnumeroProcessoPai") ? $CurrentForm->getValue("IDnumeroProcessoPai") : $CurrentForm->getValue("x_IDnumeroProcessoPai");
        if (!$this->IDnumeroProcessoPai->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnumeroProcessoPai->Visible = false; // Disable update for API request
            } else {
                $this->IDnumeroProcessoPai->setFormValue($val, true, $validate);
            }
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

        // Check field name 'IDsetor' first before field var 'x_IDsetor'
        $val = $CurrentForm->hasValue("IDsetor") ? $CurrentForm->getValue("IDsetor") : $CurrentForm->getValue("x_IDsetor");
        if (!$this->IDsetor->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDsetor->Visible = false; // Disable update for API request
            } else {
                $this->IDsetor->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDnomeBenefPF' first before field var 'x_IDnomeBenefPF'
        $val = $CurrentForm->hasValue("IDnomeBenefPF") ? $CurrentForm->getValue("IDnomeBenefPF") : $CurrentForm->getValue("x_IDnomeBenefPF");
        if (!$this->IDnomeBenefPF->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnomeBenefPF->Visible = false; // Disable update for API request
            } else {
                $this->IDnomeBenefPF->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDinstit_VinculPF' first before field var 'x_IDinstit_VinculPF'
        $val = $CurrentForm->hasValue("IDinstit_VinculPF") ? $CurrentForm->getValue("IDinstit_VinculPF") : $CurrentForm->getValue("x_IDinstit_VinculPF");
        if (!$this->IDinstit_VinculPF->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_VinculPF->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_VinculPF->setFormValue($val, true, $validate);
            }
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

        // Check field name 'IDinstit_BenefPJ' first before field var 'x_IDinstit_BenefPJ'
        $val = $CurrentForm->hasValue("IDinstit_BenefPJ") ? $CurrentForm->getValue("IDinstit_BenefPJ") : $CurrentForm->getValue("x_IDinstit_BenefPJ");
        if (!$this->IDinstit_BenefPJ->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_BenefPJ->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_BenefPJ->setFormValue($val);
            }
        }

        // Check field name 'IDlocaliz_Instit_BenefPJ' first before field var 'x_IDlocaliz_Instit_BenefPJ'
        $val = $CurrentForm->hasValue("IDlocaliz_Instit_BenefPJ") ? $CurrentForm->getValue("IDlocaliz_Instit_BenefPJ") : $CurrentForm->getValue("x_IDlocaliz_Instit_BenefPJ");
        if (!$this->IDlocaliz_Instit_BenefPJ->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDlocaliz_Instit_BenefPJ->Visible = false; // Disable update for API request
            } else {
                $this->IDlocaliz_Instit_BenefPJ->setFormValue($val);
            }
        }

        // Check field name 'IDnomeSolic' first before field var 'x_IDnomeSolic'
        $val = $CurrentForm->hasValue("IDnomeSolic") ? $CurrentForm->getValue("IDnomeSolic") : $CurrentForm->getValue("x_IDnomeSolic");
        if (!$this->IDnomeSolic->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnomeSolic->Visible = false; // Disable update for API request
            } else {
                $this->IDnomeSolic->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDinstit_VinculSolic' first before field var 'x_IDinstit_VinculSolic'
        $val = $CurrentForm->hasValue("IDinstit_VinculSolic") ? $CurrentForm->getValue("IDinstit_VinculSolic") : $CurrentForm->getValue("x_IDinstit_VinculSolic");
        if (!$this->IDinstit_VinculSolic->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_VinculSolic->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_VinculSolic->setFormValue($val);
            }
        }

        // Check field name 'IDlocaliz_InstitVinculSolic' first before field var 'x_IDlocaliz_InstitVinculSolic'
        $val = $CurrentForm->hasValue("IDlocaliz_InstitVinculSolic") ? $CurrentForm->getValue("IDlocaliz_InstitVinculSolic") : $CurrentForm->getValue("x_IDlocaliz_InstitVinculSolic");
        if (!$this->IDlocaliz_InstitVinculSolic->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDlocaliz_InstitVinculSolic->Visible = false; // Disable update for API request
            } else {
                $this->IDlocaliz_InstitVinculSolic->setFormValue($val);
            }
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

        // Check field name 'benefDeliberacaoDescricao' first before field var 'x_benefDeliberacaoDescricao'
        $val = $CurrentForm->hasValue("benefDeliberacaoDescricao") ? $CurrentForm->getValue("benefDeliberacaoDescricao") : $CurrentForm->getValue("x_benefDeliberacaoDescricao");
        if (!$this->benefDeliberacaoDescricao->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefDeliberacaoDescricao->Visible = false; // Disable update for API request
            } else {
                $this->benefDeliberacaoDescricao->setFormValue($val);
            }
        }

        // Check field name 'infoComplementar' first before field var 'x_infoComplementar'
        $val = $CurrentForm->hasValue("infoComplementar") ? $CurrentForm->getValue("infoComplementar") : $CurrentForm->getValue("x_infoComplementar");
        if (!$this->infoComplementar->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->infoComplementar->Visible = false; // Disable update for API request
            } else {
                $this->infoComplementar->setFormValue($val);
            }
        }

        // Check field name 'provenienciaAta' first before field var 'x_provenienciaAta'
        $val = $CurrentForm->hasValue("provenienciaAta") ? $CurrentForm->getValue("provenienciaAta") : $CurrentForm->getValue("x_provenienciaAta");
        if (!$this->provenienciaAta->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->provenienciaAta->Visible = false; // Disable update for API request
            } else {
                $this->provenienciaAta->setFormValue($val);
            }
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

        // Check field name 'IDbenefBolsaCategoria' first before field var 'x_IDbenefBolsaCategoria'
        $val = $CurrentForm->hasValue("IDbenefBolsaCategoria") ? $CurrentForm->getValue("IDbenefBolsaCategoria") : $CurrentForm->getValue("x_IDbenefBolsaCategoria");
        if (!$this->IDbenefBolsaCategoria->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefBolsaCategoria->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefBolsaCategoria->setFormValue($val);
            }
        }

        // Check field name 'IDbenefBolsaNivel' first before field var 'x_IDbenefBolsaNivel'
        $val = $CurrentForm->hasValue("IDbenefBolsaNivel") ? $CurrentForm->getValue("IDbenefBolsaNivel") : $CurrentForm->getValue("x_IDbenefBolsaNivel");
        if (!$this->IDbenefBolsaNivel->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefBolsaNivel->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefBolsaNivel->setFormValue($val);
            }
        }

        // Check field name 'IDbenefAuxilioCategoria' first before field var 'x_IDbenefAuxilioCategoria'
        $val = $CurrentForm->hasValue("IDbenefAuxilioCategoria") ? $CurrentForm->getValue("IDbenefAuxilioCategoria") : $CurrentForm->getValue("x_IDbenefAuxilioCategoria");
        if (!$this->IDbenefAuxilioCategoria->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefAuxilioCategoria->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefAuxilioCategoria->setFormValue($val);
            }
        }

        // Check field name 'benefAuxilioNomeEvento' first before field var 'x_benefAuxilioNomeEvento'
        $val = $CurrentForm->hasValue("benefAuxilioNomeEvento") ? $CurrentForm->getValue("benefAuxilioNomeEvento") : $CurrentForm->getValue("x_benefAuxilioNomeEvento");
        if (!$this->benefAuxilioNomeEvento->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefAuxilioNomeEvento->Visible = false; // Disable update for API request
            } else {
                $this->benefAuxilioNomeEvento->setFormValue($val);
            }
        }

        // Check field name 'benefQuantidade' first before field var 'x_benefQuantidade'
        $val = $CurrentForm->hasValue("benefQuantidade") ? $CurrentForm->getValue("benefQuantidade") : $CurrentForm->getValue("x_benefQuantidade");
        if (!$this->benefQuantidade->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefQuantidade->Visible = false; // Disable update for API request
            } else {
                $this->benefQuantidade->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'benefValorMensal' first before field var 'x_benefValorMensal'
        $val = $CurrentForm->hasValue("benefValorMensal") ? $CurrentForm->getValue("benefValorMensal") : $CurrentForm->getValue("x_benefValorMensal");
        if (!$this->benefValorMensal->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefValorMensal->Visible = false; // Disable update for API request
            } else {
                $this->benefValorMensal->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'benefComplMensal' first before field var 'x_benefComplMensal'
        $val = $CurrentForm->hasValue("benefComplMensal") ? $CurrentForm->getValue("benefComplMensal") : $CurrentForm->getValue("x_benefComplMensal");
        if (!$this->benefComplMensal->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefComplMensal->Visible = false; // Disable update for API request
            } else {
                $this->benefComplMensal->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'benefDuracao' first before field var 'x_benefDuracao'
        $val = $CurrentForm->hasValue("benefDuracao") ? $CurrentForm->getValue("benefDuracao") : $CurrentForm->getValue("x_benefDuracao");
        if (!$this->benefDuracao->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefDuracao->Visible = false; // Disable update for API request
            } else {
                $this->benefDuracao->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDbenefBolsaMoeda' first before field var 'x_IDbenefBolsaMoeda'
        $val = $CurrentForm->hasValue("IDbenefBolsaMoeda") ? $CurrentForm->getValue("IDbenefBolsaMoeda") : $CurrentForm->getValue("x_IDbenefBolsaMoeda");
        if (!$this->IDbenefBolsaMoeda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefBolsaMoeda->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefBolsaMoeda->setFormValue($val);
            }
        }

        // Check field name 'benefBolsaMontante' first before field var 'x_benefBolsaMontante'
        $val = $CurrentForm->hasValue("benefBolsaMontante") ? $CurrentForm->getValue("benefBolsaMontante") : $CurrentForm->getValue("x_benefBolsaMontante");
        if (!$this->benefBolsaMontante->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefBolsaMontante->Visible = false; // Disable update for API request
            } else {
                $this->benefBolsaMontante->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDbenefAuxilioMoeda' first before field var 'x_IDbenefAuxilioMoeda'
        $val = $CurrentForm->hasValue("IDbenefAuxilioMoeda") ? $CurrentForm->getValue("IDbenefAuxilioMoeda") : $CurrentForm->getValue("x_IDbenefAuxilioMoeda");
        if (!$this->IDbenefAuxilioMoeda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefAuxilioMoeda->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefAuxilioMoeda->setFormValue($val);
            }
        }

        // Check field name 'benefAuxilioMontante' first before field var 'x_benefAuxilioMontante'
        $val = $CurrentForm->hasValue("benefAuxilioMontante") ? $CurrentForm->getValue("benefAuxilioMontante") : $CurrentForm->getValue("x_benefAuxilioMontante");
        if (!$this->benefAuxilioMontante->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefAuxilioMontante->Visible = false; // Disable update for API request
            } else {
                $this->benefAuxilioMontante->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDnomeOrient' first before field var 'x_IDnomeOrient'
        $val = $CurrentForm->hasValue("IDnomeOrient") ? $CurrentForm->getValue("IDnomeOrient") : $CurrentForm->getValue("x_IDnomeOrient");
        if (!$this->IDnomeOrient->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDnomeOrient->Visible = false; // Disable update for API request
            } else {
                $this->IDnomeOrient->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDinstit_VinculOrient' first before field var 'x_IDinstit_VinculOrient'
        $val = $CurrentForm->hasValue("IDinstit_VinculOrient") ? $CurrentForm->getValue("IDinstit_VinculOrient") : $CurrentForm->getValue("x_IDinstit_VinculOrient");
        if (!$this->IDinstit_VinculOrient->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_VinculOrient->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_VinculOrient->setFormValue($val);
            }
        }

        // Check field name 'IDlocaliz_InstitVinculOrient' first before field var 'x_IDlocaliz_InstitVinculOrient'
        $val = $CurrentForm->hasValue("IDlocaliz_InstitVinculOrient") ? $CurrentForm->getValue("IDlocaliz_InstitVinculOrient") : $CurrentForm->getValue("x_IDlocaliz_InstitVinculOrient");
        if (!$this->IDlocaliz_InstitVinculOrient->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDlocaliz_InstitVinculOrient->Visible = false; // Disable update for API request
            } else {
                $this->IDlocaliz_InstitVinculOrient->setFormValue($val);
            }
        }

        // Check field name 'IDbenefViagemOrigem' first before field var 'x_IDbenefViagemOrigem'
        $val = $CurrentForm->hasValue("IDbenefViagemOrigem") ? $CurrentForm->getValue("IDbenefViagemOrigem") : $CurrentForm->getValue("x_IDbenefViagemOrigem");
        if (!$this->IDbenefViagemOrigem->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefViagemOrigem->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefViagemOrigem->setFormValue($val);
            }
        }

        // Check field name 'IDbenefViagemDestino' first before field var 'x_IDbenefViagemDestino'
        $val = $CurrentForm->hasValue("IDbenefViagemDestino") ? $CurrentForm->getValue("IDbenefViagemDestino") : $CurrentForm->getValue("x_IDbenefViagemDestino");
        if (!$this->IDbenefViagemDestino->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefViagemDestino->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefViagemDestino->setFormValue($val);
            }
        }

        // Check field name 'IDbenefViagemTipoTrecho' first before field var 'x_IDbenefViagemTipoTrecho'
        $val = $CurrentForm->hasValue("IDbenefViagemTipoTrecho") ? $CurrentForm->getValue("IDbenefViagemTipoTrecho") : $CurrentForm->getValue("x_IDbenefViagemTipoTrecho");
        if (!$this->IDbenefViagemTipoTrecho->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefViagemTipoTrecho->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefViagemTipoTrecho->setFormValue($val);
            }
        }

        // Check field name 'IDbenefViagemPassagemMoeda' first before field var 'x_IDbenefViagemPassagemMoeda'
        $val = $CurrentForm->hasValue("IDbenefViagemPassagemMoeda") ? $CurrentForm->getValue("IDbenefViagemPassagemMoeda") : $CurrentForm->getValue("x_IDbenefViagemPassagemMoeda");
        if (!$this->IDbenefViagemPassagemMoeda->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDbenefViagemPassagemMoeda->Visible = false; // Disable update for API request
            } else {
                $this->IDbenefViagemPassagemMoeda->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'benefViagemPassagemValor' first before field var 'x_benefViagemPassagemValor'
        $val = $CurrentForm->hasValue("benefViagemPassagemValor") ? $CurrentForm->getValue("benefViagemPassagemValor") : $CurrentForm->getValue("x_benefViagemPassagemValor");
        if (!$this->benefViagemPassagemValor->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->benefViagemPassagemValor->Visible = false; // Disable update for API request
            } else {
                $this->benefViagemPassagemValor->setFormValue($val, true, $validate);
            }
        }

        // Check field name 'IDinstit_Visitada' first before field var 'x_IDinstit_Visitada'
        $val = $CurrentForm->hasValue("IDinstit_Visitada") ? $CurrentForm->getValue("IDinstit_Visitada") : $CurrentForm->getValue("x_IDinstit_Visitada");
        if (!$this->IDinstit_Visitada->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_Visitada->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_Visitada->setFormValue($val);
            }
        }

        // Check field name 'IDinstitVisitada_local' first before field var 'x_IDinstitVisitada_local'
        $val = $CurrentForm->hasValue("IDinstitVisitada_local") ? $CurrentForm->getValue("IDinstitVisitada_local") : $CurrentForm->getValue("x_IDinstitVisitada_local");
        if (!$this->IDinstitVisitada_local->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstitVisitada_local->Visible = false; // Disable update for API request
            } else {
                $this->IDinstitVisitada_local->setFormValue($val);
            }
        }

        // Check field name 'IDinstit_Ministrante' first before field var 'x_IDinstit_Ministrante'
        $val = $CurrentForm->hasValue("IDinstit_Ministrante") ? $CurrentForm->getValue("IDinstit_Ministrante") : $CurrentForm->getValue("x_IDinstit_Ministrante");
        if (!$this->IDinstit_Ministrante->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstit_Ministrante->Visible = false; // Disable update for API request
            } else {
                $this->IDinstit_Ministrante->setFormValue($val);
            }
        }

        // Check field name 'IDinstitMinistrante_local' first before field var 'x_IDinstitMinistrante_local'
        $val = $CurrentForm->hasValue("IDinstitMinistrante_local") ? $CurrentForm->getValue("IDinstitMinistrante_local") : $CurrentForm->getValue("x_IDinstitMinistrante_local");
        if (!$this->IDinstitMinistrante_local->IsDetailKey) {
            if (IsApi() && $val === null) {
                $this->IDinstitMinistrante_local->Visible = false; // Disable update for API request
            } else {
                $this->IDinstitMinistrante_local->setFormValue($val);
            }
        }
    }

    // Restore form values
    public function restoreFormValues()
    {
        global $CurrentForm;
        $this->idGeral->CurrentValue = $this->idGeral->FormValue;
        $this->ano->CurrentValue = $this->ano->FormValue;
        $this->seqAno->CurrentValue = $this->seqAno->FormValue;
        $this->IDnumeroAta->CurrentValue = $this->IDnumeroAta->FormValue;
        $this->pagProcesso->CurrentValue = $this->pagProcesso->FormValue;
        $this->IDnumeroProcesso->CurrentValue = $this->IDnumeroProcesso->FormValue;
        $this->IDnumeroProcessoPai->CurrentValue = $this->IDnumeroProcessoPai->FormValue;
        $this->IDcomissao->CurrentValue = $this->IDcomissao->FormValue;
        $this->IDsetor->CurrentValue = $this->IDsetor->FormValue;
        $this->IDnomeBenefPF->CurrentValue = $this->IDnomeBenefPF->FormValue;
        $this->IDinstit_VinculPF->CurrentValue = $this->IDinstit_VinculPF->FormValue;
        $this->IDlocaliz_InstitVinculPF->CurrentValue = $this->IDlocaliz_InstitVinculPF->FormValue;
        $this->IDinstit_BenefPJ->CurrentValue = $this->IDinstit_BenefPJ->FormValue;
        $this->IDlocaliz_Instit_BenefPJ->CurrentValue = $this->IDlocaliz_Instit_BenefPJ->FormValue;
        $this->IDnomeSolic->CurrentValue = $this->IDnomeSolic->FormValue;
        $this->IDinstit_VinculSolic->CurrentValue = $this->IDinstit_VinculSolic->FormValue;
        $this->IDlocaliz_InstitVinculSolic->CurrentValue = $this->IDlocaliz_InstitVinculSolic->FormValue;
        $this->IDbenefDeliberacaoTipo->CurrentValue = $this->IDbenefDeliberacaoTipo->FormValue;
        $this->benefDeliberacaoDescricao->CurrentValue = $this->benefDeliberacaoDescricao->FormValue;
        $this->IDbenefTipo->CurrentValue = $this->IDbenefTipo->FormValue;
        $this->infoComplementar->CurrentValue = $this->infoComplementar->FormValue;
        $this->provenienciaAta->CurrentValue = $this->provenienciaAta->FormValue;
        $this->IDbenefBolsaCategoria->CurrentValue = $this->IDbenefBolsaCategoria->FormValue;
        $this->IDbenefBolsaNivel->CurrentValue = $this->IDbenefBolsaNivel->FormValue;
        $this->IDbenefAuxilioCategoria->CurrentValue = $this->IDbenefAuxilioCategoria->FormValue;
        $this->benefAuxilioNomeEvento->CurrentValue = $this->benefAuxilioNomeEvento->FormValue;
        $this->benefQuantidade->CurrentValue = $this->benefQuantidade->FormValue;
        $this->benefValorMensal->CurrentValue = $this->benefValorMensal->FormValue;
        $this->benefComplMensal->CurrentValue = $this->benefComplMensal->FormValue;
        $this->benefDuracao->CurrentValue = $this->benefDuracao->FormValue;
        $this->IDbenefBolsaMoeda->CurrentValue = $this->IDbenefBolsaMoeda->FormValue;
        $this->benefBolsaMontante->CurrentValue = $this->benefBolsaMontante->FormValue;
        $this->IDbenefAuxilioMoeda->CurrentValue = $this->IDbenefAuxilioMoeda->FormValue;
        $this->benefAuxilioMontante->CurrentValue = $this->benefAuxilioMontante->FormValue;
        $this->IDnomeOrient->CurrentValue = $this->IDnomeOrient->FormValue;
        $this->IDinstit_VinculOrient->CurrentValue = $this->IDinstit_VinculOrient->FormValue;
        $this->IDlocaliz_InstitVinculOrient->CurrentValue = $this->IDlocaliz_InstitVinculOrient->FormValue;
        $this->IDbenefViagemOrigem->CurrentValue = $this->IDbenefViagemOrigem->FormValue;
        $this->IDbenefViagemDestino->CurrentValue = $this->IDbenefViagemDestino->FormValue;
        $this->IDbenefViagemTipoTrecho->CurrentValue = $this->IDbenefViagemTipoTrecho->FormValue;
        $this->IDbenefViagemPassagemMoeda->CurrentValue = $this->IDbenefViagemPassagemMoeda->FormValue;
        $this->benefViagemPassagemValor->CurrentValue = $this->benefViagemPassagemValor->FormValue;
        $this->IDinstit_Visitada->CurrentValue = $this->IDinstit_Visitada->FormValue;
        $this->IDinstitVisitada_local->CurrentValue = $this->IDinstitVisitada_local->FormValue;
        $this->IDinstit_Ministrante->CurrentValue = $this->IDinstit_Ministrante->FormValue;
        $this->IDinstitMinistrante_local->CurrentValue = $this->IDinstitMinistrante_local->FormValue;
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
        $this->infoComplementar->setDbValue($row['infoComplementar']);
        $this->provenienciaAta->setDbValue($row['provenienciaAta']);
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
        $row['infoComplementar'] = $this->infoComplementar->DefaultValue;
        $row['provenienciaAta'] = $this->provenienciaAta->DefaultValue;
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

        // Call Row_Rendering event
        $this->rowRendering();

        // Common render codes for all row types

        // idGeral
        $this->idGeral->RowCssClass = "row";

        // ano
        $this->ano->RowCssClass = "row";

        // seqAno
        $this->seqAno->RowCssClass = "row";

        // IDnumeroAta
        $this->IDnumeroAta->RowCssClass = "row";

        // pagProcesso
        $this->pagProcesso->RowCssClass = "row";

        // IDnumeroProcesso
        $this->IDnumeroProcesso->RowCssClass = "row";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->RowCssClass = "row";

        // IDcomissao
        $this->IDcomissao->RowCssClass = "row";

        // IDsetor
        $this->IDsetor->RowCssClass = "row";

        // IDnomeBenefPF
        $this->IDnomeBenefPF->RowCssClass = "row";

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF->RowCssClass = "row";

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->RowCssClass = "row";

        // IDinstit_BenefPJ
        $this->IDinstit_BenefPJ->RowCssClass = "row";

        // IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ->RowCssClass = "row";

        // IDnomeSolic
        $this->IDnomeSolic->RowCssClass = "row";

        // IDinstit_VinculSolic
        $this->IDinstit_VinculSolic->RowCssClass = "row";

        // IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic->RowCssClass = "row";

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->RowCssClass = "row";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->RowCssClass = "row";

        // IDbenefTipo
        $this->IDbenefTipo->RowCssClass = "row";

        // infoComplementar
        $this->infoComplementar->RowCssClass = "row";

        // provenienciaAta
        $this->provenienciaAta->RowCssClass = "row";

        // IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria->RowCssClass = "row";

        // IDbenefBolsaNivel
        $this->IDbenefBolsaNivel->RowCssClass = "row";

        // IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria->RowCssClass = "row";

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento->RowCssClass = "row";

        // benefQuantidade
        $this->benefQuantidade->RowCssClass = "row";

        // benefValorMensal
        $this->benefValorMensal->RowCssClass = "row";

        // benefComplMensal
        $this->benefComplMensal->RowCssClass = "row";

        // benefDuracao
        $this->benefDuracao->RowCssClass = "row";

        // IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda->RowCssClass = "row";

        // benefBolsaMontante
        $this->benefBolsaMontante->RowCssClass = "row";

        // IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda->RowCssClass = "row";

        // benefAuxilioMontante
        $this->benefAuxilioMontante->RowCssClass = "row";

        // IDnomeOrient
        $this->IDnomeOrient->RowCssClass = "row";

        // IDinstit_VinculOrient
        $this->IDinstit_VinculOrient->RowCssClass = "row";

        // IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient->RowCssClass = "row";

        // IDbenefViagemOrigem
        $this->IDbenefViagemOrigem->RowCssClass = "row";

        // IDbenefViagemDestino
        $this->IDbenefViagemDestino->RowCssClass = "row";

        // IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho->RowCssClass = "row";

        // IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda->RowCssClass = "row";

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->RowCssClass = "row";

        // IDinstit_Visitada
        $this->IDinstit_Visitada->RowCssClass = "row";

        // IDinstitVisitada_local
        $this->IDinstitVisitada_local->RowCssClass = "row";

        // IDinstit_Ministrante
        $this->IDinstit_Ministrante->RowCssClass = "row";

        // IDinstitMinistrante_local
        $this->IDinstitMinistrante_local->RowCssClass = "row";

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

            // IDsetor
            $this->IDsetor->ViewValue = $this->IDsetor->CurrentValue;
            $this->IDsetor->ViewValue = FormatNumber($this->IDsetor->ViewValue, $this->IDsetor->formatPattern());
            $this->IDsetor->ViewCustomAttributes = "";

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

            // infoComplementar
            $this->infoComplementar->ViewValue = $this->infoComplementar->CurrentValue;
            $this->infoComplementar->ViewCustomAttributes = "";

            // provenienciaAta
            $this->provenienciaAta->ViewValue = $this->provenienciaAta->CurrentValue;
            $this->provenienciaAta->ViewCustomAttributes = "";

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

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";

            // seqAno
            $this->seqAno->LinkCustomAttributes = "";
            $this->seqAno->HrefValue = "";

            // IDnumeroAta
            $this->IDnumeroAta->LinkCustomAttributes = "";
            $this->IDnumeroAta->HrefValue = "";

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
            $this->IDnumeroProcessoPai->HrefValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";

            // IDsetor
            $this->IDsetor->LinkCustomAttributes = "";
            $this->IDsetor->HrefValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->LinkCustomAttributes = "";
            $this->IDinstit_VinculPF->HrefValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->LinkCustomAttributes = "";
            $this->IDinstit_BenefPJ->HrefValue = "";

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->LinkCustomAttributes = "";
            $this->IDlocaliz_Instit_BenefPJ->HrefValue = "";

            // IDnomeSolic
            $this->IDnomeSolic->LinkCustomAttributes = "";
            $this->IDnomeSolic->HrefValue = "";

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->LinkCustomAttributes = "";
            $this->IDinstit_VinculSolic->HrefValue = "";

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculSolic->HrefValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";

            // infoComplementar
            $this->infoComplementar->LinkCustomAttributes = "";
            $this->infoComplementar->HrefValue = "";

            // provenienciaAta
            $this->provenienciaAta->LinkCustomAttributes = "";
            $this->provenienciaAta->HrefValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->LinkCustomAttributes = "";
            $this->IDbenefBolsaCategoria->HrefValue = "";

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->LinkCustomAttributes = "";
            $this->IDbenefBolsaNivel->HrefValue = "";

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->LinkCustomAttributes = "";
            $this->IDbenefAuxilioCategoria->HrefValue = "";

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->LinkCustomAttributes = "";
            $this->benefAuxilioNomeEvento->HrefValue = "";

            // benefQuantidade
            $this->benefQuantidade->LinkCustomAttributes = "";
            $this->benefQuantidade->HrefValue = "";

            // benefValorMensal
            $this->benefValorMensal->LinkCustomAttributes = "";
            $this->benefValorMensal->HrefValue = "";

            // benefComplMensal
            $this->benefComplMensal->LinkCustomAttributes = "";
            $this->benefComplMensal->HrefValue = "";

            // benefDuracao
            $this->benefDuracao->LinkCustomAttributes = "";
            $this->benefDuracao->HrefValue = "";

            // IDbenefBolsaMoeda
            $this->IDbenefBolsaMoeda->LinkCustomAttributes = "";
            $this->IDbenefBolsaMoeda->HrefValue = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->LinkCustomAttributes = "";
            $this->IDbenefAuxilioMoeda->HrefValue = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";

            // IDnomeOrient
            $this->IDnomeOrient->LinkCustomAttributes = "";
            $this->IDnomeOrient->HrefValue = "";

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->LinkCustomAttributes = "";
            $this->IDinstit_VinculOrient->HrefValue = "";

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculOrient->HrefValue = "";

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->LinkCustomAttributes = "";
            $this->IDbenefViagemOrigem->HrefValue = "";

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->LinkCustomAttributes = "";
            $this->IDbenefViagemDestino->HrefValue = "";

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->IDbenefViagemTipoTrecho->HrefValue = "";

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->IDbenefViagemPassagemMoeda->HrefValue = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";

            // IDinstit_Visitada
            $this->IDinstit_Visitada->LinkCustomAttributes = "";
            $this->IDinstit_Visitada->HrefValue = "";

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->LinkCustomAttributes = "";
            $this->IDinstitVisitada_local->HrefValue = "";

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->LinkCustomAttributes = "";
            $this->IDinstit_Ministrante->HrefValue = "";

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->LinkCustomAttributes = "";
            $this->IDinstitMinistrante_local->HrefValue = "";
        } elseif ($this->RowType == ROWTYPE_EDIT) {
            // idGeral
            $this->idGeral->setupEditAttributes();
            $this->idGeral->EditCustomAttributes = "";
            $this->idGeral->EditValue = $this->idGeral->CurrentValue;
            $this->idGeral->ViewCustomAttributes = "";

            // ano
            $this->ano->setupEditAttributes();
            $this->ano->EditCustomAttributes = "";
            $this->ano->EditValue = HtmlEncode($this->ano->CurrentValue);
            if (strval($this->ano->EditValue) != "" && is_numeric($this->ano->EditValue)) {
                $this->ano->EditValue = FormatNumber($this->ano->EditValue, null);
            }

            // seqAno
            $this->seqAno->setupEditAttributes();
            $this->seqAno->EditCustomAttributes = "";
            $this->seqAno->EditValue = HtmlEncode($this->seqAno->CurrentValue);
            if (strval($this->seqAno->EditValue) != "" && is_numeric($this->seqAno->EditValue)) {
                $this->seqAno->EditValue = FormatNumber($this->seqAno->EditValue, null);
            }

            // IDnumeroAta
            $this->IDnumeroAta->setupEditAttributes();
            $this->IDnumeroAta->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroAta->CurrentValue));
            if ($curVal != "") {
                $this->IDnumeroAta->ViewValue = $this->IDnumeroAta->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroAta->ViewValue = $this->IDnumeroAta->Lookup !== null && is_array($this->IDnumeroAta->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroAta->ViewValue !== null) { // Load from cache
                $this->IDnumeroAta->EditValue = array_values($this->IDnumeroAta->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroAta`" . SearchString("=", $this->IDnumeroAta->CurrentValue, DATATYPE_NUMBER, "");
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
            $this->pagProcesso->EditValue = HtmlEncode($this->pagProcesso->CurrentValue);
            if (strval($this->pagProcesso->EditValue) != "" && is_numeric($this->pagProcesso->EditValue)) {
                $this->pagProcesso->EditValue = FormatNumber($this->pagProcesso->EditValue, null);
            }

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

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->setupEditAttributes();
            $this->IDnumeroProcessoPai->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDnumeroProcessoPai->CurrentValue));
            if ($curVal != "") {
                $this->IDnumeroProcessoPai->ViewValue = $this->IDnumeroProcessoPai->lookupCacheOption($curVal);
            } else {
                $this->IDnumeroProcessoPai->ViewValue = $this->IDnumeroProcessoPai->Lookup !== null && is_array($this->IDnumeroProcessoPai->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDnumeroProcessoPai->ViewValue !== null) { // Load from cache
                $this->IDnumeroProcessoPai->EditValue = array_values($this->IDnumeroProcessoPai->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`IDnumeroProcesso`" . SearchString("=", $this->IDnumeroProcessoPai->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDnumeroProcessoPai->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDnumeroProcessoPai->EditValue = $arwrk;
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

            // IDsetor
            $this->IDsetor->setupEditAttributes();
            $this->IDsetor->EditCustomAttributes = "";
            $this->IDsetor->EditValue = HtmlEncode($this->IDsetor->CurrentValue);
            if (strval($this->IDsetor->EditValue) != "" && is_numeric($this->IDsetor->EditValue)) {
                $this->IDsetor->EditValue = FormatNumber($this->IDsetor->EditValue, null);
            }

            // IDnomeBenefPF
            $this->IDnomeBenefPF->setupEditAttributes();
            $this->IDnomeBenefPF->EditCustomAttributes = "";
            $this->IDnomeBenefPF->EditValue = HtmlEncode($this->IDnomeBenefPF->CurrentValue);
            $curVal = strval($this->IDnomeBenefPF->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeBenefPF->EditValue = $this->IDnomeBenefPF->lookupCacheOption($curVal);
                if ($this->IDnomeBenefPF->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeBenefPF->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeBenefPF->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeBenefPF->EditValue = $this->IDnomeBenefPF->displayValue($arwrk);
                    } else {
                        $this->IDnomeBenefPF->EditValue = HtmlEncode(FormatNumber($this->IDnomeBenefPF->CurrentValue, $this->IDnomeBenefPF->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeBenefPF->EditValue = null;
            }

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->setupEditAttributes();
            $this->IDinstit_VinculPF->EditCustomAttributes = "";
            $this->IDinstit_VinculPF->EditValue = HtmlEncode($this->IDinstit_VinculPF->CurrentValue);
            $curVal = strval($this->IDinstit_VinculPF->CurrentValue);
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
                        $this->IDinstit_VinculPF->EditValue = HtmlEncode(FormatNumber($this->IDinstit_VinculPF->CurrentValue, $this->IDinstit_VinculPF->formatPattern()));
                    }
                }
            } else {
                $this->IDinstit_VinculPF->EditValue = null;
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

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->setupEditAttributes();
            $this->IDinstit_BenefPJ->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_BenefPJ->CurrentValue));
            if ($curVal != "") {
                $this->IDinstit_BenefPJ->ViewValue = $this->IDinstit_BenefPJ->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_BenefPJ->ViewValue = $this->IDinstit_BenefPJ->Lookup !== null && is_array($this->IDinstit_BenefPJ->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_BenefPJ->ViewValue !== null) { // Load from cache
                $this->IDinstit_BenefPJ->EditValue = array_values($this->IDinstit_BenefPJ->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_BenefPJ->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_BenefPJ->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_BenefPJ->EditValue = $arwrk;
            }

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->setupEditAttributes();
            $this->IDlocaliz_Instit_BenefPJ->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_Instit_BenefPJ->CurrentValue));
            if ($curVal != "") {
                $this->IDlocaliz_Instit_BenefPJ->ViewValue = $this->IDlocaliz_Instit_BenefPJ->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_Instit_BenefPJ->ViewValue = $this->IDlocaliz_Instit_BenefPJ->Lookup !== null && is_array($this->IDlocaliz_Instit_BenefPJ->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_Instit_BenefPJ->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_Instit_BenefPJ->EditValue = array_values($this->IDlocaliz_Instit_BenefPJ->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_Instit_BenefPJ->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_Instit_BenefPJ->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_Instit_BenefPJ->EditValue = $arwrk;
            }

            // IDnomeSolic
            $this->IDnomeSolic->setupEditAttributes();
            $this->IDnomeSolic->EditCustomAttributes = "";
            $this->IDnomeSolic->EditValue = HtmlEncode($this->IDnomeSolic->CurrentValue);
            $curVal = strval($this->IDnomeSolic->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeSolic->EditValue = $this->IDnomeSolic->lookupCacheOption($curVal);
                if ($this->IDnomeSolic->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeSolic->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeSolic->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeSolic->EditValue = $this->IDnomeSolic->displayValue($arwrk);
                    } else {
                        $this->IDnomeSolic->EditValue = HtmlEncode(FormatNumber($this->IDnomeSolic->CurrentValue, $this->IDnomeSolic->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeSolic->EditValue = null;
            }

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->setupEditAttributes();
            $this->IDinstit_VinculSolic->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_VinculSolic->CurrentValue));
            if ($curVal != "") {
                $this->IDinstit_VinculSolic->ViewValue = $this->IDinstit_VinculSolic->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_VinculSolic->ViewValue = $this->IDinstit_VinculSolic->Lookup !== null && is_array($this->IDinstit_VinculSolic->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_VinculSolic->ViewValue !== null) { // Load from cache
                $this->IDinstit_VinculSolic->EditValue = array_values($this->IDinstit_VinculSolic->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_VinculSolic->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_VinculSolic->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_VinculSolic->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->setupEditAttributes();
            $this->IDlocaliz_InstitVinculSolic->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculSolic->CurrentValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculSolic->ViewValue = $this->IDlocaliz_InstitVinculSolic->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculSolic->ViewValue = $this->IDlocaliz_InstitVinculSolic->Lookup !== null && is_array($this->IDlocaliz_InstitVinculSolic->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculSolic->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculSolic->EditValue = array_values($this->IDlocaliz_InstitVinculSolic->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculSolic->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_InstitVinculSolic->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_InstitVinculSolic->EditValue = $arwrk;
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
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoDeliberação'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefDeliberacaoTipo->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefDeliberacaoTipo->EditValue = $arwrk;
            }

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->setupEditAttributes();
            $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
            $this->benefDeliberacaoDescricao->EditValue = HtmlEncode($this->benefDeliberacaoDescricao->CurrentValue);

            // infoComplementar
            $this->infoComplementar->setupEditAttributes();
            $this->infoComplementar->EditCustomAttributes = "";
            $this->infoComplementar->EditValue = HtmlEncode($this->infoComplementar->CurrentValue);

            // provenienciaAta
            $this->provenienciaAta->setupEditAttributes();
            $this->provenienciaAta->EditCustomAttributes = "";
            $this->provenienciaAta->EditValue = HtmlEncode($this->provenienciaAta->CurrentValue);

            // IDbenefTipo
            $this->IDbenefTipo->setupEditAttributes();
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
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoBenefício'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefTipo->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefTipo->EditValue = $arwrk;
            }

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->setupEditAttributes();
            $this->IDbenefBolsaCategoria->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaCategoria->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefBolsaCategoria->ViewValue = $this->IDbenefBolsaCategoria->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaCategoria->ViewValue = $this->IDbenefBolsaCategoria->Lookup !== null && is_array($this->IDbenefBolsaCategoria->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaCategoria->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaCategoria->EditValue = array_values($this->IDbenefBolsaCategoria->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaCategoria->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='categoriaBolsa'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaCategoria->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaCategoria->EditValue = $arwrk;
            }

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->setupEditAttributes();
            $this->IDbenefBolsaNivel->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaNivel->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefBolsaNivel->ViewValue = $this->IDbenefBolsaNivel->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaNivel->ViewValue = $this->IDbenefBolsaNivel->Lookup !== null && is_array($this->IDbenefBolsaNivel->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaNivel->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaNivel->EditValue = array_values($this->IDbenefBolsaNivel->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaNivel->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='nivel'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaNivel->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaNivel->EditValue = $arwrk;
            }

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->setupEditAttributes();
            $this->IDbenefAuxilioCategoria->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefAuxilioCategoria->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefAuxilioCategoria->ViewValue = $this->IDbenefAuxilioCategoria->lookupCacheOption($curVal);
            } else {
                $this->IDbenefAuxilioCategoria->ViewValue = $this->IDbenefAuxilioCategoria->Lookup !== null && is_array($this->IDbenefAuxilioCategoria->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefAuxilioCategoria->ViewValue !== null) { // Load from cache
                $this->IDbenefAuxilioCategoria->EditValue = array_values($this->IDbenefAuxilioCategoria->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefAuxilioCategoria->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='categoriaAuxilio'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefAuxilioCategoria->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefAuxilioCategoria->EditValue = $arwrk;
            }

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->setupEditAttributes();
            $this->benefAuxilioNomeEvento->EditCustomAttributes = "";
            if (!$this->benefAuxilioNomeEvento->Raw) {
                $this->benefAuxilioNomeEvento->CurrentValue = HtmlDecode($this->benefAuxilioNomeEvento->CurrentValue);
            }
            $this->benefAuxilioNomeEvento->EditValue = HtmlEncode($this->benefAuxilioNomeEvento->CurrentValue);

            // benefQuantidade
            $this->benefQuantidade->setupEditAttributes();
            $this->benefQuantidade->EditCustomAttributes = "";
            $this->benefQuantidade->EditValue = HtmlEncode($this->benefQuantidade->CurrentValue);
            if (strval($this->benefQuantidade->EditValue) != "" && is_numeric($this->benefQuantidade->EditValue)) {
                $this->benefQuantidade->EditValue = FormatNumber($this->benefQuantidade->EditValue, null);
            }

            // benefValorMensal
            $this->benefValorMensal->setupEditAttributes();
            $this->benefValorMensal->EditCustomAttributes = "";
            $this->benefValorMensal->EditValue = HtmlEncode($this->benefValorMensal->CurrentValue);
            if (strval($this->benefValorMensal->EditValue) != "" && is_numeric($this->benefValorMensal->EditValue)) {
                $this->benefValorMensal->EditValue = FormatNumber($this->benefValorMensal->EditValue, null);
            }

            // benefComplMensal
            $this->benefComplMensal->setupEditAttributes();
            $this->benefComplMensal->EditCustomAttributes = "";
            $this->benefComplMensal->EditValue = HtmlEncode($this->benefComplMensal->CurrentValue);
            if (strval($this->benefComplMensal->EditValue) != "" && is_numeric($this->benefComplMensal->EditValue)) {
                $this->benefComplMensal->EditValue = FormatNumber($this->benefComplMensal->EditValue, null);
            }

            // benefDuracao
            $this->benefDuracao->setupEditAttributes();
            $this->benefDuracao->EditCustomAttributes = "";
            $this->benefDuracao->EditValue = HtmlEncode($this->benefDuracao->CurrentValue);
            if (strval($this->benefDuracao->EditValue) != "" && is_numeric($this->benefDuracao->EditValue)) {
                $this->benefDuracao->EditValue = FormatNumber($this->benefDuracao->EditValue, null);
            }

            // IDbenefBolsaMoeda
            $this->IDbenefBolsaMoeda->setupEditAttributes();
            $this->IDbenefBolsaMoeda->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefBolsaMoeda->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefBolsaMoeda->ViewValue = $this->IDbenefBolsaMoeda->lookupCacheOption($curVal);
            } else {
                $this->IDbenefBolsaMoeda->ViewValue = $this->IDbenefBolsaMoeda->Lookup !== null && is_array($this->IDbenefBolsaMoeda->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefBolsaMoeda->ViewValue !== null) { // Load from cache
                $this->IDbenefBolsaMoeda->EditValue = array_values($this->IDbenefBolsaMoeda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefBolsaMoeda->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefBolsaMoeda->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefBolsaMoeda->EditValue = $arwrk;
            }

            // benefBolsaMontante
            $this->benefBolsaMontante->setupEditAttributes();
            $this->benefBolsaMontante->EditCustomAttributes = "";
            $this->benefBolsaMontante->EditValue = HtmlEncode($this->benefBolsaMontante->CurrentValue);
            if (strval($this->benefBolsaMontante->EditValue) != "" && is_numeric($this->benefBolsaMontante->EditValue)) {
                $this->benefBolsaMontante->EditValue = FormatNumber($this->benefBolsaMontante->EditValue, null);
            }

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->setupEditAttributes();
            $this->IDbenefAuxilioMoeda->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefAuxilioMoeda->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefAuxilioMoeda->ViewValue = $this->IDbenefAuxilioMoeda->lookupCacheOption($curVal);
            } else {
                $this->IDbenefAuxilioMoeda->ViewValue = $this->IDbenefAuxilioMoeda->Lookup !== null && is_array($this->IDbenefAuxilioMoeda->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefAuxilioMoeda->ViewValue !== null) { // Load from cache
                $this->IDbenefAuxilioMoeda->EditValue = array_values($this->IDbenefAuxilioMoeda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefAuxilioMoeda->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefAuxilioMoeda->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefAuxilioMoeda->EditValue = $arwrk;
            }

            // benefAuxilioMontante
            $this->benefAuxilioMontante->setupEditAttributes();
            $this->benefAuxilioMontante->EditCustomAttributes = "";
            $this->benefAuxilioMontante->EditValue = HtmlEncode($this->benefAuxilioMontante->CurrentValue);
            if (strval($this->benefAuxilioMontante->EditValue) != "" && is_numeric($this->benefAuxilioMontante->EditValue)) {
                $this->benefAuxilioMontante->EditValue = FormatNumber($this->benefAuxilioMontante->EditValue, null);
            }

            // IDnomeOrient
            $this->IDnomeOrient->setupEditAttributes();
            $this->IDnomeOrient->EditCustomAttributes = "";
            $this->IDnomeOrient->EditValue = HtmlEncode($this->IDnomeOrient->CurrentValue);
            $curVal = strval($this->IDnomeOrient->CurrentValue);
            if ($curVal != "") {
                $this->IDnomeOrient->EditValue = $this->IDnomeOrient->lookupCacheOption($curVal);
                if ($this->IDnomeOrient->EditValue === null) { // Lookup from database
                    $filterWrk = "`idPessoa`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                    $sqlWrk = $this->IDnomeOrient->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                    $conn = Conn();
                    $config = $conn->getConfiguration();
                    $config->setResultCacheImpl($this->Cache);
                    $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                    $ari = count($rswrk);
                    if ($ari > 0) { // Lookup values found
                        $arwrk = $this->IDnomeOrient->Lookup->renderViewRow($rswrk[0]);
                        $this->IDnomeOrient->EditValue = $this->IDnomeOrient->displayValue($arwrk);
                    } else {
                        $this->IDnomeOrient->EditValue = HtmlEncode(FormatNumber($this->IDnomeOrient->CurrentValue, $this->IDnomeOrient->formatPattern()));
                    }
                }
            } else {
                $this->IDnomeOrient->EditValue = null;
            }

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->setupEditAttributes();
            $this->IDinstit_VinculOrient->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_VinculOrient->CurrentValue));
            if ($curVal != "") {
                $this->IDinstit_VinculOrient->ViewValue = $this->IDinstit_VinculOrient->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_VinculOrient->ViewValue = $this->IDinstit_VinculOrient->Lookup !== null && is_array($this->IDinstit_VinculOrient->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_VinculOrient->ViewValue !== null) { // Load from cache
                $this->IDinstit_VinculOrient->EditValue = array_values($this->IDinstit_VinculOrient->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_VinculOrient->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_VinculOrient->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_VinculOrient->EditValue = $arwrk;
            }

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->setupEditAttributes();
            $this->IDlocaliz_InstitVinculOrient->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDlocaliz_InstitVinculOrient->CurrentValue));
            if ($curVal != "") {
                $this->IDlocaliz_InstitVinculOrient->ViewValue = $this->IDlocaliz_InstitVinculOrient->lookupCacheOption($curVal);
            } else {
                $this->IDlocaliz_InstitVinculOrient->ViewValue = $this->IDlocaliz_InstitVinculOrient->Lookup !== null && is_array($this->IDlocaliz_InstitVinculOrient->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDlocaliz_InstitVinculOrient->ViewValue !== null) { // Load from cache
                $this->IDlocaliz_InstitVinculOrient->EditValue = array_values($this->IDlocaliz_InstitVinculOrient->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDlocaliz_InstitVinculOrient->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDlocaliz_InstitVinculOrient->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDlocaliz_InstitVinculOrient->EditValue = $arwrk;
            }

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->setupEditAttributes();
            $this->IDbenefViagemOrigem->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemOrigem->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefViagemOrigem->ViewValue = $this->IDbenefViagemOrigem->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemOrigem->ViewValue = $this->IDbenefViagemOrigem->Lookup !== null && is_array($this->IDbenefViagemOrigem->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemOrigem->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemOrigem->EditValue = array_values($this->IDbenefViagemOrigem->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDbenefViagemOrigem->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefViagemOrigem->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemOrigem->EditValue = $arwrk;
            }

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->setupEditAttributes();
            $this->IDbenefViagemDestino->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemDestino->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefViagemDestino->ViewValue = $this->IDbenefViagemDestino->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemDestino->ViewValue = $this->IDbenefViagemDestino->Lookup !== null && is_array($this->IDbenefViagemDestino->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemDestino->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemDestino->EditValue = array_values($this->IDbenefViagemDestino->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDbenefViagemDestino->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDbenefViagemDestino->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemDestino->EditValue = $arwrk;
            }

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->setupEditAttributes();
            $this->IDbenefViagemTipoTrecho->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemTipoTrecho->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefViagemTipoTrecho->ViewValue = $this->IDbenefViagemTipoTrecho->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemTipoTrecho->ViewValue = $this->IDbenefViagemTipoTrecho->Lookup !== null && is_array($this->IDbenefViagemTipoTrecho->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemTipoTrecho->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemTipoTrecho->EditValue = array_values($this->IDbenefViagemTipoTrecho->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefViagemTipoTrecho->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='tipoTrecho'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefViagemTipoTrecho->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemTipoTrecho->EditValue = $arwrk;
            }

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->setupEditAttributes();
            $this->IDbenefViagemPassagemMoeda->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDbenefViagemPassagemMoeda->CurrentValue));
            if ($curVal != "") {
                $this->IDbenefViagemPassagemMoeda->ViewValue = $this->IDbenefViagemPassagemMoeda->lookupCacheOption($curVal);
            } else {
                $this->IDbenefViagemPassagemMoeda->ViewValue = $this->IDbenefViagemPassagemMoeda->Lookup !== null && is_array($this->IDbenefViagemPassagemMoeda->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDbenefViagemPassagemMoeda->ViewValue !== null) { // Load from cache
                $this->IDbenefViagemPassagemMoeda->EditValue = array_values($this->IDbenefViagemPassagemMoeda->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idAtributo`" . SearchString("=", $this->IDbenefViagemPassagemMoeda->CurrentValue, DATATYPE_NUMBER, "");
                }
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDbenefViagemPassagemMoeda->Lookup->getSql(true, $filterWrk, $lookupFilter, $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDbenefViagemPassagemMoeda->EditValue = $arwrk;
            }

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->setupEditAttributes();
            $this->benefViagemPassagemValor->EditCustomAttributes = "";
            $this->benefViagemPassagemValor->EditValue = HtmlEncode($this->benefViagemPassagemValor->CurrentValue);
            if (strval($this->benefViagemPassagemValor->EditValue) != "" && is_numeric($this->benefViagemPassagemValor->EditValue)) {
                $this->benefViagemPassagemValor->EditValue = FormatNumber($this->benefViagemPassagemValor->EditValue, null);
            }

            // IDinstit_Visitada
            $this->IDinstit_Visitada->setupEditAttributes();
            $this->IDinstit_Visitada->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_Visitada->CurrentValue));
            if ($curVal != "") {
                $this->IDinstit_Visitada->ViewValue = $this->IDinstit_Visitada->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_Visitada->ViewValue = $this->IDinstit_Visitada->Lookup !== null && is_array($this->IDinstit_Visitada->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_Visitada->ViewValue !== null) { // Load from cache
                $this->IDinstit_Visitada->EditValue = array_values($this->IDinstit_Visitada->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstit_Visitada->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_Visitada->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_Visitada->EditValue = $arwrk;
            }

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->setupEditAttributes();
            $this->IDinstitVisitada_local->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstitVisitada_local->CurrentValue));
            if ($curVal != "") {
                $this->IDinstitVisitada_local->ViewValue = $this->IDinstitVisitada_local->lookupCacheOption($curVal);
            } else {
                $this->IDinstitVisitada_local->ViewValue = $this->IDinstitVisitada_local->Lookup !== null && is_array($this->IDinstitVisitada_local->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstitVisitada_local->ViewValue !== null) { // Load from cache
                $this->IDinstitVisitada_local->EditValue = array_values($this->IDinstitVisitada_local->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstitVisitada_local->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstitVisitada_local->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstitVisitada_local->EditValue = $arwrk;
            }

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->setupEditAttributes();
            $this->IDinstit_Ministrante->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstit_Ministrante->CurrentValue));
            if ($curVal != "") {
                $this->IDinstit_Ministrante->ViewValue = $this->IDinstit_Ministrante->lookupCacheOption($curVal);
            } else {
                $this->IDinstit_Ministrante->ViewValue = $this->IDinstit_Ministrante->Lookup !== null && is_array($this->IDinstit_Ministrante->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstit_Ministrante->ViewValue !== null) { // Load from cache
                $this->IDinstit_Ministrante->EditValue = array_values($this->IDinstit_Ministrante->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idInstit`" . SearchString("=", $this->IDinstit_Ministrante->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstit_Ministrante->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstit_Ministrante->EditValue = $arwrk;
            }

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->setupEditAttributes();
            $this->IDinstitMinistrante_local->EditCustomAttributes = "";
            $curVal = trim(strval($this->IDinstitMinistrante_local->CurrentValue));
            if ($curVal != "") {
                $this->IDinstitMinistrante_local->ViewValue = $this->IDinstitMinistrante_local->lookupCacheOption($curVal);
            } else {
                $this->IDinstitMinistrante_local->ViewValue = $this->IDinstitMinistrante_local->Lookup !== null && is_array($this->IDinstitMinistrante_local->lookupOptions()) ? $curVal : null;
            }
            if ($this->IDinstitMinistrante_local->ViewValue !== null) { // Load from cache
                $this->IDinstitMinistrante_local->EditValue = array_values($this->IDinstitMinistrante_local->lookupOptions());
            } else { // Lookup from database
                if ($curVal == "") {
                    $filterWrk = "0=1";
                } else {
                    $filterWrk = "`idLocal`" . SearchString("=", $this->IDinstitMinistrante_local->CurrentValue, DATATYPE_NUMBER, "");
                }
                $sqlWrk = $this->IDinstitMinistrante_local->Lookup->getSql(true, $filterWrk, '', $this, false, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                $arwrk = $rswrk;
                $this->IDinstitMinistrante_local->EditValue = $arwrk;
            }

            // Edit refer script

            // idGeral
            $this->idGeral->LinkCustomAttributes = "";
            $this->idGeral->HrefValue = "";

            // ano
            $this->ano->LinkCustomAttributes = "";
            $this->ano->HrefValue = "";

            // seqAno
            $this->seqAno->LinkCustomAttributes = "";
            $this->seqAno->HrefValue = "";

            // IDnumeroAta
            $this->IDnumeroAta->LinkCustomAttributes = "";
            $this->IDnumeroAta->HrefValue = "";

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";

            // IDnumeroProcesso
            $this->IDnumeroProcesso->LinkCustomAttributes = "";
            $this->IDnumeroProcesso->HrefValue = "";

            // IDnumeroProcessoPai
            $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
            $this->IDnumeroProcessoPai->HrefValue = "";

            // IDcomissao
            $this->IDcomissao->LinkCustomAttributes = "";
            $this->IDcomissao->HrefValue = "";

            // IDsetor
            $this->IDsetor->LinkCustomAttributes = "";
            $this->IDsetor->HrefValue = "";

            // IDnomeBenefPF
            $this->IDnomeBenefPF->LinkCustomAttributes = "";
            $this->IDnomeBenefPF->HrefValue = "";

            // IDinstit_VinculPF
            $this->IDinstit_VinculPF->LinkCustomAttributes = "";
            $this->IDinstit_VinculPF->HrefValue = "";

            // IDlocaliz_InstitVinculPF
            $this->IDlocaliz_InstitVinculPF->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculPF->HrefValue = "";

            // IDinstit_BenefPJ
            $this->IDinstit_BenefPJ->LinkCustomAttributes = "";
            $this->IDinstit_BenefPJ->HrefValue = "";

            // IDlocaliz_Instit_BenefPJ
            $this->IDlocaliz_Instit_BenefPJ->LinkCustomAttributes = "";
            $this->IDlocaliz_Instit_BenefPJ->HrefValue = "";

            // IDnomeSolic
            $this->IDnomeSolic->LinkCustomAttributes = "";
            $this->IDnomeSolic->HrefValue = "";

            // IDinstit_VinculSolic
            $this->IDinstit_VinculSolic->LinkCustomAttributes = "";
            $this->IDinstit_VinculSolic->HrefValue = "";

            // IDlocaliz_InstitVinculSolic
            $this->IDlocaliz_InstitVinculSolic->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculSolic->HrefValue = "";

            // IDbenefDeliberacaoTipo
            $this->IDbenefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->IDbenefDeliberacaoTipo->HrefValue = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";

            // infoComplementar
            $this->infoComplementar->LinkCustomAttributes = "";
            $this->infoComplementar->HrefValue = "";

            // provenienciaAta
            $this->provenienciaAta->LinkCustomAttributes = "";
            $this->provenienciaAta->HrefValue = "";

            // IDbenefTipo
            $this->IDbenefTipo->LinkCustomAttributes = "";
            $this->IDbenefTipo->HrefValue = "";

            // IDbenefBolsaCategoria
            $this->IDbenefBolsaCategoria->LinkCustomAttributes = "";
            $this->IDbenefBolsaCategoria->HrefValue = "";

            // IDbenefBolsaNivel
            $this->IDbenefBolsaNivel->LinkCustomAttributes = "";
            $this->IDbenefBolsaNivel->HrefValue = "";

            // IDbenefAuxilioCategoria
            $this->IDbenefAuxilioCategoria->LinkCustomAttributes = "";
            $this->IDbenefAuxilioCategoria->HrefValue = "";

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->LinkCustomAttributes = "";
            $this->benefAuxilioNomeEvento->HrefValue = "";

            // benefQuantidade
            $this->benefQuantidade->LinkCustomAttributes = "";
            $this->benefQuantidade->HrefValue = "";

            // benefValorMensal
            $this->benefValorMensal->LinkCustomAttributes = "";
            $this->benefValorMensal->HrefValue = "";

            // benefComplMensal
            $this->benefComplMensal->LinkCustomAttributes = "";
            $this->benefComplMensal->HrefValue = "";

            // benefDuracao
            $this->benefDuracao->LinkCustomAttributes = "";
            $this->benefDuracao->HrefValue = "";

            // IDbenefBolsaMoeda
            $this->IDbenefBolsaMoeda->LinkCustomAttributes = "";
            $this->IDbenefBolsaMoeda->HrefValue = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";

            // IDbenefAuxilioMoeda
            $this->IDbenefAuxilioMoeda->LinkCustomAttributes = "";
            $this->IDbenefAuxilioMoeda->HrefValue = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";

            // IDnomeOrient
            $this->IDnomeOrient->LinkCustomAttributes = "";
            $this->IDnomeOrient->HrefValue = "";

            // IDinstit_VinculOrient
            $this->IDinstit_VinculOrient->LinkCustomAttributes = "";
            $this->IDinstit_VinculOrient->HrefValue = "";

            // IDlocaliz_InstitVinculOrient
            $this->IDlocaliz_InstitVinculOrient->LinkCustomAttributes = "";
            $this->IDlocaliz_InstitVinculOrient->HrefValue = "";

            // IDbenefViagemOrigem
            $this->IDbenefViagemOrigem->LinkCustomAttributes = "";
            $this->IDbenefViagemOrigem->HrefValue = "";

            // IDbenefViagemDestino
            $this->IDbenefViagemDestino->LinkCustomAttributes = "";
            $this->IDbenefViagemDestino->HrefValue = "";

            // IDbenefViagemTipoTrecho
            $this->IDbenefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->IDbenefViagemTipoTrecho->HrefValue = "";

            // IDbenefViagemPassagemMoeda
            $this->IDbenefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->IDbenefViagemPassagemMoeda->HrefValue = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";

            // IDinstit_Visitada
            $this->IDinstit_Visitada->LinkCustomAttributes = "";
            $this->IDinstit_Visitada->HrefValue = "";

            // IDinstitVisitada_local
            $this->IDinstitVisitada_local->LinkCustomAttributes = "";
            $this->IDinstitVisitada_local->HrefValue = "";

            // IDinstit_Ministrante
            $this->IDinstit_Ministrante->LinkCustomAttributes = "";
            $this->IDinstit_Ministrante->HrefValue = "";

            // IDinstitMinistrante_local
            $this->IDinstitMinistrante_local->LinkCustomAttributes = "";
            $this->IDinstitMinistrante_local->HrefValue = "";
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

        // PDFs enviados junto com o cadastro
        if ($this->AnexoPdfErro != "") {
            $this->setFailureMessage($this->AnexoPdfErro);
            return false;
        }

        // Check if validation required
        if (!Config("SERVER_VALIDATE")) {
            return true;
        }
        $validateForm = true;
        if ($this->idGeral->Required) {
            if (!$this->idGeral->IsDetailKey && EmptyValue($this->idGeral->FormValue)) {
                $this->idGeral->addErrorMessage(str_replace("%s", $this->idGeral->caption(), $this->idGeral->RequiredErrorMessage));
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
        if ($this->seqAno->Required) {
            if (!$this->seqAno->IsDetailKey && EmptyValue($this->seqAno->FormValue)) {
                $this->seqAno->addErrorMessage(str_replace("%s", $this->seqAno->caption(), $this->seqAno->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->seqAno->FormValue)) {
            $this->seqAno->addErrorMessage($this->seqAno->getErrorMessage(false));
        }
        if ($this->IDnumeroAta->Required) {
            if (!$this->IDnumeroAta->IsDetailKey && EmptyValue($this->IDnumeroAta->FormValue)) {
                $this->IDnumeroAta->addErrorMessage(str_replace("%s", $this->IDnumeroAta->caption(), $this->IDnumeroAta->RequiredErrorMessage));
            }
        }
        if ($this->pagProcesso->Required) {
            if (!$this->pagProcesso->IsDetailKey && EmptyValue($this->pagProcesso->FormValue)) {
                $this->pagProcesso->addErrorMessage(str_replace("%s", $this->pagProcesso->caption(), $this->pagProcesso->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->pagProcesso->FormValue)) {
            $this->pagProcesso->addErrorMessage($this->pagProcesso->getErrorMessage(false));
        }
        if ($this->IDnumeroProcesso->Required) {
            if (!$this->IDnumeroProcesso->IsDetailKey && EmptyValue($this->IDnumeroProcesso->FormValue)) {
                $this->IDnumeroProcesso->addErrorMessage(str_replace("%s", $this->IDnumeroProcesso->caption(), $this->IDnumeroProcesso->RequiredErrorMessage));
            }
        }
        if ($this->IDnumeroProcessoPai->Required) {
            if (!$this->IDnumeroProcessoPai->IsDetailKey && EmptyValue($this->IDnumeroProcessoPai->FormValue)) {
                $this->IDnumeroProcessoPai->addErrorMessage(str_replace("%s", $this->IDnumeroProcessoPai->caption(), $this->IDnumeroProcessoPai->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDnumeroProcessoPai->FormValue)) {
            $this->IDnumeroProcessoPai->addErrorMessage($this->IDnumeroProcessoPai->getErrorMessage(false));
        }
        if ($this->IDcomissao->Required) {
            if (!$this->IDcomissao->IsDetailKey && (EmptyValue($this->IDcomissao->FormValue) || strval($this->IDcomissao->FormValue) === "0")) {
                $this->IDcomissao->addErrorMessage(str_replace("%s", $this->IDcomissao->caption(), $this->IDcomissao->RequiredErrorMessage));
            }
        }
        if ($this->IDsetor->Required) {
            if (!$this->IDsetor->IsDetailKey && EmptyValue($this->IDsetor->FormValue)) {
                $this->IDsetor->addErrorMessage(str_replace("%s", $this->IDsetor->caption(), $this->IDsetor->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDsetor->FormValue)) {
            $this->IDsetor->addErrorMessage($this->IDsetor->getErrorMessage(false));
        }
        if ($this->IDnomeBenefPF->Required) {
            if (!$this->IDnomeBenefPF->IsDetailKey && (EmptyValue($this->IDnomeBenefPF->FormValue) || strval($this->IDnomeBenefPF->FormValue) === "0")) {
                $this->IDnomeBenefPF->addErrorMessage(str_replace("%s", $this->IDnomeBenefPF->caption(), $this->IDnomeBenefPF->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDnomeBenefPF->FormValue)) {
            $this->IDnomeBenefPF->addErrorMessage($this->IDnomeBenefPF->getErrorMessage(false));
        }
        if ($this->IDinstit_VinculPF->Required) {
            if (!$this->IDinstit_VinculPF->IsDetailKey && (EmptyValue($this->IDinstit_VinculPF->FormValue) || strval($this->IDinstit_VinculPF->FormValue) === "0")) {
                $this->IDinstit_VinculPF->addErrorMessage(str_replace("%s", $this->IDinstit_VinculPF->caption(), $this->IDinstit_VinculPF->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDinstit_VinculPF->FormValue)) {
            $this->IDinstit_VinculPF->addErrorMessage($this->IDinstit_VinculPF->getErrorMessage(false));
        }
        if ($this->IDlocaliz_InstitVinculPF->Required) {
            if (!$this->IDlocaliz_InstitVinculPF->IsDetailKey && EmptyValue($this->IDlocaliz_InstitVinculPF->FormValue)) {
                $this->IDlocaliz_InstitVinculPF->addErrorMessage(str_replace("%s", $this->IDlocaliz_InstitVinculPF->caption(), $this->IDlocaliz_InstitVinculPF->RequiredErrorMessage));
            }
        }
        if ($this->IDinstit_BenefPJ->Required) {
            if (!$this->IDinstit_BenefPJ->IsDetailKey && EmptyValue($this->IDinstit_BenefPJ->FormValue)) {
                $this->IDinstit_BenefPJ->addErrorMessage(str_replace("%s", $this->IDinstit_BenefPJ->caption(), $this->IDinstit_BenefPJ->RequiredErrorMessage));
            }
        }
        if ($this->IDlocaliz_Instit_BenefPJ->Required) {
            if (!$this->IDlocaliz_Instit_BenefPJ->IsDetailKey && EmptyValue($this->IDlocaliz_Instit_BenefPJ->FormValue)) {
                $this->IDlocaliz_Instit_BenefPJ->addErrorMessage(str_replace("%s", $this->IDlocaliz_Instit_BenefPJ->caption(), $this->IDlocaliz_Instit_BenefPJ->RequiredErrorMessage));
            }
        }
        if ($this->IDnomeSolic->Required) {
            if (!$this->IDnomeSolic->IsDetailKey && EmptyValue($this->IDnomeSolic->FormValue)) {
                $this->IDnomeSolic->addErrorMessage(str_replace("%s", $this->IDnomeSolic->caption(), $this->IDnomeSolic->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDnomeSolic->FormValue)) {
            $this->IDnomeSolic->addErrorMessage($this->IDnomeSolic->getErrorMessage(false));
        }
        if ($this->IDinstit_VinculSolic->Required) {
            if (!$this->IDinstit_VinculSolic->IsDetailKey && EmptyValue($this->IDinstit_VinculSolic->FormValue)) {
                $this->IDinstit_VinculSolic->addErrorMessage(str_replace("%s", $this->IDinstit_VinculSolic->caption(), $this->IDinstit_VinculSolic->RequiredErrorMessage));
            }
        }
        if ($this->IDlocaliz_InstitVinculSolic->Required) {
            if (!$this->IDlocaliz_InstitVinculSolic->IsDetailKey && EmptyValue($this->IDlocaliz_InstitVinculSolic->FormValue)) {
                $this->IDlocaliz_InstitVinculSolic->addErrorMessage(str_replace("%s", $this->IDlocaliz_InstitVinculSolic->caption(), $this->IDlocaliz_InstitVinculSolic->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefDeliberacaoTipo->Required) {
            if (!$this->IDbenefDeliberacaoTipo->IsDetailKey && EmptyValue($this->IDbenefDeliberacaoTipo->FormValue)) {
                $this->IDbenefDeliberacaoTipo->addErrorMessage(str_replace("%s", $this->IDbenefDeliberacaoTipo->caption(), $this->IDbenefDeliberacaoTipo->RequiredErrorMessage));
            }
        }
        if ($this->benefDeliberacaoDescricao->Required) {
            if (!$this->benefDeliberacaoDescricao->IsDetailKey && EmptyValue($this->benefDeliberacaoDescricao->FormValue)) {
                $this->benefDeliberacaoDescricao->addErrorMessage(str_replace("%s", $this->benefDeliberacaoDescricao->caption(), $this->benefDeliberacaoDescricao->RequiredErrorMessage));
            }
        }
        if ($this->infoComplementar->Required) {
            if (!$this->infoComplementar->IsDetailKey && EmptyValue($this->infoComplementar->FormValue)) {
                $this->infoComplementar->addErrorMessage(str_replace("%s", $this->infoComplementar->caption(), $this->infoComplementar->RequiredErrorMessage));
            }
        }
        if ($this->provenienciaAta->Required) {
            if (!$this->provenienciaAta->IsDetailKey && EmptyValue($this->provenienciaAta->FormValue)) {
                $this->provenienciaAta->addErrorMessage(str_replace("%s", $this->provenienciaAta->caption(), $this->provenienciaAta->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefTipo->Required) {
            if (!$this->IDbenefTipo->IsDetailKey && (EmptyValue($this->IDbenefTipo->FormValue) || strval($this->IDbenefTipo->FormValue) === "0")) {
                $this->IDbenefTipo->addErrorMessage(str_replace("%s", $this->IDbenefTipo->caption(), $this->IDbenefTipo->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefBolsaCategoria->Required) {
            if (!$this->IDbenefBolsaCategoria->IsDetailKey && EmptyValue($this->IDbenefBolsaCategoria->FormValue)) {
                $this->IDbenefBolsaCategoria->addErrorMessage(str_replace("%s", $this->IDbenefBolsaCategoria->caption(), $this->IDbenefBolsaCategoria->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefBolsaNivel->Required) {
            if (!$this->IDbenefBolsaNivel->IsDetailKey && EmptyValue($this->IDbenefBolsaNivel->FormValue)) {
                $this->IDbenefBolsaNivel->addErrorMessage(str_replace("%s", $this->IDbenefBolsaNivel->caption(), $this->IDbenefBolsaNivel->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefAuxilioCategoria->Required) {
            if (!$this->IDbenefAuxilioCategoria->IsDetailKey && EmptyValue($this->IDbenefAuxilioCategoria->FormValue)) {
                $this->IDbenefAuxilioCategoria->addErrorMessage(str_replace("%s", $this->IDbenefAuxilioCategoria->caption(), $this->IDbenefAuxilioCategoria->RequiredErrorMessage));
            }
        }
        if ($this->benefAuxilioNomeEvento->Required) {
            if (!$this->benefAuxilioNomeEvento->IsDetailKey && EmptyValue($this->benefAuxilioNomeEvento->FormValue)) {
                $this->benefAuxilioNomeEvento->addErrorMessage(str_replace("%s", $this->benefAuxilioNomeEvento->caption(), $this->benefAuxilioNomeEvento->RequiredErrorMessage));
            }
        }
        if ($this->benefQuantidade->Required) {
            if (!$this->benefQuantidade->IsDetailKey && EmptyValue($this->benefQuantidade->FormValue)) {
                $this->benefQuantidade->addErrorMessage(str_replace("%s", $this->benefQuantidade->caption(), $this->benefQuantidade->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->benefQuantidade->FormValue)) {
            $this->benefQuantidade->addErrorMessage($this->benefQuantidade->getErrorMessage(false));
        }
        if ($this->benefValorMensal->Required) {
            if (!$this->benefValorMensal->IsDetailKey && EmptyValue($this->benefValorMensal->FormValue)) {
                $this->benefValorMensal->addErrorMessage(str_replace("%s", $this->benefValorMensal->caption(), $this->benefValorMensal->RequiredErrorMessage));
            }
        }
        if (!CheckNumber($this->benefValorMensal->FormValue)) {
            $this->benefValorMensal->addErrorMessage($this->benefValorMensal->getErrorMessage(false));
        }
        if ($this->benefComplMensal->Required) {
            if (!$this->benefComplMensal->IsDetailKey && EmptyValue($this->benefComplMensal->FormValue)) {
                $this->benefComplMensal->addErrorMessage(str_replace("%s", $this->benefComplMensal->caption(), $this->benefComplMensal->RequiredErrorMessage));
            }
        }
        if (!CheckNumber($this->benefComplMensal->FormValue)) {
            $this->benefComplMensal->addErrorMessage($this->benefComplMensal->getErrorMessage(false));
        }
        if ($this->benefDuracao->Required) {
            if (!$this->benefDuracao->IsDetailKey && EmptyValue($this->benefDuracao->FormValue)) {
                $this->benefDuracao->addErrorMessage(str_replace("%s", $this->benefDuracao->caption(), $this->benefDuracao->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->benefDuracao->FormValue)) {
            $this->benefDuracao->addErrorMessage($this->benefDuracao->getErrorMessage(false));
        }
        if ($this->IDbenefBolsaMoeda->Required) {
            if (!$this->IDbenefBolsaMoeda->IsDetailKey && EmptyValue($this->IDbenefBolsaMoeda->FormValue)) {
                $this->IDbenefBolsaMoeda->addErrorMessage(str_replace("%s", $this->IDbenefBolsaMoeda->caption(), $this->IDbenefBolsaMoeda->RequiredErrorMessage));
            }
        }
        if ($this->benefBolsaMontante->Required) {
            if (!$this->benefBolsaMontante->IsDetailKey && EmptyValue($this->benefBolsaMontante->FormValue)) {
                $this->benefBolsaMontante->addErrorMessage(str_replace("%s", $this->benefBolsaMontante->caption(), $this->benefBolsaMontante->RequiredErrorMessage));
            }
        }
        if (!CheckNumber($this->benefBolsaMontante->FormValue)) {
            $this->benefBolsaMontante->addErrorMessage($this->benefBolsaMontante->getErrorMessage(false));
        }
        if ($this->IDbenefAuxilioMoeda->Required) {
            if (!$this->IDbenefAuxilioMoeda->IsDetailKey && EmptyValue($this->IDbenefAuxilioMoeda->FormValue)) {
                $this->IDbenefAuxilioMoeda->addErrorMessage(str_replace("%s", $this->IDbenefAuxilioMoeda->caption(), $this->IDbenefAuxilioMoeda->RequiredErrorMessage));
            }
        }
        if ($this->benefAuxilioMontante->Required) {
            if (!$this->benefAuxilioMontante->IsDetailKey && EmptyValue($this->benefAuxilioMontante->FormValue)) {
                $this->benefAuxilioMontante->addErrorMessage(str_replace("%s", $this->benefAuxilioMontante->caption(), $this->benefAuxilioMontante->RequiredErrorMessage));
            }
        }
        if (!CheckNumber($this->benefAuxilioMontante->FormValue)) {
            $this->benefAuxilioMontante->addErrorMessage($this->benefAuxilioMontante->getErrorMessage(false));
        }
        if ($this->IDnomeOrient->Required) {
            if (!$this->IDnomeOrient->IsDetailKey && EmptyValue($this->IDnomeOrient->FormValue)) {
                $this->IDnomeOrient->addErrorMessage(str_replace("%s", $this->IDnomeOrient->caption(), $this->IDnomeOrient->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDnomeOrient->FormValue)) {
            $this->IDnomeOrient->addErrorMessage($this->IDnomeOrient->getErrorMessage(false));
        }
        if ($this->IDinstit_VinculOrient->Required) {
            if (!$this->IDinstit_VinculOrient->IsDetailKey && EmptyValue($this->IDinstit_VinculOrient->FormValue)) {
                $this->IDinstit_VinculOrient->addErrorMessage(str_replace("%s", $this->IDinstit_VinculOrient->caption(), $this->IDinstit_VinculOrient->RequiredErrorMessage));
            }
        }
        if ($this->IDlocaliz_InstitVinculOrient->Required) {
            if (!$this->IDlocaliz_InstitVinculOrient->IsDetailKey && EmptyValue($this->IDlocaliz_InstitVinculOrient->FormValue)) {
                $this->IDlocaliz_InstitVinculOrient->addErrorMessage(str_replace("%s", $this->IDlocaliz_InstitVinculOrient->caption(), $this->IDlocaliz_InstitVinculOrient->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefViagemOrigem->Required) {
            if (!$this->IDbenefViagemOrigem->IsDetailKey && EmptyValue($this->IDbenefViagemOrigem->FormValue)) {
                $this->IDbenefViagemOrigem->addErrorMessage(str_replace("%s", $this->IDbenefViagemOrigem->caption(), $this->IDbenefViagemOrigem->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefViagemDestino->Required) {
            if (!$this->IDbenefViagemDestino->IsDetailKey && EmptyValue($this->IDbenefViagemDestino->FormValue)) {
                $this->IDbenefViagemDestino->addErrorMessage(str_replace("%s", $this->IDbenefViagemDestino->caption(), $this->IDbenefViagemDestino->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefViagemTipoTrecho->Required) {
            if (!$this->IDbenefViagemTipoTrecho->IsDetailKey && EmptyValue($this->IDbenefViagemTipoTrecho->FormValue)) {
                $this->IDbenefViagemTipoTrecho->addErrorMessage(str_replace("%s", $this->IDbenefViagemTipoTrecho->caption(), $this->IDbenefViagemTipoTrecho->RequiredErrorMessage));
            }
        }
        if ($this->IDbenefViagemPassagemMoeda->Required) {
            if (!$this->IDbenefViagemPassagemMoeda->IsDetailKey && EmptyValue($this->IDbenefViagemPassagemMoeda->FormValue)) {
                $this->IDbenefViagemPassagemMoeda->addErrorMessage(str_replace("%s", $this->IDbenefViagemPassagemMoeda->caption(), $this->IDbenefViagemPassagemMoeda->RequiredErrorMessage));
            }
        }
        if (!CheckInteger($this->IDbenefViagemPassagemMoeda->FormValue)) {
            $this->IDbenefViagemPassagemMoeda->addErrorMessage($this->IDbenefViagemPassagemMoeda->getErrorMessage(false));
        }
        if ($this->benefViagemPassagemValor->Required) {
            if (!$this->benefViagemPassagemValor->IsDetailKey && EmptyValue($this->benefViagemPassagemValor->FormValue)) {
                $this->benefViagemPassagemValor->addErrorMessage(str_replace("%s", $this->benefViagemPassagemValor->caption(), $this->benefViagemPassagemValor->RequiredErrorMessage));
            }
        }
        if (!CheckNumber($this->benefViagemPassagemValor->FormValue)) {
            $this->benefViagemPassagemValor->addErrorMessage($this->benefViagemPassagemValor->getErrorMessage(false));
        }
        if ($this->IDinstit_Visitada->Required) {
            if (!$this->IDinstit_Visitada->IsDetailKey && EmptyValue($this->IDinstit_Visitada->FormValue)) {
                $this->IDinstit_Visitada->addErrorMessage(str_replace("%s", $this->IDinstit_Visitada->caption(), $this->IDinstit_Visitada->RequiredErrorMessage));
            }
        }
        if ($this->IDinstitVisitada_local->Required) {
            if (!$this->IDinstitVisitada_local->IsDetailKey && EmptyValue($this->IDinstitVisitada_local->FormValue)) {
                $this->IDinstitVisitada_local->addErrorMessage(str_replace("%s", $this->IDinstitVisitada_local->caption(), $this->IDinstitVisitada_local->RequiredErrorMessage));
            }
        }
        if ($this->IDinstit_Ministrante->Required) {
            if (!$this->IDinstit_Ministrante->IsDetailKey && EmptyValue($this->IDinstit_Ministrante->FormValue)) {
                $this->IDinstit_Ministrante->addErrorMessage(str_replace("%s", $this->IDinstit_Ministrante->caption(), $this->IDinstit_Ministrante->RequiredErrorMessage));
            }
        }
        if ($this->IDinstitMinistrante_local->Required) {
            if (!$this->IDinstitMinistrante_local->IsDetailKey && EmptyValue($this->IDinstitMinistrante_local->FormValue)) {
                $this->IDinstitMinistrante_local->addErrorMessage(str_replace("%s", $this->IDinstitMinistrante_local->caption(), $this->IDinstitMinistrante_local->RequiredErrorMessage));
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

        // ano
        $this->ano->setDbValueDef($rsnew, $this->ano->CurrentValue, 0, $this->ano->ReadOnly);

        // seqAno
        $this->seqAno->setDbValueDef($rsnew, $this->seqAno->CurrentValue, 0, $this->seqAno->ReadOnly);

        // IDnumeroAta
        $this->IDnumeroAta->setDbValueDef($rsnew, $this->IDnumeroAta->CurrentValue, 0, $this->IDnumeroAta->ReadOnly);

        // pagProcesso
        $this->pagProcesso->setDbValueDef($rsnew, $this->pagProcesso->CurrentValue, 0, $this->pagProcesso->ReadOnly);

        // IDnumeroProcesso
        $this->IDnumeroProcesso->setDbValueDef($rsnew, $this->IDnumeroProcesso->CurrentValue, 0, $this->IDnumeroProcesso->ReadOnly);

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->setDbValueDef($rsnew, $this->IDnumeroProcessoPai->CurrentValue, 0, $this->IDnumeroProcessoPai->ReadOnly);

        // IDcomissao
        $this->IDcomissao->setDbValueDef($rsnew, $this->IDcomissao->CurrentValue, 0, $this->IDcomissao->ReadOnly);

        // IDsetor
        $this->IDsetor->setDbValueDef($rsnew, $this->IDsetor->CurrentValue, 0, $this->IDsetor->ReadOnly);

        // IDnomeBenefPF
        $this->IDnomeBenefPF->setDbValueDef($rsnew, $this->IDnomeBenefPF->CurrentValue, 0, $this->IDnomeBenefPF->ReadOnly);

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF->setDbValueDef($rsnew, $this->IDinstit_VinculPF->CurrentValue, 0, $this->IDinstit_VinculPF->ReadOnly);

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->setDbValueDef($rsnew, $this->IDlocaliz_InstitVinculPF->CurrentValue, 0, $this->IDlocaliz_InstitVinculPF->ReadOnly);

        // IDinstit_BenefPJ
        $this->IDinstit_BenefPJ->setDbValueDef($rsnew, $this->IDinstit_BenefPJ->CurrentValue, 0, $this->IDinstit_BenefPJ->ReadOnly);

        // IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ->setDbValueDef($rsnew, $this->IDlocaliz_Instit_BenefPJ->CurrentValue, 0, $this->IDlocaliz_Instit_BenefPJ->ReadOnly);

        // IDnomeSolic
        $this->IDnomeSolic->setDbValueDef($rsnew, $this->IDnomeSolic->CurrentValue, 0, $this->IDnomeSolic->ReadOnly);

        // IDinstit_VinculSolic
        $this->IDinstit_VinculSolic->setDbValueDef($rsnew, $this->IDinstit_VinculSolic->CurrentValue, 0, $this->IDinstit_VinculSolic->ReadOnly);

        // IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic->setDbValueDef($rsnew, $this->IDlocaliz_InstitVinculSolic->CurrentValue, 0, $this->IDlocaliz_InstitVinculSolic->ReadOnly);

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->setDbValueDef($rsnew, $this->IDbenefDeliberacaoTipo->CurrentValue, 0, $this->IDbenefDeliberacaoTipo->ReadOnly);

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->setDbValueDef($rsnew, $this->benefDeliberacaoDescricao->CurrentValue, "", $this->benefDeliberacaoDescricao->ReadOnly);

        // infoComplementar
        $this->infoComplementar->setDbValueDef($rsnew, $this->infoComplementar->CurrentValue, null, $this->infoComplementar->ReadOnly);

        // provenienciaAta
        $this->provenienciaAta->setDbValueDef($rsnew, $this->provenienciaAta->CurrentValue, null, $this->provenienciaAta->ReadOnly);

        // IDbenefTipo
        $this->IDbenefTipo->setDbValueDef($rsnew, $this->IDbenefTipo->CurrentValue, 0, $this->IDbenefTipo->ReadOnly);

        // IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria->setDbValueDef($rsnew, $this->IDbenefBolsaCategoria->CurrentValue, 0, $this->IDbenefBolsaCategoria->ReadOnly);

        // IDbenefBolsaNivel
        $this->IDbenefBolsaNivel->setDbValueDef($rsnew, $this->IDbenefBolsaNivel->CurrentValue, 0, $this->IDbenefBolsaNivel->ReadOnly);

        // IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria->setDbValueDef($rsnew, $this->IDbenefAuxilioCategoria->CurrentValue, 0, $this->IDbenefAuxilioCategoria->ReadOnly);

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento->setDbValueDef($rsnew, $this->benefAuxilioNomeEvento->CurrentValue, "", $this->benefAuxilioNomeEvento->ReadOnly);

        // benefQuantidade
        $this->benefQuantidade->setDbValueDef($rsnew, $this->benefQuantidade->CurrentValue, 0, $this->benefQuantidade->ReadOnly);

        // benefValorMensal
        $this->benefValorMensal->setDbValueDef($rsnew, $this->benefValorMensal->CurrentValue, 0, $this->benefValorMensal->ReadOnly);

        // benefComplMensal
        $this->benefComplMensal->setDbValueDef($rsnew, $this->benefComplMensal->CurrentValue, 0, $this->benefComplMensal->ReadOnly);

        // benefDuracao
        $this->benefDuracao->setDbValueDef($rsnew, $this->benefDuracao->CurrentValue, 0, $this->benefDuracao->ReadOnly);

        // IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda->setDbValueDef($rsnew, $this->IDbenefBolsaMoeda->CurrentValue, 0, $this->IDbenefBolsaMoeda->ReadOnly);

        // benefBolsaMontante
        $this->benefBolsaMontante->setDbValueDef($rsnew, $this->benefBolsaMontante->CurrentValue, 0, $this->benefBolsaMontante->ReadOnly);

        // IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda->setDbValueDef($rsnew, $this->IDbenefAuxilioMoeda->CurrentValue, 0, $this->IDbenefAuxilioMoeda->ReadOnly);

        // benefAuxilioMontante
        $this->benefAuxilioMontante->setDbValueDef($rsnew, $this->benefAuxilioMontante->CurrentValue, 0, $this->benefAuxilioMontante->ReadOnly);

        // IDnomeOrient
        $this->IDnomeOrient->setDbValueDef($rsnew, $this->IDnomeOrient->CurrentValue, 0, $this->IDnomeOrient->ReadOnly);

        // IDinstit_VinculOrient
        $this->IDinstit_VinculOrient->setDbValueDef($rsnew, $this->IDinstit_VinculOrient->CurrentValue, 0, $this->IDinstit_VinculOrient->ReadOnly);

        // IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient->setDbValueDef($rsnew, $this->IDlocaliz_InstitVinculOrient->CurrentValue, 0, $this->IDlocaliz_InstitVinculOrient->ReadOnly);

        // IDbenefViagemOrigem
        $this->IDbenefViagemOrigem->setDbValueDef($rsnew, $this->IDbenefViagemOrigem->CurrentValue, 0, $this->IDbenefViagemOrigem->ReadOnly);

        // IDbenefViagemDestino
        $this->IDbenefViagemDestino->setDbValueDef($rsnew, $this->IDbenefViagemDestino->CurrentValue, 0, $this->IDbenefViagemDestino->ReadOnly);

        // IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho->setDbValueDef($rsnew, $this->IDbenefViagemTipoTrecho->CurrentValue, 0, $this->IDbenefViagemTipoTrecho->ReadOnly);

        // IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda->setDbValueDef($rsnew, $this->IDbenefViagemPassagemMoeda->CurrentValue, 0, $this->IDbenefViagemPassagemMoeda->ReadOnly);

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->setDbValueDef($rsnew, $this->benefViagemPassagemValor->CurrentValue, 0, $this->benefViagemPassagemValor->ReadOnly);

        // IDinstit_Visitada
        $this->IDinstit_Visitada->setDbValueDef($rsnew, $this->IDinstit_Visitada->CurrentValue, 0, $this->IDinstit_Visitada->ReadOnly);

        // IDinstitVisitada_local
        $this->IDinstitVisitada_local->setDbValueDef($rsnew, $this->IDinstitVisitada_local->CurrentValue, 0, $this->IDinstitVisitada_local->ReadOnly);

        // IDinstit_Ministrante
        $this->IDinstit_Ministrante->setDbValueDef($rsnew, $this->IDinstit_Ministrante->CurrentValue, 0, $this->IDinstit_Ministrante->ReadOnly);

        // IDinstitMinistrante_local
        $this->IDinstitMinistrante_local->setDbValueDef($rsnew, $this->IDinstitMinistrante_local->CurrentValue, 0, $this->IDinstitMinistrante_local->ReadOnly);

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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("pbebeneficiolist"), "", $this->TableVar, true);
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
        // PDFs enviados junto com o cadastro (opcional)
        $anexos = anexoPdfPrepararCadastroMultiplo();
        $this->AnexosPdfPendentes = $anexos["itens"];
        $this->AnexoPdfErro = $anexos["erro"];
        $this->AnexoPdfVinculo = $anexos["vinculo"];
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
