USE clinic_lab06_crm;

INSERT INTO users (name, email, password_hash, role) VALUES
('Admin Clinic', 'admin@clinic.test', '$2y$12$wrf5MMyOjvcd/P821D5ihuRznIlG4xjr45l1gj71tQwhtXwANjLv6', 'admin'),
('Staff Clinic', 'staff@clinic.test', '$2y$12$wrf5MMyOjvcd/P821D5ihuRznIlG4xjr45l1gj71tQwhtXwANjLv6', 'staff');

INSERT INTO patients (name, email, phone, specialty, status, note) VALUES
('Anna Nguyen', 'annanguyen@example.com', '0909001001', 'dental', 'contacted', 'Lead tư vấn dental'),
('Ben Tran', 'bentran@example.com', '0909001002', 'dermatology', 'booked', 'Lead tư vấn dermatology'),
('Chi Le', 'chile@example.com', '0909001003', 'pediatrics', 'inactive', 'Lead tư vấn pediatrics'),
('Duy Pham', 'duypham@example.com', '0909001004', 'cardiology', 'new', 'Lead tư vấn cardiology'),
('Minh Ho', 'minhho@example.com', '0909001005', 'nutrition', 'contacted', 'Lead tư vấn nutrition'),
('Lan Vu', 'lanvu@example.com', '0909001006', 'general', 'booked', 'Lead tư vấn general'),
('Khanh Do', 'khanhdo@example.com', '0909001007', 'dental', 'inactive', 'Lead tư vấn dental'),
('Bao Nguyen', 'baonguyen@example.com', '0909001008', 'dermatology', 'new', 'Lead tư vấn dermatology'),
('Linh Tran', 'linhtran@example.com', '0909001009', 'pediatrics', 'contacted', 'Lead tư vấn pediatrics'),
('Quynh Phan', 'quynhphan@example.com', '0909001010', 'cardiology', 'booked', 'Lead tư vấn cardiology'),
('Huy Le', 'huyle@example.com', '0909001011', 'nutrition', 'inactive', 'Lead tư vấn nutrition'),
('My Dang', 'mydang@example.com', '0909001012', 'general', 'new', 'Lead tư vấn general'),
('An Vo', 'anvo@example.com', '0909001013', 'dental', 'contacted', 'Lead tư vấn dental'),
('Nhi Ly', 'nhily@example.com', '0909001014', 'dermatology', 'booked', 'Lead tư vấn dermatology'),
('Gia Nguyen', 'gianguyen@example.com', '0909001015', 'pediatrics', 'inactive', 'Lead tư vấn pediatrics'),
('Tuan Bui', 'tuanbui@example.com', '0909001016', 'cardiology', 'new', 'Lead tư vấn cardiology'),
('Trang Ho', 'trangho@example.com', '0909001017', 'nutrition', 'contacted', 'Lead tư vấn nutrition'),
('Nam Pham', 'nampham@example.com', '0909001018', 'general', 'booked', 'Lead tư vấn general'),
('Vy Le', 'vyle@example.com', '0909001019', 'dental', 'inactive', 'Lead tư vấn dental'),
('Khoa Tran', 'khoatran@example.com', '0909001020', 'dermatology', 'new', 'Lead tư vấn dermatology');

INSERT INTO appointments (appointment_code, patient_id, patient_name, patient_email, phone, specialty, appointment_date, status, note) VALUES
('APT-2026-0001', 1, 'Anna Nguyen', 'annanguyen@example.com', '0909001001', 'dental', '2026-07-02', 'confirmed', 'Lịch hẹn demo số 1'),
('APT-2026-0002', 2, 'Ben Tran', 'bentran@example.com', '0909001002', 'dermatology', '2026-07-03', 'completed', 'Lịch hẹn demo số 2'),
('APT-2026-0003', 3, 'Chi Le', 'chile@example.com', '0909001003', 'pediatrics', '2026-07-04', 'cancelled', 'Lịch hẹn demo số 3'),
('APT-2026-0004', 4, 'Duy Pham', 'duypham@example.com', '0909001004', 'cardiology', '2026-07-05', 'no_show', 'Lịch hẹn demo số 4'),
('APT-2026-0005', 5, 'Minh Ho', 'minhho@example.com', '0909001005', 'nutrition', '2026-07-06', 'pending', 'Lịch hẹn demo số 5'),
('APT-2026-0006', 6, 'Lan Vu', 'lanvu@example.com', '0909001006', 'general', '2026-07-07', 'confirmed', 'Lịch hẹn demo số 6'),
('APT-2026-0007', 7, 'Khanh Do', 'khanhdo@example.com', '0909001007', 'dental', '2026-07-08', 'completed', 'Lịch hẹn demo số 7'),
('APT-2026-0008', 8, 'Bao Nguyen', 'baonguyen@example.com', '0909001008', 'dermatology', '2026-07-09', 'cancelled', 'Lịch hẹn demo số 8'),
('APT-2026-0009', 9, 'Linh Tran', 'linhtran@example.com', '0909001009', 'pediatrics', '2026-07-10', 'no_show', 'Lịch hẹn demo số 9'),
('APT-2026-0010', 10, 'Quynh Phan', 'quynhphan@example.com', '0909001010', 'cardiology', '2026-07-11', 'pending', 'Lịch hẹn demo số 10'),
('APT-2026-0011', 11, 'Huy Le', 'huyle@example.com', '0909001011', 'nutrition', '2026-07-12', 'confirmed', 'Lịch hẹn demo số 11'),
('APT-2026-0012', 12, 'My Dang', 'mydang@example.com', '0909001012', 'general', '2026-07-13', 'completed', 'Lịch hẹn demo số 12'),
('APT-2026-0013', 13, 'An Vo', 'anvo@example.com', '0909001013', 'dental', '2026-07-14', 'cancelled', 'Lịch hẹn demo số 13'),
('APT-2026-0014', 14, 'Nhi Ly', 'nhily@example.com', '0909001014', 'dermatology', '2026-07-15', 'no_show', 'Lịch hẹn demo số 14'),
('APT-2026-0015', 15, 'Gia Nguyen', 'gianguyen@example.com', '0909001015', 'pediatrics', '2026-07-16', 'pending', 'Lịch hẹn demo số 15'),
('APT-2026-0016', 16, 'Tuan Bui', 'tuanbui@example.com', '0909001016', 'cardiology', '2026-07-17', 'confirmed', 'Lịch hẹn demo số 16'),
('APT-2026-0017', 17, 'Trang Ho', 'trangho@example.com', '0909001017', 'nutrition', '2026-07-18', 'completed', 'Lịch hẹn demo số 17'),
('APT-2026-0018', 18, 'Nam Pham', 'nampham@example.com', '0909001018', 'general', '2026-07-19', 'cancelled', 'Lịch hẹn demo số 18'),
('APT-2026-0019', 19, 'Vy Le', 'vyle@example.com', '0909001019', 'dental', '2026-07-20', 'no_show', 'Lịch hẹn demo số 19'),
('APT-2026-0020', 20, 'Khoa Tran', 'khoatran@example.com', '0909001020', 'dermatology', '2026-07-21', 'pending', 'Lịch hẹn demo số 20');
