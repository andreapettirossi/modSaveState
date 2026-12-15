# modSaveState

**Know when it's saved.**

modSaveState changes the Save button in the MODX Revolution 3 Manager so you can see whether you have unsaved edits. It leaves the native Save action and keyboard shortcuts in place.

| Button | Meaning |
| --- | --- |
| ✓ Saved | Existing record opened or save confirmed |
| Save | New record or changes detected |
| Saving… | Waiting for the save response |
| ! Save | Save failed or could not be confirmed within two minutes |

The button stays clickable when saved. modSaveState is a visual indicator. It does not autosave, restore content or verify the stored record independently. Check MODX messages and avoid editing during a save. Concurrent saves may leave the button green as a precaution.

## Install the beta

1. Back up files and database and test on staging first. Use a modern browser.
2. Disable the old SaveState plugin (manual or packaged) before enabling modSaveState. Keep your manual copy under its original name for rollback. The two packages have different namespaces and settings are not migrated automatically.
3. In Extras → Installer upload the intact `modsavestate-1.0.0-beta1.transport.zip` and install. The source archive is for developers.
4. Clear the MODX cache, reload the Manager and check for one active modSaveState plugin on OnManagerPageBeforeRender.

## Configure

Filter System Settings by `modsavestate`. Clear cache and reopen your editor after changes. English, Italian and Spanish button labels follow the Manager language. The original Save label comes from MODX.

| Setting after modsavestate. | Default | Purpose |
| --- | --- | --- |
| enabled | Yes | Enable the indicator |
| resource_enabled | Yes | Resources including Ace TVs and TinyMCE Content |
| template_enabled | Yes | Templates |
| chunk_enabled | Yes | Chunks |
| snippet_enabled | Yes | Snippets |
| plugin_enabled | Yes | Plugins |
| saved_color | #495057 | Six-digit hex background. Choose a dark color for white text. |
| saved_label | Yes | Show ✓ Saved. Select No to keep the Save label. |
| animation | Yes | Show a spinner while saving. Reduced motion is respected. |

Ace and TinyMCE are optional. Third-party widgets that do not emit standard events may need separate integration.

## Test status

Manual prototype 0.1.3 was tested on MODX 3.0.3-pl with Ace 1.9.3-pl and TinyMCE. Local browser tests of the beta used MODX 3.0.3 form components, simulated server responses, Ace and TinyMCE 5.10.9 and 6.8.6. Installation, upgrade and removal still need testing on a complete staging instance.

On staging, check existing and new records, a second edit after saving, Ctrl+S, formatting, source edits, undo and Ace TVs. Verify a rejected save using a disposable record and confirm the indicator never shows Saved for a rejected request. Reopen records to check persistence.

## Rollback

Disable the packaged plugin and clear cache to restore the native button. Record custom settings before uninstalling via Extras → Installer. Verify removal of the package plugin, event binding, settings and namespace. Re-enable the previous SaveState plugin only if you want to restore the prototype.

## Build

In a disposable MODX 3 development installation with PHP CLI and ZIP support run `php build.php /path/to/modx` from this directory. The builder writes to the MODX workspace packages directory and may replace earlier output with this signature.

Designed by [Andrea Pettirossi](https://metododisegno.com) and developed with the help of ChatGPT.

[MIT License](LICENSE) · [Changelog](CHANGELOG.txt)
