<?php
echo "<h2>PHP GD Extension Test</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>GD Extension Loaded:</strong> " . (extension_loaded('gd') ? 'YES' : 'NO') . "</p>";
echo "<p><strong>GD Functions Available:</strong> " . (function_exists('imagecreate') ? 'YES' : 'NO') . "</p>";
echo "<p><strong>PHP INI File:</strong> " . php_ini_loaded_file() . "</p>";

if (extension_loaded('gd')) {
    $info = gd_info();
    echo "<p><strong>GD Version:</strong> " . $info['GD Version'] . "</p>";
    echo "<p><strong>Supported Formats:</strong> " . implode(', ', array_keys(array_filter($info, function($v) { return $v === true; }))) . "</p>";
} else {
    echo "<p style='color: red;'><strong>GD Extension is NOT loaded!</strong></p>";
    echo "<p>This means your web server is using a different PHP configuration than the command line.</p>";
}
?> 