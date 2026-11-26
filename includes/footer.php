    </main>
    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="footer-brand">
                <span class="logo-text">Beautysphere</span>
                <p>Curated beauty essentials for everyday rituals.</p>
            </div>
            <div class="footer-links">
                <a href="<?= url('customer/shop.php') ?>">Shop</a>
                <a href="<?= url('customer/login.php') ?>">Account</a>
            </div>
            <p class="footer-copy">&copy; <?= date('Y') ?> Beautysphere. Local development project.</p>
        </div>
    </footer>
    <script src="<?= url('assets/js/validation.js') ?>"></script>
    <?php if (!empty($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="<?= url($script) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
