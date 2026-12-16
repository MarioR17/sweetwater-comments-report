<?php

require __DIR__ . '/../functions.php';

// case format: [comment description, comment text, expected result]
$cases = [
    [
        'Typically formatted comment (made up)',
        "Need a stereo for delivery please call me\nExpected Ship Date: 04/16/18\n",
        '2018-04-16 00:00:00'
    ],
    [
        'Label mid-sentence (made up)',
        "Ship soon, Expected Ship Date: 01/06/18. Would be great, let me know\n",
        '2018-01-06 00:00:00'
    ],
    [
        'Text after the ship date (order 30804268)',
        "thank you\nExpected Ship Date: 01/04/18\n\r\nThis order is a Gift.\r\nPlease Do not include an invoice with this order.\r\nGift Instructions: love you alex",
        '2018-01-04 00:00:00'
    ],
    [
        'Gift text and date after ship date label (made up)',
        "thank you for this. Expected Ship Date: 02/05/18. This is a gift that will be received on 02/08/18",
        '2018-02-05 00:00:00'
    ],
    [
        'Different date before the ship date (order 30616784)',
        "ABSOLUTELY need this before Saturday 1/8\nExpected Ship Date: 01/04/18\n",
        '2018-01-04 00:00:00'
    ],
    [
        'No ship date at all (order 30385947)',
        "Thanks, Luke!!\n",
        null
    ],
    [
        'Different date, no ship date (order 30808729)',
        "Pick up 9/5/18\nLocal Pickup: Please contact the customer when everything is ready for pickup.",
        null
    ],
    [
        'Impossible ship date (made up)',
        "Expected Ship Date: 02/30/18\n",
        null
    ],
    [
        'Single-digit month and day (made up)',
        "Expected Ship Date: 1/5/18\n",
        '2018-01-05 00:00:00'
    ],
    [
        'Four-digit year does not match our format (made up)',
        "Expected Ship Date: 01/05/2018\n",
        null
    ],
    [
        'Valid non-2018 ship date (made up)',
        "Expected Ship Date: 03/28/03\n",
        '2003-03-28 00:00:00'
    ],
];

$failures = 0;

foreach ($cases as [$description, $comment, $expected]) {
    $actual = extractShipDate($comment);

    if ($actual === $expected) {
        echo "PASS $description\n";
    } else {
        $failures++;
        echo "FAIL $description\n";
        echo "      expected: " . var_export($expected, true) . "\n";
        echo "      actual:   " . var_export($actual, true) . "\n";
    }
}

echo "\n" . (count($cases) - $failures) . ' out of ' . count($cases) . " passed\n";
