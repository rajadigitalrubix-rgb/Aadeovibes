<?php
/**
 * Admin Layout — Footer partial
 */
?>
    </main>

</div><!-- /.admin-main -->
</div><!-- /.admin-layout -->

<!-- JavaScript -->
<script src="/assets/js/app.js" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Sidebar Toggle
    const toggleBtn = document.getElementById('admin-menu-toggle');
    const sidebar = document.getElementById('admin-sidebar');
    
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('admin-sidebar--open');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('admin-sidebar--open');
                }
            }
        });
    }
    
    <?= $inlineJs ?? '' ?>
});
</script>

<?php if (!empty($extraJs)): ?>
    <?php foreach ($extraJs as $js): ?>
        <script src="<?= htmlspecialchars($js) ?>" defer></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
