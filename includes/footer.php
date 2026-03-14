<script src="<?= BASE_URL ?>/js/main.js?v=<?= VERSION ?>"></script>
<?php if(isset($extraJs)): foreach($extraJs as $js): ?>
<script src="<?= BASE_URL ?>/js/<?= $js ?>?v=<?= VERSION ?>"></script>
<?php endforeach; endif; ?>
</body>
</html>
