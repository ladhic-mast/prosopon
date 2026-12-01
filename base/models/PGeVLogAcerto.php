<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_ge_v_log_acerto
 */
class PGeVLogAcerto extends DbTable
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
    public $idSuperado;
    public $nmPessoaOri;
    public $por;
    public $idLog;
    public $nmTabela;
    public $idChave;
    public $nmCampo;
    public $intOld;
    public $intNew;
    public $strOld;
    public $strNew;
    public $dtUpdate;
    public $nmChave;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_ge_v_log_acerto';
        $this->TableName = 'p_ge_v_log_acerto';
        $this->TableType = 'VIEW';

        // Update Table
        $this->UpdateTable = "`p_ge_v_log_acerto`";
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

        // idSuperado
        $this->idSuperado = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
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
            'NO'
        );
        $this->idSuperado->InputTextType = "text";
        $this->idSuperado->IsAutoIncrement = true; // Autoincrement field
        $this->idSuperado->IsPrimaryKey = true; // Primary key field
        $this->idSuperado->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idSuperado'] = &$this->idSuperado;

        // nmPessoaOri
        $this->nmPessoaOri = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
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
        $this->Fields['nmPessoaOri'] = &$this->nmPessoaOri;

        // por
        $this->por = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_por',
            'por',
            '`por`',
            '`por`',
            200,
            50,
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

        // idLog
        $this->idLog = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_idLog',
            'idLog',
            '`idLog`',
            '`idLog`',
            4,
            12,
            -1,
            false,
            '`idLog`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->idLog->InputTextType = "text";
        $this->idLog->IsAutoIncrement = true; // Autoincrement field
        $this->idLog->IsPrimaryKey = true; // Primary key field
        $this->idLog->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['idLog'] = &$this->idLog;

        // nmTabela
        $this->nmTabela = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_nmTabela',
            'nmTabela',
            '`nmTabela`',
            '`nmTabela`',
            200,
            30,
            -1,
            false,
            '`nmTabela`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmTabela->InputTextType = "text";
        $this->nmTabela->Nullable = false; // NOT NULL field
        $this->nmTabela->Required = true; // Required field
        $this->Fields['nmTabela'] = &$this->nmTabela;

        // idChave
        $this->idChave = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_idChave',
            'idChave',
            '`idChave`',
            '`idChave`',
            3,
            11,
            -1,
            false,
            '`idChave`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idChave->InputTextType = "text";
        $this->idChave->Nullable = false; // NOT NULL field
        $this->idChave->Required = true; // Required field
        $this->idChave->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idChave'] = &$this->idChave;

        // nmCampo
        $this->nmCampo = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_nmCampo',
            'nmCampo',
            '`nmCampo`',
            '`nmCampo`',
            200,
            30,
            -1,
            false,
            '`nmCampo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmCampo->InputTextType = "text";
        $this->nmCampo->Nullable = false; // NOT NULL field
        $this->nmCampo->Required = true; // Required field
        $this->Fields['nmCampo'] = &$this->nmCampo;

        // intOld
        $this->intOld = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_intOld',
            'intOld',
            '`intOld`',
            '`intOld`',
            3,
            11,
            -1,
            false,
            '`intOld`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->intOld->InputTextType = "text";
        $this->intOld->Nullable = false; // NOT NULL field
        $this->intOld->Required = true; // Required field
        $this->intOld->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['intOld'] = &$this->intOld;

        // intNew
        $this->intNew = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_intNew',
            'intNew',
            '`intNew`',
            '`intNew`',
            3,
            11,
            -1,
            false,
            '`intNew`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->intNew->InputTextType = "text";
        $this->intNew->Nullable = false; // NOT NULL field
        $this->intNew->Required = true; // Required field
        $this->intNew->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['intNew'] = &$this->intNew;

        // strOld
        $this->strOld = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_strOld',
            'strOld',
            '`strOld`',
            '`strOld`',
            200,
            150,
            -1,
            false,
            '`strOld`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->strOld->InputTextType = "text";
        $this->strOld->Nullable = false; // NOT NULL field
        $this->strOld->Required = true; // Required field
        $this->Fields['strOld'] = &$this->strOld;

        // strNew
        $this->strNew = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_strNew',
            'strNew',
            '`strNew`',
            '`strNew`',
            200,
            150,
            -1,
            false,
            '`strNew`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->strNew->InputTextType = "text";
        $this->strNew->Nullable = false; // NOT NULL field
        $this->strNew->Required = true; // Required field
        $this->Fields['strNew'] = &$this->strNew;

        // dtUpdate
        $this->dtUpdate = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_dtUpdate',
            'dtUpdate',
            '`dtUpdate`',
            CastDateFieldForLike("`dtUpdate`", 0, "DB"),
            135,
            19,
            0,
            false,
            '`dtUpdate`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->dtUpdate->InputTextType = "text";
        $this->dtUpdate->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fields['dtUpdate'] = &$this->dtUpdate;

        // nmChave
        $this->nmChave = new DbField(
            'p_ge_v_log_acerto',
            'p_ge_v_log_acerto',
            'x_nmChave',
            'nmChave',
            '`nmChave`',
            '`nmChave`',
            200,
            30,
            -1,
            false,
            '`nmChave`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmChave->InputTextType = "text";
        $this->nmChave->Nullable = false; // NOT NULL field
        $this->nmChave->Required = true; // Required field
        $this->Fields['nmChave'] = &$this->nmChave;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_ge_v_log_acerto`";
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
            $this->idSuperado->setDbValue($conn->lastInsertId());
            $rs['idSuperado'] = $this->idSuperado->DbValue;

            // Get insert id if necessary
            $this->idLog->setDbValue($conn->lastInsertId());
            $rs['idLog'] = $this->idLog->DbValue;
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
            if (array_key_exists('idSuperado', $rs)) {
                AddFilter($where, QuotedName('idSuperado', $this->Dbid) . '=' . QuotedValue($rs['idSuperado'], $this->idSuperado->DataType, $this->Dbid));
            }
            if (array_key_exists('idLog', $rs)) {
                AddFilter($where, QuotedName('idLog', $this->Dbid) . '=' . QuotedValue($rs['idLog'], $this->idLog->DataType, $this->Dbid));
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
        $this->idSuperado->DbValue = $row['idSuperado'];
        $this->nmPessoaOri->DbValue = $row['nmPessoaOri'];
        $this->por->DbValue = $row['por'];
        $this->idLog->DbValue = $row['idLog'];
        $this->nmTabela->DbValue = $row['nmTabela'];
        $this->idChave->DbValue = $row['idChave'];
        $this->nmCampo->DbValue = $row['nmCampo'];
        $this->intOld->DbValue = $row['intOld'];
        $this->intNew->DbValue = $row['intNew'];
        $this->strOld->DbValue = $row['strOld'];
        $this->strNew->DbValue = $row['strNew'];
        $this->dtUpdate->DbValue = $row['dtUpdate'];
        $this->nmChave->DbValue = $row['nmChave'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`idSuperado` = @idSuperado@ AND `idLog` = @idLog@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idSuperado->CurrentValue : $this->idSuperado->OldValue;
        if (EmptyValue($val)) {
            return "";
        } else {
            $keys[] = $val;
        }
        $val = $current ? $this->idLog->CurrentValue : $this->idLog->OldValue;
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
        if (count($keys) == 2) {
            if ($current) {
                $this->idSuperado->CurrentValue = $keys[0];
            } else {
                $this->idSuperado->OldValue = $keys[0];
            }
            if ($current) {
                $this->idLog->CurrentValue = $keys[1];
            } else {
                $this->idLog->OldValue = $keys[1];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idSuperado', $row) ? $row['idSuperado'] : null;
        } else {
            $val = $this->idSuperado->OldValue !== null ? $this->idSuperado->OldValue : $this->idSuperado->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idSuperado@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
        }
        if (is_array($row)) {
            $val = array_key_exists('idLog', $row) ? $row['idLog'] : null;
        } else {
            $val = $this->idLog->OldValue !== null ? $this->idLog->OldValue : $this->idLog->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idLog@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("pgevlogacertolist");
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
        if ($pageName == "pgevlogacertoview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pgevlogacertoedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pgevlogacertoadd") {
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
                return "PGeVLogAcertoView";
            case Config("API_ADD_ACTION"):
                return "PGeVLogAcertoAdd";
            case Config("API_EDIT_ACTION"):
                return "PGeVLogAcertoEdit";
            case Config("API_DELETE_ACTION"):
                return "PGeVLogAcertoDelete";
            case Config("API_LIST_ACTION"):
                return "PGeVLogAcertoList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pgevlogacertolist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pgevlogacertoview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pgevlogacertoview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pgevlogacertoadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pgevlogacertoadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pgevlogacertoedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pgevlogacertoadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pgevlogacertodelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idSuperado\":" . JsonEncode($this->idSuperado->CurrentValue, "number");
        $json .= ",\"idLog\":" . JsonEncode($this->idLog->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idSuperado->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idSuperado->CurrentValue);
        } else {
            return "javascript:ew.alert(ew.language.phrase('InvalidRecord'));";
        }
        if ($this->idLog->CurrentValue !== null) {
            $url .= $this->RouteCompositeKeySeparator . $this->encodeKeyValue($this->idLog->CurrentValue);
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
            for ($i = 0; $i < $cnt; $i++) {
                $arKeys[$i] = explode(Config("COMPOSITE_KEY_SEPARATOR"), $arKeys[$i]);
            }
        } else {
            if (($keyValue = Param("idSuperado") ?? Route("idSuperado")) !== null) {
                $arKey[] = $keyValue;
            } elseif (IsApi() && (($keyValue = Key(0) ?? Route(2)) !== null)) {
                $arKey[] = $keyValue;
            } else {
                $arKeys = null; // Do not setup
            }
            if (($keyValue = Param("idLog") ?? Route("idLog")) !== null) {
                $arKey[] = $keyValue;
            } elseif (IsApi() && (($keyValue = Key(1) ?? Route(3)) !== null)) {
                $arKey[] = $keyValue;
            } else {
                $arKeys = null; // Do not setup
            }
            if (is_array($arKeys)) {
                $arKeys[] = $arKey;
            }

            //return $arKeys; // Do not return yet, so the values will also be checked by the following code
        }
        // Check keys
        $ar = [];
        if (is_array($arKeys)) {
            foreach ($arKeys as $key) {
                if (!is_array($key) || count($key) != 2) {
                    continue; // Just skip so other keys will still work
                }
                if (!is_numeric($key[0])) { // idSuperado
                    continue;
                }
                if (!is_numeric($key[1])) { // idLog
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
                $this->idSuperado->CurrentValue = $key[0];
            } else {
                $this->idSuperado->OldValue = $key[0];
            }
            if ($setCurrent) {
                $this->idLog->CurrentValue = $key[1];
            } else {
                $this->idLog->OldValue = $key[1];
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
        $this->idSuperado->setDbValue($row['idSuperado']);
        $this->nmPessoaOri->setDbValue($row['nmPessoaOri']);
        $this->por->setDbValue($row['por']);
        $this->idLog->setDbValue($row['idLog']);
        $this->nmTabela->setDbValue($row['nmTabela']);
        $this->idChave->setDbValue($row['idChave']);
        $this->nmCampo->setDbValue($row['nmCampo']);
        $this->intOld->setDbValue($row['intOld']);
        $this->intNew->setDbValue($row['intNew']);
        $this->strOld->setDbValue($row['strOld']);
        $this->strNew->setDbValue($row['strNew']);
        $this->dtUpdate->setDbValue($row['dtUpdate']);
        $this->nmChave->setDbValue($row['nmChave']);
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // idSuperado

        // nmPessoaOri

        // por

        // idLog

        // nmTabela

        // idChave

        // nmCampo

        // intOld

        // intNew

        // strOld

        // strNew

        // dtUpdate

        // nmChave

        // idSuperado
        $this->idSuperado->ViewValue = $this->idSuperado->CurrentValue;
        $this->idSuperado->ViewCustomAttributes = "";

        // nmPessoaOri
        $this->nmPessoaOri->ViewValue = $this->nmPessoaOri->CurrentValue;
        $this->nmPessoaOri->ViewCustomAttributes = "";

        // por
        $this->por->ViewValue = $this->por->CurrentValue;
        $this->por->ViewCustomAttributes = "";

        // idLog
        $this->idLog->ViewValue = $this->idLog->CurrentValue;
        $this->idLog->ViewCustomAttributes = "";

        // nmTabela
        $this->nmTabela->ViewValue = $this->nmTabela->CurrentValue;
        $this->nmTabela->ViewCustomAttributes = "";

        // idChave
        $this->idChave->ViewValue = $this->idChave->CurrentValue;
        $this->idChave->ViewValue = FormatNumber($this->idChave->ViewValue, $this->idChave->formatPattern());
        $this->idChave->ViewCustomAttributes = "";

        // nmCampo
        $this->nmCampo->ViewValue = $this->nmCampo->CurrentValue;
        $this->nmCampo->ViewCustomAttributes = "";

        // intOld
        $this->intOld->ViewValue = $this->intOld->CurrentValue;
        $this->intOld->ViewValue = FormatNumber($this->intOld->ViewValue, $this->intOld->formatPattern());
        $this->intOld->ViewCustomAttributes = "";

        // intNew
        $this->intNew->ViewValue = $this->intNew->CurrentValue;
        $this->intNew->ViewValue = FormatNumber($this->intNew->ViewValue, $this->intNew->formatPattern());
        $this->intNew->ViewCustomAttributes = "";

        // strOld
        $this->strOld->ViewValue = $this->strOld->CurrentValue;
        $this->strOld->ViewCustomAttributes = "";

        // strNew
        $this->strNew->ViewValue = $this->strNew->CurrentValue;
        $this->strNew->ViewCustomAttributes = "";

        // dtUpdate
        $this->dtUpdate->ViewValue = $this->dtUpdate->CurrentValue;
        $this->dtUpdate->ViewValue = FormatDateTime($this->dtUpdate->ViewValue, $this->dtUpdate->formatPattern());
        $this->dtUpdate->ViewCustomAttributes = "";

        // nmChave
        $this->nmChave->ViewValue = $this->nmChave->CurrentValue;
        $this->nmChave->ViewCustomAttributes = "";

        // idSuperado
        $this->idSuperado->LinkCustomAttributes = "";
        $this->idSuperado->HrefValue = "";
        $this->idSuperado->TooltipValue = "";

        // nmPessoaOri
        $this->nmPessoaOri->LinkCustomAttributes = "";
        $this->nmPessoaOri->HrefValue = "";
        $this->nmPessoaOri->TooltipValue = "";

        // por
        $this->por->LinkCustomAttributes = "";
        $this->por->HrefValue = "";
        $this->por->TooltipValue = "";

        // idLog
        $this->idLog->LinkCustomAttributes = "";
        $this->idLog->HrefValue = "";
        $this->idLog->TooltipValue = "";

        // nmTabela
        $this->nmTabela->LinkCustomAttributes = "";
        $this->nmTabela->HrefValue = "";
        $this->nmTabela->TooltipValue = "";

        // idChave
        $this->idChave->LinkCustomAttributes = "";
        $this->idChave->HrefValue = "";
        $this->idChave->TooltipValue = "";

        // nmCampo
        $this->nmCampo->LinkCustomAttributes = "";
        $this->nmCampo->HrefValue = "";
        $this->nmCampo->TooltipValue = "";

        // intOld
        $this->intOld->LinkCustomAttributes = "";
        $this->intOld->HrefValue = "";
        $this->intOld->TooltipValue = "";

        // intNew
        $this->intNew->LinkCustomAttributes = "";
        $this->intNew->HrefValue = "";
        $this->intNew->TooltipValue = "";

        // strOld
        $this->strOld->LinkCustomAttributes = "";
        $this->strOld->HrefValue = "";
        $this->strOld->TooltipValue = "";

        // strNew
        $this->strNew->LinkCustomAttributes = "";
        $this->strNew->HrefValue = "";
        $this->strNew->TooltipValue = "";

        // dtUpdate
        $this->dtUpdate->LinkCustomAttributes = "";
        $this->dtUpdate->HrefValue = "";
        $this->dtUpdate->TooltipValue = "";

        // nmChave
        $this->nmChave->LinkCustomAttributes = "";
        $this->nmChave->HrefValue = "";
        $this->nmChave->TooltipValue = "";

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

        // idSuperado
        $this->idSuperado->setupEditAttributes();
        $this->idSuperado->EditCustomAttributes = "";
        $this->idSuperado->EditValue = $this->idSuperado->CurrentValue;
        $this->idSuperado->ViewCustomAttributes = "";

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

        // idLog
        $this->idLog->setupEditAttributes();
        $this->idLog->EditCustomAttributes = "";
        $this->idLog->EditValue = $this->idLog->CurrentValue;
        $this->idLog->ViewCustomAttributes = "";

        // nmTabela
        $this->nmTabela->setupEditAttributes();
        $this->nmTabela->EditCustomAttributes = "";
        if (!$this->nmTabela->Raw) {
            $this->nmTabela->CurrentValue = HtmlDecode($this->nmTabela->CurrentValue);
        }
        $this->nmTabela->EditValue = $this->nmTabela->CurrentValue;

        // idChave
        $this->idChave->setupEditAttributes();
        $this->idChave->EditCustomAttributes = "";
        $this->idChave->EditValue = $this->idChave->CurrentValue;
        if (strval($this->idChave->EditValue) != "" && is_numeric($this->idChave->EditValue)) {
            $this->idChave->EditValue = FormatNumber($this->idChave->EditValue, null);
        }

        // nmCampo
        $this->nmCampo->setupEditAttributes();
        $this->nmCampo->EditCustomAttributes = "";
        if (!$this->nmCampo->Raw) {
            $this->nmCampo->CurrentValue = HtmlDecode($this->nmCampo->CurrentValue);
        }
        $this->nmCampo->EditValue = $this->nmCampo->CurrentValue;

        // intOld
        $this->intOld->setupEditAttributes();
        $this->intOld->EditCustomAttributes = "";
        $this->intOld->EditValue = $this->intOld->CurrentValue;
        if (strval($this->intOld->EditValue) != "" && is_numeric($this->intOld->EditValue)) {
            $this->intOld->EditValue = FormatNumber($this->intOld->EditValue, null);
        }

        // intNew
        $this->intNew->setupEditAttributes();
        $this->intNew->EditCustomAttributes = "";
        $this->intNew->EditValue = $this->intNew->CurrentValue;
        if (strval($this->intNew->EditValue) != "" && is_numeric($this->intNew->EditValue)) {
            $this->intNew->EditValue = FormatNumber($this->intNew->EditValue, null);
        }

        // strOld
        $this->strOld->setupEditAttributes();
        $this->strOld->EditCustomAttributes = "";
        if (!$this->strOld->Raw) {
            $this->strOld->CurrentValue = HtmlDecode($this->strOld->CurrentValue);
        }
        $this->strOld->EditValue = $this->strOld->CurrentValue;

        // strNew
        $this->strNew->setupEditAttributes();
        $this->strNew->EditCustomAttributes = "";
        if (!$this->strNew->Raw) {
            $this->strNew->CurrentValue = HtmlDecode($this->strNew->CurrentValue);
        }
        $this->strNew->EditValue = $this->strNew->CurrentValue;

        // dtUpdate
        $this->dtUpdate->setupEditAttributes();
        $this->dtUpdate->EditCustomAttributes = "";
        $this->dtUpdate->EditValue = FormatDateTime($this->dtUpdate->CurrentValue, $this->dtUpdate->formatPattern());

        // nmChave
        $this->nmChave->setupEditAttributes();
        $this->nmChave->EditCustomAttributes = "";
        if (!$this->nmChave->Raw) {
            $this->nmChave->CurrentValue = HtmlDecode($this->nmChave->CurrentValue);
        }
        $this->nmChave->EditValue = $this->nmChave->CurrentValue;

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
                    $doc->exportCaption($this->idSuperado);
                    $doc->exportCaption($this->nmPessoaOri);
                    $doc->exportCaption($this->por);
                    $doc->exportCaption($this->idLog);
                    $doc->exportCaption($this->nmTabela);
                    $doc->exportCaption($this->idChave);
                    $doc->exportCaption($this->nmCampo);
                    $doc->exportCaption($this->intOld);
                    $doc->exportCaption($this->intNew);
                    $doc->exportCaption($this->strOld);
                    $doc->exportCaption($this->strNew);
                    $doc->exportCaption($this->dtUpdate);
                    $doc->exportCaption($this->nmChave);
                } else {
                    $doc->exportCaption($this->idSuperado);
                    $doc->exportCaption($this->nmPessoaOri);
                    $doc->exportCaption($this->por);
                    $doc->exportCaption($this->idLog);
                    $doc->exportCaption($this->nmTabela);
                    $doc->exportCaption($this->idChave);
                    $doc->exportCaption($this->nmCampo);
                    $doc->exportCaption($this->intOld);
                    $doc->exportCaption($this->intNew);
                    $doc->exportCaption($this->strOld);
                    $doc->exportCaption($this->strNew);
                    $doc->exportCaption($this->dtUpdate);
                    $doc->exportCaption($this->nmChave);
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
                        $doc->exportField($this->idSuperado);
                        $doc->exportField($this->nmPessoaOri);
                        $doc->exportField($this->por);
                        $doc->exportField($this->idLog);
                        $doc->exportField($this->nmTabela);
                        $doc->exportField($this->idChave);
                        $doc->exportField($this->nmCampo);
                        $doc->exportField($this->intOld);
                        $doc->exportField($this->intNew);
                        $doc->exportField($this->strOld);
                        $doc->exportField($this->strNew);
                        $doc->exportField($this->dtUpdate);
                        $doc->exportField($this->nmChave);
                    } else {
                        $doc->exportField($this->idSuperado);
                        $doc->exportField($this->nmPessoaOri);
                        $doc->exportField($this->por);
                        $doc->exportField($this->idLog);
                        $doc->exportField($this->nmTabela);
                        $doc->exportField($this->idChave);
                        $doc->exportField($this->nmCampo);
                        $doc->exportField($this->intOld);
                        $doc->exportField($this->intNew);
                        $doc->exportField($this->strOld);
                        $doc->exportField($this->strNew);
                        $doc->exportField($this->dtUpdate);
                        $doc->exportField($this->nmChave);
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
