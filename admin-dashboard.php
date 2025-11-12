<?php
// Admin Dashboard Backend for CodeNova (MySQL Version)
session_start();

// ✅ Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
  http_response_code(401);
  header('Content-Type: application/json');
  echo json_encode(['error' => 'Unauthorized']);
  exit;
}

// ✅ Database connection
include 'db_connect.php';
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'Database connection failed']);
  exit;
}

header('Content-Type: application/json');

// 🧠 Helper: sanitize output
function esc($value) {
  return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ✅ Handle API GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['api'])) {
  $api = $_GET['api'];

  // 1️⃣ Get submissions list
  if ($api === 'submissions') {
    $result = $conn->query("SELECT * FROM contact_submissions ORDER BY submitted_at DESC");
    $submissions = [];
    while ($row = $result->fetch_assoc()) {
      $row['status'] = $row['status'] ?? 'new'; // default
      
      // Convert files from comma-separated string to array
      if (!empty($row['files'])) {
        $row['files'] = array_filter(explode(',', $row['files'])); // Split and remove empty values
        $row['files'] = array_values($row['files']); // Re-index array
      } else {
        $row['files'] = []; // Empty array if no files
      }
      
      // Ensure timestamp field exists (use submitted_at if timestamp doesn't exist)
      if (empty($row['timestamp']) && !empty($row['submitted_at'])) {
        $row['timestamp'] = $row['submitted_at'];
      }
      
      $submissions[] = $row;
    }
    echo json_encode($submissions);
    exit;
  }

  // 2️⃣ Get statistics
  if ($api === 'stats') {
    $stats = [
      'total' => 0,
      'new' => 0,
      'read' => 0,
      'archived' => 0
    ];
    $query = "SELECT status, COUNT(*) AS count FROM contact_submissions GROUP BY status";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
      $status = $row['status'] ?? 'new';
      $stats['total'] += $row['count'];
      if (isset($stats[$status])) {
        $stats[$status] = $row['count'];
      }
    }
    echo json_encode($stats);
    exit;
  }

  // 3️⃣ Get settings
  if ($api === 'settings') {
    $settingsFile = __DIR__ . '/admin-settings.json';
    $defaultSettings = [
      'autoDeleteDays' => 90,
      'emailNotifications' => true,
      'refreshRate' => 30,
      'itemsPerPage' => 10,
      'autoArchiveDays' => 30,
      'autoMarkAsRead' => true,
      'notificationSound' => false
    ];
    if (file_exists($settingsFile)) {
      $json = file_get_contents($settingsFile);
      $userSettings = json_decode($json, true) ?? [];
      $settings = array_merge($defaultSettings, $userSettings);
    } else {
      $settings = $defaultSettings;
    }
    echo json_encode($settings);
    exit;
  }
}

// ✅ Handle API POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $action = $_POST['action'];

  // 1️⃣ Update settings
  if ($action === 'update_settings') {
    $settingsFile = __DIR__ . '/admin-settings.json';
    $settings = [
      'autoDeleteDays' => (int)($_POST['autoDeleteDays'] ?? 90),
      'emailNotifications' => $_POST['emailNotifications'] === 'true',
      'refreshRate' => (int)($_POST['refreshRate'] ?? 30),
      'itemsPerPage' => (int)($_POST['itemsPerPage'] ?? 10),
      'autoArchiveDays' => (int)($_POST['autoArchiveDays'] ?? 30),
      'autoMarkAsRead' => $_POST['autoMarkAsRead'] === 'true',
      'notificationSound' => $_POST['notificationSound'] === 'true'
    ];
    file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
    exit;
  }

  // 2️⃣ Update submission status
  if ($action === 'update_status') {
    $id = intval($_POST['submission_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($id && in_array($status, ['new', 'read', 'archived'])) {
      $stmt = $conn->prepare("UPDATE contact_submissions SET status = ? WHERE id = ?");
      $stmt->bind_param("si", $status, $id);
      $stmt->execute();
      echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
      exit;
    }
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
  }

  // 3️⃣ Delete a submission
  if ($action === 'delete') {
    $id = intval($_POST['submission_id'] ?? 0);
    if ($id) {
      $stmt = $conn->prepare("DELETE FROM contact_submissions WHERE id = ?");
      $stmt->bind_param("i", $id);
      $stmt->execute();
      echo json_encode(['success' => true, 'message' => 'Submission deleted']);
      exit;
    }
    echo json_encode(['success' => false, 'message' => 'Invalid submission ID']);
    exit;
  }

  // 4️⃣ Bulk actions (delete/archive)
  if ($action === 'bulk_action') {
    $bulkAction = $_POST['bulk_action'] ?? '';
    $ids = $_POST['submission_ids'] ?? [];
    if (!is_array($ids)) {
      $ids = explode(',', $ids);
    }

    if ($bulkAction === 'delete') {
      $idList = implode(',', array_map('intval', $ids));
      $conn->query("DELETE FROM contact_submissions WHERE id IN ($idList)");
      echo json_encode(['success' => true, 'message' => 'Selected submissions deleted']);
      exit;
    } elseif ($bulkAction === 'archive') {
      $idList = implode(',', array_map('intval', $ids));
      $conn->query("UPDATE contact_submissions SET status = 'archived' WHERE id IN ($idList)");
      echo json_encode(['success' => true, 'message' => 'Selected submissions archived']);
      exit;
    }
    echo json_encode(['success' => false, 'message' => 'Invalid bulk action']);
    exit;
  }

  // 5️⃣ Cleanup old data
  if ($action === 'run_cleanup') {
    $settingsFile = __DIR__ . '/admin-settings.json';
    $settings = file_exists($settingsFile)
      ? json_decode(file_get_contents($settingsFile), true)
      : [];

    $autoDeleteDays = $settings['autoDeleteDays'] ?? 90;
    $autoArchiveDays = $settings['autoArchiveDays'] ?? 30;

    // Delete archived older than X days
    $conn->query("
      DELETE FROM contact_submissions 
      WHERE status = 'archived' AND submitted_at < NOW() - INTERVAL $autoDeleteDays DAY
    ");

    // Archive read older than X days
    $conn->query("
      UPDATE contact_submissions 
      SET status = 'archived' 
      WHERE status = 'read' AND submitted_at < NOW() - INTERVAL $autoArchiveDays DAY
    ");

    echo json_encode(['success' => true, 'message' => 'Cleanup complete']);
    exit;
  }
}

// ❌ Invalid request
http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
exit;
?>
