<?php

// =====================================
// ADVANCED LOCATION INTELLIGENCE
// =====================================

// Standardize location names
function normalizeCampusLocation($location) {

    $location = strtolower(trim($location));

    $location = preg_replace('/[^a-z0-9\s]/', ' ', $location);
    $location = preg_replace('/\s+/', ' ', $location);

    $aliases = [
        'main building' => 'main block',
        'main campus block' => 'main block',
        'central library' => 'library',
        'college library' => 'library',
        'cafeteria' => 'canteen',
        'parking' => 'parking area',
        'car parking' => 'parking area',
        'computer laboratory' => 'computer lab',
        'computer labs' => 'computer lab',
        'class room' => 'classroom',
        'play ground' => 'playground',
        'auditorium hall' => 'auditorium'
    ];

    return $aliases[$location] ?? $location;
}


// =====================================
// CAMPUS ZONE IDENTIFICATION
// =====================================

function getCampusZone($location) {

    $location = normalizeCampusLocation($location);

    $zones = [

        'Academic Zone' => [
            'main block',
            'classroom',
            'computer lab',
            'auditorium'
        ],

        'Student Facilities Zone' => [
            'library',
            'canteen'
        ],

        'Outdoor Zone' => [
            'parking area',
            'playground'
        ]

    ];

    foreach ($zones as $zone => $places) {

        foreach ($places as $place) {

            if (
                $location === $place ||
                strpos($location, $place) !== false ||
                strpos($place, $location) !== false
            ) {
                return $zone;
            }
        }
    }

    return 'Other Campus Area';
}


// =====================================
// LOCATION INTELLIGENCE SCORE
// =====================================

function calculateLocationScore($location1, $location2) {

    $loc1 = normalizeCampusLocation($location1);
    $loc2 = normalizeCampusLocation($location2);

    if ($loc1 === '' || $loc2 === '') {
        return 0;
    }

    // Exact location match
    if ($loc1 === $loc2) {
        return 25;
    }

    // Partial location match
    if (
        strpos($loc1, $loc2) !== false ||
        strpos($loc2, $loc1) !== false
    ) {
        return 18;
    }

    // Same campus zone
    $zone1 = getCampusZone($location1);
    $zone2 = getCampusZone($location2);

    if (
        $zone1 === $zone2 &&
        $zone1 !== 'Other Campus Area'
    ) {
        return 12;
    }

    // Common location words
    $words1 = explode(' ', $loc1);
    $words2 = explode(' ', $loc2);

    $common = array_intersect($words1, $words2);

    if (!empty($common)) {
        return 8;
    }

    return 0;
}