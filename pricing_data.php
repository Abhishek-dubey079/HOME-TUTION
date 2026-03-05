<?php
// pricing_data.php - Central configuration for course structure and fees

function getPricingData() {
    return [
        'wings' => [
            'pre_primary' => [
                'label' => 'Pre-Primary Wings',
                'classes' => [
                    'Pre Primary' => 'Pre Primary',
                    'KG' => 'KG',
                    'UKG' => 'UKG'
                ],
                'fees' => [
                    'normal' => '₹500/hr – ₹600/hr'
                ],
                'frequency' => ['2 days a week', '3 days a week', '4 days a week', '5 days a week'],
                'location_extra' => 100
            ],
            'primary' => [
                'label' => 'Primary Wings (Grade 1–5)',
                'classes' => [
                    'Grade 1' => 'Grade 1', 'Grade 2' => 'Grade 2', 'Grade 3' => 'Grade 3', 'Grade 4' => 'Grade 4', 'Grade 5' => 'Grade 5'
                ],
                'options' => [
                    'All Subjects Tutor' => ['range' => [500, 600]],
                    'Language Tutor' => ['range' => [600, 800]],
                    'Extra Curricular Activity Tutor' => ['fixed' => '₹900 / session']
                ],
                'location_extra' => 100
            ],
            'secondary' => [
                'label' => 'Secondary Wings (Class 6–10)',
                'classes' => [
                    'Class 6' => 'Class 6', 'Class 7' => 'Class 7', 'Class 8' => 'Class 8', 'Class 9' => 'Class 9', 'Class 10' => 'Class 10'
                ],
                'subjects' => [
                    'Maths + Science + SST' => [1500, 2000],
                    'Maths' => [600, 1100],
                    'Science' => [700, 1000],
                    'English' => [700, 1000],
                    'SST' => [600, 1000]
                ],
                'location_extra' => 100
            ],
            'senior_secondary' => [
                'label' => 'Senior Secondary (Class 11–12)',
                'classes' => [
                    'Class 11' => 'Class 11', 'Class 12' => 'Class 12'
                ],
                'subjects' => [
                    'Physics' => [800, 1200], 'Maths' => [800, 1200], 'Chemistry' => [800, 1200],
                    'English' => [700, 1100], 'Accountancy' => [400, 800], 'Economics' => [800, 1200],
                    'BST' => [600, 1000], 'Legal Studies / Humanities' => [600, 1000]
                ],
                'location_extra' => 100
            ],
            'entrance_exam' => [
                'label' => 'Entrance Exam',
                'classes' => [
                    'JEE Mains' => 'JEE Mains',
                    'JEE Advanced' => 'JEE Advanced',
                    'NEET' => 'NEET'
                ],
                'fees' => [
                    'Basic' => 1200,
                    'Advance' => 1800
                ],
                'location_extra' => 0
            ],
            'foreign_language' => [
                'label' => 'Foreign Language',
                'classes' => [
                    'English' => 'English',
                    'French' => 'French',
                    'German' => 'German',
                    'Spanish' => 'Spanish',
                    'Japanese' => 'Japanese',
                    'Mandarin' => 'Mandarin',
                    'Other Foreign Language' => 'Other Foreign Language'
                ],
                'fees' => [
                    'Standard' => 1200
                ],
                'location_extra' => 0
            ]
        ],
        'locations' => [
            'normal' => 'Normal Areas',
            'golf_course' => 'Golf Course Road & Golf Course Extension Road'
        ]
    ];
}

function generatePlans($wing, $class, $subject, $location) {
    $data = getPricingData();
    $plans = [];
    
    // Get location extra for this wing
    $extraValue = $data['wings'][$wing]['location_extra'] ?? 0;
    $extra = ($location === 'golf_course') ? $extraValue : 0;
    
    if ($wing === 'pre_primary') {
        $range_str = $data['wings']['pre_primary']['fees']['normal'];
        preg_match_all('/\d+/', $range_str, $matches);
        $min = (int)$matches[0][0];
        $max = (int)$matches[0][1];
        
        $plans[] = ['name' => '2 Days Plan', 'freq' => '2 days a week', 'rate' => $max + $extra];
        $plans[] = ['name' => '3 Days Plan', 'freq' => '3 days a week', 'rate' => round($min + ($max - $min) * 0.5) + $extra];
        $plans[] = ['name' => '5 Days Plan', 'freq' => '5 days a week', 'rate' => $min + $extra];
    } 
    elseif ($wing === 'primary') {
        $option = $data['wings']['primary']['options'][$subject] ?? $data['wings']['primary']['options']['All Subjects Tutor'];
        if (isset($option['fixed'])) {
            $plans[] = ['name' => 'Per Session', 'freq' => 'Selected Frequency', 'rate_str' => formatPriceWithExtra($option['fixed'], $extra)];
        } else {
            $min = $option['range'][0];
            $max = $option['range'][1];
            $plans[] = ['name' => '2 Days Plan', 'freq' => '2 days a week', 'rate' => $max + $extra];
            $plans[] = ['name' => '3 Days Plan', 'freq' => '3 days a week', 'rate' => round($min + ($max - $min) * 0.5) + $extra];
            $plans[] = ['name' => '5 Days Plan', 'freq' => '5 days a week', 'rate' => $min + $extra];
        }
    }
    elseif ($wing === 'secondary') {
        $range = $data['wings']['secondary']['subjects'][$subject] ?? [600, 1500];
        $min = $range[0];
        $max = $range[1];
        
        // Default distribution
        $rate5 = $min;
        $rate3 = round($min + ($max - $min) * 0.4);
        $rate2 = round($min + ($max - $min) * 0.8);

        // User Specific Overrides:
        if ($subject === 'Maths + Science + SST') {
            $base_rates = [
                'Class 6' => 1500,
                'Class 7' => 1625,
                'Class 8' => 1750,
                'Class 9' => 1875,
                'Class 10' => 2000
            ];
            $base = $base_rates[$class] ?? 1500;
            $rate2 = $base;
            $rate3 = $base - 50;
            $rate5 = $base - 100;
        } elseif ($class === 'Class 6') {
            $rate5 = 600;
            $rate3 = 650;
            $rate2 = 700;
        } elseif ($class === 'Class 7') {
            $rate5 = 650;
            $rate3 = 700;
            $rate2 = 750;
        } elseif ($class === 'Class 8') {
            $rate5 = 700;
            $rate3 = 750;
            $rate2 = 800;
        }elseif ($class === 'Class 9') {
            $rate5 = 750;
            $rate3 = 800;
            $rate2 = 850;
        }elseif ($class === 'Class 10') {
            $rate5 = 800;
            $rate3 = 900;
            $rate2 = 1000;
        }

        $plans[] = ['name' => 'Starter', 'freq' => '2 days a week', 'rate' => $rate2 + $extra];
        $plans[] = ['name' => 'Standard', 'freq' => '3 days a week', 'rate' => $rate3 + $extra, 'popular' => true];
        $plans[] = ['name' => 'Intensive', 'freq' => '5 days a week', 'rate' => $rate5 + $extra];
    }
    elseif ($wing === 'senior_secondary') {
        $range = $data['wings']['senior_secondary']['subjects'][$subject] ?? [800, 1000];
        $max = $range[1];
        
        // Base for Class 12 is the max of the range
        // Base for Class 11 is Class 12 Base - 200
        $base = ($class === 'Class 12') ? $max : ($max - 200);
        
        $rate2 = $base;
        $rate3 = $base - 100;
        $rate5 = $base - 200;

        $plans[] = ['name' => 'Standard', 'freq' => '2 days a week', 'rate' => $rate2 + $extra];
        $plans[] = ['name' => 'Support', 'freq' => '3 days a week', 'rate' => $rate3 + $extra];
        $plans[] = ['name' => 'Intensive', 'freq' => '5 days a week', 'rate' => $rate5 + $extra];
    }
    elseif ($wing === 'entrance_exam') {
        $fees = $data['wings']['entrance_exam']['fees'];
        $plans[] = ['name' => 'Basic', 'freq' => 'Standard Sessions', 'rate' => $fees['Basic'] + $extra];
        $plans[] = ['name' => 'Advance', 'freq' => 'Premium Sessions', 'rate' => $fees['Advance'] + $extra, 'popular' => true];
    }
    elseif ($wing === 'foreign_language') {
        $fees = $data['wings']['foreign_language']['fees'];
        $plans[] = ['name' => 'Standard Plan', 'freq' => 'Personalized Sessions', 'rate' => $fees['Standard'] + $extra, 'popular' => true];
    }
    
    return $plans;
}

function formatPriceWithExtra($priceRange, $extra) {
    if ($extra <= 0) return $priceRange;
    return preg_replace_callback('/₹(\d+)/', function($matches) use ($extra) {
        return '₹' . ($matches[1] + $extra);
    }, $priceRange);
}
?>
