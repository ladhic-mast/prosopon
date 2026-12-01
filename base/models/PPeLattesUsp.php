<?php

namespace PHPMaker2022\prosoponFNew;

use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\FetchMode;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;

/**
 * Table class for p_pe_lattes_usp
 */
class PPeLattesUsp extends DbTable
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
    public $CriterioDeResolucaoDeNomes;
    public $NomeOriginal;
    public $LinkLattes;
    public $NomeLattes;
    public $CidadeNatal;
    public $DataAtualizacao;
    public $HoraAtualizacao;
    public $EstadoNatal;
    public $Nacionalidade;
    public $PaisNatal;
    public $EstadoEnderecoProfissional;
    public $PaisEnderecoProfissional;
    public $CEP;
    public $CidadeEnderecoProfissional;
    public $CodigoInstituicaoProfissional;
    public $CodigoDepartamento;
    public $NomeDaInstituicao;
    public $CodigoOrgao;
    public $NomeDepartamento;
    public $GrandeArea;
    public $NomeOrgao;
    public $Area;
    public $MaiorFormacaoTitulacao;
    public $SubArea;
    public $InicioTitulacao;
    public $LocalMaiorFormacao;
    public $FimTitulacao;
    public $NomeDoCargoFuncao;
    public $PossuiLivreDocencia;
    public $InicioAtuacao;
    public $LocalAtuacao;
    public $FimAtuacao;
    public $HorasSemanais;
    public $Identificacao;
    public $NumVezesProfessorVisitante;
    public $idLattes16;

    // Page ID
    public $PageID = ""; // To be overridden by subclass

    // Constructor
    public function __construct()
    {
        global $Language, $CurrentLanguage, $CurrentLocale;
        parent::__construct();

        // Language object
        $Language = Container("language");
        $this->TableVar = 'p_pe_lattes_usp';
        $this->TableName = 'p_pe_lattes_usp';
        $this->TableType = 'TABLE';

        // Update Table
        $this->UpdateTable = "`p_pe_lattes_usp`";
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

        // CriterioDeResolucaoDeNomes
        $this->CriterioDeResolucaoDeNomes = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CriterioDeResolucaoDeNomes',
            'CriterioDeResolucaoDeNomes',
            '`CriterioDeResolucaoDeNomes`',
            '`CriterioDeResolucaoDeNomes`',
            3,
            11,
            -1,
            false,
            '`CriterioDeResolucaoDeNomes`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CriterioDeResolucaoDeNomes->InputTextType = "text";
        $this->CriterioDeResolucaoDeNomes->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['CriterioDeResolucaoDeNomes'] = &$this->CriterioDeResolucaoDeNomes;

        // NomeOriginal
        $this->NomeOriginal = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeOriginal',
            'NomeOriginal',
            '`NomeOriginal`',
            '`NomeOriginal`',
            200,
            255,
            -1,
            false,
            '`NomeOriginal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeOriginal->InputTextType = "text";
        $this->Fields['NomeOriginal'] = &$this->NomeOriginal;

        // LinkLattes
        $this->LinkLattes = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_LinkLattes',
            'LinkLattes',
            '`LinkLattes`',
            '`LinkLattes`',
            200,
            255,
            -1,
            false,
            '`LinkLattes`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->LinkLattes->InputTextType = "text";
        $this->Fields['LinkLattes'] = &$this->LinkLattes;

        // NomeLattes
        $this->NomeLattes = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeLattes',
            'NomeLattes',
            '`NomeLattes`',
            '`NomeLattes`',
            200,
            255,
            -1,
            false,
            '`NomeLattes`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeLattes->InputTextType = "text";
        $this->Fields['NomeLattes'] = &$this->NomeLattes;

        // CidadeNatal
        $this->CidadeNatal = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CidadeNatal',
            'CidadeNatal',
            '`CidadeNatal`',
            '`CidadeNatal`',
            200,
            255,
            -1,
            false,
            '`CidadeNatal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CidadeNatal->InputTextType = "text";
        $this->Fields['CidadeNatal'] = &$this->CidadeNatal;

        // DataAtualizacao
        $this->DataAtualizacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_DataAtualizacao',
            'DataAtualizacao',
            '`DataAtualizacao`',
            '`DataAtualizacao`',
            200,
            255,
            -1,
            false,
            '`DataAtualizacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->DataAtualizacao->InputTextType = "text";
        $this->Fields['DataAtualizacao'] = &$this->DataAtualizacao;

        // HoraAtualizacao
        $this->HoraAtualizacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_HoraAtualizacao',
            'HoraAtualizacao',
            '`HoraAtualizacao`',
            '`HoraAtualizacao`',
            200,
            255,
            -1,
            false,
            '`HoraAtualizacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->HoraAtualizacao->InputTextType = "text";
        $this->Fields['HoraAtualizacao'] = &$this->HoraAtualizacao;

        // EstadoNatal
        $this->EstadoNatal = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_EstadoNatal',
            'EstadoNatal',
            '`EstadoNatal`',
            '`EstadoNatal`',
            200,
            255,
            -1,
            false,
            '`EstadoNatal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->EstadoNatal->InputTextType = "text";
        $this->Fields['EstadoNatal'] = &$this->EstadoNatal;

        // Nacionalidade
        $this->Nacionalidade = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_Nacionalidade',
            'Nacionalidade',
            '`Nacionalidade`',
            '`Nacionalidade`',
            200,
            255,
            -1,
            false,
            '`Nacionalidade`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->Nacionalidade->InputTextType = "text";
        $this->Fields['Nacionalidade'] = &$this->Nacionalidade;

        // PaisNatal
        $this->PaisNatal = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_PaisNatal',
            'PaisNatal',
            '`PaisNatal`',
            '`PaisNatal`',
            200,
            255,
            -1,
            false,
            '`PaisNatal`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->PaisNatal->InputTextType = "text";
        $this->Fields['PaisNatal'] = &$this->PaisNatal;

        // EstadoEnderecoProfissional
        $this->EstadoEnderecoProfissional = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_EstadoEnderecoProfissional',
            'EstadoEnderecoProfissional',
            '`EstadoEnderecoProfissional`',
            '`EstadoEnderecoProfissional`',
            200,
            255,
            -1,
            false,
            '`EstadoEnderecoProfissional`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->EstadoEnderecoProfissional->InputTextType = "text";
        $this->Fields['EstadoEnderecoProfissional'] = &$this->EstadoEnderecoProfissional;

        // PaisEnderecoProfissional
        $this->PaisEnderecoProfissional = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_PaisEnderecoProfissional',
            'PaisEnderecoProfissional',
            '`PaisEnderecoProfissional`',
            '`PaisEnderecoProfissional`',
            200,
            255,
            -1,
            false,
            '`PaisEnderecoProfissional`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->PaisEnderecoProfissional->InputTextType = "text";
        $this->Fields['PaisEnderecoProfissional'] = &$this->PaisEnderecoProfissional;

        // CEP
        $this->CEP = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CEP',
            'CEP',
            '`CEP`',
            '`CEP`',
            200,
            255,
            -1,
            false,
            '`CEP`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CEP->InputTextType = "text";
        $this->Fields['CEP'] = &$this->CEP;

        // CidadeEnderecoProfissional
        $this->CidadeEnderecoProfissional = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CidadeEnderecoProfissional',
            'CidadeEnderecoProfissional',
            '`CidadeEnderecoProfissional`',
            '`CidadeEnderecoProfissional`',
            200,
            255,
            -1,
            false,
            '`CidadeEnderecoProfissional`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CidadeEnderecoProfissional->InputTextType = "text";
        $this->Fields['CidadeEnderecoProfissional'] = &$this->CidadeEnderecoProfissional;

        // CodigoInstituicaoProfissional
        $this->CodigoInstituicaoProfissional = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CodigoInstituicaoProfissional',
            'CodigoInstituicaoProfissional',
            '`CodigoInstituicaoProfissional`',
            '`CodigoInstituicaoProfissional`',
            200,
            255,
            -1,
            false,
            '`CodigoInstituicaoProfissional`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CodigoInstituicaoProfissional->InputTextType = "text";
        $this->Fields['CodigoInstituicaoProfissional'] = &$this->CodigoInstituicaoProfissional;

        // CodigoDepartamento
        $this->CodigoDepartamento = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CodigoDepartamento',
            'CodigoDepartamento',
            '`CodigoDepartamento`',
            '`CodigoDepartamento`',
            200,
            255,
            -1,
            false,
            '`CodigoDepartamento`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CodigoDepartamento->InputTextType = "text";
        $this->Fields['CodigoDepartamento'] = &$this->CodigoDepartamento;

        // NomeDaInstituicao
        $this->NomeDaInstituicao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeDaInstituicao',
            'NomeDaInstituicao',
            '`NomeDaInstituicao`',
            '`NomeDaInstituicao`',
            200,
            255,
            -1,
            false,
            '`NomeDaInstituicao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeDaInstituicao->InputTextType = "text";
        $this->Fields['NomeDaInstituicao'] = &$this->NomeDaInstituicao;

        // CodigoOrgao
        $this->CodigoOrgao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_CodigoOrgao',
            'CodigoOrgao',
            '`CodigoOrgao`',
            '`CodigoOrgao`',
            200,
            255,
            -1,
            false,
            '`CodigoOrgao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->CodigoOrgao->InputTextType = "text";
        $this->Fields['CodigoOrgao'] = &$this->CodigoOrgao;

        // NomeDepartamento
        $this->NomeDepartamento = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeDepartamento',
            'NomeDepartamento',
            '`NomeDepartamento`',
            '`NomeDepartamento`',
            200,
            255,
            -1,
            false,
            '`NomeDepartamento`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeDepartamento->InputTextType = "text";
        $this->Fields['NomeDepartamento'] = &$this->NomeDepartamento;

        // GrandeArea
        $this->GrandeArea = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_GrandeArea',
            'GrandeArea',
            '`GrandeArea`',
            '`GrandeArea`',
            200,
            255,
            -1,
            false,
            '`GrandeArea`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->GrandeArea->InputTextType = "text";
        $this->Fields['GrandeArea'] = &$this->GrandeArea;

        // NomeOrgao
        $this->NomeOrgao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeOrgao',
            'NomeOrgao',
            '`NomeOrgao`',
            '`NomeOrgao`',
            200,
            255,
            -1,
            false,
            '`NomeOrgao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeOrgao->InputTextType = "text";
        $this->Fields['NomeOrgao'] = &$this->NomeOrgao;

        // Area
        $this->Area = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_Area',
            'Area',
            '`Area`',
            '`Area`',
            200,
            255,
            -1,
            false,
            '`Area`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->Area->InputTextType = "text";
        $this->Fields['Area'] = &$this->Area;

        // MaiorFormacaoTitulacao
        $this->MaiorFormacaoTitulacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_MaiorFormacaoTitulacao',
            'MaiorFormacaoTitulacao',
            '`MaiorFormacaoTitulacao`',
            '`MaiorFormacaoTitulacao`',
            200,
            255,
            -1,
            false,
            '`MaiorFormacaoTitulacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->MaiorFormacaoTitulacao->InputTextType = "text";
        $this->Fields['MaiorFormacaoTitulacao'] = &$this->MaiorFormacaoTitulacao;

        // SubArea
        $this->SubArea = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_SubArea',
            'SubArea',
            '`SubArea`',
            '`SubArea`',
            200,
            255,
            -1,
            false,
            '`SubArea`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->SubArea->InputTextType = "text";
        $this->Fields['SubArea'] = &$this->SubArea;

        // InicioTitulacao
        $this->InicioTitulacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_InicioTitulacao',
            'InicioTitulacao',
            '`InicioTitulacao`',
            '`InicioTitulacao`',
            200,
            255,
            -1,
            false,
            '`InicioTitulacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->InicioTitulacao->InputTextType = "text";
        $this->Fields['InicioTitulacao'] = &$this->InicioTitulacao;

        // LocalMaiorFormacao
        $this->LocalMaiorFormacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_LocalMaiorFormacao',
            'LocalMaiorFormacao',
            '`LocalMaiorFormacao`',
            '`LocalMaiorFormacao`',
            200,
            255,
            -1,
            false,
            '`LocalMaiorFormacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->LocalMaiorFormacao->InputTextType = "text";
        $this->Fields['LocalMaiorFormacao'] = &$this->LocalMaiorFormacao;

        // FimTitulacao
        $this->FimTitulacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_FimTitulacao',
            'FimTitulacao',
            '`FimTitulacao`',
            '`FimTitulacao`',
            200,
            255,
            -1,
            false,
            '`FimTitulacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->FimTitulacao->InputTextType = "text";
        $this->Fields['FimTitulacao'] = &$this->FimTitulacao;

        // NomeDoCargoFuncao
        $this->NomeDoCargoFuncao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NomeDoCargoFuncao',
            'NomeDoCargoFuncao',
            '`NomeDoCargoFuncao`',
            '`NomeDoCargoFuncao`',
            200,
            255,
            -1,
            false,
            '`NomeDoCargoFuncao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NomeDoCargoFuncao->InputTextType = "text";
        $this->Fields['NomeDoCargoFuncao'] = &$this->NomeDoCargoFuncao;

        // PossuiLivreDocencia
        $this->PossuiLivreDocencia = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_PossuiLivreDocencia',
            'PossuiLivreDocencia',
            '`PossuiLivreDocencia`',
            '`PossuiLivreDocencia`',
            200,
            255,
            -1,
            false,
            '`PossuiLivreDocencia`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->PossuiLivreDocencia->InputTextType = "text";
        $this->Fields['PossuiLivreDocencia'] = &$this->PossuiLivreDocencia;

        // InicioAtuacao
        $this->InicioAtuacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_InicioAtuacao',
            'InicioAtuacao',
            '`InicioAtuacao`',
            '`InicioAtuacao`',
            200,
            255,
            -1,
            false,
            '`InicioAtuacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->InicioAtuacao->InputTextType = "text";
        $this->Fields['InicioAtuacao'] = &$this->InicioAtuacao;

        // LocalAtuacao
        $this->LocalAtuacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_LocalAtuacao',
            'LocalAtuacao',
            '`LocalAtuacao`',
            '`LocalAtuacao`',
            200,
            255,
            -1,
            false,
            '`LocalAtuacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->LocalAtuacao->InputTextType = "text";
        $this->Fields['LocalAtuacao'] = &$this->LocalAtuacao;

        // FimAtuacao
        $this->FimAtuacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_FimAtuacao',
            'FimAtuacao',
            '`FimAtuacao`',
            '`FimAtuacao`',
            200,
            255,
            -1,
            false,
            '`FimAtuacao`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->FimAtuacao->InputTextType = "text";
        $this->Fields['FimAtuacao'] = &$this->FimAtuacao;

        // HorasSemanais
        $this->HorasSemanais = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_HorasSemanais',
            'HorasSemanais',
            '`HorasSemanais`',
            '`HorasSemanais`',
            200,
            255,
            -1,
            false,
            '`HorasSemanais`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->HorasSemanais->InputTextType = "text";
        $this->Fields['HorasSemanais'] = &$this->HorasSemanais;

        // Identificação
        $this->Identificacao = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_Identificacao',
            'Identificação',
            '`Identificação`',
            '`Identificação`',
            3,
            11,
            -1,
            false,
            '`Identificação`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'NO'
        );
        $this->Identificacao->InputTextType = "text";
        $this->Identificacao->IsAutoIncrement = true; // Autoincrement field
        $this->Identificacao->DefaultErrorMessage = $Language->phrase("IncorrectInteger");
        $this->Fields['Identificação'] = &$this->Identificacao;

        // NumVezesProfessorVisitante
        $this->NumVezesProfessorVisitante = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
            'x_NumVezesProfessorVisitante',
            'NumVezesProfessorVisitante',
            '`NumVezesProfessorVisitante`',
            '`NumVezesProfessorVisitante`',
            200,
            255,
            -1,
            false,
            '`NumVezesProfessorVisitante`',
            false,
            false,
            false,
            'FORMATTED TEXT',
            'TEXT'
        );
        $this->NumVezesProfessorVisitante->InputTextType = "text";
        $this->Fields['NumVezesProfessorVisitante'] = &$this->NumVezesProfessorVisitante;

        // idLattes16
        $this->idLattes16 = new DbField(
            'p_pe_lattes_usp',
            'p_pe_lattes_usp',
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
        $this->idLattes16->IsPrimaryKey = true; // Primary key field
        $this->idLattes16->Nullable = false; // NOT NULL field
        $this->Fields['idLattes16'] = &$this->idLattes16;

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
        return ($this->SqlFrom != "") ? $this->SqlFrom : "`p_pe_lattes_usp`";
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
            $this->Identificacao->setDbValue($conn->lastInsertId());
            $rs['Identificação'] = $this->Identificacao->DbValue;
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
            $fldname = 'idLattes16';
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
            if (array_key_exists('idLattes16', $rs)) {
                AddFilter($where, QuotedName('idLattes16', $this->Dbid) . '=' . QuotedValue($rs['idLattes16'], $this->idLattes16->DataType, $this->Dbid));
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
        $this->CriterioDeResolucaoDeNomes->DbValue = $row['CriterioDeResolucaoDeNomes'];
        $this->NomeOriginal->DbValue = $row['NomeOriginal'];
        $this->LinkLattes->DbValue = $row['LinkLattes'];
        $this->NomeLattes->DbValue = $row['NomeLattes'];
        $this->CidadeNatal->DbValue = $row['CidadeNatal'];
        $this->DataAtualizacao->DbValue = $row['DataAtualizacao'];
        $this->HoraAtualizacao->DbValue = $row['HoraAtualizacao'];
        $this->EstadoNatal->DbValue = $row['EstadoNatal'];
        $this->Nacionalidade->DbValue = $row['Nacionalidade'];
        $this->PaisNatal->DbValue = $row['PaisNatal'];
        $this->EstadoEnderecoProfissional->DbValue = $row['EstadoEnderecoProfissional'];
        $this->PaisEnderecoProfissional->DbValue = $row['PaisEnderecoProfissional'];
        $this->CEP->DbValue = $row['CEP'];
        $this->CidadeEnderecoProfissional->DbValue = $row['CidadeEnderecoProfissional'];
        $this->CodigoInstituicaoProfissional->DbValue = $row['CodigoInstituicaoProfissional'];
        $this->CodigoDepartamento->DbValue = $row['CodigoDepartamento'];
        $this->NomeDaInstituicao->DbValue = $row['NomeDaInstituicao'];
        $this->CodigoOrgao->DbValue = $row['CodigoOrgao'];
        $this->NomeDepartamento->DbValue = $row['NomeDepartamento'];
        $this->GrandeArea->DbValue = $row['GrandeArea'];
        $this->NomeOrgao->DbValue = $row['NomeOrgao'];
        $this->Area->DbValue = $row['Area'];
        $this->MaiorFormacaoTitulacao->DbValue = $row['MaiorFormacaoTitulacao'];
        $this->SubArea->DbValue = $row['SubArea'];
        $this->InicioTitulacao->DbValue = $row['InicioTitulacao'];
        $this->LocalMaiorFormacao->DbValue = $row['LocalMaiorFormacao'];
        $this->FimTitulacao->DbValue = $row['FimTitulacao'];
        $this->NomeDoCargoFuncao->DbValue = $row['NomeDoCargoFuncao'];
        $this->PossuiLivreDocencia->DbValue = $row['PossuiLivreDocencia'];
        $this->InicioAtuacao->DbValue = $row['InicioAtuacao'];
        $this->LocalAtuacao->DbValue = $row['LocalAtuacao'];
        $this->FimAtuacao->DbValue = $row['FimAtuacao'];
        $this->HorasSemanais->DbValue = $row['HorasSemanais'];
        $this->Identificacao->DbValue = $row['Identificação'];
        $this->NumVezesProfessorVisitante->DbValue = $row['NumVezesProfessorVisitante'];
        $this->idLattes16->DbValue = $row['idLattes16'];
    }

    // Delete uploaded files
    public function deleteUploadedFiles($row)
    {
        $this->loadDbValues($row);
    }

    // Record filter WHERE clause
    protected function sqlKeyFilter()
    {
        return "`idLattes16` = '@idLattes16@'";
    }

    // Get Key
    public function getKey($current = false)
    {
        $keys = [];
        $val = $current ? $this->idLattes16->CurrentValue : $this->idLattes16->OldValue;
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
                $this->idLattes16->CurrentValue = $keys[0];
            } else {
                $this->idLattes16->OldValue = $keys[0];
            }
        }
    }

    // Get record filter
    public function getRecordFilter($row = null)
    {
        $keyFilter = $this->sqlKeyFilter();
        if (is_array($row)) {
            $val = array_key_exists('idLattes16', $row) ? $row['idLattes16'] : null;
        } else {
            $val = $this->idLattes16->OldValue !== null ? $this->idLattes16->OldValue : $this->idLattes16->CurrentValue;
        }
        if ($val === null) {
            return "0=1"; // Invalid key
        } else {
            $keyFilter = str_replace("@idLattes16@", AdjustSql($val, $this->Dbid), $keyFilter); // Replace key value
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
        return $_SESSION[$name] ?? GetUrl("ppelattesusplist");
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
        if ($pageName == "ppelattesuspview") {
            return $Language->phrase("View");
        } elseif ($pageName == "ppelattesuspedit") {
            return $Language->phrase("Edit");
        } elseif ($pageName == "ppelattesuspadd") {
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
                return "PPeLattesUspView";
            case Config("API_ADD_ACTION"):
                return "PPeLattesUspAdd";
            case Config("API_EDIT_ACTION"):
                return "PPeLattesUspEdit";
            case Config("API_DELETE_ACTION"):
                return "PPeLattesUspDelete";
            case Config("API_LIST_ACTION"):
                return "PPeLattesUspList";
            default:
                return "";
        }
    }

    // List URL
    public function getListUrl()
    {
        return "ppelattesusplist";
    }

    // View URL
    public function getViewUrl($parm = "")
    {
        if ($parm != "") {
            $url = $this->keyUrl("ppelattesuspview", $this->getUrlParm($parm));
        } else {
            $url = $this->keyUrl("ppelattesuspview", $this->getUrlParm(Config("TABLE_SHOW_DETAIL") . "="));
        }
        return $this->addMasterUrl($url);
    }

    // Add URL
    public function getAddUrl($parm = "")
    {
        if ($parm != "") {
            $url = "ppelattesuspadd?" . $this->getUrlParm($parm);
        } else {
            $url = "ppelattesuspadd";
        }
        return $this->addMasterUrl($url);
    }

    // Edit URL
    public function getEditUrl($parm = "")
    {
        $url = $this->keyUrl("ppelattesuspedit", $this->getUrlParm($parm));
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
        $url = $this->keyUrl("ppelattesuspadd", $this->getUrlParm($parm));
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
        return $this->keyUrl("ppelattesuspdelete", $this->getUrlParm());
    }

    // Add master url
    public function addMasterUrl($url)
    {
        return $url;
    }

    public function keyToJson($htmlEncode = false)
    {
        $json = "";
        $json .= "\"idLattes16\":" . JsonEncode($this->idLattes16->CurrentValue, "string");
        $json = "{" . $json . "}";
        if ($htmlEncode) {
            $json = HtmlEncode($json);
        }
        return $json;
    }

    // Add key value to URL
    public function keyUrl($url, $parm = "")
    {
        if ($this->idLattes16->CurrentValue !== null) {
            $url .= "/" . $this->encodeKeyValue($this->idLattes16->CurrentValue);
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
            if (($keyValue = Param("idLattes16") ?? Route("idLattes16")) !== null) {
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
                $this->idLattes16->CurrentValue = $key;
            } else {
                $this->idLattes16->OldValue = $key;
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
        $this->CriterioDeResolucaoDeNomes->setDbValue($row['CriterioDeResolucaoDeNomes']);
        $this->NomeOriginal->setDbValue($row['NomeOriginal']);
        $this->LinkLattes->setDbValue($row['LinkLattes']);
        $this->NomeLattes->setDbValue($row['NomeLattes']);
        $this->CidadeNatal->setDbValue($row['CidadeNatal']);
        $this->DataAtualizacao->setDbValue($row['DataAtualizacao']);
        $this->HoraAtualizacao->setDbValue($row['HoraAtualizacao']);
        $this->EstadoNatal->setDbValue($row['EstadoNatal']);
        $this->Nacionalidade->setDbValue($row['Nacionalidade']);
        $this->PaisNatal->setDbValue($row['PaisNatal']);
        $this->EstadoEnderecoProfissional->setDbValue($row['EstadoEnderecoProfissional']);
        $this->PaisEnderecoProfissional->setDbValue($row['PaisEnderecoProfissional']);
        $this->CEP->setDbValue($row['CEP']);
        $this->CidadeEnderecoProfissional->setDbValue($row['CidadeEnderecoProfissional']);
        $this->CodigoInstituicaoProfissional->setDbValue($row['CodigoInstituicaoProfissional']);
        $this->CodigoDepartamento->setDbValue($row['CodigoDepartamento']);
        $this->NomeDaInstituicao->setDbValue($row['NomeDaInstituicao']);
        $this->CodigoOrgao->setDbValue($row['CodigoOrgao']);
        $this->NomeDepartamento->setDbValue($row['NomeDepartamento']);
        $this->GrandeArea->setDbValue($row['GrandeArea']);
        $this->NomeOrgao->setDbValue($row['NomeOrgao']);
        $this->Area->setDbValue($row['Area']);
        $this->MaiorFormacaoTitulacao->setDbValue($row['MaiorFormacaoTitulacao']);
        $this->SubArea->setDbValue($row['SubArea']);
        $this->InicioTitulacao->setDbValue($row['InicioTitulacao']);
        $this->LocalMaiorFormacao->setDbValue($row['LocalMaiorFormacao']);
        $this->FimTitulacao->setDbValue($row['FimTitulacao']);
        $this->NomeDoCargoFuncao->setDbValue($row['NomeDoCargoFuncao']);
        $this->PossuiLivreDocencia->setDbValue($row['PossuiLivreDocencia']);
        $this->InicioAtuacao->setDbValue($row['InicioAtuacao']);
        $this->LocalAtuacao->setDbValue($row['LocalAtuacao']);
        $this->FimAtuacao->setDbValue($row['FimAtuacao']);
        $this->HorasSemanais->setDbValue($row['HorasSemanais']);
        $this->Identificacao->setDbValue($row['Identificação']);
        $this->NumVezesProfessorVisitante->setDbValue($row['NumVezesProfessorVisitante']);
        $this->idLattes16->setDbValue($row['idLattes16']);
    }

    // Render list row values
    public function renderListRow()
    {
        global $Security, $CurrentLanguage, $Language;

        // Call Row Rendering event
        $this->rowRendering();

        // Common render codes

        // CriterioDeResolucaoDeNomes

        // NomeOriginal

        // LinkLattes

        // NomeLattes

        // CidadeNatal

        // DataAtualizacao

        // HoraAtualizacao

        // EstadoNatal

        // Nacionalidade

        // PaisNatal

        // EstadoEnderecoProfissional

        // PaisEnderecoProfissional

        // CEP

        // CidadeEnderecoProfissional

        // CodigoInstituicaoProfissional

        // CodigoDepartamento

        // NomeDaInstituicao

        // CodigoOrgao

        // NomeDepartamento

        // GrandeArea

        // NomeOrgao

        // Area

        // MaiorFormacaoTitulacao

        // SubArea

        // InicioTitulacao

        // LocalMaiorFormacao

        // FimTitulacao

        // NomeDoCargoFuncao

        // PossuiLivreDocencia

        // InicioAtuacao

        // LocalAtuacao

        // FimAtuacao

        // HorasSemanais

        // Identificação

        // NumVezesProfessorVisitante

        // idLattes16

        // CriterioDeResolucaoDeNomes
        $this->CriterioDeResolucaoDeNomes->ViewValue = $this->CriterioDeResolucaoDeNomes->CurrentValue;
        $this->CriterioDeResolucaoDeNomes->ViewValue = FormatNumber($this->CriterioDeResolucaoDeNomes->ViewValue, $this->CriterioDeResolucaoDeNomes->formatPattern());
        $this->CriterioDeResolucaoDeNomes->ViewCustomAttributes = "";

        // NomeOriginal
        $this->NomeOriginal->ViewValue = $this->NomeOriginal->CurrentValue;
        $this->NomeOriginal->ViewCustomAttributes = "";

        // LinkLattes
        $this->LinkLattes->ViewValue = $this->LinkLattes->CurrentValue;
        $this->LinkLattes->ViewCustomAttributes = "";

        // NomeLattes
        $this->NomeLattes->ViewValue = $this->NomeLattes->CurrentValue;
        $this->NomeLattes->ViewCustomAttributes = "";

        // CidadeNatal
        $this->CidadeNatal->ViewValue = $this->CidadeNatal->CurrentValue;
        $this->CidadeNatal->ViewCustomAttributes = "";

        // DataAtualizacao
        $this->DataAtualizacao->ViewValue = $this->DataAtualizacao->CurrentValue;
        $this->DataAtualizacao->ViewCustomAttributes = "";

        // HoraAtualizacao
        $this->HoraAtualizacao->ViewValue = $this->HoraAtualizacao->CurrentValue;
        $this->HoraAtualizacao->ViewCustomAttributes = "";

        // EstadoNatal
        $this->EstadoNatal->ViewValue = $this->EstadoNatal->CurrentValue;
        $this->EstadoNatal->ViewCustomAttributes = "";

        // Nacionalidade
        $this->Nacionalidade->ViewValue = $this->Nacionalidade->CurrentValue;
        $this->Nacionalidade->ViewCustomAttributes = "";

        // PaisNatal
        $this->PaisNatal->ViewValue = $this->PaisNatal->CurrentValue;
        $this->PaisNatal->ViewCustomAttributes = "";

        // EstadoEnderecoProfissional
        $this->EstadoEnderecoProfissional->ViewValue = $this->EstadoEnderecoProfissional->CurrentValue;
        $this->EstadoEnderecoProfissional->ViewCustomAttributes = "";

        // PaisEnderecoProfissional
        $this->PaisEnderecoProfissional->ViewValue = $this->PaisEnderecoProfissional->CurrentValue;
        $this->PaisEnderecoProfissional->ViewCustomAttributes = "";

        // CEP
        $this->CEP->ViewValue = $this->CEP->CurrentValue;
        $this->CEP->ViewCustomAttributes = "";

        // CidadeEnderecoProfissional
        $this->CidadeEnderecoProfissional->ViewValue = $this->CidadeEnderecoProfissional->CurrentValue;
        $this->CidadeEnderecoProfissional->ViewCustomAttributes = "";

        // CodigoInstituicaoProfissional
        $this->CodigoInstituicaoProfissional->ViewValue = $this->CodigoInstituicaoProfissional->CurrentValue;
        $this->CodigoInstituicaoProfissional->ViewCustomAttributes = "";

        // CodigoDepartamento
        $this->CodigoDepartamento->ViewValue = $this->CodigoDepartamento->CurrentValue;
        $this->CodigoDepartamento->ViewCustomAttributes = "";

        // NomeDaInstituicao
        $this->NomeDaInstituicao->ViewValue = $this->NomeDaInstituicao->CurrentValue;
        $this->NomeDaInstituicao->ViewCustomAttributes = "";

        // CodigoOrgao
        $this->CodigoOrgao->ViewValue = $this->CodigoOrgao->CurrentValue;
        $this->CodigoOrgao->ViewCustomAttributes = "";

        // NomeDepartamento
        $this->NomeDepartamento->ViewValue = $this->NomeDepartamento->CurrentValue;
        $this->NomeDepartamento->ViewCustomAttributes = "";

        // GrandeArea
        $this->GrandeArea->ViewValue = $this->GrandeArea->CurrentValue;
        $this->GrandeArea->ViewCustomAttributes = "";

        // NomeOrgao
        $this->NomeOrgao->ViewValue = $this->NomeOrgao->CurrentValue;
        $this->NomeOrgao->ViewCustomAttributes = "";

        // Area
        $this->Area->ViewValue = $this->Area->CurrentValue;
        $this->Area->ViewCustomAttributes = "";

        // MaiorFormacaoTitulacao
        $this->MaiorFormacaoTitulacao->ViewValue = $this->MaiorFormacaoTitulacao->CurrentValue;
        $this->MaiorFormacaoTitulacao->ViewCustomAttributes = "";

        // SubArea
        $this->SubArea->ViewValue = $this->SubArea->CurrentValue;
        $this->SubArea->ViewCustomAttributes = "";

        // InicioTitulacao
        $this->InicioTitulacao->ViewValue = $this->InicioTitulacao->CurrentValue;
        $this->InicioTitulacao->ViewCustomAttributes = "";

        // LocalMaiorFormacao
        $this->LocalMaiorFormacao->ViewValue = $this->LocalMaiorFormacao->CurrentValue;
        $this->LocalMaiorFormacao->ViewCustomAttributes = "";

        // FimTitulacao
        $this->FimTitulacao->ViewValue = $this->FimTitulacao->CurrentValue;
        $this->FimTitulacao->ViewCustomAttributes = "";

        // NomeDoCargoFuncao
        $this->NomeDoCargoFuncao->ViewValue = $this->NomeDoCargoFuncao->CurrentValue;
        $this->NomeDoCargoFuncao->ViewCustomAttributes = "";

        // PossuiLivreDocencia
        $this->PossuiLivreDocencia->ViewValue = $this->PossuiLivreDocencia->CurrentValue;
        $this->PossuiLivreDocencia->ViewCustomAttributes = "";

        // InicioAtuacao
        $this->InicioAtuacao->ViewValue = $this->InicioAtuacao->CurrentValue;
        $this->InicioAtuacao->ViewCustomAttributes = "";

        // LocalAtuacao
        $this->LocalAtuacao->ViewValue = $this->LocalAtuacao->CurrentValue;
        $this->LocalAtuacao->ViewCustomAttributes = "";

        // FimAtuacao
        $this->FimAtuacao->ViewValue = $this->FimAtuacao->CurrentValue;
        $this->FimAtuacao->ViewCustomAttributes = "";

        // HorasSemanais
        $this->HorasSemanais->ViewValue = $this->HorasSemanais->CurrentValue;
        $this->HorasSemanais->ViewCustomAttributes = "";

        // Identificação
        $this->Identificacao->ViewValue = $this->Identificacao->CurrentValue;
        $this->Identificacao->ViewCustomAttributes = "";

        // NumVezesProfessorVisitante
        $this->NumVezesProfessorVisitante->ViewValue = $this->NumVezesProfessorVisitante->CurrentValue;
        $this->NumVezesProfessorVisitante->ViewCustomAttributes = "";

        // idLattes16
        $this->idLattes16->ViewValue = $this->idLattes16->CurrentValue;
        $this->idLattes16->ViewCustomAttributes = "";

        // CriterioDeResolucaoDeNomes
        $this->CriterioDeResolucaoDeNomes->LinkCustomAttributes = "";
        $this->CriterioDeResolucaoDeNomes->HrefValue = "";
        $this->CriterioDeResolucaoDeNomes->TooltipValue = "";

        // NomeOriginal
        $this->NomeOriginal->LinkCustomAttributes = "";
        $this->NomeOriginal->HrefValue = "";
        $this->NomeOriginal->TooltipValue = "";

        // LinkLattes
        $this->LinkLattes->LinkCustomAttributes = "";
        $this->LinkLattes->HrefValue = "";
        $this->LinkLattes->TooltipValue = "";

        // NomeLattes
        $this->NomeLattes->LinkCustomAttributes = "";
        $this->NomeLattes->HrefValue = "";
        $this->NomeLattes->TooltipValue = "";

        // CidadeNatal
        $this->CidadeNatal->LinkCustomAttributes = "";
        $this->CidadeNatal->HrefValue = "";
        $this->CidadeNatal->TooltipValue = "";

        // DataAtualizacao
        $this->DataAtualizacao->LinkCustomAttributes = "";
        $this->DataAtualizacao->HrefValue = "";
        $this->DataAtualizacao->TooltipValue = "";

        // HoraAtualizacao
        $this->HoraAtualizacao->LinkCustomAttributes = "";
        $this->HoraAtualizacao->HrefValue = "";
        $this->HoraAtualizacao->TooltipValue = "";

        // EstadoNatal
        $this->EstadoNatal->LinkCustomAttributes = "";
        $this->EstadoNatal->HrefValue = "";
        $this->EstadoNatal->TooltipValue = "";

        // Nacionalidade
        $this->Nacionalidade->LinkCustomAttributes = "";
        $this->Nacionalidade->HrefValue = "";
        $this->Nacionalidade->TooltipValue = "";

        // PaisNatal
        $this->PaisNatal->LinkCustomAttributes = "";
        $this->PaisNatal->HrefValue = "";
        $this->PaisNatal->TooltipValue = "";

        // EstadoEnderecoProfissional
        $this->EstadoEnderecoProfissional->LinkCustomAttributes = "";
        $this->EstadoEnderecoProfissional->HrefValue = "";
        $this->EstadoEnderecoProfissional->TooltipValue = "";

        // PaisEnderecoProfissional
        $this->PaisEnderecoProfissional->LinkCustomAttributes = "";
        $this->PaisEnderecoProfissional->HrefValue = "";
        $this->PaisEnderecoProfissional->TooltipValue = "";

        // CEP
        $this->CEP->LinkCustomAttributes = "";
        $this->CEP->HrefValue = "";
        $this->CEP->TooltipValue = "";

        // CidadeEnderecoProfissional
        $this->CidadeEnderecoProfissional->LinkCustomAttributes = "";
        $this->CidadeEnderecoProfissional->HrefValue = "";
        $this->CidadeEnderecoProfissional->TooltipValue = "";

        // CodigoInstituicaoProfissional
        $this->CodigoInstituicaoProfissional->LinkCustomAttributes = "";
        $this->CodigoInstituicaoProfissional->HrefValue = "";
        $this->CodigoInstituicaoProfissional->TooltipValue = "";

        // CodigoDepartamento
        $this->CodigoDepartamento->LinkCustomAttributes = "";
        $this->CodigoDepartamento->HrefValue = "";
        $this->CodigoDepartamento->TooltipValue = "";

        // NomeDaInstituicao
        $this->NomeDaInstituicao->LinkCustomAttributes = "";
        $this->NomeDaInstituicao->HrefValue = "";
        $this->NomeDaInstituicao->TooltipValue = "";

        // CodigoOrgao
        $this->CodigoOrgao->LinkCustomAttributes = "";
        $this->CodigoOrgao->HrefValue = "";
        $this->CodigoOrgao->TooltipValue = "";

        // NomeDepartamento
        $this->NomeDepartamento->LinkCustomAttributes = "";
        $this->NomeDepartamento->HrefValue = "";
        $this->NomeDepartamento->TooltipValue = "";

        // GrandeArea
        $this->GrandeArea->LinkCustomAttributes = "";
        $this->GrandeArea->HrefValue = "";
        $this->GrandeArea->TooltipValue = "";

        // NomeOrgao
        $this->NomeOrgao->LinkCustomAttributes = "";
        $this->NomeOrgao->HrefValue = "";
        $this->NomeOrgao->TooltipValue = "";

        // Area
        $this->Area->LinkCustomAttributes = "";
        $this->Area->HrefValue = "";
        $this->Area->TooltipValue = "";

        // MaiorFormacaoTitulacao
        $this->MaiorFormacaoTitulacao->LinkCustomAttributes = "";
        $this->MaiorFormacaoTitulacao->HrefValue = "";
        $this->MaiorFormacaoTitulacao->TooltipValue = "";

        // SubArea
        $this->SubArea->LinkCustomAttributes = "";
        $this->SubArea->HrefValue = "";
        $this->SubArea->TooltipValue = "";

        // InicioTitulacao
        $this->InicioTitulacao->LinkCustomAttributes = "";
        $this->InicioTitulacao->HrefValue = "";
        $this->InicioTitulacao->TooltipValue = "";

        // LocalMaiorFormacao
        $this->LocalMaiorFormacao->LinkCustomAttributes = "";
        $this->LocalMaiorFormacao->HrefValue = "";
        $this->LocalMaiorFormacao->TooltipValue = "";

        // FimTitulacao
        $this->FimTitulacao->LinkCustomAttributes = "";
        $this->FimTitulacao->HrefValue = "";
        $this->FimTitulacao->TooltipValue = "";

        // NomeDoCargoFuncao
        $this->NomeDoCargoFuncao->LinkCustomAttributes = "";
        $this->NomeDoCargoFuncao->HrefValue = "";
        $this->NomeDoCargoFuncao->TooltipValue = "";

        // PossuiLivreDocencia
        $this->PossuiLivreDocencia->LinkCustomAttributes = "";
        $this->PossuiLivreDocencia->HrefValue = "";
        $this->PossuiLivreDocencia->TooltipValue = "";

        // InicioAtuacao
        $this->InicioAtuacao->LinkCustomAttributes = "";
        $this->InicioAtuacao->HrefValue = "";
        $this->InicioAtuacao->TooltipValue = "";

        // LocalAtuacao
        $this->LocalAtuacao->LinkCustomAttributes = "";
        $this->LocalAtuacao->HrefValue = "";
        $this->LocalAtuacao->TooltipValue = "";

        // FimAtuacao
        $this->FimAtuacao->LinkCustomAttributes = "";
        $this->FimAtuacao->HrefValue = "";
        $this->FimAtuacao->TooltipValue = "";

        // HorasSemanais
        $this->HorasSemanais->LinkCustomAttributes = "";
        $this->HorasSemanais->HrefValue = "";
        $this->HorasSemanais->TooltipValue = "";

        // Identificação
        $this->Identificacao->LinkCustomAttributes = "";
        $this->Identificacao->HrefValue = "";
        $this->Identificacao->TooltipValue = "";

        // NumVezesProfessorVisitante
        $this->NumVezesProfessorVisitante->LinkCustomAttributes = "";
        $this->NumVezesProfessorVisitante->HrefValue = "";
        $this->NumVezesProfessorVisitante->TooltipValue = "";

        // idLattes16
        $this->idLattes16->LinkCustomAttributes = "";
        $this->idLattes16->HrefValue = "";
        $this->idLattes16->TooltipValue = "";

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

        // CriterioDeResolucaoDeNomes
        $this->CriterioDeResolucaoDeNomes->setupEditAttributes();
        $this->CriterioDeResolucaoDeNomes->EditCustomAttributes = "";
        $this->CriterioDeResolucaoDeNomes->EditValue = $this->CriterioDeResolucaoDeNomes->CurrentValue;
        if (strval($this->CriterioDeResolucaoDeNomes->EditValue) != "" && is_numeric($this->CriterioDeResolucaoDeNomes->EditValue)) {
            $this->CriterioDeResolucaoDeNomes->EditValue = FormatNumber($this->CriterioDeResolucaoDeNomes->EditValue, null);
        }

        // NomeOriginal
        $this->NomeOriginal->setupEditAttributes();
        $this->NomeOriginal->EditCustomAttributes = "";
        if (!$this->NomeOriginal->Raw) {
            $this->NomeOriginal->CurrentValue = HtmlDecode($this->NomeOriginal->CurrentValue);
        }
        $this->NomeOriginal->EditValue = $this->NomeOriginal->CurrentValue;

        // LinkLattes
        $this->LinkLattes->setupEditAttributes();
        $this->LinkLattes->EditCustomAttributes = "";
        if (!$this->LinkLattes->Raw) {
            $this->LinkLattes->CurrentValue = HtmlDecode($this->LinkLattes->CurrentValue);
        }
        $this->LinkLattes->EditValue = $this->LinkLattes->CurrentValue;

        // NomeLattes
        $this->NomeLattes->setupEditAttributes();
        $this->NomeLattes->EditCustomAttributes = "";
        if (!$this->NomeLattes->Raw) {
            $this->NomeLattes->CurrentValue = HtmlDecode($this->NomeLattes->CurrentValue);
        }
        $this->NomeLattes->EditValue = $this->NomeLattes->CurrentValue;

        // CidadeNatal
        $this->CidadeNatal->setupEditAttributes();
        $this->CidadeNatal->EditCustomAttributes = "";
        if (!$this->CidadeNatal->Raw) {
            $this->CidadeNatal->CurrentValue = HtmlDecode($this->CidadeNatal->CurrentValue);
        }
        $this->CidadeNatal->EditValue = $this->CidadeNatal->CurrentValue;

        // DataAtualizacao
        $this->DataAtualizacao->setupEditAttributes();
        $this->DataAtualizacao->EditCustomAttributes = "";
        if (!$this->DataAtualizacao->Raw) {
            $this->DataAtualizacao->CurrentValue = HtmlDecode($this->DataAtualizacao->CurrentValue);
        }
        $this->DataAtualizacao->EditValue = $this->DataAtualizacao->CurrentValue;

        // HoraAtualizacao
        $this->HoraAtualizacao->setupEditAttributes();
        $this->HoraAtualizacao->EditCustomAttributes = "";
        if (!$this->HoraAtualizacao->Raw) {
            $this->HoraAtualizacao->CurrentValue = HtmlDecode($this->HoraAtualizacao->CurrentValue);
        }
        $this->HoraAtualizacao->EditValue = $this->HoraAtualizacao->CurrentValue;

        // EstadoNatal
        $this->EstadoNatal->setupEditAttributes();
        $this->EstadoNatal->EditCustomAttributes = "";
        if (!$this->EstadoNatal->Raw) {
            $this->EstadoNatal->CurrentValue = HtmlDecode($this->EstadoNatal->CurrentValue);
        }
        $this->EstadoNatal->EditValue = $this->EstadoNatal->CurrentValue;

        // Nacionalidade
        $this->Nacionalidade->setupEditAttributes();
        $this->Nacionalidade->EditCustomAttributes = "";
        if (!$this->Nacionalidade->Raw) {
            $this->Nacionalidade->CurrentValue = HtmlDecode($this->Nacionalidade->CurrentValue);
        }
        $this->Nacionalidade->EditValue = $this->Nacionalidade->CurrentValue;

        // PaisNatal
        $this->PaisNatal->setupEditAttributes();
        $this->PaisNatal->EditCustomAttributes = "";
        if (!$this->PaisNatal->Raw) {
            $this->PaisNatal->CurrentValue = HtmlDecode($this->PaisNatal->CurrentValue);
        }
        $this->PaisNatal->EditValue = $this->PaisNatal->CurrentValue;

        // EstadoEnderecoProfissional
        $this->EstadoEnderecoProfissional->setupEditAttributes();
        $this->EstadoEnderecoProfissional->EditCustomAttributes = "";
        if (!$this->EstadoEnderecoProfissional->Raw) {
            $this->EstadoEnderecoProfissional->CurrentValue = HtmlDecode($this->EstadoEnderecoProfissional->CurrentValue);
        }
        $this->EstadoEnderecoProfissional->EditValue = $this->EstadoEnderecoProfissional->CurrentValue;

        // PaisEnderecoProfissional
        $this->PaisEnderecoProfissional->setupEditAttributes();
        $this->PaisEnderecoProfissional->EditCustomAttributes = "";
        if (!$this->PaisEnderecoProfissional->Raw) {
            $this->PaisEnderecoProfissional->CurrentValue = HtmlDecode($this->PaisEnderecoProfissional->CurrentValue);
        }
        $this->PaisEnderecoProfissional->EditValue = $this->PaisEnderecoProfissional->CurrentValue;

        // CEP
        $this->CEP->setupEditAttributes();
        $this->CEP->EditCustomAttributes = "";
        if (!$this->CEP->Raw) {
            $this->CEP->CurrentValue = HtmlDecode($this->CEP->CurrentValue);
        }
        $this->CEP->EditValue = $this->CEP->CurrentValue;

        // CidadeEnderecoProfissional
        $this->CidadeEnderecoProfissional->setupEditAttributes();
        $this->CidadeEnderecoProfissional->EditCustomAttributes = "";
        if (!$this->CidadeEnderecoProfissional->Raw) {
            $this->CidadeEnderecoProfissional->CurrentValue = HtmlDecode($this->CidadeEnderecoProfissional->CurrentValue);
        }
        $this->CidadeEnderecoProfissional->EditValue = $this->CidadeEnderecoProfissional->CurrentValue;

        // CodigoInstituicaoProfissional
        $this->CodigoInstituicaoProfissional->setupEditAttributes();
        $this->CodigoInstituicaoProfissional->EditCustomAttributes = "";
        if (!$this->CodigoInstituicaoProfissional->Raw) {
            $this->CodigoInstituicaoProfissional->CurrentValue = HtmlDecode($this->CodigoInstituicaoProfissional->CurrentValue);
        }
        $this->CodigoInstituicaoProfissional->EditValue = $this->CodigoInstituicaoProfissional->CurrentValue;

        // CodigoDepartamento
        $this->CodigoDepartamento->setupEditAttributes();
        $this->CodigoDepartamento->EditCustomAttributes = "";
        if (!$this->CodigoDepartamento->Raw) {
            $this->CodigoDepartamento->CurrentValue = HtmlDecode($this->CodigoDepartamento->CurrentValue);
        }
        $this->CodigoDepartamento->EditValue = $this->CodigoDepartamento->CurrentValue;

        // NomeDaInstituicao
        $this->NomeDaInstituicao->setupEditAttributes();
        $this->NomeDaInstituicao->EditCustomAttributes = "";
        if (!$this->NomeDaInstituicao->Raw) {
            $this->NomeDaInstituicao->CurrentValue = HtmlDecode($this->NomeDaInstituicao->CurrentValue);
        }
        $this->NomeDaInstituicao->EditValue = $this->NomeDaInstituicao->CurrentValue;

        // CodigoOrgao
        $this->CodigoOrgao->setupEditAttributes();
        $this->CodigoOrgao->EditCustomAttributes = "";
        if (!$this->CodigoOrgao->Raw) {
            $this->CodigoOrgao->CurrentValue = HtmlDecode($this->CodigoOrgao->CurrentValue);
        }
        $this->CodigoOrgao->EditValue = $this->CodigoOrgao->CurrentValue;

        // NomeDepartamento
        $this->NomeDepartamento->setupEditAttributes();
        $this->NomeDepartamento->EditCustomAttributes = "";
        if (!$this->NomeDepartamento->Raw) {
            $this->NomeDepartamento->CurrentValue = HtmlDecode($this->NomeDepartamento->CurrentValue);
        }
        $this->NomeDepartamento->EditValue = $this->NomeDepartamento->CurrentValue;

        // GrandeArea
        $this->GrandeArea->setupEditAttributes();
        $this->GrandeArea->EditCustomAttributes = "";
        if (!$this->GrandeArea->Raw) {
            $this->GrandeArea->CurrentValue = HtmlDecode($this->GrandeArea->CurrentValue);
        }
        $this->GrandeArea->EditValue = $this->GrandeArea->CurrentValue;

        // NomeOrgao
        $this->NomeOrgao->setupEditAttributes();
        $this->NomeOrgao->EditCustomAttributes = "";
        if (!$this->NomeOrgao->Raw) {
            $this->NomeOrgao->CurrentValue = HtmlDecode($this->NomeOrgao->CurrentValue);
        }
        $this->NomeOrgao->EditValue = $this->NomeOrgao->CurrentValue;

        // Area
        $this->Area->setupEditAttributes();
        $this->Area->EditCustomAttributes = "";
        if (!$this->Area->Raw) {
            $this->Area->CurrentValue = HtmlDecode($this->Area->CurrentValue);
        }
        $this->Area->EditValue = $this->Area->CurrentValue;

        // MaiorFormacaoTitulacao
        $this->MaiorFormacaoTitulacao->setupEditAttributes();
        $this->MaiorFormacaoTitulacao->EditCustomAttributes = "";
        if (!$this->MaiorFormacaoTitulacao->Raw) {
            $this->MaiorFormacaoTitulacao->CurrentValue = HtmlDecode($this->MaiorFormacaoTitulacao->CurrentValue);
        }
        $this->MaiorFormacaoTitulacao->EditValue = $this->MaiorFormacaoTitulacao->CurrentValue;

        // SubArea
        $this->SubArea->setupEditAttributes();
        $this->SubArea->EditCustomAttributes = "";
        if (!$this->SubArea->Raw) {
            $this->SubArea->CurrentValue = HtmlDecode($this->SubArea->CurrentValue);
        }
        $this->SubArea->EditValue = $this->SubArea->CurrentValue;

        // InicioTitulacao
        $this->InicioTitulacao->setupEditAttributes();
        $this->InicioTitulacao->EditCustomAttributes = "";
        if (!$this->InicioTitulacao->Raw) {
            $this->InicioTitulacao->CurrentValue = HtmlDecode($this->InicioTitulacao->CurrentValue);
        }
        $this->InicioTitulacao->EditValue = $this->InicioTitulacao->CurrentValue;

        // LocalMaiorFormacao
        $this->LocalMaiorFormacao->setupEditAttributes();
        $this->LocalMaiorFormacao->EditCustomAttributes = "";
        if (!$this->LocalMaiorFormacao->Raw) {
            $this->LocalMaiorFormacao->CurrentValue = HtmlDecode($this->LocalMaiorFormacao->CurrentValue);
        }
        $this->LocalMaiorFormacao->EditValue = $this->LocalMaiorFormacao->CurrentValue;

        // FimTitulacao
        $this->FimTitulacao->setupEditAttributes();
        $this->FimTitulacao->EditCustomAttributes = "";
        if (!$this->FimTitulacao->Raw) {
            $this->FimTitulacao->CurrentValue = HtmlDecode($this->FimTitulacao->CurrentValue);
        }
        $this->FimTitulacao->EditValue = $this->FimTitulacao->CurrentValue;

        // NomeDoCargoFuncao
        $this->NomeDoCargoFuncao->setupEditAttributes();
        $this->NomeDoCargoFuncao->EditCustomAttributes = "";
        if (!$this->NomeDoCargoFuncao->Raw) {
            $this->NomeDoCargoFuncao->CurrentValue = HtmlDecode($this->NomeDoCargoFuncao->CurrentValue);
        }
        $this->NomeDoCargoFuncao->EditValue = $this->NomeDoCargoFuncao->CurrentValue;

        // PossuiLivreDocencia
        $this->PossuiLivreDocencia->setupEditAttributes();
        $this->PossuiLivreDocencia->EditCustomAttributes = "";
        if (!$this->PossuiLivreDocencia->Raw) {
            $this->PossuiLivreDocencia->CurrentValue = HtmlDecode($this->PossuiLivreDocencia->CurrentValue);
        }
        $this->PossuiLivreDocencia->EditValue = $this->PossuiLivreDocencia->CurrentValue;

        // InicioAtuacao
        $this->InicioAtuacao->setupEditAttributes();
        $this->InicioAtuacao->EditCustomAttributes = "";
        if (!$this->InicioAtuacao->Raw) {
            $this->InicioAtuacao->CurrentValue = HtmlDecode($this->InicioAtuacao->CurrentValue);
        }
        $this->InicioAtuacao->EditValue = $this->InicioAtuacao->CurrentValue;

        // LocalAtuacao
        $this->LocalAtuacao->setupEditAttributes();
        $this->LocalAtuacao->EditCustomAttributes = "";
        if (!$this->LocalAtuacao->Raw) {
            $this->LocalAtuacao->CurrentValue = HtmlDecode($this->LocalAtuacao->CurrentValue);
        }
        $this->LocalAtuacao->EditValue = $this->LocalAtuacao->CurrentValue;

        // FimAtuacao
        $this->FimAtuacao->setupEditAttributes();
        $this->FimAtuacao->EditCustomAttributes = "";
        if (!$this->FimAtuacao->Raw) {
            $this->FimAtuacao->CurrentValue = HtmlDecode($this->FimAtuacao->CurrentValue);
        }
        $this->FimAtuacao->EditValue = $this->FimAtuacao->CurrentValue;

        // HorasSemanais
        $this->HorasSemanais->setupEditAttributes();
        $this->HorasSemanais->EditCustomAttributes = "";
        if (!$this->HorasSemanais->Raw) {
            $this->HorasSemanais->CurrentValue = HtmlDecode($this->HorasSemanais->CurrentValue);
        }
        $this->HorasSemanais->EditValue = $this->HorasSemanais->CurrentValue;

        // Identificação
        $this->Identificacao->setupEditAttributes();
        $this->Identificacao->EditCustomAttributes = "";
        $this->Identificacao->EditValue = $this->Identificacao->CurrentValue;
        if (strval($this->Identificacao->EditValue) != "" && is_numeric($this->Identificacao->EditValue)) {
            $this->Identificacao->EditValue = $this->Identificacao->EditValue;
        }

        // NumVezesProfessorVisitante
        $this->NumVezesProfessorVisitante->setupEditAttributes();
        $this->NumVezesProfessorVisitante->EditCustomAttributes = "";
        if (!$this->NumVezesProfessorVisitante->Raw) {
            $this->NumVezesProfessorVisitante->CurrentValue = HtmlDecode($this->NumVezesProfessorVisitante->CurrentValue);
        }
        $this->NumVezesProfessorVisitante->EditValue = $this->NumVezesProfessorVisitante->CurrentValue;

        // idLattes16
        $this->idLattes16->setupEditAttributes();
        $this->idLattes16->EditCustomAttributes = "";
        if (!$this->idLattes16->Raw) {
            $this->idLattes16->CurrentValue = HtmlDecode($this->idLattes16->CurrentValue);
        }
        $this->idLattes16->EditValue = $this->idLattes16->CurrentValue;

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
                    $doc->exportCaption($this->CriterioDeResolucaoDeNomes);
                    $doc->exportCaption($this->NomeOriginal);
                    $doc->exportCaption($this->LinkLattes);
                    $doc->exportCaption($this->NomeLattes);
                    $doc->exportCaption($this->CidadeNatal);
                    $doc->exportCaption($this->DataAtualizacao);
                    $doc->exportCaption($this->HoraAtualizacao);
                    $doc->exportCaption($this->EstadoNatal);
                    $doc->exportCaption($this->Nacionalidade);
                    $doc->exportCaption($this->PaisNatal);
                    $doc->exportCaption($this->EstadoEnderecoProfissional);
                    $doc->exportCaption($this->PaisEnderecoProfissional);
                    $doc->exportCaption($this->CEP);
                    $doc->exportCaption($this->CidadeEnderecoProfissional);
                    $doc->exportCaption($this->CodigoInstituicaoProfissional);
                    $doc->exportCaption($this->CodigoDepartamento);
                    $doc->exportCaption($this->NomeDaInstituicao);
                    $doc->exportCaption($this->CodigoOrgao);
                    $doc->exportCaption($this->NomeDepartamento);
                    $doc->exportCaption($this->GrandeArea);
                    $doc->exportCaption($this->NomeOrgao);
                    $doc->exportCaption($this->Area);
                    $doc->exportCaption($this->MaiorFormacaoTitulacao);
                    $doc->exportCaption($this->SubArea);
                    $doc->exportCaption($this->InicioTitulacao);
                    $doc->exportCaption($this->LocalMaiorFormacao);
                    $doc->exportCaption($this->FimTitulacao);
                    $doc->exportCaption($this->NomeDoCargoFuncao);
                    $doc->exportCaption($this->PossuiLivreDocencia);
                    $doc->exportCaption($this->InicioAtuacao);
                    $doc->exportCaption($this->LocalAtuacao);
                    $doc->exportCaption($this->FimAtuacao);
                    $doc->exportCaption($this->HorasSemanais);
                    $doc->exportCaption($this->Identificacao);
                    $doc->exportCaption($this->NumVezesProfessorVisitante);
                    $doc->exportCaption($this->idLattes16);
                } else {
                    $doc->exportCaption($this->CriterioDeResolucaoDeNomes);
                    $doc->exportCaption($this->NomeOriginal);
                    $doc->exportCaption($this->LinkLattes);
                    $doc->exportCaption($this->NomeLattes);
                    $doc->exportCaption($this->CidadeNatal);
                    $doc->exportCaption($this->DataAtualizacao);
                    $doc->exportCaption($this->HoraAtualizacao);
                    $doc->exportCaption($this->EstadoNatal);
                    $doc->exportCaption($this->Nacionalidade);
                    $doc->exportCaption($this->PaisNatal);
                    $doc->exportCaption($this->EstadoEnderecoProfissional);
                    $doc->exportCaption($this->PaisEnderecoProfissional);
                    $doc->exportCaption($this->CEP);
                    $doc->exportCaption($this->CidadeEnderecoProfissional);
                    $doc->exportCaption($this->CodigoInstituicaoProfissional);
                    $doc->exportCaption($this->CodigoDepartamento);
                    $doc->exportCaption($this->NomeDaInstituicao);
                    $doc->exportCaption($this->CodigoOrgao);
                    $doc->exportCaption($this->NomeDepartamento);
                    $doc->exportCaption($this->GrandeArea);
                    $doc->exportCaption($this->NomeOrgao);
                    $doc->exportCaption($this->Area);
                    $doc->exportCaption($this->MaiorFormacaoTitulacao);
                    $doc->exportCaption($this->SubArea);
                    $doc->exportCaption($this->InicioTitulacao);
                    $doc->exportCaption($this->LocalMaiorFormacao);
                    $doc->exportCaption($this->FimTitulacao);
                    $doc->exportCaption($this->NomeDoCargoFuncao);
                    $doc->exportCaption($this->PossuiLivreDocencia);
                    $doc->exportCaption($this->InicioAtuacao);
                    $doc->exportCaption($this->LocalAtuacao);
                    $doc->exportCaption($this->FimAtuacao);
                    $doc->exportCaption($this->HorasSemanais);
                    $doc->exportCaption($this->Identificacao);
                    $doc->exportCaption($this->NumVezesProfessorVisitante);
                    $doc->exportCaption($this->idLattes16);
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
                        $doc->exportField($this->CriterioDeResolucaoDeNomes);
                        $doc->exportField($this->NomeOriginal);
                        $doc->exportField($this->LinkLattes);
                        $doc->exportField($this->NomeLattes);
                        $doc->exportField($this->CidadeNatal);
                        $doc->exportField($this->DataAtualizacao);
                        $doc->exportField($this->HoraAtualizacao);
                        $doc->exportField($this->EstadoNatal);
                        $doc->exportField($this->Nacionalidade);
                        $doc->exportField($this->PaisNatal);
                        $doc->exportField($this->EstadoEnderecoProfissional);
                        $doc->exportField($this->PaisEnderecoProfissional);
                        $doc->exportField($this->CEP);
                        $doc->exportField($this->CidadeEnderecoProfissional);
                        $doc->exportField($this->CodigoInstituicaoProfissional);
                        $doc->exportField($this->CodigoDepartamento);
                        $doc->exportField($this->NomeDaInstituicao);
                        $doc->exportField($this->CodigoOrgao);
                        $doc->exportField($this->NomeDepartamento);
                        $doc->exportField($this->GrandeArea);
                        $doc->exportField($this->NomeOrgao);
                        $doc->exportField($this->Area);
                        $doc->exportField($this->MaiorFormacaoTitulacao);
                        $doc->exportField($this->SubArea);
                        $doc->exportField($this->InicioTitulacao);
                        $doc->exportField($this->LocalMaiorFormacao);
                        $doc->exportField($this->FimTitulacao);
                        $doc->exportField($this->NomeDoCargoFuncao);
                        $doc->exportField($this->PossuiLivreDocencia);
                        $doc->exportField($this->InicioAtuacao);
                        $doc->exportField($this->LocalAtuacao);
                        $doc->exportField($this->FimAtuacao);
                        $doc->exportField($this->HorasSemanais);
                        $doc->exportField($this->Identificacao);
                        $doc->exportField($this->NumVezesProfessorVisitante);
                        $doc->exportField($this->idLattes16);
                    } else {
                        $doc->exportField($this->CriterioDeResolucaoDeNomes);
                        $doc->exportField($this->NomeOriginal);
                        $doc->exportField($this->LinkLattes);
                        $doc->exportField($this->NomeLattes);
                        $doc->exportField($this->CidadeNatal);
                        $doc->exportField($this->DataAtualizacao);
                        $doc->exportField($this->HoraAtualizacao);
                        $doc->exportField($this->EstadoNatal);
                        $doc->exportField($this->Nacionalidade);
                        $doc->exportField($this->PaisNatal);
                        $doc->exportField($this->EstadoEnderecoProfissional);
                        $doc->exportField($this->PaisEnderecoProfissional);
                        $doc->exportField($this->CEP);
                        $doc->exportField($this->CidadeEnderecoProfissional);
                        $doc->exportField($this->CodigoInstituicaoProfissional);
                        $doc->exportField($this->CodigoDepartamento);
                        $doc->exportField($this->NomeDaInstituicao);
                        $doc->exportField($this->CodigoOrgao);
                        $doc->exportField($this->NomeDepartamento);
                        $doc->exportField($this->GrandeArea);
                        $doc->exportField($this->NomeOrgao);
                        $doc->exportField($this->Area);
                        $doc->exportField($this->MaiorFormacaoTitulacao);
                        $doc->exportField($this->SubArea);
                        $doc->exportField($this->InicioTitulacao);
                        $doc->exportField($this->LocalMaiorFormacao);
                        $doc->exportField($this->FimTitulacao);
                        $doc->exportField($this->NomeDoCargoFuncao);
                        $doc->exportField($this->PossuiLivreDocencia);
                        $doc->exportField($this->InicioAtuacao);
                        $doc->exportField($this->LocalAtuacao);
                        $doc->exportField($this->FimAtuacao);
                        $doc->exportField($this->HorasSemanais);
                        $doc->exportField($this->Identificacao);
                        $doc->exportField($this->NumVezesProfessorVisitante);
                        $doc->exportField($this->idLattes16);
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
        $table = 'p_pe_lattes_usp';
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
        $table = 'p_pe_lattes_usp';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idLattes16'];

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
        $table = 'p_pe_lattes_usp';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rsold['idLattes16'];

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
        $table = 'p_pe_lattes_usp';

        // Get key value
        $key = "";
        if ($key != "") {
            $key .= Config("COMPOSITE_KEY_SEPARATOR");
        }
        $key .= $rs['idLattes16'];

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
        $this->LinkLattes->ViewValue="<a target='_blank' href='" . $this->LinkLattes->CurrentValue . "'>Acesso ao Lattes</a>";
    }

    // User ID Filtering event
    public function userIdFiltering(&$filter)
    {
        // Enter your code here
    }
}
