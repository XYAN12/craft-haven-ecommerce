<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Administrations Controller
 *
 * @property \App\Model\Table\AdministrationsTable $Administrations
 */
class AdministrationsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    { 
        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Administrations->find();
        $administrations = $this->paginate($query);

        $this->set(compact('administrations'));
    }

    public function updates(){
        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Administrations->find();
        $administrations = $this->paginate($query);

        $this->set(compact('administrations'));

    }

    public function deletepage(){
        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Administrations->find();
        $administrations = $this->paginate($query);

        $this->set(compact('administrations'));

    }

    /**
     * View method
     *
     * @param string|null $id Administration id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $administration = $this->Administrations->get($id, contain: []);
        $this->set(compact('administration'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */

     
        // public function add()
        // {
        //     $administration = $this->Administrations->newEmptyEntity();
        //     if ($this->request->is('post')) {
        //         $data = $this->request->getData();

        //         // Check if passwords match
        //         if ($data['admin_password'] !== $data['confirm_password']) {
        //             $this->Flash->error(__('The passwords do not match. Please, try again.'));
        //         } else {
        //             $administration = $this->Administrations->patchEntity($administration, $data);
        //             if ($this->Administrations->save($administration)) {
        //                 $this->Flash->success(__('The administration has been saved.'));
        //                 return $this->redirect(['action' => 'index']);
        //             }
        //             $this->Flash->error(__('The administration could not be saved. Please, try again.'));
        //         }
        //     }
        //     $this->set(compact('administration'));
        // }

    

        public function add()
        {
            $this->viewBuilder()->setLayout('admin_layout');


            $administration = $this->Administrations->newEmptyEntity();
            if ($this->request->is('post')) {
                $data = $this->request->getData();
        
                // Check if passwords match
                if ($data['admin_password'] !== $data['confirm_password']) {
                    $this->Flash->error(__('The passwords do not match. Please, try again.'));
                } else {
                    // Hash the password before saving
                    $data['admin_password'] = password_hash($data['admin_password'], PASSWORD_DEFAULT);
        
                    unset($data['password']);
                        unset($data['confirm_password']); // Remove unhashed password fields
        
        
                    $administration = $this->Administrations->patchEntity($administration, $data);
                    if ($this->Administrations->save($administration)) {
                        $this->Flash->success(__('The administration has been saved.'));
                        return $this->redirect(['action' => 'index']);
                    }
                    $this->Flash->error(__('The administration could not be saved. Please, try again.'));
                }
            }
            $this->set(compact('administration'));
        }
        



    /**
     * Edit method
     *
     * @param string|null $id Administration id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');


        $administration = $this->Administrations->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $administration = $this->Administrations->patchEntity($administration, $this->request->getData());
            if ($this->Administrations->save($administration)) {
                $this->Flash->success(__('The administration has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The administration could not be saved. Please, try again.'));
        }
        $this->set(compact('administration'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Administration id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $administration = $this->Administrations->get($id);
        if ($this->Administrations->delete($administration)) {
            $this->Flash->success(__('The administration has been deleted.'));
        } else {
            $this->Flash->error(__('The administration could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    
    public function login()
{

    if ($this->request->is('post')) {
        $data = $this->request->getData();
        // $administration = $this->Administrations->find('all', [
        //     'conditions' => ['email' => $data['email']]
        // ])->first();
        $administration = $this->Administrations->find('all')
    ->where(['email' => $data['email']])
    ->first();


        if ($administration) {
            // Check if the password field is not null
            if (!empty($administration->admin_password) && password_verify($data['password'], $administration->admin_password)) {
                // Assuming you set the user's session data manually or using some other method

                $this->Flash->success(__('Login successful!'));

                $this->request->getSession()->write('Auth.Admin', $administration);

                // Redirect to intended page after successful login
                return $this->redirect(['controller' => 'Administrations', 'action' => 'dashboard', '']);
            } else {
                $this->Flash->error(__('Invalid password, try again.'));
            }
        } else {
            $this->Flash->error(__('No user found with that email address.'));
        }

    }
}
    

    public function dashboard(){
        $this->viewBuilder()->setLayout('admin_layout'); 

    }






}
