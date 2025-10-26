-- Populate Admins
INSERT INTO admin (idAdmin, username, "password", email)
OVERRIDING SYSTEM VALUE
VALUES
(1,'admint', '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K', 'admin@lbaw.com'),
(2, 'support', '$2y$10$HpgpVzbyb7wOodlU9L6DUeNqGy2ktjyaJYvsxmJEn889Z2aDWWMPe', 'support@lbaw.com');

-- Populate Users
INSERT INTO users (id, "name", username, "password", email, phoneNumber, profilePicturePath, "location") 
OVERRIDING SYSTEM VALUE 
VALUES
-- Job Seekers
(1, 'João Silva', 'joaosilva', '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK', 'joao.silva@email.pt', '912345678', '/profiles/joao.jpg', 'Lisboa, Portugal'),
(2, 'Maria Santos', 'mariasantos', '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy', 'maria.santos@email.pt', '923456789', '/profiles/maria.png', 'Porto, Portugal'),
(3, 'Pedro Costa', 'pedrocosta', '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i', 'pedro.costa@email.pt', '934567890', NULL, 'Braga, Portugal'),
(4, 'Ana Oliveira', 'anaoliveira', '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W', 'ana.oliveira@email.pt', '945678901', '/profiles/ana.png', 'Coimbra, Portugal'),
(5, 'Carlos Fernandes', 'carlosf', '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu', 'carlos.fernandes@email.pt', '956789012', NULL, 'Faro, Portugal'),
-- Employers
(6, 'SONAE', 'sonae', '$2y$10$OH9FcvvMgGvj7aD/sfOgh.oR7GrPhFgHo/euKq4xK1bMpayk5ALAK', 'hr@sonae.pt', '967890123', '/companies/sonae.png', 'Maia, Portugal'),
(7, 'Altice Portugal', 'altice', '$2y$10$xyfyFpwzvbg0FBEFBHzAW.mnTehAW1yOVgMvMGrBP76ea0Gd0vzL6', 'careers@altice.pt', '978901234', '/companies/altice.jpg', 'Lisboa, Portugal'),
(8, 'Farfetch', 'farfetch', '$2y$10$mvOz41XSbzH.z7ga6vV8te9QhMIR2AFw26evubhIAX0sTk6/s1RJO', 'recruitment@farfetch.pt', '989012345', '/companies/farfetch.png', 'Porto, Portugal'),
(9, 'EDP Portugal', 'edp', '$2y$10$6uhBFSsbfB.9IabTWH7W4.lL2MvxivipSprNeyKWjgW7ulvxCY9tW', 'jobs@edp.pt', '990123456', NULL, 'Lisboa, Portugal'),
(10, 'Continente', 'continente', '$2y$10$zBa9B6qjFIWB548k3yEWLOTPU.rf9QURyibRjOGZdJ4penLaCdBBS', 'hr@continente.pt', '901234567', '/companies/continente.jpg', 'Matosinhos, Portugal');

-- Populate Job Seekers 
INSERT INTO job_seeker (idJobSeeker, birthDate, "status", aboutMe, personalLinks, "resume", experience, education, certifications, languages) 
OVERRIDING SYSTEM VALUE
VALUES
(1, '1990-05-15', 'Active', 'Software developer with 5+ years of experience in web development', 
 ARRAY['https://github.com/joaosilva', 'https://linkedin.com/in/joaosilva'],
 '/cv/joao_cv.pdf',
 'Senior Developer at TechCompany (2018-2023)',
 'MSc Computer Engineering, University of Porto',
 ARRAY['AWS Certified', 'Scrum Master'],
 ARRAY['Portuguese', 'English']),

(2, '1992-08-22', 'Active', 'Data scientist passionate about machine learning and AI', 
 ARRAY['https://github.com/mariasantos', 'https://linkedin.com/in/mariasantos'],
 '/cv/maria_cv.pdf',
 'Data Analyst at DataCorp (2019-2023)',
 'PhD in Data Science, University of Lisbon',
 ARRAY['TensorFlow Developer', 'Data Science Specialist'],
 ARRAY['Portuguese', 'English', 'French']),

(3, '2004-12-10', 'Looking', 'Full-stack developer specialized in React and Node.js', 
 ARRAY['https://github.com/pedrocosta'],
 '/cv/pedro_cv.pdf', NULL,
 'BSc Software Engineering, University of Minho', NULL,
 ARRAY['Portuguese', 'English']),

(4, '1995-03-30', 'Active', 'Recent graduate looking for first opportunity in software development', 
 ARRAY['https://linkedin.com/in/anaoliveira'],
 '/cv/ana_cv.pdf',
 'Internship at SoftwareHouse (2022)',
 'BSc Computer Science, University of Coimbra',
 ARRAY['Java Certification'],
 ARRAY['Portuguese', 'English', 'Spanish']),

(5, '2001-07-18', 'Active', 'Network and systems engineer with infrastructure experience', 
 ARRAY['https://linkedin.com/in/carlosfernandes'],
 '/cv/carlos_cv.pdf',
 'Network Engineer at TelecomPT (2016-2023)',
 'MSc Electrical Engineering, University of Algarve',
 ARRAY['CCNA', 'CISSP'],
 ARRAY['Portuguese', 'English', 'German']);

-- Populate Employers
INSERT INTO employer (idEmployer, aboutUs, tag, ceo, chro, team, headquarters, revenue, activeJobOffers) 
OVERRIDING SYSTEM VALUE
VALUES
(6, 'Portuguese leader in distribution, present in various retail sectors', 'Retail, Distribution', 'Cláudia Azevedo', NULL, '5000+ employees', 'Maia, Portugal', 7500000000.00, 1),
(7, 'Leading telecommunications operator in Portugal', 'Telecom, Technology', 'Alexandre Fonseca', 'Maria João', '10000+ employees', 'Lisbon, Portugal', 3500000000.00, 1),
(8, 'Global luxury platform connecting creators, sellers and consumers', 'E-commerce, Fashion, Tech', 'José Neves', 'Luísa Andrade', '3000+ employees', 'Porto, Portugal', 2500000000.00, 2),
(9, 'Main company in the electrical sector in Portugal', 'Energy, Utilities', 'Miguel Stilwell d''Andrade', 'Carla Pimenta', '6000+ employees', 'Lisbon, Portugal', NULL, 1),
(10, 'Leading supermarket chain in Portugal', NULL, 'Pedro Soares dos Santos', 'Teresa Santos', '35000+ employees', 'Matosinhos, Portugal', 6800000000.00, 1);

-- Populate Job Offers 
INSERT INTO job_offer (idOffer, tag, title, details, companyContext, "description", listOfRequirements, listOfContacts, salary, schedule, startDate, endDate, idEmployer) 
OVERRIDING SYSTEM VALUE
VALUES
(1, 'Technology', 'Full-Stack Developer', 'Position for web application development', 'SONAE Technology Department', 'We are looking for a full-stack developer to join our digital innovation team', 
 ARRAY['Experience with React and Node.js', 'SQL database knowledge', 'Fluent English'],
 ARRAY['hr@sonae.pt', '+351 221234567'],
 35000.00, 'Full-Time', '2026-02-01 09:00:00+00', '2026-03-15 18:00:00+00', 6),

(2, 'Data Science', 'Data Scientist', 'Data analysis and modeling for business optimization', 'Altice Analytics Team', 'Work with large data volumes to improve telecommunications services', 
 ARRAY['Python and R', 'Machine Learning', 'Advanced SQL', '3+ years experience'],
 ARRAY['careers@altice.pt', '+351 219876543'],
 45000.00, 'Full-Time', '2026-01-20 09:00:00+00', '2026-02-28 18:00:00+00', 7),

(3, 'Fashion Tech', 'React Frontend Developer', 'Interface development for luxury platform', 'Farfetch Engineering Department', 'Create exceptional experiences for our global customers', 
 ARRAY['Advanced React.js', 'TypeScript', 'Unit testing', 'Fluent English'],
 ARRAY['recruitment@farfetch.pt', '+351 225558888'],
 40000.00, 'Hybrid', '2026-02-10 09:00:00+00', '2026-04-10 18:00:00+00', 8),

(4, 'Energy', 'Systems Engineer', 'Technology infrastructure management', 'EDP IT Department', 'Ensure stability and security of critical systems', 
 ARRAY['Linux/Windows Server', 'Networks and security', 'VMware/AWS', '5+ years experience'],
 ARRAY['jobs@edp.pt', '+351 213334444'],
 42000.00, 'Full-Time', '2026-01-25 09:00:00+00', '2026-03-20 18:00:00+00', 9),

(5, 'Retail', 'Junior Data Analyst', 'Sales and operations data analysis', 'Continente Business Intelligence Team', 'Support decision making through data analysis', 
 ARRAY['SQL', 'Advanced Excel', 'Power BI/Tableau', 'Completed professional internship'],
 ARRAY['hr@continente.pt', '+351 227779999'],
 25000.00, 'Full-Time', '2026-02-05 09:00:00+00', '2026-03-30 18:00:00+00', 10),

(6, 'Technology', 'DevOps Engineer', 'CI/CD pipeline automation and management', 'Farfetch Cloud Team', 'Implement and maintain scalable cloud infrastructures', 
 ARRAY['Docker/Kubernetes', 'AWS/Azure', 'Terraform', 'GitLab CI/Jenkins'],
 ARRAY['tech.recruitment@farfetch.pt', '+351 226667777'],
 50000.00, 'Remote', '2026-02-15 09:00:00+00', '2026-04-30 18:00:00+00', 8);

-- Populate Applications
INSERT INTO application (idApplication, briefDescription, cvImagePath, "timestamp", idOffer, idJobSeeker, idEmployer) 
OVERRIDING SYSTEM VALUE
VALUES
(1, 'Application for Full-Stack Developer with React and Node.js experience', '/applications/joao_fullstack.pdf', '2024-01-22 10:00:00+00', 1, 1, 6),
(2, 'Interest in Data Scientist position with machine learning background', '/applications/maria_datascientist.pdf', '2024-01-18 10:00:00+00', 2, 2, 7),
(3, 'Application for React Frontend Developer with e-commerce portfolio', '/applications/pedro_frontend.pdf', '2024-01-25 10:00:00+00', 3, 3, 8),
(4, 'First application for Junior Data Analyst position', '/applications/ana_dataanalyst.pdf', '2024-01-30 10:00:00+00', 5, 4, 10),
(5, 'Application for Systems Engineer with infrastructure experience', '/applications/carlos_systems.pdf', '2024-01-20 10:00:00+00', 4, 5, 9);

-- Populate Messages 
INSERT INTO message (idMessage, body, "timestamp", idJobSeeker, idEmployer) 
OVERRIDING SYSTEM VALUE
VALUES
(1, 'Hello, I''m interested in the Full-Stack Developer position. Could I get more information about the selection process?', '2024-01-22 10:30:00+00', 1, 6),
(2, 'Thank you for your interest! We will send more information by email in the coming days.', '2024-01-22 14:15:00+00', 1, 6),
(3, 'I would like to know if the Data Scientist position allows partial remote work.', '2024-01-19 09:45:00+00', 2, 7),
(4, 'Yes, we have a hybrid regime with 3 days in the office and 2 days remote.', '2024-01-19 16:20:00+00', 2, 7);

-- Populate Scheduled Interviews 
INSERT INTO scheduled_interview (idSchedule, "date", locationURL, idApplication) 
OVERRIDING SYSTEM VALUE
VALUES
(1, '2025-12-05 14:30:00+00', 'https://meet.google.com/sonae-interview-joao', 1),
(2, '2025-11-28 11:00:00+00', 'https://teams.microsoft.com/altice-maria-interview', 2),
(3, '2026-01-12 15:00:00+00', 'Headquarters - Porto, Portugal', 3);

-- Populate Favorite
INSERT INTO favorite (idJobSeeker, idOffer, "timestamp") 
OVERRIDING SYSTEM VALUE
VALUES
(1, 3, '2025-10-20 16:45:00+00'),
(1, 6, '2025-08-21 11:20:00+00'),
(2, 2, '2025-10-18 14:30:00+00'),
(3, 3, '2025-09-22 09:15:00+00'),
(4, 5, '2025-09-25 13:40:00+00');

-- Populate Reviews 
INSERT INTO review (idReview, comment, "timestamp", idOffer, id, idAdmin) 
OVERRIDING SYSTEM VALUE
VALUES
(1, 'Excellent selection process and transparent communication', '2024-01-28 12:00:00+00', 1, 1, 1),
(2, 'Company with good culture and growth opportunities', '2024-01-26 15:30:00+00', 3, 3, 1),
(3, 'Competitive salary and interesting benefits', '2024-01-29 10:15:00+00', 2, 2, 2);

-- Populate Notifications 
INSERT INTO notification (idNotification, content, "timestamp", isRead, id)
OVERRIDING SYSTEM VALUE
VALUES
(1, 'Your application for Full-Stack Developer has been received', '2024-01-22 10:31:00+00', TRUE, 1),
(2, 'You have a new message from SONAE', '2024-01-22 14:16:00+00', TRUE, 1),
(3, 'Your interview has been scheduled for February 5th', '2024-01-25 09:00:00+00', FALSE, 1),
(4, 'New job matching your profile: DevOps Engineer', '2024-01-23 08:30:00+00', FALSE, 3),
(5, 'Your application is under review by the recruitment team', '2024-01-19 11:45:00+00', TRUE, 2);
