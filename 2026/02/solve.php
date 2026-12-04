<?php

$filename   = $argv[1];
$handle     = fopen($filename, 'r');
$lines      = explode("\n", fread($handle, filesize($filename)));

fclose($handle);

// The repeating pattern the robots are moving over.
$pattern = ['r', 'o', 'y', 'g', 'b', 'v'];

$instructions	= str_split($lines[0]);           
$distance		= calculate_distance($instructions);

echo "Solution for Part 1: " . $distance . "\n";

// Part 2

/* The idea here that starting on 'r', the furthest one could travel is to
the next 'r', and once that runs out, it's 'v', then 'b', and so on. So 
count them up and create a new instruction string with characters ordered
in this way. Clever? Maybe. Works? Yes. */

$counts = array_count_values($instructions);

$new_instructions = '';
if (array_key_exists('r', $counts)) { $new_instructions .= str_repeat('r', $counts['r']); }
if (array_key_exists('v', $counts)) { $new_instructions .= str_repeat('v', $counts['v']); }
if (array_key_exists('b', $counts)) { $new_instructions .= str_repeat('b', $counts['b']); }
if (array_key_exists('g', $counts)) { $new_instructions .= str_repeat('g', $counts['g']); }
if (array_key_exists('y', $counts)) { $new_instructions .= str_repeat('y', $counts['y']); }
if (array_key_exists('o', $counts)) { $new_instructions .= str_repeat('o', $counts['o']); }

$instructions	= str_split($new_instructions);   
$distance		= calculate_distance($instructions);

echo "Solution for Part 2: " . $distance . "\n";

exit;


function calculate_distance($instructions) {

	global $pattern;

	$distance = 0;
	$index = 0;

	foreach ($instructions as $instruction) {
		
		$index++;
		$distance++;

		if ($index > count($pattern) - 1) {
			$index = 0;
		}

		if ($pattern[$index] == $instruction) {
			continue;
		}

		while ($pattern[$index] != $instruction) {
			
			$index++;
			$distance++;
			
			if ($index > count($pattern) - 1) {
				$index = 0;
			}
			
		}
		
	}

	return $distance;

}
