<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\I18n\FrozenTime;
use Cake\Datasource\Exception\RecordNotFoundException;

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
        try {
            // Load the product data based on $productId
            $product = $this->ProductReviews->Products->get($productId);

            // Pass the product data to the view
            $this->set(compact('product'));
        } catch (RecordNotFoundException $e) {
            // Handle the case where the product with the provided ID is not found
            $this->Flash->error(__('Product not found.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

        // Load product reviews paginated by 10 per page
        $productReviews = $this->paginate($this->ProductReviews->find('all')->where(['productid' => $productId]));

        // Pass paginated product reviews to the view
        $this->set(compact('productReviews'));
    }



    /**
     * View method
     *
     * @param string|null $id Product Review id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function add($productId)
    {
        $productReview = $this->ProductReviews->newEmptyEntity();
        $loggedInUserId = $this->Authentication->getIdentity()->id; // Assuming you are using CakePHP's built-in authentication
        if ($this->request->is('post')) {
            $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());
            $productReview->userid = $loggedInUserId;
            $productReview->productid = $productId; // Set the product ID directly
            $productReview->review_date = FrozenTime::now(); // Assuming you want to set the current date/time for review_date

            // Validate if rating is provided
            if (empty($this->request->getData('rating'))) {
                $this->Flash->error(__('Please select a star rating.'));
            } elseif ($this->ProductReviews->save($productReview)) {
                $this->Flash->success(__('The product review has been saved.'));
                return $this->redirect(['action' => 'review', $productId]);
            } else {
                $this->Flash->error(__('Unable to add the product review. Please, try again.'));
            }
        }
        // You might want to handle the case where $productId is null here, depending on your application logic
        $this->set(compact('productReview', 'loggedInUserId', 'productId'));
        $this->viewBuilder()->setTemplate('add'); // Render the same view template for adding a review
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
        if ($id === null) {
            $this->Flash->error(__('Invalid product review ID.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $productReview = $this->ProductReviews->get($id);

            if ($this->request->is(['patch', 'post', 'put'])) {
                $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());

                // Ensure product ID is set and valid
                $productId = $productReview->productid;
                if (!$productId) {
                    throw new \Exception('Product ID is not set.');
                }

                if ($this->ProductReviews->save($productReview)) {
                    $this->Flash->success(__('The product review has been saved.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The product review could not be saved. Please, try again.'));
            }

            $this->set(compact('productReview'));
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('Product review not found.'));
            return $this->redirect(['action' => 'index']);
        } catch (\Exception $e) {
            $this->Flash->error(__('An error occurred. Please try again.'));
            return $this->redirect(['action' => 'index']);
        }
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
        try {
            $productReview = $this->ProductReviews->get($id);

            // Check if the logged-in user matches the user who created the review
            $loggedInUserId = $this->Authentication->getIdentity()->id;
            if ($productReview->userid !== $loggedInUserId) {
                $this->Flash->error(__('You are not authorized to delete this review.'));
                return $this->redirect($this->referer());
            }

            if ($this->ProductReviews->delete($productReview)) {
                $this->Flash->success(__('The product review has been deleted.'));
            } else {
                $this->Flash->error(__('The product review could not be deleted. Please, try again.'));
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('Product review not found.'));
        }

        return $this->redirect($this->referer());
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

        // Get the logged-in user's ID
        $loggedInUserId = $this->Authentication->getIdentity()->id;

        // Handle the review form submission
        if ($this->request->is('post')) {
            $productReview = $this->ProductReviews->newEmptyEntity();
            $productReview->productid = $productId;
            $productReview->userid = $loggedInUserId; // Assuming you are using authentication
            $productReview = $this->ProductReviews->patchEntity($productReview, $this->request->getData());
            if ($this->ProductReviews->save($productReview)) {
                $this->Flash->success(__('Your review has been saved.'));
                // Update the average rating for the product
                $this->updateAverageRating($productId);
                return $this->redirect(['controller' => 'Products', 'action' => 'view', $productId]);
            }
            $this->Flash->error(__('Your review could not be saved. Please, try again.'));
        }

        try {
            // Load product reviews paginated by 10 per page including review_text
            $productReviews = $this->paginate(
                $this->ProductReviews->find('all')
                    ->select(['review_id', 'userid', 'productid', 'rating', 'review_date', 'review_text'])
                    ->where(['productid' => $productId])
            );

            // Pass paginated product reviews to the view
            $this->set(compact('productReviews', 'loggedInUserId'));

            // Calculate the average rating for the product
            $averageRating = $this->ProductReviews->find()
                ->select(['average_rating' => 'AVG(rating)'])
                ->where(['productid' => $productId])
                ->first()
                ->average_rating;

            $this->set(compact('averageRating'));

        } catch (RecordNotFoundException $e) {
            // Handle the case where the product with the provided ID is not found
            $this->Flash->error(__('Product not found.'));
            return $this->redirect(['controller' => 'Products', 'action' => 'index']);
        }

    }
    private function updateAverageRating($productId)
    {
        $averageRating = $this->ProductReviews->find()
            ->select(['average_rating' => 'AVG(rating)'])
            ->where(['productid' => $productId])
            ->first()
            ->average_rating;

        $product = $this->ProductReviews->Products->get($productId);
        $product->average_rating = $averageRating;
        $this->ProductReviews->Products->save($product);
    }

}
