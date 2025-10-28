--- ==========================================
-- Anonymize User Data on Deletion
-- ==========================================

CREATE OR REPLACE FUNCTION anonymize_user()
RETURNS TRIGGER AS $$
BEGIN
    -- Replace personal info with filler data
    UPDATE users
    SET
        name = 'Deleted User',
        email = CONCAT('deleted+', OLD.id, '@example.com'),
        phoneNumber = '000000000',
        profilePicturePath = '/profiles/deleted.png'
    WHERE id = OLD.id;

    -- Job seeker-specific info
    UPDATE job_seeker
    SET
        aboutMe = 'This user has been deleted.',
        personalLinks = ARRAY[]::text[],
        resume = '/cv/deleted_cv.pdf'
    WHERE idJobSeeker = OLD.id;

    -- Employer-specific info
    UPDATE employer
    SET
        aboutUs = 'This account has been deleted.',
        team = NULL
    WHERE idEmployer = OLD.id;

    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_anonymize_user
BEFORE DELETE ON users
FOR EACH ROW
EXECUTE FUNCTION anonymize_user();


--- ==========================================
-- New Application Notification
-- ==========================================

CREATE OR REPLACE FUNCTION notify_employer_new_application()
RETURNS TRIGGER AS $$
DECLARE
    employer_id INT;
BEGIN
    -- Get the employer of the job offer
    SELECT idEmployer INTO employer_id
    FROM job_offer
    WHERE idOffer = NEW.idOffer;

    -- Insert notification for employer
    INSERT INTO notification(content, id)
    VALUES (
        'You have received a new application for ' || NEW.title,
        employer_id
    );

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER new_application_notify_employer
AFTER INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION notify_employer_new_application();


--- ==========================================
-- Application Status Change Notification
-- ==========================================

CREATE OR REPLACE FUNCTION notify_job_seeker_status_change()
RETURNS TRIGGER AS $$
BEGIN
    -- Insert notification for the job seeker
    INSERT INTO notification(content, id)
    VALUES (
        'Your application status has been updated to ' || NEW.status,
        NEW.idJobSeeker
    );

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER application_status_change_notify
AFTER UPDATE OF status ON application
FOR EACH ROW
EXECUTE FUNCTION notify_job_seeker_status_change();


--- ==========================================
-- New Message Notification
-- ==========================================

CREATE OR REPLACE FUNCTION notify_new_message()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idJobSeeker IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES ('You have a new message', NEW.idJobSeeker);
    END IF;
    IF NEW.idEmployer IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES ('You have a new message', NEW.idEmployer);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER new_message_notify
AFTER INSERT ON message
FOR EACH ROW
EXECUTE FUNCTION notify_new_message();


--- ==========================================
-- Job Offer Expiry Check
-- ==========================================

CREATE OR REPLACE FUNCTION check_job_offer_expiry()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.endDate < CURRENT_DATE THEN
        -- Optional: mark as inactive with a boolean column
        RAISE NOTICE 'Job Offer % has expired', NEW.idOffer;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER job_offer_expiry_check
AFTER UPDATE ON job_offer
FOR EACH ROW
EXECUTE FUNCTION check_job_offer_expiry();


-- ==========================================
-- Notify Job Seeker when a favorited job offer is deleted or expired
-- ==========================================

CREATE OR REPLACE FUNCTION notify_job_seeker_fav_offer_deleted()
RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notification(content, id)
    SELECT 'A job offer in your favorites has been removed or expired: ' || OLD.title, f.idJobSeeker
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

-- Trigger for UPDATE when endDate passes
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
-- Cleanup Favorites on Job Offer Deletion
-- ==========================================

CREATE OR REPLACE FUNCTION cleanup_favorites_on_offer_delete()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM favorite WHERE idOffer = OLD.idOffer;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_cleanup_favorites_on_offer_delete
AFTER DELETE ON job_offer
FOR EACH ROW
EXECUTE FUNCTION cleanup_favorites_on_offer_delete();

-- TODO: Check This is needed?
--- ==========================================
-- Cleanup Scheduled Interviews on Application Deletion
-- ==========================================

CREATE OR REPLACE FUNCTION cleanup_interviews_on_application_delete()
RETURNS TRIGGER AS $$
BEGIN
    DELETE FROM scheduled_interview WHERE idApplication = OLD.idApplication;
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_cleanup_interviews_on_application_delete
AFTER DELETE ON application
FOR EACH ROW
EXECUTE FUNCTION cleanup_interviews_on_application_delete();


--- ==========================================
-- Notify User on New Review 
-- ==========================================

CREATE OR REPLACE FUNCTION notify_user_review()
RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO notification(content, id)
    VALUES ('You received a new review from admin: ' || NEW.comment, NEW.id);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_user_review
AFTER INSERT ON review
FOR EACH ROW
EXECUTE FUNCTION notify_user_review();


--- ==========================================
-- Notify User on Account Blocked
-- ==========================================

CREATE OR REPLACE FUNCTION notify_user_blocked()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.isBlocked = TRUE AND OLD.isBlocked = FALSE THEN
        INSERT INTO notification(content, id)
        VALUES ('Your account has been blocked by admin.', NEW.id);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_notify_user_blocked
AFTER UPDATE OF isBlocked ON users
FOR EACH ROW
EXECUTE FUNCTION notify_user_blocked();


--- ==========================================
-- Notify on Message Received
-- ==========================================

CREATE OR REPLACE FUNCTION notify_message_received()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.idJobSeeker IS NOT NULL THEN
        INSERT INTO notification(content, id)
        VALUES ('You received a new message from employer.', NEW.idJobSeeker);
    END IF;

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
EXECUTE FUNCTION notify_message_received();


--- ==========================================
-- Notify Employer on Job Offer Expiring Soon
-- ==========================================

CREATE OR REPLACE FUNCTION notify_employer_offer_expiring()
RETURNS TRIGGER AS $$
BEGIN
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


--- ==========================================
-- Reject Applications on Job Offer Expiry
-- ==========================================

CREATE OR REPLACE FUNCTION reject_applications_on_offer_expiry()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.endDate <= NOW() THEN
        UPDATE application
        SET status = 'Rejected'
        WHERE idOffer = NEW.idOffer
          AND status = 'Sent';

        INSERT INTO notification(content, id)
        SELECT 'Your application for "' || NEW.title || '" has been closed as the job offer expired.', a.idJobSeeker
        FROM application a
        WHERE a.idOffer = NEW.idOffer;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_reject_applications_on_expiry
AFTER UPDATE OF endDate ON job_offer
FOR EACH ROW
EXECUTE FUNCTION reject_applications_on_offer_expiry();


--- ==========================================
-- Prevent Duplicate Applications
-- ==========================================

CREATE OR REPLACE FUNCTION prevent_duplicate_application()
RETURNS TRIGGER AS $$
BEGIN
    IF EXISTS (
        SELECT 1
        FROM application
        WHERE idOffer = NEW.idOffer
          AND idJobSeeker = NEW.idJobSeeker
    ) THEN
        -- Notify job seeker that they already applied
        INSERT INTO notification(content, id)
        VALUES ('You have already applied to this job offer: ' || NEW.idOffer, NEW.idJobSeeker);

        -- Prevent insertion
        RAISE EXCEPTION 'Duplicate application is not allowed for this job offer.';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;


CREATE TRIGGER trg_prevent_duplicate_application
BEFORE INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION prevent_duplicate_application();


--- ==========================================
-- Automatically Update Active Job Offer Count
-- ==========================================

CREATE OR REPLACE FUNCTION update_employer_offer_count()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE employer
    SET activeJobOffers = (
        SELECT COUNT(*) 
        FROM job_offer
        WHERE idEmployer = COALESCE(NEW.idEmployer, OLD.idEmployer)
          AND endDate > NOW()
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
AFTER UPDATE OF endDate ON job_offer
FOR EACH ROW
EXECUTE FUNCTION update_employer_offer_count();


-- TODO: Check if this is correct
-- ==========================================
-- Auto-Block User After 3 Admin Reviews
-- ==========================================

CREATE OR REPLACE FUNCTION auto_block_user_after_three_reviews()
RETURNS TRIGGER AS $$
DECLARE
    review_count INT;
BEGIN
    -- Count how many admin reviews this user has
    SELECT COUNT(*) INTO review_count
    FROM review
    WHERE id = NEW.id;

    -- If user reaches 3 or more admin reviews, block them
    IF review_count >= 3 AND (
        SELECT isBlocked FROM users WHERE id = NEW.id
    ) = FALSE THEN

        UPDATE users
        SET isBlocked = TRUE
        WHERE id = NEW.id;

        INSERT INTO notification(content, id)
        VALUES (
            'Your account has been blocked after receiving 3 admin reviews.',
            NEW.id
        );
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_auto_block_user_after_three_reviews
AFTER INSERT ON review
FOR EACH ROW
EXECUTE FUNCTION auto_block_user_after_three_reviews();

