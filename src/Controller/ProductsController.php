<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Products Controller edit.
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method edit
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Products->find();
        $products = $this->paginate($query);

        $this->set(compact('products'));

        $query = $this->Products->find();

        // Handle keyword search
        $keyword = $this->request->getQuery('keyword');
        if ($keyword) {
            $query->where(['name LIKE' => '%' . $keyword . '%']);
        }

        // Handle sorting
        $sort = $this->request->getQuery('sort');
        if ($sort === 'asc') {
            $query->orderAsc('price');
        } elseif ($sort === 'desc') {
            $query->orderDesc('price');
        }

        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    public function alldata()
    {
        $this->viewBuilder()->setLayout('admin_layout');


        $query = $this->Products->find();
        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    public function deletepage()
    {
        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Products->find();
        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    public function updates()
    {
        $this->viewBuilder()->setLayout('admin_layout');

        $query = $this->Products->find();
        $products = $this->paginate($query);

        $this->set(compact('products'));
    }

    /**
     * View method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $product = $this->Products->get($id, contain: ['Carts', 'OrderItems']);
        $this->set(compact('product'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->viewBuilder()->setLayout('admin_layout');

        $product = $this->Products->newEmptyEntity();
        if ($this->request->is('post')) {
            $product = $this->Products->patchEntity($product, $this->request->getData());

            if(!$product->getErrors){

                // image 1
                $image1 = $this->request->getData('image1');

                $name1  = $image1->getClientFilename();

                $targetPath1 = WWW_ROOT.'img'.DS.'product-img'.DS.$name1;

                if($name1)
                $image1->moveTo($targetPath1);

                $product->image1 = $name1;


                // image 2
                $image2 = $this->request->getData('image2');

                $name2  = $image2->getClientFilename();

                $targetPath2 = WWW_ROOT.'img'.DS.'product-img'.DS.$name2;

                if($name2)
                $image2->moveTo($targetPath2);

                $product->image2 = $name2;


                // image 3
                $image3 = $this->request->getData('image3');

                $name3  = $image3->getClientFilename();

                $targetPath3 = WWW_ROOT.'img'.DS.'product-img'.DS.$name3;

                if($name3)
                $image3->moveTo($targetPath3);

                $product->image3 = $name3;






            }

            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'alldata']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $this->set(compact('product'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->viewBuilder()->setLayout('admin_layout');

        $product = $this->Products->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product, $this->request->getData());
            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'alldata']);
            }
            $this->Flash->error(__('The product could not be saved. Please, try again.'));
        }
        $this->set(compact('product'));
    }




    /**
     * Delete method
     *
     * @param string|null $id Product id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'alldata']);
    }


    public function aboutus(){

    }

    public function home(){

    }

    public function productdetails($id = null)
    {
        $product = $this->Products->get($id);
        $this->set(compact('product'));
    }

    public function beforeRender(\Cake\Event\EventInterface $event)
    {
        parent::beforeRender($event);

        $user = $this->request->getSession()->read('Auth.User');
        $this->set(compact('user'));
    }

}
