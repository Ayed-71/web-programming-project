<?php $active = $active ?? ''; ?>
  <header class="main-header">
    <div class="header-right">
      <a href="homepage.php">
      <img src="../images/Sadaqa logo.png" alt="Sadaqa Logo" class="nav-logo">
      </a>
      <nav class="nav-links">
        <a href="homepage.php" class="<?= $active === 'home' ? 'active' : '' ?>">الصفحة الرئيسية</a>
        <a href="my-campaigns.php" class="<?= $active === 'mine' ? 'active' : '' ?>">حملاتك</a>
        <a href="rank.php" class="<?= $active === 'rank' ? 'active' : '' ?>">ترتيب المتبرعين</a>
        <a href="contact-us.php" class="<?= $active === 'contact' ? 'active' : '' ?>">تواصل معنا</a>
      </nav>
    </div>

    <div class="header-left">
      
      <div class="filter-wrapper">
        <button class="filter-btn" id="filterToggle">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
          </svg>
        </button>
        
        <div class="filter-menu" id="filterMenu">
          <h4>تصفية حسب النوع:</h4>
          <?php foreach (categories() as $category): ?>
          <label><input type="checkbox" checked> <?= e($category['name']) ?></label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="search-container">
        <input type="text" placeholder="ابحث عن حملة..." class="search-input">
      </div>

                <div class="cart-wrapper">
        <a href="cart.php" class="cart-trigger">
            <img src="../images/cart.png" alt="Cart" class="header-icon cart-icon">
        </a>
        </div>

        <a href="profile.php" class="account-link">
        <img src="../images/AccountIcon.png" alt="Account" class="header-icon account-trigger">
        </a>

    </div>
  </header>
