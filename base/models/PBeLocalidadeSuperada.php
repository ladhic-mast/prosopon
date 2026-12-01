<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_be_localidade_superada
 */
class PBeLocalidadeSuperada extends DbTable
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
    public $idSuperada;
    public $idCorreto;
    public $idOri;
    public $nmLocalOri;
    public $idPaiOri;
    public $ondeOri;
    public $nivelOri;
    public $idRegiaoContinenteOri;
    public $latitudeOri;
    public $longitudeOri;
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
        $this->TableVar = 'p_be_localidade_superada';
        $this->TableName = 'p_be_localidade_superada';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_be_localidade_superada`";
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

        // idSuperada
        $this->idSuperada = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_idSuperada',
            'idSuperada',
            '`idSuperada`',
            '`idSuperada`',
            3,
            11,
            -1,
            false,
            '`idSuperada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->idSuperada->InputTextType = "text";
        $this->idSuperada->IsAutoIncrement = true; // Autoincrement field
        $this->idSuperada->IsPrimaryKey = true; // Primary key field
        $this->idSuperada->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idSuperada'] = &$this->idSuperada;

        // idCorreto
        $this->idCorreto = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_idCorreto',
            'idCorreto',
            '`idCorreto`',
            '`idCorreto`',
            3,
            11,
            -1,
            false,
            '`idCorreto`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->idCorreto->InputTextType = "text";
        $this->idCorreto->Nullable = false; // NOT NULL field
        $this->idCorreto->Required = true; // Required field
        $this->idCorreto->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->idCorreto->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->idCorreto->Lookup = new Lookup('idCorreto', 'p_be_localidade_tree', false, 'id', ["nmLocal","","",""], [], [], [], [], [], [], '', '', "`nmLocal`");
        $this->idCorreto->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idCorreto'] = &$this->idCorreto;

        // idOri
        $this->idOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_idOri',
            'idOri',
            '`idOri`',
            '`idOri`',
            3,
            11,
            -1,
            false,
            '`idOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idOri->InputTextType = "text";
        $this->idOri->Nullable = false; // NOT NULL field
        $this->idOri->Required = true; // Required field
        $this->idOri->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idOri'] = &$this->idOri;

        // nmLocalOri
        $this->nmLocalOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_nmLocalOri',
            'nmLocalOri',
            '`nmLocalOri`',
            '`nmLocalOri`',
            200,
            50,
            -1,
            false,
            '`nmLocalOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocalOri->InputTextType = "text";
        $this->nmLocalOri->Nullable = false; // NOT NULL field
        $this->nmLocalOri->Required = true; // Required field
        $this->Fields['nmLocalOri'] = &$this->nmLocalOri;

        // idPaiOri
        $this->idPaiOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_idPaiOri',
            'idPaiOri',
            '`idPaiOri`',
            '`idPaiOri`',
            3,
            11,
            -1,
            false,
            '`idPaiOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idPaiOri->InputTextType = "text";
        $this->idPaiOri->Nullable = false; // NOT NULL field
        $this->idPaiOri->Required = true; // Required field
        $this->idPaiOri->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPaiOri'] = &$this->idPaiOri;

        // ondeOri
        $this->ondeOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_ondeOri',
            'ondeOri',
            '`ondeOri`',
            '`ondeOri`',
            200,
            10,
            -1,
            false,
            '`ondeOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->ondeOri->InputTextType = "text";
        $this->ondeOri->Nullable = false; // NOT NULL field
        $this->ondeOri->Required = true; // Required field
        $this->Fields['ondeOri'] = &$this->ondeOri;

        // nivelOri
        $this->nivelOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_nivelOri',
            'nivelOri',
            '`nivelOri`',
            '`nivelOri`',
            16,
            4,
            -1,
            false,
            '`nivelOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nivelOri->InputTextType = "text";
        $this->nivelOri->Nullable = false; // NOT NULL field
        $this->nivelOri->Required = true; // Required field
        $this->nivelOri->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['nivelOri'] = &$this->nivelOri;

        // idRegiaoContinenteOri
        $this->idRegiaoContinenteOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_idRegiaoContinenteOri',
            'idRegiaoContinenteOri',
            '`idRegiaoContinenteOri`',
            '`idRegiaoContinenteOri`',
            3,
            11,
            -1,
            false,
            '`idRegiaoContinenteOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->idRegiaoContinenteOri->InputTextType = "text";
        $this->idRegiaoContinenteOri->Nullable = false; // NOT NULL field
        $this->idRegiaoContinenteOri->Required = true; // Required field
        $this->idRegiaoContinenteOri->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idRegiaoContinenteOri'] = &$this->idRegiaoContinenteOri;

        // latitudeOri
        $this->latitudeOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_latitudeOri',
            'latitudeOri',
            '`latitudeOri`',
            '`latitudeOri`',
            131,
            10,
            -1,
            false,
            '`latitudeOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->latitudeOri->InputTextType = "text";
        $this->latitudeOri->Nullable = false; // NOT NULL field
        $this->latitudeOri->Required = true; // Required field
        $this->latitudeOri->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['latitudeOri'] = &$this->latitudeOri;

        // longitudeOri
        $this->longitudeOri = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
            'x_longitudeOri',
            'longitudeOri',
            '`longitudeOri`',
            '`longitudeOri`',
            131,
            11,
            -1,
            false,
            '`longitudeOri`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->longitudeOri->InputTextType = "text";
        $this->longitudeOri->Nullable = false; // NOT NULL field
        $this->longitudeOri->Required = true; // Required field
        $this->longitudeOri->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['longitudeOri'] = &$this->longitudeOri;

        // por
        $this->por = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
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
        $this->por->Sortable = false; // Allow sort
        $this->Fields['por'] = &$this->por;

        // quando
        $this->quando = new DbField(
            'p_be_localidade_superada',
            'p_be_localidade_superada',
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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_be_localidade_superada`";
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
            $this->idSuperada->setDbValue($conn->lastInsertId());
            $rs['idSuperada'] = $this->idSuperada->DbValue;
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
            if (array_key_exists('idSuperada', $rs)) {
                AddFilter($where, QuotedName('idSuperada', $this->Dbid) . '=' . QuotedValue($rs['idSuperada'], $this->idSuperada->DataType, $this->Dbid));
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
        $this->idSuperada->DbValue = $row['idSuperada'];
        $this->idCorreto->DbValue = $row['idCorreto'];
        $this->idOri->DbValue = $row['idOri'];
        $this->nmLocalOri->DbValue = $row['nmLocalOri'];
        $this->idPaiOri->DbValue = $row['idPaiOri'];
        $this->ondeOri->DbValue = $row['ondeOri'];
        $this->nivelOri->DbValue = $row['nivelOri'];
        $this->idRegiaoContinenteOri->DbValue = $row['idRegiaoContinenteOri'];
        $this->latitudeOri->DbValue = $row['latitudeOri'];
        $this->longitudeOri->DbValue = $row['longitudeOri'];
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
        return "`idSuperada` = @idSuperada@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idSuperada->CurrentValue : $this->idSuperada->OldValue;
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
                $this->idSuperada->CurrentValue = $keys[0];
            } else {
                $this->idSuperada->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idSuperada', $row) ? $row['idSuperada'] : null;
        } else {
            $val = $this->idSuperada->OldValue !== null ? $this->idSuperada->OldValue : $this->idSuperada->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idSuperada@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("pbelocalidadesuperadalist");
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
        if ($pageName == "pbelocalidadesuperadaview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pbelocalidadesuperadaedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pbelocalidadesuperadaadd") {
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
                return "PBeLocalidadeSuperadaView";
            case Config("API_ADD_ACTION"):
                return "PBeLocalidadeSuperadaAdd";
            case Config("API_EDIT_ACTION"):
                return "PBeLocalidadeSuperadaEdit";
            case Config("API_DELETE_ACTION"):
                return "PBeLocalidadeSuperadaDelete";
            case Config("API_LIST_ACTION"):
                return "PBeLocalidadeSuperadaList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pbelocalidadesuperadalist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pbelocalidadesuperadaview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pbelocalidadesuperadaview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pbelocalidadesuperadaadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pbelocalidadesuperadaadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pbelocalidadesuperadaedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pbelocalidadesuperadaadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pbelocalidadesuperadadelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idSuperada\":" . JsonEncode($this->idSuperada->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idSuperada->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idSuperada->CurrentValue);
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
            if (($keyValue = Param("idSuperada") ?? Route("idSuperada")) !== null) {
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
                $this->idSuperada->CurrentValue = $key;
            } else {
                $this->idSuperada->OldValue = $key;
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
        $this->idSuperada->setDbValue($row['idSuperada']);
        $this->idCorreto->setDbValue($row['idCorreto']);
        $this->idOri->setDbValue($row['idOri']);
        $this->nmLocalOri->setDbValue($row['nmLocalOri']);
        $this->idPaiOri->setDbValue($row['idPaiOri']);
        $this->ondeOri->setDbValue($row['ondeOri']);
        $this->nivelOri->setDbValue($row['nivelOri']);
        $this->idRegiaoContinenteOri->setDbValue($row['idRegiaoContinenteOri']);
        $this->latitudeOri->setDbValue($row['latitudeOri']);
        $this->longitudeOri->setDbValue($row['longitudeOri']);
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

        // idSuperada

        // idCorreto

        // idOri

        // nmLocalOri

        // idPaiOri

        // ondeOri

        // nivelOri

        // idRegiaoContinenteOri

        // latitudeOri

        // longitudeOri

        // por

        // quando

        // idSuperada
        $this->idSuperada->ViewValue = $this->idSuperada->CurrentValue;
        $this->idSuperada->ViewCustomAttributes = "";

        // idCorreto
        $curVal = strval($this->idCorreto->CurrentValue);
        if ($curVal != "") {
            $this->idCorreto->ViewValue = $this->idCorreto->lookupCacheOption($curVal);
            if ($this->idCorreto->ViewValue === null) { // Lookup from database
                $filterWrk = "`id`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                $sqlWrk = $this->idCorreto->Lookup->getSql(false, $filterWrk, '', $this, true, true);
                $conn = Conn();
                $config = $conn->getConfiguration();
                $config->setResultCacheImpl($this->Cache);
                $rswrk = $conn->executeCacheQuery($sqlWrk, [], [], $this->CacheProfile)->fetchAll();
                $ari = count($rswrk);
                if ($ari > 0) { // Lookup values found
                    $arwrk = $this->idCorreto->Lookup->renderViewRow($rswrk[0]);
                    $this->idCorreto->ViewValue = $this->idCorreto->displayValue($arwrk);
                } else {
                    $this->idCorreto->ViewValue = FormatNumber($this->idCorreto->CurrentValue, $this->idCorreto->formatPattern());
                }
            }
        } else {
            $this->idCorreto->ViewValue = null;
        }
        $this->idCorreto->ViewCustomAttributes = "";

        // idOri
        $this->idOri->ViewValue = $this->idOri->CurrentValue;
        $this->idOri->ViewValue = FormatNumber($this->idOri->ViewValue, $this->idOri->formatPattern());
        $this->idOri->ViewCustomAttributes = "";

        // nmLocalOri
        $this->nmLocalOri->ViewValue = $this->nmLocalOri->CurrentValue;
        $this->nmLocalOri->ViewCustomAttributes = "";

        // idPaiOri
        $this->idPaiOri->ViewValue = $this->idPaiOri->CurrentValue;
        $this->idPaiOri->ViewValue = FormatNumber($this->idPaiOri->ViewValue, $this->idPaiOri->formatPattern());
        $this->idPaiOri->ViewCustomAttributes = "";

        // ondeOri
        $this->ondeOri->ViewValue = $this->ondeOri->CurrentValue;
        $this->ondeOri->ViewCustomAttributes = "";

        // nivelOri
        $this->nivelOri->ViewValue = $this->nivelOri->CurrentValue;
        $this->nivelOri->ViewValue = FormatNumber($this->nivelOri->ViewValue, $this->nivelOri->formatPattern());
        $this->nivelOri->ViewCustomAttributes = "";

        // idRegiaoContinenteOri
        $this->idRegiaoContinenteOri->ViewValue = $this->idRegiaoContinenteOri->CurrentValue;
        $this->idRegiaoContinenteOri->ViewValue = FormatNumber($this->idRegiaoContinenteOri->ViewValue, $this->idRegiaoContinenteOri->formatPattern());
        $this->idRegiaoContinenteOri->ViewCustomAttributes = "";

        // latitudeOri
        $this->latitudeOri->ViewValue = $this->latitudeOri->CurrentValue;
        $this->latitudeOri->ViewValue = FormatNumber($this->latitudeOri->ViewValue, $this->latitudeOri->formatPattern());
        $this->latitudeOri->ViewCustomAttributes = "";

        // longitudeOri
        $this->longitudeOri->ViewValue = $this->longitudeOri->CurrentValue;
        $this->longitudeOri->ViewValue = FormatNumber($this->longitudeOri->ViewValue, $this->longitudeOri->formatPattern());
        $this->longitudeOri->ViewCustomAttributes = "";

        // por
        $this->por->ViewValue = $this->por->CurrentValue;
        $this->por->ViewCustomAttributes = "";

        // quando
        $this->quando->ViewValue = $this->quando->CurrentValue;
        $this->quando->ViewValue = FormatDateTime($this->quando->ViewValue, $this->quando->formatPattern());
        $this->quando->ViewCustomAttributes = "";

        // idSuperada
        $this->idSuperada->LinkCustomAttributes = "";
        $this->idSuperada->HrefValue = "";
        $this->idSuperada->TooltipValue = "";

        // idCorreto
        $this->idCorreto->LinkCustomAttributes = "";
        $this->idCorreto->HrefValue = "";
        $this->idCorreto->TooltipValue = "";

        // idOri
        $this->idOri->LinkCustomAttributes = "";
        $this->idOri->HrefValue = "";
        $this->idOri->TooltipValue = "";

        // nmLocalOri
        $this->nmLocalOri->LinkCustomAttributes = "";
        $this->nmLocalOri->HrefValue = "";
        $this->nmLocalOri->TooltipValue = "";

        // idPaiOri
        $this->idPaiOri->LinkCustomAttributes = "";
        $this->idPaiOri->HrefValue = "";
        $this->idPaiOri->TooltipValue = "";

        // ondeOri
        $this->ondeOri->LinkCustomAttributes = "";
        $this->ondeOri->HrefValue = "";
        $this->ondeOri->TooltipValue = "";

        // nivelOri
        $this->nivelOri->LinkCustomAttributes = "";
        $this->nivelOri->HrefValue = "";
        $this->nivelOri->TooltipValue = "";

        // idRegiaoContinenteOri
        $this->idRegiaoContinenteOri->LinkCustomAttributes = "";
        $this->idRegiaoContinenteOri->HrefValue = "";
        $this->idRegiaoContinenteOri->TooltipValue = "";

        // latitudeOri
        $this->latitudeOri->LinkCustomAttributes = "";
        $this->latitudeOri->HrefValue = "";
        $this->latitudeOri->TooltipValue = "";

        // longitudeOri
        $this->longitudeOri->LinkCustomAttributes = "";
        $this->longitudeOri->HrefValue = "";
        $this->longitudeOri->TooltipValue = "";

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

        // idSuperada
        $this->idSuperada->setupEditAttributes();
        $this->idSuperada->EditCustomAttributes = "";
        $this->idSuperada->EditValue = $this->idSuperada->CurrentValue;
        $this->idSuperada->ViewCustomAttributes = "";

        // idCorreto
        $this->idCorreto->setupEditAttributes();
        $this->idCorreto->EditCustomAttributes = "";

        // idOri
        $this->idOri->setupEditAttributes();
        $this->idOri->EditCustomAttributes = "";
        $this->idOri->EditValue = $this->idOri->CurrentValue;
        if (strval($this->idOri->EditValue) != "" && is_numeric($this->idOri->EditValue)) {
            $this->idOri->EditValue = FormatNumber($this->idOri->EditValue, null);
        }

        // nmLocalOri
        $this->nmLocalOri->setupEditAttributes();
        $this->nmLocalOri->EditCustomAttributes = "";
        if (!$this->nmLocalOri->Raw) {
            $this->nmLocalOri->CurrentValue = HtmlDecode($this->nmLocalOri->CurrentValue);
        }
        $this->nmLocalOri->EditValue = $this->nmLocalOri->CurrentValue;

        // idPaiOri
        $this->idPaiOri->setupEditAttributes();
        $this->idPaiOri->EditCustomAttributes = "";
        $this->idPaiOri->EditValue = $this->idPaiOri->CurrentValue;
        if (strval($this->idPaiOri->EditValue) != "" && is_numeric($this->idPaiOri->EditValue)) {
            $this->idPaiOri->EditValue = FormatNumber($this->idPaiOri->EditValue, null);
        }

        // ondeOri
        $this->ondeOri->setupEditAttributes();
        $this->ondeOri->EditCustomAttributes = "";
        if (!$this->ondeOri->Raw) {
            $this->ondeOri->CurrentValue = HtmlDecode($this->ondeOri->CurrentValue);
        }
        $this->ondeOri->EditValue = $this->ondeOri->CurrentValue;

        // nivelOri
        $this->nivelOri->setupEditAttributes();
        $this->nivelOri->EditCustomAttributes = "";
        $this->nivelOri->EditValue = $this->nivelOri->CurrentValue;
        if (strval($this->nivelOri->EditValue) != "" && is_numeric($this->nivelOri->EditValue)) {
            $this->nivelOri->EditValue = FormatNumber($this->nivelOri->EditValue, null);
        }

        // idRegiaoContinenteOri
        $this->idRegiaoContinenteOri->setupEditAttributes();
        $this->idRegiaoContinenteOri->EditCustomAttributes = "";
        $this->idRegiaoContinenteOri->EditValue = $this->idRegiaoContinenteOri->CurrentValue;
        if (strval($this->idRegiaoContinenteOri->EditValue) != "" && is_numeric($this->idRegiaoContinenteOri->EditValue)) {
            $this->idRegiaoContinenteOri->EditValue = FormatNumber($this->idRegiaoContinenteOri->EditValue, null);
        }

        // latitudeOri
        $this->latitudeOri->setupEditAttributes();
        $this->latitudeOri->EditCustomAttributes = "";
        $this->latitudeOri->EditValue = $this->latitudeOri->CurrentValue;
        if (strval($this->latitudeOri->EditValue) != "" && is_numeric($this->latitudeOri->EditValue)) {
            $this->latitudeOri->EditValue = FormatNumber($this->latitudeOri->EditValue, null);
        }

        // longitudeOri
        $this->longitudeOri->setupEditAttributes();
        $this->longitudeOri->EditCustomAttributes = "";
        $this->longitudeOri->EditValue = $this->longitudeOri->CurrentValue;
        if (strval($this->longitudeOri->EditValue) != "" && is_numeric($this->longitudeOri->EditValue)) {
            $this->longitudeOri->EditValue = FormatNumber($this->longitudeOri->EditValue, null);
        }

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
                    $doc->exportCaption($this->idSuperada);
                    $doc->exportCaption($this->idCorreto);
                    $doc->exportCaption($this->idOri);
                    $doc->exportCaption($this->nmLocalOri);
                    $doc->exportCaption($this->idPaiOri);
                    $doc->exportCaption($this->ondeOri);
                    $doc->exportCaption($this->nivelOri);
                    $doc->exportCaption($this->idRegiaoContinenteOri);
                    $doc->exportCaption($this->latitudeOri);
                    $doc->exportCaption($this->longitudeOri);
                    $doc->exportCaption($this->por);
                    $doc->exportCaption($this->quando);
                } else {
                    $doc->exportCaption($this->idSuperada);
                    $doc->exportCaption($this->idCorreto);
                    $doc->exportCaption($this->idOri);
                    $doc->exportCaption($this->nmLocalOri);
                    $doc->exportCaption($this->idPaiOri);
                    $doc->exportCaption($this->ondeOri);
                    $doc->exportCaption($this->nivelOri);
                    $doc->exportCaption($this->idRegiaoContinenteOri);
                    $doc->exportCaption($this->latitudeOri);
                    $doc->exportCaption($this->longitudeOri);
                    $doc->exportCaption($this->por);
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
                        $doc->exportField($this->idSuperada);
                        $doc->exportField($this->idCorreto);
                        $doc->exportField($this->idOri);
                        $doc->exportField($this->nmLocalOri);
                        $doc->exportField($this->idPaiOri);
                        $doc->exportField($this->ondeOri);
                        $doc->exportField($this->nivelOri);
                        $doc->exportField($this->idRegiaoContinenteOri);
                        $doc->exportField($this->latitudeOri);
                        $doc->exportField($this->longitudeOri);
                        $doc->exportField($this->por);
                        $doc->exportField($this->quando);
                    } else {
                        $doc->exportField($this->idSuperada);
                        $doc->exportField($this->idCorreto);
                        $doc->exportField($this->idOri);
                        $doc->exportField($this->nmLocalOri);
                        $doc->exportField($this->idPaiOri);
                        $doc->exportField($this->ondeOri);
                        $doc->exportField($this->nivelOri);
                        $doc->exportField($this->idRegiaoContinenteOri);
                        $doc->exportField($this->latitudeOri);
                        $doc->exportField($this->longitudeOri);
                        $doc->exportField($this->por);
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
