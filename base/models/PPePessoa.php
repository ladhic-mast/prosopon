<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_pe_pessoa
 */
class PPePessoa extends DbTable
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
    public $idPessoa;
    public $nmPessoa;
    public $nmReduzido;
    public $sexo;
    public $flagNomeCorreto;
    public $idLattes10;
    public $idLattes16;
    public $idLattes16back;
    public $idCaso2;
    public $idAreaCon;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_pe_pessoa';
        $this->TableName = 'p_pe_pessoa';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_pe_pessoa`";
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
        $this->BasicSearch->TypeDefault = "AND";

        // idPessoa
        $this->idPessoa = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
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
            'NO'
        );
        $this->idPessoa->InputTextType = "text";
        $this->idPessoa->IsAutoIncrement = true; // Autoincrement field
        $this->idPessoa->IsPrimaryKey = true; // Primary key field
        $this->idPessoa->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPessoa'] = &$this->idPessoa;

        // nmPessoa
        $this->nmPessoa = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_nmPessoa',
            'nmPessoa',
            '`nmPessoa`',
            '`nmPessoa`',
            200,
            150,
            -1,
            false,
            '`nmPessoa`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmPessoa->InputTextType = "text";
        $this->nmPessoa->Nullable = false; // NOT NULL field
        $this->nmPessoa->Required = true; // Required field
        $this->Fields['nmPessoa'] = &$this->nmPessoa;

        // nmReduzido
        $this->nmReduzido = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_nmReduzido',
            'nmReduzido',
            '`nmReduzido`',
            '`nmReduzido`',
            200,
            150,
            -1,
            false,
            '`nmReduzido`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmReduzido->InputTextType = "text";
        $this->nmReduzido->Nullable = false; // NOT NULL field
        $this->nmReduzido->Required = true; // Required field
        $this->nmReduzido->Sortable = false; // Allow sort
        $this->Fields['nmReduzido'] = &$this->nmReduzido;

        // sexo
        $this->sexo = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_sexo',
            'sexo',
            '`sexo`',
            '`sexo`',
            200,
            3,
            -1,
            false,
            '`sexo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->sexo->InputTextType = "text";
        $this->sexo->Sortable = false; // Allow sort
        $this->Fields['sexo'] = &$this->sexo;

        // flagNomeCorreto
        $this->flagNomeCorreto = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_flagNomeCorreto',
            'flagNomeCorreto',
            '`flagNomeCorreto`',
            '`flagNomeCorreto`',
            16,
            4,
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

        // idLattes10
        $this->idLattes10 = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_idLattes10',
            'idLattes10',
            '`idLattes10`',
            '`idLattes10`',
            200,
            10,
            -1,
            false,
            '`idLattes10`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idLattes10->InputTextType = "text";
        $this->idLattes10->Nullable = false; // NOT NULL field
        $this->idLattes10->Required = true; // Required field
        $this->Fields['idLattes10'] = &$this->idLattes10;

        // idLattes16
        $this->idLattes16 = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_idLattes16',
            'idLattes16',
            '`idLattes16`',
            '`idLattes16`',
            200,
            16,
            -1,
            false,
            '`idLattes16`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idLattes16->InputTextType = "text";
        $this->idLattes16->Nullable = false; // NOT NULL field
        $this->idLattes16->Required = true; // Required field
        $this->idLattes16->Sortable = false; // Allow sort
        $this->Fields['idLattes16'] = &$this->idLattes16;

        // idLattes16back
        $this->idLattes16back = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_idLattes16back',
            'idLattes16back',
            '`idLattes16back`',
            '`idLattes16back`',
            200,
            16,
            -1,
            false,
            '`idLattes16back`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idLattes16back->InputTextType = "text";
        $this->idLattes16back->Nullable = false; // NOT NULL field
        $this->idLattes16back->Sortable = false; // Allow sort
        $this->Fields['idLattes16back'] = &$this->idLattes16back;

        // idCaso2
        $this->idCaso2 = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_idCaso2',
            'idCaso2',
            '`idCaso2`',
            '`idCaso2`',
            3,
            11,
            -1,
            false,
            '`idCaso2`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idCaso2->InputTextType = "text";
        $this->idCaso2->Sortable = false; // Allow sort
        $this->idCaso2->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idCaso2'] = &$this->idCaso2;

        // idAreaCon
        $this->idAreaCon = new DbField(
            'p_pe_pessoa',
            'p_pe_pessoa',
            'x_idAreaCon',
            'idAreaCon',
            '`idAreaCon`',
            '`idAreaCon`',
            3,
            11,
            -1,
            false,
            '`idAreaCon`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->idAreaCon->InputTextType = "text";
        $this->idAreaCon->Nullable = false; // NOT NULL field
        $this->idAreaCon->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->idAreaCon->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->idAreaCon->Lookup = new Lookup('idAreaCon', 'p_pe_area_conhecimento', false, 'idAreaCon', ["areaConhecimento","","",""], [], [], [], [], [], [], '`areaConhecimento`', '', "`areaConhecimento`");
        $this->idAreaCon->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idAreaCon'] = &$this->idAreaCon;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_pe_pessoa`";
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
            $this->idPessoa->setDbValue($conn->lastInsertId());
            $rs['idPessoa'] = $this->idPessoa->DbValue;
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
            $fldname = 'idPessoa';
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
            if (array_key_exists('idPessoa', $rs)) {
                AddFilter($where, QuotedName('idPessoa', $this->Dbid) . '=' . QuotedValue($rs['idPessoa'], $this->idPessoa->DataType, $this->Dbid));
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
        $this->idPessoa->DbValue = $row['idPessoa'];
        $this->nmPessoa->DbValue = $row['nmPessoa'];
        $this->nmReduzido->DbValue = $row['nmReduzido'];
        $this->sexo->DbValue = $row['sexo'];
        $this->flagNomeCorreto->DbValue = $row['flagNomeCorreto'];
        $this->idLattes10->DbValue = $row['idLattes10'];
        $this->idLattes16->DbValue = $row['idLattes16'];
        $this->idLattes16back->DbValue = $row['idLattes16back'];
        $this->idCaso2->DbValue = $row['idCaso2'];
        $this->idAreaCon->DbValue = $row['idAreaCon'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`idPessoa` = @idPessoa@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idPessoa->CurrentValue : $this->idPessoa->OldValue;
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
                $this->idPessoa->CurrentValue = $keys[0];
            } else {
                $this->idPessoa->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idPessoa', $row) ? $row['idPessoa'] : null;
        } else {
            $val = $this->idPessoa->OldValue !== null ? $this->idPessoa->OldValue : $this->idPessoa->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idPessoa@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("ppepessoalist");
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
        if ($pageName == "ppepessoaview") {
            return $Language->phrase("View");
        } elseif ($pageName == "ppepessoaedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "ppepessoaadd") {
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
                return "PPePessoaView";
            case Config("API_ADD_ACTION"):
                return "PPePessoaAdd";
            case Config("API_EDIT_ACTION"):
                return "PPePessoaEdit";
            case Config("API_DELETE_ACTION"):
                return "PPePessoaDelete";
            case Config("API_LIST_ACTION"):
                return "PPePessoaList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "ppepessoalist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ppepessoaview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppepessoaview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ppepessoaadd?" . $this->getUrlParm($parm);
        } else {
            $url = "ppepessoaadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("ppepessoaedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("ppepessoaadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("ppepessoadelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idPessoa\":" . JsonEncode($this->idPessoa->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idPessoa->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idPessoa->CurrentValue);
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
            if (($keyValue = Param("idPessoa") ?? Route("idPessoa")) !== null) {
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
                $this->idPessoa->CurrentValue = $key;
            } else {
                $this->idPessoa->OldValue = $key;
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

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // idPessoa

        // nmPessoa

        // nmReduzido

        // sexo
        $this->sexo->CellCssStyle = "white-space: nowrap;";

        // flagNomeCorreto

        // idLattes10
        $this->idLattes10->CellCssStyle = "white-space: nowrap;";

        // idLattes16
        $this->idLattes16->CellCssStyle = "white-space: nowrap;";

        // idLattes16back
        $this->idLattes16back->CellCssStyle = "white-space: nowrap;";

        // idCaso2
        $this->idCaso2->CellCssStyle = "white-space: nowrap;";

        // idAreaCon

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

        // idLattes16back
        $this->idLattes16back->ViewValue = $this->idLattes16back->CurrentValue;
        $this->idLattes16back->ViewCustomAttributes = "";

        // idCaso2
        $this->idCaso2->ViewValue = $this->idCaso2->CurrentValue;
        $this->idCaso2->ViewValue = FormatNumber($this->idCaso2->ViewValue, $this->idCaso2->formatPattern());
        $this->idCaso2->ViewCustomAttributes = "";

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

        // idPessoa
        $this->idPessoa->LinkCustomAttributes = "";
        $this->idPessoa->HrefValue = "";
        $this->idPessoa->TooltipValue = "";

        // nmPessoa
        $this->nmPessoa->LinkCustomAttributes = "";
        $this->nmPessoa->HrefValue = "";
        $this->nmPessoa->TooltipValue = "";

        // nmReduzido
        $this->nmReduzido->LinkCustomAttributes = "";
        $this->nmReduzido->HrefValue = "";
        $this->nmReduzido->TooltipValue = "";

        // sexo
        $this->sexo->LinkCustomAttributes = "";
        $this->sexo->HrefValue = "";
        $this->sexo->TooltipValue = "";

        // flagNomeCorreto
        $this->flagNomeCorreto->LinkCustomAttributes = "";
        $this->flagNomeCorreto->HrefValue = "";
        $this->flagNomeCorreto->TooltipValue = "";

        // idLattes10
        $this->idLattes10->LinkCustomAttributes = "";
        $this->idLattes10->HrefValue = "";
        $this->idLattes10->TooltipValue = "";

        // idLattes16
        $this->idLattes16->LinkCustomAttributes = "";
        $this->idLattes16->HrefValue = "";
        $this->idLattes16->TooltipValue = "";

        // idLattes16back
        $this->idLattes16back->LinkCustomAttributes = "";
        $this->idLattes16back->HrefValue = "";
        $this->idLattes16back->TooltipValue = "";

        // idCaso2
        $this->idCaso2->LinkCustomAttributes = "";
        $this->idCaso2->HrefValue = "";
        $this->idCaso2->TooltipValue = "";

        // idAreaCon
        $this->idAreaCon->LinkCustomAttributes = "";
        $this->idAreaCon->HrefValue = "";
        $this->idAreaCon->TooltipValue = "";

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

        // idPessoa
        $this->idPessoa->setupEditAttributes();
        $this->idPessoa->EditCustomAttributes = "";
        $this->idPessoa->EditValue = $this->idPessoa->CurrentValue;
        $this->idPessoa->ViewCustomAttributes = "";

        // nmPessoa
        $this->nmPessoa->setupEditAttributes();
        $this->nmPessoa->EditCustomAttributes = "";
        if (!$this->nmPessoa->Raw) {
            $this->nmPessoa->CurrentValue = HtmlDecode($this->nmPessoa->CurrentValue);
        }
        $this->nmPessoa->EditValue = $this->nmPessoa->CurrentValue;

        // nmReduzido
        $this->nmReduzido->setupEditAttributes();
        $this->nmReduzido->EditCustomAttributes = "";
        if (!$this->nmReduzido->Raw) {
            $this->nmReduzido->CurrentValue = HtmlDecode($this->nmReduzido->CurrentValue);
        }
        $this->nmReduzido->EditValue = $this->nmReduzido->CurrentValue;

        // sexo
        $this->sexo->setupEditAttributes();
        $this->sexo->EditCustomAttributes = "";
        if (!$this->sexo->Raw) {
            $this->sexo->CurrentValue = HtmlDecode($this->sexo->CurrentValue);
        }
        $this->sexo->EditValue = $this->sexo->CurrentValue;

        // flagNomeCorreto
        $this->flagNomeCorreto->setupEditAttributes();
        $this->flagNomeCorreto->EditCustomAttributes = "";
        $this->flagNomeCorreto->EditValue = $this->flagNomeCorreto->CurrentValue;
        if (strval($this->flagNomeCorreto->EditValue) != "" && is_numeric($this->flagNomeCorreto->EditValue)) {
            $this->flagNomeCorreto->EditValue = FormatNumber($this->flagNomeCorreto->EditValue, null);
        }

        // idLattes10
        $this->idLattes10->setupEditAttributes();
        $this->idLattes10->EditCustomAttributes = "";
        if (!$this->idLattes10->Raw) {
            $this->idLattes10->CurrentValue = HtmlDecode($this->idLattes10->CurrentValue);
        }
        $this->idLattes10->EditValue = $this->idLattes10->CurrentValue;

        // idLattes16
        $this->idLattes16->setupEditAttributes();
        $this->idLattes16->EditCustomAttributes = "";
        if (!$this->idLattes16->Raw) {
            $this->idLattes16->CurrentValue = HtmlDecode($this->idLattes16->CurrentValue);
        }
        $this->idLattes16->EditValue = $this->idLattes16->CurrentValue;

        // idLattes16back
        $this->idLattes16back->setupEditAttributes();
        $this->idLattes16back->EditCustomAttributes = "";
        if (!$this->idLattes16back->Raw) {
            $this->idLattes16back->CurrentValue = HtmlDecode($this->idLattes16back->CurrentValue);
        }
        $this->idLattes16back->EditValue = $this->idLattes16back->CurrentValue;

        // idCaso2
        $this->idCaso2->setupEditAttributes();
        $this->idCaso2->EditCustomAttributes = "";
        $this->idCaso2->EditValue = $this->idCaso2->CurrentValue;
        if (strval($this->idCaso2->EditValue) != "" && is_numeric($this->idCaso2->EditValue)) {
            $this->idCaso2->EditValue = FormatNumber($this->idCaso2->EditValue, null);
        }

        // idAreaCon
        $this->idAreaCon->setupEditAttributes();
        $this->idAreaCon->EditCustomAttributes = "";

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
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->nmPessoa);
                    $doc->exportCaption($this->sexo);
                    $doc->exportCaption($this->idAreaCon);
                } else {
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->nmPessoa);
                    $doc->exportCaption($this->sexo);
                    $doc->exportCaption($this->idAreaCon);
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
                        $doc->exportField($this->idPessoa);
                        $doc->exportField($this->nmPessoa);
                        $doc->exportField($this->sexo);
                        $doc->exportField($this->idAreaCon);
                    } else {
                        $doc->exportField($this->idPessoa);
                        $doc->exportField($this->nmPessoa);
                        $doc->exportField($this->sexo);
                        $doc->exportField($this->idAreaCon);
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
        $table = 'p_pe_pessoa';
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
        $table = 'p_pe_pessoa';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idPessoa'];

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
        $table = 'p_pe_pessoa';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rsold['idPessoa'];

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
        $table = 'p_pe_pessoa';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idPessoa'];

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
        //var_dump($rsnew);exit();
        /*
        $sql="update p_pe_pessoa set nmReduzido=" . reduzirNome($rsnew["nmPessoa"]) .
         " where idPessoa=" . $rsold["idPessoa"];
         echo $sql;exit();
         */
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
    	$pode= podeEliminar($rs["idPessoa"],"pessoa",$mens);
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
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
