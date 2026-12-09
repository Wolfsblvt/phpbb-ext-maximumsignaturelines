# Maximum Signature Lines for phpBB

![Licence: GPL-2.0-only](https://img.shields.io/badge/licence-GPL--2.0--only-blue)
![phpBB 3.3](https://img.shields.io/badge/phpBB-3.3-336699)
![PHP 7.1.3 or newer](https://img.shields.io/badge/PHP-%E2%89%A57.1.3-777bb4)

phpBB can limit how many characters a signature has, but a short signature can still be very tall. This extension adds a limit on the number of **lines**. The signature page tells members the limit, and a member who tries to save a signature with too many gets this instead:

> Your signature has 5 lines; the maximum is 4.

English and German are included. There is no release yet: this is version 2.0.0-dev from the `main` branch.

## Requirements

- phpBB 3.3
- PHP 7.1.3 or newer

Tested on phpBB 3.3.19 with PHP 8.3 and the prosilver style. Older PHP versions are allowed by `composer.json` but have not been tried.

## Install

The folder on your board must be `ext/wolfsblvt/maximumsignaturelines`, which differs from the repository name. From your board's root directory:

```sh
git clone https://github.com/Wolfsblvt/phpbb-ext-maximumsignaturelines.git ext/wolfsblvt/maximumsignaturelines
```

Without Git, download the repository as a ZIP and copy its contents into that folder. Then open **Customise → Manage extensions** in the administration panel and enable **Maximum Signature Lines**. After updating the files of an enabled extension, purge the board's cache.

**The limit is 4 lines as soon as the extension is enabled.** Change it under **General → Board configuration → Signature settings → Maximum signature lines**. `0` means no line limit.

If your board still has the old phpBB 3.1 version of this extension, disable it and delete its data in **Manage extensions** first. There is no upgrade path.

## What members will notice

- The check runs when a signature is saved or previewed. Signatures already stored stay as they are until then.
- Lines are counted as typed, including empty lines in between. A long line that wraps on screen counts as one.
- The signature page states the line limit after phpBB's character limit. With the limit at `0`, nothing is added.
- As with phpBB's own character limit, the editor then shows the previously saved signature again, not the refused text.

## Problems and changes

Report problems in [GitHub issues](https://github.com/Wolfsblvt/phpbb-ext-maximumsignaturelines/issues). Propose changes as a pull request against `main`. Report security problems privately, as described in [SECURITY.md](SECURITY.md).

More about the project: [vision and origin](docs/VISION.md), [project map](docs/PROJECT-MAP.md), [decisions](docs/DECISIONS.md).

## License

Licensed under [GPL-2.0-only](license.txt), like phpBB itself: you may use, change and share it, and shared versions stay under the same licence.
