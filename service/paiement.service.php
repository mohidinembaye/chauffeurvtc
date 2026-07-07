<?php 
function declencherFacturation($idCourse) {
    if (function_exists('payerCourseService')) {
        payerCourseService($idCourse);
    }
}