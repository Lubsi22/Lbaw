<?php

namespace App\Models;

use PDO;
use PDOException;
use Illuminate\Support\Facades\DB;

class Admin {
    private $db;
    private $schemaPrefix = '';
    private $adminTable = 'admin';

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
        // Detect which schema contains the `admin` table so queries work
        // even if the DB schema has changed. If detection fails, we keep
        // an empty prefix and rely on the current search_path.
        try {
            // Prefer explicit env override (e.g. DB_SCHEMA) when provided
            $envSchema = getenv('DB_SCHEMA');
            $candidates = ['admin', 'admins', 'administrator'];

            if ($envSchema) {
                // check if admin table exists in this schema
                foreach ($candidates as $cand) {
                    $stmt = $this->db->prepare("SELECT 1 FROM information_schema.tables WHERE table_schema = :schema AND table_name = :tbl LIMIT 1");
                    $stmt->execute([':schema' => $envSchema, ':tbl' => $cand]);
                    if ($stmt->fetchColumn()) {
                        $this->schemaPrefix = $envSchema . '.';
                        $this->adminTable = $cand;
                        break;
                    }
                }
            }

            // If not found yet, search for any candidate across schemas
            if ($this->adminTable === 'admin' && $this->schemaPrefix === '') {
                $stmt = $this->db->prepare("SELECT table_schema, table_name FROM information_schema.tables WHERE table_name = :tbl LIMIT 1");
                foreach ($candidates as $cand) {
                    $stmt->execute([':tbl' => $cand]);
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($row) {
                        $this->schemaPrefix = $row['table_schema'] . '.';
                        $this->adminTable = $row['table_name'];
                        break;
                    }
                }
            }

            // As a final fallback, try to inspect search_path and check each schema listed
            if ($this->schemaPrefix === '' && function_exists('pg_connection_status')) {
                try {
                    $sp = $this->db->query("SHOW search_path")->fetchColumn();
                    if ($sp) {
                        // split by comma, remove "$user" and public etc
                        $parts = array_map(function ($p) {
                            return trim(str_replace('"$user"', '', $p), " \t\n\r\0\x0B\"");
                        }, explode(',', $sp));
                        foreach ($parts as $schema) {
                            foreach ($candidates as $cand) {
                                $check = $this->db->prepare("SELECT 1 FROM information_schema.tables WHERE table_schema = :schema AND table_name = :tbl LIMIT 1");
                                $check->execute([':schema' => $schema, ':tbl' => $cand]);
                                if ($check->fetchColumn()) {
                                    $this->schemaPrefix = $schema . '.';
                                    $this->adminTable = $cand;
                                    break 2;
                                }
                            }
                        }
                    }
                } catch (PDOException $e) {
                    // ignore and continue with empty prefix
                }
            }
        } catch (PDOException $e) {
            // keep empty prefix
            $this->schemaPrefix = '';
        }
    }

    public function checkLogin($identifier, $password) {
        // Allow login via username OR email
        $query = "SELECT * FROM " . $this->schemaPrefix . $this->adminTable . " WHERE username = :id OR email = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $identifier]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            // Remove password from array before returning for security
            unset($admin['password']);
            return $admin;
        }

        return false;
    }

    /**
     * Create a new admin (needed for seeding the database initially)
     */
    public function create($username, $email, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->schemaPrefix . $this->adminTable . " (username, email, password) 
              VALUES (:username, :email, :pass) RETURNING idAdmin";
        $stmt = $this->db->prepare($query);

        try {
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':pass' => $hash
            ]);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ? ($res['idadmin'] ?? $res['idAdmin'] ?? null) : false;
        } catch (PDOException $e) {
            return false;
        }
    }


    public function getById($id) {
        $query = "SELECT idAdmin, username, email FROM " . $this->schemaPrefix . "admin WHERE idAdmin = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Fetch all reports
     * this is for the Admin to view the history/details
     */
    public function getAllReports() {
        $query = "SELECT 
                                        r.idreport, 
                                        r.comment, 
                                        r.title,
                                        r.timestamp, 
                                        r.idoffer,
                                        u.username as user_involved, 
                                        j.title as job_title,
                                        e.idemployer
                                    FROM " . $this->schemaPrefix . "report r
                                    JOIN " . $this->schemaPrefix . "users u ON r.id = u.id
                                    LEFT JOIN " . $this->schemaPrefix . "job_offer j ON r.idoffer = j.idoffer
                                    LEFT JOIN " . $this->schemaPrefix . "employer e ON j.idemployer = e.idemployer
                                    ORDER BY r.timestamp DESC";

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mark a report as handled by an Admin (assigning idAdmin to the report)
     */
    public function claimReport($reportId, $adminId) {
        $query = "UPDATE " . $this->schemaPrefix . "report SET idAdmin = :aid WHERE idReport = :rid";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':aid' => $adminId, ':rid' => $reportId]);
    }

    /**
     * Delete a Job Offer (Moderation action)
     */
    public function deleteJobOffer($offerId) {
        $queryFavs = "DELETE FROM " . $this->schemaPrefix . "favorite WHERE idOffer = :id"; 
        $stmtFavorites = $this->db->prepare($queryFavs);
        $stmtFavorites->execute([':id' => $offerId]);

        $queryReports = "DELETE FROM " . $this->schemaPrefix . "report WHERE idOffer = :id";
        $stmtReports = $this->db->prepare($queryReports);
        $stmtReports->execute([':id' => $offerId]);

        $query = "DELETE FROM " . $this->schemaPrefix . "job_offer WHERE idOffer = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $offerId]);
    }

    /**
     * Block a user manually
     */
    public function blockUser($userId) {
        $query = "UPDATE " . $this->schemaPrefix . "users SET userstatus = 'Blocked' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Unblock a user
     * Sets status back to 'Active'
     */
    public function activateUser($userId) {
        $query = "UPDATE " . $this->schemaPrefix . "users SET userstatus = 'Active' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Delete a User
     */
    public function deleteUser($userId) {
        $query = "DELETE FROM " . $this->schemaPrefix . "users WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Approve a Job Posting
     */
    public function approveJobPosting($jobOfferId) {
        $query = "UPDATE " . $this->schemaPrefix . "job_offer SET jobofferstatus = 'Approved', isActive = true WHERE idOffer = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $jobOfferId]);
    }

    /**
     * Reject a Job Posting
     */
    public function rejectJobPosting($jobOfferId) {
        $query = "UPDATE " . $this->schemaPrefix . "job_offer SET jobofferstatus = 'Rejected' WHERE idOffer = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $jobOfferId]);
    }

    /**
     * Stats for the Admin Dashboard
     */
    public function getDashboardStats() {
        // Be defensive: use explicit schema and lowercase column names.
        try {
            $totalUsers = (int) $this->db->query("SELECT COUNT(*) FROM " . $this->schemaPrefix . "users WHERE userstatus = 'Active'")->fetchColumn();
        } catch (PDOException $e) {
            try {
                $totalUsers = (int) $this->db->query("SELECT COUNT(*) FROM " . $this->schemaPrefix . "users")->fetchColumn();
            } catch (PDOException $e) {
                $totalUsers = 0;
            }
        }

        try {
            $sql = "SELECT 
                        COUNT(*) FILTER (WHERE isactive = TRUE) as active,
                        COUNT(*) FILTER (WHERE jobofferstatus = 'Pending') as pending,
                        COUNT(*) FILTER (WHERE jobofferstatus = 'Rejected') as rejected,
                        COUNT(*) FILTER (WHERE jobofferstatus = 'Closed') as closed
                    FROM " . $this->schemaPrefix . "job_offer";
                    
            $stats = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
            
            $activeOffers = (int) $stats['active'];
            $pendingOffers = (int) $stats['pending'];
            $rejectedOffers = (int) $stats['rejected'];
            $closedOffers = (int) $stats['closed'];

        } catch (PDOException $e) {
            $activeOffers = 0;
            $pendingOffers = 0;
            $rejectedOffers = 0;
            $closedOffers = 0;
        }

        try {
            $pendingReports = (int) $this->db->query("SELECT COUNT(*) FROM " . $this->schemaPrefix . "report WHERE idadmin IS NULL")->fetchColumn();
        } catch (PDOException $e) {
            $pendingReports = 0;
        }

        try {
            $pendingAppeals = (int) $this->db
                ->query("SELECT COUNT(*) FROM {$this->schemaPrefix}appeal_unblock WHERE status = 'pending'")
                ->fetchColumn();
        } catch (PDOException $e) {
            $pendingAppeals = 0;
        }

        return [
            'total_users' => $totalUsers,
            'active_offers' => $activeOffers,
            'pending_reports' => $pendingReports,
            'pending_offers' => $pendingOffers,
            'rejected_offers' => $rejectedOffers,
            'closed_offers' => $closedOffers,
            'pending_appeals' => $pendingAppeals,
        ];
    }

    public static function usernameExists($username) {
        return DB::table('lbaw2524.admin')
            -> where('username', $username)
            -> exists();
    }

    public function getAllAdminEmails(): array
    {
        try {
            $query = "SELECT email FROM {$this->schemaPrefix}{$this->adminTable}";
            $stmt = $this->db->query($query);

            return array_column(
                $stmt->fetchAll(PDO::FETCH_ASSOC),
                'email'
            );
        } catch (PDOException $e) {
            return [];
        }
    }


}
