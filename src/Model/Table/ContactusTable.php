<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Contactus Model
 *
 * @method \App\Model\Entity\Contactus newEmptyEntity()
 * @method \App\Model\Entity\Contactus newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Contactus> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Contactus get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Contactus findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Contactus patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Contactus> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Contactus|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Contactus saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Contactus>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Contactus> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ContactusTable extends Table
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

        $this->setTable('contactus');
        $this->setDisplayField('email');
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
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->scalar('message')
            ->requirePresence('message', 'create')
            ->notEmptyString('message');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->requirePresence('heading', 'create')
            ->notEmptyString('heading', 'Subject is required.')
            ->maxLength('heading', 80, 'Subject must not exceed 200 characters.');

        $validator
            ->requirePresence('message', 'create')
            ->notEmptyString('message', 'Message is required.')
            ->add('message', 'wordLimit', [
                'rule' => ['maxLengthWords', 500],
                'message' => 'Message must not exceed 500 words.'
            ]);

        return $validator;
    }
}
