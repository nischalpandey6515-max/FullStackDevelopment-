
<?php

// FUNCTION 1: Format course duration

function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// FUNCTION 2: Get courses by level

function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        function($course) use ($level) {

            return $course["category"]["Level"] === $level;

        }
    );

}


// FUNCTION 3: Get course summaries

function getCourseSummaries($courses) {

    return array_map(
        function($course) {

            return $course["title"] . " (" .
                   formatDuration($course["category"]["Length"]) . ")";

        },
        $courses
    );

}


// FUNCTION 4: Calculate total study duration

function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        function($total, $course) {

            return $total + (int)$course["category"]["Length"];

        },
        0
    );

}

?>
