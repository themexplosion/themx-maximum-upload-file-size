=== Themx Maximum Upload File Size | Increase Maximum Upload File Size ===
Contributors: themexplosion, arafatjamil01
Tags: max upload file size, increase upload limit, increase file size limit, upload limit, post max size
Requires at least: 4.6
Requires PHP: 5.6
Tested up to: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

See how big a file you can upload, raise the WordPress upload limit, and find out when your hosting is what holds you back.

== Description ==

Is WordPress telling you that your file "exceeds the maximum upload size for this site"? This plugin shows you why, in plain words, and helps you fix it.

Open **Media > Increase Maximum Upload Limit** and you will see:

* **The biggest file you can upload right now.** One clear number at the top of the page.
* **WordPress limit.** The biggest file WordPress accepts. You can change this one.
* **Hosting limit.** The biggest file your hosting company's server accepts. Only your hosting company can change this one.
* **Time limit.** How long your website may work on one job, such as handling a big file, before the server stops it.

Not sure what something means? Click the **(i)** button next to it for a short explanation.

= How to increase the upload limit =

1. Go to **Media > Increase Maximum Upload Limit**.
2. Under "Biggest file you want to upload", choose a size from 16 MB to 2 GB.
3. Click **Save Changes**.

= What this plugin cannot do =

Your hosting company sets its own limit on the server, and a WordPress plugin cannot go above it. If that limit is the smaller one, the plugin tells you and gives you a ready-made message to copy and send to your hosting company.

= Uploads that stop before they finish =

Big files need more time. Under "Time allowed for each job", enter the number of seconds you want, for example 300 for 5 minutes. Some hosting companies do not let plugins change this.

== Installation ==

1. In your WordPress dashboard, go to **Plugins > Add New**.
2. Search for "themx maximum upload file size".
3. Click **Install Now**, then **Activate**.
4. Go to **Media > Increase Maximum Upload Limit**.

To install it by hand, download the plugin, unzip it, upload the folder to `/wp-content/plugins/`, and activate it on the **Plugins** page.

== Frequently Asked Questions ==

= I raised the limit but big files still fail. Why? =

Your hosting limit is probably lower than the size you chose. Both limits apply, so the smaller one wins. For example, if your hosting allows 16 MB, choosing 128 MB in WordPress will not help until your hosting company raises its limit. The plugin shows you both numbers.

= What should I ask my hosting company? =

Ask them to raise the PHP limits `upload_max_filesize` and `post_max_size` to the size you need. When your hosting limit is the lower one, the plugin writes this message for you.

= Does this plugin work with every hosting company? =

It runs on any hosting that runs WordPress, and it always shows you your limits. It cannot raise the limit set by the hosting company.

= Which size should I choose? =

A little more than your biggest file. For a 100 MB video, choose 128 MB.

= What is the time limit? =

It is how long your website may work on one job before the server stops it. The technical name is `max_execution_time`. Most websites are fine with 300 seconds. 0 means no limit.

= I changed the time limit but it did not change. Why? =

Some hosting companies do not let plugins change it. Ask them to raise `max_execution_time`.

== Screenshots ==

1. Your real upload limit at the top, with a short explanation behind every (i) button.
2. When your hosting limit is too low, the plugin tells you and writes the message for your hosting company.

== Changelog ==

= 1.1.0 =
* New: (i) buttons that explain every number and setting in plain words.
* New: the biggest file you can upload right now, shown at the top of the page.
* New: a warning when your hosting limit is the lower one, with a message to send to your hosting company.
* Improved: simpler wording on the whole settings page.
* Fixed: the hosting limit now also takes post_max_size into account.
* Fixed: "no time limit" was shown as a problem.
* Fixed: a missing script file was requested on every admin page.
* Fixed: an error on servers where set_time_limit is switched off.
* Fixed: added a permission check when the settings are saved.
* Fixed: translations from WordPress.org can now load.
* Tested with WordPress 7.2.

= 1.0.4 =
* Tested with WordPress 6.7.1.

= 1.0.3 =
* Tested with WordPress 6.3.

= 1.0.2 =
* Tested with WordPress 6.2.

= 1.0.1 =
* Tested with WordPress 6.1.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.1.0 =
Clearer settings page with (i) help buttons, and a warning when your hosting is what limits your uploads.
