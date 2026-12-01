<?php

$filename   = $argv[1];
$handle     = fopen($filename, 'r');
$lines      = explode("\n", fread($handle, filesize($filename)));

fclose($handle);

$items = [];

foreach ($lines as $line) {
	
	if (array_key_exists($line, $items)) {
		$items[intval($line)] += 1;
	} else {
		$items[intval($line)] = 1;
	}
	
}

// Reverse sort, maintaining keys
arsort($items);
$keys_array = array_keys($items);

echo "Solution for Part 1: " . $keys_array[0] * $keys_array[1] * $keys_array[2] . "\n";

// Ascending sort, maintaining keys
asort($items);
$keys_array = array_keys($items);

echo "Solution for Part 2: " . $keys_array[0] * $keys_array[1] * $keys_array[2] . "\n";
