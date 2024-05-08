<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ReviewTableFixture
 */
class ReviewTableFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'review_table';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'review_id' => 1,
                'user_name' => 'Lorem ipsum dolor sit amet',
                'user_rating' => 1,
                'user_review' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'datetime' => 1,
            ],
        ];
        parent::init();
    }
}
