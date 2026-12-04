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

$squares = []; // Switched from a simple count for part 2. See notes below.
for ($y1 = 0; $y1 < count($lines) - 1; $y1++) {
	for ($x1 = 0; $x1 < count(str_split($lines[0])) - 1; $x1++) {

		if (array_key_exists("{$x1}|{$y1}", $trees)) {
			// First corner, keep going.

			// Start a new grid search on the same line and onwards.
			for ($y2 = $y1; $y2 < count($lines); $y2++) {
				for ($x2 = $x1; $x2 < count(str_split($lines[0])); $x2++) {

					// Skip if the second 'x' is not in front of the first
					// because we are looking for them in a clockwise pattern.
					if ($x2 <= $x1) {
						continue;
					}
					
					if (array_key_exists("{$x2}|{$y2}", $trees)) {	
						// Second corner!

						/* It is likely there are ways to improve performance here by
						 skipping these instructions where bounds of a square will be
						 outside the grid. For example, two points found on lines 98
						 and 99 of 100 could be no more than one apart so as to not 
						 exceeed the 100th line. In this way quite a few attempts
						 could be pruned. */

						/* With two known corners, we can simply calculate the other two
						 using the difference in x and y values of the first two. */

						$diff_x = $x2 - $x1;
						$diff_y = $y2 - $y1;

						// If the third or fourth corners are out of bounds, move to the next line.
						if ($y2 + $diff_x > count($lines) - 1 || $x1 - $diff_y < 0) {
							break;
						}


						// Third point clockwise.
						$x3 = $x2 - $diff_y;	
						$y3 = $y2 + $diff_x;

						// Fourth point clockwise.
						$x4 = $x1 - $diff_y;	
						$y4 = $y1 + $diff_x;

						// Check to see if the two other points are also trees.
						if (array_key_exists("{$x3}|{$y3}", $trees) && array_key_exists("{$x4}|{$y4}", $trees)) {

							// Because the search for 'y2' begins on the same line, it's unlikely that the
							// same square will be discovered twice, but as a precaution, use the grid points
							// as a dictionary value to eliminate duplicates.
							$squares["{$x1},{$y1} {$x2},{$y2} {$x3},{$y3} {$x4},{$y4}"] = '#';
						}

					}
				}
			}
		}
	} 
}

echo "Solution for Part 2: " . count($squares) . "\n";
