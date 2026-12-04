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
		
		$fill = array_fill(0, $i, '?');

		$chunks = str_split($line, $i);

		$success = true;
		foreach ($chunks as $chunk) {

			if (strlen($chunk) < $i) {
				$chunk .= str_repeat('?', $i - strlen($chunk));
			}

			for ($j = 0; $j < $i; $j++) {
				
				if ($chunk[$j] != $fill[$j]) {
					
					if ($fill[$j] == '?') {
						
						$fill[$j] = $chunk[$j];
						
					} elseif ($chunk[$j] == '?') {
						// Do nothing.
					
					}else {
						$success = false;
						break 2;
					}

				}

				// Move on to the next character.

			}

		}

		if ($success) {
			$instructions_needed = $i;
			break;
		}

	}

	return $instructions_needed;

}
