<?php

/*
|--------------------------------------------------------------------------
| Purpose choices for the ticket form
|--------------------------------------------------------------------------
| Structure:
|   'OFFICE CODE' => [
|       'Category name' => [ 'Item 1', 'Item 2', ... ],
|   ]
|
| R = Registrar, C = Cashier (the codes you set in Admin > Offices).
| To add a choice, just add a new line. No other file needs to change.
*/

return [

    'R' => [
        'Official Academic Documents & Credentials' => [
            'Transcript of Records (TOR) / Form 137 (SF10)',
            'Report Cards / Form 138 (SF9)',
            'Diplomas and Certificates of Graduation',
            'Certified True Copies (CTC)',
        ],
    ],

    // Example only. Replace these with the real Cashier services.
    'C' => [
        'Payments' => [
            'Tuition Fee',
            'Other School Fees',
        ],
    ],

];
