<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

use App\Utility\EmailUtility;


/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{

    public function send() {
        $result = EmailUtility::sendTestEmail();
        //$this->set('result', $result);
        //$this->render('/Common/result'); // Assuming you have a result view to display the outcome
    }


    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $query = $this->Users->find();
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }



    /**
     * get all admin accounts
     */
    public function alladmin()
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Users->find('all', [
            'conditions' => ['Users.role' => 'admin']
        ]);
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * get all customer accounts
     */
    public function allcustomers()
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Users->find('all', [
            'conditions' => ['Users.role' => 'customer']
        ]);
        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {

        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');



        $user = $this->Users->get($id, contain: ['Carts', 'Orders']);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            //$user = $this->Users->patchEntity($user, $this->request->getData());
            $data = $this->request->getData();


            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('The passwords do not match.'));
            }else{
                $user = $this->Users->patchEntity($user, $data);
                $user->role = 'customer';

                if ($this->Users->save($user)) {
                     // Prepare a personalized greeting
                        $fullName = $user->first_name . ' ' . $user->last_name;
                        $message = __('Hello {0}, thank you for joining us! Please Login here.', $fullName);


                        // Create a cart for the new user when register
                        $cartsTable = TableRegistry::getTableLocator()->get('Carts');
                        $cart = $cartsTable->newEmptyEntity();
                        $cart->user_id = $user->id;
                        if ($cartsTable->save($cart)) {
                            // created new cart for the customer
                        }


                    $this->Flash->success(__($message));

                    return $this->redirect(['controller' => 'Users','action' => 'login']);
                }else{
                    // If the user could not be saved, flash the validation errors
                    foreach ($user->getErrors() as $field => $errors) {
                        foreach ($errors as $error) {
                            $this->Flash->error(__($error));
                        }
                    }
                }
            }
            //$this->Flash->error(__('The user could not be saved. Please, try again.'));
        }


        $this->set(compact('user'));
    }

    /**
     * add new admin account
     */
    public function registeradmin()
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            //$user = $this->Users->patchEntity($user, $this->request->getData());
            $data = $this->request->getData();


            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('The passwords do not match.'));
            }else{
                $user = $this->Users->patchEntity($user, $data);
                $user->role = 'admin';  // Set the user role to 'admin' by default

                if ($this->Users->save($user)) {
                    $this->Flash->success(__('The admin has been saved.'));

                    return $this->redirect(['action' => 'alladmin']);
                }else{
                    // If the user could not be saved, flash the validation errors
                    foreach ($user->getErrors() as $field => $errors) {
                        foreach ($errors as $error) {
                            $this->Flash->error(__($error));
                        }
                    }
                }
            }
            //$this->Flash->error(__('The user could not be saved. Please, try again.'));
        }


        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');


        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            //$user = $this->Users->patchEntity($user, $this->request->getData());
            $data = $this->request->getData();

            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('The passwords do not match.'));
            }else{
                $user = $this->Users->patchEntity($user, $this->request->getData());


                if ($this->Users->save($user)) {
                    $this->Flash->success(__('The user has been updated.'));

                    return $this->redirect(['action' => 'alladmin']);
                }else{
                    // If the user could not be saved, flash the validation errors
                    foreach ($user->getErrors() as $field => $errors) {
                        foreach ($errors as $error) {
                            $this->Flash->error(__($error));
                        }
                    }
                }
        }
        //$this->Flash->error(__('The user could not be saved. Please, try again.'));


        }
        $this->set(compact('user'));
    }


    /**
     * customer edit profile
     */
    public function editprofile($id = null)
    {
        if($_SESSION['Auth']->role!='customer'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }




        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            //$user = $this->Users->patchEntity($user, $this->request->getData());
            $data = $this->request->getData();

            if ($data['password'] !== $data['confirm_password']) {
                $this->Flash->error(__('The passwords do not match.'));
            }else{
                $user = $this->Users->patchEntity($user, $this->request->getData());


                if ($this->Users->save($user)) {
                    $this->Flash->success(__('Information updated.'));

                    return $this->redirect(['controller' => 'Products','action' => 'index']);
                }else{
                    // If the user could not be saved, flash the validation errors
                    foreach ($user->getErrors() as $field => $errors) {
                        foreach ($errors as $error) {
                            $this->Flash->error(__($error));
                        }
                    }
                }
        }
        //$this->Flash->error(__('The user could not be saved. Please, try again.'));


        }
        $this->set(compact('user'));
    }


    /**
     * find user's cart by the user's id
     */
    public function loadcart($id = null){
        $data = $this->request->getData();

        $this->Flash->success(__('{0}', $id));
        return $this->redirect(['controller' => 'Carts','action' => 'view']);
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
{
    // Check if the current user is admin
    if ($this->request->getSession()->read('Auth.role') !== 'admin') {
        $this->Flash->error(__('Sorry, you do not have access.'));
        return $this->redirect(['action' => 'index']);
    }

    // Check if trying to delete the default admin
    if ($id == 6) {
        $this->Flash->error(__('You cannot delete the default admin.'));
        return $this->redirect(['action' => 'alladmin']);
    }

    $this->request->allowMethod(['post', 'delete']);

    // Fetch the user to be deleted
    $user = $this->Users->get($id);
    $role = $user->role; // Get the role of the user to be deleted

    // Execute delete operation
    if ($this->Users->delete($user)) {
        $this->Flash->success(__('The user has been deleted.'));
    } else {
        $this->Flash->error(__('The user could not be deleted. Please, try again.'));
    }

    // Determine redirect based on the role of the deleted user
    if ($role !== 'admin') {
        // Non-admin user deletion redirection
        $redirect = ['controller' => 'Users', 'action' => 'allcustomers'];
    } else {
        // Admin user deletion redirection
        $redirect = ['controller' => 'Users', 'action' => 'alladmin'];
    }

    return $this->redirect($redirect);
}


    public function beforeFilter(\Cake\Event\EventInterface $event)
{
    parent::beforeFilter($event);
    // Configure the login action to not require authentication, preventing
    // the infinite redirect loop issue
    $this->Authentication->addUnauthenticatedActions(['login']);
    $this->Authentication->addUnauthenticatedActions(['login', 'add']);
}

public function login()
{
    //$this->Authorization->skipAuthorization();


    $this->request->allowMethod(['get', 'post']);
    $result = $this->Authentication->getResult();
    // regardless of POST or GET, redirect if user is logged in
    if ($result && $result->isValid()) {

        $identity = $this->Authentication->getIdentity();

        // Get user role from the authentication identity data
        $role = $identity->role;  // Assuming role is accessible in the user entity/object

        // Determine redirect based on user role
        if ($role !== 'admin') {
            // Customer login redirection
            $redirect = $this->request->getQuery('redirect', [
                'controller' => 'Products',
                'action' => 'home',
            ]);
        } else {
            // Admin login redirection
            $redirect = $this->request->getQuery('redirect', [
                'controller' => 'Products',
                'action' => 'alldata',
            ]);
        }




        return $this->redirect($redirect);
    }
    // display error if user submitted and authentication failed
    if ($this->request->is('post') && !$result->isValid()) {
        $this->Flash->error(__('Invalid username or password'));
    }
}

// in src/Controller/UsersController.php
public function logout()
{
    //$this->Authorization->skipAuthorization();

    $result = $this->Authentication->getResult();
    // regardless of POST or GET, redirect if user is logged in
    if ($result && $result->isValid()) {
        $this->Authentication->logout();

        $_SESSION = [];
        $this->request->getSession()->destroy();



        return $this->redirect(['controller' => 'Products', 'action' => 'home']);
    }
}


public function dashboard()
    {
        if($_SESSION['Auth']->role!='admin'){
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $this->set('total_customers', $this->Users->find()->where(['Users.role' => 'customer'])->count());

        $this->set('total_customers');


    }



}
