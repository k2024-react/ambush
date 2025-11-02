<?php

return [
    'notification_recipients' => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) env('ENQUIRY_NOTIFICATION_EMAILS', env('MAIL_FROM_ADDRESS'))))))),
    'sla_reminder_recipients' => array_values(array_unique(array_filter(array_map('trim', explode(',', (string) env('ENQUIRY_SLA_REMINDER_EMAILS', env('MAIL_FROM_ADDRESS'))))))),
    'sla_days_threshold' => (int) env('ENQUIRY_SLA_DAYS', 3),
];
