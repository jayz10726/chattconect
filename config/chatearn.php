<?php

return [
    'chat_unlock_amount_kobo' => (int) env('CHAT_UNLOCK_AMOUNT_KOBO', 10000),

    'withdrawal_minimum_kobo' => 400000,

    'withdrawal_activation_fee_kobo' => 30000,

    'free_local_chat_testing' => env('CHAT_UNLOCKS_FREE_LOCAL', false),
];