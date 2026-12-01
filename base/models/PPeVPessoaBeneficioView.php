<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Page class
 */
class PPeVPessoaBeneficioView extends PPeVPessoaBeneficio
{
    use MessagesTrait;

    // Page ID
    public $PageID = "view";

    // Project ID
    public $ProjectID = PROJECT_ID;

    // Table name
    public $TableName = 'p_pe_v_pessoa_beneficio';

    // Page object name
    public $PageObjName = "PPeVPessoaBeneficioView";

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

        // Table object (p_pe_v_pessoa_beneficio)
        if (!isset($GLOBALS["p_pe_v_pessoa_beneficio"]) || get_class($GLOBALS["p_pe_v_pessoa_beneficio"]) == PROJECT_NAMESPACE . "p_pe_v_pessoa_beneficio") {
            $GLOBALS["p_pe_v_pessoa_beneficio"] = &$this;
        }

        // Set up record key
        if (($keyValue = Get("idGeral") ?? Route("idGeral")) !== null) {
            $this->RecKey["idGeral"] = $keyValue;
        }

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
        global $OldSkipHeaderFooter, $SkipHeaderFooter;
        $SkipHeaderFooter = $OldSkipHeaderFooter;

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
                    if ($pageName == "ppevpessoabeneficioview") {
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
        global $OldSkipHeaderFooter, $SkipHeaderFooter;
        $OldSkipHeaderFooter = $SkipHeaderFooter;
        $SkipHeaderFooter = true;
        $this->idGeral->setVisibility();
        $this->idPessoa->setVisibility();
        $this->IDnumeroProcesso->setVisibility();
        $this->IDbenefTipo->setVisibility();
        $this->ano->setVisibility();
        $this->seqAno->setVisibility();
        $this->IDnumeroAta->setVisibility();
        $this->pagProcesso->setVisibility();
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
        $this->infoComplementar->setVisibility();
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

        // Check modal
        if ($this->IsModal) {
            $SkipHeaderFooter = true;
        }

        // Load current record
        $loadCurrentRecord = false;
        $returnUrl = "";
        $matchRecord = false;

        // Set up master/detail parameters
        $this->setupMasterParms();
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
                $returnUrl = "ppevpessoabeneficiolist"; // Return to list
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
                            $returnUrl = "ppevpessoabeneficiolist"; // No matching record, return to list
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
            $returnUrl = "ppevpessoabeneficiolist"; // Not page request, return to list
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
        $this->infoComplementar->setDbValue($row['infoComplementar']);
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
        $row['infoComplementar'] = $this->infoComplementar->DefaultValue;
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

        // idPessoa

        // IDnumeroProcesso

        // IDbenefTipo

        // ano

        // seqAno

        // IDnumeroAta

        // pagProcesso

        // IDnumeroProcessoPai

        // IDcomissao

        // IDsetor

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

        // infoComplementar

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

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->ViewValue = $this->benefDeliberacaoDescricao->CurrentValue;
            $this->benefDeliberacaoDescricao->ViewCustomAttributes = "";

            // infoComplementar
            $this->infoComplementar->ViewValue = $this->infoComplementar->CurrentValue;
            $this->infoComplementar->ViewCustomAttributes = "";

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

            // IDnumeroAta
            $this->IDnumeroAta->LinkCustomAttributes = "";
            $this->IDnumeroAta->HrefValue = "";
            $this->IDnumeroAta->TooltipValue = "";

            // pagProcesso
            $this->pagProcesso->LinkCustomAttributes = "";
            $this->pagProcesso->HrefValue = "";
            if (!$this->isExport()) {
                $this->pagProcesso->TooltipValue = $this->IDinstit_VinculPF->ViewValue != "" ? $this->IDinstit_VinculPF->ViewValue : $this->IDinstit_VinculPF->CurrentValue;
                if ($this->pagProcesso->HrefValue == "") {
                    $this->pagProcesso->HrefValue = "javascript:void(0);";
                }
                $this->pagProcesso->LinkAttrs->appendClass("ew-tooltip-link");
                $this->pagProcesso->LinkAttrs["data-tooltip-id"] = "tt_p_pe_v_pessoa_beneficio_x_pagProcesso";
                $this->pagProcesso->LinkAttrs["data-tooltip-width"] = $this->pagProcesso->TooltipWidth;
                $this->pagProcesso->LinkAttrs["data-bs-placement"] = IsRTL() ? "left" : "right";
            }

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
            if (!$this->isExport()) {
                $this->IDinstit_VinculPF->TooltipValue = $this->IDinstit_VinculPF->ViewValue != "" ? $this->IDinstit_VinculPF->ViewValue : $this->IDinstit_VinculPF->CurrentValue;
                if ($this->IDinstit_VinculPF->HrefValue == "") {
                    $this->IDinstit_VinculPF->HrefValue = "javascript:void(0);";
                }
                $this->IDinstit_VinculPF->LinkAttrs->appendClass("ew-tooltip-link");
                $this->IDinstit_VinculPF->LinkAttrs["data-tooltip-id"] = "tt_p_pe_v_pessoa_beneficio_x_IDinstit_VinculPF";
                $this->IDinstit_VinculPF->LinkAttrs["data-tooltip-width"] = $this->IDinstit_VinculPF->TooltipWidth;
                $this->IDinstit_VinculPF->LinkAttrs["data-bs-placement"] = IsRTL() ? "left" : "right";
            }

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
            if (!$this->isExport()) {
                $this->IDbenefDeliberacaoTipo->TooltipValue = strval($this->benefDeliberacaoDescricao->CurrentValue);
                if ($this->IDbenefDeliberacaoTipo->HrefValue == "") {
                    $this->IDbenefDeliberacaoTipo->HrefValue = "javascript:void(0);";
                }
                $this->IDbenefDeliberacaoTipo->LinkAttrs->appendClass("ew-tooltip-link");
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-tooltip-id"] = "tt_p_pe_v_pessoa_beneficio_x_IDbenefDeliberacaoTipo";
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-tooltip-width"] = $this->IDbenefDeliberacaoTipo->TooltipWidth;
                $this->IDbenefDeliberacaoTipo->LinkAttrs["data-bs-placement"] = IsRTL() ? "left" : "right";
            }

            // benefDeliberacaoDescricao
            $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
            $this->benefDeliberacaoDescricao->HrefValue = "";
            $this->benefDeliberacaoDescricao->TooltipValue = "";

            // infoComplementar
            $this->infoComplementar->LinkCustomAttributes = "";
            $this->infoComplementar->HrefValue = "";
            $this->infoComplementar->TooltipValue = "";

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
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" form=\"fp_pe_v_pessoa_beneficioview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"excel\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToExcel") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-excel\" title=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToExcelText")) . "\">" . $Language->phrase("ExportToExcel") . "</a>";
            }
        } elseif (SameText($type, "word")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" form=\"fp_pe_v_pessoa_beneficioview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"word\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToWord") . "</button>";
            } else {
                return "<a href=\"$exportUrl\" class=\"btn btn-default ew-export-link ew-word\" title=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToWordText")) . "\">" . $Language->phrase("ExportToWord") . "</a>";
            }
        } elseif (SameText($type, "pdf")) {
            if ($custom) {
                return "<button type=\"button\" class=\"btn btn-default ew-export-link ew-pdf\" title=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" data-caption=\"" . HtmlEncode($Language->phrase("ExportToPdfText")) . "\" form=\"fp_pe_v_pessoa_beneficioview\" data-url=\"$exportUrl\" data-ew-action=\"export\" data-export=\"pdf\" data-custom=\"true\" data-export-selected=\"false\">" . $Language->phrase("ExportToPdf") . "</button>";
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
            return '<button type="button" class="btn btn-default ew-export-link ew-email" title="' . $Language->phrase("ExportToEmailText") . '" data-caption="' . $Language->phrase("ExportToEmailText") . '" form="fp_pe_v_pessoa_beneficioview" data-ew-action="email" data-hdr="' . $Language->phrase("ExportToEmailText") . '" data-key="' . HtmlEncode(ArrayToJsonAttribute($this->RecKey)) . '" data-sel="false"' . $url . '>' . $Language->phrase("ExportToEmail") . '</button>';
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
        $item->Visible = false;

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

    // Set up master/detail based on QueryString
    protected function setupMasterParms()
    {
        $validMaster = false;
        // Get the keys for master table
        if (($master = Get(Config("TABLE_SHOW_MASTER"), Get(Config("TABLE_MASTER")))) !== null) {
            $masterTblVar = $master;
            if ($masterTblVar == "") {
                $validMaster = true;
                $this->DbMasterFilter = "";
                $this->DbDetailFilter = "";
            }
            if ($masterTblVar == "p_pe_v_pessoa_info") {
                $validMaster = true;
                $masterTbl = Container("p_pe_v_pessoa_info");
                if (($parm = Get("fk_idPessoa", Get("idPessoa"))) !== null) {
                    $masterTbl->idPessoa->setQueryStringValue($parm);
                    $this->idPessoa->setQueryStringValue($masterTbl->idPessoa->QueryStringValue);
                    $this->idPessoa->setSessionValue($this->idPessoa->QueryStringValue);
                    if (!is_numeric($masterTbl->idPessoa->QueryStringValue)) {
                        $validMaster = false;
                    }
                } else {
                    $validMaster = false;
                }
            }
        } elseif (($master = Post(Config("TABLE_SHOW_MASTER"), Post(Config("TABLE_MASTER")))) !== null) {
            $masterTblVar = $master;
            if ($masterTblVar == "") {
                    $validMaster = true;
                    $this->DbMasterFilter = "";
                    $this->DbDetailFilter = "";
            }
            if ($masterTblVar == "p_pe_v_pessoa_info") {
                $validMaster = true;
                $masterTbl = Container("p_pe_v_pessoa_info");
                if (($parm = Post("fk_idPessoa", Post("idPessoa"))) !== null) {
                    $masterTbl->idPessoa->setFormValue($parm);
                    $this->idPessoa->setFormValue($masterTbl->idPessoa->FormValue);
                    $this->idPessoa->setSessionValue($this->idPessoa->FormValue);
                    if (!is_numeric($masterTbl->idPessoa->FormValue)) {
                        $validMaster = false;
                    }
                } else {
                    $validMaster = false;
                }
            }
        }
        if ($validMaster) {
            // Save current master table
            $this->setCurrentMasterTable($masterTblVar);
            $this->setSessionWhere($this->getDetailFilterFromSession());

            // Reset start record counter (new master key)
            if (!$this->isAddOrEdit()) {
                $this->StartRecord = 1;
                $this->setStartRecordNumber($this->StartRecord);
            }

            // Clear previous master key from Session
            if ($masterTblVar != "p_pe_v_pessoa_info") {
                if ($this->idPessoa->CurrentValue == "") {
                    $this->idPessoa->setSessionValue("");
                }
            }
        }
        $this->DbMasterFilter = $this->getMasterFilterFromSession(); // Get master filter from session
        $this->DbDetailFilter = $this->getDetailFilterFromSession(); // Get detail filter from session
    }

    // Set up Breadcrumb
    protected function setupBreadcrumb()
    {
        global $Breadcrumb, $Language;
        $Breadcrumb = new Breadcrumb("index");
        $url = CurrentUrl();
        $Breadcrumb->add("list", $this->TableVar, $this->addMasterUrl("ppevpessoabeneficiolist"), "", $this->TableVar, true);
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
        //$header="<button onclick='history.back()'>Voltar aos PROCESSOS</button>";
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
