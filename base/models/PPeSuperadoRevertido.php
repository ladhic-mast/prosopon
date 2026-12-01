<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_pe_superado_revertido
 */
class PPeSuperadoRevertido extends DbTable
{
    protected $SqlFrom = "";
    protected $SqlSelect = null;
    protected $SqlSelectList = null;
    protected $SqlWhere = "";
    protected $SqlGroupBy = "";
    protected $SqlHaving = "";
    protected $SqlOrderBy = "";
    public $UseSessionForListSql = true;

    // Column CSS classes
    public $LeftColumnClass = "col-sm-2 col-form-label ew-label";
    public $RightColumnClass = "col-sm-10";
    public $OffsetColumnClass = "col-sm-10 offset-sm-2";
    public $TableLeftColumnClass = "w-col-2";

    // Export
    public $ExportDoc;

    // Fields
    public $idRevertido;
    public $idSuperado;
    public $idPessoa;
    public $idPessoaOri;
    public $nmPessoaOri;
    public $por;
    public $quando;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_pe_superado_revertido';
        $this->TableName = 'p_pe_superado_revertido';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_pe_superado_revertido`";
        $this->Dbid = 'DB';
        $this->ExportAll = true;
        $this->ExportPageBreakCount = 0; // Page break per every n record (PDF only)
        $this->ExportPageOrientation = "portrait"; // Page orientation (PDF only)
        $this->ExportPageSize = "a4"; // Page size (PDF only)
        $this->ExportExcelPageOrientation = ""; // Page orientation (PhpSpreadsheet only)
        $this->ExportExcelPageSize = ""; // Page size (PhpSpreadsheet only)
        $this->ExportWordVersion = 12; // Word version (PHPWord only)
        $this->ExportWordPageOrientation = "portrait"; // Page orientation (PHPWord only)
        $this->ExportWordPageSize = "A4"; // Page orientation (PHPWord only)
        $this->ExportWordColumnWidth = null; // Cell width (PHPWord only)
        $this->DetailAdd = false; // Allow detail add
        $this->DetailEdit = false; // Allow detail edit
        $this->DetailView = false; // Allow detail view
        $this->ShowMultipleDetails = false; // Show multiple details
        $this->GridAddRowCount = 5;
        $this->AllowAddDeleteRow = true; // Allow add/delete row
        $this->UserIDAllowSecurity = Config("DEFAULT_USER_ID_ALLOW_SECURITY"); // Default User ID allowed permissions
        $this->BasicSearch = new BasicSearch($this->TableVar);

        // idRevertido
        $this->idRevertido = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_idRevertido',
            'idRevertido',
            '`idRevertido`',
            '`idRevertido`',
            3,
            11,
            -1,
            false,
            '`idRevertido`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->idRevertido->InputTextType = "text";
        $this->idRevertido->IsAutoIncrement = true; // Autoincrement field
        $this->idRevertido->IsPrimaryKey = true; // Primary key field
        $this->idRevertido->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idRevertido'] = &$this->idRevertido;

        // idSuperado
        $this->idSuperado = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_idSuperado',
            'idSuperado',
            '`idSuperado`',
            '`idSuperado`',
            3,
            11,
            -1,
            false,
            '`idSuperado`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idSuperado->InputTextType = "text";
        $this->idSuperado->Nullable = false; // NOT NULL field
        $this->idSuperado->Required = true; // Required field
        $this->idSuperado->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idSuperado'] = &$this->idSuperado;

        // idPessoa
        $this->idPessoa = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_idPessoa',
            'idPessoa',
            '`idPessoa`',
            '`idPessoa`',
            3,
            11,
            -1,
            false,
            '`idPessoa`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idPessoa->InputTextType = "text";
        $this->idPessoa->Nullable = false; // NOT NULL field
        $this->idPessoa->Required = true; // Required field
        $this->idPessoa->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPessoa'] = &$this->idPessoa;

        // idPessoaOri
        $this->idPessoaOri = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_idPessoaOri',
            'idPessoaOri',
            '`idPessoaOri`',
            '`idPessoaOri`',
            3,
            11,
            -1,
            false,
            '`idPessoaOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idPessoaOri->InputTextType = "text";
        $this->idPessoaOri->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPessoaOri'] = &$this->idPessoaOri;

        // nmPessoaOri
        $this->nmPessoaOri = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_nmPessoaOri',
            'nmPessoaOri',
            '`nmPessoaOri`',
            '`nmPessoaOri`',
            200,
            150,
            -1,
            false,
            '`nmPessoaOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmPessoaOri->InputTextType = "text";
        $this->nmPessoaOri->Nullable = false; // NOT NULL field
        $this->nmPessoaOri->Required = true; // Required field
        $this->Fields['nmPessoaOri'] = &$this->nmPessoaOri;

        // por
        $this->por = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_por',
            'por',
            '`por`',
            '`por`',
            200,
            30,
            -1,
            false,
            '`por`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->por->InputTextType = "text";
        $this->por->Nullable = false; // NOT NULL field
        $this->por->Required = true; // Required field
        $this->Fields['por'] = &$this->por;

        // quando
        $this->quando = new DbField(
            'p_pe_superado_revertido',
            'p_pe_superado_revertido',
            'x_quando',
            'quando',
            '`quando`',
            CastDateFieldForLike("`quando`", 0, "DB"),
            135,
            19,
            0,
            false,
            '`quando`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->quando->InputTextType = "text";
        $this->quando->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fields['quando'] = &$this->quando;

        // Add Doctrine Cache
        $this->Cache = new ArrayCache();
        $this->CacheProfile = new \Doctrine\DBAL\Cache\QueryCacheProfile(0, $this->TableVar);
    }

    // Field Visibility
    public function getFieldVisibility($fldParm)
    {
        global $Security;
        return $this->$fldParm->Visible; // Returns original value
    }

    // Set left column class (must be predefined col-*-* classes of Bootstrap grid system)
    public function setLeftColumnClass($class)
    {
        if (preg_match('/^col\-(\w+)\-(\d+)$/', $class, $match)) {
            $this->LeftColumnClass = $class . " col-form-label ew-label";
            $this->RightColumnClass = "col-" . $match[1] . "-" . strval(12 - (int)$match[2]);
            $this->OffsetColumnClass = $this->RightColumnClass . " " . str_replace("col-", "offset-", $class);
            $this->TableLeftColumnClass = preg_replace('/^col-\w+-(\d+)$/', "w-col-$1", $class); // Change to w-col-*
        }
    }

    // Single column sort
    public function updateSort(&$fld)
    {
        if ($this->CurrentOrder == $fld->Name) {
            $sortField = $fld->Expression;
            $lastSort = $fld->getSort();
            if (in_array($this->CurrentOrderType, ["ASC", "DESC", "NO"])) {
                $curSort = $this->CurrentOrderType;
            } else {
                $curSort = $lastSort;
            }
            $orderBy = in_array($curSort, ["ASC", "DESC"]) ? $sortField . " " . $curSort : "";
            $this->setSessionOrderBy($orderBy); // Save to Session
        }
    }

    // Update field sort
    public function updateFieldSort()
    {
        $orderBy = $this->getSessionOrderBy(); // Get ORDER BY from Session
        $flds = GetSortFields($orderBy);
        foreach ($this->Fields as $field) {
            $fldSort = "";
            foreach ($flds as $fld) {
                if ($fld[0] == $field->Expression || $fld[0] == $field->VirtualExpression) {
                    $fldSort = $fld[1];
                }
            }
            $field->setSort($fldSort);
        }
    }

    // Table level SQL
    public function getSqlFrom() // From
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_pe_superado_revertido`";
    }

    public function sqlFrom() // For backward compatibility
    {
        return $this->getSqlFrom();
    }

    public function setSqlFrom($v)
    {
        $this->SqlFrom = $v;
    }

    public function getSqlSelect() // Select
    {
        return $this->SqlSelect ?? $this->getQueryBuilder()->select("*");
    }

    public function sqlSelect() // For backward compatibility
    {
        return $this->getSqlSelect();
    }

    public function setSqlSelect($v)
    {
        $this->SqlSelect = $v;
    }

    public function getSqlWhere() // Where
    {
        $where = ($this->SqlWhere != "") ? $this->SqlWhere : "";
        $this->DefaultFilter = "";
        AddFilter($where, $this->DefaultFilter);
        return $where;
    }

    public function sqlWhere() // For backward compatibility
    {
        return $this->getSqlWhere();
    }

    public function setSqlWhere($v)
    {
        $this->SqlWhere = $v;
    }

    public function getSqlGroupBy() // Group By
    {
        return ($this->SqlGroupBy != "") ? $this->SqlGroupBy : "";
    }

    public function sqlGroupBy() // For backward compatibility
    {
        return $this->getSqlGroupBy();
    }

    public function setSqlGroupBy($v)
    {
        $this->SqlGroupBy = $v;
    }

    public function getSqlHaving() // Having
    {
        return ($this->SqlHaving != "") ? $this->SqlHaving : "";
    }

    public function sqlHaving() // For backward compatibility
    {
        return $this->getSqlHaving();
    }

    public function setSqlHaving($v)
    {
        $this->SqlHaving = $v;
    }

    public function getSqlOrderBy() // Order By
    {
        return ($this->SqlOrderBy != "") ? $this->SqlOrderBy : "";
    }

    public function sqlOrderBy() // For backward compatibility
    {
        return $this->getSqlOrderBy();
    }

    public function setSqlOrderBy($v)
    {
        $this->SqlOrderBy = $v;
    }

    // Apply User ID filters
    public function applyUserIDFilters($filter, $id = "")
    {
        return $filter;
    }

    // Check if User ID security allows view all
    public function userIDAllow($id = "")
    {
        $allow = $this->UserIDAllowSecurity;
        switch ($id) {
            case "add":
            case "copy":
            case "gridadd":
            case "register":
            case "addopt":
                return (($allow & 1) == 1);
            case "edit":
            case "gridedit":
            case "update":
            case "changepassword":
            case "resetpassword":
                return (($allow & 4) == 4);
            case "delete":
                return (($allow & 2) == 2);
            case "view":
                return (($allow & 32) == 32);
            case "search":
                return (($allow & 64) == 64);
            case "lookup":
                return (($allow & 256) == 256);
            default:
                return (($allow & 8) == 8);
        }
    }

    /**
     * Get record count
     *
     * @param string|QueryBuilder $sql SQL or QueryBuilder
     * @param mixed $c Connection
     * @return int
     */
    public function getRecordCount($sql, $c = null)
    {
        $cnt = -1;
        $rs = null;
        if ($sql instanceof QueryBuilder) { // Query builder
            $sqlwrk = clone $sql;
            $sqlwrk = $sqlwrk->resetQueryPart("orderBy")->getSQL();
        } else {
            $sqlwrk = $sql;
        }
        $pattern = '/^SELECT\s([\s\S]+)\sFROM\s/i';
        // Skip Custom View / SubQuery / SELECT DISTINCT / ORDER BY
        if (
            ($this->TableType == 'TABLE' || $this->TableType == 'VIEW' || $this->TableType == 'LINKTABLE') &&
            preg_match($pattern, $sqlwrk) && !preg_match('/\(\s*(SELECT[^)]+)\)/i', $sqlwrk) &&
            !preg_match('/^\s*select\s+distinct\s+/i', $sqlwrk) && !preg_match('/\s+order\s+by\s+/i', $sqlwrk)
        ) {
            $sqlwrk = "SELECT COUNT(*) FROM " . preg_replace($pattern, "", $sqlwrk);
        } else {
            $sqlwrk = "SELECT COUNT(*) FROM (" . $sqlwrk . ") COUNT_TABLE";
        }
        $conn = $c ?? $this->getConnection();
        $cnt = $conn->fetchOne($sqlwrk);
        if ($cnt !== false) {
            return (int)$cnt;
        }

        // Unable to get count by SELECT COUNT(*), execute the SQL to get record count directly
        return ExecuteRecordCount($sql, $conn);
    }

    // Get SQL
    public function getSql($where, $orderBy = "")
    {
        return $this->buildSelectSql(
            $this->getSqlSelect(),
            $this->getSqlFrom(),
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $where,
            $orderBy
        )->getSQL();
    }

    // Table SQL
    public function getCurrentSql()
    {
        $filter = $this->CurrentFilter;
        $filter = $this->applyUserIDFilters($filter);
        $sort = $this->getSessionOrderBy();
        return $this->getSql($filter, $sort);
    }

    /**
     * Table SQL with List page filter
     *
     * @return QueryBuilder
     */
    public function getListSql()
    {
        $filter = $this->UseSessionForListSql ? $this->getSessionWhere() : "";
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $select = $this->getSqlSelect();
        $from = $this->getSqlFrom();
        $sort = $this->UseSessionForListSql ? $this->getSessionOrderBy() : "";
        $this->Sort = $sort;
        return $this->buildSelectSql(
            $select,
            $from,
            $this->getSqlWhere(),
            $this->getSqlGroupBy(),
            $this->getSqlHaving(),
            $this->getSqlOrderBy(),
            $filter,
            $sort
        );
    }

    // Get ORDER BY clause
    public function getOrderBy()
    {
        $orderBy = $this->getSqlOrderBy();
        $sort = $this->getSessionOrderBy();
        if ($orderBy != "" && $sort != "") {
            $orderBy .= ", " . $sort;
        } elseif ($sort != "") {
            $orderBy = $sort;
        }
        return $orderBy;
    }

    // Get record count based on filter (for detail record count in master table pages)
    public function loadRecordCount($filter)
    {
        $origFilter = $this->CurrentFilter;
        $this->CurrentFilter = $filter;
        $this->recordsetSelecting($this->CurrentFilter);
        $select = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlGroupBy() : "";
        $having = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $this->CurrentFilter, "");
        $cnt = $this->getRecordCount($sql);
        $this->CurrentFilter = $origFilter;
        return $cnt;
    }

    // Get record count (for current List page)
    public function listRecordCount()
    {
        $filter = $this->getSessionWhere();
        AddFilter($filter, $this->CurrentFilter);
        $filter = $this->applyUserIDFilters($filter);
        $this->recordsetSelecting($filter);
        $select = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlSelect() : $this->getQueryBuilder()->select("*");
        $groupBy = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlGroupBy() : "";
        $having = $this->TableType == 'CUSTOMVIEW' ? $this->getSqlHaving() : "";
        $sql = $this->buildSelectSql($select, $this->getSqlFrom(), $this->getSqlWhere(), $groupBy, $having, "", $filter, "");
        $cnt = $this->getRecordCount($sql);
        return $cnt;
    }

    /**
     * INSERT statement
     *
     * @param mixed $rs
     * @return QueryBuilder
     */
    public function insertSql(&$rs)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->insert($this->UpdateTable);
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom) {
                continue;
            }
            $type = GetParameterType($this->Fields[$name], $value, $this->Dbid);
            $queryBuilder->setValue($this->Fields[$name]->Expression, $queryBuilder->createPositionalParameter($value, $type));
        }
        return $queryBuilder;
    }

    // Insert
    public function insert(&$rs)
    {
        $conn = $this->getConnection();
        $success = $this->insertSql($rs)->execute();
        if ($success) {
            // Get insert id if necessary
            $this->idRevertido->setDbValue($conn->lastInsertId());
            $rs['idRevertido'] = $this->idRevertido->DbValue;
        }
        return $success;
    }

    /**
     * UPDATE statement
     *
     * @param array $rs Data to be updated
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function updateSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->update($this->UpdateTable);
        foreach ($rs as $name => $value) {
            if (!isset($this->Fields[$name]) || $this->Fields[$name]->IsCustom || $this->Fields[$name]->IsAutoIncrement) {
                continue;
            }
            $type = GetParameterType($this->Fields[$name], $value, $this->Dbid);
            $queryBuilder->set($this->Fields[$name]->Expression, $queryBuilder->createPositionalParameter($value, $type));
        }
        $filter = ($curfilter) ? $this->CurrentFilter : "";
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        AddFilter($filter, $where);
        if ($filter != "") {
            $queryBuilder->where($filter);
        }
        return $queryBuilder;
    }

    // Update
    public function update(&$rs, $where = "", $rsold = null, $curfilter = true)
    {
        // If no field is updated, execute may return 0. Treat as success
        $success = $this->updateSql($rs, $where, $curfilter)->execute();
        $success = ($success > 0) ? $success : true;
        return $success;
    }

    /**
     * DELETE statement
     *
     * @param array $rs Key values
     * @param string|array $where WHERE clause
     * @param string $curfilter Filter
     * @return QueryBuilder
     */
    public function deleteSql(&$rs, $where = "", $curfilter = true)
    {
        $queryBuilder = $this->getQueryBuilder();
        $queryBuilder->delete($this->UpdateTable);
        if (is_array($where)) {
            $where = $this->arrayToFilter($where);
        }
        if ($rs) {
            if (array_key_exists('idRevertido', $rs)) {
                AddFilter($where, QuotedName('idRevertido', $this->Dbid) . '=' . QuotedValue($rs['idRevertido'], $this->idRevertido->DataType, $this->Dbid));
            }
        }
        $filter = ($curfilter) ? $this->CurrentFilter : "";
        AddFilter($filter, $where);
        return $queryBuilder->where($filter != "" ? $filter : "0=1");
    }

    // Delete
    public function delete(&$rs, $where = "", $curfilter = false)
    {
        $success = true;
        if ($success) {
            $success = $this->deleteSql($rs, $where, $curfilter)->execute();
        }
        return $success;
    }

    // Load DbValue from recordset or array
    protected function loadDbValues($row)
    {
        if (!is_array($row)) {
            return;
        }
        $this->idRevertido->DbValue = $row['idRevertido'];
        $this->idSuperado->DbValue = $row['idSuperado'];
        $this->idPessoa->DbValue = $row['idPessoa'];
        $this->idPessoaOri->DbValue = $row['idPessoaOri'];
        $this->nmPessoaOri->DbValue = $row['nmPessoaOri'];
        $this->por->DbValue = $row['por'];
        $this->quando->DbValue = $row['quando'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`idRevertido` = @idRevertido@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idRevertido->CurrentValue : $this->idRevertido->OldValue;
        if (EmptyValue($val)) {
            return "";
        } else {
            $keys[] = $val;
        }
        return implode(Config("COMPOSITE_KEY_SEPARATOR"), $keys);
    }

    // Set Key
    public function setKey($key, $current = false)
    {
        $this->OldKey = strval($key);
        $keys = explode(Config("COMPOSITE_KEY_SEPARATOR"), $this->OldKey);
        if (count($keys) == 1) {
            if ($current) {
                $this->idRevertido->CurrentValue = $keys[0];
            } else {
                $this->idRevertido->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idRevertido', $row) ? $row['idRevertido'] : null;
        } else {
            $val = $this->idRevertido->OldValue !== null ? $this->idRevertido->OldValue : $this->idRevertido->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idRevertido@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
        }
        return $keyFilter;
    }

    // Return page URL
    public function getReturnUrl()
    {
        $referUrl = ReferUrl();
        $referPageName = ReferPageName();
        $name = PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL");
        // Get referer URL automatically
        if ($referUrl != "" && $referPageName != CurrentPageName() && $referPageName != "login") { // Referer not same page or login page
            $_SESSION[$name] = $referUrl; // Save to Session
        }
        return $_SESSION[$name] ?? GetUrl("ppesuperadorevertidolist");
    }

    // Set return page URL
    public function setReturnUrl($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_RETURN_URL")] = $v;
    }

    // Get modal caption
    public function getModalCaption($pageName)
    {
        global $Language;
        if ($pageName == "ppesuperadorevertidoview") {
            return $Language->phrase("View");
        } elseif ($pageName == "ppesuperadorevertidoedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "ppesuperadorevertidoadd") {
            return $Language->phrase("Add");
        } else {
            return "";
        }
    }

    // API page name
    public function getApiPageName($action)
    {
        switch (strtolower($action)) {
            case Config("API_VIEW_ACTION"):
                return "PPeSuperadoRevertidoView";
            case Config("API_ADD_ACTION"):
                return "PPeSuperadoRevertidoAdd";
            case Config("API_EDIT_ACTION"):
                return "PPeSuperadoRevertidoEdit";
            case Config("API_DELETE_ACTION"):
                return "PPeSuperadoRevertidoDelete";
            case Config("API_LIST_ACTION"):
                return "PPeSuperadoRevertidoList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "ppesuperadorevertidolist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ppesuperadorevertidoview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppesuperadorevertidoview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ppesuperadorevertidoadd?" . $this->getUrlParm($parm);
        } else {
            $url = "ppesuperadorevertidoadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("ppesuperadorevertidoedit", $this->getUrlParm($parm));
        return $this->addMasterUrl($url);
    }

    // Inline edit URL
    public function getInlineEditUrl()
    {
        $url = $this->keyUrl(CurrentPageName(), $this->getUrlParm("action=edit"));
        return $this->addMasterUrl($url);
    }

    // Copy URL
    public function getCopyUrl($parm = "")
    {
        $url = $this->keyUrl("ppesuperadorevertidoadd", $this->getUrlParm($parm));
        return $this->addMasterUrl($url);
    }

    // Inline copy URL
    public function getInlineCopyUrl()
    {
        $url = $this->keyUrl(CurrentPageName(), $this->getUrlParm("action=copy"));
        return $this->addMasterUrl($url);
    }

    // Delete URL
    public function getDeleteUrl()
    {
        return $this->keyUrl("ppesuperadorevertidodelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idRevertido\":" . JsonEncode($this->idRevertido->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idRevertido->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idRevertido->CurrentValue);
        } else {
            return "javascript:ew.alert(ew.language.phrase('InvalidRecord'));";
        }
        if ($parm != "") {
            $url .= "?" . $parm;
        }
        return $url;
    }

    // Render sort
    public function renderFieldHeader($fld)
    {
        global $Security, $Language;
        $sortUrl = "";
        $attrs = "";
        if ($fld->Sortable) {
            $sortUrl = $this->sortUrl($fld);
            $attrs = ' role="button" data-sort-url="' . $sortUrl . '" data-sort-type="1"';
        }
        $html = '<div class="ew-table-header-caption"' . $attrs . '>' . $fld->caption() . '</div>';
        if ($sortUrl) {
            $html .= '<div class="ew-table-header-sort">' . $fld->getSortIcon() . '</div>';
        }
        if ($fld->UseFilter && $Security->canSearch()) {
            $html .= '<div class="ew-filter-dropdown-btn" data-ew-action="filter" data-table="' . $fld->TableVar . '" data-field="' . $fld->FieldVar .
                '"><div class="ew-table-header-filter" role="button" aria-haspopup="true">' . $Language->phrase("Filter") . '</div></div>';
        }
        $html = '<div class="ew-table-header-btn">' . $html . '</div>';
        if ($this->UseCustomTemplate) {
            $scriptId = str_replace("{id}", $fld->TableVar . "_" . $fld->Param, "tpc_{id}");
            $html = '<template id="' . $scriptId . '">' . $html . '</template>';
        }
        return $html;
    }

    // Sort URL
    public function sortUrl($fld)
    {
        if (
            $this->CurrentAction || $this->isExport() ||
            in_array($fld->Type, [128, 204, 205])
        ) { // Unsortable data type
                return "";
        } elseif ($fld->Sortable) {
            $urlParm = $this->getUrlParm("order=" . urlencode($fld->Name) . "&amp;ordertype=" . $fld->getNextSort());
            return $this->addMasterUrl(CurrentPageName() . "?" . $urlParm);
        } else {
            return "";
        }
    }

    // Get record keys from Post/Get/Session
    public function getRecordKeys()
    {
        $arKeys = [];
        $arKey = [];
        if (Param("key_m") !== null) {
            $arKeys = Param("key_m");
            $cnt = count($arKeys);
        } else {
            if (($keyValue = Param("idRevertido") ?? Route("idRevertido")) !== null) {
                $arKeys[] = $keyValue;
            } elseif (IsApi() && (($keyValue = Key(0) ?? Route(2)) !== null)) {
                $arKeys[] = $keyValue;
            } else {
                $arKeys = null; // Do not setup
            }

            //return $arKeys; // Do not return yet, so the values will also be checked by the following code
        }
        // Check keys
        $ar = [];
        if (is_array($arKeys)) {
            foreach ($arKeys as $key) {
                if (!is_numeric($key)) {
                    continue;
                }
                $ar[] = $key;
            }
        }
        return $ar;
    }

    // Get filter from record keys
    public function getFilterFromRecordKeys($setCurrent = true)
    {
        $arKeys = $this->getRecordKeys();
        $keyFilter = "";
        foreach ($arKeys as $key) {
            if ($keyFilter != "") {
                $keyFilter .= " OR ";
            }
            if ($setCurrent) {
                $this->idRevertido->CurrentValue = $key;
            } else {
                $this->idRevertido->OldValue = $key;
            }
            $keyFilter .= "(" . $this->getRecordFilter() . ")";
        }
        return $keyFilter;
    }

    // Load recordset based on filter
    public function loadRs($filter)
    {
        $sql = $this->getSql($filter); // Set up filter (WHERE Clause)
        $conn = $this->getConnection();
        return $conn->executeQuery($sql);
    }

    // Load row values from record
    public function loadListRowValues(&$rs)
    {
        if (is_array($rs)) {
            $row = $rs;
        } elseif ($rs && property_exists($rs, "fields")) { // Recordset
            $row = $rs->fields;
        } else {
            return;
        }
        $this->idRevertido->setDbValue($row['idRevertido']);
        $this->idSuperado->setDbValue($row['idSuperado']);
        $this->idPessoa->setDbValue($row['idPessoa']);
        $this->idPessoaOri->setDbValue($row['idPessoaOri']);
        $this->nmPessoaOri->setDbValue($row['nmPessoaOri']);
        $this->por->setDbValue($row['por']);
        $this->quando->setDbValue($row['quando']);
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // idRevertido

        // idSuperado

        // idPessoa

        // idPessoaOri

        // nmPessoaOri

        // por

        // quando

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
        $this->idRevertido->TooltipValue = "";

        // idSuperado
        $this->idSuperado->LinkCustomAttributes = "";
        $this->idSuperado->HrefValue = "";
        $this->idSuperado->TooltipValue = "";

        // idPessoa
        $this->idPessoa->LinkCustomAttributes = "";
        $this->idPessoa->HrefValue = "";
        $this->idPessoa->TooltipValue = "";

        // idPessoaOri
        $this->idPessoaOri->LinkCustomAttributes = "";
        $this->idPessoaOri->HrefValue = "";
        $this->idPessoaOri->TooltipValue = "";

        // nmPessoaOri
        $this->nmPessoaOri->LinkCustomAttributes = "";
        $this->nmPessoaOri->HrefValue = "";
        $this->nmPessoaOri->TooltipValue = "";

        // por
        $this->por->LinkCustomAttributes = "";
        $this->por->HrefValue = "";
        $this->por->TooltipValue = "";

        // quando
        $this->quando->LinkCustomAttributes = "";
        $this->quando->HrefValue = "";
        $this->quando->TooltipValue = "";

        // Call Row Rendered event
        $this->rowRendered();

        // Save data for Custom Template
        $this->Rows[] = $this->customTemplateFieldValues();
    }

    // Render edit row values
    public function renderEditRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // idRevertido
        $this->idRevertido->setupEditAttributes();
        $this->idRevertido->EditCustomAttributes = "";
        $this->idRevertido->EditValue = $this->idRevertido->CurrentValue;
        $this->idRevertido->ViewCustomAttributes = "";

        // idSuperado
        $this->idSuperado->setupEditAttributes();
        $this->idSuperado->EditCustomAttributes = "";
        $this->idSuperado->EditValue = $this->idSuperado->CurrentValue;
        if (strval($this->idSuperado->EditValue) != "" && is_numeric($this->idSuperado->EditValue)) {
            $this->idSuperado->EditValue = FormatNumber($this->idSuperado->EditValue, null);
        }

        // idPessoa
        $this->idPessoa->setupEditAttributes();
        $this->idPessoa->EditCustomAttributes = "";
        $this->idPessoa->EditValue = $this->idPessoa->CurrentValue;
        if (strval($this->idPessoa->EditValue) != "" && is_numeric($this->idPessoa->EditValue)) {
            $this->idPessoa->EditValue = FormatNumber($this->idPessoa->EditValue, null);
        }

        // idPessoaOri
        $this->idPessoaOri->setupEditAttributes();
        $this->idPessoaOri->EditCustomAttributes = "";
        $this->idPessoaOri->EditValue = $this->idPessoaOri->CurrentValue;
        if (strval($this->idPessoaOri->EditValue) != "" && is_numeric($this->idPessoaOri->EditValue)) {
            $this->idPessoaOri->EditValue = FormatNumber($this->idPessoaOri->EditValue, null);
        }

        // nmPessoaOri
        $this->nmPessoaOri->setupEditAttributes();
        $this->nmPessoaOri->EditCustomAttributes = "";
        if (!$this->nmPessoaOri->Raw) {
            $this->nmPessoaOri->CurrentValue = HtmlDecode($this->nmPessoaOri->CurrentValue);
        }
        $this->nmPessoaOri->EditValue = $this->nmPessoaOri->CurrentValue;

        // por
        $this->por->setupEditAttributes();
        $this->por->EditCustomAttributes = "";
        if (!$this->por->Raw) {
            $this->por->CurrentValue = HtmlDecode($this->por->CurrentValue);
        }
        $this->por->EditValue = $this->por->CurrentValue;

        // quando
        $this->quando->setupEditAttributes();
        $this->quando->EditCustomAttributes = "";
        $this->quando->EditValue = FormatDateTime($this->quando->CurrentValue, $this->quando->formatPattern());

        // Call Row Rendered event
        $this->rowRendered();
    }

    // Aggregate list row values
    public function aggregateListRowValues()
    {
    }

    // Aggregate list row (for rendering)
    public function aggregateListRow()
    {
        // Call Row Rendered event
        $this->rowRendered();
    }

    // Export data in HTML/CSV/Word/Excel/Email/PDF format
    public function exportDocument($doc, $recordset, $startRec = 1, $stopRec = 1, $exportPageType = "")
    {
        if (!$recordset || !$doc) {
            return;
        }
        if (!$doc->ExportCustom) {
            // Write header
            $doc->exportTableHeader();
            if ($doc->Horizontal) { // Horizontal format, write header
                $doc->beginExportRow();
                if ($exportPageType == "view") {
                    $doc->exportCaption($this->idRevertido);
                    $doc->exportCaption($this->idSuperado);
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->idPessoaOri);
                    $doc->exportCaption($this->nmPessoaOri);
                    $doc->exportCaption($this->por);
                    $doc->exportCaption($this->quando);
                } else {
                    $doc->exportCaption($this->idRevertido);
                    $doc->exportCaption($this->idSuperado);
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->idPessoaOri);
                    $doc->exportCaption($this->nmPessoaOri);
                    $doc->exportCaption($this->por);
                    $doc->exportCaption($this->quando);
                }
                $doc->endExportRow();
            }
        }

        // Move to first record
        $recCnt = $startRec - 1;
        $stopRec = ($stopRec > 0) ? $stopRec : PHP_INT_MAX;
        while (!$recordset->EOF && $recCnt < $stopRec) {
            $row = $recordset->fields;
            $recCnt++;
            if ($recCnt >= $startRec) {
                $rowCnt = $recCnt - $startRec + 1;

                // Page break
                if ($this->ExportPageBreakCount > 0) {
                    if ($rowCnt > 1 && ($rowCnt - 1) % $this->ExportPageBreakCount == 0) {
                        $doc->exportPageBreak();
                    }
                }
                $this->loadListRowValues($row);

                // Render row
                $this->RowType = ROWTYPE_VIEW; // Render view
                $this->resetAttributes();
                $this->renderListRow();
                if (!$doc->ExportCustom) {
                    $doc->beginExportRow($rowCnt); // Allow CSS styles if enabled
                    if ($exportPageType == "view") {
                        $doc->exportField($this->idRevertido);
                        $doc->exportField($this->idSuperado);
                        $doc->exportField($this->idPessoa);
                        $doc->exportField($this->idPessoaOri);
                        $doc->exportField($this->nmPessoaOri);
                        $doc->exportField($this->por);
                        $doc->exportField($this->quando);
                    } else {
                        $doc->exportField($this->idRevertido);
                        $doc->exportField($this->idSuperado);
                        $doc->exportField($this->idPessoa);
                        $doc->exportField($this->idPessoaOri);
                        $doc->exportField($this->nmPessoaOri);
                        $doc->exportField($this->por);
                        $doc->exportField($this->quando);
                    }
                    $doc->endExportRow($rowCnt);
                }
            }

            // Call Row Export server event
            if ($doc->ExportCustom) {
                $this->ExportDoc = &$doc;
                $this->rowExport($row);
            }
            $recordset->moveNext();
        }
        if (!$doc->ExportCustom) {
            $doc->exportTableFooter();
        }
    }

    // Get file data
    public function getFileData($fldparm, $key, $resize, $width = 0, $height = 0, $plugins = [])
    {
        global $DownloadFileName;

        // No binary fields
        return false;
    }

    // Table level events

    // Recordset Selecting event
    public function recordsetSelecting(&$filter)
    {
        // Enter your code here
    }

    // Recordset Selected event
    public function recordsetSelected(&$rs)
    {
        //Log("Recordset Selected");
    }

    // Recordset Search Validated event
    public function recordsetSearchValidated()
    {
        // Example:
        //$this->MyField1->AdvancedSearch->SearchValue = "your search criteria"; // Search value
    }

    // Recordset Searching event
    public function recordsetSearching(&$filter)
    {
        // Enter your code here
    }

    // Row_Selecting event
    public function rowSelecting(&$filter)
    {
        // Enter your code here
    }

    // Row Selected event
    public function rowSelected(&$rs)
    {
        //Log("Row Selected");
    }

    // Row Inserting event
    public function rowInserting($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        return true;
    }

    // Row Inserted event
    public function rowInserted($rsold, &$rsnew)
    {
        //Log("Row Inserted");
    }

    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        // Enter your code here
        // To cancel, set return value to false
        return true;
    }

    // Row Updated event
    public function rowUpdated($rsold, &$rsnew)
    {
        //Log("Row Updated");
    }

    // Row Update Conflict event
    public function rowUpdateConflict($rsold, &$rsnew)
    {
        // Enter your code here
        // To ignore conflict, set return value to false
        return true;
    }

    // Grid Inserting event
    public function gridInserting()
    {
        // Enter your code here
        // To reject grid insert, set return value to false
        return true;
    }

    // Grid Inserted event
    public function gridInserted($rsnew)
    {
        //Log("Grid Inserted");
    }

    // Grid Updating event
    public function gridUpdating($rsold)
    {
        // Enter your code here
        // To reject grid update, set return value to false
        return true;
    }

    // Grid Updated event
    public function gridUpdated($rsold, $rsnew)
    {
        //Log("Grid Updated");
    }

    // Row Deleting event
    public function rowDeleting(&$rs)
    {
        // Enter your code here
        // To cancel, set return value to False
        return true;
    }

    // Row Deleted event
    public function rowDeleted(&$rs)
    {
        //Log("Row Deleted");
    }

    // Email Sending event
    public function emailSending($email, &$args)
    {
        //var_dump($email, $args); exit();
        return true;
    }

    // Lookup Selecting event
    public function lookupSelecting($fld, &$filter)
    {
        //var_dump($fld->Name, $fld->Lookup, $filter); // Uncomment to view the filter
        // Enter your code here
    }

    // Row Rendering event
    public function rowRendering()
    {
        // Enter your code here
    }

    // Row Rendered event
    public function rowRendered()
    {
        // To view properties of field class, use:
        //var_dump($this-><FieldName>);
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
