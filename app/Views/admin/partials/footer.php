        </div>
    </main>
</div>
<?php
$appJsPath = public_path('assets/js/app.js');
$appJsVersion = is_file($appJsPath) ? (string) filemtime($appJsPath) : '1';
?>
<script src="<?= e(asset('js/app.js') . '?v=' . $appJsVersion); ?>"></script>
</body>
</html>
