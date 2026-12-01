<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_ex_planilha
 */
class PExPlanilha extends DbTable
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
    public $idGeral;
    public $ano;
    public $seqAno;
    public $observbenef;
    public $numeroAta;
    public $dataAta;
    public $paginaProcesso;
    public $numeroProcesso;
    public $processoPai;
    public $comissao;
    public $setor;
    public $nomeBenefPF;
    public $sexoBenefPF;
    public $institN1VinculPF;
    public $institN2VinculPF;
    public $institN3VinculPF;
    public $localizBrasilInstitVinculPF;
    public $localizExtInstitVinculPF;
    public $institN1BenefPJ;
    public $institN2BenefPJ;
    public $institN3BenefPJ;
    public $localizBrasilInstitBenefPJ;
    public $localizExtInstitBenefPJ;
    public $nomeSolic;
    public $sexoSolic;
    public $institN1VinculSolic;
    public $institN2VinculSolic;
    public $institN3VinculSolic;
    public $localizBrasilInstitVinculSolic;
    public $localizExtInstitVinculSolic;
    public $benefDeliberacaoTipo;
    public $benefDeliberacaoDescricao;
    public $benefTipo;
    public $benefBolsaCategoria;
    public $benefBolsaNivel;
    public $benefAuxilioCategoria;
    public $benefAuxilioNomeEvento;
    public $benefQuantidade;
    public $benefValorMensal;
    public $benefComplementoMensal;
    public $benefDuracao;
    public $benefBolsaMoeda;
    public $benefBolsaMontante;
    public $benefAuxilioMoeda;
    public $benefAuxilioMontante;
    public $nomeOrient;
    public $sexoOrient;
    public $institN1VinculOrient;
    public $institN2VinculOrient;
    public $institN3VinculOrient;
    public $benefViagemBrasilOuExt;
    public $localizBrasilInstitVinculOrient;
    public $localizExtInstitVinculOrient;
    public $benefViagemOrigemBrasilUF;
    public $benefViagemOrigemBrasilCidade;
    public $benefViagemOrigemExtPais;
    public $benefViagemOrigemExtCidade;
    public $benefViagemDestinoBrasilOuExt;
    public $benefViagemDestinoBrasilUF;
    public $benefViagemDestinoBrasilCidade;
    public $benefViagemDestinoExtPais;
    public $benefViagemDestinoExtCidade;
    public $benefViagemTipoTrecho;
    public $benefViagemPassagemMoeda;
    public $benefViagemPassagemValor;
    public $institN1Visitada;
    public $institN2Visitada;
    public $institN3Visitada;
    public $institVisitadaBrasilOuExt;
    public $institVisitadaBrasilCidade;
    public $institVisitadaBrasilUF;
    public $institVisitadaExtPais;
    public $institVisitadaExtCidade;
    public $institN1Ministrante;
    public $institN2Ministrante;
    public $institN3Ministrante;
    public $institMinistranteBrasilOuExt;
    public $institMinistranteBrasilUF;
    public $institMinistranteBrasilCidade;
    public $institMinistranteExtPais;
    public $institMinistranteExtCidade;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_ex_planilha';
        $this->TableName = 'p_ex_planilha';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_ex_planilha`";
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
        $this->UseColumnVisibility = true;
        $this->UserIDAllowSecurity = Config("DEFAULT_USER_ID_ALLOW_SECURITY"); // Default User ID allowed permissions
        $this->BasicSearch = new BasicSearch($this->TableVar);

        // idGeral
        $this->idGeral = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_idGeral',
            'idGeral',
            '`idGeral`',
            '`idGeral`',
            3,
            11,
            -1,
            false,
            '`idGeral`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->idGeral->InputTextType = "text";
        $this->idGeral->IsAutoIncrement = true; // Autoincrement field
        $this->idGeral->IsPrimaryKey = true; // Primary key field
        $this->idGeral->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['idGeral'] = &$this->idGeral;

        // ano
        $this->ano = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_ano',
            'ano',
            '`ano`',
            '`ano`',
            200,
            255,
            -1,
            false,
            '`ano`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->ano->InputTextType = "text";
        $this->Fields['ano'] = &$this->ano;

        // seqAno
        $this->seqAno = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_seqAno',
            'seqAno',
            '`seqAno`',
            '`seqAno`',
            3,
            11,
            -1,
            false,
            '`seqAno`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->seqAno->InputTextType = "text";
        $this->seqAno->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['seqAno'] = &$this->seqAno;

        // observbenef
        $this->observbenef = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_observbenef',
            'observbenef',
            '`observbenef`',
            '`observbenef`',
            201,
            -1,
            -1,
            false,
            '`observbenef`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->observbenef->InputTextType = "text";
        $this->Fields['observbenef'] = &$this->observbenef;

        // numeroAta
        $this->numeroAta = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_numeroAta',
            'numeroAta',
            '`numeroAta`',
            '`numeroAta`',
            3,
            11,
            -1,
            false,
            '`numeroAta`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->numeroAta->InputTextType = "text";
        $this->numeroAta->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['numeroAta'] = &$this->numeroAta;

        // dataAta
        $this->dataAta = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_dataAta',
            'dataAta',
            '`dataAta`',
            CastDateFieldForLike("`dataAta`", 0, "DB"),
            135,
            19,
            0,
            false,
            '`dataAta`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->dataAta->InputTextType = "text";
        $this->dataAta->DefaultErrorMessage = str_replace("%s", $GLOBALS["DATE_FORMAT"], $Language->phrase("IncorrectDate"));
        $this->Fields['dataAta'] = &$this->dataAta;

        // paginaProcesso
        $this->paginaProcesso = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_paginaProcesso',
            'paginaProcesso',
            '`paginaProcesso`',
            '`paginaProcesso`',
            200,
            255,
            -1,
            false,
            '`paginaProcesso`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->paginaProcesso->InputTextType = "text";
        $this->Fields['paginaProcesso'] = &$this->paginaProcesso;

        // numeroProcesso
        $this->numeroProcesso = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_numeroProcesso',
            'numeroProcesso',
            '`numeroProcesso`',
            '`numeroProcesso`',
            200,
            255,
            -1,
            false,
            '`numeroProcesso`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->numeroProcesso->InputTextType = "text";
        $this->Fields['numeroProcesso'] = &$this->numeroProcesso;

        // processoPai
        $this->processoPai = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_processoPai',
            'processoPai',
            '`processoPai`',
            '`processoPai`',
            200,
            255,
            -1,
            false,
            '`processoPai`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->processoPai->InputTextType = "text";
        $this->Fields['processoPai'] = &$this->processoPai;

        // comissao
        $this->comissao = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_comissao',
            'comissao',
            '`comissao`',
            '`comissao`',
            200,
            50,
            -1,
            false,
            '`comissao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->comissao->InputTextType = "text";
        $this->Fields['comissao'] = &$this->comissao;

        // setor
        $this->setor = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_setor',
            'setor',
            '`setor`',
            '`setor`',
            200,
            255,
            -1,
            false,
            '`setor`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->setor->InputTextType = "text";
        $this->Fields['setor'] = &$this->setor;

        // nomeBenefPF
        $this->nomeBenefPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_nomeBenefPF',
            'nomeBenefPF',
            '`nomeBenefPF`',
            '`nomeBenefPF`',
            200,
            255,
            -1,
            false,
            '`nomeBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nomeBenefPF->InputTextType = "text";
        $this->Fields['nomeBenefPF'] = &$this->nomeBenefPF;

        // sexoBenefPF
        $this->sexoBenefPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_sexoBenefPF',
            'sexoBenefPF',
            '`sexoBenefPF`',
            '`sexoBenefPF`',
            200,
            255,
            -1,
            false,
            '`sexoBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->sexoBenefPF->InputTextType = "text";
        $this->Fields['sexoBenefPF'] = &$this->sexoBenefPF;

        // institN1VinculPF
        $this->institN1VinculPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1VinculPF',
            'institN1VinculPF',
            '`institN1VinculPF`',
            '`institN1VinculPF`',
            200,
            255,
            -1,
            false,
            '`institN1VinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1VinculPF->InputTextType = "text";
        $this->Fields['institN1VinculPF'] = &$this->institN1VinculPF;

        // institN2VinculPF
        $this->institN2VinculPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2VinculPF',
            'institN2VinculPF',
            '`institN2VinculPF`',
            '`institN2VinculPF`',
            200,
            255,
            -1,
            false,
            '`institN2VinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2VinculPF->InputTextType = "text";
        $this->Fields['institN2VinculPF'] = &$this->institN2VinculPF;

        // institN3VinculPF
        $this->institN3VinculPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3VinculPF',
            'institN3VinculPF',
            '`institN3VinculPF`',
            '`institN3VinculPF`',
            200,
            255,
            -1,
            false,
            '`institN3VinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3VinculPF->InputTextType = "text";
        $this->Fields['institN3VinculPF'] = &$this->institN3VinculPF;

        // localizBrasilInstitVinculPF
        $this->localizBrasilInstitVinculPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizBrasilInstitVinculPF',
            'localizBrasilInstitVinculPF',
            '`localizBrasilInstitVinculPF`',
            '`localizBrasilInstitVinculPF`',
            200,
            255,
            -1,
            false,
            '`localizBrasilInstitVinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizBrasilInstitVinculPF->InputTextType = "text";
        $this->Fields['localizBrasilInstitVinculPF'] = &$this->localizBrasilInstitVinculPF;

        // localizExtInstitVinculPF
        $this->localizExtInstitVinculPF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizExtInstitVinculPF',
            'localizExtInstitVinculPF',
            '`localizExtInstitVinculPF`',
            '`localizExtInstitVinculPF`',
            200,
            255,
            -1,
            false,
            '`localizExtInstitVinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizExtInstitVinculPF->InputTextType = "text";
        $this->Fields['localizExtInstitVinculPF'] = &$this->localizExtInstitVinculPF;

        // institN1BenefPJ
        $this->institN1BenefPJ = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1BenefPJ',
            'institN1BenefPJ',
            '`institN1BenefPJ`',
            '`institN1BenefPJ`',
            200,
            255,
            -1,
            false,
            '`institN1BenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1BenefPJ->InputTextType = "text";
        $this->Fields['institN1BenefPJ'] = &$this->institN1BenefPJ;

        // institN2BenefPJ
        $this->institN2BenefPJ = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2BenefPJ',
            'institN2BenefPJ',
            '`institN2BenefPJ`',
            '`institN2BenefPJ`',
            200,
            255,
            -1,
            false,
            '`institN2BenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2BenefPJ->InputTextType = "text";
        $this->Fields['institN2BenefPJ'] = &$this->institN2BenefPJ;

        // institN3BenefPJ
        $this->institN3BenefPJ = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3BenefPJ',
            'institN3BenefPJ',
            '`institN3BenefPJ`',
            '`institN3BenefPJ`',
            200,
            255,
            -1,
            false,
            '`institN3BenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3BenefPJ->InputTextType = "text";
        $this->Fields['institN3BenefPJ'] = &$this->institN3BenefPJ;

        // localizBrasilInstitBenefPJ
        $this->localizBrasilInstitBenefPJ = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizBrasilInstitBenefPJ',
            'localizBrasilInstitBenefPJ',
            '`localizBrasilInstitBenefPJ`',
            '`localizBrasilInstitBenefPJ`',
            200,
            255,
            -1,
            false,
            '`localizBrasilInstitBenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizBrasilInstitBenefPJ->InputTextType = "text";
        $this->Fields['localizBrasilInstitBenefPJ'] = &$this->localizBrasilInstitBenefPJ;

        // localizExtInstitBenefPJ
        $this->localizExtInstitBenefPJ = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizExtInstitBenefPJ',
            'localizExtInstitBenefPJ',
            '`localizExtInstitBenefPJ`',
            '`localizExtInstitBenefPJ`',
            200,
            255,
            -1,
            false,
            '`localizExtInstitBenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizExtInstitBenefPJ->InputTextType = "text";
        $this->Fields['localizExtInstitBenefPJ'] = &$this->localizExtInstitBenefPJ;

        // nomeSolic
        $this->nomeSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_nomeSolic',
            'nomeSolic',
            '`nomeSolic`',
            '`nomeSolic`',
            200,
            255,
            -1,
            false,
            '`nomeSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nomeSolic->InputTextType = "text";
        $this->Fields['nomeSolic'] = &$this->nomeSolic;

        // sexoSolic
        $this->sexoSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_sexoSolic',
            'sexoSolic',
            '`sexoSolic`',
            '`sexoSolic`',
            200,
            255,
            -1,
            false,
            '`sexoSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->sexoSolic->InputTextType = "text";
        $this->Fields['sexoSolic'] = &$this->sexoSolic;

        // institN1VinculSolic
        $this->institN1VinculSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1VinculSolic',
            'institN1VinculSolic',
            '`institN1VinculSolic`',
            '`institN1VinculSolic`',
            200,
            255,
            -1,
            false,
            '`institN1VinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1VinculSolic->InputTextType = "text";
        $this->Fields['institN1VinculSolic'] = &$this->institN1VinculSolic;

        // institN2VinculSolic
        $this->institN2VinculSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2VinculSolic',
            'institN2VinculSolic',
            '`institN2VinculSolic`',
            '`institN2VinculSolic`',
            200,
            255,
            -1,
            false,
            '`institN2VinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2VinculSolic->InputTextType = "text";
        $this->Fields['institN2VinculSolic'] = &$this->institN2VinculSolic;

        // institN3VinculSolic
        $this->institN3VinculSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3VinculSolic',
            'institN3VinculSolic',
            '`institN3VinculSolic`',
            '`institN3VinculSolic`',
            200,
            255,
            -1,
            false,
            '`institN3VinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3VinculSolic->InputTextType = "text";
        $this->Fields['institN3VinculSolic'] = &$this->institN3VinculSolic;

        // localizBrasilInstitVinculSolic
        $this->localizBrasilInstitVinculSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizBrasilInstitVinculSolic',
            'localizBrasilInstitVinculSolic',
            '`localizBrasilInstitVinculSolic`',
            '`localizBrasilInstitVinculSolic`',
            200,
            255,
            -1,
            false,
            '`localizBrasilInstitVinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizBrasilInstitVinculSolic->InputTextType = "text";
        $this->Fields['localizBrasilInstitVinculSolic'] = &$this->localizBrasilInstitVinculSolic;

        // localizExtInstitVinculSolic
        $this->localizExtInstitVinculSolic = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizExtInstitVinculSolic',
            'localizExtInstitVinculSolic',
            '`localizExtInstitVinculSolic`',
            '`localizExtInstitVinculSolic`',
            200,
            255,
            -1,
            false,
            '`localizExtInstitVinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizExtInstitVinculSolic->InputTextType = "text";
        $this->Fields['localizExtInstitVinculSolic'] = &$this->localizExtInstitVinculSolic;

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefDeliberacaoTipo',
            'benefDeliberacaoTipo',
            '`benefDeliberacaoTipo`',
            '`benefDeliberacaoTipo`',
            200,
            255,
            -1,
            false,
            '`benefDeliberacaoTipo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefDeliberacaoTipo->InputTextType = "text";
        $this->Fields['benefDeliberacaoTipo'] = &$this->benefDeliberacaoTipo;

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefDeliberacaoDescricao',
            'benefDeliberacaoDescricao',
            '`benefDeliberacaoDescricao`',
            '`benefDeliberacaoDescricao`',
            201,
            -1,
            -1,
            false,
            '`benefDeliberacaoDescricao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->benefDeliberacaoDescricao->InputTextType = "text";
        $this->Fields['benefDeliberacaoDescricao'] = &$this->benefDeliberacaoDescricao;

        // benefTipo
        $this->benefTipo = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefTipo',
            'benefTipo',
            '`benefTipo`',
            '`benefTipo`',
            200,
            255,
            -1,
            false,
            '`benefTipo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefTipo->InputTextType = "text";
        $this->Fields['benefTipo'] = &$this->benefTipo;

        // benefBolsaCategoria
        $this->benefBolsaCategoria = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefBolsaCategoria',
            'benefBolsaCategoria',
            '`benefBolsaCategoria`',
            '`benefBolsaCategoria`',
            200,
            255,
            -1,
            false,
            '`benefBolsaCategoria`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefBolsaCategoria->InputTextType = "text";
        $this->Fields['benefBolsaCategoria'] = &$this->benefBolsaCategoria;

        // benefBolsaNivel
        $this->benefBolsaNivel = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefBolsaNivel',
            'benefBolsaNivel',
            '`benefBolsaNivel`',
            '`benefBolsaNivel`',
            200,
            255,
            -1,
            false,
            '`benefBolsaNivel`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefBolsaNivel->InputTextType = "text";
        $this->Fields['benefBolsaNivel'] = &$this->benefBolsaNivel;

        // benefAuxilioCategoria
        $this->benefAuxilioCategoria = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefAuxilioCategoria',
            'benefAuxilioCategoria',
            '`benefAuxilioCategoria`',
            '`benefAuxilioCategoria`',
            200,
            255,
            -1,
            false,
            '`benefAuxilioCategoria`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefAuxilioCategoria->InputTextType = "text";
        $this->Fields['benefAuxilioCategoria'] = &$this->benefAuxilioCategoria;

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefAuxilioNomeEvento',
            'benefAuxilioNomeEvento',
            '`benefAuxilioNomeEvento`',
            '`benefAuxilioNomeEvento`',
            200,
            255,
            -1,
            false,
            '`benefAuxilioNomeEvento`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefAuxilioNomeEvento->InputTextType = "text";
        $this->Fields['benefAuxilioNomeEvento'] = &$this->benefAuxilioNomeEvento;

        // benefQuantidade
        $this->benefQuantidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefQuantidade',
            'benefQuantidade',
            '`benefQuantidade`',
            '`benefQuantidade`',
            200,
            255,
            -1,
            false,
            '`benefQuantidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefQuantidade->InputTextType = "text";
        $this->Fields['benefQuantidade'] = &$this->benefQuantidade;

        // benefValorMensal
        $this->benefValorMensal = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefValorMensal',
            'benefValorMensal',
            '`benefValorMensal`',
            '`benefValorMensal`',
            200,
            255,
            -1,
            false,
            '`benefValorMensal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefValorMensal->InputTextType = "text";
        $this->Fields['benefValorMensal'] = &$this->benefValorMensal;

        // benefComplementoMensal
        $this->benefComplementoMensal = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefComplementoMensal',
            'benefComplementoMensal',
            '`benefComplementoMensal`',
            '`benefComplementoMensal`',
            200,
            255,
            -1,
            false,
            '`benefComplementoMensal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefComplementoMensal->InputTextType = "text";
        $this->Fields['benefComplementoMensal'] = &$this->benefComplementoMensal;

        // benefDuracao
        $this->benefDuracao = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefDuracao',
            'benefDuracao',
            '`benefDuracao`',
            '`benefDuracao`',
            200,
            255,
            -1,
            false,
            '`benefDuracao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefDuracao->InputTextType = "text";
        $this->Fields['benefDuracao'] = &$this->benefDuracao;

        // benefBolsaMoeda
        $this->benefBolsaMoeda = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefBolsaMoeda',
            'benefBolsaMoeda',
            '`benefBolsaMoeda`',
            '`benefBolsaMoeda`',
            200,
            255,
            -1,
            false,
            '`benefBolsaMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefBolsaMoeda->InputTextType = "text";
        $this->Fields['benefBolsaMoeda'] = &$this->benefBolsaMoeda;

        // benefBolsaMontante
        $this->benefBolsaMontante = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefBolsaMontante',
            'benefBolsaMontante',
            '`benefBolsaMontante`',
            '`benefBolsaMontante`',
            200,
            255,
            -1,
            false,
            '`benefBolsaMontante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefBolsaMontante->InputTextType = "text";
        $this->Fields['benefBolsaMontante'] = &$this->benefBolsaMontante;

        // benefAuxilioMoeda
        $this->benefAuxilioMoeda = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefAuxilioMoeda',
            'benefAuxilioMoeda',
            '`benefAuxilioMoeda`',
            '`benefAuxilioMoeda`',
            200,
            255,
            -1,
            false,
            '`benefAuxilioMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefAuxilioMoeda->InputTextType = "text";
        $this->Fields['benefAuxilioMoeda'] = &$this->benefAuxilioMoeda;

        // benefAuxilioMontante
        $this->benefAuxilioMontante = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefAuxilioMontante',
            'benefAuxilioMontante',
            '`benefAuxilioMontante`',
            '`benefAuxilioMontante`',
            200,
            255,
            -1,
            false,
            '`benefAuxilioMontante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefAuxilioMontante->InputTextType = "text";
        $this->Fields['benefAuxilioMontante'] = &$this->benefAuxilioMontante;

        // nomeOrient
        $this->nomeOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_nomeOrient',
            'nomeOrient',
            '`nomeOrient`',
            '`nomeOrient`',
            200,
            255,
            -1,
            false,
            '`nomeOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nomeOrient->InputTextType = "text";
        $this->Fields['nomeOrient'] = &$this->nomeOrient;

        // sexoOrient
        $this->sexoOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_sexoOrient',
            'sexoOrient',
            '`sexoOrient`',
            '`sexoOrient`',
            200,
            255,
            -1,
            false,
            '`sexoOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->sexoOrient->InputTextType = "text";
        $this->Fields['sexoOrient'] = &$this->sexoOrient;

        // institN1VinculOrient
        $this->institN1VinculOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1VinculOrient',
            'institN1VinculOrient',
            '`institN1VinculOrient`',
            '`institN1VinculOrient`',
            200,
            255,
            -1,
            false,
            '`institN1VinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1VinculOrient->InputTextType = "text";
        $this->Fields['institN1VinculOrient'] = &$this->institN1VinculOrient;

        // institN2VinculOrient
        $this->institN2VinculOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2VinculOrient',
            'institN2VinculOrient',
            '`institN2VinculOrient`',
            '`institN2VinculOrient`',
            200,
            255,
            -1,
            false,
            '`institN2VinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2VinculOrient->InputTextType = "text";
        $this->Fields['institN2VinculOrient'] = &$this->institN2VinculOrient;

        // institN3VinculOrient
        $this->institN3VinculOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3VinculOrient',
            'institN3VinculOrient',
            '`institN3VinculOrient`',
            '`institN3VinculOrient`',
            200,
            255,
            -1,
            false,
            '`institN3VinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3VinculOrient->InputTextType = "text";
        $this->Fields['institN3VinculOrient'] = &$this->institN3VinculOrient;

        // benefViagemBrasilOuExt
        $this->benefViagemBrasilOuExt = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemBrasilOuExt',
            'benefViagemBrasilOuExt',
            '`benefViagemBrasilOuExt`',
            '`benefViagemBrasilOuExt`',
            200,
            255,
            -1,
            false,
            '`benefViagemBrasilOuExt`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemBrasilOuExt->InputTextType = "text";
        $this->Fields['benefViagemBrasilOuExt'] = &$this->benefViagemBrasilOuExt;

        // localizBrasilInstitVinculOrient
        $this->localizBrasilInstitVinculOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizBrasilInstitVinculOrient',
            'localizBrasilInstitVinculOrient',
            '`localizBrasilInstitVinculOrient`',
            '`localizBrasilInstitVinculOrient`',
            200,
            255,
            -1,
            false,
            '`localizBrasilInstitVinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizBrasilInstitVinculOrient->InputTextType = "text";
        $this->Fields['localizBrasilInstitVinculOrient'] = &$this->localizBrasilInstitVinculOrient;

        // localizExtInstitVinculOrient
        $this->localizExtInstitVinculOrient = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_localizExtInstitVinculOrient',
            'localizExtInstitVinculOrient',
            '`localizExtInstitVinculOrient`',
            '`localizExtInstitVinculOrient`',
            200,
            255,
            -1,
            false,
            '`localizExtInstitVinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->localizExtInstitVinculOrient->InputTextType = "text";
        $this->Fields['localizExtInstitVinculOrient'] = &$this->localizExtInstitVinculOrient;

        // benefViagemOrigemBrasilUF
        $this->benefViagemOrigemBrasilUF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemOrigemBrasilUF',
            'benefViagemOrigemBrasilUF',
            '`benefViagemOrigemBrasilUF`',
            '`benefViagemOrigemBrasilUF`',
            200,
            255,
            -1,
            false,
            '`benefViagemOrigemBrasilUF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemOrigemBrasilUF->InputTextType = "text";
        $this->Fields['benefViagemOrigemBrasilUF'] = &$this->benefViagemOrigemBrasilUF;

        // benefViagemOrigemBrasilCidade
        $this->benefViagemOrigemBrasilCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemOrigemBrasilCidade',
            'benefViagemOrigemBrasilCidade',
            '`benefViagemOrigemBrasilCidade`',
            '`benefViagemOrigemBrasilCidade`',
            200,
            255,
            -1,
            false,
            '`benefViagemOrigemBrasilCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemOrigemBrasilCidade->InputTextType = "text";
        $this->Fields['benefViagemOrigemBrasilCidade'] = &$this->benefViagemOrigemBrasilCidade;

        // benefViagemOrigemExtPais
        $this->benefViagemOrigemExtPais = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemOrigemExtPais',
            'benefViagemOrigemExtPais',
            '`benefViagemOrigemExtPais`',
            '`benefViagemOrigemExtPais`',
            200,
            255,
            -1,
            false,
            '`benefViagemOrigemExtPais`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemOrigemExtPais->InputTextType = "text";
        $this->Fields['benefViagemOrigemExtPais'] = &$this->benefViagemOrigemExtPais;

        // benefViagemOrigemExtCidade
        $this->benefViagemOrigemExtCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemOrigemExtCidade',
            'benefViagemOrigemExtCidade',
            '`benefViagemOrigemExtCidade`',
            '`benefViagemOrigemExtCidade`',
            200,
            255,
            -1,
            false,
            '`benefViagemOrigemExtCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemOrigemExtCidade->InputTextType = "text";
        $this->Fields['benefViagemOrigemExtCidade'] = &$this->benefViagemOrigemExtCidade;

        // benefViagemDestinoBrasilOuExt
        $this->benefViagemDestinoBrasilOuExt = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemDestinoBrasilOuExt',
            'benefViagemDestinoBrasilOuExt',
            '`benefViagemDestinoBrasilOuExt`',
            '`benefViagemDestinoBrasilOuExt`',
            200,
            255,
            -1,
            false,
            '`benefViagemDestinoBrasilOuExt`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestinoBrasilOuExt->InputTextType = "text";
        $this->Fields['benefViagemDestinoBrasilOuExt'] = &$this->benefViagemDestinoBrasilOuExt;

        // benefViagemDestinoBrasilUF
        $this->benefViagemDestinoBrasilUF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemDestinoBrasilUF',
            'benefViagemDestinoBrasilUF',
            '`benefViagemDestinoBrasilUF`',
            '`benefViagemDestinoBrasilUF`',
            200,
            255,
            -1,
            false,
            '`benefViagemDestinoBrasilUF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestinoBrasilUF->InputTextType = "text";
        $this->Fields['benefViagemDestinoBrasilUF'] = &$this->benefViagemDestinoBrasilUF;

        // benefViagemDestinoBrasilCidade
        $this->benefViagemDestinoBrasilCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemDestinoBrasilCidade',
            'benefViagemDestinoBrasilCidade',
            '`benefViagemDestinoBrasilCidade`',
            '`benefViagemDestinoBrasilCidade`',
            200,
            255,
            -1,
            false,
            '`benefViagemDestinoBrasilCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestinoBrasilCidade->InputTextType = "text";
        $this->Fields['benefViagemDestinoBrasilCidade'] = &$this->benefViagemDestinoBrasilCidade;

        // benefViagemDestinoExtPais
        $this->benefViagemDestinoExtPais = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemDestinoExtPais',
            'benefViagemDestinoExtPais',
            '`benefViagemDestinoExtPais`',
            '`benefViagemDestinoExtPais`',
            200,
            255,
            -1,
            false,
            '`benefViagemDestinoExtPais`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestinoExtPais->InputTextType = "text";
        $this->Fields['benefViagemDestinoExtPais'] = &$this->benefViagemDestinoExtPais;

        // benefViagemDestinoExtCidade
        $this->benefViagemDestinoExtCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemDestinoExtCidade',
            'benefViagemDestinoExtCidade',
            '`benefViagemDestinoExtCidade`',
            '`benefViagemDestinoExtCidade`',
            200,
            255,
            -1,
            false,
            '`benefViagemDestinoExtCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestinoExtCidade->InputTextType = "text";
        $this->Fields['benefViagemDestinoExtCidade'] = &$this->benefViagemDestinoExtCidade;

        // benefViagemTipoTrecho
        $this->benefViagemTipoTrecho = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemTipoTrecho',
            'benefViagemTipoTrecho',
            '`benefViagemTipoTrecho`',
            '`benefViagemTipoTrecho`',
            200,
            255,
            -1,
            false,
            '`benefViagemTipoTrecho`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemTipoTrecho->InputTextType = "text";
        $this->Fields['benefViagemTipoTrecho'] = &$this->benefViagemTipoTrecho;

        // benefViagemPassagemMoeda
        $this->benefViagemPassagemMoeda = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemPassagemMoeda',
            'benefViagemPassagemMoeda',
            '`benefViagemPassagemMoeda`',
            '`benefViagemPassagemMoeda`',
            200,
            255,
            -1,
            false,
            '`benefViagemPassagemMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemPassagemMoeda->InputTextType = "text";
        $this->Fields['benefViagemPassagemMoeda'] = &$this->benefViagemPassagemMoeda;

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_benefViagemPassagemValor',
            'benefViagemPassagemValor',
            '`benefViagemPassagemValor`',
            '`benefViagemPassagemValor`',
            200,
            255,
            -1,
            false,
            '`benefViagemPassagemValor`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemPassagemValor->InputTextType = "text";
        $this->Fields['benefViagemPassagemValor'] = &$this->benefViagemPassagemValor;

        // institN1Visitada
        $this->institN1Visitada = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1Visitada',
            'institN1Visitada',
            '`institN1Visitada`',
            '`institN1Visitada`',
            200,
            255,
            -1,
            false,
            '`institN1Visitada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1Visitada->InputTextType = "text";
        $this->Fields['institN1Visitada'] = &$this->institN1Visitada;

        // institN2Visitada
        $this->institN2Visitada = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2Visitada',
            'institN2Visitada',
            '`institN2Visitada`',
            '`institN2Visitada`',
            200,
            255,
            -1,
            false,
            '`institN2Visitada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2Visitada->InputTextType = "text";
        $this->Fields['institN2Visitada'] = &$this->institN2Visitada;

        // institN3Visitada
        $this->institN3Visitada = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3Visitada',
            'institN3Visitada',
            '`institN3Visitada`',
            '`institN3Visitada`',
            200,
            255,
            -1,
            false,
            '`institN3Visitada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3Visitada->InputTextType = "text";
        $this->Fields['institN3Visitada'] = &$this->institN3Visitada;

        // institVisitadaBrasilOuExt
        $this->institVisitadaBrasilOuExt = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institVisitadaBrasilOuExt',
            'institVisitadaBrasilOuExt',
            '`institVisitadaBrasilOuExt`',
            '`institVisitadaBrasilOuExt`',
            200,
            255,
            -1,
            false,
            '`institVisitadaBrasilOuExt`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitadaBrasilOuExt->InputTextType = "text";
        $this->Fields['institVisitadaBrasilOuExt'] = &$this->institVisitadaBrasilOuExt;

        // institVisitadaBrasilCidade
        $this->institVisitadaBrasilCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institVisitadaBrasilCidade',
            'institVisitadaBrasilCidade',
            '`institVisitadaBrasilCidade`',
            '`institVisitadaBrasilCidade`',
            200,
            255,
            -1,
            false,
            '`institVisitadaBrasilCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitadaBrasilCidade->InputTextType = "text";
        $this->Fields['institVisitadaBrasilCidade'] = &$this->institVisitadaBrasilCidade;

        // institVisitadaBrasilUF
        $this->institVisitadaBrasilUF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institVisitadaBrasilUF',
            'institVisitadaBrasilUF',
            '`institVisitadaBrasilUF`',
            '`institVisitadaBrasilUF`',
            200,
            255,
            -1,
            false,
            '`institVisitadaBrasilUF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitadaBrasilUF->InputTextType = "text";
        $this->Fields['institVisitadaBrasilUF'] = &$this->institVisitadaBrasilUF;

        // institVisitadaExtPais
        $this->institVisitadaExtPais = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institVisitadaExtPais',
            'institVisitadaExtPais',
            '`institVisitadaExtPais`',
            '`institVisitadaExtPais`',
            200,
            255,
            -1,
            false,
            '`institVisitadaExtPais`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitadaExtPais->InputTextType = "text";
        $this->Fields['institVisitadaExtPais'] = &$this->institVisitadaExtPais;

        // institVisitadaExtCidade
        $this->institVisitadaExtCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institVisitadaExtCidade',
            'institVisitadaExtCidade',
            '`institVisitadaExtCidade`',
            '`institVisitadaExtCidade`',
            200,
            255,
            -1,
            false,
            '`institVisitadaExtCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitadaExtCidade->InputTextType = "text";
        $this->Fields['institVisitadaExtCidade'] = &$this->institVisitadaExtCidade;

        // institN1Ministrante
        $this->institN1Ministrante = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN1Ministrante',
            'institN1Ministrante',
            '`institN1Ministrante`',
            '`institN1Ministrante`',
            200,
            255,
            -1,
            false,
            '`institN1Ministrante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN1Ministrante->InputTextType = "text";
        $this->Fields['institN1Ministrante'] = &$this->institN1Ministrante;

        // institN2Ministrante
        $this->institN2Ministrante = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN2Ministrante',
            'institN2Ministrante',
            '`institN2Ministrante`',
            '`institN2Ministrante`',
            200,
            255,
            -1,
            false,
            '`institN2Ministrante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN2Ministrante->InputTextType = "text";
        $this->Fields['institN2Ministrante'] = &$this->institN2Ministrante;

        // institN3Ministrante
        $this->institN3Ministrante = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institN3Ministrante',
            'institN3Ministrante',
            '`institN3Ministrante`',
            '`institN3Ministrante`',
            200,
            255,
            -1,
            false,
            '`institN3Ministrante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institN3Ministrante->InputTextType = "text";
        $this->Fields['institN3Ministrante'] = &$this->institN3Ministrante;

        // institMinistranteBrasilOuExt
        $this->institMinistranteBrasilOuExt = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institMinistranteBrasilOuExt',
            'institMinistranteBrasilOuExt',
            '`institMinistranteBrasilOuExt`',
            '`institMinistranteBrasilOuExt`',
            200,
            255,
            -1,
            false,
            '`institMinistranteBrasilOuExt`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistranteBrasilOuExt->InputTextType = "text";
        $this->Fields['institMinistranteBrasilOuExt'] = &$this->institMinistranteBrasilOuExt;

        // institMinistranteBrasilUF
        $this->institMinistranteBrasilUF = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institMinistranteBrasilUF',
            'institMinistranteBrasilUF',
            '`institMinistranteBrasilUF`',
            '`institMinistranteBrasilUF`',
            200,
            255,
            -1,
            false,
            '`institMinistranteBrasilUF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistranteBrasilUF->InputTextType = "text";
        $this->Fields['institMinistranteBrasilUF'] = &$this->institMinistranteBrasilUF;

        // institMinistranteBrasilCidade
        $this->institMinistranteBrasilCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institMinistranteBrasilCidade',
            'institMinistranteBrasilCidade',
            '`institMinistranteBrasilCidade`',
            '`institMinistranteBrasilCidade`',
            200,
            255,
            -1,
            false,
            '`institMinistranteBrasilCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistranteBrasilCidade->InputTextType = "text";
        $this->Fields['institMinistranteBrasilCidade'] = &$this->institMinistranteBrasilCidade;

        // institMinistranteExtPais
        $this->institMinistranteExtPais = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institMinistranteExtPais',
            'institMinistranteExtPais',
            '`institMinistranteExtPais`',
            '`institMinistranteExtPais`',
            200,
            255,
            -1,
            false,
            '`institMinistranteExtPais`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistranteExtPais->InputTextType = "text";
        $this->Fields['institMinistranteExtPais'] = &$this->institMinistranteExtPais;

        // institMinistranteExtCidade
        $this->institMinistranteExtCidade = new DbField(
            'p_ex_planilha',
            'p_ex_planilha',
            'x_institMinistranteExtCidade',
            'institMinistranteExtCidade',
            '`institMinistranteExtCidade`',
            '`institMinistranteExtCidade`',
            200,
            255,
            -1,
            false,
            '`institMinistranteExtCidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistranteExtCidade->InputTextType = "text";
        $this->Fields['institMinistranteExtCidade'] = &$this->institMinistranteExtCidade;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_ex_planilha`";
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
            $this->idGeral->setDbValue($conn->lastInsertId());
            $rs['idGeral'] = $this->idGeral->DbValue;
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
            $fldname = 'idGeral';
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
            if (array_key_exists('idGeral', $rs)) {
                AddFilter($where, QuotedName('idGeral', $this->Dbid) . '=' . QuotedValue($rs['idGeral'], $this->idGeral->DataType, $this->Dbid));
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
        $this->idGeral->DbValue = $row['idGeral'];
        $this->ano->DbValue = $row['ano'];
        $this->seqAno->DbValue = $row['seqAno'];
        $this->observbenef->DbValue = $row['observbenef'];
        $this->numeroAta->DbValue = $row['numeroAta'];
        $this->dataAta->DbValue = $row['dataAta'];
        $this->paginaProcesso->DbValue = $row['paginaProcesso'];
        $this->numeroProcesso->DbValue = $row['numeroProcesso'];
        $this->processoPai->DbValue = $row['processoPai'];
        $this->comissao->DbValue = $row['comissao'];
        $this->setor->DbValue = $row['setor'];
        $this->nomeBenefPF->DbValue = $row['nomeBenefPF'];
        $this->sexoBenefPF->DbValue = $row['sexoBenefPF'];
        $this->institN1VinculPF->DbValue = $row['institN1VinculPF'];
        $this->institN2VinculPF->DbValue = $row['institN2VinculPF'];
        $this->institN3VinculPF->DbValue = $row['institN3VinculPF'];
        $this->localizBrasilInstitVinculPF->DbValue = $row['localizBrasilInstitVinculPF'];
        $this->localizExtInstitVinculPF->DbValue = $row['localizExtInstitVinculPF'];
        $this->institN1BenefPJ->DbValue = $row['institN1BenefPJ'];
        $this->institN2BenefPJ->DbValue = $row['institN2BenefPJ'];
        $this->institN3BenefPJ->DbValue = $row['institN3BenefPJ'];
        $this->localizBrasilInstitBenefPJ->DbValue = $row['localizBrasilInstitBenefPJ'];
        $this->localizExtInstitBenefPJ->DbValue = $row['localizExtInstitBenefPJ'];
        $this->nomeSolic->DbValue = $row['nomeSolic'];
        $this->sexoSolic->DbValue = $row['sexoSolic'];
        $this->institN1VinculSolic->DbValue = $row['institN1VinculSolic'];
        $this->institN2VinculSolic->DbValue = $row['institN2VinculSolic'];
        $this->institN3VinculSolic->DbValue = $row['institN3VinculSolic'];
        $this->localizBrasilInstitVinculSolic->DbValue = $row['localizBrasilInstitVinculSolic'];
        $this->localizExtInstitVinculSolic->DbValue = $row['localizExtInstitVinculSolic'];
        $this->benefDeliberacaoTipo->DbValue = $row['benefDeliberacaoTipo'];
        $this->benefDeliberacaoDescricao->DbValue = $row['benefDeliberacaoDescricao'];
        $this->benefTipo->DbValue = $row['benefTipo'];
        $this->benefBolsaCategoria->DbValue = $row['benefBolsaCategoria'];
        $this->benefBolsaNivel->DbValue = $row['benefBolsaNivel'];
        $this->benefAuxilioCategoria->DbValue = $row['benefAuxilioCategoria'];
        $this->benefAuxilioNomeEvento->DbValue = $row['benefAuxilioNomeEvento'];
        $this->benefQuantidade->DbValue = $row['benefQuantidade'];
        $this->benefValorMensal->DbValue = $row['benefValorMensal'];
        $this->benefComplementoMensal->DbValue = $row['benefComplementoMensal'];
        $this->benefDuracao->DbValue = $row['benefDuracao'];
        $this->benefBolsaMoeda->DbValue = $row['benefBolsaMoeda'];
        $this->benefBolsaMontante->DbValue = $row['benefBolsaMontante'];
        $this->benefAuxilioMoeda->DbValue = $row['benefAuxilioMoeda'];
        $this->benefAuxilioMontante->DbValue = $row['benefAuxilioMontante'];
        $this->nomeOrient->DbValue = $row['nomeOrient'];
        $this->sexoOrient->DbValue = $row['sexoOrient'];
        $this->institN1VinculOrient->DbValue = $row['institN1VinculOrient'];
        $this->institN2VinculOrient->DbValue = $row['institN2VinculOrient'];
        $this->institN3VinculOrient->DbValue = $row['institN3VinculOrient'];
        $this->benefViagemBrasilOuExt->DbValue = $row['benefViagemBrasilOuExt'];
        $this->localizBrasilInstitVinculOrient->DbValue = $row['localizBrasilInstitVinculOrient'];
        $this->localizExtInstitVinculOrient->DbValue = $row['localizExtInstitVinculOrient'];
        $this->benefViagemOrigemBrasilUF->DbValue = $row['benefViagemOrigemBrasilUF'];
        $this->benefViagemOrigemBrasilCidade->DbValue = $row['benefViagemOrigemBrasilCidade'];
        $this->benefViagemOrigemExtPais->DbValue = $row['benefViagemOrigemExtPais'];
        $this->benefViagemOrigemExtCidade->DbValue = $row['benefViagemOrigemExtCidade'];
        $this->benefViagemDestinoBrasilOuExt->DbValue = $row['benefViagemDestinoBrasilOuExt'];
        $this->benefViagemDestinoBrasilUF->DbValue = $row['benefViagemDestinoBrasilUF'];
        $this->benefViagemDestinoBrasilCidade->DbValue = $row['benefViagemDestinoBrasilCidade'];
        $this->benefViagemDestinoExtPais->DbValue = $row['benefViagemDestinoExtPais'];
        $this->benefViagemDestinoExtCidade->DbValue = $row['benefViagemDestinoExtCidade'];
        $this->benefViagemTipoTrecho->DbValue = $row['benefViagemTipoTrecho'];
        $this->benefViagemPassagemMoeda->DbValue = $row['benefViagemPassagemMoeda'];
        $this->benefViagemPassagemValor->DbValue = $row['benefViagemPassagemValor'];
        $this->institN1Visitada->DbValue = $row['institN1Visitada'];
        $this->institN2Visitada->DbValue = $row['institN2Visitada'];
        $this->institN3Visitada->DbValue = $row['institN3Visitada'];
        $this->institVisitadaBrasilOuExt->DbValue = $row['institVisitadaBrasilOuExt'];
        $this->institVisitadaBrasilCidade->DbValue = $row['institVisitadaBrasilCidade'];
        $this->institVisitadaBrasilUF->DbValue = $row['institVisitadaBrasilUF'];
        $this->institVisitadaExtPais->DbValue = $row['institVisitadaExtPais'];
        $this->institVisitadaExtCidade->DbValue = $row['institVisitadaExtCidade'];
        $this->institN1Ministrante->DbValue = $row['institN1Ministrante'];
        $this->institN2Ministrante->DbValue = $row['institN2Ministrante'];
        $this->institN3Ministrante->DbValue = $row['institN3Ministrante'];
        $this->institMinistranteBrasilOuExt->DbValue = $row['institMinistranteBrasilOuExt'];
        $this->institMinistranteBrasilUF->DbValue = $row['institMinistranteBrasilUF'];
        $this->institMinistranteBrasilCidade->DbValue = $row['institMinistranteBrasilCidade'];
        $this->institMinistranteExtPais->DbValue = $row['institMinistranteExtPais'];
        $this->institMinistranteExtCidade->DbValue = $row['institMinistranteExtCidade'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`idGeral` = @idGeral@";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idGeral->CurrentValue : $this->idGeral->OldValue;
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
                $this->idGeral->CurrentValue = $keys[0];
            } else {
                $this->idGeral->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idGeral', $row) ? $row['idGeral'] : null;
        } else {
            $val = $this->idGeral->OldValue !== null ? $this->idGeral->OldValue : $this->idGeral->CurrentValue;
        }
        if (!is_numeric($val)) {
            return "0=1"; // Invalid key
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idGeral@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("pexplanilhalist");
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
        if ($pageName == "pexplanilhaview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pexplanilhaedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pexplanilhaadd") {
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
                return "PExPlanilhaView";
            case Config("API_ADD_ACTION"):
                return "PExPlanilhaAdd";
            case Config("API_EDIT_ACTION"):
                return "PExPlanilhaEdit";
            case Config("API_DELETE_ACTION"):
                return "PExPlanilhaDelete";
            case Config("API_LIST_ACTION"):
                return "PExPlanilhaList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pexplanilhalist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pexplanilhaview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pexplanilhaview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pexplanilhaadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pexplanilhaadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pexplanilhaedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pexplanilhaadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pexplanilhadelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idGeral\":" . JsonEncode($this->idGeral->CurrentValue, "number");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idGeral->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idGeral->CurrentValue);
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
            if (($keyValue = Param("idGeral") ?? Route("idGeral")) !== null) {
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
                $this->idGeral->CurrentValue = $key;
            } else {
                $this->idGeral->OldValue = $key;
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

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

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

        // idGeral
        $this->idGeral->setupEditAttributes();
        $this->idGeral->EditCustomAttributes = "";
        $this->idGeral->EditValue = $this->idGeral->CurrentValue;
        $this->idGeral->ViewCustomAttributes = "";

        // ano
        $this->ano->setupEditAttributes();
        $this->ano->EditCustomAttributes = "";
        if (!$this->ano->Raw) {
            $this->ano->CurrentValue = HtmlDecode($this->ano->CurrentValue);
        }
        $this->ano->EditValue = $this->ano->CurrentValue;

        // seqAno
        $this->seqAno->setupEditAttributes();
        $this->seqAno->EditCustomAttributes = "";
        $this->seqAno->EditValue = $this->seqAno->CurrentValue;
        if (strval($this->seqAno->EditValue) != "" && is_numeric($this->seqAno->EditValue)) {
            $this->seqAno->EditValue = FormatNumber($this->seqAno->EditValue, null);
        }

        // observbenef
        $this->observbenef->setupEditAttributes();
        $this->observbenef->EditCustomAttributes = "";
        $this->observbenef->EditValue = $this->observbenef->CurrentValue;

        // numeroAta
        $this->numeroAta->setupEditAttributes();
        $this->numeroAta->EditCustomAttributes = "";
        $this->numeroAta->EditValue = $this->numeroAta->CurrentValue;
        if (strval($this->numeroAta->EditValue) != "" && is_numeric($this->numeroAta->EditValue)) {
            $this->numeroAta->EditValue = FormatNumber($this->numeroAta->EditValue, null);
        }

        // dataAta
        $this->dataAta->setupEditAttributes();
        $this->dataAta->EditCustomAttributes = "";
        $this->dataAta->EditValue = FormatDateTime($this->dataAta->CurrentValue, $this->dataAta->formatPattern());

        // paginaProcesso
        $this->paginaProcesso->setupEditAttributes();
        $this->paginaProcesso->EditCustomAttributes = "";
        if (!$this->paginaProcesso->Raw) {
            $this->paginaProcesso->CurrentValue = HtmlDecode($this->paginaProcesso->CurrentValue);
        }
        $this->paginaProcesso->EditValue = $this->paginaProcesso->CurrentValue;

        // numeroProcesso
        $this->numeroProcesso->setupEditAttributes();
        $this->numeroProcesso->EditCustomAttributes = "";
        if (!$this->numeroProcesso->Raw) {
            $this->numeroProcesso->CurrentValue = HtmlDecode($this->numeroProcesso->CurrentValue);
        }
        $this->numeroProcesso->EditValue = $this->numeroProcesso->CurrentValue;

        // processoPai
        $this->processoPai->setupEditAttributes();
        $this->processoPai->EditCustomAttributes = "";
        if (!$this->processoPai->Raw) {
            $this->processoPai->CurrentValue = HtmlDecode($this->processoPai->CurrentValue);
        }
        $this->processoPai->EditValue = $this->processoPai->CurrentValue;

        // comissao
        $this->comissao->setupEditAttributes();
        $this->comissao->EditCustomAttributes = "";
        if (!$this->comissao->Raw) {
            $this->comissao->CurrentValue = HtmlDecode($this->comissao->CurrentValue);
        }
        $this->comissao->EditValue = $this->comissao->CurrentValue;

        // setor
        $this->setor->setupEditAttributes();
        $this->setor->EditCustomAttributes = "";
        if (!$this->setor->Raw) {
            $this->setor->CurrentValue = HtmlDecode($this->setor->CurrentValue);
        }
        $this->setor->EditValue = $this->setor->CurrentValue;

        // nomeBenefPF
        $this->nomeBenefPF->setupEditAttributes();
        $this->nomeBenefPF->EditCustomAttributes = "";
        if (!$this->nomeBenefPF->Raw) {
            $this->nomeBenefPF->CurrentValue = HtmlDecode($this->nomeBenefPF->CurrentValue);
        }
        $this->nomeBenefPF->EditValue = $this->nomeBenefPF->CurrentValue;

        // sexoBenefPF
        $this->sexoBenefPF->setupEditAttributes();
        $this->sexoBenefPF->EditCustomAttributes = "";
        if (!$this->sexoBenefPF->Raw) {
            $this->sexoBenefPF->CurrentValue = HtmlDecode($this->sexoBenefPF->CurrentValue);
        }
        $this->sexoBenefPF->EditValue = $this->sexoBenefPF->CurrentValue;

        // institN1VinculPF
        $this->institN1VinculPF->setupEditAttributes();
        $this->institN1VinculPF->EditCustomAttributes = "";
        if (!$this->institN1VinculPF->Raw) {
            $this->institN1VinculPF->CurrentValue = HtmlDecode($this->institN1VinculPF->CurrentValue);
        }
        $this->institN1VinculPF->EditValue = $this->institN1VinculPF->CurrentValue;

        // institN2VinculPF
        $this->institN2VinculPF->setupEditAttributes();
        $this->institN2VinculPF->EditCustomAttributes = "";
        if (!$this->institN2VinculPF->Raw) {
            $this->institN2VinculPF->CurrentValue = HtmlDecode($this->institN2VinculPF->CurrentValue);
        }
        $this->institN2VinculPF->EditValue = $this->institN2VinculPF->CurrentValue;

        // institN3VinculPF
        $this->institN3VinculPF->setupEditAttributes();
        $this->institN3VinculPF->EditCustomAttributes = "";
        if (!$this->institN3VinculPF->Raw) {
            $this->institN3VinculPF->CurrentValue = HtmlDecode($this->institN3VinculPF->CurrentValue);
        }
        $this->institN3VinculPF->EditValue = $this->institN3VinculPF->CurrentValue;

        // localizBrasilInstitVinculPF
        $this->localizBrasilInstitVinculPF->setupEditAttributes();
        $this->localizBrasilInstitVinculPF->EditCustomAttributes = "";
        if (!$this->localizBrasilInstitVinculPF->Raw) {
            $this->localizBrasilInstitVinculPF->CurrentValue = HtmlDecode($this->localizBrasilInstitVinculPF->CurrentValue);
        }
        $this->localizBrasilInstitVinculPF->EditValue = $this->localizBrasilInstitVinculPF->CurrentValue;

        // localizExtInstitVinculPF
        $this->localizExtInstitVinculPF->setupEditAttributes();
        $this->localizExtInstitVinculPF->EditCustomAttributes = "";
        if (!$this->localizExtInstitVinculPF->Raw) {
            $this->localizExtInstitVinculPF->CurrentValue = HtmlDecode($this->localizExtInstitVinculPF->CurrentValue);
        }
        $this->localizExtInstitVinculPF->EditValue = $this->localizExtInstitVinculPF->CurrentValue;

        // institN1BenefPJ
        $this->institN1BenefPJ->setupEditAttributes();
        $this->institN1BenefPJ->EditCustomAttributes = "";
        if (!$this->institN1BenefPJ->Raw) {
            $this->institN1BenefPJ->CurrentValue = HtmlDecode($this->institN1BenefPJ->CurrentValue);
        }
        $this->institN1BenefPJ->EditValue = $this->institN1BenefPJ->CurrentValue;

        // institN2BenefPJ
        $this->institN2BenefPJ->setupEditAttributes();
        $this->institN2BenefPJ->EditCustomAttributes = "";
        if (!$this->institN2BenefPJ->Raw) {
            $this->institN2BenefPJ->CurrentValue = HtmlDecode($this->institN2BenefPJ->CurrentValue);
        }
        $this->institN2BenefPJ->EditValue = $this->institN2BenefPJ->CurrentValue;

        // institN3BenefPJ
        $this->institN3BenefPJ->setupEditAttributes();
        $this->institN3BenefPJ->EditCustomAttributes = "";
        if (!$this->institN3BenefPJ->Raw) {
            $this->institN3BenefPJ->CurrentValue = HtmlDecode($this->institN3BenefPJ->CurrentValue);
        }
        $this->institN3BenefPJ->EditValue = $this->institN3BenefPJ->CurrentValue;

        // localizBrasilInstitBenefPJ
        $this->localizBrasilInstitBenefPJ->setupEditAttributes();
        $this->localizBrasilInstitBenefPJ->EditCustomAttributes = "";
        if (!$this->localizBrasilInstitBenefPJ->Raw) {
            $this->localizBrasilInstitBenefPJ->CurrentValue = HtmlDecode($this->localizBrasilInstitBenefPJ->CurrentValue);
        }
        $this->localizBrasilInstitBenefPJ->EditValue = $this->localizBrasilInstitBenefPJ->CurrentValue;

        // localizExtInstitBenefPJ
        $this->localizExtInstitBenefPJ->setupEditAttributes();
        $this->localizExtInstitBenefPJ->EditCustomAttributes = "";
        if (!$this->localizExtInstitBenefPJ->Raw) {
            $this->localizExtInstitBenefPJ->CurrentValue = HtmlDecode($this->localizExtInstitBenefPJ->CurrentValue);
        }
        $this->localizExtInstitBenefPJ->EditValue = $this->localizExtInstitBenefPJ->CurrentValue;

        // nomeSolic
        $this->nomeSolic->setupEditAttributes();
        $this->nomeSolic->EditCustomAttributes = "";
        if (!$this->nomeSolic->Raw) {
            $this->nomeSolic->CurrentValue = HtmlDecode($this->nomeSolic->CurrentValue);
        }
        $this->nomeSolic->EditValue = $this->nomeSolic->CurrentValue;

        // sexoSolic
        $this->sexoSolic->setupEditAttributes();
        $this->sexoSolic->EditCustomAttributes = "";
        if (!$this->sexoSolic->Raw) {
            $this->sexoSolic->CurrentValue = HtmlDecode($this->sexoSolic->CurrentValue);
        }
        $this->sexoSolic->EditValue = $this->sexoSolic->CurrentValue;

        // institN1VinculSolic
        $this->institN1VinculSolic->setupEditAttributes();
        $this->institN1VinculSolic->EditCustomAttributes = "";
        if (!$this->institN1VinculSolic->Raw) {
            $this->institN1VinculSolic->CurrentValue = HtmlDecode($this->institN1VinculSolic->CurrentValue);
        }
        $this->institN1VinculSolic->EditValue = $this->institN1VinculSolic->CurrentValue;

        // institN2VinculSolic
        $this->institN2VinculSolic->setupEditAttributes();
        $this->institN2VinculSolic->EditCustomAttributes = "";
        if (!$this->institN2VinculSolic->Raw) {
            $this->institN2VinculSolic->CurrentValue = HtmlDecode($this->institN2VinculSolic->CurrentValue);
        }
        $this->institN2VinculSolic->EditValue = $this->institN2VinculSolic->CurrentValue;

        // institN3VinculSolic
        $this->institN3VinculSolic->setupEditAttributes();
        $this->institN3VinculSolic->EditCustomAttributes = "";
        if (!$this->institN3VinculSolic->Raw) {
            $this->institN3VinculSolic->CurrentValue = HtmlDecode($this->institN3VinculSolic->CurrentValue);
        }
        $this->institN3VinculSolic->EditValue = $this->institN3VinculSolic->CurrentValue;

        // localizBrasilInstitVinculSolic
        $this->localizBrasilInstitVinculSolic->setupEditAttributes();
        $this->localizBrasilInstitVinculSolic->EditCustomAttributes = "";
        if (!$this->localizBrasilInstitVinculSolic->Raw) {
            $this->localizBrasilInstitVinculSolic->CurrentValue = HtmlDecode($this->localizBrasilInstitVinculSolic->CurrentValue);
        }
        $this->localizBrasilInstitVinculSolic->EditValue = $this->localizBrasilInstitVinculSolic->CurrentValue;

        // localizExtInstitVinculSolic
        $this->localizExtInstitVinculSolic->setupEditAttributes();
        $this->localizExtInstitVinculSolic->EditCustomAttributes = "";
        if (!$this->localizExtInstitVinculSolic->Raw) {
            $this->localizExtInstitVinculSolic->CurrentValue = HtmlDecode($this->localizExtInstitVinculSolic->CurrentValue);
        }
        $this->localizExtInstitVinculSolic->EditValue = $this->localizExtInstitVinculSolic->CurrentValue;

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo->setupEditAttributes();
        $this->benefDeliberacaoTipo->EditCustomAttributes = "";
        if (!$this->benefDeliberacaoTipo->Raw) {
            $this->benefDeliberacaoTipo->CurrentValue = HtmlDecode($this->benefDeliberacaoTipo->CurrentValue);
        }
        $this->benefDeliberacaoTipo->EditValue = $this->benefDeliberacaoTipo->CurrentValue;

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->setupEditAttributes();
        $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
        $this->benefDeliberacaoDescricao->EditValue = $this->benefDeliberacaoDescricao->CurrentValue;

        // benefTipo
        $this->benefTipo->setupEditAttributes();
        $this->benefTipo->EditCustomAttributes = "";
        if (!$this->benefTipo->Raw) {
            $this->benefTipo->CurrentValue = HtmlDecode($this->benefTipo->CurrentValue);
        }
        $this->benefTipo->EditValue = $this->benefTipo->CurrentValue;

        // benefBolsaCategoria
        $this->benefBolsaCategoria->setupEditAttributes();
        $this->benefBolsaCategoria->EditCustomAttributes = "";
        if (!$this->benefBolsaCategoria->Raw) {
            $this->benefBolsaCategoria->CurrentValue = HtmlDecode($this->benefBolsaCategoria->CurrentValue);
        }
        $this->benefBolsaCategoria->EditValue = $this->benefBolsaCategoria->CurrentValue;

        // benefBolsaNivel
        $this->benefBolsaNivel->setupEditAttributes();
        $this->benefBolsaNivel->EditCustomAttributes = "";
        if (!$this->benefBolsaNivel->Raw) {
            $this->benefBolsaNivel->CurrentValue = HtmlDecode($this->benefBolsaNivel->CurrentValue);
        }
        $this->benefBolsaNivel->EditValue = $this->benefBolsaNivel->CurrentValue;

        // benefAuxilioCategoria
        $this->benefAuxilioCategoria->setupEditAttributes();
        $this->benefAuxilioCategoria->EditCustomAttributes = "";
        if (!$this->benefAuxilioCategoria->Raw) {
            $this->benefAuxilioCategoria->CurrentValue = HtmlDecode($this->benefAuxilioCategoria->CurrentValue);
        }
        $this->benefAuxilioCategoria->EditValue = $this->benefAuxilioCategoria->CurrentValue;

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento->setupEditAttributes();
        $this->benefAuxilioNomeEvento->EditCustomAttributes = "";
        if (!$this->benefAuxilioNomeEvento->Raw) {
            $this->benefAuxilioNomeEvento->CurrentValue = HtmlDecode($this->benefAuxilioNomeEvento->CurrentValue);
        }
        $this->benefAuxilioNomeEvento->EditValue = $this->benefAuxilioNomeEvento->CurrentValue;

        // benefQuantidade
        $this->benefQuantidade->setupEditAttributes();
        $this->benefQuantidade->EditCustomAttributes = "";
        if (!$this->benefQuantidade->Raw) {
            $this->benefQuantidade->CurrentValue = HtmlDecode($this->benefQuantidade->CurrentValue);
        }
        $this->benefQuantidade->EditValue = $this->benefQuantidade->CurrentValue;

        // benefValorMensal
        $this->benefValorMensal->setupEditAttributes();
        $this->benefValorMensal->EditCustomAttributes = "";
        if (!$this->benefValorMensal->Raw) {
            $this->benefValorMensal->CurrentValue = HtmlDecode($this->benefValorMensal->CurrentValue);
        }
        $this->benefValorMensal->EditValue = $this->benefValorMensal->CurrentValue;

        // benefComplementoMensal
        $this->benefComplementoMensal->setupEditAttributes();
        $this->benefComplementoMensal->EditCustomAttributes = "";
        if (!$this->benefComplementoMensal->Raw) {
            $this->benefComplementoMensal->CurrentValue = HtmlDecode($this->benefComplementoMensal->CurrentValue);
        }
        $this->benefComplementoMensal->EditValue = $this->benefComplementoMensal->CurrentValue;

        // benefDuracao
        $this->benefDuracao->setupEditAttributes();
        $this->benefDuracao->EditCustomAttributes = "";
        if (!$this->benefDuracao->Raw) {
            $this->benefDuracao->CurrentValue = HtmlDecode($this->benefDuracao->CurrentValue);
        }
        $this->benefDuracao->EditValue = $this->benefDuracao->CurrentValue;

        // benefBolsaMoeda
        $this->benefBolsaMoeda->setupEditAttributes();
        $this->benefBolsaMoeda->EditCustomAttributes = "";
        if (!$this->benefBolsaMoeda->Raw) {
            $this->benefBolsaMoeda->CurrentValue = HtmlDecode($this->benefBolsaMoeda->CurrentValue);
        }
        $this->benefBolsaMoeda->EditValue = $this->benefBolsaMoeda->CurrentValue;

        // benefBolsaMontante
        $this->benefBolsaMontante->setupEditAttributes();
        $this->benefBolsaMontante->EditCustomAttributes = "";
        if (!$this->benefBolsaMontante->Raw) {
            $this->benefBolsaMontante->CurrentValue = HtmlDecode($this->benefBolsaMontante->CurrentValue);
        }
        $this->benefBolsaMontante->EditValue = $this->benefBolsaMontante->CurrentValue;

        // benefAuxilioMoeda
        $this->benefAuxilioMoeda->setupEditAttributes();
        $this->benefAuxilioMoeda->EditCustomAttributes = "";
        if (!$this->benefAuxilioMoeda->Raw) {
            $this->benefAuxilioMoeda->CurrentValue = HtmlDecode($this->benefAuxilioMoeda->CurrentValue);
        }
        $this->benefAuxilioMoeda->EditValue = $this->benefAuxilioMoeda->CurrentValue;

        // benefAuxilioMontante
        $this->benefAuxilioMontante->setupEditAttributes();
        $this->benefAuxilioMontante->EditCustomAttributes = "";
        if (!$this->benefAuxilioMontante->Raw) {
            $this->benefAuxilioMontante->CurrentValue = HtmlDecode($this->benefAuxilioMontante->CurrentValue);
        }
        $this->benefAuxilioMontante->EditValue = $this->benefAuxilioMontante->CurrentValue;

        // nomeOrient
        $this->nomeOrient->setupEditAttributes();
        $this->nomeOrient->EditCustomAttributes = "";
        if (!$this->nomeOrient->Raw) {
            $this->nomeOrient->CurrentValue = HtmlDecode($this->nomeOrient->CurrentValue);
        }
        $this->nomeOrient->EditValue = $this->nomeOrient->CurrentValue;

        // sexoOrient
        $this->sexoOrient->setupEditAttributes();
        $this->sexoOrient->EditCustomAttributes = "";
        if (!$this->sexoOrient->Raw) {
            $this->sexoOrient->CurrentValue = HtmlDecode($this->sexoOrient->CurrentValue);
        }
        $this->sexoOrient->EditValue = $this->sexoOrient->CurrentValue;

        // institN1VinculOrient
        $this->institN1VinculOrient->setupEditAttributes();
        $this->institN1VinculOrient->EditCustomAttributes = "";
        if (!$this->institN1VinculOrient->Raw) {
            $this->institN1VinculOrient->CurrentValue = HtmlDecode($this->institN1VinculOrient->CurrentValue);
        }
        $this->institN1VinculOrient->EditValue = $this->institN1VinculOrient->CurrentValue;

        // institN2VinculOrient
        $this->institN2VinculOrient->setupEditAttributes();
        $this->institN2VinculOrient->EditCustomAttributes = "";
        if (!$this->institN2VinculOrient->Raw) {
            $this->institN2VinculOrient->CurrentValue = HtmlDecode($this->institN2VinculOrient->CurrentValue);
        }
        $this->institN2VinculOrient->EditValue = $this->institN2VinculOrient->CurrentValue;

        // institN3VinculOrient
        $this->institN3VinculOrient->setupEditAttributes();
        $this->institN3VinculOrient->EditCustomAttributes = "";
        if (!$this->institN3VinculOrient->Raw) {
            $this->institN3VinculOrient->CurrentValue = HtmlDecode($this->institN3VinculOrient->CurrentValue);
        }
        $this->institN3VinculOrient->EditValue = $this->institN3VinculOrient->CurrentValue;

        // benefViagemBrasilOuExt
        $this->benefViagemBrasilOuExt->setupEditAttributes();
        $this->benefViagemBrasilOuExt->EditCustomAttributes = "";
        if (!$this->benefViagemBrasilOuExt->Raw) {
            $this->benefViagemBrasilOuExt->CurrentValue = HtmlDecode($this->benefViagemBrasilOuExt->CurrentValue);
        }
        $this->benefViagemBrasilOuExt->EditValue = $this->benefViagemBrasilOuExt->CurrentValue;

        // localizBrasilInstitVinculOrient
        $this->localizBrasilInstitVinculOrient->setupEditAttributes();
        $this->localizBrasilInstitVinculOrient->EditCustomAttributes = "";
        if (!$this->localizBrasilInstitVinculOrient->Raw) {
            $this->localizBrasilInstitVinculOrient->CurrentValue = HtmlDecode($this->localizBrasilInstitVinculOrient->CurrentValue);
        }
        $this->localizBrasilInstitVinculOrient->EditValue = $this->localizBrasilInstitVinculOrient->CurrentValue;

        // localizExtInstitVinculOrient
        $this->localizExtInstitVinculOrient->setupEditAttributes();
        $this->localizExtInstitVinculOrient->EditCustomAttributes = "";
        if (!$this->localizExtInstitVinculOrient->Raw) {
            $this->localizExtInstitVinculOrient->CurrentValue = HtmlDecode($this->localizExtInstitVinculOrient->CurrentValue);
        }
        $this->localizExtInstitVinculOrient->EditValue = $this->localizExtInstitVinculOrient->CurrentValue;

        // benefViagemOrigemBrasilUF
        $this->benefViagemOrigemBrasilUF->setupEditAttributes();
        $this->benefViagemOrigemBrasilUF->EditCustomAttributes = "";
        if (!$this->benefViagemOrigemBrasilUF->Raw) {
            $this->benefViagemOrigemBrasilUF->CurrentValue = HtmlDecode($this->benefViagemOrigemBrasilUF->CurrentValue);
        }
        $this->benefViagemOrigemBrasilUF->EditValue = $this->benefViagemOrigemBrasilUF->CurrentValue;

        // benefViagemOrigemBrasilCidade
        $this->benefViagemOrigemBrasilCidade->setupEditAttributes();
        $this->benefViagemOrigemBrasilCidade->EditCustomAttributes = "";
        if (!$this->benefViagemOrigemBrasilCidade->Raw) {
            $this->benefViagemOrigemBrasilCidade->CurrentValue = HtmlDecode($this->benefViagemOrigemBrasilCidade->CurrentValue);
        }
        $this->benefViagemOrigemBrasilCidade->EditValue = $this->benefViagemOrigemBrasilCidade->CurrentValue;

        // benefViagemOrigemExtPais
        $this->benefViagemOrigemExtPais->setupEditAttributes();
        $this->benefViagemOrigemExtPais->EditCustomAttributes = "";
        if (!$this->benefViagemOrigemExtPais->Raw) {
            $this->benefViagemOrigemExtPais->CurrentValue = HtmlDecode($this->benefViagemOrigemExtPais->CurrentValue);
        }
        $this->benefViagemOrigemExtPais->EditValue = $this->benefViagemOrigemExtPais->CurrentValue;

        // benefViagemOrigemExtCidade
        $this->benefViagemOrigemExtCidade->setupEditAttributes();
        $this->benefViagemOrigemExtCidade->EditCustomAttributes = "";
        if (!$this->benefViagemOrigemExtCidade->Raw) {
            $this->benefViagemOrigemExtCidade->CurrentValue = HtmlDecode($this->benefViagemOrigemExtCidade->CurrentValue);
        }
        $this->benefViagemOrigemExtCidade->EditValue = $this->benefViagemOrigemExtCidade->CurrentValue;

        // benefViagemDestinoBrasilOuExt
        $this->benefViagemDestinoBrasilOuExt->setupEditAttributes();
        $this->benefViagemDestinoBrasilOuExt->EditCustomAttributes = "";
        if (!$this->benefViagemDestinoBrasilOuExt->Raw) {
            $this->benefViagemDestinoBrasilOuExt->CurrentValue = HtmlDecode($this->benefViagemDestinoBrasilOuExt->CurrentValue);
        }
        $this->benefViagemDestinoBrasilOuExt->EditValue = $this->benefViagemDestinoBrasilOuExt->CurrentValue;

        // benefViagemDestinoBrasilUF
        $this->benefViagemDestinoBrasilUF->setupEditAttributes();
        $this->benefViagemDestinoBrasilUF->EditCustomAttributes = "";
        if (!$this->benefViagemDestinoBrasilUF->Raw) {
            $this->benefViagemDestinoBrasilUF->CurrentValue = HtmlDecode($this->benefViagemDestinoBrasilUF->CurrentValue);
        }
        $this->benefViagemDestinoBrasilUF->EditValue = $this->benefViagemDestinoBrasilUF->CurrentValue;

        // benefViagemDestinoBrasilCidade
        $this->benefViagemDestinoBrasilCidade->setupEditAttributes();
        $this->benefViagemDestinoBrasilCidade->EditCustomAttributes = "";
        if (!$this->benefViagemDestinoBrasilCidade->Raw) {
            $this->benefViagemDestinoBrasilCidade->CurrentValue = HtmlDecode($this->benefViagemDestinoBrasilCidade->CurrentValue);
        }
        $this->benefViagemDestinoBrasilCidade->EditValue = $this->benefViagemDestinoBrasilCidade->CurrentValue;

        // benefViagemDestinoExtPais
        $this->benefViagemDestinoExtPais->setupEditAttributes();
        $this->benefViagemDestinoExtPais->EditCustomAttributes = "";
        if (!$this->benefViagemDestinoExtPais->Raw) {
            $this->benefViagemDestinoExtPais->CurrentValue = HtmlDecode($this->benefViagemDestinoExtPais->CurrentValue);
        }
        $this->benefViagemDestinoExtPais->EditValue = $this->benefViagemDestinoExtPais->CurrentValue;

        // benefViagemDestinoExtCidade
        $this->benefViagemDestinoExtCidade->setupEditAttributes();
        $this->benefViagemDestinoExtCidade->EditCustomAttributes = "";
        if (!$this->benefViagemDestinoExtCidade->Raw) {
            $this->benefViagemDestinoExtCidade->CurrentValue = HtmlDecode($this->benefViagemDestinoExtCidade->CurrentValue);
        }
        $this->benefViagemDestinoExtCidade->EditValue = $this->benefViagemDestinoExtCidade->CurrentValue;

        // benefViagemTipoTrecho
        $this->benefViagemTipoTrecho->setupEditAttributes();
        $this->benefViagemTipoTrecho->EditCustomAttributes = "";
        if (!$this->benefViagemTipoTrecho->Raw) {
            $this->benefViagemTipoTrecho->CurrentValue = HtmlDecode($this->benefViagemTipoTrecho->CurrentValue);
        }
        $this->benefViagemTipoTrecho->EditValue = $this->benefViagemTipoTrecho->CurrentValue;

        // benefViagemPassagemMoeda
        $this->benefViagemPassagemMoeda->setupEditAttributes();
        $this->benefViagemPassagemMoeda->EditCustomAttributes = "";
        if (!$this->benefViagemPassagemMoeda->Raw) {
            $this->benefViagemPassagemMoeda->CurrentValue = HtmlDecode($this->benefViagemPassagemMoeda->CurrentValue);
        }
        $this->benefViagemPassagemMoeda->EditValue = $this->benefViagemPassagemMoeda->CurrentValue;

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->setupEditAttributes();
        $this->benefViagemPassagemValor->EditCustomAttributes = "";
        if (!$this->benefViagemPassagemValor->Raw) {
            $this->benefViagemPassagemValor->CurrentValue = HtmlDecode($this->benefViagemPassagemValor->CurrentValue);
        }
        $this->benefViagemPassagemValor->EditValue = $this->benefViagemPassagemValor->CurrentValue;

        // institN1Visitada
        $this->institN1Visitada->setupEditAttributes();
        $this->institN1Visitada->EditCustomAttributes = "";
        if (!$this->institN1Visitada->Raw) {
            $this->institN1Visitada->CurrentValue = HtmlDecode($this->institN1Visitada->CurrentValue);
        }
        $this->institN1Visitada->EditValue = $this->institN1Visitada->CurrentValue;

        // institN2Visitada
        $this->institN2Visitada->setupEditAttributes();
        $this->institN2Visitada->EditCustomAttributes = "";
        if (!$this->institN2Visitada->Raw) {
            $this->institN2Visitada->CurrentValue = HtmlDecode($this->institN2Visitada->CurrentValue);
        }
        $this->institN2Visitada->EditValue = $this->institN2Visitada->CurrentValue;

        // institN3Visitada
        $this->institN3Visitada->setupEditAttributes();
        $this->institN3Visitada->EditCustomAttributes = "";
        if (!$this->institN3Visitada->Raw) {
            $this->institN3Visitada->CurrentValue = HtmlDecode($this->institN3Visitada->CurrentValue);
        }
        $this->institN3Visitada->EditValue = $this->institN3Visitada->CurrentValue;

        // institVisitadaBrasilOuExt
        $this->institVisitadaBrasilOuExt->setupEditAttributes();
        $this->institVisitadaBrasilOuExt->EditCustomAttributes = "";
        if (!$this->institVisitadaBrasilOuExt->Raw) {
            $this->institVisitadaBrasilOuExt->CurrentValue = HtmlDecode($this->institVisitadaBrasilOuExt->CurrentValue);
        }
        $this->institVisitadaBrasilOuExt->EditValue = $this->institVisitadaBrasilOuExt->CurrentValue;

        // institVisitadaBrasilCidade
        $this->institVisitadaBrasilCidade->setupEditAttributes();
        $this->institVisitadaBrasilCidade->EditCustomAttributes = "";
        if (!$this->institVisitadaBrasilCidade->Raw) {
            $this->institVisitadaBrasilCidade->CurrentValue = HtmlDecode($this->institVisitadaBrasilCidade->CurrentValue);
        }
        $this->institVisitadaBrasilCidade->EditValue = $this->institVisitadaBrasilCidade->CurrentValue;

        // institVisitadaBrasilUF
        $this->institVisitadaBrasilUF->setupEditAttributes();
        $this->institVisitadaBrasilUF->EditCustomAttributes = "";
        if (!$this->institVisitadaBrasilUF->Raw) {
            $this->institVisitadaBrasilUF->CurrentValue = HtmlDecode($this->institVisitadaBrasilUF->CurrentValue);
        }
        $this->institVisitadaBrasilUF->EditValue = $this->institVisitadaBrasilUF->CurrentValue;

        // institVisitadaExtPais
        $this->institVisitadaExtPais->setupEditAttributes();
        $this->institVisitadaExtPais->EditCustomAttributes = "";
        if (!$this->institVisitadaExtPais->Raw) {
            $this->institVisitadaExtPais->CurrentValue = HtmlDecode($this->institVisitadaExtPais->CurrentValue);
        }
        $this->institVisitadaExtPais->EditValue = $this->institVisitadaExtPais->CurrentValue;

        // institVisitadaExtCidade
        $this->institVisitadaExtCidade->setupEditAttributes();
        $this->institVisitadaExtCidade->EditCustomAttributes = "";
        if (!$this->institVisitadaExtCidade->Raw) {
            $this->institVisitadaExtCidade->CurrentValue = HtmlDecode($this->institVisitadaExtCidade->CurrentValue);
        }
        $this->institVisitadaExtCidade->EditValue = $this->institVisitadaExtCidade->CurrentValue;

        // institN1Ministrante
        $this->institN1Ministrante->setupEditAttributes();
        $this->institN1Ministrante->EditCustomAttributes = "";
        if (!$this->institN1Ministrante->Raw) {
            $this->institN1Ministrante->CurrentValue = HtmlDecode($this->institN1Ministrante->CurrentValue);
        }
        $this->institN1Ministrante->EditValue = $this->institN1Ministrante->CurrentValue;

        // institN2Ministrante
        $this->institN2Ministrante->setupEditAttributes();
        $this->institN2Ministrante->EditCustomAttributes = "";
        if (!$this->institN2Ministrante->Raw) {
            $this->institN2Ministrante->CurrentValue = HtmlDecode($this->institN2Ministrante->CurrentValue);
        }
        $this->institN2Ministrante->EditValue = $this->institN2Ministrante->CurrentValue;

        // institN3Ministrante
        $this->institN3Ministrante->setupEditAttributes();
        $this->institN3Ministrante->EditCustomAttributes = "";
        if (!$this->institN3Ministrante->Raw) {
            $this->institN3Ministrante->CurrentValue = HtmlDecode($this->institN3Ministrante->CurrentValue);
        }
        $this->institN3Ministrante->EditValue = $this->institN3Ministrante->CurrentValue;

        // institMinistranteBrasilOuExt
        $this->institMinistranteBrasilOuExt->setupEditAttributes();
        $this->institMinistranteBrasilOuExt->EditCustomAttributes = "";
        if (!$this->institMinistranteBrasilOuExt->Raw) {
            $this->institMinistranteBrasilOuExt->CurrentValue = HtmlDecode($this->institMinistranteBrasilOuExt->CurrentValue);
        }
        $this->institMinistranteBrasilOuExt->EditValue = $this->institMinistranteBrasilOuExt->CurrentValue;

        // institMinistranteBrasilUF
        $this->institMinistranteBrasilUF->setupEditAttributes();
        $this->institMinistranteBrasilUF->EditCustomAttributes = "";
        if (!$this->institMinistranteBrasilUF->Raw) {
            $this->institMinistranteBrasilUF->CurrentValue = HtmlDecode($this->institMinistranteBrasilUF->CurrentValue);
        }
        $this->institMinistranteBrasilUF->EditValue = $this->institMinistranteBrasilUF->CurrentValue;

        // institMinistranteBrasilCidade
        $this->institMinistranteBrasilCidade->setupEditAttributes();
        $this->institMinistranteBrasilCidade->EditCustomAttributes = "";
        if (!$this->institMinistranteBrasilCidade->Raw) {
            $this->institMinistranteBrasilCidade->CurrentValue = HtmlDecode($this->institMinistranteBrasilCidade->CurrentValue);
        }
        $this->institMinistranteBrasilCidade->EditValue = $this->institMinistranteBrasilCidade->CurrentValue;

        // institMinistranteExtPais
        $this->institMinistranteExtPais->setupEditAttributes();
        $this->institMinistranteExtPais->EditCustomAttributes = "";
        if (!$this->institMinistranteExtPais->Raw) {
            $this->institMinistranteExtPais->CurrentValue = HtmlDecode($this->institMinistranteExtPais->CurrentValue);
        }
        $this->institMinistranteExtPais->EditValue = $this->institMinistranteExtPais->CurrentValue;

        // institMinistranteExtCidade
        $this->institMinistranteExtCidade->setupEditAttributes();
        $this->institMinistranteExtCidade->EditCustomAttributes = "";
        if (!$this->institMinistranteExtCidade->Raw) {
            $this->institMinistranteExtCidade->CurrentValue = HtmlDecode($this->institMinistranteExtCidade->CurrentValue);
        }
        $this->institMinistranteExtCidade->EditValue = $this->institMinistranteExtCidade->CurrentValue;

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
                    $doc->exportCaption($this->idGeral);
                    $doc->exportCaption($this->ano);
                    $doc->exportCaption($this->seqAno);
                    $doc->exportCaption($this->observbenef);
                    $doc->exportCaption($this->numeroAta);
                    $doc->exportCaption($this->dataAta);
                    $doc->exportCaption($this->paginaProcesso);
                    $doc->exportCaption($this->numeroProcesso);
                    $doc->exportCaption($this->processoPai);
                    $doc->exportCaption($this->comissao);
                    $doc->exportCaption($this->setor);
                    $doc->exportCaption($this->nomeBenefPF);
                    $doc->exportCaption($this->sexoBenefPF);
                    $doc->exportCaption($this->institN1VinculPF);
                    $doc->exportCaption($this->institN2VinculPF);
                    $doc->exportCaption($this->institN3VinculPF);
                    $doc->exportCaption($this->localizBrasilInstitVinculPF);
                    $doc->exportCaption($this->localizExtInstitVinculPF);
                    $doc->exportCaption($this->institN1BenefPJ);
                    $doc->exportCaption($this->institN2BenefPJ);
                    $doc->exportCaption($this->institN3BenefPJ);
                    $doc->exportCaption($this->localizBrasilInstitBenefPJ);
                    $doc->exportCaption($this->localizExtInstitBenefPJ);
                    $doc->exportCaption($this->nomeSolic);
                    $doc->exportCaption($this->sexoSolic);
                    $doc->exportCaption($this->institN1VinculSolic);
                    $doc->exportCaption($this->institN2VinculSolic);
                    $doc->exportCaption($this->institN3VinculSolic);
                    $doc->exportCaption($this->localizBrasilInstitVinculSolic);
                    $doc->exportCaption($this->localizExtInstitVinculSolic);
                    $doc->exportCaption($this->benefDeliberacaoTipo);
                    $doc->exportCaption($this->benefDeliberacaoDescricao);
                    $doc->exportCaption($this->benefTipo);
                    $doc->exportCaption($this->benefBolsaCategoria);
                    $doc->exportCaption($this->benefBolsaNivel);
                    $doc->exportCaption($this->benefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplementoMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->benefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->benefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->nomeOrient);
                    $doc->exportCaption($this->sexoOrient);
                    $doc->exportCaption($this->institN1VinculOrient);
                    $doc->exportCaption($this->institN2VinculOrient);
                    $doc->exportCaption($this->institN3VinculOrient);
                    $doc->exportCaption($this->benefViagemBrasilOuExt);
                    $doc->exportCaption($this->localizBrasilInstitVinculOrient);
                    $doc->exportCaption($this->localizExtInstitVinculOrient);
                    $doc->exportCaption($this->benefViagemOrigemBrasilUF);
                    $doc->exportCaption($this->benefViagemOrigemBrasilCidade);
                    $doc->exportCaption($this->benefViagemOrigemExtPais);
                    $doc->exportCaption($this->benefViagemOrigemExtCidade);
                    $doc->exportCaption($this->benefViagemDestinoBrasilOuExt);
                    $doc->exportCaption($this->benefViagemDestinoBrasilUF);
                    $doc->exportCaption($this->benefViagemDestinoBrasilCidade);
                    $doc->exportCaption($this->benefViagemDestinoExtPais);
                    $doc->exportCaption($this->benefViagemDestinoExtCidade);
                    $doc->exportCaption($this->benefViagemTipoTrecho);
                    $doc->exportCaption($this->benefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->institN1Visitada);
                    $doc->exportCaption($this->institN2Visitada);
                    $doc->exportCaption($this->institN3Visitada);
                    $doc->exportCaption($this->institVisitadaBrasilOuExt);
                    $doc->exportCaption($this->institVisitadaBrasilCidade);
                    $doc->exportCaption($this->institVisitadaBrasilUF);
                    $doc->exportCaption($this->institVisitadaExtPais);
                    $doc->exportCaption($this->institVisitadaExtCidade);
                    $doc->exportCaption($this->institN1Ministrante);
                    $doc->exportCaption($this->institN2Ministrante);
                    $doc->exportCaption($this->institN3Ministrante);
                    $doc->exportCaption($this->institMinistranteBrasilOuExt);
                    $doc->exportCaption($this->institMinistranteBrasilUF);
                    $doc->exportCaption($this->institMinistranteBrasilCidade);
                    $doc->exportCaption($this->institMinistranteExtPais);
                    $doc->exportCaption($this->institMinistranteExtCidade);
                } else {
                    $doc->exportCaption($this->idGeral);
                    $doc->exportCaption($this->ano);
                    $doc->exportCaption($this->seqAno);
                    $doc->exportCaption($this->numeroAta);
                    $doc->exportCaption($this->dataAta);
                    $doc->exportCaption($this->paginaProcesso);
                    $doc->exportCaption($this->numeroProcesso);
                    $doc->exportCaption($this->processoPai);
                    $doc->exportCaption($this->comissao);
                    $doc->exportCaption($this->setor);
                    $doc->exportCaption($this->nomeBenefPF);
                    $doc->exportCaption($this->sexoBenefPF);
                    $doc->exportCaption($this->institN1VinculPF);
                    $doc->exportCaption($this->institN2VinculPF);
                    $doc->exportCaption($this->institN3VinculPF);
                    $doc->exportCaption($this->localizBrasilInstitVinculPF);
                    $doc->exportCaption($this->localizExtInstitVinculPF);
                    $doc->exportCaption($this->institN1BenefPJ);
                    $doc->exportCaption($this->institN2BenefPJ);
                    $doc->exportCaption($this->institN3BenefPJ);
                    $doc->exportCaption($this->localizBrasilInstitBenefPJ);
                    $doc->exportCaption($this->localizExtInstitBenefPJ);
                    $doc->exportCaption($this->nomeSolic);
                    $doc->exportCaption($this->sexoSolic);
                    $doc->exportCaption($this->institN1VinculSolic);
                    $doc->exportCaption($this->institN2VinculSolic);
                    $doc->exportCaption($this->institN3VinculSolic);
                    $doc->exportCaption($this->localizBrasilInstitVinculSolic);
                    $doc->exportCaption($this->localizExtInstitVinculSolic);
                    $doc->exportCaption($this->benefDeliberacaoTipo);
                    $doc->exportCaption($this->benefTipo);
                    $doc->exportCaption($this->benefBolsaCategoria);
                    $doc->exportCaption($this->benefBolsaNivel);
                    $doc->exportCaption($this->benefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplementoMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->benefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->benefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->nomeOrient);
                    $doc->exportCaption($this->sexoOrient);
                    $doc->exportCaption($this->institN1VinculOrient);
                    $doc->exportCaption($this->institN2VinculOrient);
                    $doc->exportCaption($this->institN3VinculOrient);
                    $doc->exportCaption($this->benefViagemBrasilOuExt);
                    $doc->exportCaption($this->localizBrasilInstitVinculOrient);
                    $doc->exportCaption($this->localizExtInstitVinculOrient);
                    $doc->exportCaption($this->benefViagemOrigemBrasilUF);
                    $doc->exportCaption($this->benefViagemOrigemBrasilCidade);
                    $doc->exportCaption($this->benefViagemOrigemExtPais);
                    $doc->exportCaption($this->benefViagemOrigemExtCidade);
                    $doc->exportCaption($this->benefViagemDestinoBrasilOuExt);
                    $doc->exportCaption($this->benefViagemDestinoBrasilUF);
                    $doc->exportCaption($this->benefViagemDestinoBrasilCidade);
                    $doc->exportCaption($this->benefViagemDestinoExtPais);
                    $doc->exportCaption($this->benefViagemDestinoExtCidade);
                    $doc->exportCaption($this->benefViagemTipoTrecho);
                    $doc->exportCaption($this->benefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->institN1Visitada);
                    $doc->exportCaption($this->institN2Visitada);
                    $doc->exportCaption($this->institN3Visitada);
                    $doc->exportCaption($this->institVisitadaBrasilOuExt);
                    $doc->exportCaption($this->institVisitadaBrasilCidade);
                    $doc->exportCaption($this->institVisitadaBrasilUF);
                    $doc->exportCaption($this->institVisitadaExtPais);
                    $doc->exportCaption($this->institVisitadaExtCidade);
                    $doc->exportCaption($this->institN1Ministrante);
                    $doc->exportCaption($this->institN2Ministrante);
                    $doc->exportCaption($this->institN3Ministrante);
                    $doc->exportCaption($this->institMinistranteBrasilOuExt);
                    $doc->exportCaption($this->institMinistranteBrasilUF);
                    $doc->exportCaption($this->institMinistranteBrasilCidade);
                    $doc->exportCaption($this->institMinistranteExtPais);
                    $doc->exportCaption($this->institMinistranteExtCidade);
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
                        $doc->exportField($this->idGeral);
                        $doc->exportField($this->ano);
                        $doc->exportField($this->seqAno);
                        $doc->exportField($this->observbenef);
                        $doc->exportField($this->numeroAta);
                        $doc->exportField($this->dataAta);
                        $doc->exportField($this->paginaProcesso);
                        $doc->exportField($this->numeroProcesso);
                        $doc->exportField($this->processoPai);
                        $doc->exportField($this->comissao);
                        $doc->exportField($this->setor);
                        $doc->exportField($this->nomeBenefPF);
                        $doc->exportField($this->sexoBenefPF);
                        $doc->exportField($this->institN1VinculPF);
                        $doc->exportField($this->institN2VinculPF);
                        $doc->exportField($this->institN3VinculPF);
                        $doc->exportField($this->localizBrasilInstitVinculPF);
                        $doc->exportField($this->localizExtInstitVinculPF);
                        $doc->exportField($this->institN1BenefPJ);
                        $doc->exportField($this->institN2BenefPJ);
                        $doc->exportField($this->institN3BenefPJ);
                        $doc->exportField($this->localizBrasilInstitBenefPJ);
                        $doc->exportField($this->localizExtInstitBenefPJ);
                        $doc->exportField($this->nomeSolic);
                        $doc->exportField($this->sexoSolic);
                        $doc->exportField($this->institN1VinculSolic);
                        $doc->exportField($this->institN2VinculSolic);
                        $doc->exportField($this->institN3VinculSolic);
                        $doc->exportField($this->localizBrasilInstitVinculSolic);
                        $doc->exportField($this->localizExtInstitVinculSolic);
                        $doc->exportField($this->benefDeliberacaoTipo);
                        $doc->exportField($this->benefDeliberacaoDescricao);
                        $doc->exportField($this->benefTipo);
                        $doc->exportField($this->benefBolsaCategoria);
                        $doc->exportField($this->benefBolsaNivel);
                        $doc->exportField($this->benefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplementoMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->benefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->benefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->nomeOrient);
                        $doc->exportField($this->sexoOrient);
                        $doc->exportField($this->institN1VinculOrient);
                        $doc->exportField($this->institN2VinculOrient);
                        $doc->exportField($this->institN3VinculOrient);
                        $doc->exportField($this->benefViagemBrasilOuExt);
                        $doc->exportField($this->localizBrasilInstitVinculOrient);
                        $doc->exportField($this->localizExtInstitVinculOrient);
                        $doc->exportField($this->benefViagemOrigemBrasilUF);
                        $doc->exportField($this->benefViagemOrigemBrasilCidade);
                        $doc->exportField($this->benefViagemOrigemExtPais);
                        $doc->exportField($this->benefViagemOrigemExtCidade);
                        $doc->exportField($this->benefViagemDestinoBrasilOuExt);
                        $doc->exportField($this->benefViagemDestinoBrasilUF);
                        $doc->exportField($this->benefViagemDestinoBrasilCidade);
                        $doc->exportField($this->benefViagemDestinoExtPais);
                        $doc->exportField($this->benefViagemDestinoExtCidade);
                        $doc->exportField($this->benefViagemTipoTrecho);
                        $doc->exportField($this->benefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->institN1Visitada);
                        $doc->exportField($this->institN2Visitada);
                        $doc->exportField($this->institN3Visitada);
                        $doc->exportField($this->institVisitadaBrasilOuExt);
                        $doc->exportField($this->institVisitadaBrasilCidade);
                        $doc->exportField($this->institVisitadaBrasilUF);
                        $doc->exportField($this->institVisitadaExtPais);
                        $doc->exportField($this->institVisitadaExtCidade);
                        $doc->exportField($this->institN1Ministrante);
                        $doc->exportField($this->institN2Ministrante);
                        $doc->exportField($this->institN3Ministrante);
                        $doc->exportField($this->institMinistranteBrasilOuExt);
                        $doc->exportField($this->institMinistranteBrasilUF);
                        $doc->exportField($this->institMinistranteBrasilCidade);
                        $doc->exportField($this->institMinistranteExtPais);
                        $doc->exportField($this->institMinistranteExtCidade);
                    } else {
                        $doc->exportField($this->idGeral);
                        $doc->exportField($this->ano);
                        $doc->exportField($this->seqAno);
                        $doc->exportField($this->numeroAta);
                        $doc->exportField($this->dataAta);
                        $doc->exportField($this->paginaProcesso);
                        $doc->exportField($this->numeroProcesso);
                        $doc->exportField($this->processoPai);
                        $doc->exportField($this->comissao);
                        $doc->exportField($this->setor);
                        $doc->exportField($this->nomeBenefPF);
                        $doc->exportField($this->sexoBenefPF);
                        $doc->exportField($this->institN1VinculPF);
                        $doc->exportField($this->institN2VinculPF);
                        $doc->exportField($this->institN3VinculPF);
                        $doc->exportField($this->localizBrasilInstitVinculPF);
                        $doc->exportField($this->localizExtInstitVinculPF);
                        $doc->exportField($this->institN1BenefPJ);
                        $doc->exportField($this->institN2BenefPJ);
                        $doc->exportField($this->institN3BenefPJ);
                        $doc->exportField($this->localizBrasilInstitBenefPJ);
                        $doc->exportField($this->localizExtInstitBenefPJ);
                        $doc->exportField($this->nomeSolic);
                        $doc->exportField($this->sexoSolic);
                        $doc->exportField($this->institN1VinculSolic);
                        $doc->exportField($this->institN2VinculSolic);
                        $doc->exportField($this->institN3VinculSolic);
                        $doc->exportField($this->localizBrasilInstitVinculSolic);
                        $doc->exportField($this->localizExtInstitVinculSolic);
                        $doc->exportField($this->benefDeliberacaoTipo);
                        $doc->exportField($this->benefTipo);
                        $doc->exportField($this->benefBolsaCategoria);
                        $doc->exportField($this->benefBolsaNivel);
                        $doc->exportField($this->benefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplementoMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->benefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->benefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->nomeOrient);
                        $doc->exportField($this->sexoOrient);
                        $doc->exportField($this->institN1VinculOrient);
                        $doc->exportField($this->institN2VinculOrient);
                        $doc->exportField($this->institN3VinculOrient);
                        $doc->exportField($this->benefViagemBrasilOuExt);
                        $doc->exportField($this->localizBrasilInstitVinculOrient);
                        $doc->exportField($this->localizExtInstitVinculOrient);
                        $doc->exportField($this->benefViagemOrigemBrasilUF);
                        $doc->exportField($this->benefViagemOrigemBrasilCidade);
                        $doc->exportField($this->benefViagemOrigemExtPais);
                        $doc->exportField($this->benefViagemOrigemExtCidade);
                        $doc->exportField($this->benefViagemDestinoBrasilOuExt);
                        $doc->exportField($this->benefViagemDestinoBrasilUF);
                        $doc->exportField($this->benefViagemDestinoBrasilCidade);
                        $doc->exportField($this->benefViagemDestinoExtPais);
                        $doc->exportField($this->benefViagemDestinoExtCidade);
                        $doc->exportField($this->benefViagemTipoTrecho);
                        $doc->exportField($this->benefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->institN1Visitada);
                        $doc->exportField($this->institN2Visitada);
                        $doc->exportField($this->institN3Visitada);
                        $doc->exportField($this->institVisitadaBrasilOuExt);
                        $doc->exportField($this->institVisitadaBrasilCidade);
                        $doc->exportField($this->institVisitadaBrasilUF);
                        $doc->exportField($this->institVisitadaExtPais);
                        $doc->exportField($this->institVisitadaExtCidade);
                        $doc->exportField($this->institN1Ministrante);
                        $doc->exportField($this->institN2Ministrante);
                        $doc->exportField($this->institN3Ministrante);
                        $doc->exportField($this->institMinistranteBrasilOuExt);
                        $doc->exportField($this->institMinistranteBrasilUF);
                        $doc->exportField($this->institMinistranteBrasilCidade);
                        $doc->exportField($this->institMinistranteExtPais);
                        $doc->exportField($this->institMinistranteExtCidade);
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
        $table = 'p_ex_planilha';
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
        $table = 'p_ex_planilha';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idGeral'];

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
        $table = 'p_ex_planilha';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rsold['idGeral'];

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
        $table = 'p_ex_planilha';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idGeral'];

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
      		//pagina do processos
    		$ano=$this->ano->CurrentValue;
    		$pag=$this->paginaProcesso->CurrentValue;
    		$link="http://zenith.mast.br/MAST_DOC/TEXTUAL/CNPq.T.1.2.002/CNPq.T.1.2.002_" . $ano . ".pdf#page=" . $pag;
    		$link = "<a target='_blank' href='" . $link . "'>Texto da ata</a>";
    		$this->paginaProcesso->ViewValue=$link . " na pág. " . $this->paginaProcesso->CurrentValue;
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
