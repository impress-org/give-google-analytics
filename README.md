# Give - Google Analytics Donation Tracking #

Add Google Analytics Enhanced eCommerce tracking functionality to Give to track donations.

## Description ##

This plugin requires the Give plugin activated to function properly. When activated, it adds a small script to the Donation Confirmation page that sends ecommerce data to Google Analytics.

Also, This plugin assumes that you have already added Google analytics tracking code containing your site's Universal Analytics ID in the head of your website.

### Minimum Requirements ###

* WordPress 4.2 or greater
* PHP version 5.3 or greater
* MySQL version 5.0 or greater
* Some payment gateways require fsockopen support (for IPN access)

### Automatic installation ###

Automatic installation is the easiest option as WordPress handles the file transfers itself and you don't need to leave your web browser. To do an automatic install of Give, log in to your WordPress dashboard, navigate to the Plugins menu and click Add New.

In the search field type "Give" and click Search Plugins. Once you have found the plugin you can view details about it such as the the point release, rating and description. Most importantly of course, you can install it by simply clicking "Install Now".

### Manual installation ###

The manual installation method involves downloading our donation plugin and uploading it to your server via your favorite FTP application. The WordPress codex contains [instructions on how to do this here](http://codex.wordpress.org/Managing_Plugins#Manual_Plugin_Installation).

### Updating ###

Automatic updates should work like a charm; as always though, ensure you backup your site just in case.

## Development ##

### Changelog entries ###

A pull request that changes how the plugin behaves adds a changelog entry. From the root of the plugin:

```bash
npx @stellarwp/changelogger add
```

The command asks for the significance (`patch`, `minor` or `major`), the type, the text of the entry and a file name, which defaults to the branch name. It writes a YAML file with that name into `changelog/`. Commit that file with the change.

* The types this plugin uses are `feature`, `enhancement`, `tweak`, `fix` and `security`.
* The text is one sentence about what changed for the person who uses the plugin.
* A change with no effect on how the plugin behaves (tests, docs, CI) needs no entry.

`npx @stellarwp/changelogger validate` checks the files in `changelog/`.

The changelog in `readme.txt` is not edited by hand. The entries in `changelog/` are written into it when a release is prepared.

### Docblocks ###

New or changed code is tagged `@since TBD`. `TBD` becomes the version number when a release is prepared.

### Releases ###

Three workflows prepare, build and deploy a release: [`release-prep.yml`](.github/workflows/release-prep.yml), [`zip.yml`](.github/workflows/zip.yml) and [`release.yml`](.github/workflows/release.yml). Each one can be run by hand with `gh workflow run`, and the NX1 release dashboard starts them for the steps of a release. The comment at the top of each file says what it does and gives the command.

## Changelog ##

### 1.0 ###

* Initial plugin release. Yippee!