<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentMarkModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Studentmarks extends BaseController
{
    public function index()
    {
        $model = new StudentMarkModel();
        
        $data['student_marks'] = $model->select('student_marks.*, users.name, users.rollno')
                                      ->join('users', 'users.id = student_marks.user_id')
                                      ->findAll();
        
        return view('Student_form', $data);
    }

    public function add()
    {
        $model = new StudentMarkModel();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $rollno = $this->request->getPost('rollno');
        $Department = $this->request->getPost('Department');
        $tamil = $this->request->getPost('tamil');
        $english = $this->request->getPost('english');
        $maths = $this->request->getPost('maths');
        
        if (empty($username) || empty($rollno) || empty($Department)) {
            return redirect()->back()->withInput()->with('error', 'Please fill all required fields');
        }
        
        $user = $userModel->where('name', $username)->where('rollno', $rollno)->first();
        
        if (!$user) {
            $userData = [
                'name' => $username,
                'rollno' => $rollno
            ];
            $userModel->insert($userData);
            $user_id = $userModel->getInsertID();
        } else {
            $user_id = $user['id'];
        }
        
        $marksData = [
            'user_id' => $user_id,
            'Department' => $Department,
            'tamil' => $tamil,
            'english' => $english,
            'maths' => $maths
        ];
        
        if ($model->insert($marksData)) {
            return redirect()->to('/studentmarks')->with('success', 'Marks added successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add marks');
        }
    }

    public function edit($id)
    {
        $model = new StudentMarkModel();
        $userModel = new UserModel();
        
        $data['student_mark'] = $model->find($id);
        
        if (!$data['student_mark']) {
            return redirect()->to('/studentmarks')->with('error', 'Record not found');
        }
        
    
        $data['current_student'] = $userModel->find($data['student_mark']['user_id']);
        
        return view('edit_form', $data);
    }

    public function update($id)
    {
        $model = new StudentMarkModel();
        $userModel = new UserModel();
        
        $user_id = $this->request->getPost('user_id');
        $username = $this->request->getPost('username');
        $rollno = $this->request->getPost('rollno');
        $Department = $this->request->getPost('Department');
        $tamil = $this->request->getPost('tamil');
        $english = $this->request->getPost('english');
        $maths = $this->request->getPost('maths');
        
      
        
        $marksData = [
            'user_id' => $user_id,
            'Department' => $Department,
            'tamil' => $tamil,
            'english' => $english,
            'maths' => $maths
        ];
        
        $userData = [
            'name' => $username,
            'rollno' => $rollno
        ];
        
        $userUpdated = $userModel->update($user_id, $userData);
        $marksUpdated = $model->update($id, $marksData);
        
        if ($userUpdated && $marksUpdated) {
            return redirect()->to('/studentmarks')->with('success', 'Student marks updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update student marks');
        }
    }

    public function delete($id)
    {
        $model = new StudentMarkModel();
        $model->delete($id);
        return redirect()->to('/studentmarks')->with('success', 'Marks deleted successfully');
    }
}