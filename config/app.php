<?php
declare(strict_types=1);

const APP_TIMEZONE = 'Asia/Manila';
date_default_timezone_set(APP_TIMEZONE);

const ALLOWED_PROGRAMS = [
    'BS Information Technology',
    'BS Computer Science',
    'BS Education',
    'BS Psychology',
    'Other',
];

const ALLOWED_YEAR_LEVELS = ['1st Year', '2nd Year', '3rd Year', '4th Year', '5th Year', 'Graduate'];
const ALLOWED_PURPOSES = ['Study', 'Borrow Book'];
