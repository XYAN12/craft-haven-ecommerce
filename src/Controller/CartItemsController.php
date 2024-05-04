<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\ORM\TableRegistry;

/**
 * CartItems Controller
 *
 * @property \App\Model\Table\CartItemsTable $CartItems
 */
class CartItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->CartItems->find()
            ->contain(['Carts', 'Products']);
        $cartItems = $this->paginate($query);

        $this->set(compact('cartItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $cartItem = $this->CartItems->get($id, contain: ['Carts', 'Products']);
        $this->set(compact('cartItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($userId = null, $productId = null, $quantity = null){
        if ($_SESSION['Auth']->role == 'admin') {
            $this->Flash->error(__('Sorry, you are logged in with an admin account, 
            please use a customer account to make purchase.'));

            return $this->redirect(['controller'=>'Products','action' => 'index']);
        }


        $data = $this->request->getData();

        // find cart id first
        $cartsTable = TableRegistry::getTableLocator()->get('Carts');
        $cart = $cartsTable->find()
            ->where(['user_id' => $userId])
            //->contain(['id'])
            ->firstOrFail();


        // use product id to find single price
        $productsTable = TableRegistry::getTableLocator()->get('Products');
        $product = $productsTable->find()
            ->where(['id' => $productId])
            //->contain(['price'])
            ->firstOrFail();

        $singlePrice = $product->price;

        // if the product already in cart, increase quanitty
        $cartItem = $this->CartItems->find()
            ->where(['cart_id' => $cart->id, 'product_id' => $productId])
            ->first();

        if ($cartItem) {
            // update the quantity
            $cartItem->quantity += $quantity;
            $cartItem->price = $cartItem->quantity * $singlePrice;
        } else {
            // create new cart item
            $cartItem = $this->CartItems->newEmptyEntity();
            $cartItem = $this->CartItems->patchEntity($cartItem, [
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'price' => $quantity * $singlePrice
            ]);
    }


        // Save the cart item
        if ($this->CartItems->save($cartItem)) {
            //$this->Flash->success(__('The product item has been added to the cart.'));
            
        } else {
            //$this->Flash->error(__('The product item could not be added. Please, try again.'));
        }

        return $this->redirect($this->referer());


    }
    // public function add()
    // {
    //     $cartItem = $this->CartItems->newEmptyEntity();
    //     if ($this->request->is('post')) {
    //         $cartItem = $this->CartItems->patchEntity($cartItem, $this->request->getData());
    //         if ($this->CartItems->save($cartItem)) {
    //             $this->Flash->success(__('The cart item has been saved.'));

    //             return $this->redirect(['action' => 'index']);
    //         }
    //         $this->Flash->error(__('The cart item could not be saved. Please, try again.'));
    //     }
    //     $carts = $this->CartItems->Carts->find('list', limit: 200)->all();
    //     $products = $this->CartItems->Products->find('list', limit: 200)->all();
    //     $this->set(compact('cartItem', 'carts', 'products'));
    // }


    /**
     * Edit method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $cartItem = $this->CartItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cartItem = $this->CartItems->patchEntity($cartItem, $this->request->getData());
            if ($this->CartItems->save($cartItem)) {
                $this->Flash->success(__('The cart item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cart item could not be saved. Please, try again.'));
        }
        $carts = $this->CartItems->Carts->find('list', limit: 200)->all();
        $products = $this->CartItems->Products->find('list', limit: 200)->all();
        $this->set(compact('cartItem', 'carts', 'products'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cart Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $cartItem = $this->CartItems->get($id);
        if ($this->CartItems->delete($cartItem)) {
            //$this->Flash->success(__('The cart item has been deleted.'));
        } else {
            $this->Flash->error(__('The cart item could not be deleted. Please, try again.'));
        }

        return $this->redirect($this->referer());

    }


    public function addQuantity($id = null, $userId = null) {
        $data = $this->request->getData();

        $cartItem = $this->CartItems->get($id);   
        
        
        // use product id to find single price
        $productsTable = TableRegistry::getTableLocator()->get('Products');
        $product = $productsTable->find()
            ->where(['id' => $cartItem->product_id])
            //->contain(['price'])
            ->firstOrFail();

        $singlePrice = $product->price;

        
            // update the quantity
            $cartItem->quantity += 1;
            $cartItem->price = $cartItem->quantity * $singlePrice;

            if ($this->CartItems->save($cartItem)) {
                // Success, redirect or handle accordingly
                return $this->redirect(['controller'=> 'Carts', 'action' => 'view', $userId]);
            } else {
                // Failed to save, handle error
                $this->Flash->error(__('Failed to update the cart item. Please try again.'));
                return $this->redirect($this->referer());
            }
    }
    

    public function minusQuantity($id = null, $userId = null) {
        $data = $this->request->getData();

        $cartItem = $this->CartItems->get($id);   
        
        
        // use product id to find single price
        $productsTable = TableRegistry::getTableLocator()->get('Products');
        $product = $productsTable->find()
            ->where(['id' => $cartItem->product_id])
            //->contain(['price'])
            ->firstOrFail();

        $singlePrice = $product->price;

        
            // update the quantity
            $cartItem->quantity -= 1;
            $cartItem->price = $cartItem->quantity * $singlePrice;

            if ($this->CartItems->save($cartItem)) {
                // Success, redirect or handle accordingly
                return $this->redirect(['controller'=> 'Carts', 'action' => 'view', $userId]);
            } else {
                // Failed to save, handle error
                $this->Flash->error(__('Failed to update the cart item. Please try again.'));
                return $this->redirect($this->referer());
            }
    }
    
}
