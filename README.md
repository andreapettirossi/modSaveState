<p align="center">
  <img src="./modsavestate-logo.svg" alt="modSaveState" width="220">
</p>

<h3 align="center">Know when it's saved.</h3>

<p align="center">
  A visual save status indicator for MODX Revolution.<br>
  Know at a glance whether your changes have been saved.
</p>

<p align="center">
  Designed and developed by
  <a href="https://metododisegno.com">Andrea Pettirossi</a>
</p>

---

## Overview

Have you ever found yourself clicking Save again just because you couldn't remember whether you had already saved your changes?

modSaveState was born out of this simple everyday frustration.

It transforms the native MODX Save button into a visual status indicator, giving you immediate feedback throughout your editing workflow while preserving the original Manager functionality.

---

<h2 align="center">See it in action.</h2>

<h3 align="center">Native MODX fields</h3>

<p align="center">
  <img src="./modsavestate-description.gif"
       alt="modSaveState detecting changes in a native MODX description field"
       width="100%">
</p>

<p align="center">
  <em>Make a change. Save it. Know it's saved.</em>
</p>

<br>

<h3 align="center">Ace Editor</h3>

<p align="center">
  <img src="./modsavestate-ace.gif"
       alt="modSaveState detecting code changes in the Ace editor"
       width="100%">
</p>

<p align="center">
  <em>The same instant feedback, even when editing code.</em>
</p>

<p align="center">
  Featuring <a href="https://github.com/andreapettirossi/AceViewport">AceViewport</a>
  for dynamic editor sizing.
</p>

---

## How it works

| Status | Button | Appearance |
|---|---|---|
| Saved | ✓ Saved | Dark grey |
| Unsaved changes | Save | Original MODX green |
| Saving in progress | Saving… | Animated spinner |
| Save failed | ! Save | Red |

The Save button remains clickable when saved.

## Features

- Real-time visual feedback.
- Automatic detection of content changes.
- Support for native Manager fields.
- Ace editor integration.
- TinyMCE integration, including formatting and HTML source editing.
- Keyboard shortcut support (Ctrl + S).
- Configurable saved-state color.
- Optional saving animation.
- Independent controls for each editor type.
- English, Italian and Spanish localization.
- No modifications to MODX core files.

## Supported areas

| Component | Support |
|---|---|
| Resources | ✓ |
| Templates | ✓ |
| Chunks | ✓ |
| Snippets | ✓ |
| Plugins | ✓ |
| Ace Template Variables | ✓ |
| TinyMCE Content | ✓ |

## Requirements

- MODX Revolution 3
- Modern web browser

Ace and TinyMCE are optional.

## Installation

1. Back up your website and database.
2. Disable any previous manual version of SaveState.
3. Download `modsavestate-1.0.0-beta1.transport.zip` from Releases.
4. Open Extras → Installer in your MODX Manager.
5. Select Upload a package and choose the downloaded ZIP.
6. Install modSaveState and clear the MODX cache.
7. Reload the Manager.

## Configuration

All settings are available in System Settings under the `modsavestate` namespace.

| Setting | Default | Description |
|---|---|---|
| enabled | Yes | Enable modSaveState |
| resource_enabled | Yes | Resources |
| template_enabled | Yes | Templates |
| chunk_enabled | Yes | Chunks |
| snippet_enabled | Yes | Snippets |
| plugin_enabled | Yes | Plugins |
| saved_color | #495057 | Background color when saved |
| saved_label | Yes | Display the Saved label |
| animation | Yes | Enable the saving animation |

Clear the MODX cache and reload the Manager after changing settings.

## Tested environments

The original prototype was successfully tested with:

- MODX Revolution 3.0.3-pl
- Ace 1.9.3-pl
- TinyMCE

## Important notes

modSaveState is a visual indicator. It does not provide autosave or content recovery.

Always check MODX error messages when saving.

This is a beta release. Testing on a staging environment is recommended before production use.

## Build

Run `php build.php /path/to/modx` from the source directory using CLI PHP with ZIP support and a disposable MODX 3 development installation.

## Related projects

[**AceViewport**](https://github.com/andreapettirossi/AceViewport) — More code. Less scrolling.

Dynamic viewport sizing and automatic word wrap for Ace editors in MODX Revolution.

## Feedback

Suggestions, bug reports and contributions are welcome.

Feel free to open an issue and share your experience.

---

Designed and developed by [Andrea Pettirossi](https://metododisegno.com) with the help of ChatGPT.

[Changelog](CHANGELOG.txt) · [MIT License](LICENSE) · © 2026 Andrea Pettirossi
