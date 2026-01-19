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

// ১. ফাইল ডিলিট করার লজিক (Self-Destruct)
if (isset($_POST['delete_self'])) {
    unlink(__FILE__);
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>
            <h2 style='color:red;'>File Deleted Successfully!</h2>
            <p>For security, this installer has been removed from your server.</p>
            <a href='$base_url'>Go to Home</a>
         </div>");
}

// ২. চেক করা হচ্ছে ওয়ার্ডপ্রেস অলরেডি ইনস্টলড কি না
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
    
    // PHP দিয়ে ডাটাবেজ তৈরি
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WP Pro Installer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen p-4 font-sans text-gray-800">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-8 overflow-hidden">
        
        <div class="text-center mb-8">
            <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl">
                <i class="fab fa-wordpress text-white text-3xl"></i>
            </div>
            <h1 class="text-2xl font-black italic tracking-tighter uppercase">Auto Installer</h1>
        </div>

        <?php if ($is_already_installed && !$installed_successfully): ?>
            <div class="text-center p-6 bg-amber-50 rounded-2xl border border-amber-200">
                <i class="fas fa-exclamation-triangle text-amber-500 text-3xl mb-3"></i>
                <h2 class="text-lg font-bold">Already Installed!</h2>
                <p class="text-xs text-amber-700 mb-4">A WordPress installation exists in this folder.</p>
                
                <form method="post" onsubmit="return confirm('Are you sure you want to delete this installer file?');">
                    <button type="submit" name="delete_self" class="w-full py-3 bg-red-600 text-white font-bold rounded-xl shadow-lg hover:bg-red-700">
                        <i class="fas fa-trash-alt mr-2"></i> DELETE THIS SCRIPT
                    </button>
                </form>
                <a href="<?php echo $base_url; ?>/wp-admin" class="mt-4 block text-sm font-bold text-blue-600 underline tracking-wide">Go to Admin Dashboard →</a>
            </div>

        <?php elseif ($installed_successfully): ?>
            <div class="bg-emerald-50 p-6 rounded-2xl border border-emerald-200">
                <div class="text-center mb-4 text-emerald-600">
                    <i class="fas fa-check-circle text-4xl"></i>
                    <h2 class="text-xl font-bold mt-2">Installation Successful!</h2>
                </div>
                <div class="space-y-3 text-xs bg-white p-4 rounded-xl shadow-inner border border-emerald-100 mb-6">
                    <div class="flex justify-between border-b pb-2"><strong>Admin User:</strong> <span><?php echo htmlspecialchars($wp_user); ?></span></div>
                    <div class="flex justify-between border-b pb-2"><strong>Password:</strong> <span class="text-emerald-600 font-bold"><?php echo htmlspecialchars($wp_pass); ?></span></div>
                    <div class="pt-1"><strong>Admin URL:</strong> <a href="<?php echo $base_url; ?>/wp-admin" class="text-blue-600 underline font-bold"><?php echo $base_url; ?>/wp-admin</a></div>
                </div>

                <form method="post" onsubmit="return confirm('Security Alert: This will delete this installer file forever. Continue?');">
                    <button type="submit" name="delete_self" class="w-full py-4 bg-red-600 text-white font-black rounded-xl shadow-lg hover:bg-red-700 transition transform active:scale-95">
                        <i class="fas fa-shield-alt mr-2"></i> DELETE THIS FILE NOW
                    </button>
                </form>
                <p class="mt-4 text-[10px] text-gray-400 text-center uppercase font-bold">Important: Delete for security</p>
            </div>

        <?php else: ?>
            <?php if($message): ?>
                <div class="<?php echo $status_class; ?> mb-6 p-4 border-l-4 rounded-xl text-xs font-bold"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" class="space-y-4" onsubmit="document.getElementById('btnText').innerText='Installing...';">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="db_name" placeholder="DB Name" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                    <input type="text" name="db_user" placeholder="DB User" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>
                <input type="password" name="db_pass" placeholder="DB Password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                
                <div class="border-t pt-4 space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="text" name="wp_user" placeholder="Admin User" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                        <input type="email" name="wp_email" placeholder="Admin Email" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                    </div>
                    <input type="password" name="wp_pass" placeholder="Admin Password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-blue-500 outline-none text-sm">
                </div>

                <button type="submit" name="start_install" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-lg transform transition active:scale-95">
                    <span id="btnText">INSTALL WORDPRESS</span>
                </button>
            </form>
        <?php endif; ?>

        <?php if($debug_log): ?>
            <div class="mt-6 p-3 bg-gray-900 text-green-400 text-[10px] font-mono rounded-xl max-h-32 overflow-y-auto border border-gray-800"><?php echo $debug_log; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>