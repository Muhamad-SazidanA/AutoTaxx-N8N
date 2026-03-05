<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'n8n' => [
        'webhook_nanonets' => env('N8N_WEBHOOK_NANONETS', 'http://localhost:5678/webhook/compare-nanonets'),
        'webhook_snapint' => env('N8N_WEBHOOK_SNAPINT', 'http://localhost:5678/webhook/compare-snapint'),
        'webhook_change_status' => env('N8N_WEBHOOK_CHANGE_STATUS', 'http://localhost:5678/webhook/changeStatus'),
        'webhook_recompare' => env('N8N_WEBHOOK_RECOMPARE', 'http://localhost:5678/webhook/recompare'),
        'webhook_create_faktur_out' => env('N8N_WEBHOOK_CREATE_FAKTUR_OUT', 'http://localhost:5678/webhook/faktur/keluaran'),
        'webhook_update_faktur_out' => env('N8N_WEBHOOK_UPDATE_FAKTUR_OUT', 'http://localhost:5678/webhook/faktur/keluaran/update'),
        'webhook_upload_faktur_out' => env('N8N_WEBHOOK_UPLOAD_FAKTUR_OUT', 'http://localhost:5678/webhook/faktur/keluaran/upload'),
        'webhook_cancel_faktur_out' => env('N8N_WEBHOOK_CANCEL_FAKTUR_OUT', 'http://localhost:5678/webhook/faktur/keluaran/cancel'),
        'webhook_delete_faktur_out' => env('N8N_WEBHOOK_DELETE_FAKTUR_OUT', 'http://localhost:5678/webhook/faktur/keluaran/delete'),
        'webhook_vendor' => env('N8N_WEBHOOK_VENDOR', 'http://localhost:5678/webhook/vendor'),
    ],

];
