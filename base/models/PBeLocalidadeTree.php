<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_be_localidade_tree
 */
class PBeLocalidadeTree extends DbTable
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

    // Audit trail
    public $AuditTrailOnAdd = true;
    public $AuditTrailOnEdit = true;
    public $AuditTrailOnDelete = true;
    public $AuditTrailOnView = false;
    public $AuditTrailOnViewData = false;
    public $AuditTrailOnSearch = false;

    // Export
    public $ExportDoc;

    // Fields
    public $id;
    public $nmLocal;
    public $idPai;
    public $onde;
    public $nivel;
    public $idRegiaoContinente;
    public $latitude;
    public $longitude;
    public $flagNomeCorreto;
    public $idPaiOld;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_be_localidade_tree';
        $this->TableName = 'p_be_localidade_tree';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_be_localidade_tree`";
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

        // id
        $this->id = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_id',
            'id',
            '`id`',
            '`id`',
            3,
            11,
            -1,
            false,
            '`id`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->id->InputTextType = "text";
        $this->id->IsAutoIncrement = true; // Autoincrement field
        $this->id->IsPrimaryKey = true; // Primary key field
        $this->id->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['id'] = &$this->id;

        // nmLocal
        $this->nmLocal = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_nmLocal',
            'nmLocal',
            '`nmLocal`',
            '`nmLocal`',
            200,
            50,
            -1,
            false,
            '`nmLocal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocal->InputTextType = "text";
        $this->nmLocal->Nullable = false; // NOT NULL field
        $this->nmLocal->Required = true; // Required field
        $this->Fields['nmLocal'] = &$this->nmLocal;

        // idPai
        $this->idPai = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_idPai',
            'idPai',
            '`idPai`',
            '`idPai`',
            3,
            11,
            -1,
            false,
            '`idPai`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->idPai->InputTextType = "text";
        $this->idPai->Nullable = false; // NOT NULL field
        $this->idPai->Required = true; // Required field
        $this->idPai->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->idPai->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->idPai->Lookup = new Lookup('idPai', 'p_be_localidade_tree', false, 'id', ["nmLocal","nivel","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->idPai) . "',COALESCE(`nivel`,''))");
        $this->idPai->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPai'] = &$this->idPai;

        // onde
        $this->onde = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_onde',
            'onde',
            '`onde`',
            '`onde`',
            200,
            10,
            -1,
            false,
            '`onde`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'RADIO'
        );
        $this->onde->InputTextType = "text";
        $this->onde->Nullable = false; // NOT NULL field
        $this->onde->Required = true; // Required field
        $this->onde->Lookup = new Lookup('onde', 'p_be_localidade_tree', false, '', ["","","",""], [], [], [], [], [], [], '', '', "");
        $this->onde->OptionCount = 2;
        $this->onde->AdvancedSearch->SearchValueDefault = "BRASIL";
        $this->onde->AdvancedSearch->SearchOperatorDefault = "LIKE";
        $this->onde->AdvancedSearch->SearchOperatorDefault2 = "";
        $this->onde->AdvancedSearch->SearchConditionDefault = "AND";
        $this->Fields['onde'] = &$this->onde;

        // nivel
        $this->nivel = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_nivel',
            'nivel',
            '`nivel`',
            '`nivel`',
            16,
            4,
            -1,
            false,
            '`nivel`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'RADIO'
        );
        $this->nivel->InputTextType = "text";
        $this->nivel->Nullable = false; // NOT NULL field
        $this->nivel->Required = true; // Required field
        $this->nivel->Lookup = new Lookup('nivel', 'p_be_localidade_tree', false, '', ["","","",""], [], [], [], [], [], [], '', '', "");
        $this->nivel->OptionCount = 2;
        $this->nivel->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->nivel->AdvancedSearch->SearchValueDefault = 1;
        $this->nivel->AdvancedSearch->SearchOperatorDefault = "=";
        $this->nivel->AdvancedSearch->SearchOperatorDefault2 = "";
        $this->nivel->AdvancedSearch->SearchConditionDefault = "AND";
        $this->Fields['nivel'] = &$this->nivel;

        // idRegiaoContinente
        $this->idRegiaoContinente = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_idRegiaoContinente',
            'idRegiaoContinente',
            '`idRegiaoContinente`',
            '`idRegiaoContinente`',
            3,
            11,
            -1,
            false,
            '`idRegiaoContinente`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->idRegiaoContinente->InputTextType = "text";
        $this->idRegiaoContinente->Nullable = false; // NOT NULL field
        $this->idRegiaoContinente->Required = true; // Required field
        $this->idRegiaoContinente->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->idRegiaoContinente->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->idRegiaoContinente->Lookup = new Lookup('idRegiaoContinente', 'p_be_regiao_continente', false, 'idRegiaoContinente', ["regiaoContinente","","",""], [], [], [], [], [], [], '', '', "`regiaoContinente`");
        $this->idRegiaoContinente->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idRegiaoContinente'] = &$this->idRegiaoContinente;

        // latitude
        $this->latitude = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_latitude',
            'latitude',
            '`latitude`',
            '`latitude`',
            131,
            10,
            -1,
            false,
            '`latitude`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->latitude->InputTextType = "text";
        $this->latitude->Nullable = false; // NOT NULL field
        $this->latitude->Required = true; // Required field
        $this->latitude->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['latitude'] = &$this->latitude;

        // longitude
        $this->longitude = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_longitude',
            'longitude',
            '`longitude`',
            '`longitude`',
            131,
            11,
            -1,
            false,
            '`longitude`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->longitude->InputTextType = "text";
        $this->longitude->Nullable = false; // NOT NULL field
        $this->longitude->Required = true; // Required field
        $this->longitude->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['longitude'] = &$this->longitude;

        // flagNomeCorreto
        $this->flagNomeCorreto = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_flagNomeCorreto',
            'flagNomeCorreto',
            '`flagNomeCorreto`',
            '`flagNomeCorreto`',
            16,
            6,
            -1,
            false,
            '`flagNomeCorreto`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->flagNomeCorreto->InputTextType = "text";
        $this->flagNomeCorreto->Nullable = false; // NOT NULL field
        $this->flagNomeCorreto->Required = true; // Required field
        $this->flagNomeCorreto->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['flagNomeCorreto'] = &$this->flagNomeCorreto;

        // idPaiOld
        $this->idPaiOld = new DbField(
            'p_be_localidade_tree',
            'p_be_localidade_tree',
            'x_idPaiOld',
            'idPaiOld',
            '`idPaiOld`',
            '`idPaiOld`',
            3,
            11,
            -1,
            false,
            '`idPaiOld`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idPaiOld->InputTextType = "text";
        $this->idPaiOld->Nullable = false; // NOT NULL field
        $this->idPaiOld->Required = true; // Required field
        $this->idPaiOld->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPaiOld'] = &$this->idPaiOld;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_be_localidade_tree`";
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
            $this->id->setDbValue($conn->lastInsertId());
            $rs['id'] = $this->id->DbValue;
            if ($this->AuditTrailOnAdd) {
                $this->writeAuditTrailOnAdd($rs);
            }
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
        if ($success && $this->AuditTrailOnEdit && $rsold) {
            $rsaudit = $rs;
            $fldname = 'id';
            if (!array_key_exists($fldname, $rsaudit)) {
                $rsaudit[$fldname] = $rsold[$fldname];
            }
            $this->writeAuditTrailOnEdit($rsold, $rsaudit);
        }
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
            if (array_key_exists('id', $rs)) {
                AddFilter($where, QuotedName('id', $this->Dbid) . '=' . QuotedValue($rs['id'], $this->id->DataType, $this->Dbid));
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
        if ($success && $this->AuditTrailOnDelete) {
            $this->writeAuditTrailOnDelete($rs);
        }
        return $success;
    }

    // Load DbValue from recordset or array
    protected function loadDbValues($row)
    {
        if (!is_array($row)) {
            return;
        }
        $this->id->DbValue = $row['id'];
        $this->nmLocal->DbValue = $row['nmLocal'];
        $this->idPai->DbValue = $row['idPai'];
        $this->onde->DbValue = $row['onde'];
        $this->nivel->DbValue = $row['nivel'];
        $this->idRegiaoContinente->DbValue = $row['idRegiaoContinente'];
        $this->latitude->DbValue = $row['latitude'];
        $this->longitude->DbValue = $row['longitude'];
        $this->flagNomeCorreto->DbValue = $row['flagNomeCorreto'];
        $this->idPaiOld->DbValue = $row['idPaiOld'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`id` = @id@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->id->CurrentValue : $this->id->OldValue;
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
                $this->id->CurrentValue = $keys[0];
            } else {
                $this->id->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('id', $row) ? $row['id'] : null;
        } else {
            $val = $this->id->OldValue !== null ? $this->id->OldValue : $this->id->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@id@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("pbelocalidadetreelist");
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
        if ($pageName == "pbelocalidadetreeview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pbelocalidadetreeedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pbelocalidadetreeadd") {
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
                return "PBeLocalidadeTreeView";
            case Config("API_ADD_ACTION"):
                return "PBeLocalidadeTreeAdd";
            case Config("API_EDIT_ACTION"):
                return "PBeLocalidadeTreeEdit";
            case Config("API_DELETE_ACTION"):
                return "PBeLocalidadeTreeDelete";
            case Config("API_LIST_ACTION"):
                return "PBeLocalidadeTreeList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pbelocalidadetreelist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pbelocalidadetreeview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pbelocalidadetreeview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pbelocalidadetreeadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pbelocalidadetreeadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pbelocalidadetreeedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pbelocalidadetreeadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pbelocalidadetreedelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"id\":" . JsonEncode($this->id->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->id->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->id->CurrentValue);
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
            if (($keyValue = Param("id") ?? Route("id")) !== null) {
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
                $this->id->CurrentValue = $key;
            } else {
                $this->id->OldValue = $key;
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
        $this->id->setDbValue($row['id']);
        $this->nmLocal->setDbValue($row['nmLocal']);
        $this->idPai->setDbValue($row['idPai']);
        $this->onde->setDbValue($row['onde']);
        $this->nivel->setDbValue($row['nivel']);
        $this->idRegiaoContinente->setDbValue($row['idRegiaoContinente']);
        $this->latitude->setDbValue($row['latitude']);
        $this->longitude->setDbValue($row['longitude']);
        $this->flagNomeCorreto->setDbValue($row['flagNomeCorreto']);
        $this->idPaiOld->setDbValue($row['idPaiOld']);
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // id

        // nmLocal

        // idPai

        // onde

        // nivel

        // idRegiaoContinente

        // latitude

        // longitude

        // flagNomeCorreto

        // idPaiOld

        // id
        $this->id->ViewValue = $this->id->CurrentValue;
        $this->id->ViewCustomAttributes = "";

        // nmLocal
        $this->nmLocal->ViewValue = $this->nmLocal->CurrentValue;
        $this->nmLocal->ViewCustomAttributes = "";

        // idPai
        $curVal = strval($this->idPai->CurrentValue);
        if ($curVal != "") {
            $this->idPai->ViewValue = $this->idPai->lookupCacheOption($curVal);
            if ($this->idPai->ViewValue === null) { // Lookup from database
                $filterWrk = "`id`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                $sqlWrk = $this->idPai->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->idPai->Lookup->renderViewRow($rswrk[0]);
                    $this->idPai->ViewValue = $this->idPai->displayValue($arwrk);
                } else {
                    $this->idPai->ViewValue = FormatNumber($this->idPai->CurrentValue, $this->idPai->formatPattern());
                }
            }
        } else {
            $this->idPai->ViewValue = null;
        }
        $this->idPai->ViewCustomAttributes = "";

        // onde
        if (strval($this->onde->CurrentValue) != "") {
            $this->onde->ViewValue = $this->onde->optionCaption($this->onde->CurrentValue);
        } else {
            $this->onde->ViewValue = null;
        }
        $this->onde->ViewCustomAttributes = "";

        // nivel
        if (strval($this->nivel->CurrentValue) != "") {
            $this->nivel->ViewValue = $this->nivel->optionCaption($this->nivel->CurrentValue);
        } else {
            $this->nivel->ViewValue = null;
        }
        $this->nivel->ViewCustomAttributes = "";

        // idRegiaoContinente
        $curVal = strval($this->idRegiaoContinente->CurrentValue);
        if ($curVal != "") {
            $this->idRegiaoContinente->ViewValue = $this->idRegiaoContinente->lookupCacheOption($curVal);
            if ($this->idRegiaoContinente->ViewValue === null) { // Lookup from database
                $filterWrk = "`idRegiaoContinente`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                $sqlWrk = $this->idRegiaoContinente->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->idRegiaoContinente->Lookup->renderViewRow($rswrk[0]);
                    $this->idRegiaoContinente->ViewValue = $this->idRegiaoContinente->displayValue($arwrk);
                } else {
                    $this->idRegiaoContinente->ViewValue = FormatNumber($this->idRegiaoContinente->CurrentValue, $this->idRegiaoContinente->formatPattern());
                }
            }
        } else {
            $this->idRegiaoContinente->ViewValue = null;
        }
        $this->idRegiaoContinente->ViewCustomAttributes = "";

        // latitude
        $this->latitude->ViewValue = $this->latitude->CurrentValue;
        $this->latitude->ViewValue = FormatNumber($this->latitude->ViewValue, $this->latitude->formatPattern());
        $this->latitude->ViewCustomAttributes = "";

        // longitude
        $this->longitude->ViewValue = $this->longitude->CurrentValue;
        $this->longitude->ViewValue = FormatNumber($this->longitude->ViewValue, $this->longitude->formatPattern());
        $this->longitude->ViewCustomAttributes = "";

        // flagNomeCorreto
        $this->flagNomeCorreto->ViewValue = $this->flagNomeCorreto->CurrentValue;
        $this->flagNomeCorreto->ViewValue = FormatNumber($this->flagNomeCorreto->ViewValue, $this->flagNomeCorreto->formatPattern());
        $this->flagNomeCorreto->ViewCustomAttributes = "";

        // idPaiOld
        $this->idPaiOld->ViewValue = $this->idPaiOld->CurrentValue;
        $this->idPaiOld->ViewValue = FormatNumber($this->idPaiOld->ViewValue, $this->idPaiOld->formatPattern());
        $this->idPaiOld->ViewCustomAttributes = "";

        // id
        $this->id->LinkCustomAttributes = "";
        $this->id->HrefValue = "";
        $this->id->TooltipValue = "";

        // nmLocal
        $this->nmLocal->LinkCustomAttributes = "";
        $this->nmLocal->HrefValue = "";
        $this->nmLocal->TooltipValue = "";

        // idPai
        $this->idPai->LinkCustomAttributes = "";
        $this->idPai->HrefValue = "";
        $this->idPai->TooltipValue = "";

        // onde
        $this->onde->LinkCustomAttributes = "";
        $this->onde->HrefValue = "";
        $this->onde->TooltipValue = "";

        // nivel
        $this->nivel->LinkCustomAttributes = "";
        $this->nivel->HrefValue = "";
        $this->nivel->TooltipValue = "";

        // idRegiaoContinente
        $this->idRegiaoContinente->LinkCustomAttributes = "";
        $this->idRegiaoContinente->HrefValue = "";
        $this->idRegiaoContinente->TooltipValue = "";

        // latitude
        $this->latitude->LinkCustomAttributes = "";
        $this->latitude->HrefValue = "";
        $this->latitude->TooltipValue = "";

        // longitude
        $this->longitude->LinkCustomAttributes = "";
        $this->longitude->HrefValue = "";
        $this->longitude->TooltipValue = "";

        // flagNomeCorreto
        $this->flagNomeCorreto->LinkCustomAttributes = "";
        $this->flagNomeCorreto->HrefValue = "";
        $this->flagNomeCorreto->TooltipValue = "";

        // idPaiOld
        $this->idPaiOld->LinkCustomAttributes = "";
        $this->idPaiOld->HrefValue = "";
        $this->idPaiOld->TooltipValue = "";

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

        // id
        $this->id->setupEditAttributes();
        $this->id->EditCustomAttributes = "";
        $this->id->EditValue = $this->id->CurrentValue;
        $this->id->ViewCustomAttributes = "";

        // nmLocal
        $this->nmLocal->setupEditAttributes();
        $this->nmLocal->EditCustomAttributes = "";
        if (!$this->nmLocal->Raw) {
            $this->nmLocal->CurrentValue = HtmlDecode($this->nmLocal->CurrentValue);
        }
        $this->nmLocal->EditValue = $this->nmLocal->CurrentValue;

        // idPai
        $this->idPai->setupEditAttributes();
        $this->idPai->EditCustomAttributes = "";

        // onde
        $this->onde->EditCustomAttributes = "";
        $this->onde->EditValue = $this->onde->options(false);

        // nivel
        $this->nivel->setupEditAttributes();
        $this->nivel->EditCustomAttributes = "";
        if (strval($this->nivel->CurrentValue) != "") {
            $this->nivel->EditValue = $this->nivel->optionCaption($this->nivel->CurrentValue);
        } else {
            $this->nivel->EditValue = null;
        }
        $this->nivel->ViewCustomAttributes = "";

        // idRegiaoContinente
        $this->idRegiaoContinente->setupEditAttributes();
        $this->idRegiaoContinente->EditCustomAttributes = "";

        // latitude
        $this->latitude->setupEditAttributes();
        $this->latitude->EditCustomAttributes = "";
        $this->latitude->EditValue = $this->latitude->CurrentValue;
        if (strval($this->latitude->EditValue) != "" && is_numeric($this->latitude->EditValue)) {
            $this->latitude->EditValue = FormatNumber($this->latitude->EditValue, null);
        }

        // longitude
        $this->longitude->setupEditAttributes();
        $this->longitude->EditCustomAttributes = "";
        $this->longitude->EditValue = $this->longitude->CurrentValue;
        if (strval($this->longitude->EditValue) != "" && is_numeric($this->longitude->EditValue)) {
            $this->longitude->EditValue = FormatNumber($this->longitude->EditValue, null);
        }

        // flagNomeCorreto
        $this->flagNomeCorreto->setupEditAttributes();
        $this->flagNomeCorreto->EditCustomAttributes = "";
        $this->flagNomeCorreto->EditValue = $this->flagNomeCorreto->CurrentValue;
        if (strval($this->flagNomeCorreto->EditValue) != "" && is_numeric($this->flagNomeCorreto->EditValue)) {
            $this->flagNomeCorreto->EditValue = FormatNumber($this->flagNomeCorreto->EditValue, null);
        }

        // idPaiOld
        $this->idPaiOld->setupEditAttributes();
        $this->idPaiOld->EditCustomAttributes = "";
        $this->idPaiOld->EditValue = $this->idPaiOld->CurrentValue;
        if (strval($this->idPaiOld->EditValue) != "" && is_numeric($this->idPaiOld->EditValue)) {
            $this->idPaiOld->EditValue = FormatNumber($this->idPaiOld->EditValue, null);
        }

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
                    $doc->exportCaption($this->id);
                    $doc->exportCaption($this->nmLocal);
                    $doc->exportCaption($this->idPai);
                    $doc->exportCaption($this->onde);
                    $doc->exportCaption($this->nivel);
                    $doc->exportCaption($this->idRegiaoContinente);
                    $doc->exportCaption($this->latitude);
                    $doc->exportCaption($this->longitude);
                } else {
                    $doc->exportCaption($this->id);
                    $doc->exportCaption($this->nmLocal);
                    $doc->exportCaption($this->idPai);
                    $doc->exportCaption($this->onde);
                    $doc->exportCaption($this->nivel);
                    $doc->exportCaption($this->idRegiaoContinente);
                    $doc->exportCaption($this->latitude);
                    $doc->exportCaption($this->longitude);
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
                        $doc->exportField($this->id);
                        $doc->exportField($this->nmLocal);
                        $doc->exportField($this->idPai);
                        $doc->exportField($this->onde);
                        $doc->exportField($this->nivel);
                        $doc->exportField($this->idRegiaoContinente);
                        $doc->exportField($this->latitude);
                        $doc->exportField($this->longitude);
                    } else {
                        $doc->exportField($this->id);
                        $doc->exportField($this->nmLocal);
                        $doc->exportField($this->idPai);
                        $doc->exportField($this->onde);
                        $doc->exportField($this->nivel);
                        $doc->exportField($this->idRegiaoContinente);
                        $doc->exportField($this->latitude);
                        $doc->exportField($this->longitude);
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

    // Write Audit Trail start/end for grid update
    public function writeAuditTrailDummy($typ)
    {
        $table = 'p_be_localidade_tree';
        $usr = CurrentUserName();
        WriteAuditLog($usr, $typ, $table, "", "", "", "");
    }

    // Write Audit Trail (add page)
    public function writeAuditTrailOnAdd(&$rs)
    {
        global $Language;
        if (!$this->AuditTrailOnAdd) {
            return;
        }
        $table = 'p_be_localidade_tree';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['id'];

        // Write Audit Trail
        $usr = CurrentUserName();
        foreach (array_keys($rs) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && $this->Fields[$fldname]->DataType != DATATYPE_BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") {
                    $newvalue = $Language->phrase("PasswordMask"); // Password Field
                } elseif ($this->Fields[$fldname]->DataType == DATATYPE_MEMO) {
                    if (Config("AUDIT_TRAIL_TO_DATABASE")) {
                        $newvalue = $rs[$fldname];
                    } else {
                        $newvalue = "[MEMO]"; // Memo Field
                    }
                } elseif ($this->Fields[$fldname]->DataType == DATATYPE_XML) {
                    $newvalue = "[XML]"; // XML Field
                } else {
                    $newvalue = $rs[$fldname];
                }
                WriteAuditLog($usr, "A", $table, $fldname, $key, "", $newvalue);
            }
        }
    }

    // Write Audit Trail (edit page)
    public function writeAuditTrailOnEdit(&$rsold, &$rsnew)
    {
        global $Language;
        if (!$this->AuditTrailOnEdit) {
            return;
        }
        $table = 'p_be_localidade_tree';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rsold['id'];

        // Write Audit Trail
        $usr = CurrentUserName();
        foreach (array_keys($rsnew) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && array_key_exists($fldname, $rsold) && $this->Fields[$fldname]->DataType != DATATYPE_BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->DataType == DATATYPE_DATE) { // DateTime field
                    $modified = (FormatDateTime($rsold[$fldname], 0) != FormatDateTime($rsnew[$fldname], 0));
                } else {
                    $modified = !CompareValue($rsold[$fldname], $rsnew[$fldname]);
                }
                if ($modified) {
                    if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") { // Password Field
                        $oldvalue = $Language->phrase("PasswordMask");
                        $newvalue = $Language->phrase("PasswordMask");
                    } elseif ($this->Fields[$fldname]->DataType == DATATYPE_MEMO) { // Memo field
                        if (Config("AUDIT_TRAIL_TO_DATABASE")) {
                            $oldvalue = $rsold[$fldname];
                            $newvalue = $rsnew[$fldname];
                        } else {
                            $oldvalue = "[MEMO]";
                            $newvalue = "[MEMO]";
                        }
                    } elseif ($this->Fields[$fldname]->DataType == DATATYPE_XML) { // XML field
                        $oldvalue = "[XML]";
                        $newvalue = "[XML]";
                    } else {
                        $oldvalue = $rsold[$fldname];
                        $newvalue = $rsnew[$fldname];
                    }
                    WriteAuditLog($usr, "U", $table, $fldname, $key, $oldvalue, $newvalue);
                }
            }
        }
    }

    // Write Audit Trail (delete page)
    public function writeAuditTrailOnDelete(&$rs)
    {
        global $Language;
        if (!$this->AuditTrailOnDelete) {
            return;
        }
        $table = 'p_be_localidade_tree';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['id'];

        // Write Audit Trail
        $curUser = CurrentUserName();
        foreach (array_keys($rs) as $fldname) {
            if (array_key_exists($fldname, $this->Fields) && $this->Fields[$fldname]->DataType != DATATYPE_BLOB) { // Ignore BLOB fields
                if ($this->Fields[$fldname]->HtmlTag == "PASSWORD") {
                    $oldvalue = $Language->phrase("PasswordMask"); // Password Field
                } elseif ($this->Fields[$fldname]->DataType == DATATYPE_MEMO) {
                    if (Config("AUDIT_TRAIL_TO_DATABASE")) {
                        $oldvalue = $rs[$fldname];
                    } else {
                        $oldvalue = "[MEMO]"; // Memo field
                    }
                } elseif ($this->Fields[$fldname]->DataType == DATATYPE_XML) {
                    $oldvalue = "[XML]"; // XML field
                } else {
                    $oldvalue = $rs[$fldname];
                }
                WriteAuditLog($curUser, "D", $table, $fldname, $key, $oldvalue, "");
            }
        }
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
        $mens="";
    	$pode= podeEliminar($rs["id"],"localidade",$mens);
    	if (!$pode) $this->CancelMessage =$mens;
    	return $pode;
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
    if ($this->latitude->CurrentValue<>0){
    	$link="http://maps.google.com/?q=" . $this->latitude->CurrentValue .
    	"," . $this->longitude->CurrentValue . "&z=1";
    	$this->nmLocal->ViewValue="<a target='_blank' href='" . $link . "'>" . $this->nmLocal->ViewValue . "</a>";
    	//$this->nmlocal->Href=$link;
    }
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
