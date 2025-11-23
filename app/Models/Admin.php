<?php

namespace App\Models;

use PDO;
use PDOException;

class Admin {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    public function checkLogin($identifier, $password) {
        // Allow login via username OR email
        $query = "SELECT * FROM lbaw2524.admin WHERE username = :id OR email = :id";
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

        $query = "INSERT INTO admin (username, email, password) 
                  VALUES (:username, :email, :pass) RETURNING idAdmin";
        $stmt = $this->db->prepare($query);

        try {
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':pass' => $hash
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC)['idadmin'];
        } catch (PDOException $e) {
            return false;
        }
    }


    public function getById($id) {
        $query = "SELECT idAdmin, username, email FROM admin WHERE idAdmin = :id";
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
                    r.idReport, 
                    r.comment, 
                    r.timestamp, 
                    r.idOffer,
                    u.username as user_involved, 
                    j.title as job_title,
                    e.idEmployer
                  FROM report r
                  JOIN users u ON r.id = u.id
                  LEFT JOIN job_offer j ON r.idOffer = j.idOffer
                  LEFT JOIN employer e ON j.idEmployer = e.idEmployer
                  ORDER BY r.timestamp DESC";

        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Mark a report as handled by an Admin (assigning idAdmin to the report)
     */
    public function claimReport($reportId, $adminId) {
        $query = "UPDATE report SET idAdmin = :aid WHERE idReport = :rid";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':aid' => $adminId, ':rid' => $reportId]);
    }

    /**
     * Delete a Job Offer (Moderation action)
     */
    public function deleteJobOffer($offerId) {
        $query = "DELETE FROM job_offer WHERE idOffer = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $offerId]);
    }

    /**
     * Block a user manually
     */
    public function blockUser($userId) {
        $query = "UPDATE users SET userStatus = 'Blocked' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Unblock a user
     * Sets status back to 'Active'
     */
    public function activateUser($userId) {
        $query = "UPDATE users SET userStatus = 'Active' WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Delete a User
     */
    public function deleteUser($userId) {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Stats for the Admin Dashboard
     */
    public function getDashboardStats() {
        // Be defensive: some tables/columns may not exist in every deployment.
        try {
            $totalUsers = (int) $this->db->query("SELECT COUNT(*) FROM users WHERE userStatus = 'Active'")->fetchColumn();
        } catch (PDOException $e) {
            // Fallback: if the column or table doesn't exist, try counting all users
            try {
                $totalUsers = (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
            } catch (PDOException $e) {
                $totalUsers = 0;
            }
        }

        try {
            $activeOffers = (int) $this->db->query("SELECT COUNT(*) FROM job_offer WHERE isActive = TRUE")->fetchColumn();
        } catch (PDOException $e) {
            $activeOffers = 0;
        }

        try {
            $pendingReports = (int) $this->db->query("SELECT COUNT(*) FROM report WHERE idAdmin IS NULL")->fetchColumn();
        } catch (PDOException $e) {
            $pendingReports = 0;
        }

        return [
            'total_users' => $totalUsers,
            'active_offers' => $activeOffers,
            'pending_reports' => $pendingReports,
        ];
    }
}
