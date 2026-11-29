<?php

declare(strict_types=1);

namespace Sunnysideup\Bookings\Tasks;

use Symfony\Component\Console\Input\InputInterface;

class AnyDateTourReport extends MonthlyTourReport
{

    /**
     * @var string
     */
    private static string $commandName = 'anydaytourreport';

    /**
     * @var string
     */
    protected string $title = 'Any Date Tour Report. You can specify using ?from=2011-11-23&until=2012-07-23';

    /**
     * @var string
     */
    protected static string $description = 'Generates Any Date Tour Report';

    public function setStartAndEndDate(?InputInterface $input = null)
    {
        if ($input instanceof InputInterface) {
            $this->startDate = $input->getOption('from') ?: date('Y-m-d');
            $this->endDate = $input->getOption('until') ?: date('Y-m-d');
        } else {
            $year = date('Y');
            $this->startDate = $year . "-01-01";
            $this->endDate = $year . "-12-31";
        }
    }
}
