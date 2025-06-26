<?php

namespace App\Enum;

enum LogAction :string
{

    /** USER */

    case LOGIN_USER = 'login.user';
    case LOGIN_ACCOUNT = 'login.account';
    case UPDATE_PASSWORD = 'update.password';
    case APPROVE_MEMBER = 'approve.member';
    case CHANGE_MENU = 'change.menu';
    case SET_MAIN_ASOSIASI = 'set-main.asosiasi'; // Jadikan main asosiasi di platform
    case ADD_ADMIN_ASOSIASI = 'add-admin.asosiasi';
    case REMOVE_ADMIN_ASOSIASI = 'remove-admin.asosiasi';
    case PUBLISHED_ARTICLE = 'published.article';
    case PUBLISHED_SEMPRO = 'published.sempro';
    case READY_PRINT_CERTIFIED = 'ready-print-certified.sempro';

    /** ACCOUNT */

    case UPDATE_DETAIL_ACCOUNT = 'update-detail.account';
    case ACCOUNT_VERIFIED_EMAIL = 'mail-verified.account';
    case PROOF_PAYMENT_SEMPRO = 'proof-payment.sempro';
}
