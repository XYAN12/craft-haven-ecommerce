<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Contactus Controller
 *
 * @property \App\Model\Table\ContactusTable $Contactus
 */
class ContactusController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {


    }

    public function add()
    {
        $contact = $this->Contactus->newEmptyEntity();
        if ($this->request->is('post')) {
            $contact = $this->Contactus->patchEntity($contact, $this->request->getData());
            if ($this->Contactus->save($contact)) {
                $this->Flash->success(__('Your enquiry has been sent.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Your enquiry could not be sent. Please, try again.'));
        }
        $this->set(compact('contact'));


    }

    // src/Controller/ContactUsController.php
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated(['add', 'index']); // CakePHP 4.x with the new authentication plugin
        // For CakePHP 3.x use the following line instead:
        // $this->Auth->allow(['add']);
    }



    /**
     * View method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function adminView($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');
        $this->paginate = [
            'limit' => 10, // Adjust the limit as needed
            'order' => [
                'Contactus.created_at' => 'desc' // Order by creation date descending
            ]
        ];
        $contactUs = $this->paginate($this->Contactus);

        $this->set(compact('contactUs'));
    }

    // Add, edit, and delete methods remain unchanged as per your provided code.

    // Optionally, if you have an admin view for Contactus, you can include it as follows:

    /**
     * Admin View method
     *
     * @return \Cake\Http\Response|null|void Renders admin view
     */

    public function view($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');
        $contactUs = $this->Contactus->get($id);
        $this->set(compact('contactUs'));
    }

    public function delete($id = null)
    {
        // Check if the user is an admin
        if ($_SESSION['Auth']->role !== 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->request->allowMethod(['post', 'delete']);

        // Get the Contactus entity to be deleted
        $contact = $this->Contactus->get($id);

        // Attempt to delete the entity
        if ($this->Contactus->delete($contact)) {
            $this->Flash->success(__('The enquiry has been deleted.'));
        } else {
            $this->Flash->error(__('The enquiry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'admin_view']);
    }

    public function respond($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');
        $contactUs = $this->Contactus->get($id);

        if ($this->request->is(['post', 'put'])) {
            $contactUs = $this->Contactus->patchEntity($contactUs, $this->request->getData());
            if ($this->Contactus->save($contactUs)) {
                $this->Flash->success(__('The response has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('The response could not be saved. Please, try again.'));
            }
        }

        $this->set(compact('contactUs'));
    }

}



