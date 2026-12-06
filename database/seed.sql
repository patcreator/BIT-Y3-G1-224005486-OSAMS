-- ============================================================================
-- ONLINE SCHOOL ALUMNI MANAGEMENT SYSTEM
-- Initial Seed Data (MySQL 8+ / MariaDB 10.6+)
--
-- Default Accounts for Verification:
--   Administrator: username = patrick_admin | email = admin@schoolalumni.edu.rw  | password = Admin@2026!
--   Active Staff:  username = j_uwimana     | email = staff@schoolalumni.edu.rw  | password = Staff@2026!
--   Pending Staff: username = e_mugisha     | email = emugisha@schoolalumni.edu.rw | password = Staff@2026!
--   Alumni 1:      username = aline_m       | email = aline.mukamana@alumni.rw   | password = Alumni@2026!
--   Alumni 2:      username = eric_h        | email = eric.habimana@alumni.rw    | password = Alumni@2026!
--   Alumni 3:      username = diane_i       | email = diane.iradukunda@alumni.rw | password = Alumni@2026!
-- ============================================================================

SET NAMES utf8mb4;
USE `online_school_alumni`;

-- ----------------------------------------------------------------------------
-- 1. System Settings
-- ----------------------------------------------------------------------------
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('school_name', 'Univerisity of RWANDA', 'general'),
('system_name', 'Online School Alumni Management System', 'general'),
('system_tagline', 'Connecting Generations of Excellence, Leadership, and Community Impact', 'general'),
('logo_text', 'SP', 'branding'),
('logo_url', '', 'branding'),
('contact_email', 'alumni.office@schoolalumni.edu.rw', 'contact'),
('contact_phone', '+250 788 304 510', 'contact'),
('contact_address', 'KN 5 Rd, Kacyiru, Kigali, Rwanda', 'contact'),
('theme_primary_navy', '#142B4A', 'theme'),
('theme_dark_navy', '#0B1B32', 'theme'),
('theme_accent_blue', '#3B82F6', 'theme'),
('allow_alumni_registration', '1', 'registration'),
('allow_staff_registration', '1', 'registration'),
('alumni_auto_approve', '1', 'registration'),
('currency_symbol', 'RWF', 'general');

-- ----------------------------------------------------------------------------
-- 2. Users (Administrator, Staff, Alumni)
-- ----------------------------------------------------------------------------
INSERT INTO `users` (`user_id`, `full_name`, `username`, `email`, `phone`, `password_hash`, `role`, `status`, `last_login_at`, `created_at`) VALUES
(1, 'Nshimiyimana Patrick', 'patrick_admin', 'admin@schoolalumni.edu.rw', '+250 788 100 085', '$2y$12$xXYgHS/BhX3gXNkeQsLbnOY.0ngQKRxgzn2RuszWKQ185omYAKhQa', 'admin', 'active', '2026-11-16 08:15:00', '2026-01-10 08:00:00'),
(2, 'Jeanette Uwimana', 'j_uwimana', 'staff@schoolalumni.edu.rw', '+250 788 210 340', '$2y$12$inoGoqV6KqSDNVBds5Tqj.jraHpImfDDzLP9Y1IgT5wktJct8D1bW', 'staff', 'active', '2026-11-15 14:20:00', '2026-02-14 09:30:00'),
(3, 'Emmanuel Mugisha', 'e_mugisha', 'emugisha@schoolalumni.edu.rw', '+250 788 450 912', '$2y$12$inoGoqV6KqSDNVBds5Tqj.jraHpImfDDzLP9Y1IgT5wktJct8D1bW', 'staff', 'pending', NULL, '2026-11-14 11:05:00'),
(4, 'Aline Mukamana', 'aline_m', 'aline.mukamana@alumni.rw', '+250 788 511 223', '$2y$12$CdX5dj9sSLoAQgNfTVKqG.VtjiZgzh0p6OicJDIibaai12PansgYG', 'alumni', 'active', '2026-11-15 17:45:00', '2026-03-01 10:15:00'),
(5, 'Eric Habimana', 'eric_h', 'eric.habimana@alumni.rw', '+250 788 622 334', '$2y$12$CdX5dj9sSLoAQgNfTVKqG.VtjiZgzh0p6OicJDIibaai12PansgYG', 'alumni', 'active', '2026-11-12 09:10:00', '2026-03-18 15:00:00'),
(6, 'Diane Iradukunda', 'diane_i', 'diane.iradukunda@alumni.rw', '+250 788 733 445', '$2y$12$CdX5dj9sSLoAQgNfTVKqG.VtjiZgzh0p6OicJDIibaai12PansgYG', 'alumni', 'active', '2026-11-10 16:30:00', '2026-04-05 12:00:00'),
(7, 'Claude Ndayisaba', 'claude_n', 'claude.ndayisaba@alumni.rw', '+250 788 844 556', '$2y$12$CdX5dj9sSLoAQgNfTVKqG.VtjiZgzh0p6OicJDIibaai12PansgYG', 'alumni', 'suspended', '2026-09-20 11:25:00', '2026-05-12 14:40:00'),
(8, 'Chantal Ingabire', 'c_ingabire', 'cingabire@schoolalumni.edu.rw', '+250 788 955 667', '$2y$12$inoGoqV6KqSDNVBds5Tqj.jraHpImfDDzLP9Y1IgT5wktJct8D1bW', 'staff', 'active', '2026-11-14 10:00:00', '2026-06-01 08:45:00');

-- ----------------------------------------------------------------------------
-- 3. Staff Records
-- ----------------------------------------------------------------------------
INSERT INTO `staff` (`staff_id`, `user_id`, `full_name`, `department`, `position`, `phone`, `email`, `status`, `created_at`) VALUES
(1, 2, 'Jeanette Uwimana', 'Alumni Relations & Advancement', 'Senior Alumni Coordinator', '+250 788 210 340', 'staff@schoolalumni.edu.rw', 'active', '2026-02-14 09:30:00'),
(2, 3, 'Emmanuel Mugisha', 'Finance & Development', 'Development Officer', '+250 788 450 912', 'emugisha@schoolalumni.edu.rw', 'pending', '2026-11-14 11:05:00'),
(3, 8, 'Chantal Ingabire', 'Academic Affairs & Career Services', 'Career Liaison Specialist', '+250 788 955 667', 'cingabire@schoolalumni.edu.rw', 'active', '2026-06-01 08:45:00');

-- ----------------------------------------------------------------------------
-- 4. Staff Permissions (Configurable per Staff User)
-- ----------------------------------------------------------------------------
INSERT INTO `user_permissions` (`user_id`, `permission_key`, `granted_by`) VALUES
(2, 'manage_alumni', 1),
(2, 'manage_events', 1),
(2, 'manage_donations', 1),
(2, 'view_reports', 1),
(2, 'view_activity_logs', 1),
(8, 'manage_events', 1),
(8, 'view_reports', 1);

-- ----------------------------------------------------------------------------
-- 5. Alumni Records (Linked + Admin-created unlinked records)
-- ----------------------------------------------------------------------------
INSERT INTO `alumni` (`alumni_id`, `user_id`, `full_name`, `graduation_year`, `course`, `phone`, `email`, `bio`, `current_organization`, `job_title`, `is_public`, `record_status`, `created_at`) VALUES
(1, 4, 'Aline Mukamana', 2019, 'Computer Science & Software Engineering', '+250 788 511 223', 'aline.mukamana@alumni.rw', 'Lead backend engineer passionate about mentoring STEM students and supporting digital literacy initiatives.', 'Kigali Innovation Hub', 'Senior Software Engineer', 1, 'active', '2026-03-01 10:15:00'),
(2, 5, 'Eric Habimana', 2017, 'Business Administration & Finance', '+250 788 622 334', 'eric.habimana@alumni.rw', 'Financial analyst specializing in East African capital markets and scholarship endowment management.', 'Bank of Kigali Group', 'Investment Portfolio Manager', 1, 'active', '2026-03-18 15:00:00'),
(3, 6, 'Diane Iradukunda', 2021, 'Biomedical Sciences & Public Health', '+250 788 733 445', 'diane.iradukunda@alumni.rw', 'Public health researcher focused on community wellness and youth health education programs.', 'Rwanda Biomedical Centre', 'Clinical Research Associate', 1, 'active', '2026-04-05 12:00:00'),
(4, 7, 'Claude Ndayisaba', 2018, 'Civil & Environmental Engineering', '+250 788 844 556', 'claude.ndayisaba@alumni.rw', 'Infrastructure project engineer.', 'Horizon Construction Ltd', 'Site Engineer', 0, 'suspended', '2026-05-12 14:40:00'),
(5, NULL, 'Sandrine Kamanzi', 2020, 'Information Systems & Data Analytics', '+250 788 309 118', 'sandrine.kamanzi@alumni.rw', 'Data scientist supporting educational analytics across regional schools. (Administrator-registered record awaiting account link)', 'Smart Africa Secretariat', 'Data Analytics Specialist', 1, 'active', '2026-07-19 09:20:00'),
(6, NULL, 'Olivier Nkurunziza', 2016, 'Economics & Quantitative Methods', '+250 788 412 890', 'olivier.nkurunziza@alumni.rw', 'Macroeconomic policy advisor and guest lecturer for graduating classes.', 'Ministry of Finance & Economic Planning', 'Senior Policy Economist', 1, 'active', '2026-08-03 11:10:00'),
(7, NULL, 'Grace Uwase', 2023, 'Computer Science & Software Engineering', '+250 788 776 201', 'grace.uwase@alumni.rw', 'Cloud systems specialist and coordinator for the Young Alumni Chapter.', 'Irembo', 'Cloud Reliability Engineer', 1, 'active', '2026-09-14 16:05:00'),
(8, NULL, ' Jean-Paul Bizimana', 2015, 'Mechanical & Energy Engineering', '+250 788 601 449', 'jp.bizimana@alumni.rw', 'Renewable energy entrepreneur building solar microgrids for rural schools.', 'EcoPower Rwanda', 'Founder & Managing Director', 1, 'active', '2026-10-02 13:50:00');

UPDATE `alumni` SET `full_name` = TRIM(`full_name`);

-- ----------------------------------------------------------------------------
-- 6. Events (Upcoming Published, Completed, Draft, Cancelled)
-- ----------------------------------------------------------------------------
INSERT INTO `events` (`event_id`, `title`, `event_date`, `venue`, `description`, `status`, `created_by`, `created_at`) VALUES
(1, '2026 Annual Alumni Homecoming & Gala Dinner', '2026-12-12 18:00:00', 'Kigali Convention Centre — Auditorium B', 'Join fellow graduates, faculty leadership, and honored guests for our flagship Annual Homecoming Gala. Highlights include the Distinguished Alumni Awards, 10-year reunion recognition, and the 2027 STEM Scholarship Endowment presentation.', 'published', 1, '2026-09-01 09:00:00'),
(2, 'STEM & Innovation Career Mentorship Summit', '2026-12-04 09:30:00', 'Main School Campus — Innovation Hall', 'An interactive full-day mentorship forum pairing alumni industry leaders in engineering, healthcare, finance, and software technology with final-year students and recent graduates.', 'published', 2, '2026-10-05 11:20:00'),
(3, 'East African Alumni Founders & Leadership Breakfast', '2027-01-23 08:00:00', 'Kigali Marriott Hotel — Virunga Ballroom', 'Networking roundtable for alumni entrepreneurs, executives, and civic leaders exploring collaborative community initiatives and internship placements for graduates.', 'published', 1, '2026-10-28 14:15:00'),
(4, 'Science Laboratory Modernization Fundraising Drive', '2026-08-22 10:00:00', 'Main School Campus — Centennial Quadrangle', 'Completed fundraising convocation and campus tour dedicated to equipping the modernized Physics, Robotics, and Biomedical Science laboratories.', 'completed', 1, '2026-06-15 10:00:00'),
(5, 'Class of 2016 Ten-Year Reunion Symposium', '2026-10-17 15:00:00', 'School Amphitheatre & Alumni Lounge', 'Celebratory ten-year reunion gathering featuring campus heritage tours, faculty tributes, and the Class of 2016 Library Digitalization Pledge.', 'completed', 2, '2026-08-10 13:00:00'),
(6, '2027 Regional Chapter Coordinators Planning Workshop', '2027-02-14 10:00:00', 'Hybrid — Alumni Boardroom & Virtual', 'Internal planning session for cohort representatives to finalize the 2027 regional outreach calendar.', 'draft', 1, '2026-11-12 16:00:00');

-- ----------------------------------------------------------------------------
-- 7. Donations (Recorded against Valid Alumni & Events)
-- ----------------------------------------------------------------------------
INSERT INTO `donations` (`donation_id`, `alumni_id`, `event_id`, `amount`, `donated_at`, `created_by`, `reference_code`, `notes`) VALUES
(1, 2, 4, 1500000.00, '2026-08-22', 1, 'DON-2026-0001', 'Contribution toward analytical balances and laboratory workstations.'),
(2, 1, 4, 850000.00, '2026-08-24', 2, 'DON-2026-0002', 'Sponsorship for 5 embedded systems & robotics student kits.'),
(3, 6, 5, 1200000.00, '2026-10-17', 1, 'DON-2026-0003', 'Class of 2016 Digital Library e-journal subscription pledge.'),
(4, 8, 4, 2000000.00, '2026-08-25', 1, 'DON-2026-0004', 'Solar backup power unit contribution for the Science Laboratory block.'),
(5, 3, 1, 450000.00, '2026-11-02', 2, 'DON-2026-0005', 'Annual Scholarship Endowment contribution ahead of Homecoming Gala.'),
(6, 1, 1, 600000.00, '2026-11-10', 1, 'DON-2026-0006', '2027 Women in Computing Scholarship Fund contribution.'),
(7, 5, 2, 350000.00, '2026-11-12', 2, 'DON-2026-0007', 'Career Mentorship Summit student workshop materials sponsorship.');

-- ----------------------------------------------------------------------------
-- 8. Notifications
-- ----------------------------------------------------------------------------
INSERT INTO `notifications` (`notification_id`, `user_id`, `target_role`, `title`, `message`, `type`, `link`, `is_read`, `created_by`, `created_at`) VALUES
(1, NULL, 'all', '2026 Annual Alumni Homecoming Registration Open', 'Our flagship Annual Alumni Homecoming & Gala Dinner takes place on December 12, 2026 at Kigali Convention Centre. View the event schedule in the Events portal.', 'announcement', '/portal/events', 0, 1, '2026-11-01 09:00:00'),
(2, 1, 'admin', 'Pending Staff Registration Requires Review', 'Emmanuel Mugisha (Finance & Development) submitted a staff account registration awaiting administrator approval.', 'warning', '/admin/staff?status=pending', 0, NULL, '2026-11-14 11:05:05'),
(3, 2, 'user', 'Staff Permissions Updated', 'Administrator Nshimiyimana Patrick granted Alumni, Event, Donation, and Reporting management permissions to your staff account.', 'success', '/portal/dashboard', 1, 1, '2026-02-14 10:00:00'),
(4, 4, 'user', 'Donation Receipt Recorded — DON-2026-0006', 'Thank you! Your contribution of RWF 600,000.00 toward the 2026 Annual Alumni Homecoming & Gala Dinner has been officially recorded.', 'success', '/portal/donations', 0, 1, '2026-11-10 14:20:00'),
(5, 5, 'user', 'Welcome to the Online School Alumni Portal', 'Your alumni profile has been verified and linked. Explore upcoming mentorship summits and alumni initiatives.', 'info', '/portal/profile', 1, 1, '2026-03-18 15:05:00');

-- ----------------------------------------------------------------------------
-- 9. Login History
-- ----------------------------------------------------------------------------
INSERT INTO `login_history` (`user_id`, `identifier_attempted`, `status`, `failure_reason`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'patrick_admin', 'success', NULL, '197.243.24.10', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0.0.0', '2026-11-16 08:15:00'),
(2, 'j_uwimana', 'success', NULL, '197.243.24.18', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_6) Safari/605.1.15', '2026-11-15 14:20:00'),
(4, 'aline_m', 'success', NULL, '197.243.55.82', 'Mozilla/5.0 (X11; Linux x86_64) Firefox/132.0', '2026-11-15 17:45:00'),
(3, 'e_mugisha', 'failed', 'Account pending administrator approval', '197.243.40.19', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Edge/130.0.0.0', '2026-11-14 11:12:00'),
(NULL, 'unknown_visitor', 'failed', 'Account not found', '102.22.141.99', 'Mozilla/5.0 (Linux; Android 14) Chrome/130.0.0.0 Mobile', '2026-11-15 21:04:12');

-- ----------------------------------------------------------------------------
-- 10. Activity Logs (Append-only Audit Trail)
-- ----------------------------------------------------------------------------
INSERT INTO `activity_logs` (`user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'SYSTEM_INIT', 'Settings', 'Initialized Online School Alumni Management System configuration and security policies.', '127.0.0.1', 'System Setup Installer', '2026-01-10 08:00:00'),
(1, 'STAFF_APPROVE', 'Staff', 'Approved staff registration and granted module permissions for Jeanette Uwimana (staff_id #1).', '197.243.24.10', 'Mozilla/5.0 Chrome/130.0', '2026-02-14 09:45:00'),
(4, 'ACCOUNT_REGISTER', 'Auth', 'Registered new alumni account: Aline Mukamana (Class of 2019).', '197.243.55.82', 'Mozilla/5.0 Firefox/132.0', '2026-03-01 10:15:00'),
(1, 'EVENT_CREATE', 'Events', 'Created and published event: 2026 Annual Alumni Homecoming & Gala Dinner (event_id #1).', '197.243.24.10', 'Mozilla/5.0 Chrome/130.0', '2026-09-01 09:00:00'),
(1, 'DONATION_CREATE', 'Donations', 'Recorded donation DON-2026-0006 of RWF 600,000.00 from Aline Mukamana for Homecoming Gala.', '197.243.24.10', 'Mozilla/5.0 Chrome/130.0', '2026-11-10 14:20:00'),
(3, 'ACCOUNT_REGISTER', 'Auth', 'Submitted staff account registration awaiting administrator approval: Emmanuel Mugisha.', '197.243.40.19', 'Mozilla/5.0 Edge/130.0', '2026-11-14 11:05:00'),
(1, 'USER_LOGIN', 'Auth', 'Administrator Nshimiyimana Patrick signed in successfully.', '197.243.24.10', 'Mozilla/5.0 Chrome/130.0', '2026-11-16 08:15:00');
