# Lab06 Test Cases

| Mã test | Cách test | Kết quả mong đợi |
|---|---|---|
| TC01 | GET /login | Form login hiển thị |
| TC02 | Login sai mật khẩu | Hiện lỗi thân thiện, không tạo session |
| TC03 | Login đúng | Redirect /dashboard, tạo session, flash hiện 1 lần |
| TC04 | GET /dashboard khi chưa login | Redirect /login |
| TC05 | POST /logout | Destroy session, không truy cập dashboard nếu chưa login lại |
| TC06 | Timeout phiên | Quá idle_timeout bị yêu cầu login lại |
| TC07 | Public form thiếu required field | Hiện lỗi cạnh field và giữ old input |
| TC08 | Public form honeypot | website có dữ liệu thì bị từ chối |
| TC09 | Public form hợp lệ | Redirect PRG, flash success, F5 không tạo trùng |
| TC10 | Patient create thiếu required | Không lưu DB, hiện lỗi field |
| TC11 | Patient create hợp lệ | Redirect /patients, flash success |
| TC12 | Patient duplicate email | Lỗi thân thiện, không lộ SQLSTATE |
| TC13 | Patient edit/update | Lấy dữ liệu cũ và update thành công |
| TC14 | Patient delete bằng POST | Xóa thành công; không có GET delete |
| TC15 | Appointment create hợp lệ | Redirect list, flash success |
| TC16 | Appointment duplicate code | Hiện lỗi đúng field |
| TC17 | Search /patients?q=anna | Chỉ hiển thị kết quả khớp |
| TC18 | Page âm/quá lớn | Chuẩn hóa page |
| TC19 | Sort hợp lệ | Sort đúng cột/direction |
| TC20 | Sort nguy hiểm | Không chạy SQL nguy hiểm, dùng sort mặc định |
| TC21 | GET /health | JSON app/db status |
| TC22 | POST /health | 405 Method Not Allowed |
| TC23 | GET /unknown | 404 Not Found |
| TC24 | DB lỗi production | Không hiện SQLSTATE/path/stack trace |
| TC25 | EXPLAIN query list | Query dùng index phù hợp khi filter/sort |
