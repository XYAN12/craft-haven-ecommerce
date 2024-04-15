<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Administrations Model
 *
 * @method \App\Model\Entity\Administration newEmptyEntity()
 * @method \App\Model\Entity\Administration newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Administration> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Administration get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Administration findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Administration patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Administration> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Administration|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Administration saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Administration>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Administration>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Administration>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Administration> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Administration>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Administration>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Administration>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Administration> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AdministrationsTable extends Table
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

        $this->setTable('administrations');
        $this->setDisplayField('first_name');
        $this->setPrimaryKey('id');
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
            ->scalar('first_name')
            ->maxLength('first_name', 255)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 255)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name');

        $validator
            ->scalar('admin_password')
            ->maxLength('admin_password', 255)
            ->requirePresence('admin_password', 'create')
            ->notEmptyString('admin_password');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->notEmptyString('email')
            ->add('email', 'valid', ['rule' => 'email'])
            ->notEmptyString('password');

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
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }
}
