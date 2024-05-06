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
        $query = $this->Contactus->find();
        $contactus = $this->paginate($query);

        $this->set(compact('contactus'));
    }

    /**
     * View method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $contactus = $this->Contactus->get($id, contain: []);
        $this->set(compact('contactus'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $contactus = $this->Contactus->newEmptyEntity();

        if ($this->request->is('post')) {
            $contactus = $this->Contactus->patchEntity($contactus, $this->request->getData());
            if ($this->Contactus->save($contactus)) {
                $this->Flash->success(__('Your message has been sent.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to send your message.'));
        }
        $this->set(compact('contactus'));
    }


    /**
     * Edit method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $contactus = $this->Contactus->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contactus = $this->Contactus->patchEntity($contactus, $this->request->getData());
            if ($this->Contactus->save($contactus)) {
                $this->Flash->success(__('The contactus has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contactus could not be saved. Please, try again.'));
        }
        $this->set(compact('contactus'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Contactus id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contactus = $this->Contactus->get($id);
        if ($this->Contactus->delete($contactus)) {
            $this->Flash->success(__('The contactus has been deleted.'));
        } else {
            $this->Flash->error(__('The contactus could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function adminView()
    {
        // Check if the logged-in user is an admin
        if ($_SESSION['Auth']->role !== 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        // Set layout for the view
        $this->viewBuilder()->setLayout('admin_layout');

        // Query to retrieve all contact messages
        $query = $this->Contactus->find();

        // Paginate the results
        $contactus = $this->paginate($query);

        // Pass the data to the view
        $this->set(compact('contactus'));
    }


}
