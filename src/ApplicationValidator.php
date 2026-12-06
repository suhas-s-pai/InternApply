<?php

declare(strict_types=1);

namespace InternApply;

/**
 * Validates, sanitizes, and formats student internship applications.
 * Serves as the single source of truth for form options and server-side rules.
 */
final class ApplicationValidator
{
    public const GENDERS = ['Male', 'Female', 'Non-Binary', 'Prefer not to say'];

    public const DEGREES = [
        'B.E. / B.Tech',
        'B.Sc',
        'BCA',
        'M.E. / M.Tech',
        'MCA',
        'M.Sc',
        'Other',
    ];

    public const SEMESTERS = [
        '1st Semester',
        '2nd Semester',
        '3rd Semester',
        '4th Semester',
        '5th Semester',
        '6th Semester',
        '7th Semester',
        '8th Semester',
        'Graduated',
    ];

    public const PROGRAMMING_LANGUAGES = [
        'C',
        'C++',
        'Java',
        'Python',
        'JavaScript',
        'TypeScript',
        'PHP',
        'Go',
        'Rust',
    ];

    public const FRONTEND_TECHNOLOGIES = [
        'HTML5',
        'CSS3',
        'jQuery',
        'React',
        'Vue.js',
        'Angular',
        'Tailwind CSS',
        'Bootstrap',
    ];

    public const BACKEND_TECHNOLOGIES = [
        'PHP',
        'Node.js',
        'Express.js',
        'Django',
        'Flask',
        'Spring Boot',
        'Laravel',
        'ASP.NET',
    ];

    public const DATABASE_TECHNOLOGIES = [
        'MySQL',
        'PostgreSQL',
        'MongoDB',
        'SQLite',
        'Oracle',
        'Redis',
        'Firebase',
    ];

    public const DOMAINS = [
        'Full-Stack Web Development',
        'Frontend Engineering',
        'Backend & API Development',
        'Data Science & Machine Learning',
        'Cloud & DevOps',
        'Mobile App Development',
        'Cybersecurity',
        'UI/UX Engineering',
    ];

    public const DURATIONS = [
        '1 Month',
        '2 Months',
        '3 Months',
        '6 Months',
    ];

    public const WORK_MODES = ['Online', 'Offline', 'Hybrid'];

    /**
     * Escape a string safely for HTML output.
     */
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Generate a unique, human-readable application reference number.
     */
    public static function generateReferenceNumber(): string
    {
        $year = date('Y');
        $randomHex = strtoupper(bin2hex(random_bytes(3)));
        return sprintf('IA-%s-%s', $year, $randomHex);
    }

    /**
     * Validate and normalize raw POST data.
     *
     * @param array<string, mixed> $input
     * @return array{valid: bool, data: array<string, mixed>, errors: array<string, string>}
     */
    public static function validate(array $input): array
    {
        $errors = [];
        $data = [];

        // 1. Personal Information
        $data['full_name'] = self::cleanText($input['full_name'] ?? '');
        if ($data['full_name'] === '') {
            $errors['full_name'] = 'Full name is required.';
        } elseif (mb_strlen($data['full_name']) < 2 || mb_strlen($data['full_name']) > 100) {
            $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
        } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $data['full_name'])) {
            $errors['full_name'] = 'Full name may only contain letters, spaces, dots, hyphens, and apostrophes.';
        }

        $data['dob'] = self::cleanText($input['dob'] ?? '');
        if ($data['dob'] === '') {
            $errors['dob'] = 'Date of birth is required.';
        } else {
            $dobObj = \DateTimeImmutable::createFromFormat('Y-m-d', $data['dob']);
            $dobErrors = \DateTimeImmutable::getLastErrors();
            $hasDateErrors = is_array($dobErrors) && ($dobErrors['warning_count'] > 0 || $dobErrors['error_count'] > 0);
            if ($dobObj === false || $hasDateErrors) {
                $errors['dob'] = 'Please enter a valid date of birth (YYYY-MM-DD).';
            } else {
                $today = new \DateTimeImmutable('today');
                $age = $dobObj->diff($today)->y;
                if ($dobObj >= $today) {
                    $errors['dob'] = 'Date of birth cannot be today or in the future.';
                } elseif ($age < 15 || $age > 65) {
                    $errors['dob'] = 'Applicant age must be between 15 and 65 years.';
                }
            }
        }

        $data['gender'] = self::cleanText($input['gender'] ?? '');
        if ($data['gender'] === '') {
            $errors['gender'] = 'Please select your gender.';
        } elseif (!in_array($data['gender'], self::GENDERS, true)) {
            $errors['gender'] = 'Selected gender option is invalid.';
        }

        $data['email'] = self::cleanText($input['email'] ?? '');
        if ($data['email'] === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address (e.g., student@college.edu).';
        }

        $data['mobile'] = self::cleanText($input['mobile'] ?? '');
        $normalizedMobile = preg_replace('/[\s\-()]/', '', $data['mobile']) ?? '';
        if ($data['mobile'] === '') {
            $errors['mobile'] = 'Mobile number is required.';
        } elseif (!preg_match('/^\+?[0-9]{10,15}$/', $normalizedMobile)) {
            $errors['mobile'] = 'Enter a valid 10 to 15 digit mobile number (optional + country code).';
        }

        $data['address'] = self::cleanMultilineText($input['address'] ?? '');
        if ($data['address'] === '') {
            $errors['address'] = 'Residential address is required.';
        } elseif (mb_strlen($data['address']) < 10 || mb_strlen($data['address']) > 300) {
            $errors['address'] = 'Address must be between 10 and 300 characters.';
        }

        // 2. Academic Information
        $data['college_name'] = self::cleanText($input['college_name'] ?? '');
        if ($data['college_name'] === '') {
            $errors['college_name'] = 'College name is required.';
        } elseif (mb_strlen($data['college_name']) < 3 || mb_strlen($data['college_name']) > 150) {
            $errors['college_name'] = 'College name must be between 3 and 150 characters.';
        }

        $data['university'] = self::cleanText($input['university'] ?? '');
        if ($data['university'] === '') {
            $errors['university'] = 'University name is required.';
        } elseif (mb_strlen($data['university']) < 2 || mb_strlen($data['university']) > 150) {
            $errors['university'] = 'University name must be between 2 and 150 characters.';
        }

        $data['degree'] = self::cleanText($input['degree'] ?? '');
        if ($data['degree'] === '') {
            $errors['degree'] = 'Please select your degree program.';
        } elseif (!in_array($data['degree'], self::DEGREES, true)) {
            $errors['degree'] = 'Selected degree is invalid.';
        }

        $data['branch'] = self::cleanText($input['branch'] ?? '');
        if ($data['branch'] === '') {
            $errors['branch'] = 'Branch / Specialization is required.';
        } elseif (mb_strlen($data['branch']) < 2 || mb_strlen($data['branch']) > 100) {
            $errors['branch'] = 'Branch must be between 2 and 100 characters.';
        }

        $data['semester'] = self::cleanText($input['semester'] ?? '');
        if ($data['semester'] === '') {
            $errors['semester'] = 'Please select your current semester.';
        } elseif (!in_array($data['semester'], self::SEMESTERS, true)) {
            $errors['semester'] = 'Selected semester is invalid.';
        }

        $cgpaRaw = self::cleanText($input['cgpa'] ?? '');
        $data['cgpa'] = $cgpaRaw;
        if ($cgpaRaw === '') {
            $errors['cgpa'] = 'CGPA is required.';
        } elseif (!is_numeric($cgpaRaw)) {
            $errors['cgpa'] = 'CGPA must be a valid number.';
        } else {
            $cgpaVal = (float) $cgpaRaw;
            if ($cgpaVal < 0.0 || $cgpaVal > 10.0) {
                $errors['cgpa'] = 'CGPA must be between 0.00 and 10.00.';
            } else {
                $data['cgpa'] = number_format($cgpaVal, 2, '.', '');
            }
        }

        // 3. Technical Information (checkbox arrays + optional "other" field)
        $data['programming_languages'] = self::cleanSkillGroup(
            $input['programming_languages'] ?? [],
            $input['programming_languages_other'] ?? ''
        );
        $data['programming_languages_other'] = self::cleanText($input['programming_languages_other'] ?? '');
        if (count($data['programming_languages']) === 0) {
            $errors['programming_languages'] = 'Select or enter at least one programming language.';
        }

        $data['frontend_technologies'] = self::cleanSkillGroup(
            $input['frontend_technologies'] ?? [],
            $input['frontend_technologies_other'] ?? ''
        );
        $data['frontend_technologies_other'] = self::cleanText($input['frontend_technologies_other'] ?? '');
        if (count($data['frontend_technologies']) === 0) {
            $errors['frontend_technologies'] = 'Select or enter at least one frontend technology.';
        }

        $data['backend_technologies'] = self::cleanSkillGroup(
            $input['backend_technologies'] ?? [],
            $input['backend_technologies_other'] ?? ''
        );
        $data['backend_technologies_other'] = self::cleanText($input['backend_technologies_other'] ?? '');
        if (count($data['backend_technologies']) === 0) {
            $errors['backend_technologies'] = 'Select or enter at least one backend technology.';
        }

        $data['database_technologies'] = self::cleanSkillGroup(
            $input['database_technologies'] ?? [],
            $input['database_technologies_other'] ?? ''
        );
        $data['database_technologies_other'] = self::cleanText($input['database_technologies_other'] ?? '');
        if (count($data['database_technologies']) === 0) {
            $errors['database_technologies'] = 'Select or enter at least one database technology.';
        }

        // 4. Internship Preferences
        $data['domain'] = self::cleanText($input['domain'] ?? '');
        if ($data['domain'] === '') {
            $errors['domain'] = 'Please select a preferred internship domain.';
        } elseif (!in_array($data['domain'], self::DOMAINS, true)) {
            $errors['domain'] = 'Selected internship domain is invalid.';
        }

        $data['duration'] = self::cleanText($input['duration'] ?? '');
        if ($data['duration'] === '') {
            $errors['duration'] = 'Please select an internship duration.';
        } elseif (!in_array($data['duration'], self::DURATIONS, true)) {
            $errors['duration'] = 'Selected internship duration is invalid.';
        }

        $data['work_mode'] = self::cleanText($input['work_mode'] ?? '');
        if ($data['work_mode'] === '') {
            $errors['work_mode'] = 'Please choose a preferred work mode.';
        } elseif (!in_array($data['work_mode'], self::WORK_MODES, true)) {
            $errors['work_mode'] = 'Selected work mode is invalid.';
        }

        $data['reason'] = self::cleanMultilineText($input['reason'] ?? '');
        if ($data['reason'] === '') {
            $errors['reason'] = 'Please explain your reason for applying.';
        } elseif (mb_strlen($data['reason']) < 30 || mb_strlen($data['reason']) > 1000) {
            $errors['reason'] = 'Reason for applying must be between 30 and 1000 characters.';
        }

        // 5. Additional Information (optional URLs, strictly validated if provided)
        $data['github_url'] = self::cleanText($input['github_url'] ?? '');
        if ($data['github_url'] !== '') {
            if (!self::isValidHttpUrl($data['github_url'])) {
                $errors['github_url'] = 'Enter a valid GitHub URL starting with https:// or http://.';
            } elseif (!preg_match('#^https?://(www\.)?github\.com/[A-Za-z0-9_.-]+/?$#i', $data['github_url'])) {
                $errors['github_url'] = 'URL must be a valid GitHub profile (e.g., https://github.com/username).';
            }
        }

        $data['linkedin_url'] = self::cleanText($input['linkedin_url'] ?? '');
        if ($data['linkedin_url'] !== '') {
            if (!self::isValidHttpUrl($data['linkedin_url'])) {
                $errors['linkedin_url'] = 'Enter a valid LinkedIn URL starting with https:// or http://.';
            } elseif (!preg_match('#^https?://([a-z]{2,3}\.)?linkedin\.com/in/[A-Za-z0-9_.\-%]+/?$#i', $data['linkedin_url'])) {
                $errors['linkedin_url'] = 'URL must be a valid LinkedIn profile (e.g., https://linkedin.com/in/username).';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'data' => $data,
            'errors' => $errors,
        ];
    }

    private static function cleanText(mixed $value): string
    {
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }
        $trimmed = trim((string) $value);
        return preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed;
    }

    private static function cleanMultilineText(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }
        return trim(str_replace(["\r\n", "\r"], "\n", $value));
    }

    /**
     * @param mixed $selected
     * @param mixed $otherRaw
     * @return list<string>
     */
    private static function cleanSkillGroup(mixed $selected, mixed $otherRaw): array
    {
        $items = [];
        if (is_array($selected)) {
            foreach ($selected as $item) {
                $cleaned = self::cleanText($item);
                if ($cleaned !== '') {
                    $items[] = $cleaned;
                }
            }
        }

        $other = self::cleanText($otherRaw);
        if ($other !== '') {
            foreach (explode(',', $other) as $part) {
                $cleanedPart = self::cleanText($part);
                if ($cleanedPart !== '') {
                    $items[] = $cleanedPart;
                }
            }
        }

        return array_values(array_unique($items));
    }

    private static function isValidHttpUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true);
    }
}
