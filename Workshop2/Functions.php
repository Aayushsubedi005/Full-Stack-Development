<?php
function formatDuration($weeks) {
    return $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
    return array_filter($courses, function ($course) use ($level) {
        return $course['level'] == $level;
    });
}

function getCourseSummaries($courses) {
    return array_map(function ($course) {
        return $course['title'] . " (" . formatDuration($course['weeks']) . ")";
    }, $courses);
}

function getTotalWeeks($courses) {
    return array_reduce($courses, function ($total, $course) {
        return $total + $course['weeks'];
    }, 0);
}
?>