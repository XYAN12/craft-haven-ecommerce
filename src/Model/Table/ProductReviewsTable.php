<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ProductReviewsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('product_reviews');
        $this->setDisplayField('review_id');
        $this->setPrimaryKey('review_id');
        $this->belongsTo('Users');
        $this->belongsTo('Products');

        // Define the "belongsTo" association with the "Products" table
        $this->belongsTo('Products', [
            'foreignKey' => 'productid', // Assuming the foreign key in the product reviews table is named "productid"
            'joinType' => 'INNER', // You can change the join type if needed
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('userid')
            ->allowEmptyString('userid');

        $validator
            ->integer('productid')
            ->allowEmptyString('productid');

        $validator
            ->integer('rating')
            ->allowEmptyString('rating');

        $validator
            ->scalar('review_text')
            ->allowEmptyString('review_text');

        $validator
            ->dateTime('review_date')
            ->notEmptyDateTime('review_date');

        $validator
            ->requirePresence('review_text', 'create')
            ->notEmptyString('review_text', 'Review text is required.')
            ->maxLength('review_text', 130, 'Review text must not exceed 150 characters.');


        return $validator;
    }
}
