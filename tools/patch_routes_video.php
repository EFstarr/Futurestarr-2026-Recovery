<?php
$f = 'routes/web.php';
$orig = file_get_contents($f);
$patched = $orig;

/* Fix: GET video/calling-cancel -> BuyerController@videoCallingCancel */
$patched = preg_replace(
    '#Route::get\((["\'])video/calling-cancel\1,\s*(["\'])BuyerController\2\)#',
    "Route::get('video/calling-cancel', [\\App\\Http\\Controllers\\BuyerController::class, 'videoCallingCancel'])",
    $patched
);

/* Fix: POST video/video-get-receiver-data -> AudioVideoController@videoGetReceiverData */
$patched = preg_replace(
    '#Route::post\((["\'])video/video-get-receiver-data\1,\s*(["\'])AudioVideoController\2\)#',
    "Route::post('video/video-get-receiver-data', [\\App\\Http\\Controllers\\AudioVideoController::class, 'videoGetReceiverData'])",
    $patched
);

if ($patched === null) { fwrite(STDERR, "preg_replace error\n"); exit(1); }
if ($patched !== $orig) {
    copy($f, $f.'.bak.'.time());
    file_put_contents($f, $patched);
    echo "Patched $f\n";
} else {
    echo "No changes needed\n";
}
