<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * AdminActivities Controller
 *
 * @property \App\Model\Table\AdminActivitiesTable $AdminActivities
 */
class AdminActivitiesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->AdminActivities->find()
            ->contain(['Administrations', 'Products']);
        $adminActivities = $this->paginate($query);

        $this->set(compact('adminActivities'));
    }

    /**
     * View method
     *
     * @param string|null $id Admin Activity id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $adminActivity = $this->AdminActivities->get($id, contain: ['Administrations', 'Products']);
        $this->set(compact('adminActivity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $adminActivity = $this->AdminActivities->newEmptyEntity();
        if ($this->request->is('post')) {
            $adminActivity = $this->AdminActivities->patchEntity($adminActivity, $this->request->getData());
            if ($this->AdminActivities->save($adminActivity)) {
                $this->Flash->success(__('The admin activity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The admin activity could not be saved. Please, try again.'));
        }
        $administrations = $this->AdminActivities->Administrations->find('list', limit: 200)->all();
        $products = $this->AdminActivities->Products->find('list', limit: 200)->all();
        $this->set(compact('adminActivity', 'administrations', 'products'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Admin Activity id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $adminActivity = $this->AdminActivities->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $adminActivity = $this->AdminActivities->patchEntity($adminActivity, $this->request->getData());
            if ($this->AdminActivities->save($adminActivity)) {
                $this->Flash->success(__('The admin activity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The admin activity could not be saved. Please, try again.'));
        }
        $administrations = $this->AdminActivities->Administrations->find('list', limit: 200)->all();
        $products = $this->AdminActivities->Products->find('list', limit: 200)->all();
        $this->set(compact('adminActivity', 'administrations', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Admin Activity id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $adminActivity = $this->AdminActivities->get($id);
        if ($this->AdminActivities->delete($adminActivity)) {
            $this->Flash->success(__('The admin activity has been deleted.'));
        } else {
            $this->Flash->error(__('The admin activity could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
