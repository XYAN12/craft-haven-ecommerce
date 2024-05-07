<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductReviewsFixture
 */
class ProductReviewsFixture extends TestFixture
{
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
                'user_id' => 1,
                'product_id' => 1,
                'rating' => 1,
                'review_date' => 1715006829,
            ],
        ];
        parent::init();
    }
}
