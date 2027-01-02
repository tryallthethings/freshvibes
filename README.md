# FreshVibes: an iGoogle / Netvibes-like extension for FreshRSS

A modern, customizable dashboard view extension for [FreshRSS](https://freshrss.org/) that looks and feels like iGoogle / NetVibes.  
When Netvibes shut down, I was looking for an alternative. FreshRSS was recommended to me, but it unfortunately lacked the dashboard I was used to. So I created my own extension that brings the functionality to FreshRSS.

## Table of Contents

- [Features](#-features)
- [Requirements](#-requirements)
- [Installation](#-installation)
- [Updating](#-updating)
- [Usage](#-usage)
- [Configuration](#️-configuration)
- [Contributing](#-contributing)
- [Issues](#-issues)
- [Acknowledgments](#-acknowledgments)

<br />

<p align="center">
    <b>Dashboard in dark and category tabs mode</b>
</p>
<p align="center">
    <img src="https://github.com/user-attachments/assets/a1e737d0-3886-4cf0-a4b3-59988281ffa4" width="80%" alt="Dashboard in dark and category tabs mode">
</p>

<p align="center">
    <b>Dashboard in light and custom tabs mode</b>
</p>
<p align="center">
    <img src="https://github.com/user-attachments/assets/972ad955-ca82-48b1-91f7-14232245b382" width="80%" alt="Dashboard in light and custom tabs mode">
</p>

<p align="center">
    <b>Article excerpt in modal</b>
</p>
<p align="center">
    <img src="https://github.com/user-attachments/assets/de2c71ba-d16d-42a1-8203-8a2993275f58" width="80%" alt="Article excerpt in modal">
</p>

## ✨ Features

### Dashboard Views
**The extension offers two different view modes:**
- **Custom Tabs Mode**: Organize your feeds into custom tabs with drag-and-drop functionality
- **Category Tabs Mode**: Automatically create tabs based on your existing FreshRSS categories

Both modes can be shown as horizontal tabs or as vertical sections below each other.

### Customization Options
- **Multi-column Layouts**: Configure 1-6 columns per tab for optimal feed organization
- **Tab Customization**:
    - Custom icons/emojis for each tab
    - Configurable background colors with automatic contrast adjustment
    - Rename tabs with double-click
    - Every tab has its own URL, so you can link to it or bookmark it
 
<img src="https://github.com/user-attachments/assets/848771d7-4ef9-4b02-a7c1-75a98e7c37b2" width="400px" alt="Tab customization options screenshot">

- **Feed Settings**:
    - Adjust the number of articles shown for each feed and freely size the feed height
    - Multiple font sizes for each feed
    - Custom header colors for each feed
    - Three display modes for entries: tiny, compact and detailed
    - Absolute or relative dates, e.g. "5 minutes ago"
    - Buttons to mark entries as read / unread or as favorite, shown always, on hover or never
 
<img src="https://github.com/user-attachments/assets/2e0ad702-6657-4f7b-a514-322ed66032ce" width="400px" alt="Feed customization options screenshot">

- **Bulk Settings**: Apply settings to all feeds or tabs at once, or reset them
- **Theme Support**: The dashboard uses the colors of your FreshRSS theme, in light and dark mode

### User Experience
- **Article Preview Modal**: Quickly peek into any article with a modal, or open the original article directly
- **Auto-refresh**: Optionally update the dashboard automatically, without reloading the page
- **Responsive Design**: Partly mobile-optimized layout
- **Multi-language Support**: Available in many languages. English, German and French are currently maintained, the rest is machine translated. If you want to help, check [Contributing](#-contributing).
- And a lot more options to customize your experience

## 📋 Requirements

- FreshRSS 1.27.0 or higher
- PHP 8.1 or higher (current FreshRSS versions require PHP 8.2 or higher), with the `dom`, `json`, `libxml`, `mbstring` and `pcre` extensions
- Modern web browser with JavaScript enabled

## 🚀 Installation

### Using the release .ZIP file

1. Download `freshvibes-<version>.zip` from the latest [release](https://github.com/tryallthethings/freshvibes/releases/latest).
2. Extract it into the `extensions` folder of your FreshRSS installation. The .ZIP file contains a `freshvibes` folder, so `metadata.json` should then be located at `/path/to/freshrss/extensions/freshvibes/metadata.json`.

### Using git

```bash
cd /path/to/freshrss/extensions/
git clone https://github.com/tryallthethings/freshvibes.git
```

### Enabling the extension

1. In FreshRSS, go to **Configuration** → **Extensions**.
2. Find "Fresh Vibes View" in the list and turn it on with the switch next to its name.

## 🔄 Updating

Your layout and settings are stored in your FreshRSS user configuration, not in the extension folder, so they are kept when you update.

1. Check the [release notes](https://github.com/tryallthethings/freshvibes/releases) for changed requirements. If a newer FreshRSS version is required, update FreshRSS first.
2. Replace the extension files, depending on how you installed FreshVibes:
    - **Release .ZIP file**: Delete the `freshvibes` folder in `extensions`, then download and extract the new version as described in [Installation](#-installation).
    - **git**: Run `git pull` in the `freshvibes` folder. This gives you the latest state of the `main` branch, which can be newer than the latest release.
3. Reload FreshRSS in your browser. To check the installed version, open the settings of "Fresh Vibes View" under **Configuration** → **Extensions**.

If you want to keep a backup of the old version, store it outside the `extensions` folder. Two copies in there cause an error.

## 🎯 Usage

### Getting Started
1. After enabling the extension, click the <img src="img/freshvibes.svg" width="24" height="24" alt="Freshvibes logo" /> icon in the reading modes toolbar
2. Choose your preferred dashboard mode in the extension settings
3. Optional: To open FreshVibes by default, select it as the default view in the FreshRSS settings under **Reading**

### Managing Tabs
- **Add Tab**: Click the **+** button (only available in custom tabs dashboard mode)
- **Rename Tab**: Double-click the tab name (only available in custom tabs dashboard mode)
- **Delete Tab**: Click the **▾** arrow, then **Delete tab** (only available in custom tabs dashboard mode). Its feeds are moved to your first tab
- **Reorder Tabs**: Drag a tab to a new position (in category tabs mode, enable **Allow category reordering** first)
- **Mark as Read**: Click the unread count of a tab to mark all of its entries as read
- **Configure Tab**: Click the **▾** arrow to access:
    - Column layout (1-6 columns)
    - Tab icon and icon color
    - Tab background color
- **Bulk Settings**: Click the **//** button next to the tabs to change or reset all feeds or tabs at once

### Configuring Feeds
- Click the **⚙️** icon on any feed to adjust its article limit, font size, display mode, header color and height
- Drag feeds between columns to reorganize them, or move them to another tab via the feed settings (custom tabs dashboard mode only)
- Click the unread count of a feed to mark all of its entries as read

## ⚙️ Configuration

Find all settings under **Configuration** → **Extensions** → **Fresh Vibes View**. The most important ones are:

- **Dashboard mode**: Custom tabs or category tabs
- **Dashboard layout**: Horizontal tabs or vertical sections
- **Auto-refresh**: Update the dashboard automatically at an interval you choose (off by default)
- **Entry click behavior**: Open entries in a modal or open the original article
- **Maximum articles for "Unlimited" feeds**: Set a maximum if your dashboard is slow or fails to load

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
If you'd like to help translate FreshVibes, join our project on [Crowdin](https://crowdin.com/project/freshvibes).

Development setup, the test suite and the vendored-asset checks are described in [CONTRIBUTING.md](CONTRIBUTING.md).

## 🐛 Issues

If you encounter any bugs or have feature requests, please [open an issue](https://github.com/tryallthethings/freshvibes/issues).

## 👏 Acknowledgments

- Inspired by the classic Netvibes dashboard interface
- Built for the [FreshRSS](https://freshrss.org/) community
- Uses [Sortable.js](https://sortablejs.github.io/Sortable/) for drag-and-drop functionality
