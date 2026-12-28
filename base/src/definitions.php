<?php

namespace PHPMaker2022\prosoponFNew;

use Slim\Views\PhpRenderer;
use Slim\Csrf\Guard;
use Psr\Container\ContainerInterface;
use Monolog\Logger;
use Monolog\Handler\RotatingFileHandler;
use Doctrine\DBAL\Logging\LoggerChain;
use Doctrine\DBAL\Logging\DebugStack;

return [
    "cache" => function (ContainerInterface $c) {
        return new \Slim\HttpCache\CacheProvider();
    },
    "view" => function (ContainerInterface $c) {
        return new PhpRenderer("views/");
    },
    "flash" => function (ContainerInterface $c) {
        return new \Slim\Flash\Messages();
    },
    "audit" => function (ContainerInterface $c) {
        $logger = new Logger("audit"); // For audit trail
        $logger->pushHandler(new AuditTrailHandler("audit.log"));
        return $logger;
    },
    "log" => function (ContainerInterface $c) {
        global $RELATIVE_PATH;
        $logger = new Logger("log");
        $logger->pushHandler(new RotatingFileHandler($RELATIVE_PATH . "log.log"));
        return $logger;
    },
    "sqllogger" => function (ContainerInterface $c) {
        $loggers = [];
        if (Config("DEBUG")) {
            $loggers[] = $c->get("debugstack");
        }
        return (count($loggers) > 0) ? new LoggerChain($loggers) : null;
    },
    "csrf" => function (ContainerInterface $c) {
        global $ResponseFactory;
        return new Guard($ResponseFactory, Config("CSRF_PREFIX"));
    },
    "debugstack" => \DI\create(DebugStack::class),
    "debugsqllogger" => \DI\create(DebugSqlLogger::class),
    "security" => \DI\create(AdvancedSecurity::class),
    "profile" => \DI\create(UserProfile::class),
    "language" => \DI\create(Language::class),
    "timer" => \DI\create(Timer::class),
    "session" => \DI\create(HttpSession::class),

    // Tables
    "acertoinstn1n2" => \DI\create(Acertoinstn1n2::class),
    "admin" => \DI\create(Admin::class),
    "atualizaBD" => \DI\create(AtualizaBd::class),
    "c_ajax" => \DI\create(CAjax::class),
    "c_cria_filtro_tree" => \DI\create(CCriaFiltroTree::class),
    "c_exibe_filtro" => \DI\create(CExibeFiltro::class),
    "c_exibe_tree" => \DI\create(CExibeTree::class),
    "c_get_instit" => \DI\create(CGetInstit::class),
    "c_info" => \DI\create(CInfo::class),
    "diagrama" => \DI\create(Diagrama::class),
    "estatistica" => \DI\create(Estatistica::class),
    "inicio" => \DI\create(Inicio::class),
    "mast" => \DI\create(Mast::class),
    "p_at_atributo" => \DI\create(PAtAtributo::class),
    "p_be_ata" => \DI\create(PBeAta::class),
    "p_be_beneficio" => \DI\create(PBeBeneficio::class),
    "p_be_comissao_padrao" => \DI\create(PBeComissaoPadrao::class),
    "p_be_localidade_superada" => \DI\create(PBeLocalidadeSuperada::class),
    "p_be_localidade_tree" => \DI\create(PBeLocalidadeTree::class),
    "p_be_localidade_tree_ori" => \DI\create(PBeLocalidadeTreeOri::class),
    "p_be_localidade_uf" => \DI\create(PBeLocalidadeUf::class),
    "p_be_processo" => \DI\create(PBeProcesso::class),
    "p_be_regiao_continente" => \DI\create(PBeRegiaoContinente::class),
    "p_be_setor" => \DI\create(PBeSetor::class),
    "p_be_v_beneficio_semid" => \DI\create(PBeVBeneficioSemid::class),
    "p_be_v_in1_loc1" => \DI\create(PBeVIn1Loc1::class),
    "p_be_v_tipobenef_concat" => \DI\create(PBeVTipobenefConcat::class),
    "p_es_v_ata_processo" => \DI\create(PEsVAtaProcesso::class),
    "p_es_v_ata_processo_aprovado" => \DI\create(PEsVAtaProcessoAprovado::class),
    "p_es_v_auxilio_categoria" => \DI\create(PEsVAuxilioCategoria::class),
    "p_es_v_bolsa_categoria" => \DI\create(PEsVBolsaCategoria::class),
    "p_es_v_bolsa_nivel" => \DI\create(PEsVBolsaNivel::class),
    "p_es_v_resumo" => \DI\create(PEsVResumo::class),
    "p_es_v_tipo_beneficio" => \DI\create(PEsVTipoBeneficio::class),
    "p_es_v_totalprocesso" => \DI\create(PEsVTotalprocesso::class),
    "p_es_v_totalprocesso_aprovado" => \DI\create(PEsVTotalprocessoAprovado::class),
    "p_ex_lattescvs" => \DI\create(PExLattescvs::class),
    "p_ex_planilha" => \DI\create(PExPlanilha::class),
    "p_ge_audit" => \DI\create(PGeAudit::class),
    "p_ge_filtro_tree" => \DI\create(PGeFiltroTree::class),
    "p_ge_log_acerto" => \DI\create(PGeLogAcerto::class),
    "p_ge_nota" => \DI\create(PGeNota::class),
    "p_ge_pein" => \DI\create(PGePein::class),
    "p_ge_usuario" => \DI\create(PGeUsuario::class),
    "p_ge_v_log_acerto" => \DI\create(PGeVLogAcerto::class),
    "p_ge_v_nota_institut" => \DI\create(PGeVNotaInstitut::class),
    "p_in_instituicao_tree" => \DI\create(PInInstituicaoTree::class),
    "p_in_instituicao_tree_ori" => \DI\create(PInInstituicaoTreeOri::class),
    "p_in_superada" => \DI\create(PInSuperada::class),
    "p_pe_area_conhecimento" => \DI\create(PPeAreaConhecimento::class),
    "p_pe_biografia" => \DI\create(PPeBiografia::class),
    "p_pe_institut" => \DI\create(PPeInstitut::class),
    "p_pe_lattes_usp" => \DI\create(PPeLattesUsp::class),
    "p_pe_lattes_validado" => \DI\create(PPeLattesValidado::class),
    "p_pe_pessoa" => \DI\create(PPePessoa::class),
    "p_pe_pessoa_ori" => \DI\create(PPePessoaOri::class),
    "p_pe_superado" => \DI\create(PPeSuperado::class),
    "p_pe_superado_revertido" => \DI\create(PPeSuperadoRevertido::class),
    "p_pe_v_abreviados" => \DI\create(PPeVAbreviados::class),
    "p_pe_v_biografia" => \DI\create(PPeVBiografia::class),
    "p_pe_v_mudada_ori" => \DI\create(PPeVMudadaOri::class),
    "p_pe_v_pessoa_beneficio" => \DI\create(PPeVPessoaBeneficio::class),
    "p_pe_v_pessoa_comissao1" => \DI\create(PPeVPessoaComissao1::class),
    "p_pe_v_pessoa_comissao2" => \DI\create(PPeVPessoaComissao2::class),
    "p_pe_v_pessoa_info" => \DI\create(PPeVPessoaInfo::class),
    "p_pe_v_pessoa_intitut" => \DI\create(PPeVPessoaIntitut::class),
    "p_pe_v_pessoa1termo" => \DI\create(PPeVPessoa1termo::class),
    "p_pe_v_substitui_nome" => \DI\create(PPeVSubstituiNome::class),
    "p_pe_v_superados" => \DI\create(PPeVSuperados::class),
    "p_v_be_local_concat" => \DI\create(PVBeLocalConcat::class),
    "p_v_be_local_id1" => \DI\create(PVBeLocalId1::class),
    "p_v_be_local_n1" => \DI\create(PVBeLocalN1::class),
    "p_v_be_local_substituir" => \DI\create(PVBeLocalSubstituir::class),
    "p_v_in_instituicao_concat" => \DI\create(PVInInstituicaoConcat::class),
    "p_v_in_instituicao_concat2" => \DI\create(PVInInstituicaoConcat2::class),
    "p_v_in_instituicao_id1" => \DI\create(PVInInstituicaoId1::class),
    "p_v_in_instituicao_n1" => \DI\create(PVInInstituicaoN1::class),
    "p_v_in_substitui_institut" => \DI\create(PVInSubstituiInstitut::class),
    "acertoinst" => \DI\create(Acertoinst::class),
    "p_ge_log_acerto_institut" => \DI\create(PGeLogAcertoInstitut::class),
    "p_pe_v_caso3_acerto" => \DI\create(PPeVCaso3Acerto::class),
    "p_pe_v_semelhante3" => \DI\create(PPeVSemelhante3::class),
    "usuario" => \DI\create(Usuario::class),
    "p_pe_commissao_areacon" => \DI\create(PPeCommissaoAreacon::class),
    "p_pe_v_institut2" => \DI\create(PPeVInstitut2::class),
    "p_pe_v_pessoa_comissao3" => \DI\create(PPeVPessoaComissao3::class),
    "contato" => \DI\create(Contato::class),
    "lista_repositorio" => \DI\create(ListaRepositorio::class),
    "cadastros" => \DI\create(Cadastros::class),
    "exportazenodo" => \DI\create(ExportaZenodo::class),
    "acervo" => \DI\create(Acervo::class),
    "biografias_admin" => \DI\create(BiografiasAdmin::class),

    // User table
    "usertable" => \DI\get("p_ge_usuario"),
];
