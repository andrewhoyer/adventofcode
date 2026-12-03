<?php

$filename   = $argv[1];
$handle     = fopen($filename, 'r');
$lines      = explode("\n", fread($handle, filesize($filename)));

fclose($handle);

$trees = [];

$y = 0;
foreach ($lines as $line) {
	$x = 0;
	foreach (str_split($line) as $char) {
		if ($char == '#') {
			$trees["$x|$y"] = '#'; 
		}
		$x++;
	}
	
	$y++;
}

$squares = 0;
for ($y1 = 0; $y1 < count($lines) - 1; $y1++) {
	for ($x1 = 0; $x1 < count(str_split($lines[0])) - 1; $x1++) {

		if (array_key_exists("{$x1}|{$y1}", $trees)) {
			// First corner, look further
			
			for ($x2 = $x1 + 1; $x2 <= count(str_split($lines[0])) - 1; $x2++) {
				if (array_key_exists("{$x2}|{$y1}", $trees)) {
					// Second corner

					$side = $x2 - $x1;

					$y2 = $y1 + $side;
					if ($y2 > count($lines) - 1) {
						continue;
					}

					if (array_key_exists("{$x2}|{$y2}", $trees) && array_key_exists("{$x1}|{$y2}", $trees)) {
						$squares++;
					}
				}
			}
		}
	} 
}

echo "Solution for Part 1: " . $squares . "\n";
