---------- Views ----------

-- ==========================================
-- VIEW: Active Job Offers
-- ==========================================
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

-- ==========================================
-- Anonymize User Data on Deletion (Soft Delete)
-- ==========================================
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


-- ==========================================
-- Notify Employer of New Application
-- ==========================================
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


-- ==========================================
-- Notify Job Seeker on Application Status Change
-- ==========================================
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


-- ==========================================
-- Notify User on New Message 
-- ==========================================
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


-- ==========================================
-- Notify Job Seeker when a favorited job offer is deleted
-- ==========================================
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


-- ==========================================
-- Notify Job Seeker when a favorited job offer expires
-- ==========================================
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

-- ==========================================
-- Toggle Favorite Job Offer
-- ==========================================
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


-- ==========================================
-- Notify User on Report, Warn and Auto-Block
-- ==========================================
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


-- ==========================================
-- Notify User When Account is Blocked
-- ==========================================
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


-- ==========================================
-- Notify Employer on Job Offer Expiring Soon
-- ==========================================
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


-- ==========================================
-- Reject Applications on Job Offer Expiry 
-- ==========================================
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


-- ==========================================
-- Prevent Duplicate Applications & Self-Applications
-- ==========================================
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


-- ==========================================
-- Update Active Job Offer Count 
-- ==========================================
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