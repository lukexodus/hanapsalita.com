# HanapSalita

A Tagalog word finder, hand-coded in PHP and retired. You typed letters you had — a crossword
clue, a scrambled word, a word missing letters — and the site answered with candidate words,
each on its own page so it could be found by search.

At its peak it averaged around **10,000 users a month**, mostly from people searching for a word
they half-remembered. It was retired once ChatGPT-class models made the same lookup free: the
whole site answered a question a model could answer in one sentence.

Kept public as a record of how it worked, not as something to run. `SECURITY-postmortem-2026-12.md`
explains a credential that was committed here and has since been removed.

## What it does

| Tool | What it answers |
| --- | --- |
| Word finder (`getWordsByParts`) | "what fits these letters at these positions" |
| Unscrambler (`unscrambleWord`) | "what words can I make from these letters" |
| Missing letters (`findMissingLetters`) | "what completes this fragment" |
| Crossword helper (`crossword.php`) | the same, arranged for crossword clues |

Each search renders a page whose `<title>` is the phrase itself, which is what made the long
tail discoverable: the site ranked for individual queries rather than for "word finder".

## Layout

```
index.php            request router, defaults to the tool index (tools.php)
tools.php            the tool picker
crossword.php        crossword-specific entry point
header.php           layout; sets <title> from the search phrase
footer.php           layout; loads the ad-block detector
model/database.php   PDO connection; credentials come from configuration, not source
model/word_db.php    the three word queries
model/search_uri.php how a search phrase becomes a URL and a page
model/search_stats_db.php  counts visits per search phrase
basic_passwords.txt  an unused common-password list, left in the tree
js/blockadblock.js   detected ad blockers
ads.txt              ad network verification
```

## Configuration

The database password is not in this repository. Provide it either as
`model/db.config.php` — copy `model/db.config.example.php`, which git ignores — or as the
`HANAPSALITA_DB_PASSWORD` environment variable. Without one, the site refuses to connect and
says so instead of failing quietly.

## Status

Retired. No longer served from anywhere, and not maintained. If you are reading this to learn
from it, the interesting parts are `model/word_db.php` (the three queries) and `header.php`
(turning a search phrase into a page and a title) — the rest is 2022 PHP doing 2022 PHP things.
