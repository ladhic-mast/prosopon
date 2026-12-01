<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PExPlanilhaView extends PExPlanilha
{
    use MessagesTrait;

    // Page ID
    public $PageID = "view";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_ex_planilha';

    // Page object name
    public $PageObjName = "PExPlanilhaView";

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

        // Table object (p_ex_planilha)
        if (!isset($GLOBALS["p_ex_planilha"]) || get_class($GLOBALS["p_ex_planilha"]) == PROJECT_NAMESPACE . "p_ex_planilha") {
            $GLOBALS["p_ex_planilha"] = &$this;
        }

        // Set up record key
        if (($keyValue = Get("idGeral") ?? Route("idGeral")) !== null) {
            $this->RecKey["idGeral"] = $keyValue;
        }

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

            // Handle modal response
            if ($this->IsModal) { // Show as modal
                $row = ["url" => GetUrl($url), "modal" => "1"];
                $pageName = GetPageName($url);
                if ($pageName != $this->getListUrl()) { // Not List page
                    $row["caption"] = $this->getModalCaption($pageName);
                    if ($pageName == "pexplanilhaview") {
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
        if (Get("idGeral") !== null) {
            if ($ExportFileName != "") {
                $ExportFileName .= "_";
            }
            $ExportFileName .= Get("idGeral");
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
        $this->idGeral->setVisibility();
        $this->ano->setVisibility();
        $this->seqAno->setVisibility();
        $this->observbenef->setVisibility();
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
        $this->benefDeliberacaoDescricao->setVisibility();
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
            if (($keyValue = Get("idGeral") ?? Route("idGeral")) !== null) {
                $this->idGeral->setQueryStringValue($keyValue);
                $this->RecKey["idGeral"] = $this->idGeral->QueryStringValue;
            } elseif (Post("idGeral") !== null) {
                $this->idGeral->setFormValue(Post("idGeral"));
                $this->RecKey["idGeral"] = $this->idGeral->FormValue;
            } elseif (IsApi() && ($keyValue = Key(0) ?? Route(2)) !== null) {
                $this->idGeral->setQueryStringValue($keyValue);
                $this->RecKey["idGeral"] = $this->idGeral->QueryStringValue;
            } elseif (!$loadCurrentRecord) {
                $returnUrl = "pexplanilhalist"; // Return to list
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
                            $returnUrl = "pexplanilhalist"; // No matching record, return to list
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
            $returnUrl = "pexplanilhalist"; // Not page request, return to list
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

            // observbenef
            $this->observbenef->ViewValue = $this->observbenef->CurrentValue;
            $this->observbenef->ViewCustomAttributes = "";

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

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->ViewValue = $this->benefDeliberacaoDescricao->CurrentValue;
            $this->benefDeliberacaoDescricao->ViewCustomAttributes = "";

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

            // seqAno
            $this->seqAno->LinkCustomAttributes = "";
            $this->seqAno->HrefValue = "";
            $this->seqAno->TooltipValue = "";

            // observbenef
            $this->observbenef->LinkCustomAttributes = "";
            $this->observbenef->HrefValue = "";
            $this->observbenef->TooltipValue = "";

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

            // numeroProcesso
            $this->numeroProcesso->LinkCustomAttributes = "";
            $this->numeroProcesso->HrefValue = "";
            $this->numeroProcesso->TooltipValue = "";

            // processoPai
            $this->processoPai->LinkCustomAttributes = "";
            $this->processoPai->HrefValue = "";
            $this->processoPai->TooltipValue = "";

            // comissao
            $this->comissao->LinkCustomAttributes = "";
            $this->comissao->HrefValue = "";
            $this->comissao->TooltipValue = "";

            // setor
            $this->setor->LinkCustomAttributes = "";
            $this->setor->HrefValue = "";
            $this->setor->TooltipValue = "";

            // nomeBenefPF
            $this->nomeBenefPF->LinkCustomAttributes = "";
            $this->nomeBenefPF->HrefValue = "";
            $this->nomeBenefPF->TooltipValue = "";

            // sexoBenefPF
            $this->sexoBenefPF->LinkCustomAttributes = "";
            $this->sexoBenefPF->HrefValue = "";
            $this->sexoBenefPF->TooltipValue = "";

            // institN1VinculPF
            $this->institN1VinculPF->LinkCustomAttributes = "";
            $this->institN1VinculPF->HrefValue = "";
            $this->institN1VinculPF->TooltipValue = "";

            // institN2VinculPF
            $this->institN2VinculPF->LinkCustomAttributes = "";
            $this->institN2VinculPF->HrefValue = "";
            $this->institN2VinculPF->TooltipValue = "";

            // institN3VinculPF
            $this->institN3VinculPF->LinkCustomAttributes = "";
            $this->institN3VinculPF->HrefValue = "";
            $this->institN3VinculPF->TooltipValue = "";

            // localizBrasilInstitVinculPF
            $this->localizBrasilInstitVinculPF->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculPF->HrefValue = "";
            $this->localizBrasilInstitVinculPF->TooltipValue = "";

            // localizExtInstitVinculPF
            $this->localizExtInstitVinculPF->LinkCustomAttributes = "";
            $this->localizExtInstitVinculPF->HrefValue = "";
            $this->localizExtInstitVinculPF->TooltipValue = "";

            // institN1BenefPJ
            $this->institN1BenefPJ->LinkCustomAttributes = "";
            $this->institN1BenefPJ->HrefValue = "";
            $this->institN1BenefPJ->TooltipValue = "";

            // institN2BenefPJ
            $this->institN2BenefPJ->LinkCustomAttributes = "";
            $this->institN2BenefPJ->HrefValue = "";
            $this->institN2BenefPJ->TooltipValue = "";

            // institN3BenefPJ
            $this->institN3BenefPJ->LinkCustomAttributes = "";
            $this->institN3BenefPJ->HrefValue = "";
            $this->institN3BenefPJ->TooltipValue = "";

            // localizBrasilInstitBenefPJ
            $this->localizBrasilInstitBenefPJ->LinkCustomAttributes = "";
            $this->localizBrasilInstitBenefPJ->HrefValue = "";
            $this->localizBrasilInstitBenefPJ->TooltipValue = "";

            // localizExtInstitBenefPJ
            $this->localizExtInstitBenefPJ->LinkCustomAttributes = "";
            $this->localizExtInstitBenefPJ->HrefValue = "";
            $this->localizExtInstitBenefPJ->TooltipValue = "";

            // nomeSolic
            $this->nomeSolic->LinkCustomAttributes = "";
            $this->nomeSolic->HrefValue = "";
            $this->nomeSolic->TooltipValue = "";

            // sexoSolic
            $this->sexoSolic->LinkCustomAttributes = "";
            $this->sexoSolic->HrefValue = "";
            $this->sexoSolic->TooltipValue = "";

            // institN1VinculSolic
            $this->institN1VinculSolic->LinkCustomAttributes = "";
            $this->institN1VinculSolic->HrefValue = "";
            $this->institN1VinculSolic->TooltipValue = "";

            // institN2VinculSolic
            $this->institN2VinculSolic->LinkCustomAttributes = "";
            $this->institN2VinculSolic->HrefValue = "";
            $this->institN2VinculSolic->TooltipValue = "";

            // institN3VinculSolic
            $this->institN3VinculSolic->LinkCustomAttributes = "";
            $this->institN3VinculSolic->HrefValue = "";
            $this->institN3VinculSolic->TooltipValue = "";

            // localizBrasilInstitVinculSolic
            $this->localizBrasilInstitVinculSolic->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculSolic->HrefValue = "";
            $this->localizBrasilInstitVinculSolic->TooltipValue = "";

            // localizExtInstitVinculSolic
            $this->localizExtInstitVinculSolic->LinkCustomAttributes = "";
            $this->localizExtInstitVinculSolic->HrefValue = "";
            $this->localizExtInstitVinculSolic->TooltipValue = "";

            // benefDeliberacaoTipo
            $this->benefDeliberacaoTipo->LinkCustomAttributes = "";
            $this->benefDeliberacaoTipo->HrefValue = "";
            $this->benefDeliberacaoTipo->TooltipValue = "";

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";
            $this->benefDeliberacaoDescricao->TooltipValue = "";

            // benefTipo
            $this->benefTipo->LinkCustomAttributes = "";
            $this->benefTipo->HrefValue = "";
            $this->benefTipo->TooltipValue = "";

            // benefBolsaCategoria
            $this->benefBolsaCategoria->LinkCustomAttributes = "";
            $this->benefBolsaCategoria->HrefValue = "";
            $this->benefBolsaCategoria->TooltipValue = "";

            // benefBolsaNivel
            $this->benefBolsaNivel->LinkCustomAttributes = "";
            $this->benefBolsaNivel->HrefValue = "";
            $this->benefBolsaNivel->TooltipValue = "";

            // benefAuxilioCategoria
            $this->benefAuxilioCategoria->LinkCustomAttributes = "";
            $this->benefAuxilioCategoria->HrefValue = "";
            $this->benefAuxilioCategoria->TooltipValue = "";

            // benefAuxilioNomeEvento
            $this->benefAuxilioNomeEvento->LinkCustomAttributes = "";
            $this->benefAuxilioNomeEvento->HrefValue = "";
            $this->benefAuxilioNomeEvento->TooltipValue = "";

            // benefQuantidade
            $this->benefQuantidade->LinkCustomAttributes = "";
            $this->benefQuantidade->HrefValue = "";
            $this->benefQuantidade->TooltipValue = "";

            // benefValorMensal
            $this->benefValorMensal->LinkCustomAttributes = "";
            $this->benefValorMensal->HrefValue = "";
            $this->benefValorMensal->TooltipValue = "";

            // benefComplementoMensal
            $this->benefComplementoMensal->LinkCustomAttributes = "";
            $this->benefComplementoMensal->HrefValue = "";
            $this->benefComplementoMensal->TooltipValue = "";

            // benefDuracao
            $this->benefDuracao->LinkCustomAttributes = "";
            $this->benefDuracao->HrefValue = "";
            $this->benefDuracao->TooltipValue = "";

            // benefBolsaMoeda
            $this->benefBolsaMoeda->LinkCustomAttributes = "";
            $this->benefBolsaMoeda->HrefValue = "";
            $this->benefBolsaMoeda->TooltipValue = "";

            // benefBolsaMontante
            $this->benefBolsaMontante->LinkCustomAttributes = "";
            $this->benefBolsaMontante->HrefValue = "";
            $this->benefBolsaMontante->TooltipValue = "";

            // benefAuxilioMoeda
            $this->benefAuxilioMoeda->LinkCustomAttributes = "";
            $this->benefAuxilioMoeda->HrefValue = "";
            $this->benefAuxilioMoeda->TooltipValue = "";

            // benefAuxilioMontante
            $this->benefAuxilioMontante->LinkCustomAttributes = "";
            $this->benefAuxilioMontante->HrefValue = "";
            $this->benefAuxilioMontante->TooltipValue = "";

            // nomeOrient
            $this->nomeOrient->LinkCustomAttributes = "";
            $this->nomeOrient->HrefValue = "";
            $this->nomeOrient->TooltipValue = "";

            // sexoOrient
            $this->sexoOrient->LinkCustomAttributes = "";
            $this->sexoOrient->HrefValue = "";
            $this->sexoOrient->TooltipValue = "";

            // institN1VinculOrient
            $this->institN1VinculOrient->LinkCustomAttributes = "";
            $this->institN1VinculOrient->HrefValue = "";
            $this->institN1VinculOrient->TooltipValue = "";

            // institN2VinculOrient
            $this->institN2VinculOrient->LinkCustomAttributes = "";
            $this->institN2VinculOrient->HrefValue = "";
            $this->institN2VinculOrient->TooltipValue = "";

            // institN3VinculOrient
            $this->institN3VinculOrient->LinkCustomAttributes = "";
            $this->institN3VinculOrient->HrefValue = "";
            $this->institN3VinculOrient->TooltipValue = "";

            // benefViagemBrasilOuExt
            $this->benefViagemBrasilOuExt->LinkCustomAttributes = "";
            $this->benefViagemBrasilOuExt->HrefValue = "";
            $this->benefViagemBrasilOuExt->TooltipValue = "";

            // localizBrasilInstitVinculOrient
            $this->localizBrasilInstitVinculOrient->LinkCustomAttributes = "";
            $this->localizBrasilInstitVinculOrient->HrefValue = "";
            $this->localizBrasilInstitVinculOrient->TooltipValue = "";

            // localizExtInstitVinculOrient
            $this->localizExtInstitVinculOrient->LinkCustomAttributes = "";
            $this->localizExtInstitVinculOrient->HrefValue = "";
            $this->localizExtInstitVinculOrient->TooltipValue = "";

            // benefViagemOrigemBrasilUF
            $this->benefViagemOrigemBrasilUF->LinkCustomAttributes = "";
            $this->benefViagemOrigemBrasilUF->HrefValue = "";
            $this->benefViagemOrigemBrasilUF->TooltipValue = "";

            // benefViagemOrigemBrasilCidade
            $this->benefViagemOrigemBrasilCidade->LinkCustomAttributes = "";
            $this->benefViagemOrigemBrasilCidade->HrefValue = "";
            $this->benefViagemOrigemBrasilCidade->TooltipValue = "";

            // benefViagemOrigemExtPais
            $this->benefViagemOrigemExtPais->LinkCustomAttributes = "";
            $this->benefViagemOrigemExtPais->HrefValue = "";
            $this->benefViagemOrigemExtPais->TooltipValue = "";

            // benefViagemOrigemExtCidade
            $this->benefViagemOrigemExtCidade->LinkCustomAttributes = "";
            $this->benefViagemOrigemExtCidade->HrefValue = "";
            $this->benefViagemOrigemExtCidade->TooltipValue = "";

            // benefViagemDestinoBrasilOuExt
            $this->benefViagemDestinoBrasilOuExt->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilOuExt->HrefValue = "";
            $this->benefViagemDestinoBrasilOuExt->TooltipValue = "";

            // benefViagemDestinoBrasilUF
            $this->benefViagemDestinoBrasilUF->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilUF->HrefValue = "";
            $this->benefViagemDestinoBrasilUF->TooltipValue = "";

            // benefViagemDestinoBrasilCidade
            $this->benefViagemDestinoBrasilCidade->LinkCustomAttributes = "";
            $this->benefViagemDestinoBrasilCidade->HrefValue = "";
            $this->benefViagemDestinoBrasilCidade->TooltipValue = "";

            // benefViagemDestinoExtPais
            $this->benefViagemDestinoExtPais->LinkCustomAttributes = "";
            $this->benefViagemDestinoExtPais->HrefValue = "";
            $this->benefViagemDestinoExtPais->TooltipValue = "";

            // benefViagemDestinoExtCidade
            $this->benefViagemDestinoExtCidade->LinkCustomAttributes = "";
            $this->benefViagemDestinoExtCidade->HrefValue = "";
            $this->benefViagemDestinoExtCidade->TooltipValue = "";

            // benefViagemTipoTrecho
            $this->benefViagemTipoTrecho->LinkCustomAttributes = "";
            $this->benefViagemTipoTrecho->HrefValue = "";
            $this->benefViagemTipoTrecho->TooltipValue = "";

            // benefViagemPassagemMoeda
            $this->benefViagemPassagemMoeda->LinkCustomAttributes = "";
            $this->benefViagemPassagemMoeda->HrefValue = "";
            $this->benefViagemPassagemMoeda->TooltipValue = "";

            // benefViagemPassagemValor
            $this->benefViagemPassagemValor->LinkCustomAttributes = "";
            $this->benefViagemPassagemValor->HrefValue = "";
            $this->benefViagemPassagemValor->TooltipValue = "";

            // institN1Visitada
            $this->institN1Visitada->LinkCustomAttributes = "";
            $this->institN1Visitada->HrefValue = "";
            $this->institN1Visitada->TooltipValue = "";

            // institN2Visitada
            $this->institN2Visitada->LinkCustomAttributes = "";
            $this->institN2Visitada->HrefValue = "";
            $this->institN2Visitada->TooltipValue = "";

            // institN3Visitada
            $this->institN3Visitada->LinkCustomAttributes = "";
            $this->institN3Visitada->HrefValue = "";
            $this->institN3Visitada->TooltipValue = "";

            // institVisitadaBrasilOuExt
            $this->institVisitadaBrasilOuExt->LinkCustomAttributes = "";
            $this->institVisitadaBrasilOuExt->HrefValue = "";
            $this->institVisitadaBrasilOuExt->TooltipValue = "";

            // institVisitadaBrasilCidade
            $this->institVisitadaBrasilCidade->LinkCustomAttributes = "";
            $this->institVisitadaBrasilCidade->HrefValue = "";
            $this->institVisitadaBrasilCidade->TooltipValue = "";

            // institVisitadaBrasilUF
            $this->institVisitadaBrasilUF->LinkCustomAttributes = "";
            $this->institVisitadaBrasilUF->HrefValue = "";
            $this->institVisitadaBrasilUF->TooltipValue = "";

            // institVisitadaExtPais
            $this->institVisitadaExtPais->LinkCustomAttributes = "";
            $this->institVisitadaExtPais->HrefValue = "";
            $this->institVisitadaExtPais->TooltipValue = "";

            // institVisitadaExtCidade
            $this->institVisitadaExtCidade->LinkCustomAttributes = "";
            $this->institVisitadaExtCidade->HrefValue = "";
            $this->institVisitadaExtCidade->TooltipValue = "";

            // institN1Ministrante
            $this->institN1Ministrante->LinkCustomAttributes = "";
            $this->institN1Ministrante->HrefValue = "";
            $this->institN1Ministrante->TooltipValue = "";

            // institN2Ministrante
            $this->institN2Ministrante->LinkCustomAttributes = "";
            $this->institN2Ministrante->HrefValue = "";
            $this->institN2Ministrante->TooltipValue = "";

            // institN3Ministrante
            $this->institN3Ministrante->LinkCustomAttributes = "";
            $this->institN3Ministrante->HrefValue = "";
            $this->institN3Ministrante->TooltipValue = "";

            // institMinistranteBrasilOuExt
            $this->institMinistranteBrasilOuExt->LinkCustomAttributes = "";
            $this->institMinistranteBrasilOuExt->HrefValue = "";
            $this->institMinistranteBrasilOuExt->TooltipValue = "";

            // institMinistranteBrasilUF
            $this->institMinistranteBrasilUF->LinkCustomAttributes = "";
            $this->institMinistranteBrasilUF->HrefValue = "";
            $this->institMinistranteBrasilUF->TooltipValue = "";

            // institMinistranteBrasilCidade
            $this->institMinistranteBrasilCidade->LinkCustomAttributes = "";
            $this->institMinistranteBrasilCidade->HrefValue = "";
            $this->institMinistranteBrasilCidade->TooltipValue = "";

            // institMinistranteExtPais
            $this->institMinistranteExtPais->LinkCustomAttributes = "";
            $this->institMinistranteExtPais->HrefValue = "";
            $this->institMinistranteExtPais->TooltipValue = "";

            // institMinistranteExtCidade
            $this->institMinistranteExtCidade->LinkCustomAttributes = "";
            $this->institMinistranteExtCidade->HrefValue = "";
            $this->institMinistranteExtCidade->TooltipValue = "";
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
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_ex_planilhaview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_ex_planilhaview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_ex_planilhaview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_ex_planilhaview" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-key="' . HtmlEncode(ArrayToJsonAttribute($this->RecKey)) . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("pexplanilhalist"), "", $this->TableVar, true);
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
