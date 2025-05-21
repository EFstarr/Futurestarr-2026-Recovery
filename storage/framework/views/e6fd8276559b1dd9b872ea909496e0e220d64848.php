
<?php
    $devServer = 'http://localhost:5173';
    $hotFile = public_path('hot');
?>

<?php if(file_exists($hotFile)): ?>
    <script type="module" src="<?php echo e($devServer); ?>/@vite/client"></script>
    <script type="module" src="<?php echo e($devServer); ?>/resources/js/app-v2.js"></script>
<?php else: ?>
    <?php
        $manifest = json_decode(file_get_contents(public_path('build/.vite/manifest.json')), true);
        $js = $manifest['resources/js/app-v2.js']['file'];
        $css = $manifest['resources/js/app-v2.js']['css'][0] ?? null;
    ?>

    <?php if($css): ?>
        <link rel="stylesheet" href="<?php echo e(asset('build/' . $css)); ?>">
    <?php endif; ?>
    <script type="module" src="<?php echo e(asset('build/' . $js)); ?>"></script>
<?php endif; ?><?php /**PATH /home/customer/www/staging2.futurestarr.com/resources/views/partials/vite.blade.php ENDPATH**/ ?>