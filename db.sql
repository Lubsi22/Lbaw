-- Types

-- Clean Up
DROP TYPE IF EXISTS schedule_types CASCADE;
DROP TYPE IF EXISTS status_types CASCADE;

CREATE TYPE schedule_types AS ENUM ('Full-Time', 'Part-Time', 'Remote', 'Hybrid');
CREATE TYPE status_types AS ENUM ('Sent', 'Accepted', 'Rejected');

-- Tables

-- Clean Up

DROP TABLE IF EXISTS notification CASCADE;
DROP TABLE IF EXISTS report CASCADE;
DROP TABLE IF EXISTS favorite CASCADE;
DROP TABLE IF EXISTS scheduled_interview CASCADE;
DROP TABLE IF EXISTS "application" CASCADE;
DROP TABLE IF EXISTS "message" CASCADE;
DROP TABLE IF EXISTS job_offer CASCADE;
DROP TABLE IF EXISTS employer CASCADE;
DROP TABLE IF EXISTS job_seeker CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS "admin" CASCADE;
DROP TYPE IF EXISTS schedule_types CASCADE;
DROP TYPE IF EXISTS status_types CASCADE;
DROP TYPE IF EXISTS user_types CASCADE;


---------- Types ----------

CREATE TYPE schedule_types AS ENUM ('Full-Time', 'Part-Time', 'Remote', 'Hybrid');
CREATE TYPE status_types AS ENUM ('Sent', 'Accepted', 'Rejected');
CREATE TYPE user_types AS ENUM ('Job Seeker', 'Employer');
CREATE TYPE user_status AS ENUM ('Active', 'Blocked', 'Deleted');

---------- Tables ----------

-- Admins
CREATE TABLE admin (
    idAdmin INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    "password" TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE
);

-- Users (Job Seekers and Employers)
CREATE TABLE users (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    userType user_types NOT NULL,
    "name" TEXT NOT NULL,
    username TEXT UNIQUE NOT NULL,
    "password" TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    phoneNumber VARCHAR NOT NULL UNIQUE
        CHECK (length(phoneNumber) = 9 AND phoneNumber ~ '^[0-9]+$'),
    profilePicturePath TEXT,
    "location" TEXT NOT NULL,
    userStatus user_status NOT NULL DEFAULT 'Active',  
);

-- Job Seekers
CREATE TABLE job_seeker (
    idJobSeeker INTEGER PRIMARY KEY REFERENCES users(id) ON UPDATE CASCADE, 
    birthDate DATE NOT NULL CHECK (birthDate <= CURRENT_DATE - INTERVAL '18 years'),
    aboutMe TEXT,
    personalLinks TEXT[],
    "resume" TEXT,
    experience TEXT,
    education TEXT,
    certifications TEXT[],
    languages TEXT[]
);

-- Employers
CREATE TABLE employer (
    idEmployer INTEGER PRIMARY KEY REFERENCES users(id) ON UPDATE CASCADE,
    aboutUs TEXT NOT NULL,
    tag TEXT,
    ceo TEXT NOT NULL,
    chro TEXT,
    team TEXT,
    headquarters TEXT NOT NULL,
    revenue DOUBLE PRECISION CHECK (revenue > 0.0),
    activeJobOffers INTEGER CHECK (activeJobOffers >= 0)
);

-- Job offers
CREATE TABLE job_offer (
    idOffer INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    tag TEXT,
    title TEXT NOT NULL,
    details TEXT NOT NULL,
    companyContext TEXT,
    "description" TEXT NOT NULL,
    listOfRequirements TEXT[] NOT NULL,
    listOfContacts TEXT[] NOT NULL,
    salary DOUBLE PRECISION CHECK (salary > 0.0),
    schedule schedule_types NOT NULL,
    startDate TIMESTAMP WITH TIME ZONE NOT NULL CHECK (startDate >= CURRENT_DATE),
    endDate TIMESTAMP WITH TIME ZONE NOT NULL CHECK (endDate > startDate),
    isActive BOOLEAN NOT NULL DEFAULT TRUE,
    idEmployer INTEGER REFERENCES employer(idEmployer) ON UPDATE CASCADE 
);

-- Messages
CREATE TABLE message (
    idMessage INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    body TEXT NOT NULL,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    idJobSeeker INTEGER REFERENCES job_seeker(idJobSeeker) ON UPDATE CASCADE,  
    idEmployer INTEGER REFERENCES employer(idEmployer) ON UPDATE CASCADE  
);

-- Applications
CREATE TABLE application (
    idApplication INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    briefDescription TEXT NOT NULL,
    cvImagePath TEXT NOT NULL,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    "status" status_types NOT NULL,
    idOffer INTEGER REFERENCES job_offer(idOffer) ON UPDATE CASCADE ON DELETE SET NULL,         
    idJobSeeker INTEGER REFERENCES job_seeker(idJobSeeker) ON UPDATE CASCADE, 
    idEmployer INTEGER REFERENCES employer(idEmployer) ON UPDATE CASCADE    
);

-- Scheduled interviews
CREATE TABLE scheduled_interview (
    idSchedule INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    "date" DATE NOT NULL,
    locationURL TEXT NOT NULL,
    idApplication INTEGER REFERENCES application(idApplication) ON UPDATE CASCADE ON DELETE CASCADE
);

-- Favorites
CREATE TABLE favorite (
    idJobSeeker INTEGER REFERENCES job_seeker(idJobSeeker) ON UPDATE CASCADE ON DELETE CASCADE,  
    idOffer INTEGER REFERENCES job_offer(idOffer) ON UPDATE CASCADE ON DELETE CASCADE,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (idJobSeeker, idOffer)
);

-- Reports
CREATE TABLE report (
    idReport INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    comment TEXT,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    idOffer INTEGER REFERENCES job_offer(idOffer) ON UPDATE CASCADE,            
    id INTEGER REFERENCES users(id) ON UPDATE CASCADE,                         
    idAdmin INTEGER REFERENCES admin(idAdmin) ON UPDATE CASCADE
);

-- Notifications
CREATE TABLE notification (
    idNotification INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    content TEXT NOT NULL,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    isRead BOOLEAN NOT NULL DEFAULT FALSE,
    id INTEGER REFERENCES users(id) ON UPDATE CASCADE                     
);

-----------------------------------------
-- INDEXES
-----------------------------------------

CREATE INDEX idx_users_email ON users USING BTREE (email);

CREATE INDEX idx_users_location ON users USING BTREE (location);

--CREATE INDEX idx_job_seeker_status ON job_seeker USING BTREE ("status");

CREATE INDEX idx_job_offer_salary ON job_offer USING BTREE (salary);

CREATE INDEX idx_job_offer_schedule ON job_offer USING BTREE (schedule);

CREATE INDEX idx_job_offer_idEmployer ON job_offer USING BTREE (idEmployer);

CREATE INDEX idx_job_offer_dates ON job_offer USING BTREE (startDate, endDate);

CREATE INDEX idx_application_timestamp ON application USING BTREE ("timestamp");

-- FTS INDEXES

CREATE INDEX idx_fts_job_offer ON job_offer USING GIN (
    to_tsvector('english', coalesce(title, '') || ' ' ||
                            coalesce(details, '') || ' ' ||
                            coalesce(description, '') || ' ' ||
                            coalesce(companyContext, '') || ' ' ||
                            array_to_string(listOfRequirements, ' ', ''))
);

CREATE INDEX idx_fts_job_seeker ON job_seeker USING GIN (
    to_tsvector('english', coalesce(aboutMe, '') || ' ' ||
                            coalesce("resume", '') || ' ' ||
                            coalesce(experience, '') || ' ' ||
                            coalesce(education, '') || ' ' ||
                            array_to_string(certifications, ' ', '') || ' ' ||
                            array_to_string(languages, ' ', ''))
);
