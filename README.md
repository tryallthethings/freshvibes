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

### 📊 Dashboard Views
**The extension offers two different view modes:**
- **Custom Tabs Mode**: Organize your feeds into custom tabs with drag-and-drop functionality
- **Category Tabs Mode**: Automatically create tabs based on your existing FreshRSS categories

### 🎨 Customization Options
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

### 📱 User Experience
- **Article Preview Modal**: Quickly peek into any article with a modal
- **Auto-refresh**: Optional AJAX-powered auto-refresh
- **Responsive Design**: Partly mobile-optimized layout
- **Multi-language Support**: Available in many languages (English, German and French currently maintained, rest is machine translated. If you want to help, check [Contributing](#-contributing)
- and a lot more options to customize your experience

## 📋 Requirements

- FreshRSS 1.27.0 or higher
- PHP 8.1 or higher, with the `dom`, `json`, `libxml`, `mbstring` and `pcre` extensions
- Modern web browser with JavaScript enabled

## 🚀 Installation

1. Download the latest [Release](https://github.com/tryallthethings/freshvibes/releases)
2. Extract the .ZIP-file and copy / upload the contents to /path/to/freshrss/extensions/

_or via command line:_
1. Navigate to your FreshRSS extensions folder:
  ```bash
  cd /path/to/freshrss/extensions/
  ```

2. Clone this repository
  ```bash
  git clone https://github.com/tryallthethings/freshvibes.git
  ```

3. In FreshRSS:
    - Go to **Configuration** → **Extensions**
    - Find "Fresh Vibes View" in the list
    - Click **Enable**

## 🎯 Usage

### Getting Started
1. After enabling the extension, click the <img src="img/freshvibes.svg" width="24" height="24" alt="Freshvibes logo" /> icon in the reading modes toolbar
2. Choose your preferred view mode in the extension settings.

### Managing Tabs
- **Add Tab**: Click the **+** button (only available in custom tabs dashboard mode)
- **Rename Tab**: Double-click the tab name (only available in custom tabs dashboard mode)
- **Configure Tab**: Click the **▾** arrow to access:
    - Column layout (1-6 columns)
    - Tab icon and color
    - Tab header background color

### Configuring Feeds
- Click the **⚙️** icon on any feed to adjust:
    - Feed article limit
    - Feed font size
    - Feed header color
    - Drag feeds between columns or tabs to reorganize

## ⚙️ Configuration

Existing installations can keep their settings. No configuration edits or migrations are required.

Find these settings under **Configuration** → **Extensions** → **Fresh Vibes View**.

- **Dashboard Mode** lets you choose Custom Tabs or Category Tabs.
- **Auto-refresh** turns automatic updates on or off.
- **Refresh Interval** accepts 1 to 1,440 minutes and defaults to 15 minutes.
- **Maximum articles for "Unlimited" feeds** is empty by default, so those feeds load every stored article. Set 50 to 5,000 if your dashboard is slow or fails to load.
- **"Mark as read" button** and **"Favorite" button** can each be shown always, on hover (default) or never.
- **Date Format** controls how dates appear. The default is `Y-m-d H:i`.

Older clients can continue using the `refreshfeeds` JSON endpoint. It applies the same article and excerpt limits as the dashboard.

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
