<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Dashboard::index');

// Маршруты аутентификации
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Защищенная страница
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard/uploadPhoto', 'Dashboard::uploadPhoto');
$routes->post('dashboard/savePhoto', 'Dashboard::savePhoto');
$routes->post('dashboard/updateField', 'Dashboard::updateField');
$routes->get('dashboard/downloadCV', 'Dashboard::downloadCV');
$routes->get('dashboard/educationList', 'Dashboard::educationList');
$routes->post('dashboard/addEducation', 'Dashboard::addEducation');
$routes->post('dashboard/updateEducation/(:num)', 'Dashboard::updateEducation/$1');
$routes->post('dashboard/deleteEducation/(:num)', 'Dashboard::deleteEducation/$1');

// Маршруты для лидов
$routes->get('leads', 'Leads::index');
$routes->get('leads/(:num)', 'Leads::show/$1');
$routes->post('leads/import-monday', 'Leads::importFromMonday');
$routes->post('leads/refresh/(:num)', 'Leads::refresh/$1');
$routes->post('api/leads/add', 'Leads::apiAddLead');
$routes->post('leads/(:num)/update-funnel', 'Leads::updateLeadFunnel/$1');
$routes->get('api/funnels/(:num)/steps', 'Leads::getFunnelSteps/$1');

// Маршруты для воронок
$routes->get('funnels', 'Funnels::index');
$routes->get('funnels/create', 'Funnels::create');
$routes->post('funnels', 'Funnels::store');
$routes->get('funnels/(:num)', 'Funnels::show/$1');
$routes->get('funnels/(:num)/edit', 'Funnels::edit/$1');
$routes->post('funnels/(:num)', 'Funnels::update/$1');
$routes->post('funnels/(:num)/delete', 'Funnels::delete/$1');

// Маршруты для шагов воронок
$routes->post('funnels/(:num)/steps', 'Funnels::createStep/$1');
$routes->post('funnel-steps/(:num)', 'Funnels::updateStep/$1');
$routes->post('funnel-steps/(:num)/delete', 'Funnels::deleteStep/$1');
$routes->post('funnels/(:num)/steps/reorder', 'Funnels::updateStepsOrder/$1');
