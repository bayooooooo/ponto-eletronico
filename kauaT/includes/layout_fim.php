    </main>
  </div>
  <script src="assets/js/app.js"></script>
  <?php if (!empty($scripts)): foreach ($scripts as $js): ?>
  <script src="assets/js/<?= $js ?>"></script>
  <?php endforeach; endif; ?>
</body>
</html>
