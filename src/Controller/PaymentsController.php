<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;

class PaymentsController extends AppController
{

    public function index()
    {
        if (!$this->Authentication->getIdentity()->get('role') === 'admin') {
            $this->Flash->error(__('Sorry, you do not have access.'));
            return $this->redirect(['action' => 'index']);
        }

        try {
            $cartsTable = TableRegistry::getTableLocator()->get('Carts');
            $cart = $cartsTable->find()
                ->where(['user_id' => $this->Authentication->getIdentity()->get('id')])
                ->contain(['CartItems.Products'])
                ->firstOrFail();

        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('Cart not found.'));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('cart'));
    }

    public function view($id)
    {
        try {
            $cartsTable = TableRegistry::getTableLocator()->get('Carts');
            $cart = $cartsTable->find()
                ->where(['Carts.id' => $id])
                ->contain(['CartItems.Products', 'Users'])
                ->firstOrFail();

            $identity = $this->request->getAttribute('identity');
            $usersTable = TableRegistry::getTableLocator()->get('Users');
            $user = $usersTable->get($identity->id);
            $userAddress = $user->address;
            $this->set('userAddress', $userAddress);



            if ($cart->cart_items) {
                $totalPrice = 0;
                $shippingFee = 12.00;


                foreach ($cart->cart_items as $item) {
                    $totalPrice += $item->quantity * $item->product->price;
                    if ($totalPrice < 200) {
                        $totalPrice = $totalPrice + $shippingFee;
                    } else {
                        $shippingFee = 0.00;
                        $totalPrice = $totalPrice;
                    }
                }

                $this->set(compact('cart', 'totalPrice'));
            } else {
                throw new \Exception('Cart items are empty.');
            }
        } catch (RecordNotFoundException $e) {
            throw new NotFoundException(__('Cart not found.'));
        }

    }

    public function addQuantity($cartItemId = null) {
        $cartItemsTable = TableRegistry::getTableLocator()->get('CartItems');
        try {
            $cartItem = $cartItemsTable->get($cartItemId, ['contain' => ['Products']]);

            // Update quantity
            $cartItem->quantity += 1;
            $cartItem->price = $cartItem->quantity * $cartItem->product->price; // Recalculate item price

            if ($cartItemsTable->save($cartItem)) {
                $this->Flash->success(__('Quantity increased.'));
            } else {
                $this->Flash->error(__('Failed to increase quantity.'));
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('Cart item not found.'));
        }

        return $this->redirect($this->referer());
    }

    public function minusQuantity($cartItemId = null) {
        $cartItemsTable = TableRegistry::getTableLocator()->get('CartItems');
        try {
            $cartItem = $cartItemsTable->get($cartItemId, ['contain' => ['Products']]);

            // Ensure quantity doesn't go below 1
            if ($cartItem->quantity > 1) {
                $cartItem->quantity -= 1;
                $cartItem->price = $cartItem->quantity * $cartItem->product->price; // Recalculate item price

                if ($cartItemsTable->save($cartItem)) {
                    $this->Flash->success(__('Quantity decreased.'));
                } else {
                    $this->Flash->error(__('Failed to decrease quantity.'));
                }
            } else {
                $this->Flash->error(__('Quantity cannot be less than 1.'));
            }
        } catch (RecordNotFoundException $e) {
            $this->Flash->error(__('Cart item not found.'));
        }

        return $this->redirect($this->referer());
    }


}
