<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Catch-all OPTIONS for CORS preflight
$routes->options('(:any)', static function () {
    $response = response();
    $response->setStatusCode(200);
    $response->setHeader('Access-Control-Allow-Origin', '*');
    $response->setHeader('Access-Control-Allow-Headers', 'X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization, X-Worker-ID');
    $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE');
    return $response;
});

$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    // Projects & Progress Routes
    $routes->post('projects/progress/(:num)/approve', 'ProgressUpdates::approve/$1');
    $routes->delete('projects/(:num)/progress', 'ProgressUpdates::deleteByProject/$1');
    $routes->get('projects/(:num)/progress', 'Projects::getProgress/$1');
    $routes->post('projects/(:num)/progress', 'Projects::submitProgress/$1');
    $routes->post('projects/(:num)/upload-payment', 'Projects::uploadPaymentProof/$1');
    $routes->post('projects/(:num)/upload-location-photo', 'Projects::uploadLocationPhoto/$1');
    $routes->post('projects/(:num)/approve-design', 'Projects::approveDesign/$1');
    $routes->get('projects/(:num)/design-revisions', 'Projects::getDesignRevisions/$1');
    $routes->post('projects/(:num)/upload-design', 'Projects::uploadDesign/$1');
    $routes->post('projects/(:num)/request-revision', 'Projects::requestDesignRevision/$1');
    $routes->post('projects/(:num)/pay', 'Midtrans::createPayment/$1');
    $routes->post('midtrans/notification', 'Midtrans::handleNotification');
    $routes->get('projects/(:num)/tools', 'Projects::getTools/$1');
    $routes->post('projects/(:num)/tools', 'Projects::saveTools/$1');
    $routes->resource('projects');

    // Progress Updates (Laporan Harian & BHP)
    $routes->post('progress-updates/(:num)/approve', 'ProgressUpdates::approve/$1');
    $routes->resource('progress-updates', ['controller' => 'ProgressUpdates']);

    // Packages (Paket Layanan B2C) & Promos (Banner Promo B2C)
    $routes->resource('packages', ['controller' => 'Packages']);
    $routes->resource('promos', ['controller' => 'Promos']);

    // SPK SAW & C4.5 Routes
    $routes->get('spk/criteria', 'Spk::getCriteria');
    $routes->post('spk/calculate-saw', 'Spk::calculateSaw');
    $routes->post('spk/generate-c45', 'SpkBuilder::generate');
    $routes->get('spk/dataset/results', 'SpkDatasetController::getResults');
    $routes->resource('spk/dataset', ['controller' => 'SpkDatasetController']);

    // SPK Themes CRUD (7 Tema Taman Tropis Pontianak)
    $routes->post('spk/themes/plant', 'SpkThemeController::addPlant');
    $routes->put('spk/themes/plant/(:num)', 'SpkThemeController::updatePlant/$1');
    $routes->delete('spk/themes/plant/(:num)', 'SpkThemeController::deletePlant/$1');
    $routes->resource('spk/themes', ['controller' => 'SpkThemeController']);

    // Adaptive Landscape Recommendation Engine (v2.0 Hybrid)
    $routes->get('recommendations/options', 'AdaptiveRecommendationController::options');
    $routes->get('recommendations/environmental-profile', 'AdaptiveRecommendationController::environmentalProfile');
    $routes->post('recommendations/evaluate', 'AdaptiveRecommendationController::evaluate');
    $routes->get('recommendations/sessions/(:segment)', 'AdaptiveRecommendationController::showSession/$1');

    // Custom Landscape Requests (Customer)
    $routes->post('custom-requests', 'CustomLandscapeRequestController::create');
    $routes->get('custom-requests/mine', 'CustomLandscapeRequestController::mine');
    $routes->get('custom-requests/(:num)', 'CustomLandscapeRequestController::show/$1');
    $routes->post('custom-requests/(:num)/reply-info', 'CustomLandscapeRequestController::replyInfo/$1');

    // Admin RBAC Routes — Adaptive Landscape Management (Bearer role=admin)
    $routes->get('admin/environmental-profiles', 'AdminEnvironmentalProfileController::index');
    $routes->post('admin/environmental-profiles', 'AdminEnvironmentalProfileController::create');
    $routes->put('admin/environmental-profiles/(:num)', 'AdminEnvironmentalProfileController::update/$1');
    $routes->post('admin/environmental-profiles/(:num)/verify', 'AdminEnvironmentalProfileController::verify/$1');
    $routes->delete('admin/environmental-profiles/(:num)', 'AdminEnvironmentalProfileController::delete/$1');

    $routes->get('admin/landscape-catalog', 'AdminLandscapeComponentController::catalog');
    $routes->post('admin/themes/(:num)/thumbnail', 'AdminLandscapeComponentController::uploadThemeThumbnail/$1');
    $routes->post('admin/landscape-styles', 'AdminLandscapeComponentController::saveStyle');
    $routes->put('admin/landscape-styles/(:num)', 'AdminLandscapeComponentController::saveStyle/$1');
    $routes->post('admin/landscape-styles/(:num)/thumbnail', 'AdminLandscapeComponentController::uploadStyleThumbnail/$1');
    $routes->post('admin/landscape-functions', 'AdminLandscapeComponentController::saveFunction');
    $routes->put('admin/landscape-functions/(:num)', 'AdminLandscapeComponentController::saveFunction/$1');
    $routes->post('admin/landscape-components', 'AdminLandscapeComponentController::saveComponent');
    $routes->put('admin/landscape-components/(:num)', 'AdminLandscapeComponentController::saveComponent/$1');
    $routes->delete('admin/landscape-components/(:num)', 'AdminLandscapeComponentController::deleteComponent/$1');
    $routes->post('admin/plant-requirements', 'AdminLandscapeComponentController::savePlant');
    $routes->put('admin/plant-requirements/(:num)', 'AdminLandscapeComponentController::savePlant/$1');
    $routes->put('admin/compatibility-rules/(:num)', 'AdminLandscapeComponentController::toggleRule/$1');

    $routes->get('admin/recommendations', 'AdminRecommendationController::sessions');
    $routes->get('admin/recommendations/(:segment)', 'AdminRecommendationController::showSession/$1');
    $routes->put('admin/recommendations/(:segment)/review', 'AdminRecommendationController::reviewSession/$1');

    $routes->get('admin/custom-requests', 'AdminRecommendationController::customRequests');
    $routes->get('admin/custom-requests/(:num)', 'AdminRecommendationController::showCustomRequest/$1');
    $routes->put('admin/custom-requests/(:num)/status', 'AdminRecommendationController::updateCustomRequestStatus/$1');
    $routes->post('admin/custom-requests/(:num)/convert-project', 'AdminRecommendationController::convertToProject/$1');

    // Catalogs, Inventory, Testimonials
    $routes->post('catalogs/import', 'Catalogs::import');
    $routes->resource('catalogs');
    $routes->resource('inventory');
    $routes->resource('testimonials');

    // Chat API
    $routes->get('chat', 'Chat::index');
    $routes->post('chat/send', 'Chat::send');
    $routes->get('chat/unread-count', 'Chat::unreadCount');
    $routes->post('chat/mark-as-read', 'Chat::markAsRead');
    $routes->post('chat/mark-customer-read', 'Chat::markCustomerRead');
    $routes->delete('chat/delete', 'Chat::delete');

    // File upload
    $routes->post('upload', 'Upload::index');
    $routes->get('uploads/(:any)', 'Upload::serve/$1');

    // Auth routes ( support both hyphen and underscore for register_worker )
    $routes->post('auth/register', 'Auth::register');
    $routes->post('auth/login', 'Auth::login');
    $routes->get('auth/me', 'Auth::me');
    $routes->get('auth/profile', 'Auth::profile');
    $routes->put('auth/profile', 'Auth::updateProfile');
    $routes->post('auth/avatar', 'Auth::uploadAvatar');
    $routes->put('auth/password', 'Auth::changePassword');
    $routes->post('auth/google', 'Auth::loginWithGoogle');

    // Customer Wishlists & Notifications (Bearer Auth)
    $routes->get('wishlists', 'Wishlists::index');
    $routes->post('wishlists', 'Wishlists::create');
    $routes->delete('wishlists/(:segment)', 'Wishlists::delete/$1');

    $routes->get('notifications', 'Notifications::index');
    $routes->post('notifications/read-all', 'Notifications::markAllRead');
    $routes->post('notifications/(:num)/read', 'Notifications::markRead/$1');

    // Payments Ledger & Verification (Phase 3)
    $routes->get('payments', 'Payments::index');
    $routes->get('payments/(:num)', 'Payments::show/$1');
    $routes->post('payments/(:num)/verify', 'Payments::verify/$1');
    $routes->post('payments/(:num)/reject', 'Payments::reject/$1');

    // Booking Confirmation & Survey Scheduling (Phase 3)
    $routes->get('bookings', 'Bookings::index');
    $routes->post('bookings/(:num)/confirm', 'Bookings::confirm/$1');
    $routes->post('bookings/(:num)/schedule-survey', 'Bookings::scheduleSurvey/$1');
    $routes->post('bookings/(:num)/upload-survey-doc', 'Bookings::uploadSurveyDoc/$1');

    // Business Analytics & Financial Reports (Phase 3)
    $routes->get('analytics/summary', 'Analytics::summary');
    $routes->get('reports/financial/excel', 'Analytics::exportExcel');
    $routes->get('reports/financial/print', 'Analytics::printReport');
    $routes->post('auth/logout', 'Auth::logout');
    $routes->post('auth/register-worker', 'Auth::register_worker');
    $routes->post('auth/register_worker', 'Auth::register_worker');

    // Users API (Master Klien & Pekerja)
    $routes->resource('users', ['controller' => 'Users']);

    // Worker App & Jadwal Lapangan - Assignments
    $routes->post('assignments/(:num)/progress', 'Assignments::submitProgress/$1');
    $routes->get('assignments/(:num)/progress', 'Assignments::getProgress/$1');
    $routes->resource('assignments');

    // Worker App - Attendance
    $routes->post('attendance/clock-in', 'Attendance::clockIn');
    $routes->post('attendance/clock-out', 'Attendance::clockOut');
    $routes->get('attendance/today', 'Attendance::getToday');
    $routes->get('attendance', 'Attendance::index');

    // Worker App - Material Requests
    $routes->post('material-requests/(:num)/approve', 'MaterialRequests::approve/$1');
    $routes->post('material-requests/(:num)/reject', 'MaterialRequests::reject/$1');
    $routes->resource('material-requests');
});
