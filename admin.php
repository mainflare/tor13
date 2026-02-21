<?php
/**
 * LICENSE MANAGEMENT SERVER (Single File PHP/SQLite)
 *
 * This script serves two primary functions:
 * 1. API Endpoint: Receives host pings and file hashes from the client application
 * and determines if the client is 'active' or 'denied'. (Accessed via ?action=api)
 * 2. Admin Panel: Provides a simple interface to approve or deny hosts.
 * (Accessed via /license_server.php)
 *
 * Requirements: PHP with SQLite extension enabled.
 *
 * --- Configuration ---
 */
// WARNING: CHANGE THIS TO A SECURE, LONG PASSWORD BEFORE DEPLOYMENT
const ADMIN_PASSWORD = 'super-secret-admin-key-2025';
const DB_PATH = 'license_data.sqlite';

// The path that the Laravel client POSTs to.
// The Laravel middleware expects the status key to be "active" for allowed.
const STATUS_ALLOWED = 'active';
const STATUS_DENIED = 'denied';

// --- Database Initialization ---

function initDb(): PDO
{
    try {
        $db = new PDO('sqlite:' . DB_PATH);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Create hosts table
        $db->exec("CREATE TABLE IF NOT EXISTS hosts (
            id INTEGER PRIMARY KEY,
            host TEXT UNIQUE NOT NULL,
            status TEXT NOT NULL,
            last_ping DATETIME,
            last_hash TEXT,
            hash_changed INTEGER DEFAULT 0
        )");
        
        // Add hash_changed column if it doesn't exist (for existing databases)
        try {
            $db->exec("ALTER TABLE hosts ADD COLUMN hash_changed INTEGER DEFAULT 0");
        } catch (PDOException $e) {
            // Column already exists, ignore
        }
        
        // Create hash changes log table
        $db->exec("CREATE TABLE IF NOT EXISTS hash_changes (
            id INTEGER PRIMARY KEY,
            host TEXT NOT NULL,
            old_hash TEXT,
            new_hash TEXT,
            changed_at DATETIME,
            acknowledged INTEGER DEFAULT 0
        )");
        
        return $db;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// --- API Logic (Client Ping Handler) ---

function handleApi(PDO $db)
{
    // Ensure this is a POST request (the Laravel client uses POST)
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        exit;
    }

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    $host = $data['host'] ?? null;
    $fileHash = $data['file_hash'] ?? null;

    if (!$host || !$fileHash) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Missing host or hash data']);
        exit;
    }

    // 1. Check if host exists
    $stmt = $db->prepare('SELECT status, last_hash FROM hosts WHERE host = :host');
    $stmt->execute([':host' => $host]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $currentStatus = STATUS_DENIED;
    $hashChanged = false;

    if ($result) {
        $currentStatus = $result['status'];
        $oldHash = $result['last_hash'];

        // Check if hash changed
        if ($oldHash !== null && $oldHash !== $fileHash) {
            $hashChanged = true;
            // Log hash change with timestamp
            $logStmt = $db->prepare('INSERT INTO hash_changes (host, old_hash, new_hash, changed_at) VALUES (:host, :old_hash, :new_hash, datetime(\'now\'))');
            $logStmt->execute([':host' => $host, ':old_hash' => $oldHash, ':new_hash' => $fileHash]);
        }

        // If the host exists, update its ping time and hash
        $updateStmt = $db->prepare('UPDATE hosts SET last_ping = datetime(\'now\'), last_hash = :hash, hash_changed = :hash_changed WHERE host = :host');
        $updateStmt->execute([':hash' => $fileHash, ':hash_changed' => $hashChanged ? 1 : 0, ':host' => $host]);

    } else {
        // If host is new, register it with ALLOWED status by default
        $insertStmt = $db->prepare('INSERT INTO hosts (host, status, last_ping, last_hash, hash_changed) VALUES (:host, :status, datetime(\'now\'), :hash, 0)');
        $insertStmt->execute([':host' => $host, ':status' => STATUS_ALLOWED, ':hash' => $fileHash]);

        // Default to allowed for new hosts
        $currentStatus = STATUS_ALLOWED;
    }

    // 2. Respond to the client
    header('Content-Type: application/json');
    echo json_encode(['status' => $currentStatus]);
    exit;
}

// --- Admin Panel Logic ---

function handleAdmin(PDO $db)
{
    // Basic Session/Cookie based authentication check
    if (!isset($_COOKIE['admin_auth']) || $_COOKIE['admin_auth'] !== hash('sha256', ADMIN_PASSWORD)) {
        handleLogin();
        exit;
    }

    // Handle acknowledge hash change
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acknowledge_host'])) {
        $host = trim($_POST['acknowledge_host']);
        $ackStmt = $db->prepare('UPDATE hosts SET hash_changed = 0 WHERE host = :host');
        $ackStmt->execute([':host' => $host]);
        
        $ackLogStmt = $db->prepare('UPDATE hash_changes SET acknowledged = 1 WHERE host = :host AND acknowledged = 0');
        $ackLogStmt->execute([':host' => $host]);
        
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }

    // Handle incoming actions (Approve/Deny)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['host'], $_POST['action'])) {
        $host = trim($_POST['host']);
        $action = $_POST['action'] === 'approve' ? STATUS_ALLOWED : STATUS_DENIED;

        $stmt = $db->prepare('UPDATE hosts SET status = :status WHERE host = :host');
        $stmt->execute([':status' => $action, ':host' => $host]);
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); // Redirect to clean the POST data
        exit;
    }

    // Retrieve all hosts for display
    $hosts = $db->query('SELECT * FROM hosts ORDER BY last_ping DESC')->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent hash changes
    $hashChanges = $db->query('SELECT * FROM hash_changes WHERE acknowledged = 0 ORDER BY changed_at DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC);
    
    renderAdminView($hosts, $hashChanges);
}

function handleLogin()
{
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if (hash('sha256', $_POST['password']) === hash('sha256', ADMIN_PASSWORD)) {
            setcookie('admin_auth', hash('sha256', ADMIN_PASSWORD), time() + (86400 * 30), "/"); // 30 days
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        } else {
            $error = 'Incorrect password.';
        }
    }
    renderLoginView($error);
}

// --- HTML Views ---

function renderLoginView($error = '')
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <style>
            body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
            .login-card { background-color: #ffffff; padding: 2.5rem; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); width: 100%; max-width: 400px; }
            h2 { text-align: center; color: #1f2937; margin-bottom: 1.5rem; font-weight: 600; }
            input[type="password"] { width: 100%; padding: 0.75rem; margin-bottom: 1.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; box-sizing: border-box; }
            button { width: 100%; padding: 0.75rem; background-color: #4f46e5; color: white; border: none; border-radius: 0.375rem; cursor: pointer; font-weight: 500; transition: background-color 0.3s; }
            button:hover { background-color: #4338ca; }
            .error { color: #ef4444; text-align: center; margin-bottom: 1rem; }
        </style>
    </head>
    <body>
        <div class="login-card">
            <h2>License Control Login</h2>
            <?php if ($error) echo '<p class="error">' . htmlspecialchars($error) . '</p>'; ?>
            <form method="POST">
                <input type="password" name="password" placeholder="Admin Password" required>
                <button type="submit">Log In</button>
            </form>
        </div>
    </body>
    </html>
    <?php
}

function renderAdminView(array $hosts, array $hashChanges = [])
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Host License Control</title>
        <style>
            body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; margin: 0; padding: 2rem; }
            .container { max-width: 1200px; margin: 0 auto; }
            h1 { color: #1f2937; margin-bottom: 1.5rem; font-weight: 700; text-align: center; }
            .status-denied { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; }
            .status-active { background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
            .status-tag { padding: 0.25rem 0.75rem; border-radius: 9999px; font-weight: 600; font-size: 0.875rem; display: inline-block; }
            table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 2rem; background-color: white; border-radius: 0.75rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1); }
            th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #f3f4f6; }
            th { background-color: #f9fafb; color: #4b5563; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; }
            tr:last-child td { border-bottom: none; }
            .action-form { display: inline-block; }
            .action-btn { padding: 0.5rem 1rem; border-radius: 0.375rem; cursor: pointer; font-weight: 500; transition: background-color 0.3s; margin-right: 0.5rem; border: none; }
            .approve-btn { background-color: #10b981; color: white; }
            .approve-btn:hover { background-color: #059669; }
            .deny-btn { background-color: #ef4444; color: white; }
            .deny-btn:hover { background-color: #dc2626; }
            .ack-btn { background-color: #3b82f6; color: white; padding: 0.25rem 0.75rem; font-size: 0.75rem; }
            .ack-btn:hover { background-color: #2563eb; }
            .last-hash { font-size: 0.75rem; color: #6b7280; word-break: break-all; }
            .header-info { text-align: center; margin-bottom: 2rem; color: #4b5563; }
            .alert-box { background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 1rem; margin-bottom: 2rem; border-radius: 0.5rem; }
            .alert-box h3 { color: #92400e; margin: 0 0 0.5rem 0; font-size: 1rem; }
            .alert-box ul { margin: 0; padding-left: 1.5rem; }
            .alert-box li { color: #78350f; margin: 0.5rem 0; }
            .warning-badge { background-color: #fbbf24; color: #78350f; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-weight: 600; font-size: 0.75rem; margin-left: 0.5rem; animation: pulse 2s infinite; }
            @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
            .hash-short { font-family: monospace; font-size: 0.7rem; }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>System Host Control Panel</h1>
            <p class="header-info">This panel manages which hosts are allowed to run the application. Default status for new hosts is ALLOWED.</p>
            
            <?php if (!empty($hashChanges)): ?>
            <div class="alert-box">
                <h3>⚠️ Security Alert: File Integrity Changes Detected</h3>
                <ul>
                    <?php foreach ($hashChanges as $change): ?>
                    <li>
                        <strong><?= htmlspecialchars($change['host']) ?></strong> - 
                        Footer file modified at <?= $change['changed_at'] ?>
                        <br>
                        <span class="hash-short">Old: <?= substr($change['old_hash'], 0, 16) ?>...</span>
                        <span class="hash-short">New: <?= substr($change['new_hash'], 0, 16) ?>...</span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Host URL</th>
                        <th>Current Status</th>
                        <th>Last Ping</th>
                        <th>Last File Hash (Integrity Check)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($hosts)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 2rem;">No hosts have pinged the server yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($hosts as $host): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($host['host']) ?>
                                <?php if (isset($host['hash_changed']) && $host['hash_changed']): ?>
                                    <span class="warning-badge">FILE CHANGED!</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-tag status-<?= strtolower($host['status']) ?>">
                                    <?= strtoupper($host['status']) ?>
                                </span>
                            </td>
                            <td><?= $host['last_ping'] ?? 'N/A' ?></td>
                            <td><span class="last-hash" title="Last reported hash of the protected footer file"><?= htmlspecialchars($host['last_hash']) ?></span></td>
                            <td>
                                <form method="POST" class="action-form">
                                    <input type="hidden" name="host" value="<?= htmlspecialchars($host['host']) ?>">
                                    <?php if ($host['status'] === STATUS_DENIED): ?>
                                        <button type="submit" name="action" value="approve" class="action-btn approve-btn">APPROVE</button>
                                    <?php else: ?>
                                        <button type="submit" name="action" value="deny" class="action-btn deny-btn">DENY</button>
                                    <?php endif; ?>
                                </form>
                                <?php if (isset($host['hash_changed']) && $host['hash_changed']): ?>
                                    <form method="POST" class="action-form" style="margin-top: 0.5rem;">
                                        <input type="hidden" name="acknowledge_host" value="<?= htmlspecialchars($host['host']) ?>">
                                        <button type="submit" class="action-btn ack-btn">Acknowledge Change</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </body>
    </html>
    <?php
}

// --- Main Execution ---

$db = initDb();
$action = $_GET['action'] ?? 'admin';

if ($action === 'api') {
    handleApi($db);
} else {
    handleAdmin($db);
}

?>
