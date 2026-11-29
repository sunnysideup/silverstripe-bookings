<?php

declare(strict_types=1);

namespace Sunnysideup\Bookings\Tasks;

use Symfony\Component\Console\Input\InputInterface;

class YearlyTourReport extends MonthlyTourReport
{
    /**
     * @var string
     */
    private static string $commandName = 'yearlytourreport';

    /**
     * @var string
     */
    protected string $title = 'Yearly Tour Report';

    /**
     * @var string
     */
    protected static string $description = 'Generates Yearly Tour Report';

    public function setStartAndEndDate(?InputInterface $input = null)
    {
        if ($input instanceof InputInterface) {
            $year = (int) ($input->getOption('year') ?: date('Y'));
        } else {
            $year = date('Y');
        }
        $this->startDate = $year . "-01-01";
        $this->endDate = $year . "-12-31";
    }
}
