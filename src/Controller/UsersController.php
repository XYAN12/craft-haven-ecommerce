<?php
// src/Controller/UsersController.php
namespace App\Controller;

use App\Controller\AppController;

class UsersController extends AppController
{
    public function register()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('Registration successful.'));
                return $this->redirect(['controller' => 'Users', 'action' => 'login']);
            }
            $this->Flash->error(__('Registration failed. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    public function login()
    {
        // 如果是 POST 请求，尝试登录
        if ($this->request->is('post')) {
            // 进行身份验证
            $result = $this->Authentication->getResult();

            // 检查身份验证结果
            if ($result->isValid()) {
                // 获取用户数据
                $user = $result->getData();
                $this->Flash->success(__('Login successful.'));
                return $this->redirect('/order');
            } else {
                // 身份验证失败，显示错误消息
                $this->Flash->error(__('Invalid username or password, try again'));
            }
        }

        // 如果是 GET 请求，显示登录页面
        $this->viewBuilder()->setLayout('login'); // 使用 login.php 布局
    }

}
