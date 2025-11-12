<?php
// Basic contact form handler for CodeNova

// CONFIGURATION
$recipientEmail = 'hello@codenova.com';
$subjectPrefix = '[Contact Form] ';
$uploadsDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
$maxTotalUploadBytes = 10 * 1024 * 1024; // 10MB
$allowedExtensions = ['pdf','doc','docx','jpg','jpeg','png','gif'];

function sanitize_text(string $value): string {
  // FILTER_SANITIZE_STRING is deprecated in PHP 8.1+, use htmlspecialchars instead
  return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function html_escape(string $value): string {
  return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Method Not Allowed';
  exit;
}

// Gather and validate inputs
$name = sanitize_text($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = sanitize_text($_POST['phone'] ?? '');
$company = sanitize_text($_POST['company'] ?? '');
$projectType = sanitize_text($_POST['project-type'] ?? '');
$budget = sanitize_text($_POST['budget'] ?? '');
$timeline = sanitize_text($_POST['timeline'] ?? '');
$message = trim($_POST['message'] ?? '');
$newsletter = isset($_POST['newsletter']) ? 'Yes' : 'No';

$errors = [];
if ($name === '') { $errors[] = 'Full Name is required.'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'A valid Email Address is required.'; }
if ($projectType === '') { $errors[] = 'Project Type is required.'; }
if ($message === '') { $errors[] = 'Project Details are required.'; }

// Handle file uploads (optional)
$savedFiles = [];
$totalBytes = 0;
if (isset($_FILES['files']) && is_array($_FILES['files']['name'])) {
  $fileNames = $_FILES['files']['name'];
  $tmpNames = $_FILES['files']['tmp_name'];
  $errorsArr = $_FILES['files']['error'];
  $sizes = $_FILES['files']['size'];

  foreach ($sizes as $size) { $totalBytes += (int)$size; }
  if ($totalBytes > $maxTotalUploadBytes) {
    $errors[] = 'Total upload size exceeds 10MB.';
  }

  if (!$errors) {
    if (!is_dir($uploadsDirectory)) {
      @mkdir($uploadsDirectory, 0755, true);
    }
    for ($i = 0; $i < count($fileNames); $i++) {
      if ((int)$errorsArr[$i] === UPLOAD_ERR_NO_FILE) { continue; }
      if ((int)$errorsArr[$i] !== UPLOAD_ERR_OK) {
        $errors[] = 'Error uploading file: ' . basename((string)$fileNames[$i]);
        continue;
      }
      $originalName = (string)$fileNames[$i];
      $tmpPath = (string)$tmpNames[$i];
      $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
      if (!in_array($ext, $allowedExtensions, true)) {
        $errors[] = 'File type not allowed: ' . basename($originalName);
        continue;
      }
      $safeBase = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
      $targetName = $safeBase . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
      $targetPath = $uploadsDirectory . DIRECTORY_SEPARATOR . $targetName;
      if (!@move_uploaded_file($tmpPath, $targetPath)) {
        $errors[] = 'Failed to save file: ' . basename($originalName);
        continue;
      }
      $savedFiles[] = $targetName;
    }
  }
}

// If errors, show response page
if ($errors) {
  http_response_code(400);
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Error | CodeNova</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="images/logo.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/c0a2bf1066.js" crossorigin="anonymous"></script>
  </head>
  <body>
    <!-- HEADER -->
    <header>
      <a href="index.html" class="logo">CodeNova</a>
      <div class="menu-toggle">☰</div>
      <nav>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="portfolio.html">Portfolio</a></li>
          <li><a href="contact.html" class="active">Contact</a></li>
          <li><a href="admin.php" class="admin-link" title="Admin Login"><i class="fa-solid fa-shield-alt"></i> Admin</a></li>
        </ul>
      </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" style="height: 40vh;">
      <div class="hero-text slide-left" style="transition-delay:0.2s;">
        <h1><i class="fa-solid fa-exclamation-triangle"></i> Submission Error</h1>
        <p>We encountered some issues with your form submission. Please review the errors below.</p>
      </div>
    </section>

    <!-- ERROR CONTENT -->
    <section class="content">
      <div class="form-container" style="max-width: 700px; margin: 2rem auto;">
        <div style="text-align: center; margin-bottom: 2rem;">
          <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);">
            <i class="fa-solid fa-times" style="font-size: 2.5rem; color: white;"></i>
          </div>
          <h1 style="color: #333; margin-bottom: 0.5rem;">Oops! Something went wrong</h1>
          <p style="color: #666; margin-bottom: 0;">Please correct the following errors and try again:</p>
        </div>
        
        <div style="background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
          <ul style="list-style: none; padding: 0; margin: 0;">
            <?php foreach ($errors as $err): ?>
              <li style="padding: 0.8rem 0; color: #856404; display: flex; align-items: flex-start; gap: 0.8rem;">
                <i class="fa-solid fa-circle-exclamation" style="color: #ffc107; margin-top: 0.2rem; flex-shrink: 0;"></i>
                <span><?php echo html_escape($err); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
          <a class="btn" href="contact.html#contact-form" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-arrow-left"></i>
            Go back and fix the errors
          </a>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <p>© 2025 CodeNova | Innovate. Build. Scale.</p>
      <div class="social-icons">
        <i class="fa-brands fa-facebook"></i>
        <i class="fa-brands fa-instagram"></i>
        <i class="fa-brands fa-linkedin"></i>
        <i class="fa-brands fa-twitter"></i>
      </div>
    </footer>

    <script src="script.js"></script>
  </body>
  </html>
  <?php
  exit;
}

// Build email
$subject = $subjectPrefix . $name . ' - ' . ($projectType !== '' ? $projectType : 'Inquiry');

$bodyLines = [
  'New contact form submission from CodeNova:',
  '',
  'Name: ' . $name,
  'Email: ' . $email,
  'Phone: ' . ($phone !== '' ? $phone : 'N/A'),
  'Company: ' . ($company !== '' ? $company : 'N/A'),
  'Project Type: ' . ($projectType !== '' ? $projectType : 'N/A'),
  'Budget: ' . ($budget !== '' ? $budget : 'N/A'),
  'Timeline: ' . ($timeline !== '' ? $timeline : 'N/A'),
  'Newsletter: ' . $newsletter,
  '',
  'Message:',
  $message,
];

if (!empty($savedFiles)) {
  $bodyLines[] = '';
  $bodyLines[] = 'Uploaded files (saved on server):';
  foreach ($savedFiles as $fileName) {
    $bodyLines[] = '- ' . $fileName;
  }
}

$body = implode("\r\n", $bodyLines);

$headers = [];
$headers[] = 'From: CodeNova <no-reply@codenova.local>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'Content-Type: text/plain; charset=UTF-8';

// Send email (requires mail to be configured on the server)
@mail($recipientEmail, $subject, $body, implode("\r\n", $headers));

// Save submission to MySQL
include 'db_connect.php';

// Check for database connection error
if ($conn->connect_error) {
    error_log("Database connection error: " . $conn->connect_error);
    // Continue anyway - email was sent, just log the DB error
} else {
    $stmt = $conn->prepare("
        INSERT INTO contact_submissions 
        (name, email, phone, company, project_type, budget, timeline, message, newsletter, files)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if ($stmt) {
        $fileList = implode(',', $savedFiles);

        $stmt->bind_param(
            "ssssssssss",
            $name,
            $email,
            $phone,
            $company,
            $projectType,
            $budget,
            $timeline,
            $message,
            $newsletter,
            $fileList
        );

        if ($stmt->execute()) {
            // Successfully saved to database
        } else {
            error_log("Database insert failed: " . $stmt->error);
        }

        $stmt->close();
    } else {
        error_log("Failed to prepare database statement: " . $conn->error);
    }
    $conn->close();
}

// Success response
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You | CodeNova</title>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="images/logo.png" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/c0a2bf1066.js" crossorigin="anonymous"></script>
</head>
<body>
  <!-- HEADER -->
  <header>
    <a href="index.html" class="logo">CodeNova</a>
    <div class="menu-toggle">☰</div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="portfolio.html">Portfolio</a></li>
        <li><a href="contact.html" class="active">Contact</a></li>
        <li><a href="admin.html" class="admin-link" title="Admin Login"><i class="fa-solid fa-shield-alt"></i> Admin</a></li>
      </ul>
    </nav>
  </header>

  <!-- SUCCESS CONTENT -->
  <section class="content">
    <div class="form-container" style="max-width: 700px; margin: 2rem auto;">
      <div style="text-align: center; margin-bottom: 2rem;">
        <div style="width: 100px; height: 100px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #0078ff 0%, #00c6ff 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0, 120, 255, 0.3); animation: scaleIn 0.5s ease;">
          <i class="fa-solid fa-check" style="font-size: 3rem; color: white;"></i>
        </div>
        <h1 style="color: #0078ff; margin-bottom: 0.5rem; font-size: 2.2rem;">Thank you, <?php echo html_escape($name); ?>!</h1>
        <p style="color: #666; font-size: 1.1rem; margin-bottom: 0;">Your message has been received successfully.</p>
      </div>
      
      <div style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 10px; padding: 2rem; margin-bottom: 2rem; text-align: center;">
        <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 1.5rem;">
          <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">
            <i class="fa-solid fa-clock" style="font-size: 2rem; color: #0078ff; margin-bottom: 0.5rem;"></i>
            <h3 style="color: #333; margin: 0.5rem 0; font-size: 1rem;">Response Time</h3>
            <p style="color: #666; margin: 0; font-size: 0.9rem;">24-48 hours</p>
          </div>
          <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);">
            <i class="fa-solid fa-envelope" style="font-size: 2rem; color: #0078ff; margin-bottom: 0.5rem;"></i>
            <h3 style="color: #333; margin: 0.5rem 0; font-size: 1rem;">Check Your Email</h3>
            <p style="color: #666; margin: 0; font-size: 0.9rem;">Confirmation sent</p>
          </div>
        </div>
        <p style="color: #666; line-height: 1.6; margin: 0;">
          <i class="fa-solid fa-info-circle" style="color: #0078ff; margin-right: 0.5rem;"></i>
          Our team will review your submission and respond to <strong><?php echo html_escape($email); ?></strong> within 24–48 hours.
        </p>
      </div>
      
      <div style="text-align: center; margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
        <a class="btn btn-primary" href="index.html" style="display: inline-flex; align-items: center; gap: 0.5rem;">
          <i class="fa-solid fa-home"></i>
          Return Home
        </a>
        <a class="btn" href="contact.html" style="display: inline-flex; align-items: center; gap: 0.5rem;">
          <i class="fa-solid fa-envelope"></i>
          Back to Contact
        </a>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>© 2025 CodeNova | Innovate. Build. Scale.</p>
    <div class="social-icons">
      <i class="fa-brands fa-facebook"></i>
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-linkedin"></i>
      <i class="fa-brands fa-twitter"></i>
    </div>
  </footer>

  <style>
    @keyframes scaleIn {
      0% {
        transform: scale(0);
        opacity: 0;
      }
      50% {
        transform: scale(1.1);
      }
      100% {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>

  <script src="script.js"></script>
</body>
</html>
<?php


