# Security policy

[Documentation](docs/README.md) / [Release notes](CHANGELOG.md) / [العربية](SECURITY.ar.md)

Report vulnerabilities privately. The maintainers of this independent community package handle reports about its PHP, Blade, CSS and JavaScript. This project has no affiliation with the Saudi Digital Government Authority.

## Report a vulnerability

1. Open the [repository security page](https://github.com/JoDeveloper/filament-dga-components/security).
2. If **Report a vulnerability** is available, use [GitHub’s private reporting process](https://docs.github.com/en/code-security/how-tos/report-and-fix-vulnerabilities/report-privately).
3. If the option is unavailable, open an [issue](https://github.com/JoDeveloper/filament-dga-components/issues) asking the maintainer for a private contact. Leave out the vulnerability details.

Include the affected version, component name, environment, impact and a minimal reproduction using synthetic data. Remove access tokens, private URLs, customer records and government identifiers.

## Supported versions

Fixes target the latest patch of the `0.1.x` line. Check [supported framework versions](README.md#install-in-an-existing-filament-application) and the [changelog](CHANGELOG.md) before reporting a problem.

## Secure integration

- Authorize actions and validate values on the server. Client-side validation helps users correct mistakes.
- Escape user input. Reserve raw HTML, view attributes and JavaScript callbacks for trusted application code.
- Keep the development workbench on loopback. Store Composer credentials outside the repository.
- Review [data flow and validation](docs/architecture.md#validation-trust-and-data-flow) for uploads, links and reactive controls.
