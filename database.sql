CREATE DATABASE IF NOT EXISTS ymca_sl CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ymca_sl;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS resource_views, forum_replies, forum_topics, training_progress, event_registrations, resources, mentor_profiles, mentorships, events, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('member','admin') NOT NULL DEFAULT 'member',
 interests VARCHAR(255) NULL,
 bio TEXT NULL,
 phone VARCHAR(30) NULL,
 location VARCHAR(120) NULL,
 profile_picture VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 last_login TIMESTAMP NULL DEFAULT NULL,
 INDEX idx_users_role(role), INDEX idx_users_created(created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mentor_profiles (
 user_id INT UNSIGNED PRIMARY KEY,
 expertise VARCHAR(255) NOT NULL,
 availability VARCHAR(255) NULL,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE events (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 description TEXT NOT NULL,
 type ENUM('event','workshop','training') NOT NULL,
 location VARCHAR(180) NOT NULL,
 event_date DATETIME NOT NULL,
 capacity INT UNSIGNED NOT NULL DEFAULT 50,
 created_by INT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_events_date(event_date), INDEX idx_events_type(type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE event_registrations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 event_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 status ENUM('registered','cancelled','attended') NOT NULL DEFAULT 'registered',
 registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_event_user(event_id,user_id),
 FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_registration_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resources (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 description TEXT NULL,
 category VARCHAR(100) NOT NULL,
 file_or_url VARCHAR(500) NULL,
 type VARCHAR(30) NOT NULL DEFAULT 'link',
 uploaded_by INT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_resources_category(category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resource_views (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 resource_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_resource_user(resource_id,user_id),
 FOREIGN KEY(resource_id) REFERENCES resources(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE training_progress (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 resource_id INT UNSIGNED NULL,
 course_name VARCHAR(180) NULL,
 percent_complete TINYINT UNSIGNED NOT NULL DEFAULT 0,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(resource_id) REFERENCES resources(id) ON DELETE SET NULL,
 INDEX idx_progress_user(user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE forum_topics (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 category VARCHAR(100) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_topics_category(category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE forum_replies (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 topic_id INT UNSIGNED NOT NULL,
 user_id INT UNSIGNED NOT NULL,
 body TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(topic_id) REFERENCES forum_topics(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE mentorships (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 mentor_id INT UNSIGNED NOT NULL,
 mentee_id INT UNSIGNED NOT NULL,
 status ENUM('pending','active','declined') NOT NULL DEFAULT 'pending',
 message TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(mentor_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(mentee_id) REFERENCES users(id) ON DELETE CASCADE,
 INDEX idx_mentorship_status(status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users(full_name,email,password_hash,role,interests,bio,phone,location,created_at) VALUES
('YMCA Admin','admin@ymcasl.org','$2y$10$CQEBeL.TnGf1TuLWgsgz1.ZVZUArhIcGt6m4srkJRSwbKXENzGS7W','admin','Community, Leadership','YMCA Sierra Leone platform administrator','+232 78 952 805','Freetown','2026-01-15 09:00:00'),
('Alpheous Conteh','alpheous@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Web development, Leadership','Young member interested in digital innovation and community leadership','+232 76 123 456','Freetown','2026-09-12 10:30:00'),
('Fatu Kamara','fatu.kamara@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Entrepreneurship, Livelihoods','Entrepreneurship mentor supporting women-led small businesses','+232 76 234 567','Murray Town','2026-08-20 11:00:00'),
('Mohamed Sesay','mohamed.sesay@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Digital Skills, Career Readiness','Career mentor and information technology facilitator','+232 77 345 678','Lumley','2026-07-10 09:15:00'),
('Mariatu Koroma','mariatu.koroma@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Health, Leadership','Community health advocate and youth leader','+232 78 456 789','Calaba Town','2026-10-01 14:20:00'),
('Abdul Kargbo','abdul.kargbo@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Web development, Financial Literacy','Aspiring software developer interested in financial inclusion','+232 79 567 890','Wilberforce','2026-10-15 12:00:00'),
('Isatu Bangura','isatu.bangura@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Leadership, Health','YMCA volunteer and health outreach coordinator','+232 76 678 901','Kossoh Town','2026-11-03 08:45:00'),
('Ibrahim Turay','ibrahim.turay@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Financial Literacy, Entrepreneurship','Student interested in enterprise and personal finance','+232 77 789 012','Makeni','2026-11-08 16:10:00'),
('Aminata Jalloh','aminata.jalloh@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Digital Skills, Career Readiness','Graphic design enthusiast and recent graduate','+232 78 890 123','Congo Cross','2026-11-16 10:05:00'),
('Samuel Rogers','samuel.rogers@ymcasl.org','$2y$10$/gA8J8D82hfyCSziOboOXOabAsc6olUdyoDU/uFFqGlpWPd5eKgme','member','Leadership, Faith and Service','Community organiser focused on service and volunteering','+232 79 901 234','Aberdeen','2026-11-20 13:25:00');

INSERT INTO mentor_profiles(user_id,expertise,availability) VALUES
(3,'Entrepreneurship, Livelihoods and Small Business','Mondays and Thursdays, 16:00-18:00'),
(4,'Digital Skills, Web Basics and Career Readiness','Tuesdays and Saturdays, 09:00-12:00'),
(5,'Youth Leadership and Community Health','Wednesday evenings');

INSERT INTO events(title,description,type,location,event_date,capacity,created_by) VALUES
('Youth Leadership Workshop','Practical training in team leadership, ethical decision-making and community action.','workshop','32 Fort Street, Freetown','2026-12-12 10:00:00',40,1),
('Digital Skills Bootcamp','A hands-on introduction to digital tools, online safety and web basics.','training','YMCA Skills Centre, Freetown','2026-12-19 09:30:00',35,1),
('Community Clean-up in Freetown','Members will work together to clean and improve a community area in Aberdeen.','event','Aberdeen Beach, Freetown','2027-01-09 08:00:00',60,1),
('Entrepreneurship Training','Learn to develop a business idea, calculate costs and prepare a simple plan.','training','32 Fort Street, Freetown','2027-01-16 10:00:00',45,1),
('Career Readiness Masterclass','CV writing, interview practice and personal branding for young job seekers.','workshop','YMCA Skills Centre, Freetown','2027-01-23 11:00:00',50,1),
('Financial Literacy for Youth','Budgeting, saving and responsible financial planning for everyday life.','training','YMCA Community Hall','2027-02-06 10:30:00',40,1),
('Youth Health and Wellness Forum','An open forum on physical, mental and community wellbeing.','event','Lumley YMCA Hall','2027-02-20 14:00:00',70,1),
('Web Development Foundations','Learn HTML and CSS and build a simple responsive web page.','workshop','YMCA Digital Lab','2027-02-27 09:30:00',30,1);

INSERT INTO event_registrations(event_id,user_id,status) VALUES
(1,2,'registered'),(2,2,'registered'),(3,2,'registered'),(4,3,'registered'),(1,4,'attended'),(5,6,'registered'),(6,7,'registered'),(3,8,'registered'),(1,5,'attended');

INSERT INTO resources(title,description,category,file_or_url,type,uploaded_by) VALUES
('ILO Youth Employment Overview','Information from the ILO about youth employment.','Career Readiness','https://www.ilo.org/topics-and-sectors/youth-employment','link',1),
('Introduction to Web Basics','Foundations of HTML, CSS and responsive web pages.','Web Development','https://developer.mozilla.org/en-US/docs/Learn','link',1),
('CV and Interview Checklist','Prepare a strong CV and practise interview answers.','Career Readiness','https://example.org/cv-checklist','link',1),
('Adolescent Participation and Civic Engagement','UNICEF guidance on adolescent participation and civic engagement.','Leadership','https://www.unicef.org/documents/engaged-and-heard-guidelines-adolescent-participation-and-civic-engagement','link',1),
('Personal Budget Template','A simple worksheet for income, expenses and savings.','Financial Literacy','https://example.org/budget-template','link',1),
('Starting a Small Enterprise','Steps for validating and launching a small business.','Entrepreneurship','https://example.org/enterprise-guide','link',1),
('WHO Health Promotion','World Health Organization information about health promotion.','Health','https://www.who.int/health-topics/health-promotion','link',1),
('Digital Safety for Young People','Recognise scams and protect private information online.','Web Development','https://example.org/digital-safety','link',1),
('Faith and Service Reflection','A reflective guide to serving communities with purpose.','Leadership','https://example.org/faith-service','link',1),
('Volunteer Project Planner','Plan roles, tasks and timelines for community projects.','Leadership','https://example.org/project-planner','link',1),
('Financial Planning Basics','Understand goals, budgets and responsible saving.','Financial Literacy','https://example.org/financial-planning','link',1),
('WHO Healthy Diet','World Health Organization advice on healthy eating and nutrition.','Health','https://www.who.int/news-room/fact-sheets/detail/healthy-diet','link',1);

INSERT INTO training_progress(user_id,course_name,percent_complete) VALUES
(2,'Digital Skills Workshop',75),(2,'Leadership Basics',40),(2,'Career Readiness',20),(3,'Entrepreneurship Training',60),(4,'Web Development Foundations',85),(5,'Community Health',55),(6,'Web Development Foundations',30),(7,'Financial Literacy',70),(8,'Career Readiness',45),(9,'Leadership Basics',35);

INSERT INTO forum_topics(user_id,title,body,category) VALUES
(2,'What helped you finish your first CV?','I am preparing my first CV. What sections and examples made the biggest difference for you?','Career Corner'),
(3,'Starting a small garden project','Our community group is considering a small garden project. What is needed for a realistic launch?','Livelihoods'),
(4,'Best free resources for learning HTML','Please share free and accessible resources for beginners learning HTML and CSS.','Digital Skills'),
(5,'Planning a neighbourhood health event','How can we organise an inclusive health awareness event in our community?','Health'),
(6,'Finding a mentor for web development','I would appreciate advice from anyone working in software or digital careers.','Mentorship'),
(7,'Saving with irregular income','How do members manage savings when income is variable each month?','Financial Literacy'),
(9,'Volunteer opportunities in Freetown','Which youth service opportunities are open this season?','Community Service');

INSERT INTO forum_replies(topic_id,user_id,body) VALUES
(1,4,'Focus on clear achievements and keep each section concise.'),(1,8,'Ask a mentor to review it and tailor it to each vacancy.'),(1,9,'Include a short skills section even before you have much work experience.'),(2,7,'Start with a small plot and a written weekly budget.'),(3,2,'The Mozilla web development learning path is a useful starting point.'),(4,5,'Begin with local clinics and community leaders to confirm access needs.'),(5,3,'My mentoring availability is open for web and career questions.'),(6,7,'A small automatic saving routine can help when income arrives unpredictably.'),(7,10,'The Saturday clean-up activity is a good first volunteer option.');

INSERT INTO mentorships(mentor_id,mentee_id,status,message) VALUES
(3,2,'active','I would like guidance on turning my small business idea into a plan.'),(4,6,'pending','Please help me plan a web development learning path.'),(5,7,'declined','I am seeking advice on community health projects.'),(3,8,'pending','I want to improve my financial literacy and entrepreneurship skills.'),(4,9,'active','I would like support preparing for my first technology interview.');
