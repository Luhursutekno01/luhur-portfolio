<footer class="admin-footer">
    © <?= date('Y'); ?> Luhur Sutekno • Dashboard CMS v1.0
</footer>

<script>
window.BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>assets/js/dashboard.js"></script>

</body>
</html>
