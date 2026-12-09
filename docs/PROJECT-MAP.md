# Project map

## Meaning

This map shows what lives where in the Maximum Signature Lines repository. The repository root is the extension folder
itself, so phpBB's conventional paths sit directly at the top level.

## Layout

| Path | Holds | Why it is there |
| --- | --- | --- |
| `composer.json` | Extension name, version, supported PHP and phpBB | phpBB reads it to list the extension |
| `ext.php` | The extension class, with no custom behaviour | phpBB convention |
| `config/services.yml` | Registers the event listener | phpBB loads it by name |
| `event/listener.php` | All behaviour | The only code that runs on a board |
| `language/en/`, `language/de/` | `info_acp_*` for the setting, the other file for the refusal message | phpBB loads `info_acp_*` in the administration panel |
| `migrations/v1_0_0.php` | Adds the limit setting, default 4 | Runs on enable; phpBB reverses it when data is deleted |
| `docs/` | Vision, this map, decisions | Documentation, not loaded by phpBB |

There is no `styles/` directory: the extension adds no templates or CSS.

## Entry points

`event/listener.php` subscribes to two phpBB events:

- `core.acp_board_config_edit_add` puts the setting after the character limit in the signature settings.
- `core.message_parser_check_message` counts the lines of a signature and refuses one over the limit.

The setting is stored as the config value `wolfsblvt.maximumsignaturelines.limit`. The check command is in
[AGENTS.md](../AGENTS.md#commands).
