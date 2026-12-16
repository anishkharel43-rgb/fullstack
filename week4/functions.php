<?php

function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course['level'] === $level
    );
}

function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course['course_name'] . " (" . formatDuration($course['duration_weeks']) . ")",
        $courses
    );
}

function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course['duration_weeks'],
        0
    );
}
