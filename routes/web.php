<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;
use App\Http\Controllers\layouts\WithoutMenu;
use App\Http\Controllers\layouts\WithoutNavbar;
use App\Http\Controllers\layouts\Fluid;
use App\Http\Controllers\layouts\Container;
use App\Http\Controllers\layouts\Blank;
use App\Http\Controllers\pages\AccountSettingsAccount;
use App\Http\Controllers\pages\AccountSettingsNotifications;
use App\Http\Controllers\pages\AccountSettingsConnections;
use App\Http\Controllers\pages\MiscError;
use App\Http\Controllers\pages\MiscUnderMaintenance;
use App\Http\Controllers\authentications\LoginBasic;
use App\Http\Controllers\authentications\RegisterBasic;
use App\Http\Controllers\authentications\ForgotPasswordBasic;
use App\Http\Controllers\cards\CardBasic;
use App\Http\Controllers\user_interface\Accordion;
use App\Http\Controllers\user_interface\Alerts;
use App\Http\Controllers\user_interface\Badges;
use App\Http\Controllers\user_interface\Buttons;
use App\Http\Controllers\user_interface\Carousel;
use App\Http\Controllers\user_interface\Collapse;
use App\Http\Controllers\user_interface\Dropdowns;
use App\Http\Controllers\user_interface\Footer;
use App\Http\Controllers\user_interface\ListGroups;
use App\Http\Controllers\user_interface\Modals;
use App\Http\Controllers\user_interface\Navbar;
use App\Http\Controllers\user_interface\Offcanvas;
use App\Http\Controllers\user_interface\PaginationBreadcrumbs;
use App\Http\Controllers\user_interface\Progress;
use App\Http\Controllers\user_interface\Spinners;
use App\Http\Controllers\user_interface\TabsPills;
use App\Http\Controllers\user_interface\Toasts;
use App\Http\Controllers\user_interface\TooltipsPopovers;
use App\Http\Controllers\user_interface\Typography;
use App\Http\Controllers\extended_ui\PerfectScrollbar;
use App\Http\Controllers\extended_ui\TextDivider;
use App\Http\Controllers\icons\Boxicons;
use App\Http\Controllers\form_elements\BasicInput;
use App\Http\Controllers\form_elements\InputGroups;
use App\Http\Controllers\form_layouts\VerticalForm;
use App\Http\Controllers\form_layouts\HorizontalForm;
use App\Http\Controllers\tables\Basic as TablesBasic;

//MARENCO
use App\Http\Controllers\authentications\Login;
use App\Http\Controllers\layouts\Inicio;

use App\Http\Controllers\marenco\configuraciones\Moneda;
use App\Http\Controllers\marenco\configuraciones\EstadoCivil;
use App\Http\Controllers\marenco\configuraciones\ImpuestoFamiliar;
use App\Http\Controllers\marenco\configuraciones\ImpuestoSalarial;
use App\Http\Controllers\marenco\configuraciones\Vacaciones;
use App\Http\Controllers\marenco\configuraciones\SeguridadSocial;
use App\Http\Controllers\marenco\configuraciones\AssociationSettings;
use App\Http\Controllers\marenco\compania\UserManagement;
use App\Http\Controllers\marenco\compania\EmailManagement;
use App\Http\Controllers\marenco\compania\BranchManage;
use App\Http\Controllers\marenco\compania\DepartmentManage;
use App\Http\Controllers\marenco\compania\JournalManage;
use App\Http\Controllers\marenco\empleado\EmployeeList;
use App\Http\Controllers\marenco\empleado\AddEmployee;
use App\Http\Controllers\marenco\nomina\VacacionesEmpleado;
use App\Http\Controllers\marenco\nomina\ManagePayroll;
use App\Http\Controllers\marenco\informe\EmployeeSalaryLetter;
use App\Http\Controllers\marenco\informe\EmployeeVacationReport;
use App\Http\Controllers\marenco\informe\EmployeeAguinaldo;
use App\Http\Controllers\marenco\informe\SalaryReport;
use App\Http\Controllers\marenco\informe\RowListReport;
use App\Http\Controllers\marenco\informe\Worksheet;
use App\Http\Controllers\marenco\informe\SummaryWorksheet;
use App\Http\Controllers\marenco\informe\EmployeeHistory;
use App\Http\Controllers\marenco\informe\JournalReport;
use App\Http\Controllers\marenco\informe\PaymentProof;
use App\Http\Controllers\marenco\administracion\AdministraEmpresa;
use App\Http\Controllers\marenco\contrato\EmployeeCompletion;


// Main Page Route
Route::get('/', [Analytics::class, 'index'])->name('dashboard-analytics');

// layout
Route::get('/layouts/without-menu', [WithoutMenu::class, 'index'])->name('layouts-without-menu');
Route::get('/layouts/without-navbar', [WithoutNavbar::class, 'index'])->name('layouts-without-navbar');
Route::get('/layouts/fluid', [Fluid::class, 'index'])->name('layouts-fluid');
Route::get('/layouts/container', [Container::class, 'index'])->name('layouts-container');
Route::get('/layouts/blank', [Blank::class, 'index'])->name('layouts-blank');

// pages
Route::get('/pages/account-settings-account', [AccountSettingsAccount::class, 'index'])->name('pages-account-settings-account');
Route::get('/pages/account-settings-notifications', [AccountSettingsNotifications::class, 'index'])->name('pages-account-settings-notifications');
Route::get('/pages/account-settings-connections', [AccountSettingsConnections::class, 'index'])->name('pages-account-settings-connections');
Route::get('/pages/misc-error', [MiscError::class, 'index'])->name('pages-misc-error');
Route::get('/pages/misc-under-maintenance', [MiscUnderMaintenance::class, 'index'])->name('pages-misc-under-maintenance');

// authentication
Route::get('/auth/login-basic', [LoginBasic::class, 'index'])->name('auth-login-basic');
Route::get('/auth/register-basic', [RegisterBasic::class, 'index'])->name('auth-register-basic');
Route::get('/auth/forgot-password-basic', [ForgotPasswordBasic::class, 'index'])->name('auth-reset-password-basic');

//Route::middleware('guest')->group(function () {

    Route::get('/login-nominas', [Login::class, 'showLogin'])->name('login');

    Route::post('/login', [Login::class, 'login'])->name('login.authenticate');

//});

Route::post('/logout', [Login::class, 'logout'])->middleware('auth')->name('logout');

// cards
Route::get('/cards/basic', [CardBasic::class, 'index'])->name('cards-basic');

// User Interface
Route::get('/ui/accordion', [Accordion::class, 'index'])->name('ui-accordion');
Route::get('/ui/alerts', [Alerts::class, 'index'])->name('ui-alerts');
Route::get('/ui/badges', [Badges::class, 'index'])->name('ui-badges');
Route::get('/ui/buttons', [Buttons::class, 'index'])->name('ui-buttons');
Route::get('/ui/carousel', [Carousel::class, 'index'])->name('ui-carousel');
Route::get('/ui/collapse', [Collapse::class, 'index'])->name('ui-collapse');
Route::get('/ui/dropdowns', [Dropdowns::class, 'index'])->name('ui-dropdowns');
Route::get('/ui/footer', [Footer::class, 'index'])->name('ui-footer');
Route::get('/ui/list-groups', [ListGroups::class, 'index'])->name('ui-list-groups');
Route::get('/ui/modals', [Modals::class, 'index'])->name('ui-modals');
Route::get('/ui/navbar', [Navbar::class, 'index'])->name('ui-navbar');
Route::get('/ui/offcanvas', [Offcanvas::class, 'index'])->name('ui-offcanvas');
Route::get('/ui/pagination-breadcrumbs', [PaginationBreadcrumbs::class, 'index'])->name('ui-pagination-breadcrumbs');
Route::get('/ui/progress', [Progress::class, 'index'])->name('ui-progress');
Route::get('/ui/spinners', [Spinners::class, 'index'])->name('ui-spinners');
Route::get('/ui/tabs-pills', [TabsPills::class, 'index'])->name('ui-tabs-pills');
Route::get('/ui/toasts', [Toasts::class, 'index'])->name('ui-toasts');
Route::get('/ui/tooltips-popovers', [TooltipsPopovers::class, 'index'])->name('ui-tooltips-popovers');
Route::get('/ui/typography', [Typography::class, 'index'])->name('ui-typography');

// extended ui
Route::get('/extended/ui-perfect-scrollbar', [PerfectScrollbar::class, 'index'])->name('extended-ui-perfect-scrollbar');
Route::get('/extended/ui-text-divider', [TextDivider::class, 'index'])->name('extended-ui-text-divider');

// icons
Route::get('/icons/boxicons', [Boxicons::class, 'index'])->name('icons-boxicons');

// form elements
Route::get('/forms/basic-inputs', [BasicInput::class, 'index'])->name('forms-basic-inputs');
Route::get('/forms/input-groups', [InputGroups::class, 'index'])->name('forms-input-groups');

// form layouts
Route::get('/form/layouts-vertical', [VerticalForm::class, 'index'])->name('form-layouts-vertical');
Route::get('/form/layouts-horizontal', [HorizontalForm::class, 'index'])->name('form-layouts-horizontal');

// tables
Route::get('/tables/basic', [TablesBasic::class, 'index'])->name('tables-basic');


// Marenco

// Selección de empresa
Route::get('/seleccionarEmpresa',[AdministraEmpresa::class, 'index'])->name('seleccionarEmpresa');
Route::post('/seleccionar-empresa',[AdministraEmpresa::class, 'store'])->name('company.store');
// Cambiar de empresa
Route::get('/cambiar-empresa',[AdministraEmpresa::class, 'change'])->name('company.change');


 Route::middleware(['company'])->group(function () {

Route::get('/inicio', [Inicio::class, 'index'])->name('inicio');
Route::get('/estadoCivil', [EstadoCivil::class, 'index'])->name('estadoCivil');

Route::get('/moneda', [Moneda::class, 'index'])->name('moneda');
Route::post('/currency/store', [Moneda::class, 'store'])->name('currency.store');
Route::post('/currency/update/{id}', [Moneda::class, 'update'])->name('currency.update');
Route::delete('/currency/delete/{id}', [Moneda::class, 'destroy'])->name('currency.delete');

Route::post('/estado-civil/store', [EstadoCivil::class, 'store'])->name('estado_civil.store');
Route::put('/estado-civil/update/{id}',[EstadoCivil::class, 'update'])->name('estado_civil.update');
Route::delete('/estado-civil/delete/{id}',[EstadoCivil::class, 'destroy'])->name('estado_civil.destroy');

Route::get('/vacaciones', [Vacaciones::class, 'index'])->name('vacaciones');
Route::post('/vacation/store', [Vacaciones::class, 'store'])->name('vacation.store');
Route::post('/vacation/update/{id}', [Vacaciones::class, 'update'])->name('vacation.update');
Route::delete('/vacation/delete/{id}', [Vacaciones::class, 'destroy'])->name('vacation.destroy');
 
Route::get('/impuesto-salarial', [ImpuestoSalarial::class, 'index'])->name('impuesto-salarial');
//Route::get('/estadoCivil', [EstadoCivil::class, 'index'])->name('estadoCivil');
Route::get('/impuestoFamiliar', [ImpuestoFamiliar::class, 'index'])->name('impuestoFamiliar');
Route::post('/family-tax/store',[ImpuestoFamiliar::class, 'store'])->name('family_tax.store');
Route::post('/family-tax/update/{id}',[ImpuestoFamiliar::class, 'update'])->name('family_tax.update');
Route::delete('/family-tax/delete/{id}',[ImpuestoFamiliar::class, 'destroy'])->name('family_tax.destroy');

Route::get('/impuestoSalarial', [ImpuestoSalarial::class, 'index'])->name('impuestoSalarial');
Route::post('/settings/store',[ImpuestoSalarial::class, 'store'])->name('settings.store');
Route::post('/settings/update/{id}',[ImpuestoSalarial::class, 'update'])->name('settings.update');
Route::delete('/settings/delete/{id}',[ImpuestoSalarial::class, 'destroy'])->name('settings.destroy');

Route::get('/seguridadSocial', [SeguridadSocial::class, 'index'])->name('seguridadSocial');
Route::post('/social-security/store',[SeguridadSocial::class, 'store'])->name('social_security.store');
Route::post('/social-security/update/{id}',[SeguridadSocial::class, 'update'])->name('social_security.update');
Route::delete('/social-security/delete/{id}',[SeguridadSocial::class, 'destroy'])->name('social_security.destroy');

Route::get('/associationSettings', [AssociationSettings::class, 'index'])->name('associationSettings');
Route::post('/association/store',[AssociationSettings::class, 'store'])->name('association.store');
Route::post('/association/update/{id}',[AssociationSettings::class, 'update'])->name('association.update');
Route::delete('/association/delete/{id}',[AssociationSettings::class, 'destroy'])->name('association.destroy');

Route::get('/userManagement', [UserManagement::class, 'index'])->name('userManagement');
Route::post('/users/store', [UserManagement::class, 'store'])->name('users.store');
Route::put('/users/update/{id}', [UserManagement::class, 'update'])->name('users.update');
Route::delete('/users/delete/{id}', [UserManagement::class, 'destroy'])->name('users.destroy');


Route::get('/emailManagement', [EmailManagement::class, 'index'])->name('emailManagement');
Route::post('/company-email/store',[EmailManagement::class, 'store'])->name('company_email.store');
Route::put('/company-email/update/{id}',[EmailManagement::class, 'update'])->name('company_email.update');
Route::delete('/company-email/delete/{id}',[CompanyEmailConfigController::class, 'destroy'])->name('company_email.delete');

Route::get('/branchManage', [BranchManage::class, 'index'])->name('branchManage');
Route::post('/branches/store', [BranchManage::class, 'store'])->name('branches.store');
Route::put('/branches/update/{id}', [BranchManage::class, 'update'])->name('branches.update');
Route::delete('/branches/delete/{id}', [BranchManage::class, 'destroy'])->name('branches.delete');

Route::get('/departmentManage', [DepartmentManage::class, 'index'])->name('departmentManage');
Route::post('/departments/store', [DepartmentManage::class, 'store'])->name('departments.store');
Route::put('/departments/update/{id}', [DepartmentManage::class, 'update'])->name('departments.update');
Route::delete('/departments/delete/{id}', [DepartmentManage::class, 'destroy'])->name('departments.delete');

Route::get('/journalManage', [JournalManage::class, 'index'])->name('journalManage');
Route::post('/journal-reports/store', [JournalManage::class, 'store'])->name('journal_reports.store');
Route::put('/journal-reports/update/{id}', [JournalManage::class, 'update'])->name('journal_reports.update');
Route::delete('/journal-reports/delete/{id}', [JournalManage::class, 'destroy'])->name('journal_reports.delete');

Route::get('/employeeList', [EmployeeList::class, 'index'])->name('employeeList');

Route::post('/addEmployees/store', [AddEmployee::class, 'store'])->name('addEmployees.store');
Route::get('/addEmployees', [AddEmployee::class, 'index'])->name('addEmployees.index');

Route::get('/employeeVacation', [VacacionesEmpleado::class, 'index'])->name('employeeVacation');
Route::get('/managePayroll', [ManagePayroll::class, 'index'])->name('managePayroll');
Route::get('/employeeSalaryLetter', [EmployeeSalaryLetter::class, 'index'])->name('employeeSalaryLetter');

Route::get('/earning/periods/{employee}', [ManagePayroll::class, 'getPeriods']);
Route::get('/earning/date-filters', [ManagePayroll::class, 'getDateFilters']);
Route::post('/earning/search', [ManagePayroll::class, 'search'])->name('earning.search');

//MODALES
Route::post('/employee-details', [EmployeeList::class, 'employeeDetails'])->name('employee.details');


//INFORMES
Route::post('/employeeSalaryLetter/generate',[EmployeeSalaryLetter::class, 'generate'])->name('employee.salary.letter');

Route::get('/vacation-report', [EmployeeVacationReport::class, 'index'])->name('vacation.report');
Route::post('/vacation-report/search', [EmployeeVacationReport::class, 'search'])->name('vacation.report.search');
Route::get('/employee-aguinaldo', [EmployeeAguinaldo::class, 'index'])->name('employee.aguinaldo');
Route::post('/employee-aguinaldo/search', [EmployeeAguinaldo::class, 'search'])->name('employee.aguinaldo.search');


Route::get('/salary-report',[SalaryReport::class, 'index'])->name('salary-report.index');
Route::post('/employee-monthly-salary-report/data',[SalaryReport::class, 'data'])->name('employee.salary.report.data');

Route::get('/row-list-report',[RowListReport::class, 'index'])->name('row-list-report.index');
Route::get('/row-list-report/search',[RowListReport::class, 'search'])->name('row-list-report.search');


Route::get('/worksheet', [Worksheet::class, 'index'])->name('worksheet.index');
Route::get('/worksheet/data', [Worksheet::class, 'data'])->name('worksheet.data');
Route::get('/worksheet/dates', [Worksheet::class, 'getDatesByYear'])->name('worksheet.dates');
Route::get('/worksheet/dates', [Worksheet::class, 'getDatesByYear'])->name('worksheet.dates');
Route::get('/worksheet/months', [Worksheet::class, 'getMonths'])->name('worksheet.months');
Route::get('/worksheet/periods', [Worksheet::class, 'getPeriods'])->name('worksheet.periods');

Route::get('/summary-worksheet',[SummaryWorksheet::class, 'index'])->name('payroll.summary.index');
Route::get('/summary-worksheet/data',[SummaryWorksheet::class, 'data'])->name('payroll.summary.data');
Route::get('/summary-worksheet/months',[SummaryWorksheet::class, 'getMonths'])->name('payroll.summary.months');

Route::get('/employee-history',[EmployeeHistory::class, 'index'])->name('employeeHistory.index');
Route::get('/employee-history/months',[EmployeeHistory::class, 'months'])->name('employeeHistory.months');
Route::get('/employee-history/data',[EmployeeHistory::class, 'data'])->name('employeeHistory.data');

Route::get('/journal-report',[JournalReport::class, 'index'])->name('journal.report.index');
Route::post('/journal-report/search',[JournalReport::class, 'search'])->name('journal.report.search');
Route::get('/journal-report/months',[JournalReport::class, 'getMonths'])->name('journal.report.months');
Route::get('/journal-report/periods',[JournalReport::class, 'getPeriods'])->name('journal.report.periods');

Route::get('/payment-proof', [PaymentProof::class, 'index'])->name('payment.proof.index');
Route::get('/payment-proof/years', [PaymentProof::class, 'getYears'])->name('payment.proof.years');
Route::post('/payment-proof/months', [PaymentProof::class, 'getMonths'])->name('payment.proof.months');
Route::post('/payment-proof/periods', [PaymentProof::class, 'getPeriods'])->name('payment.proof.periods');
Route::post('/payment-proof/search', [PaymentProof::class, 'search'])->name('payment.proof.search');


//CONTRATO
Route::get('/employee-completion', [EmployeeCompletion::class, 'index'])->name('employee.completion');
Route::post('/employee-completion/search', [EmployeeCompletion::class, 'search'])->name('employee.completion.search');


});
