<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;

/**
 * ProductReviews Controller
 *
 * @property \App\Model\Table\ProductReviewsTable $ProductReviews
 */
class ProductReviewsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index($productId = null)
    {
        // Load the product data based on $productId
        $product = $this->ProductReviews->Products->get($productId);

        // Pass the product data to the view
        $this->set(compact('product'));
    }

    /**
     * View method
     *
     * @param string|null $id Product Review id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function add($productId) {
        $productReview = $this->ProductReviews->newEmptyEntity();
        $loggedInUserId = $this->Authentication->getIdentity()->id; // Assuming you are using CakePHP's built-in authentication
        if ($this->request->is('post')) {
            $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());
            $productReview->userid = $loggedInUserId;
            $productReview->productid = $productId;
            $productReview->review_date = FrozenTime::now(); // Assuming you want to set the current date/time for review_date
            if ($this->ProductReviews->save($productReview)) {
                $this->Flash->success(__('The product review has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to add the product review. Please, try again.'));
        }
        $this->set(compact('productReview', 'loggedInUserId', 'productId'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Product Review id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $productReview = $this->ProductReviews->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());
            if ($this->ProductReviews->save($productReview)) {
                $this->Flash->success(__('The product review has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The product review could not be saved. Please, try again.'));
        }
        $users = $this->ProductReviews->Users->find('list', limit: 200)->all();
        $products = $this->ProductReviews->Products->find('list', limit: 200)->all();
        $this->set(compact('productReview', 'users', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Product Review id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $productReview = $this->ProductReviews->get($id);
        if ($this->ProductReviews->delete($productReview)) {
            $this->Flash->success(__('The product review has been deleted.'));
        } else {
            $this->Flash->error(__('The product review could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function review($productId = null)
    {
        if (!$productId) {
            $this->Flash->error(__('Invalid product ID.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        // Load the product data
        $product = $this->ProductReviews->Products->get($productId);

        // Pass the product data to the view
        $this->set(compact('product'));

        // Handle the review form submission
        if ($this->request->is('post')) {
            $productReview = $this->ProductReviews->newEmptyEntity();
            $productReview->productid = $productId;
            $productReview->userid = $this->Authentication->getIdentity()->id; // Assuming you are using authentication
            $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());
            if ($this->ProductReviews->save($productReview)) {
                $this->Flash->success(__('Your review has been saved.'));
                return $this->redirect(['controller' => 'Products', 'action' => 'view', $productId]);
            }
            $this->Flash->error(__('Your review could not be saved. Please, try again.'));
        }

        try {
            // Load product reviews paginated by 10 per page
            $productReviews = $this->paginate($this->ProductReviews->find('all')->where(['productid' => $productId]));

            // Pass paginated product reviews to the view
            $this->set(compact('productReviews'));
        } catch (RecordNotFoundException $e) {
            // Handle the case where the product with the provided ID is not found
            $this->Flash->error(__('Product not found.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }
    }









}
