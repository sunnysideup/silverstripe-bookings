<?php

namespace Sunnysideup\Bookings\Tasks;

use SilverStripe\Control\Director;
use SilverStripe\Control\Email\Email;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\BuildTask;
use Symfony\Component\Console\Input\InputInterface;

use SilverStripe\Model\List\ArrayList;

use SilverStripe\Model\Data\ArrayData;
use Sunnysideup\Bookings\Model\Tour;
use Sunnysideup\Bookings\Model\TourBookingSettings;
use Sunnysideup\Geoip\Geoip;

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
        if ($input) {
            $year = (int) ($input->getOption('year') ?: date('Y'));
        } else {
            $year = date('Y');
        }
        $this->startDate = $year . "-01-01";
        $this->endDate = $year . "-12-31";
    }
}
