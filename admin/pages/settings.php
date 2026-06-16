<?php
/** Super Admin Settings — enterprise system configuration. */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/csrf.php';
require_once __DIR__ . '/../../includes/functions.php';
require_super_admin();
$pageTitle = 'Super Admin Settings';

$languageOptions = [
    'en' => 'English',
    'am' => 'Amharic',
    'om' => 'Oromiffa',
];

$currencyOptions = [
    'USD' => 'USD - US Dollar',
    'EUR' => 'EUR - Euro',
    'ETB' => 'ETB - Ethiopian Birr',
    'GBP' => 'GBP - British Pound',
];

$visibilityOptions = [
    'public' => 'Public',
    'hidden' => 'Hidden',
    'catalog_only' => 'Catalog-only',
];

$paymentEnvironment = [
    'sandbox' => 'Sandbox mode',
    'live' => 'Live mode',
];

$timezones = [
    'UTC' => 'UTC',
    'Africa/Addis_Ababa' => 'Africa / Addis Ababa',
    'Europe/London' => 'Europe / London',
    'America/New_York' => 'America / New York',
    'Asia/Dubai' => 'Asia / Dubai',
];

$modules = [
    'general' => ['label' => 'General Settings', 'description' => 'Brand, global behavior and platform identity controls.'],
    'store' => ['label' => 'Store Settings', 'description' => 'Tax, shipping, inventory and storefront moderation settings.'],
    'payments' => ['label' => 'Payment Settings', 'description' => 'Gateways, fees, logging and conversion settings for checkout.'],
    'users' => ['label' => 'User Management', 'description' => 'Authentication, roles, session policy and admin controls.'],
    'content' => ['label' => 'Content Settings', 'description' => 'Homepage, banners, SEO and editorial controls.'],
    'security' => ['label' => 'Security Settings', 'description' => 'Firewall, activity logs, CSRF and API protection.'],
    'email' => ['label' => 'Email Settings', 'description' => 'SMTP, templates, notifications and transactional mail.'],
    'analytics' => ['label' => 'Analytics Settings', 'description' => 'Tracking, reporting and performance metrics configuration.'],
    'ai' => ['label' => 'AI Settings', 'description' => 'Recommendation, search and assistant configuration.'],
    'system' => ['label' => 'System Settings', 'description' => 'Backup, cache, cron and platform health controls.'],
];

$fields = [
    'general' => [
        ['key' => 'site_name', 'label' => 'Site Name', 'type' => 'text', 'placeholder' => 'e.g. Nova Bookstore'],
        ['key' => 'site_description', 'label' => 'Site Description', 'type' => 'textarea', 'placeholder' => 'Premium books, AI recommendations and cloud-native reading experiences.'],
        ['key' => 'meta_keywords', 'label' => 'Meta Keywords', 'type' => 'text', 'placeholder' => 'books, ebooks, AI recommendations, online bookstore'],
        ['key' => 'default_language', 'label' => 'Default Language', 'type' => 'select', 'options' => $languageOptions],
        ['key' => 'timezone', 'label' => 'Timezone', 'type' => 'select', 'options' => $timezones],
        ['key' => 'currency', 'label' => 'Currency', 'type' => 'select', 'options' => $currencyOptions],
        ['key' => 'currency_symbol', 'label' => 'Currency Symbol', 'type' => 'text', 'placeholder' => '$'],
        ['key' => 'maintenance_mode', 'label' => 'Maintenance Mode', 'type' => 'bool', 'help' => 'Blocks storefront access for non-admin users during updates.'],
        ['key' => 'registration_enabled', 'label' => 'Registration Enabled', 'type' => 'bool', 'help' => 'Allow new user signups.'],
        ['key' => 'guest_checkout', 'label' => 'Guest Checkout', 'type' => 'bool', 'help' => 'Allow purchases without account creation.'],
        ['key' => 'site_logo', 'label' => 'Brand Logo', 'type' => 'file', 'accept' => '.png,.jpg,.jpeg,.svg'],
        ['key' => 'site_favicon', 'label' => 'Favicon', 'type' => 'file', 'accept' => '.ico,.png,.svg'],
    ],
    'store' => [
        ['key' => 'tax_percentage', 'label' => 'Tax Percentage', 'type' => 'number', 'placeholder' => '0.00'],
        ['key' => 'shipping_fee', 'label' => 'Shipping Fee', 'type' => 'number', 'placeholder' => '0.00'],
        ['key' => 'discount_system', 'label' => 'Discount System Enabled', 'type' => 'bool'],
        ['key' => 'coupon_management', 'label' => 'Coupon Management', 'type' => 'bool'],
        ['key' => 'free_shipping_threshold', 'label' => 'Free Shipping Threshold', 'type' => 'number', 'placeholder' => '0.00'],
        ['key' => 'inventory_management', 'label' => 'Inventory Management', 'type' => 'bool'],
        ['key' => 'low_stock_alert_threshold', 'label' => 'Low Stock Alert Threshold', 'type' => 'number', 'placeholder' => '5'],
        ['key' => 'book_visibility', 'label' => 'Book Visibility Default', 'type' => 'select', 'options' => $visibilityOptions],
    ],
    'payments' => [
        ['key' => 'paypal_enabled', 'label' => 'PayPal Integration', 'type' => 'bool'],
        ['key' => 'paypal_client_id', 'label' => 'PayPal Client ID', 'type' => 'text'],
        ['key' => 'paypal_secret', 'label' => 'PayPal Secret', 'type' => 'text'],
        ['key' => 'stripe_enabled', 'label' => 'Stripe Integration', 'type' => 'bool'],
        ['key' => 'stripe_public_key', 'label' => 'Stripe Public Key', 'type' => 'text'],
        ['key' => 'stripe_secret_key', 'label' => 'Stripe Secret Key', 'type' => 'text'],
        ['key' => 'chapa_enabled', 'label' => 'Chapa Gateway', 'type' => 'bool'],
        ['key' => 'chapa_api_key', 'label' => 'Chapa API Key', 'type' => 'text'],
        ['key' => 'telebirr_enabled', 'label' => 'Telebirr Integration', 'type' => 'bool'],
        ['key' => 'telebirr_shopid', 'label' => 'Telebirr Shop ID', 'type' => 'text'],
        ['key' => 'bank_transfer_enabled', 'label' => 'Bank Transfer Enabled', 'type' => 'bool'],
        ['key' => 'bank_transfer_details', 'label' => 'Bank Transfer Details', 'type' => 'textarea'],
        ['key' => 'currency_conversion', 'label' => 'Currency Conversion', 'type' => 'bool'],
        ['key' => 'transaction_fee_percent', 'label' => 'Transaction Fee %', 'type' => 'number', 'placeholder' => '0.00'],
        ['key' => 'payment_logging', 'label' => 'Payment Logging', 'type' => 'bool'],
        ['key' => 'payment_environment', 'label' => 'Payment Mode', 'type' => 'select', 'options' => $paymentEnvironment],
    ],
    'users' => [
        ['key' => 'role_permissions_enabled', 'label' => 'Role Permissions', 'type' => 'bool'],
        ['key' => 'allow_admin_creation', 'label' => 'Allow Admin Creation', 'type' => 'bool'],
        ['key' => 'ban_users', 'label' => 'Ban / Suspend Users', 'type' => 'bool'],
        ['key' => 'email_verification', 'label' => 'Email Verification', 'type' => 'bool'],
        ['key' => 'password_min_length', 'label' => 'Password Minimum Length', 'type' => 'number', 'placeholder' => '8'],
        ['key' => 'password_require_symbol', 'label' => 'Require Special Character', 'type' => 'bool'],
        ['key' => 'two_factor_auth', 'label' => 'Two-Factor Authentication', 'type' => 'bool'],
        ['key' => 'login_attempt_limit', 'label' => 'Login Attempt Limit', 'type' => 'number', 'placeholder' => '5'],
        ['key' => 'session_timeout', 'label' => 'Session Timeout (minutes)', 'type' => 'number', 'placeholder' => '30'],
    ],
    'content' => [
        ['key' => 'homepage_hero_title', 'label' => 'Homepage Hero Title', 'type' => 'text'],
        ['key' => 'homepage_hero_subtitle', 'label' => 'Homepage Hero Subtitle', 'type' => 'textarea'],
        ['key' => 'featured_books_manager', 'label' => 'Featured Books Manager', 'type' => 'bool'],
        ['key' => 'category_management', 'label' => 'Category Management', 'type' => 'bool'],
        ['key' => 'banner_management', 'label' => 'Banner Management', 'type' => 'bool'],
        ['key' => 'newsletter_settings', 'label' => 'Newsletter Settings', 'type' => 'bool'],
        ['key' => 'blog_management', 'label' => 'Blog / Article Management', 'type' => 'bool'],
        ['key' => 'seo_controls', 'label' => 'SEO Controls', 'type' => 'bool'],
    ],
    'security' => [
        ['key' => 'csrf_protection', 'label' => 'CSRF Protection', 'type' => 'bool'],
        ['key' => 'sql_injection_protection', 'label' => 'SQL Injection Protection', 'type' => 'bool'],
        ['key' => 'firewall_enabled', 'label' => 'Firewall Settings', 'type' => 'bool'],
        ['key' => 'ip_blacklist', 'label' => 'IP Blacklist', 'type' => 'text', 'placeholder' => 'Comma-separated IP addresses'],
        ['key' => 'activity_logs', 'label' => 'Activity Logs', 'type' => 'bool'],
        ['key' => 'login_logs', 'label' => 'Login Logs', 'type' => 'bool'],
        ['key' => 'device_tracking', 'label' => 'Device Tracking', 'type' => 'bool'],
        ['key' => 'api_key_management', 'label' => 'API Key Management', 'type' => 'bool'],
        ['key' => 'encryption_settings', 'label' => 'Encryption Settings', 'type' => 'bool'],
    ],
    'email' => [
        ['key' => 'smtp_host', 'label' => 'SMTP Host', 'type' => 'text'],
        ['key' => 'smtp_port', 'label' => 'SMTP Port', 'type' => 'number'],
        ['key' => 'smtp_username', 'label' => 'SMTP Username', 'type' => 'text'],
        ['key' => 'smtp_password', 'label' => 'SMTP Password', 'type' => 'text'],
        ['key' => 'email_from_address', 'label' => 'From Email Address', 'type' => 'text'],
        ['key' => 'welcome_email_subject', 'label' => 'Welcome Email Subject', 'type' => 'text'],
        ['key' => 'password_reset_subject', 'label' => 'Password Reset Subject', 'type' => 'text'],
        ['key' => 'order_confirmation_subject', 'label' => 'Order Confirmation Subject', 'type' => 'text'],
        ['key' => 'newsletter_provider', 'label' => 'Newsletter Integration', 'type' => 'text', 'placeholder' => 'Mailchimp, SendGrid, etc.'],
    ],
    'analytics' => [
        ['key' => 'ga_tracking_id', 'label' => 'Google Analytics ID', 'type' => 'text'],
        ['key' => 'visitor_tracking', 'label' => 'Visitor Tracking', 'type' => 'bool'],
        ['key' => 'sales_analytics', 'label' => 'Sales Analytics', 'type' => 'bool'],
        ['key' => 'revenue_reports', 'label' => 'Revenue Reports', 'type' => 'bool'],
        ['key' => 'user_activity_dashboard', 'label' => 'User Activity Dashboard', 'type' => 'bool'],
        ['key' => 'export_reports', 'label' => 'Export Reports', 'type' => 'bool'],
        ['key' => 'book_performance_metrics', 'label' => 'Book Performance Metrics', 'type' => 'bool'],
    ],
    'ai' => [
        ['key' => 'ai_recommendations', 'label' => 'AI Recommendation System', 'type' => 'bool'],
        ['key' => 'smart_search', 'label' => 'Smart Search Configuration', 'type' => 'bool'],
        ['key' => 'ai_generated_descriptions', 'label' => 'AI-generated Descriptions', 'type' => 'bool'],
        ['key' => 'personalized_recommendations', 'label' => 'Personalized Recommendations', 'type' => 'bool'],
        ['key' => 'chat_assistant', 'label' => 'Chat Assistant', 'type' => 'bool'],
    ],
    'system' => [
        ['key' => 'database_backup', 'label' => 'Database Backup System', 'type' => 'bool'],
        ['key' => 'cache_management', 'label' => 'Cache Management', 'type' => 'bool'],
        ['key' => 'cron_jobs', 'label' => 'Cron Jobs', 'type' => 'bool'],
        ['key' => 'system_logs', 'label' => 'System Logs', 'type' => 'bool'],
        ['key' => 'error_monitoring', 'label' => 'Error Monitoring', 'type' => 'bool'],
        ['key' => 'file_upload_limit_mb', 'label' => 'File Upload Limit (MB)', 'type' => 'number', 'placeholder' => '10'],
        ['key' => 'storage_limit_gb', 'label' => 'Storage Limit (GB)', 'type' => 'number', 'placeholder' => '10'],
        ['key' => 'api_settings', 'label' => 'API Settings Enabled', 'type' => 'bool'],
    ],
];

$allowedFields = [];
foreach ($fields as $sectionFields) {
    foreach ($sectionFields as $field) { $allowedFields[$field['key']] = $field; }
}

$uploadDir = __DIR__ . '/../uploads/system/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$uploadUrlBase = SITE_URL . '/uploads/system/';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_require();

    foreach ($allowedFields as $key => $meta) {
        if ($meta['type'] === 'file') {
            if (!empty($_FILES[$key]['name'])) {
                $upload = $_FILES[$key];
                if ($upload['error'] === UPLOAD_ERR_OK) {
                    $mime = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $upload['tmp_name']);
                    $allowed = ['image/png','image/jpeg','image/svg+xml','image/x-icon','image/vnd.microsoft.icon'];
                    if (!in_array($mime, $allowed, true)) {
                        $errors[] = $meta['label'] . ' must be a PNG, JPG, SVG or ICO file.';
                    } elseif ($upload['size'] > 1024 * 1024) {
                        $errors[] = $meta['label'] . ' cannot exceed 1MB.';
                    } else {
                        $ext = pathinfo($upload['name'], PATHINFO_EXTENSION);
                        $filename = $key . '-' . bin2hex(random_bytes(8)) . '.' . strtolower($ext);
                        $path = $uploadDir . $filename;
                        if (!move_uploaded_file($upload['tmp_name'], $path)) {
                            $errors[] = 'Unable to save ' . $meta['label'] . '.';
                        } else {
                            set_setting($mysqli, $key, $uploadUrlBase . $filename);
                        }
                    }
                }
                continue;
            }
            continue;
        }

        $value = $_POST[$key] ?? '';
        if ($meta['type'] === 'bool') {
            $value = isset($_POST[$key]) ? '1' : '0';
        } elseif ($meta['type'] === 'number') {
            $value = clean_string($value, 24);
            if ($value !== '' && !is_numeric($value)) {
                $errors[] = $meta['label'] . ' must be numeric.';
                continue;
            }
        } else {
            $value = clean_string($value, 4000);
        }
        set_setting($mysqli, $key, $value);
    }

    if (empty($errors)) {
        admin_audit_log($mysqli, current_admin_id(), 'settings.update', 'Updated super admin settings');
        if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Settings saved successfully.']);
            exit;
        }
        flash_set('success', 'Settings saved successfully.');
        redirect('/admin/settings.php');
    }
}

$metrics = [
    'admins' => (int)$mysqli->query('SELECT COUNT(*) FROM admins')->fetch_row()[0],
    'activity_logs' => (int)$mysqli->query('SELECT COUNT(*) FROM activity_logs')->fetch_row()[0],
    'settings' => (int)$mysqli->query('SELECT COUNT(*) FROM settings')->fetch_row()[0],
];

require __DIR__ . '/../../includes/admin_header.php';
?>
<nav class="breadcrumbs"><a href="<?= e(SITE_URL) ?>/admin/index.php">Dashboard</a><span class="separator">/</span><span>Super Admin Settings</span></nav>
<div class="section-title"><h2>Super Admin Settings</h2><a href="#general">Jump to General</a></div>
<div class="settings-status">
  <div class="metric-card"><small>Total Admins</small><strong><?= e($metrics['admins']) ?></strong></div>
  <div class="metric-card"><small>Activity logs</small><strong><?= e($metrics['activity_logs']) ?></strong></div>
  <div class="metric-card"><small>Saved settings</small><strong><?= e($metrics['settings']) ?></strong></div>
</div>
<?php if (!empty($errors)): ?>
  <div class="flash flash-error"><?= e(implode(' ', $errors)) ?></div>
<?php endif; ?>
<form id="admin-settings-form" method="post" enctype="multipart/form-data" action="<?= e(SITE_URL) ?>/admin/settings.php" class="settings-shell" data-admin-settings>
  <?php csrf_field(); ?>
  <aside class="settings-sidebar">
    <h3>Settings modules</h3>
    <div class="search-panel"><input id="settings-search" type="search" placeholder="Search settings…"></div>
    <div class="tab-list">
      <?php foreach ($modules as $key => $module): ?>
        <button type="button" class="tab-button" data-tab="<?= e($key) ?>">
          <?= e($module['label']) ?> <small><?= e($module['description']) ?></small>
        </button>
      <?php endforeach; ?>
    </div>
  </aside>

  <div class="settings-panel">
    <?php foreach ($modules as $sectionKey => $module): ?>
      <section class="settings-section" data-tab="<?= e($sectionKey) ?>" style="display:none;">
        <div class="section-card">
          <header>
            <div>
              <h2><?= e($module['label']) ?></h2>
              <p><?= e($module['description']) ?></p>
            </div>
            <div class="field-pill"><?= e(ucfirst(str_replace('_', ' ', $sectionKey))) ?></div>
          </header>
          <div class="settings-grid">
            <?php foreach ($fields[$sectionKey] as $field):
              $value = get_setting($mysqli, $field['key'], '');
              $type = $field['type'];
            ?>
              <div class="form-field">
                <label for="<?= e($field['key']) ?>"><?= e($field['label']) ?></label>
                <?php if ($type === 'select'): ?>
                  <select id="<?= e($field['key']) ?>" name="<?= e($field['key']) ?>">
                    <?php foreach ($field['options'] as $optionKey => $optionLabel): ?>
                      <option value="<?= e($optionKey) ?>" <?= $value === (string)$optionKey ? 'selected' : '' ?>><?= e($optionLabel) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php elseif ($type === 'textarea'): ?>
                  <textarea id="<?= e($field['key']) ?>" name="<?= e($field['key']) ?>" placeholder="<?= e($field['placeholder'] ?? '') ?>"><?= e($value) ?></textarea>
                <?php elseif ($type === 'file'): ?>
                  <?php if ($value): ?><div class="inline-note">Current file: <a href="<?= e($value) ?>" target="_blank"><?= e(basename($value)) ?></a></div><?php endif; ?>
                  <input id="<?= e($field['key']) ?>" name="<?= e($field['key']) ?>" type="file" accept="<?= e($field['accept'] ?? '') ?>">
                <?php elseif ($type === 'bool'): ?>
                  <div class="toggle-control">
                    <label for="<?= e($field['key']) ?>"><?= e($field['label']) ?></label>
                    <label class="toggle-switch">
                      <input id="<?= e($field['key']) ?>" type="checkbox" name="<?= e($field['key']) ?>" value="1" <?= $value === '1' ? 'checked' : '' ?>>
                      <span></span>
                    </label>
                  </div>
                <?php else: ?>
                  <input id="<?= e($field['key']) ?>" type="<?= e($type) ?>" name="<?= e($field['key']) ?>" value="<?= e($value) ?>" placeholder="<?= e($field['placeholder'] ?? '') ?>">
                <?php endif; ?>
                <?php if (!empty($field['help'])): ?><div class="toggle-note"><?= e($field['help']) ?></div><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endforeach; ?>
    <div class="action-toolbar">
      <button type="submit" class="btn">Save changes</button>
      <div class="inline-note">Changes are validated server-side and persisted immediately to the enterprise settings store.</div>
    </div>
  </div>
</form>
<?php require __DIR__ . '/../../includes/admin_footer.php';
