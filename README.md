# 🚀 WordPress Auto-Installer (WP-CLI Based)

This script allows you to install WordPress on your dedicated server or VPS with just one click, without any Softaculous license (Softaculous License Inactive). It works directly using WP-CLI.

## ✨ Features
* **Bypass License Issues:** Installs WordPress directly even if blocked in Softaculous free version.
* **Automated DB Creation:** Creates the database automatically for you.
* **Mobile Friendly UI:** Modern and responsive design.
* **Success Summary:** Displays login username and password after installation.
* **One-Click Self Destruct:** Delete the file with one click for security after completion.

## 🛠️ Prerequisites
* PHP 7.4 or higher
* MySQL/MariaDB access
* [WP-CLI](https://wp-cli.org/) installed on your server (`/usr/local/bin/wp`)

## 🚀 How to Use
1. Download the `wp-install.php` file from this repository and upload it to your server's `public_html` folder.
2. Open `yourdomain.com/wp-install.php` in your browser.
3. Enter your database details and preferred WordPress admin password.
4. Click the **INSTALL NOW** button.
5. Save the login details displayed after installation and click **DELETE THIS FILE** to ensure security.

## ⚠️ Security Warning
Always delete this file from your server after use. Using the "Self-Destruct" button included in the script is the safest method.

## 📜 License
This project is licensed under the MIT License.