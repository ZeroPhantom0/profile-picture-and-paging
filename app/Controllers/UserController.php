<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends Controller
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        $search = $this->request->getGet('search');
        
        $users = $this->userModel->search($search)->paginate(5);
        
        $data = [
            'users' => $users,
            'pager' => $this->userModel->pager,
            'search' => $search
        ];
        
        return view('user_list', $data);
    }
    
    public function create()
    {
        return view('create_user');
    }
    
    public function store()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $userId = $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email')
        ]);
        
        $avatarFile = $this->request->getFile('avatar');
        
        if ($avatarFile && $avatarFile->isValid() && !$avatarFile->hasMoved()) {
            $fileSize = $avatarFile->getSize();
            if ($fileSize > 2048000) {
                return redirect()->back()->with('error', 'File size too large. Maximum size is 2MB.');
            }
            
            $fileExt = $avatarFile->getExtension();
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (!in_array(strtolower($fileExt), $allowedExt)) {
                return redirect()->back()->with('error', 'Only JPG, JPEG, PNG, and WEBP files are allowed.');
            }
            
            $mimeType = $avatarFile->getMimeType();
            $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
            
            if (!in_array($mimeType, $allowedMime)) {
                return redirect()->back()->with('error', 'Invalid image type. Only JPG, PNG, and WEBP images are allowed.');
            }
            
            $newName = $userId . '_' . time() . '.' . $fileExt;
            
            $avatarFile->move(FCPATH . 'uploads', $newName);
            
            $this->userModel->update($userId, [
                'avatar' => 'uploads/' . $newName
            ]);
        }
        
        return redirect()->to('/users')->with('success', 'User created successfully!');
    }
    
    public function profile($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found!');
        }
        
        $data = [
            'user' => $user
        ];
        
        return view('user_profile', $data);
    }
    
    public function uploadAvatar($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found!');
        }
        
        $avatarFile = $this->request->getFile('avatar');
        
        if (!$avatarFile || !$avatarFile->isValid()) {
            return redirect()->back()->with('error', 'Please select a file to upload.');
        }
        
        $fileSize = $avatarFile->getSize();
        if ($fileSize > 2048000) {
            return redirect()->back()->with('error', 'File size too large. Maximum size is 2MB.');
        }
        
        $fileExt = $avatarFile->getExtension();
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (!in_array(strtolower($fileExt), $allowedExt)) {
            return redirect()->back()->with('error', 'Only JPG, JPEG, PNG, and WEBP files are allowed.');
        }
        
        $mimeType = $avatarFile->getMimeType();
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        
        if (!in_array($mimeType, $allowedMime)) {
            return redirect()->back()->with('error', 'Invalid image type. Only JPG, PNG, and WEBP images are allowed.');
        }
        
        if (!$avatarFile->hasMoved()) {
            if ($user['avatar'] && file_exists(FCPATH . $user['avatar'])) {
                unlink(FCPATH . $user['avatar']);
            }
            
            $newName = $user['id'] . '_' . time() . '.' . $fileExt;
            
            $avatarFile->move(FCPATH . 'uploads', $newName);
            
            $this->userModel->update($id, [
                'avatar' => 'uploads/' . $newName
            ]);
            
            return redirect()->to('/users/profile/' . $id)->with('success', 'Profile picture updated successfully!');
        }
        
        return redirect()->back()->with('error', 'Failed to upload image!');
    }
    
    public function edit($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found!');
        }
        
        $data = ['user' => $user];
        return view('edit_user', $data);
    }
    
    public function update($id)
    {
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found!');
        }

        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]"
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $updateData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email')
        ];

        $avatarFile = $this->request->getFile('avatar');

        if ($avatarFile && $avatarFile->isValid() && !$avatarFile->hasMoved()) {
            
            $fileSize = $avatarFile->getSize();
            if ($fileSize > 2048000) {
                return redirect()->back()->with('error', 'File size too large. Maximum size is 2MB.');
            }
            
            $fileExt = $avatarFile->getExtension();
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (!in_array(strtolower($fileExt), $allowedExt)) {
                return redirect()->back()->with('error', 'Only JPG, JPEG, PNG, and WEBP files are allowed.');
            }
            
            $mimeType = $avatarFile->getMimeType();
            $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
            
            if (!in_array($mimeType, $allowedMime)) {
                return redirect()->back()->with('error', 'Invalid image type. Only JPG, PNG, and WEBP images are allowed.');
            }
            
            if (!empty($user['avatar']) && file_exists(FCPATH . $user['avatar'])) {
                unlink(FCPATH . $user['avatar']);
            }
            
            $newName = $user['id'] . '_' . time() . '.' . $fileExt;
            
            $avatarFile->move(FCPATH . 'uploads', $newName);
            
            $updateData['avatar'] = 'uploads/' . $newName;
        }
        
        $this->userModel->update($id, $updateData);
        
        return redirect()->to('/users')->with('success', 'User updated successfully!');
    }
    
    public function delete($id)
    {
        $user = $this->userModel->find($id);
        
        if ($user) {
            if ($user['avatar'] && file_exists(FCPATH . $user['avatar'])) {
                unlink(FCPATH . $user['avatar']);
            }
            
            $this->userModel->delete($id);
            return redirect()->to('/users')->with('success', 'User deleted successfully!');
        }
        
        return redirect()->to('/users')->with('error', 'User not found!');
    }
}