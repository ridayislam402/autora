<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Automotive Journal & News';
$page_desc = 'Editorial automotive insights, Japanese reconditioned vehicle import guides, and maintenance tips for luxury vehicle owners in Bangladesh.';

$category = $_GET['cat'] ?? null;
$articles = getBlogPosts(12, $category);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container-autora">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <a href="<?php echo BASE_URL; ?>/index.php">Home</a>
      <span>/</span>
      <span class="text-gold">Journal</span>
    </nav>
    <span class="eyebrow">Editorial Analysis</span>
    <h1 class="page-hero-title">THE AUTORA <span class="text-gradient-gold">JOURNAL</span></h1>
    <p class="page-hero-subtitle">
      Insights on automotive auction dynamics, exotic car valuation trends, and essential vehicle preservation wisdom in Bangladesh.
    </p>
  </div>
</section>

<section class="section-padding">
  <div class="container-autora">
    
    <!-- Category Tabs -->
    <div class="d-flex align-items-center gap-2 flex-wrap mb-5 pb-3 border-bottom border-secondary border-opacity-25">
      <a href="<?php echo BASE_URL; ?>/blog.php" class="search-tab-btn <?php echo empty($category) ? 'active' : ''; ?>">All Articles</a>
      <a href="<?php echo BASE_URL; ?>/blog.php?cat=Buying+Guides" class="search-tab-btn <?php echo ($category === 'Buying Guides') ? 'active' : ''; ?>">Buying Guides</a>
      <a href="<?php echo BASE_URL; ?>/blog.php?cat=Automotive+News" class="search-tab-btn <?php echo ($category === 'Automotive News') ? 'active' : ''; ?>">Automotive News</a>
      <a href="<?php echo BASE_URL; ?>/blog.php?cat=Maintenance+Tips" class="search-tab-btn <?php echo ($category === 'Maintenance Tips') ? 'active' : ''; ?>">Maintenance Tips</a>
    </div>

    <!-- Blog Grid -->
    <div class="blog-grid">
      <?php foreach ($articles as $art): ?>
        <article class="blog-card">
          <div class="blog-thumb">
            <img src="<?php echo ASSETS_URL; ?>/images/cars/<?php echo basename($art['featured_image']); ?>" alt="<?php echo htmlspecialchars($art['title']); ?>" loading="lazy">
          </div>
          <div class="blog-content">
            <span class="blog-cat"><?php echo htmlspecialchars($art['category']); ?></span>
            <h2 class="blog-title" style="font-size: 1.25rem;">
              <a href="<?php echo BASE_URL; ?>/blog-details.php?slug=<?php echo urlencode($art['slug']); ?>">
                <?php echo htmlspecialchars($art['title']); ?>
              </a>
            </h2>
            <p class="blog-excerpt"><?php echo htmlspecialchars($art['excerpt']); ?></p>
            <div class="blog-footer">
              <span><?php echo date('M d, Y', strtotime($art['published_at'])); ?> &bull; By <?php echo htmlspecialchars($art['author']); ?></span>
              <a href="<?php echo BASE_URL; ?>/blog-details.php?slug=<?php echo urlencode($art['slug']); ?>" class="blog-read-more">
                <span>Read Article</span>
                <i data-lucide="arrow-right"></i>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
