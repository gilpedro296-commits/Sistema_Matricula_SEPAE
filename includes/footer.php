    </div><!-- /main-content -->
</div><!-- /app-layout -->

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js?v=<?= time() ?>"></script>
<?php if (isset($pageScript)): ?>
<script src="<?= BASE_URL ?>/assets/js/<?= $pageScript ?>?v=<?= time() ?>"></script>
<?php endif; ?>
</body>
</html>
