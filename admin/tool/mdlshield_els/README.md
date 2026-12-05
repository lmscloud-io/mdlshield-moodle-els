# tool_mdlshield_els

The admin tool that ships in every branch of **MDL Shield Extended Lifecycle
Support (MDL Shield ELS)**, the security backports for Moodle versions past
their end of life.

In a site running an MDL Shield ELS branch it:

- shows a banner on the admin notifications page (Site administration >
  Notifications) naming the release the site is on, with a link to its report;
- shows the release report (the issues the release covers) under Site
  administration > Plugins > Admin tools > MDL Shield ELS, to site
  administrators only;
- makes every release a plugin upgrade, so Moodle purges all site caches when
  the code changes.

It stores no data and changes nothing in the site.

## How it is used

Each MDL Shield ELS release copies this tool into `admin/tool/mdlshield_els/`
of the published branch and writes two things per release:

- `classes/release.php`: the release tag, date, counts and the lists of issues
  the report shows;
- `$plugin->version` (the release stamp, `YYYYMMDDNN`) and `$plugin->release`
  (the release tag followed by this tool's version) in `version.php`.

It also adds one guarded call to `core_admin_renderer::admin_notifications_page()`
in `admin/renderer.php`, which renders the banner when this tool is present.

On a plain Moodle the tool installs and works, showing "preview" as its
release; the tests that check a published branch are skipped.

Supports Moodle 3.9 and later; keep the code valid for PHP 7.4.
