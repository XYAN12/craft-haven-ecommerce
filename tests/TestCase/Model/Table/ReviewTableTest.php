<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ReviewTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ReviewTable Test Case
 */
class ReviewTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ReviewTable
     */
    protected $ReviewTable;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Review') ? [] : ['className' => ReviewTable::class];
        $this->ReviewTable = $this->getTableLocator()->get('Review', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ReviewTable);

        parent::tearDown();
    }
}
