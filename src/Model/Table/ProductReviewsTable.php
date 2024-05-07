<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductReviews Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\ProductReview newEmptyEntity()
 * @method \App\Model\Entity\ProductReview newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductReview> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductReview get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductReview findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductReview patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductReview> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductReview|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductReview saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductReview>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductReview> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductReview>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductReview> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductReviewsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('product_reviews');
        $this->setDisplayField('review_id');
        $this->setPrimaryKey('review_id');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('user_id')
            ->allowEmptyString('user_id');

        $validator
            ->integer('product_id')
            ->allowEmptyString('product_id');

        $validator
            ->integer('rating')
            ->allowEmptyString('rating');

        $validator
            ->dateTime('review_date')
            ->notEmptyDateTime('review_date');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }
}
