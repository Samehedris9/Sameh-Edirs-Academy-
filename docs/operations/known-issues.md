# Known issues

- `composer.lock` was built from GitHub sources because Packagist was unreachable. It has not been installed on Windows, and `composer audit` has not been run against it.
- `npm audit` reports 5 moderate findings in the dependency chain of `@vue/test-utils` (`js-beautify`, `glob`, `minimatch`, `editorconfig`). These are denial-of-service and pattern-escaping issues in a test-only tool that is not shipped to the browser or server; `npm audit --omit=dev` reports 0. The offered fix downgrades `@vue/test-utils`, so it was not applied.
- Fonts load from Google Fonts; self-host them if the academy does not want third-party requests.
- The four design reference images named in the specification (section 6.8) are not in the repository.
- Not yet verified on Windows/Laragon or in a real browser.
- Historical-record protection is in the models, not database triggers (see `docs/database/data-integrity-rules.md`).
