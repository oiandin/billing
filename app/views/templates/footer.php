    </div> 

    <footer class="text-center py-3 text-muted">
        <p>&copy; <?php echo date('Y'); ?> BillingApp</p>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php if (isset($scripts)): ?>
        <?php echo $scripts; ?>
    <?php endif; ?>
</body>
</html>

