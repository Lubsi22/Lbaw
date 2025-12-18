-- SCHEMA --
DROP SCHEMA IF EXISTS lbaw2524 CASCADE;

CREATE SCHEMA lbaw2524;

SET search_path TO lbaw2524;

-- Clean Up

DROP TYPE IF EXISTS schedule_types CASCADE;

DROP TYPE IF EXISTS status_types CASCADE;

DROP TYPE IF EXISTS user_types CASCADE;

DROP TYPE IF EXISTS user_status CASCADE;
DROP TYPE IF EXISTS job_offer_status CASCADE;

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
CREATE TYPE job_offer_status AS ENUM ('Approved', 'Rejected', 'Pending', 'Closed');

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
    phoneNumber VARCHAR NOT NULL UNIQUE CHECK (
        length(phoneNumber) = 9
        AND phoneNumber ~ '^[0-9]+$'
    ),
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
    experience TEXT[],
    education TEXT[],
    certifications TEXT[],
    languages TEXT[]
);

--* Employers
CREATE TABLE employer (
    idEmployer INTEGER PRIMARY KEY REFERENCES users (id) ON UPDATE CASCADE,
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
    jobOfferStatus job_offer_status NOT NULL DEFAULT 'Pending',
    isActive BOOLEAN NOT NULL DEFAULT FALSE,
    idEmployer INTEGER REFERENCES employer(idEmployer) ON UPDATE CASCADE,  
    CONSTRAINT check_active_implies_approved CHECK (isActive = FALSE OR jobOfferStatus = 'Approved')
);

--* Messages
CREATE TABLE message (
    idMessage INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    body TEXT NOT NULL,
    "timestamp" TIMESTAMP
    WITH
        TIME ZONE NOT NULL DEFAULT now(),
        idJobSeeker INTEGER REFERENCES job_seeker (idJobSeeker) ON UPDATE CASCADE,
        idEmployer INTEGER REFERENCES employer (idEmployer) ON UPDATE CASCADE
);

--* Applications
CREATE TABLE application (
    idApplication INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    briefDescription TEXT NOT NULL,
    cvImagePath TEXT NOT NULL,
    "timestamp" TIMESTAMP
    WITH
        TIME ZONE NOT NULL DEFAULT now(),
        "status" status_types NOT NULL,
        is_hidden BOOLEAN DEFAULT FALSE,
        idOffer INTEGER REFERENCES job_offer (idOffer) ON UPDATE CASCADE ON DELETE SET NULL,
        idJobSeeker INTEGER REFERENCES job_seeker (idJobSeeker) ON UPDATE CASCADE,
        idEmployer INTEGER REFERENCES employer (idEmployer) ON UPDATE CASCADE
);

--* Scheduled interviews
CREATE TABLE scheduled_interview (
    idSchedule INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    "date" DATE NOT NULL,
    locationURL TEXT NOT NULL,
    idApplication INTEGER REFERENCES application (idApplication) ON UPDATE CASCADE ON DELETE CASCADE
);

--* Favorites
CREATE TABLE favorite (
    idJobSeeker INTEGER REFERENCES job_seeker (idJobSeeker) ON UPDATE CASCADE ON DELETE CASCADE,
    idOffer INTEGER REFERENCES job_offer (idOffer) ON UPDATE CASCADE ON DELETE CASCADE,
    "timestamp" TIMESTAMP
    WITH
        TIME ZONE NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (idJobSeeker, idOffer)
);

--* Reports
CREATE TABLE report (
    idReport INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    title TEXT,
    comment TEXT,
    "timestamp" TIMESTAMP
    WITH
        TIME ZONE NOT NULL DEFAULT now(),
        idOffer INTEGER REFERENCES job_offer (idOffer) ON UPDATE CASCADE,
        id INTEGER REFERENCES users (id) ON UPDATE CASCADE,
        idAdmin INTEGER REFERENCES admin (idAdmin) ON UPDATE CASCADE
);

--* Notifications
CREATE TABLE notification (
    idNotification INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    content TEXT NOT NULL,
    "timestamp" TIMESTAMP
    WITH
        TIME ZONE NOT NULL DEFAULT now(),
        isRead BOOLEAN NOT NULL DEFAULT FALSE,
        id INTEGER REFERENCES users (id) ON UPDATE CASCADE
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
        setweight(to_tsvector('english', array_to_string(listOfContacts, ' ', '')), 'D')
    );
END;
$$ LANGUAGE plpgsql IMMUTABLE;

CREATE OR REPLACE FUNCTION job_seeker_weighted_tsvector(
    aboutMe TEXT,
    resume TEXT,
    experience TEXT[],
    education TEXT[],
    certifications TEXT[],
    languages TEXT[],
    personalLinks TEXT[] 
)
RETURNS tsvector AS $$
BEGIN
    RETURN (
        setweight(to_tsvector('english', array_to_string(experience, '')), 'A') ||
        setweight(to_tsvector('english', array_to_string(education, '')), 'B') ||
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
    job_offer_weighted_tsvector (
        title,
        tag,
        details,
        description,
        companyContext,
        listOfRequirements,
        listOfContacts
    )
);

CREATE INDEX idx_fts_job_seeker_weighted ON job_seeker USING GIN (
    job_seeker_weighted_tsvector (
        aboutMe,
        resume,
        experience,
        education,
        certifications,
        languages,
        personalLinks
    )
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
FROM job_offer
WHERE
    endDate > NOW()
    AND jobOfferStatus = 'Approved'
    AND isActive = TRUE;

----------- Triggers  -----------

--* TR01: Anonymize User Data on Deletion (Soft Delete)
CREATE OR REPLACE FUNCTION anonymize_user()
RETURNS TRIGGER AS $$
BEGIN
    -- Anonymize 'users' data
    UPDATE lbaw2524.users
    SET
        "name" = 'Deleted User',
        email = CONCAT('deleted+', OLD.id, '@example.com'),
        username = CONCAT('deleted+', OLD.id, OLD.username),
        phoneNumber = '000000000',
        profilePicturePath = '/profiles/deleted.png',
        userStatus = 'Deleted'
    WHERE id = OLD.id;

    -- Anonymize 'job_seeker' data
    UPDATE lbaw2524.job_seeker
    SET
        aboutMe = 'This user has been deleted.',
        personalLinks = ARRAY[]::text[],
        resume = '/cv/deleted_cv.pdf'
    WHERE idJobSeeker = OLD.id;

    -- Anonymize 'employer' data
    UPDATE lbaw2524.employer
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
    FROM lbaw2524.job_offer
    WHERE idOffer = NEW.idOffer;

    IF employer_id IS NOT NULL THEN
        INSERT INTO lbaw2524.notification(content, id)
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
        INSERT INTO lbaw2524.notification(content, id)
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
        INSERT INTO lbaw2524.notification(content, id)
        VALUES ('You received a new message from employer.', NEW.idJobSeeker);
    END IF;

    -- Notify Employer
    IF NEW.idEmployer IS NOT NULL THEN
        INSERT INTO lbaw2524.notification(content, id)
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
    INSERT INTO lbaw2524.notification(content, id)
    SELECT 'A job offer in your favorites has been removed: ' || OLD.title, f.idJobSeeker
    FROM lbaw2524.favorite f
    WHERE f.idOffer = OLD.idOffer;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_fav_offer_deleted
AFTER DELETE ON job_offer
FOR EACH ROW
EXECUTE FUNCTION notify_job_seeker_fav_offer_deleted();

--* TR06: Notify Job Seeker when a favorited job offer expires
CREATE OR REPLACE FUNCTION notify_job_seeker_offer_expired()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.endDate <= now() AND OLD.endDate > now() THEN
        INSERT INTO lbaw2524.notification(content, id)
        SELECT 'A job offer in your favorites has expired: ' || NEW.title, f.idJobSeeker
        FROM lbaw2524.favorite f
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
        FROM lbaw2524.favorite
        WHERE idJobSeeker = NEW.idJobSeeker
          AND idOffer = NEW.idOffer
    ) THEN
        DELETE FROM lbaw2524.favorite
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
    reported_user_id INT;
BEGIN
    -- Determine the user to notify
    IF NEW.id IS NOT NULL THEN
        reported_user_id := NEW.id;
    ELSIF NEW.idOffer IS NOT NULL THEN
        SELECT idEmployer INTO reported_user_id
        FROM lbaw2524.job_offer
        WHERE idOffer = NEW.idOffer;
    END IF;

    -- If a user was identified, proceed with notifications and blocking logic
    IF reported_user_id IS NOT NULL THEN
        -- 1. Count the reports against the user
        SELECT COUNT(*) INTO current_report_count
        FROM lbaw2524.report
        WHERE id = reported_user_id;

        -- 2. Handle warnings based on total reports
        IF current_report_count = 1 THEN 
            INSERT INTO lbaw2524.notification(content, id)
            VALUES ('Warning: You have received 1 report. 3 reports will block your account.', reported_user_id);
        ELSIF current_report_count = 2 THEN 
            INSERT INTO lbaw2524.notification(content, id)
            VALUES ('Warning: You have received 2 reports. 1 more report will block your account.', reported_user_id);
        
        ELSIF current_report_count >= 3 THEN 
            -- 3. Auto-block if 3 or more reports
            UPDATE lbaw2524.users
            SET userStatus = 'Blocked'
            WHERE id = reported_user_id
            AND userStatus <> 'Blocked';
        END IF;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_report_and_handle_block
AFTER INSERT ON report 
FOR EACH ROW
EXECUTE FUNCTION notify_report_and_handle_block();

--* TR09: Notify User When Account is Blocked
CREATE OR REPLACE FUNCTION notify_user_blocked_status()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.userStatus = 'Blocked' AND OLD.userStatus <> 'Blocked' THEN
        INSERT INTO lbaw2524.notification(content, id)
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
        INSERT INTO lbaw2524.notification(content, id)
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
            UPDATE lbaw2524.application
            SET status = 'Rejected'
            WHERE idOffer = NEW.idOffer
              AND status = 'Sent'
            RETURNING idJobSeeker
        )
        INSERT INTO lbaw2524.notification(content, id)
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
    FROM lbaw2524.job_offer
    WHERE idOffer = NEW.idOffer;

    -- Check 1: Prevent self-application 
    IF NEW.idJobSeeker = offer_employer_id THEN
        RAISE EXCEPTION 'Employers cannot apply to their own job offers.';
    END IF;

    -- Check 2: Prevent duplicate application 
    IF EXISTS (
        SELECT 1
        FROM lbaw2524.application
        WHERE idOffer = NEW.idOffer
          AND idJobSeeker = NEW.idJobSeeker
    ) THEN

        INSERT INTO lbaw2524.notification(content, id)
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
    UPDATE lbaw2524.employer
    SET activeJobOffers = (
        SELECT COUNT(*) 
        FROM lbaw2524.active_job_offers AS afo 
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

--* TR14: Integrity Check for Job Seekers
CREATE OR REPLACE FUNCTION check_job_seeker_integrity()
RETURNS TRIGGER AS $$
DECLARE
    current_type user_types;
BEGIN
    -- Check the parent 'users' table using the Job Seeker ID
    SELECT userType INTO current_type FROM users WHERE id = NEW.idJobSeeker;

    -- If the user is NOT a Job Seeker, stop the action
    IF current_type <> 'Job Seeker' THEN
        RAISE EXCEPTION 'Integrity Error: User ID % is defined as %, not a Job Seeker.', NEW.idJobSeeker, current_type;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_integrity_job_seeker
BEFORE INSERT OR UPDATE ON job_seeker
FOR EACH ROW
EXECUTE FUNCTION check_job_seeker_integrity();

--* TR15: Integrity Check for Employers
CREATE OR REPLACE FUNCTION check_employer_integrity()
RETURNS TRIGGER AS $$
DECLARE
    current_type user_types;
BEGIN
    -- Check the parent 'users' table using the Employer ID
    SELECT userType INTO current_type FROM users WHERE id = NEW.idEmployer;

    -- If the user is NOT an Employer, stop the action
    IF current_type <> 'Employer' THEN
        RAISE EXCEPTION 'Integrity Error: User ID % is defined as %, not an Employer.', NEW.idEmployer, current_type;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_integrity_employer
BEFORE INSERT OR UPDATE ON employer
FOR EACH ROW
EXECUTE FUNCTION check_employer_integrity();

-- population

TRUNCATE admin, users, notification RESTART IDENTITY CASCADE;

-- 1. ADMINS
INSERT INTO
    admin (username, "password", email)
VALUES (
        'admint',
        '$2y$12$LXpXirw.V6K5yzlzrrK9M.13pg6bOZd2erUpTGM2tFig3XzTgvLq2',
        'admin@lbaw.com'
    ),
    (
        'support',
        '$2y$10$HpgpVzbyb7wOodlU9L6DUeNqGy2ktjyaJYvsxmJEn889Z2aDWWMPe',
        'support@lbaw.com'
    ),
    (
        'moderator',
        '$2y$10$u8.gBf/jL1NlB/QxXG.L.OMr4.sM/JqwuFOICstWpBAU.D.3yI/Me',
        'mod@lbaw.com'
    ),
    (
        'admin_ana',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'ana@lbaw.com'
    ),
    (
        'admin_bruno',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'bruno@lbaw.com'
    ),
    (
        'admin_carla',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'carla@lbaw.com'
    ),
    (
        'admin_diogo',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'diogo@lbaw.com'
    ),
    (
        'admin_edu',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'edu@lbaw.com'
    ),
    (
        'admin_filipa',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'filipa@lbaw.com'
    ),
    (
        'admin_gui',
        '$2y$10$a1isaFXZ.Jvr7p9er0MXeuFshoizSYHm./K8cSvHIXP8O0ZJJUJ1K',
        'gui@lbaw.com'
    );

-- 2. USERS
INSERT INTO
    users (
        "name",
        username,
        "password",
        email,
        phoneNumber,
        profilePicturePath,
        "location",
        userType
    )
VALUES (
        'João Silva',
        'joaosilva',
        '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W',
        'joao.silva@email.pt',
        '912345678',
        'profiles/joao.jpg',
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Maria Santos',
        'mariasantos',
        '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W',
        'maria.santos@email.pt',
        '923456789',
        'profiles/maria.png',
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Pedro Costa',
        'pedrocosta',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'pedro.costa@email.pt',
        '934567890',
        NULL,
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Ana Oliveira',
        'anaoliveira',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'ana.oliveira@email.pt',
        '945678901',
        'profiles/ana.png',
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'Carlos Fernandes',
        'carlosf',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'carlos.fernandes@email.pt',
        '956789012',
        NULL,
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'Rui Almeida',
        'ruialmeida',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'rui.almeida@email.pt',
        '911111111',
        NULL,
        'Aveiro, Portugal',
        'Job Seeker'
    ),
    (
        'Sofia Pereira',
        'sofiap',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'sofia.pereira@email.pt',
        '922222222',
        'profiles/sofia.png',
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Bruno Martins',
        'brunom',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'bruno.martins@email.pt',
        '933333333',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Catarina Lopes',
        'catarinal',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'catarina.lopes@email.pt',
        '944444444',
        'profiles/catarina.jpg',
        'Funchal, Portugal',
        'Job Seeker'
    ),
    (
        'Diogo Gonçalves',
        'diogog',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'diogo.goncalves@email.pt',
        '955555555',
        NULL,
        'Viseu, Portugal',
        'Job Seeker'
    ),
    (
        'Inês Sousa',
        'inessousa',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'ines.sousa@email.pt',
        '912111111',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Miguel Ferreira',
        'miguelf',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'miguel.ferreira@email.pt',
        '923222222',
        NULL,
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Lara Pinto',
        'larapinto',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'lara.pinto@email.pt',
        '934333333',
        'profiles/lara.png',
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Tiago Ramos',
        'tiagoramos',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'tiago.ramos@email.pt',
        '945444444',
        NULL,
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'Beatriz Lima',
        'beatrizlima',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'beatriz.lima@email.pt',
        '956555555',
        'profiles/beatriz.jpg',
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'Vasco Dias',
        'vascodias',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'vasco.dias@email.pt',
        '912345601',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Carolina Reis',
        'carolinareis',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'carolina.reis@email.pt',
        '923456702',
        'profiles/carolina.png',
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Fábio Nogueira',
        'fabion',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'fabio.nogueira@email.pt',
        '934567803',
        NULL,
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Mariana Azevedo',
        'marianaa',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'mariana.azevedo@email.pt',
        '945678904',
        NULL,
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'David Mota',
        'davidmota',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'david.mota@email.pt',
        '956789005',
        'profiles/david.jpg',
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'Eva Gomes',
        'evagomes',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'eva.gomes@email.pt',
        '911222333',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Sérgio Meireles',
        'sergiom',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'sergio.meireles@email.pt',
        '922333444',
        'profiles/sergio.png',
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Soraia Antunes',
        'soraiaa',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'soraia.antunes@email.pt',
        '933444555',
        NULL,
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Renato Campos',
        'renatoc',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'renato.campos@email.pt',
        '944555666',
        NULL,
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'Patrícia Morais',
        'patriciam',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'patricia.morais@email.pt',
        '955666777',
        'profiles/patricia.jpg',
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'Marco Leite',
        'marcoleite',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'marco.leite@email.pt',
        '912345611',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Tânia Castro',
        'taniacastro',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'tania.castro@email.pt',
        '923456722',
        'profiles/tania.png',
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Ricardo Jorge',
        'ricardoj',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'ricardo.jorge@email.pt',
        '934567833',
        NULL,
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Helena Faria',
        'helenafaria',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'helena.faria@email.pt',
        '945678944',
        'profiles/helena.jpg',
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'Gilberto Pires',
        'gilbertop',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'gilberto.pires@email.pt',
        '956789055',
        NULL,
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'Daniela Marques',
        'danielam',
        '$2y$10$rnNHDiRLLPJtcRrlOgv3vON0HCqtih2IISFFTVI.HCJyhIOu4PkAK',
        'daniela.marques@email.pt',
        '912345621',
        NULL,
        'Lisboa, Portugal',
        'Job Seeker'
    ),
    (
        'Vitor Abreu',
        'vitorabreu',
        '$2y$10$zqidG5cinR3MIOYUG6Tave3MT2VXuE5Jt9/4kLhLdXreNeFvZhxFy',
        'vitor.abreu@email.pt',
        '923456732',
        NULL,
        'Porto, Portugal',
        'Job Seeker'
    ),
    (
        'Elsa Moreira',
        'elsam',
        '$2y$10$XpYqbpRlU8UHzrr8dBqgf.7nrJ60zr511M4V/Xyougrbp7EMG1w8i',
        'elsa.moreira@email.pt',
        '934567843',
        'profiles/elsa.png',
        'Braga, Portugal',
        'Job Seeker'
    ),
    (
        'Nelson Simões',
        'nelsons',
        '$2y$10$eTHzwQVZmbRnz9MEmcdgQ.FSkSj3O472Kk4ih2Zz1DgkDNhBhpL.W',
        'nelson.simoes@email.pt',
        '945678954',
        NULL,
        'Coimbra, Portugal',
        'Job Seeker'
    ),
    (
        'Sara Viana',
        'saraviana',
        '$2y$10$nW1iWzC1IaMhjyYb6P.aNu7chBmunGWLGiFoQUOlV3L4Y0ymM6Qdu',
        'sara.viana@email.pt',
        '956789065',
        'profiles/sara.jpg',
        'Faro, Portugal',
        'Job Seeker'
    ),
    (
        'SONAE',
        'sonae',
        '$2y$10$HfzIhGCCaxqyaIdGgjARSuOKAcm1Uy82YfLuNaajn6JrjLWy9Sj/W',
        'hr@sonae.pt',
        '967890123',
        'companies/sonae.png',
        'Maia, Portugal',
        'Employer'
    ),
    (
        'Altice Portugal',
        'altice',
        '$2y$10$xyfyFpwzvbg0FBEFBHzAW.mnTehAW1yOVgMvMGrBP76ea0Gd0vzL6',
        'careers@altice.pt',
        '978901234',
        'companies/altice.jpg',
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Farfetch',
        'farfetch',
        '$2y$10$mvOz41XSbzH.z7ga6vV8te9QhMIR2AFw26evubhIAX0sTk6/s1RJO',
        'recruitment@farfetch.pt',
        '989012345',
        'companies/farfetch.png',
        'Porto, Portugal',
        'Employer'
    ),
    (
        'EDP Portugal',
        'edp',
        '$2y$10$6uhBFSsbfB.9IabTWH7W4.lL2MvxivipSprNeyKWjgW7ulvxCY9tW',
        'jobs@edp.pt',
        '990123456',
        NULL,
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Continente',
        'continente',
        '$2y$10$zBa9B6qjFIWB548k3yEWLOTPU.rf9QURyibRjOGZdJ4penLaCdBBS',
        'hr@continente.pt',
        '901234567',
        'companies/continente.jpg',
        'Matosinhos, Portugal',
        'Employer'
    ),
    (
        'Critical TechWorks',
        'critical',
        '$2y$10$OH9FcvvMgGvj7aD/sfOgh.oR7GrPhFgHo/euKq4xK1bMpayk5ALAK',
        'hr@critical.pt',
        '966666666',
        'companies/critical.png',
        'Porto, Portugal',
        'Employer'
    ),
    (
        'Blip',
        'blip',
        '$2y$10$xyfyFpwzvbg0FBEFBHzAW.mnTehAW1yOVgMvMGrBP76ea0Gd0vzL6',
        'careers@blip.pt',
        '977777777',
        'companies/blip.jpg',
        'Porto, Portugal',
        'Employer'
    ),
    (
        'WebSummit',
        'websummit',
        '$2y$10$mvOz41XSbzH.z7ga6vV8te9QhMIR2AFw26evubhIAX0sTk6/s1RJO',
        'recruitment@websummit.pt',
        '988888888',
        'companies/websummit.png',
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Talkdesk',
        'talkdesk',
        '$2y$10$6uhBFSsbfB.9IabTWH7W4.lL2MvxivipSprNeyKWjgW7ulvxCY9tW',
        'jobs@talkdesk.pt',
        '999999999',
        NULL,
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Outsystems',
        'outsystems',
        '$2y$10$zBa9B6qjFIWB548k3yEWLOTPU.rf9QURyibRjOGZdJ4penLaCdBBS',
        'hr@outsystems.pt',
        '900000000',
        'companies/outsystems.jpg',
        'Oeiras, Portugal',
        'Employer'
    ),
    (
        'Pipedrive',
        'pipedrive',
        '$2y$10$OH9FcvvMgGvj7aD/sfOgh.oR7GrPhFgHo/euKq4xK1bMpayk5ALAK',
        'hr@pipedrive.pt',
        '961111111',
        'companies/pipedrive.png',
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Mindera',
        'mindera',
        '$2y$10$xyfyFpwzvbg0FBEFBHzAW.mnTehAW1yOVgMvMGrBP76ea0Gd0vzL6',
        'careers@mindera.pt',
        '972222222',
        'companies/mindera.jpg',
        'Porto, Portugal',
        'Employer'
    ),
    (
        'Feedzai',
        'feedzai',
        '$2y$10$mvOz41XSbzH.z7ga6vV8te9QhMIR2AFw26evubhIAX0sTk6/s1RJO',
        'recruitment@feedzai.pt',
        '983333333',
        'companies/feedzai.png',
        'Coimbra, Portugal',
        'Employer'
    ),
    (
        'DataDog',
        'datadog',
        '$2y$10$6uhBFSsbfB.9IabTWH7W4.lL2MvxivipSprNeyKWjgW7ulvxCY9tW',
        'jobs@datadog.pt',
        '994444444',
        NULL,
        'Lisboa, Portugal',
        'Employer'
    ),
    (
        'Cloudflare',
        'cloudflare',
        '$2y$10$zBa9B6qjFIWB548k3yEWLOTPU.rf9QURyibRjOGZdJ4penLaCdBBS',
        'hr@cloudflare.pt',
        '905555555',
        'companies/cloudflare.jpg',
        'Lisboa, Portugal',
        'Employer'
    );

-- 3. JOB SEEKERS
INSERT INTO job_seeker (idJobSeeker, birthDate, aboutMe, personalLinks, "resume", experience, education, certifications, languages) 
VALUES
(1, '1990-05-15', 'Software developer with 5+ years of experience in web development', ARRAY['https://github.com/joaosilva', 'https://linkedin.com/in/joaosilva'], 'cv/joao_cv.pdf', ARRAY['Senior Developer at TechCompany (2018-2023)'], ARRAY['MSc Computer Engineering, University of Porto'], ARRAY['AWS Certified', 'Scrum Master'], ARRAY['Portuguese', 'English']),
(2, '1992-08-22', 'Data scientist passionate about machine learning and AI', ARRAY['https://github.com/mariasantos', 'https://linkedin.com/in/mariasantos'], 'cv/maria_cv.pdf', ARRAY['Data Analyst at DataCorp (2019-2023)'], ARRAY['PhD in Data Science, University of Lisbon'], ARRAY['TensorFlow Developer', 'Data Science Specialist'], ARRAY['Portuguese', 'English', 'French']),
(3, '2004-12-10', 'Full-stack developer specialized in React and Node.js', ARRAY['https://github.com/pedrocosta'], '/cv/pedro_cv.pdf', NULL, ARRAY['BSc Software Engineering, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(4, '1995-03-30', 'Recent graduate looking for first opportunity in software development', ARRAY['https://linkedin.com/in/anaoliveira'], 'cv/ana_cv.pdf', ARRAY['Internship at SoftwareHouse (2022)'], ARRAY['BSc Computer Science, University of Coimbra'], ARRAY['Java Certification'], ARRAY['Portuguese', 'English', 'Spanish']),
(5, '2001-07-18', 'Network and systems engineer with infrastructure experience', ARRAY['https://linkedin.com/in/carlosfernandes'], 'cv/carlos_cv.pdf', ARRAY['Network Engineer at TelecomPT (2016-2023)'], ARRAY['MSc Electrical Engineering, University of Algarve'], ARRAY['CCNA', 'CISSP'], ARRAY['Portuguese', 'English', 'German']),
(6, '1998-02-10', 'Backend developer focused on Go and Python.', ARRAY['https://github.com/ruialmeida', 'https://linkedin.com/in/ruialmeida'], 'cv/rui_cv.pdf', ARRAY['Junior Developer at StartupX (2020-2023)'], ARRAY['BSc Computer Engineering, University of Aveiro'], ARRAY['Go Certified'], ARRAY['Portuguese', 'English']),
(7, '1993-06-25', 'UX/UI Designer with 6 years of experience in mobile apps.', ARRAY['https://dribbble.com/sofiap', 'https://linkedin.com/in/sofiapereira'], 'cv/sofia_cv.pdf', ARRAY['Lead Designer at Design Studio (2017-2023)'], ARRAY['MSc Design, University of Porto'], ARRAY['Figma Pro', 'Adobe XD'], ARRAY['Portuguese', 'English', 'Spanish']),
(8, '2000-01-05', 'DevOps engineer with a passion for cloud automation.', ARRAY['https://github.com/brunom'], 'cv/bruno_cv.pdf', ARRAY['SysAdmin at IT Firm (2019-2021)'], ARRAY['BSc Informatics, University of Lisbon'], NULL, ARRAY['Portuguese', 'English']),
(9, '1997-11-12', 'Digital Marketing specialist, focused on SEO and SEM.', ARRAY['https://linkedin.com/in/catarinalopes'], 'cv/catarina_cv.pdf', ARRAY['Marketing Intern (2021)'], ARRAY['MSc Marketing, ISCTE'], ARRAY['Google Analytics IQ', 'HubSpot Certified'], ARRAY['Portuguese', 'English', 'Spanish']),
(10, '1999-09-09', 'QA Tester with experience in automated testing.', ARRAY['https://github.com/diogog', 'https://linkedin.com/in/diogogoncalves'], 'cv/diogo_cv.pdf', ARRAY['QA at Gaming Co (2020-2023)'], ARRAY['BSc Informatics, University of Viseu'], ARRAY['ISTQB Certified'], ARRAY['Portuguese', 'English']),
(11, '1991-01-20', 'Product Manager with agile methodology experience.', ARRAY['https://linkedin.com/in/inessousa'], 'cv/ines_cv.pdf', ARRAY['Product Owner at Fintech (2019-2023)'], ARRAY['MSc Management, Nova SBE'], ARRAY['CSPO'], ARRAY['Portuguese', 'English']),
(12, '1996-04-14', 'Mobile developer (iOS and Android).', ARRAY['https://github.com/miguelf'], 'cv/miguel_cv.pdf', ARRAY['Mobile Dev at AppHouse (2020-2023)'], ARRAY['BSc Computer Engineering, FEUP'], ARRAY['Flutter Certified'], ARRAY['Portuguese', 'English']),
(13, '2003-08-30', 'Junior Frontend Developer (React).', ARRAY['https://github.com/larapinto'], 'cv/lara_cv.pdf', NULL, ARRAY['BSc Informatics, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(14, '1994-07-07', 'Scrum Master with a background in development.', ARRAY['https://linkedin.com/in/tiagoramos'], 'cv/tiago_cv.pdf', ARRAY['Scrum Master at BigCorp (2021-2023)'], ARRAY['MSc Software Engineering, University of Coimbra'], ARRAY['CSM', 'PSM I'], ARRAY['Portuguese', 'English', 'Spanish']),
(15, '1999-12-01', 'Graphic Designer and Illustrator.', ARRAY['https://behance.net/beatrizlima'], 'cv/beatriz_cv.pdf', ARRAY['Freelance Designer (2020-2023)'], ARRAY['BSc Design, University of Algarve'], ARRAY['Adobe Creative Suite'], ARRAY['Portuguese', 'English']),
(16, '1993-02-11', 'Senior Java Developer.', ARRAY['https://github.com/vascodias'], 'cv/vasco_cv.pdf', ARRAY['Java Developer at Bank (2017-2023)'], ARRAY['MSc Informatics, IST'], ARRAY['OCP Java 11'], ARRAY['Portuguese', 'English']),
(17, '1998-05-22', 'Data Analyst (Python, SQL, Tableau).', ARRAY['https://linkedin.com/in/carolinareis'], 'cv/carolina_cv.pdf', ARRAY['BI Analyst at Retailer (2020-2023)'], ARRAY['MSc Data Science, FEP'], NULL, ARRAY['Portuguese', 'English', 'French']),
(18, '2002-10-10', 'Full-stack developer (Laravel/Vue).', ARRAY['https://github.com/fabion'], 'cv/fabio_cv.pdf', ARRAY['Junior Dev at WebAgency (2022-2023)'], ARRAY['BSc Informatics, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(19, '1995-11-03', 'Social Media Manager.', ARRAY['https://linkedin.com/in/marianaazevedo'], 'cv/mariana_cv.pdf', ARRAY['Community Manager (2019-2023)'], ARRAY['BSc Communication, University of Coimbra'], ARRAY['Meta Certified'], ARRAY['Portuguese', 'English', 'Spanish']),
(20, '2000-06-15', 'Cybersecurity analyst.', ARRAY['https://linkedin.com/in/davidmota'], 'cv/david_cv.pdf', ARRAY['SOC Analyst Intern (2022)'], ARRAY['MSc Cybersecurity, University of Algarve'], ARRAY['CompTIA Security+'], ARRAY['Portuguese', 'English']),
(21, '1992-03-18', 'Cloud Engineer (AWS/Azure).', ARRAY['https://github.com/evagomes'], 'cv/eva_cv.pdf', ARRAY['SysAdmin (2017-2021)'], ARRAY['MSc Informatics, IST'], ARRAY['AWS Solutions Architect'], ARRAY['Portuguese', 'English']),
(22, '1997-09-02', 'Project Manager (PMP).', ARRAY['https://linkedin.com/in/sergiomeireles'], 'cv/sergio_cv.pdf', ARRAY['Project Coordinator at Tech (2019-2023)'], ARRAY['MSc Engineering, FEUP'], ARRAY['PMP', 'PRINCE2'], ARRAY['Portuguese', 'English']),
(23, '2001-04-12', 'Junior Data Scientist (Python).', ARRAY['https://github.com/soraiaa'], 'cv/soraia_cv.pdf', NULL, ARRAY['MSc Data Science, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(24, '1990-12-25', 'Senior Frontend (Angular).', ARRAY['https://github.com/renatoc'], 'cv/renato_cv.pdf', ARRAY['Angular Dev at SoftwareHouse (2015-2023)'], ARRAY['BSc Computer Science, University of Coimbra'], NULL, ARRAY['Portuguese', 'English', 'Spanish']),
(25, '1996-01-30', 'HR Specialist.', ARRAY['https://linkedin.com/in/patriciamorais'], 'cv/patricia_cv.pdf', ARRAY['Tech Recruiter (2019-2023)'], ARRAY['MSc Human Resources, University of Algarve'], NULL, ARRAY['Portuguese', 'English']),
(26, '1994-08-17', 'Full-stack (React/Python).', ARRAY['https://github.com/marcoleite'], 'cv/marco_cv.pdf', ARRAY['Developer at Startup (2018-2023)'], ARRAY['MSc Informatics, IST'], NULL, ARRAY['Portuguese', 'English']),
(27, '1999-03-05', 'UX Researcher.', ARRAY['https://linkedin.com/in/taniacastro'], 'cv/tania_cv.pdf', ARRAY['UX Intern (2021)'], ARRAY['MSc HCI, FEP'], NULL, ARRAY['Portuguese', 'English']),
(28, '2003-11-11', 'Junior Backend (Node.js).', ARRAY['https://github.com/ricardoj'], 'cv/ricardo_cv.pdf', NULL, ARRAY['BSc Informatics, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(29, '1997-02-08', 'Content Writer & SEO.', ARRAY['https://linkedin.com/in/helenafaria'], 'cv/helena_cv.pdf', ARRAY['Freelancer (2020-2023)'], ARRAY['BSc Communication, University of Coimbra'], ARRAY['Semrush Certified'], ARRAY['Portuguese', 'English', 'Spanish']),
(30, '1991-07-19', 'Database Administrator (PostgreSQL).', ARRAY['https://linkedin.com/in/gilbertopires'], 'cv/gilberto_cv.pdf', ARRAY['DBA at Corp (2016-2023)'], ARRAY['MSc Informatics, University of Algarve'], ARRAY['PostgreSQL Certified'], ARRAY['Portuguese', 'English']),
(31, '1995-05-01', 'QA Manual Tester.', ARRAY['https://linkedin.com/in/danielamarques'], 'cv/daniela_cv.pdf', ARRAY['QA Tester (2019-2023)'], ARRAY['BSc Management, IST'], NULL, ARRAY['Portuguese', 'English']),
(32, '2000-10-20', 'Mobile Developer (React Native).', ARRAY['https://github.com/vitorabreu'], 'cv/vitor_cv.pdf', ARRAY['Junior Dev (2021-2023)'], ARRAY['MSc Computer Engineering, FEUP'], NULL, ARRAY['Portuguese', 'English']),
(33, '1998-06-28', 'UI Designer.', ARRAY['https://dribbble.com/elsam'], 'cv/elsa_cv.pdf', ARRAY['Web Designer (2020-2023)'], ARRAY['BSc Design, University of Minho'], NULL, ARRAY['Portuguese', 'English']),
(34, '1993-09-15', 'Senior Full-stack (Ruby on Rails).', ARRAY['https://github.com/nelsons'], 'cv/nelson_cv.pdf', ARRAY['RoR Developer (2016-2023)'], ARRAY['BSc Computer Science, University of Coimbra'], NULL, ARRAY['Portuguese', 'English', 'Spanish']),
(35, '1996-12-03', 'Financial Analyst.', ARRAY['https://linkedin.com/in/saraviana'], 'cv/sara_cv.pdf', ARRAY['Auditor at Big4 (2018-2022)'], ARRAY['MSc Finance, University of Algarve'], ARRAY['CFA Level II'], ARRAY['Portuguese', 'English']);

-- 4. EMPLOYERS
INSERT INTO
    employer (
        idEmployer,
        aboutUs,
        tag,
        ceo,
        chro,
        team,
        headquarters,
        revenue,
        activeJobOffers
    )
VALUES (
        36,
        'Portuguese leader in distribution, present in various retail sectors',
        'Retail, Distribution',
        'Cláudia Azevedo',
        NULL,
        '5000+ employees',
        'Maia, Portugal',
        7500000000.00,
        0
    ),
    (
        37,
        'Leading telecommunications operator in Portugal',
        'Telecom, Technology',
        'Alexandre Fonseca',
        'Maria João',
        '10000+ employees',
        'Lisbon, Portugal',
        3500000000.00,
        0
    ),
    (
        38,
        'Global luxury platform connecting creators, sellers and consumers',
        'E-commerce, Fashion, Tech',
        'José Neves',
        'Luísa Andrade',
        '3000+ employees',
        'Porto, Portugal',
        2500000000.00,
        0
    ),
    (
        39,
        'Main company in the electrical sector in Portugal',
        'Energy, Utilities',
        'Miguel Stilwell d''Andrade',
        'Carla Pimenta',
        '6000+ employees',
        'Lisbon, Portugal',
        NULL,
        0
    ),
    (
        40,
        'Leading supermarket chain in Portugal',
        NULL,
        'Pedro Soares dos Santos',
        'Teresa Santos',
        '35000+ employees',
        'Matosinhos, Portugal',
        6800000000.00,
        0
    ),
    (
        41,
        'We build the future of mobility, in partnership with BMW.',
        'Automotive, Tech',
        'Rui Cordeiro',
        'Ana Sousa',
        '1000+ employees',
        'Porto, Portugal',
        100000000.00,
        0
    ),
    (
        42,
        'A powerhouse in sports betting and gaming software.',
        'Gaming, Tech',
        'Nuno Simões',
        'Maria Cruz',
        '500+ employees',
        'Porto, Portugal',
        50000000.00,
        0
    ),
    (
        43,
        'The biggest tech conference company in the world.',
        'Events, Tech',
        'Paddy Cosgrave',
        'João Ramos',
        '300+ employees',
        'Lisbon, Portugal',
        80000000.00,
        0
    ),
    (
        44,
        'The leading cloud contact center platform.',
        'SaaS, Tech',
        'Tiago Paiva',
        'Ana Gomes',
        '2000+ employees',
        'Lisbon, Portugal',
        400000000.00,
        0
    ),
    (
        45,
        'Low-code platform for enterprise applications.',
        'Low-code, Tech',
        'Paulo Rosado',
        'Pedro Bizarro',
        '1500+ employees',
        'Oeiras, Portugal',
        300000000.00,
        0
    ),
    (
        46,
        'CRM platform for sales teams.',
        'SaaS, CRM',
        'Dominic Allon',
        'Maria Silva',
        '800+ employees',
        'Lisboa, Portugal',
        90000000.00,
        0
    ),
    (
        47,
        'We craft quality software for our clients.',
        'Software, Consulting',
        'Nuno M. Santos',
        'Rita Alves',
        '600+ employees',
        'Porto, Portugal',
        40000000.00,
        0
    ),
    (
        48,
        'Fighting financial crime with AI.',
        'AI, Fintech, SaaS',
        'Nuno Sebastião',
        'Pedro Costa',
        '700+ employees',
        'Coimbra, Portugal',
        150000000.00,
        0
    ),
    (
        49,
        'Cloud monitoring as a service.',
        'Cloud, SaaS, Monitoring',
        'Olivier Pomel',
        'Ana Beatriz',
        '4000+ employees',
        'Lisboa, Portugal',
        1000000000.00,
        0
    ),
    (
        50,
        'Helping build a better Internet.',
        'Security, CDN, SaaS',
        'Matthew Prince',
        'Rui Martins',
        '3000+ employees',
        'Lisboa, Portugal',
        800000000.00,
        0
    );

-- 5. JOB OFFERS 
INSERT INTO job_offer (tag, title, details, companyContext, "description", listOfRequirements, listOfContacts, salary, schedule, startDate, endDate, jobOfferStatus, isActive, idEmployer) 
VALUES
('Technology', 'Full-Stack Developer', 'Position for web application development', 'SONAE Technology Department', 'We are looking for a full-stack developer to join our digital innovation team', ARRAY['Experience with React and Node.js', 'SQL database knowledge', 'Fluent English'], ARRAY['hr@sonae.pt', '+351 221234567'], 35000.00, 'Full-Time', '2026-02-01 09:00:00+00', '2026-03-15 18:00:00+00', 'Approved', TRUE, 36),
('Data Science', 'Data Scientist', 'Data analysis and modeling for business optimization', 'Altice Analytics Team', 'Work with large data volumes to improve telecommunications services', ARRAY['Python and R', 'Machine Learning', 'Advanced SQL', '3+ years experience'], ARRAY['careers@altice.pt', '+351 219876543'], 45000.00, 'Full-Time', '2026-01-20 09:00:00+00', '2026-02-28 18:00:00+00', 'Approved', TRUE, 37),
('Fashion Tech', 'React Frontend Developer', 'Interface development for luxury platform', 'Farfetch Engineering Department', 'Create exceptional experiences for our global customers', ARRAY['Advanced React.js', 'TypeScript', 'Unit testing', 'Fluent English'], ARRAY['recruitment@farfetch.pt', '+351 225558888'], 40000.00, 'Hybrid', '2026-02-10 09:00:00+00', '2026-04-10 18:00:00+00', 'Approved', TRUE, 38),
('Energy', 'Systems Engineer', 'Technology infrastructure management', 'EDP IT Department', 'Ensure stability and security of critical systems', ARRAY['Linux/Windows Server', 'Networks and security', 'VMware/AWS', '5+ years experience'], ARRAY['jobs@edp.pt', '+351 213334444'], 42000.00, 'Full-Time', '2026-01-25 09:00:00+00', '2026-03-20 18:00:00+00', 'Approved', TRUE, 39),
('Retail', 'Junior Data Analyst', 'Sales and operations data analysis', 'Continente Business Intelligence Team', 'Support decision making through data analysis', ARRAY['SQL', 'Advanced Excel', 'Power BI/Tableau', 'Completed professional internship'], ARRAY['hr@continente.pt', '+351 227779999'], 25000.00, 'Full-Time', '2026-02-05 09:00:00+00', '2026-03-30 18:00:00+00', 'Approved', TRUE, 40),
('Technology', 'DevOps Engineer', 'CI/CD pipeline automation and management', 'Farfetch Cloud Team', 'Implement and maintain scalable cloud infrastructures', ARRAY['Docker/Kubernetes', 'AWS/Azure', 'Terraform', 'GitLab CI/Jenkins'], ARRAY['tech.recruitment@farfetch.pt', '+351 226667777'], 50000.00, 'Remote', '2026-02-15 09:00:00+00', '2026-04-30 18:00:00+00', 'Approved', TRUE, 38),
('Technology', 'Senior Backend Engineer (Go)', 'Develop high-performance microservices', 'Critical TechWorks', 'Join the BMW automotive projects', ARRAY['Golang (5+ years)', 'Microservices', 'PostgreSQL', 'English'], ARRAY['hr@critical.pt'], 60000.00, 'Hybrid', '2026-03-01 09:00:00+00', '2026-04-01 18:00:00+00', 'Approved', TRUE, 41),
('Design', 'Lead UX/UI Designer', 'Lead a team of designers for our mobile app', 'Blip', 'Sports betting platform design', ARRAY['UX/UI (7+ years)', 'Team Leadership', 'Figma', 'Mobile First'], ARRAY['careers@blip.pt'], 48000.00, 'Hybrid', '2026-03-01 09:00:00+00', '2026-04-15 18:00:00+00', 'Approved', TRUE, 42),
('Marketing', 'Digital Marketing Manager', 'Manage SEO/SEM campaigns', 'WebSummit', 'Promote the worlds largest tech events', ARRAY['SEO/SEM (5+ years)', 'Google Ads', 'Google Analytics'], ARRAY['recruitment@websummit.pt'], 40000.00, 'Remote', '2026-02-20 09:00:00+00', '2026-03-20 18:00:00+00', 'Approved', TRUE, 43),
('Cloud', 'Senior DevOps Engineer', 'Manage cloud infrastructure (AWS/GCP)', 'Talkdesk', 'SaaS platform reliability', ARRAY['AWS/GCP (5+ years)', 'Kubernetes', 'Terraform', 'CI/CD'], ARRAY['jobs@talkdesk.pt'], 65000.00, 'Remote', '2026-03-10 09:00:00+00', '2026-04-10 18:00:00+00', 'Approved', TRUE, 44),
('Technology', 'Low-Code Developer', 'Build enterprise apps with Outsystems', 'Outsystems', 'Platform development team', ARRAY['Outsystems Certified', 'SQL', 'Web Development'], ARRAY['hr@outsystems.pt'], 38000.00, 'Full-Time', '2026-02-25 09:00:00+00', '2026-03-31 18:00:00+00', 'Approved', TRUE, 45),
('QA', 'QA Automation Engineer', 'Automate testing for web platforms', 'SONAE', 'E-commerce platform testing', ARRAY['Selenium', 'Cypress', 'Java/JS', 'ISTQB'], ARRAY['hr@sonae.pt'], 32000.00, 'Hybrid', '2026-03-05 09:00:00+00', '2026-04-05 18:00:00+00', 'Approved', TRUE, 36),
('Data Science', 'BI Developer', 'Develop dashboards in PowerBI', 'EDP Portugal', 'Energy consumption analysis', ARRAY['PowerBI', 'SQL Server', 'ETL'], ARRAY['jobs@edp.pt'], 34000.00, 'Full-Time', '2026-03-12 09:00:00+00', '2026-04-20 18:00:00+00', 'Approved', TRUE, 39),
('Technology', 'Junior Frontend Developer', 'Entry-level position for React', 'Farfetch', 'Internal tools team', ARRAY['React', 'HTML', 'CSS', 'Git'], ARRAY['recruitment@farfetch.pt'], 24000.00, 'Hybrid', '2026-03-15 09:00:00+00', '2026-04-30 18:00:00+00', 'Approved', TRUE, 38),
('Telecom', 'Network Engineer', 'Manage internal network infrastructure', 'Altice Portugal', 'Core network team', ARRAY['CCNA/CCNP', 'BGP', 'OSPF', '5+ years experience'], ARRAY['careers@altice.pt'], 43000.00, 'Full-Time', '2026-03-01 09:00:00+00', '2026-04-10 18:00:00+00', 'Approved', TRUE, 37),
('Retail', 'Logistics Manager', 'Manage supply chain operations', 'Continente', 'National distribution center', ARRAY['Logistics Degree', '5+ years experience', 'SAP'], ARRAY['hr@continente.pt'], 37000.00, 'Full-Time', '2026-02-28 09:00:00+00', '2026-03-28 18:00:00+00', 'Approved', TRUE, 40),
('Technology', 'Senior Java Developer', 'Backend development for CRM', 'Pipedrive', 'Core services team', ARRAY['Java 11+', 'Spring Boot', 'Microservices', 'PostgreSQL'], ARRAY['hr@pipedrive.pt'], 58000.00, 'Hybrid', '2026-03-10 09:00:00+00', '2026-04-15 18:00:00+00', 'Approved', TRUE, 46),
('Technology', 'Mobile Developer (React Native)', 'Cross-platform mobile app development', 'Mindera', 'Mobile craft', ARRAY['React Native', 'TypeScript', 'Redux/MobX', 'CI/CD'], ARRAY['careers@mindera.pt'], 42000.00, 'Remote', '2026-03-01 09:00:00+00', '2026-04-01 18:00:00+00', 'Approved', TRUE, 47),
('AI', 'Machine Learning Engineer', 'Develop fraud detection models', 'Feedzai', 'AI Core Team', ARRAY['Python', 'TensorFlow/PyTorch', 'Spark', 'MSc/PhD required'], ARRAY['recruitment@feedzai.pt'], 62000.00, 'Hybrid', '2026-03-20 09:00:00+00', '2026-04-30 18:00:00+00', 'Approved', TRUE, 48),
('Cloud', 'Site Reliability Engineer (SRE)', 'Ensure reliability of monitoring services', 'DataDog', 'SRE Team', ARRAY['Go/Python', 'Kubernetes', 'AWS/GCP/Azure', 'Terraform'], ARRAY['jobs@datadog.pt'], 70000.00, 'Remote', '2026-03-15 09:00:00+00', '2026-04-20 18:00:00+00', 'Approved', TRUE, 49),
('Security', 'Network Security Engineer', 'Protect global network infrastructure', 'Cloudflare', 'Security Team', ARRAY['BGP', 'DNS', 'DDoS Mitigation', 'Firewalls'], ARRAY['hr@cloudflare.pt'], 68000.00, 'Remote', '2026-03-10 09:00:00+00', '2026-04-10 18:00:00+00', 'Approved', TRUE, 50),
('Product', 'Product Manager', 'Manage roadmap for SaaS product', 'Pipedrive', 'Product Team', ARRAY['5+ years PM', 'Agile/Scrum', 'SaaS B2B', 'User Research'], ARRAY['hr@pipedrive.pt'], 65000.00, 'Hybrid', '2026-03-05 09:00:00+00', '2026-04-10 18:00:00+00', 'Approved', TRUE, 46),
('Technology', 'Senior QA Automation (Cypress)', 'Build test automation frameworks', 'Mindera', 'QA Craft', ARRAY['Cypress.io', 'JavaScript/TypeScript', 'CI/CD', 'API Testing'], ARRAY['careers@mindera.pt'], 45000.00, 'Remote', '2026-03-01 09:00:00+00', '2026-04-01 18:00:00+00', 'Approved', TRUE, 47),
('Data Science', 'Senior Data Scientist', 'Lead data science projects for anti-fraud', 'Feedzai', 'Data Science Team', ARRAY['Python', 'Machine Learning', 'NLP', 'PhD preferred'], ARRAY['recruitment@feedzai.pt'], 70000.00, 'Hybrid', '2026-03-10 09:00:00+00', '2026-04-15 18:00:00+00', 'Approved', TRUE, 48),
('Design', 'Product Designer', 'Design for cloud monitoring products', 'DataDog', 'Design Team', ARRAY['Figma', 'UX/UI', 'SaaS', 'Data Visualization'], ARRAY['jobs@datadog.pt'], 55000.00, 'Remote', '2026-03-12 09:00:00+00', '2026-04-20 18:00:00+00', 'Approved', TRUE, 49),
('Technology', 'Full-stack Engineer (Rust)', 'Develop core proxy services', 'Cloudflare', 'Engineering', ARRAY['Rust', 'Go', 'C++', 'Systems Design'], ARRAY['hr@cloudflare.pt'], 80000.00, 'Remote', '2026-03-18 09:00:00+00', '2026-04-30 18:00:00+00', 'Approved', FALSE, 50),
('Technology', 'Elixir Developer', 'Backend development for betting platform', 'Blip', 'Backend Team', ARRAY['Elixir', 'Phoenix', 'RabbitMQ', 'PostgreSQL'], ARRAY['careers@blip.pt'], 52000.00, 'Hybrid', '2026-03-05 09:00:00+00', '2026-04-10 18:00:00+00', 'Pending', FALSE, 42),
('HR', 'Tech Recruiter', 'Find the best talent for our teams', 'Talkdesk', 'People Team', ARRAY['3+ years Tech Recruiting', 'SaaS', 'Boolean Search', 'English'], ARRAY['jobs@talkdesk.pt'], 38000.00, 'Remote', '2026-03-01 09:00:00+00', '2026-04-01 18:00:00+00', 'Pending', FALSE, 44),
('Marketing', 'Events Coordinator', 'Organize international tech events', 'WebSummit', 'Events Team', ARRAY['2+ years Event Planning', 'Logistics', 'English C2', 'Excel'], ARRAY['recruitment@websummit.pt'], 30000.00, 'Full-Time', '2026-03-01 09:00:00+00', '2026-04-01 18:00:00+00', 'Rejected', FALSE, 43),
('Technology', 'Solution Architect', 'Design solutions with Low-Code platform', 'Outsystems', 'Solutions Team', ARRAY['Outsystems Architect', 'Enterprise Architecture', 'Pre-Sales', 'English'], ARRAY['hr@outsystems.pt'], 75000.00, 'Hybrid', '2026-03-10 09:00:00+00', '2026-04-20 18:00:00+00', 'Rejected', FALSE, 45);

-- Reset the job_offer ID sequence to the max ID + 1
SELECT setval (
        pg_get_serial_sequence ('job_offer', 'idoffer'), (
            SELECT MAX(idoffer)
            FROM job_offer
        )
    );

-- 6. APPLICATIONS (
INSERT INTO
    application (
        briefDescription,
        cvImagePath,
        "timestamp",
        "status",
        idOffer,
        idJobSeeker,
        idEmployer
    )
VALUES (
        'Application for Full-Stack Developer with React and Node.js experience',
        '/applications/joao_fullstack.pdf',
        '2024-01-22 10:00:00+00',
        'Sent',
        1,
        1,
        36
    ),
    (
        'Interest in Data Scientist position with machine learning background',
        '/applications/maria_datascientist.pdf',
        '2024-01-18 10:00:00+00',
        'Rejected',
        2,
        2,
        37
    ),
    (
        'Application for React Frontend Developer with e-commerce portfolio',
        '/applications/pedro_frontend.pdf',
        '2024-01-25 10:00:00+00',
        'Sent',
        3,
        3,
        38
    ),
    (
        'First application for Junior Data Analyst position',
        '/applications/ana_dataanalyst.pdf',
        '2024-01-30 10:00:00+00',
        'Sent',
        5,
        4,
        40
    ),
    (
        'Application for Systems Engineer with infrastructure experience',
        '/applications/carlos_systems.pdf',
        '2024-01-20 10:00:00+00',
        'Accepted',
        4,
        5,
        39
    ),
    (
        'Applying for Senior Backend Engineer (Go)',
        '/applications/rui_backend.pdf',
        '2024-02-01 11:00:00+00',
        'Sent',
        7,
        6,
        41
    ),
    (
        'Application for Lead UX/UI Designer',
        '/applications/sofia_ux.pdf',
        '2024-02-01 12:00:00+00',
        'Sent',
        8,
        7,
        42
    ),
    (
        'Applying for Digital Marketing Manager',
        '/applications/catarina_marketing.pdf',
        '2024-02-02 09:30:00+00',
        'Accepted',
        9,
        9,
        43
    ),
    (
        'Application for Senior DevOps Engineer',
        '/applications/bruno_devops.pdf',
        '2024-02-02 15:00:00+00',
        'Sent',
        10,
        8,
        44
    ),
    (
        'Application for Low-Code Developer (Outsystems)',
        '/applications/joao_outsystems.pdf',
        '2024-02-03 10:00:00+00',
        'Rejected',
        11,
        1,
        45
    ),
    (
        'Applying for QA Automation Engineer',
        '/applications/diogo_qa.pdf',
        '2024-02-04 14:00:00+00',
        'Sent',
        12,
        10,
        36
    ),
    (
        'Application for BI Developer',
        '/applications/maria_bi.pdf',
        '2024-02-05 16:00:00+00',
        'Sent',
        13,
        2,
        39
    ),
    (
        'Application for Junior Frontend Developer',
        '/applications/pedro_junior.pdf',
        '2024-02-05 17:00:00+00',
        'Accepted',
        14,
        3,
        38
    ),
    (
        'Applying for Network Engineer',
        '/applications/carlos_network.pdf',
        '2024-02-06 09:00:00+00',
        'Sent',
        15,
        5,
        37
    ),
    (
        'Application for Logistics Manager',
        '/applications/ana_logistics.pdf',
        '2024-02-06 11:00:00+00',
        'Sent',
        16,
        4,
        40
    ),
    (
        'Applying for Senior Java Developer',
        '/applications/vasco_java.pdf',
        '2024-02-07 10:00:00+00',
        'Sent',
        17,
        16,
        46
    ),
    (
        'Application for Mobile Developer (React Native)',
        '/applications/miguel_rn.pdf',
        '2024-02-07 11:00:00+00',
        'Accepted',
        18,
        12,
        47
    ),
    (
        'Application for Machine Learning Engineer',
        '/applications/maria_ml.pdf',
        '2024-02-08 09:00:00+00',
        'Sent',
        19,
        2,
        48
    ),
    (
        'Applying for SRE position',
        '/applications/bruno_sre.pdf',
        '2024-02-08 14:00:00+00',
        'Sent',
        20,
        8,
        49
    ),
    (
        'Application for Network Security Engineer',
        '/applications/carlos_sec.pdf',
        '2024-02-09 10:00:00+00',
        'Sent',
        21,
        5,
        50
    ),
    (
        'Application for Product Manager',
        '/applications/ines_pm.pdf',
        '2024-02-09 11:00:00+00',
        'Sent',
        22,
        11,
        46
    ),
    (
        'Applying for Senior QA Automation (Cypress)',
        '/applications/diogo_qa_cypress.pdf',
        '2024-02-10 09:00:00+00',
        'Accepted',
        23,
        10,
        47
    ),
    (
        'Application for Senior Data Scientist',
        '/applications/maria_ds_senior.pdf',
        '2024-02-10 13:00:00+00',
        'Sent',
        24,
        2,
        48
    ),
    (
        'Application for Product Designer',
        '/applications/sofia_pd.pdf',
        '2024-02-11 15:00:00+00',
        'Sent',
        25,
        7,
        49
    ),
    (
        'Application for Full-stack Engineer (Rust)',
        '/applications/rui_rust.pdf',
        '2024-02-11 18:00:00+00',
        'Sent',
        26,
        6,
        50
    ),
    (
        'Applying for Elixir Developer',
        '/applications/fabio_elixir.pdf',
        '2024-02-12 10:00:00+00',
        'Sent',
        27,
        18,
        42
    ),
    (
        'Application for Tech Recruiter',
        '/applications/patricia_hr.pdf',
        '2024-02-12 11:00:00+00',
        'Sent',
        28,
        25,
        44
    ),
    (
        'Applying for Events Coordinator',
        '/applications/catarina_events.pdf',
        '2024-02-12 14:00:00+00',
        'Sent',
        29,
        9,
        43
    ),
    (
        'Application for Solution Architect (Outsystems)',
        '/applications/joao_architect.pdf',
        '2024-02-13 10:00:00+00',
        'Sent',
        30,
        1,
        45
    ),
    (
        'Re-applying for Junior Frontend Developer',
        '/applications/lara_frontend.pdf',
        '2024-02-13 11:00:00+00',
        'Sent',
        14,
        13,
        38
    ),
    (
        'Application for Junior Data Scientist',
        '/applications/soraia_ds.pdf',
        '2024-02-14 09:00:00+00',
        'Sent',
        19,
        23,
        48
    ),
    (
        'Applying for Senior Frontend (Angular)',
        '/applications/renato_angular.pdf',
        '2024-02-14 10:00:00+00',
        'Sent',
        6,
        24,
        38
    ),
    (
        'Application for UX Researcher',
        '/applications/tania_uxr.pdf',
        '2024-02-15 11:00:00+00',
        'Sent',
        8,
        27,
        42
    ),
    (
        'Application for Junior Backend (Node.js)',
        '/applications/ricardo_node.pdf',
        '2024-02-15 14:00:00+00',
        'Sent',
        1,
        28,
        36
    ),
    (
        'Applying for Content Writer & SEO',
        '/applications/helena_seo.pdf',
        '2024-02-16 10:00:00+00',
        'Sent',
        9,
        29,
        43
    ),
    (
        'Application for Database Administrator',
        '/applications/gilberto_dba.pdf',
        '2024-02-16 11:00:00+00',
        'Sent',
        4,
        30,
        39
    ),
    (
        'Application for QA Manual Tester',
        '/applications/daniela_qa.pdf',
        '2024-02-17 10:00:00+00',
        'Sent',
        12,
        31,
        36
    ),
    (
        'Applying for Mobile Developer (React Native)',
        '/applications/vitor_rn.pdf',
        '2024-02-17 12:00:00+00',
        'Sent',
        18,
        32,
        47
    ),
    (
        'Application for UI Designer',
        '/applications/elsa_ui.pdf',
        '2024-02-18 10:00:00+00',
        'Sent',
        8,
        33,
        42
    ),
    (
        'Application for Senior Full-stack (Ruby on Rails)',
        '/applications/nelson_ror.pdf',
        '2024-02-18 11:00:00+00',
        'Sent',
        10,
        34,
        44
    );

SELECT setval (
        pg_get_serial_sequence (
            'application', 'idapplication'
        ), (
            SELECT MAX(idapplication)
            FROM application
        )
    );

-- 7. MESSAGES
INSERT INTO
    message (
        body,
        "timestamp",
        idJobSeeker,
        idEmployer
    )
VALUES (
        'Hello, I''m interested in the Full-Stack Developer position. Could I get more information about the selection process?',
        '2024-01-22 10:30:00+00',
        1,
        36
    ),
    (
        'Thank you for your interest! We will send more information by email in the coming days.',
        '2024-01-22 14:15:00+00',
        1,
        36
    ),
    (
        'I would like to know if the Data Scientist position allows partial remote work.',
        '2024-01-19 09:45:00+00',
        2,
        37
    ),
    (
        'Yes, we have a hybrid regime with 3 days in the office and 2 days remote.',
        '2024-01-19 16:20:00+00',
        2,
        37
    ),
    (
        'Hi, I just applied for the Senior Backend role. Is the salary negotiable?',
        '2024-02-01 11:05:00+00',
        6,
        41
    ),
    (
        'Hello Rui. Yes, the salary is flexible based on experience. We will review your application.',
        '2024-02-01 11:30:00+00',
        6,
        41
    ),
    (
        'Good morning. My application for Lead UX/UI (Ref: 8) has been sent. Looking forward to hearing from you.',
        '2024-02-01 12:05:00+00',
        7,
        42
    ),
    (
        'Hi Catarina, congratulations on your application being accepted for the Marketing Manager role. Can you book an interview for next week?',
        '2024-02-03 10:00:00+00',
        9,
        43
    ),
    (
        'Thank you! Yes, I am available. Please send the details.',
        '2024-02-03 10:15:00+00',
        9,
        43
    ),
    (
        'Hello Pedro. We were impressed with your portfolio for the Junior Frontend role. We''d like to schedule a technical test.',
        '2024-02-06 10:00:00+00',
        3,
        38
    ),
    (
        'That is great news! I am ready when you are.',
        '2024-02-06 10:05:00+00',
        3,
        38
    ),
    (
        'Hello Carlos. Your application for the Systems Engineer role has moved to the final stage.',
        '2024-01-28 10:00:00+00',
        5,
        39
    ),
    (
        'Hello. I applied for the Low-Code role (Ref: 11) but was rejected. Could I get some feedback?',
        '2024-02-04 10:00:00+00',
        1,
        45
    ),
    (
        'Hi João. Thank you for applying. We decided to move forward with candidates with more Outsystems certifications. Best of luck.',
        '2024-02-04 11:00:00+00',
        1,
        45
    ),
    (
        'Hello Ana. We received your application for Logistics Manager. Could you confirm your availability for an initial call?',
        '2024-02-06 11:30:00+00',
        4,
        40
    ),
    (
        'Hi. Yes, I am available most afternoons next week. Thank you.',
        '2024-02-06 11:45:00+00',
        4,
        40
    ),
    (
        'Hi Vasco, thanks for applying to Pipedrive. We are reviewing your application for the Java role.',
        '2024-02-07 10:30:00+00',
        16,
        46
    ),
    (
        'Thank you for the update. I look forward to hearing from you.',
        '2024-02-07 10:35:00+00',
        16,
        46
    ),
    (
        'Hello Miguel. Congrats on your application for the React Native role. We have scheduled an interview, please check your notifications.',
        '2024-02-07 11:30:00+00',
        12,
        47
    ),
    (
        'Hi. I see it, thank you. See you then.',
        '2024-02-07 11:35:00+00',
        12,
        47
    ),
    (
        'Hi Maria. We received your application for the ML Engineer role at Feedzai. The team is analyzing your profile.',
        '2024-02-08 09:30:00+00',
        2,
        48
    ),
    (
        'Hi Bruno. Thanks for your interest in the SRE position at DataDog.',
        '2024-02-08 14:30:00+00',
        8,
        49
    ),
    (
        'Hello Carlos. We received your application for the Network Security role at Cloudflare.',
        '2024-02-09 10:30:00+00',
        5,
        50
    ),
    (
        'Hi Inês. We''d like to discuss your PM application. Are you free for a call tomorrow?',
        '2024-02-09 11:30:00+00',
        11,
        46
    ),
    (
        'Yes, I am. 10am works for me. Thank you!',
        '2024-02-09 11:35:00+00',
        11,
        46
    ),
    (
        'Hi Diogo. Great news! We''ve scheduled your technical interview for the QA role. Check your calendar.',
        '2024-02-10 09:30:00+00',
        10,
        47
    ),
    (
        'Hi Maria. Your profile is very strong for the Senior Data Scientist role. We''d like to schedule a call.',
        '2024-02-10 13:30:00+00',
        2,
        48
    ),
    (
        'Hello Sofia. Your portfolio is impressive. The design team would like to talk to you about the Product Designer role.',
        '2024-02-11 15:30:00+00',
        7,
        49
    ),
    (
        'Hi Rui. The Rust position is highly technical. We will be sending a coding challenge soon.',
        '2024-02-11 18:30:00+00',
        6,
        50
    ),
    (
        'Hello Fábio. We''ve received your application for the Elixir Developer role.',
        '2024-02-12 10:30:00+00',
        18,
        42
    ),
    (
        'Hi Patrícia. Thank you for applying to Talkdesk. We are reviewing your Tech Recruiter application.',
        '2024-02-12 11:30:00+00',
        25,
        44
    ),
    (
        'Hello Catarina. We received your application for Events Coordinator.',
        '2024-02-12 14:30:00+00',
        9,
        43
    ),
    (
        'Hi João. Your profile looks like a good fit for the Solution Architect role. We will contact you soon.',
        '2024-02-13 10:30:00+00',
        1,
        45
    ),
    (
        'Hello Lara. We received your application for the Junior Frontend role.',
        '2024-02-13 11:30:00+00',
        13,
        38
    ),
    (
        'Hi Soraia. Thanks for applying to the Junior Data Scientist position.',
        '2024-02-14 09:30:00+00',
        23,
        48
    ),
    (
        'Hello Renato. We received your application for the Senior Angular role.',
        '2024-02-14 10:30:00+00',
        24,
        38
    ),
    (
        'Hi Tânia. We are reviewing your UX Researcher application.',
        '2024-02-15 11:30:00+00',
        27,
        42
    ),
    (
        'Hello Ricardo. We received your application for the Junior Backend (Node.js) role.',
        '2024-02-15 14:30:00+00',
        28,
        36
    ),
    (
        'Hi Helena. Thanks for applying to WebSummit! We''re reviewing your application.',
        '2024-02-16 10:30:00+00',
        29,
        43
    ),
    (
        'Hello Gilberto. We received your DBA application.',
        '2024-02-16 11:30:00+00',
        30,
        39
    ),
    (
        'Hi Daniela. We are reviewing your QA Manual Tester application.',
        '2024-02-17 10:30:00+00',
        31,
        36
    ),
    (
        'Hello Vitor. We received your application for the React Native role.',
        '2024-02-17 12:30:00+00',
        32,
        47
    ),
    (
        'Hi Elsa. We are reviewing your UI Designer application.',
        '2024-02-18 10:30:00+00',
        33,
        42
    ),
    (
        'Hello Nelson. We received your application for the Ruby on Rails position.',
        '2024-02-18 11:30:00+00',
        34,
        44
    ),
    (
        'Hi, I missed the interview for app ID 5. Can we reschedule?',
        '2024-01-25 10:00:00+00',
        5,
        39
    ),
    (
        'Hello Carlos. Yes, we can reschedule. Please check your email for a new link.',
        '2024-01-25 10:30:00+00',
        5,
        39
    ),
    (
        'Hi, I''m withdrawing my application (ID 6) for the Go role.',
        '2024-02-02 10:00:00+00',
        6,
        41
    ),
    (
        'Hello Rui. Thank you for letting us know. Best of luck.',
        '2024-02-02 10:05:00+00',
        6,
        41
    ),
    (
        'Hi, is the SRE role (ID 20) fully remote?',
        '2024-02-09 09:00:00+00',
        8,
        49
    ),
    (
        'Hello Bruno. Yes, this position is 100% remote.',
        '2024-02-09 09:15:00+00',
        8,
        49
    ),
    (
        'Hi, I''d like to apply for the Elixir role (ID 27).',
        '2024-02-13 09:00:00+00',
        18,
        42
    ),
    (
        'Hi, my application for BI Developer (ID 12). Any updates?',
        '2024-02-10 10:00:00+00',
        2,
        39
    ),
    (
        'Hello Maria. We are still reviewing candidates. We will let you know.',
        '2024-02-10 10:30:00+00',
        2,
        39
    ),
    (
        'Hi, I can''t make the interview for app ID 13. Need to cancel.',
        '2024-02-08 10:00:00+00',
        3,
        38
    ),
    (
        'Hi Pedro. Thanks for the notice. We will cancel the interview.',
        '2024-02-08 10:05:00+00',
        3,
        38
    ),
    (
        'Hello. Can you confirm the salary for the Rust role (ID 26)?',
        '2024-02-12 10:00:00+00',
        6,
        50
    ),
    (
        'Hi Rui. The salary for this role is up to 80k EUR, as listed.',
        '2024-02-12 10:15:00+00',
        6,
        50
    ),
    (
        'Hi, what is the status of my application for Tech Recruiter (ID 27)?',
        '2024-02-15 10:00:00+00',
        25,
        44
    ),
    (
        'Hello Patrícia. We are still in the early review stages. We''ll be in touch.',
        '2024-02-15 10:30:00+00',
        25,
        44
    ),
    (
        'Hi, is the QA Manual Tester role (ID 37) open to junior candidates?',
        '2024-02-18 09:00:00+00',
        31,
        36
    );

-- Reset Message Sequence
SELECT setval (
        pg_get_serial_sequence ('message', 'idmessage'), (
            SELECT MAX(idmessage)
            FROM message
        )
    );

-- 8. SCHEDULED INTERVIEWS
INSERT INTO
    scheduled_interview (
        "date",
        locationURL,
        idApplication
    )
VALUES (
        '2025-12-05',
        'https://meet.google.com/sonae-interview-joao',
        1
    ),
    (
        '2025-11-28',
        'https://teams.microsoft.com/altice-maria-interview',
        2
    ),
    (
        '2026-01-12',
        'Headquarters - Porto, Portugal',
        3
    ),
    (
        '2026-01-24',
        'https://meet.google.com/edp-carlos-final',
        5
    ),
    (
        '2026-02-07',
        'https://zoom.us/websummit-catarina-hr',
        8
    ),
    (
        '2026-02-08',
        'https://meet.google.com/critical-rui-tech',
        6
    ),
    (
        '2026-02-09',
        'Farfetch Offices - Porto (Tech Test)',
        13
    ),
    (
        '2026-02-10',
        'https://teams.microsoft.com/blip-sofia-portfolio',
        7
    ),
    (
        '2026-02-10',
        'https://meet.google.com/pipedrive-ines-pm',
        21
    ),
    (
        '2026-02-11',
        'https://meet.google.com/mindera-miguel-rn',
        17
    ),
    (
        '2026-02-12',
        'https://teams.microsoft.com/mindera-diogo-qa',
        22
    ),
    (
        '2026-02-12',
        'https://meet.google.com/feedzai-maria-ds',
        23
    ),
    (
        '2026-02-13',
        'https://zoom.us/datadog-sofia-design',
        24
    ),
    (
        '2026-02-14',
        'https->//meet.google.com/cloudflare-rui-rust',
        25
    ),
    (
        '2026-02-15',
        'https://meet.google.com/blip-fabio-elixir',
        26
    );

-- Reset Interview Sequence
SELECT setval (
        pg_get_serial_sequence (
            'scheduled_interview', 'idschedule'
        ), (
            SELECT MAX(idschedule)
            FROM scheduled_interview
        )
    );

-- 9. FAVORITES
INSERT INTO
    favorite (
        idJobSeeker,
        idOffer,
        "timestamp"
    )
VALUES (
        1,
        3,
        '2025-10-20 16:45:00+00'
    ),
    (
        1,
        6,
        '2025-08-21 11:20:00+00'
    ),
    (
        2,
        2,
        '2025-10-18 14:30:00+00'
    ),
    (
        3,
        3,
        '2025-09-22 09:15:00+00'
    ),
    (
        4,
        5,
        '2025-09-25 13:40:00+00'
    ),
    (
        1,
        7,
        '2025-11-01 10:00:00+00'
    ),
    (
        1,
        10,
        '2025-11-02 11:00:00+00'
    ),
    (
        2,
        13,
        '2025-11-03 12:00:00+00'
    ),
    (
        3,
        14,
        '2025-11-04 13:00:00+00'
    ),
    (
        4,
        16,
        '2025-11-05 14:00:00+00'
    ),
    (
        5,
        4,
        '2025-11-06 15:00:00+00'
    ),
    (
        5,
        15,
        '2025-11-07 16:00:00+00'
    ),
    (
        6,
        7,
        '2025-11-08 17:00:00+00'
    ),
    (
        7,
        8,
        '2025-11-09 18:00:00+00'
    ),
    (
        9,
        9,
        '2025-11-10 19:00:00+00'
    ),
    (
        10,
        12,
        '2025-11-11 10:00:00+00'
    ),
    (
        11,
        22,
        '2025-11-12 11:00:00+00'
    ),
    (
        12,
        18,
        '2025-11-13 12:00:00+00'
    ),
    (
        13,
        14,
        '2025-11-14 13:00:00+00'
    ),
    (
        14,
        1,
        '2025-11-15 14:00:00+00'
    ),
    (
        15,
        8,
        '2025-11-16 15:00:00+00'
    ),
    (
        16,
        17,
        '2025-11-17 16:00:00+00'
    ),
    (
        17,
        13,
        '2025-11-18 17:00:00+00'
    ),
    (
        18,
        27,
        '2025-11-19 18:00:00+00'
    ),
    (
        19,
        9,
        '2025-11-20 19:00:00+00'
    ),
    (
        20,
        21,
        '2025-11-21 10:00:00+00'
    ),
    (
        21,
        20,
        '2025-11-22 11:00:00+00'
    ),
    (
        22,
        22,
        '2025-11-23 12:00:00+00'
    ),
    (
        23,
        19,
        '2025-11-24 13:00:00+00'
    ),
    (
        24,
        6,
        '2025-11-25 14:00:00+00'
    ),
    (
        25,
        28,
        '2025-11-26 15:00:00+00'
    ),
    (
        26,
        1,
        '2025-11-27 16:00:00+00'
    ),
    (
        27,
        8,
        '2025-11-28 17:00:00+00'
    ),
    (
        28,
        1,
        '2025-11-29 18:00:00+00'
    ),
    (
        29,
        9,
        '2025-11-30 19:00:00+00'
    ),
    (
        30,
        4,
        '2025-12-01 10:00:00+00'
    ),
    (
        31,
        12,
        '2025-12-02 11:00:00+00'
    ),
    (
        32,
        18,
        '2025-12-03 12:00:00+00'
    ),
    (
        33,
        8,
        '2025-12-04 13:00:00+00'
    ),
    (
        34,
        10,
        '2025-12-05 14:00:00+00'
    ),
    (
        35,
        16,
        '2025-12-06 15:00:00+00'
    ),
    (
        1,
        11,
        '2025-10-21 16:45:00+00'
    ),
    (
        1,
        14,
        '2025-08-22 11:20:00+00'
    ),
    (
        2,
        19,
        '2025-10-19 14:30:00+00'
    ),
    (
        3,
        6,
        '2025-09-23 09:15:00+00'
    ),
    (
        4,
        1,
        '2025-09-26 13:40:00+00'
    ),
    (
        5,
        7,
        '2025-11-07 10:00:00+00'
    ),
    (
        6,
        10,
        '2025-11-08 11:00:00+00'
    ),
    (
        7,
        13,
        '2025-11-09 12:00:00+00'
    ),
    (
        8,
        14,
        '2025-11-10 13:00:00+00'
    ),
    (
        9,
        16,
        '2025-11-11 14:00:00+00'
    ),
    (
        10,
        4,
        '2025-11-12 15:00:00+00'
    ),
    (
        11,
        15,
        '2025-11-13 16:00:00+00'
    ),
    (
        12,
        7,
        '2025-11-14 17:00:00+00'
    ),
    (
        13,
        8,
        '2025-11-15 18:00:00+00'
    ),
    (
        14,
        9,
        '2025-11-16 19:00:00+00'
    ),
    (
        15,
        12,
        '2025-11-17 10:00:00+00'
    ),
    (
        16,
        22,
        '2025-11-18 11:00:00+00'
    ),
    (
        17,
        18,
        '2025-11-19 12:00:00+00'
    ),
    (
        18,
        14,
        '2025-11-20 13:00:00+00'
    ),
    (
        19,
        1,
        '2025-11-21 14:00:00+00'
    ),
    (
        20,
        8,
        '2025-11-22 15:00:00+00'
    ),
    (
        21,
        17,
        '2025-11-23 16:00:00+00'
    ),
    (
        22,
        13,
        '2025-11-24 17:00:00+00'
    ),
    (
        23,
        27,
        '2025-11-25 18:00:00+00'
    ),
    (
        24,
        9,
        '2025-11-26 19:00:00+00'
    ),
    (
        25,
        21,
        '2025-11-27 10:00:00+00'
    ),
    (
        26,
        20,
        '2025-11-28 11:00:00+00'
    ),
    (
        27,
        22,
        '2025-11-29 12:00:00+00'
    ),
    (
        28,
        19,
        '2025-11-30 13:00:00+00'
    ),
    (
        29,
        6,
        '2025-12-01 14:00:00+00'
    ),
    (
        30,
        28,
        '2025-12-02 15:00:00+00'
    );

-- 10. REPORTS
INSERT INTO
    report (
        comment,
        "timestamp",
        idOffer,
        id,
        idAdmin
    )
VALUES (
        'Excellent selection process and transparent communication',
        '2024-01-28 12:00:00+00',
        1,
        1,
        1
    ),
    (
        'Company with good culture and growth opportunities',
        '2024-01-26 15:30:00+00',
        3,
        3,
        1
    ),
    (
        'Competitive salary and interesting benefits',
        '2024-01-29 10:15:00+00',
        2,
        2,
        2
    );

-- Reset Report Sequence
SELECT setval (
        pg_get_serial_sequence ('report', 'idreport'), (
            SELECT MAX(idreport)
            FROM report
        )
    );

-- 11. NOTIFICATIONS
INSERT INTO
    notification (
        content,
        "timestamp",
        isRead,
        id
    )
VALUES (
        'Your application for Full-Stack Developer has been received',
        '2024-01-22 10:31:00+00',
        TRUE,
        1
    ),
    (
        'You have a new message from SONAE',
        '2024-01-22 14:16:00+00',
        TRUE,
        1
    ),
    (
        'Your interview has been scheduled for February 5th',
        '2024-01-25 09:00:00+00',
        FALSE,
        1
    ),
    (
        'New job matching your profile: DevOps Engineer',
        '2024-01-23 08:30:00+00',
        FALSE,
        3
    ),
    (
        'Your application is under review by the recruitment team',
        '2024-01-19 11:45:00+00',
        TRUE,
        2
    ),
    (
        'Your application for Senior Backend Engineer (Go) has been received.',
        '2024-02-01 11:01:00+00',
        TRUE,
        6
    ),
    (
        'You have a new message from Critical TechWorks.',
        '2024-02-01 11:31:00+00',
        TRUE,
        6
    ),
    (
        'Your application for Lead UX/UI Designer has been received.',
        '2024-02-01 12:01:00+00',
        FALSE,
        7
    ),
    (
        'You have a new message from WebSummit.',
        '2024-02-03 10:01:00+00',
        TRUE,
        9
    ),
    (
        'Your application for Digital Marketing Manager has been updated to: Accepted',
        '2024-02-03 09:59:00+00',
        TRUE,
        9
    ),
    (
        'Your application for Low-Code Developer has been updated to: Rejected',
        '2024-02-04 09:00:00+00',
        TRUE,
        1
    ),
    (
        'You have a new message from Outsystems.',
        '2024-02-04 11:01:00+00',
        FALSE,
        1
    ),
    (
        'Your application for Junior Frontend Developer has been updated to: Accepted',
        '2024-02-06 09:59:00+00',
        TRUE,
        3
    ),
    (
        'You have a new message from Farfetch.',
        '2024-02-06 10:01:00+00',
        FALSE,
        3
    ),
    (
        'A job offer you favorited is expiring soon: React Frontend Developer',
        '2026-04-07 18:00:00+00',
        FALSE,
        1
    ),
    (
        'Your application for Senior Java Developer has been received.',
        '2024-02-07 10:01:00+00',
        TRUE,
        16
    ),
    (
        'You have a new message from Pipedrive.',
        '2024-02-07 10:31:00+00',
        TRUE,
        16
    ),
    (
        'Your application for Mobile Developer (React Native) has been updated to: Accepted',
        '2024-02-07 11:01:00+00',
        TRUE,
        12
    ),
    (
        'You have an interview scheduled for Mobile Developer (React Native).',
        '2024-02-07 11:31:00+00',
        TRUE,
        12
    ),
    (
        'Your application for Machine Learning Engineer has been received.',
        '2024-02-08 09:01:00+00',
        TRUE,
        2
    ),
    (
        'You have a new message from Feedzai.',
        '2024-02-08 09:31:00+00',
        TRUE,
        2
    ),
    (
        'Your application for SRE position has been received.',
        '2024-02-08 14:01:00+00',
        FALSE,
        8
    ),
    (
        'You have a new message from DataDog.',
        '2024-02-08 14:31:00+00',
        FALSE,
        8
    ),
    (
        'Your application for Network Security Engineer has been received.',
        '2024-02-09 10:01:00+00',
        FALSE,
        5
    ),
    (
        'You have a new message from Cloudflare.',
        '2024-02-09 10:31:00+00',
        FALSE,
        5
    ),
    (
        'Your application for Product Manager has been received.',
        '2024-02-09 11:01:00+00',
        TRUE,
        11
    ),
    (
        'You have a new message from Pipedrive.',
        '2024-02-09 11:31:00+00',
        TRUE,
        11
    ),
    (
        'Your application for Senior QA Automation (Cypress) has been updated to: Accepted',
        '2024-02-10 09:01:00+00',
        TRUE,
        10
    ),
    (
        'You have an interview scheduled for Senior QA Automation (Cypress).',
        '2024-02-10 09:31:00+00',
        TRUE,
        10
    ),
    (
        'Your application for Senior Data Scientist has been received.',
        '2024-02-10 13:01:00+00',
        FALSE,
        2
    ),
    (
        'You have a new message from Feedzai.',
        '2024-02-10 13:31:00+00',
        FALSE,
        2
    ),
    (
        'Your application for Product Designer has been received.',
        '2024-02-11 15:01:00+00',
        FALSE,
        7
    ),
    (
        'You have a new message from DataDog.',
        '2024-02-11 15:31:00+00',
        FALSE,
        7
    ),
    (
        'Your application for Full-stack Engineer (Rust) has been received.',
        '2024-02-11 18:01:00+00',
        FALSE,
        6
    ),
    (
        'You have a new message from Cloudflare.',
        '2024-02-11 18:31:00+00',
        FALSE,
        6
    ),
    (
        'Your application for Elixir Developer has been received.',
        '2024-02-12 10:01:00+00',
        FALSE,
        18
    ),
    (
        'You have a new message from Blip.',
        '2024-02-12 10:31:00+00',
        FALSE,
        18
    ),
    (
        'Your application for Tech Recruiter has been received.',
        '2024-02-12 11:01:00+00',
        FALSE,
        25
    ),
    (
        'You have a new message from Talkdesk.',
        '2024-02-12 11:31:00+00',
        FALSE,
        25
    ),
    (
        'Your application for Events Coordinator has been received.',
        '2024-02-12 14:01:00+00',
        TRUE,
        9
    ),
    (
        'You have a new message from WebSummit.',
        '2024-02-12 14:31:00+00',
        TRUE,
        9
    ),
    (
        'Your application for Solution Architect (Outsystems) has been received.',
        '2024-02-13 10:01:00+00',
        FALSE,
        1
    ),
    (
        'You have a new message from Outsystems.',
        '2024-02-13 10:31:00+00',
        FALSE,
        1
    ),
    (
        'Your application for Junior Frontend Developer has been received.',
        '2024-02-13 11:01:00+00',
        FALSE,
        13
    ),
    (
        'You have a new message from Farfetch.',
        '2024-02-13 11:31:00+00',
        FALSE,
        13
    ),
    (
        'Your application for Junior Data Scientist has been received.',
        '2024-02-14 09:01:00+00',
        FALSE,
        23
    ),
    (
        'You have a new message from Feedzai.',
        '2024-02-14 09:31:00+00',
        FALSE,
        23
    ),
    (
        'Your application for Senior Frontend (Angular) has been received.',
        '2024-02-14 10:01:00+00',
        FALSE,
        24
    ),
    (
        'You have a new message from Farfetch.',
        '2024-02-14 10:31:00+00',
        FALSE,
        24
    ),
    (
        'Your application for UX Researcher has been received.',
        '2024-02-15 11:01:00+00',
        FALSE,
        27
    ),
    (
        'You have a new message from Blip.',
        '2024-02-15 11:31:00+00',
        FALSE,
        27
    ),
    (
        'Your application for Junior Backend (Node.js) has been received.',
        '2024-02-15 14:01:00+00',
        FALSE,
        28
    ),
    (
        'You have a new message from SONAE.',
        '2024-02-15 14:31:00+00',
        FALSE,
        28
    ),
    (
        'Your application for Content Writer & SEO has been received.',
        '2024-02-16 10:01:00+00',
        FALSE,
        29
    ),
    (
        'You have a new message from WebSummit.',
        '2024-02-16 10:31:00+00',
        FALSE,
        29
    ),
    (
        'Your application for Database Administrator has been received.',
        '2024-02-16 11:01:00+00',
        FALSE,
        30
    ),
    (
        'You have a new message from EDP Portugal.',
        '2024-02-16 11:31:00+00',
        FALSE,
        30
    ),
    (
        'Your application for QA Manual Tester has been received.',
        '2024-02-17 10:01:00+00',
        FALSE,
        31
    ),
    (
        'You have a new message from SONAE.',
        '2024-02-17 10:31:00+00',
        FALSE,
        31
    ),
    (
        'Your application for Mobile Developer (React Native) has been received.',
        '2024-02-17 12:01:00+00',
        FALSE,
        32
    ),
    (
        'You have a new message from Mindera.',
        '2024-02-17 12:31:00+00',
        FALSE,
        32
    ),
    (
        'Your application for UI Designer has been received.',
        '2024-02-18 10:01:00+00',
        FALSE,
        33
    ),
    (
        'You have a new message from Blip.',
        '2024-02-18 10:31:00+00',
        FALSE,
        33
    ),
    (
        'Your application for Senior Full-stack (Ruby on Rails) has been received.',
        '2024-02-18 11:01:00+00',
        FALSE,
        34
    ),
    (
        'You have a new message from Talkdesk.',
        '2024-02-18 11:31:00+00',
        FALSE,
        34
    ),
    (
        'You have a new message from EDP Portugal.',
        '2024-01-25 10:31:00+00',
        FALSE,
        5
    ),
    (
        'Your interview for Systems Engineer has been rescheduled.',
        '2024-01-25 10:32:00+00',
        FALSE,
        5
    ),
    (
        'Your application for Senior Backend Engineer (Go) has been withdrawn.',
        '2024-02-02 10:01:00+00',
        TRUE,
        6
    ),
    (
        'You have a new message from Critical TechWorks.',
        '2024-02-02 10:06:00+00',
        TRUE,
        6
    ),
    (
        'You have a new message from DataDog.',
        '2024-02-09 09:16:00+00',
        FALSE,
        8
    ),
    (
        'You have a new message from Blip.',
        '2024-02-13 09:01:00+00',
        FALSE,
        18
    ),
    (
        'You have a new message from EDP Portugal.',
        '2024-02-10 10:31:00+00',
        FALSE,
        2
    ),
    (
        'Your interview for Junior Frontend Developer has been cancelled.',
        '2024-02-08 10:06:00+00',
        TRUE,
        3
    ),
    (
        'You have a new message from Farfetch.',
        '2024-02-08 10:07:00+00',
        TRUE,
        3
    ),
    (
        'You have a new message from Cloudflare.',
        '2024-02-12 10:16:00+00',
        FALSE,
        6
    ),
    (
        'You have a new message from Talkdesk.',
        '2024-02-15 10:31:00+00',
        FALSE,
        25
    ),
    (
        'You have a new message from SONAE.',
        '2024-02-18 09:01:00+00',
        FALSE,
        31
    ),
    (
        'Welcome to JobLens, João Silva!',
        '2024-01-10 10:00:00+00',
        TRUE,
        1
    ),
    (
        'Welcome to JobLens, Maria Santos!',
        '2024-01-10 10:00:00+00',
        TRUE,
        2
    ),
    (
        'Welcome to JobLens, Pedro Costa!',
        '2024-01-10 10:00:00+00',
        TRUE,
        3
    ),
    (
        'Welcome to JobLens, Ana Oliveira!',
        '2024-01-10 10:00:00+00',
        TRUE,
        4
    ),
    (
        'Welcome to JobLens, Carlos Fernandes!',
        '2024-01-10 10:00:00+00',
        TRUE,
        5
    ),
    (
        'Welcome to JobLens, Rui Almeida!',
        '2024-01-11 10:00:00+00',
        TRUE,
        6
    ),
    (
        'Welcome to JobLens, Sofia Pereira!',
        '2024-01-11 10:00:00+00',
        TRUE,
        7
    ),
    (
        'Welcome to JobLens, Bruno Martins!',
        '2024-01-11 10:00:00+00',
        TRUE,
        8
    ),
    (
        'Welcome to JobLens, Catarina Lopes!',
        '2024-01-11 10:00:00+00',
        TRUE,
        9
    ),
    (
        'Welcome to JobLens, Diogo Gonçalves!',
        '2024-01-11 10:00:00+00',
        TRUE,
        10
    ),
    (
        'Welcome to JobLens, Inês Sousa!',
        '2024-01-12 10:00:00+00',
        TRUE,
        11
    ),
    (
        'Welcome to JobLens, Miguel Ferreira!',
        '2024-01-12 10:00:00+00',
        TRUE,
        12
    ),
    (
        'Welcome to JobLens, Lara Pinto!',
        '2024-01-12 10:00:00+00',
        TRUE,
        13
    ),
    (
        'Welcome to JobLens, Tiago Ramos!',
        '2024-01-12 10:00:00+00',
        TRUE,
        14
    ),
    (
        'Welcome to JobLens, Beatriz Lima!',
        '2024-01-12 10:00:00+00',
        TRUE,
        15
    ),
    (
        'A new report has been filed about your account.',
        '2024-01-28 12:01:00+00',
        FALSE,
        1
    ),
    (
        'A new report has been filed about your account.',
        '2024-01-26 15:31:00+00',
        FALSE,
        3
    ),
    (
        'A new report has been filed about your account.',
        '2024-01-29 10:16:00+00',
        FALSE,
        2
    ),
    (
        'Your application for Data Scientist has been updated to: Rejected',
        '2024-01-19 10:00:00+00',
        TRUE,
        2
    ),
    (
        'Your application for Systems Engineer has been updated to: Accepted',
        '2024-01-21 10:00:00+00',
        TRUE,
        5
    ),
    (
        'New job matching your profile: Senior Java Developer',
        '2024-02-06 18:00:00+00',
        FALSE,
        16
    ),
    (
        'New job matching your profile: Machine Learning Engineer',
        '2024-02-07 18:00:00+00',
        FALSE,
        2
    ),
    (
        'New job matching your profile: SRE',
        '2024-02-07 18:00:00+00',
        FALSE,
        8
    );

-- Reset Notification Sequence
SELECT setval (
        pg_get_serial_sequence (
            'notification', 'idnotification'
        ), (
            SELECT MAX(idnotification)
            FROM notification
        )
    );