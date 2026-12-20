# Preview Pane Toggle for Roundcube (Elastic)

Roundcube's Elastic skin always shows three columns on a desktop screen: folders, the message list and a preview pane. The older Larry skin let you turn the preview pane off, but Elastic doesn't.

This plugin adds a **Show preview pane** option to *Settings → Preferences → Mailbox View*. When a user turns it off:

- the message list fills the space next to the folder list
- clicking a message only selects it, so you can select several at once to move or delete them
- **double-click** or **Enter** opens the message full-page, and the Back button returns you to the list

Each user sets this for themselves. Phones and narrow windows (768px wide or less) aren't affected, because Elastic already shows one pane at a time there.

It works with Elastic and with skins that extend Elastic. The option is hidden for other skins.

## How it works

Roundcube's core already has a "list mode" with no preview frame. Larry's *List* layout uses it. On the mail list page, the plugin turns that mode on and adds a small stylesheet that hides Elastic's preview column. It doesn't change any Roundcube or Elastic files, so it keeps working after Roundcube upgrades.

## Requirements

- Roundcube 1.6 or 1.7 (tested on 1.6.11 and 1.7.7; 1.5 may work, but hasn't been tested)
- The Elastic skin, which comes with Roundcube. The Larry skin isn't needed.
- PHP 7.3 or later

## Installation

### With Composer

From your Roundcube folder:

```sh
composer require dougc/elastic_preview_pane_off
```

The Roundcube plugin installer will offer to enable it for you.

### By hand

1. Copy this folder to `plugins/elastic_preview_pane_off` in your Roundcube installation. The folder must be named `elastic_preview_pane_off`.
2. Add it to the plugin list in `config/config.inc.php`:

   ```php
   $config['plugins'] = [
       // ...your other plugins
       'elastic_preview_pane_off',
   ];
   ```

3. Log out and back in, or reload, then go to *Settings → Preferences → Mailbox View*.

## Configuration

Everything is optional. To change the defaults, copy `config.inc.php.dist` to `config.inc.php` in the plugin folder.

| Option | Default | Meaning |
|---|---|---|
| `elastic_preview_pane_default` | `true` | Whether users who haven't changed the setting get the preview pane |

To set one layout for everyone and hide the option, put this in Roundcube's main `config/config.inc.php`:

```php
$config['elastic_preview_pane'] = false;          // or true
$config['dont_override'][] = 'elastic_preview_pane';
```

## Known limitations

- Elastic's message toolbar (Reply, Delete, Mark and so on) is part of the preview pane, so it's hidden along with it. In the list, press the Delete key or use the buttons that appear when you point at a message. For everything else, open the message.
- With the preview pane off, the list keeps Elastic's two-line "widescreen" rows. It doesn't switch to Larry-style columns.
- If a user changes the setting, it applies the next time the mailbox loads.

## Changes

See [CHANGELOG.md](CHANGELOG.md).

## Translations

Labels are in `localization/`. To add a language, copy `en_US.inc` to your locale, for example `de_DE.inc`, and translate the label. Pull requests are welcome.

## License

GNU General Public License v3.0 or later. See [LICENSE](LICENSE).
