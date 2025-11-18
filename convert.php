<?php

namespace WOFF2TTF;

require "woff2ttf.php";


if ($argc !== 3) {
	echo "Usage: $argv[0] original_font.woff converted_font.ttf";
	exit(1);
}

WOFF2TTF::convert($argv[1], $argv[2]);

