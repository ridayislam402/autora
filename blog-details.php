<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$article = getBlogPostBySlug($slug);

if (!$article) {
    header("Location: " . BASE_URL . "/blog.php");
    exit;
}

$page_title = $article['title'];
$page_desc = $article['excerpt'];

$recentArticles = getBlogPosts(3);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <a href="<?php echo BASE_URL; ?>/blog.php">Journal</a>
      <span>/</span>
      <span class="text-gold"><?php echo htmlspecialchars($article['category']); ?></span>
    </nav>
    <span class="badge-gold mb-3"><?php echo htmlspecialchars($article['category']); ?></span>
    <h1 class="page-hero-title mb-3" style="max-width: 900px;"><?php echo htmlspecialchars($article['title']); ?></h1>
    <div class="d-flex align-items-center gap-3 text-secondary" style="font-size: 0.85rem;">
      <span>By <strong class="text-white"><?php echo htmlspecialchars($article['author']); ?></strong></span>
      <span>&bull;</span>
      <span>Published <?php echo date('F d, Y', strtotime($article['published_at'])); ?></span>
      <span>&bull;</span>
      <span>5 min read</span>
    </div>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    <div class="row g-5 justify-content-center">
      
      <!-- Article Content -->
      <div class="col-lg-8">
        <div class="mb-4 rounded-3 overflow-hidden border border-secondary border-opacity-25">
          <img src="<?php echo ASSETS_URL; ?>/images/cars/<?php echo basename($article['featured_image']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-100" style="max-height: 480px; object-fit: cover;">
        </div>

        <div class="autora-form-card mb-5">
          <div class="article-body-content text-secondary" style="font-size: 1.05rem; line-height: 1.85;">
            <?php echo $article['content']; ?>
          </div>

          <div class="mt-5 pt-4 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
              <span class="text-muted font-heading text-uppercase" style="font-size: 0.75rem;">Share Story:</span>
              <a href="#" class="social-link"><i data-lucide="share-2"></i></a>
            </div>
            <a href="<?php echo BASE_URL; ?>/blog.php" class="btn-ghost" style="padding: 0.5rem 1.25rem; font-size: 0.82rem;">
              <i data-lucide="arrow-left"></i>
              <span>Back to All Articles</span>
            </a>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="autora-form-card mb-4">
          <h3 class="font-heading mb-3 text-gold" style="font-size: 1rem; text-transform: uppercase;">Recent Dispatches</h3>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($recentArticles as $ra): if ($ra['id'] === $article['id']) continue; ?>
              <div class="pb-3 border-bottom border-secondary border-opacity-25">
                <span class="text-muted" style="font-size: 0.72rem; text-transform: uppercase;"><?php echo htmlspecialchars($ra['category']); ?></span>
                <h4 class="font-heading mb-1" style="font-size: 0.95rem;">
                  <a href="<?php echo BASE_URL; ?>/blog-details.php?slug=<?php echo urlencode($ra['slug']); ?>" class="text-white">
                    <?php echo htmlspecialchars($ra['title']); ?>
                  </a>
                </h4>
                <span class="text-muted" style="font-size: 0.75rem;"><?php echo date('M d, Y', strtotime($ra['published_at'])); ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="autora-form-card text-center">
          <span class="badge-gold mb-3">CONCIERGE DIRECT</span>
          <h3 class="font-heading mb-2" style="font-size: 1.2rem;">Looking for a Specific Model?</h3>
          <p class="text-secondary mb-4" style="font-size: 0.85rem;">
            Our acquisition team bids live across Tokyo auctions every Tuesday through Saturday.
          </p>
          <a href="<?php echo BASE_URL; ?>/contact.php" class="btn-gold w-100">
            <i data-lucide="compass"></i>
            <span>Consult Our Atelier</span>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
