-- Clean Up

DROP TYPE IF EXISTS schedule_types CASCADE;
DROP TYPE IF EXISTS status_types CASCADE;
DROP TYPE IF EXISTS user_types CASCADE;
DROP TYPE IF EXISTS user_status CASCADE;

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

DROP INDEX IF EXISTS idx_users_location;
DROP INDEX IF EXISTS idx_job_offer_salary;
DROP INDEX IF EXISTS idx_job_offer_schedule;
DROP INDEX IF EXISTS idx_job_offer_idEmployer;
DROP INDEX IF EXISTS idx_job_offer_dates;
DROP INDEX IF EXISTS idx_application_idJobSeeker;
DROP INDEX IF EXISTS idx_application_idOffer;
DROP INDEX IF EXISTS idx_application_timestamp;
DROP INDEX IF EXISTS idx_notification_idUser;

DROP INDEX IF EXISTS idx_fts_job_offer;
DROP INDEX IF EXISTS idx_fts_job_seeker;
DROP INDEX IF EXISTS idx_fts_job_offer_weighted;
DROP INDEX IF EXISTS idx_fts_job_seeker_weighted;

DROP FUNCTION IF EXISTS job_offer_tsvector(TEXT, TEXT, TEXT, TEXT, TEXT[]);
DROP FUNCTION IF EXISTS job_seeker_tsvector(TEXT, TEXT, TEXT, TEXT, TEXT[], TEXT[]);
DROP FUNCTION IF EXISTS job_offer_weighted_tsvector(TEXT, TEXT, TEXT, TEXT, TEXT, TEXT[], TEXT[]);
DROP FUNCTION IF EXISTS job_seeker_weighted_tsvector(TEXT, TEXT, TEXT, TEXT, TEXT[], TEXT[], TEXT[]);


---------- Types ----------

CREATE TYPE schedule_types AS ENUM ('Full-Time', 'Part-Time', 'Remote', 'Hybrid');
CREATE TYPE status_types AS ENUM ('Sent', 'Accepted', 'Rejected');
CREATE TYPE user_types AS ENUM ('Job Seeker', 'Employer');
CREATE TYPE user_status AS ENUM ('Active', 'Blocked', 'Deleted');

---------- Tables ----------

--* Admins
CREATE TABLE admin (
    idAdmin INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    "password" TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE
);

--* Users (Job Seekers and Employers)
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
    userStatus user_status NOT NULL DEFAULT 'Active'
);

--* Job Seekers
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

--* Employers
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

--* Job offers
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

--* Messages
CREATE TABLE message (
    idMessage INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    body TEXT NOT NULL,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    idJobSeeker INTEGER REFERENCES job_seeker(idJobSeeker) ON UPDATE CASCADE,  
    idEmployer INTEGER REFERENCES employer(idEmployer) ON UPDATE CASCADE  
);

--* Applications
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

--* Scheduled interviews
CREATE TABLE scheduled_interview (
    idSchedule INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    "date" DATE NOT NULL,
    locationURL TEXT NOT NULL,
    idApplication INTEGER REFERENCES application(idApplication) ON UPDATE CASCADE ON DELETE CASCADE
);

--* Favorites
CREATE TABLE favorite (
    idJobSeeker INTEGER REFERENCES job_seeker(idJobSeeker) ON UPDATE CASCADE ON DELETE CASCADE,  
    idOffer INTEGER REFERENCES job_offer(idOffer) ON UPDATE CASCADE ON DELETE CASCADE,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (idJobSeeker, idOffer)
);

--* Reports
CREATE TABLE report (
    idReport INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    comment TEXT,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    idOffer INTEGER REFERENCES job_offer(idOffer) ON UPDATE CASCADE,            
    id INTEGER REFERENCES users(id) ON UPDATE CASCADE,                         
    idAdmin INTEGER REFERENCES admin(idAdmin) ON UPDATE CASCADE
);

--* Notifications
CREATE TABLE notification (
    idNotification INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    content TEXT NOT NULL,
    "timestamp" TIMESTAMP WITH TIME ZONE NOT NULL DEFAULT now(),
    isRead BOOLEAN NOT NULL DEFAULT FALSE,
    id INTEGER REFERENCES users(id) ON UPDATE CASCADE                     
);


----------  FTS HELPER FUNCTIONS  ----------


CREATE OR REPLACE FUNCTION job_offer_weighted_tsvector(
    title TEXT, 
    tag TEXT,
    details TEXT, 
    description TEXT, 
    companyContext TEXT, 
    listOfRequirements TEXT[],
    listOfContacts TEXT[] 
)
RETURNS tsvector AS $$
BEGIN
    RETURN (
        setweight(to_tsvector('english', coalesce(title, '')), 'A') ||
        setweight(to_tsvector('english', coalesce(tag, '')), 'B') ||
        setweight(to_tsvector('english', array_to_string(listOfRequirements, ' ', '')), 'B') ||
        setweight(to_tsvector('english', coalesce(description, '')), 'C') ||
        setweight(to_tsvector('english', coalesce(details, '')), 'D') ||
        setweight(to_tsvector('english', coalesce(companyContext, '')), 'D') ||
        setweight(to_tsvector('english', array_to_string(listOfContacts, ' ', '')), 'D') -- Corrigido: Agora inclui os contactos
    );
END;
$$ LANGUAGE plpgsql IMMUTABLE;


CREATE OR REPLACE FUNCTION job_seeker_weighted_tsvector(
    aboutMe TEXT,
    resume TEXT,
    experience TEXT,
    education TEXT,
    certifications TEXT[],
    languages TEXT[],
    personalLinks TEXT[] 
)
RETURNS tsvector AS $$
BEGIN
    RETURN (
        setweight(to_tsvector('english', coalesce(experience, '')), 'A') ||
        setweight(to_tsvector('english', coalesce(education, '')), 'B') ||
        setweight(to_tsvector('english', array_to_string(certifications, ' ', '')), 'B') ||
        setweight(to_tsvector('english', coalesce(aboutMe, '')), 'C') ||
        setweight(to_tsvector('english', coalesce(resume, '')), 'D') ||
        setweight(to_tsvector('english', array_to_string(languages, ' ', '')), 'D') ||
        setweight(to_tsvector('english', array_to_string(personalLinks, ' ', '')), 'D')
    );
END;
$$ LANGUAGE plpgsql IMMUTABLE;


----------  INDEXES  ----------

CREATE INDEX idx_users_location ON users USING BTREE (location);
CREATE INDEX idx_job_offer_salary ON job_offer USING BTREE (salary);
CREATE INDEX idx_job_offer_schedule ON job_offer USING BTREE (schedule);
CREATE INDEX idx_job_offer_idEmployer ON job_offer USING BTREE (idEmployer);
CREATE INDEX idx_job_offer_dates ON job_offer USING BTREE (startDate, endDate);
CREATE INDEX idx_application_idJobSeeker ON application USING BTREE (idJobSeeker);
CREATE INDEX idx_application_idOffer ON application USING BTREE (idOffer);
CREATE INDEX idx_application_timestamp ON application USING BTREE ("timestamp");
CREATE INDEX idx_notification_idUser ON notification USING BTREE (id);


CREATE INDEX idx_fts_job_offer_weighted ON job_offer USING GIN (
    job_offer_weighted_tsvector(title, tag, details, description, companyContext, listOfRequirements, listOfContacts)
);

CREATE INDEX idx_fts_job_seeker_weighted ON job_seeker USING GIN (
    job_seeker_weighted_tsvector(aboutMe, resume, experience, education, certifications, languages, personalLinks)
);


---------- Views ----------

--* V01: Active Job Offers
CREATE VIEW active_job_offers AS
SELECT
    idOffer,
    tag,
    title,
    details,
    companyContext,
    "description",
    listOfRequirements,
    listOfContacts,
    salary,
    schedule,
    startDate,
    endDate,
    idEmployer
FROM
    job_offer
WHERE
    endDate > NOW()
    AND isActive = TRUE;


----------- Triggers -----------

--* TR01: Anonymize User Data on Deletion (Soft Delete)
CREATE OR REPLACE FUNCTION anonymize_user()
RETURNS TRIGGER AS $$
BEGIN
    -- Anonymize 'users' data
    UPDATE users
    SET
        "name" = 'Deleted User',
        email = CONCAT('deleted+', OLD.id, '@example.com'),
        phoneNumber = '000000000',
        profilePicturePath = '/profiles/deleted.png',
        userStatus = 'Deleted'
    WHERE id = OLD.id;

    -- Anonymize 'job_seeker' data
    UPDATE job_seeker
    SET
        aboutMe = 'This user has been deleted.',
        personalLinks = ARRAY[]::text[],
        resume = '/cv/deleted_cv.pdf'
    WHERE idJobSeeker = OLD.id;

    -- Anonymize 'employer' data
    UPDATE employer
    SET
        aboutUs = 'This account has been deleted.',
        team = NULL
    WHERE idEmployer = OLD.id;

    RETURN NULL;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_anonymize_user
BEFORE DELETE ON users
FOR EACH ROW
EXECUTE FUNCTION anonymize_user();

--* TR02: Notify Employer of New Application
CREATE OR REPLACE FUNCTION notify_employer_new_application()
RETURNS TRIGGER AS $$
DECLARE
    employer_id INT;
    offer_title TEXT;
BEGIN
    SELECT idEmployer, title INTO employer_id, offer_title
    FROM job_offer
    WHERE idOffer = NEW.idOffer;

    IF employer_id IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES (
            'You have received a new application for "' || offer_title || '"',
            employer_id
        );
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER new_application_notify_employer
AFTER INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION notify_employer_new_application();


--* TR03: Notify Job Seeker on Application Status Change
CREATE OR REPLACE FUNCTION notify_job_seeker_status_change()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.status IS DISTINCT FROM OLD.status THEN
        INSERT INTO notification(content, id)
        VALUES (
            'Your application status has been updated to ' || NEW.status,
            NEW.idJobSeeker
        );
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER application_status_change_notify
AFTER UPDATE OF status ON application
FOR EACH ROW
EXECUTE FUNCTION notify_job_seeker_status_change();


--* TR04: Notify User on New Message 
CREATE OR REPLACE FUNCTION notify_new_message()
RETURNS TRIGGER AS $$
BEGIN
    -- Notify Job Seeker
    IF NEW.idJobSeeker IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES ('You received a new message from employer.', NEW.idJobSeeker);
    END IF;

    -- Notify Employer
    IF NEW.idEmployer IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES ('You received a new message from job seeker.', NEW.idEmployer);
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_message_received
AFTER INSERT ON message
FOR EACH ROW
EXECUTE FUNCTION notify_new_message();


--* TR05: Notify Job Seeker when a favorited job offer is deleted
CREATE OR REPLACE FUNCTION notify_job_seeker_fav_offer_deleted()
RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notification(content, id)
    SELECT 'A job offer in your favorites has been removed: ' || OLD.title, f.idJobSeeker
    FROM favorite f
    WHERE f.idOffer = OLD.idOffer;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

-- Trigger for DELETE on job_offer
CREATE TRIGGER trg_notify_fav_offer_deleted
AFTER DELETE ON job_offer
FOR EACH ROW
EXECUTE FUNCTION notify_job_seeker_fav_offer_deleted();


--* TR06: Notify Job Seeker when a favorited job offer expires
CREATE OR REPLACE FUNCTION notify_job_seeker_offer_expired()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.endDate <= now() AND OLD.endDate > now() THEN
        INSERT INTO notification(content, id)
        SELECT 'A job offer in your favorites has expired: ' || NEW.title, f.idJobSeeker
        FROM favorite f
        WHERE f.idOffer = NEW.idOffer;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_fav_offer_expired
AFTER UPDATE OF endDate ON job_offer
FOR EACH ROW
EXECUTE FUNCTION notify_job_seeker_offer_expired();

--* TR07: Toggle Favorite Job Offer
CREATE OR REPLACE FUNCTION toggle_favorite()
RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1
        FROM favorite
        WHERE idJobSeeker = NEW.idJobSeeker
          AND idOffer = NEW.idOffer
    ) THEN
        DELETE FROM favorite
        WHERE idJobSeeker = NEW.idJobSeeker
          AND idOffer = NEW.idOffer;

        RETURN NULL;  
    ELSE
        RETURN NEW;
    END IF;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_toggle_favorite
BEFORE INSERT ON favorite
FOR EACH ROW
EXECUTE FUNCTION toggle_favorite();


--* TR08: Notify User on Report, Warn and Auto-Block
CREATE OR REPLACE FUNCTION notify_report_and_handle_block()
RETURNS TRIGGER AS $$
DECLARE
    current_report_count INT;
    reported_user_id INT := NEW.id;
BEGIN
    -- 1. Count the reports
    SELECT COUNT(*) INTO current_report_count
    FROM report
    WHERE id = reported_user_id;

    -- 2. Handle warnings based on total reports
    IF current_report_count = 0 THEN 
        INSERT INTO notification(content, id)
        VALUES ('Warning: You have received 1 report. 3 reports will block your account.', reported_user_id);
    ELSIF current_report_count = 1 THEN 
        INSERT INTO notification(content, id)
        VALUES ('Warning: You have received 2 reports. 1 more report will block your account.', reported_user_id);
    
    ELSIF current_report_count >= 2 THEN 
        -- 3. Auto-block if 3 or more reports
        UPDATE users
        SET userStatus = 'Blocked'
        WHERE id = reported_user_id
        AND userStatus <> 'Blocked';

    END IF;

    -- 4. Notify user about new report 
    INSERT INTO notification(content, id)
    VALUES ('An administrator has submitted a new report concerning your account.', reported_user_id);

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_report_and_handle_block
BEFORE INSERT ON report 
FOR EACH ROW
EXECUTE FUNCTION notify_report_and_handle_block();


--* TR09: Notify User When Account is Blocked
CREATE OR REPLACE FUNCTION notify_user_blocked_status()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.userStatus = 'Blocked' AND OLD.userStatus <> 'Blocked' THEN
        INSERT INTO notification(content, id)
        VALUES ('Your account has been blocked by the admin.', NEW.id);
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_user_blocked_status
AFTER UPDATE OF userStatus ON users
FOR EACH ROW
EXECUTE FUNCTION notify_user_blocked_status();


--* TR10: Notify Employer on Job Offer Expiring Soon
CREATE OR REPLACE FUNCTION notify_employer_offer_expiring()
RETURNS TRIGGER AS $$
BEGIN
    -- Check if the offer is about to enter the 3-day warning window
    IF NEW.endDate <= now() + interval '3 days' AND OLD.endDate > now() + interval '3 days' THEN
        INSERT INTO notification(content, id)
        VALUES ('Your job offer "' || NEW.title || '" is about to expire in less than 3 days.', NEW.idEmployer);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_offer_expiring
AFTER UPDATE OF endDate ON job_offer
FOR EACH ROW
EXECUTE FUNCTION notify_employer_offer_expiring();


--* TR11: Reject Applications on Job Offer Expiry 
CREATE OR REPLACE FUNCTION reject_applications_on_offer_expiry()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.endDate <= NOW() AND OLD.endDate > NOW() THEN
        WITH updated_applications AS (
            UPDATE application
            SET status = 'Rejected'
            WHERE idOffer = NEW.idOffer
              AND status = 'Sent'
            RETURNING idJobSeeker
        )
        INSERT INTO notification(content, id)
        SELECT 
            'Your application for "' || NEW.title || '" has been closed as the job offer expired.', 
            ua.idJobSeeker
        FROM updated_applications ua;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_reject_applications_on_offer_expiry
AFTER UPDATE OF endDate ON job_offer
FOR EACH ROW
EXECUTE FUNCTION reject_applications_on_offer_expiry();


--* TR12: Prevent Duplicate Applications & Self-Applications
CREATE OR REPLACE FUNCTION prevent_duplicate_application()
RETURNS TRIGGER AS $$
DECLARE
    offer_title TEXT;
    offer_employer_id INT;
BEGIN

    SELECT idEmployer, title INTO offer_employer_id, offer_title
    FROM job_offer
    WHERE idOffer = NEW.idOffer;

    -- Check 1: Prevent self-application 
    IF NEW.idJobSeeker = offer_employer_id THEN
        RAISE EXCEPTION 'Employers cannot apply to their own job offers.';
    END IF;

    -- Check 2: Prevent duplicate application 
    IF EXISTS (
        SELECT 1
        FROM application
        WHERE idOffer = NEW.idOffer
          AND idJobSeeker = NEW.idJobSeeker
    ) THEN

        INSERT INTO notification(content, id)
        VALUES (
            'You have already applied to this job offer: "' || COALESCE(offer_title, 'Unknown Offer') || '"', 
            NEW.idJobSeeker
        );

        RETURN NULL;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_prevent_duplicate_application
BEFORE INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION prevent_duplicate_application();


--* TR13: Update Active Job Offer Count 
CREATE OR REPLACE FUNCTION update_employer_offer_count()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE employer
    SET activeJobOffers = (
        SELECT COUNT(*) 
        FROM active_job_offers AS afo 
        WHERE afo.idEmployer = COALESCE(NEW.idEmployer, OLD.idEmployer)
    )
    WHERE idEmployer = COALESCE(NEW.idEmployer, OLD.idEmployer);

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;


CREATE TRIGGER trg_update_employer_offer_count_insert
AFTER INSERT ON job_offer
FOR EACH ROW
EXECUTE FUNCTION update_employer_offer_count();

CREATE TRIGGER trg_update_employer_offer_count_delete
AFTER DELETE ON job_offer
FOR EACH ROW
EXECUTE FUNCTION update_employer_offer_count();

CREATE TRIGGER trg_update_employer_offer_count_update
AFTER UPDATE OF endDate, isActive, idEmployer ON job_offer 
FOR EACH ROW
EXECUTE FUNCTION update_employer_offer_count();