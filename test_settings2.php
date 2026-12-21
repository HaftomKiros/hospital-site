<?php
chdir(__DIR__);
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make("Illuminate\Contracts\Console\Kernel")->bootstrap();
try {
    $settings = App\Models\SiteSetting::getAllAsArray();
    $html = view("admin.settings", compact("settings"))->render();
    echo "Rendered OK: " . strlen($html) . " bytes\n";
    // Check tab panels
    foreach(["tab-general","tab-hero","tab-about","tab-why","tab-appt","tab-navigation","tab-social"] as $t) {
        $pos = strpos($html, 'id="'.$t.'"');
        if($pos !== false) {
            // Get content length of this panel
            $nextTab = strpos($html, 'id="tab-', $pos+1);
            $panelLen = $nextTab ? $nextTab - $pos : strlen($html) - $pos;
            echo "$t: EXISTS (content: {$panelLen} chars)\n";
        } else {
            echo "$t: MISSING!\n";
        }
    }
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " line " . $e->getLine() . "\n";
}
