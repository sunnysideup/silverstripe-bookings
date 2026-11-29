<?php

namespace Sunnysideup\Bookings\Tasks;

use SilverStripe\Control\Director;
use SilverStripe\Control\Email\Email;
use SilverStripe\Control\HTTPRequest;
use SilverStripe\Core\Config\Config;
use SilverStripe\Dev\BuildTask;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\ArrayList
  * NEW: SilverStripe\Model\List\ArrayList ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\ArrayList - renamed to ArrayList. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\List\ArrayList;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\View\ArrayData
  * NEW: SilverStripe\Model\Data\ArrayData ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\View\ArrayData - renamed to ArrayData. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\Data\ArrayData;
use Sunnysideup\Bookings\Model\Tour;
use Sunnysideup\Bookings\Model\TourBookingSettings;
use Sunnysideup\Geoip\Geoip;

class AnyDateTourReport extends MonthlyTourReport
{

    /**
     * @var string
     */
    private static $segment = 'anydaytourreport';
    /**
     * @var string
     */
    protected $title = 'Any Date Tour Report. You can specify using ?from=2011-11-23&until=2012-07-23';

    /**
     * @var string
     */
    protected $description = 'Generates Any Date Tour Report';

    public function setStartAndEndDate(?HTTPRequest $request = null)
    {
        if ($request) {
            $this->request = $request;
            $this->startDate = $this->request->getVar('from') ?: date('Y-m-d');
            $this->endDate = $this->request->getVar('until') ?: date('Y-m-d');
        } else {
            $year = date('Y');
            $this->startDate = $year . "-01-01";
            $this->endDate = $year . "-12-31";
        }
    }
}
