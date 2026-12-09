# maximumsignaturelines repository guidance

## Meaning

Rules for working on `wolfsblvt/maximumsignaturelines`, a small phpBB 3.3 extension by Wolfsblvt. Public repository.
Purpose is in [docs/VISION.md](docs/VISION.md), layout in [docs/PROJECT-MAP.md](docs/PROJECT-MAP.md), settled choices in
[docs/DECISIONS.md](docs/DECISIONS.md).

## Boundaries

- No edits to phpBB core; everything goes through events, services and templates.
- The extension must work on a stock board with prosilver. Nothing specific to any one forum belongs here.
- Code and comments are English. Language files exist for `en` and `de`; keep both complete.
- Tags, releases and any phpbb.com submission are the owner's decision.

## Branches

```text
main:
  maintainer integration: direct allowed
  external contributions: PR required
  required pre-integration evidence: none
  required approval/review: none
  resolved conversations: no
  automatic CI: none
  automatic retained branch effects: none
  other pre-update evidence: none
```

## Commands

There is nothing to build and no test suite. The check is: mount this folder as `ext/wolfsblvt/maximumsignaturelines` in
a throwaway phpBB 3.3 board, then

```sh
php bin/phpbbcli.php extension:enable wolfsblvt/maximumsignaturelines
php bin/phpbbcli.php cache:purge
```

If the board reports that the extension is already enabled, run `extension:disable` and `extension:purge` first, so that
the migration really runs. `extension:purge` deletes the configured limit; use it only on a throwaway board.

For a change to the line check, also save a signature over and under the limit in the user control panel.
