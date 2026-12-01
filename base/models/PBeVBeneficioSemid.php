<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_be_v_beneficio_semid
 */
class PBeVBeneficioSemid extends DbTable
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
    public $idGeral;
    public $ano;
    public $seqAno;
    public $numeroAta;
    public $pagProcesso;
    public $numeroProcesso;
    public $IDnumeroProcessoPai;
    public $comissaoPadrao;
    public $setor;
    public $nmBenefPF;
    public $nmInstitBenefPF;
    public $nmLocalBenefPF;
    public $nmInstitBenefPJ;
    public $nmLocalBenefPJ;
    public $nmSolic;
    public $nmInstitSolic;
    public $nmLocalSolic;
    public $benefDeliberacaoTipo;
    public $benefDeliberacaoDescricao;
    public $beneTipo;
    public $benefBolsaCategoria;
    public $benefBolsaNivel;
    public $benefAuxilioCategoria;
    public $benefAuxilioNomeEvento;
    public $benefQuantidade;
    public $benefValorMensal;
    public $benefComplMensal;
    public $benefDuracao;
    public $benefBolsaMoeda;
    public $benefBolsaMontante;
    public $benefAuxilioMoeda;
    public $benefAuxilioMontante;
    public $nmOrient;
    public $nmInstitOrient;
    public $nmLocalOrient;
    public $benefViagemOrigem;
    public $benefViagemDestino;
    public $benefViagemTipoTrecho;
    public $benefViagemPassagemMoeda;
    public $benefViagemPassagemValor;
    public $instit_Visitada;
    public $institVisitada_local;
    public $instit_Ministrante;
    public $institMinistrante_local;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_be_v_beneficio_semid';
        $this->TableName = 'p_be_v_beneficio_semid';
        $this->TableType = 'VIEW';

        // Update Table
        $this->UpdateTable = "`p_be_v_beneficio_semid`";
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->seqAno->Required = true; // Required field
        $this->seqAno->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['seqAno'] = &$this->seqAno;

        // numeroAta
        $this->numeroAta = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
            'NO'
        );
        $this->numeroAta->InputTextType = "text";
        $this->numeroAta->IsAutoIncrement = true; // Autoincrement field
        $this->numeroAta->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['numeroAta'] = &$this->numeroAta;

        // pagProcesso
        $this->pagProcesso = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->pagProcesso->Required = true; // Required field
        $this->pagProcesso->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['pagProcesso'] = &$this->pagProcesso;

        // numeroProcesso
        $this->numeroProcesso = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_numeroProcesso',
            'numeroProcesso',
            '`numeroProcesso`',
            '`numeroProcesso`',
            200,
            20,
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

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
            'TEXT'
        );
        $this->IDnumeroProcessoPai->InputTextType = "text";
        $this->IDnumeroProcessoPai->Nullable = false; // NOT NULL field
        $this->IDnumeroProcessoPai->Required = true; // Required field
        $this->IDnumeroProcessoPai->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['IDnumeroProcessoPai'] = &$this->IDnumeroProcessoPai;

        // comissaoPadrao
        $this->comissaoPadrao = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_comissaoPadrao',
            'comissaoPadrao',
            '`comissaoPadrao`',
            '`comissaoPadrao`',
            200,
            50,
            -1,
            false,
            '`comissaoPadrao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->comissaoPadrao->InputTextType = "text";
        $this->Fields['comissaoPadrao'] = &$this->comissaoPadrao;

        // setor
        $this->setor = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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

        // nmBenefPF
        $this->nmBenefPF = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmBenefPF',
            'nmBenefPF',
            '`nmBenefPF`',
            '`nmBenefPF`',
            200,
            150,
            -1,
            false,
            '`nmBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmBenefPF->InputTextType = "text";
        $this->Fields['nmBenefPF'] = &$this->nmBenefPF;

        // nmInstitBenefPF
        $this->nmInstitBenefPF = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmInstitBenefPF',
            'nmInstitBenefPF',
            '`nmInstitBenefPF`',
            '`nmInstitBenefPF`',
            201,
            65535,
            -1,
            false,
            '`nmInstitBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->nmInstitBenefPF->InputTextType = "text";
        $this->Fields['nmInstitBenefPF'] = &$this->nmInstitBenefPF;

        // nmLocalBenefPF
        $this->nmLocalBenefPF = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmLocalBenefPF',
            'nmLocalBenefPF',
            '`nmLocalBenefPF`',
            '`nmLocalBenefPF`',
            200,
            101,
            -1,
            false,
            '`nmLocalBenefPF`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocalBenefPF->InputTextType = "text";
        $this->Fields['nmLocalBenefPF'] = &$this->nmLocalBenefPF;

        // nmInstitBenefPJ
        $this->nmInstitBenefPJ = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmInstitBenefPJ',
            'nmInstitBenefPJ',
            '`nmInstitBenefPJ`',
            '`nmInstitBenefPJ`',
            201,
            65535,
            -1,
            false,
            '`nmInstitBenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->nmInstitBenefPJ->InputTextType = "text";
        $this->Fields['nmInstitBenefPJ'] = &$this->nmInstitBenefPJ;

        // nmLocalBenefPJ
        $this->nmLocalBenefPJ = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmLocalBenefPJ',
            'nmLocalBenefPJ',
            '`nmLocalBenefPJ`',
            '`nmLocalBenefPJ`',
            200,
            101,
            -1,
            false,
            '`nmLocalBenefPJ`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocalBenefPJ->InputTextType = "text";
        $this->Fields['nmLocalBenefPJ'] = &$this->nmLocalBenefPJ;

        // nmSolic
        $this->nmSolic = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmSolic',
            'nmSolic',
            '`nmSolic`',
            '`nmSolic`',
            200,
            150,
            -1,
            false,
            '`nmSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmSolic->InputTextType = "text";
        $this->Fields['nmSolic'] = &$this->nmSolic;

        // nmInstitSolic
        $this->nmInstitSolic = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmInstitSolic',
            'nmInstitSolic',
            '`nmInstitSolic`',
            '`nmInstitSolic`',
            201,
            65535,
            -1,
            false,
            '`nmInstitSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->nmInstitSolic->InputTextType = "text";
        $this->Fields['nmInstitSolic'] = &$this->nmInstitSolic;

        // nmLocalSolic
        $this->nmLocalSolic = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmLocalSolic',
            'nmLocalSolic',
            '`nmLocalSolic`',
            '`nmLocalSolic`',
            200,
            101,
            -1,
            false,
            '`nmLocalSolic`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocalSolic->InputTextType = "text";
        $this->Fields['nmLocalSolic'] = &$this->nmLocalSolic;

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefDeliberacaoTipo',
            'benefDeliberacaoTipo',
            '`benefDeliberacaoTipo`',
            '`benefDeliberacaoTipo`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefDeliberacaoDescricao->Required = true; // Required field
        $this->Fields['benefDeliberacaoDescricao'] = &$this->benefDeliberacaoDescricao;

        // beneTipo
        $this->beneTipo = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_beneTipo',
            'beneTipo',
            '`beneTipo`',
            '`beneTipo`',
            200,
            50,
            -1,
            false,
            '`beneTipo`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->beneTipo->InputTextType = "text";
        $this->Fields['beneTipo'] = &$this->beneTipo;

        // benefBolsaCategoria
        $this->benefBolsaCategoria = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefBolsaCategoria',
            'benefBolsaCategoria',
            '`benefBolsaCategoria`',
            '`benefBolsaCategoria`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefBolsaNivel',
            'benefBolsaNivel',
            '`benefBolsaNivel`',
            '`benefBolsaNivel`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefAuxilioCategoria',
            'benefAuxilioCategoria',
            '`benefAuxilioCategoria`',
            '`benefAuxilioCategoria`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefAuxilioNomeEvento->Required = true; // Required field
        $this->Fields['benefAuxilioNomeEvento'] = &$this->benefAuxilioNomeEvento;

        // benefQuantidade
        $this->benefQuantidade = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefQuantidade->Required = true; // Required field
        $this->benefQuantidade->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['benefQuantidade'] = &$this->benefQuantidade;

        // benefValorMensal
        $this->benefValorMensal = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefValorMensal->Required = true; // Required field
        $this->benefValorMensal->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefValorMensal'] = &$this->benefValorMensal;

        // benefComplMensal
        $this->benefComplMensal = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefComplMensal->Required = true; // Required field
        $this->benefComplMensal->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefComplMensal'] = &$this->benefComplMensal;

        // benefDuracao
        $this->benefDuracao = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefDuracao->Required = true; // Required field
        $this->benefDuracao->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['benefDuracao'] = &$this->benefDuracao;

        // benefBolsaMoeda
        $this->benefBolsaMoeda = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefBolsaMoeda',
            'benefBolsaMoeda',
            '`benefBolsaMoeda`',
            '`benefBolsaMoeda`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefBolsaMontante->Required = true; // Required field
        $this->benefBolsaMontante->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefBolsaMontante'] = &$this->benefBolsaMontante;

        // benefAuxilioMoeda
        $this->benefAuxilioMoeda = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefAuxilioMoeda',
            'benefAuxilioMoeda',
            '`benefAuxilioMoeda`',
            '`benefAuxilioMoeda`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefAuxilioMontante->Required = true; // Required field
        $this->benefAuxilioMontante->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefAuxilioMontante'] = &$this->benefAuxilioMontante;

        // nmOrient
        $this->nmOrient = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmOrient',
            'nmOrient',
            '`nmOrient`',
            '`nmOrient`',
            200,
            150,
            -1,
            false,
            '`nmOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmOrient->InputTextType = "text";
        $this->Fields['nmOrient'] = &$this->nmOrient;

        // nmInstitOrient
        $this->nmInstitOrient = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmInstitOrient',
            'nmInstitOrient',
            '`nmInstitOrient`',
            '`nmInstitOrient`',
            201,
            65535,
            -1,
            false,
            '`nmInstitOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->nmInstitOrient->InputTextType = "text";
        $this->Fields['nmInstitOrient'] = &$this->nmInstitOrient;

        // nmLocalOrient
        $this->nmLocalOrient = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_nmLocalOrient',
            'nmLocalOrient',
            '`nmLocalOrient`',
            '`nmLocalOrient`',
            200,
            101,
            -1,
            false,
            '`nmLocalOrient`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->nmLocalOrient->InputTextType = "text";
        $this->Fields['nmLocalOrient'] = &$this->nmLocalOrient;

        // benefViagemOrigem
        $this->benefViagemOrigem = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefViagemOrigem',
            'benefViagemOrigem',
            '`benefViagemOrigem`',
            '`benefViagemOrigem`',
            200,
            101,
            -1,
            false,
            '`benefViagemOrigem`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemOrigem->InputTextType = "text";
        $this->Fields['benefViagemOrigem'] = &$this->benefViagemOrigem;

        // benefViagemDestino
        $this->benefViagemDestino = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefViagemDestino',
            'benefViagemDestino',
            '`benefViagemDestino`',
            '`benefViagemDestino`',
            200,
            101,
            -1,
            false,
            '`benefViagemDestino`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->benefViagemDestino->InputTextType = "text";
        $this->Fields['benefViagemDestino'] = &$this->benefViagemDestino;

        // benefViagemTipoTrecho
        $this->benefViagemTipoTrecho = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefViagemTipoTrecho',
            'benefViagemTipoTrecho',
            '`benefViagemTipoTrecho`',
            '`benefViagemTipoTrecho`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_benefViagemPassagemMoeda',
            'benefViagemPassagemMoeda',
            '`benefViagemPassagemMoeda`',
            '`benefViagemPassagemMoeda`',
            200,
            50,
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
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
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
        $this->benefViagemPassagemValor->Required = true; // Required field
        $this->benefViagemPassagemValor->DefaultErrorMessage = $Language->phrase("IncorrectFloat");
        $this->Fields['benefViagemPassagemValor'] = &$this->benefViagemPassagemValor;

        // instit_Visitada
        $this->instit_Visitada = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_instit_Visitada',
            'instit_Visitada',
            '`instit_Visitada`',
            '`instit_Visitada`',
            201,
            65535,
            -1,
            false,
            '`instit_Visitada`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->instit_Visitada->InputTextType = "text";
        $this->Fields['instit_Visitada'] = &$this->instit_Visitada;

        // institVisitada_local
        $this->institVisitada_local = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_institVisitada_local',
            'institVisitada_local',
            '`institVisitada_local`',
            '`institVisitada_local`',
            200,
            101,
            -1,
            false,
            '`institVisitada_local`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institVisitada_local->InputTextType = "text";
        $this->Fields['institVisitada_local'] = &$this->institVisitada_local;

        // instit_Ministrante
        $this->instit_Ministrante = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_instit_Ministrante',
            'instit_Ministrante',
            '`instit_Ministrante`',
            '`instit_Ministrante`',
            201,
            65535,
            -1,
            false,
            '`instit_Ministrante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXTAREA'
        );
        $this->instit_Ministrante->InputTextType = "text";
        $this->Fields['instit_Ministrante'] = &$this->instit_Ministrante;

        // institMinistrante_local
        $this->institMinistrante_local = new DbField(
            'p_be_v_beneficio_semid',
            'p_be_v_beneficio_semid',
            'x_institMinistrante_local',
            'institMinistrante_local',
            '`institMinistrante_local`',
            '`institMinistrante_local`',
            200,
            101,
            -1,
            false,
            '`institMinistrante_local`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->institMinistrante_local->InputTextType = "text";
        $this->Fields['institMinistrante_local'] = &$this->institMinistrante_local;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_be_v_beneficio_semid`";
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

            // Get insert id if necessary
            $this->numeroAta->setDbValue($conn->lastInsertId());
            $rs['numeroAta'] = $this->numeroAta->DbValue;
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
        $this->numeroAta->DbValue = $row['numeroAta'];
        $this->pagProcesso->DbValue = $row['pagProcesso'];
        $this->numeroProcesso->DbValue = $row['numeroProcesso'];
        $this->IDnumeroProcessoPai->DbValue = $row['IDnumeroProcessoPai'];
        $this->comissaoPadrao->DbValue = $row['comissaoPadrao'];
        $this->setor->DbValue = $row['setor'];
        $this->nmBenefPF->DbValue = $row['nmBenefPF'];
        $this->nmInstitBenefPF->DbValue = $row['nmInstitBenefPF'];
        $this->nmLocalBenefPF->DbValue = $row['nmLocalBenefPF'];
        $this->nmInstitBenefPJ->DbValue = $row['nmInstitBenefPJ'];
        $this->nmLocalBenefPJ->DbValue = $row['nmLocalBenefPJ'];
        $this->nmSolic->DbValue = $row['nmSolic'];
        $this->nmInstitSolic->DbValue = $row['nmInstitSolic'];
        $this->nmLocalSolic->DbValue = $row['nmLocalSolic'];
        $this->benefDeliberacaoTipo->DbValue = $row['benefDeliberacaoTipo'];
        $this->benefDeliberacaoDescricao->DbValue = $row['benefDeliberacaoDescricao'];
        $this->beneTipo->DbValue = $row['beneTipo'];
        $this->benefBolsaCategoria->DbValue = $row['benefBolsaCategoria'];
        $this->benefBolsaNivel->DbValue = $row['benefBolsaNivel'];
        $this->benefAuxilioCategoria->DbValue = $row['benefAuxilioCategoria'];
        $this->benefAuxilioNomeEvento->DbValue = $row['benefAuxilioNomeEvento'];
        $this->benefQuantidade->DbValue = $row['benefQuantidade'];
        $this->benefValorMensal->DbValue = $row['benefValorMensal'];
        $this->benefComplMensal->DbValue = $row['benefComplMensal'];
        $this->benefDuracao->DbValue = $row['benefDuracao'];
        $this->benefBolsaMoeda->DbValue = $row['benefBolsaMoeda'];
        $this->benefBolsaMontante->DbValue = $row['benefBolsaMontante'];
        $this->benefAuxilioMoeda->DbValue = $row['benefAuxilioMoeda'];
        $this->benefAuxilioMontante->DbValue = $row['benefAuxilioMontante'];
        $this->nmOrient->DbValue = $row['nmOrient'];
        $this->nmInstitOrient->DbValue = $row['nmInstitOrient'];
        $this->nmLocalOrient->DbValue = $row['nmLocalOrient'];
        $this->benefViagemOrigem->DbValue = $row['benefViagemOrigem'];
        $this->benefViagemDestino->DbValue = $row['benefViagemDestino'];
        $this->benefViagemTipoTrecho->DbValue = $row['benefViagemTipoTrecho'];
        $this->benefViagemPassagemMoeda->DbValue = $row['benefViagemPassagemMoeda'];
        $this->benefViagemPassagemValor->DbValue = $row['benefViagemPassagemValor'];
        $this->instit_Visitada->DbValue = $row['instit_Visitada'];
        $this->institVisitada_local->DbValue = $row['institVisitada_local'];
        $this->instit_Ministrante->DbValue = $row['instit_Ministrante'];
        $this->institMinistrante_local->DbValue = $row['institMinistrante_local'];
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
        return $_SESSION[$name] ?? GetUrl("pbevbeneficiosemidlist");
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
        if ($pageName == "pbevbeneficiosemidview") {
            return $Language->phrase("View");
        } elseif ($pageName == "pbevbeneficiosemidedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "pbevbeneficiosemidadd") {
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
                return "PBeVBeneficioSemidView";
            case Config("API_ADD_ACTION"):
                return "PBeVBeneficioSemidAdd";
            case Config("API_EDIT_ACTION"):
                return "PBeVBeneficioSemidEdit";
            case Config("API_DELETE_ACTION"):
                return "PBeVBeneficioSemidDelete";
            case Config("API_LIST_ACTION"):
                return "PBeVBeneficioSemidList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "pbevbeneficiosemidlist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("pbevbeneficiosemidview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("pbevbeneficiosemidview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "pbevbeneficiosemidadd?" . $this->getUrlParm($parm);
        } else {
            $url = "pbevbeneficiosemidadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("pbevbeneficiosemidedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("pbevbeneficiosemidadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("pbevbeneficiosemiddelete", $this->getUrlParm());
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
        $this->numeroAta->setDbValue($row['numeroAta']);
        $this->pagProcesso->setDbValue($row['pagProcesso']);
        $this->numeroProcesso->setDbValue($row['numeroProcesso']);
        $this->IDnumeroProcessoPai->setDbValue($row['IDnumeroProcessoPai']);
        $this->comissaoPadrao->setDbValue($row['comissaoPadrao']);
        $this->setor->setDbValue($row['setor']);
        $this->nmBenefPF->setDbValue($row['nmBenefPF']);
        $this->nmInstitBenefPF->setDbValue($row['nmInstitBenefPF']);
        $this->nmLocalBenefPF->setDbValue($row['nmLocalBenefPF']);
        $this->nmInstitBenefPJ->setDbValue($row['nmInstitBenefPJ']);
        $this->nmLocalBenefPJ->setDbValue($row['nmLocalBenefPJ']);
        $this->nmSolic->setDbValue($row['nmSolic']);
        $this->nmInstitSolic->setDbValue($row['nmInstitSolic']);
        $this->nmLocalSolic->setDbValue($row['nmLocalSolic']);
        $this->benefDeliberacaoTipo->setDbValue($row['benefDeliberacaoTipo']);
        $this->benefDeliberacaoDescricao->setDbValue($row['benefDeliberacaoDescricao']);
        $this->beneTipo->setDbValue($row['beneTipo']);
        $this->benefBolsaCategoria->setDbValue($row['benefBolsaCategoria']);
        $this->benefBolsaNivel->setDbValue($row['benefBolsaNivel']);
        $this->benefAuxilioCategoria->setDbValue($row['benefAuxilioCategoria']);
        $this->benefAuxilioNomeEvento->setDbValue($row['benefAuxilioNomeEvento']);
        $this->benefQuantidade->setDbValue($row['benefQuantidade']);
        $this->benefValorMensal->setDbValue($row['benefValorMensal']);
        $this->benefComplMensal->setDbValue($row['benefComplMensal']);
        $this->benefDuracao->setDbValue($row['benefDuracao']);
        $this->benefBolsaMoeda->setDbValue($row['benefBolsaMoeda']);
        $this->benefBolsaMontante->setDbValue($row['benefBolsaMontante']);
        $this->benefAuxilioMoeda->setDbValue($row['benefAuxilioMoeda']);
        $this->benefAuxilioMontante->setDbValue($row['benefAuxilioMontante']);
        $this->nmOrient->setDbValue($row['nmOrient']);
        $this->nmInstitOrient->setDbValue($row['nmInstitOrient']);
        $this->nmLocalOrient->setDbValue($row['nmLocalOrient']);
        $this->benefViagemOrigem->setDbValue($row['benefViagemOrigem']);
        $this->benefViagemDestino->setDbValue($row['benefViagemDestino']);
        $this->benefViagemTipoTrecho->setDbValue($row['benefViagemTipoTrecho']);
        $this->benefViagemPassagemMoeda->setDbValue($row['benefViagemPassagemMoeda']);
        $this->benefViagemPassagemValor->setDbValue($row['benefViagemPassagemValor']);
        $this->instit_Visitada->setDbValue($row['instit_Visitada']);
        $this->institVisitada_local->setDbValue($row['institVisitada_local']);
        $this->instit_Ministrante->setDbValue($row['instit_Ministrante']);
        $this->institMinistrante_local->setDbValue($row['institMinistrante_local']);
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

        // numeroAta

        // pagProcesso

        // numeroProcesso

        // IDnumeroProcessoPai

        // comissaoPadrao

        // setor

        // nmBenefPF

        // nmInstitBenefPF

        // nmLocalBenefPF

        // nmInstitBenefPJ

        // nmLocalBenefPJ

        // nmSolic

        // nmInstitSolic

        // nmLocalSolic

        // benefDeliberacaoTipo

        // benefDeliberacaoDescricao

        // beneTipo

        // benefBolsaCategoria

        // benefBolsaNivel

        // benefAuxilioCategoria

        // benefAuxilioNomeEvento

        // benefQuantidade

        // benefValorMensal

        // benefComplMensal

        // benefDuracao

        // benefBolsaMoeda

        // benefBolsaMontante

        // benefAuxilioMoeda

        // benefAuxilioMontante

        // nmOrient

        // nmInstitOrient

        // nmLocalOrient

        // benefViagemOrigem

        // benefViagemDestino

        // benefViagemTipoTrecho

        // benefViagemPassagemMoeda

        // benefViagemPassagemValor

        // instit_Visitada

        // institVisitada_local

        // instit_Ministrante

        // institMinistrante_local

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

        // numeroAta
        $this->numeroAta->ViewValue = $this->numeroAta->CurrentValue;
        $this->numeroAta->ViewCustomAttributes = "";

        // pagProcesso
        $this->pagProcesso->ViewValue = $this->pagProcesso->CurrentValue;
        $this->pagProcesso->ViewValue = FormatNumber($this->pagProcesso->ViewValue, $this->pagProcesso->formatPattern());
        $this->pagProcesso->ViewCustomAttributes = "";

        // numeroProcesso
        $this->numeroProcesso->ViewValue = $this->numeroProcesso->CurrentValue;
        $this->numeroProcesso->ViewCustomAttributes = "";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->ViewValue = $this->IDnumeroProcessoPai->CurrentValue;
        $this->IDnumeroProcessoPai->ViewValue = FormatNumber($this->IDnumeroProcessoPai->ViewValue, $this->IDnumeroProcessoPai->formatPattern());
        $this->IDnumeroProcessoPai->ViewCustomAttributes = "";

        // comissaoPadrao
        $this->comissaoPadrao->ViewValue = $this->comissaoPadrao->CurrentValue;
        $this->comissaoPadrao->ViewCustomAttributes = "";

        // setor
        $this->setor->ViewValue = $this->setor->CurrentValue;
        $this->setor->ViewCustomAttributes = "";

        // nmBenefPF
        $this->nmBenefPF->ViewValue = $this->nmBenefPF->CurrentValue;
        $this->nmBenefPF->ViewCustomAttributes = "";

        // nmInstitBenefPF
        $this->nmInstitBenefPF->ViewValue = $this->nmInstitBenefPF->CurrentValue;
        $this->nmInstitBenefPF->ViewCustomAttributes = "";

        // nmLocalBenefPF
        $this->nmLocalBenefPF->ViewValue = $this->nmLocalBenefPF->CurrentValue;
        $this->nmLocalBenefPF->ViewCustomAttributes = "";

        // nmInstitBenefPJ
        $this->nmInstitBenefPJ->ViewValue = $this->nmInstitBenefPJ->CurrentValue;
        $this->nmInstitBenefPJ->ViewCustomAttributes = "";

        // nmLocalBenefPJ
        $this->nmLocalBenefPJ->ViewValue = $this->nmLocalBenefPJ->CurrentValue;
        $this->nmLocalBenefPJ->ViewCustomAttributes = "";

        // nmSolic
        $this->nmSolic->ViewValue = $this->nmSolic->CurrentValue;
        $this->nmSolic->ViewCustomAttributes = "";

        // nmInstitSolic
        $this->nmInstitSolic->ViewValue = $this->nmInstitSolic->CurrentValue;
        $this->nmInstitSolic->ViewCustomAttributes = "";

        // nmLocalSolic
        $this->nmLocalSolic->ViewValue = $this->nmLocalSolic->CurrentValue;
        $this->nmLocalSolic->ViewCustomAttributes = "";

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo->ViewValue = $this->benefDeliberacaoTipo->CurrentValue;
        $this->benefDeliberacaoTipo->ViewCustomAttributes = "";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->ViewValue = $this->benefDeliberacaoDescricao->CurrentValue;
        $this->benefDeliberacaoDescricao->ViewCustomAttributes = "";

        // beneTipo
        $this->beneTipo->ViewValue = $this->beneTipo->CurrentValue;
        $this->beneTipo->ViewCustomAttributes = "";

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

        // benefBolsaMoeda
        $this->benefBolsaMoeda->ViewValue = $this->benefBolsaMoeda->CurrentValue;
        $this->benefBolsaMoeda->ViewCustomAttributes = "";

        // benefBolsaMontante
        $this->benefBolsaMontante->ViewValue = $this->benefBolsaMontante->CurrentValue;
        $this->benefBolsaMontante->ViewValue = FormatNumber($this->benefBolsaMontante->ViewValue, $this->benefBolsaMontante->formatPattern());
        $this->benefBolsaMontante->ViewCustomAttributes = "";

        // benefAuxilioMoeda
        $this->benefAuxilioMoeda->ViewValue = $this->benefAuxilioMoeda->CurrentValue;
        $this->benefAuxilioMoeda->ViewCustomAttributes = "";

        // benefAuxilioMontante
        $this->benefAuxilioMontante->ViewValue = $this->benefAuxilioMontante->CurrentValue;
        $this->benefAuxilioMontante->ViewValue = FormatNumber($this->benefAuxilioMontante->ViewValue, $this->benefAuxilioMontante->formatPattern());
        $this->benefAuxilioMontante->ViewCustomAttributes = "";

        // nmOrient
        $this->nmOrient->ViewValue = $this->nmOrient->CurrentValue;
        $this->nmOrient->ViewCustomAttributes = "";

        // nmInstitOrient
        $this->nmInstitOrient->ViewValue = $this->nmInstitOrient->CurrentValue;
        $this->nmInstitOrient->ViewCustomAttributes = "";

        // nmLocalOrient
        $this->nmLocalOrient->ViewValue = $this->nmLocalOrient->CurrentValue;
        $this->nmLocalOrient->ViewCustomAttributes = "";

        // benefViagemOrigem
        $this->benefViagemOrigem->ViewValue = $this->benefViagemOrigem->CurrentValue;
        $this->benefViagemOrigem->ViewCustomAttributes = "";

        // benefViagemDestino
        $this->benefViagemDestino->ViewValue = $this->benefViagemDestino->CurrentValue;
        $this->benefViagemDestino->ViewCustomAttributes = "";

        // benefViagemTipoTrecho
        $this->benefViagemTipoTrecho->ViewValue = $this->benefViagemTipoTrecho->CurrentValue;
        $this->benefViagemTipoTrecho->ViewCustomAttributes = "";

        // benefViagemPassagemMoeda
        $this->benefViagemPassagemMoeda->ViewValue = $this->benefViagemPassagemMoeda->CurrentValue;
        $this->benefViagemPassagemMoeda->ViewCustomAttributes = "";

        // benefViagemPassagemValor
        $this->benefViagemPassagemValor->ViewValue = $this->benefViagemPassagemValor->CurrentValue;
        $this->benefViagemPassagemValor->ViewValue = FormatNumber($this->benefViagemPassagemValor->ViewValue, $this->benefViagemPassagemValor->formatPattern());
        $this->benefViagemPassagemValor->ViewCustomAttributes = "";

        // instit_Visitada
        $this->instit_Visitada->ViewValue = $this->instit_Visitada->CurrentValue;
        $this->instit_Visitada->ViewCustomAttributes = "";

        // institVisitada_local
        $this->institVisitada_local->ViewValue = $this->institVisitada_local->CurrentValue;
        $this->institVisitada_local->ViewCustomAttributes = "";

        // instit_Ministrante
        $this->instit_Ministrante->ViewValue = $this->instit_Ministrante->CurrentValue;
        $this->instit_Ministrante->ViewCustomAttributes = "";

        // institMinistrante_local
        $this->institMinistrante_local->ViewValue = $this->institMinistrante_local->CurrentValue;
        $this->institMinistrante_local->ViewCustomAttributes = "";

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

        // numeroAta
        $this->numeroAta->LinkCustomAttributes = "";
        $this->numeroAta->HrefValue = "";
        $this->numeroAta->TooltipValue = "";

        // pagProcesso
        $this->pagProcesso->LinkCustomAttributes = "";
        $this->pagProcesso->HrefValue = "";
        $this->pagProcesso->TooltipValue = "";

        // numeroProcesso
        $this->numeroProcesso->LinkCustomAttributes = "";
        $this->numeroProcesso->HrefValue = "";
        $this->numeroProcesso->TooltipValue = "";

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->LinkCustomAttributes = "";
        $this->IDnumeroProcessoPai->HrefValue = "";
        $this->IDnumeroProcessoPai->TooltipValue = "";

        // comissaoPadrao
        $this->comissaoPadrao->LinkCustomAttributes = "";
        $this->comissaoPadrao->HrefValue = "";
        $this->comissaoPadrao->TooltipValue = "";

        // setor
        $this->setor->LinkCustomAttributes = "";
        $this->setor->HrefValue = "";
        $this->setor->TooltipValue = "";

        // nmBenefPF
        $this->nmBenefPF->LinkCustomAttributes = "";
        $this->nmBenefPF->HrefValue = "";
        $this->nmBenefPF->TooltipValue = "";

        // nmInstitBenefPF
        $this->nmInstitBenefPF->LinkCustomAttributes = "";
        $this->nmInstitBenefPF->HrefValue = "";
        $this->nmInstitBenefPF->TooltipValue = "";

        // nmLocalBenefPF
        $this->nmLocalBenefPF->LinkCustomAttributes = "";
        $this->nmLocalBenefPF->HrefValue = "";
        $this->nmLocalBenefPF->TooltipValue = "";

        // nmInstitBenefPJ
        $this->nmInstitBenefPJ->LinkCustomAttributes = "";
        $this->nmInstitBenefPJ->HrefValue = "";
        $this->nmInstitBenefPJ->TooltipValue = "";

        // nmLocalBenefPJ
        $this->nmLocalBenefPJ->LinkCustomAttributes = "";
        $this->nmLocalBenefPJ->HrefValue = "";
        $this->nmLocalBenefPJ->TooltipValue = "";

        // nmSolic
        $this->nmSolic->LinkCustomAttributes = "";
        $this->nmSolic->HrefValue = "";
        $this->nmSolic->TooltipValue = "";

        // nmInstitSolic
        $this->nmInstitSolic->LinkCustomAttributes = "";
        $this->nmInstitSolic->HrefValue = "";
        $this->nmInstitSolic->TooltipValue = "";

        // nmLocalSolic
        $this->nmLocalSolic->LinkCustomAttributes = "";
        $this->nmLocalSolic->HrefValue = "";
        $this->nmLocalSolic->TooltipValue = "";

        // benefDeliberacaoTipo
        $this->benefDeliberacaoTipo->LinkCustomAttributes = "";
        $this->benefDeliberacaoTipo->HrefValue = "";
        $this->benefDeliberacaoTipo->TooltipValue = "";

        // benefDeliberacaoDescricao
        $this->benefDeliberacaoDescricao->LinkCustomAttributes = "";
        $this->benefDeliberacaoDescricao->HrefValue = "";
        $this->benefDeliberacaoDescricao->TooltipValue = "";

        // beneTipo
        $this->beneTipo->LinkCustomAttributes = "";
        $this->beneTipo->HrefValue = "";
        $this->beneTipo->TooltipValue = "";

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

        // benefComplMensal
        $this->benefComplMensal->LinkCustomAttributes = "";
        $this->benefComplMensal->HrefValue = "";
        $this->benefComplMensal->TooltipValue = "";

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

        // nmOrient
        $this->nmOrient->LinkCustomAttributes = "";
        $this->nmOrient->HrefValue = "";
        $this->nmOrient->TooltipValue = "";

        // nmInstitOrient
        $this->nmInstitOrient->LinkCustomAttributes = "";
        $this->nmInstitOrient->HrefValue = "";
        $this->nmInstitOrient->TooltipValue = "";

        // nmLocalOrient
        $this->nmLocalOrient->LinkCustomAttributes = "";
        $this->nmLocalOrient->HrefValue = "";
        $this->nmLocalOrient->TooltipValue = "";

        // benefViagemOrigem
        $this->benefViagemOrigem->LinkCustomAttributes = "";
        $this->benefViagemOrigem->HrefValue = "";
        $this->benefViagemOrigem->TooltipValue = "";

        // benefViagemDestino
        $this->benefViagemDestino->LinkCustomAttributes = "";
        $this->benefViagemDestino->HrefValue = "";
        $this->benefViagemDestino->TooltipValue = "";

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

        // instit_Visitada
        $this->instit_Visitada->LinkCustomAttributes = "";
        $this->instit_Visitada->HrefValue = "";
        $this->instit_Visitada->TooltipValue = "";

        // institVisitada_local
        $this->institVisitada_local->LinkCustomAttributes = "";
        $this->institVisitada_local->HrefValue = "";
        $this->institVisitada_local->TooltipValue = "";

        // instit_Ministrante
        $this->instit_Ministrante->LinkCustomAttributes = "";
        $this->instit_Ministrante->HrefValue = "";
        $this->instit_Ministrante->TooltipValue = "";

        // institMinistrante_local
        $this->institMinistrante_local->LinkCustomAttributes = "";
        $this->institMinistrante_local->HrefValue = "";
        $this->institMinistrante_local->TooltipValue = "";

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

        // numeroAta
        $this->numeroAta->setupEditAttributes();
        $this->numeroAta->EditCustomAttributes = "";
        $this->numeroAta->EditValue = $this->numeroAta->CurrentValue;
        if (strval($this->numeroAta->EditValue) != "" && is_numeric($this->numeroAta->EditValue)) {
            $this->numeroAta->EditValue = $this->numeroAta->EditValue;
        }

        // pagProcesso
        $this->pagProcesso->setupEditAttributes();
        $this->pagProcesso->EditCustomAttributes = "";
        $this->pagProcesso->EditValue = $this->pagProcesso->CurrentValue;
        if (strval($this->pagProcesso->EditValue) != "" && is_numeric($this->pagProcesso->EditValue)) {
            $this->pagProcesso->EditValue = FormatNumber($this->pagProcesso->EditValue, null);
        }

        // numeroProcesso
        $this->numeroProcesso->setupEditAttributes();
        $this->numeroProcesso->EditCustomAttributes = "";
        if (!$this->numeroProcesso->Raw) {
            $this->numeroProcesso->CurrentValue = HtmlDecode($this->numeroProcesso->CurrentValue);
        }
        $this->numeroProcesso->EditValue = $this->numeroProcesso->CurrentValue;

        // IDnumeroProcessoPai
        $this->IDnumeroProcessoPai->setupEditAttributes();
        $this->IDnumeroProcessoPai->EditCustomAttributes = "";
        $this->IDnumeroProcessoPai->EditValue = $this->IDnumeroProcessoPai->CurrentValue;
        if (strval($this->IDnumeroProcessoPai->EditValue) != "" && is_numeric($this->IDnumeroProcessoPai->EditValue)) {
            $this->IDnumeroProcessoPai->EditValue = FormatNumber($this->IDnumeroProcessoPai->EditValue, null);
        }

        // comissaoPadrao
        $this->comissaoPadrao->setupEditAttributes();
        $this->comissaoPadrao->EditCustomAttributes = "";
        if (!$this->comissaoPadrao->Raw) {
            $this->comissaoPadrao->CurrentValue = HtmlDecode($this->comissaoPadrao->CurrentValue);
        }
        $this->comissaoPadrao->EditValue = $this->comissaoPadrao->CurrentValue;

        // setor
        $this->setor->setupEditAttributes();
        $this->setor->EditCustomAttributes = "";
        if (!$this->setor->Raw) {
            $this->setor->CurrentValue = HtmlDecode($this->setor->CurrentValue);
        }
        $this->setor->EditValue = $this->setor->CurrentValue;

        // nmBenefPF
        $this->nmBenefPF->setupEditAttributes();
        $this->nmBenefPF->EditCustomAttributes = "";
        if (!$this->nmBenefPF->Raw) {
            $this->nmBenefPF->CurrentValue = HtmlDecode($this->nmBenefPF->CurrentValue);
        }
        $this->nmBenefPF->EditValue = $this->nmBenefPF->CurrentValue;

        // nmInstitBenefPF
        $this->nmInstitBenefPF->setupEditAttributes();
        $this->nmInstitBenefPF->EditCustomAttributes = "";
        $this->nmInstitBenefPF->EditValue = $this->nmInstitBenefPF->CurrentValue;

        // nmLocalBenefPF
        $this->nmLocalBenefPF->setupEditAttributes();
        $this->nmLocalBenefPF->EditCustomAttributes = "";
        if (!$this->nmLocalBenefPF->Raw) {
            $this->nmLocalBenefPF->CurrentValue = HtmlDecode($this->nmLocalBenefPF->CurrentValue);
        }
        $this->nmLocalBenefPF->EditValue = $this->nmLocalBenefPF->CurrentValue;

        // nmInstitBenefPJ
        $this->nmInstitBenefPJ->setupEditAttributes();
        $this->nmInstitBenefPJ->EditCustomAttributes = "";
        $this->nmInstitBenefPJ->EditValue = $this->nmInstitBenefPJ->CurrentValue;

        // nmLocalBenefPJ
        $this->nmLocalBenefPJ->setupEditAttributes();
        $this->nmLocalBenefPJ->EditCustomAttributes = "";
        if (!$this->nmLocalBenefPJ->Raw) {
            $this->nmLocalBenefPJ->CurrentValue = HtmlDecode($this->nmLocalBenefPJ->CurrentValue);
        }
        $this->nmLocalBenefPJ->EditValue = $this->nmLocalBenefPJ->CurrentValue;

        // nmSolic
        $this->nmSolic->setupEditAttributes();
        $this->nmSolic->EditCustomAttributes = "";
        if (!$this->nmSolic->Raw) {
            $this->nmSolic->CurrentValue = HtmlDecode($this->nmSolic->CurrentValue);
        }
        $this->nmSolic->EditValue = $this->nmSolic->CurrentValue;

        // nmInstitSolic
        $this->nmInstitSolic->setupEditAttributes();
        $this->nmInstitSolic->EditCustomAttributes = "";
        $this->nmInstitSolic->EditValue = $this->nmInstitSolic->CurrentValue;

        // nmLocalSolic
        $this->nmLocalSolic->setupEditAttributes();
        $this->nmLocalSolic->EditCustomAttributes = "";
        if (!$this->nmLocalSolic->Raw) {
            $this->nmLocalSolic->CurrentValue = HtmlDecode($this->nmLocalSolic->CurrentValue);
        }
        $this->nmLocalSolic->EditValue = $this->nmLocalSolic->CurrentValue;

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

        // beneTipo
        $this->beneTipo->setupEditAttributes();
        $this->beneTipo->EditCustomAttributes = "";
        if (!$this->beneTipo->Raw) {
            $this->beneTipo->CurrentValue = HtmlDecode($this->beneTipo->CurrentValue);
        }
        $this->beneTipo->EditValue = $this->beneTipo->CurrentValue;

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
        $this->benefBolsaMontante->EditValue = $this->benefBolsaMontante->CurrentValue;
        if (strval($this->benefBolsaMontante->EditValue) != "" && is_numeric($this->benefBolsaMontante->EditValue)) {
            $this->benefBolsaMontante->EditValue = FormatNumber($this->benefBolsaMontante->EditValue, null);
        }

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
        $this->benefAuxilioMontante->EditValue = $this->benefAuxilioMontante->CurrentValue;
        if (strval($this->benefAuxilioMontante->EditValue) != "" && is_numeric($this->benefAuxilioMontante->EditValue)) {
            $this->benefAuxilioMontante->EditValue = FormatNumber($this->benefAuxilioMontante->EditValue, null);
        }

        // nmOrient
        $this->nmOrient->setupEditAttributes();
        $this->nmOrient->EditCustomAttributes = "";
        if (!$this->nmOrient->Raw) {
            $this->nmOrient->CurrentValue = HtmlDecode($this->nmOrient->CurrentValue);
        }
        $this->nmOrient->EditValue = $this->nmOrient->CurrentValue;

        // nmInstitOrient
        $this->nmInstitOrient->setupEditAttributes();
        $this->nmInstitOrient->EditCustomAttributes = "";
        $this->nmInstitOrient->EditValue = $this->nmInstitOrient->CurrentValue;

        // nmLocalOrient
        $this->nmLocalOrient->setupEditAttributes();
        $this->nmLocalOrient->EditCustomAttributes = "";
        if (!$this->nmLocalOrient->Raw) {
            $this->nmLocalOrient->CurrentValue = HtmlDecode($this->nmLocalOrient->CurrentValue);
        }
        $this->nmLocalOrient->EditValue = $this->nmLocalOrient->CurrentValue;

        // benefViagemOrigem
        $this->benefViagemOrigem->setupEditAttributes();
        $this->benefViagemOrigem->EditCustomAttributes = "";
        if (!$this->benefViagemOrigem->Raw) {
            $this->benefViagemOrigem->CurrentValue = HtmlDecode($this->benefViagemOrigem->CurrentValue);
        }
        $this->benefViagemOrigem->EditValue = $this->benefViagemOrigem->CurrentValue;

        // benefViagemDestino
        $this->benefViagemDestino->setupEditAttributes();
        $this->benefViagemDestino->EditCustomAttributes = "";
        if (!$this->benefViagemDestino->Raw) {
            $this->benefViagemDestino->CurrentValue = HtmlDecode($this->benefViagemDestino->CurrentValue);
        }
        $this->benefViagemDestino->EditValue = $this->benefViagemDestino->CurrentValue;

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
        $this->benefViagemPassagemValor->EditValue = $this->benefViagemPassagemValor->CurrentValue;
        if (strval($this->benefViagemPassagemValor->EditValue) != "" && is_numeric($this->benefViagemPassagemValor->EditValue)) {
            $this->benefViagemPassagemValor->EditValue = FormatNumber($this->benefViagemPassagemValor->EditValue, null);
        }

        // instit_Visitada
        $this->instit_Visitada->setupEditAttributes();
        $this->instit_Visitada->EditCustomAttributes = "";
        $this->instit_Visitada->EditValue = $this->instit_Visitada->CurrentValue;

        // institVisitada_local
        $this->institVisitada_local->setupEditAttributes();
        $this->institVisitada_local->EditCustomAttributes = "";
        if (!$this->institVisitada_local->Raw) {
            $this->institVisitada_local->CurrentValue = HtmlDecode($this->institVisitada_local->CurrentValue);
        }
        $this->institVisitada_local->EditValue = $this->institVisitada_local->CurrentValue;

        // instit_Ministrante
        $this->instit_Ministrante->setupEditAttributes();
        $this->instit_Ministrante->EditCustomAttributes = "";
        $this->instit_Ministrante->EditValue = $this->instit_Ministrante->CurrentValue;

        // institMinistrante_local
        $this->institMinistrante_local->setupEditAttributes();
        $this->institMinistrante_local->EditCustomAttributes = "";
        if (!$this->institMinistrante_local->Raw) {
            $this->institMinistrante_local->CurrentValue = HtmlDecode($this->institMinistrante_local->CurrentValue);
        }
        $this->institMinistrante_local->EditValue = $this->institMinistrante_local->CurrentValue;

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
                    $doc->exportCaption($this->numeroAta);
                    $doc->exportCaption($this->pagProcesso);
                    $doc->exportCaption($this->numeroProcesso);
                    $doc->exportCaption($this->IDnumeroProcessoPai);
                    $doc->exportCaption($this->comissaoPadrao);
                    $doc->exportCaption($this->setor);
                    $doc->exportCaption($this->nmBenefPF);
                    $doc->exportCaption($this->nmInstitBenefPF);
                    $doc->exportCaption($this->nmLocalBenefPF);
                    $doc->exportCaption($this->nmInstitBenefPJ);
                    $doc->exportCaption($this->nmLocalBenefPJ);
                    $doc->exportCaption($this->nmSolic);
                    $doc->exportCaption($this->nmInstitSolic);
                    $doc->exportCaption($this->nmLocalSolic);
                    $doc->exportCaption($this->benefDeliberacaoTipo);
                    $doc->exportCaption($this->benefDeliberacaoDescricao);
                    $doc->exportCaption($this->beneTipo);
                    $doc->exportCaption($this->benefBolsaCategoria);
                    $doc->exportCaption($this->benefBolsaNivel);
                    $doc->exportCaption($this->benefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->benefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->benefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->nmOrient);
                    $doc->exportCaption($this->nmInstitOrient);
                    $doc->exportCaption($this->nmLocalOrient);
                    $doc->exportCaption($this->benefViagemOrigem);
                    $doc->exportCaption($this->benefViagemDestino);
                    $doc->exportCaption($this->benefViagemTipoTrecho);
                    $doc->exportCaption($this->benefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->instit_Visitada);
                    $doc->exportCaption($this->institVisitada_local);
                    $doc->exportCaption($this->instit_Ministrante);
                    $doc->exportCaption($this->institMinistrante_local);
                } else {
                    $doc->exportCaption($this->idGeral);
                    $doc->exportCaption($this->ano);
                    $doc->exportCaption($this->seqAno);
                    $doc->exportCaption($this->numeroAta);
                    $doc->exportCaption($this->pagProcesso);
                    $doc->exportCaption($this->numeroProcesso);
                    $doc->exportCaption($this->IDnumeroProcessoPai);
                    $doc->exportCaption($this->comissaoPadrao);
                    $doc->exportCaption($this->setor);
                    $doc->exportCaption($this->nmBenefPF);
                    $doc->exportCaption($this->nmLocalBenefPF);
                    $doc->exportCaption($this->nmLocalBenefPJ);
                    $doc->exportCaption($this->nmSolic);
                    $doc->exportCaption($this->nmLocalSolic);
                    $doc->exportCaption($this->benefDeliberacaoTipo);
                    $doc->exportCaption($this->beneTipo);
                    $doc->exportCaption($this->benefBolsaCategoria);
                    $doc->exportCaption($this->benefBolsaNivel);
                    $doc->exportCaption($this->benefAuxilioCategoria);
                    $doc->exportCaption($this->benefAuxilioNomeEvento);
                    $doc->exportCaption($this->benefQuantidade);
                    $doc->exportCaption($this->benefValorMensal);
                    $doc->exportCaption($this->benefComplMensal);
                    $doc->exportCaption($this->benefDuracao);
                    $doc->exportCaption($this->benefBolsaMoeda);
                    $doc->exportCaption($this->benefBolsaMontante);
                    $doc->exportCaption($this->benefAuxilioMoeda);
                    $doc->exportCaption($this->benefAuxilioMontante);
                    $doc->exportCaption($this->nmOrient);
                    $doc->exportCaption($this->nmLocalOrient);
                    $doc->exportCaption($this->benefViagemOrigem);
                    $doc->exportCaption($this->benefViagemDestino);
                    $doc->exportCaption($this->benefViagemTipoTrecho);
                    $doc->exportCaption($this->benefViagemPassagemMoeda);
                    $doc->exportCaption($this->benefViagemPassagemValor);
                    $doc->exportCaption($this->institVisitada_local);
                    $doc->exportCaption($this->institMinistrante_local);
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
                        $doc->exportField($this->numeroAta);
                        $doc->exportField($this->pagProcesso);
                        $doc->exportField($this->numeroProcesso);
                        $doc->exportField($this->IDnumeroProcessoPai);
                        $doc->exportField($this->comissaoPadrao);
                        $doc->exportField($this->setor);
                        $doc->exportField($this->nmBenefPF);
                        $doc->exportField($this->nmInstitBenefPF);
                        $doc->exportField($this->nmLocalBenefPF);
                        $doc->exportField($this->nmInstitBenefPJ);
                        $doc->exportField($this->nmLocalBenefPJ);
                        $doc->exportField($this->nmSolic);
                        $doc->exportField($this->nmInstitSolic);
                        $doc->exportField($this->nmLocalSolic);
                        $doc->exportField($this->benefDeliberacaoTipo);
                        $doc->exportField($this->benefDeliberacaoDescricao);
                        $doc->exportField($this->beneTipo);
                        $doc->exportField($this->benefBolsaCategoria);
                        $doc->exportField($this->benefBolsaNivel);
                        $doc->exportField($this->benefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->benefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->benefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->nmOrient);
                        $doc->exportField($this->nmInstitOrient);
                        $doc->exportField($this->nmLocalOrient);
                        $doc->exportField($this->benefViagemOrigem);
                        $doc->exportField($this->benefViagemDestino);
                        $doc->exportField($this->benefViagemTipoTrecho);
                        $doc->exportField($this->benefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->instit_Visitada);
                        $doc->exportField($this->institVisitada_local);
                        $doc->exportField($this->instit_Ministrante);
                        $doc->exportField($this->institMinistrante_local);
                    } else {
                        $doc->exportField($this->idGeral);
                        $doc->exportField($this->ano);
                        $doc->exportField($this->seqAno);
                        $doc->exportField($this->numeroAta);
                        $doc->exportField($this->pagProcesso);
                        $doc->exportField($this->numeroProcesso);
                        $doc->exportField($this->IDnumeroProcessoPai);
                        $doc->exportField($this->comissaoPadrao);
                        $doc->exportField($this->setor);
                        $doc->exportField($this->nmBenefPF);
                        $doc->exportField($this->nmLocalBenefPF);
                        $doc->exportField($this->nmLocalBenefPJ);
                        $doc->exportField($this->nmSolic);
                        $doc->exportField($this->nmLocalSolic);
                        $doc->exportField($this->benefDeliberacaoTipo);
                        $doc->exportField($this->beneTipo);
                        $doc->exportField($this->benefBolsaCategoria);
                        $doc->exportField($this->benefBolsaNivel);
                        $doc->exportField($this->benefAuxilioCategoria);
                        $doc->exportField($this->benefAuxilioNomeEvento);
                        $doc->exportField($this->benefQuantidade);
                        $doc->exportField($this->benefValorMensal);
                        $doc->exportField($this->benefComplMensal);
                        $doc->exportField($this->benefDuracao);
                        $doc->exportField($this->benefBolsaMoeda);
                        $doc->exportField($this->benefBolsaMontante);
                        $doc->exportField($this->benefAuxilioMoeda);
                        $doc->exportField($this->benefAuxilioMontante);
                        $doc->exportField($this->nmOrient);
                        $doc->exportField($this->nmLocalOrient);
                        $doc->exportField($this->benefViagemOrigem);
                        $doc->exportField($this->benefViagemDestino);
                        $doc->exportField($this->benefViagemTipoTrecho);
                        $doc->exportField($this->benefViagemPassagemMoeda);
                        $doc->exportField($this->benefViagemPassagemValor);
                        $doc->exportField($this->institVisitada_local);
                        $doc->exportField($this->institMinistrante_local);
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
