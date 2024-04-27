<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\ORM\TableRegistry;

/**
 * Subcategories Controller
 *
 * @property \App\Model\Table\SubcategoriesTable $Subcategories
 */
class SubcategoriesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');


        $query = $this->Subcategories->find()
            ->contain(['Categories']);
        $subcategories = $this->paginate($query);

        $this->set(compact('subcategories'));
    }

    public function findSubcategories($categoryId = null)
    {
        $this->autoRender = false; // We don't need a view for this
        if ($categoryId) {
            $subcategories = $this->Subcategories->find('list', [
                'conditions' => ['category_id' => $categoryId]
            ])->toArray();
            // Debug output
            Log::debug($subcategories);
            echo json_encode($subcategories);
        } else {
            echo json_encode([]);
        }
    }
    

    /**
     * View method
     *
     * @param string|null $id Subcategory id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }


        $this->viewBuilder()->setLayout('admin_layout');


        $subcategory = $this->Subcategories->get($id, contain: ['Categories', 'Products']);
        $this->set(compact('subcategory'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');


        $subcategory = $this->Subcategories->newEmptyEntity();
        if ($this->request->is('post')) {
            $subcategory = $this->Subcategories->patchEntity($subcategory, $this->request->getData());
            if ($this->Subcategories->save($subcategory)) {
                $this->Flash->success(__('The subcategory has been saved.'));

                return $this->redirect(['action' => 'index']);
            }else{
                //If the user could not be saved, flash the validation errors
            foreach ($subcategory->getErrors() as $field => $errors) {
                foreach ($errors as $error) {
                    $this->Flash->error(__($error));
                }
            }
        }
            //$this->Flash->error(__('The subcategory could not be saved. Please, try again.'));
        }
        $categories = $this->Subcategories->Categories->find('list', limit: 200)->all();
        $this->set(compact('subcategory', 'categories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Subcategory id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');


        $subcategory = $this->Subcategories->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $subcategory = $this->Subcategories->patchEntity($subcategory, $this->request->getData());
            if ($this->Subcategories->save($subcategory)) {
                $this->Flash->success(__('The subcategory has been saved.'));

                return $this->redirect(['action' => 'index']);
            }else{
                //If the user could not be saved, flash the validation errors
            foreach ($subcategory->getErrors() as $field => $errors) {
                foreach ($errors as $error) {
                    $this->Flash->error(__($error));
                }
            }
        }
            //$this->Flash->error(__('The subcategory could not be saved. Please, try again.'));
        }
        $categories = $this->Subcategories->Categories->find('list', limit: 200)->all();
        $this->set(compact('subcategory', 'categories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Subcategory id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');


        $this->request->allowMethod(['post', 'delete']);
        $subcategory = $this->Subcategories->get($id);

        // Load the Products model using TableRegistry
    $Products = TableRegistry::getTableLocator()->get('Products');

    // Check if the subcategory has linked products
    $productCount = $Products->find()->where(['subcategory_id' => $id])->count();
    if ($productCount > 0) {
        $this->Flash->error(__('Sorry, you can\'t delete this subcategory because it has linked products.'));
        return $this->redirect(['action' => 'index']);
    }


        if ($this->Subcategories->delete($subcategory)) {
            $this->Flash->success(__('The subcategory has been deleted.'));
        } else {
            $this->Flash->error(__('The subcategory could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
