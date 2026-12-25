<div align="center">

# Zonely Migration

Move your community to an existing Zonely site from your browser.

**[Download the migration tool](https://github.com/zonely-gen-tr/Zonely-Migration/releases/latest/download/zonely-migration.zip)** &nbsp; · &nbsp; [Supported sources](#supported-sources) &nbsp; · &nbsp; [Release notes](https://github.com/zonely-gen-tr/Zonely-Migration/releases) &nbsp; · &nbsp; [License](LICENSE)

![The Zonely Migration wizard with Tebex selected as the source](docs/wizard.png)

</div>

## Before you start

Install Zonely on the destination domain and open the site once to check its license. The wizard uses the database connection already configured for that installation. You can run it with a hosting file manager such as Plesk or cPanel. No terminal, Node.js or Composer installation is required.

- Use HTTPS and a current browser. The wizard automatically selects a [supported language](#languages) from your browser preferences.
- Use 64-bit PHP 8.1 or later with PDO MySQL, Sodium, mbstring and DOM. Remote stores also require cURL and outbound HTTPS access.
- Make sure PHP can write to the site's private directory and image folder. Keep the private directory outside the web root.
- Back up the destination database and images. Try a small transfer on a staging site before importing live orders or member data.

## Run a transfer

1. **Upload** — Extract the [release ZIP](https://github.com/zonely-gen-tr/Zonely-Migration/releases/latest/download/zonely-migration.zip) locally. Upload only the `migrate` folder next to your site's `index.php`. Keep the folder and file names unchanged.
2. **Unlock** — Visit `https://your-domain.example/migrate/setup.php`. In your hosting file manager, open the private directory beside the web root. Copy the one-time code from `migration-key.txt` into the wizard. The code expires after 30 minutes.
3. **Preview** — Select the source, enter the requested connection details or choose an export file. Review the record counts, warnings and any prices that need to be converted to site credits.
4. **Confirm** — Pause changes to the store, run the transfer check and confirm your backup. Keep the tab open until verification finishes.
5. **Review** — Check a few imported records and images. Configure delivery commands and role mappings in your dashboard before reopening the store. Imported members should reset their passwords on first sign-in.

<details>
<summary>Where the files belong</summary>

```text
site/
├── .premium2/                  private directory by default
│   └── migration-key.txt       created when you open the wizard
└── httpdocs/                   your web root, often public_html
    ├── index.php
    ├── Files/
    └── migrate/
        └── setup.php
```

If your installation uses a custom private directory, look there for the code. Enable hidden files in your file manager if needed. Never move the private directory into the web root.

</details>

## Supported sources

The records available for import depend on the source, its API permissions and the export format. Check the preview before you commit a transfer.

| Source | What to prepare |
| --- | --- |
| Tebex | Store address and Headless token. |
| PayNow | Store address and a credential in `Store ID:API Key` format. |
| CraftingStore | API token or a compatible JSON export. |
| MineStoreCMS | Store address and API key. |
| Azuriom, NamelessMC | A compatible JSON export for the selected platform. |
| LeaderOS | Site address and API key. Add a compatible `history.json` if available. |
| Minexon, Blysis | A compatible JSON export for the selected platform. |
| Crafter | Store address. A Crafter Apps token is required for private member and order data. |
| Custom website | Choose **JSON** and download the example in the wizard to match the expected structure. |

Each JSON input can be up to 12 MiB. Keep exports and API credentials private. Never upload database dumps, access codes or tokens to this repository.

## Languages

The wizard reads your browser’s preferred languages in order of priority. For example, a browser set to Canadian French opens the French interface. When none of the preferred languages are available, the wizard uses English. Arabic uses a right-to-left layout.

All 20 languages are bundled into the download. Language selection works locally, without translation services. It only changes the wizard interface. Imported store content keeps its original language.

العربية · Čeština · Deutsch · English · Español · Français · हिन्दी · Magyar · Italiano · 日本語 · Norsk bokmål · Nederlands · Polski · Português (Brasil) · Română · Русский · Svenska · Türkçe · Tiếng Việt · 简体中文

## After verification

The wizard checks the imported records and images before removing its own `setup.php`. It removes the `migrate` directory only when empty. Other files stay in place.

If verification fails, keep the backup and investigate the reported issue before trying again. If the server blocks file deletion after a verified import, the tool locks itself. Remove `migrate/setup.php` manually. If you abandon a transfer, remove the tool as well.

## License

The [Zonely Software License](LICENSE) permits use and private modification for Zonely sites you own or administer. See the license for redistribution restrictions and third-party terms.
