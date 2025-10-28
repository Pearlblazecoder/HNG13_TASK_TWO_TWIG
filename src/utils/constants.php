<?php

define('STATUS_OPEN', 'open');
define('STATUS_IN_PROGRESS', 'in_progress');
define('STATUS_CLOSED', 'closed');

define('SESSION_KEY', 'ticketapp_user');

return [
    'STATUS_OPTIONS' => [
        'OPEN' => STATUS_OPEN,
        'IN_PROGRESS' => STATUS_IN_PROGRESS,
        'CLOSED' => STATUS_CLOSED
    ],
    'STATUS_COLORS' => [
        STATUS_OPEN => '#10B981',
        STATUS_IN_PROGRESS => '#F59E0B',
        STATUS_CLOSED => '#6B7280'
    ]
];