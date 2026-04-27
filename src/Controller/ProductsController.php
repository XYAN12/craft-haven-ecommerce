<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\ORM\Locator\LocatorAwareTrait;

use Cake\ORM\TableRegistry;


/**
 * Products Controller
 *
 * @property \App\Model\Table\ProductsTable $Products
 */
class ProductsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index() {
        // Get instance of the Products table
        $productsTable = TableRegistry::getTableLocator()->get('Products');

        // Start with all products
        $query = $productsTable->find();

        // Handle search keyword
        if (!empty($this->request->getQuery('keyword'))) {
            $keyword = $this->request->getQuery('keyword');
            $query->where(['name LIKE' => '%' . $keyword . '%']);
        }

        // Handle category and subcategory filters


        if (!empty($this->request->getQuery('categories'))) {
            $categoryIds = $this->request->getQuery('categories');
            $query->matching('Categories', function ($q) use ($categoryIds) {
                return $q->where(['Categories.id IN' => $categoryIds]);
            });
        }

        if (!empty($this->request->getQuery('subcategories'))) {
            $subcategoryIds =$this->request->getQuery('subcategories');
            $query->matching('Subcategories', function ($q) use ($subcategoryIds) {
                return $q->where(['Subcategories.id IN' => $subcategoryIds]);
            });
        }

        // Handle price range filter
        $minPrice =$this->request->getQuery('minPrice');
        $maxPrice = $this->request->getQuery('maxPrice');
        if ($minPrice ||  $maxPrice) {
            $query->where([
                'price >=' => $minPrice,
                'price <=' => $maxPrice
            ]);
        }

        // Handle sorting
        $sort = $this->request->getQuery('sort');
        if ($sort === 'asc') {
            $query->order(['price' => 'ASC']);
        } else if ($sort === 'desc') {
            $query->order(['price' => 'DESC']);
        }

        // Execute the query and pass results to the view
        $products = $query->all();
        //var_dump($products);
        $this->set(compact('products'));

        // Get instances of Categories table for filtering options
        $categoriesTable = TableRegistry::getTableLocator()->get('Categories');
$categories = $categoriesTable->find('all')
    ->contain(['Subcategories' => function ($q) {
        return $q->select([
            'Subcategories.category_id', // Include the category_id
            'Subcategories.id',
            'Subcategories.name',
            'product_count' => $q->func()->count('Products.id')
        ])
        ->leftJoinWith('Products')
        ->group(['Subcategories.category_id', 'Subcategories.id']); // Group by both category_id and subcategory_id
    }]);

        $this->set(compact('categories'));

        // Determine price range dynamically
        $priceRange = $productsTable->find()
            ->select(['min_price' => $query->func()->min('price'),
                     'max_price' => $query->func()->max('price')])
            ->first();

            if ($priceRange) {
                $priceRange->min_price -= 1;
                $priceRange->max_price += 1;
            }


        $this->set('priceRange', $priceRange);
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
        //$this->Authorization->skipAuthorization();

        $product = $this->Products->get($id, contain: ['CartItems', 'OrderItems']);

        // Calculate the average rating and total number of reviews for the product
        $reviewStats = $this->calculateReviewStats($id);

        $this->set(compact('product', 'reviewStats'));
    }

    private function calculateReviewStats($productId)
    {
        $productReviewsTable = TableRegistry::getTableLocator()->get('ProductReviews');

        $query = $productReviewsTable->find();

        $reviewStats = $query
            ->select([
                'average_rating' => $query->func()->avg('rating'),
                'total_reviews' => $query->func()->count('*')
            ])
            ->where(['productid' => $productId])
            ->first()
            ->toArray();

        return $reviewStats;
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
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $product = $this->Products->newEmptyEntity();

        if ($this->request->is('post')) {

            $product = $this->Products->patchEntity($product, [

                'name'=>$this->request->getData('name'),
                'description'=>$this->request->getData('description'),
                'price'=>$this->request->getData('price'),
                'stock'=>$this->request->getData('stock'),
                'subcategory_id'=>$this->request->getData('subcategory_id'),


            ]);

            $this->removeSpecificValidationErrors($product, ['image1', 'image2', 'image3']);


            // Check if there are any validation errors
            if ($product->getErrors()) {
                // If errors exist, display them via Flash
                foreach ($product->getErrors() as $field => $errors) {
                    foreach ($errors as $error) {
                        $this->Flash->error(__($error));
                    }
                }
            }

            if (!$product->getErrors) {

                // image 1
                $image1 = $this->request->getData('image1');


                $name1 = $image1->getClientFilename();

                $targetPath1 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name1;

                if ($name1)
                    $image1->moveTo($targetPath1);

                $product->image1 = $name1;


                // image 2
                $image2 = $this->request->getData('image2');

                $name2 = $image2->getClientFilename();

                $targetPath2 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name2;

                if ($name2)
                    $image2->moveTo($targetPath2);

                $product->image2 = $name2;


                // image 3
                $image3 = $this->request->getData('image3');

                $name3 = $image3->getClientFilename();

                $targetPath3 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name3;

                if ($name3)
                    $image3->moveTo($targetPath3);

                $product->image3 = $name3;


            }

            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'alldata']);
            } else {
                //If the user could not be saved, flash the validation errors
                foreach ($product->getErrors() as $field => $errors) {
                    foreach ($errors as $error) {
                        $this->Flash->error(__($error));
                    }
                    $this->Flash->error(__('The product could not be saved. Please, try again.'));
                }
            }
            //$this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
       // Fetch subcategories
    $subcategories = $this->Products->Subcategories->find('list', ['limit' => 200]);
    $this->set(compact('product', 'subcategories'));
    }



    private function removeSpecificValidationErrors($entity, $fields)
    {
        foreach ($fields as $field) {
            $entity->unset($field);
        }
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
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->viewBuilder()->setLayout('admin_layout');

        $product = $this->Products->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $product = $this->Products->patchEntity($product,

                ['name'=>$this->request->getData('name'),
                    'description'=>$this->request->getData('description'),
                    'price'=>$this->request->getData('price'),
                    'stock'=>$this->request->getData('stock'),
                    'subcategory_id'=>$this->request->getData('subcategory_id'),]


            );
            $this->removeSpecificValidationErrors($product, ['image1', 'image2', 'image3']);
            // image 1
            $image1 = $this->request->getData('image1');



            if ($image1 ){
                $name1 = $image1->getClientFilename();

                if($name1){
                    $targetPath1 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name1;

                    $image1->moveTo($targetPath1);

                    $product->image1 = $name1;
                }
            }





            // image 2
            $image2 = $this->request->getData('image2');


            if ($image2){

                $name2 = $image2->getClientFilename();
                if($name2){
                    $targetPath2 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name2;
                    $image2->moveTo($targetPath2);

                    $product->image2 = $name2;
                }


            }


            // image 3
            $image3 = $this->request->getData('image3');


            if ($image3){

                $name3 = $image3->getClientFilename();
              if ($name3){
                  $targetPath3 = WWW_ROOT . 'img' . DS . 'product-img' . DS . $name3;

                  $image3->moveTo($targetPath3);

                  $product->image3 = $name3;
              }

            }



            if ($this->Products->save($product)) {
                $this->Flash->success(__('The product has been saved.'));

                return $this->redirect(['action' => 'alldata']);
            } else {
                // If the user could not be saved, flash the validation errors
                foreach ($product->getErrors() as $field => $errors) {
                    foreach ($errors as $error) {
                        $this->Flash->error(__($error));
                    }
                }
            }
            //$this->Flash->error(__('The user could not be saved. Please, try again.'));
        }

        $subcategories = $this->Products->Subcategories->find('list', ['limit' => 200]);
        $this->set(compact('product', 'subcategories'));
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
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->request->allowMethod(['post', 'delete']);
        $product = $this->Products->get($id);
        if ($this->Products->delete($product)) {
            $this->Flash->success(__('The product has been deleted.'));
        } else {
            $this->Flash->error(__('The product could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'alldata']);
    }


    public function alldata()
    {
        if ($_SESSION['Auth']->role != 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        // if($role !='admin'){
        //     $this->Flash->error(__('Sorry, you have no access.'));
        //     return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        // }

        //$this->Authorization->authorize($user);

        $this->viewBuilder()->setLayout('admin_layout');


        $query = $this->Products->find();
        $products = $this->paginate($query);

        $products = $this->Products->find('all', [
    'contain' => ['Subcategories']
]);



        $this->set(compact('products'));
    }

    public function aboutus()
    {

    }

    public function home()
    {
        $products = $this->Products->find()
            ->limit(3);  // Fetches only the first three products

        $this->set(compact('products'));  // Passes the products to the view

    }

    public function contactus()
    {
        if ($this->request->is('post')) {
            // Handle form submission
            // Retrieve form data from $this->request->getData()
            // Process the data (e.g., send email)
            // Redirect or render appropriate view
        }
    }


    public function sendemail() {
    }
}
