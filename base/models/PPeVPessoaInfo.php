<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_pe_v_pessoa_info
 */
class PPeVPessoaInfo extends DbTable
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
    public $idPessoa;
    public $nmPessoa;
    public $sexo;
    public $isBenef;
    public $idAreaCon;
    public $areaConhecimento;
    public $procNmInstitut;
    public $Quant;
    public $campoExtra;
    public $isSolic;
    public $isOrient;
    public $procAno;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_pe_v_pessoa_info';
        $this->TableName = 'p_pe_v_pessoa_info';
        $this->TableType = 'VIEW';

        // Update Table
        $this->UpdateTable = "`p_pe_v_pessoa_info`";
        $this->Dbid = 'DB';
        $this->ExportAll = false;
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

        // idPessoa
        $this->idPessoa = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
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
        $this->idPessoa->IsPrimaryKey = true; // Primary key field
        $this->idPessoa->IsForeignKey = true; // Foreign key field
        $this->idPessoa->Nullable = false; // NOT NULL field
        $this->idPessoa->Required = true; // Required field
        $this->idPessoa->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idPessoa'] = &$this->idPessoa;

        // nmPessoa
        $this->nmPessoa = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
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

        // sexo
        $this->sexo = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_sexo',
            'sexo',
            '`sexo`',
            '`sexo`',
            200,
            1,
            -1,
            false,
            '`sexo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->sexo->InputTextType = "text";
        $this->sexo->Nullable = false; // NOT NULL field
        $this->sexo->Required = true; // Required field
        $this->sexo->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->sexo->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->sexo->Lookup = new Lookup('sexo', 'p_pe_v_pessoa_info', false, '', ["","","",""], [], [], [], [], [], [], '', '', "");
        $this->sexo->OptionCount = 2;
        $this->Fields['sexo'] = &$this->sexo;

        // isBenef
        $this->isBenef = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_isBenef',
            'isBenef',
            '`isBenef`',
            '`isBenef`',
            131,
            25,
            -1,
            false,
            '`isBenef`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->isBenef->InputTextType = "text";
        $this->isBenef->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['isBenef'] = &$this->isBenef;

        // idAreaCon
        $this->idAreaCon = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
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
        $this->idAreaCon->Lookup = new Lookup('idAreaCon', 'p_pe_area_conhecimento', false, 'idAreaCon', ["areaConhecimento","","",""], [], [], [], [], [], [], '', '', "`areaConhecimento`");
        $this->idAreaCon->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idAreaCon'] = &$this->idAreaCon;

        // areaConhecimento
        $this->areaConhecimento = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_areaConhecimento',
            'areaConhecimento',
            '`areaConhecimento`',
            '`areaConhecimento`',
            200,
            50,
            -1,
            false,
            '`areaConhecimento`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->areaConhecimento->InputTextType = "text";
        $this->areaConhecimento->Nullable = false; // NOT NULL field
        $this->areaConhecimento->Required = true; // Required field
        $this->Fields['areaConhecimento'] = &$this->areaConhecimento;

        // procNmInstitut
        $this->procNmInstitut = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_procNmInstitut',
            'procNmInstitut',
            '`procNmInstitut`',
            '`procNmInstitut`',
            200,
            150,
            -1,
            false,
            '`procNmInstitut`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->procNmInstitut->InputTextType = "text";
        $this->procNmInstitut->Nullable = false; // NOT NULL field
        $this->Fields['procNmInstitut'] = &$this->procNmInstitut;

        // Quant
        $this->Quant = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_Quant',
            'Quant',
            '`Quant`',
            '`Quant`',
            20,
            21,
            -1,
            false,
            '`Quant`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->Quant->InputTextType = "text";
        $this->Quant->Nullable = false; // NOT NULL field
        $this->Quant->Required = true; // Required field
        $this->Quant->Sortable = false; // Allow sort
        $this->Quant->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['Quant'] = &$this->Quant;

        // campoExtra
        $this->campoExtra = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_campoExtra',
            'campoExtra',
            '`campoExtra`',
            '`campoExtra`',
            200,
            43,
            -1,
            false,
            '`campoExtra`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->campoExtra->InputTextType = "text";
        $this->campoExtra->Nullable = false; // NOT NULL field
        $this->campoExtra->Required = true; // Required field
        $this->campoExtra->Sortable = false; // Allow sort
        $this->Fields['campoExtra'] = &$this->campoExtra;

        // isSolic
        $this->isSolic = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_isSolic',
            'isSolic',
            '`isSolic`',
            '`isSolic`',
            131,
            25,
            -1,
            false,
            '`isSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->isSolic->InputTextType = "text";
        $this->isSolic->Sortable = false; // Allow sort
        $this->isSolic->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['isSolic'] = &$this->isSolic;

        // isOrient
        $this->isOrient = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_isOrient',
            'isOrient',
            '`isOrient`',
            '`isOrient`',
            131,
            25,
            -1,
            false,
            '`isOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->isOrient->InputTextType = "text";
        $this->isOrient->Sortable = false; // Allow sort
        $this->isOrient->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['isOrient'] = &$this->isOrient;

        // procAno
        $this->procAno = new DbField(
            'p_pe_v_pessoa_info',
            'p_pe_v_pessoa_info',
            'x_procAno',
            'procAno',
            '`procAno`',
            '`procAno`',
            16,
            4,
            -1,
            false,
            '`procAno`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->procAno->InputTextType = "text";
        $this->procAno->Nullable = false; // NOT NULL field
        $this->procAno->Sortable = false; // Allow sort
        $this->Fields['procAno'] = &$this->procAno;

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

    // Current detail table name
    public function getCurrentDetailTable()
    {
        return Session(PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_DETAIL_TABLE"));
    }

    public function setCurrentDetailTable($v)
    {
        $_SESSION[PROJECT_NAME . "_" . $this->TableVar . "_" . Config("TABLE_DETAIL_TABLE")] = $v;
    }

    // Get detail url
    public function getDetailUrl()
    {
        // Detail url
        $detailUrl = "";
        if ($this->getCurrentDetailTable() == "p_pe_v_pessoa_beneficio") {
            $detailUrl = Container("p_pe_v_pessoa_beneficio")->getListUrl() . "?" . Config("TABLE_SHOW_MASTER") . "=" . $this->TableVar;
            $detailUrl .= "&" . GetForeignKeyUrl("fk_idPessoa", $this->idPessoa->CurrentValue);
        }
        if ($detailUrl == "") {
            $detailUrl = "ppevpessoainfolist";
        }
        return $detailUrl;
    }

    // Table level SQL
    public function getSqlFrom() // From
    {
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_pe_v_pessoa_info`";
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
        $this->sexo->DbValue = $row['sexo'];
        $this->isBenef->DbValue = $row['isBenef'];
        $this->idAreaCon->DbValue = $row['idAreaCon'];
        $this->areaConhecimento->DbValue = $row['areaConhecimento'];
        $this->procNmInstitut->DbValue = $row['procNmInstitut'];
        $this->Quant->DbValue = $row['Quant'];
        $this->campoExtra->DbValue = $row['campoExtra'];
        $this->isSolic->DbValue = $row['isSolic'];
        $this->isOrient->DbValue = $row['isOrient'];
        $this->procAno->DbValue = $row['procAno'];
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
        return $_SESSION[$name] ?? GetUrl("ppevpessoainfolist");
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
        if ($pageName == "ppevpessoainfoview") {
            return $Language->phrase("View");
        } elseif ($pageName == "ppevpessoainfoedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "ppevpessoainfoadd") {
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
                return "PPeVPessoaInfoView";
            case Config("API_ADD_ACTION"):
                return "PPeVPessoaInfoAdd";
            case Config("API_EDIT_ACTION"):
                return "PPeVPessoaInfoEdit";
            case Config("API_DELETE_ACTION"):
                return "PPeVPessoaInfoDelete";
            case Config("API_LIST_ACTION"):
                return "PPeVPessoaInfoList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "ppevpessoainfolist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ppevpessoainfoview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppevpessoainfoview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ppevpessoainfoadd?" . $this->getUrlParm($parm);
        } else {
            $url = "ppevpessoainfoadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ppevpessoainfoedit", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppevpessoainfoedit", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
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
        if ($parm != "") {
            $url = $this->keyUrl("ppevpessoainfoadd", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppevpessoainfoadd", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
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
        return $this->keyUrl("ppevpessoainfodelete", $this->getUrlParm());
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
        $this->sexo->setDbValue($row['sexo']);
        $this->isBenef->setDbValue($row['isBenef']);
        $this->idAreaCon->setDbValue($row['idAreaCon']);
        $this->areaConhecimento->setDbValue($row['areaConhecimento']);
        $this->procNmInstitut->setDbValue($row['procNmInstitut']);
        $this->Quant->setDbValue($row['Quant']);
        $this->campoExtra->setDbValue($row['campoExtra']);
        $this->isSolic->setDbValue($row['isSolic']);
        $this->isOrient->setDbValue($row['isOrient']);
        $this->procAno->setDbValue($row['procAno']);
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
        $this->nmPessoa->CellCssStyle = "min-width: 200px;";

        // sexo

        // isBenef
        $this->isBenef->CellCssStyle = "min-width: 150px; white-space: nowrap;";

        // idAreaCon

        // areaConhecimento

        // procNmInstitut
        $this->procNmInstitut->CellCssStyle = "min-width: 200px;";

        // Quant
        $this->Quant->CellCssStyle = "white-space: nowrap;";

        // campoExtra
        $this->campoExtra->CellCssStyle = "white-space: nowrap;";

        // isSolic
        $this->isSolic->CellCssStyle = "white-space: nowrap;";

        // isOrient
        $this->isOrient->CellCssStyle = "white-space: nowrap;";

        // procAno

        // idPessoa
        $this->idPessoa->ViewValue = $this->idPessoa->CurrentValue;
        $this->idPessoa->ViewValue = FormatNumber($this->idPessoa->ViewValue, $this->idPessoa->formatPattern());
        $this->idPessoa->ViewCustomAttributes = "";

        // nmPessoa
        $this->nmPessoa->ViewValue = $this->nmPessoa->CurrentValue;
        $this->nmPessoa->ViewCustomAttributes = "";

        // sexo
        if (strval($this->sexo->CurrentValue) != "") {
            $this->sexo->ViewValue = $this->sexo->optionCaption($this->sexo->CurrentValue);
        } else {
            $this->sexo->ViewValue = null;
        }
        $this->sexo->ViewCustomAttributes = "";

        // isBenef
        $this->isBenef->ViewValue = $this->isBenef->CurrentValue;
        $this->isBenef->ViewValue = FormatNumber($this->isBenef->ViewValue, $this->isBenef->formatPattern());
        $this->isBenef->ViewCustomAttributes = "";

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

        // areaConhecimento
        $this->areaConhecimento->ViewValue = $this->areaConhecimento->CurrentValue;
        $this->areaConhecimento->ViewCustomAttributes = "";

        // procNmInstitut
        $this->procNmInstitut->ViewValue = $this->procNmInstitut->CurrentValue;
        $this->procNmInstitut->ViewCustomAttributes = "";

        // Quant
        $this->Quant->ViewValue = $this->Quant->CurrentValue;
        $this->Quant->ViewValue = FormatNumber($this->Quant->ViewValue, $this->Quant->formatPattern());
        $this->Quant->ViewCustomAttributes = "";

        // campoExtra
        $this->campoExtra->ViewValue = $this->campoExtra->CurrentValue;
        $this->campoExtra->ViewCustomAttributes = "";

        // isSolic
        $this->isSolic->ViewValue = $this->isSolic->CurrentValue;
        $this->isSolic->ViewValue = FormatNumber($this->isSolic->ViewValue, $this->isSolic->formatPattern());
        $this->isSolic->ViewCustomAttributes = "";

        // isOrient
        $this->isOrient->ViewValue = $this->isOrient->CurrentValue;
        $this->isOrient->ViewValue = FormatNumber($this->isOrient->ViewValue, $this->isOrient->formatPattern());
        $this->isOrient->ViewCustomAttributes = "";

        // procAno
        $this->procAno->ViewValue = $this->procAno->CurrentValue;
        $this->procAno->ViewValue = FormatNumber($this->procAno->ViewValue, $this->procAno->formatPattern());
        $this->procAno->ViewCustomAttributes = "";

        // idPessoa
        $this->idPessoa->LinkCustomAttributes = "";
        $this->idPessoa->HrefValue = "";
        $this->idPessoa->TooltipValue = "";

        // nmPessoa
        $this->nmPessoa->LinkCustomAttributes = "";
        $this->nmPessoa->HrefValue = "";
        $this->nmPessoa->TooltipValue = "";

        // sexo
        $this->sexo->LinkCustomAttributes = "";
        $this->sexo->HrefValue = "";
        $this->sexo->TooltipValue = "";

        // isBenef
        $this->isBenef->LinkCustomAttributes = "";
        $this->isBenef->HrefValue = "";
        $this->isBenef->TooltipValue = "";

        // idAreaCon
        $this->idAreaCon->LinkCustomAttributes = "";
        $this->idAreaCon->HrefValue = "";
        $this->idAreaCon->TooltipValue = "";

        // areaConhecimento
        $this->areaConhecimento->LinkCustomAttributes = "";
        $this->areaConhecimento->HrefValue = "";
        $this->areaConhecimento->TooltipValue = "";

        // procNmInstitut
        $this->procNmInstitut->LinkCustomAttributes = "";
        $this->procNmInstitut->HrefValue = "";
        $this->procNmInstitut->TooltipValue = "";

        // Quant
        $this->Quant->LinkCustomAttributes = "";
        $this->Quant->HrefValue = "";
        $this->Quant->TooltipValue = "";

        // campoExtra
        $this->campoExtra->LinkCustomAttributes = "";
        $this->campoExtra->HrefValue = "";
        $this->campoExtra->TooltipValue = "";

        // isSolic
        $this->isSolic->LinkCustomAttributes = "";
        $this->isSolic->HrefValue = "";
        $this->isSolic->TooltipValue = "";

        // isOrient
        $this->isOrient->LinkCustomAttributes = "";
        $this->isOrient->HrefValue = "";
        $this->isOrient->TooltipValue = "";

        // procAno
        $this->procAno->LinkCustomAttributes = "";
        $this->procAno->HrefValue = "";
        $this->procAno->TooltipValue = "";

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

        // nmPessoa
        $this->nmPessoa->setupEditAttributes();
        $this->nmPessoa->EditCustomAttributes = "";
        if (!$this->nmPessoa->Raw) {
            $this->nmPessoa->CurrentValue = HtmlDecode($this->nmPessoa->CurrentValue);
        }
        $this->nmPessoa->EditValue = $this->nmPessoa->CurrentValue;

        // sexo
        $this->sexo->setupEditAttributes();
        $this->sexo->EditCustomAttributes = "";
        $this->sexo->EditValue = $this->sexo->options(true);

        // isBenef
        $this->isBenef->setupEditAttributes();
        $this->isBenef->EditCustomAttributes = "";
        $this->isBenef->EditValue = $this->isBenef->CurrentValue;
        if (strval($this->isBenef->EditValue) != "" && is_numeric($this->isBenef->EditValue)) {
            $this->isBenef->EditValue = FormatNumber($this->isBenef->EditValue, null);
        }

        // idAreaCon
        $this->idAreaCon->setupEditAttributes();
        $this->idAreaCon->EditCustomAttributes = "";

        // areaConhecimento
        $this->areaConhecimento->setupEditAttributes();
        $this->areaConhecimento->EditCustomAttributes = "";
        if (!$this->areaConhecimento->Raw) {
            $this->areaConhecimento->CurrentValue = HtmlDecode($this->areaConhecimento->CurrentValue);
        }
        $this->areaConhecimento->EditValue = $this->areaConhecimento->CurrentValue;

        // procNmInstitut
        $this->procNmInstitut->setupEditAttributes();
        $this->procNmInstitut->EditCustomAttributes = "";
        if (!$this->procNmInstitut->Raw) {
            $this->procNmInstitut->CurrentValue = HtmlDecode($this->procNmInstitut->CurrentValue);
        }
        $this->procNmInstitut->EditValue = $this->procNmInstitut->CurrentValue;

        // Quant
        $this->Quant->setupEditAttributes();
        $this->Quant->EditCustomAttributes = "";
        $this->Quant->EditValue = $this->Quant->CurrentValue;
        if (strval($this->Quant->EditValue) != "" && is_numeric($this->Quant->EditValue)) {
            $this->Quant->EditValue = FormatNumber($this->Quant->EditValue, null);
        }

        // campoExtra
        $this->campoExtra->setupEditAttributes();
        $this->campoExtra->EditCustomAttributes = "";
        if (!$this->campoExtra->Raw) {
            $this->campoExtra->CurrentValue = HtmlDecode($this->campoExtra->CurrentValue);
        }
        $this->campoExtra->EditValue = $this->campoExtra->CurrentValue;

        // isSolic
        $this->isSolic->setupEditAttributes();
        $this->isSolic->EditCustomAttributes = "";
        $this->isSolic->EditValue = $this->isSolic->CurrentValue;
        if (strval($this->isSolic->EditValue) != "" && is_numeric($this->isSolic->EditValue)) {
            $this->isSolic->EditValue = FormatNumber($this->isSolic->EditValue, null);
        }

        // isOrient
        $this->isOrient->setupEditAttributes();
        $this->isOrient->EditCustomAttributes = "";
        $this->isOrient->EditValue = $this->isOrient->CurrentValue;
        if (strval($this->isOrient->EditValue) != "" && is_numeric($this->isOrient->EditValue)) {
            $this->isOrient->EditValue = FormatNumber($this->isOrient->EditValue, null);
        }

        // procAno
        $this->procAno->setupEditAttributes();
        $this->procAno->EditCustomAttributes = "";
        $this->procAno->EditValue = $this->procAno->CurrentValue;
        if (strval($this->procAno->EditValue) != "" && is_numeric($this->procAno->EditValue)) {
            $this->procAno->EditValue = FormatNumber($this->procAno->EditValue, null);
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
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->nmPessoa);
                    $doc->exportCaption($this->sexo);
                    $doc->exportCaption($this->isBenef);
                    $doc->exportCaption($this->idAreaCon);
                    $doc->exportCaption($this->procNmInstitut);
                } else {
                    $doc->exportCaption($this->idPessoa);
                    $doc->exportCaption($this->nmPessoa);
                    $doc->exportCaption($this->sexo);
                    $doc->exportCaption($this->isBenef);
                    $doc->exportCaption($this->idAreaCon);
                    $doc->exportCaption($this->areaConhecimento);
                    $doc->exportCaption($this->procNmInstitut);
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
                        $doc->exportField($this->isBenef);
                        $doc->exportField($this->idAreaCon);
                        $doc->exportField($this->procNmInstitut);
                    } else {
                        $doc->exportField($this->idPessoa);
                        $doc->exportField($this->nmPessoa);
                        $doc->exportField($this->sexo);
                        $doc->exportField($this->isBenef);
                        $doc->exportField($this->idAreaCon);
                        $doc->exportField($this->areaConhecimento);
                        $doc->exportField($this->procNmInstitut);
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
    function recordsetSearching(&$filter)
    {
    	// Enter your code here
    	//`campoExtra` LIKE '%IDbenefTipo=35%'
    	//`campoExtra` LIKE '%x_sexo=¨F¨%'
    	//echo "<br>filtrozero  " . $filter;//exit();
    	$campos=array("`nmPessoa`","`sexo`","`procNmInstitut`","`areaConhecimento`");
    	$psimples=true;
    	for ($i=0;$i<count($campos);$i++){
    		if (strpos($filter,$campos[$i])===false){
    			$psimples=false;
    			break;
    		}
    	}
    	if (true){
    	$filterOrig=$filter;
    	if (!isset($_SESSION["LAST_QUERY"]))$_SESSION["LAST_QUERY"]="";
    	if (isset($_GET["cmd"])){
    		if($_GET["cmd"]=="reset")$_SESSION["LAST_QUERY"]="";
    		// Nova pesquisa substitui os criterios acumulados (manter=1 mantem o acumulo;
    		// a paginacao usa apenas "start", sem cmd, e continua usando LAST_QUERY)
    		if($_GET["cmd"]=="search" && !isset($_GET["manter"]))$_SESSION["LAST_QUERY"]="";
    	}

    		//Todas as palavras
    	//$filter=todasPalavras($filter);
    	$padrao="/(`campoExtra` LIKE '%([^%]+)%')/";
    	if (preg_match_all($padrao, $filter, $matches,PREG_OFFSET_CAPTURE)){
    		$arg=$matches[2][0][0];
    		$tudo=$matches[0][0][0];
    		//echo "<br>tudo " . $tudo . "<br>arg " . $arg;
    		if (substr($arg,0,2)=="x_"){ // pesquisa em jaina1
    			$argnew=str_replace("¨","'",$arg);
    			$argnew= str_replace("\\","",substr($argnew,2));
    			$filter=str_replace($tudo,"#query#",$filter);
    			$filter=str_replace("#query#",$argnew,$filter);
    		}
    		elseif (substr($arg,0,2)=="y_"){ //pesquisa em beneficios
    			$argnew=str_replace("¨","'",$arg);
    			$argnew= str_replace("\\","",substr($argnew,2));
    			//echo "<br> argnew" . $argnew;
    			$argnew="idPessoa in (select idnomeBenefPF from p_be_beneficio where " . $argnew . ")";
    			$filter=str_replace($tudo,"#query#",$filter);
    			$filter=str_replace("#query#",$argnew,$filter);
    			//echo "<br> " . str_replace("#query#",$argnew,$filter);
    		}
    		elseif (substr($arg,0,2)=="z_"){ //pesquisa em p_ge_pein
    			$argnew=str_replace("¨","'",$arg);
    			$argnew= str_replace("\\","",substr($argnew,2));
    			//echo "<br> argnew" . $argnew;
    			$argnew="idPessoa in (select idpessoa from p_ge_pein where " . $argnew . ")";
    			$filter=str_replace($tudo,"#query#",$filter);
    			$filter=str_replace("#query#",$argnew,$filter);
    		}
    		elseif (substr($arg,0,2)=="w_"){ //pesquisa em p_ge_pein
    			//w_pessoaInicia¨A¨
    			$argnew=str_replace("w_pessoaInicia¨","nmPessoa like '",$arg);
    			$filter=str_replace("¨","%'",$argnew);
    			//echo "<br> " . str_replace("#query#",$argnew,$filter);
    		}
    		elseif (substr($arg,0,2)=="b_"){ //pesquisa em p_ge_pein
    			$argnew=str_replace("¨","'",$arg);
    			$argnew= str_replace("\\","",substr($argnew,2));
    			//echo "<br> argnew" . $argnew;
    			$argnew="idPessoa in (select idpessoa from p_pe_biografia)";
    			$filter=str_replace($tudo,"#query#",$filter);
    			$filter=str_replace("#query#",$argnew,$filter);
    		}
    		else {
    		//$filter= "idPessoa in (select idPessoa from p_pe_v_pessoa_beneficio where " . $arg . ")";
    		}
    	}
    	//pesquisa em instituições
    	// exemplo `procNmInstitut` LIKE '%museu%'
    	$padrao="/(`procNmInstitut` LIKE '%([^%]+)%')/";
    		if (preg_match_all($padrao, $filter, $matches,PREG_OFFSET_CAPTURE)){
    			if (!$psimples){ //Não é pesquisa simples
    				$arg=$matches[2][0][0];
    				$tudo=$matches[0][0][0];
    				$argnew=instituicaoFiltroPessoas(stripslashes($arg));
    				$filter=str_replace($tudo,"#query#",$filter);
    				$filter=str_replace("#query#",$argnew,$filter);
    			}
    			else { // pesquisa simples
    			$filter=$filter . " ";
    			//echo "<br>filtrof0 " . $filter;
    			$padrao="/`procNmInstitut` LIKE '%([^%]+)%' (AND|OR|)/";
    			if (preg_match_all($padrao, $filter, $matches,PREG_OFFSET_CAPTURE)){
    				//echo "<hr>";
    				//var_dump($matches[0]);
    				$nc= count($matches[0]);
    				$q="";
    				for ($i=0;$i<$nc;$i++){
    					//echo $matches[0][$i][0] . "\n";
    					$q = $q . $matches[0][$i][0] . " ";
    				}
    				$tudo=trim($q);
    				$filter=trim($filter);
    				//echo "<br>tudo<br>" . $tudo . "|<BR>" . $filter . "|";
    				$k=strripos($q,"'");
    				$conector=substr($q,$k+1);
    				$q=substr($q,0,$k+1);
    				//echo "<br> q " . $q;
    				//echo "<br> conector " . $conector;
    				$q=str_replace("`procNmInstitut`","nmInstitut",$q);
    				//echo "<br> q " . $q;
    				$argnew="idPessoa in (select idPessoa from p_pe_institut where " . $q . ")" . $conector;
    				//echo "<br> argnew " . $argnew;
    				$filter=str_replace($tudo,"#query#",$filter);
    				//echo "<br> filter2 " . $filter;
    				$filter=str_replace("#query#",$argnew,$filter);
    				//echo "<br> filter " . $filter;
    				//$filter=$filterOrig;
    //`procNmInstitut` LIKE '%Universidade%' AND `procNmInstitut` LIKE '%Federal%' AND `procNmInstitut` LIKE '%do%' AND `procNmInstitut` LIKE '%Rio%' AND `procNmInstitut` LIKE '%de%' AND `procNmInstitut` LIKE '%Janeiro%' OR 
    			}
    			}
    		}
    	// ano do processo
    	// `procAno` = 1970 
    	$padrao="/(`procAno` = ([0-9]+))/";
    	if (preg_match_all($padrao, $filter, $matches,PREG_OFFSET_CAPTURE)){
    		$arg=$matches[2][0][0];
    		$tudo=$matches[0][0][0];
    		$tudonew =str_replace("`procAno`","ano",$tudo);
    		$argnew="idPessoa in (select idPessoa from p_ge_pein where " . $tudonew . ")";
    		$filter=str_replace($tudo,"#query#",$filter);
    		$filter=str_replace("#query#",$argnew,$filter);
    	}
    	if (isset($_GET["cmd"]) && $_GET["cmd"]=="reset")unset($_SESSION["BARRA_FILTROS"]);
    	if (isset($_GET["bf"])){
    		$barra=array();
    		$g=isset($_GET["g"]) ? $_GET["g"] : "";
    		if ($g=="F" || $g=="M")$barra["g"]=$g;
    		$l=isset($_GET["l"]) ? $_GET["l"] : "";
    		if (preg_match('/^[A-Z]$/',$l))$barra["l"]=$l;
    		if (isset($_GET["aux"]) && $_GET["aux"]=="1")$barra["aux"]="1";
    		$b=isset($_GET["bolsa"]) ? $_GET["bolsa"] : "";
    		if (in_array($b,array("37","38","39"),true))$barra["bolsa"]=$b;
    		$e=isset($_GET["est"]) ? $_GET["est"] : "";
    		if (preg_match('/^[A-Z]{2}$/',$e))$barra["est"]=$e;
    		$p=isset($_GET["pais"]) ? $_GET["pais"] : "";
    		if (is_string($p) && preg_match('/^[\p{L} ]{2,40}$/u',$p))$barra["pais"]=$p;
    		if (isset($_GET["comissao"]) && ctype_digit(strval($_GET["comissao"])) && intval($_GET["comissao"])>0)$barra["comissao"]=intval($_GET["comissao"]);
    		if (isset($_GET["deliberacao"]) && ctype_digit(strval($_GET["deliberacao"])) && intval($_GET["deliberacao"])>0)$barra["deliberacao"]=intval($_GET["deliberacao"]);
    		$_SESSION["BARRA_FILTROS"]=$barra;
    	}
    	if (isset($_GET["cmd"]) && $_GET["cmd"]=="search" && !empty($_SESSION["BARRA_FILTROS"]) && is_array($_SESSION["BARRA_FILTROS"])){
    		$barra=$_SESSION["BARRA_FILTROS"];
    		$extra=array();
    		if (isset($barra["g"]))$extra[]="`sexo` = '" . $barra["g"] . "'";
    		if (isset($barra["l"]))$extra[]="`nmPessoa` LIKE '" . $barra["l"] . "%'";
    		if (isset($barra["aux"]))$extra[]="idPessoa in (select idnomeBenefPF from p_be_beneficio where IDbenefTipo=34)";
    		if (isset($barra["bolsa"])){
    			$mapaBolsa=array(
    				"37"=>"IDbenefBolsaCategoria=37 OR IDbenefBolsaNivel=45",
    				"38"=>"IDbenefBolsaCategoria=38 OR NOT IDbenefAuxilioCategoria=0",
    				"39"=>"IDbenefBolsaCategoria=39 OR IDbenefTipo=36");
    			$extra[]="idPessoa in (select idnomeBenefPF from p_be_beneficio where " . $mapaBolsa[$barra["bolsa"]] . ")";
    		}
    		if (isset($barra["est"]))$extra[]="idPessoa in (select idpessoa from p_ge_pein where nmLocal='" . $barra["est"] . "')";
    		if (isset($barra["pais"]))$extra[]="idPessoa in (select idpessoa from p_ge_pein where nmLocal='" . $barra["pais"] . "')";
    		if (isset($barra["comissao"]))$extra[]="idPessoa in (select IDnomeBenefPF from p_be_beneficio where IDcomissao=" . intval($barra["comissao"]) . ")";
    		if (isset($barra["deliberacao"]))$extra[]="idPessoa in (select IDnomeBenefPF from p_be_beneficio where IDbenefDeliberacaoTipo=" . intval($barra["deliberacao"]) . ")";
    		$extraSql="(" . implode(" AND ",$extra) . ")";
    		if (count($extra)>0){
    			if (trim($filter)=="")$filter=$extraSql;
    			else $filter="(" . $filter . ") AND " . $extraSql;
    		}
    	}
    	if ($_SESSION["LAST_QUERY"]=="()")$_SESSION["LAST_QUERY"]="";
    	if ($_SESSION["LAST_QUERY"]<>""){
    		//restaura query acumulativa (sem repetir criterios ja presentes)
    		$ultima=$_SESSION["LAST_QUERY"];
    		if (trim($filter)=="")$filter=$ultima;
    		elseif (strpos($filter,$ultima)!==false){}
    		elseif (strpos($ultima,$filter)!==false)$filter=$ultima;
    		else $filter= "(" . $ultima . ") AND " . $filter;
    	}
    		$_SESSION["LAST_QUERY"]=$filter;
    	}
    		//echo "<br>filtrof " . $filter;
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
    	$funcao="";
    	if ($this->isBenef->CurrentValue>0)$funcao="Beneficiário<br>";
    	if ($this->isSolic->CurrentValue>0)$funcao=$funcao . "Solicitante<br>";
    	if ($this->isOrient->CurrentValue>0)$funcao=$funcao . "Orientador";
    	$this->isBenef->ViewValue=$funcao;
    	if (!is_null($this->idPessoa->CurrentValue)){
    		$sql="select nmInstitut from p_pe_institut where idPessoa=" . $this->idPessoa->CurrentValue . " GROUP BY nmInstitut";
    		//echo $sql;
    		$row=ExecuteRows($sql);
    		$aux="";
    		if (is_array($row)){
    			$k=0;
    			for ($i=0;$i<count($row);$i++){
    				if (!is_null($row[$i]["nmInstitut"])){
    					$auxtt= $row[$i]["nmInstitut"];
    					$atomo=explode(";",$auxtt);
    					$tt=tooltipInstituicaoView($atomo[0]);
    					if ($tt<>""){
    						$auxtt=str_replace($atomo[0],$tt,$auxtt);
    					}
    					$aux = $aux . $auxtt . "<br>" ;
    					$k++;
    				}
    			}
    			$this->procNmInstitut->ViewValue=$aux;
    		}
    	}
    	// Biografias
    	if (!empty($this->idPessoa->CurrentValue)){
    		$sql="select arquivoBio from p_pe_biografia where idPessoa=" . $this->idPessoa->CurrentValue;
    		$arq=ExecuteScalar($sql);
    		if (!$arq==False){
    			$this->nmPessoa->ViewValue=$this->nmPessoa->ViewValue . "<br><a title='Exibe a biografia' target='_top' href='files/" . $arq . "'>Biografia</a>";
    		}
    	}
    	// Comissões: substitui o rótulo genérico pela lista completa de comissões
    	$comissaoTexto=trim(strval($this->idAreaCon->ViewValue));
    	if (preg_match('/v[aá]rias\s+comiss/iu', $comissaoTexto)) {
    		$nomesComissao=comissoesDaPessoa($this->idPessoa->CurrentValue);
    		if (count($nomesComissao)>0)$this->idAreaCon->ViewValue=implode("<br>", array_map("htmlspecialchars", $nomesComissao));
    	}
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
