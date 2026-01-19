# 🚀 WordPress Auto-Installer (WP-CLI Based)

এই স্ক্রিপ্টটি ব্যবহার করে আপনি আপনার ডেডিকেটেড সার্ভার বা VPS-এ কোনো প্রকার সফটাকুলাস লাইসেন্স ছাড়াই (Softaculous License Inactive) মাত্র এক ক্লিকে ওয়ার্ডপ্রেস ইনস্টল করতে পারবেন। এটি সরাসরি WP-CLI ব্যবহার করে কাজ করে।

## ✨ Features
* **Bypass License Issues:** সফটাকুলাস ফ্রি ভার্সনে ওয়ার্ডপ্রেস ব্লক থাকলে এটি সরাসরি ইনস্টল করতে পারে।
* **Automated DB Creation:** আপনার হয়ে ডাটাবেজ তৈরির কাজ নিজেই করে দেয়।
* **Mobile Friendly UI:** আধুনিক এবং রেসপন্সিভ ডিজাইন।
* **Success Summary:** ইনস্টলেশন শেষে লগইন ইউজারনেম ও পাসওয়ার্ড প্রদর্শন করে।
* **One-Click Self Destruct:** নিরাপত্তার জন্য কাজ শেষে এক ক্লিকেই ফাইলটি ডিলিট করা যায়।

## 🛠️ Prerequisites
* PHP 7.4 or higher
* MySQL/MariaDB access
* [WP-CLI](https://wp-cli.org/) installed on your server (`/usr/local/bin/wp`)

## 🚀 How to Use
1.  এই রিপোজিটরির `wp-install.php` ফাইলটি ডাউনলোড করে আপনার সার্ভারের `public_html` ফোল্ডারে আপলোড করুন।
2.  আপনার ব্রাউজারে `yourdomain.com/wp-install.php` ওপেন করুন।
3.  আপনার ডাটাবেজ ডিটেইলস এবং পছন্দের ওয়ার্ডপ্রেস অ্যাডমিন পাসওয়ার্ড দিন।
4.  **INSTALL NOW** বাটনে ক্লিক করুন।
5.  ইনস্টলেশন শেষে প্রদর্শিত লগইন ডিটেইলস সেভ করুন এবং **DELETE THIS FILE** বাটনে ক্লিক করে সিকিউরিটি নিশ্চিত করুন।

## ⚠️ Security Warning
এই ফাইলটি ব্যবহারের পর অবশ্যই সার্ভার থেকে মুছে ফেলুন। স্ক্রিপ্টে থাকা "Self-Destruct" বাটনটি ব্যবহার করা সবচেয়ে নিরাপদ।

## 📜 License
This project is licensed under the MIT License.