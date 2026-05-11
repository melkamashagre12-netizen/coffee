<?php require_once 'security_utils.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habesha Coffee - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .admin-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1600px;
            width: 100%;
            min-height: 90vh;
            display: flex;
        }

        /* Login Screen */
        .login-screen {
            width: 100%;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .login-screen.hidden {
            display: none;
        }

        .admin-logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .admin-logo i {
            font-size: 4rem;
            color: #764ba2;
            margin-bottom: 15px;
        }

        .admin-logo h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .admin-logo p {
            color: #666;
            font-size: 1.1rem;
        }

        .login-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
        }

        .role-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .role-btn {
            flex: 1;
            padding: 15px;
            border: 2px solid #ddd;
            background: white;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
            text-align: center;
        }

        .role-btn.active {
            border-color: #764ba2;
            background: #764ba2;
            color: white;
        }

        .login-form h3 {
            color: #333;
            margin-bottom: 25px;
            font-size: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-group input:focus {
            border-color: #764ba2;
            outline: none;
            box-shadow: 0 0 0 3px rgba(118, 75, 162, 0.1);
        }

        .security-features {
            margin-top: 15px;
            display: flex;
            gap: 15px;
        }

        .security-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
        }

        /* Dashboard Layout */
        .dashboard {
            display: none;
            width: 100%;
            height: 100%;
        }

        .dashboard.active {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a2530 100%);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
        }

        .admin-info {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-avatar {
            width: 80px;
            height: 80px;
            background: #764ba2;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-name {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .admin-role {
            color: #a0a0a0;
            font-size: 0.9rem;
        }

        .sidebar-menu {
            flex: 1;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            color: #b0b0b0;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .menu-item.active {
            background: #764ba2;
            color: white;
        }

        .menu-item i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .menu-badge {
            position: absolute;
            right: 15px;
            background: #e74c3c;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }

        .logout-btn {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            background: #f5f7fa;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .header h2 {
            color: #333;
            font-size: 2rem;
        }

        .notifications {
            position: relative;
        }

        .notification-bell {
            font-size: 1.5rem;
            color: #666;
            cursor: pointer;
            position: relative;
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-left: 5px solid;
        }

        .card.system {
            border-color: #3498db;
        }

        .card.finance {
            border-color: #2ecc71;
        }

        .card.project {
            border-color: #e74c3c;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .card.system .card-icon {
            background: #3498db;
        }

        .card.finance .card-icon {
            background: #2ecc71;
        }

        .card.project .card-icon {
            background: #e74c3c;
        }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #333;
        }

        .card-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* System Admin Dashboard */
        .system-dashboard {
            display: none;
        }

        .system-dashboard.active {
            display: block;
        }

        .system-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .stat-label {
            color: #666;
        }

        .message-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .message-form textarea {
            width: 100%;
            height: 150px;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            margin-bottom: 20px;
            resize: vertical;
        }

        .message-form button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .notification-list {
            margin-top: 30px;
        }

        .notification-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #3498db;
            cursor: pointer;
            transition: all 0.3s;
        }

        .notification-item:hover {
            transform: translateX(5px);
        }

        .notification-item.unread {
            background: #f0f7ff;
            border-left: 4px solid #e74c3c;
        }

        .notification-item .time {
            font-size: 0.8rem;
            color: #999;
            margin-top: 5px;
        }

        /* Financial Dashboard */
        .financial-dashboard {
            display: none;
        }

        .financial-dashboard.active {
            display: block;
        }

        .charts-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .chart-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .chart-box h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .financial-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        .summary-box.positive {
            border-top: 4px solid #2ecc71;
        }

        .summary-box.negative {
            border-top: 4px solid #e74c3c;
        }

        .report-generator {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .report-options {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }

        /* Project Manager Dashboard */
        .project-dashboard {
            display: none;
        }

        .project-dashboard.active {
            display: block;
        }

        .menu-editor {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .menu-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .menu-form input,
        .menu-form textarea {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            width: 100%;
        }

        .menu-form textarea {
            grid-column: span 2;
            height: 100px;
        }

        .file-upload {
            grid-column: span 2;
            border: 2px dashed #ddd;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: #e74c3c;
        }

        .preview-image {
            max-width: 200px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 5px;
        }

        .menu-items-list {
            background: white;
            padding: 30px;
            border-radius: 15px;
        }

        .menu-item-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .menu-item-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-item-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .menu-item-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
        }

        .edit-btn {
            background: #3498db;
            color: white;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
        }

        .requirements-list {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-top: 30px;
        }

        .requirement-item {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        /* Messages Section */
        .messages-section {
            display: none;
        }

        .messages-section.active {
            display: block;
        }

        .message-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .message-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .message-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: all 0.3s;
        }

        .message-item:hover {
            background: #f9f9f9;
        }

        .message-item.unread {
            background: #f0f7ff;
        }

        .message-sender {
            font-weight: 600;
            color: #333;
        }

        .message-preview {
            color: #666;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .message-time {
            font-size: 0.8rem;
            color: #999;
            margin-top: 5px;
        }

        .message-details {
            display: none;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 10px;
            margin-top: 15px;
        }

        .message-details.active {
            display: block;
        }

        /* Settings Section */
        .settings-section {
            display: none;
        }

        .settings-section.active {
            display: block;
        }

        .settings-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
        }

        .settings-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .settings-tab {
            padding: 10px 20px;
            background: #f5f5f5;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            color: #666;
        }

        .settings-tab.active {
            background: #764ba2;
            color: white;
        }

        .settings-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .settings-group {
            margin-bottom: 20px;
        }

        .settings-group.full-width {
            grid-column: span 2;
        }

        .privilege-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .privilege-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }

        .avatar-upload {
            text-align: center;
            margin-bottom: 20px;
        }

        .avatar-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 3px solid #764ba2;
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Message Compose Modal */
        .message-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .message-modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .modal-content h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .modal-content select,
        .modal-content input,
        .modal-content textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Message Status Indicators */
        .message-status {
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 10px;
            margin-top: 5px;
        }

        .message-status.sent {
            background: #3498db;
            color: white;
        }

        .message-status.seen {
            background: #2ecc71;
            color: white;
        }

        .message-status.pending {
            background: #f39c12;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
                padding: 20px;
            }

            .admin-info {
                display: none;
            }

            .sidebar-menu {
                display: flex;
                overflow-x: auto;
            }

            .menu-item {
                white-space: nowrap;
            }

            .main-content {
                padding: 20px;
            }

            .dashboard-cards {
                grid-template-columns: 1fr;
            }

            .menu-form {
                grid-template-columns: 1fr;
            }

            .settings-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Login Screen -->
        <div class="login-screen" id="loginScreen">
            <div class="admin-logo">
                <i class="fas fa-crown"></i>
                <h1>Habesha Coffee Admin</h1>
                <p>Secure Administration Dashboard</p>
            </div>

            <div class="login-form">
                <div class="role-selector">
                    <button class="role-btn active" data-role="system">System Admin</button>
                    <button class="role-btn" data-role="finance">Financial Admin</button>
                    <button class="role-btn" data-role="project">Project Manager</button>
                </div>

                <h3 id="loginTitle">System Admin Login</h3>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" placeholder="Enter admin username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Enter password">
                </div>

                <div class="security-features">
                    <div class="security-check">
                        <input type="checkbox" id="twoFactor">
                        <label for="twoFactor">Two-Factor Authentication</label>
                    </div>
                    <div class="security-check">
                        <input type="checkbox" id="rememberDevice">
                        <label for="rememberDevice">Remember Device</label>
                    </div>
                </div>

                <button class="login-btn" onclick="login()">
                    <i class="fas fa-lock"></i> Secure Login
                </button>
            </div>
        </div>

        <!-- Dashboard -->
        <div class="dashboard" id="dashboard">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="admin-info">
                    <div class="admin-avatar" id="adminAvatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="admin-name" id="currentAdminName">System Admin</div>
                    <div class="admin-role" id="currentAdminRole">System Administrator</div>
                </div>

                <div class="sidebar-menu">
                    <div class="menu-item active" data-section="overview">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard Overview</span>
                    </div>
                    <div class="menu-item" data-section="system" id="systemMenuItem">
                        <i class="fas fa-cogs"></i>
                        <span>System Control</span>
                    </div>
                    <div class="menu-item" data-section="finance" id="financeMenuItem">
                        <i class="fas fa-chart-line"></i>
                        <span>Financial Control</span>
                    </div>
                    <div class="menu-item" data-section="project" id="projectMenuItem">
                        <i class="fas fa-project-diagram"></i>
                        <span>Project Management</span>
                    </div>
                    <div class="menu-item" data-section="orders" id="ordersMenuItem">
                        <i class="fas fa-shopping-basket"></i>
                        <span>Customer Orders</span>
                        <span class="menu-badge" id="newOrdersCount">0</span>
                    </div>
                    <div class="menu-item" data-section="messages" id="messagesMenuItem">
                        <i class="fas fa-envelope"></i>
                        <span>Messages</span>
                        <span class="menu-badge" id="unreadMessagesCount">0</span>
                    </div>
                    <div class="menu-item" data-section="notifications" id="notificationsMenuItem">
                        <i class="fas fa-bell"></i>
                        <span>Notifications</span>
                        <span class="menu-badge" id="unreadNotificationsCount">0</span>
                    </div>
                    <div class="menu-item" data-section="users" id="usersMenuItem">
                        <i class="fas fa-users"></i>
                        <span>User Management</span>
                    </div>
                    <div class="menu-item" data-section="feedback" id="feedbackMenuItem">
                        <i class="fas fa-comments"></i>
                        <span>Feedback</span>
                    </div>
                    <div class="menu-item" data-section="adminManagement" id="adminManagementMenuItem">
                        <i class="fas fa-user-shield"></i>
                        <span>Manage Admins</span>
                    </div>
                    <div class="menu-item" data-section="settings">
                        <i class="fas fa-sliders-h"></i>
                        <span>Settings</span>
                    </div>
                </div>

                <button class="logout-btn" onclick="logout()">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Header -->
                <div class="header">
                    <h2 id="sectionTitle">Dashboard Overview</h2>
                    <div class="notifications">
                        <div class="notification-bell" onclick="toggleNotifications()">
                            <i class="fas fa-bell"></i>
                            <div class="notification-count" id="notificationCount">0</div>
                        </div>
                    </div>
                </div>

                <!-- Overview Dashboard -->
                <div class="dashboard-section active" id="overviewSection">
                    <div class="dashboard-cards">
                        <div class="card system" id="systemStatusCard">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-cogs"></i>
                                </div>
                                <span class="card-label">System Status</span>
                            </div>
                            <div class="card-value">Active</div>
                            <p>All systems operational</p>
                        </div>

                        <div class="card finance" id="financeRevenueCard">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <span class="card-label">Today's Revenue</span>
                            </div>
                            <div class="card-value" id="todayRevenue">$0</div>
                            <p id="revenueChange">Loading...</p>
                        </div>

                        <div class="card project">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-project-diagram"></i>
                                </div>
                                <span class="card-label">Menu Items</span>
                            </div>
                            <div class="card-value" id="menuItemsCount">0</div>
                            <p id="newMenuItems">0 new this month</p>
                        </div>

                        <div class="card users-card" id="usersOverviewCard" style="display: none;">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <span class="card-label">Total Users</span>
                            </div>
                            <div class="card-value" id="totalUsersCount">0</div>
                            <p>Registered customers</p>
                        </div>

                        <div class="card feedback-card" id="feedbackOverviewCard" style="display: none;">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <span class="card-label">Customer Feedback</span>
                            </div>
                            <div class="card-value" id="totalFeedbackCount">0</div>
                            <p>Recent reviews</p>
                        </div>
                    </div>

                    <div class="menu-items-list" style="margin-top: 25px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <h3><i class="fas fa-shipping-fast" style="color: #e67e22;"></i> Priority Deliveries</h3>
                            <button class="action-btn edit-btn" onclick="document.querySelector('.menu-item[data-section=\'orders\']').click()" style="font-size: 0.8rem;">
                                View All Orders
                            </button>
                        </div>
                        <div id="priorityDeliveriesContainer">
                            <p style="text-align: center; color: #666; padding: 15px;">Loading priority deliveries...</p>
                        </div>
                    </div>
                </div>

                <!-- System Admin Dashboard -->
                <div class="dashboard-section system-dashboard" id="systemSection">
                    <div class="system-stats">
                        <div class="stat-box">
                            <div class="stat-label">Total Menu Items</div>
                            <div class="stat-value" id="totalMenuItems">0</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">Today's Menu Sales</div>
                            <div class="stat-value" id="menuSalesToday">0</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">New Items This Month</div>
                            <div class="stat-value" id="newItemsMonth">0</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-label">Most Popular Item</div>
                            <div class="stat-value" id="popularMenuItem">None</div>
                        </div>
                    </div>

                    <div class="message-form">
                        <h3>Send Message to Admins</h3>
                        <select id="messageRecipient">
                            <option value="all">All Administrators</option>
                            <option value="finance">Financial Admin Only</option>
                            <option value="project">Project Manager Only</option>
                        </select>
                        <textarea placeholder="Enter your message..." id="systemMessage"></textarea>
                        <button onclick="sendSystemMessage()">Send Message</button>
                    </div>

                    <div class="notification-list" id="systemNotifications">
                        <h3>Recent Notifications</h3>
                        <!-- Notifications will be loaded here -->
                    </div>
                </div>

                <!-- Financial Dashboard -->
                <div class="dashboard-section financial-dashboard" id="financeSection">
                    <div class="charts-container">
                        <div class="chart-box">
                            <h3>Revenue vs Expenses</h3>
                            <canvas id="profitChart"></canvas>
                        </div>
                        <div class="chart-box">
                            <h3>Monthly Sales</h3>
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>

                    <div class="financial-summary">
                        <div class="summary-box positive">
                            <div class="stat-label">Total Revenue</div>
                            <div class="stat-value" id="totalRevenue">$0</div>
                        </div>
                        <div class="summary-box negative">
                            <div class="stat-label">Total Expenses</div>
                            <div class="stat-value" id="totalExpenses">$0</div>
                        </div>
                        <div class="summary-box positive">
                            <div class="stat-label">Net Profit</div>
                            <div class="stat-value" id="netProfit">$0</div>
                        </div>
                    </div>

                    <div class="report-generator">
                        <h3>Generate Financial Report</h3>
                        <div class="report-options">
                            <select id="reportType">
                                <option value="daily">Daily Report</option>
                                <option value="weekly">Weekly Report</option>
                                <option value="monthly">Monthly Report</option>
                                <option value="quarterly">Quarterly Report</option>
                            </select>
                            <button onclick="generateReport()" class="action-btn edit-btn">
                                <i class="fas fa-file-download"></i> Generate Report
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Project Manager Dashboard -->
                <div class="dashboard-section project-dashboard" id="projectSection">
                    <div class="menu-editor">
                        <h3>Add New Menu Item</h3>
                        <div class="menu-form">
                            <input type="text" id="menuName" placeholder="Menu Item Name">
                            <input type="number" id="menuPrice" placeholder="Price (ETB)">
                            <textarea id="menuDescription" placeholder="Description"></textarea>
                            
                            <div class="file-upload" onclick="document.getElementById('menuImage').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload image (JPG, PNG, WebP)</p>
                                <input type="file" id="menuImage" accept="image/*" style="display:none" onchange="previewImage(event)">
                                <img id="imagePreview" class="preview-image" style="display:none">
                            </div>
                            
                            <button onclick="addMenuItem()" class="action-btn edit-btn" style="grid-column: span 2;">
                                <i class="fas fa-plus"></i> Add to Menu
                            </button>
                        </div>
                    </div>

                    <div class="menu-items-list">
                        <h3>Current Menu Items</h3>
                        <div id="menuItemsContainer">
                            <!-- Menu items will be loaded here -->
                        </div>
                    </div>

                    <div class="requirements-list">
                        <h3>Requirements from Orders</h3>
                        <div id="requirementsContainer">
                            <!-- Requirements will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Orders Section -->
        <div class="dashboard-section" id="ordersSection" style="display: none;">
            <div class="menu-items-list">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3>Recent Orders</h3>
                    <div style="display: flex; gap: 10px;">
                        <button class="action-btn edit-btn" onclick="undoOrderAction()" id="undoBtn" disabled title="Undo last action">
                            <i class="fas fa-undo"></i> Undo
                        </button>
                        <button class="action-btn edit-btn" onclick="redoOrderAction()" id="redoBtn" disabled title="Redo last action">
                            <i class="fas fa-redo"></i> Redo
                        </button>
                    </div>
                </div>
                <div id="ordersListContainer">
                    <!-- Orders will be loaded here -->
                </div>
            </div>
        </div>

        <!-- Messages Section -->
                <div class="dashboard-section messages-section" id="messagesSection">
                    <div class="message-container">
                        <div class="message-header">
                            <h3>Messages</h3>
                            <button class="action-btn edit-btn" onclick="showComposeModal()">
                                <i class="fas fa-plus"></i> Compose
                            </button>
                        </div>
                        <div class="message-list" id="messageList">
                            <!-- Messages will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Notifications Section -->
                <div class="dashboard-section" id="notificationsSection" style="display:none">
                    <div class="message-container">
                        <h3>All Notifications</h3>
                        <div class="message-list" id="allNotificationsList">
                            <!-- All notifications will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Users Section -->
                <div class="dashboard-section" id="usersSection" style="display:none">
                    <div class="menu-items-list">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h3>Registered Users</h3>
                            <button id="addAdminBtnUser" class="action-btn add-btn" onclick="showAddAdminForm()" style="display: none;">
                                <i class="fas fa-plus"></i> Register New Admin
                            </button>
                        </div>
                        <div id="usersListContainer">
                            <!-- Users will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Feedback Section -->
                <div class="dashboard-section" id="feedbackSection" style="display:none">
                    <div class="menu-items-list">
                        <h3>Customer Feedback</h3>
                        <div id="feedbackListContainer">
                            <!-- Feedback will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Admin Management Section -->
                <div class="dashboard-section" id="adminManagementSection" style="display:none">
                    <div class="menu-items-list">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h3>Admin Team Management</h3>
                            <button id="addAdminBtn" class="action-btn add-btn" onclick="showAddAdminForm()" style="display: none;">
                                <i class="fas fa-plus"></i> Register New Admin
                            </button>
                        </div>
                        


                        <div id="adminsListContainer">
                            <!-- Admins will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Settings Section -->
                <div class="dashboard-section settings-section" id="settingsSection">
                    <div class="settings-container">
                        <div class="settings-tabs">
                            <button class="settings-tab active" data-tab="profile">Profile Settings</button>
                            <button class="settings-tab" data-tab="privileges">Privileges</button>
                            <button class="settings-tab" data-tab="security">Security</button>
                        </div>

                        <!-- Profile Settings -->
                        <div class="settings-tab-content active" id="profileTab">
                            <div class="avatar-upload">
                                <div class="avatar-preview" id="avatarPreview">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <input type="file" id="avatarUpload" accept="image/*" style="display:none" onchange="uploadAvatar(event)">
                                <button class="action-btn edit-btn" onclick="document.getElementById('avatarUpload').click()">
                                    <i class="fas fa-camera"></i> Upload Avatar
                                </button>
                            </div>

                            <div class="settings-form">
                                <div class="settings-group">
                                    <label>Full Name</label>
                                    <input type="text" id="profileName" placeholder="Enter your full name">
                                </div>
                                <div class="settings-group">
                                    <label>Email</label>
                                    <input type="email" id="profileEmail" placeholder="Enter your email">
                                </div>
                                <div class="settings-group">
                                    <label>Phone Number</label>
                                    <input type="tel" id="profilePhone" placeholder="Enter your phone number">
                                </div>
                                <div class="settings-group">
                                    <label>Department</label>
                                    <input type="text" id="profileDepartment" readonly>
                                </div>
                                <div class="settings-group full-width">
                                    <button class="action-btn edit-btn" onclick="updateProfile()">
                                        <i class="fas fa-save"></i> Save Changes
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Privileges Settings -->
                        <div class="settings-tab-content" id="privilegesTab">
                            <h4>Manage Privileges</h4>
                            <div class="privilege-list" id="privilegeList">
                                <!-- Privileges will be loaded here -->
                            </div>
                            <div style="margin-top: 20px;">
                                <button class="action-btn edit-btn" onclick="savePrivileges()">
                                    <i class="fas fa-save"></i> Save Privileges
                                </button>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="settings-tab-content" id="securityTab">
                            <div class="settings-form">
                                <div class="settings-group">
                                    <label>Current Password</label>
                                    <input type="password" id="currentPassword" placeholder="Enter current password">
                                </div>
                                <div class="settings-group">
                                    <label>New Password</label>
                                    <input type="password" id="newPassword" placeholder="Enter new password">
                                </div>
                                <div class="settings-group">
                                    <label>Confirm New Password</label>
                                    <input type="password" id="confirmPassword" placeholder="Confirm new password">
                                </div>
                                <div class="settings-group full-width">
                                    <button class="action-btn edit-btn" onclick="changePassword()">
                                        <i class="fas fa-key"></i> Change Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Compose Modal -->
    <div class="message-modal" id="messageModal">
        <div class="modal-content">
            <h3>Compose Message</h3>
            <select id="composeRecipient">
                <option value="">Select Recipient</option>
                <option value="system">System Admin</option>
                <option value="finance">Financial Admin</option>
                <option value="project">Project Manager</option>
                <option value="all">All Administrators</option>
            </select>
            <input type="text" id="composeSubject" placeholder="Subject">
            <textarea id="composeContent" placeholder="Your message..." rows="6"></textarea>
            <div class="modal-actions">
                <button class="action-btn edit-btn" onclick="sendComposedMessage()">Send</button>
                <button class="action-btn delete-btn" onclick="hideComposeModal()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Admin Registration Modal -->
    <div class="message-modal" id="adminRegistrationModal">
        <div class="modal-content" style="max-width: 600px;">
            <h3>Register New Admin</h3>
            <div class="settings-form" style="margin-top: 15px;">
                <div class="settings-group">
                    <label>Username</label>
                    <input type="text" id="newAdminUsername" placeholder="Username">
                </div>
                <div class="settings-group">
                    <label>Password</label>
                    <input type="password" id="newAdminPassword" placeholder="Password">
                </div>
                <div class="settings-group">
                    <label>Full Name</label>
                    <input type="text" id="newAdminName" placeholder="Full Name">
                </div>
                <div class="settings-group">
                    <label>Role Description</label>
                    <input type="text" id="newAdminRole" placeholder="e.g. Super Admin, Manager">
                </div>
                <div class="settings-group full-width" style="margin-top: 15px;">
                    <label>Assign Privileges</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 10px; background: rgba(0,0,0,0.2); padding: 15px; border-radius: 8px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privAddMenu" checked> <label for="privAddMenu" style="margin: 0; font-size: 13px;">Add Menu Items</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privEditMenu" checked> <label for="privEditMenu" style="margin: 0; font-size: 13px;">Edit Menu Items</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privDeleteMenu" checked> <label for="privDeleteMenu" style="margin: 0; font-size: 13px;">Delete Menu Items</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privFinance"> <label for="privFinance" style="margin: 0; font-size: 13px;">Financial Access</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privUsers"> <label for="privUsers" style="margin: 0; font-size: 13px;">Manage Users</label>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="privSystem"> <label for="privSystem" style="margin: 0; font-size: 13px;">System Control</label>
                        </div>
                    </div>
                </div>
                <div class="modal-actions" style="margin-top: 20px;">
                    <button class="action-btn add-btn" onclick="saveAdmin()">Save Admin</button>
                    <button class="action-btn delete-btn" onclick="hideAddAdminForm()">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let adminCsrfToken = '<?php echo isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : ""; ?>';
        // Admin credentials with enhanced security and profile pictures
        const adminCredentials = {
            system: {
                username: "admin",
                password: "admin123",
                name: "System Admin",
                role: "System Administrator",
                email: "system@habesha.com",
                phone: "+251 991215273",
                department: "System Administration",
                avatar: "https://ui-avatars.com/api/?name=System+Admin&background=764ba2&color=fff&size=128",
                privileges: {
                    systemControl: true,
                    financialAccess: true,
                    projectManagement: true,
                    userManagement: true,
                    settingsAccess: true,
                    messageAll: true,
                    addMenu: true,
                    editMenu: true,
                    deleteMenu: true,
                    generateReports: true,
                    manageUsers: true,
                    viewAllMessages: true
                }
            },
            finance: {
                username: "finance",
                password: "finance123",
                name: "Financial Admin",
                role: "Financial Controller",
                email: "finance@habesha.com",
                phone: "+251 991215274",
                department: "Finance Department",
                avatar: "https://ui-avatars.com/api/?name=Financial+Admin&background=2ecc71&color=fff&size=128",
                privileges: {
                    systemControl: false,
                    financialAccess: true,
                    projectManagement: false,
                    userManagement: false,
                    settingsAccess: false,
                    messageAll: false,
                    addMenu: false,
                    editMenu: false,
                    deleteMenu: false,
                    generateReports: true,
                    manageUsers: false,
                    viewAllMessages: false
                }
            },
            project: {
                username: "manager",
                password: "manager123",
                name: "Project Manager",
                role: "Project Manager",
                email: "project@habesha.com",
                phone: "+251 991215275",
                department: "Project Management",
                avatar: "https://ui-avatars.com/api/?name=Project+Manager&background=e74c3c&color=fff&size=128",
                privileges: {
                    systemControl: false,
                    financialAccess: false,
                    projectManagement: true,
                    userManagement: false,
                    settingsAccess: false,
                    messageAll: false,
                    addMenu: true,
                    editMenu: true,
                    deleteMenu: true,
                    generateReports: false,
                    manageUsers: false,
                    viewAllMessages: false
                }
            }
        };

        let currentAdmin = null;
        let menuItems = JSON.parse(localStorage.getItem('habeshaMenuItems')) || [];
        let menuSales = JSON.parse(localStorage.getItem('menuSales')) || {};
        
        let notifications = JSON.parse(localStorage.getItem('adminNotifications')) || [
            { 
                id: 1, 
                type: 'system', 
                message: 'System maintenance scheduled for tonight', 
                time: '2 hours ago',
                read: false,
                sender: 'System',
                timestamp: new Date().getTime() - 7200000
            },
            { 
                id: 2, 
                type: 'finance', 
                message: 'Monthly revenue target achieved', 
                time: '1 day ago',
                read: false,
                sender: 'Finance System',
                timestamp: new Date().getTime() - 86400000
            },
            { 
                id: 3, 
                type: 'project', 
                message: 'New menu item request received', 
                time: '2 days ago',
                read: false,
                sender: 'Project System',
                timestamp: new Date().getTime() - 172800000
            }
        ];

        let messages = JSON.parse(localStorage.getItem('adminMessages')) || [
            {
                id: 1,
                sender: 'System Admin',
                senderType: 'system',
                receiver: 'Financial Admin',
                receiverType: 'finance',
                subject: 'Monthly Report Required',
                content: 'Please prepare the monthly financial report by end of day.',
                time: '2024-01-15T10:30:00',
                read: true,
                seen: true,
                timestamp: new Date('2024-01-15T10:30:00').getTime()
            },
            {
                id: 2,
                sender: 'Project Manager',
                senderType: 'project',
                receiver: 'System Admin',
                receiverType: 'system',
                subject: 'New Menu Items Added',
                content: 'Added 3 new coffee items to the menu.',
                time: '2024-01-14T14:20:00',
                read: true,
                seen: true,
                timestamp: new Date('2024-01-14T14:20:00').getTime()
            },
            {
                id: 3,
                sender: 'System Admin',
                senderType: 'system',
                receiver: 'Project Manager',
                receiverType: 'project',
                subject: 'Urgent: Menu Review Required',
                content: 'Please review the new menu items before launch.',
                time: new Date().toISOString(),
                read: false,
                seen: false,
                timestamp: new Date().getTime()
            }
        ];

        let financialData = JSON.parse(localStorage.getItem('financialData')) || {
            totalRevenue: 245800,
            totalExpenses: 189300,
            dailyRevenue: [],
            monthlySales: []
        };

        // Initialize financial data if empty
        if (financialData.dailyRevenue.length === 0) {
            financialData.dailyRevenue = [
                { date: '2024-01-15', amount: 12450 },
                { date: '2024-01-14', amount: 10820 },
                { date: '2024-01-13', amount: 9850 },
                { date: '2024-01-12', amount: 11230 },
                { date: '2024-01-11', amount: 10560 }
            ];
        }

        if (financialData.monthlySales.length === 0) {
            financialData.monthlySales = [
                { month: 'Jan', amount: 45000 },
                { month: 'Feb', amount: 52000 },
                { month: 'Mar', amount: 48000 },
                { month: 'Apr', amount: 61000 },
                { month: 'May', amount: 55000 },
                { month: 'Jun', amount: 59000 }
            ];
        }

        // Initialize menu sales data
        if (Object.keys(menuSales).length === 0) {
            // Generate sample sales data
            const today = new Date().toISOString().split('T')[0];
            menuSales[today] = Math.floor(Math.random() * 100) + 50;
            localStorage.setItem('menuSales', JSON.stringify(menuSales));
        }

        // Role selection
        document.querySelectorAll('.role-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const role = this.dataset.role;
                document.getElementById('loginTitle').textContent = 
                    role === 'system' ? 'System Admin Login' :
                    role === 'finance' ? 'Financial Admin Login' : 'Project Manager Login';
            });
        });

        // Secure login function
        function login() {
            const selectedRole = document.querySelector('.role-btn.active').dataset.role;
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const twoFactor = document.getElementById('twoFactor').checked;
            const credentials = adminCredentials[selectedRole];

            // Enhanced security checks
            // Client-side check removed to use backend validation
            // if (username !== credentials.username || password !== credentials.password) { ... }

            if (twoFactor) {
                const code = prompt('Enter 2FA code (demo code: 123456):');
                if (code !== '123456') {
                    alert('Invalid 2FA code!');
                    return;
                }
            }

            fetch('admin_api.php?action=login', {
                method: 'POST',
                body: JSON.stringify({
                    username: username,
                    password: password,
                    role: selectedRole
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    currentAdmin = data.admin;
                    adminCsrfToken = data.csrf_token;
                    // Map legacy type roles if necessary for existing logic
                    currentAdmin.type = (data.admin.username === 'admin' || data.admin.role.toLowerCase().includes('system')) ? 'system' : 
                                      (data.admin.role.toLowerCase().includes('finance')) ? 'finance' : 'project';
                    
                    // Store session
                    localStorage.setItem('adminSession', JSON.stringify(currentAdmin));

                    // Show success message
                    alert('Username and password is successfully verified! Welcome, ' + currentAdmin.name + '!');

                    // Show dashboard
                    document.getElementById('loginScreen').classList.add('hidden');
                    document.getElementById('dashboard').classList.add('active');
                    
                    updateDashboard();
                    loadMenuItems();
                    updateNotifications();
                    if (currentAdmin.privileges.financialAccess) {
                        updateFinancialData();
                    }
                    updateMessages();
                    loadSettings();
                    updateSystemDashboard();
                } else {
                    alert(data.message || 'Invalid credentials. Please try again.');
                }
            });
           
                

            // Prevent falling through to old logic
            return;

            /*
            currentAdmin = {
                type: selectedRole,
                ...credentials
            };
            */

            // Store session
            localStorage.setItem('adminSession', JSON.stringify(currentAdmin));

            // Show dashboard
            document.getElementById('loginScreen').classList.add('hidden');
            document.getElementById('dashboard').classList.add('active');
            
            updateDashboard();
            loadMenuItems();
            updateNotifications();
            if (currentAdmin.privileges.financialAccess) {
                updateFinancialData();
            }
            updateMessages();
            loadSettings();
            updateSystemDashboard();
        }

        // Logout function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                currentAdmin = null;
                localStorage.removeItem('adminSession');
                document.getElementById('loginScreen').classList.remove('hidden');
                document.getElementById('dashboard').classList.remove('active');
                document.getElementById('username').value = '';
                document.getElementById('password').value = '';
            }
        }

        // Update dashboard based on admin type
        function updateDashboard() {
            document.getElementById('currentAdminName').textContent = currentAdmin.name;
            document.getElementById('currentAdminRole').textContent = currentAdmin.role;
            
            // Update avatar
            const adminAvatar = document.getElementById('adminAvatar');
            if (currentAdmin.avatar) {
                adminAvatar.innerHTML = `<img src="${currentAdmin.avatar}" alt="${currentAdmin.name}">`;
            } else {
                adminAvatar.innerHTML = `<i class="fas fa-user-shield"></i>`;
            }
            
            // Show/hide menu items based on role and privileges
            const systemItem = document.getElementById('systemMenuItem');
            const financeItem = document.getElementById('financeMenuItem');
            const projectItem = document.getElementById('projectMenuItem');
            const messagesItem = document.getElementById('messagesMenuItem');
            const notificationsItem = document.getElementById('notificationsMenuItem');
            const usersItem = document.getElementById('usersMenuItem');
            const feedbackItem = document.getElementById('feedbackMenuItem');
            
            systemItem.style.display = currentAdmin.privileges.systemControl ? 'flex' : 'none';
            financeItem.style.display = currentAdmin.privileges.financialAccess ? 'flex' : 'none';
            document.getElementById('ordersMenuItem').style.display = currentAdmin.privileges.financialAccess ? 'flex' : 'none';
            usersItem.style.display = currentAdmin.privileges.systemControl ? 'flex' : 'none';
            feedbackItem.style.display = currentAdmin.privileges.systemControl ? 'flex' : 'none';
            
            // Toggle Cards in Overview
            const systemCard = document.getElementById('systemStatusCard');
            if (systemCard) systemCard.style.display = currentAdmin.privileges.systemControl ? 'block' : 'none';
            
            const financeCard = document.getElementById('financeRevenueCard');
            if (financeCard) financeCard.style.display = currentAdmin.privileges.financialAccess ? 'block' : 'none';

            // Toggle Users and Feedback Cards in Overview
            const usersCard = document.getElementById('usersOverviewCard');
            if (usersCard) {
                usersCard.style.display = currentAdmin.privileges.manageUsers ? 'block' : 'none';
            }
            const feedbackCard = document.getElementById('feedbackOverviewCard');
            if (feedbackCard) {
                feedbackCard.style.display = currentAdmin.privileges.viewAllMessages ? 'block' : 'none';
            }

            projectItem.style.display = currentAdmin.privileges.projectManagement ? 'flex' : 'none';
            messagesItem.style.display = 'flex';
            notificationsItem.style.display = 'flex';
            usersItem.style.display = currentAdmin.privileges.manageUsers ? 'flex' : 'none';
            feedbackItem.style.display = currentAdmin.privileges.viewAllMessages ? 'flex' : 'none';

            // Update menu statistics
            updateMenuStatistics();
            
            // Toggle Admin Management Menu
            const adminMgmtItem = document.getElementById('adminManagementMenuItem');
            if (adminMgmtItem) {
                const isSystem = (currentAdmin.username === 'admin' || currentAdmin.privileges.systemControl);
                adminMgmtItem.style.display = isSystem ? 'flex' : 'none';
                
                const addBtn = document.getElementById('addAdminBtn');
                if (addBtn) addBtn.style.display = isSystem ? 'block' : 'none';
                
                const addBtnUser = document.getElementById('addAdminBtnUser');
                if (addBtnUser) addBtnUser.style.display = isSystem ? 'block' : 'none';
            }
            
            // Initialize charts for financial admin
            if (currentAdmin.privileges.financialAccess) {
                setTimeout(initializeCharts, 100);
            }

            // Populate Priority Deliveries in Overview
            updatePriorityDeliveries();
        }

        function updatePriorityDeliveries() {
            const container = document.getElementById('priorityDeliveriesContainer');
            if (!container) return;

            fetch('admin_api.php?action=get_orders')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        const priorityOrders = data.orders
                            .filter(o => o.order_status === 'pending' || o.order_status === 'processing')
                            .slice(0, 5); // Show top 5 urgent

                        if (priorityOrders.length === 0) {
                            container.innerHTML = '<p style="text-align: center; color: #666; padding: 15px;">No urgent deliveries</p>';
                            return;
                        }

                        container.innerHTML = priorityOrders.map(order => `
                            <div class="menu-item-row" style="padding: 10px; margin-bottom: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; width: 100%;">
                                    <div style="background: #fff4e5; color: #e67e22; padding: 10px; border-radius: 50%;">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div style="flex: 1;">
                                        <h4 style="margin: 0; font-size: 0.95rem;">Order #${order.id} - ${order.customer_name}</h4>
                                        <p style="margin: 2px 0; font-size: 0.8rem; color: #666;"><i class="fas fa-phone"></i> ${order.customer_phone}</p>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="color: #e67e22; font-weight: bold; font-size: 0.85rem;">${order.delivery_time || 'ASAP'}</div>
                                        <div class="status ${order.order_status}" style="font-size: 0.7rem; padding: 2px 5px;">${order.order_status.toUpperCase()}</div>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    }
                });
        }

        // Update system admin dashboard
        function updateSystemDashboard() {
            const totalItems = menuItems.length;
            const today = new Date().toISOString().split('T')[0];
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();
            
            // Calculate new items this month
            const newThisMonth = menuItems.filter(item => {
                const itemDate = new Date(item.dateAdded);
                return itemDate.getMonth() === thisMonth && itemDate.getFullYear() === thisYear;
            }).length;
            
            // Fetch real data from API
            fetch('admin_api.php?action=get_stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const stats = data.stats;
                        // Map database stats to UI
                        document.getElementById('totalMenuItems').textContent = stats.products || document.getElementById('totalMenuItems').textContent;
                        document.getElementById('menuItemsCount').textContent = stats.products || document.getElementById('menuItemsCount').textContent;
                        
                        // RESTRICT "NEW ITEMS" VISIBILITY
                        const isSystemAdmin = currentAdmin.privileges.systemControl;
                        const newItemValue = document.getElementById('newMenuItems');
                        const newItemMonth = document.getElementById('newItemsMonth');

                        if (!isSystemAdmin) {
                            if (newItemValue) newItemValue.style.display = 'none';
                            if (newItemMonth) newItemMonth.parentElement.style.opacity = '0'; // Hide the stat box content
                        } else {
                            if (newItemValue) {
                                newItemValue.style.display = 'block';
                                newItemValue.textContent = `${newThisMonth} new this month`;
                            }
                            if (newItemMonth) newItemMonth.textContent = newThisMonth;
                        }

                        // Update and restrict Users/Feedback cards
                        const usersCard = document.getElementById('usersOverviewCard');
                        if (usersCard) {
                            usersCard.style.display = isSystemAdmin ? 'block' : 'none';
                            if (isSystemAdmin) document.getElementById('totalUsersCount').textContent = stats.users || 0;
                        }
                        
                        const feedbackCard = document.getElementById('feedbackOverviewCard');
                        if (feedbackCard) {
                            feedbackCard.style.display = isSystemAdmin ? 'block' : 'none';
                            if (isSystemAdmin) document.getElementById('totalFeedbackCount').textContent = stats.feedback || 0;
                        }

                        // Hide financial stats in System Dashboard if needed
                        const salesBox = document.getElementById('menuSalesToday').parentElement;
                        if (salesBox) {
                            salesBox.style.display = currentAdmin.privileges.financialAccess ? 'block' : 'none';
                        }

                        // We might not have "new items this month" logic on server yet, so we can mock or add it
                        // For now we use what we have
                        
                        // Update system cards or add new ones for "Users", "Orders"
                        // The template has "Total Menu Items", "New in Month", "Today's Sales", "Popular Item"
                        // We can repurpose or add
                    }
                });

            // Calculate new items this month (Client side filter of products if we load them)
            // ... existing logic ...
            
            // Calculate today's sales
            if (currentAdmin.privileges.financialAccess) {
                 fetch('admin_api.php?action=get_orders')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const orders = data.orders;
                             // Calculate today's sales
                            const today = new Date().toISOString().split('T')[0];
                            const todaySales = orders
                                .filter(order => order.created_at.startsWith(today))
                                .reduce((sum, order) => sum + parseFloat(order.total_amount), 0);
                            
                            const salesElement = document.getElementById('menuSalesToday');
                            if (salesElement) salesElement.textContent = todaySales;
                        }
                    });
            }
            
            // Find most popular item (based on sales count)
            // This requires order items analysis, maybe complicated for now without specific API
            const popularItem = 'Jebena Buna'; // Default for now
            
            // Update display
            // document.getElementById('totalMenuItems').textContent = totalItems; // Already updated above hopefully
            // ...
            
            // Update the first item notification
            if (newThisMonth > 0) {
                const firstItem = menuItems.find(item => {
                    const itemDate = new Date(item.dateAdded);
                    return itemDate.getMonth() === thisMonth && itemDate.getFullYear() === thisYear;
                });
                
                if (firstItem) {
                    document.getElementById('newMenuItems').innerHTML = 
                        `${newThisMonth} new this month<br><small>First new: ${firstItem.name}</small>`;
                }
            }
        }

        // Update menu statistics
        function updateMenuStatistics() {
            const totalItems = menuItems.length;
            const today = new Date().toISOString().split('T')[0];
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();
            
            // Calculate new items this month
            const newThisMonth = menuItems.filter(item => {
                const itemDate = new Date(item.dateAdded);
                return itemDate.getMonth() === thisMonth && itemDate.getFullYear() === thisYear;
            }).length;
            
            // Calculate today's sales
            const todaySales = menuSales[today] || 0;
            
            // Update display
            document.getElementById('totalMenuItems').textContent = totalItems;
            document.getElementById('menuItemsCount').textContent = totalItems;
            document.getElementById('newItemsMonth').textContent = newThisMonth;
            document.getElementById('newMenuItems').textContent = `${newThisMonth} new this month`;
            document.getElementById('menuSalesToday').textContent = todaySales;
        }

        // Navigation between sections
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                const section = this.dataset.section;
                
                // Update active menu item
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                // Update section title
                document.getElementById('sectionTitle').textContent = 
                    section === 'overview' ? 'Dashboard Overview' :
                    section === 'system' ? 'System Control' :
                    section === 'finance' ? 'Financial Control' :
                    section === 'project' ? 'Project Management' :
                    section === 'messages' ? 'Messages Center' :
                    section === 'notifications' ? 'Notifications' :
                    section === 'settings' ? 'Settings' :
                    section.charAt(0).toUpperCase() + section.slice(1);
                
                // Show selected section
                document.querySelectorAll('.dashboard-section').forEach(sec => {
                    sec.style.display = 'none';
                    sec.classList.remove('active');
                });
                
                const targetSection = document.getElementById(section + 'Section');
                if (targetSection) {
                    targetSection.style.display = 'block';
                    targetSection.classList.add('active');
                    
                    // Load section-specific data
                    if (section === 'messages') {
                        loadMessages();
                    } else if (section === 'notifications') {
                        loadAllNotifications();
                    } else if (section === 'users') {
                        loadUsers();
                    } else if (section === 'feedback') {
                        loadFeedback();
                    } else if (section === 'adminManagement') {
                        loadAdmins();
                    } else if (section === 'system') {
                        updateSystemDashboard();
                    } else if (section === 'orders') {
                        loadOrders();
                    }
                }
            });
        });

        // System Admin Functions
        function sendSystemMessage() {
            const recipient = document.getElementById('messageRecipient').value;
            const message = document.getElementById('systemMessage').value;
            
            if (!message) {
                alert('Please enter a message');
                return;
            }

            if (!currentAdmin.privileges.messageAll) {
                alert('You do not have permission to send messages.');
                return;
            }

            // Determine recipients
            let recipients = [];
            if (recipient === 'all') {
                recipients = ['system', 'finance', 'project'];
            } else if (recipient === 'finance') {
                recipients = ['finance'];
            } else if (recipient === 'project') {
                recipients = ['project'];
            }

            // Create messages for each recipient
            recipients.forEach(recipientType => {
                const admin = adminCredentials[recipientType];
                const newMessage = {
                    id: messages.length + 1,
                    sender: currentAdmin.name,
                    senderType: currentAdmin.type,
                    receiver: admin.name,
                    receiverType: recipientType,
                    subject: 'System Message',
                    content: message,
                    time: new Date().toISOString(),
                    read: false,
                    seen: false,
                    timestamp: new Date().getTime()
                };
                messages.push(newMessage);
            });

            // Create notification
            const newNotification = {
                id: notifications.length + 1,
                type: 'system',
                message: `System message sent by ${currentAdmin.name} to ${recipient}`,
                time: 'Just now',
                read: false,
                sender: currentAdmin.name,
                timestamp: new Date().getTime()
            };
            notifications.unshift(newNotification);
            
            // Save to localStorage
            localStorage.setItem('adminMessages', JSON.stringify(messages));
            localStorage.setItem('adminNotifications', JSON.stringify(notifications));
            
            updateNotifications();
            updateMessages();
            
            alert(`System message sent to ${recipient}!`);
            document.getElementById('systemMessage').value = '';
        }

        // Financial Admin Functions
        function updateFinancialData() {
            fetch('admin_api.php?action=get_stats')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const totalRevenue = data.stats.revenue;
                        document.getElementById('totalRevenue').textContent = `${totalRevenue.toLocaleString()} ETB`;
                        
                        // Fake expenses for demo logic (can be 70% of revenue)
                        const expenses = totalRevenue * 0.7;
                        document.getElementById('totalExpenses').textContent = `${expenses.toLocaleString()} ETB`;
                        
                        const profit = totalRevenue - expenses;
                        document.getElementById('netProfit').textContent = `${profit.toLocaleString()} ETB`;
                        
                         document.getElementById('todayRevenue').textContent = `Loading...`; // Needs daily API
                         // Fetch orders to calculate today
                         fetch('admin_api.php?action=get_orders')
                            .then(r => r.json())
                            .then(d => {
                                if(d.success) {
                                     const orders = d.orders;
                                    const today = new Date().toISOString().split('T')[0];
                                    const todayRev = orders
                                        .filter(order => order.created_at.startsWith(today) && order.payment_status === 'paid')
                                        .reduce((sum, order) => sum + parseFloat(order.total_amount), 0);
                                    
                                    document.getElementById('todayRevenue').textContent = `${todayRev.toLocaleString()} ETB`;
                                }
                            });
                    }
                });

            /*
            const todayRevenue = financialData.dailyRevenue[0]?.amount || 0;
            const yesterdayRevenue = financialData.dailyRevenue[1]?.amount || 0;
            const revenueChange = yesterdayRevenue > 0 ? 
                ((todayRevenue - yesterdayRevenue) / yesterdayRevenue * 100).toFixed(1) : 0;
            
            document.getElementById('todayRevenue').textContent = `$${todayRevenue.toLocaleString()}`;
            document.getElementById('revenueChange').textContent = 
                revenueChange >= 0 ? `+${revenueChange}% from yesterday` : `${revenueChange}% from yesterday`;
            
            document.getElementById('totalRevenue').textContent = `$${financialData.totalRevenue.toLocaleString()}`;
            document.getElementById('totalExpenses').textContent = `$${financialData.totalExpenses.toLocaleString()}`;
            document.getElementById('netProfit').textContent = `$${(financialData.totalRevenue - financialData.totalExpenses).toLocaleString()}`;
            */
        }

        function initializeCharts() {
            fetch('admin_api.php?action=get_chart_data')
                .then(r => r.json())
                .then(data => {
                    if(data.success) {
                        const monthlyData = data.monthly;
                        
                        // Sales Chart (Monthly)
                        const salesCtx = document.getElementById('salesChart').getContext('2d');
                        new Chart(salesCtx, {
                            type: 'line',
                            data: {
                                labels: monthlyData.map(item => item.month),
                                datasets: [{
                                    label: 'Sales (ETB)',
                                    data: monthlyData.map(item => item.amount),
                                    borderColor: '#3498db',
                                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                                    fill: true
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { position: 'top' }
                                }
                            }
                        });

                        // Profit Chart (Simulated expenses for now based on revenue, as we don't track expenses in DB yet)
                        const profitCtx = document.getElementById('profitChart').getContext('2d');
                        new Chart(profitCtx, {
                            type: 'bar',
                            data: {
                                labels: monthlyData.map(item => item.month),
                                datasets: [{
                                    label: 'Revenue',
                                    data: monthlyData.map(item => item.amount),
                                    backgroundColor: '#2ecc71'
                                }, {
                                    label: 'Expenses (Est. 70%)',
                                    data: monthlyData.map(item => item.amount * 0.7),
                                    backgroundColor: '#e74c3c'
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { position: 'top' }
                                }
                            }
                        });
                    }
                });
        }

        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            if (!currentAdmin.privileges.generateReports) {
                alert('You do not have permission to generate financial reports.');
                return;
            }
            
            alert(`Generating ${reportType} financial report...\nReport will be downloaded shortly.`);
            
            // Create a simple report
            const reportContent = `
                Habesha Coffee Financial Report
                Report Type: ${reportType}
                Generated: ${new Date().toLocaleString()}
                Generated By: ${currentAdmin.name}
                
                Total Revenue: $${financialData.totalRevenue.toLocaleString()}
                Total Expenses: $${financialData.totalExpenses.toLocaleString()}
                Net Profit: $${(financialData.totalRevenue - financialData.totalExpenses).toLocaleString()}
                
                Monthly Sales:
                ${financialData.monthlySales.map(item => `${item.month}: $${item.amount.toLocaleString()}`).join('\n')}
            `;
            
            const blob = new Blob([reportContent], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `financial-report-${reportType}-${Date.now()}.txt`;
            a.click();
        }

        // Project Manager Functions
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        function addMenuItem() {
            if (!currentAdmin.privileges.addMenu) {
                alert('You do not have permission to add menu items.');
                return;
            }
            
            const name = document.getElementById('menuName').value;
            const price = document.getElementById('menuPrice').value;
            const description = document.getElementById('menuDescription').value;
            const imageInput = document.getElementById('menuImage');

            if (!name || !price || !description) {
                alert('Please fill all fields');
                return;
            }

            let imageUrl = 'img/placeholder.jpg';
            if (imageInput.files[0]) {
                const file = imageInput.files[0];
                // In production, upload to server
                imageUrl = URL.createObjectURL(file);
            }

            // Send to API
            const newItemData = {
                name: name,
                price: price,
                description: description,
                image: imageUrl,
                addedBy: currentAdmin.name // Send addedBy info
            };

            fetch('admin_api.php?action=add_product', {
                method: 'POST',
                body: JSON.stringify({
                    ...newItemData,
                    csrf_token: adminCsrfToken
                })
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    // Refresh list (re-fetch or just append, re-fetching is safer for ID sync)
                    fetch('admin_api.php?action=get_menu')
                    .then(r => r.json())
                    .then(d => {
                        if(d.success) {
                            menuItems = d.products;
                            loadMenuItems();
                            updateMenuStatistics();
                            updateSystemDashboard();
                        }
                    });
                    
                    resetMenuForm();
                    alert('Menu item added successfully!');

                    // Notifications... (simplified for brevity, keep existing notification logic if desired)
                } else {
                    alert('Failed to add product: ' + data.message);
                }
            });
        }

        function loadMenuItems() {
            const container = document.getElementById('menuItemsContainer');
            container.innerHTML = '';

            if (menuItems.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666;">No menu items available</p>';
                return;
            }

            menuItems.forEach(item => {
                const div = document.createElement('div');
                div.className = 'menu-item-row';
                div.innerHTML = `
                    <div class="menu-item-info">
                        <img src="${item.image}" alt="${item.name}" class="menu-item-img">
                        <div>
                            <h4>${item.name}</h4>
                            <p>${item.description}</p>
                            <p><strong>${item.price} ETB</strong></p>
                            <small>Added by: ${item.addedBy || 'System'}</small>
                        </div>
                    </div>
                    <div class="menu-item-actions">
                        <button class="action-btn edit-btn" onclick="editMenuItem(${item.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteMenuItem(${item.id})">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        function editMenuItem(id) {
            if (!currentAdmin.privileges.editMenu) {
                alert('You do not have permission to edit menu items.');
                return;
            }
            
            const item = menuItems.find(i => i.id === id);
            if (item) {
                document.getElementById('menuName').value = item.name;
                document.getElementById('menuPrice').value = item.price;
                document.getElementById('menuDescription').value = item.description;
                // For simplicity, we'll delete and re-add
                deleteMenuItem(id);
            }
        }

        function deleteMenuItem(id) {
            if (!currentAdmin.privileges.deleteMenu) {
                alert('You do not have permission to delete menu items.');
                return;
            }
            
            if (confirm('Are you sure you want to delete this menu item?')) {
                 fetch('admin_api.php?action=delete_product', {
                    method: 'POST',
                    body: JSON.stringify({ csrf_token: adminCsrfToken, id: id })
                })
                .then(r => r.json())
                .then(data => {
                    if(data.success) {
                        // Refresh list from server for total sync
                        fetch('admin_api.php?action=get_menu')
                        .then(r => r.json())
                        .then(d => {
                            if(d.success) {
                                menuItems = d.products;
                                loadMenuItems();
                                updateMenuStatistics();
                                updateSystemDashboard();
                            }
                        });
                        alert('Menu item deleted!');
                    } else {
                        alert('Failed to delete: ' + data.message);
                    }
                });
            }
        }

        function resetMenuForm() {
            document.getElementById('menuName').value = '';
            document.getElementById('menuPrice').value = '';
            document.getElementById('menuDescription').value = '';
            document.getElementById('menuImage').value = '';
            document.getElementById('imagePreview').style.display = 'none';
        }

        // Load requirements from orders
        function loadRequirements() {
            const container = document.getElementById('requirementsContainer');
            container.innerHTML = '<p style="text-align: center; padding: 10px;">Loading requirements...</p>';
            
            fetch('admin_api.php?action=get_orders')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        container.innerHTML = '';
                        // Show active orders (pending/processing) in requirements
                        const activeOrders = data.orders.filter(o => o.order_status === 'pending' || o.order_status === 'processing');
                        
                        if (activeOrders.length === 0) {
                            container.innerHTML = '<p style="text-align: center; color: #666; padding: 10px;">No active requirements</p>';
                            return;
                        }

                        activeOrders.forEach(order => {
                            const div = document.createElement('div');
                            div.className = 'requirement-item';
                            div.style.borderLeft = '4px solid #e67e22';
                            div.innerHTML = `
                                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                    <div>
                                        <h4>Order #${order.id} - ${order.customer_name}</h4>
                                        <p><strong>Deliver by:</strong> <span style="color: #e67e22; font-weight: bold;">${order.delivery_time || 'ASAP'}</span></p>
                                        <p style="font-size: 0.85rem; color: #555;">Items: ${order.items.map(i => `${i.quantity}x ${i.product_name}`).join(', ')}</p>
                                    </div>
                                    <span class="status ${order.order_status}">${order.order_status}</span>
                                </div>
                            `;
                            container.appendChild(div);
                        });
                    }
                });
        }

        // Notification system
        function updateNotifications() {
            const unreadCount = notifications.filter(n => !n.read).length;
            document.getElementById('notificationCount').textContent = unreadCount;
            document.getElementById('unreadNotificationsCount').textContent = unreadCount;
            
            // Update system notifications
            const systemContainer = document.getElementById('systemNotifications');
            if (systemContainer) {
                systemContainer.innerHTML = '<h3>Recent Notifications</h3>';
                const recentNotifications = notifications.slice(0, 5);
                
                if (recentNotifications.length === 0) {
                    systemContainer.innerHTML += '<p style="text-align: center; color: #666;">No notifications</p>';
                } else {
                    recentNotifications.forEach(notification => {
                        const div = document.createElement('div');
                        div.className = `notification-item ${notification.read ? '' : 'unread'}`;
                        div.onclick = () => markNotificationAsRead(notification.id);
                        div.innerHTML = `
                            <p><strong>${notification.type.toUpperCase()}:</strong> ${notification.message}</p>
                            <small class="time">${notification.time} • From: ${notification.sender}</small>
                        `;
                        systemContainer.appendChild(div);
                    });
                }
            }
        }

        function markNotificationAsRead(id) {
            const notification = notifications.find(n => n.id === id);
            if (notification && !notification.read) {
                notification.read = true;
                localStorage.setItem('adminNotifications', JSON.stringify(notifications));
                updateNotifications();
            }
        }

        function loadAllNotifications() {
            const container = document.getElementById('allNotificationsList');
            container.innerHTML = '';
            
            if (notifications.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No notifications</p>';
                return;
            }
            
            notifications.forEach(notification => {
                const div = document.createElement('div');
                div.className = `notification-item ${notification.read ? '' : 'unread'}`;
                div.onclick = () => markNotificationAsRead(notification.id);
                div.innerHTML = `
                    <p><strong>${notification.type.toUpperCase()}:</strong> ${notification.message}</p>
                    <small class="time">${notification.time} • From: ${notification.sender}</small>
                `;
                container.appendChild(div);
            });
        }

        function loadUsers() {
            const container = document.getElementById('usersListContainer');
            container.innerHTML = '<p style="text-align: center; padding: 20px;">Loading users...</p>';
            
            fetch('admin_api.php?action=get_users')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        container.innerHTML = '';
                        if (data.users.length === 0) {
                            container.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No users found</p>';
                            return;
                        }
                        
                        data.users.forEach(user => {
                            const div = document.createElement('div');
                            div.className = 'menu-item-row';
                            div.innerHTML = `
                                <div class="menu-item-info">
                                    <div class="card-icon" style="font-size: 24px; margin-right: 15px; color: #764ba2;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h4>${user.full_name}</h4>
                                        <p>${user.email}</p>
                                        <small>Registered: ${new Date(user.created_at).toLocaleString()}</small>
                                    </div>
                                </div>
                            `;
                            container.appendChild(div);
                        });
                    } else {
                        container.innerHTML = `<p style="text-align: center; color: red; padding: 20px;">Error: ${data.message}</p>`;
                    }
                });
        }

        function loadFeedback() {
            const container = document.getElementById('feedbackListContainer');
            container.innerHTML = '<p style="text-align: center; padding: 20px;">Loading feedback...</p>';
            
            fetch('admin_api.php?action=get_feedback')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        container.innerHTML = '';
                        if (data.feedback.length === 0) {
                            container.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No feedback yet</p>';
                            return;
                        }
                        
                        data.feedback.forEach(fb => {
                            const div = document.createElement('div');
                            div.className = 'menu-item-row';
                            const stars = '★'.repeat(fb.rating) + '☆'.repeat(5 - fb.rating);
                            div.innerHTML = `
                                <div class="menu-item-info">
                                    <div class="card-icon" style="font-size: 24px; margin-right: 15px; color: #e67e22;">
                                        <i class="fas fa-comment-alt"></i>
                                    </div>
                                    <div>
                                        <h4>${fb.user_name || 'Anonymous'} <span style="color: #f1c40f;">${stars}</span></h4>
                                        <p><strong>Type:</strong> ${fb.feedback_type}</p>
                                        <p>${fb.comments}</p>
                                        <small>Date: ${new Date(fb.created_at).toLocaleString()} | Contact: ${fb.contact_preference}</small>
                                    </div>
                                </div>
                            `;
                            container.appendChild(div);
                        });
                    } else {
                        container.innerHTML = `<p style="text-align: center; color: red; padding: 20px;">Error: ${data.message}</p>`;
                    }
                });
        }

        function loadAdmins() {
            const container = document.getElementById('adminsListContainer');
            container.innerHTML = '<p style="text-align: center; padding: 20px;">Loading admins...</p>';
            
            fetch('admin_api.php?action=get_admins')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        container.innerHTML = '';
                        data.admins.forEach(admin => {
                            const div = document.createElement('div');
                            div.className = 'menu-item-row';
                            div.style.marginBottom = '15px';
                            
                            // Define privileges to toggle
                            const privilegeKeys = [
                                { key: 'addMenu', label: 'Add Menu' },
                                { key: 'editMenu', label: 'Edit Menu' },
                                { key: 'deleteMenu', label: 'Delete Menu' },
                                { key: 'financialAccess', label: 'Finance' },
                                { key: 'manageUsers', label: 'Manage Users' },
                                { key: 'systemControl', label: 'System Control' }
                            ];

                            const isSystem = (currentAdmin.username === 'admin' || currentAdmin.privileges.systemControl);
                            const privHtml = privilegeKeys.map(pk => `
                                <div style="display: flex; align-items: center; gap: 5px; background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 20px; font-size: 12px; cursor: ${isSystem ? 'pointer' : 'default'}; border: 1px solid ${admin.privileges[pk.key] ? '#2ecc71' : '#666'}" 
                                     ${isSystem ? `onclick="toggleAdminPrivilege(${admin.id}, '${pk.key}')"` : ''}>
                                    <i class="fas ${admin.privileges[pk.key] ? 'fa-check-circle' : 'fa-circle'}" style="color: ${admin.privileges[pk.key] ? '#2ecc71' : '#666'}"></i>
                                    ${pk.label}
                                </div>
                            `).join('');

                            div.innerHTML = `
                                <div class="menu-item-info" style="flex: 1;">
                                    <div>
                                        <h4 style="display: flex; align-items: center; gap: 10px;">
                                            ${admin.name} (@${admin.username}) 
                                            <span style="font-size: 10px; background: #764ba2; padding: 2px 8px; border-radius: 10px;">${admin.role}</span>
                                        </h4>
                                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px;">
                                            ${privHtml}
                                        </div>
                                    </div>
                                </div>
                                <div class="menu-item-actions">
                                    ${(admin.username !== 'admin' && isSystem) ? `
                                        <button class="action-btn delete-btn" onclick="deleteAdmin(${admin.id})">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    ` : (admin.username === 'admin' ? '<span style="color: #666; font-size: 12px;">Primary Admin</span>' : '')}
                                </div>
                            `;
                            container.appendChild(div);
                        });
                    }
                });
        }

        function showAddAdminForm() {
            document.getElementById('adminRegistrationModal').classList.add('active');
        }

        function hideAddAdminForm() {
            document.getElementById('adminRegistrationModal').classList.remove('active');
            resetAdminForm();
        }

        function resetAdminForm() {
            document.getElementById('newAdminUsername').value = '';
            document.getElementById('newAdminPassword').value = '';
            document.getElementById('newAdminName').value = '';
            document.getElementById('newAdminRole').value = '';
            
            // Reset checkboxes
            document.getElementById('privAddMenu').checked = true;
            document.getElementById('privEditMenu').checked = true;
            document.getElementById('privDeleteMenu').checked = true;
            document.getElementById('privFinance').checked = false;
            document.getElementById('privUsers').checked = false;
            document.getElementById('privSystem').checked = false;
        }

        function saveAdmin() {
            const username = document.getElementById('newAdminUsername').value;
            const password = document.getElementById('newAdminPassword').value;
            const name = document.getElementById('newAdminName').value;
            const role = document.getElementById('newAdminRole').value;

            if (!username || !password || !name) {
                alert('Please fill in all required fields');
                return;
            }

            const privileges = {
                addMenu: document.getElementById('privAddMenu').checked,
                editMenu: document.getElementById('privEditMenu').checked,
                deleteMenu: document.getElementById('privDeleteMenu').checked,
                financialAccess: document.getElementById('privFinance').checked,
                manageUsers: document.getElementById('privUsers').checked,
                systemControl: document.getElementById('privSystem').checked,
                projectManagement: true // Default for all admins
            };

            fetch('admin_api.php?action=add_admin', {
                method: 'POST',
                body: JSON.stringify({
                    csrf_token: adminCsrfToken,
                    username, password, name, role,
                    privileges: privileges
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    alert('Admin registered successfully!');
                    hideAddAdminForm();
                    loadAdmins();
                } else {
                    alert(data.message);
                }
            });
        }

        function deleteAdmin(id) {
            if (currentAdmin.username !== 'admin' && !currentAdmin.privileges.systemControl) {
                alert('Access Denied: Only System Administrators can remove other admins.');
                return;
            }
            if (confirm('Are you sure you want to remove this administrator?')) {
                fetch('admin_api.php?action=delete_admin', {
                    method: 'POST',
                    body: JSON.stringify({ csrf_token: adminCsrfToken, id: id })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alert('Admin removed');
                        loadAdmins();
                    } else {
                        alert(data.message);
                    }
                });
            }
        }

        function toggleAdminPrivilege(id, privilege) {
            if (currentAdmin.username !== 'admin' && !currentAdmin.privileges.systemControl) {
                alert('Access Denied: Only System Administrators can modify privileges.');
                return;
            }
            // First fetch current admins to get the object
            fetch('admin_api.php?action=get_admins')
            .then(r => r.json())
            .then(data => {
                const admin = data.admins.find(a => a.id == id);
                if (admin) {
                     admin.privileges[privilege] = !admin.privileges[privilege];
                     
                     fetch('admin_api.php?action=update_admin_privileges', {
                         method: 'POST',
                         body: JSON.stringify({
                             csrf_token: adminCsrfToken,
                             id: id,
                             privileges: admin.privileges
                         })
                     })
                     .then(r => r.json())
                     .then(d => {
                         if (d.success) {
                             loadAdmins();
                             // If toggling own privileges, might need reload
                             if (id == currentAdmin.id) {
                                 alert('Your privileges have been updated. Page will reload.');
                                 location.reload();
                             }
                         }
                     });
                }
            });
        }

        // Messages system
        function updateMessages() {
            const unreadMessages = messages.filter(m => 
                (m.receiver === currentAdmin.name || m.receiverType === currentAdmin.type) && !m.read
            ).length;
            document.getElementById('unreadMessagesCount').textContent = unreadMessages;
        }

        function loadMessages() {
            const container = document.getElementById('messageList');
            container.innerHTML = '';
            
            // Get messages for current admin
            const userMessages = messages.filter(m => 
                m.receiver === currentAdmin.name || m.receiverType === currentAdmin.type ||
                m.sender === currentAdmin.name || m.senderType === currentAdmin.type
            ).sort((a, b) => b.timestamp - a.timestamp);
            
            if (userMessages.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666; padding: 20px;">No messages available</p>';
                return;
            }
            
            userMessages.forEach(message => {
                const isUnread = !message.read && (message.receiver === currentAdmin.name || message.receiverType === currentAdmin.type);
                const isSent = message.sender === currentAdmin.name || message.senderType === currentAdmin.type;
                const isSeen = message.seen;
                
                const div = document.createElement('div');
                div.className = `message-item ${isUnread ? 'unread' : ''}`;
                div.onclick = () => showMessageDetails(message.id);
                div.innerHTML = `
                    <div class="message-sender">
                        ${isSent ? 'To: ' + message.receiver : 'From: ' + message.sender}
                    </div>
                    <div class="message-preview">${message.subject}</div>
                    <div class="message-time">${new Date(message.time).toLocaleString()}</div>
                    <div class="message-status ${isSeen ? 'seen' : 'sent'}">
                        ${isSeen ? 'Seen' : 'Sent'}
                    </div>
                `;
                container.appendChild(div);
            });
        }

        function showMessageDetails(id) {
            const message = messages.find(m => m.id === id);
            if (message) {
                // Mark as read if receiver
                if ((message.receiver === currentAdmin.name || message.receiverType === currentAdmin.type) && !message.read) {
                    message.read = true;
                    message.seen = true;
                    localStorage.setItem('adminMessages', JSON.stringify(messages));
                    updateMessages();
                    loadMessages();
                }
                
                alert(`Subject: ${message.subject}\n\nFrom: ${message.sender}\nTo: ${message.receiver}\n\n${message.content}\n\nStatus: ${message.seen ? 'Seen' : 'Sent'}`);
            }
        }

        function showComposeModal() {
            document.getElementById('messageModal').classList.add('active');
        }

        function hideComposeModal() {
            document.getElementById('messageModal').classList.remove('active');
            // Clear form
            document.getElementById('composeRecipient').value = '';
            document.getElementById('composeSubject').value = '';
            document.getElementById('composeContent').value = '';
        }

        function sendComposedMessage() {
            const recipientType = document.getElementById('composeRecipient').value;
            const subject = document.getElementById('composeSubject').value;
            const content = document.getElementById('composeContent').value;
            
            if (!recipientType || !subject || !content) {
                alert('Please fill all fields');
                return;
            }

            // Check permission
            if (recipientType === 'all' && !currentAdmin.privileges.messageAll) {
                alert('You do not have permission to message all admins.');
                return;
            }

            let recipients = [];
            if (recipientType === 'all') {
                recipients = ['system', 'finance', 'project'];
            } else {
                recipients = [recipientType];
            }

            // Create messages for each recipient
            recipients.forEach(recType => {
                const admin = adminCredentials[recType];
                const newMessage = {
                    id: messages.length + 1,
                    sender: currentAdmin.name,
                    senderType: currentAdmin.type,
                    receiver: admin.name,
                    receiverType: recType,
                    subject: subject,
                    content: content,
                    time: new Date().toISOString(),
                    read: false,
                    seen: false,
                    timestamp: new Date().getTime()
                };
                messages.push(newMessage);
            });

            localStorage.setItem('adminMessages', JSON.stringify(messages));
            
            // Create notification
            const newNotification = {
                id: notifications.length + 1,
                type: 'system',
                message: `New message from ${currentAdmin.name}: ${subject}`,
                time: 'Just now',
                read: false,
                sender: currentAdmin.name,
                timestamp: new Date().getTime()
            };
            notifications.unshift(newNotification);
            localStorage.setItem('adminNotifications', JSON.stringify(notifications));
            
            updateMessages();
            updateNotifications();
            hideComposeModal();
            alert('Message sent successfully!');
        }

        // Settings functions
        function loadSettings() {
            // Load profile
            document.getElementById('profileName').value = currentAdmin.name;
            document.getElementById('profileEmail').value = currentAdmin.email;
            document.getElementById('profilePhone').value = currentAdmin.phone;
            document.getElementById('profileDepartment').value = currentAdmin.department;
            
            // Load avatar preview
            const avatarPreview = document.getElementById('avatarPreview');
            if (currentAdmin.avatar) {
                avatarPreview.innerHTML = `<img src="${currentAdmin.avatar}" alt="${currentAdmin.name}">`;
            }
            
            // Load privileges
            loadPrivileges();
            
            // Setup settings tabs
            document.querySelectorAll('.settings-tab').forEach(tab => {
                tab.addEventListener('click', function() {
                    document.querySelectorAll('.settings-tab').forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    document.querySelectorAll('.settings-tab-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    
                    const tabId = this.dataset.tab + 'Tab';
                    document.getElementById(tabId).classList.add('active');
                });
            });
        }

        function loadPrivileges() {
            const container = document.getElementById('privilegeList');
            container.innerHTML = '';
            
            const privileges = [
                { id: 'systemControl', name: 'System Control', description: 'Access to system administration' },
                { id: 'financialAccess', name: 'Financial Access', description: 'Access to financial data and reports' },
                { id: 'projectManagement', name: 'Project Management', description: 'Manage projects and menu items' },
                { id: 'userManagement', name: 'User Management', description: 'Manage user accounts and permissions' },
                { id: 'settingsAccess', name: 'Settings Access', description: 'Access to system settings' },
                { id: 'messageAll', name: 'Message All Users', description: 'Send messages to all users' },
                { id: 'addMenu', name: 'Add Menu Items', description: 'Add new items to menu' },
                { id: 'deleteMenu', name: 'Delete Menu Items', description: 'Remove items from menu' },
                { id: 'generateReports', name: 'Generate Reports', description: 'Create financial reports' },
                { id: 'manageUsers', name: 'Manage Users', description: 'Add/remove users' },
                { id: 'viewAllMessages', name: 'View All Messages', description: 'See all messages between admins' }
            ];
            
            privileges.forEach(privilege => {
                const div = document.createElement('div');
                div.className = 'privilege-item';
                div.innerHTML = `
                    <input type="checkbox" id="priv_${privilege.id}" 
                           ${currentAdmin.privileges[privilege.id] ? 'checked' : ''}
                           ${currentAdmin.type !== 'system' ? 'disabled' : ''}>
                    <div>
                        <strong>${privilege.name}</strong>
                        <small style="display: block; color: #666;">${privilege.description}</small>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        function savePrivileges() {
            if (currentAdmin.type !== 'system') {
                alert('Only System Admin can modify privileges.');
                return;
            }
            
            const privileges = {};
            document.querySelectorAll('#privilegeList input[type="checkbox"]').forEach(input => {
                const privilegeId = input.id.replace('priv_', '');
                privileges[privilegeId] = input.checked;
            });
            
            // Update all admins' privileges
            Object.keys(adminCredentials).forEach(role => {
                adminCredentials[role].privileges = {
                    ...adminCredentials[role].privileges,
                    ...privileges
                };
            });
            
            // Update current admin privileges
            currentAdmin.privileges = adminCredentials[currentAdmin.type].privileges;
            
            // Save to localStorage
            localStorage.setItem('adminSession', JSON.stringify(currentAdmin));
            
            // Update dashboard
            updateDashboard();
            
            alert('Privileges saved successfully!');
        }

        function uploadAvatar(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentAdmin.avatar = e.target.result;
                    adminCredentials[currentAdmin.type].avatar = e.target.result;
                    
                    // Update display
                    document.getElementById('adminAvatar').innerHTML = `<img src="${e.target.result}" alt="${currentAdmin.name}">`;
                    document.getElementById('avatarPreview').innerHTML = `<img src="${e.target.result}" alt="${currentAdmin.name}">`;
                    
                    // Save to localStorage
                    localStorage.setItem('adminSession', JSON.stringify(currentAdmin));
                    
                    alert('Avatar updated successfully!');
                };
                reader.readAsDataURL(file);
            }
        }

        function updateProfile() {
            const name = document.getElementById('profileName').value;
            const email = document.getElementById('profileEmail').value;
            const phone = document.getElementById('profilePhone').value;
            
            if (!name || !email || !phone) {
                alert('Please fill all fields');
                return;
            }
            
            // Update current admin
            currentAdmin.name = name;
            currentAdmin.email = email;
            currentAdmin.phone = phone;
            
            // Update in admin credentials
            adminCredentials[currentAdmin.type].name = name;
            adminCredentials[currentAdmin.type].email = email;
            adminCredentials[currentAdmin.type].phone = phone;
            
            // Save to localStorage
            localStorage.setItem('adminSession', JSON.stringify(currentAdmin));
            
            // Update display
            document.getElementById('currentAdminName').textContent = name;
            
            alert('Profile updated successfully!');
        }

        function changePassword() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (currentPassword !== adminCredentials[currentAdmin.type].password) {
                alert('Current password is incorrect');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                alert('New passwords do not match');
                return;
            }
            
            if (newPassword.length < 6) {
                alert('New password must be at least 6 characters long');
                return;
            }
            
            // Update password
            adminCredentials[currentAdmin.type].password = newPassword;
            currentAdmin.password = newPassword;
            
            // Clear fields
            document.getElementById('currentPassword').value = '';
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            
            alert('Password changed successfully!');
        }

        function loadOrders() {
            const container = document.getElementById('ordersListContainer');
            container.innerHTML = '<p style="text-align: center; padding: 20px;">Loading orders...</p>';
            
            fetch('admin_api.php?action=get_orders')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        displayOrders(data.orders);
                    } else {
                        container.innerHTML = `<p style="text-align: center; color: red;">${data.message}</p>`;
                    }
                });
        }

        function displayOrders(orders) {
            const container = document.getElementById('ordersListContainer');
            container.innerHTML = '';
            
            if (orders.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666;">No orders found</p>';
                return;
            }

            orders.forEach(order => {
                const itemsHtml = order.items.map(item => `
                    <div style="font-size: 0.9rem; color: #555; margin-left: 20px;">
                        • ${item.product_name} x ${item.quantity} (${item.price_per_unit} ETB)
                    </div>
                `).join('');

                const div = document.createElement('div');
                div.className = 'menu-item-row';
                div.style.flexDirection = 'column';
                div.style.alignItems = 'flex-start';
                div.style.gap = '10px';
                div.innerHTML = `
                    <div style="width: 100%; display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h4 style="color: #764ba2;">Order #${order.id} - ${order.customer_name}</h4>
                            <p style="font-size: 0.8rem; color: #888; margin-bottom: 5px;"><i class="fas fa-clock"></i> Ordered at: ${new Date(order.created_at).toLocaleString()}</p>
                            <p style="font-size: 0.85rem; color: #e67e22; margin-bottom: 5px; font-weight: bold; background: #fff4e5; padding: 2px 8px; border-radius: 4px; display: inline-block;"><i class="fas fa-truck"></i> Delivery: ${order.delivery_time || 'ASAP'}</p>
                            <p style="font-size: 0.9rem; font-weight: bold; color: #333;"><i class="fas fa-phone"></i> ${order.customer_phone}</p>
                            <p style="font-size: 0.8rem; color: #666;"><i class="fas fa-map-marker-alt"></i> ${order.delivery_address}</p>
                        </div>
                        <div class="menu-item-actions">
                            ${order.order_status === 'pending' ? `
                                <button class="action-btn edit-btn" onclick="updateOrderStatus(${order.id}, 'processing')">
                                    <i class="fas fa-check"></i> Accept Order
                                </button>
                            ` : `<span class="status ${order.order_status}" style="padding: 5px 10px; border-radius: 5px; font-weight: bold;">${order.order_status.toUpperCase()}</span>`}
                            <button class="action-btn edit-btn" onclick="updateOrderStatus(${order.id}, 'cancelled')">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button class="action-btn delete-btn" onclick="deleteOrderWithUndo(${order.id})" style="background: #e74c3c; color: white;">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </div>
                    </div>
                    <div style="width: 100%; background: #f9f9f9; padding: 10px; border-radius: 8px;">
                        <div style="font-weight: bold; margin-bottom: 5px;">Order Items:</div>
                        ${itemsHtml}
                        <div style="margin-top: 10px; font-weight: bold; border-top: 1px solid #eee; padding-top: 5px; text-align: right;">
                            Total: ${order.total_amount} ETB
                        </div>
                    </div>
                `;
                container.appendChild(div);
            });
        }

        // History for Undo/Redo
        let orderActionHistory = [];
        let orderRedoStack = [];

        function pushToHistory(action) {
            orderActionHistory.push(action);
            orderRedoStack = []; // Clear redo on new action
            updateHistoryButtons();
        }

        function updateHistoryButtons() {
            document.getElementById('undoBtn').disabled = orderActionHistory.length === 0;
            document.getElementById('redoBtn').disabled = orderRedoStack.length === 0;
        }

        function undoOrderAction() {
            if (orderActionHistory.length === 0) return;
            const action = orderActionHistory.pop();
            orderRedoStack.push(action);
            
            if (action.type === 'status') {
                performUpdateStatus(action.orderId, action.oldStatus, false);
            } else if (action.type === 'delete') {
                performRestoreOrder(action.orderId);
            }
            updateHistoryButtons();
        }

        function redoOrderAction() {
            if (orderRedoStack.length === 0) return;
            const action = orderRedoStack.pop();
            orderActionHistory.push(action);
            
            if (action.type === 'status') {
                performUpdateStatus(action.orderId, action.newStatus, false);
            } else if (action.type === 'delete') {
                performDeleteOrder(action.orderId, false);
            }
            updateHistoryButtons();
        }

        function updateOrderStatus(orderId, status) {
            // Get current status first for history
            fetch('admin_api.php?action=get_orders')
                .then(r => r.json())
                .then(data => {
                    const order = data.orders.find(o => o.id == orderId);
                    if (order) {
                        const oldStatus = order.order_status;
                        if (oldStatus !== status) {
                            pushToHistory({ type: 'status', orderId, oldStatus, newStatus: status });
                            performUpdateStatus(orderId, status, true);
                        }
                    }
                });
        }

        function performUpdateStatus(orderId, status, showNotif) {
            fetch('admin_api.php?action=update_order_status', {
                method: 'POST',
                body: JSON.stringify({ csrf_token: adminCsrfToken, order_id: orderId, status: status })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (showNotif) showNotification(`Order #${orderId} state updated to ${status}`, 'success');
                    loadOrders();
                    
                    if (status === 'processing') {
                         fetch('admin_api.php?action=mark_order_read', {
                            method: 'POST',
                            body: JSON.stringify({ csrf_token: adminCsrfToken, order_id: orderId })
                        });
                    }
                }
            });
        }

        function deleteOrderWithUndo(orderId) {
            if (confirm(`Move Order #${orderId} to trash? (You can undo this)`)) {
                pushToHistory({ type: 'delete', orderId });
                performDeleteOrder(orderId, true);
            }
        }

        function performDeleteOrder(orderId, showNotif) {
            fetch('admin_api.php?action=delete_order', {
                method: 'POST',
                body: JSON.stringify({ csrf_token: adminCsrfToken, order_id: orderId })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    if (showNotif) showNotification(`Order #${orderId} moved to trash`, 'error');
                    loadOrders();
                } else {
                    alert(data.message);
                }
            });
        }

        function performRestoreOrder(orderId) {
            fetch('admin_api.php?action=restore_order', {
                method: 'POST',
                body: JSON.stringify({ csrf_token: adminCsrfToken, order_id: orderId })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showNotification(`Order #${orderId} restored`, 'success');
                    loadOrders();
                } else {
                    alert(data.message);
                }
            });
        }

        function hardDeleteOrder(orderId) {
            // Keeping this as a legacy function if needed, 
            // but the UI now calls deleteOrderWithUndo
            deleteOrderWithUndo(orderId);
        }

        // Order Polling
        let newOrdersAudio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
        
        function pollNewOrders() {
            fetch('admin_api.php?action=get_new_orders')
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.orders.length > 0) {
                        const count = data.orders.length;
                        document.getElementById('newOrdersCount').textContent = count;
                        document.getElementById('newOrdersCount').style.display = 'block';
                        
                        // Play sound and show notification
                        newOrdersAudio.play().catch(e => console.log("Audio play failed: ", e));
                        showNotification(`You have ${count} new order(s)!`, 'warning');
                        
                        // If we are in orders section, reload
                        if (document.getElementById('ordersSection').classList.contains('active')) {
                            loadOrders();
                        }
                    } else {
                        document.getElementById('newOrdersCount').style.display = 'none';
                    }
                });
        }

        // Start polling every 5 seconds
        setInterval(pollNewOrders, 5000);

        function showNotification(msg, type) {
            // Check if alert function exists, else fallback
            if (typeof alert === 'function') {
                // For now just alert or log, since we don't have a toast system in admin.php yet
                console.log(`[Notification] ${type}: ${msg}`);
            }
        }

        // Check for existing session on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedSession = localStorage.getItem('adminSession');
            if (savedSession) {
                try {
                    currentAdmin = JSON.parse(savedSession);
                    if (currentAdmin && adminCredentials[currentAdmin.type]) {
                        // Refresh privileges from source of truth to ensure updates are applied
                        currentAdmin.privileges = adminCredentials[currentAdmin.type].privileges;
                        localStorage.setItem('adminSession', JSON.stringify(currentAdmin));

                        document.getElementById('loginScreen').classList.add('hidden');
                        document.getElementById('dashboard').classList.add('active');
                        updateDashboard();
                        loadMenuItems();
                        loadRequirements();
                        updateNotifications();
                        if (currentAdmin.privileges.financialAccess) {
                            updateFinancialData();
                        }
                        updateMessages();
                        loadSettings();
                        updateSystemDashboard();
                        pollNewOrders(); // Initial poll
                    }
                } catch (e) {
                    localStorage.removeItem('adminSession');
                }
            }

            // Auto-focus username field
            document.getElementById('username').focus();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'l' && currentAdmin) {
                logout();
            }
            if (e.key === 'Escape' && currentAdmin) {
                if (document.getElementById('messageModal').classList.contains('active')) {
                    hideComposeModal();
                } else {
                    document.querySelector('.menu-item[data-section="overview"]').click();
                }
            }
        });

        function toggleNotifications() {
            document.querySelector('.menu-item[data-section="notifications"]').click();
        }
    </script>
</body>
</html>