# Deploying Deen The Bookman to cPanel

This guide puts the shop live on normal cPanel shared hosting. You do **not** need SSH, Node.js, a queue worker or a cron job.

You need:

- PHP 8.2 or newer
- MySQL or MariaDB

There are two ways to deploy:

- **cPanel Terminal (fastest):** follow the next section, "Deploy with cPanel Terminal".
- **No Terminal:** skip that section and follow steps 1–7, which use File Manager and the `/install` page.

---

## Deploy from GitHub with cPanel Terminal

The server downloads the code from GitHub. `deploy.sh` then installs the PHP packages (Composer) and sets everything up.

**1. Connect the server to GitHub.** You do this once; skip it if the repository is public. It gives the server a read-only key for this repository.

```bash
mkdir -p ~/.ssh && chmod 700 ~/.ssh
ssh-keygen -t ed25519 -f ~/.ssh/github_deploy -N "" -C "cpanel-deploy"
cat >> ~/.ssh/config <<'EOF'
Host github.com
  Hostname ssh.github.com
  Port 443
  User git
  IdentityFile ~/.ssh/github_deploy
  IdentitiesOnly yes
EOF
chmod 600 ~/.ssh/config
cat ~/.ssh/github_deploy.pub
```

Copy the line that starts with `ssh-ed25519`. On GitHub, open the repository → **Settings → Deploy keys → Add deploy key**, paste it, leave "Allow write access" unticked, and save.

**2. Download the code and install.**

```bash
git clone git@github.com:inzrauae/bookshop-web.git ~/deenthebookman
cd ~/deenthebookman
bash deploy.sh          # installs packages, creates .env, then stops
nano .env               # set APP_URL, DB_DATABASE, DB_USERNAME, DB_PASSWORD (in quotes), MAIL_*
bash deploy.sh --demo   # creates tables + admin account (leave out --demo for an empty shop)
```

For a **public** repository, use `git clone https://github.com/inzrauae/bookshop-web.git ~/deenthebookman` instead.

**3. Point the domain at `deenthebookman/public`.** See step D below.

**Updating later:** push your changes to GitHub, then run:

```bash
cd ~/deenthebookman && git pull && bash deploy.sh
```

---

## Deploy with cPanel Terminal (zip upload)

`deploy.sh`, included in the zip, does the server work for you:

- checks the PHP version and extensions;
- creates `.env` and the app key;
- sets folder permissions;
- creates the database tables and categories;
- creates your admin account;
- turns on caching.

It is safe to run again after every update.

**A. On your computer.** In PowerShell, in the project folder, run `.\build-deploy.ps1`. This creates `build\deenthebookman-deploy.zip`. You can ignore the two keys it prints: the script creates the key on the server.

**B. In cPanel**

1. In **MultiPHP Manager**, set your domain to **PHP 8.2** or newer.
2. In **MySQL® Database Wizard**, create a database and a user, and give the user **ALL PRIVILEGES**. Write down the full names (e.g. `cpuser_bookshop`) and the password.
3. In **File Manager**, upload `deenthebookman-deploy.zip` to your **home folder**, the one that contains `public_html`.

**C. In cPanel → Terminal**, run:

```bash
mkdir -p ~/deenthebookman
cd ~/deenthebookman
unzip -q -o ~/deenthebookman-deploy.zip
rm ~/deenthebookman-deploy.zip

bash deploy.sh          # first run: creates .env and stops
nano .env               # fill in the settings below, then save: Ctrl+O, Enter, Ctrl+X
bash deploy.sh --demo   # --demo adds sample books/posts/reviews; leave it out for an empty shop
```

In `.env`, set at least these values:

- `APP_URL=https://www.deenthebookman.lk`
- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- the `MAIL_*` lines (see step 5)
- if SSL is not active yet: `SESSION_SECURE_COOKIE=false`

The second run asks for the **admin email** and a **password** (at least 8 characters). The password is hidden while you type.

**D. Point the domain at the `public` folder.** Pick one:

- **Recommended:** go to **cPanel → Domains → Manage**, set the Document Root to `deenthebookman/public`, and save.
- **If the document root can't be changed** (common for the main domain), replace `public_html` with a link in Terminal:

  ```bash
  mv ~/public_html ~/public_html_old
  ln -s ~/deenthebookman/public ~/public_html
  ```

  If the site shows "403 Forbidden" after this, your host blocks symlinks. Undo it with `rm ~/public_html && mv ~/public_html_old ~/public_html`, then use Option B in step 4 instead.

Open your domain. The shop and `/admin` should work straight away.

> **If `deploy.sh` says PHP is too old:** cPanel's Terminal sometimes runs an older PHP than your website. The script searches for PHP 8.2+ automatically. You can also choose it yourself:
> `PHP=/opt/cpanel/ea-php82/root/usr/bin/php bash deploy.sh`

**Updating later via Terminal:**

```bash
cd ~/deenthebookman
unzip -q -o ~/deenthebookman-deploy.zip && rm ~/deenthebookman-deploy.zip
bash deploy.sh
```

Your `.env`, photos and database are kept.

---

## 1. Build the upload zip (on your computer)

Open PowerShell in the project folder and run:

```powershell
.\build-deploy.ps1
```

The script:

- creates `build\deenthebookman-deploy.zip`, which already includes the `vendor` folder;
- leaves out tests, the design files and local data;
- prints two lines like these:

```
APP_KEY=base64:xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx=
INSTALL_KEY=3f9c0e...
```

**Keep these two lines.** You will paste them into `.env` in step 5.

> If PowerShell blocks the script, run it once with:
> `powershell -ExecutionPolicy Bypass -File .\build-deploy.ps1`

---

## 2. Set the PHP version

1. In cPanel, open **MultiPHP Manager**.
2. Select your domain and choose **PHP 8.2** (8.3 or 8.4 also work).
3. Open **Select PHP Version → Extensions**, if your host has it.
4. Make sure these extensions are ticked:

   `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `dom`, `ctype`, `curl`

   Most hosts enable them by default.

---

## 3. Create the database

1. Open **cPanel → MySQL® Database Wizard**.
2. Create a database, for example `bookshop`. cPanel names it `cpaneluser_bookshop`.
3. Create a user with a strong password.
4. On the privileges screen, tick **ALL PRIVILEGES**.
5. Write down the full database name, the full user name and the password.

---

## 4. Upload the files

Pick **one** of the two options.

### Option A (recommended): app outside `public_html`

The safest option. Only the `public` folder can be reached from the web.

1. Open **File Manager** and go to your home folder, the one that *contains* `public_html`.
2. Create a folder called `deenthebookman`.
3. Upload `deenthebookman-deploy.zip` into it.
4. Right-click the zip, choose **Extract**, then delete the zip.
5. Go to **cPanel → Domains**, click **Manage** next to your domain, and set the **Document Root** to:

   ```
   deenthebookman/public
   ```

   Save.

> Some hosts do not let you change the document root of the *primary* domain. If that is your case, use Option B, or ask your host to point it to `deenthebookman/public`.

### Option B: everything inside `public_html`

Use this when you cannot change the document root.

1. Open **File Manager → public_html**.
2. Delete or move any old site files, such as `index.html` or a default `cgi-bin` page.
3. Upload `deenthebookman-deploy.zip` into `public_html` and **Extract** it there.

   You should now see `app`, `public`, `vendor`, `.htaccess` and so on directly inside `public_html`.

4. Delete the zip.

The `.htaccess` file in the project root sends every visitor into `public/`. This keeps `.env`, `vendor` and `storage` from ever being downloaded.

---

## 5. Create the `.env` file

1. In File Manager, click **Settings** (top right), tick **Show Hidden Files (dotfiles)** and save.
2. In the project folder (`deenthebookman` or `public_html`), copy **`.env.example`** to **`.env`**.
3. Right-click `.env` and choose **Edit**.
4. Fill in at least these values:

| Setting | What to enter |
|---|---|
| `APP_URL` | Your full site address, e.g. `https://www.deenthebookman.lk`. No slash at the end. |
| `APP_KEY` | The `APP_KEY=` line printed in step 1 |
| `INSTALL_KEY` | The `INSTALL_KEY=` line printed in step 1 |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | The values from step 3 |
| `MAIL_*` | See below |

**Email (for order confirmations and the contact form):**

1. Create a mailbox in **cPanel → Email Accounts**, for example `no-reply@deenthebookman.lk`.
2. Open **Connect Devices** for that mailbox to see its SMTP details. Usually they are:

```
MAIL_MAILER=smtp
MAIL_HOST=mail.deenthebookman.lk
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=no-reply@deenthebookman.lk
MAIL_PASSWORD=the-mailbox-password
MAIL_FROM_ADDRESS="no-reply@deenthebookman.lk"
```

> No SSL certificate yet? Install the free one first (**cPanel → SSL/TLS Status → Run AutoSSL**). Until it works, set `SESSION_SECURE_COOKIE=false` and use `http://` in `APP_URL`. Otherwise login and checkout will not keep you signed in.

---

## 6. Run the web installer

1. Open `https://your-domain/install` in your browser.
2. Check that every item in the checklist is green.
3. Enter:
   - the **Install key** (the `INSTALL_KEY` value);
   - the **admin name, email and password** you want to use.
4. Decide on **Add sample books, blog posts & reviews**. It is ticked by default. Untick it if you want to start with an empty shop. Sample data can be deleted later from the admin panel.
5. Click **Install Now**.

The installer:

- creates all tables;
- adds the book categories;
- creates your admin account;
- locks itself, so `/install` shows "Not Found" from then on.

**After installing**, edit `.env` and clear the install key (`INSTALL_KEY=`) for extra safety.

---

## 7. First things to do in the admin panel

1. Log in at `https://your-domain/login`.
2. Open `https://your-domain/admin`.
3. Work through **Settings**:
   - shop phone, WhatsApp number, email and address;
   - **bank account details** (shown to customers who choose bank transfer);
   - delivery fee and the free-delivery limit;
   - Facebook, Instagram, YouTube and TikTok links;
   - Google Maps embed for the contact page;
   - the date and place of your **next pop-up book sale** (shown on the homepage).
4. In **Books**, delete the demo books if you added them, then add your real stock. A book without a photo gets a neat generated cover.
5. In **Reviews**, replace the sample reviews with real customer reviews, or hide them.
6. Place a test order to check that the order emails arrive.

---

## 8. Optional speed boost

If your host has **cPanel → Terminal** or SSH, run this in the project folder:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

**After any later `.env` change**, run `php artisan config:clear`, or the old values stay in use.

---

## Updating the site later

1. Build a new zip with `.\build-deploy.ps1`.
2. Upload it and extract it over the old files. Your `.env`, uploaded photos and database are not in the zip, so they are kept.
3. If you have cPanel Terminal, run `bash deploy.sh` in the project folder. It updates the database and refreshes the caches.
4. Without Terminal, there's nothing more to do unless the update changes the database. In that case, ask your host to run `php artisan migrate --force` for you.

---

## Troubleshooting

| Problem | Fix |
|---|---|
| **500 error / blank page** | Open `storage/logs/laravel-YYYY-MM-DD.log` to see the reason. Most often `.env` is missing, `APP_KEY` is empty or the database details are wrong. |
| **"Index of /" or a file list** | The document root does not point at `public` (Option A), or the root `.htaccess` is missing (Option B). |
| **Pages other than the homepage show 404** | `.htaccess` files were not uploaded. Turn on hidden files and check that `public/.htaccess` exists. |
| **Site looks unstyled** | `APP_URL` is wrong, or it is `https` while the site loads on `http`. Fix `APP_URL` and run `php artisan config:clear` if you cached config. |
| **Cannot stay logged in / "Page expired"** | The site is on `http` while `SESSION_SECURE_COOKIE=true`. Enable SSL or set it to `false`. |
| **Photo upload fails** | The limit is 4 MB per photo. If the host's limit is lower, raise `upload_max_filesize` and `post_max_size` to 8M in **MultiPHP INI Editor**. |
| **Emails not arriving** | Recheck the `MAIL_*` values, or try `MAIL_PORT=587` with `MAIL_SCHEME=smtp`. Orders are still saved even if sending email fails. |
| **Permission errors** | Folders should be `755` and files `644`. `storage`, `bootstrap/cache` and `public/uploads` must be writable. |
| **Forgot the admin password** | Use **Forgot password** on the login page, or in Terminal run `php artisan shop:admin you@example.com --password=NewPass123`. |
