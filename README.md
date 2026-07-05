# Clinic Appointment CRM - PHP Lab06 Final

Mini project PHP Secure MVC cho phòng khám: quản lý bệnh nhân tiềm năng (`patients`) và lịch hẹn khám (`appointments`). Project dùng Front Controller, Router, PDO MySQL, session login, secure form, PRG, honeypot/rate limit, CRUD, search/pagination/sort whitelist và 404/405/500 safe error.

## 1. Yêu cầu môi trường

- PHP 8.1+
- MySQL/MariaDB
- Git
- Browser/Postman/curl

## 2. Cài đặt database

Nếu dùng XAMPP trên Windows, mở **XAMPP Control Panel** và bấm **Start** MySQL trước.

PowerShell:

```powershell
Get-Content database/schema.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root -p
Get-Content database/seed.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root -p clinic_lab06_crm
```

Nếu MySQL đã có trong `PATH`, có thể dùng:

```powershell
Get-Content database/schema.sql | mysql -u root -p
Get-Content database/seed.sql | mysql -u root -p clinic_lab06_crm
```

Git Bash / CMD:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p clinic_lab06_crm < database/seed.sql
```

## 3. Chạy server

```bash
php -S localhost:8000 -t public
```

Mở: `http://localhost:8000`

## 4. Tài khoản demo

- Admin: `admin@clinic.test` / `123456`
- Staff: `staff@clinic.test` / `123456`

## 5. Route chính

| Method | URL | Controller@Action | Ý nghĩa |
|---|---|---|---|
| GET | `/` | HomeController@index | Trang giới thiệu hoặc redirect dashboard |
| GET | `/login` | AuthController@login | Form login |
| POST | `/login` | AuthController@handleLogin | Verify password + regenerate session |
| POST | `/logout` | AuthController@logout | Logout sạch |
| GET | `/dashboard` | DashboardController@index | Dashboard yêu cầu login |
| GET | `/public-patients/create` | PublicPatientController@create | Form công khai |
| POST | `/public-patients` | PublicPatientController@store | Validate + honeypot/rate limit + PRG |
| GET | `/patients` | PatientController@index | List/search/pagination/sort |
| GET | `/patients/create` | PatientController@create | Form thêm bệnh nhân |
| POST | `/patients/store` | PatientController@store | Create + duplicate handling + PRG |
| GET | `/patients/edit?id=1` | PatientController@edit | Form sửa bệnh nhân |
| POST | `/patients/update` | PatientController@update | Update + PRG |
| POST | `/patients/delete` | PatientController@delete | Delete bằng POST |
| GET | `/appointments` | AppointmentController@index | List/search/pagination/sort |
| GET | `/appointments/create` | AppointmentController@create | Form thêm lịch hẹn |
| POST | `/appointments/store` | AppointmentController@store | Create + duplicate handling + PRG |
| GET | `/appointments/edit?id=1` | AppointmentController@edit | Form sửa lịch hẹn |
| POST | `/appointments/update` | AppointmentController@update | Update + PRG |
| POST | `/appointments/delete` | AppointmentController@delete | Delete bằng POST |
| GET | `/health` | HealthController@index | JSON app/database status |

## 6. Cấu trúc thư mục

```text
lab06-clinic-appointment-crm/
├── public/index.php
├── public/assets/style.css
├── config/app.php, database.php
├── app/Core
├── app/Controllers
├── app/Services
├── app/Repositories
├── app/Views
├── database/schema.sql, seed.sql, explain.sql
├── storage/logs
└── tests
```

## 7. Lưu ý debug/prod

- `APP_DEBUG=true`: hiển thị lỗi ngắn khi dev.
- `APP_DEBUG=false`: render trang 500 an toàn, không hiện SQLSTATE/tên bảng/path/stack trace cho user.
- Lỗi được ghi vào `storage/logs/app.log`.

## 8. Git gợi ý

```bash
git init
git add database config && git commit -m "Add database schema and config"
git add app/Core public/index.php && git commit -m "Add front controller router and core helpers"
git add app/Repositories app/Services && git commit -m "Add service and repository layers"
git add app/Controllers app/Views public/assets && git commit -m "Add MVC controllers and views"
git add README.md tests && git commit -m "Add README and test checklist"
git add . && git commit -m "Complete Lab06 final clinic CRM"
git branch -M main
git remote add origin https://github.com/mnhiiii1211/lab06-clinic-appointment-crm.git
git push -u origin main
```
