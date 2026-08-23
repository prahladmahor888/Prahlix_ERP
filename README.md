# 🚀 PRAHLIX ERP — Enterprise Resource Planning Platform

[![Laravel 12](https://img.shields.io/badge/Laravel-12.x-ff2d20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777bb4?style=for-the-badge&logo=php)](https://php.net)
[![SQLite 3](https://img.shields.io/badge/Database-SQLite3-003b57?style=for-the-badge&logo=sqlite)](https://sqlite.org)
[![Security RBAC](https://img.shields.io/badge/Security-9--Tier%20RBAC-emerald?style=for-the-badge)](file:///d:/prahlix_erp/resources/views/layouts/app.blade.php)

> **PRAHLIX ERP** is a unified, full-stack enterprise resource planning platform built for **PRAHLIX TECHNOLOGIES PVT. LTD.** It integrates statutory payroll processing, 9-tier RBAC security, Agile sprint management, IT asset tracking, milestone billing, real-time HTTP traffic telemetry, and internal support helpdesk operations into a single relational backbone.

> ⚡ **100% Offline Capability**: The application requires zero internet connection. All Tailwind CSS stylesheets, Alpine.js reactive components, and Chart.js analytics scripts are pre-compiled and served locally out of the box when running `php artisan serve`.

---

## 🌟 Key Enterprise Modules

The platform includes **12 integrated operational modules**:

1. **💰 Payroll & Statutory Tax Engine (`/payroll`)**
   - Monthly payroll batch generator with Attendance Lock state machine freezing LWP days.
   - Statutory calculation of EPF (12% of Basic Pay), TDS tax slabs (New Tax Regime 5%–15%), and pro-rated gross salary.
   - Automated PDF payslip generator and email notification system.

2. **📊 Salary Structures & CTC Simulator (`/salary`)**
   - Interactive live CTC simulator displaying Basic, HRA, Special Allowance, EPF, TDS, and estimated net take-home salary.
   - Appraisal increment reviser with complete historical audit log (`salary_revisions`).
   - Performance bonus & statutory penalty manager (`employee_bonuses`).

3. **🎯 Agile Sprint Operations & Kanban (`/projects`)**
   - 5-column Kanban board (*Backlog, Todo, In Progress, QA Testing, Done*).
   - Sprint creation, burndown velocity metrics, bug severity classification, and Git webhook auto-status updates.

4. **💻 IT Hardware Assets & Cloud Infra (`/assets`)**
   - Hardware asset registry tracking serial numbers, MAC addresses, warranty dates, and asset reassignment audit log.
   - Cloud server expense manager (AWS, DigitalOcean, Cloudflare).

5. **💼 CRM Pipeline & Milestone Billing (`/crm`)**
   - Lead pipeline conversion, project milestone billing engine, payment ledger, and Accounts Receivable Aging (0–30, 31–60, 61–90, 90+ days).

6. **🏖️ HR Leaves & Onboarding (`/hr/leaves`)**
   - Sick, Casual, and Earned leave balances with manager approval routing and automatic LWP feed to the payroll engine.
   - Employee onboarding checklist manager.

7. **⚡ Web Traffic Capture & Telemetry (`/traffic`)**
   - Middleware intercepting every incoming HTTP request.
   - Real-time 3-second auto-polling JSON stream (`/traffic/stream`) measuring server latency (ms), HTTP status codes, device types, and unique visitor IPs.

8. **🛡️ User Directory & RBAC Security Console (`/admin/users`)**
   - Tier 0 control center for creating employee accounts, configuring monthly gross CTC, assigning role tiers, and deactivating accounts.

9. **⚙️ Admin System Operations & Settings (`/admin/settings`)**
   - Real-time server telemetry (PHP runtime version, framework version, SQLite database file size, process memory usage).
   - One-click SQLite database backup downloader (`/admin/download-db`) and cache clearing utility.

10. **📜 Immutable Database Audit Logs (`/audit-logs`)**
    - Audit log viewer capturing logins, salary updates, payroll approvals, role changes, and IP addresses.

11. **📢 Company Broadcasts & Annual Holiday Calendar (`/announcements`)**
    - Corporate broadcast board for townhall alerts, policy updates, and 2026 gazetted holiday calendar.

12. **🎧 Internal IT & HR Support Helpdesk (`/support`)**
    - Internal support ticket creation (hardware requests, VPN access, software licenses, HR queries) with unique tracking numbers (`TIC-1001`) and status lifecycle management.

---

## 🔑 Demo Login Credentials & Role Matrix

Every role specified in PRD Section 4 has a pre-configured account (Default password for all accounts: `password`):

| Role Tier | Role Name | Demo Email | Access Scope |
| :--- | :--- | :--- | :--- |
| **Tier 0** | Super Admin | `superadmin@prahlix.com` | Master authority across all modules, settings & DB backups. |
| **Tier 0** | Admin | `admin@prahlix.com` | Full system administration and employee RBAC management. |
| **Tier 1** | Chairman | `chairman@prahlix.com` | Macro financial totals only (Valuation, Headcount, YoY Cost). |
| **Tier 2** | CEO | `ceo@prahlix.com` | Company-wide P&L, departmental cost, payroll sign-offs, CRM. |
| **Tier 3** | General Manager (GM) | `gm@prahlix.com` | Cross-department operations & leave escalation approvals. |
| **Tier 3** | CTO | `cto@prahlix.com` | Agile sprint velocity, burndown metrics & bug severity distribution. |
| **Tier 4** | Finance Manager | `finance@prahlix.com` | Payroll batch approval queue, AR aging ledger & client invoices. |
| **Tier 4** | HR Manager | `hr@prahlix.com` | Attendance Lock trigger, payroll draft generator & leave approvals. |
| **Tier 4** | DevOps / SysAdmin | `devops@prahlix.com` | IT hardware asset registry, serial/MAC tracking & server renewals. |
| **Tier 5** | Developer | `dev@prahlix.com` | Assigned Kanban sprint tasks, hardware assets, leave applications & payslips. |
| **Tier 6** | Beta Tester | `beta@prahlix.com` | Sandboxed bug reporting interface & issue ticket status tracking. |

---

## 🔒 Security & Protection Standards

- **Rate Limiting & Attempt Throttling**: Limits failed login attempts to 5 per minute per IP/email.
- **24-Hour Automatic Session Logout**: Enforces absolute 24-hour session lifetime (`SESSION_LIFETIME=1440` in `.env`) with automatic user logout and `SESSION_EXPIRED_24H` audit logging.
- **Password Strength Checker**: Real-time password strength meter checking 8+ characters, uppercase letter, number, and special symbol with live confirmation match verification.
- **CSRF Token Protection**: Active CSRF validation on all forms with graceful session expiration handling in `bootstrap/app.php`.

---

## 🛠️ Installation & Local Setup

### Prerequisites
- PHP 8.2 or higher
- Composer 2.x
- SQLite 3
- Node.js 18+ & NPM (for local Tailwind CSS compilation)

### Setup Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/prahlix/prahlix-erp.git
   cd prahlix-erp
   ```

2. **Install PHP & Node Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment File**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Initialize SQLite Database**
   Ensure `database/database.sqlite` exists:
   ```bash
   touch database/database.sqlite
   ```

5. **Run Migrations & Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Compile Local Tailwind CSS Assets**
   - For local development with live hot-reloading:
     ```bash
     npm run dev
     ```
   - For production build compilation:
     ```bash
     npm run build
     ```

7. **Start Local Server**
   ```bash
   php artisan serve --port=8000
   ```
   Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## 🗄️ Database Schema & Models

- `User`, `Role`, `RoleUser`
- `LeaveType`, `LeaveRequest`, `Attendance`
- `PayrollBatch`, `Payslip`, `SalaryRevision`, `EmployeeBonus`
- `Project`, `Sprint`, `Task`
- `Asset`, `AssetHistory`, `RecurringExpense`
- `Client`, `Lead`, `Milestone`, `Invoice`, `PaymentLedger`
- `OnboardingChecklist`, `Notification`, `AuditLog`, `TrafficLog`
- `Announcement`, `SupportTicket`, `CompanyPolicy`, `Holiday`

---

## 📄 License & Classification

Copyright © 2026 **PRAHLIX TECHNOLOGIES PVT. LTD.** All rights reserved.  
*Classification: Internal Enterprise Confidential.*
