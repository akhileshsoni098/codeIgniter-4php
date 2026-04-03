<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\StudentModel;

class StudentController extends ResourceController
{

    protected $modelName = "App\Models\StudentModel";
    protected $format = "json";

    // add students POST
    public function addStudent()
    {
        $data = $this->getRequestData();

        // print_r($data);


        $name = isset($data["name"]) ? $data["name"] : "";
        $email = isset($data["email"]) ? $data["email"] : "";
        $phone_no = isset($data["phone_no"]) ? $data["phone_no"] : "";

        if (empty($name) || empty($email)) {
            return $this->respond([
                "status" => false,
                "message" => "Please Provide the required field (name , email)"
            ]);
        };

        // email exist

        $studentData = $this->checkStudentByEmail($email);
        $studentPhone = null;

        if (!empty($phone_no)) {
            $studentPhone  = $this->checkStudentByPhone($phone_no);
        }

        if (!empty($studentPhone)) {
            return $this->respond([
                "status" => false,
                "message" => "Phone Number Already Exists"
            ]);
        }


        if (!empty($studentData)) {
            return $this->respond([
                "status" => false,
                "message" => "Email Already Exists"
            ]);
        } else {


            // Add student to table 

            if (
                $this->model->insert([
                    "name" => $name,
                    "email" => $email,
                    "phone_no" => $phone_no
                ])
            ) {
                // success block 
                return $this->respond([
                    "status" => true,
                    "message" => "Successfully student created"
                ]);
            } else {
                // Failed block
                return $this->respond([
                    "status" => false,
                    "message" => "Failed to add student"
                ]);
            }
        }
    }

    // List all Students GET

    public function listStudents()
    {
        $students = $this->model->findAll();

        return $this->respond(
            [
                "status" => true,
                "message" => "Students data",
                "data" => $students
            ]
        );
    }

    // Show single student data GET


    public function getsingleStudentData($student_id)
    {
        $student = $this->model->find($student_id);


        if (empty($student)) {
            return $this->respond([
                "status" => false,
                "message" => "Student not exists with this id"
            ]);
        }
        return $this->respond([
            "status" => true,
            "message" => "Single Student data ",
            "data" => $student
        ]);
    }


    // update students PUT
    public function updateStudent($student_id)
    {
        $student = $this->model->find($student_id);

        if (!$student) {
            return $this->respond([
                "status" => false,
                "message" => "Student not exists with this id"
            ]);
        }

        $data = json_decode(file_get_contents("php://input"), true);

        // print_r($data); // debug ok
        // return;


        // --- unique check email 
        if (!empty($data["email"])) {

            $check = $this->checkStudentByEmailUpdate($data["email"], $student_id);

            if ($check) {
                return $this->respond([
                    "status" => false,
                    "message" => "Email Already exists"
                ]);
            }
        }

        //---- unique check phone 

        if (!empty($data["phone_no"])) {

            $check = $this->checkStudentByPhoneUpdate($data["phone_no"], $student_id);

            if ($check) {
                return $this->respond([
                    "status" => false,
                    "message" => "phone_no Already exists"
                ]);
            }
        }



        $updated_data = [
            "name" => $data["name"] ?? $student['name'],
            "email" => $data["email"] ?? $student['email'],
            "phone_no" => $data["phone_no"] ?? $student['phone_no'],
        ];





        $updated = $this->model->update($student_id, $updated_data);

        if (!$updated) {
            return $this->respond([
                "status" => false,
                "message" => "Student data update failed"
            ]);
        }

        return $this->respond([
            "status" => true,
            "message" => "Updated successfully"
        ]);
    }


    // delete student data DELETE

    public function deleteStudent($student_id)
    {


        $student = $this->model->find($student_id);

        if (!$student) {
            return $this->respond([
                "status" => false,
                "message" => "Student not exists with this id"
            ]);
        }


        $deleteData =  $this->model->delete($student_id);


        if (!$deleteData) {
            return $this->respond([
                "status" => false,
                "message" => "Failed to delete data"
            ]);
        };
        return $this->respond([
            "status" => true,
            "message" => "Deleted student successfully"
        ]);
    }

    //============================= Helper functions ========================

    // check email
    private function checkStudentByEmail($email)
    {

        return $this->model->where("email", $email)->first();
    }


    // check phone number 
    private function checkStudentByPhone($phone_no)
    {

        return $this->model->where("phone_no", $phone_no)->first();
    }



    //------------------- check for update Unique-------------------

    private function checkStudentByEmailUpdate($email, $student_id)
    {
        return $this->model
            ->where("email", $email)
            ->where("id !=", $student_id)
            ->first();
    }

    // check phone number 
    private function checkStudentByPhoneUpdate($phone_no, $student_id)
    {
        return $this->model
            ->where("phone_no", $phone_no)
            ->where("id !=", $student_id)
            ->first();
    }







    // data parsing 
    private function getRequestData()
    {
        // 1. Check content type manually
        $contentType = $this->request->getHeaderLine('Content-Type');

        // JSON request
        if (strpos($contentType, 'application/json') !== false) {
            return $this->request->getJSON(true);
        }

        // form-data / x-www-form-urlencoded (POST)
        $post = $this->request->getPost();
        if (!empty($post)) {
            return $post;
        }

        // PUT / PATCH raw input
        $input = $this->request->getRawInput();
        if (!empty($input)) {
            return $input;
        }

        return [];
    }
}
