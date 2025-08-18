<?php
$f = 'routes/web.php';
$orig = file($f, FILE_IGNORE_NEW_LINES);
if ($orig === false) { fwrite(STDERR, "Cannot read $f\n"); exit(1); }

$fixed = [];
foreach ($orig as $line) {
    if (strpos($line, "video/calling-cancel") !== false) {
        $line = "Route::get('video/calling-cancel', [\\App\\Http\\Controllers\\BuyerController::class, 'videoCallingCancel'])->name('video.callingCancle');";
    } elseif (strpos($line, "video/video-get-receiver-data") !== false) {
        $line = "Route::post('video/video-get-receiver-data', [\\App\\Http\\Controllers\\AudioVideoController::class, 'videoGetReceiverData'])->name('video.videogetreceiverdata');";
    }
    $fixed[] = $line;
}

if (implode("\n", $fixed) !== implode("\n", $orig)) {
    copy($f, $f.'.bak.'.time());
    file_put_contents($f, implode("\n", $fixed)."\n");
    echo "Patched routes/web.php\n";
} else {
    echo "No changes needed\n";
}
