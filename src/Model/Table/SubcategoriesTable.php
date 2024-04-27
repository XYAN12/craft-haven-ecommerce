<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Subcategories Model
 *
 * @property \App\Model\Table\CategoriesTable&\Cake\ORM\Association\BelongsTo $Categories
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\HasMany $Products
 *
 * @method \App\Model\Entity\Subcategory newEmptyEntity()
 * @method \App\Model\Entity\Subcategory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Subcategory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Subcategory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Subcategory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Subcategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Subcategory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Subcategory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Subcategory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Subcategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Subcategory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Subcategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Subcategory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Subcategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Subcategory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Subcategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Subcategory> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SubcategoriesTable extends Table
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

        $this->setTable('subcategories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Products', [
            'foreignKey' => 'subcategory_id',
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
            ->integer('category_id')
            ->notEmptyString('category_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 30, 'The subcategory name must not be greater than 20 characters.')  // Set maximum length to 20
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'The subcategory name cannot be empty.')
            ->regex('name', '/\D/', 'The subcategory name cannot contain only numbers.') // Ensure the name is not numeric
            ->add('name', 'unique', [
                'rule' => function ($value, $context) {
                    $conditions = ['name' => $value];
                    if (!empty($context['data']['id'])) {
                        $conditions['id !='] = $context['data']['id'];
                    }
                    return $this->find()->where($conditions)->count() === 0;
                },
                'message' => 'This subcategory name already exists.',
            ]);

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
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);
        

        return $rules;
    }
}
