<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * AdminActivities Model
 *
 * @property \App\Model\Table\AdministrationsTable&\Cake\ORM\Association\BelongsTo $Administrations
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\AdminActivity newEmptyEntity()
 * @method \App\Model\Entity\AdminActivity newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\AdminActivity> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\AdminActivity get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\AdminActivity findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\AdminActivity patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\AdminActivity> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\AdminActivity|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\AdminActivity saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\AdminActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AdminActivity>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AdminActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AdminActivity> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AdminActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AdminActivity>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\AdminActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\AdminActivity> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AdminActivitiesTable extends Table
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

        $this->setTable('admin_activities');
        $this->setDisplayField('activity_type');
        $this->setPrimaryKey('id');

        $this->belongsTo('Administrations', [
            'foreignKey' => 'admin_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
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
            ->integer('admin_id')
            ->notEmptyString('admin_id');

        $validator
            ->integer('product_id')
            ->notEmptyString('product_id');

        $validator
            ->scalar('activity_type')
            ->requirePresence('activity_type', 'create')
            ->notEmptyString('activity_type');

        $validator
            ->dateTime('activity_date')
            ->requirePresence('activity_date', 'create')
            ->notEmptyDateTime('activity_date');

        $validator
            ->scalar('description')
            ->requirePresence('description', 'create')
            ->notEmptyString('description');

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
        $rules->add($rules->existsIn(['admin_id'], 'Administrations'), ['errorField' => 'admin_id']);
        $rules->add($rules->existsIn(['product_id'], 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }
}
