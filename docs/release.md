# Release checklist

[Documentation](README.md) / [Contributing](../CONTRIBUTING.md) / [Changelog](../CHANGELOG.md) / [العربية](release.ar.md)

Use this checklist for a patch release from the source repository. A Git tag makes a version installable from GitHub for readers with access. Public repository access and a Packagist listing are separate decisions.

## 1. Verify the candidate

- [ ] Update the [changelog](../CHANGELOG.md), Arabic and English installation examples, compatibility notes and third-party notices.
- [ ] Run the [full verification sequence](../CONTRIBUTING.md#verify-changes) on the candidate. Review any changed screenshot and the [accessibility limits](accessibility.md).
- [ ] Check the diff and scan all Git refs for credentials, personal details and real customer data. Review commit and tag authors separately.
- [ ] Confirm that the npm project remains private. It builds the assets for this Composer library.

## 2. Inspect the distribution

Run the archive check on a clean, committed revision. It compares file names and content with the tracked runtime files, documentation, fonts and licenses.

```sh
composer validate --strict
composer dga:package
```

Use `php scripts/check-archive.php path/to/package.zip` to check a downloaded ZIP against the same checkout. The distribution excludes tests, the development server, local work files, build sources and package-manager lockfiles. Source links to these files are available on GitHub.

## 3. Verify a release tag

1. Confirm that the remote branch matches the tested commit and the proposed tag is unused. Tag the tested commit and push that tag only after review.
2. Install the tag with Composer in clean Laravel 12 and 13 applications using the [Composer installation guide](installation.md#install-with-composer). Request `--prefer-dist`.
3. Publish assets, cache configuration and views, then run the [consumer checks](../CONTRIBUTING.md#consumer-checks). Confirm all 70 components and both languages work with development dependencies excluded.

Keep the version out of `composer.json`. Composer reads it from [version control tags](https://getcomposer.org/doc/04-schema.md#version).

## 4. Prepare for public access

- Review [GitHub visibility changes](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/managing-repository-settings/setting-repository-visibility) with the owner. Check historical files, author email addresses, issue content, workflow logs and artifacts.
- Confirm redistribution rights and keep the independent-project notice prominent. Verify the [private reporting channel](../SECURITY.md) available to readers.
- After the owner approves public access, confirm an unauthenticated clone and a fresh Composer install. Follow [Packagist submission](https://packagist.org/about) for the repository and its Composer package name.
- Verify a clean install **without** a custom VCS source before simplifying the README installation commands.

## Online demo

Each push to `main` updates the [guides and component explorer](https://jodeveloper.github.io/filament-dga-components/) and [panel theme demo](https://jodeveloper.github.io/filament-dga-components/panel-theme.html) after all four test jobs pass. GitHub Pages serves only the tested `index.html` and `panel-theme.html`. Both support English and Arabic. Pull requests and private repositories skip deployment.

Open both links in a signed-out browser. If the site is out of date, confirm **GitHub Actions** is the source in [Pages settings](https://github.com/JoDeveloper/filament-dga-components/settings/pages) and run [Package checks](https://github.com/JoDeveloper/filament-dga-components/actions/workflows/tests.yml) on `main`. You can also [build the demo offline](../CONTRIBUTING.md#offline-demo).

## Recover from a regression

Restore the consuming application’s last working `composer.lock`, run `composer install` and republish assets. Refresh the application’s configuration and view caches. Publish a new patch for the fix and leave previous tags unchanged.
