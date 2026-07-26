# 🇮🇷 FarsiFixer

<div align="center">

### 📝 Persian Text Fixer for PocketMine-MP

**A PocketMine-MP plugin for improving Persian and Arabic text rendering in Minecraft Bedrock Edition.**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge\&logo=php\&logoColor=white)
![PocketMine-MP](https://img.shields.io/badge/PocketMine--MP-00A86B?style=for-the-badge)
![Minecraft Bedrock](https://img.shields.io/badge/Minecraft-Bedrock-62B47A?style=for-the-badge)
![Version](https://img.shields.io/badge/Version-1.0.0-blue?style=for-the-badge)

</div>

---

## 📖 About

**FarsiFixer** is a PocketMine-MP plugin designed to improve the display and formatting of **Persian and Arabic text** in Minecraft: Bedrock Edition.

The plugin automatically handles right-to-left text and character shaping to provide a cleaner and more readable experience for Persian-speaking players.

No complicated configuration is required. Simply install the plugin and let FarsiFixer handle supported text automatically.

---

## ✨ Features

* ✅ **Right-to-left (RTL) text support**
* ✅ Correctly joins Persian and Arabic characters
* ✅ Works with **Chat messages**
* ✅ Supports **Forms / UI**
* ✅ Supports **Titles**
* ✅ Prevents English words from being incorrectly reordered inside Persian sentences
* ✅ Prevents numbers from being incorrectly reordered inside text
* ✅ Supports the Persian/Arabic **La Ligature (لا)**
* ✅ Supports **Persian and Arabic numerals**
* ✅ Works automatically after installation
* ✅ No configuration required

---

## 🎯 Supported Text

FarsiFixer is designed to improve the rendering of text containing:

* 🇮🇷 Persian characters
* 🕌 Arabic characters
* 🔢 Persian numerals
* 🔢 Arabic numerals
* 🔤 English words inside Persian text
* 🔢 Numbers inside Persian sentences
* 🔗 Mixed Persian, Arabic and English text

---

# 📦 Installation

## Requirements

* **PocketMine-MP 5.x**
* **Minecraft: Bedrock Edition**
* PHP version compatible with your PocketMine-MP version

---

## Step 1 — Download

Download the latest `FarsiFixer.phar` file from the project's **Releases** page.

---

## Step 2 — Install

Place the downloaded file inside your PocketMine-MP server's:

```text
plugins/
```

directory.

Your server structure should look similar to:

```text
PocketMine-MP/
├── plugins/
│   └── FarsiFixer.phar
├── worlds/
├── resources/
└── server.properties
```

---

## Step 3 — Restart

Restart your PocketMine-MP server.

After the server starts, check the console to make sure FarsiFixer has loaded successfully.

You can also check your installed plugins using:

```text
/plugins
```

If **FarsiFixer** appears in the list, the plugin has been successfully loaded.

---

# 🚀 How to Use

FarsiFixer is designed to work automatically.

After installing the plugin, you do **not** need to use a command or manually enable the system.

Simply write Persian or Arabic text normally.

### Example:

```text
سلام دنیا
```

FarsiFixer processes supported text and improves its display direction and character connection.

Mixed text is also supported:

```text
سلام Player123 خوش آمدید
```

Numbers can also be included:

```text
بازیکن شماره ۱۲۳ وارد شد
```

English words and numbers inside Persian sentences are handled to help prevent incorrect text ordering.

---

# 💬 Chat

FarsiFixer can process supported Persian and Arabic text displayed in the server chat.

For example:

```text
سلام! به سرور ما خوش آمدید.
```

The plugin is designed to improve the text direction and character shaping without requiring players to use special commands.

---

# 🖥️ Forms & UI

FarsiFixer also supports Persian and Arabic text used in supported Forms and UI elements.

For example:

```text
عنوان فرم:
انتخاب کنید
```

This allows server developers to create more readable Persian interfaces for their players.

---

# 🏆 Titles

Supported Persian and Arabic text can also be processed when displayed through supported title systems.

For example:

```text
به سرور خوش آمدید
```

This makes it easier to create Persian-friendly server announcements and interfaces.

---

# 🔢 Numbers & English Text

One of the main goals of FarsiFixer is to correctly handle mixed-language text.

For example:

```text
سلام Player123، شما ۱۲۳ امتیاز دارید.
```

The plugin is designed to prevent English words and numbers from being incorrectly reordered when they appear inside Persian or Arabic sentences.

---

# 🔗 Persian & Arabic Characters

FarsiFixer handles Persian and Arabic character shaping so that characters that should be connected can be displayed correctly.

The plugin also supports the **"لا"** ligature.

---

# ⚙️ Configuration

FarsiFixer is designed to work automatically.

No configuration file is required for normal operation.

Simply install the plugin and restart your server.

---

# 🐛 Bug Reports

If you find a problem with Persian or Arabic text rendering, please open an issue on the GitHub repository.

When reporting a bug, include:

```text
FarsiFixer Version:
PocketMine-MP Version:
PHP Version:

Description:
Example Text:

Expected Result:
Actual Result:
```

If possible, provide a screenshot showing the text rendering issue.

---

# 💡 Feature Requests

Have an idea for improving Persian or Arabic text support?

You can open a Feature Request on GitHub.

Please describe:

* What feature you want.
* Why it would be useful.
* An example of how it should work.

---

# 👨‍💻 Developer

## MrLeMoNPM

**Creator & Developer**

GitHub:

[@MrLeMoNPM](https://github.com/MrLeMoNPM)

FarsiFixer was created and developed by **MrLeMoNPM**.

---

# 🟩 PARS Network

**FarsiFixer** is officially developed and published as part of the **PARS Network** development team.

PARS Network is a Minecraft development team focused on creating high-quality:

* 🔌 PocketMine-MP Plugins
* 🛡️ Security Tools
* ⚙️ Server Systems
* 🐘 PHP Projects
* 🧱 Minecraft Bedrock Tools
* 🌐 Open Source Projects

GitHub Organization:

[PARS Network](https://github.com/ParsNetWorkDev)

---

# 🤝 Credits

**Created and developed by:**

> [@MrLeMoNPM](https://github.com/MrLeMoNPM)

**Officially part of:**

> [PARS Network](https://github.com/ParsNetWorkDev)

---

# 📋 Project Information

| Information     | Details                   |
| --------------- | ------------------------- |
| 🧩 Plugin       | FarsiFixer                |
| 🧩 Version      | 1.0.0                     |
| 🖥️ API         | PocketMine-MP 5.x         |
| 👨‍💻 Developer | MrLeMoNPM                 |
| 🟩 Team         | PARS Network              |
| 🌐 Platform     | Minecraft Bedrock Edition |

---

# 📜 License

Copyright © 2026 **MrLeMoNPM** and **PARS Network**.

This project is licensed under the **MIT License**.

Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files, to deal in the software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the software, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all copies or substantial portions of the software.

THE SOFTWARE IS PROVIDED **"AS IS"**, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT.

---

<div align="center">

## 🇮🇷 FarsiFixer

### Making Persian text better for Minecraft Bedrock.

**Created by [MrLeMoNPM](https://github.com/MrLeMoNPM)**

**Officially part of [PARS Network](https://github.com/ParsNetWorkDev)**

</div>
