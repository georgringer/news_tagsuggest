[![TYPO3 13](https://img.shields.io/badge/TYPO3-13-orange.svg)](https://get.typo3.org/version/11)
[![Donate](https://img.shields.io/badge/Donate-PayPal-green.svg)](https://www.paypal.me/GeorgRinger/20)

# TYPO3 Extension `news_tagsuggest`

This extension enriches the selection of tags in a news record.
Non existing tags can be created on the fly within the news record.
This feature has been part of EXT:news prior to version 10 and has been extracted into a separate extension.

![](Resources/Public/Screenshots/example.png)
## Installation

Install this extension just as any other TYPO3 extension:

- Use `composer req georgringer/news-tagsuggest`
- download it within the Extension Manager
- or download it from `https://extensions.typo3.org/extension/news_tagsuggest`

## Configuration

Newly created tags need a target page (pid) to be stored on. The target page is
resolved in the following order, first match wins:

1. **Page TsConfig** `tx_news.tagPid` — explicit, per-page override:

   ```typo3_typoscript
   # Tags will be saved on page with ID 123
   tx_news.tagPid = 123
   ```

2. **Site setting** `newsTagsuggest.storagePid` — lets editors collect all tags
   created site-wide on one central page, configurable per site under
   *Site Management > Sites > Edit > News Tagsuggest > Settings*.

3. **Fallback**: the pid of the news record being edited (previous default
   behaviour, used if neither of the above is configured).
