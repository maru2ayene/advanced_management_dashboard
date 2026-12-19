# Nexa Workspace — Advanced Management Dashboard

A PHP 8 + MySQL management dashboard starter for XAMPP. It includes authentication, role-aware navigation, user administration, profiles, project/task/employee/finance records, file uploads, notifications, messaging, calendar events, reports, activity logs, global search, settings, and support tickets.

## Requirements
- Windows, macOS, or Linux
- XAMPP with Apache, PHP 8+, MySQL/MariaDB
- VS Code or another code editor
- Modern browser

## Installation with XAMPP
1. Extract this folder into `C:\xampp\htdocs\advanced_management_dashboard`.
2. Start **Apache** and **MySQL** from XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Create/import the database by selecting **Import** and choosing `database.sql`. The SQL creates `advanced_dashboard`.
5. Open `config.php`. The default XAMPP settings are host `localhost`, database `advanced_dashboard`, user `root`, empty password. Update `DB_PASS` if your MySQL root account uses a password.
6. Open `http://localhost/advanced_management_dashboard/`.
7. Sign in with:
   - Email: `admin@example.com`
   - Password: `Admin@123`
8. Change the demo password immediately in **My Profile**.

## Important configuration
If you put the project in a folder with a different name, update `BASE_URL` in `config.php`. Keep uploaded files inside `uploads/`; do not expose sensitive files in a public production folder. This starter stores file metadata in MySQL and allows each user to download only their own uploads.

## Included modules
- Overview dashboard with live MySQL counts and finance chart
- User management and six account roles
- Profile and password update
- Projects, tasks, employees, departments, financial transactions, calendar events, support tickets, invoices
- File upload and private per-user downloads
- Notifications, direct messages, reports, activity logs, global search, settings

## Notes about this starter
This is a runnable foundation, not a claim that every advanced feature in the original specification is finished. Features such as fine-grained permission matrices, drag-and-drop Kanban, group chat, live push notifications, leave approval, attendance, invoice PDF generation, Excel export, 2FA, and full calendar UI are planned extensions. The included roles currently provide broad access boundaries; do not deploy publicly until you complete a security review, configure HTTPS, add rate limiting, and test authorization for every module.

## Troubleshooting
- **Database connection unavailable:** import `database.sql`, start MySQL, and check `config.php`.
- **404 Not Found:** ensure the folder is exactly `C:\xampp\htdocs\advanced_management_dashboard` and Apache is running.
- **Access denied for root:** set `DB_PASS` to your actual MySQL root password.
- **CSS/images not loading:** confirm `BASE_URL` matches the project folder name.
