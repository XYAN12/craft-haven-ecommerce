<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Customers Controller
 *
 * @property \App\Model\Table\CustomersTable $Customers
 */
class CustomersController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Customers->find();
        $customers = $this->paginate($query);

        $this->set(compact('customers'));
    }

    public function alldata(){

        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Customers->find();
        $customers = $this->paginate($query);

        $this->set(compact('customers'));
    }

    public function updates(){

        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Customers->find();
        $customers = $this->paginate($query);

        $this->set(compact('customers'));
    }

    /**
     * View method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');
        
        $customer = $this->Customers->get($id, contain: ['Orders', 'Payments']);
        $this->set(compact('customer'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
{
    $customer = $this->Customers->newEmptyEntity();
    if ($this->request->is('post')) {
        $data = $this->request->getData();

        // Assuming customers might also need password checks
        if ($data['customer_password'] !== $data['confirm_password']) {
            $this->Flash->error(__('The passwords do not match. Please, try again.'));
        } else {
            // Hash the password before saving
            $data['customer_password'] = password_hash($data['customer_password'], PASSWORD_DEFAULT);

            unset($data['confirm_password']); // Remove unhashed password fields

            $customer = $this->Customers->patchEntity($customer, $data);
            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('The customer has been saved.'));
                return $this->redirect(['action' => 'login']); // Redirect to the list of customers
            }
            $this->Flash->error(__('The customer could not be saved. Please, try again.'));
        }
    }
    $this->set(compact('customer'));
}


    /**
     * Edit method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $customer = $this->Customers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('The customer has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The customer could not be saved. Please, try again.'));
        }
        $this->set(compact('customer'));
    }

    public function adminupdate($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');
        
        $customer = $this->Customers->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $customer = $this->Customers->patchEntity($customer, $this->request->getData());
            if ($this->Customers->save($customer)) {
                $this->Flash->success(__('The customer has been saved.'));

                return $this->redirect(['action' => 'alldata']);
            }
            $this->Flash->error(__('The customer could not be saved. Please, try again.'));
        }
        $this->set(compact('customer'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Customer id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $customer = $this->Customers->get($id);
        if ($this->Customers->delete($customer)) {
            $this->Flash->success(__('The customer has been deleted.'));
        } else {
            $this->Flash->error(__('The customer could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function login()
{
    if ($this->request->is('post')) {
        $data = $this->request->getData();
        // $customer = $this->Customers->find('all', [
        //     'conditions' => ['email' => $data['email']]
        // ])->first();
        $customer = $this->Customers->find('all')
    ->where(['email' => $data['email']])
    ->first();


        if ($customer) {
            // Check if the password field is not null
            if (!empty($customer->customer_password) && password_verify($data['password'], $customer->customer_password)) {
                // Assuming you set the user's session data manually or using some other method

                $this->Flash->success(__('Login successful!'));

                // Store customer data in session
                $this->request->getSession()->write('Auth.User', $customer);

                // Redirect to intended page after successful login
                return $this->redirect(['controller' => 'products', 'action' => 'home', '']);
            } else {
                $this->Flash->error(__('Invalid password, try again.'));
            }
        } else {
            $this->Flash->error(__('No user found with that email address.'));
        }

    }
}

}
