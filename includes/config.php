<?php
#
# gettext.wesnoth.org front-end and back-end configuration file
#
# Translation statistics Web interface (gettext.wesnoth.org)
# Part of the Battle for Wesnoth Project <https://www.wesnoth.org/>
#

if (!defined('IN_WESNOTH_LANGSTATS'))
{
	die(1);
}

error_reporting(E_ALL);

// Path to gettext's msgfmt.
$msgfmt = '/usr/bin/msgfmt';

// Name of the current stable branch (dir name of the Git clone).
//$branch = '1.18';

// Prefix containing a checkout of Wesnoth's development branch.
$master_basedir = '/home/iris/src/Ethea-i18n/';

// Prefix containing a checkout of Wesnoth's stable branch.
//$branch_basedir = '/usr/src/wesnoth/' . $branch . '/';

// Mainline core textdomains (excludes campaigns, unit tests, and ancillary
// external content like man pages and such).
$core_textdomains = [
	'wesnoth-Naia',
];

// Mainline campaign textdmains.
$mainline_campaign_textdomains = [
	'wesnoth-Invasion_from_the_Unknown',
	'wesnoth-After_the_Storm',
];

// Additional mainline textdomains
$mainline_textdomains = array_merge($core_textdomains, $mainline_campaign_textdomains);

// URL prefix used in links to the contents of individual mainline catalog files.
$mainline_file_url_prefix = 'https://github.com/project-ethea/Ethea-i18n/blob';
// Skip processing statistics for catalogs pertaining to these locales.
$ignore_langs = [];

/****************************************************************************
 *                         Configuration ends here                          *
 ****************************************************************************/
