<?php
/**
 * Input Validators & Regular Expressions
 * COVID-19 Information Portal
 *
 * All regex patterns here are shared and identical with client-side validation.js
 */

class Validator {
    // Regex Patterns
    public const REGEX_NAME = '/^[A-Za-z.\'][A-Za-z\s.\']{2,49}$/';
    public const REGEX_EMAIL = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
    public const REGEX_PHONE_INDIA = '/^(?:(?:\+91|91|0)[\s\-]?)?[6-9]\d{9}$/';
    public const REGEX_PASSWORD = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#^()_\-+=\[\]{}|:;,.]).{8,64}$/';

    // ID Proof Patterns
    public const REGEX_AADHAAR = '/^(\d{4}[\s\-]?\d{4}[\s\-]?\d{4}|\d{12})$/';
    public const REGEX_PAN = '/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/';
    public const REGEX_VOTER = '/^[A-Z]{3}[0-9]{7}$/';
    public const REGEX_PASSPORT = '/^[A-Z]{1}[0-9]{7}$/';

    /**
     * Validate Full Name
     *
     * @param string $name
     * @return array [bool $isValid, string $error]
     */
    public static function validateName(string $name): array {
        $name = trim($name);
        if ($name === '') {
            return [false, 'Full name is required.'];
        }
        if (strlen($name) < 3) {
            return [false, 'Name must be at least 3 characters long.'];
        }
        if (strlen($name) > 50) {
            return [false, 'Name cannot exceed 50 characters.'];
        }
        if (!preg_match(self::REGEX_NAME, $name)) {
            return [false, 'Name can only contain alphabets, spaces, dots, and apostrophes.'];
        }
        return [true, ''];
    }

    /**
     * Validate Email Address
     *
     * @param string $email
     * @return array [bool $isValid, string $error]
     */
    public static function validateEmail(string $email): array {
        $email = trim($email);
        if ($email === '') {
            return [false, 'Email address is required.'];
        }
        if (strlen($email) > 150) {
            return [false, 'Email address cannot exceed 150 characters.'];
        }
        if (!preg_match(self::REGEX_EMAIL, $email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [false, 'Please enter a valid email address (e.g., name@example.com).'];
        }
        return [true, ''];
    }

    /**
     * Validate Indian Mobile Number
     *
     * @param string $phone
     * @return array [bool $isValid, string $error]
     */
    public static function validatePhone(string $phone): array {
        $phone = trim($phone);
        if ($phone === '') {
            return [false, 'Mobile number is required.'];
        }
        if (!preg_match(self::REGEX_PHONE_INDIA, $phone)) {
            return [false, 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9 (with optional +91).'];
        }
        return [true, ''];
    }

    /**
     * Normalize Indian Mobile Number to standard 10-digit representation
     *
     * @param string $phone
     * @return string
     */
    public static function normalizePhone(string $phone): string {
        $digits = preg_replace('/\D/', '', $phone);
        // If 12 digits starting with 91, strip 91
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }
        return $digits;
    }

    /**
     * Validate Password Complexity
     *
     * @param string $password
     * @return array [bool $isValid, string $error]
     */
    public static function validatePassword(string $password): array {
        if ($password === '') {
            return [false, 'Password is required.'];
        }
        if (strlen($password) < 8) {
            return [false, 'Password must be at least 8 characters long.'];
        }
        if (strlen($password) > 64) {
            return [false, 'Password cannot exceed 64 characters.'];
        }
        if (!preg_match('/[a-z]/', $password)) {
            return [false, 'Password must contain at least one lowercase letter.'];
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return [false, 'Password must contain at least one uppercase letter.'];
        }
        if (!preg_match('/\d/', $password)) {
            return [false, 'Password must contain at least one numeric digit (0-9).'];
        }
        if (!preg_match('/[@$!%*?&#^()_\-+=\[\]{}|:;,.]/', $password)) {
            return [false, 'Password must contain at least one special character (@$!%*?&#^()_-+=[]{}|:;,.).'];
        }
        if (!preg_match(self::REGEX_PASSWORD, $password)) {
            return [false, 'Password format is invalid.'];
        }
        return [true, ''];
    }

    /**
     * Validate Password Match
     *
     * @param string $password
     * @param string $confirmPassword
     * @return array [bool $isValid, string $error]
     */
    public static function validatePasswordMatch(string $password, string $confirmPassword): array {
        if ($password !== $confirmPassword) {
            return [false, 'Passwords do not match.'];
        }
        return [true, ''];
    }

    /**
     * Validate Gender Selection
     *
     * @param string $gender
     * @return array [bool $isValid, string $error]
     */
    public static function validateGender(string $gender): array {
        $allowed = ['male', 'female', 'other', 'prefer_not_to_say'];
        if ($gender === '' || in_array($gender, $allowed, true)) {
            return [true, ''];
        }
        return [false, 'Invalid gender selection.'];
    }

    /**
     * Validate Government ID Proof
     *
     * @param string $type
     * @param string $number
     * @return array [bool $isValid, string $error]
     */
    public static function validateIdProof(string $type, string $number): array {
        $number = trim(strtoupper($number));
        if ($number === '') {
            return [false, 'ID proof number is required.'];
        }

        switch ($type) {
            case 'aadhaar':
                if (!preg_match(self::REGEX_AADHAAR, $number)) {
                    return [false, 'Aadhaar must be 12 digits (e.g. 1234-5678-9012 or 123456789012).'];
                }
                break;
            case 'pan':
                if (!preg_match(self::REGEX_PAN, $number)) {
                    return [false, 'PAN format must be 5 letters, 4 digits, 1 letter (e.g. ABCDE1234F).'];
                }
                break;
            case 'voter_id':
                if (!preg_match(self::REGEX_VOTER, $number)) {
                    return [false, 'Voter ID must be 3 letters followed by 7 digits (e.g. ABC1234567).'];
                }
                break;
            case 'passport':
                if (!preg_match(self::REGEX_PASSPORT, $number)) {
                    return [false, 'Passport number must be 1 letter followed by 7 digits (e.g. A1234567).'];
                }
                break;
            default:
                return [false, 'Invalid ID proof type selected.'];
        }

        return [true, ''];
    }

    /**
     * Validate Comment
     *
     * @param string $comment
     * @return array [bool $isValid, string $error]
     */
    public static function validateComment(string $comment): array {
        $comment = trim($comment);
        if ($comment === '') {
            return [false, 'Comment text cannot be empty.'];
        }
        if (strlen($comment) < 5) {
            return [false, 'Comment must be at least 5 characters long.'];
        }
        if (strlen($comment) > 1000) {
            return [false, 'Comment cannot exceed 1000 characters.'];
        }
        return [true, ''];
    }

    /**
     * Alias for mobile number validation
     */
    public static function validateMobile(string $mobile): array {
        return self::validatePhone($mobile);
    }

    /**
     * Validate Contact Subject
     *
     * @param string $subject
     * @return array [bool $isValid, string $error]
     */
    public static function validateSubject(string $subject): array {
        $subject = trim($subject);
        if ($subject === '') {
            return [false, 'Subject is required.'];
        }
        if (strlen($subject) < 3) {
            return [false, 'Subject must be at least 3 characters long.'];
        }
        if (strlen($subject) > 150) {
            return [false, 'Subject cannot exceed 150 characters.'];
        }
        return [true, ''];
    }

    /**
     * Validate Contact Message
     *
     * @param string $message
     * @return array [bool $isValid, string $error]
     */
    public static function validateMessage(string $message): array {
        $message = trim($message);
        if ($message === '') {
            return [false, 'Message cannot be empty.'];
        }
        if (strlen($message) < 10) {
            return [false, 'Message must be at least 10 characters long.'];
        }
        if (strlen($message) > 3000) {
            return [false, 'Message cannot exceed 3000 characters.'];
        }
        return [true, ''];
    }
}

