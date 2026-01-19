<?php
/**
 * Ultimate WordPress Auto-Installer with Self-Destruct
 * Features: DB Path Fix, Success UI, One-Click Delete
 */

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$domain   = $_SERVER['HTTP_HOST']; 
$base_url = $protocol . $domain;
$path     = getcwd();
$wp_bin   = "/usr/local/bin/wp"; 

$message = ""; $status_class = "hidden"; $debug_log = "";
$installed_successfully = false;

// 1. File deletion logic (Self-Destruct)
if (isset($_POST['delete_self'])) {
    unlink(__FILE__);
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
            <h2 style='color:red;'>File Deleted Successfully!</h2>
            <p>For security, this installer has been removed from your server.</p>
            <a href='$base_url'>Go to Home</a>
         </div>");
}

// 2. Check if WordPress is already installed
$is_already_installed = file_exists($path . '/wp-config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['start_install']) && !$is_already_installed) {
    $db_name  = $_POST['db_name'];
    $db_user  = $_POST['db_user'];
    $db_pass  = $_POST['db_pass'];
    $wp_user  = $_POST['wp_user'];
    $wp_pass  = $_POST['wp_pass'];
    $wp_email = $_POST['wp_email'];

    putenv('HOME=' . $path);
    $wp = "php -d memory_limit=512M " . $wp_bin; 
    
    // Create database using PHP
    $conn = new mysqli('localhost', $db_user, $db_pass);
    if ($conn->connect_error) {
        $message = "DB Connection Failed: " . $conn->connect_error;
        $status_class = "bg-red-100 text-red-700 border-red-500";
    } else {
        $conn->query("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $conn->close();

        $commands = [
            "Download" => "$wp core download --allow-root",
            "Config"   => "$wp config create --dbname='$db_name' --dbuser='$db_user' --dbpass='$db_pass' --dbhost='localhost' --allow-root",
            "Install"  => "$wp core install --url='$base_url' --title='WordPress Site' --admin_user='$wp_user' --admin_password='$wp_pass' --admin_email='$wp_email' --allow-root"
        ];

        $is_error = false;
        foreach ($commands as $step => $cmd) {
            $res = shell_exec("cd $path && $cmd 2>&1");
            $debug_log .= "<strong>[$step]:</strong> " . htmlspecialchars(trim($res)) . "<br>";
            if (strpos($res, 'Error') !== false || strpos($res, 'Fatal error') !== false) { 
                $is_error = true; break; 
            }
        }
        $installed_successfully = !$is_error;
    }
}
?>
