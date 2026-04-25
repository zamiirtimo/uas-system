<?php
require_once __DIR__ . '/../../core/Model.php';

class Notification extends Model {
    protected $table = 'notifications';
    
    /**
     * Create a notification for a user
     */
    public function createNotification($userId, $title, $message, $type = 'warning') {
        $stmt = $this->db->prepare("
            INSERT INTO notifications (user_id, title, message, type) 
            VALUES (:user_id, :title, :message, :type)
        ");
        return $stmt->execute([
            ':user_id' => $userId,
            ':title' => $title,
            ':message' => $message,
            ':type' => $type
        ]);
    }
    
    /**
     * Get all unread notifications for a user
     */
    public function getUnreadNotifications($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :user_id AND is_read = 0 
            ORDER BY created_at DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get all notifications for a user
     */
    public function getUserNotifications($userId, $limit = 10) {
        $stmt = $this->db->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :user_id 
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, $userId) {
        $stmt = $this->db->prepare("
            UPDATE notifications 
            SET is_read = 1 
            WHERE id = :id AND user_id = :user_id
        ");
        return $stmt->execute([':id' => $notificationId, ':user_id' => $userId]);
    }
    
    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userId) {
        $stmt = $this->db->prepare("
            UPDATE notifications 
            SET is_read = 1 
            WHERE user_id = :user_id
        ");
        return $stmt->execute([':user_id' => $userId]);
    }
    
    /**
     * Get unread count for a user
     */
    public function getUnreadCount($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count FROM notifications 
            WHERE user_id = :user_id AND is_read = 0
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch()['count'];
    }
    
    /**
     * Delete old notifications (older than days)
     */
    public function deleteOldNotifications($days = 30) {
        $stmt = $this->db->prepare("
            DELETE FROM notifications 
            WHERE created_at < DATE_SUB(NOW(), INTERVAL :days DAY)
        ");
        return $stmt->execute([':days' => $days]);
    }
}
?>