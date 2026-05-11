<?php
require_once 'db_connect.php';

// Admin credentials to insert with hashed passwords
$admins = [
    [
        'username' => 'admin',
        'password' => 'admin123',
        'name' => 'System Admin',
        'role' => 'System Administrator',
        'privileges' => json_encode([
            'systemControl' => true,
            'financialAccess' => false,
            'projectManagement' => true,
            'userManagement' => true,
            'settingsAccess' => true,
            'messageAll' => true,
            'addMenu' => true,
            'editMenu' => true,
            'deleteMenu' => true,
            'generateReports' => true,
            'manageUsers' => true,
            'viewAllMessages' => true
        ]),
        'avatar' => 'https://ui-avatars.com/api/?name=System+Admin&background=764ba2&color=fff&size=128'
    ],
    [
        'username' => 'finance',
        'password' => 'finance123',
        'name' => 'Financial Admin',
        'role' => 'Financial Controller',
        'privileges' => json_encode([
            'systemControl' => false,
            'financialAccess' => true,
            'projectManagement' => false,
            'userManagement' => false,
            'settingsAccess' => false,
            'messageAll' => false,
            'addMenu' => false,
            'editMenu' => false,
            'deleteMenu' => false,
            'generateReports' => true,
            'manageUsers' => false,
            'viewAllMessages' => false
        ]),
        'avatar' => 'https://ui-avatars.com/api/?name=Financial+Admin&background=2ecc71&color=fff&size=128'
    ],
    [
        'username' => 'manager',
        'password' => 'manager123',
        'name' => 'Project Manager',
        'role' => 'Project Manager',
        'privileges' => json_encode([
            'systemControl' => false,
            'financialAccess' => false,
            'projectManagement' => true,
            'userManagement' => false,
            'settingsAccess' => false,
            'messageAll' => false,
            'addMenu' => true,
            'editMenu' => true,
            'deleteMenu' => true,
            'generateReports' => false,
            'manageUsers' => false,
            'viewAllMessages' => false
        ]),
        'avatar' => 'https://ui-avatars.com/api/?name=Project+Manager&background=e74c3c&color=fff&size=128'
    ]
];

try {
    // Clear existing admins
    $conn->exec("DELETE FROM admins");
    echo "Cleared existing admins.\n";
    
    // Insert admins with hashed passwords
    $stmt = $conn->prepare("INSERT INTO admins (username, password, name, role, privileges, avatar) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($admins as $admin) {
        $hashedPassword = password_hash($admin['password'], PASSWORD_DEFAULT);
        $stmt->execute([
            $admin['username'],
            $hashedPassword,
            $admin['name'],
            $admin['role'],
            $admin['privileges'],
            $admin['avatar']
        ]);
        echo "Inserted admin: {$admin['username']} (password: {$admin['password']})\n";
    }
    
    echo "\nAdmin accounts created successfully!\n\n";
    echo "Login Credentials:\n";
    echo "==================\n";
    echo "1. System Admin:\n";
    echo "   Username: admin\n";
    echo "   Password: admin123\n\n";
    echo "2. Financial Admin:\n";
    echo "   Username: finance\n";
    echo "   Password: finance123\n\n";
    echo "3. Project Manager:\n";
    echo "   Username: manager\n";
    echo "   Password: manager123\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
