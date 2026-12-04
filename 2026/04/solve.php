<?php

$filename   = $argv[1];
$handle     = fopen($filename, 'r');
$lines      = explode("\n", fread($handle, filesize($filename)));

fclose($handle);

$total_instructions = 0;

foreach ($lines as $line) {
	$total_instructions += calculate_commands($line);
}

echo "Solution for Part 1: " . $total_instructions . "\n";
echo "Solution for Part 2: " . calculate_commands(implode('', $lines)) . "\n";

exit;

function calculate_commands($line) {

	$instructions_needed = 0;
	
	for ($i = 1; $i < strlen($line) + 1; $i++) {
		
		$fill	= array_fill(0, $i, '?');
		$chunks	= str_split($line, $i);

		$success = true;
		foreach ($chunks as $chunk) {

			// Pad the chunk to make sure each one is the same length.
			if (strlen($chunk) < $i) {
				$chunk .= str_repeat('?', $i - strlen($chunk));
			}

			/*	The idea to this solution is that if you merge down each
			 chunk of text, you will arrive at the correct answer when
			 there are no conflicts. If there's a match, or either one
			 is a '?', proceed. But as soon as there are two different
			 color characters, you know it's not valid because the pattern
			 could not repeat.

				It's also important to note that the actual instructions
			 to be substituted for '?' are not important. The puzzle
			 directions make it seem that way, but once you look at the
			 puzzle input, it becomes clear that a pattern solution
			 is required. */

			for ($j = 0; $j < $i; $j++) {
				
				if ($chunk[$j] != $fill[$j]) {
					if ($fill[$j] == '?') {
						// Merge the character down.
						$fill[$j] = $chunk[$j];
					} elseif ($chunk[$j] == '?') {
						// Solving the world's problems by doing nothing.
					} else {
						$success = false;
						break 2;
					}
				}
			}
		}

		if ($success) {
			$instructions_needed = $i;
			break;
		}
	}

	return $instructions_needed;

}
