<?php
/**
 * ModuleDescriptorConfig
 * 
 * Centralized configuration for module descriptor system.
 * Replaces hard-coded values scattered throughout the application.
 */
class ModuleDescriptorConfig
{
    // ===== TEACHING METHODS =====
    public const TEACHING_METHODS = [
        'Lecture' => 'Lecture',
        'Seminar' => 'Seminar',
        'Tutorial' => 'Tutorial',
        'Lab' => 'Lab Work',
        'Workshop' => 'Workshop',
        'Practical' => 'Practical',
    ];

    public const TEACHING_TERMS = [
        'Autumn' => 'Autumn',
        'Spring' => 'Spring',
        'Summer' => 'Summer',
        'Welcome week' => 'Welcome week',
    ];

    // ===== ASSESSMENT TYPES =====
    public const ASSESSMENT_TYPES = [
        'Written exam' => 'Written exam',
        'Oral exam' => 'Oral exam',
        'Online exam' => 'Online exam',
        'Multiple choice' => 'Multiple choice',
    ];

    public const COURSEWORK_TYPES = [
        'Essay' => 'Essay',
        'Report' => 'Report',
        'Problem sheets' => 'Problem sheets',
        'Poster' => 'Poster',
        'Presentation' => 'Presentation',
        'Portfolio' => 'Portfolio',
    ];

    public const SUBMISSION_METHODS = [
        'Online submission' => 'Online submission',
        'In-person' => 'In-person',
        'Email' => 'Email',
    ];

    public const PRACTICAL_TYPES = [
        'Lab work' => 'Lab work',
        'Field work' => 'Field work',
        'Clinical work' => 'Clinical work',
        'Placement' => 'Placement',
    ];

    public const PRACTICAL_METHODS = [
        'Individual' => 'Individual',
        'Pairs' => 'Pairs',
        'Groups' => 'Groups',
    ];

    // ===== GRADING =====
    public const GRADING_METHODS = [
        'Numeric' => 'Numeric',
        'Pass/Fail' => 'Pass/Fail',
    ];

    public const ROOM_TYPES = [
        'No room' => 'No separate room required (test is in the Study Group room)',
        'Seminar room' => 'Seminar room/Lecture theatre',
        'Computer room' => 'Computer room',
    ];

    // ===== LEARNING TECHNOLOGIES =====
    public const LEARNING_TECHNOLOGIES = [
        'Leganto' => 'Leganto',
        'Mobius' => 'Mobius',
        'Mentimeter' => 'Mentimeter',
        'METRIC' => 'METRIC',
        'Qualtrics' => 'Qualtrics',
        'Ed Discussion' => 'Ed Discussion',
        'TurnitIn' => 'TurnitIn',
        'Feedback Fruits' => 'Feedback Fruits',
        'MS Forms' => 'MS Forms',
        'MS Teams' => 'MS Teams',
        'Other' => 'Other',
    ];

    // ===== EXPENSE TYPES =====
    public const EXPENSE_TYPES = [
        'Regular per head' => 'Regular cost (per head)',
        'Regular total' => 'Regular cost (total)',
        'One-off' => 'One-off',
    ];

    // ===== NAVIGATION TABS =====
    public const PAGE_TABS = [
        'Details' => 'Details',
        'Cohorts' => 'Cohorts',
        'Description' => 'Description',
        'Elements' => 'Elements',
        'Resources' => 'Resources',
        'Accreditation' => 'Accreditation',
    ];

    public const ADMIN_TABS = [
        'MyModules' => [
            'display' => 'My modules',
            'title' => 'Modules where I am module leader'
        ],
        'MyTeaching' => [
            'display' => 'My teaching',
            'title' => 'Modules where I am lecturing only'
        ],
        'AllModules' => [
            'display' => 'All modules',
            'title' => 'List of all modules'
        ],
        'AllConfirmed' => [
            'display' => 'Confirmed modules',
            'title' => 'ADMIN only\n\nUp-to-date modules'
        ],
        'AllPending' => [
            'display' => 'Pending modules',
            'title' => 'ADMIN only\n\nModules waiting for confirmation'
        ],
        'AllInactive' => [
            'display' => 'Inactive modules',
            'title' => 'ADMIN only\n\nArchived and inactive modules'
        ],
        'Reports' => [
            'display' => 'Reports',
            'title' => 'ADMIN only\n\nVarious reports'
        ],
    ];

    public const REQUISITE_TYPES = [
        'Prerequisite' => 'Prerequisite',
        'Corequisite' => 'Corequisite',
    ];

    // ===== DATABASE TABLES =====
    public const TABLE_MODULES = 'tableMD';
    public const TABLE_MODULE_CODES = 'tableMDCodes';
    public const TABLE_MODULE_ELEMENTS = 'tableMDElements';
    public const TABLE_MODULE_TEACHING_METHODS = 'tableMDTMs';
    public const TABLE_MODULE_EXAMS = 'tableMDexams';
    public const TABLE_MODULE_COURSEWORKS = 'tableMDCWs';
    public const TABLE_MODULE_CW_DEADLINES = 'tableMDCWDeadlines';
    public const TABLE_MODULE_PRACTICALS = 'tableMDpracticals';
    public const TABLE_MODULE_REQUISITES = 'tableMDReqs';

    // ===== DEFAULT VALUES =====
    public const DEFAULT_PASSMARK = 40;
    public const DEFAULT_WEIGHT = 0;
    public const FEEDBACK_DAYS_AFTER_DEADLINE = 14;

    // ===== VALIDATION RULES =====
    public const VALIDATION_RULES = [
        'moduletitle' => 'required|string|max:255',
        'ECTS' => 'numeric|min:0|max:120',
        'level' => 'numeric|min:4|max:8',
        'passmark' => 'numeric|min:0|max:100',
        'weight' => 'numeric|min:0|max:100',
    ];

    // ===== PERMISSIONS =====
    public const PERMISSIONS = [
        'view' => 'Can view module',
        'edit_basic' => 'Can edit basic details',
        'edit_teaching' => 'Can edit teaching methods',
        'edit_assessment' => 'Can edit assessments',
        'confirm' => 'Can confirm module',
        'admin' => 'Full admin access',
    ];

    /**
     * Get a configuration value with dot notation support
     * 
     * @param string $key e.g., 'TEACHING_METHODS.Lecture'
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        $parts = explode('.', $key);
        $const = array_shift($parts);
        
        if (!defined("self::{$const}")) {
            return $default;
        }
        
        $value = constant("self::{$const}");
        
        foreach ($parts as $part) {
            if (is_array($value) && isset($value[$part])) {
                $value = $value[$part];
            } else {
                return $default;
            }
        }
        
        return $value;
    }

    /**
     * Get all options for a field
     */
    public static function getOptions(string $field): array
    {
        $fields = [
            'teaching_methods' => self::TEACHING_METHODS,
            'teaching_terms' => self::TEACHING_TERMS,
            'assessment_types' => self::ASSESSMENT_TYPES,
            'coursework_types' => self::COURSEWORK_TYPES,
            'submission_methods' => self::SUBMISSION_METHODS,
            'practical_types' => self::PRACTICAL_TYPES,
            'practical_methods' => self::PRACTICAL_METHODS,
            'grading_methods' => self::GRADING_METHODS,
            'room_types' => self::ROOM_TYPES,
            'learning_technologies' => self::LEARNING_TECHNOLOGIES,
            'expense_types' => self::EXPENSE_TYPES,
            'requisite_types' => self::REQUISITE_TYPES,
        ];
        
        return $fields[$field] ?? [];
    }
}
?>
