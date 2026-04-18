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
$branch = '1.18';

// Prefix containing a checkout of Wesnoth's development branch.
$master_basedir = '/usr/src/wesnoth/master/';

// Prefix containing a checkout of Wesnoth's stable branch.
$branch_basedir = '/usr/src/wesnoth/' . $branch . '/';

// Mainline core textdomains (excludes campaigns, unit tests, and ancillary
// external content like man pages and such).
$core_textdomains = [
	'wesnoth',
	'wesnoth-lib',
	'wesnoth-editor',
	'wesnoth-help',
	'wesnoth-units',
	'wesnoth-multiplayer',
	'wesnoth-anl',
	'wesnoth-tutorial',
];

// Mainline campaign textdmains.
$mainline_campaign_textdomains = [
	'wesnoth-did',
	'wesnoth-dm',
	'wesnoth-dw',
	'wesnoth-ei',
	'wesnoth-httt',
	'wesnoth-l',
	'wesnoth-low',
	'wesnoth-nr',
	'wesnoth-sof',
	'wesnoth-sota',
	'wesnoth-sotbe',
	'wesnoth-tb',
	'wesnoth-thot',
	'wesnoth-trow',
	'wesnoth-tsg',
	'wesnoth-utbs',
	'wesnoth-wc',
	'wesnoth-wof',
];

// Additional mainline textdomains
$mainline_textdomains = array_merge($core_textdomains, $mainline_campaign_textdomains, [
	'wesnoth-manpages',
	'wesnoth-manual',
	'wesnoth-tools',
]);

// URL prefix used in links to the contents of individual mainline catalog files.
$mainline_file_url_prefix = 'https://raw.github.com/wesnoth/wesnoth';

// Skip processing statistics for catalogs pertaining to these locales.
$ignore_langs = [
	'sr@ijekavianlatin',
	'sr@latin',
	'sr@ijekavian',
];

/****************************************************************************
 *                         Configuration ends here                          *
 ****************************************************************************/
