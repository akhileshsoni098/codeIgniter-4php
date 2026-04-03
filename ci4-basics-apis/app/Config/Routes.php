<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Api\StudentController;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


//API 

$routes->group('api', ["namespace" => "App\Controllers\Api"], function ($routes) {

    // Add Student API
    $routes->post("create-student", [StudentController::class, "addStudent"]);

    // List students
    $routes->get("students", [StudentController::class, "listStudents"]);

    // Single Students 
    $routes->get("student/(:num)", [StudentController::class, "getsingleStudentData"]);

    // update student 
    $routes->put("student/(:num)", [StudentController::class, "updateStudent"]);

    // delete student 
    $routes->delete("student/(:num)", [StudentController::class, "deleteStudent"]);

});
