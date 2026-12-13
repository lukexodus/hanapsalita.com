# Postmortem: a database password in a public repository

**What happened.** `model/database.php` held the MySQL password for this site as a string
literal. The repository is public, so that password was readable by anyone for as long as the
file has existed in the history — which is every commit that touches it, not just the latest.

**Why it was exploitable.** The class opens the connection itself
(`new PDO(...)`), so the password has to exist somewhere at runtime. Writing it next to the
host, database name and username was the shortest path at the time and looked local.

**Impact.** Anyone who read the file had working credentials for the site's database. The site
is retired, which limits what a reader can do with them today, but a retired site is not a
rotated password: the database and its host account may still exist.

**What was done.**

1. The password was removed from `model/database.php`. The class now takes it from
   `model/db.config.php` (ignored by git, with `model/db.config.example.php` as the template) or
   from the `HANAPSALITA_DB_PASSWORD` environment variable. If neither is present, the site
   fails loudly with a message that names the fix instead of connecting with an empty password.
2. The literal was purged from every commit with `git-filter-repo --replace-text`, and `main`
   was force-pushed. Existing clones and forks keep the old history; only this repository's
   history is clean.
3. `model/db.config.php` was added to `.gitignore` so the replacement cannot be committed by
   accident.

**What still has to happen, and cannot be done from this repository:** rotate the database
password at the host, or drop the database and the account if the site is finished. A purge
does not un-leak anything already scraped, and it does not change the credential. Rotation is
the fix; the purge is hygiene for future clones.

**Lesson worth keeping.** "It is only a small site" is the condition under which credentials end
up next to the code that uses them. The rule is the same at every size: configuration lives
outside the repository, and the example file documents the shape without the value.
