<?php

$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $str) {
    $original = $str;
    $uppercase = strtoupper($str);
    $lowercase = strtolower($str);

    $consonant_count = 0;
    $vowels = ['a', 'e', 'i', 'o', 'u'];

    for ($i = 0; $i < strlen($lowercase); $i++) {
        $char = $lowercase[$i];
        if (ctype_alpha(text: $char) && !in_array($char, $vowels)) {
            $consonant_count++;
        }
    }

    // Use <br> for new lines in browser
    echo "Original String: $original, Consonant Count: $consonant_count, Uppercase String: $uppercase <br>";
}
