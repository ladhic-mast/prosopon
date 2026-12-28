<?php

namespace PHPMaker2022\prosoponFNew;

use Slim\App;
use Slim\Routing\RouteCollectorProxy;

// Handle Routes
return function (App $app) {
    // acertoinstn1n2
    $app->map(["GET","POST","OPTIONS"], '/acertoinstn1n2list[/{id}]', Acertoinstn1n2Controller::class . ':list')->add(PermissionMiddleware::class)->setName('acertoinstn1n2list-acertoinstn1n2-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/acertoinstn1n2add[/{id}]', Acertoinstn1n2Controller::class . ':add')->add(PermissionMiddleware::class)->setName('acertoinstn1n2add-acertoinstn1n2-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/acertoinstn1n2view[/{id}]', Acertoinstn1n2Controller::class . ':view')->add(PermissionMiddleware::class)->setName('acertoinstn1n2view-acertoinstn1n2-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/acertoinstn1n2edit[/{id}]', Acertoinstn1n2Controller::class . ':edit')->add(PermissionMiddleware::class)->setName('acertoinstn1n2edit-acertoinstn1n2-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/acertoinstn1n2delete[/{id}]', Acertoinstn1n2Controller::class . ':delete')->add(PermissionMiddleware::class)->setName('acertoinstn1n2delete-acertoinstn1n2-delete'); // delete
    $app->group(
        '/acertoinstn1n2',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{id}]', Acertoinstn1n2Controller::class . ':list')->add(PermissionMiddleware::class)->setName('acertoinstn1n2/list-acertoinstn1n2-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{id}]', Acertoinstn1n2Controller::class . ':add')->add(PermissionMiddleware::class)->setName('acertoinstn1n2/add-acertoinstn1n2-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{id}]', Acertoinstn1n2Controller::class . ':view')->add(PermissionMiddleware::class)->setName('acertoinstn1n2/view-acertoinstn1n2-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{id}]', Acertoinstn1n2Controller::class . ':edit')->add(PermissionMiddleware::class)->setName('acertoinstn1n2/edit-acertoinstn1n2-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{id}]', Acertoinstn1n2Controller::class . ':delete')->add(PermissionMiddleware::class)->setName('acertoinstn1n2/delete-acertoinstn1n2-delete-2'); // delete
        }
    );

    // admin
    $app->map(["GET", "POST", "OPTIONS"], '/admin[/{params:.*}]', AdminController::class)->add(PermissionMiddleware::class)->setName('admin-admin-custom'); // custom

    // atualizaBD
    $app->map(["GET", "POST", "OPTIONS"], '/atualizabd[/{params:.*}]', AtualizaBdController::class)->add(PermissionMiddleware::class)->setName('atualizabd-atualizaBD-custom'); // custom

    // c_ajax
    $app->map(["GET", "POST", "OPTIONS"], '/cajax[/{params:.*}]', CAjaxController::class)->add(PermissionMiddleware::class)->setName('cajax-c_ajax-custom'); // custom

    // c_cria_filtro_tree
    $app->map(["GET", "POST", "OPTIONS"], '/ccriafiltrotree[/{params:.*}]', CCriaFiltroTreeController::class)->add(PermissionMiddleware::class)->setName('ccriafiltrotree-c_cria_filtro_tree-custom'); // custom

    // c_exibe_filtro
    $app->map(["GET", "POST", "OPTIONS"], '/cexibefiltro[/{params:.*}]', CExibeFiltroController::class)->add(PermissionMiddleware::class)->setName('cexibefiltro-c_exibe_filtro-custom'); // custom

    // c_exibe_tree
    $app->map(["GET", "POST", "OPTIONS"], '/cexibetree[/{params:.*}]', CExibeTreeController::class)->add(PermissionMiddleware::class)->setName('cexibetree-c_exibe_tree-custom'); // custom

    // c_get_instit
    $app->map(["GET", "POST", "OPTIONS"], '/cgetinstit[/{params:.*}]', CGetInstitController::class)->add(PermissionMiddleware::class)->setName('cgetinstit-c_get_instit-custom'); // custom

    // c_info
    $app->map(["GET", "POST", "OPTIONS"], '/cinfo[/{params:.*}]', CInfoController::class)->add(PermissionMiddleware::class)->setName('cinfo-c_info-custom'); // custom

    // diagrama
    $app->map(["GET", "POST", "OPTIONS"], '/diagrama[/{params:.*}]', DiagramaController::class)->add(PermissionMiddleware::class)->setName('diagrama-diagrama-custom'); // custom

    // estatistica
    $app->map(["GET", "POST", "OPTIONS"], '/estatistica[/{params:.*}]', EstatisticaController::class)->add(PermissionMiddleware::class)->setName('estatistica-estatistica-custom'); // custom

    // inicio
    $app->map(["GET", "POST", "OPTIONS"], '/inicio[/{params:.*}]', InicioController::class)->add(PermissionMiddleware::class)->setName('inicio-inicio-custom'); // custom

    // p_at_atributo
    $app->map(["GET","POST","OPTIONS"], '/patatributolist[/{idAtributo}]', PAtAtributoController::class . ':list')->add(PermissionMiddleware::class)->setName('patatributolist-p_at_atributo-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/patatributoadd[/{idAtributo}]', PAtAtributoController::class . ':add')->add(PermissionMiddleware::class)->setName('patatributoadd-p_at_atributo-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/patatributoview[/{idAtributo}]', PAtAtributoController::class . ':view')->add(PermissionMiddleware::class)->setName('patatributoview-p_at_atributo-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/patatributoedit[/{idAtributo}]', PAtAtributoController::class . ':edit')->add(PermissionMiddleware::class)->setName('patatributoedit-p_at_atributo-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/patatributodelete[/{idAtributo}]', PAtAtributoController::class . ':delete')->add(PermissionMiddleware::class)->setName('patatributodelete-p_at_atributo-delete'); // delete
    $app->group(
        '/p_at_atributo',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idAtributo}]', PAtAtributoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_at_atributo/list-p_at_atributo-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idAtributo}]', PAtAtributoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_at_atributo/add-p_at_atributo-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idAtributo}]', PAtAtributoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_at_atributo/view-p_at_atributo-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idAtributo}]', PAtAtributoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_at_atributo/edit-p_at_atributo-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idAtributo}]', PAtAtributoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_at_atributo/delete-p_at_atributo-delete-2'); // delete
        }
    );

    // p_be_ata
    $app->map(["GET","POST","OPTIONS"], '/pbeatalist[/{numeroAta}]', PBeAtaController::class . ':list')->add(PermissionMiddleware::class)->setName('pbeatalist-p_be_ata-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbeataadd[/{numeroAta}]', PBeAtaController::class . ':add')->add(PermissionMiddleware::class)->setName('pbeataadd-p_be_ata-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pbeataedit[/{numeroAta}]', PBeAtaController::class . ':edit')->add(PermissionMiddleware::class)->setName('pbeataedit-p_be_ata-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pbeatadelete[/{numeroAta}]', PBeAtaController::class . ':delete')->add(PermissionMiddleware::class)->setName('pbeatadelete-p_be_ata-delete'); // delete
    $app->group(
        '/p_be_ata',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{numeroAta}]', PBeAtaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_ata/list-p_be_ata-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{numeroAta}]', PBeAtaController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_ata/add-p_be_ata-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{numeroAta}]', PBeAtaController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_ata/edit-p_be_ata-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{numeroAta}]', PBeAtaController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_ata/delete-p_be_ata-delete-2'); // delete
        }
    );

    // p_be_beneficio
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficiolist[/{idGeral}]', PBeBeneficioController::class . ':list')->add(PermissionMiddleware::class)->setName('pbebeneficiolist-p_be_beneficio-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficioadd[/{idGeral}]', PBeBeneficioController::class . ':add')->add(PermissionMiddleware::class)->setName('pbebeneficioadd-p_be_beneficio-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficioview[/{idGeral}]', PBeBeneficioController::class . ':view')->add(PermissionMiddleware::class)->setName('pbebeneficioview-p_be_beneficio-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficioedit[/{idGeral}]', PBeBeneficioController::class . ':edit')->add(PermissionMiddleware::class)->setName('pbebeneficioedit-p_be_beneficio-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficiodelete[/{idGeral}]', PBeBeneficioController::class . ':delete')->add(PermissionMiddleware::class)->setName('pbebeneficiodelete-p_be_beneficio-delete'); // delete
    $app->map(["GET","POST","OPTIONS"], '/pbebeneficiosearch', PBeBeneficioController::class . ':search')->add(PermissionMiddleware::class)->setName('pbebeneficiosearch-p_be_beneficio-search'); // search
    $app->group(
        '/p_be_beneficio',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idGeral}]', PBeBeneficioController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_beneficio/list-p_be_beneficio-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idGeral}]', PBeBeneficioController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_beneficio/add-p_be_beneficio-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idGeral}]', PBeBeneficioController::class . ':view')->add(PermissionMiddleware::class)->setName('p_be_beneficio/view-p_be_beneficio-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idGeral}]', PBeBeneficioController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_beneficio/edit-p_be_beneficio-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idGeral}]', PBeBeneficioController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_beneficio/delete-p_be_beneficio-delete-2'); // delete
            $group->map(["GET","POST","OPTIONS"], '/' . Config("SEARCH_ACTION") . '', PBeBeneficioController::class . ':search')->add(PermissionMiddleware::class)->setName('p_be_beneficio/search-p_be_beneficio-search-2'); // search
        }
    );

    // p_be_comissao_padrao
    $app->map(["GET","POST","OPTIONS"], '/pbecomissaopadraolist[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':list')->add(PermissionMiddleware::class)->setName('pbecomissaopadraolist-p_be_comissao_padrao-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbecomissaopadraoadd[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':add')->add(PermissionMiddleware::class)->setName('pbecomissaopadraoadd-p_be_comissao_padrao-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pbecomissaopadraoview[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':view')->add(PermissionMiddleware::class)->setName('pbecomissaopadraoview-p_be_comissao_padrao-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pbecomissaopadraoedit[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':edit')->add(PermissionMiddleware::class)->setName('pbecomissaopadraoedit-p_be_comissao_padrao-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pbecomissaopadraodelete[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':delete')->add(PermissionMiddleware::class)->setName('pbecomissaopadraodelete-p_be_comissao_padrao-delete'); // delete
    $app->group(
        '/p_be_comissao_padrao',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_comissao_padrao/list-p_be_comissao_padrao-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_comissao_padrao/add-p_be_comissao_padrao-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_be_comissao_padrao/view-p_be_comissao_padrao-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_comissao_padrao/edit-p_be_comissao_padrao-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idComissaoPadrao}]', PBeComissaoPadraoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_comissao_padrao/delete-p_be_comissao_padrao-delete-2'); // delete
        }
    );

    // p_be_localidade_superada
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadesuperadalist[/{idSuperada}]', PBeLocalidadeSuperadaController::class . ':list')->add(PermissionMiddleware::class)->setName('pbelocalidadesuperadalist-p_be_localidade_superada-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadesuperadaview[/{idSuperada}]', PBeLocalidadeSuperadaController::class . ':view')->add(PermissionMiddleware::class)->setName('pbelocalidadesuperadaview-p_be_localidade_superada-view'); // view
    $app->group(
        '/p_be_localidade_superada',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idSuperada}]', PBeLocalidadeSuperadaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_localidade_superada/list-p_be_localidade_superada-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idSuperada}]', PBeLocalidadeSuperadaController::class . ':view')->add(PermissionMiddleware::class)->setName('p_be_localidade_superada/view-p_be_localidade_superada-view-2'); // view
        }
    );

    // p_be_localidade_tree
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreelist[/{id}]', PBeLocalidadeTreeController::class . ':list')->add(PermissionMiddleware::class)->setName('pbelocalidadetreelist-p_be_localidade_tree-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreeadd[/{id}]', PBeLocalidadeTreeController::class . ':add')->add(PermissionMiddleware::class)->setName('pbelocalidadetreeadd-p_be_localidade_tree-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreeview[/{id}]', PBeLocalidadeTreeController::class . ':view')->add(PermissionMiddleware::class)->setName('pbelocalidadetreeview-p_be_localidade_tree-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreeedit[/{id}]', PBeLocalidadeTreeController::class . ':edit')->add(PermissionMiddleware::class)->setName('pbelocalidadetreeedit-p_be_localidade_tree-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreedelete[/{id}]', PBeLocalidadeTreeController::class . ':delete')->add(PermissionMiddleware::class)->setName('pbelocalidadetreedelete-p_be_localidade_tree-delete'); // delete
    $app->group(
        '/p_be_localidade_tree',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{id}]', PBeLocalidadeTreeController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree/list-p_be_localidade_tree-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{id}]', PBeLocalidadeTreeController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree/add-p_be_localidade_tree-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{id}]', PBeLocalidadeTreeController::class . ':view')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree/view-p_be_localidade_tree-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{id}]', PBeLocalidadeTreeController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree/edit-p_be_localidade_tree-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{id}]', PBeLocalidadeTreeController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree/delete-p_be_localidade_tree-delete-2'); // delete
        }
    );

    // p_be_localidade_tree_ori
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreeorilist[/{id}]', PBeLocalidadeTreeOriController::class . ':list')->add(PermissionMiddleware::class)->setName('pbelocalidadetreeorilist-p_be_localidade_tree_ori-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbelocalidadetreeoriview[/{id}]', PBeLocalidadeTreeOriController::class . ':view')->add(PermissionMiddleware::class)->setName('pbelocalidadetreeoriview-p_be_localidade_tree_ori-view'); // view
    $app->group(
        '/p_be_localidade_tree_ori',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{id}]', PBeLocalidadeTreeOriController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree_ori/list-p_be_localidade_tree_ori-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{id}]', PBeLocalidadeTreeOriController::class . ':view')->add(PermissionMiddleware::class)->setName('p_be_localidade_tree_ori/view-p_be_localidade_tree_ori-view-2'); // view
        }
    );

    // p_be_processo
    $app->map(["GET","POST","OPTIONS"], '/pbeprocessolist[/{IDnumeroProcesso}]', PBeProcessoController::class . ':list')->add(PermissionMiddleware::class)->setName('pbeprocessolist-p_be_processo-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbeprocessoadd[/{IDnumeroProcesso}]', PBeProcessoController::class . ':add')->add(PermissionMiddleware::class)->setName('pbeprocessoadd-p_be_processo-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pbeprocessoedit[/{IDnumeroProcesso}]', PBeProcessoController::class . ':edit')->add(PermissionMiddleware::class)->setName('pbeprocessoedit-p_be_processo-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pbeprocessodelete[/{IDnumeroProcesso}]', PBeProcessoController::class . ':delete')->add(PermissionMiddleware::class)->setName('pbeprocessodelete-p_be_processo-delete'); // delete
    $app->group(
        '/p_be_processo',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{IDnumeroProcesso}]', PBeProcessoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_processo/list-p_be_processo-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{IDnumeroProcesso}]', PBeProcessoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_processo/add-p_be_processo-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{IDnumeroProcesso}]', PBeProcessoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_processo/edit-p_be_processo-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{IDnumeroProcesso}]', PBeProcessoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_processo/delete-p_be_processo-delete-2'); // delete
        }
    );

    // p_be_regiao_continente
    $app->map(["GET","POST","OPTIONS"], '/pberegiaocontinentelist[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':list')->add(PermissionMiddleware::class)->setName('pberegiaocontinentelist-p_be_regiao_continente-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pberegiaocontinenteadd[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':add')->add(PermissionMiddleware::class)->setName('pberegiaocontinenteadd-p_be_regiao_continente-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pberegiaocontinenteedit[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':edit')->add(PermissionMiddleware::class)->setName('pberegiaocontinenteedit-p_be_regiao_continente-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pberegiaocontinentedelete[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':delete')->add(PermissionMiddleware::class)->setName('pberegiaocontinentedelete-p_be_regiao_continente-delete'); // delete
    $app->group(
        '/p_be_regiao_continente',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_regiao_continente/list-p_be_regiao_continente-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':add')->add(PermissionMiddleware::class)->setName('p_be_regiao_continente/add-p_be_regiao_continente-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_be_regiao_continente/edit-p_be_regiao_continente-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idRegiaoContinente}]', PBeRegiaoContinenteController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_be_regiao_continente/delete-p_be_regiao_continente-delete-2'); // delete
        }
    );

    // p_be_v_beneficio_semid
    $app->map(["GET","POST","OPTIONS"], '/pbevbeneficiosemidlist[/{idGeral}]', PBeVBeneficioSemidController::class . ':list')->add(PermissionMiddleware::class)->setName('pbevbeneficiosemidlist-p_be_v_beneficio_semid-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pbevbeneficiosemidsearch', PBeVBeneficioSemidController::class . ':search')->add(PermissionMiddleware::class)->setName('pbevbeneficiosemidsearch-p_be_v_beneficio_semid-search'); // search
    $app->group(
        '/p_be_v_beneficio_semid',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idGeral}]', PBeVBeneficioSemidController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_v_beneficio_semid/list-p_be_v_beneficio_semid-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("SEARCH_ACTION") . '', PBeVBeneficioSemidController::class . ':search')->add(PermissionMiddleware::class)->setName('p_be_v_beneficio_semid/search-p_be_v_beneficio_semid-search-2'); // search
        }
    );

    // p_be_v_in1_loc1
    $app->map(["GET","POST","OPTIONS"], '/pbevin1loc1list[/{idLocalN1}]', PBeVIn1Loc1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('pbevin1loc1list-p_be_v_in1_loc1-list'); // list
    $app->group(
        '/p_be_v_in1_loc1',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idLocalN1}]', PBeVIn1Loc1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_v_in1_loc1/list-p_be_v_in1_loc1-list-2'); // list
        }
    );

    // p_be_v_tipobenef_concat
    $app->map(["GET","POST","OPTIONS"], '/pbevtipobenefconcatlist[/{idGeral}]', PBeVTipobenefConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('pbevtipobenefconcatlist-p_be_v_tipobenef_concat-list'); // list
    $app->group(
        '/p_be_v_tipobenef_concat',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idGeral}]', PBeVTipobenefConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('p_be_v_tipobenef_concat/list-p_be_v_tipobenef_concat-list-2'); // list
        }
    );

    // p_es_v_ata_processo_aprovado
    $app->map(["GET","POST","OPTIONS"], '/pesvataprocessoaprovadolist', PEsVAtaProcessoAprovadoController::class . ':list')->add(PermissionMiddleware::class)->setName('pesvataprocessoaprovadolist-p_es_v_ata_processo_aprovado-list'); // list
    $app->group(
        '/p_es_v_ata_processo_aprovado',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PEsVAtaProcessoAprovadoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_es_v_ata_processo_aprovado/list-p_es_v_ata_processo_aprovado-list-2'); // list
        }
    );

    // p_es_v_resumo
    $app->map(["GET","POST","OPTIONS"], '/pesvresumolist', PEsVResumoController::class . ':list')->add(PermissionMiddleware::class)->setName('pesvresumolist-p_es_v_resumo-list'); // list
    $app->group(
        '/p_es_v_resumo',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PEsVResumoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_es_v_resumo/list-p_es_v_resumo-list-2'); // list
        }
    );

    // p_es_v_totalprocesso_aprovado
    $app->map(["GET","POST","OPTIONS"], '/pesvtotalprocessoaprovadolist', PEsVTotalprocessoAprovadoController::class . ':list')->add(PermissionMiddleware::class)->setName('pesvtotalprocessoaprovadolist-p_es_v_totalprocesso_aprovado-list'); // list
    $app->group(
        '/p_es_v_totalprocesso_aprovado',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PEsVTotalprocessoAprovadoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_es_v_totalprocesso_aprovado/list-p_es_v_totalprocesso_aprovado-list-2'); // list
        }
    );

    // p_ex_lattescvs
    $app->map(["GET","POST","OPTIONS"], '/pexlattescvslist[/{id}]', PExLattescvsController::class . ':list')->add(PermissionMiddleware::class)->setName('pexlattescvslist-p_ex_lattescvs-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pexlattescvsview[/{id}]', PExLattescvsController::class . ':view')->add(PermissionMiddleware::class)->setName('pexlattescvsview-p_ex_lattescvs-view'); // view
    $app->group(
        '/p_ex_lattescvs',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{id}]', PExLattescvsController::class . ':list')->add(PermissionMiddleware::class)->setName('p_ex_lattescvs/list-p_ex_lattescvs-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{id}]', PExLattescvsController::class . ':view')->add(PermissionMiddleware::class)->setName('p_ex_lattescvs/view-p_ex_lattescvs-view-2'); // view
        }
    );

    // p_ex_planilha
    $app->map(["GET","POST","OPTIONS"], '/pexplanilhalist[/{idGeral}]', PExPlanilhaController::class . ':list')->add(PermissionMiddleware::class)->setName('pexplanilhalist-p_ex_planilha-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pexplanilhaview[/{idGeral}]', PExPlanilhaController::class . ':view')->add(PermissionMiddleware::class)->setName('pexplanilhaview-p_ex_planilha-view'); // view
    $app->group(
        '/p_ex_planilha',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idGeral}]', PExPlanilhaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_ex_planilha/list-p_ex_planilha-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idGeral}]', PExPlanilhaController::class . ':view')->add(PermissionMiddleware::class)->setName('p_ex_planilha/view-p_ex_planilha-view-2'); // view
        }
    );

    // p_ge_audit
    $app->map(["GET","POST","OPTIONS"], '/pgeauditlist[/{idAudit}]', PGeAuditController::class . ':list')->add(PermissionMiddleware::class)->setName('pgeauditlist-p_ge_audit-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pgeauditview[/{idAudit}]', PGeAuditController::class . ':view')->add(PermissionMiddleware::class)->setName('pgeauditview-p_ge_audit-view'); // view
    $app->group(
        '/p_ge_audit',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idAudit}]', PGeAuditController::class . ':list')->add(PermissionMiddleware::class)->setName('p_ge_audit/list-p_ge_audit-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idAudit}]', PGeAuditController::class . ':view')->add(PermissionMiddleware::class)->setName('p_ge_audit/view-p_ge_audit-view-2'); // view
        }
    );

    // p_ge_usuario
    $app->map(["GET","POST","OPTIONS"], '/pgeusuariolist[/{idUsuario}]', PGeUsuarioController::class . ':list')->add(PermissionMiddleware::class)->setName('pgeusuariolist-p_ge_usuario-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pgeusuarioadd[/{idUsuario}]', PGeUsuarioController::class . ':add')->add(PermissionMiddleware::class)->setName('pgeusuarioadd-p_ge_usuario-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pgeusuarioview[/{idUsuario}]', PGeUsuarioController::class . ':view')->add(PermissionMiddleware::class)->setName('pgeusuarioview-p_ge_usuario-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pgeusuarioedit[/{idUsuario}]', PGeUsuarioController::class . ':edit')->add(PermissionMiddleware::class)->setName('pgeusuarioedit-p_ge_usuario-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pgeusuariodelete[/{idUsuario}]', PGeUsuarioController::class . ':delete')->add(PermissionMiddleware::class)->setName('pgeusuariodelete-p_ge_usuario-delete'); // delete
    $app->group(
        '/p_ge_usuario',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idUsuario}]', PGeUsuarioController::class . ':list')->add(PermissionMiddleware::class)->setName('p_ge_usuario/list-p_ge_usuario-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idUsuario}]', PGeUsuarioController::class . ':add')->add(PermissionMiddleware::class)->setName('p_ge_usuario/add-p_ge_usuario-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idUsuario}]', PGeUsuarioController::class . ':view')->add(PermissionMiddleware::class)->setName('p_ge_usuario/view-p_ge_usuario-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idUsuario}]', PGeUsuarioController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_ge_usuario/edit-p_ge_usuario-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idUsuario}]', PGeUsuarioController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_ge_usuario/delete-p_ge_usuario-delete-2'); // delete
        }
    );

    // p_ge_v_log_acerto
    $app->map(["GET","POST","OPTIONS"], '/pgevlogacertolist[/{keys:.*}]', PGeVLogAcertoController::class . ':list')->add(PermissionMiddleware::class)->setName('pgevlogacertolist-p_ge_v_log_acerto-list'); // list
    $app->group(
        '/p_ge_v_log_acerto',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{keys:.*}]', PGeVLogAcertoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_ge_v_log_acerto/list-p_ge_v_log_acerto-list-2'); // list
        }
    );

    // p_in_instituicao_tree
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreelist[/{idInstit}]', PInInstituicaoTreeController::class . ':list')->add(PermissionMiddleware::class)->setName('pininstituicaotreelist-p_in_instituicao_tree-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreeadd[/{idInstit}]', PInInstituicaoTreeController::class . ':add')->add(PermissionMiddleware::class)->setName('pininstituicaotreeadd-p_in_instituicao_tree-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreeview[/{idInstit}]', PInInstituicaoTreeController::class . ':view')->add(PermissionMiddleware::class)->setName('pininstituicaotreeview-p_in_instituicao_tree-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreeedit[/{idInstit}]', PInInstituicaoTreeController::class . ':edit')->add(PermissionMiddleware::class)->setName('pininstituicaotreeedit-p_in_instituicao_tree-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreedelete[/{idInstit}]', PInInstituicaoTreeController::class . ':delete')->add(PermissionMiddleware::class)->setName('pininstituicaotreedelete-p_in_instituicao_tree-delete'); // delete
    $app->group(
        '/p_in_instituicao_tree',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idInstit}]', PInInstituicaoTreeController::class . ':list')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree/list-p_in_instituicao_tree-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idInstit}]', PInInstituicaoTreeController::class . ':add')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree/add-p_in_instituicao_tree-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idInstit}]', PInInstituicaoTreeController::class . ':view')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree/view-p_in_instituicao_tree-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idInstit}]', PInInstituicaoTreeController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree/edit-p_in_instituicao_tree-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idInstit}]', PInInstituicaoTreeController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree/delete-p_in_instituicao_tree-delete-2'); // delete
        }
    );

    // p_in_instituicao_tree_ori
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreeorilist[/{idInstit}]', PInInstituicaoTreeOriController::class . ':list')->add(PermissionMiddleware::class)->setName('pininstituicaotreeorilist-p_in_instituicao_tree_ori-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pininstituicaotreeoriview[/{idInstit}]', PInInstituicaoTreeOriController::class . ':view')->add(PermissionMiddleware::class)->setName('pininstituicaotreeoriview-p_in_instituicao_tree_ori-view'); // view
    $app->group(
        '/p_in_instituicao_tree_ori',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idInstit}]', PInInstituicaoTreeOriController::class . ':list')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree_ori/list-p_in_instituicao_tree_ori-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idInstit}]', PInInstituicaoTreeOriController::class . ':view')->add(PermissionMiddleware::class)->setName('p_in_instituicao_tree_ori/view-p_in_instituicao_tree_ori-view-2'); // view
        }
    );

    // p_in_superada
    $app->map(["GET","POST","OPTIONS"], '/pinsuperadalist[/{idSup}]', PInSuperadaController::class . ':list')->add(PermissionMiddleware::class)->setName('pinsuperadalist-p_in_superada-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pinsuperadaadd[/{idSup}]', PInSuperadaController::class . ':add')->add(PermissionMiddleware::class)->setName('pinsuperadaadd-p_in_superada-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/pinsuperadaview[/{idSup}]', PInSuperadaController::class . ':view')->add(PermissionMiddleware::class)->setName('pinsuperadaview-p_in_superada-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/pinsuperadaedit[/{idSup}]', PInSuperadaController::class . ':edit')->add(PermissionMiddleware::class)->setName('pinsuperadaedit-p_in_superada-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/pinsuperadadelete[/{idSup}]', PInSuperadaController::class . ':delete')->add(PermissionMiddleware::class)->setName('pinsuperadadelete-p_in_superada-delete'); // delete
    $app->group(
        '/p_in_superada',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idSup}]', PInSuperadaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_in_superada/list-p_in_superada-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idSup}]', PInSuperadaController::class . ':add')->add(PermissionMiddleware::class)->setName('p_in_superada/add-p_in_superada-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idSup}]', PInSuperadaController::class . ':view')->add(PermissionMiddleware::class)->setName('p_in_superada/view-p_in_superada-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idSup}]', PInSuperadaController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_in_superada/edit-p_in_superada-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idSup}]', PInSuperadaController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_in_superada/delete-p_in_superada-delete-2'); // delete
        }
    );

    // p_pe_area_conhecimento
    $app->map(["GET","POST","OPTIONS"], '/ppeareaconhecimentolist[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':list')->add(PermissionMiddleware::class)->setName('ppeareaconhecimentolist-p_pe_area_conhecimento-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppeareaconhecimentoadd[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':add')->add(PermissionMiddleware::class)->setName('ppeareaconhecimentoadd-p_pe_area_conhecimento-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/ppeareaconhecimentoview[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':view')->add(PermissionMiddleware::class)->setName('ppeareaconhecimentoview-p_pe_area_conhecimento-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/ppeareaconhecimentoedit[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':edit')->add(PermissionMiddleware::class)->setName('ppeareaconhecimentoedit-p_pe_area_conhecimento-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/ppeareaconhecimentodelete[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':delete')->add(PermissionMiddleware::class)->setName('ppeareaconhecimentodelete-p_pe_area_conhecimento-delete'); // delete
    $app->group(
        '/p_pe_area_conhecimento',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_area_conhecimento/list-p_pe_area_conhecimento-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_pe_area_conhecimento/add-p_pe_area_conhecimento-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_area_conhecimento/view-p_pe_area_conhecimento-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_pe_area_conhecimento/edit-p_pe_area_conhecimento-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idAreaCon}]', PPeAreaConhecimentoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_pe_area_conhecimento/delete-p_pe_area_conhecimento-delete-2'); // delete
        }
    );

    // p_pe_lattes_usp
    $app->map(["GET","POST","OPTIONS"], '/ppelattesusplist[/{idLattes16:.*}]', PPeLattesUspController::class . ':list')->add(PermissionMiddleware::class)->setName('ppelattesusplist-p_pe_lattes_usp-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppelattesuspview[/{idLattes16:.*}]', PPeLattesUspController::class . ':view')->add(PermissionMiddleware::class)->setName('ppelattesuspview-p_pe_lattes_usp-view'); // view
    $app->group(
        '/p_pe_lattes_usp',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idLattes16:.*}]', PPeLattesUspController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_lattes_usp/list-p_pe_lattes_usp-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idLattes16:.*}]', PPeLattesUspController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_lattes_usp/view-p_pe_lattes_usp-view-2'); // view
        }
    );

    // p_pe_lattes_validado
    $app->map(["GET","POST","OPTIONS"], '/ppelattesvalidadolist[/{idPessoa}]', PPeLattesValidadoController::class . ':list')->add(PermissionMiddleware::class)->setName('ppelattesvalidadolist-p_pe_lattes_validado-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppelattesvalidadoadd[/{idPessoa}]', PPeLattesValidadoController::class . ':add')->add(PermissionMiddleware::class)->setName('ppelattesvalidadoadd-p_pe_lattes_validado-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/ppelattesvalidadoview[/{idPessoa}]', PPeLattesValidadoController::class . ':view')->add(PermissionMiddleware::class)->setName('ppelattesvalidadoview-p_pe_lattes_validado-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/ppelattesvalidadoedit[/{idPessoa}]', PPeLattesValidadoController::class . ':edit')->add(PermissionMiddleware::class)->setName('ppelattesvalidadoedit-p_pe_lattes_validado-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/ppelattesvalidadodelete[/{idPessoa}]', PPeLattesValidadoController::class . ':delete')->add(PermissionMiddleware::class)->setName('ppelattesvalidadodelete-p_pe_lattes_validado-delete'); // delete
    $app->group(
        '/p_pe_lattes_validado',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeLattesValidadoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_lattes_validado/list-p_pe_lattes_validado-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idPessoa}]', PPeLattesValidadoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_pe_lattes_validado/add-p_pe_lattes_validado-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idPessoa}]', PPeLattesValidadoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_lattes_validado/view-p_pe_lattes_validado-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idPessoa}]', PPeLattesValidadoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_pe_lattes_validado/edit-p_pe_lattes_validado-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idPessoa}]', PPeLattesValidadoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_pe_lattes_validado/delete-p_pe_lattes_validado-delete-2'); // delete
        }
    );

    // p_pe_pessoa
    $app->map(["GET","POST","OPTIONS"], '/ppepessoalist[/{idPessoa}]', PPePessoaController::class . ':list')->add(PermissionMiddleware::class)->setName('ppepessoalist-p_pe_pessoa-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppepessoaadd[/{idPessoa}]', PPePessoaController::class . ':add')->add(PermissionMiddleware::class)->setName('ppepessoaadd-p_pe_pessoa-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/ppepessoaview[/{idPessoa}]', PPePessoaController::class . ':view')->add(PermissionMiddleware::class)->setName('ppepessoaview-p_pe_pessoa-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/ppepessoaedit[/{idPessoa}]', PPePessoaController::class . ':edit')->add(PermissionMiddleware::class)->setName('ppepessoaedit-p_pe_pessoa-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/ppepessoadelete[/{idPessoa}]', PPePessoaController::class . ':delete')->add(PermissionMiddleware::class)->setName('ppepessoadelete-p_pe_pessoa-delete'); // delete
    $app->map(["GET","POST","OPTIONS"], '/ppepessoasearch', PPePessoaController::class . ':search')->add(PermissionMiddleware::class)->setName('ppepessoasearch-p_pe_pessoa-search'); // search
    $app->group(
        '/p_pe_pessoa',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPePessoaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/list-p_pe_pessoa-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idPessoa}]', PPePessoaController::class . ':add')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/add-p_pe_pessoa-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idPessoa}]', PPePessoaController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/view-p_pe_pessoa-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idPessoa}]', PPePessoaController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/edit-p_pe_pessoa-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idPessoa}]', PPePessoaController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/delete-p_pe_pessoa-delete-2'); // delete
            $group->map(["GET","POST","OPTIONS"], '/' . Config("SEARCH_ACTION") . '', PPePessoaController::class . ':search')->add(PermissionMiddleware::class)->setName('p_pe_pessoa/search-p_pe_pessoa-search-2'); // search
        }
    );

    // p_pe_pessoa_ori
    $app->map(["GET","POST","OPTIONS"], '/ppepessoaorilist[/{idPessoa}]', PPePessoaOriController::class . ':list')->add(PermissionMiddleware::class)->setName('ppepessoaorilist-p_pe_pessoa_ori-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppepessoaoriview[/{idPessoa}]', PPePessoaOriController::class . ':view')->add(PermissionMiddleware::class)->setName('ppepessoaoriview-p_pe_pessoa_ori-view'); // view
    $app->group(
        '/p_pe_pessoa_ori',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPePessoaOriController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_pessoa_ori/list-p_pe_pessoa_ori-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idPessoa}]', PPePessoaOriController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_pessoa_ori/view-p_pe_pessoa_ori-view-2'); // view
        }
    );

    // p_pe_superado_revertido
    $app->map(["GET","POST","OPTIONS"], '/ppesuperadorevertidolist[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':list')->add(PermissionMiddleware::class)->setName('ppesuperadorevertidolist-p_pe_superado_revertido-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppesuperadorevertidoadd[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':add')->add(PermissionMiddleware::class)->setName('ppesuperadorevertidoadd-p_pe_superado_revertido-add'); // add
    $app->map(["GET","POST","OPTIONS"], '/ppesuperadorevertidoview[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':view')->add(PermissionMiddleware::class)->setName('ppesuperadorevertidoview-p_pe_superado_revertido-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/ppesuperadorevertidoedit[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':edit')->add(PermissionMiddleware::class)->setName('ppesuperadorevertidoedit-p_pe_superado_revertido-edit'); // edit
    $app->map(["GET","POST","OPTIONS"], '/ppesuperadorevertidodelete[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':delete')->add(PermissionMiddleware::class)->setName('ppesuperadorevertidodelete-p_pe_superado_revertido-delete'); // delete
    $app->group(
        '/p_pe_superado_revertido',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_superado_revertido/list-p_pe_superado_revertido-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("ADD_ACTION") . '[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':add')->add(PermissionMiddleware::class)->setName('p_pe_superado_revertido/add-p_pe_superado_revertido-add-2'); // add
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_superado_revertido/view-p_pe_superado_revertido-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_pe_superado_revertido/edit-p_pe_superado_revertido-edit-2'); // edit
            $group->map(["GET","POST","OPTIONS"], '/' . Config("DELETE_ACTION") . '[/{idRevertido}]', PPeSuperadoRevertidoController::class . ':delete')->add(PermissionMiddleware::class)->setName('p_pe_superado_revertido/delete-p_pe_superado_revertido-delete-2'); // delete
        }
    );

    // p_pe_v_abreviados
    $app->map(["GET","POST","OPTIONS"], '/ppevabreviadoslist[/{idPessoa}]', PPeVAbreviadosController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevabreviadoslist-p_pe_v_abreviados-list'); // list
    $app->group(
        '/p_pe_v_abreviados',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeVAbreviadosController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_abreviados/list-p_pe_v_abreviados-list-2'); // list
        }
    );

    // p_pe_v_biografia
    $app->map(["GET","POST","OPTIONS"], '/ppevbiografialist[/{idPessoa}]', PPeVBiografiaController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevbiografialist-p_pe_v_biografia-list'); // list
    $app->group(
        '/p_pe_v_biografia',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeVBiografiaController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_biografia/list-p_pe_v_biografia-list-2'); // list
        }
    );

    // p_pe_v_mudada_ori
    $app->map(["GET","POST","OPTIONS"], '/ppevmudadaorilist[/{idPessoa}]', PPeVMudadaOriController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevmudadaorilist-p_pe_v_mudada_ori-list'); // list
    $app->group(
        '/p_pe_v_mudada_ori',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeVMudadaOriController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_mudada_ori/list-p_pe_v_mudada_ori-list-2'); // list
        }
    );

    // p_pe_v_pessoa_beneficio
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoabeneficiolist[/{idGeral}]', PPeVPessoaBeneficioController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevpessoabeneficiolist-p_pe_v_pessoa_beneficio-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoabeneficioview[/{idGeral}]', PPeVPessoaBeneficioController::class . ':view')->add(PermissionMiddleware::class)->setName('ppevpessoabeneficioview-p_pe_v_pessoa_beneficio-view'); // view
    $app->group(
        '/p_pe_v_pessoa_beneficio',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idGeral}]', PPeVPessoaBeneficioController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_beneficio/list-p_pe_v_pessoa_beneficio-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idGeral}]', PPeVPessoaBeneficioController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_beneficio/view-p_pe_v_pessoa_beneficio-view-2'); // view
        }
    );

    // p_pe_v_pessoa_comissao2
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoacomissao2list', PPeVPessoaComissao2Controller::class . ':list')->add(PermissionMiddleware::class)->setName('ppevpessoacomissao2list-p_pe_v_pessoa_comissao2-list'); // list
    $app->group(
        '/p_pe_v_pessoa_comissao2',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PPeVPessoaComissao2Controller::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_comissao2/list-p_pe_v_pessoa_comissao2-list-2'); // list
        }
    );

    // p_pe_v_pessoa_info
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoainfolist[/{idPessoa}]', PPeVPessoaInfoController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevpessoainfolist-p_pe_v_pessoa_info-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoainfoview[/{idPessoa}]', PPeVPessoaInfoController::class . ':view')->add(PermissionMiddleware::class)->setName('ppevpessoainfoview-p_pe_v_pessoa_info-view'); // view
    $app->map(["GET","POST","OPTIONS"], '/ppevpessoainfosearch', PPeVPessoaInfoController::class . ':search')->add(PermissionMiddleware::class)->setName('ppevpessoainfosearch-p_pe_v_pessoa_info-search'); // search
    $app->group(
        '/p_pe_v_pessoa_info',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeVPessoaInfoController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_info/list-p_pe_v_pessoa_info-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("VIEW_ACTION") . '[/{idPessoa}]', PPeVPessoaInfoController::class . ':view')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_info/view-p_pe_v_pessoa_info-view-2'); // view
            $group->map(["GET","POST","OPTIONS"], '/' . Config("SEARCH_ACTION") . '', PPeVPessoaInfoController::class . ':search')->add(PermissionMiddleware::class)->setName('p_pe_v_pessoa_info/search-p_pe_v_pessoa_info-search-2'); // search
        }
    );

    // p_pe_v_substitui_nome
    $app->map(["GET","POST","OPTIONS"], '/ppevsubstituinomelist[/{idPessoa}]', PPeVSubstituiNomeController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevsubstituinomelist-p_pe_v_substitui_nome-list'); // list
    $app->group(
        '/p_pe_v_substitui_nome',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idPessoa}]', PPeVSubstituiNomeController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_substitui_nome/list-p_pe_v_substitui_nome-list-2'); // list
        }
    );

    // p_pe_v_superados
    $app->map(["GET","POST","OPTIONS"], '/ppevsuperadoslist[/{keys:.*}]', PPeVSuperadosController::class . ':list')->add(PermissionMiddleware::class)->setName('ppevsuperadoslist-p_pe_v_superados-list'); // list
    $app->group(
        '/p_pe_v_superados',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{keys:.*}]', PPeVSuperadosController::class . ':list')->add(PermissionMiddleware::class)->setName('p_pe_v_superados/list-p_pe_v_superados-list-2'); // list
        }
    );

    // p_v_be_local_concat
    $app->map(["GET","POST","OPTIONS"], '/pvbelocalconcatlist', PVBeLocalConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('pvbelocalconcatlist-p_v_be_local_concat-list'); // list
    $app->group(
        '/p_v_be_local_concat',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PVBeLocalConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_be_local_concat/list-p_v_be_local_concat-list-2'); // list
        }
    );

    // p_v_be_local_id1
    $app->map(["GET","POST","OPTIONS"], '/pvbelocalid1list[/{keys:.*}]', PVBeLocalId1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('pvbelocalid1list-p_v_be_local_id1-list'); // list
    $app->group(
        '/p_v_be_local_id1',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{keys:.*}]', PVBeLocalId1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_be_local_id1/list-p_v_be_local_id1-list-2'); // list
        }
    );

    // p_v_be_local_n1
    $app->map(["GET","POST","OPTIONS"], '/pvbelocaln1list', PVBeLocalN1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('pvbelocaln1list-p_v_be_local_n1-list'); // list
    $app->group(
        '/p_v_be_local_n1',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PVBeLocalN1Controller::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_be_local_n1/list-p_v_be_local_n1-list-2'); // list
        }
    );

    // p_v_be_local_substituir
    $app->map(["GET","POST","OPTIONS"], '/pvbelocalsubstituirlist[/{id}]', PVBeLocalSubstituirController::class . ':list')->add(PermissionMiddleware::class)->setName('pvbelocalsubstituirlist-p_v_be_local_substituir-list'); // list
    $app->group(
        '/p_v_be_local_substituir',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{id}]', PVBeLocalSubstituirController::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_be_local_substituir/list-p_v_be_local_substituir-list-2'); // list
        }
    );

    // p_v_in_instituicao_concat
    $app->map(["GET","POST","OPTIONS"], '/pvininstituicaoconcatlist', PVInInstituicaoConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('pvininstituicaoconcatlist-p_v_in_instituicao_concat-list'); // list
    $app->group(
        '/p_v_in_instituicao_concat',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '', PVInInstituicaoConcatController::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_in_instituicao_concat/list-p_v_in_instituicao_concat-list-2'); // list
        }
    );

    // p_v_in_substitui_institut
    $app->map(["GET","POST","OPTIONS"], '/pvinsubstituiinstitutlist[/{idInstit}]', PVInSubstituiInstitutController::class . ':list')->add(PermissionMiddleware::class)->setName('pvinsubstituiinstitutlist-p_v_in_substitui_institut-list'); // list
    $app->map(["GET","POST","OPTIONS"], '/pvinsubstituiinstitutedit[/{idInstit}]', PVInSubstituiInstitutController::class . ':edit')->add(PermissionMiddleware::class)->setName('pvinsubstituiinstitutedit-p_v_in_substitui_institut-edit'); // edit
    $app->group(
        '/p_v_in_substitui_institut',
        function (RouteCollectorProxy $group) {
            $group->map(["GET","POST","OPTIONS"], '/' . Config("LIST_ACTION") . '[/{idInstit}]', PVInSubstituiInstitutController::class . ':list')->add(PermissionMiddleware::class)->setName('p_v_in_substitui_institut/list-p_v_in_substitui_institut-list-2'); // list
            $group->map(["GET","POST","OPTIONS"], '/' . Config("EDIT_ACTION") . '[/{idInstit}]', PVInSubstituiInstitutController::class . ':edit')->add(PermissionMiddleware::class)->setName('p_v_in_substitui_institut/edit-p_v_in_substitui_institut-edit-2'); // edit
        }
    );

    // acertoinst
    $app->map(["GET", "POST", "OPTIONS"], '/acertoinst[/{params:.*}]', AcertoinstController::class)->add(PermissionMiddleware::class)->setName('acertoinst-acertoinst-custom'); // custom

    // contato
    $app->map(["GET", "POST", "OPTIONS"], '/contato[/{params:.*}]', ContatoController::class)->add(PermissionMiddleware::class)->setName('contato-contato-custom'); // custom

    // lista_repositorio
    $app->map(["GET", "POST", "OPTIONS"], '/listarepositorio[/{params:.*}]', ListaRepositorioController::class)->add(PermissionMiddleware::class)->setName('listarepositorio-lista_repositorio-custom'); // custom

    // cadastros
    $app->map(["GET", "POST", "OPTIONS"], '/cadastros[/{params:.*}]', CadastrosController::class)->add(PermissionMiddleware::class)->setName('cadastros-cadastros-custom'); // custom

    // exportazenodo
    $app->map(["GET", "POST", "OPTIONS"], '/exportazenodo[/{params:.*}]', ExportaZenodoController::class)->add(PermissionMiddleware::class)->setName('exportazenodo-exportazenodo-custom'); // custom

    // acervo
    $app->map(["GET", "POST", "OPTIONS"], '/acervo[/{params:.*}]', AcervoController::class)->add(PermissionMiddleware::class)->setName('acervo-acervo-custom'); // custom

    // biografias_admin
    $app->map(["GET", "POST", "OPTIONS"], '/biografiasadmin[/{params:.*}]', BiografiasAdminController::class)->add(PermissionMiddleware::class)->setName('biografiasadmin-biografias_admin-custom'); // custom

    // error
    $app->map(["GET","POST","OPTIONS"], '/error', OthersController::class . ':error')->add(PermissionMiddleware::class)->setName('error');

    // personal_data
    $app->map(["GET","POST","OPTIONS"], '/personaldata', OthersController::class . ':personaldata')->add(PermissionMiddleware::class)->setName('personaldata');

    // login
    $app->map(["GET","POST","OPTIONS"], '/login', OthersController::class . ':login')->add(PermissionMiddleware::class)->setName('login');

    // reset_password
    $app->map(["GET","POST","OPTIONS"], '/resetpassword', OthersController::class . ':resetpassword')->add(PermissionMiddleware::class)->setName('resetpassword');

    // change_password
    $app->map(["GET","POST","OPTIONS"], '/changepassword', OthersController::class . ':changepassword')->add(PermissionMiddleware::class)->setName('changepassword');

    // logout
    $app->map(["GET","POST","OPTIONS"], '/logout', OthersController::class . ':logout')->add(PermissionMiddleware::class)->setName('logout');

    // Swagger
    $app->get('/' . Config("SWAGGER_ACTION"), OthersController::class . ':swagger')->setName(Config("SWAGGER_ACTION")); // Swagger

    // Index
    $app->get('/[index]', OthersController::class . ':index')->add(PermissionMiddleware::class)->setName('index');

    // Route Action event
    if (function_exists(PROJECT_NAMESPACE . "Route_Action")) {
        if (Route_Action($app) === false) {
            return;
        }
    }

    /**
     * Catch-all route to serve a 404 Not Found page if none of the routes match
     * NOTE: Make sure this route is defined last.
     */
    $app->map(
        ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'],
        '/{routes:.+}',
        function ($request, $response, $params) {
            $error = [
                "statusCode" => "404",
                "error" => [
                    "class" => "text-warning",
                    "type" => Container("language")->phrase("Error"),
                    "description" => str_replace("%p", $params["routes"], Container("language")->phrase("PageNotFound")),
                ],
            ];
            Container("flash")->addMessage("error", $error);
            return $response->withStatus(302)->withHeader("Location", GetUrl("error")); // Redirect to error page
        }
    );
};
