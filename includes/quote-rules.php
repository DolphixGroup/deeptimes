<?php
/*
 * Checks for the quote form. js/main.js applies the same rules in the browser so
 * customers see problems before sending; these server checks are the ones that count.
 * Rules are kept loose enough for real messages in English, French or Kinyarwanda.
 */

// Frequent typos in email domains => the address the customer most likely meant.
const EMAIL_TYPOS = [
    'gmial.com' => 'gmail.com', 'gmal.com' => 'gmail.com', 'gmai.com' => 'gmail.com',
    'gamil.com' => 'gmail.com', 'gnail.com' => 'gmail.com', 'gmaill.com' => 'gmail.com',
    'gmail.co' => 'gmail.com', 'gmail.cm' => 'gmail.com', 'gmail.om' => 'gmail.com',
    'yaho.com' => 'yahoo.com', 'yahooo.com' => 'yahoo.com', 'yahoo.cm' => 'yahoo.com',
    'hotmial.com' => 'hotmail.com', 'hotmal.com' => 'hotmail.com', 'hotmail.co' => 'hotmail.com',
    'outlok.com' => 'outlook.com', 'outloook.com' => 'outlook.com', 'icloud.co' => 'icloud.com',
];

function quote_email_problem(string $email): ?string
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please check your email address (example: name@gmail.com).';
    }
    [$user, $domain] = explode('@', strtolower($email), 2);
    if (preg_match('/\.(con|cmo|ocm|comm)$/', $domain)) {
        return 'Please check the end of your email address: did you mean ".com"?';
    }
    if (isset(EMAIL_TYPOS[$domain])) {
        return 'Did you mean ' . $user . '@' . EMAIL_TYPOS[$domain] . '? Please check your email address.';
    }
    // The domain must exist and be able to receive email.
    if (function_exists('checkdnsrr') && !checkdnsrr($domain, 'MX') && !checkdnsrr($domain, 'A')) {
        return 'This email address does not seem to exist. Please check it, or leave it empty.';
    }
    return null;
}

// True if the text contains 5 keys in a row from one keyboard line (qwert, asdfg, ...).
function quote_has_key_mash(string $text): bool
{
    $t = strtolower($text);
    foreach (['qwertyuiop', 'asdfghjkl', 'zxcvbnm', 'azertyuiop', 'qsdfghjklm', 'wxcvbn'] as $row) {
        foreach ([$row, strrev($row)] as $r) {
            for ($i = 0; $i + 5 <= strlen($r); $i++) {
                if (str_contains($t, substr($r, $i, 5))) return true;
            }
        }
    }
    return false;
}

function quote_problem_problem(string $text): ?string
{
    $text = trim(preg_replace('/\s+/u', ' ', $text));
    $letters = preg_replace('/[^\p{L}]/u', '', $text);
    $words = array_filter(explode(' ', $text), fn($w) => preg_match('/\p{L}{2,}/u', $w));

    if (mb_strlen($text) < 10 || count($words) < 2) {
        return 'Please describe the problem in a few words (for example: "Screen cracked after a fall").';
    }
    if (preg_match('~https?://|www\.|\.(com|net|org|ru|xyz|top)/~i', $text)) {
        return 'Please describe the problem in words; links are not accepted.';
    }
    if (mb_strlen($letters) < 6
        || preg_match('/(.)\1{5,}/u', mb_strtolower($text))                                   // aaaaaa, !!!!!!
        || count(array_unique(mb_str_split(mb_strtolower($letters)))) < 5                   // asasasas
        || quote_has_key_mash($text)                                                        // asdfgh, qwerty
        || preg_match_all('/[aeiouyàâéèêëîïôûü]/iu', $letters) < mb_strlen($letters) * 0.2  // sdfghjkl
    ) {
        return 'This description does not look like real words. Please tell us what is wrong with the device.';
    }
    return null;
}

/** Returns a list of messages; empty when everything is fine. */
function quote_validate(string $name, string $email, string $phone, string $device, string $problem): array
{
    $errors = [];
    if (!preg_match("/^\p{L}[\p{L}\p{M} .'\-]{1,99}$/u", $name) || preg_match_all('/\p{L}/u', $name) < 2) {
        $errors[] = 'Please enter your name using letters (for example: Aline Uwase).';
    }
    if ($phone === '' && $email === '') {
        $errors[] = 'Please give a phone number or email so we can reply.';
    }
    if ($phone !== '') {
        $digits = preg_match_all('/\d/', $phone);
        if (!preg_match('/^\+?[\d\s().\-]+$/', $phone) || $digits < 9 || $digits > 15) {
            $errors[] = 'Please check your phone number (for example: 0788 123 456 or +250 788 123 456).';
        }
    }
    if ($email !== '' && ($msg = quote_email_problem($email))) {
        $errors[] = $msg;
    }
    if ($device === '') {
        $errors[] = 'Please choose a device type.';
    }
    if ($msg = quote_problem_problem($problem)) {
        $errors[] = $msg;
    }
    if (mb_strlen($problem) > 5000) {
        $errors[] = 'The description is too long (5000 characters at most).';
    }
    return $errors;
}
