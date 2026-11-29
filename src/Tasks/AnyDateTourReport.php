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
        if ($input) {
            $this->startDate = $input->getOption('from') ?: date('Y-m-d');
            $this->endDate = $input->getOption('until') ?: date('Y-m-d');
        } else {
            $year = date('Y');
            $this->startDate = $year . "-01-01";
            $this->endDate = $year . "-12-31";
        }
    }
}
