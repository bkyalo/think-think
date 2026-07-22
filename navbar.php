


<header class="navigation-header">
  <div class="nav-brand">◊ Think Twice</div>
  
  <nav class="nav-links">
    <a href="<?= ROOT_PATH ?>/dashboard.php" class="common-link">Dashboard</a>
    <a href="<?= ROOT_PATH ?>/pos.php" class="common-link">Point of Sale</a>
    <a href="<?= ROOT_PATH ?>/suppliers.php" class="common-link">Suppliers</a>
    <a href="<?= ROOT_PATH ?>/reports.php" class="common-link">Reports</a>
    <a href="<?= ROOT_PATH ?>/itemsandInventory.php" class="common-link">Inventory</a>
    <a href="<?= ROOT_PATH ?>/sacred/admin.php" class="common-link">Admin</a>
  </nav>

  <div class="nav-logout">
    <form action="<?= ROOT_PATH ?>/auth/logout.php" method="POST" style="margin: 0;">
      <button type="submit" class="logout-btn">Logout 🚪</button>
    </form>
  </div>
</header>

<script>
    const path = window.location.pathname;

    document.querySelectorAll('.common-link').forEach(link => {
        const href = link.getAttribute('href');

        // Inventory link: active on the main page OR anything inside /inventory/
        if (href === '<?= ROOT_PATH ?>/itemsandInventory.php') {
            if (path === href || path.startsWith('<?= ROOT_PATH ?>/inventory/')) {
                link.classList.add('current');
            }

        // Reports link: active on reports.php AND any /reports/ sub-page
        } else if (href === '<?= ROOT_PATH ?>/reports.php') {
            if (path === href || path.startsWith('<?= ROOT_PATH ?>/reports/')) {
                link.classList.add('current');
            }

        // All other links: exact match only
        } else if (path === href) {
            link.classList.add('current');
        }
    });
</script>