# Social media web dev exam
This is a repo for my web development first semester exam - social media project.

## Fresh installation

`db/socialsDB.sql` starts with `DROP DATABASE IF EXISTS socialsDB`. Import it only when creating a new database. Do not import it over a database that already has Growum accounts or posts.

1. In phpMyAdmin, import `db/socialsDB.sql`. The script creates `socialsDB`, its tables, views, triggers, indexes, platform information, and the fictional demo community (posts, comments, likes, and profile images under `uploads/`).
2. Copy `includes/constants.example.php` to `includes/constants.php`.
3. In `includes/constants.php`, set the database user and password. `includes/connection.php` uses the `DSN`, `DB_USER`, and `DB_PASS` constants from that file. The database name in the example is `socialsDB`.

### Demo community

The installation script includes eight fictional demo accounts so Feed, Pinned, Hot Pictures, and Activity are populated after import. Each demo account has its own random password hash. Those plaintext passwords were never stored and are not published, so the demo users cannot be logged into with a shared known password.

Matching demo images live in `uploads/` (avatars) and `uploads/posts/` (post photos). Other uploaded files stay out of Git.

The relational data model diagram is in `db/growum-rdm.png`.

## First administrator

Register a new account for yourself; do not try to log in as a demo user.

1. Open `signup.php` and create the account that should become the administrator.
2. In phpMyAdmin, select `socialsDB` and run the statement below. Replace `your_username` with the username registered in step 1.

```sql
UPDATE userAccount
INNER JOIN role ON role.name = 'admin'
SET userAccount.role_id = role.id
WHERE userAccount.username = 'your_username';
```

3. Log in through `login.php`. The account now has the admin role, so Growum shows the admin dashboard.

Until that statement is run, the registered account remains a normal user.
