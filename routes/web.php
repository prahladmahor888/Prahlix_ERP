<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrmInvoiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GitWebhookController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ProjectSprintController;
use Illuminate\Support\Facades\Route;

// Public Corporate Home Page
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/login-as/{user}', [AuthController::class, 'loginAs'])->name('login-as');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/switch-role', [AuthController::class, 'switchRole'])->name('switch-role');

// Protected ERP Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard & Profile Settings
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Payroll & Salary Management Module
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/{batch}', [PayrollController::class, 'show'])->name('payroll.show');
    Route::post('/payroll/generate', [PayrollController::class, 'generateDraft'])->name('payroll.generate-draft');
    Route::post('/payroll/{batch}/submit-finance', [PayrollController::class, 'submitToFinance'])->name('payroll.submit-finance');
    Route::post('/payroll/{batch}/approve-finance', [PayrollController::class, 'approveByFinance'])->name('payroll.approve-finance');
    Route::post('/payroll/{batch}/disburse', [PayrollController::class, 'markDisbursed'])->name('payroll.disburse');
    Route::get('/payslip/{payslip}', [PayrollController::class, 'viewPayslip'])->name('payroll.payslip');

    // Salary Structure & CTC Management
    Route::get('/salary', [\App\Http\Controllers\SalaryManagementController::class, 'index'])->name('salary.index');
    Route::post('/salary/update-structure/{user}', [\App\Http\Controllers\SalaryManagementController::class, 'updateStructure'])->name('salary.update-structure');
    Route::post('/salary/bonus/store', [\App\Http\Controllers\SalaryManagementController::class, 'storeBonus'])->name('salary.bonus.store');
    Route::post('/salary/calculate-ctc', [\App\Http\Controllers\SalaryManagementController::class, 'calculateCtc'])->name('salary.calculate-ctc');

    // Projects & Sprint Operations
    Route::get('/projects', [ProjectSprintController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectSprintController::class, 'show'])->name('projects.show');
    Route::get('/sprints/{sprint}/kanban', [ProjectSprintController::class, 'kanban'])->name('sprints.kanban');
    Route::post('/tasks/store', [ProjectSprintController::class, 'storeTask'])->name('tasks.store');
    Route::post('/tasks/{task}/status', [ProjectSprintController::class, 'updateTaskStatus'])->name('tasks.update-status');

    // IT Asset & Cloud Management
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::post('/assets/store', [AssetController::class, 'store'])->name('assets.store');
    Route::post('/assets/{asset}/assign', [AssetController::class, 'assign'])->name('assets.assign');
    Route::post('/assets/expense/store', [AssetController::class, 'storeExpense'])->name('assets.expense.store');

    // CRM & Invoicing
    Route::get('/crm', [CrmInvoiceController::class, 'index'])->name('crm.index');
    Route::post('/crm/lead/store', [CrmInvoiceController::class, 'storeLead'])->name('crm.lead.store');
    Route::post('/crm/lead/{lead}/stage', [CrmInvoiceController::class, 'updateLeadStage'])->name('crm.lead.stage');
    Route::post('/crm/milestone/{milestone}/invoice', [CrmInvoiceController::class, 'createMilestoneInvoice'])->name('crm.milestone.invoice');
    Route::post('/crm/invoice/{invoice}/pay', [CrmInvoiceController::class, 'recordPayment'])->name('crm.invoice.pay');
    Route::get('/crm/invoice/{invoice}', [CrmInvoiceController::class, 'showInvoice'])->name('crm.invoice.show');

    // HR Leaves & Onboarding
    Route::get('/hr/leaves', [HrController::class, 'leaves'])->name('hr.leaves');
    Route::post('/hr/leave/store', [HrController::class, 'storeLeave'])->name('hr.leave.store');
    Route::post('/hr/leave/{leaveRequest}/status', [HrController::class, 'updateLeaveStatus'])->name('hr.leave.status');
    Route::get('/hr/onboarding', [HrController::class, 'onboarding'])->name('hr.onboarding');
    Route::post('/hr/checklist/{checklist}/toggle', [HrController::class, 'toggleChecklist'])->name('hr.checklist.toggle');

    // Admin & Super Admin User RBAC & System Management
    Route::get('/admin/users', [\App\Http\Controllers\UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/store', [\App\Http\Controllers\UserController::class, 'store'])->name('admin.users.store');
    Route::post('/admin/users/{user}/update', [\App\Http\Controllers\UserController::class, 'update'])->name('admin.users.update');
    Route::post('/admin/users/{user}/toggle-status', [\App\Http\Controllers\UserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    
    // System Settings & DB Backups
    Route::get('/admin/settings', [\App\Http\Controllers\AdminSettingsController::class, 'index'])->name('admin.settings');
    Route::post('/admin/clear-cache', [\App\Http\Controllers\AdminSettingsController::class, 'clearCache'])->name('admin.clear-cache');
    Route::get('/admin/download-db', [\App\Http\Controllers\AdminSettingsController::class, 'downloadDbBackup'])->name('admin.download-db');

    // Company Broadcasts & Holiday Calendar
    Route::get('/announcements', [\App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/announcements', [\App\Http\Controllers\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [\App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // IT & HR Support Helpdesk
    Route::get('/support', [\App\Http\Controllers\SupportTicketController::class, 'index'])->name('support.index');
    Route::post('/support', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('support.store');
    Route::post('/support/{ticket}/status', [\App\Http\Controllers\SupportTicketController::class, 'updateStatus'])->name('support.status');

    // Corporate Policies Repository
    Route::get('/policies', [\App\Http\Controllers\CompanyPolicyController::class, 'index'])->name('policies.index');
    Route::post('/policies', [\App\Http\Controllers\CompanyPolicyController::class, 'store'])->name('policies.store');

    // Notifications & Audit Log Tracking
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/audit-logs', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit.index');

    // Traffic Capture & Telemetry Module
    Route::get('/traffic', [\App\Http\Controllers\TrafficController::class, 'index'])->name('traffic.index');
    Route::get('/traffic/stream', [\App\Http\Controllers\TrafficController::class, 'stream'])->name('traffic.stream');
    Route::post('/traffic/purge', [\App\Http\Controllers\TrafficController::class, 'purge'])->name('traffic.purge');
});

// Public Git Webhook Route
Route::post('/api/webhooks/git', [GitWebhookController::class, 'handle'])->name('webhooks.git');
