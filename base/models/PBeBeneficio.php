<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_be_beneficio
 */
class PBeBeneficio extends DbTable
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
    public $IDnumeroAta;
    public $pagProcesso;
    public $IDnumeroProcesso;
    public $IDnumeroProcessoPai;
    public $IDcomissao;
    public $IDsetor;
    public $IDnomeBenefPF;
    public $IDinstit_VinculPF;
    public $IDlocaliz_InstitVinculPF;
    public $IDinstit_BenefPJ;
    public $IDlocaliz_Instit_BenefPJ;
    public $IDnomeSolic;
    public $IDinstit_VinculSolic;
    public $IDlocaliz_InstitVinculSolic;
    public $IDbenefDeliberacaoTipo;
    public $benefDeliberacaoDescricao;
    public $IDbenefTipo;
    public $infoComplementar;
    public $provenienciaAta;
    public $IDbenefBolsaCategoria;
    public $IDbenefBolsaNivel;
    public $IDbenefAuxilioCategoria;
    public $benefAuxilioNomeEvento;
    public $benefQuantidade;
    public $benefValorMensal;
    public $benefComplMensal;
    public $benefDuracao;
    public $IDbenefBolsaMoeda;
    public $benefBolsaMontante;
    public $IDbenefAuxilioMoeda;
    public $benefAuxilioMontante;
    public $IDnomeOrient;
    public $IDinstit_VinculOrient;
    public $IDlocaliz_InstitVinculOrient;
    public $IDbenefViagemOrigem;
    public $IDbenefViagemDestino;
    public $IDbenefViagemTipoTrecho;
    public $IDbenefViagemPassagemMoeda;
    public $benefViagemPassagemValor;
    public $IDinstit_Visitada;
    public $IDinstitVisitada_local;
    public $IDinstit_Ministrante;
    public $IDinstitMinistrante_local;

    // Anexos PDF enviados junto com o cadastro
    public $AnexosPdfPendentes = [];
    public $AnexoPdfErro = "";
    public $AnexoPdfVinculo = "processo";

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_be_beneficio';
        $this->TableName = 'p_be_beneficio';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_be_beneficio`";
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
            'p_be_beneficio',
            'p_be_beneficio',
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
            'p_be_beneficio',
            'p_be_beneficio',
            'x_ano',
            'ano',
            '`ano`',
            '`ano`',
            3,
            11,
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
        $this->ano->Nullable = false; // NOT NULL field
        $this->ano->Required = true; // Required field
        $this->ano->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['ano'] = &$this->ano;

        // seqAno
        $this->seqAno = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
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
        $this->seqAno->Nullable = false; // NOT NULL field
        $this->seqAno->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->seqAno->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['seqAno'] = &$this->seqAno;

        // IDnumeroAta
        $this->IDnumeroAta = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnumeroAta',
            'IDnumeroAta',
            '`IDnumeroAta`',
            '`IDnumeroAta`',
            3,
            11,
            -1,
            false,
            '`IDnumeroAta`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDnumeroAta->InputTextType = "text";
        $this->IDnumeroAta->Nullable = false; // NOT NULL field
        $this->IDnumeroAta->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDnumeroAta->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDnumeroAta->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDnumeroAta->Lookup = new Lookup('IDnumeroAta', 'p_be_ata', false, 'IDnumeroAta', ["numeroAta","dtAta","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`numeroAta`, ''),'" . ValueSeparator(1, $this->IDnumeroAta) . "',COALESCE(" . CastDateFieldForLike("`dtAta`", 0, "DB") . ",''))");
        $this->IDnumeroAta->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnumeroAta'] = &$this->IDnumeroAta;

        // pagProcesso
        $this->pagProcesso = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_pagProcesso',
            'pagProcesso',
            '`pagProcesso`',
            '`pagProcesso`',
            3,
            11,
            -1,
            false,
            '`pagProcesso`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->pagProcesso->InputTextType = "text";
        $this->pagProcesso->Nullable = false; // NOT NULL field
        $this->pagProcesso->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->pagProcesso->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['pagProcesso'] = &$this->pagProcesso;

        // IDnumeroProcesso
        $this->IDnumeroProcesso = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnumeroProcesso',
            'IDnumeroProcesso',
            '`IDnumeroProcesso`',
            '`IDnumeroProcesso`',
            3,
            11,
            -1,
            false,
            '`IDnumeroProcesso`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDnumeroProcesso->InputTextType = "text";
        $this->IDnumeroProcesso->Nullable = false; // NOT NULL field
        $this->IDnumeroProcesso->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDnumeroProcesso->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDnumeroProcesso->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDnumeroProcesso->Lookup = new Lookup('IDnumeroProcesso', 'p_be_processo', false, 'IDnumeroProcesso', ["numeroProcesso","","",""], [], [], [], [], [], [], '', '', "`numeroProcesso`");
        $this->IDnumeroProcesso->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnumeroProcesso'] = &$this->IDnumeroProcesso;

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnumeroProcessoPai',
            'IDnumeroProcessoPai',
            '`IDnumeroProcessoPai`',
            '`IDnumeroProcessoPai`',
            3,
            11,
            -1,
            false,
            '`IDnumeroProcessoPai`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDnumeroProcessoPai->InputTextType = "text";
        $this->IDnumeroProcessoPai->Nullable = false; // NOT NULL field
        $this->IDnumeroProcessoPai->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDnumeroProcessoPai->UsePleaseSelect = true; // Opcao vazia; rowInserting/rowUpdating grava 0
        $this->IDnumeroProcessoPai->Lookup = new Lookup('IDnumeroProcessoPai', 'p_be_processo', false, 'IDnumeroProcesso', ["numeroProcesso","","",""], [], [], [], [], [], [], '', '', "`numeroProcesso`");
        $this->IDnumeroProcessoPai->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnumeroProcessoPai'] = &$this->IDnumeroProcessoPai;

        // IDcomissao
        $this->IDcomissao = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDcomissao',
            'IDcomissao',
            '`IDcomissao`',
            '`IDcomissao`',
            3,
            11,
            -1,
            false,
            '`IDcomissao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDcomissao->InputTextType = "text";
        $this->IDcomissao->Nullable = false; // NOT NULL field
        $this->IDcomissao->Required = true; // Required field
        $this->IDcomissao->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDcomissao->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDcomissao->Lookup = new Lookup('IDcomissao', 'p_be_comissao_padrao', false, 'idComissaoPadrao', ["comissaoPadrao","","",""], [], [], [], [], [], [], '`comissaoPadrao`', '', "`comissaoPadrao`");
        $this->IDcomissao->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDcomissao'] = &$this->IDcomissao;

        // IDsetor
        $this->IDsetor = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDsetor',
            'IDsetor',
            '`IDsetor`',
            '`IDsetor`',
            3,
            11,
            -1,
            false,
            '`IDsetor`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->IDsetor->InputTextType = "text";
        $this->IDsetor->Nullable = false; // NOT NULL field
        $this->IDsetor->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDsetor->Sortable = false; // Allow sort
        $this->IDsetor->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDsetor'] = &$this->IDsetor;

        // IDnomeBenefPF
        $this->IDnomeBenefPF = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnomeBenefPF',
            'IDnomeBenefPF',
            '`IDnomeBenefPF`',
            '`IDnomeBenefPF`',
            3,
            11,
            -1,
            false,
            '`IDnomeBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->IDnomeBenefPF->InputTextType = "text";
        $this->IDnomeBenefPF->Nullable = false; // NOT NULL field
        $this->IDnomeBenefPF->Required = true; // Required field
        $this->IDnomeBenefPF->Lookup = new Lookup('IDnomeBenefPF', 'p_pe_pessoa', false, 'idPessoa', ["nmPessoa","","",""], [], [], [], [], [], [], '', '', "`nmPessoa`");
        $this->IDnomeBenefPF->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnomeBenefPF'] = &$this->IDnomeBenefPF;

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_VinculPF',
            'IDinstit_VinculPF',
            '`IDinstit_VinculPF`',
            '`IDinstit_VinculPF`',
            3,
            11,
            -1,
            false,
            '`IDinstit_VinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->IDinstit_VinculPF->InputTextType = "text";
        $this->IDinstit_VinculPF->Nullable = false; // NOT NULL field
        $this->IDinstit_VinculPF->Required = true; // Required field
        $this->IDinstit_VinculPF->Lookup = new Lookup('IDinstit_VinculPF', 'p_v_in_instituicao_concat', false, 'idInstit', ["nmInstit_concat","","",""], [], [], [], [], [], [], '', '', "`nmInstit_concat`");
        $this->IDinstit_VinculPF->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_VinculPF'] = &$this->IDinstit_VinculPF;

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDlocaliz_InstitVinculPF',
            'IDlocaliz_InstitVinculPF',
            '`IDlocaliz_InstitVinculPF`',
            '`IDlocaliz_InstitVinculPF`',
            3,
            11,
            -1,
            false,
            '`IDlocaliz_InstitVinculPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDlocaliz_InstitVinculPF->InputTextType = "text";
        $this->IDlocaliz_InstitVinculPF->Nullable = false; // NOT NULL field
        $this->IDlocaliz_InstitVinculPF->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDlocaliz_InstitVinculPF->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDlocaliz_InstitVinculPF->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDlocaliz_InstitVinculPF->Lookup = new Lookup('IDlocaliz_InstitVinculPF', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDlocaliz_InstitVinculPF) . "',COALESCE(`onde`,''))");
        $this->IDlocaliz_InstitVinculPF->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDlocaliz_InstitVinculPF'] = &$this->IDlocaliz_InstitVinculPF;

        // IDinstit_BenefPJ
        $this->IDinstit_BenefPJ = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_BenefPJ',
            'IDinstit_BenefPJ',
            '`IDinstit_BenefPJ`',
            '`IDinstit_BenefPJ`',
            3,
            11,
            -1,
            false,
            '`IDinstit_BenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstit_BenefPJ->InputTextType = "text";
        $this->IDinstit_BenefPJ->Nullable = false; // NOT NULL field
        $this->IDinstit_BenefPJ->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstit_BenefPJ->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstit_BenefPJ->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstit_BenefPJ->Lookup = new Lookup('IDinstit_BenefPJ', 'p_v_in_instituicao_concat', false, 'idInstit', ["nmInstit_concat","","",""], [], [], [], [], [], [], '', '', "`nmInstit_concat`");
        $this->IDinstit_BenefPJ->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_BenefPJ'] = &$this->IDinstit_BenefPJ;

        // IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDlocaliz_Instit_BenefPJ',
            'IDlocaliz_Instit_BenefPJ',
            '`IDlocaliz_Instit_BenefPJ`',
            '`IDlocaliz_Instit_BenefPJ`',
            3,
            11,
            -1,
            false,
            '`IDlocaliz_Instit_BenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDlocaliz_Instit_BenefPJ->InputTextType = "text";
        $this->IDlocaliz_Instit_BenefPJ->Nullable = false; // NOT NULL field
        $this->IDlocaliz_Instit_BenefPJ->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDlocaliz_Instit_BenefPJ->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDlocaliz_Instit_BenefPJ->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDlocaliz_Instit_BenefPJ->Lookup = new Lookup('IDlocaliz_Instit_BenefPJ', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDlocaliz_Instit_BenefPJ) . "',COALESCE(`onde`,''))");
        $this->IDlocaliz_Instit_BenefPJ->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDlocaliz_Instit_BenefPJ'] = &$this->IDlocaliz_Instit_BenefPJ;

        // IDnomeSolic
        $this->IDnomeSolic = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnomeSolic',
            'IDnomeSolic',
            '`IDnomeSolic`',
            '`IDnomeSolic`',
            3,
            11,
            -1,
            false,
            '`IDnomeSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->IDnomeSolic->InputTextType = "text";
        $this->IDnomeSolic->Nullable = false; // NOT NULL field
        $this->IDnomeSolic->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDnomeSolic->Lookup = new Lookup('IDnomeSolic', 'p_pe_pessoa', false, 'idPessoa', ["nmPessoa","","",""], [], [], [], [], [], [], '', '', "`nmPessoa`");
        $this->IDnomeSolic->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnomeSolic'] = &$this->IDnomeSolic;

        // IDinstit_VinculSolic
        $this->IDinstit_VinculSolic = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_VinculSolic',
            'IDinstit_VinculSolic',
            '`IDinstit_VinculSolic`',
            '`IDinstit_VinculSolic`',
            3,
            11,
            -1,
            false,
            '`IDinstit_VinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstit_VinculSolic->InputTextType = "text";
        $this->IDinstit_VinculSolic->Nullable = false; // NOT NULL field
        $this->IDinstit_VinculSolic->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstit_VinculSolic->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstit_VinculSolic->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstit_VinculSolic->Lookup = new Lookup('IDinstit_VinculSolic', 'p_v_in_instituicao_concat', false, 'idInstit', ["nmInstit_concat","","",""], [], [], [], [], [], [], '', '', "`nmInstit_concat`");
        $this->IDinstit_VinculSolic->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_VinculSolic'] = &$this->IDinstit_VinculSolic;

        // IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDlocaliz_InstitVinculSolic',
            'IDlocaliz_InstitVinculSolic',
            '`IDlocaliz_InstitVinculSolic`',
            '`IDlocaliz_InstitVinculSolic`',
            3,
            11,
            -1,
            false,
            '`IDlocaliz_InstitVinculSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDlocaliz_InstitVinculSolic->InputTextType = "text";
        $this->IDlocaliz_InstitVinculSolic->Nullable = false; // NOT NULL field
        $this->IDlocaliz_InstitVinculSolic->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDlocaliz_InstitVinculSolic->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDlocaliz_InstitVinculSolic->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDlocaliz_InstitVinculSolic->Lookup = new Lookup('IDlocaliz_InstitVinculSolic', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDlocaliz_InstitVinculSolic) . "',COALESCE(`onde`,''))");
        $this->IDlocaliz_InstitVinculSolic->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDlocaliz_InstitVinculSolic'] = &$this->IDlocaliz_InstitVinculSolic;

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefDeliberacaoTipo',
            'IDbenefDeliberacaoTipo',
            '`IDbenefDeliberacaoTipo`',
            '`IDbenefDeliberacaoTipo`',
            3,
            11,
            -1,
            false,
            '`IDbenefDeliberacaoTipo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefDeliberacaoTipo->InputTextType = "text";
        $this->IDbenefDeliberacaoTipo->Nullable = false; // NOT NULL field
        $this->IDbenefDeliberacaoTipo->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefDeliberacaoTipo->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefDeliberacaoTipo->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefDeliberacaoTipo->Lookup = new Lookup('IDbenefDeliberacaoTipo', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], [], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefDeliberacaoTipo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefDeliberacaoTipo'] = &$this->IDbenefDeliberacaoTipo;

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefDeliberacaoDescricao',
            'benefDeliberacaoDescricao',
            '`benefDeliberacaoDescricao`',
            '`benefDeliberacaoDescricao`',
            201,
            2000,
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
        $this->benefDeliberacaoDescricao->Nullable = false; // NOT NULL field
        $this->benefDeliberacaoDescricao->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->Fields['benefDeliberacaoDescricao'] = &$this->benefDeliberacaoDescricao;

        // IDbenefTipo
        $this->IDbenefTipo = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefTipo',
            'IDbenefTipo',
            '`IDbenefTipo`',
            '`IDbenefTipo`',
            3,
            11,
            -1,
            false,
            '`IDbenefTipo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefTipo->InputTextType = "text";
        $this->IDbenefTipo->Nullable = false; // NOT NULL field
        $this->IDbenefTipo->Required = true; // Required field
        $this->IDbenefTipo->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefTipo->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefTipo->Lookup = new Lookup('IDbenefTipo', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], ["x_IDbenefBolsaCategoria","x_IDbenefAuxilioCategoria"], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefTipo->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefTipo'] = &$this->IDbenefTipo;

        // infoComplementar
        $this->infoComplementar = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_infoComplementar',
            'infoComplementar',
            '`infoComplementar`',
            '`infoComplementar`',
            201,
            65535,
            -1,
            false,
            '`infoComplementar`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->infoComplementar->InputTextType = "text";
        $this->infoComplementar->Nullable = true; // Allow null value
        $this->infoComplementar->Required = false; // Optional field
        $this->Fields['infoComplementar'] = &$this->infoComplementar;

        // provenienciaAta
        $this->provenienciaAta = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_provenienciaAta',
            'provenienciaAta',
            '`provenienciaAta`',
            '`provenienciaAta`',
            200,
            255,
            -1,
            false,
            '`provenienciaAta`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->provenienciaAta->InputTextType = "text";
        $this->provenienciaAta->Nullable = true; // Allow null value
        $this->provenienciaAta->Required = false; // Optional field
        $this->Fields['provenienciaAta'] = &$this->provenienciaAta;

        // IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefBolsaCategoria',
            'IDbenefBolsaCategoria',
            '`IDbenefBolsaCategoria`',
            '`IDbenefBolsaCategoria`',
            3,
            11,
            -1,
            false,
            '`IDbenefBolsaCategoria`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefBolsaCategoria->InputTextType = "text";
        $this->IDbenefBolsaCategoria->Nullable = false; // NOT NULL field
        $this->IDbenefBolsaCategoria->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefBolsaCategoria->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefBolsaCategoria->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefBolsaCategoria->Lookup = new Lookup('IDbenefBolsaCategoria', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], ["x_IDbenefTipo"], ["x_IDbenefBolsaNivel"], ["idSuperior"], ["x_idSuperior"], [], [], '', '', "`vlAtributo`");
        $this->IDbenefBolsaCategoria->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefBolsaCategoria'] = &$this->IDbenefBolsaCategoria;

        // IDbenefBolsaNivel
        $this->IDbenefBolsaNivel = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefBolsaNivel',
            'IDbenefBolsaNivel',
            '`IDbenefBolsaNivel`',
            '`IDbenefBolsaNivel`',
            3,
            11,
            -1,
            false,
            '`IDbenefBolsaNivel`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefBolsaNivel->InputTextType = "text";
        $this->IDbenefBolsaNivel->Nullable = false; // NOT NULL field
        $this->IDbenefBolsaNivel->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefBolsaNivel->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefBolsaNivel->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefBolsaNivel->Lookup = new Lookup('IDbenefBolsaNivel', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], ["x_IDbenefBolsaCategoria"], [], ["idSuperior"], ["x_idSuperior"], [], [], '', '', "`vlAtributo`");
        $this->IDbenefBolsaNivel->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefBolsaNivel'] = &$this->IDbenefBolsaNivel;

        // IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefAuxilioCategoria',
            'IDbenefAuxilioCategoria',
            '`IDbenefAuxilioCategoria`',
            '`IDbenefAuxilioCategoria`',
            3,
            11,
            -1,
            false,
            '`IDbenefAuxilioCategoria`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefAuxilioCategoria->InputTextType = "text";
        $this->IDbenefAuxilioCategoria->Nullable = false; // NOT NULL field
        $this->IDbenefAuxilioCategoria->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefAuxilioCategoria->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefAuxilioCategoria->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefAuxilioCategoria->Lookup = new Lookup('IDbenefAuxilioCategoria', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], ["x_IDbenefTipo"], [], ["idSuperior"], ["x_idSuperior"], [], [], '', '', "`vlAtributo`");
        $this->IDbenefAuxilioCategoria->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefAuxilioCategoria'] = &$this->IDbenefAuxilioCategoria;

        // benefAuxilioNomeEvento
        $this->benefAuxilioNomeEvento = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefAuxilioNomeEvento',
            'benefAuxilioNomeEvento',
            '`benefAuxilioNomeEvento`',
            '`benefAuxilioNomeEvento`',
            200,
            200,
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
        $this->benefAuxilioNomeEvento->Nullable = false; // NOT NULL field
        $this->benefAuxilioNomeEvento->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->Fields['benefAuxilioNomeEvento'] = &$this->benefAuxilioNomeEvento;

        // benefQuantidade
        $this->benefQuantidade = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefQuantidade',
            'benefQuantidade',
            '`benefQuantidade`',
            '`benefQuantidade`',
            3,
            11,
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
        $this->benefQuantidade->Nullable = false; // NOT NULL field
        $this->benefQuantidade->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefQuantidade->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['benefQuantidade'] = &$this->benefQuantidade;

        // benefValorMensal
        $this->benefValorMensal = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefValorMensal',
            'benefValorMensal',
            '`benefValorMensal`',
            '`benefValorMensal`',
            131,
            14,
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
        $this->benefValorMensal->Nullable = false; // NOT NULL field
        $this->benefValorMensal->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefValorMensal->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefValorMensal'] = &$this->benefValorMensal;

        // benefComplMensal
        $this->benefComplMensal = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefComplMensal',
            'benefComplMensal',
            '`benefComplMensal`',
            '`benefComplMensal`',
            131,
            14,
            -1,
            false,
            '`benefComplMensal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefComplMensal->InputTextType = "text";
        $this->benefComplMensal->Nullable = false; // NOT NULL field
        $this->benefComplMensal->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefComplMensal->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefComplMensal'] = &$this->benefComplMensal;

        // benefDuracao
        $this->benefDuracao = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefDuracao',
            'benefDuracao',
            '`benefDuracao`',
            '`benefDuracao`',
            3,
            11,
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
        $this->benefDuracao->Nullable = false; // NOT NULL field
        $this->benefDuracao->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefDuracao->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['benefDuracao'] = &$this->benefDuracao;

        // IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefBolsaMoeda',
            'IDbenefBolsaMoeda',
            '`IDbenefBolsaMoeda`',
            '`IDbenefBolsaMoeda`',
            3,
            11,
            -1,
            false,
            '`IDbenefBolsaMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefBolsaMoeda->InputTextType = "text";
        $this->IDbenefBolsaMoeda->Nullable = false; // NOT NULL field
        $this->IDbenefBolsaMoeda->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefBolsaMoeda->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefBolsaMoeda->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefBolsaMoeda->Lookup = new Lookup('IDbenefBolsaMoeda', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], [], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefBolsaMoeda->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefBolsaMoeda'] = &$this->IDbenefBolsaMoeda;

        // benefBolsaMontante
        $this->benefBolsaMontante = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefBolsaMontante',
            'benefBolsaMontante',
            '`benefBolsaMontante`',
            '`benefBolsaMontante`',
            131,
            14,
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
        $this->benefBolsaMontante->Nullable = false; // NOT NULL field
        $this->benefBolsaMontante->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefBolsaMontante->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefBolsaMontante'] = &$this->benefBolsaMontante;

        // IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefAuxilioMoeda',
            'IDbenefAuxilioMoeda',
            '`IDbenefAuxilioMoeda`',
            '`IDbenefAuxilioMoeda`',
            3,
            11,
            -1,
            false,
            '`IDbenefAuxilioMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefAuxilioMoeda->InputTextType = "text";
        $this->IDbenefAuxilioMoeda->Nullable = false; // NOT NULL field
        $this->IDbenefAuxilioMoeda->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefAuxilioMoeda->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefAuxilioMoeda->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefAuxilioMoeda->Lookup = new Lookup('IDbenefAuxilioMoeda', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], [], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefAuxilioMoeda->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefAuxilioMoeda'] = &$this->IDbenefAuxilioMoeda;

        // benefAuxilioMontante
        $this->benefAuxilioMontante = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefAuxilioMontante',
            'benefAuxilioMontante',
            '`benefAuxilioMontante`',
            '`benefAuxilioMontante`',
            131,
            14,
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
        $this->benefAuxilioMontante->Nullable = false; // NOT NULL field
        $this->benefAuxilioMontante->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefAuxilioMontante->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefAuxilioMontante'] = &$this->benefAuxilioMontante;

        // IDnomeOrient
        $this->IDnomeOrient = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDnomeOrient',
            'IDnomeOrient',
            '`IDnomeOrient`',
            '`IDnomeOrient`',
            3,
            11,
            -1,
            false,
            '`IDnomeOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->IDnomeOrient->InputTextType = "text";
        $this->IDnomeOrient->Nullable = false; // NOT NULL field
        $this->IDnomeOrient->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDnomeOrient->Lookup = new Lookup('IDnomeOrient', 'p_pe_pessoa', false, 'idPessoa', ["nmPessoa","","",""], [], [], [], [], [], [], '', '', "`nmPessoa`");
        $this->IDnomeOrient->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnomeOrient'] = &$this->IDnomeOrient;

        // IDinstit_VinculOrient
        $this->IDinstit_VinculOrient = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_VinculOrient',
            'IDinstit_VinculOrient',
            '`IDinstit_VinculOrient`',
            '`IDinstit_VinculOrient`',
            3,
            11,
            -1,
            false,
            '`IDinstit_VinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstit_VinculOrient->InputTextType = "text";
        $this->IDinstit_VinculOrient->Nullable = false; // NOT NULL field
        $this->IDinstit_VinculOrient->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstit_VinculOrient->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstit_VinculOrient->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstit_VinculOrient->Lookup = new Lookup('IDinstit_VinculOrient', 'p_v_in_instituicao_concat', false, 'idInstit', ["nmInstit_concat","","",""], [], [], [], [], [], [], '', '', "`nmInstit_concat`");
        $this->IDinstit_VinculOrient->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_VinculOrient'] = &$this->IDinstit_VinculOrient;

        // IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDlocaliz_InstitVinculOrient',
            'IDlocaliz_InstitVinculOrient',
            '`IDlocaliz_InstitVinculOrient`',
            '`IDlocaliz_InstitVinculOrient`',
            3,
            11,
            -1,
            false,
            '`IDlocaliz_InstitVinculOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDlocaliz_InstitVinculOrient->InputTextType = "text";
        $this->IDlocaliz_InstitVinculOrient->Nullable = false; // NOT NULL field
        $this->IDlocaliz_InstitVinculOrient->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDlocaliz_InstitVinculOrient->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDlocaliz_InstitVinculOrient->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDlocaliz_InstitVinculOrient->Lookup = new Lookup('IDlocaliz_InstitVinculOrient', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDlocaliz_InstitVinculOrient) . "',COALESCE(`onde`,''))");
        $this->IDlocaliz_InstitVinculOrient->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDlocaliz_InstitVinculOrient'] = &$this->IDlocaliz_InstitVinculOrient;

        // IDbenefViagemOrigem
        $this->IDbenefViagemOrigem = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefViagemOrigem',
            'IDbenefViagemOrigem',
            '`IDbenefViagemOrigem`',
            '`IDbenefViagemOrigem`',
            3,
            11,
            -1,
            false,
            '`IDbenefViagemOrigem`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefViagemOrigem->InputTextType = "text";
        $this->IDbenefViagemOrigem->Nullable = false; // NOT NULL field
        $this->IDbenefViagemOrigem->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefViagemOrigem->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefViagemOrigem->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefViagemOrigem->Lookup = new Lookup('IDbenefViagemOrigem', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDbenefViagemOrigem) . "',COALESCE(`onde`,''))");
        $this->IDbenefViagemOrigem->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefViagemOrigem'] = &$this->IDbenefViagemOrigem;

        // IDbenefViagemDestino
        $this->IDbenefViagemDestino = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefViagemDestino',
            'IDbenefViagemDestino',
            '`IDbenefViagemDestino`',
            '`IDbenefViagemDestino`',
            3,
            11,
            -1,
            false,
            '`IDbenefViagemDestino`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefViagemDestino->InputTextType = "text";
        $this->IDbenefViagemDestino->Nullable = false; // NOT NULL field
        $this->IDbenefViagemDestino->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefViagemDestino->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefViagemDestino->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefViagemDestino->Lookup = new Lookup('IDbenefViagemDestino', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDbenefViagemDestino) . "',COALESCE(`onde`,''))");
        $this->IDbenefViagemDestino->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefViagemDestino'] = &$this->IDbenefViagemDestino;

        // IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefViagemTipoTrecho',
            'IDbenefViagemTipoTrecho',
            '`IDbenefViagemTipoTrecho`',
            '`IDbenefViagemTipoTrecho`',
            3,
            11,
            -1,
            false,
            '`IDbenefViagemTipoTrecho`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefViagemTipoTrecho->InputTextType = "text";
        $this->IDbenefViagemTipoTrecho->Nullable = false; // NOT NULL field
        $this->IDbenefViagemTipoTrecho->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefViagemTipoTrecho->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDbenefViagemTipoTrecho->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDbenefViagemTipoTrecho->Lookup = new Lookup('IDbenefViagemTipoTrecho', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], [], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefViagemTipoTrecho->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefViagemTipoTrecho'] = &$this->IDbenefViagemTipoTrecho;

        // IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDbenefViagemPassagemMoeda',
            'IDbenefViagemPassagemMoeda',
            '`IDbenefViagemPassagemMoeda`',
            '`IDbenefViagemPassagemMoeda`',
            3,
            11,
            -1,
            false,
            '`IDbenefViagemPassagemMoeda`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDbenefViagemPassagemMoeda->InputTextType = "text";
        $this->IDbenefViagemPassagemMoeda->Nullable = false; // NOT NULL field
        $this->IDbenefViagemPassagemMoeda->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDbenefViagemPassagemMoeda->UsePleaseSelect = true; // Opcao vazia; rowInserting/rowUpdating grava 0
        $this->IDbenefViagemPassagemMoeda->Lookup = new Lookup('IDbenefViagemPassagemMoeda', 'p_at_atributo', false, 'idAtributo', ["vlAtributo","","",""], [], [], [], [], [], [], '', '', "`vlAtributo`");
        $this->IDbenefViagemPassagemMoeda->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDbenefViagemPassagemMoeda'] = &$this->IDbenefViagemPassagemMoeda;

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_benefViagemPassagemValor',
            'benefViagemPassagemValor',
            '`benefViagemPassagemValor`',
            '`benefViagemPassagemValor`',
            131,
            14,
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
        $this->benefViagemPassagemValor->Nullable = false; // NOT NULL field
        $this->benefViagemPassagemValor->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->benefViagemPassagemValor->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefViagemPassagemValor'] = &$this->benefViagemPassagemValor;

        // IDinstit_Visitada
        $this->IDinstit_Visitada = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_Visitada',
            'IDinstit_Visitada',
            '`IDinstit_Visitada`',
            '`IDinstit_Visitada`',
            3,
            11,
            -1,
            false,
            '`IDinstit_Visitada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstit_Visitada->InputTextType = "text";
        $this->IDinstit_Visitada->Nullable = false; // NOT NULL field
        $this->IDinstit_Visitada->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstit_Visitada->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstit_Visitada->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstit_Visitada->Lookup = new Lookup('IDinstit_Visitada', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDinstit_Visitada) . "',COALESCE(`onde`,''))");
        $this->IDinstit_Visitada->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_Visitada'] = &$this->IDinstit_Visitada;

        // IDinstitVisitada_local
        $this->IDinstitVisitada_local = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstitVisitada_local',
            'IDinstitVisitada_local',
            '`IDinstitVisitada_local`',
            '`IDinstitVisitada_local`',
            3,
            11,
            -1,
            false,
            '`IDinstitVisitada_local`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstitVisitada_local->InputTextType = "text";
        $this->IDinstitVisitada_local->Nullable = false; // NOT NULL field
        $this->IDinstitVisitada_local->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstitVisitada_local->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstitVisitada_local->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstitVisitada_local->Lookup = new Lookup('IDinstitVisitada_local', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDinstitVisitada_local) . "',COALESCE(`onde`,''))");
        $this->IDinstitVisitada_local->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstitVisitada_local'] = &$this->IDinstitVisitada_local;

        // IDinstit_Ministrante
        $this->IDinstit_Ministrante = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstit_Ministrante',
            'IDinstit_Ministrante',
            '`IDinstit_Ministrante`',
            '`IDinstit_Ministrante`',
            3,
            11,
            -1,
            false,
            '`IDinstit_Ministrante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstit_Ministrante->InputTextType = "text";
        $this->IDinstit_Ministrante->Nullable = false; // NOT NULL field
        $this->IDinstit_Ministrante->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstit_Ministrante->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstit_Ministrante->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstit_Ministrante->Lookup = new Lookup('IDinstit_Ministrante', 'p_v_in_instituicao_concat', false, 'idInstit', ["nmInstit_concat","","",""], [], [], [], [], [], [], '', '', "`nmInstit_concat`");
        $this->IDinstit_Ministrante->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstit_Ministrante'] = &$this->IDinstit_Ministrante;

        // IDinstitMinistrante_local
        $this->IDinstitMinistrante_local = new DbField(
            'p_be_beneficio',
            'p_be_beneficio',
            'x_IDinstitMinistrante_local',
            'IDinstitMinistrante_local',
            '`IDinstitMinistrante_local`',
            '`IDinstitMinistrante_local`',
            3,
            11,
            -1,
            false,
            '`IDinstitMinistrante_local`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'SELECT'
        );
        $this->IDinstitMinistrante_local->InputTextType = "text";
        $this->IDinstitMinistrante_local->Nullable = false; // NOT NULL field
        $this->IDinstitMinistrante_local->Required = false; // Optional field (NOT NULL no banco, usa DEFAULT)
        $this->IDinstitMinistrante_local->UsePleaseSelect = true; // Use PleaseSelect by default
        $this->IDinstitMinistrante_local->PleaseSelectText = $Language->phrase("PleaseSelect"); // "PleaseSelect" text
        $this->IDinstitMinistrante_local->Lookup = new Lookup('IDinstitMinistrante_local', 'p_v_be_local_concat', false, 'idLocal', ["nmLocal","onde","",""], [], [], [], [], [], [], '', '', "CONCAT(COALESCE(`nmLocal`, ''),'" . ValueSeparator(1, $this->IDinstitMinistrante_local) . "',COALESCE(`onde`,''))");
        $this->IDinstitMinistrante_local->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDinstitMinistrante_local'] = &$this->IDinstitMinistrante_local;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_be_beneficio`";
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
        $this->IDnumeroAta->DbValue = $row['IDnumeroAta'];
        $this->pagProcesso->DbValue = $row['pagProcesso'];
        $this->IDnumeroProcesso->DbValue = $row['IDnumeroProcesso'];
        $this->IDnumeroProcessoPai->DbValue = $row['IDnumeroProcessoPai'];
        $this->IDcomissao->DbValue = $row['IDcomissao'];
        $this->IDsetor->DbValue = $row['IDsetor'];
        $this->IDnomeBenefPF->DbValue = $row['IDnomeBenefPF'];
        $this->IDinstit_VinculPF->DbValue = $row['IDinstit_VinculPF'];
        $this->IDlocaliz_InstitVinculPF->DbValue = $row['IDlocaliz_InstitVinculPF'];
        $this->IDinstit_BenefPJ->DbValue = $row['IDinstit_BenefPJ'];
        $this->IDlocaliz_Instit_BenefPJ->DbValue = $row['IDlocaliz_Instit_BenefPJ'];
        $this->IDnomeSolic->DbValue = $row['IDnomeSolic'];
        $this->IDinstit_VinculSolic->DbValue = $row['IDinstit_VinculSolic'];
        $this->IDlocaliz_InstitVinculSolic->DbValue = $row['IDlocaliz_InstitVinculSolic'];
        $this->IDbenefDeliberacaoTipo->DbValue = $row['IDbenefDeliberacaoTipo'];
        $this->benefDeliberacaoDescricao->DbValue = $row['benefDeliberacaoDescricao'];
        $this->IDbenefTipo->DbValue = $row['IDbenefTipo'];
        $this->infoComplementar->DbValue = $row['infoComplementar'];
        $this->provenienciaAta->DbValue = $row['provenienciaAta'];
        $this->IDbenefBolsaCategoria->DbValue = $row['IDbenefBolsaCategoria'];
        $this->IDbenefBolsaNivel->DbValue = $row['IDbenefBolsaNivel'];
        $this->IDbenefAuxilioCategoria->DbValue = $row['IDbenefAuxilioCategoria'];
        $this->benefAuxilioNomeEvento->DbValue = $row['benefAuxilioNomeEvento'];
        $this->benefQuantidade->DbValue = $row['benefQuantidade'];
        $this->benefValorMensal->DbValue = $row['benefValorMensal'];
        $this->benefComplMensal->DbValue = $row['benefComplMensal'];
        $this->benefDuracao->DbValue = $row['benefDuracao'];
        $this->IDbenefBolsaMoeda->DbValue = $row['IDbenefBolsaMoeda'];
        $this->benefBolsaMontante->DbValue = $row['benefBolsaMontante'];
        $this->IDbenefAuxilioMoeda->DbValue = $row['IDbenefAuxilioMoeda'];
        $this->benefAuxilioMontante->DbValue = $row['benefAuxilioMontante'];
        $this->IDnomeOrient->DbValue = $row['IDnomeOrient'];
        $this->IDinstit_VinculOrient->DbValue = $row['IDinstit_VinculOrient'];
        $this->IDlocaliz_InstitVinculOrient->DbValue = $row['IDlocaliz_InstitVinculOrient'];
        $this->IDbenefViagemOrigem->DbValue = $row['IDbenefViagemOrigem'];
        $this->IDbenefViagemDestino->DbValue = $row['IDbenefViagemDestino'];
        $this->IDbenefViagemTipoTrecho->DbValue = $row['IDbenefViagemTipoTrecho'];
        $this->IDbenefViagemPassagemMoeda->DbValue = $row['IDbenefViagemPassagemMoeda'];
        $this->benefViagemPassagemValor->DbValue = $row['benefViagemPassagemValor'];
        $this->IDinstit_Visitada->DbValue = $row['IDinstit_Visitada'];
        $this->IDinstitVisitada_local->DbValue = $row['IDinstitVisitada_local'];
        $this->IDinstit_Ministrante->DbValue = $row['IDinstit_Ministrante'];
        $this->IDinstitMinistrante_local->DbValue = $row['IDinstitMinistrante_local'];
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
        return $_SESSION[$name] ?? GetUrl("pbebeneficiolist");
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
        if ($pageName == "pbebeneficioview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pbebeneficioedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pbebeneficioadd") {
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
                return "PBeBeneficioView";
            case Config("API_ADD_ACTION"):
                return "PBeBeneficioAdd";
            case Config("API_EDIT_ACTION"):
                return "PBeBeneficioEdit";
            case Config("API_DELETE_ACTION"):
                return "PBeBeneficioDelete";
            case Config("API_LIST_ACTION"):
                return "PBeBeneficioList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pbebeneficiolist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pbebeneficioview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pbebeneficioview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pbebeneficioadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pbebeneficioadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pbebeneficioedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pbebeneficioadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pbebeneficiodelete", $this->getUrlParm());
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

        // IDnumeroAta

        // pagProcesso

        // IDnumeroProcesso

        // IDnumeroProcessoPai

        // IDcomissao

        // IDsetor
        $this->IDsetor->CellCssStyle = "white-space: nowrap;";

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

        // IDbenefTipo

        // infoComplementar

        // provenienciaAta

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
                $filterWrk = "`idAtributo`" . SearchString("=", $curVal, DATATYPE_NUMBER, "");
                $lookupFilter = function() {
                    return "`nmAtributo`='moeda'";
                };
                $lookupFilter = $lookupFilter->bindTo($this);
                $sqlWrk = $this->IDnumeroProcesso->Lookup->getSql(false, $filterWrk, $lookupFilter, $this, true, true);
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
        $this->idGeral->TooltipValue = "";

        // ano
        $this->ano->LinkCustomAttributes = "";
        $this->ano->HrefValue = "";
        $this->ano->TooltipValue = "";

        // seqAno
        $this->seqAno->LinkCustomAttributes = "";
        $this->seqAno->HrefValue = "";
        $this->seqAno->TooltipValue = "";

        // IDnumeroAta
        $this->IDnumeroAta->LinkCustomAttributes = "";
        $this->IDnumeroAta->HrefValue = "";
        $this->IDnumeroAta->TooltipValue = "";

        // pagProcesso
        $this->pagProcesso->LinkCustomAttributes = "";
        $this->pagProcesso->HrefValue = "";
        $this->pagProcesso->TooltipValue = "";

        // IDnumeroProcesso
        $this->IDnumeroProcesso->LinkCustomAttributes = "";
        $this->IDnumeroProcesso->HrefValue = "";
        $this->IDnumeroProcesso->TooltipValue = "";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
        $this->IDnumeroProcessoPai->HrefValue = "";
        $this->IDnumeroProcessoPai->TooltipValue = "";

        // IDcomissao
        $this->IDcomissao->LinkCustomAttributes = "";
        $this->IDcomissao->HrefValue = "";
        $this->IDcomissao->TooltipValue = "";

        // IDsetor
        $this->IDsetor->LinkCustomAttributes = "";
        $this->IDsetor->HrefValue = "";
        $this->IDsetor->TooltipValue = "";

        // IDnomeBenefPF
        $this->IDnomeBenefPF->LinkCustomAttributes = "";
        $this->IDnomeBenefPF->HrefValue = "";
        $this->IDnomeBenefPF->TooltipValue = "";

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF->LinkCustomAttributes = "";
        $this->IDinstit_VinculPF->HrefValue = "";
        $this->IDinstit_VinculPF->TooltipValue = "";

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
        $this->IDbenefDeliberacaoTipo->TooltipValue = "";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
        $this->benefDeliberacaoDescricao->HrefValue = "";
        $this->benefDeliberacaoDescricao->TooltipValue = "";

        // infoComplementar
        $this->infoComplementar->LinkCustomAttributes = "";
        $this->infoComplementar->HrefValue = "";
        $this->infoComplementar->TooltipValue = "";

        // provenienciaAta
        $this->provenienciaAta->LinkCustomAttributes = "";
        $this->provenienciaAta->HrefValue = "";
        $this->provenienciaAta->TooltipValue = "";

        // IDbenefTipo
        $this->IDbenefTipo->LinkCustomAttributes = "";
        $this->IDbenefTipo->HrefValue = "";
        $this->IDbenefTipo->TooltipValue = "";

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
        $this->ano->EditValue = $this->ano->CurrentValue;
        if (strval($this->ano->EditValue) != "" && is_numeric($this->ano->EditValue)) {
            $this->ano->EditValue = FormatNumber($this->ano->EditValue, null);
        }

        // seqAno
        $this->seqAno->setupEditAttributes();
        $this->seqAno->EditCustomAttributes = "";
        $this->seqAno->EditValue = $this->seqAno->CurrentValue;
        if (strval($this->seqAno->EditValue) != "" && is_numeric($this->seqAno->EditValue)) {
            $this->seqAno->EditValue = FormatNumber($this->seqAno->EditValue, null);
        }

        // IDnumeroAta
        $this->IDnumeroAta->setupEditAttributes();
        $this->IDnumeroAta->EditCustomAttributes = "";

        // pagProcesso
        $this->pagProcesso->setupEditAttributes();
        $this->pagProcesso->EditCustomAttributes = "";
        $this->pagProcesso->EditValue = $this->pagProcesso->CurrentValue;
        if (strval($this->pagProcesso->EditValue) != "" && is_numeric($this->pagProcesso->EditValue)) {
            $this->pagProcesso->EditValue = FormatNumber($this->pagProcesso->EditValue, null);
        }

        // IDnumeroProcesso
        $this->IDnumeroProcesso->setupEditAttributes();
        $this->IDnumeroProcesso->EditCustomAttributes = "";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->setupEditAttributes();
        $this->IDnumeroProcessoPai->EditCustomAttributes = "";
        $this->IDnumeroProcessoPai->EditValue = $this->IDnumeroProcessoPai->CurrentValue;
        if (strval($this->IDnumeroProcessoPai->EditValue) != "" && is_numeric($this->IDnumeroProcessoPai->EditValue)) {
            $this->IDnumeroProcessoPai->EditValue = FormatNumber($this->IDnumeroProcessoPai->EditValue, null);
        }

        // IDcomissao
        $this->IDcomissao->setupEditAttributes();
        $this->IDcomissao->EditCustomAttributes = "";

        // IDsetor
        $this->IDsetor->setupEditAttributes();
        $this->IDsetor->EditCustomAttributes = "";
        $this->IDsetor->EditValue = $this->IDsetor->CurrentValue;
        if (strval($this->IDsetor->EditValue) != "" && is_numeric($this->IDsetor->EditValue)) {
            $this->IDsetor->EditValue = FormatNumber($this->IDsetor->EditValue, null);
        }

        // IDnomeBenefPF
        $this->IDnomeBenefPF->setupEditAttributes();
        $this->IDnomeBenefPF->EditCustomAttributes = "";
        $this->IDnomeBenefPF->EditValue = $this->IDnomeBenefPF->CurrentValue;

        // IDinstit_VinculPF
        $this->IDinstit_VinculPF->setupEditAttributes();
        $this->IDinstit_VinculPF->EditCustomAttributes = "";
        $this->IDinstit_VinculPF->EditValue = $this->IDinstit_VinculPF->CurrentValue;

        // IDlocaliz_InstitVinculPF
        $this->IDlocaliz_InstitVinculPF->setupEditAttributes();
        $this->IDlocaliz_InstitVinculPF->EditCustomAttributes = "";

        // IDinstit_BenefPJ
        $this->IDinstit_BenefPJ->setupEditAttributes();
        $this->IDinstit_BenefPJ->EditCustomAttributes = "";

        // IDlocaliz_Instit_BenefPJ
        $this->IDlocaliz_Instit_BenefPJ->setupEditAttributes();
        $this->IDlocaliz_Instit_BenefPJ->EditCustomAttributes = "";

        // IDnomeSolic
        $this->IDnomeSolic->setupEditAttributes();
        $this->IDnomeSolic->EditCustomAttributes = "";
        $this->IDnomeSolic->EditValue = $this->IDnomeSolic->CurrentValue;

        // IDinstit_VinculSolic
        $this->IDinstit_VinculSolic->setupEditAttributes();
        $this->IDinstit_VinculSolic->EditCustomAttributes = "";

        // IDlocaliz_InstitVinculSolic
        $this->IDlocaliz_InstitVinculSolic->setupEditAttributes();
        $this->IDlocaliz_InstitVinculSolic->EditCustomAttributes = "";

        // IDbenefDeliberacaoTipo
        $this->IDbenefDeliberacaoTipo->setupEditAttributes();
        $this->IDbenefDeliberacaoTipo->EditCustomAttributes = "";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->setupEditAttributes();
        $this->benefDeliberacaoDescricao->EditCustomAttributes = "";
        $this->benefDeliberacaoDescricao->EditValue = $this->benefDeliberacaoDescricao->CurrentValue;

        // infoComplementar
        $this->infoComplementar->setupEditAttributes();
        $this->infoComplementar->EditCustomAttributes = "";
        $this->infoComplementar->EditValue = $this->infoComplementar->CurrentValue;

        // provenienciaAta
        $this->provenienciaAta->setupEditAttributes();
        $this->provenienciaAta->EditCustomAttributes = "";
        $this->provenienciaAta->EditValue = $this->provenienciaAta->CurrentValue;

        // IDbenefTipo
        $this->IDbenefTipo->setupEditAttributes();
        $this->IDbenefTipo->EditCustomAttributes = "";

        // IDbenefBolsaCategoria
        $this->IDbenefBolsaCategoria->setupEditAttributes();
        $this->IDbenefBolsaCategoria->EditCustomAttributes = "";

        // IDbenefBolsaNivel
        $this->IDbenefBolsaNivel->setupEditAttributes();
        $this->IDbenefBolsaNivel->EditCustomAttributes = "";

        // IDbenefAuxilioCategoria
        $this->IDbenefAuxilioCategoria->setupEditAttributes();
        $this->IDbenefAuxilioCategoria->EditCustomAttributes = "";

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
        $this->benefQuantidade->EditValue = $this->benefQuantidade->CurrentValue;
        if (strval($this->benefQuantidade->EditValue) != "" && is_numeric($this->benefQuantidade->EditValue)) {
            $this->benefQuantidade->EditValue = FormatNumber($this->benefQuantidade->EditValue, null);
        }

        // benefValorMensal
        $this->benefValorMensal->setupEditAttributes();
        $this->benefValorMensal->EditCustomAttributes = "";
        $this->benefValorMensal->EditValue = $this->benefValorMensal->CurrentValue;
        if (strval($this->benefValorMensal->EditValue) != "" && is_numeric($this->benefValorMensal->EditValue)) {
            $this->benefValorMensal->EditValue = FormatNumber($this->benefValorMensal->EditValue, null);
        }

        // benefComplMensal
        $this->benefComplMensal->setupEditAttributes();
        $this->benefComplMensal->EditCustomAttributes = "";
        $this->benefComplMensal->EditValue = $this->benefComplMensal->CurrentValue;
        if (strval($this->benefComplMensal->EditValue) != "" && is_numeric($this->benefComplMensal->EditValue)) {
            $this->benefComplMensal->EditValue = FormatNumber($this->benefComplMensal->EditValue, null);
        }

        // benefDuracao
        $this->benefDuracao->setupEditAttributes();
        $this->benefDuracao->EditCustomAttributes = "";
        $this->benefDuracao->EditValue = $this->benefDuracao->CurrentValue;
        if (strval($this->benefDuracao->EditValue) != "" && is_numeric($this->benefDuracao->EditValue)) {
            $this->benefDuracao->EditValue = FormatNumber($this->benefDuracao->EditValue, null);
        }

        // IDbenefBolsaMoeda
        $this->IDbenefBolsaMoeda->setupEditAttributes();
        $this->IDbenefBolsaMoeda->EditCustomAttributes = "";

        // benefBolsaMontante
        $this->benefBolsaMontante->setupEditAttributes();
        $this->benefBolsaMontante->EditCustomAttributes = "";
        $this->benefBolsaMontante->EditValue = $this->benefBolsaMontante->CurrentValue;
        if (strval($this->benefBolsaMontante->EditValue) != "" && is_numeric($this->benefBolsaMontante->EditValue)) {
            $this->benefBolsaMontante->EditValue = FormatNumber($this->benefBolsaMontante->EditValue, null);
        }

        // IDbenefAuxilioMoeda
        $this->IDbenefAuxilioMoeda->setupEditAttributes();
        $this->IDbenefAuxilioMoeda->EditCustomAttributes = "";

        // benefAuxilioMontante
        $this->benefAuxilioMontante->setupEditAttributes();
        $this->benefAuxilioMontante->EditCustomAttributes = "";
        $this->benefAuxilioMontante->EditValue = $this->benefAuxilioMontante->CurrentValue;
        if (strval($this->benefAuxilioMontante->EditValue) != "" && is_numeric($this->benefAuxilioMontante->EditValue)) {
            $this->benefAuxilioMontante->EditValue = FormatNumber($this->benefAuxilioMontante->EditValue, null);
        }

        // IDnomeOrient
        $this->IDnomeOrient->setupEditAttributes();
        $this->IDnomeOrient->EditCustomAttributes = "";
        $this->IDnomeOrient->EditValue = $this->IDnomeOrient->CurrentValue;

        // IDinstit_VinculOrient
        $this->IDinstit_VinculOrient->setupEditAttributes();
        $this->IDinstit_VinculOrient->EditCustomAttributes = "";

        // IDlocaliz_InstitVinculOrient
        $this->IDlocaliz_InstitVinculOrient->setupEditAttributes();
        $this->IDlocaliz_InstitVinculOrient->EditCustomAttributes = "";

        // IDbenefViagemOrigem
        $this->IDbenefViagemOrigem->setupEditAttributes();
        $this->IDbenefViagemOrigem->EditCustomAttributes = "";

        // IDbenefViagemDestino
        $this->IDbenefViagemDestino->setupEditAttributes();
        $this->IDbenefViagemDestino->EditCustomAttributes = "";

        // IDbenefViagemTipoTrecho
        $this->IDbenefViagemTipoTrecho->setupEditAttributes();
        $this->IDbenefViagemTipoTrecho->EditCustomAttributes = "";

        // IDbenefViagemPassagemMoeda
        $this->IDbenefViagemPassagemMoeda->setupEditAttributes();
        $this->IDbenefViagemPassagemMoeda->EditCustomAttributes = "";
        $this->IDbenefViagemPassagemMoeda->EditValue = $this->IDbenefViagemPassagemMoeda->CurrentValue;
        if (strval($this->IDbenefViagemPassagemMoeda->EditValue) != "" && is_numeric($this->IDbenefViagemPassagemMoeda->EditValue)) {
            $this->IDbenefViagemPassagemMoeda->EditValue = FormatNumber($this->IDbenefViagemPassagemMoeda->EditValue, null);
        }

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->setupEditAttributes();
        $this->benefViagemPassagemValor->EditCustomAttributes = "";
        $this->benefViagemPassagemValor->EditValue = $this->benefViagemPassagemValor->CurrentValue;
        if (strval($this->benefViagemPassagemValor->EditValue) != "" && is_numeric($this->benefViagemPassagemValor->EditValue)) {
            $this->benefViagemPassagemValor->EditValue = FormatNumber($this->benefViagemPassagemValor->EditValue, null);
        }

        // IDinstit_Visitada
        $this->IDinstit_Visitada->setupEditAttributes();
        $this->IDinstit_Visitada->EditCustomAttributes = "";

        // IDinstitVisitada_local
        $this->IDinstitVisitada_local->setupEditAttributes();
        $this->IDinstitVisitada_local->EditCustomAttributes = "";

        // IDinstit_Ministrante
        $this->IDinstit_Ministrante->setupEditAttributes();
        $this->IDinstit_Ministrante->EditCustomAttributes = "";

        // IDinstitMinistrante_local
        $this->IDinstitMinistrante_local->setupEditAttributes();
        $this->IDinstitMinistrante_local->EditCustomAttributes = "";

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
                    $doc->exportCaption($this->IDnumeroAta);
                    $doc->exportCaption($this->pagProcesso);
                    $doc->exportCaption($this->IDnumeroProcesso);
                    $doc->exportCaption($this->IDnumeroProcessoPai);
                    $doc->exportCaption($this->IDcomissao);
                    $doc->exportCaption($this->IDnomeBenefPF);
                    $doc->exportCaption($this->IDinstit_VinculPF);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculPF);
                    $doc->exportCaption($this->IDinstit_BenefPJ);
                    $doc->exportCaption($this->IDlocaliz_Instit_BenefPJ);
                    $doc->exportCaption($this->IDnomeSolic);
                    $doc->exportCaption($this->IDinstit_VinculSolic);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculSolic);
                    $doc->exportCaption($this->IDbenefDeliberacaoTipo);
                    $doc->exportCaption($this->benefDeliberacaoDescricao);
                    $doc->exportCaption($this->infoComplementar);
                    $doc->exportCaption($this->provenienciaAta);
                    $doc->exportCaption($this->IDbenefTipo);
                    $doc->exportCaption($this->IDbenefBolsaCategoria);
                    $doc->exportCaption($this->IDbenefBolsaNivel);
                    $doc->exportCaption($this->IDbenefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->IDbenefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->IDbenefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->IDnomeOrient);
                    $doc->exportCaption($this->IDinstit_VinculOrient);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculOrient);
                    $doc->exportCaption($this->IDbenefViagemOrigem);
                    $doc->exportCaption($this->IDbenefViagemDestino);
                    $doc->exportCaption($this->IDbenefViagemTipoTrecho);
                    $doc->exportCaption($this->IDbenefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->IDinstit_Visitada);
                    $doc->exportCaption($this->IDinstitVisitada_local);
                    $doc->exportCaption($this->IDinstit_Ministrante);
                    $doc->exportCaption($this->IDinstitMinistrante_local);
                } else {
                    $doc->exportCaption($this->idGeral);
                    $doc->exportCaption($this->ano);
                    $doc->exportCaption($this->seqAno);
                    $doc->exportCaption($this->IDnumeroAta);
                    $doc->exportCaption($this->pagProcesso);
                    $doc->exportCaption($this->IDnumeroProcesso);
                    $doc->exportCaption($this->IDnumeroProcessoPai);
                    $doc->exportCaption($this->IDcomissao);
                    $doc->exportCaption($this->IDnomeBenefPF);
                    $doc->exportCaption($this->IDinstit_VinculPF);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculPF);
                    $doc->exportCaption($this->IDinstit_BenefPJ);
                    $doc->exportCaption($this->IDlocaliz_Instit_BenefPJ);
                    $doc->exportCaption($this->IDnomeSolic);
                    $doc->exportCaption($this->IDinstit_VinculSolic);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculSolic);
                    $doc->exportCaption($this->IDbenefDeliberacaoTipo);
                    $doc->exportCaption($this->IDbenefTipo);
                    $doc->exportCaption($this->IDbenefBolsaCategoria);
                    $doc->exportCaption($this->IDbenefBolsaNivel);
                    $doc->exportCaption($this->IDbenefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->IDbenefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->IDbenefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->IDnomeOrient);
                    $doc->exportCaption($this->IDinstit_VinculOrient);
                    $doc->exportCaption($this->IDlocaliz_InstitVinculOrient);
                    $doc->exportCaption($this->IDbenefViagemOrigem);
                    $doc->exportCaption($this->IDbenefViagemDestino);
                    $doc->exportCaption($this->IDbenefViagemTipoTrecho);
                    $doc->exportCaption($this->IDbenefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->IDinstit_Visitada);
                    $doc->exportCaption($this->IDinstitVisitada_local);
                    $doc->exportCaption($this->IDinstit_Ministrante);
                    $doc->exportCaption($this->IDinstitMinistrante_local);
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
                        $doc->exportField($this->IDnumeroAta);
                        $doc->exportField($this->pagProcesso);
                        $doc->exportField($this->IDnumeroProcesso);
                        $doc->exportField($this->IDnumeroProcessoPai);
                        $doc->exportField($this->IDcomissao);
                        $doc->exportField($this->IDnomeBenefPF);
                        $doc->exportField($this->IDinstit_VinculPF);
                        $doc->exportField($this->IDlocaliz_InstitVinculPF);
                        $doc->exportField($this->IDinstit_BenefPJ);
                        $doc->exportField($this->IDlocaliz_Instit_BenefPJ);
                        $doc->exportField($this->IDnomeSolic);
                        $doc->exportField($this->IDinstit_VinculSolic);
                        $doc->exportField($this->IDlocaliz_InstitVinculSolic);
                        $doc->exportField($this->IDbenefDeliberacaoTipo);
                        $doc->exportField($this->benefDeliberacaoDescricao);
                        $doc->exportField($this->infoComplementar);
                        $doc->exportField($this->provenienciaAta);
                        $doc->exportField($this->IDbenefTipo);
                        $doc->exportField($this->IDbenefBolsaCategoria);
                        $doc->exportField($this->IDbenefBolsaNivel);
                        $doc->exportField($this->IDbenefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->IDbenefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->IDbenefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->IDnomeOrient);
                        $doc->exportField($this->IDinstit_VinculOrient);
                        $doc->exportField($this->IDlocaliz_InstitVinculOrient);
                        $doc->exportField($this->IDbenefViagemOrigem);
                        $doc->exportField($this->IDbenefViagemDestino);
                        $doc->exportField($this->IDbenefViagemTipoTrecho);
                        $doc->exportField($this->IDbenefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->IDinstit_Visitada);
                        $doc->exportField($this->IDinstitVisitada_local);
                        $doc->exportField($this->IDinstit_Ministrante);
                        $doc->exportField($this->IDinstitMinistrante_local);
                    } else {
                        $doc->exportField($this->idGeral);
                        $doc->exportField($this->ano);
                        $doc->exportField($this->seqAno);
                        $doc->exportField($this->IDnumeroAta);
                        $doc->exportField($this->pagProcesso);
                        $doc->exportField($this->IDnumeroProcesso);
                        $doc->exportField($this->IDnumeroProcessoPai);
                        $doc->exportField($this->IDcomissao);
                        $doc->exportField($this->IDnomeBenefPF);
                        $doc->exportField($this->IDinstit_VinculPF);
                        $doc->exportField($this->IDlocaliz_InstitVinculPF);
                        $doc->exportField($this->IDinstit_BenefPJ);
                        $doc->exportField($this->IDlocaliz_Instit_BenefPJ);
                        $doc->exportField($this->IDnomeSolic);
                        $doc->exportField($this->IDinstit_VinculSolic);
                        $doc->exportField($this->IDlocaliz_InstitVinculSolic);
                        $doc->exportField($this->IDbenefDeliberacaoTipo);
                        $doc->exportField($this->IDbenefTipo);
                        $doc->exportField($this->IDbenefBolsaCategoria);
                        $doc->exportField($this->IDbenefBolsaNivel);
                        $doc->exportField($this->IDbenefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->IDbenefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->IDbenefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->IDnomeOrient);
                        $doc->exportField($this->IDinstit_VinculOrient);
                        $doc->exportField($this->IDlocaliz_InstitVinculOrient);
                        $doc->exportField($this->IDbenefViagemOrigem);
                        $doc->exportField($this->IDbenefViagemDestino);
                        $doc->exportField($this->IDbenefViagemTipoTrecho);
                        $doc->exportField($this->IDbenefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->IDinstit_Visitada);
                        $doc->exportField($this->IDinstitVisitada_local);
                        $doc->exportField($this->IDinstit_Ministrante);
                        $doc->exportField($this->IDinstitMinistrante_local);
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
        $table = 'p_be_beneficio';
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
        $table = 'p_be_beneficio';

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
        $table = 'p_be_beneficio';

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
        $table = 'p_be_beneficio';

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
        $this->beneficioZeraVazios($rsnew);
        // To cancel, set return value to false
        return true;
    }

    // Row Inserted event
    public function rowInserted($rsold, &$rsnew)
    {
        $this->publicarPesquisa(intval($rsnew["idGeral"] ?? 0));
        $this->gravarAnexosPdfPendentes(intval($rsnew["IDnumeroProcesso"] ?? 0), intval($rsnew["IDnumeroAta"] ?? 0), intval($rsnew["idGeral"] ?? 0), "AddSuccess");
    }

    // Row Updating event
    public function rowUpdating($rsold, &$rsnew)
    {
        $this->beneficioZeraVazios($rsnew);
        // To cancel, set return value to false
        return true;
    }

    // Row Updated event
    public function rowUpdated($rsold, &$rsnew)
    {
        $this->publicarPesquisa(intval($rsold["idGeral"] ?? 0));
        $this->gravarAnexosPdfPendentes(intval($rsnew["IDnumeroProcesso"] ?? $rsold["IDnumeroProcesso"] ?? 0), intval($rsnew["IDnumeroAta"] ?? $rsold["IDnumeroAta"] ?? 0), intval($rsold["idGeral"] ?? 0), "UpdateSuccess");
    }

    // Grava no Acervo digital os PDFs enviados junto com o cadastro do beneficio
    protected function gravarAnexosPdfPendentes($idProcesso, $idAta, $idGeral, $frase)
    {
        global $Language;
        if (count($this->AnexosPdfPendentes) == 0) {
            return;
        }
        $mensagens = [];
        foreach ($this->AnexosPdfPendentes as $item) {
            $resultado = intval($idGeral) > 0
                ? anexoPdfRegistrarPendente($item["token"], "beneficio", $idAta, $idProcesso, $item["categoria"], $idGeral)
                : ["ok" => false, "mensagem" => "benefício não identificado."];
            if ($resultado["mensagem"] != "") {
                $mensagens[] = $resultado["ok"] ? $resultado["mensagem"] : "O arquivo não foi anexado: " . $resultado["mensagem"];
            }
        }
        $this->AnexosPdfPendentes = [];
        if (count($mensagens) > 0) {
            $this->setSuccessMessage($Language->phrase($frase) . " " . implode(" ", $mensagens));
        }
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
        $idGeral = intval($rs["idGeral"] ?? 0);
        if ($idGeral > 0) {
            $total = 0;
            try {
                $total = intval(ExecuteScalar("select count(*) from p_ge_anexo where tipo = 'beneficio' and idGeral = " . $idGeral));
            } catch (\Throwable $e) {
                // Falha na consulta nao pode impedir a exclusao do beneficio
                $total = 0;
            }
            if ($total > 0) {
                $this->setFailureMessage("Existe(m) " . $total . " anexo(s) vinculado(s) a este benefício. Exclua os anexos na tela Anexos antes.");
                return false;
            }
        }
        // To cancel, set return value to False
        return true;
    }

    // Row Deleted event
    public function rowDeleted(&$rs)
    {
        $this->removerPesquisa(intval($rs["idGeral"] ?? 0));
    }

    // Remove da pesquisa publica (p_ge_pein) as linhas de um beneficio excluido
    protected function removerPesquisa($idGeral)
    {
        $idGeral = intval($idGeral);
        if ($idGeral <= 0) {
            return;
        }
        try {
            $this->getConnection()->executeStatement("DELETE FROM p_ge_pein WHERE idGeral = " . $idGeral);
        } catch (\Throwable $e) {
            // Falha ao remover da pesquisa nao pode desfazer a exclusao do beneficio
        }
    }

    // Republica na pesquisa publica (p_ge_pein) as linhas de um beneficio
    protected function publicarPesquisa($idGeral)
    {
        $idGeral = intval($idGeral);
        if ($idGeral <= 0) {
            return;
        }
        $conn = $this->getConnection();
        try {
            $conn->executeStatement("DELETE FROM p_ge_pein WHERE idGeral = " . $idGeral);
            $conn->executeStatement(
                "INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento,
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 1 AS isBenef, 0 AS isSolic, 0 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeBenefPF = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeBenefPF)>0)) AND p_be_beneficio.idGeral = " . $idGeral
            );
            $conn->executeStatement(
                "INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento,
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 0 AS isBenef, 1 AS isSolic, 0 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeSolic = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeSolic)>0)) AND p_be_beneficio.idGeral = " . $idGeral
            );
            $conn->executeStatement(
                "INSERT INTO p_ge_pein ( idGeral, idPessoa, ano, idAreaCon, areaConhecimento, nmLocal, nmPessoa, sexo, isBenef, isSolic, isOrient )
SELECT p_be_beneficio.idGeral, p_pe_pessoa.idPessoa, p_be_beneficio.ano, p_pe_area_conhecimento.idAreaCon, p_pe_area_conhecimento.areaConhecimento,
if(p_v_be_local_concat.nmLocal is null,'---',p_v_be_local_concat.nmLocal), p_pe_pessoa.nmPessoa, p_pe_pessoa.sexo, 0 AS isBenef, 0 AS isSolic, 1 AS isOrient
FROM ((p_be_beneficio INNER JOIN p_pe_pessoa ON p_be_beneficio.IDnomeOrient = p_pe_pessoa.idPessoa) LEFT JOIN p_v_be_local_concat ON p_be_beneficio.IDlocaliz_InstitVinculPF = p_v_be_local_concat.idLocal) LEFT JOIN p_pe_area_conhecimento ON p_pe_pessoa.idAreaCon = p_pe_area_conhecimento.idAreaCon
WHERE (((p_be_beneficio.IDnomeOrient)>0)) AND p_be_beneficio.idGeral = " . $idGeral
            );
        } catch (\Throwable $e) {
            // Falha ao republicar nao pode desfazer o cadastro do beneficio
        }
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
        // p_at_atributo guarda varios dominios (moeda, setor, tipoBeneficio...).
        // Sem o filtro por nmAtributo cada select listava todos os atributos.
        $dominios = [
            "IDbenefDeliberacaoTipo" => "tipoDeliberação",
            "IDbenefTipo" => "tipoBenefício",
            "IDbenefBolsaCategoria" => "categoriaBolsa",
            "IDbenefBolsaNivel" => "nível",
            "IDbenefAuxilioCategoria" => "categoriaAuxílio",
            "IDbenefBolsaMoeda" => "moeda",
            "IDbenefAuxilioMoeda" => "moeda",
            "IDbenefViagemPassagemMoeda" => "moeda",
            "IDbenefViagemTipoTrecho" => "tipoTrecho",
        ];
        $nome = $fld->Name;
        if (isset($dominios[$nome])) {
            AddFilter($filter, "`nmAtributo` = " . QuotedValue($dominios[$nome], DATATYPE_STRING));
        }
    }

    // Zera campos numericos opcionais que chegam vazios do formulario (colunas NOT NULL)
    protected function beneficioZeraVazios(&$rsnew)
    {
        foreach (["IDnumeroProcessoPai", "IDbenefViagemPassagemMoeda", "benefValorMensal"] as $nome) {
            if (array_key_exists($nome, $rsnew) && trim(strval($rsnew[$nome])) === "") {
                $rsnew[$nome] = 0;
            }
        }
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
     	$ano=$this->ano->CurrentValue;
    	$pag=$this->pagProcesso->CurrentValue;
    	$arquivoAta=arquivoZenithDaAta($this->IDnumeroAta->CurrentValue, $ano);
    	$link = "<a target='_blank' href='" . $arquivoAta . "#page=" . $pag . "'>Texto da ata</a>";
    	$this->pagProcesso->ViewValue=$link . " na pág. " . $this->pagProcesso->CurrentValue;
    	  if ($this->IDnumeroProcessoPai->CurrentValue==0){
        	$this->IDnumeroProcessoPai->ViewValue="---";
        }
        else {
        	$this->IDnumeroProcessoPai->ViewValue= ExecuteScalar("select numeroProcesso from p_be_processo
        	 where IDnumeroProcesso=" . $this->IDnumeroProcessoPai->CurrentValue);
        }
        	$campos=array("ano","seqAno","IDnumeroAta","pagProcesso","IDnumeroProcesso","IDnumeroProcessoPai","IDcomissao","IDsetor","IDnomeBenefPF","IDinstit_VinculPF","IDlocaliz_InstitVinculPF","IDinstit_BenefPJ","IDlocaliz_Instit_BenefPJ","IDnomeSolic","IDinstit_VinculSolic","IDlocaliz_InstitVinculSolic","IDbenefDeliberacaoTipo","benefDeliberacaoDescricao","IDbenefTipo","IDbenefBolsaCategoria","IDbenefBolsaNivel","IDbenefAuxilioCategoria","benefAuxilioNomeEvento","benefQuantidade","benefValorMensal","benefComplMensal","benefDuracao","IDbenefBolsaMoeda","benefBolsaMontante","IDbenefAuxilioMoeda","benefAuxilioMontante","IDnomeOrient","IDinstit_VinculOrient","IDlocaliz_InstitVinculOrient","IDbenefViagemOrigem","IDbenefViagemDestino","IDbenefViagemTipoTrecho","IDbenefViagemPassagemMoeda","benefViagemPassagemValor","IDinstit_Visitada","IDinstitVisitada_local","IDinstit_Ministrante","IDinstitMinistrante_local");
        	if (CurrentPageID()=="list" || CurrentPageID()=="view"){
    			for ($i=0;$i<count($campos);$i++){
    				if($this->{$campos[$i]}->CurrentValue=="0")$this->{$campos[$i]}->ViewValue="";
    			}
    		}
    		//if (CurrentPageID()=="edit")$this->IDnomeBenefPF->CellAttrs["style"]="color:salmon;";
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
