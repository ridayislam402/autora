<?php
$admin_title = 'Website & Showroom Settings';
require_once __DIR__ . '/admin-header.php';

$db = getDb();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $keys = [
            'site_name', 'tagline', 'phone', 'whatsapp', 'email',
            'address_gulshan', 'address_tejgaon', 'hours', 'about_bio',
            'facebook_url', 'instagram_url', 'youtube_url', 'linkedin_url'
        ];

        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                $val = trim($_POST[$k]);
                $stmt = $db->prepare("INSERT INTO website_settings (setting_key, setting_value) 
                                      VALUES (:k, :v) 
                                      ON DUPLICATE KEY UPDATE setting_value = :v2");
                $stmt->execute(['k' => $k, 'v' => $val, 'v2' => $val]);
            }
        }
        $msg = 'Website configurations successfully saved.';
    }
}

// Fetch all settings
$currentSettings = $db->query("SELECT setting_key, setting_value FROM website_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <h3 style="font-family: 'Space Grotesk'; font-size: 1.4rem; font-weight: 800; margin: 0; text-transform: uppercase;">
      Showroom Configurations
    </h3>
    <span style="font-size: 0.8rem; color: var(--admin-muted);">Manage hotlines, WhatsApp concierge numbers, and Dhaka showroom addresses.</span>
  </div>
</div>

<?php if (!empty($msg)): ?>
  <div class="alert alert-success bg-opacity-10 border border-success text-success mb-4" style="font-size: 0.88rem;">
    <?php echo htmlspecialchars($msg); ?>
  </div>
<?php endif; ?>

<div class="admin-card">
  <form action="" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

    <h4 style="font-family: 'Space Grotesk'; font-size: 1rem; color: var(--admin-gold); text-transform: uppercase; margin-bottom: 1.25rem;">
      1. Brand Identity
    </h4>
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Brand Name</label>
        <input type="text" name="site_name" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['site_name'] ?? 'AUTORA'); ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Brand Tagline</label>
        <input type="text" name="tagline" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['tagline'] ?? 'Drive Beyond Ordinary.'); ?>">
      </div>
    </div>

    <h4 style="font-family: 'Space Grotesk'; font-size: 1rem; color: var(--admin-gold); text-transform: uppercase; margin-bottom: 1.25rem;">
      2. Contact Lines &amp; WhatsApp (Dhaka, Bangladesh)
    </h4>
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Showroom Direct Hotline</label>
        <input type="text" name="phone" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['phone'] ?? '+880 1765-571602'); ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">WhatsApp Concierge Number</label>
        <input type="text" name="whatsapp" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['whatsapp'] ?? '+880 1765-571602'); ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label" style="font-size: 0.75rem;">Showroom Email Address</label>
        <input type="email" name="email" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['email'] ?? 'concierge@autora-bd.com'); ?>">
      </div>
    </div>

    <h4 style="font-family: 'Space Grotesk'; font-size: 1rem; color: var(--admin-gold); text-transform: uppercase; margin-bottom: 1.25rem;">
      3. Physical Showroom Addresses &amp; Hours
    </h4>
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Gulshan-2 Showroom Address</label>
        <input type="text" name="address_gulshan" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['address_gulshan'] ?? 'Road 11, Block D, Gulshan-2, Dhaka 1212, Bangladesh'); ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label" style="font-size: 0.75rem;">Tejgaon Hub Address</label>
        <input type="text" name="address_tejgaon" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['address_tejgaon'] ?? '248/A Tejgaon Industrial Area, Dhaka 1208, Bangladesh'); ?>">
      </div>
      <div class="col-12">
        <label class="form-label" style="font-size: 0.75rem;">Operating Hours</label>
        <input type="text" name="hours" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['hours'] ?? 'Sat – Thu: 10:00 AM – 9:00 PM | Fri: 3:00 PM – 9:00 PM'); ?>">
      </div>
    </div>

    <h4 style="font-family: 'Space Grotesk'; font-size: 1rem; color: var(--admin-gold); text-transform: uppercase; margin-bottom: 1.25rem;">
      4. Social Media Portals
    </h4>
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Facebook URL</label>
        <input type="text" name="facebook_url" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['facebook_url'] ?? 'https://facebook.com/'); ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">Instagram URL</label>
        <input type="text" name="instagram_url" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['instagram_url'] ?? 'https://instagram.com/'); ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">YouTube URL</label>
        <input type="text" name="youtube_url" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['youtube_url'] ?? 'https://youtube.com/'); ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label" style="font-size: 0.75rem;">LinkedIn URL</label>
        <input type="text" name="linkedin_url" class="form-control-admin" value="<?php echo htmlspecialchars($currentSettings['linkedin_url'] ?? 'https://linkedin.com/'); ?>">
      </div>
    </div>

    <button type="submit" name="save_settings" class="btn-gold py-3 px-5">
      <i data-lucide="check"></i>
      <span>Save Settings</span>
    </button>
  </form>
</div>

<?php require_once __DIR__ . '/admin-footer.php'; ?>
