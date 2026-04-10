<?php 
return [
    "mailertype" => env('MAILER_TYPE', 1),
    "ip_host" => env('IP_HOST'),
    "port_host" => env('PORT_HOST', 587),
    "secure_host" => env('SECURE_HOST', 'tls'),
    "email_host" => env('EMAIL_HOST'),
    "password_host" => env('PASSWORD_HOST'),
];