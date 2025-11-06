<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Redirect root to auth (simplified)
$routes->get('/', function() {
    return redirect()->to('/auth');
});

// Add a simple test route
$routes->get('/test', function() {
    return 'Routing is working!';
});

// Authentication routes
$routes->group('auth', function($routes) {
    $routes->get('/', 'Auth::index');
    $routes->post('login', 'Auth::login');
    $routes->get('logout', 'Auth::logout');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::processRegister');
    $routes->post('change-password', 'Auth::changePassword');
});

// Error routes
$routes->get('error/access-denied', 'Error::accessDenied');

// Dashboard routes
$routes->group('dashboard', function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('stats', 'Dashboard::getStats');
    $routes->get('recent-activity', 'Dashboard::getRecentActivity');
    $routes->get('chart-data', 'Dashboard::getChartData');   
});

// Profile routes
$routes->get('profile', 'Profile::index');
$routes->post('profile/update', 'Profile::update');

// ========================================
// STAFF ROUTES (Staff functionality)
// ========================================

// Staff Document routes
$routes->group('employee/documents', function($routes) {
    $routes->get('/', 'Documents::tracking');
    $routes->get('data', 'Documents::getDocuments');
    $routes->get('summary', 'Documents::getDocumentsSummary');
    $routes->get('check-updates', 'Documents::checkUpdates');
    $routes->get('create', 'Documents::create');
    $routes->post('store', 'Documents::store');
    $routes->get('show/(:num)', 'Documents::show/$1');
    $routes->get('edit/(:num)', 'Documents::edit/$1');
    $routes->post('update/(:num)', 'Documents::update/$1');
    $routes->post('update-status/(:num)', 'Documents::updateStatus/$1');
    $routes->post('updateWorkflowStatus/(:num)', 'Documents::updateWorkflowStatus/$1');
    $routes->post('office-action/(:num)', 'Documents::officeAction/$1');
    $routes->get('workflow/(:num)', 'Documents::getDocumentWorkflow/$1');
    $routes->post('regenerate-barcode/(:num)', 'Documents::regenerateBarcode/$1');
    $routes->get('get-details/(:num)', 'Documents::getDocumentDetails/$1');
    $routes->get('get-for-edit/(:num)', 'Documents::getDocumentForEdit/$1');
    $routes->post('archive/(:num)', 'Documents::archive/$1');
});

// Staff Scan routes
$routes->group('employee/scan', function($routes) {
    $routes->get('/', 'Scan::scanner');
    $routes->post('process', 'Scan::processScan');
    $routes->get('document/(:any)', 'Scan::documentStatus/$1');
    $routes->post('update-status/(:any)', 'Scan::updateDocumentStatus/$1');
});

// Document Status routes (Staff functionality)
$routes->group('employee/document-status', function($routes) {
    $routes->get('barcode/(:any)', 'DocumentStatus::byBarcode/$1');
    $routes->get('id/(:num)', 'DocumentStatus::byId/$1');
    $routes->post('update/(:num)', 'DocumentStatus::updateStatus/$1');
    $routes->post('office-action/(:num)', 'DocumentStatus::officeAction/$1');
    $routes->get('get-next-department/(:num)', 'DocumentStatus::getNextDepartment/$1');
    $routes->get('check-received/(:num)', 'DocumentStatus::checkReceived/$1');
});

// ========================================
// ADMIN ROUTES (Admin functionality)
// ========================================

// Admin User Management routes (redirects to users2)
$routes->group('admin/users', function($routes) {
    $routes->get('/', function() { return redirect()->to('/users2'); });
});

// Admin Department routes
$routes->group('admin/departments', function($routes) {
    $routes->get('/', 'Departments::list');
    $routes->get('data', 'Departments::getDepartments');
    $routes->get('(:num)', 'Departments::show/$1');
    $routes->post('store', 'Departments::store');
    $routes->post('update/(:num)', 'Departments::update/$1');
    $routes->post('archive/(:num)', 'Departments::archive/$1');
    $routes->delete('delete/(:num)', 'Departments::delete/$1');
    $routes->post('create-preset', 'Departments::createPreset');
    $routes->post('update-preset', 'Departments::updatePreset');
    $routes->post('delete-preset', 'Departments::deletePreset');
});

// Admin Presets routes
$routes->group('admin/presets', function($routes) {
    $routes->get('/', 'Presets::index');
    $routes->get('data', 'Presets::getData');
    $routes->post('store', 'Presets::store');
    $routes->post('update/(:num)', 'Presets::update/$1');
    $routes->post('delete/(:num)', 'Presets::delete/$1');
});

// Admin Document Types routes
$routes->group('admin/document-types', function($routes) {
    $routes->get('/', 'DocumentTypes::page');
    $routes->get('data', 'DocumentTypes::index');
    $routes->post('store', 'DocumentTypes::store');
    $routes->post('update', 'DocumentTypes::update');
    $routes->post('delete', 'DocumentTypes::delete');
});

// Admin System Logs routes
$routes->group('admin/system-logs', function($routes) {
    $routes->get('/', 'SystemLogs::logs');
    $routes->get('export', 'SystemLogs::export');
    $routes->get('clear', 'SystemLogs::clear');
});

// Admin Reports routes
$routes->group('admin/reports', function($routes) {
    $routes->get('/', 'Reports::dashboard');
    $routes->get('documents', 'Reports::getDocumentReport');
    $routes->get('activity', 'Reports::getActivityReport');
    $routes->get('statistics', 'Reports::getStatistics');
    $routes->get('monthly', 'Reports::monthlyReport');
    $routes->get('monthly-stats', 'Reports::getMonthlyStats');
});

// ========================================
// LEGACY ROUTES (for backward compatibility)
// ========================================

// Legacy document routes (redirect to staff)
$routes->group('documents', function($routes) {
    $routes->get('/', function() { return redirect()->to('/employee/documents'); });
    $routes->get('archive', 'Documents::viewArchive');
    $routes->get('data', 'Documents::getDocuments');
    $routes->get('summary', 'Documents::getDocumentsSummary');
    $routes->get('check-updates', 'Documents::checkUpdates');
    $routes->get('create', 'Documents::create');
    $routes->post('store', 'Documents::store');
    $routes->get('show/(:num)', 'Documents::show/$1');
    $routes->get('edit/(:num)', 'Documents::edit/$1');
    $routes->post('update/(:num)', 'Documents::update/$1');
    $routes->post('update-status/(:num)', 'Documents::updateStatus/$1');
    $routes->post('updateWorkflowStatus/(:num)', 'Documents::updateWorkflowStatus/$1');
    $routes->post('office-action/(:num)', 'Documents::officeAction/$1');
    $routes->get('workflow/(:num)', 'Documents::getDocumentWorkflow/$1');
    $routes->post('regenerate-barcode/(:num)', 'Documents::regenerateBarcode/$1');
    $routes->get('get-details/(:num)', 'Documents::getDocumentDetails/$1');
    $routes->get('get-for-edit/(:num)', 'Documents::getDocumentForEdit/$1');
    $routes->post('archive/(:num)', 'Documents::archive/$1');
    $routes->get('debugForwardHistory', 'Documents::debugForwardHistory');
});

// Inbox routes
$routes->group('inbox', function($routes) {
    $routes->get('/', 'Documents::inbox');
    $routes->get('data', 'Documents::getInboxDocuments');
    $routes->get('check-received/(:num)', 'Documents::checkReceived/$1');
    $routes->post('approve/(:num)', 'Documents::manualApprove/$1');
    $routes->post('reject/(:num)', 'Documents::manualReject/$1');
});

// Legacy scan routes (redirect to staff)
$routes->group('scan', function($routes) {
    $routes->get('/', function() { return redirect()->to('/employee/scan'); });
    $routes->post('process', 'Scan::processScan');
    $routes->get('document/(:any)', 'Scan::documentStatus/$1');
    $routes->post('update-status/(:any)', 'Scan::updateDocumentStatus/$1');
});

// Legacy user routes (redirect to users2)
$routes->group('users', function($routes) {
    $routes->get('/', function() { return redirect()->to('/users2'); });
});

// User Management routes
$routes->group('users2', function($routes) {
    $routes->get('/', 'Users::management2');
    $routes->get('data', 'Users::data');
    $routes->get('get/(:num)', 'Users::get/$1');
    $routes->post('create', 'Users::create');
    $routes->post('createEmployee', 'Users::createEmployee');
    $routes->post('createAdmin', 'Users::createAdmin');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->post('delete/(:num)', 'Users::delete/$1');
    $routes->post('toggleStatus/(:num)', 'Users::toggleStatus/$1');
    $routes->get('archive', 'Users::archive');
    $routes->post('restore/(:num)', 'Users::restore/$1');
});

// Legacy department routes (redirect to admin)
$routes->group('departments', function($routes) {
    $routes->get('/', function() { return redirect()->to('/admin/departments'); });
    $routes->get('data', 'Departments::data');
    $routes->get('(:num)', 'Departments::show/$1');
    $routes->post('store', 'Departments::store');
    $routes->post('update/(:num)', 'Departments::update/$1');
    $routes->post('archive/(:num)', 'Departments::archive/$1');
    $routes->delete('delete/(:num)', 'Departments::delete/$1');
    $routes->post('create-preset', 'Departments::createPreset');
    $routes->post('update-preset', 'Departments::updatePreset');
    $routes->post('delete-preset', 'Departments::deletePreset');
});

// Legacy presets routes (redirect to admin)
$routes->group('presets', function($routes) {
    $routes->get('/', function() { return redirect()->to('/admin/presets'); });
    $routes->get('data', 'Presets::getData');
    $routes->post('store', 'Presets::store');
    $routes->post('update/(:num)', 'Presets::update/$1');
    $routes->post('delete/(:num)', 'Presets::delete/$1');
});

// Legacy document-types routes (redirect to admin)
$routes->group('document-types', function($routes) {
    $routes->get('/', function() { return redirect()->to('/admin/document-types'); });
    $routes->get('data', 'DocumentTypes::index');
    $routes->post('store', 'DocumentTypes::store');
    $routes->post('update', 'DocumentTypes::update');
    $routes->post('delete', 'DocumentTypes::delete');
});

// Legacy system logs routes (redirect to admin)
$routes->group('system-logs', function($routes) {
    $routes->get('/', function() { return redirect()->to('/admin/system-logs'); });
    $routes->get('export', 'SystemLogs::export');
    $routes->get('clear', 'SystemLogs::clear');
});

// Legacy reports routes (redirect to admin)
$routes->group('reports', function($routes) {
    $routes->get('/', function() { return redirect()->to('/admin/reports'); });
    $routes->get('documents', 'Reports::getDocumentReport');
    $routes->get('activity', 'Reports::getActivityReport');
    $routes->get('statistics', 'Reports::getStatistics');
    $routes->get('monthly', 'Reports::monthlyReport');
    $routes->get('monthly-stats', 'Reports::getMonthlyStats');
});

// Legacy document-status routes (redirect to staff)
$routes->group('document-status', function($routes) {
    $routes->get('barcode/(:any)', 'DocumentStatus::byBarcode/$1');
    $routes->get('id/(:num)', 'DocumentStatus::byId/$1');
    $routes->post('update/(:num)', 'DocumentStatus::updateStatus/$1');
    $routes->post('office-action/(:num)', 'DocumentStatus::officeAction/$1');
});

// API routes for AJAX calls
$routes->group('api', function($routes) {
    $routes->get('departments', 'Departments::getDepartments');
    $routes->get('presets', 'Presets::getPresets');
    $routes->get('presets/(:num)', 'Presets::getPreset/$1');
    $routes->get('presets/(:num)/workflow', 'Presets::getWorkflow/$1');
    $routes->get('accounts', 'Accounts::getAccounts');
    $routes->get('documents', 'Documents::getDocuments');
    $routes->get('activity', 'Reports::getActivityReport');
    $routes->get('stats', 'Dashboard::getStats');
    
    // Document Types API
    $routes->get('document-types', 'DocumentTypes::index');
    $routes->post('document-types/store', 'DocumentTypes::store');
    $routes->post('document-types/update', 'DocumentTypes::update');
    $routes->post('document-types/delete', 'DocumentTypes::delete');
});
