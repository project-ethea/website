<?php
#
# Wesnoth language statistics template for Wesmere
#
# codename Wesmere - Next-gen Wesnoth.org stylesheet
# Copyright (C) 2011 - 2020 by Iris Morelle <shadowm@wesnoth.org>
#
# This program is free software; you can redistribute it and/or modify
# it under the terms of the GNU General Public License as published by
# the Free Software Foundation; either version 2 of the License, or
# (at your option) any later version.
#
# This program is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License along
# with this program; if not, see <http://www.gnu.org/licenses/>.
#

if (!defined('IN_WESNOTH_LANGSTATS'))
{
	die(1);
}

function wesmere_emit_header()
{
	?><!DOCTYPE html>

<html class="no-js langstats" lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width,initial-scale=1" />

	<link rel="stylesheet" type="text/css" href="/css/simple.css" />

	<title>Translation Statistics - The Battle for Wesnoth</title>

	<script src="https://www.wesnoth.org/wesmere/js/modernizr.js"></script>
</head>

<body>

<div id="inner">

<nav role="banner">
<div class="centerbox">

	<h1 id="navtitle">
		<a href="/i18n">Project Ethea Translation Stats</a>
	</h1>

	<ul id="navlinks">
		<li><a href="https://github.com/project-ethea/Ethea-i18n">GitHub</a></li>
		<li><a href="https://github.com/project-ethea/Ethea-i18n/wiki">Contribute</a></li>
	</ul>

	<div class="reset"></div>
</div>
</nav>

<main><?php

}

function wesmere_emit_footer()
{

?></main> <!-- end main -->

<div id="footer-sep"></div>

<footer id="footer"><div id="footer-content"><div>
	Copyright &copy; 2017&ndash;2026 by <a href="https://irydacea.me">Iris Morelle</a> 💜<br/>
	Based on <a href="https://github.com/wesnoth/website">Wesnoth Translation Statistics</a> Copyright &copy; 2003&ndash;2026 by <a rel="author" href="https://wiki.wesnoth.org/Project">The Battle for Wesnoth Project</a>
</div></div></footer>

</div> <!-- end inner -->

</body>
</html><?php

}
