<?php


namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Models\UserModel as UserModel;

class User extends ResourceController
{
    protected $modelName = 'App\Models\User';
    protected $format ='json';
    public function index()
    {
        $model=new UserModel();
        $data=$model->findAll();
        return $this->respond($data);
    }

    
    public function show($id = null)
    {
        $model= new UserModel();
        $data=$model->find($id);
        if(!data){
            return $this->failNotfound("user not found with id : $id");
        }
        return $this->respond($data);
    }

   
    public function new()
    {
        
    }

 
    public function create()
    {
        $model=new UserModel();
        $data =[
            'name' => $this->request->getVar('name'),
            'rollno' => $this->request->getVar('rollno')
        ];
        if($model->insert($data)){
            return $this->respondCreated(['message'=>'user created sucessfully']);
        }
        return $this->failValidationErrors($model->errors());

    }

    
    public function update($id = null)
    {
        $model=new UserModel();

        $data=[
            'name' => $this->request->getVar('name'),
            'rollno' =>$this->request->getVar('rollno')
        ];
        if(model->update($id,$data)){
            return $this->respond(['message' => 'User Updated Sucessfully']);
        }
        return $this->failNotFound("user Not found or update failed");
    }

    
    
    public function delete($id = null)
    {
        $model=new UserModel();

        if($model->delete($id)){
            return $this->respondDeleted(['message' => 'User Deleted Sucessfully']);
        }
        return $this->failNotFound("User Not Found or delete failed");
    }
}
