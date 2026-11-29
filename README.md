Simple footer module for webtrees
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
Would you like to have an easy solution to add an extra footer item to your webtrees installation?
Here it is!

With this module you can set a new footer item, with or without link to an additional page. You can use it to add your credits or copyright to the footer or to add a link to your own custom page with your privacy policy or additional conditions.

It is a simple module, without fancy extras. It is developed to quickly add a new footer item and optionally page to webtrees, that is it. Each footer item can be limited to selected languages and one family tree. The page content itself cannot be translated into separate versions per language.

Installation & upgrading
------------------------
[Download][1] and unpack the zip file and place the folder jc-simple-footer-1 in the modules_v4 folder of webtrees. Upload the newly added folder to your server. It is activated by default. Go to the control panel, click in the module section on 'Footers' where you can find the newly added footer item. You can move it up or down to change the order. Click on the tools icon next to the title of the newly added footer item. This will open the settings page where you can set a footer text and if desired, add a page title and text.

Extra footer items and pages
---------------------
Open the module settings in the control panel to add as many footer items and associated pages as you need. Each footer item can have its own text and optional page title and page text. Leave the page title and page text blank for plain text such as a copyright notice.

Linked pages use a short web address in the form `/tree/TREE-NAME/footer/ITEM-SLUG/ITEM-TITLE`. The module name is not included in the address, just the general name footer.

Translation
-----------
This module contains a few translatable textstrings. Copy the file nl.php into the resources/lang folder and replace the Dutch text with the translation into your own language. Use the official two-letter language code as file name. Look in the webtrees folder resources/lang to find the correct code.

Bugs and feature requests
-------------------------
This is a simple module and provided as is. However, if you experience any bugs you can [create a new issue on GitHub][3]. Since this is a simple module, I will be reluctant to accept feature requests.

 [1]: https://github.com/JustCarmen/webtrees-simple-footer/releases/latest
 [2]: https://webtrees.github.io/download/
 [3]: https://github.com/JustCarmen/webtrees-simple-footer/issues?state=open
