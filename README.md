Simple Footer Module for webtrees
=================================

[![Latest Release](https://img.shields.io/github/release/JustCarmen/webtrees-simple-footer.svg)][1]
[![webtrees major version](https://img.shields.io/badge/webtrees-v2.2.x-green)][2]
[![Downloads](https://img.shields.io/github/downloads/JustCarmen/webtrees-simple-footer/total.svg)]()

## 💖 Support my work

I develop webtrees modules in my free time and make them available to the webtrees community for free.
If you find my work valuable and would like to support further development, you can make a contribution via PayPal:

[![Donate](https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif)](https://www.paypal.com/donate?business=XPBC2W85M38AS&currency_code=EUR)

Every contribution — big or small — helps me keep the modules up to date and build new features.

Thank you for your support.

Description
------------
Would you like to have an easy solution to add extra footer items to your webtrees installation?
Here it is!

With this module you can set one or more footer items, with or without link to an additional page. You can use it to add your credits or copyright to the footer or to add a link to your own custom page with your privacy policy or additional conditions.

This simple module is developed to quickly add one or more new footer items and optionally page(s) to webtrees. Each footer item can be limited to selected languages and one family tree. To create translated page versions, add one item per language and give each version the same translation group name. The module does not translate page content automatically.

Installation
------------
Install using [Custom Module Manager][4] for an easy and convenient way to install webtrees custom modules.
Open the Custom Module Manager in webtrees, scroll to “Simple Footer Module”, and click “Install Module”.

### Manual installation
Download the [latest release][1] of the module. Unpack the ZIP file and place the folder `jc-simple-footer` in the `modules_v4` folder of webtrees. Upload the new folder to your server. The module is enabled by default. Go to the control panel to adjust the options. You can find the Simple Footer Module configuration page in the 'Footers' section and on the module page.

Configuration
-------------
Go to **Control panel > Modules > Footers**. Use the up and down controls to set the Simple Footer Module’s position relative to other footer modules. Select the tools icon next to its name to configure its footer items.

Add as many footer items as you like. Each item needs footer text. Add both a page title and page text to make it a link to a custom page; leave both blank to display plain text, such as a copyright notice. Choose whether the item applies to all family trees or just one. Select one or more languages, or leave all languages unchecked to show the item in every active language.

To provide a translated page, create a separate item for each language, select the language for each item, and give the items the same translation group name. When a visitor switches languages, the matching page opens. If no matching item is available, the visitor is redirected to that family tree’s home page.

You can change the order of the footer items made with the Simple Footer Module relative to each other.

To change the position of a footer item relative to the standard webtrees footer items or another footer module, use a small JavaScript snippet in the standard webtrees CSS and JS module.

For example, in the webtrees theme, the following code moves a footer item before the contact link:

```javascript
$(".wt-footer-contact").before($(".jc-simple-footer-1"));
```

This places the first footer item created by the Simple Footer Module before the contact link.

The Justlight theme has three footer blocks. You can move a footer item created by the Simple Footer Module to another block using this script:

```javascript
$(".jc-footer-section-2").append($(".jc-simple-footer-3"));
```
In this example item 3 has been moved to footer section 2.

Translation
-----------
This module contains a few translatable textstrings. Copy the file nl.php into the resources/lang folder and replace the Dutch text with the translation into your own language. Use the official two-letter language code as file name. Look in the webtrees folder resources/lang to find the correct code.

Bugs and feature requests
-------------------------
This is a simple module and provided as is. Nevertheless it contains all the features you need to create extra footer items. If you experience any bugs you can [create a new issue on GitHub][3]. Since this is a simple module, I will be reluctant to accept feature requests.

 [1]: https://github.com/JustCarmen/webtrees-simple-footer/releases/latest
 [2]: https://webtrees.github.io/download/
 [3]: https://github.com/JustCarmen/webtrees-simple-footer/issues?state=open
 [4]: https://github.com/Jefferson49/CustomModuleManager
