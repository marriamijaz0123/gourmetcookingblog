# 🌐 Hosting GourmetLog on InfinityFree (Free)

Follow these specific steps to get your cooking blog live on **InfinityFree** for free!

---

## 🏗️ Step 1: Prepare your Project
1.  Open your **COOKING BLOG** folder.
2.  Select all files and folders (except `.vscode` and `DEPLOYMENT_GUIDE.md`).
3.  Right-click and **Compress to ZIP file**.

---

## ☁️ Step 2: InfinityFree Setup
1.  **Account**: Create an account at [InfinityFree.com](https://www.infinityfree.com/).
2.  **Control Panel**: Log in and click **"Create Account"** to get a free subdomain (e.g., `myrecipeblog.infy.uk`).
3.  **Manage**: Once active, click **"Manage"** and go to **"Control Panel"**.

---

## 📂 Step 3: Uploading Files
1.  In the Control Panel, click **Online File Manager**.
2.  Open the **`htdocs`** folder (this is where the website lives). **Delete** any default files inside (like `index2.html` or `do_not_upload_here`).
3.  Click **Upload** -> **Upload Zip**.
4.  Select your project ZIP.
5.  After upload, **Right-click** the ZIP and select **Extract**.
6.  **Crucial Structure Check**: Make sure your folders (`app`, `public`, `database`) are directly inside `htdocs`, not inside another subfolder.

---

## 🛠️ Step 4: Important Settings for InfinityFree

### 1. PHP Version
InfinityFree usually defaults to PHP 7.4 or 8.2. 
- Go to your Control Panel -> **PHP Config**.
- Ensure it is set to **PHP 8.2** (recommended).

### 2. Permissions (Write Access)
InfinityFree handle permissions differently than standard VPS. If you get a "Database Locked" error:
- In File Manager, right-click the **`database`** folder and the **`database/blog.sqlite`** file.
- Look for **Permissions** (or CHMOD) and ensure they are set to **755** (standard for InfinityFree).

### 3. Fixing Redirects (If needed)
If you click a link and get a 404, your `.htaccess` might need a "RewriteBase".
- Edit `htdocs/public/.htaccess` in the File Manager.
- Add `RewriteBase /` right after `RewriteEngine On`.

---

## 🏁 Step 5: Test Your Site
Visit your free URL (e.g., `http://myrecipeblog.infy.uk`).

### **💡 Pro-Tip for InfinityFree:**
- **Zero Cost**: Your site will stay live forever as long as it gets at least one visitor every few months.
- **SSL**: You can get a free SSL certificate in the InfinityFree dashboard under the "Free SSL Certificates" tab to get that secure **HTTPS** padlock.

**Your Admin URL will be**: `yourdomain.infy.uk/admin`

Enjoy your global cooking blog! 👨‍🍳🌍✨
