# InfinityFree upload guide

This guide prepares the YMCA Sierra Leone student portal for InfinityFree. The site has not been uploaded or deployed.

## 1. Create the hosting account

Create an InfinityFree account and a hosting account. Choose a free subdomain or connect a domain you already own. Write down the exact domain you will use; do not put a guessed domain in the app config.

## 2. Create the MySQL database

In the hosting control panel, create a MySQL database and keep these four values somewhere private:

- Database host/server
- Full database name
- Full database username
- Database password

Use the exact values shown in the panel. Shared hosts often add an account prefix to the database name and username. Do not replace the database host with `localhost` unless the panel explicitly says to use it.

## 3. Choose the PHP version

Select PHP 8.1 or later in the control panel. The app needs the PDO MySQL and Fileinfo extensions. Confirm both are enabled if the panel lists extensions.

The app accepts profile pictures up to 2 MiB and resource files up to 8 MiB. The PHP settings must allow at least:

```text
upload_max_filesize = 8M
post_max_size = 9M
```

The larger `post_max_size` leaves room for the rest of the form. If the host's limits are lower and cannot be changed, lower the matching app limits and test uploads again.

## 4. Import the production database

1. Open phpMyAdmin from the hosting control panel.
2. Select the empty database you created.
3. Use **Import** and choose `database/production.sql` from your local project.
4. Confirm the import completed and that the database has 10 tables and five resource records.

This export does not create or select a database, and it has no user rows or default admin password. Do not import the root `database.sql` on the live site; it is for local development and drops existing project tables.

## 5. Build and upload the site files

From the project folder on your Mac, run:

```sh
sh tools/build-deploy.sh
```

The script creates `deploy/ymca-sl-portal-YYYYMMDD.zip`. It includes the PHP app, assets, shared includes, admin pages, upload protection files and the production config example. It leaves out docs, tools, SQL dumps, local config, logs and uploaded user files.

Extract the ZIP on your computer. Upload the **contents** of the extracted folder into the hosting account's `htdocs` folder using FTP or the file manager. Do not upload the ZIP as a nested folder, and do not upload `database.sql`, the `database/` folder, or `tools/`.

## 6. Create the production config on the server

In the server's `config/` folder, copy `config/config.production.example.php` to `config/config.production.php`. Edit the new file on the server and replace every example value with the values you collected:

- `APP_URL`: the exact `https://` domain for the site, with no trailing slash. If the app is in a subfolder, include that path.
- `APP_BASE_PATH`: leave blank for the htdocs root; otherwise set the app's path without leading or trailing slashes.
- `db_host`, `db_name`, `db_user`, `db_pass`: the exact database values from the control panel.
- `APP_ENV`: keep this set to `production`.
- `ERROR_LOG`: leave blank to use a temporary folder outside the public site where available. If that is not writable, the app falls back to a log file under the protected `config/` folder. You may set a private writable path if the host provides one.

The deployed app selects `config.production.php` automatically when it exists. Never copy `config.local.php` to the server or commit the completed production file. The `.htaccess` rules block direct web requests to `config/`.

## 7. Check upload permissions and HTTPS

Make sure `uploads/`, `uploads/profiles/` and `uploads/resources/` exist and PHP can write to them. Use the hosting file manager's normal writable-folder permissions; do not set permissions to `777`. Uploads are limited by the app and uploaded script extensions are denied by `uploads/.htaccess`.

Enable the free SSL certificate in the hosting control panel and wait until the domain opens over HTTPS. The root `.htaccess` redirects non-local HTTP requests to HTTPS when the production config is installed. It also checks `HTTP_X_FORWARDED_PROTO` so an HTTPS-terminating proxy is recognised.

## 8. Create the first admin safely

1. Open the live site and sign up with the account you want to administer the portal.
2. On your computer, make a copy of `database/make-admin.sql.example` and replace its example email with the exact email used for signup.
3. In phpMyAdmin, select the live database and run the edited SQL once.
4. Check that the update affected one row. Sign out and back in; the account should now have the admin pages.

The example SQL promotes an existing active account. It does not create a shared default password. Keep the edited SQL on your computer and do not upload it.

## 9. Smoke-test the live site

- [ ] Home page and photos load.
- [ ] Text has no mojibake (garbled characters).
- [ ] Signup works.
- [ ] Login and logout work.
- [ ] Dashboard opens after login.
- [ ] Profile picture upload works with a small JPG, PNG or WEBP file.
- [ ] Events pages open; create a test event from the admin page if the list is empty.
- [ ] Learning resource links open and a permitted resource file can be uploaded.
- [ ] A community post can be created.
- [ ] Admin dashboard, users, events, resources, moderation and reports open.
- [ ] A made-up URL shows the site's 404 page.
- [ ] A direct request to `/config/` is denied.
- [ ] A direct request to `/uploads/test.php` is denied.
- [ ] No PHP warnings or stack traces appear in the browser.

## Troubleshooting

- **Blank page:** Check the selected PHP version and the host's PHP error log. Confirm `config.production.php` parses and its `APP_ENV` is `production`.
- **“Access denied for user”:** Recheck the database host, full prefixed database name and full prefixed username in `config.production.php`, then check the password.
- **Uploads fail:** Confirm the three upload folders are writable. Check the host's `upload_max_filesize` and `post_max_size`; the app limits are 2 MiB for avatars and 8 MiB for resources.
- **Pages appear without CSS:** Upload the ZIP contents directly into `htdocs`. If using a subfolder, check `APP_URL` and `APP_BASE_PATH`; the app also detects its folder from the request path.
- **Login loops back to login:** Check that browser cookies are enabled and HTTPS is working. The app sets Secure cookies for HTTPS requests and recognises `HTTP_X_FORWARDED_PROTO`.
- **A browser-check or rate-limit page appears:** This may be the free host's own protection rather than the app. Wait a while, use a normal browser session and avoid repeatedly refreshing or submitting forms during testing.

## Hosting limits and email

Free hosting does not guarantee uptime and may enforce account, traffic, storage or upload limits. The portal does not send email or rely on `mail()`; the footer email links only open an email app. Password reset and email delivery are not implemented.
