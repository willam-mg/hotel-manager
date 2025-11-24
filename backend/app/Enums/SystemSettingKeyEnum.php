<?php

namespace App\Enums;

enum SystemSettingKeyEnum: string
{
    case SHOW_BALANCE = 'show_balance';

    // yes it add more modules to the system
    // case DEFAULT_CURRENCY = 'default_currency';
    // case ENABLE_REPORTS = 'enable_reports';
    // case MAINTENANCE_MODE = 'maintenance_mode';
    // case MAX_LOGIN_ATTEMPTS = 'max_login_attempts';
}
