<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
    .notification-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .notification-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-left: 4px solid #f59e0b;
    }
    
    .notification-card.warning {
        border-left-color: #f59e0b;
        background: #fffbeb;
    }
    
    .notification-card.danger {
        border-left-color: #ef4444;
        background: #fef2f2;
    }
    
    .notification-card.info {
        border-left-color: #3b82f6;
        background: #eff6ff;
    }
    
    .notification-card.success {
        border-left-color: #10b981;
        background: #ecfdf5;
    }
    
    .notification-card.read {
        opacity: 0.7;
        background: #f8fafc;
    }
    
    .notification-title {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification-message {
        color: #475569;
        line-height: 1.5;
        margin-bottom: 10px;
    }
    
    .notification-date {
        font-size: 12px;
        color: #94a3b8;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }
    
    .badge-unread {
        background: #3b82f6;
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11px;
    }
    
    .empty-notifications {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 24px;
    }
    
    .empty-notifications i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 20px;
    }
</style>

<div class="main-content" style="margin-left: 0;">
    <div class="notification-container">
        <div class="notification-header">
            <div>
                <h2><i class="fas fa-bell"></i> My Notifications</h2>
                <p>Important updates and warnings about your attendance</p>
            </div>
            <div>
                <?php if ($unreadCount > 0): ?>
                    <form method="POST" action="<?php echo BASE_URL; ?>student/mark_all_read" style="display: inline;">
                        <button type="submit" class="btn-custom btn-outline-custom">
                            <i class="fas fa-check-double"></i> Mark All as Read
                        </button>
                    </form>
                <?php endif; ?>
                <a href="<?php echo BASE_URL; ?>student/dashboard" class="btn-custom btn-outline-custom">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
        
        <?php if (count($notifications) > 0): ?>
            <?php foreach ($notifications as $notif): ?>
                <?php
                $cardClass = '';
                if ($notif['type'] == 'warning') $cardClass = 'warning';
                elseif ($notif['type'] == 'danger') $cardClass = 'danger';
                elseif ($notif['type'] == 'info') $cardClass = 'info';
                elseif ($notif['type'] == 'success') $cardClass = 'success';
                ?>
                <div class="notification-card <?php echo $cardClass; ?> <?php echo $notif['is_read'] ? 'read' : ''; ?>">
                    <div class="notification-title">
                        <?php if ($notif['type'] == 'warning'): ?>
                            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                        <?php elseif ($notif['type'] == 'danger'): ?>
                            <i class="fas fa-skull-crossbones" style="color: #ef4444;"></i>
                        <?php else: ?>
                            <i class="fas fa-info-circle" style="color: #3b82f6;"></i>
                        <?php endif; ?>
                        <?php echo htmlspecialchars($notif['title']); ?>
                        <?php if (!$notif['is_read']): ?>
                            <span class="badge-unread">New</span>
                        <?php endif; ?>
                    </div>
                    <div class="notification-message">
                        <?php echo nl2br(htmlspecialchars($notif['message'])); ?>
                    </div>
                    <div class="notification-date">
                        <span>
                            <i class="far fa-clock"></i> 
                            <?php echo date('F j, Y g:i A', strtotime($notif['created_at'])); ?>
                        </span>
                        <?php if (!$notif['is_read']): ?>
                            <form method="POST" action="<?php echo BASE_URL; ?>student/mark_read" style="display: inline;">
                                <input type="hidden" name="notification_id" value="<?php echo $notif['id']; ?>">
                                <button type="submit" class="btn-custom btn-sm btn-outline-custom">
                                    <i class="fas fa-check"></i> Mark as Read
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-notifications">
                <i class="fas fa-bell-slash"></i>
                <h3>No Notifications</h3>
                <p>You have no notifications at this time. Your attendance is good!</p>
                <a href="<?php echo BASE_URL; ?>student/dashboard" class="btn-custom btn-primary-custom mt-3">
                    Go to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>