# FreshVibes: an iGoogle / Netvibes-like extension for FreshRSS

A modern, customizable dashboard view extension for [FreshRSS](https://freshrss.org/) that looks and feels like iGoogle / NetVibes.  
With the recent shutdown of Netvibes, I was looking for an alternative. FreshRSS was recommended to me, but it unfortunately lacked the dashboard I was used to. So I created my own extension that brings the functionality to FreshRSS.
<br /><br />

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
    - Unique URL slugs allow linking directly to specific tabs
 
<img src="https://github.com/user-attachments/assets/848771d7-4ef9-4b02-a7c1-75a98e7c37b2" width="400px" alt="Tab customization options screenshot">

- **Feed Settings**:
    - Adjust the number of articles shown for each feed and freely size the feed height
    - Multiple font sizes for each feed
    - Custom header colors for each feed
    - Different feed entry display modes (tiny, compact, detailed), relative and absolute feed entry post date / time option
    - Mark feed entries read / unread and favorite them via buttons shown on hover, always or never
 
<img src="https://github.com/user-attachments/assets/2e0ad702-6657-4f7b-a514-322ed66032ce" width="400px" alt="Feed customization options screenshot">

- **Bulk Settings**: Apply settings to all feeds or tabs at once, or reset them
- **Theme Support**: The dashboard uses the colors of your FreshRSS theme, in light and dark mode

### User Experience
- **Article Preview Modal**: Quickly peek into any article with a modal, or open the original article directly
- **Auto-refresh**: Optional AJAX-powered auto-refresh
- **Responsive Design**: Partly mobile-optimized layout
- **Multi-language Support**: Available in many languages. English, German and French are currently maintained, the rest is machine translated. If you want to help, check [Contributing](#-contributing).
- And a lot more options to customize your experience

## 📋 Requirements

- FreshRSS 1.27.0 or higher
- PHP 8.1 or higher, with the `dom`, `json`, `libxml`, `mbstring` and `pcre` extensions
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

1. Read the [release notes](https://github.com/tryallthethings/freshvibes/releases) of all versions since yours. They mention changed requirements and anything you need to do. If a new version requires a newer FreshRSS version, update FreshRSS first.
2. Replace the extension files, using the same method as for the installation:
    - **Release .ZIP file**: Download the new version, delete your existing FreshVibes folder in `extensions` and install the new version as described in [Installation](#-installation). If you want to keep a backup of the old version, store it outside the `extensions` folder, because two copies in there cause a PHP error.
    - **git**: Pull the latest changes. This gives you the current state of the `main` branch, which can be newer than the latest release.
      ```bash
      cd /path/to/freshrss/extensions/freshvibes
      git pull
      ```
3. Reload FreshRSS in your browser. The installed version is shown when you open the settings of "Fresh Vibes View" under **Configuration** → **Extensions**.

You don't need to disable the extension before updating.

## 🎯 Usage

### Getting Started
1. After enabling the extension, click the <img src="img/freshvibes.svg" width="24" height="24" alt="Freshvibes logo" /> icon in the reading modes toolbar
2. Choose your preferred dashboard mode in the extension settings
3. Optional: To open FreshVibes by default, select it as the default view in the FreshRSS settings under **Reading**

### Managing Tabs
- **Add Tab**: Click the **+** button (only available in custom tabs dashboard mode)
- **Rename Tab**: Double-click the tab name (only available in custom tabs dashboard mode)
- **Reorder Tabs**: Drag a tab to a new position (in category tabs mode, enable **Allow category reordering** first)
- **Mark as Read**: Click the unread count of a tab to mark all of its entries as read
- **Configure Tab**: Click the **▾** arrow to access:
    - Column layout (1-6 columns)
    - Tab icon and icon color
    - Tab background color
- **Bulk Settings**: Click the **//** button next to the tabs to change or reset all feeds or tabs at once

### Configuring Feeds
- Click the gear icon on any feed to adjust its article limit, font size, display mode, header color and height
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
