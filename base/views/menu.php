<?php

namespace PHPMaker2022\prosoponFNew;

// Menu Language
if ($Language && function_exists(PROJECT_NAMESPACE . "Config") && $Language->LanguageFolder == Config("LANGUAGE_FOLDER")) {
    $MenuRelativePath = "";
    $MenuLanguage = &$Language;
} else { // Compat reports
    $LANGUAGE_FOLDER = "../lang/";
    $MenuRelativePath = "../";
    $MenuLanguage = Container("language");
}

// Navbar menu
$topMenu = new Menu("navbar", true, true);
$topMenu->addMenuItem(25, "mi_admin", $MenuLanguage->MenuPhrase("25", "MenuText"), $MenuRelativePath . "admin", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}admin.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(900, "mi_cadastros", $MenuLanguage->MenuPhrase("900", "MenuText"), $MenuRelativePath . "cadastros", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}cadastros.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(901, "mi_acervo", $MenuLanguage->MenuPhrase("901", "MenuText"), $MenuRelativePath . "acervo", -1, "", IsLoggedIn() && AllowAdd('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo'), false, false, "", "", true, false);
$topMenu->addMenuItem(902, "mi_biografias", $MenuLanguage->MenuPhrase("902", "MenuText"), $MenuRelativePath . "biografiasadmin", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}biografias_admin.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(903, "mi_exportazenodo", $MenuLanguage->MenuPhrase("903", "MenuText"), $MenuRelativePath . "exportazenodo", -1, "", IsAdmin() && AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}exportazenodo.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(241, "mci_Tabelas_principais", $MenuLanguage->MenuPhrase("241", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(52, "mci_Sobre_pessoas", $MenuLanguage->MenuPhrase("52", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(10, "mi_p_pe_pessoa", $MenuLanguage->MenuPhrase("10", "MenuText"), $MenuRelativePath . "ppepessoalist", 52, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_pessoa'), false, false, "", "", true, false);
$topMenu->addMenuItem(26, "mi_p_pe_v_substitui_nome", $MenuLanguage->MenuPhrase("26", "MenuText"), $MenuRelativePath . "ppevsubstituinomelist", 52, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_substitui_nome'), false, false, "", "", true, false);
$topMenu->addMenuItem(54, "mi_p_pe_v_superados", $MenuLanguage->MenuPhrase("54", "MenuText"), $MenuRelativePath . "ppevsuperadoslist", 26, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_superados'), false, false, "", "", true, false);
$topMenu->addMenuItem(108, "mci_Dados_dos_processos", $MenuLanguage->MenuPhrase("108", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(11, "mi_p_be_ata", $MenuLanguage->MenuPhrase("11", "MenuText"), $MenuRelativePath . "pbeatalist", 108, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_ata'), false, false, "", "", true, false);
$topMenu->addMenuItem(12, "mi_p_be_processo", $MenuLanguage->MenuPhrase("12", "MenuText"), $MenuRelativePath . "pbeprocessolist", 108, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo'), false, false, "", "", true, false);
$topMenu->addMenuItem(210, "mci_Sobre_benefícios", $MenuLanguage->MenuPhrase("210", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(83, "mi_p_be_beneficio", $MenuLanguage->MenuPhrase("83", "MenuText"), $MenuRelativePath . "pbebeneficiolist", 210, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_beneficio'), false, false, "", "", true, false);
$topMenu->addMenuItem(6, "mi_p_be_v_beneficio_semid", $MenuLanguage->MenuPhrase("6", "MenuText"), $MenuRelativePath . "pbevbeneficiosemidlist", 210, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_v_beneficio_semid'), false, false, "", "", true, false);
$topMenu->addMenuItem(160, "mci_Sobre_instituições", $MenuLanguage->MenuPhrase("160", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(13, "mi_p_v_in_instituicao_concat", $MenuLanguage->MenuPhrase("13", "MenuText"), $MenuRelativePath . "pvininstituicaoconcatlist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_in_instituicao_concat'), false, false, "", "", true, false);
$topMenu->addMenuItem(138, "mi_p_in_instituicao_tree", $MenuLanguage->MenuPhrase("138", "MenuText"), $MenuRelativePath . "pininstituicaotreelist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_instituicao_tree'), false, false, "", "", true, false);
$topMenu->addMenuItem(167, "mi_p_v_in_substitui_institut", $MenuLanguage->MenuPhrase("167", "MenuText"), $MenuRelativePath . "pvinsubstituiinstitutlist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_in_substitui_institut'), false, false, "", "", true, false);
$topMenu->addMenuItem(166, "mi_p_in_superada", $MenuLanguage->MenuPhrase("166", "MenuText"), $MenuRelativePath . "pinsuperadalist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_superada'), false, false, "", "", true, false);
$topMenu->addMenuItem(284, "mci_Sobre_localidades", $MenuLanguage->MenuPhrase("284", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(242, "mi_p_be_localidade_tree", $MenuLanguage->MenuPhrase("242", "MenuText"), $MenuRelativePath . "pbelocalidadetreelist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_tree'), false, false, "", "", true, false);
$topMenu->addMenuItem(14, "mi_p_v_be_local_concat", $MenuLanguage->MenuPhrase("14", "MenuText"), $MenuRelativePath . "pvbelocalconcatlist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_be_local_concat'), false, false, "", "", true, false);
$topMenu->addMenuItem(285, "mi_p_be_regiao_continente", $MenuLanguage->MenuPhrase("285", "MenuText"), $MenuRelativePath . "pberegiaocontinentelist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_regiao_continente'), false, false, "", "", true, false);
$topMenu->addMenuItem(288, "mi_p_v_be_local_substituir", $MenuLanguage->MenuPhrase("288", "MenuText"), $MenuRelativePath . "pvbelocalsubstituirlist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_be_local_substituir'), false, false, "", "", true, false);
$topMenu->addMenuItem(291, "mi_p_be_v_in1_loc1", $MenuLanguage->MenuPhrase("291", "MenuText"), $MenuRelativePath . "pbevin1loc1list", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_v_in1_loc1'), false, false, "", "", true, false);
$topMenu->addMenuItem(286, "mi_p_be_localidade_superada", $MenuLanguage->MenuPhrase("286", "MenuText"), $MenuRelativePath . "pbelocalidadesuperadalist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_superada'), false, false, "", "", true, false);
$topMenu->addMenuItem(137, "mci_Tabelas_de_apoio", $MenuLanguage->MenuPhrase("137", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(9, "mi_p_be_comissao_padrao", $MenuLanguage->MenuPhrase("9", "MenuText"), $MenuRelativePath . "pbecomissaopadraolist", 137, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_comissao_padrao'), false, false, "", "", true, false);
$topMenu->addMenuItem(15, "mi_p_at_atributo", $MenuLanguage->MenuPhrase("15", "MenuText"), $MenuRelativePath . "patatributolist", 137, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_at_atributo'), false, false, "", "", true, false);
$topMenu->addMenuItem(369, "mci_Tabelas_auxiliares", $MenuLanguage->MenuPhrase("369", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(292, "mi_p_ex_planilha", $MenuLanguage->MenuPhrase("292", "MenuText"), $MenuRelativePath . "pexplanilhalist", 369, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ex_planilha'), false, false, "", "", true, false);
$topMenu->addMenuItem(397, "mci_Sobre_Lattes", $MenuLanguage->MenuPhrase("397", "MenuText"), "", 369, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(27, "mi_p_ex_lattescvs", $MenuLanguage->MenuPhrase("27", "MenuText"), $MenuRelativePath . "pexlattescvslist", 397, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ex_lattescvs'), false, false, "", "", true, false);
$topMenu->addMenuItem(17, "mi_p_pe_lattes_usp", $MenuLanguage->MenuPhrase("17", "MenuText"), $MenuRelativePath . "ppelattesusplist", 397, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_lattes_usp'), false, false, "", "", true, false);
$topMenu->addMenuItem(398, "mci_Tabelas_originais", $MenuLanguage->MenuPhrase("398", "MenuText"), "", 369, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(399, "mi_p_pe_pessoa_ori", $MenuLanguage->MenuPhrase("399", "MenuText"), $MenuRelativePath . "ppepessoaorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_pessoa_ori'), false, false, "", "", true, false);
$topMenu->addMenuItem(400, "mi_p_in_instituicao_tree_ori", $MenuLanguage->MenuPhrase("400", "MenuText"), $MenuRelativePath . "pininstituicaotreeorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_instituicao_tree_ori'), false, false, "", "", true, false);
$topMenu->addMenuItem(401, "mi_p_be_localidade_tree_ori", $MenuLanguage->MenuPhrase("401", "MenuText"), $MenuRelativePath . "pbelocalidadetreeorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_tree_ori'), false, false, "", "", true, false);
$topMenu->addMenuItem(82, "mci_Operações_especiais", $MenuLanguage->MenuPhrase("82", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(55, "mi_p_ge_v_log_acerto", $MenuLanguage->MenuPhrase("55", "MenuText"), $MenuRelativePath . "pgevlogacertolist", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_v_log_acerto'), false, false, "", "", true, false);
$topMenu->addMenuItem(408, "mi_atualizaBD", $MenuLanguage->MenuPhrase("408", "MenuText"), $MenuRelativePath . "atualizabd", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}atualizaBD.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(168, "mi_c_info", $MenuLanguage->MenuPhrase("168", "MenuText"), $MenuRelativePath . "cinfo", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}c_info.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(475, "mi_lista_repositorio", $MenuLanguage->MenuPhrase("475", "MenuText"), $MenuRelativePath . "listarepositorio", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}lista_repositorio.php'), false, false, "", "", true, false);
$topMenu->addMenuItem(346, "mci_Segurança", $MenuLanguage->MenuPhrase("346", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, false);
$topMenu->addMenuItem(1, "mi_p_ge_usuario", $MenuLanguage->MenuPhrase("1", "MenuText"), $MenuRelativePath . "pgeusuariolist", 346, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_usuario'), false, false, "", "", true, false);
$topMenu->addMenuItem(287, "mi_p_ge_audit", $MenuLanguage->MenuPhrase("287", "MenuText"), $MenuRelativePath . "pgeauditlist", 346, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_audit'), false, false, "", "", true, false);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", true, false);
$sideMenu->addMenuItem(476, "mi_p_pe_v_abreviados", $MenuLanguage->MenuPhrase("476", "MenuText"), $MenuRelativePath . "ppevabreviadoslist", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_abreviados'), false, false, "", "", false, true);
$sideMenu->addMenuItem(477, "mi_p_pe_v_mudada_ori", $MenuLanguage->MenuPhrase("477", "MenuText"), $MenuRelativePath . "ppevmudadaorilist", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_mudada_ori'), false, false, "", "", false, true);
$sideMenu->addMenuItem(25, "mi_admin", $MenuLanguage->MenuPhrase("25", "MenuText"), $MenuRelativePath . "admin", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}admin.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(900, "mi_cadastros", $MenuLanguage->MenuPhrase("900", "MenuText"), $MenuRelativePath . "cadastros", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}cadastros.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(902, "mi_biografias", $MenuLanguage->MenuPhrase("902", "MenuText"), $MenuRelativePath . "biografiasadmin", -1, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}biografias_admin.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(901, "mi_acervo", $MenuLanguage->MenuPhrase("901", "MenuText"), $MenuRelativePath . "acervo", -1, "", IsLoggedIn() && AllowAdd('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo'), false, false, "", "", true, true);
$sideMenu->addMenuItem(903, "mi_exportazenodo", $MenuLanguage->MenuPhrase("903", "MenuText"), $MenuRelativePath . "exportazenodo", -1, "", IsAdmin() && AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}exportazenodo.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(241, "mci_Tabelas_principais", $MenuLanguage->MenuPhrase("241", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(52, "mci_Sobre_pessoas", $MenuLanguage->MenuPhrase("52", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(10, "mi_p_pe_pessoa", $MenuLanguage->MenuPhrase("10", "MenuText"), $MenuRelativePath . "ppepessoalist", 52, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_pessoa'), false, false, "", "", true, true);
$sideMenu->addMenuItem(26, "mi_p_pe_v_substitui_nome", $MenuLanguage->MenuPhrase("26", "MenuText"), $MenuRelativePath . "ppevsubstituinomelist", 52, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_substitui_nome'), false, false, "", "", true, true);
$sideMenu->addMenuItem(54, "mi_p_pe_v_superados", $MenuLanguage->MenuPhrase("54", "MenuText"), $MenuRelativePath . "ppevsuperadoslist", 26, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_v_superados'), false, false, "", "", true, true);
$sideMenu->addMenuItem(108, "mci_Dados_dos_processos", $MenuLanguage->MenuPhrase("108", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(11, "mi_p_be_ata", $MenuLanguage->MenuPhrase("11", "MenuText"), $MenuRelativePath . "pbeatalist", 108, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_ata'), false, false, "", "", true, true);
$sideMenu->addMenuItem(12, "mi_p_be_processo", $MenuLanguage->MenuPhrase("12", "MenuText"), $MenuRelativePath . "pbeprocessolist", 108, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_processo'), false, false, "", "", true, true);
$sideMenu->addMenuItem(210, "mci_Sobre_benefícios", $MenuLanguage->MenuPhrase("210", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(83, "mi_p_be_beneficio", $MenuLanguage->MenuPhrase("83", "MenuText"), $MenuRelativePath . "pbebeneficiolist", 210, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_beneficio'), false, false, "", "", true, true);
$sideMenu->addMenuItem(6, "mi_p_be_v_beneficio_semid", $MenuLanguage->MenuPhrase("6", "MenuText"), $MenuRelativePath . "pbevbeneficiosemidlist", 210, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_v_beneficio_semid'), false, false, "", "", true, true);
$sideMenu->addMenuItem(160, "mci_Sobre_instituições", $MenuLanguage->MenuPhrase("160", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(13, "mi_p_v_in_instituicao_concat", $MenuLanguage->MenuPhrase("13", "MenuText"), $MenuRelativePath . "pvininstituicaoconcatlist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_in_instituicao_concat'), false, false, "", "", true, true);
$sideMenu->addMenuItem(138, "mi_p_in_instituicao_tree", $MenuLanguage->MenuPhrase("138", "MenuText"), $MenuRelativePath . "pininstituicaotreelist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_instituicao_tree'), false, false, "", "", true, true);
$sideMenu->addMenuItem(167, "mi_p_v_in_substitui_institut", $MenuLanguage->MenuPhrase("167", "MenuText"), $MenuRelativePath . "pvinsubstituiinstitutlist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_in_substitui_institut'), false, false, "", "", true, true);
$sideMenu->addMenuItem(166, "mi_p_in_superada", $MenuLanguage->MenuPhrase("166", "MenuText"), $MenuRelativePath . "pinsuperadalist", 160, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_superada'), false, false, "", "", true, true);
$sideMenu->addMenuItem(284, "mci_Sobre_localidades", $MenuLanguage->MenuPhrase("284", "MenuText"), "", 241, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(242, "mi_p_be_localidade_tree", $MenuLanguage->MenuPhrase("242", "MenuText"), $MenuRelativePath . "pbelocalidadetreelist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_tree'), false, false, "", "", true, true);
$sideMenu->addMenuItem(14, "mi_p_v_be_local_concat", $MenuLanguage->MenuPhrase("14", "MenuText"), $MenuRelativePath . "pvbelocalconcatlist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_be_local_concat'), false, false, "", "", true, true);
$sideMenu->addMenuItem(285, "mi_p_be_regiao_continente", $MenuLanguage->MenuPhrase("285", "MenuText"), $MenuRelativePath . "pberegiaocontinentelist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_regiao_continente'), false, false, "", "", true, true);
$sideMenu->addMenuItem(288, "mi_p_v_be_local_substituir", $MenuLanguage->MenuPhrase("288", "MenuText"), $MenuRelativePath . "pvbelocalsubstituirlist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_v_be_local_substituir'), false, false, "", "", true, true);
$sideMenu->addMenuItem(291, "mi_p_be_v_in1_loc1", $MenuLanguage->MenuPhrase("291", "MenuText"), $MenuRelativePath . "pbevin1loc1list", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_v_in1_loc1'), false, false, "", "", true, true);
$sideMenu->addMenuItem(286, "mi_p_be_localidade_superada", $MenuLanguage->MenuPhrase("286", "MenuText"), $MenuRelativePath . "pbelocalidadesuperadalist", 284, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_superada'), false, false, "", "", true, true);
$sideMenu->addMenuItem(137, "mci_Tabelas_de_apoio", $MenuLanguage->MenuPhrase("137", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(9, "mi_p_be_comissao_padrao", $MenuLanguage->MenuPhrase("9", "MenuText"), $MenuRelativePath . "pbecomissaopadraolist", 137, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_comissao_padrao'), false, false, "", "", true, true);
$sideMenu->addMenuItem(15, "mi_p_at_atributo", $MenuLanguage->MenuPhrase("15", "MenuText"), $MenuRelativePath . "patatributolist", 137, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_at_atributo'), false, false, "", "", true, true);
$sideMenu->addMenuItem(369, "mci_Tabelas_auxiliares", $MenuLanguage->MenuPhrase("369", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(292, "mi_p_ex_planilha", $MenuLanguage->MenuPhrase("292", "MenuText"), $MenuRelativePath . "pexplanilhalist", 369, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ex_planilha'), false, false, "", "", true, true);
$sideMenu->addMenuItem(397, "mci_Sobre_Lattes", $MenuLanguage->MenuPhrase("397", "MenuText"), "", 369, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(27, "mi_p_ex_lattescvs", $MenuLanguage->MenuPhrase("27", "MenuText"), $MenuRelativePath . "pexlattescvslist", 397, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ex_lattescvs'), false, false, "", "", true, true);
$sideMenu->addMenuItem(17, "mi_p_pe_lattes_usp", $MenuLanguage->MenuPhrase("17", "MenuText"), $MenuRelativePath . "ppelattesusplist", 397, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_lattes_usp'), false, false, "", "", true, true);
$sideMenu->addMenuItem(398, "mci_Tabelas_originais", $MenuLanguage->MenuPhrase("398", "MenuText"), "", 369, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(399, "mi_p_pe_pessoa_ori", $MenuLanguage->MenuPhrase("399", "MenuText"), $MenuRelativePath . "ppepessoaorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_pe_pessoa_ori'), false, false, "", "", true, true);
$sideMenu->addMenuItem(400, "mi_p_in_instituicao_tree_ori", $MenuLanguage->MenuPhrase("400", "MenuText"), $MenuRelativePath . "pininstituicaotreeorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_in_instituicao_tree_ori'), false, false, "", "", true, true);
$sideMenu->addMenuItem(401, "mi_p_be_localidade_tree_ori", $MenuLanguage->MenuPhrase("401", "MenuText"), $MenuRelativePath . "pbelocalidadetreeorilist", 398, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_be_localidade_tree_ori'), false, false, "", "", true, true);
$sideMenu->addMenuItem(82, "mci_Operações_especiais", $MenuLanguage->MenuPhrase("82", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(55, "mi_p_ge_v_log_acerto", $MenuLanguage->MenuPhrase("55", "MenuText"), $MenuRelativePath . "pgevlogacertolist", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_v_log_acerto'), false, false, "", "", true, true);
$sideMenu->addMenuItem(408, "mi_atualizaBD", $MenuLanguage->MenuPhrase("408", "MenuText"), $MenuRelativePath . "atualizabd", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}atualizaBD.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(168, "mi_c_info", $MenuLanguage->MenuPhrase("168", "MenuText"), $MenuRelativePath . "cinfo", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}c_info.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(475, "mi_lista_repositorio", $MenuLanguage->MenuPhrase("475", "MenuText"), $MenuRelativePath . "listarepositorio", 82, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}lista_repositorio.php'), false, false, "", "", true, true);
$sideMenu->addMenuItem(346, "mci_Segurança", $MenuLanguage->MenuPhrase("346", "MenuText"), "", -1, "", IsLoggedIn(), false, true, "", "", true, true);
$sideMenu->addMenuItem(1, "mi_p_ge_usuario", $MenuLanguage->MenuPhrase("1", "MenuText"), $MenuRelativePath . "pgeusuariolist", 346, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_usuario'), false, false, "", "", true, true);
$sideMenu->addMenuItem(287, "mi_p_ge_audit", $MenuLanguage->MenuPhrase("287", "MenuText"), $MenuRelativePath . "pgeauditlist", 346, "", AllowListMenu('{365AA553-DAAB-4FCE-9DCE-C484BAB7D129}p_ge_audit'), false, false, "", "", true, true);
echo $sideMenu->toScript();
