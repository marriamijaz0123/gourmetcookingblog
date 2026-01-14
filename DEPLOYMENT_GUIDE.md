# 🚀 Deployment Guide for GourmetLog

Your cooking blog is ready for the world! Since it's built with PHP and SQLite, it's very easy to host.

## 📋 Prerequisites
- A domain name (e.g., yourname.com)
- Web hosting with PHP support (PHP 8.1 or higher recommended)
- FTP or File Manager access

---

## 🛠️ Step 1: Prepare the Files
1. **Compress the project**: Zip your entire project folder (`COOKING BLOG`). 
2. **Exclude sensitive files**: You don't need to upload things like `.vscode` if they exist.

---

## ☁️ Step 2: Choose a Hosting Provider

### Option A: Shared Hosting (Recommended for Ease)
*Examples: Hostinger, Bluehost, Namecheap, or any local cPanel hosting.*
1. Log in to your hosting **cPanel/Control Panel**.
2. Open **File Manager** and navigate to `public_html`.
3. **Upload** your Zip file and **Extract** it directly into `public_html`.
4. Your structure should look like this:
   - `public_html/.htaccess` (Primary)
   - `public_html/public/`
   - `public_html/app/`
   - `public_html/database/`

### Option B: Free Hosting (Best for Testing)
*Examples: InfinityFree, 000webhost*
- Follow the same steps as Shared Hosting.
- **Note**: Some free hosts may have limitations on file sizes or sessions.

---

## 🔒 Step 3: Important Configuration

### 1. Database Permissions
For the blog to save data (new posts, comments), the server needs to write to the database file.
- Navigate to the `database` folder in your File Manager.
- Right-click `blog.sqlite` and set **Permissions** to `775` or `777`.
- Do the same for the `database/` folder itself.

### 2. Assets Permissions
Ensure the `public/assets/images` folder is writable so you can upload recipe photos.
- Set permissions of `public/assets/images/` to `775`.

### 3. PHP Version
Ensure your hosting is running **PHP 8.1** or newer. You can usually change this in the "Select PHP Version" section of your hosting panel.

---

## 🏁 Step 4: Go Live!
Visit your domain in the browser. You should see your beautiful cooking blog live!

**Admin Credentials:**
- **URL**: `yourdomain.com/admin`
- Use your existing email and password.

---

## ❓ Troubleshooting
- **404 Errors**: Ensure the `.htaccess` files were uploaded (sometimes hidden files are missed).
- **Database Error**: Double-check folder permissions on the `database` directory.
- **Image Upload Error**: Check if the `uploads/` or `assets/` folder has write permissions.

Happy Cooking! 👨‍🍳🔥
