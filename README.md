# MDL Shield Extended Lifecycle Support (MDL Shield ELS)

Moodle versions past their end of life, with the security fixes Moodle has released since then
backported to them. Each Moodle version is a branch named as Moodle names it, for example
`MOODLE_500_STABLE`. Each branch starts from that version's final Moodle release and adds Moodle's own
fixes on top, so it can be deployed in place of the original.

This `main` branch holds this documentation and the release notes. It is not Moodle.

## Branches

| Moodle | Branch | Latest release | Published | Release notes |
|---|---|---|---|---|
| 5.0.12 | `MOODLE_500_STABLE` | `v5.0.12-els-2026120500` | 2026-12-05 | [v5.0.12-els-2026120500](releases/MOODLE_500_STABLE/v5.0.12-els-2026120500.md) |
| 4.4.12 | `MOODLE_404_STABLE` | `v4.4.12-els-2026120500` | 2026-12-05 | [v4.4.12-els-2026120500](releases/MOODLE_404_STABLE/v4.4.12-els-2026120500.md) |
| 4.3.12 | `MOODLE_403_STABLE` | `v4.3.12-els-2026120500` | 2026-12-05 | [v4.3.12-els-2026120500](releases/MOODLE_403_STABLE/v4.3.12-els-2026120500.md) |
| 4.2.11 | `MOODLE_402_STABLE` | `v4.2.11-els-2026120500` | 2026-12-05 | [v4.2.11-els-2026120500](releases/MOODLE_402_STABLE/v4.2.11-els-2026120500.md) |
| 4.1.22 | `MOODLE_401_STABLE` | `v4.1.22-els-2026120500` | 2026-12-05 | [v4.1.22-els-2026120500](releases/MOODLE_401_STABLE/v4.1.22-els-2026120500.md) |
| 4.0.12 | `MOODLE_400_STABLE` | `v4.0.12-els-2026120500` | 2026-12-05 | [v4.0.12-els-2026120500](releases/MOODLE_400_STABLE/v4.0.12-els-2026120500.md) |
| 3.11.18 | `MOODLE_311_STABLE` | `v3.11.18-els-2026120500` | 2026-12-05 | [v3.11.18-els-2026120500](releases/MOODLE_311_STABLE/v3.11.18-els-2026120500.md) |

Every earlier release's notes are under [releases/](releases/).

## How it works

We take Moodle's own fixes from its git repository and cherry-pick them onto the last commit Moodle
made for each version. Most apply cleanly. Some need adjusting for older code, and those commits are
marked `Backport-Adaptation:` so you can see exactly what we changed.

If a fix is for code that doesn't exist in an older version, we list it as not affected in the
release notes and ship nothing for it.

## Testing

We check every fix for PHP syntax errors and for calls to anything the older version doesn't have.
If Moodle wrote tests for a fix, we run them before and after applying it: they should fail before
and pass after. Then every test runs together on the final build before it's released.

## Installing

Your site's code needs to be a git checkout. For a new checkout of, for example, Moodle 5.0:

```
git clone -b MOODLE_500_STABLE https://github.com/lmscloud-io/mdlshield-moodle-els.git moodle
```

Always give the branch (`-b`): without it you get this documentation branch, not Moodle.

If your site is already a git checkout of Moodle, add this repository to it and switch:

```
git remote add mdlshield https://github.com/lmscloud-io/mdlshield-moodle-els.git
git fetch mdlshield
git checkout -B MOODLE_500_STABLE mdlshield/MOODLE_500_STABLE
```

If your checkout has local commits (your own changes or plugins), merge instead, so they are kept: `git merge mdlshield/MOODLE_500_STABLE`.

Then run Moodle's upgrade, so it applies any database changes the fixes include, in either of
the usual ways:

- in the browser: visit *Site administration > Notifications*, or
- on the command line, as the web server's user: `php admin/cli/upgrade.php --non-interactive`

## Updating

Run `git pull` on the branch (or `git fetch mdlshield` and merge again). A release only ever adds
commits on top of the branch, so updating is always a fast-forward or a clean merge.

Then run Moodle's upgrade, in the browser or on the command line, as under Installing above. Every
release needs it.

We leave Moodle's own version number alone (unless one of Moodle's fixes needs it for a database
upgrade step, as Moodle does itself), so your site keeps reporting the Moodle version it really is
and a later upgrade to a newer Moodle works as normal. Instead, each release bumps the version of our
admin tool, `tool_mdlshield_els`, which is what makes Moodle run its upgrade and clear its caches.

Each release is also tagged, for example `v5.0.12-els-2026120500`: check out a tag to deploy exactly that release.

## In your site

Each branch includes a small admin tool, `tool_mdlshield_els`. It shows which release the site is on in
*Site administration > Notifications*, and the issues the release covers under *Site administration >
Plugins > Admin tools > MDL Shield ELS*. It works entirely offline: it stores no data, collects no
information about your site or its users, and sends nothing anywhere (no telemetry, no update checks,
no connections to us or anyone else). Everything it shows is built into the release.

## Problems and support

If a backport breaks something on your site, or an install or update goes wrong, open an issue on
this repository: https://github.com/lmscloud-io/mdlshield-moodle-els/issues

Do not report security problems in a public issue: see [SECURITY.md](SECURITY.md).
