# conlabz Teasers (Banner Slider): Magento 2 Extension für Banner- und Teaser-Slider

🇩🇪 [Deutsch](#deutsch) · 🇬🇧 [English](#english)

Diese Magento 2 Extension verwaltet Banner und Slider (Teaser) im Frontend, mit Backend-Administration, Klick-/Impression-Tracking und Reporting. Der interne Modulname lautet `Conlabz_Bannerslider`.

![MIT License](https://img.shields.io/badge/license-MIT-green)
![Magento 2](https://img.shields.io/badge/Magento-2-orange)

## Deutsch

### Funktion

`Conlabz_Bannerslider` (Repository-Name: `magento2-module-teasers`) bietet:

- Vollständige Backend-Verwaltung von **Bannern** und **Slidern** (Anlegen, Bearbeiten, Löschen, Massenaktionen Enable/Disable/Delete) über eigene Admin-Grids.
- Ein Frontend-Widget (`Block\Widget\Bannerslider`), das über den Magento-Widget-Mechanismus in Layouts, CMS-Seiten oder statische Blöcke eingebunden werden kann.
- Klick- und Impression-Tracking pro Banner/Slider über eigene Controller-Aktionen (`bannerslider/index/click`, `bannerslider/index/impress`), inklusive Cookie-basierter Zählung, um Mehrfachzählungen zu vermeiden.
- Reporting mit Export-Funktionen für CSV, Excel und XML (`Controller/Adminhtml/Report/ExportCsv`, `ExportExcel`, `ExportXml`, analog auch für Banner).
- Vorschau-Funktion für Banner und Slider im Adminbereich.

### Kompatibilität

| Komponente | Version (Composer-Constraint) |
|---|---|
| PHP | `~5.5.0\|~5.6.0\|~7.0.0` |

Hinweis: Diese PHP-Versionsangabe stammt direkt aus dem `composer.json` und spiegelt den ursprünglichen Entwicklungsstand wider, keine Magento-Versionsangabe ist im `composer.json` hinterlegt.

### Installation

```bash
composer require conlabz/magento2-module-bannerslider
bin/magento module:enable Conlabz_Bannerslider
bin/magento setup:upgrade
```

### Support

Bei Fragen zu dieser Extension: [conlabz.de](https://conlabz.de)

---

## English

### What it does

`Conlabz_Bannerslider` (repository name: `magento2-module-teasers`) provides:

- Full backend management of **banners** and **sliders** (create, edit, delete, mass enable/disable/delete) via dedicated admin grids.
- A frontend widget (`Block\Widget\Bannerslider`) that can be placed in layouts, CMS pages, or static blocks via the Magento widget mechanism.
- Click and impression tracking per banner/slider via dedicated controller actions (`bannerslider/index/click`, `bannerslider/index/impress`), including cookie-based counting to avoid duplicate counts.
- Reporting with export functionality for CSV, Excel, and XML (`Controller/Adminhtml/Report/ExportCsv`, `ExportExcel`, `ExportXml`, and equivalently for banners).
- A preview function for banners and sliders in the admin area.

### Compatibility

| Component | Version (composer constraint) |
|---|---|
| PHP | `~5.5.0\|~5.6.0\|~7.0.0` |

Note: this PHP version constraint is taken directly from `composer.json` and reflects the original development state; no Magento version constraint is defined in `composer.json`.

### Installation

```bash
composer require conlabz/magento2-module-bannerslider
bin/magento module:enable Conlabz_Bannerslider
bin/magento setup:upgrade
```

### Support

For questions about this extension: [conlabz.de](https://conlabz.de)

---

## License

This extension is licensed under the MIT License. See [LICENSE](./LICENSE) for details.
