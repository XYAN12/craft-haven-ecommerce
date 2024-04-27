<?php
declare(strict_types=1);

namespace App\Controller;



use Cake\ORM\TableRegistry;

/**
 * Categories Controller
 *
 * @property \App\Model\Table\CategoriesTable $Categories
 */
class CategoriesController extends AppController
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


        $query = $this->Categories->find();
        $categories = $this->paginate($query);

        $this->set(compact('categories'));
    }

    /**
     * View method
     *
     * @param string|null $id Category id.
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

    
        $category = $this->Categories->get($id, contain: ['Subcategories']);
        $this->set(compact('category'));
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


        $category = $this->Categories->newEmptyEntity();
        if ($this->request->is('post')) {
            $category = $this->Categories->patchEntity($category, $this->request->getData());
            if ($this->Categories->save($category)) {
                $this->Flash->success(__('The category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }else{
                    //If the user could not be saved, flash the validation errors
                foreach ($category->getErrors() as $field => $errors) {
                    foreach ($errors as $error) {
                        $this->Flash->error(__($error));
                    }
                }
            }
        }
        $this->set(compact('category'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Category id.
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

            // Prevent editing of default categories
    if (in_array($id, [1, 2])) {
        $this->Flash->error(__('Sorry, you can\'t edit default Category.'));
        return $this->redirect(['action' => 'index']);
    }


        $category = $this->Categories->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $category = $this->Categories->patchEntity($category, $this->request->getData());
            if ($this->Categories->save($category)) {
                $this->Flash->success(__('The category has been saved.'));

                return $this->redirect(['action' => 'index']);
            }else{
                //If the user could not be saved, flash the validation errors
            foreach ($category->getErrors() as $field => $errors) {
                foreach ($errors as $error) {
                    $this->Flash->error(__($error));
                }
            }
        }
            //$this->Flash->error(__('The category could not be saved. Please, try again.'));
        }
        $this->set(compact('category'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Category id.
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


    // Prevent deletion of default categories
    if (in_array($id, [1, 2])) {
        $this->Flash->error(__('Sorry, you can\'t delete default Category.'));
        return $this->redirect(['action' => 'index']);
    }

         /// Load the Subcategories model using TableRegistry
    $Subcategories = TableRegistry::getTableLocator()->get('Subcategories');

    // Check if the category has linked subcategories
    $subcategoryCount = $Subcategories->find()->where(['category_id' => $id])->count();
    if ($subcategoryCount > 0) {
        $this->Flash->error(__('Sorry, you can\'t delete this category because it has linked subcategories.'));
        return $this->redirect(['action' => 'index']);
    }



        $this->request->allowMethod(['post', 'delete']);
        $category = $this->Categories->get($id);
        if ($this->Categories->delete($category)) {
            $this->Flash->success(__('The category has been deleted.'));
        } else {
            $this->Flash->error(__('The category could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
