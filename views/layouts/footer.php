    </main>

    <script src="<?php echo asset('js/app.js'); ?>"></script>
    <script src="<?php echo asset('js/theme.js'); ?>"></script>
    <?php if (isset($additionalScripts)): ?>
        <?php foreach ($additionalScripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>