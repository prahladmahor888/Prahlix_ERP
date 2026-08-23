<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Asset;
use App\Models\AssetHistory;
use App\Models\Attendance;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\OnboardingChecklist;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Models\PaymentLedger;
use App\Models\Project;
use App\Models\RecurringExpense;
use App\Models\Role;
use App\Models\Sprint;
use App\Models\Task;
use App\Models\User;
use App\Services\PayrollEngineService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $rolesData = [
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'tier' => 'Tier 0 — Super System Authority', 'description' => 'Unrestricted full system access & user management.'],
            ['name' => 'Admin', 'slug' => 'admin', 'tier' => 'Tier 0 — System Administrator', 'description' => 'Full administrative management & RBAC.'],
            ['name' => 'Chairman', 'slug' => 'chairman', 'tier' => 'Tier 1 — Governance', 'description' => 'Macro strategic governance only.'],
            ['name' => 'CEO', 'slug' => 'ceo', 'tier' => 'Tier 2 — Executive Command', 'description' => 'Full P&L and cross-module control.'],
            ['name' => 'General Director (GM)', 'slug' => 'gm', 'tier' => 'Tier 3 — Operational Leadership', 'description' => 'Cross-dept project & escalation management.'],
            ['name' => 'Chief Technology Officer (CTO)', 'slug' => 'cto', 'tier' => 'Tier 3 — Tech Leadership', 'description' => 'Agile sprints, velocity & bug tracker.'],
            ['name' => 'Finance & Accounts Manager', 'slug' => 'finance_manager', 'tier' => 'Tier 4 — Finance', 'description' => 'Payroll approval, invoicing & AR ledger.'],
            ['name' => 'HR Manager', 'slug' => 'hr_manager', 'tier' => 'Tier 4 — People Ops', 'description' => 'Attendance lock, payroll draft & leaves.'],
            ['name' => 'System Admin / DevOps', 'slug' => 'devops', 'tier' => 'Tier 4 — SysAdmin', 'description' => 'IT asset registry & cloud renewals.'],
            ['name' => 'Software Developer / Designer', 'slug' => 'developer', 'tier' => 'Tier 5 — Individual Contributor', 'description' => 'Kanban sprint tasks & payslips.'],
            ['name' => 'Beta Tester', 'slug' => 'beta_tester', 'tier' => 'Tier 6 — Sandboxed Beta', 'description' => 'External bug reporting interface.'],
        ];

        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['slug']] = Role::create($r);
        }

        // 2. Users
        $password = Hash::make('password');

        $superAdmin = User::create([
            'name' => 'System Super Admin',
            'email' => 'superadmin@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-SA-01',
            'designation' => 'Super Administrator',
            'department' => 'Administration',
            'join_date' => '2020-01-01',
            'monthly_gross' => 550000.00,
        ]);
        $superAdmin->roles()->attach($roles['super_admin']->id);

        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-ADM-01',
            'designation' => 'System Administrator',
            'department' => 'Administration',
            'join_date' => '2020-01-01',
            'monthly_gross' => 450000.00,
        ]);
        $admin->roles()->attach($roles['admin']->id);

        $chairman = User::create([
            'name' => 'Vikramaditya Roy',
            'email' => 'chairman@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-001',
            'designation' => 'Chairman & Co-Founder',
            'department' => 'Governance',
            'join_date' => '2020-01-01',
            'monthly_gross' => 500000.00,
        ]);
        $chairman->roles()->attach($roles['chairman']->id);

        $ceo = User::create([
            'name' => 'Ananya Sharma',
            'email' => 'ceo@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-002',
            'designation' => 'Chief Executive Officer',
            'department' => 'Executive',
            'join_date' => '2020-01-15',
            'monthly_gross' => 400000.00,
        ]);
        $ceo->roles()->attach($roles['ceo']->id);

        $gm = User::create([
            'name' => 'Rajesh Malhotra',
            'email' => 'gm@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-003',
            'designation' => 'General Manager',
            'department' => 'Operations',
            'join_date' => '2021-03-01',
            'monthly_gross' => 250000.00,
        ]);
        $gm->roles()->attach($roles['gm']->id);

        $cto = User::create([
            'name' => 'Dr. Arvind Patel',
            'email' => 'cto@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-004',
            'designation' => 'Chief Technology Officer',
            'department' => 'Engineering',
            'join_date' => '2020-02-01',
            'monthly_gross' => 300000.00,
        ]);
        $cto->roles()->attach($roles['cto']->id);

        $finance = User::create([
            'name' => 'Suresh Nair',
            'email' => 'finance@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-005',
            'designation' => 'Finance & Accounts Lead',
            'department' => 'Finance',
            'join_date' => '2021-06-01',
            'monthly_gross' => 150000.00,
        ]);
        $finance->roles()->attach($roles['finance_manager']->id);

        $hr = User::create([
            'name' => 'Priya Deshmukh',
            'email' => 'hr@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-006',
            'designation' => 'Human Resource Lead',
            'department' => 'Human Resources',
            'join_date' => '2021-08-01',
            'monthly_gross' => 140000.00,
        ]);
        $hr->roles()->attach($roles['hr_manager']->id);

        $devops = User::create([
            'name' => 'Amit Kumar',
            'email' => 'devops@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-007',
            'designation' => 'Lead SysAdmin / DevOps',
            'department' => 'Infrastructure',
            'join_date' => '2022-01-10',
            'monthly_gross' => 130000.00,
            'manager_id' => $cto->id,
        ]);
        $devops->roles()->attach($roles['devops']->id);

        $dev = User::create([
            'name' => 'Rohan Sen',
            'email' => 'dev@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-008',
            'designation' => 'Senior Full-Stack Engineer',
            'department' => 'Engineering',
            'join_date' => '2022-04-15',
            'monthly_gross' => 110000.00,
            'manager_id' => $cto->id,
        ]);
        $dev->roles()->attach($roles['developer']->id);

        $beta = User::create([
            'name' => 'Neha Verma',
            'email' => 'beta@prahlix.com',
            'password' => $password,
            'employee_id' => 'PRX-BETA-01',
            'designation' => 'External Beta QA',
            'department' => 'External Sandbox',
            'join_date' => '2024-01-01',
            'monthly_gross' => 0.00,
        ]);
        $beta->roles()->attach($roles['beta_tester']->id);

        // 3. Leave Types & Requests
        $sick = LeaveType::create(['name' => 'Sick Leave', 'code' => 'SL', 'annual_allowance' => 12]);
        $casual = LeaveType::create(['name' => 'Casual Leave', 'code' => 'CL', 'annual_allowance' => 12]);
        $earned = LeaveType::create(['name' => 'Earned Leave', 'code' => 'EL', 'annual_allowance' => 15]);

        LeaveRequest::create([
            'user_id' => $dev->id,
            'leave_type_id' => $casual->id,
            'start_date' => '2026-08-10',
            'end_date' => '2026-08-11',
            'total_days' => 2,
            'reason' => 'Family event in hometown',
            'status' => 'approved',
            'approved_by' => $cto->id,
        ]);

        LeaveRequest::create([
            'user_id' => $devops->id,
            'leave_type_id' => $sick->id,
            'start_date' => '2026-08-20',
            'end_date' => '2026-08-22',
            'total_days' => 3,
            'reason' => 'Viral fever recovery',
            'status' => 'pending',
        ]);

        // 4. IT Assets & Expenses
        $macbook = Asset::create([
            'name' => 'Apple MacBook Pro 16" M3 Max',
            'asset_tag' => 'PRX-AST-0001',
            'serial_number' => 'C02G9988MD6R',
            'mac_address' => 'A4:83:E7:9B:12:44',
            'category' => 'laptop',
            'condition' => 'good',
            'current_assignee_id' => $dev->id,
            'purchase_date' => '2024-02-15',
            'purchase_cost' => 280000.00,
        ]);

        AssetHistory::create([
            'asset_id' => $macbook->id,
            'user_id' => $dev->id,
            'action' => 'assigned',
            'notes' => 'Primary developer workstation allocation.',
        ]);

        $dellMonitor = Asset::create([
            'name' => 'Dell UltraSharp 27" 4K USB-C Monitor',
            'asset_tag' => 'PRX-AST-0002',
            'serial_number' => 'CN-0982-DEL-01',
            'category' => 'monitor',
            'condition' => 'good',
            'current_assignee_id' => $devops->id,
            'purchase_date' => '2023-11-10',
            'purchase_cost' => 45000.00,
        ]);

        RecurringExpense::create([
            'title' => 'AWS Production Kubernetes & RDS Cluster',
            'category' => 'server',
            'amount' => 85000.00,
            'billing_cycle' => 'monthly',
            'next_due_date' => '2026-08-25',
            'vendor' => 'Amazon Web Services',
            'status' => 'active',
        ]);

        RecurringExpense::create([
            'title' => 'prahlix.com & Enterprise SSL Renewals',
            'category' => 'domain',
            'amount' => 12500.00,
            'billing_cycle' => 'yearly',
            'next_due_date' => '2026-09-01',
            'vendor' => 'Cloudflare Inc',
            'status' => 'active',
        ]);

        // 5. CRM Clients & Leads
        $client1 = Client::create([
            'company_name' => 'Nexus Global Logistics',
            'contact_person' => 'Marcus Vance',
            'email' => 'finance@nexusglobal.com',
            'phone' => '+91 98765 43210',
            'address' => 'CBD Financial Tower, Mumbai, India',
        ]);

        $client2 = Client::create([
            'company_name' => 'Aether Health Tech',
            'contact_person' => 'Dr. Sunita Rao',
            'email' => 'sunita@aetherhealth.io',
            'phone' => '+91 98123 45678',
            'address' => 'Cyber City, Hyderabad, India',
        ]);

        Lead::create([
            'client_id' => $client1->id,
            'title' => 'Custom Supply Chain ERP Portal',
            'source' => 'Inbound Referral',
            'requirement_summary' => 'Full ERP system with fleet tracking and automated billing.',
            'deal_value' => 2500000.00,
            'pipeline_stage' => 'won',
        ]);

        Lead::create([
            'client_id' => $client2->id,
            'title' => 'HIPAA Compliant Patient Telehealth SaaS',
            'source' => 'Website Inquiry',
            'requirement_summary' => 'Cloud backend with end-to-end encryption and payment portal.',
            'deal_value' => 1800000.00,
            'pipeline_stage' => 'negotiation',
        ]);

        // 6. Projects, Sprints & Kanban Tasks
        $project = Project::create([
            'name' => 'PRAHLIX ERP Platform v1.0',
            'code' => 'PRX-ERP',
            'client_id' => $client1->id,
            'status' => 'active',
            'budget' => 2500000.00,
            'start_date' => '2026-08-01',
            'tech_lead_id' => $cto->id,
        ]);

        $sprint = Sprint::create([
            'project_id' => $project->id,
            'name' => 'Sprint 14 — Core Modules Rollout',
            'goal' => 'Ship RBAC, Payroll Engine, Asset Registry, and Client Invoicing.',
            'start_date' => '2026-08-01',
            'end_date' => '2026-08-15',
            'status' => 'active',
        ]);

        Task::create([
            'project_id' => $project->id,
            'sprint_id' => $sprint->id,
            'title' => 'Implement Statutory TDS & PF Calculation Logic in Payroll Engine',
            'description' => 'Encode 45% basic, 50% HRA, PF 12% statutory withholding.',
            'type' => 'feature',
            'priority' => 'critical',
            'status' => 'done',
            'assignee_id' => $dev->id,
            'reporter_id' => $cto->id,
            'points' => 5,
            'git_branch' => 'feature/PRX-101-payroll-engine',
            'commit_hash' => '8a7b9c1d',
        ]);

        Task::create([
            'project_id' => $project->id,
            'sprint_id' => $sprint->id,
            'title' => 'Fix LWP Deduction Precision Overflow in Mid-Month Joiner Calculation',
            'description' => 'Rounding bug causing ₹0.01 mismatch on pro-rated salary.',
            'type' => 'bug',
            'priority' => 'critical',
            'status' => 'in_progress',
            'assignee_id' => $dev->id,
            'reporter_id' => $cto->id,
            'points' => 3,
            'git_branch' => 'bugfix/PRX-102-lwp-rounding',
        ]);

        Task::create([
            'project_id' => $project->id,
            'sprint_id' => $sprint->id,
            'title' => 'Build 9 Role-Scoped Permission Dashboards per Section 4.2 Matrix',
            'description' => 'Enforce server-side RBAC scoping for Chairman, CEO, GM, CTO, etc.',
            'type' => 'feature',
            'priority' => 'high',
            'status' => 'qa_testing',
            'assignee_id' => $dev->id,
            'reporter_id' => $cto->id,
            'points' => 8,
            'git_branch' => 'feature/PRX-103-rbac-dashboards',
        ]);

        Task::create([
            'project_id' => $project->id,
            'sprint_id' => $sprint->id,
            'title' => 'Add Git Webhook Listener for Auto Task Status Updates',
            'description' => 'Parse commit messages like "fixes #15" to move tasks to QA Testing.',
            'type' => 'feature',
            'priority' => 'medium',
            'status' => 'todo',
            'assignee_id' => $devops->id,
            'reporter_id' => $cto->id,
            'points' => 3,
            'git_branch' => 'feature/PRX-104-git-webhook',
        ]);

        // 7. Milestones, Invoices & Payment Ledger
        $m1 = Milestone::create([
            'project_id' => $project->id,
            'title' => 'Milestone 1 — Architecture & Payroll Core Sign-Off',
            'amount' => 750000.00,
            'due_date' => '2026-08-10',
            'status' => 'invoiced',
        ]);

        $inv = Invoice::create([
            'invoice_number' => 'PRX-INV-2026-0001',
            'client_id' => $client1->id,
            'milestone_id' => $m1->id,
            'issue_date' => '2026-08-05',
            'due_date' => '2026-08-20',
            'total_amount' => 750000.00,
            'paid_amount' => 500000.00,
            'status' => 'partially_paid',
        ]);

        PaymentLedger::create([
            'invoice_id' => $inv->id,
            'client_id' => $client1->id,
            'payment_date' => '2026-08-08',
            'amount' => 500000.00,
            'payment_method' => 'NEFT Wire Transfer',
            'reference_no' => 'HDFCN26080899123',
            'notes' => 'Advance milestone payment.',
        ]);

        // 8. Onboarding Checklists
        OnboardingChecklist::create([
            'user_id' => $dev->id,
            'task_name' => 'Issue MacBook Pro M3 Max & Register Serial Number',
            'type' => 'onboarding',
            'assigned_role' => 'devops',
            'is_completed' => true,
            'completed_at' => '2024-02-15 10:00:00',
        ]);

        OnboardingChecklist::create([
            'user_id' => $dev->id,
            'task_name' => 'Acknowledge PRAHLIX Employee Code of Conduct & IP Agreement',
            'type' => 'onboarding',
            'assigned_role' => 'hr_manager',
            'is_completed' => true,
            'completed_at' => '2024-02-15 14:00:00',
        ]);

        // 9. Run Initial Payroll Engine Batch via Service
        $payrollService = new PayrollEngineService();
        $batch = $payrollService->generatePayrollDraft(8, 2026, $hr->id);
        $payrollService->submitToFinance($batch, $hr->id);
        $payrollService->approveByFinance($batch, $finance->id);
        $payrollService->markDisbursed($batch);

        // 10. Notifications
        Notification::create([
            'user_id' => $dev->id,
            'title' => 'August 2026 Payslip Available',
            'message' => 'Your payslip for August 2026 has been generated and disbursed to your account.',
            'type' => 'success',
            'link' => '/payroll',
        ]);

        Notification::create([
            'user_id' => $cto->id,
            'title' => 'Critical Bug Assigned',
            'message' => 'Critical bug #2 LWP Deduction Precision Overflow has been moved to In Progress.',
            'type' => 'warning',
            'link' => '/projects/1',
        ]);

        // 11. Announcements
        \App\Models\Announcement::create([
            'title' => 'Q3 Enterprise Townhall & Product Roadmap Announcement',
            'content' => 'Join CEO Ananya Sharma & CTO Dr. Arvind Patel this Friday at 3:00 PM IST for our Q3 Townhall covering PRAHLIX ERP v1.0 deployment and international client expansion.',
            'category' => 'event',
            'pinned' => true,
            'posted_by_user_id' => $ceo->id,
        ]);

        \App\Models\Announcement::create([
            'title' => 'Updated Statutory Tax Slabs & EPF Guidelines 2026',
            'content' => 'HR & Finance have updated the automated payroll calculation engine to reflect FY26 New Tax Regime slabs and 12% EPF contribution rates.',
            'category' => 'policy',
            'pinned' => false,
            'posted_by_user_id' => $hr->id,
        ]);

        // 12. Support Tickets
        \App\Models\SupportTicket::create([
            'ticket_number' => 'TIC-1001',
            'user_id' => $dev->id,
            'category' => 'hardware',
            'priority' => 'high',
            'status' => 'in_progress',
            'subject' => 'Request for Secondary 4K Display Monitor',
            'description' => 'Need a secondary 27-inch 4K monitor for frontend UI testing and multi-window debugging.',
            'assigned_to_user_id' => $devops->id,
        ]);

        \App\Models\SupportTicket::create([
            'ticket_number' => 'TIC-1002',
            'user_id' => $hr->id,
            'category' => 'software',
            'priority' => 'medium',
            'status' => 'open',
            'subject' => 'AWS Cloud VPN Credential Renewal',
            'description' => 'Renew OpenVPN access certificate for HR compliance portal access.',
            'assigned_to_user_id' => $devops->id,
        ]);

        // 13. Company Policies
        \App\Models\CompanyPolicy::create([
            'title' => 'PRAHLIX Employee Attendance & Leave Policy 2026',
            'category' => 'hr',
            'version' => 'v2.1',
            'summary' => 'Comprehensive guidelines on Leave Without Pay (LWP), 12 Sick Leaves, 12 Casual Leaves, 15 Earned Leaves, and monthly attendance freeze rules.',
        ]);

        \App\Models\CompanyPolicy::create([
            'title' => 'IT Assets, Cloud Hardware & Data Security Code',
            'category' => 'security',
            'version' => 'v1.4',
            'summary' => 'Mandatory encryption requirements, MAC address tracking, hardware reassignment protocols, and acceptable remote work usage.',
        ]);

        // 14. Holidays 2026
        \App\Models\Holiday::create(['title' => 'Republic Day', 'date' => '2026-01-26', 'day' => 'Monday', 'type' => 'gazetted']);
        \App\Models\Holiday::create(['title' => 'Holi', 'date' => '2026-03-04', 'day' => 'Wednesday', 'type' => 'gazetted']);
        \App\Models\Holiday::create(['title' => 'Independence Day', 'date' => '2026-08-15', 'day' => 'Saturday', 'type' => 'gazetted']);
        \App\Models\Holiday::create(['title' => 'Gandhi Jayanti', 'date' => '2026-10-02', 'day' => 'Friday', 'type' => 'gazetted']);
        \App\Models\Holiday::create(['title' => 'Diwali (Deepavali)', 'date' => '2026-11-08', 'day' => 'Sunday', 'type' => 'gazetted']);
        \App\Models\Holiday::create(['title' => 'Christmas Day', 'date' => '2026-12-25', 'day' => 'Friday', 'type' => 'gazetted']);
    }
}
